<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\EquipementController;

// Page d'accueil
Route::get('/', function () {
    return redirect()->route('agents.index');
});

// Routes CRUD des agents
Route::resource('agents', AgentController::class);

// Routes CRUD des équipements
Route::resource('equipements', EquipementController::class);