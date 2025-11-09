CREATE DATABASE  IF NOT EXISTS `capivara` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `capivara`;
-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: capivara
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.27-MariaDB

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
-- Table structure for table `avaliacoes`
--

DROP TABLE IF EXISTS `avaliacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `avaliacoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `avaliador_id` varchar(11) DEFAULT NULL,
  `avaliado_id` varchar(11) DEFAULT NULL,
  `estrelas` int(11) DEFAULT NULL CHECK (`estrelas` >= 1 and `estrelas` <= 5),
  `comentario` text DEFAULT NULL,
  `data_avaliacao` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `avaliador_id` (`avaliador_id`),
  KEY `avaliado_id` (`avaliado_id`),
  CONSTRAINT `avaliacoes_ibfk_1` FOREIGN KEY (`avaliador_id`) REFERENCES `usuarios` (`cpf`),
  CONSTRAINT `avaliacoes_ibfk_2` FOREIGN KEY (`avaliado_id`) REFERENCES `usuarios` (`cpf`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `avaliacoes`
--

LOCK TABLES `avaliacoes` WRITE;
/*!40000 ALTER TABLE `avaliacoes` DISABLE KEYS */;
INSERT INTO `avaliacoes` VALUES (13,'44752506840','51546615830',5,'muito bom','2024-11-15 04:30:10');
/*!40000 ALTER TABLE `avaliacoes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `livros`
--

DROP TABLE IF EXISTS `livros`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `livros` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` varchar(12) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `titulo` varchar(255) NOT NULL,
  `autor` varchar(255) NOT NULL,
  `descricao` text NOT NULL,
  `genero` varchar(45) NOT NULL,
  `objetivo` varchar(10) NOT NULL,
  `data_postagem` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `livros_ibfk_1` (`usuario_id`),
  CONSTRAINT `livros_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`CPF`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `livros`
--

LOCK TABLES `livros` WRITE;
/*!40000 ALTER TABLE `livros` DISABLE KEYS */;
INSERT INTO `livros` VALUES (26,'44752506840','uploads/66f8418f30f8d-moby dick.jpg','Moby Dick','Herman Melville','conta a história do capitão Ahab e sua busca obsessiva pela baleia Moby Dick. Ahab não tem uma perna, e a responsável por isso é essa temível baleia-branca. O capitão só tem um objetivo na vida: matar a baleia Moby Dick. Livro antigo mas em bom estado.','Ficção, aventura','Emprestimo','2024-09-28 17:49:03'),(28,'44752506840','uploads/670335d292828-reri potti.jpg','Harry Potter e a Pedra Filosofal','J.K. Rolling','Às vésperas de completar 11 anos, o garoto começa a receber misteriosas cartas, entregues por corujas, informando que ele foi aceito na Escola de Bruxaria de Hogwarts. Surpreso por constatar sua natureza de bruxo, Harry descobre ser famoso naquele universo mágico, já que derrotou, ainda bebê, o temível Lord Voldemort. Livro semi-novo, lido uma vez.','Fantasia, Ficção','Troca','2024-10-07 01:13:54'),(38,'51546615830','uploads/6703e12f57afe-box anais.jpg','box senhor dos aneis','j.r.r. Tolkien','\"O Senhor dos Anéis\" narra a jornada de Frodo Bolseiro para destruir o Um Anel, que ameaça a Terra-média. Com a ajuda de amigos da Sociedade do Anel, ele enfrenta Sauron e seus servos. A saga explora amizade, coragem e sacrifício, culminando na destruição do anel e na derrota de Sauron. Livros em ótimas condições, aceito empréstimo apenas por outro box.','fantasia, ação e aventura, suspense','Emprestimo','2024-10-07 13:25:03');
/*!40000 ALTER TABLE `livros` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `cpf` varchar(12) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `endereco` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `senha` varchar(60) NOT NULL,
  PRIMARY KEY (`cpf`),
  UNIQUE KEY `Email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES ('44752506840','Gustavo Costa Bazan','MOGI MIRIM','gustavocostabazan2402@gmail.com','$2y$10$JDMWFwaZIkb/XEgrCqO51.3yD58VaHUu2rZEsMeT92HQ1H1exO1fu'),('51546615830','Arthur Maia Azevedo','Mogi Guaçu','arthur.maia.azevedo@gmail.com','$2y$10$aYnE.WFhyp6vLP6jQR7bI.qZto.dQ7EfvWYnvpkGyc.8bz8hCHH1K');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-11-18  1:15:34
