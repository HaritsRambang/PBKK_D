<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Cetak KHS') ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/siakad.css') ?>">
</head>
<body style="background:#FFFFFF;">
  <main class="wrap" style="padding:28px 20px;max-width:860px;">
    <div class="no-print" style="margin-bottom:20px;display:flex;gap:10px;">
      <button type="button" onclick="window.print()" class="btn btn-forest">Cetak / Simpan PDF</button>
      <a href="<?= site_url('mahasiswa/khs') ?>" class="btn btn-outline">Kembali</a>
    </div>

    <div style="border-bottom:2px solid var(--forest);padding-bottom:14px;margin-bottom:20px;">
      <h1 class="serif" style="margin:0;color:var(--forest);font-size:1.7rem;">TRANSKRIP SEMENTARA &amp; KARTU HASIL STUDI</h1>
      <p style="margin:4px 0 0;color:var(--muted);">Sistem Informasi Akademik (SIAKAD) | Dicetak pada <?= date('d/m/Y H:i') ?> WIB</p>
    </div>

    <table class="tbl" style="margin-bottom:22px;">
      <tr><th style="width:180px;">Nama Mahasiswa</th><td><?= esc($mhs['nama'] ?? '-') ?></td><th style="width:140px;">NIM</th><td class="mono"><?= esc($mhs['nim'] ?? '-') ?></td></tr>
      <tr><th>Program Studi</th><td><?= esc($mhs['nama_prodi'] ?? '-') ?></td><th>Angkatan</th><td class="mono"><?= esc($mhs['angkatan'] ?? '-') ?></td></tr>
      <tr><th>Dosen Wali</th><td><?= esc($mhs['nama_dosen_wali'] ?? '-') ?></td><th>IPK Kumulatif</th><td class="mono"><strong><?= number_format((float) $rekap['ipk'], 2) ?></strong> (<?= (int) $rekap['total_sks'] ?> SKS)</td></tr>
    </table>

    <?php foreach ($rekap['semester'] as $smt): ?>
      <h2 style="font-size:1.05rem;color:var(--forest);margin:18px 0 8px;">Periode <?= esc($smt['periode']) ?> | IPS: <?= number_format((float) $smt['ip'], 2) ?></h2>
      <table class="tbl" style="margin-bottom:16px;">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Angka</th><th>Huruf</th><th>Bobot</th><th>Mutu</th></tr></thead>
        <tbody>
          <?php foreach ($smt['items'] as $item): ?>
            <tr>
              <td class="mono"><?= esc($item['kode']) ?></td>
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
    <?php endforeach; ?>
  </main>
</body>
</html>
