<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/csrf.php';

$pdo = db();
$user = current_user();
$mensaje = '';
$error = '';
$editId = (int)($_GET['editar'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'La solicitud expiró. Actualiza la página e inténtalo nuevamente.';
    } else {
        $accion = (string)($_POST['accion'] ?? 'guardar');
        if ($accion === 'anexar') {
            $establecimientoId = (int)($_POST['establecimiento_id'] ?? 0);
            $archivo = $_FILES['archivo'] ?? null;
            $limiteBytes = 10 * 1024 * 1024;
            $permitidos = [
                'application/pdf' => 'pdf',
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
            ];
            $rutaGuardada = '';
            try {
                $existe = $pdo->prepare('SELECT id FROM establecimientos WHERE id = :id');
                $existe->execute(['id' => $establecimientoId]);
                if (!$existe->fetchColumn()) {
                    $error = 'Selecciona un establecimiento válido.';
                } elseif (!$archivo || $archivo['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Selecciona un archivo para anexar.';
                } elseif ((int)$archivo['size'] <= 0 || (int)$archivo['size'] > $limiteBytes) {
                    $error = 'El archivo debe tener un tamaño máximo de 10 MB.';
                } else {
                    $finfo = new finfo(FILEINFO_MIME_TYPE);
                    $mime = $finfo->file($archivo['tmp_name']);
                    if (!isset($permitidos[$mime])) {
                        $error = 'Tipo de archivo no permitido. Usa PDF, imagen JPG/PNG/WEBP, DOCX o XLSX.';
                    } else {
                        $directorio = dirname(__DIR__) . '/storage/anexos';
                        if (!is_dir($directorio) && !mkdir($directorio, 0750, true) && !is_dir($directorio)) {
                            throw new RuntimeException('No fue posible preparar el almacenamiento de anexos.');
                        }
                        $nombreAlmacenado = bin2hex(random_bytes(24)) . '.' . $permitidos[$mime];
                        $rutaCompleta = $directorio . '/' . $nombreAlmacenado;
                        if (!move_uploaded_file($archivo['tmp_name'], $rutaCompleta)) {
                            throw new RuntimeException('No fue posible guardar el archivo enviado.');
                        }
                        $rutaGuardada = 'storage/anexos/' . $nombreAlmacenado;
                        $nombreOriginal = basename(str_replace('\\', '/', (string)$archivo['name']));
                        $insertar = $pdo->prepare(
                            'INSERT INTO establecimiento_anexos
                             (establecimiento_id, nombre_original, ruta_archivo, tipo_mime, tamano_bytes, usuario_id)
                             VALUES (:establecimiento_id, :nombre_original, :ruta_archivo, :tipo_mime, :tamano_bytes, :usuario_id)'
                        );
                        $insertar->execute([
                            'establecimiento_id' => $establecimientoId,
                            'nombre_original' => function_exists('mb_substr')
                                ? mb_substr($nombreOriginal, 0, 255)
                                : substr($nombreOriginal, 0, 255),
                            'ruta_archivo' => $rutaGuardada,
                            'tipo_mime' => $mime,
                            'tamano_bytes' => (int)$archivo['size'],
                            'usuario_id' => $user['id'],
                        ]);
                        $mensaje = 'El anexo se guardó correctamente.';
                    }
                }
            } catch (PDOException | RuntimeException $ex) {
                if ($rutaGuardada !== '' && is_file(dirname(__DIR__) . '/' . $rutaGuardada)) {
                    unlink(dirname(__DIR__) . '/' . $rutaGuardada);
                }
                error_log('OBS SANIDAD anexo establecimiento: ' . $ex->getMessage());
                $error = 'No fue posible guardar el anexo. Verifica la actualización de la base de datos e inténtalo de nuevo.';
            }
        } else {
            $id = (int)($_POST['id'] ?? 0);
            $razonSocial = trim((string)($_POST['razon_social'] ?? ''));
            $datos = [
                'codigo' => trim((string)($_POST['codigo'] ?? '')),
                'razon_social' => $razonSocial,
                'nombre_comercial' => trim((string)($_POST['nombre_comercial'] ?? '')),
                'nit' => trim((string)($_POST['nit'] ?? '')),
                'tipo_establecimiento' => trim((string)($_POST['tipo_establecimiento'] ?? '')),
                'direccion' => trim((string)($_POST['direccion'] ?? '')),
                'municipio' => trim((string)($_POST['municipio'] ?? 'El Carmen de Viboral')),
                'telefono' => trim((string)($_POST['telefono'] ?? '')),
                'correo' => trim((string)($_POST['correo'] ?? '')),
                'propietario' => trim((string)($_POST['propietario'] ?? '')),
                'estado' => (string)($_POST['estado'] ?? 'activo'),
                'observaciones' => trim((string)($_POST['observaciones'] ?? '')),
            ];
            if ($razonSocial === '') {
                $error = 'La razón social es obligatoria.';
            } elseif (!in_array($datos['estado'], ['activo', 'inactivo'], true)) {
                $error = 'El estado seleccionado no es válido.';
            } elseif ($datos['correo'] !== '' && !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
                $error = 'Ingresa un correo electrónico válido.';
            } else {
                try {
                    if ($id > 0) {
                        $datos['id'] = $id;
                        $stmt = $pdo->prepare(
                            'UPDATE establecimientos SET codigo=:codigo, razon_social=:razon_social,
                             nombre_comercial=:nombre_comercial, nit=:nit, tipo_establecimiento=:tipo_establecimiento,
                             direccion=:direccion, municipio=:municipio, telefono=:telefono, correo=:correo,
                             propietario=:propietario, estado=:estado, observaciones=:observaciones WHERE id=:id'
                        );
                        $stmt->execute($datos);
                        $mensaje = 'El establecimiento se actualizó correctamente.';
                    } else {
                        $stmt = $pdo->prepare(
                            'INSERT INTO establecimientos
                             (codigo, razon_social, nombre_comercial, nit, tipo_establecimiento, direccion,
                              municipio, telefono, correo, propietario, estado, observaciones)
                             VALUES (:codigo, :razon_social, :nombre_comercial, :nit, :tipo_establecimiento,
                              :direccion, :municipio, :telefono, :correo, :propietario, :estado, :observaciones)'
                        );
                        $stmt->execute($datos);
                        $mensaje = 'El establecimiento se creó correctamente.';
                    }
                    $editId = 0;
                } catch (PDOException $ex) {
                    error_log('OBS SANIDAD establecimientos: ' . $ex->getMessage());
                    $error = 'No fue posible guardar el establecimiento. Revisa si el NIT o código ya existe y ejecuta la actualización SQL.';
                }
            }
        }
    }
}

$buscarEstablecimientos = trim((string)($_GET['buscar'] ?? ''));
$tablaAnexosDisponible = true;
try {
    $pdo->query('SELECT id FROM establecimiento_anexos LIMIT 0');
} catch (PDOException $ex) {
    if ($ex->getCode() !== '42S02') {
        throw $ex;
    }
    $tablaAnexosDisponible = false;
}

$whereEstablecimientos = '';
$parametrosEstablecimientos = [];
if ($buscarEstablecimientos !== '') {
    $whereEstablecimientos = 'WHERE razon_social LIKE :razon_social
        OR nombre_comercial LIKE :nombre_comercial
        OR nit LIKE :nit OR municipio LIKE :municipio';
    $terminoEstablecimiento = '%' . $buscarEstablecimientos . '%';
    $parametrosEstablecimientos = [
        'razon_social' => $terminoEstablecimiento,
        'nombre_comercial' => $terminoEstablecimiento,
        'nit' => $terminoEstablecimiento,
        'municipio' => $terminoEstablecimiento,
    ];
    if ($tablaAnexosDisponible) {
        $whereEstablecimientos = 'WHERE (razon_social LIKE :razon_social
            OR nombre_comercial LIKE :nombre_comercial
            OR nit LIKE :nit OR municipio LIKE :municipio
            OR EXISTS (SELECT 1 FROM establecimiento_anexos ea
                WHERE ea.establecimiento_id = establecimientos.id
                AND ea.nombre_original LIKE :nombre_archivo))';
        $parametrosEstablecimientos['nombre_archivo'] = $terminoEstablecimiento;
    }
}
$establecimientosStmt = $pdo->prepare(
    'SELECT id, codigo, razon_social, nombre_comercial, nit, tipo_establecimiento,
            direccion, municipio, telefono, correo, propietario, estado, observaciones
     FROM establecimientos ' . $whereEstablecimientos . '
     ORDER BY razon_social, id'
);
$establecimientosStmt->execute($parametrosEstablecimientos);
$establecimientos = $establecimientosStmt->fetchAll();
$seleccionado = null;
foreach ($establecimientos as $establecimiento) {
    if ((int)$establecimiento['id'] === $editId) {
        $seleccionado = $establecimiento;
        break;
    }
}
$anexos = [];
if ($tablaAnexosDisponible && $establecimientos) {
    $idsEstablecimientos = array_map(
        static function (array $fila): int {
            return (int)$fila['id'];
        },
        $establecimientos
    );
    $marcadoresIds = implode(',', array_fill(0, count($idsEstablecimientos), '?'));
    $anexoStmt = $pdo->prepare(
        'SELECT id, establecimiento_id, nombre_original, tipo_mime, tamano_bytes, creado_en
         FROM establecimiento_anexos
         WHERE establecimiento_id IN (' . $marcadoresIds . ')
         ORDER BY creado_en DESC, id DESC'
    );
    $anexoStmt->execute($idsEstablecimientos);
    foreach ($anexoStmt->fetchAll() as $anexo) {
        $anexos[(int)$anexo['establecimiento_id']][] = $anexo;
    }
}
$formatoStmt = $pdo->query(
    'SELECT id, establecimiento_id, establecimiento, acta_numero, tipo_formato,
            fecha_inspeccion, estado
     FROM actas_inspeccion ORDER BY id DESC'
);
$formatosPorEstablecimiento = [];
foreach ($formatoStmt->fetchAll() as $formatoGuardado) {
    if ((int)($formatoGuardado['establecimiento_id'] ?? 0) > 0) {
        $formatosPorEstablecimiento[(int)$formatoGuardado['establecimiento_id']][] = $formatoGuardado;
    }
}
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Establecimientos | OBS SANIDAD</title><link rel="stylesheet" href="../assets/css/app.css"><link rel="stylesheet" href="../assets/css/panel.css"></head>
<body class="app-page">
<header class="topbar"><a class="top-brand" href="../dashboard.php"><span class="mini-shield">✚</span><span>OBS <b>SANIDAD</b></span></a><div class="user-area"><span><?= e($user['nombre']) ?></span><a class="logout-link" href="../logout.php">Cerrar sesión</a></div></header>
<div class="app-layout">
  <aside class="sidebar" id="sidebar"><p class="side-caption">MENÚ PRINCIPAL</p><a class="nav-link" href="../dashboard.php">▦ <span>Panel principal</span></a><a class="nav-link" href="actas.php">▧ <span>Actas y formatos</span></a><a class="nav-link active" href="establecimientos.php">⌂ <span>Establecimientos</span></a><a class="nav-link" href="mapa.php">⌖ <span>Mapa geográfico</span></a><?php if ($user['rol'] === 'admin'): ?><a class="nav-link" href="usuarios.php">♙ <span>Usuarios</span></a><?php endif; ?></aside>
  <main class="main-content">
    <div class="page-heading"><div><p class="eyebrow blue">GESTIÓN SANITARIA</p><h1>Establecimientos y anexos</h1><p class="muted">Administra los datos de visita y los documentos relacionados.</p></div><a class="btn-outline" href="../dashboard.php">Volver al panel</a></div>
    <?php if ($mensaje !== ''): ?><div class="alert alert-success"><?= e($mensaje) ?></div><?php endif; ?>
    <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if (!$tablaAnexosDisponible): ?><div class="alert alert-error" role="alert">La tabla de anexos aún no existe en la base de datos. Ejecuta <strong>database/ajustes_panel.sql</strong> para habilitar la carga, búsqueda y descarga de anexos.</div><?php endif; ?>
    <section class="form-container">
      <h2><?= $seleccionado ? 'Editar establecimiento' : 'Registrar establecimiento' ?></h2>
      <form method="post" class="management-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)($seleccionado['id'] ?? 0) ?>">
        <div class="form-row">
          <?php foreach (['codigo'=>'Código','razon_social'=>'Razón social','nombre_comercial'=>'Nombre comercial','nit'=>'NIT','tipo_establecimiento'=>'Tipo de establecimiento','direccion'=>'Dirección','municipio'=>'Municipio','telefono'=>'Teléfono','correo'=>'Correo electrónico','propietario'=>'Propietario'] as $campo=>$etiqueta): ?>
            <div><label for="<?= e($campo) ?>"><?= e($etiqueta) ?><?= $campo === 'razon_social' ? ' *' : '' ?></label><input id="<?= e($campo) ?>" name="<?= e($campo) ?>" <?= $campo === 'correo' ? 'type="email"' : 'type="text"' ?> value="<?= e((string)($seleccionado[$campo] ?? ($campo === 'municipio' ? 'El Carmen de Viboral' : ''))) ?>" <?= $campo === 'razon_social' ? 'required' : '' ?>></div>
          <?php endforeach; ?>
          <div><label for="estado">Estado</label><select id="estado" name="estado"><option value="activo" <?= ($seleccionado['estado'] ?? 'activo') === 'activo' ? 'selected' : '' ?>>Activo</option><option value="inactivo" <?= ($seleccionado['estado'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option></select></div>
          <div class="full-width"><label for="observaciones">Observaciones</label><textarea id="observaciones" name="observaciones"><?= e((string)($seleccionado['observaciones'] ?? '')) ?></textarea></div>
        </div>
        <div class="form-actions"><button class="btn-primary" name="accion" value="guardar" type="submit"><?= $seleccionado ? 'Guardar cambios' : 'Registrar establecimiento' ?></button><?php if ($seleccionado): ?><a class="btn-secondary" href="establecimientos.php">Cancelar edición</a><?php endif; ?></div>
      </form>
    </section>
    <section class="dashboard-section">
      <h2>Establecimientos registrados</h2>
      <form class="saved-format-filters" method="get" action="establecimientos.php">
        <label class="sr-only" for="buscar-establecimientos">Buscar establecimientos y anexos</label>
        <input id="buscar-establecimientos" type="search" name="buscar" value="<?= e($buscarEstablecimientos) ?>" placeholder="Buscar por establecimiento, NIT, municipio o nombre del anexo">
        <button class="btn-primary btn-sm" type="submit">Buscar</button>
        <?php if ($buscarEstablecimientos !== ''): ?><a class="btn-outline btn-sm" href="establecimientos.php">Limpiar</a><?php endif; ?>
      </form>
      <div class="table-container"><table><thead><tr><th>Establecimiento</th><th>NIT</th><th>Tipo</th><th>Dirección</th><th>Estado</th><th>Formatos asociados</th><th>Archivos anexos</th><th>Acciones</th></tr></thead><tbody>
      <?php foreach ($establecimientos as $fila): $listaAnexos = $anexos[(int)$fila['id']] ?? []; ?>
        <tr><td><strong><?= e((string)$fila['razon_social']) ?></strong><br><small><?= e((string)($fila['nombre_comercial'] ?? '')) ?></small></td><td><?= e((string)($fila['nit'] ?? '')) ?></td><td><?= e((string)($fila['tipo_establecimiento'] ?? '')) ?></td><td><?= e((string)($fila['direccion'] ?? '')) ?><br><small><?= e((string)($fila['municipio'] ?? '')) ?></small></td><td><?= e(ucfirst((string)$fila['estado'])) ?></td><td>
          <?php foreach (($formatosPorEstablecimiento[(int)$fila['id']] ?? []) as $formatoGuardado): $codigo = preg_match('/(\d{3})/', (string)$formatoGuardado['tipo_formato'], $coincidencia) ? $coincidencia[1] : '021'; ?>
            <div><a href="../formatos/form-ft-gsa-<?= e($codigo) ?>.php?id=<?= (int)$formatoGuardado['id'] ?>">FT-GSA-<?= e($codigo) ?> · Acta <?= e((string)$formatoGuardado['acta_numero']) ?></a></div>
          <?php endforeach; ?>
          <?php if (empty($formatosPorEstablecimiento[(int)$fila['id']])): ?><small>Sin formatos asociados</small><?php endif; ?>
        </td><td>
          <?php foreach ($listaAnexos as $anexo): ?><div><a href="descargar_anexo.php?id=<?= (int)$anexo['id'] ?>"><?= e((string)$anexo['nombre_original']) ?></a></div><?php endforeach; ?>
          <?php if ($tablaAnexosDisponible): ?><form method="post" enctype="multipart/form-data" class="attachment-form"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="accion" value="anexar"><input type="hidden" name="establecimiento_id" value="<?= (int)$fila['id'] ?>"><label class="sr-only" for="archivo-<?= (int)$fila['id'] ?>">Agregar anexo</label><input id="archivo-<?= (int)$fila['id'] ?>" type="file" name="archivo" accept=".pdf,.jpg,.jpeg,.png,.webp,.docx,.xlsx" required><button class="btn-outline btn-sm" type="submit">Adjuntar</button></form><?php endif; ?>
        </td><td><a class="btn-outline btn-sm" href="establecimientos.php?editar=<?= (int)$fila['id'] ?>">Editar</a><a class="btn-success btn-sm" href="actas.php?establecimiento_id=<?= (int)$fila['id'] ?>">Anexar formato</a></td></tr>
      <?php endforeach; ?>
      <?php if (!$establecimientos): ?><tr><td colspan="8">No hay establecimientos registrados.</td></tr><?php endif; ?>
      </tbody></table></div>
      <p class="muted">Se aceptan documentos PDF, imágenes JPG/PNG/WEBP y archivos DOCX/XLSX de hasta 10 MB.</p>
    </section>
  </main>
</div><script src="../assets/js/app.js"></script></body></html>
