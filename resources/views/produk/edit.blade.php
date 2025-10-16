@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container py-4">
  <div class="card shadow-sm">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">Edit Produk</h4>
    </div>

    <div class="card-body">
      {{-- Pesan sukses atau error --}}
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama produk --}}
        <div class="mb-3">
          <label for="nama_produk" class="form-label">Nama Produk</label>
          <input
            type="text"
            name="nama_produk"
            id="nama_produk"
            class="form-control"
            value="{{ old('nama_produk', $produk->nama_produk) }}"
            placeholder="Masukkan nama produk"
            required>
        </div>

        {{-- Harga produk --}}
        <div class="mb-3">
          <label for="harga" class="form-label">Harga (Rp)</label>
          <input
            type="number"
            name="harga"
            id="harga"
            class="form-control"
            value="{{ old('harga', $produk->harga) }}"
            min="0"
            step="100"
            required>
        </div>

        {{-- Gambar produk --}}
        <div class="mb-3">
          <label for="gambar" class="form-label">Gambar Produk</label><br>

          @if($produk->gambar && Storage::disk('public')->exists($produk->gambar))
            <div class="mb-2">
              <img src="{{ asset('storage/'.$produk->gambar) }}" alt="Gambar Produk" width="150" class="rounded border">
            </div>
          @else
            <p class="text-muted">Belum ada gambar.</p>
          @endif

          <input type="file" name="gambar" id="gambar" class="form-control">
          <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
        </div>

        {{-- Tombol aksi --}}
        <div class="d-flex justify-content-between">
          <a href="{{ route('produk.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
          </a>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
