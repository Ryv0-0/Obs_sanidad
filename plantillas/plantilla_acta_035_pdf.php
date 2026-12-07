<?php
// ==========================================
// APP: Observatorio de Sanidad Municipal
// FILE: plantilla_acta_035_pdf.php
// FORMATO: FT-GSA-035 - ACTA DE INSPECCIÓN SANITARIA EXPENDIO DE CARNES
// ==========================================
require_once __DIR__ . '/../config.php';
$pdo = getDBConnection();

$postData = [];
$id_registro = $_GET['id'] ?? ($_POST['id'] ?? null);

// 1. Cargar datos desde la base de datos si viene un ID
if ($id_registro) {
    $stmt = $pdo->prepare("SELECT datos_json FROM actas_inspeccion WHERE id = :id");
    $stmt->execute([':id' => $id_registro]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($res && !empty($res['datos_json'])) {
        $postData = json_decode($res['datos_json'], true);
    }
}

// 2. Si se envía directamente por POST desde el formulario
if (empty($postData) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $postData = $_POST;
}

// Capturar tipos de carnes seleccionadas
$carnes_seleccionadas = $postData['tipo_productos'] ?? [];
$otra_especie = $postData['otras_especies'] ?? '';

// Capturar datos del nuevo campo "Expende otro tipo de productos"
$expende_otro_tipo = $postData['expende_otro_tipo'] ?? 'No';
$expende_otro_cual = $postData['expende_otro_cual'] ?? '';

// Capturar motivo de la visita
$motivos_seleccionados = $postData['motivo_visita'] ?? [];
$motivo_cual = $postData['motivo_visita_cual'] ?? '';

// Mapeo completo de datos del formulario FT-GSA-035
$datos = [
    'ciudad' => $postData['ciudad'] ?? 'El Carmen de Viboral',
    'fecha' => $postData['fecha_visita'] ?? date('d/m/Y'),
    'acta_numero' => $postData['acta_numero'] ?? '0001',
    'entidad_territorial' => $postData['entidad_territorial'] ?? 'Secretaría de Salud y Protección Social - Alcaldía de El Carmen de Viboral',
    
    // Identificación del establecimiento
    'razon_social' => $postData['razon_social'] ?? '',
    'nit_cedula' => $postData['cedula_nit'] ?? '',
    'numero_inscripcion' => $postData['numero_inscripcion'] ?? '',
    'nombre_comercial' => $postData['nombre_comercial'] ?? '',
    'direccion' => $postData['direccion'] ?? '',
    'matricula_mercantil' => $postData['matricula_mercantil'] ?? '',
    'departamento' => $postData['departamento'] ?? 'Antioquia',
    'municipio' => $postData['municipio'] ?? 'El Carmen de Viboral',
    'telefonos' => $postData['telefonos'] ?? '',
    'fax' => $postData['fax'] ?? 'N/A',
    'correo' => $postData['correo_electronico'] ?? '',
    'nombre_propietario' => $postData['nombre_propietario'] ?? '',
    'tipo_doc_prop' => $postData['tipo_doc_prop'] ?? 'C.C.',
    'num_documento_prop' => $postData['num_documento_prop'] ?? '',
    'representante_legal' => $postData['representante_legal'] ?? '',
    'tipo_doc_rep' => $postData['tipo_doc_rep'] ?? 'C.C.',
    'num_documento_rep' => $postData['num_documento_rep'] ?? '',
    'direccion_notificacion' => $postData['direccion_notificacion'] ?? '',
    'horario_funcionamiento' => $postData['horario_funcionamiento'] ?? '',
    'numero_trabajadores' => $postData['numero_trabajadores'] ?? '',
    'plazo_dias' => $postData['plazo_dias'] ?? '30',

    // Evaluaciones Globales y Saneamiento
    'porcentaje_total' => $postData['porcentaje_cumplimiento'] ?? '0.0',
    'concepto_sanitario' => $postData['concepto_sanitario'] ?? 'PENDIENTE',
    'total_muestras' => $postData['total_muestras'] ?? '0',
    'num_acta_muestras' => $postData['acta_toma_muestras'] ?? 'N/A',
    
    // Observaciones y Medidas
    'requerimientos_sanitarios' => $postData['requerimientos_sanitarios'] ?? 'Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados en la presente acta.',
    'medida_seguridad_aplica' => $postData['aplica_medida_sanitaria'] ?? 'No',
    'medida_seguridad_cual' => $postData['cual_medida_sanitaria'] ?? '',
    'obs_autoridad' => $postData['observaciones_autoridad'] ?? '',
    'obs_establecimiento' => $postData['observaciones_establecimiento'] ?? '',

    // Logos institucionales ubicados en esquinas
    'logo_izq' => '../img/logo_izq.jpg',
    'logo_der' => '../img/logo_der.jpg',

    // Inspector / Funcionario 1
    'firma_inspector' => $postData['firma_func1'] ?? '',
    'inspector_nombre' => $postData['nombre_inspector'] ?? '',
    'inspector_cedula' => $postData['cedula_inspector'] ?? '',
    'inspector_cargo' => $postData['cargo_inspector'] ?? '',
    'inspector_institucion' => 'Secretaría de Salud - Alcaldía de El Carmen de Viboral',

    // Propietario / Establecimiento
    'firma_propietario' => $postData['firma_est1'] ?? '',
    'propietario_nombre' => $postData['nombre_representante_atiende'] ?? '',
    'propietario_cedula' => $postData['cedula_propietario'] ?? '',
    'propietario_cargo' => $postData['cargo_propietario'] ?? 'Propietario / Administrador'
];

// Capturar calificaciones y hallazgos estructurados para los 6 bloques del FT-GSA-035
$evaluaciones = [];
$hallazgos = [];

$estructura_bloques = [
    1 => 5, // 1.1 al 1.5
    2 => 3, // 2.1 al 2.3
    3 => 5, // 3.1 al 3.5
    4 => 5, // 4.1 al 4.5
    5 => 6, // 5.1 al 5.6
    6 => 1  // 6.1 (Actividades secundarias)
];

foreach ($estructura_bloques as $b => $max_items) {
    for ($i = 1; $i <= $max_items; $i++) {
        $key = "{$b}.{$i}";
        $evaluaciones[$key] = $postData['item'][$key] ?? 'A';
        $hallazgos[$key] = $postData['hallazgos'][$key] ?? '';
    }
}

$dia = date('d');
$meses = array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre");
$mes = $meses[date('n') - 1];
$anio = date('Y');

function checkPDF($valor, $lista) {
    return in_array($valor, $lista) ? 'X' : '&nbsp;';
}

function checkDocPDF($valor, $tipo) {
    return ($valor == $tipo) ? 'X' : '&nbsp;';
}

function checkRadioPDF($valor, $opcion) {
    return ($valor == $opcion) ? 'X' : '&nbsp;';
}

ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta FT-GSA-035 - El Carmen de Viboral</title>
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
        .checkbox-box { display: inline-block; width: 7px; height: 7px; border: 1px solid #000; text-align: center; line-height: 7px; font-size: 6px; margin-right: 2px; font-weight: bold; }
    </style>
</head>
<body>

    <!-- ENCABEZADO INSTITUCIONAL -->
    <table>
        <tr>
            <td width="15%" class="text-center">
                <?php if (file_exists($datos['logo_izq'])): ?>
                    <img src="<?php echo $datos['logo_izq']; ?>" width="55" height="45" style="object-fit: contain;">
                <?php else: ?>
                    <span style="font-size: 6px;">Alcaldía El Carmen</span>
                <?php endif; ?>
            </td>
            <td width="70%" class="text-center" style="font-size: 8px; font-weight: bold;">
                REPÚBLICA DE COLOMBIA - DEPARTAMENTO DE ANTIOQUIA<br>
                MUNICIPIO DE EL CARMEN DE VIBORAL - SECRETARÍA DE SALUD Y PROTECCIÓN SOCIAL<br>
                ACTA DE INSPECCIÓN SANITARIA - EXPENDIO DE CARNES (FT-GSA-035)
            </td>
            <td width="15%" class="text-center">
                <div style="font-size: 7px; font-weight: bold; border-bottom: 1px solid #000; margin-bottom: 2px; padding-bottom: 1px;">FT-GSA-035</div>
                <?php if (file_exists($datos['logo_der'])): ?>
                    <img src="<?php echo $datos['logo_der']; ?>" width="45" height="40" style="object-fit: contain;">
                <?php else: ?>
                    <span style="font-size: 6px;">Versión: 03</span>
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
            <td colspan="3"><span class="field-label">ENTIDAD TERRITORIAL DE SALUD:</span> <span class="field-value"><?php echo htmlspecialchars($datos['entidad_territorial']); ?></span></td>
        </tr>
    </table>

    <!-- I. IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
    <table>
        <tr><td colspan="4" class="bg-gray">I. INFORMACIÓN GENERAL DEL ESTABLECIMIENTO</td></tr>
        <tr>
            <td colspan="4"><span class="field-label">Razón Social:</span> <span class="field-value"><?php echo htmlspecialchars($datos['razon_social']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Cédula / NIT:</span> <span class="field-value"><?php echo htmlspecialchars($datos['nit_cedula']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">*NÚMERO DE INSCRIPCIÓN:</span> <span class="field-value"><?php echo htmlspecialchars($datos['numero_inscripcion']); ?></span></td>
        </tr>
        <tr>
            <td colspan="4"><span class="field-label">Nombre Comercial:</span> <span class="field-value"><?php echo htmlspecialchars($datos['nombre_comercial']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Dirección:</span> <span class="field-value"><?php echo htmlspecialchars($datos['direccion']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">MATRÍCULA MERCANTIL:</span> <span class="field-value"><?php echo htmlspecialchars($datos['matricula_mercantil']); ?></span></td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Departamento:</span> <span class="field-value"><?php echo htmlspecialchars($datos['departamento']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">Municipio:</span> <span class="field-value"><?php echo htmlspecialchars($datos['municipio']); ?></span></td>
        </tr>
        <tr>
            <td width="50%" colspan="2"><span class="field-label">Teléfonos:</span> <span class="field-value"><?php echo htmlspecialchars($datos['telefonos']); ?></span></td>
            <td width="50%" colspan="2"><span class="field-label">FAX:</span> <span class="field-value"><?php echo htmlspecialchars($datos['fax']); ?></span></td>
        </tr>
        <tr>
            <td colspan="4"><span class="field-label">Correo Electrónico:</span> <span class="field-value"><?php echo htmlspecialchars($datos['correo']); ?></span></td>
        </tr>
        <tr>
            <td colspan="4">
                <span class="field-label">*NOMBRE DEL PROPIETARIO:</span> <span class="field-value"><?php echo htmlspecialchars($datos['nombre_propietario']); ?></span><br>
                <span class="field-label">DOCUMENTO DE IDENTIFICACIÓN:</span> 
                C.C. <span class="checkbox-box"><?php echo checkDocPDF($datos['tipo_doc_prop'], 'C.C.'); ?></span> 
                CE <span class="checkbox-box"><?php echo checkDocPDF($datos['tipo_doc_prop'], 'CE'); ?></span> 
                NIT <span class="checkbox-box"><?php echo checkDocPDF($datos['tipo_doc_prop'], 'NIT'); ?></span> &nbsp; 
                N°: <span class="field-value"><?php echo htmlspecialchars($datos['num_documento_prop']); ?></span>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <span class="field-label">NOMBRE DEL REPRESENTANTE LEGAL:</span> <span class="field-value"><?php echo htmlspecialchars($datos['representante_legal']); ?></span><br>
                <span class="field-label">DOCUMENTO DE IDENTIFICACIÓN REP. LEGAL:</span> 
                C.C. <span class="checkbox-box"><?php echo checkDocPDF($datos['tipo_doc_rep'], 'C.C.'); ?></span> 
                CE <span class="checkbox-box"><?php echo checkDocPDF($datos['tipo_doc_rep'], 'CE'); ?></span> 
                NIT <span class="checkbox-box"><?php echo checkDocPDF($datos['tipo_doc_rep'], 'NIT'); ?></span> &nbsp; 
                N°: <span class="field-value"><?php echo htmlspecialchars($datos['num_documento_rep']); ?></span>
            </td>
        </tr>
        <tr>
            <td colspan="2" width="50%"><span class="field-label">Dirección Notificación:</span> <span class="field-value"><?php echo htmlspecialchars($datos['direccion_notificacion']); ?></span></td>
            <td colspan="2" width="50%"><span class="field-label">Horario y Día de Funcionamiento:</span> <span class="field-value"><?php echo htmlspecialchars($datos['horario_funcionamiento']); ?></span></td>
        </tr>
        <tr>
            <td width="25%"><span class="field-label">N° Trabajadores:</span> <span class="field-value"><?php echo htmlspecialchars($datos['numero_trabajadores']); ?></span></td>
            <td colspan="3" width="75%">
                <span class="field-label">Tipo de Productos que Expende:</span> 
                Bovina <span class="checkbox-box"><?php echo checkPDF('Bovina', $carnes_seleccionadas); ?></span> &nbsp;
                Porcina <span class="checkbox-box"><?php echo checkPDF('Porcina', $carnes_seleccionadas); ?></span> &nbsp;
                Aves <span class="checkbox-box"><?php echo checkPDF('Aves', $carnes_seleccionadas); ?></span> &nbsp;
                Otras especies: <span class="field-value"><?php echo htmlspecialchars($otra_especie); ?></span>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <span class="field-label">EXPENDE OTRO TIPO DE PRODUCTOS:</span> 
                SI <span class="checkbox-box"><?php echo checkRadioPDF($expende_otro_tipo, 'Si'); ?></span> &nbsp; 
                NO <span class="checkbox-box"><?php echo checkRadioPDF($expende_otro_tipo, 'No'); ?></span> &nbsp;&nbsp;
                <span class="field-label">¿Cuál?:</span> <span class="field-value"><?php echo htmlspecialchars($expende_otro_cual); ?></span>
            </td>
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
            <td>PROCESOS SANCIONATORIOS <span class="checkbox-box"><?php echo checkPDF('Solicitud de práctica de pruebas / procesos sancionatorios admin.', $motivos_seleccionados); ?></span></td>
        </tr>
        <tr>
            <td colspan="3">
                OTRO <span class="checkbox-box"><?php echo checkPDF('Otro', $motivos_seleccionados); ?></span> &nbsp; 
                Especifique: <span class="field-value"><?php echo htmlspecialchars($motivo_cual); ?></span>
            </td>
        </tr>
    </table>

    <!-- II. EVALUACIÓN SANITARIA Y HALLAZGOS (6 BLOQUES) -->
    <div class="section-header">II. Evaluación Sanitaria y Calificación de Bloques</div>
    <table>
        <tr>
            <th width="8%">Ítem</th>
            <th width="52%">Aspecto Inspeccionado</th>
            <th width="8%" class="text-center">Calificación</th>
            <th width="32%">Hallazgos</th>
        </tr>
        <!-- Bloque 1 -->
        <tr><td colspan="4" class="bg-gray">1. CONDICIONES SANITARIAS DE INSTALACIONES Y PROCESO - EDIFICACIÓN E INSTALACIONES (Valor: 10%)</td></tr>
        <tr><td>1.1</td><td>Localización y diseño</td><td class="text-center fw-bold"><?php echo $evaluaciones['1.1']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['1.1'])); ?></td></tr>
        <tr><td>1.2</td><td>Condiciones de pisos y paredes</td><td class="text-center fw-bold"><?php echo $evaluaciones['1.2']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['1.2'])); ?></td></tr>
        <tr><td>1.3</td><td>Techos, iluminación y ventilación</td><td class="text-center fw-bold"><?php echo $evaluaciones['1.3']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['1.3'])); ?></td></tr>
        <tr><td>1.4</td><td>Instalaciones sanitarias</td><td class="text-center fw-bold"><?php echo $evaluaciones['1.4']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['1.4'])); ?></td></tr>
        <tr><td>1.5</td><td>Programa de Mantenimiento de Instalaciones</td><td class="text-center fw-bold"><?php echo $evaluaciones['1.5']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['1.5'])); ?></td></tr>

        <!-- Bloque 2 -->
        <tr><td colspan="4" class="bg-gray">2. EQUIPOS Y UTENSILIOS (Valor: 12%)</td></tr>
        <tr><td>2.1</td><td>Condiciones de equipos y utensilios</td><td class="text-center fw-bold"><?php echo $evaluaciones['2.1']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['2.1'])); ?></td></tr>
        <tr><td>2.2</td><td>Condiciones de los equipos de conservación</td><td class="text-center fw-bold"><?php echo $evaluaciones['2.2']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['2.2'])); ?></td></tr>
        <tr><td>2.3</td><td>Programa de Mantenimiento de Equipos y Utensilios</td><td class="text-center fw-bold"><?php echo $evaluaciones['2.3']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['2.3'])); ?></td></tr>

        <!-- Bloque 3 -->
        <tr><td colspan="4" class="bg-gray">3. PERSONAL MANIPULADOR DE ALIMENTOS (Valor: 22%)</td></tr>
        <tr><td>3.1</td><td>Estado de salud (signos/lesiones)</td><td class="text-center fw-bold"><?php echo $evaluaciones['3.1']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['3.1'])); ?></td></tr>
        <tr><td>3.2</td><td>Reconocimiento médico</td><td class="text-center fw-bold"><?php echo $evaluaciones['3.2']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['3.2'])); ?></td></tr>
        <tr><td>3.3</td><td>Prácticas higiénicas</td><td class="text-center fw-bold"><?php echo $evaluaciones['3.3']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['3.3'])); ?></td></tr>
        <tr><td>3.4</td><td>Dotación personal</td><td class="text-center fw-bold"><?php echo $evaluaciones['3.4']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['3.4'])); ?></td></tr>
        <tr><td>3.5</td><td>Educación y Capacitación</td><td class="text-center fw-bold"><?php echo $evaluaciones['3.5']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['3.5'])); ?></td></tr>

        <!-- Bloque 4 -->
        <tr><td colspan="4" class="bg-gray">4. REQUISITOS HIGIÉNICOS (Valor: 24%)</td></tr>
        <tr><td>4.1</td><td>Recepción de materia prima</td><td class="text-center fw-bold"><?php echo $evaluaciones['4.1']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['4.1'])); ?></td></tr>
        <tr><td>4.2</td><td>Operaciones de preparación y procesamiento</td><td class="text-center fw-bold"><?php echo $evaluaciones['4.2']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['4.2'])); ?></td></tr>
        <tr><td>4.3</td><td>Empaque y etiquetado</td><td class="text-center fw-bold"><?php echo $evaluaciones['4.3']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['4.3'])); ?></td></tr>
        <tr><td>4.4</td><td>Manejo de temperaturas</td><td class="text-center fw-bold"><?php echo $evaluaciones['4.4']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['4.4'])); ?></td></tr>
        <tr><td>4.5</td><td>Condiciones de almacenamiento</td><td class="text-center fw-bold"><?php echo $evaluaciones['4.5']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['4.5'])); ?></td></tr>

        <!-- Bloque 5 -->
        <tr><td colspan="4" class="bg-gray">5. SANEAMIENTO (Valor: 28%)</td></tr>
        <tr><td>5.1</td><td>Suministro y calidad de agua potable</td><td class="text-center fw-bold"><?php echo $evaluaciones['5.1']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['5.1'])); ?></td></tr>
        <tr><td>5.2</td><td>Residuos líquidos</td><td class="text-center fw-bold"><?php echo $evaluaciones['5.2']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['5.2'])); ?></td></tr>
        <tr><td>5.3</td><td>Residuos sólidos</td><td class="text-center fw-bold"><?php echo $evaluaciones['5.3']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['5.3'])); ?></td></tr>
        <tr><td>5.4</td><td>Control integral de plagas</td><td class="text-center fw-bold"><?php echo $evaluaciones['5.4']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['5.4'])); ?></td></tr>
        <tr><td>5.5</td><td>Limpieza y desinfección de áreas, equipos y utensilios</td><td class="text-center fw-bold"><?php echo $evaluaciones['5.5']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['5.5'])); ?></td></tr>
        <tr><td>5.6</td><td>Soportes documentales</td><td class="text-center fw-bold"><?php echo $evaluaciones['5.6']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['5.6'])); ?></td></tr>

        <!-- Bloque 6 -->
        <tr><td colspan="4" class="bg-gray">6. ACTIVIDADES SECUNDARIAS (Valor: 4%)</td></tr>
        <tr><td>6.1</td><td>Condiciones del área y actividades secundarias</td><td class="text-center fw-bold"><?php echo $evaluaciones['6.1']; ?></td><td><?php echo nl2br(htmlspecialchars($hallazgos['6.1'])); ?></td></tr>
    </table>

    <!-- III. CONCEPTO SANITARIO GLOBAL -->
    <table>
        <tr><td colspan="2" class="bg-gray">III. CONCEPTO SANITARIO Y CALIFICACIÓN GLOBAL</td></tr>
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

    <!-- IV & V. MUESTRAS, REQUERIMIENTOS Y MEDIDAS -->
    <table>
        <tr><td colspan="2" class="bg-gray">IV y V. MUESTRAS, REQUISITOS SANITARIOS Y MEDIDAS DE SEGURIDAD</td></tr>
        <tr>
            <td width="50%"><span class="field-label">Número Total de Muestras Tomadas:</span> <b><?php echo htmlspecialchars($datos['total_muestras']); ?></b></td>
            <td width="50%"><span class="field-label">N° Acta de Toma de Muestras:</span> <b><?php echo htmlspecialchars($datos['num_acta_muestras']); ?></b></td>
        </tr>
        <tr>
            <td colspan="2"><span class="field-label">IV. Requerimientos Sanitarios:</span><br><?php echo nl2br(htmlspecialchars($datos['requerimientos_sanitarios'])); ?> (Plazo concedido: <?php echo htmlspecialchars($datos['plazo_dias']); ?> días)</td>
        </tr>
        <tr>
            <td colspan="2"><span class="field-label">V. Aplicación de Medida Sanitaria de Seguridad:</span> <b><?php echo htmlspecialchars($datos['medida_seguridad_aplica']); ?></b> - <?php echo htmlspecialchars($datos['medida_seguridad_cual']); ?></td>
        </tr>
    </table>

    <!-- VI. OBSERVACIONES -->
    <table>
        <tr><td colspan="1" class="bg-gray">VI. OBSERVACIONES</td></tr>
        <tr>
            <td><span class="field-label">Por parte de la autoridad sanitaria:</span><br><?php echo nl2br(htmlspecialchars($datos['obs_autoridad'])); ?></td>
        </tr>
        <tr>
            <td><span class="field-label">Por parte del establecimiento:</span><br><?php echo nl2br(htmlspecialchars($datos['obs_establecimiento'])); ?></td>
        </tr>
    </table>

    <!-- VII. NOTIFICACIÓN DEL ACTA Y FIRMAS -->
    <table>
        <tr><td colspan="2" class="bg-gray">VII. NOTIFICACIÓN DEL ACTA Y FIRMAS</td></tr>
        <tr>
            <td colspan="2" style="padding: 5px; font-size: 7px; line-height: 1.2;">
                For constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita, hoy <b><?php echo $dia; ?></b> del mes de <b><?php echo $mes; ?></b> del año <b><?php echo $anio; ?></b> en la Ciudad de <b>El Carmen de Viboral</b>.<br>
                De la presente acta se deja copia en poder del interesado, representante legal, responsable del establecimiento o quien atendió la visita.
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