<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/exportacion_lote_plantillas.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('La sesión de exportación venció. Regresa al panel e inténtalo nuevamente.');
}

$ids = $_POST['ids'] ?? [];
if (!is_array($ids)) {
    $ids = [$ids];
}

try {
    $pdo = db();
    $ordenados = ordenarActasParaExportacion($pdo, $ids, false, true);

    $placeholders = [];
    $params = [];
    foreach ($ordenados as $index => $id) {
        $key = 'id_' . $index;
        $placeholders[] = ':' . $key;
        $params[$key] = $id;
    }
    $stmt = $pdo->prepare(
        'SELECT id
         FROM actas_inspeccion
         WHERE anexo_de_acta_id IS NULL
         AND (grupo_anexo_clave IS NULL OR grupo_anexo_clave NOT LIKE :anexo_establecimiento)
           AND id IN (' . implode(', ', $placeholders) . ')'
    );
    $params['anexo_establecimiento'] = 'anexo-establecimiento:%';
    $stmt->execute($params);
    if (count($stmt->fetchAll(PDO::FETCH_COLUMN)) !== count($ordenados)) {
        throw new RuntimeException('Los anexos se exportan desde Anexos registrados, no desde formatos recientes.');
    }

    renderizarDocumentoExportacionLote($ordenados, 'Formatos recientes seleccionados');
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    exit(htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
} catch (PDOException $exception) {
    error_log('OBS SANIDAD exportar formatos recientes: ' . $exception->getMessage());
    http_response_code(500);
    exit('No se pudieron preparar los formatos seleccionados para exportar.');
} catch (RuntimeException $exception) {
    http_response_code(404);
    exit(htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}
