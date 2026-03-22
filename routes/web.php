<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\VehiculeController;

Route::get('/', function () { return redirect()->route('employes.index'); });

Route::get('/employes', [EmployeController::class, 'index'])->name('employes.index');

// Profil : protégé par les middlewares du TP4
Route::get('/employes/{id}', [EmployeController::class, 'show'])
    ->middleware(['has.car', 'has.campus'])
    ->name('employes.show');

// Création de voiture (Appelée si l'employé n'en a pas)
Route::get('/voitures/create/{id}', [VehiculeController::class, 'create'])->name('voitures.create');
Route::post('/voitures/store', [VehiculeController::class, 'store'])->name('voitures.store');

// Détails voiture
Route::get('/voitures/{id}', [VehiculeController::class, 'show'])
    ->middleware('not.bus')
    ->name('voitures.show');