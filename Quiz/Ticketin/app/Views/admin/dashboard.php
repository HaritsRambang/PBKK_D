<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro page-intro-compact admin-intro">
    <p class="eyebrow">TIKETIN / RUANG KERJA</p><h1>Ringkasan<br><em>hari ini.</em></h1>
    <a class="button" href="<?= site_url('admin/events') ?>">Kelola acara <span aria-hidden="true">&rarr;</span></a>
</section>
<section class="section-shell section-list">
    <div class="stats-grid">
        <article class="stat-card"><span>ACARA TAYANG</span><strong><?= esc($stats['events']) ?></strong><small>Acara yang bisa dipesan</small></article>
        <article class="stat-card"><span>SELURUH BOOKING</span><strong><?= esc($stats['bookings']) ?></strong><small>Menunggu dan terverifikasi</small></article>
        <article class="stat-card"><span>PEMBAYARAN SELESAI</span><strong><?= esc($stats['paid']) ?></strong><small>Booking berstatus paid</small></article>
        <article class="stat-card stat-card-accent"><span>PENDAPATAN TERCATAT</span><strong>Rp<?= number_format($stats['revenue'], 0, ',', '.') ?></strong><small>Total dari pembayaran terverifikasi</small></article>
    </div>
    <div class="section-heading section-heading-admin"><div><p class="eyebrow">AKTIVITAS TERBARU</p><h2>Booking masuk.</h2></div><a class="text-link" href="<?= site_url('admin/bookings') ?>">Lihat semua &rarr;</a></div>
    <?php if ($recent === []): ?>
        <div class="empty-state"><p>Belum ada aktivitas booking.</p></div>
    <?php else: ?>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Kode</th><th>Pemesan</th><th>Acara</th><th>Jumlah</th><th>Status</th></tr></thead><tbody>
            <?php foreach ($recent as $booking): ?><tr><td><strong><?= esc($booking['booking_code']) ?></strong></td><td><?= esc($booking['customer_name']) ?></td><td><?= esc($booking['event_name']) ?></td><td>Rp<?= number_format((int) $booking['total_amount'], 0, ',', '.') ?></td><td><span class="status status-<?= esc($booking['status']) ?>"><?= esc(ucfirst($booking['status'])) ?></span></td></tr><?php endforeach ?>
        </tbody></table></div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
