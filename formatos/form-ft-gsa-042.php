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
$v = static function (string $key, string $default = '') use ($registro_data): string {
    $value = $registro_data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$selected = static function (string $key, string $option) use ($registro_data): string {
    return (string) ($registro_data[$key] ?? '') === $option ? ' selected' : '';
};
$checked = static function (string $key, string $option = '1') use ($registro_data): string {
    $value = $registro_data[$key] ?? false;
    if (is_array($value)) return in_array($option, array_map('strval', $value), true) ? ' checked' : '';
    return in_array((string) $value, ['1', 'on', 'true', 'SÃ­'], true) ? ' checked' : '';
};
$naNumerals = [47, 53, 59];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FT-GSA-042 Â· DiagnÃ³stico Decreto 1500 de 2007</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css">
    <style>body{background:#f1f5f9}.form-shell{max-width:1150px;margin:28px auto;padding:24px;background:white;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-weight:700;font-size:1.1rem;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:28px 0 16px}.sign-canvas{width:100%;max-width:410px;height:115px;border:1px solid #cbd5e1;background:white;touch-action:none}.numeral-text{min-width:250px}</style>
</head>
<body>
<main class="form-shell">
    <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver al Panel de Formatos</a>
    <header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-042 Â· DiagnÃ³stico para expendio de carne y productos cÃ¡rnicos comestibles</h1><div class="small">Decreto 1500 de 2007 Â· SecretarÃ­a de Salud Municipal</div></header>
    <form id="form-acta-gsa-042" data-edicion="<?= htmlspecialchars(json_encode($registro_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="formato" value="042"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
        <h2 class="section-title">InformaciÃ³n del establecimiento</h2>
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label" for="fecha_visita">Fecha *</label><input class="form-control" type="date" id="fecha_visita" name="fecha_visita" value="<?= $v('fecha_visita', date('Y-m-d')) ?>" required></div>
            <div class="col-md-3"><label class="form-label" for="acta_numero">NÃºmero de diagnÃ³stico</label><input class="form-control" id="acta_numero" name="acta_numero" value="<?= $v('acta_numero') ?>"></div>
            <div class="col-md-6"><label class="form-label" for="razon_social">RazÃ³n social / establecimiento *</label><input class="form-control" id="razon_social" name="razon_social" value="<?= $v('razon_social') ?>" required></div>
            <div class="col-md-4"><label class="form-label" for="cedula_nit">CÃ©dula / NIT</label><input class="form-control" id="cedula_nit" name="cedula_nit" value="<?= $v('cedula_nit') ?>"></div>
            <div class="col-md-4"><label class="form-label" for="numero_inscripcion">NÃºmero de inscripciÃ³n</label><input class="form-control" id="numero_inscripcion" name="numero_inscripcion" value="<?= $v('numero_inscripcion') ?>"></div>
            <div class="col-md-4"><label class="form-label" for="direccion">DirecciÃ³n *</label><input class="form-control" id="direccion" name="direccion" value="<?= $v('direccion') ?>" required></div>
            <div class="col-md-4"><label class="form-label" for="municipio">Municipio *</label><input class="form-control" id="municipio" name="municipio" value="<?= $v('municipio', 'El Carmen de Viboral') ?>" required></div>
            <div class="col-md-4"><label class="form-label" for="propietario">Propietario</label><input class="form-control" id="propietario" name="propietario" value="<?= $v('propietario') ?>"></div>
            <div class="col-md-4"><label class="form-label" for="representante_legal">Representante legal</label><input class="form-control" id="representante_legal" name="representante_legal" value="<?= $v('representante_legal') ?>"></div>
            <div class="col-md-6">
                <label class="form-label d-block">Tipo de carne que expende</label><div class="d-flex flex-wrap gap-3 border rounded p-3 bg-light">
                    <?php foreach (['Bovina','Porcina','Aves','Otras'] as $index => $type): $fieldId = 'tipo_carne_' . $index; ?>
                        <div class="form-check"><input class="form-check-input" type="checkbox" id="<?= $fieldId ?>" name="tipo_carne[]" value="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>"<?= $checked('tipo_carne', $type) ?>><label class="form-check-label" for="<?= $fieldId ?>"><?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?></label></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-6"><label class="form-label" for="productos_carnicos_comestibles">Â¿Expende productos cÃ¡rnicos comestibles?</label><select class="form-select" id="productos_carnicos_comestibles" name="productos_carnicos_comestibles"><option value="">Seleccione</option><option value="SÃ­"<?= $selected('productos_carnicos_comestibles','SÃ­') ?>>SÃ­</option><option value="No"<?= $selected('productos_carnicos_comestibles','No') ?>>No</option></select></div>
        </div>
        <h2 class="section-title">Lista de chequeo diagnÃ³stica Â· 65 numerales</h2>
        <div class="alert alert-warning"><strong>Requisitos obligatorios (*):</strong> marque la casilla (*) en cada numeral que aparece seÃ±alado como obligatorio en la lista oficial. La autorizaciÃ³n definitiva se calcula con base en esas marcas; los numerales sin marca no se asumirÃ¡n obligatorios.</div>
        <div class="table-responsive"><table class="table table-bordered align-middle">
            <thead class="table-light"><tr><th style="width:6%">N.Âº</th><th>Requisito / texto del numeral</th><th style="width:19%">Resultado</th><th style="width:15%">Obligatorio (*)</th></tr></thead>
            <tbody>
            <?php for ($n = 1; $n <= 65; $n++):
                $na = in_array($n, $naNumerals, true);
                $resOptions = $na ? ['SI' => 'SÃ­', 'NO' => 'No', 'NA' => 'No aplica'] : ['SI' => 'SÃ­', 'NO' => 'No'];
                $criterionKey = 'criterio_' . $n;
            ?>
                <tr>
                    <th scope="row"><?= $n ?></th>
                    <td><input class="form-control numeral-text" name="<?= $criterionKey ?>" value="<?= $v($criterionKey, 'Numeral ' . $n) ?>" aria-label="DescripciÃ³n del numeral <?= $n ?>"></td>
                    <td><select class="form-select diagnostic-answer" name="diagnostico_<?= $n ?>" required><option value="">Seleccione</option><?php foreach ($resOptions as $value => $label): ?><option value="<?= $value ?>"<?= $selected('diagnostico_' . $n, $value) ?>><?= $label ?></option><?php endforeach; ?></select></td>
                    <td class="text-center"><div class="form-check d-inline-flex gap-2"><input class="form-check-input mandatory-criterion" type="checkbox" id="obligatorio_<?= $n ?>" name="obligatorio_<?= $n ?>" value="1"<?= $checked('obligatorio_' . $n) ?>><label class="form-check-label" for="obligatorio_<?= $n ?>">(*)</label></div></td>
                </tr>
            <?php endfor; ?>
            </tbody>
        </table></div>
        <div class="row g-3">
            <div class="col-md-4"><div class="alert alert-light border mb-0">SÃ­: <strong data-count-si>0</strong> Â· No: <strong data-count-no>0</strong> Â· NA: <strong data-count-na>0</strong></div></div>
            <div class="col-md-4"><div class="alert alert-light border mb-0">Requisitos obligatorios (*): <strong data-count-mandatory>0</strong></div></div>
            <div class="col-md-4"><label class="form-label" for="resultado_autorizacion">Resultado de requisitos obligatorios</label><input class="form-control" id="resultado_autorizacion" name="resultado_autorizacion" value="<?= $v('resultado_autorizacion') ?>" readonly></div>
        </div>
        <h2 class="section-title">Cierre y condiciones</h2>
        <div class="row g-3">
            <div class="col-12"><label class="form-label" for="observaciones_autoridad">Observaciones de la autoridad sanitaria</label><textarea class="form-control" id="observaciones_autoridad" name="observaciones_autoridad" rows="3"><?= $v('observaciones_autoridad') ?></textarea></div>
            <div class="col-12"><label class="form-label" for="observaciones_establecimiento">Observaciones del establecimiento</label><textarea class="form-control" id="observaciones_establecimiento" name="observaciones_establecimiento" rows="3"><?= $v('observaciones_establecimiento') ?></textarea></div>
        </div>
        <div class="alert alert-secondary mt-3"><strong>Nota legal:</strong> el establecimiento deberÃ¡ dar cumplimiento a los requisitos exigibles antes del vencimiento de la AutorizaciÃ³n Sanitaria Provisional, de conformidad con el Decreto 1500 de 2007 y el Decreto 1282 de 2016.</div>
        <h2 class="section-title">Firmas</h2>
        <div class="row g-3">
            <?php foreach ([['funcionario','Funcionario fiscalizador'],['responsable','Responsable del establecimiento']] as [$key,$label]): ?>
                <div class="col-md-6"><div class="border rounded p-3"><h3 class="h6 fw-bold text-primary"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></h3><label class="form-label">Firma</label><canvas class="sign-canvas canvas-firma-dispositivo" id="canvas-firma-<?= $key ?>-042" data-nombre-firma="firma_<?= $key ?>" aria-label="Firma <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>"></canvas><label class="form-label mt-2" for="<?= $key ?>_nombre">Nombre</label><input class="form-control" id="<?= $key ?>_nombre" name="<?= $key ?>_nombre" value="<?= $v($key . '_nombre') ?>"><label class="form-label mt-2" for="<?= $key ?>_cedula">CÃ©dula</label><input class="form-control" id="<?= $key ?>_cedula" name="<?= $key ?>_cedula" value="<?= $v($key . '_cedula') ?>"><label class="form-label mt-2" for="<?= $key ?>_cargo">Cargo</label><input class="form-control" id="<?= $key ?>_cargo" name="<?= $key ?>_cargo" value="<?= $v($key . '_cargo') ?>"></div></div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top"><button type="button" class="btn btn-secondary btn-guardar-solo" data-formato="042">Guardar</button><button type="button" class="btn btn-primary btn-guardar-exportar" data-formato="042">Guardar y exportar PDF</button></div>
    </form>
</main>
<script>
(() => {
    const form = document.getElementById('form-acta-gsa-042');
    function calculate() {
        const answers = Array.from(form.querySelectorAll('.diagnostic-answer'));
        const counts = { SI: 0, NO: 0, NA: 0 };
        answers.forEach(select => { if (counts[select.value] !== undefined) counts[select.value]++; });
        form.querySelector('[data-count-si]').textContent = counts.SI;
        form.querySelector('[data-count-no]').textContent = counts.NO;
        form.querySelector('[data-count-na]').textContent = counts.NA;
        const requiredChecks = Array.from(form.querySelectorAll('.mandatory-criterion:checked'));
        form.querySelector('[data-count-mandatory]').textContent = requiredChecks.length;
        const outcome = form.querySelector('[name="resultado_autorizacion"]');
        if (!requiredChecks.length) {
            outcome.value = 'Pendiente: marque los numerales obligatorios (*) segÃºn el formato oficial.';
            return;
        }
        const failures = requiredChecks.filter(check => {
            const number = check.id.replace('obligatorio_', '');
            return form.querySelector(`[name="diagnostico_${number}"]`)?.value !== 'SI';
        });
        outcome.value = failures.length
            ? `No cumple: ${failures.length} requisito(s) obligatorio(s) sin respuesta SÃ­.`
            : 'Cumple los requisitos obligatorios marcados.';
    }
    form.addEventListener('input', calculate);
    form.addEventListener('change', calculate);
    form.addEventListener('click', event => {
        const button = event.target.closest('.btn-guardar-solo, .btn-guardar-exportar');
        if (!button) return;
        calculate();
        const missingRequiredMapping = form.querySelectorAll('.mandatory-criterion:checked').length === 0;
        if (missingRequiredMapping) {
            event.preventDefault();
            event.stopImmediatePropagation();
            alert('Marque los numerales obligatorios (*) de acuerdo con la lista oficial antes de guardar o exportar.');
        }
    }, true);
    calculate();
})();
</script>

<script src=../assets/js/guardar-actas.js></script>
</body>
</html>

