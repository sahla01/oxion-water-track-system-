<?php

namespace App\Exports;

use App\Exports\Concerns\BrandedExcelSheet;
use App\Services\ReportService;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class OpenCloseExcelGenerate implements FromCollection, WithHeadings, WithEvents, WithCustomStartCell, WithTitle
{
    use BrandedExcelSheet;

    protected object $filters;

    public function __construct($vehicle_id, $start_date, $end_date, $stock_code, $day_status = null)
    {
        $this->filters = (object) [
            'vehicle_id' => $vehicle_id,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'stock_code' => $stock_code,
            'day_status' => $day_status,
        ];
    }

    public function title(): string
    {
        return 'Open Close Report';
    }

    public function startCell(): string
    {
        return 'A' . self::HEADER_ROW;
    }

    public function headings(): array
    {
        return ['#', 'Stock Code', 'Vehicle', 'Stock By', 'Opened', 'Closed', 'Loaded', 'Sold', 'Balance', 'Sold %', 'Status'];
    }

    public function collection(): Collection
    {
        $service = app(ReportService::class);
        $query = $service->openCloseExportQuery($this->filters);
        $this->meta = $service->openCloseExportMeta($this->filters, $query);

        $rows = $query->orderBy('created_at', 'DESC')->get()
            ->map(fn($row) => $service->openCloseExportRow($row))
            ->values()
            ->map(fn($r, $i) => [
                $i + 1,
                $r['stock_code'],
                $r['vehicle'] . ($r['plate'] ? ' (' . $r['plate'] . ')' : ''),
                $r['stock_by'],
                $r['opened'] ? $r['opened']->format('d M Y, h:i A') : '-',
                $r['closed'] ? $r['closed']->format('d M Y, h:i A') : 'Still open',
                $r['load'],
                $r['sold'],
                $r['balance'],
                $r['sold_percent'] / 100,
                $r['status_label'],
            ]);

        $this->rowCount = $rows->count();
        $s = $this->meta['summary'] ?? [];
        $this->meta = array_merge($this->meta, [
            'kpis' => [
                ['label' => 'VEHICLE DAYS', 'value' => number_format($s['vehicleDays'] ?? 0) . '   (' . number_format($s['stillOpen'] ?? 0) . ' still open)', 'color' => '29A8FF'],
                ['label' => 'TOTAL LOADED', 'value' => number_format($s['totalLoad'] ?? 0), 'color' => '6A2FC9'],
                ['label' => 'SOLD / USED', 'value' => number_format($s['sold'] ?? 0) . '   (' . ($s['soldPercent'] ?? 0) . '%)', 'color' => '0F9D63'],
                ['label' => 'BALANCE', 'value' => number_format($s['balance'] ?? 0), 'color' => 'D97706'],
            ],
            'lastCol' => 'K',
            'columnWidths' => ['A' => 6, 'B' => 18, 'C' => 30, 'D' => 20, 'E' => 21, 'F' => 21, 'G' => 12, 'H' => 12, 'I' => 12, 'J' => 10, 'K' => 12],
            'rightAlign' => ['G', 'H', 'I', 'J'],
            'integer' => ['G', 'H', 'I'],
            'percent' => ['J'],
            'codeCol' => 'B',
            'centerCols' => ['K'],
            'statusCol' => 'K',
            'statusColors' => ['Open' => '0F9D63', 'Closed' => '6A2FC9'],
            'italicValueCol' => 'F',
            'italicValue' => 'Still open',
            'colorCols' => ['G' => '6A2FC9', 'H' => '0F9D63', 'I' => 'D97706'],
            'dataBarCol' => 'J',
            'totalLabel' => 'Total (' . number_format($this->rowCount) . ' vehicle days)',
            'totalLabelSpan' => 'A:F',
            'totalSum' => ['G', 'H', 'I'],
            'totalFormulas' => ['J' => '=IF(G{total}>0,H{total}/G{total},0)'],
            'emptyMessage' => 'No vehicle days match these filters.',
        ]);

        return $rows;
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
