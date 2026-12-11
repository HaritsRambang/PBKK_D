<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<section class="card" style="max-width:560px;margin:auto">
  <h1>Keamanan akun</h1>
  <p><?= esc($user['nama']) ?> · <?= esc($user['username']) ?> · <?= esc($user['role']) ?></p>
  <?php if ($user['email']): ?><p><?= esc($user['email']) ?></p><?php endif ?>
  <h2>Ubah kata sandi</h2>
  <form method="post" action="<?= site_url('akun/password') ?>">
    <?= csrf_field() ?>
    <div class="field"><label for="lama">Kata sandi saat ini</label><input id="lama" type="password" name="password_lama" autocomplete="current-password" required></div>
    <div class="field"><label for="baru">Kata sandi baru (minimal 8 karakter)</label><input id="baru" type="password" name="password_baru" autocomplete="new-password" minlength="8" maxlength="72" required></div>
    <div class="field"><label for="konfirmasi">Konfirmasi kata sandi baru</label><input id="konfirmasi" type="password" name="konfirmasi" autocomplete="new-password" required></div>
    <button class="btn btn-crema">Simpan kata sandi</button>
  </form>
</section>
<?= $this->endSection() ?>
