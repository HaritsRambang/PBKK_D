<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<?php $fields = session()->getFlashdata('register_fields') ?? []; ?>
<section class="section">
  <div class="container" style="max-width:480px;">
    <div class="card">
      <h1 class="display" style="margin:0 0 6px;color:var(--jenis);font-size:1.65rem;">Daftar Akun Pembeli</h1>
      <p style="margin:0 0 20px;color:var(--muted);font-size:.9rem;">Buat akun untuk checkout dan memantau pengiriman pesanan.</p>

      <form action="<?= site_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" value="<?= esc($fields['nama'] ?? '') ?>" autocomplete="name" required>
        </div>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= esc($fields['username'] ?? '') ?>" maxlength="50" required>
        </div>
        <div class="field">
          <label for="email">Email untuk masuk</label>
          <input type="email" id="email" name="email" value="<?= esc($fields['email'] ?? '') ?>" maxlength="150" autocomplete="email" required>
        </div>
        <div class="field">
          <label for="no_hp">Nomor telepon (opsional)</label>
          <input type="tel" id="no_hp" name="no_hp" value="<?= esc($fields['no_hp'] ?? '') ?>" maxlength="20" autocomplete="tel">
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" minlength="8" maxlength="72" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
        </div>
        <div class="field">
          <label for="password_confirm">Konfirmasi kata sandi</label>
          <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>
        </div>
        <button type="submit" class="btn btn-crema" style="width:100%;">Daftar Sekarang</button>
      </form>
      <p>Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
