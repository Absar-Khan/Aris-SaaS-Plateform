<?php
use illuminate\Support\Facades\Route;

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
    'namespace' => 'Modules\Report\Http\Controllers'
], function () {

    Route::prefix('report')->name('report.')->group(function () {

        // Staff Report
        Route::get('staff-report', 'ReportController@index')->name('index');
        Route::post('/search-report','ReportController@search')->name('search');
        Route::get('/search-datetodate','ReportController@DateToDate')->name('datetodate');
        Route::get('/get-yearly-report', 'ReportController@getYearlyReport');

        // Client Report
        Route::get('client-report', 'ReportController@ClientReport')->name('client');
        Route::post('/search-client-report','ReportController@SearchClient')->name('searchreport');
    });



});
