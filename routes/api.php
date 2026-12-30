<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\PokeController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['web']], function() {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::any('/logout', [AuthController::class, 'logout']);
    
    Route::post('/up', [BaseController::class, 'up']);
});

Route::group(['middleware' => ['auth']], function() {
    Route::controller(PokeController::class)->group(function() {
        Route::get('/users', 'getUsers');
        Route::post('/poke/{user}', 'pokeUser');
    });
});

Route::group(['middleware' => ['auth']], function() {
    Route::controller(PredictionController::class)->group(function() {
        Route::get('/predictions', 'index');
        Route::get('/prediction/{prediction}', 'getPrediction');
        Route::post('/prediction', 'createPrediction');
    });
    Route::controller(WalletController::class)->group(function() {
        Route::get('/wallet', 'getWallet');
        Route::post('/wallet', 'topUpBalance');
    });
});