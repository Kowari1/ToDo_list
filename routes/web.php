<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use App\Models\Task;

Route::get('/', function () {
	return view('welcome');
});

Route::get('/dashboard', function () {
	return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
	Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
	Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
	Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'blocked'])->group(function () {
	Route::resource('projects', ProjectController::class);
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
	Route::get('/users', [\App\Http\Controllers\AdminController::class, 'index'])->name('users.index');
	Route::patch('/users/{user}/toggle-block', [\App\Http\Controllers\AdminController::class, 'toggleBlock'])->name('users.toggle-block');

	Route::get('/projects', [\App\Http\Controllers\AdminController::class, 'projects'])->name('projects.index');
	Route::get('/tasks', [\App\Http\Controllers\AdminController::class, 'tasks'])->name('tasks.index');
});

Route::prefix('projects/{project}')->group(function () {
	Route::get('tasks', [TaskController::class, 'index'])->name('projects.tasks.index');
	Route::post('tasks', [TaskController::class, 'store'])->name('projects.tasks.store');
	Route::put('tasks/{task}', [TaskController::class, 'update'])->name('projects.tasks.update');
	Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->name('projects.tasks.destroy');
	Route::patch('tasks/{task}/restore', [TaskController::class, 'restore'])->withTrashed()->name('projects.tasks.restore');
});

Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])
    ->middleware(['auth', 'blocked'])
    ->name('tasks.update-status');

require __DIR__.'/auth.php';
