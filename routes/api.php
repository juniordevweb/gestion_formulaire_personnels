<?php

use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CycleInterventionController;
use App\Http\Controllers\AtlasController;
use Illuminate\Support\Facades\Route;


Route::get('/categories', function () {
    try {
        return app()->call([app(\App\Http\Controllers\CategorieController::class), 'index']);
    } catch (\Throwable $e) {
        return response()->json(['success' => false, 'categories' => [], 'message' => 'Service indisponible'], 503);
    }
});

Route::get('/cycles', function () {
    try {
        return app()->call([app(\App\Http\Controllers\CycleInterventionController::class), 'index']);
    } catch (\Throwable $e) {
        return response()->json(['success' => false, 'cycles' => [], 'message' => 'Service indisponible'], 503);
    }
});

Route::get('/atlas', function () {
    try {
        return app()->call([app(\App\Http\Controllers\AtlasController::class), 'getAtlas']);
    } catch (\Throwable $e) {
        return response()->json(['success' => false, 'atlas' => [], 'message' => 'Service indisponible'], 503);
    }
});

Route::get('/zones-residence', function () {
    return response()->json([
        'success' => true,
        'zones'   => array_column(\App\Enums\ZoneResidence::cases(), 'value'),
    ]);
});

Route::get('/situations-handicap', function () {
    return response()->json([
        'success'    => true,
        'situations' => array_column(\App\Enums\SituationHandicap::cases(), 'value'),
    ]);
});

Route::get('/personnel/{email}', function ($email) {
    try {
        return app()->call([app(\App\Http\Controllers\PersonnelController::class), 'show'], ['email' => $email]);
    } catch (\Throwable $e) {
        return response()->json(['success' => false, 'message' => 'Service indisponible'], 503);
    }
})->where('email', '[^/]+');   // ← accepte @, ., chiffres, etc.

Route::post('/personnel/{email}', function (\Illuminate\Http\Request $request, $email) {
    try {
        return app()->call([app(\App\Http\Controllers\PersonnelController::class), 'update'], ['request' => $request, 'email' => $email]);
    } catch (\Throwable $e) {
        return response()->json(['success' => false, 'message' => 'Service indisponible'], 503);
    }
})->where('email', '[^/]+');
