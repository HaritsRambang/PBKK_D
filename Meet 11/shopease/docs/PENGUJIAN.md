# Pengujian ShopEase Meet 11

Pengujian berjalan pada PHP 8.3.16, CodeIgniter 4.7.6, dan basis data lokal `pbkk_shopease11` di port 8085.

| Pemeriksaan | Hasil |
| --- | --- |
| Migration dari database kosong dan indeks unik email | Lulus |
| Pemeriksaan sintaks PHP pada 113 berkas aplikasi | Lulus |
| Registrasi, konfirmasi sandi, email duplikat, dan nomor telepon opsional | Lulus |
| Login melalui email untuk tiga peran dan migrasi akun lama | Lulus |
| Akun nonaktif, pengalihan tamu, HTTP 403, dan logout POST | Lulus |
| Regenerasi ID sesi dan pembatalan sesi setelah ubah sandi | Lulus |
| Regresi katalog, keranjang, checkout, pembayaran, dan pengiriman | 61 pemeriksaan lulus |
| Lampiran Chrome headless lokal | 13 screenshot pada [README Meet 11](../../README.md) |

Dengan server lokal berjalan, jalankan pengujian berikut pada basis data demo.

```powershell
python -m pip install requests
python tests/auth_http.py
python tests/smoke_http.py
```

Untuk memeriksa status akun dan migrasi username secara langsung, jalankan `python tests/auth_http.py --mysql "C:\path\to\mysql.exe"` dengan konfigurasi MySQL demo di panduan. Tes membuat akun dan transaksi sintetis di basis data Meet 11. Hasil regresi tercatat di [hasil-http.txt](hasil-http.txt).
