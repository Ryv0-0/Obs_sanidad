<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/csrf.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('Este asistente solo puede ejecutarse desde este equipo.');
}

$mensaje = '';
$error = '';

try {
    $pdo = db();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf($_POST['csrf_token'] ?? null)) {
            throw new RuntimeException('La solicitud expiró. Actualiza la página e inténtalo nuevamente.');
        }

        $cedula = trim((string)($_POST['cedula'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        if ($cedula === '' || strlen($cedula) > 50 || strlen($password) < 10) {
            throw new RuntimeException('Ingresa una cédula válida y una contraseña de al menos 10 caracteres.');
        }

        $pdo->beginTransaction();

        $buscarAdmin = $pdo->query(
            "SELECT id FROM usuarios
             WHERE rol IN ('administrador', 'admin')
             ORDER BY id ASC LIMIT 1 FOR UPDATE"
        );
        $admin = $buscarAdmin->fetch();

        $buscarUsuario = $pdo->prepare(
            "SELECT id FROM usuarios
             WHERE cedula = :cedula OR usuario = :usuario OR username = :username
             LIMIT 1"
        );
        $buscarUsuario->execute([
            ':cedula' => $cedula,
            ':usuario' => $cedula,
            ':username' => $cedula,
        ]);
        $usuarioExistente = $buscarUsuario->fetch();
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($admin) {
            if ($usuarioExistente && (int)$usuarioExistente['id'] !== (int)$admin['id']) {
                throw new RuntimeException('La cédula 12345 ya pertenece a otra cuenta.');
            }

            $actualizar = $pdo->prepare(
                "UPDATE usuarios
                 SET cedula = :cedula,
                     username = :username,
                     usuario = :usuario,
                     password = :password,
                     password_hash = :password_hash,
                     estado = 'activo',
                     activo = 1
                 WHERE id = :id"
            );

            $actualizar->execute([
                ':cedula' => $cedula,
                ':username' => $cedula,
                ':usuario' => $cedula,
                ':password' => $passwordHash,
                ':password_hash' => $passwordHash,
                ':id' => (int)$admin['id']
            ]);

        } else {
            if ($usuarioExistente) {
                throw new RuntimeException('La cédula 12345 ya está registrada en otra cuenta.');
            }

            $crear = $pdo->prepare(
                "INSERT INTO usuarios
                    (nombre, cedula, username, usuario, password, password_hash, rol, estado, activo)
                 VALUES
                    (:nombre, :cedula, :username, :usuario, :password, :password_hash, 'administrador', 'activo', 1)"
            );

            $crear->execute([
                ':nombre' => 'Administrador de prueba',
                ':cedula' => $cedula,
                ':username' => $cedula,
                ':usuario' => $cedula,
                ':password' => $passwordHash,
                ':password_hash' => $passwordHash
            ]);
        }

        $pdo->commit();

        $mensaje = 'Administrador creado correctamente. Ya puedes iniciar sesión.';

    }
} catch (Throwable $e) {
    if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Configurar administrador - OBS SANIDAD</title>
<link rel="stylesheet" href="assets/css/app.css">
</head>
<body class="login-page">
<main class="login-shell">
<section class="login-card">
<h1>Configurar administrador</h1>

<?php if ($mensaje): ?>
<div class="alert alert-success"><?= e($mensaje) ?></div>
<a class="btn-primary link-button" href="index.php">Ir al inicio de sesión</a>
<?php else: ?>

<?php if ($error): ?>
<div class="alert alert-error"><?= e($error) ?></div>
<?php endif; ?>

<p class="muted">Configura la cédula y una contraseña segura para la cuenta administradora.</p>

<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label for="cedula">Cédula</label>
<div class="input-wrap">
<input id="cedula" name="cedula" maxlength="50" required>
</div>

<label for="password">Contraseña</label>
<div class="input-wrap">
<input id="password" name="password" type="password" minlength="10" required autocomplete="new-password">
</div>

<button class="btn-primary" type="submit">CREAR ADMINISTRADOR</button>
</form>
<?php endif; ?>

</section>
</main>
</body>
</html>
