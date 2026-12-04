<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/codificacion_formatos.php';
$registro_data = [];
$id = $_GET['id'] ?? '';
if ($id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $decoded = json_decode($row['datos_json'], true);
        if (is_array($decoded)) $registro_data = $decoded;
    }
}
$samples = is_array($registro_data['muestras'] ?? null) ? $registro_data['muestras'] : [];
foreach ($registro_data as $key => $value) {
    if (preg_match('/^muestras\[(\d+)\]\[([a-z0-9_]+)\]$/i', (string) $key, $match)) {
        $samples[(int) $match[1]][$match[2]] = is_scalar($value) ? (string) $value : '';
    }
}
ksort($samples);
if (!$samples) $samples = [[]];
$v = static function (string $key, string $default = '') use ($registro_data): string {
    $value = $registro_data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$selected = static function (string $key, string $value) use ($registro_data): string {
    return (string) ($registro_data[$key] ?? '') === $value ? ' selected' : '';
};
$checked = static function (string $key, string $value) use ($registro_data): string {
    $current = $registro_data[$key] ?? [];
    $values = is_array($current) ? array_map('strval', $current) : [(string) $current];
    return in_array($value, $values, true) ? ' checked' : '';
};
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FT-GSA-026 Â· Acta de toma de muestras</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css">
    <style>body{background:#f1f5f9}.form-shell{max-width:1200px;margin:28px auto;padding:24px;background:white;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:28px 0 16px}.sign-canvas{width:100%;max-width:400px;height:110px;border:1px solid #cbd5e1;background:white;touch-action:none}</style>
</head>
<body>
<main class="form-shell">
    <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver al Panel de Formatos</a>
    <header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-026 Â· Acta de toma de muestra para ETS</h1><div class="small">SecretarÃ­a de Salud Â· AlcaldÃ­a de El Carmen de Viboral</div></header>
    <form id="form-acta-gsa-026" data-edicion="<?= htmlspecialchars(json_encode($registro_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="formato" value="026"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
        <h2 class="section-title">Datos generales</h2>
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label" for="fecha_visita">Fecha *</label><input class="form-control" type="date" id="fecha_visita" name="fecha_visita" value="<?= $v('fecha_visita', date('Y-m-d')) ?>" required></div>
            <div class="col-md-3"><label class="form-label" for="hora">Hora</label><input class="form-control" type="time" id="hora" name="hora" value="<?= $v('hora') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="acta_numero">NÃºmero de acta</label><input class="form-control" id="acta_numero" name="acta_numero" value="<?= $v('acta_numero') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="establecimiento">Establecimiento *</label><input class="form-control" id="establecimiento" name="establecimiento" value="<?= $v('establecimiento') ?>" required></div>
            <div class="col-md-6"><label class="form-label" for="direccion">DirecciÃ³n *</label><input class="form-control" id="direccion" name="direccion" value="<?= $v('direccion') ?>" required></div>
            <div class="col-md-3"><label class="form-label" for="telefono">TelÃ©fono</label><input class="form-control" type="tel" id="telefono" name="telefono" value="<?= $v('telefono') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="fax">Fax</label><input class="form-control" id="fax" name="fax" value="<?= $v('fax') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="municipio">Ciudad / Municipio *</label><input class="form-control" id="municipio" name="municipio" value="<?= $v('municipio', 'El Carmen de Viboral') ?>" required></div>
            <div class="col-md-3"><label class="form-label" for="departamento">Departamento *</label><input class="form-control" id="departamento" name="departamento" value="<?= $v('departamento', 'Antioquia') ?>" required></div>
            <div class="col-md-6"><label class="form-label" for="representante_legal">Representante legal</label><input class="form-control" id="representante_legal" name="representante_legal" value="<?= $v('representante_legal') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="tipo_vehiculo">Tipo de vehÃ­culo</label><input class="form-control" id="tipo_vehiculo" name="tipo_vehiculo" value="<?= $v('tipo_vehiculo') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="placa_vehiculo">NÃºmero de placa</label><input class="form-control" id="placa_vehiculo" name="placa_vehiculo" value="<?= $v('placa_vehiculo') ?>"></div>
            <div class="col-md-6"><label class="form-label" for="propietario">Propietario</label><input class="form-control" id="propietario" name="propietario" value="<?= $v('propietario') ?>"></div>
        </div>

        <h2 class="section-title">Tabla de muestras</h2>
        <div class="table-responsive"><table class="table table-bordered align-middle" id="tabla-muestras">
            <thead class="table-light"><tr><th>N.Â° de orden</th><th>No. U/M</th><th>CÃ³digo de producto</th><th>Contenido neto (gr o cc por unidad)</th><th>Nombre del producto</th><th>Marca y presentaciÃ³n</th><th>TÂ°C</th><th>Tipo de envase</th><th>N.Â° de lote / fecha de vencimiento</th><th>Registro sanitario</th><th class="no-print">AcciÃ³n</th></tr></thead>
            <tbody id="muestras-body">
            <?php foreach ($samples as $index => $sample): $index = (int) $index; ?>
                <tr>
                    <?php foreach (['orden','unidades_muestra','codigo_producto','contenido_neto','nombre_producto','marca_presentacion','temperatura','tipo_envase','lote_vencimiento','registro_sanitario'] as $field): ?>
                        <td><input class="form-control form-control-sm" name="muestras[<?= $index ?>][<?= $field ?>]" value="<?= htmlspecialchars(is_scalar($sample[$field] ?? '') ? (string) ($sample[$field] ?? '') : '', ENT_QUOTES, 'UTF-8') ?>"<?= $field === 'orden' ? ' readonly' : '' ?>></td>
                    <?php endforeach; ?>
                    <td class="no-print"><button type="button" class="btn btn-sm btn-outline-danger remove-sample" aria-label="Eliminar muestra">Eliminar</button></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <button type="button" class="btn btn-outline-primary no-print" id="add-sample">Agregar muestra</button>

        <h2 class="section-title">Cierre, anÃ¡lisis y observaciones</h2>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="contramuestra_oficial">Â¿Se deja contramuestra oficial?</label><select class="form-select" id="contramuestra_oficial" name="contramuestra_oficial"><option value="">Seleccione</option><option value="SÃ­"<?= $selected('contramuestra_oficial','SÃ­') ?>>SÃ­</option><option value="No"<?= $selected('contramuestra_oficial','No') ?>>No</option></select></div>
            <div class="col-md-8"><label class="form-label" for="sitio_almacenamiento">Sitio de almacenamiento</label><input class="form-control" id="sitio_almacenamiento" name="sitio_almacenamiento" value="<?= $v('sitio_almacenamiento') ?>"></div>
            <div class="col-md-4"><label class="form-label" for="contramuestra_interesado">Â¿Se deja contramuestra al interesado?</label><select class="form-select" id="contramuestra_interesado" name="contramuestra_interesado"><option value="">Seleccione</option><option value="SÃ­"<?= $selected('contramuestra_interesado','SÃ­') ?>>SÃ­</option><option value="No"<?= $selected('contramuestra_interesado','No') ?>>No</option></select></div>
            <div class="col-md-8"><label class="form-label" for="analisis_solicitados">AnÃ¡lisis solicitados</label><textarea class="form-control" id="analisis_solicitados" name="analisis_solicitados" rows="2"><?= $v('analisis_solicitados') ?></textarea></div>
            <div class="col-12"><label class="form-label" for="observaciones">Observaciones</label><textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= $v('observaciones') ?></textarea></div>
            <div class="col-md-6"><label class="form-label" for="laboratorio_nombre">Persona que recibe en laboratorio</label><input class="form-control" id="laboratorio_nombre" name="laboratorio_nombre" value="<?= $v('laboratorio_nombre') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="laboratorio_cargo">Cargo</label><input class="form-control" id="laboratorio_cargo" name="laboratorio_cargo" value="<?= $v('laboratorio_cargo') ?>"></div>
            <div class="col-md-3"><label class="form-label" for="laboratorio_fecha">Fecha de recepciÃ³n</label><input class="form-control" type="date" id="laboratorio_fecha" name="laboratorio_fecha" value="<?= $v('laboratorio_fecha') ?>"></div>
        </div>
        <h2 class="section-title">Firmas</h2>
        <div class="row g-3">
            <?php foreach ([['entidad','Entidad de Salud'],['establecimiento','Representante del establecimiento'],['laboratorio','Recibe en laboratorio']] as [$key,$label]): ?>
                <div class="col-md-4"><div class="border rounded p-3 h-100"><h3 class="h6 fw-bold text-primary"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></h3><label class="form-label">Firma</label><canvas class="sign-canvas canvas-firma-dispositivo" id="canvas-firma-<?= $key ?>-026" data-nombre-firma="firma_<?= $key ?>" aria-label="Firma <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>"></canvas><label class="form-label mt-2" for="<?= $key ?>_nombre">Nombre</label><input class="form-control" id="<?= $key ?>_nombre" name="<?= $key ?>_nombre" value="<?= $v($key . '_nombre') ?>"><label class="form-label mt-2" for="<?= $key ?>_cedula">CÃ©dula</label><input class="form-control" id="<?= $key ?>_cedula" name="<?= $key ?>_cedula" value="<?= $v($key . '_cedula') ?>"><label class="form-label mt-2" for="<?= $key ?>_cargo">Cargo</label><input class="form-control" id="<?= $key ?>_cargo" name="<?= $key ?>_cargo" value="<?= $v($key . '_cargo') ?>"></div></div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <button type="button" class="btn btn-secondary btn-guardar-solo" data-formato="026">Guardar</button>
            <button type="button" class="btn btn-primary btn-guardar-exportar" data-formato="026">Guardar y exportar PDF</button>
        </div>
    </form>
</main>
<script>
(() => {
    const body = document.getElementById('muestras-body');
    const fields = ['orden','unidades_muestra','codigo_producto','contenido_neto','nombre_producto','marca_presentacion','temperatura','tipo_envase','lote_vencimiento','registro_sanitario'];
    let nextIndex = Math.max(-1, ...Array.from(body.querySelectorAll('input[name]')).map(input => {
        const match = input.name.match(/^muestras\[(\d+)\]/);
        return match ? Number(match[1]) : -1;
    })) + 1;
    const updateOrder = () => Array.from(body.rows).forEach((row,index) => { const order = row.querySelector('input[name$="[orden]"]'); if (order) order.value = String(index + 1); });
    const addRow = () => {
        const row = document.createElement('tr');
        fields.forEach(field => {
            const cell = document.createElement('td');
            const input = document.createElement('input');
            input.className = 'form-control form-control-sm';
            input.name = `muestras[${nextIndex}][${field}]`;
            if (field === 'orden') input.readOnly = true;
            cell.appendChild(input); row.appendChild(cell);
        });
        const action = document.createElement('td'); action.className = 'no-print';
        const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'btn btn-sm btn-outline-danger remove-sample'; remove.textContent = 'Eliminar';
        action.appendChild(remove); row.appendChild(action); body.appendChild(row); nextIndex++; updateOrder();
    };
    document.getElementById('add-sample').addEventListener('click', addRow);
    body.addEventListener('click', event => {
        if (!event.target.closest('.remove-sample')) return;
        if (body.rows.length > 1) event.target.closest('tr').remove();
        else body.rows[0].querySelectorAll('input:not([readonly])').forEach(input => input.value = '');
        updateOrder();
    });
    updateOrder();
})();
</script>

<script src=../assets/js/guardar-actas.js></script>
</body>
</html>

