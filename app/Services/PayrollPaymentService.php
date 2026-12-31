<?php

namespace App\Services;

use App\Models\Account;
use App\Models\EmployeesAccountTable;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use App\Models\Payroll;
use App\Models\Voucher;

class PayrollPaymentService
{
    /**
     * Resolve the salary payable account for an employee consistently across
     * payroll generation and payroll payment.
     */
    public function resolveEmployeeSalaryPayableAccount(int $employeeId): ?Account
    {
        $employeePayableAccountId = EmployeesAccountTable::where('account_type', 'salary')
            ->where('employee_id', $employeeId)
            ->value('account_id');

        if ($employeePayableAccountId) {
            $account = Account::find($employeePayableAccountId);
            if ($account) {
                return $account;
            }
        }

        return Account::where('reference_type', 'employee')
            ->where('reference_id', $employeeId)
            ->first();
    }

    /**
     * Return total active (draft or posted) paid amounts keyed by payroll ID,
     * combining direct payroll payments and voucher-based employee settlements.
     *
     * @param  array<int, int|string>  $payrollIds
     * @return array<int, float>
     */
    public function getPaidAmountsByPayrollIds(array $payrollIds): array
    {
        $normalizedIds = array_values(array_unique(array_filter(array_map('intval', $payrollIds))));
        if (empty($normalizedIds)) {
            return [];
        }

        $targetLookup = array_flip($normalizedIds);
        $paidAmounts = array_fill_keys($normalizedIds, 0.0);

        $directPaid = JournalEntryLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->where('journal_entries.reference_type', 'App\\Models\\PayrollPayment')
            ->whereIn('journal_entries.reference_id', $normalizedIds)
            ->whereIn('journal_entries.status', ['draft', 'posted'])
            ->where('journal_entry_lines.type', 'debit')
            ->groupBy('journal_entries.reference_id')
            ->selectRaw('journal_entries.reference_id, SUM(journal_entry_lines.amount) as paid_amount')
            ->pluck('paid_amount', 'journal_entries.reference_id');

        foreach ($directPaid as $payrollId => $amount) {
            $id = (int) $payrollId;
            if (isset($targetLookup[$id])) {
                $paidAmounts[$id] += (float) $amount;
            }
        }

        $voucherLines = JournalEntryLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->where('journal_entries.reference_type', Voucher::class)
            ->whereIn('journal_entries.status', ['draft', 'posted'])
            ->where('journal_entry_lines.type', 'debit')
            ->whereNotNull('journal_entry_lines.metadata')
            ->select('journal_entry_lines.metadata')
            ->get();

        foreach ($voucherLines as $line) {
            $allocations = $line->metadata['payroll_allocations'] ?? null;
            if (!is_array($allocations)) {
                continue;
            }

            foreach ($allocations as $allocation) {
                $payrollId = (int) ($allocation['payroll_id'] ?? 0);
                $amount = (float) ($allocation['amount'] ?? 0);
                if ($payrollId > 0 && $amount > 0 && isset($targetLookup[$payrollId])) {
                    $paidAmounts[$payrollId] += $amount;
                }
            }
        }

        foreach ($paidAmounts as $id => $amount) {
            $paidAmounts[$id] = round($amount, 2);
        }

        return $paidAmounts;
    }

    public function getPaidAmount(int $payrollId): float
    {
        $totals = $this->getPaidAmountsByPayrollIds([$payrollId]);

        return $totals[$payrollId] ?? 0.0;
    }

    /**
     * Check whether a payroll has any active (draft or posted) voucher allocations.
     */
    public function hasActiveVoucherPayments(int $payrollId): bool
    {
        $voucherLines = JournalEntryLine::query()
            ->join('journal_entries', 'journal_entries.id', '=', 'journal_entry_lines.journal_entry_id')
            ->where('journal_entries.reference_type', Voucher::class)
            ->whereIn('journal_entries.status', ['draft', 'posted'])
            ->where('journal_entry_lines.type', 'debit')
            ->whereNotNull('journal_entry_lines.metadata')
            ->select('journal_entry_lines.metadata')
            ->get();

        foreach ($voucherLines as $line) {
            $allocations = $line->metadata['payroll_allocations'] ?? null;
            if (!is_array($allocations)) {
                continue;
            }

            foreach ($allocations as $allocation) {
                if ((int) ($allocation['payroll_id'] ?? 0) === $payrollId && (float) ($allocation['amount'] ?? 0) > 0) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Extract all payroll IDs referenced by a PayrollPayment or Voucher journal entry.
     *
     * @return array<int, int>
     */
    public function extractPayrollIdsFromJournalEntry(JournalEntry $journalEntry): array
    {
        if ($journalEntry->reference_type === 'App\\Models\\PayrollPayment' && $journalEntry->reference_id) {
            return [(int) $journalEntry->reference_id];
        }

        if ($journalEntry->reference_type === Voucher::class) {
            $journalEntry->loadMissing('lines');
            $ids = [];

            foreach ($journalEntry->lines as $line) {
                $allocations = $line->metadata['payroll_allocations'] ?? null;
                if (!is_array($allocations)) {
                    continue;
                }

                foreach ($allocations as $allocation) {
                    $payrollId = (int) ($allocation['payroll_id'] ?? 0);
                    if ($payrollId > 0) {
                        $ids[] = $payrollId;
                    }
                }
            }

            return array_values(array_unique($ids));
        }

        $payroll = Payroll::where('journal_entry_id', $journalEntry->id)->first();

        return $payroll ? [(int) $payroll->id] : [];
    }

    public function syncPayrollStatus(Payroll $payroll, ?float $paidAmount = null): Payroll
    {
        if ($payroll->status === 'cancelled') {
            return $payroll;
        }

        $paid = round($paidAmount ?? $this->getPaidAmount($payroll->id), 2);
        $remaining = round(max(0, (float) $payroll->net_salary - $paid), 2);

        if ($paid <= 0) {
            $payroll->status = 'draft';
        } elseif ($remaining === 0.0) {
            $payroll->status = 'paid';
        } else {
            $payroll->status = 'partial';
        }

        $payroll->save();

        return $payroll;
    }

    public function syncPayrollsForJournalEntry(JournalEntry $journalEntry): void
    {
        $payrollIds = $this->extractPayrollIdsFromJournalEntry($journalEntry);
        if (empty($payrollIds)) {
            return;
        }

        $payrolls = Payroll::whereIn('id', $payrollIds)->get();
        $paidAmounts = $this->getPaidAmountsByPayrollIds($payrollIds);

        foreach ($payrolls as $payroll) {
            $this->syncPayrollStatus($payroll, $paidAmounts[$payroll->id] ?? 0.0);
        }
    }
}
