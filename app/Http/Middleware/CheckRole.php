<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     * [Modul 5 - Otorisasi Berbasis Role (RBAC)]
     * Memeriksa apakah pengguna yang sedang login (melalui guard 'api') memiliki salah satu role yang diizinkan.
     * Contoh penggunaan di route: ->middleware(['auth:api', 'role:creator'])
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = auth('api')->user();

        // Jika belum terautentikasi (token tidak ada/tidak valid), kembalikan 401 Unauthorized
        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        }

        // Jika sudah login, tetapi role pengguna tidak termasuk dalam daftar role yang diizinkan,
        // kembalikan 403 Forbidden
        if (!in_array($user->role, $roles)) {
            return response()->json([
                'message' => 'Forbidden. Anda tidak memiliki hak akses untuk endpoint ini.'
            ], 403);
        }

        return $next($request);
    }
}
