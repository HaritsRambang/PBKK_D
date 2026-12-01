<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);">Riwayat Booking Servis</h1>
    <p>Pantau jadwal kedatangan, status pengerjaan mekanik, dan unggah bukti pembayaran.</p>
  </div>
  <a href="<?= site_url('pelanggan/booking/baru') ?>" class="btn btn-accent">Buat Booking Baru</a>
</div>

<div class="kpi-strip" style="grid-template-columns:repeat(2,minmax(0,1fr));max-width:480px;">
  <div class="kpi-item">
    <span>Booking Aktif</span>
    <strong><?= (int) $aktif ?></strong>
  </div>
  <div class="kpi-item">
    <span>Servis Selesai</span>
    <strong><?= (int) $selesai ?></strong>
  </div>
</div>

<?php if ($bookings === []): ?>
  <div class="empty-box">
    <p style="margin:0 0 12px;">Anda belum memiliki riwayat booking servis.</p>
    <a href="<?= site_url('pelanggan/booking/baru') ?>" class="btn btn-accent">Pesan Jadwal Pertama</a>
  </div>
<?php else: ?>
  <div class="card" style="padding:0;">
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Kendaraan</th>
            <th>Layanan</th>
            <th>Jadwal</th>
            <th>Status Servis</th>
            <th>Pembayaran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($b['kode_booking']) ?></td>
              <td>
                <div class="mono" style="font-weight:600;"><?= esc($b['plat_nomor']) ?></div>
                <div style="font-size:.82rem;color:var(--muted);"><?= esc($b['merk_kendaraan']) ?></div>
              </td>
              <td>
                <?= esc($b['nama_layanan']) ?>
                <div style="font-size:.82rem;color:var(--muted);">Rp <?= number_format((int) $b['total_biaya'], 0, ',', '.') ?></div>
              </td>
              <td><?= esc($b['tanggal_servis']) ?> (<?= esc($b['jam_servis']) ?>)</td>
              <td><span class="tag tag-<?= esc($b['status_servis']) ?>"><?= esc(ucfirst($b['status_servis'])) ?></span></td>
              <td><span class="tag tag-<?= esc($b['status_bayar']) ?>"><?= esc(str_replace('_', ' ', ucfirst($b['status_bayar']))) ?></span></td>
              <td><a href="<?= site_url('pelanggan/booking/' . $b['id']) ?>" class="btn btn-outline btn-sm">Detail</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
