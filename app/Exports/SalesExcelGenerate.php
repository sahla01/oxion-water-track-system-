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

class SalesExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $invoice_no;
    protected $customer_name;
    private $start_date;
    private $end_date;
    protected $payment_mode;
    protected $payment_status;
    protected $delivery_status;
    protected $filter_order_by;
    protected $filter_delivery_by;
    protected $customer_type;


    public function __construct($invoice_no, $start_date, $end_date, $customer_name, $payment_mode, $payment_status, $delivery_status = null, $filter_order_by, $filter_delivery_by, $customer_type)
    {
        $this->invoice_no = $invoice_no;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->customer_name = $customer_name;
        $this->payment_mode = $payment_mode;
        $this->payment_status = $payment_status;
        $this->delivery_status = $delivery_status;
        $this->filter_order_by = $filter_order_by;
        $this->filter_delivery_by = $filter_delivery_by;
        $this->customer_type = $customer_type;
    }

    public function title(): string
    {
        return 'Sales Report';
    }

    public function headings(): array
    {
        return [
            '#',
            'Date',
            'Invoice No',
            'Order By',
            'Seller',
            'Customer Name',
            'Payment Mode',
            'Total Quantity',
            'Free Quantity',
            'Total Amount',
            'Paid Amount',
            'Refund Amount',
            'Refund Order Balance',
            'Balance Amount',
            'Payment Status',
        ];
    }



    public function collection(): Collection
    {
        $query = Order::with('orderItems.product', 'customer', 'orderBy', 'deliveryBy', 'payments')
            ->where('order_status', 'delivered');

        $customerType = strtolower((string) $this->customer_type);
        $query->where('is_outside', in_array($customerType, ['in', 'company'], true) ? 0 : 1);
        // Filter by delivery status
        if (!empty($this->delivery_status)) {
            $query->where('order_status', $this->delivery_status);
        }

        if ($this->start_date && $this->end_date) {
            // For delivered orders, filter by delivered_date
            // For requested/rejected orders, filter by created_at or order_date
            if (!empty($this->delivery_status) && $this->delivery_status == 'delivered') {
                $query->whereBetween('delivered_date', [$this->start_date . ' 00:00:00', $this->end_date . ' 23:59:59']);
            } else {
                $query->where(function ($q) {
                    $q->whereBetween('order_date', [$this->start_date . ' 00:00:00', $this->end_date . ' 23:59:59'])
                        ->orWhere(function ($subQ) {
                            $subQ->whereNull('order_date')
                                ->whereBetween('created_at', [$this->start_date . ' 00:00:00', $this->end_date . ' 23:59:59']);
                        });
                });
            }
        }

        if (!empty($this->customer_name)) {
            $search = $this->customer_name;

            $query->where(function ($query1) use ($search) {

                $query1->where(function ($q) use ($search) {
                    $q->where('order_type', '!=', 'Outside Sale')
                        ->whereHas('customer', function ($customer) use ($search) {
                            $customer->where('customer_name', 'LIKE', "%{$search}%");
                        });
                });

                $query1->orWhere(function ($q) use ($search) {
                    $q->where('order_type', 'Outside Sale')
                        ->whereHas('users', function ($user) use ($search) {
                            $user->where('name', 'LIKE', "%{$search}%");
                        });
                });
            });
        }

        if (!empty($this->invoice_no)) {
            $query->where('order_no', $this->invoice_no);
        }

        if (!empty($this->payment_status)) {
            $query->where('payment_status', $this->payment_status);
        }

        if (!empty($this->payment_mode)) {
            $query->whereHas('payments', function ($q) {
                $q->where('payment_mode', $this->payment_mode);
            });
        }

        // if (!empty($this->filter_order_by)) {
        //     $query->where(function ($q) {
        //         $q->where('order_by', $this->filter_order_by)
        //             ->orWhere('delivered_by', $this->filter_order_by);
        //     });
        // }

        if (!empty($this->filter_order_by)) {
            $query->where('order_by', $this->filter_order_by);
        }
        if (!empty($this->filter_delivery_by)) {
            $query->where('delivered_by', $this->filter_delivery_by);
        }

        $results = $query->orderBy('created_at', 'DESC')->get();

        $data = [];

        foreach ($results as $key => $result) {
            $paymentModes = $result->payments->pluck('payment_mode')->implode(', ');

            $paidAmount = $result->paid_amount ?? 0;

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
                'SI.No'            => $key + 1,
                'Date' => $result->delivered_date
                    ? \Carbon\Carbon::parse($result->delivered_date)->format('Y-m-d')
                    : '',

                // 'Invoice No'       => $result->order_no ?? '-',
                'Invoice No' => ($result->order_no ?? '-') . ($result->is_returned == 1 ? ' (Returned)' : ''),
                'Order By'           => $result->orderBy->name ?? '-',
                'Seller'           => $result->deliveryBy->name ?? '-',
                'Customer Name'    => $display_name['name'] ?? '-',
                'Payment Mode'     => $paymentModes,
                'Total Quantity'   => (float) ($result->total_quantity ?? 0),
                'Free Quantity'    => (float) $result->orderItems->sum('free_quantity'),
                'Total Amount'     => (float) ($result->total_amount ?? 0),
                'Paid Amount'      => (float) $paidAmount,
                'Refund Amount'     => (float) ($result->total_refunded_amount ?? 0),
                'Refund Order Balance' => (float) ($result->total_refund_from_order_balance ?? 0),
                'Balance Amount'   => (float) ($result->balance_amount ?? 0),
                'Payment Status'   => $result->payment_status ?? 'N/A',
            ];
        }

        $this->rowCount = count($data);
        $this->meta = [
            'title' => 'Sales Report',
            'subtitle' => 'Delivered invoices, collections, refunds and outstanding balances.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Invoice' => $this->invoice_no ?: 'Any',
                'Customer' => $this->customer_name ?: 'All customers',
                'Payment' => $this->payment_mode ?: ($this->payment_status ?: 'All'),
                'Customer type' => $this->customer_type ?: 'Company',
            ],
            'kpis' => [
                ['label' => 'INVOICES', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'AMOUNT', 'value' => number_format($results->sum('total_amount'), 2), 'color' => '6A2FC9'],
                ['label' => 'PAID', 'value' => number_format($results->sum('paid_amount'), 2), 'color' => '0F9D63'],
                ['label' => 'BALANCE', 'value' => number_format($results->sum('balance_amount'), 2), 'color' => 'D97706'],
            ],
            'lastCol' => 'O',
            'columnWidths' => ['A' => 6, 'B' => 14, 'C' => 16, 'D' => 16, 'E' => 16, 'F' => 22, 'G' => 18, 'H' => 10, 'I' => 10, 'J' => 13, 'K' => 13, 'L' => 13, 'M' => 16, 'N' => 13, 'O' => 14],
            'rightAlign' => ['H', 'I', 'J', 'K', 'L', 'M', 'N'],
            'integer' => ['H', 'I'],
            'money' => ['J', 'K', 'L', 'M', 'N'],
            'codeCol' => 'C',
            'centerCols' => ['O'],
            'wrapCols' => ['G'],
            'statusCol' => 'O',
            'statusColors' => ['Paid' => '0F9D63', 'Partial' => 'D97706', 'Unpaid' => 'C2185B', 'Credit' => 'C2185B'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' invoices)',
            'totalLabelSpan' => 'A:G',
            'totalSum' => ['H', 'I', 'J', 'K', 'L', 'M', 'N'],
            'emptyMessage' => 'No sales match these filters.',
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
