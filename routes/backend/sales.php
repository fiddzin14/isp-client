<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix'  => 'sales',
        'as'  => 'sales.',
    ],
    function () {
        Route::group(
            [
                'namespace'  => 'Sales\Event',
            ],
            function () {
                Route::post('event/select', 'EventController@select')->name('event.select')->middleware('permission:list event');
                Route::post('event/get-disc', 'EventController@getDisc')->name('event.get-disc')->middleware('permission:list event');
                Route::post('event/check-qty', 'EventController@checkQty')->name('event.check-qty')->middleware('permission:list event');
                Route::post('event/get-autocomplete', 'EventController@getAutocomplete')->name('event.get-autocomplete')->middleware('permission:list event');
                Route::post('event/batch-delete', 'EventController@batchDestroy')->name('event.batch-destroy')->middleware('permission:delete event');
                Route::post('event/get', 'EventTableController@get')->name('event.get')->middleware('permission:list event');
                Route::get('event', 'EventController@index')->name('event.index')->middleware('permission:list event');
                Route::post('event', 'EventController@store')->name('event.store')->middleware('permission:create event');
                Route::get('event/create', 'EventController@create')->name('event.create')->middleware('permission:create event');
                Route::get('event/{event}/print', 'EventController@print')->name('event.print')->middleware('permission:list event');
                Route::get('event/{event}/edit', 'EventController@edit')->name('event.edit')->middleware('permission:edit event');
                Route::patch('event/{event}', 'EventController@update')->name('event.update')->middleware('permission:edit event');
                Route::get('event/{event}', 'EventController@show')->name('event.show')->middleware('permission:list event');
                Route::delete('event/{event}', 'EventController@destroy')->name('event.destroy')->middleware('permission:delete event');
            }
        );

        Route::group(
            [
                'namespace'  => 'Sales\SalesOrder',
            ],
            function () {
                Route::post('sales-order/select', 'SalesOrderController@select')->name('sales-order.select')->middleware('permission:list sales-order');
                Route::post('sales-order/get-detail', 'SalesOrderController@getDetail')->name('sales-order.get-detail')->middleware('permission:list sales-order');
                Route::post('sales-order/check-qty', 'SalesOrderController@checkQty')->name('sales-order.check-qty')->middleware('permission:list sales-order');
                Route::post('sales-order/get-autocomplete', 'SalesOrderController@getAutocomplete')->name('sales-order.get-autocomplete')->middleware('permission:list sales-order');
                Route::post('sales-order/batch-delete', 'SalesOrderController@batchDestroy')->name('sales-order.batch-destroy')->middleware('permission:delete sales-order');
                Route::post('sales-order/get', 'SalesOrderTableController@get')->name('sales-order.get')->middleware('permission:list sales-order');
                Route::get('sales-order', 'SalesOrderController@index')->name('sales-order.index')->middleware('permission:list sales-order');
                Route::post('sales-order', 'SalesOrderController@store')->name('sales-order.store')->middleware('permission:create sales-order');
                Route::get('sales-order/create', 'SalesOrderController@create')->name('sales-order.create')->middleware('permission:create sales-order');
                Route::get('sales-order/{salesorder}/print', 'SalesOrderController@print')->name('sales-order.print')->middleware('permission:list sales-order');
                Route::get('sales-order/{salesorder}/edit', 'SalesOrderController@edit')->name('sales-order.edit')->middleware('permission:edit sales-order');
                Route::patch('sales-order/{salesorder}', 'SalesOrderController@update')->name('sales-order.update')->middleware('permission:edit sales-order');
                Route::get('sales-order/{salesorder}', 'SalesOrderController@show')->name('sales-order.show')->middleware('permission:list sales-order');
                Route::delete('sales-order/{salesorder}', 'SalesOrderController@destroy')->name('sales-order.destroy')->middleware('permission:delete sales-order');
            }
        );

        Route::group(
            [
                'namespace'  => 'Sales\SalesOrder',
            ],
            function () {
                Route::post('confirm-sales-order/get', 'ConfirmSalesOrderController@get')->name('confirm-sales-order.get')->middleware('permission:list confirm-sales-order');
                Route::get('confirm-sales-order/{salesorder}/confirm', 'ConfirmSalesOrderController@confirm')->name('confirm-sales-order.confirm')->middleware('permission:list confirm-sales-order');
                Route::get('confirm-sales-order', 'ConfirmSalesOrderController@index')->name('confirm-sales-order.index')->middleware('permission:list confirm-sales-order');
            }
        );

        Route::group(
            [
                'namespace'  => 'Sales\SalesPayment',
            ],
            function () {
                Route::post('sales-payment/select', 'SalesPaymentController@select')->name('sales-payment.select')->middleware('permission:list sales-payment');
                Route::post('sales-payment/get-detail', 'SalesPaymentController@getDetail')->name('sales-payment.get-detail')->middleware('permission:list sales-payment');
                Route::post('sales-payment/check-qty', 'SalesPaymentController@checkQty')->name('sales-payment.check-qty')->middleware('permission:list sales-payment');
                Route::post('sales-payment/get-autocomplete', 'SalesPaymentController@getAutocomplete')->name('sales-payment.get-autocomplete')->middleware('permission:list sales-payment');
                Route::post('sales-payment/batch-delete', 'SalesPaymentController@batchDestroy')->name('sales-payment.batch-destroy')->middleware('permission:delete sales-payment');
                Route::post('sales-payment/get', 'SalesPaymentTableController@get')->name('sales-payment.get')->middleware('permission:list sales-payment');
                Route::get('sales-payment', 'SalesPaymentController@index')->name('sales-payment.index')->middleware('permission:list sales-payment');
                Route::post('sales-payment', 'SalesPaymentController@store')->name('sales-payment.store')->middleware('permission:create sales-payment');
                Route::get('sales-payment/create', 'SalesPaymentController@create')->name('sales-payment.create')->middleware('permission:create sales-payment');
                Route::get('sales-payment/{salespayment}/print', 'SalesPaymentController@print')->name('sales-payment.print')->middleware('permission:list sales-payment');
                Route::get('sales-payment/{salespayment}/edit', 'SalesPaymentController@edit')->name('sales-payment.edit')->middleware('permission:edit sales-payment');
                Route::patch('sales-payment/{salespayment}', 'SalesPaymentController@update')->name('sales-payment.update')->middleware('permission:edit sales-payment');
                Route::get('sales-payment/{salespayment}', 'SalesPaymentController@show')->name('sales-payment.show')->middleware('permission:list sales-payment');
                Route::delete('sales-payment/{salespayment}', 'SalesPaymentController@destroy')->name('sales-payment.destroy')->middleware('permission:delete sales-payment');
            }
        );

        Route::group(
            [
                'namespace'  => 'Sales\SalesRetur',
            ],
            function () {
                Route::post('sales-retur/select', 'SalesReturController@select')->name('sales-retur.select')->middleware('permission:list sales-retur');
                Route::post('sales-retur/get-detail', 'SalesReturController@getDetail')->name('sales-retur.get-detail')->middleware('permission:list sales-retur');
                Route::post('sales-retur/check-qty', 'SalesReturController@checkQty')->name('sales-retur.check-qty')->middleware('permission:list sales-retur');
                Route::post('sales-retur/get-autocomplete', 'SalesReturController@getAutocomplete')->name('sales-retur.get-autocomplete')->middleware('permission:list sales-retur');
                Route::post('sales-retur/batch-delete', 'SalesReturController@batchDestroy')->name('sales-retur.batch-destroy')->middleware('permission:delete sales-retur');
                Route::post('sales-retur/get', 'SalesReturTableController@get')->name('sales-retur.get')->middleware('permission:list sales-retur');
                Route::get('sales-retur', 'SalesReturController@index')->name('sales-retur.index')->middleware('permission:list sales-retur');
                Route::post('sales-retur', 'SalesReturController@store')->name('sales-retur.store')->middleware('permission:create sales-retur');
                Route::get('sales-retur/create', 'SalesReturController@create')->name('sales-retur.create')->middleware('permission:create sales-retur');
                Route::get('sales-retur/{salesretur}/print', 'SalesReturController@print')->name('sales-retur.print')->middleware('permission:list sales-retur');
                Route::get('sales-retur/{salesretur}/edit', 'SalesReturController@edit')->name('sales-retur.edit')->middleware('permission:edit sales-retur');
                Route::patch('sales-retur/{salesretur}', 'SalesReturController@update')->name('sales-retur.update')->middleware('permission:edit sales-retur');
                Route::get('sales-retur/{salesretur}', 'SalesReturController@show')->name('sales-retur.show')->middleware('permission:list sales-retur');
                Route::delete('sales-retur/{salesretur}', 'SalesReturController@destroy')->name('sales-retur.destroy')->middleware('permission:delete sales-retur');
            }
        );

        Route::group(
            [
                'namespace'  => 'Sales\Reports',
            ],
            function () {
                //Transaction Report
                Route::get('report/transaction', 'TransactionReportController@showForm')->name('report.transaction')->middleware('permission:view transaction-report');
                Route::post('report/transaction', 'TransactionReportController@processForm')->name('report.transaction-post')->middleware('permission:view transaction-report');
                Route::get('report/transaction/pdf', 'TransactionReportController@exportPdf')->name('report.transaction-post.pdf')->middleware('permission:view transaction-report');
                Route::get('report/transaction/excel', 'TransactionReportController@exportExcel')->name('report.transaction-post.excel')->middleware('permission:view transaction-report');
                
                //Sales Report
                Route::get('report/sales', 'SalesReportController@showForm')->name('report.sales')->middleware('permission:view sales-report');
                Route::post('report/sales', 'SalesReportController@processForm')->name('report.sales-post')->middleware('permission:view sales-report');
                Route::get('report/sales/pdf', 'SalesReportController@exportPdf')->name('report.sales-post.pdf')->middleware('permission:view sales-report');
                Route::get('report/sales/excel', 'SalesReportController@exportExcel')->name('report.sales-post.excel')->middleware('permission:view sales-report');
                
                //Profit Lost Report
                Route::get('report/profit-lost', 'ProfitLostReportController@showForm')->name('report.profit-lost')->middleware('permission:view profit-lost-report');
                Route::post('report/profit-lost', 'ProfitLostReportController@processForm')->name('report.profit-lost-post')->middleware('permission:view profit-lost-report');
                Route::get('report/profit-lost/pdf', 'ProfitLostReportController@exportPdf')->name('report.profit-lost-post.pdf')->middleware('permission:view profit-lost-report');
                Route::get('report/profit-lost/excel', 'ProfitLostReportController@exportExcel')->name('report.profit-lost-post.excel')->middleware('permission:view profit-lost-report');
                
                //Profit Lost Report
                Route::get('report/customer-debt', 'CustomerDebtReportController@showForm')->name('report.customer-debt')->middleware('permission:view customer-debt-report');
                Route::post('report/customer-debt', 'CustomerDebtReportController@processForm')->name('report.customer-debt-post')->middleware('permission:view customer-debt-report');
                Route::get('report/customer-debt/pdf', 'CustomerDebtReportController@exportPdf')->name('report.customer-debt-post.pdf')->middleware('permission:view customer-debt-report');
                Route::get('report/customer-debt/excel', 'CustomerDebtReportController@exportExcel')->name('report.customer-debt-post.excel')->middleware('permission:view customer-debt-report');
        });
    }
);