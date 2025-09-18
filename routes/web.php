<?php

use App\Http\Controllers\PersonController;

Route::get('/', [PersonController::class, 'index']);
Route::post('/store', [PersonController::class, 'store'])->name('people.store');
Route::delete('/people/{id}', [PersonController::class, 'destroy'])->name('people.destroy');

