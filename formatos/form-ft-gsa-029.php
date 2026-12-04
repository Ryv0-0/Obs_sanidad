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
$v = static function (string $key, string $default = '') use ($data): string { return htmlspecialchars(is_scalar($data[$key] ?? $default) ? (string) ($data[$key] ?? $default) : '', ENT_QUOTES, 'UTF-8'); };
$criteria = [
    'DescripciÃ³n clara que no induzca a error sobre la naturaleza o inocuidad.',
    'Ausencia de ilustraciones con propiedades medicinales o preventivas falsas.',
    'DeclaraciÃ³n de contenido 100% natural sin aditivos ocultos.',
    'Ausencia de palabras o grÃ¡ficos que confundan con otro producto.',
    'Nombre que indica la verdadera naturaleza del producto (nombre genÃ©rico avalado).',
    'Contiene la lista de ingredientes.',
    'Nombre del producto y contenido neto en la cara principal de exhibiciÃ³n.',
    'Nombre o RazÃ³n Social y direcciÃ³n del fabricante/envasador/reempacador precedido de expresiÃ³n adecuada.',
    'Producto importado: nombre/razÃ³n social y direcciÃ³n del importador.',
    'Leyendas obligatorias segÃºn normatividad vigente.',
    'InformaciÃ³n de lote visible, legible e indeleble con palabra "lote" o letra "L".',
    'Fecha de vencimiento y/o duraciÃ³n mÃ­nima en orden estricto (DÃA, MES y AÃ‘O segÃºn corresponda; sin uso de sticker).',
    'Instrucciones para modo de empleo.',
    'NÃºmero de registro sanitario vigente.',
    'Idioma espaÃ±ol en rÃ³tulo o etiqueta complementaria si estÃ¡ en idioma extranjero.',
    'DeclaraciÃ³n de aspartame en lista de ingredientes (si aplica).'
];
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FT-GSA-029 Â· VerificaciÃ³n de rotulado</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css"><style>body{background:#f1f5f9}.form-shell{max-width:1200px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:26px 0 16px}.criterion{min-width:300px}</style></head><body><main class="form-shell">
<a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver a formatos</a><header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-029 Â· Formato de verificaciÃ³n de rotulado</h1><div class="small">Anexo al acta de visita Â· CÃ³digo: FT-GSA-029 V:1 F: Marzo 2026</div></header>
<form id="form-acta-gsa-029" data-edicion="<?= htmlspecialchars(json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="formato" value="029"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
<h2 class="section-title">Encabezado y generalidades</h2><div class="row g-3"><div class="col-md-4"><label class="form-label">Ciudad</label><input class="form-control" name="ciudad" value="<?= $v('ciudad','El Carmen de Viboral') ?>"></div><div class="col-md-4"><label class="form-label">Fecha</label><input type="date" class="form-control" name="fecha_visita" value="<?= $v('fecha_visita',date('Y-m-d')) ?>" required></div><div class="col-md-4"><label class="form-label">Nombre del establecimiento</label><input class="form-control" name="establecimiento" value="<?= $v('establecimiento') ?>" required></div><div class="col-md-6"><label class="form-label">Nombre del producto</label><input class="form-control" name="producto_nombre" value="<?= $v('producto_nombre') ?>" required></div><div class="col-md-3"><label class="form-label">Marca</label><input class="form-control" name="marca" value="<?= $v('marca') ?>"></div><div class="col-md-3"><label class="form-label">Fabricante / importador</label><input class="form-control" name="fabricante" value="<?= $v('fabricante') ?>"></div></div>
<h2 class="section-title">Aspectos a verificar</h2><div class="table-responsive"><table class="table table-bordered align-middle"><thead class="table-light"><tr><th>Aspectos a verificar</th><th class="text-center">Cumple</th><th class="text-center">No Cumple</th><th class="text-center">No Aplica</th><th>Observaciones</th></tr></thead><tbody>
<?php foreach ($criteria as $index => $criterion): $number = $index + 1; $selected = (string) ($data["criterio_$number"] ?? ''); ?><tr><td class="criterion"><?= htmlspecialchars($criterion, ENT_QUOTES, 'UTF-8') ?></td><?php foreach (['C','NC','NA'] as $choice): ?><td class="text-center"><input class="form-check-input" type="radio" name="criterio_<?= $number ?>" value="<?= $choice ?>" aria-label="<?= $choice ?>"<?= $selected === $choice ? ' checked' : '' ?>></td><?php endforeach; ?><td><input class="form-control form-control-sm" name="observacion_<?= $number ?>" value="<?= $v("observacion_$number") ?>"></td></tr><?php endforeach; ?>
</tbody></table></div>
<h2 class="section-title">Firmas</h2><div class="row g-3"><div class="col-md-4"><label class="form-label">Funcionario de la Entidad Territorial</label><input class="form-control" name="funcionario_nombre" value="<?= $v('funcionario_nombre') ?>"></div><div class="col-md-4"><label class="form-label">Documento de identidad</label><input class="form-control" name="funcionario_documento" value="<?= $v('funcionario_documento') ?>"></div><div class="col-md-4"><label class="form-label">Cargo</label><input class="form-control" name="funcionario_cargo" value="<?= $v('funcionario_cargo') ?>"></div><div class="col-md-4"><label class="form-label">Responsable del establecimiento</label><input class="form-control" name="responsable_nombre" value="<?= $v('responsable_nombre') ?>"></div><div class="col-md-4"><label class="form-label">Documento de identidad</label><input class="form-control" name="responsable_documento" value="<?= $v('responsable_documento') ?>"></div><div class="col-md-4"><label class="form-label">Cargo</label><input class="form-control" name="responsable_cargo" value="<?= $v('responsable_cargo') ?>"></div></div>
<div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-success btn-guardar-solo" data-formato="029">Guardar</button><button type="button" class="btn btn-primary btn-guardar-exportar" data-formato="029">Guardar y exportar PDF</button></div></form></main>
<script src=../assets/js/guardar-actas.js></script>
</body></html>

