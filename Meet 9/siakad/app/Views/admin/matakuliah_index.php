<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="page-head">
  <div>
    <h1 class="serif">Mata Kuliah &amp; Jadwal</h1>
    <p>Atur beban SKS, kuota kelas, dosen pengampu, dan jadwal perkuliahan.</p>
  </div>
</div>

<div class="split-2">
  <div class="card">
    <h2 style="margin:0 0 14px;font-size:1.05rem;color:var(--forest);">Tambah Mata Kuliah</h2>
    <form action="<?= site_url('admin/matakuliah') ?>" method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label for="kode">Kode MK</label>
        <input type="text" id="kode" name="kode" class="mono" value="<?= esc(old('kode')) ?>" placeholder="Contoh: IF312" required>
        <?php if (isset($errors['kode'])): ?><div class="field-err"><?= esc($errors['kode']) ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label for="nama">Nama Mata Kuliah</label>
        <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" required>
      </div>
      <div class="field">
        <label for="prodi_id">Program Studi</label>
        <select id="prodi_id" name="prodi_id" required>
          <?php foreach ($prodi as $p): ?><option value="<?= (int) $p['id'] ?>"><?= esc($p['nama']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="field">
        <label for="dosen_id">Dosen Pengampu</label>
        <select id="dosen_id" name="dosen_id" required>
          <?php foreach ($dosen as $d): ?><option value="<?= (int) $d['id'] ?>"><?= esc($d['nama']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
        <div class="field"><label for="sks">SKS</label><input type="number" id="sks" name="sks" value="3" min="1" max="6" required></div>
        <div class="field"><label for="semester">Smt</label><input type="number" id="semester" name="semester" value="5" min="1" max="8" required></div>
        <div class="field"><label for="kuota">Kuota</label><input type="number" id="kuota" name="kuota" value="35" min="1" required></div>
      </div>
      <div class="field">
        <label for="jadwal">Jadwal &amp; Ruang</label>
        <input type="text" id="jadwal" name="jadwal" value="<?= esc(old('jadwal')) ?>" placeholder="Senin 10:00 - 12:00 (IF-103)" required>
      </div>
      <button type="submit" class="btn btn-forest" style="width:100%;">Simpan Mata Kuliah</button>
    </form>
  </div>

  <div class="card" style="padding:0;">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>Dosen</th><th>SKS</th><th>Kuota</th><th>Jadwal</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($list as $mk): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($mk['kode']) ?></td>
              <td><strong><?= esc($mk['nama']) ?></strong><div style="font-size:.8rem;color:var(--muted);"><?= esc($mk['nama_prodi']) ?></div></td>
              <td><?= esc($mk['nama_dosen']) ?></td>
              <td class="mono"><?= (int) $mk['sks'] ?></td>
              <td class="mono"><?= (int) $mk['kuota'] ?></td>
              <td style="font-size:.84rem;"><?= esc($mk['jadwal']) ?></td>
              <td>
                <form action="<?= site_url('admin/matakuliah/' . $mk['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus mata kuliah ini?');">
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
