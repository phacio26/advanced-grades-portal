<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\RedirectAuthenticatedUsers;
use App\Http\Controllers\Admin\ModuleController as AdminModuleController;
use App\Http\Controllers\Student\ModuleRegistrationController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ResultsController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\FinancialController; // <-- ADD THIS LINE
use App\Models\User;

// Public homepage
Route::get('/', fn() => view('auth.login'));

// Main dashboard gatekeeper
Route::get('/dashboard', [RedirectAuthenticatedUsers::class, 'home'])->middleware(['auth', 'verified'])->name('dashboard');

// Student Routes
// In 'Student Routes'
Route::get('/results', [StudentController::class, 'showResults'])->name('results.index');
Route::middleware(['auth', 'prevent-back-history'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/modules/register', [ModuleRegistrationController::class, 'index'])->name('modules.register.index');
    Route::post('/modules/register', [ModuleRegistrationController::class, 'store'])->name('modules.register.store');
    Route::get('/results', [StudentController::class, 'showResults'])->name('results.index');
    Route::get('/results/download', [StudentController::class, 'downloadResults'])->name('results.download');
    
    // =======================================================
    // ==         NEW STUDENT FINANCIAL ROUTE               ==
    // =======================================================
    Route::get('/financials', [StudentController::class, 'showFinancials'])->name('financials.show');
    // =======================================================
});

// Admin Routes
Route::middleware(['auth', 'is_admin', 'prevent-back-history'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Resource Routes
    Route::resource('students', AdminStudentController::class)->except(['show']);
    Route::resource('modules', AdminModuleController::class)->except(['show']);
    Route::resource('announcements', AnnouncementController::class)->except(['show']);

    // Grade Management
    Route::get('/grades/create', [GradeController::class, 'create'])->name('grades.create');
    Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
    Route::get('/grades/{grade}/edit', [GradeController::class, 'edit'])->name('grades.edit');
    Route::put('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
    Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');

    // Settings Control
    Route::get('/registration/control', [RegistrationController::class, 'index'])->name('registration.control');
    Route::post('/registration/control', [RegistrationController::class, 'update'])->name('registration.update');
    Route::get('/results/control', [ResultsController::class, 'index'])->name('results.control');
    Route::post('/results/control', [ResultsController::class, 'update'])->name('results.update');
    
    // =======================================================
    // ==         NEW ADMIN FINANCIAL ROUTES                ==
    // =======================================================
    Route::get('financials', [FinancialController::class, 'index'])->name('financials.index');
    Route::get('financials/{student}/manage', [FinancialController::class, 'manage'])->name('financials.manage');
    Route::post('financials/{student}/store', [FinancialController::class, 'store'])->name('financials.store');
    Route::delete('financials/transaction/{transaction}', [FinancialController::class, 'destroy'])->name('financials.destroy');
    // =======================================================

    // API endpoint
    Route::get('/students/{user}/modules', fn(User $user) => response()->json($user->modules))->name('students.modules');
});

// Profile Routes
Route::middleware(['auth', 'prevent-back-history'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';