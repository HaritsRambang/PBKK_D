# Panduan menjalankan ShopEase

Siapkan PHP 8.2+ dengan ekstensi `intl`, `mbstring`, `mysqli`, dan `fileinfo`, Composer, serta MySQL/MariaDB. Arahkan server web ke folder `public`.

```powershell
composer install
Copy-Item .env.example .env
```

Sesuaikan koneksi di `.env`. Contoh memakai host `127.0.0.1`, database `pbkk_shopease10`, user `root`, password kosong, dan port database `3306`. `.env` tidak disertakan dalam Git.

**Pilihan A — migration dan seeder:** buat database kosong melalui phpMyAdmin atau SQL berikut.

```sql
CREATE DATABASE pbkk_shopease10 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```powershell
php spark migrate
php spark db:seed Meet10Seeder
php spark serve --port 8084
```

Seeder menolak database yang sudah berisi pengguna untuk mencegah data ganda. Data awal terdiri dari empat akun, empat kategori, dua belas produk aktif, satu produk arsip nonaktif, satu alamat, satu transaksi selesai, satu ulasan, dan satu jejak status.

**Pilihan B — impor SQL:** buat database kosong, lalu impor `database/pbkk_shopease10.sql` melalui phpMyAdmin. Jangan menjalankan seeder lagi. Ekspor ini berisi data awal sebelum pengujian HTTP.

```powershell
cmd /c "mysql -u root pbkk_shopease10 < database\pbkk_shopease10.sql"
php spark serve --port 8084
```

Gunakan `spark serve` agar URL gambar bukti privat diteruskan melalui router bawaan. Jika PHP belum ada di PATH, `powershell -ExecutionPolicy Bypass -File .\start.ps1` akan mencoba PHP Laragon lokal. Skrip hanya menjalankan server; database harus sudah disiapkan.

## Akun demo

| Peran | Username | Password |
| --- | --- | --- |
| Admin | admin | admin123 |
| Operator | operator | operator123 |
| Pembeli | pembeli | pembeli123 |
| Pembeli kedua | rani | rani123 |
