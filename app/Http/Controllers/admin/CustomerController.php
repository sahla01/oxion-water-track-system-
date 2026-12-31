<?php

namespace App\Http\Controllers\admin;

use App\Exports\CustomerExport;
use App\Exports\TransactionExcelGenerate;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerCreditBalance;
use App\Models\Employee;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\User;
use App\Models\Wallet;
use App\Services\CustomerService;
use Exception;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;


class CustomerController extends Controller
{
    private CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }
    public function index()
    {
        return view('admin.pages.customer.index');
    }
    public function customerInfo($id)
    {
        $customer = Customer::findOrFail($id);

        return view('admin.pages.customer.customer-info', [
            'customer_id' => $id,
            'customer' => $customer,
        ]);
    }
    public function customerStore(Request $request)
    {
        if (empty($request->id)) {
            $this->validate($request, [
                'customer_name' => 'required',
                'phone_number'  => 'required',
                'customer_type' => 'required',
                'email'         => 'nullable|email',
                'vat_reg_no'    => 'nullable|regex:/^[0-9]+$/',
                'commercial_reg_no' => 'nullable|string|max:255',
                'logged_user_id' => 'required',
                // 'employee_id' => 'required',
            ]);
            return $this->customerService->customer_store($request);
        } else {
            $this->validate($request, [
                'customer_name' => 'required',
                'phone_number' => 'required|unique:customers,phone_number,' . $request->id . ',id',
                'customer_type' => 'required',
                'email'         => 'nullable|email',
                'vat_reg_no'    => 'nullable|regex:/^[0-9]+$/',
                'commercial_reg_no' => 'nullable|string|max:255',
                'logged_user_id' => 'required',
                // 'employee_id' => 'required',
            ]);
            return $this->customerService->customer_update($request);
        }
    }
    public function customerList(Request $request)
    {
        if ($request->platform == "api") {
            $platform = 'api';
        } else {
            $platform = 'web';
        }
        return $this->customerService->getAllCustomer($request, $platform);
    }

    public function outsideSalesmanList(Request $request)
    {
        if ($request->platform == "api") {
            $platform = 'api';
        } else {
            $platform = 'web';
        }
        return $this->customerService->outsideSalesmanList($request, $platform);
    }

    public function getOutsideSalesmanBalance(Request $request){
         return $this->customerService->getOutsideSalesmanBalance($request);
    }
    public function customerDelete(Request $request)
    {
        return $this->customerService->customerDelete($request);
    }
    public function assignProductStore(Request $request)
    {
        if (empty($request->id)) {
            $this->validate($request, [
                'product_id' => 'required',
                'special_price' => 'required',
            ]);
        } else {
            $this->validate($request, [
                'product_id' => 'required',
                'special_price' => 'required',
            ]);
        }
        return $this->customerService->assign_product($request);
    }
    public function assignProductList(Request $request)
    {
        return $this->customerService->assignProductList($request);
    }
    public function assignProductDelete(Request $request)
    {
        return $this->customerService->assignProductDelete($request->id);
    }
    public function getCustomerDetails(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required'
            ]);
            return $this->customerService->getCustomerDetails($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 200);
        }
    }
    public function customerDetailList(Request $request)
    {
        return $this->customerService->customerDetailList($request);
    }

    /**
     * Return customer (or outside salesman) profile, orders, and payments for Customer Credit Report modal.
     */
    public function customerCreditDetails(Request $request)
    {
        if (empty($request->id)) {
            return errorResponse(null, 'Customer ID is required.', 422, 422);
        }

        $recordType = (string) ($request->record_type ?? 'customer');

        if ($recordType === 'outside_salesman') {
            $user = User::find($request->id);
            if (!$user) {
                return errorResponse(null, 'Salesman not found.', 404, 404);
            }

            $employee = Employee::where('user_id', $user->id)->first();
            $ordersQuery = Order::where('order_type', 'Outside Sale')
                ->where('customer_id', $user->id);

            $orders = (clone $ordersQuery)
                ->orderByDesc('order_date')
                ->orderByDesc('id')
                ->limit(100)
                ->get()
                ->map(fn ($o) => [
                    'id' => $o->id,
                    'order_no' => $o->order_no,
                    'order_date' => $o->order_date ?: $o->created_at,
                    'total_amount' => (float) $o->total_amount,
                    'paid_amount' => (float) $o->paid_amount,
                    'balance_amount' => (float) $o->balance_amount,
                    'order_status' => $o->order_status,
                ]);

            $payments = OrderPayment::with(['order', 'user'])
                ->where('customer_id', $user->id)
                ->whereHas('order', fn ($q) => $q->where('order_type', 'Outside Sale'))
                ->where('payment_mode', '!=', 'credit')
                ->orderByDesc('payment_date')
                ->orderByDesc('id')
                ->limit(50)
                ->get()
                ->map(fn ($p) => [
                    'id' => $p->id,
                    'order_id' => $p->order_id,
                    'order_no' => $p->order?->order_no,
                    'payment_date' => $p->payment_date ?: $p->created_at,
                    'payment_mode' => $p->payment_mode,
                    'paid_amount' => (float) $p->paid_amount,
                ]);

            $summary = [
                'credit_balance' => (float) (clone $ordersQuery)->sum('balance_amount'),
                'total_sales' => (float) (clone $ordersQuery)->sum('total_amount'),
                'total_paid' => (float) (clone $ordersQuery)->sum('paid_amount'),
                'orders_count' => (clone $ordersQuery)->count(),
                'due_orders_count' => (clone $ordersQuery)->where('balance_amount', '>', 0)->count(),
            ];

            return successResponse([
                'profile' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'code' => $employee?->employee_code ?? ('UID-' . $user->id),
                    'phone' => $user->phone,
                    'email' => $user->email,
                    'address' => null,
                    'record_type' => 'outside_salesman',
                ],
                'summary' => $summary,
                'orders' => $orders,
                'payments' => $payments,
            ], 'Customer credit details retrieved successfully.', 0, 200);
        }

        $customer = Customer::find($request->id);
        if (!$customer) {
            return errorResponse(null, 'Customer not found.', 404, 404);
        }

        $ordersQuery = Order::where('customer_id', $customer->id)
            ->where(function ($q) {
                $q->where('order_type', '!=', 'Outside Sale')
                    ->orWhereNull('order_type');
            });

        $orders = (clone $ordersQuery)
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(100)
            ->get()
            ->map(fn ($o) => [
                'id' => $o->id,
                'order_no' => $o->order_no,
                'order_date' => $o->order_date ?: $o->created_at,
                'total_amount' => (float) $o->total_amount,
                'paid_amount' => (float) $o->paid_amount,
                'balance_amount' => (float) $o->balance_amount,
                'order_status' => $o->order_status,
            ]);

        $paymentsQuery = OrderPayment::where('customer_id', $customer->id)
            ->where(function ($q) {
                $q->whereNull('order_id')
                    ->orWhereHas('order', function ($oq) {
                        $oq->where('order_type', '!=', 'Outside Sale')
                            ->orWhereNull('order_type');
                    });
            })
            ->where(function ($q) {
                $q->where('payment_mode', '!=', 'credit')
                    ->orWhereNull('payment_mode');
            });

        $payments = (clone $paymentsQuery)
            ->with(['order', 'user'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn ($p) => [
                'id' => $p->id,
                'order_id' => $p->order_id,
                'order_no' => $p->order?->order_no,
                'payment_date' => $p->payment_date ?: $p->created_at,
                'payment_mode' => $p->payment_mode,
                'paid_amount' => (float) $p->paid_amount,
            ]);

        $summary = [
            'credit_balance' => (float) $customer->balance_amount,
            'total_sales' => (float) (clone $ordersQuery)->sum('total_amount'),
            'total_paid' => (float) (clone $paymentsQuery)->sum('paid_amount'),
            'orders_count' => (clone $ordersQuery)->count(),
            'due_orders_count' => (clone $ordersQuery)->where('balance_amount', '>', 0)->count(),
        ];

        return successResponse([
            'profile' => [
                'id' => $customer->id,
                'name' => $customer->customer_name,
                'code' => $customer->customer_code,
                'phone' => $customer->phone_number,
                'email' => $customer->email,
                'address' => trim(implode(', ', array_filter([$customer->address, $customer->city]))),
                'record_type' => 'customer',
            ],
            'summary' => $summary,
            'orders' => $orders,
            'payments' => $payments,
        ], 'Customer credit details retrieved successfully.', 0, 200);
    }


    public function payCreditBalance(Request $request)
    {
        try {
            $request->validate([
                'customer_id' => 'required',
                'user_id' => 'required',
                'amount' => 'required',
                'payment_mode' => 'required',
            ]);

            return $this->customerService->payCreditBalance($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }


    public function payCreditBalanceMultiplePayment(Request $request)
    {
        
        try {
            $request->validate([
                'customer_id' => 'required',
                'user_id' => 'required',
                'payment_modes' => 'required|array|min:1',
                'payment_modes.*.payment_mode' => 'required|string',
                'payment_modes.*.amount' => 'required|numeric|min:0.01',
                // 'collected_by'=>'required'
            ]);

            return $this->customerService->payCreditBalanceMultiplePayment($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function creditPaymentIndex()
    {
        return view('admin.pages.customer.credit_payment');
    }

    public function outsidecreditPaymentIndex(){
         return view('admin.pages.outside_salesman.credit_payment');
    }
    public function exportCustomerTransactionPDF($id)
    {
        return $this->customerService->generateCustomerTransactionPDF($id);
    }

    public function exportCustomerListPDF(Request $request)
    {
        return $this->customerService->generateCustomerListPDF($request);
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new CustomerExport($request),
            'customers.xlsx'
        );
    }

    public function payOutsideCreditBalanceMultiplePayment(Request $request)
    {
        try {
            $request->validate([
                'salesman_id' => 'required',
                'user_id' => 'required',
                'payment_modes' => 'required|array|min:1',
                'payment_modes.*.payment_mode' => 'required|string',
                'payment_modes.*.amount' => 'required|numeric|min:0.01',
            ]);

            return $this->customerService->payOutsideCreditBalanceMultiplePayment($request);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
}
