<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Keterangan perubahan:
     * - Login Sanctum (cookie-based).
     * - Me & Logout sesuai flow SPA.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email', 'password' => 'required|string|min:4'
        ]);

        if (!Auth::attempt($request->only('email','password'))) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $request->session()->regenerate();

        $user = $request->user();
        return response()->json(['user' => [
            'id'=>$user->id, 'name'=>$user->name, 'email'=>$user->email, 'role'=>$user->role
        ]]);
    }

    public function me(Request $request)
    {
        if (!$request->user()) return response()->json(['message'=>'Unauthenticated'], 401);
        $u = $request->user();
        return response()->json(['id'=>$u->id,'name'=>$u->name,'email'=>$u->email,'role'=>$u->role]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return response()->json(['message' => 'Logged out']);
    }
}
