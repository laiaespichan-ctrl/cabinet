-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-05-2026 a las 21:33:11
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
-- Base de datos: `mi_base_datos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `titulo` varchar(200) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha` date NOT NULL,
  `ciudad` varchar(100) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `eventos`
--

INSERT INTO `eventos` (`id`, `titulo`, `descripcion`, `fecha`, `ciudad`, `fecha_creacion`) VALUES
(5, 'Evento 1', 'Evento de prueba', '2026-05-15', 'ciudad1', '2026-05-24 19:11:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `ciudad` varchar(50) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `preferencias` varchar(20) DEFAULT NULL,
  `imagen` varchar(200) DEFAULT NULL,
  `rol` enum('usuario','admin') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `ciudad`, `edad`, `preferencias`, `imagen`, `rol`) VALUES
(1, '22-09-2005', 'suiefcise@wieuryt', 'asdfghj', 'jkdewnjoewd', 19, 'Ambos', NULL, 'usuario'),
(2, 'hola', 'suiefcise@wieuryt', 'asdfghj', 'jkdewnjoewd', 21, 'Hombre', NULL, 'usuario'),
(3, 'hola', 'suiefcise@wieuryt', 'asdfghj', 'jkdewnjoewd', 18, 'Hombre', 'nightwish-011.jpg', 'admin'),
(4, 'hola', 'suiefcise@wieuryt', '$2y$10$O3efHoDbL1tgDFcjdtnrmuz6Fy/RJJB0L3t5UEvZbh6A94rhIR/8K', 'afwefew', 23, 'Mujer', NULL, 'usuario'),
(5, 'hola', 'suiefcise@wieuryt', '$2y$10$K5Pz8WkGdA6ovrPUx59evOUGU5bX9FJb4TjGB2K5eYBF5jMZxXN8W', 'afwefew', 28, 'Mujer', NULL, 'usuario'),
(6, 'laia', 'laiaespichan@gmail.com', '$2y$10$NGIZIYQEVba07lhPzIOu.uuHVoUZC2snx85TNxBYWmX.yKbr383R6', 'ciudad', 18, 'Ambos', NULL, 'usuario'),
(7, 'laia', 'laiaespichan@gmail.com', '$2y$10$d6sLz7LnRU4v8szw924I2.pifj7znvbyg9B3igHpKiThYs4bdbQ/i', 'ciudad', 20, 'Hombre', NULL, 'usuario'),
(8, 'q', 'w@gmail.com', '$2y$10$0FVXlzj1aQsyQDPm/KBN9upff0hdDJzoPBN5.zopDA7h/HTPS0arS', 'uiop', 18, 'Mujer', NULL, 'usuario'),
(9, 'q', 'w@gmail.com', '$2y$10$TLvXzy.XbJBPURWDuHdSUuRNox0HkErZDOlopfTnKkHNlIHKzUJgm', 'uiop', 18, 'Mujer', 'Imagen1.png', 'admin'),
(10, 'q', 'w@gmail.com', '$2y$10$e5jP9mMBtayHYqBgXMBRzOCL.Zb1xu77eqz9wuOQULGt8gIbhwm16', 'uiop', 18, 'Mujer', NULL, 'usuario'),
(11, 'usuario', 'usuario@gmail.com', '$2y$10$oSZUo4eVqGtpNEkdtWTEGuNd/6.v3R/IFZpfv/0URVGuAZ7hcxXRG', 'ciudad1', 18, 'Mujer', NULL, 'usuario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
