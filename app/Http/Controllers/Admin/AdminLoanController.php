<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use App\Models\Payment; // Pastikan model Payment di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // Digunakan untuk perhitungan tanggal jatuh tempo

class AdminLoanController extends Controller
{
    /**
     * Menampilkan daftar pengajuan pinjaman yang statusnya 'pending_review'.
     * Ini adalah langkah [Review pengajuan & scoring] di flowchart admin.
     */
    public function index()
    {
        // Ambil semua pengajuan yang menunggu review, termasuk data user yang mengajukan
        $loans = LoanApplication::with('user')
            ->where('status', 'pending_review')
            ->latest() // Tampilkan yang terbaru di atas
            ->get();
            
        // Catatan: Anda perlu membuat view: resources/views/admin/loans/index.blade.php
        return view('admin.loans.index', compact('loans'));
    }

    /**
     * Memproses persetujuan atau penolakan pengajuan pinjaman.
     * Ini adalah logika utama untuk [Scoring & Approval] dan [Generate kontrak & set disbursement].
     */
    public function updateStatus(Request $request, LoanApplication $loan)
    {
        // Pastikan admin hanya dapat memproses pengajuan yang masih 'pending_review'
        if ($loan->status !== 'pending_review') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }
        
        $action = $request->input('action'); // Nilai: 'approve' atau 'reject'
        
        // --- LOGIKA PENOLAKAN (REJECT) ---
        if ($action === 'reject') {
            
            // Catat alasan & notifikasi penolakan
            $request->validate(['reason' => 'required|string|max:500']);
            
            $loan->status = 'rejected';
            $loan->rejection_reason = $request->reason;
            $loan->save();

            // TODO: Implementasikan notifikasi (email/in-app notification) ke user.
            
            return back()->with('warning', 'Pengajuan pinjaman ditolak. User akan menerima notifikasi.');
        }
        
        // --- LOGIKA PERSETUJUAN (APPROVE) ---
        if ($action === 'approve') {
            
            // Validasi data yang dibutuhkan untuk pencairan dan kontrak
            $request->validate([
                'disbursal_method' => 'required|string|in:bank_transfer,e_wallet', // Contoh
            ]);
            
            try {
                // Gunakan transaksi database untuk memastikan proses pencairan dan cicilan berhasil
                DB::transaction(function () use ($request, $loan) {
                    
                    // 1. Lakukan Scoring (Simulasi Sederhana)
                    // Di sini admin dapat mengisi data scoring, atau sistem menghitung secara otomatis
                    $loan->scoring_data = ['score' => 75, 'notes' => 'Lolos scoring minimal'];

                    // 2. Generate Kontrak & Set Disbursement
                    $loan->status = 'approved';
                    $loan->disbursal_method = $request->disbursal_method;
                    
                    // Hitung dan simpan detail kontrak
                    $loan->contract_details = $this->generateContract($loan); 
                    $loan->save();
                    
                    // 3. Buat jadwal pembayaran cicilan
                    $this->createPaymentSchedule($loan); 
                    
                    // TODO: Implementasikan logic pencairan dana ke rekening user
                });

            } catch (\Exception $e) {
                // Jika terjadi error (misalnya gagal membuat jadwal pembayaran)
                return back()->with('error', 'Gagal menyetujui pengajuan. Error: ' . $e->getMessage());
            }

            return back()->with('success', 'Pengajuan **berhasil disetujui**. Jadwal pembayaran telah dibuat dan pencairan dana dapat dilanjutkan.');
        }

        return back();
    }

    // ====================================================================
    //                         FUNGSI BANTUAN (HELPER)
    // ====================================================================

    /**
     * Menghitung dan menyimpan detail kontrak (bunga, cicilan, dll.).
     */
    private function generateContract(LoanApplication $loan): array
    {
        $interestRate = 0.02; // Bunga 2% per bulan
        $principal = $loan->amount;
        $tenor = $loan->tenor_months;
        
        $totalInterest = $principal * $interestRate * $tenor;
        $totalRepayment = $principal + $totalInterest;
        $monthlyPayment = $totalRepayment / $tenor;

        return [
            'interest_rate_monthly' => $interestRate,
            'total_interest' => round($totalInterest, 2),
            'total_repayment' => round($totalRepayment, 2),
            'monthly_installment' => round($monthlyPayment, 2),
            'disbursement_fee' => 0, // Tambahkan jika ada biaya pencairan
        ];
    }

    /**
     * Membuat entri jadwal pembayaran di tabel payments.
     * Ini adalah langkah untuk [Jadwal cicilan ditampilkan].
     */
    private function createPaymentSchedule(LoanApplication $loan): void
    {
        $contract = $this->generateContract($loan);
        $monthlyPayment = $contract['monthly_installment'];
        $tenor = $loan->tenor_months;
        
        // Tentukan jatuh tempo pertama (misal: Tanggal hari ini + 1 bulan)
        $dueDate = Carbon::now()->addMonth()->startOfDay(); 

        for ($i = 1; $i <= $tenor; $i++) {
            Payment::create([
                'loan_application_id' => $loan->id,
                'due_amount' => $monthlyPayment,
                'due_date' => $dueDate->format('Y-m-d'),
                'status' => 'due',
            ]);
            
            // Pindah ke bulan jatuh tempo berikutnya
            $dueDate->addMonth();
        }
    }
}