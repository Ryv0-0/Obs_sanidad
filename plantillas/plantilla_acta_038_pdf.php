<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_038_pdf.php
 * FORMATO: ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO PARA VENTAS DE ALIMENTOS Y BEBIDAS EN VÍA PÚBLICA
 * CÓDIGO INTERNO: FT-GSA-038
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

/**
 * Obtiene el valor de una o varias claves con fallback
 */
function val($keys, $default = '') {
    global $data;
    if (!is_array($keys)) $keys = [$keys];
    foreach ($keys as $k) {
        if (isset($data[$k]) && $data[$k] !== '') {
            return htmlspecialchars($data[$k], ENT_QUOTES, 'UTF-8');
        }
    }
    return $default;
}

/**
 * Retorna casilla marcada ☑ o vacía ☐ comparando texto
 */
function checked_box($key, $value) {
    global $data;
    if (!isset($data[$key])) return '☐';
    $v = $data[$key];
    $value_clean = mb_strtolower(trim($value));
    
    if (is_array($v)) {
        foreach ($v as $item) {
            if (mb_strtolower(trim($item)) === $value_clean) return '☑';
        }
        return '☐';
    }
    
    $v_clean = mb_strtolower(trim((string)$v));
    if ($v_clean === '') return '☐';
    
    if ($v_clean === $value_clean) return '☑';
    
    // Evitar falsos positivos cuando un concepto contiene a otro (ej. "favorable" dentro de "favorable con requerimientos")
    if ($value_clean === 'favorable' && (strpos($v_clean, 'requerimiento') !== false || strpos($v_clean, 'desfavorable') !== false)) {
        return '☐';
    }
    
    if (mb_stripos($v_clean, $value_clean) !== false) return '☑';
    return '☐';
}

function get_eval_val($item_code) {
    global $data;
    $alt_key = 'eval_' . str_replace('.', '_', $item_code);
    if (isset($data['item'][$item_code])) return strtoupper(trim($data['item'][$item_code]));
    if (isset($data['evaluacion'][$item_code])) return strtoupper(trim($data['evaluacion'][$item_code]));
    if (isset($data[$alt_key])) return strtoupper(trim($data[$alt_key]));
    if (isset($data[$item_code])) return strtoupper(trim($data[$item_code]));
    return 'A';
}

function get_hallazgo_val($item_code) {
    global $data;
    $alt_key = 'obs_' . str_replace('.', '_', $item_code);
    if (isset($data['hallazgos'][$item_code])) return nl2br(htmlspecialchars($data['hallazgos'][$item_code]));
    if (isset($data['observaciones_items'][$item_code])) return nl2br(htmlspecialchars($data['observaciones_items'][$item_code]));
    if (isset($data[$alt_key])) return nl2br(htmlspecialchars($data[$alt_key]));
    return '';
}

// DEFINICIÓN OFICIAL DE PUNTAJES Y PONDERACIÓN DEL FORMATO FT-GSA-038
$items_def = [
    '1.1' => ['bloque' => 1, 'desc' => 'Localización y alrededores.', 'norma' => '(Resolución 604 de 1993, Art. 1; 2b; 14; 18; 19; 40. Resolución 2674 de 2013, Art 6. Numeral 1.1, 1.3. Art. 31 Numeral 1, 2)', 'a' => 7, 'ar' => 3.5, 'i' => 0],
    '1.2' => ['bloque' => 1, 'desc' => 'Estructura física y condiciones de mantenimiento.', 'norma' => '(Resolución 604 de 1993 Art. 13. Resolución 2674 de 2013 Art. 6. Numeral 2.1; 2.7. Art. 31 Numeral 1; 2.)', 'a' => 6, 'ar' => 3, 'i' => 0],
    '1.3' => ['bloque' => 1, 'desc' => 'Acceso a Servicio sanitario', 'norma' => '(Resolución 604 de 1993 Art. 15. Res 2674 de 2013 Art.7 Numeral 6.1; 6.2. Art. 31 Numeral 1, 2, Art 32 numeral 9.)', 'a' => 5, 'ar' => 2.5, 'i' => 0],
    
    '2.1' => ['bloque' => 2, 'desc' => 'Equipos y utensilios.', 'norma' => '(Resolución 604 de 1993 Art. 16; 26; 28; 29. Resolución 2674 de 2013 Art. 8; 9 Numeral 1; 3; 4; 7 Art 31 Numeral 1; 2; 3.)', 'a' => 7, 'ar' => 3.5, 'i' => 0],
    '2.2' => ['bloque' => 2, 'desc' => 'Superficies de contacto con el alimento.', 'norma' => '(Resolución 2674/2013, Articulo 8; Articulo 9, Numerales 1, 2, 3, 4, 7, 9 y 10; Articulo 34. Articulo 35, Numeral 8 y 10.)', 'a' => 8, 'ar' => 4, 'i' => 0],
    
    '3.1' => ['bloque' => 3, 'desc' => 'Estado de salud y reconocimiento médico', 'norma' => '(Resolución 604 de 1993 Art. 7. Resolución 2674 de 2013 Art. 11; Art. 14 Numeral 11.)', 'a' => 5, 'ar' => 2.5, 'i' => 0],
    '3.2' => ['bloque' => 3, 'desc' => 'Presentación personal y prácticas higiénicas.', 'norma' => '(Resolución 604 de 1993 Art. 3; 4; 5; 6; 8. Res 2674 de 2013 Art. 14 Numeral 1, 2, 4, 11.)', 'a' => 5, 'ar' => 2.5, 'i' => 0],
    '3.3' => ['bloque' => 3, 'desc' => 'Capacitación en manipulación higiénica de alimentos.', 'norma' => '(Resolución 604 de 1993 Art. 9. Resolución 2674 de 2013 Art. 12.)', 'a' => 5, 'ar' => 2.5, 'i' => 0],
    
    '4.1' => ['bloque' => 4, 'desc' => 'Manejo, conservación, almacenamiento y venta de productos.', 'norma' => '(Resolución 604 de 1993. Art. 24; 25; 26; 33. Resolución 2674 de 2013 Art. 6 Numeral 2.9; Art. 16; 27; Art. 28 Numeral 3; 4. Art. 31 Numeral 1, 2, 3, 4 parágrafo 2; Art. 35 Numeral 1; 4; 6.)', 'a' => 9, 'ar' => 4.5, 'i' => 0],
    '4.2' => ['bloque' => 4, 'desc' => 'Operaciones de preparación y servido de alimentos.', 'norma' => '(Resolución 604 de 1993. Art. 26; 30; 31; 32; 34; 35; 36. Resolución 2674 Art. 31; 35 numeral 2, 3,4, 7, 10.)', 'a' => 9, 'ar' => 4.5, 'i' => 0],
    
    '5.1' => ['bloque' => 5, 'desc' => 'Suministro, utilización y manejo del agua potable.', 'norma' => '(Resolución 604 de 1993 Art. 15; 20; 21. Resolución 2674 de 2013, Art. 6. Numeral 3.1., Art. 31 Numeral 1, 2., Art. 32 numeral 8.)', 'a' => 9, 'ar' => 4.5, 'i' => 0],
    '5.2' => ['bloque' => 5, 'desc' => 'Residuos líquidos.', 'norma' => '(Resolución 604 de 1993 Art. 15; 23. Resolución 2674 de 2013 Art 6 Numeral 4.1; 4.2. Art. 31 Numeral 1; 2., Art. 32 numeral 5, 6.)', 'a' => 6, 'ar' => 3, 'i' => 0],
    '5.3' => ['bloque' => 5, 'desc' => 'Residuos sólidos.', 'norma' => '(Resolución 604 de 1993 Art. 15; 22. Resolución 2674 de 2013 Art 6 Numeral 5.1; 5.2., Art. 31 Numeral 1 y 2., Art. 32 numeral 6.)', 'a' => 5, 'ar' => 2.5, 'i' => 0],
    '5.4' => ['bloque' => 5, 'desc' => 'Control de plagas.', 'norma' => '(Resolución 2674 de 2013 Art 26 Numeral 3. Art. 31 Numeral 1, 2., Art. 32 numeral 7.)', 'a' => 7, 'ar' => 3.5, 'i' => 0],
    '5.5' => ['bloque' => 5, 'desc' => 'Limpieza y desinfección.', 'norma' => '(Resolución 604 de 1993 Art. 13; 17; 19; 28; 29; 34. Resolución 2674 de 2013 Art. 6 Numeral 2.4, Art.31 Numeral 1; 2.)', 'a' => 7, 'ar' => 3.5, 'i' => 0]
];

// Cálculo automático de porcentaje de cumplimiento acumulado y verificación de ítems críticos
$total_puntos = 0;
$tiene_critico_inaceptable = false;

foreach ($items_def as $code => $item) {
    $e = get_eval_val($code);
    if ($e === 'A') {
        $total_puntos += $item['a'];
    } elseif ($e === 'AR') {
        $total_puntos += $item['ar'];
    }

    $is_critico = (!empty($data['critico'][$code]) || !empty($data['item_critico'][$code]) || !empty($data['c_' . str_replace('.', '_', $code)]));
    if ($e === 'I' && $is_critico) {
        $tiene_critico_inaceptable = true;
    }
}

$pct_cumplimiento = number_format($total_puntos, 1);
if (isset($data['porcentaje_cumplimiento']) && $data['porcentaje_cumplimiento'] !== '') {
    $pct_cumplimiento = rtrim(trim($data['porcentaje_cumplimiento']), '%');
} elseif (isset($data['puntaje_total']) && $data['puntaje_total'] !== '') {
    $pct_cumplimiento = rtrim(trim($data['puntaje_total']), '%');
}

if (!empty($data['aspecto_critico_inaceptable']) || !empty($data['critico_inaceptable'])) {
    $tiene_critico_inaceptable = true;
}

// EVALUACIÓN DINÁMICA DEL CONCEPTO SANITARIO ACTUAL
$pct_num = (float)$pct_cumplimiento;

if ($tiene_critico_inaceptable) {
    $concepto_calc = 'DESFAVORABLE';
} else {
    if ($pct_num >= 90.0) {
        $concepto_calc = 'FAVORABLE';
    } elseif ($pct_num >= 60.0) {
        $concepto_calc = 'FAVORABLE CON REQUERIMIENTOS';
    } else {
        $concepto_calc = 'DESFAVORABLE';
    }
}

$chk_favorable      = ($concepto_calc === 'FAVORABLE') ? '☑' : '☐';
$chk_requerimientos = ($concepto_calc === 'FAVORABLE CON REQUERIMIENTOS') ? '☑' : '☐';
$chk_desfavorable   = ($concepto_calc === 'DESFAVORABLE') ? '☑' : '☐';

// EVALUACIÓN DINÁMICA Y EXCLUSIVA DEL CONCEPTO ANTERIOR
$ult_pct_raw = val(['ultima_inspeccion_pct']);
$ult_pct_clean = rtrim(trim($ult_pct_raw), '%');
$ult_pct_disp = ($ult_pct_clean !== '') ? $ult_pct_clean . '%' : '';

$ult_concepto_val = strtoupper(trim(val(['ultima_inspeccion_concepto'])));

if ($ult_concepto_val === '' && $ult_pct_clean !== '') {
    $ult_pct_num = (float)$ult_pct_clean;
    if ($ult_pct_num >= 90.0) {
        $ult_concepto_val = 'FAVORABLE';
    } elseif ($ult_pct_num >= 60.0) {
        $ult_concepto_val = 'FAVORABLE CON REQUERIMIENTOS';
    } else {
        $ult_concepto_val = 'DESFAVORABLE';
    }
}

$chk_ult_fav = '☐';
$chk_ult_req = '☐';
$chk_ult_des = '☐';

if (strpos($ult_concepto_val, 'REQ') !== false || strpos($ult_concepto_val, 'FAVORABLE CON') !== false) {
    $chk_ult_req = '☑';
} elseif (strpos($ult_concepto_val, 'DESFAVORABLE') !== false) {
    $chk_ult_des = '☑';
} elseif (strpos($ult_concepto_val, 'FAVORABLE') !== false) {
    $chk_ult_fav = '☑';
}

$logo_izq = !empty($data['logo_izq']) ? $data['logo_izq'] : '../assets/img/logo_izq.jpg';
$logo_der = !empty($data['logo_der']) ? $data['logo_der'] : '../assets/img/logo_der.jpg';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FT-GSA-038 - Acta de Inspección Ventas Vía Pública</title>
    <style>
        * { box-sizing: border-box; }
        html, body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 8.5px; 
            color: #000; 
            background: #fff; 
            margin: 0; 
            padding: 0; 
            width: 100%;
        }
        .documento-impresion {
            width: 100%;
            padding: 8px 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse !important;
            table-layout: fixed;
            margin-bottom: 3px;
        }
        .table-bordered th, .table-bordered td { 
            border: 1px solid #000 !important; 
            padding: 2px 4px; 
            vertical-align: middle; 
            word-wrap: break-word;
        }
        .header-box { border: 1.5px solid #000; margin-bottom: 3px; }
        .logo-img { max-height: 50px; max-width: 95px; object-fit: contain; }
        .bg-titulo-seccion { 
            background-color: #d9d9d9 !important; 
            color: #000 !important; 
            font-weight: bold; 
            font-size: 8.5px; 
            padding: 2px; 
            text-align: center; 
            border: 1px solid #000; 
            text-transform: uppercase;
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
        }
        .bg-subtitulo-bloque { 
            background-color: #e6e6e6 !important; 
            font-weight: bold; 
            font-size: 8px; 
            padding: 2px; 
            text-align: center; 
            border: 1px solid #000; 
            -webkit-print-color-adjust: exact; 
            print-color-adjust: exact; 
        }
        .checkbox-sim { font-size: 10px; font-weight: bold; }
        .legal-text { font-size: 7px; color: #333; display: block; font-style: italic; }
        @page { size: letter; margin: 6mm; }
        @media print {
            body { background: #fff; }
            .documento-impresion { padding: 0; }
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
                <td style="width: 20%; text-align: center; border: none !important; padding: 4px;">
                    <img src="../img/logo_izq.jpg" class="logo-img" alt="Logo Izq">
                </td>
                <td style="width: 60%; text-align: center; border: none !important;">
                    <div style="font-size: 9px; font-weight: bold;">ENTIDAD TERRITORIAL DE SALUD</div>
                    <div style="font-size: 8.5px; font-weight: bold; text-transform: uppercase;">
                        ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO PARA VENTAS DE ALIMENTOS Y BEBIDAS EN LA VÍA PÚBLICA
                    </div>
                </td>
                <td style="width: 20%; text-align: center; border: none !important; padding: 4px;">
                    <div style="font-size: 8px; font-weight: bold; border: 1px solid #000; padding: 1px; background: #eee;">FT-GSA-038</div>
                    <img src="../img/logo_der.jpg" class="logo-img" alt="Logo Der">
                </td>
            </tr>
        </table>
    </div>

    <!-- DATOS INICIALES -->
    <table class="table-bordered">
        <tr>
            <td style="width: 30%;"><strong>CIUDAD:</strong> <?= val(['ciudad'], 'El Carmen de Viboral') ?></td>
            <td style="width: 40%;"><strong>FECHA:</strong> <?= val(['fecha_visita', 'fecha']) ?> <span class="legal-text">(día / mes / año)</span></td>
            <td style="width: 30%;"><strong>ACTA N°:</strong> <?= val(['acta_numero', 'numero_acta']) ?></td>
        </tr>
        <tr>
            <td colspan="3"><strong>ENTIDAD TERRITORIAL DE SALUD:</strong> <?= val(['entidad_territorial'], 'Alcaldía de El Carmen de Viboral - Dirección Local de Salud') ?></td>
        </tr>
        <tr>
            <td colspan="3">
                <strong>TIPO DE ESTABLECIMIENTO:</strong> &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('tipo_establecimiento', 'Puesto fijo o Estacionario') ?></span> Puesto fijo o Estacionario &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('tipo_establecimiento', 'Estacionario con preparación de alimentos') ?></span> Estacionario con preparación de alimentos &nbsp;&nbsp;<br>
                <span class="checkbox-sim"><?= checked_box('tipo_establecimiento', 'Puesto móvil o Ambulante') ?></span> Puesto móvil o Ambulante &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('tipo_establecimiento', 'Ambulante con preparación de alimentos') ?></span> Ambulante con preparación de alimentos
            </td>
        </tr>
    </table>

    <!-- IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
    <div class="bg-subtitulo-bloque">IDENTIFICACIÓN DEL ESTABLECIMIENTO</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 50%;"><strong>NOMBRE:</strong> <?= val(['puesto_nombre', 'razon_social', 'nombre_comercial']) ?></td>
            <td style="width: 50%;"><strong>*DIRECCIÓN (solo puestos fijos/estacionarios):</strong> <?= val(['puesto_direccion', 'direccion']) ?></td>
        </tr>
        <tr>
            <td colspan="2"><strong>Ubicación del puesto móvil en la inspección y sitios que más frecuenta:</strong> <?= val(['puesto_ubicacion_movil']) ?></td>
        </tr>
        <tr>
            <td><strong>*DEPARTAMENTO:</strong> <?= val(['puesto_departamento', 'departamento'], 'Antioquia') ?></td>
            <td><strong>*MUNICIPIO:</strong> <?= val(['puesto_municipio', 'municipio'], 'El Carmen de Viboral') ?></td>
        </tr>
        <tr>
            <td colspan="2">
                <strong>ZONA / SECTOR:</strong> &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Barrio') ?></span> Barrio &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Vereda') ?></span> Vereda &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Comuna') ?></span> Comuna &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Localidad') ?></span> Localidad &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Sector') ?></span> Sector &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Corregimiento') ?></span> Corregimiento &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Caserio') ?></span> Caserío &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'UPZ') ?></span> UPZ &nbsp;
                <span class="checkbox-sim"><?= checked_box('zona_tipo', 'Otro') ?></span> Otro &nbsp;
                <strong>Cual:</strong> <?= val(['zona_nombre', 'zona_otro', 'nombre_sector']) ?>
            </td>
        </tr>
        <tr>
            <td><strong>*NOMBRE DEL PROPIETARIO:</strong> <?= val(['vendedor_nombre', 'propietario']) ?></td>
            <td>
                <strong>DOCUMENTO DE IDENTIFICACIÓN:</strong> 
                <span class="checkbox-sim"><?= checked_box('vendedor_tipo_doc', 'C.C.') ?></span> C.C. 
                <span class="checkbox-sim"><?= checked_box('vendedor_tipo_doc', 'C.E.') ?></span> C.E. 
                <span class="checkbox-sim"><?= checked_box('vendedor_tipo_doc', 'NIT') ?></span> NIT 
                &nbsp; <strong>N°:</strong> <?= val(['vendedor_num_doc', 'nit_cedula']) ?>
            </td>
        </tr>
        <tr>
            <td colspan="2"><strong>*DIRECCIÓN DE NOTIFICACIÓN:</strong> <?= val(['notificacion_direccion', 'direccion_notificacion']) ?></td>
        </tr>
        <tr>
            <td><strong>*DEPARTAMENTO:</strong> <?= val(['notificacion_depto'], 'Antioquia') ?></td>
            <td><strong>*MUNICIPIO:</strong> <?= val(['notificacion_municipio'], 'El Carmen de Viboral') ?></td>
        </tr>
        <tr>
            <td><strong>HORARIO Y DÍA DE FUNCIONAMIENTO:</strong> <?= val(['horario_funcionamiento']) ?></td>
            <td><strong>*NÚMERO DE TRABAJADORES:</strong> <?= val(['numero_trabajadores'], '1') ?></td>
        </tr>
    </table>

    <!-- ANTECEDENTES Y MOTIVO DE VISITA -->
    <table class="table-bordered">
        <tr>
            <td style="width: 35%;"><strong>FECHA DE LA ÚLTIMA INSPECCIÓN:</strong> <?= val(['ultima_inspeccion_fecha']) ?></td>
            <td style="width: 30%;"><strong>% DE CUMPLIMIENTO:</strong> <?= $ult_pct_disp ?></td>
            <td style="width: 35%;">
                <strong>CONCEPTO ANTERIOR:</strong><br>
                <span class="checkbox-sim"><?= $chk_ult_fav ?></span> FAVORABLE <br>
                <span class="checkbox-sim"><?= $chk_ult_req ?></span> FAV. CON REQUERIMIENTOS <br>
                <span class="checkbox-sim"><?= $chk_ult_des ?></span> DESFAVORABLE
            </td>
        </tr>
    </table>

    <table class="table-bordered">
        <tr class="bg-subtitulo-bloque"><td colspan="2">MOTIVO DE LA VISITA</td></tr>
        <tr>
            <td style="width: 50%;">
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'PROGRAMACIÓN') ?></span> PROGRAMACIÓN<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'SOLICITUD DEL INTERESADO') ?></span> SOLICITUD DEL INTERESADO<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS') ?></span> ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'SOLICITUD OFICIAL') ?></span> SOLICITUD OFICIAL
            </td>
            <td style="width: 50%;">
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'EVENTO DE INTERÉS EN SALUD PÚBLICA') ?></span> EVENTO DE INTERÉS EN SALUD PÚBLICA<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'SOLICITUD DE PRÁCTICA DE PRUEBAS/PROCESOS SANCIONATORIOS') ?></span> SOLICITUD DE PRÁCTICA DE PRUEBAS / PROCESOS SANCIONATORIOS ADMIN.<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'OTRO') ?></span> OTRO &nbsp; <strong>Especifique:</strong> <?= val(['motivo_visita_otro', 'motivo_otro']) ?>
            </td>
        </tr>
    </table>

    <!-- EVALUACIÓN SANITARIA -->
    <div class="bg-titulo-seccion">EVALUACIÓN SANITARIA</div>
    <div style="font-size: 7.5px; margin-bottom: 2px;">
        <strong>Aceptable (A):</strong> Cumple la totalidad. | <strong>Aceptable con Requerimiento (AR):</strong> Cumple parcialmente. | <strong>Inaceptable (I):</strong> No cumple ninguno. | <strong>Crítico (C):</strong> Incumplimiento afecta inocuidad.
    </div>

    <table class="table-bordered">
        <thead>
            <tr class="bg-subtitulo-bloque">
                <th style="width: 48%;">ASPECTO A EVALUAR</th>
                <th style="width: 5%;">A</th>
                <th style="width: 5%;">AR</th>
                <th style="width: 5%;">I</th>
                <th style="width: 4%;">C</th>
                <th style="width: 33%;">HALLAZGOS</th>
            </tr>
        </thead>
        <tbody>
            <!-- BLOQUE 1 -->
            <tr class="bg-subtitulo-bloque"><td colspan="6" style="text-align: left;">1. LOCALIZACIÓN Y MANTENIMIENTO DEL PUESTO DE VENTA Y SUS ALREDEDORES (18% del total)</td></tr>
            <?php foreach(['1.1', '1.2', '1.3'] as $item): $def = $items_def[$item]; $eval = get_eval_val($item); ?>
            <tr>
                <td><strong><?= $item ?></strong> <?= $def['desc'] ?><br><span class="legal-text"><?= $def['norma'] ?></span></td>
                <td style="text-align: center;"><?= $eval === 'A' ? '<b>X</b><br>'.$def['a'] : $def['a'] ?></td>
                <td style="text-align: center;"><?= $eval === 'AR' ? '<b>X</b><br>'.$def['ar'] : $def['ar'] ?></td>
                <td style="text-align: center;"><?= $eval === 'I' ? '<b>X</b><br>0' : '0' ?></td>
                <td style="text-align: center;">☐</td>
                <td><?= get_hallazgo_val($item) ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 2 -->
            <tr class="bg-subtitulo-bloque"><td colspan="6" style="text-align: left;">2. SUPERFICIES, EQUIPOS Y UTENSILIOS (15% del total)</td></tr>
            <?php foreach(['2.1', '2.2'] as $item): $def = $items_def[$item]; $eval = get_eval_val($item); ?>
            <tr>
                <td><strong><?= $item ?></strong> <?= $def['desc'] ?><br><span class="legal-text"><?= $def['norma'] ?></span></td>
                <td style="text-align: center;"><?= $eval === 'A' ? '<b>X</b><br>'.$def['a'] : $def['a'] ?></td>
                <td style="text-align: center;"><?= $eval === 'AR' ? '<b>X</b><br>'.$def['ar'] : $def['ar'] ?></td>
                <td style="text-align: center;"><?= $eval === 'I' ? '<b>X</b><br>0' : '0' ?></td>
                <td style="text-align: center;">☐</td>
                <td><?= get_hallazgo_val($item) ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 3 -->
            <tr class="bg-subtitulo-bloque"><td colspan="6" style="text-align: left;">3. PERSONAL MANIPULADOR DE ALIMENTOS (15% del total)</td></tr>
            <?php foreach(['3.1', '3.2', '3.3'] as $item): $def = $items_def[$item]; $eval = get_eval_val($item); ?>
            <tr>
                <td><strong><?= $item ?></strong> <?= $def['desc'] ?><br><span class="legal-text"><?= $def['norma'] ?></span></td>
                <td style="text-align: center;"><?= $eval === 'A' ? '<b>X</b><br>'.$def['a'] : $def['a'] ?></td>
                <td style="text-align: center;"><?= $eval === 'AR' ? '<b>X</b><br>'.$def['ar'] : $def['ar'] ?></td>
                <td style="text-align: center;"><?= $eval === 'I' ? '<b>X</b><br>0' : '0' ?></td>
                <td style="text-align: center;">☐</td>
                <td><?= get_hallazgo_val($item) ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 4 -->
            <tr class="bg-subtitulo-bloque"><td colspan="6" style="text-align: left;">4. REQUISITOS DE PREPARACIÓN, SERVIDO, CONSERVACIÓN, ALMACENAMIENTO Y VENTA DE PRODUCTOS (18% del total)</td></tr>
            <?php foreach(['4.1', '4.2'] as $item): $def = $items_def[$item]; $eval = get_eval_val($item); ?>
            <tr>
                <td><strong><?= $item ?></strong> <?= $def['desc'] ?><br><span class="legal-text"><?= $def['norma'] ?></span></td>
                <td style="text-align: center;"><?= $eval === 'A' ? '<b>X</b><br>'.$def['a'] : $def['a'] ?></td>
                <td style="text-align: center;"><?= $eval === 'AR' ? '<b>X</b><br>'.$def['ar'] : $def['ar'] ?></td>
                <td style="text-align: center;"><?= $eval === 'I' ? '<b>X</b><br>0' : '0' ?></td>
                <td style="text-align: center;">☐</td>
                <td><?= get_hallazgo_val($item) ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- BLOQUE 5 -->
            <tr class="bg-subtitulo-bloque"><td colspan="6" style="text-align: left;">5. HIGIENE AMBIENTAL Y SANITARIA (34% del total)</td></tr>
            <?php foreach(['5.1', '5.2', '5.3', '5.4', '5.5'] as $item): $def = $items_def[$item]; $eval = get_eval_val($item); ?>
            <tr>
                <td><strong><?= $item ?></strong> <?= $def['desc'] ?><br><span class="legal-text"><?= $def['norma'] ?></span></td>
                <td style="text-align: center;"><?= $eval === 'A' ? '<b>X</b><br>'.$def['a'] : $def['a'] ?></td>
                <td style="text-align: center;"><?= $eval === 'AR' ? '<b>X</b><br>'.$def['ar'] : $def['ar'] ?></td>
                <td style="text-align: center;"><?= $eval === 'I' ? '<b>X</b><br>0' : '0' ?></td>
                <td style="text-align: center;">☐</td>
                <td><?= get_hallazgo_val($item) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- II. CONCEPTO SANITARIO -->
    <div class="bg-titulo-seccion">II. CONCEPTO SANITARIO</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 25%; text-align: center; vertical-align: middle;">
                <strong>% DE CUMPLIMIENTO:</strong><br>
                <span style="font-size: 13px; font-weight: bold; color: #0d6efd;"><?= $pct_cumplimiento ?>%</span>
            </td>
            <td style="width: 75%;">
                <strong>CONCEPTO SANITARIO:</strong><br>
                <span class="checkbox-sim"><?= $chk_favorable ?></span> FAVORABLE (90 - 100%) &nbsp;&nbsp;&nbsp;&nbsp;
                <span class="checkbox-sim"><?= $chk_requerimientos ?></span> FAVORABLE CON REQUERIMIENTOS (60 - 89.9%) &nbsp;&nbsp;&nbsp;&nbsp;<br>
                <span class="checkbox-sim"><?= $chk_desfavorable ?></span> DESFAVORABLE (&lt; 59.9%)
            </td>
        </tr>
        <tr>
            <td colspan="2" class="legal-text" style="font-size: 7px; padding: 3px;">
                En caso que uno o más de los aspectos a evaluar sea identificado como crítico y calificado como Inaceptable (I), independiente del porcentaje de cumplimiento obtenido, el CONCEPTO SANITARIO a emitir será DESFAVORABLE y se procederá a aplicar la MEDIDA SANITARIA DE SEGURIDAD respectiva.
            </td>
        </tr>
    </table>

    <!-- III. RELACIÓN DE MUESTRAS -->
    <div class="bg-titulo-seccion">III. RELACIÓN DE LAS MUESTRAS TOMADAS EN EL ESTABLECIMIENTO</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 50%;"><strong>NÚMERO TOTAL DE MUESTRAS TOMADAS:</strong> <?= val(['muestras_total'], '0') ?></td>
            <td style="width: 50%;"><strong>NÚMERO DEL ACTA DE TOMA DE MUESTRAS:</strong> <?= val(['muestras_acta'], 'N/A') ?></td>
        </tr>
    </table>

    <!-- IV. REQUERIMIENTOS SANITARIOS -->
    <div class="bg-titulo-seccion">IV. REQUERIMIENTOS SANITARIOS</div>
    <table class="table-bordered">
        <tr>
            <td style="min-height: 35px; vertical-align: top;">
                Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados en la presente acta.<br>
                <?= nl2br(val(['requerimientos_sanitarios'])) ?>
            </td>
        </tr>
    </table>

    <!-- V. APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD -->
    <div class="bg-titulo-seccion">V. APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD</div>
    <table class="table-bordered">
        <tr>
            <td>
                <span class="checkbox-sim"><?= checked_box('medida_sanitaria_aplica', 'Si') ?></span> Si &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('medida_sanitaria_aplica', 'No') ?></span> No &nbsp;&nbsp;&nbsp;&nbsp;
                <strong>Cuál:</strong> <?= val(['medida_sanitaria_cual']) ?>
            </td>
        </tr>
    </table>

    <!-- VI. OBSERVACIONES -->
    <div class="bg-titulo-seccion">VI. OBSERVACIONES</div>
    <table class="table-bordered">
        <tr>
            <td style="vertical-align: top;">
                <strong>Por parte de la autoridad sanitaria:</strong><br>
                <?= nl2br(val(['observaciones_autoridad', 'observaciones'])) ?>
            </td>
        </tr>
        <tr>
            <td style="vertical-align: top;">
                <strong>Por parte del establecimiento:</strong><br>
                <?= nl2br(val(['observaciones_establecimiento'])) ?>
            </td>
        </tr>
    </table>

    <!-- VII. NOTIFICACIÓN Y FIRMAS -->
    <div class="bg-titulo-seccion">VII. NOTIFICACIÓN DEL ACTA</div>
    <div style="font-size: 7.5px; margin-bottom: 3px;">
        Para constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita, hoy <strong><?= date('d') ?></strong> del mes de <strong><?= date('m') ?></strong> del año <strong><?= date('Y') ?></strong> en la Ciudad de <strong>El Carmen de Viboral</strong>. De la presente acta se deja copia en poder del interesado o representante legal.
    </div>

    <table class="table-bordered text-center">
        <tr>
            <td style="width: 50%; font-weight: bold;">POR PARTE DE LOS FUNCIONARIOS QUE REALIZAN LA VISITA</td>
            <td style="width: 50%; font-weight: bold;">POR PARTE DEL ESTABLECIMIENTO</td>
        </tr>
        <tr>
            <!-- FUNCIONARIOS -->
            <td style="height: 85px; vertical-align: bottom; text-align: left; padding: 4px;">
                <div style="position: relative; height: 35px;">
                    <?php $f1 = val(['firma_func1', 'firma_inspector']); if (!empty($f1)): ?>
                        <img src="<?= $f1 ?>" style="max-height: 35px; max-width: 180px; object-fit: contain;">
                    <?php endif; ?>
                </div>
                <div>FIRMA: _____________________________________</div>
                <div>NOMBRE: <?= val(['func1_nombre', 'inspector_nombre']) ?></div>
                <div>CÉDULA: <?= val(['func1_cedula', 'inspector_cedula']) ?></div>
                <div>CARGO: <?= val(['func1_cargo', 'inspector_cargo'], 'Inspector de Sanidad') ?></div>
                <div>INSTITUCIÓN: <?= val(['func1_institucion'], 'Alcaldía de El Carmen de Viboral') ?></div>
            </td>

            <!-- ESTABLECIMIENTO -->
            <td style="height: 85px; vertical-align: bottom; text-align: left; padding: 4px;">
                <div style="position: relative; height: 35px;">
                    <?php $f2 = val(['firma_estab1', 'firma_propietario']); if (!empty($f2)): ?>
                        <img src="<?= $f2 ?>" style="max-height: 35px; max-width: 180px; object-fit: contain;">
                    <?php endif; ?>
                </div>
                <div>FIRMA: _____________________________________</div>
                <div>NOMBRE: <?= val(['estab1_nombre', 'vendedor_nombre', 'propietario']) ?></div>
                <div>CÉDULA: <?= val(['estab1_cedula', 'vendedor_num_doc', 'nit_cedula']) ?></div>
                <div>CARGO: <?= val(['estab1_cargo'], 'Vendedor / Responsable') ?></div>
            </td>
        </tr>
    </table>

</div>

<script>
    window.addEventListener('load', function() {
        setTimeout(function() {
            window.print();
        }, 300);
    });
</script>

</body>
</html>