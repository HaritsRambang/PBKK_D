<article class="event-card">
    <a class="event-card-art" href="<?= site_url('events/' . $event['slug']) ?>" aria-label="Lihat <?= esc($event['name']) ?>">
        <span class="art-orbit"></span>
        <span class="art-index"><?= esc(str_pad((string) $event['id'], 2, '0', STR_PAD_LEFT)) ?></span>
        <span class="art-category"><?= esc($event['category_name'] ?? 'Acara pilihan') ?></span>
        <span class="art-title"><?= esc($event['name']) ?></span>
        <span class="art-date"><?= esc(date('d M', strtotime($event['event_date']))) ?></span>
    </a>
    <div class="event-card-info">
        <div>
            <p class="eyebrow"><?= esc(date('l, d F Y', strtotime($event['event_date']))) ?></p>
            <h3><a href="<?= site_url('events/' . $event['slug']) ?>"><?= esc($event['name']) ?></a></h3>
            <p class="muted"><?= esc($event['venue']) ?></p>
        </div>
        <div class="event-card-price">
            <span>Mulai dari</span>
            <strong><?= isset($event['starting_price']) ? 'Rp' . number_format((int) $event['starting_price'], 0, ',', '.') : 'Cek tiket' ?></strong>
        </div>
    </div>
</article>
