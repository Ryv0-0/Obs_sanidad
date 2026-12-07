<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/firmas_adicionales_pdf.php';
require_once __DIR__ . '/../includes/evidencias_fotograficas_pdf.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador de acta no válido.');
}

$stmt = db()->prepare(
    'SELECT tipo_formato, datos_json
     FROM actas_inspeccion
     WHERE id = :id
     LIMIT 1'
);
$stmt->execute(['id' => $id]);
$acta = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$acta) {
    http_response_code(404);
    exit('No se encontró el formato solicitado.');
}

if (!preg_match('/(\d{3})/', (string)$acta['tipo_formato'], $coincidencia)) {
    http_response_code(404);
    exit('El formato no tiene una plantilla de exportación válida.');
}

$codigo = $coincidencia[1];
$plantillasPorCodigo = [
    '024' => 'plantilla_acta_destruccion_024_pdf.php',
    '029' => 'plantilla_acta_rotulado_pdf.php',
];
$archivo = $plantillasPorCodigo[$codigo]
    ?? 'plantilla_acta_' . $codigo . '_pdf.php';
$ruta = __DIR__ . '/../plantillas/' . $archivo;
if (!is_file($ruta)) {
    http_response_code(404);
    exit('No hay una plantilla de exportación para este formato.');
}

$datosActaExportacion = json_decode((string)($acta['datos_json'] ?? ''), true);
$datosActaExportacion = is_array($datosActaExportacion) ? $datosActaExportacion : [];

$_GET['id'] = (string)$id;
ob_start();
require $ruta;
$html = ob_get_clean();
if ($html === false) {
    throw new RuntimeException('No se pudo preparar la salida de la plantilla.');
}

$contenidoAdicional = renderizarEvidenciasFotograficasHtml($datosActaExportacion)
    . renderizarFirmasAdicionalesHtml($datosActaExportacion);
if ($contenidoAdicional !== '') {
    $cierreHoja = strripos($html, '</main>');
    if ($cierreHoja !== false) {
        $html = substr_replace($html, $contenidoAdicional, $cierreHoja, 0);
    } else {
        $cierreBody = strripos($html, '</body>');
        if ($cierreBody !== false) {
            $html = substr_replace($html, $contenidoAdicional, $cierreBody, 0);
        } else {
            $html .= $contenidoAdicional;
        }
    }
}

if (($_GET['lote'] ?? '') === '1') {
    $html = preg_replace('/window\s*\.\s*print\s*\(\s*\)\s*;?/i', '', $html) ?? $html;
}

echo $html;
