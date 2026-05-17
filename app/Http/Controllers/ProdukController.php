<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produks = Produk::with('kategori')->latest()->paginate(10);
        return view('produk.index', compact('produks'));
    }
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('produk.create', compact('kategoris'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        
        $validated['slug'] = Str::slug($validated['nama'] . '-' . time());
        
        // Perbaikan penyimpanan gambar (semua operasi file di satu baris)
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName()); // DIGABUNGKAN
            
            $file->storeAs('products', $filename); // Simpan ke storage/app/public/products
            
            $validated['gambar'] = 'products/' . $filename; // Simpan path relatif ke DB
        }
        
        Produk::create($validated);
        
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }
    
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produk $produk)
    {
        $kategoris = Kategori::all();
        return view('produk.edit', compact('produk', 'kategoris'));
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        
        $validated['slug'] = Str::slug($validated['nama'] . '-' . time());
        
        // Perbaikan update gambar
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar && Storage::exists('public/' . $produk->gambar)) {
                Storage::delete('public/' . $produk->gambar); // DIGABUNGKAN
            }
            
            $file = $request->file('gambar');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName()); // DIGABUNGKAN
            
            $file->storeAs('products', $filename);
            $validated['gambar'] = 'products/' . $filename;
        }
        
        $produk->update($validated);
        
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Produk $produk)
    {
        if ($produk->gambar && Storage::exists('public/' . $produk->gambar)) {
            Storage::delete('public/' . $produk->gambar);
        }
        
        $produk->delete();
        
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}