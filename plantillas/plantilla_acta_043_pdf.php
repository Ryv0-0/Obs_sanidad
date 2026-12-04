<?php
require_once __DIR__ . '/../config.php';
$data = $_POST;
$id = $_GET['id'] ?? ($data['id'] ?? '');
if (!$data && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $data = json_decode($row['datos_json'], true) ?: [];
}
$e = static function ($value): string {
    if (is_array($value)) $value = implode(', ', array_map('strval', $value));
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$fields = [
    'ciudad'=>'Ciudad','fecha_acta'=>'Fecha','num_acta'=>'Número de acta','entidad_salud'=>'Entidad Territorial de Salud',
    'propietario_nombre'=>'Nombre del propietario','propietario_tipo_doc'=>'Tipo de identificación del propietario','propietario_num_doc'=>'Documento del propietario',
    'propietario_telefono'=>'Teléfono del propietario','propietario_email'=>'Correo del propietario','propietario_direccion'=>'Dirección del propietario',
    'propietario_municipio'=>'Municipio de domicilio','propietario_depto'=>'Departamento de domicilio','conductor_nombre'=>'Nombre del conductor',
    'conductor_tipo_doc'=>'Tipo de identificación del conductor','conductor_num_doc'=>'Documento del conductor','vehiculo_placa'=>'Placa del transporte',
    'vehiculo_num_inscripcion'=>'Número de inscripción','vehiculo_unidad_tipo'=>'Unidad de transporte','vehiculo_placa_remolque'=>'Placa de remolque / semirremolque',
    'vehiculo_autorizacion_sanitaria'=>'Autorización sanitaria de transporte','vehiculo_isotermo'=>'Aislamiento térmico','vehiculo_unidad_frio'=>'Unidad de frío',
    'producto_transporta[]'=>'Productos transportados','producto_otra_especie'=>'Otra especie','horario_dias_operacion'=>'Horario y días de operación',
    'numero_trabajadores'=>'Número de trabajadores','temperatura_bovinos'=>'Temperatura registrada para bovinos / bufalinos (°C)',
    'temperatura_porcinos'=>'Temperatura registrada para porcinos (°C)','temperatura_aves'=>'Temperatura registrada para aves (°C)',
    'ultima_visita_fecha'=>'Fecha de última visita','ultima_visita_concepto'=>'Concepto de última visita',
    'ultima_visita_porcentaje'=>'Porcentaje de cumplimiento anterior','motivo_visita'=>'Motivo de la visita','muestras_tomadas'=>'Muestras tomadas',
    'requerimientos_sanitarios'=>'Requerimientos sanitarios','medida_sanitaria_aplica'=>'Aplicación de medida sanitaria de seguridad',
    'medida_sanitaria_cual'=>'Medida sanitaria aplicada','obs_autoridad_sanitaria'=>'Observaciones de la autoridad sanitaria',
    'obs_responsable_vehiculo'=>'Observaciones del responsable del vehículo'
];
$items = [
    ['1_1','Diseño sanitario del vehículo',1,11,5.5],
    ['2_1','Condiciones de los equipos y utensilios',2,11,6],
    ['3_1','Estado de salud',3,11,5.5],
    ['3_2','Reconocimiento médico',3,4,2],
    ['3_3','Prácticas higiénicas',3,11,5.5],
    ['3_4','Educación y capacitación',3,6,3],
    ['4_1','Limpieza del vehículo',4,11,5.5],
    ['5_1','Procedencia de materia prima',5,11,5.5],
    ['5_2','Condiciones de transporte',5,11,5.5],
    ['5_3','Cadena de frío',5,13,0]
];
$blocks = [1=>['Condiciones sanitarias del vehículo',11],2=>['Equipos y utensilios',11],3=>['Personal manipulador de alimentos',32],4=>['Saneamiento',11],5=>['Requisitos de los productos',35]];
$scores = [];
$criticalFailure = false;
$total = 0;
$counts = [];
foreach ($blocks as $block=>$definition) $counts[$block] = ['A'=>0,'AR'=>0,'I'=>0,'points'=>0,'max'=>$definition[1]];
foreach ($items as [$suffix,$label,$block,$aPoints,$arPoints]) {
    $rating = (string) ($data["eval_$suffix"] ?? '');
    $points = $rating === 'A' ? $aPoints : ($rating === 'AR' ? $arPoints : 0);
    $critical = !empty($data["critico_$suffix"]);
    $total += $points;
    if (isset($counts[$block][$rating])) $counts[$block][$rating]++;
    $counts[$block]['points'] += $points;
    if ($critical && $rating === 'I') $criticalFailure = true;
    $scores[] = [$suffix,$label,$rating,$critical,$points,$data["hallazgo_$suffix"]??''];
}
$percentage = (int) round($total);
$concept = $criticalFailure || $percentage < 80 ? 'DESFAVORABLE' : 'FAVORABLE';
$measure = $criticalFailure ? 'SI' : (string) ($data['medida_sanitaria_aplica'] ?? 'NO');
$internalKeys = ['id','formato','datos_json','grupo_anexo_clave','establecimiento_anexo','nombre_establecimiento','establecimiento','acta_numero','inspector_nombre','fecha_visita','porcentaje_cumplimiento_calculado','concepto_sanitario_emitido','f1_043','f2_043','r1_043','r2_043'];
$evaluationKey = static fn($key): bool => preg_match('/^(eval|critico|hallazgo)_[1-5]_[1-9][0-9]*$/', (string) $key) === 1;
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>FT-GSA-043 · Vehículos transportadores de carne</title><style>body{font:10px Arial;margin:14px;color:#222}.hoja{max-width:1000px;margin:auto}.cab{display:grid;grid-template-columns:64px 1fr 64px;border:1px solid #222;padding:7px;text-align:center;align-items:center}.cab img{max-width:54px;max-height:44px}h1{font-size:13px;color:#143b6e}h2{font-size:10px;background:#143b6e;color:#fff;padding:6px;margin-top:12px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:4px;text-align:left;vertical-align:top}th{background:#e5e7eb}.fields th{width:30%}.center{text-align:center}.summary{display:flex;gap:10px;flex-wrap:wrap}.summary div{border:1px solid #555;padding:6px;flex:1}.sign{display:flex;gap:20px;margin-top:40px}.sign div{flex:1;border-top:1px solid;text-align:center;padding-top:5px}.print{text-align:center;margin:12px}@page{size:letter landscape;margin:9mm}@media print{.print{display:none}body{margin:0}}</style></head><body><main class="hoja">
<header class="cab"><img src="../img/logo_izq.jpg" alt="Logo"><div>SECRETARÍA DE SALUD · EL CARMEN DE VIBORAL<h1>ACTA DE INSPECCIÓN SANITARIA PARA VEHÍCULOS TRANSPORTADORES DE CARNE<br>FT-GSA-043</h1></div><img src="../img/logo_der.jpg" alt="Logo"></header>
<p><strong>Importante:</strong> El vehículo debe estar cargado al momento de realizar la inspección.</p>
<h2>IDENTIFICACIÓN DEL VEHÍCULO, PERSONAL Y VISITA</h2><table class="fields"><?php foreach($fields as $key=>$label): if(!array_key_exists($key,$data)) continue; ?><tr><th><?= $e($label) ?></th><td><?= nl2br($e($data[$key])) ?></td></tr><?php endforeach; ?><?php foreach($data as $key=>$value): $keyString=(string)$key; if(in_array($key,$internalKeys,true)||$evaluationKey($key)||isset($fields[$key])||substr($keyString,-4)==='_b64'||in_array($key,['foto_evidencia','latitud','longitud','precision_gps'],true)||strpos($keyString,'firma_')===0) continue; ?><tr><th><?= $e(ucwords(str_replace(['_','[]'],' ',(string)$key))) ?></th><td><?= nl2br($e($value)) ?></td></tr><?php endforeach; ?></table>
<h2>EVALUACIÓN Y CALIFICACIÓN SANITARIA</h2><table><thead><tr><th>Ítem</th><th>Aspecto verificado</th><th>Calificación</th><th>Crítico</th><th>Hallazgos</th><th>Puntos obtenidos</th></tr></thead><tbody><?php foreach($scores as [$suffix,$label,$rating,$critical,$points,$finding]): ?><tr><td><?= $e(str_replace('_','.',$suffix)) ?></td><td><?= $e($label) ?></td><td><?= $e($rating) ?></td><td class="center"><?= $critical?'X':'' ?></td><td><?= nl2br($e($finding)) ?></td><td class="center"><?= $e($points) ?></td></tr><?php endforeach; ?></tbody></table>
<div class="summary"><?php foreach($blocks as $block=>[$label,$weight]): $pct=$weight>0?round(($counts[$block]['points']/$weight)*100,1):0; ?><div><strong>Bloque <?= $block ?> · <?= $e($label) ?> (<?= $weight ?>%)</strong><br>A: <?= $counts[$block]['A'] ?> · AR: <?= $counts[$block]['AR'] ?> · I: <?= $counts[$block]['I'] ?><br>Resultado: <?= $pct ?>%</div><?php endforeach; ?></div>
<h2>CONCEPTO SANITARIO Y MEDIDAS</h2><table><tr><th>Porcentaje de cumplimiento total</th><td><?= $percentage ?>%</td><th>Concepto sanitario</th><td><?= $e($concept) ?></td></tr><tr><th>Ítem crítico calificado I</th><td><?= $criticalFailure?'SÍ':'NO' ?></td><th>Aplicación de medida de seguridad</th><td><?= $e($measure) ?> · <?= $e($data['medida_sanitaria_cual']??'') ?></td></tr><tr><th>Muestras tomadas</th><td><?= $e($data['muestras_num_total']??$data['muestras_tomadas']??'') ?></td><th>Acta de toma de muestras</th><td><?= $e($data['muestras_num_acta']??'') ?></td></tr><tr><th>Requerimientos sanitarios</th><td colspan="3"><?= nl2br($e($data['requerimientos_sanitarios']??'')) ?></td></tr></table>
<h2>OBSERVACIONES</h2><table><tr><th>Autoridad sanitaria</th><td><?= nl2br($e($data['obs_autoridad_sanitaria']??'')) ?></td><th>Responsable del vehículo</th><td><?= nl2br($e($data['obs_responsable_vehiculo']??'')) ?></td></tr></table>
<div class="sign"><?php foreach([['f1','Funcionario de salud 1'],['f2','Funcionario de salud 2'],['r1','Responsable del vehículo'],['r2','Acompañante / otro']] as [$prefix,$label]): $firma=$data[$prefix.'_043']??''; ?><div><?= $e($data[$prefix.'_nombre']??'') ?><br><?= $e($label) ?><br>C.C. <?= $e($data[$prefix.'_cedula']??'') ?><br><?= $e($data[$prefix.'_cargo']??'') ?> · <?= $e($data[$prefix.'_institucion']??'') ?><br><?php if(is_string($firma)&&strpos($firma,'data:image/')===0):?><img src="<?= $e($firma) ?>" alt="Firma" style="max-width:190px;max-height:55px"><br><?php else: ?>Firma<?php endif; ?></div><?php endforeach; ?></div></main><div class="print"><button onclick="window.print()">Imprimir / Guardar PDF</button></div></body></html>
