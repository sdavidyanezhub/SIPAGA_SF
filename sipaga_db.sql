-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-05-2026 a las 02:15:42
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
-- Base de datos: `sipaga_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `devoluciones`
--

CREATE TABLE `devoluciones` (
  `id_devolucion` int(11) NOT NULL,
  `id_usuario_lotero` int(11) NOT NULL,
  `id_loteria` int(11) NOT NULL,
  `cantidad_devuelta` int(11) NOT NULL,
  `valor_devolucion` int(11) NOT NULL,
  `motivo` text DEFAULT NULL,
  `fecha_devolucion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `devoluciones`
--

INSERT INTO `devoluciones` (`id_devolucion`, `id_usuario_lotero`, `id_loteria`, `cantidad_devuelta`, `valor_devolucion`, `motivo`, `fecha_devolucion`) VALUES
(1, 13, 1, 2, 40000, 'NA', '2026-04-28 11:31:10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `devoluciones_agencia`
--

CREATE TABLE `devoluciones_agencia` (
  `id_dev_agencia` int(11) NOT NULL,
  `id_loteria` int(11) NOT NULL,
  `numero_sorteo` varchar(50) NOT NULL,
  `cantidad_billetes` int(11) NOT NULL,
  `valor_total` int(11) NOT NULL,
  `responsable` varchar(100) NOT NULL,
  `fecha_registro` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `devoluciones_agencia`
--

INSERT INTO `devoluciones_agencia` (`id_dev_agencia`, `id_loteria`, `numero_sorteo`, `cantidad_billetes`, `valor_total`, `responsable`, `fecha_registro`) VALUES
(1, 1, '2345', 2, 40000, 'Hermes Hernández', '2026-04-28 11:41:20'),
(2, 2, '3455', 2, 40000, 'Hermes Hernández', '2026-04-29 19:25:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `loterias`
--

CREATE TABLE `loterias` (
  `id_loteria` int(11) NOT NULL,
  `nombre_loteria` varchar(100) NOT NULL,
  `precio_billete` decimal(10,2) NOT NULL,
  `dia_juego` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `loterias`
--

INSERT INTO `loterias` (`id_loteria`, `nombre_loteria`, `precio_billete`, `dia_juego`) VALUES
(1, 'Lotería de Medellín', 0.00, 'Por definir'),
(2, 'Baloto / Revancha', 0.00, NULL),
(3, 'Chance Físico', 0.00, NULL),
(4, 'Medellín', 0.00, 'Por definir'),
(5, 'Chance', 0.00, 'Por definir'),
(6, 'Baloto', 0.00, 'Por definir');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recaudos`
--

CREATE TABLE `recaudos` (
  `id_recaudo` int(11) NOT NULL,
  `id_usuario_lotero` int(11) NOT NULL,
  `monto` int(11) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `registrado_por` int(11) NOT NULL,
  `fecha_recaudo` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recaudos`
--

INSERT INTO `recaudos` (`id_recaudo`, `id_usuario_lotero`, `monto`, `metodo_pago`, `observaciones`, `registrado_por`, `fecha_recaudo`) VALUES
(3, 13, 60000, 'Efectivo', 'Pago total semana 3\r\n', 1, '2026-04-30 11:17:21'),
(4, 13, 30000, 'Efectivo', 'Recaudos Mayo-1\r\n\r\n', 1, '2026-05-04 11:15:11'),
(5, 13, 15000, 'Efectivo', 'Recaudos Mayo-1\r\n', 1, '2026-05-04 11:15:45'),
(6, 13, 45000, 'Efectivo', 'Recaudos Mayo-1\r\n', 1, '2026-05-04 11:16:08'),
(7, 12, 55000, 'Transferencia', 'Recaudos Mayo-1 \r\n', 1, '2026-05-04 11:16:47'),
(8, 12, 7500, 'Transferencia', 'Recaudos Mayo-1', 1, '2026-05-04 11:17:04'),
(9, 12, 10000, 'Efectivo', 'Recaudos Mayo-1', 1, '2026-05-04 11:17:23'),
(10, 11, 12000, 'Otros', 'Recaudos Mayo-1\r\n', 1, '2026-05-04 11:18:16'),
(11, 11, 8000, 'Otros', 'Recaudos Mayo-1\r\n', 1, '2026-05-04 11:18:36'),
(12, 11, 25000, 'Transferencia', 'Recaudos Mayo-1', 1, '2026-05-04 11:18:55'),
(13, 10, 12500, 'Efectivo', 'Recaudos Mayo-1', 1, '2026-05-04 11:19:34'),
(14, 10, 20000, 'Transferencia', 'Recaudos Mayo-1', 1, '2026-05-04 11:19:49'),
(15, 10, 30000, 'Otros', 'Recaudos Mayo-1', 1, '2026-05-04 11:20:04'),
(16, 9, 30000, 'Efectivo', 'Recaudos Mayo-1', 1, '2026-05-04 11:20:54'),
(17, 9, 15000, 'Transferencia', 'Recaudos Mayo-1', 1, '2026-05-04 11:21:10'),
(18, 9, 7500, 'Transferencia', 'Recaudos Mayo-1', 1, '2026-05-04 11:30:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL,
  `nivel_acceso` int(11) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id_rol`, `nombre_rol`, `nivel_acceso`, `descripcion`) VALUES
(1, 'Gerente General', 1, 'Acceso total al sistema'),
(2, 'Socio Comercial', 2, 'Supervisión estratégica'),
(3, 'Recaudador', 3, 'Control financiero y recaudos'),
(4, 'Administrador / Coordinador', 4, 'Gestión de operaciones y tickets'),
(5, 'Operario', 5, 'Ejecución de ventas y devoluciones');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rrhh_novedades`
--

CREATE TABLE `rrhh_novedades` (
  `id_novedad` int(11) NOT NULL,
  `id_usuario_empleado` int(11) NOT NULL,
  `tipo_novedad` varchar(100) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_evento` date NOT NULL,
  `autorizado_por` varchar(150) NOT NULL,
  `fecha_registro` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rrhh_novedades`
--

INSERT INTO `rrhh_novedades` (`id_novedad`, `id_usuario_empleado`, `tipo_novedad`, `descripcion`, `fecha_evento`, `autorizado_por`, `fecha_registro`) VALUES
(1, 13, 'Permiso', 'Al no tener firmado un contrato normal con nosotros y presentar novedades en su situación económica se le da descanso de una semana para aclarar ideas y que tome su decisión', '2026-04-30', 'Hermes Hernández', '2026-04-30 10:54:14'),
(2, 13, 'Llamado de Atención', 'Se llama la atención por preentarse a trabajar sin autorización debido a su inhabilidad', '2026-05-05', 'Hermes Hernández', '2026-05-06 18:12:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tickets`
--

CREATE TABLE `tickets` (
  `id_ticket` int(11) NOT NULL,
  `id_usuario_creador` int(11) NOT NULL,
  `asunto` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `prioridad` enum('Baja','Media','Alta') DEFAULT 'Media',
  `estado` enum('Abierto','Cerrado') DEFAULT 'Abierto',
  `fecha_creacion` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tickets`
--

INSERT INTO `tickets` (`id_ticket`, `id_usuario_creador`, `asunto`, `descripcion`, `prioridad`, `estado`, `fecha_creacion`) VALUES
(1, 13, 'Fallo en impresora', 'La impresora del lado norte riega la tinta al imprimir, por favor revisar ', 'Media', 'Cerrado', '2026-04-30 10:44:29'),
(2, 1, 'Fallo en la base de datos', 'La base de datos tiene un aviso de que se encuentra corrupta, favor revisar por parte de sistemas', 'Alta', 'Cerrado', '2026-05-06 18:24:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `documento` varchar(20) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `documento`, `nombres`, `apellidos`, `correo`, `telefono`, `password`, `id_rol`, `estado`, `fecha_registro`) VALUES
(1, '1099923651', 'Hermes', 'Hernández', 'gerencia@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 1, 1, '2026-04-17 18:39:43'),
(2, '2973429101', 'Javier', 'Cataño', 'javier.catano@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 2, 1, '2026-04-17 18:39:43'),
(3, '4353159023', 'Byron', 'Cataño', 'byron.catano@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 2, 1, '2026-04-17 18:39:43'),
(4, '2629144673', 'Manuel', 'Cataño', 'manuel.catano@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 2, 1, '2026-04-17 18:39:43'),
(5, '3999125600', 'Mauricio', 'Oquendo', 'mauricio.oquendo@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 3, 1, '2026-04-17 18:39:43'),
(6, '1222375629', 'Ana María', 'Oquendo', 'anamaria.oquendo@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 3, 1, '2026-04-17 18:39:43'),
(7, '4011275382', 'Geraldine', 'Pérez', 'admin@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 4, 1, '2026-04-17 18:39:43'),
(8, '9999162733', 'Edgar', 'Martínez', 'coordinador@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 4, 1, '2026-04-17 18:39:43'),
(9, '5215548295', 'Esteban', 'Hernández', 'esteban.h@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 5, 1, '2026-04-17 18:39:43'),
(10, '5000127435', 'Beatriz', 'Cataño', 'beatriz.c@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 5, 1, '2026-04-17 18:39:43'),
(11, '1000284362', 'Ana', 'Marulanga', 'ana.m@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 5, 1, '2026-04-17 18:39:43'),
(12, '5728163944', 'Roxana', 'Nova', 'roxana.n@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 5, 1, '2026-04-17 18:39:43'),
(13, '1200364718', 'Juan José', 'Rojo', 'juan.r@sipaga.com', NULL, '$2y$10$IWUwl8A98tv3kORCpHYQDOR9Z4EYU5UCejCM0JGpENgkhRVwj13P6', 5, 1, '2026-04-17 18:39:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_usuario_lotero` int(11) NOT NULL,
  `id_loteria` int(11) NOT NULL,
  `cantidad_billetes` int(11) NOT NULL,
  `total_venta` int(11) NOT NULL,
  `fecha_venta` datetime DEFAULT current_timestamp(),
  `estado` enum('Completada','Anulada Parcial','Anulada Total') DEFAULT 'Completada'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id_venta`, `id_usuario_lotero`, `id_loteria`, `cantidad_billetes`, `total_venta`, `fecha_venta`, `estado`) VALUES
(12, 13, 4, 2, 40000, '2026-04-29 19:21:30', 'Completada'),
(13, 13, 5, 2, 25000, '2026-05-04 10:59:22', 'Completada'),
(14, 13, 4, 3, 60000, '2026-05-04 10:59:40', 'Completada'),
(15, 13, 4, 4, 80000, '2026-05-04 11:00:11', 'Completada'),
(16, 12, 4, 1, 20000, '2026-05-04 11:00:45', 'Completada'),
(17, 12, 4, 2, 40000, '2026-05-04 11:01:01', 'Completada'),
(18, 12, 6, 1, 10000, '2026-05-04 11:01:15', 'Completada'),
(19, 11, 5, 2, 15000, '2026-05-04 11:01:54', 'Completada'),
(20, 11, 4, 1, 20000, '2026-05-04 11:02:07', 'Completada'),
(21, 11, 6, 2, 20000, '2026-05-04 11:02:26', 'Completada'),
(22, 10, 4, 4, 80000, '2026-05-04 11:07:00', 'Completada'),
(23, 10, 5, 1, 7500, '2026-05-04 11:07:28', 'Completada'),
(24, 10, 4, 1, 20000, '2026-05-04 11:07:56', 'Completada'),
(25, 9, 4, 3, 60000, '2026-05-04 11:08:35', 'Completada'),
(26, 9, 6, 2, 20000, '2026-05-04 11:08:54', 'Completada'),
(27, 9, 5, 2, 15000, '2026-05-04 11:11:56', 'Completada');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `devoluciones`
--
ALTER TABLE `devoluciones`
  ADD PRIMARY KEY (`id_devolucion`),
  ADD KEY `fk_devolucion_usuario` (`id_usuario_lotero`),
  ADD KEY `fk_devolucion_loteria` (`id_loteria`);

--
-- Indices de la tabla `devoluciones_agencia`
--
ALTER TABLE `devoluciones_agencia`
  ADD PRIMARY KEY (`id_dev_agencia`),
  ADD KEY `fk_agencia_loteria` (`id_loteria`);

--
-- Indices de la tabla `loterias`
--
ALTER TABLE `loterias`
  ADD PRIMARY KEY (`id_loteria`);

--
-- Indices de la tabla `recaudos`
--
ALTER TABLE `recaudos`
  ADD PRIMARY KEY (`id_recaudo`),
  ADD KEY `fk_recaudo_lotero` (`id_usuario_lotero`),
  ADD KEY `fk_recaudo_admin` (`registrado_por`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `rrhh_novedades`
--
ALTER TABLE `rrhh_novedades`
  ADD PRIMARY KEY (`id_novedad`),
  ADD KEY `fk_rrhh_usuario` (`id_usuario_empleado`);

--
-- Indices de la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id_ticket`),
  ADD KEY `fk_ticket_usuario` (`id_usuario_creador`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `documento` (`documento`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `id_rol` (`id_rol`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `id_usuario_lotero` (`id_usuario_lotero`),
  ADD KEY `id_loteria` (`id_loteria`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `devoluciones`
--
ALTER TABLE `devoluciones`
  MODIFY `id_devolucion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `devoluciones_agencia`
--
ALTER TABLE `devoluciones_agencia`
  MODIFY `id_dev_agencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `loterias`
--
ALTER TABLE `loterias`
  MODIFY `id_loteria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `recaudos`
--
ALTER TABLE `recaudos`
  MODIFY `id_recaudo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `rrhh_novedades`
--
ALTER TABLE `rrhh_novedades`
  MODIFY `id_novedad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id_ticket` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `devoluciones`
--
ALTER TABLE `devoluciones`
  ADD CONSTRAINT `fk_devolucion_loteria` FOREIGN KEY (`id_loteria`) REFERENCES `loterias` (`id_loteria`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_devolucion_usuario` FOREIGN KEY (`id_usuario_lotero`) REFERENCES `usuarios` (`id_usuario`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `devoluciones_agencia`
--
ALTER TABLE `devoluciones_agencia`
  ADD CONSTRAINT `fk_agencia_loteria` FOREIGN KEY (`id_loteria`) REFERENCES `loterias` (`id_loteria`);

--
-- Filtros para la tabla `recaudos`
--
ALTER TABLE `recaudos`
  ADD CONSTRAINT `fk_recaudo_admin` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `fk_recaudo_lotero` FOREIGN KEY (`id_usuario_lotero`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `rrhh_novedades`
--
ALTER TABLE `rrhh_novedades`
  ADD CONSTRAINT `fk_rrhh_usuario` FOREIGN KEY (`id_usuario_empleado`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `fk_ticket_usuario` FOREIGN KEY (`id_usuario_creador`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id_rol`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_usuario_lotero`) REFERENCES `usuarios` (`id_usuario`),
  ADD CONSTRAINT `ventas_ibfk_2` FOREIGN KEY (`id_loteria`) REFERENCES `loterias` (`id_loteria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
