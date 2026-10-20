-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: premium_tech_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `admin_logs`
--

DROP TABLE IF EXISTS `admin_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` int(10) unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `target_type` varchar(50) NOT NULL,
  `target_id` int(10) unsigned DEFAULT NULL,
  `description` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_admin_logs_admin` (`admin_id`),
  KEY `idx_admin_logs_action` (`action`),
  KEY `idx_admin_logs_target` (`target_type`,`target_id`),
  KEY `idx_admin_logs_created` (`created_at`),
  CONSTRAINT `fk_admin_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=427 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_logs`
--

LOCK TABLES `admin_logs` WRITE;
/*!40000 ALTER TABLE `admin_logs` DISABLE KEYS */;
INSERT INTO `admin_logs` VALUES (92,1,'cleanup','database',0,'Cleaned all fake, demo and QA test data. Retained real catalog and admin.','127.0.0.1',NULL,'2026-10-08 13:24:52'),(93,1,'update_status','product',1,'Changed product status to \'draft\'','::1',NULL,'2026-10-08 13:28:23'),(94,1,'update_status','product',1,'Changed product status to \'published\'','::1',NULL,'2026-10-08 13:28:25'),(95,1,'update','product',1,'Updated product \'Iphone 18 Pro Max\' (SKU: TECH-NJQN3F)','::1',NULL,'2026-10-08 13:29:56'),(96,1,'delete','category',114,'Deleted category \'Laptops & MacBooks\'','::1',NULL,'2026-10-08 13:31:08'),(97,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-08 14:03:59'),(98,1,'create','category',116,'Created category \'Laptops & Computers\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(99,1,'create','category',117,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(100,1,'create','category',118,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(101,1,'update','category',116,'Updated category \'Laptops & Ultrabooks\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(102,1,'toggle_status','category',118,'Changed category \'Gaming Laptops\' status to inactive','127.0.0.1',NULL,'2026-10-08 14:04:01'),(103,1,'toggle_status','category',118,'Changed category \'Gaming Laptops\' status to active','127.0.0.1',NULL,'2026-10-08 14:04:01'),(104,1,'delete','category',118,'Deleted category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(105,1,'create','brand',65,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(106,1,'create','brand',66,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(107,1,'update','brand',65,'Updated brand \'TestBrand\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(108,1,'toggle_status','brand',66,'Changed brand \'TestBrand Inc\' status to inactive','127.0.0.1',NULL,'2026-10-08 14:04:01'),(109,1,'delete','brand',66,'Deleted brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-08 14:04:01'),(110,1,'create','category',119,'Created category \'Test Laptops\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(111,1,'create_group','specification',143,'Created specification group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(112,1,'create_group','specification',144,'Created specification group \'Test General Attributes\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(113,1,'create_field','specification',381,'Created specification field \'Processor Model\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(114,1,'create_field','specification',382,'Created specification field \'Core Count\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(115,1,'create_field','specification',383,'Created specification field \'RAM Type\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(116,1,'create_field','specification',384,'Created specification field \'Has Thunderbolt\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(117,1,'assign_specs','specification',114,'Updated 4 specification values for product #114','127.0.0.1',NULL,'2026-10-08 14:04:02'),(118,1,'update_field','specification',381,'Updated specification field \'CPU / Processor Model\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(119,1,'delete_field','specification',384,'Deleted specification field \'Has Thunderbolt\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(120,1,'delete_group','specification',144,'Deleted specification group \'Test General Attributes\'','127.0.0.1',NULL,'2026-10-08 14:04:02'),(121,1,'create','category',120,'Created category \'Test Prod Category\'','127.0.0.1',NULL,'2026-10-08 14:04:03'),(122,1,'create','brand',67,'Created brand \'Test Prod Brand\'','127.0.0.1',NULL,'2026-10-08 14:04:03'),(123,1,'create_group','specification',145,'Created specification group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-08 14:04:03'),(124,1,'create_field','specification',385,'Created specification field \'Processor Model\' in group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-08 14:04:03'),(125,1,'create','product',115,'Created product \'Test Prod Flagship Laptop\' (SKU: TECH-12EE81A5)','127.0.0.1',NULL,'2026-10-08 14:04:03'),(126,1,'update','product',115,'Updated product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-12EE81A5)','127.0.0.1',NULL,'2026-10-08 14:04:03'),(127,1,'create','product',163,'Created product \'Test Product Archived Over Limit\' (SKU: TECH-CDCDFD77)','127.0.0.1',NULL,'2026-10-08 14:04:03'),(128,1,'delete','product',115,'Archived product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-12EE81A5)','127.0.0.1',NULL,'2026-10-08 14:04:03'),(129,1,'create','product',164,'Created product \'Test Router Laptop Pro\' (SKU: TECH-71E1B2F5)','127.0.0.1',NULL,'2026-10-08 14:04:03'),(130,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-08 14:42:15'),(131,1,'create','product',167,'Created product \'QA Flagship Workstation 1791448935\' (SKU: TECH-FA90B3B8)','127.0.0.1',NULL,'2026-10-08 14:42:15'),(132,1,'update_status','product',167,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-08 14:42:15'),(133,1,'adjust_stock','inventory',167,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-08 14:42:15'),(134,1,'update_threshold','inventory',167,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-08 14:42:15'),(135,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-08 14:42:15'),(136,1,'delete','category',119,'Deleted category \'Test Laptops\'','::1',NULL,'2026-10-09 19:08:18'),(137,1,'delete','category',121,'Deleted category \'Laptops & MacBooks\'','::1',NULL,'2026-10-09 19:08:21'),(138,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-10 12:34:17'),(139,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-10 12:39:21'),(140,1,'create','category',123,'Created category \'Laptops & Computers\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(141,1,'create','category',124,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(142,1,'create','category',125,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(143,1,'update','category',123,'Updated category \'Laptops & Ultrabooks\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(144,1,'toggle_status','category',125,'Changed category \'Gaming Laptops\' status to inactive','127.0.0.1',NULL,'2026-10-10 12:39:22'),(145,1,'toggle_status','category',125,'Changed category \'Gaming Laptops\' status to active','127.0.0.1',NULL,'2026-10-10 12:39:22'),(146,1,'delete','category',125,'Deleted category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(147,1,'create','brand',69,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(148,1,'create','brand',70,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(149,1,'update','brand',69,'Updated brand \'TestBrand\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(150,1,'toggle_status','brand',70,'Changed brand \'TestBrand Inc\' status to inactive','127.0.0.1',NULL,'2026-10-10 12:39:22'),(151,1,'delete','brand',70,'Deleted brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-10 12:39:22'),(152,1,'create','category',126,'Created category \'Test Laptops\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(153,1,'create_group','specification',147,'Created specification group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(154,1,'create_group','specification',148,'Created specification group \'Test General Attributes\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(155,1,'create_field','specification',387,'Created specification field \'Processor Model\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(156,1,'create_field','specification',388,'Created specification field \'Core Count\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(157,1,'create_field','specification',389,'Created specification field \'RAM Type\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(158,1,'create_field','specification',390,'Created specification field \'Has Thunderbolt\' in group \'Processor & Platform\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(159,1,'assign_specs','specification',171,'Updated 4 specification values for product #171','127.0.0.1',NULL,'2026-10-10 12:39:23'),(160,1,'update_field','specification',387,'Updated specification field \'CPU / Processor Model\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(161,1,'delete_field','specification',390,'Deleted specification field \'Has Thunderbolt\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(162,1,'delete_group','specification',148,'Deleted specification group \'Test General Attributes\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(163,1,'create','category',127,'Created category \'Test Prod Category\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(164,1,'create','brand',71,'Created brand \'Test Prod Brand\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(165,1,'create_group','specification',149,'Created specification group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(166,1,'create_field','specification',391,'Created specification field \'Processor Model\' in group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-10 12:39:23'),(167,1,'create','product',172,'Created product \'Test Prod Flagship Laptop\' (SKU: TECH-8497A1F6)','127.0.0.1',NULL,'2026-10-10 12:39:23'),(168,1,'update','product',172,'Updated product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-8497A1F6)','127.0.0.1',NULL,'2026-10-10 12:39:23'),(169,1,'create','product',220,'Created product \'Test Product Archived Over Limit\' (SKU: TECH-1867BD3B)','127.0.0.1',NULL,'2026-10-10 12:39:24'),(170,1,'delete','product',172,'Archived product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-8497A1F6)','127.0.0.1',NULL,'2026-10-10 12:39:24'),(171,1,'create','product',221,'Created product \'Test Router Laptop Pro\' (SKU: TECH-72312483)','127.0.0.1',NULL,'2026-10-10 12:39:24'),(172,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-10 12:39:39'),(173,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-10 12:39:40'),(174,1,'create','product',225,'Created product \'QA Flagship Workstation 1791614380\' (SKU: TECH-8B1783D9)','127.0.0.1',NULL,'2026-10-10 12:39:40'),(175,1,'update_status','product',225,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-10 12:39:40'),(176,1,'adjust_stock','inventory',225,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-10 12:39:40'),(177,1,'update_threshold','inventory',225,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-10 12:39:40'),(178,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-10 12:39:41'),(179,1,'delete','product',224,'Archived product \'ZiniPay Webhook RTX 5080\' (SKU: GPU-5080-6ac9dda09755b)','::1',NULL,'2026-10-10 06:55:27'),(180,1,'delete','product',223,'Archived product \'OOS Flagship Lens\' (SKU: SKU-OOS-CHK)','::1',NULL,'2026-10-10 06:55:30'),(181,1,'delete','product',171,'Archived product \'MacBook Pro 16 M3\' (SKU: SPEC-PROD-6ac9dd9b3a707)','::1',NULL,'2026-10-10 06:55:33'),(182,1,'delete','product',225,'Archived product \'QA Flagship Workstation 1791614380\' (SKU: TECH-8B1783D9)','::1',NULL,'2026-10-10 06:55:36'),(183,1,'delete','product',222,'Archived product \'Pro Wireless Headset\' (SKU: SKU-HEADSET-CHK)','::1',NULL,'2026-10-10 06:55:40'),(184,1,'delete','category',128,'Deleted category \'Laptops & MacBooks\'','::1',NULL,'2026-10-10 06:55:49'),(185,1,'delete','category',126,'Deleted category \'Test Laptops\'','::1',NULL,'2026-10-10 06:55:52'),(186,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-11 15:27:58'),(187,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-11 15:32:33'),(188,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-11 15:48:41'),(189,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 12:32:19'),(190,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 12:49:40'),(191,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 14:23:39'),(192,1,'create','product',233,'Created product \'QA Flagship Workstation 1791815020\' (SKU: TECH-6022C6FE)','127.0.0.1',NULL,'2026-10-12 14:23:40'),(193,1,'update_status','product',233,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 14:23:40'),(194,1,'adjust_stock','inventory',233,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 14:23:40'),(195,1,'update_threshold','inventory',233,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 14:23:40'),(196,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 14:23:41'),(197,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 14:36:49'),(198,1,'create','product',234,'Created product \'QA Flagship Workstation 1791815809\' (SKU: TECH-FCCF08DB)','127.0.0.1',NULL,'2026-10-12 14:36:49'),(199,1,'update_status','product',234,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 14:36:49'),(200,1,'adjust_stock','inventory',234,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 14:36:49'),(201,1,'update_threshold','inventory',234,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 14:36:49'),(202,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 14:36:49'),(203,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 14:43:31'),(204,1,'create','product',235,'Created product \'QA Flagship Workstation 1791816211\' (SKU: TECH-A638C885)','127.0.0.1',NULL,'2026-10-12 14:43:31'),(205,1,'update_status','product',235,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 14:43:31'),(206,1,'adjust_stock','inventory',235,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 14:43:31'),(207,1,'update_threshold','inventory',235,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 14:43:31'),(208,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 14:43:32'),(209,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 14:49:53'),(210,1,'create','product',236,'Created product \'QA Flagship Workstation 1791816593\' (SKU: TECH-10BD5847)','127.0.0.1',NULL,'2026-10-12 14:49:53'),(211,1,'update_status','product',236,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 14:49:53'),(212,1,'adjust_stock','inventory',236,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 14:49:53'),(213,1,'update_threshold','inventory',236,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 14:49:53'),(214,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 14:49:54'),(215,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 16:25:20'),(216,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 16:25:25'),(217,1,'create','product',237,'Created product \'QA Flagship Workstation 1791822325\' (SKU: TECH-27048FB5)','127.0.0.1',NULL,'2026-10-12 16:25:25'),(218,1,'update_status','product',237,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 16:25:25'),(219,1,'adjust_stock','inventory',237,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 16:25:25'),(220,1,'update_threshold','inventory',237,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 16:25:25'),(221,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 16:25:25'),(222,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-12 16:29:25'),(223,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 16:43:36'),(224,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 16:43:43'),(225,1,'create','product',238,'Created product \'QA Flagship Workstation 1791823423\' (SKU: TECH-A92D4268)','127.0.0.1',NULL,'2026-10-12 16:43:43'),(226,1,'update_status','product',238,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 16:43:44'),(227,1,'adjust_stock','inventory',238,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 16:43:44'),(228,1,'update_threshold','inventory',238,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 16:43:44'),(229,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 16:43:44'),(230,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-12 16:46:26'),(231,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-12 16:46:57'),(232,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 16:58:29'),(233,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 16:58:34'),(234,1,'create','product',239,'Created product \'QA Flagship Workstation 1791824314\' (SKU: TECH-3E4AEA11)','127.0.0.1',NULL,'2026-10-12 16:58:34'),(235,1,'update_status','product',239,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 16:58:34'),(236,1,'adjust_stock','inventory',239,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 16:58:34'),(237,1,'update_threshold','inventory',239,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 16:58:35'),(238,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 16:58:35'),(239,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:01:58'),(240,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:02:29'),(241,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 17:02:33'),(242,1,'create','product',240,'Created product \'QA Flagship Workstation 1791824553\' (SKU: TECH-713F0160)','127.0.0.1',NULL,'2026-10-12 17:02:33'),(243,1,'update_status','product',240,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 17:02:33'),(244,1,'adjust_stock','inventory',240,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 17:02:33'),(245,1,'update_threshold','inventory',240,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 17:02:33'),(246,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:02:33'),(247,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-12 17:04:42'),(248,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:10:51'),(249,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 17:10:55'),(250,1,'create','product',241,'Created product \'QA Flagship Workstation 1791825055\' (SKU: TECH-58C5305C)','127.0.0.1',NULL,'2026-10-12 17:10:55'),(251,1,'update_status','product',241,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 17:10:55'),(252,1,'adjust_stock','inventory',241,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 17:10:55'),(253,1,'update_threshold','inventory',241,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 17:10:55'),(254,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:10:55'),(255,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-12 17:13:10'),(256,1,'settings_update_commerce','settings',0,'Updated configuration for commerce settings.','::1',NULL,'2026-10-12 17:28:31'),(257,1,'settings_update_commerce','settings',0,'Updated configuration for commerce settings.','::1',NULL,'2026-10-12 17:28:46'),(258,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:35:30'),(259,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 17:35:36'),(260,1,'create','product',242,'Created product \'QA Flagship Workstation 1791826536\' (SKU: TECH-AB521BCD)','127.0.0.1',NULL,'2026-10-12 17:35:36'),(261,1,'update_status','product',242,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 17:35:36'),(262,1,'adjust_stock','inventory',242,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 17:35:36'),(263,1,'update_threshold','inventory',242,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 17:35:36'),(264,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:35:36'),(265,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:42:32'),(266,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 17:42:37'),(267,1,'create','product',243,'Created product \'QA Flagship Workstation 1791826957\' (SKU: TECH-0E77BC83)','127.0.0.1',NULL,'2026-10-12 17:42:37'),(268,1,'update_status','product',243,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 17:42:38'),(269,1,'adjust_stock','inventory',243,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 17:42:38'),(270,1,'update_threshold','inventory',243,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 17:42:38'),(271,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:42:38'),(272,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:49:42'),(273,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-12 17:49:48'),(274,1,'create','product',244,'Created product \'QA Flagship Workstation 1791827388\' (SKU: TECH-DA5C10D8)','127.0.0.1',NULL,'2026-10-12 17:49:48'),(275,1,'update_status','product',244,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-12 17:49:48'),(276,1,'adjust_stock','inventory',244,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-12 17:49:48'),(277,1,'update_threshold','inventory',244,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-12 17:49:48'),(278,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-12 17:49:48'),(279,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-13 08:20:42'),(280,1,'settings_update_general','settings',0,'Updated configuration for general settings.','::1',NULL,'2026-10-13 08:21:04'),(281,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 08:28:01'),(282,1,'create','category',130,'Created category \'Test Prod Category\'','127.0.0.1',NULL,'2026-10-13 08:28:06'),(283,1,'create','brand',72,'Created brand \'Test Prod Brand\'','127.0.0.1',NULL,'2026-10-13 08:28:06'),(284,1,'create_group','specification',151,'Created specification group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-13 08:28:06'),(285,1,'create_field','specification',394,'Created specification field \'Processor Model\' in group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-13 08:28:06'),(286,1,'create','product',245,'Created product \'Test Prod Flagship Laptop\' (SKU: TECH-011CB175)','127.0.0.1',NULL,'2026-10-13 08:28:06'),(287,1,'update','product',245,'Updated product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-011CB175)','127.0.0.1',NULL,'2026-10-13 08:28:07'),(288,1,'create','product',282,'Created product \'Test Product Archived Over Limit\' (SKU: TECH-E2306376)','127.0.0.1',NULL,'2026-10-13 08:28:07'),(289,1,'delete','product',245,'Archived product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-011CB175)','127.0.0.1',NULL,'2026-10-13 08:28:07'),(290,1,'create','product',283,'Created product \'Test Router Laptop Pro\' (SKU: TECH-264D8822)','127.0.0.1',NULL,'2026-10-13 08:28:07'),(291,1,'create','product',284,'Created product \'Auto Threshold Test Prod 1791880385\' (SKU: TECH-99BBDEB3)','127.0.0.1',NULL,'2026-10-13 08:33:05'),(292,1,'create','product',285,'Created product \'Auto Threshold Test Prod 1791880411\' (SKU: TECH-C3DD83A5)','127.0.0.1',NULL,'2026-10-13 08:33:31'),(293,1,'create','product',286,'Created product \'Empty Threshold Test Prod 1791880412\' (SKU: TECH-3C106D80)','127.0.0.1',NULL,'2026-10-13 08:33:31'),(294,1,'create','product',287,'Created product \'Custom Threshold Test Prod 1791880413\' (SKU: TECH-8489F4F3)','127.0.0.1',NULL,'2026-10-13 08:33:31'),(295,1,'create','product',288,'Created product \'Auto Threshold Test Prod 1791880426\' (SKU: TECH-2085380F)','127.0.0.1',NULL,'2026-10-13 08:33:46'),(296,1,'create','product',289,'Created product \'Empty Threshold Test Prod 1791880427\' (SKU: TECH-9CCBA159)','127.0.0.1',NULL,'2026-10-13 08:33:46'),(297,1,'create','product',290,'Created product \'Custom Threshold Test Prod 1791880428\' (SKU: TECH-7C94E88A)','127.0.0.1',NULL,'2026-10-13 08:33:46'),(298,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 08:33:53'),(299,1,'create','category',131,'Created category \'Test Prod Category\'','127.0.0.1',NULL,'2026-10-13 08:34:00'),(300,1,'create','brand',73,'Created brand \'Test Prod Brand\'','127.0.0.1',NULL,'2026-10-13 08:34:00'),(301,1,'create_group','specification',152,'Created specification group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-13 08:34:00'),(302,1,'create_field','specification',395,'Created specification field \'Processor Model\' in group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-13 08:34:00'),(303,1,'create','product',291,'Created product \'Test Prod Flagship Laptop\' (SKU: TECH-A09BEDBE)','127.0.0.1',NULL,'2026-10-13 08:34:00'),(304,1,'update','product',291,'Updated product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-A09BEDBE)','127.0.0.1',NULL,'2026-10-13 08:34:00'),(305,1,'create','product',324,'Created product \'Test Product Archived Over Limit\' (SKU: TECH-85327693)','127.0.0.1',NULL,'2026-10-13 08:34:00'),(306,1,'delete','product',291,'Archived product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-A09BEDBE)','127.0.0.1',NULL,'2026-10-13 08:34:00'),(307,1,'create','product',325,'Created product \'Test Router Laptop Pro\' (SKU: TECH-4E63797C)','127.0.0.1',NULL,'2026-10-13 08:34:00'),(308,1,'create','product',326,'Created product \'Auto Threshold Test Prod 1791880464\' (SKU: TECH-DE4F2549)','127.0.0.1',NULL,'2026-10-13 08:34:24'),(309,1,'create','product',327,'Created product \'Empty Threshold Test Prod 1791880465\' (SKU: TECH-599119FE)','127.0.0.1',NULL,'2026-10-13 08:34:24'),(310,1,'create','product',328,'Created product \'Custom Threshold Test Prod 1791880466\' (SKU: TECH-32C26EFA)','127.0.0.1',NULL,'2026-10-13 08:34:24'),(311,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 08:35:14'),(312,1,'create','category',132,'Created category \'Test Prod Category\'','127.0.0.1',NULL,'2026-10-13 08:35:24'),(313,1,'create','brand',74,'Created brand \'Test Prod Brand\'','127.0.0.1',NULL,'2026-10-13 08:35:24'),(314,1,'create_group','specification',153,'Created specification group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-13 08:35:24'),(315,1,'create_field','specification',396,'Created specification field \'Processor Model\' in group \'Test Spec Group Performance\'','127.0.0.1',NULL,'2026-10-13 08:35:24'),(316,1,'create','product',329,'Created product \'Test Prod Flagship Laptop\' (SKU: TECH-0871C25F)','127.0.0.1',NULL,'2026-10-13 08:35:24'),(317,1,'update','product',329,'Updated product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-0871C25F)','127.0.0.1',NULL,'2026-10-13 08:35:24'),(318,1,'create','product',362,'Created product \'Test Product Archived Over Limit\' (SKU: TECH-C9355430)','127.0.0.1',NULL,'2026-10-13 08:35:24'),(319,1,'delete','product',329,'Archived product \'Test Prod Flagship Laptop M3 Max Ultra\' (SKU: TECH-0871C25F)','127.0.0.1',NULL,'2026-10-13 08:35:24'),(320,1,'create','product',363,'Created product \'Test Router Laptop Pro\' (SKU: TECH-F6826943)','127.0.0.1',NULL,'2026-10-13 08:35:24'),(321,1,'settings_update_commerce','settings',0,'Updated configuration for commerce settings.','::1',NULL,'2026-10-13 08:36:41'),(322,1,'settings_update_commerce','settings',0,'Updated configuration for commerce settings.','::1',NULL,'2026-10-13 08:36:57'),(323,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 12:50:11'),(324,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 13:22:53'),(325,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 13:29:40'),(326,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 13:33:39'),(327,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 13:41:09'),(328,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 13:55:03'),(329,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 13:55:21'),(330,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 14:23:33'),(331,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 14:34:35'),(332,1,'settings_update_social','settings',0,'Updated configuration for social settings.','::1',NULL,'2026-10-13 14:38:10'),(333,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 14:41:29'),(334,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 15:05:10'),(335,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 16:13:55'),(336,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 16:18:07'),(337,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-13 16:18:16'),(338,1,'create','product',374,'Created product \'QA Flagship Workstation 1791908296\' (SKU: TECH-89F56200)','127.0.0.1',NULL,'2026-10-13 16:18:16'),(339,1,'update_status','product',374,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-13 16:18:16'),(340,1,'adjust_stock','inventory',374,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-13 16:18:16'),(341,1,'update_threshold','inventory',374,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-13 16:18:16'),(342,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-13 16:18:16'),(343,1,'update','category',15,'Updated category \'Accessories\'','::1',NULL,'2026-10-16 18:36:36'),(344,1,'update','category',14,'Updated category \'Smartphone\'','::1',NULL,'2026-10-16 18:38:05'),(345,1,'login','auth',1,'Administrator logged in successfully','::1',NULL,'2026-10-17 07:15:14'),(346,1,'settings_update_social','settings',0,'Updated configuration for social settings.','::1',NULL,'2026-10-17 07:15:43'),(347,1,'settings_update_social','settings',0,'Updated configuration for social settings.','::1',NULL,'2026-10-17 07:15:44'),(348,1,'social_toggle_facebook','settings',0,'Toggled facebook footer visibility to Disabled','::1',NULL,'2026-10-17 07:21:51'),(349,1,'social_toggle_facebook','settings',0,'Toggled facebook footer visibility to Enabled','::1',NULL,'2026-10-17 07:21:51'),(350,1,'social_toggle_facebook','settings',0,'Toggled facebook footer visibility to Disabled','::1',NULL,'2026-10-17 07:23:24'),(351,1,'social_toggle_facebook','settings',0,'Toggled facebook footer visibility to Enabled','::1',NULL,'2026-10-17 07:23:24'),(352,1,'settings_update_social','settings',0,'Updated configuration for social settings.','::1',NULL,'2026-10-17 07:23:24'),(353,1,'social_toggle_youtube','settings',0,'Toggled youtube footer visibility to Enabled','::1',NULL,'2026-10-17 07:23:24'),(354,1,'social_toggle_linkedin','settings',0,'Toggled linkedin footer visibility to Disabled','::1',NULL,'2026-10-17 07:24:29'),(355,1,'create','category',133,'Created category \'Laptops & Computers\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(356,1,'create','category',134,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(357,1,'create','category',135,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(358,1,'update','category',133,'Updated category \'Laptops & Ultrabooks\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(359,1,'toggle_status','category',135,'Changed category \'Gaming Laptops\' status to inactive','127.0.0.1',NULL,'2026-10-17 12:54:35'),(360,1,'toggle_status','category',135,'Changed category \'Gaming Laptops\' status to active','127.0.0.1',NULL,'2026-10-17 12:54:35'),(361,1,'delete','category',135,'Deleted category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(362,1,'create','brand',75,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(363,1,'create','brand',76,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(364,1,'update','brand',75,'Updated brand \'TestBrand\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(365,1,'toggle_status','brand',76,'Changed brand \'TestBrand Inc\' status to inactive','127.0.0.1',NULL,'2026-10-17 12:54:35'),(366,1,'delete','brand',76,'Deleted brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-17 12:54:35'),(367,1,'login','auth',1,'Administrator logged in successfully','::1',NULL,'2026-10-17 13:26:54'),(368,1,'login','auth',1,'Administrator logged in successfully','::1',NULL,'2026-10-17 13:27:06'),(369,1,'create','category',136,'Created category \'Laptops & Computers\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(370,1,'create','category',137,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(371,1,'create','category',138,'Created category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(372,1,'update','category',136,'Updated category \'Laptops & Ultrabooks\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(373,1,'toggle_status','category',138,'Changed category \'Gaming Laptops\' status to inactive','127.0.0.1',NULL,'2026-10-17 14:16:47'),(374,1,'toggle_status','category',138,'Changed category \'Gaming Laptops\' status to active','127.0.0.1',NULL,'2026-10-17 14:16:47'),(375,1,'delete','category',138,'Deleted category \'Gaming Laptops\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(376,1,'create','brand',93,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(377,1,'create','brand',94,'Created brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(378,1,'update','brand',93,'Updated brand \'TestBrand\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(379,1,'toggle_status','brand',94,'Changed brand \'TestBrand Inc\' status to inactive','127.0.0.1',NULL,'2026-10-17 14:16:47'),(380,1,'delete','brand',94,'Deleted brand \'TestBrand Inc\'','127.0.0.1',NULL,'2026-10-17 14:16:47'),(381,1,'create','product',384,'Created product \'MacBook Air M3\' (SKU: TECH-029254AD)','::1',NULL,'2026-10-17 15:36:47'),(382,1,'update','product',384,'Updated product \'MacBook Air M3\' (SKU: TECH-029254AD)','::1',NULL,'2026-10-17 15:39:31'),(383,1,'toggle_featured','product',384,'Updated featured status for \'MacBook Air M3\' to featured','::1',NULL,'2026-10-17 15:39:49'),(384,1,'create','product',385,'Created product \'Test Phone Upload CLI\' (SKU: TECH-46606BB9)','127.0.0.1',NULL,'2026-10-17 15:48:42'),(385,1,'create','product',386,'Created product \'Test Phone Upload CLI\' (SKU: TECH-0210417E)','127.0.0.1',NULL,'2026-10-17 16:01:26'),(386,1,'delete','product',385,'Archived product \'Test Phone Upload CLI\' (SKU: TECH-46606BB9)','::1',NULL,'2026-10-17 16:02:29'),(387,1,'update','product',384,'Updated product \'MacBook Air M3\' (SKU: TECH-029254AD)','::1',NULL,'2026-10-17 16:02:50'),(388,1,'update','product',384,'Updated product \'MacBook Air M3\' (SKU: TECH-029254AD)','::1',NULL,'2026-10-17 16:02:58'),(389,1,'toggle_featured','product',384,'Updated featured status for \'MacBook Air M3\' to featured','::1',NULL,'2026-10-17 16:13:26'),(390,1,'create','product',390,'Created product \'Iphone 18 Pro Max\' (SKU: TECH-00DA2799)','::1',NULL,'2026-10-18 13:52:02'),(391,1,'toggle_featured','product',390,'Updated featured status for \'Iphone 18 Pro Max\' to featured','::1',NULL,'2026-10-18 13:53:54'),(392,1,'update','product',390,'Updated product \'Iphone 18 Pro Max\' (SKU: TECH-00DA2799)','::1',NULL,'2026-10-18 15:22:45'),(393,1,'toggle_featured','product',390,'Updated featured status for \'Iphone 18 Pro Max\' to featured','::1',NULL,'2026-10-18 15:37:08'),(394,1,'delete','category',139,'Deleted category \'Laptops & MacBooks\'','::1',NULL,'2026-10-19 02:47:48'),(395,1,'delete','category',137,'Deleted category \'Gaming Laptops\'','::1',NULL,'2026-10-19 02:47:51'),(396,1,'delete','category',136,'Deleted category \'Laptops & Ultrabooks\'','::1',NULL,'2026-10-19 02:47:54'),(397,1,'update','product',390,'Updated product \'Iphone 18 Pro Max\' (SKU: TECH-00DA2799)','::1',NULL,'2026-10-19 02:52:52'),(398,1,'update','product',390,'Updated product \'Iphone 18 Pro Max\' (SKU: TECH-00DA2799)','::1',NULL,'2026-10-19 16:22:56'),(399,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 13:27:40'),(400,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 13:56:09'),(401,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-20 13:56:10'),(402,1,'create','product',401,'Created product \'QA Flagship Workstation 1792504570\' (SKU: TECH-637D0E8C)','127.0.0.1',NULL,'2026-10-20 13:56:10'),(403,1,'update_status','product',401,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-20 13:56:10'),(404,1,'adjust_stock','inventory',401,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-20 13:56:10'),(405,1,'update_threshold','inventory',401,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-20 13:56:10'),(406,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 13:56:10'),(407,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 13:58:17'),(408,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-20 13:58:18'),(409,1,'create','product',402,'Created product \'QA Flagship Workstation 1792504698\' (SKU: TECH-29CFADAE)','127.0.0.1',NULL,'2026-10-20 13:58:18'),(410,1,'update_status','product',402,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-20 13:58:18'),(411,1,'adjust_stock','inventory',402,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-20 13:58:18'),(412,1,'update_threshold','inventory',402,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-20 13:58:18'),(413,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 13:58:19'),(414,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 13:59:45'),(415,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-20 13:59:47'),(416,1,'create','product',403,'Created product \'QA Flagship Workstation 1792504787\' (SKU: TECH-9BA2CE92)','127.0.0.1',NULL,'2026-10-20 13:59:47'),(417,1,'update_status','product',403,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-20 13:59:47'),(418,1,'adjust_stock','inventory',403,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-20 13:59:47'),(419,1,'update_threshold','inventory',403,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-20 13:59:48'),(420,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 13:59:48'),(421,1,'login','auth',1,'Administrator logged in successfully','127.0.0.1',NULL,'2026-10-20 14:06:09'),(422,1,'create','product',404,'Created product \'QA Flagship Workstation 1792505169\' (SKU: TECH-81175647)','127.0.0.1',NULL,'2026-10-20 14:06:09'),(423,1,'update_status','product',404,'Changed product status to \'draft\'','127.0.0.1',NULL,'2026-10-20 14:06:09'),(424,1,'adjust_stock','inventory',404,'Stock adjusted by 10 units (20 -> 30). Reason: Warehouse replenishment shipment arrived','127.0.0.1',NULL,'2026-10-20 14:06:09'),(425,1,'update_threshold','inventory',404,'Updated low stock alert threshold to 8 units','127.0.0.1',NULL,'2026-10-20 14:06:09'),(426,1,'settings_update_general','settings',0,'Updated configuration for general settings.','127.0.0.1',NULL,'2026-10-20 14:06:10');
/*!40000 ALTER TABLE `admin_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','manager') DEFAULT 'admin',
  `avatar` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_admins_email` (`email`),
  KEY `idx_admins_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'System Administrator','admin@techstore.com','$2y$12$OwClBUua5DSudG4PEmfUZuNa1Uf61bNGMOFTBMWcq1mk1v1w1BbXm','superadmin',NULL,'active','2026-10-20 14:06:09','127.0.0.1','2026-09-18 01:16:47','2026-10-20 14:06:09');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banners` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `desktop_image` varchar(255) NOT NULL,
  `mobile_image` varchar(255) DEFAULT NULL,
  `cta_text` varchar(50) DEFAULT NULL,
  `cta_link` varchar(255) DEFAULT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `position` varchar(50) NOT NULL DEFAULT 'homepage',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_banners_status_dates` (`status`,`start_date`,`end_date`),
  KEY `idx_banners_sort` (`sort_order`),
  KEY `idx_banners_position` (`position`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (98,'Hero BG Image #1','','/assets/images/banners/banner_hero_slide_1792165814_69da7d5b.jpg','/assets/images/banners/banner_hero_slide_1792165814_69da7d5b.jpg','Shop Products','/products',NULL,NULL,'active','homepage_hero',1,'2026-10-16 15:30:31','2026-10-16 15:50:14'),(99,'Hero BG Image #1',NULL,'/assets/images/banners/banner_hero_slide_1792222798_ca7834df.jpg','/assets/images/banners/banner_hero_slide_1792222798_ca7834df.jpg','Shop Products','/products',NULL,NULL,'active','homepage_hero',2,'2026-10-17 07:39:58','2026-10-17 07:39:58');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `brands` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_brands_slug` (`slug`),
  KEY `idx_brands_status_sort` (`status`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (34,'Apple','apple','/uploads/brands/brand_1792245651_4b8b287c.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-09-22 20:27:39','2026-10-17 14:50:37'),(85,'Samsung','samsung','/uploads/brands/brand_1792245662_6ea19846.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-10-17 13:39:41','2026-10-17 14:01:02'),(86,'Dell','dell','/uploads/brands/brand_1792245695_0a7c43f2.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-10-17 14:01:35','2026-10-17 14:01:35'),(87,'Hp','hp','/uploads/brands/brand_1792245718_4f89a789.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-10-17 14:01:58','2026-10-17 14:01:58'),(88,'Asus','asus','/uploads/brands/brand_1792245726_3c18cb9d.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-10-17 14:02:06','2026-10-17 14:02:06'),(89,'Acer','acer','/uploads/brands/brand_1792245753_12470983.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-10-17 14:02:33','2026-10-17 14:02:33'),(90,'Microsoft','microsoft','/uploads/brands/brand_1792245776_fca3d862.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-10-17 14:02:56','2026-10-17 14:02:56'),(91,'Sony','sony','/uploads/brands/brand_1792245844_3df427c1.png',NULL,NULL,0,'active',0,NULL,NULL,'2026-10-17 14:04:04','2026-10-17 14:04:04');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `variant_id` int(10) unsigned DEFAULT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_cart_items_variant` (`variant_id`),
  KEY `idx_cart_items_cart` (`cart_id`),
  KEY `idx_cart_items_product` (`product_id`),
  CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=265 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `carts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `coupon_code` varchar(50) DEFAULT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_carts_user` (`user_id`),
  KEY `idx_carts_session` (`session_id`),
  CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=150 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
INSERT INTO `carts` VALUES (125,NULL,'sddl4h6ue4ivjntilqompnf8i9',NULL,0.00,'2026-10-16 05:23:16','2026-10-16 05:23:16'),(126,NULL,'lcgejcsg4kfa8cl6q9h15fd2m0',NULL,0.00,'2026-10-16 12:11:32','2026-10-16 12:11:32'),(127,NULL,'va4mkm3uh7pb28d44l64393h98',NULL,0.00,'2026-10-16 12:11:32','2026-10-16 12:11:32'),(128,NULL,'9r9vg5lpoahob2ta00kubfefl6',NULL,0.00,'2026-10-16 12:11:32','2026-10-16 12:11:32'),(130,NULL,'guest_sess_6ad65c2bbeff8',NULL,0.00,'2026-10-19 18:06:35','2026-10-19 18:06:35'),(133,NULL,'guest_sess_6ad65da3d97c4',NULL,0.00,'2026-10-19 18:12:51','2026-10-19 18:12:51'),(136,NULL,'07d4nci10dglu0ve7lndb075v0',NULL,0.00,'2026-10-19 18:13:41','2026-10-19 18:13:41'),(137,NULL,'guest_sess_6ad65deae2cec',NULL,0.00,'2026-10-19 18:14:02','2026-10-19 18:14:02'),(140,NULL,'guest_sess_6ad660100eff3',NULL,0.00,'2026-10-19 18:23:12','2026-10-19 18:23:12'),(143,NULL,'dpd4dscldadsl4mpg3d3u06h36',NULL,0.00,'2026-10-19 18:23:18','2026-10-19 18:23:18'),(144,NULL,'guest_sess_6ad6605a32c86',NULL,0.00,'2026-10-19 18:24:26','2026-10-19 18:24:26'),(147,NULL,'test_session_edge_case_1792504571',NULL,0.00,'2026-10-20 13:56:11','2026-10-20 13:56:11'),(148,NULL,'test_session_edge_case_1792504699',NULL,0.00,'2026-10-20 13:58:19','2026-10-20 13:58:19'),(149,NULL,'test_session_edge_case_1792504789',NULL,0.00,'2026-10-20 13:59:49','2026-10-20 13:59:49');
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `fk_categories_parent` (`parent_id`),
  KEY `idx_categories_slug` (`slug`),
  KEY `idx_categories_status_sort` (`status`,`sort_order`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=141 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (10,NULL,'AC','ac',NULL,'https://cdn-icons-png.flaticon.com/512/1530/1530297.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:44:50','2026-09-21 01:45:12'),(11,NULL,'TV','tv',NULL,'https://cdn-icons-png.flaticon.com/512/2502/2502208.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:45:45','2026-09-21 01:45:45'),(12,NULL,'Fridge','fridge',NULL,'https://cdn-icons-png.flaticon.com/512/395/395598.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:46:13','2026-09-21 01:46:13'),(13,NULL,'Laptop','laptop',NULL,'https://cdn-icons-png.flaticon.com/512/689/689396.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:46:44','2026-09-21 01:46:44'),(14,NULL,'Smartphone','smartphone',NULL,'https://cdn-icons-png.flaticon.com/128/545/545245.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:47:09','2026-10-16 18:38:05'),(15,NULL,'Accessories','accessories',NULL,'https://cdn-icons-png.flaticon.com/128/16485/16485625.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:47:51','2026-10-16 18:36:36'),(16,NULL,'Monitor','monitor',NULL,'https://cdn-icons-png.flaticon.com/512/3474/3474360.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:48:26','2026-09-21 01:48:26'),(17,NULL,'Processor','processor',NULL,'https://cdn-icons-png.flaticon.com/512/482/482484.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:48:56','2026-09-21 01:48:56'),(18,NULL,'GPU','gpu',NULL,'https://cdn-icons-png.flaticon.com/512/6303/6303910.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:49:30','2026-09-21 01:49:30'),(19,NULL,'Ram','ram',NULL,'https://cdn-icons-png.flaticon.com/512/17034/17034211.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:49:55','2026-09-21 01:49:55'),(20,NULL,'SSD','ssd',NULL,'https://cdn-icons-png.flaticon.com/512/4738/4738939.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:50:25','2026-09-21 01:50:25'),(21,NULL,'Drone','drone',NULL,'https://cdn-icons-png.flaticon.com/512/90/90904.png',NULL,1,'active',0,NULL,NULL,'2026-09-21 01:50:54','2026-09-21 01:51:12'),(140,NULL,'Laptops & MacBooks','laptops-macbooks',NULL,NULL,NULL,0,'active',0,NULL,NULL,'2026-10-20 08:01:05','2026-10-20 08:01:05');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `email` varchar(191) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `topic` varchar(100) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `status` enum('unread','read','replied','archived') NOT NULL DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_contact_status` (`status`),
  KEY `idx_contact_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupon_usages`
--

DROP TABLE IF EXISTS `coupon_usages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupon_usages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `coupon_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `order_id` int(10) unsigned NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL,
  `used_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_coupon_usages_user` (`user_id`),
  KEY `idx_coupon_usages_lookup` (`coupon_id`,`user_id`),
  KEY `idx_coupon_usages_order` (`order_id`),
  CONSTRAINT `fk_coupon_usages_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_coupon_usages_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_coupon_usages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupon_usages`
--

LOCK TABLES `coupon_usages` WRITE;
/*!40000 ALTER TABLE `coupon_usages` DISABLE KEYS */;
/*!40000 ALTER TABLE `coupon_usages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `coupons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_amount` decimal(10,2) NOT NULL,
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `max_discount_amount` decimal(10,2) DEFAULT NULL,
  `usage_limit` int(10) unsigned DEFAULT NULL,
  `per_customer_limit` int(10) unsigned NOT NULL DEFAULT 1,
  `used_count` int(10) unsigned NOT NULL DEFAULT 0,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_coupons_code` (`code`),
  KEY `idx_coupons_status_dates` (`status`,`start_date`,`end_date`)
) ENGINE=InnoDB AUTO_INCREMENT=165 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (158,'QAADM1089','percentage',15.00,5000.00,2000.00,100,1,0,'2026-10-20 15:56:10','2026-11-19 14:56:10','inactive','2026-10-20 13:56:10','2026-10-20 13:56:10'),(160,'QAADM3747','percentage',15.00,5000.00,2000.00,100,1,0,'2026-10-20 15:58:19','2026-11-19 14:58:19','inactive','2026-10-20 13:58:19','2026-10-20 13:58:19'),(162,'QAADM3889','percentage',15.00,5000.00,2000.00,100,1,0,'2026-10-20 15:59:48','2026-11-19 14:59:48','inactive','2026-10-20 13:59:48','2026-10-20 13:59:48'),(164,'QAADM7216','percentage',15.00,5000.00,2000.00,100,1,0,'2026-10-20 16:06:10','2026-11-19 15:06:10','inactive','2026-10-20 14:06:10','2026-10-20 14:06:10');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_addresses`
--

DROP TABLE IF EXISTS `customer_addresses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_addresses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `division` varchar(100) DEFAULT NULL,
  `district` varchar(100) NOT NULL,
  `area` varchar(100) DEFAULT NULL,
  `address` text NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('home','office','other') NOT NULL DEFAULT 'home',
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_cust_addr_user` (`user_id`),
  KEY `idx_cust_addr_default` (`user_id`,`is_default`),
  CONSTRAINT `fk_customer_addresses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_addresses`
--

LOCK TABLES `customer_addresses` WRITE;
/*!40000 ALTER TABLE `customer_addresses` DISABLE KEYS */;
/*!40000 ALTER TABLE `customer_addresses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `email_logs`
--

DROP TABLE IF EXISTS `email_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `email_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `recipient_email` varchar(150) NOT NULL,
  `recipient_name` varchar(150) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `template` varchar(100) NOT NULL,
  `payload` longtext DEFAULT NULL,
  `status` enum('sent','failed','queued','simulated') NOT NULL DEFAULT 'sent',
  `error_message` text DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email_logs_recipient` (`recipient_email`),
  KEY `idx_email_logs_template` (`template`),
  KEY `idx_email_logs_status` (`status`),
  KEY `idx_email_logs_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=654 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `email_logs`
--

LOCK TABLES `email_logs` WRITE;
/*!40000 ALTER TABLE `email_logs` DISABLE KEYS */;
INSERT INTO `email_logs` VALUES (602,'qa_customer_1792153003@techstore.com','QA Customer','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"QA Customer\",\"email\":\"qa_customer_1792153003@techstore.com\"}','sent',NULL,'2026-10-16 08:16:44','2026-10-16 12:16:44'),(603,'testuser_e50f8ae5@example.com','Valued VIP Member','💌 Welcome to Ubuyee VIP Lounge — Your Exclusive Privileges Await!','customer/vip_welcome','{\"name\":\"Valued VIP Member\"}','sent',NULL,'2026-10-17 08:54:31','2026-10-17 12:54:31'),(604,'testuser_61d5b880@example.com','Valued VIP Member','💌 Welcome to Ubuyee VIP Lounge — Your Exclusive Privileges Await!','customer/vip_welcome','{\"name\":\"Valued VIP Member\"}','sent',NULL,'2026-10-17 10:50:30','2026-10-17 14:50:30'),(605,'testuser_e50f8ae5@example.com','VIP Member','🔥 New Exclusive Drop: MacBook Air M3 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"_csrf_token\":\"1488d0b7ec6ac31d633a6d11d40316883d4a2e22e001b72675240a9ce0985737\",\"name\":\"MacBook Air M3\",\"category_id\":\"13\",\"brand_name\":\"Apple\",\"sku\":\"TECH-029254AD\",\"slug\":\"macbook-air-m3\",\"price\":\"190000\",\"sale_price\":\"180000.03\",\"short_description\":\"lkejr2 ierhiu 4aiercy \",\"description\":\"sdfrhguw4jr yawgheru3uyr xdfhgjhdh srkvjgtgvfhtg4 fg u4htvy vb xzevu \",\"colors\":[{\"name\":\"\",\"hex\":\"#2563EB\",\"rgb\":\"rgb(37, 99, 235)\"}],\"image_order\":[\"file:new\"],\"status\":\"published\",\"stock\":\"100\",\"low_stock_threshold\":\"5\",\"id\":null,\"title\":\"MacBook Air M3\"}}','sent',NULL,'2026-10-17 15:36:47','2026-10-17 15:36:47'),(606,'testuser_61d5b880@example.com','VIP Member','🔥 New Exclusive Drop: MacBook Air M3 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"_csrf_token\":\"1488d0b7ec6ac31d633a6d11d40316883d4a2e22e001b72675240a9ce0985737\",\"name\":\"MacBook Air M3\",\"category_id\":\"13\",\"brand_name\":\"Apple\",\"sku\":\"TECH-029254AD\",\"slug\":\"macbook-air-m3\",\"price\":\"190000\",\"sale_price\":\"180000.03\",\"short_description\":\"lkejr2 ierhiu 4aiercy \",\"description\":\"sdfrhguw4jr yawgheru3uyr xdfhgjhdh srkvjgtgvfhtg4 fg u4htvy vb xzevu \",\"colors\":[{\"name\":\"\",\"hex\":\"#2563EB\",\"rgb\":\"rgb(37, 99, 235)\"}],\"image_order\":[\"file:new\"],\"status\":\"published\",\"stock\":\"100\",\"low_stock_threshold\":\"5\",\"id\":null,\"title\":\"MacBook Air M3\"}}','sent',NULL,'2026-10-17 15:36:47','2026-10-17 15:36:47'),(607,'testuser_e50f8ae5@example.com','VIP Member','🔥 New Exclusive Drop: Iphone 18 Pro Max — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"_csrf_token\":\"1488d0b7ec6ac31d633a6d11d40316883d4a2e22e001b72675240a9ce0985737\",\"name\":\"Iphone 18 Pro Max\",\"category_id\":\"14\",\"brand_name\":\"Apple\",\"sku\":\"TECH-00DA2799\",\"slug\":\"iphone-18-pro-max\",\"price\":\"250000\",\"sale_price\":\"241999.99\",\"short_description\":\"kzeriu r ffhi4uwr5huhw4c e erfihec\",\"description\":\"dkhrfgwy54c  ufih heecvht yr4iuc gyhdiuyti vwhr5tuiwcv\",\"colors\":[{\"name\":\"\",\"hex\":\"#FA7000\",\"rgb\":\"rgb(250, 112, 0)\"}],\"external_image_urls\":[\"https://www.mobiledokan.com/media/apple-iphone-18-pro-max-burgundy-official-color-image.webp\"],\"image_order\":[\"ext:https://www.mobiledokan.com/media/apple-iphone-18-pro-max-burgundy-official-color-image.webp\"],\"status\":\"published\",\"stock\":\"50\",\"low_stock_threshold\":\"5\",\"id\":null,\"title\":\"Iphone 18 Pro Max\"}}','sent',NULL,'2026-10-18 13:52:02','2026-10-18 13:52:02'),(608,'testuser_61d5b880@example.com','VIP Member','🔥 New Exclusive Drop: Iphone 18 Pro Max — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"_csrf_token\":\"1488d0b7ec6ac31d633a6d11d40316883d4a2e22e001b72675240a9ce0985737\",\"name\":\"Iphone 18 Pro Max\",\"category_id\":\"14\",\"brand_name\":\"Apple\",\"sku\":\"TECH-00DA2799\",\"slug\":\"iphone-18-pro-max\",\"price\":\"250000\",\"sale_price\":\"241999.99\",\"short_description\":\"kzeriu r ffhi4uwr5huhw4c e erfihec\",\"description\":\"dkhrfgwy54c  ufih heecvht yr4iuc gyhdiuyti vwhr5tuiwcv\",\"colors\":[{\"name\":\"\",\"hex\":\"#FA7000\",\"rgb\":\"rgb(250, 112, 0)\"}],\"external_image_urls\":[\"https://www.mobiledokan.com/media/apple-iphone-18-pro-max-burgundy-official-color-image.webp\"],\"image_order\":[\"ext:https://www.mobiledokan.com/media/apple-iphone-18-pro-max-burgundy-official-color-image.webp\"],\"status\":\"published\",\"stock\":\"50\",\"low_stock_threshold\":\"5\",\"id\":null,\"title\":\"Iphone 18 Pro Max\"}}','sent',NULL,'2026-10-18 13:52:02','2026-10-18 13:52:02'),(609,'test.google.signup.1792477496@nexora-social-test.internal','Test Google Customer','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Test Google Customer\",\"email\":\"test.google.signup.1792477496@nexora-social-test.internal\"}','failed','SMTP Error. Expected 220 but got: ',NULL,'2026-10-20 06:25:08'),(610,'customer_test_6ad709d7b3180@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad709d7b3180@example.com\"}','sent',NULL,'2026-10-20 02:27:36','2026-10-20 06:27:36'),(611,'customer_test_6ad709d7b3180@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=214529d750abdb7a54f48edaea09f85f28a008e411f45ff10dd41ef0c22e40b6\"}','sent',NULL,'2026-10-20 02:27:36','2026-10-20 06:27:36'),(612,'customer_test_6ad709d7b3180@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 08:27:37 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 02:27:37','2026-10-20 06:27:37'),(613,'customer_test_6ad70d249bba5@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad70d249bba5@example.com\"}','sent',NULL,'2026-10-20 02:41:40','2026-10-20 06:41:40'),(614,'customer_test_6ad70d249bba5@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=2636857c8c91313ec6e5489280d0e27b8fe52a6be6f7701c57513faf11f673af\"}','sent',NULL,'2026-10-20 02:41:41','2026-10-20 06:41:41'),(615,'customer_test_6ad70d249bba5@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 08:41:41 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 02:41:41','2026-10-20 06:41:41'),(616,'customer_test_6ad70d8a5eb76@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad70d8a5eb76@example.com\"}','sent',NULL,'2026-10-20 02:43:22','2026-10-20 06:43:22'),(617,'customer_test_6ad70d8a5eb76@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=f3ea43da23d977f4b4b75e37788ca4b16a5bf1d2f04588c8dc5fd49b19051f16\"}','sent',NULL,'2026-10-20 02:43:23','2026-10-20 06:43:23'),(618,'customer_test_6ad70d8a5eb76@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 08:43:23 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 02:43:23','2026-10-20 06:43:23'),(619,'customer_test_6ad710b85dbca@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad710b85dbca@example.com\"}','sent',NULL,'2026-10-20 02:56:56','2026-10-20 06:56:56'),(620,'customer_test_6ad710b85dbca@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=bb7c8321dc860254df771d7baa5e3dcdcbaf775f225cd1865d7cd668104efcd9\"}','sent',NULL,'2026-10-20 02:56:57','2026-10-20 06:56:57'),(621,'customer_test_6ad710b85dbca@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 08:56:57 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 02:56:57','2026-10-20 06:56:57'),(622,'customer_test_6ad7158c959dd@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad7158c959dd@example.com\"}','sent',NULL,'2026-10-20 03:17:32','2026-10-20 07:17:32'),(623,'customer_test_6ad7158c959dd@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=2d5afce19c296b89742dd7550dee31d992ed717b0994024ef9c4a466b23b9174\"}','sent',NULL,'2026-10-20 03:17:33','2026-10-20 07:17:33'),(624,'customer_test_6ad7158c959dd@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 09:17:33 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 03:17:33','2026-10-20 07:17:33'),(625,'customer_test_6ad7179c49249@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad7179c49249@example.com\"}','sent',NULL,'2026-10-20 03:26:20','2026-10-20 07:26:20'),(626,'customer_test_6ad7179c49249@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=9ec73d568c89668d6b2cd023326b076ebaad922101bd89d1226368421df34aa5\"}','sent',NULL,'2026-10-20 03:26:21','2026-10-20 07:26:21'),(627,'customer_test_6ad7179c49249@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 09:26:21 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 03:26:21','2026-10-20 07:26:21'),(628,'customer_test_6ad71c131eae3@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad71c131eae3@example.com\"}','sent',NULL,'2026-10-20 03:45:23','2026-10-20 07:45:23'),(629,'customer_test_6ad71c131eae3@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=9309427945059d501896940594b5597464db0b1661e7de1a0e64c61c9855b246\"}','sent',NULL,'2026-10-20 03:45:23','2026-10-20 07:45:23'),(630,'customer_test_6ad71c131eae3@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 09:45:24 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 03:45:24','2026-10-20 07:45:24'),(631,'customer_test_6ad71fcf6101a@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad71fcf6101a@example.com\"}','sent',NULL,'2026-10-20 04:01:19','2026-10-20 08:01:19'),(632,'customer_test_6ad71fcf6101a@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=2fb8eabffe2545f77282ffd8f86bb2eaf195d0716bcef9cc1261f8467a230b5b\"}','sent',NULL,'2026-10-20 04:01:20','2026-10-20 08:01:20'),(633,'customer_test_6ad71fcf6101a@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 10:01:20 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 04:01:20','2026-10-20 08:01:20'),(634,'customer_test_6ad72d4c2190c@example.com','Abrar Tech Tester','Welcome to Ubuyee — Official Tech Flagships','customer/welcome','{\"name\":\"Abrar Tech Tester\",\"email\":\"customer_test_6ad72d4c2190c@example.com\"}','sent',NULL,'2026-10-20 04:58:52','2026-10-20 08:58:52'),(635,'customer_test_6ad72d4c2190c@example.com','Abrar Tech Tester','Password Reset Request — Ubuyee','customer/password_reset','{\"name\":\"Abrar Tech Tester\",\"resetUrl\":\"http://localhost/premium-tech-ecommerce-1/reset-password?token=cd5df20f128afcddae87de978a09818ff078c65e74ea2855c627cd1db2ec8248\"}','sent',NULL,'2026-10-20 04:58:52','2026-10-20 08:58:52'),(636,'customer_test_6ad72d4c2190c@example.com','Abrar Tech Tester','Security Alert: Password Changed — Ubuyee','customer/password_changed','{\"name\":\"Abrar Tech Tester\",\"changedAt\":\"2026-10-20 10:58:53 CEST\",\"ipAddress\":\"127.0.0.1\",\"userAgent\":\"Web Browser\"}','sent',NULL,'2026-10-20 04:58:53','2026-10-20 08:58:53'),(637,'testuser_e50f8ae5@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792504570 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792504570\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"007acc82d8d1fb84dcd9a46ec744aea81727d8b3c2c563834ec0af07bb6f432d\",\"id\":null,\"title\":\"QA Flagship Workstation 1792504570\"}}','sent',NULL,'2026-10-20 09:56:10','2026-10-20 13:56:10'),(638,'testuser_61d5b880@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792504570 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792504570\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"007acc82d8d1fb84dcd9a46ec744aea81727d8b3c2c563834ec0af07bb6f432d\",\"id\":null,\"title\":\"QA Flagship Workstation 1792504570\"}}','sent',NULL,'2026-10-20 09:56:10','2026-10-20 13:56:10'),(639,'qa@techstore.com','Test QA Customer','Payment Receipt for Order #ORD-DUP-1792504571 — Ubuyee','customer/payment_received','{\"order\":{\"id\":100312,\"order_number\":\"ORD-DUP-1792504571\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"pending\",\"order_status\":\"pending\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:56:11\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:56:11\",\"updated_at\":\"2026-10-20 19:56:11\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504571\",\"amount\":15000,\"transactionId\":\"TXN-SBX-FF42F345AE\"}','sent',NULL,'2026-10-20 09:56:11','2026-10-20 13:56:11'),(640,'contact@abrarhasan.dev','Store Administrator','💰 Payment Verified: #ORD-DUP-1792504571 (৳15,000.00) via ZiniPay','admin/payment_received','{\"order\":{\"id\":100312,\"order_number\":\"ORD-DUP-1792504571\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"pending\",\"order_status\":\"pending\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:56:11\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:56:11\",\"updated_at\":\"2026-10-20 19:56:11\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504571\",\"amount\":15000,\"transactionId\":\"TXN-SBX-FF42F345AE\"}','sent',NULL,'2026-10-20 09:56:23','2026-10-20 13:56:23'),(641,'testuser_e50f8ae5@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792504698 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792504698\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"3a8daabc194ece1c4289ff672e0e9179f05190b22c8c1ed26386dcb90aa0cecc\",\"id\":null,\"title\":\"QA Flagship Workstation 1792504698\"}}','sent',NULL,'2026-10-20 09:58:18','2026-10-20 13:58:18'),(642,'testuser_61d5b880@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792504698 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792504698\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"3a8daabc194ece1c4289ff672e0e9179f05190b22c8c1ed26386dcb90aa0cecc\",\"id\":null,\"title\":\"QA Flagship Workstation 1792504698\"}}','sent',NULL,'2026-10-20 09:58:18','2026-10-20 13:58:18'),(643,'qa@techstore.com','Test QA Customer','Your Order #ORD-DUP-1792504571 is Being Prepared — Ubuyee','customer/order_processing','{\"order\":{\"id\":100312,\"order_number\":\"ORD-DUP-1792504571\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"completed\",\"order_status\":\"processing\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:56:11\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:56:11\",\"updated_at\":\"2026-10-20 19:58:18\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504571\"}','sent',NULL,'2026-10-20 09:58:19','2026-10-20 13:58:19'),(644,'qa@techstore.com','Test QA Customer','Payment Receipt for Order #ORD-DUP-1792504699 — Ubuyee','customer/payment_received','{\"order\":{\"id\":100313,\"order_number\":\"ORD-DUP-1792504699\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"pending\",\"order_status\":\"pending\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:58:19\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:58:19\",\"updated_at\":\"2026-10-20 19:58:19\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504699\",\"amount\":15000,\"transactionId\":\"TXN-SBX-7FDE6DEE5C\"}','sent',NULL,'2026-10-20 09:58:19','2026-10-20 13:58:19'),(645,'contact@abrarhasan.dev','Store Administrator','💰 Payment Verified: #ORD-DUP-1792504699 (৳15,000.00) via ZiniPay','admin/payment_received','{\"order\":{\"id\":100313,\"order_number\":\"ORD-DUP-1792504699\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"pending\",\"order_status\":\"pending\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:58:19\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:58:19\",\"updated_at\":\"2026-10-20 19:58:19\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504699\",\"amount\":15000,\"transactionId\":\"TXN-SBX-7FDE6DEE5C\"}','failed','SMTP Error. Expected 220 but got: ',NULL,'2026-10-20 13:58:30'),(646,'testuser_e50f8ae5@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792504787 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792504787\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"c5fe6e597884e5a020a7d25d91a2b838065768d1386b2c8395f510165e020369\",\"id\":null,\"title\":\"QA Flagship Workstation 1792504787\"}}','sent',NULL,'2026-10-20 09:59:47','2026-10-20 13:59:47'),(647,'testuser_61d5b880@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792504787 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792504787\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"c5fe6e597884e5a020a7d25d91a2b838065768d1386b2c8395f510165e020369\",\"id\":null,\"title\":\"QA Flagship Workstation 1792504787\"}}','sent',NULL,'2026-10-20 09:59:47','2026-10-20 13:59:47'),(648,'qa@techstore.com','Test QA Customer','Your Order #ORD-DUP-1792504699 is Being Prepared — Ubuyee','customer/order_processing','{\"order\":{\"id\":100313,\"order_number\":\"ORD-DUP-1792504699\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"completed\",\"order_status\":\"processing\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:58:19\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:58:19\",\"updated_at\":\"2026-10-20 19:59:48\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504699\"}','sent',NULL,'2026-10-20 09:59:48','2026-10-20 13:59:48'),(649,'qa@techstore.com','Test QA Customer','Payment Receipt for Order #ORD-DUP-1792504789 — Ubuyee','customer/payment_received','{\"order\":{\"id\":100314,\"order_number\":\"ORD-DUP-1792504789\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"pending\",\"order_status\":\"pending\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:59:49\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:59:49\",\"updated_at\":\"2026-10-20 19:59:49\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504789\",\"amount\":15000,\"transactionId\":\"TXN-SBX-3DE6778BB8\"}','sent',NULL,'2026-10-20 09:59:49','2026-10-20 13:59:49'),(650,'contact@abrarhasan.dev','Store Administrator','💰 Payment Verified: #ORD-DUP-1792504789 (৳15,000.00) via ZiniPay','admin/payment_received','{\"order\":{\"id\":100314,\"order_number\":\"ORD-DUP-1792504789\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"pending\",\"order_status\":\"pending\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:59:49\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:59:49\",\"updated_at\":\"2026-10-20 19:59:49\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504789\",\"amount\":15000,\"transactionId\":\"TXN-SBX-3DE6778BB8\"}','failed','SMTP Error. Expected 220 but got: ',NULL,'2026-10-20 14:00:00'),(651,'testuser_e50f8ae5@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792505169 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792505169\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"ea0325684c5878c37ed879f82e56471c93035bcef966606f604430624afafc79\",\"id\":null,\"title\":\"QA Flagship Workstation 1792505169\"}}','sent',NULL,'2026-10-20 10:06:09','2026-10-20 14:06:09'),(652,'testuser_61d5b880@example.com','VIP Member','🔥 New Exclusive Drop: QA Flagship Workstation 1792505169 — Ubuyee','customer/vip_drop_alert','{\"name\":\"VIP Member\",\"product\":{\"name\":\"QA Flagship Workstation 1792505169\",\"price\":175000,\"sale_price\":165000,\"category_id\":10,\"brand_id\":34,\"stock\":20,\"low_stock_threshold\":3,\"status\":\"published\",\"short_description\":\"High-end workstation engineered for intensive QA tasks.\",\"description\":\"Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.\",\"external_image_urls\":[\"https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80\"],\"_csrf_token\":\"ea0325684c5878c37ed879f82e56471c93035bcef966606f604430624afafc79\",\"id\":null,\"title\":\"QA Flagship Workstation 1792505169\"}}','sent',NULL,'2026-10-20 10:06:09','2026-10-20 14:06:09'),(653,'qa@techstore.com','Test QA Customer','Your Order #ORD-DUP-1792504789 is Being Prepared — Ubuyee','customer/order_processing','{\"order\":{\"id\":100314,\"order_number\":\"ORD-DUP-1792504789\",\"user_id\":null,\"customer_name\":\"Test QA Customer\",\"customer_email\":\"qa@techstore.com\",\"customer_phone\":\"01700000000\",\"shipping_address\":\"Dhaka\",\"shipping_area\":null,\"shipping_district\":\"\",\"shipping_division\":null,\"courier_name\":null,\"tracking_code\":null,\"estimated_delivery\":null,\"subtotal\":\"15000.00\",\"discount_amount\":\"0.00\",\"coupon_code\":null,\"shipping_cost\":\"0.00\",\"tax_amount\":\"0.00\",\"total_amount\":\"15000.00\",\"payment_method\":\"zinipay\",\"payment_status\":\"completed\",\"order_status\":\"processing\",\"customer_notes\":null,\"internal_notes\":null,\"failure_reason\":null,\"placed_at\":\"2026-10-20 19:59:49\",\"delivered_at\":null,\"returned_at\":null,\"refunded_at\":null,\"return_requested\":0,\"return_reason\":null,\"return_requested_at\":null,\"refund_requested\":0,\"refund_requested_at\":null,\"cancel_reason\":null,\"created_at\":\"2026-10-20 19:59:49\",\"updated_at\":\"2026-10-20 20:06:10\",\"deleted_at\":null,\"items\":[]},\"orderNumber\":\"ORD-DUP-1792504789\"}','sent',NULL,'2026-10-20 10:06:10','2026-10-20 14:06:10');
/*!40000 ALTER TABLE `email_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `featured_product_highlights`
--

DROP TABLE IF EXISTS `featured_product_highlights`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `featured_product_highlights` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `custom_image` varchar(500) DEFAULT NULL,
  `feature1_title` varchar(100) DEFAULT NULL,
  `feature1_subtitle` varchar(255) DEFAULT NULL,
  `feature1_icon` varchar(500) DEFAULT NULL,
  `feature2_title` varchar(100) DEFAULT NULL,
  `feature2_subtitle` varchar(255) DEFAULT NULL,
  `feature2_icon` varchar(500) DEFAULT NULL,
  `feature3_title` varchar(100) DEFAULT NULL,
  `feature3_subtitle` varchar(255) DEFAULT NULL,
  `feature3_icon` varchar(500) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_id` (`product_id`),
  KEY `idx_fph_product_id` (`product_id`),
  CONSTRAINT `fk_featured_highlights_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `featured_product_highlights`
--

LOCK TABLES `featured_product_highlights` WRITE;
/*!40000 ALTER TABLE `featured_product_highlights` DISABLE KEYS */;
INSERT INTO `featured_product_highlights` VALUES (4,384,'Supercharged by M3. Built for what\'s next.','/uploads/featured/showcase_384_5c5c9f73804a.png','M3 Chip','Faster. Smarter. More Efficient.','/uploads/featured/icon_f384_1_28d1fe37365b.png','Up to 18 hours','All-day battery life','/uploads/featured/icon_f384_2_3ff6b3566c85.jpg','Liquid Retina Display','Stunning visuals & colors','/uploads/featured/icon_f384_3_a411783ed73b.png','2026-10-17 16:20:16','2026-10-17 17:25:39'),(8,390,'Extreme luxury for a luxurious','/uploads/featured/showcase_390_8d000d0026fc.png','A18 Bionic Chip','Faster. Better than everyone','/uploads/featured/icon_f390_1_3d624d7e63a8.png','Battery sustain','Durable and balanced battery','/uploads/featured/icon_f390_2_b1ba0cc64c05.jpg','Liquid Retina Display','Stunning visuals & colors','/uploads/featured/icon_f390_3_0a5ea4720a6d.png','2026-10-18 13:57:12','2026-10-18 13:58:21');
/*!40000 ALTER TABLE `featured_product_highlights` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `homepage_sections`
--

DROP TABLE IF EXISTS `homepage_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `homepage_sections` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `section_key` varchar(50) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `section_key` (`section_key`),
  KEY `idx_hp_sections_sort` (`is_active`,`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `homepage_sections`
--

LOCK TABLES `homepage_sections` WRITE;
/*!40000 ALTER TABLE `homepage_sections` DISABLE KEYS */;
INSERT INTO `homepage_sections` VALUES (1,'hero','Extreme Performance &bull; Precision Testing','Automated test suite verification subtitle','{\"badge_text\":\"QA Verified Build 2026\",\"cta_primary_text\":\"Test Hardware Now\",\"cta_primary_link\":\"#featured\",\"cta_secondary_text\":\"Explore Best Sellers\",\"cta_secondary_link\":\"#bestsellers\",\"hero_image\":\"\",\"flagship_product_id\":null}',1,1,'2026-09-19 17:51:41'),(2,'categories','Engineered Across Every Workflow','Explore purpose-built workstations, mobile flagships, studio acoustics, and gaming peripherals.','{\"badge_text\":\"Featured Categories\",\"selected_category_ids\":[],\"max_display\":12}',1,2,'2026-09-19 19:07:58'),(3,'featured','Hand-Picked High-Performance Tech','Curated tier-one devices for creators, software engineers, and competitive esports athletes.','{\"badge_text\":\"Featured Products\",\"selected_product_ids\":[],\"max_display\":8}',1,3,'2026-09-19 19:07:58'),(4,'promotion','Elite Workstations & Studio Audio Clearance','Save up to 30% on multi-threaded audio & workstation rigs.','{\"badge_text\":\"⚡ VIP Mega Deal\",\"banner_image\":\"\",\"cta_text\":\"Claim Mega Deal →\",\"cta_link\":\"/deals\",\"discount_highlight\":\"SAVE30\"}',0,4,'2026-09-19 19:18:26'),(5,'bestsellers','Best Sellers in Bangladesh','The most requested high-performance hardware selected by developers, creators, and studio producers.','{\"badge_text\":\"Community Favorites\",\"max_display\":8}',0,5,'2026-09-19 19:18:26'),(6,'reviews','What Flagship Owners Say','Real experiences from developers, digital creators, and studio producers across Bangladesh.','{\"badge_text\":\"Verified Feedback\",\"selected_review_ids\":[],\"max_display\":4}',1,7,'2026-09-19 17:51:41'),(7,'why_us','The Gold Standard in Tech Commerce','We eliminate gray-market uncertainty with certified manufacturer stock, transparent escrow, and rapid dispatch.','{\"badge_text\":\"The Nexora Standard\"}',1,6,'2026-09-22 02:26:16'),(8,'newsletter','Unlock Flagship Drops & Exclusive Perks','Subscribe to get priority allocations on limited GPU drops, Apple Silicon arrivals, and an instant ৳5,000 welcome coupon.','{\"badge_text\":\"\\ud83d\\udcec VIP Hardware Club\"}',0,8,'2026-09-19 19:29:51');
/*!40000 ALTER TABLE `homepage_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `variant_id` int(10) unsigned DEFAULT NULL,
  `sku` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) NOT NULL DEFAULT 5,
  `status` enum('in_stock','low_stock','out_of_stock') NOT NULL DEFAULT 'in_stock',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_inv_prod_variant` (`product_id`,`variant_id`),
  KEY `fk_inventory_variant` (`variant_id`),
  KEY `idx_inventory_sku` (`sku`),
  KEY `idx_inventory_status` (`status`),
  KEY `idx_inventory_prod_stock` (`product_id`,`quantity`),
  CONSTRAINT `fk_inventory_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_inventory_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
INSERT INTO `inventory` VALUES (56,384,NULL,'TECH-029254AD',100,5,'in_stock','2026-10-17 15:36:47','2026-10-17 15:36:47'),(57,385,NULL,'TECH-46606BB9',20,5,'in_stock','2026-10-17 15:48:42','2026-10-17 15:48:42'),(59,390,NULL,'TECH-00DA2799',50,5,'in_stock','2026-10-18 13:52:02','2026-10-18 13:52:02'),(67,401,NULL,'TECH-637D0E8C',30,8,'in_stock','2026-10-20 13:56:10','2026-10-20 13:56:10'),(68,402,NULL,'TECH-29CFADAE',30,8,'in_stock','2026-10-20 13:58:18','2026-10-20 13:58:18'),(69,403,NULL,'TECH-9BA2CE92',30,8,'in_stock','2026-10-20 13:59:47','2026-10-20 13:59:48'),(70,404,NULL,'TECH-81175647',30,8,'in_stock','2026-10-20 14:06:09','2026-10-20 14:06:09');
/*!40000 ALTER TABLE `inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_logs`
--

DROP TABLE IF EXISTS `inventory_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `variant_id` int(10) unsigned DEFAULT NULL,
  `admin_id` int(10) unsigned DEFAULT NULL,
  `order_id` int(10) unsigned DEFAULT NULL,
  `change_type` enum('restock','sale','refund','adjustment','return') NOT NULL,
  `quantity_change` int(11) NOT NULL,
  `previous_stock` int(11) NOT NULL,
  `current_stock` int(11) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_inv_logs_variant` (`variant_id`),
  KEY `fk_inv_logs_admin` (`admin_id`),
  KEY `idx_inv_logs_prod` (`product_id`),
  KEY `idx_inv_logs_type` (`change_type`),
  KEY `idx_inv_logs_created` (`created_at`),
  CONSTRAINT `fk_inv_logs_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_inv_logs_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_inv_logs_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_logs`
--

LOCK TABLES `inventory_logs` WRITE;
/*!40000 ALTER TABLE `inventory_logs` DISABLE KEYS */;
INSERT INTO `inventory_logs` VALUES (150,384,NULL,1,NULL,'restock',100,0,100,'Initial catalog entry','2026-10-17 15:36:47'),(151,385,NULL,1,NULL,'restock',20,0,20,'Initial catalog entry','2026-10-17 15:48:42'),(153,390,NULL,1,NULL,'restock',50,0,50,'Initial catalog entry','2026-10-18 13:52:02'),(161,401,NULL,1,NULL,'restock',20,0,20,'Initial catalog entry','2026-10-20 13:56:10'),(162,401,NULL,1,NULL,'restock',10,20,30,'Warehouse replenishment shipment arrived','2026-10-20 13:56:10'),(163,402,NULL,1,NULL,'restock',20,0,20,'Initial catalog entry','2026-10-20 13:58:18'),(164,402,NULL,1,NULL,'restock',10,20,30,'Warehouse replenishment shipment arrived','2026-10-20 13:58:18'),(165,403,NULL,1,NULL,'restock',20,0,20,'Initial catalog entry','2026-10-20 13:59:47'),(166,403,NULL,1,NULL,'restock',10,20,30,'Warehouse replenishment shipment arrived','2026-10-20 13:59:47'),(167,404,NULL,1,NULL,'restock',20,0,20,'Initial catalog entry','2026-10-20 14:06:09'),(168,404,NULL,1,NULL,'restock',10,20,30,'Warehouse replenishment shipment arrived','2026-10-20 14:06:09');
/*!40000 ALTER TABLE `inventory_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `live_stores`
--

DROP TABLE IF EXISTS `live_stores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `live_stores` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `branch_name` varchar(100) DEFAULT NULL,
  `badge` varchar(60) DEFAULT 'Live Store',
  `address` text NOT NULL,
  `city` varchar(80) DEFAULT 'Dhaka',
  `phone` varchar(60) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `operating_hours` varchar(255) DEFAULT NULL,
  `map_link` varchar(500) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_live_stores_status` (`status`),
  KEY `idx_live_stores_sort_order` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `live_stores`
--

LOCK TABLES `live_stores` WRITE;
/*!40000 ALTER TABLE `live_stores` DISABLE KEYS */;
/*!40000 ALTER TABLE `live_stores` ENABLE KEYS */;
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
  `batch` int(10) unsigned NOT NULL,
  `executed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `migration` (`migration`)
) ENGINE=InnoDB AUTO_INCREMENT=1156 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1126,'2026_09_11_000000_create_settings_table.php',1,'2026-09-18 01:16:45'),(1127,'2026_09_11_000001_create_core_catalog_tables.php',1,'2026-09-18 01:16:45'),(1128,'2026_09_11_000002_create_commerce_tables.php',1,'2026-09-18 01:16:46'),(1129,'2026_09_11_000003_create_marketing_management_tables.php',1,'2026-09-18 01:16:46'),(1130,'2026_09_12_000004_create_customer_addresses_table.php',1,'2026-09-18 01:16:46'),(1131,'2026_09_14_000005_create_promotions_tables.php',1,'2026-09-18 01:16:46'),(1132,'2026_09_14_000006_enhance_banners_table.php',1,'2026-09-18 01:16:46'),(1133,'2026_09_14_000007_create_email_logs_table.php',1,'2026-09-18 01:16:46'),(1134,'2026_09_14_000008_add_whatsapp_settings.php',1,'2026-09-18 01:16:46'),(1135,'2026_09_14_000009_add_analytics_settings.php',1,'2026-09-18 01:16:46'),(1136,'2026_09_14_000010_add_seo_settings.php',1,'2026-09-18 01:16:46'),(1137,'2026_09_14_000011_add_performance_indexes.php',2,'2026-09-18 09:36:35'),(1140,'2026_09_18_000012_create_customer_dashboard_tables.php',3,'2026-10-10 07:32:31'),(1141,'2026_09_20_000013_expand_product_image_url_lengths.php',4,'2026-10-10 07:32:55'),(1142,'add_colors_and_video_to_products.php',5,'2026-10-10 07:33:16'),(1143,'2026_10_10_000014_add_refund_appeal_and_promotion_alerts.php',6,'2026-10-12 12:22:56'),(1144,'2026_10_12_000015_add_social_auth_columns_to_users_table.php',7,'2026-10-12 12:23:23'),(1148,'2026_10_12_000016_create_password_resets_table.php',8,'2026-10-12 16:44:34'),(1149,'2026_10_14_000017_add_description_to_customer_addresses_table.php',9,'2026-10-14 13:36:46'),(1150,'2026_10_14_000018_create_live_stores_table.php',10,'2026-10-15 13:24:33'),(1151,'2026_10_15_000019_create_refund_proofs_and_enhance_order_lifecycle.php',10,'2026-10-15 13:24:34'),(1152,'2026_10_15_000020_add_verification_and_inactivity_columns_to_users.php',11,'2026-10-17 12:46:15'),(1153,'2026_10_17_000021_create_top_categories_table.php',12,'2026-10-17 12:46:42'),(1154,'2026_10_17_000022_create_featured_product_highlights_table.php',13,'2026-10-17 15:14:28'),(1155,'2026_10_17_000023_add_custom_image_to_featured_product_highlights.php',14,'2026-10-17 16:41:06');
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `status` enum('subscribed','unsubscribed') NOT NULL DEFAULT 'subscribed',
  `token` varchar(100) DEFAULT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `unsubscribed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_newsletter_email` (`email`),
  KEY `idx_newsletter_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
INSERT INTO `newsletter_subscribers` VALUES (7,'testuser_e50f8ae5@example.com','subscribed','b90de03b61b99bb934f20c9a952ec5fb','2026-10-17 12:54:30',NULL),(8,'testuser_61d5b880@example.com','subscribed','13f647479ddc14e39ae364e789ba119b','2026-10-17 14:50:30',NULL);
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'system',
  `title` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user_read` (`user_id`,`is_read`),
  KEY `idx_notifications_type` (`type`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=539 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (512,NULL,'account','New Customer Registered','Customer QA Customer (01712345678) just created an account.','/admin/customers/216',0,NULL,'2026-10-16 12:16:44'),(513,NULL,'contact_message','Inquiry from Faisal Karim: Question about MacBook M3 Pro RAM expansion','Email: faisal.test@example.com | Phone: +8801712345678 — Hello, I want to confirm if the 36GB unified RAM variant is available for same-day delivery in Dhaka.','/admin/contact-messages',0,NULL,'2026-10-19 17:58:42'),(514,NULL,'account','New Social Registration (Google)','Customer Test Google Customer (test.google.signup.1792477496@nexora-social-test.internal) signed up via google.','/admin/customers/222',0,NULL,'2026-10-20 06:25:08'),(515,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/225',0,NULL,'2026-10-20 06:27:36'),(516,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/226',0,NULL,'2026-10-20 06:41:40'),(517,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/227',0,NULL,'2026-10-20 06:43:22'),(518,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/228',0,NULL,'2026-10-20 06:56:56'),(519,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/229',0,NULL,'2026-10-20 07:17:32'),(520,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/230',0,NULL,'2026-10-20 07:26:20'),(521,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/231',0,NULL,'2026-10-20 07:45:23'),(522,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/232',0,NULL,'2026-10-20 08:01:19'),(523,NULL,'account','New Customer Registered','Customer Abrar Tech Tester (+8801711223344) just created an account.','/admin/customers/233',0,NULL,'2026-10-20 08:58:52'),(524,NULL,'review','Review Approved','Review approved for QA Reviewer on \'QA Flagship Workstation 1792504570\'.','/admin/reviews?status=approved',0,NULL,'2026-10-20 13:56:10'),(525,NULL,'promotions','Promotion Added','Promotion campaign \'Weekend Tech Flash Sale 1792504570\' has been added (Valid: 20 Oct 2026, 03:56 PM to 27 Oct 2026, 02:56 PM). Alert set for: 26 Oct 2026, 02:56 PM.','/admin/promotions',0,NULL,'2026-10-20 13:56:10'),(526,NULL,'payment','Payment Received','Payment received from Test QA Customer for Order #ORD-DUP-1792504571 (৳15,000.00).','/admin/orders?status=confirmed&payment_status=completed',0,NULL,'2026-10-20 13:56:23'),(527,NULL,'order_status','Order #ORD-DUP-1792504571 Status Updated','Order #ORD-DUP-1792504571 (Test QA Customer) status set to Processing.','/admin/orders?status=processing',0,NULL,'2026-10-20 13:58:19'),(528,NULL,'review','Review Approved','Review approved for QA Reviewer on \'QA Flagship Workstation 1792504570\'.','/admin/reviews?status=approved',0,NULL,'2026-10-20 13:58:19'),(529,NULL,'promotions','Promotion Added','Promotion campaign \'Weekend Tech Flash Sale 1792504699\' has been added (Valid: 20 Oct 2026, 03:58 PM to 27 Oct 2026, 02:58 PM). Alert set for: 26 Oct 2026, 02:58 PM.','/admin/promotions',0,NULL,'2026-10-20 13:58:19'),(530,NULL,'payment','Payment Received','Payment received from Test QA Customer for Order #ORD-DUP-1792504699 (৳15,000.00).','/admin/orders?status=confirmed&payment_status=completed',0,NULL,'2026-10-20 13:58:30'),(531,NULL,'order_status','Order #ORD-DUP-1792504699 Status Updated','Order #ORD-DUP-1792504699 (Test QA Customer) status set to Processing.','/admin/orders?status=processing',0,NULL,'2026-10-20 13:59:48'),(532,NULL,'review','Review Approved','Review approved for QA Reviewer on \'QA Flagship Workstation 1792504570\'.','/admin/reviews?status=approved',0,NULL,'2026-10-20 13:59:48'),(533,NULL,'promotions','Promotion Added','Promotion campaign \'Weekend Tech Flash Sale 1792504788\' has been added (Valid: 20 Oct 2026, 03:59 PM to 27 Oct 2026, 02:59 PM). Alert set for: 26 Oct 2026, 02:59 PM.','/admin/promotions',0,NULL,'2026-10-20 13:59:48'),(534,NULL,'payment','Payment Received','Payment received from Test QA Customer for Order #ORD-DUP-1792504789 (৳15,000.00).','/admin/orders?status=confirmed&payment_status=completed',0,NULL,'2026-10-20 14:00:00'),(535,NULL,'promotions','Promotion Added','Promotion campaign \'Automated Upload Test Promo\' has been added (Valid: 20 Oct 2026, 04:02 PM to 25 Oct 2026, 04:02 PM). Alert set for: 24 Oct 2026, 05:02 PM.','/admin/promotions',0,NULL,'2026-10-20 14:02:10'),(536,NULL,'order_status','Order #ORD-DUP-1792504789 Status Updated','Order #ORD-DUP-1792504789 (Test QA Customer) status set to Processing.','/admin/orders?status=processing',0,NULL,'2026-10-20 14:06:10'),(537,NULL,'review','Review Approved','Review approved for QA Reviewer on \'QA Flagship Workstation 1792504570\'.','/admin/reviews?status=approved',0,NULL,'2026-10-20 14:06:10'),(538,NULL,'promotions','Promotion Added','Promotion campaign \'Weekend Tech Flash Sale 1792505170\' has been added (Valid: 20 Oct 2026, 04:06 PM to 27 Oct 2026, 03:06 PM). Alert set for: 26 Oct 2026, 03:06 PM.','/admin/promotions',0,NULL,'2026-10-20 14:06:10');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `variant_id` int(10) unsigned DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `variant_info` varchar(255) DEFAULT NULL,
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `subtotal` decimal(12,2) NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_order_items_variant` (`variant_id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=262 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_status_history` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `status` varchar(50) NOT NULL,
  `notes` text DEFAULT NULL,
  `notified_customer` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_history_order` (`order_id`,`created_at`),
  CONSTRAINT `fk_order_history_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=369 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
INSERT INTO `order_status_history` VALUES (363,100312,'confirmed','Payment verified via ZiniPay (Txn: TXN-SBX-FF42F345AE)',0,'2026-10-20 13:56:11'),(364,100312,'processing','QA Admin marked order as processing',1,'2026-10-20 13:58:19'),(365,100313,'confirmed','Payment verified via ZiniPay (Txn: TXN-SBX-7FDE6DEE5C)',0,'2026-10-20 13:58:19'),(366,100313,'processing','QA Admin marked order as processing',1,'2026-10-20 13:59:48'),(367,100314,'confirmed','Payment verified via ZiniPay (Txn: TXN-SBX-3DE6778BB8)',0,'2026-10-20 13:59:49'),(368,100314,'processing','QA Admin marked order as processing',1,'2026-10-20 14:06:10');
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_phone` varchar(30) NOT NULL,
  `shipping_address` text NOT NULL,
  `shipping_area` varchar(100) DEFAULT NULL,
  `shipping_district` varchar(100) NOT NULL,
  `shipping_division` varchar(100) DEFAULT NULL,
  `courier_name` varchar(100) DEFAULT NULL,
  `tracking_code` varchar(100) DEFAULT NULL,
  `estimated_delivery` date DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  `discount_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `coupon_code` varchar(50) DEFAULT NULL,
  `shipping_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `tax_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(12,2) NOT NULL,
  `payment_method` enum('zinipay','cod') NOT NULL DEFAULT 'zinipay',
  `payment_status` enum('pending','processing','completed','failed','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `order_status` enum('pending','confirmed','processing','packed','shipped','delivered','cancelled','failed','returned','refunded') NOT NULL DEFAULT 'pending',
  `customer_notes` text DEFAULT NULL,
  `internal_notes` text DEFAULT NULL,
  `failure_reason` varchar(255) DEFAULT NULL,
  `placed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `delivered_at` timestamp NULL DEFAULT NULL,
  `returned_at` timestamp NULL DEFAULT NULL,
  `refunded_at` timestamp NULL DEFAULT NULL,
  `return_requested` tinyint(1) NOT NULL DEFAULT 0,
  `return_reason` text DEFAULT NULL,
  `return_requested_at` timestamp NULL DEFAULT NULL,
  `refund_requested` tinyint(1) NOT NULL DEFAULT 0,
  `refund_requested_at` timestamp NULL DEFAULT NULL,
  `cancel_reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `idx_orders_number` (`order_number`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`order_status`),
  KEY `idx_orders_payment_status` (`payment_status`),
  KEY `idx_orders_phone` (`customer_phone`),
  KEY `idx_orders_placed` (`placed_at`),
  KEY `idx_orders_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=100315 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (100312,'ORD-DUP-1792504571',NULL,'Test QA Customer','qa@techstore.com','01700000000','Dhaka',NULL,'',NULL,NULL,NULL,NULL,15000.00,0.00,NULL,0.00,0.00,15000.00,'zinipay','completed','processing',NULL,'',NULL,'2026-10-20 13:56:11',NULL,NULL,NULL,0,NULL,NULL,0,NULL,NULL,'2026-10-20 13:56:11','2026-10-20 13:58:19',NULL),(100313,'ORD-DUP-1792504699',NULL,'Test QA Customer','qa@techstore.com','01700000000','Dhaka',NULL,'',NULL,NULL,NULL,NULL,15000.00,0.00,NULL,0.00,0.00,15000.00,'zinipay','completed','processing',NULL,'',NULL,'2026-10-20 13:58:19',NULL,NULL,NULL,0,NULL,NULL,0,NULL,NULL,'2026-10-20 13:58:19','2026-10-20 13:59:48',NULL),(100314,'ORD-DUP-1792504789',NULL,'Test QA Customer','qa@techstore.com','01700000000','Dhaka',NULL,'',NULL,NULL,NULL,NULL,15000.00,0.00,NULL,0.00,0.00,15000.00,'zinipay','completed','processing',NULL,'',NULL,'2026-10-20 13:59:49',NULL,NULL,NULL,0,NULL,NULL,0,NULL,NULL,'2026-10-20 13:59:49','2026-10-20 14:06:10',NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `token` varchar(128) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_password_resets_email` (`email`),
  KEY `idx_password_resets_token` (`token`),
  KEY `idx_password_resets_expires_at` (`expires_at`),
  KEY `idx_password_resets_used_at` (`used_at`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
INSERT INTO `password_resets` VALUES (3,'customer_test_6ad709d7b3180@example.com','214529d750abdb7a54f48edaea09f85f28a008e411f45ff10dd41ef0c22e40b6',NULL,NULL,'2026-10-20 06:27:37','2026-10-20 06:27:37','2026-10-20 06:27:36'),(4,'customer_test_6ad70d249bba5@example.com','2636857c8c91313ec6e5489280d0e27b8fe52a6be6f7701c57513faf11f673af',NULL,NULL,'2026-10-20 06:41:41','2026-10-20 06:41:41','2026-10-20 06:41:41'),(5,'customer_test_6ad70d8a5eb76@example.com','f3ea43da23d977f4b4b75e37788ca4b16a5bf1d2f04588c8dc5fd49b19051f16',NULL,NULL,'2026-10-20 06:43:23','2026-10-20 06:43:23','2026-10-20 06:43:23'),(6,'customer_test_6ad710b85dbca@example.com','bb7c8321dc860254df771d7baa5e3dcdcbaf775f225cd1865d7cd668104efcd9',NULL,NULL,'2026-10-20 06:56:57','2026-10-20 06:56:57','2026-10-20 06:56:57'),(7,'customer_test_6ad7158c959dd@example.com','2d5afce19c296b89742dd7550dee31d992ed717b0994024ef9c4a466b23b9174',NULL,NULL,'2026-10-20 07:17:33','2026-10-20 07:17:33','2026-10-20 07:17:33'),(8,'customer_test_6ad7179c49249@example.com','9ec73d568c89668d6b2cd023326b076ebaad922101bd89d1226368421df34aa5',NULL,NULL,'2026-10-20 07:26:21','2026-10-20 07:26:21','2026-10-20 07:26:21'),(9,'customer_test_6ad71c131eae3@example.com','9309427945059d501896940594b5597464db0b1661e7de1a0e64c61c9855b246',NULL,NULL,'2026-10-20 07:45:24','2026-10-20 07:45:24','2026-10-20 07:45:23'),(10,'customer_test_6ad71fcf6101a@example.com','2fb8eabffe2545f77282ffd8f86bb2eaf195d0716bcef9cc1261f8467a230b5b',NULL,NULL,'2026-10-20 08:01:20','2026-10-20 08:01:20','2026-10-20 08:01:20'),(11,'customer_test_6ad72d4c2190c@example.com','cd5df20f128afcddae87de978a09818ff078c65e74ea2855c627cd1db2ec8248',NULL,NULL,'2026-10-20 08:58:53','2026-10-20 08:58:53','2026-10-20 08:58:52');
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `gateway` varchar(50) NOT NULL DEFAULT 'zinipay',
  `invoice_id` varchar(100) DEFAULT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'BDT',
  `status` enum('pending','processing','completed','failed','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `payment_url` text DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `raw_payload` longtext DEFAULT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoice_id` (`invoice_id`),
  UNIQUE KEY `transaction_id` (`transaction_id`),
  KEY `idx_payments_order` (`order_id`),
  KEY `idx_payments_invoice` (`invoice_id`),
  KEY `idx_payments_transaction` (`transaction_id`),
  KEY `idx_payments_status` (`status`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=137 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (134,100312,'zinipay','inv_dup_1792504571','TXN-SBX-FF42F345AE',15000.00,'BDT','completed',NULL,'test_valid_signature','{\"status\":\"success\",\"data\":{\"invoice_id\":\"inv_dup_1792504571\",\"transaction_id\":\"TXN-SBX-FF42F345AE\",\"status\":\"completed\",\"amount\":15000,\"currency\":\"BDT\",\"payment_method\":\"bkash\"}}','2026-10-20 13:56:11','2026-10-20 13:56:11','2026-10-20 13:58:19'),(135,100313,'zinipay','inv_dup_1792504699','TXN-SBX-7FDE6DEE5C',15000.00,'BDT','completed',NULL,'test_valid_signature','{\"status\":\"success\",\"data\":{\"invoice_id\":\"inv_dup_1792504699\",\"transaction_id\":\"TXN-SBX-7FDE6DEE5C\",\"status\":\"completed\",\"amount\":15000,\"currency\":\"BDT\",\"payment_method\":\"bkash\"}}','2026-10-20 13:58:19','2026-10-20 13:58:19','2026-10-20 13:59:48'),(136,100314,'zinipay','inv_dup_1792504789','TXN-SBX-3DE6778BB8',15000.00,'BDT','completed',NULL,'test_valid_signature','{\"status\":\"success\",\"data\":{\"invoice_id\":\"inv_dup_1792504789\",\"transaction_id\":\"TXN-SBX-3DE6778BB8\",\"status\":\"completed\",\"amount\":15000,\"currency\":\"BDT\",\"payment_method\":\"bkash\"}}','2026-10-20 13:59:49','2026-10-20 13:59:49','2026-10-20 14:06:10');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_images` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `image_path` varchar(1000) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_primary` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_prod_images_order` (`product_id`,`sort_order`),
  CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (76,385,'/uploads/products/prod_afc6459b70d686d4_1792252122.png',NULL,0,1,'2026-10-17 15:48:42'),(79,384,'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTgt8QZ6jQ6T8Ei7ymTK5DBEosbp55A56B26llrshmNjC5PDTiLFkEQw6o&s=10',NULL,0,1,'2026-10-17 16:02:58'),(94,390,'https://www.mobiledokan.com/media/apple-iphone-18-pro-max-burgundy-official-color-image.webp',NULL,0,1,'2026-10-19 16:22:56'),(95,401,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,0,1,'2026-10-20 13:56:10'),(96,402,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,0,1,'2026-10-20 13:58:18'),(97,403,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,0,1,'2026-10-20 13:59:47'),(98,404,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,0,1,'2026-10-20 14:06:09');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_questions`
--

DROP TABLE IF EXISTS `product_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_questions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `author_name` varchar(150) NOT NULL,
  `author_email` varchar(150) DEFAULT NULL,
  `question` text NOT NULL,
  `answer` text DEFAULT NULL,
  `answered_by` int(10) unsigned DEFAULT NULL,
  `answered_at` datetime DEFAULT NULL,
  `status` enum('pending','answered','rejected') NOT NULL DEFAULT 'pending',
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_pq_product` (`product_id`),
  KEY `idx_pq_user` (`user_id`),
  KEY `idx_pq_status` (`status`),
  CONSTRAINT `fk_pq_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_questions`
--

LOCK TABLES `product_questions` WRITE;
/*!40000 ALTER TABLE `product_questions` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_specifications`
--

DROP TABLE IF EXISTS `product_specifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_specifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `field_id` int(10) unsigned NOT NULL,
  `value` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_prod_field` (`product_id`,`field_id`),
  KEY `idx_prod_specs_field_val` (`field_id`,`value`(100)),
  CONSTRAINT `fk_prod_specs_field` FOREIGN KEY (`field_id`) REFERENCES `specification_fields` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_prod_specs_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_specifications`
--

LOCK TABLES `product_specifications` WRITE;
/*!40000 ALTER TABLE `product_specifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_specifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variants` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `idx_prod_variants_sku` (`sku`),
  KEY `idx_prod_variants_product` (`product_id`),
  CONSTRAINT `fk_product_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (33,390,'12GB/256GB','VAR-390-488609',299999.00,NULL,50,NULL,'active','2026-10-19 16:22:56','2026-10-19 16:54:38'),(34,390,'12GB/512GB','VAR-390-0D4E5C',339999.00,NULL,50,NULL,'active','2026-10-19 16:22:56','2026-10-19 16:54:38'),(35,390,'12GB/1TB','VAR-390-605B2B',429999.00,NULL,50,NULL,'active','2026-10-19 16:22:56','2026-10-19 16:54:38'),(36,390,'12GB/2TB','VAR-390-2C12B9',539999.00,NULL,50,NULL,'active','2026-10-19 16:22:56','2026-10-19 16:54:38');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `brand_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `short_description` varchar(500) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `colors` longtext DEFAULT NULL,
  `specifications` longtext DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `low_stock_threshold` int(11) NOT NULL DEFAULT 5,
  `thumbnail` varchar(1000) DEFAULT NULL,
  `video` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','hidden','out_of_stock','archived') NOT NULL DEFAULT 'draft',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_bestseller` tinyint(1) NOT NULL DEFAULT 0,
  `is_mobile` tinyint(1) NOT NULL DEFAULT 0,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `reviews_count` int(10) unsigned NOT NULL DEFAULT 0,
  `views_count` int(10) unsigned NOT NULL DEFAULT 0,
  `sales_count` int(10) unsigned NOT NULL DEFAULT 0,
  `warranty` varchar(100) DEFAULT NULL,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `sku` (`sku`),
  KEY `fk_products_category` (`category_id`),
  KEY `fk_products_brand` (`brand_id`),
  KEY `idx_products_slug` (`slug`),
  KEY `idx_products_sku` (`sku`),
  KEY `idx_products_status_category` (`status`,`category_id`),
  KEY `idx_products_price` (`price`),
  KEY `idx_products_featured` (`is_featured`),
  KEY `idx_products_bestseller` (`is_bestseller`),
  CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=405 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (384,13,34,'MacBook Air M3','macbook-air-m3','TECH-029254AD','lkejr2 ierhiu 4aiercy','sdfrhguw4jr yawgheru3uyr xdfhgjhdh srkvjgtgvfhtg4 fg u4htvy vb xzevu','[{\"name\":\"Color 1\",\"hex\":\"#2563EB\",\"rgb\":\"rgb(37, 99, 235)\"}]',NULL,190000.00,180000.00,100,5,'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTgt8QZ6jQ6T8Ei7ymTK5DBEosbp55A56B26llrshmNjC5PDTiLFkEQw6o&s=10',NULL,'published',1,0,0,0.00,0,22,0,NULL,NULL,NULL,'2026-10-17 15:36:47','2026-10-20 14:05:25'),(385,10,NULL,'Test Phone Upload CLI','test-phone-upload-cli','TECH-46606BB9','Test short description','Test detailed description for upload test',NULL,NULL,49999.00,45999.00,20,5,'/uploads/products/prod_afc6459b70d686d4_1792252122.png',NULL,'archived',0,0,0,0.00,0,0,0,NULL,NULL,NULL,'2026-10-17 15:48:42','2026-10-17 16:02:29'),(390,14,34,'Iphone 18 Pro Max','iphone-18-pro-max','TECH-00DA2799','kzeriu r ffhi4uwr5huhw4c e erfihec','dkhrfgwy54c  ufih heecvht yr4iuc gyhdiuyti vwhr5tuiwcv','[{\"name\":\"Color 1\",\"hex\":\"#FA7000\",\"rgb\":\"rgb(250, 112, 0)\"},{\"name\":\"Color 2\",\"hex\":\"#C15106\",\"rgb\":\"rgb(193, 81, 6)\"}]','[{\"section_name\":\"Display\",\"specs\":[{\"name\":\"Size\",\"value\":\"6.9-inch (~90.7% screen-to-body ratio)\"},{\"name\":\"Type\",\"value\":\"LTPO Super Retina XDR OLED\"}]},{\"section_name\":\"Performance & Processor\",\"specs\":[{\"name\":\"Chipset\",\"value\":\"A20 Pro (2 nm)\"},{\"name\":\"CPU Speed\",\"value\":\"2x GHz + 4x GHz\"}]},{\"section_name\":\"Memory & Storage\",\"specs\":[{\"name\":\"RAM\",\"value\":\"12GB\"},{\"name\":\"Internal Storage\",\"value\":\"256GB, 512GB, 1TB, 2TB NVMe\"}]},{\"section_name\":\"Rear Camera\",\"specs\":[{\"name\":\"Resolution\",\"value\":\"48 MP, f\\/1.6-4.0, 24mm (wide), 1\\/1.28\\\", 1.22µm, dual pixel PDAF, sensor-shift OIS 48 MP, f\\/2.8, 100mm (periscope telephoto), 1\\/2.55\\\", 0.7µm, PDAF, 3D sensor‑shift OIS, 4x optical zoom 48 MP, f\\/2.2, 13mm, 120˚ (ultrawide), 1\\/2.55\\\", 0.7µm, PDAF TOF 3D LiDAR scanner (depth)\"},{\"name\":\"Features\",\"value\":\"Dual-LED dual-tone flash, HDR (photo\\/panorama)\"}]},{\"section_name\":\"Front Camera\",\"specs\":[{\"name\":\"Resolution\",\"value\":\"18 MP multi-aspect, f\\/1.9, 20mm (ultrawide), PDAF SL 3D, (depth\\/biometrics sensor)\"},{\"name\":\"Features\",\"value\":\"HDR, Dolby Vision HDR, 3D (spatial) audio, stereo sound rec., ProRes RAW, Apple Log 2\"}]}]',299999.00,NULL,50,5,'https://www.mobiledokan.com/media/apple-iphone-18-pro-max-burgundy-official-color-image.webp',NULL,'published',1,1,1,0.00,0,75,0,NULL,NULL,NULL,'2026-10-18 13:52:02','2026-10-20 08:59:06'),(401,10,34,'QA Flagship Workstation 1792504570','qa-flagship-workstation-1792504570','TECH-637D0E8C','High-end workstation engineered for intensive QA tasks.','Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.',NULL,NULL,175000.00,165000.00,30,8,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,'draft',0,0,0,0.00,0,0,0,NULL,NULL,NULL,'2026-10-20 13:56:10','2026-10-20 14:06:10'),(402,10,34,'QA Flagship Workstation 1792504698','qa-flagship-workstation-1792504698','TECH-29CFADAE','High-end workstation engineered for intensive QA tasks.','Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.',NULL,NULL,175000.00,165000.00,30,8,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,'draft',0,0,0,0.00,0,0,0,NULL,NULL,NULL,'2026-10-20 13:58:18','2026-10-20 13:58:18'),(403,10,34,'QA Flagship Workstation 1792504787','qa-flagship-workstation-1792504787','TECH-9BA2CE92','High-end workstation engineered for intensive QA tasks.','Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.',NULL,NULL,175000.00,165000.00,30,8,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,'draft',0,0,0,0.00,0,0,0,NULL,NULL,NULL,'2026-10-20 13:59:47','2026-10-20 13:59:48'),(404,10,34,'QA Flagship Workstation 1792505169','qa-flagship-workstation-1792505169','TECH-81175647','High-end workstation engineered for intensive QA tasks.','Comprehensive multi-core performance workstation with ECC memory, dual NVMe arrays, and liquid-cooled thermals.',NULL,NULL,175000.00,165000.00,30,8,'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80',NULL,'draft',0,0,0,0.00,0,0,0,NULL,NULL,NULL,'2026-10-20 14:06:09','2026-10-20 14:06:09');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotion_products`
--

DROP TABLE IF EXISTS `promotion_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `promotion_products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `promotion_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `custom_discount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_promo_product` (`promotion_id`,`product_id`),
  KEY `idx_promo_prod_product` (`product_id`),
  CONSTRAINT `fk_promotion_products_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_promotion_products_promo` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=129 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotion_products`
--

LOCK TABLES `promotion_products` WRITE;
/*!40000 ALTER TABLE `promotion_products` DISABLE KEYS */;
INSERT INTO `promotion_products` VALUES (125,69,401,NULL,'2026-10-20 13:56:10'),(126,70,402,NULL,'2026-10-20 13:58:19'),(127,71,403,NULL,'2026-10-20 13:59:48'),(128,73,404,NULL,'2026-10-20 14:06:10');
/*!40000 ALTER TABLE `promotion_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `promotions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `discount_type` enum('percentage','fixed') NOT NULL DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL DEFAULT 0.00,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `alert_before_end_at` datetime DEFAULT NULL,
  `alert_sent_at` datetime DEFAULT NULL,
  `is_flash_sale` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_promotions_slug` (`slug`),
  KEY `idx_promotions_status_dates` (`status`,`start_date`,`end_date`),
  KEY `idx_promotions_flash_sale` (`is_flash_sale`)
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (69,'Weekend Tech Flash Sale 1792504570','weekend-tech-flash-sale-1792504570',NULL,NULL,'percentage',10.00,'2026-10-20 15:56:10','2026-10-27 14:56:10','2026-10-26 14:56:10',NULL,1,'inactive','2026-10-20 13:56:10','2026-10-20 13:56:10'),(70,'Weekend Tech Flash Sale 1792504699','weekend-tech-flash-sale-1792504699',NULL,NULL,'percentage',10.00,'2026-10-20 15:58:19','2026-10-27 14:58:19','2026-10-26 14:58:19',NULL,1,'inactive','2026-10-20 13:58:19','2026-10-20 13:58:19'),(71,'Weekend Tech Flash Sale 1792504788','weekend-tech-flash-sale-1792504788',NULL,NULL,'percentage',10.00,'2026-10-20 15:59:48','2026-10-27 14:59:48','2026-10-26 14:59:48',NULL,1,'inactive','2026-10-20 13:59:48','2026-10-20 13:59:48'),(73,'Weekend Tech Flash Sale 1792505170','weekend-tech-flash-sale-1792505170',NULL,NULL,'percentage',10.00,'2026-10-20 16:06:10','2026-10-27 15:06:10','2026-10-26 15:06:10',NULL,1,'inactive','2026-10-20 14:06:10','2026-10-20 14:06:10');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recently_viewed`
--

DROP TABLE IF EXISTS `recently_viewed`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recently_viewed` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_product_view` (`user_id`,`product_id`),
  KEY `fk_rec_viewed_product` (`product_id`),
  KEY `idx_rec_viewed_user` (`user_id`,`viewed_at`),
  CONSTRAINT `fk_rec_viewed_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rec_viewed_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=69 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recently_viewed`
--

LOCK TABLES `recently_viewed` WRITE;
/*!40000 ALTER TABLE `recently_viewed` DISABLE KEYS */;
/*!40000 ALTER TABLE `recently_viewed` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `refund_proofs`
--

DROP TABLE IF EXISTS `refund_proofs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `refund_proofs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `transaction_id` varchar(100) NOT NULL,
  `amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `refund_date` date NOT NULL,
  `proof_image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_refund_proof_order` (`order_id`),
  KEY `idx_refund_proof_tx` (`transaction_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `refund_proofs`
--

LOCK TABLES `refund_proofs` WRITE;
/*!40000 ALTER TABLE `refund_proofs` DISABLE KEYS */;
/*!40000 ALTER TABLE `refund_proofs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `return_requests`
--

DROP TABLE IF EXISTS `return_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `return_requests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `return_number` varchar(50) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `order_id` int(10) unsigned NOT NULL,
  `order_item_id` int(10) unsigned DEFAULT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `reason` enum('damaged','defective','wrong_product','missing_item','size_mismatch','other') NOT NULL DEFAULT 'other',
  `quantity` int(10) unsigned NOT NULL DEFAULT 1,
  `description` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `status` enum('requested','under_review','approved','pickup_scheduled','received','refund_processing','refunded','rejected') NOT NULL DEFAULT 'requested',
  `refund_method` varchar(50) DEFAULT NULL,
  `refund_account_details` varchar(255) DEFAULT NULL,
  `refund_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `return_number` (`return_number`),
  KEY `idx_returns_user_status` (`user_id`,`status`),
  KEY `idx_returns_order` (`order_id`),
  CONSTRAINT `fk_returns_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_returns_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `return_requests`
--

LOCK TABLES `return_requests` WRITE;
/*!40000 ALTER TABLE `return_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `return_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `title` varchar(150) DEFAULT NULL,
  `comment` text NOT NULL,
  `is_verified_purchase` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_reviews_product_status` (`product_id`,`status`),
  KEY `idx_reviews_status` (`status`),
  KEY `idx_reviews_user_created` (`user_id`,`created_at`),
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=82 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (81,401,NULL,'QA Reviewer',5,'Superb!','Flawless product build quality.',0,'rejected','2026-10-20 13:56:10','2026-10-20 14:06:10');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_requests`
--

DROP TABLE IF EXISTS `service_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `service_requests` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `request_number` varchar(50) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `issue_type` enum('hardware_defect','performance_issue','display_screen','battery_power','connectivity','other') NOT NULL DEFAULT 'hardware_defect',
  `description` text NOT NULL,
  `attachment_url` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(30) NOT NULL,
  `status` enum('submitted','reviewing','approved','in_service','completed','rejected') NOT NULL DEFAULT 'submitted',
  `admin_notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `request_number` (`request_number`),
  KEY `idx_service_user_status` (`user_id`,`status`),
  KEY `idx_service_order` (`order_id`),
  CONSTRAINT `fk_service_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_service_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_requests`
--

LOCK TABLES `service_requests` WRITE;
/*!40000 ALTER TABLE `service_requests` DISABLE KEYS */;
/*!40000 ALTER TABLE `service_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(50) NOT NULL DEFAULT 'general',
  `key` varchar(100) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`),
  KEY `idx_settings_group` (`group`)
) ENGINE=InnoDB AUTO_INCREMENT=3484 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'social','whatsapp_number','+880 1700-000000','2026-09-18 01:16:46','2026-10-20 13:59:45'),(2,'social','whatsapp_enabled','1','2026-09-18 01:16:46','2026-10-20 13:59:45'),(3,'social','whatsapp_default_message','Hello','2026-09-18 01:16:46','2026-10-20 13:26:53'),(4,'social','whatsapp_support_name','ubuyee Concierge','2026-09-18 01:16:46','2026-10-20 13:26:53'),(5,'seo','analytics_id','G-PREMIUMTECH','2026-09-18 01:16:46','2026-09-18 01:16:46'),(6,'seo','analytics_enabled','1','2026-09-18 01:16:46','2026-10-07 15:02:06'),(7,'seo','site_title','ubuyee — Flagship Audio & Premium Tech','2026-09-18 01:16:46','2026-10-13 13:41:09'),(8,'seo','meta_description','Premium high-performance technology store delivering genuine gadgets.','2026-09-18 01:16:46','2026-10-13 13:41:09'),(9,'seo','google_verification_code','google-site-verification-premium-tech-token','2026-09-18 01:16:46','2026-09-18 01:16:46'),(10,'seo','canonical_base_url','http://localhost/premium-tech-ecommerce-1','2026-09-18 01:16:46','2026-09-18 01:16:46'),(11,'seo','og_default_image','/assets/images/og-default.jpg','2026-09-18 01:16:46','2026-09-18 01:16:46'),(12,'seo','robots_indexing','index, follow','2026-09-18 01:16:46','2026-09-18 01:16:46'),(13,'general','store_name','Ubuyee','2026-09-18 01:16:46','2026-10-20 14:06:10'),(14,'general','store_email','contact@abrarhasan.dev','2026-09-18 01:16:46','2026-10-20 14:06:10'),(15,'general','store_phone','+880 1711-223344','2026-09-18 01:16:46','2026-10-20 14:06:10'),(16,'general','store_address','Dhaka','2026-09-18 01:16:46','2026-10-17 07:02:06'),(17,'commerce','currency_code','BDT','2026-09-18 01:16:46','2026-10-20 13:59:45'),(18,'commerce','currency_symbol','৳','2026-09-18 01:16:46','2026-10-20 13:59:45'),(19,'commerce','product_limit','50','2026-09-18 01:16:46','2026-10-20 13:59:45'),(20,'shipping','delivery_inside_dhaka','60.00','2026-09-18 01:16:46','2026-10-20 13:59:45'),(21,'shipping','delivery_outside_dhaka','120.00','2026-09-18 01:16:46','2026-10-20 13:59:45'),(27,'shipping','free_shipping_threshold','50000.00','2026-09-18 01:17:13','2026-10-20 13:59:45'),(44,'commerce','prevent_out_of_stock_orders','1','2026-09-18 01:17:13','2026-10-20 13:59:45'),(331,'general','site_logo','/uploads/settings/logo_6acd132a1012d.png','2026-10-10 12:34:17','2026-10-13 08:21:04'),(332,'general','site_favicon','/uploads/settings/favicon_6acd152678847.png','2026-10-10 12:34:17','2026-10-13 08:21:04'),(408,'email','smtp_host','mail.abrarhasan.dev','2026-10-11 15:37:45','2026-10-11 15:37:45'),(409,'email','smtp_port','587','2026-10-11 15:37:45','2026-10-11 15:37:45'),(410,'email','smtp_encryption','tls','2026-10-11 15:37:45','2026-10-11 15:37:45'),(411,'email','smtp_username','contact@abrarhasan.dev','2026-10-11 15:37:45','2026-10-11 15:37:45'),(412,'email','smtp_password','Ethen5264','2026-10-11 15:37:45','2026-10-11 15:37:45'),(413,'email','email_sender_name','ubuyee','2026-10-11 15:37:45','2026-10-12 13:42:42'),(414,'email','email_sender_address','contact@abrarhasan.dev','2026-10-11 15:37:45','2026-10-11 15:37:45'),(415,'email','order_notification_email','contact@abrarhasan.dev','2026-10-11 15:37:45','2026-10-11 15:37:45'),(530,'general','store_tagline','Premium Tech. Better Tomorrow.','2026-10-12 15:11:32','2026-10-17 07:02:06'),(713,'commerce','tax_rate','0.00','2026-10-12 17:02:29','2026-10-20 13:59:45'),(714,'commerce','min_order_amount','0.00','2026-10-12 17:02:29','2026-10-20 13:59:45'),(715,'commerce','default_stock_threshold','5','2026-10-12 17:02:29','2026-10-20 13:59:45'),(1130,'payment','zinipay_api_key','test_api_key_placeholder','2026-10-13 08:49:55','2026-10-13 12:50:03'),(1131,'payment','zinipay_webhook_secret','test_webhook_secret_placeholder','2026-10-13 08:49:55','2026-10-13 12:50:03'),(1132,'payment','zinipay_sandbox','1','2026-10-13 08:49:55','2026-10-13 12:50:03'),(1133,'payment','cod_enabled','1','2026-10-13 08:49:55','2026-10-13 12:50:03'),(1353,'shipping','estimated_delivery_inside','24 - 48 Hours','2026-10-13 13:30:28','2026-10-13 14:35:57'),(1354,'shipping','estimated_delivery_outside','3 - 5 Business Days','2026-10-13 13:30:28','2026-10-13 14:35:57'),(1870,'social','facebook_url','https://facebook.com/ubuyee','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1871,'social','facebook_enabled','1','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1876,'social','youtube_url','https://youtube.com/@ubuyee','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1877,'social','youtube_enabled','1','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1878,'social','instagram_url','https://instagram.com/ubuyee','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1879,'social','instagram_enabled','1','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1880,'social','tiktok_url','https://tiktok.com/@techstore','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1881,'social','tiktok_enabled','0','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1882,'social','x_url','https://x.com/ubuyee','2026-10-13 14:31:42','2026-10-20 13:26:53'),(1883,'social','x_enabled','1','2026-10-13 14:31:42','2026-10-20 13:26:53'),(2709,'social','linkedin_enabled','0','2026-10-17 05:33:00','2026-10-20 13:26:53'),(2797,'social','linkedin_url','https://linkedin.com/company/ubuyee','2026-10-17 05:34:30','2026-10-20 13:26:53');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specification_fields`
--

DROP TABLE IF EXISTS `specification_fields`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `specification_fields` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `group_id` int(10) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `field_type` enum('text','number','select','boolean') NOT NULL DEFAULT 'text',
  `options` text DEFAULT NULL,
  `unit` varchar(20) DEFAULT NULL,
  `is_filterable` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_spec_fields_group` (`group_id`,`sort_order`),
  KEY `idx_spec_fields_filter` (`is_filterable`),
  CONSTRAINT `fk_spec_fields_group` FOREIGN KEY (`group_id`) REFERENCES `specification_groups` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=397 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specification_fields`
--

LOCK TABLES `specification_fields` WRITE;
/*!40000 ALTER TABLE `specification_fields` DISABLE KEYS */;
/*!40000 ALTER TABLE `specification_fields` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `specification_groups`
--

DROP TABLE IF EXISTS `specification_groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `specification_groups` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_spec_groups_category` (`category_id`,`sort_order`),
  CONSTRAINT `fk_spec_groups_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `specification_groups`
--

LOCK TABLES `specification_groups` WRITE;
/*!40000 ALTER TABLE `specification_groups` DISABLE KEYS */;
/*!40000 ALTER TABLE `specification_groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `support_messages`
--

DROP TABLE IF EXISTS `support_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_id` int(10) unsigned NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `message` text NOT NULL,
  `attachment_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_support_msg_ticket` (`ticket_id`,`created_at`),
  CONSTRAINT `fk_support_msg_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `support_tickets` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_messages`
--

LOCK TABLES `support_messages` WRITE;
/*!40000 ALTER TABLE `support_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `support_tickets`
--

DROP TABLE IF EXISTS `support_tickets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `support_tickets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `ticket_number` varchar(50) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `order_id` int(10) unsigned DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `category` enum('order_issue','payment_issue','delivery_issue','product_problem','return_refund','warranty','account_problem','other') NOT NULL DEFAULT 'other',
  `priority` enum('low','medium','high') NOT NULL DEFAULT 'medium',
  `status` enum('open','in_progress','waiting_for_customer','resolved','closed') NOT NULL DEFAULT 'open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `ticket_number` (`ticket_number`),
  KEY `idx_tickets_user_status` (`user_id`,`status`),
  KEY `idx_tickets_order` (`order_id`),
  CONSTRAINT `fk_tickets_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_tickets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `support_tickets`
--

LOCK TABLES `support_tickets` WRITE;
/*!40000 ALTER TABLE `support_tickets` DISABLE KEYS */;
/*!40000 ALTER TABLE `support_tickets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `top_categories`
--

DROP TABLE IF EXISTS `top_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `top_categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `custom_url` varchar(255) DEFAULT NULL,
  `sort_order` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_top_cat_category_id` (`category_id`),
  KEY `idx_top_cat_is_active` (`is_active`),
  KEY `idx_top_cat_sort_order` (`sort_order`),
  CONSTRAINT `fk_top_categories_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `top_categories`
--

LOCK TABLES `top_categories` WRITE;
/*!40000 ALTER TABLE `top_categories` DISABLE KEYS */;
INSERT INTO `top_categories` VALUES (1,13,'Laptops','Work. Create. Play.','/assets/images/bestselling/cat_laptop.png',NULL,1,1,'2026-10-17 12:46:42','2026-10-17 14:19:29'),(2,14,'Smartphones','Capture. Connect. Do more.','/assets/images/bestselling/cat_smartphone.png',NULL,2,1,'2026-10-17 12:46:42','2026-10-17 12:46:42'),(3,15,'Accessories','Small things. Big difference.','/assets/images/bestselling/cat_accessories.png',NULL,3,1,'2026-10-17 12:46:42','2026-10-17 12:46:42'),(4,11,'TV\'s','Cinematic view. Pure clarity.','/assets/images/bestselling/cat_tv.png',NULL,4,1,'2026-10-17 12:46:42','2026-10-17 12:46:42');
/*!40000 ALTER TABLE `top_categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `original_email` varchar(150) DEFAULT NULL,
  `google_id` varchar(100) DEFAULT NULL,
  `facebook_id` varchar(100) DEFAULT NULL,
  `auth_provider` varchar(50) NOT NULL DEFAULT 'local',
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `avatar` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `verification_code` varchar(6) DEFAULT NULL,
  `verification_code_expires_at` timestamp NULL DEFAULT NULL,
  `verification_attempts` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `inactivity_warning_3d_at` timestamp NULL DEFAULT NULL,
  `inactivity_warning_7d_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_token_expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_users_email` (`email`),
  KEY `idx_users_status` (`status`),
  KEY `idx_users_phone` (`phone`),
  KEY `idx_users_google_id` (`google_id`),
  KEY `idx_users_facebook_id` (`facebook_id`),
  KEY `idx_users_auth_provider` (`auth_provider`),
  KEY `idx_users_reset_token` (`reset_token`)
) ENGINE=InnoDB AUTO_INCREMENT=234 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (216,'QA Customer','qa_customer_1792153003@techstore.com',NULL,NULL,NULL,'local','$2y$12$tS6LC9w4R73KLGDQOBg8YOu9qH3RaFTK1F0Uge6dNSTQzCVE5JxqS','01712345678',NULL,'active',NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'2026-10-16 12:16:44','2026-10-20 14:06:10');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist_items`
--

DROP TABLE IF EXISTS `wishlist_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlist_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `wishlist_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_wishlist_product` (`wishlist_id`,`product_id`),
  KEY `idx_wishlist_items_prod` (`product_id`),
  CONSTRAINT `fk_wishlist_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_items_wishlist` FOREIGN KEY (`wishlist_id`) REFERENCES `wishlists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist_items`
--

LOCK TABLES `wishlist_items` WRITE;
/*!40000 ALTER TABLE `wishlist_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlist_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlists` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `session_id` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_wishlists_user` (`user_id`),
  KEY `idx_wishlists_session` (`session_id`),
  CONSTRAINT `fk_wishlists_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlists`
--

LOCK TABLES `wishlists` WRITE;
/*!40000 ALTER TABLE `wishlists` DISABLE KEYS */;
INSERT INTO `wishlists` VALUES (71,216,'guest_51585f334ba01d691bb12cc37480b09c','2026-10-16 12:16:45','2026-10-16 12:16:45'),(72,NULL,'test_sess_1792433634','2026-10-19 18:13:54','2026-10-19 18:13:54');
/*!40000 ALTER TABLE `wishlists` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'premium_tech_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-10-20 20:06:19
