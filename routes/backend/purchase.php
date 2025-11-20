<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix'  => 'purchase',
        'as'  => 'purchase.',
    ],
    function () {
        Route::group(
            [
                'namespace'  => 'Sales\PreOrder',
            ],
            function () {
                Route::post('pre-order/select', 'PreOrderController@select')->name('pre-order.select')->middleware('permission:list pre-order');
                Route::post('pre-order/get-detail', 'PreOrderController@getDetail')->name('pre-order.get-detail')->middleware('permission:list pre-order');
                Route::post('pre-order/check-qty', 'PreOrderController@checkQty')->name('pre-order.check-qty')->middleware('permission:list pre-order');
                Route::post('pre-order/get-autocomplete', 'PreOrderController@getAutocomplete')->name('pre-order.get-autocomplete')->middleware('permission:list pre-order');
                Route::post('pre-order/batch-delete', 'PreOrderController@batchDestroy')->name('pre-order.batch-destroy')->middleware('permission:delete pre-order');
                Route::post('pre-order/get', 'PreOrderTableController@get')->name('pre-order.get')->middleware('permission:list pre-order');
                Route::post('pre-order/get-list', 'PreOrderTableController@getList')->name('pre-order.get-list');
                Route::get('pre-order', 'PreOrderController@index')->name('pre-order.index')->middleware('permission:list pre-order');
                Route::post('pre-order', 'PreOrderController@store')->name('pre-order.store')->middleware('permission:create pre-order');
                Route::get('pre-order/create', 'PreOrderController@create')->name('pre-order.create')->middleware('permission:create pre-order');
                Route::get('pre-order/{preorder}/print', 'PreOrderController@print')->name('pre-order.print')->middleware('permission:list pre-order');
                Route::get('pre-order/{preorder}/edit', 'PreOrderController@edit')->name('pre-order.edit')->middleware('permission:edit pre-order');
                Route::patch('pre-order/{preorder}', 'PreOrderController@update')->name('pre-order.update')->middleware('permission:edit pre-order');
                Route::get('pre-order/{preorder}', 'PreOrderController@show')->name('pre-order.show')->middleware('permission:list pre-order');
                Route::delete('pre-order/{preorder}', 'PreOrderController@destroy')->name('pre-order.destroy')->middleware('permission:delete pre-order');
            }
        );

        Route::group(
            [
                'namespace'  => 'Purchase\PurchaseOrder',
            ],
            function () {
                Route::post('purchase-order/select', 'PurchaseOrderController@select')->name('purchase-order.select')->middleware('permission:list purchase-order');
                Route::post('purchase-order/get-detail', 'PurchaseOrderController@getDetail')->name('purchase-order.get-detail')->middleware('permission:list purchase-order');
                Route::post('purchase-order/get-autocomplete', 'PurchaseOrderController@getAutocomplete')->name('purchase-order.get-autocomplete')->middleware('permission:list purchase-order');
                Route::post('purchase-order/batch-delete', 'PurchaseOrderController@batchDestroy')->name('purchase-order.batch-destroy')->middleware('permission:delete purchase-order');
                Route::post('purchase-order/get', 'PurchaseOrderTableController@get')->name('purchase-order.get')->middleware('permission:list purchase-order');
                Route::post('purchase-order/get-list', 'PurchaseOrderTableController@getList')->name('purchase-order.get-list');
                Route::get('purchase-order', 'PurchaseOrderController@index')->name('purchase-order.index')->middleware('permission:list purchase-order');
                Route::post('purchase-order', 'PurchaseOrderController@store')->name('purchase-order.store')->middleware('permission:create purchase-order');
                Route::get('purchase-order/create', 'PurchaseOrderController@create')->name('purchase-order.create')->middleware('permission:create purchase-order');
                Route::get('purchase-order/{purchaseorder}/print', 'PurchaseOrderController@print')->name('purchase-order.print')->middleware('permission:list purchase-order');
                Route::get('purchase-order/{purchaseorder}/edit', 'PurchaseOrderController@edit')->name('purchase-order.edit')->middleware('permission:edit purchase-order');
                Route::patch('purchase-order/{purchaseorder}', 'PurchaseOrderController@update')->name('purchase-order.update')->middleware('permission:edit purchase-order');
                Route::get('purchase-order/{purchaseorder}', 'PurchaseOrderController@show')->name('purchase-order.show')->middleware('permission:list purchase-order');
                Route::delete('purchase-order/{purchaseorder}', 'PurchaseOrderController@destroy')->name('purchase-order.destroy')->middleware('permission:delete purchase-order');
            }
        );

        Route::group(
            [
                'namespace'  => 'Purchase\PurchaseReceipt',
            ],
            function () {
                Route::post('purchase-receipt/select', 'PurchaseReceiptController@select')->name('purchase-receipt.select')->middleware('permission:list purchase-receipt');
                Route::post('purchase-receipt/get-detail', 'PurchaseReceiptController@getDetail')->name('purchase-receipt.get-detail')->middleware('permission:list purchase-receipt');
                Route::post('purchase-receipt/get-autocomplete', 'PurchaseReceiptController@getAutocomplete')->name('purchase-receipt.get-autocomplete')->middleware('permission:list purchase-receipt');
                Route::post('purchase-receipt/batch-delete', 'PurchaseReceiptController@batchDestroy')->name('purchase-receipt.batch-destroy')->middleware('permission:delete purchase-receipt');
                Route::post('purchase-receipt/get', 'PurchaseReceiptTableController@get')->name('purchase-receipt.get')->middleware('permission:list purchase-receipt');
                Route::get('purchase-receipt', 'PurchaseReceiptController@index')->name('purchase-receipt.index')->middleware('permission:list purchase-receipt');
                Route::post('purchase-receipt', 'PurchaseReceiptController@store')->name('purchase-receipt.store')->middleware('permission:create purchase-receipt');
                Route::get('purchase-receipt/create', 'PurchaseReceiptController@create')->name('purchase-receipt.create')->middleware('permission:create purchase-receipt');
                Route::get('purchase-receipt/{purchasereceipt}/print', 'PurchaseReceiptController@print')->name('purchase-receipt.print')->middleware('permission:list purchase-receipt');
                Route::get('purchase-receipt/{purchasereceipt}/edit', 'PurchaseReceiptController@edit')->name('purchase-receipt.edit')->middleware('permission:edit purchase-receipt');
                Route::patch('purchase-receipt/{purchasereceipt}', 'PurchaseReceiptController@update')->name('purchase-receipt.update')->middleware('permission:edit purchase-receipt');
                Route::get('purchase-receipt/{purchasereceipt}', 'PurchaseReceiptController@show')->name('purchase-receipt.show')->middleware('permission:list purchase-receipt');
                Route::delete('purchase-receipt/{purchasereceipt}', 'PurchaseReceiptController@destroy')->name('purchase-receipt.destroy')->middleware('permission:delete purchase-receipt');
            }
        );

        Route::group(
            [
                'namespace'  => 'Purchase\PurchasePayment',
            ],
            function () {
                Route::post('purchase-payment/select', 'PurchasePaymentController@select')->name('purchase-payment.select')->middleware('permission:list purchase-payment');
                Route::post('purchase-payment/get-detail', 'PurchasePaymentController@getDetail')->name('purchase-payment.get-detail')->middleware('permission:list purchase-payment');
                Route::post('purchase-payment/get-autocomplete', 'PurchasePaymentController@getAutocomplete')->name('purchase-payment.get-autocomplete')->middleware('permission:list purchase-payment');
                Route::post('purchase-payment/batch-delete', 'PurchasePaymentController@batchDestroy')->name('purchase-payment.batch-destroy')->middleware('permission:delete purchase-payment');
                Route::post('purchase-payment/get', 'PurchasePaymentTableController@get')->name('purchase-payment.get')->middleware('permission:list purchase-payment');
                Route::get('purchase-payment', 'PurchasePaymentController@index')->name('purchase-payment.index')->middleware('permission:list purchase-payment');
                Route::post('purchase-payment', 'PurchasePaymentController@store')->name('purchase-payment.store')->middleware('permission:create purchase-payment');
                Route::get('purchase-payment/create', 'PurchasePaymentController@create')->name('purchase-payment.create')->middleware('permission:create purchase-payment');
                Route::get('purchase-payment/{purchasepayment}/print', 'PurchasePaymentController@print')->name('purchase-payment.print')->middleware('permission:list purchase-payment');
                Route::get('purchase-payment/{purchasepayment}/edit', 'PurchasePaymentController@edit')->name('purchase-payment.edit')->middleware('permission:edit purchase-payment');
                Route::patch('purchase-payment/{purchasepayment}', 'PurchasePaymentController@update')->name('purchase-payment.update')->middleware('permission:edit purchase-payment');
                Route::get('purchase-payment/{purchasepayment}', 'PurchasePaymentController@show')->name('purchase-payment.show')->middleware('permission:list purchase-payment');
                Route::delete('purchase-payment/{purchasepayment}', 'PurchasePaymentController@destroy')->name('purchase-payment.destroy')->middleware('permission:delete purchase-payment');
            }
        );
    }
);