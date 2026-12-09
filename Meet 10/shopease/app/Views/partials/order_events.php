<section class="card" style="margin-top:20px"><h2>Jejak pesanan</h2>
<?php if (!$events): ?><p>Belum ada perubahan status tercatat.</p><?php endif ?>
<?php foreach ($events as $event): ?><p><small class="mono"><?= esc($event['created_at']) ?></small><br><?= esc(str_replace('_', ' ', $event['status_awal'])) ?> → <strong><?= esc(str_replace('_', ' ', $event['status_akhir'])) ?></strong><br><?= esc($event['catatan']) ?></p><?php endforeach ?>
</section>
