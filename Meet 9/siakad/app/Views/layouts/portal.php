<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'SIAKAD') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/logo-siakad.svg') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/siakad.css') ?>">
</head>
<body>
<?php
$role = (string) session()->get('role');
$uri  = uri_string();
$tabs = match ($role) {
    'admin' => [
        ['url' => 'admin/dashboard',  'label' => 'Ringkasan',     'kode' => 'OV'],
        ['url' => 'admin/mahasiswa',  'label' => 'Mahasiswa',     'kode' => 'MH'],
        ['url' => 'admin/dosen',      'label' => 'Dosen',         'kode' => 'DS'],
        ['url' => 'admin/matakuliah', 'label' => 'Mata Kuliah',   'kode' => 'MK'],
        ['url' => 'admin/prodi',      'label' => 'Program Studi', 'kode' => 'PR'],
    ],
    'dosen' => [
        ['url' => 'dosen/dashboard', 'label' => 'Kelas Diampu',       'kode' => 'KL'],
        ['url' => 'dosen/perwalian', 'label' => 'Mahasiswa Perwalian', 'kode' => 'PW'],
    ],
    default => [
        ['url' => 'mahasiswa/dashboard', 'label' => 'Ringkasan Studi', 'kode' => 'ST'],
        ['url' => 'mahasiswa/krs',       'label' => 'Pengisian KRS',   'kode' => 'KR'],
        ['url' => 'mahasiswa/khs',       'label' => 'Hasil Studi KHS', 'kode' => 'KH'],
    ],
};
?>
<div class="siakad-shell">
  <aside class="siakad-side no-print" id="siakadSide" aria-label="Menu SIAKAD">
    <div>
      <a href="<?= site_url($role . '/dashboard') ?>" class="siakad-logo">
        <img src="<?= base_url('assets/logo-siakad.svg') ?>" alt="Logo SIAKAD" width="36" height="36" style="border-radius:8px;display:block;">
        <div>
          <strong style="display:block;font-size:1rem;line-height:1.1;">SIAKAD</strong>
          <span style="font-size:.74rem;color:#9FB3D6;">Portal Akademik</span>
        </div>
      </a>

      <nav class="siakad-nav">
        <?php foreach ($tabs as $t): ?>
          <a href="<?= site_url($t['url']) ?>" class="<?= str_starts_with($uri, $t['url']) ? 'active' : '' ?>">
            <span class="mono" style="font-size:.74rem;opacity:.8;" aria-hidden="true"><?= esc($t['kode']) ?></span>
            <span><?= esc($t['label']) ?></span>
          </a>
        <?php endforeach; ?>
      </nav>
    </div>

    <div class="side-quote">
      Periode Aktif:<br>
      <strong style="color:#FFFFFF;"><?= esc(config('Akademik')->periodeAktif) ?></strong>
    </div>
  </aside>

  <div>
    <header class="siakad-top no-print">
      <div style="display:flex;align-items:center;gap:12px;">
        <button type="button" class="btn btn-outline btn-sm mobile-nav-btn" id="siakadMobileBtn" aria-expanded="false">Menu</button>
        <div>
          <strong style="color:var(--navy);"><?= esc((string) session()->get('nama')) ?></strong>
          <span class="pill" style="margin-left:6px;"><?= esc(ucfirst($role)) ?></span>
        </div>
      </div>
      <div style="display:flex;align-items:center;gap:10px;">
        <span class="pill"><?= esc(config('Akademik')->periodeAktif) ?></span>
        <form action="<?= site_url('logout') ?>" method="post" style="margin:0;">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger btn-sm">Keluar</button>
        </form>
      </div>
    </header>

    <main class="siakad-main">
      <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-ok" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-err" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
      <?php endif; ?>
      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>

<script>
(function () {
  var btn = document.getElementById('siakadMobileBtn');
  var side = document.getElementById('siakadSide');
  if (!btn || !side) return;
  btn.addEventListener('click', function () {
    var open = side.classList.toggle('open');
    btn.setAttribute('aria-expanded', String(open));
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && side.classList.contains('open')) {
      side.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
      btn.focus();
    }
  });
})();
</script>
</body>
</html>
