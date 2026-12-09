**Nama:** Leyan Harits Rambang Wicaksana<br>
**NRP:** 5025231288<br>
**Kelas:** PBKK D

---

<div align="center">
  <img src="docs/tiketin-overview.svg" alt="TIKETIN — ruang untuk cerita" width="100%">

  <p><strong>Temukan ruang. Bawa pulang cerita.</strong></p>
  <p>Aplikasi pemesanan tiket acara berbasis CodeIgniter 4 · PHP · MySQL</p>

  <p>
    <img alt="PHP 8.2+" src="https://img.shields.io/badge/PHP-8.2%2B-61745b?style=flat-square">
    <img alt="CodeIgniter 4" src="https://img.shields.io/badge/CodeIgniter-4-e47e61?style=flat-square">
    <img alt="MySQL" src="https://img.shields.io/badge/MySQL-8%20%2F%20MariaDB-172720?style=flat-square">
    <img alt="Status" src="https://img.shields.io/badge/status-classroom%20MVP-d3ef74?style=flat-square">
  </p>
</div>

TIKETIN adalah MVP web untuk menemukan acara lokal, memesan tiket, mencatat konfirmasi transfer, menerbitkan QR e-ticket setelah pembayaran diverifikasi, dan melakukan check-in satu kali. Antarmukanya memakai arah visual editorial yang dirancang khusus untuk proyek ini.

## Bentuk implementasi

TIKETIN dibuat sebagai **aplikasi web client-server** yang digunakan melalui browser, bukan aplikasi mobile native. Backend memakai PHP dengan CodeIgniter 4, pola MVC, dan database MySQL/MariaDB; antarmuka menggunakan HTML, CSS, dan JavaScript. Pengguna dapat mencari acara, memesan tiket, mengirim konfirmasi pembayaran simulasi, lalu menggunakan e-ticket QR untuk check-in setelah pembayaran diverifikasi admin.

> **Cakupan demo:** pembayaran masih dikonfirmasi manual—tidak ada transaksi bank sungguhan atau payment gateway. Beberapa kebutuhan lanjutan seperti PDF, email, kamera scanner, dan ekspor laporan belum termasuk MVP.

## Tangkapan layar aplikasi

Berikut tampilan aplikasi yang dijalankan secara lokal, termasuk halaman publik dan dashboard admin.

<table>
  <tr>
    <th>Homepage</th>
    <th>Katalog acara</th>
  </tr>
  <tr>
    <td><img src="docs/screenshots/homepage.png" alt="Homepage TIKETIN dengan pencarian dan acara pilihan" width="420"></td>
    <td><img src="docs/screenshots/event-catalog.jpg" alt="Katalog acara TIKETIN dengan pencarian dan daftar acara" width="420"></td>
  </tr>
  <tr>
    <th>Detail acara</th>
    <th>Dashboard admin</th>
  </tr>
  <tr>
    <td><img src="docs/screenshots/event-detail.jpg" alt="Detail acara dengan jadwal, lokasi, dan kategori tiket" width="420"></td>
    <td><img src="docs/screenshots/admin-dashboard.jpg" alt="Dashboard admin dengan ringkasan acara dan booking" width="420"></td>
  </tr>
</table>

## Gambaran alur

![Alur booking: pilih acara, tahan stok, konfirmasi pembayaran, terbitkan QR, check-in](docs/booking-flow.svg)

1. Customer menjelajahi acara dan memilih kategori serta jumlah tiket.
2. Sistem membuat booking, menyimpan snapshot harga, dan menahan stok selama 15 menit di dalam transaksi database.
3. Customer mengisi catatan transfer. Admin memeriksa dan menyetujui pembayaran secara manual.
4. Sistem memindahkan stok reservasi ke penjualan dan menerbitkan kode serta token QR unik.
5. Petugas yang ditugaskan ke acara memvalidasi token; tiket hanya bisa digunakan sekali.
6. Booking yang tidak dibayar bisa ditutup dengan perintah kedaluwarsa agar stoknya kembali tersedia.

## Fitur MVP

| Area | Fitur |
| --- | --- |
| Akun & akses | Registrasi customer, login/logout, password hashing, status akun aktif, pembatasan akses berdasar role |
| Katalog | Homepage, daftar acara, pencarian nama/kategori/tempat, detail jadwal dan lokasi |
| Penyelenggara | Admin dan organizer membuat acara serta kategori tiket; organizer hanya mengelola acaranya sendiri |
| Booking | Validasi kuota, batas jumlah, kode unik, snapshot harga, biaya layanan, reservasi 15 menit |
| Pembayaran | Catatan transfer customer dan verifikasi admin; perubahan status dan terbitnya tiket dalam transaksi |
| E-ticket | Satu tiket per kuantitas pesanan, kode unik, token QR acak, QR SVG yang dibuat lokal |
| Check-in | Officer yang ditugaskan atau admin dapat check-in; token tidak dapat digunakan ulang |
| Admin | Ringkasan acara, booking, pembayaran selesai, pendapatan, dan daftar verifikasi |
| Kedaluwarsa | CLI untuk menutup booking yang lewat tenggat dan melepas reservasi stok |

## Hak akses

| Role | Bisa melakukan |
| --- | --- |
| Customer | Cari acara, booking, mengirim catatan pembayaran, melihat booking dan e-ticket sendiri |
| Organizer | Membuat acara dan kategori tiket; hanya mengakses acara miliknya |
| Ticket officer | Check-in tiket untuk acara yang ditugaskan |
| Admin | Ringkasan, semua acara/booking, verifikasi pembayaran, dan check-in |

## Visual & model data

![Relasi data MVP TIKETIN](docs/data-model.svg)

Skema memuat 11 tabel: `roles`, `users`, `event_categories`, `events`, `ticket_categories`, `bookings`, `booking_items`, `payments`, `e_tickets`, `check_ins`, dan `event_officers`. Foreign key, unique code/token, indeks status/relasi, snapshot harga, serta transaksi untuk perubahan stok mendukung konsistensi alur.

## Teknologi

- **Backend:** PHP 8.2+ dan CodeIgniter 4
- **Database:** MySQL 8 atau MariaDB
- **UI:** PHP Views, CSS responsif, JavaScript browser, SVG
- **QR:** `chillerlan/php-qrcode` (render SVG di server)
- **Testing:** PHPUnit

## Menjalankan secara lokal

### Prasyarat

- PHP 8.2+ dengan ekstensi `intl`, `mbstring`, `mysqli`, dan `pdo_mysql`
- Composer
- MySQL 8 atau MariaDB

### Instalasi

Jalankan perintah dari folder `Quiz/Ticketin`:

```powershell
Copy-Item env .env
```

Buat database kosong bernama `tiketin`, lalu sesuaikan pengaturan koneksi di `.env`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8081/'
app.indexPage = ''
database.default.hostname = 127.0.0.1
database.default.database = tiketin
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Kemudian pasang dependency dan isi database dengan migrasi serta data contoh:

```powershell
composer install
php spark migrate
php spark db:seed TicketinSeeder
php spark serve --port 8081
```

Buka `http://localhost:8081`. Arahkan web server produksi ke folder `public/`; jangan publikasikan `.env`.

### Akun demo

Semua akun seed menggunakan kata sandi `Tiketin123!`.

| Role | Email |
| --- | --- |
| Admin | `admin@tiketin.test` |
| Organizer | `organizer@tiketin.test` |
| Ticket officer | `officer@tiketin.test` |
| Customer | `customer@tiketin.test` |

Akun dan kata sandi ini hanya untuk database lokal demo. Ganti atau hapus sebelum deployment.

## Demo cepat

1. Masuk sebagai customer, buka **Jelajahi**, pilih acara, lalu pesan tiket.
2. Di rincian booking, isi catatan transfer demo untuk mengirim pembayaran ke antrean verifikasi.
3. Keluar, masuk sebagai admin, buka **Verifikasi**, dan setujui booking demo.
4. Masuk kembali sebagai customer dan buka **Tiket saya**. QR code muncul setelah status pembayaran menjadi `paid`.
5. Masuk sebagai officer, buka **Check-in**, dan masukkan token QR yang dibaca aplikasi kamera atau pembaca QR. Penggunaan ulang akan ditolak.

Pembayaran hanyalah simulasi alur. Jangan transfer uang sungguhan ke informasi rekening demo yang ditampilkan.

## Menutup booking kedaluwarsa

Perintah berikut memproses maksimal 100 booking yang melewati batas waktu per eksekusi, mengubah status booking/pembayaran, dan mengembalikan stok reservasi:

```powershell
php spark ticketin:expire-bookings
```

Untuk demo, jalankan perintah secara manual setelah membuat booking. Pada server, jadwalkan perintah secara berkala menggunakan Task Scheduler/cron setelah lingkungan operasional siap.

## Rute utama

| Method | Path | Kegunaan |
| --- | --- | --- |
| GET | `/` | Homepage dan acara pilihan |
| GET | `/events` | Katalog dan pencarian acara |
| GET | `/events/{slug}` | Detail acara dan pilihan tiket |
| GET/POST | `/login`, `/register` | Masuk dan registrasi |
| GET/POST | `/customer/bookings` | Riwayat dan booking customer |
| GET | `/customer/tickets` | Daftar e-ticket customer |
| GET/POST | `/admin/events` | Daftar dan pembuatan acara admin |
| GET | `/admin/bookings` | Antrean verifikasi pembayaran |
| GET/POST | `/organizer/events` | Pengelolaan acara oleh organizer |
| GET/POST | `/officer/check-in` | Validasi dan check-in tiket |

Route menerapkan filter autentikasi/role dan form mengaktifkan proteksi CSRF. Detail booking dan tiket juga dibatasi ke pemilik akun.

## Struktur penting

```text
app/
├── Commands/       # tugas booking kedaluwarsa
├── Config/         # route, filter, dan konfigurasi CI4
├── Controllers/    # auth, katalog, booking, admin, dan check-in
├── Database/
│   ├── Migrations/ # skema relasional
│   └── Seeds/      # akun demo dan acara contoh
├── Filters/        # autentikasi dan role
├── Services/       # stok/booking, pembayaran, dan check-in
└── Views/          # halaman customer dan management
docs/               # ilustrasi orisinal untuk diagram dan dokumentasi
public/assets/      # stylesheet aplikasi
tests/              # tes PHPUnit
```

## Pengujian

```powershell
vendor/bin/phpunit --no-coverage
php spark routes
```

Tes unit mencakup perhitungan total dan validasi jumlah. Alur web lokal juga sudah diuji: booking dua tiket, pengiriman catatan pembayaran, persetujuan admin, penerbitan QR, check-in sukses, dan penolakan scan ulang. Migration dan seeder telah berhasil dijalankan terhadap MySQL lokal.

## Batas MVP & pengembangan berikutnya

- Integrasi payment gateway resmi, validasi signature webhook, idempotency callback, dan proses refund.
- Isian identitas berbeda untuk setiap peserta dalam booking multi-tiket.
- Upload poster dengan validasi MIME dan penyimpanan aman.
- Pemindaian kamera langsung dalam aplikasi, email, unduh PDF, ekspor Excel, dan laporan lengkap.
- Pengelolaan pengguna/role dan kategori acara dari dashboard.
- Dashboard organizer yang terpisah serta UAT, backup, monitoring, dan konfigurasi HTTPS produksi.

## Atribusi & orisinalitas

Kebutuhan fitur disusun dari PRD TIKETIN yang diberikan untuk latihan PBKK. Implementasi, struktur kode, skema MVP, tata letak, palet visual, dan ilustrasi dalam proyek ini dibuat tersendiri; repository publik yang ditunjukkan hanya dibaca sebagai bahan konteks, bukan sebagai source untuk disalin.

---

Dibuat untuk latihan framework PBKK · CodeIgniter 4
