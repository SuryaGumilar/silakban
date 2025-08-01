<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::guard('pengguna')->check()) {
            return redirect('/login');
        }

        $pengguna = Auth::guard('pengguna')->user();

        if (!in_array($pengguna->role, $roles)) {
            abort(403, 'Maaf, Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}