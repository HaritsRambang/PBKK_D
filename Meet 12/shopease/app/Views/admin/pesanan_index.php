<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php $verificationQueue = $verificationQueue ?? false; ?>
<h1 class="display" style="margin:0 0 14px;color:var(--jenis);font-size:1.7rem;"><?= $verificationQueue ? 'Antrean Verifikasi Pembayaran' : 'Kelola Pesanan' ?></h1>

<?php if (!$verificationQueue): ?>
<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
  <?php foreach (['' => 'Semua', 'menunggu_pembayaran' => 'Menunggu Bayar', 'menunggu_verifikasi' => 'Verifikasi', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $k => $lbl): ?>
    <a href="<?= site_url('admin/pesanan' . ($k !== '' ? '?status=' . $k : '')) ?>" class="btn btn-sm <?= $status === $k ? 'btn-jenis' : 'btn-outline' ?>"><?= esc($lbl) ?></a>
  <?php endforeach; ?>
</div>
<?php endif ?>

<form method="get" class="card" style="display:flex;gap:12px;margin-bottom:16px"><input type="hidden" name="status" value="<?= esc($status) ?>"><input name="q" aria-label="Cari pesanan" value="<?= esc($q ?? '') ?>" placeholder="Invoice atau penerima"><button class="btn btn-crema">Cari</button></form>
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
              <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="btn btn-jenis btn-sm">Detail</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php if (isset($pager)): ?><?= $pager->links('pesanan') ?><?php endif ?>
<?= $this->endSection() ?>
