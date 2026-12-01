<?= $this->extend('layouts/store') ?>
<?= $this->section('content') ?>

<a href="<?= site_url('katalog') ?>" style="display:inline-block;margin-bottom:14px;font-weight:600;">Kembali ke Katalog</a>

<div class="card" style="display:grid;grid-template-columns:1fr 1.15fr;gap:28px;align-items:start;">
  <div>
    <?php if (! empty($produk['foto'])): ?>
      <img src="<?= base_url('uploads/produk/' . $produk['foto']) ?>" alt="<?= esc($produk['nama']) ?>" style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:12px;">
    <?php endif; ?>
  </div>

  <div>
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;">
      <span class="tag"><?= esc($produk['nama_kategori']) ?></span>
      <?php if ($avgRate > 0): ?>
        <span class="tag" style="background:var(--amber);color:var(--ink);">Rating <?= number_format((float) $avgRate, 1) ?>/5 (<?= count($reviews) ?> ulasan)</span>
      <?php endif; ?>
    </div>
    <h1 class="display" style="margin:10px 0 8px;color:var(--ink);font-size:1.75rem;"><?= esc($produk['nama']) ?></h1>
    <p style="margin:0 0 14px;color:var(--muted);"><?= esc($produk['deskripsi']) ?></p>

    <table class="tbl" style="margin-bottom:16px;">
      <tr><th>Origin / Jenis</th><td><?= esc($produk['origin']) ?></td></tr>
      <tr><th>Profil Rasa</th><td><?= esc($produk['tasting_note']) ?></td></tr>
      <tr><th>Level Roast</th><td><?= esc($produk['roast_level']) ?></td></tr>
      <tr><th>Berat</th><td class="mono"><?= (int) $produk['berat_gram'] ?> gram</td></tr>
      <tr><th>Stok Tersedia</th><td class="mono"><strong><?= (int) $produk['stok'] ?></strong></td></tr>
    </table>

    <div style="font-size:1.55rem;font-weight:800;color:var(--plum);margin-bottom:14px;">
      Rp <?= number_format((int) $produk['harga'], 0, ',', '.') ?>
    </div>

    <?php if ((int) $produk['stok'] > 0): ?>
      <form action="<?= site_url('keranjang/tambah') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="produk_id" value="<?= (int) $produk['id'] ?>">

        <?php if ($produk['roast_level'] !== 'Non-Kopi'): ?>
          <div class="field">
            <label for="grind_size">Pilih Jenis Gilingan (Grind Size)</label>
            <select id="grind_size" name="grind_size">
              <option value="Biji Utuh">Biji Utuh (Whole Bean)</option>
              <option value="Giling Kasar (French Press / Cold Brew)">Giling Kasar (French Press / Cold Brew)</option>
              <option value="Giling Sedang (V60 / Pour Over)">Giling Sedang (V60 / Pour Over)</option>
              <option value="Giling Halus (Espresso / Tubruk)">Giling Halus (Espresso / Tubruk)</option>
            </select>
          </div>
        <?php endif; ?>

        <div style="display:flex;gap:10px;align-items:center;">
          <input type="number" name="qty" value="1" min="1" max="<?= (int) $produk['stok'] ?>" style="width:84px;min-height:42px;padding:0 10px;border:1px solid var(--border);border-radius:10px;" aria-label="Jumlah beli">
          <button type="submit" class="btn btn-crema" style="flex:1;">Tambah ke Keranjang</button>
        </div>
      </form>
    <?php else: ?>
      <button type="button" class="btn btn-outline" disabled style="width:100%;">Stok Sedang Habis</button>
    <?php endif; ?>

    <?php if (session()->get('role') === 'pembeli'): ?>
      <form action="<?= site_url('favorit/toggle/' . $produk['id']) ?>" method="post" style="margin-top:10px;">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-outline" style="width:100%;">
          <?= $isFav ? 'Hapus dari Kopi Favorit' : 'Simpan ke Kopi Favorit' ?>
        </button>
      </form>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <h2 style="margin:0 0 14px;font-size:1.15rem;color:var(--ink);">Ulasan Pembeli (<?= count($reviews) ?>)</h2>

  <?php if (session()->get('role') === 'pembeli'): ?>
    <form action="<?= site_url('ulasan/' . $produk['id']) ?>" method="post" style="margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid var(--border);">
      <?= csrf_field() ?>
      <div style="display:grid;grid-template-columns:160px 1fr auto;gap:12px;align-items:end;">
        <div class="field" style="margin:0;">
          <label for="rating">Rating</label>
          <select id="rating" name="rating">
            <option value="5">5 - Sangat Suka</option>
            <option value="4">4 - Enak</option>
            <option value="3">3 - Cukup</option>
            <option value="2">2 - Kurang</option>
            <option value="1">1 - Tidak Cocok</option>
          </select>
        </div>
        <div class="field" style="margin:0;">
          <label for="komentar">Tulis Ulasan Rasa &amp; Pengalaman Seduh</label>
          <input type="text" id="komentar" name="komentar" placeholder="Ceritakan rasa kopi saat Anda seduh..." required>
        </div>
        <button type="submit" class="btn btn-roast">Kirim Ulasan</button>
      </div>
    </form>
  <?php endif; ?>

  <?php if ($reviews === []): ?>
    <p style="color:var(--muted);margin:0;">Belum ada ulasan untuk produk ini.</p>
  <?php else: ?>
    <?php foreach ($reviews as $rev): ?>
      <div style="padding:12px 0;border-bottom:1px solid var(--border);">
        <div style="display:flex;justify-content:space-between;">
          <strong><?= esc($rev['nama_user']) ?></strong>
          <span class="mono" style="font-weight:700;color:var(--coral);"><?= (int) $rev['rating'] ?>/5</span>
        </div>
        <p style="margin:4px 0 0;color:var(--muted);font-size:.9rem;"><?= esc($rev['komentar']) ?></p>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
