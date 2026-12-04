<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/firmas_pdf.php';
$data = $_POST;
$id = $_GET['id'] ?? ($data['id'] ?? '');
if (!$data && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $data = json_decode($row['datos_json'], true) ?: [];
}
$e = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
$criteria = [
    'Descripción clara que no induzca a error sobre la naturaleza o inocuidad.',
    'Ausencia de ilustraciones con propiedades medicinales o preventivas falsas.',
    'Declaración de contenido 100% natural sin aditivos ocultos.',
    'Ausencia de palabras o gráficos que confundan con otro producto.',
    'Nombre que indica la verdadera naturaleza del producto (nombre genérico avalado).',
    'Contiene la lista de ingredientes.',
    'Nombre del producto y contenido neto en la cara principal de exhibición.',
    'Nombre o Razón Social y dirección del fabricante/envasador/reempacador precedido de expresión adecuada.',
    'Producto importado: nombre/razón social y dirección del importador.',
    'Leyendas obligatorias según normatividad vigente.',
    'Información de lote visible, legible e indeleble con palabra "lote" o letra "L".',
    'Fecha de vencimiento y/o duración mínima en orden estricto (DÍA, MES y AÑO según corresponda; sin uso de sticker).',
    'Instrucciones para modo de empleo.',
    'Número de registro sanitario vigente.',
    'Idioma español en rótulo o etiqueta complementaria si está en idioma extranjero.',
    'Declaración de aspartame en lista de ingredientes (si aplica).'
];
$fields = ['acta_numero'=>'Número de acta','ciudad'=>'Ciudad','fecha_visita'=>'Fecha','establecimiento'=>'Establecimiento','producto_nombre'=>'Producto','marca'=>'Marca','fabricante'=>'Fabricante / importador'];
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>FT-GSA-029 · Verificación de rotulado</title><style>body{font:10px Arial;margin:16px;color:#222}.hoja{max-width:900px;margin:auto}.cab{display:grid;grid-template-columns:65px 1fr 65px;border:1px solid #222;text-align:center;align-items:center;padding:7px}.cab img{max-width:55px;max-height:46px}h1{font-size:14px;color:#143b6e}h2{background:#143b6e;color:#fff;padding:6px;font-size:11px;margin-top:14px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #333;padding:5px;text-align:left;vertical-align:top}th{background:#e5e7eb}.fields th{width:28%}.center{text-align:center}.sign{display:flex;gap:25px;margin-top:42px}.sign div{flex:1;border-top:1px solid;text-align:center;padding-top:6px}.print{text-align:center;margin:14px}@page{size:letter;margin:10mm}@media print{.print{display:none}body{margin:0}}</style></head><body><main class="hoja">
<header class="cab"><img src="../img/logo_izq.jpg" alt="Logo"><div>SECRETARÍA DE SALUD · EL CARMEN DE VIBORAL<h1>FORMATO DE VERIFICACIÓN DE ROTULADO<br>FT-GSA-029 · ANEXO ACTA DE VISITA</h1></div><img src="../img/logo_der.jpg" alt="Logo"></header>
<h2>ENCABEZADO Y GENERALIDADES</h2><table class="fields"><?php foreach ($fields as $key=>$label): ?><tr><th><?= $e($label) ?></th><td><?= nl2br($e($data[$key] ?? '')) ?></td></tr><?php endforeach; ?></table>
<h2>ASPECTOS A VERIFICAR</h2><table><thead><tr><th>Aspectos a verificar</th><th class="center">Cumple</th><th class="center">No Cumple</th><th class="center">No Aplica</th><th>Observaciones</th></tr></thead><tbody>
<?php foreach ($criteria as $index=>$criterion): $number=$index+1; $value=(string)($data["criterio_$number"]??''); ?><tr><td><?= $e($criterion) ?></td><td class="center"><?= $value==='C'?'X':'' ?></td><td class="center"><?= $value==='NC'?'X':'' ?></td><td class="center"><?= $value==='NA'?'X':'' ?></td><td><?= nl2br($e($data["observacion_$number"]??'')) ?></td></tr><?php endforeach; ?>
</tbody></table><p><strong>Código:</strong> FT-GSA-029 V:1 F: Marzo 2026</p><div class="sign"><div><?= renderizarFirmaPdf($data, ['firma_inspector', 'firma_funcionario']) ?><?= $e($data['funcionario_nombre']??'') ?><br>Firma · Funcionario ETS<br><?= $e($data['funcionario_documento']??'') ?> · <?= $e($data['funcionario_cargo']??'') ?></div><div><?= renderizarFirmaPdf($data, ['firma_propietario', 'firma_responsable']) ?><?= $e($data['responsable_nombre']??'') ?><br>Firma · Responsable del establecimiento<br><?= $e($data['responsable_documento']??'') ?> · <?= $e($data['responsable_cargo']??'') ?></div></div></main><div class="print"><button onclick="window.print()">Imprimir / Guardar PDF</button></div></body></html>
