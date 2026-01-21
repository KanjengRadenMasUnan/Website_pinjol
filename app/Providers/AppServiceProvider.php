<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule; // Import Schedule
use App\Models\Payment; // Import Model Payment
use Illuminate\Support\Facades\DB; // Opsional: jika menggunakan query builder

class AppServiceProvider extends ServiceProvider
{
    // ... metode register ...

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule): void
    {
        // Panggil closure/anonim function untuk logika monitoring
        $schedule->call(function () {
            
            // Mencari semua pembayaran yang statusnya 'due' dan tanggal jatuh temponya telah lewat
            $latePayments = Payment::where('status', 'due')
                ->whereDate('due_date', '<', now()) // Jatuh tempo sebelum hari ini
                ->get();

            foreach ($latePayments as $payment) {
                
                // 1. Update status ke 'late'
                // 2. Hitung Denda + reminder 
                $penaltyRate = 0.005; // Contoh: Denda 0.5% dari jumlah cicilan
                
                $payment->status = 'late';
                $payment->penalty_amount = $payment->due_amount * $penaltyRate; 
                $payment->save();

                // TODO: Implementasikan logika pengiriman reminder (Email/Notifikasi)
                // Contoh: Mail::to($payment->loan->user)->send(new LatePaymentReminder($payment));
            }
        })
        // Tentukan jadwal eksekusi
        ->daily() // Jalankan setiap hari
        ->at('01:00'); // Pada jam 1 pagi (WIB)
    }
}