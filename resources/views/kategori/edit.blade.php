@extends('layouts.master')
@section('title','Edit Kategori')
@section('header','Edit Kategori')
@section('content')
<div class="card p-4 shadow-sm">
    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Kategori</label>
            <input type="text" name="nama" class="form-control" value="{{
old('nama', $kategori->nama) }}" required>
            @error('nama') <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
        <a href="{{ route('kategori.index') }}" class="btn btn-
secondary">Kembali</a>

    </form>
</div>
@endsection