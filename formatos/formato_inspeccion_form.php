<?php
require_once __DIR__ . '/../config.php';

$formato = (string) ($formConfig['codigo'] ?? '');
$registro_data = [];
$id = $_GET['id'] ?? '';
if ($id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $decoded = json_decode($row['datos_json'], true);
        if (is_array($decoded)) {
            $registro_data = $decoded;
        }
    }
}

$v = static function (string $key, string $default = '') use ($registro_data): string {
    $value = $registro_data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$isSelected = static function (string $key, string $option) use ($registro_data): string {
    return (string) ($registro_data[$key] ?? '') === $option ? ' selected' : '';
};
$isChecked = static function (string $key, string $option) use ($registro_data): string {
    $value = $registro_data[$key] ?? $registro_data[$key . '[]'] ?? [];
    $values = is_array($value) ? array_map('strval', $value) : [(string) $value];
    return in_array($option, $values, true) ? ' checked' : '';
};
$camposPorGrupo = $formConfig['campos'] ?? [];
$bloques = $formConfig['bloques'] ?? [];
$ponderaciones = [];
foreach ($bloques as $numero => $bloque) {
    foreach ($bloque['items'] as $item) {
        $ponderaciones[$item[0]] = (float) $bloque['peso'] / count($bloque['items']);
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= htmlspecialchars("FT-GSA-$formato · " . $formConfig['titulo'], ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{background:#f1f5f9;color:#1e293b}.form-shell{max-width:1120px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}
        .section-title{margin:28px 0 16px;padding-bottom:8px;border-bottom:2px solid #e2e8f0;color:#143b6e;font-size:1.1rem;font-weight:700}
        .block-title{margin:24px 0 12px;padding:10px 14px;border-radius:8px;background:#143b6e;color:#fff;font-size:.95rem;font-weight:700}
        .table>:not(caption)>*>*{vertical-align:middle}.evaluation-summary{background:#f8fafc;border:1px solid #cbd5e1;border-radius:10px;padding:12px}
        .sign-canvas{display:block;width:100%;max-width:420px;height:120px;background:#fff;touch-action:none;border:1px solid #cbd5e1;border-radius:6px}
        @media print{.no-print{display:none!important}.form-shell{max-width:none;margin:0;border:0;box-shadow:none}}
    </style>
</head>
<body>
<main class="form-shell">
    <a href="../dashboard.php" class="btn btn-outline-primary btn-sm fw-bold mb-3 no-print">← Volver al Panel principal</a>
    <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap rounded-top p-3 text-white" style="background:#143b6e">
        <div><h1 class="h4 mb-1">FT-GSA-<?= htmlspecialchars($formato, ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($formConfig['titulo'], ENT_QUOTES, 'UTF-8') ?></h1><div class="small">Secretaría de Salud · Alcaldía de El Carmen de Viboral</div></div>
        <span class="badge bg-light text-dark">Formato oficial</span>
    </div>
    <form id="form-acta-gsa-<?= htmlspecialchars($formato, ENT_QUOTES, 'UTF-8') ?>" data-edicion="<?= htmlspecialchars(json_encode($registro_data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="formato" value="<?= htmlspecialchars($formato, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="id" value="<?= $v('id', $id) ?>">
        <input type="hidden" name="porcentaje_total" value="<?= $v('porcentaje_total') ?>">
        <input type="hidden" name="firma_inspector" value="<?= $v('firma_inspector') ?>">
        <input type="hidden" name="firma_propietario" value="<?= $v('firma_propietario') ?>">
        <?php foreach ($camposPorGrupo as $grupo => $campos): ?>
            <h2 class="section-title"><?= htmlspecialchars($grupo, ENT_QUOTES, 'UTF-8') ?></h2>
            <div class="row g-3">
                <?php foreach ($campos as $campo):
                    $name = $campo['name'];
                    $type = $campo['type'] ?? 'text';
                    $cols = $campo['cols'] ?? 'col-12 col-md-6';
                    $required = !empty($campo['required']) ? ' required' : '';
                    $default = $campo['default'] ?? '';
                ?>
                    <div class="<?= htmlspecialchars($cols, ENT_QUOTES, 'UTF-8') ?>">
                        <label class="form-label" for="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($campo['label'], ENT_QUOTES, 'UTF-8') ?><?= $required ? ' *' : '' ?></label>
                        <?php if ($type === 'select'): ?>
                            <select class="form-select" id="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"<?= $required ?>>
                                <option value="">Seleccione</option>
                                <?php foreach ($campo['options'] as $option): ?><option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"<?= $isSelected($name, $option) ?>><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?>
                            </select>
                        <?php elseif ($type === 'checkboxes'): ?>
                            <div class="d-flex flex-wrap gap-3 border rounded p-3 bg-light">
                                <?php foreach ($campo['options'] as $index => $option): $checkboxId = $name . '-' . $index; ?>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" id="<?= htmlspecialchars($checkboxId, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>[]" value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"<?= $isChecked($name, $option) ?>><label class="form-check-label" for="<?= htmlspecialchars($checkboxId, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></label></div>
                                <?php endforeach; ?>
                            </div>
                        <?php elseif ($type === 'textarea'): ?>
                            <textarea class="form-control" id="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" rows="<?= (int) ($campo['rows'] ?? 3) ?>"<?= $required ?>><?= $v($name, $default) ?></textarea>
                        <?php else: ?>
                            <input class="form-control" id="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" type="<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>" value="<?= $v($name, $default) ?>"<?= isset($campo['min']) ? ' min="' . htmlspecialchars((string) $campo['min'], ENT_QUOTES, 'UTF-8') . '"' : '' ?><?= isset($campo['step']) ? ' step="' . htmlspecialchars((string) $campo['step'], ENT_QUOTES, 'UTF-8') . '"' : '' ?><?= $required ?>>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <?php if ($bloques): ?>
            <h2 class="section-title">Evaluación y calificación sanitaria</h2>
            <p class="text-muted">A: Aceptable · AR: Aceptable con requerimiento · I: Inaceptable. Marque C por separado si el aspecto es crítico. <?= !empty($formConfig['permite_na']) ? 'NA equivale a A y debe justificarse en hallazgos.' : '' ?></p>
            <div class="alert alert-info py-2">La ponderación total informada para cada bloque se distribuye por igual entre los aspectos listados, ya que no se especificaron porcentajes individuales por aspecto.</div>
            <?php foreach ($bloques as $numero => $bloque): ?>
                <h3 class="block-title">Bloque <?= (int) $numero ?>: <?= htmlspecialchars($bloque['titulo'], ENT_QUOTES, 'UTF-8') ?> <span class="float-end"><?= htmlspecialchars((string) $bloque['peso'], ENT_QUOTES, 'UTF-8') ?>%</span></h3>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light"><tr><th>Aspecto evaluado</th><th class="text-center">Calificación</th><th class="text-center">Crítico</th><th>Hallazgos</th></tr></thead>
                        <tbody>
                        <?php foreach ($bloque['items'] as $item):
                            $code = $item[0];
                            $label = $item[1];
                            $esCriterioBinario = preg_match('/plagas|contaminaci[oó]n cruzada/i', $label) === 1;
                            $options = $esCriterioBinario ? ['A', 'I'] : ['A', 'AR', 'I'];
                            if (!$esCriterioBinario && !empty($formConfig['permite_na'])) $options[] = 'NA';
                        ?>
                            <tr>
                                <td><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?><small class="d-block text-muted"><?= number_format($ponderaciones[$code], 2) ?>% del total</small></td>
                                <td class="text-center"><div class="d-flex gap-2 justify-content-center flex-wrap"><?php foreach ($options as $option): ?><div class="form-check"><input class="form-check-input eval-option" type="radio" name="eval_<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>" value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>" id="eval-<?= htmlspecialchars($code . '-' . $option, ENT_QUOTES, 'UTF-8') ?>"<?= $option === 'A' ? ' required' : '' ?><?= $isChecked('eval_' . $code, $option) ?>><label class="form-check-label" for="eval-<?= htmlspecialchars($code . '-' . $option, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></label></div><?php endforeach; ?></div></td>
                                <td class="text-center"><input class="form-check-input critical-option" type="checkbox" name="critico_<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>" value="1" aria-label="Marcar como crítico"<?= $isChecked('critico_' . $code, '1') ?>></td>
                                <td><textarea class="form-control form-control-sm finding-option" name="hallazgos_<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>" rows="2" required><?= $v('hallazgos_' . $code) ?></textarea></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="evaluation-summary mb-3" data-block="<?= (int) $numero ?>">Aceptables (A): <strong data-count="a">0</strong> · Requerimientos (AR): <strong data-count="ar">0</strong> · Inaceptables (I): <strong data-count="i">0</strong> · Cumplimiento: <strong data-percentage>0.0%</strong> del bloque</div>
            <?php endforeach; ?>
            <div class="row g-3 mt-2">
                <div class="col-md-6"><label class="form-label" for="porcentaje_cumplimiento_total">Porcentaje de cumplimiento total</label><div class="input-group"><input class="form-control" id="porcentaje_cumplimiento_total" name="porcentaje_cumplimiento_total" type="number" min="0" max="100" step="0.01" value="<?= $v('porcentaje_cumplimiento_total') ?>" readonly><span class="input-group-text">%</span></div></div>
                <div class="col-md-6"><label class="form-label" for="concepto_sanitario_final">Concepto sanitario final</label><input class="form-control" id="concepto_sanitario_final" name="concepto_sanitario_final" value="<?= $v('concepto_sanitario_final') ?>" readonly></div>
            </div>
            <div class="alert alert-danger d-none mt-3" data-critical-warning>Un aspecto crítico fue calificado I. El concepto es Desfavorable y debe aplicar una medida sanitaria de seguridad.</div>
        <?php endif; ?>

        <h2 class="section-title">Muestras, requerimientos y cierre</h2>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="numero_total_muestras">Número total de muestras</label><input class="form-control" type="number" min="0" id="numero_total_muestras" name="numero_total_muestras" value="<?= $v('numero_total_muestras', '0') ?>"></div>
            <div class="col-md-6"><label class="form-label" for="numero_acta_toma_muestras">Número de acta de toma de muestras</label><input class="form-control" id="numero_acta_toma_muestras" name="numero_acta_toma_muestras" value="<?= $v('numero_acta_toma_muestras') ?>"></div>
            <div class="col-12"><label class="form-label" for="requerimientos_sanitarios">Requerimientos sanitarios</label><textarea class="form-control" id="requerimientos_sanitarios" name="requerimientos_sanitarios" rows="3"><?= $v('requerimientos_sanitarios') ?></textarea></div>
            <div class="col-md-6"><label class="form-label" for="medida_seguridad">¿Se aplicó medida sanitaria de seguridad?</label><select class="form-select" id="medida_seguridad" name="aplicacion_medida_seguridad"><option value="">Seleccione</option><option value="Sí"<?= $isSelected('aplicacion_medida_seguridad', 'Sí') ?>>Sí</option><option value="No"<?= $isSelected('aplicacion_medida_seguridad', 'No') ?>>No</option></select></div>
            <div class="col-md-6"><label class="form-label" for="aplicacion_medida_seguridad_cual">Cuál</label><input class="form-control" id="aplicacion_medida_seguridad_cual" name="aplicacion_medida_seguridad_cual" value="<?= $v('aplicacion_medida_seguridad_cual') ?>"></div>
            <div class="col-12"><label class="form-label" for="observaciones">Observaciones</label><textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?= $v('observaciones') ?></textarea></div>
        </div>
        <h2 class="section-title">Notificación y firmas</h2>
        <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label">Día</label><input class="form-control" type="number" min="1" max="31" name="fecha_notificacion_dia" value="<?= $v('fecha_notificacion_dia') ?>"></div>
            <div class="col-md-3"><label class="form-label">Mes</label><input class="form-control" name="fecha_notificacion_mes" value="<?= $v('fecha_notificacion_mes') ?>"></div>
            <div class="col-md-3"><label class="form-label">Año</label><input class="form-control" type="number" min="1900" max="9999" name="fecha_notificacion_ano" value="<?= $v('fecha_notificacion_ano') ?>"></div>
            <div class="col-md-3"><label class="form-label">Ciudad</label><input class="form-control" name="fecha_notificacion_ciudad" value="<?= $v('fecha_notificacion_ciudad', 'El Carmen de Viboral') ?>"></div>
        </div>
        <div class="row g-3">
            <?php foreach ([
                ['inspector', 'Funcionario que realiza la visita', ['inspector_nombre' => 'Nombre', 'inspector_cedula' => 'Cédula', 'inspector_cargo' => 'Cargo', 'inspector_institucion' => 'Institución']],
                ['establecimiento', 'Representante del establecimiento', ['propietario_nombre' => 'Nombre', 'propietario_cedula' => 'Cédula', 'propietario_cargo' => 'Cargo']]
            ] as [$firmaKey, $tituloFirma, $datosFirma]): ?>
                <div class="col-md-6"><div class="border rounded p-3 h-100"><h3 class="h6 fw-bold text-primary"><?= htmlspecialchars($tituloFirma, ENT_QUOTES, 'UTF-8') ?></h3>
                    <label class="form-label">Firma</label><canvas class="sign-canvas canvas-firma-dispositivo" id="canvas-firma-<?= htmlspecialchars($firmaKey . '-' . $formato, ENT_QUOTES, 'UTF-8') ?>" data-nombre-firma="<?= $firmaKey === 'inspector' ? 'firma_inspector' : 'firma_propietario' ?>" aria-label="Firma <?= htmlspecialchars($tituloFirma, ENT_QUOTES, 'UTF-8') ?>"></canvas>
                    <button class="btn btn-sm btn-outline-secondary mt-2 no-print" type="button" data-limpiar-firma="canvas-firma-<?= htmlspecialchars($firmaKey . '-' . $formato, ENT_QUOTES, 'UTF-8') ?>">Limpiar firma</button>
                    <?php foreach ($datosFirma as $fieldName => $label): ?><div class="mt-2"><label class="form-label" for="<?= htmlspecialchars($fieldName, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label><input class="form-control" id="<?= htmlspecialchars($fieldName, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars($fieldName, ENT_QUOTES, 'UTF-8') ?>" value="<?= $v($fieldName) ?>"></div><?php endforeach; ?>
                </div></div>
            <?php endforeach; ?>
        </div>
        <div class="d-flex justify-content-end flex-wrap gap-2 mt-4 pt-3 border-top no-print">
            <button type="button" class="btn btn-secondary btn-guardar-solo" data-formato="<?= htmlspecialchars($formato, ENT_QUOTES, 'UTF-8') ?>">Guardar</button>
            <button type="button" class="btn btn-primary btn-guardar-exportar" data-formato="<?= htmlspecialchars($formato, ENT_QUOTES, 'UTF-8') ?>">Guardar y exportar PDF</button>
        </div>
    </form>
</main>
<script>
(() => {
    const form = document.getElementById('form-acta-gsa-<?= htmlspecialchars($formato, ENT_QUOTES, 'UTF-8') ?>');
    const blocks = <?= json_encode(array_map(static fn($b) => ['peso' => $b['peso'], 'items' => array_column($b['items'], 0)], $bloques), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const itemWeights = <?= json_encode($ponderaciones, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const allowNa = <?= !empty($formConfig['permite_na']) ? 'true' : 'false' ?>;
    const measure = form.querySelector('[name="aplicacion_medida_seguridad"]');
    const measureDetail = form.querySelector('[name="aplicacion_medida_seguridad_cual"]');
    function recalculate() {
        let total = 0;
        let complete = true;
        let criticalFailure = false;
        Object.entries(blocks).forEach(([number, block]) => {
            let score = 0;
            const counts = { A: 0, AR: 0, I: 0 };
            block.items.forEach(code => {
                const selected = form.querySelector(`[name="eval_${code}"]:checked`);
                if (!selected) { complete = false; return; }
                const rating = selected.value === 'NA' && allowNa ? 'A' : selected.value;
                if (counts[rating] !== undefined) counts[rating]++;
                score += (itemWeights[code] || 0) * (rating === 'A' ? 1 : rating === 'AR' ? .5 : 0);
                if (form.querySelector(`[name="critico_${code}"]`).checked && rating === 'I') criticalFailure = true;
                if (!form.querySelector(`[name="hallazgos_${code}"]`).value.trim()) complete = false;
            });
            total += score;
            const box = form.querySelector(`[data-block="${number}"]`);
            if (box) {
                box.querySelector('[data-count="a"]').textContent = counts.A;
                box.querySelector('[data-count="ar"]').textContent = counts.AR;
                box.querySelector('[data-count="i"]').textContent = counts.I;
                box.querySelector('[data-percentage]').textContent = `${(score / block.peso * 100).toFixed(1)}%`;
            }
        });
        const totalInput = form.querySelector('[name="porcentaje_cumplimiento_total"]');
        const concept = form.querySelector('[name="concepto_sanitario_final"]');
        const percentage = total.toFixed(2);
        const calculatedConcept = criticalFailure ? 'Desfavorable' : total >= 90 ? 'Favorable' : total >= 60 ? 'Favorable con requerimientos' : 'Desfavorable';
        if (totalInput) totalInput.value = complete ? percentage : '';
        if (concept) concept.value = complete ? calculatedConcept : '';
        form.querySelector('[name="porcentaje_total"]').value = complete ? percentage : '';
        const warning = form.querySelector('[data-critical-warning]');
        if (warning) warning.classList.toggle('d-none', !criticalFailure);
        if (criticalFailure && measure) {
            measure.value = 'Sí';
            measureDetail.required = true;
        } else if (measureDetail) {
            measureDetail.required = measure?.value === 'Sí';
        }
    }
    form.addEventListener('input', recalculate);
    form.addEventListener('change', recalculate);
    form.querySelectorAll('[data-limpiar-firma]').forEach(button => {
        button.addEventListener('click', () => {
            const canvas = document.getElementById(button.dataset.limpiarFirma);
            if (canvas) { canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height); canvas.dataset.vacio = 'true'; }
        });
    });
    recalculate();
})();
</script>
<script src="../assets/js/guardar-actas.js"></script>
</body>
</html>
