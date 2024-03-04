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
    'middleware' => ['web','auth', 'impersonate'],
    'namespace' => 'Modules\Sale\Http\Controllers'
], function () {
    Route::prefix('sale')->name('sale.')->group(function () {
        Route::get('/', 'LivestockSaleController@index')->name('index');
        Route::get('/create', 'LivestockSaleController@create')->name('create');
        Route::post('/store', 'LivestockSaleController@store')->name('store');
        Route::get('/get-instock-quantity', 'LivestockSaleController@getInstockQuantity')->name('instock.quantity');
        Route::delete('/delete/{id}', 'LivestockSaleController@deleteSale');
        Route::post('/final-store', 'LivestockSaleController@finalStore')->name('final.store');
        Route::delete('/destroy/{id}', 'LivestockSaleController@destroy')->name('destroy');
        Route::get('/edit/{sale}', 'LivestockSaleController@edit')->name('edit');
        Route::put('/update/{id}', 'LivestockSaleController@update')->name('update');
        Route::get('/getDetails/{id}', 'LivestockSaleController@getDetails');
        Route::get('/invoice/{id}', 'LivestockSaleController@invoice')->name('invoice');
    });
});
