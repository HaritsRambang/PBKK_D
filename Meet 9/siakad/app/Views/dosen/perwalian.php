<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Mahasiswa Perwalian</h1>
    <p>Daftar mahasiswa yang berada di bawah bimbingan akademik Anda.</p>
  </div>
</div>

<?php if ($list === []): ?>
  <div class="empty-state">Belum ada mahasiswa perwalian yang terdaftar pada akun Anda.</div>
<?php else: ?>
  <div class="card" style="padding:0;">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Program Studi</th><th>Angkatan</th><th>Alamat</th></tr></thead>
        <tbody>
          <?php foreach ($list as $m): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($m['nim']) ?></td>
              <td><strong><?= esc($m['nama']) ?></strong></td>
              <td><?= esc($m['nama_prodi']) ?></td>
              <td class="mono"><?= (int) $m['angkatan'] ?></td>
              <td><?= esc($m['alamat'] ?: '-') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
