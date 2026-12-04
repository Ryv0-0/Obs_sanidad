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
$legacyFields = [
    'numero_acta' => 'numero_acta_045', 'fecha_visita' => 'fecha_visita_045', 'municipio' => 'municipio_045',
    'razon_social' => 'razon_social_045', 'nit_cedula' => 'nit_cedula_045', 'direccion' => 'direccion_045',
    'barrio' => 'barrio_045', 'telefono' => 'telefono_045', 'correo' => 'correo_045',
    'actividad_economica' => 'actividad_economica_045', 'propietario' => 'propietario_045',
];
foreach ($legacyFields as $current => $legacy) {
    if (!isset($data[$current]) && isset($data[$legacy])) $data[$current] = $data[$legacy];
}
if (!isset($data['establecimiento']) && isset($data['razon_social'])) $data['establecimiento'] = $data['razon_social'];
$planRows = is_array($data['plan'] ?? null) ? $data['plan'] : [];
foreach ($planRows as $index => $row) {
    if (!is_array($row)) continue;
    foreach ($row as $field => $value) $data["plan[$index][$field]"] = $value;
}
$medidasSeleccionadas = (array) ($data['medidas_sanitarias'] ?? $data['medidas_sanitarias[]'] ?? []);
$v = static function (string $key, string $default = '') use ($data): string {
    $value = $data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$fields = [
    'municipio'=>['Municipio','text','El Carmen de Viboral'],
    'fecha_visita'=>['DÃ­a, mes y aÃ±o','date',date('Y-m-d')],
    'evento_oeap'=>['Evento OEAP','text',''],
    'visita_numero'=>['Visita N.Â°','text',''],
    'duracion'=>['DuraciÃ³n de la visita','text',''],
    'area_m2'=>['Ãrea (mÂ²)','number',''],
    'adhesivo_numero'=>['Adhesivo N.Â°','text',''],
    'tipo_establecimiento'=>['Tipo de establecimiento','text',''],
    'establecimiento'=>['Nombre o razÃ³n social del establecimiento','text',''],
    'nit_cedula'=>['NIT / cÃ©dula / matrÃ­cula','text',''],
    'direccion'=>['DirecciÃ³n','text',''],
    'telefono'=>['TelÃ©fono / celular','tel',''],
    'fax'=>['Fax','text',''],
    'representante_legal'=>['Representante legal','text',''],
    'propietario'=>['Propietario','text',''],
    'administrador'=>['Administrador','text',''],
    'total_empleados'=>['Total empleados','number',''],
    'profesionales'=>['Profesionales','number',''],
    'operarios'=>['Operarios','number',''],
    'administrativos'=>['Administrativos','number',''],
    'barrio_vereda_corregimiento'=>['Barrio / vereda / corregimiento','text',''],
    'zona'=>['Zona','text',''],
    'fecha_ultima_visita'=>['Fecha de Ãºltima visita','date',''],
    'concepto_ultima_visita'=>['Concepto de Ãºltima visita','text',''],
    'evento_numero'=>['Evento N.Â°','text',''],
    'correo'=>['E-mail','email',''],
    'funcionario_nombre'=>['Funcionario','text',''],
    'funcionario_cedula'=>['CÃ©dula del funcionario','text',''],
];
$criteria = [
    'Instalaciones fÃ­sicas y sanitarias' => [
        'UbicaciÃ³n del establecimiento y alejamiento de focos de insalubridad.',
        'DiseÃ±o que impida el ingreso y proliferaciÃ³n de roedores e insectos.',
        'Paredes, pisos y techos resistentes, limpios y en buen estado.',
        'Sifones protegidos.',
        'IluminaciÃ³n y ventilaciÃ³n adecuadas.',
        'Redes elÃ©ctricas seguras.',
        'Ãreas de enseÃ±anza / cuartelarias en condiciones sanitarias adecuadas.',
        'Servicios sanitarios suficientes.',
        'Avisos de ambientes libres de humo.',
    ],
    'Condiciones de saneamiento' => [
        'Disponibilidad de servicios pÃºblicos.',
        'Tanque de almacenamiento de agua protegido.',
        'PresentaciÃ³n y limpieza de la edificaciÃ³n.',
        'Almacenamiento de basuras y recipientes adecuados.',
        'DisposiciÃ³n final de residuos.',
        'EvacuaciÃ³n de excretas.',
        'Control integral de plagas.',
    ],
    'ProtecciÃ³n contra accidentes y salud ocupacional' => [
        'Maquinaria y herramientas seguras.',
        'Estructuras sin peligros para las personas.',
        'Extintores seÃ±alizados y accesibles.',
        'SeÃ±alizaciÃ³n de espacios de peligro.',
    ],
    'Emisiones atmosfÃ©ricas, ruido y olores' => [
        'Control de emisiones y olores nauseabundos.',
        'Control de ruidos que puedan afectar a la comunidad.',
    ],
];
$options = [''=>'Seleccione','C'=>'Cumple (2)','P'=>'Cumple parcialmente (1)','NC'=>'No cumple (0)','NA'=>'No aplica','NO'=>'No observado'];
$conceptOptions = ['Favorable','Condicionado','Desfavorable'];
$measures = ['Decomiso','CongelaciÃ³n','Clausura temporal','SuspensiÃ³n de actividades'];
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FT-GSA-045 Â· Otros establecimientos</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css"><style>body{background:#f1f5f9}.form-shell{max-width:1200px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:26px 0 16px}.criterion{min-width:360px}</style></head>
<body><main class="form-shell"><a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver a formatos</a><header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-045 Â· Acta de visita a otros establecimientos abiertos o no al pÃºblico</h1><div class="small">Ley 09 de 1979 Â· CÃ³digo: FT-GSA-045</div></header>
<form id="form-acta-gsa-045" action="../plantillas/plantilla_acta_045_pdf.php" method="POST" target="_blank" data-edicion="<?= htmlspecialchars(json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="formato" value="045"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
<h2 class="section-title">Encabezado, establecimiento y funcionario</h2><div class="row g-3">
<?php foreach ($fields as $key=>[$label,$type,$default]): ?><div class="col-md-4"><label class="form-label" for="<?= $key ?>"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label><input id="<?= $key ?>" class="form-control" type="<?= $type ?>" name="<?= $key ?>" value="<?= $v($key, $default) ?>"<?= $type === 'number' ? ' min="0" step="any"' : '' ?>></div><?php endforeach; ?>
</div><h2 class="section-title">Ãtems a evaluar Â· Ley 09 de 1979</h2><p class="text-muted">C = Cumple (2); Cumple parcialmente = 1; No cumple = 0; NA = No aplica; NO = No observado.</p>
<?php $number = 0; foreach ($criteria as $group=>$items): ?><h3 class="h6 fw-bold mt-4"><?= htmlspecialchars($group, ENT_QUOTES, 'UTF-8') ?></h3><div class="table-responsive"><table class="table table-bordered table-sm align-middle"><thead class="table-light"><tr><th>Ãtem</th><th>Criterio de evaluaciÃ³n</th><th>CalificaciÃ³n</th><th>Observaciones</th></tr></thead><tbody><?php foreach ($items as $item): $number++; $key="evaluacion_$number"; $esBinario=preg_match('/plagas|contaminaci[oÃ³]n cruzada/i',$item)===1; $opcionesItem=$esBinario?[''=>'Seleccione','A'=>'A (Cumple)','I'=>'I (No cumple)']:$options; $valorItem=(string)($data[$key]??''); if($esBinario&&$valorItem!=='') $valorItem=$valorItem==='C'?'A':'I'; ?><tr><td><?= $number ?></td><td class="criterion"><?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?></td><td style="min-width:190px"><select class="form-select form-select-sm" name="<?= $key ?>"><?php foreach ($opcionesItem as $value=>$label): ?><option value="<?= $value ?>"<?= $valorItem===$value?' selected':'' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></option><?php endforeach; ?></select></td><td style="min-width:220px"><textarea class="form-control form-control-sm" name="observacion_<?= $number ?>" rows="2"><?= $v('observacion_'.$number) ?></textarea></td></tr><?php endforeach; ?></tbody></table></div><?php endforeach; ?>
<h2 class="section-title">CitaciÃ³n, concepto y cierre</h2><div class="row g-3"><div class="col-12"><label class="form-label">CitaciÃ³n de numerales a cumplir</label><textarea class="form-control" name="numerales_a_cumplir" rows="3"><?= $v('numerales_a_cumplir') ?></textarea></div>
<div class="col-md-6"><label class="form-label">Concepto de la visita</label><select class="form-select" name="concepto_visita"><option value="">Seleccione</option><?php foreach ($conceptOptions as $option): ?><option value="<?= $option ?>"<?= ($data['concepto_visita']??'')===$option?' selected':'' ?>><?= $option ?></option><?php endforeach; ?></select></div>
<div class="col-12"><label class="form-label">Medidas sanitarias aplicadas</label><div class="d-flex flex-wrap gap-3"><?php foreach ($measures as $measure): ?><label class="form-check"><input class="form-check-input" type="checkbox" name="medidas_sanitarias[]" value="<?= $measure ?>"<?= in_array($measure,$medidasSeleccionadas,true)?' checked':'' ?>> <?= $measure ?></label><?php endforeach; ?></div></div>
<div class="col-12"><label class="form-label">Observaciones del establecimiento</label><textarea class="form-control" name="observaciones_establecimiento" rows="3"><?= $v('observaciones_establecimiento') ?></textarea></div>
<div class="col-12"><label class="form-label">Plan de mejoramiento</label><div class="table-responsive"><table class="table table-bordered align-middle"><thead class="table-light"><tr><th>Requerimiento</th><th>AcciÃ³n</th><th>Responsable</th><th>Fecha inicial</th><th>Fecha final</th></tr></thead><tbody><?php for($i=0;$i<3;$i++): ?><tr><?php foreach(['requerimiento','accion','responsable','fecha_inicio','fecha_fin'] as $field): ?><td><input class="form-control form-control-sm" name="plan[<?= $i ?>][<?= $field ?>]" value="<?= $v("plan[$i][$field]") ?>"></td><?php endforeach; ?></tr><?php endfor; ?></tbody></table></div></div>
<div class="col-md-6"><label class="form-label">Nombre del funcionario</label><input class="form-control" name="firma_funcionario_nombre" value="<?= $v('firma_funcionario_nombre') ?>"></div><div class="col-md-6"><label class="form-label">CÃ©dula del funcionario</label><input class="form-control" name="firma_funcionario_cedula" value="<?= $v('firma_funcionario_cedula', $data['funcionario_cedula'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Nombre de quien atiende</label><input class="form-control" name="persona_atiende" value="<?= $v('persona_atiende') ?>"></div><div class="col-md-6"><label class="form-label">CÃ©dula de quien atiende</label><input class="form-control" name="persona_atiende_cedula" value="<?= $v('persona_atiende_cedula') ?>"></div>
</div><div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top"><button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="045"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)</button><button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="045"><i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF</button></div></form></main>
<script src=../assets/js/guardar-actas.js></script>
</body></html>

