@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $dueStart = $start_date ?? $startDate ?? null;
    $dueEnd = $end_date ?? $endDate ?? null;
    $period = ($dueStart || $dueEnd)
        ? (($dueStart ? \Carbon\Carbon::parse($dueStart)->format('d M Y') : 'Beginning')
            . ' – ' . ($dueEnd ? \Carbon\Carbon::parse($dueEnd)->format('d M Y') : 'Today'))
        : 'All dates';
    $title = 'Customer Due Report';
    $subtitle = 'Partial invoices and opening balances that still have an amount due.';
    $filters = [
        'Period' => $period,
        'Customer' => $customer_name ?: 'All customers',
        'Employee' => $employee_name ?: 'All employees',
        'Due' => $due_label ?: 'All',
    ];
    $totalBalance = $results->sum(fn($item) => (float) ($item->balance_amount ?? 0));
    $kpis = [
        ['label' => 'Due records', 'value' => $fmt($results->count(), 0), 'hint' => 'invoices and opening balances', 'color' => '#29a8ff'],
        ['label' => 'Due amount', 'value' => $fmt($totalBalance), 'hint' => 'still outstanding', 'color' => '#f59e0b'],
        ['label' => 'Highest', 'value' => $fmt($results->max('balance_amount') ?? 0), 'hint' => 'largest due', 'color' => '#c2185b'],
        ['label' => 'Customers', 'value' => $fmt($results->pluck('customer.id')->filter()->unique()->count(), 0), 'hint' => 'unique customers', 'color' => '#6a2fc9'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Customer name</th>
                <th>Date</th>
                <th class="num">Balance amount</th>
                <th style="text-align:center">Due (days)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $index => $item)
                @php
                    $balanceAmount = (float) ($item->balance_amount ?? 0);
                    $customerName = $item->customer->customer_name ?? '-';
                    $date = $item->due_date ?? $item->delivered_date ?? null;
                    $dueDays = (int) ($item->due_days ?? 0);
                    $pill = $dueDays >= 90 ? 'pill-unpaid' : ($dueDays >= 30 ? 'pill-partial' : 'pill-other');
                @endphp
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td>{{ $customerName }}</td>
                    <td>{{ $date ? \Carbon\Carbon::parse($date)->format('d M Y') : '-' }}</td>
                    <td class="num q-bal">{{ $fmt($balanceAmount) }}</td>
                    <td style="text-align:center"><span class="pill {{ $pill }}">{{ $dueDays }} days</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No due records match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($results->count())
            <tfoot>
                <tr>
                    <td colspan="3">Total ({{ $fmt($results->count(), 0) }})</td>
                    <td class="num">{{ $fmt($totalBalance) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
