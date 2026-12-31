@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $period = ($startDate || $endDate)
        ? (($startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Beginning') . ' – ' . ($endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Today'))
        : 'All dates';
    $title = 'Purchase Report';
    $subtitle = 'Supplier purchases, payments, refunds and outstanding balances.';
    $filters = [
        'Period' => $period,
        'Purchase no' => $purchase_no ?: 'Any',
        'Supplier' => $supplier ?: 'All suppliers',
        'Product' => $productName ?: 'All products',
        'Payment mode' => $payment_mode ?: 'All',
        'Paid status' => \App\Models\Purchase::paidStatusLabel($paid_status ?? null),
    ];
    $kpis = [
        ['label' => 'Purchases', 'value' => $fmt($purchases->count(), 0), 'hint' => 'matching these filters', 'color' => '#29a8ff'],
        ['label' => 'Purchase amount', 'value' => $fmt($purchases->sum('total')), 'hint' => 'invoice total', 'color' => '#6a2fc9'],
        ['label' => 'Paid', 'value' => $fmt($purchases->sum('payment_total')), 'hint' => 'collected from payments', 'color' => '#0f9d63'],
        ['label' => 'Balance', 'value' => $fmt($purchases->sum('balance_amount')), 'hint' => 'still outstanding', 'color' => '#f59e0b'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Purchase no</th>
                <th>Date</th>
                <th>Supplier</th>
                <th>Payment mode</th>
                <th class="num">Purchase</th>
                <th class="num">Paid</th>
                <th class="num">Refund</th>
                <th class="num">Refund OB</th>
                <th class="num">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($purchases as $index => $purchase)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td class="code">
                        {{ $purchase->purchase_no ?? '-' }}
                        @if ($purchase->is_returned == 1)
                            <br><span class="muted">Returned</span>
                        @endif
                    </td>
                    <td>
                        {{ \Carbon\Carbon::parse($purchase->created_at)->format('d M Y') }}
                    </td>
                    <td>{{ $purchase->supplier->supplier_name ?? '-' }}</td>
                    <td>
                        @if ($purchase->purchasePayment && count($purchase->purchasePayment))
                            @foreach ($purchase->purchasePayment as $payment)
                                {{ $payment->payment_mode }} <span class="muted">({{ $fmt($payment->amount_taken) }})</span>@if (!$loop->last), @endif
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td class="num q-load">{{ $fmt($purchase->total) }}</td>
                    <td class="num q-sold">
                        {{ $fmt($purchase->payment_total ?? 0) }}
                        @if ($purchase->purchasePayment && $purchase->purchasePayment->contains(fn($p) => $p->isApprovalWaiting()))
                            <br><span style="color:#e11d48; font-size:9px; font-weight:700;">Approval Waiting</span>
                        @endif
                    </td>
                    <td class="num">{{ $fmt($purchase->total_refund_amount ?? 0) }}</td>
                    <td class="num">{{ $fmt($purchase->refund_amount_from_order_balance ?? 0) }}</td>
                    <td class="num q-bal">{{ $fmt($purchase->balance_amount ?? 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="10" class="empty">No purchases match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($purchases->count())
            <tfoot>
                <tr>
                    <td colspan="5">Total ({{ $fmt($purchases->count(), 0) }})</td>
                    <td class="num">{{ $fmt($purchases->sum('total')) }}</td>
                    <td class="num">{{ $fmt($purchases->sum('payment_total')) }}</td>
                    <td class="num">{{ $fmt($purchases->sum('total_refund_amount')) }}</td>
                    <td class="num">{{ $fmt($purchases->sum('refund_amount_from_order_balance')) }}</td>
                    <td class="num">{{ $fmt($purchases->sum('balance_amount')) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
