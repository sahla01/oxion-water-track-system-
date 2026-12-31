<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class OutsideCustomerCreditExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $customer_name;
    protected $customer_code;
    protected $employee_id;
    protected $employee_type;

    public function __construct($customer_name, $customer_code, $employee_id = null, $employee_type = '')
    {
        $this->customer_name = $customer_name;
        $this->customer_code = $customer_code;
        $this->employee_id   = $employee_id;
        $this->employee_type = $employee_type;
    }

    public function title(): string
    {
        return 'Outside Customer Credit';
    }

    public function headings(): array
    {
        return ['#', 'Customer Code', 'Customer Name', 'Phone', 'Credit Balance'];
    }

    public function collection(): Collection
    {
        $query = Customer::query()->where('is_outside', 1);

        if (!empty($this->customer_name)) {
            $query->where('customer_name', 'LIKE', "%{$this->customer_name}%");
        }
        if (!empty($this->customer_code)) {
            $query->where('customer_code', 'LIKE', "%{$this->customer_code}%");
        }
        if (!empty($this->employee_id)) {
            $query->where('employee_id', $this->employee_id);
        }
        if ($this->employee_type === 'company') {
            $query->where('is_outside', 0);
        } elseif ($this->employee_type === 'outside') {
            $query->where('is_outside', 1);
        }

        $query->where('balance_amount', '>', 0);
        $results = $query->orderBy('balance_amount', 'DESC')->get();

        $data = [];
        foreach ($results as $key => $result) {
            $data[] = [
                $key + 1,
                $result->customer_code ?? '-',
                $result->customer_name ?? '-',
                $result->phone_number ?? '-',
                (float) ($result->balance_amount ?? 0),
            ];
        }

        $this->rowCount = count($data);
        $employeeName = $this->employee_id ? optional(User::find($this->employee_id))->name : null;
        $this->meta = [
            'title' => 'Outside Customer Credit Report',
            'subtitle' => 'Outside customers with an outstanding credit balance.',
            'filters' => [
                'Customer' => $this->customer_name ?: 'All customers',
                'Code' => $this->customer_code ?: 'Any',
                'Employee' => $employeeName ?: 'All employees',
            ],
            'kpis' => [
                ['label' => 'CUSTOMERS', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'CREDIT', 'value' => number_format($results->sum('balance_amount'), 2), 'color' => 'D97706'],
                ['label' => 'HIGHEST', 'value' => number_format((float) ($results->max('balance_amount') ?? 0), 2), 'color' => 'C2185B'],
                ['label' => 'AVERAGE', 'value' => number_format($this->rowCount ? $results->avg('balance_amount') : 0, 2), 'color' => '6A2FC9'],
            ],
            'lastCol' => 'E',
            'columnWidths' => ['A' => 6, 'B' => 18, 'C' => 32, 'D' => 18, 'E' => 18],
            'rightAlign' => ['E'],
            'money' => ['E'],
            'codeCol' => 'B',
            'colorCols' => ['E' => 'D97706'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' customers)',
            'totalLabelSpan' => 'A:D',
            'totalSum' => ['E'],
            'emptyMessage' => 'No outside customers with credit match these filters.',
        ];

        return collect($data);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $this->paintBrandedSheet($event->sheet->getDelegate());
            },
        ];
    }
}
