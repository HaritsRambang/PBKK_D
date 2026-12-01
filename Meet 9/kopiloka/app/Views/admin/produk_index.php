<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 class="display" style="font-size:1.7rem;">Produk Kopi &amp; Alat Seduh</h1>
    <p>Kelola katalog, harga jual, stok, dan foto produk.</p>
  </div>
  <a href="<?= site_url('admin/produk/baru') ?>" class="btn btn-crema">Tambah Produk</a>
</div>

<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th>Produk</th><th>Kategori</th><th>Roast</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($list as $p): ?>
          <tr>
            <td><strong><?= esc($p['nama']) ?></strong><div style="font-size:.8rem;color:var(--muted);"><?= esc($p['origin']) ?> (<?= (int) $p['berat_gram'] ?>g)</div></td>
            <td><span class="tag"><?= esc($p['nama_kategori']) ?></span></td>
            <td><?= esc($p['roast_level']) ?></td>
            <td>Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></td>
            <td class="mono"><?= (int) $p['stok'] ?></td>
            <td style="display:flex;gap:6px;">
              <a href="<?= site_url('admin/produk/' . $p['id'] . '/edit') ?>" class="btn btn-outline btn-sm">Ubah</a>
              <form action="<?= site_url('admin/produk/' . $p['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus produk ini?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
