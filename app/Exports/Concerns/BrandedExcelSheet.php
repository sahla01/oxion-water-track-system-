<?php

namespace App\Exports\Concerns;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Conditional;
use PhpOffice\PhpSpreadsheet\Style\ConditionalFormatting\ConditionalDataBar;
use PhpOffice\PhpSpreadsheet\Style\ConditionalFormatting\ConditionalFormatValueObject;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\PageSetup;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

trait BrandedExcelSheet
{
    private const BRAND = 'C2185B';
    private const BRAND_SOFT = 'FFF0F5';
    private const INK = '14233A';
    private const MUTED = '7A8AA0';
    private const BORDER = 'E6ECF4';
    private const PAGE = 'F3F6FB';
    private const OPEN = '0F9D63';
    private const CLOSED = '6A2FC9';
    private const BALANCE = 'D97706';
    private const WATER = '29A8FF';
    protected const HEADER_ROW = 9;

    protected array $meta = [];
    protected int $rowCount = 0;

    public function startCell(): string
    {
        return 'A' . self::HEADER_ROW;
    }

    public static function brandPeriod($start, $end): string
    {
        if ($start || $end) {
            $from = $start ? \Carbon\Carbon::parse($start)->format('d M Y') : 'Beginning';
            $to = $end ? \Carbon\Carbon::parse($end)->format('d M Y') : 'Today';
            return $from . ' – ' . $to;
        }

        return 'All dates';
    }

    protected function paintBrandedSheet(Worksheet $sheet): void
    {
        $meta = $this->meta;
        $last = $meta['lastCol'] ?? 'E';
        $head = self::HEADER_ROW;
        $first = $head + 1;
        $end = $head + max($this->rowCount, 0);
        $title = $meta['title'] ?? 'Report';

        $sheet->getParent()->getDefaultStyle()->getFont()->setName('Calibri')->setSize(10);
        $sheet->setShowGridlines(false);

        foreach (($meta['columnWidths'] ?? []) as $col => $w) {
            $sheet->getColumnDimension($col)->setWidth($w);
        }

        $sheet->getStyle("A1:{$last}3")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFFFFF');
        $sheet->getRowDimension(1)->setRowHeight(24);
        $sheet->getRowDimension(2)->setRowHeight(26);
        $sheet->getRowDimension(3)->setRowHeight(18);
        $sheet->mergeCells('A1:B3');

        $logoPath = public_path('assets/logo/app_logo.png');
        if (is_file($logoPath)) {
            $drawing = new Drawing();
            $drawing->setName('Oxion');
            $drawing->setPath($logoPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setOffsetX(22);
            $drawing->setOffsetY(4);
            $drawing->setWorksheet($sheet);
        }

        $sheet->mergeCells("C1:{$last}1");
        $sheet->setCellValue('C1', strtoupper($meta['company'] ?? 'Oxion Water Track'));
        $sheet->getStyle('C1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => self::BRAND]],
            'alignment' => ['vertical' => Alignment::VERTICAL_BOTTOM],
        ]);

        $lastIndex = Coordinate::columnIndexFromString($last);
        $titleEnd = Coordinate::stringFromColumnIndex(max(3, (int) floor($lastIndex * 0.7)));
        $metaStart = Coordinate::stringFromColumnIndex(min($lastIndex, Coordinate::columnIndexFromString($titleEnd) + 1));

        $sheet->mergeCells("C2:{$titleEnd}2");
        $sheet->setCellValue('C2', $title);
        $sheet->getStyle('C2')->applyFromArray([
            'font' => ['bold' => true, 'size' => 20, 'color' => ['rgb' => self::INK]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $generatedAt = $meta['generatedAt'] ?? now()->format('d M Y, h:i A');
        $generatedBy = $meta['generatedBy'] ?? optional(auth()->user())->name;
        $sheet->mergeCells("{$metaStart}2:{$last}2");
        $sheet->setCellValue("{$metaStart}2", 'Generated ' . $generatedAt);
        $sheet->mergeCells("{$metaStart}3:{$last}3");
        $sheet->setCellValue("{$metaStart}3", $generatedBy ? 'By ' . $generatedBy : '');
        $sheet->getStyle("{$metaStart}2:{$last}3")->applyFromArray([
            'font' => ['size' => 9, 'color' => ['rgb' => self::MUTED]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        $sheet->mergeCells("C3:{$titleEnd}3");
        $sheet->setCellValue('C3', $meta['subtitle'] ?? '');
        $sheet->getStyle('C3')->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => self::MUTED]],
            'alignment' => ['vertical' => Alignment::VERTICAL_TOP],
        ]);

        $sheet->getRowDimension(4)->setRowHeight(5);
        $sheet->getStyle("A4:{$last}4")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::BRAND);

        $sheet->getRowDimension(5)->setRowHeight(22);
        $parts = [];
        foreach (($meta['filters'] ?? []) as $label => $value) {
            $parts[] = $label . ': ' . $value;
        }
        $sheet->mergeCells("A5:{$last}5");
        $sheet->setCellValue('A5', '  ' . implode('     |     ', $parts));
        $sheet->getStyle("A5:{$last}5")->applyFromArray([
            'font' => ['size' => 9, 'color' => ['rgb' => self::INK]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::PAGE]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER]]],
        ]);

        $kpis = $meta['kpis'] ?? [];
        $sheet->getRowDimension(6)->setRowHeight(18);
        $sheet->getRowDimension(7)->setRowHeight(28);
        if ($kpis) {
            $ranges = $this->brandKpiRanges($last, count($kpis));
            foreach ($kpis as $i => $kpi) {
                [$labelRange, $valueRange] = $ranges[$i];
                $sheet->mergeCells($labelRange);
                $sheet->mergeCells($valueRange);
                $labelCell = explode(':', $labelRange)[0];
                $valueCell = explode(':', $valueRange)[0];
                $sheet->setCellValue($labelCell, '  ' . ($kpi['label'] ?? ''));
                $sheet->setCellValueExplicit($valueCell, '  ' . ($kpi['value'] ?? ''), DataType::TYPE_STRING);
                $color = ltrim((string) ($kpi['color'] ?? self::WATER), '#');

                $sheet->getStyle($labelRange)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 8, 'color' => ['rgb' => self::MUTED]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_BOTTOM],
                    'borders' => ['top' => ['borderStyle' => Border::BORDER_THICK, 'color' => ['rgb' => $color]]],
                ]);
                $sheet->getStyle($valueRange)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 15, 'color' => ['rgb' => self::INK]],
                    'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                    'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER]]],
                ]);
            }
        }
        $sheet->getRowDimension(8)->setRowHeight(10);

        $sheet->getRowDimension($head)->setRowHeight(24);
        $sheet->getStyle("A{$head}:{$last}{$head}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::BRAND]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_LEFT, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle("A{$head}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        foreach (($meta['rightAlign'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$head}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }
        foreach (($meta['centerCols'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$head}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $sheet->freezePane('A' . $first);

        if ($this->rowCount === 0) {
            $sheet->mergeCells("A{$first}:{$last}{$first}");
            $sheet->setCellValue("A{$first}", $meta['emptyMessage'] ?? 'No records match these filters.');
            $sheet->getStyle("A{$first}")->applyFromArray([
                'font' => ['italic' => true, 'color' => ['rgb' => self::MUTED]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);
            $this->brandPrintSetup($sheet, $head, $title);
            return;
        }

        $sheet->setAutoFilter("A{$head}:{$last}{$end}");

        $sheet->getStyle("A{$first}:{$last}{$end}")->applyFromArray([
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['bottom' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER]]],
        ]);
        for ($r = $first; $r <= $end; $r++) {
            $sheet->getRowDimension($r)->setRowHeight(20);
            if (($r - $first) % 2 === 1) {
                $sheet->getStyle("A{$r}:{$last}{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFD');
            }

            if (!empty($meta['statusCol'])) {
                $status = (string) $sheet->getCell($meta['statusCol'] . $r)->getValue();
                $colors = $meta['statusColors'] ?? [];
                $color = $colors[$status] ?? self::MUTED;
                $sheet->getStyle($meta['statusCol'] . $r)->getFont()->setBold(true)->getColor()->setRGB($color);
            }

            if (!empty($meta['italicValue']) && !empty($meta['italicValueCol'])) {
                if ($sheet->getCell($meta['italicValueCol'] . $r)->getValue() === $meta['italicValue']) {
                    $sheet->getStyle($meta['italicValueCol'] . $r)->getFont()->setItalic(true)->getColor()->setRGB(self::OPEN);
                }
            }
        }

        $sheet->getStyle("A{$first}:A{$end}")->applyFromArray([
            'font' => ['color' => ['rgb' => self::MUTED]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        if (!empty($meta['codeCol'])) {
            $sheet->getStyle("{$meta['codeCol']}{$first}:{$meta['codeCol']}{$end}")
                ->getFont()->setBold(true)->getColor()->setRGB(self::BRAND);
        }

        foreach (($meta['integer'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$first}:{$col}{$end}")->getNumberFormat()->setFormatCode('#,##0');
        }
        foreach (($meta['money'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$first}:{$col}{$end}")->getNumberFormat()->setFormatCode('#,##0.00');
        }
        foreach (($meta['percent'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$first}:{$col}{$end}")->getNumberFormat()->setFormatCode('0%');
        }
        foreach (($meta['rightAlign'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$first}:{$col}{$end}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }
        foreach (($meta['centerCols'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$first}:{$col}{$end}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }
        foreach (($meta['wrapCols'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$first}:{$col}{$end}")->getAlignment()->setWrapText(true);
        }
        foreach (($meta['colorCols'] ?? []) as $col => $color) {
            $sheet->getStyle("{$col}{$first}:{$col}{$end}")->getFont()->setBold(true)->getColor()->setRGB($color);
        }

        if (!empty($meta['dataBarCol'])) {
            $bar = new Conditional();
            $bar->setConditionType(Conditional::CONDITION_DATABAR);
            $bar->setDataBar(new ConditionalDataBar());
            $bar->getDataBar()
                ->setMinimumConditionalFormatValueObject(new ConditionalFormatValueObject('num', '0'))
                ->setMaximumConditionalFormatValueObject(new ConditionalFormatValueObject('num', '1'))
                ->setColor('FF8FD9B6');
            $sheet->getStyle("{$meta['dataBarCol']}{$first}:{$meta['dataBarCol']}{$end}")->setConditionalStyles([$bar]);
        }

        $total = $end + 1;
        $labelSpan = $meta['totalLabelSpan'] ?? 'A:A';
        [$labelFrom, $labelTo] = array_pad(explode(':', $labelSpan), 2, null);
        $labelTo = $labelTo ?: $labelFrom;
        $sheet->mergeCells("{$labelFrom}{$total}:{$labelTo}{$total}");
        $sheet->setCellValue("{$labelFrom}{$total}", '  ' . ($meta['totalLabel'] ?? ('Total (' . number_format($this->rowCount) . ')')));
        foreach (($meta['totalSum'] ?? []) as $col) {
            $sheet->setCellValue("{$col}{$total}", "=SUM({$col}{$first}:{$col}{$end})");
        }
        foreach (($meta['totalFormulas'] ?? []) as $col => $formula) {
            $sheet->setCellValue("{$col}{$total}", strtr($formula, [
                '{total}' => (string) $total,
                '{first}' => (string) $first,
                '{end}' => (string) $end,
            ]));
        }
        $sheet->getRowDimension($total)->setRowHeight(24);
        $sheet->getStyle("A{$total}:{$last}{$total}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => self::BRAND]],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::BRAND_SOFT]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['top' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => self::BRAND]]],
        ]);
        foreach (($meta['integer'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$total}")->getNumberFormat()->setFormatCode('#,##0');
        }
        foreach (($meta['money'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$total}")->getNumberFormat()->setFormatCode('#,##0.00');
        }
        foreach (($meta['percent'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$total}")->getNumberFormat()->setFormatCode('0%');
        }
        foreach (($meta['rightAlign'] ?? []) as $col) {
            $sheet->getStyle("{$col}{$total}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        $this->brandPrintSetup($sheet, $head, $title);
    }

    private function brandKpiRanges(string $lastCol, int $kpiCount): array
    {
        $lastIndex = Coordinate::columnIndexFromString($lastCol);
        $count = max($kpiCount, 1);
        $ranges = [];
        $start = 1;
        for ($i = 0; $i < $count; $i++) {
            $remaining = $count - $i;
            $colsLeft = $lastIndex - $start + 1;
            $span = max(1, (int) floor($colsLeft / $remaining));
            $end = min($lastIndex, $start + $span - 1);
            $from = Coordinate::stringFromColumnIndex($start);
            $to = Coordinate::stringFromColumnIndex($end);
            $ranges[] = ["{$from}6:{$to}6", "{$from}7:{$to}7"];
            $start = $end + 1;
        }

        return $ranges;
    }

    private function brandPrintSetup(Worksheet $sheet, int $head, string $title): void
    {
        $sheet->getPageSetup()
            ->setOrientation(PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(PageSetup::PAPERSIZE_A4)
            ->setFitToWidth(1)
            ->setFitToHeight(0)
            ->setRowsToRepeatAtTopByStartAndEnd($head, $head);
        $sheet->getHeaderFooter()->setOddFooter('&L&8Oxion Water Track · ' . $title . '&R&8Page &P of &N');
    }
}
