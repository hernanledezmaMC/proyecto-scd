-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para agenda_ventas
CREATE DATABASE IF NOT EXISTS `agenda_ventas` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `agenda_ventas`;

-- Volcando estructura para tabla agenda_ventas.clientes
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `zona` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notas` text COLLATE utf8mb4_unicode_ci,
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla agenda_ventas.clientes: ~0 rows (aproximadamente)
INSERT IGNORE INTO `clientes` (`id`, `nombre`, `direccion`, `telefono`, `zona`, `notas`, `fecha_creacion`) VALUES
	(1, 'Martin Soto', 'Colon 1478', '15465469', 'Monte Caseros', '', '2026-06-09 11:48:12'),
	(2, 'Lunda Ronaldo', 'La pampa 123', '15478596', 'San Miguel', '', '2026-06-16 12:31:40');

-- Volcando estructura para tabla agenda_ventas.pedidos
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente_id` int NOT NULL,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  `notas` text COLLATE utf8mb4_unicode_ci,
  `total` decimal(10,2) DEFAULT '0.00',
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla agenda_ventas.pedidos: ~2 rows (aproximadamente)
INSERT IGNORE INTO `pedidos` (`id`, `cliente_id`, `fecha`, `estado`, `notas`, `total`) VALUES
	(1, 1, '2026-06-09 11:52:37', 'pendiente', 'El cliente lo retira por la tarde.', 38800.00),
	(2, 1, '2026-06-15 19:49:58', 'pendiente', '', 66000.00);

-- Volcando estructura para tabla agenda_ventas.pedido_items
CREATE TABLE IF NOT EXISTS `pedido_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pedido_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pedido_id` (`pedido_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `pedido_items_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`),
  CONSTRAINT `pedido_items_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla agenda_ventas.pedido_items: ~8 rows (aproximadamente)
INSERT IGNORE INTO `pedido_items` (`id`, `pedido_id`, `producto_id`, `cantidad`, `precio_unitario`, `subtotal`) VALUES
	(1, 1, 1, 5, 3000.00, 15000.00),
	(2, 1, 6, 2, 7500.00, 15000.00),
	(3, 1, 2, 2, 2500.00, 5000.00),
	(4, 1, 5, 1, 1800.00, 1800.00),
	(5, 1, 3, 1, 800.00, 800.00),
	(6, 1, 4, 1, 1200.00, 1200.00),
	(7, 2, 1, 12, 3000.00, 36000.00),
	(8, 2, 6, 4, 7500.00, 30000.00);

-- Volcando estructura para tabla agenda_ventas.productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categoria` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla agenda_ventas.productos: ~9 rows (aproximadamente)
INSERT IGNORE INTO `productos` (`id`, `nombre`, `categoria`, `precio`, `activo`) VALUES
	(1, 'Coca Cola 2L', 'Bebidas', 3000.00, 1),
	(2, 'Panceta', 'Fiambres', 2500.00, 1),
	(3, 'Jabon de tocador', 'Higiene', 800.00, 1),
	(4, 'Papel de cocina', 'Hogar', 1200.00, 1),
	(5, 'Desodorante Rexona', 'Higiene', 1800.00, 1),
	(6, 'Carne picada xKG', 'Carnes', 7500.00, 1),
	(7, 'Marlboro Box', 'Cigarrillos', 3700.00, 1),
	(8, 'Chocolate', '', 150.00, 0),
	(9, 'Chocolate', '', 150.00, 1);

-- Volcando estructura para tabla agenda_ventas.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('admin','normal') COLLATE utf8mb4_unicode_ci DEFAULT 'normal',
  `activo` tinyint(1) DEFAULT '1',
  `fecha_creacion` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla agenda_ventas.usuarios: ~1 rows (aproximadamente)
INSERT IGNORE INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `activo`, `fecha_creacion`) VALUES
	(1, 'Administrador', 'admin@agenda.com', '$2y$10$9rkS3BOyOI8A3IL.bNP3x.MXzeFSfOnMENQEiY5qtC3H8.z4JK.iy', 'admin', 1, '2026-06-08 10:29:38'),
	(2, 'Martin Soto', 'martin1@cmn.com', '$2y$10$EAfx5YpyaIZQyDlxWYkZheny99NXbHBMIFN3tAHDxBjVGS6xCwkvW', 'normal', 0, '2026-06-09 11:47:49');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
