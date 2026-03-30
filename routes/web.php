<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EppController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\BodegaController;
use App\Http\Controllers\SububicacionController;
use App\Http\Controllers\TrabajadorController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\DevolucionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;

// Auth Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth', 'empresa'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/filtrado', [DashboardController::class, 'filtrado'])->name('dashboard.filtrado');

    // EPP
    Route::resource('epp', EppController::class);
    Route::get('/api/sububicaciones', [EppController::class, 'getSububicaciones'])->name('api.sububicaciones');

    // Categorias
    Route::resource('categorias', CategoriaController::class)->except(['show']);

    // Bodegas
    Route::resource('bodegas', BodegaController::class);

    // Sububicaciones
    Route::post('/bodegas/{bodega}/sububicaciones', [SububicacionController::class, 'store'])->name('sububicaciones.store');
    Route::put('/sububicaciones/{sububicacion}', [SububicacionController::class, 'update'])->name('sububicaciones.update');
    Route::delete('/sububicaciones/{sububicacion}', [SububicacionController::class, 'destroy'])->name('sububicaciones.destroy');

    // Trabajadores
    Route::resource('trabajadores', TrabajadorController::class);

    // Lotes (Stock)
    Route::get('/epp/{epp}/lotes/crear', [LoteController::class, 'create'])->name('lotes.create');
    Route::post('/epp/{epp}/lotes', [LoteController::class, 'store'])->name('lotes.store');
    Route::get('/lotes/{lote}', [LoteController::class, 'show'])->name('lotes.show');
    Route::post('/lotes/{lote}/baja', [LoteController::class, 'baja'])->name('lotes.baja');

    // Asignaciones
    Route::resource('asignaciones', AsignacionController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('/asignaciones/{asignacion}/anular', [AsignacionController::class, 'anular'])->name('asignaciones.anular');
    Route::get('/asignaciones/{asignacion}/pdf', [AsignacionController::class, 'pdf'])->name('asignaciones.pdf');
    Route::get('/api/epp/{epp}/stock', [AsignacionController::class, 'getEppStock'])->name('api.epp.stock');

    // Devoluciones
    Route::get('/asignaciones/{asignacion}/devolucion', [DevolucionController::class, 'create'])->name('devoluciones.create');
    Route::post('/asignaciones/{asignacion}/devolucion', [DevolucionController::class, 'store'])->name('devoluciones.store');

    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/trabajador', [ReporteController::class, 'porTrabajador'])->name('reportes.trabajador');
    Route::get('/reportes/fechas', [ReporteController::class, 'porFechas'])->name('reportes.fechas');
    Route::get('/reportes/historial', [ReporteController::class, 'historial'])->name('reportes.historial');

    // Usuarios (admin)
    Route::middleware('role:super-admin,admin-empresa')->group(function () {
        Route::resource('usuarios', UsuarioController::class)->except(['show', 'destroy']);
    });
});
