<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TaskController;

Route::inertia('/', 'Welcome')->name('home');
Route::get('/about', [PublicController::class, 'quiSom'])->name('about');
Route::get('/legal', [PublicController::class, 'avisLegal'])->name('legal');

Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::delete('tasks/{task}', [TaskController::class, 'delete'])->name('tasks.delete');
    Route::put('tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::inertia('/tasks-vue', 'TasksVue', [
    'tasks' => ['Preparar la motxilla', 'Revisar els apunts'],
]);
});

require __DIR__.'/settings.php';
