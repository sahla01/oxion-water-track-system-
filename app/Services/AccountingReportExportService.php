<?php

namespace App\Services;

use App\Helpers\ReportHelper;
use App\Models\Account;
use App\Models\FinancialYear;
use Carbon\Carbon;
use Illuminate\Http\Request;
use InvalidArgumentException;

class AccountingReportExportService
{
    public const REPORTS = [
        'trial_balance',
        'day_book',
        'cash_book',
        'general_ledger',
        'income_statement',
        'balance_sheet',
    ];

    public function type(Request $request): string
    {
        $type = (string) $request->get('report', '');
        if (!in_array($type, self::REPORTS, true)) {
            throw new InvalidArgumentException('Choose a report to export.');
        }

        return $type;
    }

    public function fetch(Request $request, ?string $type = null): array
    {
        $type = $type ?: $this->type($request);
        $start = $request->start_date ?: null;
        $end = $request->end_date ?: null;
        $fy = $request->financialYearId ? (int) $request->financialYearId : null;
        $accountId = $request->account_id ? (int) $request->account_id : null;
        $accountCode = $request->account_code ?: null;

        if ($type === 'general_ledger' && !$accountId) {
            throw new InvalidArgumentException('Choose an account for the ledger.');
        }

        $data = match ($type) {
            'trial_balance' => ReportHelper::getTrialBalance($start, $end, $fy),
            'day_book' => ReportHelper::getDayBook($start, $end, $fy),
            'cash_book' => ReportHelper::getCashBook($start, $end, $accountCode),
            'general_ledger' => ReportHelper::getGeneralLedger($accountId, $start, $end, $fy),
            'income_statement' => ReportHelper::getIncomeStatement($start, $end, $fy),
            'balance_sheet' => ReportHelper::getBalanceSheet($end, $start, $fy),
        };

        if (isset($data['message'])) {
            throw new InvalidArgumentException($data['message']);
        }

        return $data;
    }

    public function titles(string $type): array
    {
        return match ($type) {
            'trial_balance' => ['Trial Balance', 'Debit and credit balances for the selected period.'],
            'day_book' => ['Day Book', 'Every posted journal entry, day by day.'],
            'cash_book' => ['Cash Book', 'Cash and bank receipts and payments.'],
            'general_ledger' => ['General Ledger', 'One account in detail with running balance.'],
            'income_statement' => ['Profit & Loss', 'Trading account and profit & loss for the period.'],
            'balance_sheet' => ['Balance Sheet', 'Assets, liabilities and equity as at the end date.'],
            default => ['Accounting Report', ''],
        };
    }

    public function fileSlug(string $type): string
    {
        return match ($type) {
            'trial_balance' => 'trial_balance',
            'day_book' => 'day_book',
            'cash_book' => 'cash_book',
            'general_ledger' => 'general_ledger',
            'income_statement' => 'profit_and_loss',
            'balance_sheet' => 'balance_sheet',
            default => 'accounting_report',
        };
    }

    public function paperOrientation(string $type): string
    {
        return in_array($type, ['income_statement', 'balance_sheet'], true)
            ? 'portrait'
            : 'landscape';
    }

    public function prettyDate($value): string
    {
        if (!$value) {
            return 'N/A';
        }

        try {
            return Carbon::parse($value)->format('d M Y');
        } catch (\Exception $e) {
            return (string) $value;
        }
    }

    public function period(Request $request, string $type, array $data): string
    {
        $start = $data['start_date'] ?? $data['startDate'] ?? $request->start_date;
        $end = $data['end_date'] ?? $data['endDate'] ?? $data['date'] ?? $request->end_date;

        if ($type === 'balance_sheet') {
            return 'As at ' . $this->prettyDate($end);
        }

        return $this->prettyDate($start) . ' – ' . $this->prettyDate($end);
    }

    public function filters(Request $request, string $type, array $data): array
    {
        $filters = ['Period' => $this->period($request, $type, $data)];

        if ($request->financialYearId) {
            $year = FinancialYear::find($request->financialYearId);
            $filters['Financial year'] = $year
                ? trim($year->name . ($year->code ? ' · ' . $year->code : ''))
                : 'Selected year';
        } else {
            $filters['Financial year'] = 'Custom dates';
        }

        if ($type === 'general_ledger' && !empty($data['account'])) {
            $filters['Account'] = ($data['account']['code'] ?? '') . ' · ' . ($data['account']['name'] ?? '');
        }

        if ($type === 'cash_book') {
            if (!empty($data['cash_account'])) {
                $filters['Account'] = ($data['cash_account']['code'] ?? '') . ' · ' . ($data['cash_account']['name'] ?? '');
            } elseif ($request->account_code) {
                $account = Account::where('code', $request->account_code)->first();
                $filters['Account'] = $account ? $account->code . ' · ' . $account->name : $request->account_code;
            } else {
                $filters['Account'] = 'Cash (default)';
            }
        }

        return $filters;
    }

    public function kpis(string $type, array $data): array
    {
        $money = fn($n) => number_format((float) $n, 2);

        return match ($type) {
            'trial_balance' => [
                ['label' => 'Total debit', 'value' => $money($data['total_debits'] ?? 0), 'color' => '#1f8de8'],
                ['label' => 'Total credit', 'value' => $money($data['total_credits'] ?? 0), 'color' => '#c2185b'],
                [
                    'label' => 'Status',
                    'value' => !empty($data['is_balanced']) ? 'Balanced' : 'Off by ' . $money(abs(($data['total_debits'] ?? 0) - ($data['total_credits'] ?? 0))),
                    'color' => !empty($data['is_balanced']) ? '#0f9d63' : '#e11d48',
                ],
            ],
            'day_book' => [
                ['label' => 'Entries', 'value' => number_format(count($data['transactions'] ?? [])), 'color' => '#6a2fc9'],
                ['label' => 'Total debit', 'value' => $money($data['total_debits'] ?? 0), 'color' => '#1f8de8'],
                ['label' => 'Total credit', 'value' => $money($data['total_credits'] ?? 0), 'color' => '#c2185b'],
            ],
            'cash_book' => [
                ['label' => 'Opening', 'value' => $money($data['opening_balance'] ?? 0), 'color' => '#7a8aa0'],
                ['label' => 'Receipts', 'value' => $money($data['total_receipts'] ?? 0), 'color' => '#0f9d63'],
                ['label' => 'Payments', 'value' => $money($data['total_payments'] ?? 0), 'color' => '#e11d48'],
                ['label' => 'Closing', 'value' => $money($data['closing_balance'] ?? 0), 'color' => '#1f8de8'],
            ],
            'general_ledger' => [
                ['label' => 'Opening', 'value' => $money($data['opening_balance'] ?? 0), 'color' => '#7a8aa0'],
                ['label' => 'Debits', 'value' => $money($data['total_debit'] ?? 0), 'color' => '#1f8de8'],
                ['label' => 'Credits', 'value' => $money($data['total_credit'] ?? 0), 'color' => '#c2185b'],
                ['label' => 'Closing', 'value' => $money($data['closing_balance'] ?? 0), 'color' => '#0f9d63'],
            ],
            'income_statement' => [
                ['label' => 'Sales', 'value' => $money($data['sales']['total'] ?? 0), 'color' => '#0f9d63'],
                ['label' => 'Purchases', 'value' => $money($data['purchases']['total'] ?? 0), 'color' => '#f59e0b'],
                ['label' => 'Gross profit', 'value' => $money($data['grossProfit'] ?? 0), 'color' => '#1f8de8'],
                [
                    'label' => (($data['net_income'] ?? 0) >= 0) ? 'Net profit' : 'Net loss',
                    'value' => $money(abs($data['net_income'] ?? 0)),
                    'color' => (($data['net_income'] ?? 0) >= 0) ? '#0f9d63' : '#e11d48',
                ],
            ],
            'balance_sheet' => [
                ['label' => 'Total assets', 'value' => $money($data['total_assets_and_stock'] ?? 0), 'color' => '#1f8de8'],
                ['label' => 'Liabilities & equity', 'value' => $money($data['total_liabilities_and_equity'] ?? 0), 'color' => '#c2185b'],
                [
                    'label' => 'Status',
                    'value' => !empty($data['is_balanced']) ? 'Balanced' : 'Off by ' . $money(abs($data['difference'] ?? 0)),
                    'color' => !empty($data['is_balanced']) ? '#0f9d63' : '#e11d48',
                ],
            ],
            default => [],
        };
    }

    public function pdfPayload(Request $request, string $type, array $data): array
    {
        [$title, $subtitle] = $this->titles($type);

        if ($type === 'cash_book' && !empty($data['cash_account']['name'])) {
            $title = $data['cash_account']['name'] . ' Book';
        }
        if ($type === 'general_ledger' && !empty($data['account']['name'])) {
            $title = $data['account']['name'] . ' · Ledger';
        }

        [$data, $note] = $this->limitPdfRows($type, $data);

        return [
            'title' => $title,
            'subtitle' => $subtitle,
            'filters' => $this->filters($request, $type, $data),
            'kpis' => $this->kpis($type, $data),
            'data' => $data,
            'period' => $this->period($request, $type, $data),
            'note' => $note,
        ];
    }

    private function limitPdfRows(string $type, array $data): array
    {
        $max = 1000;
        $note = null;

        if ($type === 'day_book') {
            $kept = [];
            $lines = 0;
            $totalLines = 0;
            foreach ($data['transactions'] ?? [] as $entry) {
                $totalLines += count($entry['lines'] ?? []);
            }
            foreach ($data['transactions'] ?? [] as $entry) {
                $count = count($entry['lines'] ?? []);
                if ($lines + $count > $max && $kept) {
                    break;
                }
                $kept[] = $entry;
                $lines += $count;
            }
            $data['transactions'] = $kept;
            if ($totalLines > $lines) {
                $note = 'PDF shows the first ' . number_format($lines) . ' of ' . number_format($totalLines) . ' lines. Export Excel for the full day book.';
            }
        }

        if ($type === 'cash_book') {
            $receipts = $data['receipts'] ?? [];
            $payments = $data['payments'] ?? [];
            $shownReceipts = array_slice($receipts, 0, $max);
            $shownPayments = array_slice($payments, 0, $max);
            $data['receipts'] = $shownReceipts;
            $data['payments'] = $shownPayments;
            if (count($receipts) > count($shownReceipts) || count($payments) > count($shownPayments)) {
                $note = 'PDF is limited to ' . number_format($max) . ' rows per side. Export Excel for the full cash book.';
            }
        }

        if ($type === 'general_ledger') {
            $rows = $data['transactions'] ?? [];
            $data['transactions'] = array_slice($rows, 0, $max);
            if (count($rows) > $max) {
                $note = 'PDF shows the first ' . number_format($max) . ' of ' . number_format(count($rows)) . ' transactions. Export Excel for the full ledger.';
            }
        }

        if ($type === 'trial_balance') {
            $rows = $data['accounts'] ?? [];
            $data['accounts'] = array_slice($rows, 0, $max);
            if (count($rows) > $max) {
                $note = 'PDF shows the first ' . number_format($max) . ' of ' . number_format(count($rows)) . ' accounts. Export Excel for the full trial balance.';
            }
        }

        return [$data, $note];
    }
}
