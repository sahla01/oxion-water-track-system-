@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $period = ($startDate || $endDate)
        ? (($startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Beginning') . ' – ' . ($endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Today'))
        : 'All dates';
    $title = 'Customer Payment Report';
    $subtitle = 'Collections received against orders and opening balances.';
    $filters = [
        'Period' => $period,
        'Customer' => $customerName ?: 'All customers',
        'Employee' => $employeeName ?: 'All employees',
        'Customer type' => $customerType ?? 'Company customer',
    ];
    $totalPaid = $payments->sum(fn($p) => (float) ($p->paid_amount ?? 0));
    $kpis = [
        ['label' => 'Payments', 'value' => $fmt($payments->count(), 0), 'hint' => 'collection rows', 'color' => '#29a8ff'],
        ['label' => 'Collected', 'value' => $fmt($totalPaid), 'hint' => 'total paid amount', 'color' => '#0f9d63'],
        ['label' => 'Customers', 'value' => $fmt($payments->pluck('customer_id')->unique()->count(), 0), 'hint' => 'people who paid', 'color' => '#6a2fc9'],
        ['label' => 'Average', 'value' => $fmt($payments->count() ? $totalPaid / $payments->count() : 0), 'hint' => 'per payment', 'color' => '#f59e0b'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Payment date</th>
                <th>Order no</th>
                <th>Customer code</th>
                <th>Customer name</th>
                <th class="num">Paid amount</th>
                <th>Payment mode</th>
                <th>Employee</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $index => $payment)
                @php
                    $orderNo = '-';
                    if ($payment->order && $payment->order->order_no) {
                        $orderNo = $payment->order->order_no;
                    } elseif (!$payment->order_id || $payment->type === 'opening_balance') {
                        $orderNo = 'Opening Balance';
                    }
                @endphp
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y') }}</td>
                    <td class="code">{{ $orderNo }}</td>
                    <td>
                        @if ($payment->order && $payment->order->display_customer)
                            {{ $payment->order->display_customer['code'] }}
                        @elseif($payment->customer)
                            {{ $payment->customer->customer_code }}
                        @elseif($payment->order && $payment->order->customer)
                            {{ $payment->order->customer->customer_code }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if ($payment->order && $payment->order->display_customer)
                            {{ $payment->order->display_customer['name'] }}
                            @if (($payment->order->display_customer['type'] ?? '') == 'employee')
                                <span class="muted">[Outside salesman]</span>
                            @endif
                        @elseif($payment->customer)
                            {{ $payment->customer->customer_name }}
                        @elseif($payment->order && $payment->order->customer)
                            {{ $payment->order->customer->customer_name }}
                        @else
                            -
                        @endif
                    </td>
                    <td class="num q-sold">{{ $fmt($payment->paid_amount ?? 0) }}</td>
                    <td>{{ $payment->payment_mode ?? '-' }}</td>
                    <td>{{ $payment->user->name ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="empty">No payments match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($payments->count())
            <tfoot>
                <tr>
                    <td colspan="5">Total ({{ $fmt($payments->count(), 0) }})</td>
                    <td class="num">{{ $fmt($totalPaid) }}</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
