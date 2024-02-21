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

Route::prefix('payment')->group(function() {
    Route::get('/', 'PaymentController@index');
});
Route::group([
    'middleware' => ['web','auth', 'impersonate'],
    'namespace' => 'Modules\Payment\Http\Controllers'
],function(){
    Route::prefix('payment')->name('payment.')->group(function(){
    Route::get('/payment','PaymentController@index')->name('supplier.create');
    Route::get('/client','PaymentController@clientview')->name('client.create');
    Route::get('/report/{id}','PaymentController@create')->name('report');
    Route::post('/client','PaymentController@store')->name('client.store');

    });
    Route::prefix('supplier')->name('supplier.')->group(function(){
        Route::get('/payment/{id}','SupplierController@index')->name('payment.create');
        Route::get('/client','PaymentController@clientview')->name('client.create');
        Route::get('/invoice/{id}','SupplierController@invoice')->name('invoice');

        });
    Route::prefix('staff')->name('staff.')->group(function(){
        Route::get('/view','StaffController@index')->name('index.show');
        Route::get('/staff/{id}','StaffController@create')->name('payment.show');

        });
});

