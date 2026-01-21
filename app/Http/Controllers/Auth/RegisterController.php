<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Tampilkan formulir registrasi.
     */
    public function showRegistrationForm()
    {
        return view('auth.register'); 
    }

    /**
     * Tangani permintaan registrasi pengguna baru.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'pin'      => ['required', 'numeric', 'digits:6'],
        ], [
            'pin.digits' => 'PIN harus berupa 6 digit angka.',
            'pin.confirmed' => 'Konfirmasi PIN tidak cocok.',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            // Menyimpan PIN yang sudah di-hash (keamanan finansial)
            'pin' => Hash::make($request->pin),
            // Kolom KYC status otomatis 'pending' karena default di DB
        ]);

        // Login user secara otomatis setelah registrasi
        Auth::login($user);

        // Arahkan ke dashboard/halaman KYC
        return redirect()->route('user.dashboard');
    }
}