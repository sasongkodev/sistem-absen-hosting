-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: absenlaravel
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.24.04.6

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
-- Table structure for table `attendances`
--

DROP TABLE IF EXISTS `attendances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `attendances` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `shift_id` bigint unsigned DEFAULT NULL,
  `office_location_id` bigint unsigned DEFAULT NULL,
  `work_date` date NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'hadir',
  `clock_in_at` timestamp NULL DEFAULT NULL,
  `clock_in_lat` decimal(10,7) DEFAULT NULL,
  `clock_in_lng` decimal(10,7) DEFAULT NULL,
  `clock_in_accuracy_m` int unsigned DEFAULT NULL,
  `clock_in_distance_m` int unsigned DEFAULT NULL,
  `clock_in_photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `clock_out_at` timestamp NULL DEFAULT NULL,
  `clock_out_lat` decimal(10,7) DEFAULT NULL,
  `clock_out_lng` decimal(10,7) DEFAULT NULL,
  `clock_out_accuracy_m` int unsigned DEFAULT NULL,
  `clock_out_distance_m` int unsigned DEFAULT NULL,
  `clock_out_photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overtime_minutes` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_user_id_work_date_unique` (`user_id`,`work_date`),
  KEY `attendances_shift_id_foreign` (`shift_id`),
  KEY `attendances_office_location_id_foreign` (`office_location_id`),
  KEY `attendances_work_date_status_index` (`work_date`,`status`),
  KEY `attendances_status_index` (`status`),
  CONSTRAINT `attendances_office_location_id_foreign` FOREIGN KEY (`office_location_id`) REFERENCES `office_locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendances_shift_id_foreign` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `attendances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `attendances`
--

LOCK TABLES `attendances` WRITE;
/*!40000 ALTER TABLE `attendances` DISABLE KEYS */;
INSERT INTO `attendances` VALUES (1,2,4,1,'2026-12-07','terlambat','2026-12-07 01:14:00',-6.2087634,106.8455990,12,18,NULL,'2026-12-07 10:18:00',-6.2087634,106.8455990,15,22,NULL,0,'2026-12-08 08:47:33','2026-12-08 10:20:14'),(2,2,4,1,'2026-12-04','hadir','2026-12-04 00:49:00',-6.2087634,106.8455990,12,18,NULL,'2026-12-04 10:02:00',-6.2087634,106.8455990,15,22,NULL,0,'2026-12-08 08:47:33','2026-12-08 10:20:14'),(3,2,4,1,'2026-12-03','izin',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-08 08:47:33','2026-12-08 10:20:14'),(4,2,4,1,'2026-12-02','hadir','2026-12-02 00:58:00',-6.2087634,106.8455990,12,18,NULL,'2026-12-02 10:00:00',-6.2087634,106.8455990,15,22,NULL,0,'2026-12-08 08:47:33','2026-12-08 10:20:14'),(5,2,4,1,'2026-12-01','hadir','2026-12-01 00:58:00',-6.2087634,106.8455990,12,18,NULL,'2026-12-01 10:00:00',-6.2087634,106.8455990,15,22,NULL,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(6,3,1,1,'2026-12-08','hadir','2026-12-07 23:52:00',-6.2087634,106.8455990,10,15,NULL,'2026-12-08 08:04:00',-6.2087634,106.8455990,14,20,NULL,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(7,4,4,1,'2026-12-08','terlambat','2026-12-08 01:17:00',-6.2087634,106.8455990,10,15,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(8,5,4,1,'2026-12-08','izin',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(9,6,1,1,'2026-12-08','hadir','2026-12-07 23:45:00',-6.2087634,106.8455990,10,15,NULL,'2026-12-08 08:12:00',-6.2087634,106.8455990,14,20,NULL,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(10,7,4,1,'2026-12-08','alpa',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(11,2,4,1,'2026-12-08','hadir','2026-12-08 00:54:00',-6.2087634,106.8455990,12,18,'attendances/2026/12/u2_20261208_234348_in_iojzcq.jpg','2026-12-08 10:05:00',-6.2087634,106.8455990,15,22,NULL,0,'2026-12-08 09:43:48','2026-12-08 10:20:14'),(12,3,1,1,'2026-12-09','hadir','2026-12-08 23:52:00',-6.2087634,106.8455990,10,15,NULL,'2026-12-09 08:04:00',-6.2087634,106.8455990,14,20,NULL,0,'2026-12-08 10:20:14','2026-12-08 10:20:14'),(13,4,4,1,'2026-12-09','terlambat','2026-12-09 01:17:00',-6.2087634,106.8455990,10,15,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-08 10:20:14','2026-12-08 10:20:14'),(14,5,4,1,'2026-12-09','izin',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-08 10:20:14','2026-12-08 10:20:14'),(15,6,1,1,'2026-12-09','hadir','2026-12-08 23:45:00',-6.2087634,106.8455990,10,15,NULL,'2026-12-09 08:12:00',-6.2087634,106.8455990,14,20,NULL,0,'2026-12-08 10:20:14','2026-12-08 10:20:14'),(16,7,4,1,'2026-12-09','alpa',NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,'2026-12-08 10:20:14','2026-12-08 10:20:14');
/*!40000 ALTER TABLE `attendances` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `divisions`
--

DROP TABLE IF EXISTS `divisions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `divisions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `divisions_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `divisions`
--

LOCK TABLES `divisions` WRITE;
/*!40000 ALTER TABLE `divisions` DISABLE KEYS */;
INSERT INTO `divisions` VALUES (1,'Operasional','2026-12-08 08:47:28','2026-12-08 08:47:28'),(2,'Keuangan','2026-12-08 08:47:28','2026-12-08 08:47:28'),(3,'SDM','2026-12-08 08:47:28','2026-12-08 08:47:28'),(4,'Teknologi','2026-12-08 08:47:28','2026-12-08 08:47:28');
/*!40000 ALTER TABLE `divisions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employee_shifts`
--

DROP TABLE IF EXISTS `employee_shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employee_shifts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `shift_id` bigint unsigned DEFAULT NULL,
  `day_of_week` tinyint unsigned NOT NULL,
  `is_off` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employee_shifts_user_id_day_of_week_unique` (`user_id`,`day_of_week`),
  KEY `employee_shifts_shift_id_foreign` (`shift_id`),
  CONSTRAINT `employee_shifts_shift_id_foreign` FOREIGN KEY (`shift_id`) REFERENCES `shifts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employee_shifts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=78 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employee_shifts`
--

LOCK TABLES `employee_shifts` WRITE;
/*!40000 ALTER TABLE `employee_shifts` DISABLE KEYS */;
INSERT INTO `employee_shifts` VALUES (1,2,4,1,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(2,2,4,2,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(3,2,4,3,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(4,2,4,4,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(5,2,4,5,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(6,2,NULL,6,1,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(7,2,NULL,7,1,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(8,3,1,1,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(9,3,1,2,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(10,3,1,3,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(11,3,1,4,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(12,3,1,5,0,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(13,3,NULL,6,1,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(14,3,NULL,7,1,'2026-12-08 08:47:29','2026-12-08 08:47:29'),(15,4,4,1,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(16,4,4,2,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(17,4,4,3,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(18,4,4,4,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(19,4,4,5,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(20,4,NULL,6,1,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(21,4,NULL,7,1,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(22,5,4,1,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(23,5,4,2,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(24,5,4,3,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(25,5,4,4,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(26,5,4,5,0,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(27,5,NULL,6,1,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(28,5,NULL,7,1,'2026-12-08 08:47:30','2026-12-08 08:47:30'),(29,6,1,1,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(30,6,1,2,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(31,6,1,3,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(32,6,1,4,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(33,6,1,5,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(34,6,NULL,6,1,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(35,6,NULL,7,1,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(36,7,4,1,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(37,7,4,2,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(38,7,4,3,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(39,7,4,4,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(40,7,4,5,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(41,7,NULL,6,1,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(42,7,NULL,7,1,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(43,8,4,1,0,'2026-12-08 08:47:31','2026-12-08 08:47:31'),(44,8,4,2,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(45,8,4,3,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(46,8,4,4,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(47,8,4,5,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(48,8,NULL,6,1,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(49,8,NULL,7,1,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(50,9,2,1,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(51,9,2,2,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(52,9,2,3,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(53,9,2,4,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(54,9,2,5,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(55,9,NULL,6,1,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(56,9,NULL,7,1,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(57,10,4,1,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(58,10,4,2,0,'2026-12-08 08:47:32','2026-12-08 08:47:32'),(59,10,4,3,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(60,10,4,4,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(61,10,4,5,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(62,10,NULL,6,1,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(63,10,NULL,7,1,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(64,11,4,1,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(65,11,4,2,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(66,11,4,3,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(67,11,4,4,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(68,11,4,5,0,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(69,11,NULL,6,1,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(70,11,NULL,7,1,'2026-12-08 08:47:33','2026-12-08 08:47:33'),(71,13,4,1,0,'2026-12-08 10:20:11','2026-12-08 10:20:11'),(72,13,4,2,0,'2026-12-08 10:20:11','2026-12-08 10:20:11'),(73,13,4,3,0,'2026-12-08 10:20:11','2026-12-08 10:20:11'),(74,13,4,4,0,'2026-12-08 10:20:11','2026-12-08 10:20:11'),(75,13,4,5,0,'2026-12-08 10:20:11','2026-12-08 10:20:11'),(76,13,NULL,6,1,'2026-12-08 10:20:11','2026-12-08 10:20:11'),(77,13,NULL,7,1,'2026-12-08 10:20:11','2026-12-08 10:20:11');
/*!40000 ALTER TABLE `employee_shifts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leave_requests`
--

DROP TABLE IF EXISTS `leave_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leave_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `request_code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `days` smallint unsigned NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `reviewed_by` bigint unsigned DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `leave_requests_request_code_unique` (`request_code`),
  KEY `leave_requests_reviewed_by_foreign` (`reviewed_by`),
  KEY `leave_requests_user_id_status_index` (`user_id`,`status`),
  KEY `leave_requests_status_index` (`status`),
  CONSTRAINT `leave_requests_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leave_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leave_requests`
--

LOCK TABLES `leave_requests` WRITE;
/*!40000 ALTER TABLE `leave_requests` DISABLE KEYS */;
INSERT INTO `leave_requests` VALUES (1,'REQ-2026-014',2,'izin','2026-12-03','2026-12-03',1,'Keperluan administrasi keluarga di pagi hari.','disetujui',1,'2026-12-01 17:00:00','2026-12-08 08:47:33','2026-12-08 10:20:14'),(2,'REQ-2026-009',2,'cuti','2026-11-21','2026-11-22',2,'Cuti tahunan keluarga.','disetujui',1,'2026-11-18 17:00:00','2026-12-08 08:47:33','2026-12-08 10:20:14');
/*!40000 ALTER TABLE `leave_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_10_25_000001_create_roles_table',2),(5,'2026_10_25_000002_create_regions_table',2),(6,'2026_10_25_000003_create_offices_table',2),(7,'2026_10_25_000004_create_work_schedules_table',2),(8,'2026_10_25_000005_add_organization_columns_to_users_table',2),(9,'2026_12_08_000001_create_divisions_table',3),(10,'2026_12_08_000002_create_office_locations_table',3),(11,'2026_12_08_000003_add_attendance_columns_to_users_table',3),(12,'2026_12_08_000004_create_shifts_table',3),(13,'2026_12_08_000005_create_employee_shifts_table',3),(14,'2026_12_08_000006_create_attendances_table',3),(15,'2026_12_08_000007_create_leave_requests_table',3),(16,'2026_12_09_000008_add_overtime_minutes_to_attendances_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `office_locations`
--

DROP TABLE IF EXISTS `office_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `office_locations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `radius_meters` int unsigned NOT NULL DEFAULT '100',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `office_locations`
--

LOCK TABLES `office_locations` WRITE;
/*!40000 ALTER TABLE `office_locations` DISABLE KEYS */;
INSERT INTO `office_locations` VALUES (1,'Kantor Pusat','Jl. Jend. Sudirman No. 1, Jakarta Pusat',-6.2087634,106.8455990,100,1,'2026-12-08 08:47:28','2026-12-08 08:47:28');
/*!40000 ALTER TABLE `office_locations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `offices`
--

DROP TABLE IF EXISTS `offices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `offices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `region_id` bigint unsigned NOT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `radius_meters` smallint unsigned NOT NULL DEFAULT '50',
  `timezone` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Asia/Jakarta',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `offices_code_unique` (`code`),
  KEY `offices_region_id_foreign` (`region_id`),
  CONSTRAINT `offices_region_id_foreign` FOREIGN KEY (`region_id`) REFERENCES `regions` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `offices`
--

LOCK TABLES `offices` WRITE;
/*!40000 ALTER TABLE `offices` DISABLE KEYS */;
/*!40000 ALTER TABLE `offices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `regions`
--

DROP TABLE IF EXISTS `regions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `regions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `regions_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `regions`
--

LOCK TABLES `regions` WRITE;
/*!40000 ALTER TABLE `regions` DISABLE KEYS */;
/*!40000 ALTER TABLE `regions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `permissions` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`),
  KEY `roles_label_index` (`label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('4KKO9hMm7boevVy0yuUZDKgUU8Y9T9Jz4p2xAd2q',2,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJnZHJ3Y254UXZlWnE2NzVpN2lCTEtBMjBMb2dqcjNmYXFDZXh5eWhoIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJ0aGVtZS1hZG1pbi5ob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiYTBkMWNmYzZkNDY1Y2JjZmE0MWJhMTUyYjUxNTdiZWQ1ZDkwN2RiOTAwYjBhY2MwYTg3YzZkZTNlYzI2ZjNjNiJ9',1796748251),('8MNItNBizGqJJMmB1FFBfnGEknIcSDVyiRSpO7YZ',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.123.0 Chrome/148.0.7778.97 Electron/42.2.0 Safari/537.36','eyJfdG9rZW4iOiJKUXBCZDlqRVFZWDJ5VzIwSEoyVnJrUXZ6eFdScU1hOWVHaVRZOVVpIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9wcmVzZW5zaSIsInJvdXRlIjoicHJlc2Vuc2kuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1792900918),('jiOhBW3mURf0BbGHV1lapdFpd3gkpcIN2pSXif5g',NULL,'127.0.0.1','curl/8.5.0','eyJfdG9rZW4iOiJGMmFqWmc5UWVFRHJ2a2hCWWgwRnBvaHZjcmY5YjJ1SVprYU9CaTNlIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJ0aGVtZS1hZG1pbi5ob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796746904),('K1mz5mnHFFELLd1gdPM5nuMJyCWrTDPbf8EQWXL2',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJWa2I3c0p3TmxwTWpITGIyNFBIVFRST2t1NWV2aExkTjRGZVdSdjdsIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6InRoZW1lLWFkbWluLmhvbWUifX0=',1796746576),('knTyan0strzlRQBuHaOLv9jNdX17laKH57P5eeuQ',NULL,'127.0.0.1','curl/8.5.0','eyJfdG9rZW4iOiJSSVRjUWFoaEhwZVVjR0o1eEFaVnJGWmx3MnlRMWt2YkVQZUlWV2E3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MTIzXC9hcGlcL2FkbWluXC9yZXBvcnRzXC9leHBvcnQ/Zm9ybWF0PXhsc3gmdHlwZT1hbGwiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1796746552),('nUa0uHN1IgTEVUtrsRMf7ELXNpLZkmntbkBDYYcg',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJ3N1lOSHJteGlURVROcXlZOHd3c1ZGNzN4SllmRjhRb1B6anRJUG5VIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796748758),('RuqKq8aL9qBJvSOfNa6x4nZTPtcZyW0YCCmWaD6x',2,'127.0.0.1','curl/8.5.0','eyJfdG9rZW4iOiI0RGJTOHpoN1BhVnI2UFRjb0xPQVB2VDJTUnNzdFh5czJVT0tRTXNwIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hcGlcL2FkbWluXC9yZXBvcnRzXC9leHBvcnQ/Zm9ybWF0PXhsc3gmdHlwZT1hbGwiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiYTBkMWNmYzZkNDY1Y2JjZmE0MWJhMTUyYjUxNTdiZWQ1ZDkwN2RiOTAwYjBhY2MwYTg3YzZkZTNlYzI2ZjNjNiJ9',1796746924),('TO6WdgjXHEmiQvcIwmJQZJxpiFRg9mFatxBrEEOF',1,'127.0.0.1','curl/8.5.0','eyJfdG9rZW4iOiIxRmY2eWJwR05JVHZOa2JBa09GbWZiZGhndzRVMU1OaHZIMWxzS0toIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MTIzXC9hcGlcL2FkbWluXC9yZXBvcnRzXC9leHBvcnQ/Zm9ybWF0PXhsc3gmZnJvbT0yMDI2LTEyLTAxJnRvPTIwMjYtMTItMzEmdHlwZT1hbGwiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiM2Q5YmZjNzY1MDliZGY4Y2FmZmQzMTdiMjQ0ZWJhMDdkNWFmZmNjMDQ4YTVkNjBiZDY0Nzg4MDQyMmEyZTFkZCJ9',1796746552),('UsxtdmcqRFfsw0oMpbuFBGKgddRUw5TcBt3SrLcs',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiI5dTNQelZXajRhQ0Jnb3RTUUJoV1ZtMzJ2bnZnSXViUjhUUUtUZmU0IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJ0aGVtZS1hZG1pbi5zcGEifX0=',1796751702),('v1T9JG3Q9ssWs8YjD6gyHUQjaIzZNm3xj3kXqVOB',1,'127.0.0.1','curl/8.5.0','eyJfdG9rZW4iOiJ6ZmRGRnlIQnpjQjYzZUxuaHJGZnlnQ2FvMXNheFZVazY0eWlBMVV3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hcGlcL2FkbWluXC9yZXBvcnRzXC9leHBvcnQ/Zm9ybWF0PXhsc3gmZnJvbT0yMDI2LTEyLTAxJnRvPTIwMjYtMTItMzEmdHlwZT1hbGwiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiM2Q5YmZjNzY1MDliZGY4Y2FmZmQzMTdiMjQ0ZWJhMDdkNWFmZmNjMDQ4YTVkNjBiZDY0Nzg4MDQyMmEyZTFkZCJ9',1796746923),('vRn0OKxf9bgesoNvjVSM8rqQ0gAmbw4Ih9mnofLH',1,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJJeGJnY3RuOXo1dE5od0tiOVdsUXhiS0xaaXkwdlRvMEtQSmRIVHNxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hcGlcL2FkbWluXC9yZXBvcnRzXC9leHBvcnQ/Zm9ybWF0PXBkZiZ0eXBlPW1vbnRobHkiLCJyb3V0ZSI6bnVsbH0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsInBhc3N3b3JkX2hhc2hfd2ViIjoiM2Q5YmZjNzY1MDliZGY4Y2FmZmQzMTdiMjQ0ZWJhMDdkNWFmZmNjMDQ4YTVkNjBiZDY0Nzg4MDQyMmEyZTFkZCJ9',1796748118),('xx64tRnOe3CDnIVruYzpShVT9J8HwjZtGeZlZBNw',2,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJVTkR3alJiYm90M25UWkM2NHljUkhzcTMxMUJFdWtVOU5IZW1DOEE1IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwIiwicm91dGUiOiJ0aGVtZS1hZG1pbi5ob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjIsInBhc3N3b3JkX2hhc2hfd2ViIjoiYTBkMWNmYzZkNDY1Y2JjZmE0MWJhMTUyYjUxNTdiZWQ1ZDkwN2RiOTAwYjBhY2MwYTg3YzZkZTNlYzI2ZjNjNiJ9',1796747639);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shifts`
--

DROP TABLE IF EXISTS `shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shifts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `grace_minutes` smallint unsigned NOT NULL DEFAULT '5',
  `division_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `shifts_division_id_foreign` (`division_id`),
  CONSTRAINT `shifts_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts`
--

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (1,'Pagi','07:00:00','15:00:00',5,1,'2026-12-08 08:47:28','2026-12-08 08:47:28'),(2,'Siang','15:00:00','23:00:00',5,1,'2026-12-08 08:47:28','2026-12-08 08:47:28'),(3,'Malam','23:00:00','07:00:00',5,1,'2026-12-08 08:47:28','2026-12-08 08:47:28'),(4,'Kantor','08:00:00','17:00:00',5,4,'2026-12-08 08:47:28','2026-12-08 08:47:28');
/*!40000 ALTER TABLE `shifts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `employee_code` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'karyawan',
  `nik` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `division_id` bigint unsigned DEFAULT NULL,
  `office_location_id` bigint unsigned DEFAULT NULL,
  `job_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `joined_at` date DEFAULT NULL,
  `leave_balance` smallint unsigned NOT NULL DEFAULT '12',
  `role_id` bigint unsigned DEFAULT NULL,
  `office_id` bigint unsigned DEFAULT NULL,
  `supervisor_id` bigint unsigned DEFAULT NULL,
  `work_schedule_id` bigint unsigned DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_employee_code_unique` (`employee_code`),
  UNIQUE KEY `users_nik_unique` (`nik`),
  KEY `users_role_id_foreign` (`role_id`),
  KEY `users_office_id_foreign` (`office_id`),
  KEY `users_supervisor_id_foreign` (`supervisor_id`),
  KEY `users_work_schedule_id_foreign` (`work_schedule_id`),
  KEY `users_division_id_foreign` (`division_id`),
  KEY `users_office_location_id_foreign` (`office_location_id`),
  KEY `users_role_index` (`role`),
  KEY `users_status_index` (`status`),
  CONSTRAINT `users_division_id_foreign` FOREIGN KEY (`division_id`) REFERENCES `divisions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_office_location_id_foreign` FOREIGN KEY (`office_location_id`) REFERENCES `office_locations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `users_supervisor_id_foreign` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `users_work_schedule_id_foreign` FOREIGN KEY (`work_schedule_id`) REFERENCES `work_schedules` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Administrator','admin@example.com',NULL,NULL,NULL,'$2y$12$8qiOnQWzu5.CtkrOP5wLCOea2fhu8QEe9dI8VaA.S7fFmNEX1M.qm','admin','ADM-001',3,1,'Administrator Sistem','aktif','2022-01-10',12,NULL,NULL,NULL,NULL,'qIF6eM2FDnaD4o9tqfpRHGgONz7BmWYjZ2nQua4Yxl0eOTzONQEAYvOh5b43',1,'2026-12-08 08:47:28','2026-12-08 10:20:10',NULL),(2,NULL,'Budi Santoso','karyawan@example.com',NULL,NULL,NULL,'$2y$12$hVI/9zsOXSxOWnpTRnT0kek3L5rP/o3cHrwNBipRs6Z6V2a/pwP2C','karyawan','EMP-006',4,1,'Pengembang Perangkat Lunak','aktif','2022-03-19',6,NULL,NULL,NULL,NULL,'nCIQKUoSNzzVfhLhugX729LPhYZfMPnqkTRPG778mH4ShyEtgZMaU7b7ZpXg',1,'2026-12-08 08:47:29','2026-12-08 10:20:11',NULL),(3,NULL,'Sarah Chen','sarah.chen@example.com',NULL,NULL,NULL,'$2y$12$aaEztQsSbv5aA1xmBMx/AOabHhB1FGPPlLomr/s7OKCCPs0RNs47G','karyawan','EMP-001',1,1,'Staf Operasional','aktif','2023-04-10',10,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:29','2026-12-08 10:20:11',NULL),(4,NULL,'Marcus Webb','marcus.webb@example.com',NULL,NULL,NULL,'$2y$12$M/2Ok5Xri9HIgcv9GQ.kb./c.jgQ720l/TGXYQ6a5qwUBX7WmslPq','karyawan','EMP-002',2,1,'Analis Keuangan','aktif','2022-11-02',9,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:30','2026-12-08 10:20:12',NULL),(5,NULL,'Elena Rodriguez','elena.rodriguez@example.com',NULL,NULL,NULL,'$2y$12$y/yP5X5I8l.QsiImJR8q/eUmvcsQq0BMSXrkMe6O252f1ph8AFBlC','karyawan','EMP-003',3,1,'Manajer SDM','aktif','2021-06-14',8,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:30','2026-12-08 10:20:12',NULL),(6,NULL,'James Okonkwo','james.okonkwo@example.com',NULL,NULL,NULL,'$2y$12$awcNKgD99sRiIIYVoG/m2OBVDSa3GuHq/XZUNoDlD9yQ/6AHKKcLC','karyawan','EMP-004',1,1,'Koordinator Shift','aktif','2024-01-22',11,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:31','2026-12-08 10:20:12',NULL),(7,NULL,'Yuki Tanaka','yuki.tanaka@example.com',NULL,NULL,NULL,'$2y$12$cgc3yKkxer8P2czeyTNmt.BZBStcsjzItEtRj.uls9OTniUOK7M96','karyawan','EMP-005',4,1,'Teknisi Jaringan','aktif','2023-09-05',12,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:31','2026-12-08 10:20:13',NULL),(8,NULL,'Ayu Lestari','ayu.lestari@example.com',NULL,NULL,NULL,'$2y$12$tI0UYAwFScwnoxkEavTvneS7PKp.scsvCiu.sk2vfnLXwxZO.tXLO','karyawan','EMP-007',2,1,'Staf Akuntansi','aktif','2024-07-08',12,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:31','2026-12-08 10:20:13',NULL),(9,NULL,'Dimas Prasetyo','dimas.prasetyo@example.com',NULL,NULL,NULL,'$2y$12$DQ9g2p2uSdY.oj4oTWOOC.2YIjW/2uhK1ZQfTMkFH1z9GH.S5Licq','karyawan','EMP-008',1,1,'Staf Operasional','aktif','2025-02-17',12,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:32','2026-12-08 10:20:13',NULL),(10,NULL,'Rina Wulandari','rina.wulandari@example.com',NULL,NULL,NULL,'$2y$12$QuVdHrMTB0shUremvQaRDuItPjOJJu7Oa66jDUlRIySHhxHJ4xTai','karyawan','EMP-009',3,1,'Staf Rekrutmen','aktif','2023-12-04',10,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:32','2026-12-08 10:20:14',NULL),(11,NULL,'Andre Wijaya','andre.wijaya@example.com',NULL,NULL,NULL,'$2y$12$o/SLu.NGwY/.WgyYF.g5b.dR8zCl8uIdfw1lIZzXUxIQQvZoDcAam','karyawan','EMP-010',4,1,'Administrator Sistem','nonaktif','2024-10-01',5,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 08:47:33','2026-12-08 10:20:14',NULL),(12,NULL,'Admin Demo','admindemo@wahyupuji.com',NULL,NULL,NULL,'$2y$12$ZXS3wCQRYW3diAEokeOp6e63hTFgtnf971IWaVFBjqr6WGL3DtOaa','admin','ADM-002',3,1,'Administrator Sistem','aktif','2024-01-01',12,NULL,NULL,NULL,NULL,'e4PbqNi0v1dL4UoIYOyxMW4kZAXAQPdxbiVRvIPjZQIDXwqjAWwubGtj1JJg',1,'2026-12-08 10:20:10','2026-12-08 10:20:10',NULL),(13,NULL,'Wahyu Puji Sasongko','karyawan@wahyupuji.com',NULL,NULL,NULL,'$2y$12$M5KjLaaSH1vgRU4FHSNsr.bnGMAEAQ94E10GiQJ7vLxZOScufwPgW','karyawan','EMP-000',4,1,'Full Stack Developer','aktif','2024-01-01',12,NULL,NULL,NULL,NULL,NULL,1,'2026-12-08 10:20:11','2026-12-08 10:20:11',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `work_schedules`
--

DROP TABLE IF EXISTS `work_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_schedules` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `office_id` bigint unsigned DEFAULT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `check_in_time` time NOT NULL,
  `check_out_time` time NOT NULL,
  `grace_minutes` smallint unsigned NOT NULL DEFAULT '15',
  `work_days` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '1,2,3,4,5',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `work_schedules_code_unique` (`code`),
  KEY `work_schedules_office_id_foreign` (`office_id`),
  CONSTRAINT `work_schedules_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_schedules`
--

LOCK TABLES `work_schedules` WRITE;
/*!40000 ALTER TABLE `work_schedules` DISABLE KEYS */;
/*!40000 ALTER TABLE `work_schedules` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'absenlaravel'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09  7:47:18
