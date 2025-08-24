-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 08-08-2024 a las 02:27:09
-- Versión del servidor: 8.2.0
-- Versión de PHP: 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `vinotinto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cant_habit`
--

DROP TABLE IF EXISTS `cant_habit`;
CREATE TABLE IF NOT EXISTS `cant_habit` (
  `id_cant_habit` int NOT NULL AUTO_INCREMENT,
  `id_reserva` int NOT NULL,
  `id_tipo_habitacion` int NOT NULL,
  `cantidad` int NOT NULL,
  PRIMARY KEY (`id_cant_habit`),
  KEY `id_reserva` (`id_reserva`),
  KEY `id_tipo_habitacion` (`id_tipo_habitacion`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `formulario_datos`
--

DROP TABLE IF EXISTS `formulario_datos`;
CREATE TABLE IF NOT EXISTS `formulario_datos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `apellido` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ci` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `telefono` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `correo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nombre1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `apellido1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitacion`
--

DROP TABLE IF EXISTS `habitacion`;
CREATE TABLE IF NOT EXISTS `habitacion` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `nro` int NOT NULL,
  `piso` int NOT NULL,
  `id_tipo_habitacion` int NOT NULL,
  `id_reserva` int DEFAULT NULL,
  `estado` enum('libre','ocupada') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'libre',
  PRIMARY KEY (`ID`),
  KEY `id_tipo_habitacion` (`id_tipo_habitacion`),
  KEY `id_reserva` (`id_reserva`)
) ENGINE=InnoDB AUTO_INCREMENT=106 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `habitacion`
--

INSERT INTO `habitacion` (`ID`, `nro`, `piso`, `id_tipo_habitacion`, `id_reserva`, `estado`) VALUES
(1, 1, 1, 1, NULL, 'libre'),
(2, 2, 1, 1, NULL, 'libre'),
(3, 3, 1, 1, NULL, 'libre'),
(4, 4, 1, 1, NULL, 'libre'),
(5, 5, 1, 1, NULL, 'libre'),
(6, 6, 1, 1, NULL, 'libre'),
(7, 7, 1, 1, 291, 'ocupada'),
(8, 8, 1, 1, 291, 'ocupada'),
(9, 9, 1, 1, NULL, 'libre'),
(10, 10, 1, 1, NULL, 'libre'),
(11, 11, 1, 2, NULL, 'libre'),
(12, 12, 1, 2, NULL, 'libre'),
(13, 13, 1, 2, NULL, 'libre'),
(14, 14, 1, 2, NULL, 'libre'),
(15, 15, 1, 2, NULL, 'libre'),
(16, 16, 1, 2, NULL, 'libre'),
(17, 17, 1, 2, NULL, 'libre'),
(18, 18, 1, 2, NULL, 'libre'),
(19, 19, 1, 2, NULL, 'libre'),
(20, 20, 1, 2, NULL, 'libre'),
(21, 21, 1, 3, NULL, 'libre'),
(22, 22, 1, 3, NULL, 'libre'),
(23, 23, 1, 3, NULL, 'libre'),
(24, 24, 1, 3, NULL, 'libre'),
(25, 25, 1, 3, NULL, 'libre'),
(26, 26, 1, 3, NULL, 'libre'),
(27, 27, 1, 3, NULL, 'libre'),
(28, 28, 1, 3, NULL, 'libre'),
(29, 29, 1, 3, NULL, 'libre'),
(30, 30, 1, 3, NULL, 'libre'),
(31, 31, 2, 1, 292, 'ocupada'),
(32, 32, 2, 1, NULL, 'libre'),
(33, 33, 2, 1, 295, 'ocupada'),
(34, 34, 2, 1, NULL, 'libre'),
(35, 35, 2, 1, NULL, 'libre'),
(36, 36, 2, 1, NULL, 'libre'),
(37, 37, 2, 1, NULL, 'libre'),
(38, 38, 2, 1, NULL, 'libre'),
(39, 39, 2, 1, 301, 'ocupada'),
(40, 40, 2, 1, 303, 'ocupada'),
(41, 41, 2, 2, NULL, 'libre'),
(42, 42, 2, 2, NULL, 'libre'),
(43, 43, 2, 2, NULL, 'libre'),
(44, 44, 2, 2, NULL, 'libre'),
(45, 45, 2, 2, NULL, 'libre'),
(46, 46, 2, 2, 293, 'ocupada'),
(47, 47, 2, 2, NULL, 'libre'),
(48, 48, 2, 2, NULL, 'libre'),
(49, 49, 2, 2, NULL, 'libre'),
(50, 50, 2, 2, NULL, 'libre'),
(51, 51, 2, 3, NULL, 'libre'),
(52, 52, 2, 3, NULL, 'libre'),
(53, 53, 2, 3, NULL, 'libre'),
(54, 54, 2, 3, NULL, 'libre'),
(55, 55, 2, 3, NULL, 'libre'),
(56, 56, 2, 3, NULL, 'libre'),
(57, 57, 2, 3, NULL, 'libre'),
(58, 58, 2, 3, NULL, 'libre'),
(59, 59, 2, 3, NULL, 'libre'),
(60, 60, 2, 3, NULL, 'libre'),
(61, 61, 3, 1, NULL, 'libre'),
(62, 62, 3, 1, NULL, 'libre'),
(63, 63, 3, 1, 294, 'ocupada'),
(64, 64, 3, 1, NULL, 'libre'),
(65, 65, 3, 1, NULL, 'libre'),
(66, 66, 3, 1, NULL, 'libre'),
(67, 67, 3, 1, NULL, 'libre'),
(68, 68, 3, 1, NULL, 'libre'),
(69, 69, 3, 1, NULL, 'libre'),
(70, 70, 3, 1, NULL, 'libre'),
(71, 71, 3, 2, NULL, 'libre'),
(72, 72, 3, 2, NULL, 'libre'),
(73, 73, 3, 2, NULL, 'libre'),
(74, 74, 3, 2, NULL, 'libre'),
(75, 75, 3, 2, NULL, 'libre'),
(76, 76, 3, 2, NULL, 'libre'),
(77, 77, 3, 2, NULL, 'libre'),
(78, 78, 3, 2, NULL, 'libre'),
(79, 79, 3, 2, NULL, 'libre'),
(80, 80, 3, 2, NULL, 'libre'),
(81, 81, 3, 3, NULL, 'libre'),
(82, 82, 3, 3, NULL, 'libre'),
(83, 83, 3, 3, NULL, 'libre'),
(84, 84, 3, 3, NULL, 'libre'),
(85, 85, 3, 3, NULL, 'libre'),
(86, 86, 3, 3, NULL, 'libre'),
(87, 87, 3, 3, 293, 'ocupada'),
(88, 88, 3, 3, NULL, 'libre'),
(89, 89, 3, 3, 293, 'ocupada'),
(90, 90, 3, 3, NULL, 'libre');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `huesped`
--

DROP TABLE IF EXISTS `huesped`;
CREATE TABLE IF NOT EXISTS `huesped` (
  `Ci` int NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `apellido` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `telefono` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `correo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`Ci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `huesped`
--

INSERT INTO `huesped` (`Ci`, `nombre`, `apellido`, `telefono`, `correo`) VALUES
(21212, 'edwin', 'rodriguez', '04122222971582', '12@qe3.com'),
(6612626, 'carla', 'rodriguez', '262525', 'carla@carla.com'),
(12345678, 'Juan', 'Pérez', '04121234567', 'juan.perez@example.com'),
(23456789, 'Ana', 'Gómez', '04122345678', 'ana.gomez@example.com'),
(23612615, 'luis', 'perez', '2683558', 'luisluis.com'),
(29668894, 'Edwin', 'Rodriguez', '04122971582', 'edwin@gmail.com'),
(30870923, 'Daniel', 'Hernández', '04147918440', 'daniel@gmail.com'),
(34567890, 'Luis', 'Martínez', '04123456789', 'luis.martinez@example.com'),
(45678901, 'María', 'López', '04124567890', 'maria.lopez@example.com'),
(56789012, 'Carlos', 'Hernández', '04125678905', 'carlos.hernandez@example.com'),
(67890123, 'Laura', 'Ramírez', '04126789012', 'laura.ramirez@example.com'),
(89012345, 'Sofia', 'Fernández', '04128901234', 'sofia.fernandez@example.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pago`
--

DROP TABLE IF EXISTS `pago`;
CREATE TABLE IF NOT EXISTS `pago` (
  `nro_referencia` int NOT NULL AUTO_INCREMENT,
  `id_reserva` int NOT NULL,
  `metodo_pago` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `monto_total` int DEFAULT NULL,
  PRIMARY KEY (`nro_referencia`),
  KEY `pago_id_reserva` (`id_reserva`)
) ENGINE=InnoDB AUTO_INCREMENT=315 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pago`
--

INSERT INTO `pago` (`nro_referencia`, `id_reserva`, `metodo_pago`, `monto_total`) VALUES
(305, 291, 'transferencia bancaria', 60),
(306, 292, 'transferencia bancaria', 10),
(307, 293, 'tarjeta de credito', 105),
(308, 294, 'tarjeta de credito', 30),
(309, 295, 'tarjeta de credito', 20),
(313, 301, 'tarjeta de credito', 10),
(314, 303, 'tarjeta de credito', 22);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `planes_promociones`
--

DROP TABLE IF EXISTS `planes_promociones`;
CREATE TABLE IF NOT EXISTS `planes_promociones` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Nombre` text NOT NULL,
  `Descripcion` text NOT NULL,
  `Precio` int NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `planes_promociones`
--

INSERT INTO `planes_promociones` (`ID`, `Nombre`, `Descripcion`, `Precio`) VALUES
(1, '2x1', '2 habitaciones al precio de 1', 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reserva`
--

DROP TABLE IF EXISTS `reserva`;
CREATE TABLE IF NOT EXISTS `reserva` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Fecha_llegada` date NOT NULL,
  `Fecha_salida` date NOT NULL,
  `nro_adultos` int NOT NULL,
  `nro_niños` int DEFAULT NULL,
  `estado` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `total_habitaciones` int NOT NULL,
  `id_huesped` int NOT NULL,
  `id_plan` int DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `fk_reserva_id_huesped` (`id_huesped`),
  KEY `fk_reserva_id_plan` (`id_plan`)
) ENGINE=InnoDB AUTO_INCREMENT=304 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reserva`
--

INSERT INTO `reserva` (`ID`, `Fecha_llegada`, `Fecha_salida`, `nro_adultos`, `nro_niños`, `estado`, `total_habitaciones`, `id_huesped`, `id_plan`) VALUES
(291, '2024-09-07', '2024-09-08', 11, 1, 'procesada', 2, 21212, NULL),
(292, '2024-08-06', '2024-08-28', 1, 0, 'procesada', 1, 23456789, NULL),
(293, '2024-08-06', '2024-08-29', 12, 0, 'procesada', 3, 56789012, NULL),
(294, '2024-08-07', '2024-09-07', 1, 1, 'procesada', 1, 21212, NULL),
(295, '2024-09-06', '2024-09-07', 11, 0, 'procesada', 1, 56789012, NULL),
(301, '3333-03-31', '4444-04-04', 1, 1, 'procesada', 1, 21212, NULL),
(303, '3333-03-31', '4444-04-04', 4, 0, 'procesada', 1, 29668894, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservaservicio`
--

DROP TABLE IF EXISTS `reservaservicio`;
CREATE TABLE IF NOT EXISTS `reservaservicio` (
  `id_reserva` int NOT NULL,
  `id_servicio` int NOT NULL,
  PRIMARY KEY (`id_reserva`,`id_servicio`),
  KEY `id_servicio` (`id_servicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reservaservicio`
--

INSERT INTO `reservaservicio` (`id_reserva`, `id_servicio`) VALUES
(294, 1),
(295, 2),
(291, 18),
(291, 19),
(293, 23),
(303, 25);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

DROP TABLE IF EXISTS `servicios`;
CREATE TABLE IF NOT EXISTS `servicios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `tipo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `precio` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `servicios`
--

INSERT INTO `servicios` (`id`, `nombre`, `descripcion`, `tipo`, `precio`) VALUES
(1, 'Recepción 24 horas', 'Atención al cliente disponible las 24 horas del día', 'Alojamiento', 20),
(2, 'Servicio de habitaciones', 'Entrega de comida y bebidas en la habitación', ' servicios', 10),
(17, 'Recepción 24 horas', 'Atención al cliente disponible las 24 horas del día', 'Alojamiento', 20),
(18, 'Servicio de habitaciones', 'Entrega de comida y bebidas en la habitación', 'Alojamiento', 10),
(19, 'Gimnasio', 'Acceso a instalaciones de fitness', 'Bienestar', 30),
(20, 'Desayuno', 'Desayuno incluido', 'Alimentación', 15),
(21, 'Almuerzo', 'Almuerzo incluido', 'Alimentación', 15),
(22, 'Cena', 'Cena incluida', 'Alimentación', 20),
(23, 'Parking', 'Estacionamiento cubierto', 'Servicios', 25),
(24, 'Masajes', 'Sesiones de masajes relajantes', 'Bienestar', 45),
(25, 'Servicio de lavandería', 'Lavado y planchado de ropa', 'Servicios', 12),
(26, 'Transporte al aeropuerto', 'Servicio de transporte hacia el aeropuerto', 'Transporte', 50);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_habitacion`
--

DROP TABLE IF EXISTS `tipo_habitacion`;
CREATE TABLE IF NOT EXISTS `tipo_habitacion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tipo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `total_habitaciones` int DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_habitacion`
--

INSERT INTO `tipo_habitacion` (`id`, `tipo`, `precio`, `total_habitaciones`, `descripcion`) VALUES
(1, 'individual', 10.00, 20, 'habitación básica para una persona'),
(2, 'doble', 20.00, 20, 'habitación ideal para una pareja de personas'),
(3, 'suit', 50.00, 20, 'habitación espaciosa para una cantidad de 5 a 7 personas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

DROP TABLE IF EXISTS `usuario`;
CREATE TABLE IF NOT EXISTS `usuario` (
  `username` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pass` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `correo` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `nivel` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `id_huesped` int NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`username`, `pass`, `correo`, `nivel`, `id_huesped`) VALUES
('21', '21', '12@qe3.com', 'huesped', 21212),
('edwin12', '123', 'edwin@gmail.com', 'huesped', 29668894),
('profe', '123', 'profe@profe.com', 'empleado', 123456);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `pago`
--
ALTER TABLE `pago`
  ADD CONSTRAINT `pago_id_reserva` FOREIGN KEY (`id_reserva`) REFERENCES `reserva` (`ID`);

--
-- Filtros para la tabla `reserva`
--
ALTER TABLE `reserva`
  ADD CONSTRAINT `fk_reserva_id_huesped` FOREIGN KEY (`id_huesped`) REFERENCES `huesped` (`Ci`),
  ADD CONSTRAINT `fk_reserva_id_plan` FOREIGN KEY (`id_plan`) REFERENCES `planes_promociones` (`ID`);

--
-- Filtros para la tabla `reservaservicio`
--
ALTER TABLE `reservaservicio`
  ADD CONSTRAINT `reservaservicio_ibfk_1` FOREIGN KEY (`id_reserva`) REFERENCES `reserva` (`ID`),
  ADD CONSTRAINT `reservaservicio_ibfk_2` FOREIGN KEY (`id_servicio`) REFERENCES `servicios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
