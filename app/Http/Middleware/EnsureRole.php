<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian di rute: EnsureRole::class.':super_admin,admin'
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            abort(403, 'Akun Anda tidak aktif. Silakan hubungi admin yayasan.');
        }

        if (! in_array($user->role, $roles, true)) {
            if ($user->isParent() && ! in_array('parent', $roles, true)) {
                abort(403, 'Anda sedang masuk menggunakan akun orang tua/wali PPDB. Keluar terlebih dahulu, lalu masuk melalui halaman login admin.');
            }

            abort(403, 'Peran akun Anda ('.$user->roleLabel().') tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}