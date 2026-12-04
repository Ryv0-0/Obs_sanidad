<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$formatosDisponibles = glob(__DIR__ . '/formatos/form-ft-gsa-*.php') ?: [];
$stats = ['actas' => 0, 'establecimientos' => 0, 'usuarios' => 0];
$actas = [];
$errorDatos = '';
$buscarActas = trim((string)($_GET['buscar'] ?? ''));
$paginaActas = max(1, (int)($_GET['pagina'] ?? 1));
$porPaginaActas = 12;
$totalActasFiltradas = 0;
$totalPaginasActas = 1;

try {
    $pdo = db();
    $stats['actas'] = (int)$pdo->query('SELECT COUNT(*) FROM actas_inspeccion')->fetchColumn();
    $stats['establecimientos'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM establecimientos WHERE estado = 'activo'"
    )->fetchColumn();

    if ($user['rol'] === 'admin') {
        $stats['usuarios'] = (int)$pdo->query(
            "SELECT COUNT(*) FROM usuarios WHERE estado = 'activo'"
        )->fetchColumn();
    }

    $whereActas = '';
    $parametrosActas = [];
    if ($buscarActas !== '') {
        $whereActas = 'WHERE acta_numero LIKE :numero
            OR establecimiento LIKE :establecimiento
            OR inspector LIKE :inspector
            OR tipo_formato LIKE :formato';
        $terminoActas = '%' . $buscarActas . '%';
        $parametrosActas = [
            'numero' => $terminoActas,
            'establecimiento' => $terminoActas,
            'inspector' => $terminoActas,
            'formato' => $terminoActas,
        ];
    }

    $conteoActas = $pdo->prepare("SELECT COUNT(*) FROM actas_inspeccion $whereActas");
    $conteoActas->execute($parametrosActas);
    $totalActasFiltradas = (int)$conteoActas->fetchColumn();
    $totalPaginasActas = max(1, (int)ceil($totalActasFiltradas / $porPaginaActas));
    $paginaActas = min($paginaActas, $totalPaginasActas);
    $offsetActas = ($paginaActas - 1) * $porPaginaActas;

    $stmt = $pdo->prepare(
        "SELECT id, acta_numero, establecimiento, inspector, tipo_formato,
                fecha_inspeccion, estado, calificacion_total, establecimiento_id
         FROM actas_inspeccion
         $whereActas
         ORDER BY COALESCE(fecha_inspeccion, DATE(creado_en)) DESC, id DESC
         LIMIT $porPaginaActas OFFSET $offsetActas"
    );
    $stmt->execute($parametrosActas);
    $actas = $stmt->fetchAll();
} catch (PDOException $ex) {
    error_log('OBS SANIDAD dashboard: ' . $ex->getMessage());
    $errorDatos = 'No fue posible consultar los registros. Ejecuta la actualización de base de datos de database/ajustes_panel.sql y vuelve a intentarlo.';
}

function dashboardCodigoFormato(string $formato): string
{
    return preg_match('/(\d{3})/', $formato, $match) ? $match[1] : '021';
}

function dashboardPdf(string $codigo): ?string
{
    $nombres = [
        '024' => 'plantilla_acta_destruccion_024_pdf.php',
    ];
    $archivo = $nombres[$codigo] ?? 'plantilla_acta_' . $codigo . '_pdf.php';
    return is_file(__DIR__ . '/plantillas/' . $archivo) ? 'modulos/exportar_acta.php' : null;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#173b63">
  <title>Panel principal | OBS SANIDAD</title>
  <link rel="stylesheet" href="assets/css/app.css">
  <link rel="stylesheet" href="assets/css/panel.css">
</head>
<body class="app-page">
<header class="topbar">
  <a class="top-brand" href="dashboard.php"><span class="mini-shield">✚</span><span>OBS <b>SANIDAD</b></span></a>
  <div class="user-area"><span><?= e($user['nombre']) ?></span><span class="role-pill"><?= e(ucfirst($user['rol'])) ?></span><a href="logout.php" class="logout-link">Cerrar sesión</a></div>
</header>
<div class="app-layout">
  <aside class="sidebar" id="sidebar">
    <p class="side-caption">MENÚ PRINCIPAL</p>
    <a class="nav-link active" href="dashboard.php">▦ <span>Panel principal</span></a>
    <a class="nav-link" href="modulos/inspecciones.php">▤ <span>Inspecciones</span></a>
    <a class="nav-link" href="modulos/actas.php">▧ <span>Actas y formatos</span></a>
    <a class="nav-link" href="modulos/establecimientos.php">⌂ <span>Establecimientos</span></a>
    <a class="nav-link" href="modulos/mapa.php">⌖ <span>Mapa geográfico</span></a>
    <?php if ($user['rol'] === 'admin'): ?>
      <p class="side-caption side-caption-spaced">ADMINISTRACIÓN</p>
      <a class="nav-link" href="modulos/usuarios.php">♙ <span>Usuarios</span></a>
    <?php endif; ?>
  </aside>
  <main class="main-content">
    <div class="page-heading">
      <div>
        <p class="eyebrow blue">OBSERVATORIO DE SANIDAD MUNICIPAL</p>
        <h1>Panel principal</h1>
        <p class="muted">Bienvenido, <?= e($user['nombre']) ?>. Consulta tus registros y formatos disponibles.</p>
      </div>
      <span class="date-chip"><?= date('d/m/Y') ?></span>
    </div>

    <?php if ($errorDatos !== ''): ?>
      <div class="alert alert-error" role="alert"><?= e($errorDatos) ?></div>
    <?php endif; ?>

    <section class="stats-grid">
      <article class="stat-card"><span class="stat-icon">▤</span><p>Formatos guardados</p><strong><?= number_format($stats['actas'], 0, ',', '.') ?></strong><small>Registros de inspección y actas</small></article>
      <article class="stat-card"><span class="stat-icon">⌂</span><p>Establecimientos activos</p><strong><?= number_format($stats['establecimientos'], 0, ',', '.') ?></strong><small>Con información y anexos asociados</small></article>
      <article class="stat-card"><span class="stat-icon">▧</span><p>Formatos disponibles</p><strong><?= number_format(count($formatosDisponibles), 0, ',', '.') ?></strong><small>Formularios habilitados para diligenciar</small></article>
      <?php if ($user['rol'] === 'admin'): ?><article class="stat-card"><span class="stat-icon">♙</span><p>Usuarios activos</p><strong><?= number_format($stats['usuarios'], 0, ',', '.') ?></strong><small>Cuentas habilitadas</small></article><?php endif; ?>
    </section>

    <section class="welcome-panel">
      <div><span class="panel-kicker">GESTIÓN SANITARIA</span><h2>Formatos, visitas y establecimientos en un solo lugar</h2><p>Abre un formulario, continúa un registro guardado o relaciona nuevos formatos con el establecimiento visitado.</p>
        <a class="btn-primary link-button" href="modulos/actas.php">Ver formatos disponibles</a>
      </div>
      <div class="panel-symbol">✚</div>
    </section>

    <section class="dashboard-section">
      <div class="section-heading">
        <div><h2>Formatos guardados recientemente</h2><p class="muted">Información principal y acciones para cada registro.</p></div>
        <a class="btn-outline" href="modulos/historial_actas.php">Ver historial completo</a>
      </div>
      <form class="saved-format-filters" method="get" action="dashboard.php">
        <label class="sr-only" for="buscar-formatos">Buscar formatos guardados</label>
        <input id="buscar-formatos" type="search" name="buscar" value="<?= e($buscarActas) ?>" placeholder="Buscar por acta, establecimiento, inspector o código">
        <button class="btn-primary btn-sm" type="submit">Buscar</button>
        <?php if ($buscarActas !== ''): ?><a class="btn-outline btn-sm" href="dashboard.php">Limpiar</a><?php endif; ?>
        <span class="muted"><?= number_format($totalActasFiltradas, 0, ',', '.') ?> registros</span>
      </form>
      <div class="saved-format-grid">
        <?php if (!$actas): ?>
          <div class="empty-state">Todavía no hay formatos guardados. Inicia uno desde el catálogo de formatos.</div>
        <?php else: ?>
          <?php foreach ($actas as $acta):
              $codigo = dashboardCodigoFormato((string)$acta['tipo_formato']);
              $pdf = dashboardPdf($codigo);
              $editUrl = 'formatos/form-ft-gsa-' . $codigo . '.php?id=' . (int)$acta['id'] .
                  '&establecimiento_id=' . (int)($acta['establecimiento_id'] ?? 0) .
                  '&establecimiento=' . rawurlencode((string)$acta['establecimiento']);
              $anexoUrl = 'modulos/actas.php?anexo_de=' . (int)$acta['id'] .
                  '&establecimiento_id=' . (int)($acta['establecimiento_id'] ?? 0);
          ?>
            <article class="saved-format-card">
              <div class="saved-format-header"><span class="format-code">FT-GSA-<?= e($codigo) ?></span><span class="status-pill status-<?= e((string)$acta['estado']) ?>"><?= e(ucfirst((string)$acta['estado'])) ?></span></div>
              <h3><?= e((string)$acta['establecimiento']) ?></h3>
              <dl class="saved-format-details">
                <div><dt>Acta</dt><dd><?= e((string)$acta['acta_numero']) ?></dd></div>
                <div><dt>Inspector</dt><dd><?= e((string)$acta['inspector']) ?></dd></div>
                <div><dt>Fecha</dt><dd><?= !empty($acta['fecha_inspeccion']) ? e(date('d/m/Y', strtotime((string)$acta['fecha_inspeccion']))) : 'Sin fecha' ?></dd></div>
                <div><dt>Calificación</dt><dd><?= $acta['calificacion_total'] !== null ? e((string)$acta['calificacion_total']) . '%' : 'Sin calificar' ?></dd></div>
              </dl>
              <div class="saved-format-actions">
                <a class="btn-outline btn-sm" href="<?= e($editUrl) ?>">Editar</a>
                <?php if ($pdf): ?><a class="btn-outline btn-sm" href="<?= e($pdf) ?>?id=<?= (int)$acta['id'] ?>" target="_blank" rel="noopener">Exportar PDF</a><?php endif; ?>
                <a class="btn-success btn-sm" href="<?= e($anexoUrl) ?>">Anexar formato</a>
              </div>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
      <?php if ($totalPaginasActas > 1): ?>
        <nav class="saved-format-pagination" aria-label="Paginación de formatos guardados">
          <?php if ($paginaActas > 1): ?><a class="btn-outline btn-sm" href="dashboard.php?<?= e(http_build_query(['buscar' => $buscarActas, 'pagina' => $paginaActas - 1])) ?>">Anterior</a><?php endif; ?>
          <span>Página <?= $paginaActas ?> de <?= $totalPaginasActas ?></span>
          <?php if ($paginaActas < $totalPaginasActas): ?><a class="btn-outline btn-sm" href="dashboard.php?<?= e(http_build_query(['buscar' => $buscarActas, 'pagina' => $paginaActas + 1])) ?>">Siguiente</a><?php endif; ?>
        </nav>
      <?php endif; ?>
    </section>

    <section class="dashboard-section">
      <div class="section-heading"><div><h2>Acceso rápido</h2><p class="muted">Continúa tu trabajo desde los módulos principales.</p></div></div>
      <div class="quick-grid">
        <a class="quick-card" href="modulos/inspecciones.php"><span>▤</span><b>Inspecciones</b><small>Consultar y registrar visitas</small></a>
        <a class="quick-card" href="modulos/actas.php"><span>▧</span><b>Actas y formatos</b><small>Ver los <?= count($formatosDisponibles) ?> formularios disponibles</small></a>
        <a class="quick-card" href="modulos/establecimientos.php"><span>⌂</span><b>Establecimientos</b><small>Gestionar información y anexos</small></a>
        <a class="quick-card" href="modulos/mapa.php"><span>⌖</span><b>Mapa geográfico</b><small>Explorar las visitas ubicadas</small></a>
      </div>
    </section>
    <section class="dashboard-section">
      <div class="section-heading"><div><h2>Formatos disponibles</h2><p class="muted">Abre directamente cualquiera de los formularios institucionales habilitados.</p></div><a class="btn-outline" href="modulos/actas.php">Ver catálogo organizado</a></div>
      <div class="available-format-grid">
        <?php foreach ($formatosDisponibles as $rutaFormato):
            if (!preg_match('/form-ft-gsa-(\d{3})\.php$/', basename($rutaFormato), $coincidencia)) {
                continue;
            }
            $codigoDisponible = $coincidencia[1];
        ?>
          <a class="available-format-card" href="formatos/form-ft-gsa-<?= e($codigoDisponible) ?>.php">
            <span>FT-GSA-<?= e($codigoDisponible) ?></span>
            <small>Abrir formato</small>
          </a>
        <?php endforeach; ?>
      </div>
    </section>
    <p class="bottom-note">Alcaldía de El Carmen de Viboral · OBS SANIDAD</p>
  </main>
</div>
<script src="assets/js/app.js"></script>
</body>
</html>
