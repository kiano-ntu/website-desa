<?php

namespace App\Http\Controllers;

use App\Models\ProdukUnggulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukUnggulanController extends Controller
{
    // API Publik - Daftar semua Produk Unggulan
    public function index()
    {
        $produk = ProdukUnggulan::all();
        
        return response()->json([
            'success' => true,
            'data' => $produk
        ], 200);
    }

    // API Publik - Detail Produk Unggulan
    public function show($id)
    {
        $produk = ProdukUnggulan::find($id);
        
        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk unggulan tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $produk
        ], 200);
    }

    // API Admin - Daftar Produk Unggulan untuk admin
    public function adminIndex()
    {
        $produk = ProdukUnggulan::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $produk
        ], 200);
    }

    // API Admin - Simpan Produk Unggulan baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'nomor_kontak' => 'nullable|string|max:20',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'id' => ProdukUnggulan::generateId(),
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'nomor_kontak' => $request->nomor_kontak,
            'deskripsi' => $request->deskripsi,
        ];

        // Handle upload foto
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/produk'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $produk = ProdukUnggulan::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Produk unggulan berhasil ditambahkan',
            'data' => $produk
        ], 201);
    }

    // API Admin - Update Produk Unggulan
    public function update(Request $request, $id)
    {
        $produk = ProdukUnggulan::find($id);
        
        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk unggulan tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'nomor_kontak' => 'nullable|string|max:20',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'nomor_kontak' => $request->nomor_kontak,
            'deskripsi' => $request->deskripsi,
        ];

        // Handle upload foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($produk->foto && file_exists(public_path('uploads/produk/' . $produk->foto))) {
                unlink(public_path('uploads/produk/' . $produk->foto));
            }

            $foto = $request->file('foto');
            $namaFoto = time() . '_' . $foto->getClientOriginalName();
            $foto->move(public_path('uploads/produk'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $produk->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Produk unggulan berhasil diupdate',
            'data' => $produk
        ], 200);
    }

    // API Admin - Hapus Produk Unggulan
    public function destroy($id)
    {
        $produk = ProdukUnggulan::find($id);
        
        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk unggulan tidak ditemukan'
            ], 404);
        }

        // Hapus foto jika ada
        if ($produk->foto && file_exists(public_path('uploads/produk/' . $produk->foto))) {
            unlink(public_path('uploads/produk/' . $produk->foto));
        }

        $produk->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk unggulan berhasil dihapus'
        ], 200);
    }

    // API Publik - Filter Produk Unggulan berdasarkan kategori
    public function byKategori($kategori)
    {
        $produk = ProdukUnggulan::where('kategori', $kategori)->get();
        
        return response()->json([
            'success' => true,
            'data' => $produk
        ], 200);
    }

    // API Publik - Search Produk Unggulan
    public function search(Request $request)
    {
        $keyword = $request->get('q');
        
        $produk = ProdukUnggulan::where('nama_produk', 'LIKE', "%{$keyword}%")
                               ->orWhere('kategori', 'LIKE', "%{$keyword}%")
                               ->orWhere('deskripsi', 'LIKE', "%{$keyword}%")
                               ->get();
        
        return response()->json([
            'success' => true,
            'data' => $produk
        ], 200);
    }

    // API Publik - Daftar kategori Produk Unggulan
    public function kategori()
    {
        $kategori = ProdukUnggulan::select('kategori')
                                  ->distinct()
                                  ->pluck('kategori');
        
        return response()->json([
            'success' => true,
            'data' => $kategori
        ], 200);
    }

    // API Publik - Produk Unggulan terbaru (limit)
    public function latest($limit = 6)
    {
        $produk = ProdukUnggulan::orderBy('created_at', 'desc')
                               ->limit($limit)
                               ->get();
        
        return response()->json([
            'success' => true,
            'data' => $produk
        ], 200);
    }

    // API Publik - Produk Unggulan populer (bisa ditambahkan field views/likes)
    public function featured()
    {
        // Untuk sementara menggunakan data terbaru
        // Bisa ditambahkan logic untuk produk yang paling banyak dilihat
        $produk = ProdukUnggulan::orderBy('created_at', 'desc')
                               ->limit(3)
                               ->get();
        
        return response()->json([
            'success' => true,
            'data' => $produk
        ], 200);
    }
}