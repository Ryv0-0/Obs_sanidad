<?php
require_once __DIR__ . '/../config.php';
$data = $_POST;
$id = $_GET['id'] ?? ($data['id'] ?? '');
if (!$data && $id !== '') {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare('SELECT datos_json FROM actas_inspeccion WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row && $row['datos_json']) $data = json_decode($row['datos_json'], true) ?: [];
}
$e = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
$signatureImage = static function (string $key) use ($data, $e): string {
    $value = $data[$key] ?? '';
    return is_string($value) && preg_match('/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/', $value)
        ? '<img src="' . $e($value) . '" alt="Firma" style="display:block;max-width:190px;max-height:55px;margin:4px auto">'
        : '';
};
$formatDate = static function ($value): string {
    $value = is_scalar($value) ? (string) $value : '';
    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value ? $date->format('d/m/Y') : $value;
};
$participants = is_array($data['participantes'] ?? null) ? $data['participantes'] : [];
foreach ($data as $key => $value) {
    if (preg_match('/^participantes\[(\d+)\]\[([a-z_]+)\]$/', (string) $key, $match)) $participants[(int) $match[1]][$match[2]] = $value;
}
ksort($participants);
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>FT-GSA-067 · Acta de visita de saneamiento</title><style>body{font:11px Arial;margin:18px;color:#222}.sheet{max-width:900px;margin:auto}.head{display:grid;grid-template-columns:65px 1fr 65px;border:1px solid #222;text-align:center;align-items:center;padding:8px}.head img{max-width:55px;max-height:48px}h1{font-size:14px;color:#143b6e}h2{background:#143b6e;color:#fff;padding:7px;font-size:11px;margin-top:14px}table{width:100%;border-collapse:collapse}td,th{border:1px solid #333;padding:6px;text-align:left;vertical-align:top}th{background:#e5e7eb}.field th{width:28%}.text{min-height:70px;white-space:pre-wrap}.sign{display:flex;gap:28px;margin-top:48px}.sign div{flex:1;border-top:1px solid;text-align:center;padding-top:6px;min-height:42px}.print{text-align:center;margin:14px}@page{size:letter;margin:12mm}@media print{.print{display:none}body{margin:0}}</style></head><body><main class="sheet"><header class="head"><img src="../img/logo_izq.jpg" alt="Logo"><div>MUNICIPIO DE EL CARMEN DE VIBORAL · SECRETARÍA DE SALUD<h1>ACTA DE VISITA DE SANEAMIENTO<br>FT-GSA-067</h1><strong>V: 1 · F: Abril 2026</strong></div><img src="../img/logo_der.jpg" alt="Logo"></header>
<h2>DATOS DE LA VISITA</h2><table class="field"><?php foreach (['acta_numero'=>'Número de acta','hora_inicio'=>'Hora de inicio','hora_final'=>'Hora final','fecha_visita'=>'Fecha','establecimiento'=>'Lugar / establecimiento','lugar'=>'Dirección o lugar de reunión'] as $key=>$label): $value=$data[$key]??''; if ($key==='fecha_visita') $value=$formatDate($value); ?><tr><th><?= $e($label) ?></th><td><?= $e($value) ?></td></tr><?php endforeach; ?></table>
<h2>PARTICIPANTES</h2><table><thead><tr><th>Nombre</th><th>Cargo</th></tr></thead><tbody><?php foreach ($participants as $participant): ?><tr><td><?= $e($participant['nombre']??'') ?></td><td><?= $e($participant['cargo']??'') ?></td></tr><?php endforeach; ?></tbody></table>
<h2>ORDEN DEL DÍA</h2><div class="text"><?= nl2br($e($data['orden_dia']??'')) ?></div><h2>DESARROLLO DE LA REUNIÓN / VISITA</h2><div class="text"><?= nl2br($e($data['desarrollo_reunion']??'')) ?></div>
<h2>ELABORACIÓN, REVISIÓN Y FIRMAS</h2><table class="field"><?php foreach (['elaboro_nombre'=>'Elaboró · nombre','elaboro_cargo'=>'Elaboró · cargo','reviso_nombre'=>'Revisó · nombre','reviso_cargo'=>'Revisó · cargo'] as $key=>$label): ?><tr><th><?= $e($label) ?></th><td><?= $e($data[$key]??'') ?></td></tr><?php endforeach; ?></table><div class="sign"><div><?= $signatureImage('firma_inspector') ?><?= $e($data['firma_funcionario_nombre']??'') ?><br>Firma del funcionario · <?= $e($data['firma_funcionario_cargo']??'') ?></div><div><?= $signatureImage('firma_propietario') ?><?= $e($data['firma_participante_nombre']??'') ?><br>Firma del participante · <?= $e($data['firma_participante_cargo']??'') ?></div></div></main><div class="print"><button onclick="window.print()">Imprimir / Guardar PDF</button></div></body></html>
