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
        'namespace' => 'Modules\Supplier\Http\Controllers'
    ],function(){
           Route::prefix('supplier')->group(function(){

            //supplier
            Route::prefix('supplier')->name('supplier.')->group(function(){
                Route::get('/','SupplierController@index')->name('index');
                Route::get('/create/supplier','SupplierController@create')->name('create');
                Route::post('/add/supplier','SupplierController@store')->name('store');
                Route::delete('/delete/supplier/{id}','SupplierController@destroy')->name('destroy');
                Route::get('/edit/supplier/{id}','SupplierController@edit')->name('edit');
                Route::post('/update/supplier/{id}','SupplierController@update')->name('update');
                Route::get('/create/payment/{id}','SupplierController@CreatePayment')->name('payment');
                Route::post('/add/payment','SupplierController@AddPayment')->name('addpayment');
                Route::get('/edit/payment/{payment_id}/{purchase_id}','SupplierController@EditPayment')->name('edit.payment');
                Route::post('/update/payment/{id}','SupplierController@UpdatePayment')->name('update.payment');
                Route::delete('/delete/payment/{id}','SupplierController@DeletePayment')->name('delete.payment');
            });
              //Ledger
              Route::prefix('ledger')->name('supplier.')->group(function(){
                Route::get('/{id}','SupplierController@ledgerview')->name('ledger.index');
                Route::get('/view/payment/{id}','SupplierController@viewpayment')->name('view.payment');
                Route::get('/invoice/{id}/{type}','SupplierController@getInvoiceData')->name('invoice');            });
           });
    });
