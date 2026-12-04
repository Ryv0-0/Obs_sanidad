<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/codificacion_formatos.php';
$data = [];
$id = $_GET['id'] ?? '';
if ($id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $data = json_decode($row['datos_json'], true) ?: [];
}
$participantes = is_array($data['participantes'] ?? null) ? $data['participantes'] : [];
foreach ($data as $key => $value) {
    if (preg_match('/^participantes\[(\d+)\]\[([a-z_]+)\]$/', (string) $key, $match)) $participantes[(int) $match[1]][$match[2]] = $value;
}
ksort($participantes);
if (!$participantes) $participantes = [[]];
$v = static function (string $key, string $default = '') use ($data): string {
    $value = $data[$key] ?? $default;
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>FT-GSA-067 Â· Acta de visita de saneamiento</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"><link rel="stylesheet" href="../assets/obs-sanidad/OBSSanidad.css"><style>body{background:#f1f5f9}.form-shell{max-width:1000px;margin:28px auto;padding:24px;background:#fff;border:1px solid #e2e8f0;border-radius:16px;box-shadow:0 4px 20px rgba(20,59,110,.08)}.section-title{color:#143b6e;font-size:1.1rem;font-weight:700;border-bottom:2px solid #e2e8f0;padding-bottom:8px;margin:26px 0 16px}</style></head>
<body><main class="form-shell"><a href="../OBSSanidad.php?modulo=formatos" class="btn btn-outline-primary btn-sm fw-bold mb-3">â† Volver a formatos</a><header class="rounded-top p-3 text-white" style="background:#143b6e"><h1 class="h4 mb-1">FT-GSA-067 Â· Acta de visita de saneamiento</h1><div class="small">CÃ³digo: FT-GSA-067 Â· V: 1 Â· F: Abril 2026</div></header>
<form id="form-acta-gsa-067" action="../plantillas/plantilla_acta_067_pdf.php" method="POST" target="_blank" data-edicion="<?= htmlspecialchars(json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"><input type="hidden" name="formato" value="067"><input type="hidden" name="id" value="<?= $v('id', $id) ?>">
<h2 class="section-title">Datos de la visita</h2><div class="row g-3">
<div class="col-md-4"><label class="form-label">Hora de inicio</label><input type="time" class="form-control" name="hora_inicio" value="<?= $v('hora_inicio') ?>"></div><div class="col-md-4"><label class="form-label">Hora final</label><input type="time" class="form-control" name="hora_final" value="<?= $v('hora_final') ?>"></div><div class="col-md-4"><label class="form-label">Fecha</label><input type="date" class="form-control" name="fecha_visita" value="<?= $v('fecha_visita', date('Y-m-d')) ?>" required></div>
<div class="col-md-6"><label class="form-label">Lugar / establecimiento</label><input class="form-control" name="establecimiento" value="<?= $v('establecimiento', $data['razon_social'] ?? '') ?>" required></div><div class="col-md-6"><label class="form-label">DirecciÃ³n o lugar de reuniÃ³n</label><input class="form-control" name="lugar" value="<?= $v('lugar') ?>"></div>
</div><h2 class="section-title">Participantes (nombre y cargo)</h2><div class="table-responsive"><table class="table table-bordered align-middle"><thead class="table-light"><tr><th>Nombre</th><th>Cargo</th><th></th></tr></thead><tbody id="participantes-body"><?php foreach ($participantes as $index=>$participante): ?><tr><td><input class="form-control" name="participantes[<?= (int)$index ?>][nombre]" value="<?= htmlspecialchars(is_scalar($participante['nombre']??'') ? (string)($participante['nombre']??'') : '', ENT_QUOTES, 'UTF-8') ?>"></td><td><input class="form-control" name="participantes[<?= (int)$index ?>][cargo]" value="<?= htmlspecialchars(is_scalar($participante['cargo']??'') ? (string)($participante['cargo']??'') : '', ENT_QUOTES, 'UTF-8') ?>"></td><td><button type="button" class="btn btn-outline-danger btn-sm remove-participant">Quitar</button></td></tr><?php endforeach; ?></tbody></table></div><button type="button" id="add-participant" class="btn btn-outline-primary btn-sm">Agregar participante</button>
<h2 class="section-title">Desarrollo formal</h2><div class="row g-3"><div class="col-12"><label class="form-label">Orden del dÃ­a</label><textarea class="form-control" name="orden_dia" rows="4"><?= $v('orden_dia') ?></textarea></div><div class="col-12"><label class="form-label">Desarrollo de la reuniÃ³n / visita</label><textarea class="form-control" name="desarrollo_reunion" rows="8"><?= $v('desarrollo_reunion') ?></textarea></div></div>
<h2 class="section-title">ElaboraciÃ³n, revisiÃ³n y firmas</h2><div class="row g-3"><?php foreach (['elaboro_nombre'=>'ElaborÃ³ Â· nombre','elaboro_cargo'=>'ElaborÃ³ Â· cargo','reviso_nombre'=>'RevisÃ³ Â· nombre','reviso_cargo'=>'RevisÃ³ Â· cargo','firma_funcionario_nombre'=>'Firma Â· funcionario','firma_funcionario_cargo'=>'Cargo del funcionario','firma_participante_nombre'=>'Firma Â· participante','firma_participante_cargo'=>'Cargo del participante'] as $key=>$label): ?><div class="col-md-6"><label class="form-label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label><input class="form-control" name="<?= $key ?>" value="<?= $v($key) ?>"></div><?php endforeach; ?></div>
<div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top"><button type="button" class="btn btn-secondary px-4 py-2 fw-bold shadow-sm btn-guardar-solo" data-formato="067"><i class="fa-solid fa-floppy-disk me-2"></i>Guardar (24 horas)</button><button type="button" class="btn btn-danger px-5 py-2 fw-bold shadow-sm fs-5 btn-guardar-exportar" data-formato="067"><i class="fa-solid fa-file-pdf me-2"></i>Exportar a PDF</button></div></form></main>
<script>
(() => {
    const body = document.getElementById('participantes-body');
    let next = Math.max(-1, ...Array.from(body.querySelectorAll('input[name^="participantes["]'), input => Number(input.name.match(/^participantes\[(\d+)\]/)?.[1] || 0))) + 1;
    document.getElementById('add-participant').addEventListener('click', () => {
        const row = document.createElement('tr');
        row.innerHTML = `<td><input class="form-control" name="participantes[${next}][nombre]"></td><td><input class="form-control" name="participantes[${next}][cargo]"></td><td><button type="button" class="btn btn-outline-danger btn-sm remove-participant">Quitar</button></td>`;
        body.append(row);
        next += 1;
    });
    body.addEventListener('click', event => {
        const button = event.target.closest('.remove-participant');
        if (button && body.rows.length > 1) button.closest('tr').remove();
    });
})();
</script>
<script src=../assets/js/guardar-actas.js></script>
</body></html>

