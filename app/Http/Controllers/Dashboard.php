<?php namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\TransaksiModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    protected $produkModel;
    protected $transaksiModel;
    protected $session;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->transaksiModel = new TransaksiModel();
        $this->session = session();
    }

    public function index()
    {
        $kategori = $this->request->getGet('kategori') ?? 'Cemilan';
        $produk = $this->produkModel->where('kategori', $kategori)->findAll();

        // ambil semua kategori unik untuk sidebar
        $allCategories = $this->produkModel->select('kategori')->groupBy('kategori')->findAll();

        $data = [
            'title' => 'Kasir App',
            'produk' => $produk,
            'categories' => $allCategories,
            'cart' => $this->session->get('cart') ?? [],
        ];

        echo view('layout/header', $data);
        echo view('dashboard', $data);
        echo view('layout/footer');
    }

    public function addToCart($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->back();
        }

        $cart = $this->session->get('cart') ?? [];

        // jika sudah ada, increment qty
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        } else {
            $cart[$id] = [
                'id' => $produk['id'],
                'nama_produk' => $produk['nama_produk'],
                'harga' => (int)$produk['harga'],
                'qty' => 1,
                'gambar' => $produk['gambar']
            ];
        }

        $this->session->set('cart', $cart);
        return redirect()->back();
    }

    public function removeFromCart($id)
    {
        $cart = $this->session->get('cart') ?? [];
        if (isset($cart[$id])) {
            unset($cart[$id]);
            $this->session->set('cart', $cart);
        }
        return redirect()->back();
    }

    public function checkout()
    {
        $cart = $this->session->get('cart') ?? [];
        if (empty($cart)) {
            return redirect()->back();
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $data = [
            'total_harga' => $total,
            'items' => json_encode(array_values($cart)),
            'tanggal' => date('Y-m-d H:i:s')
        ];

        $this->transaksiModel->insert($data);
        // clear cart
        $this->session->remove('cart');

        return redirect()->to('/transaksi');
    }
}
