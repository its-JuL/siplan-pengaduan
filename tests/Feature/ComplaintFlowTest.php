<?php

namespace Tests\Feature;

use App\Enums\ComplaintStatus;
use App\Enums\UserRole;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintFlowTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(UserRole $role, string $email): User
    {
        $u = new User(['name' => ucfirst($role->value).' Uji', 'email' => $email, 'password' => 'password']);
        $u->role = $role;
        $u->save();

        return $u;
    }

    private function payload(ComplaintCategory $cat, array $override = []): array
    {
        return array_merge([
            'title' => 'Jalan rusak di depan pasar',
            'category_id' => $cat->id,
            'description' => 'Jalan berlubang cukup dalam dan membahayakan pengendara motor.',
            'location' => 'Jl. Pasar No. 1',
            'incident_date' => now()->subDay()->toDateString(),
        ], $override);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_login_dan_logout(): void
    {
        $this->makeUser(UserRole::Admin, 'admin@uji.test');

        $this->post('/login', ['email' => 'admin@uji.test', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', ['email' => 'admin@uji.test', 'password' => 'password'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->get('/dashboard')->assertRedirect(route('admin.dashboard'));

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_rbac_membatasi_akses_per_role(): void
    {
        $pelapor = $this->makeUser(UserRole::Pelapor, 'p@uji.test');
        $petugas = $this->makeUser(UserRole::Petugas, 't@uji.test');

        $this->actingAs($pelapor)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($pelapor)->get('/petugas/complaints')->assertForbidden();
        $this->actingAs($petugas)->get('/admin/users')->assertForbidden();
        $this->actingAs($petugas)->get('/pelapor/complaints/create')->assertForbidden();
    }

    public function test_pelapor_membuat_pengaduan_dengan_tiket_unik(): void
    {
        $pelapor = $this->makeUser(UserRole::Pelapor, 'p@uji.test');
        $cat = ComplaintCategory::create(['name' => 'Infrastruktur']);

        $this->actingAs($pelapor)->post('/pelapor/complaints', $this->payload($cat, ['title' => '']))
            ->assertSessionHasErrors('title');

        $this->actingAs($pelapor)->post('/pelapor/complaints', $this->payload($cat))->assertRedirect();
        $this->actingAs($pelapor)->post('/pelapor/complaints', $this->payload($cat))->assertRedirect();

        $tickets = Complaint::pluck('ticket_number');
        $this->assertCount(2, $tickets);
        $this->assertCount(2, $tickets->unique());
        $this->assertMatchesRegularExpression('/^ADU-\d{8}-0001$/', $tickets[0]);

        $c = Complaint::first();
        $this->assertSame(ComplaintStatus::Diajukan, $c->status);
        $this->assertSame($pelapor->id, $c->user_id);
        $this->assertDatabaseHas('complaint_updates', ['complaint_id' => $c->id, 'previous_status' => null, 'new_status' => 'diajukan']);
    }

    public function test_pelapor_hanya_melihat_pengaduan_sendiri(): void
    {
        $a = $this->makeUser(UserRole::Pelapor, 'a@uji.test');
        $b = $this->makeUser(UserRole::Pelapor, 'b@uji.test');
        $cat = ComplaintCategory::create(['name' => 'Kebersihan']);
        $this->actingAs($a)->post('/pelapor/complaints', $this->payload($cat));
        $c = Complaint::first();

        $this->actingAs($a)->get("/pelapor/complaints/{$c->id}")->assertOk();
        $this->actingAs($b)->get("/pelapor/complaints/{$c->id}")->assertForbidden();
    }

    public function test_petugas_memproses_hingga_selesai_dan_riwayat_tercatat(): void
    {
        $pelapor = $this->makeUser(UserRole::Pelapor, 'p@uji.test');
        $petugas = $this->makeUser(UserRole::Petugas, 't@uji.test');
        $petugas2 = $this->makeUser(UserRole::Petugas, 't2@uji.test');
        $cat = ComplaintCategory::create(['name' => 'Keamanan']);
        $this->actingAs($pelapor)->post('/pelapor/complaints', $this->payload($cat));
        $c = Complaint::first();
        $url = "/petugas/complaints/{$c->id}/updates";

        // Tidak boleh melompat langsung ke Selesai
        $this->actingAs($petugas)->post($url, ['status' => 'selesai', 'note' => 'x'])->assertSessionHasErrors('status');

        foreach (['diverifikasi', 'diproses', 'ditindaklanjuti', 'selesai'] as $st) {
            $this->actingAs($petugas)->post($url, ['status' => $st, 'note' => "Tahap {$st}"])->assertRedirect();
        }

        $c->refresh();
        $this->assertSame(ComplaintStatus::Selesai, $c->status);
        $this->assertSame($petugas->id, $c->assigned_to);
        $this->assertSame(5, $c->updates()->count());

        // Status final terkunci; petugas lain juga tidak berhak
        $this->actingAs($petugas)->post($url, ['note' => 'lagi'])->assertForbidden();
        $this->actingAs($petugas2)->post($url, ['note' => 'lagi'])->assertForbidden();

        // Pelapor dapat melihat riwayat
        $this->actingAs($pelapor)->get("/pelapor/complaints/{$c->id}")->assertOk()->assertSee('Tahap ditindaklanjuti');
    }

    public function test_penolakan_wajib_alasan(): void
    {
        $pelapor = $this->makeUser(UserRole::Pelapor, 'p@uji.test');
        $petugas = $this->makeUser(UserRole::Petugas, 't@uji.test');
        $cat = ComplaintCategory::create(['name' => 'Lainnya']);
        $this->actingAs($pelapor)->post('/pelapor/complaints', $this->payload($cat));
        $c = Complaint::first();

        $this->actingAs($petugas)->post("/petugas/complaints/{$c->id}/updates", ['status' => 'ditolak'])->assertSessionHasErrors('note');
        $this->actingAs($petugas)->post("/petugas/complaints/{$c->id}/updates", ['status' => 'ditolak', 'note' => 'Bukan pengaduan.']);
        $this->assertSame(ComplaintStatus::Ditolak, $c->refresh()->status);
    }

    public function test_admin_kelola_kategori_dan_integritas_relasi(): void
    {
        $admin = $this->makeUser(UserRole::Admin, 'admin@uji.test');
        $pelapor = $this->makeUser(UserRole::Pelapor, 'p@uji.test');

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Kesehatan', 'description' => 'Uji'])->assertRedirect();
        $cat = ComplaintCategory::where('name', 'Kesehatan')->firstOrFail();
        $this->actingAs($admin)->put("/admin/categories/{$cat->id}", ['name' => 'Kesehatan Publik'])->assertRedirect();
        $this->assertSame('Kesehatan Publik', $cat->refresh()->name);

        $this->actingAs($pelapor)->post('/pelapor/complaints', $this->payload($cat));
        $this->actingAs($admin)->delete("/admin/categories/{$cat->id}");
        $this->assertDatabaseHas('complaint_categories', ['id' => $cat->id]); // masih dipakai

        $this->actingAs($admin)->delete("/admin/users/{$pelapor->id}");
        $this->assertDatabaseHas('users', ['id' => $pelapor->id]); // masih punya pengaduan
    }

    public function test_admin_kelola_akun(): void
    {
        $admin = $this->makeUser(UserRole::Admin, 'admin@uji.test');

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Petugas Baru', 'email' => 'baru@uji.test', 'role' => 'petugas',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect();
        $u = User::where('email', 'baru@uji.test')->firstOrFail();
        $this->assertSame(UserRole::Petugas, $u->role);

        $this->actingAs($admin)->put("/admin/users/{$u->id}", ['name' => 'Petugas Ubah', 'email' => 'baru@uji.test', 'role' => 'petugas'])->assertRedirect();
        $this->assertSame('Petugas Ubah', $u->refresh()->name);

        $this->actingAs($admin)->delete("/admin/users/{$u->id}");
        $this->assertDatabaseMissing('users', ['id' => $u->id]);

        $this->actingAs($admin)->delete("/admin/users/{$admin->id}");
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_registrasi_selalu_menjadi_pelapor(): void
    {
        $this->post('/register', [
            'name' => 'Warga', 'email' => 'warga@uji.test', 'role' => 'admin',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('pelapor.dashboard'));

        $this->assertSame(UserRole::Pelapor, User::where('email', 'warga@uji.test')->first()->role);
    }

    public function test_seeder_berjalan_dan_semua_dashboard_terbuka(): void
    {
        $this->seed();

        foreach (['admin@pengaduan.test' => '/admin/dashboard', 'petugas1@pengaduan.test' => '/petugas/dashboard', 'pelapor1@pengaduan.test' => '/pelapor/dashboard'] as $email => $url) {
            $this->actingAs(User::where('email', $email)->first())->get($url)->assertOk();
        }
        $this->assertGreaterThanOrEqual(10, Complaint::count());
    }
}
