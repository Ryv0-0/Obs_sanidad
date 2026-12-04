<?php
// Subir un nivel con '../' para encontrar el config.php en la raíz del proyecto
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
    $stmt = $pdo->query("
        SELECT ultimo_numero
        FROM obs_acta_consecutivo
        WHERE id = 1
    ");

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        $siguiente_acta = (int)$resultado['ultimo_numero'] + 1;
    }
} catch (PDOException $e) {
    error_log('Error consultando consecutivo global: ' . $e->getMessage());
}

$acta_numero_val = $registro_data['acta_numero']
    ?? str_pad($siguiente_acta, 3, '0', STR_PAD_LEFT);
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
    <title>FT-GSA-021 - Observatorio de Sanidad Municipal</title>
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
                        <h4 class="m-0 fw-bold"><i class="fa-solid fa-file-shield me-2"></i>FT-GSA-021: Acta de Inspección Sanitaria con Enfoque de Riesgo[cite: 12]</h4>
                        <p class="m-0 small text-light opacity-75">Establecimientos de Preparación de Alimentos</p>
                    </div>
                    <span class="badge bg-light text-dark px-3 py-2 fw-bold" style="color: #143B6E !important;">Alcaldía de El Carmen de Viboral</span>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="../plantillas/plantilla_acta_021_pdf.php" method="POST" id="formInspeccionAlimentos" target="_blank">
                        <!-- CAMPOS OCULTOS (Formato y ID de Edición) -->
                        <input type="hidden" name="formato" value="ft-gsa-021">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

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
                                <label class="form-label">TIPO DE ESTABLECIMIENTO *</label>
                                <div class="d-flex flex-wrap gap-3 align-items-center bg-light p-3 rounded border">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipo_establecimiento[]" value="Restaurante" id="tipo_restaurante">
                                        <label class="form-check-label" for="tipo_restaurante">Restaurante</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipo_establecimiento[]" value="Cafetería" id="tipo_cafeteria">
                                        <label class="form-check-label" for="tipo_cafeteria">Cafetería</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipo_establecimiento[]" value="Panadería" id="tipo_panaderia">
                                        <label class="form-check-label" for="tipo_panaderia">Panadería</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipo_establecimiento[]" value="Frutería" id="tipo_fruteria">
                                        <label class="form-check-label" for="tipo_fruteria">Frutería</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tipo_establecimiento[]" value="Comidas rápidas" id="tipo_comidas">
                                        <label class="form-check-label" for="tipo_comidas">Comidas rápidas</label>
                                    </div>
                                    <div class="form-check d-flex align-items-center gap-2 flex-grow-1">
                                        <input class="form-check-input mt-0" type="checkbox" name="tipo_establecimiento[]" value="Comedores" id="tipo_comedores">
                                        <label class="form-check-label text-nowrap" for="tipo_comedores">Comedores</label>
                                        <input type="text" class="form-control form-control-sm" name="tipo_establecimiento_cual" placeholder="Cuál:">
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="entidad_territorial" class="form-label">ENTIDAD TERRITORIAL DE SALUD *</label>
                                <input type="text" class="form-control" id="entidad_territorial" name="entidad_territorial" value="Secretaría de Salud Municipal - Alcaldía de El Carmen de Viboral" required>
                            </div>
                        </div>

                        <!-- I. IDENTIFICACIÓN DEL ESTABLECIMIENTO -->
                        <h5 class="section-title"><i class="fa-solid fa-store me-2"></i>IDENTIFICACIÓN DEL ESTABLECIMIENTO</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">RAZÓN SOCIAL *</label>
                                <input type="text" class="form-control" name="razon_social" id="razon_social" required placeholder="Nombre o Razón Social">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE COMERCIAL</label>
                                <input type="text" class="form-control" name="nombre_comercial" placeholder="Nombre comercial del establecimiento">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CÉDULA / NIT *</label>
                                <input type="text" class="form-control" name="cedula_nit" placeholder="Número de identificación">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NÚMERO DE INSCRIPCIÓN</label>
                                <input type="text" class="form-control" name="numero_inscripcion" placeholder="Nro de inscripción">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">MATRÍCULA MERCANTIL</label>
                                <input type="text" class="form-control" name="matricula_mercantil" placeholder="Matrícula mercantil">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">DIRECCIÓN *</label>
                                <input type="text" class="form-control" name="direccion" required placeholder="Dirección exacta">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">DEPARTAMENTO *</label>
                                <input type="text" class="form-control" name="departamento" value="Antioquia" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">MUNICIPIO *</label>
                                <input type="text" class="form-control" name="municipio" value="El Carmen de Viboral" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">TELÉFONOS</label>
                                <input type="text" class="form-control" name="telefono" placeholder="Teléfono de contacto">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CORREO ELECTRÓNICO</label>
                                <input type="email" class="form-control" name="correo" placeholder="correo@dominio.com">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NÚMERO DE TRABAJADORES</label>
                                <input type="number" class="form-control" name="numero_trabajadores" placeholder="Ej. 5">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE DEL PROPIETARIO</label>
                                <input type="text" class="form-control" name="nombre_propietario" placeholder="Propietario">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE DEL REPRESENTANTE LEGAL *</label>
                                <input type="text" class="form-control" name="representante_legal" required placeholder="Representante legal">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">FECHA DE VISITA *</label>
                                <input type="date" class="form-control" name="fecha_visita" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">COORDENADAS GPS</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="coordenadas" name="coordenadas_gps" placeholder="Lat, Long" readonly>
                                    <button type="button" class="btn btn-outline-primary" onclick="obtenerGPS()"><i class="fa-solid fa-location-crosshairs"></i></button>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label" for="horario_dias_funcionamiento">HORARIO Y DÍAS DE FUNCIONAMIENTO</label>
                                <textarea class="form-control" id="horario_dias_funcionamiento" name="horario_dias_funcionamiento" rows="2" placeholder="Ej.: lunes a sábado, 8:00 a. m. a 6:00 p. m."></textarea>
                            </div>
                        </div>

                        <div class="card bg-light border p-3 mb-4">
                            <h6 class="fw-bold text-primary">CONCEPTO SANITARIO DE ÚLTIMA VISITA SANITARIA</h6>
                            <div class="row g-3 align-items-end">
                                <div class="col-md-4">
                                    <label class="form-label" for="ultima_inspeccion_fecha">Fecha de última inspección</label>
                                    <input type="date" class="form-control" id="ultima_inspeccion_fecha" name="ultima_inspeccion_fecha">
                                </div>
                                <div class="col-md-5">
                                    <span class="form-label d-block">Concepto de la última visita</span>
                                    <div class="d-flex flex-wrap gap-3">
                                        <label class="form-check-label"><input class="form-check-input me-1" type="radio" name="ultima_inspeccion_concepto" value="FAVORABLE"> FAVORABLE</label>
                                        <label class="form-check-label"><input class="form-check-input me-1" type="radio" name="ultima_inspeccion_concepto" value="FAVORABLE CON REQUERIMIENTOS"> FAVORABLE CON REQUERIMIENTOS</label>
                                        <label class="form-check-label"><input class="form-check-input me-1" type="radio" name="ultima_inspeccion_concepto" value="DESFAVORABLE"> DESFAVORABLE</label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="ultima_inspeccion_porcentaje">% de cumplimiento de la última inspección</label>
                                    <input type="number" class="form-control" id="ultima_inspeccion_porcentaje" name="ultima_inspeccion_porcentaje" min="0" max="100" step="0.1" placeholder="0.0">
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
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Programación" id="motivo_programacion">
                                                <label class="form-check-label" for="motivo_programacion">PROGRAMACIÓN</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Solicitud del interesado" id="motivo_solicitud">
                                                <label class="form-check-label" for="motivo_solicitud">SOLICITUD DEL INTERESADO</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Asociada a peticiones, quejas y reclamos" id="motivo_pqrs">
                                                <label class="form-check-label" for="motivo_pqrs">ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Solicitud oficial" id="motivo_oficial">
                                                <label class="form-check-label" for="motivo_oficial">SOLICITUD OFICIAL</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Evento de interés en salud pública" id="motivo_interes_salud">
                                                <label class="form-check-label" for="motivo_interes_salud">EVENTO DE INTERÉS EN SALUD PÚBLICA</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Solicitud de práctica de pruebas / procesos sancionatorios admin." id="motivo_pruebas">
                                                <label class="form-check-label" for="motivo_pruebas">SOLICITUD DE PRÁCTICA DE PRUEBAS / PROCESOS SANCIONATORIOS ADMIN.</label>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="form-check mb-0">
                                                    <input class="form-check-input" type="checkbox" name="motivo_visita[]" value="Otro" id="motivo_otro">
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
                        <p class="text-muted small">Leyenda de Calificación: <strong>A (2)</strong> = Aceptable, <strong>AR (1)</strong> = Aceptable con Requerimiento, <strong>I (0)</strong> = Inaceptable / Crítico[cite: 12, 19].</p>

                        <!-- BLOQUE 1 -->
                        <div class="block-title">I. CONDICIONES SANITARIAS DE INSTALACIONES Y PROCESO - 1. EDIFICACION E INSTALACIONES (10%)[cite: 12, 19]</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">EDIFICACION E INSTALACIONES[cite: 19]</th>
                                       <th style="width: 6%;">A<br><small>(2)</small>[cite: 19]</th>
                                       <th style="width: 6%;">AR<br><small>(1)</small>[cite: 19]</th>
                                       <th style="width: 6%;">I<br><small>(0)</small>[cite: 19]</th>
                                       <th style="width: 47%;">HALLAZGOS[cite: 19]</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.1 Localización y diseño.</strong>
                                           <span class="legal-text">(Resolución 2674/2013, Artículo 6, Numerales 1.1, 1.2, 1.3, 2.1, 2.3 y 2.6.; Artículo 32, Numerales 1, 2, 3, 4, 6 y 7. Artículo 33, Numeral 8)[cite: 19]</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="A" class="form-check-input eval-item" data-block="1" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="AR" class="form-check-input eval-item" data-block="1"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="I" class="form-check-input eval-item" data-block="1"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.2 Condiciones de pisos y paredes.</strong>
                                           <span class="legal-text">(Resolución 2674/2013, Artículo 7, Numeral 1, 2. Artículo 33, Numerales 1, 2 y 3.)[cite: 19]</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="A" class="form-check-input eval-item" data-block="1" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="AR" class="form-check-input eval-item" data-block="1"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="I" class="form-check-input eval-item" data-block="1"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.3 Techos, iluminación y ventilación.</strong>
                                           <span class="legal-text">(Resolución 2674/2013, Artículo 7, Numeral 3, 4, 5, 7, 8. Artículo 33, Numeral 4.)[cite: 19]</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="A" class="form-check-input eval-item" data-block="1" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="AR" class="form-check-input eval-item" data-block="1"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="I" class="form-check-input eval-item" data-block="1"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_3" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.4 Instalaciones sanitarias.</strong>
                                           <span class="legal-text">(Resolución 2674/2013, Artículo 6, Numeral 6.1, 6.2, 6.3, 6.4; Artículo 32, Numeral 9 y 11.)[cite: 19]</span>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_4" value="A" class="form-check-input eval-item" data-block="1" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_4" value="AR" class="form-check-input eval-item" data-block="1"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_4" value="I" class="form-check-input eval-item" data-block="1"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_1_4" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-1" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-1" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-1" class="text-danger">0</span></div>
                                <div class="col-md-3">% Bloque (10%): <span id="pct-1" class="text-primary">0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 2 -->
                        <div class="block-title">2. EQUIPOS Y UTENSILIOS (Valor Bloque: 12%)[cite: 12]</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">EQUIPOS Y UTENSILIOS</th>
                                       <th style="width: 6%;">A<br><small>(2)</small></th>
                                       <th style="width: 6%;">AR<br><small>(1)</small></th>
                                       <th style="width: 6%;">I<br><small>(0)</small></th>
                                       <th style="width: 47%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="2">
                                       <td><strong>2.1 Condiciones de equipos y utensilios.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="A" class="form-check-input eval-item" data-block="2" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="AR" class="form-check-input eval-item" data-block="2"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="I" class="form-check-input eval-item" data-block="2"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_2_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="2">
                                       <td><strong>2.2 Superficies de contacto con el alimento.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="A" class="form-check-input eval-item" data-block="2" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="AR" class="form-check-input eval-item" data-block="2"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="I" class="form-check-input eval-item" data-block="2"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_2_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-2" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-2" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-2" class="text-danger">0</span></div>
                                <div class="col-md-3">% Bloque (12%): <span id="pct-2" class="text-primary">0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 3 -->
                        <div class="block-title">3. PERSONAL MANIPULADOR DE ALIMENTOS (Valor Bloque: 20%)[cite: 12]</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">PERSONAL MANIPULADOR</th>
                                       <th style="width: 6%;">A<br><small>(2)</small></th>
                                       <th style="width: 6%;">AR<br><small>(1)</small></th>
                                       <th style="width: 6%;">I<br><small>(0)</small></th>
                                       <th style="width: 47%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="3">
                                       <td><strong>3.1 Estado de salud.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="A" class="form-check-input eval-item" data-block="3" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="AR" class="form-check-input eval-item" data-block="3"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="I" class="form-check-input eval-item" data-block="3"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_3_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="3">
                                       <td><strong>3.2 Reconocimiento Médico.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="A" class="form-check-input eval-item" data-block="3" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="AR" class="form-check-input eval-item" data-block="3"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="I" class="form-check-input eval-item" data-block="3"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_3_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="3">
                                       <td><strong>3.3 Prácticas higiénicas y dotación.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="A" class="form-check-input eval-item" data-block="3" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="AR" class="form-check-input eval-item" data-block="3"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="I" class="form-check-input eval-item" data-block="3"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_3_3" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="3">
                                       <td><strong>3.4 Educación y Capacitación.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_3_4" value="A" class="form-check-input eval-item" data-block="3" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_4" value="AR" class="form-check-input eval-item" data-block="3"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_4" value="I" class="form-check-input eval-item" data-block="3"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_3_4" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-3" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-3" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-3" class="text-danger">0</span></div>
                                <div class="col-md-3">% Bloque (20%): <span id="pct-3" class="text-primary">0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 4 -->
                        <div class="block-title">4. REQUISITOS HIGIENICOS (Valor Bloque: 25%)[cite: 12]</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">REQUISITOS HIGIENICOS</th>
                                       <th style="width: 6%;">A<br><small>(2)</small></th>
                                       <th style="width: 6%;">AR<br><small>(1)</small></th>
                                       <th style="width: 6%;">I<br><small>(0)</small></th>
                                       <th style="width: 47%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="4">
                                       <td><strong>4.1 Control de materias primas e insumos.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="A" class="form-check-input eval-item" data-block="4" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="AR" class="form-check-input eval-item" data-block="4"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="I" class="form-check-input eval-item" data-block="4"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td><strong>4.2 Prevención de la contaminación cruzada.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="A" class="form-check-input eval-item" data-block="4" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="AR" class="form-check-input eval-item" data-block="4"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="I" class="form-check-input eval-item" data-block="4"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td><strong>4.3 Manejo de temperaturas.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_4_3" value="A" class="form-check-input eval-item" data-block="4" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_3" value="AR" class="form-check-input eval-item" data-block="4"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_3" value="I" class="form-check-input eval-item" data-block="4"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_3" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td><strong>4.4 Condiciones de almacenamiento.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_4_4" value="A" class="form-check-input eval-item" data-block="4" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_4" value="AR" class="form-check-input eval-item" data-block="4"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_4" value="I" class="form-check-input eval-item" data-block="4"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_4_4" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-4" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-4" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-4" class="text-danger">0</span></div>
                                <div class="col-md-3">% Bloque (25%): <span id="pct-4" class="text-primary">0%</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 5 -->
                        <div class="block-title">5. SANEAMIENTO (Valor Bloque: 33%)[cite: 12]</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 35%;">SANEAMIENTO</th>
                                       <th style="width: 6%;">A<br><small>(2)</small></th>
                                       <th style="width: 6%;">AR<br><small>(1)</small></th>
                                       <th style="width: 6%;">I<br><small>(0)</small></th>
                                       <th style="width: 47%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="5">
                                       <td><strong>5.1 Suministro y calidad de agua potable.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="A" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="AR" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="I" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td><strong>5.2 Residuos líquidos.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="A" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="AR" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="I" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td><strong>5.3 Residuos sólidos.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_5_3" value="A" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_3" value="AR" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_3" value="I" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_3" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td><strong>5.4 Control integral de plagas.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_5_4" value="A" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_4" value="AR" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_4" value="I" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_4" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td><strong>5.5 Limpieza y desinfección.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_5_5" value="A" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_5" value="AR" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_5" value="I" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_5" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td><strong>5.6 Soportes documentales de saneamiento.</strong></td>
                                       <td class="text-center"><input type="radio" name="eval_5_6" value="A" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_6" value="AR" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_6" value="I" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="hallazgos_5_6" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-5" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-5" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-5" class="text-danger">0</span></div>
                                <div class="col-md-3">% Bloque (33%): <span id="pct-5" class="text-primary">0%</span></div>
                            </div>
                        </div>

                        <!-- II. CONCEPTO SANITARIO GLOBAL -->
                        <h5 class="section-title"><i class="fa-solid fa-square-poll-vertical me-2"></i>II. CONCEPTO SANITARIO Y CALIFICACIÓN GLOBAL</h5>
                        <div class="card bg-light border p-4 mb-4">
                            <div class="row align-items-center text-center">
                                <div class="col-md-6 mb-3 mb-md-0 border-end">
                                    <h6 class="text-muted fw-bold">PORCENTAJE DE CUMPLIMIENTO TOTAL</h6>
                                    <h2 id="total-cumplimiento-val" class="fw-bold text-primary display-5">0.0%</h2>
                                    <input type="hidden" name="porcentaje_total" id="inputPorcentajeTotal">
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-bold">CONCEPTO SANITARIO EMITIDO[cite: 12]</h6>
                                    <h3 id="concepto-emitido-txt" class="fw-bold text-secondary">PENDIENTE</h3>
                                    <input type="hidden" name="concepto_sanitario" id="inputConceptoSanitario">
                                    <div class="small text-muted mt-2">
                                        FAVORABLE: 90-100% | FAVORABLE CON REQ: 60-89,9% | DESFAVORABLE: &lt;59,9%[cite: 12]
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- IV, V, VI. OBSERVACIONES Y REQUISITOS -->
                        <h5 class="section-title"><i class="fa-solid fa-pen-to-square me-2"></i>IV, V, VI. REQUISITOS Y OBSERVACIONES</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">IV. REQUISITOS SANITARIOS</label>
                                <p class="form-control bg-light mb-0" aria-readonly="true">Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados en la presente acta.</p>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">V. APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD[cite: 12]</label>
                                <select class="form-select mb-2" name="medida_seguridad_aplica" id="medidaSeguridadSelect">
                                    <option value="NO">No</option>
                                    <option value="SI">Sí</option>
                                </select>
                                <input type="text" class="form-control" name="medida_seguridad_cual" placeholder="Cuál medida sanitaria...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">OBSERVACIONES POR PARTE DE LA ENTIDAD SANITARIA</label>
                                <textarea class="form-control" name="observaciones_entidad_sanitaria" rows="3" placeholder="Observaciones de la entidad sanitaria..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">OBSERVACIONES POR PARTE DEL ESTABLECIMIENTO</label>
                                <textarea class="form-control" name="observaciones" rows="3" placeholder="Observaciones de quien representa o atiende el establecimiento..."></textarea>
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
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasInspector" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasInspector')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_inspector" id="inputFirmaInspector">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_nombre" placeholder="Nombre completo del funcionario" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_cedula" placeholder="N° de cédula" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_cargo" placeholder="Cargo que desempeña" required>  
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">INSTITUCIÓN:</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_institucion" value="Secretaría de Salud - Alcaldía de El Carmen de Viboral" required>
                                    </div>
                                </div>
                            </div>

                            <!-- POR PARTE DEL ESTABLECIMIENTO -->
                            <div class="col-md-6">
                                <div class="card border p-3 h-100">
                                    <h6 class="fw-bold text-primary mb-3" style="font-size: 0.85rem;">POR PARTE DEL ESTABLECIMIENTO</h6>
        
                                    <div class="text-center mb-3">
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasPropietario" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasPropietario')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_propietario" id="inputFirmaPropietario">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE:</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario_nombre" placeholder="Nombre de quien atiende la visita" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA:</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario_cedula" placeholder="N° de cédula" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO:</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario_cargo" placeholder="Propietario / Administrador / Representante" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BOTONES DE ACCIÓN -->
                        <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                            <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="021">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
                            </button>
                            <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="021">
                                <i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const datosEdicion = <?php echo json_encode($registro_data ?? []); ?>;

function cargarDatosEdicion() {
    if (!datosEdicion || Object.keys(datosEdicion).length === 0) return;

    for (const key in datosEdicion) {
        const val = datosEdicion[key];
        const els = document.querySelectorAll(`[name="${key}"], [name="${key}[]"]`);
        
        els.forEach(el => {
            if (el.type === 'checkbox' || el.type === 'radio') {
                if (Array.isArray(val)) {
                    if (val.includes(el.value)) el.checked = true;
                } else if (el.value === val) {
                    el.checked = true;
                }
            } else {
                el.value = val;
            }
        });
    }

    // Restaurar firmas en los Canvas
    if (datosEdicion.firma_inspector) {
        const img = new Image();
        img.src = datosEdicion.firma_inspector;
        img.onload = () => {
            const canvas = document.getElementById('canvasInspector');
            canvas.getContext('2d').drawImage(img, 0, 0);
        };
    }
    if (datosEdicion.firma_propietario) {
        const img2 = new Image();
        img2.src = datosEdicion.firma_propietario;
        img2.onload = () => {
            const canvas2 = document.getElementById('canvasPropietario');
            canvas2.getContext('2d').drawImage(img2, 0, 0);
        };
    }
}

function obtenerGPS() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            document.getElementById('coordenadas').value = position.coords.latitude.toFixed(6) + ", " + position.coords.longitude.toFixed(6);
        }, () => alert("No se pudo obtener la ubicación GPS."));
    } else {
        alert("La geolocalización no es compatible.");
    }
}

// Motor de Cálculo Automático Adaptado a Radio Buttons
function calcularCalificaciones() {
    const pesosBloques = { 1: 0.10, 2: 0.12, 3: 0.20, 4: 0.25, 5: 0.33 };
    let puntajeTotalGlobal = 0;
    let hayInaceptable = false;

    for (let b = 1; b <= 5; b++) {
        const radiosChecked = document.querySelectorAll(`.eval-item[data-block="${b}"]:checked`);
        let totalItems = 4;
        if (b === 2) totalItems = 2;
        if (b === 3 || b === 4) totalItems = 4;
        if (b === 5) totalItems = 6;

        let countA = 0, countAR = 0, countDes = 0;

        radiosChecked.forEach(rad => {
            const val = rad.value;
            if (val === 'A') countA++;
            else if (val === 'AR') countAR++;
            else if (val === 'I') {
                countDes++;
                hayInaceptable = true;
            }
        });

        document.getElementById(`fav-${b}`).innerText = countA;
        document.getElementById(`ar-${b}`).innerText = countAR;
        document.getElementById(`des-${b}`).innerText = countDes;

        let puntosBloque = (countA * 1.0) + (countAR * 0.5);
        let pctBloque = (totalItems > 0) ? (puntosBloque / totalItems) * 100 : 100;

        document.getElementById(`pct-${b}`).innerText = pctBloque.toFixed(1) + '%';
        puntajeTotalGlobal += pctBloque * pesosBloques[b];
    }

    let cumplimientoFinal = puntajeTotalGlobal;
    document.getElementById('total-cumplimiento-val').innerText = cumplimientoFinal.toFixed(1) + '%';
    document.getElementById('inputPorcentajeTotal').value = cumplimientoFinal.toFixed(1);

    const lblConcepto = document.getElementById('concepto-emitido-txt');
    const inputConcepto = document.getElementById('inputConceptoSanitario');

    if (hayInaceptable || cumplimientoFinal < 59.9) {
        lblConcepto.innerText = "DESFAVORABLE";
        lblConcepto.className = "fw-bold text-danger";
        inputConcepto.value = "DESFAVORABLE";
    } else if (cumplimientoFinal >= 60 && cumplimientoFinal <= 89.9) {
        lblConcepto.innerText = "FAVORABLE CON REQUERIMIENTOS";
        lblConcepto.className = "fw-bold text-warning";
        inputConcepto.value = "FAVORABLE CON REQUERIMIENTOS";
    } else {
        lblConcepto.innerText = "FAVORABLE";
        lblConcepto.className = "fw-bold text-success";
        inputConcepto.value = "FAVORABLE";
    }
}

async function guardarBorrador24h(esExportacion = false) {
    const form = document.getElementById('formInspeccionAlimentos');
    
    const canvasInsp = document.getElementById('canvasInspector');
    const canvasProp = document.getElementById('canvasPropietario');
    if (canvasInsp) document.getElementById('inputFirmaInspector').value = canvasInsp.toDataURL('image/png');
    if (canvasProp) document.getElementById('inputFirmaPropietario').value = canvasProp.toDataURL('image/png');

    const formData = new FormData(form);
    const dataObj = {};
    formData.forEach((value, key) => { dataObj[key] = value; });

    const payload = {
        id: dataObj.id || null,
        formato: dataObj.formato || '021',
        acta_numero: dataObj.acta_numero || '0001',
        nombre_establecimiento: dataObj.razon_social || dataObj.nombre_comercial || 'Establecimiento sin nombre',
        nombre_inspector: dataObj.inspector_nombre || 'Inspector de Sanidad',
        calificacion_total: dataObj.porcentaje_total || '0.0',
        firma_inspector_b64: dataObj.firma_inspector || '',
        fecha_visita: dataObj.fecha_visita || new Date().toISOString().split('T')[0],
        datos_json: JSON.stringify(dataObj)
    };

    try {
        const response = await fetch('../guardar_inspeccion_unificado.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const resultado = await response.json();

        if (resultado.success) {
            if (!esExportacion) {
                alert('¡Formulario guardado exitosamente en el panel principal!');
                window.location.href = '../OBSSanidad.php?modulo=home';
            }
        } else {
            alert('Hubo un error al guardar en la base de datos: ' + (resultado.error || 'Desconocido'));
        }
    } catch (error) {
        console.error('Error de red al guardar:', error);
        if (typeof guardarRegistroLocalDB === 'function') {
            await guardarRegistroLocalDB({
                id: 'cola-' + Date.now(),
                endpoint_sincronizacion: 'unificado',
                ...payload
            });
            if (!esExportacion) {
                alert('Sin conexión a internet. El formato se ha guardado localmente en el navegador.');
            }
        }
    }
}

function configurarCanvas(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    const ctx = canvas.getContext('2d');
    let dibujando = false;

    function obtenerPos(e) {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.clientX || (e.touches ? e.touches[0].clientX : 0);
        const clientY = e.clientY || (e.touches ? e.touches[0].clientY : 0);
        return { x: clientX - rect.left, y: clientY - rect.top };
    }

    canvas.addEventListener('mousedown', (e) => { dibujando = true; const p = obtenerPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
    canvas.addEventListener('mousemove', (e) => { if (!dibujando) return; const p = obtenerPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); });
    canvas.addEventListener('mouseup', () => dibujando = false);
    canvas.addEventListener('mouseleave', () => dibujando = false);

    canvas.addEventListener('touchstart', (e) => { dibujando = true; const p = obtenerPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); e.preventDefault(); });
    canvas.addEventListener('touchmove', (e) => { if (!dibujando) return; const p = obtenerPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); e.preventDefault(); });
    canvas.addEventListener('touchend', () => dibujando = false);
}

function limpiarCanvas(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
}

document.addEventListener('DOMContentLoaded', function() {
    configurarCanvas('canvasInspector');
    configurarCanvas('canvasPropietario');

    document.querySelectorAll('.eval-item').forEach(el => {
        el.addEventListener('change', calcularCalificaciones);
    });

    // Cargar datos si estamos editando
    cargarDatosEdicion();
    calcularCalificaciones();

    if (new URLSearchParams(window.location.search).get('anexo') === '1') {
        cargarUltimaInspeccionAnexo();
    }

    document.getElementById('formInspeccionAlimentos').addEventListener('submit', function(e) {
        document.getElementById('inputFirmaInspector').value = document.getElementById('canvasInspector').toDataURL('image/png');
        document.getElementById('inputFirmaPropietario').value = document.getElementById('canvasPropietario').toDataURL('image/png');
    });
});

async function cargarUltimaInspeccionAnexo() {
    if (document.getElementById('ultima_inspeccion_fecha').value
        || document.querySelector('[name="ultima_inspeccion_concepto"]:checked')
        || document.getElementById('ultima_inspeccion_porcentaje').value) return;

    try {
        const contexto = JSON.parse(sessionStorage.getItem('contexto_anexo_establecimiento') || 'null');
        if (!contexto?.clave) return;
        const rootPath = window.location.pathname.toLowerCase().includes('/formatos/') ? '../' : '';
        const token = localStorage.getItem('token') || '';
        const response = await fetch(`${rootPath}api/anexos.php?clave=${encodeURIComponent(contexto.clave)}`, {
            headers: { Authorization: `Bearer ${token}` },
            cache: 'no-store'
        });
        const result = await response.json();
        if (!response.ok || !result.success || !Array.isArray(result.registros) || !result.registros.length) return;

        const ultimo = result.registros[result.registros.length - 1];
        let datos = ultimo.datos_json || {};
        if (typeof datos === 'string') datos = JSON.parse(datos);
        const fecha = ultimo.fecha_visita || datos.fecha_visita || '';
        const concepto = datos.concepto_sanitario || datos.ultima_inspeccion_concepto || '';
        const porcentaje = datos.porcentaje_total || datos.porcentaje_cumplimiento_total || datos.ultima_inspeccion_porcentaje || '';
        if (fecha) document.getElementById('ultima_inspeccion_fecha').value = fecha;
        if (concepto) {
            const opcion = document.querySelector(`[name="ultima_inspeccion_concepto"][value="${CSS.escape(concepto)}"]`);
            if (opcion) opcion.checked = true;
        }
        if (porcentaje !== '') document.getElementById('ultima_inspeccion_porcentaje').value = String(porcentaje).replace('%', '').replace(',', '.');
    } catch (error) {
        console.warn('No se pudo recuperar el concepto de la última inspección del anexo:', error);
    }
}
</script>
<script src="../assets/js/guardar-actas.js"></script>
</body>
</html>