<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_088_pdf.php
 * FORMATO: FT-GSA-088 - INSCRIPCIÓN SANITARIA DE ALIMENTOS Y BEBIDAS
 */
require_once __DIR__ . '/../config.php';
$postData = $_POST;
$id = $_GET['id'] ?? ($postData['id'] ?? '');
if (!$postData && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $postData = json_decode($row['datos_json'], true) ?: [];
}
$e = static function ($value): string {
    if (is_array($value)) $value = implode(', ', array_map(static fn($item) => is_scalar($item) ? (string)$item : '', $value));
    return htmlspecialchars(is_scalar($value) ? (string)$value : '', ENT_QUOTES, 'UTF-8');
};
$signatureImage = static function (string $key) use ($postData, $e): string {
    $value = $postData[$key] ?? '';
    return is_string($value) && preg_match('/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $value)
        ? '<img src="' . $e($value) . '" alt="Firma" style="display:block;max-width:190px;max-height:55px;margin:4px auto">'
        : '';
};
$campos = ['acta_numero'=>'Número de acta','departamento'=>'Departamento','municipio'=>'Municipio','fecha_inscripcion'=>'Fecha de inscripción','numero_inscripcion'=>'Número de inscripción','pj_razon_social'=>'Razón social','pj_nombre_comercial'=>'Nombre comercial','pn_nombre_completo'=>'Responsable persona natural','ubicacion_direccion'=>'Dirección','contacto_telefono'=>'Teléfono','contacto_correo'=>'Correo','actividad_lista'=>'Actividades declaradas'];
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>FT-GSA-088 - Inscripción sanitaria</title><style>body{font:10px Arial;margin:15px}.hoja{max-width:900px;margin:auto}.cab{display:grid;grid-template-columns:65px 1fr 65px;border:1px solid #222;text-align:center;align-items:center;padding:7px}.cab img{max-width:55px;max-height:46px}h1{font-size:13px;color:#143B6E}h2{font-size:10px;background:#143B6E;color:#fff;padding:6px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #333;padding:5px;text-align:left}th{width:31%;background:#e5e7eb}.firmas{display:flex;gap:30px;margin-top:35px}.firmas div{flex:1;border-top:1px solid;text-align:center;padding-top:5px}.print{text-align:center;margin:12px}@page{size:letter;margin:10mm}@media print{.print{display:none}body{margin:0}}</style></head><body><main class="hoja">
<header class="cab"><img src="../img/logo_izq.jpg" alt="Logo"><div>SECRETARÍA DE SALUD · EL CARMEN DE VIBORAL<h1>FORMULARIO DE INSCRIPCIÓN SANITARIA PARA SUJETOS O ESTABLECIMIENTOS DE ALIMENTOS Y BEBIDAS<br>FT-GSA-088</h1></div><img src="../img/logo_der.jpg" alt="Logo"></header>
<h2>DATOS TERRITORIALES E IDENTIFICACIÓN</h2><table><?php foreach($campos as $key=>$label):$value=$postData[$key]??($key==='actividad_lista'?($postData['actividad_lista[]']??[]):'');?><tr><th><?= $e($label)?></th><td><?= nl2br($e($value))?></td></tr><?php endforeach;?></table>
<h2>INFORMACIÓN COMPLEMENTARIA</h2><table><?php foreach($postData as $key=>$value):if(isset($campos[$key])||in_array($key,['id','formato','firma_inspector','firma_propietario','firma_entregado','firma_recibido','firma_inspector_b64','firma_propietario_b64','foto_evidencia_b64','foto_fecha_captura','gps_evidencia','coordenadas_gps','latitud','longitud'],true)||strpos((string)$key,'firma_')===0||substr((string)$key,-4)==='_b64'||!is_scalar($value))continue;?><tr><th><?= $e(ucwords(str_replace('_',' ',$key)))?></th><td><?= nl2br($e($value))?></td></tr><?php endforeach;?></table>
<div class="firmas"><div><?= $signatureImage('firma_recibido') ?><?= $e($postData['recibido_nombre']??'Funcionario receptor') ?><br>Funcionario receptor · C.C. <?= $e($postData['recibido_cedula']??'') ?><br><?= $e($postData['recibido_calidad']??'') ?></div><div><?= $signatureImage('firma_entregado') ?><?= $e($postData['entregado_nombre']??'Responsable del sujeto inscrito') ?><br>Responsable del sujeto inscrito · C.C. <?= $e($postData['entregado_cedula']??'') ?><br><?= $e($postData['entregado_calidad']??'') ?></div></div></main><div class="print"><button onclick="window.print()">Imprimir / Guardar PDF</button></div></body></html>
