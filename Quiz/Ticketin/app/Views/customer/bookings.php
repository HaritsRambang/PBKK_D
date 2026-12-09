<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro page-intro-compact">
    <p class="eyebrow">RUANG CUSTOMER</p><h1>Pesanan<br><em>yang sedang berjalan.</em></h1>
</section>
<section class="section-shell section-list">
    <?php if ($bookings === []): ?>
        <div class="empty-state"><p>Belum ada booking.</p><a class="text-link" href="<?= site_url('events') ?>">Cari acara pertama &rarr;</a></div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="data-table">
                <thead><tr><th>Kode / Acara</th><th>Tanggal acara</th><th>Total</th><th>Status</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><strong><?= esc($booking['booking_code']) ?></strong><small><?= esc($booking['event_name']) ?></small></td>
                        <td><?= esc(date('d M Y', strtotime($booking['event_date']))) ?></td>
                        <td>Rp<?= number_format((int) $booking['total_amount'], 0, ',', '.') ?></td>
                        <td><span class="status status-<?= esc($booking['status']) ?>"><?= esc(ucfirst($booking['status'])) ?></span></td>
                        <td><a class="text-link" href="<?= site_url('customer/bookings/' . $booking['booking_code']) ?>">Detail &rarr;</a></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
