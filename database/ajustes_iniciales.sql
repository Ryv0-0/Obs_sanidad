-- Migracion aditiva para la estructura exportada en base_De_datos_actual.sql.
-- No elimina tablas, columnas ni registros. Haz una copia de seguridad antes de ejecutar.
-- Consulta duplicados antes de imponer unicidad:
-- SELECT cedula, COUNT(*) FROM usuarios
-- WHERE cedula IS NOT NULL AND cedula <> ''
-- GROUP BY cedula HAVING COUNT(*) > 1;
USE obs_sanidad;

DROP PROCEDURE IF EXISTS obs_add_column_if_missing;
DELIMITER //
CREATE PROCEDURE obs_add_column_if_missing(
    IN p_table VARCHAR(64),
    IN p_column VARCHAR(64),
    IN p_definition TEXT
)
BEGIN
    IF NOT EXISTS (
        SELECT 1
        FROM information_schema.COLUMNS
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

-- Conserva los campos originales y agrega los nombres usados por el panel actual.
CALL obs_add_column_if_missing('usuarios', 'cedula', 'VARCHAR(50) NULL');
CALL obs_add_column_if_missing('usuarios', 'nombre', 'VARCHAR(150) NOT NULL DEFAULT ''''');
CALL obs_add_column_if_missing('usuarios', 'username', 'VARCHAR(100) NULL');
CALL obs_add_column_if_missing('usuarios', 'password', 'VARCHAR(255) NULL');
CALL obs_add_column_if_missing('usuarios', 'telefono', 'VARCHAR(50) NULL');
CALL obs_add_column_if_missing('usuarios', 'correo', 'VARCHAR(180) NULL');
CALL obs_add_column_if_missing('usuarios', 'usuario', 'VARCHAR(100) NULL');
CALL obs_add_column_if_missing('usuarios', 'password_hash', 'VARCHAR(255) NULL');
CALL obs_add_column_if_missing('usuarios', 'estado', 'VARCHAR(20) NULL');
CALL obs_add_column_if_missing('usuarios', 'activo', 'TINYINT(1) NULL DEFAULT 1');
CALL obs_add_column_if_missing('usuarios', 'ultimo_acceso', 'DATETIME NULL');

ALTER TABLE usuarios
  MODIFY nombre VARCHAR(150) NOT NULL,
  MODIFY cedula VARCHAR(50) NULL,
  MODIFY username VARCHAR(100) NULL,
  MODIFY correo VARCHAR(180) NULL,
  MODIFY rol VARCHAR(30) NOT NULL DEFAULT 'funcionario';

UPDATE usuarios
SET usuario = COALESCE(
        NULLIF(TRIM(usuario), ''),
        NULLIF(TRIM(username), ''),
        NULLIF(TRIM(cedula), ''),
        CONCAT('usuario-', id)
    ),
    username = COALESCE(
        NULLIF(TRIM(username), ''),
        NULLIF(TRIM(cedula), ''),
        NULLIF(TRIM(usuario), ''),
        CONCAT('usuario-', id)
    ),
    cedula = COALESCE(
        NULLIF(TRIM(cedula), ''),
        NULLIF(TRIM(username), ''),
        NULLIF(TRIM(usuario), '')
    ),
    password_hash = COALESCE(NULLIF(password_hash, ''), NULLIF(password, '')),
    password = COALESCE(NULLIF(password, ''), NULLIF(password_hash, '')),
    estado = COALESCE(
        NULLIF(estado, ''),
        IF(COALESCE(activo, 1) = 1, 'activo', 'inactivo')
    );

UPDATE usuarios
SET activo = IF(estado = 'activo', 1, 0);

ALTER TABLE usuarios
  MODIFY usuario VARCHAR(100) NULL,
  MODIFY password_hash VARCHAR(255) NULL,
  MODIFY estado VARCHAR(20) NOT NULL DEFAULT 'activo',
  MODIFY activo TINYINT(1) NOT NULL DEFAULT 1;

DROP PROCEDURE IF EXISTS obs_add_column_if_missing;

DROP PROCEDURE IF EXISTS obs_add_index_if_missing;
DELIMITER //
CREATE PROCEDURE obs_add_index_if_missing(
    IN p_table VARCHAR(64),
    IN p_index VARCHAR(64),
    IN p_column VARCHAR(64)
)
BEGIN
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
END//
DELIMITER ;

-- No duplica indices ya presentes en el respaldo.
CALL obs_add_index_if_missing('usuarios', 'idx_usuarios_cedula', 'cedula');
CALL obs_add_index_if_missing('usuarios', 'idx_usuarios_usuario', 'usuario');
CALL obs_add_index_if_missing('actas_inspeccion', 'idx_actas_fecha', 'fecha_registro');
CALL obs_add_index_if_missing('actas_inspeccion', 'idx_actas_formato', 'tipo_formato');
CALL obs_add_index_if_missing('actas_inspeccion', 'idx_actas_establecimiento', 'establecimiento');
CALL obs_add_index_if_missing('registros_visitas', 'idx_visitas_fecha', 'fecha_visita');
CALL obs_add_index_if_missing('registros_visitas', 'idx_visitas_usuario', 'usuario_id');
CALL obs_add_index_if_missing('registros_visitas', 'idx_visitas_entidad', 'entidad_visitada');
CALL obs_add_index_if_missing('anexos_formatos', 'idx_anexos_usuario', 'usuario_id');
CALL obs_add_index_if_missing('anexos_formatos', 'idx_anexos_grupo', 'grupo_anexo_clave');

DROP PROCEDURE IF EXISTS obs_add_index_if_missing;
