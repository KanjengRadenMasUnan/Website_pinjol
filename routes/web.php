<?php

use Illuminate\Support\Facades\Route;

// --- Imports Controllers ---

// Controller Otentikasi User
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController; // <--- DITAMBAHKAN

// Controller User (Peminjam/CS)
use App\Http\Controllers\KycController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\PaymentController;

// Controller Admin
use App\Http\Controllers\Admin\AdminLoginController;
use App\Http\Controllers\Admin\AdminKycController;
use App\Http\Controllers\Admin\AdminLoanController;
use App\Http\Controllers\Admin\AdminReportController;

// ----------------------------------------------------------------------
// 1. RUTE GUEST (Tidak memerlukan login: Registrasi, Login User)
// ----------------------------------------------------------------------

// Halaman utama
Route::get('/', function () {return view('welcome'); })->name('welcome');
Route::get('/debug-ocr', function() {
    $newClass = '\Google\Cloud\Vision\V1\Client\ImageAnnotatorClient';
    
    if (class_exists($newClass)) {
        return response()->json([
            'status' => 'SUKSES',
            'message' => 'Library ditemukan di namespace baru (V1\Client).',
            'path' => (new \ReflectionClass($newClass))->getFileName()
        ]);
    } else {
        return response()->json([
            'status' => 'GAGAL',
            'message' => 'Class tetap tidak terdeteksi oleh Autoloader.',
            'suggestion' => 'Jalankan "composer dump-autoload" di terminal Laragon.'
        ]);
    }
});



Route::middleware('guest')->group(function () {
    
    Route::post('login/verify-pin', [AuthenticatedSessionController::class, 'verifyPin'])->name('login.pin');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    
    // Registrasi
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // Lupa Password (Kirim Email)
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    // 🚨 YANG BELUM ADA (INILAH PENYEBAB ERROR)
    // Reset Password (Token)
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\NewPasswordController::class, 'create'])
        ->name('password.reset');

    // Submit Password Baru
    Route::post('/reset-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'store'])
        ->name('password.update');
});


// ----------------------------------------------------------------------
// 2. RUTE ADMIN (Menggunakan guard 'admin' & middleware 'admin.auth')
// ----------------------------------------------------------------------

Route::prefix('admin')->group(function () {
    
    // Rute Login Admin
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'login']);
    
    // Rute yang Diproteksi oleh Admin
    Route::middleware(['admin.auth'])->group(function () {
        
        // Logout Admin
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
        
        // Dashboard
        Route::get('/dashboard', fn() => view('admin.dashboard'))->name('admin.dashboard');

        // Verifikasi KYC (Verifikasi User)
        Route::get('/kyc', [AdminKycController::class, 'index'])->name('admin.kyc.index');
        Route::post('/kyc/{user}/status', [AdminKycController::class, 'updateStatus'])->name('admin.kyc.update');

        // Review Pengajuan Pinjaman
        Route::get('/pengajuan', [AdminLoanController::class, 'index'])->name('admin.loans.index');
        Route::post('/pengajuan/{loan}/status', [AdminLoanController::class, 'updateStatus'])->name('admin.loans.update');

        // Pelaporan (Skeleton)
        Route::get('/laporan', [AdminReportController::class, 'index'])->name('admin.reports.index');
        Route::get('/laporan/{loan}', [AdminReportController::class, 'show'])->name('admin.reports.show');
        });
});


// ----------------------------------------------------------------------
// 3. RUTE USER (Membutuhkan login: Menggunakan middleware 'auth')
// ----------------------------------------------------------------------

Route::middleware(['auth'])->group(function () {
    
    // Logout User
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout'); 
    
    // Dashboard User (Menampilkan status pinjaman/riwayat)
    Route::get('/dashboard', [LoanController::class, 'showStatus'])->name('user.dashboard');
    
    // Alur KYC (Isi profil + KYC)
    Route::get('/kyc', [KycController::class, 'showKycForm'])->name('kyc.form');
    Route::post('/kyc', [KycController::class, 'storeKyc'])->name('kyc.store');

    // Alur Pengajuan Pinjaman
    Route::get('/pinjaman/ajukan', [LoanController::class, 'create'])->name('loan.create');
    Route::post('/pinjaman', [LoanController::class, 'store'])->name('loan.store');
    
    // Alur Pembayaran Cicilan
    Route::post('/cicilan/{payment}/bayar', [PaymentController::class, 'processPayment'])->name('payment.process');

        
    // Profil User
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');

    Route::post('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    Route::post('/kyc/scan-ktp', [KycController::class, 'scanKtp'])->name('kyc.scan');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');
    
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\NewPasswordController::class, 'create'])
        ->name('password.reset');

    // Submit Password Baru
    Route::post('/reset-password', [App\Http\Controllers\Auth\NewPasswordController::class, 'store'])
        ->name('password.update');
});