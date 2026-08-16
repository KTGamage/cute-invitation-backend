<?php

use App\Http\Controllers\ResponseController;
use Illuminate\Support\Facades\Route;

Route::post('/responses', [ResponseController::class, 'store']);
Route::get('/admin/responses', [ResponseController::class, 'index']);