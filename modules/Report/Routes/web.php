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
        Route::get('/report-datetodate','ReportController@ReportDateToDate')->name('dtdreport');
        Route::get('/yearly-report', 'ReportController@YearlyReport');

        //Supplier Report
        Route::get('supplier-report','ReportController@SupplierReport')->name('supplier');
        Route::post('/search-supplier-report','ReportController@SearchSupplier')->name('supplierreport');
        Route::get('/supplier-report-datetodate','ReportController@SupplierReportDateToDate')->name('datereport');
        Route::get('/supplier-yearly-report', 'ReportController@SupplierYearlyReport');

        //Purchase Report
        Route::get('purchase-report','ReportController@PurchaseReport')->name('purchase');
        Route::post('/search-purchase-report','ReportController@SearchPurchase')->name('purchasereport');
        Route::get('/purchase-report-datetodate','ReportController@PurchaseReportDateToDate');
        Route::get('/purchase-yearly-report', 'ReportController@PurchaseYearlyReport');

        //Sale Report
        Route::get('sale-report','ReportController@SaleReport')->name('sale');
        Route::post('/search-sale-report','ReportController@SearchSale')->name('salereport');
        Route::get('/sale-report-datetodate','ReportController@SaleReportDateToDate');
        Route::get('/sale-yearly-report', 'ReportController@SaleYearlyReport');

        //Death Report
        Route::get('death-report','ReportController@DeathReport')->name('death');
        Route::post('/search-death-report','ReportController@SearchDeath')->name('deathreport');
        Route::get('/death-report-datetodate','ReportController@DeathReportDateToDate');
        Route::get('/death-yearly-report', 'ReportController@DeathYearlyReport');

        //Vaccine Report
        Route::get('vaccine-report','ReportController@vaccineReport')->name('vaccine');
        Route::post('monthwise-vaccines','ReportController@monthWiseVaccines')->name('monthwise.vaccine');
        Route::get('datetodate-vaccines','ReportController@dateToDateVaccines')->name('datetodate.vaccine');
        Route::get('yearly-vaccines','ReportController@yearlyVaccines')->name('yearly.vaccine');

        //Food Report
        Route::get('food-report','ReportController@FoodReport')->name('food');
        Route::post('monthwise-foods','ReportController@monthWiseFoods')->name('monthwise.food');
        Route::get('datetodate-foods','ReportController@dateToDateFoods')->name('datetodate.food');
        Route::get('yearly-foods','ReportController@yearlyFoods')->name('yearly.food');

        //Production Report
        Route::get('production-report','ReportController@ProductionReport')->name('production');
        Route::post('monthwise-productions','ReportController@monthWiseProductions')->name('monthwise.production');
        Route::get('datetodate-productions','ReportController@dateToDateProductions')->name('datetodate.production');
        Route::get('yearly-productions','ReportController@yearlyProductions')->name('yearly.production');

        //Expense Report
        Route::get('expense-report','ReportController@ExpenseReport')->name('expense');
        Route::post('monthwise-expenses','ReportController@monthWiseExpenses')->name('monthwise.expense');
        Route::get('datetodate-expenses','ReportController@dateToDateExpenses')->name('datetodate.expense');
        Route::get('yearly-expenses','ReportController@yearlyExpenses')->name('yearly.expense');
    });
});
