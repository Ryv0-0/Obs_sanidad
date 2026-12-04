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
$formatDate = static function ($value): string {
    $value = is_scalar($value) ? (string) $value : '';
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $date->format('d/m/Y') : $value;
};
$signatureImage = static function (string $key) use ($data, $e): string {
    $value = $data[$key] ?? '';
    return is_string($value) && preg_match('/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $value)
        ? '<img src="' . $e($value) . '" alt="Firma" style="display:block;max-width:190px;max-height:55px;margin:4px auto">'
        : '';
};
$fields = [
    'municipio'=>'Municipio','fecha_visita'=>'Día, mes y año','evento_hhs'=>'Evento HHS','visita_numero'=>'Visita N.°',
    'duracion'=>'Duración','area_m2'=>'Área (m²)','habitaciones'=>'Número de habitaciones','adhesivo_numero'=>'Adhesivo N.°',
    'tipo_sujeto'=>'Tipo de sujeto','razon_social'=>'Nombre o razón social','nit_mercantil'=>'NIT o número mercantil',
    'direccion'=>'Dirección','telefono'=>'Teléfono / celular','fax'=>'Fax','representante_legal'=>'Representante legal',
    'propietario'=>'Propietario','administrador'=>'Administrador','total_empleados'=>'Total empleados',
    'profesionales'=>'Profesionales','operarios'=>'Operarios','administrativos'=>'Administrativos',
    'barrio_vereda_corregimiento'=>'Barrio / vereda / corregimiento','zona'=>'Zona','fecha_ultima_visita'=>'Fecha de última visita',
    'concepto_ultima_visita'=>'Concepto emitido','evento_numero'=>'Evento N.°','email'=>'E-mail',
    'funcionario_nombre'=>'Funcionario','funcionario_cedula'=>'Cédula del funcionario',
    'funcionario_nombre_2'=>'Segundo funcionario','funcionario_cedula_2'=>'Cédula del segundo funcionario',
];
$criteria = [
    'Condiciones generales'=>['Ubicación del establecimiento y alejamiento de botaderos.','Diseño a prueba de roedores e insectos.','Separación física.','Ausencia de objetos en desuso.','Sifones con rejillas.','Redes eléctricas aisladas.','Paredes.','Pisos.','Techos.','Ausencia de animales domésticos.','Iluminación adecuada.','Ventilación.','Avisos requeridos.','Prohibición de elementos para fumar según Ley 1335 de 2009.'],
    'Condiciones de saneamiento'=>['Agua potable y presión.','Tanque de almacenamiento limpio.','Servicios sanitarios suficientes y dotados.','Productos químicos rotulados.','Limpieza y desinfección.','Lava escobas.','Almacenamiento de basuras.','Recipientes con bolsa y tapa.','Control integral de plagas.'],
    'Zona de lavandería y de ropas'=>['Áreas de lavado con techos, paredes y pisos antideslizantes.','Secado y planchado sin riesgo de contaminación.','Almacenamiento de lencería limpia.'],
    'Características del área física de habitaciones'=>['Techos.','Pisos.','Paredes.','Mobiliario en contacto con el cuerpo.','Colchones y almohadas limpios y sin manchas.','Forros de protección.','Lencería limpia.'],
    'Manejo de emergencias'=>['Documentación de procedimientos.','Extintores recargados.','Botiquín de primeros auxilios dotado.','Ruta de evacuación y salidas señalizadas según Resolución 1016 de 1989.'],
];
$options = ['C'=>'Cumple (2)','P'=>'Cumple parcialmente (1)','NC'=>'No cumple (0)','NA'=>'No aplica','NO'=>'No observado'];
$flat = is_array($data['plan'] ?? null) ? $data['plan'] : [];
foreach ($data as $key => $value) {
    if (preg_match('/^plan\[(\d+)\]\[([a-z_]+)\]$/', (string) $key, $match)) $flat[(int) $match[1]][$match[2]] = $value;
}
ksort($flat);
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>FT-GSA-044 · Visita a hospedajes</title><style>body{font:10px Arial;margin:16px;color:#222}.sheet{max-width:950px;margin:auto}.head{display:grid;grid-template-columns:60px 1fr 60px;border:1px solid #222;text-align:center;align-items:center;padding:7px}.head img{max-width:52px;max-height:44px}h1{font-size:14px;color:#143b6e}h2{background:#143b6e;color:#fff;padding:6px;font-size:11px;margin-top:13px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #333;padding:4px;text-align:left;vertical-align:top}th{background:#e5e7eb}.field th{width:29%}.sign{display:flex;gap:24px;margin-top:36px}.sign div{flex:1;border-top:1px solid;text-align:center;padding-top:5px}.print{text-align:center;margin:14px}@page{size:letter;margin:9mm}@media print{.print{display:none}body{margin:0}}</style></head><body><main class="sheet"><header class="head"><img src="../img/logo_izq.jpg" alt="Logo"><div>SECRETARÍA DE SALUD · EL CARMEN DE VIBORAL<h1>ACTA DE VISITA A HOTELES, MOTELES, RESIDENCIAS Y HOSPEDAJES<br>FT-GSA-044</h1></div><img src="../img/logo_der.jpg" alt="Logo"></header>
<h2>ENCABEZADO E INFORMACIÓN DEL ESTABLECIMIENTO</h2><table class="field"><?php foreach ($fields as $key=>$label): $value=$data[$key]??''; if (in_array($key,['fecha_visita','fecha_ultima_visita'],true)) $value=$formatDate($value); ?><tr><th><?= $e($label) ?></th><td><?= nl2br($e($value)) ?></td></tr><?php endforeach; ?></table>
<h2>ÍTEMS A EVALUAR</h2><table><thead><tr><th>Grupo</th><th>Ítem</th><th>Calificación</th><th>Observaciones</th></tr></thead><tbody><?php $n=0; foreach ($criteria as $group=>$items): foreach ($items as $item): $n++; $value=(string)($data["evaluacion_$n"]??''); ?><tr><td><?= $e($group) ?></td><td><?= $n ?>. <?= $e($item) ?></td><td><?= $e($options[$value]??$value) ?></td><td><?= nl2br($e($data["observacion_$n"]??'')) ?></td></tr><?php endforeach; endforeach; ?></tbody></table>
<h2>CONCEPTO, MEDIDAS Y PLAN DE MEJORAMIENTO</h2><table class="field"><?php foreach (['concepto_visita'=>'Concepto de la visita','plazo_concedido'=>'Plazo concedido','exigencias_numerales'=>'Exigencias (numerales)','medidas_sanitarias'=>'Medidas sanitarias aplicadas','observaciones_establecimiento'=>'Observaciones del establecimiento'] as $key=>$label): $value=$data[$key]??($key==='medidas_sanitarias'?($data['medidas_sanitarias[]']??''):''); ?><tr><th><?= $e($label) ?></th><td><?= nl2br($e($value)) ?></td></tr><?php endforeach; ?></table>
<table><thead><tr><th>Requerimiento</th><th>Acción</th><th>Responsable</th><th>Fecha inicial</th><th>Fecha final</th></tr></thead><tbody><?php foreach ($flat as $row): ?><tr><?php foreach (['requerimiento','accion','responsable','fecha_inicio','fecha_fin'] as $key): ?><td><?= nl2br($e($row[$key]??'')) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody></table>
<div class="sign"><div><?= $signatureImage('firma_inspector') ?><?= $e($data['funcionario_visita']??'') ?><br>Funcionario · C.C. <?= $e($data['funcionario_cedula']??'') ?></div><div><?= $signatureImage('firma_propietario') ?><?= $e($data['persona_atiende']??'') ?><br>Quien atiende · C.C. <?= $e($data['persona_atiende_cedula']??'') ?></div></div></main><div class="print"><button onclick="window.print()">Imprimir / Guardar PDF</button></div></body></html>
