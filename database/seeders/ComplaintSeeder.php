<?php

namespace Database\Seeders;

use App\Enums\ComplaintStatus as S;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Models\ComplaintUpdate;
use App\Models\User;
use App\Services\ComplaintService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Pengaduan simulasi dengan berbagai status beserta riwayat tindak lanjut
 * yang konsisten dengan alur status (data fiktif).
 */
class ComplaintSeeder extends Seeder
{
    public function run(ComplaintService $service): void
    {
        if (Complaint::exists()) {
            return; // jangan menggandakan data jika seeder dijalankan ulang
        }

        $cat = ComplaintCategory::pluck('id', 'name');
        $u = User::pluck('id', 'email');
        $p1 = $u['petugas1@pengaduan.test'];
        $p2 = $u['petugas2@pengaduan.test'];
        $admin = $u['admin@pengaduan.test'];

        // [pelapor, kategori, judul, deskripsi, lokasi, hari lalu, petugas, langkah[]]
        // langkah: [status_baru|null (catatan saja), catatan, jam setelah langkah sebelumnya, aktor (default petugas)]
        $data = [
            ['pelapor1', 'Infrastruktur', 'Jalan berlubang di depan SD Negeri 3',
                'Terdapat beberapa lubang besar di badan jalan tepat di depan gerbang SD Negeri 3. Saat hujan lubang tergenang air dan sudah beberapa kali menyebabkan pengendara motor terjatuh.',
                'Jl. Merpati No. 12, Kel. Sukamaju', 140, $p1, [
                    [S::Diverifikasi, 'Laporan valid. Lokasi sudah dicek melalui foto dari warga sekitar.', 20],
                    [S::Diproses, 'Diteruskan ke Dinas Pekerjaan Umum untuk penjadwalan perbaikan.', 30],
                    [S::Ditindaklanjuti, 'Tim lapangan melakukan penambalan sementara menggunakan aspal dingin.', 96],
                    [S::Selesai, 'Perbaikan permanen telah selesai dilakukan. Terima kasih atas laporannya.', 120],
                ]],
            ['pelapor2', 'Kebersihan', 'Sampah menumpuk di TPS Pasar Baru',
                'Sampah di TPS dekat Pasar Baru tidak diangkut selama lebih dari satu minggu. Bau menyengat dan mulai mengganggu pedagang serta pengunjung pasar.',
                'TPS Pasar Baru, Blok C', 110, $p2, [
                    [S::Diverifikasi, 'Laporan diterima dan diverifikasi.', 6],
                    [S::Diproses, 'Koordinasi dengan Dinas Lingkungan Hidup untuk penjadwalan armada.', 10],
                    [S::Ditindaklanjuti, 'Armada pengangkut sampah tambahan dikerahkan.', 24],
                    [S::Selesai, 'Sampah telah diangkut seluruhnya dan jadwal pengangkutan rutin diperbaiki.', 48],
                ]],
            ['pelapor3', 'Pelayanan Publik', 'Antrean pembuatan KTP sangat lama',
                'Antrean di kantor kecamatan untuk perekaman KTP elektronik memakan waktu lebih dari 5 jam dan tidak ada sistem nomor antrean yang jelas.',
                'Kantor Kecamatan Cempaka', 85, $p1, [
                    [S::Diverifikasi, 'Laporan diverifikasi. Akan dikonfirmasi ke pihak kecamatan.', 12],
                    [S::Diproses, 'Pihak kecamatan sedang menyiapkan sistem antrean daring.', 48],
                    [S::Ditindaklanjuti, 'Sistem nomor antrean sudah diuji coba sejak minggu ini.', 168],
                ]],
            ['pelapor1', 'Fasilitas Umum', 'Lampu taman kota padam',
                'Sebagian besar lampu di Taman Kota bagian timur padam sejak dua minggu lalu sehingga area taman gelap dan rawan pada malam hari.',
                'Taman Kota, sisi timur', 60, $p2, [
                    [S::Diverifikasi, 'Laporan valid.', 8],
                    [S::Diproses, 'Penggantian lampu dijadwalkan bersama dinas terkait.', 24],
                ]],
            ['pelapor2', 'Keamanan', 'Sering terjadi pencurian motor di area parkir',
                'Dalam sebulan terakhir terjadi tiga kasus pencurian sepeda motor di area parkir Rusun Melati. Mohon peningkatan patroli dan penerangan.',
                'Rusun Melati, area parkir Blok B', 40, $p1, [
                    [S::Diverifikasi, 'Laporan diverifikasi dan diteruskan ke Bhabinkamtibmas setempat.', 4],
                ]],
            ['pelapor3', 'Lainnya', 'Permintaan informasi jadwal vaksinasi hewan',
                'Saya ingin menanyakan jadwal vaksinasi rabies gratis untuk hewan peliharaan di wilayah kami.',
                'Kel. Sukamaju', 35, $p2, [
                    [S::Ditolak, 'Laporan bukan merupakan pengaduan. Informasi jadwal vaksinasi dapat dilihat di papan pengumuman kelurahan.', 5],
                ]],
            ['pelapor1', 'Infrastruktur', 'Saluran drainase tersumbat menyebabkan banjir',
                'Setiap hujan deras, air meluap dari saluran drainase karena tersumbat lumpur dan sampah sehingga jalan dan halaman rumah warga tergenang.',
                'Jl. Kenanga RT 04/RW 02', 20, $p1, [
                    [S::Diverifikasi, 'Laporan diverifikasi.', 10],
                    [S::Diproses, 'Pengerukan saluran dijadwalkan pekan depan.', 20],
                    [null, 'Petugas sudah melakukan survei lokasi dan mengukur panjang saluran yang perlu dikeruk.', 30],
                ]],
            ['pelapor2', 'Pelayanan Publik', 'Petugas loket tidak ramah',
                'Petugas loket pembayaran PBB bersikap kurang ramah dan tidak memberikan penjelasan yang jelas ketika ditanya mengenai denda keterlambatan.',
                'Kantor Pelayanan Pajak Daerah', 12, null, []],
            ['pelapor3', 'Kebersihan', 'Pembuangan limbah ke sungai',
                'Terlihat pipa dari salah satu bangunan yang membuang limbah berwarna gelap langsung ke sungai. Air sungai menjadi berbau.',
                'Bantaran Sungai Ciliwung, dekat jembatan Kampung Baru', 7, null, []],
            ['pelapor1', 'Fasilitas Umum', 'Halte bus rusak dan atap bocor',
                'Atap halte bus di depan RSUD bocor dan kursi tunggu patah sehingga penumpang tidak dapat berteduh saat hujan.',
                'Halte depan RSUD Kota', 3, null, []],
            ['pelapor2', 'Infrastruktur', 'Jembatan penyeberangan berkarat',
                'Besi pegangan jembatan penyeberangan orang sudah berkarat dan beberapa bagian lantainya berlubang, membahayakan pejalan kaki.',
                'JPO Jl. Sudirman depan pusat perbelanjaan', 1, $p2, [
                    [S::Diverifikasi, 'Laporan diverifikasi, akan segera ditinjau tim teknis.', 3],
                ]],
            ['pelapor3', 'Keamanan', 'Kabel listrik menjuntai rendah',
                'Kabel listrik di gang dekat musala menjuntai sangat rendah dan hampir menyentuh kepala orang dewasa yang lewat.',
                'Gang Musala Al-Ikhlas, RT 02', 0, null, []],
        ];

        foreach ($data as [$reporter, $category, $title, $desc, $location, $daysAgo, $officer, $steps]) {
            $reporterId = $u[$reporter.'@pengaduan.test'];
            $time = Carbon::now()->subDays($daysAgo)->setTime(8, 0)->addMinutes(37 * ($daysAgo % 11));
            if ($time->isFuture()) {
                $time = Carbon::now()->subHours(2);
            }

            $complaint = new Complaint([
                'category_id' => $cat[$category],
                'title' => $title,
                'description' => $desc,
                'location' => $location,
                'incident_date' => $time->copy()->subDays(2)->toDateString(),
            ]);
            $complaint->user_id = $reporterId;
            $complaint->ticket_number = $service->generateTicketNumber($time);
            $complaint->status = S::Diajukan;
            $complaint->submitted_at = $time;
            $complaint->created_at = $time;
            $complaint->updated_at = $time;
            $complaint->save();

            $this->log($complaint, $reporterId, null, S::Diajukan, 'Pengaduan diajukan oleh pelapor.', $time);

            $current = S::Diajukan;
            foreach ($steps as $step) {
                [$new, $note, $hours] = $step;
                $time = $time->copy()->addHours($hours);
                if ($time->isFuture()) {
                    $time = Carbon::now()->subMinutes(30);
                }
                $new ??= $current;
                $this->log($complaint, $officer, $current, $new, $note, $time);
                $current = $new;
            }

            $complaint->status = $current;
            $complaint->assigned_to = $officer;
            $complaint->updated_at = $time;
            $complaint->timestamps = false;
            $complaint->save();
        }

        // Contoh penugasan oleh administrator pada laporan yang belum diproses.
        $pending = Complaint::where('status', S::Diajukan->value)->orderBy('id')->first();
        if ($pending) {
            $service->assign($pending, User::find($admin), User::find($p1));
        }
    }

    private function log(Complaint $c, int $userId, ?S $prev, S $new, string $note, Carbon $at): void
    {
        $update = new ComplaintUpdate([
            'user_id' => $userId,
            'previous_status' => $prev,
            'new_status' => $new,
            'note' => $note,
        ]);
        $update->complaint_id = $c->id;
        $update->created_at = $at;
        $update->updated_at = $at;
        $update->save();
    }
}
