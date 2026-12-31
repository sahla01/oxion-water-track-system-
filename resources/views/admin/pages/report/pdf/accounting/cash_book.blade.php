@php
    $money = fn($n) => number_format((float) $n, 2);
    $pretty = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d M Y') : '';
    $receipts = $data['receipts'] ?? [];
    $payments = $data['payments'] ?? [];
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <style>
        .split { width: 100%; border-collapse: separate; border-spacing: 10px 0; }
        .split > tbody > tr > td { vertical-align: top; width: 50%; padding: 0; }
        .half-head { font-size: 9px; font-weight: bold; letter-spacing: .6px; text-transform: uppercase; padding: 6px 8px; color: #fff; }
        .in { background: #0f9d63; }
        .out { background: #e11d48; }
    </style>
    <table class="split">
        <tr>
            <td>
                <div class="half-head in">Receipts</div>
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:80px">Date</th>
                            <th>Particulars</th>
                            <th class="num">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($receipts as $entry)
                            <tr>
                                <td>{{ $pretty($entry['date'] ?? null) }}<div class="muted">{{ $entry['entry_number'] ?? '' }}</div></td>
                                <td>{{ $entry['contra_account_name'] ?? '—' }}<div class="muted">{{ $entry['description'] ?? '' }}</div></td>
                                <td class="num q-sold">{{ $money($entry['amount'] ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty">No receipts.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total receipts</td>
                            <td class="num">{{ $money($data['total_receipts'] ?? 0) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </td>
            <td>
                <div class="half-head out">Payments</div>
                <table class="data">
                    <thead>
                        <tr>
                            <th style="width:80px">Date</th>
                            <th>Particulars</th>
                            <th class="num">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($payments as $entry)
                            <tr>
                                <td>{{ $pretty($entry['date'] ?? null) }}<div class="muted">{{ $entry['entry_number'] ?? '' }}</div></td>
                                <td>{{ $entry['contra_account_name'] ?? '—' }}<div class="muted">{{ $entry['description'] ?? '' }}</div></td>
                                <td class="num q-bal">{{ $money($entry['amount'] ?? 0) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="empty">No payments.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total payments</td>
                            <td class="num">{{ $money($data['total_payments'] ?? 0) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </td>
        </tr>
    </table>
    @if (!empty($note))
        <div class="note">{{ $note }}</div>
    @endif
@endsection
