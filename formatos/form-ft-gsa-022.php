<?php
/**
 * APP: Observatorio de Sanidad Municipal
 * FILE: form-ft-gsa-022.php
 * FORMATO: FT-GSA-022 - ACTA DE APLICACIÓN DE MEDIDA SANITARIA DE SEGURIDAD
 */

$id_edicion =$_GET['id'] ?? null;
$registro_data = null;

if ($id_edicion && isset($pdo)) {
    $stmt =$pdo->prepare("SELECT * FROM actas_inspeccion WHERE id = :id");
    $stmt->execute([':id' =>$id_edicion]);
    $row =$stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && !empty($row['datos_json'])) {
        $registro_data = json_decode($row['datos_json'], true);
    }
}
?>

<!-- ASEGURAR CARGA DE ESTILOS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

<style>
    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.06); }
    .blockquote-custom { background-color: #f8f9fa; border-left: 4px solid #dc3545; }
    .header-institucional { background-color: #0b2545; color: white; border-top-left-radius: 12px; border-top-right-radius: 12px; padding: 30px; }
    .card-formulario-principal { border-radius: 12px; border: none; box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08); overflow: hidden; background-color: #ffffff; }
</style>

<div class="container my-4" id="modulo-formulario-acta-022">
    
    <div class="mb-3">
        <a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold shadow-sm">
            <i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel de Formatos
        </a>
    </div>

    <div class="card card-formulario-principal mb-5">
        <div class="header-institucional">
            <h3 class="fw-bold mb-1"><i class="fa-solid fa-gavel me-2"></i>FT-GSA-022: Acta de Aplicación de Medida Sanitaria de Seguridad</h3>
            <p class="text-white-50 small mb-3">Ecosistema de Gestión de Sanidad - Código: FT-GSA-022 V: 1</p>
            <span class="badge bg-light text-dark fw-bold px-3 py-2 shadow-sm"><i class="fa-solid fa-building-columns me-1"></i> Alcaldía de El Carmen de Viboral</span>
        </div>

        <div class="card-body p-4 p-md-5">
            <form action="../plantillas/plantilla_acta_022_pdf.php" method="POST" id="formActa022" target="_blank" novalidate>
                
                <input type="hidden" name="formato" value="ft-gsa-022">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($id_edicion ?? ''); ?>">

                <!-- 1. DATOS DE APERTURA -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-danger ps-2">1. Datos de Apertura y Ubicación Temporal</h5>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <label class="form-label fw-semibold text-dark">Número de Acta Medida *</label>
                            <input type="text" class="form-control shadow-sm" name="numero_acta_medida" required placeholder="Ej: AMS-2026-001">
                        </div>
                        <div class="col-md-6 col-lg-8">
                            <label class="form-label fw-semibold text-dark">Aplicación de Medida Sanitaria A (Sujeto u Objeto) *</label>
                            <input type="text" class="form-control shadow-sm" name="sujeto_objeto_medida" required placeholder="Nombre de la sociedad, establecimiento comercial o persona natural">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Lugar / Municipio *</label>
                            <input type="text" class="form-control shadow-sm" name="lugar_apertura" value="El Carmen de Viboral" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Fecha de Diligenciamiento *</label>
                            <input type="date" class="form-control shadow-sm" name="fecha_apertura" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Funcionarios / Contratistas ETS Intervinientes *</label>
                            <input type="text" class="form-control shadow-sm" name="funcionarios_ets_nombres" required placeholder="Nombres del equipo técnico de salud">
                        </div>
                    </div>
                </div>

                <!-- 2. DATOS ESPECÍFICOS DEL SITIO -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-primary ps-2">2. Datos Específicos del Sitio Objeto de Control</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">Nombre Comercial del Establecimiento *</label>
                            <input type="text" class="form-control shadow-sm" name="sitio_nombre" required placeholder="Ej: Almacén o Fábrica Central">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-dark">NIT / Cédula *</label>
                            <input type="text" class="form-control shadow-sm" name="sitio_nit" required placeholder="Ej: 900123456-1">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark">Dirección Exacta *</label>
                            <input type="text" class="form-control shadow-sm" name="sitio_direccion" required placeholder="Ej: Carrera 30 # 24-12">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Teléfono</label>
                            <input type="tel" class="form-control shadow-sm" name="sitio_telefono" placeholder="Ej: 6045551234">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">Objeto Específico de la Visita de Control Sanitario *</label>
                            <textarea class="form-control shadow-sm" name="objeto_visita_sanitaria" rows="2" required placeholder="Describa el propósito principal de la inspección de control..."></textarea>
                        </div>
                    </div>
                </div>

                <!-- 3. PERSONAL QUE ATIENDE -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-info ps-2">3. Personal que Atiende la Diligencia</h5>
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold text-dark">Nombre de Quien Atiende *</label>
                            <input type="text" class="form-control shadow-sm" name="atendio_nombre" required placeholder="Nombre completo">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-dark">Cédula de Ciudadanía *</label>
                            <input type="text" class="form-control shadow-sm" name="atendio_cedula" required placeholder="CC Nro">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Calidad en la que actúa *</label>
                            <select class="form-select shadow-sm" name="atendio_calidad" required>
                                <option value="" selected disabled>Seleccione una opción...</option>
                                <option value="Propietario">Propietario</option>
                                <option value="Administrador">Administrador</option>
                                <option value="Representante Legal">Representante Legal</option>
                                <option value="Empleado / Encargado">Empleado / Encargado</option>
                                <option value="Otro">Otro Tenedor</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 4. TOMA DE MUESTRAS Y CONTRAMUESTRAS (NUEVO BLOQUE OFICIAL) -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-success ps-2">4. Toma de Muestras y Contramuestras</h5>
                    <div class="row g-3 bg-light p-3 rounded-3 border">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">¿Se hace toma de muestras? *</label>
                            <select class="form-select shadow-sm" name="toma_muestras" required>
                                <option value="No">No</option>
                                <option value="Si">Sí</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-dark">Número de Acta de Toma de Muestras</label>
                            <input type="text" class="form-control shadow-sm" name="acta_toma_muestras_nro" placeholder="Ej: TM-2026-001">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">Constancia de Contramuestras *</label>
                            <select class="form-select shadow-sm" name="contra_muestras" required>
                                <option value="No">No</option>
                                <option value="Si">Sí</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">A cargo de</label>
                            <input type="text" class="form-control shadow-sm" name="contra_muestras_cargo" placeholder="Nombre del responsable">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark">En calidad de</label>
                            <input type="text" class="form-control shadow-sm" name="contra_muestras_calidad" placeholder="Cargo o rol">
                        </div>
                    </div>
                </div>

                <!-- 5. CUERPO TÉCNICOLEGAL -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-warning ps-2">5. Cuerpo Técnicolegal de la Medida</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold text-danger"><i class="fa-solid fa-bullseye me-1"></i>OBJETIVOS DE LA MEDIDA: *</label>
                            <textarea class="form-control shadow-sm" name="medida_objetivos" rows="2" required placeholder="Descripción técnica detallada de los objetivos..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark"><i class="fa-solid fa-building me-1"></i>DESCRIPCIÓN FÍSICA DEL ESTABLECIMIENTO: *</label>
                            <textarea class="form-control shadow-sm" name="descripcion_fisica_establecimiento" rows="2" required placeholder="Describa las características físicas del establecimiento..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark"><i class="fa-solid fa-triangle-exclamation me-1"></i>SITUACIÓN SANITARIA ENCONTRADA (Consideraciones Sanitarias): *</label>
                            <textarea class="form-control shadow-sm" name="medida_consideraciones" rows="3" required placeholder="Escriba los hallazgos críticos evidenciados..."></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold text-dark">NORMAS SANITARIAS VIOLADAS / INCUMPLIDAS: *</label>
                            <input type="text" class="form-control shadow-sm" name="normas_incumplidas_022" required placeholder="Ej: Ley 09 de 1979 Artículos 160, 162">
                        </div>
                        <div class="col-12 bg-light p-3 rounded-3 border">
                            <label class="form-label fw-bold text-primary mb-2">RESOLUTIVA: TIPO DE MEDIDA SANITARIA DE SEGURIDAD APLICADA</label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="tipo_medida_lista[]" value="Clausura Temporal Total" id="m1"><label class="form-check-label small fw-semibold" for="m1">Clausura Temporal Total</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="tipo_medida_lista[]" value="Clausura Temporal Parcial" id="m2"><label class="form-check-label small fw-semibold" for="m2">Clausura Temporal Parcial</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="tipo_medida_lista[]" value="Suspensión Parcial de Servicios" id="m3"><label class="form-check-label small fw-semibold" for="m3">Suspensión Parcial de Servicios</label></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="tipo_medida_lista[]" value="Decomiso de Productos" id="m4"><label class="form-check-label small fw-semibold" for="m4">Decomiso de Productos / Alimentos</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="tipo_medida_lista[]" value="Congelación de Bienes" id="m5"><label class="form-check-label small fw-semibold" for="m5">Congelación o Retención de Bienes</label></div>
                                    <div class="form-check"><input class="form-check-input" type="checkbox" name="tipo_medida_lista[]" value="Suspensión Total de Actividades" id="m6"><label class="form-check-label small fw-semibold" for="m6">Suspensión Total de Actividades o Servicios</label></div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <label class="form-label small fw-bold text-dark">Descripción Específica de la Medida Consistente en: *</label>
                                <textarea class="form-control shadow-sm" name="medida_resolucion_especifica" rows="2" required placeholder="Escriba detalladamente sobre qué productos, áreas o actividades recae la medida..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 6. FIRMAS -->
                <div class="mb-4">
                    <h5 class="text-secondary fw-bold mb-3 border-start border-4 border-dark ps-2">6. Legalización y Firmas Colectivas</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-primary d-block mb-1">Firma Digital del Funcionario / Contratista ETS</label>
                                <canvas id="canvasInspector" class="bg-white border rounded shadow-inner" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasInspector')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                <input type="hidden" name="firma_inspector" id="inputFirmaInspector">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-2 border rounded bg-light text-center">
                                <label class="fw-bold small text-primary d-block mb-1">Firma de la Persona que Atiende la Diligencia</label>
                                <canvas id="canvasPropietario" class="bg-white border rounded shadow-inner" width="280" height="110" style="touch-action: none; cursor: crosshair;"></canvas>
                                <div><button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold mt-1 py-0 px-2" style="font-size: 0.75rem;" onclick="limpiarCanvas('canvasPropietario')"><i class="fa-solid fa-eraser me-1"></i>Limpiar</button></div>
                                <input type="hidden" name="firma_propietario" id="inputFirmaPropietario">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- EVIDENCIA FOTOGRÁFICA -->
                <div class="col-12 my-3">
                    <div class="card border-primary shadow-sm">
                        <div class="card-header bg-primary text-white fw-bold d-flex align-items-center"><i class="fa-solid fa-camera me-2"></i> Evidencia Fotográfica de la Inspección</div>
                        <div class="card-body">
                            <div class="form-group mb-2">
                                <label for="input-foto-evidencia" class="form-label fw-bold">Adjuntar o Tomar Foto:</label>
                                <input type="file" class="form-control shadow-sm" id="input-foto-evidencia" name="foto_evidencia" accept="image/*" capture="environment" onchange="procesarFotoEvidencia(this)">
                            </div>
                            <div class="col-12 col-md-6 d-flex align-items-center mt-2">
                                <button type="button" class="btn btn-sm btn-outline-primary fw-bold" onclick="obtenerGPS()"><i class="fa-solid fa-location-crosshairs me-1"></i>Vincular Coordenadas GPS</button>
                                <input type="text" class="form-control form-control-sm ms-2 shadow-sm" id="coordenadas" name="coordenadas_gps" placeholder="Lat, Long" readonly>
                            </div>
                            <div class="contenedor-preview-foto text-center mt-3" style="display: none;">
                                <img id="preview-foto-evidencia" class="img-fluid rounded border shadow-sm" src="" alt="Vista previa" style="max-height: 250px; object-fit: contain;"/>
                                <div class="mt-2"><button type="button" class="btn btn-sm btn-outline-danger fw-bold" onclick="eliminarFotoEvidencia(this)"><i class="fa-solid fa-trash-alt me-1"></i> Eliminar Foto</button></div>
                            </div>
                        </div>
                    </div>
                </div>
                <input type="hidden" name="foto_evidencia_b64" id="foto_evidencia_b64">

                <!-- BOTONES DE ACCIÓN -->
                <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                    <button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="022"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar</button>
                    <button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="022"><i class="fa-solid fa-file-pdf me-2"></i>Exportar Documento</button>
                </div>
            </form>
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
                if (Array.isArray(val)) { if (val.includes(el.value)) el.checked = true; }
                else if (el.value === val) { el.checked = true; }
            } else { el.value = val; }
        });
    }
    if (datosEdicion.firma_inspector) {
        const img = new Image(); img.src = datosEdicion.firma_inspector;
        img.onload = () => { const canvas = document.getElementById('canvasInspector'); if (canvas) canvas.getContext('2d').drawImage(img, 0, 0); };
    }
    if (datosEdicion.firma_propietario) {
        const img2 = new Image(); img2.src = datosEdicion.firma_propietario;
        img2.onload = () => { const canvas2 = document.getElementById('canvasPropietario'); if (canvas2) canvas2.getContext('2d').drawImage(img2, 0, 0); };
    }
}

function obtenerGPS() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            document.getElementById('coordenadas').value = position.coords.latitude.toFixed(6) + ", " + position.coords.longitude.toFixed(6);
        }, () => alert("No se pudo obtener la ubicación GPS."));
    }
}

async function guardarBorrador24h(esExportacion = false) {
    const form = document.getElementById('formActa022');
    const canvasInsp = document.getElementById('canvasInspector');
    const canvasProp = document.getElementById('canvasPropietario');
    if (canvasInsp) document.getElementById('inputFirmaInspector').value = canvasInsp.toDataURL('image/png');
    if (canvasProp) document.getElementById('inputFirmaPropietario').value = canvasProp.toDataURL('image/png');

    const formData = new FormData(form);
    const dataObj = {};
    formData.forEach((value, key) => { dataObj[key] = value; });

    const payload = {
        id: dataObj.id || null,
        formato: 'ft-gsa-022',
        tipo_formato: 'ft-gsa-022',
        acta_numero: dataObj.numero_acta_medida || '0001',
        nombre_establecimiento: dataObj.sitio_nombre || dataObj.sujeto_objeto_medida || 'Establecimiento sin nombre',
        nombre_inspector: dataObj.funcionarios_ets_nombres || 'Inspector de Sanidad',
        calificacion_total: 'N/A',
        firma_inspector_b64: dataObj.firma_inspector || '',
        fecha_visita: dataObj.fecha_apertura || new Date().toISOString().split('T')[0],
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
            alert('Error al guardar en la base de datos: ' + (resultado.error || 'Desconocido'));
        }
    } catch (error) {
        console.error('Error de red:', error);
    }
}

function configurarCanvas(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let dibujando = false;
    const obtenerPos = e => {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.clientX || (e.touches ? e.touches[0].clientX : 0);
        const clientY = e.clientY || (e.touches ? e.touches[0].clientY : 0);
        return { x: clientX - rect.left, y: clientY - rect.top };
    };
    canvas.addEventListener('mousedown', e => { dibujando = true; const p = obtenerPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); });
    canvas.addEventListener('mousemove', e => { if (!dibujando) return; const p = obtenerPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); });
    canvas.addEventListener('mouseup', () => dibujando = false);
    canvas.addEventListener('mouseleave', () => dibujando = false);
    canvas.addEventListener('touchstart', e => { dibujando = true; const p = obtenerPos(e); ctx.beginPath(); ctx.moveTo(p.x, p.y); e.preventDefault(); });
    canvas.addEventListener('touchmove', e => { if (!dibujando) return; const p = obtenerPos(e); ctx.lineTo(p.x, p.y); ctx.strokeStyle = '#000'; ctx.lineWidth = 2; ctx.stroke(); e.preventDefault(); });
    canvas.addEventListener('touchend', () => dibujando = false);
}

function limpiarCanvas(idCanvas) {
    const canvas = document.getElementById(idCanvas);
    if (canvas) canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
}

function procesarFotoEvidencia(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-foto-evidencia').src = e.target.result;
            document.getElementById('foto_evidencia_b64').value = e.target.result;
            document.querySelector('.contenedor-preview-foto').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function eliminarFotoEvidencia(btn) {
    document.getElementById('input-foto-evidencia').value = '';
    document.getElementById('foto_evidencia_b64').value = '';
    document.getElementById('preview-foto-evidencia').src = '';
    document.querySelector('.contenedor-preview-foto').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', () => {
    configurarCanvas('canvasInspector');
    configurarCanvas('canvasPropietario');
    cargarDatosEdicion();
});
</script>
<script src="../assets/js/guardar-actas.js"></script>