@php
    $money = fn($n) => number_format((float) $n, 2);
    $accounts = collect($data['accounts'] ?? []);
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <table class="data">
        <thead>
            <tr>
                <th style="width:24px; text-align:center">#</th>
                <th style="width:90px">Code</th>
                <th>Account</th>
                <th class="num">Debit</th>
                <th class="num">Credit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($accounts as $index => $row)
                <tr>
                    <td class="idx">{{ $index + 1 }}</td>
                    <td class="code">{{ $row['account_code'] ?? '' }}</td>
                    <td>{{ $row['account_name'] ?? '' }}</td>
                    <td class="num">{{ ((float) ($row['debit'] ?? 0)) > 0 ? $money($row['debit']) : '' }}</td>
                    <td class="num">{{ ((float) ($row['credit'] ?? 0)) > 0 ? $money($row['credit']) : '' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No accounts match this period.</td></tr>
            @endforelse
        </tbody>
        @if ($accounts->count())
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
