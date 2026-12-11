<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 class="display" style="margin:0 0 18px;color:var(--jenis);font-size:1.7rem;">Kategori Produk</h1>

<div style="display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start;">
  <form action="<?= site_url('admin/kategori') ?>" method="post" class="card">
    <?= csrf_field() ?>
    <div class="field">
      <label for="nama">Nama Kategori Baru</label>
      <input type="text" id="nama" name="nama" placeholder="Contoh: Drip Bag" required>
    </div>
    <button type="submit" class="btn btn-crema" style="width:100%;">Simpan Kategori</button>
  </form>

  <div class="card" style="padding:0;">
    <table class="tbl">
      <thead><tr><th>Kategori</th><th>Slug</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($list as $k): ?>
          <tr>
            <td><form method="post" action="<?= site_url('admin/kategori/' . $k['id']) ?>"><?= csrf_field() ?><input aria-label="Nama kategori" name="nama" value="<?= esc($k['nama']) ?>" required maxlength="80"><button class="btn btn-outline btn-sm">Ubah</button></form></td>
            <td class="mono"><?= esc($k['slug']) ?></td>
            <td>
              <form action="<?= site_url('admin/kategori/' . $k['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus kategori ini?');">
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
