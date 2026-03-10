<?php

use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Ruta principal
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Estudiantes
    Route::resource('/dashboard/student', EstudianteController::class)
        ->names([
            'index' => 'student.index',
            'create' => 'student.create',
            'store' => 'student.store',
            'show' => 'student.show',
            'edit' => 'student.edit',
            'update' => 'student.update',
            'destroy' => 'student.destroy',
        ]);

    // Courses con CourseController (Index y Create)
    Route::resource('/dashboard/courses', CourseController::class)
        ->names([
            'index' => 'courses.index',
            'create' => 'courses.create',
            'store' => 'courses.store',
            'show' => 'courses.show',
            'edit' => 'courses.edit',
            'update' => 'courses.update',
            'destroy' => 'courses.destroy',
        ]);

    Route::resource('/dashboard/enrollments', EnrollmentController::class);

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
