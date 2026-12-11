<?php if (!empty($order['shipped_at'])): ?>
  <p><strong>Dikirim pada:</strong> <?= esc($order['shipped_at']) ?></p>
<?php endif ?>
<?php if (!empty($order['completed_at'])): ?>
  <p><strong>Diselesaikan pada:</strong> <?= esc($order['completed_at']) ?></p>
<?php endif ?>
