@extends('layouts.app')

@section('content')
<h2>{{ isset($produk) ? 'Edit Produk' : 'Tambah Produk' }}</h2>

<form method="POST" action="{{ isset($produk) ? route('produk.update', $produk) : route('produk.store') }}">
    @csrf
    @if(isset($produk)) @method('PUT') @endif

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ old('harga', $produk->harga ?? '') }}" required>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
