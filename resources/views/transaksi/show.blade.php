@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Detail Transaksi #{{ $transaksi->id }}</h2>

    <p><strong>Tanggal:</strong> {{ $transaksi->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Total Harga:</strong> Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</p>

    <h4>Daftar Item:</h4>
    @if(!empty($items))
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Qty</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td>{{ $item['name'] ?? '-' }}</td>
                        <td>{{ $item['qty'] ?? 0 }}</td>
                        <td>Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? 0), 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Tidak ada item dalam transaksi ini.</p>
    @endif

    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary mt-3">Kembali</a>
</div>
@endsection
