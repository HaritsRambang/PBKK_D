<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="page-head">
  <div>
    <h1 class="serif">Program Studi</h1>
    <p>Kelola daftar program studi dan fakultas naungannya.</p>
  </div>
</div>

<div class="split-2">
  <div class="card">
    <h2 style="margin:0 0 14px;font-size:1.05rem;color:var(--forest);">Tambah Program Studi</h2>
    <form action="<?= site_url('admin/prodi') ?>" method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label for="kode">Kode Prodi</label>
        <input type="text" id="kode" name="kode" class="mono" value="<?= esc(old('kode')) ?>" placeholder="Contoh: RKA" required>
        <?php if (isset($errors['kode'])): ?><div class="field-err"><?= esc($errors['kode']) ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label for="nama">Nama Program Studi</label>
        <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" placeholder="Rekayasa Kecerdasan Artifisial" required>
      </div>
      <div class="field">
        <label for="fakultas">Fakultas</label>
        <input type="text" id="fakultas" name="fakultas" value="<?= esc(old('fakultas', 'FTEIC')) ?>" required>
      </div>
      <button type="submit" class="btn btn-forest" style="width:100%;">Simpan Prodi</button>
    </form>
  </div>

  <div class="card" style="padding:0;">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Kode</th><th>Nama Program Studi</th><th>Fakultas</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($list as $p): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($p['kode']) ?></td>
              <td><?= esc($p['nama']) ?></td>
              <td><?= esc($p['fakultas']) ?></td>
              <td>
                <form action="<?= site_url('admin/prodi/' . $p['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus program studi ini?');">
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
</div>

<?= $this->endSection() ?>
