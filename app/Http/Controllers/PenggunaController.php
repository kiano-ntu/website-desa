<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PenggunaController extends Controller
{
    public function login(Request $request)
    {
        // Validasi request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            // Cari pengguna berdasarkan email
            $pengguna = Pengguna::where('email', $request->email)->first();

            // Jika pengguna ditemukan dan password cocok
            if ($pengguna && Hash::check($request->password, $pengguna->password)) {

                // Buat token Sanctum
                $token = $pengguna->createToken('auth_token')->plainTextToken;

                // Log sukses login
                Log::info('Login berhasil untuk pengguna: ' . $pengguna->email);

                // Kirim response sukses
                return response()->json([
                    'success' => true,
                    'message' => 'Login berhasil',
                    'data' => [
                        'pengguna' => $pengguna,
                        'token' => $token,
                        'token_type' => 'Bearer'
                    ]
                ], 200);
            }

            // Log gagal login
            Log::warning('Login gagal untuk email: ' . $request->email);

            // Jika gagal, kirim response error
            return response()->json([
                'success' => false,
                'message' => 'Email atau password salah'
            ], 401);

        } catch (\Exception $e) {
            // Log error sistem
            Log::error('Error saat login: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // Dashboard data
    public function dashboard()
    {
        $totalUmkm = \App\Models\Umkm::count();
        
        return response()->json([
            'success' => true,
            'data' => [
                'total_umkm' => $totalUmkm,
                'pengguna' => Auth::user()
            ]
        ], 200);
    }

    // Logout API
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil'
        ], 200);
    }

    // Daftar pengguna
    public function index()
    {
        $pengguna = Pengguna::all();
        
        return response()->json([
            'success' => true,
            'data' => $pengguna
        ], 200);
    }

    // Simpan pengguna baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email',
            'password' => 'required|min:6',
        ]);

        $pengguna = Pengguna::create([
            'id' => Pengguna::generateId(),
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil ditambahkan',
            'data' => $pengguna
        ], 201);
    }

    // Detail pengguna
    public function show($id)
    {
        $pengguna = Pengguna::find($id);
        
        if (!$pengguna) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pengguna
        ], 200);
    }

    // Update pengguna
    public function update(Request $request, $id)
    {
        $pengguna = Pengguna::find($id);
        
        if (!$pengguna) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email,' . $id,
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->password) {
            $data['password'] = Hash::make($request->password);
        }

        $pengguna->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil diupdate',
            'data' => $pengguna
        ], 200);
    }

    // Hapus pengguna
    public function destroy($id)
    {
        $pengguna = Pengguna::find($id);
        
        if (!$pengguna) {
            return response()->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan'
            ], 404);
        }

        // Jangan hapus diri sendiri
        if ($pengguna->id === Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa menghapus akun sendiri'
            ], 403);
        }

        $pengguna->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pengguna berhasil dihapus'
        ], 200);
    }
}