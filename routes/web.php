<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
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
	Route::get('tasks', function (\App\Models\Project $project) {
		return app(\App\Http\Controllers\TaskController::class)->index($project);
	})->name('projects.tasks.index');

	Route::post('tasks', function (\Illuminate\Http\Request $request, \App\Models\Project $project) {
		return app(\App\Http\Controllers\TaskController::class)->store($request, $project);
	})->name('projects.tasks.store');

	Route::put('tasks/{task}', function (\Illuminate\Http\Request $request, \App\Models\Project $project, \App\Models\Task $task) {
		return app(\App\Http\Controllers\TaskController::class)->update($request, $project, $task);
	})->name('projects.tasks.update');

	Route::delete('tasks/{task}', function (\App\Models\Project $project, \App\Models\Task $task) {
		return app(\App\Http\Controllers\TaskController::class)->destroy($project, $task);
	})->name('projects.tasks.destroy');

	Route::patch('tasks/{taskId}/restore', function (\App\Models\Project $project, string $taskId) {
		$task = \App\Models\Task::withTrashed()->findOrFail($taskId);
		return app(\App\Http\Controllers\TaskController::class)->restore($project, $task);
	})->name('projects.tasks.restore');
});

require __DIR__.'/auth.php';
