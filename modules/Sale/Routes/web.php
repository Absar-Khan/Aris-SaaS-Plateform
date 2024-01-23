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
    'namespace' => 'Modules\Sale\Http\Controllers'
],function(){

Route::prefix('LivestockSaleList')->name('sale.')->group(function(){
    Route::get('/', 'SaleController@index')->name('index');
    Route::get('/create', 'SaleController@create')->name('create');
});




});
