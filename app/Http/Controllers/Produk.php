<?php namespace App\Controllers;

use App\Models\ProdukModel;
use CodeIgniter\Controller;

class Produk extends Controller
{
    protected $produkModel;
    protected $session;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->session = session();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Produk',
            'produk' => $this->produkModel->findAll()
        ];
        echo view('layout/header', $data);
        echo view('produk/index', $data);
        echo view('layout/footer');
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Produk',
            'action' => base_url('produk/store'),
            'produk' => null
        ];
        echo view('layout/header', $data);
        echo view('produk/form', $data);
        echo view('layout/footer');
    }

    public function store()
    {
        $file = $this->request->getFile('gambar');
        $namaFile = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFile = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads', $namaFile);
        }

        $this->produkModel->insert([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => (int)$this->request->getPost('harga'),
            'kategori' => $this->request->getPost('kategori'),
            'gambar' => $namaFile
        ]);

        return redirect()->to('/produk');
    }

    public function edit($id)
    {
        $p = $this->produkModel->find($id);
        if (!$p) return redirect()->to('/produk');

        $data = [
            'title' => 'Edit Produk',
            'action' => base_url("produk/update/$id"),
            'produk' => $p
        ];
        echo view('layout/header', $data);
        echo view('produk/form', $data);
        echo view('layout/footer');
    }

    public function update($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) return redirect()->to('/produk');

        $file = $this->request->getFile('gambar');
        $namaFile = $produk['gambar'];
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // hapus file lama jika ada
            if ($namaFile && file_exists(WRITEPATH . "../public/uploads/{$namaFile}")) {
                @unlink(WRITEPATH . "../public/uploads/{$namaFile}");
            }
            $namaFile = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads', $namaFile);
        }

        $this->produkModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => (int)$this->request->getPost('harga'),
            'kategori' => $this->request->getPost('kategori'),
            'gambar' => $namaFile
        ]);

        return redirect()->to('/produk');
    }

    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        if ($produk) {
            if ($produk['gambar'] && file_exists(WRITEPATH . "../public/uploads/{$produk['gambar']}")) {
                @unlink(WRITEPATH . "../public/uploads/{$produk['gambar']}");
            }
            $this->produkModel->delete($id);
        }
        return redirect()->to('/produk');
    }
}
