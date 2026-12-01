<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>403 Akses Ditolak | ServisIN</title>
  <link rel="stylesheet" href="<?= base_url('assets/servisin.css') ?>">
</head>
<body>
  <main class="container" style="padding:72px 20px;max-width:560px;">
    <div class="card">
      <span class="tag tag-dibatalkan">HTTP 403</span>
      <h1 style="margin:12px 0 8px;color:var(--primary);">Akses Halaman Ditolak</h1>
      <p style="color:var(--muted);margin:0 0 20px;">
        Peran Anda saat ini (<strong><?= esc($role ?? 'tamu') ?></strong>) tidak memiliki izin untuk membuka halaman yang diminta.
      </p>
      <a href="<?= site_url('/') ?>" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
  </main>
</body>
</html>
