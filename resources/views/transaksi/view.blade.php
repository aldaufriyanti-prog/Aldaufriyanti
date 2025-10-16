<h3>Detail Transaksi #<?= $transaksi['id'] ?></h3>
<p><strong>Tanggal:</strong> <?= $transaksi['tanggal'] ?></p>
<p><strong>Total:</strong> Rp. <?= number_format($transaksi['total_harga'],0,',','.') ?></p>

<h5>Items:</h5>
<ul>
  <?php foreach ($items as $it): ?>
    <li><?= esc($it['nama_produk']) ?> - Qty: <?= $it['qty'] ?> - Rp. <?= number_format($it['harga'] * $it['qty'],0,',','.') ?></li>
  <?php endforeach; ?>
</ul>

<a href="<?= base_url('transaksi') ?>" class="btn btn-secondary">Kembali</a>
