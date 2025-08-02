CREATE DATABASE  IF NOT EXISTS `web2` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `web2`;
-- MySQL dump 10.13  Distrib 8.0.40, for Win64 (x86_64)
--
-- Host: localhost    Database: web2
-- ------------------------------------------------------
-- Server version	8.0.40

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
-- Table structure for table `assignment`
--

DROP TABLE IF EXISTS `assignment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `assignment` (
  `AsmID` varchar(6) NOT NULL,
  `AsmStatus` varchar(20) NOT NULL DEFAULT 'WAITING FOR PICKUP',
  `StatusUpdateTime` datetime DEFAULT NULL,
  `AssignedTime` datetime NOT NULL,
  `AssignRead` int NOT NULL DEFAULT '0',
  `PickupRead` int NOT NULL DEFAULT '0',
  `DeliveredRead` int NOT NULL DEFAULT '0',
  `OrderID` varchar(6) NOT NULL,
  `RunnerID` varchar(6) NOT NULL,
  `StaffID` varchar(6) NOT NULL,
  PRIMARY KEY (`AsmID`),
  KEY `FK_AsmOrderID` (`OrderID`),
  KEY `FK_AsmRunID` (`RunnerID`),
  KEY `FK_AsmStaffID` (`StaffID`),
  CONSTRAINT `FK_AsmOrderID` FOREIGN KEY (`OrderID`) REFERENCES `order` (`OrderID`),
  CONSTRAINT `FK_AsmRunID` FOREIGN KEY (`RunnerID`) REFERENCES `runner` (`RunnerID`),
  CONSTRAINT `FK_AsmStaffID` FOREIGN KEY (`StaffID`) REFERENCES `staff` (`StaffID`),
  CONSTRAINT `CHK_AsmStatus` CHECK ((`AsmStatus` in (_utf8mb4'WAITING FOR PICKUP',_utf8mb4'PICKED UP',_utf8mb4'OUT OF DELIVERY',_utf8mb4'DELIVERED')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `assignment`
--

LOCK TABLES `assignment` WRITE;
/*!40000 ALTER TABLE `assignment` DISABLE KEYS */;
INSERT INTO `assignment` VALUES ('A00001','OUT OF DELIVERY','2025-06-07 23:14:00','2025-06-07 23:14:44',0,0,0,'O00001','R00001','S00001'),('A00002','WAITING FOR PICKUP','2025-06-07 23:14:44','2025-06-16 22:28:43',0,0,0,'O00002','R00001','S00001'),('A00003','WAITING FOR PICKUP','2025-06-07 23:14:44','2025-06-16 22:40:06',0,0,0,'O00003','R00001','S00001'),('A00004','WAITING FOR PICKUP',NULL,'2025-06-16 22:28:43',0,0,0,'O00002','R00001','S00001'),('A00006','WAITING FOR PICKUP',NULL,'2025-06-16 22:40:06',0,0,0,'O00003','R00001','S00001'),('A00007','WAITING FOR PICKUP',NULL,'2025-06-16 22:28:43',0,0,0,'O00002','R00001','S00001'),('A00008','WAITING FOR PICKUP',NULL,'2025-06-16 22:40:06',0,0,0,'O00003','R00001','S00001'),('A00009','WAITING FOR PICKUP',NULL,'2025-06-16 19:16:46',0,0,0,'O00001','R00005','S00001');
/*!40000 ALTER TABLE `assignment` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `AsmID_trig` BEFORE INSERT ON `assignment` FOR EACH ROW BEGIN
    DECLARE v_max_num INT;
    DECLARE v_new_num INT;
    DECLARE v_asmID VARCHAR(6);
    
    -- Find the maximum numerical portion of the AsmID
    SELECT COALESCE(MAX(CAST(SUBSTRING(AsmID, 2) AS UNSIGNED)), 0) INTO v_max_num FROM ASSIGNMENT;

    -- Increment the numerical portion
    SET v_new_num = v_max_num + 1;

    -- Generate the new AsmID (e.g., A00001, A00002)
    SET v_asmID = CONCAT('A', LPAD(v_new_num, 5, '0'));

    -- Set the new AsmID for the insert
    SET NEW.AsmID = v_asmID;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `order`
--

DROP TABLE IF EXISTS `order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `OrderID` varchar(6) DEFAULT NULL,
  `CusName` varchar(100) NOT NULL,
  `CusPhoneNo` varchar(20) NOT NULL,
  `CusAddress` text NOT NULL,
  `OrderItems` text NOT NULL,
  `TotalQty` int NOT NULL,
  `TotalPrice` decimal(10,2) NOT NULL,
  `OrderDate` datetime DEFAULT CURRENT_TIMESTAMP,
  `OrderStatus` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE KEY `OrderID` (`OrderID`),
  CONSTRAINT `CHK_OrderStatus` CHECK ((`OrderStatus` in (_utf8mb4'Pending',_utf8mb4'Preparing',_utf8mb4'Assigned')))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order`
--

LOCK TABLES `order` WRITE;
/*!40000 ALTER TABLE `order` DISABLE KEYS */;
INSERT INTO `order` VALUES (1,'O00001','Ali Bin Abu','012-3456789','123 Jalan Mawar, Johor Bahru','Nasi Lemak x2, Teh Tarik x1',3,15.00,'2025-06-07 23:14:44','Pending'),(2,'O00002','Siti Nurhaliza','019-8765432','456 Jalan Melur, Kuala Lumpur','Mee Goreng x1, Kopi O x1',2,10.00,'2025-06-07 23:14:44','Preparing'),(3,'O00003','John Tan','017-1234567','789 Jalan Teratai, Penang','Burger x1, Coke x1',2,12.00,'2025-06-07 23:14:44','Assigned');
/*!40000 ALTER TABLE `order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `runner`
--

DROP TABLE IF EXISTS `runner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `runner` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `RunnerID` varchar(6) DEFAULT NULL,
  `FullName` varchar(150) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `PhoneNo` varchar(20) NOT NULL,
  `VehicleType` varchar(30) NOT NULL,
  `Model` varchar(50) NOT NULL,
  `PlateNo` varchar(20) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `RSecurityQuestion` varchar(255) NOT NULL DEFAULT 'Default Question',
  `RSecurityAnswer` varchar(255) NOT NULL DEFAULT 'Default Answer',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Email` (`Email`),
  UNIQUE KEY `RunnerID` (`RunnerID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `runner`
--

LOCK TABLES `runner` WRITE;
/*!40000 ALTER TABLE `runner` DISABLE KEYS */;
INSERT INTO `runner` VALUES (1,'R00001','LAM CHIH FUNG','fung@gmail.com','012-7238613','CAR','PROTON','VCT 9349','fung','Welcome1@','What is your favorite food?','SATAY'),(2,'R00002','DENISH A/L SEGAR','denish@hotmail.com','017-2676827','PERODUA','AXIA','MCC 4283','denish','Welcome1!','What was the name of your first pet?','SAMANTHA'),(3,'R00003','ABDUL HAIQAL BIN BAHARIN','haiqal@gmail.com','018-7455215','MOTORCYCLE','HONDA','JLV 5132','haiqal','Welcome1!','What is your favorite food?','BURGER'),(4,'R00004','JESSICA A/L SAMIDAS','jessica@gmail.com','013-46284691','CAR','YAMAHA','VRJ 3810','jessica','Welcome1!','What was the name of your first pet?','SANDY'),(5,'R00005','ONG KOK XIANG','ongkx@hotmail.com','012-3740561','CAR','PERODUA','VTY 2378','ong','Welcome1!','What was the name of your first pet?','BAILEY'),(6,'R00006','NUR AFIQA BINTI MOHD HADZRI','afiqa@gmail.com','018-74692150','MOTORCYCLE','HONDA','MKY 8943','afiqa','Welcome1!','What is your favorite food?','PASTA');
/*!40000 ALTER TABLE `runner` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `staff`
--

DROP TABLE IF EXISTS `staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `staff` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `StaffID` varchar(6) DEFAULT NULL,
  `FullName` varchar(150) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `PhoneNo` varchar(20) NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Password` varchar(255) NOT NULL,
  `SSecurityQuestion` varchar(255) NOT NULL DEFAULT 'Default Question',
  `SSecurityAnswer` varchar(255) NOT NULL DEFAULT 'Default Answer',
  PRIMARY KEY (`ID`),
  UNIQUE KEY `Email` (`Email`),
  UNIQUE KEY `StaffID` (`StaffID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `staff`
--

LOCK TABLES `staff` WRITE;
/*!40000 ALTER TABLE `staff` DISABLE KEYS */;
INSERT INTO `staff` VALUES (1,'S00001','VANNESS LAM YU QIAN','lam@gmail.com','018-7858013','lam','Welcome1!','What is your favorite food?','CHEESE BAKE RICE'),(2,'S00002','ANTHONY LEE YUAN HOON','anthony@gmail.com','012-7070152','anthony','Welcome1!','What was the name of your first pet?','BOB'),(3,'S00003','LAM CHIH MIN','min@gmail.com','012-7285111','min','Welcome1!','What is your favorite food?','FRIED CHICKEN');
/*!40000 ALTER TABLE `staff` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'web2'
--

--
-- Dumping routines for database 'web2'
--
/*!50003 DROP PROCEDURE IF EXISTS `InsertRunner` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertRunner`(
    IN fullname VARCHAR(150),
    IN email VARCHAR(150),
    IN phoneno VARCHAR(20),
    IN vehicletype VARCHAR(30),
    IN model VARCHAR(50),
    IN plateno VARCHAR(20),
    IN username VARCHAR(50),
    IN password VARCHAR(255),
    IN rsecurityQuestion VARCHAR(255),
    IN rsecurityAnswer VARCHAR(255)
)
BEGIN
    DECLARE newID INT;
    INSERT INTO runner (FullName, Email, PhoneNo, VehicleType, Model, PlateNo, Username, Password, RSecurityQuestion, RSecurityAnswer)
    VALUES (fullname, email, phoneno, vehicletype, model, plateno, username, password, rsecurityQuestion, rsecurityAnswer);
    
    SET newID = LAST_INSERT_ID();
    UPDATE runner SET RunnerID = CONCAT('R', LPAD(newID, 5, '0'))
    WHERE ID = newID;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 DROP PROCEDURE IF EXISTS `InsertStaff` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `InsertStaff`(
    IN fullname VARCHAR(150),
    IN email VARCHAR(150),
    IN phoneno VARCHAR(20),
    IN username VARCHAR(50),
    IN password VARCHAR(255),
    IN ssecurityQuestion VARCHAR(255),
    IN ssecurityAnswer VARCHAR(255)
)
BEGIN
    DECLARE newID INT;
    INSERT INTO staff (FullName, Email, PhoneNo, Username, Password, SSecurityQuestion, SSecurityAnswer)
    VALUES (fullname, email, phoneno, username, password, ssecurityQuestion, ssecurityAnswer);
    
    SET newID = LAST_INSERT_ID();
    UPDATE staff SET StaffID = CONCAT('S', LPAD(newID, 5, '0'))
    WHERE ID = newID;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-06-23 16:51:58
