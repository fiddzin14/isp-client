<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix'  => 'master',
        'as'  => 'master.',
    ],
    function () {
        Route::group(
            [
                'namespace'  => 'Master\Brand',
            ],
            function () {
                Route::post('brand/select', 'BrandController@select')->name('brand.select')->middleware('permission:list brand');
                Route::post('brand/batch-delete', 'BrandController@batchDestroy')->name('brand.batch-destroy')->middleware('permission:delete brand');
                Route::post('brand/get', 'BrandTableController@get')->name('brand.get')->middleware('permission:list brand');
                Route::get('brand', 'BrandController@index')->name('brand.index')->middleware('permission:list brand');
                Route::post('brand', 'BrandController@store')->name('brand.store')->middleware('permission:create brand');
                Route::get('brand/create', 'BrandController@create')->name('brand.create')->middleware('permission:create brand');
                Route::get('brand/{brand}/print', 'BrandController@print')->name('brand.print')->middleware('permission:list brand');
                Route::get('brand/{brand}/edit', 'BrandController@edit')->name('brand.edit')->middleware('permission:edit brand');
                Route::patch('brand/{brand}', 'BrandController@update')->name('brand.update')->middleware('permission:edit brand');
                Route::get('brand/{brand}', 'BrandController@show')->name('brand.show')->middleware('permission:list brand');
                Route::delete('brand/{brand}', 'BrandController@destroy')->name('brand.destroy')->middleware('permission:delete brand');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\Category',
            ],
            function () {
                Route::post('category/select', 'CategoryController@select')->name('category.select')->middleware('permission:list category');
                Route::post('category/batch-delete', 'CategoryController@batchDestroy')->name('category.batch-destroy')->middleware('permission:delete category');
                Route::post('category/get', 'CategoryTableController@get')->name('category.get')->middleware('permission:list category');
                Route::get('category', 'CategoryController@index')->name('category.index')->middleware('permission:list category');
                Route::post('category', 'CategoryController@store')->name('category.store')->middleware('permission:create category');
                Route::get('category/create', 'CategoryController@create')->name('category.create')->middleware('permission:create category');
                Route::get('category/{category}/print', 'CategoryController@print')->name('category.print')->middleware('permission:list category');
                Route::get('category/{category}/edit', 'CategoryController@edit')->name('category.edit')->middleware('permission:edit category');
                Route::patch('category/{category}', 'CategoryController@update')->name('category.update')->middleware('permission:edit category');
                Route::get('category/{category}', 'CategoryController@show')->name('category.show')->middleware('permission:list category');
                Route::delete('category/{category}', 'CategoryController@destroy')->name('category.destroy')->middleware('permission:delete category');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\Customer',
            ],
            function () {
                Route::post('customer/select', 'CustomerController@select')->name('customer.select')->middleware('permission:list customer');
                Route::post('customer/batch-delete', 'CustomerController@batchDestroy')->name('customer.batch-destroy')->middleware('permission:delete customer');
                Route::post('customer/get-detail', 'CustomerController@getDetail')->name('customer.get-detail')->middleware('permission:list customer');
                Route::post('customer/get-detail-debt', 'CustomerController@getDetailDebt')->name('customer.get-detail-debt');
                Route::post('customer/get', 'CustomerTableController@get')->name('customer.get')->middleware('permission:list customer');
                Route::get('customer', 'CustomerController@index')->name('customer.index')->middleware('permission:list customer');
                Route::post('customer', 'CustomerController@store')->name('customer.store')->middleware('permission:create customer');
                Route::get('customer/create', 'CustomerController@create')->name('customer.create')->middleware('permission:create customer');
                Route::get('customer/{customer}/print', 'CustomerController@print')->name('customer.print')->middleware('permission:list customer');
                Route::get('customer/{customer}/edit', 'CustomerController@edit')->name('customer.edit')->middleware('permission:edit customer');
                Route::patch('customer/{customer}', 'CustomerController@update')->name('customer.update')->middleware('permission:edit customer');
                Route::get('customer/{customer}', 'CustomerController@show')->name('customer.show')->middleware('permission:list customer');
                Route::delete('customer/{customer}', 'CustomerController@destroy')->name('customer.destroy')->middleware('permission:delete customer');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\Outlet',
            ],
            function () {
                Route::post('outlet/select', 'OutletController@select')->name('outlet.select')->middleware('permission:list outlet');
                Route::post('outlet/batch-delete', 'OutletController@batchDestroy')->name('outlet.batch-destroy')->middleware('permission:delete outlet');
                Route::post('outlet/get', 'OutletTableController@get')->name('outlet.get')->middleware('permission:list outlet');
                Route::get('outlet', 'OutletController@index')->name('outlet.index')->middleware('permission:list outlet');
                Route::post('outlet', 'OutletController@store')->name('outlet.store')->middleware('permission:create outlet');
                Route::get('outlet/create', 'OutletController@create')->name('outlet.create')->middleware('permission:create outlet');
                Route::get('outlet/{outlet}/print', 'OutletController@print')->name('outlet.print')->middleware('permission:list outlet');
                Route::get('outlet/{outlet}/edit', 'OutletController@edit')->name('outlet.edit')->middleware('permission:edit outlet');
                Route::patch('outlet/{outlet}', 'OutletController@update')->name('outlet.update')->middleware('permission:edit outlet');
                Route::get('outlet/{outlet}', 'OutletController@show')->name('outlet.show')->middleware('permission:list outlet');
                Route::delete('outlet/{outlet}', 'OutletController@destroy')->name('outlet.destroy')->middleware('permission:delete outlet');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\Product',
            ],
            function () {
                Route::post('product/select', 'ProductController@select')->name('product.select')->middleware('permission:list product');
                Route::post('product/get-detail', 'ProductController@getDetail')->name('product.get-detail')->middleware('permission:list product');
                Route::post('product/batch-delete', 'ProductController@batchDestroy')->name('product.batch-destroy')->middleware('permission:delete product');
                Route::post('product/get', 'ProductTableController@get')->name('product.get')->middleware('permission:list product');
                Route::post('product/get-list', 'ProductTableController@getList')->name('product.get-list');
                Route::post('product/get-by-barcode', 'ProductController@getByBarcode')->name('product.get-by-barcode');
                Route::get('product', 'ProductController@index')->name('product.index')->middleware('permission:list product');
                Route::post('product', 'ProductController@store')->name('product.store')->middleware('permission:create product');
                Route::get('product/create', 'ProductController@create')->name('product.create')->middleware('permission:create product');
                Route::get('product/export', 'ProductController@printProductExport')->name('product.export');
                Route::get('product/import', 'ProductController@uploadProduct')->name('product.upload-product')->middleware('permission:create product');
                Route::post('product/import', 'ProductController@productImport')->name('product.upload-product.import')->middleware('permission:create product');
                Route::post('product/import-price', 'ProductController@productPricesImport')->name('product.upload-product.import-price')->middleware('permission:create product');
                Route::post('product/import-update-price', 'ProductController@updatePricesImport')->name('product.upload-product.import-update-price')->middleware('permission:create product');
                Route::get('product/import/excel', 'ProductController@uploadExample')->name('product.upload-product.excel')->middleware('permission:create product');
                Route::get('product/import/excel-price', 'ProductController@uploadExamplePrice')->name('product.upload-product.excel-price')->middleware('permission:create product');
                Route::get('product/import/excel-update-price', 'ProductController@uploadExampleUpdatePrice')->name('product.upload-product.excel-update-price')->middleware('permission:create product');
                Route::get('product/{product}/print', 'ProductController@print')->name('product.print')->middleware('permission:list product');
                Route::get('product/{product}/edit', 'ProductController@edit')->name('product.edit')->middleware('permission:edit product');
                Route::patch('product/{product}', 'ProductController@update')->name('product.update')->middleware('permission:edit product');
                Route::get('product/{product}', 'ProductController@show')->name('product.show')->middleware('permission:list product');
                Route::delete('product/{product}', 'ProductController@destroy')->name('product.destroy')->middleware('permission:delete product');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\Shift',
            ],
            function () {
                Route::post('shift/select', 'ShiftController@select')->name('shift.select')->middleware('permission:list shift');
                Route::post('shift/batch-delete', 'ShiftController@batchDestroy')->name('shift.batch-destroy')->middleware('permission:delete shift');
                Route::post('shift/get', 'ShiftTableController@get')->name('shift.get')->middleware('permission:list shift');
                Route::get('shift', 'ShiftController@index')->name('shift.index')->middleware('permission:list shift');
                Route::post('shift', 'ShiftController@store')->name('shift.store')->middleware('permission:create shift');
                Route::get('shift/create', 'ShiftController@create')->name('shift.create')->middleware('permission:create shift');
                Route::get('shift/{shift}/print', 'ShiftController@print')->name('shift.print')->middleware('permission:list shift');
                Route::get('shift/{shift}/edit', 'ShiftController@edit')->name('shift.edit')->middleware('permission:edit shift');
                Route::patch('shift/{shift}', 'ShiftController@update')->name('shift.update')->middleware('permission:edit shift');
                Route::get('shift/{shift}', 'ShiftController@show')->name('shift.show')->middleware('permission:list shift');
                Route::delete('shift/{shift}', 'ShiftController@destroy')->name('shift.destroy')->middleware('permission:delete shift');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\Uom',
            ],
            function () {
                Route::post('uom/select', 'UomController@select')->name('uom.select')->middleware('permission:list uom');
                Route::post('uom/batch-delete', 'UomController@batchDestroy')->name('uom.batch-destroy')->middleware('permission:delete uom');
                Route::post('uom/get', 'UomTableController@get')->name('uom.get')->middleware('permission:list uom');
                Route::get('uom', 'UomController@index')->name('uom.index')->middleware('permission:list uom');
                Route::post('uom', 'UomController@store')->name('uom.store')->middleware('permission:create uom');
                Route::get('uom/create', 'UomController@create')->name('uom.create')->middleware('permission:create uom');
                Route::get('uom/{uom}/print', 'UomController@print')->name('uom.print')->middleware('permission:list uom');
                Route::get('uom/{uom}/edit', 'UomController@edit')->name('uom.edit')->middleware('permission:edit uom');
                Route::patch('uom/{uom}', 'UomController@update')->name('uom.update')->middleware('permission:edit uom');
                Route::get('uom/{uom}', 'UomController@show')->name('uom.show')->middleware('permission:list uom');
                Route::delete('uom/{uom}', 'UomController@destroy')->name('uom.destroy')->middleware('permission:delete uom');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\SubUom',
            ],
            function () {
                Route::post('sub-uom/select', 'SubUomController@select')->name('sub-uom.select')->middleware('permission:list sub-uom');
                Route::post('sub-uom/batch-delete', 'SubUomController@batchDestroy')->name('sub-uom.batch-destroy')->middleware('permission:delete sub-uom');
                Route::post('sub-uom/get', 'SubUomTableController@get')->name('sub-uom.get')->middleware('permission:list sub-uom');
                Route::get('sub-uom', 'SubUomController@index')->name('sub-uom.index')->middleware('permission:list sub-uom');
                Route::post('sub-uom', 'SubUomController@store')->name('sub-uom.store')->middleware('permission:create sub-uom');
                Route::get('sub-uom/create', 'SubUomController@create')->name('sub-uom.create')->middleware('permission:create sub-uom');
                Route::get('sub-uom/{subuom}/print', 'SubUomController@print')->name('sub-uom.print')->middleware('permission:list sub-uom');
                Route::get('sub-uom/{subuom}/edit', 'SubUomController@edit')->name('sub-uom.edit')->middleware('permission:edit sub-uom');
                Route::patch('sub-uom/{subuom}', 'SubUomController@update')->name('sub-uom.update')->middleware('permission:edit sub-uom');
                Route::get('sub-uom/{subuom}', 'SubUomController@show')->name('sub-uom.show')->middleware('permission:list sub-uom');
                Route::delete('sub-uom/{subuom}', 'SubUomController@destroy')->name('sub-uom.destroy')->middleware('permission:delete sub-uom');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\Vendor',
            ],
            function () {
                Route::post('vendor/select', 'VendorController@select')->name('vendor.select')->middleware('permission:list vendor');
                Route::post('vendor/batch-delete', 'VendorController@batchDestroy')->name('vendor.batch-destroy')->middleware('permission:delete vendor');
                Route::post('vendor/get', 'VendorTableController@get')->name('vendor.get')->middleware('permission:list vendor');
                Route::post('vendor/get-detail', 'VendorController@getDetail')->name('vendor.get-detail');
                Route::post('vendor/get-detail-debt', 'VendorController@getDetailDebt')->name('vendor.get-detail-debt');
                Route::get('vendor', 'VendorController@index')->name('vendor.index')->middleware('permission:list vendor');
                Route::post('vendor', 'VendorController@store')->name('vendor.store')->middleware('permission:create vendor');
                Route::get('vendor/create', 'VendorController@create')->name('vendor.create')->middleware('permission:create vendor');
                Route::get('vendor/{vendor}/print', 'VendorController@print')->name('vendor.print')->middleware('permission:list vendor');
                Route::get('vendor/{vendor}/edit', 'VendorController@edit')->name('vendor.edit')->middleware('permission:edit vendor');
                Route::patch('vendor/{vendor}', 'VendorController@update')->name('vendor.update')->middleware('permission:edit vendor');
                Route::get('vendor/{vendor}', 'VendorController@show')->name('vendor.show')->middleware('permission:list vendor');
                Route::delete('vendor/{vendor}', 'VendorController@destroy')->name('vendor.destroy')->middleware('permission:delete vendor');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\ExpenseType',
            ],
            function () {
                Route::post('expense-type/select', 'ExpenseTypeController@select')->name('expense-type.select')->middleware('permission:list expense-type');
                Route::post('expense-type/batch-delete', 'ExpenseTypeController@batchDestroy')->name('expense-type.batch-destroy')->middleware('permission:delete expense-type');
                Route::post('expense-type/get', 'ExpenseTypeTableController@get')->name('expense-type.get')->middleware('permission:list expense-type');
                Route::get('expense-type', 'ExpenseTypeController@index')->name('expense-type.index')->middleware('permission:list expense-type');
                Route::post('expense-type', 'ExpenseTypeController@store')->name('expense-type.store')->middleware('permission:create expense-type');
                Route::get('expense-type/create', 'ExpenseTypeController@create')->name('expense-type.create')->middleware('permission:create expense-type');
                Route::get('expense-type/{expensetype}/print', 'ExpenseTypeController@print')->name('expense-type.print')->middleware('permission:list expense-type');
                Route::get('expense-type/{expensetype}/edit', 'ExpenseTypeController@edit')->name('expense-type.edit')->middleware('permission:edit expense-type');
                Route::patch('expense-type/{expensetype}', 'ExpenseTypeController@update')->name('expense-type.update')->middleware('permission:edit expense-type');
                Route::get('expense-type/{expensetype}', 'ExpenseTypeController@show')->name('expense-type.show')->middleware('permission:list expense-type');
                Route::delete('expense-type/{expensetype}', 'ExpenseTypeController@destroy')->name('expense-type.destroy')->middleware('permission:delete expense-type');
            }
        );

        Route::group(
            [
                'namespace'  => 'Master\PaymentType',
            ],
            function () {
                Route::post('payment-type/select', 'PaymentTypeController@select')->name('payment-type.select')->middleware('permission:list payment-type');
                Route::post('payment-type/batch-delete', 'PaymentTypeController@batchDestroy')->name('payment-type.batch-destroy')->middleware('permission:delete payment-type');
                Route::post('payment-type/get', 'PaymentTypeTableController@get')->name('payment-type.get')->middleware('permission:list payment-type');
                Route::get('payment-type', 'PaymentTypeController@index')->name('payment-type.index')->middleware('permission:list payment-type');
                Route::post('payment-type', 'PaymentTypeController@store')->name('payment-type.store')->middleware('permission:create payment-type');
                Route::get('payment-type/create', 'PaymentTypeController@create')->name('payment-type.create')->middleware('permission:create payment-type');
                Route::get('payment-type/{paymenttype}/print', 'PaymentTypeController@print')->name('payment-type.print')->middleware('permission:list payment-type');
                Route::get('payment-type/{paymenttype}/edit', 'PaymentTypeController@edit')->name('payment-type.edit')->middleware('permission:edit payment-type');
                Route::patch('payment-type/{paymenttype}', 'PaymentTypeController@update')->name('payment-type.update')->middleware('permission:edit payment-type');
                Route::get('payment-type/{paymenttype}', 'PaymentTypeController@show')->name('payment-type.show')->middleware('permission:list payment-type');
                Route::delete('payment-type/{paymenttype}', 'PaymentTypeController@destroy')->name('payment-type.destroy')->middleware('permission:delete payment-type');
            }
        );
    }
);