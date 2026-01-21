<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http; // Wajib ada untuk scan API

class KycController extends Controller
{
    // ==============================
    // TAMPILKAN FORM KYC
    // ==============================
    public function showKycForm()
    {
        $user = Auth::user();

        if ($user->kyc_status === 'verified') {
            return redirect()->route('user.dashboard')
                ->with('info', 'KYC Anda sudah diverifikasi.');
        }

        return view('user.kyc_form', compact('user'));
    }

    // ==============================
    // SIMPAN DATA KYC
    // ==============================
    public function storeKyc(Request $request)
    {
        $request->validate([
            'full_name'      => 'required|string|min:3|max:100',
            'nik'            => 'required|digits:16',
            'address'        => 'required|string',
            'job_title'      => 'required|string',
            'monthly_income' => 'required|numeric',
            'bank_name'      => 'required|string',
            'account_number' => 'required|string',
            'phone_number'   => 'required|string|min:10|max:15',
            'ktp_photo'      => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user = Auth::user();
        $filePath = $user->ktp_photo; 

        if ($request->hasFile('ktp_photo')) {
            $filePath = $request->file('ktp_photo')->store('ktp', 'public');
            $user->ktp_photo = $filePath;
        }

        $user->profile_data = json_encode([
            'full_name'      => $request->full_name,
            'nik'            => $request->nik,
            'address'        => $request->address,
            'job_title'      => $request->job_title,
            'monthly_income' => $request->monthly_income,
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'phone_number'   => $request->phone_number,
            'ktp_photo'      => $filePath,
        ]);

        $user->kyc_status = 'pending';
        $user->save();

        return redirect()->route('user.dashboard')
            ->with('success', 'Data KYC terkirim.');
    }

    // ==============================
    // SCAN KTP (VERSI API CLOUD)
    // ==============================
    public function scanKtp(Request $request)
    {
        $request->validate(['ktp_photo' => 'required|image|max:2048']);

        try {
            $file = $request->file('ktp_photo');
            
            // Mengirim file + Nama Asli agar API mengenali ekstensi
            $response = Http::asMultipart()
                ->attach('file', fopen($file->path(), 'r'), $file->getClientOriginalName())
                ->post('https://api.ocr.space/parse/image', [
                    'apikey'    => 'K87146088988957',
                    'language'  => 'auto',
                    'OCREngine' => '2',
                    'scale'     => 'true',
                ]);

            $result = $response->json();

            if (isset($result['ParsedResults'][0]['ParsedText'])) {
                $allText = $result['ParsedResults'][0]['ParsedText'];
                $cleanText = str_replace(["\n", "\r"], ' ', $allText);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'nama'      => $this->extractData($cleanText, '/Nama\s*[:\-\s]*([a-zA-Z\s]+)/i'),
                        'nik'       => $this->extractData(str_replace(' ', '', $cleanText), '/(\d{16})/'),
                        'alamat'    => $this->extractData($cleanText, '/Alamat\s*[:\-\s]*(.*)/i'),
                        'pekerjaan' => $this->extractData($cleanText, '/Pekerjaan\s*[:\-\s]*(.*)/i'),
                    ],
                    'raw' => $cleanText
                ]);
            }

            return response()->json([
                'success' => false, 
                'message' => 'Gagal scan: ' . ($result['ErrorMessage'][0] ?? 'Terjadi kesalahan sistem OCR.')
            ]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // ==============================
    // HELPER: EKSTRAKSI DATA REGEX
    // ==============================
    private function extractData($text, $pattern)
    {
        if (preg_match($pattern, $text, $matches)) {
            return trim($matches[1]);
        }
        return "";
    }
}