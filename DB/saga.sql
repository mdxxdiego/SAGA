-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-07-2026 a las 23:50:07
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `saga`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cantones`
--

CREATE TABLE `cantones` (
  `id` int(11) NOT NULL,
  `nombre_canton` varchar(100) NOT NULL,
  `id_provincia` int(11) DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cantones`
--

INSERT INTO `cantones` (`id`, `nombre_canton`, `id_provincia`, `estado`) VALUES
(1, 'Cuenca', 1, 'Activo'),
(2, 'Girón', 1, 'Activo'),
(3, 'Gualaceo', 1, 'Activo'),
(4, 'Chordeleg', 1, 'Activo'),
(5, 'El Pan', 1, 'Activo'),
(6, 'Sevilla de Oro', 1, 'Activo'),
(7, 'Paute', 1, 'Activo'),
(8, 'Sígsig', 1, 'Activo'),
(9, 'Nabón', 1, 'Activo'),
(10, 'Santa Isabel', 1, 'Activo'),
(11, 'Pucará', 1, 'Activo'),
(12, 'San Fernando', 1, 'Activo'),
(13, 'Oña', 1, 'Activo'),
(14, 'Guachapala', 1, 'Activo'),
(15, 'Camilo Ponce Enríquez', 1, 'Activo'),
(16, 'Guaranda', 2, 'Activo'),
(17, 'Chillanes', 2, 'Activo'),
(18, 'Chimbo', 2, 'Activo'),
(19, 'Echeandía', 2, 'Activo'),
(20, 'San Miguel', 2, 'Activo'),
(21, 'Caluma', 2, 'Activo'),
(22, 'Las Naves', 2, 'Activo'),
(23, 'Azogues', 3, 'Activo'),
(24, 'Biblián', 3, 'Activo'),
(25, 'Cañar', 3, 'Activo'),
(26, 'La Troncal', 3, 'Activo'),
(27, 'El Tambo', 3, 'Activo'),
(28, 'Déleg', 3, 'Activo'),
(29, 'Suscal', 3, 'Activo'),
(30, 'Tulcán', 4, 'Activo'),
(31, 'Bolívar', 4, 'Activo'),
(32, 'Espejo', 4, 'Activo'),
(33, 'Mira', 4, 'Activo'),
(34, 'Montúfar', 4, 'Activo'),
(35, 'San Pedro de Huaca', 4, 'Activo'),
(36, 'Riobamba', 5, 'Activo'),
(37, 'Alausí', 5, 'Activo'),
(38, 'Colta', 5, 'Activo'),
(39, 'Chambo', 5, 'Activo'),
(40, 'Chunchi', 5, 'Activo'),
(41, 'Guamote', 5, 'Activo'),
(42, 'Guano', 5, 'Activo'),
(43, 'Pallatanga', 5, 'Activo'),
(44, 'Penipe', 5, 'Activo'),
(45, 'Cumandá', 5, 'Activo'),
(46, 'Latacunga', 6, 'Activo'),
(47, 'La Maná', 6, 'Activo'),
(48, 'Pangua', 6, 'Activo'),
(49, 'Pujilí', 6, 'Activo'),
(50, 'Salcedo', 6, 'Activo'),
(51, 'Saquisilí', 6, 'Activo'),
(52, 'Sigchos', 6, 'Activo'),
(53, 'Machala', 7, 'Activo'),
(54, 'Arenillas', 7, 'Activo'),
(55, 'Atahualpa', 7, 'Activo'),
(56, 'Balsas', 7, 'Activo'),
(57, 'Chilla', 7, 'Activo'),
(58, 'El Guabo', 7, 'Activo'),
(59, 'Huaquillas', 7, 'Activo'),
(60, 'Las Lajas', 7, 'Activo'),
(61, 'Marcabelí', 7, 'Activo'),
(62, 'Pasaje', 7, 'Activo'),
(63, 'Piñas', 7, 'Activo'),
(64, 'Portovelo', 7, 'Activo'),
(65, 'Santa Rosa', 7, 'Activo'),
(66, 'Zaruma', 7, 'Activo'),
(67, 'Esmeraldas', 8, 'Activo'),
(68, 'Atacames', 8, 'Activo'),
(69, 'Eloy Alfaro', 8, 'Activo'),
(70, 'Muisne', 8, 'Activo'),
(71, 'Quinindé', 8, 'Activo'),
(72, 'San Lorenzo', 8, 'Activo'),
(73, 'Rioverde', 8, 'Activo'),
(74, 'San Cristóbal', 9, 'Activo'),
(75, 'Isabela', 9, 'Activo'),
(76, 'Santa Cruz', 9, 'Activo'),
(77, 'Guayaquil', 10, 'Activo'),
(78, 'Alfredo Baquerizo Moreno (Juján)', 10, 'Activo'),
(79, 'Balao', 10, 'Activo'),
(80, 'Balzar', 10, 'Activo'),
(81, 'Colimes', 10, 'Activo'),
(82, 'Daule', 10, 'Activo'),
(83, 'Durán', 10, 'Activo'),
(84, 'El Empalme', 10, 'Activo'),
(85, 'El Triunfo', 10, 'Activo'),
(86, 'Milagro', 10, 'Activo'),
(87, 'Naranjal', 10, 'Activo'),
(88, 'Naranjito', 10, 'Activo'),
(89, 'Palestina', 10, 'Activo'),
(90, 'Pedro Carbo', 10, 'Activo'),
(91, 'Samborondón', 10, 'Activo'),
(92, 'Santa Lucía', 10, 'Activo'),
(93, 'Salitre', 10, 'Activo'),
(94, 'San Jacinto de Yaguachi', 10, 'Activo'),
(95, 'Simón Bolívar', 10, 'Activo'),
(96, 'Coronel Marcelino Maridueña', 10, 'Activo'),
(97, 'Lomas de Sargentillo', 10, 'Activo'),
(98, 'Nobol', 10, 'Activo'),
(99, 'General Antonio Elizalde (Bucay)', 10, 'Activo'),
(100, 'Isidro Ayora', 10, 'Activo'),
(101, 'Playas', 10, 'Activo'),
(102, 'Ibarra', 11, 'Activo'),
(103, 'Antonio Ante', 11, 'Activo'),
(104, 'Cotacachi', 11, 'Activo'),
(105, 'Otavalo', 11, 'Activo'),
(106, 'Pimampiro', 11, 'Activo'),
(107, 'San Miguel de Urcuquí', 11, 'Activo'),
(108, 'Loja', 12, 'Activo'),
(109, 'Calvas', 12, 'Activo'),
(110, 'Catamayo', 12, 'Activo'),
(111, 'Celica', 12, 'Activo'),
(112, 'Chaguarpamba', 12, 'Activo'),
(113, 'Espíndola', 12, 'Activo'),
(114, 'Gonzanamá', 12, 'Activo'),
(115, 'Macará', 12, 'Activo'),
(116, 'Paltas', 12, 'Activo'),
(117, 'Puyango', 12, 'Activo'),
(118, 'Saraguro', 12, 'Activo'),
(119, 'Sozoranga', 12, 'Activo'),
(120, 'Zapotillo', 12, 'Activo'),
(121, 'Pindal', 12, 'Activo'),
(122, 'Quilanga', 12, 'Activo'),
(123, 'Olmedo', 12, 'Activo'),
(124, 'Babahoyo', 13, 'Activo'),
(125, 'Baba', 13, 'Activo'),
(126, 'Montalvo', 13, 'Activo'),
(127, 'Puebloviejo', 13, 'Activo'),
(128, 'Quevedo', 13, 'Activo'),
(129, 'Urdaneta', 13, 'Activo'),
(130, 'Ventanas', 13, 'Activo'),
(131, 'Vinces', 13, 'Activo'),
(132, 'Palenque', 13, 'Activo'),
(133, 'Buena Fe', 13, 'Activo'),
(134, 'Valencia', 13, 'Activo'),
(135, 'Mocache', 13, 'Activo'),
(136, 'Quinsaloma', 13, 'Activo'),
(137, 'Portoviejo', 14, 'Activo'),
(138, 'Bolívar', 14, 'Activo'),
(139, 'Chone', 14, 'Activo'),
(140, 'El Carmen', 14, 'Activo'),
(141, 'Flavio Alfaro', 14, 'Activo'),
(142, 'Jipijapa', 14, 'Activo'),
(143, 'Junín', 14, 'Activo'),
(144, 'Manta', 14, 'Activo'),
(145, 'Montecristi', 14, 'Activo'),
(146, 'Paján', 14, 'Activo'),
(147, 'Pichincha', 14, 'Activo'),
(148, 'Rocafuerte', 14, 'Activo'),
(149, 'Santa Ana', 14, 'Activo'),
(150, 'Sucre', 14, 'Activo'),
(151, 'Tosagua', 14, 'Activo'),
(152, '24 de Mayo', 14, 'Activo'),
(153, 'Pedernales', 14, 'Activo'),
(154, 'Olmedo', 14, 'Activo'),
(155, 'Puerto López', 14, 'Activo'),
(156, 'Jama', 14, 'Activo'),
(157, 'Jaramijó', 14, 'Activo'),
(158, 'San Vicente', 14, 'Activo'),
(159, 'Morona', 15, 'Activo'),
(160, 'Gualaquiza', 15, 'Activo'),
(161, 'Limón Indanza', 15, 'Activo'),
(162, 'Palora', 15, 'Activo'),
(163, 'Santiago', 15, 'Activo'),
(164, 'Sucúa', 15, 'Activo'),
(165, 'Huamboya', 15, 'Activo'),
(166, 'San Juan Bosco', 15, 'Activo'),
(167, 'Taisha', 15, 'Activo'),
(168, 'Logroño', 15, 'Activo'),
(169, 'Pablo Sexto', 15, 'Activo'),
(170, 'Tiwintza', 15, 'Activo'),
(171, 'Tena', 16, 'Activo'),
(172, 'Archidona', 16, 'Activo'),
(173, 'El Chaco', 16, 'Activo'),
(174, 'Quijos', 16, 'Activo'),
(175, 'Carlos Julio Arosemena Tola', 16, 'Activo'),
(176, 'Orellana', 17, 'Activo'),
(177, 'Aguarico', 17, 'Activo'),
(178, 'La Joya de los Sachas', 17, 'Activo'),
(179, 'Loreto', 17, 'Activo'),
(180, 'Pastaza', 18, 'Activo'),
(181, 'Mera', 18, 'Activo'),
(182, 'Santa Clara', 18, 'Activo'),
(183, 'Arajuno', 18, 'Activo'),
(184, 'Quito', 19, 'Activo'),
(185, 'Cayambe', 19, 'Activo'),
(186, 'Mejía', 19, 'Activo'),
(187, 'Pedro Moncayo', 19, 'Activo'),
(188, 'Rumiñahui', 19, 'Activo'),
(189, 'San Miguel de los Bancos', 19, 'Activo'),
(190, 'Pedro Vicente Maldonado', 19, 'Activo'),
(191, 'Puerto Quito', 19, 'Activo'),
(192, 'Santa Elena', 20, 'Activo'),
(193, 'La Libertad', 20, 'Activo'),
(194, 'Salinas', 20, 'Activo'),
(195, 'Santo Domingo', 21, 'Activo'),
(196, 'La Concordia', 21, 'Activo'),
(197, 'Lago Agrio', 22, 'Activo'),
(198, 'Gonzalo Pizarro', 22, 'Activo'),
(199, 'Putumayo', 22, 'Activo'),
(200, 'Shushufindi', 22, 'Activo'),
(201, 'Sucumbíos', 22, 'Activo'),
(202, 'Cascales', 22, 'Activo'),
(203, 'Cuyabeno', 22, 'Activo'),
(204, 'Ambato', 23, 'Activo'),
(205, 'Baños de Agua Santa', 23, 'Activo'),
(206, 'Cevallos', 23, 'Activo'),
(207, 'Mocha', 23, 'Activo'),
(208, 'Patate', 23, 'Activo'),
(209, 'Quero', 23, 'Activo'),
(210, 'San Pedro de Pelileo', 23, 'Activo'),
(211, 'Santiago de Píllaro', 23, 'Activo'),
(212, 'Tisaleo', 23, 'Activo'),
(213, 'Zamora', 24, 'Activo'),
(214, 'Chinchipe', 24, 'Activo'),
(215, 'Nangaritza', 24, 'Activo'),
(216, 'Yacuambi', 24, 'Activo'),
(217, 'Yantzaza', 24, 'Activo'),
(218, 'El Pangui', 24, 'Activo'),
(219, 'Centinela del Cóndor', 24, 'Activo'),
(220, 'Palanda', 24, 'Activo'),
(221, 'Paquisha', 24, 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `institucion`
--

CREATE TABLE `institucion` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `institucion`
--

INSERT INTO `institucion` (`id`, `nombre`, `direccion`, `correo`, `logo`, `creado_en`) VALUES
(1, 'Unidad Educativa \"Héroes del Cenepa\"', 'Cayambe', 'info@uehc.edu.ec', 'logo_inst_1784825969.png', '2026-07-20 21:25:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `matriculas`
--

CREATE TABLE `matriculas` (
  `no_matricula` int(11) NOT NULL,
  `fecha` date DEFAULT curdate(),
  `folio` varchar(10) NOT NULL,
  `cue` varchar(10) DEFAULT NULL,
  `numero_cedula` varchar(10) DEFAULT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `lugar_nacimiento` varchar(100) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `anio_curso` varchar(50) DEFAULT NULL,
  `instruccion` varchar(100) DEFAULT NULL,
  `paralelo` varchar(10) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `provincia` varchar(100) DEFAULT NULL,
  `canton` varchar(100) DEFAULT NULL,
  `parroquia` varchar(100) DEFAULT NULL,
  `barrio` varchar(100) DEFAULT NULL,
  `nombre_padre` varchar(150) DEFAULT NULL,
  `cedula_padre` varchar(10) DEFAULT NULL,
  `ocupacion_padre` varchar(100) DEFAULT NULL,
  `telefono_padre` varchar(15) DEFAULT NULL,
  `correo_padre` varchar(100) DEFAULT NULL,
  `nombre_madre` varchar(150) DEFAULT NULL,
  `cedula_madre` varchar(10) DEFAULT NULL,
  `ocupacion_madre` varchar(100) DEFAULT NULL,
  `telefono_madre` varchar(15) DEFAULT NULL,
  `correo_madre` varchar(100) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `niveles`
--

CREATE TABLE `niveles` (
  `id` int(11) NOT NULL,
  `nivel` varchar(100) NOT NULL,
  `tutor` varchar(150) DEFAULT NULL,
  `periodo` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodos`
--

CREATE TABLE `periodos` (
  `id` int(11) NOT NULL,
  `periodo` varchar(100) NOT NULL,
  `estado` enum('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `periodos`
--

INSERT INTO `periodos` (`id`, `periodo`, `estado`, `created_at`) VALUES
(1, '2026 - 2027', 'Activo', '2026-07-23 17:27:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `provincias`
--

CREATE TABLE `provincias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Activo, 0 = Inactivo',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `provincias`
--

INSERT INTO `provincias` (`id`, `nombre`, `estado`, `created_at`, `updated_at`) VALUES
(1, 'Azuay', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(2, 'Bolívar', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(3, 'Cañar', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(4, 'Carchi', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(5, 'Chimborazo', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(6, 'Cotopaxi', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(7, 'El Oro', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(8, 'Esmeraldas', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(9, 'Galápagos', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(10, 'Guayas', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(11, 'Imbabura', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(12, 'Loja', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(13, 'Los Ríos', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(14, 'Manabí', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(15, 'Morona Santiago', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(16, 'Napo', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(17, 'Orellana', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(18, 'Pastaza', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(19, 'Pichincha', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(20, 'Santa Elena', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(21, 'Santo Domingo de los Tsáchilas', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(22, 'Sucumbíos', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(23, 'Tungurahua', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53'),
(24, 'Zamora Chinchipe', 1, '2026-07-23 17:29:53', '2026-07-23 17:29:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `rol` enum('consulta','administrador','administrativo','docente','alumno','representante') NOT NULL DEFAULT 'alumno',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `clave`, `rol`, `creado_en`) VALUES
(1, 'Administrador', 'admin', '$2y$10$ZuawDTQ49J4nAfgLbizGFOs3P4m1r6QSmvNOqSufmuQ01/5Ur7uQO', 'administrador', '2025-12-10 21:47:15');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cantones`
--
ALTER TABLE `cantones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cantones_provincias` (`id_provincia`);

--
-- Indices de la tabla `institucion`
--
ALTER TABLE `institucion`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `matriculas`
--
ALTER TABLE `matriculas`
  ADD PRIMARY KEY (`no_matricula`);

--
-- Indices de la tabla `niveles`
--
ALTER TABLE `niveles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `periodos`
--
ALTER TABLE `periodos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `provincias`
--
ALTER TABLE `provincias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cantones`
--
ALTER TABLE `cantones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=222;

--
-- AUTO_INCREMENT de la tabla `institucion`
--
ALTER TABLE `institucion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `matriculas`
--
ALTER TABLE `matriculas`
  MODIFY `no_matricula` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `niveles`
--
ALTER TABLE `niveles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `periodos`
--
ALTER TABLE `periodos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `provincias`
--
ALTER TABLE `provincias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cantones`
--
ALTER TABLE `cantones`
  ADD CONSTRAINT `fk_cantones_provincias` FOREIGN KEY (`id_provincia`) REFERENCES `provincias` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
