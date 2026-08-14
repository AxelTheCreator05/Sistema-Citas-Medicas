-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 05-08-2026 a las 05:57:37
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
-- Base de datos: `citas_medicas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_paciente` int(10) UNSIGNED NOT NULL,
  `id_medico` int(10) UNSIGNED NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `motivo` varchar(255) DEFAULT NULL,
  `estado` enum('pendiente','confirmada','cancelada','completada') NOT NULL DEFAULT 'pendiente',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `id_paciente`, `id_medico`, `fecha`, `hora`, `motivo`, `estado`, `creado_en`) VALUES
(1, 4, 1, '2026-08-01', '09:00:00', 'Consulta general', 'pendiente', '2026-08-01 04:16:48'),
(2, 4, 2, '2026-08-02', '10:00:00', 'Revisión pediátrica', 'pendiente', '2026-08-01 04:16:49'),
(3, 2, 1, '2026-08-03', '08:30:00', 'Chequeo de rutina', 'confirmada', '2026-08-01 04:16:51'),
(4, 2, 3, '2026-08-04', '11:00:00', 'Dolor en el pecho', 'pendiente', '2026-08-01 04:16:52'),
(5, 3, 2, '2026-07-31', '09:30:00', 'Fiebre', 'completada', '2026-08-01 04:16:52'),
(6, 3, 4, '2026-07-29', '08:00:00', 'Revisión de piel', 'cancelada', '2026-08-01 04:16:52'),
(7, 4, 3, '2026-08-06', '13:00:00', 'Dolor en el corazón', 'pendiente', '2026-08-01 04:16:53'),
(8, 2, 4, '2026-08-05', '12:00:00', 'Consulta dermatológica', 'confirmada', '2026-08-01 04:16:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `confirmaciones`
--

CREATE TABLE `confirmaciones` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_cita` int(10) UNSIGNED NOT NULL,
  `mensaje` text NOT NULL,
  `enviado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `confirmaciones`
--

INSERT INTO `confirmaciones` (`id`, `id_cita`, `mensaje`, `enviado_en`) VALUES
(1, 1, 'Tu cita ha sido agendada para el 01/08/2026 a las 09:00 AM.', '2026-08-01 04:16:49'),
(2, 2, 'Tu cita ha sido agendada para el 02/08/2026 a las 10:00 AM.', '2026-08-01 04:16:49'),
(3, 3, 'Tu cita ha sido agendada para el 03/08/2026 a las 08:30 AM.', '2026-08-01 04:16:51'),
(4, 4, 'Tu cita ha sido agendada para el 04/08/2026 a las 11:00 AM.', '2026-08-01 04:16:52'),
(5, 5, 'Tu cita ha sido agendada para el 31/07/2026 a las 09:30 AM.', '2026-08-01 04:16:52'),
(6, 6, 'Tu cita ha sido agendada para el 29/07/2026 a las 08:00 AM.', '2026-08-01 04:16:53'),
(7, 7, 'Tu cita ha sido agendada para el 06/08/2026 a las 01:00 PM.', '2026-08-01 04:16:53'),
(8, 8, 'Tu cita ha sido agendada para el 05/08/2026 a las 12:00 PM.', '2026-08-01 04:16:53');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `especialidades`
--

INSERT INTO `especialidades` (`id`, `nombre`, `descripcion`, `creado_en`) VALUES
(1, 'Medicina General', 'Atención médica primaria y preventiva', '2026-07-09 04:30:01'),
(2, 'Pediatría', 'Atención médica para niños y adolescentes', '2026-07-09 04:30:01'),
(3, 'Ginecología', 'Salud reproductiva femenina', '2026-07-09 04:30:01'),
(4, 'Cardiología', 'Enfermedades del corazón y sistema circulatorio', '2026-07-09 04:30:01'),
(5, 'Dermatología', 'Enfermedades de la piel', '2026-07-09 04:30:01'),
(6, 'Traumatología', 'Lesiones y enfermedades del sistema músculo-esquelético', '2026-07-09 04:30:01'),
(7, 'Oftalmología', 'Enfermedades de los ojos', '2026-07-09 04:30:01'),
(8, 'Psiquiatría', 'Salud mental y trastornos psiquiátricos', '2026-07-09 04:30:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_medico` int(10) UNSIGNED NOT NULL,
  `dia_semana` enum('lunes','martes','miercoles','jueves','viernes','sabado') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `duracion_cita_min` int(10) UNSIGNED NOT NULL DEFAULT 30,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id`, `id_medico`, `dia_semana`, `hora_inicio`, `hora_fin`, `duracion_cita_min`, `activo`) VALUES
(1, 1, 'lunes', '08:00:00', '14:00:00', 30, 1),
(2, 1, 'martes', '08:00:00', '14:00:00', 30, 1),
(3, 1, 'miercoles', '08:00:00', '14:00:00', 30, 1),
(4, 1, 'jueves', '08:00:00', '14:00:00', 30, 1),
(5, 1, 'viernes', '08:00:00', '14:00:00', 30, 1),
(6, 2, 'lunes', '08:00:00', '14:00:00', 30, 1),
(7, 2, 'martes', '08:00:00', '14:00:00', 30, 1),
(8, 2, 'miercoles', '08:00:00', '14:00:00', 30, 1),
(9, 2, 'jueves', '08:00:00', '14:00:00', 30, 1),
(10, 2, 'viernes', '08:00:00', '14:00:00', 30, 1),
(11, 3, 'lunes', '08:00:00', '14:00:00', 30, 1),
(12, 3, 'martes', '08:00:00', '14:00:00', 30, 1),
(13, 3, 'miercoles', '08:00:00', '14:00:00', 30, 1),
(14, 3, 'jueves', '08:00:00', '14:00:00', 30, 1),
(15, 3, 'viernes', '08:00:00', '14:00:00', 30, 1),
(16, 4, 'lunes', '08:00:00', '14:00:00', 30, 1),
(17, 4, 'martes', '08:00:00', '14:00:00', 30, 1),
(18, 4, 'miercoles', '08:00:00', '14:00:00', 30, 1),
(19, 4, 'jueves', '08:00:00', '14:00:00', 30, 1),
(20, 4, 'viernes', '08:00:00', '14:00:00', 30, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicos`
--

CREATE TABLE `medicos` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_usuario` int(10) UNSIGNED NOT NULL,
  `id_especialidad` int(10) UNSIGNED NOT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `consultorio` varchar(50) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `medicos`
--

INSERT INTO `medicos` (`id`, `id_usuario`, `id_especialidad`, `cedula`, `consultorio`, `activo`, `creado_en`) VALUES
(1, 5, 1, 'MED001', 'Consultorio 1', 1, '2026-08-01 04:16:29'),
(2, 6, 2, 'MED002', 'Consultorio 2', 1, '2026-08-01 04:16:29'),
(3, 7, 4, 'MED003', 'Consultorio 3', 1, '2026-08-01 04:16:29'),
(4, 8, 5, 'MED004', 'Consultorio 4', 1, '2026-08-01 04:16:35');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(10) UNSIGNED NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `tipo` enum('paciente','medico','admin') NOT NULL DEFAULT 'paciente',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellidos`, `correo`, `contrasena`, `telefono`, `tipo`, `activo`, `creado_en`) VALUES
(1, 'Admin', 'Sistema', 'admin@citasmedicas.com', '$2y$10$cG/0LCE3qTIH7h0sVVUBGeNQLGRB5Fc44LbsidiV5KN1jBfpHpiPG', NULL, 'admin', 1, '2026-07-09 04:30:02'),
(2, 'Juan', 'García López', 'juan@test.com', '$2y$10$MVHLhtncSpqljr1IysqG4.qR0FH64o7RBpdWY90nKFroy6jjaKd4G', '461 111 1111', 'paciente', 1, '2026-08-01 04:16:26'),
(3, 'María', 'Pérez Rodríguez', 'maria@test.com', '$2y$10$sjT4Nf.2vlZCeOheeZ5Qkepk8mIMuipFcO7oc5n.JeYe5TC3KvNye', '461 222 2222', 'paciente', 1, '2026-08-01 04:16:27'),
(4, 'Carlos', 'Sánchez Torres', 'carlos@test.com', '$2y$10$r84GLrTgb6JdTJ3nq4YOL.hCCSGyeRP1d9sTEjT/T61h4y4AOd4gK', '461 333 3333', 'paciente', 1, '2026-08-01 04:16:28'),
(5, 'Roberto', 'Martínez Cruz', 'dr.martinez@test.com', '$2y$10$ierdL/OqO32sWekeMiPP0.K3nNDPhmZWzme67ShzH7cdqMAyTDvuO', '461 444 4444', 'medico', 1, '2026-08-01 04:16:29'),
(6, 'Laura', 'Jiménez Flores', 'dra.jimenez@test.com', '$2y$10$uWeXzCuTuxS2hiu6c1niue2JQhrvtlNOmxpTcVU8.5.dRF9NYY2..', '461 555 5555', 'medico', 1, '2026-08-01 04:16:29'),
(7, 'Diego', 'Hernández Ruiz', 'dr.hernandez@test.com', '$2y$10$rQ/wsVWKpa/wsz.sr1LwBuDhlckFhD9rm.4jZGi3jIZa4LgIOp2fW', '461 666 6666', 'medico', 1, '2026-08-01 04:16:29'),
(8, 'Ana', 'López Mendoza', 'dra.lopez@test.com', '$2y$10$MBE5.NoIzDMJgQJazI.vyOFFH6OcWkcLrYkLLDRthRVIKl2IQeWsC', '461 777 7777', 'medico', 1, '2026-08-01 04:16:30');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_citas`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_citas` (
`id_cita` int(10) unsigned
,`paciente` varchar(201)
,`correo_paciente` varchar(150)
,`telefono_paciente` varchar(15)
,`medico` varchar(201)
,`especialidad` varchar(100)
,`consultorio` varchar(50)
,`fecha` date
,`hora` time
,`motivo` varchar(255)
,`estado` enum('pendiente','confirmada','cancelada','completada')
,`creado_en` timestamp
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_medicos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_medicos` (
`id_medico` int(10) unsigned
,`nombre_completo` varchar(201)
,`correo` varchar(150)
,`telefono` varchar(15)
,`especialidad` varchar(100)
,`cedula` varchar(20)
,`consultorio` varchar(50)
,`activo` tinyint(1)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `v_citas`
--
DROP TABLE IF EXISTS `v_citas`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_citas`  AS SELECT `c`.`id` AS `id_cita`, concat(`u_p`.`nombre`,' ',`u_p`.`apellidos`) AS `paciente`, `u_p`.`correo` AS `correo_paciente`, `u_p`.`telefono` AS `telefono_paciente`, concat(`u_m`.`nombre`,' ',`u_m`.`apellidos`) AS `medico`, `e`.`nombre` AS `especialidad`, `m`.`consultorio` AS `consultorio`, `c`.`fecha` AS `fecha`, `c`.`hora` AS `hora`, `c`.`motivo` AS `motivo`, `c`.`estado` AS `estado`, `c`.`creado_en` AS `creado_en` FROM ((((`citas` `c` join `usuarios` `u_p` on(`c`.`id_paciente` = `u_p`.`id`)) join `medicos` `m` on(`c`.`id_medico` = `m`.`id`)) join `usuarios` `u_m` on(`m`.`id_usuario` = `u_m`.`id`)) join `especialidades` `e` on(`m`.`id_especialidad` = `e`.`id`)) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_medicos`
--
DROP TABLE IF EXISTS `v_medicos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_medicos`  AS SELECT `m`.`id` AS `id_medico`, concat(`u`.`nombre`,' ',`u`.`apellidos`) AS `nombre_completo`, `u`.`correo` AS `correo`, `u`.`telefono` AS `telefono`, `e`.`nombre` AS `especialidad`, `m`.`cedula` AS `cedula`, `m`.`consultorio` AS `consultorio`, `m`.`activo` AS `activo` FROM ((`medicos` `m` join `usuarios` `u` on(`m`.`id_usuario` = `u`.`id`)) join `especialidades` `e` on(`m`.`id_especialidad` = `e`.`id`)) ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_medico_fecha_hora` (`id_medico`,`fecha`,`hora`),
  ADD KEY `idx_citas_paciente` (`id_paciente`),
  ADD KEY `idx_citas_medico` (`id_medico`),
  ADD KEY `idx_citas_fecha` (`fecha`);

--
-- Indices de la tabla `confirmaciones`
--
ALTER TABLE `confirmaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_cita` (`id_cita`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_medico_dia_hora` (`id_medico`,`dia_semana`,`hora_inicio`),
  ADD KEY `idx_horarios_medico` (`id_medico`);

--
-- Indices de la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_especialidad` (`id_especialidad`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `confirmaciones`
--
ALTER TABLE `confirmaciones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `medicos`
--
ALTER TABLE `medicos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_medico`) REFERENCES `medicos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `confirmaciones`
--
ALTER TABLE `confirmaciones`
  ADD CONSTRAINT `confirmaciones_ibfk_1` FOREIGN KEY (`id_cita`) REFERENCES `citas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`id_medico`) REFERENCES `medicos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD CONSTRAINT `medicos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicos_ibfk_2` FOREIGN KEY (`id_especialidad`) REFERENCES `especialidades` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
