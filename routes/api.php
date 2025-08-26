<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LocationController;

// Rotas da API para locations
Route::apiResource('locations', LocationController::class);