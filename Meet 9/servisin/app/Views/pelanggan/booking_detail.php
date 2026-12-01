<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);">Booking <span class="mono"><?= esc($booking['kode_booking']) ?></span></h1>
    <p>Detail pesanan servis dan status pembayaran.</p>
  </div>
  <a href="<?= site_url('pelanggan/dashboard') ?>" class="btn btn-outline">Kembali ke Riwayat</a>
</div>

<div style="display:grid;grid-template-columns:1.2fr .9fr;gap:20px;align-items:start;">
  <div class="card">
    <h2 style="margin:0 0 16px;font-size:1.1rem;color:var(--primary);">Informasi Servis</h2>
    <table class="data-table">
      <tr><th>Layanan</th><td><?= esc($booking['nama_layanan']) ?> (<?= esc($booking['kategori']) ?>)</td></tr>
      <tr><th>Kendaraan</th><td><span class="mono" style="font-weight:600;"><?= esc($booking['plat_nomor']) ?></span> - <?= esc($booking['merk_kendaraan']) ?><div style="font-size:.82rem;color:var(--muted);">Segmen: <?= esc(config('Kendaraan')->labelSegmen($booking['tipe_kendaraan'] ?? null)) ?></div></td></tr>
      <tr><th>Jadwal</th><td><?= esc($booking['tanggal_servis']) ?>, pukul <?= esc($booking['jam_servis']) ?> WIB</td></tr>
      <tr><th>Total Biaya</th><td><strong>Rp <?= number_format((int) $booking['total_biaya'], 0, ',', '.') ?></strong></td></tr>
      <tr><th>Status Servis</th><td><span class="tag tag-<?= esc($booking['status_servis']) ?>"><?= esc(ucfirst($booking['status_servis'])) ?></span></td></tr>
      <tr><th>Status Bayar</th><td><span class="tag tag-<?= esc($booking['status_bayar']) ?>"><?= esc(str_replace('_', ' ', ucfirst($booking['status_bayar']))) ?></span></td></tr>
      <tr><th>Mekanik</th><td><?= esc($booking['nama_mekanik'] ?: 'Belum ditugaskan') ?></td></tr>
      <tr><th>Catatan Mekanik</th><td><?= esc($booking['catatan_mekanik'] ?: 'Belum ada catatan') ?></td></tr>
      <tr><th>Keluhan</th><td><?= esc($booking['keluhan'] ?: '-') ?></td></tr>
    </table>

    <?php if ($booking['status_servis'] === 'menunggu'): ?>
      <form action="<?= site_url('pelanggan/booking/' . $booking['id'] . '/batal') ?>" method="post" style="margin-top:18px;" onsubmit="return confirm('Batalkan booking ini?');">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-danger btn-sm">Batalkan Booking</button>
      </form>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 style="margin:0 0 12px;font-size:1.1rem;color:var(--primary);">Bukti Pembayaran</h2>
    <p style="font-size:.88rem;color:var(--muted);margin:0 0 14px;">
      Transfer ke BCA <strong>1234-5678-90</strong> a.n. Bengkel ServisIN, lalu unggah foto bukti transfer (JPG/PNG/WebP, maks. 2 MB).
    </p>

    <?php if (! empty($booking['bukti_bayar'])): ?>
      <div style="margin-bottom:16px;">
        <img src="<?= site_url('berkas/bukti/' . $booking['bukti_bayar']) ?>" alt="Bukti pembayaran" style="width:100%;max-height:260px;object-fit:contain;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--surface-alt);">
      </div>
    <?php endif; ?>

    <?php if ($booking['status_servis'] !== 'dibatalkan' && $booking['status_bayar'] !== 'lunas'): ?>
      <form action="<?= site_url('pelanggan/booking/' . $booking['id'] . '/bukti') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="field">
          <label for="bukti_bayar">Pilih Gambar Bukti Transfer</label>
          <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/*" required>
          <?php if (isset($errors['bukti_bayar'])): ?><div class="field-err"><?= esc($errors['bukti_bayar']) ?></div><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%;">Unggah Bukti Bayar</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?= $this->endSection() ?>
