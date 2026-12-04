<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-088.php
 * FORMATO: FT-GSA-088 - FORMULARIO DE INSCRIPCIÃ“N SANITARIA PARA SUJETOS O ESTABLECIMIENTOS CON ACTIVIDADES DE ALMACENAMIENTO, EXPENDIO, PREPARACIÃ“N Y CONSUMO DE ALIMENTOS Y BEBIDAS
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/codificacion_formatos.php';
$idEdicion088 = $_GET['id'] ?? '';
$datosEdicion088 = [];
if ($idEdicion088 !== '') {
    $pdoEdicion088 = getDBConnection();
    $stmtEdicion088 = $pdoEdicion088->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmtEdicion088->execute([':id' => $idEdicion088]);
    $filaEdicion088 = $stmtEdicion088->fetch(PDO::FETCH_ASSOC);
    if ($filaEdicion088 && !empty($filaEdicion088['datos_json'])) {
        $datosEdicion088 = json_decode($filaEdicion088['datos_json'], true) ?: [];
    }
}
?>
<div class="card my-2 p-4 shadow-sm" id="modulo-formulario-acta-088" style="background:#fff;border:1px solid #e2e8f0;border-radius:16px">
    
    <!-- ENCABEZADO OFICIAL -->
    <div class="pb-3 mb-4 text-center text-white" style="background:#143B6E;border-radius:16px 16px 0 0;padding:20px 25px;margin:-24px -24px 20px">
        <span class="badge bg-light text-dark mb-2 px-3 py-1 text-uppercase font-monospace shadow-sm">Formato Oficial FT-GSA-088</span>
        <h3 class="text-white fw-bold mb-1">
            <i class="fa-solid fa-clipboard-list me-2"></i>Formulario de InscripciÃ³n Sanitaria
        </h3>
        <p class="small mb-0">Sujetos o Establecimientos con Actividades de Almacenamiento, Expendio, PreparaciÃ³n y Consumo de Alimentos y Bebidas</p>
        <p class="small fw-semibold mb-0">CÃ³digo: FT-GSA-088 V: 1 | F: Abril 2026</p>
    </div>

    <form id="form-acta-gsa-088" action="plantillas/plantilla_acta_088_pdf.php" method="POST" target="_blank" data-edicion="<?= htmlspecialchars(json_encode($datosEdicion088, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>" novalidate>
        <input type="hidden" name="formato" value="088">
        <input type="hidden" name="id" value="<?= htmlspecialchars($idEdicion088, ENT_QUOTES, 'UTF-8') ?>">
        
        <!-- 1. DATOS DE TERRITORIO Y REGISTRO -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">
                1. InformaciÃ³n Territorial y Fecha de Registro
            </h5>
            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <label class="form-label fw-semibold text-dark">Departamento</label>
                    <input type="text" class="form-control shadow-sm" name="departamento" value="Antioquia" required>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label fw-semibold text-dark">CÃ³digo Divipola Depto.</label>
                    <input type="text" class="form-control shadow-sm" name="divipola_depto" value="05" required>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label fw-semibold text-dark">Municipio</label>
                    <input type="text" class="form-control shadow-sm" name="municipio" value="El Carmen de Viboral" required>
                </div>
                <div class="col-md-6 col-lg-3">
                    <label class="form-label fw-semibold text-dark">CÃ³digo Divipola Mpio.</label>
                    <input type="text" class="form-control shadow-sm" name="divipola_mpio" value="05148" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">Fecha (DÃ­a / Mes / AÃ±o)</label>
                    <input type="date" class="form-control shadow-sm" name="fecha_inscripcion" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold text-dark">NÃºmero de InscripciÃ³n</label>
                    <input type="text" class="form-control shadow-sm" name="numero_inscripcion" placeholder="Ej: INS-2026-001" required>
                </div>
            </div>
        </div>

        <!-- 2. IDENTIFICACIÃ“N DEL SUJETO -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-info ps-2">
                2. IdentificaciÃ³n del Sujeto o Establecimiento
            </h5>
            <div class="alert alert-secondary py-1 px-3 small mb-3">
                <i class="fa-solid fa-circle-info me-1"></i> Esta secciÃ³n debe ser diligenciada con la informaciÃ³n aportada por el responsable de la inscripciÃ³n.
            </div>

            <!-- PERSONA JURÃDICA -->
            <div class="p-3 bg-light rounded border mb-3">
                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-building me-1"></i> PERSONA JURÃDICA</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">RazÃ³n Social</label>
                        <input type="text" class="form-control shadow-sm" name="pj_razon_social" placeholder="RazÃ³n social de la empresa">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nombre Comercial</label>
                        <input type="text" class="form-control shadow-sm" name="pj_nombre_comercial" placeholder="Nombre comercial del establecimiento">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tipo Doc. IdentificaciÃ³n</label>
                        <input type="text" class="form-control shadow-sm" name="pj_tipo_doc" value="NIT" readonly>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold text-dark">NÃºmero de IdentificaciÃ³n Tributaria (NIT)</label>
                        <input type="text" class="form-control shadow-sm" name="pj_nit" placeholder="Ej: 900123456-1">
                    </div>
                </div>
            </div>

            <!-- PERSONA NATURAL -->
            <div class="p-3 bg-light rounded border mb-3">
                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-user me-1"></i> PERSONA NATURAL</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nombre del Establecimiento de Comercio</label>
                        <input type="text" class="form-control shadow-sm" name="pn_nombre_establecimiento" placeholder="Nombre del local">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Nombre del Propietario del Establecimiento</label>
                        <input type="text" class="form-control shadow-sm" name="pn_nombre_propietario" placeholder="Nombre completo del dueÃ±o">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Tipo Doc. IdentificaciÃ³n</label>
                        <select class="form-select shadow-sm" name="pn_tipo_doc">
                            <option value="C.C." selected>C.C.</option>
                            <option value="C.E.">C.E.</option>
                            <option value="OTRO">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold text-dark">NÃºmero de Documento</label>
                        <input type="text" class="form-control shadow-sm" name="pn_num_documento" placeholder="NÃºmero de cÃ©dula o extranjerÃ­a">
                    </div>
                </div>
            </div>

            <!-- UBICACIÃ“N DEL ESTABLECIMIENTO -->
            <div class="p-3 bg-light rounded border">
                <h6 class="fw-bold text-primary mb-3"><i class="fa-solid fa-location-dot me-1"></i> DIRECCIÃ“N / UBICACIÃ“N DEL ESTABLECIMIENTO</h6>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">DirecciÃ³n / UbicaciÃ³n Exacta</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_direccion" required placeholder="Ej: Carrera 31 # 28-05">
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="form-check pt-2">
                            <input class="form-check-input" type="radio" name="zona_tipo" id="zona_rural" value="Rural">
                            <label class="form-check-label fw-semibold" for="zona_rural">Rural</label>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="form-check pt-2">
                            <input class="form-check-input" type="radio" name="zona_tipo" id="zona_urbana" value="Urbana" checked>
                            <label class="form-check-label fw-semibold" for="zona_urbana">Urbana</label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Barrio</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_barrio" placeholder="Ej: El Rosario">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Comuna</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_comuna">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Localidad</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_localidad">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Sector</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_sector">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Corregimiento</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_corregimiento">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Vereda</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_vereda">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">CaserÃ­o / UPZ</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_caserio_upz">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Otro (Especifique)</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_otro">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-dark">Â¿CuÃ¡l?</label>
                        <input type="text" class="form-control shadow-sm" name="ubicacion_otro_cual">
                    </div>

                    <!-- CONTACTO Y NOTIFICACIÃ“N -->
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">TelÃ©fono</label>
                        <input type="tel" class="form-control shadow-sm" name="contacto_telefono">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Fax</label>
                        <input type="text" class="form-control shadow-sm" name="contacto_fax">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Celular</label>
                        <input type="tel" class="form-control shadow-sm" name="contacto_celular" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">Correo ElectrÃ³nico</label>
                        <input type="email" class="form-control shadow-sm" name="contacto_email" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">DirecciÃ³n de NotificaciÃ³n FÃ­sica</label>
                        <input type="text" class="form-control shadow-sm" name="notif_direccion_fisica">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold text-dark">DirecciÃ³n de NotificaciÃ³n ElectrÃ³nica</label>
                        <input type="email" class="form-control shadow-sm" name="notif_direccion_electronica">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Â¿Autoriza la notificaciÃ³n electrÃ³nica?</label>
                        <select class="form-select shadow-sm" name="notif_autoriza_electronica">
                            <option value="SI" selected>SI</option>
                            <option value="NO">NO</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Municipio de DirecciÃ³n de NotificaciÃ³n</label>
                        <input type="text" class="form-control shadow-sm" name="notif_municipio" value="El Carmen de Viboral">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-dark">Departamento de DirecciÃ³n de NotificaciÃ³n</label>
                        <input type="text" class="form-control shadow-sm" name="notif_departamento" value="Antioquia">
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. ACTIVIDADES QUE SE DESARROLLAN -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">
                3. Actividades que se Desarrollan en el Establecimiento o Sujeto
            </h5>
            <p class="text-muted small mb-2">Seleccione con una (X) las actividades que corresponden:</p>
            
            <div class="row g-3">
                <!-- COLUMNA 1: PREPARACIÃ“N -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-secondary">
                        <div class="card-header bg-secondary text-white fw-bold py-1 text-center small">
                            PREPARACIÃ“N ALIMENTOS
                        </div>
                        <div class="card-body p-2">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Restaurante" id="act1">
                                <label class="form-check-label small" for="act1">Restaurante</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="CafeterÃ­a" id="act2">
                                <label class="form-check-label small" for="act2">CafeterÃ­a</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="PanaderÃ­a y/o PastelerÃ­a" id="act3">
                                <label class="form-check-label small" for="act3">PanaderÃ­a y/o PastelerÃ­a</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Jugos, FruterÃ­a y/o HeladerÃ­a" id="act4">
                                <label class="form-check-label small" for="act4">Jugos, FruterÃ­a y/o HeladerÃ­a</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Comidas RÃ¡pidas" id="act5">
                                <label class="form-check-label small" for="act5">Comidas RÃ¡pidas</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA 2: COMEDORES Y EXPENDIO -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-secondary">
                        <div class="card-header bg-secondary text-white fw-bold py-1 text-center small">
                            COMEDORES Y EXPENDIO
                        </div>
                        <div class="card-body p-2">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Programas sociales del estado" id="act6">
                                <label class="form-check-label small" for="act6">Programas sociales del estado</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Comedores carcelarios o penitenciarios (USPEC)" id="act7">
                                <label class="form-check-label small" for="act7">Comedores carcelarios / USPEC</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Expendio Alimentos" id="act8">
                                <label class="form-check-label small" for="act8">Expendio Alimentos</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Productos de la pesca" id="act9">
                                <label class="form-check-label small" for="act9">Productos de la pesca</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Grandes Superficies" id="act10">
                                <label class="form-check-label small" for="act10">Grandes Superficies</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Hipermercado / Supermercado" id="act11">
                                <label class="form-check-label small" for="act11">Hipermercado / Supermercado</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA 3: ENSAMBLE Y ALMACENAMIENTO -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-secondary">
                        <div class="card-header bg-secondary text-white fw-bold py-1 text-center small">
                            ENSAMBLE Y ALMACENAMIENTO
                        </div>
                        <div class="card-body p-2">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Ensamble menÃº" id="act12">
                                <label class="form-check-label small" for="act12">Ensamble menÃº</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Ensamble refrigerio" id="act13">
                                <label class="form-check-label small" for="act13">Ensamble refrigerio</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Almacenamiento a temperatura ambiente" id="act14">
                                <label class="form-check-label small" for="act14">Almacenamiento temp. ambiente</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Dador de frÃ­o" id="act15">
                                <label class="form-check-label small" for="act15">Dador de frÃ­o</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUMNA 4: VÃA PÃšBLICA Y OTROS -->
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 border-secondary">
                        <div class="card-header bg-secondary text-white fw-bold py-1 text-center small">
                            VÃA PÃšBLICA Y ESPECIALES
                        </div>
                        <div class="card-body p-2">
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Puesto fijo o estacionario" id="act16">
                                <label class="form-check-label small" for="act16">Puesto fijo o estacionario</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Puesto mÃ³vil o ambulante" id="act17">
                                <label class="form-check-label small" for="act17">Puesto mÃ³vil o ambulante</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Estacionario con preparaciÃ³n de alimentos" id="act18">
                                <label class="form-check-label small" for="act18">Estacionario c/preparaciÃ³n</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Ambulante con preparaciÃ³n de alimentos" id="act19">
                                <label class="form-check-label small" for="act19">Ambulante c/preparaciÃ³n</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Expendio Bebidas AlcohÃ³licas" id="act20">
                                <label class="form-check-label small" for="act20">Expendio Bebidas AlcohÃ³licas</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Plaza de Mercado" id="act21">
                                <label class="form-check-label small" for="act21">Plaza de Mercado</label>
                            </div>
                            <div class="form-check mb-1">
                                <input class="form-check-input" type="checkbox" name="actividad_lista[]" value="Central de Abasto" id="act22">
                                <label class="form-check-label small" for="act22">Central de Abasto</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="alert alert-warning py-2 px-3 small mt-3 mb-0">
                <i class="fa-solid fa-triangle-exclamation me-1"></i> <strong>Nota:</strong> este formulario no aplica para Almacenamiento y Expendios de carne y/o productos cÃ¡rnicos comestibles y comercializadores de leche cruda para consumo humano, estos deben inscribirse con los formularios de su normatividad especÃ­fica o demÃ¡s que los modifique o sustituya (ResoluciÃ³n 3753 de 2013 y Decreto 1880 de 2011).
            </div>
        </div>

        <!-- 4. EXCLUSIVO PARA LA ENTIDAD TERRITORIAL DE SALUD -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-danger ps-2">
                4. Exclusivo para la Entidad Territorial de Salud (ETS)
            </h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Â¿El establecimiento ha sido inspeccionado previamente?</label>
                    <select class="form-select shadow-sm" name="ets_inspeccionado_previo">
                        <option value="SI">SI</option>
                        <option value="NO" selected>NO</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Fecha de Ãšltima InspecciÃ³n</label>
                    <input type="date" class="form-control shadow-sm" name="ets_fecha_ultima_inspeccion">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Ãšltimo Concepto Sanitario Emitido</label>
                    <select class="form-select shadow-sm" name="ets_ultimo_concepto">
                        <option value="" selected disabled>Seleccione...</option>
                        <option value="FAVORABLE">FAVORABLE</option>
                        <option value="FAVORABLE CON REQUERIMIENTO">FAVORABLE CON REQUERIMIENTO</option>
                        <option value="DESFAVORABLE">DESFAVORABLE</option>
                        <option value="PENDIENTE">PENDIENTE</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark">Funcionario que Realiza InscripciÃ³n</label>
                    <input type="text" class="form-control shadow-sm" name="ets_funcionario_inscripcion" placeholder="Nombre completo del funcionario ETS">
                </div>
            </div>
        </div>

        <!-- 5. OBSERVACIONES -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-secondary ps-2">
                5. Observaciones
            </h5>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark">Por parte de la autoridad sanitaria cuando se recibe el formulario:</label>
                    <textarea class="form-control shadow-sm" name="obs_autoridad_sanitaria" rows="2" placeholder="Notas de la autoridad al recepcionar..."></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold text-dark">Por parte del responsable de la inscripciÃ³n del sujeto o establecimiento:</label>
                    <textarea class="form-control shadow-sm" name="obs_responsable_inscripcion" rows="2" placeholder="Aclaraciones del responsable..."></textarea>
                </div>
            </div>
        </div>

        <blockquote class="blockquote blockquote-custom bg-white p-3 rounded shadow-sm border-start border-primary border-3 my-4">
            <p class="mb-0 small text-muted font-italic">
                <strong>CONSTANCIA DEENTREGA:</strong> Se firma el presente documento de inscripciÃ³n en dos copias del mismo tenor. Se entrega copia integra al interesado.
            </p>
        </blockquote>

        <!-- 6. LEGALIZACIÃ“N Y FIRMAS COLECTIVAS -->
        <div class="mb-4">
            <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">
                6. LegalizaciÃ³n y Firmas Colectivas
            </h5>
            <div class="row g-3">
                <!-- ENTREGADO POR -->
                <div class="col-md-6">
                    <div class="p-3 border rounded bg-light">
                        <span class="badge bg-primary mb-2">ENTREGADO POR</span>
                        <p class="small text-muted mb-2">Responsable de la inscripciÃ³n del sujeto o establecimiento</p>
                        
                        <div class="mb-2 text-start">
                            <label class="form-label small fw-bold mb-1">Nombre Completo:</label>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="entregado_nombre" required>
                        </div>
                        <div class="mb-2 text-start">
                            <label class="form-label small fw-bold mb-1">CÃ©dula:</label>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="entregado_cedula" required>
                        </div>
                        <div class="mb-2 text-start">
                            <label class="form-label small fw-bold mb-1">En Calidad De:</label>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="entregado_calidad" placeholder="Ej: Propietario / Rep. Legal">
                        </div>

                        <label class="fw-bold small text-primary d-block mt-2 mb-1 text-center">Firma Digital:</label>
                        <canvas id="canvas-firma-entregado-088" data-nombre-firma="firma_entregado"
                                class="bg-white border rounded shadow-inner w-100" 
                                style="height: 120px; cursor: crosshair; background-color: #ffffff !important; color-scheme: light !important;"></canvas>
                        <input type="hidden" name="firma_entregado" value="<?= htmlspecialchars((string)($datosEdicion088['firma_entregado'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" id="clear-firma-entregado-088">Limpiar Firma</button>
                    </div>
                </div>

                <!-- RECIBIDO POR -->
                <div class="col-md-6">
                    <div class="p-3 border rounded bg-light">
                        <span class="badge bg-success mb-2">RECIBIDO POR</span>
                        <p class="small text-muted mb-2">Funcionario Entidad Territorial de Salud - ETS</p>
                        
                        <div class="mb-2 text-start">
                            <label class="form-label small fw-bold mb-1">Nombre Completo:</label>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="recibido_nombre" required>
                        </div>
                        <div class="mb-2 text-start">
                            <label class="form-label small fw-bold mb-1">CÃ©dula:</label>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="recibido_cedula" required>
                        </div>
                        <div class="mb-2 text-start">
                            <label class="form-label small fw-bold mb-1">En Calidad De:</label>
                            <input type="text" class="form-control form-control-sm shadow-sm" name="recibido_calidad" value="Inspector / TÃ©cnico de Salud Sanitaria">
                        </div>

                        <label class="fw-bold small text-primary d-block mt-2 mb-1 text-center">Firma Digital:</label>
                        <canvas id="canvas-firma-recibido-088" data-nombre-firma="firma_recibido"
                                class="bg-white border rounded shadow-inner w-100" 
                                style="height: 120px; cursor: crosshair; background-color: #ffffff !important; color-scheme: light !important;"></canvas>
                        <input type="hidden" name="firma_recibido" value="<?= htmlspecialchars((string)($datosEdicion088['firma_recibido'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                        <button type="button" class="btn btn-sm btn-secondary mt-1 py-0 px-2" id="clear-firma-recibido-088">Limpiar Firma</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- MÃ“DULO DE EVIDENCIA FOTOGRÃFICA -->
        <div class="col-12 my-3">
            <div class="card border-primary shadow-sm">
                <div class="card-header bg-primary text-white fw-bold d-flex align-items-center">
                    <i class="fas fa-camera me-2"></i> Evidencia FotogrÃ¡fica de la InscripciÃ³n
                </div>
                <div class="card-body">
                    <div class="form-group mb-2">
                        <label for="input-foto-evidencia-088" class="form-label fw-bold">Adjuntar o Tomar Foto:</label>
                        <input type="file" class="form-control input-evidencia-foto" id="input-foto-evidencia-088" name="foto_evidencia" accept="image/*" capture="environment" onchange="procesarFotoEvidencia(this)">
                        <small class="form-text text-muted d-block mt-1">Puedes adjuntar un archivo JPG/PNG o tomar una foto directamente si usas un dispositivo mÃ³vil.</small>
                    </div>

                    <div class="d-flex align-items-center mt-3">
                        <button type="button" id="btn-capturar-ubicacion-088" class="btn btn-sm btn-outline-primary btn-vincular-gps">
                            <i class="fa-solid fa-location-crosshairs me-1"></i>Vincular Coordenadas GPS
                        </button>
                        <span id="gps-status-088" class="gps-status-label ms-2 small text-muted"></span>
                    </div>

                    <div class="contenedor-preview-foto text-center mt-3" style="display: none;">
                        <img id="preview-foto-evidencia-088" class="img-fluid rounded border shadow-sm img-preview-webp" src="" style="max-height: 250px; object-fit: contain;"/>
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFotoEvidencia(this)">
                                <i class="fas fa-trash-alt me-1"></i>Eliminar Foto
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Campo oculto necesario para exportar.php -->
        <input type="hidden" name="foto_evidencia_b64" id="foto_evidencia_b64">

        <div class="col-12 col-md-6 d-flex align-items-center">
            <button type="button" id="btn-capturar-ubicacion-088" class="btn btn-sm btn-outline-primary mt-2">
                <i class="fa-solid fa-location-crosshairs me-1"></i>Vincular Coordenadas GPS
            </button>
            <span id="gps-status-088" class="ms-2 small text-muted"></span>
        </div>
            
        <!-- VISTA PREVIA Y CONTENEDOR DE LA IMAGEN -->
        <div class="contenedor-preview-foto text-center mt-3" style="display: none;">
            <p class="text-muted small mb-1">Vista previa de la evidencia capturada:</p>
            <img 
            id="preview-foto-evidencia-088" 
            class="img-fluid rounded border shadow-sm img-preview-webp" 
            src="" alt="Vista previa evidencia" style="max-height: 250px; object-fit: contain;"/>
            <div class="mt-2">
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarFotoEvidencia(this)">
                    <i class="fas fa-trash-alt me-1"></i>Eliminar Foto
                </button>
            </div>
        </div>

        <!-- BOTONES DE ACCIÃ“N UNIFICADOS DE CORTE -->
        <div class="col-12 text-end pt-3 border-top d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="088">
                <i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)
            </button>
            <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="088">
                <i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF
            </button>
        </div>
    </form>
    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
    
    // DelegaciÃ³n de eventos para el botÃ³n de vincular coordenadas
    document.addEventListener('click', function (e) {
        // Detectar si se hizo clic en el botÃ³n o dentro de su icono/texto
        const btnGPS = e.target.closest('.btn-vincular-gps, [id^="btn-capturar-ubicacion"]');
        
        if (btnGPS) {
            e.preventDefault();
            capturarCoordenadasGPS(btnGPS);
        }
    });

});

/**
 * FunciÃ³n genÃ©rica para obtener las coordenadas GPS del navegador
 * @param {HTMLElement} btnElemento - El botÃ³n que activÃ³ la acciÃ³n
 */
function capturarCoordenadasGPS(btnElemento) {
    // 1. Obtener el contenedor principal o tarjeta del formulario actual
    const contenedorCard = btnElemento.closest('.clay-card, .card-body, form') || document;
    
    // 2. Buscar el label de estado mÃ¡s cercano (por clase o id comodÃ­n)
    let statusLabel = contenedorCard.querySelector('.gps-status-label, [id^="gps-status"]');
    
    // 3. Buscar campos ocultos para lat/lng si existen
    let inputLat = contenedorCard.querySelector('.input-gps-lat, input[name="latitud"]');
    let inputLng = contenedorCard.querySelector('.input-gps-lng, input[name="longitud"]');

    // Verificar si la geolocalizaciÃ³n estÃ¡ disponible en el navegador
    if (!navigator.geolocation) {
        if (statusLabel) {
            statusLabel.textContent = "Error: GeolocalizaciÃ³n no soportada por el navegador.";
            statusLabel.className = "ms-2 small text-danger";
        }
        return;
    }

    // Actualizar UI - Estado cargando
    btnElemento.disabled = true;
    const textoOriginal = btnElemento.innerHTML;
    btnElemento.innerHTML = `<i class="fa-solid fa-spinner fa-spin me-1"></i>Obteniendo ubicaciÃ³n...`;
    
    if (statusLabel) {
        statusLabel.textContent = "Buscando seÃ±al GPS...";
        statusLabel.className = "ms-2 small text-warning";
    }

    // Opciones de GeolocalizaciÃ³n (alta precisiÃ³n)
    const opcionesGPS = {
        enableHighAccuracy: true, // Solicita la mÃ¡xima precisiÃ³n (GPS del mÃ³vil)
        timeout: 10000,          // Tiempo lÃ­mite de 10 segundos
        maximumAge: 0            // No usar posiciones guardadas en cachÃ©
    };

    // Solicitar ubicaciÃ³n
    navigator.geolocation.getCurrentPosition(
        (posicion) => {
            const lat = posicion.coords.latitude.toFixed(6);
            const lng = posicion.coords.longitude.toFixed(6);

            // Asignar a inputs si existen
            if (inputLat) inputLat.value = lat;
            if (inputLng) inputLng.value = lng;

            // Guardar atributivamente en el botÃ³n
            btnElemento.setAttribute('data-lat', lat);
            btnElemento.setAttribute('data-lng', lng);

            // Restaurar botÃ³n y mostrar Ã©xito
            btnElemento.disabled = false;
            btnElemento.innerHTML = `<i class="fa-solid fa-location-dot me-1"></i>UbicaciÃ³n Vinculada`;
            btnElemento.classList.remove('btn-outline-primary');
            btnElemento.classList.add('btn-success');

            if (statusLabel) {
                statusLabel.textContent = `Lat: ${lat}, Lng: ${lng}`;
                statusLabel.className = "ms-2 small text-success fw-bold";
            }
        },
        (error) => {
            btnElemento.disabled = false;
            btnElemento.innerHTML = textoOriginal;

            let mensajeError = "Error al obtener ubicaciÃ³n.";
            switch (error.code) {
                case error.PERMISSION_DENIED:
                    mensajeError = "Permiso de GPS denegado por el usuario.";
                    break;
                case error.POSITION_UNAVAILABLE:
                    mensajeError = "UbicaciÃ³n no disponible.";
                    break;
                case error.TIMEOUT:
                    mensajeError = "Tiempo de espera agotado al buscar GPS.";
                    break;
            }

            if (statusLabel) {
                statusLabel.textContent = mensajeError;
                statusLabel.className = "ms-2 small text-danger";
            }
        },
        opcionesGPS
    );
}
    </script>
</div>

<script src=../assets/js/guardar-actas.js></script>
