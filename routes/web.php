<?php

use App\Http\Controllers\Admin\CanteenController;
use App\Http\Controllers\Admin\MealController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\AllergenController;
use App\Http\Controllers\Admin\IngredientController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/today', [HomeController::class, 'today'])->name('home.today');

// Statická stránka s návodem
Route::view('/navod', 'manual')->name('manual');

Route::get('/locale/{locale}', function (string $locale) {
    if (!in_array($locale, ['cs', 'en'])) {
        abort(404);
    }
    session(['locale' => $locale]);
    return back();
})->name('locale.switch');

Route::prefix('admin')->group(function () {
    Route::resource('canteens', CanteenController::class);
    Route::resource('meals', MealController::class);
    Route::resource('menus', MenuController::class);
    Route::resource('allergens', AllergenController::class);
    Route::resource('ingredients', IngredientController::class);
    Route::get('ingredients-search', [IngredientController::class, 'search'])->name('ingredients.search');
});
