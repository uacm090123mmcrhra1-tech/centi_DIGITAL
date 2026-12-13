-- Base de datos Centinela Digital: reportes con ubicación GPS/dirección y sin tabla de evidencias.
CREATE DATABASE IF NOT EXISTS centi_digital CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE centi_digital;

CREATE TABLE IF NOT EXISTS persona (
  id_persona INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  apellido VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NULL,
  correo VARCHAR(150) NULL,
  PRIMARY KEY (id_persona),
  INDEX idx_persona_correo (correo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuario (
  id_usuario INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_persona INT UNSIGNED NULL,
  usuario VARCHAR(50) NOT NULL,
  contrasena VARCHAR(255) NOT NULL,
  atributo VARCHAR(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (id_usuario),
  UNIQUE KEY uq_usuario_usuario (usuario),
  UNIQUE KEY uq_usuario_persona (id_persona),
  CONSTRAINT fk_usuario_persona FOREIGN KEY (id_persona) REFERENCES persona(id_persona)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- TABLA PARA RECUPERAR CONTRASEÑAS

CREATE TABLE IF NOT EXISTS recuperacion_contrasena (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_usuario INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expira_en DATETIME NOT NULL,
    usado TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_token_hash (token_hash),
    INDEX idx_recuperacion_usuario (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reporte (
  id_reporte INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_persona INT UNSIGNED NULL,
  tipo_reporte VARCHAR(255) NOT NULL,
  descripcion_contacto TEXT NOT NULL,
  correo_datos VARCHAR(150) NULL,
  fecha_hora_recepcion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id_reporte),
  INDEX idx_reporte_persona (id_persona),
  INDEX idx_reporte_fecha (fecha_hora_recepcion),
  CONSTRAINT fk_reporte_persona FOREIGN KEY (id_persona) REFERENCES persona(id_persona)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- La ubicación queda relacionada uno a uno con cada reporte.
CREATE TABLE IF NOT EXISTS ubicacion (
  id_ubicacion INT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_reporte INT UNSIGNED NOT NULL,
  estado VARCHAR(120) NULL,
  municipio VARCHAR(120) NULL,
  colonia VARCHAR(150) NULL,
  calle VARCHAR(255) NULL,
  latitud DECIMAL(10,7) NOT NULL,
  longitud DECIMAL(10,7) NOT NULL,
  PRIMARY KEY (id_ubicacion),
  UNIQUE KEY uq_ubicacion_reporte (id_reporte),
  CONSTRAINT fk_ubicacion_reporte FOREIGN KEY (id_reporte) REFERENCES reporte(id_reporte)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
