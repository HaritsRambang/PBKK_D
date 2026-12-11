<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="section">
  <div class="container" style="max-width:960px;">
    <h1 class="display" style="margin:0 0 18px;color:var(--jenis);font-size:1.75rem;">Checkout Pesanan</h1>

    <?php if ($addresses): ?><div class="card" style="margin-bottom:16px"><strong>Alamat tersimpan</strong><?php foreach ($addresses as $saved): ?><p><a href="<?= site_url('checkout?alamat=' . $saved['id']) ?>"><?= esc($saved['nama_penerima'] . ' — ' . $saved['alamat_pengiriman']) ?></a></p><?php endforeach ?></div><?php endif ?>
    <div style="display:grid;grid-template-columns:1.15fr .9fr;gap:22px;align-items:start;">
      <form action="<?= site_url('checkout') ?>" method="post" class="card">
        <?= csrf_field() ?><input type="hidden" name="checkout_token" value="<?= esc($checkoutToken) ?>">
        <h2 style="margin:0 0 14px;font-size:1.1rem;color:var(--jenis);">Alamat Pengiriman</h2>
        <div class="field">
          <label for="nama_penerima">Nama Penerima</label>
          <input type="text" id="nama_penerima" name="nama_penerima" value="<?= esc(old('nama_penerima', $address['nama_penerima'] ?? (string) session()->get('nama'))) ?>" required>
          <?php if (isset($errors['nama_penerima'])): ?><div class="field-err"><?= esc($errors['nama_penerima']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="no_hp">No. HP / WhatsApp</label>
          <input type="text" id="no_hp" name="no_hp" value="<?= esc(old('no_hp', $address['no_hp'] ?? '')) ?>" placeholder="08xxxxxxxxxx" required>
          <?php if (isset($errors['no_hp'])): ?><div class="field-err"><?= esc($errors['no_hp']) ?></div><?php endif; ?>
        </div>
        <div class="field">
          <label for="alamat_pengiriman">Alamat Lengkap</label>
          <textarea id="alamat_pengiriman" name="alamat_pengiriman" placeholder="Jalan, nomor rumah, kecamatan, kota, kode pos..." required><?= esc(old('alamat_pengiriman', $address['alamat_pengiriman'] ?? '')) ?></textarea>
          <?php if (isset($errors['alamat_pengiriman'])): ?><div class="field-err"><?= esc($errors['alamat_pengiriman']) ?></div><?php endif; ?>
        </div>
        <button type="submit" class="btn btn-outline" formaction="<?= site_url('checkout/alamat') ?>" style="margin-bottom:12px">Simpan alamat ini</button>
        <button type="submit" class="btn btn-crema" style="width:100%;">Buat Pesanan Sekarang</button>
      </form>

      <div class="card">
        <h2 style="margin:0 0 14px;font-size:1.1rem;color:var(--jenis);">Ringkasan Belanja</h2>
        <?php foreach ($items as $it): ?>
          <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--border);font-size:.9rem;">
            <span><?= esc($it['nama']) ?> &times; <?= (int) $it['qty'] ?></span>
            <strong>Rp <?= number_format((int) $it['subtotal'], 0, ',', '.') ?></strong>
          </div>
        <?php endforeach; ?>
        <div style="display:flex;justify-content:space-between;padding:10px 0 4px;"><span>Ongkos Kirim</span><strong><?= $ongkir === 0 ? 'Gratis' : 'Rp ' . number_format((int) $ongkir, 0, ',', '.') ?></strong></div>
        <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:1.15rem;border-top:1px solid var(--border);margin-top:6px;">
          <strong>Total Tagihan</strong>
          <strong>Rp <?= number_format((int) $total, 0, ',', '.') ?></strong>
        </div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
