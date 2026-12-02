<?php

use App\Http\Controllers\BrancheController;
use App\Http\Controllers\VacatureController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome');});

Route::get('/branches', [BrancheController::class, 'index']);
Route::get('/branches/{branche}', [BrancheController::class, 'show']);

Route::get('/vacatures', [VacatureController::class, 'index']);
Route::get('/vacatures/{id}', [VacatureController::class, 'show']);
