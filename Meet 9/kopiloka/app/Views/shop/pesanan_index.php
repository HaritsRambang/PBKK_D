<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="container" style="max-width:960px;">
    <h1 class="display" style="margin:0 0 18px;color:var(--roast);font-size:1.75rem;">Riwayat Pesanan Saya</h1>

    <?php if ($orders === []): ?>
      <div class="empty-box">
        <p style="margin:0 0 12px;">Anda belum pernah membuat pesanan.</p>
        <a href="<?= site_url('katalog') ?>" class="btn btn-crema">Mulai Belanja</a>
      </div>
    <?php else: ?>
      <div class="card" style="padding:0;">
        <div class="table-wrap">
          <table class="tbl">
            <thead><tr><th>Invoice</th><th>Tanggal</th><th>Total</th><th>Status</th><th>Resi</th><th>Aksi</th></tr></thead>
            <tbody>
              <?php foreach ($orders as $o): ?>
                <tr>
                  <td class="mono" style="font-weight:600;"><?= esc($o['invoice']) ?></td>
                  <td><?= esc($o['created_at']) ?></td>
                  <td><strong>Rp <?= number_format((int) $o['total'], 0, ',', '.') ?></strong></td>
                  <td><span class="tag tag-<?= esc($o['status']) ?>"><?= esc(str_replace('_', ' ', ucfirst($o['status']))) ?></span></td>
                  <td class="mono"><?= esc($o['nomor_resi'] ?: '-') ?></td>
                  <td><a href="<?= site_url('pesanan/' . $o['id']) ?>" class="btn btn-outline btn-sm">Detail</a></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?= $this->endSection() ?>
