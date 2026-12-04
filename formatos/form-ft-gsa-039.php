<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-039.php
 * FORMATO: FT-GSA-039 - ACTA DE INSPECCIÓN SANITARIA PARA EXPENDIOS DE BEBIDAS ALCOHÓLICAS
 */

require_once '../config.php'; 

$pdo = getDBConnection();

$registro_data = null;
$id_edicion = $_GET['id'] ?? null;
$row = null;

if ($id_edicion) {
    $stmt = $pdo->prepare("SELECT * FROM actas_inspeccion WHERE id = :id");
    $stmt->execute([':id' => $id_edicion]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $registro_data = json_decode($row['datos_json'], true);
    }
}

$siguiente_acta = 1;
try {
    $stmt = $pdo->query("SELECT MAX(CAST(acta_numero AS UNSIGNED)) AS ultimo_acta FROM actas_ft_gsa_039");
    $resultado = $stmt->fetch();
    if ($resultado && !is_null($resultado['ultimo_acta'])) {
        $siguiente_acta = intval($resultado['ultimo_acta']) + 1;
    }
} catch (PDOException $e) {
    $siguiente_acta = 1;
}

$acta_numero_val = $registro_data['acta_numero'] ?? str_pad($siguiente_acta, 4, "0", STR_PAD_LEFT);
$dia_actual = date('d');
$meses_arr = array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre");
$mes_actual = $meses_arr[date('n') - 1];
$anio_actual = date('Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FT-GSA-039 - Observatorio de Sanidad Municipal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css">
    <style>
        body { background-color: #F1F5F9; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; color: #1E293B; }
        .form-card-custom { background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 4px 20px rgba(20, 59, 110, 0.08); }
        .form-header-custom { background-color: #143B6E; color: #ffffff; border-radius: 16px 16px 0 0; padding: 20px 25px; }
        .section-title { color: #143B6E; font-weight: 700; font-size: 1.15rem; border-bottom: 2px solid #E2E8F0; padding-bottom: 8px; margin-top: 30px; margin-bottom: 20px; }
        .block-title { background-color: #143B6E; color: #ffffff; font-weight: 700; padding: 10px 15px; border-radius: 8px; margin-top: 25px; margin-bottom: 10px; font-size: 0.95rem; text-transform: uppercase; }
        .form-label { font-weight: 600; color: #143B6E; font-size: 0.9rem; }
        .form-control, .form-select { background-color: #F8FAFC !important; border: 1.5px solid #CBD5E1 !important; border-radius: 10px !important; padding: 10px 14px; color: #1E293B !important; }
        .form-control:focus, .form-select:focus { background-color: #ffffff !important; border-color: #143B6E !important; box-shadow: 0 0 0 3px rgba(20, 59, 110, 0.15) !important; }
        .table-custom th { background-color: #E2E8F0 !important; color: #143B6E !important; font-weight: 700; text-align: center; vertical-align: middle; font-size: 0.78rem; border: 1px solid #CBD5E1; }
        .table-custom td { font-size: 0.82rem; vertical-align: middle; border: 1px solid #CBD5E1; padding: 8px; }
        .summary-box { background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; padding: 15px; margin-top: 15px; }
        .legal-text { font-size: 0.72rem; color: #475569; font-style: italic; margin-top: 4px; display: block; }
        .badge-critico { background-color: #DC2626; color: #FFFFFF; font-weight: bold; padding: 3px 6px; border-radius: 4px; font-size: 0.7rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            
            <div class="mb-3">
                <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold">
                    <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
                </a>
            </div>

            <div class="card form-card-custom">
                <div class="form-header-custom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h4 class="m-0 fw-bold"><i class="fa-solid fa-wine-bottle me-2"></i>FT-GSA-039: Acta de Inspección Sanitaria con Enfoque de Riesgo</h4>
                        <p class="m-0 small text-light opacity-75">Expendios de Bebidas Alcohólicas (Decreto 1686 de 2012)</p>
                    </div>
                    <span class="badge bg-light text-dark px-3 py-2 fw-bold" style="color: #143B6E !important;">Alcaldía de El Carmen de Viboral</span>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="../plantillas/plantilla_acta_039_pdf.php" method="POST" id="formInspeccionAlcoholicas" target="_blank">
                        <!-- CAMPOS OCULTOS -->
                        <input type="hidden" name="formato" value="ft-gsa-039">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

                        <!-- DATOS BÁSICOS -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label for="ciudad" class="form-label">CIUDAD *</label>
                                <input type="text" class="form-control" id="ciudad" name="ciudad" value="El Carmen de Viboral" required>
                            </div>
                            <div class="col-md-4">
                                <label for="fecha_visita" class="form-label">FECHA *</label>
                                <input type="date" class="form-control" id="fecha_visita" name="fecha_visita" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="acta_numero" class="form-label">ACTA N° *</label>
                                <input type="text" class="form-control bg-light fw-bold text-primary" id="acta_numero" name="acta_numero" value="<?php echo $acta_numero_val; ?>" readonly>
                            </div>
                            <div class="col-12">
                                <label for="entidad_territorial" class="form-label">ENTIDAD TERRITORIAL DE SALUD *</label>
                                <input type="text" class="form-control" id="entidad_territorial" name="entidad_territorial" value="Dirección Local de Salud - Alcaldía de El Carmen de Viboral" required>
                            </div>
                        </div>

                        <!-- I. IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
                        <h5 class="section-title"><i class="fa-solid fa-store me-2"></i>I. IDENTIFICACIÓN DEL ESTABLECIMIENTO</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">RAZÓN SOCIAL *</label>
                                <input type="text" class="form-control" name="razon_social" id="razon_social" required placeholder="Nombre o Razón Social">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE COMERCIAL *</label>
                                <input type="text" class="form-control" name="nombre_comercial" required placeholder="Nombre comercial del establecimiento">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CÉDULA / NIT *</label>
                                <input type="text" class="form-control" name="cedula_nit" required placeholder="Número de identificación">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NÚMERO DE INSCRIPCIÓN *</label>
                                <input type="text" class="form-control" name="numero_inscripcion" placeholder="Nro de inscripción">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">MATRÍCULA MERCANTIL</label>
                                <input type="text" class="form-control" name="matricula_mercantil" placeholder="Matrícula mercantil">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">DIRECCIÓN *</label>
                                <input type="text" class="form-control" name="direccion" required placeholder="Dirección exacta">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">DEPARTAMENTO *</label>
                                <input type="text" class="form-control" name="departamento" value="Antioquia" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">MUNICIPIO *</label>
                                <input type="text" class="form-control" name="municipio" value="El Carmen de Viboral" required>
                            </div>

                            <!-- UBICACIÓN DETALLADA -->
                            <div class="col-12">
                                <label class="form-label">TIPO DE UBICACIÓN</label>
                                <div class="d-flex flex-wrap gap-3 align-items-center bg-light p-3 rounded border">
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="Barrio" id="ub_barrio"><label class="form-check-label" for="ub_barrio">Barrio</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="Vereda" id="ub_vereda"><label class="form-check-label" for="ub_vereda">Vereda</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="Comuna" id="ub_comuna"><label class="form-check-label" for="ub_comuna">Comuna</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="Localidad" id="ub_localidad"><label class="form-check-label" for="ub_localidad">Localidad</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="Sector" id="ub_sector"><label class="form-check-label" for="ub_sector">Sector</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="Corregimiento" id="ub_corregimiento"><label class="form-check-label" for="ub_corregimiento">Corregimiento</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="Caserío" id="ub_caserio"><label class="form-check-label" for="ub_caserio">Caserío</label></div>
                                    <div class="form-check"><input class="form-check-input" type="radio" name="tipo_ubicacion" value="UPZ" id="ub_upz"><label class="form-check-label" for="ub_upz">UPZ</label></div>
                                    <div class="form-check d-flex align-items-center gap-2 flex-grow-1">
                                        <input class="form-check-input mt-0" type="radio" name="tipo_ubicacion" value="Otro" id="ub_otro">
                                        <label class="form-check-label text-nowrap" for="ub_otro">Otro</label>
                                        <input type="text" class="form-control form-control-sm" name="tipo_ubicacion_cual" placeholder="Cuál:">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">TELÉFONOS / FAX</label>
                                <input type="text" class="form-control" name="telefono" placeholder="Teléfono de contacto">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CORREO ELECTRÓNICO</label>
                                <input type="email" class="form-control" name="correo" placeholder="correo@dominio.com">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">HORARIO Y DÍAS DE FUNCIONAMIENTO *</label>
                                <input type="text" class="form-control" name="horarios_funcionamiento" placeholder="Ej. Lunes a Sábado 2:00 PM - 12:00 AM" required>
                            </div>

                            <!-- PROPIETARIO Y REPRESENTANTE -->
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE DEL PROPIETARIO</label>
                                <input type="text" class="form-control mb-2" name="nombre_propietario" placeholder="Nombre completo del propietario">
                                <div class="d-flex gap-2 align-items-center">
                                    <select class="form-select form-select-sm" name="doc_propietario_tipo" style="width: 100px;">
                                        <option value="CC">CC</option>
                                        <option value="CE">CE</option>
                                        <option value="NIT">NIT</option>
                                    </select>
                                    <input type="text" class="form-control form-control-sm" name="doc_propietario_numero" placeholder="Número de documento">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE DEL REPRESENTANTE LEGAL *</label>
                                <input type="text" class="form-control mb-2" name="representante_legal" required placeholder="Nombre completo del representante legal">
                                <div class="d-flex gap-2 align-items-center">
                                    <select class="form-select form-select-sm" name="doc_rep_tipo" style="width: 100px;">
                                        <option value="CC">CC</option>
                                        <option value="CE">CE</option>
                                        <option value="NIT">NIT</option>
                                    </select>
                                    <input type="text" class="form-control form-control-sm" name="doc_rep_numero" required placeholder="Número de documento">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">DIRECCIÓN DE NOTIFICACIÓN *</label>
                                <input type="text" class="form-control" name="direccion_notificacion" required placeholder="Dirección de notificación">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">DPTO. NOTIFICACIÓN</label>
                                <input type="text" class="form-control" name="depto_notificacion" value="Antioquia">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">MUN. NOTIFICACIÓN</label>
                                <input type="text" class="form-control" name="mun_notificacion" value="El Carmen de Viboral">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">NÚMERO DE TRABAJADORES</label>
                                <input type="number" class="form-control" name="numero_trabajadores" placeholder="Ej. 3">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">COORDENADAS GPS</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="coordenadas" name="coordenadas_gps" placeholder="Lat, Long" readonly>
                                    <button type="button" class="btn btn-outline-primary" id="btn-capturar-ubicacion-039"><i class="fa-solid fa-location-crosshairs"></i></button>
                                </div>
                                <span id="gps-status-039" class="small text-muted d-block mt-1"></span>
                            </div>
                        </div>

                        <!-- CONCEPTO DE ÚLTIMA VISITA SANITARIA -->
                        <div class="card bg-light border p-3 my-3">
                            <h6 class="fw-bold text-primary mb-2" style="font-size: 0.88rem;">CONCEPTO SANITARIO DE LA ÚLTIMA VISITA SANITARIA</h6>
                            <div class="row g-3 align-items-center">
                                <div class="col-md-4">
                                    <div class="d-flex gap-3">
                                        <div class="form-check"><input class="form-check-input" type="radio" name="concepto_anterior" value="FAVORABLE" id="conc_prev_fav"><label class="form-check-label" for="conc_prev_fav">Favorable</label></div>
                                        <div class="form-check"><input class="form-check-input" type="radio" name="concepto_anterior" value="PENDIENTE" id="conc_prev_pend"><label class="form-check-label" for="conc_prev_pend">Pendiente</label></div>
                                        <div class="form-check"><input class="form-check-input" type="radio" name="concepto_anterior" value="DESFAVORABLE" id="conc_prev_desf"><label class="form-check-label" for="conc_prev_desf">Desfavorable</label></div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small mb-1">FECHA ÚLTIMA INSPECCIÓN</label>
                                    <input type="date" class="form-control form-control-sm" name="fecha_ultima_inspeccion">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small mb-1">% CUMPLIMIENTO ÚLTIMA INSPECCIÓN</label>
                                    <input type="number" step="0.1" class="form-control form-control-sm" name="pct_ultima_inspeccion" placeholder="Ej. 95.0%">
                                </div>
                            </div>
                        </div>

                        <!-- MOTIVO DE LA VISITA -->
                        <h5 class="section-title"><i class="fa-solid fa-clipboard-question me-2"></i>*MOTIVO DE LA VISITA</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <div class="bg-light p-3 rounded border">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="PROGRAMACIÓN" id="motivo_programacion">
                                                <label class="form-check-label" for="motivo_programacion">PROGRAMACIÓN</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="SOLICITUD DEL INTERESADO" id="motivo_solicitud">
                                                <label class="form-check-label" for="motivo_solicitud">SOLICITUD DEL INTERESADO</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS" id="motivo_pqrs">
                                                <label class="form-check-label" for="motivo_pqrs">PETICIONES, QUEJAS Y RECLAMOS (PQR)</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="SOLICITUD OFICIAL" id="motivo_oficial">
                                                <label class="form-check-label" for="motivo_oficial">SOLICITUD OFICIAL</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="EVENTO DE INTERÉS EN SALUD PÚBLICA" id="motivo_interes_salud">
                                                <label class="form-check-label" for="motivo_interes_salud">EVENTO DE INTERÉS EN SALUD PÚBLICA</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="SOLICITUD DE PRÁCTICA DE PRUEBAS / PROCESOS SANCIONATORIOS" id="motivo_pruebas">
                                                <label class="form-check-label" for="motivo_pruebas">PRÁCTICA DE PRUEBAS / SANCIONATORIO</label>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="OTRO" id="motivo_otro">
                                                    <label class="form-check-label" for="motivo_otro">OTRO</label>
                                                </div>
                                                <input type="text" class="form-control form-control-sm flex-grow-1" name="motivo_visita_cual" placeholder="Especifique:">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- EVALUACIÓN DE BLOQUES Y HALLAZGOS -->
                        <h5 class="section-title"><i class="fa-solid fa-list-check me-2"></i>EVALUACIÓN SANITARIA Y HALLAZGOS</h5>
                        <p class="text-muted small">
                            Calificaciones: <strong>A</strong> = Aceptable, <strong>AR</strong> = Aceptable con Requerimiento, <strong>I</strong> = Inaceptable, <strong>NA</strong> = No Aplica.<br>
                            Los aspectos señalados con la letra <span class="badge-critico">C</span> son <strong>CRÍTICOS</strong>: si se califican como Inaceptable (I), el concepto sanitario será automáticamente <strong>DESFAVORABLE</strong>.
                        </p>

                        <!-- BLOQUE 1 -->
                        <div class="block-title">1. EDIFICACIÓN E INSTALACIONES (Puntaje Máximo: 10 pts - 10%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">ASPECTO A EVALUAR</th>
                                       <th style="width: 5%;">A</th>
                                       <th style="width: 5%;">AR</th>
                                       <th style="width: 5%;">I</th>
                                       <th style="width: 5%;">NA</th>
                                       <th style="width: 5%;">CRÍT.</th>
                                       <th style="width: 40%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.1 Localización y diseño.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 23. Num 1.1, 1.2, 1.3, 2.1, 2.2, 2.3, 2.6, 2.7; Art 84 y 85)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="2" class="form-check-input eval-item" data-max="2" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="1" class="form-check-input eval-item" data-max="2" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="0" class="form-check-input eval-item" data-max="2" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="NA" class="form-check-input eval-item" data-max="2" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_1" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.2 Condiciones de pisos y paredes.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 24. Num 1 y 2; Art 84 y 85)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="2" class="form-check-input eval-item" data-max="2" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="1" class="form-check-input eval-item" data-max="2" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="0" class="form-check-input eval-item" data-max="2" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="NA" class="form-check-input eval-item" data-max="2" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_2" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.3 Techos, iluminación y ventilación.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 24. Num 3, 7.1, 7.2, 8.2; Art 84 y 85)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="2" class="form-check-input eval-item" data-max="2" data-critico="false" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="1" class="form-check-input eval-item" data-max="2" data-critico="false"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="0" class="form-check-input eval-item" data-max="2" data-critico="false"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="NA" class="form-check-input eval-item" data-max="2" data-critico="false"></td>
                                       <td class="text-center">-</td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_3" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.4 Instalaciones sanitarias.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 23. Num 6.1, 6.2, 6.3; Art 84 y 85)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_4" value="4" class="form-check-input eval-item" data-max="4" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_4" value="2" class="form-check-input eval-item" data-max="4" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_4" value="0" class="form-check-input eval-item" data-max="4" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_4" value="NA" class="form-check-input eval-item" data-max="4" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_4" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-6">Puntaje Obtenido Bloque 1: <span id="score-1" class="text-success">10.0</span> / 10 pts</div>
                                <div class="col-md-6">% Bloque (10%): <span id="pct-1" class="text-primary">10.0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 2 -->
                        <div class="block-title">2. PERSONAL MANIPULADOR DE BEBIDAS ALCOHÓLICAS (Puntaje Máximo: 19 pts - 19%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">ASPECTO A EVALUAR</th>
                                       <th style="width: 5%;">A</th>
                                       <th style="width: 5%;">AR</th>
                                       <th style="width: 5%;">I</th>
                                       <th style="width: 5%;">NA</th>
                                       <th style="width: 5%;">CRÍT.</th>
                                       <th style="width: 40%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="2">
                                       <td>
                                           <strong>2.1 Estado de salud.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 26; Art 28 Num 10; Art 84)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="7" class="form-check-input eval-item" data-max="7" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="3.5" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="0" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="NA" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_2_1" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="2">
                                       <td>
                                           <strong>2.2 Prácticas higiénicas y dotación.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 28 Num 1 a 9)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="7" class="form-check-input eval-item" data-max="7" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="3.5" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="0" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="NA" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_2_2" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="2">
                                       <td>
                                           <strong>2.3 Educación y capacitación.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 27)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_2_3" value="5" class="form-check-input eval-item" data-max="5" data-critico="false" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_2_3" value="2.5" class="form-check-input eval-item" data-max="5" data-critico="false"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_3" value="0" class="form-check-input eval-item" data-max="5" data-critico="false"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_3" value="NA" class="form-check-input eval-item" data-max="5" data-critico="false"></td>
                                       <td class="text-center">-</td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_2_3" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-6">Puntaje Obtenido Bloque 2: <span id="score-2" class="text-success">19.0</span> / 19 pts</div>
                                <div class="col-md-6">% Bloque (19%): <span id="pct-2" class="text-primary">19.0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 3 -->
                        <div class="block-title">3. ALMACENAMIENTO Y COMERCIALIZACIÓN (Puntaje Máximo: 19 pts - 19%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">ASPECTO A EVALUAR</th>
                                       <th style="width: 5%;">A</th>
                                       <th style="width: 5%;">AR</th>
                                       <th style="width: 5%;">I</th>
                                       <th style="width: 5%;">NA</th>
                                       <th style="width: 5%;">CRÍT.</th>
                                       <th style="width: 40%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="3">
                                       <td>
                                           <strong>3.1 Equipos y utensilios / Superficies de contacto.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 25 Num 1, 2, 8; Art 30 Parágrafo; Res 683, 4142, 4143/2012; 834, 835/2013)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="6" class="form-check-input eval-item" data-max="6" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="3" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="0" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="NA" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_3_1" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="3">
                                       <td>
                                           <strong>3.2 Prevención de la contaminación cruzada.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 25 Num 1)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="6" class="form-check-input eval-item" data-max="6" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="3" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="0" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="NA" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_3_2" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="3">
                                       <td>
                                           <strong>3.3 Condiciones de almacenamiento.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 82 Num 2, 4, 5, 6, 7 y 8)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="7" class="form-check-input eval-item" data-max="7" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="3.5" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="0" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="NA" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_3_3" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-6">Puntaje Obtenido Bloque 3: <span id="score-3" class="text-success">19.0</span> / 19 pts</div>
                                <div class="col-md-6">% Bloque (19%): <span id="pct-3" class="text-primary">19.0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 4 -->
                        <div class="block-title">4. SANEAMIENTO (Puntaje Máximo: 38 pts - 38%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">ASPECTO A EVALUAR</th>
                                       <th style="width: 5%;">A</th>
                                       <th style="width: 5%;">AR</th>
                                       <th style="width: 5%;">I</th>
                                       <th style="width: 5%;">NA</th>
                                       <th style="width: 5%;">CRÍT.</th>
                                       <th style="width: 40%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.1 Suministro y calidad de agua potable.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 23 Num 3, Art 86; Res 2115/2007 Art 9; Dec 1575/2007 Art 10 Num 3)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="7" class="form-check-input eval-item" data-max="7" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="3.5" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="0" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="NA" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_1" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.2 Residuos líquidos.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 23 Num 4; Art 86)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="6" class="form-check-input eval-item" data-max="6" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="3" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="0" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="NA" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_2" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.3 Residuos sólidos.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 23 Num 5; Art 25 Num 7; Art 86)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_3" value="6" class="form-check-input eval-item" data-max="6" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_3" value="3" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_3" value="0" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_3" value="NA" class="form-check-input eval-item" data-max="6" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_3" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.4 Control integral de plagas.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 35 Num 3)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_4" value="9" class="form-check-input eval-item" data-max="9" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_4" value="4.5" class="form-check-input eval-item" data-max="9" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_4" value="0" class="form-check-input eval-item" data-max="9" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_4" value="NA" class="form-check-input eval-item" data-max="9" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_4" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.5 Limpieza y desinfección de áreas, equipos y utensilios.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 23 Num 6.4; Art 82 Num 1; Art 35 Num 1)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_5" value="7" class="form-check-input eval-item" data-max="7" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_5" value="3.5" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_5" value="0" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_5" value="NA" class="form-check-input eval-item" data-max="7" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_5" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.6 Soportes documentales de saneamiento.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 35; Art 86)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_6" value="3" class="form-check-input eval-item" data-max="3" data-critico="false" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_6" value="1.5" class="form-check-input eval-item" data-max="3" data-critico="false"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_6" value="0" class="form-check-input eval-item" data-max="3" data-critico="false"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_6" value="NA" class="form-check-input eval-item" data-max="3" data-critico="false"></td>
                                       <td class="text-center">-</td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_6" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-6">Puntaje Obtenido Bloque 4: <span id="score-4" class="text-success">38.0</span> / 38 pts</div>
                                <div class="col-md-6">% Bloque (38%): <span id="pct-4" class="text-primary">38.0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 5 -->
                        <div class="block-title">5. VERIFICACIÓN SOBRE EL PRODUCTO (Puntaje Máximo: 14 pts - 14%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">ASPECTO A EVALUAR</th>
                                       <th style="width: 5%;">A</th>
                                       <th style="width: 5%;">AR</th>
                                       <th style="width: 5%;">I</th>
                                       <th style="width: 5%;">NA</th>
                                       <th style="width: 5%;">CRÍT.</th>
                                       <th style="width: 40%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="5">
                                       <td>
                                           <strong>5.1 Procedencia de bebidas alcohólicas.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 46, 47; Art 82 Num 3)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="9" class="form-check-input eval-item" data-max="9" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="4.5" class="form-check-input eval-item" data-max="9" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="0" class="form-check-input eval-item" data-max="9" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="NA" class="form-check-input eval-item" data-max="9" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_1" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td>
                                           <strong>5.2 Leyendas obligatorias.</strong>
                                           <span class="legal-text">(Decreto 1686 de 2012 Art 50)</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="5" class="form-check-input eval-item" data-max="5" data-critico="true" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="2.5" class="form-check-input eval-item" data-max="5" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="0" class="form-check-input eval-item" data-max="5" data-critico="true"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="NA" class="form-check-input eval-item" data-max="5" data-critico="true"></td>
                                       <td class="text-center"><span class="badge-critico">C</span></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_2" rows="1" placeholder="Hallazgos..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-6">Puntaje Obtenido Bloque 5: <span id="score-5" class="text-success">14.0</span> / 14 pts</div>
                                <div class="col-md-6">% Bloque (14%): <span id="pct-5" class="text-primary">14.0%</span></div>
                            </div>
                        </div>

                        <!-- II. CONCEPTO SANITARIO GLOBAL -->
                        <h5 class="section-title"><i class="fa-solid fa-square-poll-vertical me-2"></i>II. CONCEPTO SANITARIO Y CALIFICACIÓN GLOBAL</h5>
                        <div class="card bg-light border p-4 mb-4">
                            <div class="row align-items-center text-center">
                                <div class="col-md-6 mb-3 mb-md-0 border-end">
                                    <h6 class="text-muted fw-bold">PORCENTAJE DE CUMPLIMIENTO TOTAL</h6>
                                    <h2 id="total-cumplimiento-val" class="fw-bold text-success display-5">100.0%</h2>
                                    <input type="hidden" name="porcentaje_total" id="inputPorcentajeTotal" value="100.0">
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-bold">CONCEPTO SANITARIO EMITIDO</h6>
                                    <h3 id="concepto-emitido-txt" class="fw-bold text-success">FAVORABLE</h3>
                                    <input type="hidden" name="concepto_sanitario" id="inputConceptoSanitario" value="FAVORABLE">
                                    <div class="small text-muted mt-2">
                                        FAVORABLE: 90 - 100% | PENDIENTE: 60 - 89.9% | DESFAVORABLE: &lt; 59.9% o por fallo en ítem Crítico (C = 0 pts).
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- III. RELACIÓN DE LAS MUESTRAS TOMADAS -->
                        <h5 class="section-title"><i class="fa-solid fa-vial me-2"></i>III. RELACIÓN DE LAS MUESTRAS TOMADAS EN EL ESTABLECIMIENTO</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">NÚMERO TOTAL DE MUESTRAS TOMADAS</label>
                                <input type="number" class="form-control" name="total_muestras_tomadas" placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NÚMERO DEL ACTA DE TOMA DE MUESTRAS</label>
                                <input type="text" class="form-control" name="num_acta_muestras" placeholder="Ej. TM-2026-01">
                            </div>
                        </div>

                        <!-- IV, V, VI. REQUERIMIENTOS Y OBSERVACIONES -->
                        <h5 class="section-title"><i class="fa-solid fa-pen-to-square me-2"></i>IV, V, VI. REQUERIMIENTOS, MEDIDAS Y OBSERVACIONES</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label">IV. REQUERIMIENTOS SANITARIOS</label>
                                <textarea class="form-control" name="requerimientos_sanitarios" rows="3" placeholder="Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">V. APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD</label>
                                <select class="form-select mb-2" name="medida_seguridad_aplica" id="medidaSeguridadSelect">
                                    <option value="NO" selected>No</option>
                                    <option value="SI">Sí</option>
                                </select>
                                <input type="text" class="form-control" name="medida_seguridad_cual" placeholder="Cuál medida sanitaria de seguridad aplicada...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">VI. OBSERVACIONES DE LA AUTORIDAD SANITARIA</label>
                                <textarea class="form-control" name="obs_autoridad" rows="3" placeholder="Observaciones o requerimientos por parte de la autoridad sanitaria..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">OBSERVACIONES POR PARTE DEL ESTABLECIMIENTO / ATENDIENTE</label>
                                <textarea class="form-control" name="obs_establecimiento" rows="2" placeholder="Manifestaciones o aclaraciones de la persona que atendió la visita..."></textarea>
                            </div>
                        </div>

                        <!-- VII. NOTIFICACIÓN DEL ACTA Y FIRMAS -->
                        <h5 class="section-title"><i class="fa-solid fa-signature me-2"></i>VII. NOTIFICACIÓN DEL ACTA Y FIRMAS</h5>

                        <div class="card bg-light border p-3 mb-4">
                            <p class="mb-2" style="font-size: 0.85rem; text-align: justify; line-height: 1.4;">
                                Para constancia previa lectura y ratificación del contenido de la presente acta firman los funcionarios y personas que intervinieron en la visita, hoy <strong><?php echo $dia_actual; ?></strong> del mes de <strong><?php echo $mes_actual; ?></strong> del año <strong><?php echo $anio_actual; ?></strong> en la Ciudad de <strong>El Carmen de Viboral</strong>.
                            </p>
                            <p class="mb-2" style="font-size: 0.85rem; text-align: justify; line-height: 1.4;">
                                De la presente acta se deja copia en poder del interesado, representante legal, responsable del establecimiento o quien atendió la visita.
                            </p>
                            <p class="mb-0" style="font-size: 0.85rem;">
                                <strong>NOTA:</strong> El acta debe ser notificada dentro de un plazo no mayor de cinco (5) días contados a partir de la realización de la visita.
                            </p>
                        </div>

                        <div class="row g-4">
                            <!-- FUNCIONARIOS QUE REALIZAN LA VISITA -->
                            <div class="col-md-6">
                                <div class="card border p-3 h-100">
                                    <h6 class="fw-bold text-primary mb-3" style="font-size: 0.85rem;">POR PARTE DE LOS FUNCIONARIOS QUE REALIZAN LA VISITA</h6>
            
                                    <div class="text-center mb-3">
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA DEL INSPECTOR:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasInspector" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasInspector')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_inspector" id="inputFirmaInspector">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_nombre" value="<?php echo htmlspecialchars($registro_data['inspector_nombre'] ?? ''); ?>" placeholder="Nombre del funcionario" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_cedula" placeholder="N° de cédula" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_cargo" value="Técnico de Área de Salud" required>  
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">INSTITUCIÓN:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_institucion" value="Dirección Local de Salud - El Carmen de Viboral" required>
                                    </div>
                                </div>
                            </div>

                            <!-- POR PARTE DEL ESTABLECIMIENTO -->
                            <div class="col-md-6">
                                <div class="card border p-3 h-100">
                                    <h6 class="fw-bold text-primary mb-3" style="font-size: 0.85rem;">POR PARTE DEL ESTABLECIMIENTO</h6>
        
                                    <div class="text-center mb-3">
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA DEL ATENDIENTE / REP. LEGAL:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasCiudadano" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasCiudadano')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_ciudadano" id="inputFirmaCiudadano">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE:</label>
                                        <input type="text" class="form-control form-control-sm" name="ciudadano_nombre" placeholder="Nombre de quien atiende" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA:</label>
                                        <input type="text" class="form-control form-control-sm" name="ciudadano_cedula" placeholder="N° de cédula" required>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO / CALIDAD:</label>
                                        <input type="text" class="form-control form-control-sm" name="ciudadano_cargo" placeholder="Ej. Propietario / Administrador" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- MÓDULO DE EVIDENCIA FOTOGRÁFICA -->
                        <h5 class="section-title"><i class="fa-solid fa-camera me-2"></i>EVIDENCIA FOTOGRÁFICA DE LA INSPECCIÓN</h5>
                        <div class="card border-primary mb-4">
                            <div class="card-body">
                                <div class="form-group mb-2">
                                    <label for="input-foto-evidencia-039" class="form-label fw-bold">
                                        Adjuntar o Tomar Foto:
                                    </label>
                                    <input 
                                        type="file" 
                                        class="form-control input-evidencia-foto" 
                                        id="input-foto-evidencia-039" 
                                        name="foto_evidencia" 
                                        accept="image/*" 
                                        capture="environment"
                                        onchange="procesarFotoEvidencia(this)"
                                    >
                                    <small class="form-text text-muted">
                                        Puedes adjuntar un archivo JPG/PNG o tomar una foto directamente con tu móvil.
                                    </small>
                                </div>

                                <div class="contenedor-preview-foto text-center mt-3" style="display: none;">
                                    <p class="text-muted small mb-1">Vista previa de la evidencia capturada:</p>
                                    <img 
                                        id="preview-foto-evidencia-039" 
                                        class="img-fluid rounded border shadow-sm img-preview-webp" 
                                        src="" 
                                        alt="Vista previa evidencia" 
                                        style="max-height: 250px; object-fit: contain;"
                                    />
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFotoEvidencia(this)">
                                            <i class="fas fa-trash-alt me-1"></i>Eliminar Foto
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" name="foto_evidencia_b64" id="foto_evidencia_b64">

                        <!-- BOTONES DE ACCIÓN -->
                        <div class="col-12 text-end pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary shadow-sm fw-bold" onclick="window.history.back();">
                                <i class="fa-solid fa-xmark me-2"></i>Cancelar
                            </button>
                            <button type="button" class="btn btn-success btn-guardar-solo shadow-sm fw-bold" data-formato="039">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar Registro
                            </button>
                            <button type="button" class="btn btn-primary shadow-sm fw-bold btn-guardar-exportar" data-formato="039">
                                <i class="fa-solid fa-file-pdf me-2"></i>Exportar PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- JS DE BOOTSTRAP 5 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const radioItems = document.querySelectorAll('#formInspeccionAlcoholicas .eval-item');

    function recalcularFormulario() {
        let obtenidoTotal = 0;
        let posibleTotal = 100;
        let falloCritico = false;

        let bloques = {
            1: { obtenido: 0, maximo: 10 },
            2: { obtenido: 0, maximo: 19 },
            3: { obtenido: 0, maximo: 19 },
            4: { obtenido: 0, maximo: 38 },
            5: { obtenido: 0, maximo: 14 }
        };

        radioItems.forEach(radio => {
            if (radio.checked) {
                const tr = radio.closest('tr');
                const bloqueNum = tr.getAttribute('data-block');
                const val = radio.value;
                const maxItem = parseFloat(radio.getAttribute('data-max'));
                const esCritico = radio.getAttribute('data-critico') === 'true';

                if (val !== 'NA') {
                    const numVal = parseFloat(val);
                    bloques[bloqueNum].obtenido += numVal;
                    if (numVal === 0 && esCritico) {
                        falloCritico = true;
                    }
                } else {
                    bloques[bloqueNum].maximo -= maxItem;
                    posibleTotal -= maxItem;
                }
            }
        });

        for (let b = 1; b <= 5; b++) {
            let obt = bloques[b].obtenido;
            let maxB = bloques[b].maximo;
            let pctB = maxB > 0 ? (obt / maxB) * 100 : 100;

            const elemScore = document.getElementById(`score-${b}`);
            const elemPct = document.getElementById(`pct-${b}`);

            if (elemScore) elemScore.textContent = obt.toFixed(1);
            if (elemPct) elemPct.textContent = pctB.toFixed(1) + '%';

            obtenidoTotal += obt;
        }

        let pctGlobal = posibleTotal > 0 ? (obtenidoTotal / posibleTotal) * 100 : 0;
        let pctGlobalStr = pctGlobal.toFixed(1);

        const txtTotalVal = document.getElementById('total-cumplimiento-val');
        const txtConcepto = document.getElementById('concepto-emitido-txt');
        const inputPorcentaje = document.getElementById('inputPorcentajeTotal');
        const inputConcepto = document.getElementById('inputConceptoSanitario');

        txtTotalVal.textContent = pctGlobalStr + '%';
        inputPorcentaje.value = pctGlobalStr;

        if (falloCritico || pctGlobal < 59.9) {
            txtConcepto.textContent = 'DESFAVORABLE';
            txtConcepto.className = 'fw-bold text-danger display-6';
            txtTotalVal.className = 'fw-bold text-danger display-5';
            inputConcepto.value = 'DESFAVORABLE';
        } else if (pctGlobal >= 60.0 && pctGlobal <= 89.9) {
            txtConcepto.textContent = 'PENDIENTE';
            txtConcepto.className = 'fw-bold text-warning display-6';
            txtTotalVal.className = 'fw-bold text-warning display-5';
            inputConcepto.value = 'PENDIENTE';
        } else {
            txtConcepto.textContent = 'FAVORABLE';
            txtConcepto.className = 'fw-bold text-success display-6';
            txtTotalVal.className = 'fw-bold text-success display-5';
            inputConcepto.value = 'FAVORABLE';
        }
    }

    radioItems.forEach(radio => radio.addEventListener('change', recalcularFormulario));
    recalcularFormulario();

    const btnGPS = document.getElementById('btn-capturar-ubicacion-039');
    if (btnGPS) {
        btnGPS.addEventListener('click', function () {
            const statusLabel = document.getElementById('gps-status-039');
            const inputCoords = document.getElementById('coordenadas');

            if (!navigator.geolocation) {
                if (statusLabel) statusLabel.textContent = "Geolocalización no soportada.";
                return;
            }

            statusLabel.textContent = "Obteniendo ubicación...";
            statusLabel.className = "small text-warning d-block mt-1";

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const lat = pos.coords.latitude.toFixed(6);
                    const lng = pos.coords.longitude.toFixed(6);
                    inputCoords.value = `${lat}, ${lng}`;
                    statusLabel.textContent = `Coordenadas capturadas: ${lat}, ${lng}`;
                    statusLabel.className = "small text-success d-block mt-1 fw-bold";
                },
                (err) => {
                    statusLabel.textContent = "Error al obtener ubicación.";
                    statusLabel.className = "small text-danger d-block mt-1";
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        });
    }
});

function guardarFirmasEnInputs() {
    const c1 = document.getElementById('canvasInspector');
    const c2 = document.getElementById('canvasCiudadano');
    const inp1 = document.getElementById('inputFirmaInspector');
    const inp2 = document.getElementById('inputFirmaCiudadano');
    if (c1 && inp1) inp1.value = c1.toDataURL();
    if (c2 && inp2) inp2.value = c2.toDataURL();
}

function initCanvas(canvasId) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let dib = false;

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
    }

    function startDraw(e) { dib = true; ctx.beginPath(); const p = getPos(e); ctx.moveTo(p.x, p.y); }
    function draw(e) {
        if (!dib) return;
        e.preventDefault();
        const p = getPos(e);
        ctx.lineTo(p.x, p.y);
        ctx.strokeStyle = "#000";
        ctx.lineWidth = 2;
        ctx.stroke();
    }
    function stopDraw() { 
        if (dib) {
            dib = false; 
            guardarFirmasEnInputs();
        }
    }

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('mouseup', stopDraw);
    canvas.addEventListener('mouseleave', stopDraw);

    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', draw, { passive: false });
    canvas.addEventListener('touchend', stopDraw);
}

function limpiarCanvas(canvasId) {
    const canvas = document.getElementById(canvasId);
    if (canvas) {
        const ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        if (canvasId === 'canvasInspector') {
            document.getElementById('inputFirmaInspector').value = '';
        } else if (canvasId === 'canvasCiudadano') {
            document.getElementById('inputFirmaCiudadano').value = '';
        }
    }
}

document.addEventListener("DOMContentLoaded", function () {
    initCanvas('canvasInspector');
    initCanvas('canvasCiudadano');
});

document.getElementById('formInspeccionAlcoholicas')?.addEventListener('submit', function (e) {
    guardarFirmasEnInputs();
});

function procesarFotoEvidencia(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById('preview-foto-evidencia-039');
            const container = input.closest('.card-body').querySelector('.contenedor-preview-foto');
            const b64Input = document.getElementById('foto_evidencia_b64');

            if (preview) preview.src = e.target.result;
            if (container) container.style.display = 'block';
            if (b64Input) b64Input.value = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function eliminarFotoEvidencia(btn) {
    const container = btn.closest('.contenedor-preview-foto');
    const input = document.getElementById('input-foto-evidencia-039');
    const b64Input = document.getElementById('foto_evidencia_b64');

    if (input) input.value = '';
    if (b64Input) b64Input.value = '';
    if (container) container.style.display = 'none';
}
</script>
<script src="../assets/js/guardar-actas.js"></script>

</body>
</html>