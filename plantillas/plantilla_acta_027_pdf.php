<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_027_pdf.php
 * FORMATO: FT-GSA-027 - ACTA DE LEVANTAMIENTO DE MEDIDA SANITARIA DE SEGURIDAD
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

$datos = [
    'municipio_027' => $postData['municipio_027'] ?? 'El Carmen de Viboral',
    'fecha_apertura' => $postData['fecha_apertura'] ?? date('Y-m-d'),
    'funcionarios_ets_nombres' => $postData['funcionarios_ets_nombres'] ?? '',
    'establecimiento_027' => $postData['establecimiento_027'] ?? '',
    'actividad_027' => $postData['actividad_027'] ?? '',
    'direccion_027' => $postData['direccion_027'] ?? '',
    'telefono_027' => $postData['telefono_027'] ?? '',
    'propietario_027' => $postData['propietario_027'] ?? '',
    
    'medida_consistente_027' => $postData['medida_consistente_027'] ?? '',
    'objeto_denominado_027' => $postData['objeto_denominado_027'] ?? '',
    'acta_aplicacion_ref_027' => $postData['acta_aplicacion_ref_027'] ?? '',
    'fecha_aplicacion_ref_027' => $postData['fecha_aplicacion_ref_027'] ?? '',
    'ubicacion_acta_ref_027' => $postData['ubicacion_acta_ref_027'] ?? '',
    'motivacion_levantamiento_027' => $postData['motivacion_levantamiento_027'] ?? '',
    'normatividad_especial_027' => $postData['normatividad_especial_027'] ?? 'Resolución 1229 de 2013 / Ley 09 de 1979',

    'firma_inspector_1' => $postData['firma_inspector_1'] ?? '',
    'insp1_nombre' => $postData['insp1_nombre'] ?? '',
    'insp1_cc' => $postData['insp1_cc'] ?? '',
    'insp1_cargo' => $postData['insp1_cargo'] ?? '',

    'firma_inspector_2' => $postData['firma_inspector_2'] ?? '',
    'insp2_nombre' => $postData['insp2_nombre'] ?? '',
    'insp2_cc' => $postData['insp2_cc'] ?? '',
    'insp2_cargo' => $postData['insp2_cargo'] ?? '',

    'firma_propietario' => $postData['firma_propietario'] ?? '',
    'prop_nombre' => $postData['prop_nombre'] ?? '',
    'prop_cc' => $postData['prop_cc'] ?? '',
    'prop_cargo' => $postData['prop_cargo'] ?? '',

    'firma_testigo' => $postData['firma_testigo'] ?? '',
    'testigo_nombre' => $postData['testigo_nombre'] ?? '',
    'testigo_cc' => $postData['testigo_cc'] ?? '',
    'testigo_cargo' => $postData['testigo_cargo'] ?? '',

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

ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FT-GSA-027 - Acta de Levantamiento</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 7.5px; color: #000; line-height: 1.25; margin: 0; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        th, td { border: 1px solid #000; padding: 3px; vertical-align: middle; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .field-value { font-weight: bold; border-bottom: 1px dotted #000; padding: 0 3px; }
        .footer-codigo { font-size: 7px; text-align: right; margin-top: 5px; border: 1px solid #000; padding: 3px; display: inline-block; float: right; }
    </style>
</head>
<body>

    <!-- ENCABEZADO INSTITUCIONAL -->
    <table>
        <tr>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_izq'])): ?>
                    <img src="<?php echo $datos['logo_izq']; ?>" width="45" height="35" style="object-fit: contain;">
                <?php endif; ?>
            </td>
            <td width="60%" class="text-center" style="font-size: 8.5px; font-weight: bold;">
                ACTA DE LEVANTAMIENTO DE MEDIDA SANITARIA DE SEGURIDAD
            </td>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_der'])): ?>
                    <img src="<?php echo $datos['logo_der']; ?>" width="35" height="30" style="object-fit: contain;">
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- PÁRRAFO INICIAL OFICIAL -->
    <table>
        <tr>
            <td style="font-size: 7.5px; text-align: justify; line-height: 1.4;">
                En <span class="field-value"><?php echo htmlspecialchars($datos['municipio_027']); ?></span> a los <span class="field-value"><?php echo $dia; ?></span> días del mes de <span class="field-value"><?php echo $mes; ?></span> del año <span class="field-value"><?php echo $anio; ?></span>, los funcionarios de la Entidad Territorial de Salud (ETS) <span class="field-value"><?php echo htmlspecialchars($datos['funcionarios_ets_nombres']); ?></span> identificados como abajo aparece, en ejercicio de funciones oficiales visitaron las instalaciones del establecimiento:<br><br>
                <b>Razón social y/o Nombre comercial:</b> <span class="field-value"><?php echo htmlspecialchars($datos['establecimiento_027']); ?></span><br>
                <b>Actividad:</b> <span class="field-value"><?php echo htmlspecialchars($datos['actividad_027']); ?></span><br>
                <b>Dirección:</b> <span class="field-value"><?php echo htmlspecialchars($datos['direccion_027']); ?></span> &nbsp;&nbsp;|&nbsp;&nbsp; <b>Teléfono:</b> <span class="field-value"><?php echo htmlspecialchars($datos['telefono_027']); ?></span><br>
                <b>Representante legal:</b> <span class="field-value"><?php echo htmlspecialchars($datos['propietario_027']); ?></span> y procedieron al <b>LEVANTAMIENTO</b> de la medida sanitaria de seguridad consistente en <span class="field-value"><?php echo htmlspecialchars($datos['medida_consistente_027']); ?></span> impuesta al establecimiento (o producto) denominado <span class="field-value"><?php echo htmlspecialchars($datos['objeto_denominado_027']); ?></span> ubicado en la dirección citada anteriormente, según acta de Aplicación de Medida Sanitaria Nro. <span class="field-value"><?php echo htmlspecialchars($datos['acta_aplicacion_ref_027']); ?></span> de fecha <span class="field-value"><?php echo htmlspecialchars($datos['fecha_aplicacion_ref_027']); ?></span>.<br><br>
                <b>Se procede al levantamiento de la Medida Sanitaria, motivado en:</b><br>
                <div style="padding: 4px; background-color: #fafafa; border: 1px dashed #ccc; margin-top: 2px;">
                    <?php echo nl2br(htmlspecialchars($datos['motivacion_levantamiento_027'])); ?>
                </div><br>
                Esta actuación se realiza con fundamento en lo establecido en la ley 9 de 1979 y su reglamentación, especialmente la normatividad <span class="field-value"><?php echo htmlspecialchars($datos['normatividad_especial_027']); ?></span> expedida por el Ministerio de Salud y Protección Social.
            </td>
        </tr>
    </table>

    <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
    <?php if (!empty($datos['foto_evidencia_b64']) || !empty($datos['coordenadas_gps'])): ?>
    <table>
        <tr>
            <td class="text-center">
                <?php if (!empty($datos['coordenadas_gps'])): ?>
                    <span style="font-size: 7px;"><b>GPS:</b> <?php echo htmlspecialchars($datos['coordenadas_gps']); ?></span><br>
                <?php endif; ?>
                <?php if (!empty($datos['foto_evidencia_b64'])): ?>
                    <img src="<?php echo $datos['foto_evidencia_b64']; ?>" width="160" height="90" style="object-fit: contain; margin-top: 2px;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <?php endif; ?>

    <!-- FIRMAS COLECTIVAS OFICIALES -->
    <table>
        <tr>
            <td colspan="2" style="font-size: 7px; font-weight: bold; background-color: #f2f2f2; padding: 3px;">
                Para constancia firman los funcionarios que realizaron la presente diligencia.
            </td>
        </tr>
        <tr>
            <td width="50%" class="text-center" style="height: 35px; vertical-align: middle;">
                <?php if (!empty($datos['firma_inspector_1'])): ?><img src="<?php echo $datos['firma_inspector_1']; ?>" width="120" height="30" style="object-fit: contain;"><?php endif; ?>
            </td>
            <td width="50%" class="text-center" style="height: 35px; vertical-align: middle;">
                <?php if (!empty($datos['firma_inspector_2'])): ?><img src="<?php echo $datos['firma_inspector_2']; ?>" width="120" height="30" style="object-fit: contain;"><?php endif; ?>
            </td>
        </tr>
        <tr>
            <td style="font-size: 6.5px; padding: 2px;">
                <b>Nombre:</b> <?php echo htmlspecialchars($datos['insp1_nombre']); ?><br>
                <b>C.C.:</b> <?php echo htmlspecialchars($datos['insp1_cc']); ?> | <b>Cargo:</b> <?php echo htmlspecialchars($datos['insp1_cargo']); ?>
            </td>
            <td style="font-size: 6.5px; padding: 2px;">
                <b>Nombre:</b> <?php echo htmlspecialchars($datos['insp2_nombre']); ?><br>
                <b>C.C.:</b> <?php echo htmlspecialchars($datos['insp2_cc']); ?> | <b>Cargo:</b> <?php echo htmlspecialchars($datos['insp2_cargo']); ?>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="font-size: 7px; font-weight: bold; background-color: #f2f2f2; padding: 3px;">
                Responsable o propietario del establecimiento &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; Testigo
            </td>
        </tr>
        <tr>
            <td class="text-center" style="height: 35px; vertical-align: middle;">
                <?php if (!empty($datos['firma_propietario'])): ?><img src="<?php echo $datos['firma_propietario']; ?>" width="120" height="30" style="object-fit: contain;"><?php endif; ?>
            </td>
            <td class="text-center" style="height: 35px; vertical-align: middle;">
                <?php if (!empty($datos['firma_testigo'])): ?><img src="<?php echo $datos['firma_testigo']; ?>" width="120" height="30" style="object-fit: contain;"><?php endif; ?>
            </td>
        </tr>
        <tr>
            <td style="font-size: 6.5px; padding: 2px;">
                <b>Nombre:</b> <?php echo htmlspecialchars($datos['prop_nombre']); ?><br>
                <b>C.C.:</b> <?php echo htmlspecialchars($datos['prop_cc']); ?> | <b>Cargo:</b> <?php echo htmlspecialchars($datos['prop_cargo']); ?>
            </td>
            <td style="font-size: 6.5px; padding: 2px;">
                <b>Nombre:</b> <?php echo htmlspecialchars($datos['testigo_nombre']); ?><br>
                <b>C.C.:</b> <?php echo htmlspecialchars($datos['testigo_cc']); ?> | <b>Cargo:</b> <?php echo htmlspecialchars($datos['testigo_cargo']); ?>
            </td>
        </tr>
    </table>

    <div><span class="footer-codigo">C: FT-GSA-027 V: 1 F: Febrero 2026</span></div>

</body>
</html>
<?php
$html = ob_get_clean();
echo $html;
echo '<script>window.onload = function() { window.print(); }</script>';
?>