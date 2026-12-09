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
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" required>
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-crema" style="width:100%;">Masuk</button>
      </form>

      <p style="margin:16px 0 0;font-size:.9rem;color:var(--muted);">Belum punya akun? <a href="<?= site_url('register') ?>" style="font-weight:700;">Daftar Pembeli</a></p>

      <div style="margin-top:18px;padding-top:14px;border-top:1px solid var(--border);font-size:.84rem;color:var(--muted);">
        <strong style="color:var(--jenis);display:block;margin-bottom:4px;">Akun Pengujian (Seeder)</strong>
        <div class="mono">Operator: operator / operator123</div>
        <div class="mono">Admin: admin / admin123</div>
        <div class="mono">Pembeli: pembeli / pembeli123</div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
