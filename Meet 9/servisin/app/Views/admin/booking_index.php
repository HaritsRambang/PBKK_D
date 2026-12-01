<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);">Antrean &amp; Booking Servis</h1>
    <p>Filter berdasarkan status pengerjaan untuk memproses antrean bengkel.</p>
  </div>
</div>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
  <?php foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'dikerjakan' => 'Dikerjakan', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $lbl): ?>
    <a href="<?= site_url('admin/booking' . ($k !== '' ? '?status=' . $k : '')) ?>" class="btn btn-sm <?= $status === $k ? 'btn-primary' : 'btn-outline' ?>"><?= esc($lbl) ?></a>
  <?php endforeach; ?>
</div>

<div class="card" style="padding:0;">
  <?php if ($bookings === []): ?>
    <div class="empty-box" style="border:0;">Tidak ada booking dengan status tersebut.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table">
        <thead>
          <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Kendaraan</th>
            <th>Layanan</th>
            <th>Jadwal</th>
            <th>Servis</th>
            <th>Bayar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($b['kode_booking']) ?></td>
              <td><?= esc($b['nama_pelanggan']) ?></td>
              <td><span class="mono"><?= esc($b['plat_nomor']) ?></span><div style="font-size:.8rem;color:var(--muted);"><?= esc($b['merk_kendaraan']) ?></div></td>
              <td><?= esc($b['nama_layanan']) ?></td>
              <td><?= esc($b['tanggal_servis']) ?> <?= esc($b['jam_servis']) ?></td>
              <td><span class="tag tag-<?= esc($b['status_servis']) ?>"><?= esc(ucfirst($b['status_servis'])) ?></span></td>
              <td><span class="tag tag-<?= esc($b['status_bayar']) ?>"><?= esc(str_replace('_', ' ', ucfirst($b['status_bayar']))) ?></span></td>
              <td><a href="<?= site_url('admin/booking/' . $b['id']) ?>" class="btn btn-primary btn-sm">Kelola</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
