<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeController;
use App\Http\Controllers\Api\VoitureController;
use App\Http\Controllers\Api\TrajetController;
use App\Http\Controllers\Api\CampusController;

Route::apiResource('employes', EmployeController::class);
Route::apiResource('voitures', VoitureController::class);
Route::apiResource('trajets', TrajetController::class);
Route::apiResource('campus', CampusController::class);

