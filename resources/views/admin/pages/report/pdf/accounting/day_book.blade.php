@php
    $money = fn($n) => number_format((float) $n, 2);
    $pretty = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d M Y') : '';
    $entries = $data['transactions'] ?? [];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:80px">Date</th>
                <th style="width:110px">Entry</th>
                <th>Account</th>
                <th class="num">Debit</th>
                <th class="num">Credit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($entries as $entry)
                @foreach (($entry['lines'] ?? []) as $index => $line)
                    @php $isCredit = ($line['type'] ?? '') === 'credit'; @endphp
                    <tr>
                        <td>{{ $index === 0 ? $pretty($entry['date'] ?? null) : '' }}</td>
                        <td class="code">{{ $index === 0 ? ($entry['entry_number'] ?? '') : '' }}</td>
                        <td>{{ $isCredit ? 'To ' : '' }}{{ $line['account_name'] ?? '' }}</td>
                        <td class="num">{{ !$isCredit ? $money($line['amount'] ?? 0) : '' }}</td>
                        <td class="num">{{ $isCredit ? $money($line['amount'] ?? 0) : '' }}</td>
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="5" class="empty">No entries in this period.</td></tr>
            @endforelse
        </tbody>
        @if (count($entries))
            <tfoot>
                <tr>
                    <td colspan="3">Total</td>
                    <td class="num">{{ $money($data['total_debits'] ?? 0) }}</td>
                    <td class="num">{{ $money($data['total_credits'] ?? 0) }}</td>
                </tr>
            </tfoot>
        @endif
    </table>
    @if (!empty($note))
        <div class="note">{{ $note }}</div>
    @endif
@endsection
