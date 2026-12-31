@php
    $money = fn($n) => number_format((float) $n, 2);
    $pretty = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d M Y') : '';
    $rows = $data['transactions'] ?? [];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:80px">Date</th>
                <th style="width:110px">Entry</th>
                <th>Particulars</th>
                <th class="num">Debit</th>
                <th class="num">Credit</th>
                <th class="num">Balance</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pretty($data['start_date'] ?? null) }}</td>
                <td></td>
                <td>Opening balance</td>
                <td class="num"></td>
                <td class="num"></td>
                <td class="num">{{ $money($data['opening_balance'] ?? 0) }}</td>
            </tr>
            @forelse ($rows as $entry)
                <tr>
                    <td>{{ $pretty($entry['date'] ?? null) }}</td>
                    <td class="code">{{ $entry['entry_number'] ?? '' }}</td>
                    <td>{{ $entry['description'] ?? '' }}</td>
                    <td class="num">{{ ((float) ($entry['debit'] ?? 0)) > 0 ? $money($entry['debit']) : '' }}</td>
                    <td class="num">{{ ((float) ($entry['credit'] ?? 0)) > 0 ? $money($entry['credit']) : '' }}</td>
                    <td class="num">{{ $money($entry['balance'] ?? 0) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">No transactions in this period.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3">Closing balance</td>
                <td class="num">{{ $money($data['total_debit'] ?? 0) }}</td>
                <td class="num">{{ $money($data['total_credit'] ?? 0) }}</td>
                <td class="num">{{ $money($data['closing_balance'] ?? 0) }}</td>
            </tr>
        </tfoot>
    </table>
    @if (!empty($note))
        <div class="note">{{ $note }}</div>
    @endif
@endsection
