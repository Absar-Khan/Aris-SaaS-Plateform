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
    'namespace' => 'Modules\Production\Http\Controllers'
],function(){

    // Production category
           Route::prefix('production')->name('production.')->group(function(){
            Route::get('/', 'ProductionController@index')->name('index');
            Route::get('/create/category', 'ProductionController@create')->name('create');
            Route::post('/add/category', 'ProductionController@store')->name('store');
            Route::get('/edit/category/{id}', 'ProductionController@edit')->name('edit');
            Route::post('/update/category/{id}', 'ProductionController@update')->name('update');
            Route::delete('/delete/category/{id}', 'ProductionController@destroy')->name('destroy');
           });

    //production List
    Route::prefix('production')->name('productionlist.')->group(function(){
        Route::get('/all/list', 'ProductionListController@AllList')->name('alllist');
        Route::get('/create/product', 'ProductionListController@create')->name('create');
        Route::post('/add/product', 'ProductionListController@store')->name('store');
        Route::delete('/delete/product/{id}', 'ProductionListController@destroy')->name('destroy');
        Route::get('/edit/product/{id}', 'ProductionListController@edit')->name('product_edit');
        Route::put('/update/product/{id}', 'ProductionListController@update')->name('product_update');
        Route::get('/aasign/product/{id}', 'ProductionListController@AssignProduct')->name('assignproduct');
        Route::get('/product/details/{id}', 'ProductionListController@ProductDetail')->name('detail');
        Route::post('/fetch-batch-titles', 'ProductionListController@fetchBatchTitles')->name('batch.titles');
        Route::post('/add/assignproduct', 'ProductionListController@AddAssignProduct')->name('assign');
        Route::get('/create/productsale', 'ProductionListController@ProductSale')->name('sale');
        Route::post('/purchase/productsale', 'ProductionListController@PurchaseProductSale')->name('purchase');
        Route::post('/final/productsale', 'ProductionListController@FinalProductSale')->name('final');
        Route::delete('/delete/{id}', 'ProductionListController@DeleteProductSale')->name('delete');
        //Assign Production List
        Route::get('/assign/list', 'ProductionListController@AssignProductList')->name('assignlist');
        Route::get('/view/list/{id}', 'ProductionListController@ViewProductList')->name('viewlist');
        Route::delete('/delete/list/{id}', 'ProductionListController@DeleteProductList')->name('deletelist');
        Route::get('/invoice/{id}', 'ProductionListController@Invoice')->name('invoice');
        Route::get('/edit/{id}', 'ProductionListController@EditProductlist')->name('edit');
        Route::get('/getDetails/{id}', 'ProductionListController@getDetails');
        Route::put('/update/{id}', 'ProductionListController@UpdateDetails')->name('update');
        Route::put('/final/update/{id}', 'ProductionListController@finalUpdate');
        Route::get('/create/stock','ProductionListController@CreateStock')->name('stock');
        Route::post('/add/stock','ProductionListController@AddStock')->name('addstock');
        Route::post('/add/waste','ProductionListController@AddWaste')->name('addwaste');
        Route::get('/waste/detail/{id}','ProductionListController@WasteDetail')->name('wastedetail');
        Route::get('/edit/waste-detail/{waste_id}/{assign_id}','ProductionListController@EditDetail')->name('editdetail');
        Route::post('/update/detail/{waste_id}/{assign_id}','ProductionListController@UpdateDetail')->name('updatedetail');
        Route::delete('/delete/waste-detail/{id}','ProductionListController@DeleteWasteDetail')->name('delete.waste.detail');
        Route::get('/stock/detail/{id}','ProductionListController@StockDetail')->name('stockdetail');
        Route::get('/edit/stock-detail/{stock_id}/{assign_id}','ProductionListController@EditStockDetail')->name('editstockdetail');
        Route::post('/update/stock-detail/{stock_id}/{assign_id}','ProductionListController@UpdateStock')->name('updatestock');
        Route::delete('/delete/stock-detail/{id}','ProductionListController@DeleteStockDetail')->name('deletedetail');

    });
    //Reproduction Routs..!

    Route::prefix('reproduction')->name('reproduction.')->group(function(){
          Route::get('/','ReproductionController@index')->name('index');
          Route::get('/create','ReproductionController@create')->name('create');
          Route::post('/add','ReproductionController@store')->name('store');
          Route::get('/show/{id}','ReproductionController@show')->name('show');
          Route::delete('/delete/{id}','ReproductionController@destroy')->name('destroy');
          Route::get('/edit/{id}','ReproductionController@edit')->name('edit');
          Route::post('/update/{id}','ReproductionController@update')->name('update');
          Route::post('/fetch-batch-titles', 'ReproductionController@fetchBatchTitles')->name('batch.titles');
          Route::post('/fetch-livestock-variant', 'ReproductionController@fetchLivestockVariant')->name('livestock.variant');
          Route::get('/get-next-batch-number/{shedId}', 'ReproductionController@getNextBatchNumber');
          ///Edit Ajax
          Route::post('/final-batch-titles', 'ReproductionController@finalBatchTitles')->name('batchtitles');
          Route::post('/final-livestock-variant', 'ReproductionController@finalLivestockVariant')->name('livestockvariant');
          Route::get('/final-next-batch-number/{shedId}', 'ReproductionController@finalNextBatchNumber');
    });
});
