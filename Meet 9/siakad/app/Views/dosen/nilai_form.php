<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Penilaian Kelas: <?= esc($matkul['kode']) ?> <?= esc($matkul['nama']) ?></h1>
    <p>Periode <?= esc($periode) ?>. Nilai huruf dan bobot dikonversi otomatis saat disimpan (A &ge; 86, AB &ge; 76, B &ge; 66, BC &ge; 61, C &ge; 56, D &ge; 41).</p>
  </div>
  <a href="<?= site_url('dosen/dashboard') ?>" class="btn btn-outline">Kembali ke Daftar Kelas</a>
</div>

<?php if ($peserta === []): ?>
  <div class="empty-state">Belum ada mahasiswa yang mengambil mata kuliah ini pada periode aktif.</div>
<?php else: ?>
  <form action="<?= site_url('dosen/kelas/' . $matkul['id'] . '/nilai') ?>" method="post" class="card" style="padding:0;">
    <?= csrf_field() ?>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Program Studi</th><th style="width:140px;">Nilai Angka (0-100)</th><th>Nilai Huruf</th><th>Bobot</th></tr></thead>
        <tbody>
          <?php foreach ($peserta as $p): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($p['nim']) ?></td>
              <td><?= esc($p['nama_mahasiswa']) ?></td>
              <td><?= esc($p['nama_prodi']) ?></td>
              <td>
                <input type="number" name="nilai[<?= (int) $p['id'] ?>]" value="<?= esc($p['nilai_angka'] ?? '') ?>" min="0" max="100" step="0.5" style="width:110px;min-height:38px;padding:6px 10px;border:1px solid var(--border);border-radius:6px;" aria-label="Nilai <?= esc($p['nama_mahasiswa']) ?>">
              </td>
              <td>
                <?php if ($p['nilai_huruf']): ?>
                  <span class="pill pill-ok mono"><?= esc($p['nilai_huruf']) ?></span>
                <?php else: ?>
                  <span class="pill pill-warn">Belum diisi</span>
                <?php endif; ?>
              </td>
              <td class="mono"><?= $p['bobot'] !== null ? number_format((float) $p['bobot'], 2) : '-' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div style="padding:16px 18px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;">
      <button type="submit" class="btn btn-forest">Simpan Semua Nilai</button>
    </div>
  </form>
<?php endif; ?>

<?= $this->endSection() ?>
