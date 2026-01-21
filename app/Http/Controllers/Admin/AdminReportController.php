<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoanApplication;

class AdminReportController extends Controller
{
    public function index()
    {        
        $loans = LoanApplication::with('user')
            ->whereIn('status', ['approved', 'active', 'overdue']) 
            ->orderBy('due_date', 'asc') // Urutkan dari yang paling mendekati jatuh tempo
            ->paginate(10);
        
        return view('admin.reports.index', compact('loans'));
    }

    public function show(LoanApplication $loan)
    {
        // 1. Ambil data pembayaran yang SUKSES saja
        $loan->load(['user', 'payments' => function($q) {
            $q->where('status', 'paid'); // Sesuaikan status di tabel payment Anda (paid/success)
        }]);

        // 2. Hitung Tagihan Bulanan (Total Tagihan / Tenor)
        // Jika total_repayment kosong, gunakan amount (pokok)
        $totalTagihan = $loan->total_repayment ?? $loan->amount;
        $cicilanPerBulan = $totalTagihan / $loan->tenor_months;

        // 3. Hitung berapa total uang yang sudah masuk
        $totalTerbayar = $loan->payments->sum('due_amount');
        return view('admin.reports.show', compact('loan', 'cicilanPerBulan', 'totalTerbayar'));
    }
}
