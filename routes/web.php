<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProjectController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/sobre', [PageController::class, 'about'])->name('about');
Route::get('/servicos', [PageController::class, 'services'])->name('services');
Route::get('/projetos', [PageController::class, 'projects'])->name('projects');
Route::get('/projetos/{project}', [PageController::class, 'project'])->name('project.show');
Route::get('/contato', [PageController::class, 'contact'])->name('contact');
Route::get('/orcamento', [PageController::class, 'quote'])->name('quote');

// Legal pages
Route::get('/impressum', [PageController::class, 'impressum'])->name('impressum');
Route::get('/datenschutz', [PageController::class, 'datenschutz'])->name('datenschutz');
Route::get('/cookies', [PageController::class, 'cookies'])->name('cookies');

// Admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/services', [PageController::class, 'adminServices'])->name('admin.services');
    Route::get('/admin/projects', [PageController::class, 'adminProjects'])->name('admin.projects');
    Route::get('/admin/contactos', [PageController::class, 'adminContacts'])->name('admin.contacts');
    Route::get('/admin/orcamentos', [PageController::class, 'adminQuotes'])->name('admin.quotes');

    // Admin CRUD Routes
    Route::post('/admin/services', [ServiceController::class, 'store'])->name('services.store');
    Route::get('/admin/services/create', [ServiceController::class, 'create'])->name('services.create');
    Route::get('/admin/services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
    Route::put('/admin/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/admin/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

    Route::post('/admin/projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/admin/projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::get('/admin/projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/admin/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/admin/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
