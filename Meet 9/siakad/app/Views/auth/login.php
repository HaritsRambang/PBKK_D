<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Masuk SIAKAD') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Newsreader:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/logo-siakad.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/siakad.css') ?>">
</head>
<body>
  <main class="wrap" style="padding:56px 20px;max-width:920px;">
    <div style="display:grid;grid-template-columns:1.05fr 1fr;gap:28px;align-items:stretch;" class="split-2">
      <div style="background:var(--navy);color:#FFFFFF;border-radius:var(--radius);padding:34px;display:flex;flex-direction:column;justify-content:space-between;">
        <div>
          <div style="display:flex;align-items:center;gap:12px;margin-bottom:14px;">
            <img src="<?= base_url('assets/logo-siakad.svg') ?>" alt="Logo SIAKAD" width="44" height="44" style="border-radius:10px;display:block;">
            <span class="mono" style="font-size:.82rem;color:#C2D6EE;">PORTAL AKADEMIK TERPADU</span>
          </div>
          <h1 class="serif" style="font-size:2.1rem;margin:10px 0 12px;line-height:1.15;">Sistem Informasi Akademik (SIAKAD)</h1>
          <p style="color:#D8E7E3;margin:0;font-size:.95rem;">
            Pengelolaan rencana studi (KRS), penilaian kelas, perwalian dosen, dan transkrip hasil studi (KHS) dalam satu portal.
          </p>
        </div>
        <div style="margin-top:28px;padding-top:18px;border-top:1px solid rgba(255,255,255,.16);font-size:.84rem;color:#D8E7E3;">
          <strong style="display:block;color:#FFFFFF;margin-bottom:6px;">Akun Pengujian (Seeder)</strong>
          <div class="mono">Admin: admin / admin123</div>
          <div class="mono">Dosen: dosen1 / dosen123</div>
          <div class="mono">Mahasiswa: 5025231011 / 5025231011</div>
        </div>
      </div>

      <div class="card" style="margin-bottom:0;padding:32px;">
        <h2 class="serif" style="margin:0 0 6px;color:var(--forest);font-size:1.55rem;">Masuk ke Akun</h2>
        <p style="margin:0 0 20px;color:var(--muted);font-size:.9rem;">Gunakan username admin, username dosen, atau NIM mahasiswa.</p>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-ok" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-err" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= site_url('login') ?>" method="post">
          <?= csrf_field() ?>
          <div class="field">
            <label for="username">Username / NIM</label>
            <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" placeholder="Contoh: 5025231011" required>
          </div>
          <div class="field">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" required>
          </div>
          <button type="submit" class="btn btn-forest" style="width:100%;">Masuk Portal</button>
        </form>
      </div>
    </div>
  </main>
</body>
</html>
