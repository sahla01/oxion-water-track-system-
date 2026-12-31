@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $period = (($startDate ?? 'N/A') !== 'N/A' || ($endDate ?? 'N/A') !== 'N/A')
        ? (($startDate && $startDate !== 'N/A' ? $startDate : 'Beginning') . ' – ' . ($endDate && $endDate !== 'N/A' ? $endDate : 'Today'))
        : 'All dates';
    $title = 'Sales Report';
    $subtitle = 'Delivered invoices, collections, refunds and outstanding balances.';
    $filters = [
        'Period' => $period,
        'Invoice' => $invoice_no ?: 'Any',
        'Customer' => $customer_name ?: 'All customers',
        'Payment' => $payment_mode ?: ($payment_status ?: 'All'),
        'Order by' => $order_by ?: 'All',
        'Seller' => $delivery_by ?: 'All',
    ];
    $kpis = [
        ['label' => 'Invoices', 'value' => $fmt($results->count(), 0), 'hint' => 'delivered sales', 'color' => '#29a8ff'],
        ['label' => 'Amount', 'value' => $fmt($results->sum('total_amount')), 'hint' => 'invoice total', 'color' => '#6a2fc9'],
        ['label' => 'Paid', 'value' => $fmt($results->sum('paid_amount')), 'hint' => 'collected', 'color' => '#0f9d63'],
        ['label' => 'Balance', 'value' => $fmt($results->sum('balance_amount')), 'hint' => 'still outstanding', 'color' => '#f59e0b'],
    ];
    $payClass = fn($s) => match (strtolower((string) $s)) {
        'paid' => 'pill-paid',
        'partial' => 'pill-partial',
        'unpaid', 'credit' => 'pill-unpaid',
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
                <th>Invoice</th>
                <th>Order by</th>
                <th>Seller</th>
                <th>Customer</th>
                <th class="num">Qty</th>
                <th class="num">Free</th>
                <th class="num">Amount</th>
                <th class="num">Paid</th>
                <th class="num">Refund</th>
                <th class="num">Refund OB</th>
                <th class="num">Balance</th>
                <th style="text-align:center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $index => $result)
                @php
                    $matchingPayments = collect($result->payments ?? [])->where('payment_mode', $payment_mode ?? null);
                    $paidShown = (!empty($payment_mode) && $matchingPayments->isNotEmpty())
                        ? $matchingPayments->sum('amount')
                        : ($result->paid_amount ?? 0);
                @endphp
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($result->created_at)->format('d M Y') }}</td>
                    <td class="code">
                        {{ $result->order_no ?? '-' }}
                        @if ($result->is_returned == 1)
                            <br><span class="muted">Returned</span>
                        @endif
                    </td>
                    <td>{{ $result->orderBy->name ?? '-' }}</td>
                    <td>{{ $result->deliveryBy->name ?? '-' }}</td>
                    <td>{{ $result->display_customer['name'] ?? '-' }}</td>
                    <td class="num q-load">{{ $fmt($result->total_quantity ?? 0, 0) }}</td>
                    <td class="num">{{ $fmt($result->orderItems->sum('free_quantity'), 0) }}</td>
                    <td class="num">{{ $fmt($result->total_amount ?? 0) }}</td>
                    <td class="num q-sold">{{ $fmt($paidShown) }}</td>
                    <td class="num">{{ $fmt($result->total_refunded_amount ?? 0) }}</td>
                    <td class="num">{{ $fmt($result->total_refund_from_order_balance ?? 0) }}</td>
                    <td class="num q-bal">{{ $fmt($result->balance_amount ?? 0) }}</td>
                    <td style="text-align:center">
                        <span class="pill {{ $payClass($result->payment_status) }}">{{ $result->payment_status ?? 'N/A' }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="14" class="empty">No sales match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($results->count())
            <tfoot>
                <tr>
                    <td colspan="6">Total ({{ $fmt($results->count(), 0) }})</td>
                    <td class="num">{{ $fmt($results->sum('total_quantity'), 0) }}</td>
                    <td class="num">{{ $fmt($results->sum(fn($r) => $r->orderItems->sum('free_quantity')), 0) }}</td>
                    <td class="num">{{ $fmt($results->sum('total_amount')) }}</td>
                    <td class="num">{{ $fmt($results->sum('paid_amount')) }}</td>
                    <td class="num">{{ $fmt($results->sum('total_refunded_amount')) }}</td>
                    <td class="num">{{ $fmt($results->sum('total_refund_from_order_balance')) }}</td>
                    <td class="num">{{ $fmt($results->sum('balance_amount')) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
