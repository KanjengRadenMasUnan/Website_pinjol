<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LoanController;

// --- ROUTE PUBLIK (Bisa diakses tanpa login) ---
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// --- ROUTE PRIVAT (Harus kirim Token) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth User
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Loans (Pinjaman)
    Route::get('/loans', [LoanController::class, 'index']); // Lihat history
    Route::post('/loans', [LoanController::class, 'store']); // Ajukan baru

});