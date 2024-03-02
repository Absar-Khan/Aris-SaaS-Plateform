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
    'namespace' => 'Modules\LivestockPurchase\Http\Controllers'
], function () {
    Route::prefix('livestock-purchase')->group(function() {
        Route::get('/', 'LivestockPurchaseController@index')->name('livestock-purchase.index');
        Route::get('/create', 'LivestockPurchaseController@create')->name('livestock-purchase.create');
        Route::post('/store', 'LivestockPurchaseController@store')->name('livestock-purchase.store');
        Route::delete('/destroy/{id}', 'LivestockPurchaseController@destroy')->name('livestock-purchase.destroy');
        Route::get('/edit/{purchase}', 'LivestockPurchaseController@edit')->name('livestock-purchase.edit');
        Route::put('/update/{id}', 'LivestockPurchaseController@update')->name('livestock-purchase.update');
        Route::get('/getLivestockVariants/{livestockId}', 'LivestockPurchaseController@getLivestockVariants')->name('get-livestock-variants');
        Route::get('/getPreviousBillNumber', 'LivestockPurchaseController@getPreviousBillNumber')->name('get-billno');
        Route::post('/final/store', 'LivestockPurchaseController@finalStore')->name('final-purchase.store');
        Route::delete('/delete/{id}', 'LivestockPurchaseController@deleteLivestock')->name('livestock-purchase.delete');
        Route::get('/getDetails/{id}', 'LivestockPurchaseController@getDetails');
        Route::put('/final/update/{id}', 'LivestockPurchaseController@finalUpdate');
        Route::get('/invoice/{id}', 'LivestockPurchaseController@invoice')->name('livestock-purchase.invoice');
    });
});
