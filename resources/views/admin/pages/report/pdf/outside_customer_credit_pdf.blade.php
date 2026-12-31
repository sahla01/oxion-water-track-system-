@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $title = 'Outside Customer Credit Report';
    $subtitle = 'Outside customers with an outstanding credit balance.';
    $filters = [
        'Customer' => $customer_name ?: 'All customers',
        'Code' => $customer_code ?: 'Any',
        'Employee' => $employee_name ?: 'All employees',
    ];
    $kpis = [
        ['label' => 'Customers', 'value' => $fmt($results->count(), 0), 'hint' => 'with credit balance', 'color' => '#29a8ff'],
        ['label' => 'Credit', 'value' => $fmt($results->sum('balance_amount')), 'hint' => 'total outstanding', 'color' => '#f59e0b'],
        ['label' => 'Highest', 'value' => $fmt($results->max('balance_amount') ?? 0), 'hint' => 'largest balance', 'color' => '#c2185b'],
        ['label' => 'Average', 'value' => $fmt($results->count() ? $results->avg('balance_amount') : 0), 'hint' => 'per customer', 'color' => '#6a2fc9'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Customer code</th>
                <th>Customer name</th>
                <th>Phone</th>
                <th class="num">Credit balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $index => $result)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td class="code">{{ $result->customer_code ?? '-' }}</td>
                    <td>{{ $result->customer_name ?? '-' }}</td>
                    <td>{{ $result->phone_number ?? '-' }}</td>
                    <td class="num q-bal">{{ $fmt($result->balance_amount ?? 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No outside customers with credit match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($results->count())
            <tfoot>
                <tr>
                    <td colspan="4">Total ({{ $fmt($results->count(), 0) }})</td>
                    <td class="num">{{ $fmt($results->sum('balance_amount')) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
