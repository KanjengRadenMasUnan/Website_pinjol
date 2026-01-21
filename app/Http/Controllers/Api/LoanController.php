<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoanApplication;
use Illuminate\Support\Facades\Validator;

class LoanController extends Controller
{
    public function store(Request $request)
    {
        \Log::info('Dari Flutter:', $request->all());
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:1000000',
            'duration' => 'required|numeric|min:1', // Di Flutter namanya 'duration'
            'reason' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Data tidak valid', 'errors' => $validator->errors()], 422);
        }

        $user = $request->user();

        $activeLoan = LoanApplication::where('user_id', $user->id)
                          ->where('status', 'pending')
                          ->first();

        if ($activeLoan) {
            return response()->json(['message' => 'Anda masih memiliki pengajuan yang sedang diproses.'], 400);
        }

        // 3. Simpan ke Database (Mapping Data)
        // Di sini kita cocokkan nama dari Flutter ke nama di Database Anda
        try {
            $user = $request->user();

            $loan = LoanApplication::create([
                'user_id' => $user->id,
                'amount' => $request->amount,
                'tenor_months' => $request->duration, 
                'status' => 'pending',
                'reason' => $request->reason,
                'scoring_data' => [],
                'contract_details' => [], 
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Pengajuan berhasil dikirim.',
                'data' => $loan
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Gagal menyimpan pengajuan pinjaman: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan ke database', $e->getMessage()
            ], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $loans = \App\Models\LoanApplication::where('user_id', $request->user()->id)
                    ->orderBy('created_at', 'desc')
                    ->get();
            return response()->json([
            'status' => 'success',
            'data' => $loans
        ]);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
}
}