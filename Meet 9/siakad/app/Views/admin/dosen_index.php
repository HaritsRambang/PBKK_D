<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="page-head">
  <div>
    <h1 class="serif">Data Dosen</h1>
    <p>Menambah dosen sekaligus membuat akun login dosen (password awal: <span class="mono">dosen123</span>).</p>
  </div>
</div>

<div class="split-2">
  <div class="card">
    <h2 style="margin:0 0 14px;font-size:1.05rem;color:var(--forest);">Tambah Dosen</h2>
    <form action="<?= site_url('admin/dosen') ?>" method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label for="nidn">NIDN</label>
        <input type="text" id="nidn" name="nidn" class="mono" value="<?= esc(old('nidn')) ?>" required>
        <?php if (isset($errors['nidn'])): ?><div class="field-err"><?= esc($errors['nidn']) ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label for="username">Username Login</label>
        <input type="text" id="username" name="username" class="mono" value="<?= esc(old('username')) ?>" placeholder="Contoh: dosen3" required>
        <?php if (isset($errors['username'])): ?><div class="field-err"><?= esc($errors['username']) ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label for="nama">Nama Lengkap &amp; Gelar</label>
        <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" required>
      </div>
      <div class="field">
        <label for="prodi_id">Program Studi</label>
        <select id="prodi_id" name="prodi_id" required>
          <?php foreach ($prodi as $p): ?>
            <option value="<?= (int) $p['id'] ?>"><?= esc($p['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="keahlian">Bidang Keahlian</label>
        <input type="text" id="keahlian" name="keahlian" value="<?= esc(old('keahlian')) ?>" placeholder="Contoh: Sistem Terdistribusi">
      </div>
      <button type="submit" class="btn btn-forest" style="width:100%;">Simpan Dosen</button>
    </form>
  </div>

  <div class="card" style="padding:0;">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>NIDN</th><th>Nama Dosen</th><th>Prodi</th><th>Keahlian</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($list as $d): ?>
            <tr>
              <td class="mono"><?= esc($d['nidn']) ?></td>
              <td><strong><?= esc($d['nama']) ?></strong></td>
              <td><?= esc($d['nama_prodi']) ?></td>
              <td><?= esc($d['keahlian'] ?: '-') ?></td>
              <td>
                <form action="<?= site_url('admin/dosen/' . $d['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus data dosen ini?');">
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
