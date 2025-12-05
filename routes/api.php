<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ContainerController;

Route::get('/containers', [ContainerController::class, 'index']);
Route::post('/update-container', [ContainerController::class, 'update']);

