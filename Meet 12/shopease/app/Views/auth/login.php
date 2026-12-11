<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="container" style="max-width:460px;">
    <div class="card">
      <h1 class="display" style="margin:0 0 6px;color:var(--jenis);font-size:1.65rem;">Masuk ke ShopEase</h1>
      <p style="margin:0 0 20px;color:var(--muted);font-size:.9rem;">Masuk untuk menyelesaikan pesanan atau mengelola toko.</p>

      <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="identity">Email atau username lama</label>
          <input type="text" id="identity" name="identity" value="<?= esc(session()->getFlashdata('identity') ?? '') ?>" maxlength="150" autocomplete="username" autofocus required>
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-crema" style="width:100%;">Masuk</button>
      </form>

      <p style="margin:16px 0 0;font-size:.9rem;color:var(--muted);">Belum punya akun? <a href="<?= site_url('register') ?>" style="font-weight:700;">Daftar Pembeli</a></p>

    </div>
  </div>
</section>

<?= $this->endSection() ?>
