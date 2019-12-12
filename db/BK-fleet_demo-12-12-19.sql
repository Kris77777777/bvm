# ************************************************************
# Sequel Pro SQL dump
# Version 4541
#
# http://www.sequelpro.com/
# https://github.com/sequelpro/sequelpro
#
# Host: 159.65.3.153 (MySQL 5.7.28-0ubuntu0.16.04.2)
# Database: fleet_demo
# Generation Time: 2019-12-12 07:41:55 +0000
# ************************************************************


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


# Dump of table addresses
# ------------------------------------------------------------

DROP TABLE IF EXISTS `addresses`;

CREATE TABLE `addresses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `address` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table api_settings
# ------------------------------------------------------------

DROP TABLE IF EXISTS `api_settings`;

CREATE TABLE `api_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `key_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `key_value` text COLLATE utf8_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `api_settings` WRITE;
/*!40000 ALTER TABLE `api_settings` DISABLE KEYS */;

INSERT INTO `api_settings` (`id`, `key_name`, `key_value`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'api','1','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL),
	(2,'anyone_register','0','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL),
	(3,'region_availability','region one, region two, region three','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL),
	(4,'driver_review','1','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL),
	(5,'booking','3','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL),
	(6,'cancel','2','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL),
	(7,'max_trip','1','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL),
	(8,'api_key','','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(9,'db_url','','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(10,'db_secret','','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(11,'server_key','','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(12,'google_api','1','2019-08-17 15:42:20','2019-08-18 03:59:28',NULL);

/*!40000 ALTER TABLE `api_settings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table booking_income
# ------------------------------------------------------------

DROP TABLE IF EXISTS `booking_income`;

CREATE TABLE `booking_income` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) DEFAULT NULL,
  `income_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `booking_income` WRITE;
/*!40000 ALTER TABLE `booking_income` DISABLE KEYS */;

INSERT INTO `booking_income` (`id`, `booking_id`, `income_id`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,1,3,'2019-08-17 15:42:20','2019-08-17 15:42:20',NULL);

/*!40000 ALTER TABLE `booking_income` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table bookings
# ------------------------------------------------------------

DROP TABLE IF EXISTS `bookings`;

CREATE TABLE `bookings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `pickup` timestamp NULL DEFAULT NULL,
  `dropoff` timestamp NULL DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `pickup_addr` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `dest_addr` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `travellers` int(11) NOT NULL DEFAULT '1',
  `status` int(11) NOT NULL DEFAULT '0',
  `payment` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;

INSERT INTO `bookings` (`id`, `customer_id`, `user_id`, `vehicle_id`, `driver_id`, `pickup`, `dropoff`, `duration`, `pickup_addr`, `dest_addr`, `note`, `travellers`, `status`, `payment`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,5,1,1,7,'2019-07-22 22:31:40','2019-07-23 08:39:04',2880,'91158 Luigi Cliffs\n							Lake Darby, MA 39627-1727','91158 Luigi Cliffs\n							Lake Darby, MA 39627-1727','sample note',2,1,1,'2019-08-17 15:42:19','2019-12-02 08:44:24',NULL),
	(2,5,1,1,6,'2019-07-17 16:30:10','2019-07-18 00:43:07',2880,'91158 Luigi Cliffs\n							Lake Darby, MA 39627-1727','91158 Luigi Cliffs\n							Lake Darby, MA 39627-1727','sample note',2,0,0,'2019-08-17 15:42:19','2019-08-17 15:42:19',NULL);

/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table bookings_meta
# ------------------------------------------------------------

DROP TABLE IF EXISTS `bookings_meta`;

CREATE TABLE `bookings_meta` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` int(10) unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'null',
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `value` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `bookings_meta_booking_id_index` (`booking_id`),
  KEY `bookings_meta_key_index` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `bookings_meta` WRITE;
/*!40000 ALTER TABLE `bookings_meta` DISABLE KEYS */;

INSERT INTO `bookings_meta` (`id`, `booking_id`, `type`, `key`, `value`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,1,'integer','customerid','4',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(2,1,'integer','vehicleid','1',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(3,1,'integer','day','1',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(4,1,'integer','mileage','10',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(5,1,'integer','waiting_time','0',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(6,1,'string','date','2019-08-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(7,1,'integer','total','500',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20');

/*!40000 ALTER TABLE `bookings_meta` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table driver_logs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `driver_logs`;

CREATE TABLE `driver_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) NOT NULL,
  `driver_id` int(11) NOT NULL,
  `date` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `driver_logs` WRITE;
/*!40000 ALTER TABLE `driver_logs` DISABLE KEYS */;

INSERT INTO `driver_logs` (`id`, `vehicle_id`, `driver_id`, `date`, `created_at`, `updated_at`)
VALUES
	(1,1,6,'2019-08-17 15:42:20','2019-08-17 15:42:20','2019-08-17 15:42:20');

/*!40000 ALTER TABLE `driver_logs` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table driver_vehicle
# ------------------------------------------------------------

DROP TABLE IF EXISTS `driver_vehicle`;

CREATE TABLE `driver_vehicle` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) DEFAULT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `driver_vehicle` WRITE;
/*!40000 ALTER TABLE `driver_vehicle` DISABLE KEYS */;

INSERT INTO `driver_vehicle` (`id`, `vehicle_id`, `driver_id`, `created_at`, `updated_at`)
VALUES
	(1,1,6,'2019-08-17 15:42:20','2019-08-17 15:42:20');

/*!40000 ALTER TABLE `driver_vehicle` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table email_content
# ------------------------------------------------------------

DROP TABLE IF EXISTS `email_content`;

CREATE TABLE `email_content` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `value` text COLLATE utf8_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `email_content` WRITE;
/*!40000 ALTER TABLE `email_content` DISABLE KEYS */;

INSERT INTO `email_content` (`id`, `key`, `value`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'insurance','vehicle insurance email content','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(2,'vehicle_licence','vehicle licence email content','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(3,'driving_licence','driving licence email content','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(4,'registration','vehicle registration email content','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(5,'service_reminder','service reminder email content','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(6,'users','a:3:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";}','2019-08-17 15:42:20','2019-09-02 04:35:18',NULL),
	(7,'options','a:5:{i:0;s:1:\"1\";i:1;s:1:\"2\";i:2;s:1:\"3\";i:3;s:1:\"4\";i:4;s:1:\"5\";}','2019-08-17 15:42:20','2019-09-02 04:35:18',NULL),
	(8,'email','1','2019-08-17 15:42:20','2019-08-18 03:56:47',NULL);

/*!40000 ALTER TABLE `email_content` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table expense
# ------------------------------------------------------------

DROP TABLE IF EXISTS `expense`;

CREATE TABLE `expense` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) DEFAULT NULL,
  `exp_id` int(11) DEFAULT NULL,
  `type` varchar(10) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'e',
  `amount` double(10,2) NOT NULL DEFAULT '0.00',
  `user_id` int(11) DEFAULT NULL,
  `expense_type` int(11) DEFAULT NULL,
  `comment` text COLLATE utf8_unicode_ci,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `expense` WRITE;
/*!40000 ALTER TABLE `expense` DISABLE KEYS */;

INSERT INTO `expense` (`id`, `vehicle_id`, `exp_id`, `type`, `amount`, `user_id`, `expense_type`, `comment`, `date`, `created_at`, `updated_at`, `deleted_at`, `vendor_id`)
VALUES
	(1,1,NULL,'e',2041.00,2,1,'Sample Comment','2019-08-16','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,NULL),
	(2,2,NULL,'e',1267.00,3,4,'Sample Comment','2019-08-12','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,NULL),
	(3,1,1,'e',500.00,2,8,'Sample Comment','2019-08-15','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,NULL),
	(4,1,2,'e',500.00,2,8,'Sample Comment','2019-08-27','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,NULL);

/*!40000 ALTER TABLE `expense` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table expense_cat
# ------------------------------------------------------------

DROP TABLE IF EXISTS `expense_cat`;

CREATE TABLE `expense_cat` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `expense_cat` WRITE;
/*!40000 ALTER TABLE `expense_cat` DISABLE KEYS */;

INSERT INTO `expense_cat` (`id`, `name`, `user_id`, `type`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'Insurance',1,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(2,'Patente',1,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(3,'Mechanics',1,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(4,'Car wash',1,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(5,'Vignette',1,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(6,'Maintenance',14,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(7,'Parking',14,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(8,'Fuel',15,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(9,'Car Services',1,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL);

/*!40000 ALTER TABLE `expense_cat` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table fare_settings
# ------------------------------------------------------------

DROP TABLE IF EXISTS `fare_settings`;

CREATE TABLE `fare_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `key_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `key_value` text COLLATE utf8_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `fare_settings` WRITE;
/*!40000 ALTER TABLE `fare_settings` DISABLE KEYS */;

INSERT INTO `fare_settings` (`id`, `key_name`, `key_value`, `created_at`, `updated_at`, `deleted_at`, `type_id`)
VALUES
	(1,'hatchback_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(2,'hatchback_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(3,'hatchback_base_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(4,'hatchback_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(5,'hatchback_weekend_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(6,'hatchback_weekend_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(7,'hatchback_weekend_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(8,'hatchback_weekend_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(9,'hatchback_night_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(10,'hatchback_night_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(11,'hatchback_night_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(12,'hatchback_night_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,1),
	(13,'sedan_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(14,'sedan_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(15,'sedan_base_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(16,'sedan_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(17,'sedan_weekend_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(18,'sedan_weekend_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(19,'sedan_weekend_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(20,'sedan_weekend_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(21,'sedan_night_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(22,'sedan_night_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(23,'sedan_night_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(24,'sedan_night_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,2),
	(25,'minivan_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(26,'minivan_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(27,'minivan_base_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(28,'minivan_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(29,'minivan_weekend_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(30,'minivan_weekend_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(31,'minivan_weekend_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(32,'minivan_weekend_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(33,'minivan_night_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(34,'minivan_night_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(35,'minivan_night_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(36,'minivan_night_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,3),
	(37,'saloon_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(38,'saloon_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(39,'saloon_base_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(40,'saloon_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(41,'saloon_weekend_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(42,'saloon_weekend_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(43,'saloon_weekend_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(44,'saloon_weekend_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(45,'saloon_night_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(46,'saloon_night_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(47,'saloon_night_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(48,'saloon_night_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,4),
	(49,'suv_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(50,'suv_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(51,'suv_base_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(52,'suv_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(53,'suv_weekend_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(54,'suv_weekend_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(55,'suv_weekend_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(56,'suv_weekend_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(57,'suv_night_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(58,'suv_night_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(59,'suv_night_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(60,'suv_night_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,5),
	(61,'bus_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(62,'bus_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(63,'bus_base_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(64,'bus_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(65,'bus_weekend_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(66,'bus_weekend_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(67,'bus_weekend_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(68,'bus_weekend_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(69,'bus_night_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(70,'bus_night_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(71,'bus_night_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(72,'bus_night_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,6),
	(73,'truck_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(74,'truck_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(75,'truck_base_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(76,'truck_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(77,'truck_weekend_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(78,'truck_weekend_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(79,'truck_weekend_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(80,'truck_weekend_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(81,'truck_night_base_fare','500','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(82,'truck_night_base_km','10','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(83,'truck_night_wait_time','2','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7),
	(84,'truck_night_std_fare','20','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL,7);

/*!40000 ALTER TABLE `fare_settings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table fuel
# ------------------------------------------------------------

DROP TABLE IF EXISTS `fuel`;

CREATE TABLE `fuel` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `start_meter` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `end_meter` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `province` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `vendor_name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `fuel_from` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `cost_per_unit` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `consumption` int(11) DEFAULT NULL,
  `complete` int(11) DEFAULT '0',
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `fuel` WRITE;
/*!40000 ALTER TABLE `fuel` DISABLE KEYS */;

INSERT INTO `fuel` (`id`, `vehicle_id`, `user_id`, `start_meter`, `end_meter`, `reference`, `province`, `note`, `vendor_name`, `qty`, `fuel_from`, `cost_per_unit`, `consumption`, `complete`, `date`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,1,2,'1000','2000',NULL,'Gujarat','sample note',NULL,10,'Fuel Tank','50',100,0,'2019-08-15','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(2,1,2,'2000','0',NULL,'Gujarat','sample note',NULL,10,'Fuel Tank','50',0,0,'2019-08-27','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL);

/*!40000 ALTER TABLE `fuel` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table income
# ------------------------------------------------------------

DROP TABLE IF EXISTS `income`;

CREATE TABLE `income` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) DEFAULT NULL,
  `income_id` int(11) DEFAULT NULL,
  `amount` double(10,2) NOT NULL DEFAULT '0.00',
  `user_id` int(11) DEFAULT NULL,
  `income_cat` int(11) DEFAULT NULL,
  `mileage` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `income` WRITE;
/*!40000 ALTER TABLE `income` DISABLE KEYS */;

INSERT INTO `income` (`id`, `vehicle_id`, `income_id`, `amount`, `user_id`, `income_cat`, `mileage`, `date`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,1,NULL,1058.00,2,1,NULL,'2019-08-12','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(2,2,NULL,1176.00,3,1,NULL,'2019-08-16','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(3,1,1,500.00,1,1,10,'2019-08-17','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(4,2,NULL,1000.00,1,1,45464,'2019-08-18','2019-08-18 04:44:43','2019-08-18 04:44:43',NULL),
	(5,2,NULL,12.00,1,1,444444,'2019-08-21','2019-08-21 10:32:06','2019-08-21 10:32:06',NULL);

/*!40000 ALTER TABLE `income` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table income_cat
# ------------------------------------------------------------

DROP TABLE IF EXISTS `income_cat`;

CREATE TABLE `income_cat` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `type` varchar(5) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `income_cat` WRITE;
/*!40000 ALTER TABLE `income_cat` DISABLE KEYS */;

INSERT INTO `income_cat` (`id`, `name`, `user_id`, `type`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'Booking',1,'d','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL);

/*!40000 ALTER TABLE `income_cat` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table maintanance
# ------------------------------------------------------------

DROP TABLE IF EXISTS `maintanance`;

CREATE TABLE `maintanance` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `service_id` int(11) DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `cost` double(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table message
# ------------------------------------------------------------

DROP TABLE IF EXISTS `message`;

CREATE TABLE `message` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fcm_id` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `message` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table migrations
# ------------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;

INSERT INTO `migrations` (`id`, `migration`, `batch`)
VALUES
	(1,'2017_06_03_134331_create_expense_table',1),
	(2,'2017_06_03_134332_create_expense_cat_table',1),
	(3,'2017_06_03_134332_create_income_table',1),
	(4,'2017_06_03_134333_create_income_cat_table',1),
	(5,'2017_06_03_134333_create_maintanance_table',1),
	(6,'2017_06_03_134334_create_mileage_table',1),
	(7,'2017_06_03_134336_create_password_resets_table',1),
	(8,'2017_06_03_134337_create_users_table',1),
	(9,'2017_06_03_134338_create_vehicles_table',1),
	(10,'2017_07_24_080537_create_booking_table',1),
	(11,'2017_07_24_080643_create_settings_table',1),
	(12,'2017_08_01_073926_create_booking_income_table',1),
	(13,'2017_10_30_064357_create_notifications_table',1),
	(14,'2017_10_30_094858_create_fuel_table',1),
	(15,'2017_11_09_105729_create_vendors_table',1),
	(16,'2017_11_10_062609_create_work_orders_table',1),
	(17,'2017_11_10_095438_create_notes_table',1),
	(18,'2017_11_22_093559_create_vehicle_group_table',1),
	(19,'2017_12_28_091600_create_service_items_table',1),
	(20,'2017_12_28_122952_create_service_reminder_table',1),
	(21,'2017_12_28_174333_create_api_settings_table',1),
	(22,'2018_01_08_062105_create_driver_vehicle_table',1),
	(23,'2018_01_10_130517_users_meta',1),
	(24,'2018_01_13_050018_bookings_meta',1),
	(25,'2018_01_16_095657_fare_settings',1),
	(26,'2018_01_25_050939_create_vehicles_meta_table',1),
	(27,'2018_02_06_052302_create_message_table',1),
	(28,'2018_02_06_125252_create_reviews_table',1),
	(29,'2018_03_13_124424_create_addresses_table',1),
	(30,'2018_03_28_085735_create_reasons_table',1),
	(31,'2018_04_28_073004_create_email_content_table',1),
	(32,'2018_08_14_061757_create_vehicle_review_table',1),
	(33,'2019_01_18_063916_add_vendor_id_to_expense',1),
	(34,'2019_01_19_080738_add_udf_to_vendors',1),
	(35,'2019_01_19_103826_create_parts_table',1),
	(36,'2019_01_19_110823_create_vehicle_types_table',1),
	(37,'2019_01_22_101948_create_driver_logs_table',1),
	(38,'2019_01_23_113852_add_type_id_to_vehicles_table',1),
	(39,'2019_01_24_095115_add_type_id_to_fare_settings_table',1),
	(40,'2019_04_12_092111_create_parts_category_table',1),
	(41,'2019_04_19_053314_create_work_order_logs_table',1),
	(42,'2019_05_13_062039_create_push_notification_table',1);

/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table mileage
# ------------------------------------------------------------

DROP TABLE IF EXISTS `mileage`;

CREATE TABLE `mileage` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) DEFAULT NULL,
  `mileage` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table notes
# ------------------------------------------------------------

DROP TABLE IF EXISTS `notes`;

CREATE TABLE `notes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) DEFAULT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `submitted_on` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;

INSERT INTO `notes` (`id`, `vehicle_id`, `customer_id`, `note`, `submitted_on`, `status`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,1,2,'Truck need to change front wheel before departure','2019-08-02','Pending',NULL,'2019-08-22 02:05:48','2019-08-22 02:05:48');

/*!40000 ALTER TABLE `notes` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table notifications
# ------------------------------------------------------------

DROP TABLE IF EXISTS `notifications`;

CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `notifiable_id` bigint(20) unsigned NOT NULL,
  `data` text COLLATE utf8_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table parts
# ------------------------------------------------------------

DROP TABLE IF EXISTS `parts`;

CREATE TABLE `parts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `availability` int(11) DEFAULT NULL,
  `title` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `year` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `barcode` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `number` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `unit_cost` int(11) DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `manufacturer` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `stock` int(11) DEFAULT NULL,
  `udf` text COLLATE utf8_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `parts` WRITE;
/*!40000 ALTER TABLE `parts` DISABLE KEYS */;

INSERT INTO `parts` (`id`, `category_id`, `user_id`, `status`, `availability`, `title`, `year`, `model`, `image`, `barcode`, `number`, `description`, `unit_cost`, `vendor_id`, `manufacturer`, `note`, `stock`, `udf`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,1,1,'Active',1,'22197705 WATER PUMP','2018','B01038000','5d5df54bc5781.jpg','087678993AX','B01038000','22197705 WATER PUMP  Buga No: B01038000',350,1,NULL,'22197705 WATER PUMP\r\n\r\nBuga No: B01038000\r\n\r\nOEM: 20744944\r\n21228795 \r\n21468472\r\n22195450\r\n85003160\r\n85003709\r\n74 20 744 939\r\n74 20 744 940\r\n74 21 615 952\r\n74 22 167 707\r\n74 22 197 707\r\n74 85 000 763\r\n74 85 013 068\r\n20451516\r\n20464403\r\n20538845\r\n2074491\r\n\r\n21615952\r\n2201101\r\n22195450\r\n22197705\r\n22902431\r\n3161436\r\n3801102\r\n3801418\r\n3801484\r\n3803844\r\n3803930\r\n85000062\r\n85000347\r\n85000486\r\n85003125\r\n85003708\r\n85006062\r\n85020085\r\n\r\n8502145039\r\n20744940\r\n21221878\r\n21228793\r\n2146847',10,'N;','2019-08-22 01:52:11','2019-08-22 01:52:11',NULL);

/*!40000 ALTER TABLE `parts` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table parts_category
# ------------------------------------------------------------

DROP TABLE IF EXISTS `parts_category`;

CREATE TABLE `parts_category` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `parts_category` WRITE;
/*!40000 ALTER TABLE `parts_category` DISABLE KEYS */;

INSERT INTO `parts_category` (`id`, `name`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'Engine Parts','2019-08-17 15:42:19','2019-08-17 15:42:19',NULL),
	(2,'Electricals','2019-08-17 15:42:19','2019-08-17 15:42:19',NULL);

/*!40000 ALTER TABLE `parts_category` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table password_resets
# ------------------------------------------------------------

DROP TABLE IF EXISTS `password_resets`;

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table push_notification
# ------------------------------------------------------------

DROP TABLE IF EXISTS `push_notification`;

CREATE TABLE `push_notification` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `user_type` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `authtoken` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `contentencoding` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `endpoint` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `publickey` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table reasons
# ------------------------------------------------------------

DROP TABLE IF EXISTS `reasons`;

CREATE TABLE `reasons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `reason` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `reasons` WRITE;
/*!40000 ALTER TABLE `reasons` DISABLE KEYS */;

INSERT INTO `reasons` (`id`, `reason`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,'No fuel',NULL,'2019-08-17 15:42:19','2019-08-17 15:42:19'),
	(2,'Tire punctured',NULL,'2019-08-17 15:42:19','2019-08-17 15:42:19');

/*!40000 ALTER TABLE `reasons` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table reviews
# ------------------------------------------------------------

DROP TABLE IF EXISTS `reviews`;

CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `booking_id` int(11) DEFAULT NULL,
  `driver_id` int(11) DEFAULT NULL,
  `ratings` double(8,2) DEFAULT NULL,
  `review_text` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;



# Dump of table service_items
# ------------------------------------------------------------

DROP TABLE IF EXISTS `service_items`;

CREATE TABLE `service_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `description` text COLLATE utf8_unicode_ci,
  `time_interval` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'off',
  `overdue_time` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `overdue_unit` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `meter_interval` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'off',
  `overdue_meter` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `show_time` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'off',
  `duesoon_time` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `duesoon_unit` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `show_meter` varchar(255) COLLATE utf8_unicode_ci DEFAULT 'off',
  `duesoon_meter` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `service_items` WRITE;
/*!40000 ALTER TABLE `service_items` DISABLE KEYS */;

INSERT INTO `service_items` (`id`, `description`, `time_interval`, `overdue_time`, `overdue_unit`, `meter_interval`, `overdue_meter`, `show_time`, `duesoon_time`, `duesoon_unit`, `show_meter`, `duesoon_meter`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,'Change oil','on','60','day(s)','off',NULL,'on','2','day(s)','off',NULL,NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(2,'Vehicle inspection','on','10','day(s)','on','1','on','5','day(s)','on','1',NULL,'2019-08-19 10:46:53','2019-08-19 10:46:53');

/*!40000 ALTER TABLE `service_items` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table service_reminder
# ------------------------------------------------------------

DROP TABLE IF EXISTS `service_reminder`;

CREATE TABLE `service_reminder` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) DEFAULT NULL,
  `service_id` int(11) DEFAULT NULL,
  `last_date` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `last_meter` int(11) DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `service_reminder` WRITE;
/*!40000 ALTER TABLE `service_reminder` DISABLE KEYS */;

INSERT INTO `service_reminder` (`id`, `vehicle_id`, `service_id`, `last_date`, `last_meter`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,2,1,'N/D',0,NULL,'2019-08-19 10:47:28','2019-08-19 10:47:28'),
	(2,2,2,'N/D',0,NULL,'2019-08-19 10:47:28','2019-08-19 10:47:28'),
	(3,2,1,'2019-10-21',40,NULL,'2019-08-22 09:04:46','2019-08-22 09:04:46'),
	(4,2,2,'2019-09-01',41,NULL,'2019-08-22 09:04:46','2019-08-22 09:04:46');

/*!40000 ALTER TABLE `service_reminder` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table settings
# ------------------------------------------------------------

DROP TABLE IF EXISTS `settings`;

CREATE TABLE `settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_name_unique` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;

INSERT INTO `settings` (`id`, `label`, `name`, `value`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'Website Name','app_name','APOLO','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(2,'Business Address 1','badd1','#46A Preah Monivong Blvd (93)','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(3,'Business Address 2','badd2','#46A Preah Monivong Blvd (93)','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(4,'Email Address','email','sopheakmonkol.sok@codingate.com','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(5,'City','city','Phnom Penh','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(6,'State','state','Phnom Penh','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(7,'Country','country','Cambodia','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(8,'Distence Format','dis_format','km','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(9,'Language','language','English-en','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(10,'Currency','currency','$','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(11,'Tax No','tax_no','ABCD8735XXX','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(12,'Invoice Text','invoice_text','Invoice text is here','2019-08-17 15:42:20','2019-08-27 13:10:38',NULL),
	(13,'Small Logo','icon_img','9a3cd4cb-9d4c-40ea-b99a-098897c3404d.png','2019-08-17 15:42:20','2019-08-27 02:01:42',NULL),
	(14,'Main Logo','logo_img','ec550177-714f-4f94-b82d-1824195ffdd6.png','2019-08-17 15:42:20','2019-08-27 02:01:42',NULL);

/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table users
# ------------------------------------------------------------

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `user_type` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `api_token` varchar(60) COLLATE utf8_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_api_token_unique` (`api_token`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `user_type`, `group_id`, `api_token`, `remember_token`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'Super Administrator','master@admin.com','$2y$10$HsMBrK/mbRoNSzA5LiATq.BxbIn2huXQkxgFuh1ZzYRNLUOy/i7vi','S',NULL,'zoPorRA3E74DaQTuLs87PwTAKHxIVX6hCLF3ujHmvUZB2Y1r8grxxrxetm1d','1lNwFRLhMci3EM9vjKG7BCNQxv7klDtccPCLTk1F51JebEE5UML99lEyeAVp','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(2,'User One','user1@admin.com','$2y$10$stxYkwzi76w3Kmh3SzlU8.zJ/CZyQmcVFcCxSHJx6R21W0tI3x526','O',1,'BnnTWbbHqyWyQvioAOnfS9xTuJcr0ftqbjSdn2NO4cUFJbKAHIuA5g2mrlNI',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(3,'User Two','user2@admin.com','$2y$10$6xn9GWd4ZfQBipoifB6igedAQvzOjiT4A1lO5qXjDHhywnAc3vd8G','O',1,'XqTgh2Cc8NYE8TbpObC4m03W8MQNfkla3XU9KNHRfZqNw0Cny0GjHN5sdLmo',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(4,'Customer One','customer1@gmail.com','$2y$10$4d7GO0EoPN1R6kgUqA0ut.D669ZVd.ScUyXpjqbFiFNPx4rjLlg8i','C',NULL,'1Vpmhk7u9jPkmLBEN2mpCUvNQIkQv1PBYE9R3tvSmShH5OCZpJ86AIEClnLc',NULL,'2019-08-17 15:42:20','2019-08-18 11:28:23',NULL),
	(5,'Customer Two','customer2@gmail.com','$2y$10$HTVy0fEqtdZozTTGbryXKOdZGd/IJPZkC0XgtCyvjO00PYCjuPmku','C',NULL,'Co07h42vLWLsAH2JigCs6si6WMEmAqRjqYyAwByX4SMhDik1rJvyreonTyVi',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(6,'Sambo Chan','ray43@example.net','$2y$10$naQY3hWmvCKXVZ1f3OyW1uf2KLFq8zJ.Uivg7dnBWiJW8XKcuTR6u','D',NULL,'egjlzVpREXzXDbqKFBMPaBnj0P1AOUkedOSsd3zN6RlLf5EmAufv8RqGOTCD','ps42TzmFOh','2019-08-17 15:42:20','2019-08-18 04:36:20',NULL),
	(7,'Joan Stanton','ara.volkman@example.net','$2y$10$naQY3hWmvCKXVZ1f3OyW1uf2KLFq8zJ.Uivg7dnBWiJW8XKcuTR6u','D',NULL,'rOJ98DAlUJHEgIHUmJQLLCodK9yf4RUeW4Lc1g8RFFTRI73okUFPPw2rQYE3','9VowybwZwz','2019-08-17 15:42:20','2019-08-17 15:42:20',NULL),
	(8,'Vanara Kry','testing@gmila.com','$2y$10$vU.nOGqIth2WFfUy3WinHuX4nhQBXsbNBStHO.GuzjYxbdnVs.9si','C',NULL,'tVgClATXsnyvC9saEJoCtC99Sq6Cmf5bZ9lExF1t3t3uSfPmSNdnCyAhbX3D',NULL,'2019-08-22 02:45:02','2019-08-22 02:45:02',NULL);

/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table users_meta
# ------------------------------------------------------------

DROP TABLE IF EXISTS `users_meta`;

CREATE TABLE `users_meta` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'null',
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `value` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `users_meta_user_id_index` (`user_id`),
  KEY `users_meta_key_index` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `users_meta` WRITE;
/*!40000 ALTER TABLE `users_meta` DISABLE KEYS */;

INSERT INTO `users_meta` (`id`, `user_id`, `type`, `key`, `value`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,1,'string','profile_image','no-user.jpg',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(2,1,'string','module','a:14:{i:0;i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;i:7;i:8;i:8;i:9;i:9;i:10;i:10;i:11;i:12;i:12;i:13;i:13;i:14;}',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(3,2,'string','module','a:14:{i:0;i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;i:7;i:8;i:8;i:9;i:9;i:10;i:10;i:11;i:12;i:12;i:13;i:13;i:14;}',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(4,3,'string','module','a:14:{i:0;i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;i:6;i:7;i:7;i:8;i:8;i:9;i:9;i:10;i:10;i:11;i:12;i:12;i:13;i:13;i:14;}',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(5,4,'string','first_name','Customer',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(6,4,'string','last_name','One',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(7,4,'string','address','728 Evalyn Knolls Apt. 119\r\n			Lake Jaydenville, MD 74979-3406',NULL,'2019-08-17 15:42:20','2019-08-18 11:28:15'),
	(8,4,'string','mobno','8639379915669',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(9,4,'string','gender','0',NULL,'2019-08-17 15:42:20','2019-08-18 11:28:15'),
	(10,5,'string','first_name','Customer',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(11,5,'string','last_name','Two',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(12,5,'string','address','91158 Luigi Cliffs\n			Lake Darby, MA 39627-1727',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(13,5,'string','mobno','9773607007903',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(14,5,'integer','gender','1',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(15,6,'string','first_name','Sambo',NULL,'2019-08-17 15:42:20','2019-08-18 04:36:20'),
	(16,6,'string','last_name','Chan',NULL,'2019-08-17 15:42:20','2019-08-18 04:36:20'),
	(17,6,'string','address','Phnom Penh',NULL,'2019-08-17 15:42:20','2019-08-18 04:36:20'),
	(18,6,'string','phone','03593368968957',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(19,6,'string','issue_date','2019-08-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(20,6,'string','exp_date','2019-10-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(21,6,'string','start_date','2019-08-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(22,6,'string','end_date','2019-09-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(23,6,'string','license_number','201458',NULL,'2019-08-17 15:42:20','2019-08-18 04:36:20'),
	(24,6,'string','contract_number','3448',NULL,'2019-08-17 15:42:20','2019-08-18 04:36:20'),
	(25,6,'string','emp_id','8036',NULL,'2019-08-17 15:42:20','2019-08-18 04:36:20'),
	(26,7,'string','first_name','Joan',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(27,7,'string','last_name','Stanton',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(28,7,'string','address','47939 Newell Stream\nSouth Ericafurt, AR 64310-3676',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(29,7,'string','phone','08280353857831',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(30,7,'string','issue_date','2019-08-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(31,7,'string','exp_date','2019-10-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(32,7,'string','start_date','2019-08-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(33,7,'string','end_date','2019-09-17',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(34,7,'integer','license_number','836454',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(35,7,'integer','contract_number','8136',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(36,7,'integer','emp_id','48411697',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(37,6,'string','vehicle_id','1',NULL,'2019-08-17 15:42:20','2019-08-18 04:36:20'),
	(38,1,'string','language','English-en',NULL,'2019-08-18 03:54:35','2019-08-18 03:54:35'),
	(39,6,'string','_method','PATCH',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(40,6,'string','_token','SLsy4Bh9W1spqPDQ3bxOdOVI3MbfL1Ce7Ze5rD2n',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(41,6,'string','id','6',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(42,6,'string','edit','1',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(43,6,'NULL','detail_id',NULL,NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(44,6,'string','user_id','1',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(45,6,'NULL','middle_name',NULL,NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(46,6,'string','email','ray43@example.net',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(47,6,'string','phone_code','+93',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(48,6,'string','gender','0',NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(49,6,'NULL','econtact',NULL,NULL,'2019-08-18 04:36:20','2019-08-18 04:36:20'),
	(50,8,'string','first_name','Vanara',NULL,'2019-08-22 02:45:03','2019-08-22 02:45:03'),
	(51,8,'string','last_name','Kry',NULL,'2019-08-22 02:45:03','2019-08-22 02:45:03'),
	(52,8,'NULL','address',NULL,NULL,'2019-08-22 02:45:03','2019-08-22 02:45:03'),
	(53,8,'string','mobno','09779778898',NULL,'2019-08-22 02:45:03','2019-08-22 02:45:03'),
	(54,8,'string','gender','1',NULL,'2019-08-22 02:45:03','2019-08-22 02:45:03'),
	(55,6,'integer','is_active','0',NULL,'2019-12-02 04:47:42','2019-12-02 04:47:49');

/*!40000 ALTER TABLE `users_meta` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table vehicle_group
# ------------------------------------------------------------

DROP TABLE IF EXISTS `vehicle_group`;

CREATE TABLE `vehicle_group` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `note` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `vehicle_group` WRITE;
/*!40000 ALTER TABLE `vehicle_group` DISABLE KEYS */;

INSERT INTO `vehicle_group` (`id`, `name`, `description`, `note`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,'DR Vehicle','Our own vehicle',NULL,NULL,'2019-08-17 15:42:19','2019-08-27 02:38:43'),
	(2,'Coca Cola',NULL,NULL,'2019-08-20 10:16:40','2019-08-20 10:16:35','2019-08-20 10:16:40'),
	(3,'Customer Truck','Customer Truck',NULL,NULL,'2019-08-22 01:59:55','2019-08-22 01:59:55');

/*!40000 ALTER TABLE `vehicle_group` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table vehicle_review
# ------------------------------------------------------------

DROP TABLE IF EXISTS `vehicle_review`;

CREATE TABLE `vehicle_review` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `reg_no` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `kms_outgoing` int(11) DEFAULT NULL,
  `kms_incoming` int(11) DEFAULT NULL,
  `fuel_level_out` int(11) DEFAULT NULL,
  `fuel_level_in` int(11) DEFAULT NULL,
  `datetime_outgoing` datetime DEFAULT NULL,
  `datetime_incoming` datetime DEFAULT NULL,
  `petrol_card` text COLLATE utf8_unicode_ci,
  `lights` text COLLATE utf8_unicode_ci,
  `invertor` text COLLATE utf8_unicode_ci,
  `car_mats` text COLLATE utf8_unicode_ci,
  `int_damage` text COLLATE utf8_unicode_ci,
  `int_lights` text COLLATE utf8_unicode_ci,
  `ext_car` text COLLATE utf8_unicode_ci,
  `tyre` text COLLATE utf8_unicode_ci,
  `ladder` text COLLATE utf8_unicode_ci,
  `leed` text COLLATE utf8_unicode_ci,
  `power_tool` text COLLATE utf8_unicode_ci,
  `ac` text COLLATE utf8_unicode_ci,
  `head_light` text COLLATE utf8_unicode_ci,
  `lock` text COLLATE utf8_unicode_ci,
  `windows` text COLLATE utf8_unicode_ci,
  `condition` text COLLATE utf8_unicode_ci,
  `oil_chk` text COLLATE utf8_unicode_ci,
  `suspension` text COLLATE utf8_unicode_ci,
  `tool_box` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `vehicle_review` WRITE;
/*!40000 ALTER TABLE `vehicle_review` DISABLE KEYS */;

INSERT INTO `vehicle_review` (`id`, `vehicle_id`, `user_id`, `reg_no`, `kms_outgoing`, `kms_incoming`, `fuel_level_out`, `fuel_level_in`, `datetime_outgoing`, `datetime_incoming`, `petrol_card`, `lights`, `invertor`, `car_mats`, `int_damage`, `int_lights`, `ext_car`, `tyre`, `ladder`, `leed`, `power_tool`, `ac`, `head_light`, `lock`, `windows`, `condition`, `oil_chk`, `suspension`, `tool_box`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,1,1,'0001',350,350,0,0,'2019-12-02 16:09:48','2019-12-05 16:09:51','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"0\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"0\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"0\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"0\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"0\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}','a:2:{s:4:\"flag\";s:1:\"1\";s:4:\"text\";N;}',NULL,'2019-12-02 09:10:57','2019-12-02 09:13:20');

/*!40000 ALTER TABLE `vehicle_review` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table vehicle_types
# ------------------------------------------------------------

DROP TABLE IF EXISTS `vehicle_types`;

CREATE TABLE `vehicle_types` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicletype` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `displayname` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `icon` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `isenable` int(11) DEFAULT NULL,
  `seats` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `vehicle_types` WRITE;
/*!40000 ALTER TABLE `vehicle_types` DISABLE KEYS */;

INSERT INTO `vehicle_types` (`id`, `vehicletype`, `displayname`, `icon`, `isenable`, `seats`, `created_at`, `updated_at`, `deleted_at`)
VALUES
	(1,'Hatchback','Hatchback',NULL,1,4,'2019-08-17 15:42:19','2019-08-17 15:42:19',NULL),
	(2,'Sedan','Sedan',NULL,1,4,'2019-08-17 15:42:19','2019-08-17 15:42:19',NULL),
	(3,'Mini van','Mini van',NULL,1,7,'2019-08-17 15:42:19','2019-08-17 15:42:19',NULL),
	(4,'Saloon','Saloon',NULL,1,4,'2019-08-17 15:42:19','2019-08-17 15:42:19',NULL),
	(5,'SUV','SUV',NULL,1,4,'2019-08-17 15:42:19','2019-08-17 15:42:19',NULL),
	(6,'Bus','Bus',NULL,1,40,'2019-08-17 15:42:19','2019-08-17 15:42:19',NULL),
	(7,'Truck','Truck','vehicle_type_1566439215.jpg',1,3,'2019-08-17 15:42:19','2019-08-22 02:00:25',NULL);

/*!40000 ALTER TABLE `vehicle_types` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table vehicles
# ------------------------------------------------------------

DROP TABLE IF EXISTS `vehicles`;

CREATE TABLE `vehicles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `make` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `year` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `group_id` int(11) DEFAULT NULL,
  `lic_exp_date` date DEFAULT NULL,
  `reg_exp_date` date DEFAULT NULL,
  `vehicle_image` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `engine_type` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `horse_power` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `color` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `vin` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `license_plate` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `mileage` int(11) DEFAULT NULL,
  `in_service` tinyint(4) DEFAULT '0',
  `user_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `int_mileage` int(11) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;

INSERT INTO `vehicles` (`id`, `make`, `model`, `type`, `year`, `group_id`, `lic_exp_date`, `reg_exp_date`, `vehicle_image`, `engine_type`, `horse_power`, `color`, `vin`, `license_plate`, `mileage`, `in_service`, `user_id`, `created_at`, `updated_at`, `deleted_at`, `int_mileage`, `type_id`)
VALUES
	(1,'Fuel Tanker','Jazz',NULL,'2015',1,'2020-04-23','2020-01-14','fc60d190-ad15-425c-af06-d8984a83a24f.jpg','Petrol','190','red','2342342','9191bh',45464,1,1,'2019-08-17 15:42:20','2019-08-21 09:33:28',NULL,50,3),
	(2,'Tata','NANO',NULL,'2012',1,'2020-08-16','2019-11-15','4ae3914d-611b-45e6-85ef-c6d00765b819.jpg','Petrol','150','white','124578','1245ab',444444,1,1,'2019-08-17 15:42:20','2019-08-21 10:32:06',NULL,40,3);

/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table vehicles_meta
# ------------------------------------------------------------

DROP TABLE IF EXISTS `vehicles_meta`;

CREATE TABLE `vehicles_meta` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` int(10) unsigned NOT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'null',
  `key` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicles_meta_vehicle_id_index` (`vehicle_id`),
  KEY `vehicles_meta_key_index` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `vehicles_meta` WRITE;
/*!40000 ALTER TABLE `vehicles_meta` DISABLE KEYS */;

INSERT INTO `vehicles_meta` (`id`, `vehicle_id`, `type`, `key`, `value`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,1,'integer','driver_id','6',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(2,1,'string','ins_number','70651',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(3,1,'string','ins_exp_date','2020-02-23',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(4,2,'string','ins_number','36945',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(5,2,'string','ins_exp_date','2020-02-23',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(6,1,'string','udf','N;',NULL,'2019-08-21 09:33:28','2019-08-21 09:33:28'),
	(7,2,'string','udf','N;',NULL,'2019-08-21 09:33:47','2019-08-21 09:33:47');

/*!40000 ALTER TABLE `vehicles_meta` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table vendors
# ------------------------------------------------------------

DROP TABLE IF EXISTS `vendors`;

CREATE TABLE `vendors` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `website` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `custom_type` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `phone` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address1` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `address2` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `province` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `udf` text COLLATE utf8_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `vendors` WRITE;
/*!40000 ALTER TABLE `vendors` DISABLE KEYS */;

INSERT INTO `vendors` (`id`, `name`, `photo`, `type`, `website`, `custom_type`, `note`, `phone`, `address1`, `address2`, `city`, `province`, `email`, `deleted_at`, `created_at`, `updated_at`, `udf`)
VALUES
	(1,'Samnang Sing',NULL,'Parts','www.samangpe.com',NULL,'default vendor','03556454608948','Phnom Penh',NULL,'Phnom Penh',NULL,'samnang.sing@example.org',NULL,'2019-08-17 15:42:20','2019-08-22 01:47:30','N;'),
	(2,'Lida Sim',NULL,'Fuel','www.lidasim.com',NULL,'default vendor','01364159443641','40590 Torp TraceLoganview, SD 88932',NULL,'Westland',NULL,'lida.sim@example.net',NULL,'2019-08-17 15:42:20','2019-08-22 01:48:03','N;');

/*!40000 ALTER TABLE `vendors` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table work_order_logs
# ------------------------------------------------------------

DROP TABLE IF EXISTS `work_order_logs`;

CREATE TABLE `work_order_logs` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `created_on` date DEFAULT NULL,
  `required_by` date DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `price` double(8,2) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `meter` int(11) DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `work_order_logs` WRITE;
/*!40000 ALTER TABLE `work_order_logs` DISABLE KEYS */;

INSERT INTO `work_order_logs` (`id`, `created_on`, `required_by`, `vehicle_id`, `vendor_id`, `price`, `status`, `type`, `description`, `meter`, `note`, `created_at`, `updated_at`)
VALUES
	(1,'2019-08-17','2019-08-22',2,1,1000.00,'Pending','Created','Sample work order',2493,'sample work order','2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(2,'2019-08-17','2019-08-22',2,2,2000.00,'Processing','Created','Sample work order',1662,'sample work order','2019-08-17 15:42:20','2019-08-17 15:42:20');

/*!40000 ALTER TABLE `work_order_logs` ENABLE KEYS */;
UNLOCK TABLES;


# Dump of table work_orders
# ------------------------------------------------------------

DROP TABLE IF EXISTS `work_orders`;

CREATE TABLE `work_orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `created_on` date DEFAULT NULL,
  `required_by` date DEFAULT NULL,
  `vehicle_id` int(11) DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `price` double(8,2) DEFAULT NULL,
  `status` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8_unicode_ci,
  `meter` int(11) DEFAULT NULL,
  `note` text COLLATE utf8_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `work_orders` WRITE;
/*!40000 ALTER TABLE `work_orders` DISABLE KEYS */;

INSERT INTO `work_orders` (`id`, `created_on`, `required_by`, `vehicle_id`, `vendor_id`, `price`, `status`, `description`, `meter`, `note`, `deleted_at`, `created_at`, `updated_at`)
VALUES
	(1,'2019-08-17','2019-08-22',2,1,1000.00,'Pending','Sample work order',2493,'sample work order',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20'),
	(2,'2019-08-17','2019-08-22',2,2,2000.00,'Processing','Sample work order',1662,'sample work order',NULL,'2019-08-17 15:42:20','2019-08-17 15:42:20');

/*!40000 ALTER TABLE `work_orders` ENABLE KEYS */;
UNLOCK TABLES;



/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
