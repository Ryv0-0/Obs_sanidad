<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_036_pdf.php
 * FORMATO: ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO PARA EXPENDIOS DE ALIMENTOS Y BEBIDAS
 * CÓDIGO INTERNO: FT-GSA-036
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

if (empty($postData)) {
    $input_data = json_decode(file_get_contents('php://input'), true);
    $postData = !empty($input_data) ? $input_data : $_POST;
}

$data = $postData;

function val($key, $default = '') {
    global $data;
    return isset($data[$key]) && $data[$key] !== '' ? htmlspecialchars($data[$key], ENT_QUOTES, 'UTF-8') : $default;
}

function checked_box($key, $value) {
    global $data;
    if (isset($data[$key])) {
        if (is_array($data[$key]) && in_array($value, $data[$key])) return '☑';
        if ($data[$key] == $value) return '☑';
    }
    return '☐';
}

$logo_izq = !empty($data['logo_izq']) ? $data['logo_izq'] : '../assets/img/logo_izq.jpg';
$logo_der = !empty($data['logo_der']) ? $data['logo_der'] : '../assets/img/logo_der.jpg';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta FT-GSA-036 - El Carmen de Viboral</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        html, body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 9.5px; 
            color: #000; 
            background: #ffffff; 
            margin: 0; 
            padding: 0; 
            width: 100%;
        }
        
        .documento-impresion {
            background: #fff;
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 10px 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse !important;
            table-layout: fixed;
            margin-bottom: 4px;
        }

        .table-bordered th, .table-bordered td { 
            border: 1px solid #000 !important; 
            padding: 3px 5px; 
            vertical-align: middle; 
            word-wrap: break-word;
        }

        .header-box { 
            border: 2px solid #000; 
            margin-bottom: 4px; 
        }

        .logo-img { 
            max-height: 60px; 
            max-width: 110px;
            width: auto;
            height: auto;
            object-fit: contain; 
            display: inline-block;
        }

        .bg-titulo-seccion { 
            background-color: #d9d9d9 !important; 
            color: #000 !important; 
            font-weight: bold; 
            font-size: 9.5px; 
            padding: 3px; 
            text-align: center; 
            border: 1px solid #000; 
            text-transform: uppercase;
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
        }

        .bg-subtitulo-bloque { 
            background-color: #e6e6e6 !important; 
            font-weight: bold; 
            font-size: 9px; 
            padding: 2px 4px; 
            text-align: center; 
            border: 1px solid #000; 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
        }

        .checkbox-sim { 
            font-size: 11px; 
            font-weight: bold;
        }

        @page {
            size: letter;
            margin: 8mm;
        }

        @media print {
            body { background: #fff; margin: 0; padding: 0; }
            .documento-impresion { max-width: 100%; padding: 0; margin: 0; }
            .bg-titulo-seccion, .bg-subtitulo-bloque { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

<div class="documento-impresion">
    
    <!-- ENCABEZADO OFICIAL -->
    <div class="header-box">
        <table style="border: none;">
            <tr>
                <td style="width: 21%; text-align: center; border: none !important; padding: 6px; vertical-align: middle;">
                    <img src="../img/logo_izq.jpg" class="logo-img" alt="Logo Izquierda">
                </td>
                <td style="width: 64%; text-align: center; border: none !important; vertical-align: middle;">
                    <div class="fw-bold" style="font-size: 9.5px;">REPÚBLICA DE COLOMBIA - DEPARTAMENTO DE ANTIOQUIA</div>
                    <div class="fw-bold" style="font-size: 9px;">MUNICIPIO DE EL CARMEN DE VIBORAL - SECRETARÍA DE SALUD Y PROTECCIÓN SOCIAL</div>
                    <div class="fw-bold text-uppercase" style="font-size: 10px; margin-top: 2px;">
                        ACTA DE INSPECCIÓN SANITARIA - EXPENDIO DE ALIMENTOS Y BEBIDAS (FT-GSA-036)
                    </div>
                </td>
                <td style="width: 21%; text-align: center; border: none !important; padding: 6px; vertical-align: middle;">
                    <div style="font-size: 8.5px; font-weight: bold; border: 1px solid #000; padding: 1px; margin-bottom: 3px; background: #f0f0f0;">FT-GSA-036</div>
                    <img src="../img/logo_der.jpg" class="logo-img" alt="Logo Derecha">
                </td>
            </tr>
        </table>
    </div>

    <!-- DATOS BÁSICOS -->
    <table class="table-bordered">
        <tr>
            <td style="width: 35%;"><strong>CIUDAD:</strong> <?= val('ciudad', 'El Carmen de Viboral') ?></td>
            <td style="width: 35%;"><strong>FECHA:</strong> <?= val('fecha_visita') ?></td>
            <td style="width: 30%;"><strong>ACTA N°:</strong> <?= val('numero_acta') ?></td>
        </tr>
        <tr>
            <td colspan="3"><strong>ENTIDAD TERRITORIAL DE SALUD:</strong> <?= val('entidad_territorial', 'Secretaría de Salud y Protección Social - Alcaldía de El Carmen de Viboral') ?></td>
        </tr>
    </table>

    <!-- I. INFORMACIÓN GENERAL -->
    <div class="bg-titulo-seccion">I. INFORMACIÓN GENERAL DEL ESTABLECIMIENTO</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 40%;"><strong>RAZÓN SOCIAL:</strong> <?= val('razon_social') ?></td>
            <td style="width: 30%;"><strong>CÉDULA / NIT:</strong> <?= val('nit_cedula') ?></td>
            <td style="width: 30%;"><strong>N° INSCRIPCIÓN:</strong> <?= val('numero_inscripcion') ?></td>
        </tr>
        <tr>
            <td><strong>NOMBRE COMERCIAL:</strong> <?= val('nombre_comercial') ?></td>
            <td colspan="2"><strong>DIRECCIÓN:</strong> <?= val('direccion') ?></td>
        </tr>
        <tr>
            <td><strong>SECTOR / VEREDA / BARRIO:</strong> <?= val('nombre_sector') ?></td>
            <td><strong>DEPARTAMENTO:</strong> <?= val('departamento', 'Antioquia') ?></td>
            <td><strong>MUNICIPIO:</strong> <?= val('municipio', 'El Carmen de Viboral') ?></td>
        </tr>
        <tr>
            <td><strong>MATRÍCULA MERCANTIL:</strong> <?= val('matricula_mercantil') ?></td>
            <td><strong>TELÉFONOS:</strong> <?= val('sitio_telefono') ?></td>
            <td><strong>CORREO ELECTRÓNICO:</strong> <?= val('sitio_email') ?></td>
        </tr>
        <tr>
            <td colspan="3">
                <strong>PROPIETARIO:</strong> <?= val('propietario') ?> &nbsp;&nbsp;|&nbsp;&nbsp;
                <strong>DOC:</strong> 
                <span class="checkbox-sim"><?= checked_box('propietario_tipo_doc', 'C.C.') ?></span> C.C. 
                <span class="checkbox-sim"><?= checked_box('propietario_tipo_doc', 'C.E.') ?></span> C.E. 
                <span class="checkbox-sim"><?= checked_box('propietario_tipo_doc', 'NIT') ?></span> NIT 
                &nbsp; N°: <?= val('propietario_num_doc') ?>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <strong>REPRESENTANTE LEGAL:</strong> <?= val('representante_legal') ?> &nbsp;&nbsp;|&nbsp;&nbsp;
                <strong>DOC:</strong> 
                <span class="checkbox-sim"><?= checked_box('rep_legal_tipo_doc', 'C.C.') ?></span> C.C. 
                <span class="checkbox-sim"><?= checked_box('rep_legal_tipo_doc', 'C.E.') ?></span> C.E. 
                <span class="checkbox-sim"><?= checked_box('rep_legal_tipo_doc', 'NIT') ?></span> NIT 
                &nbsp; N°: <?= val('rep_legal_num_doc') ?>
            </td>
        </tr>
        <tr>
            <td colspan="2"><strong>DIRECCIÓN NOTIFICACIÓN:</strong> <?= val('direccion_notificacion') ?></td>
            <td><strong>HORARIO FUNCIONAMIENTO:</strong> <?= val('horario_funcionamiento') ?></td>
        </tr>
        <tr>
            <td><strong>N° TRABAJADORES:</strong> <?= val('numero_trabajadores') ?></td>
            <td colspan="2">
                <strong>TIPO ESTABLECIMIENTO:</strong> &nbsp;
                <span class="checkbox-sim"><?= checked_box('tipo_establecimiento', 'Expendio') ?></span> Expendio &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('tipo_establecimiento', 'Expendio con operaciones de porcionado, troceado, acondicionamiento') ?></span> Expendio con porcionado/troceado
            </td>
        </tr>
    </table>

    <!-- MOTIVO DE LA VISITA -->
    <table class="table-bordered">
        <tr class="bg-subtitulo-bloque">
            <td colspan="3">MOTIVO DE LA VISITA</td>
        </tr>
        <tr>
            <td style="width: 33%;">
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'Programación') ?></span> PROGRAMACIÓN<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'Solicitud del Interesado') ?></span> SOLICITUD DEL INTERESADO
            </td>
            <td style="width: 33%;">
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'Peticiones, Quejas y Reclamos') ?></span> PETICIONES, QUEJAS Y RECLAMOS<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'Solicitud Oficial') ?></span> SOLICITUD OFICIAL
            </td>
            <td style="width: 34%;">
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'Evento de Interés en Salud Pública') ?></span> EVENTO SALUD PÚBLICA<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'Procesos Sancionatorios') ?></span> PROCESOS SANCIONATORIOS<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'Otro') ?></span> OTRO: <?= val('motivo_otro') ?>
            </td>
        </tr>
    </table>

    <!-- II. EVALUACIÓN SANITARIA -->
    <div class="bg-titulo-seccion">II. EVALUACIÓN SANITARIA Y CALIFICACIÓN DE BLOQUES</div>

    <table class="table-bordered text-center">
        <thead>
            <tr class="bg-subtitulo-bloque">
                <th style="width: 10%;">Item</th>
                <th style="width: 50%; text-align: left;">Aspecto Inspeccionado</th>
                <th style="width: 12%;">Calificación</th>
                <th style="width: 28%;">Hallazgos</th>
            </tr>
        </thead>
        <tbody>
            <!-- BLOQUE 1 -->
            <tr class="bg-light fw-bold">
                <td colspan="4" class="text-start">1. CONDICIONES SANITARIAS DE INSTALACIONES Y PROCESO - EDIFICACIÓN E INSTALACIONES</td>
            </tr>
            <?php 
            $b1 = [
                '1.1' => 'Localización y construcción.',
                '1.2' => 'Condiciones de pisos y paredes.',
                '1.3' => 'Techos, iluminación y ventilación.',
                '1.4' => 'Instalaciones sanitarias.',
                '1.5' => 'Áreas de exhibición y venta.'
            ];
            foreach($b1 as $k => $desc): ?>
            <tr>
                <td><strong><?= $k ?></strong></td>
                <td class="text-start"><?= $desc ?></td>
                <td class="fw-bold"><?= isset($data['item'][$k]) ? htmlspecialchars($data['item'][$k]) : '-' ?></td>
                <td class="text-start"><?= isset($data['hallazgos'][$k]) ? nl2br(htmlspecialchars($data['hallazgos'][$k])) : '' ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 2 -->
            <tr class="bg-light fw-bold">
                <td colspan="4" class="text-start">2. EQUIPOS Y UTENSILIOS</td>
            </tr>
            <?php 
            $b2 = [
                '2.1' => 'Capacidad, diseño y funcionamiento de equipos y utensilios.',
                '2.2' => 'Superficies de contacto con el alimento.'
            ];
            foreach($b2 as $k => $desc): ?>
            <tr>
                <td><strong><?= $k ?></strong></td>
                <td class="text-start"><?= $desc ?></td>
                <td class="fw-bold"><?= isset($data['item'][$k]) ? htmlspecialchars($data['item'][$k]) : '-' ?></td>
                <td class="text-start"><?= isset($data['hallazgos'][$k]) ? nl2br(htmlspecialchars($data['hallazgos'][$k])) : '' ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 3 -->
            <tr class="bg-light fw-bold">
                <td colspan="4" class="text-start">3. PERSONAL MANIPULADOR DE ALIMENTOS</td>
            </tr>
            <?php 
            $b3 = [
                '3.1' => 'Estado de salud aparente. (signos/lesiones)',
                '3.2' => 'Reconocimiento médico.',
                '3.3' => 'Prácticas higiénicas y dotación.',
                '3.4' => 'Capacitación en manipulación higiénica de alimentos.'
            ];
            foreach($b3 as $k => $desc): ?>
            <tr>
                <td><strong><?= $k ?></strong></td>
                <td class="text-start"><?= $desc ?></td>
                <td class="fw-bold"><?= isset($data['item'][$k]) ? htmlspecialchars($data['item'][$k]) : '-' ?></td>
                <td class="text-start"><?= isset($data['hallazgos'][$k]) ? nl2br(htmlspecialchars($data['hallazgos'][$k])) : '' ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 4 -->
            <tr class="bg-light fw-bold">
                <td colspan="4" class="text-start">4. SANEAMIENTO</td>
            </tr>
            <?php 
            $b4 = [
                '4.1' => 'Suministro y calidad de agua potable.',
                '4.2' => 'Residuos líquidos.',
                '4.3' => 'Residuos sólidos.',
                '4.4' => 'Control integral de plagas.',
                '4.5' => 'Limpieza y desinfección de áreas, equipos y utensilios.',
                '4.6' => 'Soportes documentales de saneamiento.'
            ];
            foreach($b4 as $k => $desc): ?>
            <tr>
                <td><strong><?= $k ?></strong></td>
                <td class="text-start"><?= $desc ?></td>
                <td class="fw-bold"><?= isset($data['item'][$k]) ? htmlspecialchars($data['item'][$k]) : '-' ?></td>
                <td class="text-start"><?= isset($data['hallazgos'][$k]) ? nl2br(htmlspecialchars($data['hallazgos'][$k])) : '' ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 5 -->
            <tr class="bg-light fw-bold">
                <td colspan="4" class="text-start">5. ALMACENAMIENTO Y COMERCIALIZACIÓN</td>
            </tr>
            <?php 
            $b5 = [
                '5.1' => 'Condiciones de almacenamiento.',
                '5.2' => 'Manejo y conservación de productos refrigerados o congelados.',
                '5.3' => 'Manejo de productos que se expenden a temperatura ambiente.'
            ];
            foreach($b5 as $k => $desc): ?>
            <tr>
                <td><strong><?= $k ?></strong></td>
                <td class="text-start"><?= $desc ?></td>
                <td class="fw-bold"><?= isset($data['item'][$k]) ? htmlspecialchars($data['item'][$k]) : '-' ?></td>
                <td class="text-start"><?= isset($data['hallazgos'][$k]) ? nl2br(htmlspecialchars($data['hallazgos'][$k])) : '' ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 6 -->
            <tr class="bg-light fw-bold">
                <td colspan="4" class="text-start">6. REQUISITOS LEGALES</td>
            </tr>
            <?php 
            $b6 = [
                '6.1' => 'Procedencia y requisitos legales.'
            ];
            foreach($b6 as $k => $desc): ?>
            <tr>
                <td><strong><?= $k ?></strong></td>
                <td class="text-start"><?= $desc ?></td>
                <td class="fw-bold"><?= isset($data['item'][$k]) ? htmlspecialchars($data['item'][$k]) : '-' ?></td>
                <td class="text-start"><?= isset($data['hallazgos'][$k]) ? nl2br(htmlspecialchars($data['hallazgos'][$k])) : '' ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- CONCEPTO SANITARIO -->
    <div class="bg-titulo-seccion">III. CONCEPTO SANITARIO Y EVALUACIÓN FINAL</div>
    <table class="table-bordered text-center">
        <tr>
            <td style="width: 30%; vertical-align: middle;">
                <strong>% CUMPLIMIENTO:</strong><br>
                <span class="fs-5 fw-bold text-primary"><?= val('porcentaje_cumplimiento', '0.0') ?>%</span>
            </td>
            <td style="width: 70%; text-align: left; vertical-align: middle;">
                <strong>CONCEPTO SANITARIO:</strong><br>
                <span class="checkbox-sim"><?= checked_box('concepto_sanitario', 'FAVORABLE') ?></span> FAVORABLE &nbsp;&nbsp;&nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('concepto_sanitario', 'FAVORABLE CON REQUERIMIENTOS') ?></span> FAVORABLE CON REQUERIMIENTOS &nbsp;&nbsp;&nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('concepto_sanitario', 'DESFAVORABLE') ?></span> DESFAVORABLE
            </td>
        </tr>
    </table>

    <!-- REQUERIMIENTOS Y OBSERVACIONES -->
    <div class="bg-titulo-seccion">IV. REQUERIMIENTOS SANITARIOS Y OBSERVACIONES</div>
    <table class="table-bordered">
        <tr>
            <td style="height: 45px; vertical-align: top;">
                <strong>REQUERIMIENTOS:</strong><br>
                <?= nl2br(val('requerimientos_sanitarios')) ?>
            </td>
        </tr>
        <tr>
            <td style="height: 45px; vertical-align: top;">
                <strong>OBSERVACIONES:</strong><br>
                <?= nl2br(val('observaciones_autoridad')) ?>
            </td>
        </tr>
    </table>

    <!-- FIRMAS -->
    <div class="bg-titulo-seccion">V. FIRMAS Y NOTIFICACIÓN</div>
    <table class="table-bordered text-center">
        <tr>
            <td style="width: 50%;"><strong>POR LA AUTORIDAD SANITARIA</strong></td>
            <td style="width: 50%;"><strong>POR EL ESTABLECIMIENTO</strong></td>
        </tr>
        <tr>
            <td class="p-2 text-start" style="height: 110px; vertical-align: bottom;">
                <div style="position: relative; height: 50px; margin-bottom: 2px;">
                    <?php if(!empty($data['firma_func1'])): ?>
                        <img src="<?= $data['firma_func1'] ?>" alt="Firma Funcionario" style="position: absolute; bottom: -6px; left: 45px; max-height: 55px; max-width: 220px; object-fit: contain;">
                    <?php endif; ?>
                </div>
                <div><strong>FIRMA:</strong> _________________________________</div>
                <div style="margin-top: 3px;">
                    <strong>NOMBRE:</strong> <?= val('func1_nombre') ?><br>
                    <strong>CÉDULA:</strong> <?= val('func1_cedula') ?><br>
                    <strong>CARGO:</strong> <?= val('func1_cargo') ?>
                </div>
            </td>
            <td class="p-2 text-start" style="height: 110px; vertical-align: bottom;">
                <div style="position: relative; height: 50px; margin-bottom: 2px;">
                    <?php if(!empty($data['firma_estab1'])): ?>
                        <img src="<?= $data['firma_estab1'] ?>" alt="Firma Establecimiento" style="position: absolute; bottom: -6px; left: 45px; max-height: 55px; max-width: 220px; object-fit: contain;">
                    <?php endif; ?>
                </div>
                <div><strong>FIRMA:</strong> _________________________________</div>
                <div style="margin-top: 3px;">
                    <strong>NOMBRE:</strong> <?= val('estab1_nombre') ?><br>
                    <strong>CÉDULA:</strong> <?= val('estab1_cedula') ?><br>
                    <strong>CARGO:</strong> <?= val('estab1_cargo') ?>
                </div>
            </td>
        </tr>
    </table>

</div>

<!-- SCRIPT DE IMPRESIÓN AUTOMÁTICA -->
<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            window.print();
        }, 300);
    });
</script>

</body>
</html>