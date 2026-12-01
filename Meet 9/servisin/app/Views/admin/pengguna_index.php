<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--primary);">Daftar Pengguna</h1>
    <p>Akun admin bengkel dan pelanggan terdaftar pada sistem.</p>
  </div>
</div>

<div class="card" style="padding:0;">
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Username</th>
          <th>No. HP</th>
          <th>Peran</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><strong><?= esc($u['nama']) ?></strong></td>
            <td class="mono"><?= esc($u['username']) ?></td>
            <td><?= esc($u['no_hp'] ?: '-') ?></td>
            <td><span class="tag <?= $u['role'] === 'admin' ? 'tag-dikerjakan' : 'tag-selesai' ?>"><?= esc(ucfirst($u['role'])) ?></span></td>
            <td>
              <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                <form action="<?= site_url('admin/pengguna/' . $u['id'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus akun pengguna ini?');">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              <?php else: ?>
                <span style="font-size:.82rem;color:var(--muted);">Sesi aktif</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?= $this->endSection() ?>
