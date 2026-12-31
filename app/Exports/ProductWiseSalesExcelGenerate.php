<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\OrderItem;
use App\Models\Products;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class ProductWiseSalesExcelGenerate implements
    FromCollection,
    WithHeadings,
    WithEvents,
    WithCustomStartCell,
    WithTitle
{
    use BrandedExcelSheet;

    protected $customer_id;
    protected $delivered_by;
    protected $order_by;
    protected $product_id;
    protected $start_date;
    protected $end_date;
    protected $is_outside;
    protected $customer_name;

    public function __construct(
        $product_id,
        $start_date,
        $end_date,
        $customer_id = null,
        $delivered_by = null,
        $order_by = null,
        $is_outside = 0,
        $customer_name = null
    ) {
        $this->product_id = $product_id;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->customer_id = $customer_id;
        $this->delivered_by = $delivered_by;
        $this->order_by = $order_by;
        $this->is_outside = $is_outside;
        $this->customer_name = $customer_name;
    }

    public function title(): string
    {
        return 'Product Wise Sales';
    }

    public function headings(): array
    {
        return [
            '#',
            'Product Code',
            'Product Name',
            'Total Quantity',
            'Free Quantity',
            'Returned Quantity',
        ];
    }

    public function collection(): Collection
    {
        /*
        |--------------------------------------------------------------------------
        | Base Query
        |--------------------------------------------------------------------------
        | Keep this consistent with the web listing.
        */

        $query = OrderItem::select(
            'order_items.product_id',

            DB::raw('MAX(products.product_code) as product_code'),
            DB::raw('MAX(products.product_name) as product_name'),
            DB::raw('MAX(products.unit_price) as unit_price'),
            DB::raw('MAX(products.selling_price) as selling_price'),
            DB::raw('MAX(product_categories.category_name) as category'),

            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.free_quantity) as total_free_quantity'),
            DB::raw('SUM(order_items.returned_quantity) as total_returned_quantity'),
            DB::raw('SUM(order_items.total) as total_amount'),

            DB::raw('COUNT(DISTINCT order_items.order_id) as total_orders'),

            DB::raw('
                SUM(order_items.total) /
                NULLIF(SUM(order_items.quantity), 0)
                as avg_price
            ')
        )
            ->join(
                'orders',
                'order_items.order_id',
                '=',
                'orders.id'
            )

            ->leftJoin(
                'products',
                'order_items.product_id',
                '=',
                'products.id'
            )

            ->leftJoin(
                'product_categories',
                'products.category_id',
                '=',
                'product_categories.id'
            )

            /*
            |--------------------------------------------------------------------------
            | Same status filter as WEB listing
            |--------------------------------------------------------------------------
            */
            ->where(
                'orders.order_status',
                'delivered'
            )

            /*
            |--------------------------------------------------------------------------
            | Same Inside / Outside filter as WEB listing
            |--------------------------------------------------------------------------
            */
            ->where(
                'orders.is_outside',
                $this->is_outside
            )

            /*
            |--------------------------------------------------------------------------
            | Same date filter as WEB listing
            |--------------------------------------------------------------------------
            | Web listing uses delivered_date.
            */
            ->whereBetween(
                'orders.delivered_date',
                [
                    $this->start_date . ' 00:00:00',
                    $this->end_date . ' 23:59:59'
                ]
            );

        /*
        |--------------------------------------------------------------------------
        | Product Filter
        |--------------------------------------------------------------------------
        */

        if (!empty($this->product_id)) {
            $query->where(
                'order_items.product_id',
                $this->product_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Customer Filter
        |--------------------------------------------------------------------------
        */

        if (!empty($this->customer_id) && empty($this->customer_name)) {
            $query->where(
                'orders.customer_id',
                $this->customer_id
            );
        }

        if (!empty($this->customer_name)) {
            $query->leftJoin('customers', function ($join) {
                $join->on('customers.id', '=', 'orders.customer_id')
                    ->where('orders.order_type', '!=', 'Outside Sale');
            })->leftJoin('users', function ($join) {
                $join->on('users.id', '=', 'orders.customer_id')
                    ->where('orders.order_type', 'Outside Sale');
            })->where(function ($q) {
                $q->where(function ($sub) {
                    $sub->where('orders.order_type', '!=', 'Outside Sale')
                        ->where(function ($customer) {
                            $customer->where('customers.customer_name', 'LIKE', '%' . $this->customer_name . '%')
                                ->orWhere('customers.customer_code', 'LIKE', '%' . $this->customer_name . '%');
                        });
                })->orWhere(function ($sub) {
                    $sub->where('orders.order_type', '=', 'Outside Sale')
                        ->where('users.name', 'LIKE', '%' . $this->customer_name . '%');
                });
            });
        }

        if (!empty($this->order_by) && is_numeric($this->order_by)) {
            $query->where('orders.order_by', $this->order_by);
        }

        /*
        |--------------------------------------------------------------------------
        | Delivery Boy Filter
        |--------------------------------------------------------------------------
        */

        if (!empty($this->delivered_by)) {
            $query->where(
                'orders.delivered_by',
                $this->delivered_by
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        switch ($this->order_by) {






            default:

                $query->orderBy(
                    'product_code',
                    'asc'
                );

                break;
        }

        /*
        |--------------------------------------------------------------------------
        | Group By
        |--------------------------------------------------------------------------
        */

        $query->groupBy(
            'order_items.product_id',
            'products.id',
            'product_categories.id'
        );

        /*
        |--------------------------------------------------------------------------
        | Get Results
        |--------------------------------------------------------------------------
        */

        $results = $query
            ->orderBy('product_code')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Prepare Excel Data
        |--------------------------------------------------------------------------
        */

        $data = [];

        foreach ($results as $key => $item) {

            $product = Products::with('category')
                ->find($item->product_id);

            $quantity = (int) $item->total_quantity;
            $returnedQuantity = (int) $item->total_returned_quantity;

            $data[] = [

                'SI.No' => $key + 1,

                'Product Code' =>
                $product->product_code ?? 'N/A',

                'Product Name' =>
                $product->product_name ?? 'N/A',



                // 'Total Quantity' =>
                //     $quantity,

                // 'Free Quantity' =>
                //     (int) $item->total_free_quantity,

                // 'Returned Quantity' =>
                //     $returnedQuantity,

                'Quantity' => $quantity ?? 0,

                'Free Quantity' => (int) ($item->total_free_quantity ?? 0),

                'Returned Quantity' => $returnedQuantity ?? 0,
            ];
        }

        $this->rowCount = count($data);
        $productName = $this->product_id ? optional(Products::find($this->product_id))->product_name : null;
        $this->meta = [
            'title' => 'Product Wise Sales Report',
            'subtitle' => 'Quantities sold, free units and returns grouped by product.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Product' => $productName ?: 'All products',
                'Customer' => $this->customer_name ?: 'All customers',
                'Customer type' => $this->is_outside ? 'Outside customers' : 'Company customers',
            ],
            'kpis' => [
                ['label' => 'PRODUCTS', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'QUANTITY', 'value' => number_format(collect($data)->sum('Quantity')), 'color' => '0F9D63'],
                ['label' => 'FREE', 'value' => number_format(collect($data)->sum('Free Quantity')), 'color' => '6A2FC9'],
                ['label' => 'RETURNED', 'value' => number_format(collect($data)->sum('Returned Quantity')), 'color' => 'D97706'],
            ],
            'lastCol' => 'F',
            'columnWidths' => ['A' => 6, 'B' => 18, 'C' => 32, 'D' => 16, 'E' => 16, 'F' => 18],
            'rightAlign' => ['D', 'E', 'F'],
            'integer' => ['D', 'E', 'F'],
            'codeCol' => 'B',
            'colorCols' => ['D' => '0F9D63', 'E' => '6A2FC9', 'F' => 'D97706'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' products)',
            'totalLabelSpan' => 'A:C',
            'totalSum' => ['D', 'E', 'F'],
            'emptyMessage' => 'No product sales match these filters.',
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
