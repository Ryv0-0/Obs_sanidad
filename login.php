<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/csrf.php';

function volverAlLogin(string $mensaje): never
{
    $_SESSION['login_error'] = $mensaje;
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    volverAlLogin('La solicitud expiró. Intenta nuevamente.');
}

$cedula = trim((string)($_POST['cedula'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($cedula === '' || $password === '' || strlen($cedula) > 50) {
    volverAlLogin('Ingresa tu cédula y contraseña.');
}

try {
    $conexion = db();

    $stmt = $conexion->prepare(
        'SELECT id, nombre, cedula, usuario, username, password,
                password_hash, rol, estado, activo
         FROM usuarios
         WHERE cedula = :cedula
            OR usuario = :usuario
            OR username = :username
         LIMIT 1'
    );

    $stmt->execute([
        'cedula' => $cedula,
        'usuario' => $cedula,
        'username' => $cedula,
    ]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $passwordHash = $user
        ? (string)($user['password_hash'] ?: $user['password'])
        : '';
    $estadoActivo = $user
        && $user['estado'] === 'activo'
        && ($user['activo'] === null || (int)$user['activo'] === 1);

    if (
        !$user ||
        !$estadoActivo ||
        $passwordHash === '' ||
        !password_verify($password, $passwordHash)
    ) {
        usleep(350000);
        volverAlLogin('Cédula o contraseña incorrectas, o cuenta inactiva.');
    }

    session_regenerate_id(true);

    $_SESSION['usuario_id'] = (int)$user['id'];
    $_SESSION['usuario_nombre'] = (string)$user['nombre'];
    $_SESSION['usuario_cedula'] = (string)(
        $user['cedula'] ?: $user['usuario'] ?: $user['username']
    );

    $rol = strtolower((string)$user['rol']);
    $_SESSION['usuario_rol'] = in_array($rol, ['admin', 'administrador'], true)
        ? 'admin'
        : ($rol === 'consulta' ? 'consulta' : 'inspector');

    $_SESSION['login_at'] = time();

    unset($_SESSION['csrf_token']);

    $update = $conexion->prepare(
        'UPDATE usuarios
         SET ultimo_acceso = NOW()
         WHERE id = :id'
    );

    $update->execute(['id' => (int)$user['id']]);

    header('Location: dashboard.php');
    exit;

} catch (Throwable $ex) {
    error_log('OBS SANIDAD login: ' . $ex->getMessage());

    volverAlLogin(
        'No fue posible iniciar sesión. Verifica la conexión con la base de datos.'
    );
}
