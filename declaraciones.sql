-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-02-2026 a las 22:21:52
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
-- Estructura de tabla para la tabla `correcciones_estados_cuenta`
--

CREATE TABLE `correcciones_estados_cuenta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `estado_cuenta_id` bigint(20) UNSIGNED NOT NULL,
  `campo` varchar(255) NOT NULL,
  `valor_anterior` text DEFAULT NULL,
  `valor_nuevo` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `correcciones_tramites`
--

CREATE TABLE `correcciones_tramites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tramite_id` bigint(20) UNSIGNED NOT NULL,
  `campo` varchar(255) NOT NULL,
  `valor_anterior` text DEFAULT NULL,
  `valor_nuevo` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `correcciones_tramites`
--

INSERT INTO `correcciones_tramites` (`id`, `tramite_id`, `campo`, `valor_anterior`, `valor_nuevo`, `created_at`, `updated_at`) VALUES
(1, 7, 'Nit dui', '1111-111111-111-1', '1111-111111-111-2', '2026-02-18 13:08:42', '2026-02-18 13:08:42');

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
  `estado` enum('pendiente','aprobado','observado','rechazado','en_proceso','subsanado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente',
  `tipo_solicitante` enum('propietario','representante','apoderado') NOT NULL DEFAULT 'propietario',
  `archivo_dui_apoderado` varchar(255) DEFAULT NULL,
  `archivo_poder` varchar(255) DEFAULT NULL,
  `archivo_autorizacion` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `comprobante_pago` varchar(255) DEFAULT NULL,
  `estado_pago` enum('pendiente','recibido','verificado') NOT NULL DEFAULT 'pendiente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `declaraciones`
--

INSERT INTO `declaraciones` (`id`, `codigo_seguimiento`, `nombre_contribuyente`, `direccion_establecimiento`, `razon_social`, `nombre_comercial`, `nit_dui`, `nrc`, `distrito_fiscal`, `municipio_residencia_fiscal`, `anio`, `monto_activo`, `correo`, `archivo_pdf`, `estado`, `tipo_solicitante`, `archivo_dui_apoderado`, `archivo_poder`, `archivo_autorizacion`, `observaciones`, `comprobante_pago`, `estado_pago`, `created_at`, `updated_at`) VALUES
(1, 'DECL-2026-00001', 'Omar Alberto Escobar Torres', 'Gruta del Barrio El Calvario', 'Distribuidora Gastronómica S.A. de C.V.', 'Cafetería El Aroma', '1111-111111-111-1', '01234567', 'La Paz Este', 'San Rafael Obrajuelo', '2025', 1250.00, 'omaralbertoescobartorres7@gmail.com', 'declaraciones/uOswZxVzEDwy6IzZvCFhcAGKpCmXCA2rUf2fRlHA.pdf', 'finalizado', 'propietario', NULL, NULL, NULL, NULL, 'comprobantes/comprobante_DECL-2026-00001_1771343684.pdf', 'recibido', '2026-02-17 15:08:10', '2026-02-17 16:07:51'),
(2, 'DECL-2026-00002', 'Fátima Rosibel Hernández Cruz', 'Col. Las brisas 2', 'Las Martas S.A C.V', 'Las Martas', '1111-111111-111-1', '01234567', 'La Paz Este', 'San Rafael Obrajuelo', '2025', 1250.00, 'omaralbertoescobartorres7@gmail.com', 'declaraciones/iV19BiHgOZujyNLk7B0xCwH1wdQ8MJUz06r1cuIW.pdf', 'en_proceso', 'propietario', NULL, NULL, NULL, NULL, NULL, 'pendiente', '2026-02-18 19:30:07', '2026-02-18 19:48:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_cuenta`
--

CREATE TABLE `estados_cuenta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tipo_consulta` enum('empresa','inmueble') NOT NULL,
  `distrito` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `codigo_seguimiento` varchar(255) NOT NULL,
  `estado` enum('pendiente','en_proceso','aprobado','rechazado','observado','subsanado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente',
  `observaciones` text DEFAULT NULL,
  `comprobante_pago` varchar(255) DEFAULT NULL,
  `estado_pago` enum('pendiente','recibido','verificado') NOT NULL DEFAULT 'pendiente',
  `nombre_contribuyente` varchar(255) DEFAULT NULL,
  `tipo_persona` varchar(255) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `denominacion_comercial` varchar(255) DEFAULT NULL,
  `nit_dui` varchar(255) DEFAULT NULL,
  `nombre_propietario` varchar(255) DEFAULT NULL,
  `dui_nit_inmueble` varchar(255) DEFAULT NULL,
  `direccion_inmueble` varchar(255) DEFAULT NULL,
  `matricula_inmueble` varchar(255) DEFAULT NULL,
  `archivo_dui` varchar(255) DEFAULT NULL,
  `archivo_poder` varchar(255) DEFAULT NULL,
  `archivo_autorizacion` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `estados_cuenta`
--

INSERT INTO `estados_cuenta` (`id`, `tipo_consulta`, `distrito`, `correo`, `codigo_seguimiento`, `estado`, `observaciones`, `comprobante_pago`, `estado_pago`, `nombre_contribuyente`, `tipo_persona`, `direccion`, `denominacion_comercial`, `nit_dui`, `nombre_propietario`, `dui_nit_inmueble`, `direccion_inmueble`, `matricula_inmueble`, `archivo_dui`, `archivo_poder`, `archivo_autorizacion`, `created_at`, `updated_at`) VALUES
(1, 'empresa', 'San Rafael Obrajuelo', 'omaralbertoescobartorres7@gmail.com', 'EC-2C370A87', 'aprobado', NULL, 'comprobantes/comprobante_EC-2C370A87_1771346599.pdf', 'recibido', 'Omar Alberto Escobar Torres', 'propietario', 'Barrio el Calvario', 'Ejemplo1', '1111-111111-111-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-02-17 16:22:00', '2026-02-18 19:35:14');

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

--
-- Volcado de datos para la tabla `historial_declaraciones`
--

INSERT INTO `historial_declaraciones` (`id`, `declaracion_id`, `user_id`, `accion`, `estado_anterior`, `estado_nuevo`, `descripcion`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'estado_cambiado', 'pendiente', 'en_proceso', NULL, '2026-02-17 15:30:06', '2026-02-17 15:30:06'),
(2, 1, 5, 'estado_cambiado', 'en_proceso', 'observado', NULL, '2026-02-17 15:31:47', '2026-02-17 15:31:47'),
(3, 1, 5, 'estado_cambiado', 'observado', 'aprobado', NULL, '2026-02-17 15:37:28', '2026-02-17 15:37:28'),
(4, 1, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-17 15:42:16', '2026-02-17 15:42:16'),
(5, 1, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-17 15:54:03', '2026-02-17 15:54:03'),
(6, 1, 5, 'estado_cambiado', 'emision_recibos', 'envio_recibos', NULL, '2026-02-17 15:59:53', '2026-02-17 15:59:53'),
(7, 1, 5, 'estado_cambiado', 'envio_recibos', 'finalizado', NULL, '2026-02-17 16:07:51', '2026-02-17 16:07:51'),
(8, 2, 5, 'estado_cambiado', 'pendiente', 'observado', NULL, '2026-02-18 19:30:43', '2026-02-18 19:30:43'),
(9, 2, 5, 'estado_cambiado', 'observado', 'aprobado', NULL, '2026-02-18 19:30:56', '2026-02-18 19:30:56'),
(10, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:29', '2026-02-18 19:32:29'),
(11, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:32', '2026-02-18 19:32:32'),
(12, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:36', '2026-02-18 19:32:36'),
(13, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:39', '2026-02-18 19:32:39'),
(14, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:43', '2026-02-18 19:32:43'),
(15, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:47', '2026-02-18 19:32:47'),
(16, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:49', '2026-02-18 19:32:49'),
(17, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:53', '2026-02-18 19:32:53'),
(18, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:56', '2026-02-18 19:32:56'),
(19, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:32:59', '2026-02-18 19:32:59'),
(20, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:03', '2026-02-18 19:33:03'),
(21, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:05', '2026-02-18 19:33:05'),
(22, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:09', '2026-02-18 19:33:09'),
(23, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:12', '2026-02-18 19:33:12'),
(24, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:16', '2026-02-18 19:33:16'),
(25, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:19', '2026-02-18 19:33:19'),
(26, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:21', '2026-02-18 19:33:21'),
(27, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:24', '2026-02-18 19:33:24'),
(28, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:28', '2026-02-18 19:33:28'),
(29, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:31', '2026-02-18 19:33:31'),
(30, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:35', '2026-02-18 19:33:35'),
(31, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:38', '2026-02-18 19:33:38'),
(32, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:42', '2026-02-18 19:33:42'),
(33, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:45', '2026-02-18 19:33:45'),
(34, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:48', '2026-02-18 19:33:48'),
(35, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:51', '2026-02-18 19:33:51'),
(36, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:54', '2026-02-18 19:33:54'),
(37, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:33:58', '2026-02-18 19:33:58'),
(38, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:34:01', '2026-02-18 19:34:01'),
(39, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:34:05', '2026-02-18 19:34:05'),
(40, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:34:09', '2026-02-18 19:34:09'),
(41, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:34:13', '2026-02-18 19:34:13'),
(42, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:34:15', '2026-02-18 19:34:15'),
(43, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:34:18', '2026-02-18 19:34:18'),
(44, 2, 5, 'estado_cambiado', 'aprobado', 'aprobado', NULL, '2026-02-18 19:34:45', '2026-02-18 19:34:45'),
(45, 2, 5, 'estado_cambiado', 'aprobado', 'en_proceso', NULL, '2026-02-18 19:48:38', '2026-02-18 19:48:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_estados_cuenta`
--

CREATE TABLE `historial_estados_cuenta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `estado_cuenta_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estado_anterior` varchar(255) DEFAULT NULL,
  `estado_nuevo` varchar(255) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `historial_estados_cuenta`
--

INSERT INTO `historial_estados_cuenta` (`id`, `estado_cuenta_id`, `user_id`, `estado_anterior`, `estado_nuevo`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'pendiente', 'en_proceso', NULL, '2026-02-17 16:36:14', '2026-02-17 16:36:14'),
(2, 1, 5, 'en_proceso', 'observado', NULL, '2026-02-17 16:37:19', '2026-02-17 16:37:19'),
(3, 1, 5, 'observado', 'aprobado', NULL, '2026-02-17 16:39:37', '2026-02-17 16:39:37'),
(4, 1, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-17 16:45:50', '2026-02-17 16:45:50'),
(5, 1, 5, 'envio_recibos', 'envio_recibos', NULL, '2026-02-17 17:01:55', '2026-02-17 17:01:55'),
(6, 1, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-17 17:03:34', '2026-02-17 17:03:34'),
(7, 1, 5, 'finalizado', 'aprobado', NULL, '2026-02-18 19:35:14', '2026-02-18 19:35:14'),
(8, 1, 5, 'aprobado', 'aprobado', NULL, '2026-02-18 19:40:58', '2026-02-18 19:40:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_tramites`
--

CREATE TABLE `historial_tramites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tramite_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `estado_anterior` varchar(255) DEFAULT NULL,
  `estado_nuevo` varchar(255) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `historial_tramites`
--

INSERT INTO `historial_tramites` (`id`, `tramite_id`, `user_id`, `estado_anterior`, `estado_nuevo`, `observaciones`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'pendiente', 'en_proceso', NULL, '2026-02-17 17:34:11', '2026-02-17 17:34:11'),
(2, 1, 5, 'en_proceso', 'observado', NULL, '2026-02-17 17:35:23', '2026-02-17 17:35:23'),
(3, 1, 5, 'observado', 'aprobado', NULL, '2026-02-17 17:38:01', '2026-02-17 17:38:01'),
(4, 1, 5, 'emision_recibos', 'emision_recibos', NULL, '2026-02-17 19:19:44', '2026-02-17 19:19:44'),
(5, 1, 5, 'emision_recibos', 'emision_recibos', NULL, '2026-02-17 19:30:16', '2026-02-17 19:30:16'),
(6, 1, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-17 19:32:29', '2026-02-17 19:32:29'),
(7, 1, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-17 19:33:52', '2026-02-17 19:33:52'),
(8, 2, 5, 'pendiente', 'en_proceso', NULL, '2026-02-17 19:54:00', '2026-02-17 19:54:00'),
(9, 2, 5, 'en_proceso', 'observado', NULL, '2026-02-17 19:55:14', '2026-02-17 19:55:14'),
(10, 2, 5, 'observado', 'aprobado', NULL, '2026-02-17 19:58:57', '2026-02-17 19:58:57'),
(11, 2, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-17 20:04:33', '2026-02-17 20:04:33'),
(12, 2, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-17 20:06:02', '2026-02-17 20:06:02'),
(13, 3, 5, 'pendiente', 'en_proceso', NULL, '2026-02-17 20:29:08', '2026-02-17 20:29:08'),
(14, 3, 5, 'en_proceso', 'observado', NULL, '2026-02-17 20:30:03', '2026-02-17 20:30:03'),
(15, 3, 5, 'observado', 'aprobado', NULL, '2026-02-17 20:41:53', '2026-02-17 20:41:53'),
(16, 3, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-17 20:50:44', '2026-02-17 20:50:44'),
(17, 3, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-17 20:51:43', '2026-02-17 20:51:43'),
(18, 4, 5, 'pendiente', 'en_proceso', NULL, '2026-02-17 21:43:57', '2026-02-17 21:43:57'),
(19, 4, 5, 'en_proceso', 'observado', NULL, '2026-02-17 21:48:37', '2026-02-17 21:48:37'),
(20, 4, 5, 'observado', 'subsanado', NULL, '2026-02-17 21:53:21', '2026-02-17 21:53:21'),
(21, 4, 5, 'subsanado', 'aprobado', NULL, '2026-02-17 21:55:20', '2026-02-17 21:55:20'),
(22, 4, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-18 00:47:08', '2026-02-18 00:47:08'),
(23, 4, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-18 00:48:15', '2026-02-18 00:48:15'),
(24, 5, 5, 'pendiente', 'en_proceso', NULL, '2026-02-18 01:32:18', '2026-02-18 01:32:18'),
(25, 5, 5, 'en_proceso', 'observado', NULL, '2026-02-18 01:36:04', '2026-02-18 01:36:04'),
(26, 5, 5, 'observado', 'aprobado', NULL, '2026-02-18 01:44:16', '2026-02-18 01:44:16'),
(27, 5, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-18 01:57:41', '2026-02-18 01:57:41'),
(28, 5, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-18 02:00:02', '2026-02-18 02:00:02'),
(29, 6, 5, 'pendiente', 'en_proceso', NULL, '2026-02-18 03:22:09', '2026-02-18 03:22:09'),
(30, 6, 5, 'en_proceso', 'observado', NULL, '2026-02-18 03:23:19', '2026-02-18 03:23:19'),
(31, 6, 5, 'observado', 'aprobado', NULL, '2026-02-18 03:28:50', '2026-02-18 03:28:50'),
(32, 6, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-18 03:35:07', '2026-02-18 03:35:07'),
(33, 6, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-18 03:36:47', '2026-02-18 03:36:47'),
(34, 7, 5, 'pendiente', 'en_proceso', NULL, '2026-02-18 13:06:16', '2026-02-18 13:06:16'),
(35, 7, 5, 'en_proceso', 'observado', NULL, '2026-02-18 13:07:13', '2026-02-18 13:07:13'),
(36, 7, 5, 'subsanado', 'aprobado', NULL, '2026-02-18 13:09:48', '2026-02-18 13:09:48'),
(37, 7, 5, 'emision_recibos', 'envio_recibos', NULL, '2026-02-18 14:12:21', '2026-02-18 14:12:21'),
(38, 7, 5, 'envio_recibos', 'envio_recibos', NULL, '2026-02-18 14:14:11', '2026-02-18 14:14:11'),
(39, 7, 5, 'envio_recibos', 'envio_recibos', NULL, '2026-02-18 14:19:26', '2026-02-18 14:19:26'),
(40, 7, 5, 'envio_recibos', 'finalizado', NULL, '2026-02-18 14:19:38', '2026-02-18 14:19:38'),
(41, 7, 5, 'finalizado', 'aprobado', NULL, '2026-02-18 19:42:13', '2026-02-18 19:42:13');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_21_174308_create_declaracions_table', 1),
(5, '2026_01_23_180000_add_observaciones_to_declaraciones_table', 1),
(6, '2026_01_24_210000_add_new_fields_to_declaraciones', 1),
(7, '2026_01_25_045945_add_codigo_seguimiento_to_declaraciones', 1),
(8, '2026_01_25_045957_create_respuestas_declaraciones_table', 1),
(9, '2026_01_26_012915_create_historial_declaraciones_table', 1),
(10, '2026_01_26_145514_create_correcciones_declaraciones_table', 1),
(11, '2026_01_29_172633_add_apoderado_fields_to_declaraciones_table', 1),
(12, '2026_02_05_000001_add_rol_distrito_to_users', 1),
(13, '2026_02_05_000002_create_estados_cuenta_table', 1),
(14, '2026_02_10_000001_create_tramites_table', 1),
(15, '2026_02_10_000002_create_historial_tramites_table', 1),
(16, '2026_02_13_000001_add_observado_subsanado_states', 1),
(17, '2026_02_13_000002_add_comprobante_pago', 1),
(18, '2026_02_13_204700_add_new_estados_to_tables', 1),
(19, '2026_02_14_000001_add_new_status_workflow', 1),
(20, '2026_02_16_210000_standardize_declaracion_statuses', 1);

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
-- Estructura de tabla para la tabla `respuestas_estados_cuenta`
--

CREATE TABLE `respuestas_estados_cuenta` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `estado_cuenta_id` bigint(20) UNSIGNED NOT NULL,
  `respuesta_texto` text NOT NULL,
  `archivo_adjunto` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `respuestas_tramites`
--

CREATE TABLE `respuestas_tramites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tramite_id` bigint(20) UNSIGNED NOT NULL,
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
-- Estructura de tabla para la tabla `tramites`
--

CREATE TABLE `tramites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `codigo_seguimiento` varchar(255) NOT NULL,
  `tipo` enum('acta_catastral','constancia_no_jurisdiccion','licencia_funcionamiento','licencia_bebidas','licencia_tragamonedas','permiso_vallas','permiso_postes') NOT NULL,
  `estado` enum('pendiente','en_proceso','aprobado','rechazado','observado','subsanado','emision_recibos','envio_recibos','finalizado') DEFAULT 'pendiente',
  `nombre_solicitante` varchar(255) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `distrito` varchar(255) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `razon_social` varchar(255) DEFAULT NULL,
  `nombre_comercial` varchar(255) DEFAULT NULL,
  `nit_dui` varchar(255) DEFAULT NULL,
  `nrc` varchar(255) DEFAULT NULL,
  `actividad_economica` varchar(255) DEFAULT NULL,
  `matricula_inmueble` varchar(255) DEFAULT NULL,
  `alto` decimal(8,2) DEFAULT NULL,
  `ancho` decimal(8,2) DEFAULT NULL,
  `metros_cuadrados` decimal(10,2) DEFAULT NULL,
  `cantidad_caras` int(11) DEFAULT NULL,
  `cantidad_postes` int(11) DEFAULT NULL,
  `metros_lineales_cable` decimal(10,2) DEFAULT NULL,
  `archivo_dui` varchar(255) DEFAULT NULL,
  `archivo_escritura` varchar(255) DEFAULT NULL,
  `archivo_solvencia_municipal` varchar(255) DEFAULT NULL,
  `archivo_solvencia_policial` varchar(255) DEFAULT NULL,
  `archivo_antecedentes_penales` varchar(255) DEFAULT NULL,
  `archivo_solicitud_consejo` varchar(255) DEFAULT NULL,
  `archivo_fotomontaje` varchar(255) DEFAULT NULL,
  `archivo_plano` varchar(255) DEFAULT NULL,
  `archivo_nrc` varchar(255) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `comprobante_pago` varchar(255) DEFAULT NULL,
  `estado_pago` enum('pendiente','recibido','verificado') NOT NULL DEFAULT 'pendiente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tramites`
--

INSERT INTO `tramites` (`id`, `codigo_seguimiento`, `tipo`, `estado`, `nombre_solicitante`, `correo`, `distrito`, `direccion`, `razon_social`, `nombre_comercial`, `nit_dui`, `nrc`, `actividad_economica`, `matricula_inmueble`, `alto`, `ancho`, `metros_cuadrados`, `cantidad_caras`, `cantidad_postes`, `metros_lineales_cable`, `archivo_dui`, `archivo_escritura`, `archivo_solvencia_municipal`, `archivo_solvencia_policial`, `archivo_antecedentes_penales`, `archivo_solicitud_consejo`, `archivo_fotomontaje`, `archivo_plano`, `archivo_nrc`, `observaciones`, `comprobante_pago`, `estado_pago`, `created_at`, `updated_at`) VALUES
(1, 'TR-A3C4868D', 'acta_catastral', 'finalizado', 'Omar Alberto Escobar Torres', 'omaralbertoescobartorres7@gmail.com', 'San Rafael Obrajuelo', 'Barrio el Calvario', NULL, NULL, '1111-111111-111-1', NULL, NULL, '60012345-00000', NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/acta_catastral/ICuYVbRiFLaXWPDjidsxhBqcq4xNsZEt1zRI6FY9.pdf', 'tramites/acta_catastral/1t1rgTEF3grJdVZrhbNKkwzGpxeYwMZhzdsJlKOT.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'comprobantes/comprobante_TR-A3C4868D_1771350100.pdf', 'recibido', '2026-02-17 17:23:08', '2026-02-17 19:33:52'),
(2, 'TR-DF7F0DEA', 'constancia_no_jurisdiccion', 'finalizado', 'Omar Alberto Escobar Torres', 'omaralbertoescobartorres7@gmail.com', 'San Rafael Obrajuelo', 'Barrio el Calvario', NULL, NULL, '1111-111111-111-1', NULL, NULL, '60012345-00000', NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/constancia_no_jurisdiccion/qXmaLCFf7Kkq59mbAgyMvEidAlXtNko6UgMxGfK7.pdf', 'tramites/constancia_no_jurisdiccion/KvERBkxqjJ63hJPMp6P8gTcWrYQf2n6EOTvMiaHi.pdf', 'tramites/constancia_no_jurisdiccion/XtmAktFJsu0IrWfHBdSucBH6ruROqzlFw3XmSngL.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'comprobantes/comprobante_TR-DF7F0DEA_1771358521.pdf', 'recibido', '2026-02-17 19:45:55', '2026-02-17 20:06:02'),
(3, 'TR-12F4A1C9', 'licencia_funcionamiento', 'finalizado', 'Omar Alberto Escobar Torres', 'omaralbertoescobartorres7@gmail.com', 'San Rafael Obrajuelo', 'Barrio el Calvario', 'Distribuidora Gastronómica S.A. de C.V.', 'Cafetería El Aroma', '1111-111111-111-1', '01234567', 'Venta de Cafe', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/licencia_funcionamiento/IENWdMSJb4A5cGMvjCpkTpaT0z2pLIB09fLioqU0.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/licencia_funcionamiento/FEKNdd677fzAeABCPx0kHaDQ69jANPYVXZ0eNoVq.pdf', NULL, 'comprobantes/comprobante_TR-12F4A1C9_1771361103.pdf', 'recibido', '2026-02-17 20:16:38', '2026-02-17 20:51:43'),
(4, 'TR-78819136', 'licencia_bebidas', 'finalizado', 'Omar Alberto Escobar Torres', 'omaralbertoescobartorres7@gmail.com', 'San Rafael Obrajuelo', 'Barrio el Calvario', 'Distribuidora Gastronómica S.A. de C.V.', 'Cafetería El Aroma', '1111-111111-111-1', '01234567', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/licencia_bebidas/VHfFNguoT4rGx7elRYSMwEk8xMLXPasR9zkyLztE.pdf', 'tramites/licencia_bebidas/kTMhFidxibVvnOwTivB6sD3aAhDEgkGnkp3xEoHj.pdf', 'tramites/licencia_bebidas/wH6oFH4BxahiAxm6ffB8oQYTIUYMUd2bcDke71xA.pdf', 'tramites/licencia_bebidas/gvEAAmYfl7fg6kE8MIrhejnsTBs63brjKMAIf412.pdf', NULL, NULL, NULL, NULL, 'comprobantes/comprobante_TR-78819136_1771365483.pdf', 'recibido', '2026-02-17 21:21:37', '2026-02-18 00:48:14'),
(5, 'TR-79E19D57', 'licencia_tragamonedas', 'finalizado', 'Omar Alberto Escobar Torres', 'omaralbertoescobartorres7@gmail.com', 'San Rafael Obrajuelo', 'Barrio el Calvario', 'Distribuidora Gastronómica S.A. de C.V.', 'Cafetería El Aroma', '1111-111111-111-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/licencia_tragamonedas/MLNjsLNJzf84YmtTwQsn9dDUOtvL6fccw1bRLUN4.pdf', 'tramites/licencia_tragamonedas/U6Gqi8R92wuuJ5p05S8u72u9Zpz20h0qBoRK7Vff.pdf', 'tramites/licencia_tragamonedas/FT7T8lbhYwAn5utMy8MKfKgGKBr9KFEs9xWTOYsR.pdf', 'tramites/licencia_tragamonedas/Kos0mze8z71HTE7L96oDbxCOxrA2Pfvz6uAmvB66.pdf', NULL, NULL, NULL, NULL, 'comprobantes/comprobante_TR-79E19D57_1771379520.pdf', 'recibido', '2026-02-18 01:16:17', '2026-02-18 02:00:02'),
(6, 'TR-8F57FC18', 'permiso_vallas', 'finalizado', 'Omar Alberto Escobar Torres', 'omaralbertoescobartorres7@gmail.com', 'San Rafael Obrajuelo', 'Barrio el Calvario', 'Distribuidora Gastronómica S.A. de C.V.', 'Cafetería El Aroma', '1111-111111-111-1', NULL, NULL, NULL, 6.00, 12.00, 72.00, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/permiso_vallas/WC3Dzet5ah9ls1754WTFteKRegKr5RmZCjNOt70H.pdf', NULL, NULL, NULL, 'comprobantes/comprobante_TR-8F57FC18_1771385562.pdf', 'recibido', '2026-02-18 02:50:54', '2026-02-18 03:36:47'),
(7, 'TR-E6065D6B', 'permiso_postes', 'aprobado', 'Omar Alberto Escobar Torres', 'omaralbertoescobartorres7@gmail.com', 'San Rafael Obrajuelo', 'Barrio el Calvario', 'Distribuidora Gastronómica S.A. de C.V.', 'Cafetería El Aroma', '1111-111111-111-2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 10, 500.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'tramites/permiso_postes/y96yyVCgBYaN5EtlTLdIgv2nkQdukAmhywbsq9oU.pdf', NULL, NULL, 'comprobantes/comprobante_TR-E6065D6B_1771423819.pdf', 'recibido', '2026-02-18 12:53:41', '2026-02-18 19:42:13');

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
  `rol` enum('admin','delegado') NOT NULL DEFAULT 'delegado',
  `distrito` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `rol`, `distrito`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrador', 'admin@lapazeste.gob.sv', NULL, '$2y$12$b42XKjzp7.Xh6W2xyEIMLO89DK//lEM73uJzTcI3JojKCVWnECORK', 'admin', NULL, NULL, '2026-02-17 15:00:43', '2026-02-17 15:00:43'),
(2, 'Delegado Subgerencia Tributaria', 'delegadosubgerenciatributaria@lapazeste.gob.sv', NULL, '$2y$12$ezVPbfhuQgWwAEMayeHRGesB6qkm4vJwMKyhC8t2MmtsPmBej9Hnu', 'admin', NULL, NULL, '2026-02-17 15:00:43', '2026-02-17 15:00:43'),
(3, 'Catastro Delegado', 'catastro.delegado@gmail.com', NULL, '$2y$12$ezVPbfhuQgWwAEMayeHRGesB6qkm4vJwMKyhC8t2MmtsPmBej9Hnu', 'admin', NULL, NULL, '2026-02-17 15:00:43', '2026-02-17 15:00:43'),
(4, 'Omar Escobar', 'omaralbertoescobartorres7@gmail.com', NULL, '$2y$12$ezVPbfhuQgWwAEMayeHRGesB6qkm4vJwMKyhC8t2MmtsPmBej9Hnu', 'admin', NULL, NULL, '2026-02-17 15:00:43', '2026-02-17 15:00:43'),
(5, 'Tributaria La Paz Este', 'tributaria@lapazeste.gob.sv', NULL, '$2y$12$ezVPbfhuQgWwAEMayeHRGesB6qkm4vJwMKyhC8t2MmtsPmBej9Hnu', 'admin', NULL, NULL, '2026-02-17 15:00:43', '2026-02-17 15:00:43'),
(6, 'Delegado San Juan Nonualco', 'delegado.sanjuan@lapazeste.gob.sv', NULL, '$2y$12$ezVPbfhuQgWwAEMayeHRGesB6qkm4vJwMKyhC8t2MmtsPmBej9Hnu', 'delegado', 'San Juan Nonualco', NULL, '2026-02-17 15:00:43', '2026-02-17 15:00:43'),
(7, 'Delegado San Rafael Obrajuelo', 'delegado.sanrafael@lapazeste.gob.sv', NULL, '$2y$12$ezVPbfhuQgWwAEMayeHRGesB6qkm4vJwMKyhC8t2MmtsPmBej9Hnu', 'delegado', 'San Rafael Obrajuelo', NULL, '2026-02-17 15:00:43', '2026-02-17 15:00:43'),
(8, 'Test User', 'test@example.com', '2026-02-17 15:00:45', '$2y$12$SjFWg2007eXH7ZwlR0NHD.3dJqTiEEoWiAIdSOQ9Ldvbiiu05ok9W', 'delegado', NULL, 'obOo7ungbR', '2026-02-17 15:00:45', '2026-02-17 15:00:45');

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
-- Indices de la tabla `correcciones_estados_cuenta`
--
ALTER TABLE `correcciones_estados_cuenta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `correcciones_estados_cuenta_estado_cuenta_id_foreign` (`estado_cuenta_id`);

--
-- Indices de la tabla `correcciones_tramites`
--
ALTER TABLE `correcciones_tramites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `correcciones_tramites_tramite_id_foreign` (`tramite_id`);

--
-- Indices de la tabla `declaraciones`
--
ALTER TABLE `declaraciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `declaraciones_codigo_seguimiento_unique` (`codigo_seguimiento`),
  ADD KEY `declaraciones_codigo_seguimiento_index` (`codigo_seguimiento`);

--
-- Indices de la tabla `estados_cuenta`
--
ALTER TABLE `estados_cuenta`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `estados_cuenta_codigo_seguimiento_unique` (`codigo_seguimiento`);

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
-- Indices de la tabla `historial_estados_cuenta`
--
ALTER TABLE `historial_estados_cuenta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `historial_estados_cuenta_estado_cuenta_id_foreign` (`estado_cuenta_id`),
  ADD KEY `historial_estados_cuenta_user_id_foreign` (`user_id`);

--
-- Indices de la tabla `historial_tramites`
--
ALTER TABLE `historial_tramites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `historial_tramites_tramite_id_foreign` (`tramite_id`),
  ADD KEY `historial_tramites_user_id_foreign` (`user_id`);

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
-- Indices de la tabla `respuestas_estados_cuenta`
--
ALTER TABLE `respuestas_estados_cuenta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `respuestas_estados_cuenta_estado_cuenta_id_foreign` (`estado_cuenta_id`);

--
-- Indices de la tabla `respuestas_tramites`
--
ALTER TABLE `respuestas_tramites`
  ADD PRIMARY KEY (`id`),
  ADD KEY `respuestas_tramites_tramite_id_foreign` (`tramite_id`);

--
-- Indices de la tabla `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indices de la tabla `tramites`
--
ALTER TABLE `tramites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tramites_codigo_seguimiento_unique` (`codigo_seguimiento`);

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
-- AUTO_INCREMENT de la tabla `correcciones_estados_cuenta`
--
ALTER TABLE `correcciones_estados_cuenta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `correcciones_tramites`
--
ALTER TABLE `correcciones_tramites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `declaraciones`
--
ALTER TABLE `declaraciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estados_cuenta`
--
ALTER TABLE `estados_cuenta`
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT de la tabla `historial_estados_cuenta`
--
ALTER TABLE `historial_estados_cuenta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `historial_tramites`
--
ALTER TABLE `historial_tramites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de la tabla `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `respuestas_declaraciones`
--
ALTER TABLE `respuestas_declaraciones`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `respuestas_estados_cuenta`
--
ALTER TABLE `respuestas_estados_cuenta`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `respuestas_tramites`
--
ALTER TABLE `respuestas_tramites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tramites`
--
ALTER TABLE `tramites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `correcciones_declaraciones`
--
ALTER TABLE `correcciones_declaraciones`
  ADD CONSTRAINT `correcciones_declaraciones_declaracion_id_foreign` FOREIGN KEY (`declaracion_id`) REFERENCES `declaraciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `correcciones_estados_cuenta`
--
ALTER TABLE `correcciones_estados_cuenta`
  ADD CONSTRAINT `correcciones_estados_cuenta_estado_cuenta_id_foreign` FOREIGN KEY (`estado_cuenta_id`) REFERENCES `estados_cuenta` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `correcciones_tramites`
--
ALTER TABLE `correcciones_tramites`
  ADD CONSTRAINT `correcciones_tramites_tramite_id_foreign` FOREIGN KEY (`tramite_id`) REFERENCES `tramites` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `historial_declaraciones`
--
ALTER TABLE `historial_declaraciones`
  ADD CONSTRAINT `historial_declaraciones_declaracion_id_foreign` FOREIGN KEY (`declaracion_id`) REFERENCES `declaraciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `historial_declaraciones_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `historial_estados_cuenta`
--
ALTER TABLE `historial_estados_cuenta`
  ADD CONSTRAINT `historial_estados_cuenta_estado_cuenta_id_foreign` FOREIGN KEY (`estado_cuenta_id`) REFERENCES `estados_cuenta` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `historial_estados_cuenta_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `historial_tramites`
--
ALTER TABLE `historial_tramites`
  ADD CONSTRAINT `historial_tramites_tramite_id_foreign` FOREIGN KEY (`tramite_id`) REFERENCES `tramites` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `historial_tramites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `respuestas_declaraciones`
--
ALTER TABLE `respuestas_declaraciones`
  ADD CONSTRAINT `respuestas_declaraciones_declaracion_id_foreign` FOREIGN KEY (`declaracion_id`) REFERENCES `declaraciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `respuestas_estados_cuenta`
--
ALTER TABLE `respuestas_estados_cuenta`
  ADD CONSTRAINT `respuestas_estados_cuenta_estado_cuenta_id_foreign` FOREIGN KEY (`estado_cuenta_id`) REFERENCES `estados_cuenta` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `respuestas_tramites`
--
ALTER TABLE `respuestas_tramites`
  ADD CONSTRAINT `respuestas_tramites_tramite_id_foreign` FOREIGN KEY (`tramite_id`) REFERENCES `tramites` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
