<?php

use Illuminate\Support\Facades\Route;

// Exemple de route test
Route::get('/hello', fn() => response()->json(['message' => 'Bienvenue sur l’API Laravel ! 🚀']));
