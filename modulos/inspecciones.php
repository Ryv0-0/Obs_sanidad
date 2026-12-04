<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config.php';

$user = current_user();
$pageTitle = 'Inspecciones sanitarias';

/*
|--------------------------------------------------------------------------
| Catálogo de inspecciones sanitarias
|--------------------------------------------------------------------------
| Los formularios originales se mantienen en la carpeta formatos.
*/

$formatos = [
    ['codigo'=>'020','nombre'=>'Inspección sanitaria de vehículos transportadores de alimentos','categoria'=>'Transporte','icono'=>'truck'],
    ['codigo'=>'021','nombre'=>'Inspección sanitaria de establecimientos de alimentos','categoria'=>'Establecimientos','icono'=>'store'],
    ['codigo'=>'022','nombre'=>'Acta de toma de muestras de alimentos','categoria'=>'Muestreo','icono'=>'flask'],
    ['codigo'=>'024','nombre'=>'Acta de destrucción de productos','categoria'=>'Medidas sanitarias','icono'=>'trash'],
    ['codigo'=>'025','nombre'=>'Acta de decomiso de productos','categoria'=>'Medidas sanitarias','icono'=>'shield'],
    ['codigo'=>'026','nombre'=>'Acta de envío de muestras para análisis','categoria'=>'Muestreo','icono'=>'test'],
    ['codigo'=>'027','nombre'=>'Inspección sanitaria de almacenamiento de alimentos','categoria'=>'Alimentos','icono'=>'warehouse'],
    ['codigo'=>'029','nombre'=>'Verificación de rotulado','categoria'=>'Etiquetado','icono'=>'tag'],
    ['codigo'=>'030','nombre'=>'Inspección sanitaria de establecimientos','categoria'=>'Establecimientos','icono'=>'clipboard'],
    ['codigo'=>'035','nombre'=>'Inspección sanitaria de establecimientos','categoria'=>'Establecimientos','icono'=>'building'],
    ['codigo'=>'036','nombre'=>'Inspección de expendio de alimentos y bebidas','categoria'=>'Alimentos','icono'=>'utensils'],
    ['codigo'=>'037','nombre'=>'Inspección de almacenamiento de alimentos','categoria'=>'Alimentos','icono'=>'warehouse'],
    ['codigo'=>'038','nombre'=>'Inspección de vendedores ambulantes de alimentos','categoria'=>'Alimentos','icono'=>'cart'],
    ['codigo'=>'039','nombre'=>'Inspección de expendios de bebidas alcohólicas','categoria'=>'Establecimientos','icono'=>'glass'],
    ['codigo'=>'040','nombre'=>'Inspección de plazas de mercado y centrales de abasto','categoria'=>'Establecimientos','icono'=>'market'],
    ['codigo'=>'041','nombre'=>'Inspección de preparación de alimentos','categoria'=>'Alimentos','icono'=>'chef'],
    ['codigo'=>'042','nombre'=>'Inspección de expendio de carnes y productos cárnicos','categoria'=>'Alimentos','icono'=>'meat'],
    ['codigo'=>'043','nombre'=>'Inspección de vehículos transportadores de carne','categoria'=>'Transporte','icono'=>'truck'],
    ['codigo'=>'044','nombre'=>'Inspección de hoteles, moteles, residencias y hospedajes','categoria'=>'Alojamiento','icono'=>'hotel'],
    ['codigo'=>'045','nombre'=>'Inspección de otros establecimientos','categoria'=>'Establecimientos','icono'=>'clipboard'],
    ['codigo'=>'067','nombre'=>'Acta de visita sanitaria','categoria'=>'Visitas','icono'=>'file'],
    ['codigo'=>'082','nombre'=>'Inscripción de establecimientos y vehículos','categoria'=>'Registros','icono'=>'register'],
    ['codigo'=>'088','nombre'=>'Inscripción sanitaria de establecimientos','categoria'=>'Registros','icono'=>'building'],
    ['codigo'=>'091','nombre'=>'Verificación de etiquetado nutricional y frontal','categoria'=>'Etiquetado','icono'=>'nutrition'],
    ['codigo'=>'092','nombre'=>'Acta de toma de evidencia de publicidad','categoria'=>'Vigilancia','icono'=>'camera'],
];

/*
|--------------------------------------------------------------------------
| Iconos SVG institucionales
|--------------------------------------------------------------------------
*/

function iconoInspeccion(string $tipo): string
{
    $paths = [
        'truck' => '<path d="M3 7h11v11H3z"/><path d="M14 11h4l3 3v4h-7z"/><circle cx="7.5" cy="18.5" r="1.5"/><circle cx="17.5" cy="18.5" r="1.5"/>',
        'store' => '<path d="M4 10h16v11H4z"/><path d="M3 10l2-6h14l2 6"/><path d="M3 10a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/>',
        'flask' => '<path d="M9 3h6M10 3v7l-5 9a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-9V3"/><path d="M8 16h8"/>',
        'trash' => '<path d="M4 7h16M10 11v6M14 11v6M6 7l1 14h10l1-14M9 7V4h6v3"/>',
        'shield' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/>',
        'test' => '<path d="M9 3h6M10 3v7l-4 8a2 2 0 0 0 2 3h8a2 2 0 0 0 2-3l-4-8V3"/>',
        'warehouse' => '<path d="m3 10 9-7 9 7v11H3z"/><path d="M7 21v-7h10v7"/>',
        'tag' => '<path d="M20 13 13 20 3 10V4h6z"/><circle cx="7.5" cy="8" r="1"/>',
        'clipboard' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V2h6v2M8 10h8M8 14h8M8 18h5"/>',
        'building' => '<path d="M4 21V4l8-2 8 2v17"/><path d="M9 21v-5h6v5M8 8h2M14 8h2M8 12h2M14 12h2"/>',
        'utensils' => '<path d="M7 3v7M4 3v5a3 3 0 0 0 6 0V3M7 11v10M17 3c-2 3-2 7 0 9v9M17 3v9h3V3"/>',
        'cart' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h2l3 13h12l3-9H5"/>',
        'glass' => '<path d="M5 3h14l-2 10a5 5 0 0 1-10 0z"/><path d="M12 18v4M8 22h8"/>',
        'market' => '<path d="M3 10h18l-2-6H5zM5 10v11h14V10M9 21v-6h6v6"/>',
        'chef' => '<path d="M6 11a4 4 0 1 1 1-8 5 5 0 0 1 10 0 4 4 0 1 1 1 8zM6 11v10h12V11"/>',
        'meat' => '<path d="M4 13c2-5 8-9 13-7 4 2 4 7 1 10-3 4-10 6-14 2-2-1-2-3 0-5z"/><circle cx="15" cy="11" r="2"/>',
        'hotel' => '<path d="M4 21V5h16v16M4 13h16M8 9h2M14 9h2M8 17h2M14 17h2"/>',
        'file' => '<path d="M6 3h9l4 4v14H6z"/><path d="M14 3v5h5M9 13h7M9 17h7"/>',
        'register' => '<path d="M4 4h16v17H4zM8 8h8M8 12h8M8 16h5M8 2v4M16 2v4"/>',
        'nutrition' => '<path d="M12 21c-5-3-8-7-7-12 1-4 6-5 7-1 1-4 6-3 7 1 1 5-2 9-7 12zM12 8v10"/>',
        'camera' => '<path d="M3 8h4l2-3h6l2 3h4v12H3z"/><circle cx="12" cy="14" r="4"/>',
    ];

    $contenido = $paths[$tipo] ?? $paths['clipboard'];

    return '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $contenido . '</svg>';
}

/*
|--------------------------------------------------------------------------
| Verificar disponibilidad de cada formulario original
|--------------------------------------------------------------------------
*/

$disponibles = 0;
$pendientes = 0;

foreach ($formatos as &$formato) {
    $archivo = __DIR__ . '/../formatos/form-ft-gsa-' . $formato['codigo'] . '.php';
    $formato['disponible'] = is_file($archivo);
    $formato['ruta'] = '/formatos/form-ft-gsa-' . $formato['codigo'] . '.php';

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
        <a class="nav-link active" href="inspecciones.php">▤ <span>Inspecciones</span></a>
        <a class="nav-link" href="actas.php">▧ <span>Actas y formatos</span></a>
        <a class="nav-link" href="establecimientos.php">⌂ <span>Establecimientos</span></a>
        <a class="nav-link" href="mapa.php">⌖ <span>Mapa geográfico</span></a>

        <?php if ($user['rol'] === 'admin'): ?>
            <p class="side-caption side-caption-spaced">ADMINISTRACIÓN</p>
            <a class="nav-link" href="usuarios.php">♙ <span>Usuarios</span></a>
        <?php endif; ?>
    </aside>

    <main class="main-content">

        <section class="catalogo-formatos inspecciones-modulo">

            <div class="catalogo-top">
                <div>
                    <span class="catalogo-eyebrow">SECRETARÍA DE SALUD</span>
                    <h2>Inspecciones sanitarias</h2>
                    <p>Consulta y abre los formularios oficiales para realizar las visitas de inspección.</p>
                </div>

                <a class="catalogo-back" href="../dashboard.php">
                    <span aria-hidden="true">←</span> Volver al inicio
                </a>
            </div>

            <div class="catalogo-resumen">
                <div class="catalogo-resumen-icon">
                    <?= iconoInspeccion('clipboard') ?>
                </div>
                <div>
                    <strong><?= count($formatos) ?> formularios del catálogo</strong>
                    <span><?= $disponibles ?> disponibles para abrir · <?= $pendientes ?> pendientes de archivo</span>
                </div>
            </div>

            <div class="catalogo-seccion-titulo">
                <div>
                    <h3>Formularios de inspección</h3>
                    <p>Selecciona el formulario correspondiente a la actividad sanitaria.</p>
                </div>
                <a href="actas.php" class="catalogo-historial-link">
                    Ver actas y formatos →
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
                                <?= iconoInspeccion($formato['icono']) ?>
                            </div>
                            <span class="formato-codigo">FT-GSA-<?= e($formato['codigo']) ?></span>
                        </div>

                        <span class="formato-categoria"><?= e($formato['categoria']) ?></span>

                        <h4><?= e($formato['nombre']) ?></h4>

                        <p>Formulario oficial para diligenciar y registrar información sanitaria.</p>

                        <div class="formato-card-footer">
                            <?php if ($formato['disponible']): ?>
                                <span class="formato-accion">Abrir inspección</span>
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
                Los formularios abren los archivos originales del proyecto. Los archivos que falten se identificarán como pendientes de revisión.
            </div>

        </section>

    </main>
</div>

<script src="../assets/js/app.js"></script>
</body>
</html>
