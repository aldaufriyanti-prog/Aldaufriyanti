<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('dashboard') }}">Kasir App</a>
        <div>
            <a href="{{ route('produk.index') }}" class="btn btn-outline-light btn-sm">Produk</a>
            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-light btn-sm">Transaksi</a>
        </div>
    </div>
</nav>
<main class="py-4 container">
    @yield('content')
</main>
</body>
</html>
