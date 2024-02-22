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
    'namespace' => 'Modules\Vaccine\Http\Controllers'
], function () {
    Route::prefix('vaccine')->name('vaccine.')->group(function () {
        Route::get('/', 'VaccineController@index')->name('index');
        Route::post('/store', 'VaccineController@store')->name('store');
        Route::delete('/destroy/{id}', 'VaccineController@destroy')->name('destroy');
        Route::post('/update/{id}', 'VaccineController@update')->name('update');
        Route::get('/details/{id}', 'VaccineController@details')->name('details');

        Route::prefix('routing')->name('routing.')->group(function () {
            Route::get('/', 'VaccineRoutingController@index')->name('index');
            Route::post('/store', 'VaccineRoutingController@store')->name('store');
            Route::delete('/destroy/{id}', 'VaccineRoutingController@destroy')->name('destroy');
            Route::post('/update/{id}', 'VaccineRoutingController@update')->name('update');
        });

        Route::prefix('purchase')->name('purchase.')->group(function () {
            Route::get('/', 'VaccinePurchaseController@index')->name('index');
            Route::get('/create', 'VaccinePurchaseController@create')->name('create');
            Route::post('/store', 'VaccinePurchaseController@store')->name('store');
            Route::delete('/delete/{id}', 'VaccinePurchaseController@destroyPurchase')->name('purchase.destroy');
            Route::post('/supplier/store', 'VaccinePurchaseController@supplierStore')->name('supplier.store');
            Route::get('/edit', 'VaccinePurchaseController@edit')->name('edit');
            Route::put('/update/{id}', 'VaccinePurchaseController@update')->name('update');
            Route::put('/supplier/update/{id}', 'VaccinePurchaseController@supplierUpdate')->name('supplier_update');
            Route::delete('/destroy/{id}', 'VaccinePurchaseController@destroy')->name('destroy');
            Route::get('/edit/{id}', 'VaccinePurchaseController@edit')->name('edit');
            Route::get('/get_details/{id}', 'VaccinePurchaseController@getDetails')->name('get_details');
        });

        Route::prefix('wasted')->name('wasted.')->group(function () {
            Route::post('/store/{id}', 'VaccineWastedController@store')->name('store');
            Route::get('/details/{id}', 'VaccineWastedController@details')->name('details');
            Route::delete('/destroy/{id}', 'VaccineWastedController@destroy')->name('destroy');
            Route::post('/update/{id}', 'VaccineWastedController@update')->name('update');
        });

        Route::prefix('assign')->name('assign.')->group(function () {
            Route::post('/store/{id}', 'AssignVaccineController@store')->name('store');
            Route::delete('/destroy/{id}', 'AssignVaccineController@destroy')->name('destroy');
            Route::post('/update/{id}', 'AssignVaccineController@update')->name('update');
        });

        Route::prefix('schedule')->name('schedule.')->group(function () {
            Route::get('/', 'VaccineScheduleController@index')->name('index');
            Route::get('/details/{shed_id}', 'VaccineScheduleController@show')->name('details');
        });
    });
});
