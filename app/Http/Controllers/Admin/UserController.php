<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Pengelolaan akun pelapor, petugas, dan administrator. */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $role = UserRole::tryFrom((string) $request->query('role'));

        $users = User::query()
            ->when($role, fn ($q) => $q->role($role))
            ->when($request->query('q'), function ($q, $term) {
                $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"));
            })
            ->withCount(['complaints', 'assignedComplaints'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $counts = User::selectRaw('role, COUNT(*) as total')->groupBy('role')->pluck('total', 'role');

        return view('admin.users.index', compact('users', 'role', 'counts'));
    }

    public function create(Request $request): View
    {
        $user = new User;
        $user->role = UserRole::tryFrom((string) $request->query('role')) ?? UserRole::Pelapor;

        return view('admin.users.form', compact('user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', new Enum(UserRole::class)],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = new User($data);
        $user->role = UserRole::from($data['role']);
        $user->save();

        return redirect()->route('admin.users.index', ['role' => $user->role->value])
            ->with('success', "Akun {$user->role->label()} \"{$user->name}\" berhasil dibuat.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', new Enum(UserRole::class)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $newRole = UserRole::from($data['role']);

        if ($user->is($request->user()) && $newRole !== $user->role) {
            return back()->withInput()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $user->fill($data);
        $user->role = $newRole;
        $user->save();

        return redirect()->route('admin.users.index', ['role' => $user->role->value])
            ->with('success', "Akun \"{$user->name}\" berhasil diperbarui.");
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Menjaga integritas data: akun yang memiliki pengaduan atau riwayat tindak lanjut tidak dihapus.
        if ($user->complaints()->exists() || $user->complaintUpdates()->exists()) {
            return back()->with('error', "Akun \"{$user->name}\" tidak dapat dihapus karena memiliki data pengaduan atau riwayat tindak lanjut.");
        }

        $role = $user->role->value;
        $user->delete();

        return redirect()->route('admin.users.index', ['role' => $role])
            ->with('success', 'Akun berhasil dihapus.');
    }
}
