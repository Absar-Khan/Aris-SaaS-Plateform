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

Route::prefix('client')->group(function() {
    Route::get('/', 'ClientController@index');
});
Route::group([
    'middleware' => ['web','auth', 'impersonate'],
    'namespace' => 'Modules\Client\Http\Controllers'
],function(){

    Route::prefix('client')->name('client.')->group(function(){

         //client
            Route::get('/', 'ClientController@index')->name('index');
            Route::get('/create/client', 'ClientController@create')->name('create');
            Route::post('/add/client', 'ClientController@store')->name('store');
            Route::get('/delete/client/{id}', 'ClientController@destroy')->name('destroy');
            Route::get('/edit/client/{id}', 'ClientController@edit')->name('edit');
            Route::post('/update/client/{id}', 'ClientController@update')->name('update');
            Route::post('/payment/client/', 'ClientController@storeclientpayment')->name('store.payment');
            Route::get('/show/client/{id}', 'ClientController@show')->name('show');
            Route::get('/show/payment/{id}', 'ClientController@viewpayment')->name('viewpayment');
            Route::put('/client/payment/{id}', 'ClientController@clientpaymentupdate')->name('payment.update');
            Route::Delete('/delete/payment/{id}', 'ClientController@clientpaymentdelete')->name('payment.delete');


         //client Payment
         Route::prefix('clientpayment')->name('client.clientpayment.')->group(function(){
            Route::get('/create/payment','ClientPaymentController@create')->name('create');
            Route::post('/add/payment','ClientPaymentController@store')->name('store');

         });

    });
});
