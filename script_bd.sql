-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 25-07-2026 a las 14:47:01
-- Versión del servidor: 9.1.0
-- Versión de PHP: 8.3.14
CREATE DATABASE IF NOT EXISTS bd_todoapp
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE bd_todoapp;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bd_todoapp`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_tarea`
--

DROP TABLE IF EXISTS `tb_tarea`;
CREATE TABLE IF NOT EXISTS `tb_tarea` (
  `iIdTarea` int NOT NULL AUTO_INCREMENT,
  `iIdUsuario` int NOT NULL,
  `vTitulo` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vDescripcion` text COLLATE utf8mb4_unicode_ci,
  `bCompletada` tinyint(1) NOT NULL DEFAULT '0',
  `bActivo` tinyint(1) NOT NULL DEFAULT '1',
  `iPrioridad` tinyint NOT NULL DEFAULT '1',
  `dtFechaCreacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `dtFechaModificacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`iIdTarea`),
  KEY `idx_tarea_usuario` (`iIdUsuario`),
  KEY `idx_tarea_completada` (`bCompletada`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tb_tarea`
--

INSERT INTO `tb_tarea` (`iIdTarea`, `iIdUsuario`, `vTitulo`, `vDescripcion`, `bCompletada`, `bActivo`, `iPrioridad`, `dtFechaCreacion`, `dtFechaModificacion`) VALUES
(1, 4, 'Terminar prueba técnica actualizada', 'Descripción editada', 1, 0, 3, '2026-07-23 23:38:53', '2026-07-24 03:03:17'),
(4, 4, 'tarea 16', 'descripcion 16', 0, 1, 2, '2026-07-24 02:01:10', '2026-07-24 03:16:21'),
(5, 4, 'Tareas 355000', 'xd', 0, 1, 2, '2026-07-24 02:42:04', '2026-07-24 02:52:37'),
(6, 4, 'tarea 1r', 'x', 0, 0, 1, '2026-07-24 02:50:07', '2026-07-24 03:02:31'),
(7, 4, 'tarea 1', 'weasd', 0, 0, 2, '2026-07-24 02:52:14', '2026-07-24 03:01:45'),
(8, 4, 'tarea 12', 's55', 1, 1, 2, '2026-07-24 03:15:02', '2026-07-24 03:15:56'),
(9, 6, 'tarea 1', 'xd', 0, 1, 1, '2026-07-24 03:24:59', '2026-07-24 03:24:59'),
(10, 6, 'asd', 'asd', 0, 1, 1, '2026-07-24 03:25:56', '2026-07-24 03:25:56'),
(11, 4, 'prueba', 'sd', 0, 0, 3, '2026-07-24 04:29:22', '2026-07-25 07:49:14'),
(12, 4, 'prueba 2', 'zs', 0, 1, 1, '2026-07-24 04:43:51', '2026-07-24 04:43:51'),
(13, 4, 'prueba 1', 'xd', 0, 0, 1, '2026-07-25 07:48:52', '2026-07-25 07:49:02'),
(14, 4, 'titulo 13', 'sxdsad', 0, 1, 1, '2026-07-25 07:49:28', '2026-07-25 07:49:39');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tb_usuario`
--

DROP TABLE IF EXISTS `tb_usuario`;
CREATE TABLE IF NOT EXISTS `tb_usuario` (
  `iIdUsuario` int NOT NULL AUTO_INCREMENT,
  `vUsuario` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vContrasena` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dtFechaCreacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`iIdUsuario`),
  UNIQUE KEY `uq_usuario_vUsuario` (`vUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `tb_usuario`
--

INSERT INTO `tb_usuario` (`iIdUsuario`, `vUsuario`, `vContrasena`, `dtFechaCreacion`) VALUES
(1, 'victor123', '$2y$10$O4blMWtVf6xYn26QtdlaKuJVq6lzIKQtNa6gT7kukinV/tu2rGkmW', '2026-07-23 23:36:05'),
(2, 'victor', '$2y$10$iomNXLCa5iRe/tcb1sP1retO.Flgu7zjF2uv9H.KAjLe0.hLAIeUC', '2026-07-24 00:29:51'),
(3, 'victor1', '$2y$10$.oCjFdOOEom3o7r6tgG/..tvKDBBHyIHLlqKxTCderwM2Z12ngYeq', '2026-07-24 00:40:03'),
(4, 'VICTOR18', '$2y$10$mA0mh9PpUqwH6ncbODzI0.gIYWrKekOLud9ujQs.dx.W7alBeftLy', '2026-07-24 01:06:50'),
(6, 'ADMIN', '$2y$10$xvKOAz/cblaVppQMbBC.w.iDkeMQVx0YxrEP3x220f4sYU4nXWOQ.', '2026-07-24 03:24:34');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `tb_tarea`
--
ALTER TABLE `tb_tarea`
  ADD CONSTRAINT `fk_tarea_usuario` FOREIGN KEY (`iIdUsuario`) REFERENCES `tb_usuario` (`iIdUsuario`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


DELIMITER $$
--
-- Procedimientos
--
DROP PROCEDURE IF EXISTS `sp_ActTareaCompletado`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_ActTareaCompletado` (IN `p_iIdTarea` INT, IN `p_iIdUsuario` INT, IN `p_bCompletada` TINYINT(1))   BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM tb_tarea
        WHERE iIdTarea = p_iIdTarea
          AND iIdUsuario = p_iIdUsuario
          AND bActivo = 1
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La tarea no existe o no pertenece al usuario';
    END IF;

    UPDATE tb_tarea
    SET bCompletada = p_bCompletada
    WHERE iIdTarea = p_iIdTarea
      AND iIdUsuario = p_iIdUsuario;

    SELECT
        iIdTarea,
        iIdUsuario,
        vTitulo,
        vDescripcion,
        bCompletada,
        iPrioridad,
        dtFechaCreacion,
        dtFechaModificacion
    FROM tb_tarea
    WHERE iIdTarea = p_iIdTarea;
END$$

DROP PROCEDURE IF EXISTS `sp_EliminarTarea`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_EliminarTarea` (IN `p_iIdTarea` INT, IN `p_iIdUsuario` INT)   BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM tb_tarea
        WHERE iIdTarea = p_iIdTarea
          AND iIdUsuario = p_iIdUsuario
          AND bActivo = 1
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'La tarea no existe o no pertenece al usuario';
    END IF;

    UPDATE tb_tarea
    SET bActivo = 0
    WHERE iIdTarea = p_iIdTarea
      AND iIdUsuario = p_iIdUsuario;

    SELECT ROW_COUNT() AS filasAfectadas;
END$$

DROP PROCEDURE IF EXISTS `sp_ListarTareaUsuario`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_ListarTareaUsuario` (IN `p_iIdUsuario` INT)   BEGIN
    SELECT
        iIdTarea,
        iIdUsuario,
        vTitulo,
        vDescripcion,
        bCompletada,
        iPrioridad,
        dtFechaCreacion,
        dtFechaModificacion
    FROM tb_tarea
    WHERE iIdUsuario = p_iIdUsuario
      AND bActivo = 1
    ORDER BY dtFechaModificacion DESC;
END$$

DROP PROCEDURE IF EXISTS `sp_loguearse`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_loguearse` (IN `p_vUsuario` VARCHAR(50))   BEGIN
    SELECT
        iIdUsuario,
        vUsuario,
        vContrasena,
        dtFechaCreacion
    FROM tb_usuario
    WHERE vUsuario = p_vUsuario;
END$$

DROP PROCEDURE IF EXISTS `sp_ManTarea`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_ManTarea` (IN `p_iIdTarea` INT, IN `p_iIdUsuario` INT, IN `p_vTitulo` VARCHAR(150), IN `p_vDescripcion` TEXT, IN `p_iPrioridad` TINYINT)   BEGIN
    DECLARE v_idTarea INT;

    IF p_iIdTarea IS NULL OR p_iIdTarea = 0 THEN
        -- Insertar nueva tarea
        INSERT INTO tb_tarea (
            iIdUsuario, vTitulo, vDescripcion, bCompletada, bActivo, iPrioridad
        ) VALUES (
            p_iIdUsuario, p_vTitulo, p_vDescripcion, 0, 1, p_iPrioridad
        );

        SET v_idTarea = LAST_INSERT_ID();
    ELSE
        -- Validar que la tarea exista y pertenezca al usuario
        IF NOT EXISTS (
            SELECT 1 FROM tb_tarea
            WHERE iIdTarea = p_iIdTarea
              AND iIdUsuario = p_iIdUsuario
              AND bActivo = 1
        ) THEN
            SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'La tarea no existe o no pertenece al usuario';
        END IF;

        UPDATE tb_tarea
        SET vTitulo = p_vTitulo,
            vDescripcion = p_vDescripcion,
            iPrioridad = p_iPrioridad
        WHERE iIdTarea = p_iIdTarea
          AND iIdUsuario = p_iIdUsuario;

        SET v_idTarea = p_iIdTarea;
    END IF;

    SELECT
        iIdTarea,
        iIdUsuario,
        vTitulo,
        vDescripcion,
        bCompletada,
        iPrioridad,
        dtFechaCreacion,
        dtFechaModificacion
    FROM tb_tarea
    WHERE iIdTarea = v_idTarea;
END$$

DROP PROCEDURE IF EXISTS `sp_ObtenerTareaUsuario`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_ObtenerTareaUsuario` (IN `p_iIdTarea` INT, IN `p_iIdUsuario` INT)   BEGIN
    SELECT
        iIdTarea,
        iIdUsuario,
        vTitulo,
        vDescripcion,
        bCompletada,
        iPrioridad,
        dtFechaCreacion,
        dtFechaModificacion
    FROM tb_tarea
    WHERE iIdTarea = p_iIdTarea
      AND iIdUsuario = p_iIdUsuario
      AND bActivo = 1;
END$$

DROP PROCEDURE IF EXISTS `sp_registrarUsuario`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_registrarUsuario` (IN `p_vUsuario` VARCHAR(50), IN `p_vContrasena` VARCHAR(255))   BEGIN
    DECLARE v_existe INT DEFAULT 0;

    SELECT COUNT(*) INTO v_existe
    FROM tb_usuario
    WHERE vUsuario = p_vUsuario;

    IF v_existe > 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'El nombre de usuario ya existe';
    ELSE
        INSERT INTO tb_usuario (vUsuario, vContrasena)
        VALUES (p_vUsuario, p_vContrasena);

        SELECT
            iIdUsuario,
            vUsuario,
            dtFechaCreacion
        FROM tb_usuario
        WHERE iIdUsuario = LAST_INSERT_ID();
    END IF;
END$$

DELIMITER ;
