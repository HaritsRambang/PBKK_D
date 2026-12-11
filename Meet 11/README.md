# ShopEase — Meet 11 Authentication System

| Identitas | Keterangan |
| --- | --- |
| Nama | Leyan Harits R W |
| NRP | 5025231288 |
| Kelas | PBKK D |
| Framework | CodeIgniter 4.7.6 |
| Lingkungan uji | PHP 8.3.16 dan MySQLi |

[Instalasi dan akun demo](shopease/docs/INSTALASI.md) · [Hasil pengujian](shopease/docs/PENGUJIAN.md) · [Dokumentasi fitur toko Meet 10](../Meet%2010/README.md)

[Model data](#3-model-data-dan-migration) · [Registrasi](#4-registrasi-pembeli) · [Login dan logout](#5-login-dan-logout) · [Pembatasan akses](#6-pembatasan-akses) · [Keamanan akun](#7-keamanan-akun)

## 1. Cakupan Meet 11

ShopEase adalah toko daring untuk perlengkapan belajar dan meja kerja. Versi Meet 11 memperluas autentikasi dari Meet 10 dengan login berbasis email, konfirmasi kata sandi saat registrasi, pemeriksaan status akun, dan halaman keamanan akun. Pembeli, admin, dan operator punya rute serta tujuan login sesuai perannya.

| Peran | Aktivitas utama | Tujuan setelah login |
| --- | --- | --- |
| Pembeli | Katalog, favorit, keranjang, checkout, pembayaran, dan riwayat pesanan | `/katalog` atau halaman yang diminta sebelum login, misalnya `/keranjang` |
| Admin | Dashboard, produk, kategori, pelanggan, ulasan, pembayaran, dan laporan | `/admin/dashboard` |
| Operator | Melihat antrean pesanan dan mengelola pengiriman | `/admin/dashboard` meneruskan ke `/admin/pesanan?status=diproses` |

## 2. Menjalankan aplikasi

Dari root repositori di PowerShell, jalankan perintah berikut. Buat database MySQL `pbkk_shopease11` dan sesuaikan kredensial di `.env` sebelum menjalankan migration.

```powershell
cd "Meet 11/shopease"
composer install
Copy-Item .env.example .env
php spark migrate
php spark db:seed Meet11Seeder
php spark serve --port 8085
```

Buka `http://localhost:8085`. Jalankan seeder hanya pada database kosong. Database yang sudah berisi akun ShopEase cukup menjalankan migration. Akun lama yang belum memiliki email tetap bisa masuk dengan username.

## 3. Model data dan migration

| Kolom tabel `users` | Tipe atau aturan | Kegunaan |
| --- | --- | --- |
| `id` | `INT UNSIGNED`, primary key | Identitas akun dan relasi kepemilikan |
| `nama`, `username` | `VARCHAR(100)`, `VARCHAR(50)` | Nama tampilan dan username unik |
| `email` | `VARCHAR(150)`, unik, dapat `NULL` | Identitas login akun baru. Nilai `NULL` tersedia bagi akun lama. |
| `no_hp` | `VARCHAR(20)`, opsional | Nomor telepon |
| `password` | `VARCHAR(255)` | Hash kata sandi dari `password_hash()` |
| `role` | `admin`, `operator`, atau `pembeli` | Hak akses |
| `is_active` | `TINYINT`, bawaan `1` | Akun aktif dapat masuk dan memakai sesi |
| `auth_version` | `INT UNSIGNED`, bawaan `1` | Versi autentikasi untuk membatalkan sesi lama |
| `created_at`, `updated_at` | `DATETIME` | Waktu pembuatan dan perubahan akun |

[Migration Meet 11](shopease/app/Database/Migrations/2026-12-11-000006_AddAccountAuthentication.php) menambahkan email, status akun, dan versi autentikasi. [UserModel](shopease/app/Models/UserModel.php) mencari akun aktif dan memperbarui hash serta versi sesi saat kata sandi diganti. Foreign key pada `orders` dan `addresses` menghubungkan data pesanan dan alamat ke `users.id`.

## 4. Registrasi pembeli

`GET /register` menampilkan formulir. `POST /register` memvalidasi input dan menyimpan akun. Email dinormalkan ke huruf kecil sebelum diperiksa. Validasi dan indeks unik database menjaga agar email dan username tidak didaftarkan dua kali. Kata sandi minimal delapan karakter, dibatasi 72 byte, dan harus cocok dengan konfirmasi. Pada registrasi yang ditolak, isian profil ditampilkan kembali, sementara kolom kata sandi dikosongkan.

![Form registrasi dengan kolom email dan konfirmasi kata sandi](Images/02-registrasi.png)

*Gambar 1. Formulir membuat akun pembeli. Nomor telepon opsional.*

![Registrasi ditolak karena email duplikat](Images/03-email-duplikat.png)

*Gambar 2. Email demo yang sudah terdaftar ditolak. Nama, username, dan email yang dikirim tetap terlihat.*

![Registrasi ditolak karena konfirmasi kata sandi berbeda](Images/08-konfirmasi-tidak-cocok.png)

*Gambar 3. Server menolak konfirmasi kata sandi yang berbeda.*

![Pesan akun berhasil dibuat pada halaman login](Images/09-registrasi-berhasil.png)

*Gambar 4. Registrasi berhasil. Pengguna diarahkan ke login dan dapat masuk dengan akun pembeli barunya.*

## 5. Login dan logout

`POST /login` mencari akun aktif dengan email. Username tetap diterima untuk akun lama yang belum memiliki email. `password_verify()` memeriksa hash, lalu ID sesi diperbarui jika autentikasi berhasil. Sesi menyimpan `user_id`, `nama`, `username`, `email`, `role`, dan `auth_version`.

![Halaman login ShopEase](Images/01-login-email.png)

*Gambar 5. Formulir masuk untuk ketiga peran.*

![Pesan login gagal dengan kata sandi yang salah](Images/07-login-gagal.png)

*Gambar 6. Kredensial salah menghasilkan pesan umum. Pesan yang sama juga dipakai untuk identitas yang tidak ditemukan dan akun nonaktif.*

Tombol **Keluar** mengirim `POST /logout` dengan token CSRF dan mengakhiri sesi aktif.

![Halaman login setelah pengguna keluar lalu membuka halaman akun](Images/11-akses-setelah-logout.png)

*Gambar 7. Setelah keluar, halaman akun kembali meminta autentikasi.*

## 6. Pembatasan akses

| Pemeriksaan | Perilaku |
| --- | --- |
| `GuestFilter` | Menjaga rute login dan registrasi untuk tamu. Pengguna yang sudah masuk diarahkan sesuai peran. |
| `AuthFilter` | Mengarahkan tamu yang membuka rute terlindungi ke login. Untuk permintaan GET, lokasi asal dapat disimpan untuk pengalihan setelah login. |
| `RoleFilter` | Mengembalikan HTTP 403 ketika peran akun tidak berhak mengakses rute. |
| `AccountSessionFilter` | Memeriksa status akun, versi autentikasi, dan peran terkini dari database. |

![Tamu diminta login saat membuka keranjang](Images/04-tamu-diarahkan-login.png)

*Gambar 8. Tamu yang membuka `/keranjang` dialihkan ke `/login`.*

![Pembeli kembali ke keranjang setelah login](Images/10-pembeli-kembali-ke-keranjang.png)

*Gambar 9. Pembeli kembali ke keranjang setelah login berhasil.*

![HTTP 403 pada pembeli yang membuka pengelolaan produk](Images/06-pembeli-ditolak.png)

*Gambar 10. Akun pembeli yang membuka `/admin/produk` mendapat HTTP 403.*

![Dashboard ShopEase setelah admin login](Images/12-akses-admin.png)

*Gambar 11. Admin diarahkan ke dashboard dengan menu pengelolaan toko.*

![Antrean pesanan diproses setelah operator login](Images/13-akses-operator.png)

*Gambar 12. Operator diarahkan ke antrean pesanan berstatus Diproses. Isi antrean mengikuti data demo saat tangkapan layar diambil.*

## 7. Keamanan akun

`GET /akun` menampilkan identitas dan peran pengguna yang sedang masuk. `POST /akun/password` meminta kata sandi lama, kata sandi baru, dan konfirmasi. Jika pembaruan berhasil, aplikasi menaikkan `auth_version` dan mengakhiri sesi saat ini. Sesi lama pada browser lain ditolak pada permintaan berikutnya karena versinya sudah berbeda.

![Halaman keamanan akun dan form ubah kata sandi](Images/05-keamanan-akun.png)

*Gambar 13. Formulir ubah kata sandi pada akun pembeli yang sedang masuk.*

## 8. Ringkasan rute

| Metode | Rute | Handler | Akses |
| --- | --- | --- | --- |
| GET / POST | `/register` | `Auth::register` / `Auth::attemptRegister` | Tamu |
| GET / POST | `/login` | `Auth::login` / `Auth::attemptLogin` | Tamu |
| POST | `/logout` | `Auth::logout` | Akun aktif |
| GET | `/akun` | `Akun::index` | Akun aktif |
| POST | `/akun/password` | `Akun::password` | Akun aktif |
| GET | `/keranjang` | `Cart::index` | Pembeli |
| GET | `/admin/dashboard` | `Admin\Dashboard::index` | Admin, operator |
| GET | `/admin/pesanan` | `Admin\Pesanan::index` | Admin, operator |
| GET | `/admin/produk` | `Admin\Produk::index` | Admin |

Seluruh pengiriman form POST di atas dilindungi CSRF. Rute selengkapnya ada di [Routes.php](shopease/app/Config/Routes.php).

## 9. Data awal dan pengujian

[Meet11Seeder](shopease/app/Database/Seeds/Meet11Seeder.php) membuat satu admin, satu operator, dua pembeli, empat kategori, 13 produk (12 aktif), satu alamat, dan satu transaksi contoh. Tabel akun demo ada di [panduan instalasi](shopease/docs/INSTALASI.md).

Tes autentikasi memeriksa registrasi, login tiga peran, akun nonaktif, kompatibilitas akun lama, akses lintas peran, logout, dan pembatalan sesi saat kata sandi diganti. Regresi toko mencatat **61 pemeriksaan lulus**. Status akun nonaktif diuji melalui database karena versi ini belum menyediakan tombol untuk menonaktifkan akun dari dashboard.

[Skenario dan perintah pengujian](shopease/docs/PENGUJIAN.md) · [Output tes regresi](shopease/docs/hasil-http.txt)
