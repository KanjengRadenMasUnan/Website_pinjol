<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminKycController extends Controller
{
    // Tampilkan daftar user yang perlu diverifikasi
    public function index()
    {
        // Ambil user pending KYC + relasi pinjaman
        $usersToVerify = User::where('kyc_status', 'pending')
            ->with('loanApplications') // ← WAJIB DITAMBAHKAN
            ->get();

        return view('admin.kyc.index', compact('usersToVerify'));
    }

    // Proses verifikasi (verify/reject)
    public function updateStatus(Request $request, User $user)
    {
        $action = $request->input('action'); // 'verify' atau 'reject'
        
        if ($action === 'verify') {
            $user->kyc_status = 'verified';
            $user->save();

            return back()->with('success', 'KYC user berhasil diverifikasi.');
        }

        if ($action === 'reject') {
            $request->validate(['reason' => 'required']);

            $user->kyc_status = 'rejected';
            $user->rejection_reason = $request->reason;
            $user->save();

            return back()->with('warning', 'KYC user ditolak. Alasan dicatat.');
        }
        
        return back();
    }
}
