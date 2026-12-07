<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/codificacion_formatos.php';
$data = [];
$id = $_GET['id'] ?? '';
if ($id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $data = json_decode($row['datos_json'], true) ?: [];
}
$v = static function (string $key, string $default = '') use ($data): string {
    $value = $data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$criteria = [
    'Requisitos generales' => [
        'La información nutricional y las declaraciones son veraces y no inducen a error sobre el contenido nutricional o propiedades curativas.',
    ],
    'Especificaciones de la Tabla de Información Nutricional' => [
        'La tabla presenta el título requerido.',
        'La tipografía es Arial o Helvetica y tiene tamaño mínimo de 10 puntos.',
        'Los nutrientes clave se presentan en negrilla.',
        'La información está agrupada en un recuadro visible que ocupa al menos el 25% del área disponible.',
        'Los nutrientes aparecen en el orden establecido por la regulación.',
        'Las unidades de medida y el tamaño de las porciones cumplen las especificaciones.',
    ],
    'Etiquetado frontal de advertencia' => [
        'Los valores que superan los umbrales de la Tabla 17 llevan el sello de advertencia correspondiente.',
        'Los sellos están ubicados en el tercio superior derecho de la cara principal de exhibición.',
        'El sello tiene forma octagonal, fondo negro, borde blanco y el texto “EXCESO EN” o “CONTIENE EDULCORANTES”, según aplique.',
        'El sello incluye la palabra “MINSALUD”.',
        'Los sellos están impresos de forma indeleble.',
    ],
    'Declaraciones de propiedades nutricionales' => [
        'Las declaraciones de nutrientes cumplen las condiciones y límites normativos.',
        'El descriptor “libre de” se usa conforme a los requisitos aplicables.',
        'El descriptor “bajo en” se usa conforme a los requisitos aplicables.',
        'El descriptor “excelente fuente” se usa conforme a los requisitos aplicables.',
        'El descriptor “buena fuente” se usa conforme a los requisitos aplicables.',
        'El descriptor “fortificado” se usa conforme a los requisitos aplicables.',
    ],
    'Comparación de nutrientes y No Adición' => [
        'Las declaraciones comparativas “reducido en” y “light” cumplen los requisitos aplicables.',
        'La declaración “sin azúcares añadidos” cumple los requisitos aplicables.',
        'La declaración “sin sal/sodio añadido” cumple los requisitos aplicables.',
    ],
    'Declaraciones de propiedades de salud y Sello Positivo' => [
        'Las declaraciones de propiedades de salud cumplen los requisitos normativos.',
        'El Sello Positivo se presenta en la forma de visto bueno establecida.',
        'El producto cumple los contenidos máximos de sodio para el uso del Sello Positivo.',
        'El producto cumple los contenidos máximos de azúcares añadidos para el uso del Sello Positivo.',
        'El producto cumple los contenidos máximos de grasas saturadas para el uso del Sello Positivo.',
    ],
];
$authorizationTypes = ['Registro Sanitario', 'Permiso Sanitario', 'Notificación Sanitaria'];
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FT-GSA-091 · Verificación de etiquetado nutricional y frontal</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css"><style>body{background:#f1f5f9}.form-shell{max-width:1200px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:26px 0 16px}.criterion{min-width:390px}</style></head>
<body><main class="form-shell"><a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">← Volver a formatos</a><header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-091 · Verificación de etiquetado nutricional y frontal</h1><div class="small">Resolución 810 de 2021 · Resolución 2492 de 2022 · Resolución 254 de 2023 · V: 1 · F: Mayo 2026</div></header>
<form id="form-acta-gsa-091" action="../plantillas/plantilla_acta_091_pdf.php" method="POST" target="_blank" data-edicion="<?= htmlspecialchars(json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="formato" value="091"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
<h2 class="section-title">Entidad territorial y datos del producto</h2><div class="row g-3">
<div class="col-md-6"><label class="form-label">Nombre de la Entidad Territorial de Salud</label><input class="form-control" name="entidad_salud" value="<?= $v('entidad_salud', 'Secretaría de Salud · El Carmen de Viboral') ?>"></div><div class="col-md-6"><label class="form-label">Fecha de verificación</label><input type="date" class="form-control" name="fecha_visita" value="<?= $v('fecha_visita', date('Y-m-d')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Nombre del producto</label><input class="form-control" name="producto_nombre" value="<?= $v('producto_nombre') ?>" required></div><div class="col-md-6"><label class="form-label">Presentación comercial</label><input class="form-control" name="presentacion_comercial" value="<?= $v('presentacion_comercial') ?>"></div>
<div class="col-md-6"><label class="form-label">Tipo de autorización de comercialización</label><select class="form-select" name="tipo_autorizacion"><option value="">Seleccione</option><?php foreach ($authorizationTypes as $option): ?><option value="<?= $option ?>"<?= ($data['tipo_autorizacion'] ?? '') === $option ? ' selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">Número de autorización sanitaria</label><input class="form-control" name="autorizacion_numero" value="<?= $v('autorizacion_numero') ?>"></div>
<div class="col-md-6"><label class="form-label">Establecimiento donde se verifica</label><input class="form-control" name="establecimiento" value="<?= $v('establecimiento') ?>"></div><div class="col-md-6"><label class="form-label">Marca / fabricante</label><input class="form-control" name="marca_fabricante" value="<?= $v('marca_fabricante') ?>"></div>
</div><h2 class="section-title">Criterios de evaluación</h2><p class="text-muted">Seleccione C (Cumple), NC (No cumple) o NA (No aplica) para cada criterio.</p>
<?php $groupNumber = 0; foreach ($criteria as $group=>$items): $groupNumber++; ?><h3 class="h6 fw-bold mt-4"><?= htmlspecialchars($group, ENT_QUOTES, 'UTF-8') ?></h3><div class="table-responsive"><table class="table table-bordered table-sm align-middle"><thead class="table-light"><tr><th>Criterio</th><th class="text-center">C</th><th class="text-center">NC</th><th class="text-center">NA</th><th>Observaciones</th></tr></thead><tbody>
<?php
foreach ($items as $index=>$criterion):
    $number = $index + 1;
    $field = "criterio_{$groupNumber}_{$number}";
    $selected = (string) ($data[$field] ?? '');
?>
<tr><td class="criterion"><?= htmlspecialchars($criterion, ENT_QUOTES, 'UTF-8') ?></td><?php foreach (['C','NC','NA'] as $choice): ?><td class="text-center"><input class="form-check-input" type="radio" name="<?= $field ?>" value="<?= $choice ?>" aria-label="<?= $choice ?>"<?= $selected === $choice ? ' checked' : '' ?>></td><?php endforeach; ?><td><textarea class="form-control form-control-sm" name="observacion_<?= $groupNumber ?>_<?= $number ?>" rows="2"><?= $v("observacion_{$groupNumber}_{$number}") ?></textarea></td></tr><?php endforeach; ?>
</tbody></table></div><?php endforeach; ?>
<h2 class="section-title">Observaciones y funcionario responsable</h2><div class="row g-3"><div class="col-12"><label class="form-label">Observaciones generales</label><textarea class="form-control" name="observaciones_generales" rows="4"><?= $v('observaciones_generales') ?></textarea></div>
<?php foreach (['funcionario_nombre'=>'Nombre del funcionario','funcionario_documento'=>'Documento de identidad','funcionario_cargo'=>'Cargo','funcionario_institucion'=>'Institución','funcionario_telefono'=>'Teléfono','funcionario_correo'=>'Correo electrónico','responsable_nombre'=>'Nombre del responsable del establecimiento','responsable_documento'=>'Documento del responsable','responsable_cargo'=>'Cargo del responsable'] as $key=>$label): ?><div class="col-md-4"><label class="form-label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label><input class="form-control" name="<?= $key ?>" value="<?= $v($key) ?>"></div><?php endforeach; ?></div>
<div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top"><button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="091"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)</button><button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="091"><i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF</button></div></form></main>
<script src=../assets/js/guardar-actas.js></script>
</body></html>

