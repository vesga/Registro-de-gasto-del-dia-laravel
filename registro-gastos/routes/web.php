<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GastoController;

Route::get('/', function () {
    return redirect()->route('gastos.index');
});

Route::get('/gastos', [GastoController::class, 'index'])->name('gastos.index');

Route::post('/gastos', [GastoController::class, 'store'])->name('gastos.store');

Route::delete('/gastos/{id}', [GastoController::class, 'destroy'])->name('gastos.destroy');

Route::post('/gastos-clear', [GastoController::class, 'clear'])->name('gastos.clear');