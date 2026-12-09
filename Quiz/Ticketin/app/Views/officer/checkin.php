<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro page-intro-compact">
    <p class="eyebrow">TIKETIN / GATE DESK</p><h1>Masuk satu per<br><em>satu cerita.</em></h1>
    <p class="muted">Pindai QR dengan aplikasi kamera, lalu masukkan teks token dari hasil pindai di bawah. Pemakaian tiket dicek secara langsung ke server.</p>
</section>
<section class="checkin-layout section-shell">
    <form action="<?= site_url('officer/check-in') ?>" method="post" class="paper-card checkin-form">
        <p class="eyebrow">VALIDASI TIKET</p><h2>Siap menerima tamu.</h2>
        <?= csrf_field() ?>
        <label for="qr-token">Token QR 64 karakter</label>
        <textarea id="qr-token" name="qr_token" rows="3" maxlength="64" pattern="[a-fA-F0-9]{64}" placeholder="Tempel token dari QR code" required><?= esc(old('qr_token')) ?></textarea>
        <button class="button button-wide" type="submit">Validasi &amp; check-in <span aria-hidden="true">&rarr;</span></button>
        <p class="tiny-note">Hanya tiket paid yang belum pernah digunakan yang akan diterima.</p>
    </form>
    <div class="checkin-recent">
        <p class="eyebrow">LOG PETUGAS</p><h2>Check-in terakhir.</h2>
        <?php if ($recent === []): ?><div class="empty-state"><p>Belum ada tiket yang divalidasi.</p></div><?php else: ?>
            <?php foreach ($recent as $item): ?><article class="checkin-log"><span class="checkmark">OK</span><div><strong><?= esc($item['attendee_name']) ?></strong><small><?= esc($item['event_name']) ?> / <?= esc($item['ticket_code']) ?></small></div><time><?= esc(date('H:i', strtotime($item['checkin_time']))) ?></time></article><?php endforeach ?>
        <?php endif ?>
    </div>
</section>
<?= $this->endSection() ?>
