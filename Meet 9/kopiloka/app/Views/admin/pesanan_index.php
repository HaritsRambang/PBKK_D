<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="display" style="margin:0 0 14px;color:var(--roast);font-size:1.7rem;">Kelola Pesanan</h1>

<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
  <?php foreach (['' => 'Semua', 'menunggu_pembayaran' => 'Menunggu Bayar', 'menunggu_verifikasi' => 'Verifikasi', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $lbl): ?>
    <a href="<?= site_url('admin/pesanan' . ($k !== '' ? '?status=' . $k : '')) ?>" class="btn btn-sm <?= $status === $k ? 'btn-roast' : 'btn-outline' ?>"><?= esc($lbl) ?></a>
  <?php endforeach; ?>
</div>

<div class="card" style="padding:0;">
  <?php if ($orders === []): ?>
    <div class="empty-box" style="border:0;">Tidak ada pesanan pada status tersebut.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Invoice</th><th>Penerima</th><th>Total</th><th>Status</th><th>Resi</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($o['invoice']) ?></td>
              <td><?= esc($o['nama_penerima']) ?><div style="font-size:.8rem;color:var(--muted);"><?= esc($o['no_hp']) ?></div></td>
              <td>Rp <?= number_format((int) $o['total'], 0, ',', '.') ?></td>
              <td><span class="tag tag-<?= esc($o['status']) ?>"><?= esc(str_replace('_', ' ', ucfirst($o['status']))) ?></span></td>
              <td class="mono"><?= esc($o['nomor_resi'] ?: '-') ?></td>
              <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="btn btn-roast btn-sm">Detail</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
