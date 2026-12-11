<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 style="margin:0 0 16px;font-size:1.6rem;color:var(--ink);">Ulasan Pembeli</h1>

<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th>Pembeli</th><th>Produk</th><th>Rating</th><th>Komentar</th><th>Tanggal</th></tr></thead>
      <tbody>
        <?php foreach ($reviews as $r): ?>
          <tr>
            <td><strong><?= esc($r['nama_user']) ?></strong></td>
            <td><?= esc($r['nama_produk']) ?></td>
            <td class="mono" style="font-weight:700;color:var(--coral);"><?= (int) $r['rating'] ?>/5</td>
            <td><?= esc($r['komentar']) ?></td>
            <td><?= esc($r['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
