<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="dash-split">
  <div>
    <h1 style="margin:0;font-size:1.6rem;color:var(--ink);">Selamat datang kembali, <?= esc((string) session()->get('nama')) ?>!</h1>
    <p style="margin:2px 0 0;color:var(--muted);font-size:.9rem;"><?= date('d F Y, l') ?></p>

    <div class="coral-banner">
      <div>
        <strong style="font-size:1.25rem;display:block;margin-bottom:4px;">Status Toko Hari Ini</strong>
        <span style="font-size:.9rem;opacity:.96;">
          Tercatat <strong><?= (int) $totalOrder ?> pesanan</strong>, <strong><?= (int) $totalReview ?> ulasan pembeli</strong>, dan <strong><?= (int) $perluVerif ?></strong> menunggu verifikasi transfer.
        </span>
      </div>
      <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-sm" style="background:#FFFFFF;color:var(--plum);white-space:nowrap;">Kelola Pesanan</a>
    </div>

    <div class="square-kpis">
      <div class="square-kpi">
        <strong><?= (int) $totalFav ?></strong>
        <span>Favorit</span>
      </div>
      <div class="square-kpi">
        <strong><?= (int) $totalProduk ?></strong>
        <span>Produk Aktif</span>
      </div>
      <div class="square-kpi">
        <strong><?= (int) $totalOrder ?></strong>
        <span>Pesanan</span>
      </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h2 style="margin:0;font-size:1.12rem;color:var(--ink);">Produk Terlaris</h2>
      <a href="<?= site_url('admin/produk') ?>" style="font-size:.86rem;font-weight:700;color:var(--coral);">Lihat semua</a>
    </div>

    <div class="product-grid" style="margin-bottom:22px;">
      <?php foreach ($produkTop as $p): ?>
        <div class="product-card">
          <?php if (! empty($p['foto'])): ?>
            <img src="<?= base_url('uploads/produk/' . $p['foto']) ?>" alt="<?= esc($p['nama']) ?>" class="product-media" width="320" height="240" loading="lazy">
          <?php endif; ?>
          <div style="padding:12px;">
            <strong style="display:block;font-size:.88rem;color:var(--ink);"><?= esc($p['nama']) ?></strong>
            <span style="font-size:.78rem;color:var(--muted);">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?> | Stok <?= (int) $p['stok'] ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="card" style="padding:0;margin-bottom:0;">
      <div style="padding:14px 16px;border-bottom:1px solid var(--border);font-weight:700;color:var(--ink);">Pesanan Masuk Terbaru</div>
      <div class="table-wrap">
        <table class="tbl">
          <thead><tr><th>Invoice</th><th>Penerima</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <?php foreach ($orders as $o): ?>
              <tr>
                <td class="mono" style="font-weight:600;"><?= esc($o['invoice']) ?></td>
                <td><?= esc($o['nama_penerima']) ?></td>
                <td>Rp <?= number_format((int) $o['total'], 0, ',', '.') ?></td>
                <td><span class="tag tag-<?= esc($o['status']) ?>"><?= esc(str_replace('_', ' ', ucfirst($o['status']))) ?></span></td>
                <td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>" class="btn btn-outline btn-sm">Detail</a></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <aside class="amber-panel">
    <h2 style="margin:0 0 12px;font-size:1.25rem;color:var(--ink);">Performa</h2>

    <div style="display:flex;justify-content:space-between;align-items:center;font-size:.86rem;">
      <strong>Pelanggan Baru (<?= count($pembeli) ?>)</strong>
      <a href="<?= site_url('admin/pelanggan') ?>" style="font-size:.8rem;font-weight:700;color:var(--ink);">lihat semua</a>
    </div>
    <div class="client-row">
      <?php foreach ($pembeli as $u): ?>
        <div class="client-chip">
          <div class="client-dot" aria-hidden="true"><?= esc(strtoupper(substr($u['nama'], 0, 2))) ?></div>
          <div style="font-size:.74rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= esc($u['nama']) ?></div>
        </div>
      <?php endforeach; ?>
    </div>

    <strong style="display:block;font-size:.9rem;margin-bottom:10px;">Progres Anda</strong>

    <div class="progress-card">
      <div style="display:flex;justify-content:space-between;font-size:.88rem;">
        <strong>Omzet / Target Rp 5 juta</strong>
        <strong>Rp <?= number_format((int) $omzet, 0, ',', '.') ?></strong>
      </div>
      <div class="prog-track"><div class="prog-fill" style="width:<?= min(100, (int) round($omzet / 5000000 * 100)) ?>%;"></div></div>
      <span style="font-size:.78rem;color:var(--muted);"><?= (int) $selesai ?> pesanan selesai</span>
    </div>

    <div class="progress-card">
      <div style="display:flex;justify-content:space-between;font-size:.88rem;">
        <strong>Menunggu Verifikasi</strong>
        <strong><?= (int) $perluVerif ?></strong>
      </div>
      <div class="prog-track"><div class="prog-fill" style="width:<?= $totalOrder > 0 ? min(100, (int) round(($perluVerif / $totalOrder) * 100)) : 0 ?>%;background:var(--coral);"></div></div>
      <span style="font-size:.78rem;color:var(--muted);">Butuh cek bukti transfer</span>
    </div>

    <div class="progress-card" style="margin-bottom:0;">
      <div style="display:flex;justify-content:space-between;font-size:.88rem;">
        <strong>Stok Menipis (&le; 6)</strong>
        <strong><?= count($stokTipis) ?> produk</strong>
      </div>
      <div class="prog-track"><div class="prog-fill" style="width:<?= $totalProduk > 0 ? min(100, (int) round((count($stokTipis) / $totalProduk) * 100)) : 0 ?>%;"></div></div>
      <a href="<?= site_url('admin/produk') ?>" style="font-size:.78rem;font-weight:700;color:var(--plum);">Kelola stok produk</a>
    </div>
  </aside>
</div>

<?= $this->endSection() ?>
