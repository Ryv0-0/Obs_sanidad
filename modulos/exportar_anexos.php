<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/firmas_adicionales_pdf.php';
require_once __DIR__ . '/../vendor/autoload.php';

$pdo = db();
$buscar = trim((string)($_POST['buscar'] ?? $_GET['buscar'] ?? ''));
$estado = trim((string)($_POST['estado'] ?? $_GET['estado'] ?? ''));
$ids = $_POST['ids'] ?? $_GET['ids'] ?? [];
$exportarTodos = ($_POST['accion'] ?? '') === 'exportar_todos';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !verify_csrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('La sesión de exportación venció. Regresa al listado e inténtalo nuevamente.');
}

$where = ['anexo_de_acta_id IS NOT NULL'];
$params = [];
if ($buscar !== '') {
    $where[] = '(acta_numero LIKE :numero
        OR establecimiento LIKE :establecimiento
        OR inspector LIKE :inspector
        OR tipo_formato LIKE :formato)';
    $term = '%' . $buscar . '%';
    $params += [
        'numero' => $term,
        'establecimiento' => $term,
        'inspector' => $term,
        'formato' => $term,
    ];
}
if (in_array($estado, ['borrador', 'completada', 'anulada'], true)) {
    $where[] = 'estado = :estado';
    $params['estado'] = $estado;
}

$whereSql = implode(' AND ', $where);
if ($exportarTodos) {
    $stmt = $pdo->prepare(
        "SELECT id, acta_numero, establecimiento, inspector, tipo_formato,
                fecha_inspeccion, estado, datos_json, latitud, longitud
         FROM actas_inspeccion
         WHERE $whereSql
         ORDER BY id ASC
         LIMIT 101"
    );
    $stmt->execute($params);
} else {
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
    if (!$ids) {
        http_response_code(400);
        exit('Selecciona uno o más formatos para exportar.');
    }
    if (count($ids) > 100) {
        http_response_code(422);
        exit('Puedes exportar hasta 100 formatos por informe. Filtra los registros y vuelve a intentarlo.');
    }

    $placeholders = [];
    foreach ($ids as $index => $id) {
        $key = 'id_' . $index;
        $placeholders[] = ':' . $key;
        $params[$key] = $id;
    }
    $stmt = $pdo->prepare(
        "SELECT id, acta_numero, establecimiento, inspector, tipo_formato,
                fecha_inspeccion, estado, datos_json, latitud, longitud
         FROM actas_inspeccion
         WHERE $whereSql AND id IN (" . implode(', ', $placeholders) . ")
         ORDER BY id ASC"
    );
    $stmt->execute($params);
}

$actas = $stmt->fetchAll(PDO::FETCH_ASSOC);
if ($exportarTodos && count($actas) > 100) {
    http_response_code(422);
    exit('Hay más de 100 formatos en el filtro actual. Acota la búsqueda y exporta por partes.');
}
if (!$actas) {
    http_response_code(404);
    exit('No se encontraron anexos para exportar.');
}

$escape = static fn(string $value): string =>
    htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$flatten = static function ($value) use (&$flatten): string {
    if (is_array($value)) {
        $parts = [];
        foreach ($value as $key => $item) {
            $text = $flatten($item);
            if ($text !== '') {
                $parts[] = is_string($key) ? str_replace('_', ' ', $key) . ': ' . $text : $text;
            }
        }
        return implode(' · ', $parts);
    }
    if (!is_scalar($value)) {
        return '';
    }
    $text = trim((string)$value);
    if (preg_match('#^data:image/#i', $text)) {
        return '';
    }
    return substr($text, 0, 2500);
};

$html = '<!doctype html><html lang="es"><head><meta charset="utf-8"><style>
    @page{size:letter;margin:14mm}
    body{font-family:"DejaVu Sans",Arial,sans-serif;color:#1d2938;font-size:10px}
    h1{font-size:18px;color:#153453;text-align:center;margin:0 0 4px}
    .subtitle{text-align:center;color:#536273;margin:0 0 18px}
    .acta{page-break-after:always}
    .acta:last-child{page-break-after:auto}
    .head{padding:10px 12px;background:#153453;color:#fff;margin-bottom:12px}
    .head h2{font-size:14px;margin:0 0 4px;color:#fff}
    .head p{margin:2px 0}
    h3{font-size:11px;color:#153453;border-bottom:1px solid #c5ced8;padding:5px 0;margin:13px 0 6px}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #c5ced8;padding:5px;vertical-align:top;text-align:left}
    th{width:31%;background:#edf1f5}
    .signature-grid{width:100%;border:0}
    .signature-grid td{width:50%;text-align:center;vertical-align:bottom;padding:8px}
    .signature-grid img{max-width:180px;max-height:62px}
    .sign-line{border-top:1px solid #333;padding-top:4px}
    .muted{color:#536273}
    </style></head><body>';
$html .= '<h1>Informe consolidado de formatos anexados</h1>'
    . '<p class="subtitle">Secretaría de Salud · Alcaldía de El Carmen de Viboral</p>';

foreach ($actas as $acta) {
    $datos = json_decode((string)($acta['datos_json'] ?? ''), true);
    $datos = is_array($datos) ? $datos : [];
    preg_match('/(\d{3})/', (string)$acta['tipo_formato'], $codeMatch);
    $codigo = $codeMatch[1] ?? '---';
    $fecha = (string)($acta['fecha_inspeccion'] ?? '');
    if ($fecha === '') {
        $fecha = (string)($datos['fecha_visita'] ?? $datos['fecha'] ?? '');
    }

    $html .= '<section class="acta"><header class="head">'
        . '<h2>FT-GSA-' . $escape($codigo) . ' · Acta ' . $escape((string)$acta['acta_numero']) . '</h2>'
        . '<p><strong>Establecimiento:</strong> ' . $escape((string)$acta['establecimiento']) . '</p>'
        . '<p><strong>Inspector:</strong> ' . $escape((string)$acta['inspector'])
        . ' &nbsp; <strong>Fecha:</strong> ' . $escape($fecha) . '</p>'
        . '<p><strong>Estado:</strong> ' . $escape((string)$acta['estado']) . '</p>'
        . '</header><h3>Información diligenciada</h3><table>';

    $imagenes = [];
    $internas = [
        'id', 'formato', 'tipo_formato', 'establecimiento_id',
        'grupo_anexo_clave', 'anexo_de_acta_id', 'firmas_adicionales',
        'acta_numero', 'fecha_visita', 'fecha_inspeccion',
    ];
    foreach ($datos as $key => $value) {
        $key = (string)$key;
        if (in_array($key, $internas, true)) {
            continue;
        }
        if (is_string($value) && preg_match('#^data:image/(png|jpeg);base64,[A-Za-z0-9+/=]+$#', $value)) {
            if (strlen($value) <= 1500000) {
                $imagenes[] = [
                    'label' => str_replace('_', ' ', $key),
                    'src' => $value,
                ];
            }
            continue;
        }
        if (preg_match('/(?:b64|base64)$/i', $key)) {
            continue;
        }
        $valueText = $flatten($value);
        if ($valueText === '') {
            continue;
        }
        $html .= '<tr><th>' . $escape(ucfirst(str_replace('_', ' ', $key)))
            . '</th><td>' . nl2br($escape($valueText)) . '</td></tr>';
    }
    $html .= '</table>';

    if ($imagenes) {
        $html .= '<h3>Firmas y evidencias</h3><table class="signature-grid"><tbody>';
        foreach (array_chunk($imagenes, 2) as $pair) {
            $html .= '<tr>';
            foreach ($pair as $image) {
                $html .= '<td><img src="' . $escape($image['src']) . '" alt="'
                    . $escape($image['label']) . '"><div class="sign-line">'
                    . $escape($image['label']) . '</div></td>';
            }
            if (count($pair) === 1) {
                $html .= '<td></td>';
            }
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';
    }

    if (is_numeric($acta['latitud'] ?? null) && is_numeric($acta['longitud'] ?? null)) {
        $html .= '<p class="muted"><strong>Coordenadas:</strong> '
            . $escape((string)$acta['latitud']) . ', ' . $escape((string)$acta['longitud']) . '</p>';
    }
    $html .= renderizarFirmasAdicionalesHtml($datos) . '</section>';
}

$html .= '</body></html>';
$options = new Dompdf\Options();
$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');
$dompdf = new Dompdf\Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('letter', 'portrait');
$dompdf->render();
$dompdf->stream('informe-anexos-sanitarios.pdf', ['Attachment' => false]);
