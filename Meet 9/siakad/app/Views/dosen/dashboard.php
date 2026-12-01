<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Kelas Perkuliahan Diampu</h1>
    <p>Periode aktif: <strong><?= esc($periode) ?></strong> | Mahasiswa perwalian: <strong><?= (int) $jmlWali ?> orang</strong></p>
  </div>
  <a href="<?= site_url('dosen/perwalian') ?>" class="btn btn-outline">Lihat Perwalian</a>
</div>

<?php if ($kelas === []): ?>
  <div class="empty-state">Anda belum ditugaskan mengampu mata kuliah pada periode ini.</div>
<?php else: ?>
  <div class="card" style="padding:0;">
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Jadwal</th><th>Peserta</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($kelas as $mk): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($mk['kode']) ?></td>
              <td><strong><?= esc($mk['nama']) ?></strong><div style="font-size:.82rem;color:var(--muted);"><?= esc($mk['nama_prodi']) ?></div></td>
              <td class="mono"><?= (int) $mk['sks'] ?></td>
              <td><?= esc($mk['jadwal']) ?></td>
              <td class="mono"><?= (int) $mk['jumlah_peserta'] ?> / <?= (int) $mk['kuota'] ?></td>
              <td><a href="<?= site_url('dosen/kelas/' . $mk['id'] . '/nilai') ?>" class="btn btn-forest btn-sm">Input Nilai</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?= $this->endSection() ?>
