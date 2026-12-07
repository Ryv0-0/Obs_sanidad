<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../config.php';

$user = current_user();
$pdo = db();
$buscar = trim((string)($_GET['buscar'] ?? ''));
$estado = trim((string)($_GET['estado'] ?? ''));
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$porPagina = 50;
$anexos = [];
$total = 0;
$error = '';
$notice = $_SESSION['anexos_notice'] ?? '';
unset($_SESSION['anexos_notice']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'eliminar') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $notice = 'La sesión venció. Actualiza la página e inténtalo nuevamente.';
    } else {
        $idEliminar = (int)($_POST['id'] ?? 0);
        try {
            if ($idEliminar < 1) {
                throw new RuntimeException('El formato seleccionado no es válido.');
            }

            $pdo->beginTransaction();
            $stmtRegistro = $pdo->prepare(
                'SELECT id FROM actas_inspeccion
                 WHERE id = :id
                   AND (
                       anexo_de_acta_id IS NOT NULL
                       OR grupo_anexo_clave LIKE :anexo_establecimiento
                   )
                 FOR UPDATE'
            );
            $stmtRegistro->execute([
                'id' => $idEliminar,
                'anexo_establecimiento' => 'anexo-establecimiento:%',
            ]);
            if (!$stmtRegistro->fetchColumn()) {
                throw new RuntimeException('El formato anexado ya no existe o no pertenece a esta lista.');
            }

            $stmtHijos = $pdo->prepare(
                'SELECT COUNT(*) FROM actas_inspeccion WHERE anexo_de_acta_id = :id'
            );
            $stmtHijos->execute(['id' => $idEliminar]);
            if ((int)$stmtHijos->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Este formato tiene otros formatos anexados. Elimina primero los formatos dependientes.'
                );
            }

            $stmtEliminar = $pdo->prepare(
                'DELETE FROM actas_inspeccion
                 WHERE id = :id
                   AND (
                       anexo_de_acta_id IS NOT NULL
                       OR grupo_anexo_clave LIKE :anexo_establecimiento
                   )'
            );
            $stmtEliminar->execute([
                'id' => $idEliminar,
                'anexo_establecimiento' => 'anexo-establecimiento:%',
            ]);
            $pdo->commit();
            $_SESSION['anexos_notice'] = 'Formato anexado eliminado permanentemente.';
        } catch (PDOException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log('OBS SANIDAD anexos registrados: ' . $exception->getMessage());
            $_SESSION['anexos_notice'] = 'No se pudo completar la eliminación. Verifica que database/ajustes_panel.sql esté aplicado.';
        } catch (RuntimeException $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $_SESSION['anexos_notice'] = $exception->getMessage();
        }

        $query = http_build_query([
            'buscar' => trim((string)($_POST['buscar'] ?? '')),
            'estado' => trim((string)($_POST['estado'] ?? '')),
            'pagina' => max(1, (int)($_POST['pagina'] ?? 1)),
        ]);
        header('Location: anexos_registrados.php' . ($query !== '' ? '?' . $query : ''));
        exit;
    }
}

$where = [
    '(a.anexo_de_acta_id IS NOT NULL
      OR a.grupo_anexo_clave LIKE :anexo_establecimiento)',
];
$params = ['anexo_establecimiento' => 'anexo-establecimiento:%'];
if ($buscar !== '') {
    $where[] = '(a.acta_numero LIKE :numero
        OR a.establecimiento LIKE :establecimiento
        OR a.inspector LIKE :inspector
        OR a.tipo_formato LIKE :formato
        OR padre.acta_numero LIKE :acta_base)';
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
    $where[] = 'a.estado = :estado';
    $params['estado'] = $estado;
}
$whereSql = implode(' AND ', $where);

try {
    $stmtCount = $pdo->prepare(
        "SELECT COUNT(*)
         FROM actas_inspeccion a
         LEFT JOIN actas_inspeccion padre ON padre.id = a.anexo_de_acta_id
         WHERE $whereSql"
    );
    $stmtCount->execute($params);
    $total = (int)$stmtCount->fetchColumn();
    $totalPaginas = max(1, (int)ceil($total / $porPagina));
    $pagina = min($pagina, $totalPaginas);
    $offset = ($pagina - 1) * $porPagina;

    $stmtAnexos = $pdo->prepare(
        "SELECT a.id, a.anexo_de_acta_id, a.establecimiento_id, a.grupo_anexo_clave,
                a.acta_numero, a.establecimiento,
                a.inspector, a.tipo_formato, a.fecha_inspeccion, a.estado,
                padre.acta_numero AS acta_base
         FROM actas_inspeccion a
         LEFT JOIN actas_inspeccion padre ON padre.id = a.anexo_de_acta_id
         WHERE $whereSql
         ORDER BY a.id DESC
         LIMIT $porPagina OFFSET $offset"
    );
    $stmtAnexos->execute($params);
    $anexos = $stmtAnexos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('OBS SANIDAD anexos registrados: ' . $exception->getMessage());
    $error = 'No se pudieron consultar los anexos. Ejecuta database/ajustes_panel.sql para habilitar el vínculo de formatos.';
    $totalPaginas = 1;
}

function anexosCodigoFormato(string $formato): string
{
    return preg_match('/(\d{3})/', $formato, $match) ? $match[1] : '021';
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173b63">
    <title>Anexos registrados | OBS SANIDAD</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <link rel="stylesheet" href="../assets/css/panel.css">
    <style>
        .anexos-actions{display:flex;flex-wrap:wrap;gap:.45rem;align-items:center}
        .anexos-toolbar{display:flex;flex-wrap:wrap;gap:.65rem;align-items:center;margin:1rem 0}
        .anexos-table td{vertical-align:middle}
        .anexos-table input[type=checkbox]{width:17px;height:17px}
        .anexos-filter{display:flex;flex-wrap:wrap;gap:.75rem;align-items:end;margin:1rem 0}
        .anexos-filter label{display:block;font-weight:600;margin-bottom:.3rem}
        .anexos-filter input,.anexos-filter select{min-width:220px;padding:.55rem;border:1px solid #c5ced8;border-radius:6px;background:#fff}
        .anexos-pagination{display:flex;justify-content:center;align-items:center;gap:1rem;margin:1rem 0}
    </style>
</head>
<body class="app-page">
<header class="topbar">
    <a class="top-brand" href="../dashboard.php"><span class="mini-shield">✚</span><span>OBS <b>SANIDAD</b></span></a>
    <div class="user-area"><span><?= e($user['nombre']) ?></span><span class="role-pill"><?= e(ucfirst($user['rol'])) ?></span><a href="../logout.php" class="logout-link">Cerrar sesión</a></div>
</header>
<div class="app-layout">
    <aside class="sidebar" id="sidebar">
        <p class="side-caption">MENÚ PRINCIPAL</p>
        <a class="nav-link" href="../dashboard.php">▦ <span>Panel principal</span></a>
        <a class="nav-link" href="inspecciones.php">▤ <span>Inspecciones</span></a>
        <a class="nav-link active" href="actas.php">▧ <span>Actas y formatos</span></a>
        <a class="nav-link" href="establecimientos.php">⌂ <span>Establecimientos</span></a>
        <a class="nav-link" href="mapa.php">⌖ <span>Mapa geográfico</span></a>
        <?php if ($user['rol'] === 'admin'): ?>
            <p class="side-caption side-caption-spaced">ADMINISTRACIÓN</p>
            <a class="nav-link" href="usuarios.php">♙ <span>Usuarios</span></a>
        <?php endif; ?>
    </aside>
    <main class="main-content">
        <section class="actas-modulo">
            <div class="catalogo-top">
                <div>
                    <span class="catalogo-eyebrow">GESTIÓN DOCUMENTAL</span>
                    <h2>Anexos registrados</h2>
                    <p>Busca, edita, exporta o elimina permanentemente los formatos vinculados a una visita.</p>
                </div>
                <a class="catalogo-back" href="actas.php"><span aria-hidden="true">←</span> Volver a formatos</a>
            </div>

            <?php if ($notice !== ''): ?><div class="alert alert-info" role="status"><?= e($notice) ?></div><?php endif; ?>
            <?php if ($error !== ''): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

            <form method="get" action="anexos_registrados.php" class="anexos-filter">
                <div><label for="buscar">Buscar</label><input id="buscar" type="search" name="buscar" value="<?= e($buscar) ?>" placeholder="Acta, establecimiento, inspector o formato"></div>
                <div><label for="estado">Estado</label><select id="estado" name="estado">
                    <option value="">Todos los estados</option>
                    <option value="borrador" <?= $estado === 'borrador' ? 'selected' : '' ?>>Borrador</option>
                    <option value="completada" <?= $estado === 'completada' ? 'selected' : '' ?>>Completada</option>
                    <option value="anulada" <?= $estado === 'anulada' ? 'selected' : '' ?>>Anulada</option>
                </select></div>
                <button class="btn-primary btn-sm" type="submit">Buscar</button>
                <?php if ($buscar !== '' || $estado !== ''): ?><a class="btn-outline btn-sm" href="anexos_registrados.php">Limpiar</a><?php endif; ?>
                <span class="muted"><?= number_format($total, 0, ',', '.') ?> formatos anexados</span>
            </form>

            <div class="anexos-toolbar">
                <form id="exportar-seleccionados" method="post" action="exportar_anexos.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button class="btn-primary btn-sm" type="submit">Exportar seleccionados a PDF</button>
                </form>
                <form method="post" action="exportar_anexos.php">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="accion" value="exportar_todos">
                    <input type="hidden" name="buscar" value="<?= e($buscar) ?>">
                    <input type="hidden" name="estado" value="<?= e($estado) ?>">
                    <button class="btn-success btn-sm" type="submit">Exportar todos los resultados</button>
                </form>
                <span class="muted">Selecciona hasta 100 formatos por informe.</span>
            </div>

            <div class="actas-tabla-contenedor">
                <table class="actas-tabla anexos-table">
                    <thead><tr>
                        <th><input type="checkbox" id="seleccionar-pagina" aria-label="Seleccionar todos los formatos de esta página"></th>
                        <th>Acta</th><th>Formato</th><th>Establecimiento</th><th>Inspector</th><th>Visita base</th><th>Fecha</th><th>Acciones</th>
                    </tr></thead>
                    <tbody>
                    <?php if (!$anexos): ?>
                        <tr><td colspan="8" class="actas-vacio">No hay formatos anexados con esos criterios.</td></tr>
                    <?php else: ?>
                        <?php foreach ($anexos as $anexo):
                            $codigo = anexosCodigoFormato((string)$anexo['tipo_formato']);
                            $editUrl = '../formatos/form-ft-gsa-' . $codigo . '.php?' . http_build_query([
                                'id' => (int)$anexo['id'],
                                'establecimiento_id' => (int)($anexo['establecimiento_id'] ?? 0),
                                'establecimiento' => (string)$anexo['establecimiento'],
                            ]);
                            $vinculo = (int)($anexo['anexo_de_acta_id'] ?? 0) > 0
                                ? (string)($anexo['acta_base'] ?? 'No disponible')
                                : 'Establecimiento: ' . (string)$anexo['establecimiento'];
                        ?>
                            <tr>
                                <td><input type="checkbox" form="exportar-seleccionados" name="ids[]" value="<?= (int)$anexo['id'] ?>" class="anexo-seleccion"></td>
                                <td><strong><?= e((string)$anexo['acta_numero']) ?></strong></td>
                                <td>FT-GSA-<?= e($codigo) ?></td>
                                <td><?= e((string)$anexo['establecimiento']) ?></td>
                                <td><?= e((string)$anexo['inspector']) ?></td>
                                <td><?= e($vinculo) ?></td>
                                <td><?= !empty($anexo['fecha_inspeccion']) ? e(date('d/m/Y', strtotime((string)$anexo['fecha_inspeccion']))) : '—' ?></td>
                                <td><div class="anexos-actions">
                                    <a class="btn-outline btn-sm" href="<?= e($editUrl) ?>">Editar</a>
                                    <a class="btn-outline btn-sm" target="_blank" rel="noopener" href="exportar_acta.php?id=<?= (int)$anexo['id'] ?>">Exportar</a>
                                    <form method="post" action="anexos_registrados.php" onsubmit="return confirm('¿Eliminar permanentemente este formato anexado? Esta acción no se puede deshacer.');">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= (int)$anexo['id'] ?>">
                                        <input type="hidden" name="buscar" value="<?= e($buscar) ?>">
                                        <input type="hidden" name="estado" value="<?= e($estado) ?>">
                                        <input type="hidden" name="pagina" value="<?= $pagina ?>">
                                        <button class="btn-outline btn-sm" type="submit">Eliminar</button>
                                    </form>
                                </div></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPaginas > 1): ?>
                <nav class="anexos-pagination" aria-label="Paginación de anexos">
                    <?php if ($pagina > 1): ?><a class="btn-outline btn-sm" href="?<?= e(http_build_query(['buscar' => $buscar, 'estado' => $estado, 'pagina' => $pagina - 1])) ?>">Anterior</a><?php endif; ?>
                    <span>Página <?= $pagina ?> de <?= $totalPaginas ?></span>
                    <?php if ($pagina < $totalPaginas): ?><a class="btn-outline btn-sm" href="?<?= e(http_build_query(['buscar' => $buscar, 'estado' => $estado, 'pagina' => $pagina + 1])) ?>">Siguiente</a><?php endif; ?>
                </nav>
            <?php endif; ?>
        </section>
    </main>
</div>
<script>
document.getElementById('seleccionar-pagina')?.addEventListener('change', event => {
    document.querySelectorAll('.anexo-seleccion').forEach(input => {
        input.checked = event.target.checked;
    });
});
</script>
<script src="../assets/js/app.js"></script>
</body>
</html>
