<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\VeterinarioController;
use App\Http\Controllers\CitaController;

// Ruta principal que muestra la vista del login
Route::get('/', function () {
    return view('auth.login');
});

// Ruta simulada para procesar el login
Route::post('/login', function (Request $request) {
    $rol = $request->input('rol');

    if ($rol == 'admin') {
        return redirect('/administrador');
    } elseif ($rol == 'vet') {
        return redirect('/veterinario');
    } elseif ($rol == 'prop') {
        return redirect('/propietario');
    }

    return redirect('/');
});

// Rutas para los dashboard de cada rol
Route::get('/administrador', function () {
    return view('administrador.dashboard');
});

Route::get('/veterinario', function () {
    return view('veterinario.dashboard');
});

Route::get('/propietario', function () {
    return view('propietario.dashboard');
});

// Módulo de Propietarios
Route::get('/propietarios/crear', [PropietarioController::class, 'create'])->name('propietarios.create');
Route::post('/propietarios', [PropietarioController::class, 'store'])->name('propietarios.store');

// Módulo de Mascotas
Route::get('/administrador/mascotas', [MascotaController::class, 'index'])->name('mascotas.index');
Route::post('/administrador/mascotas', [MascotaController::class, 'store'])->name('mascotas.store');
Route::delete('/administrador/mascotas/{mascota}', [MascotaController::class, 'destroy'])->name('mascotas.destroy');

// Módulo de Veterinarios
Route::get('/administrador/veterinarios', [VeterinarioController::class, 'index'])->name('veterinarios.index');
Route::post('/administrador/veterinarios', [VeterinarioController::class, 'store'])->name('veterinarios.store');
Route::delete('/administrador/veterinarios/{veterinario}', [VeterinarioController::class, 'destroy'])->name('veterinarios.destroy');

// Módulo de Citas Médicas
Route::get('/administrador/citas', [CitaController::class, 'index'])->name('citas.index');
Route::post('/administrador/citas', [CitaController::class, 'store'])->name('citas.store');
Route::patch('/administrador/citas/{cita}/completar', [CitaController::class, 'completar'])->name('citas.completar');
Route::delete('/administrador/citas/{cita}', [CitaController::class, 'destroy'])->name('citas.destroy');