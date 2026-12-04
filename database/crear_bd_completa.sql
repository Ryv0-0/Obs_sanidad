
CREATE DATABASE IF NOT EXISTS obs_sanidad_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE obs_sanidad_db;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS historial_acciones;
DROP TABLE IF EXISTS actas_inspeccion;
DROP TABLE IF EXISTS establecimientos;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

-- ==========================================
-- 1. USUARIOS DEL SISTEMA
-- ==========================================

CREATE TABLE usuarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    correo VARCHAR(180) UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('administrador','inspector','consulta')
        NOT NULL DEFAULT 'inspector',
    estado ENUM('activo','inactivo')
        NOT NULL DEFAULT 'activo',
    ultimo_acceso DATETIME NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ==========================================
-- 2. ESTABLECIMIENTOS
-- ==========================================

CREATE TABLE establecimientos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NULL,
    razon_social VARCHAR(200) NOT NULL,
    nombre_comercial VARCHAR(200) NULL,
    nit VARCHAR(30) NULL,
    tipo_establecimiento VARCHAR(150) NULL,
    direccion VARCHAR(250) NULL,
    municipio VARCHAR(120) DEFAULT 'El Carmen de Viboral',
    departamento VARCHAR(120) DEFAULT 'Antioquia',
    telefono VARCHAR(50) NULL,
    correo VARCHAR(180) NULL,
    propietario VARCHAR(180) NULL,
    estado ENUM('activo','inactivo')
        NOT NULL DEFAULT 'activo',
    observaciones TEXT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_establecimiento_nombre (razon_social),
    INDEX idx_establecimiento_nit (nit)
) ENGINE=InnoDB;

-- ==========================================
-- 3. ACTAS E INSPECCIONES SANITARIAS
-- ==========================================

CREATE TABLE actas_inspeccion (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    acta_numero VARCHAR(30) NOT NULL,

    establecimiento_id BIGINT UNSIGNED NULL,

    establecimiento VARCHAR(200) NOT NULL,
    inspector VARCHAR(180) NOT NULL,

    tipo_formato VARCHAR(30) NOT NULL,

    calificacion_total DECIMAL(6,2) DEFAULT 0.00,

    concepto_sanitario VARCHAR(120) NULL,

    fecha_inspeccion DATE NULL,

    estado ENUM(
        'borrador',
        'completada',
        'anulada'
    ) NOT NULL DEFAULT 'completada',

    datos_json LONGTEXT NOT NULL,

    usuario_id BIGINT UNSIGNED NULL,

    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_acta_numero (acta_numero),
    INDEX idx_acta_formato (tipo_formato),
    INDEX idx_acta_fecha (fecha_inspeccion),
    INDEX idx_acta_estado (estado),
    INDEX idx_acta_establecimiento (establecimiento_id),

    CONSTRAINT fk_acta_establecimiento
        FOREIGN KEY (establecimiento_id)
        REFERENCES establecimientos(id)
        ON DELETE SET NULL,

    CONSTRAINT fk_acta_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE SET NULL

) ENGINE=InnoDB;

-- ==========================================
-- 4. HISTORIAL DE ACCIONES
-- ==========================================

CREATE TABLE historial_acciones (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    usuario_id BIGINT UNSIGNED NULL,

    accion VARCHAR(100) NOT NULL,

    modulo VARCHAR(100) NULL,

    descripcion TEXT NULL,

    referencia_id BIGINT UNSIGNED NULL,

    direccion_ip VARCHAR(45) NULL,

    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_historial_usuario (usuario_id),
    INDEX idx_historial_fecha (creado_en),

    CONSTRAINT fk_historial_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE SET NULL

) ENGINE=InnoDB;

-- ==========================================
-- CONFIGURACION INICIAL
-- ==========================================

SELECT 'Base de datos OBS SANIDAD creada correctamente'
AS resultado;
