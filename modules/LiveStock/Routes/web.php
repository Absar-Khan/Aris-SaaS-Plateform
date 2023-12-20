<?php
use Illuminate\Support\Facades\Route;
use Modules\LiveStock\Http\Controllers\LiveStockController;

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

// Route::prefix('live-stock')->middleware(['auth', 'impersonate'])->group(function () {
//     Route::get('/', [LiveStockController::class, 'index'])->name('live-stock.index');
// });


Route::group([
    'middleware' => ['web','impersonate'],
    'namespace' => 'Modules\LiveStock\Http\Controllers'
], function () {
    Route::prefix('live-stock')->group(function() {
        Route::get('/', 'LiveStockController@index')->name('live-stock.index');
        Route::post('/store', 'LiveStockController@store')->name('live-stock.store');
        Route::get('/destroy/{id}', 'LiveStockController@destroy')->name('live-stock.destroy');
        Route::get('/edit/{livestock}', 'LiveStockController@edit')->name('live-stock.edit');
        Route::put('update', 'LiveStockController@update')->name('live-stock.update');
        Route::get('variant/create/{livestock}', 'LiveStockController@createVariant')->name('live-stock.variant.create');
        Route::put('variant/save', 'LiveStockController@saveVariant')->name('live-stock.variant.save');
    });
});

