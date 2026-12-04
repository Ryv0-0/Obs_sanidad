<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_login();
require_once __DIR__ . '/../config.php';

$user = current_user();
$marcadores = [];
$errorMapa = '';

try {
    $stmt = db()->query(
        'SELECT id, acta_numero, establecimiento, tipo_formato, fecha_inspeccion,
                latitud, longitud
         FROM actas_inspeccion
         WHERE latitud BETWEEN -90 AND 90
           AND longitud BETWEEN -180 AND 180
         ORDER BY COALESCE(fecha_inspeccion, DATE(creado_en)) DESC, id DESC'
    );
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $acta) {
        $marcadores[] = [
            'id' => (int)$acta['id'],
            'acta' => (string)$acta['acta_numero'],
            'nombre' => (string)$acta['establecimiento'],
            'formato' => (string)$acta['tipo_formato'],
            'fecha' => !empty($acta['fecha_inspeccion'])
                ? date('d/m/Y', strtotime((string)$acta['fecha_inspeccion']))
                : 'Sin fecha',
            'latitud' => (float)$acta['latitud'],
            'longitud' => (float)$acta['longitud'],
        ];
    }
} catch (PDOException $ex) {
    if ($ex->getCode() === '42S22') {
        $errorMapa = 'El mapa requiere las columnas de coordenadas. Ejecuta database/ajustes_panel.sql y vuelve a cargar esta página.';
    } else {
        error_log('OBS SANIDAD mapa: ' . $ex->getMessage());
        $errorMapa = 'No fue posible consultar las ubicaciones guardadas.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173b63">
    <title>Mapa geográfico | OBS SANIDAD</title>
    <link rel="stylesheet" href="../assets/css/app.css">
    <link rel="stylesheet" href="../assets/css/panel.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" crossorigin="anonymous">
    <style>
        #mapa-visitas { min-height: 480px; height: min(72vh, 820px); border: 1px solid var(--gris-200); border-radius: var(--radio); z-index: 1; }
        .mapa-controles { display: flex; align-items: end; gap: 10px; flex-wrap: wrap; margin-bottom: 12px; }
        .mapa-controles label { display: grid; gap: 4px; flex: 1 1 300px; color: var(--gris-700); font-weight: 650; }
        .mapa-controles input { min-height: 40px; padding: 8px 11px; border: 1px solid var(--gris-300); border-radius: 8px; }
        .mapa-estado { margin: 0 0 10px; color: var(--gris-600); font-size: 13px; }
        @media (max-width: 600px) { #mapa-visitas { min-height: 420px; height: 65vh; } }
    </style>
</head>
<body class="app-page">
<header class="topbar">
    <a class="top-brand" href="../dashboard.php"><span class="mini-shield">✚</span><span>OBS <b>SANIDAD</b></span></a>
    <div class="user-area"><span><?= e($user['nombre']) ?></span><a class="logout-link" href="../logout.php">Cerrar sesión</a></div>
</header>
<div class="app-layout">
    <aside class="sidebar" id="sidebar">
        <p class="side-caption">MENÚ PRINCIPAL</p>
        <a class="nav-link" href="../dashboard.php">▦ <span>Panel principal</span></a>
        <a class="nav-link" href="inspecciones.php">▤ <span>Inspecciones</span></a>
        <a class="nav-link" href="actas.php">▧ <span>Actas y formatos</span></a>
        <a class="nav-link" href="establecimientos.php">⌂ <span>Establecimientos</span></a>
        <a class="nav-link active" href="mapa.php">⌖ <span>Mapa geográfico</span></a>
        <?php if ($user['rol'] === 'admin'): ?><a class="nav-link" href="usuarios.php">♙ <span>Usuarios</span></a><?php endif; ?>
    </aside>
    <main class="main-content">
        <div class="page-heading">
            <div><p class="eyebrow blue">UBICACIÓN DE VISITAS</p><h1>Mapa geográfico</h1><p class="muted">Explora y mueve el mapa para consultar las visitas con coordenadas guardadas.</p></div>
            <a class="btn-outline" href="../dashboard.php">Volver al panel</a>
        </div>
        <?php if ($errorMapa !== ''): ?>
            <div class="alert alert-error" role="alert"><?= e($errorMapa) ?></div>
        <?php else: ?>
            <section class="dashboard-section">
                <div class="mapa-controles">
                    <label for="buscar-mapa">Buscar marcador
                        <input id="buscar-mapa" type="search" placeholder="Establecimiento, número de acta o código de formato">
                    </label>
                    <button class="btn-outline" id="ver-todos" type="button">Ver todos</button>
                </div>
                <p class="mapa-estado" id="estado-mapa" role="status"><?= count($marcadores) ?> formatos con ubicación</p>
                <div id="mapa-visitas" aria-label="Mapa interactivo con ubicaciones de las visitas sanitarias"></div>
                <?php if (!$marcadores): ?><p class="muted">Aún no hay formatos guardados con coordenadas válidas. Las nuevas ubicaciones aparecerán aquí al guardar el formato.</p><?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
<?php if ($errorMapa === ''): ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js" crossorigin="anonymous"></script>
<script>
(() => {
    const registros = <?= json_encode($marcadores, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const map = L.map('mapa-visitas', {scrollWheelZoom: true}).setView([6.0847, -75.3347], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);
    const grupo = typeof L.markerClusterGroup === 'function'
        ? L.markerClusterGroup({chunkedLoading: true})
        : L.featureGroup();
    grupo.addTo(map);
    const elementos = registros.map((registro) => {
        const marcador = L.marker([registro.latitud, registro.longitud]);
        const contenedor = document.createElement('div');
        const titulo = document.createElement('strong');
        titulo.textContent = registro.nombre || 'Establecimiento sin nombre';
        const detalle = document.createElement('div');
        detalle.textContent = `${registro.formato.toUpperCase()} · Acta ${registro.acta || '—'} · ${registro.fecha}`;
        const enlace = document.createElement('a');
        enlace.href = `../formatos/form-${encodeURIComponent(registro.formato)}.php?id=${registro.id}`;
        enlace.textContent = 'Abrir formato';
        enlace.target = '_blank';
        enlace.rel = 'noopener';
        contenedor.append(titulo, detalle, enlace);
        marcador.bindPopup(contenedor);
        return {marcador, texto: `${registro.nombre} ${registro.acta} ${registro.formato}`.toLocaleLowerCase()};
    });

    const ajustarVista = (lista) => {
        grupo.clearLayers();
        const marcadoresVisibles = lista.map((elemento) => elemento.marcador);
        if (typeof grupo.addLayers === 'function') {
            grupo.addLayers(marcadoresVisibles);
        } else {
            marcadoresVisibles.forEach((marcador) => grupo.addLayer(marcador));
        }
        if (lista.length) {
            const limites = L.latLngBounds(marcadoresVisibles.map((marcador) => marcador.getLatLng()));
            map.fitBounds(limites, {padding: [24, 24], maxZoom: 16});
        }
        document.getElementById('estado-mapa').textContent = `${lista.length} formatos visibles con ubicación`;
    };

    ajustarVista(elementos);
    document.getElementById('buscar-mapa').addEventListener('input', (evento) => {
        const termino = evento.target.value.trim().toLocaleLowerCase();
        ajustarVista(elementos.filter((elemento) => elemento.texto.includes(termino)));
    });
    document.getElementById('ver-todos').addEventListener('click', () => {
        document.getElementById('buscar-mapa').value = '';
        ajustarVista(elementos);
    });
})();
</script>
<?php endif; ?>
<script src="../assets/js/app.js"></script>
</body>
</html>
