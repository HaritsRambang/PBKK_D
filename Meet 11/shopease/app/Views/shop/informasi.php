<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>
<section class="card"><p class="mono">SHOPEASE / WORKSPACE STORE</p><h1 class="display"><?= esc($heading) ?></h1><p><?= esc($text) ?></p><a class="btn btn-crema" href="<?= site_url('katalog') ?>">Jelajahi katalog</a></section>
<?= $this->endSection() ?>
