<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     * Menampilkan semua kategori dalam bentuk tabel (halaman index).
     */
    public function index()
    {
        // Ambil data kategori terbaru dan paginasi 10 data per halaman
        $kategoris = Kategori::latest()->paginate(10);
        // Kirim data ke view
        return view('kategori.index', compact('kategoris'));
    }
    /**
     * Show the form for creating a new resource.
     * Menampilkan form tambah kategori.
     */
    public function create()
    {
        return view('kategori.create');
    }
    /**
     * Store a newly created resource in storage.
     * Menyimpan kategori baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $data = $request->validate([
            'nama' => 'required|string|max:100'
        ]);
        // Membuat slug unik dari nama kategori
        $data['slug'] = Str::slug($data['nama'] . '-' . time());
        // Simpan data ke database
        Kategori::create($data);
        return redirect()->route('kategori.index')->with('success', 'Kategori
berhasil ditambahkan');
    }
    /**
     * Show the form for editing the specified resource.
     * Menampilkan halaman edit kategori.
     */
    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }
    /**
     * Update the specified resource in storage.
     * Memperbarui data kategori yang sudah ada.
     */
    public function update(Request $request, Kategori $kategori)
    {
        // Validasi input
        $data = $request->validate([
            'nama' => 'required|string|max:100'
        ]);
        // Perbarui slug agar selalu unik
        $data['slug'] = Str::slug($data['nama'] . '-' . time());
        // Update data
        $kategori->update($data);
        return redirect()->route('kategori.index')->with('success', 'Kategori
berhasil diperbarui');
    }
    /**
     * Remove the specified resource from storage.
     * Menghapus kategori dari database.
     */
    public function destroy(Kategori $kategori)
    {
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori
berhasil dihapus');
    }
}
