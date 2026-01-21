<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoanController extends Controller
{
    /**
     * Tampilkan formulir pengajuan pinjaman
     */
    public function create()
    {
        $user = Auth::user();

        // 1. Jika user belum pernah mengisi KYC
        if ($user->kyc_status === null) {
            return redirect()->route('kyc.form')
                ->with('error', 'Lengkapi data KYC terlebih dahulu sebelum mengajukan pinjaman.');
        }

        // 2. Jika KYC pending
        if ($user->kyc_status === 'pending') {
            return redirect()->route('kyc.form')
                ->with('error', 'KYC Anda sedang ditinjau oleh admin. Silakan tunggu.');
        }

        // 3. Jika KYC ditolak
        if ($user->kyc_status === 'rejected') {
            return redirect()->route('kyc.form')
                ->with('error', 'KYC Anda ditolak. Silakan perbarui data KYC Anda.');
        }

        // 4. Jika belum verified
        if ($user->kyc_status !== 'verified') {
            return redirect()->route('kyc.form')
                ->with('error', 'Anda harus menyelesaikan verifikasi KYC terlebih dahulu.');
        }

        // 5. Cek pinjaman aktif
        $activeLoan = LoanApplication::where('user_id', $user->id)
            ->whereIn('status', ['pending_review', 'approved'])
            ->exists();

        if ($activeLoan) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda masih memiliki pinjaman aktif atau sedang dalam proses review.');
        }

        // 6. TAMPILKAN FORM
        return view('user.loan_create', [
            'user' => $user
        ]);
    }

    /**
     * Simpan pengajuan pinjaman
     */
    public function store(Request $request)
    {
        // PERBAIKAN: Menampung hasil validasi ke variabel $validated agar tidak Undefined
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1000000',
            'tenor' => 'required|integer|in:3,6,12',
            'purpose' => 'nullable|string', 
            'pin' => 'required' 
        ]);

        $monthlyRates = [
            3 => 0.025, // 4
            6 => 0.04,  // 4.0%
            12 => 0.06  // 6.0%
        ];
        
        $principal = $validated['amount'];
        $tenor = $validated['tenor'];
        $rate = $monthlyRates[$tenor];

        // Perhitungan (Jika ingin digunakan untuk kolom lain di DB, jika tidak ini bisa dihapus)
        $totalInterest = $principal * $rate * $tenor;
        $adminFee = $principal * 0.01;
        $totalRepayment = $principal + $totalInterest + $adminFee;
        $installment = $totalRepayment / $tenor;

        $user = Auth::user();

        // Validasi PIN (Harus sebelum simpan ke database)
        if (!Hash::check($request->pin, $user->pin)) {
            return back()->with('error', 'PIN salah, transaksi dibatalkan.');
        }

        // Double check KYC verified
        if ($user->kyc_status !== 'verified') {
            return redirect()->route('kyc.form')
                ->with('error', 'Aksi diblokir. Akun Anda belum terverifikasi.');
        }

        // Double check tidak ada pinjaman aktif
        $activeLoan = LoanApplication::where('user_id', $user->id)
            ->whereIn('status', ['pending_review', 'approved'])
            ->exists();

        if ($activeLoan) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda masih memiliki pinjaman aktif.');
        }

        // Simpan pengajuan pinjaman
        LoanApplication::create([
            'user_id' => $user->id,
            'amount' => $validated['amount'],
            'tenor_months' => $validated['tenor'], 
            'purpose' => $validated['purpose'],
            'status' => 'pending_review',
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Pengajuan pinjaman berhasil diajukan. Menunggu review admin.');
    }

    /**
     * Tampilkan status & riwayat pinjaman
     */
    public function showStatus()
    {
        $loans = Auth::user()
            ->loanApplications() // Pastikan relasi di Model User sudah benar
            ->with('payments')
            ->latest()
            ->paginate(5);

        return view('user.loan_status', compact('loans'));
    }
}