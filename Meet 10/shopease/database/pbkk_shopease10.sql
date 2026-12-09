
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `nama_penerima` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `addresses_user_id_foreign` (`user_id`),
  CONSTRAINT `addresses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,2,'Dimas Saputra','081234567890','Jl. Sukolilo Indah No. 10, Surabaya');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `produk_id` int(10) unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id_produk_id` (`user_id`,`produk_id`),
  KEY `favorites_produk_id_foreign` (`produk_id`),
  CONSTRAINT `favorites_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `kategori`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kategori` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(80) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `kategori` WRITE;
/*!40000 ALTER TABLE `kategori` DISABLE KEYS */;
INSERT INTO `kategori` VALUES (1,'Alat Tulis','alat-tulis','2026-12-10 00:22:25','2026-12-10 00:22:25'),(2,'Aksesori Digital','aksesori-digital','2026-12-10 00:22:25','2026-12-10 00:22:25'),(3,'Meja & Ruang','meja-ruang','2026-12-10 00:22:25','2026-12-10 00:22:25'),(4,'Gaya Harian','gaya-harian','2026-12-10 00:22:25','2026-12-10 00:22:25');
/*!40000 ALTER TABLE `kategori` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-12-09-000001','App\\Database\\Migrations\\CreateShopEaseTables','default','App',1796836945,1),(2,'2026-12-09-000002','App\\Database\\Migrations\\AddReviewsFavoritesAndVariants','default','App',1796836945,1),(3,'2026-12-09-000003','App\\Database\\Migrations\\AddFulfillment','default','App',1796836945,1),(4,'2026-12-10-000004','App\\Database\\Migrations\\CreateAddresses','default','App',1796836945,1),(5,'2026-12-10-000005','App\\Database\\Migrations\\PreserveOrderSnapshots','default','App',1796836945,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `order_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_events` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `actor_id` int(10) unsigned DEFAULT NULL,
  `status_awal` varchar(30) NOT NULL,
  `status_akhir` varchar(30) NOT NULL,
  `catatan` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_events_order_id_foreign` (`order_id`),
  CONSTRAINT `order_events_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `order_events` WRITE;
/*!40000 ALTER TABLE `order_events` DISABLE KEYS */;
INSERT INTO `order_events` VALUES (1,1,1,'dikirim','selesai','Transaksi demonstrasi dari seeder.','2026-12-10 00:22:25');
/*!40000 ALTER TABLE `order_events` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `produk_id` int(10) unsigned DEFAULT NULL,
  `nama_produk` varchar(140) NOT NULL,
  `varian` varchar(40) DEFAULT 'Standar',
  `harga` int(10) unsigned NOT NULL,
  `qty` int(10) unsigned NOT NULL,
  `subtotal` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_produk_id_foreign` (`produk_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `order_items_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,'Notebook Grid A5','Biru',42000,2,84000);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `invoice` varchar(30) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `nama_penerima` varchar(100) NOT NULL,
  `no_hp` varchar(20) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `subtotal` int(10) unsigned NOT NULL,
  `ongkir` int(10) unsigned NOT NULL,
  `total` int(10) unsigned NOT NULL,
  `status` enum('menunggu_pembayaran','menunggu_verifikasi','diproses','dikirim','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `nomor_resi` varchar(60) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `kurir` varchar(40) DEFAULT NULL,
  `catatan_pembayaran` varchar(500) DEFAULT NULL,
  `verified_by` int(10) unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice` (`invoice`),
  KEY `orders_user_id_foreign` (`user_id`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'SE-DEMO-0001',2,'Dimas Saputra','081234567890','Jl. Sukolilo Indah No. 10, Surabaya',84000,18000,102000,'selesai',NULL,'DEMO1001','2026-12-10 00:22:25','2026-12-10 00:22:25','JNE',NULL,NULL,NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `produk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `produk` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `kategori_id` int(10) unsigned NOT NULL,
  `nama` varchar(140) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `merek` varchar(80) NOT NULL,
  `jenis_produk` enum('ATK','Aksesori','Elektronik','Perlengkapan') NOT NULL DEFAULT 'Aksesori',
  `berat_gram` int(10) unsigned NOT NULL DEFAULT 250,
  `spesifikasi` varchar(180) NOT NULL,
  `harga` int(10) unsigned NOT NULL,
  `stok` int(10) unsigned NOT NULL DEFAULT 0,
  `deskripsi` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `is_aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `produk_kategori_id_foreign` (`kategori_id`),
  CONSTRAINT `produk_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `produk` WRITE;
/*!40000 ALTER TABLE `produk` DISABLE KEYS */;
INSERT INTO `produk` VALUES (1,1,'Notebook Grid A5','notebook-grid-a5','Paperlane','ATK',320,'96 halaman, kertas 100 gsm',42000,30,'Notebook Grid A5 dirancang untuk menemani kegiatan belajar dan bekerja. 96 halaman, kertas 100 gsm. Pilih varian yang tersedia sebelum checkout.','notebook.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(2,1,'Pena Gel Set 5 Warna','pena-gel-set-5-warna','Tinta','ATK',90,'Ujung 0,5 mm, tinta cepat kering',28000,45,'Pena Gel Set 5 Warna dirancang untuk menemani kegiatan belajar dan bekerja. Ujung 0,5 mm, tinta cepat kering. Pilih varian yang tersedia sebelum checkout.','pen.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(3,3,'Desk Organizer Modular','desk-organizer-modular','Ruang','Perlengkapan',550,'Tiga kompartemen, bahan ABS',89000,18,'Desk Organizer Modular dirancang untuk menemani kegiatan belajar dan bekerja. Tiga kompartemen, bahan ABS. Pilih varian yang tersedia sebelum checkout.','organizer.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(4,2,'Keyboard Wireless Compact','keyboard-wireless-compact','Keyspace','Elektronik',650,'Layout 75%, koneksi Bluetooth',249000,12,'Keyboard Wireless Compact dirancang untuk menemani kegiatan belajar dan bekerja. Layout 75%, koneksi Bluetooth. Pilih varian yang tersedia sebelum checkout.','keyboard.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(5,3,'Lampu Meja Focus LED','lampu-meja-focus-led','Luma','Elektronik',800,'Tiga suhu cahaya, daya USB-C',179000,16,'Lampu Meja Focus LED dirancang untuk menemani kegiatan belajar dan bekerja. Tiga suhu cahaya, daya USB-C. Pilih varian yang tersedia sebelum checkout.','lamp.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(6,2,'Mouse Silent Wireless','mouse-silent-wireless','Keyspace','Aksesori',110,'Klik senyap, receiver 2,4 GHz',119000,22,'Mouse Silent Wireless dirancang untuk menemani kegiatan belajar dan bekerja. Klik senyap, receiver 2,4 GHz. Pilih varian yang tersedia sebelum checkout.','mouse.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(7,4,'Botol Minum Steel 600 ml','botol-minum-steel-600ml','Daywell','Perlengkapan',360,'Dinding ganda, tutup anti bocor',139000,20,'Botol Minum Steel 600 ml dirancang untuk menemani kegiatan belajar dan bekerja. Dinding ganda, tutup anti bocor. Pilih varian yang tersedia sebelum checkout.','bottle.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(8,4,'Tote Bag Canvas Daily','tote-bag-canvas-daily','Daywell','Perlengkapan',250,'Kanvas 12 oz, kantong dalam',69000,25,'Tote Bag Canvas Daily dirancang untuk menemani kegiatan belajar dan bekerja. Kanvas 12 oz, kantong dalam. Pilih varian yang tersedia sebelum checkout.','tote.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(9,2,'Desk Mat Felt 80 cm','desk-mat-felt-80cm','Ruang','Aksesori',400,'Alas anti selip, tepi jahit',79000,4,'Desk Mat Felt 80 cm dirancang untuk menemani kegiatan belajar dan bekerja. Alas anti selip, tepi jahit. Pilih varian yang tersedia sebelum checkout.','mat.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(10,1,'Sticky Notes Pastel Pack','sticky-notes-pastel-pack','Paperlane','ATK',100,'Lima warna, 100 lembar per pad',19000,50,'Sticky Notes Pastel Pack dirancang untuk menemani kegiatan belajar dan bekerja. Lima warna, 100 lembar per pad. Pilih varian yang tersedia sebelum checkout.','notes.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(11,2,'Stand Laptop Aluminium','stand-laptop-aluminium','Ruang','Aksesori',900,'Sudut lipat, laptop hingga 16 inci',229000,7,'Stand Laptop Aluminium dirancang untuk menemani kegiatan belajar dan bekerja. Sudut lipat, laptop hingga 16 inci. Pilih varian yang tersedia sebelum checkout.','stand.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(12,1,'Planner Mingguan A4','planner-mingguan-a4','Paperlane','ATK',300,'52 lembar tanpa tanggal',55000,0,'Planner Mingguan A4 dirancang untuk menemani kegiatan belajar dan bekerja. 52 lembar tanpa tanggal. Pilih varian yang tersedia sebelum checkout.','planner.svg',1,'2026-12-10 00:22:25','2026-12-10 00:22:25'),(13,2,'Hub USB Generasi Lama','hub-usb-generasi-lama','Keyspace','Elektronik',150,'Arsip katalog',99000,3,'Produk arsip untuk pengujian penyembunyian produk nonaktif.','stand.svg',0,'2026-12-10 00:22:25','2026-12-10 00:22:25');
/*!40000 ALTER TABLE `produk` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `produk_id` int(10) unsigned NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL,
  `komentar` text NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reviews_user_id_foreign` (`user_id`),
  KEY `reviews_produk_id_foreign` (`produk_id`),
  CONSTRAINT `reviews_produk_id_foreign` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,2,1,5,'Kertas nyaman untuk catatan kuliah dan sketsa alur aplikasi.','2026-12-10 00:22:25');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pembeli','operator') DEFAULT 'pembeli',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin ShopEase','admin','081234567890','$2y$10$o86Bdb1WHotTX0YpgTAWxeaW74tVhslDc2xGISJNzc6cfgVbd3nEW','admin','2026-12-10 00:22:25','2026-12-10 00:22:25'),(2,'Dimas Saputra','pembeli','081234567890','$2y$10$49ryEAj5xLsR6SgkbqCrcOxSsoSMWT6K35BYQ0aJx14SJNfb0aqCO','pembeli','2026-12-10 00:22:25','2026-12-10 00:22:25'),(3,'Nara Pengemasan','operator','081234567890','$2y$10$XWZQp9gNDmWMRgs.yFAUde4U.VjDg5fBgM6WkFVMLF5LyAAv3aT52','operator','2026-12-10 00:22:25','2026-12-10 00:22:25'),(4,'Rani Pramesti','rani','081234567890','$2y$10$gdrpmd2U33G5gFTuJatzpe7UvHRrODbMqcVuOseTOIa9XocFq4SZ6','pembeli','2026-12-10 00:22:25','2026-12-10 00:22:25');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

