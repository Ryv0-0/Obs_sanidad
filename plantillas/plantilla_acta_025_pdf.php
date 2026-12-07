<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_025_pdf.php
 * FORMATO: FT-GSA-025 - ANEXO DE DESNATURALIZACIÓN O DESTRUCCIÓN DE PRODUCTOS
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

$productos_nombres = $postData['prod_nombre'] ?? [];
$productos_presentaciones = $postData['prod_presentacion'] ?? [];
$productos_vencimientos = $postData['prod_vencimiento'] ?? [];
$productos_lotes = $postData['prod_lote'] ?? [];
$productos_rs = $postData['prod_rs'] ?? [];
$productos_fabricantes = $postData['prod_fabricante'] ?? [];
$productos_distribuidores = $postData['prod_distribuidor'] ?? [];
$productos_cantidades = $postData['prod_cantidad'] ?? [];

$datos = [
    'acta_asociada_025' => $postData['acta_asociada_025'] ?? '',
    'sitio_nombre' => $postData['sitio_nombre'] ?? '',
    'sitio_direccion' => $postData['sitio_direccion'] ?? '',
    'fecha_apertura' => $postData['fecha_apertura'] ?? date('Y-m-d'),
    'prod_motivo' => $postData['prod_motivo'] ?? '',
    'peso_total_025' => $postData['peso_total_025'] ?? '',
    'nombre_inspector' => $postData['nombre_inspector'] ?? '',
    'nombre_establecimiento_atiende' => $postData['nombre_establecimiento_atiende'] ?? '',
    'firma_inspector' => $postData['firma_inspector'] ?? '',
    'firma_propietario' => $postData['firma_propietario'] ?? '',
    'foto_evidencia_b64' => $postData['foto_evidencia_b64'] ?? '',
    'coordenadas_gps' => $postData['coordenadas_gps'] ?? '',
    'logo_izq' => '../img/logo_izq.jpg',
    'logo_der' => '../img/logo_der.jpg'
];

ob_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FT-GSA-025 - Anexo de Desnaturalización</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 7.5px; color: #000; line-height: 1.2; margin: 0; padding: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        th, td { border: 1px solid #000; padding: 3px; vertical-align: middle; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .field-value { font-weight: bold; border-bottom: 1px dotted #000; padding: 0 3px; }
        .footer-codigo { font-size: 7px; text-align: right; margin-top: 5px; }
    </style>
</head>
<body>

    <!-- ENCABEZADO INSTITUCIONAL -->
    <table>
        <tr>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_izq'])): ?>
                    <img src="<?php echo $datos['logo_izq']; ?>" width="45" height="35" style="object-fit: contain;">
                <?php else: ?>
                    <b>Alcaldía</b>
                <?php endif; ?>
            </td>
            <td width="60%" class="text-center" style="font-size: 9px; font-weight: bold;">
                ANEXO DE DESNATURALIZACIÓN O DESTRUCCIÓN DE PRODUCTOS
            </td>
            <td width="20%" class="text-center">
                <?php if (file_exists($datos['logo_der'])): ?>
                    <img src="<?php echo $datos['logo_der']; ?>" width="35" height="30" style="object-fit: contain;">
                <?php else: ?>
                    <b>Sanidad</b>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- DATOS SUPERIORES -->
    <table>
        <tr>
            <td colspan="2">
                <b>ACTA DE APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD Nro.:</b> <span class="field-value"><?php echo htmlspecialchars($datos['acta_asociada_025']); ?></span>
            </td>
        </tr>
        <tr>
            <td width="70%">
                <b>NOMBRE DEL ESTABLECIMIENTO:</b> <span class="field-value"><?php echo htmlspecialchars($datos['sitio_nombre']); ?></span>
            </td>
            <td width="30%">
                <b>FECHA:</b> <span class="field-value"><?php echo htmlspecialchars($datos['fecha_apertura']); ?></span>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <b>DIRECCIÓN:</b> <span class="field-value"><?php echo htmlspecialchars($datos['sitio_direccion']); ?></span>
            </td>
        </tr>
    </table>

    <!-- TABLA DE PRODUCTOS (ESTRUCTURA OFICIAL FT-GSA-025) -->
    <table>
        <thead>
            <tr class="text-center fw-bold" style="background-color: #f2f2f2; font-size: 7px;">
                <th>Nombre (Producto)</th>
                <th>Presentación Comercial</th>
                <th>Fecha de Vencimiento</th>
                <th>Lote</th>
                <th>RS/PS/NS</th>
                <th>Fabricante</th>
                <th>Distribuidor</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < count($productos_nombres); $i++): ?>
                <tr>
                    <td class="text-center"><?php echo htmlspecialchars($productos_nombres[$i] ?? ''); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($productos_presentaciones[$i] ?? ''); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($productos_vencimientos[$i] ?? ''); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($productos_lotes[$i] ?? ''); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($productos_rs[$i] ?? ''); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($productos_fabricantes[$i] ?? ''); ?></td>
                    <td class="text-center"><?php echo htmlspecialchars($productos_distribuidores[$i] ?? ''); ?></td>
                    <td class="text-center fw-bold"><?php echo htmlspecialchars($productos_cantidades[$i] ?? ''); ?></td>
                </tr>
                <tr>
                    <td colspan="8" style="font-size: 7px; background-color: #fafafa;">
                        <b>Motivo:</b> <?php echo htmlspecialchars($datos['prod_motivo']); ?>
                    </td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <!-- PESO TOTAL -->
    <table>
        <tr>
            <td>
                <b>PESO TOTAL DE LA DESNATURALIZACIÓN:</b> <span class="field-value"><?php echo htmlspecialchars($datos['peso_total_025']); ?></span>
            </td>
        </tr>
    </table>

    <!-- NOTAS Y ABREVIATURAS -->
    <div style="font-size: 6.5px; margin: 4px 0; text-align: justify;">
        <b>NOTA:</b> En caso que los productos a desnaturalizar no procedan de fábricas de alimentos, diligenciar únicamente los espacios correspondientes a nombre del producto, cantidad y motivo.<br>
        <b>RS:</b> Registro Sanitario &nbsp;&nbsp;|&nbsp;&nbsp; <b>PS:</b> Permiso Sanitario &nbsp;&nbsp;|&nbsp;&nbsp; <b>NS:</b> Notificación Sanitaria
    </div>

    <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
    <?php if (!empty($datos['foto_evidencia_b64']) || !empty($datos['coordenadas_gps'])): ?>
    <table>
        <tr>
            <td class="text-center">
                <?php if (!empty($datos['coordenadas_gps'])): ?>
                    <span style="font-size: 7px;"><b>GPS:</b> <?php echo htmlspecialchars($datos['coordenadas_gps']); ?></span><br>
                <?php endif; ?>
                <?php if (!empty($datos['foto_evidencia_b64'])): ?>
                    <img src="<?php echo $datos['foto_evidencia_b64']; ?>" width="160" height="95" style="object-fit: contain; margin-top: 3px;">
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <?php endif; ?>

    <!-- FIRMAS OFICIALES -->
    <table>
        <tr>
            <td width="50%" style="height: 40px;" class="text-center">
                <?php if (!empty($datos['firma_inspector'])): ?>
                    <img src="<?php echo $datos['firma_inspector']; ?>" width="120" height="35" style="object-fit: contain;"><br>
                <?php endif; ?>
            </td>
            <td width="50%" style="height: 40px;" class="text-center">
                <?php if (!empty($datos['firma_propietario'])): ?>
                    <img src="<?php echo $datos['firma_propietario']; ?>" width="120" height="35" style="object-fit: contain;"><br>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td>
                <b>FIRMA POR PARTE DE LA ENTIDAD TERRITORIAL DE SALUD:</b><br>
                <span class="field-value"><?php echo htmlspecialchars($datos['nombre_inspector']); ?></span>
            </td>
            <td>
                <b>SE NOTIFICA POR PARTE DEL ESTABLECIMIENTO:</b><br>
                <span class="field-value"><?php echo htmlspecialchars($datos['nombre_establecimiento_atiende']); ?></span>
            </td>
        </tr>
    </table>

    <div class="footer-codigo"><b>C: FT-GSA-025 V: 1 F: Febrero 2026</b></div>

</body>
</html>
<?php
$html = ob_get_clean();
echo $html;
echo '<script>window.onload = function() { window.print(); }</script>';
?>