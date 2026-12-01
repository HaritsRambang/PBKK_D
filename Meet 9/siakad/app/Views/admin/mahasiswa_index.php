<?= $this->extend('layouts/portal') ?>
<?= $this->section('content') ?>

<div class="page-head">
  <div>
    <h1 class="serif">Data Mahasiswa</h1>
    <p>Daftar mahasiswa aktif beserta program studi dan dosen wali.</p>
  </div>
  <a href="<?= site_url('admin/mahasiswa/baru') ?>" class="btn btn-forest">Tambah Mahasiswa</a>
</div>

<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Program Studi</th><th>Angkatan</th><th>Dosen Wali</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach ($list as $m): ?>
          <tr>
            <td class="mono" style="font-weight:600;"><?= esc($m['nim']) ?></td>
            <td><strong><?= esc($m['nama']) ?></strong></td>
            <td><?= esc($m['nama_prodi']) ?></td>
            <td class="mono"><?= (int) $m['angkatan'] ?></td>
            <td><?= esc($m['nama_dosen_wali'] ?: 'Belum ditetapkan') ?></td>
            <td>
              <form action="<?= site_url('admin/mahasiswa/' . $m['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus mahasiswa dan akunnya?');">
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

<?= $this->endSection() ?>
