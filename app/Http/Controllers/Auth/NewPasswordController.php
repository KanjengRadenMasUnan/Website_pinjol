<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class NewPasswordController extends Controller
{
    /**
     * Tampilkan halaman form reset password (dari link email)
     */
    public function create(string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request()->email,
        ]);
    }

    /**
     * Proses update password baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Reset password
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                // Update password user
                $user->forceFill([
                    'password' => Hash::make($request->password),
                ])->save();
            }
        );

        // Jika berhasil
        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')
                ->with('status', 'Password Anda berhasil direset. Silakan login dengan password baru.');
        }

        // Jika gagal
        return back()->withErrors([
            'email' => __($status),
        ]);
    }
}
