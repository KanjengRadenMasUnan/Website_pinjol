<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'pin' => null,

        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
        'message' => 'Registrasi Berhasil',
        'access_token' => $token,
        'token_type' => 'Bearer',
        'user' => $user
        ], 200);
    }

    // 2. LOGIN (Masuk)
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = User::where('email', $request->email)->first();

        // Cek password
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Email atau Password salah'
            ], 401);
        }

        // Hapus token lama (opsional, untuk keamanan)
        // $user->tokens()->delete();

        // Buat token baru
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login sukses',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'has_pin' => !is_null($user->pin), 
        ]
        ]);
    }

    public function updatePin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'pin' => 'required|digits:6|numeric',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => 'PIN salah', 'errors' => $validator->errors()], 
            422);
        }
        
        $user = $request->user();
        $user->pin = Hash::make($request->pin);
        $user->save();

        return response()->json
        (['message' => 'PIN berhasil dibuat']);
    }

    
    public function verifyPin(Request $request)
    {

    $request->validate(['pin' => 'required']);

    $user = $request->user();


    if (Hash::check($request->pin, $user->pin)) {
        return response()->json(['status' => 'success']);
    }

    return response()->json(['message' => 'PIN Salah'], 403);
    }

    public function logout(Request $request)
    {
        // Hapus token yang sedang dipakai
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Berhasil logout'
        ]);
    }

    // 4. USER PROFILE (Cek Data Diri)
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}