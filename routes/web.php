<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\VeterinarioController;
use App\Http\Controllers\CitaController;
use App\Models\Propietario;
use App\Models\Mascota;
use App\Models\Veterinario;
use App\Models\Cita;

// Login
Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $rol = $request->input('rol');

    if (in_array($rol, ['admin', 'vet', 'prop'])) {
        session(['rol' => $rol]);
        return match ($rol) {
            'admin' => redirect('/administrador'),
            'vet'   => redirect('/veterinario'),
            'prop'  => redirect('/propietario'),
        };
    }

    return redirect('/')->with('error', 'Seleccione un rol válido para ingresar.');
});

Route::get('/logout', function () {
    session()->forget('rol');
    return redirect('/');
})->name('logout');

// Dashboard Administrador
Route::get('/administrador', function () {
    if (session('rol') !== 'admin') return redirect('/');
    return view('administrador.dashboard', [
        'totalPropietarios' => Propietario::count(),
        'totalMascotas'     => Mascota::count(),
        'totalVeterinarios' => Veterinario::count(),
        'totalCitas'        => Cita::count(),
    ]);
});

// Dashboard Veterinario (Agenda médica y registro de diagnóstico)
Route::get('/veterinario', function () {
    if (session('rol') !== 'vet') return redirect('/');
    $citas = Cita::with(['mascota.propietario', 'veterinario'])->orderBy('fecha_hora', 'asc')->get();
    return view('veterinario.dashboard', compact('citas'));
});

// Dashboard Propietario (Consulta de mascotas, citas e historial médico)
Route::get('/propietario', function () {
    if (session('rol') !== 'prop') return redirect('/');
    $mascotas = Mascota::with('propietario')->get();
    $citas = Cita::with(['mascota', 'veterinario'])->orderBy('fecha_hora', 'desc')->get();
    return view('propietario.dashboard', compact('mascotas', 'citas'));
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

// Módulo de Citas Médicas y Atención Clínica
Route::get('/administrador/citas', [CitaController::class, 'index'])->name('citas.index');
Route::post('/administrador/citas', [CitaController::class, 'store'])->name('citas.store');
Route::patch('/administrador/citas/{cita}/completar', [CitaController::class, 'completar'])->name('citas.completar');
Route::patch('/veterinario/citas/{cita}/atender', [CitaController::class, 'atender'])->name('citas.atender');
Route::delete('/administrador/citas/{cita}', [CitaController::class, 'destroy'])->name('citas.destroy');