@php
    $fmt = fn($n, $d = 0) => number_format((float) $n, $d);
    $period = ($startDate || $endDate)
        ? (($startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Beginning') . ' – ' . ($endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Today'))
        : 'All dates';
    $inward = $stocks->sum(fn($s) => $s->movement_type === 'in' ? (float) $s->quantity : 0);
    $outward = $stocks->sum(fn($s) => $s->movement_type === 'out' ? (float) $s->quantity : 0);
    $title = 'Stock Report';
    $subtitle = 'Vehicle and warehouse stock movements — inward, outward and remaining quantity.';
    $filters = [
        'Period' => $period,
        'Product' => $productName ?: 'All products',
        'Customer type' => $customerTypeLabel ?? 'Company customers',
    ];
    $kpis = [
        ['label' => 'Movements', 'value' => $fmt($stocks->count()), 'hint' => 'stock transactions', 'color' => '#29a8ff'],
        ['label' => 'Inward', 'value' => $fmt($inward), 'hint' => 'units received', 'color' => '#0f9d63'],
        ['label' => 'Outward', 'value' => $fmt($outward), 'hint' => 'units issued', 'color' => '#6a2fc9'],
        ['label' => 'Net', 'value' => $fmt($inward - $outward), 'hint' => 'inward minus outward', 'color' => '#f59e0b'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Date</th>
                <th>Operation</th>
                <th>Product</th>
                <th class="num">Inward</th>
                <th class="num">Outward</th>
                <th class="num">Remaining</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stocks as $index => $data)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ $data->date ? \Carbon\Carbon::parse($data->date)->format('d M Y') : \Carbon\Carbon::parse($data->created_at)->format('d M Y') }}</td>
                    <td>{{ $data->reason ?? '-' }}</td>
                    <td>{{ $data->product->product_name ?? '-' }}</td>
                    <td class="num q-sold">{{ $data->movement_type === 'in' ? $fmt(floor($data->quantity)) : 0 }}</td>
                    <td class="num q-load">{{ $data->movement_type === 'out' ? $fmt(floor($data->quantity)) : 0 }}</td>
                    <td class="num q-bal">{{ $fmt(floor($data->remaining_qty ?? 0)) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No stock movements match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($stocks->count())
            <tfoot>
                <tr>
                    <td colspan="4">Total ({{ $fmt($stocks->count()) }})</td>
                    <td class="num">{{ $fmt($inward) }}</td>
                    <td class="num">{{ $fmt($outward) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
