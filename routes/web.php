<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GreedyController;

Route::get('/', [GreedyController::class, 'index'])->name('greedy.index');
Route::post('/hitung', [GreedyController::class, 'hitung'])->name('greedy.hitung');