-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: db_shopease
-- ------------------------------------------------------
-- Server version	8.4.3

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

--
-- Table structure for table `addresses`
--

DROP TABLE IF EXISTS `addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `addresses` (
  `id_address` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `recipient_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `address` text COLLATE utf8mb4_general_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `province` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `postal_code` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_address`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `fk_address_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `addresses`
--

LOCK TABLES `addresses` WRITE;
/*!40000 ALTER TABLE `addresses` DISABLE KEYS */;
INSERT INTO `addresses` VALUES (1,3,'Budi Santoso','081312345678','Jl. Dharmahusada Indah No. 12, Mulyorejo','Surabaya','Jawa Timur','60115',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(2,4,'Siti Aminah','085698765432','Jl. Raya Darmo No. 88, Wonokromo','Surabaya','Jawa Timur','60241',1,'2026-12-13 14:55:14','2026-12-13 14:55:14');
/*!40000 ALTER TABLE `addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id_cart_item` int unsigned NOT NULL AUTO_INCREMENT,
  `id_cart` int unsigned NOT NULL,
  `id_product` int unsigned NOT NULL,
  `quantity` int unsigned NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_cart_item`),
  UNIQUE KEY `unique_cart_product` (`id_cart`,`id_product`),
  KEY `fk_cartitem_product` (`id_product`),
  CONSTRAINT `fk_cartitem_cart` FOREIGN KEY (`id_cart`) REFERENCES `carts` (`id_cart`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_cartitem_product` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id_cart` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_cart`),
  UNIQUE KEY `id_user` (`id_user`),
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id_category` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_category`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Elektronik','elektronik','Perangkat elektronik, audio, dan gadget modern berkualitas tinggi.',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(2,'Fashion','fashion','Koleksi pakaian, jaket, dan sepatu kasual terkini.',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(3,'Aksesoris','aksesoris','Jam tangan, tas, dompet, dan pelengkap gaya harian.',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(4,'Olahraga','olahraga','Perlengkapan fitness, lari, dan aktivitas luar ruangan.',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(5,'Rumah Tangga','rumah-tangga','Peralatan rumah tangga dan dekorasi fungsional minimalis.',1,'2026-12-13 14:55:14','2026-12-13 14:55:14');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `version` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `class` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `namespace` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL,
  `batch` int unsigned NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2026-11-04-000001','App\\Database\\Migrations\\CreateShopEaseSchema','default','App',1797148514,1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id_order_item` int unsigned NOT NULL AUTO_INCREMENT,
  `id_order` int unsigned NOT NULL,
  `id_product` int unsigned DEFAULT NULL,
  `product_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` int unsigned NOT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_order_item`),
  KEY `id_order` (`id_order`),
  KEY `id_product` (`id_product`),
  CONSTRAINT `fk_orderitem_order` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_orderitem_product` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,'Wireless Headphone Pro',349000.00,1,349000.00,'2026-12-09 10:15:00'),(2,1,3,'Mouse Wireless Ergonomis',185000.00,2,370000.00,'2026-12-09 10:15:00'),(3,2,5,'Sneakers Casual Urban',389000.00,1,389000.00,'2026-12-11 14:30:00'),(4,2,9,'Smart Watch Series S',499000.00,1,499000.00,'2026-12-11 14:30:00'),(5,3,2,'Mechanical Keyboard RGB',525000.00,1,525000.00,'2026-12-12 09:45:00'),(6,4,10,'Tas Ransel Laptop 15.6\"',295000.00,1,295000.00,'2026-12-13 12:55:14'),(7,4,11,'Dompet Kulit Minimalis',125000.00,1,125000.00,'2026-12-13 12:55:14');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_logs`
--

DROP TABLE IF EXISTS `order_status_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_status_logs` (
  `id_log` int unsigned NOT NULL AUTO_INCREMENT,
  `id_order` int unsigned NOT NULL,
  `old_status` varchar(40) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `new_status` varchar(40) COLLATE utf8mb4_general_ci NOT NULL,
  `changed_by` int unsigned DEFAULT NULL,
  `note` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  KEY `fk_log_user` (`changed_by`),
  KEY `id_order` (`id_order`),
  CONSTRAINT `fk_log_order` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_log_user` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_logs`
--

LOCK TABLES `order_status_logs` WRITE;
/*!40000 ALTER TABLE `order_status_logs` DISABLE KEYS */;
INSERT INTO `order_status_logs` VALUES (1,1,NULL,'completed',1,'Data transaksi awal (seeder).','2026-12-09 10:15:00'),(2,2,NULL,'shipped',1,'Data transaksi awal (seeder).','2026-12-11 14:30:00'),(3,3,NULL,'processing',1,'Data transaksi awal (seeder).','2026-12-12 09:45:00'),(4,4,NULL,'waiting_verification',1,'Data transaksi awal (seeder).','2026-12-13 12:55:14');
/*!40000 ALTER TABLE `order_status_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id_order` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL,
  `id_address` int unsigned DEFAULT NULL,
  `order_number` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `order_date` datetime NOT NULL,
  `recipient_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `recipient_phone` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `shipping_address` text COLLATE utf8mb4_general_ci NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `order_status` enum('pending_payment','waiting_verification','processing','shipped','completed','cancelled') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending_payment',
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_order`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `fk_order_address` (`id_address`),
  KEY `id_user` (`id_user`),
  KEY `order_status` (`order_status`),
  KEY `order_date` (`order_date`),
  CONSTRAINT `fk_order_address` FOREIGN KEY (`id_address`) REFERENCES `addresses` (`id_address`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_order_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,3,1,'SE-20261209-0001','2026-12-09 10:15:00','Budi Santoso','081312345678','Jl. Dharmahusada Indah No. 12, Surabaya, Surabaya, Jawa Timur',719000.00,15000.00,734000.00,'completed','Pesanan contoh untuk demonstrasi ShopEase.','2026-12-09 10:15:00','2026-12-09 10:15:00'),(2,4,2,'SE-20261211-0002','2026-12-11 14:30:00','Siti Aminah','085698765432','Jl. Raya Darmo No. 88, Surabaya, Surabaya, Jawa Timur',888000.00,15000.00,903000.00,'shipped','Pesanan contoh untuk demonstrasi ShopEase.','2026-12-11 14:30:00','2026-12-11 14:30:00'),(3,3,1,'SE-20261212-0003','2026-12-12 09:45:00','Budi Santoso','081312345678','Jl. Dharmahusada Indah No. 12, Surabaya, Surabaya, Jawa Timur',525000.00,15000.00,540000.00,'processing','Pesanan contoh untuk demonstrasi ShopEase.','2026-12-12 09:45:00','2026-12-12 09:45:00'),(4,4,2,'SE-20261213-0004','2026-12-13 12:55:14','Siti Aminah','085698765432','Jl. Raya Darmo No. 88, Surabaya, Surabaya, Jawa Timur',420000.00,15000.00,435000.00,'waiting_verification','Pesanan contoh untuk demonstrasi ShopEase.','2026-12-13 12:55:14','2026-12-13 12:55:14');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id_payment` int unsigned NOT NULL AUTO_INCREMENT,
  `id_order` int unsigned NOT NULL,
  `method` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Transfer Bank Manual',
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `proof_file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `payment_status` enum('unpaid','submitted','verified','rejected') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'unpaid',
  `rejection_reason` text COLLATE utf8mb4_general_ci,
  `verified_by` int unsigned DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_payment`),
  UNIQUE KEY `id_order` (`id_order`),
  KEY `fk_payment_verifier` (`verified_by`),
  KEY `payment_status` (`payment_status`),
  CONSTRAINT `fk_payment_order` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_payment_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'Transfer Bank BCA',734000.00,'sample_proof_transfer.png','verified',NULL,1,'2026-12-09 10:15:00','2026-12-09 10:15:00','2026-12-09 10:15:00'),(2,2,'Transfer Bank BCA',903000.00,'sample_proof_transfer.png','verified',NULL,1,'2026-12-11 14:30:00','2026-12-11 14:30:00','2026-12-11 14:30:00'),(3,3,'Transfer Bank BCA',540000.00,'sample_proof_transfer.png','verified',NULL,1,'2026-12-12 09:45:00','2026-12-12 09:45:00','2026-12-12 09:45:00'),(4,4,'Transfer Bank BCA',435000.00,'sample_proof_transfer.png','submitted',NULL,NULL,NULL,'2026-12-13 12:55:14','2026-12-13 12:55:14');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id_image` int unsigned NOT NULL AUTO_INCREMENT,
  `id_product` int unsigned NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_image`),
  KEY `id_product` (`id_product`),
  CONSTRAINT `fk_image_product` FOREIGN KEY (`id_product`) REFERENCES `products` (`id_product`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,1,'wireless-headphone-pro.png',1,'2026-12-13 14:55:14'),(2,2,'mechanical-keyboard-rgb.png',1,'2026-12-13 14:55:14'),(3,3,'mouse-wireless-ergonomis.png',1,'2026-12-13 14:55:14'),(4,4,'portable-bluetooth-speaker.png',1,'2026-12-13 14:55:14'),(5,5,'sneakers-casual-urban.png',1,'2026-12-13 14:55:14'),(6,6,'jaket-bomber-windbreaker.png',1,'2026-12-13 14:55:14'),(7,7,'kemeja-linen-oversize.png',1,'2026-12-13 14:55:14'),(8,8,'celana-chino-slim-fit.png',1,'2026-12-13 14:55:14'),(9,9,'smart-watch-series-s.png',1,'2026-12-13 14:55:14'),(10,10,'tas-ransel-laptop-15.png',1,'2026-12-13 14:55:14'),(11,11,'dompet-kulit-minimalis.png',1,'2026-12-13 14:55:14'),(12,12,'matras-yoga-anti-slip.png',1,'2026-12-13 14:55:14'),(13,13,'botol-minum-insulated-750ml.png',1,'2026-12-13 14:55:14'),(14,14,'resistance-band-set.png',1,'2026-12-13 14:55:14'),(15,15,'lampu-meja-led-minimalis.png',1,'2026-12-13 14:55:14'),(16,16,'coffee-french-press-600ml.png',1,'2026-12-13 14:55:14');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id_product` int unsigned NOT NULL AUTO_INCREMENT,
  `id_category` int unsigned NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `slug` varchar(180) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stock` int unsigned NOT NULL DEFAULT '0',
  `status` enum('tersedia','tidak_tersedia') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'tersedia',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_product`),
  UNIQUE KEY `slug` (`slug`),
  KEY `id_category` (`id_category`),
  KEY `name` (`name`),
  KEY `status` (`status`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`id_category`) REFERENCES `categories` (`id_category`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'Wireless Headphone Pro','wireless-headphone-pro','Headphone Bluetooth 5.3 dengan Active Noise Cancellation dan daya tahan baterai 40 jam.',349000.00,25,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(2,1,'Mechanical Keyboard RGB','mechanical-keyboard-rgb','Keyboard mekanikal 75% hot-swappable dengan switch tactile dan lampu latar RGB.',525000.00,18,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(3,1,'Mouse Wireless Ergonomis','mouse-wireless-ergonomis','Mouse nirkabel dual-mode Bluetooth & 2.4GHz dengan sensor presisi 4000 DPI.',185000.00,30,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(4,1,'Portable Bluetooth Speaker','portable-bluetooth-speaker','Speaker portabel tahan air IPX6 dengan bass mendalam untuk indoor maupun outdoor.',279000.00,14,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(5,2,'Sneakers Casual Urban','sneakers-casual-urban','Sepatu sneakers ringan berbahan mesh breathable dengan sol empuk untuk aktivitas harian.',389000.00,20,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(6,2,'Jaket Bomber Windbreaker','jaket-bomber-windbreaker','Jaket tahan angin berbahan parasut premium dengan lapisan dalam lembut dan kantong resleting.',265000.00,15,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(7,2,'Kemeja Linen Oversize','kemeja-linen-oversize','Kemeja katun linen adem dengan potongan modern cocok untuk gaya kasual maupun semi-formal.',175000.00,22,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(8,2,'Celana Chino Slim Fit','celana-chino-slim-fit','Celana panjang chino stretch nyaman dipakai sepanjang hari dengan jahitan rapi.',219000.00,4,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(9,3,'Smart Watch Series S','smart-watch-series-s','Jam tangan pintar layar AMOLED 1.43 inci, monitor detak jantung, dan notifikasi pintar.',499000.00,12,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(10,3,'Tas Ransel Laptop 15.6\"','tas-ransel-laptop-15','Backpack anti-air dengan kompartemen khusus laptop 15.6 inci dan port pengisian USB.',295000.00,19,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(11,3,'Dompet Kulit Minimalis','dompet-kulit-minimalis','Dompet slim berbahan kulit sintetis premium dengan perlindungan RFID blocking.',125000.00,35,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(12,4,'Matras Yoga Anti-Slip 8mm','matras-yoga-anti-slip','Matras yoga TPE ramah lingkungan ketebalan 8mm dilengkapi tali pembawa praktis.',165000.00,24,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(13,4,'Botol Minum Insulated 750ml','botol-minum-insulated-750ml','Tumbler stainless steel vacuum insulated menjaga suhu dingin 24 jam dan panas 12 jam.',149000.00,3,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(14,4,'Resistance Band Set 5 Level','resistance-band-set','Set 5 pita elastis latihan kekuatan otot dengan kantong penyimpanan portabel.',115000.00,0,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(15,5,'Lampu Meja LED Minimalis','lampu-meja-led-minimalis','Lampu belajar LED touch dimmer 3 mode warna ramah mata dengan desain elegan.',159000.00,16,'tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14'),(16,5,'Coffee French Press 600ml (Arsip)','coffee-french-press-600ml','Alat seduh kopi kaca borosilikat tahan panas (produk nonaktif untuk pengujian BR-002).',135000.00,8,'tidak_tersedia','2026-12-13 14:55:14','2026-12-13 14:55:14');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shipments`
--

DROP TABLE IF EXISTS `shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shipments` (
  `id_shipment` int unsigned NOT NULL AUTO_INCREMENT,
  `id_order` int unsigned NOT NULL,
  `courier` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tracking_number` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `shipment_status` enum('pending','packed','shipped','delivered') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `shipped_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `updated_by` int unsigned DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_shipment`),
  UNIQUE KEY `id_order` (`id_order`),
  KEY `fk_shipment_updater` (`updated_by`),
  CONSTRAINT `fk_shipment_order` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_shipment_updater` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shipments`
--

LOCK TABLES `shipments` WRITE;
/*!40000 ALTER TABLE `shipments` DISABLE KEYS */;
INSERT INTO `shipments` VALUES (1,1,'JNE Reguler','JNE8823100491','delivered','2026-12-09 10:15:00','2026-12-13 14:55:14',2,'2026-12-09 10:15:00','2026-12-09 10:15:00'),(2,2,'J&T Express','JP9904412038','shipped','2026-12-11 14:30:00',NULL,2,'2026-12-11 14:30:00','2026-12-11 14:30:00'),(3,3,'SiCepat REG',NULL,'packed',NULL,NULL,2,'2026-12-12 09:45:00','2026-12-12 09:45:00'),(4,4,NULL,NULL,'pending',NULL,NULL,NULL,'2026-12-13 12:55:14','2026-12-13 12:55:14');
/*!40000 ALTER TABLE `shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `role` enum('customer','admin','operator') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'customer',
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_general_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`),
  KEY `role` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator ShopEase','admin@shopease.com','$2y$10$9kjPlfaGDqRUnplYixmpJuoRBXOSCyY3IKibf53ClqbDyHZ8WyIxa','admin','081100001111','Jl. Teknik Kimia No. 1, Sukolilo, Surabaya',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(2,'Operator Gudang ShopEase','operator@shopease.com','$2y$10$pmxksjvg6EIwqPUEBC..bufAjnUTPgREQwHNa09Aiji1YJWmF0Uy.','operator','081200002222','Jl. Arief Rahman Hakim No. 45, Surabaya',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(3,'Budi Santoso','budi@shopease.com','$2y$10$ATIvc1h6trVVGMbZfdD5ne6smm8qsVMn2pHYOkj2diC74ZeCFL9OK','customer','081312345678','Jl. Dharmahusada Indah No. 12, Surabaya',1,'2026-12-13 14:55:14','2026-12-13 14:55:14'),(4,'Siti Aminah','siti@shopease.com','$2y$10$7uK0fbQ/FwvwAqZOdndjluSVEB7MIEqQf6DD9N9gj9QwlVz/CFwp.','customer','085698765432','Jl. Raya Darmo No. 88, Surabaya',1,'2026-12-13 14:55:14','2026-12-13 14:55:14');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_shopease'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 15:02:17
