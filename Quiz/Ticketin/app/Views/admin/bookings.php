<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro page-intro-compact">
    <p class="eyebrow">RUANG ADMIN / PEMBAYARAN MANUAL</p><h1>Pastikan setiap<br><em>transaksi tercatat.</em></h1>
</section>
<section class="section-shell section-list">
    <?php if ($bookings === []): ?><div class="empty-state"><p>Belum ada booking untuk diverifikasi.</p></div><?php else: ?>
        <div class="table-wrap"><table class="data-table"><thead><tr><th>Booking</th><th>Customer / Acara</th><th>Total</th><th>Catatan transfer</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
            <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><strong><?= esc($booking['booking_code']) ?></strong><small><?= esc(date('d M Y H:i', strtotime($booking['created_at']))) ?></small></td>
                    <td><?= esc($booking['customer_name']) ?><small><?= esc($booking['event_name']) ?></small></td>
                    <td>Rp<?= number_format((int) $booking['total_amount'], 0, ',', '.') ?></td>
                    <td><?= esc($booking['customer_note'] ?: 'Belum ada catatan') ?><small><?= esc($booking['payment_reference'] ?? '') ?></small></td>
                    <td><span class="status status-<?= esc($booking['payment_status'] ?? $booking['status']) ?>"><?= esc(ucfirst($booking['payment_status'] ?? $booking['status'])) ?></span></td>
                    <td>
                        <?php if ($booking['payment_status'] === 'pending' && $booking['status'] === 'pending'): ?>
                            <form action="<?= site_url('admin/payments/' . $booking['payment_id'] . '/approve') ?>" method="post"><?= csrf_field() ?><button class="button button-small" type="submit">Verifikasi</button></form>
                        <?php else: ?><span class="muted">—</span><?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody></table></div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
