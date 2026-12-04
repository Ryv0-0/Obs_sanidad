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
    if (is_array($value)) $value = implode(', ', array_map(static fn($item) => is_scalar($item) ? (string) $item : '', $value));
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$signatureImage = static function (string $key) use ($data, $e): string {
    $value = $data[$key] ?? '';
    return is_string($value) && preg_match('/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $value)
        ? '<img src="' . $e($value) . '" alt="Firma" style="display:block;max-width:190px;max-height:55px;margin:4px auto">'
        : '';
};
$formatDate = static function ($value): string {
    $value = is_scalar($value) ? (string) $value : '';
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $date->format('d/m/Y') : $value;
};
$fields = [
    'municipio'=>'Municipio','fecha_visita'=>'Día, mes y año','evento_oeap'=>'Evento OEAP','visita_numero'=>'Visita N.°',
    'duracion'=>'Duración','area_m2'=>'Área (m²)','adhesivo_numero'=>'Adhesivo N.°','tipo_establecimiento'=>'Tipo de establecimiento',
    'establecimiento'=>'Nombre o razón social','nit_cedula'=>'NIT / cédula / matrícula','direccion'=>'Dirección',
    'telefono'=>'Teléfono / celular','fax'=>'Fax','representante_legal'=>'Representante legal','propietario'=>'Propietario',
    'administrador'=>'Administrador','total_empleados'=>'Total empleados','profesionales'=>'Profesionales','operarios'=>'Operarios',
    'administrativos'=>'Administrativos','barrio_vereda_corregimiento'=>'Barrio / vereda / corregimiento','zona'=>'Zona',
    'fecha_ultima_visita'=>'Fecha de última visita','concepto_ultima_visita'=>'Concepto de última visita',
    'evento_numero'=>'Evento N.°','correo'=>'E-mail','funcionario_nombre'=>'Funcionario','funcionario_cedula'=>'Cédula del funcionario',
];
$criteria = [
    'Instalaciones físicas y sanitarias'=>['Ubicación del establecimiento y alejamiento de focos de insalubridad.','Diseño contra roedores e insectos.','Paredes, pisos y techos resistentes, limpios y en buen estado.','Sifones protegidos.','Iluminación y ventilación adecuadas.','Redes eléctricas seguras.','Áreas de enseñanza / cuartelarias en condiciones sanitarias adecuadas.','Servicios sanitarios suficientes.','Avisos de ambientes libres de humo.'],
    'Condiciones de saneamiento'=>['Servicios públicos.','Tanque de almacenamiento de agua protegido.','Presentación y limpieza de la edificación.','Almacenamiento de basuras y recipientes adecuados.','Disposición final de residuos.','Evacuación de excretas.','Control integral de plagas.'],
    'Protección contra accidentes y salud ocupacional'=>['Maquinaria y herramientas seguras.','Estructuras sin peligros.','Extintores señalizados.','Señalización de espacios de peligro.'],
    'Emisiones atmosféricas, ruido y olores'=>['Control de emisiones y olores nauseabundos.','Control de ruidos que afecten a la comunidad.'],
];
$options = ['C'=>'Cumple (2)','P'=>'Cumple parcialmente (1)','NC'=>'No cumple (0)','NA'=>'No aplica','NO'=>'No observado'];
$flat = is_array($data['plan'] ?? null) ? $data['plan'] : [];
foreach ($data as $key=>$value) if (preg_match('/^plan\[(\d+)\]\[([a-z_]+)\]$/',(string)$key,$match)) $flat[(int)$match[1]][$match[2]]=$value;
ksort($flat);
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>FT-GSA-045 · Otros establecimientos</title><style>body{font:10px Arial;margin:16px;color:#222}.sheet{max-width:950px;margin:auto}.head{display:grid;grid-template-columns:60px 1fr 60px;border:1px solid #222;text-align:center;align-items:center;padding:7px}.head img{max-width:52px;max-height:44px}h1{font-size:14px;color:#143b6e}h2{background:#143b6e;color:#fff;padding:6px;font-size:11px;margin-top:13px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #333;padding:4px;text-align:left;vertical-align:top}th{background:#e5e7eb}.fields th{width:29%}.sign{display:flex;gap:24px;margin-top:36px}.sign div{flex:1;border-top:1px solid;text-align:center;padding-top:5px}.print{text-align:center;margin:14px}@page{size:letter;margin:9mm}@media print{.print{display:none}body{margin:0}}</style></head><body><main class="sheet"><header class="head"><img src="../img/logo_izq.jpg" alt="Logo"><div>SECRETARÍA DE SALUD · EL CARMEN DE VIBORAL<h1>ACTA DE VISITA A OTROS ESTABLECIMIENTOS ABIERTOS O NO AL PÚBLICO<br>FT-GSA-045</h1><strong>Ley 09 de 1979</strong></div><img src="../img/logo_der.jpg" alt="Logo"></header>
<h2>ENCABEZADO, ESTABLECIMIENTO Y FUNCIONARIO</h2><table class="fields"><?php foreach ($fields as $key=>$label): $value=$data[$key]??''; if (in_array($key,['fecha_visita','fecha_ultima_visita'],true)) $value=$formatDate($value); ?><tr><th><?= $e($label) ?></th><td><?= nl2br($e($value)) ?></td></tr><?php endforeach; ?></table>
<h2>ÍTEMS A EVALUAR</h2><table><thead><tr><th>Grupo</th><th>Ítem de verificación</th><th>Calificación</th><th>Observaciones</th></tr></thead><tbody><?php $number=0; foreach ($criteria as $group=>$items): foreach ($items as $item): $number++; $value=(string)($data["evaluacion_$number"]??''); ?><tr><td><?= $e($group) ?></td><td><?= $number ?>. <?= $e($item) ?></td><td><?= $e($options[$value]??$value) ?></td><td><?= nl2br($e($data["observacion_$number"]??'')) ?></td></tr><?php endforeach; endforeach; ?></tbody></table>
<h2>CIERRE, MEDIDAS Y PLAN DE MEJORAMIENTO</h2><table class="fields"><?php foreach (['numerales_a_cumplir'=>'Citación de numerales a cumplir','concepto_visita'=>'Concepto de visita','medidas_sanitarias'=>'Medidas sanitarias aplicadas','observaciones_establecimiento'=>'Observaciones del establecimiento'] as $key=>$label): $value=$data[$key]??($key==='medidas_sanitarias'?($data['medidas_sanitarias[]']??''):''); ?><tr><th><?= $e($label) ?></th><td><?= nl2br($e($value)) ?></td></tr><?php endforeach; ?></table>
<table><thead><tr><th>Requerimiento</th><th>Acción</th><th>Responsable</th><th>Fecha inicial</th><th>Fecha final</th></tr></thead><tbody><?php foreach ($flat as $row): ?><tr><?php foreach (['requerimiento','accion','responsable','fecha_inicio','fecha_fin'] as $key): ?><td><?= nl2br($e($row[$key]??'')) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table>
<div class="sign"><div><?= $signatureImage('firma_inspector') ?><?= $e($data['firma_funcionario_nombre']??'') ?><br>Firma · Funcionario · C.C. <?= $e($data['firma_funcionario_cedula']??'') ?></div><div><?= $signatureImage('firma_propietario') ?><?= $e($data['persona_atiende']??'') ?><br>Firma · Responsable del establecimiento · C.C. <?= $e($data['persona_atiende_cedula']??'') ?></div></div></main><div class="print"><button onclick="window.print()">Imprimir / Guardar PDF</button></div></body></html>
