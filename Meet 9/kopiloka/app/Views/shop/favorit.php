<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:12px;">
  <div>
    <h1 style="margin:0;font-size:1.65rem;color:var(--ink);">Kopi Favorit Saya</h1>
    <p style="margin:2px 0 0;color:var(--muted);font-size:.9rem;">Daftar kopi yang Anda simpan untuk pembelian berikutnya.</p>
  </div>
  <a href="<?= site_url('katalog') ?>" class="btn btn-outline">Jelajahi Katalog</a>
</div>

<?php if ($items === []): ?>
  <div class="empty-box">
    <p style="margin:0 0 12px;">Belum ada produk favorit yang disimpan.</p>
    <a href="<?= site_url('katalog') ?>" class="btn btn-crema">Lihat Katalog Kopi</a>
  </div>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($items as $p): ?>
      <article class="product-card">
        <?php if (! empty($p['foto'])): ?>
          <img src="<?= base_url('uploads/produk/' . $p['foto']) ?>" alt="<?= esc($p['nama']) ?>" class="product-media" width="480" height="360">
        <?php endif; ?>
        <div class="product-body">
          <span class="tag" style="align-self:flex-start;"><?= esc($p['roast_level']) ?></span>
          <h3><?= esc($p['nama']) ?></h3>
          <p><?= esc($p['tasting_note']) ?></p>
          <div class="product-foot">
            <span class="price">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></span>
            <div style="display:flex;gap:6px;">
              <form action="<?= site_url('favorit/toggle/' . $p['id']) ?>" method="post" style="margin:0;">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
              <a href="<?= site_url('produk/' . $p['slug']) ?>" class="btn btn-roast btn-sm">Beli</a>
            </div>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
