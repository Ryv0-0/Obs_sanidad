<?php
declare(strict_types=1);

function ordenarActasParaExportacion(
    PDO $pdo,
    array $ids,
    bool $incluirAncestros = false,
    bool $conservarOrdenSeleccion = false
): array
{
    $ids = array_values(array_unique(array_filter(
        array_map(
            static fn($id): int => is_scalar($id) ? (int)$id : 0,
            $ids
        ),
        static fn(int $id): bool => $id > 0
    )));

    if (!$ids || count($ids) > 100) {
        throw new InvalidArgumentException('Selecciona entre 1 y 100 formatos para exportar.');
    }

    $placeholders = [];
    $params = [];
    foreach ($ids as $index => $id) {
        $key = 'id_' . $index;
        $placeholders[] = ':' . $key;
        $params[$key] = $id;
    }

    $stmt = $pdo->prepare(
        'SELECT id, anexo_de_acta_id
         FROM actas_inspeccion
         WHERE id IN (' . implode(', ', $placeholders) . ')'
    );
    $stmt->execute($params);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (count($registros) !== count($ids)) {
        throw new RuntimeException('Uno o más formatos seleccionados ya no existen.');
    }
    if ($conservarOrdenSeleccion && !$incluirAncestros) {
        return $ids;
    }

    $porId = [];
    foreach ($registros as $registro) {
        $porId[(int)$registro['id']] = [
            'id' => (int)$registro['id'],
            'padre' => (int)($registro['anexo_de_acta_id'] ?? 0),
        ];
    }

    if ($incluirAncestros) {
        $pendientes = array_values(array_filter(array_map(
            static fn(array $registro): int => $registro['padre'],
            $porId
        )));
        while ($pendientes) {
            $padreId = array_pop($pendientes);
            if (isset($porId[$padreId])) {
                continue;
            }
            $stmtPadre = $pdo->prepare(
                'SELECT id, anexo_de_acta_id
                 FROM actas_inspeccion
                 WHERE id = :id
                 LIMIT 1'
            );
            $stmtPadre->execute(['id' => $padreId]);
            $padre = $stmtPadre->fetch(PDO::FETCH_ASSOC);
            if (!$padre) {
                throw new RuntimeException('No se encontró el formato original de uno de los anexos.');
            }
            $padreRegistro = [
                'id' => (int)$padre['id'],
                'padre' => (int)($padre['anexo_de_acta_id'] ?? 0),
            ];
            $porId[$padreRegistro['id']] = $padreRegistro;
            if ($padreRegistro['padre'] > 0) {
                $pendientes[] = $padreRegistro['padre'];
            }
        }
    }

    $hijos = [];
    $raices = [];
    foreach ($porId as $registro) {
        if ($registro['padre'] > 0 && isset($porId[$registro['padre']])) {
            $hijos[$registro['padre']][] = $registro['id'];
        } else {
            $raices[] = $registro['id'];
        }
    }
    sort($raices, SORT_NUMERIC);
    foreach ($hijos as &$listaHijos) {
        sort($listaHijos, SORT_NUMERIC);
    }
    unset($listaHijos);

    $ordenados = [];
    $visitados = [];
    $visitar = static function (int $id) use (&$visitar, &$ordenados, &$visitados, $hijos): void {
        if (isset($visitados[$id])) {
            return;
        }
        $visitados[$id] = true;
        $ordenados[] = $id;
        foreach ($hijos[$id] ?? [] as $hijo) {
            $visitar($hijo);
        }
    };
    foreach ($raices as $raiz) {
        $visitar($raiz);
    }
    foreach ($porId as $registro) {
        $visitar($registro['id']);
    }

    return $ordenados;
}

function renderizarDocumentoExportacionLote(array $ids, string $titulo): void
{
    $idsJson = json_encode(
        array_values($ids),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    );
    if ($idsJson === false || !$ids) {
        throw new RuntimeException('No hay formatos disponibles para preparar la exportación.');
    }
    $tituloHtml = htmlspecialchars($titulo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    ?>
    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= $tituloHtml ?> | OBS SANIDAD</title>
        <style>
            :root{font-family:Inter,"Segoe UI",Arial,sans-serif;color:#173b63;background:#f3f6fa}
            *{box-sizing:border-box}
            body{margin:0}
            .lote-toolbar{position:sticky;top:0;z-index:5;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:14px 5vw;background:#173b63;color:#fff;box-shadow:0 6px 20px #102f4b30}
            .lote-toolbar h1{margin:0;font-size:1.05rem}
            .lote-toolbar p{margin:3px 0 0;color:#d9e7f5;font-size:.88rem}
            .lote-toolbar button{border:0;border-radius:8px;padding:10px 16px;background:#fff;color:#173b63;font-weight:700;cursor:pointer;transition:transform .18s ease,box-shadow .18s ease}
            .lote-toolbar button:hover{transform:translateY(-2px);box-shadow:0 6px 16px #071d3038}
            .lote-toolbar button:disabled{opacity:.55;cursor:wait;transform:none}
            .lote-contenido{display:grid;gap:18px;padding:22px max(16px,5vw)}
            .lote-documento{overflow:hidden;border:1px solid #d6e0ea;border-radius:12px;background:#fff;box-shadow:0 10px 30px #173b6312;animation:entrada .35s ease both}
            .lote-documento iframe{display:block;width:100%;height:900px;border:0;background:#fff}
            .lote-error{padding:18px;color:#8f2525;background:#fff1f0;font-weight:600}
            @keyframes entrada{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
            @media print{
                @page{margin:0}
                body,.lote-contenido{padding:0;background:#fff}
                .lote-toolbar{display:none}
                .lote-contenido{display:block}
                .lote-documento{overflow:visible;border:0;border-radius:0;box-shadow:none;animation:none;break-after:page;page-break-after:always}
                .lote-documento:last-child{break-after:auto;page-break-after:auto}
                .lote-documento iframe{width:100%;border:0}
            }
            @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}}
        </style>
    </head>
    <body>
        <header class="lote-toolbar">
            <div>
                <h1><?= $tituloHtml ?></h1>
                <p id="lote-estado">Preparando <?= count($ids) ?> plantilla(s) original(es)…</p>
            </div>
            <button type="button" id="lote-imprimir" disabled>Preparando documento…</button>
        </header>
        <main class="lote-contenido" id="lote-contenido"></main>
        <script>
        (() => {
            const ids = <?= $idsJson ?>;
            const contenido = document.getElementById('lote-contenido');
            const estado = document.getElementById('lote-estado');
            const imprimir = document.getElementById('lote-imprimir');
            let pendientes = ids.length;

            const listo = () => {
                pendientes -= 1;
                if (pendientes > 0) return;
                estado.textContent = `${ids.length} plantilla(s) lista(s), en el orden solicitado.`;
                imprimir.disabled = false;
                imprimir.textContent = 'Imprimir / Guardar como PDF';
            };

            ids.forEach((id, indice) => {
                const hoja = document.createElement('section');
                hoja.className = 'lote-documento';
                const frame = document.createElement('iframe');
                frame.title = `Plantilla ${indice + 1} de ${ids.length}`;
                frame.src = `exportar_acta.php?id=${encodeURIComponent(id)}&lote=1`;
                frame.addEventListener('load', () => {
                    try {
                        const documento = frame.contentDocument;
                        if (!documento || !documento.documentElement) throw new Error('No se pudo leer la plantilla.');
                        const ajustar = () => {
                            const alto = Math.max(
                                documento.documentElement.scrollHeight,
                                documento.body ? documento.body.scrollHeight : 0,
                                documento.documentElement.offsetHeight
                            );
                            frame.style.height = `${alto + 12}px`;
                        };
                        ajustar();
                        documento.fonts?.ready.then(ajustar);
                        listo();
                    } catch (error) {
                        hoja.innerHTML = '<div class="lote-error">No se pudo cargar una plantilla. Recarga e inténtalo de nuevo.</div>';
                        listo();
                    }
                }, { once: true });
                hoja.appendChild(frame);
                contenido.appendChild(hoja);
            });

            imprimir.addEventListener('click', () => window.print());
        })();
        </script>
    </body>
    </html>
    <?php
}
