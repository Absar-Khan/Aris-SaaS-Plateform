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

Route::prefix('client')->group(function () {
    Route::get('/', 'ClientController@index');
});
Route::group([
    'middleware' => ['web', 'auth', 'impersonate'],
    'namespace' => 'Modules\Client\Http\Controllers'
], function () {

    Route::prefix('client')->name('client.')->group(function () {
        Route::get('/', 'ClientController@index')->name('index');
        Route::get('/create/client', 'ClientController@create')->name('create');
        Route::post('/add/client', 'ClientController@store')->name('store');
        Route::delete('/delete/client/{id}', 'ClientController@destroy')->name('destroy');
        Route::get('/edit/client/{id}', 'ClientController@edit')->name('edit');
        Route::post('/update/client/{id}', 'ClientController@update')->name('update');
        Route::get('/create/payment/{id}', 'ClientController@CreatePayment')->name('createpayment');
        Route::post('/add/payment', 'ClientController@AddClientPayment')->name('addpayment');
        Route::get('/view/payment/{id}', 'ClientController@viewpayment')->name('viewpayment');
        Route::get('/show/payment/{id}', 'ClientController@Showpayment')->name('showpayment');
        Route::get('/edit/payment/{payment_id}/{sale_id}', 'ClientController@Editpayment')->name('editpayment');
        Route::post('/update/payment/{id}', 'ClientController@UpdatePayment')->name('updatepayment');
        Route::get('/delete/payment/{id}', 'ClientController@DeletePayment')->name('deletepayment');

        Route::put('/client/payment/{id}', 'ClientController@clientpaymentupdate')->name('payment.update');
        Route::Delete('/delete/payment/{id}', 'ClientController@clientpaymentdelete')->name('payment.delete');

    });
});
