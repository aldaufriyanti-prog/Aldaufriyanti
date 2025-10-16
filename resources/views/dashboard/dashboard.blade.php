@extends('layouts.app')

@section('title','Dashboard Kasir')

@section('content')
<div class="row">
  <!-- KIRI: kategori -->
  <div class="col-lg-2">
    <h5>Daftar Kategori</h5>
    <div class="list-group sidebar">
      @foreach($categories as $cat)
        <a href="{{ route('dashboard', ['category' => $cat->id]) }}"
           class="list-group-item list-group-item-action d-flex align-items-center {{ (request('category') == $cat->id) ? 'active' : '' }}">
          <span class="category-icon">🍽</span> {{ $cat->name }}
        </a>
      @endforeach
    </div>
  </div>

  <!-- TENGAH: produk -->
  <div class="col-lg-7">
    <h4>Daftar Produk</h4>
    <div class="row g-3">
      @foreach($products as $p)
      <div class="col-md-6 col-lg-4">
        <div class="card product-card">
          <img src="{{ $p->image ? asset('storage/'.$p->image) : asset('images/placeholder.jpg') }}" class="product-img" alt="{{ $p->name }}">
          <div class="card-body">
            <h6 class="mb-1">{{ $p->name }}</h6>
            <div class="mb-2 text-muted">Rp {{ number_format($p->price,0,',','.') }}</div>

            <form action="{{ route('cart.add') }}" method="POST">
              @csrf
              <input type="hidden" name="product_id" value="{{ $p->id }}">
              <button class="btn btn-sm btn-primary"><i class="bi bi-cart-plus"></i> Tambah</button>
            </form>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>

  <!-- KANAN: keranjang -->
  <div class="col-lg-3 cart-panel">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <h5>Keranjang : <span class="text-muted">{{ $cart->total_items ?? 0 }}</span></h5>
    </div>

    @if($cart->items && count($cart->items))
      @foreach($cart->items as $item)
        <div class="cart-item d-flex align-items-start">
          <div class="qty-badge">{{ $item['qty'] }}</div>
          <div class="flex-grow-1">
            <strong>{{ $item['name'] }}</strong>
            <div class="text-muted">Rp {{ number_format($item['price'],0,',','.') }}</div>
            <div class="mt-2">
              <form action="{{ route('cart.remove') }}" method="POST" class="d-inline">
                @csrf
                <input type="hidden" name="product_id" value="{{ $item['id'] }}">
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      @endforeach

      <div class="mt-3">
        <p class="mb-1">Total Harga: <strong>Rp {{ number_format($cart->total_price,0,',','.') }}</strong></p>
        <a href="{{ route('checkout') }}" class="btn checkout-btn w-100"><i class="bi bi-cart-check"></i> Bayar</a>
      </div>
    @else
      <p class="text-muted">Keranjang kosong</p>
    @endif
  </div>
</div>
@endsection