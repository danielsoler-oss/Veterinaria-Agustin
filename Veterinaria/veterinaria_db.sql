-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-08-2026 a las 04:32:35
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
-- Base de datos: `veterinaria_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mascotas`
--

CREATE TABLE `mascotas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `especie` varchar(50) NOT NULL,
  `raza` varchar(100) NOT NULL,
  `edad` int(11) NOT NULL,
  `peso` decimal(5,2) NOT NULL,
  `color_senas` varchar(255) NOT NULL,
  `responsable` varchar(150) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mascotas`
--

INSERT INTO `mascotas` (`id`, `nombre`, `especie`, `raza`, `edad`, `peso`, `color_senas`, `responsable`, `telefono`, `fecha_registro`) VALUES
(1, 'Frida', 'Canino', 'Terry', 5, 10.20, 'Blanca', 'Daniel', '5678-0989', '2026-07-23 02:44:22'),
(2, 'Bruno', 'Canino', 'Sharpei', 4, 12.50, 'Cafe', 'Agustin', '9078-4532', '2026-07-23 03:16:42'),
(3, 'Max', 'Canino', 'Pastor Aleman', 5, 12.50, 'Cafe manchas de negro', 'Carlos', '1234-7890', '2026-07-29 01:19:59'),
(4, 'Chepita', 'Ave', 'Perico', 3, 24.00, 'Verde', 'Alejandra', '2344-9088', '2026-07-30 00:11:38'),
(5, 'Laica', 'Felino', 'Domestico', 2, 12.00, 'Gris', 'Jose', '7655-2312', '2026-07-30 00:13:31'),
(6, 'Pelusa', 'Canino', 'Hosky', 5, 12.50, 'Blanco', 'Antony', '5677-3243', '2026-07-30 00:15:08');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `mascotas`
--
ALTER TABLE `mascotas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
