<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Services\SupplierService;
use Exception;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    private SupplierService $supplierService;

    public function __construct(SupplierService $SupplierService)
    {
        $this->supplierService = $SupplierService;
    }
    public function index()
    {
        return view('admin.pages.supplier.index');
    }
    public function supplierStore(Request $request)
    {

        if (empty($request->id)) {
            $this->validate($request, [
                'supplier_name' => 'required',
                'phone' => 'required|unique:suppliers,phone,NULL,id,deleted_at,NULL',
                'commercial_reg_no' => 'nullable|unique:suppliers,commercial_reg_no,NULL,id,deleted_at,NULL',
                'email' => 'nullable|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            ], [
                'email.regex' => 'Enter valid email address',
            ]);
            return $this->supplierService->supplier_store($request);
        } else {
            $this->validate($request, [
                'supplier_name' => 'required',
                'phone' => 'required|unique:suppliers,phone,' . $request->id . ',id,deleted_at,NULL',
                'commercial_reg_no' => 'nullable|unique:suppliers,commercial_reg_no,' . $request->id . ',id,deleted_at,NULL',
                'email' => 'nullable|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            ], [
                'email.regex' => 'Enter valid email address',
            ]);
            return $this->supplierService->supplier_update($request);
        }
    }
    public function supplierList(Request $request)
    {
        if ($request->platform == "api") {
            $platform = 'api';
        } else {
            $platform = 'web';
        }
        return $this->supplierService->getAllSupplier($request, $platform);
    }
    public function supplierDelete(Request $request)
    {
        return $this->supplierService->supplierDelete($request);
    }

    /**
     * Return supplier profile, purchases, and payments for the Supplier Credit Report modal.
     */
    public function supplierCreditDetails(Request $request)
    {
        if (empty($request->supplier_id)) {
            return errorResponse(null, 'Supplier ID is required.', 422, 422);
        }

        $supplier = \App\Models\Supplier::find($request->supplier_id);
        if (!$supplier) {
            return errorResponse(null, 'Supplier not found.', 404, 404);
        }

        $purchases = Purchase::with('purchasePayment')
            ->where('supplier_id', $supplier->id)
            ->orderByDesc('purchase_date')
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->map(function ($purchase) {
                $paid = $purchase->purchasePayment
                    ->where('payment_mode', '!=', 'credit')
                    ->sum('amount_taken');
                return [
                    'id' => $purchase->id,
                    'purchase_no' => $purchase->purchase_no,
                    'invoice_number' => $purchase->invoice_number,
                    'purchase_date' => $purchase->purchase_date,
                    'total' => (float) $purchase->total,
                    'paid_amount' => (float) $paid,
                    'balance_amount' => (float) $purchase->balance_amount,
                    'payment_status' => $purchase->payment_status,
                ];
            });

        $paymentsQuery = PurchasePayment::where('supplier_id', $supplier->id)
            ->where(function ($q) {
                $q->where('payment_mode', '!=', 'credit')
                    ->orWhereNull('payment_mode');
            });

        $payments = (clone $paymentsQuery)
            ->with(['purchase', 'journalEntry.vouchers'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'purchase_id' => $payment->purchase_id,
                    'purchase_no' => $payment->purchase?->purchase_no,
                    'payment_date' => $payment->payment_date,
                    'payment_mode' => $payment->payment_mode,
                    'amount_taken' => (float) $payment->amount_taken,
                    'description' => $payment->description,
                    'is_approval_waiting' => $payment->isApprovalWaiting(),
                ];
            });

        $allPurchasesQuery = Purchase::where('supplier_id', $supplier->id);
        $summary = [
            'purchases_count' => (clone $allPurchasesQuery)->count(),
            'due_purchases_count' => (clone $allPurchasesQuery)->where('balance_amount', '>', 0)->count(),
            'total_purchased' => (float) (clone $allPurchasesQuery)->sum('total'),
            'total_paid' => (float) (clone $paymentsQuery)->sum('amount_taken'),
        ];

        return successResponse([
            'supplier' => $supplier,
            'purchases' => $purchases,
            'payments' => $payments,
            'summary' => $summary,
        ], 'Supplier credit details retrieved successfully.', 0, 200);
    }
}
