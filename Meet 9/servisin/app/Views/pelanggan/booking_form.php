<?= $this->extend('layouts/panel') ?>
<?= $this->section('content') ?>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<div class="section-head">
  <div>
    <h1 style="margin:0;font-size:1.5rem;color:var(--navy);">Buat Booking Servis</h1>
    <p>Total biaya menyesuaikan paket layanan dan segmen spesifikasi mobil Anda secara otomatis.</p>
  </div>
  <a href="<?= site_url('pelanggan/dashboard') ?>" class="btn btn-outline">Kembali</a>
</div>

<div class="card" style="max-width:720px;">
  <form action="<?= site_url('pelanggan/booking') ?>" method="post">
    <?= csrf_field() ?>

    <div class="field">
      <label for="layanan_id">Paket Layanan</label>
      <select id="layanan_id" name="layanan_id" required>
        <option value="" data-harga="0">Pilih layanan servis</option>
        <?php foreach ($layananList as $item): ?>
          <?php $sel = (int) old('layanan_id', $selectedId) === (int) $item['id']; ?>
          <option value="<?= (int) $item['id'] ?>" data-harga="<?= (int) $item['harga'] ?>" <?= $sel ? 'selected' : '' ?>>
            <?= esc($item['nama_layanan']) ?> (Mulai Rp <?= number_format((int) $item['harga'], 0, ',', '.') ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <?php if (isset($errors['layanan_id'])): ?><div class="field-err"><?= esc($errors['layanan_id']) ?></div><?php endif; ?>
    </div>

    <div class="field">
      <label for="tipe_kendaraan">Segmen &amp; Spesifikasi Kendaraan</label>
      <select id="tipe_kendaraan" name="tipe_kendaraan" required>
        <?php foreach ($segmenList as $kode => $seg): ?>
          <?php $selSeg = old('tipe_kendaraan', $selectedSeg) === $kode; ?>
          <option value="<?= esc($kode) ?>" data-mult="<?= esc($seg['multiplier']) ?>" data-catatan="<?= esc($seg['catatan']) ?>" <?= $selSeg ? 'selected' : '' ?>>
            <?= esc($seg['label']) ?> - <?= esc($seg['contoh']) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <div id="segmenInfo" style="font-size:.82rem;color:var(--muted);margin-top:4px;"></div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
      <div class="field">
        <label for="plat_nomor">Plat Nomor</label>
        <input type="text" id="plat_nomor" name="plat_nomor" class="mono" value="<?= esc(old('plat_nomor')) ?>" placeholder="Contoh: L 1234 AB" required>
        <?php if (isset($errors['plat_nomor'])): ?><div class="field-err"><?= esc($errors['plat_nomor']) ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label for="merk_kendaraan">Merk &amp; Model Mobil</label>
        <input type="text" id="merk_kendaraan" name="merk_kendaraan" value="<?= esc(old('merk_kendaraan')) ?>" placeholder="Contoh: Toyota Fortuner VRZ 2022" required>
        <?php if (isset($errors['merk_kendaraan'])): ?><div class="field-err"><?= esc($errors['merk_kendaraan']) ?></div><?php endif; ?>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
      <div class="field">
        <label for="tanggal_servis">Tanggal Kedatangan</label>
        <input type="date" id="tanggal_servis" name="tanggal_servis" value="<?= esc(old('tanggal_servis', date('Y-m-d', strtotime('+1 day')))) ?>" required>
        <?php if (isset($errors['tanggal_servis'])): ?><div class="field-err"><?= esc($errors['tanggal_servis']) ?></div><?php endif; ?>
      </div>
      <div class="field">
        <label for="jam_servis">Jam Kedatangan</label>
        <select id="jam_servis" name="jam_servis" required>
          <?php foreach (['08:30', '10:00', '11:30', '13:30', '15:00'] as $jam): ?>
            <option value="<?= esc($jam) ?>" <?= old('jam_servis') === $jam ? 'selected' : '' ?>><?= esc($jam) ?> WIB</option>
          <?php endforeach; ?>
        </select>
        <?php if (isset($errors['jam_servis'])): ?><div class="field-err"><?= esc($errors['jam_servis']) ?></div><?php endif; ?>
      </div>
    </div>

    <div class="field">
      <label for="keluhan">Keluhan / Permintaan Khusus (Opsional)</label>
      <textarea id="keluhan" name="keluhan" placeholder="Tuliskan keluhan kendaraan atau preferensi merek oli jika ada..."><?= esc(old('keluhan')) ?></textarea>
    </div>

    <div style="padding:14px 16px;background:var(--surface-alt);border:1px solid var(--border);border-radius:var(--radius-sm);margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;">
      <span style="font-weight:600;color:var(--navy);">Estimasi Total Biaya (Disesuaikan Spek Mobil):</span>
      <strong id="estimasiTotal" class="mono" style="font-size:1.25rem;color:var(--primary);">Rp 0</strong>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Jadwal Booking</button>
  </form>
</div>

<script>
(function () {
  var selLayanan = document.getElementById('layanan_id');
  var selTipe = document.getElementById('tipe_kendaraan');
  var outTotal = document.getElementById('estimasiTotal');
  var outInfo = document.getElementById('segmenInfo');

  function updateEstimasi() {
    var harga = parseInt(selLayanan.options[selLayanan.selectedIndex].dataset.harga || '0', 10);
    var optTipe = selTipe.options[selTipe.selectedIndex];
    var mult = parseFloat(optTipe.dataset.mult || '1');
    outInfo.textContent = optTipe.dataset.catatan || '';
    var total = harga > 0 ? Math.round((harga * mult) / 5000) * 5000 : 0;
    outTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
  }

  selLayanan.addEventListener('change', updateEstimasi);
  selTipe.addEventListener('change', updateEstimasi);
  updateEstimasi();
})();
</script>

<?= $this->endSection() ?>
