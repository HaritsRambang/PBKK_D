<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="auth-wrap">
    <div class="auth-aside"><p class="eyebrow eyebrow-light">MASUK KE DALAM CERITA</p><h1>Tempatmu<br>masih ada.</h1><p>Tiket, pesanan, dan rencana akhir pekanmu tersimpan rapi di satu tempat.</p></div>
    <div class="auth-card">
        <p class="eyebrow">SELAMAT DATANG KEMBALI</p><h2>Masuk akun.</h2>
        <form action="<?= site_url('login') ?>" method="post" class="form-stack">
            <?= csrf_field() ?>
            <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="email" required></label>
            <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="button button-wide" type="submit">Masuk <span aria-hidden="true">&rarr;</span></button>
        </form>
        <p class="auth-switch">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar di sini</a></p>
    </div>
</section>
<?= $this->endSection() ?>
