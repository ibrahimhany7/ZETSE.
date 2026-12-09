<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;

// Tasks Routes
Route::middleware('auth')->group(function () {

    Route::get('/', [TaskController::class, 'index'])
        ->name('tasks.index');

    Route::get('/viewall', [TaskController::class, 'view'])
        ->name('tasks.viewall');

    Route::get('/add', [TaskController::class, 'create'])
        ->name('tasks.create');

    Route::post('/store', [TaskController::class, 'store'])
        ->name('tasks.store');

    Route::post('/tasks/{id}/done', [TaskController::class, 'done']);

    Route::get('/view/{id}', [TaskController::class, 'show'])
        ->name('tasks.view');

    Route::get('/edit/{id}', [TaskController::class, 'edit'])
        ->name('tasks.edit');

    Route::put('/update/{id}', [TaskController::class, 'update'])
        ->name('tasks.update');

    Route::delete('/delete/{id}', [TaskController::class, 'destroy'])
        ->name('tasks.delete');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';