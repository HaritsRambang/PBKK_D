<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="section">
  <div class="container" style="max-width:480px;">
    <div class="card">
      <h1 style="margin:0 0 6px;font-size:1.55rem;color:var(--primary);">Daftar Akun Pelanggan</h1>
      <p style="margin:0 0 20px;color:var(--muted);font-size:.92rem;">Buat akun untuk memesan jadwal servis dan memantau status kendaraan.</p>

      <form action="<?= site_url('register') ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="nama">Nama Lengkap</label>
          <input type="text" id="nama" name="nama" value="<?= esc(old('nama')) ?>" placeholder="Nama lengkap Anda" required>
          <?php if (isset($errors['nama'])): ?><div class="field-err"><?= esc($errors['nama']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" placeholder="Huruf atau angka tanpa spasi" required>
          <?php if (isset($errors['username'])): ?><div class="field-err"><?= esc($errors['username']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="no_hp">Nomor HP / WhatsApp</label>
          <input type="text" id="no_hp" name="no_hp" value="<?= esc(old('no_hp')) ?>" placeholder="08xxxxxxxxxx" required>
          <?php if (isset($errors['no_hp'])): ?><div class="field-err"><?= esc($errors['no_hp']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="password">Kata Sandi</label>
          <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
          <?php if (isset($errors['password'])): ?><div class="field-err"><?= esc($errors['password']) ?></div><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-accent" style="width:100%;">Buat Akun</button>
      </form>

      <p style="margin:16px 0 0;font-size:.9rem;color:var(--muted);">
        Sudah memiliki akun? <a href="<?= site_url('login') ?>" style="font-weight:700;">Masuk di sini</a>
      </p>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
