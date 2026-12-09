# Pengujian ShopEase — Meet 10

Tanggal: 10 Desember 2026, WIB. Runtime: PHP 8.3.16, CodeIgniter 4.7.6, MariaDB 10.4.32. Database `pbkk_shopease10`; server `http://localhost:8084`.

| Pemeriksaan | Hasil |
| --- | --- |
| Instalasi lima migration pada database baru | Lulus |
| Seeder akun, katalog, dan transaksi demo | Lulus |
| Sintaks 109 berkas PHP aplikasi | Lulus |
| Pengujian HTTP `tests/smoke_http.py` | **61 pemeriksaan lulus** |
| Review visual dashboard admin | Lulus; screenshot Chrome headless telah diperiksa dan dilampirkan |
| Review visual halaman lain, ponsel, dan cetak | Belum diverifikasi |

Ringkasan cakupan HTTP:

- Tujuh halaman publik, guest redirect, halaman 404.
- Login admin, operator, dua pembeli; batas akses admin/pembeli/operator; CSRF wajib.
- Halaman dashboard, produk, kategori, pembayaran, laporan, pelanggan, dan ulasan.
- Checkout dan penolakan token yang sudah digunakan.
- Bukti transfer privat; admin boleh membaca, operator dan pembeli lain ditolak.
- Penolakan pembayaran tanpa alasan ditolak; alasan valid tampil pada pembeli; unggah ulang diterima.
- Pengiriman tanpa kurir/resi ditolak; resi valid tampil pada pembeli.
- Status selesai tidak dapat ditimpa melalui upload bukti baru.
- Pembatalan pesanan belum dibayar dan penolakan pembatalan ulang.
- Pencarian katalog/admin, produk nonaktif, jumlah nol, dan stok tidak mencukupi.
- Tanggal laporan tidak valid dan rentang terbalik.
- Kepemilikan pesanan serta alamat tersimpan, penyimpanan/pemilihan alamat baru.

Output akhir tes:

```text
ALL 61 CHECKS PASSED
```

Tes mengubah data demo lokal. SQL yang disertakan adalah ekspor sebelum tes; impor ke database kosong atau migration + seeder menghasilkan kondisi awal yang konsisten.

Screenshot dashboard admin diambil dari `http://localhost:8084/admin/dashboard` pada 10 Desember 2026 dengan Chrome headless dan akun admin demo. Hasilnya berukuran 1585 × 1212 piksel, mencakup keseluruhan halaman, dan telah diperiksa secara visual. Gambar berada di `../../Images/05-dashboard-admin-shopease.png`; metadata pengambilan tersedia di `dashboard-capture.json`.

Review visual halaman lain, ukuran ponsel, dan hasil cetak masih perlu dilakukan.
