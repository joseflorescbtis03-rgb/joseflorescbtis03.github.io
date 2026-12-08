-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-11-2026 a las 21:40:25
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
-- Base de datos: `tecnomayor`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carrito`
--

CREATE TABLE `carrito` (
  `idCarrito` int(11) NOT NULL,
  `idCatalogo` int(11) DEFAULT NULL,
  `producto` varchar(100) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL,
  `subtotal` int(11) DEFAULT NULL,
  `idUsuario` int(11) NOT NULL,
  `duracion` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carrito`
--

INSERT INTO `carrito` (`idCarrito`, `idCatalogo`, `producto`, `precio`, `cantidad`, `subtotal`, `idUsuario`, `duracion`) VALUES
(2, NULL, 'WhatsApp para la familia', 0, 1, 0, 4, NULL),
(9, NULL, 'qQAQQqq', 140, 2, 280, 11, NULL),
(16, 2, 'WhatsApp para la familia', 0, 1, 0, 1, '3 semanas'),
(17, 3, 'Computadora básica', 0, 1, 0, 1, '3 semanas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `catalogo`
--

CREATE TABLE `catalogo` (
  `idCatalogo` int(11) NOT NULL,
  `producto` varchar(150) NOT NULL,
  `costo` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duracion` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `catalogo`
--

INSERT INTO `catalogo` (`idCatalogo`, `producto`, `costo`, `duracion`) VALUES
(1, 'Uso de celular y aplicaciones', 0.00, '1 mes'),
(2, 'WhatsApp para la familia', 0.00, '3 semanas'),
(3, 'Computadora básica', 0.00, '3 semanas'),
(4, 'Banco en línea y transferencias', 150.00, '1 mes'),
(5, 'Seguridad y prevención de fraudes', 200.00, '2 semanas'),
(6, 'Creación de contenido digital', 250.00, '1 mes');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cursos`
--

CREATE TABLE `cursos` (
  `idRegistro` int(11) NOT NULL,
  `nombreCompleto` varchar(120) DEFAULT NULL,
  `correoElectronico` varchar(100) DEFAULT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `cursos` tinyint(1) DEFAULT NULL,
  `nivelConocimiento` tinyint(1) DEFAULT NULL,
  `idUsuario` int(11) NOT NULL,
  `promedio` decimal(5,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cursos`
--

INSERT INTO `cursos` (`idRegistro`, `nombreCompleto`, `correoElectronico`, `telefono`, `edad`, `cursos`, `nivelConocimiento`, `idUsuario`, `promedio`) VALUES
(1, 'Jose Daniel Flores Sanchez', 'danjfs234@gmail.com', '2461122222', 18, 4, 2, 4, NULL),
(2, 'Jose Daniel Flores Sanchez', 'danjfs234@gmail.com', '2461122222', 18, 2, 1, 4, NULL),
(3, 'Jose Daniel Flores Sanchez', 'danjfs234@gmail.com', '12345678910', 18, 2, 2, 7, NULL),
(4, 'Jose Daniel Flores Sanchez', 'danjfs234@gmail.com', '12345678910', 24, 4, 1, 1, NULL),
(5, 'Jose Daniel Flores Sanchez', 'danjfs234@gmail.com', '12345678910', 28, 3, 1, 1, NULL),
(6, 'jose daniel', 'jose@gmail.com', '12345678910', 20, 1, 1, 10, NULL),
(7, 'jose daniel', 'jose@gmail.com', '12345678910', 20, 1, 2, 1, 90.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `iniciosesion`
--

CREATE TABLE `iniciosesion` (
  `idUsuario` int(11) NOT NULL,
  `nombre` varchar(120) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `contraseña` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `iniciosesion`
--

INSERT INTO `iniciosesion` (`idUsuario`, `nombre`, `correo`, `contraseña`) VALUES
(1, 'Jose Daniel', 'jose@gmail.com', '$2y$10$wx3DcVdy5MY0v0qSZBF97uxe60Su4BIKeJqiI3a.XJIL0RngEe3Su'),
(5, 'josesito flores', 'josesito@gmail.com', '$2y$10$kWsHsRusO7NdLcHagQjmz.HvD.sfh8CrLR0tRYG5movFk40xFUgQ.'),
(6, 'Dani', 'Dani2@gmail.com', '$2y$10$iqJW58mIIVh7ulUrYFGA7uj5HvyOy5Pvzh2l3q6y2YxmxQcHC5Oli'),
(7, 'Daiel', 'Daniel@gmail.com', '$2y$10$PR4e6R5aQX75L9xunUhdvuEFKBYN.FjXKXt8AE2edExuiDSxM1DqK'),
(8, 'Jaxon', 'jaxon@gmail.com', '$2y$10$L.sHQb89bE0fXMKOavOTCuN.luz5kWf6kh.FF5mygnGpO4YmaU.2q'),
(10, 'josesitoo', 'josecitoo@gmail.com', '$2y$10$iBFXv1myHpxEuiUC7IYMW.BBcTzDDt4EoM/AmXI1uZICxkteK7mlm'),
(11, 'Ddd', 'ddd@gmail.com', '$2y$10$o6ycX/aOoXMkt.2YhxEOl.lsasy7Ehrwl8vwHhr8CS4P65t5NOQn.'),
(12, 'Jose Daniel Flores Sánchez', 'joseDaniel@gamil.com', '$2y$10$/A35k4nbsBOk34AWSSQuVO2t3JpSR4N7/VrfUR2mA.7MT8WNGf7ou'),
(13, 'Jaret Tecuapacho', 'JT@gmail.com', '$2y$10$4VjYr20Z.OMUN96VwQgatOSEU5ZjSK8uVXt28PrfbO0pksDjeXKI6');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro`
--

CREATE TABLE `registro` (
  `idUsuario` int(11) NOT NULL,
  `nombreCompleto` varchar(120) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `sexo` tinyint(1) DEFAULT NULL,
  `pais` varchar(50) DEFAULT NULL,
  `contraseña` varchar(255) NOT NULL,
  `mayorEdad` tinyint(1) DEFAULT NULL,
  `tipoUsuario` varchar(30) NOT NULL DEFAULT 'usuario'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `registro`
--

INSERT INTO `registro` (`idUsuario`, `nombreCompleto`, `correo`, `edad`, `sexo`, `pais`, `contraseña`, `mayorEdad`, `tipoUsuario`) VALUES
(1, 'Jose Daniel', 'jose@gmail.com', 18, 1, 'Mexico', '$2y$10$wx3DcVdy5MY0v0qSZBF97uxe60Su4BIKeJqiI3a.XJIL0RngEe3Su', 1, 'usuario'),
(2, 'Jaret', 'jaret@gmail.com', 18, 1, 'EEUU', '$2y$10$0HLpYHIK4bFoFqEy573dSeYs45s/GtWrMA9Fnkd9KlZmWjphvOTku', 1, 'administrador'),
(3, 'julian', 'julian@gmail.com', 18, 1, 'Colombia', '$2y$10$6iwcJxH09e2YcVZ5kZ2QYeI.lnbLETLsTD0eX1EnsWbR4VS/rwy.u', 1, 'usuario'),
(4, 'dani', 'dani@gmail.com', 18, 1, 'Mexico', '$2y$10$gCOnRenWzBcSnzrG3ZBmOehXrbTBA0/QqkhC7jAN9rUK0/Otctwom', 1, 'usuario'),
(5, 'josesito flores', 'josesito@gmail.com', 18, 1, 'Mexico', '$2y$10$kWsHsRusO7NdLcHagQjmz.HvD.sfh8CrLR0tRYG5movFk40xFUgQ.', 1, 'administrador'),
(6, 'Dani', 'Dani2@gmail.com', 18, 1, 'Mexico', '$2y$10$iqJW58mIIVh7ulUrYFGA7uj5HvyOy5Pvzh2l3q6y2YxmxQcHC5Oli', 1, 'usuario'),
(7, 'Daiel', 'Daniel@gmail.com', 18, 1, 'Mexico', '$2y$10$PR4e6R5aQX75L9xunUhdvuEFKBYN.FjXKXt8AE2edExuiDSxM1DqK', 1, 'usuario'),
(8, 'Jaxon', 'jaxon@gmail.com', 18, 1, 'Mexico', '$2y$10$L.sHQb89bE0fXMKOavOTCuN.luz5kWf6kh.FF5mygnGpO4YmaU.2q', 1, 'administrador'),
(9, 'netito', 'netito@gmail.com', 18, 1, 'Mexico', '$2y$10$XmhP/2J2qEPf2B5p8GtzEebICORvvrrswz2IS0TZMAM77m6d/phbK', 1, 'usuario'),
(10, 'josesitoo', 'josecitoo@gmail.com', 24, 1, 'Mexico', '$2y$10$iBFXv1myHpxEuiUC7IYMW.BBcTzDDt4EoM/AmXI1uZICxkteK7mlm', 1, 'usuario'),
(11, 'Ddd', 'ddd@gmail.com', 18, 1, 'EEUU', '$2y$10$o6ycX/aOoXMkt.2YhxEOl.lsasy7Ehrwl8vwHhr8CS4P65t5NOQn.', 1, 'administrador'),
(12, 'Jose Daniel Flores Sánchez', 'joseDaniel@gamil.com', 18, 1, 'Mexico', '$2y$10$/A35k4nbsBOk34AWSSQuVO2t3JpSR4N7/VrfUR2mA.7MT8WNGf7ou', 1, 'administrador'),
(13, 'Jaret Tecuapacho', 'JT@gmail.com', 18, 1, 'EEUU', '$2y$10$4VjYr20Z.OMUN96VwQgatOSEU5ZjSK8uVXt28PrfbO0pksDjeXKI6', 1, 'usuario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD PRIMARY KEY (`idCarrito`),
  ADD UNIQUE KEY `uq_carrito_usuario_catalogo` (`idUsuario`,`idCatalogo`),
  ADD KEY `fk_carrito_catalogo` (`idCatalogo`);

--
-- Indices de la tabla `catalogo`
--
ALTER TABLE `catalogo`
  ADD PRIMARY KEY (`idCatalogo`);

--
-- Indices de la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`idRegistro`),
  ADD KEY `fk_cursos_registro` (`idUsuario`);

--
-- Indices de la tabla `iniciosesion`
--
ALTER TABLE `iniciosesion`
  ADD PRIMARY KEY (`idUsuario`);

--
-- Indices de la tabla `registro`
--
ALTER TABLE `registro`
  ADD PRIMARY KEY (`idUsuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carrito`
--
ALTER TABLE `carrito`
  MODIFY `idCarrito` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `catalogo`
--
ALTER TABLE `catalogo`
  MODIFY `idCatalogo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `cursos`
--
ALTER TABLE `cursos`
  MODIFY `idRegistro` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `registro`
--
ALTER TABLE `registro`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carrito`
--
ALTER TABLE `carrito`
  ADD CONSTRAINT `fk_carrito_catalogo` FOREIGN KEY (`idCatalogo`) REFERENCES `catalogo` (`idCatalogo`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_carrito_registro` FOREIGN KEY (`idUsuario`) REFERENCES `registro` (`idUsuario`);

--
-- Filtros para la tabla `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `fk_cursos_registro` FOREIGN KEY (`idUsuario`) REFERENCES `registro` (`idUsuario`);

--
-- Filtros para la tabla `iniciosesion`
--
ALTER TABLE `iniciosesion`
  ADD CONSTRAINT `fk_inicio_registro` FOREIGN KEY (`idUsuario`) REFERENCES `registro` (`idUsuario`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
