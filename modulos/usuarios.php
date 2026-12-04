<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = db();
$currentUser = current_user();
$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'La solicitud expiró. Actualiza la página e inténtalo nuevamente.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim((string)($_POST['nombre'] ?? ''));
        $usuario = trim((string)($_POST['usuario'] ?? ''));
        $telefono = trim((string)($_POST['telefono'] ?? ''));
        $correo = trim((string)($_POST['correo'] ?? ''));
        $rolFormulario = (string)($_POST['rol'] ?? 'inspector');
        $estado = (string)($_POST['estado'] ?? 'activo');
        $password = (string)($_POST['password'] ?? '');
        $rol = $rolFormulario === 'admin' ? 'administrador' : $rolFormulario;

        if ($nombre === '' || $usuario === '' || strlen($usuario) > 100 || strlen($telefono) > 50) {
            $error = 'Ingresa un nombre y una cédula o usuario válido.';
        } elseif (!in_array($rol, ['administrador', 'inspector', 'consulta'], true)) {
            $error = 'El rol seleccionado no es válido.';
        } elseif (!in_array($estado, ['activo', 'inactivo'], true)) {
            $error = 'El estado seleccionado no es válido.';
        } elseif ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $error = 'Ingresa un correo electrónico válido.';
        } elseif ($id > 0 && $password !== '' && strlen($password) < 10) {
            $error = 'La contraseña debe tener al menos 10 caracteres.';
        } else {
            try {
                $duplicado = $pdo->prepare(
                    'SELECT COUNT(*) FROM usuarios
                     WHERE (cedula = :cedula OR usuario = :usuario OR username = :username)
                       AND id <> :id'
                );
                $duplicado->execute([
                    'cedula' => $usuario,
                    'usuario' => $usuario,
                    'username' => $usuario,
                    'id' => $id,
                ]);
                if ((int)$duplicado->fetchColumn() > 0) {
                    $error = 'Ya existe una cuenta con esa cédula o usuario.';
                } else {
                    if ($id > 0) {
                        $anteriorStmt = $pdo->prepare('SELECT rol, estado FROM usuarios WHERE id = :id');
                        $anteriorStmt->execute(['id' => $id]);
                        $anterior = $anteriorStmt->fetch();
                        if (!$anterior) {
                            $error = 'La cuenta que intentas editar ya no existe.';
                        } elseif ($id === (int)$currentUser['id'] && ($estado !== 'activo' || $rol !== 'administrador')) {
                            $error = 'No puedes desactivar ni quitar el rol administrador de tu propia cuenta.';
                        } elseif (in_array($anterior['rol'], ['administrador', 'admin'], true) && $anterior['estado'] === 'activo' && ($rol !== 'administrador' || $estado !== 'activo')) {
                            $admins = (int)$pdo->query(
                                "SELECT COUNT(*) FROM usuarios WHERE rol IN ('administrador', 'admin') AND estado = 'activo'"
                            )->fetchColumn();
                            if ($admins <= 1) {
                                $error = 'Debe permanecer al menos una cuenta administradora activa.';
                            }
                        }

                        if ($error === '') {
                            if ($password !== '') {
                                $passwordActualizado = password_hash($password, PASSWORD_DEFAULT);
                                $stmt = $pdo->prepare(
                                    'UPDATE usuarios
                                     SET nombre=:nombre, cedula=:cedula, username=:username, usuario=:usuario,
                                         telefono=:telefono, correo=:correo, rol=:rol, estado=:estado, activo=:activo,
                                         password=:password, password_hash=:password_hash
                                     WHERE id=:id'
                                );
                                $stmt->execute([
                                    'nombre' => $nombre, 'cedula' => $usuario, 'username' => $usuario,
                                    'usuario' => $usuario, 'telefono' => $telefono !== '' ? $telefono : null,
                                    'correo' => $correo !== '' ? $correo : null,
                                    'rol' => $rol, 'estado' => $estado, 'activo' => $estado === 'activo' ? 1 : 0,
                                    'password' => $passwordActualizado,
                                    'password_hash' => $passwordActualizado, 'id' => $id
                                ]);
                            } else {
                                $stmt = $pdo->prepare(
                                    'UPDATE usuarios
                                     SET nombre=:nombre, cedula=:cedula, username=:username, usuario=:usuario,
                                         telefono=:telefono, correo=:correo, rol=:rol, estado=:estado, activo=:activo
                                     WHERE id=:id'
                                );
                                $stmt->execute([
                                    'nombre' => $nombre, 'cedula' => $usuario, 'username' => $usuario,
                                    'usuario' => $usuario, 'telefono' => $telefono !== '' ? $telefono : null,
                                    'correo' => $correo !== '' ? $correo : null,
                                    'rol' => $rol, 'estado' => $estado,
                                    'activo' => $estado === 'activo' ? 1 : 0, 'id' => $id
                                ]);
                            }
                            $mensaje = 'La cuenta se actualizó correctamente.';
                        }
                    } else {
                        $stmt = $pdo->prepare(
                            'INSERT INTO usuarios
                             (nombre, cedula, username, usuario, telefono, correo, password, password_hash, rol, estado, activo)
                             VALUES
                             (:nombre, :cedula, :username, :usuario, :telefono, :correo, :password, :password_hash, :rol, :estado, :activo)'
                        );
                        $passwordInicial = password_hash($usuario, PASSWORD_DEFAULT);
                        $stmt->execute([
                            'nombre' => $nombre, 'cedula' => $usuario, 'username' => $usuario,
                            'usuario' => $usuario, 'telefono' => $telefono !== '' ? $telefono : null,
                            'correo' => $correo !== '' ? $correo : null,
                            'password' => $passwordInicial, 'password_hash' => $passwordInicial,
                            'rol' => $rol, 'estado' => $estado, 'activo' => $estado === 'activo' ? 1 : 0
                        ]);
                        $mensaje = 'La cuenta se creó correctamente.';
                    }
                }
            } catch (PDOException $ex) {
                error_log('OBS SANIDAD usuarios: ' . $ex->getMessage());
                $error = 'No se pudo guardar la cuenta. Verifica la actualización de la base de datos y que la cédula no esté duplicada.';
            }
        }
    }
}

$usuarios = $pdo->query(
    'SELECT id, nombre, cedula, usuario, username, telefono, correo, rol, estado, ultimo_acceso
     FROM usuarios ORDER BY nombre, id'
)->fetchAll();
$editarId = (int)($_GET['editar'] ?? 0);
$editar = null;
foreach ($usuarios as $fila) {
    if ((int)$fila['id'] === $editarId) {
        $editar = $fila;
        break;
    }
}
$pageTitle = 'Usuarios';
$user = $currentUser;
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Usuarios | OBS SANIDAD</title><link rel="stylesheet" href="../assets/css/app.css"><link rel="stylesheet" href="../assets/css/panel.css"></head>
<body class="app-page">
<header class="topbar"><a class="top-brand" href="../dashboard.php"><span class="mini-shield">✚</span><span>OBS <b>SANIDAD</b></span></a><div class="user-area"><span><?= e($user['nombre']) ?></span><a class="logout-link" href="../logout.php">Cerrar sesión</a></div></header>
<div class="app-layout">
  <aside class="sidebar" id="sidebar"><p class="side-caption">MENÚ PRINCIPAL</p><a class="nav-link" href="../dashboard.php">▦ <span>Panel principal</span></a><a class="nav-link" href="actas.php">▧ <span>Actas y formatos</span></a><a class="nav-link" href="establecimientos.php">⌂ <span>Establecimientos</span></a><a class="nav-link" href="mapa.php">⌖ <span>Mapa geográfico</span></a><a class="nav-link active" href="usuarios.php">♙ <span>Usuarios</span></a></aside>
  <main class="main-content">
    <div class="page-heading"><div><p class="eyebrow blue">ADMINISTRACIÓN</p><h1>Gestión de usuarios</h1><p class="muted">Crea y actualiza cuentas, roles y acceso al sistema.</p></div><a class="btn-outline" href="../dashboard.php">Volver al panel</a></div>
    <?php if ($mensaje !== ''): ?><div class="alert alert-success"><?= e($mensaje) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <section class="form-container">
      <h2><?= $editar ? 'Editar usuario' : 'Crear usuario' ?></h2>
      <form method="post" class="management-form" autocomplete="off">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="id" value="<?= (int)($editar['id'] ?? 0) ?>">
        <div class="form-row">
          <div><label for="nombre">Nombre completo</label><input id="nombre" name="nombre" maxlength="150" required value="<?= e((string)($editar['nombre'] ?? '')) ?>"></div>
          <div><label for="usuario">Cédula / usuario</label><input id="usuario" name="usuario" maxlength="100" required value="<?= e((string)($editar ? ($editar['cedula'] ?: $editar['usuario']) : '')) ?>"></div>
          <div><label for="telefono">Teléfono</label><input id="telefono" name="telefono" maxlength="50" value="<?= e((string)($editar['telefono'] ?? '')) ?>"></div>
          <div><label for="correo">Correo electrónico</label><input id="correo" name="correo" type="email" maxlength="180" value="<?= e((string)($editar['correo'] ?? '')) ?>"></div>
          <div><label for="rol">Rol</label><select id="rol" name="rol"><option value="inspector" <?= in_array($editar['rol'] ?? '', ['inspector'], true) ? 'selected' : '' ?>>Inspector</option><option value="consulta" <?= ($editar['rol'] ?? '') === 'consulta' ? 'selected' : '' ?>>Consulta</option><option value="admin" <?= in_array($editar['rol'] ?? '', ['admin', 'administrador'], true) ? 'selected' : '' ?>>Administrador</option></select></div>
          <div><label for="estado">Estado</label><select id="estado" name="estado"><option value="activo" <?= ($editar['estado'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option><option value="inactivo" <?= ($editar['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option></select></div>
          <?php if ($editar): ?>
            <div><label for="password">Nueva contraseña (opcional)</label><input id="password" name="password" type="password" minlength="10" autocomplete="new-password"><small>Déjala vacía para conservar la contraseña actual.</small></div>
          <?php else: ?>
            <div class="full-width"><small>La contraseña inicial será la misma cédula ingresada. Por seguridad, se recomienda cambiarla después del primer inicio de sesión.</small></div>
          <?php endif; ?>
        </div>
        <div class="form-actions"><button class="btn-primary" type="submit"><?= $editar ? 'Guardar cambios' : 'Crear usuario' ?></button><?php if ($editar): ?><a class="btn-secondary" href="usuarios.php">Cancelar edición</a><?php endif; ?></div>
      </form>
    </section>
    <section class="dashboard-section">
      <h2>Cuentas del sistema</h2>
      <div class="table-container"><table><thead><tr><th>Nombre</th><th>Cédula / usuario</th><th>Teléfono</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Último acceso</th><th></th></tr></thead><tbody>
      <?php foreach ($usuarios as $fila): ?><tr><td><?= e((string)$fila['nombre']) ?></td><td><?= e((string)($fila['cedula'] ?: $fila['usuario'] ?: $fila['username'])) ?></td><td><?= e((string)($fila['telefono'] ?? '')) ?></td><td><?= e((string)($fila['correo'] ?? '')) ?></td><td><?= e(in_array($fila['rol'], ['admin', 'administrador'], true) ? 'Administrador' : ucfirst((string)$fila['rol'])) ?></td><td><?= e(ucfirst((string)$fila['estado'])) ?></td><td><?= e((string)($fila['ultimo_acceso'] ?? 'Sin acceso')) ?></td><td><a class="btn-outline btn-sm" href="usuarios.php?editar=<?= (int)$fila['id'] ?>">Editar</a></td></tr><?php endforeach; ?>
      <?php if (!$usuarios): ?><tr><td colspan="8">No hay usuarios registrados.</td></tr><?php endif; ?>
      </tbody></table></div>
    </section>
  </main>
</div><script src="../assets/js/app.js"></script></body></html>
