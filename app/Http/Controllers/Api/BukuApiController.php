<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuApiController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategori')->get();

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diambil',
            'data' => $buku
        ], 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kd_buku' => 'required|string|max:10|unique:buku,kd_buku',
            'judul_buku' => 'required|string|max:150',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori' => 'required|string|exists:kategori,kd_kategori',
        ]);

        $buku = Buku::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data' => $buku
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'judul_buku' => 'required|string|max:150',
            'tahun_terbit' => 'required|digits:4',
            'kd_kategori' => 'required|string|exists:kategori,kd_kategori',
        ]);

        $buku->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diperbarui',
            'data' => $buku
        ], 200);
    }

    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil dihapus'
        ], 200);
    }
}