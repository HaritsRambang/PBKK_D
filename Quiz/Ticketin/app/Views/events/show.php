<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="detail-hero">
    <div class="detail-art">
        <p class="eyebrow eyebrow-light"><?= esc(strtoupper($event['category_name'])) ?> / ACARA PILIHAN</p>
        <span class="detail-art-orbit"></span>
        <span class="detail-art-title"><?= esc($event['name']) ?></span>
        <span class="detail-art-date"><?= esc(date('d.m.Y', strtotime($event['event_date']))) ?></span>
    </div>
    <div class="detail-summary">
        <p class="eyebrow"><?= esc($event['organizer_name']) ?> MENGUNDANG</p>
        <h1><?= esc($event['name']) ?></h1>
        <p class="detail-description"><?= esc($event['description']) ?></p>
        <div class="detail-facts">
            <div><span>TANGGAL</span><strong><?= esc(date('l, d F Y', strtotime($event['event_date']))) ?></strong></div>
            <div><span>WAKTU</span><strong><?= esc(substr($event['start_time'], 0, 5)) ?> – <?= esc(substr($event['end_time'], 0, 5)) ?> WIB</strong></div>
            <div><span>LOKASI</span><strong><?= esc($event['venue']) ?><small><?= esc($event['address']) ?></small></strong></div>
        </div>
    </div>
</section>

<section class="ticket-section">
    <div class="section-heading">
        <div><p class="eyebrow">PILIH TEMPATMU</p><h2>Tiket yang tersedia.</h2></div>
        <span class="muted">Reservasi berlaku 15 menit</span>
    </div>
    <?php if ($ticketTypes === []): ?>
        <div class="empty-state"><p>Tiket belum tersedia.</p><span>Panitia sedang menyiapkan detail penjualan.</span></div>
    <?php else: ?>
        <div class="ticket-list">
            <?php foreach ($ticketTypes as $ticket): ?>
                <?php $available = (int) $ticket['quota'] - (int) $ticket['reserved_qty'] - (int) $ticket['sold_qty']; ?>
                <article class="ticket-option">
                    <div class="ticket-option-copy">
                        <span class="ticket-notch"></span>
                        <p class="eyebrow">KATEGORI / <?= esc(strtoupper($ticket['name'])) ?></p>
                        <h3><?= esc($ticket['name']) ?></h3>
                        <p class="muted"><?= $available > 0 ? esc($available) . ' tempat tersisa' : 'Kuota habis' ?> · maks. <?= esc($ticket['max_per_order']) ?> tiket per pesanan</p>
                    </div>
                    <div class="ticket-option-action">
                        <strong>Rp<?= number_format((int) $ticket['price'], 0, ',', '.') ?></strong>
                        <?php if ($available > 0): ?>
                            <?php if (session()->get('role') === 'customer'): ?>
                                <form action="<?= site_url('customer/bookings') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="ticket_category_id" value="<?= esc($ticket['id']) ?>">
                                    <label class="sr-only" for="qty-<?= esc($ticket['id']) ?>">Jumlah tiket</label>
                                    <select id="qty-<?= esc($ticket['id']) ?>" name="quantity" aria-label="Jumlah tiket">
                                        <?php for ($qty = 1; $qty <= min((int) $ticket['max_per_order'], $available); $qty++): ?><option value="<?= $qty ?>"><?= $qty ?> tiket</option><?php endfor ?>
                                    </select>
                                    <button class="button" type="submit">Pesan</button>
                                </form>
                            <?php elseif (session()->get('user_id')): ?>
                                <span class="muted">Gunakan akun customer untuk memesan.</span>
                            <?php else: ?>
                                <a class="button" href="<?= site_url('login') ?>">Masuk untuk pesan</a>
                            <?php endif ?>
                        <?php else: ?>
                            <span class="sold-out">HABIS</span>
                        <?php endif ?>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
