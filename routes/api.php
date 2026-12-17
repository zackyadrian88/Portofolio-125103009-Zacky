<?php

use App\Http\Controllers\Api\PortofolioApiController;
use App\Http\Controllers\Api\SkillApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('portofolio', PortofolioApiController::class);
Route::apiResource('skills', SkillApiController::class);
