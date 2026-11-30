/* ==========================================
    PRODUCTOS (stock + escáner) - PANEL ADMINISTRATIVO (GRUPO MDL)
    Recursos para resources/views/productos.blade.php
   ========================================== */

const csrfMeta = document.querySelector('meta[name="csrf-token"]');
const csrfToken = csrfMeta ? csrfMeta.content : '';
const scannerInput = document.getElementById('scanner-input');

function hayModalAbierto() {
    return Array.from(document.querySelectorAll('.modal-overlay')).some(function (modal) {
        return !modal.classList.contains('hidden');
    });
}

function enfocarScannerSiCorresponde() {
    if (scannerInput && !hayModalAbierto()) {
        scannerInput.focus();
    }
}

// Las funciones usadas por onclick en línea deben ser globales (Vite usa módulos ESM).
window.abrirModal = function (id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('hidden');
};

window.cerrarModal = function (id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('hidden');
    enfocarScannerSiCorresponde();
};

window.editarProducto = function (id) {
    fetch('/productos/' + id + '/edit')
        .then(function (res) {
            if (!res.ok) throw new Error('Error al consultar el producto');
            return res.json();
        })
        .then(function (p) {
            const form = document.getElementById('form-producto-editar');
            if (!form) return;
            form.action = '/productos/' + p.id;

            const set = function (nombre, valor) {
                const el = form.querySelector('[name="' + nombre + '"]');
                if (el) el.value = (valor === null || valor === undefined) ? '' : valor;
            };
            set('codigo_qr', p.codigo_qr);
            set('nombre', p.nombre);
            set('categoria_id', p.categoria_id);
            set('marca_id', p.marca_id);
            set('proveedor_id', p.proveedor_id);
            set('meses_garantia', p.meses_garantia);
            set('stock_actual', p.stock_actual);
            set('stock_minimo', p.stock_minimo);
            set('precio_compra', p.precio_compra);
            set('precio_venta', p.precio_venta);
            set('especificaciones', p.especificaciones);

            const fileInput = form.querySelector('[name="imagen"]');
            if (fileInput) fileInput.value = '';

            const nombreArchivo = document.getElementById('archivo-nombre-editar');
            if (nombreArchivo) nombreArchivo.textContent = 'Ningún archivo seleccionado';

            const img = document.getElementById('preview-img-editar');
            const icon = document.getElementById('preview-icon-editar');
            if (img) {
                if (p.imagen) {
                    img.src = '/storage/' + p.imagen;
                    img.classList.remove('hidden');
                    if (icon) icon.classList.add('hidden');
                } else {
                    img.classList.add('hidden');
                    if (icon) icon.classList.remove('hidden');
                }
            }

            window.abrirModal('modal-producto-editar');
        })
        .catch(function () {
            mostrarToast('No se pudo cargar el producto.', 'red');
        });
};

window.editarProductoDesdeBoton = function (btn) {
    const id = btn.getAttribute('data-id');
    if (id) {
        window.editarProducto(id);
    }
};

window.eliminarProducto = function (id, nombre) {
    const form = document.getElementById('form-eliminar');
    const nombreEl = document.getElementById('eliminar-nombre');
    if (form) form.action = '/productos/' + id;
    if (nombreEl) nombreEl.textContent = nombre;
    window.abrirModal('modal-eliminar');
};

/* ============ Toast ============ */
let toastTimer = null;

function mostrarToast(texto, tono) {
    const toast = document.getElementById('toast-escaneo');
    const textoEl = document.getElementById('toast-escaneo-texto');
    if (!toast || !textoEl) return;

    textoEl.textContent = texto;
    toast.className = 'toast-escaneo' + (tono ? ' toast-escaneo--' + tono : '');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
        toast.classList.add('hidden');
    }, 2500);
}

/* ============ Escaneo: código existente = +1 stock, desconocido = registrar ============ */
let escaneando = false;

async function procesarEscaneo(codigo) {
    if (escaneando) return;
    escaneando = true;

    try {
        const r = await fetch('/productos/escanear', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ codigo: codigo }),
        });

        if (!r.ok) {
            throw new Error('Respuesta no válida del servidor (' + r.status + ')');
        }

        const d = await r.json();

        if (d.encontrado) {
            actualizarFilaStock(d.producto.id, d.producto.stock_actual);
            mostrarToast('+1 ' + d.producto.nombre + ' — stock: ' + d.producto.stock_actual, '');
            // Refresca la tabla de historial de movimientos de stock sin perder el aviso
            setTimeout(function () {
                window.location.reload();
            }, 1300);
            return;
        }

        await window.cerrarCamara();
        window.abrirModal('modal-producto-crear');

        const campo = document.getElementById('codigo_qr-crear');
        if (campo) {
            campo.value = d.codigo || codigo;
            campo.focus();
        }
        mostrarToast('Código nuevo: completa el registro del producto', 'blue');
    } catch (e) {
        mostrarToast('Error al procesar el código', 'red');
        enfocarScannerSiCorresponde();
    } finally {
        escaneando = false;
    }
}

/* ============ Escáner USB/bluetooth: Enter procesa el código ============ */
if (scannerInput) {
    scannerInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const codigo = this.value.trim();
            if (!codigo) return;
            this.value = '';
            procesarEscaneo(codigo);
        }
    });
}

/* ============ Cámara (celular o laptop) ============ */
let camaraScanner = null;
let camaraFacing = 'environment';
let camaraPausada = false;

window.abrirCamara = async function () {
    const modalCamara = document.getElementById('modal-camara');
    const estado = document.getElementById('camara-estado');
    if (modalCamara) modalCamara.classList.remove('hidden');

    if (!camaraScanner && typeof Html5Qrcode !== 'undefined') {
        camaraScanner = new Html5Qrcode('lector-camara');
    }

    if (!camaraScanner) {
        if (estado) {
            estado.textContent = 'No se cargó el lector de cámara.';
            estado.className = 'camera-status camera-status--error';
        }
        return;
    }

    try {
        await camaraScanner.start(
            { facingMode: camaraFacing },
            { fps: 10, qrbox: { width: 230, height: 230 } },
            function (texto) { alDetectarCamara(texto); },
            function () {}
        );
        if (estado) {
            estado.textContent = 'Apunta al código del producto.';
            estado.className = 'camera-status';
        }
    } catch (e) {
        if (estado) {
            estado.textContent = 'No se pudo acceder a la cámara. ' + e;
            estado.className = 'camera-status camera-status--error';
        }
    }
};

async function alDetectarCamara(texto) {
    if (camaraPausada) return;
    camaraPausada = true;

    const estado = document.getElementById('camara-estado');
    if (estado) {
        estado.textContent = 'Código detectado: ' + texto;
        estado.className = 'camera-status camera-status--active';
    }

    try {
        if (camaraScanner) camaraScanner.pause(true);
    } catch (e) {}

    await procesarEscaneo(texto);

    setTimeout(async function () {
        if (!hayModalAbierto()) {
            try {
                if (camaraScanner) await camaraScanner.resume();
            } catch (e) {}
            if (estado) {
                estado.textContent = 'Apunta al siguiente código.';
                estado.className = 'camera-status';
            }
        }
        camaraPausada = false;
    }, 1500);
}

window.cerrarCamara = async function () {
    const modalCamara = document.getElementById('modal-camara');
    if (modalCamara) modalCamara.classList.add('hidden');

    if (camaraScanner) {
        try {
            await camaraScanner.stop();
            camaraScanner.clear();
        } catch (e) {}
        camaraScanner = null;
    }
    camaraPausada = false;
    enfocarScannerSiCorresponde();
};

window.voltearCamara = async function () {
    camaraFacing = camaraFacing === 'environment' ? 'user' : 'environment';
    if (camaraScanner) {
        try {
            await camaraScanner.stop();
            camaraScanner.clear();
        } catch (e) {}
        camaraScanner = null;
    }
    await window.abrirCamara();
};

/* ============ Tabla de stock ============ */
function actualizarFilaStock(id, stockNuevo) {
    const fila = document.querySelector('tr[data-stock-id="' + id + '"]');
    if (!fila) return;

    const valorEl = fila.querySelector('[data-stock-valor]');
    if (valorEl) valorEl.textContent = stockNuevo;

    const minimo = parseInt(fila.getAttribute('data-stock-minimo'), 10) || 0;
    const badge = fila.querySelector('[data-stock-estado]');
    if (badge) {
        if (stockNuevo <= minimo) {
            badge.className = 'stock-badge stock-badge--low';
            badge.textContent = 'Stock bajo';
        } else {
            badge.className = 'stock-badge stock-badge--ok';
            badge.textContent = 'Normal';
        }
    }

    fila.classList.add('row-flash');
    setTimeout(function () { fila.classList.remove('row-flash'); }, 1200);
}

function filtrarStock() {
    const buscador = document.getElementById('buscar-stock');
    if (!buscador) return;

    const q = buscador.value.toLowerCase().trim();
    document.querySelectorAll('tr[data-stock-id]').forEach(function (tr) {
        const texto = tr.getAttribute('data-buscar') || '';
        tr.style.display = texto.includes(q) ? '' : 'none';
    });
}

/* ============ Ajuste manual de stock (entrada/salida con motivo) ============ */
window.abrirAjusteStock = function (id, nombre, stockActual) {
    document.getElementById('ajuste-producto-id').value = id;
    document.getElementById('ajuste-producto-nombre').textContent = nombre + ' — stock actual: ' + stockActual;
    document.getElementById('ajuste-stock-actual').value = stockActual;
    document.getElementById('ajuste-cantidad').value = 1;
    document.getElementById('ajuste-motivo').value = '';
    document.getElementById('ajuste-tipo').value = 'entrada';

    const error = document.getElementById('ajuste-error');
    if (error) error.classList.add('hidden');

    window.abrirModal('modal-ajustar-stock');
};

window.guardarAjusteStock = async function (event) {
    event.preventDefault();

    const id = document.getElementById('ajuste-producto-id').value;
    const errorBox = document.getElementById('ajuste-error');
    const errorTexto = errorBox ? errorBox.querySelector('span') : null;
    const btn = document.getElementById('ajuste-btn-guardar');

    const payload = {
        tipo: document.getElementById('ajuste-tipo').value,
        cantidad: parseInt(document.getElementById('ajuste-cantidad').value, 10),
        motivo: document.getElementById('ajuste-motivo').value.trim(),
    };

    if (errorBox) errorBox.classList.add('hidden');
    if (btn) btn.disabled = true;

    try {
        const res = await fetch('/productos/' + id + '/stock', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-Token': csrfToken,
            },
            body: JSON.stringify(payload),
        });
        const data = await res.json();

        if (!res.ok || !data.exito) {
            const mensaje = (data && data.mensaje)
                || (data && data.errors ? Object.values(data.errors).flat().join(' ') : null)
                || 'No se pudo registrar el movimiento.';
            if (errorTexto) errorTexto.textContent = mensaje;
            if (errorBox) errorBox.classList.remove('hidden');
            return false;
        }

        actualizarFilaStock(id, data.producto.stock_actual);
        mostrarToast(data.mensaje + ' Stock actual: ' + data.producto.stock_actual + '.', 'blue');
        window.cerrarModal('modal-ajustar-stock');

        setTimeout(function () { window.location.reload(); }, 1600);
        return false;
    } catch (e) {
        if (errorTexto) errorTexto.textContent = 'Error de conexión. Intenta nuevamente.';
        if (errorBox) errorBox.classList.remove('hidden');
        return false;
    } finally {
        if (btn) btn.disabled = false;
    }
};

window.abrirAjusteStockDesdeBoton = function (btn) {
    const id = btn.getAttribute('data-id');
    const nombre = btn.getAttribute('data-nombre') || '';
    const stockActual = parseInt(btn.getAttribute('data-stock'), 10) || 0;
    window.abrirAjusteStock(id, nombre, stockActual);
};

window.eliminarProductoDesdeBoton = function (btn) {
    const id = btn.getAttribute('data-id');
    const nombre = btn.getAttribute('data-nombre') || '';
    window.eliminarProducto(id, nombre);
};

document.addEventListener('DOMContentLoaded', function () {
    const buscador = document.getElementById('buscar-stock');
    if (buscador) {
        buscador.addEventListener('input', filtrarStock);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        const camara = document.getElementById('modal-camara');
        if (camara && !camara.classList.contains('hidden')) {
            window.cerrarCamara();
        }
        document.querySelectorAll('.modal-overlay').forEach(function (modal) {
            modal.classList.add('hidden');
        });
        enfocarScannerSiCorresponde();
    });

    const errores = document.getElementById('errores-validacion');
    if (errores && errores.value) {
        if (typeof window.reabrirModalConErrores === 'function') {
            window.reabrirModalConErrores(errores.value);
        } else {
            window.abrirModal(errores.value);
        }
    } else {
        enfocarScannerSiCorresponde();
    }
});