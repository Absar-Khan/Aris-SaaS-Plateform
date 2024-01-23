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
    'namespace' => 'Modules\FoodHistory\Http\Controllers'
],function(){

Route::prefix('food-history')->name('food.')->group(function(){

    Route::get('/', 'FoodHistoryController@index')->name('index');
    Route::get('/create', 'FoodHistoryController@create')->name('create');
    Route::post('/add', 'FoodHistoryController@store')->name('store');

});



});
