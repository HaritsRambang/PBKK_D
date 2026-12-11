# ShopEase — Meet 12

**CRUD, Pemesanan, dan Pengiriman**

Leyan Harits R W · 5025231288 · PBKK D

[Instalasi dan akun demo](shopease/docs/INSTALASI.md) · [Pengujian](shopease/docs/PENGUJIAN.md) · [Autentikasi Meet 11](../Meet%2011/README.md)

## 1. Cakupan latihan

ShopEase adalah toko perlengkapan belajar dan meja kerja. Meet 12 melanjutkan aplikasi CodeIgniter 4 dari Meet 11. Admin mengelola kategori dan produk, pembeli memesan dan mengunggah bukti transfer, lalu admin memverifikasi pembayaran dan operator menangani pengiriman.

Versi ini menambahkan **filter produk aktif dan nonaktif**, **form tindakan yang mengikuti tahap pesanan**, serta **waktu pengiriman dan penyelesaian** pada detail pesanan. Jalankan aplikasi dari folder `shopease` dengan database MySQL `pbkk_shopease12` di `http://localhost:8086`.

## 2. CRUD katalog oleh admin

| Operasi | Kategori | Produk |
| --- | --- | --- |
| Tambah | Buat kategori dengan nama | Isi identitas, harga, stok, kategori, dan detail produk |
| Baca | Lihat daftar kategori | Cari nama dan filter status aktif/nonaktif |
| Ubah | Perbarui nama kategori | Edit data atau aktifkan kembali produk |
| Hapus | Hapus kategori yang belum dipakai produk | Nonaktifkan produk agar keluar dari katalog tanpa menghapus riwayat pesanan |

![Daftar dan form kategori](Images/11-crud-kategori.png)

*Kategori mempunyai tindakan tambah, ubah, dan hapus pada halaman yang sama.*

![Daftar pengelolaan produk](Images/12-daftar-produk.png)

*Admin dapat melihat harga, stok, dan status tiap produk.*

| Tambah produk | Ubah produk |
| --- | --- |
| ![Form tambah produk](Images/13-tambah-produk.png) | ![Form ubah produk](Images/14-ubah-produk.png) |

![Filter produk nonaktif](Images/15-produk-nonaktif.png)

*Produk nonaktif tetap terlihat di panel admin, sehingga dapat diperiksa dan diaktifkan kembali.*

## 3. Pemesanan oleh pembeli

### Masuk, cari barang, dan pilih jumlah

Pengunjung dapat melihat katalog dan detail produk. Jika belum masuk saat membuka keranjang, aplikasi mengarahkan pengguna ke halaman login. Pembeli dapat mencari produk, memakai filter, lalu memilih varian dan jumlah di halaman detail.

| Login untuk melanjutkan belanja | Katalog |
| --- | --- |
| ![Pengalihan login](Images/01-login-pembeli.png) | ![Katalog produk](Images/02-katalog.png) |

| Pencarian dan filter | Detail dan pilihan varian |
| --- | --- |
| ![Katalog dengan kata kunci Notebook](Images/03-filter.png) | ![Detail Notebook Grid A5](Images/04-produk.png) |

### Keranjang dan checkout

Keranjang menghitung subtotal dari produk yang dipilih. Saat checkout, pembeli mengisi alamat pengiriman atau memilih alamat tersimpan. Server memeriksa ulang produk, harga, dan stok. Pembuatan pesanan, penyimpanan item, pengurangan stok, dan pencatatan awal berlangsung dalam satu transaksi database. Token checkout mencegah formulir yang sama membuat pesanan kedua.

| Keranjang | Checkout |
| --- | --- |
| ![Notebook di keranjang](Images/05-keranjang.png) | ![Alamat dan total tagihan saat checkout](Images/06-checkout.png) |

### Bukti transfer dan riwayat

Pesanan baru berstatus `menunggu_pembayaran`. Pemilik mengunggah bukti melalui detail pesanan. Setelah unggahan diterima, pesanan masuk antrean verifikasi. Bila admin menolak, alasan ditampilkan kepada pembeli dan pemilik dapat mengirim bukti baru. Pembeli hanya dapat membuka riwayat dan rincian pesanannya sendiri.

| Form unggah bukti | Riwayat pesanan pembeli |
| --- | --- |
| ![Pesanan menunggu bukti transfer](Images/07-bukti-transfer.png) | ![Daftar status pesanan pembeli](Images/08-riwayat-pesanan.png) |

## 4. Verifikasi pembayaran dan pengiriman

### Admin memeriksa transaksi

Admin dapat mencari pesanan dari daftar atau membuka antrean khusus pembayaran. Detail pesanan menampilkan bukti yang telah diunggah. **Setujui pembayaran** memindahkan pesanan ke `diproses`. **Tolak bukti** memerlukan alasan dan mengembalikan pesanan ke `menunggu_pembayaran`.

| Daftar pesanan | Antrean verifikasi |
| --- | --- |
| ![Daftar pesanan admin](Images/16-daftar-pesanan.png) | ![Pesanan menunggu verifikasi](Images/17-antrean-verifikasi.png) |

![Tindakan setujui dan tolak bukti pembayaran](Images/18-verifikasi-bukti.png)

*Lampiran memakai transaksi dan berkas uji lokal.*

### Operator mengirim paket

Operator membuka antrean pengemasan. Kurir dan nomor resi wajib diisi untuk menandai pesanan dikirim. Aplikasi mencatat waktu pengiriman. Setelah paket selesai ditangani, operator dapat menandai pesanan selesai dan sistem mencatat waktunya. Operator tidak dapat membuka gambar bukti pembayaran.

![Antrean pesanan diproses](Images/19-antrean-operator.png)

| Isi kurir dan resi | Tandai selesai |
| --- | --- |
| ![Form pengiriman paket](Images/20-form-kurir-resi.png) | ![Tindakan penyelesaian pesanan](Images/21-tandai-selesai.png) |

### Pembeli melacak pesanan

| Pesanan dikirim | Pesanan selesai |
| --- | --- |
| ![Kurir, nomor resi dan waktu kirim](Images/09-lacak-kiriman.png) | ![Waktu kirim dan waktu penyelesaian](Images/10-pesanan-selesai.png) |

## 5. Aturan status dan penyimpanan

| Status | Aksi yang menghasilkan status |
| --- | --- |
| `menunggu_pembayaran` | Pembeli checkout atau admin menolak bukti dengan alasan |
| `menunggu_verifikasi` | Pemilik mengunggah bukti |
| `diproses` | Admin menyetujui pembayaran |
| `dikirim` | Admin atau operator memasukkan kurir dan resi |
| `selesai` | Admin atau operator menyelesaikan pesanan yang sudah dikirim |
| `dibatalkan` | Pembeli membatalkan sebelum mengunggah bukti, atau admin membatalkan sebelum paket dikirim |

[OrderModel](shopease/app/Models/OrderModel.php) memeriksa peran dan transisi di server, lalu mengunci baris pesanan saat memperbarui status. Catatan perubahan disimpan di `order_events`. Pembatalan mengembalikan stok. [Migration Meet 12](shopease/app/Database/Migrations/2026-12-12-000007_AddDeliveryDates.php) menambahkan `shipped_at` dan `completed_at` ke `orders`. Pesanan dari versi lama dapat memiliki nilai kosong pada kedua kolom itu karena waktu historisnya belum tercatat.

Rute dan controller dapat diperiksa di [Routes.php](shopease/app/Config/Routes.php). Pengujian memakai transaksi demo dan memeriksa batas akses, stok, pembayaran, resi, serta kedua waktu pengiriman.

## 6. Skenario demo dari checkout hingga selesai

| Langkah | Peran | Aksi | Hasil yang terlihat |
| --- | --- | --- | --- |
| 1 | Pembeli | Cari Notebook Grid A5, pilih varian Biru, lalu masukkan ke keranjang | Produk, varian, jumlah, dan subtotal tampil di keranjang |
| 2 | Pembeli | Isi alamat dan checkout | Invoice dibuat, status menjadi Menunggu Pembayaran |
| 3 | Pembeli | Unggah gambar simulasi bukti transfer | Status menjadi Menunggu Verifikasi |
| 4 | Admin | Buka antrean, periksa bukti, lalu pilih **Setujui pembayaran** | Status menjadi Diproses dan pesanan tersedia di antrean operator |
| 5 | Operator | Isi kurir dan nomor resi, lalu pilih **Tandai dikirim** | Status menjadi Dikirim, waktu kirim tercatat |
| 6 | Pembeli | Buka kembali detail pesanan | Kurir, resi, waktu kirim, dan jejak perubahan status tampil |
| 7 | Operator | Pilih **Tandai selesai** | Status dan waktu selesai tampil di riwayat pembeli |

Cabang penolakan dapat didemokan pada langkah 4. Admin mengisi alasan dan memilih **Tolak bukti**. Pesanan kembali ke Menunggu Pembayaran, lalu pembeli dapat mengunggah ulang bukti dari detail pesanannya.
