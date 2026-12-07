<?php
require_once __DIR__ . '/../config.php';
$pdo = getDBConnection();

$postData = [];
$id_registro = $_GET['id'] ?? ($_POST['id'] ?? null);

// 1. Si viene un ID (desde el botón de exportar del inicio), cargamos los datos del JSON de la BD
if ($id_registro) {
    $stmt = $pdo->prepare("SELECT datos_json FROM actas_inspeccion WHERE id = :id");
    $stmt->execute([':id' => $id_registro]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($res && !empty($res['datos_json'])) {
        $postData = json_decode($res['datos_json'], true);
    }
}

// 2. Si no viene por ID pero se envió directamente por POST desde el formulario
if (empty($postData) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $postData = $_POST;
}

// Si utilizas Dompdf mediante Composer, descomenta la siguiente línea:
// require_once '../vendor/autoload.php';
// use Dompdf\Dompdf;
// use Dompdf\Options;

$tipos_seleccionados = $postData['tipo_establecimiento'] ?? [];
$cual_comedor = $postData['tipo_establecimiento_cual'] ?? '';

// Capturar los datos de Motivo de la Visita
$motivos_seleccionados = $postData['motivo_visita'] ?? [];
$motivo_cual = $postData['motivo_visita_cual'] ?? '';

// Mapeo completo de datos del formulario FT-GSA-021
$datos = [
    'ciudad' => $postData['ciudad'] ?? ($postData['municipio'] ?? 'El Carmen de Viboral'),
    'fecha' => $postData['fecha_visita'] ?? date('d/m/Y'),
    'acta_numero' => $postData['acta_numero'] ?? '0001',
    'entidad_territorial' => $postData['entidad_territorial'] ?? 'Secretaría de Salud Municipal - Alcaldía de El Carmen de Viboral',
    
    // Identificación
    'razon_social' => $postData['razon_social'] ?? '',
    'nit_cedula' => $postData['cedula_nit'] ?? '',
    'numero_inscripcion' => $postData['numero_inscripcion'] ?? '',
    'nombre_comercial' => $postData['nombre_comercial'] ?? '',
    'direccion' => $postData['direccion'] ?? '',
    'matricula_mercantil' => $postData['matricula_mercantil'] ?? '',
    'departamento' => $postData['departamento'] ?? 'Antioquia',
    'municipio' => $postData['municipio'] ?? 'El Carmen de Viboral',
    'telefonos' => $postData['telefono'] ?? '',
    'correo' => $postData['correo'] ?? '',
    'numero_trabajadores' => $postData['numero_trabajadores'] ?? '',
    'horario_dias_funcionamiento' => $postData['horario_dias_funcionamiento'] ?? '',
    'ultima_inspeccion_fecha' => $postData['ultima_inspeccion_fecha'] ?? '',
    'ultima_inspeccion_concepto' => $postData['ultima_inspeccion_concepto'] ?? '',
    'ultima_inspeccion_porcentaje' => $postData['ultima_inspeccion_porcentaje'] ?? '',
    'nombre_propietario' => $postData['nombre_propietario'] ?? '',
    'representante_legal' => $postData['representante_legal'] ?? '',
    'direccion_notificacion' => $postData['direccion'] ?? '',
    
    // Evaluaciones y Resultados
    'porcentaje_total' => $postData['porcentaje_total'] ?? '0.0',
    'concepto_sanitario' => $postData['concepto_sanitario'] ?? 'PENDIENTE',
    
    // Observaciones y Medidas
    'requerimientos_sanitarios' => 'Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados en la presente acta.',
    'medida_seguridad_aplica' => $postData['medida_seguridad_aplica'] ?? 'NO',
    'medida_seguridad_cual' => $postData['medida_seguridad_cual'] ?? '',
    'observaciones_entidad_sanitaria' => $postData['observaciones_entidad_sanitaria'] ?? '',
    'observaciones' => $postData['observaciones'] ?? '',

    // Logos
    'logo_izq' => '../img/logo_izq.jpg',
    'logo_der' => '../img/logo_der.jpg',

    // Datos del Inspector / Funcionario
    'firma_inspector' => $postData['firma_inspector'] ?? '',
    'inspector_nombre' => $postData['inspector_nombre'] ?? '',
    'inspector_cedula' => $postData['inspector_cedula'] ?? '',
    'inspector_cargo' => $postData['inspector_cargo'] ?? '',
    'inspector_institucion' => $postData['inspector_institucion'] ?? 'Secretaría de Salud - Alcaldía de El Carmen de Viboral',

    // Datos del Establecimiento
    'firma_propietario' => $postData['firma_propietario'] ?? '',
    'propietario_nombre' => $postData['propietario_nombre'] ?? '',
    'propietario_cedula' => $postData['propietario_cedula'] ?? '',
    'propietario_cargo' => $postData['propietario_cargo'] ?? ''
];

// Arreglo con las calificaciones y hallazgos de los 5 bloques
$evaluaciones = [];
$hallazgos = [];
for ($b = 1; $b <= 5; $b++) {
    $max_items = ($b == 5) ? 6 : (($b == 3 || $b == 4) ? 4 : (($b == 2) ? 2 : 4));
    for ($i = 1; $i <= $max_items; $i++) {
        $evaluaciones["eval_{$b}_{$i}"] = $postData["eval_{$b}_{$i}"] ?? 'A';
        $hallazgos["hallazgos_{$b}_{$i}"] = $postData["hallazgos_{$b}_{$i}"] ?? '';
    }
}

$dia = date('d');
$meses = array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre");
$mes = $meses[date('n') - 1];
$anio = date('Y');

function checkPDF($valor, $lista) {
    return in_array($valor, $lista) ? 'X' : '&nbsp;';
}

// Capturar todo el diseño HTML en un búfer para procesamiento limpio
ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta FT-GSA-021 - El Carmen de Viboral</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 7px; color: #000; line-height: 1.1; margin: 0; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2px; }
        th, td { border: 1.1px solid #000; padding: 3px; vertical-align: middle; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .fw-bold { font-weight: bold; }
        .bg-gray { background-color: #d9d9d9; font-weight: bold; text-align: center; font-size: 7.5px; padding: 3px; }
        .field-label { font-size: 6px; color: #333; font-weight: bold; text-transform: uppercase; }
        .field-value { font-weight: bold; color: #000; font-size: 7.5px; }
        .section-header { background-color: #143B6E; color: #fff; font-weight: bold; font-size: 8px; padding: 4px; text-transform: uppercase; margin-top: 5px; }
        .checkbox-box { display: inline-block; width: 7px; height: 7px; border: 1px solid #000; text-align: center; line-height: 7px; font-size: 6px; margin-right: 2px; }
    </style>
</head>
<body>

    <!-- ENCABEZADO -->
    <table>
        <tr>
            <td width="15%" class="text-center">
                <?php if (file_exists($datos['logo_izq'])): ?>
                    <img src="<?php echo $datos['logo_izq']; ?>" width="55" height="45" style="object-fit: contain;">
                <?php else: ?>
                    <span>Logo 1</span>
                <?php endif; ?>
            </td>
            <td width="70%" class="text-center" style="font-size: 8.5px; font-weight: bold;">
                REPÚBLICA DE COLOMBIA - DEPARTAMENTO DE ANTIOQUIA<br>
                MUNICIPIO DE EL CARMEN DE VIBORAL - SECRETARÍA DE SALUD<br>
                ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO PARA ESTABLECIMIENTOS DE PREPARACIÓN DE ALIMENTOS (FT-GSA-021)
            </td>
            <td width="15%" class="text-center">
                <?php if (file_exists($datos['logo_der'])): ?>
                    <img src="<?php echo $datos['logo_der']; ?>" width="45" height="40" style="object-fit: contain;">
                <?php else: ?>
                    <span>Logo 2</span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- DATOS GENERALES SUPERIORES -->
    <table>
        <tr>
            <td width="35%"><span class="field-label">CIUDAD:</span> <span class="field-value"><?php echo htmlspecialchars($datos['ciudad']); ?></span></td>
            <td width="35%"><span class="field-label">FECHA:</span> <span class="field-value"><?php echo htmlspecialchars($datos['fecha']); ?></span></td>
            <td width="30%"><span class="field-label">ACTA N°:</span> <span class="field-value"><?php echo htmlspecialchars($datos['acta_numero']); ?></span></td>
        </tr>
        <tr>
            <td colspan="3">
                <span class="field-label">TIPO DE ESTABLECIMIENTO:</span>
                Restaurante <span class="checkbox-box"><?php echo checkPDF('Restaurante', $tipos_seleccionados); ?></span> &nbsp;
                Cafetería <span class="checkbox-box"><?php echo checkPDF('Cafetería', $tipos_seleccionados); ?></span> &nbsp;
                Panadería <span class="checkbox-box"><?php echo checkPDF('Panadería', $tipos_seleccionados); ?></span> &nbsp;
                Frutería <span class="checkbox-box"><?php echo checkPDF('Frutería', $tipos_seleccionados); ?></span> &nbsp;
                Comidas rápidas <span class="checkbox-box"><?php echo checkPDF('Comidas rápidas', $tipos_seleccionados); ?></span> &nbsp;
                Comedores <span class="checkbox-box"><?php echo checkPDF('Comedores', $tipos_seleccionados); ?></span> &nbsp;
                Cuál: <span class="field-value"><?php echo htmlspecialchars($cual_comedor); ?></span>
            </td>
        </tr>
        <tr>
            <td colspan="3"><span class="field-label">ENTIDAD TERRITORIAL DE SALUD:</span> <span class="field-value"><?php echo htmlspecialchars($datos['entidad_territorial']); ?></span></td>
        </tr>
    </table>

    <!-- IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
    <table>
        <tr><td colspan="4" class="bg-gray">I. IDENTIFICACIÓN DEL ESTABLECIMIENTO</td></tr>
        <tr>
            <td colspan="4"><span class="field-label">Razón Social:</span> <span class="field-value"><?php echo htmlspecialchars($datos['razon_social']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Cédula / NIT:</span> <span class="field-value"><?php echo htmlspecialchars($datos['nit_cedula']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">N° Inscripción:</span> <span class="field-value"><?php echo htmlspecialchars($datos['numero_inscripcion']); ?></span></td>
        </tr>
        <tr>
            <td colspan="4"><span class="field-label">Nombre Comercial:</span> <span class="field-value"><?php echo htmlspecialchars($datos['nombre_comercial']); ?></span></td>
        </tr>
        <tr>
            <td colspan="3" width="75%"><span class="field-label">Dirección:</span> <span class="field-value"><?php echo htmlspecialchars($datos['direccion']); ?></span></td>
            <td width="25%"><span class="field-label">Matrícula Mercantil:</span> <span class="field-value"><?php echo htmlspecialchars($datos['matricula_mercantil']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Departamento:</span> <span class="field-value"><?php echo htmlspecialchars($datos['departamento']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">Municipio:</span> <span class="field-value"><?php echo htmlspecialchars($datos['municipio']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Teléfono:</span> <span class="field-value"><?php echo htmlspecialchars($datos['telefonos']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">Correo Electrónico:</span> <span class="field-value"><?php echo htmlspecialchars($datos['correo']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Propietario:</span> <span class="field-value"><?php echo htmlspecialchars($datos['nombre_propietario']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">Representante Legal:</span> <span class="field-value"><?php echo htmlspecialchars($datos['representante_legal']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">N° Trabajadores:</span> <span class="field-value"><?php echo htmlspecialchars($datos['numero_trabajadores']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">Dirección Notificación:</span> <span class="field-value"><?php echo htmlspecialchars($datos['direccion_notificacion']); ?></span></td>
        </tr>
        <tr>
            <td colspan="4"><span class="field-label">Horario y días de funcionamiento:</span> <span class="field-value"><?php echo htmlspecialchars($datos['horario_dias_funcionamiento']); ?></span></td>
        </tr>
        <tr>
            <td width="28%"><span class="field-label">Fecha de última inspección:</span> <?php echo htmlspecialchars($datos['ultima_inspeccion_fecha']); ?></td>
            <td width="48%" colspan="2"><span class="field-label">Concepto de la última visita:</span> <?php echo htmlspecialchars($datos['ultima_inspeccion_concepto']); ?></td>
            <td width="24%"><span class="field-label">Cumplimiento:</span> <?php echo htmlspecialchars($datos['ultima_inspeccion_porcentaje']); ?>%</td>
        </tr>
    </table>

    <!-- MOTIVO DE LA VISITA -->
    <table>
        <tr><td colspan="3" class="bg-gray">*MOTIVO DE LA VISITA</td></tr>
        <tr>
            <td width="33%">PROGRAMACIÓN <span class="checkbox-box"><?php echo checkPDF('Programación', $motivos_seleccionados); ?></span></td>
            <td width="34%">SOLICITUD DEL INTERESADO <span class="checkbox-box"><?php echo checkPDF('Solicitud del interesado', $motivos_seleccionados); ?></span></td>
            <td width="33%">ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS <span class="checkbox-box"><?php echo checkPDF('Asociada a peticiones, quejas y reclamos', $motivos_seleccionados); ?></span></td>
        </tr>
        <tr>
            <td>SOLICITUD OFICIAL <span class="checkbox-box"><?php echo checkPDF('Solicitud oficial', $motivos_seleccionados); ?></span></td>
            <td>EVENTO DE INTERÉS EN SALUD PÚBLICA <span class="checkbox-box"><?php echo checkPDF('Evento de interés en salud pública', $motivos_seleccionados); ?></span></td>
            <td>SOLICITUD DE PRÁCTICA DE PRUEBAS / PROCESOS SANCIONATORIOS ADMIN. <span class="checkbox-box"><?php echo checkPDF('Solicitud de práctica de pruebas / procesos sancionatorios admin.', $motivos_seleccionados); ?></span></td>
        </tr>
        <tr>
            <td colspan="3">
                OTRO <span class="checkbox-box"><?php echo checkPDF('Otro', $motivos_seleccionados); ?></span> &nbsp; 
                Especifique: <span class="field-value"><?php echo htmlspecialchars($motivo_cual); ?></span>
            </td>
        </tr>
    </table>

    <!-- EVALUACIÓN SANITARIA Y HALLAZGOS (BLOQUES 1 AL 5) -->
    <div class="section-header">EVALUACIÓN SANITARIA Y CALIFICACIÓN DE BLOQUES</div>
    <table>
        <tr>
            <th width="8%">Ítem</th>
            <th width="52%">Aspecto Inspeccionado (Resolución 2674 de 2013)</th>
            <th width="8%" class="text-center">Calificación</th>
            <th width="32%">Hallazgos</th>
        </tr>

        <!-- Bloque 1 -->
        <tr><td colspan="4" class="bg-gray">1. EDIFICACIÓN E INSTALACIONES (Valor: 10%)</td></tr>
        <tr>
            <td>1.1</td>
            <td>Localización y diseño</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_1_1']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_1_1'])); ?></td>
        </tr>
        <tr>
            <td>1.2</td>
            <td>Condiciones de pisos y paredes</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_1_2']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_1_2'])); ?></td>
        </tr>
        <tr>
            <td>1.3</td>
            <td>Techos, iluminación y ventilación</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_1_3']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_1_3'])); ?></td>
        </tr>
        <tr>
            <td>1.4</td>
            <td>Instalaciones sanitarias</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_1_4']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_1_4'])); ?></td>
        </tr>

        <!-- Bloque 2 -->
        <tr><td colspan="4" class="bg-gray">2. EQUIPOS Y UTENSILIOS (Valor: 12%)</td></tr>
        <tr>
            <td>2.1</td>
            <td>Condiciones de equipos y utensilios</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_2_1']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_2_1'])); ?></td>
        </tr>
        <tr>
            <td>2.2</td>
            <td>Superficies de contacto con el alimento</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_2_2']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_2_2'])); ?></td>
        </tr>

        <!-- Bloque 3 -->
        <tr><td colspan="4" class="bg-gray">3. PERSONAL MANIPULADOR DE ALIMENTOS (Valor: 20%)</td></tr>
        <tr>
            <td>3.1</td>
            <td>Estado de salud</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_3_1']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_3_1'])); ?></td>
        </tr>
        <tr>
            <td>3.2</td>
            <td>Reconocimiento Médico</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_3_2']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_3_2'])); ?></td>
        </tr>
        <tr>
            <td>3.3</td>
            <td>Prácticas higiénicas y dotación</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_3_3']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_3_3'])); ?></td>
        </tr>
        <tr>
            <td>3.4</td>
            <td>Educación y Capacitación</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_3_4']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_3_4'])); ?></td>
        </tr>

        <!-- Bloque 4 -->
        <tr><td colspan="4" class="bg-gray">4. REQUISITOS HIGIÉNICOS (Valor: 25%)</td></tr>
        <tr>
            <td>4.1</td>
            <td>Control de materias primas e insumos</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_4_1']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_4_1'])); ?></td>
        </tr>
        <tr>
            <td>4.2</td>
            <td>Prevención de la contaminación cruzada</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_4_2']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_4_2'])); ?></td>
        </tr>
        <tr>
            <td>4.3</td>
            <td>Manejo de temperaturas</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_4_3']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_4_3'])); ?></td>
        </tr>
        <tr>
            <td>4.4</td>
            <td>Condiciones de almacenamiento</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_4_4']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_4_4'])); ?></td>
        </tr>

        <!-- Bloque 5 -->
        <tr><td colspan="4" class="bg-gray">5. SANEAMIENTO (Valor: 33%)</td></tr>
        <tr>
            <td>5.1</td>
            <td>Suministro y calidad de agua potable</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_5_1']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_5_1'])); ?></td>
        </tr>
        <tr>
            <td>5.2</td>
            <td>Residuos líquidos</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_5_2']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_5_2'])); ?></td>
        </tr>
        <tr>
            <td>5.3</td>
            <td>Residuos sólidos</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_5_3']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_5_3'])); ?></td>
        </tr>
        <tr>
            <td>5.4</td>
            <td>Control integral de plagas</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_5_4']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_5_4'])); ?></td>
        </tr>
        <tr>
            <td>5.5</td>
            <td>Limpieza y desinfección</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_5_5']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_5_5'])); ?></td>
        </tr>
        <tr>
            <td>5.6</td>
            <td>Soportes documentales de saneamiento</td>
            <td class="text-center fw-bold"><?php echo $evaluaciones['eval_5_6']; ?></td>
            <td><?php echo nl2br(htmlspecialchars($hallazgos['hallazgos_5_6'])); ?></td>
        </tr>
    </table>

    <!-- II. CONCEPTO SANITARIO GLOBAL -->
    <table>
        <tr><td colspan="2" class="bg-gray">II. CONCEPTO SANITARIO Y CALIFICACIÓN GLOBAL</td></tr>
        <tr>
            <td width="50%" class="text-center">
                <span class="field-label">PORCENTAJE DE CUMPLIMIENTO TOTAL:</span><br>
                <span style="font-size: 14px; font-weight: bold; color: #143B6E;"><?php echo htmlspecialchars($datos['porcentaje_total']); ?>%</span>
            </td>
            <td width="50%" class="text-center">
                <span class="field-label">CONCEPTO SANITARIO EMITIDO:</span><br>
                <span style="font-size: 12px; font-weight: bold; color: <?php echo ($datos['concepto_sanitario'] == 'FAVORABLE') ? 'green' : (($datos['concepto_sanitario'] == 'FAVORABLE CON REQUERIMIENTOS') ? '#b58100' : 'red'); ?>;">
                    <?php echo htmlspecialchars($datos['concepto_sanitario']); ?>
                </span>
            </td>
        </tr>
    </table>

    <!-- IV, V, VI. OBSERVACIONES Y REQUISITOS -->
    <table>
        <tr><td colspan="2" class="bg-gray">IV, V, VI. REQUISITOS, MEDIDAS Y OBSERVACIONES</td></tr>
        <tr>
            <td colspan="2"><span class="field-label">IV. Requisitos Sanitarios:</span><br><?php echo nl2br(htmlspecialchars($datos['requerimientos_sanitarios'])); ?></td>
        </tr>
        <tr>
            <td width="50%"><span class="field-label">V. Medida Sanitaria de Seguridad:</span> <b><?php echo htmlspecialchars($datos['medida_seguridad_aplica']); ?></b> - <?php echo htmlspecialchars($datos['medida_seguridad_cual']); ?></td>
            <td width="50%"><span class="field-label">Observaciones por parte de la entidad sanitaria:</span><br><?php echo nl2br(htmlspecialchars($datos['observaciones_entidad_sanitaria'])); ?></td>
        </tr>
        <tr>
            <td colspan="2"><span class="field-label">Observaciones por parte del establecimiento:</span><br><?php echo nl2br(htmlspecialchars($datos['observaciones'])); ?></td>
        </tr>
    </table>

    <!-- VII. NOTIFICACIÓN DEL ACTA Y FIRMAS -->
    <table>
        <tr><td colspan="2" class="bg-gray">VII. NOTIFICACIÓN DEL ACTA Y FIRMAS</td></tr>
        <tr>
            <td colspan="2" style="padding: 5px; font-size: 7px; line-height: 1.2;">
                Para constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita, hoy <b><?php echo $dia; ?></b> del mes de <b><?php echo $mes; ?></b> del año <b><?php echo $anio; ?></b> en la Ciudad de <b>El Carmen de Viboral</b>.<br>
                De la presente acta se deja copia en poder del interesado, representante legal, responsable del establecimiento o quien atendió la visita. <b>NOTA:</b> El acta debe ser notificada dentro de un plazo no mayor de cinco (5) días.
            </td>
        </tr>
        <tr>
            <td width="50%" class="bg-gray" style="font-size: 6.5px; padding: 2px;">POR PARTE DE LOS FUNCIONARIOS QUE REALIZAN LA VISITA</td>
            <td width="50%" class="bg-gray" style="font-size: 6.5px; padding: 2px;">POR PARTE DEL ESTABLECIMIENTO</td>
        </tr>
        <tr>
            <td width="50%" class="text-center" style="height: 45px; vertical-align: middle;">
                <?php if (!empty($datos['firma_inspector'])): ?>
                    <img src="<?php echo $datos['firma_inspector']; ?>" width="140" height="40" style="object-fit: contain;">
                <?php else: ?>
                    <br><br>
                <?php endif; ?>
            </td>
            <td width="50%" class="text-center" style="height: 45px; vertical-align: middle;">
                <?php if (!empty($datos['firma_propietario'])): ?>
                    <img src="<?php echo $datos['firma_propietario']; ?>" width="140" height="40" style="object-fit: contain;">
                <?php else: ?>
                    <br><br>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td width="50%" style="font-size: 6.5px; padding: 3px;">
                <b>FIRMA:</b> ____________________________________<br>
                <b>NOMBRE:</b> <?php echo htmlspecialchars($datos['inspector_nombre']); ?><br>
                <b>CÉDULA:</b> <?php echo htmlspecialchars($datos['inspector_cedula']); ?><br>
                <b>CARGO:</b> <?php echo htmlspecialchars($datos['inspector_cargo']); ?><br>
                <b>INSTITUCIÓN:</b> <?php echo htmlspecialchars($datos['inspector_institucion']); ?>
            </td>
            <td width="50%" style="font-size: 6.5px; padding: 3px;">
                <b>FIRMA:</b> ____________________________________<br>
                <b>NOMBRE:</b> <?php echo htmlspecialchars($datos['propietario_nombre']); ?><br>
                <b>CÉDULA:</b> <?php echo htmlspecialchars($datos['propietario_cedula']); ?><br>
                <b>CARGO:</b> <?php echo htmlspecialchars($datos['propietario_cargo']); ?><br>
                <b>INSTITUCIÓN:</b> Establecimiento / Local
            </td>
        </tr>
    </table>

</body>
</html>
<?php
$html = ob_get_clean();
echo $html;
echo '<script>window.onload = function() { window.print(); }</script>';
?>