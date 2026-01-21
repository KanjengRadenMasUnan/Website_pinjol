<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PaymentController extends Controller
{
    /**
     * Menerima simulasi pembayaran cicilan oleh user.
     */
    public function processPayment(Request $request, Payment $payment)
    {
        // 1. Verifikasi kepemilikan
        if ($payment->loanApplication->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // 2. Cek Status Pembayaran
        if ($payment->status === 'paid') {
            return back()->with('error', 'Cicilan ini sudah lunas.');
        }

        // 3. Update Status Cicilan (Anak)
        $payment->status = 'paid';
        $payment->payment_date = Carbon::now(); // Mencatat tanggal bayar
        $payment->payment_method = $request->input('method', 'Dummy VA Transfer'); 
        $payment->save();

        // ============================================================
        // 👇👇 TAMBAHAN LOGIC (SINKRONISASI STATUS INDUK) 👇👇
        // ============================================================
        
        // Ambil data pinjaman induk
        $loan = $payment->loanApplication;

        // Hitung total uang yang SUDAH masuk (termasuk yang barusan dibayar)
        $totalSudahDibayar = $loan->payments()->where('status', 'paid')->sum('due_amount');

        // Ambil target total tagihan (Pokok + Bunga)
        // Jika total_repayment null, pakai amount pokok
        $targetTagihan = $loan->total_repayment ?? $loan->amount;

        // Cek Apakah Lunas?
        // Kita pakai >= untuk antisipasi kelebihan bayar sedikit/pembulatan
        if ($totalSudahDibayar >= ($targetTagihan - 500)) { 
            // Jika total bayar sudah mencapai target (toleransi 500 perak)
            $loan->update([
                'status' => 'paid' // <--- INI YANG MENGUBAH STATUS DI ADMIN
            ]);
        } 
        else {
            // Logic Tambahan: Jika sebelumnya 'overdue' tapi sekarang nyicil,
            // cek apakah dia masih overdue atau sudah kembali lancar (opsional).
            // Untuk simpelnya, biarkan status tetap 'active' atau 'overdue' sesuai cronjob.
        }
        
        // ============================================================

        return back()->with('success', 'Pembayaran cicilan berhasil dicatat.');
    }
}