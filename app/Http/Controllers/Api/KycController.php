<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class KycController extends Controller
{
    public function submit(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'full_name'      => 'required|string',
            'nik'            => 'required|string',
            'address'        => 'required|string',
            'job_title'      => 'required|string',
            'monthly_income' => 'required|numeric',
            'bank_name'      => 'required|string',
            'account_number' => 'required|string',
            'phone_number'   => 'required|string',
            'ktp_photo'      => 'nullable|image|max:2048', 
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Data tidak valid', 'errors' => $validator->errors()], 422);
        }

        $user = $request->user();
        $ktpPath = null;

        // 2. Upload Foto (Jika ada)
        if ($request->hasFile('ktp_photo')) {
            // Cek path lama dari JSON profile_data
            $oldProfile = $user->profile_data;
            if (isset($oldProfile['ktp_photo']) && Storage::disk('public')->exists($oldProfile['ktp_photo'])) {
                Storage::disk('public')->delete($oldProfile['ktp_photo']);
            }
            $ktpPath = $request->file('ktp_photo')->store('kyc', 'public');
        
            $user->ktp_photo = $ktpPath; 
        }

        // 3. Update Nomor HP (Karena kolom phone_number ADA di tabel users)
        $user->phone_number = $request->phone_number;

        // 4. Masukkan data yang TIDAK ADA KOLOMNYA ke dalam JSON Array
        //    (full_name, nik, address, dll masuk sini semua)
        $kycData = [
            'full_name'      => $request->full_name,
            'nik'            => $request->nik,
            'address'        => $request->address,
            'job_title'      => $request->job_title,
            'monthly_income' => $request->monthly_income,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'ktp_photo'      => $ktpPath ?? ($user->profile_data['ktp_photo'] ?? null),
            'submitted_at'   => now()->toDateTimeString()
        ];

        // 5. Simpan JSON ke kolom profile_data
        //    Pastikan User.php sudah ada casts 'profile_data' => 'array'
        $currentProfile = $user->profile_data ?? []; 
        $user->profile_data = array_merge($currentProfile, $kycData);

        // 6. Update Status
        $user->kyc_status = 'pending'; 

        // 7. Simpan (Save)
        //    JANGAN gunakan $user->update($request->all()) <-- INI PENYEBAB ERRORNYA
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Data KYC berhasil dikirim.',
            'data' => $user
        ]);
    }

    public function status(Request $request) {
        $user = $request->user();

        if ($user->kyc_status == 'verified' || $user->kyc_status == 'approved') {
            return response()->json(['kyc_status' => 'verified']);
        }

        $profile = $user->profile_data ?? [];
        $nik = $profile['nik'] ?? null;

        $hasPhoto = !empty($user->ktp_photo) || !empty($profile['ktp_photo'] ?? null);

         // Cek apakah data KYC sudah pernah diisi
        if (empty($nik) || !$hasPhoto) {
            return response()->json(['kyc_status' => 'none']);
            }
            
        return response()->json([
        'kyc_status' => $user->kyc_status ?? 'none'
        ]);
        }
    }