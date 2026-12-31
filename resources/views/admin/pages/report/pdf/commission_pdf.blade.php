@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $period = ($startDate || $endDate)
        ? (($startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Beginning') . ' – ' . ($endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Today'))
        : 'All dates';
    $title = 'Commission Report';
    $subtitle = 'Employee commission earned against delivered orders.';
    $filters = [
        'Period' => $period,
        'Employee' => $employee ?: 'All employees',
        'Product' => $productName ?: 'All products',
        'Order' => $orderCode ?: 'Any',
    ];
    $kpis = [
        ['label' => 'Entries', 'value' => $fmt($results->count(), 0), 'hint' => 'commission rows', 'color' => '#29a8ff'],
        ['label' => 'Commission', 'value' => $fmt($results->sum('commission_amount')), 'hint' => 'total earned', 'color' => '#0f9d63'],
        ['label' => 'Employees', 'value' => $fmt($results->pluck('order_by')->unique()->count(), 0), 'hint' => 'people in this list', 'color' => '#6a2fc9'],
        ['label' => 'Orders', 'value' => $fmt($results->pluck('order_id')->unique()->count(), 0), 'hint' => 'orders with commission', 'color' => '#f59e0b'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Date</th>
                <th>Employee</th>
                <th>Order no</th>
                <th>Product</th>
                <th class="num">Commission</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $index => $result)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($result->created_at)->format('d M Y') }}</td>
                    <td>{{ optional($result->orderBy)->name ?? '-' }}</td>
                    <td class="code">{{ optional($result->order)->order_no ?? '-' }}</td>
                    <td>{{ optional($result->product)->product_name }} @if(optional($result->product)->product_code)<span class="muted">[{{ $result->product->product_code }}]</span>@endif</td>
                    <td class="num q-sold">{{ $fmt($result->commission_amount) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No commission entries match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($results->count())
            <tfoot>
                <tr>
                    <td colspan="5">Total ({{ $fmt($results->count(), 0) }})</td>
                    <td class="num">{{ $fmt($results->sum('commission_amount')) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
