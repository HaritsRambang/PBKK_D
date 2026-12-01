<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1 style="margin:0;font-size:1.65rem;color:var(--ink);">Keranjang Belanja</h1>
    <p style="margin:2px 0 0;color:var(--muted);font-size:.9rem;">Harga, jenis gilingan, dan ketersediaan stok selalu disinkronkan dari database.</p>
  </div>
  <a href="<?= site_url('katalog') ?>" class="btn btn-outline">Lanjut Belanja</a>
</div>

<?php if ($items === []): ?>
  <div class="empty-box">
    <p style="margin:0 0 12px;">Keranjang belanja Anda masih kosong.</p>
    <a href="<?= site_url('katalog') ?>" class="btn btn-crema">Jelajahi Katalog Kopi</a>
  </div>
<?php else: ?>
  <form action="<?= site_url('keranjang/ubah') ?>" method="post" class="card" style="padding:0;">
    <?= csrf_field() ?>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Produk &amp; Gilingan</th><th>Harga</th><th style="width:110px;">Jumlah</th><th>Subtotal</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
            <tr>
              <td>
                <a href="<?= site_url('produk/' . $it['slug']) ?>" style="font-weight:700;"><?= esc($it['nama']) ?></a>
                <div style="font-size:.8rem;color:var(--muted);">Gilingan: <strong><?= esc($it['grind']) ?></strong> | Stok: <?= (int) $it['stok'] ?></div>
              </td>
              <td>Rp <?= number_format((int) $it['harga'], 0, ',', '.') ?></td>
              <td>
                <input type="number" name="qty[<?= (int) $it['produk_id'] ?>]" value="<?= (int) $it['qty'] ?>" min="1" max="<?= (int) $it['stok'] ?>" style="width:74px;min-height:38px;padding:0 8px;border:1px solid var(--border);border-radius:8px;" aria-label="Jumlah <?= esc($it['nama']) ?>">
              </td>
              <td style="font-weight:700;">Rp <?= number_format((int) $it['subtotal'], 0, ',', '.') ?></td>
              <td>
                <button type="submit" formaction="<?= site_url('keranjang/hapus/' . $it['produk_id']) ?>" class="btn btn-danger btn-sm">Hapus</button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div style="padding:16px 18px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px;">
      <button type="submit" class="btn btn-outline">Perbarui Jumlah</button>
      <div style="text-align:right;">
        <div>Subtotal: <strong>Rp <?= number_format((int) $subtotal, 0, ',', '.') ?></strong></div>
        <div>Ongkir: <strong><?= $ongkir === 0 ? 'Gratis' : 'Rp ' . number_format((int) $ongkir, 0, ',', '.') ?></strong></div>
        <div style="font-size:1.18rem;margin:6px 0 12px;">Total: <strong>Rp <?= number_format((int) $total, 0, ',', '.') ?></strong></div>
        <a href="<?= site_url('checkout') ?>" class="btn btn-crema">Lanjut ke Checkout</a>
      </div>
    </div>
  </form>
<?php endif; ?>

<?= $this->endSection() ?>
