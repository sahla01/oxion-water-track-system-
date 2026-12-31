<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\OrderPayment;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class PaymentExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    // protected $customer_id;
    protected $customer_search;
    protected $start_date;
    protected $end_date;
    protected $employee_id;
    protected $payment_type;
    protected $customer_type;

    public function __construct($customer_search, $start_date, $end_date, $employee_id = null, $payment_type = null, $customer_type = 'in')
    {
        // $this->customer_id = $customer_id;
        $this->customer_search = $customer_search;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->employee_id = $employee_id;
        $this->payment_type = $payment_type;
        $this->customer_type = $customer_type;
    }

    public function title(): string
    {
        return 'Customer Payment Report';
    }

    public function headings(): array
    {
        return [
            '#',
            'Payment Date',
            'Order No',
            'Customer Code',
            'Customer Name',
            'Paid Amount',
            'Payment Mode',
            'Employee',
        ];
    }

    public function collection(): Collection
    {
        $query = OrderPayment::with(['customer', 'order', 'user']);

        if ($this->customer_type === 'in') {
            $query->whereHas('order', function ($orderQuery) {
                $orderQuery->where('is_outside', 0);
            });
        } else {
            $query->whereHas('order', function ($orderQuery) {
                $orderQuery->where('is_outside', 1);
            });
        }

        // Exclude credit payment mode
        $query->where(function ($q) {
            $q->where('payment_mode', '!=', 'credit')
                ->orWhereNull('payment_mode');
        });

        // Filters
        if (!empty($this->start_date) && !empty($this->end_date)) {
            $query->whereBetween('payment_date', [$this->start_date . ' 00:00:00', $this->end_date . ' 23:59:59']);
        } elseif (!empty($this->start_date)) {
            $query->where('payment_date', '>=', $this->start_date . ' 00:00:00');
        } elseif (!empty($this->end_date)) {
            $query->where('payment_date', '<=', $this->end_date . ' 23:59:59');
        }



        if (!empty($this->customer_search)) {

            $search = $this->customer_search;
            $query->where(function ($query1) use ($search) {

                // Normal customer
                $query1->where(function ($q) use ($search) {

                    $q->whereHas('order', function ($order) {
                        $order->where('order_type', '!=', 'Outside Sale');
                    });

                    $q->whereHas('customer', function ($customer) use ($search) {
                        $customer->where('customer_name', 'LIKE', '%' . $search . '%')
                            ->orWhere('customer_code', 'LIKE', '%' . $search . '%');
                    });
                })

                    // Outside salesman
                    ->orWhere(function ($q) use ($search) {

                        $q->whereHas('order', function ($order) use ($search) {

                            $order->where('order_type', 'Outside Sale')
                                ->whereHas('users', function ($user) use ($search) {
                                    $user->where('id', DB::raw('order_payments.customer_id'))
                                        ->where('name', 'LIKE', '%' . $search . '%');
                                });
                        });
                    });
            });
        }
        if (!empty($this->employee_id)) {
            $query->where('user_id', $this->employee_id);
        }

        // Filter by payment type
        if (!empty($this->payment_type)) {
            if ($this->payment_type === 'opening_balance') {
                // Opening balance payments only
                $query->where(function ($q) {
                    $q->where('type', 'opening_balance');
                });
            } elseif ($this->payment_type === 'previous_payments') {
                // Previous payments (order created before payment date)
                $query->where(function ($q) {
                    $q->whereNotNull('order_id')
                        ->whereNotNull('payment_date')
                        ->whereHas('order', function ($orderQ) {
                            $orderQ->whereRaw('DATE(orders.delivered_date) < DATE(order_payments.payment_date)');
                        });
                });
            } elseif ($this->payment_type === 'order_payments') {
                // Order payments (has order_id and not opening balance)
                $query->whereNotNull('order_id')
                    ->where(function ($q) {
                        $q->where('type', '!=', 'opening_balance')
                            ->orWhereNull('type');
                    });
            }
        }

        $results = $query->orderBy('created_at', 'DESC')->get();

        $data = [];
        $totalPaid = 0;

        foreach ($results as $index => $payment) {
            $totalPaid += floatval($payment->paid_amount ?? 0);

            $orderNo = '-';
            if ($payment->order && $payment->order->order_no) {
                $orderNo = $payment->order->order_no;
            } elseif (!$payment->order_id || $payment->type === 'opening_balance') {
                $orderNo = 'Opening Balance';
            }

            $data[] = [
                $index + 1,
                optional($payment->created_at)->format('d M Y'),
                $orderNo,
                $payment->order && $payment->order->display_customer ? $payment->order->display_customer['code'] : ($payment->customer
                    ? $payment->customer->customer_code : ($payment->order && $payment->order->customer ? $payment->order->customer->customer_code : '-')),
                $payment->order && $payment->order->display_customer ? $payment->order->display_customer['name'] .
                    (($payment->order->display_customer['type'] ?? '') == 'employee' ? ' [Outside Salesman]' : '') : ($payment->customer ? $payment->customer->customer_name
                        : ($payment->order && $payment->order->customer ? $payment->order->customer->customer_name : '-')),
                (float) ($payment->paid_amount ?? 0),
                $payment->payment_mode ?? '-',
                $payment->user ? $payment->user->name : '-',
            ];
        }

        $this->rowCount = count($data);
        $employeeName = $this->employee_id ? optional(User::find($this->employee_id))->name : null;
        $this->meta = [
            'title' => 'Customer Payment Report',
            'subtitle' => 'Collections received against orders and opening balances.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Customer' => $this->customer_search ?: 'All customers',
                'Employee' => $employeeName ?: 'All employees',
                'Customer type' => $this->customer_type === 'in' ? 'Company customer' : 'Outside customer',
            ],
            'kpis' => [
                ['label' => 'PAYMENTS', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'COLLECTED', 'value' => number_format($totalPaid, 2), 'color' => '0F9D63'],
                ['label' => 'CUSTOMERS', 'value' => number_format($results->pluck('customer_id')->unique()->count()), 'color' => '6A2FC9'],
                ['label' => 'AVERAGE', 'value' => number_format($this->rowCount ? $totalPaid / $this->rowCount : 0, 2), 'color' => 'D97706'],
            ],
            'lastCol' => 'H',
            'columnWidths' => ['A' => 6, 'B' => 16, 'C' => 18, 'D' => 16, 'E' => 28, 'F' => 16, 'G' => 16, 'H' => 20],
            'rightAlign' => ['F'],
            'money' => ['F'],
            'codeCol' => 'C',
            'colorCols' => ['F' => '0F9D63'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' payments)',
            'totalLabelSpan' => 'A:E',
            'totalSum' => ['F'],
            'emptyMessage' => 'No payments match these filters.',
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
