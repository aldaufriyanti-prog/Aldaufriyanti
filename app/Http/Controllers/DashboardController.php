<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard (daftar produk & keranjang)
     */
    public function index()
    {
        $produks = Produk::all();
        $cart = Session::get('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['harga'] * $item['qty'];
        });

        return view('dashboard.index', compact('produks', 'cart', 'total'));
    }

    /**
     * Tambahkan produk ke keranjang
     */
    public function addToCart($id)
    {
        $produk = Produk::findOrFail($id);
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'nama_produk' => $produk->nama_produk,
                'harga' => $produk->harga,
                'qty' => 1,
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('dashboard')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Hapus produk dari keranjang
     */
    public function removeFromCart($id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            Session::put('cart', $cart);
        }

        return redirect()->route('dashboard')->with('success', 'Produk berhasil dihapus dari keranjang.');
    }

    /**
     * Checkout keranjang dan buat transaksi
     */
    public function checkout()
    {
        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()->route('dashboard')->with('error', 'Keranjang belanja kosong.');
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['harga'] * $item['qty'];
        });

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'total_harga' => $total,
            'items' => json_encode($cart),
        ]);

        // Kosongkan keranjang
        Session::forget('cart');

        return redirect()->route('transaksi.show', $transaksi->id)
                         ->with('success', 'Transaksi berhasil dibuat.');
    }
}
