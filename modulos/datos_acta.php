<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'mensaje' => 'Identificador de acta no válido.']);
    exit;
}

$stmt = db()->prepare(
    'SELECT datos_json FROM actas_inspeccion WHERE id = :id LIMIT 1'
);
$stmt->execute(['id' => $id]);
$json = $stmt->fetchColumn();
if ($json === false) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'mensaje' => 'No se encontró el acta solicitada.']);
    exit;
}

$datos = json_decode((string)$json, true);
if (!is_array($datos)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'mensaje' => 'No se pudieron leer los datos guardados.']);
    exit;
}

echo json_encode(
    ['ok' => true, 'datos' => $datos],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
);
