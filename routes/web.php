<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/Company', [ConsultasController::class, 'Company']);
Route::get('/Quarter', [ConsultasController::class, 'Quarter']);
Route::get('/Service', [ConsultasController::class, 'Service']);
Route::get('/Soldier', [ConsultasController::class, 'Soldier']);
Route::get('/Army_corp', [ConsultasController::class, 'Army_corp']);




