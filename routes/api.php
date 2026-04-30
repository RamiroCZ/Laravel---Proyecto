<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\AuthController;

Route::apiResource('projects', ProjectController::class);
Route::apiResource('categories', CategoryController::class);
Route::post('/login', [AuthController::class, 'login']);