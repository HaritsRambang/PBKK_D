<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro page-intro-compact">
    <p class="eyebrow">BOOKING / <?= esc($booking['booking_code']) ?></p><h1>Rincian<br><em>pesananmu.</em></h1>
</section>
<section class="checkout-grid">
    <div class="checkout-main">
        <article class="paper-card">
            <div class="paper-heading"><div><p class="eyebrow">ACARA</p><h2><?= esc($booking['event_name']) ?></h2></div><span class="status status-<?= esc($booking['status']) ?>"><?= esc(ucfirst($booking['status'])) ?></span></div>
            <div class="detail-facts detail-facts-inline">
                <div><span>TANGGAL</span><strong><?= esc(date('d F Y', strtotime($booking['event_date']))) ?></strong></div>
                <div><span>JAM</span><strong><?= esc(substr($booking['start_time'], 0, 5)) ?> WIB</strong></div>
                <div><span>LOKASI</span><strong><?= esc($booking['venue']) ?></strong></div>
            </div>
        </article>
        <article class="paper-card">
            <p class="eyebrow">RINCIAN PESANAN</p>
            <?php foreach ($booking['items'] as $item): ?>
                <div class="line-item"><span><?= esc($item['ticket_name']) ?> <small>× <?= esc($item['quantity']) ?></small></span><strong>Rp<?= number_format((int) $item['subtotal'], 0, ',', '.') ?></strong></div>
            <?php endforeach ?>
            <div class="line-item"><span>Biaya layanan</span><strong>Rp<?= number_format((int) $booking['admin_fee'], 0, ',', '.') ?></strong></div>
            <div class="line-item line-total"><span>Total pembayaran</span><strong>Rp<?= number_format((int) $booking['total_amount'], 0, ',', '.') ?></strong></div>
        </article>
    </div>
    <aside class="paper-card payment-card">
        <p class="eyebrow">PEMBAYARAN MANUAL</p>
        <?php if ($booking['status'] === 'pending'): ?>
            <h2>Selesaikan dalam 15 menit.</h2>
            <p class="muted">Transfer sesuai total tagihan ke rekening demo <strong>Bank BCA / 123-456-7890 / TIKETIN</strong>, lalu tulis nama pengirim atau referensi transfer di bawah. Admin akan mengecek pembayaran.</p>
            <p class="payment-deadline">Batas: <?= esc(date('d M Y, H:i', strtotime($booking['expired_at']))) ?> WIB</p>
            <form action="<?= site_url('customer/bookings/' . $booking['booking_code'] . '/payment') ?>" method="post" class="form-stack">
                <?= csrf_field() ?>
                <label>Catatan transfer<input type="text" name="customer_note" maxlength="255" value="<?= esc($booking['customer_note'] ?? '') ?>" placeholder="Contoh: transfer dari rekening atas nama ..." required></label>
                <button class="button button-wide" type="submit">Kirim untuk diverifikasi</button>
            </form>
            <p class="tiny-note">Pembayaran di demo ini diverifikasi manual; tidak ada transaksi bank sungguhan.</p>
        <?php elseif ($booking['status'] === 'paid'): ?>
            <h2>Pembayaran diterima.</h2><p class="muted">Tiket digital sudah diterbitkan dan tersimpan di akunmu.</p>
            <a class="button button-wide" href="<?= site_url('customer/tickets') ?>">Lihat tiket digital</a>
        <?php else: ?>
            <h2>Booking <?= esc($booking['status']) ?>.</h2><p class="muted">Status pembayaran: <?= esc($booking['payment_status'] ?? 'belum tersedia') ?>.</p>
        <?php endif ?>
    </aside>
</section>
<?= $this->endSection() ?>
