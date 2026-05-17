<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKategori = Kategori::count();
        $totalProduk = Produk::count();
        return view('dashboard.index', compact(
            'totalKategori',
            'totalProduk'
        ));
    }
}
