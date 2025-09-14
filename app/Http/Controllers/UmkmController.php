<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UmkmController extends Controller
{
    // API Publik - Daftar semua UMKM
    public function index()
    {
        $umkm = Umkm::all();
        
        return response()->json([
            'success' => true,
            'data' => $umkm
        ], 200);
    }

    // API Publik - Detail UMKM
    public function show($id)
    {
        $umkm = Umkm::find($id);
        
        if (!$umkm) {
            return response()->json([
                'success' => false,
                'message' => 'UMKM tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $umkm
        ], 200);
    }

    // API Admin - Daftar UMKM untuk admin
    public function adminIndex()
    {
        $umkm = Umkm::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $umkm
        ], 200);
    }

    // API Admin - Simpan UMKM baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string|max:20',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'id' => Umkm::generateId(),
            'nama_usaha' => $request->nama_usaha,
            'pemilik' => $request->pemilik,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ];

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/umkm'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $umkm = Umkm::create($data);

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil ditambahkan',
            'data' => $umkm
        ], 201);
    }

    // API Admin - Update UMKM
    public function update(Request $request, $id)
    {
        $umkm = Umkm::find($id);
        
        if (!$umkm) {
            return response()->json([
                'success' => false,
                'message' => 'UMKM tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'alamat' => 'required|string',
            'telepon' => 'nullable|string|max:20',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'nama_usaha' => $request->nama_usaha,
            'pemilik' => $request->pemilik,
            'alamat' => $request->alamat,
            'telepon' => $request->telepon,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ];

        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($umkm->foto && file_exists(public_path('uploads/umkm/' . $umkm->foto))) {
                unlink(public_path('uploads/umkm/' . $umkm->foto));
            }

            $foto = $request->file('foto');
            $namaFoto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/umkm'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $umkm->update($data);

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil diupdate',
            'data' => $umkm
        ], 200);
    }

    // API Admin - Hapus UMKM
    public function destroy($id)
    {
        $umkm = Umkm::find($id);
        
        if (!$umkm) {
            return response()->json([
                'success' => false,
                'message' => 'UMKM tidak ditemukan'
            ], 404);
        }

        // Hapus foto jika ada
        if ($umkm->foto && file_exists(public_path('uploads/umkm/' . $umkm->foto))) {
            unlink(public_path('uploads/umkm/' . $umkm->foto));
        }

        $umkm->delete();

        return response()->json([
            'success' => true,
            'message' => 'UMKM berhasil dihapus'
        ], 200);
    }

    // API Publik - Filter UMKM berdasarkan kategori
    public function byKategori($kategori)
    {
        $umkm = Umkm::where('kategori', $kategori)->get();
        
        return response()->json([
            'success' => true,
            'data' => $umkm
        ], 200);
    }

    // API Publik - Search UMKM
    public function search(Request $request)
    {
        $keyword = $request->get('q');
        
        $umkm = Umkm::where('nama_usaha', 'LIKE', "%{$keyword}%")
                    ->orWhere('pemilik', 'LIKE', "%{$keyword}%")
                    ->orWhere('kategori', 'LIKE', "%{$keyword}%")
                    ->get();
        
        return response()->json([
            'success' => true,
            'data' => $umkm
        ], 200);
    }

    // API Publik - Daftar kategori UMKM
    public function kategori()
    {
        $kategori = Umkm::select('kategori')
                        ->distinct()
                        ->pluck('kategori');
        
        return response()->json([
            'success' => true,
            'data' => $kategori
        ], 200);
    }
}