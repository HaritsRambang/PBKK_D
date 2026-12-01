<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="auto-hero">
  <img src="<?= base_url('assets/hero-bengkel.jpg') ?>" alt="Mekanik ServisIN memeriksa mesin kendaraan" class="auto-hero-bg" width="1280" height="720" fetchpriority="high">
  <div class="auto-hero-inner">
    <h1>Partner Perawatan Kendaraan yang Terjadwal dan Transparan.</h1>
    <p>Dari ganti oli berkala, tune-up injeksi, hingga servis rem dan AC. Pesan slot bengkel online dan pantau progres mekanik langsung dari akun Anda.</p>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <a href="<?= site_url('layanan') ?>" class="btn btn-primary">Lihat Daftar Layanan</a>
      <a href="<?= site_url(session()->get('user_id') ? (session()->get('role') === 'admin' ? 'admin/dashboard' : 'pelanggan/booking/baru') : 'login') ?>" class="btn btn-outline" style="background:rgba(255,255,255,.12);color:#FFFFFF;border-color:rgba(255,255,255,.35);">Booking Jadwal</a>
    </div>
  </div>
</section>

<section class="about-band">
  <div class="container about-grid">
    <div>
      <h2 style="margin:0 0 12px;font-size:1.65rem;color:var(--navy);">Perawatan Menyeluruh oleh Teknisi Berpengalaman</h2>
      <p style="color:var(--muted);margin:0 0 14px;">Setiap kendaraan yang masuk dicatat beserta keluhan, estimasi biaya paket, mekanik penanggung jawab, dan catatan hasil pemeriksaan setelah pengerjaan selesai.</p>
      <ul style="margin:0 0 20px;padding-left:18px;color:var(--ink);">
        <li>Harga paket dan estimasi durasi ditampilkan sebelum booking.</li>
        <li>Riwayat servis dan verifikasi pembayaran tersimpan rapi di akun pelanggan.</li>
        <li>Status pengerjaan diperbarui langsung oleh admin bengkel.</li>
      </ul>
      <a href="<?= site_url('layanan') ?>" class="btn btn-primary">Pilih Paket Perawatan</a>
    </div>
    <img src="<?= base_url('assets/about-bengkel.jpg') ?>" alt="Area kerja bengkel ServisIN" width="800" height="600" loading="lazy">
  </div>
</section>

<section class="stats-strip" aria-label="Ringkasan data bengkel">
  <div class="container stats-grid">
    <div class="stat-cell">
      <strong><?= (int) $totalLayanan ?></strong>
      <span>Paket Layanan Aktif</span>
    </div>
    <div class="stat-cell">
      <strong><?= (int) $antreanAktif ?></strong>
      <span>Antrean Sedang Berjalan</span>
    </div>
    <div class="stat-cell">
      <strong><?= (int) $servisSelesai ?></strong>
      <span>Servis Selesai Tercatat</span>
    </div>
    <div class="stat-cell">
      <strong>4</strong>
      <span>Kategori Pekerjaan</span>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div>
        <h2>Layanan Bengkel Kami</h2>
        <p>Pilih perawatan sesuai kebutuhan kendaraan Anda.</p>
      </div>
      <a href="<?= site_url('layanan') ?>" class="btn btn-outline">Semua Layanan</a>
    </div>

    <?php if ($layananUnggulan === []): ?>
      <div class="empty-box">Belum ada layanan aktif yang terdaftar.</div>
    <?php else: ?>
      <div class="service-grid">
        <?php foreach ($layananUnggulan as $item): ?>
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
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
