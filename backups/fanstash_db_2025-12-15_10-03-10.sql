/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-11.4.8-MariaDB, for Linux (x86_64)
--
-- Host: mysql-fanstash.alwaysdata.net    Database: fanstash_fanstash
-- ------------------------------------------------------
-- Server version	10.11.14-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;
SET net_read_timeout=600;

--
-- Table structure for table `artistas`
--

DROP TABLE IF EXISTS `artistas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `artistas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(150) NOT NULL,
  `bio` text DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `twitter` varchar(255) DEFAULT NULL,
  `spotify` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `tiktok` varchar(255) DEFAULT NULL,
  `apple_music` varchar(255) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `artistas`
--

LOCK TABLES `artistas` WRITE;
/*!40000 ALTER TABLE `artistas` DISABLE KEYS */;
INSERT INTO `artistas` VALUES
(1,'The Weeknd','The Weeknd (Abel Makkonen Tesfaye, n. 1990) es un superestrella canadiense de R&B y pop, nacido en Toronto, conocido por su voz melancólica, letras explícitas sobre drogas y sexo, y producciones oscuras y atmosféricas, que saltó a la fama tras lanzar mixtapes anónimos como House of Balloons, y consolidarse con álbumes exitosos como Beauty Behind the Madness y After Hours, rompiendo récords y ganando múltiples premios Grammy y Billboard. ','https://www.instagram.com/theweeknd/','https://x.com/theweeknd','https://open.spotify.com/intl-es/artist/1Xyo4u8uXC1ZmMpatF05PJ','https://www.facebook.com/theweeknd','https://www.youtube.com/@TheWeeknd','https://www.tiktok.com/@theweeknd','https://music.apple.com/mx/artist/the-weeknd/479756766','https://xo.store/','uploads/artistas/art_1765386431.jpg',1),
(2,'Daft Punk','Daft Punk fue un influyente dúo francés de música electrónica, formado por Thomas Bangalter y Guy-Manuel de Homem-Christo en París, activo desde 1993 hasta 2021, conocido por sus cascos robóticos, su fusión de house, disco y funk, y álbumes icónicos como Homework (1997), Discovery (2001) y Random Access Memories (2013), que incluyó el éxito \"Get Lucky\". Se separaron en 2021 con un video titulado \"Epilogue\", dejando un legado fundamental en la música electrónica y pop. ','https://www.instagram.com/daftpunk/','https://x.com/daftpunk','https://open.spotify.com/intl-es/artist/4tZwfgrHOc3mvqYlEYSvVi','https://www.facebook.com/daftpunk','https://www.youtube.com/daftpunk','https://www.tiktok.com/@daftpunk','https://music.apple.com/mx/artist/daft-punk/5468295','https://daftpunk.com/','uploads/artistas/art_1765388766.jpg',1),
(3,'Arctic Monkeys','Arctic Monkeys es una banda británica de indie rock formada en Sheffield en 2002, conocida por su ascenso meteórico a través de Internet, convirtiéndose en pioneros en la era digital. Compuesta por Alex Turner, Matt Helders, Jamie Cook y Nick O\'Malley, su álbum debut, Whatever People Say I Am, That\'s What I\'m Not (2006), es el álbum debut de venta más rápida en la historia británica, consolidando su éxito con éxitos como \"I Bet You Look Good on the Dancefloor\". Han evolucionado de riffs post-punk a sonidos más experimentales y lounge, lanzando álbumes aclamados como AM (2013) y The Car (2022). ','https://www.instagram.com/arcticmonkeys/','https://x.com/ArcticMonkeys','https://open.spotify.com/intl-es/artist/7Ln80lUS6He07XvHI8qqHH','https://www.facebook.com/ArcticMonkeys/','https://www.youtube.com/@arcticmonkeys',NULL,'https://music.apple.com/us/artist/arctic-monkeys/62820413','https://arcticmonkeys.com/','uploads/artistas/art_1765389210.jpg',1),
(4,'Tyler, The Creator','Tyler, the Creator Wikipedia (nacido Tyler Gregory Okonma el 6 de marzo de 1991) es un influyente rapero, productor, diseñador y director de EE. UU., líder del colectivo de hip hop alternativo Odd Future, conocido por su evolución desde letras crudas en álbumes como Goblin a sonidos más melódicos y aclamados en Flower Boy, Igor (ganador de un Grammy) y Call Me If You Get Lost, consolidándose como un icono de la cultura pop y la moda, con un estilo único y un control creativo total, además de crear marcas de moda y series animadas. ','https://www.instagram.com/feliciathegoat','https://x.com/tylerthecreator','https://open.spotify.com/intl-es/artist/4V8LLVI7PbaPR0K2TGSxFF','https://www.facebook.com/TylerTheCreator','https://www.youtube.com/@TylerTheCreator',NULL,'https://music.apple.com/mx/artist/tyler-the-creator/420368335','https://golfwang.com/','uploads/artistas/art_1765385786.jpg',1),
(5,'Tame Impala','Tame Impala es el proyecto de rock psicodélico del multiinstrumentista australiano Kevin Parker, originario de Perth, que comenzó en 2007 como grabaciones caseras y evolucionó a una banda en vivo, lanzando álbumes aclamados como Innerspeaker, Lonerism, Currents y The Slow Rush, consolidándose como un referente global del sonido psicodélico moderno con influencias que van de The Beatles al pop y R&B, y colaborando con artistas como Dua Lipa y Kanye West. ','https://www.instagram.com/tameimpala/','https://x.com/tameimpala','https://open.spotify.com/intl-es/artist/5INjqkS1o8h1imAzPqGZBb','https://www.facebook.com/tameimpala','https://www.youtube.com/@TameImpala','https://www.tiktok.com/@tameimpala','https://music.apple.com/us/artist/tame-impala/290242959','https://www.tameimpala.com/','uploads/artistas/art_1765386538.jpg',1),
(6,'Lana Del Rey','Lana Del Rey (nacida Elizabeth Woolridge Grant el 21 de junio de 1985) es una cantautora estadounidense famosa por su estilo nostálgico y cinematográfico, que fusiona melancolía, glamour y referencias a la cultura pop americana de los 50 y 60, explorando temas de amor trágico y romance decadente. Tras iniciar su carrera como Lizzy Grant, despegó internacionalmente con su álbum Born to Die (2012), consolidándose como un ícono del pop alternativo, ganadora de múltiples premios y nominaciones al Grammy, y conocida por canciones como \"Video Games\" y \"Young and Beautiful\"','https://www.instagram.com/honeymoon/','','https://open.spotify.com/intl-es/artist/00FQb4jTyendYWaN8pK0wa','https://www.facebook.com/lanadelrey','https://www.youtube.com/@LanaDelRey','https://www.tiktok.com/@lanadelrey','https://music.apple.com/mx/artist/lana-del-rey/464296584','https://www.lanadelrey.com/','uploads/artistas/art_1765386811.jpg',1),
(7,'Kendrick Lamar','Kendrick Lamar Duckworth (nacido el 17 de junio de 1987) es un rapero, compositor y productor estadounidense de Compton, California, considerado uno de los artistas más influyentes de su generación, conocido por su lírica profunda sobre la vida en la calle, la cultura afroamericana y temas sociales, alcanzando gran éxito con álbumes como good kid, m.A.A.d city, To Pimp a Butterfly y DAMN., este último ganador del Pulitzer y múltiples Grammys. Inició como K-Dot, firmó con Top Dawg Entertainment (TDE) y es miembro del grupo Black Hippy, destacando por su narrativa y técnica impecable. ','https://www.instagram.com/kendricklamar','https://x.com/kendricklamar','https://open.spotify.com/intl-es/artist/2YZyLoL8N0Wb9xBt1NhZWg','https://www.facebook.com/kendricklamar','https://www.youtube.com/@kendricklamar',NULL,'https://music.apple.com/us/artist/kendrick-lamar/368183298',NULL,'uploads/artistas/art_1765387335.jpg',1);
/*!40000 ALTER TABLE `artistas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `imagen_url` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES
(1,'Vinilos','Discos de vinilo LPs y EPs','https://images.unsplash.com/photo-1603048588665-791ca8aea617?q=80&w=600',1),
(2,'CDs','Discos compactos','https://images.unsplash.com/photo-1598488035139-bdbb2231ce04?q=80&w=600',1),
(3,'Merch','Ropa y accesorios oficiales','https://images.unsplash.com/photo-1576566588028-4147f3842f27?q=80&w=600',1);
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cupones`
--

DROP TABLE IF EXISTS `cupones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cupones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(50) NOT NULL,
  `tipo` enum('porcentaje','fijo') NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `fecha_expira` date NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cupones`
--

LOCK TABLES `cupones` WRITE;
/*!40000 ALTER TABLE `cupones` DISABLE KEYS */;
INSERT INTO `cupones` VALUES
(1,'HOLA10','porcentaje',10.00,'2030-12-31',1),
(2,'TEST','porcentaje',100.00,'2025-12-24',1),
(3,'ADIOS','fijo',1.00,'2025-12-02',1),
(4,'PROMO','fijo',3.00,'2025-12-10',1);
/*!40000 ALTER TABLE `cupones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_orden`
--

DROP TABLE IF EXISTS `detalle_orden`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `detalle_orden` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `orden_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `orden_id` (`orden_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `detalle_orden_ibfk_1` FOREIGN KEY (`orden_id`) REFERENCES `ordenes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detalle_orden_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_orden`
--

LOCK TABLES `detalle_orden` WRITE;
/*!40000 ALTER TABLE `detalle_orden` DISABLE KEYS */;
INSERT INTO `detalle_orden` VALUES
(16,1002,6,1,2500.00),
(17,1003,2,1,950.00),
(18,1004,18,1,550.00),
(19,1005,3,1,750.00),
(34,1014,62,1,450.00),
(35,1015,62,1,450.00);
/*!40000 ALTER TABLE `detalle_orden` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `direcciones`
--

DROP TABLE IF EXISTS `direcciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `direcciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `calle` varchar(255) NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `estado` varchar(100) NOT NULL,
  `codigo_postal` varchar(10) NOT NULL,
  `pais` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `direcciones_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `direcciones`
--

LOCK TABLES `direcciones` WRITE;
/*!40000 ALTER TABLE `direcciones` DISABLE KEYS */;
INSERT INTO `direcciones` VALUES
(2,2,'calle 36','Agua Prieta','Sonora','84269','México'),
(100,2,'Av. Siempre Viva 742','Springfield','Sonora','85000','México'),
(101,1,'cggyADFT','YU','YUYU','656887','México'),
(102,3,'calle 2 avenida 48 ','aguaprieta','sonora ','84230','México'),
(103,5,'calle 36','Agua Prieta','Sonora','84200','México');
/*!40000 ALTER TABLE `direcciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `imagenes_producto`
--

DROP TABLE IF EXISTS `imagenes_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `imagenes_producto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `imagenes_producto_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `imagenes_producto`
--

LOCK TABLES `imagenes_producto` WRITE;
/*!40000 ALTER TABLE `imagenes_producto` DISABLE KEYS */;
INSERT INTO `imagenes_producto` VALUES
(1,62,'uploads/galeria_62_1765385200_0.jpg'),
(2,62,'uploads/productos/prod_62_69401d917aa64.jpg');
/*!40000 ALTER TABLE `imagenes_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `logs`
--

DROP TABLE IF EXISTS `logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) DEFAULT NULL,
  `accion` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_log` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `logs`
--

LOCK TABLES `logs` WRITE;
/*!40000 ALTER TABLE `logs` DISABLE KEYS */;
INSERT INTO `logs` VALUES
(1,1,'LOGIN','Inicio de sesión exitoso','2025-12-15 01:58:49'),
(2,1,'LOGOUT','El usuario \'Admin Principal\' cerró sesión','2025-12-15 02:10:30'),
(3,1,'LOGIN','Inicio de sesión exitoso','2025-12-15 02:10:37'),
(4,1,'LOGOUT','El usuario \'Admin Principal\' cerró sesión','2025-12-15 02:17:23'),
(5,1,'LOGIN','Inicio de sesión exitoso','2025-12-15 02:20:10'),
(6,1,'LOGOUT','El usuario \'Admin Principal\' cerró sesión','2025-12-15 02:20:21'),
(7,NULL,'REGISTRO FALLIDO','Intento de registro con email existente: l20750110@aguaprieta.tecnm.mx','2025-12-15 02:20:35'),
(8,9,'REGISTRO USUARIO','Nuevo usuario registrado: armandoatarazon@gmail.com','2025-12-15 02:21:01'),
(9,9,'LOGOUT','El usuario \'Gabriel Olivares\' cerró sesión','2025-12-15 02:21:05'),
(10,1,'LOGIN','Inicio de sesión exitoso','2025-12-15 02:21:13'),
(11,1,'LOGOUT','El usuario \'Admin Principal\' cerró sesión','2025-12-15 02:23:12'),
(12,1,'LOGIN','Inicio de sesión exitoso','2025-12-15 02:30:32'),
(13,1,'CREAR_ARTISTA','Creó el artista ID 10 (Shōji Meguro)','2025-12-15 03:14:22'),
(14,1,'EDITAR_ARTISTA','Editó el artista ID 10 (Shōji Meguro)','2025-12-15 03:14:46'),
(15,1,'ELIMINAR_ARTISTA','Eliminó el artista ID 10 (Shōji Meguro)','2025-12-15 03:14:56'),
(16,1,'BACKUP_FALLIDO','Falló la generación del backup','2025-12-15 03:27:10'),
(17,1,'BACKUP_FALLIDO','Falló la generación del backup','2025-12-15 03:27:42'),
(18,1,'BACKUP_FALLIDO','Falló la generación del backup','2025-12-15 03:28:34'),
(19,1,'CREAR_PRODUCTO','Creó el producto ID 0 (PERSONA5 ORIGINAL SOUNDTRACK)','2025-12-15 03:41:16'),
(20,1,'EDITAR_PRODUCTO','Editó el producto ID 69 (PERSONA5 ORIGINAL SOUNDTRACK si)','2025-12-15 03:41:35'),
(21,1,'CREAR_PRODUCTO','Creó el producto ID 0 (PERSONA5 ORIGINAL SOUNDTRACK)','2025-12-15 04:19:40'),
(22,1,'EDITAR_ARTISTA','Editó el artista ID 6 (Lana Del Rey)','2025-12-15 13:53:14'),
(23,1,'EDITAR_PRODUCTO','Editó el producto ID 25 (Starboy - Vinyl Red)','2025-12-15 14:32:06'),
(24,1,'CAMBIO_ESTADO','Cambió estado a DESACTIVAR: Tame Impala Tour Shirt','2025-12-15 14:36:19'),
(25,1,'CAMBIO_ESTADO','Cambió estado a ACTIVAR: Tame Impala Tour Shirt','2025-12-15 14:36:25'),
(26,1,'EDITAR_PRODUCTO','Editó el producto ID 5 (Hoodie Arctic Monkeys - Wave)','2025-12-15 14:36:56'),
(27,1,'EDITAR_PRODUCTO','Editó el producto ID 62 (Lana Heart Necklace)','2025-12-15 14:39:13'),
(28,1,'SUBIR_FOTOS','Subió 1 nuevas fotos al producto ID 62','2025-12-15 14:39:13'),
(29,1,'EDITAR_PRODUCTO','Editó el producto ID 62 (Lana Heart Necklace)','2025-12-15 16:17:32'),
(30,1,'EDITAR_PRODUCTO','Editó el producto ID 61 (AM Beanie)','2025-12-15 16:27:31'),
(31,1,'ESTADO_CATEGORIA','Cambió estado a DESACTIVAR: Vinilos','2025-12-15 16:29:54'),
(32,1,'ESTADO_CATEGORIA','Cambió estado a ACTIVAR: Vinilos','2025-12-15 16:30:09'),
(33,1,'ESTADO_CUPON','Cambió estado a DESACTIVAR: TEST','2025-12-15 16:40:02'),
(34,1,'ESTADO_CUPON','Cambió estado a ACTIVAR: TEST','2025-12-15 16:40:07'),
(35,1,'ESTADO_ARTISTA','Cambió estado a DESACTIVAR: Kendrick Lamar (y sus productos)','2025-12-15 16:44:27'),
(36,1,'EDITAR_PRODUCTO','Editó el producto ID 24 (Kendrick Lamar - Kung Fu Kenny Hoodie)','2025-12-15 16:50:32'),
(37,1,'CAMBIO_ESTADO','Cambió estado a DESACTIVAR: Kendrick Lamar - Kung Fu Kenny Hoodie','2025-12-15 16:50:40'),
(38,1,'ESTADO_ARTISTA','Cambió estado a ACTIVAR: Kendrick Lamar (y sus productos)','2025-12-15 16:50:48'),
(39,1,'CAMBIO_ESTADO','Cambió estado a DESACTIVAR: Lana Heart Necklace','2025-12-15 16:52:30'),
(40,1,'CAMBIO_ESTADO','Cambió estado a ACTIVAR: Lana Heart Necklace','2025-12-15 16:52:55'),
(41,1,'CAMBIO_ESTADO','Cambió estado a DESACTIVAR: Lana Heart Necklace','2025-12-15 16:53:03'),
(42,1,'CREAR_BACKUP','Generó respaldo: fanstash_db_2025-12-15_10-01-10.sql','2025-12-15 17:01:10');
/*!40000 ALTER TABLE `logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ordenes`
--

DROP TABLE IF EXISTS `ordenes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ordenes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `direccion_id` int(11) NOT NULL,
  `fecha_orden` timestamp NULL DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) DEFAULT 0.00,
  `estado` enum('Pendiente_Pago','Procesando','Enviado','Entregado','Cancelado') NOT NULL DEFAULT 'Pendiente_Pago',
  `paqueteria` varchar(50) DEFAULT NULL,
  `guia_rastreo` varchar(100) DEFAULT NULL,
  `mp_payment_id` varchar(50) DEFAULT NULL,
  `mp_status` varchar(50) DEFAULT NULL,
  `mp_merchant_order_id` varchar(50) DEFAULT NULL,
  `estado_devolucion` enum('Ninguno','Solicitada','Aprobada','Rechazada') DEFAULT 'Ninguno',
  `motivo_devolucion` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `direccion_id` (`direccion_id`),
  CONSTRAINT `ordenes_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`),
  CONSTRAINT `ordenes_ibfk_2` FOREIGN KEY (`direccion_id`) REFERENCES `direcciones` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1018 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ordenes`
--

LOCK TABLES `ordenes` WRITE;
/*!40000 ALTER TABLE `ordenes` DISABLE KEYS */;
INSERT INTO `ordenes` VALUES
(1002,2,100,'2025-11-30 22:48:06',2500.00,0.00,'Enviado','DHL Express','DHL-MX3345','1234567890','approved',NULL,'Ninguno',NULL),
(1003,2,100,'2025-11-28 22:48:06',950.00,50.00,'Enviado','DHL Express','MX-88229911','987654321','approved',NULL,'Ninguno',NULL),
(1004,2,100,'2025-11-24 22:48:06',550.00,0.00,'Entregado','FedEx','FDX-554433','11223344','approved',NULL,'Ninguno',NULL),
(1005,2,100,'2025-11-21 22:48:06',750.00,0.00,'Entregado',NULL,NULL,NULL,'approved',NULL,'Rechazada','El disco llegó doblado de una esquina.'),
(1014,3,102,'2025-12-10 02:15:20',600.00,0.00,'Pendiente_Pago',NULL,NULL,NULL,NULL,NULL,'Ninguno',NULL),
(1015,3,102,'2025-12-10 02:15:32',600.00,0.00,'Pendiente_Pago','','',NULL,NULL,NULL,'Ninguno',NULL);
/*!40000 ALTER TABLE `ordenes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `artista_id` int(11) DEFAULT NULL,
  `categoria_id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `imagen_url` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `artista_id` (`artista_id`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`artista_id`) REFERENCES `artistas` (`id`) ON DELETE SET NULL,
  CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES
(1,NULL,1,'After Hours - Vinyl','Edición especial splatter vinyl.',850.00,20,'uploads/productos/prod_1764614785.jpg','2025-12-01 17:02:28',1),
(2,NULL,1,'Random Access Memories','Doble LP 180g.',950.00,5,'uploads/productos/prod_1764614694.jpg','2025-12-01 17:02:28',1),
(3,NULL,1,'AM - Vinyl LP','El aclamado quinto álbum de estudio. Incluye \"Do I Wanna Know?\".',750.00,15,'https://m.media-amazon.com/images/I/711e+bf+IQL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(4,NULL,2,'Favourite Worst Nightmare - CD','Segundo álbum, rápido y agresivo.',250.00,9,'https://m.media-amazon.com/images/I/71X6q-IeIPL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(5,3,3,'Hoodie Arctic Monkeys - Wave','Sudadera oficial con el logo de ondas sonoras.',1200.00,5,'https://ih1.redbubble.net/image.1009378037.0371/ssrco,classic_tee,mens,101010:01c5ca27c6,front_alt,square_product,600x600.jpg','2025-12-01 19:37:02',1),
(6,NULL,1,'IGOR - Vinyl','Edición estándar en vinilo negro. Ganador del Grammy.',890.00,20,'https://m.media-amazon.com/images/I/51D-9+J6C+L._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(7,NULL,1,'Flower Boy - Vinyl','Doble LP color amarillo traslúcido.',950.00,0,'https://m.media-amazon.com/images/I/91eK-2gD1IL._UF1000,1000_QL80_.jpg','2024-01-01 09:00:00',1),
(8,NULL,3,'GOLF WANG Cap - Green','Gorra oficial de la marca de Tyler.',650.00,12,'https://m.media-amazon.com/images/I/61S+X3gX3lL._AC_UY1000_.jpg','2025-12-01 19:37:02',1),
(9,NULL,1,'Currents - Vinyl','Doble LP. Un viaje psicodélico moderno.',920.00,25,'https://m.media-amazon.com/images/I/A1LVEJikmZL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(10,NULL,1,'The Slow Rush - Vinyl','Edición limitada color rojo y azul.',1100.00,4,'https://m.media-amazon.com/images/I/71F7+-Z+JPL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(11,NULL,2,'Lonerism - CD','El álbum que definió una era.',300.00,10,'https://m.media-amazon.com/images/I/81Di9-iGytL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(12,NULL,1,'Born to Die - Vinyl','El debut icónico en vinilo estándar.',780.00,30,'https://m.media-amazon.com/images/I/815m25-9tFL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(13,NULL,1,'Ultraviolence - Vinyl Deluxe','Edición deluxe con bonus tracks.',1050.00,0,'https://m.media-amazon.com/images/I/81+D-0ha+rL._UF1000,1000_QL80_.jpg','2024-02-15 09:00:00',1),
(14,NULL,3,'LDR Racing Jacket','Chamarra estilo carreras bordada.',2500.00,3,'https://i.etsystatic.com/26683569/r/il/15e7e0/4772863777/il_570xN.4772863777_1q2r.jpg','2025-12-01 19:37:02',1),
(15,NULL,1,'To Pimp a Butterfly - Vinyl','Una obra maestra del hip-hop moderno.',990.00,15,'https://m.media-amazon.com/images/I/81ECzCaFtaL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(16,NULL,1,'DAMN. - Vinyl','Edición collector color rojo.',1200.00,2,'https://m.media-amazon.com/images/I/71FvMBLmZOL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(17,NULL,1,'good kid, m.A.A.d city - Vinyl','Doble LP edición deluxe.',850.00,18,'https://m.media-amazon.com/images/I/71K6el5gBDL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(18,NULL,3,'The Weeknd - XO Tee','Camiseta negra clásica con logo XO.',550.00,50,'https://m.media-amazon.com/images/I/61W+h+Z+JPL._AC_UX679_.jpg','2025-12-01 19:37:02',1),
(19,NULL,3,'Daft Punk - Helmet Poster','Póster de alta calidad 60x90cm.',200.00,99,'https://m.media-amazon.com/images/I/71F7+-Z+JPL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(20,NULL,1,'Humbug - Vinyl','Tercer álbum de estudio.',650.00,6,'https://m.media-amazon.com/images/I/71lK+e+JPL._UF1000,1000_QL80_.jpg','2023-11-30 23:00:00',1),
(21,NULL,2,'Call Me If You Get Lost - CD','Álbum con libreto extendido.',350.00,12,'https://m.media-amazon.com/images/I/81+D-0ha+rL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(22,NULL,3,'Tame Impala Tour Tote Bag','Bolsa de tela ecológica.',150.00,0,'https://ih1.redbubble.net/image.1009378037.0371/ssrco,classic_tee,mens,101010:01c5ca27c6,front_alt,square_product,600x600.jpg','2023-11-19 23:00:00',1),
(23,NULL,2,'NFR! - CD','Norman Fucking Rockwell en CD digipack.',320.00,20,'https://m.media-amazon.com/images/I/815m25-9tFL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(24,7,3,'Kendrick Lamar - Kung Fu Kenny Hoodie','Sudadera edición limitada.',1500.00,0,'https://i.etsystatic.com/26683569/r/il/15e7e0/4772863777/il_570xN.4772863777_1q2r.jpg','2023-10-09 22:00:00',1),
(25,1,1,'Starboy - Vinyl Red','Edición color rojo traslúcido.',980.00,10,'https://m.media-amazon.com/images/I/81p1L8+fXLL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(26,NULL,1,'Discovery - Vinyl','Un clásico del house francés.',1100.00,5,'https://upload.wikimedia.org/wikipedia/en/a/a7/Random_Access_Memories.jpg','2025-12-01 19:37:02',1),
(27,NULL,1,'Suck It and See - Vinyl','Vinilo importado.',700.00,8,'https://m.media-amazon.com/images/I/711e+bf+IQL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(28,NULL,1,'Wolf - Vinyl Deluxe','Incluye sticker gigante.',1300.00,1,'https://m.media-amazon.com/images/I/51D-9+J6C+L._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(29,NULL,3,'Currents Ball T-Shirt','Camiseta con la esfera metálica.',450.00,30,'https://ih1.redbubble.net/image.1009378037.0371/ssrco,classic_tee,mens,101010:01c5ca27c6,front_alt,square_product,600x600.jpg','2025-12-01 19:37:02',1),
(30,NULL,1,'Chemtrails Over The Country Club - Vinyl','Edición estándar.',750.00,14,'https://m.media-amazon.com/images/I/81+D-0ha+rL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(31,NULL,2,'Section.80 - CD','Primer álbum de estudio.',280.00,5,'https://m.media-amazon.com/images/I/71FvMBLmZOL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(32,NULL,2,'Kiss Land - CD','Edición japonesa con bonus.',400.00,3,'https://m.media-amazon.com/images/I/81p1L8+fXLL._UF1000,1000_QL80_.jpg','2025-12-01 19:37:02',1),
(33,2,3,'Daft Punk Alive 2007 T-Shirt','Camiseta conmemorativa.',500.00,0,'https://m.media-amazon.com/images/I/61W+h+Z+JPL._AC_UX679_.jpg','2022-12-31 23:00:00',1),
(34,1,1,'After Hours - Edición Limitada','Vinilo splatter rojo y negro exclusivo.',850.00,20,'https://images.unsplash.com/photo-1619983081593-e2ba5b543e60?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(35,2,1,'Random Access Memories LP','Doble LP de 180 gramos.',950.00,15,'https://images.unsplash.com/photo-1535905557558-afc4877a26fc?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(36,3,1,'AM - Vinyl','El álbum clásico del rock moderno.',750.00,10,'https://images.unsplash.com/photo-1603048588665-791ca8aea617?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(37,4,1,'IGOR - Mint Vinyl','Edición especial color menta.',890.00,5,'https://images.unsplash.com/photo-1461360370896-922624d12aa1?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(38,5,1,'Currents - Vinyl','Una obra maestra de la psicodelia.',920.00,25,'https://images.unsplash.com/photo-1514525253440-b393452e8d26?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(39,6,1,'Born to Die - LP','Vinilo estándar negro.',780.00,30,'https://images.unsplash.com/photo-1481207801830-97f0f9a133d5?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(40,7,1,'DAMN. - Red Vinyl','Edición de colección color rojo sangre.',1200.00,0,'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80','2023-12-31 23:00:00',1),
(41,3,1,'Humbug - LP','Tercer álbum de estudio.',650.00,6,'https://images.unsplash.com/photo-1516280440614-6697288d5d38?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(42,5,1,'The Slow Rush - LP','Edición limitada azul.',1100.00,8,'https://images.unsplash.com/photo-1459749411177-d4a414c9ff5f?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(43,6,1,'Ultraviolence - Deluxe','Caja de colección.',1500.00,2,'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(44,1,2,'Starboy - CD','Jewel case estándar.',300.00,50,'https://images.unsplash.com/photo-1611003228941-98852ba62227?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(45,2,2,'Discovery - CD','Álbum clásico.',280.00,40,'https://images.unsplash.com/photo-1587731556938-38755b4803a6?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(46,3,2,'Favourite Worst Nightmare','CD importado.',250.00,15,'https://images.unsplash.com/photo-1623069792067-17ae34439c2d?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(47,4,2,'Call Me If You Get Lost','Edición con poster.',350.00,20,'https://images.unsplash.com/photo-1594436215354-9720dd8c7407?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(48,7,2,'To Pimp A Butterfly','Obra maestra moderna.',320.00,0,'https://images.unsplash.com/photo-1519638399535-1b036603ac77?auto=format&fit=crop&w=600&q=80','2023-11-30 23:00:00',1),
(49,5,2,'Lonerism - CD','Sonido psicodélico puro.',290.00,12,'https://images.unsplash.com/photo-1629814402377-124b80b72a44?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(50,6,2,'Paradise Edition - CD','EP con caja dorada.',400.00,5,'https://images.unsplash.com/photo-1614613535208-46726e6d3099?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(51,1,3,'XO Official Hoodie','Sudadera negra con logo bordado.',1200.00,10,'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(52,2,3,'Daft Punk Helmet Tee','Camiseta gráfica de algodón.',550.00,30,'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(53,3,3,'Arctic Monkeys Tote Bag','Bolsa de tela ecológica.',200.00,50,'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(54,4,3,'GOLF WANG Cap','Gorra estilo dad hat verde.',650.00,8,'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(55,5,3,'Tame Impala Tour Shirt','Camiseta de la gira 2024.',600.00,0,'https://images.unsplash.com/photo-1503341504253-dff4815485f1?auto=format&fit=crop&w=600&q=80','2024-01-19 23:00:00',1),
(56,6,3,'LDR Vintage Jacket','Chamarra de carreras estilo retro.',2500.00,3,'https://images.unsplash.com/photo-1551028919-ac66c9a3d683?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(57,7,3,'Kendrick Kung Fu Kenny Hoodie','Sudadera edición limitada.',1500.00,15,'https://images.unsplash.com/photo-1572495532056-8583af6cbae0?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(58,4,3,'Calcetines Odd Future','Par de calcetines con diseño donut.',150.00,40,'https://images.unsplash.com/photo-1586350977771-b3b0abd50c82?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(59,1,3,'The Weeknd Poster','Póster gigante alta calidad.',100.00,100,'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(60,2,3,'Daft Punk Pin Set','Set de 3 pines metálicos.',250.00,25,'https://images.unsplash.com/photo-1622737133809-d95047b9e673?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(61,3,3,'AM Beanie','El AM Beanie – Arctic Monkeys es el accesorio ideal para los fans de la banda y para quienes buscan un look urbano con actitud. Inspirado en el icónico álbum AM, este gorro combina estilo minimalista y esencia rock, convirtiéndose en un imprescindible para cualquier temporada.\r\n\r\nConfeccionado con materiales suaves y resistentes, ofrece un ajuste cómodo y abrigo sin perder estilo. Su diseño versátil lo hace perfecto para uso diario, conciertos o para completar outfits casuales con un toque musical distintivo.\r\n\r\nDetalles del producto:\r\n- Material: Tejido acrílico de alta calidad\r\n- Diseño: Estilo beanie clásico con inspiración AM\r\n- Talla: Única (ajuste cómodo y flexible)\r\n- Textura: Suave y abrigada\r\n- Temporada: Ideal para otoño e invierno\r\n- Estilo: Urbano, casual y rock\r\n\r\nPor qué te encantará:\r\n- Inspirado en una de las bandas más influyentes del rock alternativo\r\n- Combina moda y música en un solo accesorio\r\n- Cómodo, ligero y fácil de combinar\r\n- Perfecto para fans de Arctic Monkeys\r\n\r\nAM Beanie – Arctic Monkeys: abrigo, estilo y actitud rock en un solo look.',350.00,12,'https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?auto=format&fit=crop&w=600&q=80','2025-12-01 19:43:04',1),
(62,6,3,'Lana Heart Necklace','El Lana Heart Necklace es una joya delicada y elegante que simboliza el amor, la conexión y la feminidad. Su diseño en forma de corazón lo convierte en un accesorio atemporal, ideal para complementar cualquier look y perfecto como regalo significativo.\r\n\r\nElaborado con materiales de alta calidad, este collar ofrece un acabado brillante y duradero, manteniendo su belleza con el uso diario. Su diseño ligero garantiza comodidad durante todo el día, mientras que su estilo versátil lo hace ideal tanto para ocasiones especiales como para el día a día.\r\n\r\nDetalles del producto:\r\n- Material: Acero inoxidable de alta calidad (hipoalergénico y resistente al desgaste)\r\n- Acabado: Pulido brillante\r\n- Diseño: Corazón delicado y minimalista\r\n- Largo de la cadena: 45 cm + 5 cm de extensión ajustable\r\n- Tamaño del dije: 1.5 cm aprox.\r\n- Tipo de cierre: Broche tipo langosta, seguro y fácil de usar\r\n- Peso: Ligero y cómodo para uso prolongado\r\n\r\nPor qué te encantará:\r\n- No se oxida ni pierde color\r\n- Combina con cualquier outfit\r\n- Ideal para regalar en aniversarios, cumpleaños o fechas especiales\r\n- Aporta un toque romántico y sofisticado sin esfuerzo\r\n\r\nLana Heart Necklace: una joya que expresa sentimientos y eleva tu estilo.',450.00,221,'uploads/productos/prod_1765384465.jpg','2023-11-10 23:00:00',0);
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `resenas`
--

DROP TABLE IF EXISTS `resenas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `resenas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `producto_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `calificacion` int(11) NOT NULL,
  `comentario` text DEFAULT NULL,
  `fecha` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `producto_id` (`producto_id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `resenas_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE,
  CONSTRAINT `resenas_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `resenas`
--

LOCK TABLES `resenas` WRITE;
/*!40000 ALTER TABLE `resenas` DISABLE KEYS */;
INSERT INTO `resenas` VALUES
(1,9,2,5,'Muy satisfecho con la compra','2025-12-01 22:39:20'),
(2,35,1,4,'ok','2025-12-02 04:15:55'),
(3,62,1,1,'no hay','2025-12-02 04:35:57'),
(4,34,3,1,'No no no muy malo :D','2025-12-02 04:36:36'),
(5,45,1,5,'no me llegó','2025-12-03 01:50:45'),
(6,45,1,1,'si me llegó','2025-12-03 01:50:57'),
(7,62,1,5,'Muy buen producto','2025-12-15 16:18:41');
/*!40000 ALTER TABLE `resenas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `token_recuperacion` varchar(255) DEFAULT NULL,
  `token_expira` datetime DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_token_expire` datetime DEFAULT NULL,
  `confirmado` tinyint(1) DEFAULT 0,
  `codigo_verificacion` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES
(1,'Admin Principal','fanstash@alwaysdata.net','$2y$10$8zKOzKyaaVyCjnyC.tM7d.pElUnx3DLKYCyFHZX3Z7.Qe0VOeKvE.','admin',NULL,NULL,'2025-12-01 17:02:28',NULL,NULL,1,NULL),
(2,'Antonio Espinoza','palexcode@gmail.com','$2y$10$SntSOWsir9qygzaWlW6V5unes1.Hrwia.3JYLxfT1hsUNqPxve8Ly','cliente',NULL,NULL,'2025-12-01 17:06:00',NULL,NULL,0,NULL),
(3,'Alan Vera','verarodriguesalansaid@gmail.com','$2y$10$80pd5kIFt/PxzAS3poRYfeN9WUJxgdgkDZI3AqpsYPf45QIPmBssm','cliente',NULL,NULL,'2025-12-02 01:59:53',NULL,NULL,0,NULL),
(4,'angel','angel2@hotmail.com','$2y$10$8mGWwB6GrKwWPL1vn56cjOkzT07ZQ/2ZKU/IjCSQfHLOzRssDAa/a','cliente',NULL,NULL,'2025-12-03 00:25:50',NULL,NULL,0,NULL),
(5,'Antonio Alejandro Espinoza Miranda','antonioespinozama@gmail.com','$2y$10$Hsw.BrAJqJ5QoeZPtnmQmOKSYSTi38HlmeLWQVffZb3sYCps7T7XK','cliente',NULL,NULL,'2025-12-10 18:37:02',NULL,NULL,1,NULL),
(6,'Madai Bello Regino','prussiabello2004@gmail.com','$2y$10$CEr1XUY9ckXO8aMCOHuZouGCQkT8jW6J0OIZ.8gkVuuDsLgxEw3q6','cliente',NULL,NULL,'2025-12-11 02:07:16',NULL,NULL,0,'874276'),
(7,'Julio Meza','spritesadc@gmail.com','$2y$10$WF9nprzNddCSaeZnS53asupodoQlX.zOlDWrzfRzcUk/vsX7NU8cG','cliente',NULL,NULL,'2025-12-11 03:36:23',NULL,NULL,0,NULL),
(8,'Julio Meza Rodriguez','l20750110@aguaprieta.tecnm.mx','$2y$10$BsaIFvZH4lOfxZGia4NQ6OjICyZxe/h0t1ppiGw85ksxB11GdOdLy','cliente',NULL,NULL,'2025-12-15 02:18:15',NULL,NULL,0,NULL),
(9,'Gabriel Olivares','armandoatarazon@gmail.com','$2y$10$ypphE3C2yprUp42NVM5LI.N8ZmlYJkPNeuCHrsCBcZeVUPr7pkSGK','cliente',NULL,NULL,'2025-12-15 02:21:01',NULL,NULL,0,NULL);
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `fecha_agregado` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario_id` (`usuario_id`,`producto_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
INSERT INTO `wishlist` VALUES
(1,1,1,'2025-12-01 19:01:02'),
(3,2,35,'2025-12-01 20:18:06'),
(5,2,59,'2025-12-01 20:20:45');
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2025-12-15 18:03:10
