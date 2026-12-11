<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="container" style="max-width:960px;">
    <a href="<?= site_url('pesanan') ?>" style="display:inline-block;margin-bottom:14px;font-weight:600;">Kembali ke Riwayat Pesanan</a>
    <h1 class="display" style="margin:0 0 18px;color:var(--jenis);font-size:1.75rem;">Pesanan <span class="mono"><?= esc($order['invoice']) ?></span></h1>

    <div style="display:grid;grid-template-columns:1.2fr .9fr;gap:20px;align-items:start;">
      <div class="card">
        <p><strong>Penerima:</strong> <?= esc($order['nama_penerima']) ?> (<?= esc($order['no_hp']) ?>)</p>
        <?php if (!empty($order['kurir'])): ?><p><strong>Kurir:</strong> <?= esc($order['kurir']) ?></p><?php endif ?>
        <?php if (!empty($order['catatan_pembayaran'])): ?><p class="alert alert-err">Catatan verifikasi: <?= esc($order['catatan_pembayaran']) ?></p><?php endif ?>
        <p><strong>Alamat:</strong> <?= esc($order['alamat_pengiriman']) ?></p>
        <p><strong>Status:</strong> <span class="tag tag-<?= esc($order['status']) ?>"><?= esc(str_replace('_', ' ', ucfirst($order['status']))) ?></span></p>
        <?php if ($order['nomor_resi']): ?><p><strong>Nomor Resi:</strong> <span class="mono"><?= esc($order['nomor_resi']) ?></span></p><?php endif; ?>
        <?= $this->include('partials/delivery_dates') ?>

        <table class="tbl" style="margin-top:14px;">
          <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
          <tbody>
            <?php foreach ($items as $it): ?>
              <tr>
                <td><?= esc($it['nama_produk']) ?><br><small><?= esc($it['varian']) ?></small></td>
                <td>Rp <?= number_format((int) $it['harga'], 0, ',', '.') ?></td>
                <td class="mono"><?= (int) $it['qty'] ?></td>
                <td>Rp <?= number_format((int) $it['subtotal'], 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div style="text-align:right;margin-top:14px;">
          <div>Ongkir: <strong><?= (int) $order['ongkir'] === 0 ? 'Gratis' : 'Rp ' . number_format((int) $order['ongkir'], 0, ',', '.') ?></strong></div>
          <div style="font-size:1.18rem;">Total: <strong>Rp <?= number_format((int) $order['total'], 0, ',', '.') ?></strong></div>
        </div>

        <?php if ($order['status'] === 'menunggu_pembayaran'): ?>
          <form action="<?= site_url('pesanan/' . $order['id'] . '/batal') ?>" method="post" style="margin-top:16px;" onsubmit="return confirm('Batalkan pesanan dan kembalikan stok?');">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger btn-sm">Batalkan Pesanan</button>
          </form>
        <?php endif; ?>
      </div>

      <div class="card">
        <h2 style="margin:0 0 10px;font-size:1.08rem;color:var(--jenis);">Pembayaran &amp; Bukti Transfer</h2>
        <p style="font-size:.88rem;color:var(--muted);margin:0 0 14px;">Simulasi transfer (rekening demo, jangan transfer uang nyata). Mandiri <strong>140-00-889911-2</strong> a.n. ShopEase Workspace Store, lalu unggah bukti transfer Anda.</p>

        <?php if (! empty($order['bukti_bayar'])): ?>
          <img src="<?= site_url('berkas/bukti/' . $order['bukti_bayar']) ?>" alt="Bukti transfer" style="width:100%;max-height:240px;object-fit:contain;border:1px solid var(--border);border-radius:6px;margin-bottom:14px;background:var(--sand);">
        <?php endif; ?>

        <?php if ($order['status'] === 'menunggu_pembayaran'): ?>
          <form action="<?= site_url('pesanan/' . $order['id'] . '/bukti') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="field">
              <label for="bukti_bayar">Unggah Bukti Transfer (JPG/PNG/WebP)</label>
              <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-crema" style="width:100%;">Kirim Bukti Pembayaran</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?= $this->include('partials/order_events') ?>
<?= $this->endSection() ?>
