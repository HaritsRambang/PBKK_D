<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);">Kelola Booking <span class="mono"><?= esc($booking['kode_booking']) ?></span></h1>
    <p>Perbarui status pengerjaan, verifikasi pembayaran, dan tugaskan mekanik.</p>
  </div>
  <a href="<?= site_url('admin/booking') ?>" class="btn btn-outline">Kembali ke Antrean</a>
</div>

<div style="display:grid;grid-template-columns:1.1fr 1fr;gap:20px;align-items:start;">
  <div class="card">
    <h2 style="margin:0 0 14px;font-size:1.08rem;color:var(--primary);">Detail Kendaraan &amp; Pelanggan</h2>
    <table class="data-table">
      <tr><th>Pelanggan</th><td><?= esc($booking['nama_pelanggan']) ?> (<?= esc($booking['no_hp'] ?: '-') ?>)</td></tr>
      <tr><th>Kendaraan</th><td><span class="mono" style="font-weight:600;"><?= esc($booking['plat_nomor']) ?></span> - <?= esc($booking['merk_kendaraan']) ?><div style="font-size:.82rem;color:var(--muted);">Segmen: <?= esc(config('Kendaraan')->labelSegmen($booking['tipe_kendaraan'] ?? null)) ?></div></td></tr>
      <tr><th>Layanan</th><td><?= esc($booking['nama_layanan']) ?> (Rp <?= number_format((int) $booking['total_biaya'], 0, ',', '.') ?>)</td></tr>
      <tr><th>Jadwal</th><td><?= esc($booking['tanggal_servis']) ?>, <?= esc($booking['jam_servis']) ?> WIB</td></tr>
      <tr><th>Keluhan</th><td><?= esc($booking['keluhan'] ?: '-') ?></td></tr>
    </table>

    <h3 style="margin:20px 0 10px;font-size:.98rem;color:var(--primary);">Bukti Transfer Pelanggan</h3>
    <?php if (! empty($booking['bukti_bayar'])): ?>
      <img src="<?= site_url('berkas/bukti/' . $booking['bukti_bayar']) ?>" alt="Bukti transfer pelanggan" style="width:100%;max-height:280px;object-fit:contain;border:1px solid var(--border);border-radius:var(--radius-sm);background:var(--surface-alt);">
    <?php else: ?>
      <div class="empty-box" style="padding:18px;">Pelanggan belum mengunggah bukti pembayaran.</div>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 style="margin:0 0 14px;font-size:1.08rem;color:var(--primary);">Pembaruan Status &amp; Mekanik</h2>
    <form action="<?= site_url('admin/booking/' . $booking['id'] . '/status') ?>" method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label for="status_servis">Status Pengerjaan Servis</label>
        <select id="status_servis" name="status_servis">
          <?php foreach (['menunggu', 'dikerjakan', 'selesai', 'dibatalkan'] as $st): ?>
            <option value="<?= esc($st) ?>" <?= $booking['status_servis'] === $st ? 'selected' : '' ?>><?= esc(ucfirst($st)) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="status_bayar">Status Pembayaran</label>
        <select id="status_bayar" name="status_bayar">
          <?php foreach (['belum_bayar' => 'Belum Bayar', 'menunggu_verifikasi' => 'Menunggu Verifikasi', 'lunas' => 'Lunas'] as $k => $lbl): ?>
            <option value="<?= esc($k) ?>" <?= $booking['status_bayar'] === $k ? 'selected' : '' ?>><?= esc($lbl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="nama_mekanik">Nama Mekanik Penanggung Jawab</label>
        <input type="text" id="nama_mekanik" name="nama_mekanik" value="<?= esc($booking['nama_mekanik'] ?? '') ?>" placeholder="Contoh: Budi Santoso">
      </div>
      <div class="field">
        <label for="catatan_mekanik">Catatan Hasil Pemeriksaan / Servis</label>
        <textarea id="catatan_mekanik" name="catatan_mekanik" placeholder="Tuliskan catatan pengerjaan..."><?= esc($booking['catatan_mekanik'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="btn btn-accent" style="width:100%;">Simpan Perubahan Status</button>
    </form>
  </div>
</div>

<?= $this->endSection() ?>
