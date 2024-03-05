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
    'namespace' => 'Modules\Shed\Http\Controllers'
], function () {
    Route::prefix('shed')->name('shed.')->group(function() {
        Route::get('/', 'ShedController@index')->name('index');
        Route::post('/store', 'ShedController@store')->name('store');
        Route::delete('/destroy/{id}', 'ShedController@destroy')->name('destroy');
        Route::post('/update/{id}', 'ShedController@update')->name('update');
        Route::get('/details/{id}', 'ShedController@details')->name('details');

        // Assign shed
        Route::prefix('assign')->name('assign.')->group(function() {
            Route::get('', 'ShedAssignController@index')->name('index');
            Route::get('/get-next-batch-number/{shedId}', 'ShedAssignController@getNextBatchNumber');
            Route::post('/livestock-to-shed/{id}', 'ShedAssignController@store')->name('store');
            Route::get('/all', 'ShedAssignController@AssignShedData')->name('all');
            Route::delete('/destroy/{id}', 'ShedAssignController@destroy')->name('destroy');
        });

        Route::prefix('death')->name('death.')->group(function() {
            Route::get('', 'ShedDeathController@index')->name('index');
            Route::get('/show/{sh_id}', 'ShedDeathController@show')->name('show');
            Route::post('/store/{id}', 'ShedDeathController@store')->name('store');
            Route::delete('/destroy/{id}', 'ShedDeathController@destroy')->name('destroy');
            Route::post('/update/{id}', 'ShedDeathController@update')->name('update');
        });

        Route::prefix('transfer')->name('transfer.')->group(function() {
            Route::get('', 'ShedTransferController@index')->name('index');
            Route::get('/show/{sh_id}', 'ShedTransferController@show')->name('show');
            Route::post('/store/{id}', 'ShedTransferController@store')->name('store');
        });
    });
});
