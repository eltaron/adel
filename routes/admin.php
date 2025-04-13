<?php

use Illuminate\Http\Request;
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

Route::group(['middleware' => 'Lang'], function () {
    Route::group(['namespace' => 'Admin'], function () {
        Route::get('lang/{locale}', function ($locale) {
            session()->put('lang', $locale);
            return back();
        })->name('lang.switch');
        Route::get('', 'AuthController@index');
        Route::get('login', 'AuthController@loginPage');
        Route::post('login', 'AuthController@login');
        Route::get('register', 'AuthController@registerPage');
        Route::post('register', 'AuthController@register');
        Route::group(['middleware' => 'auth:admin'], function () {
            Route::get('dashboard', 'DashboardController@index');
            Route::get('logout', 'AuthController@logout');
            Route::group(['prefix' => 'categories'], function () {
                Route::get('', 'CategoryController@index');
                Route::post('store', 'CategoryController@store');
                Route::post('update', 'CategoryController@update');
                Route::post('destroy', 'CategoryController@destroy');
            });
            Route::group(['prefix' => 'projects'], function () {
                Route::get('', 'ProjectController@index');
                Route::post('store', 'ProjectController@store');
                Route::post('update', 'ProjectController@update');
                Route::post('destroy', 'ProjectController@destroy');
                Route::get('{id}', 'ProjectController@show');
                Route::put('/{id}/detail', 'ProjectController@updateDetail')->name('admin.project.updateDetail');
                Route::delete('/interest/{id}', 'ProjectController@deleteInterest')->name('admin.project.interest.destroy');
            });
            Route::group(['prefix' => 'news'], function () {
                Route::get('', 'NewsController@index');
                Route::post('store', 'NewsController@store');
                Route::post('update', 'NewsController@update');
                Route::post('destroy', 'NewsController@destroy');
            });

            Route::group(['prefix' => 'users'], function () {
                Route::get('', 'UserController@index');
                Route::post('store', 'UserController@store');
                Route::post('update', 'UserController@update');
                Route::post('destroy', 'UserController@destroy');
            });
            Route::group(['prefix' => 'messages'], function () {
                Route::get('', 'MessageController@index');
                Route::post('delete', 'MessageController@destroy');
            });
            Route::group(['prefix' => 'subscriptions'], function () {
                Route::get('', 'SubscriptionController@index');
                Route::post('delete', 'SubscriptionController@destroy');
            });

            Route::group(['prefix' => 'interests'], function () {
                Route::get('', 'InterestController@index');
                Route::post('delete', 'InterestController@destroy');
            });
        });
    });
});
