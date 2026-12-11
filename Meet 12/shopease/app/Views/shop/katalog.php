<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h1 class="display" style="font-size:1.85rem;">Katalog Perlengkapan Produktif</h1>
        <p>Saring berdasarkan kategori, jenis produk, atau urutan harga.</p>
      </div>
    </div>

    <form method="get" action="<?= site_url('katalog') ?>" class="card" style="display:grid;grid-template-columns:1.4fr 1fr 1fr 1fr auto;gap:12px;align-items:end;">
      <div class="field" style="margin:0;">
        <label for="q">Cari Produk / Merek</label>
        <input type="text" id="q" name="q" value="<?= esc($q) ?>" placeholder="Notebook, keyboard, lampu...">
      </div>
      <div class="field" style="margin:0;">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
          <option value="">Semua Kategori</option>
          <?php foreach ($kategoriList as $k): ?>
            <option value="<?= (int) $k['id'] ?>" <?= (int) $kategori === (int) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="margin:0;">
        <label for="jenis">Jenis Produk</label>
        <select id="jenis" name="jenis">
          <option value="">Semua Jenis</option>
          <?php foreach (['ATK', 'Aksesori', 'Elektronik', 'Perlengkapan'] as $r): ?>
            <option value="<?= esc($r) ?>" <?= $jenis === $r ? 'selected' : '' ?>><?= esc($r) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field" style="margin:0;">
        <label for="urut">Urutkan</label>
        <select id="urut" name="urut">
          <option value="">Terbaru</option>
          <option value="termurah" <?= $urut === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
          <option value="termahal" <?= $urut === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
        </select>
      </div>
      <button type="submit" class="btn btn-jenis">Filter</button>
    </form>

    <?php if ($daftar === []): ?>
      <div class="empty-box">
        <p style="margin:0 0 12px;">Tidak ada produk yang cocok dengan filter tersebut.</p>
        <a href="<?= site_url('katalog') ?>" class="btn btn-outline">Reset Filter</a>
      </div>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($daftar as $p): ?>
          <article class="product-card">
            <?php if (! empty($p['foto'])): ?>
              <img src="<?= base_url('uploads/produk/' . $p['foto']) ?>" alt="<?= esc($p['nama']) ?>" class="product-media" width="480" height="360" loading="lazy">
            <?php else: ?>
              <div class="product-placeholder">
                <div style="display:flex;justify-content:space-between;">
                  <span class="tag"><?= esc($p['jenis_produk']) ?></span>
                  <span class="mono" style="font-size:.8rem;color:var(--muted);">Stok: <?= (int) $p['stok'] ?></span>
                </div>
                <div>
                  <div class="mono" style="font-size:.8rem;color:var(--muted);"><?= esc($p['merek']) ?> | <?= (int) $p['berat_gram'] ?>g</div>
                  <strong class="display" style="font-size:1.1rem;color:var(--jenis);"><?= esc($p['nama']) ?></strong>
                </div>
              </div>
            <?php endif; ?>
            <div class="product-body">
              <span class="tag" style="align-self:flex-start;"><?= esc($p['nama_kategori']) ?></span>
              <h3><?= esc($p['nama']) ?></h3>
              <p><?= esc($p['spesifikasi']) ?></p>
              <div class="product-foot">
                <span class="price">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></span>
                <a href="<?= site_url('produk/' . $p['slug']) ?>" class="btn btn-jenis btn-sm">Lihat Produk</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <div style="margin-top:24px;"><?= $pager->links('produk') ?></div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
