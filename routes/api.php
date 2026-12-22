<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvisController;
use App\Http\Controllers\Api\CategorieController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\ContratController;
use App\Http\Controllers\Api\MaintenanceController;
use App\Http\Controllers\Api\OptionController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\StatistiquesController;
use App\Http\Controllers\Api\VehiculeController;
use Illuminate\Support\Facades\Route;

// ---------- Publique ----------
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::get('/categories',      [CategorieController::class, 'index']);
Route::get('/categories/{id}', [CategorieController::class, 'show']);
Route::get('/vehicules',       [VehiculeController::class, 'index']);
Route::get('/vehicules/{id}',  [VehiculeController::class, 'show']);
Route::get('/options',         [OptionController::class, 'index']);
Route::get('/avis',            [AvisController::class, 'index']);

// ---------- Utilisateur connecté ----------
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout',     [AuthController::class, 'logout']);
    Route::get('/me',          [AuthController::class, 'me']);
    Route::put('/me',          [AuthController::class, 'updateProfile']);
    Route::put('/me/password', [AuthController::class, 'changePassword']);

    Route::get('/reservations',              [ReservationController::class, 'index']);
    Route::post('/reservations',             [ReservationController::class, 'store']);
    Route::get('/reservations/{id}',         [ReservationController::class, 'show']);
    Route::put('/reservations/{id}/annuler', [ReservationController::class, 'annuler']);

    Route::get('/paiements',  [PaiementController::class, 'index']);
    Route::post('/paiements', [PaiementController::class, 'store']);

    Route::get('/contrats/{id}', [ContratController::class, 'show']);

    Route::post('/avis', [AvisController::class, 'store']);

    // ---------- Admin seulement ----------
    Route::middleware('admin')->group(function () {

        Route::post('/categories',        [CategorieController::class, 'store']);
        Route::put('/categories/{id}',    [CategorieController::class, 'update']);
        Route::delete('/categories/{id}', [CategorieController::class, 'destroy']);

        Route::post('/vehicules',        [VehiculeController::class, 'store']);
        Route::put('/vehicules/{id}',    [VehiculeController::class, 'update']);
        Route::delete('/vehicules/{id}', [VehiculeController::class, 'destroy']);

        Route::post('/options',        [OptionController::class, 'store']);
        Route::put('/options/{id}',    [OptionController::class, 'update']);
        Route::delete('/options/{id}', [OptionController::class, 'destroy']);

        Route::get('/maintenances',         [MaintenanceController::class, 'index']);
        Route::get('/maintenances/{id}',    [MaintenanceController::class, 'show']);
        Route::post('/maintenances',        [MaintenanceController::class, 'store']);
        Route::put('/maintenances/{id}',    [MaintenanceController::class, 'update']);
        Route::delete('/maintenances/{id}', [MaintenanceController::class, 'destroy']);

        Route::put('/reservations/{id}/confirmer', [ReservationController::class, 'confirmer']);

        Route::get('/contrats',               [ContratController::class, 'index']);
        Route::put('/contrats/{id}/cloturer', [ContratController::class, 'cloturer']);

        Route::get('/clients',              [ClientController::class, 'index']);
        Route::get('/clients/{id}',         [ClientController::class, 'show']);
        Route::put('/clients/{id}/bloquer', [ClientController::class, 'bloquer']);

        Route::get('/statistiques', [StatistiquesController::class, 'index']);
    });
});