<?php
declare(strict_types=1);

ob_start();
ini_set('display_errors', '0');
ini_set('html_errors', '0');

register_shutdown_function(static function (): void {
    $error = error_get_last();
    if (!$error || !in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        return;
    }

    error_log(
        'OBS SANIDAD borradores_acta fatal: ' .
        $error['message'] . ' en ' . $error['file'] . ':' . $error['line']
    );
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode([
        'ok' => false,
        'mensaje' => 'Error interno al conservar el borrador. Consulta el registro de errores de PHP.'
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
});

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

function responderBorrador(bool $ok, string $mensaje, array $datos = [], int $codigo = 200): void
{
    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    http_response_code($codigo);
    echo json_encode(
        array_merge(['ok' => $ok, 'mensaje' => $mensaje], $datos),
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
    );
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responderBorrador(false, 'Método de solicitud no permitido.', [], 405);
}

if (empty($_SESSION['usuario_id'])) {
    responderBorrador(false, 'La sesión expiró. Inicia sesión nuevamente.', [], 401);
}

$contenido = file_get_contents('php://input');
$solicitud = json_decode($contenido ?: '', true);
if (!is_array($solicitud)) {
    responderBorrador(false, 'La solicitud del borrador no es válida.', [], 400);
}

$accion = strtolower(trim((string)($solicitud['accion'] ?? '')));
$clave = trim((string)($solicitud['clave_borrador'] ?? ''));
$formato = strtolower(trim((string)($solicitud['formato'] ?? '')));
$formato = str_replace('_', '-', $formato);
if (preg_match('/(\d{3})$/', $formato, $coincidencia)) {
    $formato = 'ft-gsa-' . $coincidencia[1];
}
$usuarioId = (int)$_SESSION['usuario_id'];

if (!preg_match('/^[a-zA-Z0-9_-]{20,80}$/', $clave)) {
    responderBorrador(false, 'La clave del borrador no es válida.', [], 400);
}
if (!preg_match('/^ft-gsa-\d{3}$/', $formato)) {
    responderBorrador(false, 'El formato del borrador no es válido.', [], 400);
}

try {
    $conexion = db();
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($accion === 'cargar') {
        $consulta = $conexion->prepare(
            'SELECT acta_id, datos_json, actualizado_en
             FROM obs_acta_borradores
             WHERE usuario_id = :usuario_id
               AND clave_borrador = :clave_borrador
               AND formato = :formato
             LIMIT 1'
        );
        $consulta->execute([
            'usuario_id' => $usuarioId,
            'clave_borrador' => $clave,
            'formato' => $formato
        ]);
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);
        $datos = $fila ? json_decode((string)$fila['datos_json'], true) : null;

        if ($fila && !is_array($datos)) {
            throw new RuntimeException('El borrador guardado contiene datos JSON inválidos.');
        }

        responderBorrador(true, 'Borrador consultado.', [
            'borrador' => $fila ? [
                'acta_id' => $fila['acta_id'] === null ? null : (int)$fila['acta_id'],
                'actualizado_en' => (string)$fila['actualizado_en'],
                'datos' => $datos
            ] : null
        ]);
    }

    if ($accion === 'guardar') {
        $datos = $solicitud['datos'] ?? null;
        if (!is_array($datos)) {
            responderBorrador(false, 'Los datos del borrador no son válidos.', [], 400);
        }

        $evidencias = $datos['evidencias_fotograficas_json'] ?? $datos['evidencias_fotograficas'] ?? [];
        if (is_string($evidencias)) {
            $evidencias = json_decode($evidencias, true);
        }
        if ($evidencias !== [] && !is_array($evidencias)) {
            responderBorrador(false, 'Las evidencias fotográficas del borrador no son válidas.', [], 422);
        }
        if (is_array($evidencias)) {
            if (count($evidencias) > 10) {
                responderBorrador(false, 'El máximo es de 10 evidencias fotográficas por acta.', [], 422);
            }
            foreach ($evidencias as $evidencia) {
                $src = is_array($evidencia) ? ($evidencia['src'] ?? '') : '';
                if (
                    !is_string($src) ||
                    strlen($src) > 450000 ||
                    !preg_match('#^data:image/(?:jpeg|png|webp);base64,[A-Za-z0-9+/=]+$#', $src)
                ) {
                    responderBorrador(false, 'Una evidencia supera el tamaño permitido o tiene un formato no válido.', [], 422);
                }
            }
        }

        $json = json_encode(
            $datos,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
        );
        if ($json === false) {
            throw new RuntimeException('No fue posible convertir los datos del borrador.');
        }
        if (strlen($json) > 6 * 1024 * 1024) {
            responderBorrador(false, 'El borrador supera el tamaño permitido. Reduce el tamaño o número de fotos.', [], 413);
        }

        $actaIdEntrada = $solicitud['acta_id'] ?? null;
        $actaId = is_numeric($actaIdEntrada) && (int)$actaIdEntrada > 0
            ? (int)$actaIdEntrada
            : null;

        $guardar = $conexion->prepare(
            'INSERT INTO obs_acta_borradores
                (usuario_id, clave_borrador, formato, acta_id, datos_json)
             VALUES
                (:usuario_id, :clave_borrador, :formato, :acta_id, :datos_json)
             ON DUPLICATE KEY UPDATE
                formato = VALUES(formato),
                acta_id = VALUES(acta_id),
                datos_json = VALUES(datos_json),
                actualizado_en = CURRENT_TIMESTAMP'
        );
        $guardar->execute([
            'usuario_id' => $usuarioId,
            'clave_borrador' => $clave,
            'formato' => $formato,
            'acta_id' => $actaId,
            'datos_json' => $json
        ]);

        responderBorrador(true, 'Borrador guardado.', [
            'actualizado_en' => date('Y-m-d H:i:s')
        ]);
    }

    if ($accion === 'eliminar') {
        $eliminar = $conexion->prepare(
            'DELETE FROM obs_acta_borradores
             WHERE usuario_id = :usuario_id
               AND clave_borrador = :clave_borrador
               AND formato = :formato'
        );
        $eliminar->execute([
            'usuario_id' => $usuarioId,
            'clave_borrador' => $clave,
            'formato' => $formato
        ]);
        responderBorrador(true, 'Borrador eliminado.');
    }

    responderBorrador(false, 'Acción de borrador no reconocida.', [], 400);
} catch (Throwable $ex) {
    error_log('OBS SANIDAD borradores_acta: ' . $ex->getMessage());
    responderBorrador(
        false,
        'No fue posible conservar el borrador. Revisa la migración de base de datos y el registro PHP.',
        [],
        500
    );
}
