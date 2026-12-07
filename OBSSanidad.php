<?php
require_once 'config.php';

if (!empty($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

$pdo = getDBConnection();

$mes_actual_prefix = date('Y-m');
$total_visitas = (int) $pdo->query("SELECT COUNT(*) FROM actas_inspeccion")->fetchColumn();
$total_establecimientos = (int) $pdo->query(
    "SELECT COUNT(DISTINCT LOWER(TRIM(establecimiento))) FROM actas_inspeccion
     WHERE establecimiento IS NOT NULL AND TRIM(establecimiento) <> ''"
)->fetchColumn();
$stmt_mes = $pdo->prepare("SELECT COUNT(*) FROM actas_inspeccion WHERE fecha_inspeccion >= ? AND fecha_inspeccion < ?");
$stmt_mes->execute([
    date('Y-m-01'),
    date('Y-m-01', strtotime('+1 month'))
]);
$visitas_mes = (int) $stmt_mes->fetchColumn();

$query = $pdo->query("SELECT * FROM actas_inspeccion ORDER BY fecha_inspeccion DESC, id DESC");
$registros = $query ? $query->fetchAll(PDO::FETCH_ASSOC) : [];

$modulo_actual = isset($_GET['modulo']) ? $_GET['modulo'] : 'home';

function resolverRutasFormatoPanel(array $row): array {
    $tipo_formato = trim(strtolower((string) ($row['tipo_formato'] ?? $row['formato'] ?? '')));
    $id = (int) ($row['id'] ?? 0);

    $mapa = [
        '092' => ["formatos/form-ft-gsa-092.php?id={$id}", "plantillas/plantilla_acta_092_pdf.php?id={$id}", "Evidencia publicitaria", "bg-info text-dark"],
        '082' => ["formatos/form-ft-gsa-082.php?id={$id}", "plantillas/plantilla_acta_082_pdf.php?id={$id}", "FT-GSA-082", "bg-primary"],
        '029' => ["formatos/form-ft-gsa-029.php?id={$id}", "plantillas/plantilla_acta_rotulado_pdf.php?id={$id}", "FT-GSA-029", "bg-warning text-dark"],
        '091' => ["formatos/form-ft-gsa-091.php?id={$id}", "plantillas/plantilla_acta_091_pdf.php?id={$id}", "FT-GSA-091", "bg-info text-dark"],
        '088' => ["formatos/form-ft-gsa-088.php?id={$id}", "plantillas/plantilla_acta_088_pdf.php?id={$id}", "FT-GSA-088", "bg-warning text-dark"],
        '067' => ["formatos/form-ft-gsa-067.php?id={$id}", "plantillas/plantilla_acta_067_pdf.php?id={$id}", "FT-GSA-067", "bg-success"],
        '044' => ["formatos/form-ft-gsa-044.php?id={$id}", "plantillas/plantilla_acta_044_pdf.php?id={$id}", "FT-GSA-044", "bg-primary"],
        '042' => ["formatos/form-ft-gsa-042.php?id={$id}", "plantillas/plantilla_acta_042_pdf.php?id={$id}", "FT-GSA-042", "bg-warning text-dark"],
        '041' => ["formatos/form-ft-gsa-041.php?id={$id}", "plantillas/plantilla_acta_041_pdf.php?id={$id}", "FT-GSA-041", "bg-primary"],
        '040' => ["formatos/form-ft-gsa-040.php?id={$id}", "plantillas/plantilla_acta_040_pdf.php?id={$id}", "FT-GSA-040", "bg-success"],
        '045' => ["formatos/form-ft-gsa-045.php?id={$id}", "plantillas/plantilla_acta_045_pdf.php?id={$id}", "FT-GSA-045", "bg-danger"],
        '043' => ["formatos/form-ft-gsa-043.php?id={$id}", "plantillas/plantilla_acta_043_pdf.php?id={$id}", "FT-GSA-043", "bg-primary"],
        '039' => ["formatos/form-ft-gsa-039.php?id={$id}", "plantillas/plantilla_acta_039_pdf.php?id={$id}", "FT-GSA-039", "bg-warning text-dark"],
        '038' => ["formatos/form-ft-gsa-038.php?id={$id}", "plantillas/plantilla_acta_038_pdf.php?id={$id}", "FT-GSA-038", "bg-success"],
        '037' => ["formatos/form-ft-gsa-037.php?id={$id}", "plantillas/plantilla_acta_037_pdf.php?id={$id}", "FT-GSA-037", "bg-success"],
        '036' => ["formatos/form-ft-gsa-036.php?id={$id}", "plantillas/plantilla_acta_036_pdf.php?id={$id}", "FT-GSA-036", "bg-warning text-dark"],
        '035' => ["formatos/form-ft-gsa-035.php?id={$id}", "plantillas/plantilla_acta_035_pdf.php?id={$id}", "FT-GSA-035", "bg-danger"],
        '030' => ["formatos/form-ft-gsa-030.php?id={$id}", "plantillas/plantilla_acta_030_pdf.php?id={$id}", "FT-GSA-030", "bg-primary"],
        '027' => ["formatos/form-ft-gsa-027.php?id={$id}", "plantillas/plantilla_acta_027_pdf.php?id={$id}", "FT-GSA-027", "bg-success"],
        '026' => ["formatos/form-ft-gsa-026.php?id={$id}", "plantillas/plantilla_acta_026_pdf.php?id={$id}", "FT-GSA-026", "bg-primary"],
        '025' => ["formatos/form-ft-gsa-025.php?id={$id}", "plantillas/plantilla_acta_025_pdf.php?id={$id}", "FT-GSA-025", "bg-warning text-dark"],
        '024' => ["formatos/form-ft-gsa-024.php?id={$id}", "plantillas/plantilla_acta_destruccion_024_pdf.php?id={$id}", "FT-GSA-024", "bg-danger"],
        '022' => ["formatos/form-ft-gsa-022.php?id={$id}", "plantillas/plantilla_acta_022_pdf.php?id={$id}", "FT-GSA-022", "bg-danger"],
        '020' => ["formatos/form-ft-gsa-020.php?id={$id}", "plantillas/plantilla_acta_020_pdf.php?id={$id}", "FT-GSA-020", "bg-primary"],
        '021' => ["formatos/form-ft-gsa-021.php?id={$id}", "plantillas/plantilla_acta_021_pdf.php?id={$id}", "FT-GSA-021", "bg-primary"],
    ];

    foreach ($mapa as $codigo => $info) {
        if (strpos($tipo_formato, $codigo) !== false) {
            return $info;
        }
    }

    return $mapa['021'];
}

function calcularClaveAnexoServidor(array $row): string {
    $datos = [];
    if (!empty($row['datos_json'])) {
        if (is_string($row['datos_json'])) {
            $dec = json_decode($row['datos_json'], true);
            if (is_array($dec)) $datos = $dec;
        } elseif (is_array($row['datos_json'])) {
            $datos = $row['datos_json'];
        }
    }
    if (!empty($datos['grupo_anexo_clave'])) {
        return (string) $datos['grupo_anexo_clave'];
    }
    $doc = $datos['cc_nit_propietario'] ?? $datos['cedula_propietario'] ?? $datos['documento_propietario']
        ?? $row['cedula_nit'] ?? $datos['numero_documento'] ?? $datos['cedula_nit'] ?? $datos['nit'] ?? '';
    $docLimpio = preg_replace('/[^a-zA-Z0-9]/', '', strtolower((string) $doc));
    if ($docLimpio !== '') {
        return 'doc:' . $docLimpio;
    }
    $nombre = (string) ($datos['razon_social'] ?? $datos['nombre_comercial'] ?? $datos['nombre_entidad']
        ?? $datos['nombre_propietario'] ?? $row['establecimiento'] ?? '');
    $norm = preg_replace('/\s+/', ' ', strtolower(trim(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nombre) ?: $nombre)));
    if ($norm !== '' && !in_array($norm, ['sin nombre', 'establecimiento', 'establecimiento sin nombre'], true)) {
        return 'nombre:' . $norm;
    }
    return $id = 'acta:' . (int) ($row['id'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#143B6E">
    <meta name="description" content="Sistema del Observatorio de Sanidad Municipal">
    <title>Sistema de Sanidad</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="assets/obs-sanidad/OBSSanidad.css">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--bg-main) !important;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text-main);
        }

        #main-app {
            flex: 1 0 auto;
            width: 100%;
            padding: 0 !important;
        }

        .tab-content > .tab-pane:not(.active) {
            display: none !important;
        }

        .tab-content > .tab-pane.active {
            display: block !important;
        }

        .clay-sidebar {
            background: var(--color-primary) !important;
            border-radius: 0 14px 14px 0;
            padding: 20px 16px;
            box-shadow: 4px 0 15px rgba(20, 59, 110, 0.08);
            position: sticky !important;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .main-content-row {
            align-items: flex-start !important;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        :root {
            --color-primary: #143B6E;
            --color-primary-dark: #0D284C;
            --color-accent: #C59B27;
            --bg-main: #F1F5F9;
            --bg-card: #FFFFFF;
            --text-main: #1E293B;
            --text-muted: #64748B;
            --border-color: #E2E8F0;
        }

        .main-app-title {
            color: var(--color-primary) !important;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .user-info-bar {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-left: 5px solid var(--color-accent) !important;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .clay-sidebar .nav {
            flex-grow: 1;
        }

        .clay-sidebar .nav-link {
            border-radius: 8px;
            margin-bottom: 6px;
            color: rgba(255, 255, 255, 0.85) !important;
            font-weight: 500;
            padding: 10px 14px;
            transition: all 0.2s ease;
        }

        .clay-sidebar .nav-link i {
            color: rgba(255, 255, 255, 0.7);
            transition: color 0.2s ease;
        }

        .clay-sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #FFFFFF !important;
        }

        .clay-sidebar .nav-link:hover i {
            color: #FFFFFF;
        }

        .clay-sidebar .nav-link.active {
            background: #FFFFFF !important;
            color: var(--color-primary) !important;
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        .clay-sidebar .nav-link.active i {
            color: var(--color-primary) !important;
        }

        .format-grid-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 18px 16px;
            text-align: center;
            transition: all 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
            height: 100%;
        }

        .format-grid-card:hover {
            transform: translateY(-3px);
            border-color: var(--color-primary);
            box-shadow: 0 6px 15px rgba(20, 59, 110, 0.1);
        }

        .format-grid-card .format-icon {
            font-size: 2rem;
            color: var(--color-primary);
            background: #F1F5F9;
            padding: 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 55px;
        }

        .format-grid-card .format-info {
            text-align: left;
        }

        .format-grid-card .format-title {
            font-weight: 700;
            color: var(--text-main);
            font-size: 1.05rem;
            margin-bottom: 2px;
        }

        .clay-card {
            background: var(--bg-card) !important;
            border-radius: 14px;
            border: 1px solid var(--border-color) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
            padding: 24px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-top: 4px solid var(--color-primary);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02);
        }

        .stat-card.stat-accent {
            border-top-color: var(--color-accent);
        }

        .stat-card .stat-number {
            color: var(--color-primary);
            font-size: 2.2rem;
            font-weight: 800;
        }

        .clay-input, .form-control, .form-select {
            background-color: #F8FAFC !important;
            border: 1px solid #CBD5E1 !important;
            border-radius: 8px !important;
            padding: 10px 14px;
            color: var(--text-main) !important;
        }

        .table {
            color: var(--text-main);
        }

        .table thead {
            background-color: #F8FAFC;
            border-bottom: 2px solid var(--border-color);
        }

        .table th {
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/html-docx-js@0.3.1/dist/html-docx.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="anonymous"></script>
</head>
<body>

    <!-- Pantalla de Login -->
    <div id="login-screen" class="login-bg-container">
        <div class="login-card-clean">
            <div class="login-icon-box">
                <i class="fa-solid fa-clipboard-check"></i>
            </div>
            <div class="text-center mb-4">
                <h2 class="login-app-title">OBS SANIDAD</h2>
                <p class="login-app-subtitle">Aplicativo de Sanidad Municipal</p>
                <p class="login-app-entity">Alcaldía Municipal · El Carmen De Viboral</p>
            </div>
            <form id="login-form-municipal">
                <div class="mb-3 text-start">
                    <label class="form-label login-label"><i class="fa-solid fa-user me-1"></i>Usuario</label>
                    <input type="text" class="form-control login-input-clean" id="login-username" required placeholder="Ingrese su usuario">
                </div>
                <div class="mb-4 text-start">
                    <label class="form-label login-label"><i class="fa-solid fa-lock me-1"></i>Contraseña</label>
                    <input type="password" class="form-control login-input-clean" id="login-password" required placeholder="Ingrese su contraseña">
                </div>
                <div id="login-error" class="alert alert-danger d-none py-2 small border-0 mb-3 text-center"></div>
                <button type="submit" class="btn btn-login-submit w-100">
                    <i class="fa-solid fa-right-to-bracket me-2"></i>Ingresar al Sistema
                </button>
            </form>
        </div>
    </div>

    <!-- Aplicación Principal -->
    <div id="main-app" class="d-none">
        <div class="row g-0 main-content-row">

            <!-- Sidebar -->
            <div class="col-12 col-md-3 col-lg-2 px-0">
                <nav id="sidebar" class="sidebar text-light clay-sidebar">
                    <div class="sidebar-header d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary">
                        <h5 class="m-0 fw-bold text-info">
                            <i class="fa-solid fa-notes-medical me-2"></i>Obs. Sanidad
                        </h5>
                    </div>

                    <div class="sidebar-menu overflow-auto">
                        <ul class="nav flex-column gap-1">
                            <li class="nav-item">
                                <a href="OBSSanidad.php?modulo=home" class="nav-link rounded <?php echo ($modulo_actual == 'home') ? 'active bg-white text-primary' : ''; ?>">
                                    <i class="fa-solid fa-house me-2"></i> Inicio / Panel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="OBSSanidad.php?modulo=formatos" class="nav-link rounded <?php echo ($modulo_actual == 'formatos') ? 'active bg-white text-primary' : ''; ?>">
                                    <i class="fa-solid fa-folder-open me-2"></i> Formatos
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="OBSSanidad.php?modulo=registros" class="nav-link rounded <?php echo ($modulo_actual == 'registros') ? 'active bg-white text-primary' : ''; ?>">
                                    <i class="fa-solid fa-database me-2"></i> Historial Local
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="OBSSanidad.php?modulo=mapa" class="nav-link rounded <?php echo ($modulo_actual == 'mapa') ? 'active bg-white text-primary' : ''; ?>">
                                    <i class="fa-solid fa-map-location-dot me-2"></i> Mapa
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>

            <!-- Contenido Principal -->
            <div class="col-12 col-md-9 col-lg-10 px-4 py-4">

                <!-- Barra de Usuario -->
                <div class="user-info-bar p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <strong><i class="fa-solid fa-user me-2" style="color: var(--color-primary);"></i><span id="current-user-name">Inspector de Sanidad</span></strong>
                        <span class="badge ms-2" style="background-color: var(--color-primary);" id="current-user-role">ADMINISTRADOR</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div id="connection-status" class="badge bg-success px-3 py-2">
                            <i class="fas fa-wifi me-1"></i> Red disponible
                        </div>
                        <span id="sync-count-badge" class="badge bg-secondary">Pendientes: 0</span>
                        <small id="sync-status-text" class="text-danger d-none" role="status" aria-live="polite"></small>
                        <button type="button" class="btn btn-sm btn-danger" id="btn-logout-municipal">
                            <i class="fa-solid fa-sign-out-alt me-1"></i> Salir
                        </button>
                    </div>
                </div>

                <h2 class="text-center mb-4 main-app-title">
                    <i class="fa-solid fa-folder-open me-2"></i>Observatorio de Sanidad Municipal
                </h2>

                <div class="tab-content" id="nav-tabContent">

                    <!-- Panel Principal -->
                    <div class="tab-pane fade <?php echo ($modulo_actual == 'home') ? 'show active' : ''; ?>" id="home" role="tabpanel">
                        <h5 class="fw-bold mb-3" style="color: var(--color-primary);"><i class="fa-solid fa-chart-line me-2"></i>Estadísticas en Tiempo Real</h5>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-sm-4">
                                <div class="stat-card">
                                    <div class="text-muted small fw-bold text-uppercase">Total Formatos Registrados</div>
                                    <div id="total-visitas" class="stat-number" data-server-count="<?= (int)$total_visitas ?>"><?= $total_visitas ?></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="stat-card">
                                    <div class="text-muted small fw-bold text-uppercase">Establecimientos Visitados</div>
                                    <div id="establecimientos-visitados" class="stat-number text-info" data-server-count="<?= (int)$total_establecimientos ?>"><?= $total_establecimientos ?></div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-4">
                                <div class="stat-card stat-accent">
                                    <div class="text-muted small fw-bold text-uppercase">Formatos Este Mes</div>
                                    <div id="visitas-mes" class="stat-number" data-server-count="<?= (int)$visitas_mes ?>" data-server-month="<?= htmlspecialchars($mes_actual_prefix, ENT_QUOTES, 'UTF-8') ?>" style="color: var(--color-accent);"><?= $visitas_mes ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="clay-card">
                            <h5><i class="fa-solid fa-clock-rotate-left me-2"></i>Formatos Guardados</h5>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-seleccionar-todos-formatos"><i class="fa-solid fa-check-double me-1"></i>Seleccionar todos</button>
                                <button type="button" class="btn btn-sm btn-success" id="btn-exportar-reporte-invima" disabled><i class="fa-solid fa-file-excel me-1"></i>Exportar reporte INVIMA a Excel</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="btn-eliminar-formatos-seleccionados" disabled><i class="fa-solid fa-trash me-1"></i>Eliminar seleccionados</button>
                                <span class="small text-muted align-self-center" id="formatos-seleccionados-count">0 seleccionados</span>
                            </div>
                            <div style="max-width: 300px; width: 100%;" class="mb-3">
                                <input type="text" id="filtro-panel-principal" class="form-control form-control-sm clay-input" placeholder="🔍 Buscar por establecimiento, acta...">
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="tabla-inspecciones-locales">
                                    <thead>
                                        <tr>
                                            <th class="text-center">SELECCIONAR</th>
                                            <th>ESTABLECIMIENTO</th>
                                            <th>FORMATO</th>
                                            <th>ACTA / INSPECTOR</th>
                                            <th>FECHA</th>
                                            <th>CALIFICACIÓN</th>
                                            <th class="text-center">ACCIONES</th>
                                        </tr>
                                    </thead>
                                    <tbody id="ultimas-visitas-locales">
                                        <?php if (count($registros) > 0): ?>
                                            <?php foreach ($registros as $row): ?>
                                                <?php
                                                [$url_editar, $url_pdf, $etiqueta_formato, $badge_color] = resolverRutasFormatoPanel($row);
                                                $clave_anexo_fila = calcularClaveAnexoServidor($row);
                                                $registro_anexo_base = [
                                                    'id' => $row['id'] ?? null,
                                                    'tipo_formulario' => $etiqueta_formato,
                                                    'fecha_visita' => $row['fecha_visita'] ?? $row['fecha_inspeccion'] ?? '',
                                                    'entidad_visitada' => $row['establecimiento'] ?? '',
                                                    'cedula_nit' => $row['cedula_nit'] ?? '',
                                                    'tecnico_nombre' => $row['inspector'] ?? '',
                                                    'numero_visita' => $row['acta_numero'] ?? '',
                                                    'datos_json' => $row['datos_json'] ?? [],
                                                    'fuente' => 'acta'
                                                ];
                                                $fecha_mostrar = $row['fecha_visita'] ?? $row['fecha_inspeccion'] ?? '';
                                                ?>
                                                <tr>
                                                    <td class="text-center"><input type="checkbox" class="form-check-input formato-seleccionado" value="acta:<?= (int)$row['id'] ?>" aria-label="Seleccionar formato <?= (int)$row['id'] ?>"></td>
                                                    <td><strong><?= htmlspecialchars((string)($row['establecimiento'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></td>
                                                    <td><span class="badge <?= htmlspecialchars($badge_color, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($etiqueta_formato, ENT_QUOTES, 'UTF-8') ?></span></td>
                                                    <td>Acta N°: <?= htmlspecialchars((string)($row['acta_numero'] ?? ''), ENT_QUOTES, 'UTF-8') ?><br><small class="text-muted">Insp: <?= htmlspecialchars((string)($row['inspector'] ?? ''), ENT_QUOTES, 'UTF-8') ?></small></td>
                                                    <td><?= htmlspecialchars((string)$fecha_mostrar, ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td><span class="badge bg-success"><?= htmlspecialchars((string)($row['calificacion_total'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>%</span></td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-1">
                                                            <a href="<?= htmlspecialchars($url_editar, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-sm btn-outline-warning btn-editar-panel" data-registro-id="<?= (int)$row['id'] ?>" data-fuente="acta" title="Editar"><i class="fa-solid fa-pen-to-square"></i></a>
                                                            <a href="<?= htmlspecialchars($url_pdf, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary btn-exportar-panel" data-registro-id="<?= (int)$row['id'] ?>" data-fuente="acta" title="Exportar PDF"><i class="fa-solid fa-file-pdf"></i></a>
                                                            <button type="button" class="btn btn-sm btn-outline-success btn-abrir-anexo" data-anexo-clave="<?= htmlspecialchars($clave_anexo_fila, ENT_QUOTES, 'UTF-8') ?>" data-establecimiento-nombre="<?= htmlspecialchars((string)($row['establecimiento'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" data-anexo-registro="<?= htmlspecialchars(json_encode($registro_anexo_base, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?: '{}', ENT_QUOTES, 'UTF-8') ?>" title="Abrir anexos del establecimiento"><i class="fa-solid fa-paperclip"></i> Anexo</button>
                                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarActa(<?= (int)$row['id'] ?>)" title="Eliminar"><i class="fa-solid fa-trash"></i></button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="7" class="text-center text-muted">No hay formatos guardados en la base de datos.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Módulo de Formatos -->
                    <div class="tab-pane fade <?php echo ($modulo_actual == 'formatos') ? 'show active' : ''; ?>" id="formatos" role="tabpanel">
                        <div class="clay-card">
                            <h5 class="fw-bold mb-4" style="color: var(--color-primary);"><i class="fa-solid fa-folder-tree me-2"></i>Formatos Disponibles para Diligenciar</h5>
                            <div class="row g-3">
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-020.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-truck-fast"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-020</div>
                                            <span class="small text-muted">Vehículos transportadores de alimentos</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-026.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-vial"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-026</div>
                                            <span class="small text-muted">Acta de toma de muestra para ETS</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-037.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-warehouse"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-037</div>
                                            <span class="small text-muted">Almacenamiento de alimentos y bebidas</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-040.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-store"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-040</div>
                                            <span class="small text-muted">Plazas de mercado y centrales de abastos</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-041.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-utensils"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-041</div>
                                            <span class="small text-muted">Ensamble de menú o refrigerio</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-042.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-042</div>
                                            <span class="small text-muted">Diagnóstico de expendios de carne · Decreto 1500</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-021.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-shield"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-021</div>
                                            <span class="small text-muted">Establecimientos de Preparación de Alimentos</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-022.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-store"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-022</div>
                                            <span class="small text-muted">Acta de Aplicación de Medida Sanitaria</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-025.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-025</div>
                                            <span class="small text-muted">Anexo de Desnaturalización</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-027.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-027</div>
                                            <span class="small text-muted">Acta de Levantamiento de Medida Sanitaria</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-030.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-030</div>
                                            <span class="small text-muted">Acta de Inspección Sanitaria - Carne y Derivados</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-035.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-035</div>
                                            <span class="small text-muted">Acta de Inspección Sanitaria - Expendios de Carnes</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-036.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-036</div>
                                            <span class="small text-muted">Expendios de Alimentos y Bebidas</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-038.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-038</div>
                                            <span class="small text-muted">Ventas de Alimentos y Bebidas en la Vía Pública</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-039.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-039</div>
                                            <span class="small text-muted">Expendios de Bebidas Alcohólicas</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-043.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-043</div>
                                            <span class="small text-muted">Vehículos Transportadores de Carne y/o Productos Cárnicos Comestibles</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-045.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-045</div>
                                            <span class="small text-muted">Acta de Visita otros Establecimientos Abierto o no al Público</span>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-12 col-md-6 col-lg-4">
                                    <a href="formatos/form-ft-gsa-088.php" class="format-grid-card">
                                        <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                        <div class="format-info">
                                            <div class="format-title">FT-GSA-088</div>
                                            <span class="small text-muted">Sujetos o Establecimientos con Actividades de Almacenamiento, Expendio, Preparación y Consumo de Alimentos y Bebidas</span>
                                        </div>
                                    </a>
                                </div>
                                <?php
                                $formatos_adicionales = [
                                    ['024', 'Anexo de destrucción de productos', 'form-ft-gsa-024.php', 'FT-GSA-024'],
                                    ['029', 'Verificación de rotulado · Anexo acta de visita', 'form-ft-gsa-029.php', 'FT-GSA-029'],
                                    ['044', 'Visita a hoteles, moteles, residencias y hospedajes', 'form-ft-gsa-044.php', 'FT-GSA-044'],
                                    ['067', 'Acta de visita de saneamiento', 'form-ft-gsa-067.php', 'FT-GSA-067'],
                                    ['082', 'Inscripción sanitaria · Establecimientos', 'form-ft-gsa-082.php?tipo=establecimiento', 'FT-GSA-082'],
                                    ['082', 'Inscripción sanitaria · Vehículos transportadores de alimentos y bebidas', 'form-ft-gsa-082.php?tipo=vehiculo', 'FT-GSA-082'],
                                    ['091', 'Verificación de etiquetado nutricional y frontal', 'form-ft-gsa-091.php', 'FT-GSA-091'],
                                    ['092', 'Acta de toma de evidencia de publicidad · código interno', 'form-ft-gsa-092.php', 'Evidencia publicitaria'],
                                ];
                                foreach ($formatos_adicionales as [$codigo, $nombre, $archivo, $etiqueta]):
                                ?>
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <a href="formatos/<?= htmlspecialchars($archivo, ENT_QUOTES, 'UTF-8') ?>" class="format-grid-card" data-format-code="<?= htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8') ?>">
                                            <div class="format-icon"><i class="fa-solid fa-file-lines"></i></div>
                                            <div class="format-info">
                                                <div class="format-title"><?= htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') ?></div>
                                                <span class="small text-muted"><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></span>
                                            </div>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                                <script>
                                    (() => {
                                        const grid = document.querySelector('#formatos .row.g-3');
                                        if (!grid) return;
                                        const cards = Array.from(grid.children).filter(card => card.querySelector('.format-grid-card'));
                                        cards.sort((a, b) => {
                                            const getCode = card => Number(card.querySelector('.format-title')?.textContent.match(/\d{3}/)?.[0] || card.querySelector('[data-format-code]')?.dataset.formatCode || 0);
                                            return getCode(a) - getCode(b);
                                        });
                                        cards.forEach(card => grid.appendChild(card));
                                    })();
                                </script>
                            </div>
                        </div>
                    </div>

                    <!-- Módulo de Anexos -->
                    <div class="tab-pane fade" id="anexos" role="tabpanel">
                        <div class="clay-card">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: var(--color-primary);"><i class="fa-solid fa-paperclip me-2"></i>Anexos del establecimiento</h5>
                                    <div id="anexo-establecimiento-titulo" class="text-muted">Seleccione un establecimiento desde las acciones del panel principal.</div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" id="btn-anexo-formatos-diligenciados" class="btn btn-outline-primary btn-sm" disabled>
                                        <i class="fa-solid fa-folder-open me-1"></i>Formatos diligenciados
                                    </button>
                                    <a href="OBSSanidad.php?modulo=home" class="btn btn-outline-secondary btn-sm">Volver al panel</a>
                                </div>
                            </div>
                            <div id="anexo-formatos-disponibles">
                                <p class="text-muted">Seleccione un establecimiento para consultar sus anexos y diligenciar un nuevo formato.</p>
                            </div>
                            <div id="anexo-formatos-guardados" class="d-none">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="fw-bold mb-0">Formatos diligenciados para este establecimiento</h6>
                                    <div class="d-flex gap-2">
                                        <button type="button" id="btn-exportar-todos-anexo" class="btn btn-sm btn-outline-primary">
                                            <i class="fa-solid fa-file-export me-1"></i>Exportar todos los formatos
                                        </button>
                                        <button type="button" id="btn-volver-anexo-formatos" class="btn btn-sm btn-outline-secondary">Formatos disponibles</button>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle">
                                        <thead><tr><th>Formato</th><th>Fecha</th><th>Acta</th><th>Responsable</th><th>Estado</th><th>Acciones</th></tr></thead>
                                        <tbody id="anexo-registros-tbody"><tr><td colspan="6" class="text-center text-muted">Seleccione un establecimiento.</td></tr></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historial Local -->
                    <div class="tab-pane fade <?php echo ($modulo_actual == 'registros') ? 'show active' : ''; ?>" id="registros" role="tabpanel">
                        <div class="clay-card">
                            <h5 class="fw-bold mb-3" style="color: var(--color-primary);"><i class="fa-solid fa-database me-2"></i>Historial de Formatos Diligenciados</h5>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-seleccionar-todos-historial"><i class="fa-solid fa-check-double me-1"></i>Seleccionar todos</button>
                                <button type="button" class="btn btn-sm btn-success" id="btn-exportar-historial-invima" disabled><i class="fa-solid fa-file-excel me-1"></i>Exportar seleccionados a Excel</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="btn-eliminar-historial-seleccionados" disabled><i class="fa-solid fa-trash me-1"></i>Eliminar seleccionados</button>
                                <span class="small text-muted align-self-center" id="historial-seleccionados-count">0 seleccionados</span>
                            </div>
                            <div style="max-width: 320px; width: 100%;" class="mb-3">
                                <input type="text" id="filtro-historial-local" class="form-control form-control-sm clay-input" placeholder="🔍 Filtrar registros guardados...">
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th class="text-center"><input type="checkbox" class="form-check-input" id="seleccionar-todos-checkbox-historial" aria-label="Seleccionar todos los formatos del historial"></th>
                                            <th>Establecimiento</th>
                                            <th>Formato</th>
                                            <th>N° Acta</th>
                                            <th>Fecha</th>
                                            <th>Calificación</th>
                                            <th>Estado</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabla-registros-contenedor">
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Cargando formatos guardados en este dispositivo...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Mapa Geo-referenciado -->
                    <div class="tab-pane fade <?php echo ($modulo_actual == 'mapa') ? 'show active' : ''; ?>" id="mapa" role="tabpanel">
                        <div class="clay-card">
                            <h5 class="fw-bold mb-3" style="color: var(--color-primary);"><i class="fa-solid fa-map-location-dot me-2"></i>Geo-Mapa de Inspecciones</h5>
                            <div id="mapa-georeferenciado" style="height: 450px; width: 100%; border-radius: 12px;" class="border"></div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/obs-sanidad/OBSSanidad.auth.js?v=<?= filemtime(__DIR__ . '/assets/obs-sanidad/OBSSanidad.auth.js') ?>"></script>
    <script src="assets/obs-sanidad/OBSSanidad.core.js"></script>
    <script src="assets/obs-sanidad/OBSSanidad.forms.js?v=<?= filemtime(__DIR__ . '/assets/obs-sanidad/OBSSanidad.forms.js') ?>"></script>
    <script src="assets/obs-sanidad/OBSSanidad.exports.js?v=<?= filemtime(__DIR__ . '/assets/obs-sanidad/OBSSanidad.exports.js') ?>"></script>
    <script src="assets/obs-sanidad/OBSSanidad.utils.js"></script>
    <script src="assets/obs-sanidad/OBSSanidad.camera.js"></script>
    <script src="app-offline.js?v=<?= filemtime(__DIR__ . '/app-offline.js') ?>"></script>

    <div class="text-end pe-3 py-2 text-muted" style="font-size: 0.75rem;">© By RV</div>

    <script>
    async function eliminarActa(id) {
        if (!confirm('¿Está seguro de eliminar este registro del panel? Esta acción no se puede deshacer.')) {
            return;
        }
        try {
            const res = await fetch('guardar_inspeccion_unificado.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ accion: 'eliminar', id: id })
            });
            const data = await res.json();
            if (data.success) {
                if (typeof cargarDashboard === 'function') {
                    await cargarDashboard();
                } else {
                    location.reload();
                }
            } else {
                alert('Error al eliminar: ' + (data.error || 'No se pudo eliminar el registro.'));
            }
        } catch (e) {
            alert('Error de red al eliminar.');
        }
    }
    </script>
</body>
</html>