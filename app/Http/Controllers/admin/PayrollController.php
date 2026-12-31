<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\AdvanceSalary;
use App\Models\CommissionPayroll;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\EmployeesAccountTable;
use App\Models\FinancialYear;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\PaidCommission;
use App\Models\Payroll;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Voucher;
use App\Services\EmployeeService;
use App\Services\JournalEntryService;
use App\Services\PayrollPaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PayrollController extends Controller
{
    protected JournalEntryService $journalEntryService;

    protected EmployeeService $employeeService;

    protected PayrollPaymentService $payrollPaymentService;

    public function __construct(
        JournalEntryService $journalEntryService,
        EmployeeService $employeeService,
        PayrollPaymentService $payrollPaymentService
    ) {
        $this->journalEntryService = $journalEntryService;
        $this->employeeService = $employeeService;
        $this->payrollPaymentService = $payrollPaymentService;
    }

    /**
     * Display the payroll management page
     */
    public function index()
    {
        return view('admin.pages.payroll.index');
    }

    public function commission_index()
    {
        return view('admin.pages.commission.index');
    }

    public function advance_index()
    {
        return view('admin.pages.payroll.advance');
    }
    /**
     * Display the employee management page
     */
    // public function employeesPage()
    // {
    //     return view('admin.pages.payroll.employees');
    // }

    // ==================== EMPLOYEE MANAGEMENT (Users with salesman/salesexecutive roles) ====================

    /**
     * Get list of employees (Users with salesman/salesexecutive roles)
     */
    public function getEmployees(Request $request)
    {

        try {
            // $query = User::role(['salesman', 'salesexecutive', 'Salesman', 'SalesExecutive', 'sales_executive', 'sales_man'])
            //     ->with('roles');

            $query = Employee::whereIn('designation', ['salesman', 'salesexecutive', 'Salesman', 'SalesExecutive', 'sales_executive', 'sales_man'])->pluck('user_id');

            $employees = User::whereIn('id', $query)->get();

            // if ($request->search) {
            //     $search = $request->search;
            //     $query->where(function ($q) use ($search) {
            //         $q->where('name', 'like', "%{$search}%")
            //             ->orWhere('email', 'like', "%{$search}%")
            //             ->orWhere('phone', 'like', "%{$search}%");
            //     });
            // }

            // if ($request->has('status')) {
            //     $query->where('status', $request->status);
            // }

            // $employees = $query->orderBy('name')
            //     ->paginate($request->per_page ?? 15);

            // Add role name to each user
            // $items = collect($employees->items())->map(function ($user) {
            //     $user->role_name = $user->roles->pluck('name')->implode(', ');
            //     return $user;
            // });

            return successResponse([
                'employees' => $employees,

            ], 'Employees retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function getReferenceData($type)
    {
        switch ($type) {

            case 'customer':
                $data = Customer::select('id', 'customer_name as name')->get();
                break;

            case 'employee':
                $data = Employee::select('id', 'name')->get();
                break;

            case 'supplier':
                $data = Supplier::select('id', 'supplier_name as name')->get();
                break;

            case 'commission':
                $data = Employee::select('id', 'name')->get();
                break;
            case 'advance':
                $data = Employee::select('id', 'name')->get();
                break;

            default:
                $data = [];
        }

        return response()->json([
            'status' => 'Success',
            'data' => $data,
        ]);
    }

    /**
     * Update employee salary details
     */
    public function updateEmployee(Request $request, $id)
    {

        $request->validate([
            'basic_salary' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();
            $employee = Employee::findOrFail($id);

            $employee->update($request->only([
                'basic_salary',
                'allowance',
                'bank_name',
                'bank_account_no',
                'bank_ifsc',
            ]));

            DB::commit();

            return successResponse($employee, 'Employee salary details updated successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    /**
     * Get all users who can receive salary (for dropdown)
     */
    public function getSalaryEligibleUsers()
    {
        try {
            $users = User::role(['salesman', 'salesexecutive', 'Salesman', 'SalesExecutive', 'sales_executive', 'sales_man'])
                ->where('status', 'active')
                ->orderBy('name')
                ->get(['id', 'name', 'email', 'phone', 'basic_salary']);

            return successResponse($users, 'Salary eligible users retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    // ==================== PAYROLL MANAGEMENT ====================

    /**
     * Get list of payrolls
     */
    public function getPayrolls(Request $request)
    {
        try {
            $query = Payroll::with(['user', 'employee', 'creator']);

            if ($request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('payroll_no', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($usr) use ($search) {
                            $usr->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('employee', function ($emp) use ($search) {
                            $emp->where('name', 'like', "%{$search}%");
                        });
                });
            }

            if ($request->month && $request->year) {
                $query->forPeriod($request->month, $request->year);
            } elseif ($request->year) {
                $query->where('year', $request->year);
            }

            if ($request->user_id) {
                $query->where('user_id', $request->user_id);
            }

            if ($request->status) {
                $query->status($request->status);
            }

            $perPage = (int) ($request->per_page ?: 15);
            $perPage = max(5, min($perPage, 100));

            $payrolls = $query->orderBy('year', 'desc')
                ->orderBy('month', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            $paidAmounts = $this->payrollPaymentService->getPaidAmountsByPayrollIds(
                collect($payrolls->items())->pluck('id')->all()
            );

            // Add staff name to each payroll
            $items = collect($payrolls->items())->map(function ($payroll) use ($paidAmounts) {
                $payroll->staff_name = $payroll->user ? $payroll->user->name : ($payroll->employee ? $payroll->employee->name : 'N/A');
                $payroll->paid_amount = round((float) ($paidAmounts[$payroll->id] ?? 0), 2);
                $payroll->remaining_amount = round(max(0, (float) $payroll->net_salary - $payroll->paid_amount), 2);

                return $payroll;
            });

            return successResponse([
                'payrolls' => $items,
                'pagination' => generatePaginationData($payrolls),
            ], 'Payrolls retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function getEmployeeAdvanceBalance($employeeId)
    {
        try {
            $employee = Employee::findOrFail($employeeId);

            return successResponse([
                'advance_balance' => $this->getOutstandingAdvanceBalance($employee->id),
            ], 'Employee advance balance retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    private function getOutstandingAdvanceBalance(int $employeeId): float
    {
        $advanceAccount = $this->getEmployeeAdvanceAccount($employeeId);

        return $advanceAccount ? max(0, $advanceAccount->getCurrentBalance()) : 0;
    }

    private function getEmployeeAdvanceAccount(int $employeeId): ?Account
    {
        return Account::where('reference_type', 'advance')
            ->where('reference_id', $employeeId)
            ->first();
    }

    private function validatePayrollGenerationWindow(int $month, int $year): ?string
    {
        $periodStart = Carbon::create($year, $month, 1);
        $windowStart = $periodStart->copy()->endOfMonth()->startOfDay();
        $windowEnd = $periodStart->copy()->addMonthNoOverflow()->day(5)->endOfDay();

        if (!now()->betweenIncluded($windowStart, $windowEnd)) {
            return sprintf(
                'Payroll for %s can only be generated from %s to %s.',
                $periodStart->format('F Y'),
                $windowStart->format('M d, Y'),
                $windowEnd->format('M d, Y')
            );
        }

        return null;
    }

    /**
     * @return array{voucher_date: string, error: ?string}
     */
    private function resolvePayrollVoucherDate(Request $request): array
    {
        $voucherDate = $request->filled('voucher_date')
            ? Carbon::parse($request->voucher_date)->toDateString()
            : now()->toDateString();

        $financialYear = FinancialYear::whereDate('start_date', '<=', $voucherDate)
            ->whereDate('end_date', '>=', $voucherDate)
            ->first();

        if (!$financialYear) {
            return [
                'voucher_date' => $voucherDate,
                'error' => 'No financial year found for the selected voucher date.',
            ];
        }

        if ($financialYear->is_closed == 1) {
            return [
                'voucher_date' => $voucherDate,
                'error' => 'Financial year closed for the selected voucher date.',
            ];
        }

        return [
            'voucher_date' => $voucherDate,
            'error' => null,
        ];
    }

    /**
     * Create a new payroll record
     */
    public function storePayroll(Request $request)
    {

        $request->validate([
            'user_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
            'basic_salary' => 'required|numeric|min:0',
            'voucher_date' => 'nullable|date',
            'schedule_date' => 'nullable|date',
        ]);

        // if ($windowError = $this->validatePayrollGenerationWindow((int) $request->month, (int) $request->year)) {
        //     return errorResponse(null, $windowError, 400);
        // }

        $voucherResolution = $this->resolvePayrollVoucherDate($request);
        if ($voucherResolution['error']) {
            return errorResponse(null, $voucherResolution['error'], 422);
        }

        $voucherDate = $voucherResolution['voucher_date'];
        $scheduleDate = $request->filled('schedule_date')
            ? Carbon::parse($request->schedule_date)->toDateString()
            : null;

        DB::beginTransaction();
        try {

            $employee = Employee::findOrFail($request->user_id);

            // Check if an active (non-cancelled) payroll already exists for this month/year
            $exists = Payroll::where('employee_id', $employee->id)
                ->forPeriod($request->month, $request->year)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($exists) {
                DB::rollBack();
                return errorResponse(null, 'Payroll already exists for this employee for this month', 400);
            }

            $user = User::findOrFail($employee->user_id);

            // Generate payroll number
             $payrollNo = $this->generateNextPayrollNo();

            // $nextId = $lastPayroll ? $lastPayroll->id + 1 : 1;
            // $payrollNo = 'PAY-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

            // Calculate salaries
            $basicSalary = (float) $request->basic_salary;
            $allowances = (float) ($request->allowance ?? 0);
            $overtime = (float) ($request->overtime ?? 0);
            $bonus = (float) ($request->bonus ?? 0);
            $grossSalary = round($basicSalary + $allowances + $overtime + $bonus, 2);

            $regularDeductions = (float) ($request->deductions ?? 0);
            if ($regularDeductions > $grossSalary) {
                DB::rollBack();

                return errorResponse(null, 'Deductions cannot be more than the gross salary.', 422);
            }
            $advanceDeduction = round(min(
                $this->getOutstandingAdvanceBalance($employee->id),
                $grossSalary - $regularDeductions
            ), 2);
            $deductions = round($regularDeductions + $advanceDeduction, 2);
            $netSalary = round($grossSalary - $deductions, 2);
            $advanceAccount = $advanceDeduction > 0
                ? $this->getEmployeeAdvanceAccount($employee->id)
                : null;

            $payrollData = [
                'payroll_no' => $payrollNo,
                'user_id' => $employee->user_id,
                'employee_id' => $employee->id,
                'month' => $request->month,
                'year' => $request->year,
                'basic_salary' => $basicSalary,
                'allowances' => $allowances,
                'overtime' => $overtime,
                'bonus' => $bonus,
                'gross_salary' => $grossSalary,
                'deductions' => $deductions,
                'net_salary' => $netSalary,
                'working_days' => $request->working_days ?? 30,
                'present_days' => $request->present_days ?? 30,
                'leave_days' => $request->leave_days ?? 0,
                'status' => 'draft',
                'created_by' => Auth::id(),
                'notes' => $request->notes,
            ];

            if (Schema::hasColumn('payrolls', 'voucher_date')) {
                $payrollData['voucher_date'] = $voucherDate;
            }
            if (Schema::hasColumn('payrolls', 'schedule_date')) {
                $payrollData['schedule_date'] = $scheduleDate;
            }

            $payroll = $this->createOrRestorePayrollForPeriod(
                $employee->id,
                (int) $request->month,
                (int) $request->year,
                $payrollData
            );

            $account = Account::where('code', '9100')->first();

            $employeePayableAccountId = $this->payrollPaymentService
                ->resolveEmployeeSalaryPayableAccount($employee->id)
                ?->id;

            if (!$account || !$employeePayableAccountId) {
                DB::rollBack();

                return errorResponse(null, "Payroll accounts are not configured for employee {$employee->name}.", 422);
            }

            // $employeeAdvanceAccountTable = EmployeesAccountTable::where('account_type', 'advance')->where('employee_id', $employee->id)->first();
            // $employeeAdvanceAccount = Account::find($employeeAdvanceAccountTable->account_id);
            // // Get total advance
            // $advanceAmount = AdvanceSalary::where('employee_id', $employee->id)
            //     ->where('is_adjusted', false)
            //     ->sum('amount');
            // $advanceAccount = AdvanceSalary::where('employee_id', $employee->id)
            //     ->where('is_adjusted', false)->first();
            // $cashAccount = Account::find($advanceAccount->payment_mode)->payment_mode;
            $journalEntry = $this->journalEntryService->createPayrollEntry([
                'date' => $voucherDate,
                'reference_type' => 'App\\Models\\Payroll',
                'reference_id' => $payroll->id,
                'description' => 'Payroll payable: ' . $payroll->payroll_no . ' - ' . $payroll->id,
                'amount' => $payroll->net_salary,
                'expense_amount' => $payroll->net_salary + $advanceDeduction,
                'advance_amount' => $advanceDeduction,
                'advance_account_id' => $advanceAccount?->id,
                'user_id' => Auth::id(),
                'account_id' => $account->id,
                'cr_account_id' => $employeePayableAccountId,
                'payroll_no' =>  $payroll->payroll_no,
                'payroll_description' => $payroll->notes ?? $payroll->payroll_no,
                // 'cashAccount' => $cashAccount,
                // 'payment_mode' => $expense->payment_mode,
                // 'advanceAmount' => $advanceAmount,
                // 'employeeAdvanceAccount' => $employeeAdvanceAccount,
                'employee_id' => $employee->id,
            ]);

            //     // Adjust Advance
            // if ($advanceAmount > 0) {

            //     AdvanceSalary::where('employee_id', $employee->id)
            //         ->update(['is_adjusted' => true]);
            // }
            if ($journalEntry) {
                $payroll->update(['journal_entry_id' => $journalEntry->id]);
                DB::commit();

                return successResponse($payroll->load('user'), 'Payroll created successfully', 0, 200);
            } else {
                DB::rollBack();
                return errorResponse(null, 'Failed to create journal entry for the Payroll', 500);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    /**
     * Get a single payroll
     */
    public function showPayroll($id)
    {
        try {
            $payroll = Payroll::with(['user', 'employee', 'creator', 'approver', 'journalEntry.lines'])
                ->findOrFail($id);
            $payroll->staff_name = $payroll->user ? $payroll->user->name : ($payroll->employee ? $payroll->employee->name : 'N/A');
            $payroll->paid_amount = $this->getPayrollPaidAmount($payroll->id);
            $payroll->remaining_amount = round(max(0, (float) $payroll->net_salary - $payroll->paid_amount), 2);

            return successResponse($payroll, 'Payroll retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    /**
     * Normalize split or single payment request payload against the expected target amount.
     *
     * @return array{payments: array<int, array{payment_mode: string, amount: float}>, total: float, summary: string, error: ?string}
     */
    private function normalizeSplitPayments(Request $request, float $targetAmount, float $legacyAmount, string $targetLabel, bool $allowPartial = false): array
    {
        if ($request->filled('payments')) {
            $payments = collect($request->input('payments', []))
                ->map(fn($row) => [
                    'payment_mode' => (string) ($row['payment_mode'] ?? ''),
                    'amount' => round((float) ($row['amount'] ?? 0), 2),
                ])
                ->filter(fn($row) => $row['amount'] > 0)
                ->values()
                ->all();

            $totalPaymentAmount = round(collect($payments)->sum('amount'), 2);
            $expectedAmount = round($targetAmount, 2);

            if ($allowPartial && ($totalPaymentAmount <= 0 || $totalPaymentAmount > $expectedAmount)) {
                return [
                    'payments' => [],
                    'total' => 0,
                    'summary' => '',
                    'error' => 'Payment total must be greater than zero and cannot exceed the remaining net salary.',
                ];
            }

            if (!$allowPartial && abs($totalPaymentAmount - $expectedAmount) > 0.01) {
                return [
                    'payments' => [],
                    'total' => 0,
                    'summary' => '',
                    'error' => "Total payment amount must match the {$targetLabel}.",
                ];
            }

            if ($expectedAmount > 0 && empty($payments)) {
                return [
                    'payments' => [],
                    'total' => 0,
                    'summary' => '',
                    'error' => 'Enter at least one payment amount greater than zero.',
                ];
            }

            $summary = count($payments) > 1
                ? collect($payments)->map(fn($p) => $p['payment_mode'] . ': ' . number_format($p['amount'], 2, '.', ''))->implode(', ')
                : ($payments[0]['payment_mode'] ?? (string) $request->input('payments.0.payment_mode', 'cash'));

            return [
                'payments' => $payments,
                'total' => $totalPaymentAmount,
                'summary' => $summary,
                'error' => null,
            ];
        }

        $summary = (string) $request->payment_mode;

        return [
            'payments' => [[
                'payment_mode' => $summary,
                'amount' => $legacyAmount,
            ]],
            'total' => $legacyAmount,
            'summary' => $summary,
            'error' => null,
        ];
    }

    /**
     * Approve and Pay payroll - Creates journal entry
     */
    public function payPayroll(Request $request, $id)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'payment_mode' => 'required_without:payments|nullable|string',
            'payments' => 'required_without:payment_mode|array|min:1',
            'payments.*.payment_mode' => 'required_with:payments|string',
            'payments.*.amount' => 'required_with:payments|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $payroll = Payroll::with(['user', 'employee'])
                ->lockForUpdate()
                ->findOrFail($id);

            if ($payroll->status === 'paid') {
                DB::rollBack();
                return errorResponse(null, 'Payroll already paid', 400);
            }

            if ($payroll->status === 'cancelled') {
                DB::rollBack();
                return errorResponse(null, 'Cannot pay a cancelled payroll', 400);
            }
            $financialYear = FinancialYear::whereDate('start_date', '<=', $request->payment_date)
                ->whereDate('end_date', '>=', $request->payment_date)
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
            // Get staff name
            $staffName = $payroll->user ? $payroll->user->name : ($payroll->employee ? $payroll->employee->name : 'Unknown');

            // Create Journal Entry for salary payment
            $monthName = date('F', mktime(0, 0, 0, $payroll->month, 1));
            $period = $monthName . ' ' . $payroll->year;
            $employeePayableAccount = $this->payrollPaymentService
                ->resolveEmployeeSalaryPayableAccount((int) $payroll->employee_id);
            if (!$employeePayableAccount) {
                DB::rollBack();
                return errorResponse(null, 'Employee salary payable account not found.', 404);
            }

            $paidAmount = $this->getPayrollPaidAmount($payroll->id);
            $remainingAmount = round(max(0, (float) $payroll->net_salary - $paidAmount), 2);
            if ($remainingAmount <= 0) {
                DB::rollBack();
                return errorResponse(null, 'Payroll has no remaining salary to pay.', 400);
            }

            $normalized = $this->normalizeSplitPayments(
                $request,
                $remainingAmount,
                $remainingAmount,
                'remaining net salary',
                true
            );

            if ($normalized['error']) {
                DB::rollBack();
                return errorResponse(null, $normalized['error'], 422);
            }

            $payments = $normalized['payments'];
            $totalPaymentAmount = $normalized['total'];
            $paymentModeSummary = $normalized['summary'];

            $journalEntry = $this->journalEntryService->createPayrollPaymentEntry([
                'date' => $request->payment_date,
                'reference_type' => 'App\\Models\\PayrollPayment',
                'reference_id' => $payroll->id,
                'description' => 'Salary Payment: ' . $staffName . ' - ' . $period,
                'amount' => $totalPaymentAmount,
                'total_salary' => $payroll->net_salary,
                'user_id' => Auth::id(),
                'account_id' => $employeePayableAccount->id,
                'employee_id' => $request->employee_id ?? $payroll->employee_id,
                'employee_name' => $staffName,
                'period' => $period,
                'payment_mode' => $paymentModeSummary,
                'payments' => $payments,
                'payroll_no' =>  $payroll->payroll_no,
                'payroll_description' => $payroll->notes ?? $payroll->payroll_no,
                // 'payment_mode' => $expense->payment_mode,
            ]);

            if ($journalEntry) {
                $newPaidAmount = round($paidAmount + $totalPaymentAmount, 2);
                $newRemainingAmount = round(max(0, (float) $payroll->net_salary - $newPaidAmount), 2);

                $payroll->update([
                    'status' => $newRemainingAmount === 0.0 ? 'paid' : 'partial',
                    'payment_date' => $request->payment_date,
                    'payment_mode' => $paymentModeSummary,
                    'reference_no' => $request->reference_no,
                    'approved_by' => Auth::id(),
                ]);

                DB::commit();

                $payroll = $payroll->fresh(['user', 'employee', 'journalEntry']);
                $payroll->paid_amount = $newPaidAmount;
                $payroll->remaining_amount = $newRemainingAmount;

                return successResponse($payroll, $newRemainingAmount === 0.0
                    ? 'Payroll paid successfully with journal entry'
                    : 'Partial payroll payment recorded successfully', 0, 200);
            } else {
                DB::rollBack();

                return errorResponse(null, 'Failed to create journal entry, Check your account balances', 500);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    private function getPayrollPaidAmount(int $payrollId): float
    {
        return $this->payrollPaymentService->getPaidAmount($payrollId);
    }

    /**
     * Cancel a payroll
     */
    public function cancelPayroll($id)
    {
        DB::beginTransaction();
        try {
            $payroll = Payroll::findOrFail($id);

            if ($this->payrollPaymentService->hasActiveVoucherPayments($payroll->id)) {
                DB::rollBack();

                return errorResponse(
                    null,
                    'Cannot cancel payroll with active voucher payments. Reject or reverse the payment voucher first.',
                    400
                );
            }

            $journalEntries = JournalEntry::where(function ($query) use ($payroll) {
                $query->where(function ($query) use ($payroll) {
                    $query->where('reference_type', 'App\\Models\\Payroll')
                        ->where('reference_id', $payroll->id);
                })->orWhere(function ($query) use ($payroll) {
                    $query->where('reference_type', 'App\\Models\\PayrollPayment')
                        ->where('reference_id', $payroll->id);
                });
            })->get()->keyBy('id');

            if ($payroll->journalEntry) {
                $journalEntries->put($payroll->journalEntry->id, $payroll->journalEntry);
            }

            foreach ($journalEntries as $journalEntry) {
                if ($journalEntry->status === 'posted') {
                    $journalEntry->reverse('Payroll cancelled: ' . $payroll->payroll_no);
                } elseif ($journalEntry->status === 'draft') {
                    $journalEntry->update(['status' => 'reversed']);
                    Voucher::where('journal_entry_id', $journalEntry->id)
                        ->update(['voucher_status' => 'rejected']);
                }
            }

            $payroll->update(['status' => 'cancelled']);

            DB::commit();

            return successResponse(null, 'Payroll cancelled successfully', 0, 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    /**
     * Return the employees and calculated amounts shown before bulk payroll is generated.
     */
    public function getBulkPayrollPreview(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
        ]);

        try {
            $employees = Employee::query()
                ->where('is_active', 1)
                ->where('basic_salary', '>', 0)
                ->whereDoesntHave('payrolls', function ($query) use ($request) {
                    $query->forPeriod($request->month, $request->year)
                        ->where('status', '!=', 'cancelled');
                })
                ->orderBy('name')
                ->get();

            $items = $employees->map(function ($employee) {
                $basicSalary = round((float) $employee->basic_salary, 2);
                $allowances = round((float) ($employee->allowance ?? 0), 2);
                $grossSalary = round($basicSalary + $allowances, 2);
                $advance = round(min($this->getOutstandingAdvanceBalance($employee->id), $grossSalary), 2);

                return [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                    'basic_salary' => $basicSalary,
                    'allowances' => $allowances,
                    'overtime' => 0,
                    'regular_deductions' => 0,
                    'advance_deduction' => $advance,
                    'payable' => round($grossSalary - $advance, 2),
                ];
            })->values();

            return successResponse(['items' => $items], 'Bulk payroll preview retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    /**
     * Generate payroll for the employees confirmed in the bulk payroll preview.
     */
    public function generateBulkPayroll(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
            'voucher_date' => 'nullable|date',
            'schedule_date' => 'nullable|date',
            'items' => 'nullable|array',
            'items.*.employee_id' => 'required_with:items|integer|distinct|exists:employees,id',
            'items.*.overtime' => 'nullable|numeric|min:0',
            'items.*.deductions' => 'nullable|numeric|min:0',
        ]);

        // if ($windowError = $this->validatePayrollGenerationWindow((int) $request->month, (int) $request->year)) {
        //     return errorResponse(null, $windowError, 400);
        // }

        $voucherResolution = $this->resolvePayrollVoucherDate($request);
        if ($voucherResolution['error']) {
            return errorResponse(null, $voucherResolution['error'], 422);
        }

        $voucherDate = $voucherResolution['voucher_date'];
        $scheduleDate = $request->filled('schedule_date')
            ? Carbon::parse($request->schedule_date)->toDateString()
            : null;
        $hasVoucherDateColumn = Schema::hasColumn('payrolls', 'voucher_date');
        $hasScheduleDateColumn = Schema::hasColumn('payrolls', 'schedule_date');

        DB::beginTransaction();
        try {
            // Get all users with salesman/salesexecutive roles
            // $users = User::role(['salesman', 'salesexecutive', 'Salesman', 'SalesExecutive', 'sales_executive', 'sales_man'])
            //     ->where('status', 'active')
            //     ->get();

            $employees = Employee::where('is_active', 1)
                ->where('basic_salary', '>', 0)
                ->get()
                ->keyBy('id');
            $requestedItems = collect($request->input('items', []))->keyBy('employee_id');
            if ($request->has('items')) {
                $employees = $employees->only($requestedItems->keys()->all());
                if ($employees->count() !== $requestedItems->count()) {
                    throw new \RuntimeException('One or more selected employees are inactive or do not have a basic salary.');
                }
            }
            $created = 0;
            $skipped = 0;

            foreach ($employees as $employee) {
                // Check if an active (non-cancelled) payroll already exists
                $exists = Payroll::where('employee_id', $employee->id)
                    ->forPeriod($request->month, $request->year)
                    ->where('status', '!=', 'cancelled')
                    ->exists();

                if ($exists) {
                    $skipped++;

                    continue;
                }

                // Generate payroll number
                // $lastPayroll = Payroll::withTrashed()->orderBy('id', 'desc')->first();
                // $nextId = $lastPayroll ? $lastPayroll->id + 1 : 1;
                // $payrollNo = 'PAY-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
                $payrollNo = $this->generateNextPayrollNo();
                $item = $requestedItems->get($employee->id, []);
                $basicSalary = (float) $employee->basic_salary;
                $allowances = (float) ($employee->allowance ?? 0);
                $overtime = (float) ($item['overtime'] ?? 0);
                $regularDeductions = (float) ($item['deductions'] ?? 0);
                $grossSalary = round($basicSalary + $allowances + $overtime, 2);
                if ($regularDeductions > $grossSalary) {
                    throw new \RuntimeException("Deductions cannot exceed gross salary for employee {$employee->name}.");
                }
                $advanceDeduction = round(min(
                    $this->getOutstandingAdvanceBalance($employee->id),
                    $grossSalary - $regularDeductions
                ), 2);
                $totalDeductions = round($regularDeductions + $advanceDeduction, 2);
                $netSalary = round($grossSalary - $totalDeductions, 2);

                $user_id = $employee->user_id;

                $payrollData = [
                    'payroll_no' => $payrollNo,
                    'employee_id' => $employee->id,
                    'user_id' => $user_id,
                    'month' => $request->month,
                    'year' => $request->year,
                    'basic_salary' => $basicSalary,
                    'allowances' => $allowances,
                    'overtime' => $overtime,
                    'bonus' => 0,
                    'gross_salary' => $grossSalary,
                    'deductions' => $totalDeductions,
                    'net_salary' => $netSalary,
                    'working_days' => $request->working_days ?? 30,
                    'present_days' => $request->working_days ?? 30,
                    'leave_days' => 0,
                    'status' => 'draft',
                    'created_by' => Auth::id(),
                ];

                if ($hasVoucherDateColumn) {
                    $payrollData['voucher_date'] = $voucherDate;
                }
                if ($hasScheduleDateColumn) {
                    $payrollData['schedule_date'] = $scheduleDate;
                }

                $payroll = $this->createOrRestorePayrollForPeriod(
                    $employee->id,
                    (int) $request->month,
                    (int) $request->year,
                    $payrollData
                );

                $expenseAccount = Account::where('code', '9100')->first();
                $employeePayableAccountId = $this->payrollPaymentService
                    ->resolveEmployeeSalaryPayableAccount($employee->id)
                    ?->id;

                if (!$expenseAccount || !$employeePayableAccountId) {
                    throw new \RuntimeException(
                        "Payroll accounts are not configured for employee {$employee->name}."
                    );
                }

                $advanceAccount = $advanceDeduction > 0
                    ? $this->getEmployeeAdvanceAccount($employee->id)
                    : null;
                $journalEntry = $this->journalEntryService->createPayrollEntry([
                    'date' => $voucherDate,
                    'reference_type' => 'App\\Models\\Payroll',
                    'reference_id' => $payroll->id,
                    'description' => 'Payroll payable: ' . $payroll->payroll_no . ' - ' . $payroll->id,
                    'amount' => $netSalary,
                    // Regular deductions reduce salary expense; advance recovery is credited separately.
                    'expense_amount' => $netSalary + $advanceDeduction,
                    'advance_amount' => $advanceDeduction,
                    'advance_account_id' => $advanceAccount?->id,
                    'user_id' => Auth::id(),
                    'account_id' => $expenseAccount->id,
                    'cr_account_id' => $employeePayableAccountId,
                    'payroll_no' => $payroll->payroll_no,
                    'payroll_description' => $payroll->notes ?? $payroll->payroll_no,
                    'employee_id' => $employee->id,
                ]);

                if (!$journalEntry) {
                    throw new \RuntimeException(
                        "Failed to create payroll journal entry for employee {$employee->name}."
                    );
                }

                $payroll->update(['journal_entry_id' => $journalEntry->id]);
                $created++;
            }

            DB::commit();

            return successResponse([
                'created' => $created,
                'skipped' => $skipped,
            ], "Payroll generated: {$created} created, {$skipped} skipped", 0, 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    private function generateNextPayrollNo(): string
    {
        $lastPayroll = Payroll::withTrashed()->orderBy('id', 'desc')->first();
        $nextId = $lastPayroll ? $lastPayroll->id + 1 : 1;

        do {
            $payrollNo = 'PAY-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);
            $exists = Payroll::withTrashed()->where('payroll_no', $payrollNo)->exists();
            $nextId++;
        } while ($exists);

        return $payrollNo;
    }

    private function createOrRestorePayrollForPeriod(int $employeeId, int $month, int $year, array $payrollData): Payroll
    {
        $existingCancelled = Payroll::withTrashed()
            ->where('employee_id', $employeeId)
            ->forPeriod($month, $year)
            ->first();

        if ($existingCancelled) {
            if ($existingCancelled->trashed()) {
                $existingCancelled->restore();
            }

            $existingCancelled->update(array_merge([
                'payment_date' => null,
                'payment_mode' => null,
                'reference_no' => null,
                'approved_by' => null,
                'journal_entry_id' => null,
                'notes' => null,
            ], $payrollData));

            return $existingCancelled->fresh();
        }

        return Payroll::create($payrollData);
    }

    /**
     * Get payroll summary
     */
    public function getSummary(Request $request)
    {
        try {
            $year = $request->year ?? now()->year;
            // A year without a month summarises the whole year (matches the list filter).
            $month = $request->month ?? ($request->year ? null : now()->month);

            $query = $month ? Payroll::forPeriod($month, $year) : Payroll::where('year', $year);
            $periodPayrolls = (clone $query)->get(['id', 'status', 'net_salary']);

            $summary = $query
                ->select(
                    DB::raw('COUNT(*) as total_payrolls'),
                    DB::raw('SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) as paid_count'),
                    DB::raw('SUM(CASE WHEN status IN ("draft", "approved", "partial") THEN 1 ELSE 0 END) as draft_count'),
                    DB::raw('SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled_count'),
                    DB::raw('SUM(gross_salary) as total_gross'),
                    DB::raw('SUM(deductions) as total_deductions')
                )
                ->first();

            $periodPaidAmounts = collect(
                $this->payrollPaymentService->getPaidAmountsByPayrollIds($periodPayrolls->pluck('id')->all())
            );

            $summary->total_paid = round($periodPaidAmounts->sum(), 2);
            $summary->total_pending = round($periodPayrolls
                ->whereIn('status', ['draft', 'approved', 'partial'])
                ->sum(function ($payroll) use ($periodPaidAmounts) {
                    return max(0, (float) $payroll->net_salary - (float) ($periodPaidAmounts[$payroll->id] ?? 0));
                }), 2);

            return successResponse([
                'month' => $month,
                'year' => $year,
                'summary' => $summary,
            ], 'Payroll summary retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function getCommissionList(Request $request)
    {
        try {
            $query = CommissionPayroll::with(['user', 'employee', 'creator']);

            if ($request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('commission_no', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($usr) use ($search) {
                            $usr->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('employee', function ($emp) use ($search) {
                            $emp->where('name', 'like', "%{$search}%");
                        });
                });
            }

            if ($request->month && $request->year) {
                $query->forPeriod($request->month, $request->year);
            } elseif ($request->year) {
                $query->where('year', $request->year);
            }

            if ($request->user_id) {
                $query->where('user_id', $request->user_id);
            }

            // Totals for the current search/period, independent of the status filter.
            $summary = (clone $query)->without(['user', 'employee', 'creator'])
                ->select(
                    DB::raw('COUNT(*) as total_count'),
                    DB::raw('SUM(CASE WHEN status = "paid" THEN 1 ELSE 0 END) as paid_count'),
                    DB::raw('SUM(CASE WHEN status IN ("draft", "approved") THEN 1 ELSE 0 END) as pending_count'),
                    DB::raw('SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled_count'),
                    DB::raw('SUM(CASE WHEN status = "paid" THEN commission ELSE 0 END) as total_paid'),
                    DB::raw('SUM(CASE WHEN status IN ("draft", "approved") THEN commission ELSE 0 END) as total_pending'),
                    DB::raw('SUM(CASE WHEN status <> "cancelled" THEN commission ELSE 0 END) as total_commission')
                )
                ->first();

            if ($request->status) {
                $query->status($request->status);
            }

            $perPage = (int) ($request->per_page ?: 15);
            $perPage = max(5, min($perPage, 100));

            $payrolls = $query->orderBy('year', 'desc')
                ->orderBy('id', 'desc')
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            // Add staff name to each payroll
            $items = collect($payrolls->items())->map(function ($payroll) {
                $payroll->staff_name = $payroll->user ? $payroll->user->name : ($payroll->employee ? $payroll->employee->name : 'N/A');

                return $payroll;
            });

            return successResponse([
                'payrolls' => $items,
                'pagination' => generatePaginationData($payrolls),
                'summary' => $summary,
            ], 'Payrolls retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function cancelCommission($id)
    {
        DB::beginTransaction();

        try {

            $commission = CommissionPayroll::findOrFail($id);

            if ($commission->status == 'paid') {
                return errorResponse(null, 'Paid commission cannot be cancelled', 400);
            }

            $commission->update([
                'status' => 'cancelled'
            ]);

            DB::commit();

            return successResponse(null, 'Commission cancelled successfully', 0, 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function storeCommission(Request $request)
    {

        $request->validate([
            'user_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
            'total_commission' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {

            $employee = Employee::findOrFail($request->user_id);

            // Check if payroll already exists for this month/year
            $exists = CommissionPayroll::where('employee_id', $employee->id)
                ->forPeriod($request->month, $request->year)
                ->exists();

            if ($exists) {
                return errorResponse(null, 'Commission Payroll already exists for this user for this month', 400);
            }



            // Generate payroll number
            $lastPayroll = CommissionPayroll::withTrashed()->orderBy('id', 'desc')->first();

            $nextId = $lastPayroll ? $lastPayroll->id + 1 : 1;
            $payrollNo = 'COMMISSION-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

            // Calculate salaries
            $total_commission = $request->total_commission;

            $payroll = CommissionPayroll::create([

                'employee_id' => $employee->id,
                'commission_no' => $payrollNo,
                'month' => $request->month,
                'year' => $request->year,
                'commission' => $total_commission,
                'status' => 'draft',

                'created_by' => Auth::id(),
                'notes' => $request->notes,
            ]);

            $lastDay = Carbon::create($request->year, $request->month, 1)->endOfMonth()->toDateString();
            $account = Account::where('code', '9500')->first();
            $employeePayableAccount = Account::where('reference_type', 'commission')
                ->where('reference_id', $employee->id)
                ->where('is_active', 1)
                ->first();



            $journalEntry = $this->journalEntryService->createCommissionEntry([
                'date' => $lastDay,
                'reference_type' => 'App\\Models\\Commission',
                'reference_id' => $payroll->id,
                'description' => 'Commission payable: ' . $payroll->commission_no . ' - ' . $payroll->id,
                'amount' => $payroll->commission,
                'user_id' => Auth::id(),
                'account_id' => $account->id,
                'cr_account_id' => $employeePayableAccount->id,
                'commission_no' =>  $payroll->commission_no,
                'payroll_description' => $payroll->notes ?? $payroll->payroll_no,

            ]);

            if ($journalEntry) {
                DB::commit();

                return successResponse($payroll->load('user'), 'Payroll created successfully', 0, 200);
            } else {
                return errorResponse(null, 'Failed to create journal entry', 500);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }
    public function payCommission(Request $request, $id)
    {


        $request->validate([
            'employee_id' => 'required',
            'commission' => 'required',
            'payment_date' => 'required|date',
            'payment_mode' => 'required_without:payments|nullable|string',
            'payments' => 'required_without:payment_mode|array|min:1',
            'payments.*.payment_mode' => 'required_with:payments|string',
            'payments.*.amount' => 'required_with:payments|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {

            $financialYear = FinancialYear::whereDate('start_date', '<=', $request->payment_date)
                ->whereDate('end_date', '>=', $request->payment_date)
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
            $employee = Employee::where('id', $request->employee_id)->lockForUpdate()->first();
            $payroll = CommissionPayroll::with(['user', 'employee'])->findOrFail($id);

            if ($payroll->status === 'paid') {
                DB::rollBack();
                return errorResponse(null, 'Commission already paid', 400);
            }

            if ($payroll->status === 'cancelled') {
                DB::rollBack();
                return errorResponse(null, 'Cannot pay a cancelled commission', 400);
            }

            $staffName = $payroll->user ? $payroll->user->name : ($payroll->employee ? $payroll->employee->name : 'Unknown');

            // Create Journal Entry for commission payment
            $monthName = date('F', mktime(0, 0, 0, $payroll->month, 1));
            $period = $monthName . ' ' . $payroll->year;
            $employeePayableAccountTable = EmployeesAccountTable::where('account_type', 'commission')->where('employee_id', $payroll->employee_id)->first();
            $employeePayableAccount = $employeePayableAccountTable
                ? Account::find($employeePayableAccountTable->account_id)
                : Account::where('reference_type', 'commission')->where('reference_id', $payroll->employee_id)->first();

            if (!$employeePayableAccount) {
                DB::rollBack();
                return errorResponse(null, 'Employee commission payable account not found.', 404);
            }

            $normalized = $this->normalizeSplitPayments(
                $request,
                (float) $payroll->commission,
                (float) $payroll->commission,
                'commission amount'
            );

            if ($normalized['error']) {
                DB::rollBack();
                return errorResponse(null, $normalized['error'], 422);
            }

            $payments = $normalized['payments'];
            $totalPaymentAmount = $normalized['total'];
            $paymentModeSummary = $normalized['summary'];

            $journalEntry = $this->journalEntryService->createCommissionPaymentEntry([

                'date' => $request->payment_date,
                'reference_type' => 'App\\Models\\CommissionPayment',
                'reference_id' => $payroll->id,
                'description' => 'Commission Payment: ' . $staffName . ' - ' . $period,
                'amount' => $totalPaymentAmount,
                'user_id' => Auth::id(),
                'account_id' => $employeePayableAccount->id,
                'employee_id' => $request->employee_id,
                'employee_name' => $staffName,
                'period' => $period,
                'payment_mode' => $paymentModeSummary,
                'payments' => $payments,
                'payroll_no' =>  $payroll->payroll_no,
                'payroll_description' => $payroll->notes ?? $payroll->payroll_no,
            ]);


            // if ($employee->commission < $request->commission) {
            //     throw new \Exception('Insufficient commission');
            // }


            // $employee->decrement('commission', $request->commission);
            if ($journalEntry) {
                $payroll->update([
                    'status' => 'paid',
                    'payment_date' => $request->payment_date,
                    'payment_mode' => $paymentModeSummary,
                    'approved_by' => Auth::id(),
                    'journal_entry_id' => $journalEntry->id,
                ]);
                DB::commit();

                return successResponse(null, 'Commission paid successfully with journal entry', 0, 200);
            } else {
                DB::rollBack();
                return errorResponse(null, 'Failed to create journal entry, Check your account balances', 500);
            }
        } catch (\Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }



    public function storeAdvance(Request $request)
    {

        $request->validate([
            'user_id' => 'required|exists:employees,id',
            'advance_salary' => 'required|numeric|min:0',
            'advance_date' => 'required|date',
            'notes' => 'nullable|string',
            'payment_mode' => 'required|exists:accounts,id',
        ]);

        DB::beginTransaction();
        try {

            $financialYear = FinancialYear::whereDate('start_date', '<=', $request->advance_date)
                ->whereDate('end_date', '>=', $request->advance_date)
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
            $employee = Employee::findOrFail($request->user_id);

            $user = User::findOrFail($employee->user_id);

            $advanceData = [
                'employee_id' => $employee->id,
                'amount' => $request->advance_salary,
                'date' => $request->advance_date,
                'remarks' => $request->notes,
                'payment_mode' => $request->payment_mode,
            ];

            if (Schema::hasColumn('advance_salaries', 'status')) {
                $advanceData['status'] = 'pending';
            }

            $advance = AdvanceSalary::create($advanceData);


            $employeeAdvanceAccount = EmployeesAccountTable::where('account_type', 'advance')->where('employee_id', $employee->id)->first();

            $journalEntry = $this->journalEntryService->createAdvancePaymentEntry([
                'date' => $request->advance_date,
                'reference_type' => 'App\\Models\\AdvanceSalary',
                'reference_id' => $advance->id,
                'description' => 'Advance Payment: ' . $employee->name,
                'amount' => $request->advance_salary,
                'user_id' => Auth::id(),
                'account_id' => $employeeAdvanceAccount->account_id,

                'payment_mode' => $request->payment_mode,
            ]);

            // // Accounts
            if ($journalEntry) {
                if (Schema::hasColumn('advance_salaries', 'journal_entry_id')) {
                    $advance->update(['journal_entry_id' => $journalEntry->id]);
                }

                DB::commit();

                $advance->status = 'pending';

                return successResponse($advance->load('employee'), 'Advance Payment Paid successfully', 0, 200);
            } else {
                DB::rollBack();
                return errorResponse(null, 'Failed to create journal entry for the Advance Payment', 500);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return errorResponse(null, $e->getMessage(), 500);
        }
    }


    public function getAdvances(Request $request)
    {
        try {
            $relations = ['employee', 'user', 'referenceJournalEntry.vouchers'];
            if (Schema::hasColumn('advance_salaries', 'journal_entry_id')) {
                $relations[] = 'journalEntry.vouchers';
            }
            $query = AdvanceSalary::with($relations);

            if ($request->search) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('remarks', 'like', "%{$search}%")
                        ->orWhereHas('employee', function ($emp) use ($search) {
                            $emp->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('user', function ($usr) use ($search) {
                            $usr->where('name', 'like', "%{$search}%");
                        });
                });
            }

            if ($request->filled('employee_id')) {
                $query->where('employee_id', $request->employee_id);
            }

            if ($request->filled('date_from')) {
                $query->whereDate('date', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('date', '<=', $request->date_to);
            }

            if ($request->filled('status')) {
                $hasStatusColumn = Schema::hasColumn('advance_salaries', 'status');
                $hasJournalEntryColumn = Schema::hasColumn('advance_salaries', 'journal_entry_id');
                $statusFilter = $request->status;
                $applyJournalEntryStatus = function ($query, $condition) use ($hasJournalEntryColumn) {
                    if ($hasJournalEntryColumn) {
                        $query->whereHas('journalEntry', $condition)
                            ->orWhere(function ($fallback) use ($condition) {
                                $fallback->whereDoesntHave('journalEntry')
                                    ->whereHas('referenceJournalEntry', $condition);
                            });
                    } else {
                        $query->whereHas('referenceJournalEntry', $condition);
                    }
                };

                $query->where(function ($q) use ($statusFilter, $hasStatusColumn, $hasJournalEntryColumn, $applyJournalEntryStatus) {
                    if ($statusFilter === 'rejected') {
                        $applyJournalEntryStatus($q, function ($je) {
                            $je->where('status', 'reversed')
                                ->orWhereHas('vouchers', fn($v) => $v->where('voucher_status', 'rejected'));
                        });
                        if ($hasStatusColumn) {
                            $q->orWhere(function ($sub) use ($hasJournalEntryColumn) {
                                $sub->where('status', 'rejected')
                                    ->whereDoesntHave('referenceJournalEntry');
                                if ($hasJournalEntryColumn) {
                                    $sub->whereDoesntHave('journalEntry');
                                }
                            });
                        }
                    } elseif ($statusFilter === 'pending') {
                        $applyJournalEntryStatus($q, function ($je) {
                            $je->where('status', 'draft')
                                ->whereDoesntHave('vouchers', fn($v) => $v->where('voucher_status', 'rejected'));
                        });
                        if ($hasStatusColumn) {
                            $q->orWhere(function ($sub) use ($hasJournalEntryColumn) {
                                $sub->where('status', 'pending')
                                    ->whereDoesntHave('referenceJournalEntry');
                                if ($hasJournalEntryColumn) {
                                    $sub->whereDoesntHave('journalEntry');
                                }
                            });
                        }
                    } elseif ($statusFilter === 'approved') {
                        $applyJournalEntryStatus($q, function ($je) {
                            $je->where('status', 'posted')
                                ->whereDoesntHave('vouchers', fn($v) => $v->where('voucher_status', 'rejected'));
                        });
                        if ($hasStatusColumn) {
                            $q->orWhere(function ($sub) use ($hasJournalEntryColumn) {
                                $sub->where('status', 'approved')
                                    ->whereDoesntHave('referenceJournalEntry');
                                if ($hasJournalEntryColumn) {
                                    $sub->whereDoesntHave('journalEntry');
                                }
                            });
                        } else {
                            $q->orWhereDoesntHave('referenceJournalEntry');
                        }
                    }
                });
            }

            $perPage = (int) ($request->per_page ?: 15);
            $perPage = max(5, min($perPage, 100));

            $advances = $query
                ->orderBy('created_at', 'desc')
                ->paginate($perPage);

            // Add staff name and effective approval status to each advance
            $items = collect($advances->items())->map(function ($advance) {
                $advance->staff_name = $advance->user ? $advance->user->name : ($advance->employee ? $advance->employee->name : 'N/A');
                $advance->status = $advance->resolveStatus();
                $advance->makeHidden(['referenceJournalEntry', 'journalEntry']);

                return $advance;
            });

            return successResponse([
                'advances' => $items,
                'pagination' => generatePaginationData($advances),
            ], 'Advances retrieved successfully', 0, 200);
        } catch (\Exception $e) {
            return errorResponse(null, $e->getMessage(), 500);
        }
    }

    public function cancelAdvance($id)
    {
        DB::beginTransaction();
        try {
            $advance = AdvanceSalary::findOrFail($id);

            $journalEntries = JournalEntry::with('lines.account')
                ->where(function ($query) use ($advance) {
                    $query->where('reference_type', AdvanceSalary::class)
                        ->where('reference_id', $advance->id);

                    if (Schema::hasColumn('advance_salaries', 'journal_entry_id') && $advance->journal_entry_id) {
                        $query->orWhere('id', $advance->journal_entry_id);
                    }
                })
                ->get();

            foreach ($journalEntries as $journalEntry) {
                if ($journalEntry->status !== 'reversed') {
                    $journalEntry->status = 'reversed';
                    $journalEntry->save();

                    foreach ($journalEntry->lines as $line) {
                        if ($line->account) {
                            $line->account->recalculateBalancesFromDate(
                                $journalEntry->entry_date->toDateString(),
                                $journalEntry->financial_year_id
                            );
                        }
                    }
                }

                Voucher::where('journal_entry_id', $journalEntry->id)
                    ->update(['voucher_status' => 'rejected']);
            }

            if (Schema::hasColumn('advance_salaries', 'status')) {
                $advance->status = 'rejected';
                $advance->save();
            }

            DB::commit();

            $advance->status = 'rejected';

            return successResponse($advance, 'Advance salary rejected successfully', 0, 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return errorResponse(null, $e->getMessage(), 500);
        }
    }
}
