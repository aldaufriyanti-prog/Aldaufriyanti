@extends('layouts.app')

@section('content')
<h1>ceker candu</h1>
<h4>Daftar Produk</h4>

@if($produks->isEmpty())
    <p>Tidak ada produk tersedia.</p>
@else
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Produk</th>
            <th>Gambar</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produks as $produk)
        <tr>
            <td>{{ $produk->nama_produk }}</td>
               <td>
                @if($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" width="80">
                @else
                    <span class="text-muted">Tidak ada gambar</span>
                @endif
            </td>
            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
            <td><a href="{{ route('cart.add', $produk->id) }}" class="btn btn-primary btn-sm">Tambah ke Keranjang</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<hr>
<h4>Keranjang Belanja</h4>

@if(empty($cart))
    <p>Keranjang kosong.</p>
@else
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($cart as $id => $item)
        <tr>
            <td>{{ $item['nama_produk'] }}</td>
            <td>{{ $item['qty'] }}</td>
            <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
            <td>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
            <td><a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Hapus</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
<h5>Total: Rp {{ number_format($total, 0, ',', '.') }}</h5>
<a href="{{ route('cart.checkout') }}" class="btn btn-success">Checkout</a>
@endif
@endsection
