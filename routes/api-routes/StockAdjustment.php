<?php

use App\Http\Controllers\admin\StockAdjustmentController;
use Illuminate\Support\Facades\Route;

Route::controller(StockAdjustmentController::class)->group(function () {
    Route::get('stock-adjustments/next-number', 'nextNumber')->name('stock-adjustments.next-number');
    Route::get('stock-adjustments/product-stock', 'productStockInfo')->name('stock-adjustments.product-stock');
    Route::get('stock-adjustments/list', 'list')->name('stock-adjustments.list');
    Route::get('stock-adjustments/{id}', 'show')->name('stock-adjustments.show');
    Route::post('stock-adjustments/store', 'store')->name('stock-adjustments.store');
    Route::post('stock-adjustments/{id}/update', 'update')->name('stock-adjustments.update');
    Route::put('stock-adjustments/{id}', 'update')->name('stock-adjustments.put-update');
    Route::delete('stock-adjustments/{id}', 'destroy')->name('stock-adjustments.destroy');
});
