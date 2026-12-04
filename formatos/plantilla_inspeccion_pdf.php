<?php
require_once __DIR__ . '/../config.php';

$postData = $_POST;
$id = $_GET['id'] ?? ($postData['id'] ?? '');
if (!$postData && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $decoded = json_decode($row['datos_json'], true);
        if (is_array($decoded)) $postData = $decoded;
    }
}
$e = static function ($value): string {
    if (is_array($value)) $value = implode(', ', array_map(static fn($entry) => is_scalar($entry) ? (string) $entry : '', $value));
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$label = static function (string $key): string {
    $known = [
        'fecha_visita' => 'Fecha de visita',
        'acta_numero' => 'Número de acta',
        'tipo_establecimiento' => 'Tipo de establecimiento',
        'cedula_nit' => 'Cédula / NIT',
        'nit_cedula' => 'Cédula / NIT',
        'numero_inscripcion' => 'Número de inscripción',
        'nombre_comercial' => 'Nombre comercial',
        'matricula_mercantil' => 'Matrícula mercantil',
        'direccion_notificacion' => 'Dirección de notificación',
        'ultima_visita_concepto' => 'Concepto de última visita',
        'ultima_visita_fecha' => 'Fecha de última visita',
        'porcentaje_cumplimiento_ultima' => 'Porcentaje de cumplimiento anterior',
        'motivo_visita' => 'Motivo de la visita',
        'porcentaje_cumplimiento_total' => 'Porcentaje de cumplimiento total',
        'concepto_sanitario_final' => 'Concepto sanitario final',
        'numero_total_muestras' => 'Número total de muestras',
        'numero_acta_toma_muestras' => 'Número de acta de toma de muestras',
        'requerimientos_sanitarios' => 'Requerimientos sanitarios',
        'aplicacion_medida_seguridad' => 'Aplicación de medida de seguridad',
        'observaciones' => 'Observaciones',
        'inspector_nombre' => 'Nombre del funcionario',
        'inspector_cedula' => 'Cédula del funcionario',
        'inspector_cargo' => 'Cargo del funcionario',
        'inspector_institucion' => 'Institución',
        'propietario_nombre' => 'Nombre del representante',
        'propietario_cedula' => 'Cédula del representante',
        'propietario_cargo' => 'Cargo del representante',
    ];
    return $known[$key] ?? ucfirst(str_replace('_', ' ', preg_replace('/\[\d+\]/', '', $key)));
};
$blocks = $printConfig['bloques'] ?? [];
$weights = [];
foreach ($blocks as $block) {
    foreach ($block['items'] as $item) {
        $weights[$item[0]] = (float) $block['peso'] / count($block['items']);
    }
}
$sampleRows = [];
if (is_array($postData['muestras'] ?? null)) {
    foreach ($postData['muestras'] as $index => $sample) {
        if (is_array($sample)) $sampleRows[(int) $index] = $sample;
    }
}
foreach ($postData as $key => $value) {
    if (preg_match('/^muestras\[(\d+)\]\[([a-z0-9_]+)\]$/i', (string) $key, $match)) {
        $sampleRows[(int) $match[1]][$match[2]] = $value;
    }
}
ksort($sampleRows);
$sampleLabels = [
    'orden' => 'N.° de orden',
    'unidades_muestra' => 'No. U/M',
    'codigo_producto' => 'Código de producto',
    'contenido_neto' => 'Contenido neto (gr o cc por unidad)',
    'nombre_producto' => 'Nombre del producto',
    'marca_presentacion' => 'Marca y presentación',
    'temperatura' => 'T°C',
    'tipo_envase' => 'Tipo de envase',
    'lote_vencimiento' => 'N.° de lote / fecha de vencimiento',
    'registro_sanitario' => 'Registro sanitario',
];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $e('FT-GSA-' . $printConfig['codigo'] . ' · ' . $printConfig['titulo']) ?></title>
    <style>
        *{box-sizing:border-box}body{font-family:Arial,Helvetica,sans-serif;font-size:9px;color:#111;margin:0;padding:12px}.sheet{max-width:1000px;margin:0 auto}.header{display:grid;grid-template-columns:68px 1fr 68px;align-items:center;text-align:center;border:1px solid #111;padding:8px}.header img{max-width:58px;max-height:48px}.header h1{font-size:14px;color:#143b6e;margin:6px 0 2px}.header p{margin:0;font-size:9px}.section{background:#143b6e;color:#fff;font-weight:bold;padding:6px 8px;margin:12px 0 0;font-size:10px;text-transform:uppercase}table{width:100%;border-collapse:collapse;margin:0 0 6px}th,td{border:1px solid #333;padding:5px;vertical-align:top;overflow-wrap:anywhere}th{background:#e5e7eb;text-align:left}.fields th{width:29%}.eval th{text-align:center}.eval th:first-child{text-align:left}.center{text-align:center}.muted{color:#555}.signature-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:38px}.signature{border-top:1px solid #222;text-align:center;padding-top:6px;min-height:30px}.signature img{max-width:220px;max-height:55px;display:block;margin:0 auto 4px}.print-tools{text-align:center;margin:12px}@page{size:letter;margin:12mm}@media print{body{padding:0}.print-tools{display:none}.sheet{max-width:none}}
    </style>
</head>
<body>
<main class="sheet">
    <header class="header"><img src="../img/logo_izq.jpg" alt="Logo"><div><p>REPÚBLICA DE COLOMBIA · DEPARTAMENTO DE ANTIOQUIA</p><p>SECRETARÍA DE SALUD MUNICIPAL · EL CARMEN DE VIBORAL</p><h1><?= $e('FT-GSA-' . $printConfig['codigo'] . ' · ' . $printConfig['titulo']) ?></h1></div><img src="../img/logo_der.jpg" alt="Logo"></header>
    <h2 class="section">Datos del formato</h2>
    <table class="fields">
        <?php foreach ($postData as $key => $value):
            if (in_array($key, ['id','formato','porcentaje_total','datos_json','foto_evidencia_b64','muestras'], true)
                || preg_match('/^(eval_|critico_|hallazgos_|ponderacion_|aporte_|conteo_|diagnostico_|criterio_|obligatorio_)/', (string) $key)
                || preg_match('/^muestras\[/', (string) $key)
                || preg_match('/^firma_/', (string) $key)
                || substr((string) $key, -4) === '_b64'
                ) continue;
            ?>
            <tr><th><?= $e($label((string) $key)) ?></th><td><?= nl2br($e($value)) ?></td></tr>
        <?php endforeach; ?>
    </table>

    <?php if ($sampleRows): ?>
        <h2 class="section">Tabla dinámica de muestras</h2>
        <table class="eval"><thead><tr><?php foreach ($sampleLabels as $sampleLabel): ?><th><?= $e($sampleLabel) ?></th><?php endforeach; ?></tr></thead><tbody>
            <?php foreach ($sampleRows as $sample): ?><tr><?php foreach (array_keys($sampleLabels) as $key): ?><td><?= $e($sample[$key] ?? '') ?></td><?php endforeach; ?></tr><?php endforeach; ?>
        </tbody></table>
    <?php endif; ?>

    <?php if ($blocks): ?>
        <h2 class="section">Evaluación y calificaciones</h2>
        <?php $actaTotal = 0.0; foreach ($blocks as $number => $block):
            $score = 0.0; $counts = ['A' => 0, 'AR' => 0, 'I' => 0];
            foreach ($block['items'] as [$code, $itemLabel]) {
                $rating = (string) ($postData['eval_' . $code] ?? '');
                if ($rating === 'NA' && !empty($printConfig['permite_na'])) $rating = 'A';
                if (isset($counts[$rating])) $counts[$rating]++;
                $score += ($weights[$code] ?? 0) * ($rating === 'A' ? 1 : ($rating === 'AR' ? .5 : 0));
            }
            $actaTotal += $score;
        ?>
            <h3 class="section">Bloque <?= (int) $number ?> · <?= $e($block['titulo']) ?> · <?= $e($block['peso']) ?>%</h3>
            <table class="eval"><thead><tr><th>Aspecto</th><th>Calificación</th><th>Crítico</th><th>Ponderación</th><th>Hallazgos</th></tr></thead><tbody>
                <?php foreach ($block['items'] as [$code, $itemLabel]): ?>
                    <tr><td><?= $e($itemLabel) ?></td><td class="center"><?= $e($postData['eval_' . $code] ?? '') ?></td><td class="center"><?= !empty($postData['critico_' . $code]) ? 'Sí' : 'No' ?></td><td class="center"><?= number_format($weights[$code] ?? 0, 2) ?>%</td><td><?= nl2br($e($postData['hallazgos_' . $code] ?? '')) ?></td></tr>
                <?php endforeach; ?>
            </tbody></table>
            <p><strong>Favorables (A):</strong> <?= $counts['A'] ?> · <strong>Requerimientos (AR):</strong> <?= $counts['AR'] ?> · <strong>Desfavorables (I):</strong> <?= $counts['I'] ?> · <strong>% del bloque:</strong> <?= number_format($block['peso'] > 0 ? $score / $block['peso'] * 100 : 0, 1) ?>%</p>
        <?php endforeach; ?>
        <p><strong>Resultado ponderado calculado:</strong> <?= number_format($actaTotal, 2) ?>% · <strong>Concepto:</strong> <?= $e($postData['concepto_sanitario_final'] ?? '') ?></p>
    <?php endif; ?>

    <?php if ($printConfig['codigo'] === '042'): ?>
        <h2 class="section">Lista de chequeo diagnóstica</h2><table class="eval"><thead><tr><th>N.º</th><th>Requisito / numeral</th><th>Resultado</th><th>Obligatorio (*)</th></tr></thead><tbody>
            <?php for ($n = 1; $n <= 65; $n++): ?>
                <tr><td><?= $n ?></td><td><?= $e($postData['criterio_' . $n] ?? 'Numeral ' . $n) ?></td><td><?= $e($postData['diagnostico_' . $n] ?? '') ?></td><td><?= !empty($postData['obligatorio_' . $n]) ? '*' : '' ?></td></tr>
            <?php endfor; ?>
        </tbody></table>
        <p><strong>Resultado de requisitos obligatorios:</strong> <?= $e($postData['resultado_autorizacion'] ?? '') ?></p>
        <p class="muted"><strong>Nota legal:</strong> el establecimiento deberá cumplir los requisitos antes del vencimiento de la Autorización Sanitaria Provisional, de conformidad con el Decreto 1500 de 2007 y el Decreto 1282 de 2016.</p>
    <?php endif; ?>

    <div class="signature-grid">
        <?php foreach (($printConfig['firmas'] ?? [['inspector_nombre','inspector_cedula','inspector_cargo','Firma del funcionario'],['propietario_nombre','propietario_cedula','propietario_cargo','Firma del establecimiento']]) as $signatureIndex => $signature):
            [$nameKey, $idKey, $roleKey, $heading] = $signature;
            $dataKey = $signature[4] ?? '';
            $signatureData = $dataKey !== '' ? ($postData[$dataKey] ?? '') : '';
            if ($signatureData === '') {
                $signatureData = $postData[$signatureIndex === 0 ? 'firma_inspector' : 'firma_propietario'] ?? '';
            }
        ?>
            <div><h3 class="center"><?= $e($heading) ?></h3><?php if (is_string($signatureData) && preg_match('/^data:image\/(?:png|jpeg);base64,/', $signatureData)): ?><img class="signature" src="<?= $e($signatureData) ?>" alt="Firma"><?php endif; ?><div class="signature">Firma</div><p class="center">Nombre: <?= $e($postData[$nameKey] ?? '') ?><br>Cédula: <?= $e($postData[$idKey] ?? '') ?><br>Cargo: <?= $e($postData[$roleKey] ?? '') ?></p></div>
        <?php endforeach; ?>
    </div>
    <p class="muted">Documento generado por el Observatorio de Sanidad Municipal. Verifique la integridad de los datos antes de firmar.</p>
</main>
<div class="print-tools"><button type="button" onclick="window.print()">Imprimir / Guardar PDF</button></div>
<script>window.addEventListener('load',()=>window.print());</script>
</body>
</html>
