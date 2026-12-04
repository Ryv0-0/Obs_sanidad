<?php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

function require_login(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: /index.php');
        exit;
    }
}

function current_user(): array
{
    return [
        'id' => (int)($_SESSION['usuario_id'] ?? 0),
        'nombre' => (string)($_SESSION['usuario_nombre'] ?? ''),
        'cedula' => (string)($_SESSION['usuario_cedula'] ?? ''),
        'rol' => (string)($_SESSION['usuario_rol'] ?? ''),
    ];
}

function require_admin(): void
{
    require_login();

    if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('No tienes permisos para acceder a este módulo.');
    }
}
