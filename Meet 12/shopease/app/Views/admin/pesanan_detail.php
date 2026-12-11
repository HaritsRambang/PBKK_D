<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <h1 class="display" style="font-size:1.7rem;">Pesanan <span class="mono"><?= esc($order['invoice']) ?></span></h1>
  <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-outline">Kembali</a>
</div>

<?php $canVerify = in_array('diproses', $allowed, true); ?>
<div style="display:grid;grid-template-columns:1.15fr .9fr;gap:20px;align-items:start;">
  <div class="card">
    <p><strong>Penerima:</strong> <?= esc($order['nama_penerima']) ?> (<?= esc($order['no_hp']) ?>)</p>
    <?php if (!empty($order['kurir'])): ?><p><strong>Kurir:</strong> <?= esc($order['kurir']) ?></p><?php endif ?>
    <?php if (!empty($order['nomor_resi'])): ?><p><strong>Nomor resi:</strong> <?= esc($order['nomor_resi']) ?></p><?php endif ?>
    <?= $this->include('partials/delivery_dates') ?>
        <?php if (!empty($order['catatan_pembayaran'])): ?><p class="alert alert-err">Catatan verifikasi: <?= esc($order['catatan_pembayaran']) ?></p><?php endif ?>
        <p><strong>Alamat:</strong> <?= esc($order['alamat_pengiriman']) ?></p>
    <p><strong>Status Saat Ini:</strong> <span class="tag tag-<?= esc($order['status']) ?>"><?= esc(str_replace('_', ' ', ucfirst($order['status']))) ?></span></p>
    <table class="tbl" style="margin-top:12px;">
      <thead><tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <tr>
            <td><?= esc($it['nama_produk']) ?><br><small><?= esc($it['varian']) ?></small></td>
            <td>Rp <?= number_format((int) $it['harga'], 0, ',', '.') ?></td>
            <td class="mono"><?= (int) $it['qty'] ?></td>
            <td>Rp <?= number_format((int) $it['subtotal'], 0, ',', '.') ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div style="text-align:right;margin-top:12px;font-size:1.1rem;"><strong>Total: Rp <?= number_format((int) $order['total'], 0, ',', '.') ?></strong></div>

    <?php if (session()->get('role') === 'admin'): ?>
    <h3 style="margin:20px 0 8px;font-size:.98rem;color:var(--jenis);">Bukti Transfer Pembeli</h3>
    <?php if (! empty($order['bukti_bayar'])): ?>
      <img src="<?= site_url('berkas/bukti/' . $order['bukti_bayar']) ?>" alt="Bukti transfer pembeli" style="width:100%;max-height:260px;object-fit:contain;border:1px solid var(--border);border-radius:6px;background:var(--sand);">
    <?php else: ?>
      <div class="empty-box" style="padding:16px;">Pembeli belum mengunggah bukti pembayaran.</div>
    <?php endif; ?>
    <?php endif; ?>
  </div>

  <div class="card">
    <?php $action = site_url('admin/pesanan/' . $order['id'] . '/status'); ?>
    <?php if ($canVerify): ?>
      <h2>Verifikasi pembayaran</h2>
      <form action="<?= $action ?>" method="post" style="margin-bottom:16px">
        <?= csrf_field() ?>
        <button class="btn btn-crema" name="status" value="diproses">Setujui pembayaran</button>
      </form>
      <form action="<?= $action ?>" method="post" style="margin-bottom:16px">
        <?= csrf_field() ?>
        <div class="field"><label for="catatan">Alasan penolakan</label><textarea id="catatan" name="catatan" maxlength="500" required></textarea></div>
        <button class="btn btn-outline" name="status" value="menunggu_pembayaran">Tolak bukti</button>
      </form>
    <?php elseif (in_array('dikirim', $allowed, true)): ?>
      <h2>Pengiriman paket</h2>
      <form action="<?= $action ?>" method="post" style="margin-bottom:16px">
        <?= csrf_field() ?>
        <div class="field"><label for="kurir">Kurir</label><input id="kurir" name="kurir" maxlength="40" required></div>
        <div class="field"><label for="nomor_resi">Nomor resi</label><input id="nomor_resi" name="nomor_resi" maxlength="60" required></div>
        <button class="btn btn-crema" name="status" value="dikirim">Tandai dikirim</button>
      </form>
    <?php elseif (in_array('selesai', $allowed, true)): ?>
      <h2>Penyelesaian pesanan</h2>
      <form action="<?= $action ?>" method="post">
        <?= csrf_field() ?>
        <button class="btn btn-crema" name="status" value="selesai">Tandai selesai</button>
      </form>
    <?php endif ?>
    <?php if (in_array('dibatalkan', $allowed, true)): ?>
      <form action="<?= $action ?>" method="post" onsubmit="return confirm('Batalkan pesanan dan kembalikan stok?');">
        <?= csrf_field() ?>
        <button class="btn btn-danger btn-sm" name="status" value="dibatalkan">Batalkan pesanan</button>
      </form>
    <?php elseif ($allowed === []): ?>
      <p>Tidak ada tindakan yang tersedia untuk peran ini pada status pesanan saat ini.</p>
    <?php endif ?>
  </div>
</div>

<?= $this->include('partials/order_events') ?>
<?= $this->endSection() ?>
