<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="page-intro page-intro-compact">
    <p class="eyebrow">RUANG PENYELENGGARA</p><h1>Acara yang<br><em>kamu hidupkan.</em></h1>
</section>
<section class="management-grid section-shell">
    <form action="<?= site_url(session()->get('role') === 'organizer' ? 'organizer/events' : 'admin/events') ?>" method="post" class="paper-card form-stack">
        <div><p class="eyebrow">BUAT ACARA BARU</p><h2>Mulai dari ide.</h2></div>
        <?= csrf_field() ?>
        <label>Nama acara<input name="name" value="<?= esc(old('name')) ?>" required maxlength="150"></label>
        <label>Kategori<select name="category_id" required><option value="">Pilih kategori</option><?php foreach ($categories as $category): ?><option value="<?= esc($category['id']) ?>"><?= esc($category['name']) ?></option><?php endforeach ?></select></label>
        <label>Deskripsi<textarea name="description" rows="4" required><?= esc(old('description')) ?></textarea></label>
        <div class="form-row"><label>Tanggal<input type="date" name="event_date" required></label><label>Mulai<input type="time" name="start_time" required></label><label>Selesai<input type="time" name="end_time" required></label></div>
        <label>Tempat<input name="venue" required maxlength="150"></label>
        <label>Alamat<input name="address" required maxlength="255"></label>
        <button class="button button-wide" type="submit">Terbitkan acara <span aria-hidden="true">&rarr;</span></button>
    </form>
    <div>
        <p class="eyebrow">KATALOG ACARA</p><h2 class="management-title">Daftar yang tayang.</h2>
        <?php if ($events === []): ?><div class="empty-state"><p>Belum ada acara.</p></div><?php else: ?>
            <div class="managed-events">
                <?php foreach ($events as $event): ?>
                    <article class="managed-event">
                        <div class="managed-event-top"><div><span class="eyebrow"><?= esc($event['category_name']) ?> / <?= esc(date('d M Y', strtotime($event['event_date']))) ?></span><h3><?= esc($event['name']) ?></h3></div><span class="status status-<?= esc($event['status']) ?>"><?= esc(ucfirst($event['status'])) ?></span></div>
                        <p class="muted"><?= esc($event['venue']) ?> · <?= esc($event['sold_qty'] ?? 0) ?> tiket terjual dari <?= esc($event['quota'] ?? 0) ?></p>
                        <form action="<?= site_url((session()->get('role') === 'organizer' ? 'organizer' : 'admin') . '/events/' . $event['id'] . '/tickets') ?>" method="post" class="ticket-create-form">
                            <?= csrf_field() ?>
                            <input name="name" placeholder="Kategori tiket" maxlength="80" required>
                            <input name="price" type="number" min="0" placeholder="Harga (Rp)" required>
                            <input name="quota" type="number" min="1" placeholder="Kuota" required>
                            <input name="max_per_order" type="number" min="1" max="20" value="4" aria-label="Maksimum tiket per pesanan" required>
                            <button class="button button-small" type="submit">Tambah tiket</button>
                        </form>
                    </article>
                <?php endforeach ?>
            </div>
        <?php endif ?>
    </div>
</section>
<?= $this->endSection() ?>
