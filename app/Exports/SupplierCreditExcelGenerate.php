<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class SupplierCreditExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $supplier_name;
    protected $supplier_code;

    public function __construct($supplier_name, $supplier_code)
    {
        $this->supplier_name = $supplier_name;
        $this->supplier_code = $supplier_code;
    }

    public function title(): string
    {
        return 'Supplier Credit Report';
    }

    public function headings(): array
    {
        return ['#', 'Supplier Code', 'Supplier Name', 'Phone', 'Credit Balance'];
    }

    public function collection(): Collection
    {
        $query = Supplier::query();

        if (!empty($this->supplier_name)) {
            $query->where('supplier_name', 'LIKE', "%{$this->supplier_name}%");
        }
        if (!empty($this->supplier_code)) {
            $query->where('supplier_code', 'LIKE', "%{$this->supplier_code}%");
        }

        $query->where('balance', '>', 0);
        $results = $query->orderBy('balance', 'DESC')->get();

        $data = [];
        foreach ($results as $key => $result) {
            $data[] = [
                $key + 1,
                $result->supplier_code ?? '-',
                $result->supplier_name ?? '-',
                $result->phone ?? '-',
                (float) ($result->balance ?? 0),
            ];
        }

        $this->rowCount = count($data);
        $this->meta = [
            'title' => 'Supplier Credit Report',
            'subtitle' => 'Suppliers with an outstanding credit balance.',
            'filters' => [
                'Supplier' => $this->supplier_name ?: 'All suppliers',
                'Code' => $this->supplier_code ?: 'Any',
            ],
            'kpis' => [
                ['label' => 'SUPPLIERS', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'CREDIT', 'value' => number_format($results->sum('balance'), 2), 'color' => 'D97706'],
                ['label' => 'HIGHEST', 'value' => number_format((float) ($results->max('balance') ?? 0), 2), 'color' => 'C2185B'],
                ['label' => 'AVERAGE', 'value' => number_format($this->rowCount ? $results->avg('balance') : 0, 2), 'color' => '6A2FC9'],
            ],
            'lastCol' => 'E',
            'columnWidths' => ['A' => 6, 'B' => 18, 'C' => 32, 'D' => 18, 'E' => 18],
            'rightAlign' => ['E'],
            'money' => ['E'],
            'codeCol' => 'B',
            'colorCols' => ['E' => 'D97706'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' suppliers)',
            'totalLabelSpan' => 'A:D',
            'totalSum' => ['E'],
            'emptyMessage' => 'No suppliers with credit match these filters.',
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
