@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxpy,
        .oxpym {
            --oxpy-brand: #c2185b;
            --oxpy-brand-2: #ff4f8b;
            --oxpy-water: #1f8de8;
            --oxpy-ink: #14233a;
            --oxpy-muted: #7a8aa0;
            --oxpy-border: #e8eef5;
        }

        .oxpy-anim { animation: oxpyUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxpyUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxpy .page-header .oxpy-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxpy-muted);
        }

        .oxpy-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxpy-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 38px;
            padding: 0 14px;
            border-radius: 11px;
            border: 1px solid transparent;
            font-size: 13.5px;
            font-weight: 600;
            white-space: nowrap;
            background: transparent;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .oxpy-btn i { font-size: 16px; }
        .oxpy-btn:hover { transform: translateY(-1px); }

        .oxpy-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxpy-brand), var(--oxpy-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxpy-btn-primary:hover { color: #fff; }

        .oxpy-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxpy-border);
        }

        .oxpy-btn-light:hover { color: var(--oxpy-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxpy-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxpy-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxpy-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxpy-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxpy-stat-ico {
            width: 40px;
            height: 40px;
            flex: 0 0 auto;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white));
        }

        .oxpy-stat-txt { min-width: 0; }

        .oxpy-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxpy-muted);
        }

        .oxpy-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxpy-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxpy-stat-txt small { display: block; font-size: 11.5px; color: var(--oxpy-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxpy-panel {
            background: #fff;
            border: 1px solid var(--oxpy-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxpy-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxpy-border); }

        .oxpy-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxpy-toolbar-row + .oxpy-toolbar-row { margin-top: 10px; }

        .oxpy-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxpy-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxpy-search input,
        .oxpy-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxpy-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxpy-ink);
            outline: none;
        }

        .oxpy-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxpy-select { padding: 0 10px; min-width: 140px; }

        .oxpy-search input:focus,
        .oxpy-select:focus {
            background: #fff;
            border-color: var(--oxpy-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxpy-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxpy-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxpy-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxpy-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxpy-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxpy-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxpy-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxpy-brand));
        }

        .oxpy-chip.active .dot { background: #fff; }

        .oxpy-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxpy-muted);
        }

        .oxpy-period b { color: var(--oxpy-ink); }

        /* ---------- table ---------- */
        .oxpy-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxpy-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxpy-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxpy-muted);
            border-bottom: 1px solid var(--oxpy-border);
            white-space: nowrap;
        }

        .oxpy-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxpy-border);
            vertical-align: middle;
        }

        .oxpy-table tbody tr:hover { background: #f9fbfe; }
        .oxpy-table tbody tr:last-child td { border-bottom: 0; }
        .oxpy-table tbody tr.is-cancelled td { opacity: .6; }

        .oxpy-no {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            background: #f3f6fb;
            color: #34465f;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .2px;
            white-space: nowrap;
        }

        .oxpy-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxpy-mark {
            width: 34px;
            height: 34px;
            flex: 0 0 auto;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }

        .oxpy-name { font-weight: 700; color: var(--oxpy-ink); line-height: 1.25; }
        .oxpy-meta { display: block; font-size: 12px; color: var(--oxpy-muted); }
        .oxpy-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxpy-when i { color: #8aa0ba; margin-right: 4px; }
        .oxpy-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxpy-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxpy-net { font-weight: 800; color: var(--oxpy-brand); font-size: 14px; white-space: nowrap; }

        .oxpy-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 12%, white);
        }

        .oxpy-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxpy-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxpy-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxpy-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxpy-icon-btn:hover { color: #fff; background: var(--oxpy-water); border-color: var(--oxpy-water); }
        .oxpy-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxpy-pay-btn {
            height: 32px;
            padding: 0 12px;
            border-radius: 10px;
            border: 0;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #0f9d63, #34c98a);
            box-shadow: 0 8px 14px -10px rgba(15, 157, 99, .9);
        }

        .oxpy-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxpy-cards { display: none; padding: 10px; gap: 10px; }
        .oxpy-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxpy-border); }

        .oxpy-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxpy-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxpy-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxpy-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxpy-muted); }
        .oxpy-card-grid b { font-size: 13px; color: var(--oxpy-ink); }

        .oxpy-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxpy-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxpyShimmer 1.2s linear infinite;
        }

        @keyframes oxpyShimmer { to { background-position: -200% 0; } }

        .oxpy-empty { text-align: center; padding: 40px 16px; color: var(--oxpy-muted); }

        .oxpy-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxpy-brand);
            background: #fff0f5;
        }

        .oxpy-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxpy-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxpy-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxpy-border);
        }

        .oxpy-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxpy-muted);
            flex-wrap: wrap;
        }

        .oxpy-foot-info b { color: var(--oxpy-ink); }

        .oxpy-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxpy-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxpy-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxpy-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxpy-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxpy-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxpy-brand), var(--oxpy-brand-2));
        }

        /* ---------- modals ---------- */
        .oxpym .modal-dialog { max-width: 720px; }
        .oxpym.oxpym-sm .modal-dialog { max-width: 520px; }
        .oxpym.oxpym-bulk .modal-dialog { max-width: 1100px; }

/* Bulk payroll employee table */
.oxpym-bulk-table {
    max-height: 340px;
    overflow: auto;
    border: 1px solid #e5eaf2;
    border-radius: 12px;
    background: #fff;
}

.oxpym-bulk-table table {
    width: 100%;
    min-width: 920px;
    table-layout: fixed;
    margin: 0;
    border-collapse: separate;
    border-spacing: 0;
}

/* Table header */
.oxpym-bulk-table thead th {
    position: sticky;
    top: 0;
    z-index: 2;
    padding: 12px 8px;
    background: #f5f7fb;
    color: #64748b;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: .45px;
    text-transform: uppercase;
    border-bottom: 1px solid #e5eaf2;
    white-space: nowrap;
}

/* Table cells */
.oxpym-bulk-table tbody td {
    padding: 10px 8px;
    height: 54px;
    vertical-align: middle;
    font-size: 12.5px;
    color: #34465f;
    border-bottom: 1px solid #edf0f5;
    white-space: nowrap;
}

.oxpym-bulk-table tbody tr:last-child td {
    border-bottom: 0;
}

.oxpym-bulk-table tbody tr:hover {
    background: #f8faff;
}

/* Column widths */
.oxpym-bulk-table th:nth-child(1),
.oxpym-bulk-table td:nth-child(1) {
    width: 42px;
    text-align: center;
}

.oxpym-bulk-table th:nth-child(2),
.oxpym-bulk-table td:nth-child(2) {
    width: 165px;
}

.oxpym-bulk-table th:nth-child(3),
.oxpym-bulk-table td:nth-child(3),
.oxpym-bulk-table th:nth-child(4),
.oxpym-bulk-table td:nth-child(4) {
    width: 105px;
}

.oxpym-bulk-table th:nth-child(5),
.oxpym-bulk-table td:nth-child(5) {
    width: 120px;
}

.oxpym-bulk-table th:nth-child(6),
.oxpym-bulk-table td:nth-child(6) {
    width: 125px;
}

.oxpym-bulk-table th:nth-child(7),
.oxpym-bulk-table td:nth-child(7),
.oxpym-bulk-table th:nth-child(8),
.oxpym-bulk-table td:nth-child(8) {
    width: 125px;
}

/* OT and Deduction inputs */
.oxpym-bulk-table .form-control {
    width: 100%;
    min-width: 0;
    height: 36px;
    padding: 5px 8px;
    border-radius: 8px;
    border: 1px solid #dfe6ef;
    background: #fbfdff;
    font-size: 12.5px;
    text-align: right;
    font-weight: 600;
}

.oxpym-bulk-table .form-control:focus {
    border-color: #c2185b;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(194, 24, 91, .08);
}

/* Employee name */
.oxpym-bulk-table tbody td:nth-child(2) {
    font-weight: 600;
    color: #24364b;
}

/* Amounts */
.oxpym-bulk-table tbody td:nth-child(7) {
    color: #e11d48;
}

.oxpym-bulk-table tbody td:nth-child(8) {
    color: #0f9d63;
    font-weight: 800;
}

        .oxpym-bulk-total { display: flex; justify-content: space-between; align-items: center; padding: 11px 13px; margin-top: 10px; border-radius: 10px; color: #fff; background: linear-gradient(120deg, #ec3328, #9c1fb5); }

        .oxpym .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxpym-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxpym-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxpym-head-ico {
            width: 38px;
            height: 38px;
            flex: 0 0 auto;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .3);
        }

        .oxpym-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxpym-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxpym-close {
            margin-left: auto;
            width: 32px;
            height: 32px;
            flex: 0 0 auto;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .3);
            background: rgba(255, 255, 255, .14);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .oxpym-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxpym-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxpym-sec-title {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 10px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxpym-sec-title i { font-size: 15px; color: #c2185b; }

        .oxpym-field { margin-bottom: 12px; }

        .oxpym-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxpym-field .req { color: #e11d48; }
        .oxpym-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxpym-input { position: relative; }

        .oxpym-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxpym .form-control,
        .oxpym .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxpym .oxpym-input .form-control,
        .oxpym .oxpym-input .form-select { padding-left: 36px; }

        .oxpym textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxpym .form-control:focus,
        .oxpym .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxpym-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxpym-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxpym-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxpym-total b { font-size: 16px; color: #14233a; }
        .oxpym-total.is-minus b { color: #e11d48; }

        .oxpym-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxpym-total.is-net small,
        .oxpym-total.is-net b { color: #fff; }

        .oxpym-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxpym-btn {
            height: 40px;
            padding: 0 18px;
            border-radius: 11px;
            font-size: 13.5px;
            font-weight: 700;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .oxpym-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxpym-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxpym-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxpym-btn-primary:disabled,
        .oxpym-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxpym-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxpym-paycard .oxpy-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxpym-paycard-amt { margin-left: auto; text-align: right; }
        .oxpym-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxpym-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxpym-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxpym-mode {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 10px;
            border-radius: 12px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 12.5px;
            font-weight: 700;
            color: #34465f;
            cursor: pointer;
            margin: 0;
        }

        .oxpym-mode input { display: none; }
        .oxpym-mode i { font-size: 18px; color: #94a6bd; }

        .oxpym-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxpym-mode.active i { color: #0f9d63; }

        .oxpym-payhead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }

        .oxpym-payhead label { margin-bottom: 0; }

        .oxpym-add-pay {
            height: 28px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #ccebd9;
            background: #effbf5;
            color: #0b7a4c;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            cursor: pointer;
        }

        .oxpym-add-pay:hover { background: #dff7ea; }

        .oxpym-payrows {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .oxpym-payrow {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 130px auto;
            gap: 8px;
            align-items: center;
        }

        .oxpym-del-pay {
            width: 36px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #f5d0d8;
            background: #fff5f7;
            color: #e11d48;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .oxpym-del-pay:hover { background: #ffe4ea; }

        .oxpym-paybal {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
            padding: 8px 10px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #e3eaf3;
            background: #f8fafd;
            color: #4a5d78;
        }

        .oxpym-paybal.ok { border-color: #bde7cf; background: #effbf5; color: #0b7a4c; }
        .oxpym-paybal.bad { border-color: #f5c2cd; background: #fff5f7; color: #be123c; }

        /* view modal */
        .oxpym-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxpym-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxpym-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxpym-info b { font-size: 13.5px; color: #14233a; }

        .oxpym-lines { list-style: none; margin: 0; padding: 0; }

        .oxpym-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxpym-lines li:last-child { border-bottom: 0; }
        .oxpym-lines li b { color: #14233a; }
        .oxpym-lines li.plus b { color: #0f9d63; }
        .oxpym-lines li.minus b { color: #e11d48; }
        .oxpym-lines li.sub { font-weight: 700; color: #14233a; }

        .oxpym-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxpym-lines li.net b { color: #fff; font-size: 16px; }

        .oxpym-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxpy-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxpy-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxpy-stat { padding: 10px; gap: 8px; }
            .oxpy-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxpy-stat-txt b { font-size: 15px; }
            .oxpy-table-wrap { display: none; }
            .oxpy-cards { display: grid; }
            .oxpy-actions { margin-top: 10px; justify-content: stretch; }
            .oxpy-actions .oxpy-btn { flex: 1; }
            .oxpy-select { flex: 1 1 120px; }
            .oxpy-period { margin-left: 0; width: 100%; }
            .oxpy-foot { justify-content: center; }
            .oxpym .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxpym .modal-content { border-radius: 0; min-height: 100vh; }
            .oxpym-totals,
            .oxpym-info { grid-template-columns: 1fr 1fr; }
            .oxpym-totals .is-net { grid-column: 1 / -1; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxpy">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Payroll</h4>
                            <p class="oxpy-sub">Create monthly salaries, pay them and keep track of what is still due.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxpy-actions">
                                <button type="button" class="oxpy-btn oxpy-btn-light" @click="openBulkModal()">
                                    <i class="ti ti-users-group"></i>Bulk payroll
                                </button>
                                <button type="button" class="oxpy-btn oxpy-btn-primary" @click="openModal()">
                                    <i class="ti ti-plus"></i>Add payroll
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxpy-stats">
                    <div class="oxpy-stat oxpy-anim" style="--c:#1f8de8">
                        <span class="oxpy-stat-ico"><i class="ti ti-receipt-2"></i></span>
                        <div class="oxpy-stat-txt">
                            <span>Payrolls</span>
                            <b>@{{ Number(summary.total_payrolls || 0).toLocaleString() }}</b>
                            <small>@{{ Number(summary.cancelled_count || 0) }} cancelled · @{{ summaryPeriod }}</small>
                        </div>
                    </div>
                    <div class="oxpy-stat oxpy-anim" style="--c:#f59e0b;animation-delay:60ms">
                        <span class="oxpy-stat-ico"><i class="ti ti-clock-hour-4"></i></span>
                        <div class="oxpy-stat-txt">
                            <span>To be paid</span>
                            <b>@{{ formatCurrency(summary.total_pending) }}</b>
                            <small>@{{ Number(summary.draft_count || 0) }} pending</small>
                        </div>
                    </div>
                    <div class="oxpy-stat oxpy-anim" style="--c:#0f9d63;animation-delay:120ms">
                        <span class="oxpy-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div class="oxpy-stat-txt">
                            <span>Paid</span>
                            <b>@{{ formatCurrency(summary.total_paid) }}</b>
                            <small>@{{ Number(summary.paid_count || 0) }} payrolls</small>
                        </div>
                    </div>
                    <div class="oxpy-stat oxpy-anim" style="--c:#c2185b;animation-delay:180ms">
                        <span class="oxpy-stat-ico"><i class="ti ti-trending-down"></i></span>
                        <div class="oxpy-stat-txt">
                            <span>Deductions</span>
                            <b>@{{ formatCurrency(summary.total_deductions) }}</b>
                            <small>Gross @{{ formatCurrency(summary.total_gross) }}</small>
                        </div>
                    </div>
                </div>

                <div class="oxpy-panel oxpy-anim" style="animation-delay:80ms">
                    <div class="oxpy-toolbar">
                        <div class="oxpy-toolbar-row">
                            <div class="oxpy-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search payroll no or employee">
                            </div>
                            <select class="oxpy-select" v-model="filterMonth" @change="onPeriodChange">
                                <option value="">All months</option>
                                <option v-for="m in months" :key="m.value" :value="m.value">@{{ m.name }}</option>
                            </select>
                            <select class="oxpy-select" v-model="filterYear" @change="onPeriodChange">
                                <option v-for="y in years" :key="y" :value="y">@{{ y }}</option>
                            </select>
                            <button type="button" class="oxpy-btn oxpy-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                        <div class="oxpy-toolbar-row">
                            <div class="oxpy-chips">
                                <button type="button" v-for="chip in statusChips" :key="chip.value"
                                    class="oxpy-chip" :class="{ active: filterStatus === chip.value }"
                                    :style="{ '--c': chip.color }" @click="setStatus(chip.value)">
                                    <span class="dot"></span>@{{ chip.label }}
                                </button>
                            </div>
                            <span class="oxpy-period">Period: <b>@{{ listPeriod }}</b></span>
                        </div>
                    </div>

                    <div class="oxpy-table-wrap">
                        <table class="oxpy-table">
                            <thead>
                                <tr>
                                    <th>Payroll</th>
                                    <th>Employee</th>
                                    <th>Period</th>
                                    <th class="text-end">Basic</th>
                                    <th class="text-end">Deductions</th>
                                    <th class="text-end">Net salary</th>
                                    <th>Status</th>
                                    <th>Paid on</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 6" :key="'sk' + n">
                                        <td><div class="oxpy-skel" style="width:80px"></div></td>
                                        <td><div class="oxpy-skel" style="width:70%"></div></td>
                                        <td><div class="oxpy-skel" style="width:80px"></div></td>
                                        <td><div class="oxpy-skel ms-auto" style="width:60px"></div></td>
                                        <td><div class="oxpy-skel ms-auto" style="width:50px"></div></td>
                                        <td><div class="oxpy-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxpy-skel" style="width:60px"></div></td>
                                        <td><div class="oxpy-skel" style="width:70px"></div></td>
                                        <td><div class="oxpy-skel ms-auto" style="width:70px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!payrolls.length">
                                    <td colspan="9">
                                        <div class="oxpy-empty">
                                            <div class="oxpy-empty-ico"><i class="ti ti-receipt-off"></i></div>
                                            <h6>No payroll records found</h6>
                                            <p class="mb-0">Try another period or status, or add a payroll.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="payroll in payrolls" :key="payroll.id"
                                    :class="{ 'is-cancelled': payroll.status === 'cancelled' }">
                                    <td><span class="oxpy-no">@{{ payroll.payroll_no }}</span></td>
                                    <td>
                                        <div class="oxpy-person">
                                            <span class="oxpy-mark" :style="{ '--c': avatarColor(staffName(payroll)) }">
                                                @{{ initials(staffName(payroll)) }}
                                            </span>
                                            <div>
                                                <div class="oxpy-name">@{{ staffName(payroll) }}</div>
                                                <span class="oxpy-meta" v-if="payroll.working_days">@{{ payroll.working_days }} working days</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxpy-when"><i class="ti ti-calendar-month"></i>@{{ shortPeriod(payroll) }}</span>
                                        <span class="oxpy-meta" v-if="payroll.schedule_date">Schedule @{{ formatDate(payroll.schedule_date) }}</span>
                                    </td>
                                    <td class="text-end"><span class="oxpy-money">@{{ formatCurrency(payroll.basic_salary) }}</span></td>
                                    <td class="text-end">
                                        <span class="oxpy-minus" v-if="Number(payroll.deductions) > 0">-@{{ formatCurrency(payroll.deductions) }}</span>
                                        <span class="oxpy-meta" v-else>—</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="oxpy-net">@{{ formatCurrency(payroll.net_salary) }}</span>
                                        <span class="oxpy-meta" v-if="Number(payroll.paid_amount) > 0 && Number(payroll.remaining_amount) > 0">
                                            Paid @{{ formatCurrency(payroll.paid_amount) }} · Due @{{ formatCurrency(payroll.remaining_amount) }}
                                        </span>
                                    </td>
                                    <td><span class="oxpy-pill" :style="{ '--c': statusMeta(payroll.status).color }">@{{ statusMeta(payroll.status).label }}</span></td>
                                    <td>
                                        <span class="oxpy-when" v-if="payroll.payment_date"><i class="ti ti-calendar"></i>@{{ formatDate(payroll.payment_date) }}</span>
                                        <span class="oxpy-meta" v-else>—</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="oxpy-row-actions">
                                            <button type="button" v-if="canPay(payroll)" class="oxpy-pay-btn" @click="openPayModal(payroll)">
                                                <i class="ti ti-wallet"></i>Pay
                                            </button>
                                            <button type="button" class="oxpy-icon-btn" title="View" @click="viewPayroll(payroll)">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            <button type="button" v-if="canCancel(payroll)" class="oxpy-icon-btn danger" title="Cancel payroll"
                                                @click="cancelPayroll(payroll)">
                                                <i class="ti ti-ban"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxpy-cards" v-if="!loading">
                        <div class="oxpy-empty" v-if="!payrolls.length">
                            <div class="oxpy-empty-ico"><i class="ti ti-receipt-off"></i></div>
                            <h6>No payroll records found</h6>
                        </div>
                        <div class="oxpy-card" v-else v-for="payroll in payrolls" :key="'c' + payroll.id">
                            <div class="oxpy-card-top">
                                <div class="oxpy-person">
                                    <span class="oxpy-mark" :style="{ '--c': avatarColor(staffName(payroll)) }">
                                        @{{ initials(staffName(payroll)) }}
                                    </span>
                                    <div>
                                        <div class="oxpy-name">@{{ staffName(payroll) }}</div>
                                        <span class="oxpy-meta">@{{ payroll.payroll_no }} · @{{ shortPeriod(payroll) }}</span>
                                    </div>
                                </div>
                                <span class="oxpy-pill" :style="{ '--c': statusMeta(payroll.status).color }">@{{ statusMeta(payroll.status).label }}</span>
                            </div>
                            <div class="oxpy-card-grid">
                                <div><small>Basic</small><b>@{{ formatCurrency(payroll.basic_salary) }}</b></div>
                                <div><small>Deduct</small><b>@{{ formatCurrency(payroll.deductions) }}</b></div>
                                <div>
                                    <small>Net</small>
                                    <b class="oxpy-net">@{{ formatCurrency(payroll.net_salary) }}</b>
                                    <span class="oxpy-meta" v-if="Number(payroll.paid_amount) > 0 && Number(payroll.remaining_amount) > 0">
                                        Due @{{ formatCurrency(payroll.remaining_amount) }}
                                    </span>
                                </div>
                            </div>
                            <div class="oxpy-card-foot">
                                <span class="oxpy-meta">@{{ payroll.payment_date ? 'Paid ' + formatDate(payroll.payment_date) : 'Not paid yet' }}</span>
                                <div class="oxpy-row-actions">
                                    <button type="button" v-if="canPay(payroll)" class="oxpy-pay-btn" @click="openPayModal(payroll)">
                                        <i class="ti ti-wallet"></i>Pay
                                    </button>
                                    <button type="button" class="oxpy-icon-btn" @click="viewPayroll(payroll)"><i class="ti ti-eye"></i></button>
                                    <button type="button" v-if="canCancel(payroll)" class="oxpy-icon-btn danger" @click="cancelPayroll(payroll)">
                                        <i class="ti ti-ban"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="oxpy-foot" v-if="pagination.total">
                        <div class="oxpy-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="loadPayrolls(1)">
                                <option :value="10">10 / page</option>
                                <option :value="15">15 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                            </select>
                        </div>
                        <ul class="oxpy-pager">
                            <li v-if="pagination.current_page > 1">
                                <a href="#" @click.prevent="changePage(pagination.current_page - 1)">«</a>
                            </li>
                            <li v-for="page in pagesNumber" :key="page" :class="{ active: page === pagination.current_page }">
                                <a href="#" @click.prevent="changePage(page)">@{{ page }}</a>
                            </li>
                            <li v-if="pagination.current_page < pagination.last_page">
                                <a href="#" @click.prevent="changePage(pagination.current_page + 1)">»</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add payroll -->
        <div class="modal fade oxpym" id="payrollModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxpym-head">
                        <span class="oxpym-head-ico"><i class="ti ti-file-invoice"></i></span>
                        <div>
                            <h5>Add payroll</h5>
                            <p>Creates the salary for one employee and posts it as payable.</p>
                        </div>
                        <button type="button" class="oxpym-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="savePayroll">
                        <div class="oxpym-body">
                            <div class="oxpym-sec">
                                <div class="oxpym-sec-title"><i class="ti ti-user"></i>Employee & period</div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="oxpym-field">
                                            <label>Employee <span class="req">*</span></label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-user"></i>
                                                <select class="form-select" v-model="user_id" @change="onEmployeeChange" required>
                                                    <option value="">Select employee</option>
                                                    <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                                                        @{{ emp.name }}@{{ emp.email ? ' · ' + emp.email : '' }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="oxpym-field">
                                            <label>Month <span class="req">*</span></label>
                                            <select class="form-select" v-model="month" required>
                                                <option v-for="m in months" :key="m.value" :value="m.value">@{{ m.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="oxpym-field">
                                            <label>Year <span class="req">*</span></label>
                                            <select class="form-select" v-model="year" required>
                                                <option v-for="y in years" :key="y" :value="y">@{{ y }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-6">
                                        <div class="oxpym-field">
                                            <label>Voucher date <span class="req">*</span></label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-calendar-event"></i>
                                                <input type="date" class="form-control" v-model="voucher_date" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-6">
                                        <div class="oxpym-field">
                                            <label>Schedule date <span class="req">*</span></label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-calendar-time"></i>
                                                <input type="date" class="form-control" v-model="schedule_date" required>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-12" v-if="payrollWindowInfo">
                                        <div class="oxpym-paybal" :class="payrollWindowInfo.allowed ? 'ok' : 'bad'">
                                            <span>Allowed window: @{{ payrollWindowInfo.label }}</span>
                                            <span>@{{ payrollWindowInfo.allowed ? 'Open now' : 'Closed for today' }}</span>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>

                            <div class="oxpym-sec">
                                <div class="oxpym-sec-title"><i class="ti ti-coins"></i>Earnings & deductions</div>
                                <div class="row">
                                    <div class="col-6 col-md-4">
                                        <div class="oxpym-field">
                                            <label>Basic salary <span class="req">*</span></label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-cash"></i>
                                                <input type="number" step="0.01" min="0" class="form-control" v-model="basic_salary" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="oxpym-field">
                                            <label>Allowances</label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-plus"></i>
                                                <input type="number" step="0.01" min="0" class="form-control" v-model="allowances" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="oxpym-field">
                                            <label>Overtime</label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-clock"></i>
                                                <input type="number" step="0.01" min="0" class="form-control" v-model="overtime" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    {{-- <div class="col-6 col-md-4">
                                        <div class="oxpym-field">
                                            <label>Commission</label>
                                            <input type="number" step="0.01" class="form-control" v-model="bonus">
                                        </div>
                                    </div> --}}
                                    <div class="col-6 col-md-4">
                                        <div class="oxpym-field">
                                            <label>Deductions</label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-minus"></i>
                                                <input type="number" step="0.01" min="0" class="form-control" v-model="deductions" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="oxpym-field">
                                            <label>Advance salary</label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-wallet"></i>
                                                <input type="number" step="0.01" min="0" class="form-control"
                                                    :value="advanceDeduction.toFixed(2)" readonly>
                                            </div>
                                            <small v-if="advance_balance > 0">Outstanding in employee advance account: @{{ formatCurrency(advance_balance) }}</small>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="oxpym-field">
                                            <label>Working days</label>
                                            <div class="oxpym-input">
                                                <i class="ti ti-calendar-stats"></i>
                                                <input type="number" min="0" max="31" class="form-control" v-model="working_days">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="oxpym-field">
                                            <label>Notes</label>
                                            <textarea class="form-control" v-model="notes" rows="2" placeholder="Optional note"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="oxpym-totals">
                                <div class="oxpym-total"><small>Gross</small><b>@{{ formatCurrency(grossSalary) }}</b></div>
                                <div class="oxpym-total is-minus"><small>Deductions</small><b>-@{{ formatCurrency(deductions) }}</b></div>
                                <div class="oxpym-total is-minus"><small>Advance salary</small><b>-@{{ formatCurrency(advanceDeduction) }}</b></div>
                                <div class="oxpym-total is-net"><small>Net salary</small><b>@{{ formatCurrency(netSalary) }}</b></div>
                            </div>
                        </div>
                        <div class="oxpym-foot">
                            <button type="button" class="oxpym-btn oxpym-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxpym-btn oxpym-btn-primary" :disabled="saving">
                                <i class="ti ti-check"></i>@{{ saving ? 'Saving…' : 'Save payroll' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Pay -->
        <div class="modal fade oxpym oxpym-sm" id="payModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxpym-head is-pay">
                        <span class="oxpym-head-ico"><i class="ti ti-wallet"></i></span>
                        <div>
                            <h5>Pay salary</h5>
                            <p>Record a full or partial salary payment after payroll deductions.</p>
                        </div>
                        <button type="button" class="oxpym-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="processPayment">
                        <div class="oxpym-body">
                            <div class="oxpym-paycard" v-if="payTarget">
                                <span class="oxpy-mark" :style="{ '--c': avatarColor(staffName(payTarget)) }">
                                    @{{ initials(staffName(payTarget)) }}
                                </span>
                                <div>
                                    <div class="oxpy-name">@{{ staffName(payTarget) }}</div>
                                    <span class="oxpy-meta">@{{ payTarget.payroll_no }} · @{{ getMonthName(payTarget.month) }} @{{ payTarget.year }}</span>
                                </div>
                                <div class="oxpym-paycard-amt">
                                    <small>Remaining</small>
                                    <b>@{{ formatCurrency(payTargetNet) }}</b>
                                </div>
                            </div>
                            <div class="oxpym-sec">
                                <div class="oxpym-field">
                                    <label>Payment date <span class="req">*</span></label>
                                    <div class="oxpym-input">
                                        <i class="ti ti-calendar"></i>
                                        <input type="date" class="form-control" v-model="payment_date" required>
                                    </div>
                                </div>
                                <div class="oxpym-field">
                                    <div class="oxpym-payhead">
                                        <label>Paid from <span class="req">*</span></label>
                                        <button type="button" class="oxpym-add-pay"
                                            v-if="payments.length < paymentModes.length" @click="addPaymentRow">
                                            <i class="ti ti-plus"></i>Add mode
                                        </button>
                                    </div>
                                    <div class="oxpym-payrows">
                                        <div class="oxpym-payrow" v-for="(row, idx) in payments" :key="'pm' + idx">
                                            <select class="form-select" v-model="row.payment_mode" required>
                                                <option v-for="mode in paymentModes" :key="mode.value" :value="mode.value"
                                                    :disabled="isModeUsedElsewhere(mode.value, idx)">
                                                    @{{ mode.label }}
                                                </option>
                                            </select>
                                            <input type="number" step="0.01" min="0" class="form-control text-end"
                                                v-model="row.amount" placeholder="0.00" required>
                                            <button type="button" class="oxpym-del-pay" v-if="payments.length > 1"
                                                @click="removePaymentRow(idx)" title="Remove">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="oxpym-paybal" :class="isPaymentValid ? 'ok' : 'bad'">
                                        <span>Total: @{{ formatCurrency(paymentTotal) }}</span>
                                        <span v-if="isPaymentBalanced && isPaymentValid">Pays remaining salary</span>
                                        <span v-else-if="isPaymentValid">Outstanding after payment: @{{ formatCurrency(payTargetNet - paymentTotal) }}</span>
                                        <span v-else-if="paymentTotal <= 0">Enter an amount greater than zero</span>
                                        <span v-else>Exceeds remaining balance by @{{ formatCurrency(paymentTotal - payTargetNet) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxpym-foot">
                            <button type="button" class="oxpym-btn oxpym-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxpym-btn oxpym-btn-success" :disabled="paying">
                                <i class="ti ti-wallet"></i>@{{ paying ? 'Paying…' : 'Pay now' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Bulk generate -->
        <div class="modal fade oxpym oxpym-bulk" id="bulkModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxpym-head">
                        <span class="oxpym-head-ico"><i class="ti ti-users-group"></i></span>
                        <div>
                            <h5>Bulk payroll</h5>
                            <p>Review employee amounts before creating payroll for the period.</p>
                        </div>
                        <button type="button" class="oxpym-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="generateBulkPayroll">
                        <div class="oxpym-body">
                            <div class="oxpym-sec">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="oxpym-field">
                                            <label>Month <span class="req">*</span></label>
                                            <select class="form-select" v-model="bulk_month" required>
                                                <option v-for="m in months" :key="m.value" :value="m.value">@{{ m.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxpym-field">
                                            <label>Year <span class="req">*</span></label>
                                            <select class="form-select" v-model="bulk_year" required>
                                                <option v-for="y in years" :key="y" :value="y">@{{ y }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxpym-field">
                                            <label>Voucher date <span class="req">*</span></label>
                                            <input type="date" class="form-control" v-model="bulk_voucher_date" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxpym-field">
                                            <label>Schedule date <span class="req">*</span></label>
                                            <input type="date" class="form-control" v-model="bulk_schedule_date" required>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxpym-field">
                                            <label>Working days</label>
                                            <input type="number" min="0" max="31" class="form-control" v-model="bulk_working_days">
                                        </div>
                                    </div>
                                    <div class="col-6 d-flex align-items-end">
                                        <button type="button" class="oxpym-btn oxpym-btn-light mb-3" @click="loadBulkPreview" :disabled="bulkPreviewLoading">
                                            @{{ bulkPreviewLoading ? 'Loading…' : 'Load employees' }}
                                        </button>
                                    </div>
                                    {{-- <div class="col-12" v-if="bulkWindowInfo">
                                        <div class="oxpym-paybal" :class="bulkWindowInfo.allowed ? 'ok' : 'bad'">
                                            <span>Allowed window: @{{ bulkWindowInfo.label }}</span>
                                            <span>@{{ bulkWindowInfo.allowed ? 'Open now' : 'Closed for today' }}</span>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                            <div class="oxpym-sec" v-if="bulkItems.length || bulkPreviewLoading">
                                <div class="oxpym-sec-title"><i class="ti ti-users"></i>Employees with salary</div>
                                <div v-if="bulkPreviewLoading" class="text-center py-3 text-muted">Loading employees…</div>
                                <template v-else>
                                    <div class="oxpym-bulk-table">
                                        <table class="table table-sm oxpym-bulk-grid">
                                            <thead><tr><th>#</th><th>Employee</th><th class="text-end">Basic</th><th class="text-end">Allowance</th><th>OT</th><th>Deduction</th><th class="text-end">Advance</th><th class="text-end">Payable</th></tr></thead>
                                            <tbody>
                                                <tr v-for="(item, index) in bulkItems" :key="item.employee_id">
                                                    <td>@{{ index + 1 }}</td><td>@{{ item.employee_name }}</td><td class="text-end">@{{ formatCurrency(item.basic_salary) }}</td><td class="text-end">@{{ formatCurrency(item.allowances) }}</td>
                                                    <td><input type="number" min="0" step="0.01" class="form-control" v-model.number="item.overtime"></td>
                                                    <td><input type="number" min="0" step="0.01" class="form-control" v-model.number="item.regular_deductions"></td>
                                                    <td class="text-end">-@{{ formatCurrency(bulkAdvance(item)) }}</td><td class="text-end fw-bold">@{{ formatCurrency(bulkPayable(item)) }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="oxpym-bulk-total"><span>Employees: <b>@{{ bulkItems.length }}</b></span><span>Total payable <b>@{{ formatCurrency(bulkPayableTotal) }}</b></span></div>
                                </template>
                            </div>
                        </div>
                        <div class="oxpym-foot">
                            <button type="button" class="oxpym-btn oxpym-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxpym-btn oxpym-btn-primary" :disabled="generating">
                                @{{ generating ? 'Generating…' : 'Generate' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- View -->
        <div class="modal fade oxpym" id="viewModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedPayroll">
                    <div class="oxpym-head">
                        <span class="oxpym-head-ico"><i class="ti ti-receipt-2"></i></span>
                        <div>
                            <h5>@{{ staffName(selectedPayroll) }}</h5>
                            <p>@{{ selectedPayroll.payroll_no }} · @{{ getMonthName(selectedPayroll.month) }} @{{ selectedPayroll.year }}</p>
                        </div>
                        <button type="button" class="oxpym-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxpym-body">
                        <div class="oxpym-info">
                            <div>
                                <small>Status</small>
                                <span class="oxpy-pill" :style="{ '--c': statusMeta(selectedPayroll.status).color }">@{{ statusMeta(selectedPayroll.status).label }}</span>
                            </div>
                            <div><small>Voucher date</small><b>@{{ selectedPayroll.voucher_date ? formatDate(selectedPayroll.voucher_date) : '—' }}</b></div>
                            <div><small>Schedule date</small><b>@{{ selectedPayroll.schedule_date ? formatDate(selectedPayroll.schedule_date) : '—' }}</b></div>
                            <div><small>Paid on</small><b>@{{ selectedPayroll.payment_date ? formatDate(selectedPayroll.payment_date) : '—' }}</b></div>
                            <div><small>Paid from</small><b>@{{ modeLabel(selectedPayroll.payment_mode) }}</b></div>
                            <div><small>Working days</small><b>@{{ selectedPayroll.working_days || 0 }}</b></div>
                            <div><small>Present days</small><b>@{{ selectedPayroll.present_days || 0 }}</b></div>
                            <div><small>Leave days</small><b>@{{ selectedPayroll.leave_days || 0 }}</b></div>
                        </div>

                        <div class="oxpym-sec">
                            <div class="oxpym-sec-title"><i class="ti ti-coins"></i>Salary breakdown</div>
                            <ul class="oxpym-lines">
                                <li><span>Basic salary</span><b>@{{ formatCurrency(selectedPayroll.basic_salary) }}</b></li>
                                <li class="plus"><span>Allowances</span><b>+@{{ formatCurrency(selectedPayroll.allowances) }}</b></li>
                                <li class="plus"><span>Overtime</span><b>+@{{ formatCurrency(selectedPayroll.overtime) }}</b></li>
                                <li class="plus" v-if="Number(selectedPayroll.bonus) > 0"><span>Bonus</span><b>+@{{ formatCurrency(selectedPayroll.bonus) }}</b></li>
                                <li class="sub"><span>Gross salary</span><b>@{{ formatCurrency(selectedPayroll.gross_salary) }}</b></li>
                                <li class="minus"><span>Deductions</span><b>-@{{ formatCurrency(selectedPayroll.deductions) }}</b></li>
                                <li class="net"><span>Net salary</span><b>@{{ formatCurrency(selectedPayroll.net_salary) }}</b></li>
                                <li v-if="Number(selectedPayroll.paid_amount) > 0"><span>Paid so far</span><b>@{{ formatCurrency(selectedPayroll.paid_amount) }}</b></li>
                                <li class="minus" v-if="Number(selectedPayroll.paid_amount) > 0 && Number(selectedPayroll.remaining_amount) > 0"><span>Remaining due</span><b>@{{ formatCurrency(selectedPayroll.remaining_amount) }}</b></li>
                            </ul>
                        </div>

                        <div class="oxpym-sec" v-if="selectedPayroll.journal_entry_id || selectedPayroll.notes">
                            <div class="oxpym-sec-title"><i class="ti ti-notes"></i>More</div>
                            <p class="oxpym-note" v-if="selectedPayroll.journal_entry_id">
                                Journal entry: <span class="oxpy-no">JE-@{{ selectedPayroll.journal_entry_id }}</span>
                            </p>
                            <p class="oxpym-note" v-if="selectedPayroll.notes">@{{ selectedPayroll.notes }}</p>
                        </div>
                    </div>
                    <div class="oxpym-foot">
                        <button type="button" class="oxpym-btn oxpym-btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" v-if="canPay(selectedPayroll)" class="oxpym-btn oxpym-btn-success"
                            @click="payFromView">
                            <i class="ti ti-wallet"></i>Pay now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var app = new Vue({
            el: '#app',
            data: {
                payrolls: [],
                employees: [],
                loading: true,
                saving: false,
                paying: false,
                generating: false,
                search: '',
                searchTimer: null,
                filterMonth: '',
                filterYear: new Date().getFullYear(),
                filterStatus: '',
                base_url: "{{ url('/') }}",
                pagination: {
                    total: 0,
                    per_page: 15,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 0
                },
                offset: 4,
                summary: {},
                months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September',
                    'October', 'November', 'December'
                ].map(function(name, i) {
                    return { value: i + 1, name: name };
                }),
                years: [],
                statusChips: [
                    { value: '', label: 'All', color: '#c2185b' },
                    { value: 'draft', label: 'Pending', color: '#f59e0b' },
                    { value: 'partial', label: 'Partial', color: '#6a2fc9' },
                    { value: 'paid', label: 'Paid', color: '#0f9d63' },
                    { value: 'cancelled', label: 'Cancelled', color: '#e11d48' }
                ],
                paymentModes: [
                    { value: @json(config('constants.CASH')), label: 'Cash', icon: 'cash' },
                    { value: @json(config('constants.BANK_TRANSFER_ALRAJHI')), label: 'Transfer Alrajhi', icon: 'building-bank' },
                    { value: @json(config('constants.BANK_TRANSFER_SAB')), label: 'Transfer SAB', icon: 'building-bank' },
                    { value: @json(config('constants.POS_ALRAJHIS')), label: 'POS Alrajhi', icon: 'credit-card' },
                    { value: @json(config('constants.POS_SAB')), label: 'POS SAB', icon: 'credit-card' }
                ],

                // add payroll form
                month: new Date().getMonth() + 1,
                year: new Date().getFullYear(),
                voucher_date: '',
                schedule_date: '',
                user_id: '',
                basic_salary: 0,
                allowances: 0,
                overtime: 0,
                bonus: 0,
                deductions: 0,
                advance_balance: 0,
                advanceBalanceLoading: false,
                advanceBalanceError: false,
                advanceBalanceRequestId: 0,
                working_days: 30,
                notes: '',

                // pay form
                payTarget: null,
                payment_date: '',
                payment_mode: @json(config('constants.CASH')),
                payments: [],

                // bulk form
                bulk_month: new Date().getMonth() + 1,
                bulk_year: new Date().getFullYear(),
                bulk_voucher_date: '',
                bulk_schedule_date: '',
                bulk_working_days: 30,
                bulkItems: [],
                bulkPreviewLoading: false,

                selectedPayroll: null
            },

            computed: {
                grossSalary: function() {
                    return (Number(this.basic_salary) || 0) + (Number(this.allowances) || 0) +
                        (Number(this.overtime) || 0) + (Number(this.bonus) || 0);
                },
                netSalary: function() {
                    return Math.max(0, this.grossSalary - (Number(this.deductions) || 0) - this.advanceDeduction);
                },
                advanceDeduction: function() {
                    var salaryAfterDeductions = Math.max(0, this.grossSalary - (Number(this.deductions) || 0));
                    return Math.min(Number(this.advance_balance) || 0, salaryAfterDeductions);
                },
                payTargetNet: function() {
                    if (!this.payTarget) return 0;
                    return Number(this.payTarget.remaining_amount !== undefined
                        ? this.payTarget.remaining_amount
                        : this.payTarget.net_salary) || 0;
                },
                paymentTotal: function() {
                    var total = (this.payments || []).reduce(function(sum, row) {
                        return sum + (Number(row.amount) || 0);
                    }, 0);
                    return Number(total.toFixed(2));
                },
                isPaymentBalanced: function() {
                    return Math.abs(this.paymentTotal - this.payTargetNet) <= 0.01;
                },
                isPaymentValid: function() {
                    return this.paymentTotal > 0 && this.paymentTotal <= this.payTargetNet;
                },
                payrollWindowInfo: function() {
                    return this.getGenerationWindowInfo(this.month, this.year);
                },
                bulkWindowInfo: function() {
                    return this.getGenerationWindowInfo(this.bulk_month, this.bulk_year);
                },
                bulkPayableTotal: function() {
                    return this.bulkItems.reduce(function(total, item) { return total + this.bulkPayable(item); }.bind(this), 0);
                },
                hasFilters: function() {
                    return this.search !== '' || this.filterMonth !== '' || this.filterStatus !== '' ||
                        this.filterYear != new Date().getFullYear();
                },
                listPeriod: function() {
                    return this.filterMonth ? this.getMonthName(this.filterMonth) + ' ' + this.filterYear :
                        'All of ' + this.filterYear;
                },
                summaryPeriod: function() {
                    return this.filterMonth ? this.getMonthName(this.filterMonth).substring(0, 3) + ' ' + this.filterYear :
                        String(this.filterYear);
                },
                pagesNumber: function() {
                    if (!this.pagination.to) return [];
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) from = 1;
                    var to = from + (this.offset * 2);
                    if (to >= this.pagination.last_page) to = this.pagination.last_page;
                    var pages = [];
                    while (from <= to) {
                        pages.push(from);
                        from++;
                    }
                    return pages;
                }
            },

            methods: {
                toast: function(type, message) {
                    if (window.Vue && Vue.$toast && Vue.$toast[type]) {
                        Vue.$toast[type](message, type === 'success' ? 'Success' : 'Error');
                    } else {
                        alert(message);
                    }
                },
                errorMessage: function(error, fallback) {
                    if (error && error.response && error.response.data) {
                        var data = error.response.data;
                        if (data.errors) {
                            var first = Object.values(data.errors)[0];
                            if (first && first.length) return first[0];
                        }
                        if (data.message) return data.message;
                    }
                    return fallback;
                },
                isOk: function(response) {
                    return response && response.data &&
                        (response.data.status === 'Success' || response.data.code === 0);
                },
                today: function() {
                    var d = new Date();
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' +
                        String(d.getDate()).padStart(2, '0');
                },
                defaultGenerationPeriod: function() {
                    var now = new Date();
                    var m = now.getMonth() + 1;
                    var y = now.getFullYear();
                    if (now.getDate() <= 5) {
                        m -= 1;
                        if (m < 1) {
                            m = 12;
                            y -= 1;
                        }
                    }
                    return { month: m, year: y };
                },
                getGenerationWindowInfo: function(month, year) {
                    if (!month || !year) return null;
                    var m = Number(month);
                    var y = Number(year);
                    var start = new Date(y, m, 0);
                    var nextMonth = m === 12 ? 1 : m + 1;
                    var nextYear = m === 12 ? y + 1 : y;
                    var end = new Date(nextYear, nextMonth - 1, 5);
                    var now = new Date();
                    var todayOnly = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                    var fmt = function(d) {
                        return d.toLocaleDateString('en-US', { month: 'short', day: '2-digit', year: 'numeric' });
                    };
                    return {
                        allowed: todayOnly >= start && todayOnly <= end,
                        label: fmt(start) + ' – ' + fmt(end)
                    };
                },
                generateYears: function() {
                    var current = new Date().getFullYear();
                    for (var i = current - 2; i <= current + 1; i++) this.years.push(i);
                },
                formatCurrency: function(amount) {
                    return new Intl.NumberFormat('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(Number(amount) || 0);
                },
                formatDate: function(date) {
                    if (!date) return '—';
                    var text = String(date);
                    if (/^\d{4}-\d{2}-\d{2}/.test(text)) return text.substring(0, 10);
                    var parsed = new Date(text);
                    return isNaN(parsed.getTime()) ? text : parsed.toLocaleDateString('en-IN');
                },
                getMonthName: function(month) {
                    var found = this.months.find(function(m) {
                        return m.value == month;
                    });
                    return found ? found.name : '';
                },
                shortPeriod: function(payroll) {
                    return this.getMonthName(payroll.month).substring(0, 3) + ' ' + payroll.year;
                },
                staffName: function(row) {
                    if (!row) return '';
                    if (row.staff_name) return row.staff_name;
                    if (row.employee && row.employee.name) return row.employee.name;
                    if (row.user && row.user.name) return row.user.name;
                    return 'Unknown';
                },
                initials: function(name) {
                    if (!name) return '?';
                    return String(name).trim().split(/\s+/).slice(0, 2).map(function(word) {
                        return word.charAt(0);
                    }).join('').toUpperCase();
                },
                avatarColor: function(name) {
                    var colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    var hash = 0;
                    String(name || '').split('').forEach(function(ch) {
                        hash = (hash + ch.charCodeAt(0)) % 997;
                    });
                    return colors[hash % colors.length];
                },
                statusMeta: function(status) {
                    var map = {
                        draft: { label: 'Pending', color: '#f59e0b' },
                        approved: { label: 'Approved', color: '#1f8de8' },
                        partial: { label: 'Partial', color: '#6a2fc9' },
                        paid: { label: 'Paid', color: '#0f9d63' },
                        cancelled: { label: 'Cancelled', color: '#e11d48' }
                    };
                    return map[status] || { label: status || '—', color: '#7a8aa0' };
                },
                modeLabel: function(value) {
                    if (!value) return '—';
                    var self = this;
                    var text = String(value);
                    if (text.indexOf(',') !== -1 || text.indexOf(':') !== -1) {
                        return text.split(',').map(function(part) {
                            var colonIdx = part.indexOf(':');
                            if (colonIdx === -1) return self.modeLabel(part.trim());
                            var rawMode = part.substring(0, colonIdx).trim();
                            var rawAmt = part.substring(colonIdx + 1).trim();
                            return self.modeLabel(rawMode) + ' (' + self.formatCurrency(rawAmt) + ')';
                        }).join(', ');
                    }
                    var found = this.paymentModes.find(function(mode) {
                        return String(mode.value).toLowerCase() === text.toLowerCase();
                    });
                    return found ? found.label : value;
                },
                canPay: function(payroll) {
                    return payroll && (payroll.status === 'draft' || payroll.status === 'partial' || payroll.status === 'approved');
                },
                canCancel: function(payroll) {
                    return payroll && payroll.status !== 'paid' && payroll.status !== 'cancelled';
                },

                loadEmployees: function() {
                    var self = this;
                    axios.get('/api/employees/mainlist', {
                        params: { platform: 'payroll' }
                    }).then(function(response) {
                        self.employees = (response.data.data && response.data.data.employees) || [];
                    }).catch(function() {});
                },
                loadPayrolls: function(page) {
                    if (typeof page === 'number') this.pagination.current_page = page;
                    this.loading = true;
                    var self = this;
                    axios.get('/api/payrolls/list', {
                        params: {
                            search: this.search,
                            month: this.filterMonth,
                            year: this.filterYear,
                            status: this.filterStatus,
                            page: this.pagination.current_page || 1,
                            per_page: this.pagination.per_page
                        }
                    }).then(function(response) {
                        var payload = response.data.data || {};
                        self.payrolls = payload.payrolls || [];
                        if (payload.pagination) self.pagination = payload.pagination;
                        self.loading = false;
                    }).catch(function(error) {
                        self.payrolls = [];
                        self.loading = false;
                        self.toast('error', self.errorMessage(error, 'Could not load payrolls'));
                    });
                },
                loadSummary: function() {
                    var self = this;
                    axios.get('/api/payrolls/summary/report', {
                        params: { month: this.filterMonth, year: this.filterYear }
                    }).then(function(response) {
                        if (self.isOk(response)) self.summary = (response.data.data && response.data.data.summary) || {};
                    }).catch(function() {});
                },
                refresh: function() {
                    this.loadPayrolls();
                    this.loadSummary();
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.loadPayrolls(1);
                    }, 350);
                },
                onPeriodChange: function() {
                    this.loadPayrolls(1);
                    this.loadSummary();
                },
                setStatus: function(status) {
                    this.filterStatus = status;
                    this.loadPayrolls(1);
                },
                changePage: function(page) {
                    this.loadPayrolls(page);
                },
                resetFilters: function() {
                    this.search = '';
                    this.filterMonth = '';
                    this.filterYear = new Date().getFullYear();
                    this.filterStatus = '';
                    this.loadPayrolls(1);
                    this.loadSummary();
                },

                onEmployeeChange: async function() {
                    var id = this.user_id;
                    var requestId = ++this.advanceBalanceRequestId;
                    this.advance_balance = 0;
                    this.advanceBalanceError = false;
                    var emp = this.employees.find(function(e) {
                        return e.id == id;
                    });
                    if (emp) {
                        this.basic_salary = emp.basic_salary || 0;
                        this.allowances = emp.allowance || 0;
                    }
                    if (!id) {
                        this.advanceBalanceLoading = false;
                        return;
                    }

                    this.advanceBalanceLoading = true;
                    try {
                        var response = await axios.get('/api/payrolls/employee/' + id + '/advance-balance');
                        if (requestId === this.advanceBalanceRequestId) {
                            this.advance_balance = Number(response.data.data.advance_balance) || 0;
                        }
                    } catch (error) {
                        if (requestId === this.advanceBalanceRequestId) {
                            this.advanceBalanceError = true;
                            this.toast('error', this.errorMessage(error, 'Could not load employee advance balance'));
                        }
                    } finally {
                        if (requestId === this.advanceBalanceRequestId) {
                            this.advanceBalanceLoading = false;
                        }
                    }
                },
                openModal: function() {
                    this.advanceBalanceRequestId++;
                    var period = this.defaultGenerationPeriod();
                    this.user_id = '';
                    this.month = period.month;
                    this.year = period.year;
                    this.voucher_date = this.today();
                    this.schedule_date = this.today();
                    this.basic_salary = 0;
                    this.allowances = 0;
                    this.overtime = 0;
                    this.bonus = 0;
                    this.deductions = 0;
                    this.advance_balance = 0;
                    this.advanceBalanceLoading = false;
                    this.advanceBalanceError = false;
                    this.working_days = 30;
                    this.notes = '';
                    this.saving = false;
                    $('#payrollModal').modal('show');
                },
                savePayroll: async function() {
                    if (!this.user_id || !this.month || !this.year || !this.voucher_date || !this.schedule_date) {
                        this.toast('error', 'Choose an employee, month, year, voucher date and schedule date.');
                        return;
                    }
                    // if (this.payrollWindowInfo && !this.payrollWindowInfo.allowed) {
                    //     this.toast('error', 'Payroll for ' + this.getMonthName(this.month) + ' ' + this.year + ' can only be generated from ' + this.payrollWindowInfo.label + '.');
                    //     return;
                    // }
                    if (this.advanceBalanceLoading) {
                        this.toast('error', 'Wait for the employee advance balance to load.');
                        return;
                    }
                    if (this.advanceBalanceError) {
                        this.toast('error', 'Reload the employee advance balance before saving payroll.');
                        return;
                    }
                    if (this.netSalary < 0) {
                        this.toast('error', 'Deductions cannot be more than the gross salary.');
                        return;
                    }
                    this.saving = true;
                    try {
                        var response = await axios.post('/api/payrolls/store', {
                            user_id: this.user_id,
                            month: this.month,
                            year: this.year,
                            voucher_date: this.voucher_date,
                            schedule_date: this.schedule_date,
                            basic_salary: this.basic_salary || 0,
                            allowance: this.allowances || 0,
                            overtime: this.overtime || 0,
                            bonus: this.bonus || 0,
                            deductions: this.deductions || 0,
                            working_days: this.working_days,
                            notes: this.notes
                        });
                        if (this.isOk(response)) {
                            $('#payrollModal').modal('hide');
                            this.toast('success', response.data.message || 'Payroll created successfully');
                            this.refresh();
                        } else {
                            this.toast('error', response.data.message || 'Could not create payroll');
                        }
                    } catch (error) {
                        this.toast('error', this.errorMessage(error, 'Could not create payroll'));
                    } finally {
                        this.saving = false;
                    }
                },

                openPayModal: function(payroll) {
                    this.payTarget = payroll;
                    this.payment_date = this.today();
                    this.payment_mode = this.paymentModes[0].value;
                    this.payments = [{
                        payment_mode: this.paymentModes[0].value,
                        amount: Number(payroll.remaining_amount !== undefined
                            ? payroll.remaining_amount
                            : payroll.net_salary || 0).toFixed(2)
                    }];
                    this.paying = false;
                    $('#payModal').modal('show');
                },
                isModeUsedElsewhere: function(modeValue, currentIdx) {
                    return (this.payments || []).some(function(row, idx) {
                        return idx !== currentIdx && row.payment_mode === modeValue;
                    });
                },
                addPaymentRow: function() {
                    var self = this;
                    var nextMode = this.paymentModes.find(function(m) {
                        return !(self.payments || []).some(function(row) {
                            return row.payment_mode === m.value;
                        });
                    });
                    if (!nextMode) return;
                    var remaining = Math.max(0, Number((this.payTargetNet - this.paymentTotal).toFixed(2)));
                    this.payments.push({
                        payment_mode: nextMode.value,
                        amount: remaining > 0 ? remaining.toFixed(2) : ''
                    });
                },
                removePaymentRow: function(index) {
                    if (this.payments.length <= 1) return;
                    this.payments.splice(index, 1);
                },
                payFromView: function() {
                    var payroll = this.selectedPayroll;
                    var self = this;
                    $('#viewModal').modal('hide');
                    setTimeout(function() {
                        self.openPayModal(payroll);
                    }, 300);
                },
                processPayment: async function() {
                    if (!this.payTarget) return;
                    if (!this.payment_date) {
                        this.toast('error', 'Choose a payment date.');
                        return;
                    }
                    var validPayments = [];
                    for (var i = 0; i < this.payments.length; i++) {
                        var row = this.payments[i];
                        var amt = Number(row.amount) || 0;
                        if (!row.payment_mode) {
                            this.toast('error', 'Choose a payment mode for every row.');
                            return;
                        }
                        if (this.payTargetNet > 0 && amt <= 0) {
                            this.toast('error', 'Each payment row must have an amount greater than 0.');
                            return;
                        }
                        validPayments.push({
                            payment_mode: row.payment_mode,
                            amount: Number(amt.toFixed(2))
                        });
                    }
                    if (!this.isPaymentValid) {
                        this.toast('error', 'Payment total must be greater than zero and cannot exceed the remaining salary (' + this.formatCurrency(this.payTargetNet) + ').');
                        return;
                    }

                    this.paying = true;
                    try {
                        var response = await axios.post('/api/payrolls/' + this.payTarget.id + '/pay', {
                            employee_id: this.payTarget.employee_id,
                            month: this.payTarget.month,
                            year: this.payTarget.year,
                            net_salary: this.payTarget.net_salary,
                            payment_date: this.payment_date,
                            payments: validPayments
                        });
                        if (this.isOk(response)) {
                            $('#payModal').modal('hide');
                            this.toast('success', response.data.message || 'Payroll paid successfully');
                            this.refresh();
                        } else {
                            this.toast('error', response.data.message || 'Could not pay payroll');
                        }
                    } catch (error) {
                        this.toast('error', this.errorMessage(error, 'Could not pay payroll'));
                    } finally {
                        this.paying = false;
                    }
                },

                openBulkModal: function() {
                    var period = this.defaultGenerationPeriod();
                    this.bulk_month = period.month;
                    this.bulk_year = period.year;
                    this.bulk_voucher_date = this.today();
                    this.bulk_schedule_date = this.today();
                    this.bulk_working_days = 30;
                    this.bulkItems = [];
                    this.generating = false;
                    $('#bulkModal').modal('show');
                    this.loadBulkPreview();
                },
                loadBulkPreview: async function() {
                    if (!this.bulk_month || !this.bulk_year) return;
                    this.bulkPreviewLoading = true;
                    try {
                        var response = await axios.get('/api/payrolls/bulk-preview', { params: { month: this.bulk_month, year: this.bulk_year } });
                        if (this.isOk(response)) this.bulkItems = (response.data.data && response.data.data.items) || [];
                        else this.toast('error', response.data.message || 'Could not load employees');
                    } catch (error) { this.toast('error', this.errorMessage(error, 'Could not load employees')); }
                    finally { this.bulkPreviewLoading = false; }
                },
                bulkGross: function(item) { return (Number(item.basic_salary) || 0) + (Number(item.allowances) || 0) + (Number(item.overtime) || 0); },
                bulkAdvance: function(item) { return Math.min(Number(item.advance_deduction) || 0, Math.max(0, this.bulkGross(item) - (Number(item.regular_deductions) || 0))); },
                bulkPayable: function(item) { return Math.max(0, this.bulkGross(item) - (Number(item.regular_deductions) || 0) - this.bulkAdvance(item)); },
                generateBulkPayroll: async function() {
                    if (!this.bulk_month || !this.bulk_year || !this.bulk_voucher_date || !this.bulk_schedule_date) {
                        this.toast('error', 'Choose month, year, voucher date and schedule date.');
                        return;
                    }
                    if (!this.bulkItems.length) {
                        this.toast('error', 'There are no employees with a basic salary to generate payroll for.');
                        return;
                    }
                    if (this.bulkItems.some(function(item) { return (Number(item.regular_deductions) || 0) > this.bulkGross(item); }.bind(this))) {
                        this.toast('error', 'Deduction cannot be more than gross salary.');
                        return;
                    }
                    // if (this.bulkWindowInfo && !this.bulkWindowInfo.allowed) {
                    //     this.toast('error', 'Payroll for ' + this.getMonthName(this.bulk_month) + ' ' + this.bulk_year + ' can only be generated from ' + this.bulkWindowInfo.label + '.');
                    //     return;
                    // }
                    var formData = new FormData();
                    formData.append('month', this.bulk_month);
                    formData.append('year', this.bulk_year);
                    formData.append('voucher_date', this.bulk_voucher_date);
                    formData.append('schedule_date', this.bulk_schedule_date);
                    formData.append('working_days', this.bulk_working_days);
                    this.bulkItems.forEach(function(item, index) {
                        formData.append('items[' + index + '][employee_id]', item.employee_id);
                        formData.append('items[' + index + '][overtime]', Number(item.overtime) || 0);
                        formData.append('items[' + index + '][deductions]', Number(item.regular_deductions) || 0);
                    });
                    this.generating = true;
                    try {
                        var response = await axios.post('/api/payrolls/generate-bulk', formData);
                        if (this.isOk(response)) {
                            $('#bulkModal').modal('hide');
                            this.toast('success', response.data.message || 'Payroll generated');
                            this.refresh();
                        } else {
                            this.toast('error', response.data.message || 'Could not generate payroll');
                        }
                    } catch (error) {
                        this.toast('error', this.errorMessage(error, 'Could not generate payroll'));
                    } finally {
                        this.generating = false;
                    }
                },

                viewPayroll: function(payroll) {
                    this.selectedPayroll = payroll;
                    this.$nextTick(function() {
                        $('#viewModal').modal('show');
                    });
                },
                confirmCancel: function(payroll) {
                    var text = 'Cancel ' + payroll.payroll_no + ' for ' + this.staffName(payroll) + '?';
                    if (window.Swal && Swal.fire) {
                        return Swal.fire({
                            title: 'Cancel payroll?',
                            text: text,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, cancel it',
                            cancelButtonText: 'Keep it',
                            confirmButtonColor: '#e11d48'
                        }).then(function(result) {
                            return !!(result.isConfirmed || result.value);
                        });
                    }
                    return Promise.resolve(confirm(text));
                },
                cancelPayroll: async function(payroll) {
                    var ok = await this.confirmCancel(payroll);
                    if (!ok) return;
                    try {
                        var response = await axios.post('/api/payrolls/' + payroll.id + '/cancel');
                        if (this.isOk(response)) {
                            this.toast('success', response.data.message || 'Payroll cancelled');
                            this.refresh();
                        } else {
                            this.toast('error', response.data.message || 'Could not cancel payroll');
                        }
                    } catch (error) {
                        this.toast('error', this.errorMessage(error, 'Could not cancel payroll'));
                    }
                },

                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin') $('#user_type').text('Super Admin');
                    var userImage = user.data.user_image;
                    var src = userImage ? this.base_url + '/storage/' + userImage :
                        'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                }
            },

            mounted: function() {
                this.generateYears();
                this.loadEmployees();
                this.loadPayrolls();
                this.loadSummary();
                this.getLoggedUserInfo();
            }
        });
    </script>
@endsection
