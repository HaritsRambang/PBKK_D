<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Ringkasan Studi Mahasiswa</h1>
    <p><?= esc($mhs['nama'] ?? '') ?> (<span class="mono"><?= esc($mhs['nim'] ?? '') ?></span>) | <?= esc($mhs['nama_prodi'] ?? '') ?> | Dosen Wali: <?= esc($mhs['nama_dosen_wali'] ?? '-') ?></p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="<?= site_url('mahasiswa/krs') ?>" class="btn btn-forest">Isi KRS</a>
    <a href="<?= site_url('mahasiswa/khs') ?>" class="btn btn-outline">Lihat KHS</a>
  </div>
</div>

<div class="metric-row" style="grid-template-columns:repeat(3,minmax(0,1fr));">
  <div class="metric-box"><span>IPK Kumulatif</span><strong class="mono"><?= number_format((float) $rekap['ipk'], 2) ?></strong></div>
  <div class="metric-box"><span>Total SKS Dinilai</span><strong class="mono"><?= (int) $rekap['total_sks'] ?> SKS</strong></div>
  <div class="metric-box"><span>Beban SKS <?= esc($periode) ?></span><strong class="mono"><?= (int) $sksAktif ?> / <?= (int) config('Akademik')->batasSks ?> SKS</strong></div>
</div>

<div class="card" style="padding:0;">
  <div style="padding:16px 18px;border-bottom:1px solid var(--border);font-weight:700;color:var(--forest);">Jadwal Kuliah Periode <?= esc($periode) ?></div>
  <?php if ($krsAktif === []): ?>
    <div class="empty-state" style="border:0;">Anda belum mengambil mata kuliah pada periode ini. Buka menu Pengisian KRS untuk memilih kelas.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Dosen Pengampu</th><th>Jadwal</th><th>Nilai</th></tr></thead>
        <tbody>
          <?php foreach ($krsAktif as $row): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($row['kode']) ?></td>
              <td><?= esc($row['nama_matkul']) ?></td>
              <td class="mono"><?= (int) $row['sks'] ?></td>
              <td><?= esc($row['nama_dosen']) ?></td>
              <td><?= esc($row['jadwal']) ?></td>
              <td><?= $row['nilai_huruf'] ? '<span class="pill pill-ok mono">' . esc($row['nilai_huruf']) . '</span>' : '<span class="pill pill-warn">Berjalan</span>' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
