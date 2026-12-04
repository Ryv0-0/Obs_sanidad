<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: plantilla_acta_039_pdf.php
 * FORMATO: ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO PARA EXPENDIOS DE BEBIDAS ALCOHÓLICAS
 * CÓDIGO INTERNO: FT-GSA-039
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
 * Obtiene el valor sanitizado de una o varias claves con fallback
 */
function val($keys, $default = '') {
    global $data;
    if (!is_array($keys)) $keys = [$keys];
    foreach ($keys as $k) {
        if (isset($data[$k]) && $data[$k] !== '' && $data[$k] !== null) {
            return htmlspecialchars($data[$k], ENT_QUOTES, 'UTF-8');
        }
    }
    return $default;
}

/**
 * Obtiene el valor sin sanitizar
 */
function val_raw($keys, $default = '') {
    global $data;
    if (!is_array($keys)) $keys = [$keys];
    foreach ($keys as $k) {
        if (isset($data[$k]) && $data[$k] !== '' && $data[$k] !== null) {
            return $data[$k];
        }
    }
    return $default;
}

/**
 * Procesa y formatea firmas en formato Data URL (base64) o ruta de imagen
 */
function render_signature($keys) {
    $raw = val_raw($keys);
    if (empty($raw)) return '';
    $raw = trim($raw);
    
    if (strpos($raw, 'data:image') === 0) {
        return $raw;
    }
    
    $clean_b64 = str_replace(["\r", "\n", " "], '', $raw);
    if (preg_match('/^[a-zA-Z0-9\+\/\=]+$/', $clean_b64) && strlen($clean_b64) > 50) {
        return 'data:image/png;base64,' . $clean_b64;
    }
    
    return $raw;
}

/**
 * Retorna casilla marcada ☑ o vacía ☐ comparando texto o arreglos
 */
function checked_box($keys, $value) {
    global $data;
    if (!is_array($keys)) $keys = [$keys];
    $value_clean = mb_strtolower(trim($value));

    foreach ($keys as $key) {
        if (!isset($data[$key])) continue;
        $v = $data[$key];
        
        if (is_array($v)) {
            foreach ($v as $item) {
                if (mb_strtolower(trim($item)) === $value_clean) return '☑';
            }
            continue;
        }
        
        $v_clean = mb_strtolower(trim((string)$v));
        if ($v_clean === '') continue;
        
        if ($v_clean === $value_clean) return '☑';
        
        if (mb_stripos($v_clean, $value_clean) !== false) return '☑';
    }
    return '☐';
}

// DEFINICIÓN OFICIAL DE PUNTAJES, NORMAS Y BLOQUES DEL FORMATO FT-GSA-039
$items_def = [
    // BLOQUE 1: EDIFICACIÓN E INSTALACIONES (10%)
    '1.1' => ['bloque' => 1, 'desc' => 'Localización y diseño.', 'norma' => '(Decreto 1686 de 2012 Art 23. Numerales 1.1, 1.2, 1.3, 2.1, 2.2, 2.3, 2.6, 2.7. Artículos 84 y 85)', 'a' => 2, 'ar' => 1, 'i' => 0, 'critico' => true],
    '1.2' => ['bloque' => 1, 'desc' => 'Condiciones de pisos y paredes.', 'norma' => '(Decreto 1686 de 2012 Art 24. Numerales 1 y 2. Artículos 84 y 85)', 'a' => 2, 'ar' => 1, 'i' => 0, 'critico' => true],
    '1.3' => ['bloque' => 1, 'desc' => 'Techos, iluminación y ventilación.', 'norma' => '(Decreto 1686 de 2012 Art 24. Numerales 3 y 7.1, 7.2, 8.2. Artículos 84 y 85)', 'a' => 2, 'ar' => 1, 'i' => 0, 'critico' => false],
    '1.4' => ['bloque' => 1, 'desc' => 'Instalaciones sanitarias.', 'norma' => '(Decreto 1686 de 2012 Art 23. Numerales 6.1, 6.2, 6.3. Artículos 84 y 85)', 'a' => 4, 'ar' => 2, 'i' => 0, 'critico' => true],

    // BLOQUE 2: PERSONAL MANIPULADOR DE BEBIDAS ALCOHÓLICAS (19%)
    '2.1' => ['bloque' => 2, 'desc' => 'Estado de salud.', 'norma' => '(Decreto 1686 de 2012. Art 26. Art 28 Num 10. Art 84)', 'a' => 7, 'ar' => 3.5, 'i' => 0, 'critico' => true],
    '2.2' => ['bloque' => 2, 'desc' => 'Prácticas higiénicas y dotación.', 'norma' => '(Decreto 1686 de 2012. Art 28 Numerales 1, 2, 3, 4, 5, 6, 7, 8, 9)', 'a' => 7, 'ar' => 3.5, 'i' => 0, 'critico' => true],
    '2.3' => ['bloque' => 2, 'desc' => 'Educación y capacitación.', 'norma' => '(Decreto 1686 de 2012. Art 27)', 'a' => 5, 'ar' => 2.5, 'i' => 0, 'critico' => false],

    // BLOQUE 3: ALMACENAMIENTO Y COMERCIALIZACIÓN (19%)
    '3.1' => ['bloque' => 3, 'desc' => 'Condiciones de equipos y utensilios y Superficies de contacto con las bebidas alcohólicas.', 'norma' => '(Decreto 1686 de 2012. Art 25 Num 1, 2, 8. Art 30 Parágrafo. Resoluciones 683, 4142, 4143/2012; 834, 835/2013)', 'a' => 6, 'ar' => 3, 'i' => 0, 'critico' => true],
    '3.2' => ['bloque' => 3, 'desc' => 'Prevención de la contaminación cruzada.', 'norma' => '(Decreto 1686 de 2012. Art 25 Numeral 1)', 'a' => 6, 'ar' => 3, 'i' => 0, 'critico' => true],
    '3.3' => ['bloque' => 3, 'desc' => 'Condiciones de almacenamiento.', 'norma' => '(Decreto 1686 de 2012. Art 82 Numerales 2, 4, 5, 6, 7 y 8)', 'a' => 7, 'ar' => 3.5, 'i' => 0, 'critico' => true],

    // BLOQUE 4: SANEAMIENTO (38%)
    '4.1' => ['bloque' => 4, 'desc' => 'Suministro y calidad de agua potable.', 'norma' => '(Decreto 1686 de 2012 Art 23. Num 3. Art 86. Res 2115/2007 Art 9. Dec 1575/2007 Art 10 Num 3)', 'a' => 7, 'ar' => 3.5, 'i' => 0, 'critico' => true],
    '4.2' => ['bloque' => 4, 'desc' => 'Residuos líquidos.', 'norma' => '(Decreto 1686 de 2012. Art 23 Numeral 4. Art 86)', 'a' => 6, 'ar' => 3, 'i' => 0, 'critico' => true],
    '4.3' => ['bloque' => 4, 'desc' => 'Residuos sólidos.', 'norma' => '(Decreto 1686 de 2012. Art 23 Num 5. Art 25 Num 7. Art 86)', 'a' => 6, 'ar' => 3, 'i' => 0, 'critico' => true],
    '4.4' => ['bloque' => 4, 'desc' => 'Control integral de plagas.', 'norma' => '(Decreto 1686 de 2012. Art 35 Numeral 3)', 'a' => 9, 'ar' => 4.5, 'i' => 0, 'critico' => true],
    '4.5' => ['bloque' => 4, 'desc' => 'Limpieza y desinfección de áreas, equipos y utensilios.', 'norma' => '(Decreto 1686 de 2012. Art 23 Num 6.4. Art 82 Num 1; Art 35 Num 1)', 'a' => 7, 'ar' => 3.5, 'i' => 0, 'critico' => true],
    '4.6' => ['bloque' => 4, 'desc' => 'Soportes documentales de saneamiento.', 'norma' => '(Decreto 1686 de 2012. Art 35; Art 86)', 'a' => 3, 'ar' => 1.5, 'i' => 0, 'critico' => true],

    // BLOQUE 5: VERIFICACIÓN SOBRE EL PRODUCTO (14%)
    '5.1' => ['bloque' => 5, 'desc' => 'Procedencia de bebidas alcohólicas.', 'norma' => '(Decreto 1686 de 2012. Art 46, 47. Art 82 Numeral 3)', 'a' => 9, 'ar' => 4.5, 'i' => 0, 'critico' => true],
    '5.2' => ['bloque' => 5, 'desc' => 'Leyendas obligatorias.', 'norma' => '(Decreto 1686 de 2012 Art 50)', 'a' => 5, 'ar' => 2.5, 'i' => 0, 'critico' => true]
];

/**
 * Obtiene la calificación del ítem
 */
function get_eval_val($item_code) {
    global $data, $items_def;
    $v = null;
    $alt_key = 'eval_' . str_replace('.', '_', $item_code);
    
    if (isset($data['item'][$item_code])) $v = $data['item'][$item_code];
    elseif (isset($data['evaluacion'][$item_code])) $v = $data['evaluacion'][$item_code];
    elseif (isset($data[$alt_key])) $v = $data[$alt_key];
    elseif (isset($data[$item_code])) $v = $data[$item_code];

    if ($v === null) return 'A';

    $v_str = strtoupper(trim((string)$v));

    if (in_array($v_str, ['A', 'AR', 'I', 'NA'])) {
        return $v_str;
    }

    if (isset($items_def[$item_code])) {
        $def = $items_def[$item_code];
        $num_v = (float)$v_str;
        if ($v_str === 'NA') return 'NA';
        if ($num_v >= (float)$def['a']) return 'A';
        if ($num_v >= (float)$def['ar']) return 'AR';
        return 'I';
    }

    return 'A';
}

/**
 * Obtiene las observaciones/hallazgos registrados para el ítem
 */
function get_hallazgo_val($item_code) {
    global $data;
    $alt_key1 = 'hallazgos_' . str_replace('.', '_', $item_code);
    $alt_key2 = 'obs_' . str_replace('.', '_', $item_code);
    if (isset($data['hallazgos'][$item_code])) return nl2br(htmlspecialchars($data['hallazgos'][$item_code]));
    if (isset($data['observaciones_items'][$item_code])) return nl2br(htmlspecialchars($data['observaciones_items'][$item_code]));
    if (isset($data[$alt_key1])) return nl2br(htmlspecialchars($data[$alt_key1]));
    if (isset($data[$alt_key2])) return nl2br(htmlspecialchars($data[$alt_key2]));
    return '';
}

// CÁLCULO DE CUMPLIMIENTO Y VERIFICACIÓN DE ASPECTOS CRÍTICOS
$total_puntos = 0;
$tiene_critico_inaceptable = false;

foreach ($items_def as $code => $item) {
    $e = get_eval_val($code);
    if ($e === 'A' || $e === 'NA') {
        $total_puntos += $item['a'];
    } elseif ($e === 'AR') {
        $total_puntos += $item['ar'];
    }

    if ($e === 'I' && $item['critico']) {
        $tiene_critico_inaceptable = true;
    }
}

$pct_cumplimiento = number_format($total_puntos, 1);
if (isset($data['porcentaje_total']) && $data['porcentaje_total'] !== '') {
    $pct_cumplimiento = rtrim(trim($data['porcentaje_total']), '%');
} elseif (isset($data['porcentaje_cumplimiento']) && $data['porcentaje_cumplimiento'] !== '') {
    $pct_cumplimiento = rtrim(trim($data['porcentaje_cumplimiento']), '%');
} elseif (isset($data['puntaje_total']) && $data['puntaje_total'] !== '') {
    $pct_cumplimiento = rtrim(trim($data['puntaje_total']), '%');
}

if (!empty($data['aspecto_critico_inaceptable']) || !empty($data['critico_inaceptable'])) {
    $tiene_critico_inaceptable = true;
}

// EVALUACIÓN DEL CONCEPTO SANITARIO
$pct_num = (float)$pct_cumplimiento;

if (isset($data['concepto_sanitario']) && $data['concepto_sanitario'] !== '') {
    $concepto_calc = strtoupper(trim($data['concepto_sanitario']));
} else {
    if ($tiene_critico_inaceptable) {
        $concepto_calc = 'DESFAVORABLE';
    } else {
        if ($pct_num >= 90.0) {
            $concepto_calc = 'FAVORABLE';
        } elseif ($pct_num >= 60.0) {
            $concepto_calc = 'PENDIENTE';
        } else {
            $concepto_calc = 'DESFAVORABLE';
        }
    }
}

$chk_favorable   = ($concepto_calc === 'FAVORABLE') ? '☑' : '☐';
$chk_pendiente   = ($concepto_calc === 'PENDIENTE') ? '☑' : '☐';
$chk_desfavorable = ($concepto_calc === 'DESFAVORABLE') ? '☑' : '☐';

// CONCEPTO SANITARIO ANTERIOR
$ult_pct_raw = val(['pct_ultima_inspeccion', 'ultima_inspeccion_pct']);
$ult_pct_clean = rtrim(trim($ult_pct_raw), '%');

$ult_concepto_val = strtoupper(trim(val(['concepto_anterior', 'ultima_inspeccion_concepto'])));

if ($ult_concepto_val === '' && $ult_pct_clean !== '') {
    $ult_pct_num = (float)$ult_pct_clean;
    if ($ult_pct_num >= 90.0) {
        $ult_concepto_val = 'FAVORABLE';
    } elseif ($ult_pct_num >= 60.0) {
        $ult_concepto_val = 'PENDIENTE';
    } else {
        $ult_concepto_val = 'DESFAVORABLE';
    }
}

$chk_ult_fav  = (strpos($ult_concepto_val, 'FAVORABLE') !== false) ? '☑' : '☐';
$chk_ult_pend = (strpos($ult_concepto_val, 'PENDIENTE') !== false || strpos($ult_concepto_val, 'REQ') !== false) ? '☑' : '☐';
$chk_ult_des  = (strpos($ult_concepto_val, 'DESFAVORABLE') !== false) ? '☑' : '☐';

// FIRMAS
$firma_inspector_src = render_signature(['firma_inspector', 'inputFirmaInspector', 'firma_funcionario']);
$firma_ciudadano_src = render_signature(['firma_ciudadano', 'inputFirmaCiudadano', 'firma_atendiente', 'firma_establecimiento']);
$foto_evidencia_src  = render_signature(['foto_evidencia_b64', 'foto_evidencia']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FT-GSA-039 - Acta de Inspección Expendios de Bebidas Alcohólicas</title>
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
        .text-center { text-align: center; }
        .signature-box {
            height: 45px;
            width: 100%;
            text-align: center;
            margin-bottom: 2px;
        }
        .signature-box img {
            max-height: 45px;
            max-width: 200px;
            object-fit: contain;
            display: inline-block;
        }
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
                    <img src="../assets/img/logo_izq.jpg" class="logo-img" alt="Logo Izq" onerror="this.src='../img/logo_izq.jpg'">
                </td>
                <td style="width: 60%; text-align: center; border: none !important;">
                    <div style="font-size: 9px; font-weight: bold;">ENTIDAD TERRITORIAL DE SALUD</div>
                    <div style="font-size: 8.5px; font-weight: bold; text-transform: uppercase;">
                        ACTA DE INSPECCIÓN SANITARIA CON ENFOQUE DE RIESGO PARA EXPENDIOS DE BEBIDAS ALCOHÓLICAS
                    </div>
                </td>
                <td style="width: 20%; text-align: center; border: none !important; padding: 4px;">
                    <div style="font-size: 8px; font-weight: bold; border: 1px solid #000; padding: 1px; background: #eee;">FT-GSA-039</div>
                    <img src="../assets/img/logo_der.jpg" class="logo-img" alt="Logo Der" onerror="this.src='../img/logo_der.jpg'">
                </td>
            </tr>
        </table>
    </div>

    <!-- DATOS INICIALES -->
    <table class="table-bordered">
        <tr>
            <td style="width: 30%;"><strong>CIUDAD:</strong> <?= val(['ciudad'], 'El Carmen de Viboral') ?></td>
            <td style="width: 40%;"><strong>FECHA:</strong> <?= val(['fecha_visita', 'fecha']) ?> <span class="legal-text">(día / mes / año)</span></td>
            <td style="width: 30%;"><strong>ACTA N°:</strong> <?= val(['acta_numero', 'numero_acta', 'num_acta']) ?></td>
        </tr>
        <tr>
            <td colspan="3"><strong>ENTIDAD TERRITORIAL DE SALUD:</strong> <?= val(['entidad_territorial'], 'Dirección Local de Salud - Alcaldía de El Carmen de Viboral') ?></td>
        </tr>
    </table>

    <!-- I. IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
    <div class="bg-subtitulo-bloque">I. IDENTIFICACIÓN DEL ESTABLECIMIENTO</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 50%;"><strong>*RAZÓN SOCIAL:</strong> <?= val(['razon_social', 'nombre_establecimiento']) ?></td>
            <td style="width: 50%;"><strong>*CÉDULA / NIT:</strong> <?= val(['cedula_nit', 'nit_cedula', 'nit', 'cedula']) ?></td>
        </tr>
        <tr>
            <td><strong>*NÚMERO DE INSCRIPCIÓN:</strong> <?= val(['numero_inscripcion', 'num_inscripcion']) ?></td>
            <td><strong>*NOMBRE COMERCIAL:</strong> <?= val(['nombre_comercial', 'razon_social']) ?></td>
        </tr>
        <tr>
            <td><strong>*DIRECCIÓN:</strong> <?= val(['direccion', 'direccion_establecimiento']) ?></td>
            <td><strong>MATRÍCULA MERCANTIL:</strong> <?= val(['matricula_mercantil', 'num_matricula']) ?></td>
        </tr>
        <tr>
            <td><strong>*DEPARTAMENTO:</strong> <?= val(['departamento', 'depto'], 'Antioquia') ?></td>
            <td><strong>*MUNICIPIO:</strong> <?= val(['municipio', 'muni'], 'El Carmen de Viboral') ?></td>
        </tr>
        <tr>
            <td colspan="2">
                <strong>UBICACIÓN:</strong> &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Barrio') ?></span> Barrio &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Vereda') ?></span> Vereda &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Comuna') ?></span> Comuna &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Localidad') ?></span> Localidad &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Sector') ?></span> Sector &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Corregimiento') ?></span> Corregimiento &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Caserío') ?></span> Caserío &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'UPZ') ?></span> UPZ &nbsp;
                <span class="checkbox-sim"><?= checked_box(['tipo_ubicacion', 'ubicacion'], 'Otro') ?></span> Otro &nbsp;
                <strong>Cuál:</strong> <?= val(['tipo_ubicacion_cual', 'ubicacion_cual']) ?>
            </td>
        </tr>
        <tr>
            <td><strong>TELÉFONOS:</strong> <?= val(['telefono', 'telefonos', 'celular']) ?></td>
            <td><strong>CORREO ELECTRÓNICO:</strong> <?= val(['correo', 'email', 'correo_electronico']) ?></td>
        </tr>
        <tr>
            <td colspan="2"><strong>HORARIO Y DÍAS DE FUNCIONAMIENTO:</strong> <?= val(['horarios_funcionamiento', 'horario']) ?></td>
        </tr>
        <tr>
            <td>
                <strong>NOMBRE DEL PROPIETARIO:</strong> <?= val(['nombre_propietario', 'propietario']) ?><br>
                <strong>DOC. ID:</strong> <?= val(['doc_propietario_tipo']) ?> <?= val(['doc_propietario_numero']) ?>
            </td>
            <td>
                <strong>NOMBRE DEL REPRESENTANTE LEGAL:</strong> <?= val(['representante_legal', 'rep_legal']) ?><br>
                <strong>DOC. ID:</strong> <?= val(['doc_rep_tipo']) ?> <?= val(['doc_rep_numero']) ?>
            </td>
        </tr>
        <tr>
            <td>
                <strong>DIRECCIÓN DE NOTIFICACIÓN:</strong> <?= val(['direccion_notificacion']) ?><br>
                <strong>DPTO/MUN:</strong> <?= val(['depto_notificacion'], 'Antioquia') ?> / <?= val(['mun_notificacion'], 'El Carmen de Viboral') ?>
            </td>
            <td>
                <strong>N° TRABAJADORES:</strong> <?= val(['numero_trabajadores', 'num_trabajadores']) ?><br>
                <strong>COORDENADAS GPS:</strong> <?= val(['coordenadas_gps', 'coordenadas']) ?>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <strong>CONCEPTO SANITARIO ÚLTIMA VISITA:</strong> &nbsp;
                <span class="checkbox-sim"><?= $chk_ult_fav ?></span> Favorable &nbsp;
                <span class="checkbox-sim"><?= $chk_ult_pend ?></span> Pendiente &nbsp;
                <span class="checkbox-sim"><?= $chk_ult_des ?></span> Desfavorable &nbsp;|
                <strong>FECHA:</strong> <?= val(['fecha_ultima_inspeccion']) ?> &nbsp;|
                <strong>% CUMPLIMIENTO:</strong> <?= val(['pct_ultima_inspeccion']) ?>
            </td>
        </tr>
    </table>

    <!-- MOTIVO DE LA VISITA -->
    <div class="bg-subtitulo-bloque">MOTIVO DE LA VISITA</div>
    <table class="table-bordered">
        <tr>
            <td>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'PROGRAMACIÓN') ?></span> Programación &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'SOLICITUD DEL INTERESADO') ?></span> Solicitud del Interesado &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS') ?></span> PQRS &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'SOLICITUD OFICIAL') ?></span> Solicitud Oficial &nbsp;&nbsp;<br>
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'EVENTO DE INTERÉS EN SALUD PÚBLICA') ?></span> Evento de Interés en Salud Pública &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'SOLICITUD DE PRÁCTICA DE PRUEBAS / PROCESOS SANCIONATORIOS') ?></span> Práctica de Pruebas &nbsp;&nbsp;
                <span class="checkbox-sim"><?= checked_box('motivo_visita', 'OTRO') ?></span> Otro &nbsp;
                <strong>Especifique:</strong> <?= val('motivo_visita_cual') ?>
            </td>
        </tr>
    </table>

    <!-- EVALUACIÓN SANITARIA -->
    <div class="bg-titulo-seccion">EVALUACIÓN SANITARIA Y HALLAZGOS</div>
    <table class="table-bordered">
        <thead>
            <tr style="background-color: #eee;">
                <th style="width: 40%;">ASPECTO A EVALUAR</th>
                <th style="width: 5%; text-align: center;">EVAL</th>
                <th style="width: 5%; text-align: center;">CRÍT.</th>
                <th style="width: 50%;">HALLAZGOS</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $bloque_actual = 0;
            $nombres_bloques = [
                1 => '1. EDIFICACIÓN E INSTALACIONES (Puntaje Máximo: 10 pts - 10%)',
                2 => '2. PERSONAL MANIPULADOR DE BEBIDAS ALCOHÓLICAS (Puntaje Máximo: 19 pts - 19%)',
                3 => '3. ALMACENAMIENTO Y COMERCIALIZACIÓN (Puntaje Máximo: 19 pts - 19%)',
                4 => '4. SANEAMIENTO (Puntaje Máximo: 38 pts - 38%)',
                5 => '5. VERIFICACIÓN SOBRE EL PRODUCTO (Puntaje Máximo: 14 pts - 14%)'
            ];

            foreach ($items_def as $code => $item): 
                if ($item['bloque'] !== $bloque_actual):
                    $bloque_actual = $item['bloque'];
            ?>
                <tr>
                    <td colspan="4" class="bg-subtitulo-bloque"><?= $nombres_bloques[$bloque_actual] ?></td>
                </tr>
            <?php endif; 
                $eval_val = get_eval_val($code);
                $hallazgo = get_hallazgo_val($code);
            ?>
                <tr>
                    <td>
                        <strong><?= $code ?> <?= htmlspecialchars($item['desc']) ?></strong><br>
                        <span class="legal-text"><?= htmlspecialchars($item['norma']) ?></span>
                    </td>
                    <td class="text-center"><strong><?= $eval_val ?></strong></td>
                    <td class="text-center"><?= $item['critico'] ? 'C' : '-' ?></td>
                    <td><?= $hallazgo ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- II. CONCEPTO SANITARIO Y CALIFICACIÓN GLOBAL -->
    <div class="bg-subtitulo-bloque">II. CONCEPTO SANITARIO Y CALIFICACIÓN GLOBAL</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 50%; text-align: center;">
                <strong>PORCENTAJE DE CUMPLIMIENTO TOTAL:</strong><br>
                <span style="font-size: 14px; font-weight: bold; color: #143B6E;"><?= $pct_cumplimiento ?>%</span>
            </td>
            <td style="width: 50%; text-align: center;">
                <strong>CONCEPTO SANITARIO EMITIDO:</strong><br>
                <span class="checkbox-sim"><?= $chk_favorable ?></span> <strong>FAVORABLE</strong> &nbsp;&nbsp;
                <span class="checkbox-sim"><?= $chk_pendiente ?></span> <strong>PENDIENTE</strong> &nbsp;&nbsp;
                <span class="checkbox-sim"><?= $chk_desfavorable ?></span> <strong>DESFAVORABLE</strong>
            </td>
        </tr>
    </table>

    <!-- III. RELACIÓN DE LAS MUESTRAS TOMADAS EN EL ESTABLECIMIENTO -->
    <div class="bg-subtitulo-bloque">III. RELACIÓN DE LAS MUESTRAS TOMADAS EN EL ESTABLECIMIENTO</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 50%;">
                <strong>NÚMERO TOTAL DE MUESTRAS TOMADAS:</strong> <?= val(['total_muestras_tomadas', 'muestras_tomadas', 'num_muestras'], '0') ?>
            </td>
            <td style="width: 50%;">
                <strong>NÚMERO DEL ACTA DE TOMA DE MUESTRAS:</strong> <?= val(['num_acta_muestras', 'acta_muestras'], 'N/A') ?>
            </td>
        </tr>
    </table>

    <!-- IV, V, VI. REQUERIMIENTOS Y OBSERVACIONES -->
    <div class="bg-subtitulo-bloque">IV, V, VI. REQUERIMIENTOS, MEDIDAS Y OBSERVACIONES</div>
    <table class="table-bordered">
        <tr>
            <td>
                <strong>IV. REQUERIMIENTOS SANITARIOS:</strong><br>
                <?= nl2br(val('requerimientos_sanitarios', 'Sin observaciones')) ?>
            </td>
        </tr>
        <tr>
            <td>
                <strong>V. APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD:</strong> <?= val('medida_seguridad_aplica', 'NO') ?><br>
                <strong>Cuál:</strong> <?= val('medida_seguridad_cual', 'N/A') ?>
            </td>
        </tr>
        <tr>
            <td>
                <strong>VI. OBSERVACIONES DE LA AUTORIDAD SANITARIA:</strong><br>
                <?= nl2br(val('obs_autoridad', 'Ninguna')) ?>
            </td>
        </tr>
        <tr>
            <td>
                <strong>OBSERVACIONES POR PARTE DEL ESTABLECIMIENTO / ATENDIENTE:</strong><br>
                <?= nl2br(val('obs_establecimiento', 'Ninguna')) ?>
            </td>
        </tr>
    </table>

    <!-- VII. NOTIFICACIÓN DEL ACTA Y FIRMAS -->
    <div class="bg-subtitulo-bloque">VII. NOTIFICACIÓN DEL ACTA Y FIRMAS</div>
    <table class="table-bordered">
        <tr>
            <td style="width: 50%; vertical-align: top;">
                <div style="font-weight: bold; text-align: center; margin-bottom: 4px;">POR PARTE DE LOS FUNCIONARIOS QUE REALIZAN LA VISITA</div>
                <div class="signature-box">
                    <?php if ($firma_inspector_src): ?>
                        <img src="<?= $firma_inspector_src ?>" alt="Firma Inspector">
                    <?php endif; ?>
                </div>
                <strong>NOMBRE:</strong> <?= val(['inspector_nombre', 'nombre_inspector', 'funcionario_nombre']) ?><br>
                <strong>CÉDULA:</strong> <?= val(['inspector_cedula', 'cedula_inspector', 'funcionario_cedula']) ?><br>
                <strong>CARGO:</strong> <?= val(['inspector_cargo', 'cargo_inspector'], 'Técnico de Área de Salud') ?><br>
                <strong>INSTITUCIÓN:</strong> <?= val(['inspector_institucion', 'institucion_inspector'], 'Dirección Local de Salud - El Carmen de Viboral') ?>
            </td>
            <td style="width: 50%; vertical-align: top;">
                <div style="font-weight: bold; text-align: center; margin-bottom: 4px;">POR PARTE DEL ESTABLECIMIENTO</div>
                <div class="signature-box">
                    <?php if ($firma_ciudadano_src): ?>
                        <img src="<?= $firma_ciudadano_src ?>" alt="Firma Atendiente">
                    <?php endif; ?>
                </div>
                <strong>NOMBRE:</strong> <?= val(['ciudadano_nombre', 'nombre_ciudadano', 'atendiente_nombre']) ?><br>
                <strong>CÉDULA:</strong> <?= val(['ciudadano_cedula', 'cedula_ciudadano', 'atendiente_cedula']) ?><br>
                <strong>CARGO / CALIDAD:</strong> <?= val(['ciudadano_cargo', 'cargo_ciudadano', 'atendiente_cargo']) ?>
            </td>
        </tr>
    </table>

    <!-- EVIDENCIA FOTOGRÁFICA (SI EXISTE) -->
    <?php if ($foto_evidencia_src): ?>
        <div class="bg-subtitulo-bloque">EVIDENCIA FOTOGRÁFICA DE LA INSPECCIÓN</div>
        <table class="table-bordered">
            <tr>
                <td style="text-align: center; padding: 10px;">
                    <img src="<?= $foto_evidencia_src ?>" alt="Evidencia Fotográfica" style="max-height: 250px; max-width: 100%; object-fit: contain;">
                </td>
            </tr>
        </table>
    <?php endif; ?>

</div>

</body>
</html>