@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $period = ($startDate || $endDate)
        ? (($startDate ? \Carbon\Carbon::parse($startDate)->format('d M Y') : 'Beginning') . ' – ' . ($endDate ? \Carbon\Carbon::parse($endDate)->format('d M Y') : 'Today'))
        : 'All dates';
    $title = 'Supplier Payment Report';
    $subtitle = 'Payments made to suppliers against purchases.';
    $filters = [
        'Period' => $period,
        'Supplier' => $supplierName ?: 'All suppliers',
    ];
    $totalPaid = $payments->sum(fn($p) => (float) ($p->amount_taken ?? 0));
    $kpis = [
        ['label' => 'Payments', 'value' => $fmt($payments->count(), 0), 'hint' => 'payment rows', 'color' => '#29a8ff'],
        ['label' => 'Paid', 'value' => $fmt($totalPaid), 'hint' => 'total amount paid', 'color' => '#0f9d63'],
        ['label' => 'Suppliers', 'value' => $fmt($payments->pluck('purchase.supplier_id')->filter()->unique()->count(), 0), 'hint' => 'unique suppliers', 'color' => '#6a2fc9'],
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
                <th>Purchase no</th>
                <th>Supplier code</th>
                <th>Supplier name</th>
                <th class="num">Paid amount</th>
                <th>Payment mode</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $index => $payment)
                @php
                    $purchaseNo = '-';
                    if ($payment->purchase && $payment->purchase->purchase_no) {
                        $purchaseNo = $payment->purchase->purchase_no;
                    } elseif (!$payment->purchase_id) {
                        $purchaseNo = 'Opening Balance';
                    }
                @endphp
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') : '-' }}</td>
                    <td class="code">{{ $purchaseNo }}</td>
                    <td>{{ $payment->purchase && $payment->purchase->supplier ? $payment->purchase->supplier->supplier_code : '-' }}</td>
                    <td>{{ $payment->purchase && $payment->purchase->supplier ? $payment->purchase->supplier->supplier_name : '-' }}</td>
                    <td class="num q-sold">
                        {{ $fmt($payment->amount_taken ?? 0) }}
                        @if ($payment->isApprovalWaiting())
                            <br><span style="color:#e11d48; font-size:9px; font-weight:700;">Approval Waiting</span>
                        @endif
                    </td>
                    <td>{{ $payment->payment_mode ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No supplier payments match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($payments->count())
            <tfoot>
                <tr>
                    <td colspan="5">Total ({{ $fmt($payments->count(), 0) }})</td>
                    <td class="num">{{ $fmt($totalPaid) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
