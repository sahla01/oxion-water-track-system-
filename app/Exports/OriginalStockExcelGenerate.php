<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\StockOriginal;
use App\Models\Products;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Collection;

class OriginalStockExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $product_id;
    protected $salesman_id;
    protected $stock_movement_mode;
    protected $customer_type;
    protected $search;
    private $start_date;
    private $end_date;

    public function __construct($product_id, $salesman_id, $stock_movement_mode, $start_date, $end_date, $customer_type = 'company', $search = '')
    {
        $this->product_id = $product_id;
        $this->salesman_id = $salesman_id;
        $this->stock_movement_mode = $stock_movement_mode;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->customer_type = $customer_type;
        $this->search = $search;
    }

    public function title(): string
    {
        return 'Godown Stock Transfer';
    }

    public function headings(): array
    {
        return [
            '#',
            'Date',
            'Operation',
            'Product',
            'Inward',
            'Outward',
            'Remaining Qty',
            'Cost Price',
        ];
    }

    public function collection(): Collection
    {

        $query = StockOriginal::with('product');

        // Date filters - filter by date field, fallback to created_at if date is null
        if ($this->start_date && $this->end_date) {
            $query->where(function($q) {
                $q->whereBetween('date', [
                    $this->start_date . ' 00:00:00',
                    $this->end_date . ' 23:59:59'
                ])->orWhere(function($subQ) {
                    $subQ->whereNull('date')
                         ->whereBetween('created_at', [
                             $this->start_date . ' 00:00:00',
                             $this->end_date . ' 23:59:59'
                         ]);
                });
            });
        } elseif ($this->start_date) {
            $query->where(function($q) {
                $q->where('date', '>=', $this->start_date . ' 00:00:00')
                  ->orWhere(function($subQ) {
                      $subQ->whereNull('date')
                           ->where('created_at', '>=', $this->start_date . ' 00:00:00');
                  });
            });
        } elseif ($this->end_date) {
            $query->where(function($q) {
                $q->where('date', '<=', $this->end_date . ' 23:59:59')
                  ->orWhere(function($subQ) {
                      $subQ->whereNull('date')
                           ->where('created_at', '<=', $this->end_date . ' 23:59:59');
                  });
            });
        }

        // Product filter
        if (!empty($this->product_id)) {
            $query->where('product_id', $this->product_id);
        }

        if(!empty($this->salesman_id)) {
            $query->where('created_by', $this->salesman_id);
        }

        if (!empty($this->stock_movement_mode)) {
            $query->where('movement_type', $this->stock_movement_mode);
        }

        if (!empty($this->search)) {
            $term = trim((string) $this->search);
            $query->where(function ($q) use ($term) {
                $q->where('reason', 'like', '%' . $term . '%')
                    ->orWhere('movement_type', 'like', '%' . $term . '%')
                    ->orWhereHas('product', function ($product) use ($term) {
                        $product->where('product_name', 'like', '%' . $term . '%')
                            ->orWhere('product_code', 'like', '%' . $term . '%');
                    });
            });
        }

        $outsideStockReasons = [
            'vehicle opening stock for outsider',
            'vehicle opening re-stock for outsider',
        ];

        if (strtolower((string) $this->customer_type) === 'outside') {
            $query->whereIn('reason', $outsideStockReasons);
        } else {
            $query->where(function ($reasonQuery) use ($outsideStockReasons) {
                $reasonQuery->whereNull('reason')
                    ->orWhereNotIn('reason', $outsideStockReasons);
            });
        }


        $stocks = $query->orderBy('created_at', 'DESC')->get();
        // dd($stocks->pluck('cost_price'));
        $balances = [];

        $productIds = $stocks->pluck('product_id')->unique();

        foreach ($productIds as $productId) {

            $stock = 0;

            $movements = StockOriginal::where('product_id', $productId)
                ->orderBy('id', 'asc')
                ->get();

            foreach ($movements as $movement) {

                if ($movement->movement_type == 'in') {
                    $stock += $movement->quantity;
                } else {
                    $stock -= $movement->quantity;
                }

                $balances[$movement->id] = $stock;
            }
        }

        $data = [];

       foreach ($stocks as $key => $stock) {

             $dateValue = $stock->date
                 ? \Carbon\Carbon::parse($stock->date)->format('Y-m-d')
                 : $stock->created_at->format('Y-m-d');

             $data[] = [
                 'SI.No'         => $key + 1,
                 'Date'          => $dateValue,
                 'Operation'     => $stock->reason ?? '-',
                 'Product'       => $stock->product->product_name ?? '-',
                 'Inward'        => $stock->movement_type === 'in' ? floor($stock->quantity) : 0,
                 'Outward'       => $stock->movement_type === 'out' ? floor($stock->quantity) : 0,
                 'Remaining Qty' => floor($balances[$stock->id] ?? 0),
                 'Cost Price'    => is_numeric($stock->cost_price) ? (float) $stock->cost_price : 0,
             ];
         }

        $this->rowCount = count($data);
        $inward = collect($data)->sum('Inward');
        $outward = collect($data)->sum('Outward');
        $productName = $this->product_id ? optional(Products::find($this->product_id))->product_name : null;
        $this->meta = [
            'title' => 'Godown Stock Transfer Report',
            'subtitle' => 'Godown stock movements with remaining quantity and cost.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Product' => $productName ?: 'All products',
                'Customer type' => strtolower((string) $this->customer_type) === 'outside' ? 'Outside customers' : 'Company customers',
                'Search' => $this->search ?: 'Any',
            ],
            'kpis' => [
                ['label' => 'MOVEMENTS', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'INWARD', 'value' => number_format($inward), 'color' => '0F9D63'],
                ['label' => 'OUTWARD', 'value' => number_format($outward), 'color' => '6A2FC9'],
                ['label' => 'NET', 'value' => number_format($inward - $outward), 'color' => 'D97706'],
            ],
            'lastCol' => 'H',
            'columnWidths' => ['A' => 6, 'B' => 16, 'C' => 32, 'D' => 28, 'E' => 12, 'F' => 12, 'G' => 16, 'H' => 14],
            'rightAlign' => ['E', 'F', 'G', 'H'],
            'integer' => ['E', 'F', 'G'],
            'money' => ['H'],
            'colorCols' => ['E' => '0F9D63', 'F' => '6A2FC9', 'G' => 'D97706'],
            'wrapCols' => ['C'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' movements)',
            'totalLabelSpan' => 'A:D',
            'totalSum' => ['E', 'F'],
            'emptyMessage' => 'No godown stock movements match these filters.',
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
