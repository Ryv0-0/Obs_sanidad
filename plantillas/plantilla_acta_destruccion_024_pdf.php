<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../formatos/firmas_pdf.php';
$data = $_POST;
$id = $_GET['id'] ?? ($data['id'] ?? '');
if (!$data && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $data = json_decode($row['datos_json'], true) ?: [];
}
$products = is_array($data['productos'] ?? null) ? $data['productos'] : [];
foreach ($data as $key => $value) {
    if (preg_match('/^productos\[(\d+)\]\[([a-z0-9_]+)\]$/i', (string) $key, $match)) {
        $products[(int) $match[1]][$match[2]] = $value;
    }
}
ksort($products);
$e = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
$fields = ['acta_numero'=>'Número de acta de aplicación de medida sanitaria','establecimiento'=>'Establecimiento','direccion'=>'Dirección','fecha_visita'=>'Fecha','municipio'=>'Municipio','peso_total_destruccion'=>'Peso total de la destrucción'];
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>FT-GSA-024 · Anexo de destrucción</title><style>body{font:10px Arial;margin:16px;color:#222}.hoja{max-width:1000px;margin:auto}.cab{display:grid;grid-template-columns:65px 1fr 65px;border:1px solid #222;text-align:center;align-items:center;padding:7px}.cab img{max-width:55px;max-height:46px}h1{font-size:14px;color:#143b6e}h2{background:#143b6e;color:#fff;padding:6px;font-size:11px;margin-top:14px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #333;padding:5px;text-align:left;vertical-align:top}th{background:#e5e7eb}.fields th{width:30%}.sign{display:flex;gap:30px;margin-top:45px}.sign div{flex:1;border-top:1px solid;text-align:center;padding-top:6px}.print{text-align:center;margin:14px}@page{size:letter landscape;margin:10mm}@media print{.print{display:none}body{margin:0}}</style></head><body><main class="hoja">
<header class="cab"><img src="../img/logo_izq.jpg" alt="Logo"><div>SECRETARÍA DE SALUD · EL CARMEN DE VIBORAL<h1>FORMATO ANEXO DE DESTRUCCIÓN<br>FT-GSA-024 · MEDIDA SANITARIA DE SEGURIDAD</h1></div><img src="../img/logo_der.jpg" alt="Logo"></header>
<h2>ENCABEZADO Y GENERALIDADES</h2><table class="fields"><?php foreach ($fields as $key=>$label): ?><tr><th><?= $e($label) ?></th><td><?= nl2br($e($data[$key] ?? '')) ?></td></tr><?php endforeach; ?></table>
<h2>DETALLE DE PRODUCTOS A DESTRUIR</h2><table><thead><tr><?php foreach (['Nombre del producto','Presentación comercial','Fecha de vencimiento','Lote','RS / PS / NS','Fabricante','Distribuidor','Cantidad','Motivo o causal de destrucción'] as $label): ?><th><?= $e($label) ?></th><?php endforeach; ?></tr></thead><tbody>
<?php foreach ($products as $product): ?><tr><?php foreach (['nombre','presentacion','fecha_vencimiento','lote','registro_sanitario','fabricante','distribuidor','cantidad','motivo'] as $field): ?><td><?= nl2br($e($product[$field] ?? '')) ?></td><?php endforeach; ?></tr><?php endforeach; ?>
</tbody></table>
<p><strong>Nota:</strong> Para productos que no proceden de fábricas de alimentos, diligenciar únicamente nombre, cantidad y motivo. La custodia temporal queda bajo la absoluta responsabilidad del representante del establecimiento.</p>
<h2>CUSTODIA Y NOTIFICACIÓN</h2><table class="fields"><tr><th>Custodia temporal / observaciones</th><td><?= nl2br($e($data['custodia_temporal'] ?? '')) ?></td></tr><tr><th>Funcionario ETS</th><td><?= $e($data['funcionario_ets'] ?? '') ?> · <?= $e($data['cargo_funcionario_ets'] ?? '') ?></td></tr><tr><th>Representante notificado</th><td><?= $e($data['representante_establecimiento'] ?? '') ?> · Documento: <?= $e($data['documento_representante'] ?? '') ?></td></tr></table>
<div class="sign"><div><?= renderizarFirmaPdf($data, ['firma_inspector', 'firma_funcionario']) ?>Firma · Entidad Territorial de Salud</div><div><?= renderizarFirmaPdf($data, ['firma_propietario', 'firma_establecimiento']) ?>Firma · Representante del establecimiento (notificación)</div></div></main><div class="print"><button onclick="window.print()">Imprimir / Guardar PDF</button></div></body></html>
