-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: food-order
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
-- Table structure for table `tbl_admin`
--

DROP TABLE IF EXISTS `tbl_admin`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_admin` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_admin`
--

LOCK TABLES `tbl_admin` WRITE;
/*!40000 ALTER TABLE `tbl_admin` DISABLE KEYS */;
INSERT INTO `tbl_admin` VALUES (1,'LoveKush','admin','$2y$10$hZCpNaiHFqkSfh.SefaafOpRN3i4/O0Ps3SzJz1Me2a88h7e4axCi');
/*!40000 ALTER TABLE `tbl_admin` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_category`
--

DROP TABLE IF EXISTS `tbl_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_category` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_category`
--

LOCK TABLES `tbl_category` WRITE;
/*!40000 ALTER TABLE `tbl_category` DISABLE KEYS */;
INSERT INTO `tbl_category` VALUES (10,'Chinese','Food_Category_697.jpg','Yes','Yes'),(11,'Arabic','Food_Category_447.jpg','Yes','Yes'),(12,'Indian','Food_Category_333.jpg','Yes','Yes'),(13,'','','No','No');
/*!40000 ALTER TABLE `tbl_category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_food`
--

DROP TABLE IF EXISTS `tbl_food`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_food` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_name` varchar(255) NOT NULL,
  `category_id` int(10) unsigned NOT NULL,
  `featured` varchar(10) NOT NULL,
  `active` varchar(10) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_food`
--

LOCK TABLES `tbl_food` WRITE;
/*!40000 ALTER TABLE `tbl_food` DISABLE KEYS */;
INSERT INTO `tbl_food` VALUES (4,'Best Burger','Burger with Ham and lots of Cheese,onion and sauce',250.00,'Food-Name-6340.jpg',5,'No','Yes'),(5,'Smoky BBQ Pizza','Best Firewood Pizza in Town made with thin cheese',525.00,'Food-Name-8298.jpg',4,'No','Yes'),(10,'Chicken Biriyani','Richly flavored aromatic rice layered with marinated chicken ',120.00,'Food-Name-6512.jpg',9,'Yes','Yes'),(11,'Hyderabadi Veg Biryani','Mixed vegetables inside layers of fluffy basmati rice',110.00,'Food-Name-306.jpg',9,'No','Yes'),(12,'Thalaserry Beef Biryani','Unlike other biryani dishes thalassery biryani is unique',170.00,'Food-Name-7044.jpg',9,'No','Yes'),(13,'Mutton Biriyani','Succulent pieces of mutton slow cooked on bed of aromatic rice',300.00,'Food-Name-114.jpg',9,'No','Yes'),(15,'Mediterranean Pizza','Pizza sauce, mozzarella, pesto and fresh mozzarella.',325.00,'Food-Name-1876.jpg',4,'No','Yes'),(16,'Classic Paneer Pizza','Multigrain base, yumm paneer tikka with thin crust',308.00,'Food-Name-5931.jpg',4,'No','Yes'),(17,'Pepper Al Faham','Al Faham is basically the Arabian barbecued chicken usually grilled',230.00,'Food-Name-4667.jpg',11,'Yes','Yes'),(18,'Schezwan Chicken Fried Rice','Wholesome stir-fried rice topped with juicy chicken chunks ',225.00,'Food-Name-5970.jpg',10,'Yes','Yes'),(19,'Butter Chicken','Perfectly cooked tendered pieces of chicken with a rich tomato and onion ',255.00,'Food-Name-5958.jpg',12,'Yes','Yes'),(20,'Chilly Chicken','Chicken marinated with herbs with batter and gravy made with Chinese sauces',235.00,'Food-Name-2105.jpg',10,'Yes','Yes'),(21,' Kanthari Al Faham','Kanthari alfaham chicken is one of the most spicy version of chicken Alfaham ',245.00,'Food-Name-7380.jpg',11,'No','Yes'),(22,'Desi Spice Khichdi Box','Special Chef-curated Khichdi bowls that will take you on Great Indian spice tour',229.00,'Food-Name-1329.jpg',12,'No','Yes'),(23,'Peri Peri Alfaham Mandhi','Spicy peri peri alfaham alongs with kuzhimandhi with salad mayonise',240.00,'Food-Name-9164.jpg',11,'No','Yes'),(24,'Kuzhi Mandhi','A flavor-packed combo with mandi chicken , mandi rice and dips ',199.00,'Food-Name-6628.jpg',11,'Yes','Yes'),(25,'Rumali Chicken Shawarma','Chicken shawarma wrap with romali rotti contanis chicken meat mayonise',150.00,'Food-Name-7422.jpg',11,'No','Yes'),(26,'Chicken Tikka Masala','Chicken tikka masala served as a portion goes best with rice,breads.\r\n\r\n',280.00,'Food-Name-3204.jpg',12,'No','Yes'),(27,'Kadai Paneer','Delicious Indian delicacy made of paneer, thick gravy of cream',157.00,'Food-Name-2376.jpg',12,'No','Yes'),(28,'Chicken Fried Rice','A deliciously hearty combo of wholesome chicken fried rice.',215.00,'Food-Name-9721.jpg',12,'No','Yes'),(29,'Chicken Noodles','Chicken noodles served for one person from hygeinic kitchen of 12 to 12.',215.00,'Food-Name-1771.jpg',10,'No','Yes'),(30,'Chilli Gobi','A deliciously aromatic dish with deep-fried cauliflower',122.00,'Food-Name-6250.jpg',10,'No','Yes'),(31,'McChicken Burger','Tender and juicy chicken patty cooked to perfection with mayonnaise',131.00,'Food-Name-7625.jpg',5,'No','Yes'),(32,'Tandoori Zinger Burger','Chicken zinger with a delicious tandoori sauce',199.00,'Food-Name-3025.jpg',5,'No','Yes'),(33,'Cheese Shawarma Burger','kahif special big chicken cheese made with a cheesy twist',333.00,'Food-Name-391.jpg',5,'No','Yes'),(34,'Kizhi Porotta ','3 porotta is mixed with beef curry and served ',199.00,'Food-Name-4088.jpg',12,'No','Yes');
/*!40000 ALTER TABLE `tbl_food` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_order`
--

DROP TABLE IF EXISTS `tbl_order`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_order` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `food` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` varchar(50) NOT NULL,
  `u_id` int(25) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_order`
--

LOCK TABLES `tbl_order` WRITE;
/*!40000 ALTER TABLE `tbl_order` DISABLE KEYS */;
INSERT INTO `tbl_order` VALUES (13,'Biriyani',200.00,1,200.00,'2022-11-12 12:50:24','Delivered',6),(14,'Best Burger',250.00,1,250.00,'2022-11-12 12:56:39','Delivered',6),(15,'Best Burger',250.00,1,250.00,'2022-11-12 02:20:43','Delivered',7),(16,'Smoky BBQ Pizza',525.00,1,525.00,'2022-11-12 02:20:53','Delivered',7),(17,'Thalaserry Beef Biryani',170.00,1,170.00,'2022-11-13 07:44:42','Ordered',6),(18,'Peri Peri Alfaham Mandhi',240.00,1,240.00,'2022-11-13 01:54:44','Delivered',6),(19,'Butter Chicken',255.00,1,255.00,'2026-02-03 07:38:57','Ordered',2),(20,'Schezwan Chicken Fried Rice',225.00,1,225.00,'2026-02-03 07:43:09','Ordered',2),(21,'Chicken Biriyani',120.00,1,120.00,'2026-02-03 07:43:20','Ordered',2),(22,'Chicken Biriyani',120.00,1,120.00,'2026-03-26 15:21:03','Ordered',4),(23,'Chicken Biriyani',120.00,3,360.00,'2026-03-26 15:48:36','Ordered',5),(24,'Chicken Biriyani',120.00,1,120.00,'2026-03-26 15:59:39','Ordered',5),(25,'Best Burger',250.00,1,250.00,'2026-03-27 07:18:10','Ordered',0),(26,'Classic Paneer Pizza',308.00,1,308.00,'2026-03-27 07:21:40','Ordered',0),(27,'Chicken Biriyani',120.00,1,120.00,'2026-03-27 13:17:04','Ordered',5),(28,'Chicken Biriyani',120.00,1,120.00,'2026-03-27 13:31:01','Ordered',6),(29,'Pepper Al Faham',230.00,1,230.00,'2026-03-28 11:04:56','Ordered',5),(30,'Best Burger',250.00,1,250.00,'2026-04-10 13:00:57','Ordered',5);
/*!40000 ALTER TABLE `tbl_order` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_contact` bigint(25) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (2,'manu123','$2y$10$2op.mxMrE2Tdvo3.tMw/ueYun7S/3rPkVFiB7jt5UvO8zOzEBiY1C','Manu','manu@xyz.com',7865483545,'Patna ','2026-02-03 12:08:04'),(3,'Lovekhsuh87@gmail.com','$2y$10$kxvI4hV/9czWcJGrTX1egOPV08ei4WT8YnRN4JXISfXc1DUAjRiZu','LUV','Lovekhsuh87@gmail.com',9955170617,'in my home','2026-03-26 19:46:23'),(4,'LOb','$2y$10$QDD2VLkAq9T3IJhk5t1nlOxro8cAMrxAaIS8nwPxUDOCo2wausDta','lovekhush','luvkhush69@gmail.com',1234567890,'in my order','2026-03-26 19:48:20'),(5,'lovekush','$2y$10$2JcaLrp3uHTSFugyxmv5tuNZMrm.AvSjCHlRymsOZKLFUWHUAolra','kumar','lovekush87@gmail.com',9955669911,'boring road ','2026-03-26 20:14:00');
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

-- Dump completed on 2026-04-18 18:34:33
