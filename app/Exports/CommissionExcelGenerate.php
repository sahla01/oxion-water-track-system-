<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\Products;
use App\Models\CommissionHistory;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Collection;

class CommissionExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $product_id;
    protected $employee_name;
    protected $order_code;
    protected $search;
    private $start_date;
    private $end_date;


    public function __construct($product_id, $start_date, $end_date, $employee_name, $order_code = null, $search = '')
    {
        $this->product_id = $product_id;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->employee_name = $employee_name;
        $this->order_code = $order_code;
        $this->search = $search;
    }

    public function title(): string
    {
        return 'Commission Report';
    }

    public function headings(): array
    {
        return [
            '#',
            'Date',
            'Employee',
            'Order No',
            'Product',
            'Commission',
        ];
    }

    public function collection(): Collection
    {

        $result = CommissionHistory::with('product', 'orderBy', 'order');

        $startDate = $this->start_date;
        $endDate = $this->end_date;
        if ($endDate != null && $startDate != null) {
            // Filter by date field, fallback to created_at if date is null
            $result->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->whereNull('date')
                            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                    });
            });
        } else if ($endDate == null && $startDate != null) {
            $result->where(function ($query) use ($startDate) {
                $query->where(function ($q) use ($startDate) {
                    $q->whereNotNull('date')
                        ->where('date', '>=', $startDate . ' 00:00:00');
                })->orWhere(function ($q) use ($startDate) {
                    $q->whereNull('date')
                        ->where('created_at', '>=', $startDate . ' 00:00:00');
                });
            });
        } else if ($endDate != null && $startDate == null) {
            $result->where(function ($query) use ($endDate) {
                $query->where(function ($q) use ($endDate) {
                    $q->whereNotNull('date')
                        ->where('date', '<=', $endDate . ' 23:59:59');
                })->orWhere(function ($q) use ($endDate) {
                    $q->whereNull('date')
                        ->where('created_at', '<=', $endDate . ' 23:59:59');
                });
            });
        } else {
        }

        if (!empty($this->product_id)) {
            $result->where('product_id', $this->product_id);
        }

        if (!empty($this->employee_name)) {
            $result->whereHas('orderBy', function ($query) {
                $query->where('name', 'like', '%' . $this->employee_name . '%');
            });
        }

        if (!empty($this->order_code)) {
            $result->whereHas('order', function ($query) {
                $query->where('order_no', 'like', '%' . $this->order_code . '%');
            });
        }

        if (!empty($this->search)) {
            $term = trim((string) $this->search);
            $result->where(function ($query) use ($term) {
                $query->whereHas('orderBy', function ($employee) use ($term) {
                    $employee->where('name', 'like', '%' . $term . '%');
                })->orWhereHas('order', function ($order) use ($term) {
                    $order->where('order_no', 'like', '%' . $term . '%');
                })->orWhereHas('product', function ($product) use ($term) {
                    $product->where('product_name', 'like', '%' . $term . '%')
                        ->orWhere('product_code', 'like', '%' . $term . '%');
                });
            });
        }

        $result->where('commission_amount', '!=', 0);

        //   @dd($this->product_id);
        $results = $result->orderBy('date', 'DESC')->orderBy('created_at', 'DESC')->get();

        $data = [];

        foreach ($results as $key => $result) {

            $data[] = [
                'SI.No'      => $key + 1,
                'Date'      => optional($result->created_at)->format('Y-m-d'),
                'Employee'   => optional($result->orderBy)->name ?? '-',
                'Order No'   => optional($result->order)->order_no ?? '-',
                'Product'    => optional($result->product)->product_name . ' [' . optional($result->product)->product_code . ']',
                'Commission' => (float) ($result->commission_amount ?? 0),
            ];
        }

        $this->rowCount = count($data);
        $productName = $this->product_id ? optional(Products::find($this->product_id))->product_name : null;
        $this->meta = [
            'title' => 'Commission Report',
            'subtitle' => 'Employee commission earned against delivered orders.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Employee' => $this->employee_name ?: 'All employees',
                'Product' => $productName ?: 'All products',
                'Order' => $this->order_code ?: 'Any',
            ],
            'kpis' => [
                ['label' => 'ENTRIES', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'COMMISSION', 'value' => number_format($results->sum('commission_amount'), 2), 'color' => '0F9D63'],
                ['label' => 'EMPLOYEES', 'value' => number_format($results->pluck('order_by')->unique()->count()), 'color' => '6A2FC9'],
                ['label' => 'ORDERS', 'value' => number_format($results->pluck('order_id')->unique()->count()), 'color' => 'D97706'],
            ],
            'lastCol' => 'F',
            'columnWidths' => ['A' => 6, 'B' => 16, 'C' => 22, 'D' => 16, 'E' => 32, 'F' => 16],
            'rightAlign' => ['F'],
            'money' => ['F'],
            'codeCol' => 'D',
            'colorCols' => ['F' => '0F9D63'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' entries)',
            'totalLabelSpan' => 'A:E',
            'totalSum' => ['F'],
            'emptyMessage' => 'No commission entries match these filters.',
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
