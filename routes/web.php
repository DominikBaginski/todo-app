<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskShareController;
use App\Http\Controllers\PublicTaskController;
use App\Http\Controllers\GoogleCalendarController;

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

    Route::resource('tasks', TaskController::class);
    Route::get('tasks/{task}/versions', [TaskController::class, 'versions'])->name('tasks.versions');
    Route::get('tasks/{task}/shares', [TaskShareController::class, 'index'])->name('tasks.shares');
    Route::post('tasks/{task}/shares', [TaskShareController::class, 'store'])->name('tasks.shares.store');
    Route::delete('tasks/{task}/shares/{share}', [TaskShareController::class, 'destroy'])->name('tasks.shares.destroy');

    Route::post('tasks/{task}/google/attach', [GoogleCalendarController::class, 'attach'])->name('tasks.google.attach');
    Route::post('tasks/{task}/google/detach', [GoogleCalendarController::class, 'detach'])->name('tasks.google.detach');
});

Route::get('/t/{token}', [PublicTaskController::class, 'show'])->name('tasks.public');

require __DIR__.'/auth.php';
