<?php

namespace App\Services;

use App\Models\Account;
use App\Models\AccountBalance;
use App\Models\AutoIncrementMaster;
use App\Models\CompanyOpeningBalance;
use App\Models\User;

use App\Models\Employee;
use App\Models\FinancialYear;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\OpeningBalance;
use App\Models\SupplierOpeningBalance;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class OpeningBalanceService
{

    protected JournalEntryService $journalEntryService;

    public function __construct()
    {
        $this->journalEntryService = app(JournalEntryService::class);
    }
    /**
     * Whether the (newer) `type` column exists on company_opening_balance.
     */
    private function companyTableHasType(): bool
    {
        static $hasType = null;
        if ($hasType === null) {
            $hasType = Schema::hasColumn('company_opening_balance', 'type');
        }

        return $hasType;
    }

    /**
     * Restrict a CompanyOpeningBalance query to "company" (cash/bank accounts under 1100)
     * or "other" rows. A stored `type` wins; rows without one are classified by account.
     */
    private function applyCompanyTypeFilter($query, string $type): void
    {
        $cashParentId = Account::where('code', '1100')->value('id');
        $hasType = $this->companyTableHasType();

        $byAccount = function ($q) use ($cashParentId, $type) {
            if ($type === 'company') {
                $q->whereHas('account', fn($a) => $a->where('parent_id', $cashParentId));
            } else {
                $q->whereHas('account', fn($a) => $a->where(function ($w) use ($cashParentId) {
                    $w->where('parent_id', '!=', $cashParentId)->orWhereNull('parent_id');
                }));
            }
        };

        if ($hasType) {
            $query->where(function ($q) use ($type, $byAccount) {
                if ($type === 'company') {
                    $q->where('type', 'company');
                } else {
                    // "other" also holds customer/supplier balances entered on this page,
                    // which live in this table rather than the customer/supplier tables.
                    $q->whereNotNull('type')->whereNotIn('type', ['', 'company']);
                }
                $q->orWhere(function ($q2) use ($byAccount) {
                        $q2->where(fn($t) => $t->whereNull('type')->orWhere('type', ''));
                        $byAccount($q2);
                    });
            });
        } else {
            $byAccount($query);
        }
    }

    /**
     * Opening date shown for customer/supplier rows: those balances are carried in at the
     * start of the financial year their date belongs to (or the first year if earlier).
     */
    private function openingDateFor($date): ?string
    {
        if (!$date) {
            return null;
        }
        static $years = null;
        if ($years === null) {
            $years = FinancialYear::orderBy('start_date')->get()->map(fn($y) => [
                'start' => $y->start_date->format('Y-m-d'),
                'end' => $y->end_date->format('Y-m-d'),
            ])->all();
        }

        $day = \Carbon\Carbon::parse($date)->toDateString();
        foreach ($years as $year) {
            if ($day >= $year['start'] && $day <= $year['end']) {
                return $year['start'];
            }
        }
        if ($years && $day < $years[0]['start']) {
            return $years[0]['start'];
        }

        return $day;
    }

    /**
     * Count and total for each tab on the Opening Balance page.
     */
    private function tabSummary(): array
    {
        $company = CompanyOpeningBalance::query();
        $this->applyCompanyTypeFilter($company, 'company');
        $other = CompanyOpeningBalance::query();
        $this->applyCompanyTypeFilter($other, 'other');
        $customer = OpeningBalance::whereHas('customer', fn($q) => $q->where('is_outside', 0));
        $supplier = SupplierOpeningBalance::query();

        return [
            'company' => ['count' => (clone $company)->count(), 'total' => (float) (clone $company)->sum('opening_balance')],
            'customer' => ['count' => (clone $customer)->count(), 'total' => (float) (clone $customer)->sum('amount')],
            'supplier' => ['count' => (clone $supplier)->count(), 'total' => (float) (clone $supplier)->sum('amount')],
            'other' => ['count' => (clone $other)->count(), 'total' => (float) (clone $other)->sum('opening_balance')],
        ];
    }

    private function perPage($request): int
    {
        $perPage = (int) ($request->page_length ?: config('settings.pagination.perpage.admin'));

        return max(5, min($perPage, 100));
    }

    public function openingBalanceList($request, $platform = 'web')
    {


        try {
            $query = CompanyOpeningBalance::with('account');

            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->where('payment_mode', 'LIKE', "%{$request->search}%")
                        ->orWhereHas('account', function ($a) use ($request) {
                            $a->where('name', 'LIKE', "%{$request->search}%")
                                ->orWhere('code', 'LIKE', "%{$request->search}%");
                        });
                });
            }
            if (in_array($request->account_type, ['company', 'other'], true)) {
                $this->applyCompanyTypeFilter($query, $request->account_type);
            }
            if ($request->account_id) {
                $query->where('account_id', $request->account_id);
            }
            if ($request->startDate && $request->endDate) {

                $query->dateRange($request->startDate, $request->endDate);
            }

            if ($platform == 'web') {
                $result = $query->orderBy('created_at', 'DESC')->paginate($this->perPage($request));
                $items = collect($result->items())->map(function ($row) {
                    $data = $row->toArray();
                    // Plain Y-m-d: the date cast serialises as a UTC timestamp (previous day outside IST).
                    $data['opening_date'] = $row->opening_date ? $row->opening_date->format('Y-m-d') : null;
                    $data['name'] = $row->account->name ?? $row->payment_mode;
                    $data['code'] = $row->account->code ?? null;
                    $data['amount'] = (float) $row->opening_balance;

                    return $data;
                });
                $response = [
                    'opening_balances' => $items,
                    'pagination' => generatePaginationData($result),
                    'tabs' => $this->tabSummary(),
                ];
                return successResponse($response, 'Opening balances retrieved successfully.', 0, 200);
            } else {
                $result = $query->orderBy('created_at', 'DESC')->where('status', 1)->get();

                $response = [
                    'opening_balances' => $result,
                ];

                return successResponse($response, 'Opening balances retrieved successfully.', 0, 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 100, 200);
        }
    }

    public function openingBalanceCustomerList($request, $platform = 'web')
    {

        try {
            $query = OpeningBalance::with('customer')->whereHas('customer', function ($q) {
                $q->where('is_outside', 0);
            });

            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->WhereHas('customer', function ($customerQuery) use ($request) {
                        $customerQuery->where(
                            'customer_name',
                            'LIKE',
                            "%{$request->search}%"
                        );
                    });
                });
            }

            if ($platform == 'web') {
                $result = $query->orderBy('created_at', 'DESC')->paginate($this->perPage($request));
                $items = collect($result->items())->map(function ($row) {
                    $data = $row->toArray();
                    $data['opening_date'] = $this->openingDateFor($row->date);
                    $data['name'] = $row->customer->customer_name ?? 'Customer #' . $row->customer_id;
                    $data['code'] = null;
                    $data['amount'] = (float) $row->amount;
                    $data['paid_amount'] = (float) $row->paid_amount;

                    return $data;
                });
                $response = [
                    'opening_balances' => $items,
                    'pagination' => generatePaginationData($result),
                    'tabs' => $this->tabSummary(),
                ];
                return successResponse($response, 'Opening balances retrieved successfully.', 0, 200);
            } else {
                $result = $query->orderBy('created_at', 'DESC')->where('status', 1)->get();

                $response = [
                    'opening_balances' => $result,
                ];

                return successResponse($response, 'Opening balances retrieved successfully.', 0, 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 100, 200);
        }
    }
    public function openingBalanceSupplierList($request, $platform = 'web')
    {

        try {
            $query = SupplierOpeningBalance::with('supplier');

            if ($request->search) {
                $query->where(function ($q) use ($request) {
                    $q->WhereHas('supplier', function ($supplierQuery) use ($request) {
                        $supplierQuery->where(
                            'supplier_name',
                            'LIKE',
                            "%{$request->search}%"
                        );
                    });
                });
            }

            if ($platform == 'web') {
                $result = $query->orderBy('created_at', 'DESC')->paginate($this->perPage($request));
                $items = collect($result->items())->map(function ($row) {
                    $data = $row->toArray();
                    $data['opening_date'] = $this->openingDateFor($row->date);
                    $data['name'] = $row->supplier->supplier_name ?? 'Supplier #' . $row->supplier_id;
                    $data['code'] = null;
                    $data['amount'] = (float) $row->amount;
                    $data['paid_amount'] = (float) $row->paid_amount;

                    return $data;
                });
                $response = [
                    'opening_balances' => $items,
                    'pagination' => generatePaginationData($result),
                    'tabs' => $this->tabSummary(),
                ];
                return successResponse($response, 'Opening balances retrieved successfully.', 0, 200);
            } else {
                $result = $query->orderBy('created_at', 'DESC')->where('status', 1)->get();

                $response = [
                    'opening_balances' => $result,
                ];

                return successResponse($response, 'Opening balances retrieved successfully.', 0, 200);
            }
        } catch (Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 100, 200);
        }
    }


    public function openingBalanceStore($data, $platform = 'web')
    {

    
        try {

            if (!$data['start_date'] || !$data['account_id'] || $data['amount'] === null || $data['amount'] === '') {
                return errorResponse(null, 'Date, account and amount are required.', 100, 200);
            }

            $financialYear = FinancialYear::where('start_date', '<=', $data->start_date)
                ->where('end_date', '>=', $data->start_date)
                ->first();

            if (!$financialYear) {
                return errorResponse(null, 'No financial year covers the selected date.', 100, 200);
            }

            $alreadyExists = CompanyOpeningBalance::where('account_id', $data['account_id'])
                ->whereBetween('opening_date', [$financialYear->start_date, $financialYear->end_date])
                ->first();

            if ($alreadyExists) {
                return errorResponse(null, 'Opening balance for this account is already entered', 100, 200);
            }
            $account = Account::where('id', $data['account_id'])->first();

            DB::beginTransaction();


            if (!$account) {
                return errorResponse(null, 'Account not found.', 100, 200);
            }

            $row = [
                'account_id' => $data['account_id'],
                'opening_balance' => $data['amount'],
                'opening_date' => $data['start_date'],
                'payment_mode' => $account->name,
            ];
            if ($this->companyTableHasType()) {
                $row['type'] = $data['account_type'] ?: null;
            }

            $openingBalance = CompanyOpeningBalance::create($row);


            $journalEntry = $this->journalEntryService->createOpeningBalanceEntry([
                'date' => $data['start_date'],
                'amount' => $data['amount'],
                'reference_type' => 'App\\Models\\OpeningBalance',
                'reference_id' => $openingBalance->id,
                'description' => 'Opening balance entry',
                'account' => $account,
                'user_id' => $data['logged_user_id'],

            ]);
            if ($journalEntry) {
                // $currentBalance = $account->opening_balance;
                // $account->opening_balance = $currentBalance + $data['amount'];
                // $account->save();
                DB::commit();

                return successResponse($openingBalance, 'Opening balance created successfully.', 0, 200);
            } else {
                DB::rollBack();
                return errorResponse(null, 'Failed to create journal entry', 500);
            }
        } catch (Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }
    public function openingBalanceUpdate($data, $platform = 'web')
    {

        try {

            DB::beginTransaction();
            $openingBalance = CompanyOpeningBalance::findOrFail($data->id);

            $account = Account::findOrFail($openingBalance->account_id);

            $journalEntry = JournalEntry::where('reference_type', 'App\\Models\\OpeningBalance')
                ->where('reference_id', $openingBalance->id)
                ->first();

            if (!$journalEntry) {
                throw new Exception("Journal entry not found");
            }

            $oldAmount = $openingBalance->opening_balance;

            $openingBalance->update([
                'opening_balance' => $data['amount'],
                'opening_date' => $data['start_date'],
            ]);


            $journalEntry->update([
                'entry_date' => $data['start_date'],
                'description' => 'Updated opening balance entry',
            ]);


            $lines = JournalEntryLine::where('journal_entry_id', $journalEntry->id)->get();

            foreach ($lines as $line) {
                $line->update([
                    'amount' => $data['amount'],
                ]);
            }


            $account->opening_balance = ($account->opening_balance - $oldAmount) + $data['amount'];
            $account->save();

            $this->journalEntryService->updateOpeningBalanceEntry($journalEntry);
            $accountBalances = AccountBalance::where('account_id', $account->id)->get();
            foreach ($accountBalances as $balance) {
                $oldDebitAmount = $balance->debit_balance;
                $oldNetAmount = $balance->net_balance;
                $balance->debit_balance = ($balance->debit_balance - $oldDebitAmount) + $data['amount'];
                $balance->net_balance = ($balance->net_balance - $oldNetAmount) + $data['amount'] - $balance->credit_balance;
                $balance->save();
            }



            DB::commit();

            return successResponse(null, 'Opening balance updated successfully.', 0, 200);
        } catch (Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 100, 500);
        }
    }

    public function genarateEmpCode()
    {
        $auto_emp_code = AutoIncrementMaster::where('auto_code', 'AI_EMPLOYEE_CODE')->first();
        $currentValue = $auto_emp_code->auto_increment_general_value;
        $auto_emp_code->auto_increment_general_value = $currentValue + 1;
        $auto_emp_code->save();

        return $auto_emp_code->auto_prefix . $currentValue;
    }
}
