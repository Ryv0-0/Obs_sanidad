
<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config.php';

$user = current_user();
$pageTitle = 'Actas y formatos';
$anexoContexto = null;
$anexoDeId = (int)($_GET['anexo_de'] ?? 0);
$establecimientoContextoId = (int)($_GET['establecimiento_id'] ?? 0);

if ($anexoDeId > 0 || $establecimientoContextoId > 0) {
    if ($anexoDeId > 0) {
        $stmtAnexo = db()->prepare(
            'SELECT id, establecimiento_id, establecimiento
             FROM actas_inspeccion WHERE id = :id'
        );
        $stmtAnexo->execute(['id' => $anexoDeId]);
        $registroAnexo = $stmtAnexo->fetch();
        if ($registroAnexo) {
            $establecimientoContextoId = $establecimientoContextoId > 0
                ? $establecimientoContextoId
                : (int)($registroAnexo['establecimiento_id'] ?? 0);
            $anexoContexto = [
                'id' => (int)$registroAnexo['id'],
                'nombre' => (string)$registroAnexo['establecimiento'],
            ];
        } else {
            $anexoDeId = 0;
        }
    }

    if ($establecimientoContextoId > 0) {
        $stmtEstablecimiento = db()->prepare(
            'SELECT id, razon_social, nombre_comercial
             FROM establecimientos WHERE id = :id'
        );
        $stmtEstablecimiento->execute(['id' => $establecimientoContextoId]);
        $establecimientoContexto = $stmtEstablecimiento->fetch();
        if ($establecimientoContexto) {
            $anexoContexto = [
                'id' => $anexoDeId,
                'establecimiento_id' => (int)$establecimientoContexto['id'],
                'nombre' => (string)($establecimientoContexto['nombre_comercial']
                    ?: $establecimientoContexto['razon_social']),
            ];
        }
    }
}

if ($anexoContexto) {
    $_SESSION['formato_anexo_contexto'] = [
        'acta_id' => (int)$anexoContexto['id'],
        'establecimiento_id' => (int)($anexoContexto['establecimiento_id'] ?? $establecimientoContextoId),
        'establecimiento' => (string)$anexoContexto['nombre'],
        'tipo' => $anexoDeId > 0 ? 'formato' : 'establecimiento',
        'creado_en' => time(),
    ];
} else {
    unset($_SESSION['formato_anexo_contexto']);
}

/*
|--------------------------------------------------------------------------
| Catálogo oficial de formatos sanitarios
|--------------------------------------------------------------------------
| Se conservan los códigos, nombres, descripciones y categorías.
| Cada formato abre su formulario PHP original.
*/

$formatos = [
    ['codigo'=>'020','nombre'=>'Inspección sanitaria de vehículos transportadores de alimentos','descripcion'=>'Evaluación de las condiciones sanitarias de los vehículos que transportan alimentos.','icono'=>'truck','categoria'=>'Transporte'],
    ['codigo'=>'021','nombre'=>'Inspección sanitaria de establecimientos de alimentos','descripcion'=>'Verificación de las condiciones higiénico-sanitarias de establecimientos de alimentos.','icono'=>'store','categoria'=>'Establecimientos'],
    ['codigo'=>'022','nombre'=>'Acta de toma de muestras de alimentos','descripcion'=>'Registro de toma de muestras para control y vigilancia sanitaria.','icono'=>'flask','categoria'=>'Muestreo'],
    ['codigo'=>'024','nombre'=>'Acta de destrucción de productos','descripcion'=>'Documentación de la destrucción de productos objeto de medida sanitaria.','icono'=>'trash','categoria'=>'Medidas sanitarias'],
    ['codigo'=>'025','nombre'=>'Acta de decomiso de productos','descripcion'=>'Registro del decomiso de productos por incumplimiento sanitario.','icono'=>'shield','categoria'=>'Medidas sanitarias'],
    ['codigo'=>'026','nombre'=>'Acta de envío de muestras para análisis','descripcion'=>'Registro y trazabilidad del envío de muestras al laboratorio.','icono'=>'test','categoria'=>'Muestreo'],
    ['codigo'=>'027','nombre'=>'Inspección sanitaria de almacenamiento de alimentos','descripcion'=>'Evaluación de las condiciones de almacenamiento y conservación de alimentos.','icono'=>'warehouse','categoria'=>'Alimentos'],
    ['codigo'=>'029','nombre'=>'Verificación de rotulado','descripcion'=>'Revisión de la información y requisitos sanitarios del rotulado.','icono'=>'tag','categoria'=>'Etiquetado'],
    ['codigo'=>'030','nombre'=>'Inspección sanitaria de establecimientos','descripcion'=>'Verificación general de las condiciones sanitarias del establecimiento.','icono'=>'clipboard','categoria'=>'Establecimientos'],
    ['codigo'=>'035','nombre'=>'Inspección sanitaria de establecimientos','descripcion'=>'Registro de evaluación sanitaria según el formato oficial correspondiente.','icono'=>'building','categoria'=>'Establecimientos'],
    ['codigo'=>'036','nombre'=>'Inspección de expendio de alimentos y bebidas','descripcion'=>'Evaluación de las condiciones sanitarias en expendios de alimentos y bebidas.','icono'=>'utensils','categoria'=>'Alimentos'],
    ['codigo'=>'037','nombre'=>'Inspección de almacenamiento de alimentos','descripcion'=>'Verificación sanitaria de áreas, equipos y prácticas de almacenamiento.','icono'=>'warehouse','categoria'=>'Alimentos'],
    ['codigo'=>'038','nombre'=>'Inspección de vendedores ambulantes de alimentos','descripcion'=>'Control de las condiciones sanitarias de venta ambulante de alimentos.','icono'=>'cart','categoria'=>'Alimentos'],
    ['codigo'=>'039','nombre'=>'Inspección de expendios de bebidas alcohólicas','descripcion'=>'Verificación de condiciones sanitarias en expendios de bebidas alcohólicas.','icono'=>'glass','categoria'=>'Establecimientos'],
    ['codigo'=>'040','nombre'=>'Inspección de plazas de mercado y centrales de abasto','descripcion'=>'Evaluación sanitaria de plazas de mercado y centrales de abastecimiento.','icono'=>'market','categoria'=>'Establecimientos'],
    ['codigo'=>'041','nombre'=>'Inspección de preparación de alimentos','descripcion'=>'Revisión de prácticas higiénicas y condiciones de preparación de alimentos.','icono'=>'chef','categoria'=>'Alimentos'],
    ['codigo'=>'042','nombre'=>'Inspección de expendio de carnes y productos cárnicos','descripcion'=>'Verificación sanitaria de establecimientos que comercializan carnes.','icono'=>'meat','categoria'=>'Alimentos'],
    ['codigo'=>'043','nombre'=>'Inspección de vehículos transportadores de carne','descripcion'=>'Evaluación sanitaria de vehículos destinados al transporte de productos cárnicos.','icono'=>'truck','categoria'=>'Transporte'],
    ['codigo'=>'044','nombre'=>'Inspección de hoteles, moteles, residencias y hospedajes','descripcion'=>'Evaluación de condiciones higiénico-sanitarias en establecimientos de alojamiento.','icono'=>'hotel','categoria'=>'Alojamiento'],
    ['codigo'=>'045','nombre'=>'Inspección de otros establecimientos','descripcion'=>'Formato para visitas de inspección sanitaria a otros tipos de establecimientos.','icono'=>'clipboard','categoria'=>'Establecimientos'],
    ['codigo'=>'067','nombre'=>'Acta de visita sanitaria','descripcion'=>'Registro de la visita, participantes, actividades y compromisos sanitarios.','icono'=>'file','categoria'=>'Visitas'],
    ['codigo'=>'082','nombre'=>'Inscripción de establecimientos y vehículos','descripcion'=>'Registro de establecimientos y vehículos sujetos a vigilancia sanitaria.','icono'=>'register','categoria'=>'Registros'],
    ['codigo'=>'088','nombre'=>'Inscripción sanitaria de establecimientos','descripcion'=>'Formulario de inscripción sanitaria de establecimientos.','icono'=>'building','categoria'=>'Registros'],
    ['codigo'=>'091','nombre'=>'Verificación de etiquetado nutricional y frontal','descripcion'=>'Revisión de información nutricional y etiquetado frontal de alimentos.','icono'=>'nutrition','categoria'=>'Etiquetado'],
    ['codigo'=>'092','nombre'=>'Acta de toma de evidencia de publicidad','descripcion'=>'Registro de evidencias relacionadas con publicidad de productos.','icono'=>'camera','categoria'=>'Vigilancia'],
];

/*
|--------------------------------------------------------------------------
| Iconos SVG propios
|--------------------------------------------------------------------------
*/

function iconoSanidad(string $tipo): string
{
    $paths = [
        'truck' => '<path d="M3 7h11v11H3z"/><path d="M14 11h4l3 3v4h-7z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/>',
        'store' => '<path d="M4 10h16v11H4z"/><path d="M3 10l2-6h14l2 6"/><path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M9 21v-6h6v6"/>',
        'flask' => '<path d="M9 3h6"/><path d="M10 3v7l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/><path d="M8 16h8"/>',
        'trash' => '<path d="M4 7h16"/><path d="M10 11v6M14 11v6"/><path d="M6 7l1 14h10l1-14"/><path d="M9 7V4h6v3"/>',
        'shield' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/>',
        'test' => '<path d="M9 3h6M10 3v7l-4 8a2 2 0 0 0 2 3h8a2 2 0 0 0 2-3l-4-8V3"/><path d="M8 15h8"/>',
        'warehouse' => '<path d="m3 10 9-7 9 7v11H3z"/><path d="M7 21v-7h10v7M7 10h10"/>',
        'tag' => '<path d="M20 13 13 20 3 10V4h6z"/><circle cx="7.5" cy="8" r="1"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M8 10h8M8 14h8M8 18h5"/>',
        'building' => '<path d="M4 21V4l8-2 8 2v17"/><path d="M9 21v-5h6v5M8 8h2M14 8h2M8 12h2M14 12h2"/>',
        'utensils' => '<path d="M7 3v7M4 3v5a3 3 0 0 0 6 0V3M7 11v10"/><path d="M17 3c-2 3-2 7 0 9v9M17 3v9h3V3"/>',
        'cart' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h2l3 13h12l3-9H5"/>',
        'glass' => '<path d="M5 3h14l-2 10a5 5 0 0 1-10 0z"/><path d="M12 18v4M8 22h8"/>',
        'market' => '<path d="M3 10h18l-2-6H5z"/><path d="M5 10v11h14V10"/><path d="M9 21v-6h6v6M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>',
        'chef' => '<path d="M6 11a4 4 0 1 1 1-8 5 5 0 0 1 10 0 4 4 0 1 1 1 8z"/><path d="M6 11v10h12V11M9 15h6"/>',
        'meat' => '<path d="M4 13c2-5 8-9 13-7 4 2 4 7 1 10-3 4-10 6-14 2-2-1-2-3 0-5z"/><circle cx="15" cy="11" r="2"/>',
        'hotel' => '<path d="M4 21V5h16v16M4 13h16M8 9h2M14 9h2M8 17h2M14 17h2"/>',
        'file' => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h7"/>',
        'register' => '<path d="M4 4h16v17H4z"/><path d="M8 8h8M8 12h8M8 16h5"/><path d="M8 2v4M16 2v4"/>',
        'nutrition' => '<path d="M12 21c-5-3-8-7-7-12 1-4 6-5 7-1 1-4 6-3 7 1 1 5-2 9-7 12z"/><path d="M12 8v10"/>',
        'camera' => '<path d="M3 8h4l2-3h6l2 3h4v12H3z"/><circle cx="12" cy="14" r="4"/>',
    ];

    $contenido = $paths[$tipo] ?? $paths['clipboard'];

    return '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $contenido . '</svg>';
}

/*
|--------------------------------------------------------------------------
| Comprobar disponibilidad de los formularios
|--------------------------------------------------------------------------
*/

$disponibles = 0;
$pendientes = 0;

foreach ($formatos as &$formato) {
    $archivo = __DIR__ . '/../formatos/form-ft-gsa-' . $formato['codigo'] . '.php';
    $formato['disponible'] = is_file($archivo);
    $formato['ruta'] = '../formatos/form-ft-gsa-' . $formato['codigo'] . '.php';
    if ($anexoContexto) {
        $formato['ruta'] .= '?' . http_build_query([
            'anexo_de' => $anexoContexto['id'],
            'establecimiento_id' => $anexoContexto['establecimiento_id'] ?? $establecimientoContextoId,
            'establecimiento' => $anexoContexto['nombre'],
        ]);
    }

    if ($formato['disponible']) {
        $disponibles++;
    } else {
        $pendientes++;
    }
}
unset($formato);
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173b63">
    <title><?= e($pageTitle) ?> | OBS SANIDAD</title>
    <link rel="stylesheet" href="../assets/css/app.css">
</head>
<body class="app-page">

<header class="topbar">
    <a class="top-brand" href="../dashboard.php">
        <span class="mini-shield">✚</span>
        <span>OBS <b>SANIDAD</b></span>
    </a>


    <div class="user-area">
        <span><?= e($user['nombre']) ?></span>
        <span class="role-pill"><?= e(ucfirst($user['rol'])) ?></span>
        <a href="../logout.php" class="logout-link">Cerrar sesión</a>
    </div>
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

        <section class="catalogo-formatos">

            <div class="catalogo-top">
                <div>
                    <span class="catalogo-eyebrow">SECRETARÍA DE SALUD</span>
                    <h2>Actas y formatos</h2>
                    <p>Selecciona el formato sanitario que necesitas diligenciar.</p>
                </div>

                <a class="catalogo-back" href="../dashboard.php">
                    <span aria-hidden="true">←</span> Volver al inicio
                </a>
            </div>

            <div class="catalogo-resumen">
                <div class="catalogo-resumen-icon">
                    <?= iconoSanidad('clipboard') ?>
                </div>

                <?php if ($anexoContexto): ?>
                    <div class="alert alert-info" role="status">
                        Estás anexando otro formato para <strong><?= e($anexoContexto['nombre']) ?></strong>.
                        El formulario seleccionado conservará la referencia al establecimiento.
                    </div>
                <?php endif; ?>
                <div>
                    <strong><?= count($formatos) ?> formatos oficiales</strong>
                    <span><?= $disponibles ?> disponibles para abrir · <?= $pendientes ?> pendientes de archivo</span>
                </div>
            </div>

            <div class="catalogo-seccion-titulo">
                <div>
                    <h3>Catálogo de formatos</h3>
                    <p>Organizados por código FT-GSA, en orden numérico.</p>
                </div>
                <a href="anexos_registrados.php" class="catalogo-historial-link">
                    Anexos registrados →
                </a>
            </div>

            <div class="formatos-grid">
                <?php foreach ($formatos as $formato): ?>

                    <?php if ($formato['disponible']): ?>
                        <a class="formato-card" href="<?= e($formato['ruta']) ?>">
                    <?php else: ?>
                        <article class="formato-card formato-pendiente">
                    <?php endif; ?>

                        <div class="formato-card-top">
                            <div class="formato-icono">
                                <?= iconoSanidad($formato['icono']) ?>
                            </div>
                            <span class="formato-codigo">FT-GSA-<?= e($formato['codigo']) ?></span>
                        </div>

                        <span class="formato-categoria"><?= e($formato['categoria']) ?></span>

                        <h4><?= e($formato['nombre']) ?></h4>

                        <p><?= e($formato['descripcion']) ?></p>

                        <div class="formato-card-footer">
                            <?php if ($formato['disponible']): ?>
                                <span class="formato-accion">Diligenciar formato</span>
                                <span class="formato-flecha" aria-hidden="true">↗</span>
                            <?php else: ?>
                                <span class="formato-no-disponible">Archivo no encontrado</span>
                            <?php endif; ?>
                        </div>

                    <?php if ($formato['disponible']): ?>
                        </a>
                    <?php else: ?>
                        </article>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>

            <div class="catalogo-nota">
                <span aria-hidden="true">ⓘ</span>
                Los formatos conservan sus formularios originales. Los archivos que falten se marcarán como pendientes de revisión.
            </div>

        </section>

    </main>
</div>

<script src="../assets/js/app.js"></script>
</body>
</html>
