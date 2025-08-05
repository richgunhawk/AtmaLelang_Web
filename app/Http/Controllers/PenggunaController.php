<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PenggunaController extends Controller
{
    public function registerAPI(Request $request)
    {
        // Validasi input data
        $request->validate([
            'username' => 'required|string|max:255|unique:penggunas',
            'email' => 'required|string|email|max:255|unique:penggunas',
            'no_telp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'password' => 'required|string|min:6|confirmed',
        ]);

        // Proses penyimpanan data pengguna
        try {
            $user = Pengguna::create([
                'username' => $request['username'],
                'email' => $request['email'],
                'no_telp' => $request['no_telp'],
                'alamat' => $request['alamat'],
                'password' => Hash::make($request['password']),
            ]);

            // Mengembalikan respons sukses
            return response()->json([
                'message' => 'User successfully registered',
                'data' => $user,
            ], 201);
        } catch (\Exception $e) {
            // Menangani jika terjadi kesalahan
            Log::error('Error during registration', ['error' => $e->getMessage()]);

            return response()->json([
                'message' => 'Failed to register user',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function loginAPI(Request $request)
    {
        // Validasi input data
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'password' => 'required|string|min:6',
        ]);

        $adminUsername = 'admin';
        $adminPassword = 'admin123';

        if ($validated['username'] === $adminUsername && $validated['password'] === $adminPassword) {
            $admin = Admin::where('username', $adminUsername)->first();

            if (!$admin) {
                $admin = Admin::create([
                    'username' => $adminUsername,
                    'password' => Hash::make($adminPassword), // Meng-hash password admin
                    'role' => 'admin', 
                ]);
            }

            $token = $admin->createToken('Admin API Token')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'admin' => [
                    'username' => $admin->username,
                ],
                'role' => 'admin',
                'token' => $token, 
            ], 200);
        }

        // Jika bukan admin, lanjut cek pengguna biasa
        $user = Pengguna::where('username', $validated['username'])->first();

        // Verifikasi password pengguna
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'message' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Buat token untuk pengguna biasa
        $token = $user->createToken('User API Token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => [
                'id' => $user->id,
                'username' => $user->username,
                'email' => $user->email,
                'no_telp' => $user->no_telp,
                'alamat' => $user->alamat,
            ],
            'role' => 'user',
            'token' => $token, // Token untuk autentikasi
        ], 200);
    }

    public function showUserProfile(Request $request)
    {
        // Ambil data pengguna yang sedang login
        $pengguna = $request->user();

        return response()->json([
            'message' => 'Data pengguna berhasil diambil.',
            'pengguna' => [
                'username' => $pengguna->username,
                'email' => $pengguna->email,
                'no_telp' => $pengguna->no_telp,
                'alamat' => $pengguna->alamat,
            ],
        ], 200);
    }

    public function updateUserPassword(Request $request)
    {
        $validated = $request->validate([
            'old_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);
    
        $user = $request->user();
    
        // Verifikasi password lama
        if (!Hash::check($validated['old_password'], $user->password)) {
            return response()->json([
                'errors' => ['old_password' => 'Password lama tidak cocok.']
            ], 400);
        }
    
        // Update password
        $user->password = Hash::make($validated['password']);
        $user->save();
    
        return response()->json([
            'message' => 'Password berhasil diubah.'
        ], 200);
    }

    public function deleteUserAccount(Request $request)
    {
        try {
            // Ambil pengguna yang sedang login
            $user = $request->user();

            if ($user) {
                // Hapus semua token pengguna
                $user->tokens()->delete();

                // Hapus data pengguna dari database
                $user->delete();

                return response()->json(['message' => 'Account successfully deleted.'], 200);
            }

            return response()->json(['message' => 'User not found.'], 404);
        } catch (\Exception $e) {
            // Log error jika terjadi kesalahan
            Log::error('Error deleting account:', ['error' => $e->getMessage()]);

            return response()->json(['message' => 'Failed to delete account.'], 500);
        }
    }
}