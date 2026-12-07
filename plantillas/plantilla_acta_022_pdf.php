<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_022_pdf.php
 * FORMATO: FT-GSA-022 - ACTA DE APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD
 */

require_once __DIR__ . '/../config.php';
$pdo = getDBConnection();

$postData = [];
$id_registro = $_GET['id'] ?? ($_POST['id'] ?? null);

if ($id_registro) {
    $stmt = $pdo->prepare("SELECT datos_json FROM actas_inspeccion WHERE id = :id");
    $stmt->execute([':id' => $id_registro]);
    $res = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($res && !empty($res['datos_json'])) {
        $postData = json_decode($res['datos_json'], true);
    }
}

if (empty($postData) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $postData = $_POST;
}

$tipos_medida_seleccionados = $postData['tipo_medida_lista'] ?? [];
$toma_muestras = $postData['toma_muestras'] ?? 'No';
$contra_muestras = $postData['contra_muestras'] ?? 'No';

$datos = [
    'numero_acta_medida' => $postData['numero_acta_medida'] ?? '0001',
    'sujeto_objeto_medida' => $postData['sujeto_objeto_medida'] ?? '',
    'lugar_apertura' => $postData['lugar_apertura'] ?? 'El Carmen de Viboral',
    'fecha_apertura' => $postData['fecha_apertura'] ?? date('Y-m-d'),
    'funcionarios_ets_nombres' => $postData['funcionarios_ets_nombres'] ?? '',

    'sitio_nombre' => $postData['sitio_nombre'] ?? '',
    'sitio_nit' => $postData['sitio_nit'] ?? '',
    'sitio_direccion' => $postData['sitio_direccion'] ?? '',
    'sitio_telefono' => $postData['sitio_telefono'] ?? '',
    'objeto_visita_sanitaria' => $postData['objeto_visita_sanitaria'] ?? '',
    'descripcion_fisica_establecimiento' => $postData['descripcion_fisica_establecimiento'] ?? '',

    'toma_muestras' => $toma_muestras,
    'acta_toma_muestras_nro' => $postData['acta_toma_muestras_nro'] ?? '',
    'contra_muestras' => $contra_muestras,
    'contra_muestras_cargo' => $postData['contra_muestras_cargo'] ?? '',
    'contra_muestras_calidad' => $postData['contra_muestras_calidad'] ?? '',

    'atendio_nombre' => $postData['atendio_nombre'] ?? '',
    'atendio_cedula' => $postData['atendio_cedula'] ?? '',
    'atendio_calidad' => $postData['atendio_calidad'] ?? '',

    'medida_objetivos' => $postData['medida_objetivos'] ?? '',
    'medida_consideraciones' => $postData['medida_consideraciones'] ?? '',
    'normas_incumplidas_022' => $postData['normas_incumplidas_022'] ?? '',
    'medida_resolucion_especifica' => $postData['medida_resolucion_especifica'] ?? '',

    'firma_inspector' => $postData['firma_inspector'] ?? '',
    'firma_propietario' => $postData['firma_propietario'] ?? '',
    'foto_evidencia_b64' => $postData['foto_evidencia_b64'] ?? '',
    'coordenadas_gps' => $postData['coordenadas_gps'] ?? '',

    'logo_izq' => '../img/logo_izq.jpg',
    'logo_der' => '../img/logo_der.jpg'
];

$timestamp = strtotime($datos['fecha_apertura']);
$dia = date('d', $timestamp);
$meses = array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre");
$mes = $meses[date('n', $timestamp) - 1];
$anio = date('Y', $timestamp);

function checkPDF022($valor, $lista) {
    return in_array($valor, $lista) ? 'X' : '&nbsp;';
}

function checkRadioPDF($valorActual, $valorEsperado) {
    return ($valorActual === $valorEsperado) ? 'X' : '&nbsp;';
}

ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta FT-GSA-022 - El Carmen de Viboral</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 8px; color: #000; line-height: 1.3; margin: 0; padding: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        th, td { border: 1px solid #000; padding: 4px; vertical-align: middle; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .bg-gray { background-color: #d9d9d9; font-weight: bold; text-align: center; font-size: 8.5px; padding: 4px; }
        .field-label { font-size: 7px; color: #333; font-weight: bold; text-transform: uppercase; }
        .field-value { font-weight: bold; color: #000; font-size: 8px; border-bottom: 1px dotted #000; padding: 0 3px; }
        .checkbox-box { display: inline-block; width: 9px; height: 9px; border: 1px solid #000; text-align: center; line-height: 9px; font-size: 7px; margin-right: 3px; }
        .footer-codigo { font-size: 7.5px; border: 1px solid #000; padding: 3px 6px; display: inline-block; text-align: right; float: right; margin-top: 5px; }
    </style>
</head>
<body>

    <!-- ENCABEZADO INSTITUCIONAL OFICIAL -->
    <table>
        <tr>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_izq'])): ?>
                    <img src="<?php echo $datos['logo_izq']; ?>" width="55" height="45" style="object-fit: contain;">
                <?php else: ?>
                    <b>Alcaldía</b>
                <?php endif; ?>
            </td>
            <td width="60%" class="text-center" style="font-size: 9px; font-weight: bold;">
                ACTA DE APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD<br>
                ACTA N° <span class="field-value"><?php echo htmlspecialchars($datos['numero_acta_medida']); ?></span>
            </td>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_der'])): ?>
                    <img src="<?php echo $datos['logo_der']; ?>" width="45" height="40" style="object-fit: contain;">
                <?php else: ?>
                    <b>Sanidad</b>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- BLOQUE DE APERTURA EXACTO AL PDF OFICIAL -->
    <table>
        <tr>
            <td>
                <span class="fw-bold">APLICACIÓN DE MEDIDA SANITARIA A:</span><br>
                <div class="text-center" style="padding: 6px 0; font-size: 9px; font-weight: bold;">
                    <u><?php echo htmlspecialchars($datos['sujeto_objeto_medida']); ?></u>
                </div>
                <div style="font-size: 7.5px; text-align: justify; line-height: 1.4;">
                    En <span class="field-value"><?php echo htmlspecialchars($datos['lugar_apertura']); ?></span> a los <span class="field-value"><?php echo $dia; ?></span> días del mes de <span class="field-value"><?php echo $mes; ?></span> del año <span class="field-value"><?php echo $anio; ?></span>, se hicieron presentes los funcionarios de la Entidad Territorial de Salud (ETS) <span class="field-value"><?php echo htmlspecialchars($datos['funcionarios_ets_nombres']); ?></span>, identificados como abajo aparece, en el establecimiento <span class="field-value"><?php echo htmlspecialchars($datos['sitio_nombre']); ?></span>, NIT <span class="field-value"><?php echo htmlspecialchars($datos['sitio_nit']); ?></span>, ubicado en <span class="field-value"><?php echo htmlspecialchars($datos['sitio_direccion']); ?></span>, teléfono: <span class="field-value"><?php echo htmlspecialchars($datos['sitio_telefono']); ?></span>, con el fin de <span class="field-value"><?php echo htmlspecialchars($datos['objeto_visita_sanitaria']); ?></span>.<br><br>
                    La visita fue atendida por el señor (a) <span class="field-value"><?php echo htmlspecialchars($datos['atendio_nombre']); ?></span>, identificado(a) con C.C. <span class="field-value"><?php echo htmlspecialchars($datos['atendio_cedula']); ?></span> en calidad de <span class="field-value"><?php echo htmlspecialchars($datos['atendio_calidad']); ?></span>.
                </div>
            </td>
        </tr>
    </table>

    <!-- OBJETIVOS Y DESCRIPCIÓN -->
    <table>
        <tr>
            <td>
                <span class="fw-bold">OBJETIVOS:</span><br>
                <div><?php echo nl2br(htmlspecialchars($datos['medida_objetivos'])); ?></div>
            </td>
        </tr>
        <tr>
            <td>
                <span class="fw-bold">DESCRIPCIÓN FÍSICA DEL ESTABLECIMIENTO:</span><br>
                <div><?php echo nl2br(htmlspecialchars($datos['descripcion_fisica_establecimiento'])); ?></div>
            </td>
        </tr>
        <tr>
            <td>
                <span class="fw-bold">SITUACIÓN SANITARIA ENCONTRADA:</span><br>
                <div><?php echo nl2br(htmlspecialchars($datos['medida_consideraciones'])); ?></div>
            </td>
        </tr>
    </table>
    <div style="text-align: right;"><span class="footer-codigo">C: FT-GSA-022 V: 1 F: Febrero 2026</span></div>
    <div style="page-break-after: always;"></div>

    <!-- PÁGINA 2: MUESTRAS, VISTOS Y CONSIDERANDOS -->
    <table>
        <tr>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_izq'])): ?>
                    <img src="<?php echo $datos['logo_izq']; ?>" width="45" height="35" style="object-fit: contain;">
                <?php endif; ?>
            </td>
            <td width="60%" class="text-center" style="font-size: 8.5px; font-weight: bold;">
                ACTA DE APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD<br>ACTA N° <span class="field-value"><?php echo htmlspecialchars($datos['numero_acta_medida']); ?></span>
            </td>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_der'])): ?>
                    <img src="<?php echo $datos['logo_der']; ?>" width="35" height="30" style="object-fit: contain;">
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="font-size: 7.5px;">
                Se hace toma de muestras: Sí <span class="checkbox-box"><?php echo checkRadioPDF($datos['toma_muestras'], 'Si'); ?></span> No <span class="checkbox-box"><?php echo checkRadioPDF($datos['toma_muestras'], 'No'); ?></span>, en caso afirmativo relacione el número del acta de toma de muestras <span class="field-value"><?php echo htmlspecialchars($datos['acta_toma_muestras_nro']); ?></span><br><br>
                Constancia de contramuestras: Sí <span class="checkbox-box"><?php echo checkRadioPDF($datos['contra_muestras'], 'Si'); ?></span> No <span class="checkbox-box"><?php echo checkRadioPDF($datos['contra_muestras'], 'No'); ?></span> a cargo de <span class="field-value"><?php echo htmlspecialchars($datos['contra_muestras_cargo']); ?></span> en calidad de <span class="field-value"><?php echo htmlspecialchars($datos['contra_muestras_calidad']); ?></span>
            </td>
        </tr>
    </table>

    <table>
        <tr><td class="bg-gray">VISTOS Y CONSIDERANDOS</td></tr>
        <tr>
            <td style="font-size: 7px; text-align: justify; line-height: 1.3;">
                <b>VISTOS:</b> Teniendo en cuenta la descripción de los hechos citados en el acápite de objetivo y situación encontrada, se establece la obligatoriedad de tomar una decisión sanitaria, en aras de salvaguardar la salud pública.<br><br>
                <b>CONSIDERANDOS:</b><br>
                - Que de acuerdo a lo señalado en el artículo 78 de la constitución política de Colombia, donde se establece que la Ley regulará el control de calidad de bienes y servicios ofrecidos o prestados a la comunidad, así como la información que debe suministrarse al público en su comercialización. Serán responsables, de acuerdo con la ley, quienes en la producción y comercialización de bienes y servicios, atenten contra la salud, la seguridad y el adecuado aprovisionamiento a consumidores y usuarios.<br><br>
                - Que de acuerdo a la Ley 715 de 2001, en el artículo 44.3.3.1. Le corresponde a los Municipios. Vigilar y controlar en su jurisdicción, la calidad, producción, comercialización y distribución de alimentos para consumo humano, con prioridad en los de alto riesgo epidemiológico.<br><br>
                - El artículo 33 de la Resolución 1229 de 2013 establece que las medidas sanitarias aplicables al modelo de inspección, vigilancia y control sanitario, serán las establecidas en la Ley 09 de 1979, el Decreto 3518 de 2006 y las normas que los modifiques, adiciones o sustituyan.<br><br>
                - Que para esta visita de inspección, control y vigilancia, se ha delegado a los funcionarios, <span class="field-value"><?php echo htmlspecialchars($datos['funcionarios_ets_nombres']); ?></span> de la ETS de <span class="field-value">El Carmen de Viboral</span>, pudiendo ser acompañados por los contratistas (profesionales o técnicos) <span class="field-value">intervinientes</span>.<br><br>
                - Que en cumplimiento al objeto contractual desarrollan y apoyan las actividades de inspección, vigilancia y control sanitario.<br><br>
                - Que de conformidad con la situación sanitaria encontrada en <span class="field-value"><?php echo htmlspecialchars($datos['sitio_nombre']); ?></span> se hace necesario aplicar la Medida Sanitaria de Seguridad consistente en <span class="field-value"><?php echo htmlspecialchars($datos['medida_resolucion_especifica']); ?></span> Por <span class="field-value"><?php echo htmlspecialchars($datos['normas_incumplidas_022']); ?></span>.
            </td>
        </tr>
    </table>
    <div style="text-align: right;"><span class="footer-codigo">C: FT-GSA-022 V: 1 F: Febrero 2026</span></div>
    <div style="page-break-after: always;"></div>

    <!-- PÁGINA 3: RESOLUCIÓN Y FIRMAS -->
    <table>
        <tr>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_izq'])): ?>
                    <img src="<?php echo $datos['logo_izq']; ?>" width="45" height="35" style="object-fit: contain;">
                <?php endif; ?>
            </td>
            <td width="60%" class="text-center" style="font-size: 8.5px; font-weight: bold;">
                ACTA DE APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD<br>ACTA N° <span class="field-value"><?php echo htmlspecialchars($datos['numero_acta_medida']); ?></span>
            </td>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_der'])): ?>
                    <img src="<?php echo $datos['logo_der']; ?>" width="35" height="30" style="object-fit: contain;">
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td style="font-size: 7.5px; line-height: 1.4;">
                Que los siguientes funcionarios / contratistas (profesionales o técnicos) <span class="field-value"><?php echo htmlspecialchars($datos['funcionarios_ets_nombres']); ?></span> conceptúan favorablemente sobre la viabilidad de aplicar la medida sanitaria en cita.<br><br>
                Que en mérito de lo anterior, los funcionarios que asisten a la presente diligencia,<br>
                <div class="text-center fw-bold" style="margin: 5px 0;">RESUELVEN:</div>
                <b>PRIMERO.</b> Aplicar la medida sanitaria de seguridad consistente en:<br>
                <div style="margin: 3px 0;">
                    Clausura Temporal Total <span class="checkbox-box"><?php echo checkPDF022('Clausura Temporal Total', $tipos_medida_seleccionados); ?></span> &nbsp;
                    Clausura Temporal Parcial <span class="checkbox-box"><?php echo checkPDF022('Clausura Temporal Parcial', $tipos_medida_seleccionados); ?></span> &nbsp;
                    Suspensión Parcial <span class="checkbox-box"><?php echo checkPDF022('Suspensión Parcial de Servicios', $tipos_medida_seleccionados); ?></span><br>
                    Decomiso de Productos <span class="checkbox-box"><?php echo checkPDF022('Decomiso de Productos', $tipos_medida_seleccionados); ?></span> &nbsp;
                    Congelación de Bienes <span class="checkbox-box"><?php echo checkPDF022('Congelación de Bienes', $tipos_medida_seleccionados); ?></span> &nbsp;
                    Suspensión Total <span class="checkbox-box"><?php echo checkPDF022('Suspensión Total de Actividades', $tipos_medida_seleccionados); ?></span>
                </div>
                Descripción específica: <span class="field-value"><?php echo htmlspecialchars($datos['medida_resolucion_especifica']); ?></span> de conformidad con lo expuesto en la parte considerativa de esta decisión, medida que tendrá carácter preventivo, se aplicará sin perjuicio de las sanciones a que haya lugar y se levantará cuando se compruebe que ha desaparecido las causas que la originaron.<br><br>
                <b>SEGUNDO.</b> Contra la presente decisión no procede recurso alguno.<br>
                <b>TERCERO.</b> Copia íntegra de este acto se entregará a la persona que atiende la diligencia de visita.
            </td>
        </tr>
    </table>

    <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
    <?php if (!empty($datos['foto_evidencia_b64']) || !empty($datos['coordenadas_gps'])): ?>
    <table>
        <tr><td class="bg-gray">EVIDENCIA FOTOGRÁFICA Y GEOLOCALIZACIÓN GPS</td></tr>
        <tr>
            <td class="text-center">
                <?php if (!empty($datos['coordenadas_gps'])): ?>
                    <p style="margin: 2px 0;"><b>Coordenadas GPS:</b> <?php echo htmlspecialchars($datos['coordenadas_gps']); ?></p>
                <?php endif; ?>
                <?php if (!empty($datos['foto_evidencia_b64'])): ?>
                    <img src="<?php echo $datos['foto_evidencia_b64']; ?>" width="180" height="110" style="object-fit: contain; border: 1px solid #ccc;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <?php endif; ?>

    <!-- FIRMAS COLECTIVAS OFICIALES -->
    <table>
        <tr>
            <td colspan="2" style="font-size: 7px; text-align: justify; padding: 4px;">
                Para constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita, hoy <b><?php echo $dia; ?></b> del mes de <b><?php echo $mes; ?></b> del año <b><?php echo $anio; ?></b> en la Ciudad de <b>El Carmen de Viboral</b>. Cúmplase.
            </td>
        </tr>
        <tr>
            <td width="50%" class="bg-gray" style="font-size: 7px;">Funcionarios / Contratistas (profesionales o técnicos)</td>
            <td width="50%" class="bg-gray" style="font-size: 7px;">Quienes atienden la diligencia</td>
        </tr>
        <tr>
            <td width="50%" class="text-center" style="height: 45px; vertical-align: middle;">
                <?php if (!empty($datos['firma_inspector'])): ?>
                    <img src="<?php echo $datos['firma_inspector']; ?>" width="130" height="40" style="object-fit: contain;">
                <?php endif; ?>
            </td>
            <td width="50%" class="text-center" style="height: 45px; vertical-align: middle;">
                <?php if (!empty($datos['firma_propietario'])): ?>
                    <img src="<?php echo $datos['firma_propietario']; ?>" width="130" height="40" style="object-fit: contain;">
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td width="50%" style="font-size: 7px; padding: 4px;">
                <b>Nombre:</b> <?php echo htmlspecialchars($datos['funcionarios_ets_nombres']); ?><br>
                <b>Firma:</b> ___________________________<br>
                <b>C.C.:</b> _______________________________<br>
                <b>Cargo:</b> Funcionario / Contratista ETS
            </td>
            <td width="50%" style="font-size: 7px; padding: 4px;">
                <b>Nombre:</b> <?php echo htmlspecialchars($datos['atendio_nombre']); ?><br>
                <b>Firma:</b> ___________________________<br>
                <b>C.C.:</b> <?php echo htmlspecialchars($datos['atendio_cedula']); ?><br>
                <b>Cargo:</b> <?php echo htmlspecialchars($datos['atendio_calidad']); ?>
            </td>
        </tr>
    </table>
    <div style="text-align: right;"><span class="footer-codigo">C: FT-GSA-022 V: 1 F: Febrero 2026</span></div>

</body>
</html>
<?php
$html = ob_get_clean();
echo $html;
echo '<script>window.onload = function() { window.print(); }</script>';
?>