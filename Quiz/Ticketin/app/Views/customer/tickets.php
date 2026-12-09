<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro page-intro-compact">
    <p class="eyebrow">TIKET DIGITAL</p><h1>Jangan lupa<br><em>datang tepat waktu.</em></h1>
</section>
<section class="ticket-collection section-shell">
    <?php if ($tickets === []): ?>
        <div class="empty-state"><p>Tiketmu akan muncul di sini.</p><a class="text-link" href="<?= site_url('events') ?>">Lihat acara &rarr;</a></div>
    <?php else: ?>
        <div class="issued-grid">
            <?php foreach ($tickets as $ticket): ?>
                <article class="issued-ticket">
                    <div class="issued-ticket-top">
                        <div><p class="eyebrow">TIKETIN / <?= esc($ticket['ticket_code']) ?></p><h2><?= esc($ticket['event_name']) ?></h2></div>
                        <span class="status status-<?= esc($ticket['status']) ?>"><?= esc(ucfirst($ticket['status'])) ?></span>
                    </div>
                    <div class="issued-ticket-body">
                        <div><span>PESERTA</span><strong><?= esc($ticket['attendee_name']) ?></strong></div>
                        <div><span>TANGGAL</span><strong><?= esc(date('d M Y', strtotime($ticket['event_date']))) ?> · <?= esc(substr($ticket['start_time'], 0, 5)) ?></strong></div>
                        <div><span>LOKASI</span><strong><?= esc($ticket['venue']) ?></strong></div>
                        <div><span>BOOKING</span><strong><?= esc($ticket['booking_code']) ?></strong></div>
                    </div>
                    <div class="issued-ticket-qr">
                        <?php if ($ticket['status'] === 'valid'): ?>
                            <img src="<?= site_url('customer/tickets/' . $ticket['ticket_code'] . '/qr') ?>" alt="QR code tiket <?= esc($ticket['ticket_code']) ?>">
                            <span>Tunjukkan kode ini saat check-in</span>
                        <?php else: ?>
                            <span class="used-mark">SUDAH<br>CHECK-IN</span>
                        <?php endif ?>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
