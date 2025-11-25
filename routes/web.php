<?php

use App\Http\Controllers\ChartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PokemonController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [ChartController::class, 'dashboard'])->name('dashboard');
Route::get('/users-chart', [UserController::class, 'showChart'])->name('users.chart');
Route::get('/pokemon-chart', [PokemonController::class, 'showChart'])->name('pokemon.chart');
Route::get('/api/pokemon-data', [PokemonController::class, 'getPokemonData'])->name('api.pokemon.data');