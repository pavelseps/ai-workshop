<?php

use App\Http\Controllers\Api\IngredientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    // Ingredients endpoints
    Route::get('/meals/{meal}/ingredients', [IngredientController::class, 'index']);
    Route::post('/meals/{meal}/ingredients', [IngredientController::class, 'store']);
    Route::put('/ingredients/{ingredient}', [IngredientController::class, 'update']);
    Route::delete('/ingredients/{ingredient}', [IngredientController::class, 'destroy']);
});

