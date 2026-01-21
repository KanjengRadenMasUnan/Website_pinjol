<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoanController extends Controller
{
    // 1. GET (Lihat Daftar Pinjaman Saya)
    public function index(Request $request)
    {
        // Ambil user yang sedang login
        $user = $request->user();

        // Ambil data pinjaman milik user tersebut
        $loans = LoanApplication::where('user_id', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get();

        return response()->json([
            'status' => 'success',
            'data' => $loans
        ]);
    }

    // 2. POST (Ajukan Pinjaman Baru)
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:500000', // Minimal pinjam 500rb
            'duration' => 'required|integer|min:1',     // Minimal 1 bulan
            'reason' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Simpan ke database
        $loan = LoanApplication::create([
            'user_id' => $request->user()->id, // ID user dari token
            'amount' => $request->amount,
            'duration' => $request->duration,
            'reason' => $request->reason,
            'status' => 'pending', // Default status
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pengajuan berhasil dikirim',
            'data' => $loan
        ], 201);
    }
}