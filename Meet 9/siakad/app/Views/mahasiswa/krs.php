<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Kartu Rencana Studi (KRS)</h1>
    <p>Periode <?= esc($periode) ?> | Beban saat ini: <strong class="mono"><?= (int) $sksAktif ?> / <?= (int) $batasSks ?> SKS</strong></p>
  </div>
</div>

<div class="card" style="padding:0;">
  <div style="padding:14px 18px;border-bottom:1px solid var(--border);font-weight:700;color:var(--forest);">Mata Kuliah Diambil Periode Ini</div>
  <?php if ($diambil === []): ?>
    <div class="empty-state" style="border:0;">Belum ada mata kuliah diambil. Pilih dari katalog kelas di bawah.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="tbl">
        <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Jadwal</th><th>Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($diambil as $d): ?>
            <tr>
              <td class="mono" style="font-weight:600;"><?= esc($d['kode']) ?></td>
              <td><?= esc($d['nama_matkul']) ?></td>
              <td class="mono"><?= (int) $d['sks'] ?></td>
              <td><?= esc($d['jadwal']) ?></td>
              <td>
                <?php if ($d['nilai_angka'] === null): ?>
                  <form action="<?= site_url('mahasiswa/krs/' . $d['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Batalkan mata kuliah ini dari KRS?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger btn-sm">Batal</button>
                  </form>
                <?php else: ?>
                  <span class="pill pill-ok">Sudah dinilai</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<form action="<?= site_url('mahasiswa/krs') ?>" method="post" class="card" style="padding:0;">
  <?= csrf_field() ?>
  <div style="padding:14px 18px;border-bottom:1px solid var(--border);font-weight:700;color:var(--forest);">Katalog Kelas Ditawarkan</div>
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th style="width:52px;">Pilih</th><th>Kode</th><th>Mata Kuliah</th><th>Dosen</th><th>SKS</th><th>Kuota</th><th>Jadwal</th></tr></thead>
      <tbody>
        <?php foreach ($katalog as $mk): ?>
          <?php $penuh = $mk['terisi'] >= (int) $mk['kuota']; ?>
          <tr>
            <td>
              <?php if ($mk['sudah_diambil']): ?>
                <span class="pill pill-ok">Diambil</span>
              <?php elseif ($penuh): ?>
                <span class="pill pill-err">Penuh</span>
              <?php else: ?>
                <input type="checkbox" name="matakuliah_ids[]" value="<?= (int) $mk['id'] ?>" aria-label="Pilih <?= esc($mk['nama']) ?>" style="width:18px;height:18px;">
              <?php endif; ?>
            </td>
            <td class="mono" style="font-weight:600;"><?= esc($mk['kode']) ?></td>
            <td><strong><?= esc($mk['nama']) ?></strong></td>
            <td><?= esc($mk['nama_dosen']) ?></td>
            <td class="mono"><?= (int) $mk['sks'] ?></td>
            <td class="mono"><?= (int) $mk['terisi'] ?> / <?= (int) $mk['kuota'] ?></td>
            <td style="font-size:.85rem;"><?= esc($mk['jadwal']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div style="padding:16px 18px;border-top:1px solid var(--border);display:flex;justify-content:flex-end;">
    <button type="submit" class="btn btn-forest">Simpan Pilihan KRS</button>
  </div>
</form>

<?= $this->endSection() ?>
