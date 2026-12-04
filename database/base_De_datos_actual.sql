-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-12-2026 a las 00:47:19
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
-- Base de datos: `obs_sanidad_db`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `obs_add_index_if_missing` (IN `p_table` VARCHAR(64), IN `p_index` VARCHAR(64), IN `p_column` VARCHAR(64))   BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = p_table
          AND COLUMN_NAME = p_column
    ) THEN
        SET @obs_sql = CONCAT(
            'CREATE INDEX `', REPLACE(p_index, '`', '``'),
            '` ON `', REPLACE(p_table, '`', '``'),
            '` (`', REPLACE(p_column, '`', '``'), '`)'
        );
        PREPARE obs_stmt FROM @obs_sql;
        EXECUTE obs_stmt;
        DEALLOCATE PREPARE obs_stmt;
    END IF;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actas_inspeccion`
--

CREATE TABLE `actas_inspeccion` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `acta_numero` varchar(30) NOT NULL,
  `establecimiento_id` bigint(20) UNSIGNED DEFAULT NULL,
  `establecimiento` varchar(200) NOT NULL,
  `inspector` varchar(180) NOT NULL,
  `tipo_formato` varchar(30) NOT NULL,
  `calificacion_total` decimal(6,2) DEFAULT 0.00,
  `concepto_sanitario` varchar(120) DEFAULT NULL,
  `fecha_inspeccion` date DEFAULT NULL,
  `estado` enum('borrador','completada','anulada') NOT NULL DEFAULT 'completada',
  `datos_json` longtext NOT NULL,
  `usuario_id` bigint(20) UNSIGNED DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `firma_inspector` longtext DEFAULT NULL,
  `anexo_de_acta_id` bigint(20) UNSIGNED DEFAULT NULL,
  `grupo_anexo_clave` varchar(255) DEFAULT NULL,
  `latitud` decimal(10,7) DEFAULT NULL,
  `longitud` decimal(10,7) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `establecimientos`
--

CREATE TABLE `establecimientos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `razon_social` varchar(200) NOT NULL,
  `nombre_comercial` varchar(200) DEFAULT NULL,
  `nit` varchar(30) DEFAULT NULL,
  `tipo_establecimiento` varchar(150) DEFAULT NULL,
  `direccion` varchar(250) DEFAULT NULL,
  `municipio` varchar(120) DEFAULT 'El Carmen de Viboral',
  `departamento` varchar(120) DEFAULT 'Antioquia',
  `telefono` varchar(50) DEFAULT NULL,
  `correo` varchar(180) DEFAULT NULL,
  `propietario` varchar(180) DEFAULT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `observaciones` text DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `establecimiento_anexos`
--

CREATE TABLE `establecimiento_anexos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `establecimiento_id` bigint(20) UNSIGNED NOT NULL,
  `nombre_original` varchar(255) NOT NULL,
  `ruta_archivo` varchar(500) NOT NULL,
  `tipo_mime` varchar(150) NOT NULL,
  `tamano_bytes` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_acciones`
--

CREATE TABLE `historial_acciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `usuario_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accion` varchar(100) NOT NULL,
  `modulo` varchar(100) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `referencia_id` bigint(20) UNSIGNED DEFAULT NULL,
  `direccion_ip` varchar(45) DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `obs_acta_consecutivo`
--

CREATE TABLE `obs_acta_consecutivo` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `ultimo_numero` bigint(20) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `obs_acta_consecutivo`
--

INSERT INTO `obs_acta_consecutivo` (`id`, `ultimo_numero`) VALUES
(1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `usuario` varchar(100) DEFAULT NULL,
  `correo` varchar(180) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `rol` varchar(30) NOT NULL DEFAULT 'funcionario',
  `estado` varchar(20) NOT NULL DEFAULT 'activo',
  `ultimo_acceso` datetime DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `cedula` varchar(50) DEFAULT NULL,
  `username` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `usuario`, `correo`, `password_hash`, `rol`, `estado`, `ultimo_acceso`, `creado_en`, `actualizado_en`, `cedula`, `username`, `password`, `telefono`, `activo`) VALUES
(1, 'Administrador', '12345', 'admin@ejemplo.com', '$2y$10$dkIvVWIo7zI8k7aQwiDb2eTTtzT95gijDH.12ZY11ivURP.V6sIzy', 'admin', 'activo', '2026-12-02 18:24:37', '2026-12-02 23:09:13', '2026-12-02 23:24:37', '12345', '12345', NULL, '0000000000', 1),
(3, 'Prueba1', '123456', 'Prueba1@gmail.com', '$2y$10$gjZu18F1Bs2c2RygVXNz3uC.iEGICiZhnysI/IvUfS/PHbpmP/xSa', 'inspector', 'activo', '2026-12-02 18:41:17', '2026-12-02 23:40:24', '2026-12-02 23:41:17', '123456', '123456', '$2y$10$gjZu18F1Bs2c2RygVXNz3uC.iEGICiZhnysI/IvUfS/PHbpmP/xSa', '3109021839', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actas_inspeccion`
--
ALTER TABLE `actas_inspeccion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_acta_numero` (`acta_numero`),
  ADD KEY `idx_acta_formato` (`tipo_formato`),
  ADD KEY `idx_acta_fecha` (`fecha_inspeccion`),
  ADD KEY `idx_acta_estado` (`estado`),
  ADD KEY `idx_acta_establecimiento` (`establecimiento_id`),
  ADD KEY `fk_acta_usuario` (`usuario_id`),
  ADD KEY `idx_actas_anexo_padre` (`anexo_de_acta_id`),
  ADD KEY `idx_actas_fecha` (`fecha_registro`),
  ADD KEY `idx_actas_establecimiento` (`establecimiento`);

--
-- Indices de la tabla `establecimientos`
--
ALTER TABLE `establecimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_establecimiento_nombre` (`razon_social`),
  ADD KEY `idx_establecimiento_nit` (`nit`);

--
-- Indices de la tabla `establecimiento_anexos`
--
ALTER TABLE `establecimiento_anexos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_anexos_establecimiento` (`establecimiento_id`),
  ADD KEY `idx_anexos_usuario` (`usuario_id`);

--
-- Indices de la tabla `historial_acciones`
--
ALTER TABLE `historial_acciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_historial_usuario` (`usuario_id`),
  ADD KEY `idx_historial_fecha` (`creado_en`);

--
-- Indices de la tabla `obs_acta_consecutivo`
--
ALTER TABLE `obs_acta_consecutivo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `idx_usuarios_cedula` (`cedula`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actas_inspeccion`
--
ALTER TABLE `actas_inspeccion`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `establecimientos`
--
ALTER TABLE `establecimientos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `establecimiento_anexos`
--
ALTER TABLE `establecimiento_anexos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historial_acciones`
--
ALTER TABLE `historial_acciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `actas_inspeccion`
--
ALTER TABLE `actas_inspeccion`
  ADD CONSTRAINT `fk_acta_establecimiento` FOREIGN KEY (`establecimiento_id`) REFERENCES `establecimientos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_acta_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `historial_acciones`
--
ALTER TABLE `historial_acciones`
  ADD CONSTRAINT `fk_historial_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
