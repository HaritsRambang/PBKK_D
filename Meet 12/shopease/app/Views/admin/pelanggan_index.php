<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<h1 style="margin:0 0 16px;font-size:1.6rem;color:var(--ink);">Pelanggan Terdaftar</h1>

<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="tbl">
      <thead><tr><th>Nama</th><th>Username</th><th>No. HP</th><th>Terdaftar</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?= esc($u['nama']) ?></strong></td>
            <td class="mono"><?= esc($u['username']) ?></td>
            <td><?= esc($u['no_hp'] ?: '-') ?></td>
            <td><?= esc($u['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
