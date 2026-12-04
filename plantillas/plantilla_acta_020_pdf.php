<?php
require_once __DIR__ . '/../config.php';

$postData = $_POST;
$id = $_GET['id'] ?? ($postData['id'] ?? '');
if (empty($postData) && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $datos = json_decode($row['datos_json'], true);
        if (is_array($datos)) {
            $postData = $datos;
        }
    }
}

$v = static function (string $key, string $default = '') use ($postData): string {
    $value = $postData[$key] ?? $default;
    return is_scalar($value) ? (string) $value : '';
};
$e = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
$date = static function (string $value): string {
    $parsed = DateTime::createFromFormat('Y-m-d', $value);
    return $parsed && $parsed->format('Y-m-d') === $value ? $parsed->format('d/m/Y') : $value;
};

$mesesEspanol = [
    1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
    5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
    9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
];
$notifDia = $v('fecha_notificacion_dia', date('d'));
$notifMes = $v('fecha_notificacion_mes', $mesesEspanol[(int) date('n')]);
$notifAno = $v('fecha_notificacion_ano', date('Y'));
$notifCiudad = $v('fecha_notificacion_ciudad', 'El Carmen de Viboral');
$textoRequerimientoFijo = 'Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados en la presente acta.';

$motivos = $postData['motivo_visita'] ?? $postData['motivo_visita[]'] ?? [];
$motivos = is_array($motivos) ? array_map('strval', $motivos) : [(string) $motivos];
$calificaciones = ['A', 'AR', 'I', 'C'];
$conceptosFinales = [
    'Favorable' => 'Favorable (90-100%)',
    'Favorable con requerimientos' => 'Favorable con requerimientos (60-89.9%)',
    'Desfavorable' => 'Desfavorable (<59.9%)',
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
$firma = static function (string $key) use ($v): string {
    $value = $v($key);
    return preg_match('/^data:image\/(?:png|jpeg);base64,[A-Za-z0-9+\/=\r\n]+$/D', $value) ? $value : '';
};
$field = static function (string $key, string $label) use ($v, $e): void {
    echo '<tr><th>' . $e($label) . '</th><td>' . nl2br($e($v($key))) . '</td></tr>';
};
$cell = static function (string $key, string $label) use ($v, $e): void {
    echo '<td width="25%"><span class="field-label">' . $e($label) . ':</span> <span class="field-value">' . nl2br($e($v($key))) . '</span></td>';
};
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>FT-GSA-020 - Inspección sanitaria de vehículos transportadores</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 7px; color: #000; line-height: 1.1; margin: 0; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2px; }
        th, td { border: 1.1px solid #000; padding: 3px; vertical-align: middle; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .bg-gray { background-color: #d9d9d9; font-weight: bold; text-align: center; font-size: 7.5px; padding: 3px; }
        .bg-subgray { background-color: #efefef; font-weight: bold; font-size: 7px; padding: 2px 4px; }
        .celda-negra { background-color: #000 !important; color: #000 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .field-label { font-size: 6px; color: #333; font-weight: bold; text-transform: uppercase; }
        .field-value { font-weight: bold; color: #000; font-size: 7.5px; }
        .firma-img { max-width: 145px; max-height: 42px; object-fit: contain; }
        .firma-linea { height: 36px; border-bottom: 1px solid #000; }
        .acciones { text-align: center; margin: 15px; }
        .cabecera td { text-align: center; }
        .cabecera img { max-width: 55px; max-height: 45px; object-fit: contain; }
        h1 { margin: 3px; color: #000; font-size: 8.5px; }
        .datos th { width: 30%; background: #d9d9d9; font-size: 6px; }
        .datos td { font-size: 7px; }
        .referencia { font-size: 6px; font-style: italic; }
        .nota { font-size: 6px; }
        .firma-tabla { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .firma-tabla td { width: 50%; padding: 4px; vertical-align: top; }
        @page { size: letter; margin: 8mm; }
        @media print { .acciones { display: none; } }
    </style>
</head>
<body>
<main class="hoja">
    <table class="cabecera">
        <tr>
            <td width="15%" class="text-center"><img src="../img/logo_izq.jpg" width="55" height="45" alt="Logo Alcaldía"></td>
            <td>
                REPÚBLICA DE COLOMBIA · ANTIOQUIA<br>
                MUNICIPIO DE EL CARMEN DE VIBORAL · SECRETARÍA DE SALUD
                <h1>ACTA DE INSPECCIÓN SANITARIA DE VEHÍCULOS TRANSPORTADORES DE ALIMENTOS</h1>
                <strong>FT-GSA-020</strong>
            </td>
            <td width="15%" class="text-center"><img src="../img/logo_der.jpg" width="45" height="40" alt="Logo Secretaría"></td>
        </tr>
    </table>

    <table><tr><td colspan="4" class="bg-gray">I. DATOS GENERALES Y DE IDENTIFICACIÓN DEL VEHÍCULO</td></tr></table>
    <table class="datos">
        <tr><?php $cell('ciudad', 'Ciudad'); ?><td width="25%"><span class="field-label">Fecha de visita:</span> <span class="field-value"><?= $e($date($v('fecha_visita'))) ?></span></td><?php $cell('acta_numero', 'Acta número'); ?><td width="25%"></td></tr>
        <tr><?php $cell('nombre_propietario', 'Nombre del propietario'); ?><?php $cell('tipo_identificacion', 'Tipo de identificación'); ?><?php $cell('numero_documento', 'Número de documento'); ?><?php $cell('placa_vehiculo', 'Placa del vehículo'); ?></tr>
        <tr><?php $cell('numero_inscripcion', 'Número de inscripción'); ?><?php $cell('telefonos', 'Teléfonos'); ?><?php $cell('correo_propietario', 'Correo del propietario'); ?><?php $cell('direccion_notificacion', 'Dirección de notificación'); ?></tr>
        <tr><?php $cell('departamento', 'Departamento'); ?><?php $cell('municipio', 'Municipio'); ?><?php $cell('clase_vehiculo', 'Clase de vehículo'); ?><?php $cell('clase_vehiculo_cual', 'Cuál'); ?></tr>
        <tr><?php $cell('marca', 'Marca'); ?><?php $cell('modelo', 'Modelo'); ?><?php $cell('color', 'Color'); ?><?php $cell('tipo_alimento_transportado', 'Tipo de alimento transportado'); ?></tr>
        <tr><?php $cell('sistema_refrigeracion', 'Sistema de refrigeración'); ?><?php $cell('horario_dia_funcionamiento', 'Horario / día de funcionamiento'); ?><?php $cell('numero_trabajadores', 'Número de trabajadores'); ?><td width="25%"></td></tr>
    </table>

    <table><tr><td colspan="4" class="bg-gray">II. CONCEPTO SANITARIO DE LA ÚLTIMA VISITA</td></tr></table>
    <table class="datos">
        <?php
        $field('ultima_visita_concepto', 'Concepto');
        $field('ultima_visita_concepto_cual', 'Especifique otro concepto');
        echo '<tr><th>Fecha de la última visita</th><td>' . $e($date($v('ultima_visita_fecha'))) . '</td></tr>';
        echo '<tr><th>Porcentaje de cumplimiento de la última visita</th><td>' . $e($v('porcentaje_cumplimiento_ultima')) . '%</td></tr>';
        ?>
    </table>

    <table><tr><td colspan="4" class="bg-gray">III. MOTIVO DE LA VISITA</td></tr></table>
    <table class="datos">
        <?php
        $opcionesMotivo = [
            'Programación',
            'Solicitud del interesado',
            'Solicitud oficial',
            'Evaluación',
            'Evento de interés en salud pública',
            'Asociada a Peticiones Quejas y Reclamos - PQR',
            'Solicitud de práctica de pruebas',
            'Procesos sancionatorios administrativos',
        ];
        foreach ($opcionesMotivo as $opcion):
        ?>
            <tr><td style="width: 8%; text-align: center"><?= in_array($opcion, $motivos, true) ? '[X]' : '[ ]' ?></td><td><?= $e($opcion) ?></td></tr>
        <?php endforeach; ?>
    </table>

    <table><tr><td colspan="7" class="bg-gray">IV. EVALUACIÓN Y CALIFICACIÓN DE BLOQUES</td></tr></table>
    <p class="nota">A = Aceptable; AR = Aceptable con Requerimiento; I = Inaceptable; C = Crítico.</p>
    <?php foreach ($bloques as $numero => $bloque): 
        $sumaA = 0; $sumaAR = 0; $sumaI = 0;
    ?>
        <table><tr><td colspan="7" class="bg-gray"><?= $numero ?>. <?= $e($bloque['titulo']) ?> (Ponderación: <?= $ponderacionesBloque[$numero] ?>%)</td></tr></table>
        <?php if (!empty($bloque['referencia'])): ?><p class="referencia"><?= $e($bloque['referencia']) ?></p><?php endif; ?>
        <table class="datos evaluacion">
            <thead>
                <tr>
                    <th style="width:4%">N°</th>
                    <th style="width:36%">Aspecto evaluado</th>
                    <th style="width:6%">A</th>
                    <th style="width:6%">AR</th>
                    <th style="width:6%">I</th>
                    <th style="width:6%">C</th>
                    <th style="width:36%">Hallazgos</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($bloque['items'] as $item):
                [$codigo, $titulo] = $item;
                $cal = $v('eval_' . $codigo);
                $hallazgosKey = 'hallazgos_' . $codigo;
                $referencia = $item[2] ?? '';
                $critico = $v('critico_' . $codigo) === '1';
                $vals = $valoresAspecto[$codigo];

                if ($cal === 'A') $sumaA += $vals['A'];
                if ($cal === 'AR' && $vals['AR'] !== null) $sumaAR += $vals['AR'];
                if ($cal === 'I') $sumaI += $vals['I'];
            ?>
                <tr>
                    <td class="text-center"><?= $e(str_replace('_', '.', $codigo)) ?></td>
                    <td><?= $e($titulo) ?><?php if ($referencia !== ''): ?><br><span class="referencia"><?= $e($referencia) ?></span><?php endif; ?></td>
                    
                    <td class="text-center fw-bold">
                        <?= $vals['A'] ?> <?= $cal === 'A' ? '[X]' : '' ?>
                    </td>

                    <?php if ($vals['AR'] === null): ?>
                        <td class="celda-negra"></td>
                    <?php else: ?>
                        <td class="text-center fw-bold">
                            <?= $vals['AR'] ?> <?= $cal === 'AR' ? '[X]' : '' ?>
                        </td>
                    <?php endif; ?>

                    <td class="text-center fw-bold">
                        <?= $vals['I'] ?> <?= $cal === 'I' ? '[X]' : '' ?>
                    </td>

                    <td class="text-center"><?= $critico ? '[X]' : '[ ]' ?></td>
                    <td><?= nl2br($e($v($hallazgosKey))) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr class="bg-subgray">
                <td colspan="2" class="text-right"><strong>SUMATORIA DE CALIFICACIONES DEL BLOQUE:</strong></td>
                <td class="text-center"><strong><?= $e($v('suma_a_bloque_' . $numero, (string) $sumaA)) ?></strong></td>
                <td class="text-center"><strong><?= $e($v('suma_ar_bloque_' . $numero, (string) $sumaAR)) ?></strong></td>
                <td class="text-center"><strong><?= $e($v('suma_i_bloque_' . $numero, (string) $sumaI)) ?></strong></td>
                <td colspan="2" class="text-center"><strong>Aporte al total: <?= number_format((float) ($postData['aporte_bloque_' . $numero] ?? ($sumaA + $sumaAR + $sumaI)), 1) ?>%</strong></td>
            </tr>
            </tbody>
        </table>
        <table>
            <tr>
                <td class="text-center"><strong>Favorables (A):</strong> <?= (int) ($postData['conteo_a_bloque_' . $numero] ?? 0) ?></td>
                <td class="text-center"><strong>Requerimientos (AR):</strong> <?= (int) ($postData['conteo_ar_bloque_' . $numero] ?? 0) ?></td>
                <td class="text-center"><strong>Desfavorables (I):</strong> <?= (int) ($postData['conteo_i_bloque_' . $numero] ?? 0) ?></td>
                <td class="text-center"><strong>% Bloque (<?= $ponderacionesBloque[$numero] ?>%):</strong> <?= number_format((float) ($postData['porcentaje_bloque_' . $numero] ?? 0), 1) ?>%</td>
                <td class="text-center"><strong>Aporte al total:</strong> <?= number_format((float) ($postData['aporte_bloque_' . $numero] ?? ($sumaA + $sumaAR + $sumaI)), 1) ?>%</td>
            </tr>
        </table>
    <?php endforeach; ?>

    <table><tr><td colspan="2" class="bg-gray">V. CONCEPTO SANITARIO FINAL Y NIVEL DE CUMPLIMIENTO</td></tr></table>
    <table class="datos">
        <?php
        $conceptoFinal = $v('concepto_sanitario_final');
        echo '<tr><th>Concepto sanitario final</th><td>' . $e($conceptosFinales[$conceptoFinal] ?? $conceptoFinal) . '</td></tr>';
        echo '<tr><th>Porcentaje de cumplimiento total</th><td>' . number_format((float) ($postData['porcentaje_cumplimiento_total'] ?? 0), 1) . '%</td></tr>';
        ?>
    </table>

    <table><tr><td colspan="2" class="bg-gray">III. RELACIÓN DE MUESTRAS Y IV. REQUERIMIENTOS SANITARIOS</td></tr></table>
    <table class="datos">
        <?php
        $field('numero_total_muestras', 'Número total de muestras tomadas');
        $field('numero_acta_toma_muestras', 'Número del acta de toma de muestras');
        ?>
        <tr>
            <th>IV. Requerimientos sanitarios</th>
            <td class="fw-bold"><?= $e($textoRequerimientoFijo) ?></td>
        </tr>
        <?php
        $field('aplicacion_medida_seguridad', 'V. Aplicación de medida sanitaria de seguridad');
        $field('aplicacion_medida_seguridad_cual', 'Cuál');
        ?>
    </table>

    <table><tr><td colspan="2" class="bg-gray">VI. OBSERVACIONES</td></tr></table>
    <table class="datos">
        <tr>
            <td colspan="2" class="bg-subgray">Por parte de la autoridad sanitaria:</td>
        </tr>
        <tr>
            <td colspan="2" style="min-height: 28px; height: 28px;"><?= nl2br($e($v('observaciones_autoridad', $v('observaciones')))) ?></td>
        </tr>
        <tr>
            <td colspan="2" class="bg-subgray">Por parte del establecimiento:</td>
        </tr>
        <tr>
            <td colspan="2" style="min-height: 28px; height: 28px;"><?= nl2br($e($v('observaciones_establecimiento'))) ?></td>
        </tr>
    </table>

    <table class="datos">
        <tr><td colspan="2" class="bg-gray">VII. NOTIFICACIÓN DEL ACTA Y FIRMAS</td></tr>
        <tr>
            <td colspan="2">Para constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita, hoy <b><?= $e($notifDia) ?></b> del mes <b><?= $e($notifMes) ?></b> del año <b><?= $e($notifAno) ?></b> en la Ciudad de <b><?= $e($notifCiudad) ?></b>.</td>
        </tr>
    </table>
    <table class="firma-tabla">
        <tr>
            <td>
                <div class="bg-gray">POR PARTE DE LOS FUNCIONARIOS QUE REALIZAN LA VISITA</div>
                <?php if ($firma('firma_inspector') !== ''): ?><img class="firma-img" src="<?= $e($firma('firma_inspector')) ?>" alt="Firma del funcionario"><?php else: ?><div class="firma-linea"></div><?php endif; ?>
                <div><strong>Nombre:</strong> <?= $e($v('inspector_nombre')) ?></div>
                <div><strong>Cédula:</strong> <?= $e($v('inspector_cedula')) ?></div>
                <div><strong>Cargo:</strong> <?= $e($v('inspector_cargo')) ?></div>
                <div><strong>Institución:</strong> <?= $e($v('inspector_institucion')) ?></div>
            </td>
            <td>
                <div class="bg-gray">POR PARTE DEL ESTABLECIMIENTO</div>
                <?php if ($firma('firma_propietario') !== ''): ?><img class="firma-img" src="<?= $e($firma('firma_propietario')) ?>" alt="Firma del propietario"><?php else: ?><div class="firma-linea"></div><?php endif; ?>
                <div><strong>Nombre:</strong> <?= $e($v('propietario_nombre')) ?></div>
                <div><strong>Cédula:</strong> <?= $e($v('propietario_cedula')) ?></div>
                <div><strong>Cargo:</strong> <?= $e($v('propietario_cargo')) ?></div>
            </td>
        </tr>
    </table>
</main>
<div class="acciones"><button type="button" onclick="window.print()">Imprimir / Guardar PDF</button></div>
<script>window.addEventListener('load', function () { window.print(); });</script>
</body>
</html>