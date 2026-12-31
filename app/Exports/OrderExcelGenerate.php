<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Illuminate\Support\Collection;

class OrderExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $customer_name;
    protected $order_no;
    private $start_date;
    private $end_date;
    private $order_status;
    private $customer_type;


    public function __construct($customer_name, $start_date, $end_date, $order_no, $order_status = null, $customer_type = 'in')
    {
        $this->customer_name = $customer_name;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->order_no = $order_no;
        $this->order_status = $order_status;
        $this->customer_type = $customer_type;
    }

    public function title(): string
    {
        return 'Order Report';
    }

    public function headings(): array
    {
        return [
            '#',
            'Date',
            'Order No',
            'Order Type',
            'Delivery By',
            'Order By',
            'Customer Name',
            'Total Quantity',
            'Free Quantity',
            'Total Amount',
            'Status',
        ];
    }

    public function collection(): Collection
    {

        // $result = Order::with('orderItems.product', 'customer', 'orderBy')->where('order_status', '!=', 'draft');
        $result = Order::with('orderItems.product', 'customer', 'users', 'orderBy', 'deliveryBy')->where('order_status', '!=', 'draft');
        if ($this->customer_type == 'in') {
            $result->where('is_outside', 0);
        } else {
            $result->where('is_outside', 1);
        }


        $startDate = $this->start_date;
        $endDate = $this->end_date;
        if ($endDate != null && $startDate != null) {
            $result->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        } else if ($endDate == null && $startDate != null) {
            $result->where('created_at', '>=', $startDate . ' 00:00:00');
        } else if ($endDate != null && $startDate == null) {
            $result->where('created_at', '<=', $endDate . ' 23:59:59');
        } else {
        }

        if (!empty($this->order_no)) {
            $result->where(function ($q) {
                $q->where('order_type', $this->order_no)
                    ->orWhere('order_no', 'LIKE', "%{$this->order_no}%")
                    ->orWhereHas('orderBy', function ($sub) {
                        $sub->where('name', 'LIKE', "%{$this->order_no}%");
                    });
            });
        }

        // if (!empty($data->customer_name)) {
        //     $result->whereHas('customer', function ($q)  {
        //         $q->where('customer_name', 'LIKE', "%{$data->customer_name}%");
        //     });
        // }
        // if (!empty($this->customer_name)) {
        //     $result->whereHas('customer', function ($q) {
        //         $q->where('customer_name', 'LIKE', "%{$this->customer_name}%");
        //     });
        // }

        if (!empty($this->customer_name)) {

            $searchname = $this->customer_name;

            $result->where(function ($query) use ($searchname) {

                $query->where(function ($q) use ($searchname) {
                    $q->where('order_type', '!=', 'Outside Sale')
                        ->whereHas('customer', function ($customer) use ($searchname) {
                            $customer->where('customer_name', 'LIKE', "%{$searchname}%");
                        });
                });

                $query->orWhere(function ($q) use ($searchname) {
                    $q->where('order_type', 'Outside Sale')
                        ->whereHas('users', function ($user) use ($searchname) {
                            $user->where('name', 'LIKE', "%{$searchname}%");
                        });
                });
            });
        }
        if (!empty($this->order_status)) {
            $result->where('order_status', $this->order_status);
        }

        $results = $result->orderBy('created_at', 'DESC')->get();

        $data = [];
        // @dd($results);
        foreach ($results as $key => $result) {
            if ($result->order_type == 'Outside Sale') {

                $display_name = [
                    'id'   => optional($result->orderBy)->id,
                    'name' => optional($result->orderBy)->name,
                    'code' => 'UID-' . optional($result->orderBy)->id,
                    'type' => 'employee',
                ];
            } else {
                $display_name = [
                    'id'   => optional($result->customer)->id,
                    'name' => optional($result->customer)->customer_name,
                    'code' => optional($result->customer)->customer_code,
                    'type' => 'customer',
                ];
            }

            $data[] = [
                'SI.No'        => $key + 1,
                'Date'         => optional($result->created_at)->format('Y-m-d'),
                'Order No'   =>  $result->order_no,
                'Order Type'      =>  $result->order_type ?? '-',
                'Order By'         => $result->orderBy->name ?? '-',
                'Delivery By'      => $result->deliveryBy->name ?? '-',
                'customer Name'   => $display_name['name'] ?? '-',
                'Total Quantity' => $result->total_quantity,
                'Free Quantity'    => $result->orderItems->sum('free_quantity'),
                'Total Amount'       => (float) ($result->total_amount ?? 0),
                'Status'       => ucfirst($result->order_status ?? 'N/A'),
            ];
        }

        $this->rowCount = count($data);
        $this->meta = [
            'title' => 'Order Report',
            'subtitle' => 'Orders placed, quantities, amounts and current status.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Order' => $this->order_no ?: 'Any',
                'Customer' => $this->customer_name ?: 'All customers',
                'Status' => $this->order_status ? ucfirst($this->order_status) : 'All',
                'Customer type' => $this->customer_type === 'out' ? 'Outside customers' : 'Company customers',
            ],
            'kpis' => [
                ['label' => 'ORDERS', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'QUANTITY', 'value' => number_format($results->sum('total_quantity')), 'color' => '6A2FC9'],
                ['label' => 'AMOUNT', 'value' => number_format($results->sum('total_amount'), 2), 'color' => '0F9D63'],
                ['label' => 'FREE QTY', 'value' => number_format($results->sum(fn($r) => $r->orderItems->sum('free_quantity'))), 'color' => 'D97706'],
            ],
            'lastCol' => 'K',
            'columnWidths' => ['A' => 6, 'B' => 14, 'C' => 16, 'D' => 16, 'E' => 18, 'F' => 18, 'G' => 24, 'H' => 12, 'I' => 12, 'J' => 14, 'K' => 14],
            'rightAlign' => ['H', 'I', 'J'],
            'integer' => ['H', 'I'],
            'money' => ['J'],
            'codeCol' => 'C',
            'centerCols' => ['K'],
            'statusCol' => 'K',
            'statusColors' => ['Delivered' => '0F9D63', 'Approved' => '0F9D63', 'Rejected' => 'C2185B', 'Cancelled' => 'C2185B', 'Pending' => 'D97706', 'Requested' => 'D97706'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' orders)',
            'totalLabelSpan' => 'A:G',
            'totalSum' => ['H', 'I', 'J'],
            'emptyMessage' => 'No orders match these filters.',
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
