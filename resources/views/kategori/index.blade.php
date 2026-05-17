@extends('layouts.master')
@section('title','Data Kategori')
@section('header','Data Kategori')
@section('content')
<a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3">
    <i class="bi bi-plus"></i> Tambah Kategori
</a>
<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th width="50">#</th>
            <th>Nama Kategori</th>
            <th>Slug</th>
            <th width="140">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kategoris as $kategori)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $kategori->nama }}</td>
            <td>{{ $kategori->slug }}</td>
            <td>

                <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm">

                    <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('kategori.destroy', $kategori->id) }}"
                    method="POST" class="d-inline" onsubmit="return confirm('Yakin hapuskategori?');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" class="text-center text-muted">Belum ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>
{{ $kategoris->links() }}
@endsection