<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Services\AccountingReportExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class AccountingReportExcelGenerate implements
    FromCollection,
    WithHeadings,
    WithEvents,
    WithCustomStartCell,
    WithTitle
{
    use BrandedExcelSheet;

    private string $type;
    private Request $request;
    private array $data = [];
    private AccountingReportExportService $export;

    public function __construct(string $type, Request $request, array $data, AccountingReportExportService $export)
    {
        $this->type = $type;
        $this->request = $request;
        $this->data = $data;
        $this->export = $export;
    }

    public function title(): string
    {
        return match ($this->type) {
            'trial_balance' => 'Trial Balance',
            'day_book' => 'Day Book',
            'cash_book' => 'Cash Book',
            'general_ledger' => 'General Ledger',
            'income_statement' => 'Profit and Loss',
            'balance_sheet' => 'Balance Sheet',
            default => 'Accounting Report',
        };
    }

    public function headings(): array
    {
        return match ($this->type) {
            'trial_balance' => ['#', 'Code', 'Account', 'Debit', 'Credit'],
            'day_book' => ['#', 'Date', 'Entry', 'Account', 'Debit', 'Credit'],
            'cash_book' => ['#', 'Date', 'Entry', 'Particulars', 'Description', 'Receipts', 'Payments'],
            'general_ledger' => ['#', 'Date', 'Entry', 'Particulars', 'Debit', 'Credit', 'Balance'],
            'income_statement' => ['#', 'Side', 'Particulars', 'Amount'],
            'balance_sheet' => ['#', 'Side', 'Code', 'Account', 'Amount'],
            default => ['#'],
        };
    }

    public function collection(): Collection
    {
        $rows = match ($this->type) {
            'trial_balance' => $this->trialBalanceRows(),
            'day_book' => $this->dayBookRows(),
            'cash_book' => $this->cashBookRows(),
            'general_ledger' => $this->ledgerRows(),
            'income_statement' => $this->incomeRows(),
            'balance_sheet' => $this->balanceSheetRows(),
            default => collect(),
        };

        $this->rowCount = $rows->count();
        $this->meta = $this->sheetMeta();

        return $rows;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $this->paintBrandedSheet($event->sheet->getDelegate());
            },
        ];
    }

    private function trialBalanceRows(): Collection
    {
        $rows = collect();
        foreach (($this->data['accounts'] ?? []) as $i => $row) {
            $rows->push([
                $i + 1,
                $row['account_code'] ?? '',
                $row['account_name'] ?? '',
                (float) ($row['debit'] ?? 0),
                (float) ($row['credit'] ?? 0),
            ]);
        }

        return $rows;
    }

    private function dayBookRows(): Collection
    {
        $rows = collect();
        $n = 1;
        foreach (($this->data['transactions'] ?? []) as $entry) {
            $lines = $entry['lines'] ?? [];
            foreach ($lines as $index => $line) {
                $isCredit = ($line['type'] ?? '') === 'credit';
                $account = ($isCredit ? 'To ' : '') . ($line['account_name'] ?? '');
                $amount = (float) ($line['amount'] ?? 0);
                $rows->push([
                    $n++,
                    $index === 0 ? $this->d($entry['date'] ?? null) : '',
                    $index === 0 ? ($entry['entry_number'] ?? '') : '',
                    $account,
                    $isCredit ? null : $amount,
                    $isCredit ? $amount : null,
                ]);
            }
        }

        return $rows;
    }

    private function cashBookRows(): Collection
    {
        $rows = collect();
        $n = 1;
        foreach (($this->data['receipts'] ?? []) as $entry) {
            $rows->push([
                $n++,
                $this->d($entry['date'] ?? null),
                $entry['entry_number'] ?? '',
                $entry['contra_account_name'] ?? '',
                $entry['description'] ?? '',
                (float) ($entry['amount'] ?? 0),
                null,
            ]);
        }
        foreach (($this->data['payments'] ?? []) as $entry) {
            $rows->push([
                $n++,
                $this->d($entry['date'] ?? null),
                $entry['entry_number'] ?? '',
                $entry['contra_account_name'] ?? '',
                $entry['description'] ?? '',
                null,
                (float) ($entry['amount'] ?? 0),
            ]);
        }

        return $rows;
    }

    private function ledgerRows(): Collection
    {
        $rows = collect();
        $n = 1;
        $rows->push([
            $n++,
            $this->d($this->data['start_date'] ?? $this->request->start_date),
            '',
            'Opening balance',
            null,
            null,
            (float) ($this->data['opening_balance'] ?? 0),
        ]);

        foreach (($this->data['transactions'] ?? []) as $entry) {
            $rows->push([
                $n++,
                $this->d($entry['date'] ?? null),
                $entry['entry_number'] ?? '',
                $entry['description'] ?? '',
                ((float) ($entry['debit'] ?? 0)) > 0 ? (float) $entry['debit'] : null,
                ((float) ($entry['credit'] ?? 0)) > 0 ? (float) $entry['credit'] : null,
                (float) ($entry['balance'] ?? 0),
            ]);
        }

        return $rows;
    }

    private function incomeRows(): Collection
    {
        $data = $this->data;
        $rows = collect();
        $n = 1;
        $push = function (string $side, string $label, $amount) use (&$rows, &$n) {
            $rows->push([$n++, $side, $label, (float) $amount]);
        };

        $push('Trading Dr', 'Opening stock', $data['openingStock'] ?? 0);
        $push('Trading Dr', 'Purchases', $data['purchases']['total'] ?? 0);
        $push('Trading Dr', 'Purchase returns', $data['purchaseReturn']['total'] ?? 0);
        $push('Trading Dr', 'Direct expenses', $data['directExpenses']['total'] ?? 0);
        $push('Trading Dr', 'Gross profit c/o', $data['grossProfit'] ?? 0);
        $push('Trading Dr', 'Total', $data['trading_total'] ?? 0);

        $push('Trading Cr', 'Sales', $data['sales']['total'] ?? 0);
        $push('Trading Cr', 'Sales returns', $data['salesReturn']['total'] ?? 0);
        $push('Trading Cr', 'Closing stock', $data['closingStock'] ?? 0);
        $push('Trading Cr', 'Free qty', $data['freeQty'] ?? 0);
        $push('Trading Cr', 'Total', $data['trading_total_right'] ?? 0);

        foreach (($data['indirectExpenses']['accounts'] ?? []) as $account) {
            $push('P&L Dr', $account['name'] ?? 'Account', $account['balance'] ?? 0);
        }
        $push('P&L Dr', 'Indirect expenses', $data['indirectExpenses']['total'] ?? 0);
        if (($data['net_income'] ?? 0) >= 0) {
            $push('P&L Dr', 'Net profit', $data['net_income'] ?? 0);
        }
        $push('P&L Dr', 'Total', ($data['indirectExpenses']['total'] ?? 0) + max((float) ($data['net_income'] ?? 0), 0));

        $push('P&L Cr', 'Gross profit b/f', $data['grossProfit'] ?? 0);
        foreach (($data['indirectIncome']['accounts'] ?? []) as $account) {
            $push('P&L Cr', $account['name'] ?? 'Account', $account['balance'] ?? 0);
        }
        $push('P&L Cr', 'Indirect income', $data['indirectIncome']['total'] ?? 0);
        if (($data['net_income'] ?? 0) < 0) {
            $push('P&L Cr', 'Net loss', abs($data['net_income'] ?? 0));
        }
        $push('P&L Cr', 'Total', ($data['grossProfit'] ?? 0) + ($data['indirectIncome']['total'] ?? 0) + max(-((float) ($data['net_income'] ?? 0)), 0));

        return $rows;
    }

    private function balanceSheetRows(): Collection
    {
        $data = $this->data;
        $rows = collect();
        $n = 1;
        $push = function (string $side, string $code, string $name, $amount) use (&$rows, &$n) {
            $rows->push([$n++, $side, $code, $name, (float) $amount]);
        };

        foreach (($data['assets']['accounts'] ?? []) as $item) {
            if ((float) ($item['balance'] ?? 0) > 0) {
                $push('Assets', $item['code'] ?? '', $item['name'] ?? '', $item['balance'] ?? 0);
            }
        }
        $push('Assets', '', 'Stock in hand', $data['closingStock'] ?? 0);
        $push('Assets', '', 'Total assets', $data['total_assets_and_stock'] ?? 0);

        foreach (($data['liabilities']['accounts'] ?? []) as $item) {
            $push('Liabilities', $item['code'] ?? '', $item['name'] ?? '', $item['balance'] ?? 0);
        }
        $push('Equity', '', 'Capital', $data['equity']['total'] ?? 0);
        $push('Equity', '', 'Retained earnings', $data['equity']['profit'] ?? 0);
        $push('Liabilities & Equity', '', 'Total liabilities & equity', $data['total_liabilities_and_equity'] ?? 0);

        return $rows;
    }

    private function sheetMeta(): array
    {
        [$title, $subtitle] = $this->export->titles($this->type);
        if ($this->type === 'cash_book' && !empty($this->data['cash_account']['name'])) {
            $title = $this->data['cash_account']['name'] . ' Book';
        }
        if ($this->type === 'general_ledger' && !empty($this->data['account']['name'])) {
            $title = $this->data['account']['name'] . ' · Ledger';
        }

        $kpis = [];
        foreach ($this->export->kpis($this->type, $this->data) as $kpi) {
            $kpis[] = [
                'label' => strtoupper($kpi['label']),
                'value' => $kpi['value'],
                'color' => ltrim($kpi['color'] ?? '29A8FF', '#'),
            ];
        }

        $base = [
            'title' => $title,
            'subtitle' => $subtitle,
            'filters' => $this->export->filters($this->request, $this->type, $this->data),
            'kpis' => $kpis,
        ];

        return $base + match ($this->type) {
            'trial_balance' => [
                'lastCol' => 'E',
                'columnWidths' => ['A' => 6, 'B' => 14, 'C' => 42, 'D' => 18, 'E' => 18],
                'rightAlign' => ['D', 'E'],
                'money' => ['D', 'E'],
                'codeCol' => 'B',
                'colorCols' => ['D' => '1F8DE8', 'E' => 'C2185B'],
                'totalLabel' => 'Total',
                'totalLabelSpan' => 'A:C',
                'totalSum' => ['D', 'E'],
                'emptyMessage' => 'No accounts match this period.',
            ],
            'day_book' => [
                'lastCol' => 'F',
                'columnWidths' => ['A' => 6, 'B' => 14, 'C' => 18, 'D' => 42, 'E' => 16, 'F' => 16],
                'rightAlign' => ['E', 'F'],
                'money' => ['E', 'F'],
                'codeCol' => 'C',
                'colorCols' => ['E' => '1F8DE8', 'F' => 'C2185B'],
                'totalLabel' => 'Total',
                'totalLabelSpan' => 'A:D',
                'totalSum' => ['E', 'F'],
                'emptyMessage' => 'No entries in this period.',
            ],
            'cash_book' => [
                'lastCol' => 'G',
                'columnWidths' => ['A' => 6, 'B' => 14, 'C' => 16, 'D' => 28, 'E' => 36, 'F' => 16, 'G' => 16],
                'rightAlign' => ['F', 'G'],
                'money' => ['F', 'G'],
                'codeCol' => 'C',
                'colorCols' => ['F' => '0F9D63', 'G' => 'E11D48'],
                'wrapCols' => ['E'],
                'totalLabel' => 'Total',
                'totalLabelSpan' => 'A:E',
                'totalSum' => ['F', 'G'],
                'emptyMessage' => 'No cash movements in this period.',
            ],
            'general_ledger' => [
                'lastCol' => 'G',
                'columnWidths' => ['A' => 6, 'B' => 14, 'C' => 16, 'D' => 42, 'E' => 16, 'F' => 16, 'G' => 16],
                'rightAlign' => ['E', 'F', 'G'],
                'money' => ['E', 'F', 'G'],
                'codeCol' => 'C',
                'colorCols' => ['E' => '1F8DE8', 'F' => 'C2185B'],
                'totalLabel' => 'Closing balance',
                'totalLabelSpan' => 'A:D',
                'totalSum' => ['E', 'F'],
                'emptyMessage' => 'No ledger activity in this period.',
            ],
            'income_statement' => [
                'lastCol' => 'D',
                'columnWidths' => ['A' => 6, 'B' => 16, 'C' => 42, 'D' => 18],
                'rightAlign' => ['D'],
                'money' => ['D'],
                'totalLabel' => 'End of statement',
                'totalLabelSpan' => 'A:C',
                'emptyMessage' => 'No profit and loss figures for this period.',
            ],
            'balance_sheet' => [
                'lastCol' => 'E',
                'columnWidths' => ['A' => 6, 'B' => 22, 'C' => 14, 'D' => 36, 'E' => 18],
                'rightAlign' => ['E'],
                'money' => ['E'],
                'codeCol' => 'C',
                'totalLabel' => 'End of statement',
                'totalLabelSpan' => 'A:D',
                'emptyMessage' => 'No balance sheet figures for this date.',
            ],
            default => ['lastCol' => 'A'],
        };
    }

    private function d($value): string
    {
        if (!$value) {
            return '';
        }

        try {
            return Carbon::parse($value)->format('d M Y');
        } catch (\Exception $e) {
            return (string) $value;
        }
    }
}
