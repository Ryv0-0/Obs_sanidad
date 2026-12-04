CREATE TABLE IF NOT EXISTS obs_acta_borradores (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id BIGINT UNSIGNED NOT NULL,
    clave_borrador VARCHAR(80) NOT NULL,
    formato VARCHAR(30) NOT NULL,
    acta_id BIGINT UNSIGNED DEFAULT NULL,
    datos_json LONGTEXT NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_obs_borrador_usuario_clave (usuario_id, clave_borrador),
    KEY idx_obs_borrador_usuario_formato (usuario_id, formato),
    KEY idx_obs_borrador_acta (acta_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
