<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>403 Akses Ditolak | SIAKAD</title>
  <link rel="stylesheet" href="<?= base_url('assets/siakad.css') ?>">
</head>
<body>
  <main class="wrap" style="padding:72px 20px;max-width:540px;">
    <div class="card">
      <span class="pill pill-err">HTTP 403</span>
      <h1 class="serif" style="margin:12px 0 8px;color:var(--forest);">Akses Tidak Diizinkan</h1>
      <p style="color:var(--muted);margin:0 0 20px;">Peran aktif Anda (<strong><?= esc($role ?? 'tamu') ?></strong>) tidak memiliki hak akses ke halaman akademik ini.</p>
      <a href="<?= site_url('login') ?>" class="btn btn-forest">Kembali ke Portal</a>
    </div>
  </main>
</body>
</html>
