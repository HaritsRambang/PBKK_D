<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Panel ServisIN') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/logo-servisin.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/servisin.css') ?>">
</head>
<body>
<?php
$role = (string) session()->get('role');
$uri  = uri_string();
$menuAdmin = [
    ['group' => 'Operasional', 'items' => [
        ['url' => 'admin/dashboard', 'label' => 'Dashboard', 'kode' => 'DB'],
        ['url' => 'admin/booking',   'label' => 'Antrean Booking', 'kode' => 'BK'],
    ]],
    ['group' => 'Master Data', 'items' => [
        ['url' => 'admin/layanan',   'label' => 'Layanan Servis', 'kode' => 'LY'],
        ['url' => 'admin/pengguna',  'label' => 'Pengguna', 'kode' => 'PG'],
    ]],
];
$menuPelanggan = [
    ['group' => 'Servis Saya', 'items' => [
        ['url' => 'pelanggan/dashboard',    'label' => 'Riwayat Booking', 'kode' => 'RB'],
        ['url' => 'pelanggan/booking/baru', 'label' => 'Buat Booking', 'kode' => 'BB'],
        ['url' => 'layanan',                'label' => 'Katalog Layanan', 'kode' => 'KL'],
    ]],
];
$groups = $role === 'admin' ? $menuAdmin : $menuPelanggan;
?>
<div class="app-shell" id="appShell">
  <aside class="sidebar" id="sidebar" aria-label="Menu navigasi panel">
    <div class="sidebar-top">
      <a href="<?= site_url('/') ?>" class="brand">
        <img src="<?= base_url('assets/logo-servisin.svg') ?>" alt="Logo ServisIN" width="32" height="32" style="border-radius:7px;display:block;">
        <span class="brand-text">ServisIN</span>
      </a>
      <button type="button" class="btn btn-sm desktop-collapse" id="collapseBtn" aria-expanded="true" aria-label="Ciutkan sidebar" style="background:rgba(255,255,255,.12);color:#fff;">[=]</button>
    </div>

    <nav>
      <?php foreach ($groups as $grp): ?>
        <div class="sidebar-group"><?= esc($grp['group']) ?></div>
        <?php foreach ($grp['items'] as $item): ?>
          <?php $isActive = str_starts_with($uri, $item['url']); ?>
          <a href="<?= site_url($item['url']) ?>" class="side-link <?= $isActive ? 'active' : '' ?>" title="<?= esc($item['label']) ?>">
            <span class="mono" aria-hidden="true" style="font-size:.78rem;opacity:.85;"><?= esc($item['kode']) ?></span>
            <span class="side-label"><?= esc($item['label']) ?></span>
          </a>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </nav>
  </aside>

  <div>
    <header class="topbar">
      <div style="display:flex;align-items:center;gap:10px;">
        <button type="button" class="btn btn-outline btn-sm mobile-toggle" id="mobileMenuBtn" aria-expanded="false" aria-controls="sidebar">Menu</button>
        <strong style="color:var(--primary);"><?= esc(ucfirst($role)) ?>: <?= esc((string) session()->get('nama')) ?></strong>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        <a href="<?= site_url('/') ?>" class="btn btn-outline btn-sm">Lihat Situs</a>
        <form action="<?= site_url('logout') ?>" method="post" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
        </form>
      </div>
    </header>

    <main class="app-main">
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

<script>
(function () {
  var shell = document.getElementById('appShell');
  var sidebar = document.getElementById('sidebar');
  var collapseBtn = document.getElementById('collapseBtn');
  var mobileBtn = document.getElementById('mobileMenuBtn');

  if (collapseBtn) {
    collapseBtn.addEventListener('click', function () {
      var collapsed = shell.classList.toggle('collapsed');
      collapseBtn.setAttribute('aria-expanded', String(!collapsed));
    });
  }
  if (mobileBtn) {
    mobileBtn.addEventListener('click', function () {
      var open = sidebar.classList.toggle('open');
      mobileBtn.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && sidebar.classList.contains('open')) {
        sidebar.classList.remove('open');
        mobileBtn.setAttribute('aria-expanded', 'false');
        mobileBtn.focus();
      }
    });
  }
})();
</script>
</body>
</html>
