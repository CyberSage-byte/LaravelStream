<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\FavoriteController;

Auth::routes();

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'id'])) {
        session(['locale' => $locale]);
        app()->setLocale($locale);
    }
    return redirect()->back();
})->name('lang.switch');


Route::group(['middleware' => 'auth'], function () {

    Route::get('/', function () {
        return view('welcome');
    })->name('welcome');

    Route::get('/home', 'HomeController@index')->name('home');

    Route::get('/movie/{id}', function ($id) {
        return view('movie-detail', ['imdbID' => $id]);
    })->name('movie.detail');

    // Favorites
    Route::get('/favorites', function () {
        return view('favorites.index');
    })->name('favorites.index');

    Route::get('/favorite',         [FavoriteController::class, 'index'])->name('favorites.list');
    Route::post('/favorite',        [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorite/{id}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

});