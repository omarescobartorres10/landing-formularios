-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-01-2026 a las 22:18:31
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
-- Base de datos: `declaraciones`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('declaraciones-cache-5c785c036466adea360111aa28563bfd556b5fba', 'i:1;', 1769721534),
('declaraciones-cache-5c785c036466adea360111aa28563bfd556b5fba:timer', 'i:1769721534;', 1769721534);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `correcciones_declaraciones`
--

CREATE TABLE `correcciones_declaraciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `declaracion_id` bigint(20) UNSIGNED NOT NULL,
  `campo` varchar(255) NOT NULL,
  `valor_anterior` text DEFAULT NULL,
  `valor_nuevo` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `declaraciones`
--

CREATE TABLE `declaraciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo_seguimiento` varchar(20) NOT NULL,
  `nombre_contribuyente` varchar(255) NOT NULL,
  `direccion_establecimiento` varchar(255) NOT NULL,
  `razon_social` varchar(200) NOT NULL,
  `nombre_comercial` varchar(150) DEFAULT NULL,
  `nit_dui` varchar(255) NOT NULL,
  `nrc` varchar(255) NOT NULL,
  `distrito_fiscal` varchar(100) NOT NULL DEFAULT 'Distrito de La Paz',
  `municipio_residencia_fiscal` varchar(50) NOT NULL,
  `anio` year(4) NOT NULL,
  `monto_activo` decimal(12,2) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `archivo_pdf` varchar(255) NOT NULL,
  `estado` enum('Pendiente','Aprobado','Observado','Denegado','En Revisión','Subsanado') NOT NULL DEFAULT 'Pendiente',
  `tipo_solicitante` enum('propietario','representante','apoderado') NOT NULL DEFAULT 'propietario',
  `archivo_dui_apoderado` varchar(255) DEFAULT NULL,
  `archivo_poder` varchar(255) DEFAULT NULL,
  `archivo_autorizacion` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `declaraciones`
--

INSERT INTO `declaraciones` (`id`, `codigo_seguimiento`, `nombre_contribuyente`, `direccion_establecimiento`, `razon_social`, `nombre_comercial`, `nit_dui`, `nrc`, `distrito_fiscal`, `municipio_residencia_fiscal`, `anio`, `monto_activo`, `correo`, `archivo_pdf`, `estado`, `tipo_solicitante`, `archivo_dui_apoderado`, `archivo_poder`, `archivo_autorizacion`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 'DECL-2026-00001', 'Omar Alberto Escobar Torres', 'Col. Las brisas 2', 'Cafetería El Aroma', 'Cafetería El Aroma S.A C.V', '4543-434545-555-5', '01234567', 'La Paz Este', 'San Juan Nonualco', '2025', 1250.00, 'omaralbertoescobartorres7@gmail.com', 'declaraciones/nP0HeW31AvR90euGyRn4V4jjFdhMYVVU90PXFytm.pdf', 'Pendiente', 'apoderado', 'documentos_legales/KfjqijL6qMTsC1DIJysx2pjtCrZZkEQU3kziDOGs.pdf', 'documentos_legales/rt00pE2elgMSWn4jAoaeyUIFsw5Pk5zOoidF8xzJ.pdf', 'documentos_legales/Hj3Pm8IxJ4gU5PLUU8N1WNQPZ68OG2OAWgiTbg8p.pdf', NULL, '2026-01-30 03:17:42', '2026-01-30 03:17:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_declaraciones`
--

CREATE TABLE `historial_declaraciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `declaracion_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accion` varchar(255) NOT NULL,
  `estado_anterior` varchar(255) DEFAULT NULL,
  `estado_nuevo` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(18, '0001_01_01_000000_create_users_table', 1),
(19, '0001_01_01_000001_create_cache_table', 1),
(20, '0001_01_01_000002_create_jobs_table', 1),
(21, '2026_01_21_174308_create_declaracions_table', 1),
(22, '2026_01_23_180000_add_observaciones_to_declaraciones_table', 1),
(23, '2026_01_24_210000_add_new_fields_to_declaraciones', 1),
(24, '2026_01_25_045945_add_codigo_seguimiento_to_declaraciones', 1),
(25, '2026_01_25_045957_create_respuestas_declaraciones_table', 1),
(26, '2026_01_26_012915_create_historial_declaraciones_table', 1),
(27, '2026_01_26_145514_create_correcciones_declaraciones_table', 1),
(28, '2026_01_29_172633_add_apoderado_fields_to_declaraciones_table', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_declaraciones`
--

CREATE TABLE `respuestas_declaraciones` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `declaracion_id` bigint(20) UNSIGNED NOT NULL,
  `respuesta_texto` text NOT NULL,
  `archivo_adjunto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@lapazeste.gob.sv', NULL, '$2y$12$RDb11XB4sWZ54fRw2YuLG.dNb3kpnB994WNZMQLuiYNnpPxERWp2G', NULL, '2026-01-30 03:07:40', '2026-01-30 03:07:40'),
(2, 'Test User', 'test@example.com', '2026-01-30 03:07:42', '$2y$12$I7gD2Aw6b3pDKgSLXdnaOuub1nGRbiahBswF9kTI9oAFz16/gCvp6', 'fSlXFaleVq', '2026-01-30 03:07:42', '2026-01-30 03:07:42');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indices de la tabla `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indices de la tabla `correcciones_declaraciones`
--
ALTER TABLE `correcciones_declaraciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `correcciones_declaraciones_declaracion_id_foreign` (`declaracion_id`);

--
-- Indices de la tabla `declaraciones`
--
ALTER TABLE `declaraciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `declaraciones_codigo_seguimiento_unique` (`codigo_seguimiento`),
  ADD KEY `declaraciones_codigo_seguimiento_index` (`codigo_seguimiento`);

--
-- Indices de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indices de la tabla `historial_declaraciones`
--
ALTER TABLE `historial_declaraciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `historial_declaraciones_declaracion_id_foreign` (`declaracion_id`),
  ADD KEY `historial_declaraciones_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indices de la tabla `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indices de la tabla `respuestas_declaraciones`
--
ALTER TABLE `respuestas_declaraciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `respuestas_declaraciones_declaracion_id_foreign` (`declaracion_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `correcciones_declaraciones`
--
ALTER TABLE `correcciones_declaraciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `declaraciones`
--
ALTER TABLE `declaraciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `historial_declaraciones`
--
ALTER TABLE `historial_declaraciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `respuestas_declaraciones`
--
ALTER TABLE `respuestas_declaraciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `correcciones_declaraciones`
--
ALTER TABLE `correcciones_declaraciones`
  ADD CONSTRAINT `correcciones_declaraciones_declaracion_id_foreign` FOREIGN KEY (`declaracion_id`) REFERENCES `declaraciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `historial_declaraciones`
--
ALTER TABLE `historial_declaraciones`
  ADD CONSTRAINT `historial_declaraciones_declaracion_id_foreign` FOREIGN KEY (`declaracion_id`) REFERENCES `declaraciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `historial_declaraciones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `respuestas_declaraciones`
--
ALTER TABLE `respuestas_declaraciones`
  ADD CONSTRAINT `respuestas_declaraciones_declaracion_id_foreign` FOREIGN KEY (`declaracion_id`) REFERENCES `declaraciones` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
