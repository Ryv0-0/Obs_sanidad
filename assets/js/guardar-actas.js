(() => {
    const script = document.currentScript;
    window.OBSSanidadGuardarActaUrl = script
        ? new URL('../../guardar_inspeccion_unificado.php', script.src).href
        : new URL('../guardar_inspeccion_unificado.php', window.location.href).href;
    window.OBSSanidadExportarActaUrl = script
        ? new URL('../../modulos/exportar_acta.php', script.src).href
        : new URL('../modulos/exportar_acta.php', window.location.href).href;
    window.OBSSanidadBorradoresUrl = script
        ? new URL('../../modulos/borradores_acta.php', script.src).href
        : new URL('../modulos/borradores_acta.php', window.location.href).href;
    if (script) {
        ['firmas-multiples.css', 'formularios-comunes.css'].forEach(nombre => {
            const stylesheet = document.createElement('link');
            stylesheet.rel = 'stylesheet';
            stylesheet.href = new URL(`../css/${nombre}`, script.src).href;
            document.head.appendChild(stylesheet);
        });
    }

    let formSequence = 0;
    const formFirmasReady = new WeakMap();
    const formCompletoReady = new WeakMap();
    const estadoBorrador = new WeakMap();
    const maximoEvidencias = 10;
    const camposNumeroActa = {
        '020': 'acta_numero',
        '021': 'acta_numero',
        '022': 'numero_acta_medida',
        '024': 'acta_numero',
        '025': 'acta_asociada_025',
        '026': 'acta_numero',
        '027': 'acta_aplicacion_ref_027',
        '030': 'acta_numero_030',
        '035': 'acta_numero',
        '036': 'numero_acta',
        '038': 'acta_numero',
        '039': 'acta_numero',
        '040': 'acta_numero',
        '041': 'acta_numero',
        '042': 'acta_numero',
        '043': 'num_acta',
        '044': 'acta_numero',
        '045': 'acta_numero_045',
        '092': 'acta_numero'
    };

    function obtenerClaveBorrador() {
        const url = new URL(window.location.href);
        let clave = url.searchParams.get('borrador') || '';
        if (!/^[a-zA-Z0-9_-]{20,80}$/.test(clave)) {
            clave = window.crypto?.randomUUID
                ? window.crypto.randomUUID()
                : `${Date.now()}-${Math.random().toString(36).slice(2)}`;
            url.searchParams.set('borrador', clave);
            window.history.replaceState(window.history.state, '', url.href);
        }
        return clave;
    }

    async function peticionBorrador(payload) {
        const response = await fetch(window.OBSSanidadBorradoresUrl, {
            method: 'POST',
            credentials: 'same-origin',
            cache: 'no-store',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        });
        const text = await response.text();
        let resultado;
        try {
            resultado = JSON.parse(text);
        } catch (error) {
            throw new Error(`El servidor no respondió JSON al conservar el borrador (HTTP ${response.status}).`);
        }
        if (!response.ok || !resultado.ok) {
            throw new Error(resultado.mensaje || `HTTP ${response.status}`);
        }
        return resultado;
    }

    function serializarFormulario(form) {
        const datos = {};
        const controles = Array.from(form.elements);
        const cantidades = new Map();
        controles.forEach(control => {
            if (control.name) cantidades.set(control.name, (cantidades.get(control.name) || 0) + 1);
        });

        controles.forEach(control => {
            const nombre = control.name;
            const tipo = (control.type || '').toLowerCase();
            if (
                !nombre || control.disabled
                || ['button', 'submit', 'reset', 'file', 'image'].includes(tipo)
            ) {
                return;
            }

            if (tipo === 'checkbox') {
                if ((cantidades.get(nombre) || 0) > 1 || nombre.endsWith('[]')) {
                    if (!Array.isArray(datos[nombre])) datos[nombre] = [];
                    if (control.checked) datos[nombre].push(control.value);
                } else {
                    datos[nombre] = control.checked ? control.value : '';
                }
                return;
            }

            if (tipo === 'radio') {
                if (!(nombre in datos)) datos[nombre] = '';
                if (control.checked) datos[nombre] = control.value;
                return;
            }

            if (control.tagName === 'SELECT' && control.multiple) {
                datos[nombre] = Array.from(control.selectedOptions, option => option.value);
                return;
            }

            const valor = control.value;
            if (nombre in datos) {
                if (!Array.isArray(datos[nombre])) datos[nombre] = [datos[nombre]];
                datos[nombre].push(valor);
            } else {
                datos[nombre] = valor;
            }
        });
        return datos;
    }

    function aplicarDatosFormulario(form, datos) {
        if (!datos || typeof datos !== 'object' || Array.isArray(datos)) return;
        const omitir = new Set([
            'evidencias_fotograficas',
            'evidencias_fotograficas_json'
        ]);
        Object.entries(datos).forEach(([nombre, valor]) => {
            if (omitir.has(nombre)) return;
            const encontrados = Array.from(form.elements).filter(control => control.name === nombre);
            encontrados.forEach(control => {
                const tipo = (control.type || '').toLowerCase();
                if (tipo === 'file' || tipo === 'button' || tipo === 'submit') return;
                if (tipo === 'checkbox') {
                    control.checked = Array.isArray(valor)
                        ? valor.map(String).includes(control.value)
                        : valor === true || String(valor) === control.value;
                } else if (tipo === 'radio') {
                    control.checked = String(valor) === control.value;
                } else if (control.tagName === 'SELECT' && control.multiple) {
                    const seleccionados = Array.isArray(valor) ? valor.map(String) : [String(valor)];
                    Array.from(control.options).forEach(option => {
                        option.selected = seleccionados.includes(option.value);
                    });
                } else if (Array.isArray(valor)) {
                    const indice = encontrados.indexOf(control);
                    control.value = valor[indice] === undefined ? '' : String(valor[indice]);
                } else if (valor !== null && valor !== undefined && typeof valor !== 'object') {
                    control.value = String(valor);
                }
            });
        });
    }

    function crearEstadoBorrador(form, formato) {
        let estado = estadoBorrador.get(form);
        if (estado) return estado;

        const estadoElemento = document.createElement('div');
        estadoElemento.className = 'estado-borrador-acta';
        estadoElemento.setAttribute('role', 'status');
        estadoElemento.setAttribute('aria-live', 'polite');
        estadoElemento.textContent = 'Borrador del servidor listo.';
        form.prepend(estadoElemento);

        estado = {
            formato,
            clave: obtenerClaveBorrador(),
            elemento: estadoElemento,
            timer: null,
            guardando: false,
            pendiente: false,
            sucio: false
        };
        form.dataset.claveBorrador = estado.clave;
        estadoBorrador.set(form, estado);

        const marcarCambio = () => {
            estado.sucio = true;
            estado.elemento.dataset.estado = 'pendiente';
            estado.elemento.textContent = 'Cambios pendientes de guardar en el servidor…';
            programarGuardadoBorrador(form);
        };
        form.addEventListener('input', marcarCambio);
        form.addEventListener('change', marcarCambio);
        return estado;
    }

    function programarGuardadoBorrador(form, espera = 1000) {
        const estado = estadoBorrador.get(form);
        if (!estado) return;
        if (estado.guardando) {
            estado.pendiente = true;
            return;
        }
        window.clearTimeout(estado.timer);
        estado.timer = window.setTimeout(() => {
            guardarBorradorEnServidor(form);
        }, espera);
    }

    function obtenerContenedorHerramientas(form) {
        let contenedor = form.querySelector('.acta-herramientas-comunes');
        if (contenedor) return contenedor;

        contenedor = document.createElement('div');
        contenedor.className = 'col-12 acta-herramientas-comunes';
        const botonesGuardar = Array.from(
            form.querySelectorAll('.btn-guardar-solo, .btn-guardar-exportar')
        );
        let bloqueGuardar = botonesGuardar[0]?.parentElement || null;
        while (
            bloqueGuardar &&
            bloqueGuardar !== form &&
            botonesGuardar.some(boton => !bloqueGuardar.contains(boton))
        ) {
            bloqueGuardar = bloqueGuardar.parentElement;
        }
        if (bloqueGuardar === form) {
            bloqueGuardar = botonesGuardar[0]?.parentElement === form
                ? botonesGuardar[0]
                : botonesGuardar[0]?.parentElement || null;
        }
        if (bloqueGuardar?.parentElement && form.contains(bloqueGuardar.parentElement)) {
            bloqueGuardar.parentElement.insertBefore(contenedor, bloqueGuardar);
        } else {
            form.appendChild(contenedor);
        }
        return contenedor;
    }

    async function guardarBorradorEnServidor(form, forzar = false) {
        const estado = estadoBorrador.get(form);
        if (!estado || (!forzar && !estado.sucio)) return false;
        if (estado.guardando) {
            estado.pendiente = true;
            return false;
        }

        estado.guardando = true;
        estado.sucio = false;
        estado.elemento.dataset.estado = 'guardando';
        estado.elemento.textContent = 'Guardando borrador en el servidor…';
        try {
            await peticionBorrador({
                accion: 'guardar',
                clave_borrador: estado.clave,
                formato: estado.formato,
                acta_id: form.querySelector('[name="id"]')?.value || null,
                datos: serializarFormulario(form)
            });
            estado.elemento.dataset.estado = 'guardado';
            estado.elemento.textContent = `Borrador guardado en el servidor · ${new Date().toLocaleTimeString()}`;
            return true;
        } catch (error) {
            estado.elemento.dataset.estado = 'error';
            estado.elemento.textContent = 'No se pudo guardar el borrador en el servidor.';
            console.error('Error al guardar el borrador del formato:', error);
            return false;
        } finally {
            estado.guardando = false;
            if (estado.pendiente || estado.sucio) {
                estado.pendiente = false;
                programarGuardadoBorrador(form, 500);
            }
        }
    }

    async function eliminarBorrador(form) {
        const estado = estadoBorrador.get(form);
        if (!estado) return;
        try {
            await peticionBorrador({
                accion: 'eliminar',
                clave_borrador: estado.clave,
                formato: estado.formato
            });
            estado.sucio = false;
        } catch (error) {
            console.error('No se pudo limpiar el borrador después de guardar el acta:', error);
        }
    }

    function formatoDelFormulario(form) {
        const campo = form.querySelector('[name="formato"], [name="tipo_formato"]');
        const boton = form.querySelector('.btn-guardar-solo[data-formato], .btn-guardar-exportar[data-formato]');
        return (campo?.value || form.dataset.formato || boton?.dataset.formato || '')
            .toString()
            .replace(/\D/g, '')
            .padStart(3, '0');
    }

    function mostrarNumeroActa(form, formato, numero) {
        const nombreCampo = camposNumeroActa[formato] || 'acta_numero';
        [nombreCampo, 'acta_numero'].forEach(nombre => {
            let campo = form.querySelector(`[name="${nombre}"]`);
            if (!campo) {
                campo = document.createElement('input');
                campo.type = 'hidden';
                campo.name = nombre;
                form.appendChild(campo);
            }
            campo.value = numero;
            if (campo.type !== 'hidden') campo.readOnly = true;
        });

        let aviso = form.querySelector('.numero-acta-automatico');
        if (!aviso) {
            aviso = document.createElement('div');
            aviso.className = 'numero-acta-automatico';
            aviso.innerHTML = 'Número de acta asignado: <strong></strong>';
            const primerCampoVisible = Array.from(form.children).find(element =>
                !['INPUT', 'BUTTON'].includes(element.tagName)
                && !(element.tagName === 'INPUT' && element.type === 'hidden')
            );
            form.insertBefore(aviso, primerCampoVisible || form.firstChild);
        }
        aviso.querySelector('strong').textContent = numero;
    }

    async function cargarNumeroActaSiguiente(form) {
        const id = form.querySelector('[name="id"]')?.value;
        if (id && /^\d+$/.test(id) && Number(id) > 0) return;

        const formato = formatoDelFormulario(form);
        if (!/^\d{3}$/.test(formato)) return;

        try {
            const response = await fetch(window.OBSSanidadGuardarActaUrl, {
                method: 'POST',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ accion: 'siguiente_acta' })
            });
            const responseText = await response.text();
            let result;
            try {
                result = JSON.parse(responseText);
            } catch (error) {
                console.error('Respuesta no JSON al consultar el consecutivo:', {
                    url: response.url,
                    status: response.status,
                    redirected: response.redirected,
                    contentType: response.headers.get('content-type'),
                    body: responseText.slice(0, 2000),
                    error
                });
                throw new Error(
                    `El servidor devolvió una respuesta no JSON (HTTP ${response.status}, ${response.url}). ${responseText.slice(0, 350)}`
                );
            }
            if (!response.ok || !result.ok || !/^\d+$/.test(String(result.acta_numero || ''))) {
                throw new Error(result.mensaje || `HTTP ${response.status}`);
            }
            mostrarNumeroActa(form, formato, String(result.acta_numero));
        } catch (error) {
            console.error('No se pudo consultar el consecutivo de acta:', error);
        }
    }

    function normalizarClaveFirma(value) {
        return value
            .toString()
            .toLowerCase()
            .replace(/canvas|input|signature|firma|base64|b64|png|ftgsa|ft|gsa/g, '')
            .replace(/[^a-z0-9]/g, '');
    }

    function esCanvasFirma(canvas) {
        return /firma|signature|inspector|propietario|responsable|testigo|funcionario|participante|ciudadano|entregado|recibido|func\d|estab\d|\bf[12]\b|\br[12]\b/i
            .test(`${canvas.id} ${canvas.className} ${canvas.getAttribute('aria-label') || ''}`);
    }

    function hiddenFirmaParaCanvas(canvas) {
        const form = canvas.closest('form');
        if (!form) return null;

        const hiddenFields = Array.from(
            form.querySelectorAll('input[type="hidden"]')
        ).filter(input => /firma|signature/i.test(`${input.name} ${input.id}`));

        const explicitName = canvas.dataset.nombreFirma
            || canvas.dataset.firmaHiddenName;
        if (explicitName) {
            const exact = hiddenFields.find(input =>
                input.name === explicitName || input.id === explicitName
            );
            if (exact) return exact;
        }

        const canvasKey = normalizarClaveFirma(canvas.id);
        const exactMatch = hiddenFields.find(input =>
            normalizarClaveFirma(input.id) === canvasKey
            || normalizarClaveFirma(input.name) === canvasKey
        );
        if (exactMatch) return exactMatch;

        const canvasTokens = canvas.id
            .toLowerCase()
            .split(/[^a-z0-9]+/)
            .filter(token => token && !['canvas', 'firma', 'input', 'ft', 'gsa'].includes(token));
        let bestMatch = null;
        let bestScore = 0;

        hiddenFields.forEach(input => {
            const candidate = `${input.id} ${input.name}`.toLowerCase();
            const score = canvasTokens.reduce(
                (total, token) => total + (candidate.includes(token) ? token.length : 0),
                0
            );
            if (score > bestScore) {
                bestMatch = input;
                bestScore = score;
            }
        });

        if (bestMatch) return bestMatch;

        const fallbackName = explicitName || `firma_${canvasKey || 'adicional'}`;
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = fallbackName;
        hidden.dataset.firmaCanvasField = 'true';
        form.appendChild(hidden);
        return hidden;
    }

    function sincronizarCanvas(canvas) {
        const input = hiddenFirmaParaCanvas(canvas);
        if (!input) return;

        if (canvas.dataset.firmaLimpiada === 'true') {
            input.value = '';
            return;
        }

        if (canvas.dataset.firmaTocada !== 'true') return;
        input.value = canvas.toDataURL('image/png');
        canvas.dataset.firmaLimpiada = 'false';
    }

    function sincronizarFirmas(form) {
        form.querySelectorAll('canvas').forEach(canvas => {
            if (esCanvasFirma(canvas)) sincronizarCanvas(canvas);
        });
    }

    function inicializarCanvas(canvas) {
        if (canvas.dataset.firmaInicializada === 'true') return;
        canvas.dataset.firmaInicializada = 'true';
        canvas.style.touchAction = 'none';

        const context = canvas.getContext('2d', { willReadFrequently: true });
        context.lineWidth = 2;
        context.lineCap = 'round';
        context.lineJoin = 'round';
        context.strokeStyle = '#111827';
        let dibujando = false;

        const posicion = event => {
            const rect = canvas.getBoundingClientRect();
            return {
                x: (event.clientX - rect.left) * (canvas.width / rect.width),
                y: (event.clientY - rect.top) * (canvas.height / rect.height)
            };
        };

        canvas.addEventListener('pointerdown', event => {
            event.preventDefault();
            canvas.setPointerCapture(event.pointerId);
            dibujando = true;
            canvas.dataset.firmaTocada = 'true';
            canvas.dataset.firmaLimpiada = 'false';
            const point = posicion(event);
            context.beginPath();
            context.moveTo(point.x, point.y);
            context.lineTo(point.x + 0.1, point.y + 0.1);
            context.stroke();
        });

        canvas.addEventListener('pointermove', event => {
            if (!dibujando) return;
            event.preventDefault();
            const point = posicion(event);
            context.lineTo(point.x, point.y);
            context.stroke();
        });

        const terminarTrazo = event => {
            if (!dibujando) return;
            dibujando = false;
            if (event && canvas.hasPointerCapture(event.pointerId)) {
                canvas.releasePointerCapture(event.pointerId);
            }
            sincronizarCanvas(canvas);
        };

        canvas.addEventListener('pointerup', terminarTrazo);
        canvas.addEventListener('pointercancel', terminarTrazo);

        const hidden = hiddenFirmaParaCanvas(canvas);
        if (hidden && /^data:image\/png;base64,/.test(hidden.value)) {
            const image = new Image();
            image.onload = () => {
                context.drawImage(image, 0, 0, canvas.width, canvas.height);
            };
            image.src = hidden.value;
        }
    }

    function controlesDeFirma(bloque) {
        return Array.from(bloque.querySelectorAll('input, select, textarea')).filter(control => {
            const tipo = (control.type || '').toLowerCase();
            return tipo !== 'hidden'
                && !['button', 'submit', 'reset', 'file', 'image'].includes(tipo);
        });
    }

    function bloqueDeFirma(canvas) {
        const form = canvas.closest('form');
        let candidato = canvas.parentElement;
        while (candidato && candidato !== form) {
            const canvases = Array.from(candidato.querySelectorAll('canvas')).filter(esCanvasFirma);
            if (canvases.length === 1 && controlesDeFirma(candidato).length > 0) {
                return candidato;
            }
            candidato = candidato.parentElement;
        }
        return canvas.parentElement;
    }

    function categoriaDeFirma(canvas, bloque) {
        const contexto = `${canvas.id} ${canvas.getAttribute('aria-label') || ''} ${bloque.textContent || ''}`
            .toLowerCase();
        return /establecimiento|propietario|representante|administrador|laboratorio|interesado|cliente/.test(contexto)
            ? 'establecimiento'
            : 'funcionario';
    }

    function etiquetasDeCampos(bloque) {
        const usados = new Set();
        return controlesDeFirma(bloque).map((control, indice) => {
            const label = Array.from(bloque.querySelectorAll('label')).find(item =>
                control.id && item.htmlFor === control.id
            ) || control.closest('label');
            const etiqueta = (label?.textContent || control.name || `Campo ${indice + 1}`)
                .trim()
                .replace(/\s+/g, ' ');
            let clave = (control.name || control.id || `campo_${indice + 1}`)
                .replace(/\[\]/g, '')
                .replace(/[^a-zA-Z0-9_-]/g, '_')
                .replace(/^_+|_+$/g, '') || `campo_${indice + 1}`;
            const base = clave;
            let sufijo = 2;
            while (usados.has(clave)) {
                clave = `${base}_${sufijo++}`;
            }
            usados.add(clave);
            return { control, etiqueta, clave };
        });
    }

    function crearCampoAdicional(campo, formIndex, categoria, indice, valores = {}) {
        const contenedor = document.createElement('div');
        contenedor.className = 'firma-adicional-campo';

        const id = `firma-adicional-${formIndex}-${categoria}-${indice}-${campo.clave}`;
        const label = document.createElement('label');
        label.htmlFor = id;
        label.textContent = campo.etiqueta;

        const control = campo.control.cloneNode(true);
        control.id = id;
        control.name = `firmas_adicionales[${categoria}][${indice}][campos][${campo.clave}]`;
        control.removeAttribute('form');
        control.disabled = false;
        control.readOnly = false;
        if (control.type === 'checkbox' || control.type === 'radio') {
            control.checked = false;
        } else if (control.tagName === 'SELECT') {
            control.selectedIndex = 0;
        } else if (control.tagName === 'TEXTAREA') {
            control.value = '';
        } else {
            control.value = '';
        }
        if (typeof valores[campo.clave] === 'string') {
            if (control.type === 'checkbox' || control.type === 'radio') {
                control.checked = control.value === valores[campo.clave];
            } else {
                control.value = valores[campo.clave];
            }
        }

        const etiquetaGuardada = document.createElement('input');
        etiquetaGuardada.type = 'hidden';
        etiquetaGuardada.name = `firmas_adicionales[${categoria}][${indice}][etiquetas][${campo.clave}]`;
        etiquetaGuardada.value = campo.etiqueta;
        contenedor.append(label, control, etiquetaGuardada);
        return contenedor;
    }

    function crearFirmante(categoria, indice, formIndex, campos, agregarOtro, datosIniciales = {}) {
        const fila = document.createElement('div');
        fila.className = 'firma-adicional-fila';

        const idBase = `firma-adicional-${formIndex}-${categoria}-${indice}`;
        const titulo = document.createElement('h4');
        titulo.className = 'firma-adicional-titulo';
        titulo.textContent = categoria === 'establecimiento'
            ? `Firmante adicional del establecimiento ${indice + 1}`
            : `Funcionario adicional ${indice + 1}`;
        fila.appendChild(titulo);

        const valores = datosIniciales.campos && typeof datosIniciales.campos === 'object'
            ? datosIniciales.campos
            : {};
        if (typeof datosIniciales.nombre === 'string' && !Object.keys(valores).length) {
            const campoNombre = campos.find(campo => /nombre/i.test(campo.clave));
            if (campoNombre) {
                valores[campoNombre.clave] = datosIniciales.nombre;
            } else {
                valores.nombre = datosIniciales.nombre;
            }
        }
        campos.forEach(campo => {
            fila.appendChild(crearCampoAdicional(campo, formIndex, categoria, indice, valores));
        });

        const firmaLabel = document.createElement('label');
        firmaLabel.htmlFor = `${idBase}-canvas`;
        firmaLabel.textContent = 'Firma';

        const canvas = document.createElement('canvas');
        canvas.id = `${idBase}-canvas`;
        canvas.width = 560;
        canvas.height = 140;
        canvas.className = 'firma-adicional-canvas';
        canvas.dataset.firmaHiddenName = `firmas_adicionales[${categoria}][${indice}][firma]`;
        canvas.setAttribute('aria-label', `Firma adicional de ${categoria}`);

        const agregar = document.createElement('button');
        agregar.type = 'button';
        agregar.className = 'firma-adicional-agregar';
        agregar.textContent = '+';
        agregar.setAttribute('aria-label', 'Agregar otro firmante con los mismos campos');
        agregar.title = 'Agregar otro firmante';
        agregar.addEventListener('click', agregarOtro);

        const controles = document.createElement('div');
        controles.className = 'firma-canvas-controles';
        controles.append(agregar, canvas);

        const firma = document.createElement('input');
        firma.type = 'hidden';
        firma.name = `firmas_adicionales[${categoria}][${indice}][firma]`;
        firma.dataset.firmaCanvasField = 'true';
        firma.value = typeof datosIniciales.firma === 'string' ? datosIniciales.firma : '';

        const limpiar = document.createElement('button');
        limpiar.type = 'button';
        limpiar.className = 'firma-adicional-limpiar';
        limpiar.textContent = 'Limpiar firma';
        limpiar.addEventListener('click', () => {
            canvas.getContext('2d', { willReadFrequently: true })
                .clearRect(0, 0, canvas.width, canvas.height);
            canvas.dataset.firmaLimpiada = 'true';
            firma.value = '';
        });

        fila.append(firmaLabel, controles, firma, limpiar);
        return fila;
    }

    async function datosGuardadosDelFormulario(form) {
        if (form.dataset.edicion) {
            try {
                const datos = JSON.parse(form.dataset.edicion);
                return datos && typeof datos === 'object' && !Array.isArray(datos)
                    ? datos
                    : {};
            } catch (error) {
                console.error('No se pudieron cargar las firmas guardadas del formato:', error);
                form.dataset.firmasError = 'true';
                return {};
            }
        }

        const id = form.querySelector('[name="id"]')?.value;
        if (!id || !/^\d+$/.test(id) || Number(id) < 1) return {};

        try {
            const response = await fetch(
                `../modulos/datos_acta.php?id=${encodeURIComponent(id)}`,
                { credentials: 'same-origin', cache: 'no-store' }
            );
            const resultado = await response.json();
            if (!response.ok || !resultado.ok || !resultado.datos || typeof resultado.datos !== 'object') {
                throw new Error(resultado.mensaje || 'No se pudieron recuperar las firmas guardadas.');
            }
            form.dataset.edicion = JSON.stringify(resultado.datos);
            return resultado.datos;
        } catch (error) {
            form.dataset.firmasError = 'true';
            form.dataset.firmasErrorMessage = error.message || 'No se pudieron recuperar las firmas guardadas.';
            console.error('No se pudieron recuperar las firmas del acta:', error);
            return {};
        }
    }

    async function agregarFirmantes(form) {
        if (form.dataset.firmasAdicionales === 'true') return;
        form.dataset.firmasAdicionales = 'true';
        formSequence += 1;
        const datosGuardados = await datosGuardadosDelFormulario(form);

        form.querySelectorAll('input[type="hidden"]').forEach(input => {
            if (!/firma|signature/i.test(`${input.name} ${input.id}`) || input.value) return;
            const savedValue = datosGuardados[input.name];
            if (typeof savedValue === 'string') input.value = savedValue;
        });

        const grupos = new Map();
        const contadores = new Map();
        form.querySelectorAll('canvas').forEach(canvas => {
            if (!esCanvasFirma(canvas)) return;
            const bloque = bloqueDeFirma(canvas);
            if (!bloque) return;

            const categoria = categoriaDeFirma(canvas, bloque);
            const campos = etiquetasDeCampos(bloque);
            const boton = document.createElement('button');
            boton.type = 'button';
            boton.className = 'firma-adicional-agregar';
            boton.textContent = '+';
            boton.setAttribute('aria-label', 'Agregar firmante con los mismos campos');
            boton.title = 'Agregar otro firmante';

            const controlesFirma = document.createElement('div');
            controlesFirma.className = 'firma-canvas-controles';
            canvas.parentNode.insertBefore(controlesFirma, canvas);
            controlesFirma.append(boton, canvas);

            if (!contadores.has(categoria)) contadores.set(categoria, 0);
            const agregar = (datos = {}) => {
                const siguiente = contadores.get(categoria);
                contadores.set(categoria, siguiente + 1);
                const fila = crearFirmante(
                    categoria,
                    siguiente,
                    formSequence,
                    campos,
                    agregar,
                    datos
                );
                bloque.appendChild(fila);
                fila.querySelectorAll('canvas').forEach(inicializarCanvas);
            };
            boton.addEventListener('click', () => agregar());

            if (!grupos.has(categoria)) {
                grupos.set(categoria, { agregar });
            }
        });

        Object.entries(datosGuardados.firmas_adicionales || {}).forEach(([categoria, firmantes]) => {
            const grupo = grupos.get(categoria);
            if (!grupo || !firmantes || typeof firmantes !== 'object') return;
            Object.values(firmantes).forEach(datosFirmante => {
                if (datosFirmante && typeof datosFirmante === 'object') {
                    grupo.agregar(datosFirmante);
                }
            });
        });
    }

    function prepararFormulario(form) {
        let ready = formFirmasReady.get(form);
        if (!ready) {
            ready = agregarFirmantes(form).then(() => {
                form.querySelectorAll('canvas').forEach(canvas => {
                    if (esCanvasFirma(canvas)) inicializarCanvas(canvas);
                });
            });
            formFirmasReady.set(form, ready);
        }
        return ready;
    }

    function obtenerEvidenciasIniciales(datos, form) {
        let evidencias = datos?.evidencias_fotograficas;
        if (typeof evidencias === 'string') {
            try {
                evidencias = JSON.parse(evidencias);
            } catch (error) {
                console.error('No se pudieron leer las evidencias del borrador:', error);
                evidencias = [];
            }
        }
        if (!Array.isArray(evidencias)) {
            const json = datos?.evidencias_fotograficas_json;
            if (typeof json === 'string') {
                try {
                    evidencias = JSON.parse(json);
                } catch (error) {
                    console.error('No se pudieron leer las evidencias del borrador:', error);
                    evidencias = [];
                }
            }
        }
        if (!Array.isArray(evidencias)) evidencias = [];

        evidencias = evidencias.filter(item =>
            item && typeof item === 'object'
            && typeof item.src === 'string'
            && /^data:image\/(?:jpeg|png|webp);base64,/.test(item.src)
        ).slice(0, maximoEvidencias);

        const fotoAnterior = datos?.foto_evidencia_b64
            || form.querySelector('[name="foto_evidencia_b64"]')?.value
            || '';
        if (
            !evidencias.length
            && typeof fotoAnterior === 'string'
            && /^data:image\/(?:jpeg|png|webp);base64,/.test(fotoAnterior)
        ) {
            evidencias.push({ nombre: 'Evidencia anterior', src: fotoAnterior });
        }
        return evidencias;
    }

    function ocultarControlesEvidenciaAnterior(form) {
        form.querySelectorAll('input[type="file"]').forEach(input => {
            if (!/foto_evidencia/i.test(`${input.name} ${input.id} ${input.className}`)) return;
            const contenedor = input.closest('.card')?.parentElement
                || input.closest('.form-group, .mb-3')
                || input.parentElement;
            if (contenedor) contenedor.hidden = true;
        });
        form.querySelectorAll('.contenedor-preview-foto').forEach(preview => {
            preview.hidden = true;
        });
        form.querySelectorAll(
            'button.btn-vincular-gps, button[id^="btn-capturar-ubicacion"], button[onclick*="obtenerGPS"]'
        ).forEach(boton => {
            const contenedor = boton.closest('.d-flex');
            if (contenedor) contenedor.hidden = true;
            else boton.hidden = true;
        });
        form.querySelectorAll('[id^="gps-status-"], .gps-status-label').forEach(estado => {
            estado.hidden = true;
        });
    }

    function dibujarListaEvidencias(lista, hidden, evidencias, estado) {
        lista.replaceChildren();
        evidencias.forEach((foto, indice) => {
            const tarjeta = document.createElement('div');
            tarjeta.className = 'evidencia-acta-item';
            const imagen = document.createElement('img');
            imagen.src = foto.src;
            imagen.alt = foto.nombre || `Evidencia ${indice + 1}`;
            const nombre = document.createElement('span');
            nombre.textContent = foto.nombre || `Evidencia ${indice + 1}`;
            const quitar = document.createElement('button');
            quitar.type = 'button';
            quitar.textContent = 'Quitar foto';
            quitar.addEventListener('click', () => {
                evidencias.splice(indice, 1);
                hidden.value = JSON.stringify(evidencias);
                const legado = hidden.form.querySelector('[name="foto_evidencia_b64"]');
                if (legado) legado.value = '';
                dibujarListaEvidencias(lista, hidden, evidencias, estado);
                estado.sucio = true;
                programarGuardadoBorrador(hidden.form);
            });
            tarjeta.append(imagen, nombre, quitar);
            lista.appendChild(tarjeta);
        });
    }

    function leerBlobComoDataUrl(blob) {
        return new Promise((resolve, reject) => {
            const lector = new FileReader();
            lector.onload = () => resolve(String(lector.result || ''));
            lector.onerror = () => reject(new Error('No se pudo leer la imagen comprimida.'));
            lector.readAsDataURL(blob);
        });
    }

    async function comprimirEvidencia(archivo) {
        if (!archivo.type.startsWith('image/')) {
            throw new Error(`${archivo.name} no es un archivo de imagen.`);
        }
        if (archivo.size > 20 * 1024 * 1024) {
            throw new Error(`${archivo.name} supera el máximo de 20 MB antes de comprimir.`);
        }

        const url = URL.createObjectURL(archivo);
        try {
            const imagen = new Image();
            imagen.src = url;
            await imagen.decode();
            const dimensionMayor = Math.max(imagen.naturalWidth, imagen.naturalHeight);
            if (!dimensionMayor) throw new Error(`No se pudo abrir ${archivo.name}.`);

            const canvas = document.createElement('canvas');
            const contexto = canvas.getContext('2d', { alpha: false });
            if (!contexto) throw new Error('No se pudo preparar la compresión de la foto.');

            let blobFinal = null;
            for (const limite of [1280, 1024, 800]) {
                const escala = Math.min(1, limite / dimensionMayor);
                canvas.width = Math.max(1, Math.round(imagen.naturalWidth * escala));
                canvas.height = Math.max(1, Math.round(imagen.naturalHeight * escala));
                contexto.drawImage(imagen, 0, 0, canvas.width, canvas.height);

                for (const calidad of [0.76, 0.65, 0.54, 0.45]) {
                    const blob = await new Promise(resolve =>
                        canvas.toBlob(resolve, 'image/jpeg', calidad)
                    );
                    if (blob && (!blobFinal || blob.size < blobFinal.size)) blobFinal = blob;
                    if (blob && blob.size <= 330000) {
                        blobFinal = blob;
                        break;
                    }
                }
                if (blobFinal && blobFinal.size <= 330000) break;
            }
            canvas.width = 0;
            canvas.height = 0;
            if (!blobFinal || blobFinal.size > 330000) {
                throw new Error(`${archivo.name} no se pudo comprimir al tamaño permitido.`);
            }

            const src = await leerBlobComoDataUrl(blobFinal);
            if (src.length > 450000) {
                throw new Error(`${archivo.name} supera el tamaño permitido después de comprimir.`);
            }
            return { nombre: archivo.name.slice(0, 160), src };
        } finally {
            URL.revokeObjectURL(url);
        }
    }

    async function inicializarEvidencias(form, datos, estado) {
        if (form.dataset.evidenciasInicializadas === 'true') return;
        form.dataset.evidenciasInicializadas = 'true';
        ocultarControlesEvidenciaAnterior(form);

        const hidden = form.querySelector('[name="evidencias_fotograficas_json"]')
            || document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'evidencias_fotograficas_json';
        if (!hidden.form) form.appendChild(hidden);

        const evidencias = obtenerEvidenciasIniciales(datos, form);
        for (let indice = 0; indice < evidencias.length; indice += 1) {
            if (evidencias[indice].src.length <= 450000) continue;
            try {
                const blob = await fetch(evidencias[indice].src).then(response => response.blob());
                evidencias[indice] = await comprimirEvidencia(
                    new File([blob], evidencias[indice].nombre || 'evidencia.jpg', { type: blob.type })
                );
            } catch (error) {
                console.error('No se pudo comprimir una evidencia anterior:', error);
            }
        }
        hidden.value = JSON.stringify(evidencias);
        const evidenciaAnterior = form.querySelector('[name="foto_evidencia_b64"]');
        if (evidenciaAnterior) evidenciaAnterior.value = '';

        const seccion = document.createElement('section');
        seccion.className = 'evidencias-acta';
        const titulo = document.createElement('h2');
        titulo.textContent = 'Evidencias fotográficas';
        const descripcion = document.createElement('p');
        descripcion.textContent = `Puedes adjuntar hasta ${maximoEvidencias} fotos. Se comprimen y se guardan con el borrador y el acta.`;
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.multiple = true;
        input.setAttribute('aria-label', 'Seleccionar evidencias fotográficas');
        const estadoFotos = document.createElement('div');
        estadoFotos.setAttribute('role', 'status');
        estadoFotos.className = 'small text-muted mb-2';
        const lista = document.createElement('div');
        lista.className = 'evidencias-acta-lista';
        seccion.append(titulo, descripcion, input, estadoFotos, lista);

        obtenerContenedorHerramientas(form).appendChild(seccion);

        dibujarListaEvidencias(lista, hidden, evidencias, estado);
        input.addEventListener('change', async () => {
            const archivos = Array.from(input.files || []);
            input.value = '';
            if (!archivos.length) return;

            let agregadas = 0;
            for (const archivo of archivos) {
                if (evidencias.length >= maximoEvidencias) {
                    estadoFotos.textContent = `El máximo es de ${maximoEvidencias} fotos por acta.`;
                    break;
                }
                try {
                    const foto = await comprimirEvidencia(archivo);
                    evidencias.push(foto);
                    agregadas += 1;
                } catch (error) {
                    estadoFotos.textContent = error.message || 'No se pudo procesar una foto.';
                    console.error('No se pudo procesar la evidencia fotográfica:', error);
                }
            }
            if (agregadas) {
                hidden.value = JSON.stringify(evidencias);
                const legado = form.querySelector('[name="foto_evidencia_b64"]');
                if (legado) legado.value = '';
                dibujarListaEvidencias(lista, hidden, evidencias, estado);
                estadoFotos.textContent = `${evidencias.length} de ${maximoEvidencias} fotos adjuntas.`;
                estado.sucio = true;
                programarGuardadoBorrador(form);
            }
        });
    }

    function inicializarControlCoordenadas(form, estado) {
        if (form.dataset.coordenadasInicializadas === 'true') return;
        form.dataset.coordenadasInicializadas = 'true';

        let latitud = form.querySelector('[name="latitud"], [name="latitude"], [name="gps_latitud"]');
        let longitud = form.querySelector('[name="longitud"], [name="longitude"], [name="gps_longitud"], [name="lng"]');
        if (!latitud) {
            latitud = document.createElement('input');
            latitud.type = 'hidden';
            latitud.name = 'latitud';
            form.appendChild(latitud);
        }
        if (!longitud) {
            longitud = document.createElement('input');
            longitud.type = 'hidden';
            longitud.name = 'longitud';
            form.appendChild(longitud);
        }
        const coordenadasTexto = form.querySelector('[name="coordenadas_gps"], [name="coordenadas"]');
        if ((!latitud.value || !longitud.value) && coordenadasTexto?.value) {
            const valores = coordenadasTexto.value.match(/-?\d+(?:\.\d+)?/g) || [];
            if (valores.length >= 2) {
                latitud.value = valores[0];
                longitud.value = valores[1];
            }
        }

        const bloque = document.createElement('div');
        bloque.className = 'coordenadas-acta';
        const boton = document.createElement('button');
        boton.type = 'button';
        boton.textContent = 'Vincular coordenadas';
        const estadoUbicacion = document.createElement('span');
        estadoUbicacion.setAttribute('role', 'status');
        if (latitud.value && longitud.value) {
            estadoUbicacion.textContent = `Coordenadas vinculadas: ${latitud.value}, ${longitud.value}`;
        }
        boton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                estadoUbicacion.textContent = 'Este navegador no permite obtener la ubicación.';
                return;
            }
            boton.disabled = true;
            estadoUbicacion.textContent = 'Obteniendo ubicación…';
            navigator.geolocation.getCurrentPosition(position => {
                latitud.value = position.coords.latitude.toFixed(7);
                longitud.value = position.coords.longitude.toFixed(7);
                if (coordenadasTexto) {
                    coordenadasTexto.value = `${latitud.value}, ${longitud.value}`;
                }
                estadoUbicacion.textContent = `Coordenadas vinculadas: ${latitud.value}, ${longitud.value}`;
                boton.disabled = false;
                estado.sucio = true;
                programarGuardadoBorrador(form);
            }, error => {
                const mensajes = {
                    1: 'Permite el acceso a la ubicación para vincular coordenadas.',
                    2: 'No fue posible determinar la ubicación del dispositivo.',
                    3: 'Se agotó el tiempo de espera al obtener la ubicación.'
                };
                estadoUbicacion.textContent = mensajes[error.code] || 'No se pudo obtener la ubicación.';
                boton.disabled = false;
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
        });
        bloque.append(boton, estadoUbicacion);
        obtenerContenedorHerramientas(form).appendChild(bloque);
    }

    async function inicializarFormularioCompleto(form) {
        let ready = formCompletoReady.get(form);
        if (ready) return ready;

        const formato = formatoDelFormulario(form);
        if (!/^\d{3}$/.test(formato)) return Promise.resolve();
        const estado = crearEstadoBorrador(form, formato);
        const idUrl = new URL(window.location.href).searchParams.get('id');
        if (idUrl && /^\d+$/.test(idUrl) && Number(idUrl) > 0) {
            let campoId = form.querySelector('[name="id"]');
            if (!campoId) {
                campoId = document.createElement('input');
                campoId.type = 'hidden';
                campoId.name = 'id';
                form.appendChild(campoId);
            }
            if (!campoId.value || Number(campoId.value) < 1) campoId.value = idUrl;
        }

        ready = (async () => {
            let datosBorrador = null;
            try {
                const respuesta = await peticionBorrador({
                    accion: 'cargar',
                    clave_borrador: estado.clave,
                    formato
                });
                datosBorrador = respuesta.borrador?.datos || null;
            } catch (error) {
                estado.elemento.dataset.estado = 'error';
                estado.elemento.textContent = 'No se pudo recuperar el borrador del servidor.';
                console.error('Error al recuperar el borrador del formato:', error);
            }

            if (datosBorrador && !estado.sucio) {
                form.dataset.edicion = JSON.stringify(datosBorrador);
            }
            await prepararFormulario(form);

            let datosActa = datosBorrador;
            if (!datosActa) {
                datosActa = await datosGuardadosDelFormulario(form);
            }
            if (!estado.sucio && datosActa) {
                aplicarDatosFormulario(form, datosActa);
            }

            await inicializarEvidencias(form, datosActa || {}, estado);
            inicializarControlCoordenadas(form, estado);
            if (datosBorrador && !estado.sucio) {
                estado.elemento.dataset.estado = 'guardado';
                estado.elemento.textContent = 'Borrador recuperado del servidor.';
            } else if (estado.elemento.dataset.estado !== 'error') {
                estado.elemento.textContent = 'Los cambios se guardarán automáticamente en el servidor.';
            }
        })().catch(error => {
            console.error('No se pudo preparar el formulario para recuperar borradores:', error);
            estado.elemento.dataset.estado = 'error';
            estado.elemento.textContent = 'No se pudo preparar el guardado automático.';
            throw error;
        });
        formCompletoReady.set(form, ready);
        return ready;
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('form').forEach(form => {
            if (
                !form.querySelector('[name="formato"], [name="tipo_formato"]')
                && !form.querySelector('.btn-guardar-solo, .btn-guardar-exportar')
            ) {
                return;
            }
            inicializarFormularioCompleto(form);
            cargarNumeroActaSiguiente(form);
        });
    });

    document.addEventListener('click', event => {
        const form = event.target.closest('form');
        if (!form) return;

        const button = event.target.closest('button');
        if (button) {
            const targetId = button.dataset.limpiarFirma
                || (button.getAttribute('onclick') || '').match(/(?:limpiarCanvas|limpiarFirma)\(['"]([^'"]+)['"]\)/)?.[1]
                || (button.id.startsWith('clear-') ? `canvas-${button.id.slice(6)}` : '');
            const targetCanvas = targetId
                ? document.getElementById(targetId)
                : button.closest('.firma-adicional-fila')?.querySelector('canvas');
            if (
                targetCanvas
                && /limpiar|borrar/i.test(`${button.textContent} ${button.getAttribute('onclick') || ''}`)
            ) {
                targetCanvas.dataset.firmaLimpiada = 'true';
                const hidden = hiddenFirmaParaCanvas(targetCanvas);
                if (hidden) hidden.value = '';
            }
        }

    }, true);

    document.addEventListener('submit', event => {
        sincronizarFirmas(event.target);
    }, true);

    window.OBSSanidadFirmas = {
        inicializarCanvas,
        esCanvasFirma,
        sincronizarFirmas,
        mostrarNumeroActa,
        ready: prepararFormulario,
        formularioReady: inicializarFormularioCompleto,
        guardarBorrador: guardarBorradorEnServidor,
        eliminarBorrador
    };
})();

document.addEventListener('click', async (event) => {
    const boton = event.target.closest(
        '.btn-guardar-solo, .btn-guardar-exportar'
    );

    if (!boton) return;

    const formulario = boton.closest('form');

    if (!formulario) {
        alert('No se encontró el formulario que se desea guardar.');
        return;
    }

    event.preventDefault();
    event.stopPropagation();

    if (formulario.dataset.guardando === '1') return;

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const exportar = boton.classList.contains('btn-guardar-exportar');
    const ventanaPDF = exportar ? window.open('about:blank', '_blank') : null;

    if (exportar && !ventanaPDF) {
        alert('Permite las ventanas emergentes para generar el PDF.');
        return;
    }

    const formatoInput = formulario.querySelector(
        '[name="formato"], [name="tipo_formato"]'
    );

    const formato = (
        formatoInput?.value ||
        formulario.dataset.formato ||
        boton.dataset.formato ||
        ''
    ).toString().replace(/\D/g, '').padStart(3, '0');

    if (!/^\d{3}$/.test(formato)) {
        if (ventanaPDF) ventanaPDF.close();
        alert('No se pudo identificar el formato del acta.');
        return;
    }

    const textoOriginal = boton.textContent;

    formulario.dataset.guardando = '1';
    boton.disabled = true;
    boton.textContent = 'Guardando...';

    try {
        await window.OBSSanidadFirmas?.formularioReady(formulario);
        if (formulario.dataset.firmasError === 'true') {
            throw new Error(
                formulario.dataset.firmasErrorMessage
                || 'No se pudieron recuperar las firmas guardadas; vuelve a cargar el formato antes de guardar.'
            );
        }
        window.OBSSanidadFirmas?.sincronizarFirmas(formulario);
        await window.OBSSanidadFirmas?.guardarBorrador(formulario, true);
        const datos = new FormData(formulario);

        datos.set('formato', formato);
        if (!formulario.dataset.claveCliente) {
            const claveStorage = `obs-sanidad-acta:${window.location.pathname}:${formato}`;
            try {
                formulario.dataset.claveCliente = sessionStorage.getItem(claveStorage) || '';
            } catch (error) {
                console.warn('No se pudo recuperar la clave de solicitud de guardado:', error);
            }
            if (!formulario.dataset.claveCliente) {
                const random = new Uint8Array(16);
                if (window.crypto?.getRandomValues) {
                    window.crypto.getRandomValues(random);
                    formulario.dataset.claveCliente = Array.from(random, value =>
                        value.toString(16).padStart(2, '0')
                    ).join('');
                } else {
                    formulario.dataset.claveCliente = `${Date.now()}-${Math.random().toString(36).slice(2)}`;
                }
                try {
                    sessionStorage.setItem(claveStorage, formulario.dataset.claveCliente);
                } catch (error) {
                    console.warn('No se pudo conservar la clave de solicitud de guardado:', error);
                }
            }
        }
        datos.set('clave_cliente', formulario.dataset.claveCliente);

        const parametros = new URLSearchParams(window.location.search);
        const establecimientoId = parametros.get('establecimiento_id');
        const establecimientoNombre = parametros.get('establecimiento');
        const anexoDe = parametros.get('anexo_de');
        if (establecimientoId && Number(establecimientoId) > 0) {
            datos.set('establecimiento_id', establecimientoId);
        }
        if (anexoDe && Number(anexoDe) > 0) {
            datos.set('anexo_de', anexoDe);
        }
        if (establecimientoNombre) {
            const nombreCampo = ['nombre_establecimiento', 'establecimiento', 'razon_social']
                .find(nombre => formulario.elements.namedItem(nombre));
            const campoNombre = nombreCampo
                ? formulario.elements.namedItem(nombreCampo)
                : null;
            if (campoNombre && !campoNombre.value) {
                campoNombre.value = establecimientoNombre;
                datos.set(nombreCampo, establecimientoNombre);
            } else if (!nombreCampo) {
                datos.set('nombre_establecimiento', establecimientoNombre);
            }
        }

        const campoIdExistente = formulario.querySelector('[name="id"]');

        if (campoIdExistente) {
            datos.set('id', campoIdExistente.value);
        }

        if (!datos.has('tipo_formato')) {
            datos.set('tipo_formato', formato);
        }

        const respuesta = await fetch(window.OBSSanidadGuardarActaUrl, {
            method: 'POST',
            body: datos,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });

        const respuestaTexto = await respuesta.text();
        let resultado;

        try {
            resultado = JSON.parse(respuestaTexto);
        } catch (error) {
            console.error('Respuesta no JSON al guardar el acta:', {
                status: respuesta.status,
                contentType: respuesta.headers.get('content-type'),
                body: respuestaTexto.slice(0, 2000),
                error
            });
            const detalle = respuestaTexto
                .replace(/<[^>]*>/g, ' ')
                .replace(/\s+/g, ' ')
                .trim()
                .slice(0, 350);
            throw new Error(
                `El servidor devolvió una respuesta no válida (HTTP ${respuesta.status}). Respuesta: ${detalle || 'vacía'}.`
            );
        }

        if (!respuesta.ok || !(resultado.ok || resultado.success)) {
            throw new Error(
                resultado.mensaje ||
                resultado.message ||
                'No fue posible guardar el acta.'
            );
        }

        try {
            sessionStorage.removeItem(`obs-sanidad-acta:${window.location.pathname}:${formato}`);
        } catch (error) {
            console.warn('No se pudo limpiar la clave de solicitud de guardado:', error);
        }

        let campoId = formulario.querySelector('[name="id"]');

        if (!campoId) {
            campoId = document.createElement('input');
            campoId.type = 'hidden';
            campoId.name = 'id';
            formulario.appendChild(campoId);
        }

        if (resultado.id !== undefined && resultado.id !== null) {
            campoId.value = resultado.id;
            const urlActual = new URL(window.location.href);
            urlActual.searchParams.set('id', String(resultado.id));
            if (formulario.dataset.claveBorrador) {
                urlActual.searchParams.set('borrador', formulario.dataset.claveBorrador);
            }
            window.history.replaceState(window.history.state, '', urlActual.href);
            await window.OBSSanidadFirmas?.eliminarBorrador(formulario);
        }

        if (resultado.acta_numero) {
            window.OBSSanidadFirmas.mostrarNumeroActa(
                formulario,
                formato,
                String(resultado.acta_numero)
            );
        }

        if (exportar) {
            // Rutas de las plantillas PDF originales identificadas.
            if (!resultado.id) {
                ventanaPDF.close();
                alert(
                    'El acta se guardó, pero no se recibió el identificador necesario para generar el PDF.'
                );
            } else {
                ventanaPDF.location.href =
                    `${window.OBSSanidadExportarActaUrl}?id=${encodeURIComponent(resultado.id)}`;
            }
        } else {
            alert(
                resultado.mensaje ||
                resultado.message ||
                'Acta guardada correctamente.'
            );
        }

    } catch (error) {
        if (ventanaPDF) ventanaPDF.close();

        console.error('Error al guardar el acta:', error);

        alert(
            error.message ||
            'Ocurrió un error al guardar el acta.'
        );

    } finally {
        formulario.dataset.guardando = '0';
        boton.disabled = false;
        boton.textContent = textoOriginal;
    }
}, true);

