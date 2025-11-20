<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix'  => 'cashier',
        'as'  => 'cashier.',
    ],
    function () {
        Route::group(
            [
                'namespace'  => 'Cashier\CashierTransaction',
            ],
            function () {
                Route::post('cashier-transaction/select', 'CashierTransactionController@select')->name('cashier-transaction.select')->middleware('permission:list cashier-transaction');
                Route::post('cashier-transaction/get-detail', 'CashierTransactionController@getDetail')->name('cashier-transaction.get-detail')->middleware('permission:list cashier-transaction');
                Route::post('cashier-transaction/get-transaction', 'CashierTransactionController@getTransaction')->name('cashier-transaction.get-transaction');
                Route::post('cashier-transaction/batch-delete', 'CashierTransactionController@batchDestroy')->name('cashier-transaction.batch-destroy')->middleware('permission:delete cashier-transaction');
                Route::post('cashier-transaction/get', 'CashierTransactionTableController@get')->name('cashier-transaction.get')->middleware('permission:list cashier-transaction');
                Route::get('cashier-transaction', 'CashierTransactionController@index')->name('cashier-transaction.index')->middleware('permission:list cashier-transaction');
                Route::post('cashier-transaction', 'CashierTransactionController@store')->name('cashier-transaction.store')->middleware('permission:create cashier-transaction');
                Route::post('cashier-transaction/close', 'CashierTransactionController@close')->name('cashier-transaction.close')->middleware('permission:create cashier-transaction');
                Route::get('cashier-transaction/create', 'CashierTransactionController@create')->name('cashier-transaction.create')->middleware('permission:create cashier-transaction');
                Route::get('cashier-transaction/{cashiertransaction}/print', 'CashierTransactionController@print')->name('cashier-transaction.print')->middleware('permission:list cashier-transaction');
                Route::get('cashier-transaction/{cashiertransaction}/edit', 'CashierTransactionController@edit')->name('cashier-transaction.edit')->middleware('permission:edit cashier-transaction');
                Route::post('cashier-transaction/{cashiertransaction}', 'CashierTransactionController@update')->name('cashier-transaction.update')->middleware('permission:edit cashier-transaction');
                Route::get('cashier-transaction/{cashiertransaction}', 'CashierTransactionController@show')->name('cashier-transaction.show')->middleware('permission:list cashier-transaction');
                Route::delete('cashier-transaction/{cashiertransaction}', 'CashierTransactionController@destroy')->name('cashier-transaction.destroy')->middleware('permission:delete cashier-transaction');
            }
        );

        Route::group(
            [
                'namespace'  => 'Cashier\Expense',
            ],
            function () {
                Route::post('expense/select', 'ExpenseController@select')->name('expense.select')->middleware('permission:list expense');
                Route::post('expense/batch-delete', 'ExpenseController@batchDestroy')->name('expense.batch-destroy')->middleware('permission:delete expense');
                Route::post('expense/get', 'ExpenseTableController@get')->name('expense.get')->middleware('permission:list expense');
                Route::get('expense', 'ExpenseController@index')->name('expense.index')->middleware('permission:list expense');
                Route::post('expense', 'ExpenseController@store')->name('expense.store')->middleware('permission:create expense');
                Route::get('expense/create', 'ExpenseController@create')->name('expense.create')->middleware('permission:create expense');
                Route::get('expense/{expense}/print', 'ExpenseController@print')->name('expense.print')->middleware('permission:list expense');
                Route::get('expense/{expense}/edit', 'ExpenseController@edit')->name('expense.edit')->middleware('permission:edit expense');
                Route::patch('expense/{expense}', 'ExpenseController@update')->name('expense.update')->middleware('permission:edit expense');
                Route::get('expense/{expense}', 'ExpenseController@show')->name('expense.show')->middleware('permission:list expense');
                Route::delete('expense/{expense}', 'ExpenseController@destroy')->name('expense.destroy')->middleware('permission:delete expense');
            }
        );
    }
);