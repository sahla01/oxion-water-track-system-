@php
    $money = fn($n) => number_format((float) $n, 2);
    $assets = collect($data['assets']['accounts'] ?? [])->filter(fn($item) => (float) ($item['balance'] ?? 0) > 0);
    $liabilities = collect($data['liabilities']['accounts'] ?? []);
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
        .col .code { color: #7a8aa0; font-size: 8px; }
        .col .total td { background: #fff0f5; color: #c2185b; font-weight: bold; border-top: 2px solid #c2185b; border-bottom: 0; }
        .col .empty td { color: #7a8aa0; font-style: italic; }
    </style>
    <table class="stmt">
        <tr>
            <td>
                <table class="col">
                    <tr class="head"><td colspan="2">Assets</td></tr>
                    @forelse ($assets as $item)
                        <tr>
                            <td>{{ $item['name'] ?? '' }} <span class="code">{{ $item['code'] ?? '' }}</span></td>
                            <td class="amt">{{ $money($item['balance'] ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr class="empty"><td colspan="2">No assets</td></tr>
                    @endforelse
                    <tr>
                        <td>Stock in hand</td>
                        <td class="amt">{{ $money($data['closingStock'] ?? 0) }}</td>
                    </tr>
                    <tr class="total">
                        <td>Total assets</td>
                        <td class="amt">{{ $money($data['total_assets_and_stock'] ?? 0) }}</td>
                    </tr>
                </table>
            </td>
            <td>
                <table class="col">
                    <tr class="head"><td colspan="2">Liabilities</td></tr>
                    @forelse ($liabilities as $item)
                        <tr>
                            <td>{{ $item['name'] ?? '' }} <span class="code">{{ $item['code'] ?? '' }}</span></td>
                            <td class="amt">{{ $money($item['balance'] ?? 0) }}</td>
                        </tr>
                    @empty
                        <tr class="empty"><td colspan="2">No liabilities</td></tr>
                    @endforelse
                    <tr class="head"><td colspan="2">Equity</td></tr>
                    <tr>
                        <td>Capital</td>
                        <td class="amt">{{ $money($data['equity']['total'] ?? 0) }}</td>
                    </tr>
                    <tr>
                        <td>Retained earnings</td>
                        <td class="amt">{{ $money($data['equity']['profit'] ?? 0) }}</td>
                    </tr>
                    <tr class="total">
                        <td>Total liabilities &amp; equity</td>
                        <td class="amt">{{ $money($data['total_liabilities_and_equity'] ?? 0) }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
