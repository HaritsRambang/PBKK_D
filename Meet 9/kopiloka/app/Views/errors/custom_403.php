<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>403 Akses Ditolak | KopiLoka</title>
  <link rel="stylesheet" href="<?= base_url('assets/kopiloka.css') ?>">
</head>
<body>
  <main class="container" style="padding:72px 20px;max-width:540px;">
    <div class="card">
      <span class="tag tag-dibatalkan">HTTP 403</span>
      <h1 class="display" style="margin:12px 0 8px;color:var(--roast);">Akses Tidak Diizinkan</h1>
      <p style="color:var(--muted);margin:0 0 20px;">Peran aktif Anda (<strong><?= esc($role ?? 'tamu') ?></strong>) tidak memiliki izin untuk membuka halaman ini.</p>
      <a href="<?= site_url('/') ?>" class="btn btn-roast">Kembali ke Toko</a>
    </div>
  </main>
</body>
</html>
