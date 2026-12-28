<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
     * [Modul 5 - Endpoint 1: Register]
     * POST /api/auth/register (Public)
     * Mendaftarkan pengguna baru dengan role default 'user'.
     * Password otomatis di-hash oleh cast 'hashed' di model User.
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password,
        ]);

        // Refresh model dari DB agar nilai default kolom 'role' ('user') ikut terbaca
        $user->refresh();

        return response()->json([
            'message' => 'User registered successfully',
            'user'    => new UserResource($user),
        ], 201);
    }

    /**
     * [Modul 5 - Endpoint 2: Login]
     * POST /api/auth/login (Public)
     * Memverifikasi email & password melalui guard 'api' (driver JWT).
     * Mengembalikan access token JWT jika valid, atau 401 jika kredensial salah.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only('email', 'password');

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        }

        return response()->json([
            'message' => 'Login successfully',
            'user'    => new UserResource(auth('api')->user()),
            'token'   => $token,
        ], 200);
    }

    /**
     * [Modul 5 - Endpoint 3: Me]
     * GET /api/auth/me (Protected - auth:api)
     * Mengembalikan profil pengguna yang sedang terautentikasi berdasarkan token JWT.
     */
    public function me(): JsonResponse
    {
        return response()->json([
            'user' => new UserResource(auth('api')->user()),
        ], 200);
    }

    /**
     * [Modul 5 - Endpoint 4: Logout]
     * POST /api/auth/logout (Protected - auth:api)
     * Memasukkan token JWT yang sedang dipakai ke blacklist sehingga tidak dapat digunakan lagi.
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Successfully logged out'
        ], 200);
    }
}
