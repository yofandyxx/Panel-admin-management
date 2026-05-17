@extends('layouts.master')
@section('title','Dashboard')
@section('header','Dashboard')
@section('content')
<div class="row g-4">
    <!-- Card Kategori -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                        <i class="bi bi-tags"></i>
                    </span>
                </div>
                <div>
                    <small class="text-muted text-uppercase">Total Kategori</small>
                    <h3 class="mb-0">{{ $totalKategori }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Produk -->
    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-3">
            <div class="d-flex align-items-center">
                <div class="me-3">
                    <span class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                        <i class="bi bi-box-seam"></i>
                    </span>
                </div>
                <div>
                    <small class="text-muted text-uppercase">Total Produk</small>
                    <h3 class="mb-0">{{ $totalProduk }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
