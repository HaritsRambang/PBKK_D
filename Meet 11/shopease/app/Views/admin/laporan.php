<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<h1 class="display">Laporan Penjualan</h1>
<form method="get" class="card" style="display:flex;gap:16px;flex-wrap:wrap;align-items:end">
<div class="field"><label for="mulai">Mulai</label><input id="mulai" type="date" name="mulai" value="<?= esc($from) ?>" required></div>
<div class="field"><label for="akhir">Akhir</label><input id="akhir" type="date" name="akhir" value="<?= esc($to) ?>" required></div>
<div class="field"><label for="status">Status</label><select name="status" id="status"><option value="">Semua status</option><?php foreach (array_keys(\App\Models\OrderModel::ALUR) as $s): ?><option value="<?= esc($s) ?>" <?= $s === $status ? 'selected' : '' ?>><?= esc(str_replace('_', ' ', $s)) ?></option><?php endforeach ?></select></div>
<button class="btn btn-crema">Terapkan</button><button class="btn btn-outline" type="button" onclick="window.print()">Cetak</button></form>
<div class="card" style="margin-top:20px"><h2>Omzet produk: Rp <?= number_format($omzet, 0, ',', '.') ?></h2><p>Ongkir terpisah: Rp <?= number_format($ongkir, 0, ',', '.') ?> · <?= count($orders) ?> pesanan pada periode ini.</p><p>Omzet mencakup pesanan diproses, dikirim, dan selesai.</p>
<h3>Penjualan harian</h3><?php foreach ($daily as $day => $amount): ?><div style="display:grid;grid-template-columns:100px 1fr 140px;gap:12px;margin:12px 0"><span><?= esc($day) ?></span><meter style="width:100%" min="0" max="<?= max(1, max($daily)) ?>" value="<?= $amount ?>"><?= $amount ?></meter><span>Rp <?= number_format($amount, 0, ',', '.') ?></span></div><?php endforeach ?>
<div style="overflow-x:auto"><table class="tbl"><thead><tr><th>Invoice</th><th>Tanggal</th><th>Status</th><th>Produk</th><th>Ongkir</th></tr></thead><tbody><?php foreach ($orders as $o): ?><tr><td><a href="<?= site_url('admin/pesanan/' . $o['id']) ?>"><?= esc($o['invoice']) ?></a></td><td><?= esc($o['created_at']) ?></td><td><?= esc($o['status']) ?></td><td>Rp <?= number_format($o['subtotal'], 0, ',', '.') ?></td><td>Rp <?= number_format($o['ongkir'], 0, ',', '.') ?></td></tr><?php endforeach ?><?php if (!$orders): ?><tr><td colspan="5">Belum ada transaksi pada periode ini.</td></tr><?php endif ?></tbody></table></div></div>
<?= $this->endSection() ?>
