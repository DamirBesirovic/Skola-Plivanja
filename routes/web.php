<?php
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/login'); });
Route::get('/login',        [App\Http\Controllers\WebController::class, 'loginPage']);
Route::post('/login',       [App\Http\Controllers\WebController::class, 'loginPost']);
Route::get('/register',     [App\Http\Controllers\WebController::class, 'registerPage']);
Route::post('/register',    [App\Http\Controllers\WebController::class, 'registerPost']);
Route::get('/logout',       [App\Http\Controllers\WebController::class, 'logout']);
Route::get('/casovi',       [App\Http\Controllers\WebController::class, 'casovi']);
Route::post('/prijava/{id}',[App\Http\Controllers\WebController::class, 'prijavi']);
Route::post('/odjava/{id}', [App\Http\Controllers\WebController::class, 'odjavi']);
Route::get('/admin',        [App\Http\Controllers\WebController::class, 'adminPanel']);
Route::post('/admin/cas',   [App\Http\Controllers\WebController::class, 'kreirajCas']);
Route::post('/admin/obrisi/{id}', [App\Http\Controllers\WebController::class, 'obrisiCas']);