<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/codificacion_formatos.php';
$registro = [];
$id = $_GET['id'] ?? '';
if ($id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $registro = json_decode($row['datos_json'], true) ?: [];
}
$productos = is_array($registro['productos'] ?? null) ? $registro['productos'] : [];
foreach ($registro as $key => $value) {
    if (preg_match('/^productos\[(\d+)\]\[([a-z0-9_]+)\]$/i', (string) $key, $match)) {
        $productos[(int) $match[1]][$match[2]] = is_scalar($value) ? (string) $value : '';
    }
}
ksort($productos);
if (!$productos) $productos = [[]];
$v = static function (string $key, string $default = '') use ($registro): string {
    $value = $registro[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FT-GSA-024 Â· Anexo de destrucciÃ³n</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css">
    <style>body{background:#f1f5f9}.form-shell{max-width:1200px;margin:28px auto;padding:24px;background:white;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:28px 0 16px}</style>
</head>
<body>
<main class="form-shell">
    <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver a formatos</a>
    <header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-024 Â· Formato anexo de destrucciÃ³n</h1><div class="small">Medida Sanitaria de Seguridad Â· SecretarÃ­a de Salud Â· El Carmen de Viboral</div></header>
    <form id="form-acta-gsa-024" data-edicion="<?= htmlspecialchars(json_encode($registro, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="formato" value="024"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
        <h2 class="section-title">Acta y establecimiento</h2>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">NÃºmero de acta de aplicaciÃ³n de medida sanitaria *</label><input class="form-control" name="acta_numero" value="<?= $v('acta_numero') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Establecimiento *</label><input class="form-control" name="establecimiento" value="<?= $v('establecimiento') ?>" required></div>
            <div class="col-md-4"><label class="form-label">DirecciÃ³n *</label><input class="form-control" name="direccion" value="<?= $v('direccion') ?>" required></div>
            <div class="col-md-4"><label class="form-label">Fecha *</label><input type="date" class="form-control" name="fecha_visita" value="<?= $v('fecha_visita', date('Y-m-d')) ?>" required></div>
            <div class="col-md-4"><label class="form-label">Municipio</label><input class="form-control" name="municipio" value="<?= $v('municipio', 'El Carmen de Viboral') ?>"></div>
            <div class="col-md-4"><label class="form-label">Peso total de la destrucciÃ³n</label><input class="form-control" name="peso_total_destruccion" value="<?= $v('peso_total_destruccion') ?>"></div>
        </div>
        <h2 class="section-title">Detalle de productos a destruir</h2>
        <div class="table-responsive"><table class="table table-bordered align-middle">
            <thead class="table-light"><tr><th>Nombre del producto</th><th>PresentaciÃ³n comercial</th><th>Fecha de vencimiento</th><th>Lote</th><th>RS / PS / NS</th><th>Fabricante</th><th>Distribuidor</th><th>Cantidad</th><th>Motivo o causal</th><th class="no-print">AcciÃ³n</th></tr></thead>
            <tbody id="productos-body">
            <?php foreach ($productos as $index => $producto): $index = (int) $index; ?>
                <tr><?php foreach (['nombre','presentacion','fecha_vencimiento','lote','registro_sanitario','fabricante','distribuidor','cantidad','motivo'] as $field): ?>
                    <td><input class="form-control form-control-sm" name="productos[<?= $index ?>][<?= $field ?>]" value="<?= htmlspecialchars(is_scalar($producto[$field] ?? '') ? (string) ($producto[$field] ?? '') : '', ENT_QUOTES, 'UTF-8') ?>"></td>
                <?php endforeach; ?><td class="no-print"><button type="button" class="btn btn-sm btn-outline-danger remove-row">Eliminar</button></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <button type="button" id="add-producto" class="btn btn-outline-primary no-print">Agregar producto</button>
        <h2 class="section-title">Notas, custodia temporal y responsabilidades</h2>
        <div class="alert alert-info">Para productos que no proceden de fÃ¡bricas de alimentos, diligencie Ãºnicamente nombre, cantidad y motivo. Los productos permanecerÃ¡n bajo custodia temporal y absoluta responsabilidad del representante del establecimiento.</div>
        <div class="row g-3">
            <div class="col-12"><label class="form-label">Observaciones de custodia temporal</label><textarea class="form-control" name="custodia_temporal"><?= $v('custodia_temporal') ?></textarea></div>
            <div class="col-md-6"><label class="form-label">Funcionario de la Entidad Territorial de Salud</label><input class="form-control" name="funcionario_ets" value="<?= $v('funcionario_ets') ?>"></div>
            <div class="col-md-6"><label class="form-label">Cargo / instituciÃ³n</label><input class="form-control" name="cargo_funcionario_ets" value="<?= $v('cargo_funcionario_ets') ?>"></div>
            <div class="col-md-6"><label class="form-label">Representante del establecimiento notificado</label><input class="form-control" name="representante_establecimiento" value="<?= $v('representante_establecimiento') ?>"></div>
            <div class="col-md-6"><label class="form-label">Documento de identidad</label><input class="form-control" name="documento_representante" value="<?= $v('documento_representante') ?>"></div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-success btn-guardar-solo" data-formato="024">Guardar</button><button type="button" class="btn btn-primary btn-guardar-exportar" data-formato="024">Guardar y exportar PDF</button></div>
    </form>
</main>
<script>
(() => {
    const body = document.getElementById('productos-body');
    let next = Math.max(-1, ...Array.from(body.querySelectorAll('input[name^="productos["]'), input => Number(input.name.match(/^productos\[(\d+)\]/)?.[1] || 0))) + 1;
    document.getElementById('add-producto').addEventListener('click', () => {
        const fields = ['nombre','presentacion','fecha_vencimiento','lote','registro_sanitario','fabricante','distribuidor','cantidad','motivo'];
        const row = document.createElement('tr');
        row.innerHTML = fields.map(field => `<td><input class="form-control form-control-sm" name="productos[${next}][${field}]"></td>`).join('') + '<td class="no-print"><button type="button" class="btn btn-sm btn-outline-danger remove-row">Eliminar</button></td>';
        body.append(row);
        next += 1;
    });
    body.addEventListener('click', event => {
        const button = event.target.closest('.remove-row');
        if (button && body.rows.length > 1) button.closest('tr').remove();
    });
})();
</script>

<script src=../assets/js/guardar-actas.js></script>
</body>
</html>

