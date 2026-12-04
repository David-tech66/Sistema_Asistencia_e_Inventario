@extends('layouts.admin')

@section('title', 'Productos')

@section('styles')
    @vite(['resources/css/productos.css'])
@endsection

@section('content')
    @php
        $svgAttrs = 'xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
    @endphp

    <!-- Título de Sección -->
    <div class="section-header">
        <div>
            <h2 class="section-title">Productos</h2>
            <p class="section-subtitle">Gestiona el catálogo, el stock y los movimientos mediante código QR o código de barras.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="abrirModal('modal-producto-crear')">
            <svg {!! $svgAttrs !!}><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            <span>Nuevo producto</span>
        </button>
    </div>

    <!-- Errores de validación -->
    @if ($errors->any())
        <div class="alert alert-danger alert-list">
            <p>
                <svg {!! $svgAttrs !!}><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                <span>Revisa los siguientes errores:</span>
            </p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <input type="hidden" id="errores-validacion" value="{{ $errors->any() ? (old('modal_origen') ?: 'modal-producto-crear') : '' }}">

    <!-- ESCÁNER -->
    <div class="scanner-card">
        <div class="scanner-head">
            <div class="entity-icon">
                <svg {!! $svgAttrs !!}><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M8 7v10"/><path d="M12 7v10"/><path d="M16 7v10"/></svg>
            </div>
            <div>
                <p class="scanner-title">Escanear código</p>
                <p class="scanner-sub">Apunta el lector al QR o código de barras y presiona Enter.</p>
            </div>
        </div>
        <div class="scanner-row">
            <div class="scanner-input-wrap">
                <svg class="scanner-input-icon" {!! $svgAttrs !!}><rect width="5" height="5" x="3" y="3" rx="1"/><rect width="5" height="5" x="16" y="3" rx="1"/><rect width="5" height="5" x="3" y="16" rx="1"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
                <input type="text" id="scanner-input" autofocus autocomplete="off" placeholder="Escanea o escribe el código aquí..." class="scanner-input">
            </div>
            <button type="button" class="scanner-btn" onclick="abrirCamara()">
                <svg {!! $svgAttrs !!}><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                <span>Usar cámara</span>
            </button>
        </div>
    </div>

    <!-- TABLA STOCK -->
    <div class="table-card">
        <div class="table-card-header">
            <div class="table-total">
                <svg class="table-total-icon" {!! $svgAttrs !!}><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                <span>Stock de productos — Total: <strong>{{ $productos->count() }}</strong></span>
            </div>
            <div class="search-box">
                <svg class="search-icon" {!! $svgAttrs !!}><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="text" id="buscar-stock" placeholder="Buscar por nombre, código o categoría..." class="search-input" autocomplete="off">
            </div>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Código</th>
                        <th>Categoría · Marca</th>
                        <th class="cell-center">Stock</th>
                        <th class="cell-center">Mínimo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productos as $producto)
                        <tr data-stock-id="{{ $producto->id }}"
                            data-stock-minimo="{{ $producto->stock_minimo }}"
                            data-buscar="{{ e(strtolower($producto->nombre . ' ' . $producto->codigo_qr . ' ' . ($producto->categoria?->nombre_categoria ?? '') . ' ' . ($producto->marca?->nombre ?? ''))) }}">
                            <td>
                                <div class="cell-entity">
                                    @if ($producto->imagen)
                                        <img src="{{ asset('storage/' . $producto->imagen) }}"
                                            alt="{{ $producto->nombre }}"
                                            class="entity-thumb">
                                    @else
                                        <div class="entity-icon">
                                            <svg {!! $svgAttrs !!}><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                                        </div>
                                    @endif
                                    <span class="entity-name">{{ $producto->nombre }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="cell-code">{{ $producto->codigo_qr }}</span>
                            </td>
                            <td class="cell-date">{{ $producto->categoria?->nombre_categoria }} · {{ $producto->marca?->nombre }}</td>
                            <td class="cell-center">
                                <span data-stock-valor class="stock-value">{{ $producto->stock_actual }}</span>
                            </td>
                            <td class="cell-center cell-date">{{ $producto->stock_minimo }}</td>
                            <td>
                                @if ($producto->stock_actual <= $producto->stock_minimo)
                                    <span data-stock-estado class="stock-badge stock-badge--low">Stock bajo</span>
                                @else
                                    <span data-stock-estado class="stock-badge stock-badge--ok">Normal</span>
                                @endif
                            </td>
                            <td class="cell-actions">
                                <div class="actions-group">
                                    <button type="button" class="btn-stock" title="Ajustar stock (entrada/salida)"
                                            data-id="{{ $producto->id }}"
                                            data-nombre="{{ $producto->nombre }}"
                                            data-stock="{{ $producto->stock_actual }}"
                                            onclick="abrirAjusteStockDesdeBoton(this)">
                                        <svg {!! $svgAttrs !!}><path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/></svg>
                                        <span>Stock</span>
                                    </button>

                                    <button type="button" class="btn-edit" title="Editar producto"
                                            data-id="{{ $producto->id }}"
                                            onclick="editarProductoDesdeBoton(this)">
                                        <svg {!! $svgAttrs !!}><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                                        <span>Editar</span>
                                    </button>

                                    <button type="button" class="btn-delete" title="Eliminar producto"
                                            data-id="{{ $producto->id }}"
                                            data-nombre="{{ $producto->nombre }}"
                                            onclick="eliminarProductoDesdeBoton(this)">
                                        <svg {!! $svgAttrs !!}><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                        <span>Eliminar</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg {!! $svgAttrs !!}><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                                    </div>
                                    <p class="empty-title">No hay productos registrados</p>
                                    <p class="empty-text">Registra el primero con el escáner o con el botón "Nuevo producto".</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <p id="sin-resultados" class="empty-filter hidden">No se encontraron productos con esa búsqueda.</p>
        </div>
    </div>

    <!-- HISTORIAL DE MOVIMIENTOS DE STOCK -->
    <div class="table-card movimientos-card">
        <div class="table-card-header">
            <div class="table-total">
                <svg class="table-total-icon" {!! $svgAttrs !!}><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/></svg>
                <span>Movimientos de stock — Últimos <strong>{{ $movimientos->count() }}</strong></span>
            </div>
            <span class="movimientos-hint">
                <svg {!! $svgAttrs !!}><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                <span>Todo cambio de stock queda registrado con motivo y usuario.</span>
            </span>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th class="cell-center">Tipo</th>
                        <th class="cell-center">Cantidad</th>
                        <th>Motivo</th>
                        <th class="cell-center">Stock resultante</th>
                        <th>Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($movimientos as $movimiento)
                        <tr>
                            <td class="cell-date">{{ $movimiento->created_at?->format('d/m/Y H:i') }}</td>
                            <td><span class="entity-name">{{ $movimiento->producto?->nombre ?? '—' }}</span></td>
                            <td class="cell-center">
                                @if ($movimiento->tipo === 'entrada')
                                    <span class="mov-badge mov-badge--entrada">Entrada</span>
                                @else
                                    <span class="mov-badge mov-badge--salida">Salida</span>
                                @endif
                            </td>
                            <td class="cell-center">
                                <strong>{{ $movimiento->tipo === 'entrada' ? '+' : '−' }}{{ $movimiento->cantidad }}</strong>
                            </td>
                            <td class="cell-date">{{ $movimiento->motivo }}</td>
                            <td class="cell-center"><span class="stock-value">{{ $movimiento->stock_resultante }}</span></td>
                            <td class="cell-date">{{ $movimiento->user?->nombre_usuario ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg {!! $svgAttrs !!}><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M12 7v5l4 2"/></svg>
                                    </div>
                                    <p class="empty-title">Sin movimientos registrados</p>
                                    <p class="empty-text">Las ventas, el escáner y los ajustes manuales aparecerán aquí.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL: Registrar producto -->
    <div id="modal-producto-crear" class="modal-overlay hidden">
        <div class="modal-backdrop" onclick="cerrarModal('modal-producto-crear')"></div>
        <div class="modal-dialog modal-dialog--lg">
            <div class="modal-header">
                <div class="modal-heading">
                    <div class="modal-icon modal-icon--blue">
                        <svg {!! $svgAttrs !!}><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Registrar nuevo producto</h3>
                        <p class="modal-subtitle">Completa los datos del producto.</p>
                    </div>
                </div>
                <button type="button" class="modal-close" onclick="cerrarModal('modal-producto-crear')">&times;</button>
            </div>
            @include('partials.form_producto', ['modo' => 'crear'])
        </div>
    </div>

    <!-- MODAL: Editar producto -->
    <div id="modal-producto-editar" class="modal-overlay hidden">
        <div class="modal-backdrop" onclick="cerrarModal('modal-producto-editar')"></div>
        <div class="modal-dialog modal-dialog--lg">
            <div class="modal-header">
                <div class="modal-heading">
                    <div class="modal-icon modal-icon--amber">
                        <svg {!! $svgAttrs !!}><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Editar producto</h3>
                        <p class="modal-subtitle">Actualiza los datos del producto.</p>
                    </div>
                </div>
                <button type="button" class="modal-close" onclick="cerrarModal('modal-producto-editar')">&times;</button>
            </div>
            @include('partials.form_producto', ['modo' => 'editar'])
        </div>
    </div>

    <!-- MODAL: Confirmar eliminación -->
    <div id="modal-eliminar" class="modal-overlay hidden">
        <div class="modal-backdrop" onclick="cerrarModal('modal-eliminar')"></div>
        <div class="modal-dialog modal-dialog--confirm">
            <div class="modal-header">
                <div>
                    <div class="confirm-icon">
                        <svg {!! $svgAttrs !!}><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                    </div>
                    <h3 class="confirm-title">Eliminar producto</h3>
                    <p class="confirm-text">¿Seguro que deseas eliminar <strong id="eliminar-nombre"></strong>? Esta acción no se puede deshacer.</p>
                </div>
            </div>
            <form id="form-eliminar" method="POST" action="/productos/0">
                @csrf
                @method('DELETE')
                <div class="modal-footer">
                    <button type="button" class="btn btn-muted" onclick="cerrarModal('modal-eliminar')">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Sí, eliminar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Ajustar stock -->
    <div id="modal-ajustar-stock" class="modal-overlay hidden">
        <div class="modal-backdrop" onclick="cerrarModal('modal-ajustar-stock')"></div>
        <div class="modal-dialog">
            <div class="modal-header">
                <div class="modal-heading">
                    <div class="modal-icon modal-icon--blue">
                        <svg {!! $svgAttrs !!}><path d="M8 3 4 7l4 4"/><path d="M4 7h16"/><path d="m16 21 4-4-4-4"/><path d="M20 17H4"/></svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Ajustar stock</h3>
                        <p class="modal-subtitle" id="ajuste-producto-nombre"></p>
                    </div>
                </div>
                <button type="button" class="modal-close" onclick="cerrarModal('modal-ajustar-stock')">&times;</button>
            </div>
            <form id="form-ajustar-stock" method="POST" action="/productos/0/stock" onsubmit="return guardarAjusteStock(event)">
                @csrf
                <input type="hidden" id="ajuste-producto-id" name="producto_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="ajuste-tipo" class="form-label">Tipo de movimiento</label>
                        <select name="tipo" id="ajuste-tipo" class="form-input" required>
                            <option value="entrada">Entrada (+) — compra, reposición, corrección</option>
                            <option value="salida">Salida (−) — merma, daño, robo, uso interno</option>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="form-group">
                            <label for="ajuste-cantidad" class="form-label">Cantidad</label>
                            <input type="number" name="cantidad" id="ajuste-cantidad" class="form-input" min="1" max="100000" value="1" required>
                        </div>
                        <div class="form-group">
                            <label for="ajuste-stock-actual" class="form-label">Stock actual</label>
                            <input type="text" id="ajuste-stock-actual" class="form-input" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="ajuste-motivo" class="form-label">Motivo</label>
                        <input type="text" name="motivo" id="ajuste-motivo" class="form-input" maxlength="255" placeholder="Ej: Merma por daño en almacén" required>
                    </div>
                    <div id="ajuste-error" class="alert alert-danger hidden">
                        <svg {!! $svgAttrs !!}><circle cx="12" cy="12" r="10"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>
                        <span></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-muted" onclick="cerrarModal('modal-ajustar-stock')">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="ajuste-btn-guardar">
                        <svg {!! $svgAttrs !!}><path d="M20 6 9 17l-5-5"/></svg>
                        <span>Registrar movimiento</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: Cámara -->
    <div id="modal-camara" class="modal-overlay hidden">
        <div class="modal-backdrop" onclick="cerrarCamara()"></div>
        <div class="modal-dialog modal-dialog--camera">
            <div class="modal-header">
                <div class="modal-heading">
                    <div class="modal-icon modal-icon--blue">
                        <svg {!! $svgAttrs !!}><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                    </div>
                    <div>
                        <h3 class="modal-title">Escáner con cámara</h3>
                    </div>
                </div>
                <div class="modal-header-actions">
                    <button type="button" class="btn-icon" onclick="voltearCamara()" title="Cambiar cámara">
                        <svg {!! $svgAttrs !!}><path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/><path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/><path d="M16 16h5v5"/></svg>
                    </button>
                    <button type="button" class="modal-close" onclick="cerrarCamara()">&times;</button>
                </div>
            </div>
            <div class="modal-body">
                <div id="lector-camara" class="camera-viewport"></div>
                <p id="camara-estado" class="camera-status">Iniciando cámara…</p>
            </div>
        </div>
    </div>

    <!-- TOAST de escaneo -->
    <div id="toast-escaneo" class="toast-escaneo hidden">
        <p id="toast-escaneo-texto"></p>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            let menuActivo = null;
            let wrapperActivo = null;

            function cerrarMenuActivo() {
                if (menuActivo) {
                    menuActivo.classList.remove('is-open');
                    menuActivo.setAttribute('aria-hidden', 'true');
                }
                if (wrapperActivo) {
                    wrapperActivo.classList.remove('is-open');
                    const trigger = wrapperActivo.querySelector('.custom-select-trigger');
                    if (trigger) trigger.setAttribute('aria-expanded', 'false');
                }
                menuActivo = null;
                wrapperActivo = null;
            }

            function posicionarMenu(trigger, menu) {
                const rect = trigger.getBoundingClientRect();
                const espacioAbajo = window.innerHeight - rect.bottom;
                const alturaEstimada = Math.min(menu.scrollHeight || 220, 220);

                menu.style.width = `${rect.width}px`;
                menu.style.left = `${rect.left}px`;

                if (espacioAbajo < alturaEstimada + 12 && rect.top > alturaEstimada + 12) {
                    menu.style.top = `${Math.max(8, rect.top - alturaEstimada - 6)}px`;
                    menu.style.transformOrigin = 'bottom center';
                } else {
                    menu.style.top = `${rect.bottom + 6}px`;
                    menu.style.transformOrigin = 'top center';
                }
            }

            function abrirMenu(selectEl, wrapper, trigger, menu, refrescarOpciones) {
                const yaAbierto = wrapper.classList.contains('is-open');
                cerrarMenuActivo();

                if (!yaAbierto) {
                    refrescarOpciones();
                    posicionarMenu(trigger, menu);
                    wrapper.classList.add('is-open');
                    menu.classList.add('is-open');
                    trigger.setAttribute('aria-expanded', 'true');
                    menu.setAttribute('aria-hidden', 'false');
                    wrapperActivo = wrapper;
                    menuActivo = menu;
                }
            }

            function mejorarSelect(selectEl) {
                if (!selectEl || selectEl.dataset.enhancedSelect === '1') return;
                selectEl.dataset.enhancedSelect = '1';

                const formGroup = selectEl.closest('.form-group');
                const labelEl = formGroup ? formGroup.querySelector('label') : null;

                const wrapper = document.createElement('div');
                wrapper.className = 'custom-select-wrapper';

                selectEl.parentNode.insertBefore(wrapper, selectEl);
                selectEl.classList.add('custom-select-native');
                selectEl.setAttribute('tabindex', '-1');
                selectEl.setAttribute('aria-hidden', 'true');
                wrapper.appendChild(selectEl);

                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'custom-select-trigger';
                trigger.setAttribute('aria-expanded', 'false');
                if (selectEl.id) {
                    trigger.id = `trigger-${selectEl.id}`;
                }

                const labelSpan = document.createElement('span');
                const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                chevron.setAttribute('viewBox', '0 0 24 24');
                chevron.setAttribute('fill', 'none');
                chevron.setAttribute('stroke', 'currentColor');
                chevron.setAttribute('stroke-width', '2');
                chevron.setAttribute('stroke-linecap', 'round');
                chevron.setAttribute('stroke-linejoin', 'round');
                chevron.setAttribute('class', 'custom-select-chevron');
                chevron.innerHTML = '<path d="m6 9 6 6 6-6"/>';

                trigger.appendChild(labelSpan);
                trigger.appendChild(chevron);
                wrapper.appendChild(trigger);

                const menu = document.createElement('div');
                menu.className = 'custom-select-menu';
                menu.setAttribute('role', 'listbox');
                menu.setAttribute('aria-hidden', 'true');
                document.body.appendChild(menu);

                function refrescarOpciones() {
                    menu.innerHTML = '';
                    const selectedOption = selectEl.options[selectEl.selectedIndex];
                    const placeholderOption = selectEl.options[0];
                    const tieneValor = Boolean(selectEl.value);

                    if (tieneValor && selectedOption) {
                        labelSpan.textContent = selectedOption.textContent.trim();
                        labelSpan.className = '';
                    } else {
                        labelSpan.textContent = placeholderOption ? placeholderOption.textContent.trim() : 'Seleccionar';
                        labelSpan.className = 'custom-select-placeholder';
                    }

                    Array.from(selectEl.options).forEach((opt, index) => {
                        if (index === 0 && opt.value === '') return;

                        const btnOpt = document.createElement('button');
                        btnOpt.type = 'button';
                        btnOpt.className = 'custom-select-option' + (opt.selected ? ' is-selected' : '');
                        btnOpt.textContent = opt.textContent.trim();
                        btnOpt.dataset.value = opt.value;

                        btnOpt.addEventListener('click', (ev) => {
                            ev.stopPropagation();
                            selectEl.value = opt.value;
                            selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                            refrescarOpciones();
                            cerrarMenuActivo();
                            trigger.focus();
                        });

                        menu.appendChild(btnOpt);
                    });
                }

                if (labelEl) {
                    labelEl.removeAttribute('for');
                    labelEl.style.cursor = 'pointer';
                    labelEl.addEventListener('click', (ev) => {
                        ev.preventDefault();
                        ev.stopPropagation();
                        trigger.focus();
                        abrirMenu(selectEl, wrapper, trigger, menu, refrescarOpciones);
                    });
                }

                trigger.addEventListener('click', (ev) => {
                    ev.stopPropagation();
                    abrirMenu(selectEl, wrapper, trigger, menu, refrescarOpciones);
                });

                selectEl.addEventListener('change', refrescarOpciones);

                const observer = new MutationObserver(refrescarOpciones);
                observer.observe(selectEl, { attributes: true, childList: true, subtree: true });

                const form = selectEl.closest('form');
                if (form) {
                    form.addEventListener('reset', () => {
                        window.requestAnimationFrame(refrescarOpciones);
                    });
                }

                refrescarOpciones();
            }

            document.querySelectorAll('#modal-producto-crear select, #modal-producto-editar select, #modal-ajustar-stock select').forEach(mejorarSelect);

            document.addEventListener('click', cerrarMenuActivo);
            document.addEventListener('keydown', (ev) => {
                if (ev.key === 'Escape') cerrarMenuActivo();
            });
            window.addEventListener('scroll', cerrarMenuActivo, true);
            window.addEventListener('resize', cerrarMenuActivo);
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    @vite(['resources/js/productos.js'])

    <script>
        (function () {
            if (typeof Swal === 'undefined') return;

            const flashEl = document.getElementById('flash-mensajes');
            if (!flashEl) return;

            const isDark = document.documentElement.classList.contains('dark');
            const mensajeExito = flashEl.dataset.exito || '';
            const mensajeError = flashEl.dataset.error || '';

            if (mensajeExito) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Listo!',
                    text: mensajeExito,
                    timer: 2400,
                    showConfirmButton: false,
                    background: isDark ? '#0f172a' : '#ffffff',
                    color: isDark ? '#e2e8f0' : '#111827',
                });
            } else if (mensajeError) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: mensajeError,
                    confirmButtonColor: '#2563eb',
                    background: isDark ? '#0f172a' : '#ffffff',
                    color: isDark ? '#e2e8f0' : '#111827',
                });
            }
        })();
    </script>
@endpush