<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro">
    <p class="eyebrow">KALENDER KOTA</p>
    <h1>Acara untuk<br><em>hari-hari berikutnya.</em></h1>
    <p class="muted">Cari pertemuan kecil yang mungkin jadi cerita besar.</p>
    <form class="search-bar search-bar-light" action="<?= site_url('events') ?>" method="get">
        <label class="sr-only" for="event-search">Cari acara atau lokasi</label>
        <input id="event-search" name="q" value="<?= esc($search) ?>" placeholder="Nama acara, kategori, atau tempat">
        <button type="submit">Temukan <span aria-hidden="true">&rarr;</span></button>
    </form>
</section>
<section class="section-shell section-list">
    <?php if ($events === []): ?>
        <div class="empty-state"><p>Tidak ada acara yang cocok.</p><a class="text-link" href="<?= site_url('events') ?>">Hapus pencarian &rarr;</a></div>
    <?php else: ?>
        <div class="event-grid"><?php foreach ($events as $event): ?><?= view('events/_card', ['event' => $event]) ?><?php endforeach ?></div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
