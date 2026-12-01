<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h1 style="margin:0;font-size:1.75rem;color:var(--navy);">Katalog Layanan Servis</h1>
        <p>Cari berdasarkan jenis perawatan atau saring berdasarkan kategori pekerjaan bengkel.</p>
      </div>
    </div>

    <form method="get" action="<?= site_url('layanan') ?>" class="card" style="margin-bottom:24px;display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
      <div class="field" style="flex:1;min-width:220px;margin-bottom:0;">
        <label for="q">Kata Kunci</label>
        <input type="text" id="q" name="q" value="<?= esc($q) ?>" placeholder="Cari oli, rem, tune-up, AC...">
      </div>
      <div class="field" style="min-width:180px;margin-bottom:0;">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
          <option value="">Semua Kategori</option>
          <?php foreach (['Berkala', 'Mesin', 'Kaki-kaki', 'Kelistrikan'] as $kat): ?>
            <option value="<?= esc($kat) ?>" <?= $kategori === $kat ? 'selected' : '' ?>><?= esc($kat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary">Terapkan Filter</button>
      <?php if ($q !== '' || $kategori !== ''): ?>
        <a href="<?= site_url('layanan') ?>" class="btn btn-outline">Reset</a>
      <?php endif; ?>
    </form>

    <?php if ($daftar === []): ?>
      <div class="empty-box">
        <p style="margin:0 0 12px;">Tidak ditemukan layanan yang cocok dengan pencarian Anda.</p>
        <a href="<?= site_url('layanan') ?>" class="btn btn-outline">Tampilkan Semua Layanan</a>
      </div>
    <?php else: ?>
      <div class="service-grid">
        <?php foreach ($daftar as $item): ?>
          <article class="service-card">
            <div class="service-card-bar">
              <?= esc($item['nama_layanan']) ?>
              <span><?= esc($item['kategori']) ?></span>
            </div>
            <?php if (! empty($item['foto'])): ?>
              <img src="<?= base_url('uploads/layanan/' . $item['foto']) ?>" alt="<?= esc($item['nama_layanan']) ?>" class="service-thumb" width="480" height="270" loading="lazy">
            <?php endif; ?>
            <div class="service-body">
              <p><?= esc($item['deskripsi']) ?></p>
              <div class="service-meta">
                <div>
                  <div class="price">Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?></div>
                  <div class="mono" style="font-size:.78rem;color:var(--muted);">Estimasi <?= esc($item['estimasi_jam']) ?> jam</div>
                </div>
                <a href="<?= site_url('layanan/' . $item['slug']) ?>" class="btn btn-primary btn-sm">Detail</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <div style="margin-top:24px;"><?= $pager->links('layanan') ?></div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
