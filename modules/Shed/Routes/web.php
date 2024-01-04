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
    'namespace' => 'Modules\Shed\Http\Controllers'
], function () {
    Route::prefix('shed')->group(function() {
        Route::get('/', 'ShedController@index')->name('shed.index');
        Route::post('/store', 'ShedController@store')->name('shed.store');
        Route::delete('/destroy/{id}', 'ShedController@destroy')->name('shed.destroy');
        Route::post('/update/{id}', 'ShedController@update')->name('shed.update');

        // Assign shed
        Route::prefix('assign')->group(function() {
            Route::get('', 'ShedAssignController@index')->name('shed.assign.index');
            Route::get('/get-next-batch-number/{shedId}', 'ShedAssignController@getNextBatchNumber');
            Route::post('/livestock-to-shed/{id}', 'ShedAssignController@store')->name('shed.assign.store');
        });
    });
});
