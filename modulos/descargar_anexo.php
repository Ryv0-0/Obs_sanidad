<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(400);
    exit('Identificador de anexo no válido.');
}

$stmt = db()->prepare(
    'SELECT nombre_original, ruta_archivo, tipo_mime
     FROM establecimiento_anexos WHERE id = :id'
);
$stmt->execute(['id' => $id]);
$anexo = $stmt->fetch();
if (!$anexo) {
    http_response_code(404);
    exit('No se encontró el anexo solicitado.');
}

$ruta = realpath(dirname(__DIR__) . '/' . $anexo['ruta_archivo']);
$directorio = realpath(dirname(__DIR__) . '/storage/anexos');
if (!$ruta || !$directorio || strpos($ruta, $directorio . DIRECTORY_SEPARATOR) !== 0 || !is_file($ruta)) {
    http_response_code(404);
    exit('El archivo del anexo no está disponible.');
}

$nombre = str_replace(["\r", "\n", '"'], '', basename((string)$anexo['nombre_original']));
header('Content-Type: ' . $anexo['tipo_mime']);
header('Content-Length: ' . (string)filesize($ruta));
header('Content-Disposition: attachment; filename="' . rawurlencode($nombre) . '"; filename*=UTF-8\'\'' . rawurlencode($nombre));
header('X-Content-Type-Options: nosniff');
readfile($ruta);
exit;
