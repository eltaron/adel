<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\SocialAuthController;
use App\Http\Controllers\Web\TelrController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Fortify::routes();
Route::group(['middleware' => 'Lang'], function () {
    Route::group(['namespace' => 'Web'], function () {
        Route::get("", 'HomeController@index');
        Route::get("home", 'HomeController@index')->name('home');
        Route::post("mail", 'HomeController@mail');
        Route::get("Notfound", 'HomeController@Notfound');
        Route::get("contact", 'ContactController@index');
        Route::post("contact", 'ContactController@contact');
        Route::get("about", 'AboutController@index');
        Route::group(['prefix' => 'interest'], function () {
            Route::get("", 'InterstController@index');
            Route::post("", 'InterstController@store');
            Route::get('show/{id}', 'InterstController@show');
        });
        Route::group(['prefix' => 'news'], function () {
            Route::get("", 'NewController@index');
            Route::get('show/{id}', 'NewController@show');
        });
        Route::group(['prefix' => 'project'], function () {
            Route::get("", 'ProjectController@index');
            Route::get('show/{id}', 'ProjectController@show');
            Route::post("", 'ProjectController@store');
        });
    });
});
