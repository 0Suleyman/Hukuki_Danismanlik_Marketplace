-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: hukuk_danismanlik
-- ------------------------------------------------------
-- Server version	8.0.46

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `avukatlar`
--

DROP TABLE IF EXISTS `avukatlar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `avukatlar` (
  `avukat_id` int NOT NULL AUTO_INCREMENT,
  `avukat_ad` varchar(64) NOT NULL,
  `avukat_soyad` varchar(64) NOT NULL,
  `avukat_tel` varchar(25) NOT NULL,
  `avukat_mail` varchar(250) NOT NULL,
  `avukat_baro_no` varchar(50) NOT NULL,
  `avukat_alani` varchar(250) NOT NULL,
  `avukat_sifre` varchar(64) NOT NULL,
  `avukat_sehir` varchar(64) NOT NULL,
  `avukat_iban` varchar(64) NOT NULL,
  PRIMARY KEY (`avukat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `avukatlar`
--

LOCK TABLES `avukatlar` WRITE;
/*!40000 ALTER TABLE `avukatlar` DISABLE KEYS */;
INSERT INTO `avukatlar` VALUES (1,'Ali','Bülbül','05489562156','ali@gmail.com','12345','Ceza Hukuku','1597532','Ankara','TR213156313156'),(2,'Selim','Kartal','05455492123','selim@gmail.com','45615','Aile Hukuku','15975321','İstanbul','TR215664131656465');
/*!40000 ALTER TABLE `avukatlar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gorusmeler`
--

DROP TABLE IF EXISTS `gorusmeler`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gorusmeler` (
  `gorusme_id` varchar(64) NOT NULL,
  `kullanici_id` varchar(64) NOT NULL,
  `avukat_id` int NOT NULL,
  `gorusme_tarih` datetime NOT NULL,
  PRIMARY KEY (`gorusme_id`),
  KEY `kullanici_id` (`kullanici_id`),
  KEY `avukat_id` (`avukat_id`),
  CONSTRAINT `gorusmeler_ibfk_1` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`kullanici_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `gorusmeler_ibfk_2` FOREIGN KEY (`avukat_id`) REFERENCES `avukatlar` (`avukat_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gorusmeler`
--

LOCK TABLES `gorusmeler` WRITE;
/*!40000 ALTER TABLE `gorusmeler` DISABLE KEYS */;
/*!40000 ALTER TABLE `gorusmeler` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kullanicilar`
--

DROP TABLE IF EXISTS `kullanicilar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kullanicilar` (
  `kullanici_id` varchar(64) NOT NULL,
  `kullanici_ad` varchar(64) NOT NULL,
  `kullanici_soyad` varchar(64) NOT NULL,
  `kullanici_tel` varchar(25) NOT NULL,
  `kullanici_mail` varchar(250) NOT NULL,
  `kullanici_sifre` varchar(250) NOT NULL,
  PRIMARY KEY (`kullanici_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kullanicilar`
--

LOCK TABLES `kullanicilar` WRITE;
/*!40000 ALTER TABLE `kullanicilar` DISABLE KEYS */;
INSERT INTO `kullanicilar` VALUES ('K6a0f21b56c70f','Süleyman ','Bülbül','05489562156','sulos@gmail.com','159753'),('K6a0f914191242','Selim','Kartal','5453044956','selim@gmail.com','159756'),('usr-001','Ahmet','Yılmaz','05551234567','ahmet.yilmaz@email.com','sifre1234');
/*!40000 ALTER TABLE `kullanicilar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `odemeler`
--

DROP TABLE IF EXISTS `odemeler`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `odemeler` (
  `odeme_id` varchar(64) NOT NULL,
  `kullanici_id` varchar(64) NOT NULL,
  `avukat_id` int NOT NULL,
  `odeme_tarihi` datetime NOT NULL,
  `odeme_tutari` float NOT NULL,
  `odeme_turu` varchar(25) NOT NULL,
  `odeme_aciklama` varchar(250) NOT NULL,
  PRIMARY KEY (`odeme_id`),
  KEY `kullanici_id` (`kullanici_id`),
  KEY `avukat_id` (`avukat_id`),
  CONSTRAINT `odemeler_ibfk_1` FOREIGN KEY (`kullanici_id`) REFERENCES `kullanicilar` (`kullanici_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `odemeler_ibfk_2` FOREIGN KEY (`avukat_id`) REFERENCES `avukatlar` (`avukat_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `odemeler`
--

LOCK TABLES `odemeler` WRITE;
/*!40000 ALTER TABLE `odemeler` DISABLE KEYS */;
/*!40000 ALTER TABLE `odemeler` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-22 17:11:02
