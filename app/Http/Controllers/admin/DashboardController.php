<?php

namespace App\Http\Controllers\admin;

use App\Helpers\ReportHelper;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Customer;
// use App\Models\WalletHistory;
use App\Models\Order;
use App\Models\User;
use App\Models\VehicleLoadStock;
use App\Services\CustomerService;
use App\Services\DashboardService;
use App\Services\PurchaseReturnService;
use App\Services\ReportService;
use App\Services\SalesReturnService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

class DashboardController extends Controller
{
    private ReportService $reportService;
    private DashboardService $dashboardService;
    private SalesReturnService $salesReturnService;
    private PurchaseReturnService $purchaseReturnService;
    private CustomerService $customerService;



    public function __construct(DashboardService $dashboardService, ReportService $reportService, SalesReturnService $salesReturnService, PurchaseReturnService $purchaseReturnService, CustomerService $customerService)
    {
        $this->reportService = $reportService;
        $this->dashboardService = $dashboardService;
        $this->salesReturnService = $salesReturnService;
        $this->purchaseReturnService = $purchaseReturnService;
        $this->customerService = $customerService;
    }
    public function index()
    {
        return view('admin.pages.dashboard');
    }
    public function purchaseIndex()
    {
        return view('admin.pages.purchase');
    }
    public function sales_head_index()
    {
        return view('admin.pages.sales-head-dashboard');
    }
    public function accountant_index()
    {
        return view('admin.pages.accountant-dashboard');
    }

    public function getDashboardData(Request $request)
    {
        try {
            return $this->dashboardService->getDashboardData($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function getSalesManList(Request $request)
    {
        try {
            return $this->dashboardService->getSalesManList($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getGodownStockList(Request $request)
    {
        try {
            return $this->dashboardService->getGodownStockList($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getVehicleStockList(Request $request)
    {
        try {
            return $this->dashboardService->getVehicleStockList($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function employeeCommissionList(Request $request)
    {
        try {
            return $this->dashboardService->getEmployeeCommission($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }


    public function getHomePageData(Request $request)
    {
        try {
            return $this->dashboardService->getHomePageData($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getStockData(Request $request)
    {
        try {
            return $this->dashboardService->getStockData($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function getPerformanceReport()
    {
        try {
            return $this->dashboardService->getPerformanceReport();
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getFirstSectionData(Request $request)
    {
        try {
            return $this->dashboardService->getFirstSectionData($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getMonthlyData(Request $request)
    {
        try {
            return $this->dashboardService->getMonthlyData($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function getDailyData(Request $request)
    {
        try {
            return $this->dashboardService->getDailyData($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function getExpenseData(Request $request)
    {
        try {
            return $this->dashboardService->getExpenseData($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getPurchaseData(Request $request)
    {
        return $this->dashboardService->getPurchaseData($request);
    }

    public function getPendingExpenses(Request $request)
    {
        try {
            return $this->dashboardService->getPendingExpenses($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function  getBankAccountsList()
    {
        try {
            return $this->dashboardService->getBankAccountsList();
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function liability_account_list()
    {
        try {
            return $this->dashboardService->getLiabilityAccountsList();
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function expense_account_list()
    {
        try {
            return $this->dashboardService->getExpenseAccountsList();
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function sales_report_list(Request $request)
    {
        return $this->reportService->salesReportList($request);
    }
    public function purchase_report_list(Request $request)
    {
        return $this->reportService->purchaseReportList($request);
    }
    public function  getGeneralLedger(Request $request)
    {
        try {
            $generalLedger = ReportHelper::getGeneralLedger(
                $request->account_id,
                $request->start_date,
                $request->end_date,
                $request->financialYear_id
            );
            return $generalLedger;
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }



    public function getSalesDataList(Request $request)
    {
        return $this->reportService->salesReportList($request);
    }
    public function getPurchaseDataList(Request $request)
    {
        return $this->reportService->purchaseReportList($request);
    }
    public function getAllSalesReturns(Request $request)
    {

        return $this->salesReturnService->getAllSalesReturns($request);
    }

    public function getAllPurchaseReturns(Request $request)
    {

        return $this->purchaseReturnService->getAllPurchaseReturns($request);
    }
    public function customerList(Request $request)
    {

        return $this->customerService->getAllCustomer($request);
    }
    public function customer_credit_report_list(Request $request)
    {
        return $this->reportService->customerCreditReportList($request);
    }


    public function getEmployees()
    {
        return $this->dashboardService->getEmployees();
    }

    public function getCashBankExpenseTransactions(Request $request)
    {
        try {
            return $this->dashboardService->getCashBankExpenseTransactions($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function credit_order_report_list(Request $request)
    {
        return $this->dashboardService->creditOrderReportList($request);
    }

}
