<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CasController;
use App\Http\Controllers\PrijavaController;
use Illuminate\Support\Facades\Route;

// Javne rute (bez tokena)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Klijent rute (potreban token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout',           [AuthController::class, 'logout']);
    Route::get('/casovi',            [CasController::class, 'index']);
    Route::post('/prijava/{casId}',  [PrijavaController::class, 'prijavi']);
    Route::get('/moje-prijave',      [PrijavaController::class, 'mojePrijave']);
    Route::delete('/odjava/{casId}', [PrijavaController::class, 'odjavi']);
});

// Admin rute (potreban token + admin rola)
Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/korisnici',       [AdminController::class, 'sviKorisnici']);
    Route::post('/casovi',         [AdminController::class, 'kreirajCas']);
    Route::put('/casovi/{id}',     [AdminController::class, 'azurirajCas']);
    Route::delete('/casovi/{id}',  [AdminController::class, 'obrisiCas']);
    Route::get('/prijave',         [AdminController::class, 'svePrijave']);
});