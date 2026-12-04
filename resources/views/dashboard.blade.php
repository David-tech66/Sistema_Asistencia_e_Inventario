@extends('layouts.admin')

@section('title', 'Inicio')

@section('styles')
    @vite(['resources/css/dashboard.css'])
@endsection

@section('content')
    @php
        $lucideAttrs = 'xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';
    @endphp

    <!-- Título de Sección -->
    <div class="section-header">
        <h2 class="section-title">Resumen Operativo</h2>
        <p class="section-subtitle">Monitoreo en tiempo real de ventas, inventario y asistencia por código QR.</p>
    </div>

    <!-- KPI CARDS -->
    <div class="kpi-grid">

        <!-- KPI 1: Total de Productos -->
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-label">Total de Productos</span>
                <div class="kpi-icon kpi-icon--blue">
                    <svg class="kpi-lucide" {!! $lucideAttrs !!}><path d="M16 10a4 4 0 0 1-8 0"/><path d="M3.103 6.034h17.794"/><path d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"/></svg>
                </div>
            </div>
            <h3 class="kpi-value">{{ $totalProductos }}</h3>
            <div class="kpi-footer">
                <a href="/reportes/productos" class="kpi-link">
                    Ver reportes <svg class="kpi-link-icon" {!! $lucideAttrs !!}><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- KPI 2: Stock Crítico -->
        <div class="kpi-card {{ $stockCritico > 0 ? 'kpi-card--alert' : '' }}">
            <div class="kpi-header">
                <span class="kpi-label">Stock Crítico</span>
                <div class="kpi-icon kpi-icon--red">
                    <svg class="kpi-lucide" {!! $lucideAttrs !!}><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
                </div>
            </div>
            <h3 class="kpi-value">{{ $stockCritico }} <span class="kpi-unit">artículo{{ $stockCritico === 1 ? '' : 's' }}</span></h3>
            <div class="kpi-footer">
                @if ($stockCritico > 0)
                    <span class="kpi-badge kpi-badge--red">
                        <svg class="kpi-badge-icon" {!! $lucideAttrs !!}><circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg> Requiere reabastecimiento
                    </span>
                @endif
                <a href="/productos" class="kpi-link">
                    Ver stock <svg class="kpi-link-icon" {!! $lucideAttrs !!}><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- KPI 3: Asistencias QR Hoy -->
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-label">Asistencias QR Hoy</span>
                <div class="kpi-icon kpi-icon--green">
                    <svg class="kpi-lucide" {!! $lucideAttrs !!}><path d="m16 11 2 2 4-4"/><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
            </div>
            <div class="gauge-container">
                <svg viewBox="0 0 120 70" class="gauge-svg">
                    <path d="M 10 60 A 50 50 0 0 1 110 60" fill="none" class="gauge-track" stroke="#e5e7eb" stroke-width="10" stroke-linecap="round"/>
                    @if ($pctGauge > 0)
                        <path d="M 10 60 A 50 50 0 0 1 {{ $gaugeFinX }} {{ $gaugeFinY }}" fill="none" stroke="#10b981" stroke-width="10" stroke-linecap="round"/>
                    @endif
                    <text x="55" y="48" text-anchor="middle" class="gauge-value" font-size="14">{{ $presentes }}</text>
                    <text x="72" y="48" text-anchor="middle" class="gauge-max" font-size="10">/{{ $empleadosActivos }}</text>
                    <text x="60" y="62" text-anchor="middle" class="gauge-label" font-size="8">presentes</text>
                </svg>
            </div>
            <div class="kpi-footer" style="width: 100%; text-align: center;">
                <a href="/reportes/asistencias" class="kpi-link">
                    Ver reportes <svg class="kpi-link-icon" {!! $lucideAttrs !!}><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- KPI 4: Ventas del Día -->
        <div class="kpi-card">
            <div class="kpi-header">
                <span class="kpi-label">Ventas del Día</span>
                <div class="kpi-icon kpi-icon--amber">
                    <svg class="kpi-lucide" {!! $lucideAttrs !!}><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
                </div>
            </div>
            <h3 class="kpi-value">${{ number_format($ventasHoy, 2, '.', ',') }}</h3>
            <div class="kpi-footer">
                <span class="kpi-badge kpi-badge--green">
                    <svg class="kpi-badge-icon" {!! $lucideAttrs !!}><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg> {{ $variacionTexto }}
                </span>
                <a href="/reportes/ventas" class="kpi-link">
                    Ver reportes <svg class="kpi-link-icon" {!! $lucideAttrs !!}><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>

    </div>

    <!-- GRÁFICOS PRINCIPALES -->
    <div class="charts-grid" id="dashboard-charts-grid">

        <!-- Gráfico de Línea: Comportamiento de Ventas -->
        <div class="chart-card" id="ventas-line-card">
            <div class="chart-header" style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h3 class="chart-title">Comportamiento de Ventas Tecnológicas</h3>
                    <p class="chart-subtitle">Ingresos acumulados por día de la semana actual ($)</p>
                </div>
                <span class="chart-badge">Semanal</span>
            </div>
            <div class="line-chart-container" id="ventas-line-container">
                <svg class="line-chart-svg" id="ventas-line-svg" viewBox="0 0 700 280">
                    <!-- Grid lines -->
                    <line x1="60" y1="20" x2="680" y2="20" stroke="#f3f4f6" stroke-width="1" class="chart-grid-line"/>
                    <line x1="60" y1="60" x2="680" y2="60" stroke="#f3f4f6" stroke-width="1" class="chart-grid-line"/>
                    <line x1="60" y1="100" x2="680" y2="100" stroke="#f3f4f6" stroke-width="1" class="chart-grid-line"/>
                    <line x1="60" y1="140" x2="680" y2="140" stroke="#f3f4f6" stroke-width="1" class="chart-grid-line"/>
                    <line x1="60" y1="180" x2="680" y2="180" stroke="#f3f4f6" stroke-width="1" class="chart-grid-line"/>
                    <line x1="60" y1="220" x2="680" y2="220" stroke="#f3f4f6" stroke-width="1" class="chart-grid-line"/>

                    <!-- Y-axis labels -->
                    <text x="50" y="24" text-anchor="end" font-size="10" fill="#9ca3af">{{ $etiquetasY[0] }}</text>
                    <text x="50" y="64" text-anchor="end" font-size="10" fill="#9ca3af">{{ $etiquetasY[1] }}</text>
                    <text x="50" y="104" text-anchor="end" font-size="10" fill="#9ca3af">{{ $etiquetasY[2] }}</text>
                    <text x="50" y="144" text-anchor="end" font-size="10" fill="#9ca3af">{{ $etiquetasY[3] }}</text>
                    <text x="50" y="184" text-anchor="end" font-size="10" fill="#9ca3af">{{ $etiquetasY[4] }}</text>
                    <text x="50" y="224" text-anchor="end" font-size="10" fill="#9ca3af">{{ $etiquetasY[5] }}</text>

                    <!-- Curva suave y área (generadas por JS desde data-puntos con respaldo Blade) -->
                    <path id="ventas-area-path" d="{{ $rutaArea }}"
                        fill="url(#lineGradient)" opacity="0.32" class="smooth-svg-path"/>

                    <path id="ventas-line-path" d="{{ $rutaLinea }}"
                        fill="none" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="smooth-svg-path"/>

                    <!-- Puntos interactivos -->
                    <g id="ventas-points-group">
                        @foreach ($puntosGrafico as $punto)
                            <circle class="ventas-point" cx="{{ $punto['x'] }}" cy="{{ $punto['y'] }}" r="4.5" fill="#3b82f6" stroke="#ffffff" stroke-width="2"/>
                        @endforeach
                    </g>

                    <!-- X-axis labels -->
                    <text x="80" y="245" text-anchor="middle" font-size="10" fill="#9ca3af">Lun</text>
                    <text x="175" y="245" text-anchor="middle" font-size="10" fill="#9ca3af">Mar</text>
                    <text x="280" y="245" text-anchor="middle" font-size="10" fill="#9ca3af">Mié</text>
                    <text x="385" y="245" text-anchor="middle" font-size="10" fill="#9ca3af">Jue</text>
                    <text x="490" y="245" text-anchor="middle" font-size="10" fill="#9ca3af">Vie</text>
                    <text x="595" y="245" text-anchor="middle" font-size="10" fill="#9ca3af">Sáb</text>
                    <text x="680" y="245" text-anchor="middle" font-size="10" fill="#9ca3af">Dom</text>

                    <!-- Gradient definition -->
                    <defs>
                        <linearGradient id="lineGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" stop-color="#3b82f6"/>
                            <stop offset="100%" stop-color="#3b82f6" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                </svg>

                <!-- Tooltip flotante del gráfico lineal -->
                <div class="chart-hover-tooltip" id="ventas-line-tooltip" role="tooltip" aria-hidden="true"></div>
            </div>
        </div>

        <!-- Gráfico Circular: Puntualidad de Personal -->
        <div class="chart-card" id="puntualidad-card">
            <div class="chart-header" style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px;">
                <div>
                    <h3 class="chart-title">Puntualidad de Personal</h3>
                    <p class="chart-subtitle">Pasa el cursor para ver resumen · Clic para ver detalle</p>
                </div>
                <button type="button" class="chart-detail-trigger" id="btn-abrir-detalle-asistencias">
                    Ver detalle
                </button>
            </div>

            <div class="pie-chart-container" id="puntualidad-pie-container">
                <svg class="pie-svg pie-svg--interactive" id="puntualidad-pie-svg" viewBox="0 0 180 180">
                    <!-- Faltas - Red -->
                    @if ($lenFaltas > 0)
                        <circle class="pie-segment" data-estado="faltas" data-label="Faltas" data-count="{{ $faltas }}" data-color="#ef4444"
                                cx="90" cy="90" r="60" fill="none" stroke="#ef4444" stroke-width="35"
                                stroke-dasharray="{{ $lenFaltas }} {{ $circunferencia - $lenFaltas }}" stroke-dashoffset="0"
                                transform="rotate(-90 90 90)"/>
                    @endif
                    <!-- Tardanzas - Yellow -->
                    @if ($lenTardanzas > 0)
                        <circle class="pie-segment" data-estado="tardanzas" data-label="Tardanzas" data-count="{{ $tardanzas }}" data-color="#f59e0b"
                                cx="90" cy="90" r="60" fill="none" stroke="#f59e0b" stroke-width="35"
                                stroke-dasharray="{{ $lenTardanzas }} {{ $circunferencia - $lenTardanzas }}" stroke-dashoffset="{{ -$lenFaltas }}"
                                transform="rotate(-90 90 90)"/>
                    @endif
                    <!-- A tiempo - Green -->
                    @if ($lenTiempo > 0)
                        <circle class="pie-segment" data-estado="a_tiempo" data-label="A tiempo" data-count="{{ $aTiempo }}" data-color="#10b981"
                                cx="90" cy="90" r="60" fill="none" stroke="#10b981" stroke-width="35"
                                stroke-dasharray="{{ $lenTiempo }} {{ $circunferencia - $lenTiempo }}" stroke-dashoffset="{{ -($lenFaltas + $lenTardanzas) }}"
                                transform="rotate(-90 90 90)"/>
                    @endif

                    <!-- Center text -->
                    <text x="90" y="85" text-anchor="middle" font-size="11" class="pie-total-label" fill="#6b7280">Total</text>
                    <text x="90" y="100" text-anchor="middle" font-size="16" font-weight="700" class="pie-total-value" fill="#111827">{{ $totalPuntualidad }}</text>
                </svg>

                <!-- Tooltip previo al pasar el cursor sobre el gráfico circular -->
                <div class="chart-hover-tooltip" id="puntualidad-tooltip" role="tooltip" aria-hidden="true"></div>

                <div class="pie-legend">
                    <button type="button" class="pie-legend-item pie-legend-btn" data-estado="a_tiempo">
                        <span class="pie-legend-label pie-legend-label--green">A tiempo</span>
                        <span class="pie-legend-value">{{ str_pad($aTiempo, 2, '0', STR_PAD_LEFT) }}</span>
                    </button>
                    <button type="button" class="pie-legend-item pie-legend-btn" data-estado="tardanzas">
                        <span class="pie-legend-label pie-legend-label--yellow">Tardanzas</span>
                        <span class="pie-legend-value">{{ str_pad($tardanzas, 2, '0', STR_PAD_LEFT) }}</span>
                    </button>
                    <button type="button" class="pie-legend-item pie-legend-btn" data-estado="faltas">
                        <span class="pie-legend-label pie-legend-label--red">Faltas</span>
                        <span class="pie-legend-value">{{ str_pad($faltas, 2, '0', STR_PAD_LEFT) }}</span>
                    </button>
                </div>
            </div>
        </div>

    </div>

    <!-- VENTANA FLOTANTE (MODAL CON TRANSICIÓN SMOOTH) — DETALLE DE ASISTENCIAS -->
    <div class="asistencia-popover-backdrop" id="asistencia-detalle-backdrop" aria-hidden="true">
        <div class="asistencia-popover-window" id="asistencia-detalle-window" role="dialog" aria-modal="true" aria-labelledby="asistencia-modal-title">
            <div class="asistencia-popover-header">
                <div>
                    <h3 class="asistencia-popover-title" id="asistencia-modal-title">Detalle de Asistencias del Personal</h3>
                    <p class="asistencia-popover-subtitle" id="asistencia-modal-subtitle">Registros vía QR · Hoy</p>
                </div>
                <button type="button" class="asistencia-popover-close" id="btn-cerrar-detalle-asistencias" aria-label="Cerrar ventana">
                    &times;
                </button>
            </div>

            <div class="asistencia-filter-tabs" id="asistencia-filter-tabs">
                <button type="button" class="asistencia-tab is-active" data-filter="todos">Todos ({{ $totalPuntualidad }})</button>
                <button type="button" class="asistencia-tab" data-filter="a_tiempo">A tiempo ({{ $aTiempo }})</button>
                <button type="button" class="asistencia-tab" data-filter="tardanzas">Tardanzas ({{ $tardanzas }})</button>
                <button type="button" class="asistencia-tab" data-filter="faltas">Faltas ({{ $faltas }})</button>
            </div>

            <div class="asistencia-popover-body smooth-scroll-area" id="asistencia-detalle-lista"></div>
        </div>
    </div>

    <!-- GRID INFERIOR -->
    <div class="bottom-grid">

        <!-- Alertas de Stock + Últimos Escaneos -->
        <div class="chart-card">
            <!-- Alertas de Stock Mínimo -->
            <div class="alerts-header">
                <span class="alerts-title">
                    <i class="fa-solid fa-circle-exclamation"></i> ALERTAS DE STOCK MÍNIMO
                </span>
                <a href="/productos" class="alerts-link">Ver inventario</a>
            </div>
            <div class="table-wrap">
            <table class="alerts-table">
                <thead>
                    <tr>
                        <th>Producto / Componente</th>
                        <th>Stock Actual</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($productosCriticos as $producto)
                        <tr>
                            <td class="alert-product">{{ $producto->nombre }}</td>
                            <td><span class="alert-stock"><i class="fa-solid fa-circle-exclamation"></i> {{ $producto->stock_actual }} {{ (int) $producto->stock_actual === 1 ? 'und' : 'unds' }}</span></td>
                            <td><button class="btn-restock" type="button" onclick="location.href='/productos'">Reabastecer</button></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="alert-product">Sin alertas de stock mínimo.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            </div>

            <!-- Últimos movimientos de stock -->
            <div class="qr-section">
                <h4 class="qr-section-title">
                    <i class="fa-solid fa-arrow-right-arrow-left"></i> ÚLTIMOS MOVIMIENTOS DE STOCK
                </h4>
                <div class="qr-list">
                    @forelse ($movimientos as $movimiento)
                        <div class="qr-item">
                            <div class="qr-avatar qr-avatar--{{ $movimiento->tipo === 'entrada' ? 'green' : 'red' }}">
                                {{ $movimiento->tipo === 'entrada' ? '+' : '−' }}
                            </div>
                            <div class="qr-info">
                                <div class="qr-name">{{ $movimiento->producto?->nombre ?? 'Producto eliminado' }}</div>
                                <div class="qr-detail">{{ $movimiento->motivo }}</div>
                            </div>
                            <span class="qr-badge qr-badge--{{ $movimiento->tipo === 'entrada' ? 'green' : 'red' }}">
                                {{ $movimiento->tipo === 'entrada' ? '+' : '−' }}{{ $movimiento->cantidad }}
                            </span>
                            <span class="qr-time">{{ $movimiento->created_at?->format('d/m H:i') }}</span>
                        </div>
                    @empty
                        <div class="qr-item">
                            <div class="qr-info">
                                <div class="qr-detail">Sin movimientos registrados. Las ventas, el escáner y los ajustes aparecerán aquí.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Categorías de Mayor Rotación -->
        <div class="chart-card">
            <div class="chart-header">
                <h3 class="chart-title">Categorías de Mayor Rotación</h3>
                <p class="chart-subtitle">Volumen de salidas en inventario informático</p>
            </div>
            <div class="bar-chart-container">
                @if ($categoriasRotacion->isEmpty())
                    <div class="bar-item">
                        <span class="bar-label">Sin movimientos registrados</span>
                        <div class="bar-track">
                            <div class="bar-fill bar-fill--gray" data-width="0"></div>
                        </div>
                    </div>
                @else
                    @php
                        $coloresBarra = ['dark', 'blue', 'lightblue', 'gray'];
                        $divisorEscala = max((float) ($escalaBarras ?? 1), 1);
                    @endphp
                    @foreach ($categoriasRotacion as $categoria)
                        @php
                            $porcentajeBarra = number_format(((float) $categoria->volumen / $divisorEscala) * 100, 1, '.', '');
                            $claseColorBarra = $coloresBarra[$loop->index % count($coloresBarra)];
                        @endphp
                        <div class="bar-item">
                            <span class="bar-label">{{ $categoria->nombre_categoria }}</span>
                            <div class="bar-track">
                                <div class="bar-fill bar-fill--{{ $claseColorBarra }}" data-width="{{ $porcentajeBarra }}"></div>
                            </div>
                        </div>
                    @endforeach
                @endif
                <div class="bar-scale">
                    @foreach ($ticksBarras as $tick)
                        <span>{{ $tick }}</span>
                    @endforeach
                </div>
            </div>

            <!-- Top productos vendidos hoy (rellena el espacio inferior de la tarjeta) -->
            <div class="qr-section">
                <h4 class="qr-section-title">
                    <i class="fa-solid fa-trophy"></i> TOP PRODUCTOS DEL DÍA
                </h4>
                <div class="qr-list">
                    @forelse ($topProductosHoy as $indice => $producto)
                        <div class="qr-item">
                            <div class="qr-avatar qr-avatar--blue">{{ $indice + 1 }}</div>
                            <div class="qr-info">
                                <div class="qr-name">{{ $producto->nombre }}</div>
                                <div class="qr-detail">
                                    {{ $producto->unidades }} {{ (int) $producto->unidades === 1 ? 'unidad vendida' : 'unidades vendidas' }}
                                </div>
                            </div>
                            <span class="qr-badge qr-badge--green">S/ {{ number_format((float) $producto->monto, 2) }}</span>
                        </div>
                    @empty
                        <div class="qr-item">
                            <div class="qr-info">
                                <div class="qr-detail">Sin ventas registradas hoy. El top aparecerá aquí cuando vendas un producto.</div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    <!-- Configuración serializada para JS sin mezclar Blade dentro de <script> -->
    <div id="dashboard-chart-config"
        hidden
        data-puntos='@json($puntosGrafico ?? [])'
        data-a-tiempo="{{ (int) ($aTiempo ?? 0) }}"
        data-tardanzas="{{ (int) ($tardanzas ?? 0) }}"
        data-faltas="{{ (int) ($faltas ?? 0) }}"
        data-total-puntualidad="{{ (int) ($totalPuntualidad ?? 0) }}"
        data-detalle-asistencias='@json($detalleAsistenciasHoy ?? [])'></div>
@endsection

@push('scripts')
<script>
(function () {
    const configEl = document.getElementById('dashboard-chart-config');

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function parseJsonAttr(attrName, fallback) {
        if (!configEl) return fallback;
        const raw = configEl.getAttribute(attrName);
        if (!raw) return fallback;
        try {
            return JSON.parse(raw);
        } catch (_) {
            return fallback;
        }
    }

    function posicionarTooltip(tooltipEl, clientX, clientY, html) {
        if (!tooltipEl) return;
        tooltipEl.innerHTML = html;
        tooltipEl.style.left = `${clientX}px`;
        tooltipEl.style.top = `${clientY}px`;
        tooltipEl.classList.add('is-visible');
        tooltipEl.setAttribute('aria-hidden', 'false');
    }

    function ocultarTooltip(tooltipEl) {
        if (!tooltipEl) return;
        tooltipEl.classList.remove('is-visible');
        tooltipEl.setAttribute('aria-hidden', 'true');
    }

    // Animación escalonada en listas y filas inferiores
    document.querySelectorAll('.alerts-table tbody tr, .qr-list .qr-item, .bar-chart-container .bar-item').forEach((el, idx) => {
        el.style.animationDelay = `${Math.min(idx * 55, 330)}ms`;
    });

    // Aplicar anchos de barras sin usar inline style con Blade en CSS
    document.querySelectorAll('.bar-fill[data-width]').forEach((bar) => {
        const widthVal = Number(bar.getAttribute('data-width') || 0);
        const clamped = Number.isFinite(widthVal) ? Math.max(0, Math.min(100, widthVal)) : 0;
        requestAnimationFrame(() => {
            bar.style.width = `${clamped}%`;
        });
    });

    const puntos = parseJsonAttr('data-puntos', []);
    const countATiempo = Number(configEl?.getAttribute('data-a-tiempo') || 0);
    const countTardanzas = Number(configEl?.getAttribute('data-tardanzas') || 0);
    const countFaltas = Number(configEl?.getAttribute('data-faltas') || 0);
    const totalPuntualidad = Number(configEl?.getAttribute('data-total-puntualidad') || 0);
    const registrosPersonal = parseJsonAttr('data-detalle-asistencias', []);

    const resumenPuntualidad = {
        a_tiempo: { label: 'A tiempo', count: countATiempo, detalle: 'Llegaron dentro del horario establecido' },
        tardanzas: { label: 'Tardanzas', count: countTardanzas, detalle: 'Registraron ingreso con retraso' },
        faltas: { label: 'Faltas', count: countFaltas, detalle: 'Sin registro de asistencia hoy' },
    };

    function construirListaAsistencias() {
        if (Array.isArray(registrosPersonal) && registrosPersonal.length > 0) {
            return registrosPersonal;
        }

        const lista = [];
        let idx = 1;
        for (let i = 0; i < resumenPuntualidad.a_tiempo.count; i++) {
            lista.push({ nombre: `Personal #${idx++}`, estado: 'a_tiempo', hora: '07:55 AM', metodo: 'QR' });
        }
        for (let i = 0; i < resumenPuntualidad.tardanzas.count; i++) {
            lista.push({ nombre: `Personal #${idx++}`, estado: 'tardanzas', hora: '08:22 AM', metodo: 'QR' });
        }
        for (let i = 0; i < resumenPuntualidad.faltas.count; i++) {
            lista.push({ nombre: `Personal #${idx++}`, estado: 'faltas', hora: 'Sin registro', metodo: 'Pendiente' });
        }
        return lista;
    }

    const linePath = document.getElementById('ventas-line-path');
    const areaPath = document.getElementById('ventas-area-path');
    const pointsGroup = document.getElementById('ventas-points-group');
    const lineTooltip = document.getElementById('ventas-line-tooltip');

    function construirCurvaSuave(pts) {
        if (!pts.length) return '';
        if (pts.length === 1) return `M ${pts[0].x} ${pts[0].y}`;

        let d = `M ${pts[0].x} ${pts[0].y}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i === 0 ? i : i - 1];
            const p1 = pts[i];
            const p2 = pts[i + 1];
            const p3 = pts[i + 2 < pts.length ? i + 2 : i + 1];

            const cp1x = p1.x + (p2.x - p0.x) / 6;
            const cp1y = p1.y + (p2.y - p0.y) / 6;
            const cp2x = p2.x - (p3.x - p1.x) / 6;
            const cp2y = p2.y - (p3.y - p1.y) / 6;

            d += ` C ${cp1x.toFixed(1)} ${cp1y.toFixed(1)}, ${cp2x.toFixed(1)} ${cp2y.toFixed(1)}, ${p2.x} ${p2.y}`;
        }
        return d;
    }

    if (Array.isArray(puntos) && puntos.length > 0 && linePath && areaPath && pointsGroup) {
        const curva = construirCurvaSuave(puntos);
        linePath.setAttribute('d', curva);

        const baseY = 220;
        const ultimo = puntos[puntos.length - 1];
        const primero = puntos[0];
        areaPath.setAttribute('d', `${curva} L ${ultimo.x} ${baseY} L ${primero.x} ${baseY} Z`);

        let indicePico = 0;
        for (let i = 1; i < puntos.length; i++) {
            if (Number(puntos[i].y) < Number(puntos[indicePico].y)) {
                indicePico = i;
            }
        }

        pointsGroup.innerHTML = '';
        puntos.forEach((p, i) => {
            const esPico = i === indicePico && Number(p.y) < baseY;
            const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            circle.setAttribute('cx', p.x);
            circle.setAttribute('cy', p.y);
            circle.setAttribute('r', esPico ? '6' : '4.5');
            circle.setAttribute('class', `ventas-point ${esPico ? 'ventas-point--peak' : ''}`);
            circle.setAttribute('fill', esPico ? '#2563eb' : '#3b82f6');
            circle.setAttribute('stroke', esPico ? '#dbeafe' : '#ffffff');
            circle.setAttribute('stroke-width', '2.5');

            const diaLabel = p.dia ?? p.label ?? ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'][i] ?? `Día ${i + 1}`;
            const montoRaw = p.monto ?? p.valor ?? p.total ?? null;
            const montoTexto = montoRaw !== null ? `$${Number(montoRaw).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}` : null;

            const mostrarInfo = (ev) => {
                circle.classList.add('is-hovered');
                const badgePico = esPico
                    ? `<span class="chart-hover-tooltip__badge">Punto más alto de la semana</span>`
                    : '';
                const valorLinea = montoTexto
                    ? `<div class="chart-hover-tooltip__meta">Acumulado: <strong>${escapeHtml(montoTexto)}</strong></div>`
                    : `<div class="chart-hover-tooltip__meta">${esPico ? 'Mayor ingreso registrado en la semana' : 'Registro del día'}</div>`;

                posicionarTooltip(
                    lineTooltip,
                    ev.clientX,
                    ev.clientY,
                    `<div class="chart-hover-tooltip__title">${escapeHtml(diaLabel)}</div>${valorLinea}${badgePico}`
                );
            };

            circle.addEventListener('mouseenter', mostrarInfo);
            circle.addEventListener('mousemove', mostrarInfo);
            circle.addEventListener('mouseleave', () => {
                circle.classList.remove('is-hovered');
                ocultarTooltip(lineTooltip);
            });

            pointsGroup.appendChild(circle);
        });
    }

    // Tooltip interactivo para Categorías de Mayor Rotación
    document.querySelectorAll('.bar-chart-container .bar-item').forEach((item) => {
        const fill = item.querySelector('.bar-fill[data-width]');
        const labelEl = item.querySelector('.bar-label');
        if (!fill || !labelEl || !lineTooltip) return;

        const pct = Number(fill.getAttribute('data-width') || 0);
        const nombreCat = labelEl.textContent.trim();

        const mostrarBarInfo = (ev) => {
            posicionarTooltip(
                lineTooltip,
                ev.clientX,
                ev.clientY,
                `
                    <div class="chart-hover-tooltip__title">${escapeHtml(nombreCat)}</div>
                    <div class="chart-hover-tooltip__meta">Participación en escala: <strong>${pct.toFixed(1)}%</strong></div>
                `
            );
        };

        item.addEventListener('mouseenter', mostrarBarInfo);
        item.addEventListener('mousemove', mostrarBarInfo);
        item.addEventListener('mouseleave', () => ocultarTooltip(lineTooltip));
    });

    const pieTooltip = document.getElementById('puntualidad-tooltip');
    const pieSegments = document.querySelectorAll('.pie-segment');
    const backdrop = document.getElementById('asistencia-detalle-backdrop');
    const btnCerrarModal = document.getElementById('btn-cerrar-detalle-asistencias');
    const btnAbrirDetalle = document.getElementById('btn-abrir-detalle-asistencias');
    const listaContenedor = document.getElementById('asistencia-detalle-lista');
    const tabs = document.querySelectorAll('.asistencia-tab');
    const legendBtns = document.querySelectorAll('.pie-legend-btn');

    function renderizarDetalleAsistencias(filtro = 'todos') {
        if (!listaContenedor) return;

        tabs.forEach((tab) => {
            tab.classList.toggle('is-active', tab.dataset.filter === filtro);
        });

        const alturaInicial = listaContenedor.getBoundingClientRect().height;
        const todas = construirListaAsistencias();
        const filtradas = filtro === 'todos' ? todas : todas.filter((r) => r.estado === filtro);

        const etiquetasEstado = {
            a_tiempo: 'A tiempo',
            tardanzas: 'Tardanza',
            faltas: 'Falta',
        };

        if (!filtradas.length) {
            listaContenedor.innerHTML = `<div class="asistencia-persona-item"><div class="asistencia-persona-meta">No hay registros para este filtro.</div></div>`;
        } else {
            listaContenedor.innerHTML = filtradas.map((reg, index) => {
                const estado = ['a_tiempo', 'tardanzas', 'faltas'].includes(reg.estado) ? reg.estado : 'a_tiempo';
                const estadoTexto = etiquetasEstado[estado] || estado;
                const horaTexto = reg.hora || '—';
                const metodoTexto = reg.metodo || 'QR';
                const delayMs = Math.min(index * 35, 240);

                return `
                    <div class="asistencia-persona-item" style="animation-delay: ${delayMs}ms;">
                        <div>
                            <div class="asistencia-persona-nombre">${escapeHtml(reg.nombre)}</div>
                            <div class="asistencia-persona-meta">Hora: ${escapeHtml(horaTexto)} · Registro: ${escapeHtml(metodoTexto)}</div>
                        </div>
                        <span class="asistencia-estado-pill asistencia-estado-pill--${estado}">${escapeHtml(estadoTexto)}</span>
                    </div>
                `;
            }).join('');
        }

        // Transición suave de altura cuando cambia la cantidad de elementos
        const maxAltura = Math.round(window.innerHeight * 0.62);
        listaContenedor.style.height = 'auto';
        const alturaDestino = Math.min(listaContenedor.scrollHeight, maxAltura);

        if (alturaInicial > 0 && Math.abs(alturaDestino - alturaInicial) > 2) {
            listaContenedor.style.height = `${Math.round(alturaInicial)}px`;
            listaContenedor.getBoundingClientRect();
            requestAnimationFrame(() => {
                listaContenedor.style.height = `${alturaDestino}px`;
            });

            window.setTimeout(() => {
                if (listaContenedor.style.height === `${alturaDestino}px`) {
                    listaContenedor.style.height = 'auto';
                }
            }, 340);
        } else {
            listaContenedor.style.height = 'auto';
        }
    }

    function abrirVentanaAsistencias(filtro = 'todos') {
        if (!backdrop) return;
        ocultarTooltip(pieTooltip);
        renderizarDetalleAsistencias(filtro);
        backdrop.classList.add('is-open');
        backdrop.setAttribute('aria-hidden', 'false');
    }

    function cerrarVentanaAsistencias() {
        if (!backdrop) return;
        if (backdrop.contains(document.activeElement) && typeof document.activeElement.blur === 'function') {
            document.activeElement.blur();
        }
        backdrop.classList.remove('is-open');
        backdrop.setAttribute('aria-hidden', 'true');
        if (btnAbrirDetalle && typeof btnAbrirDetalle.focus === 'function') {
            btnAbrirDetalle.focus({ preventScroll: true });
        }
    }

    pieSegments.forEach((seg) => {
        const estado = seg.dataset.estado;
        const label = seg.dataset.label || estado;
        const count = Number(seg.dataset.count || 0);
        const pct = totalPuntualidad > 0 ? ((count / totalPuntualidad) * 100).toFixed(1) : '0.0';
        const infoExtra = resumenPuntualidad[estado]?.detalle || '';

        const alPasarCursor = (ev) => {
            seg.classList.add('is-active');
            posicionarTooltip(
                pieTooltip,
                ev.clientX,
                ev.clientY,
                `
                    <div class="chart-hover-tooltip__title">${escapeHtml(label)}: ${count} (${pct}%)</div>
                    <div class="chart-hover-tooltip__meta">${escapeHtml(infoExtra)}</div>
                    <div class="chart-hover-tooltip__badge">Clic para ver detalle</div>
                `
            );
        };

        seg.addEventListener('mouseenter', alPasarCursor);
        seg.addEventListener('mousemove', alPasarCursor);
        seg.addEventListener('mouseleave', () => {
            seg.classList.remove('is-active');
            ocultarTooltip(pieTooltip);
        });
        seg.addEventListener('click', (ev) => {
            ev.stopPropagation();
            abrirVentanaAsistencias(estado);
        });
    });

    legendBtns.forEach((btn) => {
        btn.addEventListener('click', () => abrirVentanaAsistencias(btn.dataset.estado || 'todos'));
    });

    if (btnAbrirDetalle) {
        btnAbrirDetalle.addEventListener('click', () => abrirVentanaAsistencias('todos'));
    }

    if (btnCerrarModal) {
        btnCerrarModal.addEventListener('click', cerrarVentanaAsistencias);
    }

    if (backdrop) {
        backdrop.addEventListener('click', (ev) => {
            if (ev.target === backdrop) cerrarVentanaAsistencias();
        });
    }

    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape') cerrarVentanaAsistencias();
    });

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => renderizarDetalleAsistencias(tab.dataset.filter || 'todos'));
    });
})();
</script>
@endpush