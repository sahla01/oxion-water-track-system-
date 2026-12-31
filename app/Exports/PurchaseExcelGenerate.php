<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\Purchase;
use App\Models\Products;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class PurchaseExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $purchase_no;
    protected $supplier_id;
    protected $start_date;
    protected $end_date;
    protected $product_id;
    protected $payment_mode;
    protected $paid_status;

    public function __construct($supplier_id, $start_date, $end_date, $purchase_no, $product_id, $payment_mode, $paid_status = null)
    {
        $this->supplier_id = $supplier_id;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->purchase_no = $purchase_no;
        $this->product_id = $product_id;
        $this->payment_mode = $payment_mode;
        $this->paid_status = $paid_status;
    }

    public function title(): string
    {
        return 'Purchase Report';
    }

    public function headings(): array
    {
        return [
            '#',
            'Purchase No',
            'Purchase Date',
            'Supplier Name',
            'Payment Mode(s)',
            'Purchase Amount',
            'Paid Amount',
            'Refund Amount',
            'Refund Order Balance',
            'Balance Amount',
        ];
    }

    public function collection(): Collection
    {
        $query = Purchase::with(['supplier', 'purchaseItem.product', 'purchasePayment']);

        if (!empty($this->start_date) && !empty($this->end_date)) {
            $query->whereBetween('purchase_date', [$this->start_date . ' 00:00:00', $this->end_date . ' 23:59:59']);
        } elseif (!empty($this->start_date)) {
            $query->where('purchase_date', '>=', $this->start_date . ' 00:00:00');
        } elseif (!empty($this->end_date)) {
            $query->where('purchase_date', '<=', $this->end_date . ' 23:59:59');
        }

        if (!empty($this->purchase_no)) {
            $query->where('purchase_no', 'like', '%' . $this->purchase_no . '%');
        }

        if (!empty($this->supplier_id)) {
            $query->where('supplier_id', $this->supplier_id);
        }

        if (!empty($this->product_id)) {
            $query->whereHas('purchaseItem.product', function ($q) {
                $q->where('id', $this->product_id);
            });
        }

        if (!empty($this->payment_mode)) {
            $query->whereHas('purchasePayment', function ($q) {
                $q->where('payment_mode', $this->payment_mode);
            });
        }

        if (!empty($this->paid_status)) {
            $query->filterPaidStatus($this->paid_status);
        }

        $results = $query->orderBy('created_at', 'DESC')->get();
        $data = [];

        foreach ($results as $index => $purchase) {
            $paymentModes = '-';
            if ($purchase->purchasePayment && $purchase->purchasePayment->count()) {
                $paymentModes = $purchase->purchasePayment->map(function ($payment) {
                    return $payment->payment_mode . ' (' . number_format($payment->amount_taken, 2) . ')';
                })->implode(', ');
            }

            $data[] = [
                $index + 1,
                ($purchase->purchase_no ?? '-') . ($purchase->is_returned == 1 ? ' (Returned)' : ''),
                optional($purchase->created_at)->format('d M Y'),
                $purchase->supplier->supplier_name ?? '-',
                $paymentModes,
                (float) ($purchase->total ?? 0),
                (float) ($purchase->payment_total ?? 0),
                (float) ($purchase->total_refund_amount ?? 0),
                (float) ($purchase->refund_amount_from_order_balance ?? 0),
                (float) ($purchase->balance_amount ?? 0),
            ];
        }

        $this->rowCount = count($data);
        $supplierName = $this->supplier_id ? optional(Supplier::find($this->supplier_id))->supplier_name : null;
        $productName = $this->product_id ? optional(Products::find($this->product_id))->product_name : null;

        $this->meta = [
            'title' => 'Purchase Report',
            'subtitle' => 'Supplier purchases, payments, refunds and outstanding balances.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Purchase no' => $this->purchase_no ?: 'Any',
                'Supplier' => $supplierName ?: 'All suppliers',
                'Product' => $productName ?: 'All products',
                'Payment mode' => $this->payment_mode ?: 'All',
                'Paid status' => Purchase::paidStatusLabel($this->paid_status),
            ],
            'kpis' => [
                ['label' => 'PURCHASES', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'AMOUNT', 'value' => number_format($results->sum('total'), 2), 'color' => '6A2FC9'],
                ['label' => 'PAID', 'value' => number_format($results->sum('payment_total'), 2), 'color' => '0F9D63'],
                ['label' => 'BALANCE', 'value' => number_format($results->sum('balance_amount'), 2), 'color' => 'D97706'],
            ],
            'lastCol' => 'J',
            'columnWidths' => ['A' => 6, 'B' => 18, 'C' => 16, 'D' => 28, 'E' => 28, 'F' => 16, 'G' => 14, 'H' => 14, 'I' => 18, 'J' => 16],
            'rightAlign' => ['F', 'G', 'H', 'I', 'J'],
            'money' => ['F', 'G', 'H', 'I', 'J'],
            'codeCol' => 'B',
            'wrapCols' => ['E'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' purchases)',
            'totalLabelSpan' => 'A:E',
            'totalSum' => ['F', 'G', 'H', 'I', 'J'],
            'emptyMessage' => 'No purchases match these filters.',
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
