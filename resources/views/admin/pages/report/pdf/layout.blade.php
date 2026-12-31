@php
    $company = $company ?? 'Oxion Water Track';
    $title = $title ?? 'Report';
    $subtitle = $subtitle ?? '';
    $generatedAt = $generatedAt ?? \Carbon\Carbon::now()->format('d M Y, h:i A');
    $generatedBy = $generatedBy ?? optional(auth()->user())->name;
    $filters = $filters ?? [];
    $kpis = $kpis ?? [];
    if (!isset($logo)) {
        $logoPath = public_path('assets/logo/app_logo.png');
        $logo = is_file($logoPath) ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath)) : null;
    }
    $kpiWidth = count($kpis) ? floor(100 / count($kpis)) : 25;
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 22px 26px 46px 26px; }
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #14233a;
            margin: 0;
        }
        .brand-bar { height: 5px; background: #c2185b; }
        .brand-bar-2 { height: 2px; background: #29a8ff; margin-bottom: 12px; }
        .header { width: 100%; border-collapse: collapse; }
        .header td { vertical-align: middle; padding: 0; }
        .logo-cell { width: 78px; }
        .logo-box {
            width: 66px; height: 54px;
            border: 1px solid #f6c9d9; border-radius: 10px;
            background: #fff5f8; text-align: center; padding: 4px;
        }
        .logo-box img { height: 46px; }
        .company { font-size: 9px; font-weight: bold; letter-spacing: 2px; color: #c2185b; text-transform: uppercase; }
        .title { font-size: 20px; font-weight: bold; color: #14233a; margin: 2px 0 2px; }
        .subtitle { font-size: 9px; color: #7a8aa0; }
        .meta { text-align: right; font-size: 9px; color: #7a8aa0; line-height: 1.6; }
        .meta b { color: #14233a; }
        .doc-tag {
            display: inline-block; background: #c2185b; color: #fff; font-weight: bold;
            font-size: 8px; letter-spacing: 1px; padding: 3px 8px; border-radius: 10px; margin-bottom: 4px;
        }
        .filters { margin: 14px 0 12px; width: 100%; border-collapse: separate; border-spacing: 0; }
        .filters td {
            background: #f3f6fb; border: 1px solid #e6ecf4; padding: 6px 10px;
            font-size: 9px; color: #14233a;
        }
        .filters td + td { border-left: none; }
        .filters td:first-child { border-radius: 8px 0 0 8px; }
        .filters td:last-child { border-radius: 0 8px 8px 0; }
        .filters .k { display: block; font-size: 7px; font-weight: bold; letter-spacing: 1px; color: #7a8aa0; text-transform: uppercase; margin-bottom: 1px; }
        .kpis { width: 100%; border-collapse: separate; border-spacing: 8px 0; margin: 0 -8px 14px; }
        .kpi { border: 1px solid #e6ecf4; border-radius: 10px; padding: 9px 12px; background: #ffffff; }
        .kpi-accent { height: 3px; border-radius: 3px; margin-bottom: 7px; width: 34px; }
        .kpi .label { font-size: 8px; color: #7a8aa0; font-weight: bold; text-transform: uppercase; letter-spacing: .6px; }
        .kpi .value { font-size: 17px; font-weight: bold; color: #14233a; margin: 2px 0 1px; }
        .kpi .hint { font-size: 8px; color: #7a8aa0; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data thead th {
            background: #14233a; color: #ffffff; font-size: 8px; font-weight: bold;
            text-transform: uppercase; letter-spacing: .6px; padding: 8px 7px; text-align: left;
        }
        table.data thead th:first-child { border-radius: 6px 0 0 0; }
        table.data thead th:last-child { border-radius: 0 6px 0 0; }
        table.data tbody td { padding: 7px; border-bottom: 1px solid #e6ecf4; vertical-align: middle; }
        table.data tbody tr:nth-child(even) td { background: #f8fafd; }
        table.data tfoot td {
            padding: 8px 7px; background: #fff0f5; font-weight: bold; color: #c2185b;
            border-top: 2px solid #c2185b;
        }
        .num { text-align: right; white-space: nowrap; }
        .muted { color: #7a8aa0; font-size: 8px; }
        .code { font-weight: bold; color: #c2185b; }
        .idx { color: #7a8aa0; text-align: center; }
        .q-load { color: #6a2fc9; font-weight: bold; }
        .q-sold { color: #0f9d63; font-weight: bold; }
        .q-bal { color: #d97706; font-weight: bold; }
        .bar { width: 60px; height: 5px; background: #e6ecf4; border-radius: 3px; display: inline-block; vertical-align: middle; }
        .bar span { display: block; height: 5px; background: #0f9d63; border-radius: 3px; }
        .pct { display: inline-block; width: 28px; text-align: right; font-size: 8px; font-weight: bold; color: #4a5d78; vertical-align: middle; }
        .pill { display: inline-block; padding: 3px 9px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .pill-open { background: #e3f6ee; color: #0f9d63; }
        .pill-closed { background: #efe8fb; color: #6a2fc9; }
        .pill-paid { background: #e3f6ee; color: #0f9d63; }
        .pill-partial { background: #fff4e0; color: #d97706; }
        .pill-unpaid { background: #fde8ef; color: #c2185b; }
        .pill-other { background: #eef2f7; color: #4a5d78; }
        .still-open { color: #0f9d63; font-style: italic; font-size: 9px; }
        .empty { text-align: center; padding: 30px; color: #7a8aa0; }
        .note { margin-top: 8px; font-size: 8px; color: #7a8aa0; }
        .footer {
            position: fixed; bottom: -30px; left: 0; right: 0; height: 20px;
            border-top: 1px solid #e6ecf4; padding-top: 5px; font-size: 8px; color: #7a8aa0;
        }
        .footer table { width: 100%; }
        .footer .page:after { content: "Page " counter(page) " of " counter(pages); }
    </style>
</head>
<body>
    <div class="footer">
        <table>
            <tr>
                <td>{{ $company }} · {{ $title }}</td>
                <td style="text-align:right"><span class="page"></span></td>
            </tr>
        </table>
    </div>

    <div class="brand-bar"></div>
    <div class="brand-bar-2"></div>

    <table class="header">
        <tr>
            @if ($logo)
                <td class="logo-cell">
                    <div class="logo-box"><img src="{{ $logo }}" alt="Oxion"></div>
                </td>
            @endif
            <td>
                <div class="company">{{ $company }}</div>
                <div class="title">{{ $title }}</div>
                <div class="subtitle">{{ $subtitle }}</div>
            </td>
            <td class="meta">
                <span class="doc-tag">REPORT</span><br>
                Generated <b>{{ $generatedAt }}</b><br>
                @if ($generatedBy)
                    By <b>{{ $generatedBy }}</b>
                @endif
            </td>
        </tr>
    </table>

    @if (!empty($filters))
        <table class="filters">
            <tr>
                @foreach ($filters as $label => $value)
                    <td><span class="k">{{ $label }}</span>{{ $value }}</td>
                @endforeach
            </tr>
        </table>
    @endif

    @if (!empty($kpis))
        <table class="kpis">
            <tr>
                @foreach ($kpis as $kpi)
                    <td class="kpi" width="{{ $kpiWidth }}%">
                        <div class="kpi-accent" style="background:{{ $kpi['color'] ?? '#29a8ff' }}"></div>
                        <div class="label">{{ $kpi['label'] }}</div>
                        <div class="value">{{ $kpi['value'] }}</div>
                        @if (!empty($kpi['hint']))
                            <div class="hint">{{ $kpi['hint'] }}</div>
                        @endif
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    @yield('table')

    @hasSection('note')
        <div class="note">@yield('note')</div>
    @endif
</body>
</html>
