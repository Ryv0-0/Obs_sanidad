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
$type = $_GET['tipo'] ?? ($data['tipo_inscripcion'] ?? 'establecimiento');
if (!in_array($type, ['establecimiento','vehiculo'], true)) $type = 'establecimiento';
$isVehicle = $type === 'vehiculo';
$summaryName = $isVehicle ? ('VehÃ­culo ' . ($data['placa_vehiculo'] ?? '')) : (string) ($data['razon_social'] ?? $data['nombre_establecimiento'] ?? $data['nombre_comercial'] ?? '');
$v = static function (string $key, string $default = '') use ($data): string { $value = $data[$key] ?? $default; return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8'); };
$selected = static function (string $key, string $value) use ($data): string { return (string) ($data[$key] ?? '') === $value ? ' selected' : ''; };
$checked = static function (string $key, string $value) use ($data): string { $current = $data[$key] ?? $data[$key . '[]'] ?? []; $values = is_array($current) ? array_map('strval', $current) : [(string) $current]; return in_array($value, $values, true) ? ' checked' : ''; };
$activities = ['Restaurante','CafeterÃ­a','PreparaciÃ³n de alimentos','PanaderÃ­a y/o pastelerÃ­a','Ensamble menÃº/refrigerio/alimentos','Comida rÃ¡pida','Almacenamiento a temperatura ambiente','Dador de frÃ­o','Expendio de alimentos','Productos de la pesca','Hipermercado/supermercado','JuguerÃ­a/fruterÃ­a/heladerÃ­a','Comedores escolares','Comedores comunitarios','Comedores USPEC','Puesto fijo/mÃ³vil/ambulante','Venta en vÃ­a pÃºblica','Estacionario/ambulante con preparaciÃ³n','Expendio de bebidas alcohÃ³licas','Plazas de mercado','Central de abasto'];
$fields = $isVehicle ? [
    ['tipo_carroceria','Tipo de carrocerÃ­a','select',['Tipo furgÃ³n','Tipo remolque','Tipo semirremolque','Otro']],
    ['placa_vehiculo','Placa del vehÃ­culo / remolque / semirremolque','text'],
    ['aislamiento_termico','Unidad de transporte con aislamiento tÃ©rmico (isotermo)','select',['SÃ­','No']],
    ['unidad_frio','Unidad de frÃ­o','select',['SÃ­','No']],
    ['producto_transportado','Tipo de producto transportado','text'],
    ['tipo_persona_propietario','Tipo de propietario','select',['Persona natural','Persona jurÃ­dica']],
    ['propietario','Nombre del propietario / razÃ³n social','text'],
    ['tipo_identificacion','Tipo de identificaciÃ³n','select',['C.C.','C.E.','NIT']],
    ['numero_documento','NÃºmero de documento','text'],
    ['telefono','TelÃ©fono','tel'],['fax','Fax','text'],['celular','Celular','tel'],['correo','Correo electrÃ³nico','email'],
    ['direccion_notificacion','DirecciÃ³n de notificaciÃ³n fÃ­sica','text'],
    ['autorizacion_notificacion_electronica','Autoriza notificaciÃ³n electrÃ³nica','select',['SÃ­','No']],
    ['correo_notificacion','DirecciÃ³n de notificaciÃ³n electrÃ³nica','email'],
    ['municipio_notificacion','Municipio de notificaciÃ³n','text'],['departamento_notificacion','Departamento de notificaciÃ³n','text'],
    ['entrega_copia_interesado','Copia entregada al interesado','select',['SÃ­','No']],
    ['funcionario_entrega','Funcionario que entrega','text'],['firma_recibe_nombre','Nombre de quien recibe','text']
] : [
    ['tipo_sujeto','Tipo de sujeto','select',['Persona jurÃ­dica','Persona natural']],
    ['razon_social','RazÃ³n social','text'],['nombre_comercial','Nombre comercial','text'],['nit','NIT','text'],
    ['nombre_establecimiento','Nombre del establecimiento','text'],['nombre_propietario','Nombre del propietario','text'],
    ['tipo_identificacion','Tipo de documento','select',['C.C.','C.E.','NIT']],['numero_documento','NÃºmero de documento','text'],
    ['direccion_establecimiento','DirecciÃ³n rural / urbana','text'],['barrio','Barrio','text'],['vereda','Vereda','text'],['comuna','Comuna','text'],
    ['telefono','TelÃ©fono','tel'],['fax','Fax','text'],['celular','Celular','tel'],['correo','Correo electrÃ³nico','email'],
    ['autorizacion_notificacion_electronica','Autoriza notificaciÃ³n electrÃ³nica','select',['SÃ­','No']],
    ['direccion_notificacion','DirecciÃ³n de notificaciÃ³n','text'],['departamento_notificacion','Departamento de notificaciÃ³n','text'],['municipio_notificacion','Municipio de notificaciÃ³n','text'],
    ['inspeccion_previa','Â¿Ha sido inspeccionado previamente?','select',['SÃ­','No']],
    ['fecha_ultima_inspeccion','Fecha de Ãºltima inspecciÃ³n','date'],
    ['ultimo_concepto_sanitario','Ãšltimo concepto sanitario emitido','select',['Favorable','Favorable con requerimientos','Desfavorable','No aplica']],
    ['registro_secretaria_salud','Registro en SecretarÃ­a de Salud','text'],['entrega_copia_interesado','Copia entregada al interesado','select',['SÃ­','No']],
    ['funcionario_entrega','Funcionario que entrega','text'],['firma_recibe_nombre','Nombre de quien recibe','text']
];
$formatLabel = $isVehicle ? 'VehÃ­culos transportadores de alimentos y bebidas' : 'Establecimientos';
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FT-GSA-082 Â· InscripciÃ³n sanitaria</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css"><style>body{background:#f1f5f9}.form-shell{max-width:1150px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:26px 0 16px}</style></head><body><main class="form-shell">
<a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver a formatos</a><header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-082 Â· Formulario de inscripciÃ³n sanitaria</h1><div class="small"><?= htmlspecialchars($formatLabel, ENT_QUOTES, 'UTF-8') ?> Â· CÃ³digo: FT-GSA-082 V:1 F: 2026</div></header>
<form id="form-acta-gsa-082" data-edicion="<?= htmlspecialchars(json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="formato" value="082"><input type="hidden" name="id" value="<?= $v('id', $id) ?>"><input type="hidden" name="tipo_inscripcion" value="<?= $isVehicle ? 'vehiculo' : 'establecimiento' ?>"><input type="hidden" id="establecimiento_sistema" name="establecimiento" value="<?= htmlspecialchars($summaryName,ENT_QUOTES,'UTF-8') ?>">
<h2 class="section-title">Encabezado y generalidades</h2><div class="row g-3">
<div class="col-md-3"><label class="form-label">Departamento *</label><input class="form-control" name="departamento" value="<?= $v('departamento','Antioquia') ?>" required></div><div class="col-md-3"><label class="form-label">Municipio *</label><input class="form-control" name="municipio" value="<?= $v('municipio','El Carmen de Viboral') ?>" required></div><div class="col-md-3"><label class="form-label">Fecha *</label><input class="form-control" type="date" name="fecha_visita" value="<?= $v('fecha_visita',date('Y-m-d')) ?>" required></div><div class="col-md-3"><label class="form-label">NÃºmero de inscripciÃ³n *</label><input class="form-control" name="numero_inscripcion" value="<?= $v('numero_inscripcion') ?>" required></div><div class="col-md-3"><label class="form-label">CÃ³digo DIVIPOLA departamento</label><input class="form-control" name="divipola_departamento" value="<?= $v('divipola_departamento') ?>"></div><div class="col-md-3"><label class="form-label">CÃ³digo DIVIPOLA municipio</label><input class="form-control" name="divipola_municipio" value="<?= $v('divipola_municipio') ?>"></div></div>
<h2 class="section-title"><?= $isVehicle ? 'IdentificaciÃ³n del vehÃ­culo y propietario' : 'IdentificaciÃ³n del sujeto y establecimiento' ?></h2><div class="row g-3">
<?php foreach ($fields as $field): [$key,$label,$typeField] = $field; $options = $field[3] ?? []; ?><div class="<?= $typeField==='textarea'?'col-12':(in_array($key,['razon_social','nombre_comercial','nombre_establecimiento','nombre_propietario','propietario','direccion_establecimiento','direccion_notificacion','producto_transportado','observaciones'],true)?'col-md-6':'col-md-4') ?>"><label class="form-label" for="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>"><?= htmlspecialchars($label,ENT_QUOTES,'UTF-8') ?></label>
<?php if ($typeField === 'select'): ?><select class="form-select" id="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>" name="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>"><option value="">Seleccione</option><?php foreach ($options as $option): ?><option value="<?= htmlspecialchars($option,ENT_QUOTES,'UTF-8') ?>"<?= $selected($key,$option) ?>><?= htmlspecialchars($option,ENT_QUOTES,'UTF-8') ?></option><?php endforeach; ?></select>
<?php elseif ($typeField === 'textarea'): ?><textarea class="form-control" id="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>" name="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>" rows="3"><?= $v($key) ?></textarea>
<?php else: ?><input class="form-control" id="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>" type="<?= htmlspecialchars($typeField,ENT_QUOTES,'UTF-8') ?>" name="<?= htmlspecialchars($key,ENT_QUOTES,'UTF-8') ?>" value="<?= $v($key) ?>"><?php endif; ?></div><?php endforeach; ?>
</div>
<?php if (!$isVehicle): ?><h2 class="section-title">SelecciÃ³n de actividades (marque con X)</h2><div class="row g-2"><?php foreach ($activities as $activity): ?><div class="col-md-6 col-lg-4"><label class="form-check border rounded p-2"><input class="form-check-input ms-0 me-2" type="checkbox" name="actividades[]" value="<?= htmlspecialchars($activity,ENT_QUOTES,'UTF-8') ?>"<?= $checked('actividades',$activity) ?>><?= htmlspecialchars($activity,ENT_QUOTES,'UTF-8') ?></label></div><?php endforeach; ?></div><?php endif; ?>
<h2 class="section-title">Exclusivo para la Entidad Territorial de Salud</h2><div class="row g-3"><?php if ($isVehicle): ?><div class="col-md-4"><label class="form-label">VehÃ­culo vigilado por la ETS</label><select class="form-select" name="vehiculo_vigilado_ets"><option value="">Seleccione</option><option value="SÃ­"<?= $selected('vehiculo_vigilado_ets','SÃ­') ?>>SÃ­</option><option value="No"<?= $selected('vehiculo_vigilado_ets','No') ?>>No</option></select></div><div class="col-md-4"><label class="form-label">Funcionario que realiza la inscripciÃ³n</label><input class="form-control" name="funcionario_inscripcion" value="<?= $v('funcionario_inscripcion') ?>"></div><?php else: ?><div class="col-md-4"><label class="form-label">Funcionario que realiza la inscripciÃ³n</label><input class="form-control" name="funcionario_inscripcion" value="<?= $v('funcionario_inscripcion') ?>"></div><div class="col-md-4"><label class="form-label">Registro en SecretarÃ­a de Salud</label><input class="form-control" name="registro_secretaria_salud" value="<?= $v('registro_secretaria_salud') ?>"></div><?php endif; ?><div class="col-12"><label class="form-label">Observaciones</label><textarea class="form-control" name="observaciones" rows="3"><?= $v('observaciones') ?></textarea></div><div class="col-md-4"><label class="form-label">Funcionario que entrega</label><input class="form-control" name="funcionario_entrega" value="<?= $v('funcionario_entrega') ?>"></div><div class="col-md-4"><label class="form-label">Nombre de quien recibe</label><input class="form-control" name="firma_recibe_nombre" value="<?= $v('firma_recibe_nombre') ?>"></div><div class="col-md-4"><label class="form-label">Copia entregada al interesado</label><select class="form-select" name="entrega_copia_interesado"><option value="">Seleccione</option><option value="SÃ­"<?= $selected('entrega_copia_interesado','SÃ­') ?>>SÃ­</option><option value="No"<?= $selected('entrega_copia_interesado','No') ?>>No</option></select></div></div>
<div class="d-flex justify-content-end gap-2 mt-4"><button type="button" class="btn btn-success btn-guardar-solo" data-formato="082">Guardar</button><button type="button" class="btn btn-primary btn-guardar-exportar" data-formato="082">Guardar y exportar PDF</button></div></form><p class="small text-muted mt-3 mb-0">CÃ³digo del formato: FT-GSA-082 V:1 F: 2026</p></main>
<script><?php if ($isVehicle): ?>document.getElementById('placa_vehiculo')?.addEventListener('input', event => { document.getElementById('establecimiento_sistema').value = `VehÃ­culo ${event.target.value}`; });<?php else: ?>['razon_social','nombre_establecimiento','nombre_comercial'].forEach(key => { const input=document.querySelector(`[name="${key}"]`); input?.addEventListener('input',()=>{if(input.value)document.getElementById('establecimiento_sistema').value=input.value;}); });<?php endif; ?></script>
<script src=../assets/js/guardar-actas.js></script>
</body></html>

