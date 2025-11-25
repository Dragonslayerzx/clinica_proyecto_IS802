<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\PreclinicaController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    Route::post('/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])
        ->name('citas.cancelar');
});

//Rutas pacientes
Route::middleware('role:paciente')->group(function () {
    Route::get('/mi-perfil-paciente', [PacienteController::class, 'miPerfil'])
        ->name('pacientes.mi-perfil');
    Route::post('/mi-perfil-paciente', [PacienteController::class, 'guardarMiPerfil'])
        ->name('pacientes.mi-perfil.guardar');
    Route::get('/citas', [CitaController::class, 'index'])
        ->name('citas.index');
    Route::get('/citas/crear', [CitaController::class, 'create'])
        ->name('citas.create');
    Route::post('/citas', [CitaController::class, 'store'])
        ->name('citas.store');
    Route::get('/api/horarios', [HorarioController::class, 'horariosDisponibles']);
    Route::get('/mis-diagnosticos/{cita}', [DiagnosticoController::class, 'verPaciente'])
        ->name('diagnosticos.ver-paciente');
    Route::get('/mi-expediente', [PacienteController::class, 'miPerfil'])
        ->name('pacientes.mi-perfil');
    Route::put('/mi-expediente/actualizar', [PacienteController::class, 'actualizarPerfil'])
        ->name('pacientes.actualizar-perfil');
    // Crear perfil de paciente (primera vez)
    Route::get('/mi-perfil/crear', [PacienteController::class, 'crearPerfil'])
        ->name('pacientes.crear-perfil');
    Route::post('/mi-perfil/crear', [PacienteController::class, 'guardarPerfil'])
        ->name('pacientes.guardar-perfil');
        Route::get('/paciente/dashboard', function () {
        return view('dashboard');
    });
});
//Rutas enfermeras y admins
// Rutas compartidas para doctor y enfermera
Route::middleware('role:doctor,enfermera,admin')->group(function () {
    // Gestión de pacientes
    Route::get('/pacientes', [PacienteController::class, 'index'])
        ->name('pacientes.index');
    Route::get('/pacientes/crear', [PacienteController::class, 'create'])
        ->name('pacientes.create');
    Route::post('/pacientes', [PacienteController::class, 'store'])
        ->name('pacientes.store');
    Route::get('/pacientes/{paciente}/editar', [PacienteController::class, 'edit'])
        ->name('pacientes.edit');
    Route::put('/pacientes/{paciente}', [PacienteController::class, 'update'])
        ->name('pacientes.update');

    // Gestión de horarios
    Route::get('/horarios', [HorarioController::class, 'index'])
        ->name('horarios.index');
    Route::get('/horarios/crear', [HorarioController::class, 'create'])
        ->name('horarios.create');
    Route::post('/horarios', [HorarioController::class, 'store'])
        ->name('horarios.store');
    Route::delete('/horarios/destroy-all', [HorarioController::class, 'destroyAll'])
        ->name('horarios.destroyAll');
    Route::delete('/horarios/{horario}', [HorarioController::class, 'destroy'])
        ->name('horarios.destroy');


    // Gestión de citas
    Route::get('/citas/gestion', [CitaController::class, 'gestion'])
        ->name('citas.gestion');
    Route::get('/citas/{cita}/reagendar', [CitaController::class, 'reagendar'])
        ->name('citas.reagendar');
    Route::post('/citas/{cita}/reagendar', [CitaController::class, 'guardarReagendamiento'])
        ->name('citas.guardar-reagendamiento');

    // Agendar citas para pacientes
    Route::get('/citas/agendar/{paciente}', [CitaController::class, 'agendarParaPaciente'])
        ->name('citas.agendar-para-paciente');
    Route::post('/citas/agendar/{paciente}', [CitaController::class, 'guardarCitaParaPaciente'])
        ->name('citas.guardar-para-paciente');

    // Expedientes clínicos
    Route::get('/preclinica/{cita}/crear', [PreclinicaController::class, 'crear'])
        ->name('preclinica.crear');
    Route::post('/preclinica/{cita}', [PreclinicaController::class, 'guardar'])
        ->name('preclinica.guardar');
    Route::get('/preclinica/{paciente}', [PreclinicaController::class, 'ver'])
        ->name('preclinica.ver');
    Route::get('/preclinica/{paciente}/editar', [PreclinicaController::class, 'editar'])
        ->name('preclinica.editar');
    Route::put('/preclinica/{paciente}', [PreclinicaController::class, 'actualizar'])
        ->name('preclinica.actualizar');
    
    // Diagnósticos
    Route::get('/diagnosticos/{cita}/crear', [DiagnosticoController::class, 'crear'])
        ->name('diagnosticos.crear');
    Route::post('/diagnosticos/{cita}', [DiagnosticoController::class, 'guardar'])
        ->name('diagnosticos.guardar');
    Route::get('/diagnosticos/{diagnostico}/editar', [DiagnosticoController::class, 'editar'])
        ->name('diagnosticos.editar');
    Route::put('/diagnosticos/{diagnostico}', [DiagnosticoController::class, 'actualizar'])
        ->name('diagnosticos.actualizar');
    Route::get('/diagnosticos/historial/{paciente}', [DiagnosticoController::class, 'historial'])
        ->name('diagnosticos.historial');
});


//Rutas doctores
Route::middleware(['auth', 'role:doctor,enfermera'])->group(function () {
    Route::get('/citas/mis', [CitaController::class, 'misCitas'])
        ->name('citas.mis');
    Route::get('/diagnosticos/{cita}/crear', [DiagnosticoController::class, 'crear'])
        ->name('diagnosticos.crear');
    Route::post('/diagnosticos/{cita}', [DiagnosticoController::class, 'guardar'])
        ->name('diagnosticos.guardar');
    Route::get('/diagnosticos/{diagnostico}/editar', [DiagnosticoController::class, 'editar'])
        ->name('diagnosticos.editar');
    Route::put('/diagnosticos/{diagnostico}', [DiagnosticoController::class, 'actualizar'])
        ->name('diagnosticos.actualizar');
});

//Rutas ADMINS
// Rutas exclusivas para administrador
    Route::middleware('role:admin')->group(function () {
    // Gestión de usuarios
    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])
        ->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])
        ->name('usuarios.store');
    Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])
        ->name('usuarios.edit');
    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])
        ->name('usuarios.update');
    Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])
        ->name('usuarios.destroy');
});

require __DIR__.'/auth.php';

