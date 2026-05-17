@extends('layouts.master')
@section('title','Tambah Kategori')
@section('header','Tambah Kategori')
@section('content')
<div class="card p-4 shadow-sm">
    <form action="{{ route('kategori.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama" class="form-control" value="{{
old('nama') }}" required>
            @error('nama') <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>

        <a href="{{ route('kategori.index') }}" class="btn btn-
secondary">Kembali</a>

    </form>
</div>
@endsection