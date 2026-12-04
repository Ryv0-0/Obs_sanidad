<?php
require_once __DIR__ . '/../config.php';

$registro_data = [];
$id = $_GET['id'] ?? '';
if ($id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $datos = json_decode($row['datos_json'], true);
        if (is_array($datos)) {
            $registro_data = $datos;
        }
    }
}

$v = static function (string $key, string $default = '') use ($registro_data): string {
    $value = $registro_data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$selected = static function (string $key, string $value) use ($registro_data): string {
    return (string) ($registro_data[$key] ?? '') === $value ? ' selected' : '';
};
$checked = static function (string $key, string $value) use ($registro_data): string {
    $current = $registro_data[$key] ?? $registro_data[$key . '[]'] ?? [];
    $current = is_array($current) ? $current : [$current];
    return in_array($value, array_map('strval', $current), true) ? ' checked' : '';
};

$mesesEspanol = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];
$diaAuto = $registro_data['fecha_notificacion_dia'] ?? date('d');
$mesAuto = $registro_data['fecha_notificacion_mes'] ?? $mesesEspanol[(int) date('n')];
$anoAuto = $registro_data['fecha_notificacion_ano'] ?? date('Y');
$ciudadAuto = $registro_data['fecha_notificacion_ciudad'] ?? 'El Carmen de Viboral';
$textoRequerimientoFijo = 'Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados en la presente acta.';

$bloques = [
    1 => [
        'titulo' => 'Condiciones Sanitarias del Vehículo / Diseño de la unidad de transporte',
        'referencia' => 'Art. 98 Decreto 561/1984; Art. 365, 367-369, 373 Decreto 2278/1982; Art. 57-59 Decreto 616/2006; Art. 29 núm. 5 y 9 Res. 2674/2013; Art. 4 Res. 2505/2004',
        'items' => [['1_1', '1.1 Diseño sanitario del vehículo']],
    ],
    2 => [
        'titulo' => 'Equipos y Utensilios',
        'referencia' => 'Art. 98 Dec. 561/1984; Art. 366, 368 Dec. 2278/1982; Art. 4 Res. 2505/2004; Art. 29 núm. 1 y 5, Art. 9 núm. 1 y 2 Res. 2674/2013; Res. 683, 4142 y 4143 de 2012, 834 y 835 de 2013',
        'items' => [['2_1', '2.1 Condiciones de los utensilios']],
    ],
    3 => [
        'titulo' => 'Personal Manipulador de Alimentos',
        'items' => [
            ['3_1', '3.1 Estado de salud', 'Art. 11 núm. 5, Art. 14 núm. 12 Res. 2674/2013'],
            ['3_2', '3.2 Reconocimiento Médico', 'Art. 11 núm. 1, 2, 3, 4 Res. 2674/2013'],
            ['3_3', '3.3 Prácticas higiénicas', 'Art. 14 núm. 1-14, Art. 36, Art. 35 núm. 5 y 7 Res. 2674/2013'],
            ['3_4', '3.4 Educación y Capacitación', 'Art. 12 y 13, Art. 36 Res. 2674/2013'],
        ],
    ],
    4 => [
        'titulo' => 'Saneamiento',
        'items' => [['4_1', '4.1 Limpieza del vehículo', 'Art. 29 núm. 4 y 5 Res. 2674/2013']],
    ],
    5 => [
        'titulo' => 'Verificación sobre el Producto (Requisitos Higiénicos)',
        'items' => [
            ['5_1', '5.1 Condiciones de conservación del producto', 'Art. 368, 369, 373 Dec. 2278/1982; Art. 89, 97, 98, 99 Dec. 561/1984; Art. 29 núm. 6-8, Art. 30 parágrafo 1 y 2 Res. 2674/2013'],
            ['5_2', '5.2 Empaque, Rotulado y vida útil', 'Art. 73 Dec. 561/1984; Decreto 5109 de 2005; Art. 19 num. 2, Art. 29 num. 1 Res. 2674/2013'],
        ],
    ],
];

$valoresAspecto = [
    '1_1' => ['A' => 12, 'AR' => 6,   'I' => 0],
    '2_1' => ['A' => 12, 'AR' => 6,   'I' => 0],
    '3_1' => ['A' => 13, 'AR' => 6.5, 'I' => 0],
    '3_2' => ['A' => 4,  'AR' => 2,   'I' => 0],
    '3_3' => ['A' => 13, 'AR' => 6.5, 'I' => 0],
    '3_4' => ['A' => 6,  'AR' => 3,   'I' => 0],
    '4_1' => ['A' => 15, 'AR' => 7.5, 'I' => 0],
    '5_1' => ['A' => 20, 'AR' => null,'I' => 0],
    '5_2' => ['A' => 5,  'AR' => 2.5, 'I' => 0],
];

$ponderacionesBloque = [1 => 12, 2 => 12, 3 => 36, 4 => 15, 5 => 25];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FT-GSA-020 - Observatorio de Sanidad Municipal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css">
    <style>
        body { background-color: #F1F5F9; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; color: #1E293B; }
        .form-card-custom { background: #fff; border: 1px solid #E2E8F0; border-radius: 16px; box-shadow: 0 4px 20px rgba(20, 59, 110, .08); }
        .form-header-custom { background-color: #143B6E; color: #fff; border-radius: 16px 16px 0 0; padding: 20px 25px; }
        .section-title { color: #143B6E; font-weight: 700; font-size: 1.15rem; border-bottom: 2px solid #E2E8F0; padding-bottom: 8px; margin: 30px 0 20px; }
        .block-title { background-color: #143B6E; color: #fff; font-weight: 700; padding: 10px 15px; border-radius: 8px; margin: 25px 0 10px; font-size: .95rem; text-transform: uppercase; }
        .form-label { color: #143B6E; font-size: .9rem; font-weight: 600; }
        .form-control, .form-select { background-color: #F8FAFC !important; border: 1.5px solid #CBD5E1 !important; border-radius: 10px !important; padding: 10px 14px; color: #1E293B !important; }
        .form-control[readonly] { background-color: #E2E8F0 !important; color: #334155 !important; cursor: not-allowed; font-weight: 600; }
        .form-control:focus, .form-select:focus { background-color: #fff !important; border-color: #143B6E !important; box-shadow: 0 0 0 3px rgba(20, 59, 110, .15) !important; }
        .table-custom th { background-color: #E2E8F0 !important; color: #143B6E !important; font-size: .78rem; font-weight: 700; text-align: center; vertical-align: middle; border: 1px solid #CBD5E1; }
        .table-custom td { font-size: .84rem; vertical-align: middle; border: 1px solid #CBD5E1; padding: 8px; }
        .celda-bloqueada-negra { background-color: #000000 !important; color: #000000 !important; pointer-events: none; user-select: none; }
        .summary-box { background-color: #F8FAFC; border: 1px solid #CBD5E1; border-radius: 10px; padding: 12px 16px; margin-bottom: 20px; }
        .sumatoria-strip { background-color: #EFF6FF; border: 1px dashed #143B6E; border-radius: 8px; padding: 8px 12px; margin-top: 8px; font-size: .88rem; }
        .legal-text { display: block; color: #475569; font-size: .72rem; font-style: italic; margin-top: 4px; }
        .sign-canvas { display: block; width: 100%; max-width: 360px; height: 120px; background: #fff; touch-action: none; cursor: crosshair; }
        .signature-card { border: 1px solid #CBD5E1; border-radius: 12px; padding: 16px; height: 100%; }
    </style>
</head>
<body>
<main class="container py-4 py-lg-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">
                <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
            </a>
            <div class="card form-card-custom">
                <div class="form-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h1 class="h4 m-0 fw-bold"><i class="fa-solid fa-truck-fast me-2"></i>FT-GSA-020: Acta de inspección sanitaria</h1>
                        <p class="m-0 small text-light opacity-75">Vehículos transportadores de alimentos</p>
                    </div>
                    <span class="badge bg-light text-dark px-3 py-2 fw-bold">Alcaldía de El Carmen de Viboral</span>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form id="form-acta-gsa-020">
                        <input type="hidden" name="formato" value="020">
                        <input type="hidden" name="id" value="<?= $v('id', $id) ?>">

                        <h2 class="section-title mt-0">1. Datos generales y de identificación del vehículo</h2>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="ciudad" class="form-label">Ciudad *</label>
                                <input type="text" class="form-control" id="ciudad" name="ciudad" value="<?= $v('ciudad', 'El Carmen de Viboral') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="fecha_visita" class="form-label">Fecha de visita *</label>
                                <input type="date" class="form-control" id="fecha_visita" name="fecha_visita" value="<?= $v('fecha_visita', date('Y-m-d')) ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="acta_numero" class="form-label">Acta número</label>
                                <input type="text" class="form-control" id="acta_numero" name="acta_numero" value="<?= $v('acta_numero') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="nombre_propietario" class="form-label">Nombre del propietario *</label>
                                <input type="text" class="form-control" id="nombre_propietario" name="nombre_propietario" value="<?= $v('nombre_propietario') ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="tipo_identificacion" class="form-label">Tipo de identificación</label>
                                <select class="form-select" id="tipo_identificacion" name="tipo_identificacion">
                                    <option value="">Seleccione</option>
                                    <option value="C.C."<?= $selected('tipo_identificacion', 'C.C.') ?>>C.C.</option>
                                    <option value="C.E."<?= $selected('tipo_identificacion', 'C.E.') ?>>C.E.</option>
                                    <option value="NIT"<?= $selected('tipo_identificacion', 'NIT') ?>>NIT</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="numero_documento" class="form-label">Número de documento</label>
                                <input type="text" class="form-control" id="numero_documento" name="numero_documento" value="<?= $v('numero_documento') ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="placa_vehiculo" class="form-label">Placa del vehículo</label>
                                <input type="text" class="form-control" id="placa_vehiculo" name="placa_vehiculo" value="<?= $v('placa_vehiculo') ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="numero_inscripcion" class="form-label">Número de inscripción *</label>
                                <input type="text" class="form-control" id="numero_inscripcion" name="numero_inscripcion" value="<?= $v('numero_inscripcion') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="telefonos" class="form-label">Teléfonos</label>
                                <input type="text" class="form-control" id="telefonos" name="telefonos" value="<?= $v('telefonos') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="correo_propietario" class="form-label">Correo del propietario</label>
                                <input type="email" class="form-control" id="correo_propietario" name="correo_propietario" value="<?= $v('correo_propietario') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="direccion_notificacion" class="form-label">Dirección de notificación *</label>
                                <input type="text" class="form-control" id="direccion_notificacion" name="direccion_notificacion" value="<?= $v('direccion_notificacion') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="departamento" class="form-label">Departamento *</label>
                                <input type="text" class="form-control" id="departamento" name="departamento" value="<?= $v('departamento', 'Antioquia') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="municipio" class="form-label">Municipio *</label>
                                <input type="text" class="form-control" id="municipio" name="municipio" value="<?= $v('municipio', 'El Carmen de Viboral') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="clase_vehiculo" class="form-label">Clase de vehículo</label>
                                <select class="form-select" id="clase_vehiculo" name="clase_vehiculo">
                                    <option value="">Seleccione</option>
                                    <option value="Camioneta"<?= $selected('clase_vehiculo', 'Camioneta') ?>>Camioneta</option>
                                    <option value="Camión"<?= $selected('clase_vehiculo', 'Camión') ?>>Camión</option>
                                    <option value="Moto"<?= $selected('clase_vehiculo', 'Moto') ?>>Moto</option>
                                    <option value="Otro"<?= $selected('clase_vehiculo', 'Otro') ?>>Otro</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-none" id="clase_vehiculo_cual_container">
                                <label for="clase_vehiculo_cual" class="form-label">Cual</label>
                                <input type="text" class="form-control" id="clase_vehiculo_cual" name="clase_vehiculo_cual" value="<?= $v('clase_vehiculo_cual') ?>">
                            </div>
                            <div class="col-md-4">
                                <label for="marca" class="form-label">Marca *</label>
                                <input type="text" class="form-control" id="marca" name="marca" value="<?= $v('marca') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="modelo" class="form-label">Modelo *</label>
                                <input type="text" class="form-control" id="modelo" name="modelo" value="<?= $v('modelo') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="color" class="form-label">Color *</label>
                                <input type="text" class="form-control" id="color" name="color" value="<?= $v('color') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="tipo_alimento_transportado" class="form-label">Tipo de alimento transportado *</label>
                                <input type="text" class="form-control" id="tipo_alimento_transportado" name="tipo_alimento_transportado" value="<?= $v('tipo_alimento_transportado') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <span class="form-label d-block">Sistema de refrigeración</span>
                                <div class="d-flex gap-4 pt-2">
                                    <div class="form-check"><input class="form-check-input" type="radio" id="sistema_refrigeracion_si" name="sistema_refrigeracion" value="SI"<?= $checked('sistema_refrigeracion', 'SI') ?>><label class="form-check-label" for="sistema_refrigeracion_si">Sí</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" id="sistema_refrigeracion_no" name="sistema_refrigeracion" value="NO"<?= $checked('sistema_refrigeracion', 'NO') ?>><label class="form-check-label" for="sistema_refrigeracion_no">No</label></div>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <label for="horario_dia_funcionamiento" class="form-label">Horario / día de funcionamiento *</label>
                                <input type="text" class="form-control" id="horario_dia_funcionamiento" name="horario_dia_funcionamiento" value="<?= $v('horario_dia_funcionamiento') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="numero_trabajadores" class="form-label">Número de trabajadores *</label>
                                <input type="number" class="form-control" id="numero_trabajadores" name="numero_trabajadores" min="0" step="1" value="<?= $v('numero_trabajadores') ?>" required>
                            </div>
                        </div>

                        <h2 class="section-title">2. Concepto sanitario de la última visita</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="ultima_visita_concepto" class="form-label">Concepto</label>
                                <select class="form-select" id="ultima_visita_concepto" name="ultima_visita_concepto">
                                    <option value="">Seleccione</option>
                                    <option value="Favorable"<?= $selected('ultima_visita_concepto', 'Favorable') ?>>Favorable</option>
                                    <option value="Desfavorable"<?= $selected('ultima_visita_concepto', 'Desfavorable') ?>>Desfavorable</option>
                                    <option value="Favorable con requerimientos"<?= $selected('ultima_visita_concepto', 'Favorable con requerimientos') ?>>Favorable con requerimientos</option>
                                    <option value="Otro - Especifique"<?= $selected('ultima_visita_concepto', 'Otro - Especifique') ?>>Otro - Especifique</option>
                                </select>
                            </div>
                            <div class="col-md-6 d-none" id="ultima_visita_concepto_cual_container">
                                <label for="ultima_visita_concepto_cual" class="form-label">Especifique otro concepto</label>
                                <input type="text" class="form-control" id="ultima_visita_concepto_cual" name="ultima_visita_concepto_cual" value="<?= $v('ultima_visita_concepto_cual') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="ultima_visita_fecha" class="form-label">Fecha de la última visita</label>
                                <input type="date" class="form-control" id="ultima_visita_fecha" name="ultima_visita_fecha" value="<?= $v('ultima_visita_fecha') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="porcentaje_cumplimiento_ultima" class="form-label">Porcentaje de cumplimiento de la última visita</label>
                                <div class="input-group"><input type="number" class="form-control" id="porcentaje_cumplimiento_ultima" name="porcentaje_cumplimiento_ultima" min="0" max="100" step="0.01" value="<?= $v('porcentaje_cumplimiento_ultima') ?>"><span class="input-group-text">%</span></div>
                            </div>
                        </div>

                        <h2 class="section-title">3. Motivo de la visita</h2>
                        <?php
                        $motivos = [
                            'Programación',
                            'Solicitud del interesado',
                            'Solicitud oficial',
                            'Evaluación',
                            'Evento de interés en salud pública',
                            'Asociada a Peticiones Quejas y Reclamos - PQR',
                            'Solicitud de práctica de pruebas',
                            'Procesos sancionatorios administrativos',
                        ];
                        ?>
                        <div class="row g-2 bg-light border rounded p-3 mx-0">
                            <?php foreach ($motivos as $index => $motivo): $inputId = 'motivo_visita_' . $index; ?>
                                <div class="col-12 col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="motivo_visita[]" id="<?= $inputId ?>" value="<?= htmlspecialchars($motivo, ENT_QUOTES, 'UTF-8') ?>"<?= $checked('motivo_visita', $motivo) ?>>
                                        <label class="form-check-label" for="<?= $inputId ?>"><?= htmlspecialchars($motivo, ENT_QUOTES, 'UTF-8') ?></label>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <h2 class="section-title">4. Evaluación y calificación de bloques</h2>
                        <p class="small text-muted">A = Aceptable (100% de la ponderación del aspecto); AR = Aceptable con Requerimiento (50%); I = Inaceptable (0%). Marque C de forma independiente si el aspecto es crítico.</p>
                        <?php foreach ($bloques as $numero => $bloque): ?>
                            <h3 class="block-title">Bloque <?= $numero ?>: <?= htmlspecialchars($bloque['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <?php if (!empty($bloque['referencia'])): ?><p class="legal-text"><?= htmlspecialchars($bloque['referencia'], ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
                            <p class="small fw-bold text-primary">Ponderación del bloque: <?= $ponderacionesBloque[$numero] ?>% del total</p>
                            <div class="table-responsive">
                                <table class="table table-custom align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width: 38%;">Aspecto evaluado</th>
                                            <th style="width: 8%;">A</th>
                                            <th style="width: 8%;">AR</th>
                                            <th style="width: 8%;">I</th>
                                            <th style="width: 8%;">C<br><small>Crítico</small></th>
                                            <th style="width: 30%;">Hallazgos *</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php foreach ($bloque['items'] as $item): 
                                        [$codigo, $titulo] = $item; 
                                        $referencia = $item[2] ?? ''; 
                                        $vals = $valoresAspecto[$codigo]; 
                                    ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8') ?></strong>
                                                <span class="legal-text">Ponderación máxima: <?= $vals['A'] ?>%</span>
                                                <?php if ($referencia !== ''): ?><span class="legal-text"><?= htmlspecialchars($referencia, ENT_QUOTES, 'UTF-8') ?></span><?php endif; ?>
                                            </td>
                                            <?php foreach (['A', 'AR', 'I'] as $calificacion): 
                                                $puntaje = $vals[$calificacion];
                                                if ($puntaje === null): ?>
                                                    <td class="text-center celda-bloqueada-negra" title="No aplica"></td>
                                                <?php else: 
                                                    $radioId = 'eval_' . $codigo . '_' . strtolower($calificacion); ?>
                                                    <td class="text-center">
                                                        <div class="d-flex flex-column align-items-center">
                                                            <input class="form-check-input mb-1" type="radio" id="<?= $radioId ?>" name="eval_<?= $codigo ?>" value="<?= $calificacion ?>"<?= $checked('eval_' . $codigo, $calificacion) ?> required>
                                                            <small class="fw-bold text-muted"><?= $puntaje ?></small>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                            <td class="text-center"><input class="form-check-input critico-item" type="checkbox" id="critico_<?= $codigo ?>" name="critico_<?= $codigo ?>" value="1"<?= $checked('critico_' . $codigo, '1') ?>></td>
                                            <td><textarea class="form-control form-control-sm hallazgo-item" name="hallazgos_<?= $codigo ?>" rows="2" required><?= $v('hallazgos_' . $codigo) ?></textarea></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="summary-box" aria-live="polite">
                                <div class="row g-2 text-center align-items-center">
                                    <div class="col-6 col-md"><strong>Favorables (A):</strong> <span id="conteo-a-bloque-<?= $numero ?>">0</span></div>
                                    <div class="col-6 col-md"><strong>Requerimientos (AR):</strong> <span id="conteo-ar-bloque-<?= $numero ?>">0</span></div>
                                    <div class="col-6 col-md"><strong>Desfavorables (I):</strong> <span id="conteo-i-bloque-<?= $numero ?>">0</span></div>
                                    <div class="col-6 col-md"><strong>% Bloque (<?= $ponderacionesBloque[$numero] ?>%):</strong> <span id="cumplimiento-bloque-<?= $numero ?>">Pendiente</span></div>
                                    <div class="col-12"><strong>Aporte al cumplimiento total:</strong> <span id="aporte-bloque-<?= $numero ?>">Pendiente</span></div>
                                </div>
                                <div class="sumatoria-strip row g-2 text-center align-items-center">
                                    <div class="col-12 col-md-3 fw-bold text-primary">Sumatoria de cada calificación:</div>
                                    <div class="col-4 col-md-3"><strong>Suma A:</strong> <span id="suma-a-bloque-<?= $numero ?>">0</span></div>
                                    <div class="col-4 col-md-3"><strong>Suma AR:</strong> <span id="suma-ar-bloque-<?= $numero ?>">0</span></div>
                                    <div class="col-4 col-md-3"><strong>Suma I:</strong> <span id="suma-i-bloque-<?= $numero ?>">0</span></div>
                                </div>
                                <input type="hidden" name="porcentaje_bloque_<?= $numero ?>" id="input-porcentaje-bloque-<?= $numero ?>" value="<?= $v('porcentaje_bloque_' . $numero) ?>">
                                <input type="hidden" name="aporte_bloque_<?= $numero ?>" id="input-aporte-bloque-<?= $numero ?>" value="<?= $v('aporte_bloque_' . $numero) ?>">
                                <input type="hidden" name="conteo_a_bloque_<?= $numero ?>" id="input-conteo-a-bloque-<?= $numero ?>" value="<?= $v('conteo_a_bloque_' . $numero, '0') ?>">
                                <input type="hidden" name="conteo_ar_bloque_<?= $numero ?>" id="input-conteo-ar-bloque-<?= $numero ?>" value="<?= $v('conteo_ar_bloque_' . $numero, '0') ?>">
                                <input type="hidden" name="conteo_i_bloque_<?= $numero ?>" id="input-conteo-i-bloque-<?= $numero ?>" value="<?= $v('conteo_i_bloque_' . $numero, '0') ?>">
                                <input type="hidden" name="suma_a_bloque_<?= $numero ?>" id="input-suma-a-bloque-<?= $numero ?>" value="<?= $v('suma_a_bloque_' . $numero, '0') ?>">
                                <input type="hidden" name="suma_ar_bloque_<?= $numero ?>" id="input-suma-ar-bloque-<?= $numero ?>" value="<?= $v('suma_ar_bloque_' . $numero, '0') ?>">
                                <input type="hidden" name="suma_i_bloque_<?= $numero ?>" id="input-suma-i-bloque-<?= $numero ?>" value="<?= $v('suma_i_bloque_' . $numero, '0') ?>">
                            </div>
                        <?php endforeach; ?>

                        <h2 class="section-title">5. Concepto sanitario final y nivel de cumplimiento</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="concepto_sanitario_final" class="form-label">Concepto sanitario final</label>
                                <input type="text" class="form-control" id="concepto_sanitario_final_visual" value="<?= $v('concepto_sanitario_final', 'Pendiente de calificación') ?>" readonly>
                                <input type="hidden" name="concepto_sanitario_final" id="concepto_sanitario_final" value="<?= $v('concepto_sanitario_final') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="porcentaje_cumplimiento_total" class="form-label">Porcentaje de cumplimiento total</label>
                                <div class="input-group"><input type="number" class="form-control" id="porcentaje_cumplimiento_total" name="porcentaje_cumplimiento_total" min="0" max="100" step="0.01" value="<?= $v('porcentaje_cumplimiento_total') ?>" readonly><span class="input-group-text">%</span></div>
                            </div>
                        </div>

                        <h2 class="section-title">6. Muestras, requerimientos y medidas</h2>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="numero_total_muestras" class="form-label">Número total de muestras</label>
                                <input type="number" class="form-control" id="numero_total_muestras" name="numero_total_muestras" min="0" step="1" value="<?= $v('numero_total_muestras') ?>">
                            </div>
                            <div class="col-md-6">
                                <label for="numero_acta_toma_muestras" class="form-label">Número de acta de toma de muestras</label>
                                <input type="text" class="form-control" id="numero_acta_toma_muestras" name="numero_acta_toma_muestras" value="<?= $v('numero_acta_toma_muestras') ?>">
                            </div>
                            <div class="col-12">
                                <label for="requerimientos_sanitarios" class="form-label">Requerimientos sanitarios (Texto fijo normativo)</label>
                                <textarea class="form-control" id="requerimientos_sanitarios" name="requerimientos_sanitarios" rows="2" readonly><?= htmlspecialchars($textoRequerimientoFijo, ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>
                            <div class="col-12">
                                <span class="form-label d-block">Aplicación de medida de seguridad</span>
                                <div class="d-flex flex-wrap gap-4 mb-2">
                                    <div class="form-check"><input class="form-check-input" type="radio" id="aplicacion_medida_si" name="aplicacion_medida_seguridad" value="Sí"<?= $checked('aplicacion_medida_seguridad', 'Sí') ?>><label class="form-check-label" for="aplicacion_medida_si">Sí</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" id="aplicacion_medida_no" name="aplicacion_medida_seguridad" value="No"<?= $checked('aplicacion_medida_seguridad', 'No') ?>><label class="form-check-label" for="aplicacion_medida_no">No</label></div>
                                </div>
                                <div class="d-none" id="aplicacion_medida_seguridad_cual_container">
                                    <label for="aplicacion_medida_seguridad_cual" class="form-label">Cuál</label>
                                    <input type="text" class="form-control" id="aplicacion_medida_seguridad_cual" name="aplicacion_medida_seguridad_cual" value="<?= $v('aplicacion_medida_seguridad_cual') ?>">
                                </div>
                            </div>
                            <div class="col-12">
                                <h3 class="h6 fw-bold text-primary mt-2 mb-2">VI. Observaciones</h3>
                            </div>
                            <div class="col-md-6">
                                <label for="observaciones_autoridad" class="form-label">Por parte de la autoridad sanitaria:</label>
                                <textarea class="form-control" id="observaciones_autoridad" name="observaciones_autoridad" rows="4"><?= $v('observaciones_autoridad', $v('observaciones')) ?></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="observaciones_establecimiento" class="form-label">Por parte del establecimiento:</label>
                                <textarea class="form-control" id="observaciones_establecimiento" name="observaciones_establecimiento" rows="4"><?= $v('observaciones_establecimiento') ?></textarea>
                            </div>
                        </div>

                        <h2 class="section-title">7. Notificación y firmas (Automática)</h2>
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label for="fecha_notificacion_dia" class="form-label">Día</label>
                                <input type="text" class="form-control" id="fecha_notificacion_dia" name="fecha_notificacion_dia" value="<?= htmlspecialchars((string)$diaAuto, ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="fecha_notificacion_mes" class="form-label">Mes</label>
                                <input type="text" class="form-control" id="fecha_notificacion_mes" name="fecha_notificacion_mes" value="<?= htmlspecialchars((string)$mesAuto, ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="fecha_notificacion_ano" class="form-label">Año</label>
                                <input type="text" class="form-control" id="fecha_notificacion_ano" name="fecha_notificacion_ano" value="<?= htmlspecialchars((string)$anoAuto, ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="fecha_notificacion_ciudad" class="form-label">Ciudad</label>
                                <input type="text" class="form-control" id="fecha_notificacion_ciudad" name="fecha_notificacion_ciudad" value="<?= htmlspecialchars((string)$ciudadAuto, ENT_QUOTES, 'UTF-8') ?>" readonly>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <section class="signature-card">
                                    <h3 class="h6 fw-bold text-primary">Por parte de los funcionarios que realizan la visita</h3>
                                    <label class="form-label" for="canvas-firma-inspector-020">Firma</label>
                                    <canvas class="sign-canvas border rounded canvas-firma-dispositivo" id="canvas-firma-inspector-020" data-nombre-firma="firma_inspector" data-limpiar="clear-firma-inspector-020"></canvas>
                                    <button type="button" class="btn btn-sm btn-outline-warning mt-2" id="clear-firma-inspector-020" data-limpiar>Limpiar firma</button>
                                    <div class="mt-3"><label for="inspector_nombre" class="form-label">Nombre</label><input type="text" class="form-control" id="inspector_nombre" name="inspector_nombre" value="<?= $v('inspector_nombre') ?>"></div>
                                    <div class="mt-3"><label for="inspector_cedula" class="form-label">Cédula</label><input type="text" class="form-control" id="inspector_cedula" name="inspector_cedula" value="<?= $v('inspector_cedula') ?>"></div>
                                    <div class="mt-3"><label for="inspector_cargo" class="form-label">Cargo</label><input type="text" class="form-control" id="inspector_cargo" name="inspector_cargo" value="<?= $v('inspector_cargo') ?>"></div>
                                    <div class="mt-3"><label for="inspector_institucion" class="form-label">Institución</label><input type="text" class="form-control" id="inspector_institucion" name="inspector_institucion" value="<?= $v('inspector_institucion') ?>"></div>
                                </section>
                            </div>
                            <div class="col-md-6">
                                <section class="signature-card">
                                    <h3 class="h6 fw-bold text-primary">Por parte del establecimiento</h3>
                                    <label class="form-label" for="canvas-firma-propietario-020">Firma</label>
                                    <canvas class="sign-canvas border rounded canvas-firma-dispositivo" id="canvas-firma-propietario-020" data-nombre-firma="firma_propietario" data-limpiar="clear-firma-propietario-020"></canvas>
                                    <button type="button" class="btn btn-sm btn-outline-warning mt-2" id="clear-firma-propietario-020" data-limpiar>Limpiar firma</button>
                                    <div class="mt-3"><label for="propietario_nombre" class="form-label">Nombre</label><input type="text" class="form-control" id="propietario_nombre" name="propietario_nombre" value="<?= $v('propietario_nombre') ?>"></div>
                                    <div class="mt-3"><label for="propietario_cedula" class="form-label">Cédula</label><input type="text" class="form-control" id="propietario_cedula" name="propietario_cedula" value="<?= $v('propietario_cedula') ?>"></div>
                                    <div class="mt-3"><label for="propietario_cargo" class="form-label">Cargo</label><input type="text" class="form-control" id="propietario_cargo" name="propietario_cargo" value="<?= $v('propietario_cargo') ?>"></div>
                                </section>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end flex-wrap gap-3 mt-5 pt-3 border-top">
                            <button type="button" class="btn btn-secondary px-4 py-2 fw-bold btn-guardar-solo" data-formato="020">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar
                            </button>
                            <button type="button" class="btn btn-primary px-4 py-2 fw-bold btn-guardar-exportar" data-formato="020">
                                <i class="fa-solid fa-file-pdf me-2"></i>Guardar y exportar PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
const valoresAspectoFt020 = <?= json_encode($valoresAspecto) ?>;
const ponderacionesBloqueFt020 = <?= json_encode($ponderacionesBloque) ?>;
const firmasEdicion = {
    inspector: <?= json_encode($registro_data['firma_inspector'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
    propietario: <?= json_encode($registro_data['firma_propietario'] ?? '', JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
};

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-acta-gsa-020');
    const medidaSi = document.getElementById('aplicacion_medida_si');
    const medidaNo = document.getElementById('aplicacion_medida_no');
    const medidaContainer = document.getElementById('aplicacion_medida_seguridad_cual_container');
    const medidaInput = document.getElementById('aplicacion_medida_seguridad_cual');
    let medidaForzadaPorCritico = false;

    const formatearNumero = (num) => {
        return Number.isInteger(num) ? String(num) : num.toFixed(1).replace(/\.0$/, '');
    };

    const calcularCalificaciones = () => {
        const aportes = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
        const conteos = {
            1: { A: 0, AR: 0, I: 0 },
            2: { A: 0, AR: 0, I: 0 },
            3: { A: 0, AR: 0, I: 0 },
            4: { A: 0, AR: 0, I: 0 },
            5: { A: 0, AR: 0, I: 0 }
        };
        const sumas = {
            1: { A: 0, AR: 0, I: 0 },
            2: { A: 0, AR: 0, I: 0 },
            3: { A: 0, AR: 0, I: 0 },
            4: { A: 0, AR: 0, I: 0 },
            5: { A: 0, AR: 0, I: 0 }
        };
        let completo = true;
        let calificacionesCompletas = true;
        let criticoInaceptable = false;
        const completoPorBloque = { 1: true, 2: true, 3: true, 4: true, 5: true };

        Object.entries(valoresAspectoFt020).forEach(([codigo, valores]) => {
            const calificacion = form.querySelector(`[name="eval_${codigo}"]:checked`)?.value || '';
            const hallazgo = form.querySelector(`[name="hallazgos_${codigo}"]`).value.trim();
            const critico = form.querySelector(`[name="critico_${codigo}"]`).checked;
            const bloque = codigo.split('_')[0];

            if (calificacion && Object.prototype.hasOwnProperty.call(conteos[bloque], calificacion)) {
                conteos[bloque][calificacion]++;
                const valorCalificacion = valores[calificacion] ?? 0;
                sumas[bloque][calificacion] += valorCalificacion;
                aportes[bloque] += valorCalificacion;
            } else {
                completo = false;
                calificacionesCompletas = false;
                completoPorBloque[bloque] = false;
            }

            if (!hallazgo) completo = false;

            const aporteActual = calificacion ? (valores[calificacion] ?? 0) : 0;
            let campoAporte = form.querySelector(`[name="aporte_${codigo}"]`);
            if (!campoAporte) {
                campoAporte = document.createElement('input');
                campoAporte.type = 'hidden';
                campoAporte.name = `aporte_${codigo}`;
                form.appendChild(campoAporte);
            }
            campoAporte.value = String(aporteActual);

            if (critico && calificacion === 'I') criticoInaceptable = true;
        });

        let total = 0;
        Object.entries(ponderacionesBloqueFt020).forEach(([bloque, ponderacion]) => {
            const aporte = aportes[bloque];
            const cumplimiento = (aporte / ponderacion) * 100;
            total += aporte;

            ['A', 'AR', 'I'].forEach((cal) => {
                const suf = cal.toLowerCase();
                document.getElementById(`conteo-${suf}-bloque-${bloque}`).textContent = String(conteos[bloque][cal]);
                document.getElementById(`input-conteo-${suf}-bloque-${bloque}`).value = String(conteos[bloque][cal]);
                
                const sumaFmt = formatearNumero(sumas[bloque][cal]);
                document.getElementById(`suma-${suf}-bloque-${bloque}`).textContent = sumaFmt;
                document.getElementById(`input-suma-${suf}-bloque-${bloque}`).value = sumaFmt;
            });

            document.getElementById(`cumplimiento-bloque-${bloque}`).textContent = completoPorBloque[bloque]
                ? `${cumplimiento.toFixed(1)}%`
                : 'Pendiente de calificar';
            document.getElementById(`aporte-bloque-${bloque}`).textContent = completoPorBloque[bloque]
                ? `${formatearNumero(aporte)}%`
                : 'Pendiente de calificar';
            document.getElementById(`input-porcentaje-bloque-${bloque}`).value = completoPorBloque[bloque] ? cumplimiento.toFixed(1) : '';
            document.getElementById(`input-aporte-bloque-${bloque}`).value = completoPorBloque[bloque] ? formatearNumero(aporte) : '';
        });

        const porcentajeTotal = calificacionesCompletas ? total : 0;
        const concepto = !calificacionesCompletas ? '' : (criticoInaceptable
            ? 'Desfavorable'
            : (total >= 90 ? 'Favorable' : (total >= 60 ? 'Favorable con requerimientos' : 'Desfavorable')));
        document.getElementById('porcentaje_cumplimiento_total').value = calificacionesCompletas ? porcentajeTotal.toFixed(2) : '';
        document.getElementById('concepto_sanitario_final').value = concepto;
        document.getElementById('concepto_sanitario_final_visual').value = concepto || 'Pendiente de calificación';
        form.querySelector('[name="porcentaje_total"]').value = calificacionesCompletas ? porcentajeTotal.toFixed(2) : '';

        if (criticoInaceptable) {
            medidaSi.checked = true;
            medidaForzadaPorCritico = true;
        } else if (medidaForzadaPorCritico) {
            medidaSi.checked = false;
            medidaNo.checked = false;
            medidaForzadaPorCritico = false;
        }
        medidaContainer.classList.toggle('d-none', !medidaSi.checked);
        medidaInput.required = criticoInaceptable || medidaSi.checked;

        const aviso = document.getElementById('aviso-critico-ft020');
        aviso.classList.toggle('d-none', !criticoInaceptable);
        aviso.setAttribute('aria-hidden', criticoInaceptable ? 'false' : 'true');
        return { completo, criticoInaceptable };
    };

    form.querySelectorAll('input[name^="eval_"], input.critico-item, textarea.hallazgo-item').forEach((input) => {
        input.addEventListener('change', calcularCalificaciones);
        input.addEventListener('input', calcularCalificaciones);
    });
    form.querySelectorAll('[name="aplicacion_medida_seguridad"]').forEach((radio) => {
        radio.addEventListener('change', () => {
            if (medidaForzadaPorCritico) {
                calcularCalificaciones();
            } else {
                medidaContainer.classList.toggle('d-none', !medidaSi.checked);
                medidaInput.required = medidaSi.checked;
            }
        });
    });
    document.addEventListener('click', (event) => {
        const boton = event.target.closest('.btn-guardar-solo[data-formato="020"], .btn-guardar-exportar[data-formato="020"]');
        if (!boton) return;
        const resultado = calcularCalificaciones();
        if (!resultado.completo || !form.checkValidity()) {
            event.preventDefault();
            event.stopImmediatePropagation();
            form.reportValidity();
            return;
        }
        if (resultado.criticoInaceptable && medidaNo.checked) {
            event.preventDefault();
            event.stopImmediatePropagation();
            medidaSi.checked = true;
            medidaNo.checked = false;
            medidaContainer.classList.remove('d-none');
            medidaInput.required = true;
            form.reportValidity();
        }
    }, true);

    form.insertAdjacentHTML('afterbegin', '<input type="hidden" name="porcentaje_total" value="">');
    form.insertAdjacentHTML('afterbegin', '<div id="aviso-critico-ft020" class="alert alert-danger d-none" role="alert" aria-hidden="true"><strong>Hallazgo crítico calificado como I:</strong> el concepto sanitario es desfavorable y debe aplicarse una medida sanitaria de seguridad. Indique cuál antes de guardar o exportar.</div>');
    calcularCalificaciones();

    const dependientes = [
        ['clase_vehiculo', 'clase_vehiculo_cual_container', 'clase_vehiculo_cual', 'Otro'],
        ['ultima_visita_concepto', 'ultima_visita_concepto_cual_container', 'ultima_visita_concepto_cual', 'Otro - Especifique']
    ];
    dependientes.forEach(([selectId, containerId, inputId, visibleValue]) => {
        const select = document.getElementById(selectId);
        const container = document.getElementById(containerId);
        const input = document.getElementById(inputId);
        const actualizar = () => {
            const visible = select.value === visibleValue;
            container.classList.toggle('d-none', !visible);
            input.required = visible;
            if (!visible) input.value = '';
        };
        select.addEventListener('change', actualizar);
        actualizar();
    });

    [
        ['canvas-firma-inspector-020', firmasEdicion.inspector],
        ['canvas-firma-propietario-020', firmasEdicion.propietario]
    ].forEach(([id, source]) => {
        if (typeof source !== 'string' || !source.startsWith('data:image/')) return;
        const canvas = document.getElementById(id);
        const image = new Image();
        image.onload = () => {
            canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
            canvas.setAttribute('data-vacio', 'false');
        };
        image.src = source;
    });
});
</script>
<script src="../assets/js/guardar-actas.js"></script>
</body>
</html>