@extends('layouts.master')
@section('title','Edit Produk')
@section('header','Edit Produk')
@section('content')
<div class="card p-4 shadow-sm">
    <form action="{{ route('produk.update', $produk->id) }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama" class="form-control" value="{{
old('nama', $produk->nama) }}" required>
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected($kategori->id ==
                    $produk->kategori_id)>{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{
old('harga', $produk->harga) }}" required>
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{
old('stok', $produk->stok) }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{
old('deskripsi', $produk->deskripsi) }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar Saat Ini</label><br>
            @if($produk->gambar)
            <img src="{{ asset('storage/'.$produk->gambar) }}" width="120"
                class="rounded border mb-2">
            @else
            <p class="text-muted">Tidak ada gambar</p>
            @endif
        </div>
        <div class="mb-3">
            <label>Ganti Gambar (Opsional)</label>
            <input type="file" name="gambar" class="form-control">
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Update</button>

        <a href="{{ route('produk.index') }}" class="btn btn-
secondary">Kembali</a>

    </form>
</div>
@endsection