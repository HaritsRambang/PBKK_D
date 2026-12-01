<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="container" style="max-width:460px;">
    <div class="card">
      <h1 style="margin:0 0 6px;font-size:1.55rem;color:var(--primary);">Masuk ke ServisIN</h1>
      <p style="margin:0 0 20px;color:var(--muted);font-size:.92rem;">Gunakan akun pelanggan atau admin bengkel untuk melanjutkan.</p>

      <form action="<?= site_url('login') ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" placeholder="Masukkan username" required>
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%;">Masuk</button>
      </form>

      <p style="margin:16px 0 0;font-size:.9rem;color:var(--muted);">
        Belum punya akun? <a href="<?= site_url('register') ?>" style="font-weight:700;">Daftar Pelanggan</a>
      </p>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);font-size:.84rem;color:var(--muted);">
        <strong style="color:var(--primary);display:block;margin-bottom:6px;">Akun Pengujian (Seeder)</strong>
        <div class="mono">Admin: admin / admin123</div>
        <div class="mono">Pelanggan: raka / raka123</div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
