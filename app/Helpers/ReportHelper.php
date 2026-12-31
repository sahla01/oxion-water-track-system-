<?php

namespace App\Helpers;

use App\Models\Account;
use App\Models\AccountBalance;
use App\Models\AccountType;
use App\Models\CompanyOpeningBalance;
use App\Models\FinancialYear;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\StockOriginal;
use App\Models\VehicleLoadStock;
use App\Models\VehicleLoadStockItem;
use App\Models\VoucherEntry;
use App\Services\JournalEntryService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportHelper
{
    /**
     * Get Trial Balance Report
     *
     * @param string|null $date
     * @return array
     */



    public static function getTrialBalance(
        ?string $startDate = null,
        ?string $endDate = null,
        ?int $financialYearId = null
    ): array {

        /*
    |--------------------------------------------------------------------------
    | Financial Year / Date Validation
    |--------------------------------------------------------------------------
    */

        $financialYear = null;

        if ($financialYearId) {

            $financialYear = FinancialYear::find($financialYearId);

            if (!$financialYear) {
                return ['message' => 'Financial year not found.'];
            }

            $fyStart = Carbon::parse($financialYear->start_date)->toDateString();
            $fyEnd = Carbon::parse($financialYear->end_date)->toDateString();

            $startDate = $startDate
                ? Carbon::parse($startDate)->toDateString()
                : $fyStart;

            $endDate = $endDate
                ? Carbon::parse($endDate)->toDateString()
                : $fyEnd;

            if ($startDate < $fyStart || $endDate > $fyEnd) {
                return [
                    'message' => 'Selected dates are outside the selected financial year.',
                ];
            }
        } else {

            if (!$startDate || !$endDate) {
                return [
                    'message' => 'Start date and end date are required.',
                ];
            }

            $startDate = Carbon::parse($startDate)->toDateString();
            $endDate = Carbon::parse($endDate)->toDateString();
        }

        if ($startDate > $endDate) {
            return [
                'message' => 'Start date cannot be greater than end date.',
            ];
        }

        /*
    |--------------------------------------------------------------------------
    | Get Accounts
    |--------------------------------------------------------------------------
    */

        $accounts = Account::with('accountType')
            // ->active()
            ->orderBy('code')
            ->get();

        $trialBalance = [];

        $totalDebits = 0;
        $totalCredits = 0;

        /*
    |--------------------------------------------------------------------------
    | Calculate Closing Balance
    |--------------------------------------------------------------------------
    */

        foreach ($accounts as $account) {

            if (!$account->accountType) {
                continue;
            }

            $balance = $account->calculateLedgerBalanceAsOfDate(
                $endDate
            );

            $isDebitNormal = $account->accountType->isDebitNormal();

            $debit = 0;
            $credit = 0;

            if ($balance >= 0) {

                if ($isDebitNormal) {
                    $debit = $balance;
                } else {
                    $credit = $balance;
                }
            } else {

                if ($isDebitNormal) {
                    $credit = abs($balance);
                } else {
                    $debit = abs($balance);
                }
            }

            $debit = round($debit, 2);
            $credit = round($credit, 2);

            if ($debit == 0 && $credit == 0) {
                continue;
            }

            $trialBalance[] = [
                'account_id' => $account->id,
                'account_code' => $account->code,
                'account_name' => $account->name,
                'account_type' => $account->accountType->name,
                'debit' => $debit,
                'credit' => $credit,
            ];

            $totalDebits += $debit;
            $totalCredits += $credit;
        }

        /*
    |--------------------------------------------------------------------------
    | Final Totals
    |--------------------------------------------------------------------------
    */

        $totalDebits = round($totalDebits, 2);
        $totalCredits = round($totalCredits, 2);

        $difference = round($totalDebits - $totalCredits, 2);

        return [
            'financial_year_id' => $financialYearId,
            'start_date' => $startDate,
            'end_date' => $endDate,

            'accounts' => $trialBalance,

            'total_debits' => $totalDebits,
            'total_credits' => $totalCredits,

            'difference' => $difference,
            'is_balanced' => abs($difference) < 0.01,
        ];
    }


    /**
     * Get Balance Sheet
     *
     * @param string|null $date
     * @return array
     */

    public static function getBalanceSheet(
        ?string $endDate = null,
        ?string $startDate = null,
        ?int $financialYearId = null
    ): array {

        /*
    |--------------------------------------------------------------------------
    | Determine Financial Year / Date Range
    |--------------------------------------------------------------------------
    */

        $financialYear = null;

        if ($financialYearId) {

            $financialYear = FinancialYear::find($financialYearId);

            if (!$financialYear) {
                return [
                    'message' => 'Financial year not found.',
                ];
            }

            $financialYearId = $financialYear->id;

            $startDate = $startDate
                ?: $financialYear->start_date->toDateString();

            $endDate = $endDate
                ?: $financialYear->end_date->toDateString();

            if (
                $startDate < $financialYear->start_date->toDateString() ||
                $endDate > $financialYear->end_date->toDateString()
            ) {
                return [
                    'message' =>
                    'Selected dates are outside the selected financial year.',
                ];
            }
        } else {

            if (!$startDate || !$endDate) {
                return [
                    'message' =>
                    'Start date and end date are required when financial year is not specified.',
                ];
            }

            $startDate = Carbon::parse($startDate)->toDateString();
            $endDate = Carbon::parse($endDate)->toDateString();
        }

        /*
    |--------------------------------------------------------------------------
    | Validate Date
    |--------------------------------------------------------------------------
    */

        if ($startDate > $endDate) {
            return [
                'message' =>
                'Start date cannot be greater than end date.',
            ];
        }

        /*
    |--------------------------------------------------------------------------
    | Accounts
    |--------------------------------------------------------------------------
    */

        $assets = self::getAccountsByType(
            'ASSET',
            $endDate,
            $startDate,
            $financialYearId
        );

        // Closing stock is sourced from stock_originals (which already deducts free_quantity out).
        // Exclude Stock In Hand (1700) used as the balancing contra account for free-qty entries.
        $assets = array_values(array_filter(
            $assets,
            fn ($account) => (string) ($account['code'] ?? '') !== (string) JournalEntryService::STOCK_IN_HAND
        ));

        $liabilities = self::getAccountsByType(
            'LIABILITY',
            $endDate,
            $startDate,
            $financialYearId
        );

        $equity = self::getAccountsByType(
            'EQUITY',
            $endDate,
            $startDate,
            $financialYearId
        );

        /*
    |--------------------------------------------------------------------------
    | Account Totals
    |--------------------------------------------------------------------------
    */

        $totalAssets = 0;
        foreach ($assets as $account) {
            $totalAssets += (float) $account['balance'];
        }

        $totalLiabilities = 0;
        foreach ($liabilities as $account) {
            $totalLiabilities += (float) $account['balance'];
        }

        $totalEquity = 0;
        foreach ($equity as $account) {
            $totalEquity += (float) $account['balance'];
        }

        /*
    |--------------------------------------------------------------------------
    | Closing Stock
    |--------------------------------------------------------------------------
    */

        $closingStock = (float) self::getStockValue(
            '<=',
            $endDate
        );

        /*
    |--------------------------------------------------------------------------
    | Income Statement
    |--------------------------------------------------------------------------
    */

        $currentFinYear = FinancialYear::where('is_active', true)->first();
        $incomeStatement = self::getIncomeStatement(
            $currentFinYear->start_date->toDateString(),
            $endDate,
            $financialYearId
        );

        $netIncome = (float) (
            $incomeStatement['net_income'] ?? 0
        );

        /*
    |--------------------------------------------------------------------------
    | Final Totals
    |--------------------------------------------------------------------------
    */

        $totalAssetsWithStock =
            $totalAssets + $closingStock;

        if (
            $financialYear &&
            $financialYear->is_closed
        ) {

            $totalLiabilitiesEquity =
                $totalLiabilities +
                $totalEquity;
        } else {

            $totalLiabilitiesEquity =
                $totalLiabilities +
                $totalEquity +
                $netIncome;
        }

        $difference = round(
            $totalAssetsWithStock -
                $totalLiabilitiesEquity,
            2
        );

        /*
    |--------------------------------------------------------------------------
    | Return
    |--------------------------------------------------------------------------
    */

        return [

            'financial_year_id' => $financialYearId,

            'startDate' => $startDate,

            'date' => $endDate,

            'equity' => [
                'accounts' => $equity,
                'profit' => round($netIncome, 2),
                'total' => round($totalEquity, 2),
            ],

            'assets' => [
                'accounts' => $assets,
                'total' => round($totalAssets, 2),
            ],

            'closingStock' => round($closingStock, 2),

            'liabilities' => [
                'accounts' => $liabilities,
                'total' => round($totalLiabilities, 2),
            ],

            'total_assets_and_stock' =>
            round($totalAssetsWithStock, 2),

            'total_liabilities_and_equity' =>
            round($totalLiabilitiesEquity, 2),

            'difference' => $difference,

            'is_balanced' =>
            abs($difference) < 0.01,
        ];
    }
    /**
     * Get Income Statement (Profit & Loss)
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @param int|FinancialYear|null $financialYear Financial year ID, FinancialYear instance, or null to auto-detect
     * @return array
     */


    public static function getIncomeStatement(?string $startDate = null, ?string $endDate = null, ?int $financialYearId = null): array
    {
        if ($financialYearId) {
            $financialYear = FinancialYear::findOrFail($financialYearId);
        } else {
            $financialYear = FinancialYear::where('is_active', true)
                ->where('is_closed', false)
                ->first();
        }

        if (!$financialYear) {
            return [
                'message' => 'Financial year not found.',
            ];
        }

        $financialYearId = $financialYear->id;

        $closingStock = self::getStockValue('<=', $endDate);

        $previousFinancialYear = FinancialYear::where('end_date', '<', $financialYear->start_date)

            ->count();




        $openingStockLedger = Account::where('code', 'A1001')->first();



        if ($previousFinancialYear > 2) {

            $openingStock =
                $previousFinancialYear
                ->closing_stock_value;
        } else {

            $openingStockLedgerBalance = self::getStockValue('<', $startDate);


            $openingStock =
                $openingStockLedgerBalance;
        }


        // ACCOUNTS
        $purchases = self::getAccountsByGroup('10000', $endDate, $startDate, $financialYearId);
        $purchaseAccount = Account::where('code', '10000')->first();



        $purchaseVouchers = VoucherEntry::with('voucher', 'voucher.journalEntry', 'voucher.purchase')->where('account_id', $purchaseAccount->id)
            ->whereHas('voucher', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('voucher_date', [$startDate, $endDate])
                    ->where('voucher_type', 'purchase');
            })
            ->get();
        $purchaseReturn = self::getAccountsByGroup('11000', $endDate, $startDate, $financialYearId);
        $purchaseReturnAccount = Account::where('code', '11000')->first();

        $purchaseReturnVouchers = VoucherEntry::with('voucher', 'voucher.journalEntry', 'voucher.purchaseReturn')->where('account_id', $purchaseReturnAccount->id)
            ->whereHas('voucher', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('voucher_date', [$startDate, $endDate])
                    ->where('voucher_type', 'purchase_return');
            })
            ->get();
        $directExpenses = self::getAccountsByGroup('8000', $endDate, $startDate, $financialYearId);
        $sales = self::getAccountsByGroup('6100', $endDate, $startDate, $financialYearId);
        $salesAccount = Account::where('code', '6100')->first();

        $salesVouchers = VoucherEntry::with('voucher', 'voucher.journalEntry', 'voucher.order')->where('account_id', $salesAccount->id)
            ->whereHas('voucher', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('voucher_date', [$startDate, $endDate])
                    ->where('voucher_type', 'sales');
            })->get();
        $salesReturn = self::getAccountsByGroup('6300', $endDate, $startDate, $financialYearId);
        $salesReturnAccount = Account::where('code', '6300')->first();

        $salesReturnVouchers = VoucherEntry::with('voucher', 'voucher.journalEntry', 'voucher.salesReturn')->where('account_id', $salesReturnAccount->id)
            ->whereHas('voucher', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('voucher_date', [$startDate, $endDate])
                    ->where('voucher_type', 'sales_return');
            })->get();
        $indirectIncome = self::getAccountsByGroup('7000', $endDate, $startDate, $financialYearId);
        $indirectExpenses = self::getAccountsByGroup('9000', $endDate, $startDate, $financialYearId);

        $indirectIncomeAccountIds = collect($indirectIncome)
            ->pluck('id')
            ->filter()
            ->unique()
            ->toArray();

        $indirectIncomeVouchers = VoucherEntry::with([
            'voucher',
            'voucher.journalEntry'

        ])
            ->whereIn('account_id', $indirectIncomeAccountIds)
            ->whereHas('voucher', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('voucher_date', [$startDate, $endDate]);
            })
            ->get()
            ->groupBy('account_id');

        $indirectExpenseAccountIds = collect($indirectExpenses)
            ->pluck('id')
            ->filter()
            ->unique()
            ->toArray();

        $indirectExpenseVouchers = VoucherEntry::with([
            'voucher',
            'voucher.journalEntry'

        ])
            ->whereIn('account_id', $indirectExpenseAccountIds)
            ->whereHas('voucher', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('voucher_date', [$startDate, $endDate]);
            })
            ->get()
            ->groupBy('account_id');

        $totalPurchase = array_sum(array_column($purchases, 'balance'));
        $totalPurchaseReturn = array_sum(array_column($purchaseReturn, 'balance'));
        $totalDirectExpense = array_sum(array_column($directExpenses, 'balance'));
        $totalSales = array_sum(array_column($sales, 'balance'));
        $totalSalesReturn = array_sum(array_column($salesReturn, 'balance'));
        $totalIndirectIncome = array_sum(array_column($indirectIncome, 'balance'));
        $totalIndirectExpense = array_sum(array_column($indirectExpenses, 'balance'));


        $freeQtyTotal = round((float) collect($directExpenses)
            ->where('code', JournalEntryService::ACCOUNT_FREE_QUANTITY)
            ->sum('balance'), 2);

        // ✅ COGS
        $cogs = $openingStock + $totalPurchase + $totalPurchaseReturn + $totalDirectExpense - $closingStock - $freeQtyTotal;

        // ✅ PROFITS
        $grossProfit = ($totalSales + $totalSalesReturn) - $cogs;
        $netIncome = $grossProfit + $totalIndirectIncome - $totalIndirectExpense;

        $trading_total = $openingStock + $totalPurchase + $totalPurchaseReturn + $totalDirectExpense + $grossProfit;
        $trading_total_right = ($totalSales + $totalSalesReturn) + $closingStock + $freeQtyTotal;

        $totalSalesReturn = -$totalSalesReturn;
        $totalPurchaseReturn = -$totalPurchaseReturn;

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,

            'openingStock' => $openingStock,
            'closingStock' => $closingStock,
            'freeQty' => $freeQtyTotal,

            'sales' => ['accounts' => $sales, 'total' => $totalSales, 'salesVouchers' => $salesVouchers],
            'salesReturn' => ['accounts' => $salesReturn, 'total' => $totalSalesReturn, 'salesReturnVouchers' => $salesReturnVouchers],
            'purchases' => ['accounts' => $purchases, 'total' => $totalPurchase, 'purchaseVouchers' => $purchaseVouchers],
            'purchaseReturn' => ['accounts' => $purchaseReturn, 'total' => $totalPurchaseReturn, 'purchaseReturnVouchers' => $purchaseReturnVouchers],
            'directExpenses' => ['accounts' => $directExpenses, 'total' => $totalDirectExpense],
            'indirectIncome' => ['accounts' => $indirectIncome, 'total' => $totalIndirectIncome, 'vouchers' => $indirectIncomeVouchers],
            'indirectExpenses' => ['accounts' => $indirectExpenses, 'total' => $totalIndirectExpense, 'vouchers' => $indirectExpenseVouchers],

            'cogs' => $cogs,
            'grossProfit' => $grossProfit,
            'trading_total' => $trading_total,
            'trading_total_right' => $trading_total_right,
            'net_income' => $netIncome,
        ];
    }




    public static function getGeneralLedger(
        int $account,
        ?string $startDate = null,
        ?string $endDate = null,
        ?int $financialYearId = null
    ): array {

        if (is_int($account)) {
            $account = Account::findOrFail($account);
        }

        /*
    |--------------------------------------------------------------------------
    | Financial Year
    |--------------------------------------------------------------------------
    */

        if ($financialYearId) {

            $financialYear = FinancialYear::findOrFail($financialYearId);
        } else {

            $financialYear = FinancialYear::where('is_active', true)
                ->where('is_closed', false)
                ->first();
        }

        if (!$financialYear) {
            return [
                'message' => 'Financial year not found.',
            ];
        }

        $financialYearId = $financialYear->id;

        /*
    |--------------------------------------------------------------------------
    | Dates
    |--------------------------------------------------------------------------
    */

        $startDate = $startDate
            ? Carbon::parse($startDate)->toDateString()
            : $financialYear->start_date->toDateString();

        $endDate = $endDate
            ? Carbon::parse($endDate)->toDateString()
            : $financialYear->end_date->toDateString();

        /*
    |--------------------------------------------------------------------------
    | Determine Account Normal Balance
    |--------------------------------------------------------------------------
    */

        $isCreditNormal =
            $account->accountType &&
            $account->accountType->isCreditNormal();




        // Get opening balance record for this account and financial year
        /*
|--------------------------------------------------------------------------
| Opening Balance
|--------------------------------------------------------------------------
*/



        $openingRecord = AccountBalance::where('account_id', $account->id)
            ->where('financial_year_id', $financialYearId)
            ->whereDate('balance_date', '<', $financialYear->start_date)
            ->first();

        if ($openingRecord) {
            $openingBalance = $isCreditNormal
                ? (float) $openingRecord->credit_balance - (float) $openingRecord->debit_balance
                : (float) $openingRecord->debit_balance - (float) $openingRecord->credit_balance;
        } else {
            $openingBalance = (float) ($account->opening_balance ?? 0);
        }

        // Calculate transactions before selected start date
        if ($startDate > $financialYear->start_date->toDateString()) {

            $previousLines = JournalEntryLine::where(
                'journal_entry_lines.account_id',
                $account->id
            )
                ->join(
                    'journal_entries',
                    'journal_entries.id',
                    '=',
                    'journal_entry_lines.journal_entry_id'
                )
                ->where('journal_entries.status', 'posted')
                ->whereDate('journal_entries.entry_date', '>=', $financialYear->start_date)
                ->whereDate('journal_entries.entry_date', '<', $startDate)
                ->where('journal_entries.financial_year_id', $financialYearId)
                ->select('journal_entry_lines.*')
                ->get();

            foreach ($previousLines as $line) {
                $amount = (float) $line->amount;

                if (!$isCreditNormal) {
                    $openingBalance += $line->isDebit() ? $amount : -$amount;
                } else {
                    $openingBalance += $line->isCredit() ? $amount : -$amount;
                }
            }
        }

        /*
|--------------------------------------------------------------------------
| Transactions
|--------------------------------------------------------------------------
*/

        $lines = JournalEntryLine::where(
            'journal_entry_lines.account_id',
            $account->id
        )
            ->join(
                'journal_entries',
                'journal_entries.id',
                '=',
                'journal_entry_lines.journal_entry_id'
            )
            ->where('journal_entries.status', 'posted')
            ->whereDate('journal_entries.entry_date', '>=', $startDate)
            ->whereDate('journal_entries.entry_date', '<=', $endDate)
            ->where('journal_entries.financial_year_id', $financialYearId)
            ->with([
                'journalEntry.lines.account',
                'journalEntry.vouchers',
                'journalEntry.creator',
                'journalEntry.poster',
            ])
            ->select('journal_entry_lines.*')
            ->orderBy('journal_entries.entry_date', 'asc')
            ->orderBy('journal_entries.created_at', 'asc')
            ->orderBy('journal_entries.id', 'asc')
            ->orderBy('journal_entry_lines.id', 'asc')
            ->get();
        

        /*
    |--------------------------------------------------------------------------
    | Running Balance
    |--------------------------------------------------------------------------
    */

        $runningBalance = (float) $openingBalance;

        $totalDebit = 0;
        $totalCredit = 0;
        $transactions = [];

        foreach ($lines as $line) {

            $amount = (float) $line->amount;

            $debit = $line->isDebit()
                ? $amount
                : 0;

            $credit = $line->isCredit()
                ? $amount
                : 0;

            $totalDebit += $debit;
            $totalCredit += $credit;
            /*
        |--------------------------------------------------------------------------
        | Debit Normal Account
        |--------------------------------------------------------------------------
        |
        | Debit  -> Increase
        | Credit -> Decrease
        |
        */

            if (!$isCreditNormal) {

                $runningBalance += $debit;
                $runningBalance -= $credit;
            }

            /*
        |--------------------------------------------------------------------------
        | Credit Normal Account
        |--------------------------------------------------------------------------
        |
        | Credit -> Increase
        | Debit  -> Decrease
        |
        */ else {

                $runningBalance += $credit;
                $runningBalance -= $debit;
            }

            $entry = $line->journalEntry;

            $transactions[] = [
                'journal_entry_id' => $entry->id,
                'date' => $entry->entry_date,

                'entry_number' =>
                $entry->entry_number,

                'description' => self::formatGeneralLedgerDescription($entry, $line),
                'entry_description' => $entry->description,
                'notes' => $entry->notes,
                'status' => $entry->status,

                'debit' => $debit,

                'credit' => $credit,

                'balance' => round($runningBalance, 2),
                'reference_type' => $entry->reference_type,
                'reference' => $entry->reference_id,
                'voucher_id' => $entry->vouchers?->id,
                'voucher_no' => $entry->vouchers?->voucher_no,
                'voucher_type' => $entry->vouchers?->voucher_type,
                'created_by' => $entry->creator?->name,
                'posted_by' => $entry->poster?->name,
                'posted_at' => $entry->posted_at ? $entry->posted_at->toDateTimeString() : null,
                'lines' => $entry->lines->map(function ($jl) use ($entry, $account) {
                    return [
                        'account_id' => $jl->account_id,
                        'account_code' => $jl->account?->code,
                        'account_name' => $jl->account?->name,
                        'type' => $jl->type,
                        'amount' => round((float) $jl->amount, 2),
                        'description' => self::formatLedgerDescription($entry, $jl),
                        'is_current_account' => (int) $jl->account_id === (int) $account->id,
                    ];
                })->values()->toArray(),
            ];
        }

        /*
    |--------------------------------------------------------------------------
    | Return
    |--------------------------------------------------------------------------
    */

        return [

            'account' => [
                'id' => $account->id,
                'code' => $account->code,
                'name' => $account->name,
            ],

            'start_date' => $startDate,

            'end_date' => $endDate,

            'opening_balance' =>
            round($openingBalance, 2),

            'closing_balance' =>
            round($runningBalance, 2),
            'total_debit' => round($totalDebit, 2),
            'total_credit' => round($totalCredit, 2),

            'transactions' => $transactions,
        ];
    }

    private static function stripLedgerPrefix(string $text, array $prefixes): string
    {
        $cleaned = trim($text);
        foreach ($prefixes as $prefix) {
            $pattern = '/^' . preg_quote($prefix, '/') . '\s*[-:]?\s*/i';
            if (preg_match($pattern, $cleaned)) {
                $cleaned = trim((string) preg_replace($pattern, '', $cleaned));
                break;
            }
        }
        return $cleaned;
    }

    /**
     * Resolve Cash / Bank channel flags from a journal entry's lines.
     */
    private static function resolveLedgerChannel(JournalEntry $entry, ?JournalEntryLine $excludeLine = null): array
    {
        static $cashBankParentId = false;
        if ($cashBankParentId === false) {
            $cashBankParentId = Account::where('code', '1100')->value('id');
        }

        $isCashAccount = static function (?Account $account): bool {
            if (!$account) {
                return false;
            }
            return (string) $account->code === '1100100' || strtolower(trim((string) $account->name)) === 'cash';
        };
        $isBankAccount = static function (?Account $account) use ($cashBankParentId, $isCashAccount): bool {
            if (!$account || $isCashAccount($account)) {
                return false;
            }
            return ($cashBankParentId && (int) $account->parent_id === (int) $cashBankParentId)
                || in_array((string) $account->code, ['1200200', '1300300'], true);
        };

        $creditCash = false;
        $creditBankName = null;
        $debitCash = false;
        $debitBankName = null;

        foreach ($entry->lines ?? collect() as $jl) {
            if ($excludeLine && (int) $jl->id === (int) $excludeLine->id) {
                continue;
            }
            $acc = $jl->account;
            if ($jl->type === 'credit') {
                if ($isCashAccount($acc)) {
                    $creditCash = true;
                } elseif ($isBankAccount($acc)) {
                    $creditBankName = $acc->name;
                }
            } elseif ($jl->type === 'debit') {
                if ($isCashAccount($acc)) {
                    $debitCash = true;
                } elseif ($isBankAccount($acc)) {
                    $debitBankName = $acc->name;
                }
            }
        }

        return [
            'creditCash' => $creditCash,
            'creditBankName' => $creditBankName,
            'debitCash' => $debitCash,
            'debitBankName' => $debitBankName,
        ];
    }

    /**
     * Format concise General Ledger particulars with voucher number first,
     * "<purchase_no> - Purchase" for purchases, and concise Cash/Bank labels.
     */
    private static function formatGeneralLedgerDescription(JournalEntry $entry, ?JournalEntryLine $line = null): string
    {
        $lineDesc = trim((string) ($line?->description ?? ''));
        $entryDesc = trim((string) ($entry->description ?? ''));
        $rawDetail = $lineDesc !== '' ? $lineDesc : $entryDesc;
        $refType = (string) ($entry->reference_type ?? '');
        $voucherType = strtolower((string) ($entry->vouchers?->voucher_type ?? ''));
        $voucherNo = trim((string) ($entry->vouchers?->voucher_no ?? ''));

        $prependVoucher = static function (string $label) use ($voucherNo): string {
            return $voucherNo !== '' ? "{$voucherNo} - {$label}" : $label;
        };

        if (stripos($lineDesc, 'reversal') === 0 || stripos($entryDesc, 'reversal') === 0) {
            return $prependVoucher('Reversal');
        }

        // Purchase transactions: "<Purchase No> - Purchase" (no voucher prefix since purchase code is already present)
        if ($refType === 'App\\Models\\Purchase' || $voucherType === 'purchase') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Purchase']);
            if ($detail === '' && $entryDesc !== '' && $entryDesc !== $rawDetail) {
                $detail = self::stripLedgerPrefix($entryDesc, ['Purchase']);
            }
            return $detail !== '' ? "{$detail} - Purchase" : 'Purchase';
        }

        if ($refType === 'App\\Models\\PurchaseReturn' || $voucherType === 'purchase_return') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Purchase Return']);
            $label = $detail !== '' ? "{$detail} - Purchase Return" : 'Purchase Return';
            return $prependVoucher($label);
        }

        if (in_array($refType, ['App\\Models\\Order', 'App\\Models\\CreditOrdre'], true) || $voucherType === 'sales') {
            return $prependVoucher('Sale');
        }

        // Resolve Cash / Bank channel (prefer contra line when viewing Cash/Bank ledger itself)
        $channel = $line ? self::resolveLedgerChannel($entry, $line) : self::resolveLedgerChannel($entry);
        $hasCash = $channel['creditCash'] || $channel['debitCash'];
        $hasBank = (bool) ($channel['creditBankName'] || $channel['debitBankName']);
        if (!$hasCash && !$hasBank && $line) {
            $fallback = self::resolveLedgerChannel($entry);
            $hasCash = $fallback['creditCash'] || $fallback['debitCash'];
            $hasBank = (bool) ($fallback['creditBankName'] || $fallback['debitBankName']);
        }

        $paymentOrReceiptRefs = [
            'App\\Models\\OrderPayment',
            'App\\Models\\CustomerCreditPayment',
            'App\\Models\\PurchasePayment',
            'App\\Models\\PurchaseOpeningbalancePayment',
            'App\\Models\\Expense',
            'App\\Models\\ExpensePayment',
            'App\\Models\\PayrollPayment',
            'App\\Models\\CommissionPayment',
            'App\\Models\\AdvanceSalary',
            'App\\Models\\SalesReturnPayment',
        ];
        if (in_array($refType, $paymentOrReceiptRefs, true) || in_array($voucherType, ['payment', 'receipt'], true)) {
            if ($hasCash) {
                return $prependVoucher('Cash');
            }
            if ($hasBank) {
                return $prependVoucher('Bank');
            }
            return $prependVoucher($voucherType === 'receipt' || in_array($refType, ['App\\Models\\OrderPayment', 'App\\Models\\CustomerCreditPayment'], true) ? 'Receipt' : 'Payment');
        }

        if ($hasCash) {
            return $prependVoucher('Cash');
        }
        if ($hasBank) {
            return $prependVoucher('Bank');
        }

        if ($refType === 'App\\Models\\SalesReturn' || $voucherType === 'sales_return') {
            return $prependVoucher('Sales Return');
        }
        if ($refType === 'App\\Models\\Payroll') {
            return $prependVoucher('Payroll');
        }
        if ($refType === 'App\\Models\\PayrollAdjustment') {
            return $prependVoucher('Payroll Adjustment');
        }
        if ($refType === 'App\\Models\\Commission') {
            return $prependVoucher('Commission');
        }
        if (in_array($refType, [
            'App\\Models\\OpeningBalance',
            'App\\Models\\CustomerOpeningBalance',
            'App\\Models\\SupplierOpeningBalance',
            'App\\Models\\OpeningStock',
        ], true)) {
            return $prependVoucher('Opening Balance');
        }
        if ($refType === 'App\\Models\\StockAdjustment') {
            return $prependVoucher('Stock Adjustment');
        }
        if ($voucherType === 'journal') {
            return $prependVoucher('Journal');
        }

        return $prependVoucher($rawDetail !== '' ? $rawDetail : 'Transaction');
    }

    /**
     * Format a human-readable ledger description that always indicates the
     * actual transaction type (e.g. Cash Payment, Sale, Purchase, Receipt)
     * along with relevant reference details for both historical and new rows.
     */
    private static function formatLedgerDescription(JournalEntry $entry, ?JournalEntryLine $line = null): string
    {
        $lineDesc = trim((string) ($line?->description ?? ''));
        $entryDesc = trim((string) ($entry->description ?? ''));
        $rawDetail = $lineDesc !== '' ? $lineDesc : $entryDesc;

        // Reversal entries keep a clear Reversal prefix
        if (stripos($lineDesc, 'reversal') === 0 || stripos($entryDesc, 'reversal') === 0) {
            $detail = self::stripLedgerPrefix($rawDetail, ['Reversal:', 'Reversal of', 'Reversal -', 'Reversal']);
            return $detail !== '' ? 'Reversal - ' . $detail : 'Reversal';
        }

        $refType = (string) ($entry->reference_type ?? '');
        $voucherType = strtolower((string) ($entry->vouchers?->voucher_type ?? ''));

        // Identify payment / receipt channel from journal lines
        $channel = self::resolveLedgerChannel($entry);
        $creditCash = $channel['creditCash'];
        $creditBankName = $channel['creditBankName'];
        $debitCash = $channel['debitCash'];
        $debitBankName = $channel['debitBankName'];

        // Sale transactions
        if (in_array($refType, ['App\\Models\\Order', 'App\\Models\\CreditOrdre'], true) || $voucherType === 'sales') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Sales revenue - Order', 'Sales order created', 'Sales revenue', 'Sales', 'Sale']);
            if ($detail === '' && $entryDesc !== '' && $entryDesc !== $rawDetail) {
                $detail = self::stripLedgerPrefix($entryDesc, ['Sales revenue - Order', 'Sales order created', 'Sales', 'Sale']);
            }
            return $detail !== '' ? 'Sale - ' . $detail : 'Sale';
        }

        // Purchase transactions
        if ($refType === 'App\\Models\\Purchase' || $voucherType === 'purchase') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Purchase']);
            return $detail !== '' ? 'Purchase - ' . $detail : 'Purchase';
        }

        // Receipt transactions (customer receipts & receipt vouchers)
        if (
            in_array($refType, ['App\\Models\\OrderPayment', 'App\\Models\\CustomerCreditPayment'], true) ||
            $voucherType === 'receipt'
        ) {
            $detail = self::stripLedgerPrefix($rawDetail, ['Receipt', 'Cash received', 'Customer payment']);
            if ($detail === '' && $entryDesc !== '' && $entryDesc !== $rawDetail) {
                $detail = self::stripLedgerPrefix($entryDesc, ['Receipt', 'Cash received', 'Customer payment']);
            }
            $receiptChannel = $debitCash ? 'Cash' : ($debitBankName ?: '');
            $prefix = $receiptChannel !== '' ? "Receipt ({$receiptChannel})" : 'Receipt';
            return $detail !== '' ? "{$prefix} - {$detail}" : $prefix;
        }

        // Cash / Bank payment transactions (payment vouchers, supplier payments, expenses, payroll/commission/advance payments, return payments)
        $paymentRefs = [
            'App\\Models\\PurchasePayment',
            'App\\Models\\PurchaseOpeningbalancePayment',
            'App\\Models\\Expense',
            'App\\Models\\ExpensePayment',
            'App\\Models\\PayrollPayment',
            'App\\Models\\CommissionPayment',
            'App\\Models\\AdvanceSalary',
            'App\\Models\\SalesReturnPayment',
        ];
        if (in_array($refType, $paymentRefs, true) || $voucherType === 'payment') {
            if ($creditCash) {
                $prefix = 'Cash Payment';
            } elseif ($creditBankName) {
                $prefix = "Bank Payment ({$creditBankName})";
            } else {
                $prefix = 'Payment';
            }

            $detail = self::stripLedgerPrefix($rawDetail, ['Cash Payment', 'Bank Payment', 'Cash paid', 'Payment', 'Salary payment']);
            if (preg_match('/^(Cash|ALRAJHI|SAB|Bank)$/i', $detail)) {
                $detail = self::stripLedgerPrefix($entryDesc, ['Cash Payment', 'Bank Payment', 'Cash paid', 'Payment']);
            }
            if ($detail === '' && $entryDesc !== '' && $entryDesc !== $rawDetail) {
                $detail = self::stripLedgerPrefix($entryDesc, ['Cash Payment', 'Bank Payment', 'Cash paid', 'Payment']);
            }
            return $detail !== '' ? "{$prefix} - {$detail}" : $prefix;
        }

        if ($refType === 'App\\Models\\SalesReturn' || $voucherType === 'sales_return') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Sales Return', 'Sales return processed']);
            return $detail !== '' ? 'Sales Return - ' . $detail : 'Sales Return';
        }

        if ($refType === 'App\\Models\\PurchaseReturn' || $voucherType === 'purchase_return') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Purchase Return']);
            return $detail !== '' ? 'Purchase Return - ' . $detail : 'Purchase Return';
        }

        if ($refType === 'App\\Models\\Payroll') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Payroll recorded', 'Payroll']);
            return $detail !== '' ? 'Payroll - ' . $detail : 'Payroll';
        }

        if ($refType === 'App\\Models\\PayrollAdjustment') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Payroll Payment Adjustment']);
            return $detail !== '' ? 'Payroll Adjustment - ' . $detail : 'Payroll Adjustment';
        }

        if ($refType === 'App\\Models\\Commission') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Commission recorded', 'Commission']);
            return $detail !== '' ? 'Commission - ' . $detail : 'Commission';
        }

        if (in_array($refType, [
            'App\\Models\\OpeningBalance',
            'App\\Models\\CustomerOpeningBalance',
            'App\\Models\\SupplierOpeningBalance',
            'App\\Models\\OpeningStock',
        ], true)) {
            $detail = self::stripLedgerPrefix($rawDetail, ['Opening Balance entry', 'Opening Balance']);
            return $detail !== '' ? 'Opening Balance - ' . $detail : 'Opening Balance';
        }

        if ($refType === 'App\\Models\\StockAdjustment') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Stock Adjustment']);
            return $detail !== '' ? 'Stock Adjustment - ' . $detail : 'Stock Adjustment';
        }

        if ($voucherType === 'journal') {
            $detail = self::stripLedgerPrefix($rawDetail, ['Journal Entry', 'Journal']);
            return $detail !== '' ? 'Journal Entry - ' . $detail : 'Journal Entry';
        }

        return $rawDetail !== '' ? $rawDetail : 'Transaction';
    }
    /**
     * Resolve financial year from ID, instance, or null
     *
     * @param int|FinancialYear|null $financialYear
     * @return FinancialYear|null
     */
    private static function getStockValue($operator, $date)
    {
        return DB::table('stock_originals')
            ->selectRaw("
            SUM(CASE WHEN movement_type='in' THEN quantity*cost_price ELSE 0 END) -
            SUM(CASE WHEN movement_type='out' THEN quantity*cost_price ELSE 0 END)
            as stock
        ")
            ->whereDate('date', $operator, $date)
            ->whereNull('deleted_at')

            ->value('stock') ?? 0;
    }
    private static function getStockValuePrev($previousYear)
    {

        return DB::table('stock_originals')
            ->selectRaw("
           SUM(CASE WHEN movement_type='in' THEN quantity*cost_price ELSE 0 END)-
            SUM(CASE WHEN movement_type='out' THEN quantity*cost_price ELSE 0 END)
            as stock
        ")
            ->whereDate('date', '>=', $previousYear->start_date)
            ->whereDate('date', '<=', $previousYear->end_date)
            ->whereNull('deleted_at')

            ->value('stock') ?? 0;
    }
    protected static function resolveFinancialYear($financialYear): ?FinancialYear
    {
        if ($financialYear instanceof FinancialYear) {
            return $financialYear;
        }

        if (is_int($financialYear)) {
            return FinancialYear::find($financialYear);
        }

        return null;
    }


    /**
     * Get accounts by type with balances
     *
     * @param string $typeCode
     * @param string|null $date
     * @param string|null $startDate For period-based calculations
     * @return array
     */

    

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

    protected static function getAccountsByGroup(
        string $typeCode,
        ?string $date = null,
        ?string $startDate = null,
        ?int $financialYearId = null
    ): array {

        $date = $date ?? now()->toDateString();

        /*
    |--------------------------------------------------------------------------
    | Get Account Group
    |--------------------------------------------------------------------------
    */

        $accountGroup = Account::where('code', $typeCode)->first();

        if (!$accountGroup) {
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
            ->where(function ($query) use ($accountGroup, $typeCode) {

                $query->where('parent_id', $accountGroup->id)
                    ->orWhere('code', $typeCode);
            })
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
    | Get Period Debit / Credit Totals
    |--------------------------------------------------------------------------
    |
    | Instead of loading journalEntryLines + journalEntry + vouchers,
    | calculate everything in ONE database query.
    |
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
            ->whereDate('je.entry_date', '>=', $startDate)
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
    | Account Type
    |--------------------------------------------------------------------------
    */

        $accountType = AccountType::find(
            $accounts->first()->account_type_id
        );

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

            if (
                $accountType &&
                $accountType->isCreditNormal()
            ) {
                $balance = $creditTotal - $debitTotal;
            }

            /*
        |--------------------------------------------------------------------------
        | Only accounts having activity/balance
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
    

    /**
     * Get account balance for a period
     *
     * @param Account $account
     * @param string $startDate
     * @param string $endDate
     * @return float
     */
    protected static function getAccountBalanceForPeriod(Account $account, string $startDate, string $endDate, int $financialYearId): float
    {
        $debitTotal = $account->journalEntryLines()
            ->whereHas('journalEntry', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'posted')
                    ->whereBetween('entry_date', [$startDate, $endDate]);
            })
            ->where('type', 'debit')
            ->sum('amount');

        $creditTotal = $account->journalEntryLines()
            ->whereHas('journalEntry', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'posted')
                    ->whereBetween('entry_date', [$startDate, $endDate]);
            })
            ->where('type', 'credit')
            ->sum('amount');

        $netBalance = (float) $debitTotal - (float) $creditTotal;

        // Adjust based on account type normal balance
        if ($account->accountType && $account->accountType->isCreditNormal()) {
            $netBalance = (float) $creditTotal - (float) $debitTotal;
        }

        return $netBalance;
    }

    /**
     * Calculate retained earnings
     *
     * @param string|null $date
     * @return float
     */
    protected static function calculateRetainedEarnings(?string $date = null, ?int $financialYearId = null): float
    {
        $date = $date ?? now()->toDateString();
        $startOfYear = Carbon::parse($date)->startOfYear()->toDateString();

        // Get net income for the period
        $incomeStatement = self::getIncomeStatement($startOfYear, $date, $financialYearId);

        return $incomeStatement['net_income'];
    }

    /**
     * Get General Ledger for an account
     *
     * @param int|Account $account
     * @param string|null $startDate
     * @param string|null $endDate
     * @return array
     */


    /**
     * Get Chart of Accounts
     *
     * @param bool $includeInactive
     * @return array
     */
    public static function getChartOfAccounts(bool $includeInactive = true): array
    {
        $query = Account::with(['accountType', 'parent'])
            ->orderBy('account_type_id')
            ->orderBy('code');

        if (!$includeInactive) {
            $query->active();
        }

        $accounts = $query->get();

        $result = [];
        foreach ($accounts as $account) {
            $result[] = [
                'id' => $account->id,
                'code' => $account->code,
                'name' => $account->name,
                'account_type' => $account->accountType->name,
                'parent_code' => $account->parent ? $account->parent->code : null,
                'is_active' => $account->is_active,
                'current_balance' => $account->getCurrentBalance(),
            ];
        }

        return $result;
    }

    /**
     * Get Journal Entries Report
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @param string|null $status
     * @return array
     */
    public static function getJournalEntriesReport(
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $status = 'posted'
    ): array {
        $startDate = $startDate ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $endDate ?? now()->toDateString();

        $query = JournalEntry::with(['lines.account', 'vouchers', 'creator', 'poster'])
            ->dateRange($startDate, $endDate);

        if ($status) {
            $query->where('status', $status);
        }

        $entries = $query->orderBy('entry_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        $result = [];
        foreach ($entries as $entry) {
            $result[] = [
                'entry_number' => $entry->entry_number,
                'date' => $entry->entry_date,
                'description' => self::formatLedgerDescription($entry),
                'status' => $entry->status,
                'total_debits' => $entry->total_debits,
                'total_credits' => $entry->total_credits,
                'lines' => $entry->lines->map(function ($line) use ($entry) {
                    return [
                        'account_code' => $line->account->code,
                        'account_name' => $line->account->name,
                        'type' => $line->type,
                        'amount' => $line->amount,
                        'description' => self::formatLedgerDescription($entry, $line),
                    ];
                })->toArray(),
            ];
        }

        return [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'status' => $status,
            'entries' => $result,
        ];
    }

    /**
     * Get Cash Book Report
     * Shows all cash receipts and payments for a date range
     *
     * @param string|null $startDate
     * @param string|null $endDate
     * @param string|int|Account|null $cashAccount Cash account code, ID, or Account instance (default: '1100100')
     * @return array
     */


    public static function getCashBook(
        ?string $startDate = null,
        ?string $endDate = null,
        $cashAccount = null
    ): array {

        $startDate = $startDate ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $endDate ?? now()->toDateString();

        // 🔹 Find cash account
        if ($cashAccount === null) {
            $cashAccount = Account::where('code', '1100100')->first();
        } elseif (is_string($cashAccount)) {
            $cashAccount = Account::where('code', $cashAccount)->first();
        } elseif (is_int($cashAccount)) {
            $cashAccount = Account::find($cashAccount);
        }

        if (!$cashAccount instanceof Account) {
            throw new \Exception('Cash account not found.');
        }

        // ✅ FIX: Opening balance till PREVIOUS DAY
        $openingBalanceDate = Carbon::parse($startDate)->subDay()->toDateString();

        $openingBalance = $cashAccount->calculateBalanceFromEntries1($openingBalanceDate);

        // 🔹 Get transactions
        $lines = JournalEntryLine::where('account_id', $cashAccount->id)
            ->whereHas('journalEntry', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'posted')
                    ->whereDate('entry_date', '>=', $startDate)
                    ->whereDate('entry_date', '<=', $endDate);
            })
            ->with(['journalEntry' => function ($query) {
                $query->select('id', 'entry_number', 'entry_date', 'created_at', 'description', 'reference_type', 'reference_id');
            }, 'journalEntry.lines.account', 'journalEntry.vouchers'])
            ->with(['account' => function ($query) {
                $query->select('id', 'code', 'name');
            }])
            ->orderBy('journal_entry_id')
            ->orderBy('id')
            ->get()
            ->sortBy(function ($line) {
                $date = $line->journalEntry?->entry_date ? Carbon::parse($line->journalEntry->entry_date)->format('Y-m-d') : '';
                $time = $line->journalEntry?->created_at ? Carbon::parse($line->journalEntry->created_at)->format('Y-m-d H:i:s') : '';
                return $date . '|' . $time . '|' . str_pad((string) $line->journal_entry_id, 10, '0', STR_PAD_LEFT) . '|' . str_pad((string) $line->id, 10, '0', STR_PAD_LEFT);
            })
            ->values();

        $receipts = [];
        $payments = [];
        $runningBalance = $openingBalance;
        $totalReceipts = 0;
        $totalPayments = 0;

        foreach ($lines as $line) {

            $entry = $line->journalEntry;

            // 🔹 Get contra account
            $contraAccount = JournalEntryLine::where('journal_entry_id', $entry->id)
                ->where('account_id', '!=', $cashAccount->id)
                ->with('account')
                ->first();

            $transaction = [
                'date' => $entry->entry_date,
                'entry_number' => $entry->entry_number,
                'description' => self::formatLedgerDescription($entry, $line),
                'contra_account_code' => $contraAccount?->account?->code,
                'contra_account_name' => $contraAccount?->account?->name,
                'reference_type' => $entry->reference_type,
                'reference_id' => $entry->reference_id,
                'amount' => $line->amount,
            ];

            if ($line->isDebit()) {

                // ✅ Receipt
                $runningBalance += $line->amount;
                $totalReceipts += $line->amount;

                $transaction['balance'] = $runningBalance;
                $receipts[] = $transaction;
            } else {

                // ✅ Payment
                $runningBalance -= $line->amount;
                $totalPayments += $line->amount;

                $transaction['balance'] = $runningBalance;
                $payments[] = $transaction;
            }
        }

        return [
            'cash_account' => [
                'id' => $cashAccount->id,
                'code' => $cashAccount->code,
                'name' => $cashAccount->name,
            ],
            'start_date' => $startDate,
            'end_date' => $endDate,
            'opening_balance' => $openingBalance,
            'receipts' => $receipts,
            'payments' => $payments,
            'total_receipts' => $totalReceipts,
            'total_payments' => $totalPayments,
            'closing_balance' => $runningBalance,
        ];
    }
    /**
     * Get Day Book Report
     * Shows all transactions for a specific day
     *
     * @param string|null $date
     * @return array
     */
   
    public static function getDayBook(
        ?string $startDate = null,
        ?string $endDate = null,
        ?int $financialYearId = null
    ): array {

        /*
    |--------------------------------------------------------------------------
    | Determine Date Range
    |--------------------------------------------------------------------------
    */
        if ($financialYearId) {

            // Financial year selected
            $financialYear = FinancialYear::find($financialYearId);

            if (!$financialYear) {
                return [
                    'message' => 'Financial year not found.',
                ];
            }

            // When FY is selected, always use FY dates
            $startDate = Carbon::parse(
                $financialYear->start_date
            )->toDateString();

            $endDate = Carbon::parse(
                $financialYear->end_date
            )->toDateString();
        } else {

            // No FY selected - use passed dates
            $startDate = $startDate
                ? Carbon::parse($startDate)->toDateString()
                : now()->toDateString();

            $endDate = $endDate
                ? Carbon::parse($endDate)->toDateString()
                : now()->toDateString();
        }


        /*
    |--------------------------------------------------------------------------
    | Validate Date Range
    |--------------------------------------------------------------------------
    */

        if ($startDate > $endDate) {
            return [
                'message' => 'Start date cannot be greater than end date.',
            ];
        }


        /*
    |--------------------------------------------------------------------------
    | Get Journal Entries
    |--------------------------------------------------------------------------
    */


        $entries = JournalEntry::with(['lines.account', 'vouchers', 'creator', 'poster'])
            ->where('status', 'posted')
            ->whereBetween('entry_date', [$startDate, $endDate])
            ->orderBy('entry_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get();


        /*
    |--------------------------------------------------------------------------
    | Prepare Result
    |--------------------------------------------------------------------------
    */

        $transactions = [];

        $totalDebits = 0;
        $totalCredits = 0;


        foreach ($entries as $entry) {

            $entryDebits = 0;
            $entryCredits = 0;

            $lines = [];


            foreach ($entry->lines as $line) {

                $amount = (float) $line->amount;

                if ($line->isDebit()) {

                    $entryDebits += $amount;
                    $totalDebits += $amount;
                } else {

                    $entryCredits += $amount;
                    $totalCredits += $amount;
                }


                $lines[] = [

                    'account_code' => $line->account
                        ? $line->account->code
                        : null,

                    'account_name' => $line->account
                        ? $line->account->name
                        : null,

                    'type' => $line->type,

                    'amount' => $amount,

                    'description' => self::formatLedgerDescription($entry, $line),
                ];
            }


            $transactions[] = [

                'entry_number' =>
                $entry->entry_number,

                'date' =>
                $entry->entry_date,

                'description' => self::formatLedgerDescription($entry),

                'notes' =>
                $entry->notes,

                'reference_type' =>
                $entry->reference_type,

                'reference_id' =>
                $entry->reference_id,

                'created_by' =>
                $entry->creator
                    ? $entry->creator->name
                    : null,

                'posted_by' =>
                $entry->poster
                    ? $entry->poster->name
                    : null,

                'posted_at' =>
                $entry->posted_at,

                'lines' =>
                $lines,

                'total_debits' =>
                $entryDebits,

                'total_credits' =>
                $entryCredits,
            ];
        }


        /*
    |--------------------------------------------------------------------------
    | Return
    |--------------------------------------------------------------------------
    */

        return [

            'financial_year_id' =>
            $financialYearId,

            'startDate' =>
            $startDate,

            'endDate' =>
            $endDate,

            'transactions' =>
            $transactions,

            'total_debits' =>
            round($totalDebits, 2),

            'total_credits' =>
            round($totalCredits, 2),

            'is_balanced' =>
            abs(
                $totalDebits - $totalCredits
            ) < 0.01,

            'total_entries' =>
            count($transactions),
        ];
    }

    /**
     * Get Trial Balance for a specific financial year
     *
     * @param int|FinancialYear|null $financialYear
     * @param string|null $date Optional date within the financial year
     * @return array
     */


    /**
     * Get Balance Sheet for a specific financial year
     *
     * @param int|FinancialYear|null $financialYear
     * @param string|null $date Optional date within the financial year
     * @return array
     */
    public static function getBalanceSheetForFinancialYear($financialYear, ?string $date = null): array
    {
        if (!config('accounting.enable_financial_year')) {
            throw new \Exception('Financial year management is disabled. Enable it in config/accounting.php');
        }

        $fy = self::resolveFinancialYear($financialYear);

        if (!$fy) {
            throw new \Exception('Financial year not found.');
        }

        $date = $date ?? $fy->end_date->toDateString();

        // Ensure date is within financial year
        if (!$fy->containsDate($date)) {
            $date = $fy->end_date->toDateString();
        }

        return self::getBalanceSheet($date);
    }

    /**
     * Get Income Statement for a specific financial year
     *
     * @param int|FinancialYear|null $financialYear
     * @return array
     */
    public static function getIncomeStatementForFinancialYear($financialYear): array
    {
        if (!config('accounting.enable_financial_year')) {
            throw new \Exception('Financial year management is disabled. Enable it in config/accounting.php');
        }

        $fy = self::resolveFinancialYear($financialYear);

        if (!$fy) {
            throw new \Exception('Financial year not found.');
        }

        return self::getIncomeStatement(
            $fy->start_date->toDateString(),
            $fy->end_date->toDateString(),
            $fy->id
        );
    }
}
