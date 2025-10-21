<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ConvocatoriaController;
use App\Http\Controllers\UniversidadController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\GrupoTrabajoController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Auth;
// Publicación y calificación de proyectos (solo autenticados)
Route::middleware('auth')->group(function () {
    Route::get('/proyectos/crear', [ProyectoController::class, 'create'])->name('proyectos.create');
    Route::post('/proyectos', [ProyectoController::class, 'store'])->name('proyectos.store');
    Route::post('/proyectos/{proyecto}/calificar', [ProyectoController::class, 'storeCalificacion'])->name('proyectos.calificar');
});
// Blog de proyectos
Route::get('/proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');
Route::get('/proyectos/{proyecto}', [ProyectoController::class, 'show'])->name('proyectos.show');
// Grupos de trabajo públicos
Route::get('/grupos', [GrupoTrabajoController::class, 'index'])->name('grupos.index');
Route::get('/grupos/{grupo}', [GrupoTrabajoController::class, 'show'])->name('grupos.show');
// Eventos públicos
Route::get('/eventos', [EventoController::class, 'index'])->name('eventos.index');
Route::get('/eventos/{evento}', [EventoController::class, 'show'])->name('eventos.show');


// Dashboard para admin
Route::middleware(['auth', 'role.admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard.admin');
});

// Dashboard para estudiantes
Route::middleware(['auth', 'role.student'])->group(function () {
    Route::get('/estudiante/dashboard', [StudentDashboardController::class, 'index'])
        ->name('dashboard.student');
});

// Redirección general para /dashboard según el rol
Route::middleware('auth')->get('/dashboard', function () {
    $user = Auth::user();
    if ($user->role === 'admin') {
        return redirect()->route('dashboard.admin');
    } elseif ($user->role === 'student') {
        return redirect()->route('dashboard.student');
    } else {
        return redirect()->route('home.main')->with('error', 'No eres estudiante ni administrador.');
    }
})->name('dashboard');

// Mis proyectos, grupos y calificaciones del estudiante
Route::middleware(['auth', 'role.student'])->group(function () {
    Route::get('/mis-proyectos/proyectos', [ProyectoController::class, 'misProyectos'])->name('proyectos.mis');
    Route::get('/mis-grupos/grupos', [GrupoTrabajoController::class, 'misGrupos'])->name('grupos.mis');
    Route::get('/calificaciones/mis', [ProfileController::class, 'misCalificaciones'])->name('calificaciones.mis');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profile/show', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Convocatorias públicas
Route::get('/convocatorias', [ConvocatoriaController::class, 'index'])->name('convocatorias.index');
Route::get('/convocatorias/{convocatoria}', [ConvocatoriaController::class, 'show'])->name('convocatorias.show');

// Universidades públicas
Route::get('/universidades', [UniversidadController::class, 'index'])->name('universidades.index');
Route::get('/universidades/{universidad}', [UniversidadController::class, 'show'])->name('universidades.show');

Route::get('/', [HomeController::class, 'index'])->name('home.main');

require __DIR__ . '/auth.php';
