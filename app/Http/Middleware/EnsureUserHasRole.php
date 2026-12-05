<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatasan akses berbasis role (RBAC) di level route.
 *
 * Pemakaian di routes/web.php:
 *   Route::middleware('role:admin')->...
 *   Route::middleware('role:admin,petugas')->...
 *
 * Alias 'role' didaftarkan di bootstrap/app.php.
 * Aturan per-data (mis. pelapor hanya boleh melihat pengaduannya sendiri)
 * ada di App\Policies\ComplaintPolicy.
 */
class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->hasRole(...$roles)) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
