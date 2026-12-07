<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/exportacion_lote_plantillas.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('La sesión de exportación venció. Regresa al historial e inténtalo nuevamente.');
}

$ids = $_POST['ids'] ?? [];
if (!is_array($ids)) {
    $ids = [$ids];
}

try {
    $ordenados = ordenarActasParaExportacion(db(), $ids);
    renderizarDocumentoExportacionLote($ordenados, 'Historial de actas seleccionadas');
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    exit(htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
} catch (RuntimeException $exception) {
    http_response_code(404);
    exit(htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}
