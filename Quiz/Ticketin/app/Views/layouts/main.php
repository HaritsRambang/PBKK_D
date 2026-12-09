<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#172720">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/tiketin.css') ?>">
</head>
<body>
<header class="site-header">
    <a class="brand" href="<?= site_url('/') ?>">
        <span class="brand-mark">t</span>
        <span>TIKETIN<small>ruang untuk cerita</small></span>
    </a>
    <nav class="site-nav" aria-label="Navigasi utama">
        <a href="<?= site_url('events') ?>">Jelajahi</a>
        <?php if (session()->get('role') === 'customer'): ?>
            <a href="<?= site_url('customer/bookings') ?>">Pesanan</a>
            <a href="<?= site_url('customer/tickets') ?>">Tiket saya</a>
        <?php elseif (session()->get('role') === 'admin'): ?>
            <a href="<?= site_url('admin') ?>">Ringkasan</a>
            <a href="<?= site_url('admin/events') ?>">Kelola acara</a>
            <a href="<?= site_url('admin/bookings') ?>">Verifikasi</a>
            <a href="<?= site_url('officer/check-in') ?>">Check-in</a>
        <?php elseif (session()->get('role') === 'organizer'): ?>
            <a href="<?= site_url('organizer/events') ?>">Acara saya</a>
        <?php elseif (session()->get('role') === 'officer'): ?>
            <a href="<?= site_url('officer/check-in') ?>">Check-in</a>
        <?php endif ?>
        <?php if (session()->get('user_id')): ?>
            <span class="nav-greeting">Hai, <?= esc(session()->get('name')) ?></span>
            <form action="<?= site_url('logout') ?>" method="post" class="inline-form">
                <?= csrf_field() ?>
                <button class="nav-button" type="submit">Keluar</button>
            </form>
        <?php else: ?>
            <a href="<?= site_url('login') ?>">Masuk</a>
            <a class="button button-small" href="<?= site_url('register') ?>">Buat akun</a>
        <?php endif ?>
    </nav>
</header>

<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div class="flash flash-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="flash flash-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="flash flash-error">
            <strong>Periksa lagi isianmu:</strong>
            <ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="site-footer">
    <a class="brand brand-footer" href="<?= site_url('/') ?>"><span class="brand-mark">t</span><span>TIKETIN<small>acara baik dimulai di sini</small></span></a>
    <span>Temukan ruang. Bawa pulang cerita.</span>
</footer>
</body>
</html>
