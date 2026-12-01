<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Kartu Hasil Studi (KHS)</h1>
    <p>IPK Kumulatif: <strong class="mono"><?= number_format((float) $rekap['ipk'], 2) ?></strong> | Total SKS Dinilai: <strong class="mono"><?= (int) $rekap['total_sks'] ?> SKS</strong></p>
  </div>
  <a href="<?= site_url('mahasiswa/khs/cetak') ?>" target="_blank" rel="noopener" class="btn btn-ochre">Versi Cetak KHS</a>
</div>

<?php if ($rekap['semester'] === []): ?>
  <div class="empty-state">Belum ada riwayat pengambilan mata kuliah atau nilai yang tercatat.</div>
<?php else: ?>
  <?php foreach ($rekap['semester'] as $smt): ?>
    <div class="card" style="padding:0;">
      <div style="padding:14px 18px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
        <strong style="color:var(--forest);">Periode <?= esc($smt['periode']) ?></strong>
        <span class="pill pill-ok mono">IPS: <?= number_format((float) $smt['ip'], 2) ?> (<?= (int) $smt['sks_dinilai'] ?> SKS)</span>
      </div>
      <div class="table-wrap">
        <table class="tbl">
          <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Angka</th><th>Huruf</th><th>Bobot</th><th>Mutu</th></tr></thead>
          <tbody>
            <?php foreach ($smt['items'] as $item): ?>
              <tr>
                <td class="mono" style="font-weight:600;"><?= esc($item['kode']) ?></td>
                <td><?= esc($item['nama_matkul']) ?></td>
                <td class="mono"><?= (int) $item['sks'] ?></td>
                <td class="mono"><?= $item['nilai_angka'] !== null ? number_format((float) $item['nilai_angka'], 2) : '-' ?></td>
                <td class="mono"><?= esc($item['nilai_huruf'] ?? '-') ?></td>
                <td class="mono"><?= $item['bobot'] !== null ? number_format((float) $item['bobot'], 2) : '-' ?></td>
                <td class="mono"><?= $item['bobot'] !== null ? number_format((int) $item['sks'] * (float) $item['bobot'], 2) : '-' ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?= $this->endSection() ?>
