<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<?php
$errors = session()->getFlashdata('errors') ?? [];
$isEdit = $produk !== null;
$action = $isEdit ? site_url('admin/produk/' . $produk['id']) : site_url('admin/produk');
?>

<div class="section-head">
  <h1 class="display" style="font-size:1.7rem;"><?= $isEdit ? 'Ubah Produk' : 'Tambah Produk Baru' ?></h1>
  <a href="<?= site_url('admin/produk') ?>" class="btn btn-outline">Kembali</a>
</div>

<form action="<?= $action ?>" method="post" enctype="multipart/form-data" class="card" style="max-width:720px;">
  <?= csrf_field() ?>
  <div class="field">
    <label for="nama">Nama Produk</label>
    <input type="text" id="nama" name="nama" value="<?= esc(old('nama', $produk['nama'] ?? '')) ?>" required>
    <?php if (isset($errors['nama'])): ?><div class="field-err"><?= esc($errors['nama']) ?></div><?php endif; ?>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
    <div class="field">
      <label for="kategori_id">Kategori</label>
      <select id="kategori_id" name="kategori_id">
        <?php foreach ($kategori as $k): ?>
          <option value="<?= (int) $k['id'] ?>" <?= (int) old('kategori_id', $produk['kategori_id'] ?? 0) === (int) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="jenis_produk">Jenis Produk</label>
      <select id="jenis_produk" name="jenis_produk">
        <?php foreach (['ATK', 'Aksesori', 'Elektronik', 'Perlengkapan'] as $r): ?>
          <option value="<?= esc($r) ?>" <?= old('jenis_produk', $produk['jenis_produk'] ?? '') === $r ? 'selected' : '' ?>><?= esc($r) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="berat_gram">Berat (gram)</label>
      <input type="number" id="berat_gram" name="berat_gram" value="<?= esc(old('berat_gram', $produk['berat_gram'] ?? 250)) ?>" required>
    </div>
  </div>
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
    <div class="field"><label for="merek">Origin / Daerah</label><input type="text" id="merek" name="merek" value="<?= esc(old('merek', $produk['merek'] ?? '')) ?>" required></div>
    <div class="field"><label for="harga">Harga (Rp)</label><input type="number" id="harga" name="harga" value="<?= esc(old('harga', $produk['harga'] ?? '')) ?>" required></div>
    <div class="field"><label for="stok">Stok</label><input type="number" id="stok" name="stok" value="<?= esc(old('stok', $produk['stok'] ?? 10)) ?>" required></div>
  </div>
  <div class="field">
    <label for="spesifikasi">Spesifikasi / Spesifikasi Singkat</label>
    <input type="text" id="spesifikasi" name="spesifikasi" value="<?= esc(old('spesifikasi', $produk['spesifikasi'] ?? '')) ?>" required>
  </div>
  <div class="field">
    <label for="deskripsi">Deskripsi Lengkap</label>
    <textarea id="deskripsi" name="deskripsi" required><?= esc(old('deskripsi', $produk['deskripsi'] ?? '')) ?></textarea>
  </div>
  <div class="field">
    <label for="foto">Foto Produk (Opsional, JPG/PNG/WebP maks. 2 MB)</label>
    <input type="file" id="foto" name="foto" accept="image/*">
    <div style="margin-top:10px;">
      <img id="fotoPreview" src="<?= ! empty($produk['foto']) ? base_url('uploads/produk/' . $produk['foto']) : '' ?>" alt="Pratinjau foto produk" style="max-width:260px;border-radius:6px;border:1px solid var(--border);<?= empty($produk['foto']) ? 'display:none;' : '' ?>">
    </div>
  </div>
  <div class="field" style="display:flex;align-items:center;gap:8px;">
    <input type="checkbox" id="is_aktif" name="is_aktif" value="1" <?= old('is_aktif', $produk['is_aktif'] ?? 1) ? 'checked' : '' ?> style="width:20px;min-height:20px;">
    <label for="is_aktif" style="margin:0;">Tampilkan produk di etalase</label>
  </div>
  <button type="submit" class="btn btn-crema"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Produk' ?></button>
</form>

<script>
document.getElementById('foto').addEventListener('change', function (e) {
  var file = e.target.files[0];
  var img = document.getElementById('fotoPreview');
  if (!file) return;
  var r = new FileReader();
  r.onload = function (ev) { img.src = ev.target.result; img.style.display = 'block'; };
  r.readAsDataURL(file);
});
</script>

<?= $this->endSection() ?>
