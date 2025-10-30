<?php

use App\Http\Controllers\AllergenController;
use App\Http\Controllers\CanteenController;
use App\Http\Controllers\MealController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('menus.index');
});

Route::resource('allergens', AllergenController::class);
Route::resource('canteens', CanteenController::class);
Route::resource('meals', MealController::class);
Route::resource('menus', MenuController::class);
