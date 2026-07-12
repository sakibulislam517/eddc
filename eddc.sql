-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: eddc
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
-- Table structure for table `admin`
--

DROP TABLE IF EXISTS `admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cus_id` int(11) DEFAULT NULL,
  `branch_id` int(11) NOT NULL DEFAULT 0,
  `department_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `name_bn` varchar(255) DEFAULT NULL,
  `designation_id` int(11) DEFAULT NULL,
  `user_type_id` int(11) DEFAULT NULL,
  `user_name` varchar(50) DEFAULT NULL,
  `pass` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contact_number` varchar(50) DEFAULT NULL,
  `official_number` varchar(50) DEFAULT NULL,
  `sms_number` varchar(50) DEFAULT NULL,
  `whatsapp_number` varchar(50) DEFAULT NULL,
  `urgent_contact_number` varchar(50) DEFAULT NULL,
  `martial_status` varchar(20) DEFAULT NULL,
  `spouse_name` varchar(255) DEFAULT NULL,
  `spouse_profession` varchar(255) DEFAULT NULL,
  `total_son` tinyint(4) DEFAULT NULL,
  `total_daughter` tinyint(4) DEFAULT NULL,
  `father_name` varchar(255) DEFAULT NULL,
  `mother_name` varchar(255) DEFAULT NULL,
  `date_of_birth` varchar(20) DEFAULT NULL,
  `religion` varchar(30) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `blood_group` varchar(20) DEFAULT NULL,
  `nid` varchar(50) DEFAULT NULL,
  `home_district` varchar(50) DEFAULT NULL,
  `present_address` varchar(500) DEFAULT NULL,
  `permanent_address` varchar(500) DEFAULT NULL,
  `joining_date` varchar(20) DEFAULT NULL,
  `mejor_subject` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `job_status` varchar(30) DEFAULT NULL,
  `academic_info` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `coordinator_sig_status` tinyint(4) DEFAULT 0,
  `principle_sig_status` tinyint(4) DEFAULT 0,
  `class_teacher_id` int(11) DEFAULT NULL COMMENT 'class teacher',
  `section_teacher_id` int(11) DEFAULT NULL COMMENT 'class teacher',
  `created_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `access` varchar(5000) DEFAULT NULL,
  `page_permission` text DEFAULT NULL,
  `is_staff` tinyint(4) NOT NULL DEFAULT 1,
  `view_type` enum('all','own','branch','') DEFAULT NULL,
  `inactive_reason` varchar(500) DEFAULT NULL,
  `inactive_date` varchar(30) DEFAULT NULL,
  `inactive_by` int(11) DEFAULT NULL,
  `token` varchar(500) DEFAULT NULL,
  `token_updated_date` varchar(30) DEFAULT NULL,
  `device_id` varchar(500) DEFAULT NULL,
  `login_status` tinyint(4) DEFAULT 0,
  `app_code` int(5) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_name` (`user_name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin`
--

LOCK TABLES `admin` WRITE;
/*!40000 ALTER TABLE `admin` DISABLE KEYS */;
INSERT INTO `admin` VALUES (1,0,0,0,'Super Admin','Super Admin',0,4,'admin','7c4a8d09ca3762af61e59520943dc26494f8941b','sakibulislam30@gmail.com','01789295203','0665465','','','','','','',0,0,'','','','islam','male','','','','Shere-e bangla Road','','','',1,'Permanent','[{\"degree\":\"tes\",\"institue\":\"afsd\",\"year\":\"sdf\",\"result\":\"\"}]','','',0,0,0,0,'2025-04-18 12:18:14',NULL,'2025-11-12 22:08:26','','view_dashboard,collection,payment,fund_balance,view_hr_management,view_staff_list,edit_staff_list,delete_staff_list,permission,view_staff_type,add_staff_type,edit_staff_type,view_product,view_product_list,add_product_list,edit_product_list,delete_product_list,view_category,add_category,edit_category,delete_category,view_sales,view_save_sales,view_invoice_list,edit_invoice_list,delete_invoice_list,view_lc,view_save_lc,view_lc_list,edit_lc_list,delete_lc_list,view_investor_list,add_investor_list,edit_investor_list,delete_investor_list,view_collection,add_collection,edit_collection,delete_collection,view_collection,delete_collection,view_payment,delete_payment,view_journal,add_journal,edit_journal,delete_journal,view_chart_accounts,view_ledger_name,add_ledger_name,edit_ledger_name,view_group,add_group,edit_group,view_stock_adjustment,add_stock_adjustment,edit_stock_adjustment,view_report,view_available_fund,view_receipt_payment,view_stock_report,view_profit_loss,view_academic,view_message,view_settings,view_method,add_method,edit_method,delete_method',0,'all','dfg dfgd','2025-07-30 19:51:24',1,'dwszqlKlRnql_sgYZuclFN:APA91bFQcnZJGWpee479B6dVXxiDOoRUGoHG5htqOqheZTRMJktkE-7Lo9wfW7vZVt7pJIg01Ml6EOl2HqeG2-eduBeZGjo0HEviPXNU9qIt7pDJ0-hW0gg','2025-11-07 00:10:01','e3a499e9cc7b5827',1,5);
/*!40000 ALTER TABLE `admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0,
  `date` timestamp NOT NULL DEFAULT current_timestamp(),
  `icon` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES (1,'Honey','honey',0,'2026-06-19 15:53:29','🍯'),(2,'Dry Food','dry-food',0,'2026-06-19 15:53:43','🥜'),(3,'Mix food','mix-food',0,'2026-06-19 15:53:52','🥗'),(4,'Nuts & Seeds','nuts-seeds',0,'2026-06-19 15:54:01','🌰'),(5,'Pickle (আচার)','pickle',0,'2026-06-19 15:54:10','🥫'),(6,'Dates (খেজুর)','dates',0,'2026-06-19 15:54:20','🌴'),(7,'Masala (মসলা কম্বো)','masala',0,'2026-06-19 15:54:27','🌶️'),(8,'Tea','tea',0,'2026-06-19 15:54:35','🍵');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `designation`
--

DROP TABLE IF EXISTS `designation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `designation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `designation`
--

LOCK TABLES `designation` WRITE;
/*!40000 ALTER TABLE `designation` DISABLE KEYS */;
/*!40000 ALTER TABLE `designation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(2000) DEFAULT NULL,
  `details` varchar(2000) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `created_at` varchar(30) DEFAULT NULL,
  `updated_at` varchar(30) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `groups`
--

DROP TABLE IF EXISTS `groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parentid` int(11) DEFAULT NULL,
  `name` varchar(50) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `type` varchar(20) DEFAULT NULL,
  `creation` tinyint(4) NOT NULL DEFAULT 1,
  `other` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `groups`
--

LOCK TABLES `groups` WRITE;
/*!40000 ALTER TABLE `groups` DISABLE KEYS */;
INSERT INTO `groups` VALUES (1,0,'Current Assets',1,'assets',1,NULL),(2,0,'Non Current Assets',1,'assets',1,NULL),(3,0,'Equity',1,'liability',1,NULL),(4,0,'Operating Revenue',1,'income',1,NULL),(5,0,'Direct Expenses',1,'expense',1,NULL),(6,0,'Other Income',1,'income',1,NULL),(7,0,'Indirect Expenses',1,'expense',1,NULL),(8,0,'Current liabilities',1,'liability',1,NULL),(9,0,'Non Current Liabilities',1,'liability',1,NULL),(10,1,'Account Receivables',1,'assets',1,NULL),(11,1,'Cash and Bank Balances',1,'assets',0,'method'),(12,1,'Advance & Prepayment',1,'assets',1,NULL),(13,1,'Stock',1,'assets',0,'stock'),(14,1,'Other Receivables',1,'assets',1,NULL),(15,2,'Investment',1,'assets',1,NULL),(16,2,'Intangible Assets',1,'assets',1,NULL),(17,2,'Pre-Production Expenses',1,'assets',1,NULL),(18,2,'Property Plants and Equipments',1,'assets',1,NULL),(19,2,'Receivables Non Current',1,'assets',1,NULL),(20,2,'Fixtures and Fittings',1,'assets',1,NULL),(21,18,'Electric & Electronic',1,'assets',1,NULL),(22,2,'IT Equipments',1,'assets',1,NULL),(23,2,'Motor Vehicles',1,'assets',1,NULL),(24,18,'Land',1,'assets',1,NULL),(25,2,'Building',1,'assets',1,NULL),(26,2,'Office Equipment',1,'assets',1,NULL),(27,2,'Plant and Machinery',1,'assets',1,NULL),(28,18,'Property',1,'assets',1,NULL),(29,3,'Capital Account',1,'liability',1,NULL),(30,3,'Drawings',1,'liability',1,NULL),(31,3,'Profit & Loss Account',1,'liability',0,NULL),(32,3,'Retained Earnings',1,'liability',1,NULL),(33,4,'Fee/Sales Account',1,'income',1,'sales'),(34,33,'Sales Return',1,'income',1,NULL),(35,5,'Purchase Account',1,'expense',1,'purchase'),(36,35,'Purchase Return',1,'expense',1,NULL),(37,8,'Account Payables',1,'liability',1,NULL),(38,8,'Bank Loans',1,'liability',1,NULL),(39,8,'Current Tax Liabilities',1,'liability',1,NULL),(40,8,'Other Payables',1,'liability',1,NULL),(41,8,'Suspense Current',1,'liability',1,NULL),(42,8,'VAT Payable',1,'liability',1,'vat'),(43,8,'Short Term Investor',1,'liability',1,NULL),(44,9,'Long term liabilities',1,'liability',1,NULL),(45,9,'General reserve',1,'liability',1,NULL),(46,9,'Short term loan liabilities',1,'liability',1,NULL),(47,9,'Payables Non Current',1,'liability',1,NULL),(48,9,'Provisions',1,'liability',1,NULL),(49,9,'Long Tem Investor',1,'liability',1,NULL),(50,9,'General Suspense',1,'liability',1,NULL),(51,9,'Suspense Non Current',1,'liability',1,NULL),(52,10,'Paikari',1,'assets',1,NULL);
/*!40000 ALTER TABLE `groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice`
--

DROP TABLE IF EXISTS `invoice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `dates` varchar(50) DEFAULT NULL,
  `return_id` int(11) DEFAULT NULL,
  `cus_id` int(11) DEFAULT NULL,
  `voucher_num` varchar(30) DEFAULT NULL,
  `ledger_name_id` int(11) DEFAULT NULL,
  `number` varchar(50) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `delivery_address` varchar(500) DEFAULT NULL,
  `sub_total` float DEFAULT 0,
  `total_amount` float DEFAULT NULL,
  `cost_amount` float DEFAULT 0,
  `discount_per` float DEFAULT NULL,
  `discount_amount` float DEFAULT NULL,
  `charge` float DEFAULT NULL,
  `less_amount` float DEFAULT NULL,
  `type` enum('sales','purchase','sales-return','purchase-return','req') DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` varchar(30) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `approved_date` varchar(30) DEFAULT NULL,
  `delivery_status` varchar(50) DEFAULT 'not_sent',
  `status_updated_date` varchar(30) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `delivery_date` varchar(30) DEFAULT NULL,
  `courier` varchar(50) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `method_id` int(11) DEFAULT NULL,
  `products` varchar(5000) DEFAULT NULL,
  `paid` varchar(11) DEFAULT NULL,
  `consignment_id` varchar(30) DEFAULT NULL,
  `tracking_code` varchar(50) DEFAULT NULL,
  `sent_by` int(11) DEFAULT NULL,
  `sent_date` varchar(30) DEFAULT NULL,
  `print_status` tinyint(4) DEFAULT 0,
  `printed_by` int(11) DEFAULT NULL,
  `printed_date` varchar(30) DEFAULT NULL,
  `cancelled_by` int(11) DEFAULT NULL,
  `cancelled_date` varchar(30) DEFAULT NULL,
  `cancel_reason` varchar(255) DEFAULT NULL,
  `order_ref` varchar(10) DEFAULT 'user',
  `canceled` tinyint(4) DEFAULT 0,
  `sales_type` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ledger_name_id` (`ledger_name_id`,`number`),
  KEY `consignment_id` (`consignment_id`),
  KEY `cus_id` (`cus_id`,`status_updated_date`,`date`,`delivery_date`),
  KEY `total_amount` (`total_amount`,`cost_amount`,`type`,`status`,`delivery_status`,`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice`
--

LOCK TABLES `invoice` WRITE;
/*!40000 ALTER TABLE `invoice` DISABLE KEYS */;
INSERT INTO `invoice` VALUES (2,NULL,0,1,'SI-01',1,'01789295203',NULL,'Sakibul Islam','Shere-e bangla Road',0,460,360,0,0,60,0,'sales','','pending',NULL,NULL,'not_sent',NULL,'2026-07-01 21:00:05',NULL,1,NULL,'2026-07-17 20:59:57','',NULL,0,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'user',0,'Retail'),(5,NULL,0,2,'SI-02',3,'01789295203',NULL,'Sakibul Islam','Shere-e bangla Road',0,1410,1215,0,0,60,0,'sales',NULL,'confirmed',NULL,NULL,'not_sent',NULL,'2026-07-01 21:19:21',NULL,1,NULL,'2026-07-01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'user',0,'Retail'),(6,NULL,0,3,'SI-03',3,'01789295203',NULL,'Sakibul Islam','Shere-e bangla Road',0,1260,1080,0,0,60,0,'sales',NULL,'confirmed',NULL,NULL,'not_sent',NULL,'2026-07-01 21:20:45',NULL,1,NULL,'2026-07-01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'user',0,'Retail'),(7,NULL,0,4,'SI-04',3,'01789295203',NULL,'Sakibul Islam','Shere-e bangla Road',0,1260,1080,0,0,60,0,'sales',NULL,'confirmed',NULL,NULL,'not_sent',NULL,'2026-07-01 21:21:18',NULL,1,NULL,'2026-07-01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'user',0,'Retail'),(8,NULL,0,5,'SI-05',3,'01789295203',NULL,'Sakibul Islam','Shere-e bangla Road',0,1260,1080,0,0,60,0,'sales',NULL,'confirmed',NULL,NULL,'not_sent',NULL,'2026-07-01 21:21:26',NULL,1,NULL,'2026-07-01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'user',0,'Retail'),(9,NULL,0,6,'SI-06',3,'01789295203',NULL,'Sakibul Islam','Shere-e bangla Road',0,1260,1080,0,0,60,0,'sales',NULL,'confirmed',NULL,NULL,'not_sent',NULL,'2026-07-01 21:24:05',NULL,1,NULL,'2026-07-01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'user',0,'Retail'),(10,NULL,0,7,'SI-07',3,'01789295203',NULL,'Sakibul Islam','Shere-e bangla Road',0,7070,3375,0,0,120,0,'sales',NULL,'confirmed',NULL,NULL,'not_sent',NULL,'2026-07-01 21:25:53',NULL,1,NULL,'2026-07-01',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,NULL,'user',0,'Retail');
/*!40000 ALTER TABLE `invoice` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoice_details`
--

DROP TABLE IF EXISTS `invoice_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `invoice_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `return_id` int(11) DEFAULT 0,
  `invoice_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT 0,
  `des` varchar(500) DEFAULT NULL COMMENT 'its need when no product in product list but it can use other porpuse',
  `ledger_name_id` int(11) DEFAULT NULL,
  `pre_qty` float DEFAULT 0 COMMENT 'its only for when stock adjustment\r\n',
  `qty` float DEFAULT 0,
  `debit_qty` float DEFAULT 0,
  `credit_qty` float DEFAULT 0,
  `price` float DEFAULT 0,
  `cost_price` int(11) DEFAULT 0,
  `amount` float DEFAULT 0,
  `status` tinyint(4) DEFAULT 1,
  `remarks` text DEFAULT NULL,
  `type` enum('sales','purchase','sales-return','purchase-return','in','out','req') DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL,
  `updated_date` varchar(30) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `return_id` (`return_id`,`invoice_id`,`product_id`,`ledger_name_id`,`qty`,`price`,`cost_price`,`type`,`date`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoice_details`
--

LOCK TABLES `invoice_details` WRITE;
/*!40000 ALTER TABLE `invoice_details` DISABLE KEYS */;
INSERT INTO `invoice_details` VALUES (33,0,2,2,'',1,0,1,0,1,400,360,400,1,NULL,'sales','2026-07-01 21:00:05','2026-07-01 21:00:05',1),(39,0,1,1,'',3,0,1,0,1,950,855,950,1,NULL,'sales','2026-07-01 21:00:54','2026-07-01 21:00:54',1),(40,0,1,2,'',3,0,1,0,1,400,360,400,1,NULL,'sales','2026-07-01 21:00:54','2026-07-01 21:00:54',1),(41,0,1,3,'',3,0,3,0,3,1200,1080,3600,1,NULL,'sales','2026-07-01 21:00:54','2026-07-01 21:00:54',1),(42,0,1,5,'',3,0,6,0,6,1600,1440,9600,1,NULL,'sales','2026-07-01 21:00:54','2026-07-01 21:00:54',1),(48,0,5,1,'',3,0,1,0,1,950,855,950,1,NULL,'sales','2026-07-01 21:19:21','2026-07-01 21:19:21',1),(49,0,5,2,'',3,0,1,0,1,400,360,400,1,NULL,'sales','2026-07-01 21:19:21','2026-07-01 21:19:21',1),(50,0,6,4,'',3,0,1,0,1,1200,1080,1200,1,NULL,'sales','2026-07-01 21:20:45','2026-07-01 21:20:45',1),(51,0,7,4,'',3,0,1,0,1,1200,1080,1200,1,NULL,'sales','2026-07-01 21:21:18','2026-07-01 21:21:18',1),(52,0,8,4,'',3,0,1,0,1,1200,1080,1200,1,NULL,'sales','2026-07-01 21:21:26','2026-07-01 21:21:26',1),(53,0,9,4,'',3,0,1,0,1,1200,1080,1200,1,NULL,'sales','2026-07-01 21:24:05','2026-07-01 21:24:05',1),(54,0,10,1,'',3,0,1,0,1,950,855,950,1,NULL,'sales','2026-07-01 21:25:53','2026-07-01 21:25:53',1),(55,0,10,2,'',3,0,9,0,9,400,360,3600,1,NULL,'sales','2026-07-01 21:25:53','2026-07-01 21:25:53',1),(56,0,10,3,'',3,0,1,0,1,1200,1080,1200,1,NULL,'sales','2026-07-01 21:25:53','2026-07-01 21:25:53',1),(57,0,10,4,'',3,0,1,0,1,1200,1080,1200,1,NULL,'sales','2026-07-01 21:25:53','2026-07-01 21:25:53',1);
/*!40000 ALTER TABLE `invoice_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ledger_name`
--

DROP TABLE IF EXISTS `ledger_name`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ledger_name` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `number` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `groups_id` int(11) DEFAULT NULL,
  `type` enum('cus','sup','other','investor') DEFAULT NULL,
  `data_assign` enum('user','student','','') DEFAULT NULL COMMENT 'this is for finding teacher or students',
  `date` varchar(30) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ledger_name`
--

LOCK TABLES `ledger_name` WRITE;
/*!40000 ALTER TABLE `ledger_name` DISABLE KEYS */;
INSERT INTO `ledger_name` VALUES (1,'Sakibul Islam',NULL,'01789295203',NULL,NULL,'Shere-e bangla Road',10,'cus',NULL,'2026-07-01 18:42:21',1),(3,'Sakibul Islam','mras@proschach.de','01789295203','$2y$10$0Pkuti0jVhZUTKVp3KYE.OejGaagaP7iVUGaqHRnaWEGyEPuEYbiW',NULL,'Shere-e bangla Road',NULL,'cus',NULL,'2026-07-01 15:36:43',NULL),(7,'Sakibul Islam',NULL,'01789295203',NULL,NULL,'Shere-e bangla Road',8,'investor',NULL,'2026-07-12 23:38:58',1);
/*!40000 ALTER TABLE `ledger_name` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ledgers`
--

DROP TABLE IF EXISTS `ledgers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ledgers` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `ledger_name_id` int(11) DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `cus_id` int(11) DEFAULT 0,
  `bill_no` varchar(50) DEFAULT NULL,
  `voucher_num` varchar(20) DEFAULT NULL,
  `debit` decimal(15,2) DEFAULT 0.00,
  `credit` decimal(15,2) DEFAULT 0.00,
  `discount` decimal(15,2) DEFAULT 0.00,
  `method_id` int(11) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `type` varchar(20) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `user_id` int(11) DEFAULT 0 COMMENT 'this id basically created by but this id will be user wise cash',
  `created_by` int(11) DEFAULT NULL,
  `created_date` datetime NOT NULL DEFAULT current_timestamp(),
  `delivery_status` varchar(50) DEFAULT 'not_sent',
  `payment_info_id` int(11) DEFAULT 0,
  `invoice_id` int(11) DEFAULT 0,
  `created_time` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `ledger_name_id` (`ledger_name_id`,`cus_id`,`debit`,`credit`,`method_id`,`type`,`date`,`invoice_id`),
  KEY `bill_no` (`bill_no`),
  KEY `voucher_num` (`voucher_num`),
  KEY `payment_info_id` (`payment_info_id`),
  KEY `user_id` (`user_id`,`created_date`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ledgers`
--

LOCK TABLES `ledgers` WRITE;
/*!40000 ALTER TABLE `ledgers` DISABLE KEYS */;
INSERT INTO `ledgers` VALUES (8,1,NULL,0,NULL,'SI-01',460.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:00:05','not_sent',0,2,NULL),(10,3,NULL,0,NULL,'SI-02',14610.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:00:54','not_sent',0,1,NULL),(13,3,NULL,0,NULL,'SI-02',1410.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:19:21','not_sent',0,5,NULL),(14,3,NULL,0,NULL,'SI-03',1260.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:20:45','not_sent',0,6,NULL),(15,3,NULL,0,NULL,'SI-04',1260.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:21:18','not_sent',0,7,NULL),(16,3,NULL,0,NULL,'SI-05',1260.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:21:26','not_sent',0,8,NULL),(17,3,NULL,0,NULL,'SI-06',1260.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:24:05','not_sent',0,9,NULL),(18,3,NULL,0,NULL,'SI-07',7070.00,0.00,0.00,NULL,NULL,'sales','2026-07-01',0,1,'2026-07-01 21:25:53','not_sent',0,10,NULL);
/*!40000 ALTER TABLE `ledgers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `method`
--

DROP TABLE IF EXISTS `method`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `method` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `other` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `method`
--

LOCK TABLES `method` WRITE;
/*!40000 ALTER TABLE `method` DISABLE KEYS */;
INSERT INTO `method` VALUES (1,'Cash',0,NULL),(2,'Bkash',0,NULL),(3,'Bank',0,NULL),(4,'Nagad',0,NULL);
/*!40000 ALTER TABLE `method` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sl` int(11) DEFAULT NULL,
  `parent_id` int(11) DEFAULT 0,
  `name` varchar(100) DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `page_title` varchar(300) DEFAULT NULL,
  `icon` text DEFAULT NULL,
  `img` varchar(100) DEFAULT NULL,
  `option` varchar(100) DEFAULT NULL,
  `others_access` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,30,0,'Dashboard','dashboard','','fa fa-th-large','',NULL,'collection,payment,fund_balance'),(3,40,0,'HR Management','hr_management','Generate Payable','fa fa-user','',NULL,''),(4,210,0,'Accounts','collection','Collection','fa fa-money','','add,edit,delete',NULL),(8,900,0,'Setting','academic',NULL,'fa fa-cog',NULL,NULL,''),(15,0,3,'User List','staff_list',NULL,'',NULL,'edit,delete','permission'),(16,3,3,'User Type','staff_type',NULL,'',NULL,'add,edit',''),(34,210,0,'Reports','report',NULL,'fa fa-book',NULL,NULL,NULL),(38,120,34,'Receipt & Payment','receipt_payment',NULL,'',NULL,NULL,NULL),(39,60,34,'Available Fund','available_fund',NULL,'',NULL,NULL,NULL),(40,150,34,'Stock Report','stock_report',NULL,'',NULL,NULL,NULL),(41,210,34,'Income Statement','profit_loss',NULL,'',NULL,NULL,NULL),(65,1600,8,'Payment Method','method',NULL,'',NULL,'add,edit,delete',''),(67,20,8,'Institute Settings','settings',NULL,'',NULL,NULL,NULL),(68,30,4,'Receipt Voucher','collection',NULL,'fa fa-money',NULL,'delete',''),(69,35,4,'Payment Voucher','payment',NULL,'fa fa-money',NULL,'delete',''),(70,40,4,'Journal Voucher','journal',NULL,'fa fa-sliders',NULL,'add,edit,delete',''),(72,121,4,'Chart of Accounts','chart_accounts',NULL,'',NULL,NULL,NULL),(73,122,4,'Group Management','group',NULL,'',NULL,'add,edit',''),(75,121,4,'Ledger Management','ledger_name',NULL,'',NULL,'add,edit',''),(76,207,0,'Sales','sales',NULL,'fa fa-shopping-bag',NULL,NULL,''),(77,1,76,'Create Sales','save_sales',NULL,'',NULL,NULL,NULL),(78,2,76,'Sales List','invoice_list',NULL,'',NULL,'edit,delete',''),(80,207,0,'LC','lc',NULL,'fa fa-shopping-cart',NULL,NULL,''),(81,1,80,'Create LC','save_lc',NULL,'',NULL,NULL,''),(82,2,80,'LC List','lc_list',NULL,'',NULL,'edit,delete',''),(86,206,0,'Product','product',NULL,'fa fa-product-hunt',NULL,NULL,''),(87,1,86,'Category','category',NULL,'',NULL,'add,edit,delete',''),(88,0,86,'Product List','product_list',NULL,'',NULL,'add,edit,delete',''),(94,125,4,'Stock Adjustment','stock_adjustment',NULL,'fa fa-sliders',NULL,'add,edit',''),(105,10,8,'SMS & Notification','message',NULL,'',NULL,NULL,''),(111,20,106,'FAQ','faq',NULL,'',NULL,'add,edit,delete',''),(114,35,106,'Visitors','website_visitor',NULL,'',NULL,NULL,''),(120,25,80,'Investor List','investor_list',NULL,'',NULL,'add,edit,delete','');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payment_info`
--

DROP TABLE IF EXISTS `payment_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payment_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) DEFAULT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `tran_id` varchar(255) DEFAULT NULL,
  `bill_info` mediumtext DEFAULT NULL,
  `amount` float DEFAULT NULL,
  `others_info` mediumtext DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1 complete',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payment_info`
--

LOCK TABLES `payment_info` WRITE;
/*!40000 ALTER TABLE `payment_info` DISABLE KEYS */;
/*!40000 ALTER TABLE `payment_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT 0,
  `purchase_price` float DEFAULT 0,
  `price` decimal(10,2) DEFAULT 0.00,
  `unit` varchar(20) DEFAULT 'PCS',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 active, 0 inactive',
  `created_at` varchar(30) DEFAULT NULL,
  `updated_at` varchar(30) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
INSERT INTO `product` VALUES (1,'খেজুর বরফি – (Khejur Barfi)',6,0,950.00,'PCS',1,NULL,NULL,NULL),(2,'আম্বার খেজুর (Amber Dates) – 1KG',6,0,1600.00,'PCS',1,'2026-06-23 20:37:57','2026-06-23 20:37:57',0),(3,'কালমি সাফাওয়ি খেজুর (Kalmi Dates) – 1KG',6,0,1200.00,'PCS',1,NULL,NULL,NULL),(4,'সুক্কারি খেজুর (Sukkari Dates) – 1KG',6,0,1200.00,'PCS',1,NULL,NULL,NULL),(5,'মরিয়ম খেজুর (Maryam Dates) – 1KG',6,0,1600.00,'PCS',1,NULL,NULL,NULL);
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(500) DEFAULT NULL,
  `address` varchar(1000) DEFAULT NULL,
  `contact` varchar(500) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `fab` varchar(2555) DEFAULT NULL,
  `css` text DEFAULT NULL,
  `js` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'Euro Décor Group','Office: Flat No- C4, Plot No- 62/5/ E, Rupayun P& F Square, Uttar Kalshi, Mirpur, Dhaka-1216.','Phone: +01805023481  Email: eurodecorandsourcing@gmail.com','17838736101782731446_euro_dcor_group.png','1783873610ChatGPTImageJul12202610_25_03PM2.png','.admission_form_tab{\r\n  display:none\r\n}',NULL);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sms_his`
--

DROP TABLE IF EXISTS `sms_his`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sms_his` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) DEFAULT 0,
  `branch_id` int(11) DEFAULT 0,
  `class_id` int(11) DEFAULT 0,
  `section_id` int(11) DEFAULT 0,
  `teacher_id` int(11) DEFAULT 0,
  `number` varchar(20) DEFAULT NULL,
  `title` varchar(500) DEFAULT NULL,
  `message` varchar(2000) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL,
  `type` enum('sms','app','','') DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sms_his`
--

LOCK TABLES `sms_his` WRITE;
/*!40000 ALTER TABLE `sms_his` DISABLE KEYS */;
/*!40000 ALTER TABLE `sms_his` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff_type`
--

DROP TABLE IF EXISTS `staff_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `staff_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `access_permission` text DEFAULT NULL,
  `date` date DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff_type`
--

LOCK TABLES `staff_type` WRITE;
/*!40000 ALTER TABLE `staff_type` DISABLE KEYS */;
/*!40000 ALTER TABLE `staff_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `status_update_his`
--

DROP TABLE IF EXISTS `status_update_his`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `status_update_his` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `notification_type` varchar(255) DEFAULT NULL,
  `consignment_id` varchar(255) DEFAULT NULL,
  `tracking_id` varchar(255) NOT NULL,
  `tracking_message` varchar(500) DEFAULT NULL,
  `invoice` varchar(50) DEFAULT NULL,
  `updated_at` varchar(40) DEFAULT NULL,
  `date` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `consignment_id` (`consignment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `status_update_his`
--

LOCK TABLES `status_update_his` WRITE;
/*!40000 ALTER TABLE `status_update_his` DISABLE KEYS */;
/*!40000 ALTER TABLE `status_update_his` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_type`
--

DROP TABLE IF EXISTS `user_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp(),
  `page_permission` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_type`
--

LOCK TABLES `user_type` WRITE;
/*!40000 ALTER TABLE `user_type` DISABLE KEYS */;
INSERT INTO `user_type` VALUES (1,'Purchase & Sales','2025-02-18 20:09:51','view_product,view_product_list,add_product_list,edit_product_list,view_writer,add_writer,edit_writer,view_publisher,add_publisher,edit_publisher,view_subject,add_subject,edit_subject,view_sales,view_save_sales,view_invoice_list,edit_invoice_list,view_hold_order,view_customer_list,add_customer_list,edit_customer_list,view_purchase,view_save_purchase,view_purchase_list,edit_purchase_list,view_supplier_list,add_supplier_list,edit_supplier_list,view_collection,view_collection,view_payment,view_report,view_purchase_report'),(2,'Accountant','2025-02-18 20:10:11','view_dashboard,collection,payment,fund_balance,view_hr_management,view_staff_list,view_product,view_product_list,add_product_list,edit_product_list,view_sales,view_save_sales,view_invoice_list,edit_invoice_list,view_hold_order,edit_hold_order,delete_hold_order,view_customer_list,add_customer_list,edit_customer_list,view_purchase,view_save_purchase,view_purchase_list,edit_purchase_list,view_supplier_list,add_supplier_list,edit_supplier_list,view_collection,add_collection,edit_collection,view_collection,view_payment,delete_payment,view_journal,add_journal,edit_journal,view_contra,add_contra,edit_contra,view_chart_accounts,view_ledger_name,add_ledger_name,edit_ledger_name,view_group,add_group,edit_group,view_stock_adjustment,add_stock_adjustment,edit_stock_adjustment,view_report,view_sales_report,view_purchase_report,view_available_fund,view_receipt_payment,view_stock_report,view_trial_balance,view_profit_loss,view_balance_sheet,view_academic,view_message'),(3,'Sales','2025-02-18 20:10:31','view_product,view_product_list,add_product_list,edit_product_list,view_writer,add_writer,edit_writer,view_publisher,add_publisher,edit_publisher,view_subject,add_subject,edit_subject,view_sales,view_save_sales,view_invoice_list,edit_invoice_list,view_hold_order,view_customer_list,add_customer_list,edit_customer_list,view_save_purchase'),(4,'Super Admin','2025-02-18 20:10:38','view_dashboard,collection,payment,fund_balance,view_hr_management,view_staff_list,edit_staff_list,delete_staff_list,permission,view_staff_type,add_staff_type,edit_staff_type,view_product,view_product_list,add_product_list,edit_product_list,delete_product_list,view_category,add_category,edit_category,delete_category,view_sales,view_save_sales,view_invoice_list,edit_invoice_list,delete_invoice_list,view_lc,view_save_lc,view_lc_list,edit_lc_list,delete_lc_list,view_collection,add_collection,edit_collection,delete_collection,view_collection,delete_collection,view_payment,delete_payment,view_journal,add_journal,edit_journal,delete_journal,view_chart_accounts,view_ledger_name,add_ledger_name,edit_ledger_name,view_group,add_group,edit_group,view_stock_adjustment,add_stock_adjustment,edit_stock_adjustment,view_report,view_available_fund,view_receipt_payment,view_stock_report,view_profit_loss,view_academic,view_message,view_settings,view_method,add_method,edit_method,delete_method'),(18,'HR & Accounts & Administrative','2026-04-21 19:14:29','view_dashboard,collection,payment,fund_balance,view_hr_management,view_staff_list,edit_staff_list,delete_staff_list,permission,view_staff_type,add_staff_type,edit_staff_type,view_product,view_product_list,add_product_list,edit_product_list,delete_product_list,view_writer,add_writer,edit_writer,delete_writer,view_publisher,add_publisher,edit_publisher,delete_publisher,view_subject,add_subject,edit_subject,delete_subject,view_sales,view_save_sales,view_invoice_list,edit_invoice_list,delete_invoice_list,view_hold_order,view_sales_return,edit_sales_return,delete_sales_return,view_customer_list,add_customer_list,edit_customer_list,delete_customer_list,view_purchase,view_save_purchase,view_purchase_list,edit_purchase_list,delete_purchase_list,view_supplier_list,add_supplier_list,edit_supplier_list,view_collection,add_collection,edit_collection,delete_collection,view_collection,delete_collection,view_payment,delete_payment,view_journal,add_journal,edit_journal,delete_journal,view_contra,add_contra,edit_contra,delete_contra,view_chart_accounts,view_ledger_name,add_ledger_name,edit_ledger_name,view_group,add_group,edit_group,view_stock_adjustment,add_stock_adjustment,edit_stock_adjustment,view_report,view_sales_report,view_purchase_report,view_available_fund,view_receipt_payment,view_stock_report,view_trial_balance,view_profit_loss,view_balance_sheet,view_academic,view_message,view_settings,view_method,add_method,edit_method,delete_method');
/*!40000 ALTER TABLE `user_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `visitor`
--

DROP TABLE IF EXISTS `visitor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `visitor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `admin_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `ip` varchar(255) DEFAULT NULL,
  `page` varchar(50) DEFAULT NULL,
  `url` varchar(500) DEFAULT NULL,
  `date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=472 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `visitor`
--

LOCK TABLES `visitor` WRITE;
/*!40000 ALTER TABLE `visitor` DISABLE KEYS */;
INSERT INTO `visitor` VALUES (1,1,NULL,'::1','dashboard','dashboard','2026-06-23 20:24:49'),(2,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:24:50'),(3,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:24:50'),(4,1,NULL,'::1','product_list','product_list','2026-06-23 20:24:57'),(5,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:24:58'),(6,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:24:58'),(7,1,NULL,'::1','product_list','product_list','2026-06-23 20:27:21'),(8,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:27:22'),(9,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:27:22'),(10,1,NULL,'::1','product_list','product_list','2026-06-23 20:32:03'),(11,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:32:03'),(12,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:32:03'),(13,1,NULL,'::1','product_list','product_list','2026-06-23 20:38:00'),(14,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:38:01'),(15,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:38:01'),(16,1,NULL,'::1','product_list','product_list','2026-06-23 20:38:57'),(17,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:38:58'),(18,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:38:58'),(19,1,NULL,'::1','product_list','product_list','2026-06-23 20:39:06'),(20,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:39:06'),(21,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:39:07'),(22,1,NULL,'::1','product_list','product_list','2026-06-23 20:39:49'),(23,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:39:50'),(24,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:39:50'),(25,1,NULL,'::1','product_list','product_list','2026-06-23 20:39:57'),(26,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:39:58'),(27,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:39:58'),(28,1,NULL,'::1','product_list','product_list','2026-06-23 20:42:57'),(29,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:42:58'),(30,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:42:58'),(31,1,NULL,'::1','product_list','product_list','2026-06-23 20:45:09'),(32,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:45:10'),(33,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:45:10'),(34,1,NULL,'::1','product_list','product_list','2026-06-23 20:52:30'),(35,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:52:31'),(36,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:52:31'),(37,1,NULL,'::1','product_list','product_list','2026-06-23 20:52:52'),(38,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:52:53'),(39,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:52:53'),(40,1,NULL,'::1','product_list','product_list','2026-06-23 20:57:23'),(41,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:57:23'),(42,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:57:23'),(43,1,NULL,'::1','product_list','product_list','2026-06-23 20:58:44'),(44,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:58:45'),(45,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 20:58:45'),(46,1,NULL,'::1','product_list','product_list','2026-06-23 21:01:07'),(47,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 21:01:08'),(48,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 21:01:08'),(49,1,NULL,'::1','product_list','product_list','2026-06-23 21:01:22'),(50,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 21:01:22'),(51,1,NULL,'::1','image','image/logo/favicon.png','2026-06-23 21:01:22'),(52,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:06'),(53,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:07'),(54,1,NULL,'::1','ledger_name','ledger_name','2026-07-01 18:42:11'),(55,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:12'),(56,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:12'),(57,1,NULL,'::1','customer_list','customer_list','2026-07-01 18:42:14'),(58,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:15'),(59,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:15'),(60,1,NULL,'::1','customer_list','customer_list','2026-07-01 18:42:23'),(61,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:24'),(62,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 18:42:24'),(63,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:53:14'),(64,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:53:14'),(65,1,NULL,'::1','save_sales','save_sales','2026-07-01 20:53:15'),(66,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:53:16'),(67,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:53:16'),(68,1,NULL,'::1','save_sales','save_sales','2026-07-01 20:59:50'),(69,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:59:51'),(70,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:59:51'),(71,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 20:59:52'),(72,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:59:53'),(73,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:59:53'),(74,1,NULL,'::1','save_sales','save_sales','2026-07-01 20:59:54'),(75,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:59:55'),(76,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 20:59:55'),(77,1,NULL,'::1','save_sales','save_sales','2026-07-01 21:00:05'),(78,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:00:06'),(79,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:00:06'),(80,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:00:10'),(81,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:00:10'),(82,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:00:11'),(83,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:01:07'),(84,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:01:08'),(85,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:01:08'),(86,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:25:19'),(87,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:25:20'),(88,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:25:20'),(89,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:25:58'),(90,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:26:01'),(91,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:26:01'),(92,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:29:21'),(93,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:29:23'),(94,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:29:23'),(95,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:29:24'),(96,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:29:25'),(97,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:29:25'),(98,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:31:58'),(99,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:31:59'),(100,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:31:59'),(101,1,NULL,'::1','js','js/popper.min.js.map','2026-07-01 21:32:28'),(102,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-01 21:32:28'),(103,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-01 21:32:28'),(104,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-01 21:32:28'),(105,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:34:23'),(106,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-01 21:34:23'),(107,1,NULL,'::1','js','js/popper.min.js.map','2026-07-01 21:34:23'),(108,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-01 21:34:23'),(109,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-01 21:34:23'),(110,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:34:25'),(111,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:34:25'),(112,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:36:27'),(113,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-01 21:36:27'),(114,1,NULL,'::1','js','js/popper.min.js.map','2026-07-01 21:36:27'),(115,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-01 21:36:27'),(116,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-01 21:36:27'),(117,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:36:28'),(118,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:36:29'),(119,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:36:29'),(120,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-01 21:36:29'),(121,1,NULL,'::1','js','js/popper.min.js.map','2026-07-01 21:36:30'),(122,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-01 21:36:30'),(123,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-01 21:36:30'),(124,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:36:31'),(125,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:36:31'),(126,1,NULL,'::1','invoice_list','invoice_list','2026-07-01 21:36:58'),(127,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-01 21:36:58'),(128,1,NULL,'::1','js','js/popper.min.js.map','2026-07-01 21:36:58'),(129,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-01 21:36:58'),(130,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-01 21:36:58'),(131,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:36:59'),(132,1,NULL,'::1','image','image/logo/favicon.png','2026-07-01 21:36:59'),(133,76,NULL,'::1','js','js/popper.min.js.map','2026-07-12 22:15:00'),(134,76,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 22:15:00'),(135,76,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 22:15:00'),(136,76,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 22:15:00'),(137,76,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 22:15:12'),(138,76,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 22:15:13'),(139,76,NULL,'::1','js','js/popper.min.js.map','2026-07-12 22:15:13'),(140,76,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 22:15:13'),(141,76,NULL,'::1','dashboard','dashboard','2026-07-12 22:15:30'),(142,76,NULL,'::1','login','login','2026-07-12 22:15:35'),(143,1,NULL,'::1','login','login','2026-07-12 22:17:54'),(144,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:17:55'),(145,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:17:55'),(146,1,NULL,'::1','login','login','2026-07-12 22:18:08'),(147,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:09'),(148,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:09'),(149,1,NULL,'::1','login','login','2026-07-12 22:18:35'),(150,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:36'),(151,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:36'),(152,1,NULL,'::1','dashboard','dashboard','2026-07-12 22:18:40'),(153,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:42'),(154,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:42'),(155,1,NULL,'::1','staff_list','staff_list','2026-07-12 22:18:51'),(156,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:51'),(157,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:18:51'),(158,1,NULL,'::1','logout','logout','2026-07-12 22:19:23'),(159,1,NULL,'::1','dashboard','dashboard','2026-07-12 22:22:19'),(160,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 22:22:20'),(161,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 22:22:20'),(162,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 22:22:20'),(163,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 22:22:20'),(164,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:22:21'),(165,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:22:21'),(166,1,NULL,'::1','settings','settings','2026-07-12 22:22:25'),(167,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:22:26'),(168,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:22:26'),(169,1,NULL,'::1','settings','settings','2026-07-12 22:24:25'),(170,1,NULL,'::1','settings','settings','2026-07-12 22:24:25'),(171,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:24:26'),(172,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:24:26'),(173,1,NULL,'::1','settings','settings','2026-07-12 22:26:30'),(174,1,NULL,'::1','settings','settings','2026-07-12 22:26:30'),(175,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:31'),(176,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:31'),(177,1,NULL,'::1','settings','settings','2026-07-12 22:26:34'),(178,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:34'),(179,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:35'),(180,1,NULL,'::1','settings','settings','2026-07-12 22:26:50'),(181,1,NULL,'::1','settings','settings','2026-07-12 22:26:50'),(182,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:51'),(183,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:51'),(184,1,NULL,'::1','settings','settings','2026-07-12 22:26:53'),(185,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:53'),(186,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:26:53'),(187,1,NULL,'::1','product_list','product_list','2026-07-12 22:27:12'),(188,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:27:13'),(189,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:27:13'),(190,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 22:27:38'),(191,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 22:27:38'),(192,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 22:27:38'),(193,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 22:27:38'),(194,1,NULL,'::1','product_list','product_list','2026-07-12 22:30:02'),(195,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:30:03'),(196,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:30:03'),(197,1,NULL,'::1','product_list','product_list','2026-07-12 22:31:08'),(198,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:31:09'),(199,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:31:09'),(200,1,NULL,'::1','product_list','product_list','2026-07-12 22:31:36'),(201,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:31:37'),(202,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:31:37'),(203,1,NULL,'::1','product_list','product_list','2026-07-12 22:32:29'),(204,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:32:30'),(205,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:32:30'),(206,1,NULL,'::1','product_list','product_list','2026-07-12 22:33:25'),(207,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:33:26'),(208,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:33:26'),(209,1,NULL,'::1','category','category','2026-07-12 22:33:47'),(210,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:33:48'),(211,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:33:48'),(212,1,NULL,'::1','product_list','product_list','2026-07-12 22:34:04'),(213,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:04'),(214,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:04'),(215,1,NULL,'::1','staff_list','staff_list','2026-07-12 22:34:05'),(216,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:06'),(217,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:06'),(218,1,NULL,'::1','product_list','product_list','2026-07-12 22:34:08'),(219,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:09'),(220,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:09'),(221,1,NULL,'::1','save_sales','save_sales','2026-07-12 22:34:10'),(222,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:11'),(223,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:11'),(224,1,NULL,'::1','save_sales','save_sales','2026-07-12 22:34:30'),(225,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:30'),(226,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:31'),(227,1,NULL,'::1','customer_list','customer_list','2026-07-12 22:34:37'),(228,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:37'),(229,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:38'),(230,1,NULL,'::1','invoice_list','invoice_list','2026-07-12 22:34:40'),(231,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:41'),(232,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:41'),(233,1,NULL,'::1','save_sales','save_sales','2026-07-12 22:34:43'),(234,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:44'),(235,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:34:44'),(236,1,NULL,'::1','product_list','product_list','2026-07-12 22:56:37'),(237,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:56:39'),(238,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:56:39'),(239,1,NULL,'::1','save_purchase','save_purchase','2026-07-12 22:58:58'),(240,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:58:59'),(241,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:59:00'),(242,1,NULL,'::1','pages','pages','2026-07-12 22:59:38'),(243,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:59:39'),(244,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:59:39'),(245,1,NULL,'::1','pages','pages','2026-07-12 22:59:45'),(246,1,NULL,'::1','pages','pages','2026-07-12 22:59:45'),(247,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:59:46'),(248,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:59:46'),(249,1,NULL,'::1','pages','pages','2026-07-12 22:59:53'),(250,1,NULL,'::1','pages','pages','2026-07-12 22:59:53'),(251,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:59:54'),(252,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 22:59:54'),(253,1,NULL,'::1','pages','pages','2026-07-12 23:00:11'),(254,1,NULL,'::1','pages','pages','2026-07-12 23:00:11'),(255,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:11'),(256,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:11'),(257,1,NULL,'::1','pages','pages','2026-07-12 23:00:21'),(258,1,NULL,'::1','pages','pages','2026-07-12 23:00:21'),(259,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:22'),(260,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:22'),(261,1,NULL,'::1','pages','pages&del_id=83','2026-07-12 23:00:30'),(262,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:00:30'),(263,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:31'),(264,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:31'),(265,1,NULL,'::1','pages','pages','2026-07-12 23:00:32'),(266,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:33'),(267,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:33'),(268,1,NULL,'::1','pages','pages&del_id=117','2026-07-12 23:00:37'),(269,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:00:37'),(270,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:38'),(271,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:38'),(272,1,NULL,'::1','pages','pages','2026-07-12 23:00:39'),(273,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:40'),(274,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:40'),(275,1,NULL,'::1','pages','pages&del_id=118','2026-07-12 23:00:43'),(276,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:00:43'),(277,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:44'),(278,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:44'),(279,1,NULL,'::1','pages','pages','2026-07-12 23:00:44'),(280,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:45'),(281,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:00:45'),(282,1,NULL,'::1','pages','pages&del_id=79','2026-07-12 23:01:54'),(283,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:01:54'),(284,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:01:55'),(285,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:01:55'),(286,1,NULL,'::1','pages','pages','2026-07-12 23:01:56'),(287,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:01:57'),(288,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:01:57'),(289,1,NULL,'::1','pages','pages&del_id=71','2026-07-12 23:02:04'),(290,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:02:04'),(291,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:05'),(292,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:05'),(293,1,NULL,'::1','pages','pages','2026-07-12 23:02:06'),(294,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:07'),(295,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:07'),(296,1,NULL,'::1','pages','pages&del_id=84','2026-07-12 23:02:11'),(297,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:02:11'),(298,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:11'),(299,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:12'),(300,1,NULL,'::1','pages','pages','2026-07-12 23:02:12'),(301,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:13'),(302,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:02:13'),(303,1,NULL,'::1','pages','pages&del_id=37','2026-07-12 23:12:22'),(304,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:12:22'),(305,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:23'),(306,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:23'),(307,1,NULL,'::1','mng_pages','mng_pages','2026-07-12 23:12:43'),(308,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:44'),(309,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:44'),(310,1,NULL,'::1','pages','pages','2026-07-12 23:12:45'),(311,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:46'),(312,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:46'),(313,1,NULL,'::1','pages','pages&del_id=119','2026-07-12 23:12:53'),(314,1,NULL,'::1','pages','pages','2026-07-12 23:12:53'),(315,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:54'),(316,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:54'),(317,1,NULL,'::1','pages','pages&del_id=35','2026-07-12 23:12:57'),(318,1,NULL,'::1','pages','pages','2026-07-12 23:12:57'),(319,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:58'),(320,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:12:58'),(321,1,NULL,'::1','pages','pages&del_id=36','2026-07-12 23:13:00'),(322,1,NULL,'::1','pages','pages','2026-07-12 23:13:00'),(323,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:13:01'),(324,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:13:01'),(325,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:14:54'),(326,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:14:55'),(327,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:14:55'),(328,1,NULL,'::1','add_staff','add_staff','2026-07-12 23:14:55'),(329,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:14:56'),(330,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:14:56'),(331,1,NULL,'::1','add_staff','add_staff','2026-07-12 23:16:28'),(332,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:29'),(333,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:29'),(334,1,NULL,'::1','staff_type','staff_type','2026-07-12 23:16:31'),(335,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:32'),(336,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:32'),(337,1,NULL,'::1','staff_type','staff_type','2026-07-12 23:16:37'),(338,1,NULL,'::1','staff_type','staff_type','2026-07-12 23:16:37'),(339,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:38'),(340,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:38'),(341,1,NULL,'::1','pages','pages','2026-07-12 23:16:44'),(342,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:45'),(343,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:45'),(344,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:16:56'),(345,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:58'),(346,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:16:58'),(347,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:17:02'),(348,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:17:02'),(349,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:17:03'),(350,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:17:03'),(351,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:17:10'),(352,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:17:11'),(353,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:17:11'),(354,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:19:26'),(355,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:19:27'),(356,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:19:27'),(357,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:20:02'),(358,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:20:03'),(359,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:20:03'),(360,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:20:10'),(361,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:20:11'),(362,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:20:11'),(363,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:20:54'),(364,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:20:55'),(365,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:20:55'),(366,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:21:17'),(367,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:21:18'),(368,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:21:18'),(369,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:21:50'),(370,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:21:51'),(371,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:21:51'),(372,1,NULL,'::1','product_list','product_list','2026-07-12 23:22:38'),(373,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:22:39'),(374,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:22:39'),(375,1,NULL,'::1','save_sales','save_sales','2026-07-12 23:24:15'),(376,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:24:16'),(377,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:24:16'),(378,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:24:17'),(379,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:24:18'),(380,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:24:18'),(381,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:24:29'),(382,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:24:29'),(383,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:24:29'),(384,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:24:29'),(385,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:29:11'),(386,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:29:11'),(387,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:29:11'),(388,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:29:11'),(389,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:29:12'),(390,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:29:12'),(391,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:29:13'),(392,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:29:17'),(393,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:29:17'),(394,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:29:17'),(395,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:29:17'),(396,1,NULL,'::1','ledger_name','ledger_name','2026-07-12 23:30:48'),(397,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:30:49'),(398,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:30:49'),(399,1,NULL,'::1','ledger_name','ledger_name','2026-07-12 23:32:25'),(400,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:32:26'),(401,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:32:26'),(402,1,NULL,'::1','pages','pages','2026-07-12 23:33:14'),(403,1,NULL,'::1','pages','pages','2026-07-12 23:33:14'),(404,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:15'),(405,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:15'),(406,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:33:19'),(407,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:20'),(408,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:20'),(409,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:33:24'),(410,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:33:24'),(411,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:25'),(412,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:25'),(413,1,NULL,'::1','staff_list','staff_list','2026-07-12 23:33:32'),(414,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:33'),(415,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:33'),(416,1,NULL,'::1','pages','pages','2026-07-12 23:33:34'),(417,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:35'),(418,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:35'),(419,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:33:36'),(420,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:37'),(421,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:33:37'),(422,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:34:03'),(423,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:34:04'),(424,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:34:04'),(425,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:36:52'),(426,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:36:52'),(427,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:36:52'),(428,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:36:52'),(429,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:38:28'),(430,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:38:29'),(431,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:38:29'),(432,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:39:00'),(433,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:39:01'),(434,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:39:01'),(435,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:39:44'),(436,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:39:46'),(437,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:39:46'),(438,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:39:50'),(439,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:39:50'),(440,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:39:50'),(441,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:39:50'),(442,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:39:50'),(443,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:39:50'),(444,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:39:50'),(445,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:39:51'),(446,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:39:51'),(447,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:39:53'),(448,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:39:53'),(449,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:43:30'),(450,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:43:31'),(451,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:43:31'),(452,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:43:31'),(453,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:43:31'),(454,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:43:33'),(455,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:43:33'),(456,1,NULL,'::1','investor_list','investor_list','2026-07-12 23:45:12'),(457,1,NULL,'::1','css','css/bootstrap.min.css.map','2026-07-12 23:45:13'),(458,1,NULL,'::1','js','js/bootstrap.min.js.map','2026-07-12 23:45:13'),(459,1,NULL,'::1','js','js/popper.min.js.map','2026-07-12 23:45:13'),(460,1,NULL,'::1','js','js/pdfmake.min.js.map','2026-07-12 23:45:13'),(461,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:14'),(462,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:14'),(463,1,NULL,'::1','lc_list','lc_list','2026-07-12 23:45:45'),(464,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:47'),(465,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:47'),(466,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:45:47'),(467,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:48'),(468,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:48'),(469,1,NULL,'::1','save_lc','save_lc','2026-07-12 23:45:48'),(470,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:49'),(471,1,NULL,'::1','image','image/logo/favicon.png','2026-07-12 23:45:49');
/*!40000 ALTER TABLE `visitor` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-12 23:51:16
