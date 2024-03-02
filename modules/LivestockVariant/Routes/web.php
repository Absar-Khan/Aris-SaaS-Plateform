<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group([
    'middleware' => ['web','impersonate'],
    'namespace' => 'Modules\LivestockVariant\Http\Controllers'
], function () {
    Route::prefix('livestock-variant')->group(function() {
        Route::get('create/{livestock}', 'LivestockVariantController@create')->name('livestock-variant.create');
        Route::put('save', 'LivestockVariantController@store')->name('livestock-variant.save');
        Route::get('index/{livestock}', 'LivestockVariantController@index')->name('livestock-variant.index');
        Route::delete('/destroy/{id}', 'LivestockVariantController@destroy')->name('livestock-variant.destroy');
        Route::get('/edit/{livestock}', 'LivestockVariantController@edit')->name('livestock-variant.edit');
        Route::put('update', 'LivestockVariantController@update')->name('livestock-variant.update');
    });
});
