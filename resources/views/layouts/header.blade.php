<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= esc($title ?? 'Kasir App') ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* beberapa styling custom mirip gambar */
    body { padding-top: 56px; }
    .sidebar { min-height: 420px; }
    .product-card { min-width: 250px; max-width: 300px; }
    .cart-panel { min-width: 320px; }
    .kategori-active { background:#1f6b80; color:white; }
    .qty-badge { background: #1f6b80; color: #fff; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top" style="background:#1f6b80;">
  <div class="container">
    <a class="navbar-brand text-white" href="<?= base_url() ?>">Kasir App</a>
    <div class="collapse navbar-collapse"></div>
    <div class="d-flex">
      <a class="btn btn-outline-light me-2" href="<?= base_url('produk') ?>">Kelola Produk</a>
      <a class="btn btn-light" href="<?= base_url('transaksi') ?>">Transaksi</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
