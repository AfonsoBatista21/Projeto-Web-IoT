-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: ecogym
-- ------------------------------------------------------
-- Server version	8.4.13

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
-- Current Database: `ecogym`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `ecogym` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `ecogym`;

--
-- Table structure for table `cartoes`
--

DROP TABLE IF EXISTS `cartoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cartoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uid_nfc` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `idutilizador` int NOT NULL,
  `estado` enum('ativo','bloqueado','perdido') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `data_emissao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uid_nfc` (`uid_nfc`),
  KEY `idutilizador` (`idutilizador`),
  CONSTRAINT `cartoes_ibfk_1` FOREIGN KEY (`idutilizador`) REFERENCES `utilizadores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cartoes`
--

LOCK TABLES `cartoes` WRITE;
/*!40000 ALTER TABLE `cartoes` DISABLE KEYS */;
INSERT INTO `cartoes` VALUES (1,'711EB317',1,'ativo','2026-12-05 18:04:05'),(2,'921E0F06',2,'ativo','2026-12-05 18:10:10');
/*!40000 ALTER TABLE `cartoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leitores`
--

DROP TABLE IF EXISTS `leitores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leitores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `localizacao` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `api_key` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_key` (`api_key`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leitores`
--

LOCK TABLES `leitores` WRITE;
/*!40000 ALTER TABLE `leitores` DISABLE KEYS */;
INSERT INTO `leitores` VALUES (1,'ESP32_001','Entrada principal','temporary-esp32-key-001','ativo');
/*!40000 ALTER TABLE `leitores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pagamentos`
--

DROP TABLE IF EXISTS `pagamentos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pagamentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idsessao` int NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `metodo` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` enum('pendente','pago','falhado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pendente',
  `data_hora` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idsessao` (`idsessao`),
  CONSTRAINT `pagamentos_ibfk_1` FOREIGN KEY (`idsessao`) REFERENCES `sessoes` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pagamentos`
--

LOCK TABLES `pagamentos` WRITE;
/*!40000 ALTER TABLE `pagamentos` DISABLE KEYS */;
INSERT INTO `pagamentos` VALUES (1,1,0.60,NULL,'pendente','2026-12-05 18:19:16'),(2,2,0.60,NULL,'pendente','2026-12-05 18:27:44'),(3,3,0.60,NULL,'pendente','2026-12-05 18:31:17'),(4,4,0.60,NULL,'pendente','2026-12-05 18:36:17'),(5,6,0.60,NULL,'pendente','2026-12-05 18:37:37'),(6,7,0.60,NULL,'pendente','2026-12-05 18:37:50'),(7,5,0.60,NULL,'pendente','2026-12-05 18:37:55'),(8,8,0.60,NULL,'pendente','2026-12-05 18:38:09'),(9,9,0.60,NULL,'pendente','2026-12-05 18:38:11'),(10,10,0.60,NULL,'pendente','2026-12-05 18:38:16'),(11,11,0.60,NULL,'pendente','2026-12-05 18:38:30'),(12,12,0.60,NULL,'pendente','2026-12-05 18:38:40'),(13,13,0.60,NULL,'pendente','2026-12-05 18:38:46'),(14,14,0.60,NULL,'pendente','2026-12-05 18:38:52'),(15,15,0.60,NULL,'pendente','2026-12-05 18:46:07');
/*!40000 ALTER TABLE `pagamentos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessoes`
--

DROP TABLE IF EXISTS `sessoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `idcartao` int NOT NULL,
  `idutilizador` int NOT NULL,
  `idtarifa` int NOT NULL,
  `idleitorentrada` int DEFAULT NULL,
  `idleitorsaida` int DEFAULT NULL,
  `hora_entrada` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `hora_saida` datetime DEFAULT NULL,
  `duracao_min` int DEFAULT NULL,
  `valor_cobrado` decimal(10,2) DEFAULT NULL,
  `estado` enum('aberta','fechada','anulada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aberta',
  `cartao_sessao_aberta` int GENERATED ALWAYS AS (if((`estado` = _utf8mb4'aberta'),`idcartao`,NULL)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cartao_sessao_aberta` (`cartao_sessao_aberta`),
  KEY `idcartao` (`idcartao`),
  KEY `idutilizador` (`idutilizador`),
  KEY `idtarifa` (`idtarifa`),
  KEY `idleitorentrada` (`idleitorentrada`),
  KEY `idleitorsaida` (`idleitorsaida`),
  CONSTRAINT `sessoes_ibfk_1` FOREIGN KEY (`idcartao`) REFERENCES `cartoes` (`id`),
  CONSTRAINT `sessoes_ibfk_2` FOREIGN KEY (`idutilizador`) REFERENCES `utilizadores` (`id`),
  CONSTRAINT `sessoes_ibfk_3` FOREIGN KEY (`idtarifa`) REFERENCES `tarifas` (`id`),
  CONSTRAINT `sessoes_ibfk_4` FOREIGN KEY (`idleitorentrada`) REFERENCES `leitores` (`id`),
  CONSTRAINT `sessoes_ibfk_5` FOREIGN KEY (`idleitorsaida`) REFERENCES `leitores` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessoes`
--

LOCK TABLES `sessoes` WRITE;
/*!40000 ALTER TABLE `sessoes` DISABLE KEYS */;
INSERT INTO `sessoes` (`id`, `idcartao`, `idutilizador`, `idtarifa`, `idleitorentrada`, `idleitorsaida`, `hora_entrada`, `hora_saida`, `duracao_min`, `valor_cobrado`, `estado`) VALUES (1,1,1,1,1,1,'2026-12-05 18:16:11','2026-12-05 18:19:16',4,0.60,'fechada'),(2,2,2,1,1,1,'2026-12-05 18:17:43','2026-12-05 18:27:44',11,0.60,'fechada'),(3,1,1,1,1,1,'2026-12-05 18:27:09','2026-12-05 18:31:17',5,0.60,'fechada'),(4,1,1,1,1,1,'2026-12-05 18:36:11','2026-12-05 18:36:17',1,0.60,'fechada'),(5,1,1,1,1,1,'2026-12-05 18:36:22','2026-12-05 18:37:55',2,0.60,'fechada'),(6,2,2,1,1,1,'2026-12-05 18:37:31','2026-12-05 18:37:37',1,0.60,'fechada'),(7,2,2,1,1,1,'2026-12-05 18:37:46','2026-12-05 18:37:50',1,0.60,'fechada'),(8,1,1,1,1,1,'2026-12-05 18:38:01','2026-12-05 18:38:09',1,0.60,'fechada'),(9,2,2,1,1,1,'2026-12-05 18:38:06','2026-12-05 18:38:11',1,0.60,'fechada'),(10,1,1,1,1,1,'2026-12-05 18:38:14','2026-12-05 18:38:16',1,0.60,'fechada'),(11,1,1,1,1,1,'2026-12-05 18:38:24','2026-12-05 18:38:30',1,0.60,'fechada'),(12,2,2,1,1,1,'2026-12-05 18:38:35','2026-12-05 18:38:40',1,0.60,'fechada'),(13,2,2,1,1,1,'2026-12-05 18:38:43','2026-12-05 18:38:46',1,0.60,'fechada'),(14,1,1,1,1,1,'2026-12-05 18:38:49','2026-12-05 18:38:52',1,0.60,'fechada'),(15,1,1,1,1,1,'2026-12-05 18:46:05','2026-12-05 18:46:07',1,0.60,'fechada');
/*!40000 ALTER TABLE `sessoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tarifas`
--

DROP TABLE IF EXISTS `tarifas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tarifas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `preco_bloco` decimal(10,4) NOT NULL,
  `duracao_bloco_min` int NOT NULL,
  `ativa` tinyint(1) NOT NULL DEFAULT '1',
  `data_inicio` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tarifas`
--

LOCK TABLES `tarifas` WRITE;
/*!40000 ALTER TABLE `tarifas` DISABLE KEYS */;
INSERT INTO `tarifas` VALUES (1,'Normal',0.6000,15,1,'2026-01-01');
/*!40000 ALTER TABLE `tarifas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `utilizadores`
--

DROP TABLE IF EXISTS `utilizadores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `utilizadores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telemovel` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `papel` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cliente',
  `estado` enum('ativo','inativo') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ativo',
  `data_registo` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `utilizadores`
--

LOCK TABLES `utilizadores` WRITE;
/*!40000 ALTER TABLE `utilizadores` DISABLE KEYS */;
INSERT INTO `utilizadores` VALUES (1,'Utilizador Teste','teste@ecogym.local','$2y$10$tflEJTfyXQl2VHPEQMBq1u1sVGC39kEu5dBfOdE5aVT4Nd52E6JnO',NULL,'cliente','ativo','2026-12-05 18:03:25'),(2,'Utilizador Teste 2','teste2@ecogym.local','$2y$10$b1U2dd7uQR6OnelQY0bvHen4dybeB0nl/GATE2nptrPXatyR3sQ7u',NULL,'cliente','ativo','2026-12-05 18:09:43');
/*!40000 ALTER TABLE `utilizadores` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-06 16:38:58
