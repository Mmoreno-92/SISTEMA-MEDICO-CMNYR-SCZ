<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\PrestacionController;
use App\Http\Controllers\SubprestacionController;
use App\Http\Controllers\RecursoController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\RecursoPrestacionController;

Route::get('/', function () {
    return view('welcome');
});

// =====================
// DASHBOARD (todos autenticados)
// =====================
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // PERFIL
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});


// =====================
// PERSONAL (SOLO ADMIN)
// =====================
Route::middleware(['auth', 'role:ADMIN'])->group(function () {
    Route::resource('personal', PersonalController::class);
});


// =====================
// PACIENTES (LISTAR)
// =====================
Route::middleware(['auth', 'role:ADMIN,PRESTACION,RECEPCION,MEDICO'])->group(function () {
    Route::get('paciente', [PacienteController::class, 'index'])->name('paciente.index');
});


// =====================
// PACIENTES (CREAR)
// =====================
Route::middleware(['auth', 'role:ADMIN,RECEPCION'])->group(function () {
    Route::get('paciente/create', [PacienteController::class, 'create'])->name('paciente.create');
    Route::post('paciente', [PacienteController::class, 'store'])->name('paciente.store');
});





// =====================
// PACIENTES (EDITAR)
// =====================
Route::middleware(['auth', 'role:ADMIN,PRESTACION'])->group(function () {

    Route::get(
        'paciente/{id}/edit',
        [PacienteController::class, 'edit']
    )->name('paciente.edit');

    Route::put(
        'paciente/{id}',
        [PacienteController::class, 'update']
    )->name('paciente.update');

    Route::delete('paciente/{id}', [PacienteController::class, 'destroy'])
    ->name('paciente.destroy');

});


Route::get(
    '/validar-carnet/{carnet}',
    [PacienteController::class, 'validarCarnet']
)->middleware('auth');


// =====================
// SERVICIO
// =====================

Route::resource('servicio', ServicioController::class);

// =====================
// RECURSO
// =====================
Route::resource('recurso', RecursoController::class);

// =====================
// PRESTACIONES
// =====================
Route::resource('prestacion', PrestacionController::class);

// =====================
// AGENDAS
// =====================
Route::get(

    '/agenda/buscar-paciente/{carnet}',

    [AgendaController::class, 'buscarPaciente']

)->name('agenda.buscarPaciente');





Route::resource('agenda', AgendaController::class);






Route::get(

    '/agenda/buscar-paciente/{carnet}',
    [AgendaController::class, 'buscarPaciente']

)->name('agenda.buscarPaciente');

Route::get(

    '/agenda/obtener-personales/{servicio_id}',
    [AgendaController::class, 'obtenerPersonales']

)->name('agenda.obtenerPersonales');

Route::get(

    '/agenda/obtener-recursos/{servicio_id}',
    [AgendaController::class, 'obtenerRecursos']

)->name('agenda.obtenerRecursos');

Route::get(

    '/agenda/obtener-prestaciones/{recurso_id}',
    [AgendaController::class, 'obtenerPrestaciones']

)->name('agenda.obtenerPrestaciones');



// =====================
// PRESTACIONES
// =====================

Route::get(

    '/recurso_prestacion',

    [RecursoPrestacionController::class, 'index']

)->name('recurso_prestacion.index');

Route::post(

    '/recurso_prestacion',

    [RecursoPrestacionController::class, 'update']

)->name('recurso_prestacion.update');

require __DIR__.'/auth.php';