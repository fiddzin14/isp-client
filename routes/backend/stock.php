<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix'  => 'stock',
        'as'  => 'stock.',
    ],
    function () {
        Route::group(
            [
                'namespace'  => 'Stock\Stock',
            ],
            function () {
                Route::post('stock/select', 'StockController@select')->name('stock.select')->middleware('permission:list stock');
                Route::post('stock/get-detail', 'StockController@getDetail')->name('stock.get-detail')->middleware('permission:list stock');
                Route::post('stock/get-autocomplete', 'StockController@getAutocomplete')->name('stock.get-autocomplete')->middleware('permission:list stock');
                Route::post('stock/batch-delete', 'StockController@batchDestroy')->name('stock.batch-destroy')->middleware('permission:delete stock');
                Route::post('stock/get', 'StockTableController@get')->name('stock.get')->middleware('permission:list stock');
                Route::get('stock', 'StockController@index')->name('stock.index')->middleware('permission:list stock');
                Route::post('stock', 'StockController@store')->name('stock.store')->middleware('permission:create stock');
                Route::get('stock/create', 'StockController@create')->name('stock.create')->middleware('permission:create stock');
                Route::get('stock/{stock}/print', 'StockController@print')->name('stock.print')->middleware('permission:list stock');
                Route::get('stock/{stock}/edit', 'StockController@edit')->name('stock.edit')->middleware('permission:edit stock');
                Route::patch('stock/{stock}', 'StockController@update')->name('stock.update')->middleware('permission:edit stock');
                Route::get('stock/{stock}', 'StockController@show')->name('stock.show')->middleware('permission:list stock');
                Route::delete('stock/{stock}', 'StockController@destroy')->name('stock.destroy')->middleware('permission:delete stock');
            }
        );

        Route::group(
            [
                'namespace'  => 'Stock\StockOpname',
            ],
            function () {
                Route::post('stock-opname/select', 'StockOpnameController@select')->name('stock-opname.select')->middleware('permission:list stock-opname');
                Route::post('stock-opname/get-detail', 'StockOpnameController@getDetail')->name('stock-opname.get-detail')->middleware('permission:list stock-opname');
                Route::post('stock-opname/get-autocomplete', 'StockOpnameController@getAutocomplete')->name('stock-opname.get-autocomplete')->middleware('permission:list stock-opname');
                Route::post('stock-opname/batch-delete', 'StockOpnameController@batchDestroy')->name('stock-opname.batch-destroy')->middleware('permission:delete stock-opname');
                Route::post('stock-opname/get', 'StockOpnameTableController@get')->name('stock-opname.get')->middleware('permission:list stock-opname');
                Route::post('stock-opname/upload-item', 'StockOpnameController@uploadItem')->name('stock-opname.upload-item');
                Route::get('stock-opname/upload-item-example', 'StockOpnameController@uploadItemExample')->name('stock-opname.upload-item-example');
                Route::get('stock-opname', 'StockOpnameController@index')->name('stock-opname.index')->middleware('permission:list stock-opname');
                Route::post('stock-opname', 'StockOpnameController@store')->name('stock-opname.store')->middleware('permission:create stock-opname');
                Route::get('stock-opname/create', 'StockOpnameController@create')->name('stock-opname.create')->middleware('permission:create stock-opname');
                Route::get('stock-opname/{stockopname}/print', 'StockOpnameController@print')->name('stock-opname.print')->middleware('permission:list stock-opname');
                Route::get('stock-opname/{stockopname}/edit', 'StockOpnameController@edit')->name('stock-opname.edit')->middleware('permission:edit stock-opname');
                Route::patch('stock-opname/{stockopname}', 'StockOpnameController@update')->name('stock-opname.update')->middleware('permission:edit stock-opname');
                Route::get('stock-opname/{stockopname}', 'StockOpnameController@show')->name('stock-opname.show')->middleware('permission:list stock-opname');
                Route::delete('stock-opname/{stockopname}', 'StockOpnameController@destroy')->name('stock-opname.destroy')->middleware('permission:delete stock-opname');
            }
        );

        Route::group(
            [
                'namespace'  => 'Stock\TransferStock',
            ],
            function () {
                Route::post('transfer-stock/select', 'TransferStockController@select')->name('transfer-stock.select')->middleware('permission:list transfer-stock');
                Route::post('transfer-stock/get-detail', 'TransferStockController@getDetail')->name('transfer-stock.get-detail')->middleware('permission:list transfer-stock');
                Route::post('transfer-stock/get-autocomplete', 'TransferStockController@getAutocomplete')->name('transfer-stock.get-autocomplete')->middleware('permission:list transfer-stock');
                Route::post('transfer-stock/batch-delete', 'TransferStockController@batchDestroy')->name('transfer-stock.batch-destroy')->middleware('permission:delete transfer-stock');
                Route::post('transfer-stock/get', 'TransferStockTableController@get')->name('transfer-stock.get')->middleware('permission:list transfer-stock');
                Route::get('transfer-stock', 'TransferStockController@index')->name('transfer-stock.index')->middleware('permission:list transfer-stock');
                Route::post('transfer-stock', 'TransferStockController@store')->name('transfer-stock.store')->middleware('permission:create transfer-stock');
                Route::get('transfer-stock/create', 'TransferStockController@create')->name('transfer-stock.create')->middleware('permission:create transfer-stock');
                Route::get('transfer-stock/{transferstock}/print', 'TransferStockController@print')->name('transfer-stock.print')->middleware('permission:list transfer-stock');
                Route::get('transfer-stock/{transferstock}/edit', 'TransferStockController@edit')->name('transfer-stock.edit')->middleware('permission:edit transfer-stock');
                Route::patch('transfer-stock/{transferstock}', 'TransferStockController@update')->name('transfer-stock.update')->middleware('permission:edit transfer-stock');
                Route::get('transfer-stock/{transferstock}', 'TransferStockController@show')->name('transfer-stock.show')->middleware('permission:list transfer-stock');
                Route::delete('transfer-stock/{transferstock}', 'TransferStockController@destroy')->name('transfer-stock.destroy')->middleware('permission:delete transfer-stock');
            }
        );
    }
);