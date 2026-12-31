@php
    $fmt = fn($n) => number_format((float) $n);
    $totalRows = $summary['vehicleDays'] ?? $rows->count();
    $pageLoad = $rows->sum('load');
    $pageBalance = $rows->sum('balance');
    $pageSold = $rows->sum('sold');
    $kpis = $kpis ?? [
        ['label' => 'Vehicle days', 'value' => $fmt($summary['vehicleDays'] ?? 0), 'hint' => $fmt($summary['stillOpen'] ?? 0) . ' still open', 'color' => '#29a8ff'],
        ['label' => 'Total loaded', 'value' => $fmt($summary['totalLoad'] ?? 0), 'hint' => 'units across all loads', 'color' => '#6a2fc9'],
        ['label' => 'Sold / used', 'value' => $fmt($summary['sold'] ?? 0), 'hint' => ($summary['soldPercent'] ?? 0) . '% of the load', 'color' => '#0f9d63'],
        ['label' => 'Balance', 'value' => $fmt($summary['balance'] ?? 0), 'hint' => 'units left on vehicles', 'color' => '#f59e0b'],
    ];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th>Stock</th>
                <th>Vehicle</th>
                <th>Stock by</th>
                <th>Opened</th>
                <th>Closed</th>
                <th class="num">Loaded</th>
                <th class="num">Sold</th>
                <th class="num">Balance</th>
                <th>Sold %</th>
                <th style="text-align:center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $row)
                <tr>
                    <td class="idx">{{ $i + 1 }}</td>
                    <td class="code">{{ $row['stock_code'] }}</td>
                    <td>
                        {{ $row['vehicle'] }}
                        @if ($row['plate'])
                            <br><span class="muted">{{ $row['plate'] }}</span>
                        @endif
                    </td>
                    <td>{{ $row['stock_by'] }}</td>
                    <td>
                        @if ($row['opened'])
                            {{ $row['opened']->format('d M Y') }}<br>
                            <span class="muted">{{ $row['opened']->format('h:i A') }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if ($row['closed'])
                            {{ $row['closed']->format('d M Y') }}<br>
                            <span class="muted">{{ $row['closed']->format('h:i A') }}</span>
                        @else
                            <span class="still-open">Still open</span>
                        @endif
                    </td>
                    <td class="num q-load">{{ $fmt($row['load']) }}</td>
                    <td class="num q-sold">{{ $fmt($row['sold']) }}</td>
                    <td class="num q-bal">{{ $fmt($row['balance']) }}</td>
                    <td style="white-space:nowrap">
                        <span class="bar"><span style="width: {{ $row['sold_percent'] }}%"></span></span>
                        <span class="pct">{{ $row['sold_percent'] }}%</span>
                    </td>
                    <td style="text-align:center">
                        <span class="pill {{ $row['status'] === 'started' ? 'pill-open' : ($row['status'] === 'closed' ? 'pill-closed' : 'pill-other') }}">
                            {{ $row['status_label'] }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="empty">No vehicle days match these filters.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($rows->count())
            <tfoot>
                <tr>
                    <td colspan="6">Total ({{ $fmt($rows->count()) }} {{ $rows->count() === 1 ? 'day' : 'days' }})</td>
                    <td class="num">{{ $fmt($pageLoad) }}</td>
                    <td class="num">{{ $fmt($pageSold) }}</td>
                    <td class="num">{{ $fmt($pageBalance) }}</td>
                    <td colspan="2">{{ $pageLoad > 0 ? round($pageSold / $pageLoad * 100) : 0 }}% sold</td>
                </tr>
            </tfoot>
        @endif
    </table>
@endsection

@if ($totalRows > $rows->count())
    @section('note')
        Showing the latest {{ $fmt($rows->count()) }} of {{ $fmt($totalRows) }} vehicle days. Summary cards cover all
        {{ $fmt($totalRows) }}. Use Excel export for the full list.
    @endsection
@endif
