<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_030_pdf.php
 * FORMATO: FT-GSA-030 - ACTA DE INSPECCIÓN SANITARIA PARA CARNE Y PRODUCTOS CÁRNICOS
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

// Consolidación de datos con las llaves correctas enviadas desde el formulario FT-GSA-030
$data = [
    'municipio_030' => $postData['municipio_030'] ?? 'El Carmen de Viboral',
    'fecha_apertura' => $postData['fecha_apertura'] ?? date('Y-m-d'),
    'acta_numero_030' => $postData['acta_numero_030'] ?? '',
    'tipo_refrigerado' => $postData['tipo_refrigerado'] ?? '',
    'tipo_congelado' => $postData['tipo_congelado'] ?? '',
    
    'razon_social_030' => $postData['razon_social_030'] ?? '',
    'nit_030' => $postData['nit_030'] ?? '',
    'num_inscripcion_030' => $postData['num_inscripcion_030'] ?? '',
    'nombre_comercial_030' => $postData['nombre_comercial_030'] ?? '',
    'matricula_mercantil_030' => $postData['matricula_mercantil_030'] ?? '',
    'direccion_030' => $postData['direccion_030'] ?? '',
    'telefono_030' => $postData['telefono_030'] ?? '',
    'correo_030' => $postData['correo_030'] ?? '',
    'propietario_030' => $postData['propietario_030'] ?? '',

    'motivo_visita_030' => $postData['motivo_visita_030'] ?? '',
    'fecha_ultima_visita' => $postData['fecha_ultima_visita'] ?? '',
    'porcentaje_anterior' => $postData['porcentaje_anterior'] ?? '',
    'concepto_anterior' => $postData['concepto_anterior'] ?? '',

    // Calificaciones y Observaciones Bloques 1 al 5
    'calif_1_1' => $postData['calif_1_1'] ?? 'A', 'obs_1_1' => $postData['obs_1_1'] ?? '',
    'calif_1_2' => $postData['calif_1_2'] ?? 'A', 'obs_1_2' => $postData['obs_1_2'] ?? '',
    'calif_1_3' => $postData['calif_1_3'] ?? 'A', 'obs_1_3' => $postData['obs_1_3'] ?? '',
    'calif_1_4' => $postData['calif_1_4'] ?? 'A', 'obs_1_4' => $postData['obs_1_4'] ?? '',

    'calif_2_1' => $postData['calif_2_1'] ?? 'A', 'obs_2_1' => $postData['obs_2_1'] ?? '',

    'calif_3_1' => $postData['calif_3_1'] ?? 'A', 'obs_3_1' => $postData['obs_3_1'] ?? '',
    'calif_3_2' => $postData['calif_3_2'] ?? 'A', 'obs_3_2' => $postData['obs_3_2'] ?? '',
    'calif_3_3' => $postData['calif_3_3'] ?? 'A', 'obs_3_3' => $postData['obs_3_3'] ?? '',

    'calif_4_1' => $postData['calif_4_1'] ?? 'A', 'obs_4_1' => $postData['obs_4_1'] ?? '',
    'calif_4_2' => $postData['calif_4_2'] ?? 'A', 'obs_4_2' => $postData['obs_4_2'] ?? '',

    'calif_5_1' => $postData['calif_5_1'] ?? 'A', 'obs_5_1' => $postData['obs_5_1'] ?? '',
    'calif_5_2' => $postData['calif_5_2'] ?? 'A', 'obs_5_2' => $postData['obs_5_2'] ?? '',

    'porcentaje_global_030' => $postData['porcentaje_global_030'] ?? '0%',
    'concepto_sanitario_030' => $postData['concepto_sanitario_030'] ?? 'FAVORABLE',
    'medida_seguridad_030' => $postData['medida_seguridad_030'] ?? 'NO',
    'cual_medida_030' => $postData['cual_medida_030'] ?? '',
    'requerimientos_sanitarios_030' => $postData['requerimientos_sanitarios_030'] ?? '',

    // Firmas y personal
    'firma_inspector_1' => $postData['firma_inspector_1'] ?? '',
    'insp1_nombre' => $postData['insp1_nombre'] ?? '',
    'insp1_cc' => $postData['insp1_cc'] ?? '',
    'insp1_cargo' => $postData['insp1_cargo'] ?? '',

    'firma_propietario' => $postData['firma_propietario'] ?? '',
    'prop_nombre' => $postData['prop_nombre'] ?? '',
    'prop_cc' => $postData['prop_cc'] ?? '',
    'prop_cargo' => $postData['prop_cargo'] ?? '',

    'foto_evidencia_b64' => $postData['foto_evidencia_b64'] ?? '',
    'coordenadas_gps' => $postData['coordenadas_gps'] ?? '',
    
    // Rutas de los logos en los extremos
    'logo_izq' => '../img/logo_izq.jpg',
    'logo_der' => '../img/logo_der.jpg'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FT-GSA-030 - Acta de Inspección Cárnica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
            color: #000; 
            background: #fff; 
            margin: 0;
            padding: 0;
        }
        .table-bordered th, .table-bordered td { border: 1px solid #000 !important; padding: 4px 6px; vertical-align: middle; }
        .header-box { border: 2px solid #000; padding: 10px; margin-bottom: 15px; }
        .bg-gray-custom { background-color: #d3d3d3 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .logo-img { max-height: 65px; object-fit: contain; }

        /* Configuración formal para impresión en hoja tamaño Carta sin compresión */
        @page {
            size: letter;
            margin: 10mm;
        }

        @media print {
            body { 
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .documento-impresion {
                width: 100% !important;
                max-width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }
    </style>
</head>
<body class="p-3">

    <div class="documento-impresion mx-auto" style="max-width: 950px;">

        <!-- ENCABEZADO INSTITUCIONAL CON LOGOS EN EXTREMOS -->
        <div class="header-box">
            <table class="w-100 border-0">
                <tr>
                    <td style="width: 15%; text-align: left; border: none !important;">
                        <img src="<?php echo htmlspecialchars($data['logo_izq']); ?>" class="logo-img" alt="Logo Izquierda" onerror="this.style.display='none'">
                    </td>
                    <td style="width: 70%; text-align: center; border: none !important;">
                        <h5 class="fw-bold m-0">REPÚBLICA DE COLOMBIA - DEPARTAMENTO DE ANTIOQUIA</h5>
                        <h6 class="fw-bold m-0">ALCALDÍA MUNICIPAL DE EL CARMEN DE VIBORAL</h6>
                        <p class="small m-0">ENTIDAD TERRITORIAL DE SALUD - ECOSISTEMA DE GESTIÓN SANITARIA</p>
                        <hr class="my-1">
                        <h4 class="fw-bold text-uppercase m-1" style="font-size: 14px;">ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO</h4>
                        <h5 class="fw-bold text-danger m-0" style="font-size: 12px;">ALMACENAMIENTO Y/O DISTRIBUCIÓN DE CARNE Y PRODUCTOS CÁRNICOS COMESTIBLES</h5>
                        <p class="small text-muted m-0">Código: FT-GSA-030 | Versión: 1</p>
                    </td>
                    <td style="width: 15%; text-align: right; border: none !important;">
                        <img src="<?php echo htmlspecialchars($data['logo_der']); ?>" class="logo-img" alt="Logo Derecha" onerror="this.style.display='none'">
                    </td>
                </tr>
            </table>
        </div>

        <!-- 1. DATOS GENERALES -->
        <table class="table table-bordered mb-3">
            <tr>
                <td class="bg-gray-custom fw-bold" style="width: 15%;">CIUDAD:</td>
                <td style="width: 35%;"><?php echo htmlspecialchars($data['municipio_030']); ?></td>
                <td class="bg-gray-custom fw-bold" style="width: 15%;">FECHA:</td>
                <td style="width: 35%;"><?php echo htmlspecialchars($data['fecha_apertura']); ?></td>
            </tr>
            <tr>
                <td class="bg-gray-custom fw-bold">ACTA N°:</td>
                <td><?php echo htmlspecialchars($data['acta_numero_030']); ?></td>
                <td class="bg-gray-custom fw-bold">TIPO CARNE:</td>
                <td>
                    <?php 
                    $tipos = [];
                    if($data['tipo_refrigerado'] === 'SI') $tipos[] = 'Refrigerados';
                    if($data['tipo_congelado'] === 'SI') $tipos[] = 'Congelados';
                    echo htmlspecialchars(implode(', ', $tipos) ?: 'No especificado');
                    ?>
                </td>
            </tr>
        </table>

        <!-- IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
        <table class="table table-bordered mb-3">
            <tr class="bg-gray-custom text-center fw-bold"><td colspan="4">IDENTIFICACIÓN DEL ESTABLECIMIENTO</td></tr>
            <tr>
                <td class="fw-bold bg-light" style="width: 20%;">RAZÓN SOCIAL:</td>
                <td colspan="3"><?php echo htmlspecialchars($data['razon_social_030']); ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">NOMBRE COMERCIAL:</td>
                <td colspan="3"><?php echo htmlspecialchars($data['nombre_comercial_030']); ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">CÉDULA / NIT:</td>
                <td><?php echo htmlspecialchars($data['nit_030']); ?></td>
                <td class="fw-bold bg-light">INSCRIPCIÓN:</td>
                <td><?php echo htmlspecialchars($data['num_inscripcion_030']); ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">DIRECCIÓN:</td>
                <td colspan="3"><?php echo htmlspecialchars($data['direccion_030']); ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">TELÉFONO / CORREO:</td>
                <td><?php echo htmlspecialchars($data['telefono_030']); ?></td>
                <td class="fw-bold bg-light">MATRÍCULA:</td>
                <td><?php echo htmlspecialchars($data['matricula_mercantil_030']); ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">PROPIETARIO:</td>
                <td colspan="3"><?php echo htmlspecialchars($data['propietario_030']); ?></td>
            </tr>
        </table>

        <!-- 2. EVALUACIÓN SANITARIA -->
        <table class="table table-bordered mb-3" style="font-size: 11px;">
            <tr class="bg-gray-custom text-center fw-bold">
                <td style="width: 25%;">ASPECTO A EVALUAR</td>
                <td style="width: 10%;">CALIFICACIÓN</td>
                <td style="width: 65%;">HALLAZGOS / OBSERVACIONES TÉCNICAS</td>
            </tr>
            <!-- Bloque 1 -->
            <tr class="table-secondary fw-bold"><td colspan="3">1. CONDICIONES SANITARIAS DE INSTALACIONES Y PROCESO</td></tr>
            <tr>
                <td>1.1. Localización y diseño</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_1_1']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_1_1'])); ?></td>
            </tr>
            <tr>
                <td>1.2. Pisos y Paredes</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_1_2']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_1_2'])); ?></td>
            </tr>
            <tr>
                <td>1.3. Techos, Iluminación y Ventilación</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_1_3']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_1_3'])); ?></td>
            </tr>
            <tr>
                <td>1.4. Instalaciones Sanitarias</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_1_4']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_1_4'])); ?></td>
            </tr>

            <!-- Bloque 2 -->
            <tr class="table-secondary fw-bold"><td colspan="3">2. EQUIPOS Y UTENSILIOS</td></tr>
            <tr>
                <td>2.1. Condiciones de Equipos</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_2_1']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_2_1'])); ?></td>
            </tr>

            <!-- Bloque 3 -->
            <tr class="table-secondary fw-bold"><td colspan="3">3. PERSONAL MANIPULADOR DE ALIMENTOS</td></tr>
            <tr>
                <td>3.1. Estado de Salud</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_3_1']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_3_1'])); ?></td>
            </tr>
            <tr>
                <td>3.2. Reconocimiento Médico y Prácticas</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_3_2']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_3_2'])); ?></td>
            </tr>
            <tr>
                <td>3.3. Educación y Capacitación</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_3_3']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_3_3'])); ?></td>
            </tr>

            <!-- Bloque 4 -->
            <tr class="table-secondary fw-bold"><td colspan="3">4. REQUISITOS HIGIÉNICOS Y DE PROCESO</td></tr>
            <tr>
                <td>4.1. Recepción y Requisitos Legales</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_4_1']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_4_1'])); ?></td>
            </tr>
            <tr>
                <td>4.2. Almacenamiento y Conservación</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_4_2']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_4_2'])); ?></td>
            </tr>

            <!-- Bloque 5 -->
            <tr class="table-secondary fw-bold"><td colspan="3">5. SANEAMIENTO</td></tr>
            <tr>
                <td>5.1. Agua Potable y Residuos</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_5_1']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_5_1'])); ?></td>
            </tr>
            <tr>
                <td>5.2. Control de Plagas y POES</td>
                <td class="text-center fw-bold"><?php echo htmlspecialchars($data['calif_5_2']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($data['obs_5_2'])); ?></td>
            </tr>
        </table>

        <!-- 3. CONCEPTO SANITARIO GLOBAL -->
        <table class="table table-bordered mb-3">
            <tr class="bg-gray-custom text-center fw-bold"><td colspan="2">II. CONCEPTO SANITARIO Y CALIFICACIÓN</td></tr>
            <tr>
                <td style="width: 30%;" class="fw-bold bg-light">PORCENTAJE DE CUMPLIMIENTO:</td>
                <td class="fw-bold text-primary fs-6"><?php echo htmlspecialchars($data['porcentaje_global_030']); ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">CONCEPTO SANITARIO EMITIDO:</td>
                <td class="fw-bold text-danger"><?php echo htmlspecialchars($data['concepto_sanitario_030']); ?></td>
            </tr>
            <tr>
                <td class="fw-bold bg-light">MEDIDA SANITARIA APLICADA:</td>
                <td><?php echo htmlspecialchars($data['medida_seguridad_030']); ?> <?php echo !empty($data['cual_medida_030']) ? '- ' . htmlspecialchars($data['cual_medida_030']) : ''; ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <strong>IV. REQUERIMIENTOS Y EXIGENCIAS SANITARIAS:</strong><br>
                    <?php echo nl2br(htmlspecialchars($data['requerimientos_sanitarios_030'] ?? 'Ninguno')); ?>
                </td>
            </tr>
        </table>

        <!-- EVIDENCIA FOTOGRÁFICA Y GPS -->
        <?php if (!empty($data['foto_evidencia_b64'])): ?>
        <div class="card border-dark mb-3">
            <div class="card-header bg-gray-custom fw-bold py-1">VI. EVIDENCIA FOTOGRÁFICA Y GEOLOCALIZACIÓN GPS</div>
            <div class="card-body text-center p-2">
                <img src="<?php echo $data['foto_evidencia_b64']; ?>" class="img-fluid rounded border mb-2" style="max-height: 220px; object-fit: contain;" alt="Evidencia">
                <?php if (!empty($data['coordenadas_gps'])): ?>
                    <p class="small text-muted mb-0"><strong>Coordenadas GPS:</strong> <?php echo htmlspecialchars($data['coordenadas_gps']); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- 4. FIRMAS Y NOTIFICACIÓN -->
        <table class="table table-bordered mb-4" style="font-size: 11px;">
            <tr class="bg-gray-custom text-center fw-bold"><td colspan="2">VII. NOTIFICACIÓN Y FIRMAS</td></tr>
            <tr>
                <td class="text-center" style="width: 50%;">
                    <p class="fw-bold mb-1">FUNCIONARIO ETS (INSPECTOR)</p>
                    <?php if (!empty($data['firma_inspector_1'])): ?>
                        <img src="<?php echo $data['firma_inspector_1']; ?>" style="max-height: 70px;" alt="Firma Inspector"><br>
                    <?php else: ?>
                        <div style="height: 70px;"></div>
                    <?php endif; ?>
                    <hr class="my-1 w-75 mx-auto">
                    <span class="fw-bold"><?php echo htmlspecialchars($data['insp1_nombre'] ?: 'Inspector de Sanidad'); ?></span><br>
                    <span class="small text-muted">C.C. <?php echo htmlspecialchars($data['insp1_cc']); ?> | <?php echo htmlspecialchars($data['insp1_cargo']); ?></span>
                </td>
                <td class="text-center" style="width: 50%;">
                    <p class="fw-bold mb-1">QUIEN ATENDIÓ LA VISITA</p>
                    <?php if (!empty($data['firma_propietario'])): ?>
                        <img src="<?php echo $data['firma_propietario']; ?>" style="max-height: 70px;" alt="Firma Propietario"><br>
                    <?php else: ?>
                        <div style="height: 70px;"></div>
                    <?php endif; ?>
                    <hr class="my-1 w-75 mx-auto">
                    <span class="fw-bold"><?php echo htmlspecialchars($data['prop_nombre'] ?: 'Responsable del Establecimiento'); ?></span><br>
                    <span class="small text-muted">C.C. <?php echo htmlspecialchars($data['prop_cc']); ?> | <?php echo htmlspecialchars($data['prop_cargo']); ?></span>
                </td>
            </tr>
        </table>

    </div>

    <!-- SCRIPT AUTOMÁTICO DE EXPORTACIÓN -->
    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>