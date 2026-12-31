<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\CustomerCreditBalance;
use App\Models\CustomerCreditHistory;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\Products;
use App\Models\SalesReturn;
use App\Models\SalesReturnPayment;
use App\Models\User;
use App\Models\VehicleLoadStock;
// use App\Models\Wallet;
// use App\Models\WalletHistory;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Auth;
use App\Models\Account;
use App\Models\AccountType;
use App\Models\Employee;
use App\Models\FinancialYear;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnPayment;
use App\Models\Voucher;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Normalize payment mode names
     * "TRANSFER SAB" and "BANK TRANSFER SAB" are treated as the same
     * "TRANSFER ALRAJHI" and "BANK TRANSFER ALRAJHI" are treated as the same
     */
    protected function normalizePaymentMode($mode)
    {
        $mode = strtolower(trim($mode ?? ''));

        if ($mode === 'alrajhi') {
            return 'transfer alrajhi';
        }

        if ($mode === 'sab') {
            return 'transfer sab';
        }

        if ($mode === 'bank transfer sab') {
            return 'transfer sab';
        }

        if ($mode === 'bank transfer alrajhi') {
            return 'transfer alrajhi';
        }

        return $mode;
    }

    // public function getDashboardData($request)
    // {
    //     try {

    //         $response = [

    //             'processedCountData' => $this->getDailyData($request),
    //             'monthlyPaymentSales' => $this->getMonthlyPaymentSales(),
    //             'monthlySalesData' => $this->getMonthlySalesData(),
    //             'weeklySalesData' => $this->getWeeklySalesData(),
    //             'yearlySalesData' => $this->getYearlySalesData(),

    //         ];

    //         return successResponse($response, 'Dashboard data retrieved successfully', 0);
    //     } catch (Exception $e) {
    //         return errorResponse(null, $e->getMessage(), 100);
    //     }
    // }

    public function getDashboardData($request)
    {
        try {

            $response = [

                'processedCountData' => $this->getProcessedCountData($request),
                'monthlyPaymentSales' => $this->getMonthlyPaymentSales(),
                'monthlySalesData' => $this->getMonthlySalesData(),
                'weeklySalesData' => $this->getWeeklySalesData(),
                'yearlySalesData' => $this->getYearlySalesData(),

            ];

            return successResponse($response, 'Dashboard data retrieved successfully', 0);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function getProcessedCountData($request)
    {

        $selectedDate = $request->input(
            'date_filter',
            Carbon::today()->toDateString()
        );

        $date = Carbon::parse($selectedDate)->toDateString();
        $filterDate = Carbon::parse($selectedDate);
        $currentMonthSales = Order::where('order_status', '!=', 'draft')
            ->whereMonth('delivered_date', $filterDate->month)
            ->whereYear('delivered_date', $filterDate->year)
            ->where('is_outside', 0)
            ->sum('total_amount');

        $currentMonthSalesReturn = SalesReturn::where('return_status', 'approved')
            ->whereMonth('return_date', $filterDate->month)
            ->whereYear('return_date', $filterDate->year)
            ->sum('total_amount');

        $currentMonthSales = $currentMonthSales - $currentMonthSalesReturn;

        $currentMonthCustomers = Customer::whereMonth('registration_date', Carbon::now()->month)
            ->whereYear('registration_date', Carbon::now()->year)->where('is_outside', 0)->count();


        $todayOrdersCount = Order::where('order_status', 'delivered')
            ->where('is_outside', 0)
            // ->whereDate('delivered_date', Carbon::today())
            ->whereDate('delivered_date', $date)
            ->count();


        $newCustomers = Customer::
            // whereDate('registration_date', Carbon::today())
            whereDate('registration_date', $date)
            ->where('is_outside', 0)->count();



        $todayPaymentsRaw = OrderPayment::with('order')
            ->whereHas('order', function ($q) use ($date) {
                $q->whereDate('delivered_date', $date)
                    ->where('is_outside', 0);
            })
            ->whereNotNull('payment_mode')
            ->where('payment_mode', '!=', 'credit')
            ->where('type', 'order')
            ->selectRaw('LOWER(TRIM(payment_mode)) as payment_mode, SUM(paid_amount) as total')
            ->groupBy('payment_mode')
            ->get();
        // Normalize payment modes and merge duplicates
        $todayPayments = collect();
        foreach ($todayPaymentsRaw as $item) {
            $normalizedMode = $this->normalizePaymentMode($item->payment_mode);
            if ($todayPayments->has($normalizedMode)) {
                $existing = $todayPayments->get($normalizedMode);
                $existing->total += $item->total;
            } else {
                $item->payment_mode = $normalizedMode;
                $todayPayments->put($normalizedMode, $item);
            }
        }

        $cashItem = $todayPayments->get('cash');
        $cardItem = $todayPayments->get('card');
        $onlineItem = $todayPayments->get('online');
        $bankTransferAlrajhiItem = $todayPayments->get('transfer alrajhi') ?? $todayPayments->get('bank transfer alrajhi');
        $bankTransferSabItem = $todayPayments->get('transfer sab') ?? $todayPayments->get('bank transfer sab');
        $posAlrajhisItem = $todayPayments->get('pos alrajhi');
        $posSabItem = $todayPayments->get('pos sab');

        $todayCashSales = $cashItem ? (float)($cashItem->total ?? 0) : 0;

        $todayBankTransferAlrajhi = $bankTransferAlrajhiItem ? (float)($bankTransferAlrajhiItem->total ?? 0) : 0;
        $todayBankTransferSab = $bankTransferSabItem ? (float)($bankTransferSabItem->total ?? 0) : 0;
        $todayPosAlrajhis = $posAlrajhisItem ? (float)($posAlrajhisItem->total ?? 0) : 0;
        $todayPosSab = $posSabItem ? (float)($posSabItem->total ?? 0) : 0;




        $todayOrderSales = Order::where('order_status', '!=', 'draft')
            ->whereDate('delivered_date', $date)
            ->where('is_outside', 0)
            ->selectRaw('SUM(total_amount) as total_amount, SUM(paid_amount) as paid_amount')
            ->first();


        $todayTotalSales = Order::where('order_status', '!=', 'draft')
            ->whereDate('delivered_date', $date)
            ->where('is_outside', 0)
            ->sum('total_amount');

        $todayTotalSalesReturn = SalesReturn::where('return_status', 'approved')
            ->whereDate('return_date', $date)
            ->sum('total_amount');


        $todayNetSales = $todayTotalSales - $todayTotalSalesReturn;

        $todaySalesReturnPaymentsRaw = SalesReturnPayment::whereNotNull('sales_return_id')
            ->whereDate('refund_date', $date)
            ->selectRaw('LOWER(TRIM(refund_mode)) as refund_mode, SUM(refund_amount) as total')
            ->groupBy('refund_mode')
            ->get();

        $todaySalesReturnPayments = collect();
        foreach ($todaySalesReturnPaymentsRaw as $item) {
            $normalizedMode = $this->normalizePaymentMode($item->refund_mode);
            if ($todaySalesReturnPayments->has($normalizedMode)) {
                $existing = $todaySalesReturnPayments->get($normalizedMode);
                $existing->total += $item->total;
            } else {
                $item->refund_mode = $normalizedMode;
                $todaySalesReturnPayments->put($normalizedMode, $item);
            }
        }
        $todayCreditSales = (float)(($todayOrderSales->total_amount ?? 0) - ($todayOrderSales->paid_amount ?? 0) - ($todayTotalSalesReturn ?? 0));
        $cashReturnItem = $todaySalesReturnPayments->get('cash');
        $bankTransferAlrajhiReturnItem = $todaySalesReturnPayments->get('transfer alrajhi') ?? $todaySalesReturnPayments->get('bank transfer alrajhi');
        $bankTransferSabReturnItem = $todaySalesReturnPayments->get('transfer sab') ?? $todaySalesReturnPayments->get('bank transfer sab');
        $posAlrajhiReturnItem = $todaySalesReturnPayments->get('pos alrajhi');
        $posSabReturnItem = $todaySalesReturnPayments->get('pos sab');
        $orderBalanceReturnItem = $todaySalesReturnPayments->get('order_balance');
        $onlineReturnItem = $todaySalesReturnPayments->get('online');
        $creditReturnItem = $todaySalesReturnPayments->get('credit');

        $todayCashSalesReturn = $cashReturnItem ? (float)($cashReturnItem->total ?? 0) : 0;
        $todayBankAlrajhiSalesReturn = ($bankTransferAlrajhiReturnItem ? (float)($bankTransferAlrajhiReturnItem->total ?? 0) : 0)
            + ($posAlrajhiReturnItem ? (float)($posAlrajhiReturnItem->total ?? 0) : 0);
        $todayBankSabSalesReturn = ($bankTransferSabReturnItem ? (float)($bankTransferSabReturnItem->total ?? 0) : 0)
            + ($posSabReturnItem ? (float)($posSabReturnItem->total ?? 0) : 0);

        $todayCreditSalesReturn = $creditReturnItem ? (float)($creditReturnItem->total ?? 0) : 0;
        // Net sales after sales return deduction

        $todayCashSales = $todayCashSales - $todayCashSalesReturn;

        $todayBankAlrajhi = ($todayBankTransferAlrajhi + $todayPosAlrajhis)
            - $todayBankAlrajhiSalesReturn;

        $todayBankSab = ($todayBankTransferSab + $todayPosSab)
            - $todayBankSabSalesReturn;

        $todayCreditSales = $todayCreditSales - $todayCreditSalesReturn;

        $todaySales = [
            'todayTotalSales' => $todayNetSales,
            'todayCashSales' => $todayCashSales,
            'todayBankAlrajhi' => $todayBankAlrajhi,
            'todayBankSab' => $todayBankSab,
            'todayBankTransferAlrajhi' => $todayBankTransferAlrajhi,
            'todayBankTransferSab' => $todayBankTransferSab,
            'todayPosAlrajhis' => $todayPosAlrajhis,
            'todayPosSab' => $todayPosSab,
            'todayCreditSales' => $todayCreditSales,
            'todaySalesReturn' => $todayTotalSalesReturn,
        ];

        $todaySalesReturnData = [
            'todayTotalSalesReturn' => $todayTotalSalesReturn,
            'todayCashSalesReturn' => $todayCashSalesReturn,
            'todayBankAlrajhiSalesReturn' => $todayBankAlrajhiSalesReturn,
            'todayBankSabSalesReturn' => $todayBankSabSalesReturn,

            'todayCreditSalesReturn' => $todayCreditSalesReturn,
        ];

        return  [
            'currentMonthSales' => $currentMonthSales,
            'currentMonthCustomers' => $currentMonthCustomers,
            'todayOrdersCount' => $todayOrdersCount,
            'todaySales' => $todaySales,
            'todaySalesReturnData' => $todaySalesReturnData,
            'newCustomers' => $newCustomers,

        ];
    }


    public function getSalesManList()
    {
        try {
            $sales_man = User::with([
                'todayOpenedVehicleLoadStocks.vehicleLoadStockItems',
                'todaySalesManSales'
            ])
                ->whereIn('user_type', ['sales_man', 'salesman'])
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->get();

            $sales_man->map(function ($salesman) {
                // Total vehicle quantity
                $salesman->total_vehicle_quantity = $salesman->todayOpenedVehicleLoadStocks?->vehicleLoadStockItems?->sum('total_qty') ?? 0;

                // Total available quantity
                $salesman->total_available_quantity = $salesman->todayOpenedVehicleLoadStocks?->vehicleLoadStockItems?->sum('available_qty') ?? 0;

                $salesman->total_sold_quantity = $salesman->total_vehicle_quantity - $salesman->total_available_quantity;
                //  Total sales amount (float)
                $salesman->today_sales_amount = $salesman->todaySalesManSales?->sum(function ($order) {
                    return (float) $order->total_amount;
                }) ?? 0;



                return $salesman;
            });

            return successResponse($sales_man, 'Sales Man List', 0, 200);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }

    public function getGodownStockList($request)
    {

        try {
            $products = Products::where('status', 1)
                ->when($request->product_name, function ($query, $productName) {
                    $query->where('product_name', 'LIKE', '%' . $productName . '%');
                })
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'product_name' => $product->product_name,
                        'uom' => $product->product_uom,
                        'unit_price' => (float) $product->unit_price,
                        'selling_price' => (float) $product->selling_price,
                        'total_stock' => (int) $product->total_stock,
                    ];
                });

            return successResponse($products, 'Godown Stock List', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }

    public function getVehicleStockList($request)
    {
        try {
            $sales_man = User::with([
                'todayOpenedVehicleLoadStocks.vehicle',
                'todayOpenedVehicleLoadStocks.vehicleLoadStockItems.product',
                'todaySalesManSales'
            ])
                ->whereIn('user_type', ['sales_man', 'salesman', 'outside_salesman'])
                ->where('status', 1);

            if (isset($request->user_id)) {
                $sales_man = $sales_man->where('id', $request->user_id);
            }
            $sales_man = $sales_man->orderBy('created_at', 'desc')
                ->get();

            $sales_man->map(function ($salesman) {
                // Total vehicle quantity
                $salesman->total_vehicle_quantity = $salesman->todayOpenedVehicleLoadStocks?->vehicleLoadStockItems?->sum('total_qty') ?? 0;

                // Total available quantity
                $salesman->total_available_quantity = $salesman->todayOpenedVehicleLoadStocks?->vehicleLoadStockItems?->sum('available_qty') ?? 0;

                //  Total sales amount (float)
                $salesman->today_sales_amount = $salesman->todaySalesManSales?->sum(function ($order) {
                    return (float) $order->total_amount;
                }) ?? 0;



                return $salesman;
            });

            return successResponse($sales_man, 'Vehicle Stock List', 0, 200);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }

    public function getPurchaseData($request)
    {

        $selectedDate = $request->input(
            'date_filter',
            Carbon::today()->toDateString()
        );

        $date = Carbon::parse($selectedDate)->toDateString();
        $filterDate = Carbon::parse($selectedDate);
        $currentMonthPurchases = Purchase::whereMonth('purchase_date', $filterDate->month)
            ->whereYear('purchase_date', $filterDate->year)

            ->sum('total');

        $currentMonthPurchaseReturn = PurchaseReturn::where('return_status', 'approved')
            ->whereMonth('return_date', $filterDate->month)
            ->whereYear('return_date', $filterDate->year)
            ->sum('total');

        $currentMonthPurchases = $currentMonthPurchases - $currentMonthPurchaseReturn;


        $todayPurchaseCount = Purchase::whereDate('purchase_date', $date)
            ->count();


        $todayPaymentsRaw = PurchasePayment::with('purchase')
            ->whereHas('purchase', function ($q) use ($date) {
                $q->whereDate('purchase_date', $date);
            })
            ->whereNotNull('payment_mode')
            ->where('payment_mode', '!=', 'credit')

            ->selectRaw('LOWER(TRIM(payment_mode)) as payment_mode, SUM(amount_taken) as total')
            ->groupBy('payment_mode')
            ->get();
        // Normalize payment modes and merge duplicates
        $todayPayments = collect();
        foreach ($todayPaymentsRaw as $item) {
            $normalizedMode = $this->normalizePaymentMode($item->payment_mode);
            if ($todayPayments->has($normalizedMode)) {
                $existing = $todayPayments->get($normalizedMode);
                $existing->total += $item->total;
            } else {
                $item->payment_mode = $normalizedMode;
                $todayPayments->put($normalizedMode, $item);
            }
        }

        $cashItem = $todayPayments->get('cash');

        $bankTransferAlrajhiItem = $todayPayments->get('transfer alrajhi') ?? $todayPayments->get('bank transfer alrajhi');
        $bankTransferSabItem = $todayPayments->get('transfer sab') ?? $todayPayments->get('bank transfer sab');
        $posAlrajhisItem = $todayPayments->get('pos alrajhi');
        $posSabItem = $todayPayments->get('pos sab');

        $todayCashPurchase = $cashItem ? (float)($cashItem->total ?? 0) : 0;

        $todayBankTransferAlrajhi = $bankTransferAlrajhiItem ? (float)($bankTransferAlrajhiItem->total ?? 0) : 0;
        $todayBankTransferSab = $bankTransferSabItem ? (float)($bankTransferSabItem->total ?? 0) : 0;
        $todayPosAlrajhis = $posAlrajhisItem ? (float)($posAlrajhisItem->total ?? 0) : 0;
        $todayPosSab = $posSabItem ? (float)($posSabItem->total ?? 0) : 0;




        $todayPurchases = Purchase::whereDate('purchase_date', $date)
            ->selectRaw('SUM(total) as total_amount, SUM(payment_total) as paid_amount')
            ->first();


        $todayTotalPurchases = Purchase::whereDate('purchase_date', $date)

            ->sum('total');

        $todayTotalPurchaseReturn = PurchaseReturn::where('return_status', 'approved')
            ->whereDate('return_date', $date)
            ->sum('total_amount');



        $todayCreditPurchase = (float)(($todayPurchases->total ?? 0) - ($todayPurchases->payment_total ?? 0));




        $todayBankAlrajhi = ($todayBankTransferAlrajhi + $todayPosAlrajhis);

        $todayBankSab = ($todayBankTransferSab + $todayPosSab);
        $todayCreditPurchase = $todayCreditPurchase;

        $todayPurchases = [
            'todayTotalPurchases' => $todayTotalPurchases,
            'todayCashPurchase' => $todayCashPurchase,
            'todayBankAlrajhi' => $todayBankAlrajhi,
            'todayBankSab' => $todayBankSab,
            'todayBankTransferAlrajhi' => $todayBankTransferAlrajhi,
            'todayBankTransferSab' => $todayBankTransferSab,
            'todayPosAlrajhis' => $todayPosAlrajhis,
            'todayPosSab' => $todayPosSab,
            'todayCreditPurchase' => $todayCreditPurchase,
            'todayTotalPurchaseReturn' => $todayTotalPurchaseReturn,
        ];

        $todaySalesReturnData = [
            'todayTotalPurchaseReturn' => $todayTotalPurchaseReturn,

        ];

        return  [
            'currentMonthPurchases' => $currentMonthPurchases,
            // 'currentMonthCustomers' => $currentMonthCustomers,
            'todayPurchaseCount' => $todayPurchaseCount,
            'todayPurchases' => $todayPurchases,
            'todaySalesReturnData' => $todaySalesReturnData,
            'monthlyPurchaseData' => $this->getMonthlyPurchaseData(),
            'weeklyPurchaseData' => $this->getWeeklyPurchaseData(),
            'yearlyPurchaseData' => $this->getYearlyPurchaseData(),
            'monthlyPaymentPurchase' => $this->getMonthlyPaymentPurchase(),
            // 'newCustomers' => $newCustomers,

        ];
    }




    public function getExpenseData($request)
    {
        try {


            $selectedDate = $request->input(
                'date_filter',
                Carbon::today()->toDateString()
            );

            $date = Carbon::parse($selectedDate)->toDateString();

            // $todayTotalExpenses = Voucher::where('voucher_type', 'payment')
            //     ->where('voucher_status', 'approved')
            //     ->whereDate('voucher_date', $date)
            //     ->whereHas('entries.account', function ($q) {
            //         $q->where('code', '!=', '10000');
            //     })
            //     ->with('entries')
            //     ->get()
            //     ->sum(function ($voucher) {
            //         return $voucher->entries->sum('credit');
            //     });
           $todayTotalExpenses = Voucher::where('voucher_type', 'payment')
                ->where('voucher_status', 'approved')
                ->whereDate('voucher_date', $date)
                ->whereDoesntHave('entries.account', function ($q) {
                    $q->where('reference_type', 'supplier');
                })
                ->with(['entries' => function ($q) {
                    $q->whereHas('account', function ($accountQuery) {
                        $accountQuery->where('code', '!=', '10000');
                    });
                }])
                ->get()
                ->sum(function ($voucher) {
                    return $voucher->entries->sum('credit');
                });

           $todayCashExpense = Voucher::where('voucher_type', 'payment')
                ->where('voucher_status', 'approved')
                ->whereDate('voucher_date', $date)
                ->whereHas('entries.account', function ($q) {
                    $q->where('name', 'Cash');
                })
                ->whereDoesntHave('entries.account', function ($q) {
                    $q->where('reference_type', 'supplier');
                })
                ->with(['entries' => function ($q) {
                    $q->whereHas('account', function ($accountQuery) {
                        $accountQuery->where('code', '!=', '10000');
                    });
                }])
                ->get()
                ->sum(function ($voucher) {
                    return $voucher->entries->sum('credit');
                });

            $todayBankAlrajhi = Voucher::where('voucher_type', 'payment')
              ->where('voucher_status', 'approved')
              ->whereDate('voucher_date', $date)
              ->whereHas('entries.account', function ($q) {
                  $q->where('name', 'ALRAJHI');
              })
              ->whereDoesntHave('entries.account', function ($q) {
                  $q->where('reference_type', 'supplier');
              })
              ->with(['entries' => function ($q) {
                  $q->whereHas('account', function ($accountQuery) {
                      $accountQuery->where('code', '!=', '10000');
                  });
              }])
              ->get()
              ->sum(function ($voucher) {
                  return $voucher->entries->sum('credit');
              });
            $todayBankSab = Voucher::where('voucher_type', 'payment')
                ->where('voucher_status', 'approved')
                ->whereDate('voucher_date', $date)
                ->whereDoesntHave('entries.account', function ($q) {
                    $q->where('reference_type', 'supplier');
                })
                ->whereHas('entries.account', function ($q) {
                    $q->where('name', 'SAB');
                })
                ->with(['entries' => function ($q) {
                    $q->whereHas('account', function ($accountQuery) {
                        $accountQuery->where('code', '!=', '10000');
                    });
                }])
                ->get()
                ->sum(function ($voucher) {
                    return $voucher->entries->sum('credit');
                });

            // Group expenses by created_at
            $allExpenses = Voucher::query()
                ->where('voucher_type', 'payment')
                ->with(['entries.account.accountType'])
                ->orderBy('created_at', 'desc')
                ->get()
                ->groupBy(function ($voucher) {
                    return $voucher->created_at->format('Y-m-d H:i:s');
                })
                ->map(function ($group, $createdAt) {
                    return [
                        'created_at' => $createdAt,
                        'total_amount' => $group->sum('amount'),
                        'total_vouchers' => $group->count(),
                        'vouchers' => $group->values(),
                    ];
                })
                ->take(3)
                ->values();

            $todayExpense = [
                'todayTotalExpenses' => $todayTotalExpenses,
                'todayCashExpense' => $todayCashExpense,
                'todayBankAlrajhi' => $todayBankAlrajhi,
                // 'todayBankSab' => $todayBankSab,
                'todayBankTransferSab' => $todayBankSab,
                'pendingExpenses' => $allExpenses,
            ];

            return successResponse([

                'todayExpense' => $todayExpense,
            ], 'Expenses retrieved successfully', 0);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }


    public function getMonthlyPaymentSales()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Get all monthly payments grouped by payment mode
        $monthlyPaymentsRaw = OrderPayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->whereHas('order', function ($q) {
                $q->where('is_outside', 0)
                    ->where('order_status', Order::ORDER_STATUS_DELIVERED);
            })
            ->whereNotNull('payment_mode')
            ->where('payment_mode', '!=', 'credit')
            ->where('type', 'order')
            ->selectRaw('LOWER(TRIM(payment_mode)) as payment_mode, SUM(paid_amount) as total')
            ->groupBy('payment_mode')
            ->get();

        // Normalize payment modes and merge duplicates
        $monthlyPayments = collect();
        foreach ($monthlyPaymentsRaw as $item) {
            $normalizedMode = $this->normalizePaymentMode($item->payment_mode);
            if ($monthlyPayments->has($normalizedMode)) {
                $existing = $monthlyPayments->get($normalizedMode);
                $existing->total += $item->total;
            } else {
                $item->payment_mode = $normalizedMode;
                $monthlyPayments->put($normalizedMode, $item);
            }
        }

        $monthlyCashItem = $monthlyPayments->get('cash');
        $monthlyCardItem = $monthlyPayments->get('card');
        $monthlyOnlineItem = $monthlyPayments->get('online');
        $monthlyBankTransferAlrajhiItem = $monthlyPayments->get('transfer alrajhi') ?? $monthlyPayments->get('bank transfer alrajhi');
        $monthlyBankTransferSabItem = $monthlyPayments->get('transfer sab') ?? $monthlyPayments->get('bank transfer sab');
        $monthlyPosAlrajhisItem = $monthlyPayments->get('pos alrajhi');
        $monthlyPosSabItem = $monthlyPayments->get('pos sab');

        $monthlyCashSales = $monthlyCashItem ? (float)($monthlyCashItem->total ?? 0) : 0;
        $monthlyCardSales = $monthlyCardItem ? (float)($monthlyCardItem->total ?? 0) : 0;
        $monthlyOnlineSales = $monthlyOnlineItem ? (float)($monthlyOnlineItem->total ?? 0) : 0;
        $monthlyBankTransferAlrajhi = $monthlyBankTransferAlrajhiItem ? (float)($monthlyBankTransferAlrajhiItem->total ?? 0) : 0;
        $monthlyBankTransferSab = $monthlyBankTransferSabItem ? (float)($monthlyBankTransferSabItem->total ?? 0) : 0;
        $monthlyPosAlrajhis = $monthlyPosAlrajhisItem ? (float)($monthlyPosAlrajhisItem->total ?? 0) : 0;
        $monthlyPosSab = $monthlyPosSabItem ? (float)($monthlyPosSabItem->total ?? 0) : 0;

        // Calculate credit sales (balance amount from orders)
        $monthlyOrderSales = Order::where('order_status', Order::ORDER_STATUS_DELIVERED)
            ->where('is_outside', 0)
            ->whereBetween('delivered_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('SUM(total_amount) as total_amount, SUM(paid_amount) as paid_amount')
            ->first();

        $monthlyCreditSales = (float)(($monthlyOrderSales->total_amount ?? 0) - ($monthlyOrderSales->paid_amount ?? 0));

        $monthlyTotalSales = OrderPayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])
            ->whereHas('order', function ($q) {
                $q->where('is_outside', 0)->where('order_status', Order::ORDER_STATUS_DELIVERED);
            })
            ->where('payment_mode', '!=', 'credit')
            ->where('type', 'order')
            ->sum('paid_amount');

        return [
            'monthlyCashSales' => $monthlyCashSales,
            'monthlyCardSales' => $monthlyCardSales,
            'monthlyOnlineSales' => $monthlyOnlineSales,
            'monthlyBankTransferAlrajhi' => $monthlyBankTransferAlrajhi,
            'monthlyBankTransferSab' => $monthlyBankTransferSab,
            'monthlyPosAlrajhis' => $monthlyPosAlrajhis,
            'monthlyPosSab' => $monthlyPosSab,
            'monthlyCreditSales' => $monthlyCreditSales,
            'monthlyTotalSales' => $monthlyTotalSales,
        ];
    }

    public function getMonthlyPaymentPurchase()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        // Get all monthly payments grouped by payment mode
        $monthlyPaymentsRaw = PurchasePayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])

            ->whereNotNull('payment_mode')
            ->where('payment_mode', '!=', 'credit')

            ->selectRaw('LOWER(TRIM(payment_mode)) as payment_mode, SUM(amount_taken) as total')
            ->groupBy('payment_mode')
            ->get();

        // Normalize payment modes and merge duplicates
        $monthlyPayments = collect();
        foreach ($monthlyPaymentsRaw as $item) {
            $normalizedMode = $this->normalizePaymentMode($item->payment_mode);
            if ($monthlyPayments->has($normalizedMode)) {
                $existing = $monthlyPayments->get($normalizedMode);
                $existing->total += $item->total;
            } else {
                $item->payment_mode = $normalizedMode;
                $monthlyPayments->put($normalizedMode, $item);
            }
        }

        $monthlyCashItem = $monthlyPayments->get('cash');

        $monthlyBankTransferAlrajhiItem = $monthlyPayments->get('transfer alrajhi') ?? $monthlyPayments->get('bank transfer alrajhi');
        $monthlyBankTransferSabItem = $monthlyPayments->get('transfer sab') ?? $monthlyPayments->get('bank transfer sab');
        $monthlyPosAlrajhisItem = $monthlyPayments->get('pos alrajhi');
        $monthlyPosSabItem = $monthlyPayments->get('pos sab');

        $monthlyCashPurchase = $monthlyCashItem ? (float)($monthlyCashItem->total ?? 0) : 0;

        $monthlyBankTransferAlrajhi = $monthlyBankTransferAlrajhiItem ? (float)($monthlyBankTransferAlrajhiItem->total ?? 0) : 0;
        $monthlyBankTransferSab = $monthlyBankTransferSabItem ? (float)($monthlyBankTransferSabItem->total ?? 0) : 0;
        $monthlyPosAlrajhis = $monthlyPosAlrajhisItem ? (float)($monthlyPosAlrajhisItem->total ?? 0) : 0;
        $monthlyPosSab = $monthlyPosSabItem ? (float)($monthlyPosSabItem->total ?? 0) : 0;

        // Calculate credit sales (balance amount from orders)
        $monthlyPurchases = Purchase::whereBetween('purchase_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('SUM(total) as total_amount, SUM(payment_total) as paid_amount')
            ->first();

        $monthlyCreditPurchase = (float)(($monthlyPurchases->total_amount ?? 0) - ($monthlyPurchases->paid_amount ?? 0));

        $monthlyTotalPurchase = PurchasePayment::whereBetween('payment_date', [$startOfMonth, $endOfMonth])

            ->where('payment_mode', '!=', 'credit')
            ->where('type', 'order')
            ->sum('amount_taken');

        return [
            'monthlyCashPurchase' => $monthlyCashPurchase,

            'monthlyBankTransferAlrajhi' => $monthlyBankTransferAlrajhi,
            'monthlyBankTransferSab' => $monthlyBankTransferSab,
            'monthlyPosAlrajhis' => $monthlyPosAlrajhis,
            'monthlyPosSab' => $monthlyPosSab,
            'monthlyCreditPurchase' => $monthlyCreditPurchase,
            'monthlyTotalPurchase' => $monthlyTotalPurchase,
        ];
    }


    public function getMonthlySalesData()
    {
        try {
            $monthlySales = Order::where('order_status', '!=', 'draft')
                ->where('is_outside', 0)
                ->selectRaw('MONTH(delivered_date) as month, SUM(CAST(total_amount AS DECIMAL(10,2))) as total_amount')
                ->whereYear('delivered_date', now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total_amount', 'month')
                ->map(fn($value) => (float) $value);
            $months = [
                1 => "Jan",
                2 => "Feb",
                3 => "Mar",
                4 => "Apr",
                5 => "May",
                6 => "June",
                7 => "July",
                8 => "Aug",
                9 => "Sep",
                10 => "Oct",
                11 => "Nov",
                12 => "Dec",
            ];
            $salesByMonth = array_fill_keys(array_values($months), 0);
            foreach ($monthlySales as $monthNumber => $total) {
                $monthName = $months[$monthNumber];
                $salesByMonth[$monthName] = $total;
            }
            return $salesByMonth;
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }



    public function getWeeklySalesData()
    {
        try {
            // Fetch sales data from DB, grouping by weekday number (1=Sunday ... 7=Saturday)
            $weeklySales = Order::where('order_status', '!=', 'draft')
                ->where('is_outside', 0)
                ->selectRaw('DAYOFWEEK(delivered_date) as day, SUM(CAST(total_amount AS DECIMAL(10,2))) as total_amount')
                ->whereBetween('delivered_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])
                ->groupBy('day')
                ->orderBy('day')
                ->get()
                ->pluck('total_amount', 'day') // Make it associative: [day => total_amount]
                ->map(fn($value) => (float) $value); // Ensure float values

            // Day mapping (short form), reordered starting from Monday
            $days = [
                2 => 'Mon',
                3 => 'Tue',
                4 => 'Wed',
                5 => 'Thu',
                6 => 'Fri',
                7 => 'Sat',
                1 => 'Sun',
            ];

            // Initialize with zero values for all days
            $weeklyOrders = [];
            foreach ($days as $dayNumber => $shortName) {
                $weeklyOrders[] = [
                    'x' => $shortName,
                    'y' => $weeklySales[$dayNumber] ?? 0.0
                ];
            }

            return $weeklyOrders;
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }


    public function getYearlySalesData()
    {
        try {
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }


    public function getMonthlyPurchaseData()
    {
        try {
            $monthlyPurchases = Purchase::selectRaw('MONTH(purchase_date) as month, SUM(CAST(total AS DECIMAL(10,2))) as total_amount')
                ->whereYear('purchase_date', now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->pluck('total_amount', 'month')
                ->map(fn($value) => (float) $value);
            $months = [
                1 => "Jan",
                2 => "Feb",
                3 => "Mar",
                4 => "Apr",
                5 => "May",
                6 => "June",
                7 => "July",
                8 => "Aug",
                9 => "Sep",
                10 => "Oct",
                11 => "Nov",
                12 => "Dec",
            ];
            $purchaseByMonth = array_fill_keys(array_values($months), 0);
            foreach ($monthlyPurchases as $monthNumber => $total) {
                $monthName = $months[$monthNumber];
                $purchaseByMonth[$monthName] = $total;
            }
            return $purchaseByMonth;
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }



    public function getWeeklyPurchaseData()
    {
        try {
            // Fetch sales data from DB, grouping by weekday number (1=Sunday ... 7=Saturday)
            $weeklyPurchases = Purchase::selectRaw('DAYOFWEEK(purchase_date) as day, SUM(CAST(total AS DECIMAL(10,2))) as total_amount')
                ->whereBetween('purchase_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])
                ->groupBy('day')
                ->orderBy('day')
                ->get()
                ->pluck('total', 'day') // Make it associative: [day => total_amount]
                ->map(fn($value) => (float) $value); // Ensure float values

            // Day mapping (short form), reordered starting from Monday
            $days = [
                2 => 'Mon',
                3 => 'Tue',
                4 => 'Wed',
                5 => 'Thu',
                6 => 'Fri',
                7 => 'Sat',
                1 => 'Sun',
            ];

            // Initialize with zero values for all days
            $weeklyPurchases = [];
            foreach ($days as $dayNumber => $shortName) {
                $weeklyPurchases[] = [
                    'x' => $shortName,
                    'y' => $weeklyPurchases[$dayNumber] ?? 0.0
                ];
            }

            return $weeklyPurchases;
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }


    public function getYearlyPurchaseData()
    {
        try {
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getEmployeeCommission()
    {
        try {
            $currentMonthStart = now()->startOfMonth();
            $currentMonthEnd = now()->endOfMonth();
            $currentMonth = now()->month;
            $currentYear = now()->year;

            $commissions = User::whereIn('user_type', ['salesman', 'sales_executive'])

                ->get()
                ->map(function ($user) use ($currentMonthStart, $currentMonthEnd, $currentMonth, $currentYear) {
                    $historySum = \App\Models\CommissionHistory::where('user_id', $user->id)
                        ->whereBetween('date', [$currentMonthStart, $currentMonthEnd])
                        ->sum('commission_amount') ?: 0;

                    $employee = \App\Models\Employee::where('user_id', $user->id)->first();
                    $givenSum = 0;
                    if ($employee) {
                        $givenSum = \App\Models\CommissionPayroll::where('employee_id', $employee->id)
                            ->where('month', $currentMonth)
                            ->where('year', $currentYear)
                            ->where('status', 'paid')
                            ->sum('commission') ?: 0;
                    }

                    return [
                        'username' => $user->name,
                        'total_commission' => (float)$historySum - (float)$givenSum,
                        'given_commission' => (float)$givenSum
                    ];
                });



            return response()->json([
                'status' => 'success',
                'data' => $commissions,

            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'code' => 100
            ], 500);
        }
    }

    public function getStockData($request)
    {
        try {
            $response = [

                'getGodownStockList' => $this->getGodownStockList($request),
                'getVehicleStockList' => $this->getVehicleStockList($request),
            ];
            return successResponse($response, 'Dashboard data retrieved successfully', 0);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getPerformanceReport()
    {
        try {
            $response = [
                'monthlyPaymentSales' => $this->getMonthlyPaymentSales(),
                'monthlySalesData' => $this->getMonthlySalesData(),
                'weeklySalesData' => $this->getWeeklySalesData(),
                'yearlySalesData' => $this->getYearlySalesData(),
                'monthlyPaymentPurchase' => $this->getMonthlyPaymentPurchase(),
                'monthlyPurchaseData' => $this->getMonthlyPurchaseData(),
                'weeklyPurchaseData' => $this->getWeeklyPurchaseData(),
                'yearlyPurchaseData' => $this->getYearlyPurchaseData(),
            ];
            return successResponse($response, 'Dashboard data retrieved successfully', 0);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getHomePageData($request)
    {

        try {

            $user = User::find($request->user_id);
            $response = [
                'firstSectionData' => $this->getFirstSectionData(),
                'monthlyData' => $this->getMonthlyData($request),
                'dailyData' => $this->getDailyData($request),
                'expenseData' => $this->getExpenseData($request),

                // 'cashBankAccountsList' => $this->getCashBankAccountsList(),
                // 'totalLiabilities' => $this->getTotalLiabilities(),
                // 'totalExpenseAmount' => $this->getExpenseAmount(),

                'user' => $user,


            ];

            return successResponse($response, 'Dashboard data retrieved successfully', 0);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }
    public function getFirstSectionData()
    {
        try {
            $cashaccount = Account::where('code', '1100100')->first();

            $parent = Account::where('code', '1100')->first();
            $bankaccount = Account::whereNot('code', '1100100')->where('parent_id', $parent->id)->get();
            $bankaccountBalance = 0;
            foreach ($bankaccount as $bank) {
                $bankaccountBalance += $bank->getCurrentBalance();
            }
            $response = [
                'bankBalance' => $bankaccountBalance,
                'cashBalance' => $cashaccount->getCurrentBalance(),
                'totalLiabilities' => $this->getTotalLiabilities(),
                'totalCreditAmount' => $this->getTotalCreditAmount()
            ];

            return successResponse($response, 'Dashboard data retrieved successfully', 0);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function getDailyData($request)
    {

        $selectedDate = $request->input(
            'date_filter',
            Carbon::today()->toDateString()
        );

        $date = Carbon::parse($selectedDate)->toDateString();

        $todayPaymentsRaw = OrderPayment::with('order')
            ->whereHas('order', function ($q) use ($date) {
                $q->whereDate('delivered_date', $date)
                    ->where('is_outside', 0);
            })
            ->whereNotNull('payment_mode')
            ->where('payment_mode', '!=', 'credit')
            ->where('type', 'order')
            ->selectRaw('LOWER(TRIM(payment_mode)) as payment_mode, SUM(paid_amount) as total')
            ->groupBy('payment_mode')
            ->get();
        // Normalize payment modes and merge duplicates
        $todayPayments = collect();
        foreach ($todayPaymentsRaw as $item) {
            $normalizedMode = $this->normalizePaymentMode($item->payment_mode);
            if ($todayPayments->has($normalizedMode)) {
                $existing = $todayPayments->get($normalizedMode);
                $existing->total += $item->total;
            } else {
                $item->payment_mode = $normalizedMode;
                $todayPayments->put($normalizedMode, $item);
            }
        }

        $cashItem = $todayPayments->get('cash');

        $bankTransferAlrajhiItem = $todayPayments->get('transfer alrajhi') ?? $todayPayments->get('bank transfer alrajhi');
        $bankTransferSabItem = $todayPayments->get('transfer sab') ?? $todayPayments->get('bank transfer sab');
        $posAlrajhisItem = $todayPayments->get('pos alrajhi');
        $posSabItem = $todayPayments->get('pos sab');

        $todayCashSales = $cashItem ? (float)($cashItem->total ?? 0) : 0;

        $todayBankTransferAlrajhi = $bankTransferAlrajhiItem ? (float)($bankTransferAlrajhiItem->total ?? 0) : 0;
        $todayBankTransferSab = $bankTransferSabItem ? (float)($bankTransferSabItem->total ?? 0) : 0;
        $todayPosAlrajhis = $posAlrajhisItem ? (float)($posAlrajhisItem->total ?? 0) : 0;
        $todayPosSab = $posSabItem ? (float)($posSabItem->total ?? 0) : 0;

        $todayOrderSales = Order::where('order_status', '!=', 'draft')
            ->whereDate('delivered_date', $date)
            ->where('is_outside', 0)
            ->selectRaw('SUM(total_amount) as total_amount, SUM(paid_amount) as paid_amount')
            ->first();


        $todayTotalSales = Order::where('order_status', '!=', 'draft')
            ->whereDate('delivered_date', $date)
            ->where('is_outside', 0)
            ->sum('total_amount');

        $todayTotalSalesReturn = SalesReturn::where('return_status', 'approved')
            ->whereDate('return_date', $date)
            ->sum('total_amount');

        $todayCreditSales = (float)(($todayOrderSales->total_amount ?? 0) - ($todayOrderSales->paid_amount ?? 0) - ($todayTotalSalesReturn ?? 0));

        $todayBankAlrajhi = ($todayBankTransferAlrajhi + $todayPosAlrajhis);

        $todayBankSab = ($todayBankTransferSab + $todayPosSab);

        $todayCreditSales = $todayCreditSales;
        $todaySales = [
            'todayTotalSales' => $todayTotalSales,
            'todayCashSales' => $todayCashSales,
            'todayBankAlrajhi' => $todayBankAlrajhi,
            'todayBankSab' => $todayBankSab,
            'totalBankSales' => $todayBankAlrajhi + $todayBankSab,
            'todayCreditSales' => $todayCreditSales
        ];

        $todaySalesReturnData = [
            'todayTotalSalesReturn' => $todayTotalSalesReturn
        ];


        $todayPaymentsRaw = PurchasePayment::with('purchase')
            ->whereHas('purchase', function ($q) use ($date) {
                $q->whereDate('purchase_date', $date);
            })
            ->whereNotNull('payment_mode')
            ->where('payment_mode', '!=', 'credit')

            ->selectRaw('LOWER(TRIM(payment_mode)) as payment_mode, SUM(amount_taken) as total')
            ->groupBy('payment_mode')
            ->get();
        // Normalize payment modes and merge duplicates
        $todayPayments = collect();
        foreach ($todayPaymentsRaw as $item) {
            $normalizedMode = $this->normalizePaymentMode($item->payment_mode);
            if ($todayPayments->has($normalizedMode)) {
                $existing = $todayPayments->get($normalizedMode);
                $existing->total += $item->total;
            } else {
                $item->payment_mode = $normalizedMode;
                $todayPayments->put($normalizedMode, $item);
            }
        }

        $cashItem = $todayPayments->get('cash');

        $bankTransferAlrajhiItem = $todayPayments->get('transfer alrajhi') ?? $todayPayments->get('bank transfer alrajhi');
        $bankTransferSabItem = $todayPayments->get('transfer sab') ?? $todayPayments->get('bank transfer sab');
        $posAlrajhisItem = $todayPayments->get('pos alrajhi');
        $posSabItem = $todayPayments->get('pos sab');

        $todayCashPurchase = $cashItem ? (float)($cashItem->total ?? 0) : 0;
        $todayBankTransferAlrajhiPurchase = $bankTransferAlrajhiItem ? (float)($bankTransferAlrajhiItem->total ?? 0) : 0;
        $todayBankTransferSabPurchase = $bankTransferSabItem ? (float)($bankTransferSabItem->total ?? 0) : 0;
        $todayPosAlrajhiPurchase = $posAlrajhisItem ? (float)($posAlrajhisItem->total ?? 0) : 0;
        $todayPosSabPurchase = $posSabItem ? (float)($posSabItem->total ?? 0) : 0;

        $todayTotalPurchase = Purchase::whereDate('purchase_date', $date)

            ->sum('total');


        $todayTotalPurchaseReturn = PurchaseReturn::where('return_status', 'approved')
            ->whereDate('return_date', $date)
            ->sum('total_amount');


        $todayOrderPurchase = Purchase::whereDate('purchase_date', $date)

            ->selectRaw('SUM(total) as total_amount, SUM(payment_total) as paid_amount')
            ->first();

        $todayCreditPurchase = (float)(($todayOrderPurchase->total_amount ?? 0) - ($todayOrderPurchase->paid_amount ?? 0) - ($todayTotalPurchaseReturn ?? 0));

        $todayBankAlrajhiPurchase = $todayBankTransferAlrajhiPurchase + $todayPosAlrajhiPurchase;

        $todayBankSabPurchase = $todayBankTransferSabPurchase + $todayPosSabPurchase;

        $todayCreditSales = $todayCreditSales;

        $todayPurchases = [
            'todayTotalPurchases' => $todayTotalPurchase,
            'todayCashPurchases' => $todayCashPurchase,
            'todayBankAlrajhi' => $todayBankAlrajhiPurchase,
            'todayBankSab' => $todayBankSabPurchase,
            'totalBankPurchases' => $todayBankAlrajhiPurchase + $todayBankSabPurchase,

            'todayCreditPurchases' => $todayCreditPurchase
        ];

        $todayPurchasesReturnData = [
            'todayTotalPurchasesReturn' => $todayTotalPurchaseReturn,

        ];

        return  [

            'todaySales' => $todaySales,
            'todaySalesReturnData' => $todaySalesReturnData,

            'todayPurchases' => $todayPurchases,
            'todayPurchasesReturnData' => $todayPurchasesReturnData,

        ];
    }
    public function getMonthlyData($request)
    {

        try {

            $selectedMonth = $request->input('month_filter', Carbon::now()->month);
            $selectedYear = $request->input('year_filter', Carbon::now()->year);

            $currentMonthSales = Order::where('order_status', '!=', 'draft')
                ->whereMonth('delivered_date', $selectedMonth)
                ->whereYear('delivered_date', $selectedYear)
                ->where('is_outside', 0)
                ->sum('total_amount');


            $currentMonthSalesReturn = SalesReturn::where('return_status', 'approved')
                ->whereMonth('return_date', $selectedMonth)
                ->whereYear('return_date', $selectedYear)
                ->sum('total_amount');

            $currentMonthCustomers = Customer::whereMonth('registration_date', $selectedMonth)
                ->whereYear('registration_date', $selectedYear)->where('is_outside', 0)->count();



            $currentMonthPurchase = Purchase::whereMonth('purchase_date', $selectedMonth)
                ->whereYear('purchase_date', $selectedYear)

                ->sum('total');

            $currentMonthPurchaseReturn = PurchaseReturn::where('return_status', 'approved')
                ->whereMonth('return_date', $selectedMonth)
                ->whereYear('return_date', $selectedYear)
                ->sum('total_amount');

          $currentMonthExpense = Voucher::where('voucher_type', 'payment')
    ->where('voucher_status', 'approved')
    ->whereMonth('voucher_date', $selectedMonth)
    ->whereYear('voucher_date', $selectedYear)
    ->whereHas('journalEntry', function ($q) {
        $q->where('status', 'posted');
    })
    // Exclude Purchase / Supplier vouchers
    ->whereDoesntHave('entries.account', function ($q) {
        $q->where('reference_type', 'supplier');
    })
    ->with(['entries' => function ($q) {
        $q->where('credit', '>', 0);
    }])
    ->get()
    ->sum(function ($voucher) {
        return $voucher->entries->sum('credit');
    });

            $response = [
                'currentMonthSales' => $currentMonthSales,
                'currentMonthSalesReturn' => $currentMonthSalesReturn,
                'currentMonthCustomers' => $currentMonthCustomers,
                'currentMonthPurchase' => $currentMonthPurchase,
                'currentMonthPurchaseReturn' => $currentMonthPurchaseReturn,
                'currentMonthExpense' => $currentMonthExpense,
            ];
            return successResponse($response, 'Dashboard data retrieved successfully', 0);
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }



    public function getTotalCreditAmount()
    {
        try {
            // Total credit amount of normal customers
            $customerCredit = Customer::where('is_outside', 0)
                ->sum('balance_amount');

            // Total credit amount of outside salesmen
            $outsideSalesmanCredit = Order::where('order_type', 'Outside Sale')
                ->sum('balance_amount');

            // Combined total credit amount
            $totalCreditAmount = $customerCredit + $outsideSalesmanCredit;

            return (float) $totalCreditAmount;
        } catch (\Exception $e) {
            return errorResponse(
                null,
                $e->getMessage(),
                100,
                500
            );
        }
    }



    public function getTotalLiabilities()
    {

        $financialYear = FinancialYear::where('is_active', 1)->where('is_closed', 0)->first();
        $liabilities = self::getAccountsByType(
            'LIABILITY',
            $financialYear->end_date,
            $financialYear->start_date,
            $financialYear->id
        );



        $totalCredit = 0;


        foreach ($liabilities as $account) {
            $totalCredit += (float) $account['balance'];
        }

        return $totalCredit;
    }

    public function getExpenseAmount()
    {

        $financialYear = FinancialYear::where('is_active', 1)->where('is_closed', 0)->first();
        $totalExpenses = Voucher::where('voucher_type', 'payment')->where('voucher_status', 'pending')->sum('amount');
        return successResponse($totalExpenses, 'total expenses retrieved', 0);
    }

    protected static function getAccountsByType(
        string $typeCode,
        ?string $date = null,
        ?string $startDate = null,
        ?int $financialYearId = null
    ): array {
        $date = $date ?? now()->toDateString();

        /*
    |--------------------------------------------------------------------------
    | Get Account Type
    |--------------------------------------------------------------------------
    */

        $accountType = AccountType::where('code', $typeCode)->first();

        if (!$accountType) {
            return [];
        }

        /*
    |--------------------------------------------------------------------------
    | Get Accounts
    |--------------------------------------------------------------------------
    */

        $accounts = Account::query()
            ->select([
                'id',
                'code',
                'name',
                'parent_id',
                'account_type_id',
                'opening_balance',
                'opening_balance_date',
            ])
            ->where('account_type_id', $accountType->id)
            ->where('code', '!=', 'A1001')
            ->active()
            ->orderBy('code')
            ->get();

        if ($accounts->isEmpty()) {
            return [];
        }

        /*
    |--------------------------------------------------------------------------
    | Account IDs
    |--------------------------------------------------------------------------
    */

        $accountIds = $accounts->pluck('id')->toArray();

        /*
    |--------------------------------------------------------------------------
    | Get Debit / Credit Totals in ONE query
    |--------------------------------------------------------------------------
    */

        $journalTotals = DB::table('journal_entry_lines as jel')
            ->join(
                'journal_entries as je',
                'je.id',
                '=',
                'jel.journal_entry_id'
            )
            ->whereIn('jel.account_id', $accountIds)
            ->where('je.status', 'posted')
            ->whereDate('je.entry_date', '<=', $date)

            ->when($financialYearId, function ($query) use ($financialYearId) {
                $query->where(
                    'je.financial_year_id',
                    $financialYearId
                );
            })

            ->select(
                'jel.account_id',

                DB::raw("
                SUM(
                    CASE
                        WHEN jel.type = 'debit'
                        THEN jel.amount
                        ELSE 0
                    END
                ) AS debit_total
            "),

                DB::raw("
                SUM(
                    CASE
                        WHEN jel.type = 'credit'
                        THEN jel.amount
                        ELSE 0
                    END
                ) AS credit_total
            ")
            )

            ->groupBy('jel.account_id')
            ->get()
            ->keyBy('account_id');

        /*
    |--------------------------------------------------------------------------
    | Build Result
    |--------------------------------------------------------------------------
    */

        $result = [];

        foreach ($accounts as $account) {

            $totals = $journalTotals->get($account->id);

            $debitTotal = $totals
                ? (float) $totals->debit_total
                : 0;

            $creditTotal = $totals
                ? (float) $totals->credit_total
                : 0;

            /*
        |--------------------------------------------------------------------------
        | Calculate Balance
        |--------------------------------------------------------------------------
        */

            $balance = $debitTotal - $creditTotal;

            /*
        |--------------------------------------------------------------------------
        | Credit Normal Account
        |--------------------------------------------------------------------------
        */

            if ($accountType->isCreditNormal()) {
                $balance = $creditTotal - $debitTotal;
            }

            /*
        |--------------------------------------------------------------------------
        | Opening Balance
        |--------------------------------------------------------------------------
        */

            if (
                $account->opening_balance_date &&
                $account->opening_balance_date <= $date
            ) {
                $balance += (float) $account->opening_balance;
            }

            /*
        |--------------------------------------------------------------------------
        | Only return accounts having balance
        |--------------------------------------------------------------------------
        */

            if (
                abs($balance) > 0.0001 ||
                (float) $account->opening_balance != 0
            ) {

                $result[] = [
                    'id' => $account->id,
                    'code' => $account->code,
                    'name' => $account->name,
                    'balance' => round($balance, 2),
                    'parent_id' => $account->parent_id,
                ];
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Free memory
    |--------------------------------------------------------------------------
    */

        unset($accounts);
        unset($accountIds);
        unset($journalTotals);

        return $result;
    }

    public function getCashBankAccountsList()
    {
        try {

            $parent = Account::where('code', '1100')->first();
            $accounts = Account::with('accountType')
                ->active()
                ->orderBy('code')
                ->where('parent_id', $parent->id)
                ->get(['id', 'code', 'name', 'account_type_id']);

            $accounts->transform(function ($account) {

                $account->current_balance = $account->getCurrentBalance();
                return $account;
            });

            return $accounts;
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }




    public function getPendingExpenses($request)
    {
        try {

            $perPage = $request->input('per_page', 10);

            $query = Voucher::query()
                ->where('voucher_type', 'payment')
                ->with(['entries.account.accountType']);

            if ($request->filled('start_date')) {
                $query->whereDate('voucher_date', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('voucher_date', '<=', $request->end_date);
            }

            if ($request->filled('voucher_status')) {
                $query->where('voucher_status', $request->voucher_status);
            }

            // Get all matching vouchers
            $vouchers = $query
                ->orderBy('created_at', 'desc')
                ->get();

            // Group vouchers by exact created_at timestamp
            $groupedExpenses = $vouchers
                ->groupBy(function ($voucher) {
                    return $voucher->created_at->format('Y-m-d H:i:s');
                })
                ->map(function ($group, $createdAt) {

                    return [
                        'created_at' => $createdAt,
                        'total_amount' => $group->sum('amount'),
                        'total_vouchers' => $group->count(),
                        'vouchers' => $group->values()
                    ];
                });

            // Paginate the groups, not individual vouchers
            $currentPage = LengthAwarePaginator::resolveCurrentPage();

            $currentItems = $groupedExpenses
                ->slice(($currentPage - 1) * $perPage, $perPage);

            $pendingExpenses = new LengthAwarePaginator(
                $currentItems,
                $groupedExpenses->count(),
                $perPage,
                $currentPage,
                [
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'query' => request()->query(),
                ]
            );

            return successResponse(
                $pendingExpenses,
                'Pending expenses retrieved successfully',
                0
            );
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100);
        }
    }

    public function getBankAccountsList()
    {
        try {

            $parent = Account::where('code', '1100')->first();
            $accounts = Account::with('accountType')
                ->active()
                ->orderBy('code')
                ->where('parent_id', $parent->id)
                ->whereNot('code', '1100100')
                ->get(['id', 'code', 'name', 'account_type_id']);
            $cashAccountId = Account::where('code', '1100100')->value('id');
            // return successResponse($accounts, 'Accounts retrieved successfully', 0, 200);
            return successResponse(['accounts' => $accounts, 'cash_account_id' => $cashAccountId], 'Accounts retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }
    public function getLiabilityAccountsList()
    {
        try {
            $liabilityAccounts = Account::where('account_type_id', 2)
                ->whereIn('reference_type', ['employee', 'supplier', 'commission'])
                ->where('is_active', 1)
                ->get(['id', 'code', 'name', 'reference_type'])
                ->groupBy('reference_type');

            return successResponse(
                ['liability_accounts' => $liabilityAccounts],
                'Liability accounts retrieved successfully',
                0,
                200
            );
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }
    public function getExpenseAccountsList()
    {
        try {
            $expenseAccounts = Account::where('account_type_id', 5)
                ->whereNot('code', '10000')
                ->where('is_active', 1)
                ->get(['id', 'code', 'name', 'reference_type'])
                ->groupBy('reference_type');

            return successResponse(
                ['expense_accounts' => $expenseAccounts],
                'Expense accounts retrieved successfully',
                0,
                200
            );
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function performanceReportList()
    {
        try {
            $salesMen = User::whereIn('user_type', ['salesman', 'sales_executive'])
                ->get(['id', 'name', 'user_type']);

            return successResponse(
                ['sales_men' => $salesMen],
                'Sales men retrieved successfully',
                0,
                200
            );
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    // public function getEmployees()
    // {
    //     try {

    //         $employees = Employee::where('is_active', 1)
    //             ->with('accounts')
    //             ->get(['id', 'name', 'employee_code']);

    //         $employees->transform(function ($employee) {

    //             $employee->accounts->transform(function ($account) {
    //                 $account->current_balance = $account->getCurrentBalance();

    //                 return $account;
    //             });

    //             return $employee;
    //         });

    //         return successResponse(
    //             ['employees' => $employees],
    //             'Employees retrieved successfully',
    //             0,
    //             200
    //         );
    //     } catch (\Exception $e) {
    //         return errorResponse(null, $e->getMessage(), 500);
    //     }
    // }


    public function getEmployees()
    {
        try {
            $employees = Employee::where('is_active', 1)
                ->with('accounts')
                ->get(['id', 'name', 'employee_code']);

            $employees->transform(function ($employee) {
                $employee->accounts->transform(function ($account) {
                    $account->current_balance = $account->getCurrentBalance();

                    return $account;
                });

                return $employee;
            });

            return successResponse(
                ['employees' => $employees],
                'Employees retrieved successfully',
                0,
                200
            );
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }



    // public function getCashBankExpenseTransactions($request)
    // {
    //     try {
    //         // $query = DB::table('vouchers as v')
    //         //     ->join('journal_entries as je', 'je.id', '=', 'v.journal_entry_id')
    //         //     ->join('journal_entry_lines as jel', 'jel.journal_entry_id', '=', 'je.id')
    //         //     ->join('accounts as a', 'a.id', '=', 'jel.account_id')
    //         //     ->whereIn('v.voucher_type', ['expense', 'payment'])
    //         //     ->where('jel.amount', '>', 0)
    //         //     ->where('jel.type', 'credit')
    //         //     ->whereIn('a.id', function ($subQuery) {
    //         //         $subQuery->select('id')
    //         //             ->from('accounts')
    //         //             ->where('parent_id', function ($parentQuery) {
    //         //                 $parentQuery->select('id')
    //         //                     ->from('accounts')
    //         //                     ->where('code', '1100');
    //         //             });
    //         //     });

    //         $query = DB::table('vouchers as v')
    //             ->join('journal_entries as je', 'je.id', '=', 'v.journal_entry_id')
    //             ->join('journal_entry_lines as jel', 'jel.journal_entry_id', '=', 'je.id')
    //             ->join('accounts as a', 'a.id', '=', 'jel.account_id')
    //             ->whereIn('v.voucher_type', ['expense', 'payment'])
    //             ->where('jel.amount', '>', 0)
    //             ->where('jel.type', 'credit')
    //             ->where(function ($q) {
    //                 $q->whereNull('a.reference_type')
    //                     ->orWhere('a.reference_type', '!=', 'supplier');
    //             })
    //             ->whereIn('a.id', function ($subQuery) {
    //                 $subQuery->select('id')
    //                     ->from('accounts')
    //                     ->where('parent_id', function ($parentQuery) {
    //                         $parentQuery->select('id')
    //                             ->from('accounts')
    //                             ->where('code', '1100');
    //                     });
    //             });

    //         // Filter by requested account ID
    //         if (!empty($request->account_id)) {
    //             $query->where('a.id', $request->account_id);
    //         }

    //         if (!empty($request->from_date)) {
    //             $query->whereDate('je.entry_date', '>=', $request->from_date);
    //         }

    //         if (!empty($request->to_date)) {
    //             $query->whereDate('je.entry_date', '<=', $request->to_date);
    //         }

    //         $transactions = $query
    //             ->select(
    //                 'v.id as voucher_id',
    //                 'v.voucher_no',
    //                 'je.entry_date',
    //                 'je.entry_number',
    //                 'je.description',
    //                 'a.id as account_id',
    //                 'a.code as account_code',
    //                 'a.name as account_name',
    //                 'a.reference_type',
    //                 'jel.amount'
    //             )
    //             ->orderByDesc('je.entry_date')
    //             ->get();

    //         $groupedTransactions = $transactions
    //             ->groupBy('account_id')
    //             ->map(function ($items) {
    //                 return [
    //                     'account_id' => $items->first()->account_id,
    //                     'account_code' => $items->first()->account_code,
    //                     'account_name' => $items->first()->account_name,
    //                     'total_amount' => (float) $items->sum('amount'),
    //                     'total_transactions' => $items->count(),
    //                     'transactions' => $items->values(),
    //                 ];
    //             })
    //             ->values();

    //         $totalAmount = $groupedTransactions->sum('total_amount');

    //         return successResponse([
    //             'accounts' => $groupedTransactions,
    //             'total_amount' => (float) $totalAmount,
    //         ], 'Cash and bank expense transactions retrieved successfully.', 0, 200);
    //     } catch (\Exception $e) {
    //         return errorResponse(null, $e->getMessage(), 500);
    //     }
    // }



    public function getCashBankExpenseTransactions($request)
    {
        try {
            $query = DB::table('vouchers as v')
                ->leftJoin('journal_entries as je', 'je.id', '=', 'v.journal_entry_id')
                ->where(function ($q) {
                    $q->where('je.status', 'posted')
                        ->orWhereNull('je.id');
                })
                ->where(function ($q) {
                    $q->whereNull('v.voucher_status')
                        ->orWhere('v.voucher_status', '!=', 'rejected');
                });

            $selectedDate = $request->date ?? null;
            $fromDate = $request->from_date ?? $request->start_date ?? $selectedDate;
            $toDate = $request->to_date ?? $request->end_date ?? $selectedDate;

            if (!empty($fromDate)) {
                $query->whereRaw('DATE(COALESCE(je.entry_date, v.voucher_date)) >= ?', [Carbon::parse($fromDate)->toDateString()]);
            }

            if (!empty($toDate)) {
                $query->whereRaw('DATE(COALESCE(je.entry_date, v.voucher_date)) <= ?', [Carbon::parse($toDate)->toDateString()]);
            }

            // Do not separate or restrict by voucher type or payment mode; show all entries latest-first by date and time.
            $vouchers = $query
                ->select(
                    'v.id as voucher_id',
                    'v.voucher_no',
                    'v.voucher_type',
                    'v.voucher_date',
                    'v.narration',
                    'v.amount',
                    'v.created_at as voucher_created_at',
                    'je.entry_date',
                    'je.entry_number',
                    'je.description',
                    'je.created_at as journal_created_at'
                )
                ->orderByRaw('DATE(COALESCE(je.entry_date, v.voucher_date)) DESC')
                ->orderByRaw('COALESCE(v.created_at, je.created_at) DESC')
                ->orderBy('v.id', 'desc')
                ->get();

            $voucherIds = $vouchers->pluck('voucher_id')->all();
            $primaryEntries = empty($voucherIds)
                ? collect()
                : DB::table('voucher_entries as ve')
                    ->join('accounts as a', 'a.id', '=', 've.account_id')
                    ->whereIn('ve.voucher_id', $voucherIds)
                    ->select(
                        've.voucher_id',
                        've.debit',
                        've.credit',
                        'a.id as account_id',
                        'a.code as account_code',
                        'a.name as account_name',
                        'a.reference_type',
                        'a.parent_id'
                    )
                    ->orderBy('ve.id')
                    ->get()
                    ->groupBy('voucher_id');

            $cashBankParentId = DB::table('accounts')->where('code', '1100')->value('id');

            $transactions = $vouchers->map(function ($row) use ($primaryEntries, $cashBankParentId) {
                $entries = $primaryEntries->get($row->voucher_id, collect());
                $cashBankEntry = $entries->first(fn($e) => $cashBankParentId && (int) $e->parent_id === (int) $cashBankParentId);
                $primary = $cashBankEntry ?: $entries->first();
                $txDate = $row->entry_date ?: ($row->voucher_date ? Carbon::parse($row->voucher_date)->toDateString() : null);
                $txTimestamp = $row->voucher_created_at ?: $row->journal_created_at;

                return (object) [
                    'voucher_id' => $row->voucher_id,
                    'voucher_no' => $row->voucher_no,
                    'voucher_type' => $row->voucher_type,
                    'entry_date' => $txDate,
                    'voucher_date' => $row->voucher_date ? Carbon::parse($row->voucher_date)->toDateString() : $txDate,
                    'created_at' => $txTimestamp,
                    'entry_number' => $row->entry_number,
                    'description' => $row->description ?: $row->narration,
                    'account_id' => $primary?->account_id,
                    'account_code' => $primary?->account_code,
                    'account_name' => $primary?->account_name,
                    'reference_type' => $primary?->reference_type,
                    'amount' => (float) $row->amount,
                ];
            })->values();

            $totalAmount = (float) $transactions->sum('amount');

            $combinedGroup = $transactions->isEmpty()
                ? collect()
                : collect([[
                    'account_id' => null,
                    'account_code' => 'ALL',
                    'account_name' => 'All Transactions',
                    'total_amount' => $totalAmount,
                    'total_transactions' => $transactions->count(),
                    'transactions' => $transactions,
                ]]);

            return successResponse([
                'transactions' => $transactions,
                'accounts' => $combinedGroup,
                'total_amount' => $totalAmount,
            ], 'Voucher transactions retrieved successfully.', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

     /**
     * List delivered credit orders (orders.balance_amount > 0) separately from
     * order_payments, since credit portions omit order_payments entries.
     */
    public function creditOrderReportList($data = null)
    {
        try {
            $result = Order::with([
                'customer:id,customer_name,customer_code,employee_id',
                'users:id,name',
                'orderBy:id,name',
                'deliveryBy:id,name',
                'orderItems:id,order_id,product_id,quantity,free_quantity,price,total',
                'orderItems.product:id,product_name,product_code',
                'payments:id,order_id,payment_mode,paid_amount,type,payment_date,created_at',
            ])
                ->where('order_status', 'delivered')
                ->where('balance_amount', '>', 0);

            $customerType = strtolower((string) ($data->customer_type ?? 'in'));
            $isOutside = !in_array($customerType, ['in', 'company'], true);

            if (!empty($data->sales_man_user_id)) {
                $user = User::find($data->sales_man_user_id);
                if ($user && $user->user_type == 'outside_salesman') {
                    $isOutside = true;
                }
            }

            $result->where('is_outside', $isOutside ? 1 : 0);

            $orderNo = $data->order_no ?? $data->order ?? null;
            if (!empty($orderNo)) {
                $result->where('order_no', $orderNo);
            }

            $startDate = $data->start_date ?? null;
            $endDate = $data->end_date ?? null;
            if ($endDate != null && $startDate != null) {
                $from = $startDate . ' 00:00:00';
                $to = $endDate . ' 23:59:59';
                $result->where(function ($query) use ($from, $to) {
                    $query->whereBetween('delivered_date', [$from, $to])
                        ->orWhere(function ($q) use ($from, $to) {
                            $q->whereNull('delivered_date')
                                ->whereBetween('order_date', [$from, $to]);
                        });
                });
            } elseif ($startDate != null || $endDate != null) {
                $from = $startDate ? $startDate . ' 00:00:00' : '1970-01-01 00:00:00';
                $to = $endDate ? $endDate . ' 23:59:59' : '2999-12-31 23:59:59';
                $result->where(function ($query) use ($from, $to) {
                    $query->whereBetween('delivered_date', [$from, $to])
                        ->orWhere(function ($q) use ($from, $to) {
                            $q->whereNull('delivered_date')
                                ->whereBetween('order_date', [$from, $to]);
                        });
                });
            }

            $customerSearch = trim((string) ($data->customer_search ?? $data->customer_name ?? ''));
            if ($customerSearch !== '') {
                $result->where(function ($query) use ($customerSearch) {
                    $query->where(function ($q) use ($customerSearch) {
                        $q->where('order_type', '!=', 'Outside Sale')
                            ->whereHas('customer', function ($customer) use ($customerSearch) {
                                $customer->where(function ($sub) use ($customerSearch) {
                                    $sub->where('customer_name', 'LIKE', '%' . $customerSearch . '%')
                                        ->orWhere('customer_code', 'LIKE', '%' . $customerSearch . '%');
                                });
                            });
                    })->orWhere(function ($q) use ($customerSearch) {
                        $q->where('order_type', 'Outside Sale')
                            ->whereHas('users', function ($user) use ($customerSearch) {
                                $user->where('name', 'LIKE', '%' . $customerSearch . '%');
                            });
                    });
                });
            }

            if (!empty($data->customer_code)) {
                $customerCode = trim((string) $data->customer_code);
                $result->whereHas('customer', function ($customer) use ($customerCode) {
                    $customer->where('customer_code', 'LIKE', '%' . $customerCode . '%');
                });
            }

            if (!empty($data->employee_id)) {
                $employeeId = $data->employee_id;
                $result->where(function ($q) use ($employeeId) {
                    $q->where('delivered_by', $employeeId)
                        ->orWhere(function ($oq) use ($employeeId) {
                            $oq->whereNull('delivered_by')
                                ->where('order_by', $employeeId);
                        });
                });
            }

            if (!empty($data->filter_order_by)) {
                $result->where('order_by', $data->filter_order_by);
            }

            if (!empty($data->filter_delivery_by)) {
                $result->where('delivered_by', $data->filter_delivery_by);
            }

            if (!empty($data->payment_status)) {
                $result->where('payment_status', $data->payment_status);
            }

            if (!empty($data->search)) {
                $search = trim((string) $data->search);
                $result->where(function ($query) use ($search) {
                    $query->where('order_no', 'LIKE', '%' . $search . '%')
                        ->orWhere(function ($q) use ($search) {
                            $q->where('order_type', '!=', 'Outside Sale')
                                ->whereHas('customer', function ($customer) use ($search) {
                                    $customer->where(function ($sub) use ($search) {
                                        $sub->where('customer_name', 'LIKE', '%' . $search . '%')
                                            ->orWhere('customer_code', 'LIKE', '%' . $search . '%');
                                    });
                                });
                        })
                        ->orWhere(function ($q) use ($search) {
                            $q->where('order_type', 'Outside Sale')
                                ->whereHas('users', function ($user) use ($search) {
                                    $user->where('name', 'LIKE', '%' . $search . '%');
                                });
                        });
                });
            }

            $sums = (clone $result)->setEagerLoads([])
                ->selectRaw('COUNT(*) as orders, COALESCE(SUM(total_amount), 0) as amount, COALESCE(SUM(paid_amount), 0) as paid, COALESCE(SUM(total_refunded_amount), 0) as refund, COALESCE(SUM(balance_amount), 0) as balance')
                ->first();

            $perPage = (int) (($data->page_length ?? 0) ?: config('settings.pagination.perpage.admin'));
            if ($perPage < 1 || $perPage > 200) {
                $perPage = (int) config('settings.pagination.perpage.admin');
            }

            $paginated = $result->orderByRaw('COALESCE(delivered_date, order_date) DESC')
                ->orderBy('id', 'DESC')
                ->paginate($perPage);

            return response()->json([
                'pagination' => generatePaginationData($paginated),
                'data' => $paginated,
                'total_credit_amount' => (float) ($sums->balance ?? 0),
                'totals' => [
                    'total_orders' => (int) ($sums->orders ?? 0),
                    'total_amount' => (float) ($sums->amount ?? 0),
                    'total_paid_amount' => (float) ($sums->paid ?? 0),
                    'total_refund_amount' => (float) ($sums->refund ?? 0),
                    'total_balance_amount' => (float) ($sums->balance ?? 0),
                    'total_credit_amount' => (float) ($sums->balance ?? 0),
                ],
            ]);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }
}
