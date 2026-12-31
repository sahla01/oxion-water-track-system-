@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $period = ($startDate || $endDate)
        ? (($startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Beginning') . ' – ' . ($endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Today'))
        : 'All dates';
    $customerTypeLabel = ($customer_type ?? '') === 'out' || ($customer_type ?? '') === 'outside'
        ? 'Outside customers'
        : 'Company customers';
    $title = 'Order Report';
    $subtitle = 'Orders placed, quantities, amounts and current status.';
    $filters = [
        'Period' => $period,
        'Order' => $order ?: 'Any',
        'Customer' => $customer_name ?: 'All customers',
        'Status' => $order_status ? ucfirst($order_status) : 'All',
        'Customer type' => $customerTypeLabel,
    ];
    $kpis = [
        ['label' => 'Orders', 'value' => $fmt($results->count(), 0), 'hint' => 'matching these filters', 'color' => '#29a8ff'],
        ['label' => 'Quantity', 'value' => $fmt($results->sum('total_quantity'), 0), 'hint' => 'units ordered', 'color' => '#6a2fc9'],
        ['label' => 'Amount', 'value' => $fmt($results->sum('total_amount')), 'hint' => 'order total', 'color' => '#0f9d63'],
        ['label' => 'Free qty', 'value' => $fmt($results->sum(fn($r) => $r->orderItems->sum('free_quantity')), 0), 'hint' => 'complimentary units', 'color' => '#f59e0b'],
    ];
    $statusClass = fn($s) => match (strtolower((string) $s)) {
        'delivered', 'approved' => 'pill-open',
        'rejected', 'cancelled' => 'pill-unpaid',
        'pending', 'requested' => 'pill-partial',
        default => 'pill-other',
    };
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Date</th>
                <th>Order no</th>
                <th>Type</th>
                <th>Order by</th>
                <th>Delivery by</th>
                <th>Customer</th>
                <th class="num">Qty</th>
                <th class="num">Free</th>
                <th class="num">Amount</th>
                <th style="text-align:center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $index => $result)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($result->created_at)->format('d M Y') }}</td>
                    <td class="code">{{ $result->order_no }}</td>
                    <td>{{ $result->order_type ?? '-' }}</td>
                    <td>{{ $result->orderBy->name ?? '-' }}</td>
                    <td>{{ $result->deliveryBy->name ?? '-' }}</td>
                    <td>{{ $result->display_customer['name'] ?? '-' }}</td>
                    <td class="num q-load">{{ $fmt($result->total_quantity ?? 0, 0) }}</td>
                    <td class="num">{{ $fmt($result->orderItems->sum('free_quantity'), 0) }}</td>
                    <td class="num q-sold">{{ $fmt($result->total_amount ?? 0) }}</td>
                    <td style="text-align:center">
                        <span class="pill {{ $statusClass($result->order_status) }}">{{ ucfirst($result->order_status ?? 'N/A') }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="11" class="empty">No orders match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($results->count())
            <tfoot>
                <tr>
                    <td colspan="7">Total ({{ $fmt($results->count(), 0) }})</td>
                    <td class="num">{{ $fmt($results->sum('total_quantity'), 0) }}</td>
                    <td class="num">{{ $fmt($results->sum(fn($r) => $r->orderItems->sum('free_quantity')), 0) }}</td>
                    <td class="num">{{ $fmt($results->sum('total_amount')) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
