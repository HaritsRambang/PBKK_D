<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<div class="section-head">
  <h1 class="display" style="font-size:1.7rem;">Pesanan <span class="mono"><?= esc($order['invoice']) ?></span></h1>
  <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-outline">Kembali</a>
</div>

<div style="display:grid;grid-template-columns:1.15fr .9fr;gap:20px;align-items:start;">
  <div class="card">
    <p><strong>Penerima:</strong> <?= esc($order['nama_penerima']) ?> (<?= esc($order['no_hp']) ?>)</p>
    <?php if (!empty($order['kurir'])): ?><p><strong>Kurir:</strong> <?= esc($order['kurir']) ?></p><?php endif ?>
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

    <h3 style="margin:20px 0 8px;font-size:.98rem;color:var(--jenis);">Bukti Transfer Pembeli</h3>
    <?php if (! empty($order['bukti_bayar'])): ?>
      <img src="<?= site_url('berkas/bukti/' . $order['bukti_bayar']) ?>" alt="Bukti transfer pembeli" style="width:100%;max-height:260px;object-fit:contain;border:1px solid var(--border);border-radius:6px;background:var(--sand);">
    <?php else: ?>
      <div class="empty-box" style="padding:16px;">Pembeli belum mengunggah bukti pembayaran.</div>
    <?php endif; ?>
  </div>

  <div class="card">
    <h2 style="margin:0 0 12px;font-size:1.08rem;color:var(--jenis);">Perbarui Status Pesanan</h2>
    <?php if ($allowed === []): ?>
      <p style="color:var(--muted);margin:0;">Pesanan ini sudah berada pada status akhir dan tidak dapat diubah lagi.</p>
    <?php else: ?>
      <form action="<?= site_url('admin/pesanan/' . $order['id'] . '/status') ?>" method="post">
        <?= csrf_field() ?>
        <div class="field">
          <label for="status">Transisi Status Berikutnya</label>
          <select id="status" name="status" required>
            <?php foreach ($allowed as $st): ?>
              <option value="<?= esc($st) ?>"><?= esc(str_replace('_', ' ', ucfirst($st))) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field"><label for="kurir">Kurir (wajib saat dikirim)</label><input id="kurir" name="kurir" maxlength="40" value="<?= esc($order['kurir'] ?? '') ?>"></div>
        <div class="field"><label for="catatan">Catatan / alasan penolakan</label><textarea id="catatan" name="catatan" maxlength="500"></textarea></div>
        <div class="field">
          <label for="nomor_resi">Nomor Resi Pengiriman (Isi saat dikirim)</label>
          <input type="text" id="nomor_resi" name="nomor_resi" class="mono" value="<?= esc($order['nomor_resi'] ?? '') ?>" placeholder="Contoh: JNE8823194021">
        </div>
        <button type="submit" class="btn btn-crema" style="width:100%;">Simpan Perubahan Status</button>
      </form>
    <?php endif; ?>
  </div>
</div>

<?= $this->include('partials/order_events') ?>
<?= $this->endSection() ?>
