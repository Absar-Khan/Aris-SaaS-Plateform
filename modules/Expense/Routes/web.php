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
    'namespace' => 'Modules\Expense\Http\Controllers'
],function(){
Route::prefix('expense')->name('expense.')->group(function(){

    //Expense Category
    Route::get('/','ExpenseController@index')->name('index');
    Route::get('/create/expensecategor','ExpenseController@create')->name('create');
    Route::post('/add/expensecategory','ExpenseController@store')->name('store');
    Route::get('/edit/expensecategory/{id}','ExpenseController@edit')->name('edit');
    Route::post('/update/expensecategory/{id}','ExpenseController@update')->name('update');
    Route::delete('/delete/expensecategory/{id}','ExpenseController@destroy')->name('destroy');

    //Expense List
    Route::get('/list','ExpenseController@list')->name('allexpenselist');
    Route::get('/create/expenselist','ExpenseController@createexpenselist')->name('createexpenselist');
    Route::post('/add/expenselist','ExpenseController@addexpenselist')->name('addexpenselist');
    Route::get('/edit/expenselist/{id}','ExpenseController@editexpenselist')->name('editexpenselist');
    Route::post('/update/expenselist/{id}','ExpenseController@updateexpenselist')->name('updateexpenselist');
    Route::delete('/delete/expenselist/{id}','ExpenseController@deleteexpenselist')->name('deleteexpenselist');
    Route::get('/expense/payment/{id}','ExpenseController@ExpensePayment')->name('expensepayment');
    Route::get('/create/payment/{id}','ExpenseController@CreatePayment')->name('createpayment');
    Route::post('/add/payment/{id}','ExpenseController@AddPayment')->name('addpayment');
    Route::delete('/delete/payment/{id}','ExpenseController@DeletePayment')->name('deletepayment');
});
});
