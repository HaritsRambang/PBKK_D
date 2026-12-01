# Meet 9 - Framework CodeIgniter 4 (ServisIN, SIAKAD, dan KopiLoka)

**Nama**  : Leyan Harits R W  
**NRP**   : 5025231288

Meet 9 mengimplementasikan pola **Model-View-Controller (MVC)** menggunakan **CodeIgniter 4.7.6** (PHP 8.3 + MySQL 8.4 pada Laragon) untuk tiga aplikasi web yang berjalan secara terpisah dengan database dan port masing-masing:

| Task | Aplikasi | Domain | Port | Database |
| :--- | :--- | :--- | :--- | :--- |
| **Task 1 (Latihan 1)** | **ServisIN** | Booking Bengkel & Servis Kendaraan (2 Role) | `8081` | `pbkk_servisin` |
| **Task 2 (Latihan 2a)** | **SIAKAD** | Sistem Informasi Akademik Kampus (3 Role) | `8082` | `pbkk_siakad` |
| **Task 3 (Latihan 2b)** | **KopiLoka** | Toko Online Biji Kopi Nusantara & Alat Seduh | `8083` | `pbkk_kopiloka` |

---

## Ringkasan Arsitektur & Konfigurasi

Ketiga aplikasi dibangun dari `codeigniter4/appstarter` dengan struktur MVC yang konsisten:
- **Routing & Filter Keamanan:** Menggunakan `AuthFilter` (memastikan pengguna sudah login) dan `RoleFilter` (mengembalikan halaman **HTTP 403** kustom apabila pengguna mengakses rute di luar perannya), serta proteksi **CSRF** global untuk seluruh permintaan `POST`.
- **Database Migration & Seeder:** Seluruh tabel dibuat lewat `php spark migrate` dan diisi data awal yang orisinal melalui `php spark db:seed`.
- **Upload Berkas Terproteksi:** Foto publik (layanan/produk) disimpan di `public/uploads/`, sedangkan bukti transfer pelanggan disimpan di `writable/uploads/bukti/` dan hanya dapat dibuka melalui controller `Berkas` setelah memeriksa kepemilikan atau peran `admin`.
- **Identitas Visual & Logo Kustom:** Setiap aplikasi memiliki logo SVG kustom (`public/assets/logo-*.svg`) serta gaya antarmuka yang disesuaikan dengan karakter domainnya.

---

## 1. Task 1 — ServisIN (Booking Bengkel & Servis Kendaraan)

**ServisIN** mengelola katalog perawatan kendaraan, penjadwalan booking servis, dan antrean pengerjaan mekanik dengan dua peran: **Admin Bengkel** dan **Pelanggan**.

### Fitur Utama
- **Halaman Publik:** Info operasional bengkel, hero mekanik, ringkasan data bengkel langsung dari database, serta katalog layanan dengan pencarian, filter kategori (`Berkala`, `Mesin`, `Kaki-kaki`, `Kelistrikan`), dan pagination.
- **Harga Dinamis Sesuai Spesifikasi Mobil:** Konfigurasi di `app/Config/Kendaraan.php` menyesuaikan estimasi biaya berdasarkan segmen mobil:
  - `LCGC / City Car (1000–1200cc)`: harga dasar (`1.00x`)
  - `MPV / Sedan (1300–1500cc)`: `+15%` (`1.15x`)
  - `SUV / Crossover (1800–2500cc)`: `+35%` (`1.35x`)
  - `Premium / Turbo / Eropa`: `+60%` (`1.60x`)
- **Panel Pelanggan:** Pembuatan booking dengan kalkulasi biaya real-time di form dan validasi ulang di server, unggah bukti transfer, serta pembatalan booking selama berstatus `menunggu`.
- **Panel Admin:** Dashboard operasional, CRUD layanan (+ upload foto dengan pratinjau `FileReader`), pembaruan status servis (`menunggu -> dikerjakan -> selesai / dibatalkan`), verifikasi pembayaran, penugasan mekanik, dan kelola pengguna.

### Akun Uji Coba (Seeder)
- **Admin:** `admin` / `admin123`
- **Pelanggan:** `raka` / `raka123` atau `nadia` / `nadia123`

### Dokumentasi ServisIN

#### Beranda Publik ServisIN
![Beranda publik ServisIN](Images/s01-servisin-beranda.png)

#### Detail Layanan & Tabel Estimasi Harga per Segmen Mobil
![Detail layanan dan estimasi harga segmen mobil](Images/s02-servisin-detail.png)

#### Form Booking Pelanggan (Kalkulasi Biaya Otomatis)
![Form booking pelanggan ServisIN](Images/s03-servisin-booking-form.png)

#### Dashboard Operasional Admin Bengkel
![Dashboard admin ServisIN](Images/s04-servisin-admin-dashboard.png)

#### Pengujian RoleFilter (HTTP 403 Akses Ditolak)
![Pengujian RoleFilter 403 ServisIN](Images/s05-servisin-403-ditolak.png)

---

## 2. Task 2 — SIAKAD (Sistem Informasi Akademik)

**SIAKAD** menyediakan portal akademik dengan tiga peran terpisah: **Admin Akademik**, **Dosen**, dan **Mahasiswa**.

### Fitur Utama
- **Admin Akademik:** Dashboard dengan kartu KPI real dari database, grafik **Chart.js** (*Distribusi Nilai Mahasiswa* dan *Rata-rata Nilai per Mata Kuliah*), daftar **IPK Tertinggi**, serta CRUD Program Studi, Dosen, Mahasiswa (membuat akun login otomatis dalam transaksi database dengan username & password awal = NIM), dan Mata Kuliah.
- **Dosen:** Melihat daftar kelas yang diampu, daftar mahasiswa perwalian, dan **Input Nilai** (dilengkapi validasi kepemilikan kelas di controller) dengan konversi otomatis nilai angka ke huruf (`A`, `AB`, `B`, `BC`, `C`, `D`, `E`) dan bobot (`4.0` s.d. `0.0`) dari `app/Config/Akademik.php`.
- **Mahasiswa:** Ringkasan studi (IPK, SKS dinilai, jadwal periode aktif), **Pengisian KRS** dengan validasi batas maksimal **24 SKS**, pengecekan kuota kelas penuh, dan pencegahan mata kuliah duplikat, serta **Kartu Hasil Studi (KHS)** lengkap dengan perhitungan IPS/IPK otomatis dan halaman cetak (`@media print`).

### Akun Uji Coba (Seeder)
- **Admin:** `admin` / `admin123`
- **Dosen:** `dosen1` / `dosen123` atau `dosen2` / `dosen123`
- **Mahasiswa:** `5025231011` / `5025231011`

### Dokumentasi SIAKAD

#### Halaman Masuk SIAKAD
![Halaman login SIAKAD](Images/a01-siakad-login.png)

#### Dashboard Admin SIAKAD (KPI, Grafik Nilai & Peringkat IPK)
![Dashboard admin SIAKAD](Images/a02-siakad-admin-dashboard.png)

#### Halaman Input Nilai Dosen (Konversi Otomatis)
![Input nilai dosen SIAKAD](Images/a03-siakad-dosen-nilai.png)

#### Halaman Pengisian KRS Mahasiswa
![Pengisian KRS mahasiswa](Images/a04-siakad-mahasiswa-krs.png)

#### Halaman Kartu Hasil Studi (KHS) Mahasiswa
![Kartu Hasil Studi KHS mahasiswa](Images/a05-siakad-mahasiswa-khs.png)

#### Versi Cetak KHS & Transkrip Sementara (`@media print`)
![Versi cetak KHS mahasiswa](Images/a06-siakad-cetak-khs.png)

---

## 3. Task 3 — KopiLoka (Toko Online Kopi Nusantara & Alat Seduh)

**KopiLoka** adalah aplikasi e-commerce roastery kopi Nusantara dengan 10 varian produk (Single Origin, House Blend, Siap Minum, dan Alat Seduh) serta tata letak 3 kolom untuk etalase maupun panel admin.

### Fitur Utama
- **Etalase & Pemilih Metode Seduh:** Katalog dengan pencarian, filter kategori, filter level sangrai (`Light`, `Medium`, `Dark`, `Non-Kopi`), urutan harga, pagination, dan *Brew Matcher* di panel kanan untuk memilih kopi sesuai alat seduh (`V60`, `Tubruk/French Press`, `Espresso`, `Alat Barista`).
- **Opsi Gilingan, Favorit, & Ulasan Pembeli:** Pembeli dapat memilih **Grind Size** (`Biji Utuh`, `Giling Kasar`, `Giling Sedang`, `Giling Halus`) saat memasukkan ke keranjang, menyimpan kopi ke **Daftar Favorit (`/favorit`)**, serta menulis **rating & ulasan** di halaman detail produk.
- **Keranjang & Checkout Transaksional:** Session keranjang hanya menyimpan ID, jumlah, dan gilingan, sedangkan harga dan stok selalu dibaca ulang dari database. Ongkir flat `Rp 18.000` (gratis mulai `Rp 200.000`). Checkout berjalan dalam transaksi database dengan pengurangan stok bersyarat (`WHERE stok >= qty`) agar stok tidak pernah minus.
- **Panel Admin Roastery:** Dashboard 3 kolom berisi metrik favorit/produk/pesanan, daftar pelanggan baru, progres omzet/verifikasi/stok menipis, CRUD kategori & produk (+ upload foto), pengelolaan ulasan, serta pembaruan status pesanan mengikuti alur ketat (`menunggu_pembayaran -> menunggu_verifikasi -> diproses -> dikirim -> selesai / dibatalkan`, pembatalan otomatis mengembalikan stok) dan pencatatan nomor resi.

### Akun Uji Coba (Seeder)
- **Admin:** `admin` / `admin123`
- **Pembeli:** `pembeli` / `pembeli123`

### Dokumentasi KopiLoka

#### Beranda Etalase KopiLoka (3-Kolom & Pemilih Alat Seduh)
![Beranda etalase KopiLoka](Images/k01-kopiloka-beranda.png)

#### Detail Produk Kopi (Pilih Gilingan, Favorit & Ulasan Pembeli)
![Detail produk KopiLoka](Images/k02-kopiloka-detail.png)

#### Dashboard Admin KopiLoka (Performa & Progres Toko)
![Dashboard admin KopiLoka](Images/k03-kopiloka-admin-dashboard.png)

#### Katalog KopiLoka (Filter Kategori, Level Roast & Urut Harga)
![Katalog KopiLoka](Images/k04-kopiloka-katalog.png)

#### Keranjang Belanja (Pilihan Gilingan & Perhitungan Ongkir)
![Keranjang belanja KopiLoka](Images/k05-kopiloka-keranjang.png)

---

## Cara Menjalankan Lokal

1. Pastikan **MySQL** di Laragon aktif dan buat 3 database: `pbkk_servisin`, `pbkk_siakad`, `pbkk_kopiloka`.
2. Di masing-masing folder (`servisin`, `siakad`, `kopiloka`), jalankan:
   ```powershell
   composer install
   php spark migrate
   php spark db:seed ServisinSeeder   # atau SiakadSeeder / KopilokaSeeder
   ```
3. Jalankan ketiga server PHP pada port terpisah dari root folder `PBKK D`:
   ```powershell
   php -S localhost:8081 -t "Meet 9\servisin\public"
   php -S localhost:8082 -t "Meet 9\siakad\public"
   php -S localhost:8083 -t "Meet 9\kopiloka\public"
   ```
