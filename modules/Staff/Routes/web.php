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

Route::prefix('staff')->group(function() {
    Route::get('/', 'StaffController@index');
});
Route::group([
    'middleware' => ['web','auth', 'impersonate'],
    'namespace' => 'Modules\Staff\Http\Controllers'
],function(){

    Route::prefix('staff')->name('staff.')->group(function(){

        //staff
           Route::get('/','StaffController@index')->name('index');
           Route::get('/create/staff','StaffController@create')->name('create');
           Route::post('/add/staff','StaffController@store')->name('store');
           Route::delete('/delete/staff/{id}','StaffController@destroy')->name('destroy');
           Route::get('/edit/staff/{id}','StaffController@edit')->name('edit');
           Route::post('/update/staff/{id}','StaffController@update')->name('update');
           Route::get('/show/payment/{id}','StaffController@show')->name('show');
           Route::get('/staff/report','StaffController@report')->name('report');
           Route::post('/search/report','StaffController@search')->name('search');
           Route::get('/search/datetodate','StaffController@DateToDate')->name('datatodate');
    });
    Route::prefix('staff')->name('staff.staffpayment.')->group(function(){

        //staff payment
        Route::get('/create/payment','StaffPaymentController@create')->name('create');
        Route::post('/add/payment','StaffPaymentController@store')->name('store');
        Route::delete('/delete/payment/{id}','StaffPaymentController@destroy')->name('destroy');
        Route::get('/edit/payment/{id}','StaffPaymentController@edit')->name('edit');
        Route::post('/update/payment/{id}','StaffPaymentController@update')->name('update');

    });

});
