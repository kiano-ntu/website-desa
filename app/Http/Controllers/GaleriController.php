<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    // API Publik - Daftar semua foto galeri
    public function index()
    {
        $galeri = Galeri::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $galeri
        ], 200);
    }

    // API Publik - Detail foto galeri
    public function show($id)
    {
        $galeri = Galeri::find($id);
        
        if (!$galeri) {
            return response()->json([
                'success' => false,
                'message' => 'Foto galeri tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $galeri
        ], 200);
    }

    // API Admin - Daftar galeri untuk admin
    public function adminIndex()
    {
        $galeri = Galeri::orderBy('created_at', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $galeri
        ], 200);
    }

    // API Admin - Simpan foto galeri baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // max 5MB untuk foto
            'tanggal' => 'nullable|date',
        ]);

        $data = [
            // ID akan digenerate otomatis di Model boot method
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal ?? date('Y-m-d'),
        ];

        // Handle upload foto (wajib)
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $namaFoto = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('uploads/galeri'), $namaFoto);
            $data['foto'] = $namaFoto;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Foto wajib diupload'
            ], 422);
        }

        $galeri = Galeri::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Foto galeri berhasil ditambahkan',
            'data' => $galeri
        ], 201);
    }

    // API Admin - Update foto galeri
    public function update(Request $request, $id)
    {
        $galeri = Galeri::find($id);
        
        if (!$galeri) {
            return response()->json([
                'success' => false,
                'message' => 'Foto galeri tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'tanggal' => 'nullable|date',
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tanggal' => $request->tanggal ?? $galeri->tanggal,
        ];

        // Handle upload foto baru (opsional saat update)
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($galeri->foto && file_exists(public_path('uploads/galeri/' . $galeri->foto))) {
                unlink(public_path('uploads/galeri/' . $galeri->foto));
            }

            $foto = $request->file('foto');
            $namaFoto = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('uploads/galeri'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $galeri->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Foto galeri berhasil diupdate',
            'data' => $galeri
        ], 200);
    }

    // API Admin - Hapus foto galeri
    public function destroy($id)
    {
        $galeri = Galeri::find($id);
        
        if (!$galeri) {
            return response()->json([
                'success' => false,
                'message' => 'Foto galeri tidak ditemukan'
            ], 404);
        }

        // Hapus foto jika ada
        if ($galeri->foto && file_exists(public_path('uploads/galeri/' . $galeri->foto))) {
            unlink(public_path('uploads/galeri/' . $galeri->foto));
        }

        $galeri->delete();

        return response()->json([
            'success' => true,
            'message' => 'Foto galeri berhasil dihapus'
        ], 200);
    }

    // API Publik - Filter galeri berdasarkan tanggal
    public function byTanggal($tanggal)
    {
        $galeri = Galeri::whereDate('tanggal', $tanggal)
                        ->orderBy('created_at', 'desc')
                        ->get();
        
        return response()->json([
            'success' => true,
            'data' => $galeri
        ], 200);
    }

    // API Publik - Search galeri
    public function search(Request $request)
    {
        $keyword = $request->get('q');
        
        $galeri = Galeri::where('judul', 'LIKE', "%{$keyword}%")
                        ->orWhere('deskripsi', 'LIKE', "%{$keyword}%")
                        ->orderBy('created_at', 'desc')
                        ->get();
        
        return response()->json([
            'success' => true,
            'data' => $galeri
        ], 200);
    }

    // API Publik - Daftar bulan/tahun yang ada foto
    public function periode()
    {
        $periode = Galeri::selectRaw('YEAR(tanggal) as year, MONTH(tanggal) as month, COUNT(*) as count')
                         ->whereNotNull('tanggal')
                         ->groupBy('year', 'month')
                         ->orderBy('year', 'desc')
                         ->orderBy('month', 'desc')
                         ->get();
        
        return response()->json([
            'success' => true,
            'data' => $periode
        ], 200);
    }

    // API Publik - Galeri terbaru (untuk homepage)
    public function latest($limit = 8)
    {
        $galeri = Galeri::orderBy('created_at', 'desc')
                        ->limit($limit)
                        ->get();
        
        return response()->json([
            'success' => true,
            'data' => $galeri
        ], 200);
    }

    // API Publik - Galeri random untuk showcase
    public function random($limit = 6)
    {
        $galeri = Galeri::inRandomOrder()
                        ->limit($limit)
                        ->get();
        
        return response()->json([
            'success' => true,
            'data' => $galeri
        ], 200);
    }

    // API Admin - Upload multiple photos
    public function uploadMultiple(Request $request)
    {
        $request->validate([
            'photos' => 'required|array|min:1|max:20',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'tanggal' => 'nullable|date',
        ]);

        $uploadedPhotos = [];
        $tanggal = $request->tanggal ?? date('Y-m-d');

        foreach ($request->file('photos') as $index => $foto) {
            $namaFoto = time() . '_' . uniqid() . '.' . $foto->getClientOriginalExtension();
            $foto->move(public_path('uploads/galeri'), $namaFoto);

            $data = [
                // ID akan digenerate otomatis di Model boot method
                'judul' => 'Foto Galeri ' . (date('Y-m-d H:i:s')) . ' #' . ($index + 1),
                'deskripsi' => 'Foto galeri Padukuhan Suru',
                'foto' => $namaFoto,
                'tanggal' => $tanggal,
            ];

            $galeri = Galeri::create($data);
            $uploadedPhotos[] = $galeri;
        }

        return response()->json([
            'success' => true,
            'message' => count($uploadedPhotos) . ' foto berhasil diupload',
            'data' => $uploadedPhotos
        ], 201);
    }

    // API Admin - Statistik galeri
    public function statistics()
    {
        $stats = [
            'total_photos' => Galeri::count(),
            'photos_this_month' => Galeri::whereMonth('created_at', date('m'))
                                         ->whereYear('created_at', date('Y'))
                                         ->count(),
            'photos_today' => Galeri::whereDate('created_at', today())->count(),
            'latest_upload' => Galeri::latest('created_at')->first()?->created_at,
            'oldest_upload' => Galeri::oldest('created_at')->first()?->created_at,
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ], 200);
    }
}