<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?php $kendaraanCfg = config('Kendaraan'); ?>
<section class="section">
  <div class="container" style="max-width:900px;">
    <a href="<?= site_url('layanan') ?>" style="display:inline-block;margin-bottom:16px;font-weight:600;">Kembali ke Daftar Layanan</a>

    <div class="card">
      <?php if (! empty($layanan['foto'])): ?>
        <img src="<?= base_url('uploads/layanan/' . $layanan['foto']) ?>" alt="<?= esc($layanan['nama_layanan']) ?>" class="service-thumb" width="840" height="472" style="border-radius:var(--radius-sm);margin-bottom:20px;">
      <?php endif; ?>

      <span class="tag"><?= esc($layanan['kategori']) ?></span>
      <h1 style="margin:10px 0 8px;color:var(--navy);"><?= esc($layanan['nama_layanan']) ?></h1>
      <p style="color:var(--muted);margin:0 0 20px;"><?= esc($layanan['deskripsi']) ?></p>

      <div style="display:flex;gap:24px;flex-wrap:wrap;padding:16px;background:var(--surface-alt);border-radius:var(--radius-sm);margin-bottom:22px;">
        <div>
          <span style="display:block;font-size:.82rem;color:var(--muted);">Harga Mulai Dari (LCGC / City Car)</span>
          <strong style="font-size:1.35rem;color:var(--navy);">Rp <?= number_format((int) $layanan['harga'], 0, ',', '.') ?></strong>
        </div>
        <div>
          <span style="display:block;font-size:.82rem;color:var(--muted);">Estimasi Pengerjaan</span>
          <strong style="font-size:1.15rem;color:var(--navy);"><?= esc($layanan['estimasi_jam']) ?> jam</strong>
        </div>
      </div>

      <h2 style="margin:0 0 10px;font-size:1.08rem;color:var(--navy);">Estimasi Biaya Berdasarkan Spesifikasi Kendaraan</h2>
      <p style="margin:0 0 12px;font-size:.88rem;color:var(--muted);">Biaya dan kebutuhan suku cadang/fluida menyesuaikan segmen kapasitas mesin mobil Anda:</p>

      <div class="table-wrap" style="margin-bottom:22px;">
        <table class="data-table">
          <thead>
            <tr><th>Segmen Kendaraan</th><th>Contoh Model</th><th>Spesifikasi Komponen</th><th>Estimasi Biaya</th><th>Aksi</th></tr>
          </thead>
          <tbody>
            <?php foreach ($kendaraanCfg->segmen as $kode => $seg): ?>
              <?php $est = $kendaraanCfg->hitungHarga((int) $layanan['harga'], $kode); ?>
              <tr>
                <td><strong><?= esc($seg['label']) ?></strong></td>
                <td style="font-size:.84rem;color:var(--muted);"><?= esc($seg['contoh']) ?></td>
                <td style="font-size:.84rem;"><?= esc($seg['catatan']) ?></td>
                <td class="mono" style="font-weight:700;color:var(--primary);">Rp <?= number_format($est, 0, ',', '.') ?></td>
                <td>
                  <?php if (session()->get('role') === 'pelanggan'): ?>
                    <a href="<?= site_url('pelanggan/booking/baru?layanan=' . $layanan['id'] . '&tipe=' . $kode) ?>" class="btn btn-primary btn-sm">Pilih</a>
                  <?php elseif (session()->get('role') === 'admin'): ?>
                    <a href="<?= site_url('admin/layanan/' . $layanan['id'] . '/edit') ?>" class="btn btn-outline btn-sm">Edit</a>
                  <?php else: ?>
                    <a href="<?= site_url('login') ?>" class="btn btn-outline btn-sm">Masuk</a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <?php if (session()->get('role') === 'pelanggan'): ?>
          <a href="<?= site_url('pelanggan/booking/baru?layanan=' . $layanan['id']) ?>" class="btn btn-primary">Booking Layanan Ini</a>
        <?php elseif (session()->get('role') === 'admin'): ?>
          <a href="<?= site_url('admin/layanan/' . $layanan['id'] . '/edit') ?>" class="btn btn-primary">Edit Layanan di Panel Admin</a>
        <?php else: ?>
          <a href="<?= site_url('login') ?>" class="btn btn-primary">Masuk untuk Booking</a>
          <a href="<?= site_url('register') ?>" class="btn btn-outline">Daftar Akun Pelanggan</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
