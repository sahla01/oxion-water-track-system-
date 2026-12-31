<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Services\PurchaseService;
use Exception;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    private PurchaseService $purchaseService;

    public function __construct(PurchaseService $PurchaseService)
    {
        $this->purchaseService = $PurchaseService;
    }
    public function index()
    {
        return view('admin.pages.purchase.index');
    }

    public function purchaseInfo($id)
    {
        $purchase = Purchase::with([
            'supplier',
            'purchaseItem',
            'purchaseItem.product',
            'purchasePayment'
        ])->findOrFail($id);


        return view('admin.pages.purchase.purchase-info', [
            'purchase_id' => $id,
            'purchase' => $purchase,
        ]);
    }
    public function purchaseStore(Request $request)
    {
        // dd($request);
        if (empty($request->id)) {
            $this->validate($request, [
                'supplier_id' => 'required|integer',
                'purchase_date' => 'required',
                'purchase_no' => 'required',
            ]);
            return $this->purchaseService->purchase_store($request);
        } else {
            $this->validate($request, [
                'supplier_id' => 'required|integer',
                'purchase_date' => 'required',
                'purchase_no' => 'required',
            ]);
            return $this->purchaseService->purchase_update($request);
        }
    }
    public function purchaseList(Request $request)
    {
        if ($request->platform == "api") {
            $platform = 'api';
        } else {
            $platform = 'web';
        }
        return $this->purchaseService->getAllPurchase($request, $platform);
    }

    /**
     * Return full details (supplier, items, payments) for a single purchase.
     */
    public function purchaseDetails(Request $request)
    {
        if (empty($request->purchase_id)) {
            return errorResponse(null, 'Purchase ID is required.', 422, 422);
        }

        $purchase = Purchase::with([
            'supplier',
            'purchaseItem.product',
            'purchasePayment.journalEntry.vouchers',
        ])->find($request->purchase_id);

        if (!$purchase) {
            return errorResponse(null, 'Purchase not found.', 404, 404);
        }

        $purchase->paid_amount = $purchase->purchasePayment
            ->where('payment_mode', '!=', 'credit')
            ->sum('amount_taken');

        $purchase->purchasePayment->each(function ($payment) {
            $payment->is_approval_waiting = $payment->isApprovalWaiting();
            $payment->makeHidden(['journalEntry']);
        });

        return successResponse($purchase, 'Purchase details retrieved successfully.', 0, 200);
    }
    public function supplierDelete(Request $request)
    {
        return $this->purchaseService->purchaseDelete($request->id);
    }

    public function generateNextPurchaseRefCode()
    {
        return $this->purchaseService->generateNextPurchaseRefCode();
    }
    public function purchaseCreditPayment(Request $request)
    {
        try {
            return $this->purchaseService->purchaseCreditPayment($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }
}
