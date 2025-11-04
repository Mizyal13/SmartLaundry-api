<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    /**
     * Keterangan perubahan:
     * - Middleware sederhana untuk membatasi akses hanya role ADMIN.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user || $user->role !== 'ADMIN') {
            return response()->json(['message' => 'Forbidden (ADMIN only)'], 403);
        }
        return $next($request);
    }
}
