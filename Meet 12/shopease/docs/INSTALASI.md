# Instalasi ShopEase Meet 12

Siapkan Composer serta PHP 8.2 atau lebih baru, CodeIgniter 4, ekstensi intl, mbstring dan mysqli, serta MySQL.

Dari folder aplikasi:

```powershell
composer install
Copy-Item .env.example .env
```

Buat basis data MySQL `pbkk_shopease12` dan sesuaikan kredensialnya di `.env`. Lalu jalankan:

```powershell
php spark migrate
php spark db:seed Meet11Seeder
php spark serve --port 8086
```

Seeder hanya dijalankan pada basis data kosong. Untuk basis data ShopEase lama yang sudah berisi akun, jalankan migrasi saja. Akun lama tanpa email tetap masuk menggunakan username. Gunakan database terpisah untuk menjalankan versi Meet 12 bersama versi sebelumnya.

Buka http://localhost:8086. Gunakan akun berikut pada basis data demo lokal.

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Admin | admin@shopease.test | admin123 |
| Operator | operator@shopease.test | operator123 |
| Pembeli | pembeli@shopease.test | pembeli123 |
| Pembeli | rani@shopease.test | rani123 |
