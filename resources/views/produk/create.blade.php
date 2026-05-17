@extends('layouts.master')
@section('title','Tambah Produk')
@section('header','Tambah Produk')
@section('content')
<div class="card p-4 shadow-sm">
    <form action="{{ route('produk.store') }}" method="POST"
        enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama" class="form-control" value="{{
old('nama') }}" required>
            @error('nama') <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                @endforeach
            </select>
            @error('kategori_id') <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{
old('harga') }}" required>
            @error('harga') <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" value="{{
old('stok') }}" required>
            @error('stok') <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{
old('deskripsi') }}</textarea>
        </div>
        <div class="mb-3">
            <label>Gambar Produk</label>
            <input type="file" name="gambar" class="form-control">
            @error('gambar') <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>

        <a href="{{ route('produk.index') }}" class="btn btn-
secondary">Kembali</a>

    </form>
</div>
@endsection