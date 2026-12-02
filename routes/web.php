<?php

use App\Http\Controllers\ProveedorController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AsistenciaController;

// Vistas públicas
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();

        $user = Auth::user();
        $nombre = $user?->NOMBRE_USUARIO ?? $user?->nombre_usuario ?? $user?->name ?? 'Usuario';

        return redirect()->intended('/dashboard')
            ->with('bienvenida', "¡Bienvenido al sistema, {$nombre}!");
    }

    return back()->withErrors([
        'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
    ])->onlyInput('email');
});

Route::get('/recuperar-contrasena', function () {
    return view('auth.recuperar');
})->name('recuperar.get');

Route::post('/recuperar-contrasena', function (Request $request) {
    $request->validate([
        'email' => ['required', 'email'],
    ]);

    // Misma respuesta exista o no el correo (evita filtrar cuentas registradas).
    return redirect()->route('recuperar.get')->with('status',
        'Si el correo está registrado, recibirás un código de verificación para restablecer tu contraseña.');
})->name('recuperar.post');

// Cierre de sesión real
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

// =====================================================
// PANEL ADMINISTRATIVO - usuarios autenticados
// =====================================================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rutas de Recursos Humanos - Empleados
    Route::get('/empleados', [App\Http\Controllers\EmpleadoController::class, 'index']);
    Route::get('/empleados/buscar', [App\Http\Controllers\EmpleadoController::class, 'buscar']);
    Route::post('/empleados', [App\Http\Controllers\EmpleadoController::class, 'store']);
    Route::put('/empleados/{empleado}', [App\Http\Controllers\EmpleadoController::class, 'update']);
    Route::patch('/empleados/{empleado}/estado', [App\Http\Controllers\EmpleadoController::class, 'cambiarEstado']);

    // Rutas de Usuarios del sistema (cuentas de acceso)
    Route::get('/users', [App\Http\Controllers\UserController::class, 'index']);
    Route::post('/users', [App\Http\Controllers\UserController::class, 'store']);
    Route::put('/users/{user}', [App\Http\Controllers\UserController::class, 'update']);
    Route::patch('/users/{user}/estado', [App\Http\Controllers\UserController::class, 'cambiarEstado']);

    // Rutas de Recursos Humanos - Asistencias
    Route::get('/asistencias', [App\Http\Controllers\AsistenciaController::class, 'index']);
    Route::post('/asistencias/registrar', [App\Http\Controllers\AsistenciaController::class, 'registrar']);
    Route::delete('/asistencias/{asistencia}', [App\Http\Controllers\AsistenciaController::class, 'destroy']);

    // Configuración del horario (solo admin)
    Route::get('/configuracion', [App\Http\Controllers\ConfiguracionController::class, 'index']);
    Route::post('/configuracion', [App\Http\Controllers\ConfiguracionController::class, 'update']);

    // Rutas de productos
    Route::get('/productos', [App\Http\Controllers\ProductoController::class, 'index']);
    Route::post('/productos', [App\Http\Controllers\ProductoController::class, 'store']);
    Route::get('/productos/{producto}/edit', [App\Http\Controllers\ProductoController::class, 'edit']);
    Route::put('/productos/{producto}', [App\Http\Controllers\ProductoController::class, 'update']);
    Route::delete('/productos/{producto}', [App\Http\Controllers\ProductoController::class, 'destroy']);

    // Escaneo de stock: código existente = +1 stock, código desconocido = registrar
    Route::post('/productos/escanear', [App\Http\Controllers\ProductoController::class, 'escanear']);

    // Ajuste manual de stock (entrada/salida con motivo) + trazabilidad
    Route::post('/productos/{producto}/stock', [App\Http\Controllers\ProductoController::class, 'ajustarStock']);

    Route::get('/marcas', [App\Http\Controllers\MarcaController::class, 'index']);
    Route::post('/marcas', [App\Http\Controllers\MarcaController::class, 'store']);
    Route::get('/marcas/{marca}/edit', [App\Http\Controllers\MarcaController::class, 'edit']);
    Route::put('/marcas/{marca}', [App\Http\Controllers\MarcaController::class, 'update']);
    Route::delete('/marcas/{marca}', [App\Http\Controllers\MarcaController::class, 'destroy']);

    Route::get('/categorias', [App\Http\Controllers\CategoriaController::class, 'index']);
    Route::post('/categorias', [App\Http\Controllers\CategoriaController::class, 'store']);
    Route::get('/categorias/{categoria}/edit', [App\Http\Controllers\CategoriaController::class, 'edit']);
    Route::put('/categorias/{categoria}', [App\Http\Controllers\CategoriaController::class, 'update']);
    Route::delete('/categorias/{categoria}', [App\Http\Controllers\CategoriaController::class, 'destroy']);

    Route::get('/proveedores', [App\Http\Controllers\ProveedorController::class, 'index']);
    Route::post('/proveedores', [App\Http\Controllers\ProveedorController::class, 'store']);
    Route::get('/proveedores/{proveedor}/edit', [App\Http\Controllers\ProveedorController::class, 'edit']);
    Route::put('/proveedores/{proveedor}', [App\Http\Controllers\ProveedorController::class, 'update']);
    Route::delete('/proveedores/{proveedor}', [App\Http\Controllers\ProveedorController::class, 'destroy']);

    Route::get('/ventas', [App\Http\Controllers\VentaController::class, 'index']);
    Route::post('/ventas/escanear', [App\Http\Controllers\VentaController::class, 'escanear']);
    Route::post('/ventas', [App\Http\Controllers\VentaController::class, 'store']);
    Route::get('/clientes', [App\Http\Controllers\ClienteController::class, 'index']);
    Route::post('/clientes', [App\Http\Controllers\ClienteController::class, 'store']);
    Route::get('/clientes/{cliente}/edit', [App\Http\Controllers\ClienteController::class, 'edit']);
    Route::put('/clientes/{cliente}', [App\Http\Controllers\ClienteController::class, 'update']);
    Route::delete('/clientes/{cliente}', [App\Http\Controllers\ClienteController::class, 'destroy']);
    Route::get('/reportes/productos', [App\Http\Controllers\ReporteController::class, 'productos']);
    Route::get('/reportes/asistencias', [App\Http\Controllers\ReporteController::class, 'asistencias']);
    Route::get('/reportes/ventas', [App\Http\Controllers\ReporteController::class, 'ventas']);
});
