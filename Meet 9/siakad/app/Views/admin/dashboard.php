<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Ringkasan Akademik</h1>
    <p>Statistik mahasiswa, distribusi nilai, dan aktivitas KRS pada periode <strong><?= esc($periode) ?></strong>.</p>
  </div>
  <a href="<?= site_url('admin/mahasiswa/baru') ?>" class="btn btn-forest">Tambah Mahasiswa</a>
</div>

<div class="metric-row">
  <div class="metric-box c-blue">
    <span>Total Mahasiswa</span>
    <strong><?= (int) $jmlMhs ?></strong>
    <small><?= (int) $jmlProdi ?> Program Studi</small>
  </div>
  <div class="metric-box c-green">
    <span>Dosen Aktif</span>
    <strong><?= (int) $jmlDosen ?></strong>
    <small>Pengampu &amp; Wali</small>
  </div>
  <div class="metric-box c-amber">
    <span>Rata-rata Nilai</span>
    <strong><?= number_format((float) $rataNilai, 1) ?></strong>
    <small>Dari KRS ternilai</small>
  </div>
  <div class="metric-box c-teal">
    <span>Mata Kuliah</span>
    <strong><?= (int) $jmlMatkul ?></strong>
    <small>Kelas ditawarkan</small>
  </div>
</div>

<div class="dash-grid">
  <div class="card" style="margin-bottom:0;">
    <h2 class="card-title">Distribusi Nilai Mahasiswa</h2>
    <canvas id="donutNilai" height="210"></canvas>
  </div>

  <div class="card" style="margin-bottom:0;">
    <h2 class="card-title">Rata-rata Nilai per Mata Kuliah</h2>
    <canvas id="barMatkul" height="210"></canvas>
  </div>

  <div class="card" style="margin-bottom:0;">
    <h2 class="card-title">IPK Tertinggi</h2>
    <?php foreach ($topMhs as $idx => $m): ?>
      <div class="rank-item">
        <div style="display:flex;align-items:center;gap:10px;">
          <span class="rank-num"><?= $idx + 1 ?></span>
          <div>
            <strong style="display:block;color:var(--navy);"><?= esc($m['nama']) ?></strong>
            <span class="mono" style="font-size:.76rem;color:var(--muted);"><?= esc($m['nim']) ?> (<?= (int) $m['sks'] ?> SKS)</span>
          </div>
        </div>
        <strong class="mono" style="color:var(--kpi-green);"><?= number_format((float) $m['ipk'], 2) ?></strong>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<div class="card" style="padding:0;">
  <div style="padding:14px 18px;border-bottom:1px solid var(--border);font-weight:700;color:var(--navy);">Ringkasan Pengambilan KRS Terbaru</div>
  <div class="table-wrap">
    <table class="tbl">
      <thead>
        <tr><th>NIM</th><th>Mahasiswa</th><th>Mata Kuliah</th><th>SKS</th><th>Periode</th><th>Nilai</th></tr>
      </thead>
      <tbody>
        <?php foreach ($krsTerbaru as $row): ?>
          <tr>
            <td class="mono"><?= esc($row['nim']) ?></td>
            <td><?= esc($row['nama_mhs']) ?></td>
            <td><span class="mono"><?= esc($row['kode']) ?></span> - <?= esc($row['nama_mk']) ?></td>
            <td class="mono"><?= (int) $row['sks'] ?></td>
            <td><?= esc($row['periode']) ?></td>
            <td>
              <?php if ($row['nilai_huruf']): ?>
                <span class="pill pill-ok"><?= esc($row['nilai_huruf']) ?> (<?= esc($row['nilai_angka']) ?>)</span>
              <?php else: ?>
                <span class="pill pill-warn">Belum dinilai</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" defer></script>
<script>
window.addEventListener('DOMContentLoaded', function () {
  if (typeof Chart === 'undefined') return;
  var dist = <?= json_encode(array_values($distribusi)) ?>;
  var distLabels = <?= json_encode(array_keys($distribusi)) ?>;
  new Chart(document.getElementById('donutNilai'), {
    type: 'doughnut',
    data: {
      labels: distLabels,
      datasets: [{ data: dist, backgroundColor: ['#2356A8', '#1B7A54', '#176E7A', '#B96B16', '#7A5C99', '#B83B3B'], borderWidth: 1 }]
    },
    options: { plugins: { legend: { position: 'bottom' } }, cutout: '62%' }
  });

  var mkLabels = <?= json_encode(array_keys($avgPerMk)) ?>;
  var mkValues = <?= json_encode(array_values($avgPerMk)) ?>;
  new Chart(document.getElementById('barMatkul'), {
    type: 'bar',
    data: {
      labels: mkLabels,
      datasets: [{ label: 'Rata-rata Nilai', data: mkValues, backgroundColor: '#2356A8', borderRadius: 6 }]
    },
    options: {
      scales: { y: { beginAtZero: true, max: 100 } },
      plugins: { legend: { display: false } }
    }
  });
});
</script>

<?= $this->endSection() ?>
