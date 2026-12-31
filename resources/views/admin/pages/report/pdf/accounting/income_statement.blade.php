@php
    $money = fn($n) => number_format((float) $n, 2);
    $net = (float) ($data['net_income'] ?? 0);
    $plDrTotal = (float) ($data['indirectExpenses']['total'] ?? 0) + max($net, 0);
    $plCrTotal = (float) ($data['grossProfit'] ?? 0) + (float) ($data['indirectIncome']['total'] ?? 0) + max(-$net, 0);
@endphp
@extends('admin.pages.report.pdf.layout')

@section('table')
    <style>
        .stmt { width: 100%; border-collapse: separate; border-spacing: 10px 0; }
        .stmt > tbody > tr > td { vertical-align: top; width: 50%; }
        .col { width: 100%; border-collapse: collapse; }
        .col td { padding: 6px 8px; border-bottom: 1px solid #e6ecf4; font-size: 10px; }
        .col .head td { background: #14233a; color: #fff; font-size: 8px; letter-spacing: .6px; text-transform: uppercase; font-weight: bold; border: 0; }
        .col .amt { text-align: right; white-space: nowrap; font-weight: bold; }
        .col .child td { padding-left: 16px; color: #4a5d78; background: #f8fafd; }
        .col .total td { background: #fff0f5; color: #c2185b; font-weight: bold; border-top: 2px solid #c2185b; border-bottom: 0; }
        .col .result td { font-weight: bold; }
    </style>
    <table class="stmt">
        <tr>
            <td>
                <table class="col">
                    <tr class="head"><td colspan="2">Trading account · Dr</td></tr>
                    <tr><td>Opening stock</td><td class="amt">{{ $money($data['openingStock'] ?? 0) }}</td></tr>
                    <tr><td>Purchases</td><td class="amt">{{ $money($data['purchases']['total'] ?? 0) }}</td></tr>
                    <tr><td>Purchase returns</td><td class="amt">{{ $money($data['purchaseReturn']['total'] ?? 0) }}</td></tr>
                    <tr><td>Direct expenses</td><td class="amt">{{ $money($data['directExpenses']['total'] ?? 0) }}</td></tr>
                    <tr class="result"><td>Gross profit c/o</td><td class="amt">{{ $money($data['grossProfit'] ?? 0) }}</td></tr>
                    <tr class="total"><td>Total</td><td class="amt">{{ $money($data['trading_total'] ?? 0) }}</td></tr>
                    <tr class="head"><td colspan="2">Profit &amp; loss · Dr</td></tr>
                    <tr><td>Indirect expenses</td><td class="amt">{{ $money($data['indirectExpenses']['total'] ?? 0) }}</td></tr>
                    @foreach (($data['indirectExpenses']['accounts'] ?? []) as $item)
                        <tr class="child"><td>{{ $item['name'] ?? '' }}</td><td class="amt">{{ $money($item['balance'] ?? 0) }}</td></tr>
                    @endforeach
                    @if ($net >= 0)
                        <tr class="result"><td>Net profit</td><td class="amt">{{ $money($net) }}</td></tr>
                    @endif
                    <tr class="total"><td>Total</td><td class="amt">{{ $money($plDrTotal) }}</td></tr>
                </table>
            </td>
            <td>
                <table class="col">
                    <tr class="head"><td colspan="2">Trading account · Cr</td></tr>
                    <tr><td>Sales</td><td class="amt">{{ $money($data['sales']['total'] ?? 0) }}</td></tr>
                    <tr><td>Sales returns</td><td class="amt">{{ $money($data['salesReturn']['total'] ?? 0) }}</td></tr>
                    <tr><td>Closing stock</td><td class="amt">{{ $money($data['closingStock'] ?? 0) }}</td></tr>
                    <tr><td>Free qty</td><td class="amt">{{ $money($data['freeQty'] ?? 0) }}</td></tr>
                    <tr><td>&nbsp;</td><td class="amt">&nbsp;</td></tr>
                    <tr class="total"><td>Total</td><td class="amt">{{ $money($data['trading_total_right'] ?? 0) }}</td></tr>
                    <tr class="head"><td colspan="2">Profit &amp; loss · Cr</td></tr>
                    <tr><td>Gross profit b/f</td><td class="amt">{{ $money($data['grossProfit'] ?? 0) }}</td></tr>
                    <tr><td>Indirect income</td><td class="amt">{{ $money($data['indirectIncome']['total'] ?? 0) }}</td></tr>
                    @foreach (($data['indirectIncome']['accounts'] ?? []) as $item)
                        <tr class="child"><td>{{ $item['name'] ?? '' }}</td><td class="amt">{{ $money($item['balance'] ?? 0) }}</td></tr>
                    @endforeach
                    @if ($net < 0)
                        <tr class="result"><td>Net loss</td><td class="amt">{{ $money(abs($net)) }}</td></tr>
                    @endif
                    <tr class="total"><td>Total</td><td class="amt">{{ $money($plCrTotal) }}</td></tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
