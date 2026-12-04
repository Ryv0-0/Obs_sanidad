<?php
require_once __DIR__ . '/../config.php';
$data = [];
$id = $_GET['id'] ?? '';
if ($id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $data = json_decode($row['datos_json'], true) ?: [];
}
$planRows = is_array($data['plan'] ?? null) ? $data['plan'] : [];
foreach ($planRows as $index => $row) {
    if (!is_array($row)) continue;
    foreach ($row as $field => $value) $data["plan[$index][$field]"] = $value;
}
$v = static function (string $key, string $default = '') use ($data): string {
    $value = $data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$identificacion = [
    'municipio' => ['Municipio', 'text', 'El Carmen de Viboral'],
    'fecha_visita' => ['Fecha', 'date', date('Y-m-d')],
    'evento_hhs' => ['Evento HHS', 'text', ''],
    'visita_numero' => ['Visita N.°', 'text', ''],
    'duracion' => ['Duración de la visita', 'text', ''],
    'area_m2' => ['Área (m²)', 'number', ''],
    'habitaciones' => ['Número de habitaciones', 'number', ''],
    'adhesivo_numero' => ['Adhesivo N.°', 'text', ''],
    'tipo_sujeto' => ['Tipo de sujeto', 'text', ''],
    'razon_social' => ['Nombre o razón social', 'text', ''],
    'nit_mercantil' => ['NIT o número mercantil', 'text', ''],
    'direccion' => ['Dirección', 'text', ''],
    'telefono' => ['Teléfono / celular', 'tel', ''],
    'fax' => ['Fax', 'text', ''],
    'representante_legal' => ['Representante legal', 'text', ''],
    'propietario' => ['Propietario', 'text', ''],
    'administrador' => ['Administrador', 'text', ''],
    'total_empleados' => ['Total empleados', 'number', ''],
    'profesionales' => ['Profesionales', 'number', ''],
    'operarios' => ['Operarios', 'number', ''],
    'administrativos' => ['Administrativos', 'number', ''],
    'barrio_vereda_corregimiento' => ['Barrio / vereda / corregimiento', 'text', ''],
    'zona' => ['Zona', 'text', ''],
    'fecha_ultima_visita' => ['Fecha de última visita', 'date', ''],
    'concepto_ultima_visita' => ['Concepto emitido en última visita', 'text', ''],
    'evento_numero' => ['Evento N.°', 'text', ''],
    'email' => ['E-mail', 'email', ''],
    'funcionario_nombre' => ['Funcionario', 'text', ''],
    'funcionario_cedula' => ['Cédula del funcionario', 'text', ''],
    'funcionario_nombre_2' => ['Segundo funcionario', 'text', ''],
    'funcionario_cedula_2' => ['Cédula del segundo funcionario', 'text', ''],
];
$criterios = [
    'Condiciones generales' => [
        'Ubicación del establecimiento y alejamiento de botaderos.',
        'Diseño que impida el ingreso y proliferación de roedores e insectos.',
        'Separación física de áreas y actividades incompatibles.',
        'Ausencia de objetos en desuso.',
        'Sifones con rejillas de protección.',
        'Redes eléctricas aisladas y protegidas.',
        'Paredes en buen estado y de fácil limpieza.',
        'Pisos en buen estado y de fácil limpieza.',
        'Techos en buen estado y de fácil limpieza.',
        'Ausencia de animales domésticos.',
        'Iluminación adecuada.',
        'Ventilación adecuada.',
        'Avisos informativos y señalización requeridos.',
        'Prohibición de elementos para fumar conforme a la Ley 1335 de 2009.',
    ],
    'Condiciones de saneamiento' => [
        'Disponibilidad de agua potable y presión suficiente.',
        'Tanque de almacenamiento de agua limpio y protegido.',
        'Servicios sanitarios suficientes y dotados.',
        'Productos químicos rotulados y almacenados de forma segura.',
        'Procedimientos de limpieza y desinfección.',
        'Área y elemento lava escobas.',
        'Almacenamiento adecuado de basuras.',
        'Recipientes para residuos con bolsa y tapa.',
        'Control integral de plagas.',
    ],
    'Zona de lavandería y de ropas' => [
        'Áreas de lavado con techos, paredes y pisos antideslizantes.',
        'Secado y planchado sin riesgo de contaminación.',
        'Almacenamiento protegido de lencería limpia.',
    ],
    'Características del área física de habitaciones' => [
        'Techos de habitaciones en buen estado y limpios.',
        'Pisos de habitaciones en buen estado y limpios.',
        'Paredes de habitaciones en buen estado y limpias.',
        'Mobiliario en contacto con el cuerpo, limpio y en buen estado.',
        'Colchones y almohadas limpios y sin manchas.',
        'Forros de protección en colchones y almohadas.',
        'Lencería limpia y protegida.',
    ],
    'Manejo de emergencias' => [
        'Documentación de procedimientos para la atención de emergencias.',
        'Extintores recargados, accesibles y señalizados.',
        'Botiquín de primeros auxilios dotado.',
        'Ruta de evacuación y salidas de emergencia señalizadas según la Resolución 1016 de 1989.',
    ],
];
$opciones = ['' => 'Seleccione', 'C' => 'Cumple (2)', 'P' => 'Cumple parcialmente (1)', 'NC' => 'No cumple (0)', 'NA' => 'No aplica', 'NO' => 'No observado'];
$medidasSeleccionadas = (array) ($data['medidas_sanitarias'] ?? $data['medidas_sanitarias[]'] ?? []);
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FT-GSA-044 · Visita a hospedajes</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css"><style>body{background:#f1f5f9}.form-shell{max-width:1200px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:26px 0 16px}.criterion{min-width:360px}</style></head>
<body><main class="form-shell"><a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">← Volver a formatos</a><header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-044 · Acta de visita a hoteles, moteles, residencias y hospedajes</h1><div class="small">Evaluación sanitaria · Ley 09 de 1979 y normas aplicables</div></header>
<form id="form-acta-gsa-044" action="../plantillas/plantilla_acta_044_pdf.php" method="POST" target="_blank" data-edicion="<?= htmlspecialchars(json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="formato" value="044"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
<h2 class="section-title">Encabezado e información del establecimiento</h2><div class="row g-3">
<?php foreach ($identificacion as $key => [$label, $type, $default]): ?><div class="col-md-4"><label class="form-label" for="<?= $key ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label><input id="<?= $key ?>" class="form-control" type="<?= $type ?>" name="<?= $key ?>" value="<?= $v($key, $default) ?>"<?= $type === 'number' ? ' min="0" step="any"' : '' ?>></div><?php endforeach; ?>
</div>
<h2 class="section-title">Ítems a evaluar</h2><p class="text-muted">C = Cumple (2); cumple parcialmente = 1; no cumple = 0; NA = No aplica; NO = No observado.</p>
<?php $itemNumber = 0; foreach ($criterios as $grupo => $items): ?><h3 class="h6 mt-4 fw-bold"><?= htmlspecialchars($grupo, ENT_QUOTES, 'UTF-8') ?></h3><div class="table-responsive"><table class="table table-bordered table-sm align-middle"><thead class="table-light"><tr><th>Ítem</th><th>Criterio de verificación</th><th style="min-width:190px">Calificación</th><th style="min-width:220px">Observaciones</th></tr></thead><tbody>
<?php foreach ($items as $item): $itemNumber++; $key = 'evaluacion_' . $itemNumber; $esBinario = preg_match('/plagas|contaminaci[oó]n cruzada/i', $item) === 1; $opcionesItem = $esBinario ? ['' => 'Seleccione', 'A' => 'A (Cumple)', 'I' => 'I (No cumple)'] : $opciones; $valorItem = (string) ($data[$key] ?? ''); if ($esBinario && $valorItem !== '') $valorItem = $valorItem === 'C' ? 'A' : 'I'; ?><tr><td><?= $itemNumber ?></td><td class="criterion"><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></td><td><select class="form-select form-select-sm" name="<?= $key ?>"><?php foreach ($opcionesItem as $value => $label): ?><option value="<?= $value ?>"<?= $valorItem === $value ? ' selected' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></td><td><textarea class="form-control form-control-sm" name="observacion_<?= $itemNumber ?>" rows="2"><?= $v('observacion_' . $itemNumber) ?></textarea></td></tr><?php endforeach; ?>
</tbody></table></div><?php endforeach; ?>
<h2 class="section-title">Concepto, exigencias y cierre</h2><div class="row g-3">
<div class="col-md-4"><label class="form-label">Concepto de la visita</label><select class="form-select" name="concepto_visita"><option value="">Seleccione</option><?php foreach (['Favorable','Condicionado','Desfavorable'] as $opcion): ?><option<?= ($data['concepto_visita'] ?? '') === $opcion ? ' selected' : '' ?>><?= $opcion ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label">Plazo concedido</label><input class="form-control" name="plazo_concedido" value="<?= $v('plazo_concedido') ?>"></div><div class="col-md-4"><label class="form-label">Exigencias (numerales)</label><input class="form-control" name="exigencias_numerales" value="<?= $v('exigencias_numerales') ?>"></div>
<div class="col-12"><label class="form-label">Medidas sanitarias aplicadas</label><div class="d-flex flex-wrap gap-3"><?php foreach (['Decomiso','Congelación','Clausura temporal','Suspensión de actividades'] as $medida): ?><label class="form-check"><input class="form-check-input" type="checkbox" name="medidas_sanitarias[]" value="<?= $medida ?>"<?= in_array($medida, $medidasSeleccionadas, true) ? ' checked' : '' ?>> <?= $medida ?></label><?php endforeach; ?></div></div>
<div class="col-12"><label class="form-label">Observaciones del establecimiento</label><textarea class="form-control" name="observaciones_establecimiento" rows="3"><?= $v('observaciones_establecimiento') ?></textarea></div>
<div class="col-12"><h3 class="h6 fw-bold mt-3">Plan de mejoramiento</h3><div class="table-responsive"><table class="table table-bordered align-middle"><thead class="table-light"><tr><th>Requerimiento</th><th>Acción</th><th>Responsable</th><th>Fecha inicial</th><th>Fecha final</th></tr></thead><tbody><?php for ($i = 0; $i < 3; $i++): ?><tr><?php foreach (['requerimiento','accion','responsable','fecha_inicio','fecha_fin'] as $campo): ?><td><input class="form-control form-control-sm" name="plan[<?= $i ?>][<?= $campo ?>]" value="<?= $v("plan[$i][$campo]") ?>"></td><?php endforeach; ?></tr><?php endfor; ?></tbody></table></div></div>
<div class="col-md-6"><label class="form-label">Funcionario que realiza la visita</label><input class="form-control" name="funcionario_visita" value="<?= $v('funcionario_visita') ?>"></div><div class="col-md-6"><label class="form-label">Cédula del funcionario</label><input class="form-control" name="funcionario_cedula" value="<?= $v('funcionario_cedula') ?>"></div>
<div class="col-md-6"><label class="form-label">Nombre de quien atiende</label><input class="form-control" name="persona_atiende" value="<?= $v('persona_atiende') ?>"></div><div class="col-md-6"><label class="form-label">Cédula de quien atiende</label><input class="form-control" name="persona_atiende_cedula" value="<?= $v('persona_atiende_cedula') ?>"></div>
</div><div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top"><button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="044"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)</button><button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="044"><i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF</button></div></form></main>
<script src="../assets/js/guardar-actas.js"></script></body></html>
