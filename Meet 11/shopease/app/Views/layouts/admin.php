<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Admin ShopEase') ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/logo-shopease.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/shopease.css') ?>">
</head>
<body>
<?php
$uri  = uri_string();
$nama = (string) session()->get('nama');
$init = strtoupper(substr($nama ?: 'AD', 0, 2));
?>
<div class="app-frame-wrap">
  <div class="app-frame">
    <aside class="frame-side" aria-label="Navigasi admin ShopEase">
      <div>
        <div style="text-align:center;margin-bottom:24px;">
          <img src="<?= base_url('assets/logo-shopease.svg') ?>" alt="Logo ShopEase" width="62" height="62" style="display:block;margin:0 auto 10px;border-radius:50%;">
          <strong style="display:block;font-size:.98rem;"><?= esc($nama) ?></strong>
          <span style="font-size:.76rem;color:#CBBFD6;"><?= session()->get('role') === 'operator' ? 'Operator pengemasan' : 'Admin ShopEase' ?></span>
        </div>
        <nav class="frame-nav">
          <a href="<?= site_url('akun') ?>">Keamanan akun</a>
          <a href="<?= site_url('admin/pesanan') ?>">Antrean pengemasan</a>
          <?php if (session()->get('role') === 'admin'): ?>
          <a href="<?= site_url('admin/pembayaran') ?>">Verifikasi pembayaran</a>
          <a href="<?= site_url('admin/laporan') ?>">Laporan penjualan</a>
          <a href="<?= site_url('admin/dashboard') ?>" class="<?= str_starts_with($uri, 'admin/dashboard') ? 'active' : '' ?>">Dashboard</a>
          <a href="<?= site_url('admin/produk') ?>" class="<?= str_starts_with($uri, 'admin/produk') ? 'active' : '' ?>">Produk</a>
          <a href="<?= site_url('admin/pesanan') ?>" class="<?= str_starts_with($uri, 'admin/pesanan') ? 'active' : '' ?>">Pesanan</a>
          <a href="<?= site_url('admin/pelanggan') ?>" class="<?= str_starts_with($uri, 'admin/pelanggan') ? 'active' : '' ?>">Pelanggan</a>
          <a href="<?= site_url('admin/ulasan') ?>" class="<?= str_starts_with($uri, 'admin/ulasan') ? 'active' : '' ?>">Ulasan</a>
          <a href="<?= site_url('admin/kategori') ?>" class="<?= str_starts_with($uri, 'admin/kategori') ? 'active' : '' ?>">Kategori</a>
          <?php endif ?>
          <a href="<?= site_url('/') ?>">Lihat Toko Publik</a>
        </nav>
      </div>

      <form action="<?= site_url('logout') ?>" method="post" style="margin:20px 0 0;">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-sm" style="width:100%;background:rgba(255,255,255,.1);color:#FFFFFF;">Keluar</button>
      </form>
    </aside>

    <main class="frame-body">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-ok" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-err" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
      <?php endif; ?>
      <?php foreach ((array) session()->getFlashdata('errors') as $error): ?><div class="alert alert-err"><?= esc($error) ?></div><?php endforeach ?>
      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>
</body>
</html>
