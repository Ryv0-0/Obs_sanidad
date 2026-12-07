<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/exportacion_lote_plantillas.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('La sesión de exportación venció. Regresa al listado e inténtalo nuevamente.');
}

$exportarTodos = ($_POST['accion'] ?? '') === 'exportar_todos';

try {
    $pdo = db();
    if ($exportarTodos) {
        $buscar = trim((string)($_POST['buscar'] ?? ''));
        $estado = trim((string)($_POST['estado'] ?? ''));
        $where = [
            '(anexo.anexo_de_acta_id IS NOT NULL
              OR anexo.grupo_anexo_clave LIKE :anexo_establecimiento)',
        ];
        $params = ['anexo_establecimiento' => 'anexo-establecimiento:%'];
        if ($buscar !== '') {
            $where[] = '(anexo.acta_numero LIKE :numero
                OR anexo.establecimiento LIKE :establecimiento
                OR anexo.inspector LIKE :inspector
                OR anexo.tipo_formato LIKE :formato
                OR original.acta_numero LIKE :acta_base)';
            $term = '%' . $buscar . '%';
            $params += [
                'numero' => $term,
                'establecimiento' => $term,
                'inspector' => $term,
                'formato' => $term,
                'acta_base' => $term,
            ];
        }
        if (in_array($estado, ['borrador', 'completada', 'anulada'], true)) {
            $where[] = 'anexo.estado = :estado';
            $params['estado'] = $estado;
        }

        $stmt = $pdo->prepare(
            'SELECT anexo.id
             FROM actas_inspeccion anexo
             LEFT JOIN actas_inspeccion original
                ON original.id = anexo.anexo_de_acta_id
             WHERE ' . implode(' AND ', $where) . '
             ORDER BY anexo.id ASC
             LIMIT 101'
        );
        $stmt->execute($params);
        $ids = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
        if (count($ids) > 100) {
            throw new InvalidArgumentException(
                'Hay más de 100 anexos en los resultados. Filtra la búsqueda y exporta por partes.'
            );
        }
    } else {
        $ids = $_POST['ids'] ?? [];
        if (!is_array($ids)) {
            $ids = [$ids];
        }
        $ids = array_values(array_unique(array_filter(
            array_map(
                static fn($id): int => is_scalar($id) ? (int)$id : 0,
                $ids
            ),
            static fn(int $id): bool => $id > 0
        )));
        if (!$ids || count($ids) > 100) {
            throw new InvalidArgumentException('Selecciona entre 1 y 100 anexos para exportar.');
        }

        $placeholders = [];
        $params = [];
        foreach ($ids as $index => $id) {
            $key = 'id_' . $index;
            $placeholders[] = ':' . $key;
            $params[$key] = $id;
        }
        $stmt = $pdo->prepare(
            'SELECT id
             FROM actas_inspeccion
             WHERE (
                   anexo_de_acta_id IS NOT NULL
                   OR grupo_anexo_clave LIKE :anexo_establecimiento
             )
               AND id IN (' . implode(', ', $placeholders) . ')'
        );
        $params['anexo_establecimiento'] = 'anexo-establecimiento:%';
        $stmt->execute($params);
        if (count($stmt->fetchAll(PDO::FETCH_COLUMN)) !== count($ids)) {
            throw new RuntimeException('Uno o más anexos seleccionados ya no existen.');
        }
    }

    $ordenados = ordenarActasParaExportacion($pdo, $ids, true);
    renderizarDocumentoExportacionLote($ordenados, 'Anexos y sus formatos originales');
} catch (InvalidArgumentException $exception) {
    http_response_code(422);
    exit(htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
} catch (PDOException $exception) {
    error_log('OBS SANIDAD exportar anexos: ' . $exception->getMessage());
    http_response_code(500);
    exit('No se pudieron preparar los anexos seleccionados para exportar.');
} catch (RuntimeException $exception) {
    http_response_code(404);
    exit(htmlspecialchars($exception->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
}
