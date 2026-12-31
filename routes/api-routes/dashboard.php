<?php

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\SalesManController;
use Illuminate\Support\Facades\Route;

Route::controller(DashboardController::class)->group(function () {
    Route::get('get-dashboard-data', 'getDashboardData');

    Route::post('get-home-page-data', 'getHomePageData');

    Route::post('get-stock-data', 'getStockData');
    Route::post('get-performace-report', 'getPerformanceReport');
    Route::post('get-employees', 'getEmployees');
    Route::post('get-Cash-Bank-Expense-Transactions', 'getCashBankExpenseTransactions');



    // Route::post('get-expense-data', 'getExpenseData');

    // api/sales-man-list
    Route::get('sales-man-list-main', 'getSalesManList')->name('sales-man.list');
    Route::get('godown-stock-list', 'getGodownStockList')->name('godown-stock.list');
    Route::get('vehicle-stock-list', 'getVehicleStockList')->name('vehicle-stock.list');
    Route::get('employee-commission-list', 'employeeCommissionList')->name('employee-commission.list');
    Route::get('bank-accounts-list', 'getBankAccountsList')->name('bank-accounts-list');
    Route::post('sales-report-list', 'sales_report_list')->name('sales-report.list');
    Route::post('purchase-report-list', 'purchase_report_list')->name('purchase-report.list');
    Route::post('liability-accounts-list', 'liability_account_list')->name('liability-accounts.list');
    Route::post('customer-credit-report-list', 'customer_credit_report_list')->name('customer-credit-report.list');
    Route::post('expense-accounts-list', 'expense_account_list')->name('expense-accounts.list');
    Route::post('performance-data', 'getPerformanceReport')->name('performance-data');
    Route::post('customer-credit-orders-report', 'credit_order_report_list')->name('customer-credit-orders-report');
});
