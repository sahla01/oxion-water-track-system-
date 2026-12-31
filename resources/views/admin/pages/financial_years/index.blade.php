@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxfy,
        .oxfym {
            --oxfy-brand: #c2185b;
            --oxfy-brand-2: #ff4f8b;
            --oxfy-water: #1f8de8;
            --oxfy-ink: #14233a;
            --oxfy-muted: #7a8aa0;
            --oxfy-border: #e8eef5;
        }

        .oxfy-anim { animation: oxfyUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxfyUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxfy .page-header .oxfy-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxfy-muted);
        }

        .oxfy-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxfy-btn {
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

        .oxfy-btn i { font-size: 16px; }
        .oxfy-btn:hover { transform: translateY(-1px); }

        .oxfy-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxfy-brand), var(--oxfy-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxfy-btn-primary:hover { color: #fff; }

        .oxfy-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxfy-border);
        }

        .oxfy-btn-light:hover { color: var(--oxfy-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxfy-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxfy-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxfy-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxfy-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxfy-stat-ico {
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

        .oxfy-stat-txt { min-width: 0; }

        .oxfy-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxfy-muted);
        }

        .oxfy-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxfy-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxfy-stat-txt small { display: block; font-size: 11.5px; color: var(--oxfy-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxfy-panel {
            background: #fff;
            border: 1px solid var(--oxfy-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxfy-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxfy-border); }

        .oxfy-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxfy-toolbar-row + .oxfy-toolbar-row { margin-top: 10px; }

        .oxfy-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxfy-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxfy-search input,
        .oxfy-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxfy-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxfy-ink);
            outline: none;
        }

        .oxfy-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxfy-select { padding: 0 10px; min-width: 140px; }

        .oxfy-search input:focus,
        .oxfy-select:focus {
            background: #fff;
            border-color: var(--oxfy-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxfy-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxfy-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxfy-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxfy-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxfy-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxfy-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxfy-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxfy-brand));
        }

        .oxfy-chip.active .dot { background: #fff; }

        .oxfy-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxfy-muted);
        }

        .oxfy-period b { color: var(--oxfy-ink); }

        /* ---------- table ---------- */
        .oxfy-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxfy-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxfy-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxfy-muted);
            border-bottom: 1px solid var(--oxfy-border);
            white-space: nowrap;
        }

        .oxfy-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxfy-border);
            vertical-align: middle;
        }

        .oxfy-table tbody tr:hover { background: #f9fbfe; }
        .oxfy-table tbody tr:last-child td { border-bottom: 0; }
        .oxfy-table tbody tr.is-cancelled td { opacity: .6; }

        .oxfy-no {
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

        .oxfy-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxfy-mark {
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

        .oxfy-name { font-weight: 700; color: var(--oxfy-ink); line-height: 1.25; }
        .oxfy-meta { display: block; font-size: 12px; color: var(--oxfy-muted); }
        .oxfy-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxfy-when i { color: #8aa0ba; margin-right: 4px; }
        .oxfy-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxfy-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxfy-net { font-weight: 800; color: var(--oxfy-brand); font-size: 14px; white-space: nowrap; }

        .oxfy-pill {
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

        .oxfy-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxfy-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxfy-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxfy-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxfy-icon-btn:hover { color: #fff; background: var(--oxfy-water); border-color: var(--oxfy-water); }
        .oxfy-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxfy-pay-btn {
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

        .oxfy-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxfy-cards { display: none; padding: 10px; gap: 10px; }
        .oxfy-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxfy-border); }

        .oxfy-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxfy-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxfy-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxfy-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxfy-muted); }
        .oxfy-card-grid b { font-size: 13px; color: var(--oxfy-ink); }

        .oxfy-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxfy-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxfyShimmer 1.2s linear infinite;
        }

        @keyframes oxfyShimmer { to { background-position: -200% 0; } }

        .oxfy-empty { text-align: center; padding: 40px 16px; color: var(--oxfy-muted); }

        .oxfy-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxfy-brand);
            background: #fff0f5;
        }

        .oxfy-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxfy-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxfy-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxfy-border);
        }

        .oxfy-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxfy-muted);
            flex-wrap: wrap;
        }

        .oxfy-foot-info b { color: var(--oxfy-ink); }

        .oxfy-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxfy-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxfy-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxfy-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxfy-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxfy-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxfy-brand), var(--oxfy-brand-2));
        }

        /* ---------- modals ---------- */
        .oxfym .modal-dialog { max-width: 720px; }
        .oxfym.oxfym-sm .modal-dialog { max-width: 520px; }

        .oxfym .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxfym-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxfym-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxfym-head-ico {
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

        .oxfym-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxfym-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxfym-close {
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

        .oxfym-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxfym-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxfym-sec-title {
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

        .oxfym-sec-title i { font-size: 15px; color: #c2185b; }

        .oxfym-field { margin-bottom: 12px; }

        .oxfym-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxfym-field .req { color: #e11d48; }
        .oxfym-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxfym-input { position: relative; }

        .oxfym-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxfym .form-control,
        .oxfym .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxfym .oxfym-input .form-control,
        .oxfym .oxfym-input .form-select { padding-left: 36px; }

        .oxfym textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxfym .form-control:focus,
        .oxfym .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxfym-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxfym-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxfym-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxfym-total b { font-size: 16px; color: #14233a; }
        .oxfym-total.is-minus b { color: #e11d48; }

        .oxfym-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxfym-total.is-net small,
        .oxfym-total.is-net b { color: #fff; }

        .oxfym-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxfym-btn {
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

        .oxfym-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxfym-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxfym-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxfym-btn-primary:disabled,
        .oxfym-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxfym-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxfym-paycard .oxfy-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxfym-paycard-amt { margin-left: auto; text-align: right; }
        .oxfym-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxfym-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxfym-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxfym-mode {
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

        .oxfym-mode input { display: none; }
        .oxfym-mode i { font-size: 18px; color: #94a6bd; }

        .oxfym-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxfym-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxfym-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxfym-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxfym-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxfym-info b { font-size: 13.5px; color: #14233a; }

        .oxfym-lines { list-style: none; margin: 0; padding: 0; }

        .oxfym-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxfym-lines li:last-child { border-bottom: 0; }
        .oxfym-lines li b { color: #14233a; }
        .oxfym-lines li.plus b { color: #0f9d63; }
        .oxfym-lines li.minus b { color: #e11d48; }
        .oxfym-lines li.sub { font-weight: 700; color: #14233a; }

        .oxfym-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxfym-lines li.net b { color: #fff; font-size: 16px; }

        .oxfym-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxfy-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxfy-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxfy-stat { padding: 10px; gap: 8px; }
            .oxfy-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxfy-stat-txt b { font-size: 15px; }
            .oxfy-table-wrap { display: none; }
            .oxfy-cards { display: grid; }
            .oxfy-actions { margin-top: 10px; justify-content: stretch; }
            .oxfy-actions .oxfy-btn { flex: 1; }
            .oxfy-select { flex: 1 1 120px; }
            .oxfy-period { margin-left: 0; width: 100%; }
            .oxfy-foot { justify-content: center; }
            .oxfym .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxfym .modal-content { border-radius: 0; min-height: 100vh; }
            .oxfym-totals,
            .oxfym-info { grid-template-columns: 1fr 1fr; }
            .oxfym-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- financial years extras ---------- */
        .oxfy-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 12px;
            padding: 14px;
        }

        .oxfy-year {
            position: relative;
            overflow: hidden;
            padding: 14px;
            border-radius: 16px;
            border: 1px solid var(--oxfy-border);
            background: #fff;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .oxfy-year::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--c, #c3cdda);
        }

        .oxfy-year:hover { transform: translateY(-2px); box-shadow: 0 16px 30px -24px rgba(20, 35, 58, .55); }

        .oxfy-year.is-current {
            border-color: color-mix(in srgb, var(--c) 35%, white);
            background: linear-gradient(160deg, color-mix(in srgb, var(--c) 6%, white), #fff 55%);
            box-shadow: 0 16px 30px -24px var(--c);
        }

        .oxfy-year.is-closed { background: #fafbfd; }

        .oxfy-year-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxfy-year-name { font-size: 16px; font-weight: 800; color: var(--oxfy-ink); line-height: 1.2; margin-bottom: 4px; }
        .oxfy-year .oxfy-pill i { font-size: 12px; }
        .oxfy-year .oxfy-pill::before { display: none; }

        .oxfy-range {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 12px;
            padding: 9px 11px;
            border-radius: 12px;
            background: #f8fafd;
            border: 1px solid var(--oxfy-border);
        }

        .oxfy-range small { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: var(--oxfy-muted); }
        .oxfy-range b { font-size: 13.5px; color: var(--oxfy-ink); white-space: nowrap; }
        .oxfy-range > i { color: #a0afc2; font-size: 16px; }

        .oxfy-progress { margin-top: 12px; }

        .oxfy-bar { height: 7px; border-radius: 99px; background: #eef2f7; overflow: hidden; }

        .oxfy-bar span {
            display: block;
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
            transition: width .6s ease;
        }

        .oxfy-progress-txt {
            display: flex;
            justify-content: space-between;
            margin-top: 5px;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--oxfy-muted);
        }

        .oxfy-year-foot {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px dashed var(--oxfy-border);
            min-height: 43px;
        }

        .oxfy-year-foot .oxfy-row-actions { margin-left: auto; }

        .oxfy-flag { display: inline-flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 700; }
        .oxfy-flag::before { content: ""; width: 8px; height: 8px; border-radius: 50%; }
        .oxfy-flag.on { color: #0f9d63; }
        .oxfy-flag.on::before { background: #0f9d63; box-shadow: 0 0 0 3px rgba(15, 157, 99, .15); }
        .oxfy-flag.off { color: #7a8aa0; }
        .oxfy-flag.off::before { background: #c3cdda; }

        .oxfy-close-btn {
            height: 32px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid rgba(106, 47, 201, .25);
            background: #f5f0ff;
            color: #6a2fc9;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 700;
        }

        .oxfy-close-btn:hover { color: #fff; background: #6a2fc9; border-color: #6a2fc9; }

        .oxfy-toolbar .oxfy-chips { margin-left: auto; }

        .oxfym-presets { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 8px; margin-bottom: 10px; }

        .oxfym-preset {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1.5px dashed #d6dfeb;
            background: #fff;
            text-align: left;
        }

        .oxfym-preset i { font-size: 20px; color: #c2185b; }
        .oxfym-preset b { display: block; font-size: 13px; color: #14233a; }
        .oxfym-preset small { display: block; font-size: 11.5px; color: #7a8aa0; }
        .oxfym-preset:hover { border-color: #c2185b; background: #fff7fa; }

        .oxfym .form-control:disabled { background: #f3f6fa; color: #7a8aa0; }

        .oxfym-toggle {
            display: flex;
            gap: 4px;
            padding: 4px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
        }

        .oxfym-toggle button {
            flex: 1;
            height: 32px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #7a8aa0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .oxfym-toggle button.active { background: #fff; color: #0f9d63; box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }
        .oxfym-toggle button.active:last-child { color: #e11d48; }

        .oxfym-preview {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxfym-preview div { padding: 9px 10px; border-radius: 12px; background: #fff; border: 1px solid #e8eef5; }
        .oxfym-preview small { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #7a8aa0; }
        .oxfym-preview b { font-size: 13.5px; color: #14233a; }

        .oxfym-warn {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-bottom: 10px;
            padding: 9px 12px;
            border-radius: 12px;
            font-size: 12.5px;
            color: #9a5b00;
            background: #fff7e6;
            border: 1px solid #fde3ad;
        }

        .oxfym-warn i { font-size: 16px; margin-top: 1px; }
        .oxfym-error { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }

        @media (max-width: 767.98px) {
            .oxfy-grid { grid-template-columns: 1fr; padding: 10px; }
            .oxfy-toolbar .oxfy-chips { margin-left: 0; }
            .oxfym-preview { grid-template-columns: 1fr 1fr; }
        }
    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxfy">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Financial Years</h4>
                            <p class="oxfy-sub">Open the next year before closing the current one; closing moves profit to capital.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxfy-actions">
                                <button type="button" class="oxfy-btn oxfy-btn-primary" @click="showEditFinancialYearModal(0)">
                                    <i class="ti ti-plus"></i>Add financial year
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxfy-stats">
                    <div class="oxfy-stat oxfy-anim" style="--c:#c2185b">
                        <span class="oxfy-stat-ico"><i class="ti ti-calendar-star"></i></span>
                        <div class="oxfy-stat-txt">
                            <span>Current year</span>
                            <b>@{{ summary.current || 'None' }}</b>
                            <small>@{{ summary.current ? 'Today falls in this year' : 'No year covers today' }}</small>
                        </div>
                    </div>
                    <div class="oxfy-stat oxfy-anim" style="--c:#1f8de8;animation-delay:60ms">
                        <span class="oxfy-stat-ico"><i class="ti ti-calendar-stats"></i></span>
                        <div class="oxfy-stat-txt">
                            <span>Financial years</span>
                            <b>@{{ summary.total || 0 }}</b>
                            <small>Last ends @{{ summary.latest_end_date ? prettyDate(summary.latest_end_date) : '—' }}</small>
                        </div>
                    </div>
                    <div class="oxfy-stat oxfy-anim" style="--c:#0f9d63;animation-delay:120ms">
                        <span class="oxfy-stat-ico"><i class="ti ti-lock-open"></i></span>
                        <div class="oxfy-stat-txt">
                            <span>Open</span>
                            <b>@{{ summary.open || 0 }}</b>
                            <small>Accept new entries</small>
                        </div>
                    </div>
                    <div class="oxfy-stat oxfy-anim" style="--c:#6a2fc9;animation-delay:180ms">
                        <span class="oxfy-stat-ico"><i class="ti ti-lock"></i></span>
                        <div class="oxfy-stat-txt">
                            <span>Closed</span>
                            <b>@{{ summary.closed || 0 }}</b>
                            <small>Locked for posting</small>
                        </div>
                    </div>
                </div>

                <div class="oxfy-panel oxfy-anim" style="animation-delay:80ms">
                    <div class="oxfy-toolbar">
                        <div class="oxfy-toolbar-row">
                            <div class="oxfy-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput" placeholder="Search name or code">
                            </div>
                            <div class="oxfy-chips">
                                <button type="button" v-for="chip in stateChips" :key="chip.value" class="oxfy-chip"
                                    :class="{ active: filter_state === chip.value }" :style="{ '--c': chip.color }"
                                    @click="filter_state = chip.value">
                                    <span class="dot"></span>@{{ chip.label }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxfy-grid" v-if="loading">
                        <div class="oxfy-year" v-for="n in 3" :key="'sk' + n">
                            <div class="oxfy-skel" style="width:50%;height:16px"></div>
                            <div class="oxfy-skel mt-2" style="width:35%"></div>
                            <div class="oxfy-skel mt-3" style="width:100%;height:8px"></div>
                            <div class="oxfy-skel mt-3" style="width:60%"></div>
                        </div>
                    </div>

                    <div class="oxfy-empty" v-else-if="!visibleYears.length">
                        <div class="oxfy-empty-ico"><i class="ti ti-calendar-off"></i></div>
                        <h6>No financial years found</h6>
                        <p class="mb-0">Add the first financial year to start posting entries.</p>
                    </div>

                    <div class="oxfy-grid" v-else>
                        <div class="oxfy-year" v-for="year in visibleYears" :key="year.id"
                            :class="{ 'is-current': isCurrent(year), 'is-closed': year.is_closed }"
                            :style="{ '--c': stateMeta(year).color }">
                            <div class="oxfy-year-top">
                                <div>
                                    <div class="oxfy-year-name">@{{ year.name }}</div>
                                    <span class="oxfy-no">@{{ year.code }}</span>
                                </div>
                                <span class="oxfy-pill" :style="{ '--c': stateMeta(year).color }">
                                    <i class="ti" :class="'ti-' + stateMeta(year).icon"></i>@{{ stateMeta(year).label }}
                                </span>
                            </div>

                            <div class="oxfy-range">
                                <div>
                                    <small>Starts</small>
                                    <b>@{{ prettyDate(year.start_date) }}</b>
                                </div>
                                <i class="ti ti-arrow-right"></i>
                                <div class="text-end">
                                    <small>Ends</small>
                                    <b>@{{ prettyDate(year.end_date) }}</b>
                                </div>
                            </div>

                            <div class="oxfy-progress">
                                <div class="oxfy-bar"><span :style="{ width: progress(year) + '%' }"></span></div>
                                <div class="oxfy-progress-txt">
                                    <span>@{{ progressText(year) }}</span>
                                    <span>@{{ totalDays(year) }} days</span>
                                </div>
                            </div>

                            <div class="oxfy-year-foot">
                                <span class="oxfy-flag" :class="year.is_active ? 'on' : 'off'">
                                    @{{ year.is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="oxfy-meta" v-if="year.is_closed && year.closed_at">Closed @{{ prettyDate(year.closed_at) }}</span>
                                <div class="oxfy-row-actions" v-if="!year.is_closed">
                                    <button type="button" class="oxfy-icon-btn" title="Edit" @click="showEditFinancialYearModal(year)">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    <button type="button" class="oxfy-close-btn" title="Close year" @click="closeYear(year)">
                                        <i class="ti ti-lock"></i>Close year
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="oxfy-foot" v-if="pagination.last_page > 1">
                        <div class="oxfy-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                        </div>
                        <ul class="oxfy-pager">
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

        <!-- Add / edit -->
        <div class="modal fade oxfym oxfym-sm" id="add_financial_year" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxfym-head">
                        <span class="oxfym-head-ico"><i class="ti" :class="financial_year_id ? 'ti-edit' : 'ti-calendar-plus'"></i></span>
                        <div>
                            <h5>@{{ financial_year_id ? 'Edit financial year' : 'Add financial year' }}</h5>
                            <p v-if="financial_year_id">The start date is fixed; you can change the end date and status.</p>
                            <p v-else>Name and code are created from the dates.</p>
                        </div>
                        <button type="button" class="oxfym-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit">
                        <div class="oxfym-body">
                            <div class="oxfym-presets" v-if="!financial_year_id">
                                <button type="button" class="oxfym-preset" v-if="nextPreset" @click="applyPreset(nextPreset)">
                                    <i class="ti ti-player-track-next"></i>
                                    <span><b>Next year</b><small>@{{ prettyDate(nextPreset.start) }} – @{{ prettyDate(nextPreset.end) }}</small></span>
                                </button>
                                <button type="button" class="oxfym-preset" @click="applyPreset(calendarPreset)">
                                    <i class="ti ti-calendar"></i>
                                    <span><b>Calendar @{{ calendarPreset.label }}</b><small>1 Jan – 31 Dec</small></span>
                                </button>
                            </div>

                            <div class="oxfym-sec">
                                <div class="row">
                                    <div class="col-6">
                                        <div class="oxfym-field">
                                            <label>Start date <span class="req">*</span></label>
                                            <div class="oxfym-input">
                                                <i class="ti ti-calendar-event"></i>
                                                <input type="date" class="form-control" v-model="start_date" :disabled="!!financial_year_id">
                                            </div>
                                            <span class="oxfym-error" v-if="formErrors.start_date">@{{ formErrors.start_date }}</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxfym-field">
                                            <label>End date <span class="req">*</span></label>
                                            <div class="oxfym-input">
                                                <i class="ti ti-calendar-due"></i>
                                                <input type="date" class="form-control" v-model="end_date" :min="start_date">
                                            </div>
                                            <span class="oxfym-error" v-if="formErrors.end_date">@{{ formErrors.end_date }}</span>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="oxfym-field">
                                            <label>Status</label>
                                            <div class="oxfym-toggle">
                                                <button type="button" :class="{ active: String(status) === '1' }" @click="status = 1">
                                                    <i class="ti ti-circle-check"></i>Active
                                                </button>
                                                <button type="button" :class="{ active: String(status) === '0' }" @click="status = 0">
                                                    <i class="ti ti-circle-x"></i>Inactive
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="oxfym-preview" v-if="start_date && end_date && formDays > 0">
                                <div><small>Name</small><b>@{{ previewName }}</b></div>
                                <div><small>Code</small><b>@{{ previewCode }}</b></div>
                                <div><small>Length</small><b>@{{ formDays }} days</b></div>
                            </div>
                            <div class="oxfym-warn" v-if="overlapWith">
                                <i class="ti ti-alert-triangle"></i>
                                These dates overlap @{{ overlapWith.name }} (@{{ prettyDate(overlapWith.start_date) }} – @{{ prettyDate(overlapWith.end_date) }}).
                            </div>
                        </div>
                        <div class="oxfym-foot">
                            <button type="button" class="oxfym-btn oxfym-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxfym-btn oxfym-btn-primary" :disabled="submit_button_flag">
                                <i class="ti ti-check"></i>@{{ submit_button_flag ? 'Saving…' : (financial_year_id ? 'Update year' : 'Create year') }}
                            </button>
                        </div>
                    </form>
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
                loading: true,
                base_url: "{{ url('/') }}",
                user_id: '',
                financialYearList: [],
                summary: {},

                financial_year_id: '',
                start_date: '',
                end_date: '',
                status: 1,
                formErrors: {},
                submit_button_flag: false,

                search: '',
                searchTimer: null,
                filter_state: '',
                stateChips: [
                    { value: '', label: 'All', color: '#c2185b' },
                    { value: 'open', label: 'Open', color: '#0f9d63' },
                    { value: 'closed', label: 'Closed', color: '#6a2fc9' }
                ],
                page_length: 24,
                pagination: {
                    total: 0,
                    per_page: 24,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 0
                },
                offset: 4
            },

            computed: {
                visibleYears: function() {
                    var state = this.filter_state;
                    return this.financialYearList.filter(function(year) {
                        if (state === 'open') return !year.is_closed;
                        if (state === 'closed') return !!year.is_closed;
                        return true;
                    });
                },
                formDays: function() {
                    return this.daysBetween(this.start_date, this.end_date);
                },
                previewName: function() {
                    return 'FY ' + String(this.start_date).substring(0, 4) + '-' + String(this.end_date).substring(0, 4);
                },
                previewCode: function() {
                    return 'FY' + String(this.start_date).substring(0, 4) + '-' + String(this.end_date).substring(2, 4);
                },
                overlapWith: function() {
                    if (!this.start_date || !this.end_date) return null;
                    var self = this;
                    return this.financialYearList.find(function(year) {
                        if (year.id === self.financial_year_id) return false;
                        return self.start_date <= year.end_date && self.end_date >= year.start_date;
                    }) || null;
                },
                nextPreset: function() {
                    var last = this.summary.latest_end_date;
                    if (!last) return null;
                    var start = this.addDays(last, 1);
                    var end = this.addDays(this.addYears(start, 1), -1);
                    return { start: start, end: end };
                },
                calendarPreset: function() {
                    var year = new Date().getFullYear();
                    var last = this.summary.latest_end_date;
                    if (last && Number(last.substring(0, 4)) >= year) year = Number(last.substring(0, 4)) + 1;
                    return { start: year + '-01-01', end: year + '-12-31', label: year };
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

                // ---- dates (all plain YYYY-MM-DD strings, no timezone shifts) ----
                ymd: function(date) {
                    if (!date) return '';
                    return String(date).substring(0, 10);
                },
                toUtc: function(ymd) {
                    var p = String(ymd).split('-');
                    return Date.UTC(Number(p[0]), Number(p[1]) - 1, Number(p[2]));
                },
                fromUtc: function(ms) {
                    var d = new Date(ms);
                    return d.getUTCFullYear() + '-' + String(d.getUTCMonth() + 1).padStart(2, '0') + '-' +
                        String(d.getUTCDate()).padStart(2, '0');
                },
                addDays: function(ymd, days) {
                    return this.fromUtc(this.toUtc(ymd) + days * 86400000);
                },
                addYears: function(ymd, years) {
                    var p = String(ymd).split('-');
                    return this.fromUtc(Date.UTC(Number(p[0]) + years, Number(p[1]) - 1, Number(p[2])));
                },
                daysBetween: function(start, end) {
                    if (!start || !end) return 0;
                    return Math.round((this.toUtc(end) - this.toUtc(start)) / 86400000) + 1;
                },
                todayYmd: function() {
                    var d = new Date();
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' +
                        String(d.getDate()).padStart(2, '0');
                },
                prettyDate: function(date) {
                    if (!date) return '—';
                    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    var p = this.ymd(date).split('-');
                    if (p.length !== 3) return date;
                    return Number(p[2]) + ' ' + months[Number(p[1]) - 1] + ' ' + p[0];
                },

                // ---- year card helpers ----
                isCurrent: function(year) {
                    var today = this.todayYmd();
                    return year.start_date <= today && year.end_date >= today;
                },
                totalDays: function(year) {
                    return this.daysBetween(year.start_date, year.end_date);
                },
                progress: function(year) {
                    var today = this.todayYmd();
                    if (year.is_closed || today > year.end_date) return 100;
                    if (today < year.start_date) return 0;
                    return Math.min(100, Math.round(this.daysBetween(year.start_date, today) / this.totalDays(year) * 100));
                },
                progressText: function(year) {
                    var today = this.todayYmd();
                    if (year.is_closed) return 'Closed';
                    if (today < year.start_date) return 'Starts in ' + (this.daysBetween(today, year.start_date) - 1) + ' days';
                    if (today > year.end_date) return 'Ended — ready to close';
                    return (this.daysBetween(today, year.end_date) - 1) + ' days left';
                },
                stateMeta: function(year) {
                    if (year.is_closed) return { label: 'Closed', color: '#6a2fc9', icon: 'lock' };
                    if (this.isCurrent(year)) return { label: 'Current', color: '#c2185b', icon: 'star' };
                    if (this.todayYmd() < year.start_date) return { label: 'Upcoming', color: '#1f8de8', icon: 'clock' };
                    return { label: 'Open', color: '#0f9d63', icon: 'lock-open' };
                },

                // ---- data ----
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getFinancialYearList(1);
                    }, 350);
                },
                changePage: function(page) {
                    this.getFinancialYearList(page);
                },
                getFinancialYearList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.get('/api/financial-year/list', {
                        params: { page: page, page_length: this.page_length, search: this.search }
                    }).then(function(response) {
                        var payload = response.data.data || {};
                        self.financialYearList = (payload.financial_years || []).map(function(year) {
                            year.start_date = self.ymd(year.start_date);
                            year.end_date = self.ymd(year.end_date);
                            return year;
                        });
                        if (payload.pagination) self.pagination = payload.pagination;
                        self.summary = payload.summary || {};
                        self.loading = false;
                    }).catch(function(error) {
                        self.financialYearList = [];
                        self.loading = false;
                        self.toast('error', self.errorMessage(error, 'Could not load financial years'));
                    });
                },

                // ---- form ----
                resetForm: function() {
                    this.financial_year_id = '';
                    this.start_date = '';
                    this.end_date = '';
                    this.status = 1;
                    this.formErrors = {};
                    this.submit_button_flag = false;
                },
                applyPreset: function(preset) {
                    this.start_date = preset.start;
                    this.end_date = preset.end;
                    this.formErrors = {};
                },
                showEditFinancialYearModal: function(data) {
                    this.resetForm();
                    if (data && data.id > 0) {
                        this.financial_year_id = data.id;
                        this.start_date = this.ymd(data.start_date);
                        this.end_date = this.ymd(data.end_date);
                        this.status = data.is_active ? 1 : 0;
                    } else if (this.nextPreset) {
                        this.applyPreset(this.nextPreset);
                    }
                    $('#add_financial_year').modal('show');
                },
                validateBeforeSubmit: function() {
                    var errors = {};
                    if (!this.start_date) errors.start_date = 'Choose a start date.';
                    if (!this.end_date) errors.end_date = 'Choose an end date.';
                    if (this.start_date && this.end_date && this.end_date < this.start_date) {
                        errors.end_date = 'End date must be on or after the start date.';
                    }
                    this.formErrors = errors;
                    if (Object.keys(errors).length) return;
                    this.saveFinancialYear();
                },
                saveFinancialYear: function() {
                    var formData = new FormData();
                    formData.append('start_date', this.start_date);
                    formData.append('end_date', this.end_date);
                    formData.append('status', this.status);

                    var isEdit = this.financial_year_id > 0;
                    if (isEdit) {
                        formData.append('_method', 'put');
                        formData.append('id', this.financial_year_id);
                    }

                    this.submit_button_flag = true;
                    var self = this;
                    axios.post(isEdit ? '/api/financial-year/update' : '/api/financial-year/store', formData)
                        .then(function(response) {
                            if (response.data.code == 0) {
                                self.toast('success', response.data.message || 'Financial year saved');
                                $('#add_financial_year').modal('hide');
                                self.getFinancialYearList(self.pagination.current_page || 1);
                            } else {
                                self.toast('error', response.data.message || 'Could not save the financial year');
                            }
                        })
                        .catch(function(error) {
                            var errs = (error.response && error.response.data && error.response.data.errors) || {};
                            var mapped = {};
                            Object.keys(errs).forEach(function(key) {
                                mapped[key] = Array.isArray(errs[key]) ? errs[key][0] : errs[key];
                            });
                            self.formErrors = mapped;
                            self.toast('error', self.errorMessage(error, 'Could not save the financial year'));
                        })
                        .then(function() {
                            self.submit_button_flag = false;
                        });
                },

                // ---- close ----
                esc: function(text) {
                    return String(text == null ? '' : text).replace(/[&<>"']/g, function(ch) {
                        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
                    });
                },
                closeYear: function(year) {
                    var self = this;
                    var html = '<div style="text-align:left;font-size:14px;line-height:1.55">' +
                        '<p style="margin:0 0 8px">Closing <b>' + this.esc(year.name) + '</b> (' + this.prettyDate(year.start_date) +
                        ' – ' + this.prettyDate(year.end_date) + ') will:</p>' +
                        '<ul style="margin:0 0 8px;padding-left:18px">' +
                        '<li>post the year\'s profit or loss to capital,</li>' +
                        '<li>carry closing stock into the next year,</li>' +
                        '<li>lock the year so no more entries can be posted.</li></ul>' +
                        '<p style="margin:0;color:#e11d48">The next financial year must already exist. This cannot be undone.</p></div>';
                    var run = function() {
                        axios.delete('/api/financial-year/close', { data: { id: year.id } })
                            .then(function(response) {
                                if (response.data.code == 0) {
                                    self.toast('success', response.data.message || 'Financial year closed');
                                    self.getFinancialYearList(self.pagination.current_page || 1);
                                } else {
                                    self.toast('error', response.data.message || 'Could not close the financial year');
                                }
                            })
                            .catch(function(error) {
                                self.toast('error', self.errorMessage(error, 'Could not close the financial year'));
                            });
                    };
                    if (window.Swal && Swal.fire) {
                        Swal.fire({
                            title: 'Close ' + year.name + '?',
                            html: html,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, close the year',
                            cancelButtonText: 'Keep it open',
                            confirmButtonColor: '#6a2fc9',
                            focusCancel: true
                        }).then(function(result) {
                            if (result.isConfirmed || result.value) run();
                        });
                    } else if (confirm('Close ' + year.name + '? This cannot be undone.')) {
                        run();
                    }
                },

                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.user_id = user.data.id;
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
                this.getLoggedUserInfo();
                this.getFinancialYearList();
                var self = this;
                $('#add_financial_year').on('hidden.bs.modal', function() {
                    self.resetForm();
                });
            }
        });
    </script>
@endsection
