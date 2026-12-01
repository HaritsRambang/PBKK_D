<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);">Ringkasan Operasional Bengkel</h1>
    <p>Prioritaskan verifikasi pembayaran dan penugasan mekanik pada antrean menunggu.</p>
  </div>
  <a href="<?= site_url('admin/booking') ?>" class="btn btn-accent">Kelola Antrean</a>
</div>

<div class="kpi-strip">
  <div class="kpi-item">
    <span>Menunggu Dikerjakan</span>
    <strong><?= (int) $menunggu ?></strong>
  </div>
  <div class="kpi-item">
    <span>Sedang Dikerjakan</span>
    <strong><?= (int) $dikerjakan ?></strong>
  </div>
  <div class="kpi-item">
    <span>Servis Selesai</span>
    <strong><?= (int) $selesai ?></strong>
  </div>
  <div class="kpi-item">
    <span>Pemasukan Terverifikasi</span>
    <strong>Rp <?= number_format((int) $pemasukan, 0, ',', '.') ?></strong>
  </div>
</div>

<div class="card" style="padding:0;">
  <div style="padding:16px 18px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;">
    <strong style="color:var(--primary);">Antrean Booking Terbaru</strong>
    <a href="<?= site_url('admin/layanan') ?>" style="font-size:.86rem;font-weight:600;"><?= (int) $totalLayanan ?> Layanan Aktif</a>
  </div>
  <?php if ($antrean === []): ?>
    <div class="empty-box" style="border:0;">Belum ada data booking masuk.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Pelanggan &amp; Kendaraan</th>
            <th>Layanan</th>
            <th>Jadwal</th>
            <th>Status</th>
            <th>Bayar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($antrean as $b): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($b['kode_booking']) ?></td>
              <td>
                <strong><?= esc($b['nama_pelanggan']) ?></strong>
                <div class="mono" style="font-size:.82rem;color:var(--muted);"><?= esc($b['plat_nomor']) ?> (<?= esc($b['merk_kendaraan']) ?>)</div>
              </td>
              <td><?= esc($b['nama_layanan']) ?></td>
              <td><?= esc($b['tanggal_servis']) ?> <?= esc($b['jam_servis']) ?></td>
              <td><span class="tag tag-<?= esc($b['status_servis']) ?>"><?= esc(ucfirst($b['status_servis'])) ?></span></td>
              <td><span class="tag tag-<?= esc($b['status_bayar']) ?>"><?= esc(str_replace('_', ' ', ucfirst($b['status_bayar']))) ?></span></td>
              <td><a href="<?= site_url('admin/booking/' . $b['id']) ?>" class="btn btn-primary btn-sm">Proses</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
