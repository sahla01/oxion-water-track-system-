@php
    $fmt = fn($n, $d = 2) => number_format((float) $n, $d);
    $title = 'Supplier Credit Report';
    $subtitle = 'Suppliers with an outstanding credit balance.';
    $filters = [
        'Supplier' => $supplier_name ?: 'All suppliers',
        'Code' => $supplier_code ?: 'Any',
    ];
    $kpis = [
        ['label' => 'Suppliers', 'value' => $fmt($results->count(), 0), 'hint' => 'with credit balance', 'color' => '#29a8ff'],
        ['label' => 'Credit', 'value' => $fmt($results->sum('balance')), 'hint' => 'total outstanding', 'color' => '#f59e0b'],
        ['label' => 'Highest', 'value' => $fmt($results->max('balance') ?? 0), 'hint' => 'largest balance', 'color' => '#c2185b'],
        ['label' => 'Average', 'value' => $fmt($results->count() ? $results->avg('balance') : 0), 'hint' => 'per supplier', 'color' => '#6a2fc9'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Supplier code</th>
                <th>Supplier name</th>
                <th>Phone</th>
                <th class="num">Credit balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($results as $index => $result)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td class="code">{{ $result->supplier_code ?? '-' }}</td>
                    <td>{{ $result->supplier_name ?? '-' }}</td>
                    <td>{{ $result->phone ?? '-' }}</td>
                    <td class="num q-bal">{{ $fmt($result->balance ?? 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No suppliers with credit match these filters.</td></tr>
            @endforelse
        </tbody>
        @if ($results->count())
            <tfoot>
                <tr>
                    <td colspan="4">Total ({{ $fmt($results->count(), 0) }})</td>
                    <td class="num">{{ $fmt($results->sum('balance')) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection
