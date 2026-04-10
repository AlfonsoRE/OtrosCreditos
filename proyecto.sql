-- phpMyAdmin SQL Dump
-- version 2.10.3
-- http://www.phpmyadmin.net
-- 
-- Servidor: localhost
-- Tiempo de generación: 04-02-2016 a las 21:30:41
-- Versión del servidor: 5.0.51
-- Versión de PHP: 5.2.6

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";

-- 
-- Base de datos: `proyecto`
-- 

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `actividadextraescolares`
-- 

CREATE TABLE `actividadextraescolares` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `nomact` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `actividadextraescolares`
-- 

INSERT INTO `actividadextraescolares` VALUES ('ANGEL', 'Ingenieria en Sistemas Computacionales.', '116Z0217', 'Sabatino', 'Alvarado', 9, 'ALFONSO', '88888888', 'DEPORTE', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `lecturayredaccion1`
-- 

CREATE TABLE `lecturayredaccion1` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `lecturayredaccion1`
-- 

INSERT INTO `lecturayredaccion1` VALUES ('ANGEL', 'Ingenieria en Sistemas Computacionales.', '116Z0217', 'Sabatino', 'Alvarado', 9, 'ALFONSO', '55555555', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `lecturayredaccion2`
-- 

CREATE TABLE `lecturayredaccion2` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `lecturayredaccion2`
-- 

INSERT INTO `lecturayredaccion2` VALUES ('ANGEL', 'Ingenieria en Sistemas Computacionales.', '116Z0217', 'Sabatino', 'Alvarado', 9, 'ALFONSO', '666666666', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `otroscreditos`
-- 

CREATE TABLE `otroscreditos` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `nom_curso` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `otroscreditos`
-- 

INSERT INTO `otroscreditos` VALUES ('ANGEL', 'Ingenieria en Sistemas Computacionales.', '116Z0217', 'Sabatino', 'Alvarado', 9, 'ALFONSO', '999999999', 'REDES', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `precalculo`
-- 

CREATE TABLE `precalculo` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(11) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `precalculo`
-- 

INSERT INTO `precalculo` VALUES ('ANGEL', 'Ingenieria en Sistemas Computacionales.', '116Z0217', 'Sabatino', 'Alvarado', 9, 'ALFONSO', '7777777', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `tutoriam1`
-- 

CREATE TABLE `tutoriam1` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `tutoriam1`
-- 

INSERT INTO `tutoriam1` VALUES ('Angel', 'Ingenieria en Sistemas Computacionales.', '116z0217', 'Sabatino', 'Alvarado', 9, 'Alfonso', '111111', '2015-10-06');
INSERT INTO `tutoriam1` VALUES ('juan', 'Ingenieria Electronica.', '116z0218', 'ESCOLARIZADO', 'Alvarado', 6, 'angel', '12-21-12', '2015-12-11');
INSERT INTO `tutoriam1` VALUES ('pedro', 'Licenciatura en Contaduria Publica.', '116z0219', 'ESCOLARIZADO', 'Alvarado', 4, 'hhhhhhh', 'njkkkllllllll89j', '2015-12-03');
INSERT INTO `tutoriam1` VALUES ('luis', 'Ingenieria en Sistemas Computacionales.', '116z0220', 'ESCOLARIZADO', 'Alvarado', 7, 'wqqqqq', 'wefgfd', '2015-12-10');
INSERT INTO `tutoriam1` VALUES ('carlos', 'Licenciatura en Contaduria Publica.', '116z0221', 'Sabatino', 'Medellin', 8, 'mago', 'agosto/2015/febrero/2016', '2015-12-10');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `tutoriam2`
-- 

CREATE TABLE `tutoriam2` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `tutoriam2`
-- 

INSERT INTO `tutoriam2` VALUES ('Angel', 'Ingenieria en Sistemas Computacionales.', '116z0217', 'Sabatino', 'Alvarado', 9, 'Alfonso', '22222222', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `tutoriam3`
-- 

CREATE TABLE `tutoriam3` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `tutoriam3`
-- 

INSERT INTO `tutoriam3` VALUES ('Angel', 'Ingenieria en Sistemas Computacionales.', '116z0217', 'Sabatino', 'Alvarado', 9, 'Alfonso', '333333333', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `tutoriam4`
-- 

CREATE TABLE `tutoriam4` (
  `nombre` varchar(50) NOT NULL,
  `carrera` varchar(50) NOT NULL,
  `nocontrol` varchar(8) NOT NULL,
  `modalidad` varchar(50) NOT NULL,
  `campus` varchar(50) NOT NULL,
  `semestre` int(11) NOT NULL,
  `maestro` varchar(50) NOT NULL,
  `periodo` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`nocontrol`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `tutoriam4`
-- 

INSERT INTO `tutoriam4` VALUES ('Angel', 'Ingenieria en Sistemas Computacionales.', '116z0217', 'Sabatino', 'Alvarado', 9, 'Alfonso', '444444444', '2015-10-06');

-- --------------------------------------------------------

-- 
-- Estructura de tabla para la tabla `usuario`
-- 

CREATE TABLE `usuario` (
  `nombre` varchar(60) NOT NULL,
  `login` varchar(50) NOT NULL,
  `passnormal` varchar(50) NOT NULL,
  `passadmin` varchar(50) NOT NULL,
  `materia` varchar(50) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY  (`login`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- 
-- Volcar la base de datos para la tabla `usuario`
-- 

INSERT INTO `usuario` VALUES ('Daniel Rosas Godoy', 'daniel', 'daniel', 'maestro', 'TUTORIA 1', '2015-11-23');
INSERT INTO `usuario` VALUES ('jose', 'joseyo', '12345', 'admin', 'TUTORIA 2', '2015-10-06');
INSERT INTO `usuario` VALUES ('margarita peraz', 'mago', 'mago', 'maestro', 'TUTORIA 1', '2015-12-10');
INSERT INTO `usuario` VALUES ('Angel Rosas Escobedo', 'angelyo', '1234', 'maestro', 'OTROS CREDITOS', '2015-12-10');
INSERT INTO `usuario` VALUES ('Realizado por el Residente', '', 'Jose Angel Rosas Escobedo', 'maestro', 'proyecto', '2015-11-23');
