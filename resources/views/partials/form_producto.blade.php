@php
    $modo = $modo ?? 'crear';
    $producto = $producto ?? null;
    $stockMinimoDefecto = $stockMinimoDefecto ?? 5;
    $reabrirConOld = $errors->any() && old('modal_origen') === 'modal-producto-' . $modo;
    $svgAttrs = 'xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
@endphp

<form action="{{ $modo === 'editar' ? '/productos/' . ($producto?->id ?? 0) : '/productos' }}" method="POST" enctype="multipart/form-data" id="form-producto-{{ $modo }}">
    @csrf
    @if ($modo === 'editar')
        @method('PUT')
    @endif
    <input type="hidden" name="modal_origen" value="modal-producto-{{ $modo }}">

    <div class="modal-body">
        <div class="form-grid">
            <!-- Código QR + Nombre -->
            <div class="form-group">
                <label for="codigo_qr-{{ $modo }}" class="form-label">Código QR / Barras</label>
                <input type="text" name="codigo_qr" id="codigo_qr-{{ $modo }}"
                       value="{{ $reabrirConOld ? old('codigo_qr') : ($modo === 'editar' ? $producto?->codigo_qr : '') }}"
                       required autocomplete="off" class="form-input form-input--mono" placeholder="Escanea o escribe el código">
                @error('codigo_qr') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label for="nombre-{{ $modo }}" class="form-label">Nombre del producto</label>
                <input type="text" id="nombre-{{ $modo }}" name="nombre"
                       value="{{ $reabrirConOld ? old('nombre') : ($modo === 'editar' ? $producto?->nombre : '') }}"
                       required autocomplete="off" maxlength="200"
                       class="form-input" placeholder="Ej: Laptop Lenovo IdeaPad">
                @error('nombre') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <!-- Categoría + Marca -->
            <div class="form-group">
                <label for="categoria_id-{{ $modo }}" class="form-label">Categoría</label>
                @php $categoriaSeleccionada = $reabrirConOld ? old('categoria_id') : ($modo === 'editar' ? $producto?->categoria_id : ''); @endphp
                <select name="categoria_id" id="categoria_id-{{ $modo }}" required class="form-input">
                    <option value="">Selecciona una categoría</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected((string) $categoriaSeleccionada === (string) $categoria->id)>
                            {{ $categoria->nombre_categoria }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label for="marca_id-{{ $modo }}" class="form-label">Marca</label>
                @php $marcaSeleccionada = $reabrirConOld ? old('marca_id') : ($modo === 'editar' ? $producto?->marca_id : ''); @endphp
                <select name="marca_id" id="marca_id-{{ $modo }}" required class="form-input">
                    <option value="">Selecciona una marca</option>
                    @foreach ($marcas as $marca)
                        <option value="{{ $marca->id }}" @selected((string) $marcaSeleccionada === (string) $marca->id)>
                            {{ $marca->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('marca_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <!-- Proveedor + Garantía -->
            <div class="form-group">
                <label for="proveedor_id-{{ $modo }}" class="form-label">Proveedor</label>
                @php $proveedorSeleccionado = $reabrirConOld ? old('proveedor_id') : ($modo === 'editar' ? $producto?->proveedor_id : ''); @endphp
                <select name="proveedor_id" id="proveedor_id-{{ $modo }}" required class="form-input">
                    <option value="">Selecciona un proveedor</option>
                    @foreach ($proveedores as $proveedor)
                        <option value="{{ $proveedor->id }}" @selected((string) $proveedorSeleccionado === (string) $proveedor->id)>
                            {{ $proveedor->razon_social }}
                        </option>
                    @endforeach
                </select>
                @error('proveedor_id') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label for="meses_garantia-{{ $modo }}" class="form-label">Garantía (meses)</label>
                <input type="number" id="meses_garantia-{{ $modo }}" name="meses_garantia"
                       value="{{ $reabrirConOld ? old('meses_garantia') : ($modo === 'editar' ? $producto?->meses_garantia : '') }}"
                       required min="0" max="120" placeholder="Ej: 12" class="form-input">
                @error('meses_garantia') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <!-- Stock -->
            <div class="form-group">
                <label for="stock_actual-{{ $modo }}" class="form-label">Stock actual</label>
                <input type="number" id="stock_actual-{{ $modo }}" name="stock_actual"
                       value="{{ $reabrirConOld ? old('stock_actual') : ($modo === 'editar' ? $producto?->stock_actual : '') }}"
                       required min="0" placeholder="0" class="form-input">
                @error('stock_actual') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label for="stock_minimo-{{ $modo }}" class="form-label">Stock mínimo</label>
                <input type="number" id="stock_minimo-{{ $modo }}" name="stock_minimo"
                       value="{{ $reabrirConOld ? old('stock_minimo') : ($modo === 'editar' ? $producto?->stock_minimo : '') }}"
                       required min="0" placeholder="{{ $stockMinimoDefecto }}" class="form-input">
                @error('stock_minimo') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <!-- Precios -->
            <div class="form-group">
                <label for="precio_compra-{{ $modo }}" class="form-label">Precio de compra (S/)</label>
                <input type="number" id="precio_compra-{{ $modo }}" name="precio_compra" step="0.01"
                       value="{{ $reabrirConOld ? old('precio_compra') : ($modo === 'editar' ? $producto?->precio_compra : '') }}"
                       required min="0" placeholder="0.00" class="form-input">
                @error('precio_compra') <p class="form-error">{{ $message }}</p> @enderror
            </div>
            <div class="form-group">
                <label for="precio_venta-{{ $modo }}" class="form-label">Precio de venta (S/)</label>
                <input type="number" id="precio_venta-{{ $modo }}" name="precio_venta" step="0.01"
                       value="{{ $reabrirConOld ? old('precio_venta') : ($modo === 'editar' ? $producto?->precio_venta : '') }}"
                       required min="0" placeholder="0.00" class="form-input">
                @error('precio_venta') <p class="form-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Imagen -->
        <div class="form-group">
            <label for="imagen-{{ $modo }}" class="form-label">Imagen del producto</label>
            <div class="img-row">
                <div class="img-drop">
                    @if ($modo === 'editar' && $producto?->imagen)
                        <img src="{{ asset('storage/' . $producto->imagen) }}" alt="Imagen actual" id="preview-img-{{ $modo }}">
                    @else
                        <svg id="preview-icon-{{ $modo }}" {!! $svgAttrs !!}><rect width="18" height="18" x="3" y="3" rx="2" ry="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        <img src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Vista previa" class="hidden" id="preview-img-{{ $modo }}">
                    @endif
                </div>
                <div class="img-picker">
                    <label class="btn btn-outline" for="imagen-{{ $modo }}">
                        <svg {!! $svgAttrs !!}><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/></svg>
                        <span>Seleccionar archivo</span>
                    </label>
                    <input type="file" name="imagen" id="imagen-{{ $modo }}" accept="image/jpeg,image/png,image/webp" class="hidden">
                    <p class="img-hint">
                        <span class="img-name" id="archivo-nombre-{{ $modo }}">Ningún archivo seleccionado</span>
                        · JPG, PNG o WebP. Máximo 2 MB.
                    </p>
                </div>
            </div>
            @error('imagen') <p class="form-error">{{ $message }}</p> @enderror
        </div>

        <!-- Especificaciones -->
        <div class="form-group">
            <label for="especificaciones-{{ $modo }}" class="form-label">Especificaciones</label>
            <textarea name="especificaciones" id="especificaciones-{{ $modo }}" rows="3" maxlength="2000"
                      class="form-input" placeholder="Ej: RAM 16GB, CPU Ryzen 5, SSD 512GB">{{ $reabrirConOld ? old('especificaciones') : ($modo === 'editar' ? $producto?->especificaciones : '') }}</textarea>
            @error('especificaciones') <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-muted" onclick="cerrarModal('modal-producto-{{ $modo }}')">Cancelar</button>
        <button type="submit" class="btn btn-primary">
            <svg {!! $svgAttrs !!}><path d="M20 6 9 17l-5-5"/></svg>
            <span>{{ $modo === 'editar' ? 'Guardar cambios' : 'Registrar producto' }}</span>
        </button>
    </div>
</form>

<script>
    (function () {
        const input = document.getElementById('imagen-{{ $modo }}');
        const preview = document.getElementById('preview-img-{{ $modo }}');
        const icon = document.getElementById('preview-icon-{{ $modo }}');
        const nombre = document.getElementById('archivo-nombre-{{ $modo }}');
        if (input && preview) {
            input.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                    if (icon) icon.classList.add('hidden');
                    if (nombre) nombre.textContent = file.name;
                }
            });
        }
    })();
</script>