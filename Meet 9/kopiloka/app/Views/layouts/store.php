<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'KopiLoka') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/logo-kopiloka.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/kopiloka.css') ?>">
</head>
<body>
<?php
$rawCart   = (array) (session()->get('cart') ?? []);
$cartCount = 0;
foreach ($rawCart as $entry) {
    $cartCount += is_array($entry) ? (int) ($entry['qty'] ?? 1) : (int) $entry;
}
$uri  = uri_string();
$nama = (string) (session()->get('nama') ?: 'Tamu KopiLoka');
$init = strtoupper(substr($nama, 0, 2));
$role = (string) (session()->get('role') ?: '');
?>
<div class="app-frame-wrap">
  <div class="app-frame">
    <aside class="frame-side" aria-label="Menu KopiLoka">
      <div>
        <div style="text-align:center;margin-bottom:24px;">
          <img src="<?= base_url('assets/logo-kopiloka.svg') ?>" alt="Logo KopiLoka" width="62" height="62" style="display:block;margin:0 auto 10px;border-radius:50%;">
          <strong style="display:block;font-size:.98rem;"><?= esc($nama) ?></strong>
          <span style="font-size:.76rem;color:#CBBFD6;">KopiLoka Roastery</span>
        </div>

        <nav class="frame-nav">
          <a href="<?= site_url('/') ?>" class="<?= $uri === '' ? 'active' : '' ?>">Beranda</a>
          <a href="<?= site_url('katalog') ?>" class="<?= str_starts_with($uri, 'katalog') || str_starts_with($uri, 'produk') ? 'active' : '' ?>">Katalog Kopi</a>
          <a href="<?= site_url('keranjang') ?>" class="<?= str_starts_with($uri, 'keranjang') ? 'active' : '' ?>">Keranjang (<?= (int) $cartCount ?>)</a>
          <?php if ($role === 'pembeli'): ?>
            <a href="<?= site_url('favorit') ?>" class="<?= str_starts_with($uri, 'favorit') ? 'active' : '' ?>">Kopi Favorit</a>
            <a href="<?= site_url('pesanan') ?>" class="<?= str_starts_with($uri, 'pesanan') ? 'active' : '' ?>">Pesanan Saya</a>
          <?php elseif ($role === 'admin'): ?>
            <a href="<?= site_url('admin/dashboard') ?>">Panel Admin</a>
          <?php else: ?>
            <a href="<?= site_url('login') ?>" class="<?= $uri === 'login' ? 'active' : '' ?>">Masuk</a>
            <a href="<?= site_url('register') ?>" class="<?= $uri === 'register' ? 'active' : '' ?>">Daftar Pembeli</a>
          <?php endif; ?>
        </nav>
      </div>

      <div>
        <?php if (session()->get('user_id')): ?>
          <form action="<?= site_url('logout') ?>" method="post" style="margin:0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm" style="width:100%;background:rgba(255,255,255,.1);color:#FFFFFF;">Keluar</button>
          </form>
        <?php else: ?>
          <a href="<?= site_url('login') ?>" class="btn btn-crema btn-sm" style="width:100%;">Masuk Akun</a>
        <?php endif; ?>
      </div>
    </aside>

    <main class="frame-body">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-ok" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-err" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
      <?php endif; ?>
      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>
</body>
</html>
