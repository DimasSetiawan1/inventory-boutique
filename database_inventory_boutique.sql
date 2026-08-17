-- MariaDB dump 10.19  Distrib 10.4.27-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: inventory_boutique
-- ------------------------------------------------------
-- Server version	10.4.27-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `barang_keluar`
--

DROP TABLE IF EXISTS `barang_keluar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `barang_keluar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_transaksi` varchar(50) NOT NULL,
  `nama_barang` varchar(100) NOT NULL,
  `sku` varchar(255) DEFAULT NULL,
  `label_code` varchar(255) DEFAULT NULL,
  `jumlah` int(11) NOT NULL,
  `satuan` varchar(20) DEFAULT 'pcs',
  `harga_jual` decimal(15,2) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `total_hpp` decimal(15,2) DEFAULT 0.00,
  `laba` decimal(15,2) DEFAULT 0.00,
  `fifo_log` text DEFAULT NULL,
  `pelanggan` varchar(100) DEFAULT NULL,
  `tanggal_keluar` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `alamat_pengiriman` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_transaksi` (`no_transaksi`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang_keluar`
--

LOCK TABLES `barang_keluar` WRITE;
/*!40000 ALTER TABLE `barang_keluar` DISABLE KEYS */;
INSERT INTO `barang_keluar` VALUES (1,'1/I/01/STU','sticker','0111','0111111111STU',80,'pcs',75000.00,6000000.00,800000.00,5200000.00,'80 unit dari SGC03PWK (Rp 10.000/unit)','pak satu','2026-08-17','lunas','2026-08-17 02:27:12','2026-08-17 09:27:12','jalan hiliraya gang 1 nomor rumah blok A1');
/*!40000 ALTER TABLE `barang_keluar` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER after_barang_keluar_insert 
AFTER INSERT ON barang_keluar
FOR EACH ROW
BEGIN
    UPDATE stok_barang 
    SET stok_saat_ini = stok_saat_ini - NEW.jumlah
    WHERE nama_barang = NEW.nama_barang;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `barang_keluars`
--

DROP TABLE IF EXISTS `barang_keluars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `barang_keluars` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang_keluars`
--

LOCK TABLES `barang_keluars` WRITE;
/*!40000 ALTER TABLE `barang_keluars` DISABLE KEYS */;
/*!40000 ALTER TABLE `barang_keluars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `barang_masuk`
--

DROP TABLE IF EXISTS `barang_masuk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `barang_masuk` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `no_transaksi` varchar(50) NOT NULL,
  `kategori` varchar(255) NOT NULL DEFAULT 'Pembelian Stok',
  `nama_barang` varchar(100) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `sisa_stok` int(11) NOT NULL DEFAULT 0,
  `satuan` varchar(20) DEFAULT 'pcs',
  `harga_beli` decimal(15,2) NOT NULL,
  `total_harga` decimal(15,2) NOT NULL,
  `supplier` varchar(100) DEFAULT NULL,
  `tanggal_masuk` date NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `no_transaksi` (`no_transaksi`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `barang_masuk`
--

LOCK TABLES `barang_masuk` WRITE;
/*!40000 ALTER TABLE `barang_masuk` DISABLE KEYS */;
INSERT INTO `barang_masuk` VALUES (1,'SGC03PWK','Pembelian Stok','sticker',120,40,'pcs',10000.00,1200000.00,'bu hj iam','2026-08-17','lunas','2026-08-17 09:23:48','2026-08-17 09:27:12'),(3,'BM-20260817093230','Operasional / Lain-lain','bayar listrik',1,0,'pcs',1200000.00,1200000.00,NULL,'2026-08-17',NULL,'2026-08-17 09:32:30','2026-08-17 09:32:30'),(4,'BM-20260817093328','Operasional / Lain-lain','gaji yakub',1,0,'pcs',4200000.00,4200000.00,NULL,'2026-08-17','sudah terbayar','2026-08-17 09:33:28','2026-08-17 09:33:28');
/*!40000 ALTER TABLE `barang_masuk` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_unicode_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_ZERO_IN_DATE,NO_ZERO_DATE,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER after_barang_masuk_insert 
AFTER INSERT ON `barang_masuk` FOR EACH ROW
BEGIN
    INSERT INTO stok_barang (kode_barang, nama_barang, stok_saat_ini, satuan, harga_beli, harga_jual)
    VALUES (NEW.no_transaksi, NEW.nama_barang, NEW.jumlah, NEW.satuan, NEW.harga_beli, NEW.harga_beli * 1.2)
    ON DUPLICATE KEY UPDATE 
    stok_saat_ini = stok_saat_ini + NEW.jumlah;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_100000_create_password_resets_table',1),(2,'2019_08_19_000000_create_failed_jobs_table',1),(3,'2019_12_14_000001_create_personal_access_tokens_table',1),(4,'2024_01_01_000001_create_users_table',2),(5,'2026_04_10_025556_create_barang_masuks_table',3),(6,'2026_04_10_025626_create_barang_keluars_table',3),(7,'2026_04_10_025654_create_omsets_table',3),(8,'2026_07_08_014151_add_photo_to_users_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `omset`
--

DROP TABLE IF EXISTS `omset`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `omset` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal` date NOT NULL,
  `total_penjualan` decimal(15,2) NOT NULL,
  `total_biaya` decimal(15,2) DEFAULT 0.00,
  `laba` decimal(15,2) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `omset`
--

LOCK TABLES `omset` WRITE;
/*!40000 ALTER TABLE `omset` DISABLE KEYS */;
/*!40000 ALTER TABLE `omset` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `omsets`
--

DROP TABLE IF EXISTS `omsets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `omsets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `omsets`
--

LOCK TABLES `omsets` WRITE;
/*!40000 ALTER TABLE `omsets` DISABLE KEYS */;
/*!40000 ALTER TABLE `omsets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stok_barang`
--

DROP TABLE IF EXISTS `stok_barang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stok_barang` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_barang` varchar(20) DEFAULT NULL,
  `nama_barang` varchar(100) DEFAULT NULL,
  `stok_saat_ini` int(11) DEFAULT 0,
  `satuan` varchar(20) DEFAULT NULL,
  `harga_beli` decimal(15,2) DEFAULT NULL,
  `harga_jual` decimal(15,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_barang` (`kode_barang`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stok_barang`
--

LOCK TABLES `stok_barang` WRITE;
/*!40000 ALTER TABLE `stok_barang` DISABLE KEYS */;
INSERT INTO `stok_barang` VALUES (1,'BM-20260524170856','stiker',-5000,'pcs',25000.00,30000.00,'2026-05-24 17:08:56'),(2,'BM-20260526081946','spanduk',0,'pcs',45000.00,54000.00,'2026-05-26 08:19:46'),(3,'BM-20260526082357','stiker',-4000,'pcs',75000.00,90000.00,'2026-05-26 08:23:57'),(4,'BM-20260629184043','buku',0,'pcs',1500.00,1800.00,'2026-06-29 18:40:43'),(5,'BM-20260704045410','beli sticker',-199,'pcs',53000000.00,63600000.00,'2026-07-04 04:54:10'),(6,'BM-20260704050205','beli sticker',-199,'pcs',53.00,63.60,'2026-07-04 05:02:05'),(7,'BM-20260704050232','beli sticker',0,'pack',265000.00,318000.00,'2026-07-04 05:02:32'),(8,'BM-20260704052511','sticker',-88,'pack',2700000.00,3240000.00,'2026-07-04 05:25:11'),(9,'BM-20260704061235','sticker',63,'pack',160000.00,192000.00,'2026-07-04 06:12:35'),(10,'BM-20260704061539','kertas HVS A4',247,'pack',52000.00,62400.00,'2026-07-04 06:15:39'),(11,'PRD-20260707121019','brand promosi cetaphill',250,'pcs',3200.00,3840.00,'2026-07-07 12:10:19'),(12,'BM-20260707142144','honor heri',1,'pcs',15000000.00,18000000.00,'2026-07-07 14:21:44'),(13,'BM-20260707142307','banner',-16,'pcs',100000.00,120000.00,'2026-07-07 14:23:07'),(14,'PRD-20260707142541','design fotocopy family',1,'pcs',100000.00,120000.00,'2026-07-07 14:25:41'),(15,'BM-20260707145243','sticker',-80,'pcs',10000.00,12000.00,'2026-07-07 14:52:43'),(16,'PRD-20260707145437','sticker setapchil',10,'pcs',10000.00,12000.00,'2026-07-07 14:54:37'),(17,'PRD-20260707150342','sticker fotocopy family',10,'pcs',10000.00,12000.00,'2026-07-07 15:03:42'),(18,'BM-20260707151354','sticker',-60,'pcs',5000.00,6000.00,'2026-07-07 15:13:54'),(19,'PRD-20260707151531','promo cetaphill',10,'pcs',5000.00,6000.00,'2026-07-07 15:15:31'),(20,'BM-20260801085605','pulpen',0,'pcs',5000.00,6000.00,'2026-08-01 08:56:05'),(21,'PRD-20260801085801','desain pulpen',20,'pcs',5000.00,6000.00,'2026-08-01 08:58:01'),(22,'BM-20260817083933','bayar listrik bulanan',1,'pcs',700000.00,840000.00,'2026-08-17 08:39:33'),(23,'BM-20260817084022','gajian yakub',1,'pcs',4200000.00,5040000.00,'2026-08-17 08:40:22'),(24,'BM-20260817084059','gaji rifki',1,'pcs',3500000.00,4200000.00,'2026-08-17 08:40:59'),(25,'SHJ 0044215098','banner',0,'pcs',120000.00,144000.00,'2026-08-17 08:42:50'),(26,'111','sticker',-80,'pcs',150000.00,180000.00,'2026-08-17 08:57:57'),(27,'PRD-20260817090248','sticker wardah',150,'pcs',10000.00,12000.00,'2026-08-17 09:02:48'),(28,'SGC03PWK','sticker',65,'karton',140000.00,168000.00,'2026-08-17 09:21:16'),(30,'PRD-20260817092712','sticker wardah',1200,'pcs',666.67,800.00,'2026-08-17 09:27:12'),(31,'BM-20260817093230','bayar listrik',1,'pcs',1200000.00,1440000.00,'2026-08-17 09:32:30'),(32,'BM-20260817093328','gaji yakub',1,'pcs',4200000.00,5040000.00,'2026-08-17 09:33:28');
/*!40000 ALTER TABLE `stok_barang` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `role` enum('admin') DEFAULT 'admin',
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (3,'zida urwa1','$2y$10$d3Y1VjOssofSeAbMXZVnv.p.gS4n85Tt/5ZU/N65OpnEt9vyiw93W','Zida Urwa','admin',NULL,'2026-04-09 22:16:42','2026-07-12 14:29:55'),(4,'jajat1','$2y$10$IDRI.m4Eq.JRDynNBGNoWuLmUCoSzzXXTcRt6c1dS6E334KAl4zc2','jajat','admin','1783475163_WhatsApp Image 2026-02-16 at 15.42.31 (1).jpeg','2026-07-07 18:37:26','2026-07-12 14:29:55');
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

-- Dump completed on 2026-08-17 17:15:36
