-- MySQL dump 10.13  Distrib 8.0.45, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: cars
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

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
-- Table structure for table `car`
--

DROP TABLE IF EXISTS `car`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `car` (
  `vin_number` varchar(17) NOT NULL,
  `year` int(11) DEFAULT NULL,
  `model` varchar(100) NOT NULL,
  `price` decimal(10,0) DEFAULT NULL,
  `color` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`vin_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car`
--

LOCK TABLES `car` WRITE;
/*!40000 ALTER TABLE `car` DISABLE KEYS */;
INSERT INTO `car` VALUES ('ABC12345678901234',2023,'Tesla Model 3',35000,'Білий'),('AUDI7778889991112',2021,'Audi A6',42000,'Сірий'),('FORD1122334455667',2020,'Ford Mustang',28000,'Червоний'),('HYUN5544332211009',2020,'Hyundai Tucson',24000,'Помаранчевий'),('KIA00998877665544',2023,'Kia Sportage',27500,'Зелений'),('MAZD6677882233110',2022,'Mazda CX-5',31000,'Темно-синій'),('MERC4433221100998',2022,'Mercedes E-Class',58000,'Сріблястий'),('RENA0011223344556',2022,'Renault Megane',19500,'Жовтий'),('TOYO5566778899001',2023,'Toyota RAV4',32000,'Синій'),('VOLV1122998833445',2021,'Volvo XC90',55000,'Коричневий'),('XYZ98765432109876',2022,'BMW X5',65000,'Чорний');
/*!40000 ALTER TABLE `car` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `customer_id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'Олексій','Сидоренко','+380931234567','oleksii@email.ua'),(2,'Олена','Ковальчук','+380959876543','olena@email.ua'),(3,'Максим','Павленко','+380671001010','max@test.com'),(4,'Тетяна','Лисенко','+380502002020','tanya@test.com'),(5,'Ігор','Руденко','+380633003030','igor@test.com'),(6,'Вікторія','Савченко','+380954004040','vika@test.com'),(7,'Артем','Козак','+380675005050','artem@test.com'),(8,'Яна','Василенко','+380506006060','yana@test.com'),(9,'Денис','Олійник','+380637007070','den@test.com'),(10,'Світлана','Гончар','+380958008080','sveta@test.com'),(11,'Роман','Харченко','+380679009090','roman@test.com');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `managers`
--

DROP TABLE IF EXISTS `managers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `managers` (
  `employee_id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `position` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`employee_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `managers`
--

LOCK TABLES `managers` WRITE;
/*!40000 ALTER TABLE `managers` DISABLE KEYS */;
INSERT INTO `managers` VALUES (1,'Іван Іваненко','Старший менеджер','+380501112233'),(2,'Марина Петренко','Консультант','+380674445566'),(3,'Сергій Бондар','Менеджер з продажу','+380631111111'),(4,'Анна Шевченко','Молодший консультант','+380952222222'),(5,'Дмитро Кравченко','Старший менеджер','+380993333333'),(6,'Ольга Мельник','Експерт з кредитування','+380674444444'),(7,'Віктор Ткаченко','Менеджер з продажу','+380505555555'),(8,'Наталія Бойко','Консультант','+380636666666'),(9,'Андрій Мороз','Менеджер VIP-клієнтів','+380957777777'),(10,'Юлія Клименко','Адміністратор залу','+380998888888'),(11,'Микола Сич','Консультант','+380679999999');
/*!40000 ALTER TABLE `managers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `order_no` int(11) NOT NULL,
  `order_date` date NOT NULL,
  `total_amount` decimal(10,0) DEFAULT NULL,
  `payment_status` varchar(45) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `vin_number` varchar(17) NOT NULL,
  PRIMARY KEY (`order_no`),
  KEY `fk_order_customer_idx` (`customer_id`),
  KEY `fk_order_manager_idx` (`employee_id`),
  KEY `fk_order_car_idx` (`vin_number`),
  CONSTRAINT `fk_order_car` FOREIGN KEY (`vin_number`) REFERENCES `car` (`vin_number`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_manager` FOREIGN KEY (`employee_id`) REFERENCES `managers` (`employee_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (101,'2026-05-06',35000,'Оплачено',1,1,'ABC12345678901234'),(102,'2024-05-15',65000,'Кредит',3,3,'AUDI7778889991112'),(103,'2024-05-20',28000,'Оплачено',4,4,'FORD1122334455667'),(104,'2024-06-05',32000,'Оплачено',5,5,'TOYO5566778899001'),(105,'2024-06-12',58000,'Очікується',6,6,'MERC4433221100998'),(106,'2024-07-01',27500,'Оплачено',7,7,'KIA00998877665544'),(107,'2024-07-10',55000,'Кредит',8,8,'VOLV1122998833445'),(108,'2024-08-15',31000,'Оплачено',9,9,'MAZD6677882233110'),(109,'2024-09-05',24000,'Оплачено',10,10,'HYUN5544332211009'),(110,'2024-09-20',19500,'Очікується',11,11,'RENA0011223344556');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `test_drive`
--

DROP TABLE IF EXISTS `test_drive`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `test_drive` (
  `test_drive_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `status` varchar(45) DEFAULT NULL,
  `customer_id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `vin_number` varchar(17) NOT NULL,
  PRIMARY KEY (`test_drive_id`),
  KEY `fk_test_drive_customer_idx` (`customer_id`),
  KEY `fk_test_drive_manager_idx` (`employee_id`),
  KEY `fk_test_drive_car_idx` (`vin_number`),
  CONSTRAINT `fk_test_drive_car` FOREIGN KEY (`vin_number`) REFERENCES `car` (`vin_number`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_test_drive_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_test_drive_manager` FOREIGN KEY (`employee_id`) REFERENCES `managers` (`employee_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `test_drive`
--

LOCK TABLES `test_drive` WRITE;
/*!40000 ALTER TABLE `test_drive` DISABLE KEYS */;
INSERT INTO `test_drive` VALUES (1,'2026-05-06','14:00:00','Заплановано',2,2,'XYZ98765432109876'),(2,'2024-10-01','10:00:00','Завершено',3,3,'AUDI7778889991112'),(3,'2024-10-01','12:00:00','Завершено',4,4,'FORD1122334455667'),(4,'2024-10-02','11:30:00','Скасовано',5,5,'TOYO5566778899001'),(5,'2024-10-02','15:00:00','Заплановано',6,6,'MERC4433221100998'),(6,'2024-10-03','09:00:00','Заплановано',7,7,'KIA00998877665544'),(7,'2024-10-03','14:00:00','Заплановано',8,8,'VOLV1122998833445'),(8,'2024-10-04','10:00:00','Заплановано',9,9,'MAZD6677882233110'),(9,'2024-10-04','16:00:00','Заплановано',10,10,'HYUN5544332211009'),(10,'2024-10-05','11:00:00','Заплановано',11,11,'RENA0011223344556');
/*!40000 ALTER TABLE `test_drive` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-06 14:22:33
