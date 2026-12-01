<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="page-head">
  <div>
    <h1 class="serif">Tambah Mahasiswa Baru</h1>
    <p>Akun login mahasiswa dibuat otomatis dalam satu transaksi database (username &amp; password awal = NIM).</p>
  </div>
  <a href="<?= site_url('admin/mahasiswa') ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card" style="max-width:640px;">
  <form action="<?= site_url('admin/mahasiswa') ?>" method="post">
    <?= csrf_field() ?>
    <div class="field">
      <label for="nim">NIM</label>
      <input type="text" id="nim" name="nim" class="mono" value="<?= esc(old('nim')) ?>" placeholder="Contoh: 5025231099" required>
      <?php if (isset($errors['nim'])): ?><div class="field-err"><?= esc($errors['nim']) ?></div><?php endif; ?>
    </div>
    <div class="field">
      <label for="nama">Nama Lengkap</label>
      <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" required>
      <?php if (isset($errors['nama'])): ?><div class="field-err"><?= esc($errors['nama']) ?></div><?php endif; ?>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
      <div class="field">
        <label for="prodi_id">Program Studi</label>
        <select id="prodi_id" name="prodi_id" required>
          <?php foreach ($prodi as $p): ?>
            <option value="<?= (int) $p['id'] ?>" <?= (int) old('prodi_id') === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="angkatan">Tahun Angkatan</label>
        <input type="number" id="angkatan" name="angkatan" value="<?= esc(old('angkatan', '2024')) ?>" required>
      </div>
    </div>
    <div class="field">
      <label for="dosen_wali_id">Dosen Wali</label>
      <select id="dosen_wali_id" name="dosen_wali_id">
        <option value="">Pilih dosen wali (opsional)</option>
        <?php foreach ($dosen as $d): ?>
          <option value="<?= (int) $d['id'] ?>"><?= esc($d['nama']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="field">
      <label for="alamat">Alamat</label>
      <input type="text" id="alamat" name="alamat" value="<?= esc(old('alamat')) ?>" placeholder="Alamat domisili mahasiswa">
    </div>
    <button type="submit" class="btn btn-forest">Simpan Mahasiswa &amp; Buat Akun</button>
  </form>
</div>

<?= $this->endSection() ?>
