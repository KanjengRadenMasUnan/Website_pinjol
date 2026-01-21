<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login'); 
    }

    // Tahap 1: Cek Password
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => true,
                'needs_pin' => true,
                'email' => $request->email
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Kredensial tidak cocok dengan data kami.'
        ], 422);
    }

    // Tahap 2: Verifikasi PIN (Inilah yang tadi error 401)
    public function verifyPin(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'pin' => 'required|numeric|digits:6',
    ]);

    $user = User::where('email', $request->email)->first();

    // Gunakan Hash::check untuk memverifikasi PIN yang di-hash
    if ($user && Hash::check($request->pin, $user->pin)) {
        Auth::login($user, $request->boolean('remember'));
        
        // Sangat penting: Regenerate session agar login resmi tercatat
        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'redirect' => route('welcome') // Pastikan route ini benar
        ], 200);
    }

    return response()->json([
        'success' => false,
        'message' => 'PIN yang Anda masukkan salah.'
    ], 422);
    }

    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/'); 
    }
}