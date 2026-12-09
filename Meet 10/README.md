# ShopEase — Dokumentasi Program

**Nama:** Leyan Harits R W  
**NRP:** 5025231288  
**Kelas:** PBKK D  
**Pertemuan:** 10  
**Framework:** CodeIgniter 4.7.6  
**Database:** MySQL/MariaDB melalui driver MySQLi

## 1. Gambaran umum

**ShopEase** adalah aplikasi toko online untuk perlengkapan belajar dan meja kerja. Program mempertemukan kegiatan memilih produk, membuat pesanan, memeriksa pembayaran, dan mengirim barang dalam satu alur yang dapat dipantau oleh pembeli maupun petugas toko.

Tema katalog meliputi alat tulis, aksesori digital, perlengkapan meja, dan kebutuhan harian. Contoh produknya adalah Notebook Grid A5, Keyboard Wireless Compact, Lampu Meja Focus LED, Desk Organizer Modular, dan Stand Laptop Aluminium. Tema ini diterapkan pada nama produk, kategori, spesifikasi, ilustrasi, serta teks antarmuka.

Program mempraktikkan pola **Model–View–Controller (MVC)**. URL diarahkan ke controller, data disimpan dan diolah melalui model, kemudian ditampilkan oleh view. Pembagian akses tidak hanya terlihat pada menu: server juga memeriksa login, peran pengguna, kepemilikan pesanan, dan perubahan status yang diperbolehkan.

Dokumentasi ini menjelaskan perilaku program dan hubungan antarbagiannya. Petunjuk teknis menjalankan aplikasi dipisahkan ke [Panduan Instalasi](shopease/docs/INSTALASI.md).

## 2. Tampilan dashboard dan identitas visual

![Screenshot dashboard admin ShopEase](Images/05-dashboard-admin-shopease.png)

*Lampiran utama. Screenshot asli dashboard admin pada URL `/admin/dashboard`, diambil dari ShopEase yang berjalan di localhost menggunakan Chrome headless pada 10 Desember 2026. Gambar menampilkan data demo saat pengambilan, termasuk transaksi dari pengujian.*

Dashboard terbagi menjadi tiga area. Sidebar kiri menyediakan navigasi pengemasan, verifikasi pembayaran, laporan, produk, pesanan, pelanggan, ulasan, dan kategori. Area tengah memuat sambutan admin, status toko, kartu ringkasan, produk terlaris, serta tabel pesanan masuk terbaru. Panel kanan menampilkan pelanggan terbaru, omzet terhadap target, jumlah pembayaran yang perlu diverifikasi, dan produk dengan stok menipis.

Warna status membantu admin membedakan pesanan selesai dan dibatalkan pada tabel. Tombol detail membuka rincian transaksi, sedangkan tombol Kelola Pesanan membawa admin ke daftar pengelolaan. Angka pada gambar mengikuti keadaan database saat screenshot dibuat, sehingga dapat berubah ketika transaksi bertambah.

ShopEase menggunakan warna **biru tinta** untuk identitas dan navigasi, **limau** untuk penekanan tombol, serta latar menyerupai kertas. Halaman toko menggunakan navigasi horizontal agar katalog dan keranjang mudah dijangkau. Area admin/operator menggunakan sidebar untuk mengelompokkan kegiatan pengelolaan dan pengiriman.

![Identitas visual dan palet warna ShopEase](Images/01-identitas-visual.png)

*Gambar 1. Ringkasan identitas visual yang digunakan pada CSS dan aset aplikasi. Gambar ini adalah diagram identitas, bukan screenshot halaman.*

Berikut adalah beberapa **aset produk asli yang dipakai oleh aplikasi**:

| Notebook Grid A5 | Keyboard Wireless Compact | Lampu Meja Focus LED |
| --- | --- | --- |
| ![Ilustrasi Notebook Grid A5](shopease/public/uploads/produk/notebook.svg) | ![Ilustrasi keyboard wireless](shopease/public/uploads/produk/keyboard.svg) | ![Ilustrasi lampu meja LED](shopease/public/uploads/produk/lamp.svg) |
| Alat tulis untuk catatan dan sketsa | Perangkat penunjang meja kerja | Pencahayaan untuk belajar |

*Gambar 2. Ilustrasi produk lokal yang ditampilkan pada kartu katalog dan detail produk. Ilustrasi ini bukan tangkapan layar program.*

Logo dan ilustrasi disimpan sebagai SVG. CSS, logo, serta gambar katalog tersedia lokal sehingga tampilan utama tidak mengandalkan CDN. Data produk tetap berasal dari database; gambar berfungsi sebagai representasi visual produk tersebut.

**Jenis lampiran:** gambar dashboard di atas merupakan screenshot halaman program yang benar-benar dirender oleh browser. Gambar identitas, alur transaksi, MVC, dan relasi database adalah diagram penjelasan; ilustrasi produk adalah aset katalog yang digunakan aplikasi.

## 3. Pengguna dan pembagian hak akses

| Pengguna | Peran dalam program | Aktivitas yang tersedia |
| --- | --- | --- |
| Tamu | Pengunjung yang belum masuk | Membaca beranda, katalog, detail, tentang, kontak, serta membuka registrasi/login |
| Pembeli | Pemilik transaksi belanja | Mengelola keranjang dan alamat, checkout, mengunggah bukti, melihat pesanan sendiri, favorit, dan ulasan |
| Admin | Pengelola toko dan pemeriksa pembayaran | Mengelola kategori/produk, melihat pelanggan/ulasan, memverifikasi pembayaran, mengubah status yang diizinkan, dan membaca laporan |
| Operator | Petugas pengemasan dan pengiriman | Melihat daftar/detail pesanan, menyiapkan item sesuai varian, mencatat kurir/resi, dan menyelesaikan pengiriman |

Registrasi publik selalu membuat akun pembeli. Pengguna tidak dapat memilih peran admin/operator melalui form registrasi. Setelah login, session menyimpan ID pengguna dan peran untuk menentukan akses berikutnya.

Admin dan operator memakai layout panel yang sama, tetapi menu dan kewenangannya berbeda. Operator yang membuka dashboard diarahkan ke antrean pesanan berstatus diproses. Operator tidak diberi akses ke produk, laporan, antrean verifikasi, atau gambar bukti pembayaran.

![Alur pembeli, admin, dan operator pada ShopEase](Images/02-alur-transaksi.png)

*Gambar 3. Pembagian pekerjaan tiga peran, jalur penolakan/pembatalan, dan pencatatan jejak pesanan.*

## 4. Penjelasan halaman publik

### 4.1 Beranda

**URL:** `/` · **Controller:** `Shop::home()` · **View:** `shop/home.php`

Beranda memperkenalkan ShopEase melalui judul “Mulai dari meja. Wujudkan ide besarmu.” dan tombol menuju katalog. Ilustrasi keyboard menjadi elemen visual utama. Bagian bawah menampilkan kategori, enam produk aktif terbaru, produk terlaris, dan ulasan terkini.

Jumlah pilihan produk dihitung dari produk aktif. Daftar terlaris dihitung dari jumlah item pada pesanan diproses, dikirim, atau selesai. Dengan demikian, bagian rekomendasi didasarkan pada data transaksi yang telah melewati tahap pembayaran, bukan sekadar urutan ID produk.

Kartu produk memuat ilustrasi, kategori, nama, spesifikasi singkat, harga, dan tautan detail. Navigasi menyesuaikan keadaan pengguna: tamu memperoleh akses masuk/daftar, pembeli memperoleh favorit/pesanan/keranjang, sedangkan petugas memperoleh akses panel kerja.

### 4.2 Katalog dan pencarian

**URL:** `/katalog` · **Controller:** `Shop::katalog()` · **View:** `shop/katalog.php`

Katalog menampilkan sembilan produk per halaman. Data awal memiliki dua belas produk aktif sehingga tersedia dua halaman. Satu produk arsip nonaktif disiapkan dalam data demo untuk memperlihatkan bahwa produk yang tidak lagi dijual tidak muncul di katalog publik.

| Input | Cara program memakainya |
| --- | --- |
| `q` | Mencari kemiripan pada nama, merek, atau spesifikasi |
| `kategori` | Membatasi produk menurut kategori yang dipilih |
| `jenis` | Memilih ATK, Aksesori, Elektronik, atau Perlengkapan |
| `urut` | Mengurutkan produk terbaru, termurah, atau termahal |

Filter dapat dipakai bersamaan. Sebagai contoh, `/katalog?q=Notebook&kategori=1&jenis=ATK&urut=termurah` menampilkan produk yang memenuhi seluruh batasan tersebut. Jika hasilnya kosong, view memberikan pesan dan tombol reset filter.

### 4.3 Detail produk

**URL:** `/produk/{slug}` · **Controller:** `Shop::detail()` · **View:** `shop/detail.php`

Halaman detail menjelaskan satu produk melalui ilustrasi, deskripsi, merek, spesifikasi, jenis, berat, harga, dan stok. Rating rata-rata dihitung dari ulasan produk dan ditampilkan bersama jumlah ulasannya.

Pembeli dapat memilih varian dan jumlah sebelum menambahkan barang. Produk yang stoknya habis tidak dapat dibeli. Tamu diarahkan untuk masuk sebagai pembeli. Produk nonaktif atau slug yang tidak dikenal menghasilkan HTTP 404.

Pilihan varian demo adalah Standar, Hitam, Biru, dan Putih. Stok dikelola pada tingkat produk, belum dipisahkan per warna. Satu produk hanya memiliki satu pilihan varian dalam session keranjang; menambahkan ID yang sama akan menambah jumlah dan memperbarui varian yang dipilih.

### 4.4 Tentang dan kontak

**URL:** `/tentang`, `/kontak` · **Controller:** `Informasi`

Halaman tentang menjelaskan fokus ShopEase sebagai toko kebutuhan belajar/meja kerja. Halaman kontak menampilkan informasi layanan demonstrasi. Keduanya memakai layout toko agar identitas dan navigasi konsisten dengan katalog.

## 5. Akun, favorit, dan ulasan

### 5.1 Registrasi dan login

`Auth` menangani form masuk, pemeriksaan kredensial, pendaftaran pembeli, dan logout. Registrasi memeriksa nama, username unik, nomor telepon, serta panjang password. Password disimpan sebagai hasil `password_hash()`, lalu diperiksa melalui `password_verify()` saat login. ID session diperbarui setelah login berhasil.

`GuestFilter` mengarahkan pengguna yang sudah masuk keluar dari halaman login/registrasi. `AuthFilter` memeriksa session sebelum route terlindungi diproses. `RoleFilter` mengembalikan 403 ketika peran pengguna tidak cocok dengan route yang diminta.

### 5.2 Favorit

**URL:** `/favorit` · **Controller:** `Shop::favorit()`, `Shop::toggleFavorit()`

Pembeli menyimpan produk untuk ditemukan kembali pada kesempatan berikutnya. Menekan aksi favorit pada produk yang sudah disimpan akan menghapusnya dari daftar pribadi. Tabel `favorites` membatasi pasangan pengguna–produk agar tidak ganda.

### 5.3 Ulasan

Ulasan memuat rating 1–5 dan komentar sepanjang 6–500 karakter. Komentar ditampilkan di detail produk dan beberapa ulasan terbaru ditampilkan pada beranda. Admin dapat membaca daftar ulasan dari panelnya. Pada implementasi ini, akses menulis ulasan dibatasi pada akun pembeli, tetapi belum dibatasi hanya kepada pembeli yang telah menyelesaikan transaksi produk tersebut.

## 6. Keranjang dan alamat pengiriman

**URL:** `/keranjang` · **Controller:** `Cart` · **View:** `shop/keranjang.php`

Keranjang menghubungkan pilihan pada katalog dengan transaksi yang akan dibuat. Pembeli dapat menambah produk, mengubah jumlah, dan menghapus item. Session menyimpan ID produk, jumlah, serta varian; harga tidak disimpan sebagai input yang dipercaya dari browser.

`Cart::hydrate()` membaca produk aktif dari database, mengambil harga/stok terkini, menghitung subtotal, dan menyesuaikan item jika stok berubah. Produk tidak aktif atau tidak tersedia disingkirkan dari hasil keranjang. Pada aksi tambah, jumlah harus bilangan bulat positif dan total jumlah tidak boleh melebihi stok.

| Perhitungan | Aturan |
| --- | --- |
| Subtotal item | Harga database × jumlah |
| Subtotal belanja | Jumlah seluruh subtotal item |
| Ongkir normal | Rp 18.000 |
| Gratis ongkir | Subtotal minimal Rp 200.000 |
| Total tagihan | Subtotal belanja + ongkir |

Alamat di halaman checkout berisi nama penerima, nomor telepon, dan alamat lengkap. Pembeli dapat menyimpan alamat lalu memilihnya kembali. Controller hanya membaca daftar alamat milik pengguna yang sedang masuk; ID alamat pengguna lain tidak digunakan untuk mengisi form.

Alamat disalin ke pesanan saat checkout. Perubahan data alamat tersimpan tidak mengubah tujuan pengiriman pada transaksi lama.

## 7. Checkout dan pembuatan transaksi

**URL:** `/checkout` · **Controller:** `Checkout::index()`, `Checkout::process()` · **View:** `shop/checkout.php`

Halaman checkout menampilkan alamat tersimpan, form penerima, rincian belanja, ongkir, dan total. Token checkout dibuat ketika halaman ini dibuka dan dikirim bersama form. Token ini terpisah dari CSRF dan digunakan untuk menolak pengiriman ulang form yang sudah diproses.

Urutan perubahan database ketika checkout berhasil:

1. Periksa token dan validasi data penerima.
2. Baca ulang item keranjang dari database.
3. Mulai transaksi database dan kurangi stok secara bersyarat: stok cukup, produk masih aktif, dan harga belum berubah.
4. Buat `orders` dengan pemilik, invoice, alamat, nominal, dan status `menunggu_pembayaran`.
5. Simpan snapshot nama, varian, harga, jumlah, serta subtotal pada `order_items`.
6. Tulis event pembuatan pesanan pada `order_events`.
7. Commit jika seluruh operasi berhasil, lalu bersihkan cart dan token checkout.

Jika terjadi kesalahan, transaksi di-rollback. Pesanan, item, dan stok tidak dibiarkan berubah sebagian. Invoice memakai pola `SE-YYYYMMDD-XXXXXXXX` dengan suffix acak serta indeks unik.

Snapshot pada item menjaga isi transaksi tetap dapat dibaca meskipun nama atau harga produk kemudian diubah oleh admin. Nilai uang disimpan sebagai integer rupiah agar perhitungan tidak bergantung pada pecahan floating point.

## 8. Pembayaran, pengiriman, dan riwayat pesanan

### 8.1 Riwayat dan detail pembeli

**URL:** `/pesanan`, `/pesanan/{id}` · **Controller:** `Pesanan`

Daftar riwayat hanya berisi pesanan pengguna yang sedang masuk. Detail menampilkan alamat, item dan varian, rincian harga, ongkir, total, status, bukti pembayaran, catatan verifikasi, serta resi apabila telah diisi. Jejak perubahan status ditampilkan di bawah detail.

Membuka pesanan pembeli lain menghasilkan 404. Tujuannya adalah menjaga data transaksi sekaligus tidak mengungkap keberadaan nomor pesanan pengguna lain.

### 8.2 Upload dan pemeriksaan bukti

Pembeli mengunggah bukti pembayaran saat status masih `menunggu_pembayaran`. Program menerima JPG/PNG/WebP maksimal 2 MB dan menggunakan nama file acak. Berkas disimpan di `writable/uploads/bukti`, di luar direktori publik.

Gambar diakses melalui `Berkas::bukti()`, bukan URL file publik. Controller memeriksa pemilik atau peran admin sebelum mengirim isi file. Operator tidak berhak membuka bukti, meskipun dapat mengakses detail operasional pesanan.

Upload yang berhasil membawa pesanan ke `menunggu_verifikasi`. Admin dapat menyetujui atau menolak. Penolakan wajib menyertakan alasan; alasan tersebut terlihat pada pembeli dan pesanan kembali ke tahap pembayaran agar bukti dapat diunggah ulang. Persetujuan mencatat ID pemeriksa dan waktu verifikasi.

### 8.3 Pengemasan dan resi

Setelah disetujui, pesanan berstatus `diproses`. Operator membaca nama, varian, serta jumlah item untuk menyiapkan barang. Pengiriman memerlukan kurir dan nomor resi; server menolak status `dikirim` bila salah satunya kosong. Pembeli kemudian dapat melihat data tersebut pada detail pesanannya.

### 8.4 Status dan pembatalan

| Status awal | Status berikutnya | Aksi dan pelaku |
| --- | --- | --- |
| `menunggu_pembayaran` | `menunggu_verifikasi` | Pemilik mengunggah bukti |
| `menunggu_pembayaran` | `dibatalkan` | Pemilik/admin membatalkan |
| `menunggu_verifikasi` | `diproses` | Admin menyetujui bukti |
| `menunggu_verifikasi` | `menunggu_pembayaran` | Admin menolak dengan alasan |
| `menunggu_verifikasi` | `dibatalkan` | Admin membatalkan |
| `diproses` | `dikirim` | Admin/operator mengisi kurir dan resi |
| `diproses` | `dibatalkan` | Admin membatalkan |
| `dikirim` | `selesai` | Admin/operator menyelesaikan |
| `selesai`, `dibatalkan` | Tidak ada | Status akhir |

Aturan berada pada `OrderModel::ubahStatus()`. Sebelum perubahan, baris pesanan dikunci dengan `SELECT ... FOR UPDATE`. Pemeriksaan status, peran, pengembalian stok jika batal, dan penulisan event berlangsung dalam satu transaksi. Karena status dibaca setelah penguncian, dua permintaan pembatalan tidak dapat mengembalikan stok dua kali.

Jejak pesanan memuat status awal/akhir, identitas aktor, waktu, dan catatan. Tampilan jejak memperlihatkan waktu, perubahan status, serta catatan; identitas aktor tetap tersimpan pada database untuk pencatatan internal.

## 9. Panel admin dan operator

### 9.1 Dashboard admin

**URL:** `/admin/dashboard` · **Controller:** `Admin/Dashboard`

Dashboard merangkum jumlah pesanan, favorit, ulasan, pelanggan terbaru, kebutuhan verifikasi, stok menipis, dan produk terlaris. Omzet dijumlahkan dari subtotal produk untuk status diproses, dikirim, dan selesai. Progress omzet memakai target Rp 5 juta yang dinyatakan pada label.

Daftar produk terlaris dihitung dari `order_items` yang bergabung dengan `orders`. Panel stok menipis menandai stok maksimal enam untuk membantu admin menentukan kebutuhan penambahan persediaan.

### 9.2 Pengelolaan kategori

**URL:** `/admin/kategori` · **Controller:** `Admin/Kategori`

Admin menambah kategori, mengubah nama, atau menghapus kategori yang tidak digunakan. Slug dibuat saat kategori ditambahkan. Penghapusan kategori yang masih memiliki produk ditolak oleh controller dan dilindungi oleh foreign key. Produk tidak ikut terhapus ketika kategori tersebut masih digunakan.

### 9.3 Pengelolaan produk

**URL:** `/admin/produk` · **Controller:** `Admin/Produk`

Daftar produk menyediakan pencarian nama, pagination delapan item, dan tautan form tambah/edit. Data produk mencakup nama, kategori, jenis, berat, merek, harga, stok, spesifikasi, deskripsi, foto, serta flag aktif.

Form foto menerima JPG/PNG/WebP maksimal 2 MB dan menampilkan pratinjau melalui `FileReader`. Slug diperiksa keunikannya oleh model. Aksi hapus pada panel menonaktifkan produk, sehingga produk hilang dari etalase sementara catatan transaksi tetap dipertahankan. Produk dapat diaktifkan kembali melalui form edit.

### 9.4 Pesanan dan verifikasi

**URL:** `/admin/pesanan`, `/admin/pembayaran` · **Controller:** `Admin/Pesanan`

Daftar pesanan dapat dicari menurut invoice atau penerima dan disaring berdasarkan status. Daftar umum memakai pagination sepuluh pesanan. Antrean pembayaran menampilkan pesanan yang sedang menunggu verifikasi.

Detail memuat penerima, alamat, item, total, status, bukti transfer untuk admin, dan form transisi. Daftar status pada form disesuaikan dengan peran dan status terkini; aturan yang sama diperiksa kembali pada model agar perubahan tidak bisa dilewati melalui permintaan buatan.

### 9.5 Pelanggan dan ulasan

Admin dapat membaca daftar pembeli terdaftar dan ulasan terbaru. Halaman ini mendukung pemantauan pelanggan dan tanggapan terhadap produk. Implementasi menyediakan tampilan daftar; tidak menyediakan CRUD akun pelanggan atau moderasi hapus ulasan dari menu tersebut.

### 9.6 Laporan penjualan

**URL:** `/admin/laporan` · **Controller:** `Admin/Laporan`

Laporan menampilkan transaksi pada rentang tanggal yang dipilih dan dapat dibatasi menurut status. Tanggal tidak nyata dan rentang terbalik ditolak. Omzet hanya menghitung subtotal produk untuk pesanan diproses/dikirim/selesai, sedangkan ongkir dihitung terpisah.

Grafik penjualan harian memakai elemen HTML `meter`. Tabel memuat invoice, waktu, status, subtotal produk, dan ongkir. Tombol cetak menggunakan CSS untuk menyembunyikan navigasi serta form sehingga isi laporan lebih mudah dibaca saat dicetak.

## 10. Penerapan MVC dan routing

![Arsitektur MVC dan alur permintaan ShopEase](Images/03-arsitektur-mvc.png)

*Gambar 4. Pemisahan routing/filter, controller, model, view, dan response browser.*

| Lapisan | Berkas utama | Peran dalam program |
| --- | --- | --- |
| Route | `app/Config/Routes.php` | Memetakan URL/metode ke controller dan memasang filter peran |
| Filter | `AuthFilter`, `RoleFilter`, `GuestFilter` | Memeriksa sesi, hak akses, dan status tamu |
| Controller publik | `Shop`, `Informasi`, `Auth` | Membaca input publik serta menyusun data halaman |
| Controller transaksi | `Cart`, `Checkout`, `Pesanan`, `Berkas` | Menangani keranjang, pesanan, dan berkas privat |
| Controller panel | `Admin/Dashboard`, `Kategori`, `Produk`, `Pesanan`, `Laporan` | Menangani kegiatan pengelolaan toko |
| Model | `ProdukModel`, `OrderModel`, `OrderItemModel`, `AddressModel`, dan model akun/ulasan/favorit | Query, snapshot data, serta aturan bisnis |
| View | `Views/shop`, `Views/auth`, `Views/admin` | Menampilkan data dan form |
| Layout/partial | `layouts/store.php`, `layouts/admin.php`, `partials/order_events.php` | Kerangka dan komponen yang dipakai ulang |

Contoh pembacaan katalog: route menerima `GET /katalog`, `Shop::katalog()` membaca filter, `ProdukModel` menyusun query bersama kategori, lalu view menerima daftar dan pager. View tidak menjalankan query produk sendiri.

Contoh perubahan pesanan: `POST /admin/pesanan/{id}/status` melewati CSRF, login, dan filter peran. Controller membaca status/kurir/resi/catatan, kemudian memanggil aturan `OrderModel`. Setelah hasil diterima, pengguna dikembalikan ke halaman detail dengan pesan berhasil atau gagal.

Auto routing dinonaktifkan dan seluruh route diberi nama. Route dibagi menjadi publik, tamu, pembeli, admin, serta admin/operator. Perubahan data memakai POST; GET digunakan untuk membaca/menampilkan data. Contoh nama route adalah `get.katalog`, `post.checkout`, dan `admin.post.pesanan.num.status`.

## 11. Rancangan database

![Relasi tabel bisnis ShopEase](Images/04-relasi-database.png)

*Gambar 5. Tabel bisnis dan hubungan utamanya. Favorites serta reviews masing-masing berelasi ke pengguna dan produk; tabel migrations menyimpan versi skema dan tidak ditampilkan sebagai entitas bisnis.*

| Tabel | Data yang disimpan | Hubungan penting |
| --- | --- | --- |
| `users` | Nama, username unik, nomor telepon, password hash, peran | Satu pengguna dapat memiliki alamat, pesanan, favorit, ulasan |
| `kategori` | Nama dan slug | Satu kategori memiliki banyak produk |
| `produk` | Merek, jenis, spesifikasi, harga, stok, gambar, flag aktif | Mengacu kategori; direferensikan item/favorit/ulasan |
| `addresses` | Penerima, nomor telepon, alamat | Dimiliki satu pengguna |
| `orders` | Invoice unik, pemilik, alamat snapshot, nominal, status, bukti, pemeriksa, kurir/resi | Memiliki banyak item dan event |
| `order_items` | Snapshot nama, varian, harga, jumlah, subtotal | Mengacu pesanan; produk dapat menjadi NULL jika dihapus langsung pada database |
| `order_events` | Status awal/akhir, catatan, aktor, waktu | Mengacu satu pesanan |
| `favorites` | Pasangan pengguna–produk yang unik | Relasi banyak pengguna dengan banyak produk |
| `reviews` | Rating, komentar, pengguna, produk, waktu | Mengacu pengguna dan produk |
| `migrations` | Riwayat versi skema | Dikelola CodeIgniter |

Pembayaran dan pengiriman disimpan sebagai kolom pada `orders`, karena model tugas ini memakai satu transfer dan satu pengiriman per pesanan. Riwayat status dipisahkan pada `order_events` agar perubahan tidak hanya menimpa status terakhir.

Foreign key melindungi keterkaitan utama. `actor_id` pada event dan `verified_by` pada orders menyimpan identitas petugas tanpa foreign key tersendiri. Skema disiapkan melalui lima migration; data demo berasal dari `Meet10Seeder`.

## 12. Contoh transaksi lengkap

Dimas memilih dua Notebook Grid A5 dengan varian Biru. Harga satuan Rp 42.000 menghasilkan perhitungan:

| Komponen | Nilai |
| --- | ---: |
| 2 × Notebook Grid A5 | Rp 84.000 |
| Ongkir, karena subtotal di bawah Rp 200.000 | Rp 18.000 |
| Total pembayaran | **Rp 102.000** |

Ketika checkout berhasil, stok Notebook berkurang dua dan data item mencatat harga Rp 42.000. Pembeli mengirim bukti; admin memeriksa nominal dan menyetujuinya. Operator menyiapkan dua item varian Biru, memasukkan kurir/resi, kemudian status menjadi dikirim. Pembeli melihat resi pada detail; petugas selanjutnya dapat menandai pesanan selesai.

Apabila bukti tidak terbaca, admin menolak dengan alasan dan Dimas dapat mengunggah ulang. Jika pesanan dibatalkan pada tahap yang diizinkan, dua unit dikembalikan ke stok. Catatan perpindahan status tersimpan dalam jejak pesanan.

## 13. Validasi dan perlindungan data

| Mekanisme | Penerapan pada program |
| --- | --- |
| Autentikasi | Password hash, verifikasi password, regenerasi ID session |
| Otorisasi | Filter route dan pemeriksaan peran pada aturan perubahan status |
| Kepemilikan | Pesanan, alamat, dan bukti diperiksa menurut pengguna |
| CSRF | Form perubahan data membawa token dan diperiksa filter global |
| Escaping | Teks dinamis pada view menggunakan `esc()` |
| Validasi data | Batas panjang input, angka, rating, status, stok, dan tanggal |
| Validasi upload | Jenis gambar dan ukuran dibatasi; nama file diacak |
| Kerahasiaan bukti | Disimpan di luar public dan disajikan melalui controller berizin |
| Konsistensi checkout | Transaksi database, pengurangan stok bersyarat, token sekali pakai |
| Konsistensi status | Kunci baris, daftar transisi, pembatasan status akhir |

Mekanisme ini menjelaskan perlindungan yang telah diterapkan, bukan pernyataan bahwa seluruh risiko keamanan aplikasi telah diaudit.

## 14. Hasil pengujian dan batasan

Pengujian sebelumnya pada proyek ini mencatat **61 pemeriksaan HTTP lulus** dan **109 berkas PHP lolos pemeriksaan sintaks**. Laporan terperinci tersedia di [PENGUJIAN.md](shopease/docs/PENGUJIAN.md) dan output pada [hasil-http.txt](shopease/docs/hasil-http.txt). Angka tersebut berasal dari pengujian implementasi, bukan pengujian baru atas revisi dokumentasi ini.

Cakupan mencakup login/peran, CSRF, katalog, transaksi checkout, penolakan submit ganda, bukti privat, penolakan dengan alasan, unggah ulang, pengiriman, status akhir, pembatalan berulang, rentang tanggal laporan, isolasi pesanan/alamat, penghapusan kategori terpakai, dan penonaktifan/pengaktifan produk.

Batasan program: pembayaran masih simulasi transfer manual, belum terhubung payment gateway, ongkir belum berasal dari API kurir, stok belum per varian, dan ulasan belum mensyaratkan riwayat pembelian. Operator/admin menandai selesai secara manual; program tidak melacak status kurir secara langsung. Rekening, kontak, dan resi demo adalah data pembelajaran.

Dashboard admin telah dibuka melalui Chrome headless, ditangkap sebagai PNG, dan diperiksa secara visual. Screenshot tersebut dilampirkan pada bagian 2. Pemeriksaan visual ini meliputi dashboard admin; halaman lain, ukuran ponsel, dan hasil cetak belum dinyatakan terverifikasi secara visual.

## 15. Berkas pendukung

- [Panduan Instalasi](shopease/docs/INSTALASI.md): persiapan, konfigurasi, dan akun demo.
- [Hasil Pengujian](shopease/docs/PENGUJIAN.md): cakupan dan hasil pemeriksaan.
- [Ekspor database awal](shopease/database/pbkk_shopease10.sql): skema dan data demonstrasi.
- [Routes.php](shopease/app/Config/Routes.php): pemetaan URL dan filter.
- [OrderModel.php](shopease/app/Models/OrderModel.php): aturan status, penguncian, dan jejak pesanan.
- [Checkout.php](shopease/app/Controllers/Checkout.php): proses pembuatan transaksi.

## 16. Lampiran seluruh menu aplikasi

Seluruh gambar berikut merupakan screenshot halaman ShopEase yang dijalankan secara lokal dengan akun demo. Isi tabel, jumlah, dan status mengikuti data pada saat pengambilan.

### Halaman masuk

![Tampilan Halaman masuk](Images/06-login.png)

*Form autentikasi pengguna.*

### Registrasi pembeli

![Tampilan Registrasi pembeli](Images/07-registrasi.png)

*Form pendaftaran akun pembeli.*

### Beranda

![Tampilan Beranda](Images/08-beranda.png)

*Etalase utama dan navigasi publik.*

### Katalog

![Tampilan Katalog](Images/09-katalog.png)

*Pencarian, filter, dan kartu produk.*

### Detail produk dan ulasan

![Tampilan Detail produk dan ulasan](Images/10-detail-produk.png)

*Informasi barang, varian, jumlah, favorit, dan ulasan.*

### Tentang

![Tampilan Tentang](Images/11-tentang.png)

*Pengenalan ShopEase.*

### Kontak

![Tampilan Kontak](Images/12-kontak.png)

*Informasi kontak toko demo.*

### Keranjang pembeli

![Tampilan Keranjang pembeli](Images/13-keranjang.png)

*Item, varian, jumlah, dan subtotal.*

### Checkout

![Tampilan Checkout](Images/14-checkout.png)

*Alamat penerima dan ringkasan belanja.*

### Favorit

![Tampilan Favorit](Images/15-favorit.png)

*Daftar produk favorit pembeli.*

### Riwayat pesanan

![Tampilan Riwayat pesanan](Images/16-riwayat-pesanan.png)

*Daftar transaksi milik pembeli.*

### Detail pesanan pembeli

![Tampilan Detail pesanan pembeli](Images/17-detail-pesanan.png)

*Status, pembayaran, resi, dan jejak pesanan.*

### Dashboard admin

![Tampilan Dashboard admin](Images/05-dashboard-admin-shopease.png)

*Ringkasan toko, produk, pesanan, dan performa.*

### Daftar produk admin

![Tampilan Daftar produk admin](Images/18-admin-produk.png)

*Pencarian dan pengelolaan produk.*

### Form produk

![Tampilan Form produk](Images/19-admin-produk-baru.png)

*Input detail produk dan foto.*

### Kategori

![Tampilan Kategori](Images/20-admin-kategori.png)

*Tambah, ubah, dan hapus kategori.*

### Pesanan admin

![Tampilan Pesanan admin](Images/21-admin-pesanan.png)

*Daftar dan filter status pesanan.*

### Detail pesanan admin

![Tampilan Detail pesanan admin](Images/22-admin-detail-pesanan.png)

*Informasi transaksi dan perubahan status.*

### Verifikasi pembayaran

![Tampilan Verifikasi pembayaran](Images/23-admin-pembayaran.png)

*Antrean pembayaran untuk admin.*

### Laporan penjualan

![Tampilan Laporan penjualan](Images/24-admin-laporan.png)

*Filter periode dan ringkasan penjualan.*

### Pelanggan

![Tampilan Pelanggan](Images/25-admin-pelanggan.png)

*Daftar pembeli terdaftar.*

### Ulasan

![Tampilan Ulasan](Images/26-admin-ulasan.png)

*Daftar ulasan produk.*

### Antrean operator

![Tampilan Antrean operator](Images/27-operator-antrean.png)

*Daftar pesanan pada panel operator.*

### Detail pesanan operator

![Tampilan Detail pesanan operator](Images/28-operator-detail.png)

*Rincian item dan form status pengiriman.*

