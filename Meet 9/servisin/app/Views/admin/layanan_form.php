<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<?php
$errors = session()->getFlashdata('errors') ?? [];
$isEdit = $layanan !== null;
$action = $isEdit ? site_url('admin/layanan/' . $layanan['id']) : site_url('admin/layanan');
?>

<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);"><?= $isEdit ? 'Ubah Layanan Servis' : 'Tambah Layanan Baru' ?></h1>
    <p>Pastikan harga dan estimasi durasi sesuai standar bengkel.</p>
  </div>
  <a href="<?= site_url('admin/layanan') ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card" style="max-width:680px;">
  <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <div class="field">
      <label for="nama_layanan">Nama Layanan</label>
      <input type="text" id="nama_layanan" name="nama_layanan" value="<?= esc(old('nama_layanan', $layanan['nama_layanan'] ?? '')) ?>" required>
      <?php if (isset($errors['nama_layanan'])): ?><div class="field-err"><?= esc($errors['nama_layanan']) ?></div><?php endif; ?>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
      <div class="field">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" required>
          <?php foreach (['Berkala', 'Mesin', 'Kaki-kaki', 'Kelistrikan'] as $kat): ?>
            <option value="<?= esc($kat) ?>" <?= old('kategori', $layanan['kategori'] ?? '') === $kat ? 'selected' : '' ?>><?= esc($kat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="1000" value="<?= esc(old('harga', $layanan['harga'] ?? '')) ?>" required>
        <?php if (isset($errors['harga'])): ?><div class="field-err"><?= esc($errors['harga']) ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label for="estimasi_jam">Estimasi (Jam)</label>
        <input type="number" id="estimasi_jam" name="estimasi_jam" step="0.5" min="0.5" value="<?= esc(old('estimasi_jam', $layanan['estimasi_jam'] ?? '1.0')) ?>" required>
      </div>
    </div>

    <div class="field">
      <label for="deskripsi">Deskripsi Pekerjaan</label>
      <textarea id="deskripsi" name="deskripsi" required><?= esc(old('deskripsi', $layanan['deskripsi'] ?? '')) ?></textarea>
      <?php if (isset($errors['deskripsi'])): ?><div class="field-err"><?= esc($errors['deskripsi']) ?></div><?php endif; ?>
    </div>

    <div class="field">
      <label for="foto">Foto Layanan (Opsional, JPG/PNG/WebP maks. 2 MB)</label>
      <input type="file" id="foto" name="foto" accept="image/*">
      <?php if (isset($errors['foto'])): ?><div class="field-err"><?= esc($errors['foto']) ?></div><?php endif; ?>
      <div style="margin-top:10px;">
        <img id="fotoPreview" src="<?= ! empty($layanan['foto']) ? base_url('uploads/layanan/' . $layanan['foto']) : '' ?>" alt="Pratinjau foto layanan" style="max-width:280px;border-radius:var(--radius-sm);border:1px solid var(--border);<?= empty($layanan['foto']) ? 'display:none;' : '' ?>">
      </div>
    </div>

    <div class="field" style="display:flex;align-items:center;gap:8px;">
      <input type="checkbox" id="is_aktif" name="is_aktif" value="1" <?= old('is_aktif', $layanan['is_aktif'] ?? 1) ? 'checked' : '' ?> style="width:20px;min-height:20px;">
      <label for="is_aktif" style="margin:0;">Tampilkan layanan ini di katalog publik</label>
    </div>

    <button type="submit" class="btn btn-accent"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Layanan' ?></button>
  </form>
</div>

<script>
document.getElementById('foto').addEventListener('change', function (e) {
  var file = e.target.files[0];
  var img = document.getElementById('fotoPreview');
  if (!file) return;
  var reader = new FileReader();
  reader.onload = function (ev) {
    img.src = ev.target.result;
    img.style.display = 'block';
  };
  reader.readAsDataURL(file);
});
</script>

<?= $this->endSection() ?>
