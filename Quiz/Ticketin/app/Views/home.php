<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow eyebrow-light"><span class="live-dot"></span> KUMPULAN MOMEN, BUKAN SEKADAR ACARA</p>
        <h1>Keluar sebentar.<br><em>Pulang bawa cerita.</em></h1>
        <p class="hero-text">Temukan gig kecil, kelas kreatif, dan pertemuan komunitas yang rasanya dekat. Pilih tanggalnya, kami siapkan tiketnya.</p>
        <form class="search-bar" action="<?= site_url('events') ?>" method="get">
            <label class="sr-only" for="event-search">Cari acara atau lokasi</label>
            <input id="event-search" name="q" placeholder="Cari acara, tempat, atau suasana">
            <button type="submit">Cari acara <span aria-hidden="true">&rarr;</span></button>
        </form>
        <div class="hero-footnote"><span>01 / 03</span><span>Acara lokal pilihan minggu ini</span></div>
    </div>
    <div class="hero-art" aria-hidden="true">
        <div class="hero-sun"></div>
        <div class="hero-ticket">
            <div class="ticket-stamp">OPEN<br>DOORS</div>
            <div class="ticket-lines"></div>
            <span>GOOD<br>THINGS<br>HAPPEN<br>OFFLINE.</span>
            <small>JKT / 2026</small>
        </div>
        <div class="hero-note">Kamis sampai<br>akhir pekan.</div>
        <span class="hero-star">*</span>
    </div>
</section>

<section class="section-shell">
    <div class="section-heading">
        <div><p class="eyebrow">DI SEKITARMU</p><h2>Rencana yang layak<br>ditunggu.</h2></div>
        <a class="text-link" href="<?= site_url('events') ?>">Lihat semua acara <span aria-hidden="true">&rarr;</span></a>
    </div>
    <?php if ($events === []): ?>
        <div class="empty-state"><p>Jadwal baru sedang disiapkan.</p><span>Coba mampir lagi sebentar lagi.</span></div>
    <?php else: ?>
        <div class="event-grid"><?php foreach ($events as $event): ?><?= view('events/_card', ['event' => $event]) ?><?php endforeach ?></div>
    <?php endif ?>
</section>

<section class="manifesto">
    <span class="manifesto-mark">T/</span>
    <p>Acara paling berkesan biasanya dimulai dari satu keputusan kecil: <em>ayo, kita datang.</em></p>
    <a href="<?= site_url('events') ?>">Temukan alasanmu <span aria-hidden="true">&rarr;</span></a>
</section>
<?= $this->endSection() ?>
