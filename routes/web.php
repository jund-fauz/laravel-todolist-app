<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Livewire\Dashboard;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', Dashboard::class)->name('dashboard');
    Route::post('/dashboard', [DashboardController::class, 'store'])->name('dashboard.add');
    Route::put('/dashboard/{task}', [DashboardController::class, 'update'])->name('dashboard.update');
    Route::delete('/dashboard/{task}', [DashboardController::class, 'destroy'])->name('dashboard.delete');
    Route::put('/finish/{task}', [DashboardController::class, 'finish'])->name('dashboard.finish');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/position', [PositionController::class, 'store'])->name('position.create');
    Route::put('/position', [PositionController::class, 'update'])->name('position.update');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
