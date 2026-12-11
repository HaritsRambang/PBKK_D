# Pengujian Meet 12

Pengujian dijalankan pada ShopEase lokal di port 8086 dengan database demo `pbkk_shopease12`. Gunakan panduan [instalasi](INSTALASI.md) sebelum menjalankan tes.

Mode dokumentasi mencatat 73 pemeriksaan HTTP lulus, termasuk pembuatan transaksi uji untuk lampiran. Uji terpisah juga memeriksa tambah, ubah, dan hapus kategori, penambahan produk yang tampil di katalog, serta pencarian di antrean verifikasi.

| Skenario | Hasil yang diperiksa |
| --- | --- |
| CRUD katalog | Pencarian admin, filter aktif/nonaktif, reaktivasi produk, dan penolakan hapus kategori yang masih dipakai |
| Checkout | Validasi stok, pembuatan pesanan, pencegahan checkout ulang dengan token yang sama, dan pembatalan |
| Pembayaran | Unggah dan unggah ulang bukti, pembatasan akses file, serta alasan penolakan |
| Pengiriman | Kurir dan resi wajib, perubahan status, serta waktu pengiriman dan penyelesaian terlihat oleh pembeli |
| Hak akses | Admin, operator, dan pembeli memakai akses masing-masing |
| Lampiran | 21 tangkapan layar dari aplikasi lokal dengan data demo |

```powershell
python -m pip install requests
python tests/smoke_http.py
```

Untuk mengulang lampiran, instal Pillow, jalankan tes dengan `--demo-screenshots`, lalu jalankan `node docs/capture_meet12.mjs` dengan Node.js 24 dan Chrome terpasang di lokasi Windows yang digunakan skrip. Mode ini membuat pesanan uji tambahan di database lokal.

[Hasil tes HTTP](hasil-http.txt) ? [Dokumentasi dan lampiran](../../README.md)
