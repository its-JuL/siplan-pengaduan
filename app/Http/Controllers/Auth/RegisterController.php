<?php

namespace App\Http\Controllers\Auth;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Pendaftaran mandiri khusus untuk PELAPOR (masyarakat).
 * Akun petugas & administrator hanya dapat dibuat oleh administrator.
 */
class RegisterController extends Controller
{
    public function show(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = new User($data);
        $user->role = UserRole::Pelapor; // role dipaksa, tidak diambil dari input
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pelapor.dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang, '.$user->name.'!');
    }
}
