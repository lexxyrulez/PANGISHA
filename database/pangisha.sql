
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
DROP TABLE IF EXISTS `expenses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `expenses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `property_id` bigint unsigned NOT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `category` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int unsigned NOT NULL,
  `spent_on` date NOT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `expenses_user_id_foreign` (`user_id`),
  KEY `expenses_property_id_foreign` (`property_id`),
  KEY `expenses_unit_id_foreign` (`unit_id`),
  KEY `expenses_spent_on_index` (`spent_on`),
  CONSTRAINT `expenses_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `expenses_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL,
  CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `maintenance_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `maintenance_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `property_id` bigint unsigned NOT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reported_on` date NOT NULL,
  `done_on` date DEFAULT NULL,
  `cost` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `maintenance_jobs_user_id_foreign` (`user_id`),
  KEY `maintenance_jobs_property_id_foreign` (`property_id`),
  KEY `maintenance_jobs_unit_id_foreign` (`unit_id`),
  CONSTRAINT `maintenance_jobs_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `maintenance_jobs_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE SET NULL,
  CONSTRAINT `maintenance_jobs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `tenant_id` bigint unsigned NOT NULL,
  `amount` int unsigned NOT NULL,
  `months` tinyint unsigned NOT NULL,
  `paid_on` date NOT NULL,
  `method` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reference` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_user_id_foreign` (`user_id`),
  KEY `payments_tenant_id_foreign` (`tenant_id`),
  KEY `payments_paid_on_index` (`paid_on`),
  CONSTRAINT `payments_tenant_id_foreign` FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `photos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `property_id` bigint unsigned NOT NULL,
  `unit_id` bigint unsigned DEFAULT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `photos_property_id_foreign` (`property_id`),
  KEY `photos_unit_id_foreign` (`unit_id`),
  CONSTRAINT `photos_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE,
  CONSTRAINT `photos_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `properties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `properties` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `region` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `district` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ward` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `street` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `landmark` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `properties_user_id_foreign` (`user_id`),
  KEY `properties_region_index` (`region`),
  KEY `properties_district_index` (`district`),
  CONSTRAINT `properties_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `tenants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tenants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `unit_id` bigint unsigned NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_number` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `starts_on` date NOT NULL,
  `ended_on` date DEFAULT NULL,
  `rent_amount` int unsigned NOT NULL,
  `deposit` int unsigned NOT NULL DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `tenants_user_id_foreign` (`user_id`),
  KEY `tenants_unit_id_foreign` (`unit_id`),
  CONSTRAINT `tenants_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE CASCADE,
  CONSTRAINT `tenants_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `units`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `units` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `property_id` bigint unsigned NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bedrooms` tinyint unsigned NOT NULL DEFAULT '1',
  `rent_amount` int unsigned NOT NULL,
  `months_upfront` tinyint unsigned NOT NULL DEFAULT '1',
  `features` json DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_listed` tinyint(1) NOT NULL DEFAULT '1',
  `views` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `units_property_id_foreign` (`property_id`),
  CONSTRAINT `units_property_id_foreign` FOREIGN KEY (`property_id`) REFERENCES `properties` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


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

LOCK TABLES `expenses` WRITE;
/*!40000 ALTER TABLE `expenses` DISABLE KEYS */;
INSERT INTO `expenses` VALUES (1,1,1,NULL,'water','Bili ya DAWASA',45000,'2026-02-10',NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(2,1,1,NULL,'security','Mlinzi wa usiku',120000,'2026-03-10',NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(3,1,1,NULL,'cleaning','Taka',10000,'2026-04-10',NULL,'2026-12-20 11:26:22','2026-12-20 11:26:22'),(4,1,1,NULL,'tax','Kodi ya majengo (TRA)',50000,'2026-05-10',NULL,'2026-12-20 11:26:22','2026-12-20 11:26:22'),(5,1,2,NULL,'security','Kampuni ya ulinzi',250000,'2026-06-10',NULL,'2026-12-20 11:26:22','2026-12-20 11:26:22'),(6,1,2,NULL,'electricity','Umeme wa taa za nje',35000,'2026-07-10',NULL,'2026-12-20 11:26:22','2026-12-20 11:26:22'),(7,1,3,NULL,'agent','Dalali kwa Duka 1',300000,'2026-01-10',NULL,'2026-12-20 11:26:22','2026-12-20 11:26:22'),(8,1,3,NULL,'tax','Kodi ya ardhi',180000,'2026-08-10',NULL,'2026-12-20 11:26:22','2026-12-20 11:26:22');
/*!40000 ALTER TABLE `expenses` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `maintenance_jobs` WRITE;
/*!40000 ALTER TABLE `maintenance_jobs` DISABLE KEYS */;
INSERT INTO `maintenance_jobs` VALUES (1,1,1,2,'Bomba la maji linavuja','Fundi Ally amesema atakuja Jumamosi.','pending','2026-12-18',NULL,NULL,'2026-12-20 11:26:22','2026-12-20 11:26:22'),(2,1,1,NULL,'Kupaka rangi geti',NULL,'in_progress','2026-12-10',NULL,90000,'2026-12-20 11:26:23','2026-12-20 11:26:23'),(3,1,2,5,'Kubadilisha soketi za umeme',NULL,'done','2026-10-20','2026-10-23',65000,'2026-12-20 11:26:23','2026-12-20 11:26:23'),(4,1,3,7,'Kutengeneza shata (roller door)',NULL,'done','2026-08-20','2026-08-21',150000,'2026-12-20 11:26:23','2026-12-20 11:26:23');
/*!40000 ALTER TABLE `maintenance_jobs` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_21_000001_create_rental_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,1,900000,6,'2026-10-20','cash',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(2,1,2,450000,3,'2026-08-10','mixx',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(3,1,3,480000,6,'2026-03-27','airtel',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(4,1,3,240000,3,'2026-09-27','bank',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(5,1,4,5400000,12,'2026-07-20','bank',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(6,1,5,3600000,6,'2026-01-20','mpesa',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(7,1,5,3600000,6,'2026-07-20','cash',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `photos` WRITE;
/*!40000 ALTER TABLE `photos` DISABLE KEYS */;
/*!40000 ALTER TABLE `photos` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `properties` WRITE;
/*!40000 ALTER TABLE `properties` DISABLE KEYS */;
INSERT INTO `properties` VALUES (1,1,'Nyumba ya Sinza','rooms','Dar es Salaam','Ubungo','Sinza','Kumekucha','Karibu na kituo cha daladala Kumekucha','Nyumba tulivu yenye fensi na geti. Maji kila siku, LUKU ya kila mpangaji.\nQuiet compound with a fence and gate. Water every day, own LUKU meter for each tenant.','2026-12-20 11:26:20','2026-12-20 11:26:20'),(2,1,'Mbezi Beach Apartments','apartments','Dar es Salaam','Kinondoni','Mbezi Juu','Goba Road','Nyuma ya Shoppers Plaza','Apartments za kisasa, parking na mlinzi saa 24. Modern apartments with parking and a 24-hour guard.','2026-12-20 11:26:20','2026-12-20 11:26:20'),(3,1,'Maduka ya Kariakoo','commercial','Dar es Salaam','Ilala','Kariakoo','Mtaa wa Congo',NULL,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(4,2,'Nyumba ya Njiro','house','Arusha','Arusha Jiji','Njiro','Block D','Karibu na PPF Njiro','Nyumba nzima yenye bustani, vyumba 3 vya kulala, master 1. Whole house with a garden, 3 bedrooms, 1 self-contained.','2026-12-20 11:26:23','2026-12-20 11:26:23'),(5,2,'Vyumba vya Ilemela','rooms','Mwanza','Ilemela','Buswelu',NULL,'Dakika 5 kutoka barabara kuu',NULL,'2026-12-20 11:26:24','2026-12-20 11:26:24'),(6,2,'Ofisi za Area D','office','Dodoma','Dodoma Jiji','Area D','Mtaa wa Uhindini',NULL,NULL,'2026-12-20 11:26:24','2026-12-20 11:26:24'),(7,2,'Nyumba ya Forest','house','Mbeya','Mbeya Jiji','Forest',NULL,NULL,NULL,'2026-12-20 11:26:24','2026-12-20 11:26:24');
/*!40000 ALTER TABLE `properties` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `tenants` WRITE;
/*!40000 ALTER TABLE `tenants` DISABLE KEYS */;
INSERT INTO `tenants` VALUES (1,1,1,'Juma Hamisi','0713000111',NULL,'Fundi umeme','2026-10-20',NULL,150000,150000,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(2,1,2,'Rehema Said','0754000222',NULL,'Mama lishe','2026-08-10',NULL,150000,150000,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(3,1,3,'Baraka Mollel','0688000333',NULL,'Mwanafunzi (UDSM)','2026-03-27',NULL,80000,80000,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(4,1,5,'Dkt. Anna Mushi','0715000444',NULL,'Daktari','2026-07-20',NULL,450000,450000,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(5,1,7,'Salim Electronics','0777000555',NULL,'Duka la simu','2026-01-20',NULL,600000,600000,NULL,'2026-12-20 11:26:21','2026-12-20 11:26:21');
/*!40000 ALTER TABLE `tenants` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `units` WRITE;
/*!40000 ALTER TABLE `units` DISABLE KEYS */;
INSERT INTO `units` VALUES (1,1,'Chumba 1','master',1,150000,6,'[\"water\", \"luku\", \"fence\", \"tiles\"]',NULL,1,0,'2026-12-20 11:26:20','2026-12-20 11:26:20'),(2,1,'Chumba 2','master',1,150000,6,'[\"water\", \"luku\", \"fence\", \"tiles\"]',NULL,1,0,'2026-12-20 11:26:20','2026-12-20 11:26:20'),(3,1,'Chumba 3','room',1,80000,6,'[\"water\", \"fence\"]',NULL,1,0,'2026-12-20 11:26:20','2026-12-20 11:26:20'),(4,1,'Chumba 4','master',1,160000,6,'[\"water\", \"luku\", \"fence\", \"tiles\", \"kitchen\"]','Chumba kikubwa cha master chenye jiko dogo. Big self-contained room with a small kitchen.',1,0,'2026-12-20 11:26:20','2026-12-20 11:26:20'),(5,2,'Apartment A1','apartment',2,450000,12,'[\"water\", \"luku\", \"parking\", \"security\", \"tiles\", \"kitchen\", \"tarmac\"]',NULL,1,0,'2026-12-20 11:26:20','2026-12-20 11:26:20'),(6,2,'Apartment A2','apartment',2,500000,12,'[\"water\", \"luku\", \"parking\", \"security\", \"tiles\", \"kitchen\", \"tarmac\", \"ac\"]','Vyumba 2 vya kulala, sebule, jiko na choo ndani. 2 bedrooms, sitting room, kitchen and an indoor toilet.',1,0,'2026-12-20 11:26:20','2026-12-20 11:26:20'),(7,3,'Duka 1','shop',0,600000,6,'[\"security\", \"tarmac\"]',NULL,1,0,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(8,3,'Duka 2','shop',0,550000,6,'[\"security\", \"tarmac\"]','Fremu nzuri barabarani. Shop frame facing the main street.',1,0,'2026-12-20 11:26:21','2026-12-20 11:26:21'),(9,4,'Nyumba nzima','house',3,700000,6,'[\"water\", \"luku\", \"parking\", \"fence\", \"tiles\", \"kitchen\", \"garden\"]',NULL,1,0,'2026-12-20 11:26:24','2026-12-20 11:26:24'),(10,5,'Chumba A','room',1,50000,3,'[\"water\", \"fence\"]',NULL,1,0,'2026-12-20 11:26:24','2026-12-20 11:26:24'),(11,5,'Chumba B','master',1,90000,3,'[\"water\", \"luku\", \"fence\", \"tiles\"]',NULL,1,0,'2026-12-20 11:26:24','2026-12-20 11:26:24'),(12,6,'Ofisi 1','office',0,400000,6,'[\"water\", \"luku\", \"parking\", \"internet\", \"ac\", \"tarmac\"]',NULL,1,0,'2026-12-20 11:26:24','2026-12-20 11:26:24'),(13,7,'Nyumba ndogo','house',2,250000,6,'[\"water\", \"luku\", \"fence\", \"garden\"]',NULL,1,0,'2026-12-20 11:26:24','2026-12-20 11:26:24');
/*!40000 ALTER TABLE `units` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Mama Neema','0700000001','0700000001',NULL,NULL,'$2y$12$TyeMH0Zg3NxnuuOnefFcPu2u.1PrgKqrX9.qi9R6bMWTbR3WP2vOO','f3cTbDZkUHTPYWPgTCk5UXlewFTMzhxPjQQLYIE3ybtIc7MWwVczBtrHLJ2E','2026-12-20 11:26:20','2026-12-20 11:26:20'),(2,'Mzee Kisanga','0700000002',NULL,NULL,NULL,'$2y$12$GVRKbkTCB5nWEQdT9IBmnu1AC/pmR7sf/6MXyn0S8P9L/kwGRrg0q',NULL,'2026-12-20 11:26:23','2026-12-20 11:26:23');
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

