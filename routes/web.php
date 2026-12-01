<?php

use App\Http\Controllers\BrancheController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome');});

Route::get('/branches', [BrancheController::class, 'index']);
Route::get('/branches/{id}', [BrancheController::class, 'show']);
