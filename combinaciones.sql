-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-10-2025 a las 16:16:51
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `combinaciones`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `combinaciones`
--

CREATE TABLE `combinaciones` (
  `id_combinacion` int(11) NOT NULL,
  `id_prenda_base` int(11) NOT NULL,
  `id_prenda_combinada` int(11) NOT NULL,
  `nivel` enum('excelente','buena','aceptable') DEFAULT 'buena'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `combinaciones`
--

INSERT INTO `combinaciones` (`id_combinacion`, `id_prenda_base`, `id_prenda_combinada`, `nivel`) VALUES
(1, 1, 7, 'excelente'),
(2, 1, 12, 'buena'),
(3, 2, 7, 'excelente'),
(4, 3, 8, 'excelente'),
(5, 3, 12, 'buena'),
(6, 4, 9, 'excelente'),
(7, 5, 10, 'excelente'),
(8, 6, 11, 'buena'),
(9, 2, 12, 'aceptable'),
(10, 5, 11, 'buena'),
(11, 6, 8, 'aceptable'),
(12, 1, 8, 'aceptable');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prendas`
--

CREATE TABLE `prendas` (
  `id_prenda` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` enum('superior','inferior') DEFAULT NULL,
  `genero` enum('masculino','femenino','unisex') DEFAULT NULL,
  `color_principal` varchar(50) DEFAULT NULL,
  `talla` varchar(10) DEFAULT NULL,
  `estilo` enum('casual','formal','deportivo','urbano','elegante') DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `precio` float(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prendas`
--

INSERT INTO `prendas` (`id_prenda`, `nombre`, `categoria`, `genero`, `color_principal`, `talla`, `estilo`, `imagen`, `precio`) VALUES
(1, 'Camisa blanca', 'inferior', 'masculino', 'blanco', 'M', 'formal', 'product_1.jpg', 80.00),
(2, 'Camisa celeste', 'superior', 'masculino', 'celeste', 'L', 'formal', 'product_2.jpg', 120.00),
(3, 'Polera negra', 'superior', 'unisex', 'negro', 'M', 'casual', 'product_3.jpg', 190.00),
(4, 'Polera deportiva roja', 'superior', 'unisex', 'rojo', 'M', 'deportivo', 'product_4.jpg', 150.00),
(5, 'Blusa beige', 'superior', 'femenino', 'beige', 'S', 'elegante', 'product_5.jpg', 60.00),
(6, 'Top urbano gris', 'inferior', 'femenino', 'gris', 'S', 'urbano', 'product_6.jpg', 85.00),
(7, 'Pantalón de vestir negro', 'inferior', 'masculino', 'negro', 'L', 'formal', 'product_7.jpg', 90.00),
(8, 'Jean azul', 'inferior', 'unisex', 'azul', 'M', 'casual', 'product_8.jpg', 100.00),
(9, 'Short deportivo gris', 'inferior', 'unisex', 'gris', 'M', 'deportivo', 'product_9.jpg', 80.00),
(10, 'Falda elegante blanca', 'inferior', 'femenino', 'blanco', 'S', 'elegante', 'product_10.jpg', 90.00),
(11, 'Pantalón urbano negro', 'inferior', 'femenino', 'negro', 'M', 'urbano', 'product_11.jpg', 120.00),
(12, 'Pantalón beige', 'inferior', 'masculino', 'beige', 'L', 'casual', 'product_12.jpg', 110.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `usuario`, `password`) VALUES
(1, 'Administrador', 'admin', '$2y$10$bVWTQ0yUBtgeYLhwFcgunej23yZImPX1nYDZa0gDJzx7HmnAqzSXu');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `combinaciones`
--
ALTER TABLE `combinaciones`
  ADD PRIMARY KEY (`id_combinacion`),
  ADD KEY `id_prenda_base` (`id_prenda_base`),
  ADD KEY `id_prenda_combinada` (`id_prenda_combinada`);

--
-- Indices de la tabla `prendas`
--
ALTER TABLE `prendas`
  ADD PRIMARY KEY (`id_prenda`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `combinaciones`
--
ALTER TABLE `combinaciones`
  MODIFY `id_combinacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `prendas`
--
ALTER TABLE `prendas`
  MODIFY `id_prenda` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `combinaciones`
--
ALTER TABLE `combinaciones`
  ADD CONSTRAINT `combinaciones_ibfk_1` FOREIGN KEY (`id_prenda_base`) REFERENCES `prendas` (`id_prenda`) ON DELETE CASCADE,
  ADD CONSTRAINT `combinaciones_ibfk_2` FOREIGN KEY (`id_prenda_combinada`) REFERENCES `prendas` (`id_prenda`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
