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
    'namespace' => 'Modules\FoodHistory\Http\Controllers'
], function () {

    Route::prefix('food-history')->name('food.')->group(function () {

        Route::get('/', 'FoodHistoryController@index')->name('index');
        Route::get('/create', 'FoodHistoryController@create')->name('create');
        Route::post('/add', 'FoodHistoryController@store')->name('store');
        Route::get('/edit/{id}', 'FoodHistoryController@edit')->name('edit');
        Route::post('/update/{id}', 'FoodHistoryController@update')->name('update');
        Route::delete('/delete/{id}', 'FoodHistoryController@destroy')->name('destroy');
        Route::get('/create/batch/{id}', 'FoodHistoryController@CreateBatch')->name('createbatch');
        Route::post('/fetch-batch-titles', 'FoodHistoryController@fetchBatchTitles')->name('batch.titles');
        Route::post('/add/batch', 'FoodHistoryController@AddBatch')->name('addbatch');
        Route::get('/details/{id}', 'FoodHistoryController@FoodDetail')->name('detail');
        Route::get('/editbatch/{id}', 'FoodHistoryController@EditBatch')->name('editbatch');
        Route::post('/final-fetch-batch-titles', 'FoodHistoryController@finalfetchBatchTitles')->name('final.batch.titles');
        Route::post('/updatebatch/{id}', 'FoodHistoryController@UpdateBatch')->name('updatebatch');
        Route::delete('/deletebatch/{id}', 'FoodHistoryController@DeleteBatch')->name('deletebatch');
    });

    ///Food Stock List Routes///

    Route::prefix('food-stock')->name('stock.')->group(function(){

        Route::get('/','FoodStockController@index')->name('index');
        Route::get('/create','FoodStockController@create')->name('create');
        Route::get('/purchase/list','FoodStockController@PurchaseList')->name('list');
        Route::get('/invoice/{id}','FoodStockController@Invoice')->name('invoice');
        Route::get('/edit/{id}','FoodStockController@edit')->name('edit');
        Route::delete('/destroy/{id}','FoodStockController@destroy')->name('destroy');
        Route::get('/distribute/{id}','FoodStockController@DistributeFood')->name('distribute');
        Route::get('/distribute/report/{id}','FoodStockController@FoodDistributeReport')->name('distributereport');
        Route::get('/edit/report/{id}','FoodStockController@EditDistributeReport')->name('editreport');
        Route::post('/add/distribute','FoodStockController@AddDistributeFood')->name('adddistribute');
        Route::get('/food/wasted/{id}','FoodStockController@createFoodwasted')->name('foodwasted');
        Route::post('/add/food/wasted','FoodStockController@AddFoodwasted')->name('addfoodwasted');
        Route::get('/wasted/report/{id}','FoodStockController@FoodwastedReport')->name('wastedreport');
        Route::get('edit/wasted-report/{foodwaste_id}/{purchase_id}','FoodStockController@EditFoodwastedReport')->name('editwastereport');
        Route::post('update/wasted-report/{foodwaste_id}/{purchase_id}','FoodStockController@UpdateFoodwastedReport')->name('updatereport');
        Route::delete('delete/wasted-report/{id}','FoodStockController@DeleteFoodwastedReport')->name('deletereport');
        Route::delete('delete/distribute-report/{id}','FoodStockController@DeleteDistributeReport')->name('distribute.destroy');

        //Ajax route
        Route::post('/food/purchase','FoodStockController@FoodPurchase')->name('purchase');
        Route::delete('/delete/{id}', 'FoodStockController@DeleteFoodPurchase')->name('delete');
        Route::post('/final/foodpurchase', 'FoodStockController@FinalFoodPurchase')->name('final');
        Route::get('/getDetails/{id}', 'FoodStockController@getDetails');
        Route::put('/update/{id}', 'FoodStockController@UpdateDetails')->name('update');
        Route::put('/final/update/{id}', 'FoodStockController@finalUpdate');

    });

});
