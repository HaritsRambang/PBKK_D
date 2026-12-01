<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'ServisIN') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/logo-servisin.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/servisin.css') ?>">
</head>
<body>
  <div class="utility-bar">
    <div class="container inner">
      <a href="<?= site_url('/') ?>" class="brand">
        <img src="<?= base_url('assets/logo-servisin.svg') ?>" alt="Logo ServisIN" width="34" height="34" style="border-radius:8px;display:block;">
        <span>ServisIN Auto Care</span>
      </a>
      <div style="display:flex;gap:20px;flex-wrap:wrap;">
        <span>Telepon: <strong style="color:var(--navy);">(031) 592-4810</strong></span>
        <span>Jam Buka: <strong style="color:var(--navy);">Senin - Sabtu, 08:00 - 17:00 WIB</strong></span>
      </div>
    </div>
  </div>

  <header class="site-header">
    <div class="container inner">
      <nav class="site-nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>" class="<?= uri_string() === '' ? 'active' : '' ?>">Beranda</a>
        <a href="<?= site_url('layanan') ?>" class="<?= str_starts_with(uri_string(), 'layanan') ? 'active' : '' ?>">Layanan Servis</a>
      </nav>
      <div class="site-nav">
        <?php if (session()->get('user_id')): ?>
          <a href="<?= site_url(session()->get('role') === 'admin' ? 'admin/dashboard' : 'pelanggan/dashboard') ?>" class="nav-cta">
            Panel <?= esc(ucfirst((string) session()->get('role'))) ?>
          </a>
        <?php else: ?>
          <a href="<?= site_url('login') ?>">Masuk</a>
          <a href="<?= site_url('register') ?>" class="nav-cta">Daftar &amp; Booking</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main>
    <div class="container">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-ok" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-err" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
      <?php endif; ?>
    </div>
    <?= $this->renderSection('content') ?>
  </main>

  <footer class="site-footer">
    <div class="container" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px;">
      <span>ServisIN Auto Care. Sistem booking dan pencatatan servis kendaraan berbasis CodeIgniter 4.</span>
      <a href="<?= site_url('layanan') ?>">Lihat Katalog Layanan</a>
    </div>
  </footer>
</body>
</html>
