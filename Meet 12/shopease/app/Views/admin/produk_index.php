<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 class="display" style="font-size:1.7rem;">Produk Belajar &amp; Meja Kerja</h1>
    <p>Kelola katalog, harga jual, stok, dan foto produk.</p>
  </div>
  <a href="<?= site_url('admin/produk/baru') ?>" class="btn btn-crema">Tambah Produk</a>
</div>

<form method="get" class="card" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:16px">
  <input name="q" aria-label="Cari produk" value="<?= esc($q) ?>" placeholder="Cari nama produk">
  <select name="aktif" aria-label="Status produk">
    <option value="">Semua status</option>
    <option value="1" <?= $aktif === '1' ? 'selected' : '' ?>>Aktif</option>
    <option value="0" <?= $aktif === '0' ? 'selected' : '' ?>>Nonaktif</option>
  </select>
  <button class="btn btn-crema">Cari</button>
</form>
<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th>Produk</th><th>Kategori</th><th>Jenis</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($list as $p): ?>
          <tr>
            <td><strong><?= esc($p['nama']) ?></strong><div style="font-size:.8rem;color:var(--muted);"><?= esc($p['merek']) ?> (<?= (int) $p['berat_gram'] ?>g)</div></td>
            <td><span class="tag"><?= esc($p['nama_kategori']) ?></span></td>
            <td><?= esc($p['jenis_produk']) ?></td>
            <td>Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></td>
            <td class="mono"><?= (int) $p['stok'] ?></td>
            <td><?= $p['is_aktif'] ? 'Aktif' : 'Nonaktif' ?></td>
            <td style="display:flex;gap:6px;">
              <a href="<?= site_url('admin/produk/' . $p['id'] . '/edit') ?>" class="btn btn-outline btn-sm">Ubah</a>
              <?php if ($p['is_aktif']): ?>
              <form action="<?= site_url('admin/produk/' . $p['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Nonaktifkan produk ini?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger btn-sm">Nonaktifkan</button>
              </form>
              <?php endif ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $pager->links('produk') ?>
<?= $this->endSection() ?>
