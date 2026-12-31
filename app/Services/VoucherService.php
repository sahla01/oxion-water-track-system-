<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AutoIncrementMaster;
use App\Models\CommisionTypeMaster;
use App\Models\CommissionHistory;
use App\Models\CommissionMaster;
use App\Models\CommissionPayroll;
use App\Models\CommissionTypeItem;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\FinancialYear;
use App\Models\Incentive;
use App\Models\JournalEntryLine;
use App\Models\OpeningBalance;
use App\Models\Order;

use App\Models\OrderPayment;
use App\Models\Payroll;
use App\Models\Purchase;
use App\Models\PurchasePayment;
use App\Models\SalesReturnPayment;
use App\Models\Supplier;
use App\Models\SupplierOpeningBalance;
use App\Models\Voucher;
use App\Models\VoucherEntry;
use Exception;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VoucherService
{
    protected JournalEntryService $journalEntryService;
    protected PayrollPaymentService $payrollPaymentService;

    public function __construct(
        JournalEntryService $journalEntryService,
        PayrollPaymentService $payrollPaymentService
    ) {
        $this->journalEntryService = $journalEntryService;
        $this->payrollPaymentService = $payrollPaymentService;
    }



    public function voucherStore(Request $request)
    {
        DB::beginTransaction();

        try {

            $sectionDr = json_decode($request->sectionDr, true);
            $sectionCr = json_decode($request->sectionCr, true);

            $accountIds = collect($sectionDr ?? [])
                ->pluck('account_id')
                ->merge(collect($sectionCr ?? [])->pluck('account_id'))
                ->unique()
                ->values();

            if ($accountIds->isEmpty() || Account::active()->whereIn('id', $accountIds)->count() !== $accountIds->count()) {
                throw new \Exception('All voucher accounts must be active.');
            }

            $debitAccountNames = Account::whereIn(
                'id',
                collect($sectionDr)->pluck('account_id')
            )
                ->pluck('name')
                ->implode(', ');

            $request->merge([
                'description' => $debitAccountNames
                    ? $debitAccountNames . ' - ' . ($request->description ?? '')
                    : ($request->description ?? ''),
            ]);
            $voucher = $this->createVoucher($request, $sectionCr);


            $this->createVoucherEntries($voucher->id, $sectionDr, $sectionCr);

            $this->createJournalEntry($voucher, $sectionDr, $sectionCr);

            switch ($request->voucher_type) {

                case 'payment':
                    $this->processPaymentVoucher($voucher, $sectionDr, $sectionCr);
                    break;

                case 'receipt':
                    $this->processReceiptVoucher($voucher, $sectionDr, $sectionCr);
                    break;
            }



            DB::commit();

            return successResponse(
                $voucher->fresh(),
                'Voucher created successfully',
                0,
                200
            );
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 422);
        } catch (\Throwable $e) {

            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    private function createVoucher(Request $request, array $sectionCr)
    {
        $total = collect($sectionCr)->sum('credit_amount');
        $financialYear = FinancialYear::whereDate('start_date', '<=', $request->voucher_date)
            ->whereDate('end_date', '>=', $request->voucher_date)
            ->first();

        // Throw so voucherStore rolls back and reports the message (returning a response
        // here used to surface as an "undefined property" error instead).
        if (!$financialYear) {
            throw new \Exception('No financial year found for the selected date.');
        }
        if ($financialYear->is_closed == 1) {
            throw new \Exception('Financial year closed for the selected date.');
        }

        return Voucher::create([
            'voucher_no'   => $this->genarateVoucherCode($request->voucher_type),
            'voucher_type' => $request->voucher_type,
            'voucher_date' => $request->voucher_date,
            'narration'    => $request->description,
            'amount'       => $total,
            'financial_year_id' => $financialYear->id,
        ]);
    }

    private function createVoucherEntries(int $voucherId, array $sectionDr, array $sectionCr)
    {
        $entries = [];

        foreach ($sectionDr as $row) {

            $entries[] = [
                'voucher_id' => $voucherId,
                'account_id' => $row['account_id'],
                'debit'      => $row['debit_amount'],
                'credit'     => 0,
                'remarks'    => $row['remarks'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach ($sectionCr as $row) {

            $entries[] = [
                'voucher_id' => $voucherId,
                'account_id' => $row['account_id'],
                'debit'      => 0,
                'credit'     => $row['credit_amount'],
                'remarks'    => $row['remarks'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        VoucherEntry::insert($entries);
    }



    // private function processPaymentVoucher(Voucher $voucher, array $sectionDr, array $sectionCr)
    // {


    //     $drAccountIds = array_column($sectionDr, 'account_id');

    //     $drAccounts = Account::select(
    //         'id',
    //         'name',
    //         'reference_id',
    //         'reference_type'
    //     )
    //         ->whereIn('id', $drAccountIds)
    //         ->get();


    //     $balance = collect($sectionDr)->sum('debit_amount');

    //     $totalAmount = collect($sectionCr)->sum('credit_amount');


    //     if ($balance < $totalAmount) {
    //         throw new \Exception("Balance is low, can't create voucher.");
    //     }


    //     foreach ($drAccounts as $drAccount) {

    //         switch ($drAccount->reference_type) {

    //             case 'supplier':
    //                 $this->processSupplierPayment($voucher, $drAccount, $sectionCr, $sectionDr);
    //                 break;

    //             case 'employee':
    //                 $this->settleEmployeePayroll($sectionCr, $drAccount, $sectionDr);
    //                 break;

    //             case 'commission':
    //                 $this->settleCommissionPayroll($sectionCr, $drAccount);
    //                 break;

    //             case 'customer':
    //                 $this->processCustomerPayment($voucher, $drAccount, $sectionCr);
    //                 break;
    //         }
    //     }
    // }


    /**
     * Allocate payment voucher credit rows sequentially across debit rows.
     *
     * @return array<int, array{drRow: array, drAccount: Account, lineNumber: int, allocatedCredits: array}>
     */
    private function allocatePaymentCredits(array $sectionDr, array $sectionCr): array
    {
        $totalDebit = collect($sectionDr)->sum('debit_amount');
        $totalCredit = collect($sectionCr)->sum('credit_amount');

        if (abs($totalDebit - $totalCredit) > 0.01) {
            throw new \Exception(
                "Debit and credit amounts are not balanced."
            );
        }

        $drAccountIds = collect($sectionDr)
            ->pluck('account_id')
            ->unique();

        $drAccounts = Account::select(
            'id',
            'name',
            'reference_id',
            'reference_type'
        )
            ->whereIn('id', $drAccountIds)
            ->get()
            ->keyBy('id');

        $remainingCredits = collect($sectionCr)->map(function ($row) {
            return [
                'account_id' => $row['account_id'],
                'credit_amount' => (float) $row['credit_amount'],
            ];
        })->values()->all();

        $allocations = [];

        foreach ($sectionDr as $drIndex => $drRow) {
            $drAccount = $drAccounts->get($drRow['account_id']);

            if (!$drAccount) {
                throw new \Exception('Debit account not found.');
            }

            $requiredAmount = (float) $drRow['debit_amount'];

            if ($requiredAmount <= 0) {
                continue;
            }

            $allocatedCredits = [];

            foreach ($remainingCredits as &$creditRow) {
                if ($requiredAmount <= 0.001) {
                    break;
                }

                if ($creditRow['credit_amount'] <= 0) {
                    continue;
                }

                $allocatedAmount = min(
                    $requiredAmount,
                    $creditRow['credit_amount']
                );

                $allocatedCredits[] = [
                    'account_id' => $creditRow['account_id'],
                    'credit_amount' => $allocatedAmount,
                ];

                $creditRow['credit_amount'] -= $allocatedAmount;
                $requiredAmount -= $allocatedAmount;
            }

            unset($creditRow);

            if ($requiredAmount > 0.01) {
                throw new \Exception(
                    "Insufficient credit allocation for {$drAccount->name}."
                );
            }

            $allocations[] = [
                'drRow' => $drRow,
                'drAccount' => $drAccount,
                'lineNumber' => $drIndex + 1,
                'allocatedCredits' => $allocatedCredits,
            ];
        }

        return $allocations;
    }

    private function processPaymentVoucher(
        Voucher $voucher,
        array $sectionDr,
        array $sectionCr
    ) {
        foreach ($this->allocatePaymentCredits($sectionDr, $sectionCr) as $item) {
            $drAccount = $item['drAccount'];
            $allocatedCredits = $item['allocatedCredits'];
            $drRow = $item['drRow'];

            // Process only the amount allocated to this debit account.
            switch ($drAccount->reference_type) {

                case 'supplier':

                    $this->processSupplierPayment(
                        $voucher,
                        $drAccount,
                        $allocatedCredits,
                        [$drRow]
                    );

                    break;

                case 'employee':

                    $this->settleEmployeePayroll(
                        $voucher,
                        $allocatedCredits,
                        $drAccount,
                        $drRow,
                        $item['lineNumber']
                    );

                    break;

                case 'commission':

                    $this->settleCommissionPayroll(
                        $allocatedCredits,
                        $drAccount
                    );

                    break;

                case 'customer':

                    $this->processCustomerPayment(
                        $voucher,
                        $drAccount,
                        $allocatedCredits
                    );

                    break;
            }
        }
    }

    public function settleEmployeePayrollsForVoucher(
        Voucher $voucher,
        array $sectionDr,
        array $sectionCr
    ): void {
        foreach ($this->allocatePaymentCredits($sectionDr, $sectionCr) as $item) {
            if ($item['drAccount']->reference_type === 'employee') {
                $this->settleEmployeePayroll(
                    $voucher,
                    $item['allocatedCredits'],
                    $item['drAccount'],
                    $item['drRow'],
                    $item['lineNumber']
                );
            }
        }
    }

    private function processCustomerPayment(Voucher $voucher, Account $drAccount, array $sectionCr)
    {
        $customer = Customer::select('id', 'balance_amount')
            ->findOrFail($drAccount->reference_id);

        $totalAmount = collect($sectionCr)->sum('credit_amount');

        if ($customer->balance_amount < $totalAmount) {
            throw new \Exception("Customer balance is low, can't create voucher.");
        }

        foreach ($sectionCr as $row) {

            $paymentAccount = Account::select(
                'id',
                'name',
                'reference_id',
                'reference_type'
            )->findOrFail($row['account_id']);

            $paymentMode = strtolower($paymentAccount->name);
            $paidAmount  = $row['credit_amount'];

            // 1. Adjust customer opening balance first
            $paidAmount = $this->settleCustomerOpeningBalancePaidAmount(
                $customer,
                $voucher,
                $paymentMode,
                $paidAmount
            );

            // 2. If balance remains, adjust pending purchases
            if ($paidAmount > 0) {

                $this->settleCustomerSales(
                    $customer,
                    $voucher,
                    $paymentMode,
                    $paidAmount
                );
            }
        }
    }

    // private function processSupplierPayment(Voucher $voucher, Account $drAccount, array $sectionCr, array $sectionDr)
    // {
    //     $supplier = Supplier::select('id', 'balance')
    //         ->findOrFail($drAccount->reference_id);

    //     $totalAmount = 0;
    //     // $totalAmount = collect($sectionCr)->sum('credit_amount');
    //     foreach ($sectionDr as $row) {
    //         $account = Account::find($row['account_id']);
    //         if ($account->reference_type == 'supplier' && $account->reference_id == $supplier->id) {
    //             $totalAmount += $row['debit_amount'];
    //         }
    //     }

    //     if ($supplier->balance < $totalAmount) {
    //         throw new \Exception("Supplier balance is low, can't create voucher.");
    //     }

    //     foreach ($sectionCr as $row) {

    //         $paymentAccount = Account::select(
    //             'id',
    //             'name',
    //             'reference_id',
    //             'reference_type'
    //         )->findOrFail($row['account_id']);

    //         $paymentMode = strtolower($paymentAccount->name);
    //         // $paidAmount  = $row['credit_amount'];


    //         // 1. Adjust supplier opening balance first
    //         $paidAmount = $this->settleSupplierOpeningBalance(
    //             $supplier,
    //             $voucher,
    //             $paymentMode,
    //             $totalAmount
    //         );

    //         // 2. If balance remains, adjust pending purchases
    //         if ($paidAmount > 0) {

    //             $this->settleSupplierPurchases(
    //                 $supplier,
    //                 $voucher,
    //                 $paymentMode,
    //                 $paidAmount
    //             );
    //         }
    //     }
    // }

    private function processSupplierPayment(
        Voucher $voucher,
        Account $drAccount,
        array $sectionCr,
        array $sectionDr
    ) {
        $supplier = Supplier::findOrFail($drAccount->reference_id);

        // This should represent only this supplier's debit amount.
        $totalAmount = collect($sectionDr)->sum(function ($row) {
            return (float) ($row['debit_amount'] ?? 0);
        });

        if ($totalAmount <= 0) {
            throw new \Exception('Invalid supplier payment amount.');
        }

        if ((float) $supplier->balance < $totalAmount) {
            throw new \Exception("Supplier balance is low, can't create voucher.");
        }

        $allocatedTotal = 0;

        foreach ($sectionCr as $row) {
            $paidAmount = (float) ($row['credit_amount'] ?? 0);

            if ($paidAmount <= 0) {
                continue;
            }

            $paymentAccount = Account::select('id', 'name')
                ->findOrFail($row['account_id']);

            $paymentMode = strtolower($paymentAccount->name);

            // Settle opening balance first.
            $remainingAmount = $this->settleSupplierOpeningBalance(
                $supplier,
                $voucher,
                $paymentMode,
                $paidAmount
            );

            // Settle pending purchases with the remaining amount.
            if ($remainingAmount > 0) {
                $remainingAmount = $this->settleSupplierPurchases(
                    $supplier,
                    $voucher,
                    $paymentMode,
                    $remainingAmount
                );
            }

            // if ($remainingAmount > 0.01) {
            //     throw new \Exception(
            //         "Unable to allocate the full supplier payment. Remaining amount: {$remainingAmount}"
            //     );
            // }

            $allocatedTotal += $paidAmount;
        }

        if (abs($allocatedTotal - $totalAmount) > 0.01) {
            throw new \Exception('Supplier debit amount and allocated credit amount do not match.');
        }
    }
    // private function settleCustomerOpeningBalancePaidAmount(Customer $customer, Voucher $voucher, string $paymentMode, float $paidAmount)
    // {
    //     // Implementation for settling customer opening balance paid amount
    //     $opening_balance = 0;
    //     $openeing_total_amount = OpeningBalance::where('customer_id', $customer->id)
    //         ->sum('amount');

    //     $openeing_paid_amount = OpeningBalance::where('customer_id', $customer->id)
    //         ->sum('paid_amount');

    //     $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
    //         ->whereDate('end_date', '>=', $voucher->voucher_date)
    //         ->first();

    //     if (!$financialYear) {
    //         // throw new Exception('No financial year found for the selected date.');
    //         DB::rollBack();
    //         return errorResponse(null, 'No financial year found for the selected date.', 500);
    //     }
    //     if ($financialYear->is_closed == 1) {
    //         DB::rollBack();
    //         return errorResponse(null, 'Financial year closed for the selected date.', 500);
    //     }
    //     $opening_balance = $openeing_total_amount - $openeing_paid_amount;

    //     if ($opening_balance > 0) {

    //         $applied = min($paidAmount, $opening_balance);


    //         // Update Opening Balance
    //         OpeningBalance::where('customer_id', $customer->id)
    //             ->increment('paid_amount', $applied);


    //         OrderPayment::create([

    //             'total_amount' => $customer->balance_amount,
    //             'paid_amount' => $applied,
    //             'balance_amount' => $customer->balance_amount - $applied,
    //             'user_id' => 1,
    //             'collected_by' => 1,
    //             'customer_id' => $customer->id,
    //             'payment_mode' => $paymentMode,
    //             'type' => "opening_balance",
    //             'created_by'   => $userId ?? 1,
    //             'payment_date' => $voucher->voucher_date,
    //             'description' => $voucher->description,

    //             'financial_year_id' => $financialYear->id,
    //             'journal_entry_id' => $voucher->journal_entry_id ?? null,
    //         ]);


    //         $customer->balance_amount -= $applied;
    //         $customer->save();
    //         $paidAmount -= $applied;
    //     }
    //     return $paidAmount;
    // }

    // private function settleSupplierOpeningBalance(
    //     Supplier $supplier,
    //     Voucher $voucher,
    //     string $paymentMode,
    //     float $paidAmount
    // ) {
    //     $opening_balance = 0;
    //     $openeing_total_amount = SupplierOpeningBalance::where('supplier_id', $supplier->id)
    //         ->sum('amount');

    //     $openeing_paid_amount = SupplierOpeningBalance::where('supplier_id', $supplier->id)
    //         ->sum('paid_amount');

    //     $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
    //         ->whereDate('end_date', '>=', $voucher->voucher_date)
    //         ->first();

    //     if (!$financialYear) {
    //         // throw new Exception('No financial year found for the selected date.');
    //         DB::rollBack();
    //         return errorResponse(null, 'No financial year found for the selected date.', 500);
    //     }
    //     if ($financialYear->is_closed == 1) {
    //         DB::rollBack();
    //         return errorResponse(null, 'Financial year closed for the selected date.', 500);
    //     }
    //     $opening_balance = $openeing_total_amount - $openeing_paid_amount;

    //     if ($opening_balance > 0) {

    //         $applied = min($paidAmount, $opening_balance);


    //         // Update Opening Balance
    //         SupplierOpeningBalance::where('supplier_id', $supplier->id)
    //             ->increment('paid_amount', $applied);


    //         PurchasePayment::create([

    //             'amount_taken' => $applied,
    //             'supplier_id' => $supplier->id,
    //             'payment_mode' => $paymentMode,
    //             'created_by'   => $userId ?? 1,
    //             'payment_date' => $voucher->voucher_date,
    //             'description' => $voucher->description,
    //             'type' => 'opening_balance',
    //             'financial_year_id' => $financialYear->id,
    //             'journal_entry_id' => $voucher->journal_entry_id ?? null,
    //         ]);

    //         $supplier->balance -= $applied;
    //         $supplier->save();
    //         $paidAmount -= $applied;
    //     }
    //     return $paidAmount;
    // }
    // private function settleSupplierPurchases(
    //     Supplier $supplier,
    //     Voucher $voucher,
    //     string $paymentMode,
    //     float $paidAmount
    // ) {
    //     $purchases = Purchase::where('supplier_id', $supplier->id)
    //         ->where('payment_status', 'pending')
    //         ->orderBy('created_at', 'asc')
    //         ->get();
    //     $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
    //         ->whereDate('end_date', '>=', $voucher->voucher_date)
    //         ->first();

    //     if (!$financialYear) {
    //         // throw new Exception('No financial year found for the selected date.');
    //         DB::rollBack();
    //         return errorResponse(null, 'No financial year found for the selected date.', 500);
    //     }
    //     if ($financialYear->is_closed == 1) {
    //         DB::rollBack();
    //         return errorResponse(null, 'Financial year closed for the selected date.', 500);
    //     }

    //     foreach ($purchases as $purchase) {
    //         if ($paidAmount <= 0) break;

    //         $remaining = $purchase->total - $purchase->payment_total;

    //         if ($paidAmount >= $remaining) {
    //             // Full payment
    //             $purchase->payment_total += $remaining;
    //             $purchase->payment_status = 'completed';
    //             $appliedAmount = $remaining;
    //             $paidAmount -= $remaining;
    //         } else {
    //             // Partial payment
    //             $purchase->payment_total += $paidAmount;
    //             $purchase->payment_status = 'pending';
    //             $appliedAmount = $paidAmount;
    //             $paidAmount = 0;
    //         }

    //         $purchase->save();

    //         // 3. Record in purchase_payments
    //         PurchasePayment::create([
    //             'purchase_id'  => $purchase->id,
    //             'supplier_id'  => $supplier->id,
    //             'amount_taken' => $appliedAmount,
    //             'payment_mode' => $paymentMode,
    //             'created_by'   => $userId ?? 1,
    //             'payment_date' => $voucher->voucher_date,
    //             'description' => $voucher->description,
    //             'financial_year_id' => $financialYear->id,
    //             'journal_entry_id' => $voucher->journal_entry_id ?? null,
    //         ]);
    //         $supplier->balance -= $appliedAmount;
    //         $supplier->save();
    //         $paidAmount -= $appliedAmount;
    //     }

    //     return;
    // }

    private function settleSupplierOpeningBalance(
        Supplier $supplier,
        Voucher $voucher,
        string $paymentMode,
        float $paidAmount
    ) {
        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
            ->whereDate('end_date', '>=', $voucher->voucher_date)
            ->first();

        if (!$financialYear) {
            throw new \Exception('No financial year found for the selected date.');
        }

        if ($financialYear->is_closed == 1) {
            throw new \Exception('Financial year closed for the selected date.');
        }

        $openingBalances = SupplierOpeningBalance::where('supplier_id', $supplier->id)
            ->orderBy('id')
            ->get();

        $openingDue = $openingBalances->sum(function ($opening) {
            return max(0, (float) $opening->amount - (float) $opening->paid_amount);
        });

        $amountToApply = min($paidAmount, $openingDue);

        if ($amountToApply <= 0) {
            return $paidAmount;
        }

        $remaining = $amountToApply;

        foreach ($openingBalances as $opening) {
            if ($remaining <= 0) {
                break;
            }

            $due = max(
                0,
                (float) $opening->amount - (float) $opening->paid_amount
            );

            if ($due <= 0) {
                continue;
            }

            $applied = min($remaining, $due);

            $opening->paid_amount += $applied;
            $opening->save();

            $remaining -= $applied;
        }

        PurchasePayment::create([
            'amount_taken' => $amountToApply,
            'supplier_id' => $supplier->id,
            'payment_mode' => $paymentMode,
            'created_by' => Auth::id() ?? 1,
            'payment_date' => $voucher->voucher_date,
            'description' => $voucher->getAttribute('description')
                ?? $voucher->getAttribute('narration'),
            'type' => 'opening_balance',
            'financial_year_id' => $financialYear->id,
            'journal_entry_id' => $voucher->journal_entry_id ?? null,
        ]);

        $supplier->balance -= $amountToApply;
        $supplier->save();

        return $paidAmount - $amountToApply;
    }
    private function settleSupplierPurchases(
        Supplier $supplier,
        Voucher $voucher,
        string $paymentMode,
        float $paidAmount
    ) {
        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
            ->whereDate('end_date', '>=', $voucher->voucher_date)
            ->first();

        if (!$financialYear) {
            throw new \Exception('No financial year found for the selected date.');
        }

        if ($financialYear->is_closed == 1) {
            throw new \Exception('Financial year closed for the selected date.');
        }

        $purchases = Purchase::where('supplier_id', $supplier->id)
            ->whereIn('payment_status', ['pending', 'partial'])
            ->orderBy('created_at', 'asc')
            ->get();

        foreach ($purchases as $purchase) {
            if ($paidAmount <= 0) {
                break;
            }

            $remainingDue = max(
                0,
                (float) $purchase->total - (float) $purchase->payment_total
            );

            if ($remainingDue <= 0) {
                continue;
            }

            $appliedAmount = min($paidAmount, $remainingDue);

            $purchase->payment_total += $appliedAmount;
            $purchase->balance_amount = max(0, (float) $purchase->total - (float) $purchase->payment_total);

            $purchase->payment_status =
                $purchase->payment_total >= $purchase->total
                ? 'completed'
                : 'partial';

            $purchase->save();

            PurchasePayment::create([
                'purchase_id' => $purchase->id,
                'supplier_id' => $supplier->id,
                'amount_taken' => $appliedAmount,
                'payment_mode' => $paymentMode,
                'created_by' => Auth::id() ?? 1,
                'payment_date' => $voucher->voucher_date,
                'description' => $voucher->getAttribute('description')
                    ?? $voucher->getAttribute('narration'),
                'financial_year_id' => $financialYear->id,
                'journal_entry_id' => $voucher->journal_entry_id ?? null,
            ]);

            $supplier->balance -= $appliedAmount;
            $supplier->save();

            // Deduct only once.
            $paidAmount -= $appliedAmount;
        }

        return $paidAmount;
    }
    private function settleCustomerSales(
        Customer $customer,
        Voucher $voucher,
        string $paymentMode,
        float $paidAmount
    ) {
        $sales = Order::where('customer_id', $customer->id)
            ->where('payment_status', 'Partial')
            ->where('order_status', 'delivered')
            ->where('is_outside', 0)
            ->orderBy('created_at', 'asc')
            ->get();
        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
            ->whereDate('end_date', '>=', $voucher->voucher_date)
            ->first();

        if (!$financialYear) {
            // throw new Exception('No financial year found for the selected date.');
            DB::rollBack();
            return errorResponse(null, 'No financial year found for the selected date.', 500);
        }
        if ($financialYear->is_closed == 1) {
            DB::rollBack();
            return errorResponse(null, 'Financial year closed for the selected date.', 500);
        }
        foreach ($sales as $sale) {
            if ($paidAmount <= 0) break;

            $remaining = $sale->balance_amount;

            if ($paidAmount >= $remaining) {
                // Full payment
                $sale->paid_amount += $remaining;
                $sale->payment_status = 'completed';
                $appliedAmount = $remaining;
                $paidAmount -= $remaining;
            } else {
                // Partial payment
                $sale->paid_amount += $paidAmount;
                $sale->payment_status = 'pending';
                $appliedAmount = $paidAmount;
                $paidAmount = 0;
            }

            $sale->save();

            // 3. Record in sale_payments
            OrderPayment::create([
                'order_id'  => $sale->id,
                'customer_id'  => $customer->id,
                'total_amount' => $sale->total_amount,
                'paid_amount' => $appliedAmount,
                'payment_mode' => $paymentMode,
                'created_by'   => $userId ?? 1,
                'balance_amount' => $sale->total_amount - $appliedAmount,
                'payment_date' => $voucher->voucher_date,
                'description' => $voucher->description,
                'financial_year_id' => $financialYear->id,
                'journal_entry_id' => $voucher->journal_entry_id ?? null,
                'user_id' => $userId ?? 1,
                'collected_by' => $userId ?? 1,
            ]);


            $customer->balance -= $appliedAmount;
            $customer->save();
            $paidAmount -= $appliedAmount;
        }

        return;
    }

    // private function settleEmployeePayroll(array $sectionCr, Account $drAccount, array $sectionDr)
    // {


    //     $employeeSalaryPayroll = Payroll::select('id', 'employee_id', 'net_salary')->where('employee_id', $drAccount->reference_id)->first();

    //     $totalAmount = 0;
    //     // $totalAmount = collect($sectionCr)->sum('credit_amount');
    //     foreach ($sectionDr as $row) {

    //         $account = Account::find($row['account_id']);
    //         if ($account->reference_type == 'employee' && $account->reference_id == $employeeSalaryPayroll->employee_id) {
    //             $totalAmount += $row['debit_amount'];
    //         } else {
    //             continue;
    //         }
    //     }


    //     foreach ($sectionCr as $row) {

    //         $pendingPayrolls = Payroll::whereIn('status', ['draft', 'partial'])
    //             ->where('employee_id', $drAccount->reference_id)
    //             ->with(['user', 'employee'])
    //             ->get();

    //         foreach ($pendingPayrolls as $payroll) {

    //             if ($paidAmount <= 0) {
    //                 break;
    //             }
    //             $remaining = $payroll->net_salary - $paidAmount;


    //             if ($remaining > 0) {
    //                 $payroll->status = 'partial';
    //                 $payroll->net_salary -= $paidAmount;
    //                 $payroll->save();
    //                 $paidAmount -= $remaining;
    //             } else {
    //                 $payroll->status = 'paid';
    //                 $payroll->save();
    //                 $paidAmount = (-1) * $remaining;
    //             }
    //         }
    //     }
    // }

    // private function settleCommissionPayroll(array $sectionCr, Account $drAccount)
    // {

    //     foreach ($sectionCr as $row) {
    //         $paidAmount = $row['credit_amount'];

    //         $pendingPayrolls = CommissionPayroll::whereIn('status', ['draft', 'partial'])
    //             ->where('employee_id', $drAccount->reference_id)
    //             ->with(['user', 'employee'])
    //             ->get();

    //         foreach ($pendingPayrolls as $payroll) {
    //             if ($paidAmount <= 0) {
    //                 break;
    //             }
    //             $remaining = $payroll->commission - $paidAmount;


    //             if ($remaining > 0) {
    //                 $payroll->status = 'partial';
    //                 $payroll->commission -= $paidAmount;
    //                 $payroll->save();
    //                 $paidAmount -= $remaining;
    //             } else {
    //                 $payroll->status = 'paid';
    //                 $payroll->save();
    //                 $paidAmount = (-1) * $remaining;
    //             }
    //         }
    //     }
    // }

    private function settleEmployeePayroll(
        Voucher $voucher,
        array $allocatedCredits,
        Account $drAccount,
        array $drRow,
        int $debitLineNumber
    ) {
        $totalAmount = round((float) ($drRow['debit_amount'] ?? 0), 2);
        if ($totalAmount <= 0) {
            return;
        }

        $pendingPayrolls = Payroll::whereIn('status', ['draft', 'approved', 'partial'])
            ->where('employee_id', $drAccount->reference_id)
            ->orderBy('year')
            ->orderBy('month')
            ->orderBy('id')
            ->lockForUpdate()
            ->get();

        $existingPaidAmounts = $this->payrollPaymentService->getPaidAmountsByPayrollIds(
            $pendingPayrolls->pluck('id')->all()
        );

        $creditAccountIds = collect($allocatedCredits)
            ->pluck('account_id')
            ->filter()
            ->unique()
            ->values();
        $creditAccounts = Account::whereIn('id', $creditAccountIds)->get()->keyBy('id');

        $modeParts = collect($allocatedCredits)
            ->filter(fn($row) => (float) ($row['credit_amount'] ?? 0) > 0)
            ->map(function ($row) use ($creditAccounts) {
                $accountName = $creditAccounts->get($row['account_id'])?->name ?? 'cash';

                return [
                    'mode' => strtolower($accountName),
                    'amount' => round((float) $row['credit_amount'], 2),
                ];
            })
            ->values();

        $paymentModeSummary = $modeParts->count() > 1
            ? $modeParts->map(fn($p) => $p['mode'] . ': ' . number_format($p['amount'], 2, '.', ''))->implode(', ')
            : ($modeParts->first()['mode'] ?? null);

        $remainingToAllocate = $totalAmount;
        $allocations = [];

        foreach ($pendingPayrolls as $payroll) {
            if ($remainingToAllocate <= 0.009) {
                break;
            }

            $alreadyPaid = (float) ($existingPaidAmounts[$payroll->id] ?? 0);
            $remainingDue = round(max(0, (float) $payroll->net_salary - $alreadyPaid), 2);

            if ($remainingDue <= 0) {
                continue;
            }

            $appliedAmount = round(min($remainingToAllocate, $remainingDue), 2);
            if ($appliedAmount <= 0) {
                continue;
            }

            $newPaidAmount = round($alreadyPaid + $appliedAmount, 2);
            $newRemainingAmount = round(max(0, (float) $payroll->net_salary - $newPaidAmount), 2);

            $payroll->status = $newRemainingAmount === 0.0 ? 'paid' : 'partial';
            $payroll->payment_date = $voucher->voucher_date;
            if ($paymentModeSummary) {
                $payroll->payment_mode = $paymentModeSummary;
            }
            $payroll->approved_by = $payroll->approved_by ?? Auth::id();
            $payroll->save();

            $allocations[] = [
                'payroll_id' => $payroll->id,
                'amount' => $appliedAmount,
            ];

            $remainingToAllocate = round($remainingToAllocate - $appliedAmount, 2);
        }

        if ($remainingToAllocate > 0.01) {
            throw new \Exception(
                "Employee payroll payment exceeds the pending payroll amount. Unallocated: {$remainingToAllocate}"
            );
        }

        if (!empty($allocations) && $voucher->journal_entry_id) {
            $journalLine = JournalEntryLine::where('journal_entry_id', $voucher->journal_entry_id)
                ->where('type', 'debit')
                ->where('account_id', $drAccount->id)
                ->where('line_number', $debitLineNumber)
                ->first();

            if (!$journalLine) {
                $journalLine = JournalEntryLine::where('journal_entry_id', $voucher->journal_entry_id)
                    ->where('type', 'debit')
                    ->where('account_id', $drAccount->id)
                    ->first();
            }

            if ($journalLine) {
                $metadata = is_array($journalLine->metadata) ? $journalLine->metadata : [];
                $metadata['payroll_allocations'] = $allocations;
                $journalLine->metadata = $metadata;
                $journalLine->save();
            }
        }
    }
    private function settleCommissionPayroll(
        array $sectionCr,
        Account $drAccount
    ) {
        $pendingPayrolls = CommissionPayroll::whereIn('status', ['draft', 'partial'])
            ->where('employee_id', $drAccount->reference_id)
            ->orderBy('id')
            ->get();

        foreach ($sectionCr as $row) {
            $paidAmount = (float) ($row['credit_amount'] ?? 0);

            if ($paidAmount <= 0) {
                continue;
            }

            foreach ($pendingPayrolls as $payroll) {
                if ($paidAmount <= 0) {
                    break;
                }

                $remainingDue = (float) $payroll->commission;
                if ($remainingDue <= 0) {
                    continue;
                }


                $payroll->status = $remainingDue >= $payroll->commission
                    ? 'paid'
                    : 'draft';

                $payroll->save();

                $paidAmount -= $remainingDue;
            }

            if ($paidAmount > 0.01) {
                throw new \Exception(
                    "Commission payment exceeds the pending commission amount. Unallocated: {$paidAmount}"
                );
            }
        }
    }

    private function settleCustomerOpeningBalancePaidAmount(
        Customer $customer,
        Voucher $voucher,
        string $paymentMode,
        float $paidAmount
    ) {
        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
            ->whereDate('end_date', '>=', $voucher->voucher_date)
            ->first();

        if (!$financialYear) {
            throw new \Exception('No financial year found for the selected date.');
        }

        if ($financialYear->is_closed == 1) {
            throw new \Exception('Financial year closed for the selected date.');
        }

        $openingBalances = OpeningBalance::where('customer_id', $customer->id)
            ->orderBy('id')
            ->get();

        $openingDue = $openingBalances->sum(function ($opening) {
            return max(0, (float) $opening->amount - (float) $opening->paid_amount);
        });

        $amountToApply = min($paidAmount, $openingDue);

        if ($amountToApply <= 0) {
            return $paidAmount;
        }

        $remaining = $amountToApply;

        foreach ($openingBalances as $opening) {
            if ($remaining <= 0) {
                break;
            }

            $due = max(
                0,
                (float) $opening->amount - (float) $opening->paid_amount
            );

            if ($due <= 0) {
                continue;
            }

            $applied = min($remaining, $due);

            $opening->paid_amount += $applied;
            $opening->save();

            $remaining -= $applied;
        }

        OrderPayment::create([
            'total_amount' => $customer->balance_amount,
            'paid_amount' => $amountToApply,
            'balance_amount' => $customer->balance_amount - $amountToApply,
            'user_id' => Auth::id() ?? 1,
            'collected_by' => Auth::id() ?? 1,
            'customer_id' => $customer->id,
            'payment_mode' => $paymentMode,
            'type' => 'opening_balance',
            'created_by' => Auth::id() ?? 1,
            'payment_date' => $voucher->voucher_date,
            'description' => $voucher->getAttribute('description')
                ?? $voucher->getAttribute('narration'),
            'financial_year_id' => $financialYear->id,
            'journal_entry_id' => $voucher->journal_entry_id ?? null,
        ]);

        $customer->balance_amount -= $amountToApply;
        $customer->save();

        return $paidAmount - $amountToApply;
    }
    // private function processReceiptVoucher(Voucher $voucher, array $sectionDr, array $sectionCr)
    // {


    //     $crAccountIds = array_column($sectionCr, 'account_id');

    //     $crAccounts = Account::select(
    //         'id',
    //         'name',
    //         'reference_id',
    //         'reference_type'
    //     )
    //         ->whereIn('id', $crAccountIds)
    //         ->get();


    //     $balance = collect($sectionCr)->sum('debit_amount');

    //     $totalAmount = collect($sectionDr)->sum('credit_amount');

    //     if ($balance < $totalAmount) {
    //         throw new \Exception("Balance is low, can't create voucher.");
    //     }


    //     foreach ($crAccounts as $crAccount) {

    //         if ($crAccount->reference_type == 'customer') {

    //             $this->processCustomerReceipt($voucher, $crAccount, $sectionDr, $sectionCr);
    //         } else continue;
    //     }
    // }

    private function processReceiptVoucher(
        Voucher $voucher,
        array $sectionDr,
        array $sectionCr
    ) {
        $totalDebit = collect($sectionDr)->sum('debit_amount');
        $totalCredit = collect($sectionCr)->sum('credit_amount');

        if (abs($totalDebit - $totalCredit) > 0.01) {
            throw new \Exception('Debit and credit amounts do not match.');
        }

        // Keep track of the remaining debit amounts.
        $remainingDebits = array_values($sectionDr);

        foreach ($sectionCr as $crRow) {

            $crAccount = Account::select(
                'id',
                'name',
                'reference_id',
                'reference_type'
            )->findOrFail($crRow['account_id']);

            // Only customer accounts need receipt processing.
            if ($crAccount->reference_type !== 'customer') {
                continue;
            }

            $customerAmount = (float) $crRow['credit_amount'];

            $allocatedDebits = [];
            $remainingAmount = $customerAmount;

            // Allocate debit payment accounts to this customer.
            foreach ($remainingDebits as $index => $drRow) {

                if ($remainingAmount <= 0.01) {
                    break;
                }

                $availableAmount = (float) $drRow['debit_amount'];

                if ($availableAmount <= 0.01) {
                    continue;
                }

                $appliedAmount = min($remainingAmount, $availableAmount);

                $allocatedDebits[] = [
                    'account_id' => $drRow['account_id'],
                    'debit_amount' => $appliedAmount,
                ];

                // Reduce the available debit amount.
                $remainingDebits[$index]['debit_amount'] -= $appliedAmount;

                $remainingAmount -= $appliedAmount;
            }

            if ($remainingAmount > 0.01) {
                throw new \Exception(
                    "Insufficient debit allocation for customer account: {$crAccount->name}"
                );
            }

            $this->processCustomerReceipt(
                $voucher,
                $crAccount,
                $allocatedDebits,
                $crRow
            );
        }
    }
    private function createJournalEntry(Voucher $voucher, array $sectionDr, array $sectionCr)
    {
        $journalEntry = $this->journalEntryService->createVoucherEntry([
            'date' => $voucher->voucher_date,
            'reference_type' => Voucher::class,
            'reference_id' => $voucher->id,
            'description' => $voucher->narration,
            'user_id' => Auth::id(),
            'sectionDr' => $sectionDr,
            'sectionCr' => $sectionCr,
            'voucher_no' => $voucher->voucher_no,
            'voucher_type' => $voucher->voucher_type,
            'voucher_description' => $voucher->narration,
        ]);



        if (!$journalEntry) {
            throw new \Exception('Failed to create journal entry for the voucher.');
        }

        $voucher->update([
            'journal_entry_id' => $journalEntry->id
        ]);
    }

    // private function processCustomerReceipt(
    //     Voucher $voucher,
    //     Account $customerAccount,
    //     array $sectionDr,
    //     array $sectionCr
    // ) {
    //     $customer = Customer::select(
    //         'id',
    //         'customer_name',
    //         'balance_amount'
    //     )->findOrFail($customerAccount->reference_id);


    //     $totalAmount = 0;

    //     foreach ($sectionCr as $cr) {
    //         if ($cr['account_id'] == $customerAccount->id) {
    //             $totalAmount += $cr['credit_amount'];
    //         }
    //     }


    //     if ($customer->balance_amount < $totalAmount) {
    //         throw new \Exception("Customer has no credit, can't create voucher.");
    //     }


    //     // 1. Adjust customer opening balance
    //     $paidAmount = $this->settleCustomerOpeningBalance(
    //         $customer,
    //         $voucher,
    //         $totalAmount
    //     );

    //     $remainingAmount = $totalAmount - $paidAmount;

    //     // 2. Adjust previous pending orders
    //     if ($remainingAmount > 0) {
    //         $this->settleCustomerPreviousOrders(
    //             $customer,
    //             $voucher,
    //             $sectionDr,
    //             $remainingAmount
    //         );
    //     }
    // }


    private function processCustomerReceipt(
        Voucher $voucher,
        Account $customerAccount,
        array $sectionDr,
        array $crRow
    ) {
        $customer = Customer::select(
            'id',
            'customer_name',
            'balance_amount'
        )->findOrFail($customerAccount->reference_id);

        $totalAmount = (float) $crRow['credit_amount'];

        if ($totalAmount <= 0) {
            throw new \Exception('Invalid customer receipt amount.');
        }

        if ((float) $customer->balance_amount < $totalAmount) {
            throw new \Exception(
                "Customer has insufficient outstanding balance, can't create voucher."
            );
        }

        // 1. Settle opening balance.
        // Returns the remaining debit payment breakdown.
        $remainingDebits = $this->settleCustomerOpeningBalance(
            $customer,
            $voucher,
            $sectionDr
        );

        // 2. Settle previous pending orders.
        if (!empty($remainingDebits)) {
            $remainingDebits = $this->settleCustomerPreviousOrders(
                $customer,
                $voucher,
                $remainingDebits
            );
        }

        // Any remaining amount means the receipt could not be allocated.
        $unallocatedAmount = collect($remainingDebits)->sum('debit_amount');

        if ($unallocatedAmount > 0.01) {
            throw new \Exception(
                "Unable to allocate the complete customer receipt. Remaining amount: {$unallocatedAmount}"
            );
        }

        $this->recordCustomerVoucherSalesReturnPayment(
            $customer,
            $voucher,
            $sectionDr
        );
    }

    private function recordCustomerVoucherSalesReturnPayment(
        Customer $customer,
        Voucher $voucher,
        array $sectionDr
    ): void {
        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
            ->whereDate('end_date', '>=', $voucher->voucher_date)
            ->first();

        foreach ($sectionDr as $drRow) {
            $amount = round((float) ($drRow['debit_amount'] ?? 0), 2);
            if ($amount <= 0) {
                continue;
            }

            $receivedAccount = Account::select('id', 'name')
                ->find($drRow['account_id'] ?? null);

            SalesReturnPayment::create([
                'sales_return_id' => null,
                'order_id' => null,
                'customer_id' => $customer->id,
                'financial_year_id' => $financialYear?->id,
                'user_id' => Auth::id() ?? 1,
                'refund_amount' => $amount,
                'refund_mode' => strtolower($receivedAccount?->name ?? 'cash'),
                'refund_date' => $voucher->voucher_date,
                'description' => $voucher->getAttribute('description')
                    ?? $voucher->getAttribute('narration'),
                'is_accounted' => 1,
            ]);
        }
    }
    // private function settleCustomerOpeningBalance(
    //     Customer $customer,
    //     Voucher $voucher,
    //     array $totalAmount
    // ) {
    //     $remainingAmount = $totalAmount;

    //     $opening_balance = 0;
    //     $openeing_total_amount = OpeningBalance::where('customer_id', $customer->id)
    //         ->sum('amount');

    //     $openeing_paid_amount = OpeningBalance::where('customer_id', $customer->id)
    //         ->sum('paid_amount');


    //     $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
    //         ->whereDate('end_date', '>=', $voucher->voucher_date)
    //         ->first();

    //     if (!$financialYear) {
    //         // throw new Exception('No financial year found for the selected date.');
    //         DB::rollBack();
    //         return errorResponse(null, 'No financial year found for the selected date.', 500);
    //     }
    //     if ($financialYear->is_closed == 1) {
    //         DB::rollBack();
    //         return errorResponse(null, 'Financial year closed for the selected date.', 500);
    //     }
    //     $opening_balance = $openeing_total_amount - $openeing_paid_amount;

    //     $paidAmount = 0;

    //     if ($opening_balance > 0) {
    //         foreach ($sectionDr as $row) {

    //             $paymentAccount = Account::select('id', 'name', 'reference_id', 'reference_type')
    //                 ->find($row['account_id']);

    //             $paymentMode = strtolower($paymentAccount->name);
    //             $paidAmount = $row['debit_amount'];

    //             // foreach ($paymentBreakdown as $key => &$payment) {
    //             if ($paidAmount <= 0) continue;

    //             $applied = min($paidAmount, $opening_balance);

    //             // Update Opening Balance
    //             OpeningBalance::where('customer_id', $customer->id)
    //                 ->increment('paid_amount', $applied);


    //             OrderPayment::create([
    //                 // 'order_id' => $prevOrder->id,
    //                 'customer_id' => $customer->id,
    //                 'user_id' => 1,
    //                 'collected_by' => 1,
    //                 'total_amount' => $customer->balance_amount,
    //                 'paid_amount' => $applied,
    //                 'balance_amount' => $customer->balance_amount - $applied,
    //                 'type' => "opening_balance",
    //                 'payment_mode' => $paymentMode, // or "Adjustment"
    //                 'payment_date' => $voucher->voucher_date ?? now(),
    //                 'description' => $voucher->description,
    //                 'financial_year_id'  => $financialYear->id,
    //             ]);

    //             $customer->balance_amount -= $applied;
    //             $customer->save();

    //             Log::info('OPENING BALANCE PAYMENT APPLIED', [
    //                 'applied_amount' => $applied,
    //                 'new_balance' => $customer->balance_amount
    //             ]);


    //             $opening_balance -= $applied;
    //             $paidAmount -= $applied;
    //         }
    //     }
    //     return $paidAmount;
    // }

    private function settleCustomerOpeningBalance(
        Customer $customer,
        Voucher $voucher,
        array $sectionDr
    ) {
        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
            ->whereDate('end_date', '>=', $voucher->voucher_date)
            ->first();

        if (!$financialYear) {
            throw new \Exception('No financial year found for the selected date.');
        }

        if ($financialYear->is_closed == 1) {
            throw new \Exception('Financial year closed for the selected date.');
        }

        $openingBalances = OpeningBalance::where('customer_id', $customer->id)
            ->orderBy('id')
            ->get();

        foreach ($sectionDr as $index => $drRow) {

            $paidAmount = (float) $drRow['debit_amount'];

            if ($paidAmount <= 0.01) {
                continue;
            }

            $paymentAccount = Account::select('id', 'name')
                ->findOrFail($drRow['account_id']);

            $paymentMode = strtolower($paymentAccount->name);

            $appliedTotal = 0;

            foreach ($openingBalances as $opening) {

                if ($paidAmount <= 0.01) {
                    break;
                }

                $openingDue = max(
                    0,
                    (float) $opening->amount - (float) $opening->paid_amount
                );

                if ($openingDue <= 0.01) {
                    continue;
                }

                $applied = min($paidAmount, $openingDue);

                $opening->paid_amount += $applied;
                $opening->save();

                $paidAmount -= $applied;
                $appliedTotal += $applied;
            }

            if ($appliedTotal > 0) {

                $customerBalanceBefore = (float) $customer->balance_amount;

                OrderPayment::create([
                    'customer_id' => $customer->id,
                    'user_id' => Auth::id() ?? 1,
                    'collected_by' => Auth::id() ?? 1,
                    'total_amount' => $customerBalanceBefore,
                    'paid_amount' => $appliedTotal,
                    'balance_amount' => $customerBalanceBefore - $appliedTotal,
                    'type' => 'opening_balance',
                    'payment_mode' => $paymentMode,
                    'payment_date' => $voucher->voucher_date,
                    'description' => $voucher->getAttribute('description')
                        ?? $voucher->getAttribute('narration'),
                    'financial_year_id' => $financialYear->id,
                    'journal_entry_id' => $voucher->journal_entry_id ?? null,
                    'created_by' => Auth::id() ?? 1,
                ]);

                $customer->balance_amount -= $appliedTotal;
                $customer->save();
            }

            // Update the debit breakdown with the remaining amount.
            $sectionDr[$index]['debit_amount'] = $paidAmount;
        }

        return $sectionDr;
    }
    // private function settleCustomerPreviousOrders(
    //     Customer $customer,
    //     Voucher $voucher,
    //     array $sectionDr,
    //     float $remainingAmount
    // ) {


    //     $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
    //         ->whereDate('end_date', '>=', $voucher->voucher_date)
    //         ->first();

    //     if (!$financialYear) {
    //         // throw new Exception('No financial year found for the selected date.');
    //         DB::rollBack();
    //         return errorResponse(null, 'No financial year found for the selected date.', 500);
    //     }
    //     if ($financialYear->is_closed == 1) {
    //         DB::rollBack();
    //         return errorResponse(null, 'Financial year closed for the selected date.', 500);
    //     }

    //     $previousOrders = Order::with('orderItems')
    //         ->where('customer_id', $customer->id)
    //         ->whereRaw('LOWER(payment_status) != ?', ['paid'])
    //         ->where('order_status', 'delivered')
    //         ->orderBy('created_at', 'asc')
    //         ->get();
    //     Log::info('PREVIOUS ORDERS COUNT', [
    //         'count' => $previousOrders->count()
    //     ]);


    //     foreach ($previousOrders as $prevOrder) {

    //         if ($remainingAmount <= 0) {
    //             break;
    //         }
    //         $remaining = $prevOrder->balance_amount;

    //         if ($remaining <= 0) continue;

    //         foreach ($sectionDr as $row) {

    //             // if ($row['debit_amount'] <= 0) continue;

    //             $applied = $remainingAmount;

    //             $prevOrder->update([
    //                 'paid_amount' => $prevOrder->paid_amount + $applied,
    //                 'balance_amount' => $remaining - $applied,
    //                 'payment_status' => ($remaining - $applied) <= 0 ? "Paid" : "Partial",
    //             ]);

    //             $receivedAccount = Account::find($row['account_id']);

    //             $paymentMode = strtolower($receivedAccount->name);
    //             // Save with correct payment mode
    //             $orderpayment = OrderPayment::create([
    //                 'order_id' => $prevOrder->id,
    //                 'customer_id' => $customer->id,
    //                 'user_id' => $userId ?? 1,
    //                 'collected_by' => $userId ?? 1,
    //                 'total_amount' => $prevOrder->total_amount,
    //                 'paid_amount' => $applied,
    //                 'balance_amount' => $prevOrder->balance_amount,
    //                 'payment_mode' => $paymentMode, // Correct mode
    //                 'payment_date' => $voucher->voucher_date ?? now(),
    //                 'description' => $voucher->description,
    //                 'financial_year_id'  => $financialYear->id,
    //             ]);

    //             Log::info('BEFORE CUSTOMER SAVE', [
    //                 'customer_balance_before' => $customer->balance_amount,
    //                 'applied' => $applied,
    //             ]);

    //             $customer->balance_amount -= $applied;
    //             $customer->save();
    //             Log::info('AFTER CALCULATION', [
    //                 'customer_balance_after' => $customer->balance_amount,
    //             ]);


    //             // $customer->refresh();

    //             Log::info('AFTER SAVE', [
    //                 'db_balance' => $customer->balance_amount,
    //             ]);

    //             // Calculate commission
    //             if ($prevOrder->order_by === $prevOrder->delivered_by) {
    //                 $this->handleSalesManCommissionPreviousOrder($prevOrder, $applied, $customer->id, $voucher->voucher_date);
    //             } else {
    //                 $this->handleSalesExecutiveCommissionPreviousOrder($prevOrder, $applied, $customer->id, $voucher->voucher_date);
    //             }

    //             // Reduce from this payment mode
    //             $row['debit_amount'] -= $applied;

    //             $remaining -= $applied;

    //             if ($remaining <= 0) break;
    //         }
    //     }
    // }

    private function settleCustomerPreviousOrders(
        Customer $customer,
        Voucher $voucher,
        array $sectionDr
    ) {
        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucher->voucher_date)
            ->whereDate('end_date', '>=', $voucher->voucher_date)
            ->first();

        if (!$financialYear) {
            throw new \Exception('No financial year found for the selected date.');
        }

        if ($financialYear->is_closed == 1) {
            throw new \Exception('Financial year closed for the selected date.');
        }

        $previousOrders = Order::with('orderItems')
            ->where('customer_id', $customer->id)
            ->whereRaw('LOWER(payment_status) != ?', ['paid'])
            ->where('order_status', 'delivered')
            ->where('balance_amount', '>', 0)
            ->orderBy('created_at', 'asc')
            ->get();

        foreach ($previousOrders as $prevOrder) {

            $orderRemaining = (float) $prevOrder->balance_amount;

            if ($orderRemaining <= 0.01) {
                continue;
            }

            foreach ($sectionDr as $index => $drRow) {

                $availableAmount = (float) $drRow['debit_amount'];

                if ($availableAmount <= 0.01) {
                    continue;
                }

                if ($orderRemaining <= 0.01) {
                    break;
                }

                $receivedAccount = Account::select('id', 'name')
                    ->findOrFail($drRow['account_id']);

                $paymentMode = strtolower($receivedAccount->name);

                $applied = min($availableAmount, $orderRemaining);

                $newPaidAmount = (float) $prevOrder->paid_amount + $applied;
                $newBalance = max(0, (float) $prevOrder->total_amount - $newPaidAmount);

                $prevOrder->paid_amount = $newPaidAmount;
                $prevOrder->balance_amount = $newBalance;

                $prevOrder->payment_status = $newBalance <= 0.01
                    ? 'Paid'
                    : 'Partial';

                $prevOrder->save();

                OrderPayment::create([
                    'order_id' => $prevOrder->id,
                    'customer_id' => $customer->id,
                    'user_id' => Auth::id() ?? 1,
                    'collected_by' => Auth::id() ?? 1,
                    'total_amount' => $prevOrder->total_amount,
                    'paid_amount' => $applied,
                    'balance_amount' => $newBalance,
                    'payment_mode' => $paymentMode,
                    'payment_date' => $voucher->voucher_date,
                    'description' => $voucher->getAttribute('description')
                        ?? $voucher->getAttribute('narration'),
                    'financial_year_id' => $financialYear->id,
                    'journal_entry_id' => $voucher->journal_entry_id ?? null,
                    'created_by' => Auth::id() ?? 1,
                ]);

                $customer->balance_amount -= $applied;
                $customer->save();

                // Update remaining debit amount.
                $sectionDr[$index]['debit_amount'] -= $applied;

                $orderRemaining -= $applied;

                // Commission calculation.
                if ($prevOrder->order_by === $prevOrder->delivered_by) {

                    $this->handleSalesManCommissionPreviousOrder(
                        $prevOrder,
                        $applied,
                        $customer->id,
                        $voucher->voucher_date
                    );
                } else {

                    $this->handleSalesExecutiveCommissionPreviousOrder(
                        $prevOrder,
                        $applied,
                        $customer->id,
                        $voucher->voucher_date
                    );
                }
            }
        }

        return $sectionDr;
    }
    protected function handleSalesManCommissionPreviousOrder(Order $prevOrder, float $applied, int $customerId, $date = null)
    {
        try {
            $orderItems = $prevOrder->orderItems;

            foreach ($orderItems as $item) {


                // if customer have special price that product, then take special price, otherwise take product price

                $commissionRate = $this->getCommissionRate($prevOrder, $item, 'salesman');

                // Full possible commission for this item (if fully paid)
                $fullCommission = $item->quantity * $commissionRate;

                // Ratio of how much of this order got paid in THIS applied portion
                $paidRatio = $applied / $prevOrder->total_amount;

                // Final commission for this applied payment
                $commissionAmount = $fullCommission * $paidRatio;

                // --- Save in CommissionMaster ---
                if ($prevOrder->order_status === 'delivered') {
                    // store sales man commission
                    $this->saveDataToCommissionMaster($item, $commissionAmount, $prevOrder->delivered_by, $prevOrder, $date);
                }
            }
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }
    protected function saveDataToCommissionMaster($item, $commissionAmount, $userId, $order = null, $date = null)
    {
        try {

            // DB::beginTransaction();

            $commissionAmount = round($commissionAmount, 2);

            if ($commissionAmount <= 0) {
                return;
            }
            Log::channel('commission_history')->info("------------saveDataToCommissionMaster---------------");

            Log::channel('commission_history')->info('Commission History Details', [
                'order_id' => $order->id ?? null,
                'product_id' => $item->product_id,
                'user_id' => $userId,
                'amount' => $commissionAmount,
                'date' => $date ?? "No date provided",
            ]);


            $commissionMaster = CommissionMaster::where('user_id', $userId)
                ->where('product_id', $item->product_id)
                ->first();

            if ($commissionMaster) {
                $commissionMaster->update([
                    'commission_amount' => $commissionMaster->commission_amount + $commissionAmount,
                    'updated_by' => $userId,
                ]);
            } else {
                $commissionMaster = CommissionMaster::create([
                    'user_id' => $userId,
                    'product_id' => $item->product_id,
                    'commission_amount' => $commissionAmount,
                    'created_by' => $userId,
                ]);
            }

            // --- Incentive update ---
            $incentive = Incentive::where('user_id', $userId)->first();
            if ($incentive) {
                $incentive->update([
                    'total_commission' => $incentive->total_commission + $commissionAmount,
                ]);
            } else {
                Incentive::create([
                    'user_id' => $userId,
                    'total_commission' => $commissionAmount,
                ]);
            }

            // --- History ---
            $commission = CommissionHistory::create([
                'user_id' => $userId,
                'commision_master_id' => $commissionMaster->id,
                'order_id' => $order->id ?? null,
                'product_id' => $item->product_id,
                'product_quantity' => $item->quantity,
                'product_price' => $item->price,
                'total_amount' => $item->total,
                'commission_amount' => $commissionAmount,
                'created_by' => $userId,
                'date' => $date ?? $order->order_date ?? now(),
            ]);


            $employee = Employee::where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            if ($employee) {
                $employee->increment('commission', $commissionAmount);
                $employee->save();
            } else {
                Log::warning('Employee not found for commission update', [
                    'user_id' => $userId,
                    'order_id' => $order->id ?? null,
                    'commission_amount' => $commissionAmount,
                ]);
            }


            Log::channel('commission_history')->info('Commission History updated');

            return;
        } catch (Exception $e) {
            DB::rollBack();
            Log::channel('commission_history')->error('Error in saving Commission History', [
                'error' => $e->getMessage(),
            ]);
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }

    protected function handleSalesExecutiveCommissionPreviousOrder($prevOrder, $applied, $customerId, $date = null)
    {
        try {
            $orderItems = $prevOrder->orderItems;

            foreach ($orderItems as $item) {

                // if customer have special price that product, then take special price, otherwise take product price

                $commissionRate = $this->getCommissionRate($prevOrder, $item, 'executive');

                // Full possible commission for this item (if fully paid)
                $fullCommission = $item->quantity * $commissionRate;

                // Ratio of how much of this order got paid in THIS applied portion
                $paidRatio = $applied / $prevOrder->total_amount;

                // Final commission for this applied payment
                $commissionAmount = $fullCommission * $paidRatio;

                // --- Save in CommissionMaster ---
                $this->saveDataToCommissionMaster($item, $commissionAmount, $prevOrder->order_by, $prevOrder, $date);
            }
        } catch (Exception $e) {
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }
    protected function getCommissionRate($order, $item, $type = 'executive')
    {


        try {
            $commissionRate = 0;



            // take commission_type from order table
            $commission_type_id = $order->commission_type_id;

            if (!$commission_type_id) {
                return 0;
            }

            // get commission type master
            $commission_type = CommisionTypeMaster::where('id',  $commission_type_id)->first();


            if (!$commission_type) {
                return 0;
            }

            // get product type
            $product_type = $item->product->product_type;

            if (!$product_type) {
                return 0;
            }

            // get commission type item
            $commission_type_item = CommissionTypeItem::where('commission_type_master_id', $commission_type_id)
                ->where('product_type', $product_type)
                ->first();


            if ($commission_type_item) {
                switch ($type) {
                    case 'executive':

                        $commissionRate = $commission_type_item->executive_commission;

                        break;
                    case 'salesman':
                        $commissionRate = $commission_type_item->salesman_commission;

                        break;
                    case 'delivery_vehicle':
                        $commissionRate = $commission_type_item->delivery_vehicle_commission;

                        break;
                    default:

                        $commissionRate = 0;
                }

                return $commissionRate;
            } else {
                return 0;
            }
        } catch (Exception $e) {

            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }
    public function genarateVoucherCode(string $voucher_type)
    {

        $auto_voucher_code = AutoIncrementMaster::where('auto_code', 'AI_VOUCHER_CODE')->first();
        if ($voucher_type == 'payment') {
            $auto_prefix = 'PV';
        } elseif ($voucher_type == 'receipt') {
            $auto_prefix = 'RV';
        } elseif ($voucher_type == 'journal') {
            $auto_prefix = 'JV';
        } else {
            $auto_prefix = 'VOU';
        }
        $currentValue = $auto_voucher_code->auto_increment_general_value;
        $auto_voucher_code->auto_increment_general_value = $currentValue + 1;
        $auto_voucher_code->save();

        return $auto_prefix . $currentValue;
    }
}
