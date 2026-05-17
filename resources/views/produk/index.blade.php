@extends('layouts.master')
@section('title','Data Produk')
@section('header','Data Produk')
@section('content')
<a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">
    <i class="bi bi-plus-circle"></i> Tambah Produk
</a>
<table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
        <tr>
            <th width="50">#</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th width="120">Gambar</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($produks as $produk)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $produk->nama }}</td>
            <td>{{ $produk->kategori->nama }}</td>
            <td>Rp {{ number_format($produk->harga,0,',','.') }}</td>
            <td>{{ $produk->stok }}</td>
            <td>
                @if($produk->gambar)
                <img src="{{ asset('storage/'.$produk->gambar) }}" width="60"
                    class="rounded border">
                @else
                <span class="text-muted">-</span>
                @endif
            </td>
            <td>

                <a href="{{ route('produk.edit',$produk->id) }}" class="btn btn-
warning btn-sm">

                    <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('produk.destroy',$produk->id) }}" method="POST"
                    class="d-inline" onsubmit="return confirm('Yakin hapus produk?')">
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
            <td colspan="7" class="text-center text-muted">Belum ada
                data.</td>
        </tr>
        @endforelse
    </tbody>
</table>
{{ $produks->links() }}
@endsection