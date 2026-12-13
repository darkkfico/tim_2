<?php

use App\Http\Controllers\Api\InvestorApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [InvestorApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [InvestorApiController::class, 'dashboard']);
    Route::post('/plans', [InvestorApiController::class, 'savePlan']);
    Route::patch('/profile/preferences', [InvestorApiController::class, 'updatePreferences']);
}); // <--- ТУКА ЗАВРШУВА АПЛИКАЦИЈАТА ЗА ТЕЛЕФОН

// ТВОИТЕ ВЕБ СТРАНИ ГИ ПИШУВАШ ОВДЕ ДОЛУ (НАДВОР ОД ГРУПАТА):
Route::get('/', function () {
    return view('welcome');
})->name('pocetna');    