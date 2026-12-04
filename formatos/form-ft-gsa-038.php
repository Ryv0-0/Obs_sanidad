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
    $stmt = $pdo->query("SELECT MAX(CAST(acta_numero AS UNSIGNED)) AS ultimo_acta FROM actas_ft_gsa_038");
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
    <title>FT-GSA-038 - Observatorio de Sanidad Municipal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css">
    <style>
        body { background-color: #F1F5F9; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; color: #1E293B; }
        .form-card-custom { background: #ffffff; border-radius: 16px; border: 1px solid #E2E8F0; box-shadow: 0 4px 20px rgba(20, 59, 110, 0.08); }
        .form-header-custom { background-color: #143B6E; color: #ffffff; border-radius: 16px 16px 0 0; padding: 20px 25px; }
        .section-title { color: #143B6E; font-weight: 700; font-size: 1.15rem; border-bottom: 2px solid #E2E8F0; padding-bottom: 8px; margin-top: 30px; margin-bottom: 20px; }
        .block-title { background-color: #143B6E; color: #ffffff; font-weight: 700; padding: 10px 15px; border-radius: 8px; margin-top: 25px; margin-bottom: 10px; font-size: 0.95rem; text-transform: uppercase; }
        .subblock-title { background-color: #CBD5E1; color: #0F172A; font-weight: 700; padding: 8px 12px; border-radius: 6px; font-size: 0.88rem; text-transform: uppercase; }
        .form-label { font-weight: 600; color: #143B6E; font-size: 0.88rem; }
        .form-control, .form-select { background-color: #F8FAFC !important; border: 1.5px solid #CBD5E1 !important; border-radius: 10px !important; padding: 8px 12px; color: #1E293B !important; font-size: 0.9rem; }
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
                        <h4 class="m-0 fw-bold"><i class="fa-solid fa-utensils me-2"></i>FT-GSA-038: Acta de Inspección Sanitaria con Enfoque de Riesgo</h4>
                        <p class="m-0 small text-light opacity-75">Ventas de Alimentos y Bebidas en la Vía Pública</p>
                    </div>
                    <span class="badge bg-light text-dark px-3 py-2 fw-bold" style="color: #143B6E !important;">Alcaldía de El Carmen de Viboral</span>
                </div>
                
                <div class="card-body p-4 p-md-5">
                    <form action="../plantillas/plantilla_acta_038_pdf.php" method="POST" id="formInspeccionViaPublica" target="_blank">
                        <input type="hidden" name="formato" value="ft-gsa-038">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

                        <!-- DATOS PRINCIPALES DEL ACTA -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label for="ciudad" class="form-label">CIUDAD *</label>
                                <input type="text" class="form-control" id="ciudad" name="ciudad" value="El Carmen de Viboral" required>
                            </div>
                            <div class="col-md-3">
                                <label for="fecha_visita" class="form-label">FECHA *</label>
                                <input type="date" class="form-control" id="fecha_visita" name="fecha_visita" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="acta_numero" class="form-label">ACTA N° *</label>
                                <input type="text" class="form-control bg-light fw-bold text-primary" id="acta_numero" name="acta_numero" value="<?php echo $acta_numero_val; ?>" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="entidad_territorial" class="form-label">ENTIDAD TERRITORIAL DE SALUD *</label>
                                <input type="text" class="form-control" id="entidad_territorial" name="entidad_territorial" value="Dirección Local de Salud" required>
                            </div>
                        </div>

                        <!-- TIPO DE ESTABLECIMIENTO -->
                        <div class="card p-3 mb-4 bg-light border">
                            <label class="form-label fw-bold mb-2">TIPO DE ESTABLECIMIENTO *</label>
                            <div class="row g-2">
                                <div class="col-md-6 col-lg-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_establecimiento" id="tipo_fijo" value="Puesto fijo o Estacionario" checked>
                                        <label class="form-check-label small" for="tipo_fijo">Puesto fijo o Estacionario</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_establecimiento" id="tipo_fijo_prep" value="Estacionario con preparación de alimentos">
                                        <label class="form-check-label small" for="tipo_fijo_prep">Estacionario con preparación</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_establecimiento" id="tipo_movil" value="Puesto móvil o Ambulante">
                                        <label class="form-check-label small" for="tipo_movil">Puesto móvil o Ambulante</label>
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="tipo_establecimiento" id="tipo_movil_prep" value="Ambulante con preparación de alimentos">
                                        <label class="form-check-label small" for="tipo_movil_prep">Ambulante con preparación</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- I. IDENTIFICACIÓN DEL ESTABLECIMIENTO Y PROPIETARIO -->
                        <h5 class="section-title"><i class="fa-solid fa-store me-2"></i>IDENTIFICACIÓN DEL ESTABLECIMIENTO Y RESPONSABLE</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE DEL PUESTO / RAZÓN SOCIAL *</label>
                                <input type="text" class="form-control" name="puesto_nombre" id="puesto_nombre" required placeholder="Ej: Comidas Rápidas El Parque">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">DIRECCIÓN (Solo para puestos fijos o estacionarios)</label>
                                <input type="text" class="form-control" name="puesto_direccion" placeholder="Ej: Calle 29 # 30-12">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">UBICACIÓN PUESTO MÓVIL / SITIOS QUE MÁS FRECUENTA</label>
                                <input type="text" class="form-control" name="puesto_ubicacion_movil" placeholder="Ej: Parque Principal Lado Oriental">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">DEPARTAMENTO</label>
                                <input type="text" class="form-control" name="puesto_departamento" value="Antioquia">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">MUNICIPIO</label>
                                <input type="text" class="form-control" name="puesto_municipio" value="El Carmen de Viboral">
                            </div>

                            <!-- ZONA / SECTOR -->
                            <div class="col-md-4">
                                <label class="form-label">TIPO ZONA DE UBICACIÓN</label>
                                <select class="form-select" name="zona_tipo">
                                    <option value="Barrio" selected>Barrio</option>
                                    <option value="Vereda">Vereda</option>
                                    <option value="Comuna">Comuna</option>
                                    <option value="Localidad">Localidad</option>
                                    <option value="Sector">Sector</option>
                                    <option value="Corregimiento">Corregimiento</option>
                                    <option value="Caserio">Caserío</option>
                                    <option value="UPZ">UPZ</option>
                                    <option value="Otro">Otro</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NOMBRE DE LA ZONA / BARRIO / VEREDA</label>
                                <input type="text" class="form-control" name="zona_nombre" placeholder="Ej: Centro / Campo Alegre">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">ESPECIFIQUE SI ES OTRO</label>
                                <input type="text" class="form-control" name="zona_otro" placeholder="Detalle si eligió Otro">
                            </div>

                            <!-- PROPIETARIO Y DOCUMENTO -->
                            <div class="col-md-6">
                                <label class="form-label">NOMBRE DEL PROPIETARIO *</label>
                                <input type="text" class="form-control" name="vendedor_nombre" required placeholder="Nombre completo">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">TIPO DOC. *</label>
                                <select class="form-select" name="vendedor_tipo_doc" required>
                                    <option value="C.C." selected>C.C.</option>
                                    <option value="C.E.">C.E.</option>
                                    <option value="NIT">NIT</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">NÚMERO DE DOCUMENTO *</label>
                                <input type="text" class="form-control" name="vendedor_num_doc" required placeholder="N° Documento">
                            </div>

                            <!-- NOTIFICACIÓN Y DATOS ADICIONALES -->
                            <div class="col-md-6">
                                <label class="form-label">DIRECCIÓN DE NOTIFICACIÓN</label>
                                <input type="text" class="form-control" name="notificacion_direccion" placeholder="Dirección para envío de notificaciones">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">DEPTO NOTIFICACIÓN</label>
                                <input type="text" class="form-control" name="notificacion_depto" value="Antioquia">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">MUNICIPIO NOTIFICACIÓN</label>
                                <input type="text" class="form-control" name="notificacion_municipio" value="El Carmen de Viboral">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">HORARIO Y DÍAS DE FUNCIONAMIENTO</label>
                                <input type="text" class="form-control" name="horario_funcionamiento" placeholder="Ej: Mar-Dom 05:00 PM - 11:00 PM">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">N° TRABAJADORES</label>
                                <input type="number" class="form-control" name="numero_trabajadores" value="1" min="1">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">TELÉFONO</label>
                                <input type="tel" class="form-control" name="vendedor_telefono" placeholder="Teléfono de contacto">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">CORREO ELECTRÓNICO</label>
                                <input type="email" class="form-control" name="vendedor_email" placeholder="correo@dominio.com">
                            </div>
                        </div>

                        <!-- DATOS DE ÚLTIMA INSPECCIÓN Y MOTIVO DE VISITA -->
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <div class="card p-3 h-100 border">
                                    <label class="form-label fw-bold mb-2">ANTECEDENTES DE ÚLTIMA INSPECCIÓN</label>
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label small">FECHA ÚLTIMA</label>
                                            <input type="date" class="form-control form-control-sm" name="ultima_inspeccion_fecha">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">% CUMPLIMIENTO</label>
                                            <input type="text" class="form-control form-control-sm" name="ultima_inspeccion_pct" placeholder="% anterior">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">CONCEPTO ANTERIOR</label>
                                            <select class="form-select form-select-sm" name="ultima_inspeccion_concepto">
                                                <option value="">-- Seleccione --</option>
                                                <option value="FAVORABLE">FAVORABLE</option>
                                                <option value="FAVORABLE CON REQUERIMIENTOS">FAVORABLE C. R.</option>
                                                <option value="DESFAVORABLE">DESFAVORABLE</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card p-3 h-100 border">
                                    <label class="form-label fw-bold mb-2">MOTIVO DE LA VISITA *</label>
                                    <select class="form-select" name="motivo_visita" required>
                                        <option value="PROGRAMACIÓN" selected>PROGRAMACIÓN</option>
                                        <option value="SOLICITUD DEL INTERESADO">SOLICITUD DEL INTERESADO</option>
                                        <option value="ASOCIADA A PETICIONES, QUEJAS Y RECLAMOS">ASOCIADA A PQR</option>
                                        <option value="SOLICITUD OFICIAL">SOLICITUD OFICIAL</option>
                                        <option value="EVENTO DE INTERÉS EN SALUD PÚBLICA">EVENTO DE INTERÉS EN SALUD PÚBLICA</option>
                                        <option value="SOLICITUD DE PRÁCTICA DE PRUEBAS/PROCESOS SANCIONATORIOS">SOLICITUD DE PRÁCTICA DE PRUEBAS / SANCIONATORIOS</option>
                                        <option value="OTRO">OTRO</option>
                                    </select>
                                    <input type="text" class="form-control form-control-sm mt-2" name="motivo_visita_otro" placeholder="Especificar si eligió OTRO">
                                </div>
                            </div>
                        </div>

                        <!-- EVALUACIÓN SANITARIA Y HALLAZGOS -->
                        <h5 class="section-title"><i class="fa-solid fa-list-check me-2"></i>EVALUACIÓN SANITARIA Y HALLAZGOS</h5>
                        <p class="text-muted small">Leyenda de Calificación: <strong>A</strong> = Aceptable, <strong>AR</strong> = Aceptable con Requerimiento, <strong>I</strong> = Inaceptable / Crítico (C).</p>

                        <!-- BLOQUE 1 -->
                        <div class="block-title">1. LOCALIZACIÓN Y MANTENIMIENTO DEL PUESTO DE VENTA Y SUS ALREDEDORES (VALOR BLOQUE: 18%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 45%;">ASPECTO A EVALUAR Y NORMATIVIDAD</th>
                                       <th style="width: 6%;">A</th>
                                       <th style="width: 6%;">AR</th>
                                       <th style="width: 6%;">I</th>
                                       <th style="width: 37%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.1 Localización y alrededores. (Max: 7 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art.1; 2b; 14; 18; 19; 40. Res. 2674/2013 Art. 6 Num 1.1; 1.3, Art. 31 Num 1; 2.)</span>
                                           <div class="small text-muted mt-1">Ubicado en sitio seco, no inundable, alejado de focos de insalubridad. Perímetro de 2m limpio, sin basuras ni aguas estancadas.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="A" data-pts="7" class="form-check-input eval-item" data-block="1" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="AR" data-pts="3.5" class="form-check-input eval-item" data-block="1"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_1" value="I" data-pts="0" class="form-check-input eval-item" data-block="1"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_1_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.2 Estructura física y condiciones de mantenimiento. (Max: 6 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art.13. Res. 2674/2013 Art. 6 Num 2.1; 2.7.)</span>
                                           <div class="small text-muted mt-1">Materiales sólidos, resistentes y en buen estado. Su diseño impide la entrada de lluvia y contaminantes.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="A" data-pts="6" class="form-check-input eval-item" data-block="1" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="AR" data-pts="3" class="form-check-input eval-item" data-block="1"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_2" value="I" data-pts="0" class="form-check-input eval-item" data-block="1"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_1_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="1">
                                       <td>
                                           <strong>1.3 Acceso a Servicio sanitario. (Max: 5 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art.15. Res. 2674/2013 Art.7 Num 6.1; 6.2.)</span>
                                           <div class="small text-muted mt-1">Acceso cercano a servicio sanitario (baño y lavamanos) para el personal manipulador-vendedor.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="A" data-pts="5" class="form-check-input eval-item" data-block="1" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="AR" data-pts="2.5" class="form-check-input eval-item" data-block="1"></td>
                                       <td class="text-center"><input type="radio" name="eval_1_3" value="I" data-pts="0" class="form-check-input eval-item" data-block="1"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_1_3" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-1" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-1" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-1" class="text-danger">0</span></div>
                                <div class="col-md-3">Puntaje Bloque (18 pts): <span id="pct-1" class="text-primary">18.0 pts</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 2 -->
                        <div class="block-title">2. SUPERFICIES, EQUIPOS Y UTENSILIOS (VALOR BLOQUE: 15%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 45%;">ASPECTO A EVALUAR Y NORMATIVIDAD</th>
                                       <th style="width: 6%;">A</th>
                                       <th style="width: 6%;">AR</th>
                                       <th style="width: 6%;">I</th>
                                       <th style="width: 37%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="2">
                                       <td>
                                           <strong>2.1 Equipos y utensilios. (Max: 7 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 16; 26; 28; 29. Res. 2674/2013 Art. 8; 9.)</span>
                                           <div class="small text-muted mt-1">Dispone de refrigeración o recipientes isotérmicos. Equipos para mantener caliente (&gt;60°C). Utensilios en buen estado.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="A" data-pts="7" class="form-check-input eval-item" data-block="2" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="AR" data-pts="3.5" class="form-check-input eval-item" data-block="2"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_1" value="I" data-pts="0" class="form-check-input eval-item" data-block="2"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_2_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="2">
                                       <td>
                                           <strong>2.2 Superficies de contacto con el alimento. (Max: 8 pts)</strong>
                                           <span class="legal-text">(Res. 2674/2013, Art. 8; Art. 9. Num 1, 2, 3.)</span>
                                           <div class="small text-muted mt-1">Superficies lisas, lavables, no porosas, sin grietas y de fácil desinfección. No desprenden residuos.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="A" data-pts="8" class="form-check-input eval-item" data-block="2" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="AR" data-pts="4" class="form-check-input eval-item" data-block="2"></td>
                                       <td class="text-center"><input type="radio" name="eval_2_2" value="I" data-pts="0" class="form-check-input eval-item" data-block="2"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_2_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-2" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-2" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-2" class="text-danger">0</span></div>
                                <div class="col-md-3">Puntaje Bloque (15 pts): <span id="pct-2" class="text-primary">15.0 pts</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 3 -->
                        <div class="block-title">3. PERSONAL MANIPULADOR DE ALIMENTOS (VALOR BLOQUE: 15%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 45%;">ASPECTO A EVALUAR Y NORMATIVIDAD</th>
                                       <th style="width: 6%;">A</th>
                                       <th style="width: 6%;">AR</th>
                                       <th style="width: 6%;">I</th>
                                       <th style="width: 37%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="3">
                                       <td>
                                           <strong>3.1 Estado de salud y reconocimiento médico. (Max: 5 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 7. Res. 2674/2013 Art 11.)</span>
                                           <div class="small text-muted mt-1">Sin afecciones ni síntomas transmisibles. Certificado médico vigente (último año).</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="A" data-pts="5" class="form-check-input eval-item" data-block="3" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="AR" data-pts="2.5" class="form-check-input eval-item" data-block="3"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_1" value="I" data-pts="0" class="form-check-input eval-item" data-block="3"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_3_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="3">
                                       <td>
                                           <strong>3.2 Presentación personal y prácticas higiénicas. (Max: 5 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 3; 4; 5; 6; 8. Res. 2674/2013 Art. 14.)</span>
                                           <div class="small text-muted mt-1">Vestimenta clara y limpia. Uñas cortas, sin joyas, lavado constante de manos.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="A" data-pts="5" class="form-check-input eval-item" data-block="3" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="AR" data-pts="2.5" class="form-check-input eval-item" data-block="3"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_2" value="I" data-pts="0" class="form-check-input eval-item" data-block="3"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_3_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="3">
                                       <td>
                                           <strong>3.3 Capacitación en manipulación higiénica. (Max: 5 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 9. Res. 2674/2013 Art. 12.)</span>
                                           <div class="small text-muted mt-1">Certificado de capacitación en manipulación de alimentos. Demuestra conocimientos prácticos.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="A" data-pts="5" class="form-check-input eval-item" data-block="3" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="AR" data-pts="2.5" class="form-check-input eval-item" data-block="3"></td>
                                       <td class="text-center"><input type="radio" name="eval_3_3" value="I" data-pts="0" class="form-check-input eval-item" data-block="3"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_3_3" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-3" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-3" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-3" class="text-danger">0</span></div>
                                <div class="col-md-3">Puntaje Bloque (15 pts): <span id="pct-3" class="text-primary">15.0 pts</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 4 -->
                        <div class="block-title">4. REQUISITOS DE PREPARACIÓN, SERVIDO, CONSERVACIÓN, ALMACENAMIENTO Y VENTA DE PRODUCTOS (VALOR BLOQUE: 18%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 45%;">ASPECTO A EVALUAR Y NORMATIVIDAD</th>
                                       <th style="width: 6%;">A</th>
                                       <th style="width: 6%;">AR</th>
                                       <th style="width: 6%;">I</th>
                                       <th style="width: 37%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.1 Manejo, conservación, almacenamiento y venta de productos. (Max: 9 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 24; 25. Res. 2674/2013 Art.16; 27.)</span>
                                           <div class="small text-muted mt-1">Materias primas de proveedores autorizados. Protección con vitrinas. Separación de alimentos crudos/cocidos.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="A" data-pts="9" class="form-check-input eval-item" data-block="4" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="AR" data-pts="4.5" class="form-check-input eval-item" data-block="4"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_1" value="I" data-pts="0" class="form-check-input eval-item" data-block="4"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_4_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="4">
                                       <td>
                                           <strong>4.2 Operaciones de preparación y servido de alimentos. (Max: 9 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 26; 30. Res. 2674/2013 Art. 31.)</span>
                                           <div class="small text-muted mt-1">Lavado de hortalizas y frutas. Cocción adecuada. Servido con utensilios o desechables de un solo uso.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="A" data-pts="9" class="form-check-input eval-item" data-block="4" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="AR" data-pts="4.5" class="form-check-input eval-item" data-block="4"></td>
                                       <td class="text-center"><input type="radio" name="eval_4_2" value="I" data-pts="0" class="form-check-input eval-item" data-block="4"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_4_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-4" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-4" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-4" class="text-danger">0</span></div>
                                <div class="col-md-3">Puntaje Bloque (18 pts): <span id="pct-4" class="text-primary">18.0 pts</span></div>
                            </div>
                        </div>

                        <!-- BLOQUE 5 -->
                        <div class="block-title">5. HIGIENE AMBIENTAL Y SANITARIA (VALOR BLOQUE: 34%)</div>
                        <div class="table-responsive">
                            <table class="table table-custom align-middle">
                               <thead>
                                   <tr>
                                       <th style="width: 45%;">ASPECTO A EVALUAR Y NORMATIVIDAD</th>
                                       <th style="width: 6%;">A</th>
                                       <th style="width: 6%;">AR</th>
                                       <th style="width: 6%;">I</th>
                                       <th style="width: 37%;">HALLAZGOS</th>
                                   </tr>
                               </thead>
                               <tbody>
                                   <tr data-block="5">
                                       <td>
                                           <strong>5.1 Suministro, utilización y manejo del agua potable. (Max: 9 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 15; 20; 21. Res. 2674/2013 Art. 6.)</span>
                                           <div class="small text-muted mt-1">Suministro o depósito limpio de agua potable (&ge;20L) elevado, con tapa y canilla dispensadora.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="A" data-pts="9" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="AR" data-pts="4.5" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_1" value="I" data-pts="0" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_5_1" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td>
                                           <strong>5.2 Residuos líquidos. (Max: 6 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 15; 23. Res. 2674/2013 Art 6.)</span>
                                           <div class="small text-muted mt-1">Recolección de aguas en recipientes tapados. Sin acumulación ni vertimiento directo en la vía pública.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="A" data-pts="6" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="AR" data-pts="3" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_2" value="I" data-pts="0" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_5_2" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td>
                                           <strong>5.3 Residuos sólidos. (Max: 5 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 15; 22. Res. 2674/2013 Art 6.)</span>
                                           <div class="small text-muted mt-1">Caneca sanitaria con bolsa y tapa. Eliminación frecuente de basuras evitando lixiviados.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_5_3" value="A" data-pts="5" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_3" value="AR" data-pts="2.5" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_3" value="I" data-pts="0" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_5_3" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td>
                                           <strong>5.4 Control de plagas. (Max: 7 pts)</strong>
                                           <span class="legal-text">(Res. 2674/2013 Art. 26 Num 3, Art 31, Art 32 Num 7.)</span>
                                           <div class="small text-muted mt-1">Ausencia de plagas o evidencias de éstas. Estructura protegida contra el ingreso de insectos y roedores.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_5_4" value="A" data-pts="7" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_4" value="AR" data-pts="3.5" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_4" value="I" data-pts="0" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_5_4" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                                   <tr data-block="5">
                                       <td>
                                           <strong>5.5 Limpieza y desinfección. (Max: 7 pts)</strong>
                                           <span class="legal-text">(Res. 604/1993 Art. 13; 17; 19; 28. Res. 2674/2013 Art 6 Num 2.4.)</span>
                                           <div class="small text-muted mt-1">Puesto limpio, ordenado, insumos de desinfección rotulados y almacenados adecuadamente.</div>
                                       </td>
                                       <td class="text-center"><input type="radio" name="eval_5_5" value="A" data-pts="7" class="form-check-input eval-item" data-block="5" checked></td>
                                       <td class="text-center"><input type="radio" name="eval_5_5" value="AR" data-pts="3.5" class="form-check-input eval-item" data-block="5"></td>
                                       <td class="text-center"><input type="radio" name="eval_5_5" value="I" data-pts="0" class="form-check-input eval-item" data-block="5"></td>
                                       <td><textarea class="form-control form-control-sm" name="obs_5_5" rows="2" placeholder="Describa el hallazgo..."></textarea></td>
                                   </tr>
                               </tbody>
                            </table>
                        </div>
                        <div class="summary-box">
                            <div class="row text-center fw-bold">
                                <div class="col-md-3">Favorables (A): <span id="fav-5" class="text-success">0</span></div>
                                <div class="col-md-3">Requerimientos (AR): <span id="ar-5" class="text-warning">0</span></div>
                                <div class="col-md-3">Desfavorables (I): <span id="des-5" class="text-danger">0</span></div>
                                <div class="col-md-3">Puntaje Bloque (34 pts): <span id="pct-5" class="text-primary">34.0 pts</span></div>
                            </div>
                        </div>

                        <!-- II. CONCEPTO SANITARIO GLOBAL -->
                        <h5 class="section-title"><i class="fa-solid fa-square-poll-vertical me-2"></i>II. CONCEPTO SANITARIO Y CALIFICACIÓN GLOBAL</h5>
                        <div class="card bg-light border p-4 mb-4">
                            <div class="row align-items-center text-center">
                                <div class="col-md-6 mb-3 mb-md-0 border-end">
                                    <h6 class="text-muted fw-bold">PORCENTAJE DE CUMPLIMIENTO TOTAL</h6>
                                    <h2 id="total-cumplimiento-val" class="fw-bold text-primary display-5">100.0%</h2>
                                    <input type="hidden" name="porcentaje_total" id="inputPorcentajeTotal">
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted fw-bold">CONCEPTO SANITARIO EMITIDO</h6>
                                    <h3 id="concepto-emitido-txt" class="fw-bold text-success">FAVORABLE</h3>
                                    <input type="hidden" name="concepto_sanitario" id="inputConceptoSanitario">
                                    <div class="small text-muted mt-2">
                                        FAVORABLE: 90-100% | FAVORABLE CON REQ: 60-89,9% | DESFAVORABLE: &lt;59,9%
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- III. RELACIÓN DE MUESTRAS TOMADAS -->
                        <h5 class="section-title"><i class="fa-solid fa-vial me-2"></i>III. RELACIÓN DE LAS MUESTRAS TOMADAS EN EL ESTABLECIMIENTO</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">NÚMERO TOTAL DE MUESTRAS TOMADAS</label>
                                <input type="number" class="form-control" name="muestras_total_tomadas" value="0" min="0">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NÚMERO DEL ACTA DE TOMA DE MUESTRAS</label>
                                <input type="text" class="form-control" name="muestras_num_acta" placeholder="N° de acta si aplica">
                            </div>
                        </div>

                        <!-- IV, V, VI. REQUISITOS Y OBSERVACIONES -->
                        <h5 class="section-title"><i class="fa-solid fa-pen-to-square me-2"></i>IV, V, VI. REQUISITOS Y OBSERVACIONES</h5>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">IV. REQUISITOS SANITARIOS</label>
                                <textarea class="form-control" name="requerimientos_sanitarios" rows="2" placeholder="Se debe ajustar el establecimiento a la normatividad sanitaria vigente corrigiendo los hallazgos registrados..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">V. APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD</label>
                                <div class="row g-2 align-items-center">
                                    <div class="col-auto">
                                        <select class="form-select" name="medida_seguridad_aplica" id="medidaSeguridadSelect">
                                            <option value="NO" selected>No</option>
                                            <option value="SI">Sí</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <input type="text" class="form-control" name="medida_seguridad_cual" placeholder="Cuál medida sanitaria de seguridad aplica...">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">VI. OBSERVACIONES (POR PARTE DE LA AUTORIDAD SANITARIA)</label>
                                <textarea class="form-control" name="observaciones_autoridad" rows="3" placeholder="Observaciones del funcionario de salud..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">VI. OBSERVACIONES (POR PARTE DEL ESTABLECIMIENTO)</label>
                                <textarea class="form-control" name="observaciones_establecimiento" rows="3" placeholder="Observaciones o descargos del responsable..."></textarea>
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

                        <!-- BLOQUE 1 DE FIRMAS: FUNCIONARIOS QUE REALIZAN LA VISITA -->
                        <div class="subblock-title mb-3"><i class="fa-solid fa-user-shield me-2"></i>POR PARTE DE LOS FUNCIONARIOS QUE REALIZAN LA VISITA</div>
                        <div class="row g-4 mb-4">
                            <!-- FUNCIONARIO 1 -->
                            <div class="col-md-6">
                                <div class="card border p-3 h-100">
                                    <h6 class="fw-bold text-primary mb-3" style="font-size: 0.82rem;">FUNCIONARIO 1 *</h6>
            
                                    <div class="text-center mb-3">
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasInspector" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasInspector')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_inspector" id="inputFirmaInspector">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE *</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_nombre" placeholder="Nombre completo del funcionario" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA *</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_cedula" placeholder="N° de cédula" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO *</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_cargo" placeholder="Cargo que desempeña" required>  
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">INSTITUCIÓN *</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector_institucion" value="Dirección Local de Salud - Alcaldía de El Carmen de Viboral" required>
                                    </div>
                                </div>
                            </div>

                            <!-- FUNCIONARIO 2 (OPCIONAL) -->
                            <div class="col-md-6">
                                <div class="card border p-3 h-100">
                                    <h6 class="fw-bold text-secondary mb-3" style="font-size: 0.82rem;">FUNCIONARIO 2 (OPCIONAL)</h6>
            
                                    <div class="text-center mb-3">
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasInspector2" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasInspector2')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_inspector2" id="inputFirmaInspector2">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector2_nombre" placeholder="Nombre del segundo funcionario">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector2_cedula" placeholder="N° de cédula">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector2_cargo" placeholder="Cargo del segundo funcionario">  
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">INSTITUCIÓN</label>
                                        <input type="text" class="form-control form-control-sm" name="inspector2_institucion" value="Dirección Local de Salud - Alcaldía de El Carmen de Viboral">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BLOQUE 2 DE FIRMAS: POR PARTE DEL ESTABLECIMIENTO -->
                        <div class="subblock-title mb-3"><i class="fa-solid fa-building-user me-2"></i>POR PARTE DEL ESTABLECIMIENTO</div>
                        <div class="row g-4">
                            <!-- RESPONSABLE 1 -->
                            <div class="col-md-6">
                                <div class="card border p-3 h-100">
                                    <h6 class="fw-bold text-primary mb-3" style="font-size: 0.82rem;">RESPONSABLE 1 *</h6>
        
                                    <div class="text-center mb-3">
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasPropietario" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasPropietario')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_propietario" id="inputFirmaPropietario">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE *</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario_nombre" placeholder="Nombre de quien atiende la visita" required>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA *</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario_cedula" placeholder="N° de cédula" required>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO / ROL *</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario_cargo" placeholder="Propietario / Vendedor / Manipulador" required>
                                    </div>
                                </div>
                            </div>

                            <!-- RESPONSABLE 2 (OPCIONAL) -->
                            <div class="col-md-6">
                                <div class="card border p-3 h-100">
                                    <h6 class="fw-bold text-secondary mb-3" style="font-size: 0.82rem;">RESPONSABLE 2 (OPCIONAL)</h6>
        
                                    <div class="text-center mb-3">
                                        <label class="form-label d-block mb-1" style="font-size: 0.75rem;">FIRMA:</label>
                                        <div class="border rounded p-2 bg-white d-inline-block shadow-sm">
                                            <canvas id="canvasPropietario2" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                        </div>
                                        <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasPropietario2')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                        <input type="hidden" name="firma_propietario2" id="inputFirmaPropietario2">
                                    </div>

                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">NOMBRE</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario2_nombre" placeholder="Nombre del segundo responsable">
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CÉDULA</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario2_cedula" placeholder="N° de cédula">
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label mb-1" style="font-size: 0.75rem;">CARGO / ROL</label>
                                        <input type="text" class="form-control form-control-sm" name="propietario2_cargo" placeholder="Cargo o rol del segundo integrante">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BOTONES DE ACCIÓN -->
                        <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                            <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="038">
                                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
                            </button>
                            <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="038">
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

    // Cargar firmas guardadas
    const firmasMap = [
        { key: 'firma_inspector', id: 'canvasInspector' },
        { key: 'firma_inspector2', id: 'canvasInspector2' },
        { key: 'firma_propietario', id: 'canvasPropietario' },
        { key: 'firma_propietario2', id: 'canvasPropietario2' }
    ];

    firmasMap.forEach(f => {
        if (datosEdicion[f.key]) {
            const img = new Image();
            img.src = datosEdicion[f.key];
            img.onload = () => {
                const canvas = document.getElementById(f.id);
                if (canvas) canvas.getContext('2d').drawImage(img, 0, 0);
            };
        }
    });
}

function calcularCalificaciones() {
    let puntajeTotalGlobal = 0;
    let hayInaceptable = false;

    for (let b = 1; b <= 5; b++) {
        const radiosChecked = document.querySelectorAll(`.eval-item[data-block="${b}"]:checked`);

        let countA = 0, countAR = 0, countDes = 0;
        let puntosBloque = 0;

        radiosChecked.forEach(rad => {
            const val = rad.value;
            const pts = parseFloat(rad.getAttribute('data-pts')) || 0;

            if (val === 'A') {
                countA++;
                puntosBloque += pts;
            } else if (val === 'AR') {
                countAR++;
                puntosBloque += pts;
            } else if (val === 'I') {
                countDes++;
                hayInaceptable = true;
            }
        });

        document.getElementById(`fav-${b}`).innerText = countA;
        document.getElementById(`ar-${b}`).innerText = countAR;
        document.getElementById(`des-${b}`).innerText = countDes;
        document.getElementById(`pct-${b}`).innerText = puntosBloque.toFixed(1) + ' pts';

        puntajeTotalGlobal += puntosBloque;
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

function actualizarCamposFirmas() {
    const c1 = document.getElementById('canvasInspector');
    const c2 = document.getElementById('canvasInspector2');
    const c3 = document.getElementById('canvasPropietario');
    const c4 = document.getElementById('canvasPropietario2');

    if (c1) document.getElementById('inputFirmaInspector').value = c1.toDataURL('image/png');
    if (c2) document.getElementById('inputFirmaInspector2').value = c2.toDataURL('image/png');
    if (c3) document.getElementById('inputFirmaPropietario').value = c3.toDataURL('image/png');
    if (c4) document.getElementById('inputFirmaPropietario2').value = c4.toDataURL('image/png');
}

async function guardarBorrador24h(esExportacion = false) {

function configurarCanvas(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    if (!canvas) return;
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
    if (canvas) canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
}

document.addEventListener('DOMContentLoaded', function() {
    configurarCanvas('canvasInspector');
    configurarCanvas('canvasInspector2');
    configurarCanvas('canvasPropietario');
    configurarCanvas('canvasPropietario2');

    document.querySelectorAll('.eval-item').forEach(el => {
        el.addEventListener('change', calcularCalificaciones);
    });

    cargarDatosEdicion();
    calcularCalificaciones();

    document.getElementById('formInspeccionViaPublica').addEventListener('submit', function(e) {
        actualizarCamposFirmas();
    });
});
</script>
<script src="../assets/js/guardar-actas.js"></script>
</body>
</html>