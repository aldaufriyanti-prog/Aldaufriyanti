<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar semua transaksi.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Ambil semua transaksi terbaru terlebih dahulu
        $transaksis = Transaksi::latest()->get();

        // Kirim data ke view
        return view('transaksi.index', compact('transaksis'));
    }

    public function show($id)
    {
        // Ambil transaksi berdasarkan ID, jika tidak ditemukan -> 404
        $transaksi = Transaksi::findOrFail($id);

        // Decode data item (produk dalam transaksi)
        $items = json_decode($transaksi->items, true);

        // Kirim ke view
        return view('transaksi.show', compact('transaksi', 'items'));
    }
}
