<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\SalesReturn;
use App\Services\SalesReturnService;
use Illuminate\Http\Request;

class SalesReturnController extends Controller
{
    private SalesReturnService $salesReturnService;

    public function __construct(SalesReturnService $salesReturnService)
    {
        $this->salesReturnService = $salesReturnService;
    }

    public function index()
    {
        return view('admin.pages.sales_return.index');
    }

    public function salesReturnInfo($id)
    {
        $salesReturn = SalesReturn::with([
            'order',
            'customer',
            'returnItems',
            'returnItems.product',
            'returnPayments'
        ])->findOrFail($id);
        // dd($salesReturn);

        return view('admin.pages.sales_return.sales-return-info', [
            'sales_return_id' => $id,
            'salesReturn' => $salesReturn,
        ]);
    }
    public function createSalesReturn(Request $request)
    {
        return $this->salesReturnService->createSalesReturn($request);
    }

    public function approveSalesReturn(Request $request)
    {
        return $this->salesReturnService->approveSalesReturn($request);
    }

    public function rejectSalesReturn(Request $request)
    {
        return $this->salesReturnService->rejectSalesReturn($request);
    }

    public function getAllSalesReturns(Request $request)
    {
        $platform = $request->platform == "api" ? 'api' : 'web';
        return $this->salesReturnService->getAllSalesReturns($request, $platform);
    }

    public function getSalesReturnDetails(Request $request)
    {
        return $this->salesReturnService->getSalesReturnDetails($request->return_id);
    }

    public function getOrdersForReturn(Request $request)
    {
        $platform = $request->platform == "api" ? 'api' : 'web';
        return $this->salesReturnService->getOrdersForReturn($request, $platform);
    }
    public function getCustomerCreditBalance(Request $request)
    {
        return $this->salesReturnService->customerCreditBalance($request);
    }
}
