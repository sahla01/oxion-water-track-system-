@php
    $fmt = fn($n, $d = 0) => number_format((float) $n, $d);
    $resultsCollection = is_array($results) ? collect($results) : collect($results ?? []);
    $period = (($startDate ?? 'N/A') !== 'N/A' || ($endDate ?? 'N/A') !== 'N/A')
        ? (($startDate && $startDate !== 'N/A' ? $startDate : 'Beginning') . ' – ' . ($endDate && $endDate !== 'N/A' ? $endDate : 'Today'))
        : 'All dates';
    $title = 'Product Wise Sales Report';
    $subtitle = 'Quantities sold, free units and returns grouped by product.';
    $filters = [
        'Period' => $period,
        'Product' => $product_name ?: 'All products',
        'Customer' => $customer_name ?: 'All customers',
        'Delivery' => $delivery_man_name ?: 'All',
        'Order by' => $order_by ? ucwords(str_replace('_', ' ', $order_by)) : 'Default',
    ];
    $kpis = [
        ['label' => 'Products', 'value' => $fmt($resultsCollection->count()), 'hint' => 'in this report', 'color' => '#29a8ff'],
        ['label' => 'Quantity', 'value' => $fmt($resultsCollection->sum('total_quantity')), 'hint' => 'units sold', 'color' => '#0f9d63'],
        ['label' => 'Free', 'value' => $fmt($resultsCollection->sum('total_free_quantity')), 'hint' => 'complimentary units', 'color' => '#6a2fc9'],
        ['label' => 'Returned', 'value' => $fmt($resultsCollection->sum('total_returned_quantity')), 'hint' => 'units returned', 'color' => '#f59e0b'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Product code</th>
                <th>Product name</th>
                <th class="num">Quantity</th>
                <th class="num">Free quantity</th>
                <th class="num">Returned quantity</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($resultsCollection as $index => $result)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td class="code">{{ $result['product_code'] ?? 'N/A' }}</td>
                    <td>{{ $result['product_name'] ?? 'N/A' }}</td>
                    <td class="num q-sold">{{ $fmt($result['total_quantity'] ?? 0) }}</td>
                    <td class="num q-load">{{ $fmt($result['total_free_quantity'] ?? 0) }}</td>
                    <td class="num q-bal">{{ $fmt($result['total_returned_quantity'] ?? 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No product sales match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($resultsCollection->count())
            <tfoot>
                <tr>
                    <td colspan="3">Total ({{ $fmt($resultsCollection->count()) }})</td>
                    <td class="num">{{ $fmt($resultsCollection->sum('total_quantity')) }}</td>
                    <td class="num">{{ $fmt($resultsCollection->sum('total_free_quantity')) }}</td>
                    <td class="num">{{ $fmt($resultsCollection->sum('total_returned_quantity')) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
