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

Route::prefix('food')->group(function() {
    Route::get('/', 'FoodController@index');
});
Route::group([
    'middleware' => ['web','impersonate'],
    'namespace' => 'Modules\Food\Http\Controllers'
],function(){
    Route::prefix('food')->name('food.')->group(function(){
      Route::get('/','FoodController@create')->name('create');
      Route::get('/detail/{id}','FoodController@view')->name('view');
      Route::get('/get-batches/{shedId}', ['FoodController@getBatches']);
      Route::post('/store','FoodController@store')->name('store');
      Route::put('/update/{id}','FoodController@update')->name('update');
      Route::put('/detail/update/{id}','FoodController@detailupdate')->name('detail.update');
      Route::Delete('/delete/{id}','FoodController@destroy')->name('delete');
      Route::Delete('/detail/delete/{id}','FoodController@detaildelete')->name('detail.delete');
      Route::post('/add/foodpurchase','FoodController@AddFood')->name('add');
      Route::delete('/delete/{id}','FoodController@DeleteFood')->name('delete');
      Route::post('/final/purchase','FoodController@FinalFoodPurchase')->name('update');

    });
    Route::prefix('food')->name('batch.')->group(function(){
        Route::post('/assign/batch','FoodController@assignbatch')->name('create');
      });
      Route::prefix('food')->name('purchase.')->group(function(){
        Route::get('/food/purchase','FoodPurchaseController@create')->name('create');
        Route::get('/add/purchase','FoodPurchaseController@view')->name('view');

        // Route::get('/invoice/generate/{id}/generate','FoodPurchaseController@downloadinvoice')->name('download');

        Route::post('/add/purchase','FoodPurchaseController@store')->name('store');
        Route::post('/supplier/purchase','FoodPurchaseController@createsupplier')->name('supplier.store');
        Route::put('/update/purchase/{id}','FoodPurchaseController@update')->name('update');
        Route::Delete('/delete/purchase/{id}','FoodPurchaseController@destroy')->name('delete');
        Route::Delete('/delete/supplier/{id}','FoodPurchaseController@supplierdelete')->name('supplier.delete');
        Route::get('/edit/purchase/supplier/{id}','FoodPurchaseController@edit')->name('edit');
        Route::put('/update/supplier/{id}','FoodPurchaseController@updatesupplier')->name('supplier.update');
        Route::get('/purchase/invoice/{id}','FoodPurchaseController@invoiceview')->name('invoice');
      });
      Route::prefix('food')->name('stock.')->group(function(){
        Route::get('/stock/create','FoodStockController@create')->name('create');
        Route::get('/stock/report','FoodStockController@view')->name('view');
        // Route::post('/supplier/purchase','FoodPurchaseController@createsupplier')->name('supplier.store');
        // Route::put('/update/purchase/{id}','FoodPurchaseController@update')->name('update');
        // Route::Delete('/delete/purchase/{id}','FoodPurchaseController@destroy')->name('delete');
        // Route::Delete('/delete/supplier/{id}','FoodPurchaseController@supplierdelete')->name('supplier.delete');
        // Route::get('/edit/purchase/supplier/{id}','FoodPurchaseController@edit')->name('edit');
        // Route::put('/update/supplier/{id}','FoodPurchaseController@updatesupplier')->name('supplier.update');
      });
});

