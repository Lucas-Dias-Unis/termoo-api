<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GameController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;


Route::post('/jogos', [GameController::class, 'iniciarJogo'])
    ->withoutMiddleware([VerifyCsrfToken::class]);


Route::post('/jogos/validar', [GameController::class, 'validarTentativa'])
    ->withoutMiddleware([VerifyCsrfToken::class]);

Route::post('/jogos/{idJogo}/tentativas', [\App\Http\Controllers\GameController::class, 'validarTentativa']);