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
        'La informaciÃ³n nutricional y las declaraciones son veraces y no inducen a error sobre el contenido nutricional o propiedades curativas.',
    ],
    'Especificaciones de la Tabla de InformaciÃ³n Nutricional' => [
        'La tabla presenta el tÃ­tulo requerido.',
        'La tipografÃ­a es Arial o Helvetica y tiene tamaÃ±o mÃ­nimo de 10 puntos.',
        'Los nutrientes clave se presentan en negrilla.',
        'La informaciÃ³n estÃ¡ agrupada en un recuadro visible que ocupa al menos el 25% del Ã¡rea disponible.',
        'Los nutrientes aparecen en el orden establecido por la regulaciÃ³n.',
        'Las unidades de medida y el tamaÃ±o de las porciones cumplen las especificaciones.',
    ],
    'Etiquetado frontal de advertencia' => [
        'Los valores que superan los umbrales de la Tabla 17 llevan el sello de advertencia correspondiente.',
        'Los sellos estÃ¡n ubicados en el tercio superior derecho de la cara principal de exhibiciÃ³n.',
        'El sello tiene forma octagonal, fondo negro, borde blanco y el texto â€œEXCESO ENâ€ o â€œCONTIENE EDULCORANTESâ€, segÃºn aplique.',
        'El sello incluye la palabra â€œMINSALUDâ€.',
        'Los sellos estÃ¡n impresos de forma indeleble.',
    ],
    'Declaraciones de propiedades nutricionales' => [
        'Las declaraciones de nutrientes cumplen las condiciones y lÃ­mites normativos.',
        'El descriptor â€œlibre deâ€ se usa conforme a los requisitos aplicables.',
        'El descriptor â€œbajo enâ€ se usa conforme a los requisitos aplicables.',
        'El descriptor â€œexcelente fuenteâ€ se usa conforme a los requisitos aplicables.',
        'El descriptor â€œbuena fuenteâ€ se usa conforme a los requisitos aplicables.',
        'El descriptor â€œfortificadoâ€ se usa conforme a los requisitos aplicables.',
    ],
    'ComparaciÃ³n de nutrientes y No AdiciÃ³n' => [
        'Las declaraciones comparativas â€œreducido enâ€ y â€œlightâ€ cumplen los requisitos aplicables.',
        'La declaraciÃ³n â€œsin azÃºcares aÃ±adidosâ€ cumple los requisitos aplicables.',
        'La declaraciÃ³n â€œsin sal/sodio aÃ±adidoâ€ cumple los requisitos aplicables.',
    ],
    'Declaraciones de propiedades de salud y Sello Positivo' => [
        'Las declaraciones de propiedades de salud cumplen los requisitos normativos.',
        'El Sello Positivo se presenta en la forma de visto bueno establecida.',
        'El producto cumple los contenidos mÃ¡ximos de sodio para el uso del Sello Positivo.',
        'El producto cumple los contenidos mÃ¡ximos de azÃºcares aÃ±adidos para el uso del Sello Positivo.',
        'El producto cumple los contenidos mÃ¡ximos de grasas saturadas para el uso del Sello Positivo.',
    ],
];
$authorizationTypes = ['Registro Sanitario', 'Permiso Sanitario', 'NotificaciÃ³n Sanitaria'];
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FT-GSA-091 Â· VerificaciÃ³n de etiquetado nutricional y frontal</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css"><style>body{background:#f1f5f9}.form-shell{max-width:1200px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:26px 0 16px}.criterion{min-width:390px}</style></head>
<body><main class="form-shell"><a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver a formatos</a><header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-091 Â· VerificaciÃ³n de etiquetado nutricional y frontal</h1><div class="small">ResoluciÃ³n 810 de 2021 Â· ResoluciÃ³n 2492 de 2022 Â· ResoluciÃ³n 254 de 2023 Â· V: 1 Â· F: Mayo 2026</div></header>
<form id="form-acta-gsa-091" action="../plantillas/plantilla_acta_091_pdf.php" method="POST" target="_blank" data-edicion="<?= htmlspecialchars(json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="formato" value="091"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
<h2 class="section-title">Entidad territorial y datos del producto</h2><div class="row g-3">
<div class="col-md-6"><label class="form-label">Nombre de la Entidad Territorial de Salud</label><input class="form-control" name="entidad_salud" value="<?= $v('entidad_salud', 'SecretarÃ­a de Salud Â· El Carmen de Viboral') ?>"></div><div class="col-md-6"><label class="form-label">Fecha de verificaciÃ³n</label><input type="date" class="form-control" name="fecha_visita" value="<?= $v('fecha_visita', date('Y-m-d')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Nombre del producto</label><input class="form-control" name="producto_nombre" value="<?= $v('producto_nombre') ?>" required></div><div class="col-md-6"><label class="form-label">PresentaciÃ³n comercial</label><input class="form-control" name="presentacion_comercial" value="<?= $v('presentacion_comercial') ?>"></div>
<div class="col-md-6"><label class="form-label">Tipo de autorizaciÃ³n de comercializaciÃ³n</label><select class="form-select" name="tipo_autorizacion"><option value="">Seleccione</option><?php foreach ($authorizationTypes as $option): ?><option value="<?= $option ?>"<?= ($data['tipo_autorizacion'] ?? '') === $option ? ' selected' : '' ?>><?= $option ?></option><?php endforeach; ?></select></div><div class="col-md-6"><label class="form-label">NÃºmero de autorizaciÃ³n sanitaria</label><input class="form-control" name="autorizacion_numero" value="<?= $v('autorizacion_numero') ?>"></div>
<div class="col-md-6"><label class="form-label">Establecimiento donde se verifica</label><input class="form-control" name="establecimiento" value="<?= $v('establecimiento') ?>"></div><div class="col-md-6"><label class="form-label">Marca / fabricante</label><input class="form-control" name="marca_fabricante" value="<?= $v('marca_fabricante') ?>"></div>
</div><h2 class="section-title">Criterios de evaluaciÃ³n</h2><p class="text-muted">Seleccione C (Cumple), NC (No cumple) o NA (No aplica) para cada criterio.</p>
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
<?php foreach (['funcionario_nombre'=>'Nombre del funcionario','funcionario_documento'=>'Documento de identidad','funcionario_cargo'=>'Cargo','funcionario_institucion'=>'InstituciÃ³n','funcionario_telefono'=>'TelÃ©fono','funcionario_correo'=>'Correo electrÃ³nico','responsable_nombre'=>'Nombre del responsable del establecimiento','responsable_documento'=>'Documento del responsable','responsable_cargo'=>'Cargo del responsable'] as $key=>$label): ?><div class="col-md-4"><label class="form-label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label><input class="form-control" name="<?= $key ?>" value="<?= $v($key) ?>"></div><?php endforeach; ?></div>
<div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top"><button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="091"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)</button><button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="091"><i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF</button></div></form></main>
<script src=../assets/js/guardar-actas.js></script>
</body></html>

