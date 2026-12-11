# Meet 13 - Pengenalan Laravel

**Hello World, Route, Controller, dan View**

| Identitas | Keterangan |
| --- | --- |
| Nama | Leyan Harits R W |
| NRP | 5025231288 |
| Kelas | PBKK D |
| Framework | Laravel 12.77.0 |
| Lingkungan pengujian | PHP 8.3.16 dan Composer 2.10.2 pada Windows |

## Deskripsi tugas

Latihan ini memperkenalkan pembuatan halaman sederhana dengan Laravel. Aplikasi menampilkan Hello World, respons teks langsung dari route, halaman yang dipanggil melalui controller, serta nama dari parameter URL. Tampilan menggunakan HTML dasar tanpa stylesheet tambahan agar hasil setiap bagian mudah diamati.

## Kesesuaian dengan latihan

| Materi | Hasil implementasi |
| --- | --- |
| Project Laravel | Aplikasi mandiri dalam direktori `ruang-belajar` |
| Hello World | `/` menampilkan view `hello.blade.php` |
| Route langsung | `/pesan` mengembalikan string dari closure |
| Controller dan view | `/salam` memanggil `BelajarController::salam()` |
| Data ke view | `/sapa/Harits` mengirim nama dari URL ke Blade |

## Struktur berkas

Struktur berikut menampilkan berkas yang berkaitan langsung dengan latihan. Direktori lain merupakan kerangka standar Laravel.

```text
Meet 13/
|-- README.md
|-- .gitignore
|-- Images/
|-- docs/
|   |-- capture.mjs
|   |-- hasil-test.txt
|   `-- daftar-route.txt
`-- ruang-belajar/
    |-- app/Http/Controllers/BelajarController.php
    |-- resources/views/
    |   |-- hello.blade.php
    |   `-- belajar/
    |       |-- salam.blade.php
    |       `-- sapa.blade.php
    |-- routes/web.php
    |-- tests/Feature/BelajarTest.php
    |-- .env.example
    |-- .gitignore
    |-- artisan
    |-- composer.json
    `-- composer.lock
```

## Menjalankan aplikasi

Diperlukan PHP yang memenuhi kebutuhan dependensi dan Composer. Versi yang diuji tercantum pada tabel identitas. Dari root repository, jalankan:

```powershell
cd 'Meet 13/ruang-belajar'
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8087
```

Salin `.env.example` hanya saat instalasi pertama. Jika `.env` sudah tersedia, gunakan konfigurasi lokal yang ada. Buka **http://localhost:8087**. Hentikan server menggunakan `Ctrl+C`.

Session dan cache memakai driver `file`. Halaman latihan tidak mengakses database sehingga tidak membutuhkan MySQL atau migrasi. CSS frontend dan Node.js juga tidak diperlukan untuk menjalankan aplikasi. Laravel 12 digunakan karena sesuai dengan PHP 8.3 lokal; versi dependensi direkam dalam `composer.lock`.

## 1. View Hello World

File `resources/views/hello.blade.php` berisi dokumen HTML sederhana. Isi utama pada bagian body:

```html
<h1>Hello World!</h1>
```

Route berikut langsung menampilkan view tersebut:

```php
Route::view('/', 'hello')->name('hello');
```

![Halaman Hello World](Images/01-hello-world.png)

## 2. Respons langsung dari route

Pada `routes/web.php`, closure mengembalikan string sebagai isi respons:

```php
Route::get('/pesan', function () {
    return 'Selamat belajar Laravel!';
})->name('pesan');
```

Saat membuka `/pesan`, browser menampilkan tulisan **Selamat belajar Laravel!**. Route ini tidak memanggil controller atau template view. Laravel membentuk respons dari string; aplikasi tidak menetapkan header `text/plain` secara khusus.

![Respons route berupa string](Images/02-route-teks.png)

## 3. Route menuju controller dan view

Route `/salam` diarahkan ke method pada controller:

```php
Route::get('/salam', [BelajarController::class, 'salam'])->name('salam');
```

File `app/Http/Controllers/BelajarController.php` memuat:

```php
public function salam(): View
{
    return view('belajar.salam');
}
```

Nama view `belajar.salam` menunjuk `resources/views/belajar/salam.blade.php`. View tersebut memiliki dokumen HTML lengkap dengan isi body berikut:

```html
<p>Selamat datang di latihan Laravel saya.</p>
```

![View dari controller](Images/03-controller-view.png)

## 4. Mengirim parameter URL ke view

Route berikut menerima satu parameter nama yang wajib diisi:

```php
Route::get('/sapa/{nama}', [BelajarController::class, 'sapa'])->name('sapa');
```

Controller meneruskan parameter tersebut ke view:

```php
public function sapa(string $nama): View
{
    return view('belajar.sapa', ['nama' => $nama]);
}
```

Pada `resources/views/belajar/sapa.blade.php`, data ditampilkan melalui Blade:

```blade
<h1>Halo, {{ $nama }}!</h1>
```

Alamat `/sapa/Harits` menampilkan **Halo, Harits!**. Ganti segmen terakhir URL untuk mencoba nama lain, misalnya `/sapa/Leyan%20Harits`. Parameter ini menerima satu segmen; garis miring memisahkan segmen URL.

![Parameter nama ditampilkan di view](Images/04-parameter-nama.png)

## Alur program

```text
GET /              -> Route::view            -> hello.blade.php
GET /pesan         -> closure                -> string respons
GET /salam         -> controller salam()     -> belajar/salam.blade.php
GET /sapa/Harits    -> controller sapa(nama)  -> belajar/sapa.blade.php
```

Router menentukan penanganan URL. Controller memilih view dan menyiapkan data. View membentuk HTML yang diterima browser. Model belum digunakan dalam latihan ini.

## Escaping pada Blade

Sintaks `{{ $nama }}` meng-escape isi variabel sebelum menampilkannya dalam HTML. Parameter `<img src=x onerror=alert(1)>` ditampilkan sebagai tulisan sehingga tidak membentuk elemen gambar. Aplikasi tidak memakai sintaks HTML mentah untuk input dari URL.

![Input HTML ditampilkan sebagai teks](Images/05-escaping.png)

## Pengujian

Dari direktori aplikasi:

```powershell
php artisan test --no-ansi
php artisan route:list --except-vendor --no-ansi
```

Delapan feature test tugas memeriksa Hello World, isi respons closure, view dari controller, nama dari URL, nama berspasi, escaping HTML, URL yang tidak ditemukan, dan method yang tidak sesuai. Dua test lain merupakan bawaan Laravel. URL `/sapa` tanpa nama dan URL yang tidak terdaftar menghasilkan 404 bawaan framework. POST ke `/salam` menghasilkan 405.

Keluaran pengujian aktual tersedia pada [hasil-test.txt](docs/hasil-test.txt). Daftar empat route dapat diperiksa pada [daftar-route.txt](docs/daftar-route.txt). Screenshot diambil dari aplikasi berjalan menggunakan Chrome headless lokal, bukan mockup. Skrip opsional tersedia pada [capture.mjs](docs/capture.mjs); memerlukan Node.js yang menyediakan `fetch` dan `WebSocket`, serta Chrome lokal. Jalankan dari root repo ketika server port 8087 hidup:

```powershell
node 'Meet 13/docs/capture.mjs'
```

## Gitignore

Aturan Git disediakan pada tingkat tugas dan aplikasi. `.env`, variasi environment lokal, `vendor/`, `node_modules/`, database SQLite lokal, cache, log, serta hasil build tidak disertakan ke repository. `.env.example`, `composer.lock`, source code, pengujian, dokumentasi, dan screenshot tetap disertakan.

Pemeriksaan dari root repository:

```powershell
git check-ignore -v -- 'Meet 13/ruang-belajar/.env' 'Meet 13/ruang-belajar/vendor/autoload.php'
```

Jika muncul kesalahan APP_KEY, jalankan `php artisan key:generate`. Jika konfigurasi lama masih terbaca, jalankan `php artisan config:clear`. Jika `vendor/autoload.php` tidak ditemukan, jalankan `composer install` pada direktori aplikasi.

## Referensi

- [Laravel 12: Routing](https://laravel.com/docs/12.x/routing)
- [Laravel 12: Controllers](https://laravel.com/docs/12.x/controllers)
- [Laravel 12: Views](https://laravel.com/docs/12.x/views)
- [Laravel 12: Blade](https://laravel.com/docs/12.x/blade)

Kerangka aplikasi menggunakan distribusi resmi Laravel dengan lisensi MIT. Isi sapaan, penamaan controller dan route, serta dokumentasi latihan disusun untuk tugas ini.
