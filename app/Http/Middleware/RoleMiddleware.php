<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $role)
    {
        // Gunakan guard sanctum secara eksplisit
        $user = $request->user('sanctum');

        // Pastikan user sudah login
        if (!$user) {
            return response()->json(['message' => 'Silakan login terlebih dahulu'], 401);
        }

        // Cek role user
        if ($user->role !== $role) {
            return response()->json([
                'message' => 'Akses ditolak: hanya ' . $role . ' yang diizinkan'
            ], 403);
        }

        return $next($request);
    }
}
