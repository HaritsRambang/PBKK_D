<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="section">
  <div class="container" style="max-width:480px;">
    <div class="card">
      <h1 class="display" style="margin:0 0 6px;color:var(--roast);font-size:1.65rem;">Daftar Akun Pembeli</h1>
      <p style="margin:0 0 20px;color:var(--muted);font-size:.9rem;">Buat akun untuk checkout dan memantau pengiriman pesanan.</p>

      <form action="<?= site_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" required>
          <?php if (isset($errors['nama'])): ?><div class="field-err"><?= esc($errors['nama']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" required>
          <?php if (isset($errors['username'])): ?><div class="field-err"><?= esc($errors['username']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="no_hp">No. HP / WhatsApp</label>
          <input type="text" id="no_hp" name="no_hp" value="<?= esc(old('no_hp')) ?>" required>
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
          <?php if (isset($errors['password'])): ?><div class="field-err"><?= esc($errors['password']) ?></div><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-crema" style="width:100%;">Daftar Sekarang</button>
      </form>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
