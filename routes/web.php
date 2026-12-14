<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmpleadoController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('empleados', EmpleadoController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['empleados' => 'empleado']);
});

require __DIR__.'/settings.php';
