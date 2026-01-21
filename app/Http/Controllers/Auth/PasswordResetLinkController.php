<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class PasswordResetLinkController extends Controller
{
    /**
     * Tampilkan halaman lupa password (forgot-password.blade.php yang sudah kamu buat)
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Proses permintaan reset password
     */
    public function store(Request $request)
    {
        // Validasi email
        $request->validate([
            'email' => 'required|email'
        ]);

        // Kirim link reset password ke email user
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Jika sukses → tampilkan notifikasi sukses (session('status'))
        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __('Link reset password telah dikirim ke email Anda.'));
        }

        // Jika email tidak ditemukan atau gagal
        return back()->withErrors([
            'email' => __($status)
        ]);
    }
}
