<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Models\PurchasePayment;
use App\Models\Supplier;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class SupplierPaymentExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected $supplier_id;
    protected $start_date;
    protected $end_date;

    public function __construct($supplier_id, $start_date, $end_date)
    {
        $this->supplier_id = $supplier_id;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
    }

    public function title(): string
    {
        return 'Supplier Payment Report';
    }

    public function headings(): array
    {
        return [
            '#',
            'Payment Date',
            'Purchase No',
            'Supplier Code',
            'Supplier Name',
            'Paid Amount',
            'Payment Mode',
        ];
    }

    public function collection(): Collection
    {
        $query = PurchasePayment::with(['purchase.supplier', 'purchase']);

        $query->where(function ($q) {
            $q->where('payment_mode', '!=', 'credit')
                ->orWhereNull('payment_mode');
        });

        if (!empty($this->start_date) && !empty($this->end_date)) {
            $query->whereBetween('payment_date', [$this->start_date . ' 00:00:00', $this->end_date . ' 23:59:59']);
        } elseif (!empty($this->start_date)) {
            $query->where('payment_date', '>=', $this->start_date . ' 00:00:00');
        } elseif (!empty($this->end_date)) {
            $query->where('payment_date', '<=', $this->end_date . ' 23:59:59');
        }

        if (!empty($this->supplier_id)) {
            $query->whereHas('purchase', function ($q) {
                $q->where('supplier_id', $this->supplier_id);
            });
        }

        $results = $query->orderBy('created_at', 'DESC')->get();
        $data = [];
        $totalPaid = 0;

        foreach ($results as $index => $payment) {
            $totalPaid += floatval($payment->amount_taken ?? 0);

            $purchaseNo = '-';
            if ($payment->purchase && $payment->purchase->purchase_no) {
                $purchaseNo = $payment->purchase->purchase_no;
            } elseif (!$payment->purchase_id) {
                $purchaseNo = 'Opening Balance';
            }

            $data[] = [
                $index + 1,
                $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : '-',
                $purchaseNo,
                $payment->purchase && $payment->purchase->supplier ? $payment->purchase->supplier->supplier_code : '-',
                $payment->purchase && $payment->purchase->supplier ? $payment->purchase->supplier->supplier_name : '-',
                (float) ($payment->amount_taken ?? 0),
                $payment->payment_mode ?? '-',
            ];
        }

        $this->rowCount = count($data);
        $supplierName = $this->supplier_id ? optional(Supplier::find($this->supplier_id))->supplier_name : null;
        $this->meta = [
            'title' => 'Supplier Payment Report',
            'subtitle' => 'Payments made to suppliers against purchases.',
            'filters' => [
                'Period' => self::brandPeriod($this->start_date, $this->end_date),
                'Supplier' => $supplierName ?: 'All suppliers',
            ],
            'kpis' => [
                ['label' => 'PAYMENTS', 'value' => number_format($this->rowCount), 'color' => '29A8FF'],
                ['label' => 'PAID', 'value' => number_format($totalPaid, 2), 'color' => '0F9D63'],
                ['label' => 'SUPPLIERS', 'value' => number_format($results->pluck('purchase.supplier_id')->filter()->unique()->count()), 'color' => '6A2FC9'],
                ['label' => 'AVERAGE', 'value' => number_format($this->rowCount ? $totalPaid / $this->rowCount : 0, 2), 'color' => 'D97706'],
            ],
            'lastCol' => 'G',
            'columnWidths' => ['A' => 6, 'B' => 16, 'C' => 18, 'D' => 16, 'E' => 28, 'F' => 16, 'G' => 16],
            'rightAlign' => ['F'],
            'money' => ['F'],
            'codeCol' => 'C',
            'colorCols' => ['F' => '0F9D63'],
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' payments)',
            'totalLabelSpan' => 'A:E',
            'totalSum' => ['F'],
            'emptyMessage' => 'No supplier payments match these filters.',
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
