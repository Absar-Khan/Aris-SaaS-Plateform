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

Route::prefix('setting')->group(function () {
    Route::get('/', 'SettingController@index');
});
Route::group([
    'middleware' => ['web','auth', 'impersonate'],
    'namespace' => 'Modules\Setting\Http\Controllers'
], function () {

    Route::prefix('setting')->name('setting.')->group(function () {
        Route::get('/', 'SettingController@create')->name('create');
        Route::post('/store/setting/{id}', 'SettingController@store')->name('store');

        // Unit Setting
        Route::prefix('unit')->name('unit.')->group(function () {
            Route::get('/unit/setting', 'SettingController@show')->name('create');
            Route::post('/store/setting/', 'SettingController@storeUnit')->name('store');
            Route::put('/update/setting/{id}', 'SettingController@update')->name('update');
            Route::Delete('/delete/setting/{id}', 'SettingController@destroy')->name('delete');
        });

        //Language Setting
        Route::prefix('unit')->name('language.')->group(function () {
            Route::get('/language/setting', 'SettingController@display')->name('create');
        });
        //Language Setting
        Route::prefix('backup')->name('backup.')->group(function () {
            Route::get('/backup/setting', 'SettingController@backupview')->name('create');
        });
    });
});
