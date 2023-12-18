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

Route::prefix('live-stock')->group(function() {
    Route::get('/', [LiveStockController::class, 'index'])->name('live-stock.index');
});
