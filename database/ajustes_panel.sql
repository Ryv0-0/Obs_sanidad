-- OBS SANIDAD: ampliacion no destructiva para panel, establecimientos y anexos.
-- Haz copia de seguridad antes de ejecutar. Este archivo no elimina tablas ni registros.
-- La base indicada debe coincidir con DB_NAME en config/config.php.
USE obs_sanidad;

CREATE TABLE IF NOT EXISTS establecimientos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NULL,
    razon_social VARCHAR(200) NOT NULL,
    nombre_comercial VARCHAR(200) NULL,
    nit VARCHAR(30) NULL,
    tipo_establecimiento VARCHAR(150) NULL,
    direccion VARCHAR(250) NULL,
    municipio VARCHAR(120) NOT NULL DEFAULT 'El Carmen de Viboral',
    departamento VARCHAR(120) NULL DEFAULT 'Antioquia',
    telefono VARCHAR(50) NULL,
    correo VARCHAR(180) NULL,
    propietario VARCHAR(180) NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'activo',
    observaciones TEXT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS actas_inspeccion (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    acta_numero VARCHAR(30) NOT NULL DEFAULT '',
    establecimiento_id BIGINT UNSIGNED NULL,
    establecimiento VARCHAR(200) NOT NULL DEFAULT 'Sin especificar',
    inspector VARCHAR(180) NOT NULL DEFAULT 'Sin especificar',
    tipo_formato VARCHAR(30) NOT NULL DEFAULT 'ft-gsa-021',
    calificacion_total DECIMAL(8,2) NULL DEFAULT 0,
    concepto_sanitario VARCHAR(120) NULL,
    fecha_inspeccion DATE NULL,
    fecha_registro DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
    firma_inspector LONGTEXT NULL,
    anexo_de_acta_id BIGINT UNSIGNED NULL,
    grupo_anexo_clave VARCHAR(255) NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'borrador',
    datos_json LONGTEXT NULL,
    usuario_id BIGINT UNSIGNED NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP PROCEDURE IF EXISTS obs_sanidad_add_column_if_missing;
DELIMITER //
CREATE PROCEDURE obs_sanidad_add_column_if_missing(
    IN p_table VARCHAR(64),
    IN p_column VARCHAR(64),
    IN p_definition TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = p_table
          AND COLUMN_NAME = p_column
    ) THEN
        SET @obs_sql = CONCAT(
            'ALTER TABLE `', REPLACE(p_table, '`', '``'),
            '` ADD COLUMN `', REPLACE(p_column, '`', '``'),
            '` ', p_definition
        );
        PREPARE obs_stmt FROM @obs_sql;
        EXECUTE obs_stmt;
        DEALLOCATE PREPARE obs_stmt;
    END IF;
END//
DELIMITER ;

CALL obs_sanidad_add_column_if_missing('usuarios', 'correo', 'VARCHAR(180) NULL');
CALL obs_sanidad_add_column_if_missing('usuarios', 'estado', 'VARCHAR(20) NOT NULL DEFAULT ''activo''');
CALL obs_sanidad_add_column_if_missing('usuarios', 'ultimo_acceso', 'DATETIME NULL');

CALL obs_sanidad_add_column_if_missing('establecimientos', 'codigo', 'VARCHAR(50) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'razon_social', 'VARCHAR(200) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'nombre_comercial', 'VARCHAR(200) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'nit', 'VARCHAR(30) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'tipo_establecimiento', 'VARCHAR(150) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'direccion', 'VARCHAR(250) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'municipio', 'VARCHAR(120) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'telefono', 'VARCHAR(50) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'correo', 'VARCHAR(180) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'propietario', 'VARCHAR(180) NULL');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'estado', 'VARCHAR(20) NOT NULL DEFAULT ''activo''');
CALL obs_sanidad_add_column_if_missing('establecimientos', 'observaciones', 'TEXT NULL');

CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'acta_numero', 'VARCHAR(30) NOT NULL DEFAULT ''''');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'establecimiento_id', 'BIGINT UNSIGNED NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'establecimiento', 'VARCHAR(200) NOT NULL DEFAULT ''Sin especificar''');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'inspector', 'VARCHAR(180) NOT NULL DEFAULT ''Sin especificar''');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'tipo_formato', 'VARCHAR(30) NOT NULL DEFAULT ''ft-gsa-021''');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'calificacion_total', 'DECIMAL(8,2) NULL DEFAULT 0');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'concepto_sanitario', 'VARCHAR(120) NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'fecha_inspeccion', 'DATE NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'fecha_registro', 'DATETIME NULL DEFAULT CURRENT_TIMESTAMP');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'firma_inspector', 'LONGTEXT NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'anexo_de_acta_id', 'BIGINT UNSIGNED NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'grupo_anexo_clave', 'VARCHAR(255) NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'latitud', 'DECIMAL(10,7) NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'longitud', 'DECIMAL(10,7) NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'estado', 'VARCHAR(20) NOT NULL DEFAULT ''borrador''');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'datos_json', 'LONGTEXT NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'usuario_id', 'BIGINT UNSIGNED NULL');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'creado_en', 'TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP');
CALL obs_sanidad_add_column_if_missing('actas_inspeccion', 'actualizado_en', 'TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP');

DROP PROCEDURE IF EXISTS obs_sanidad_add_column_if_missing;

DROP PROCEDURE IF EXISTS obs_sanidad_add_index_if_missing;
DELIMITER //
CREATE PROCEDURE obs_sanidad_add_index_if_missing(
    IN p_table VARCHAR(64),
    IN p_index VARCHAR(64),
    IN p_definition TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1 FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = p_table
          AND INDEX_NAME = p_index
    ) THEN
        SET @obs_sql = CONCAT(
            'CREATE INDEX `', REPLACE(p_index, '`', '``'),
            '` ON `', REPLACE(p_table, '`', '``'),
            '` ', p_definition
        );
        PREPARE obs_stmt FROM @obs_sql;
        EXECUTE obs_stmt;
        DEALLOCATE PREPARE obs_stmt;
    END IF;
END//
DELIMITER ;

CALL obs_sanidad_add_index_if_missing(
    'actas_inspeccion',
    'idx_actas_anexo_padre',
    '(anexo_de_acta_id)'
);

DROP PROCEDURE IF EXISTS obs_sanidad_add_index_if_missing;

UPDATE actas_inspeccion
SET anexo_de_acta_id = COALESCE(
        anexo_de_acta_id,
        CASE
            WHEN JSON_VALID(datos_json)
             AND JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.anexo_de_acta_id')) REGEXP '^[1-9][0-9]*$'
            THEN CAST(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.anexo_de_acta_id')) AS UNSIGNED)
            ELSE NULL
        END
    ),
    grupo_anexo_clave = COALESCE(
        NULLIF(grupo_anexo_clave, ''),
        CASE
            WHEN JSON_VALID(datos_json)
            THEN NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.grupo_anexo_clave')), '')
            ELSE NULL
        END
    )
WHERE datos_json IS NOT NULL AND JSON_VALID(datos_json)
  AND (anexo_de_acta_id IS NULL OR grupo_anexo_clave IS NULL OR grupo_anexo_clave = '');

UPDATE actas_inspeccion
SET latitud = COALESCE(latitud, CASE
        WHEN JSON_VALID(datos_json) THEN COALESCE(
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.latitud')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.latitude')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.gps_latitud')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.lat')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(TRIM(SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.coordenadas_gps')), ',', 1)), '') AS DECIMAL(10,7)),
            CAST(NULLIF(TRIM(SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.coordenadas')), ',', 1)), '') AS DECIMAL(10,7))
        )
        ELSE NULL
    END),
    longitud = COALESCE(longitud, CASE
        WHEN JSON_VALID(datos_json) THEN COALESCE(
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.longitud')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.longitude')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.gps_longitud')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.lng')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.lon')), '') AS DECIMAL(10,7)),
            CAST(NULLIF(TRIM(SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.coordenadas_gps')), ',', -1)), '') AS DECIMAL(10,7)),
            CAST(NULLIF(TRIM(SUBSTRING_INDEX(JSON_UNQUOTE(JSON_EXTRACT(datos_json, '$.coordenadas')), ',', -1)), '') AS DECIMAL(10,7))
        )
        ELSE NULL
    END)
WHERE datos_json IS NOT NULL AND JSON_VALID(datos_json)
  AND (latitud IS NULL OR longitud IS NULL);

CREATE TABLE IF NOT EXISTS establecimiento_anexos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    establecimiento_id BIGINT UNSIGNED NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    ruta_archivo VARCHAR(500) NOT NULL,
    tipo_mime VARCHAR(150) NOT NULL,
    tamano_bytes BIGINT UNSIGNED NOT NULL,
    usuario_id BIGINT UNSIGNED NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_anexos_establecimiento (establecimiento_id),
    INDEX idx_anexos_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS obs_acta_consecutivo (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    ultimo_numero BIGINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO obs_acta_consecutivo (id, ultimo_numero)
SELECT 1, COALESCE(MAX(
    CASE
        WHEN acta_numero REGEXP '^[0-9]+$' THEN CAST(acta_numero AS UNSIGNED)
        ELSE 0
    END
), 0)
FROM actas_inspeccion
ON DUPLICATE KEY UPDATE
    ultimo_numero = GREATEST(ultimo_numero, VALUES(ultimo_numero));
