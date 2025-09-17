-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 20-03-2023 a las 17:31:45
-- Versión del servidor: 10.4.25-MariaDB
-- Versión de PHP: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `votaciones1`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `aprendises`
--

CREATE TABLE `aprendises` (
  `doc` int(20) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `ficha` int(10) NOT NULL,
  `voto` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `aprendises`
--

INSERT INTO `aprendises` (`doc`, `nombre`, `apellido`, `ficha`, `voto`) VALUES
(1010238650, 'omar', 'barreto', 797954, 0),
(123, 'omar', 'barreto', 5444, 0),
(30, '', '', 5, 0),
(301, '', '', 5, 0),
(159, 'oki', 'iko', 4, 0),
(1598, 'oki', 'iko', 4, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opciones`
--

CREATE TABLE `opciones` (
  `nombre` varchar(50) COLLATE utf8_spanish_ci NOT NULL,
  `contador` int(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `opciones`
--

INSERT INTO `opciones` (`nombre`, `contador`) VALUES
('maradona', 2),
('pele', 10),
('messi', 0),
('duki', 0),
('jordi', 0),
('blanco', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `num_documento` int(20) NOT NULL,
  `nombre` varchar(150) COLLATE utf8_spanish_ci NOT NULL,
  `ficha` int(15) NOT NULL,
  `programa` varchar(150) COLLATE utf8_spanish_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`num_documento`, `nombre`, `ficha`, `programa`) VALUES
(1001093955, 'Eider Hernandez', 2557679, 'Programacion de Software'),
(100109395, 'Fabian Hernandez', 2557679, 'poo'),
(100109849, 'gasgasgag', 2147483647, '6a854g96asg'),
(1001093956, 'Fabian Hernandez', 2557679, 'Programacion'),
(1001093957, 'Fabian Hernandez', 2557679, 'Programacion'),
(30, 'asfasdf', 4524, '5');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `yavotaron`
--

CREATE TABLE `yavotaron` (
  `doc` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `yavotaron`
--

INSERT INTO `yavotaron` (`doc`) VALUES
(30),
(30);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
