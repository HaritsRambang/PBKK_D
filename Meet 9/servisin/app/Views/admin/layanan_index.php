<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);">Master Layanan Servis</h1>
    <p>Kelola daftar paket perawatan, harga, estimasi durasi, dan foto layanan.</p>
  </div>
  <a href="<?= site_url('admin/layanan/baru') ?>" class="btn btn-accent">Tambah Layanan</a>
</div>

<form method="get" action="<?= site_url('admin/layanan') ?>" style="display:flex;gap:10px;margin-bottom:18px;max-width:420px;">
  <input type="text" name="q" value="<?= esc($q) ?>" placeholder="Cari nama atau kategori..." style="flex:1;min-height:44px;padding:0 12px;border:1px solid var(--border);border-radius:var(--radius-sm);">
  <button type="submit" class="btn btn-primary">Cari</button>
</form>

<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Layanan</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Estimasi</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($daftar as $item): ?>
          <tr>
            <td>
              <strong><?= esc($item['nama_layanan']) ?></strong>
              <div class="mono" style="font-size:.78rem;color:var(--muted);">/layanan/<?= esc($item['slug']) ?></div>
            </td>
            <td><span class="tag"><?= esc($item['kategori']) ?></span></td>
            <td>Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?></td>
            <td><?= esc($item['estimasi_jam']) ?> jam</td>
            <td><span class="tag <?= $item['is_aktif'] ? 'tag-selesai' : 'tag-dibatalkan' ?>"><?= $item['is_aktif'] ? 'Aktif' : 'Nonaktif' ?></span></td>
            <td style="display:flex;gap:6px;">
              <a href="<?= site_url('admin/layanan/' . $item['id'] . '/edit') ?>" class="btn btn-outline btn-sm">Ubah</a>
              <form action="<?= site_url('admin/layanan/' . $item['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus layanan ini?');">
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
