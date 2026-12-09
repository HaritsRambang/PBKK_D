<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="auth-wrap">
    <div class="auth-aside"><p class="eyebrow eyebrow-light">TIKETIN / MEMBER</p><h1>Mulai dari<br>satu acara.</h1><p>Buat akun gratis untuk menyimpan booking dan menunjukkan tiket digitalmu di pintu masuk.</p></div>
    <div class="auth-card">
        <p class="eyebrow">DAFTAR CUSTOMER</p><h2>Buat akun.</h2>
        <form action="<?= site_url('register') ?>" method="post" class="form-stack">
            <?= csrf_field() ?>
            <label>Nama<input type="text" name="name" value="<?= esc(old('name')) ?>" autocomplete="name" required></label>
            <label>Email<input type="email" name="email" value="<?= esc(old('email')) ?>" autocomplete="email" required></label>
            <label>Kata sandi<input type="password" name="password" minlength="8" autocomplete="new-password" required></label>
            <label>Ulangi kata sandi<input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></label>
            <button class="button button-wide" type="submit">Buat akun <span aria-hidden="true">&rarr;</span></button>
        </form>
        <p class="auth-switch">Sudah terdaftar? <a href="<?= site_url('login') ?>">Masuk</a></p>
    </div>
</section>
<?= $this->endSection() ?>
