@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxar,
        .oxarm {
            --oxar-brand: #c2185b;
            --oxar-brand-2: #ff4f8b;
            --oxar-water: #1f8de8;
            --oxar-ink: #14233a;
            --oxar-muted: #7a8aa0;
            --oxar-border: #e8eef5;
        }

        .oxar-anim { animation: oxarUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxarUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxar .page-header .oxar-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxar-muted);
        }

        .oxar-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxar-btn {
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

        .oxar-btn i { font-size: 16px; }
        .oxar-btn:hover { transform: translateY(-1px); }

        .oxar-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxar-brand), var(--oxar-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxar-btn-primary:hover { color: #fff; }

        .oxar-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxar-border);
        }

        .oxar-btn-light:hover { color: var(--oxar-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxar-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxar-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxar-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxar-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxar-stat-ico {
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

        .oxar-stat-txt { min-width: 0; }

        .oxar-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxar-muted);
        }

        .oxar-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxar-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxar-stat-txt small { display: block; font-size: 11.5px; color: var(--oxar-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxar-panel {
            background: #fff;
            border: 1px solid var(--oxar-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxar-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxar-border); }

        .oxar-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxar-toolbar-row + .oxar-toolbar-row { margin-top: 10px; }

        .oxar-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxar-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxar-search input,
        .oxar-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxar-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxar-ink);
            outline: none;
        }

        .oxar-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxar-select { padding: 0 10px; min-width: 140px; }

        .oxar-search input:focus,
        .oxar-select:focus {
            background: #fff;
            border-color: var(--oxar-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxar-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxar-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxar-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxar-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxar-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxar-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxar-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxar-brand));
        }

        .oxar-chip.active .dot { background: #fff; }

        .oxar-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxar-muted);
        }

        .oxar-period b { color: var(--oxar-ink); }

        /* ---------- table ---------- */
        .oxar-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxar-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxar-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxar-muted);
            border-bottom: 1px solid var(--oxar-border);
            white-space: nowrap;
        }

        .oxar-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxar-border);
            vertical-align: middle;
        }

        .oxar-table tbody tr:hover { background: #f9fbfe; }
        .oxar-table tbody tr:last-child td { border-bottom: 0; }
        .oxar-table tbody tr.is-cancelled td { opacity: .6; }

        .oxar-no {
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

        .oxar-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxar-mark {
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

        .oxar-name { font-weight: 700; color: var(--oxar-ink); line-height: 1.25; }
        .oxar-meta { display: block; font-size: 12px; color: var(--oxar-muted); }
        .oxar-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxar-when i { color: #8aa0ba; margin-right: 4px; }
        .oxar-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxar-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxar-net { font-weight: 800; color: var(--oxar-brand); font-size: 14px; white-space: nowrap; }

        .oxar-pill {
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

        .oxar-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxar-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxar-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxar-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxar-icon-btn:hover { color: #fff; background: var(--oxar-water); border-color: var(--oxar-water); }
        .oxar-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxar-pay-btn {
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

        .oxar-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxar-cards { display: none; padding: 10px; gap: 10px; }
        .oxar-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxar-border); }

        .oxar-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxar-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxar-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxar-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxar-muted); }
        .oxar-card-grid b { font-size: 13px; color: var(--oxar-ink); }

        .oxar-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxar-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxarShimmer 1.2s linear infinite;
        }

        @keyframes oxarShimmer { to { background-position: -200% 0; } }

        .oxar-empty { text-align: center; padding: 40px 16px; color: var(--oxar-muted); }

        .oxar-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxar-brand);
            background: #fff0f5;
        }

        .oxar-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxar-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxar-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxar-border);
        }

        .oxar-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxar-muted);
            flex-wrap: wrap;
        }

        .oxar-foot-info b { color: var(--oxar-ink); }

        .oxar-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxar-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxar-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxar-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxar-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxar-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxar-brand), var(--oxar-brand-2));
        }

        /* ---------- modals ---------- */
        .oxarm .modal-dialog { max-width: 720px; }
        .oxarm.oxarm-sm .modal-dialog { max-width: 520px; }

        .oxarm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxarm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxarm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxarm-head-ico {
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

        .oxarm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxarm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxarm-close {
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

        .oxarm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxarm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxarm-sec-title {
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

        .oxarm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxarm-field { margin-bottom: 12px; }

        .oxarm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxarm-field .req { color: #e11d48; }
        .oxarm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxarm-input { position: relative; }

        .oxarm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxarm .form-control,
        .oxarm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxarm .oxarm-input .form-control,
        .oxarm .oxarm-input .form-select { padding-left: 36px; }

        .oxarm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxarm .form-control:focus,
        .oxarm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxarm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxarm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxarm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxarm-total b { font-size: 16px; color: #14233a; }
        .oxarm-total.is-minus b { color: #e11d48; }

        .oxarm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxarm-total.is-net small,
        .oxarm-total.is-net b { color: #fff; }

        .oxarm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxarm-btn {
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

        .oxarm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxarm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxarm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxarm-btn-primary:disabled,
        .oxarm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxarm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxarm-paycard .oxar-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxarm-paycard-amt { margin-left: auto; text-align: right; }
        .oxarm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxarm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxarm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxarm-mode {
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

        .oxarm-mode input { display: none; }
        .oxarm-mode i { font-size: 18px; color: #94a6bd; }

        .oxarm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxarm-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxarm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxarm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxarm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxarm-info b { font-size: 13.5px; color: #14233a; }

        .oxarm-lines { list-style: none; margin: 0; padding: 0; }

        .oxarm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxarm-lines li:last-child { border-bottom: 0; }
        .oxarm-lines li b { color: #14233a; }
        .oxarm-lines li.plus b { color: #0f9d63; }
        .oxarm-lines li.minus b { color: #e11d48; }
        .oxarm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxarm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxarm-lines li.net b { color: #fff; font-size: 16px; }

        .oxarm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }
        .oxar-row-click { cursor: pointer; transition: background .15s ease; }
        .oxar-row-click:hover td { background: #f2f7ff !important; }
        .oxar-row-click .oxar-view-hint { opacity: .45; font-size: 14px; margin-left: 6px; color: var(--oxar-water); transition: opacity .15s ease, transform .15s ease; }
        .oxar-row-click:hover .oxar-view-hint { opacity: 1; transform: translateX(2px); }
        .oxarm-line-current td { background: #eff6ff !important; }

        @media (max-width: 1199.98px) {
            .oxar-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxar-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxar-stat { padding: 10px; gap: 8px; }
            .oxar-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxar-stat-txt b { font-size: 15px; }
            .oxar-table-wrap { display: none; }
            .oxar-cards { display: grid; }
            .oxar-actions { margin-top: 10px; justify-content: stretch; }
            .oxar-actions .oxar-btn { flex: 1; }
            .oxar-select { flex: 1 1 120px; }
            .oxar-period { margin-left: 0; width: 100%; }
            .oxar-foot { justify-content: center; }
            .oxarm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxarm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxarm-totals,
            .oxarm-info { grid-template-columns: 1fr 1fr; }
            .oxarm-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- accounting reports extras ---------- */
        .oxar-reports {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 12px;
        }

        .oxar-report {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 15px;
            border: 1.5px solid var(--oxar-border);
            background: #fff;
            text-align: left;
            box-shadow: 0 10px 24px -22px rgba(20, 35, 58, .5);
            transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease;
        }

        .oxar-report:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--c) 40%, white); }

        .oxar-report.active {
            border-color: var(--c);
            background: linear-gradient(150deg, color-mix(in srgb, var(--c) 9%, white), #fff 65%);
            box-shadow: 0 14px 26px -20px var(--c);
        }

        .oxar-report-ico {
            width: 36px;
            height: 36px;
            flex: 0 0 auto;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 12%, white);
        }

        .oxar-report.active .oxar-report-ico { color: #fff; background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white)); }
        .oxar-report-txt { min-width: 0; }
        .oxar-report-txt b { display: block; font-size: 13.5px; color: var(--oxar-ink); line-height: 1.2; }
        .oxar-report-txt small { display: block; font-size: 11.5px; color: var(--oxar-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .oxar-filters { padding: 12px 14px 10px; margin-bottom: 12px; }

        .oxar-filter-row { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px; }
        .oxar-field { display: flex; flex-direction: column; gap: 4px; }
        .oxar-field label { font-size: 11.5px; font-weight: 700; color: var(--oxar-muted); text-transform: uppercase; letter-spacing: .4px; margin: 0; }
        .oxar-field .req { color: #e11d48; }
        .oxar-fy { min-width: 200px; }
        .oxar-acc { flex: 1 1 260px; min-width: 240px; }
        .oxar-field .oxar-select { min-width: 140px; height: 40px; }
        .oxar-filter-actions { display: flex; gap: 6px; margin-left: auto; flex-wrap: wrap; }
        .oxar-filter-actions .oxar-btn { height: 40px; }
        .oxar-btn:disabled { opacity: .6; cursor: not-allowed; transform: none; }

        .oxar-quick {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed var(--oxar-border);
        }

        .oxar-quick span { font-size: 11.5px; font-weight: 700; color: var(--oxar-muted); text-transform: uppercase; letter-spacing: .4px; }

        .oxar-quick button {
            height: 28px;
            padding: 0 11px;
            border-radius: 999px;
            border: 1px solid var(--oxar-border);
            background: #fff;
            font-size: 12px;
            font-weight: 700;
            color: #4a5d78;
        }

        .oxar-quick button.active { color: #fff; border-color: transparent; background: var(--oxar-brand); }

        .oxar-spin { animation: oxarSpin 1s linear infinite; }
        @keyframes oxarSpin { to { transform: rotate(360deg); } }

        .oxar-blank { padding: 50px 20px; text-align: center; color: var(--oxar-muted); }
        .oxar-blank h6 { font-size: 15px; font-weight: 700; color: var(--oxar-ink); margin-bottom: 2px; }

        .oxar-report-card { padding: 0 0 6px; }

        .oxar-report-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 12px 14px;
            border-bottom: 1px solid var(--oxar-border);
        }

        .oxar-report-head > div:first-child { display: flex; align-items: center; gap: 10px; }
        .oxar-report-head h5 { margin: 0; font-size: 16px; font-weight: 800; color: var(--oxar-ink); }
        .oxar-report-head small { font-size: 12px; color: var(--oxar-muted); }

        .oxar-report-badge {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white));
        }

        .oxar-report-head .oxar-search { flex: 0 1 280px; min-width: 200px; }

        .oxar-loading { padding: 24px 18px; }
        .oxar-loading .oxar-skel { height: 14px; margin-bottom: 12px; }
        .oxar-loading p { margin: 6px 0 0; font-size: 12.5px; color: var(--oxar-muted); }

        .oxar-kpis {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            padding: 12px 14px 4px;
        }

        .oxar-kpis.oxar-kpis-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }

        .oxar-kpis > div {
            padding: 10px 12px;
            border-radius: 13px;
            background: color-mix(in srgb, var(--c) 7%, white);
            border: 1px solid color-mix(in srgb, var(--c) 18%, white);
        }

        .oxar-kpis small { display: block; font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: var(--oxar-muted); }
        .oxar-kpis b { display: block; font-size: 17px; font-weight: 800; color: var(--c); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .oxar-kpis b i { font-size: 16px; }

        .oxar-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin: 8px 14px 0;
            font-size: 12.5px;
            font-weight: 600;
            color: #4a5d78;
            cursor: pointer;
        }

        .oxar-table-wrap { padding: 4px 8px 0; }
        .oxar-table tfoot td {
            padding: 10px;
            font-size: 13px;
            font-weight: 800;
            color: var(--oxar-ink);
            background: #f8fafd;
            border-top: 1px solid var(--oxar-border);
        }

        .oxar-code {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 7px;
            background: #f3f6fb;
            color: #4a5d78;
            font-size: 11.5px;
            font-weight: 800;
            white-space: nowrap;
        }

        .oxar-strong { font-weight: 700; color: var(--oxar-ink); }
        .oxar-indent { padding-left: 28px !important; color: #4a5d78; }
        .oxar-dr { font-weight: 700; color: #1f8de8; white-space: nowrap; }
        .oxar-cr { font-weight: 700; color: #c2185b; white-space: nowrap; }
        .oxar-in { font-weight: 800; color: #0f9d63 !important; white-space: nowrap; }
        .oxar-out { font-weight: 800; color: #e11d48 !important; white-space: nowrap; }
        .oxar-none { text-align: center; color: var(--oxar-muted); padding: 22px 10px !important; }
        .oxar-sub-row td { background: #fafbfd; font-weight: 700; color: #4a5d78; }
        .oxar-daybook tbody.oxar-entry tr:last-child td { border-bottom: 1px solid var(--oxar-border); }
        .oxar-daybook tbody.oxar-entry tr td { border-bottom-style: none; }
        .oxar-daybook tbody.oxar-entry:hover td { background: #f9fbfe; }

        .oxar-split {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            padding: 12px 14px 6px;
        }

        .oxar-half {
            border-radius: 14px;
            border: 1px solid var(--oxar-border);
            border-top: 3px solid var(--c);
            overflow: hidden;
        }

        .oxar-half-head {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 10px 12px;
            font-size: 13.5px;
            font-weight: 800;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 6%, white);
        }

        .oxar-half-head small {
            margin-left: auto;
            padding: 1px 8px;
            border-radius: 999px;
            font-size: 11px;
            color: var(--c);
            background: #fff;
        }

        .oxar-half .oxar-table-wrap { padding: 0 4px; max-height: 520px; overflow-y: auto; }

        .oxar-tcol {
            padding: 10px 12px;
            border-radius: 14px;
            border: 1px solid var(--oxar-border);
            background: #fff;
        }

        .oxar-tcol-head {
            margin: 0 -12px 4px;
            padding: 0 12px 8px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: .5px;
            text-transform: uppercase;
            color: var(--oxar-muted);
            border-bottom: 1px solid var(--oxar-border);
        }

        .oxar-line {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            min-height: 38px;
            padding: 7px 4px;
            border: 0;
            border-bottom: 1px dashed var(--oxar-border);
            background: transparent;
            font-size: 13px;
            color: #34465f;
            text-align: left;
        }

        .oxar-line b { font-weight: 700; color: var(--oxar-ink); white-space: nowrap; }
        .oxar-line small { font-size: 11px; color: #a0afc2; margin-left: 4px; }
        .oxar-line.is-link { cursor: pointer; border-radius: 8px; }
        .oxar-line.is-link:hover { background: #f5f8fc; }
        .oxar-line.is-link i { font-size: 14px; color: #94a6bd; margin-left: 3px; }
        .oxar-line.is-child { padding-left: 22px; font-size: 12.5px; color: #4a5d78; cursor: pointer; background: #fbfcfe; }
        .oxar-line.is-child:hover { background: #f1f6fc; }
        .oxar-line.is-result span,
        .oxar-line.is-result b { font-weight: 800; }
        .oxar-line.is-spacer { border-bottom-color: transparent; }

        .oxar-line.is-total {
            margin-top: 4px;
            padding: 9px 10px;
            border: 0;
            border-radius: 10px;
            background: #f3f6fb;
            font-weight: 800;
            color: var(--oxar-ink);
        }

        .oxar-link { font-weight: 700; color: #1f8de8; }
        .oxar-link:hover { text-decoration: underline; }
        .oxar-popup-list { max-height: 60vh; overflow-y: auto; padding: 0 6px; }
        .oxarm .modal-dialog { max-width: 760px; }

        @media (max-width: 1399.98px) {
            .oxar-reports { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }

        @media (max-width: 991.98px) {
            .oxar-split { grid-template-columns: 1fr; }
            .oxar-kpis.oxar-kpis-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxar-reports { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
            .oxar-report-txt small { display: none; }
            .oxar-kpis { grid-template-columns: 1fr; }
            .oxar-field,
            .oxar-fy { flex: 1 1 140px; min-width: 0; }
            .oxar-filter-actions { width: 100%; margin-left: 0; }
            .oxar-filter-actions .oxar-btn-primary { flex: 1; }
            /* reports stay as tables on phones; let them scroll */
            .oxar .oxar-table-wrap { display: block; overflow-x: auto; }
        }

        @media print {
            .header,
            .sidebar,
            .oxar-noprint,
            .oxar-search,
            .oxar-toggle,
            .modal { display: none !important; }
            .page-wrapper { margin: 0 !important; padding: 0 !important; }
            .oxar-panel { border: 0 !important; box-shadow: none !important; }
            .oxar-half .oxar-table-wrap { max-height: none !important; overflow: visible !important; }
            .oxar-anim { animation: none !important; }
            .oxar-kpis > div { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
        /* ---------- account picker ---------- */
        .oxap { position: relative; }

        .oxap-btn {
            width: 100%;
            min-height: 42px;
            padding: 5px 34px 5px 12px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fff;
            text-align: left;
            position: relative;
        }

        .oxap-btn > i { position: absolute; right: 11px; top: 50%; transform: translateY(-50%); color: #94a6bd; }
        .oxap.open .oxap-btn,
        .oxap-btn:focus { border-color: #c2185b; box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); outline: none; }
        .oxap-val b { display: block; font-size: 13px; color: #14233a; line-height: 1.25; }
        .oxap-val small { display: block; font-size: 11px; color: #7a8aa0; }
        .oxap-ph { font-size: 13px; color: #94a6bd; }

        .oxap-drop {
            position: absolute;
            left: 0;
            right: 0;
            top: calc(100% + 4px);
            z-index: 30;
            border-radius: 13px;
            background: #fff;
            border: 1px solid #e3eaf3;
            box-shadow: 0 22px 40px -18px rgba(13, 27, 46, .45);
            overflow: hidden;
        }

        .oxap-search { position: relative; padding: 8px; border-bottom: 1px solid #edf1f6; }
        .oxap-search i { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a6bd; }

        .oxap-search input {
            width: 100%;
            height: 34px;
            padding: 0 10px 0 32px;
            border-radius: 9px;
            border: 1px solid #e3eaf3;
            background: #f8fafd;
            font-size: 13px;
            outline: none;
        }

        .oxap-list { max-height: 240px; overflow-y: auto; padding: 4px; }

        .oxap-opt {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 9px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            text-align: left;
        }

        .oxap-opt b { display: block; font-size: 13px; font-weight: 600; color: #14233a; }
        .oxap-opt small { display: block; font-size: 11px; color: #7a8aa0; }
        .oxap-opt em { font-style: normal; font-size: 10.5px; font-weight: 700; color: #6a2fc9; background: #f3efff; padding: 1px 7px; border-radius: 999px; }
        .oxap-opt.hi { background: #f3f7fc; }
        .oxap-opt.sel b { color: #c2185b; }
        .oxap-none,
        .oxap-more { padding: 8px 10px; font-size: 12px; color: #7a8aa0; }
        .oxap-more { border-top: 1px solid #edf1f6; background: #fafbfd; }

    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxar">
                <div class="page-header oxar-noprint">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-8 p-0">
                            <h4 class="page-title">Accounting Reports</h4>
                            <p class="oxar-sub">Pick a report, choose the period, then generate. Large periods can take a while.</p>
                        </div>
                    </div>
                </div>

                <!-- report picker -->
                <div class="oxar-reports oxar-noprint">
                    <button type="button" v-for="(r, i) in reports" :key="r.key" class="oxar-report oxar-anim"
                        :class="{ active: activeReport === r.key }" :style="{ '--c': r.color, animationDelay: (i * 40) + 'ms' }"
                        @click="loadReport(r.key)">
                        <span class="oxar-report-ico"><i class="ti" :class="'ti-' + r.icon"></i></span>
                        <span class="oxar-report-txt"><b>@{{ r.title }}</b><small>@{{ r.desc }}</small></span>
                    </button>
                </div>

                <!-- filters -->
                <div class="oxar-panel oxar-filters oxar-noprint oxar-anim" v-if="activeReport">
                    <div class="oxar-filter-row">
                        <div class="oxar-field oxar-fy">
                            <label>Financial year</label>
                            <select class="oxar-select" v-model="financialYearId" @change="changeDate">
                                <option value="">Custom dates</option>
                                <option v-for="year in financialYears" :key="year.id" :value="year.id">
                                    @{{ year.name }}@{{ year.code ? ' · ' + year.code : '' }}
                                </option>
                            </select>
                        </div>
                        <div class="oxar-field">
                            <label>From</label>
                            <input type="date" class="oxar-select" v-model="startDate" :max="endDate || null" @change="onDateEdited">
                        </div>
                        <div class="oxar-field">
                            <label>To</label>
                            <input type="date" class="oxar-select" v-model="endDate" :min="startDate || null" @change="onDateEdited">
                        </div>
                        <div class="oxar-field oxar-acc" v-if="activeReport === 'general_ledger'">
                            <label>Account <span class="req">*</span></label>
                            <ox-account-picker v-model="selectedAccount" :accounts="accounts" placeholder="Choose an account"></ox-account-picker>
                        </div>
                        <div class="oxar-field oxar-acc" v-if="activeReport === 'cash_book'">
                            <label>Cash / bank account</label>
                            <select class="oxar-select" v-model="selectedCashBankAccount">
                                <option value="">Cash (default)</option>
                                <option v-for="acc in cashBankAccounts" :key="acc.id" :value="acc.code">@{{ acc.code }} · @{{ acc.name }}</option>
                            </select>
                        </div>
                        <div class="oxar-filter-actions">
                            <button type="button" class="oxar-btn oxar-btn-primary" @click="fetchReport" :disabled="loading">
                                <i class="ti" :class="loading ? 'ti-loader-2 oxar-spin' : 'ti-player-play'"></i>@{{ loading ? 'Generating…' : 'Generate' }}
                            </button>
                            <button type="button" class="oxar-btn oxar-btn-light" @click="exportToPDF" :disabled="!reportData || loading" title="Export PDF">
                                <i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF
                            </button>
                            <button type="button" class="oxar-btn oxar-btn-light" @click="exportToExcel" :disabled="!reportData || loading" title="Export Excel">
                                <i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel
                            </button>
                            <button type="button" class="oxar-btn oxar-btn-light" @click="printReport" :disabled="!reportData" title="Print">
                                <i class="ti ti-printer"></i>
                            </button>
                        </div>
                    </div>
                    <div class="oxar-quick">
                        <span>Quick:</span>
                        <button type="button" v-for="q in quickRanges" :key="q.key" :class="{ active: quickKey === q.key }" @click="applyQuick(q.key)">@{{ q.label }}</button>
                    </div>
                </div>

                <!-- empty: no report chosen -->
                <div class="oxar-panel oxar-blank" v-if="!activeReport">
                    <div class="oxar-empty-ico"><i class="ti ti-report-analytics"></i></div>
                    <h6>Choose a report to get started</h6>
                    <p>Trial balance, day book, cash book, ledger, profit &amp; loss and balance sheet.</p>
                </div>

                <!-- report -->
                <div class="oxar-panel oxar-report-card" v-if="activeReport" id="reportContent">
                    <div class="oxar-report-head">
                        <div>
                            <span class="oxar-report-badge" :style="{ '--c': currentReport.color }"><i class="ti" :class="'ti-' + currentReport.icon"></i></span>
                            <div>
                                <h5>@{{ reportTitle }}</h5>
                                <small>@{{ periodText }}</small>
                            </div>
                        </div>
                        <div class="oxar-search oxar-noprint" v-if="reportData && searchable">
                            <i class="ti ti-search"></i>
                            <input type="text" v-model="tableSearch" placeholder="Filter rows">
                        </div>
                    </div>

                    <div class="oxar-loading" v-if="loading">
                        <div class="oxar-skel" v-for="n in 6" :key="n" :style="{ width: (95 - n * 7) + '%' }"></div>
                        <p>Building the report — larger periods can take a minute.</p>
                    </div>

                    <div class="oxar-empty" v-else-if="!reportData">
                        <div class="oxar-empty-ico"><i class="ti ti-player-play"></i></div>
                        <h6>Ready when you are</h6>
                        <p class="mb-0" v-if="activeReport === 'general_ledger' && !selectedAccount">Choose an account, then press Generate.</p>
                        <p class="mb-0" v-else>Press Generate to build the @{{ currentReport.title.toLowerCase() }}.</p>
                    </div>

                    <!-- ================= TRIAL BALANCE ================= -->
                    <div v-else-if="activeReport === 'trial_balance'">
                        <div class="oxar-kpis">
                            <div style="--c:#1f8de8"><small>Total debit</small><b>@{{ formatCurrency(reportData.total_debits) }}</b></div>
                            <div style="--c:#c2185b"><small>Total credit</small><b>@{{ formatCurrency(reportData.total_credits) }}</b></div>
                            <div :style="{ '--c': reportData.is_balanced ? '#0f9d63' : '#e11d48' }">
                                <small>Status</small>
                                <b><i class="ti" :class="reportData.is_balanced ? 'ti-circle-check' : 'ti-alert-triangle'"></i>
                                    @{{ reportData.is_balanced ? 'Balanced' : 'Off by ' + formatCurrency(Math.abs((reportData.total_debits || 0) - (reportData.total_credits || 0))) }}</b>
                            </div>
                        </div>
                        <label class="oxar-toggle oxar-noprint">
                            <input type="checkbox" v-model="hideZero"> Hide accounts with no balance
                        </label>
                        <div class="oxar-table-wrap">
                            <table class="oxar-table">
                                <thead>
                                    <tr>
                                        <th style="width:110px">Code</th>
                                        <th>Account</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Credit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="!tbRows.length"><td colspan="4" class="oxar-none">No accounts match.</td></tr>
                                    <tr v-for="row in tbRows" :key="row.id || row.account_code">
                                        <td><span class="oxar-code">@{{ row.account_code }}</span></td>
                                        <td class="oxar-strong">@{{ row.account_name }}</td>
                                        <td class="text-end oxar-dr">@{{ Number(row.debit) > 0 ? formatCurrency(row.debit) : '' }}</td>
                                        <td class="text-end oxar-cr">@{{ Number(row.credit) > 0 ? formatCurrency(row.credit) : '' }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="2" class="text-end">Total</td>
                                        <td class="text-end">@{{ formatCurrency(reportData.total_debits) }}</td>
                                        <td class="text-end">@{{ formatCurrency(reportData.total_credits) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- ================= DAY BOOK ================= -->
                    <div v-else-if="activeReport === 'day_book'">
                        <div class="oxar-kpis">
                            <div style="--c:#6a2fc9"><small>Entries</small><b>@{{ (reportData.transactions || []).length.toLocaleString() }}</b></div>
                            <div style="--c:#1f8de8"><small>Total debit</small><b>@{{ formatCurrency(reportData.total_debits) }}</b></div>
                            <div style="--c:#c2185b"><small>Total credit</small><b>@{{ formatCurrency(reportData.total_credits) }}</b></div>
                        </div>
                        <div class="oxar-table-wrap">
                            <table class="oxar-table oxar-daybook">
                                <thead>
                                    <tr>
                                        <th style="width:110px">Date</th>
                                        <th style="width:150px">Entry</th>
                                        <th>Account</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Credit</th>
                                    </tr>
                                </thead>
                                <tbody v-if="!dayBookEntries.length">
                                    <tr><td colspan="5" class="oxar-none">No entries in this period.</td></tr>
                                </tbody>
                                <tbody v-for="(entry, ei) in dayBookEntries" :key="'e' + ei" class="oxar-entry">
                                    <tr v-for="(line, index) in entry.lines" :key="'l' + index">
                                        <td><span v-if="index === 0" class="oxar-when">@{{ prettyDate(entry.date) }}</span></td>
                                        <td><span v-if="index === 0" class="oxar-code">@{{ entry.entry_number }}</span></td>
                                        <td :class="line.type === 'credit' ? 'oxar-indent' : 'oxar-strong'">@{{ line.type === 'credit' ? 'To ' : '' }}@{{ line.account_name }}</td>
                                        <td class="text-end oxar-dr">@{{ line.type === 'debit' ? formatCurrency(line.amount) : '' }}</td>
                                        <td class="text-end oxar-cr">@{{ line.type === 'credit' ? formatCurrency(line.amount) : '' }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end">Total</td>
                                        <td class="text-end">@{{ formatCurrency(reportData.total_debits) }}</td>
                                        <td class="text-end">@{{ formatCurrency(reportData.total_credits) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- ================= CASH BOOK ================= -->
                    <div v-else-if="activeReport === 'cash_book'">
                        <div class="oxar-kpis oxar-kpis-4">
                            <div style="--c:#7a8aa0"><small>Opening balance</small><b>@{{ formatCurrency(reportData.opening_balance) }}</b></div>
                            <div style="--c:#0f9d63"><small>Receipts (in)</small><b>+@{{ formatCurrency(reportData.total_receipts) }}</b></div>
                            <div style="--c:#e11d48"><small>Payments (out)</small><b>−@{{ formatCurrency(reportData.total_payments) }}</b></div>
                            <div :style="{ '--c': reportData.closing_balance >= 0 ? '#1f8de8' : '#e11d48' }"><small>Closing balance</small><b>@{{ formatCurrency(reportData.closing_balance) }}</b></div>
                        </div>
                        <div class="oxar-split">
                            <div class="oxar-half" style="--c:#0f9d63">
                                <div class="oxar-half-head"><i class="ti ti-arrow-down-left"></i>Receipts <small>@{{ cashRows('receipts').length }}</small></div>
                                <div class="oxar-table-wrap">
                                    <table class="oxar-table">
                                        <thead><tr><th>Date</th><th>Particulars</th><th class="text-end">Amount</th></tr></thead>
                                        <tbody>
                                            <tr v-if="!cashRows('receipts').length"><td colspan="3" class="oxar-none">No receipts.</td></tr>
                                            <tr v-for="(entry, i) in cashRows('receipts')" :key="'r' + i">
                                                <td><span class="oxar-when">@{{ prettyDate(entry.date) }}</span><span class="oxar-meta">@{{ entry.entry_number }}</span></td>
                                                <td><div class="oxar-strong">@{{ entry.contra_account_name || '—' }}</div><span class="oxar-meta">@{{ entry.description }}</span></td>
                                                <td class="text-end oxar-in">@{{ formatCurrency(entry.amount) }}</td>
                                            </tr>
                                        </tbody>
                                        <tfoot><tr><td colspan="2" class="text-end">Total receipts</td><td class="text-end">@{{ formatCurrency(reportData.total_receipts) }}</td></tr></tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="oxar-half" style="--c:#e11d48">
                                <div class="oxar-half-head"><i class="ti ti-arrow-up-right"></i>Payments <small>@{{ cashRows('payments').length }}</small></div>
                                <div class="oxar-table-wrap">
                                    <table class="oxar-table">
                                        <thead><tr><th>Date</th><th>Particulars</th><th class="text-end">Amount</th></tr></thead>
                                        <tbody>
                                            <tr v-if="!cashRows('payments').length"><td colspan="3" class="oxar-none">No payments.</td></tr>
                                            <tr v-for="(entry, i) in cashRows('payments')" :key="'p' + i">
                                                <td><span class="oxar-when">@{{ prettyDate(entry.date) }}</span><span class="oxar-meta">@{{ entry.entry_number }}</span></td>
                                                <td><div class="oxar-strong">@{{ entry.contra_account_name || '—' }}</div><span class="oxar-meta">@{{ entry.description }}</span></td>
                                                <td class="text-end oxar-out">@{{ formatCurrency(entry.amount) }}</td>
                                            </tr>
                                        </tbody>
                                        <tfoot><tr><td colspan="2" class="text-end">Total payments</td><td class="text-end">@{{ formatCurrency(reportData.total_payments) }}</td></tr></tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ================= GENERAL LEDGER ================= -->
                    <div v-else-if="activeReport === 'general_ledger'">
                        <div class="oxar-kpis oxar-kpis-4">
                            <div style="--c:#7a8aa0"><small>Opening balance</small><b>@{{ formatCurrency(reportData.opening_balance) }}</b></div>
                            <div style="--c:#1f8de8"><small>Debits</small><b>@{{ formatCurrency(glTotals.debit) }}</b></div>
                            <div style="--c:#c2185b"><small>Credits</small><b>@{{ formatCurrency(glTotals.credit) }}</b></div>
                            <div style="--c:#0f9d63"><small>Closing balance</small><b>@{{ formatCurrency(reportData.closing_balance) }}</b></div>
                        </div>
                        <div class="oxar-table-wrap">
                            <table class="oxar-table">
                                <thead>
                                    <tr>
                                        <th style="width:110px">Date</th>
                                        <th>Particulars</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Credit</th>
                                        <th class="text-end">Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="oxar-sub-row">
                                        <td colspan="4">Opening balance</td>
                                        <td class="text-end">@{{ formatCurrency(reportData.opening_balance) }}</td>
                                    </tr>
                                    <tr v-if="!glRows.length"><td colspan="5" class="oxar-none">No transactions in this period.</td></tr>
                                    <tr v-for="(entry, index) in glRows" :key="'g' + index" class="oxar-row-click"
                                        title="Click to view entry details" @click="openGlEntry(entry)">
                                        <td><span class="oxar-when">@{{ prettyDate(entry.date) }}</span></td>
                                        <td>
                                            <div class="oxar-strong">@{{ entry.description }}<i class="ti ti-eye oxar-view-hint"></i></div>
                                        </td>
                                        <td class="text-end oxar-dr">@{{ Number(entry.debit) > 0 ? formatCurrency(entry.debit) : '' }}</td>
                                        <td class="text-end oxar-cr">@{{ Number(entry.credit) > 0 ? formatCurrency(entry.credit) : '' }}</td>
                                        <td class="text-end oxar-strong">@{{ formatCurrency(entry.balance) }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4">Closing balance</td>
                                        <td class="text-end">@{{ formatCurrency(reportData.closing_balance) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <!-- ================= PROFIT & LOSS ================= -->
                    <div v-else-if="activeReport === 'income_statement'">
                        <div class="oxar-kpis oxar-kpis-4">
                            <div style="--c:#0f9d63"><small>Sales</small><b>@{{ formatCurrency(reportData.sales.total) }}</b></div>
                            <div style="--c:#f59e0b"><small>Purchases</small><b>@{{ formatCurrency(reportData.purchases.total) }}</b></div>
                            <div style="--c:#1f8de8"><small>Gross profit</small><b>@{{ formatCurrency(reportData.grossProfit) }}</b></div>
                            <div :style="{ '--c': reportData.net_income >= 0 ? '#0f9d63' : '#e11d48' }">
                                <small>@{{ reportData.net_income >= 0 ? 'Net profit' : 'Net loss' }}</small>
                                <b>@{{ formatCurrency(Math.abs(reportData.net_income)) }}</b>
                            </div>
                        </div>

                        <div class="oxar-split">
                            <!-- debit side -->
                            <div class="oxar-tcol">
                                <div class="oxar-tcol-head">Trading account · Dr</div>
                                <div class="oxar-line"><span>Opening stock</span><b>@{{ formatCurrency(reportData.openingStock) }}</b></div>
                                <button type="button" class="oxar-line is-link" @click="popupSection('Purchase Account', 'purchases', reportData, 0, 0)">
                                    <span>Purchases <i class="ti ti-list-details"></i></span><b>@{{ formatCurrency(reportData.purchases.total) }}</b>
                                </button>
                                <button type="button" class="oxar-line is-link" @click="popupSection('Purchase Return Account', 'purchaseReturn', reportData, 0, 0)">
                                    <span>Purchase returns <i class="ti ti-list-details"></i></span><b>@{{ formatCurrency(reportData.purchaseReturn.total) }}</b>
                                </button>
                                <div class="oxar-line"><span>Direct expenses</span><b>@{{ formatCurrency(reportData.directExpenses.total) }}</b></div>
                                <div class="oxar-line is-result"><span>Gross profit c/o</span><b>@{{ formatCurrency(reportData.grossProfit) }}</b></div>
                                <div class="oxar-line is-total"><span>Total</span><b>@{{ formatCurrency(reportData.trading_total) }}</b></div>

                                <div class="oxar-tcol-head mt-3">Profit &amp; loss · Dr</div>
                                <button type="button" class="oxar-line is-link" @click="toggleSection('indirectExpenses')">
                                    <span>Indirect expenses <i class="ti" :class="expanded.indirectExpenses ? 'ti-chevron-up' : 'ti-chevron-down'"></i></span>
                                    <b>@{{ formatCurrency(reportData.indirectExpenses.total) }}</b>
                                </button>
                                <template v-if="expanded.indirectExpenses">
                                    <button type="button" class="oxar-line is-child" v-for="(item, index) in reportData.indirectExpenses.accounts" :key="'ie' + item.id"
                                        @click="popupSection(item.name, 'indirectExpenses', reportData, index, 1)">
                                        <span>@{{ item.name }}</span><b>@{{ formatCurrency(item.balance) }}</b>
                                    </button>
                                </template>
                                <div class="oxar-line is-result" v-if="reportData.net_income >= 0"><span>Net profit</span><b class="oxar-in">@{{ formatCurrency(reportData.net_income) }}</b></div>
                                <div class="oxar-line is-total"><span>Total</span><b>@{{ formatCurrency(reportData.indirectExpenses.total + Math.max(reportData.net_income, 0)) }}</b></div>
                            </div>

                            <!-- credit side -->
                            <div class="oxar-tcol">
                                <div class="oxar-tcol-head">Trading account · Cr</div>
                                <button type="button" class="oxar-line is-link" @click="popupSection('Sales Account', 'sales', reportData, 0, 0)">
                                    <span>Sales <i class="ti ti-list-details"></i></span><b>@{{ formatCurrency(reportData.sales.total) }}</b>
                                </button>
                                <button type="button" class="oxar-line is-link" @click="popupSection('Sales Return Account', 'salesReturn', reportData, 0, 0)">
                                    <span>Sales returns <i class="ti ti-list-details"></i></span><b>@{{ formatCurrency(reportData.salesReturn.total) }}</b>
                                </button>
                                <div class="oxar-line"><span>Closing stock</span><b>@{{ formatCurrency(reportData.closingStock) }}</b></div>
                                <div class="oxar-line"><span>Free qty</span><b>@{{ formatCurrency(reportData.freeQty || 0) }}</b></div>
                                <div class="oxar-line is-spacer"></div>
                                <div class="oxar-line is-total"><span>Total</span><b>@{{ formatCurrency(reportData.trading_total_right) }}</b></div>

                                <div class="oxar-tcol-head mt-3">Profit &amp; loss · Cr</div>
                                <div class="oxar-line"><span>Gross profit b/f</span><b>@{{ formatCurrency(reportData.grossProfit) }}</b></div>
                                <button type="button" class="oxar-line is-link" @click="toggleSection('indirectIncome')">
                                    <span>Indirect income <i class="ti" :class="expanded.indirectIncome ? 'ti-chevron-up' : 'ti-chevron-down'"></i></span>
                                    <b>@{{ formatCurrency(reportData.indirectIncome.total) }}</b>
                                </button>
                                <template v-if="expanded.indirectIncome">
                                    <button type="button" class="oxar-line is-child" v-for="(item, index) in reportData.indirectIncome.accounts" :key="'ii' + item.id"
                                        @click="popupSection(item.name, 'indirectIncome', reportData, index, 1)">
                                        <span>@{{ item.name }}</span><b>@{{ formatCurrency(item.balance) }}</b>
                                    </button>
                                </template>
                                <div class="oxar-line is-result" v-if="reportData.net_income < 0"><span>Net loss</span><b class="oxar-out">@{{ formatCurrency(Math.abs(reportData.net_income)) }}</b></div>
                                <div class="oxar-line is-total"><span>Total</span><b>@{{ formatCurrency(reportData.grossProfit + reportData.indirectIncome.total + Math.max(-reportData.net_income, 0)) }}</b></div>
                            </div>
                        </div>
                    </div>

                    <!-- ================= BALANCE SHEET ================= -->
                    <div v-else-if="activeReport === 'balance_sheet'">
                        <div class="oxar-kpis">
                            <div style="--c:#1f8de8"><small>Total assets</small><b>@{{ formatCurrency(reportData.total_assets_and_stock) }}</b></div>
                            <div style="--c:#c2185b"><small>Liabilities &amp; equity</small><b>@{{ formatCurrency(reportData.total_liabilities_and_equity) }}</b></div>
                            <div :style="{ '--c': reportData.is_balanced ? '#0f9d63' : '#e11d48' }">
                                <small>Status</small>
                                <b><i class="ti" :class="reportData.is_balanced ? 'ti-circle-check' : 'ti-alert-triangle'"></i>
                                    @{{ reportData.is_balanced ? 'Balanced' : 'Off by ' + formatCurrency(Math.abs((reportData.total_assets_and_stock || 0) - (reportData.total_liabilities_and_equity || 0))) }}</b>
                            </div>
                        </div>
                        <div class="oxar-split">
                            <div class="oxar-tcol">
                                <div class="oxar-tcol-head">Assets</div>
                                <div class="oxar-line" v-for="item in bsAssets" :key="'a' + item.code">
                                    <span>@{{ item.name }} <small>@{{ item.code }}</small></span><b>@{{ formatCurrency(item.balance) }}</b>
                                </div>
                                <div class="oxar-line"><span>Stock in hand</span><b>@{{ formatCurrency(reportData.closingStock) }}</b></div>
                                <div class="oxar-line is-total"><span>Total assets</span><b>@{{ formatCurrency(reportData.total_assets_and_stock) }}</b></div>
                            </div>
                            <div class="oxar-tcol">
                                <div class="oxar-tcol-head">Liabilities</div>
                                <div class="oxar-line" v-for="item in bsLiabilities" :key="'l' + item.code">
                                    <span>@{{ item.name }} <small>@{{ item.code }}</small></span><b>@{{ formatCurrency(item.balance) }}</b>
                                </div>
                                <div class="oxar-line oxar-none" v-if="!bsLiabilities.length"><span>No liabilities</span><b></b></div>
                                <div class="oxar-tcol-head mt-3">Equity</div>
                                <div class="oxar-line"><span>Capital</span><b>@{{ formatCurrency(reportData.equity.total) }}</b></div>
                                <div class="oxar-line"><span>Retained earnings</span><b :class="reportData.equity.profit >= 0 ? 'oxar-in' : 'oxar-out'">@{{ formatCurrency(reportData.equity.profit) }}</b></div>
                                <div class="oxar-line is-total"><span>Total liabilities &amp; equity</span><b>@{{ formatCurrency(reportData.total_liabilities_and_equity) }}</b></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- detail popup (P&L lines) -->
        <div class="modal fade oxarm" id="showDetails" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxarm-head">
                        <span class="oxarm-head-ico"><i class="ti ti-list-details"></i></span>
                        <div>
                            <h5>@{{ popup_title }}</h5>
                            <p>@{{ prettyDate(start_date) }} – @{{ prettyDate(end_date) }} · @{{ sectionRows.length }} vouchers</p>
                        </div>
                        <button type="button" class="oxarm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxarm-body">
                        <div class="oxarm-sec p-0">
                            <div class="oxar-search m-2" v-if="sectionRows.length > 8">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="popupSearch" placeholder="Filter by voucher or document no">
                            </div>
                            <div class="oxar-popup-list">
                                <table class="oxar-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Voucher</th>
                                            <th v-if="docLabel">@{{ docLabel }}</th>
                                            <th>Date</th>
                                            <th class="text-end">Debit</th>
                                            <th class="text-end">Credit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="!filteredSectionRows.length"><td :colspan="docLabel ? 6 : 5" class="oxar-none">No vouchers.</td></tr>
                                        <tr v-for="(item, index) in filteredSectionRows" :key="'s' + index">
                                            <td class="oxar-meta">@{{ index + 1 }}</td>
                                            <td>
                                                <a v-if="item && item.voucher && item.voucher.id" class="oxar-link" :href="base_url + '/admin/voucher-info/' + item.voucher.id" target="_blank">@{{ item.voucher.voucher_no }}</a>
                                                <span v-else>—</span>
                                            </td>
                                            <td v-if="docLabel">
                                                <a v-if="docLink(item)" class="oxar-link" :href="docLink(item)" target="_blank">@{{ docNo(item) }}</a>
                                                <span v-else>—</span>
                                            </td>
                                            <td><span class="oxar-when">@{{ item && item.voucher ? prettyDate(item.voucher.voucher_date) : '—' }}</span></td>
                                            <td class="text-end oxar-dr">@{{ Number(item && item.debit) > 0 ? formatCurrency(item.debit) : '' }}</td>
                                            <td class="text-end oxar-cr">@{{ Number(item && item.credit) > 0 ? formatCurrency(item.credit) : '' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="oxarm-foot">
                        <button type="button" class="oxarm-btn oxarm-btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- General Ledger entry details modal -->
        <div class="modal fade oxarm" id="glEntryModal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content" v-if="selectedGlEntry">
                    <div class="oxarm-head">
                        <span class="oxarm-head-ico" style="background:linear-gradient(135deg,#0891b2,#29a8ff)"><i class="ti ti-file-description"></i></span>
                        <div>
                            <h5>@{{ selectedGlEntry.description }}</h5>
                            <p>@{{ selectedGlEntry.entry_number }} · @{{ prettyDate(selectedGlEntry.date) }}</p>
                        </div>
                        <button type="button" class="oxarm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxarm-body">
                        <div class="oxarm-info">
                            <div>
                                <small>Date</small>
                                <b>@{{ prettyDate(selectedGlEntry.date) }}</b>
                            </div>
                            <div>
                                <small>Debit / Credit</small>
                                <b class="oxar-dr" v-if="Number(selectedGlEntry.debit) > 0">Dr @{{ formatCurrency(selectedGlEntry.debit) }}</b>
                                <b class="oxar-cr" v-else-if="Number(selectedGlEntry.credit) > 0">Cr @{{ formatCurrency(selectedGlEntry.credit) }}</b>
                                <b v-else>0.00</b>
                            </div>
                            <div>
                                <small>Running balance</small>
                                <b>@{{ formatCurrency(selectedGlEntry.balance) }}</b>
                            </div>
                            <div v-if="selectedGlEntry.voucher_no || selectedGlEntry.voucher_id">
                                <small>Voucher</small>
                                <b>
                                    <a v-if="selectedGlEntry.voucher_id" class="oxar-link"
                                        :href="base_url + '/admin/voucher-info/' + selectedGlEntry.voucher_id" target="_blank">
                                        @{{ selectedGlEntry.voucher_no || ('Voucher #' + selectedGlEntry.voucher_id) }}
                                    </a>
                                    <span v-else>@{{ selectedGlEntry.voucher_no }}</span>
                                </b>
                            </div>
                            <div>
                                <small>Posted by</small>
                                <b>@{{ selectedGlEntry.posted_by || selectedGlEntry.created_by || 'System' }}</b>
                            </div>
                            <div v-if="entrySourceLink(selectedGlEntry)">
                                <small>Source document</small>
                                <b>
                                    <a class="oxar-link" :href="entrySourceLink(selectedGlEntry)" target="_blank">
                                        @{{ entrySourceLabel(selectedGlEntry) }} <i class="ti ti-external-link"></i>
                                    </a>
                                </b>
                            </div>
                        </div>

                        <div class="oxarm-sec mb-2 p-2 px-3" v-if="selectedGlEntry.entry_description || selectedGlEntry.notes">
                            <p class="oxarm-note mb-0" v-if="selectedGlEntry.entry_description">
                                <small class="text-muted fw-bold text-uppercase d-block" style="font-size:10.5px">Narration</small>
                                @{{ selectedGlEntry.entry_description }}
                            </p>
                            <p class="oxarm-note mb-0 mt-1" v-if="selectedGlEntry.notes">
                                <small class="text-muted fw-bold text-uppercase d-block" style="font-size:10.5px">Notes</small>
                                @{{ selectedGlEntry.notes }}
                            </p>
                        </div>

                        <div class="oxarm-sec p-0" v-if="selectedGlEntry.lines && selectedGlEntry.lines.length">
                            <div class="oxar-popup-list">
                                <table class="oxar-table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Account</th>
                                            <th>Line description</th>
                                            <th class="text-end">Debit</th>
                                            <th class="text-end">Credit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(line, li) in selectedGlEntry.lines" :key="'gl-line-' + li"
                                            :class="{ 'oxarm-line-current': line.is_current_account }">
                                            <td>
                                                <div class="oxar-strong">@{{ line.account_name || 'N/A' }}</div>
                                                <span class="oxar-meta">@{{ line.account_code || '' }}</span>
                                            </td>
                                            <td>@{{ line.description || '—' }}</td>
                                            <td class="text-end oxar-dr">@{{ line.type === 'debit' ? formatCurrency(line.amount) : '' }}</td>
                                            <td class="text-end oxar-cr">@{{ line.type === 'credit' ? formatCurrency(line.amount) : '' }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="oxarm-foot">
                        <a v-if="entrySourceLink(selectedGlEntry)" :href="entrySourceLink(selectedGlEntry)" target="_blank"
                            class="oxarm-btn oxarm-btn-primary">
                            <i class="ti ti-external-link"></i>Open @{{ entrySourceLabel(selectedGlEntry) }}
                        </a>
                        <button type="button" class="oxarm-btn oxarm-btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Searchable account dropdown (same component as the Vouchers page).
        Vue.component('ox-account-picker', {
            props: {
                value: { default: '' },
                accounts: { type: Array, default: function() { return []; } },
                placeholder: { type: String, default: 'Choose account' }
            },
            data: function() {
                return { open: false, query: '', hi: 0 };
            },
            computed: {
                matches: function() {
                    var term = this.query.trim().toLowerCase();
                    if (!term) return this.accounts;
                    return this.accounts.filter(function(acc) {
                        return String(acc.name || '').toLowerCase().indexOf(term) !== -1 ||
                            String(acc.code || '').toLowerCase().indexOf(term) !== -1;
                    });
                },
                results: function() {
                    return this.matches.slice(0, 60);
                },
                selected: function() {
                    var id = this.value;
                    if (id === '' || id === null || id === undefined) return null;
                    return this.accounts.find(function(acc) {
                        return acc.id == id;
                    }) || null;
                }
            },
            methods: {
                toggle: function() {
                    this.open ? this.close() : this.show();
                },
                show: function() {
                    this.open = true;
                    this.query = '';
                    this.hi = 0;
                    var self = this;
                    this.$nextTick(function() {
                        if (self.$refs.search) self.$refs.search.focus();
                    });
                },
                close: function() {
                    this.open = false;
                },
                pick: function(acc) {
                    this.$emit('input', acc.id);
                    this.close();
                },
                move: function(step) {
                    if (!this.results.length) return;
                    this.hi = (this.hi + step + this.results.length) % this.results.length;
                    var self = this;
                    this.$nextTick(function() {
                        var el = self.$el.querySelector('.oxap-opt.hi');
                        if (el && el.scrollIntoView) el.scrollIntoView({ block: 'nearest' });
                    });
                },
                enter: function() {
                    if (this.results[this.hi]) this.pick(this.results[this.hi]);
                },
                onDoc: function(event) {
                    if (this.open && !this.$el.contains(event.target)) this.close();
                }
            },
            watch: {
                query: function() {
                    this.hi = 0;
                }
            },
            mounted: function() {
                document.addEventListener('mousedown', this.onDoc);
            },
            beforeDestroy: function() {
                document.removeEventListener('mousedown', this.onDoc);
            },
            template: '' +
                '<div class="oxap" :class="{ open: open }">' +
                '  <button type="button" class="oxap-btn" v-on:click="toggle" v-on:keydown.down.prevent="show">' +
                '    <span v-if="selected" class="oxap-val"><b>@{{ selected.name }}</b><small>@{{ selected.code }}</small></span>' +
                '    <span v-else class="oxap-ph">@{{ placeholder }}</span>' +
                '    <i class="ti ti-chevron-down"></i>' +
                '  </button>' +
                '  <div class="oxap-drop" v-if="open">' +
                '    <div class="oxap-search"><i class="ti ti-search"></i>' +
                '      <input ref="search" type="text" v-model="query" placeholder="Type name or code"' +
                '        v-on:keydown.down.prevent="move(1)" v-on:keydown.up.prevent="move(-1)"' +
                '        v-on:keydown.enter.prevent="enter" v-on:keydown.esc.prevent="close">' +
                '    </div>' +
                '    <div class="oxap-list">' +
                '      <button type="button" v-for="(acc, i) in results" :key="acc.id" class="oxap-opt"' +
                '        :class="{ hi: i === hi, sel: selected && selected.id === acc.id }"' +
                '        v-on:mouseenter="hi = i" v-on:click="pick(acc)">' +
                '        <span><b>@{{ acc.name }}</b><small>@{{ acc.code }}</small></span>' +
                '      </button>' +
                '      <div class="oxap-none" v-if="!results.length">No account matches "@{{ query }}"</div>' +
                '    </div>' +
                '    <div class="oxap-more" v-if="matches.length > results.length">Showing @{{ results.length }} of @{{ matches.length }} — keep typing to narrow down</div>' +
                '  </div>' +
                '</div>'
        });

        function ymdLocal(d) {
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        }

        var app = new Vue({
            el: '#app',
            data: {
                base_url: "{{ url('/') }}",
                activeReport: null,
                loading: false,
                reportData: null,
                startDate: ymdLocal(new Date(new Date().getFullYear(), new Date().getMonth(), 1)),
                endDate: ymdLocal(new Date()),
                currentDate: ymdLocal(new Date()),
                quickKey: 'month',
                selectedAccount: '',
                selectedCashBankAccount: '',
                accounts: [],
                cashBankAccounts: [],
                financialYears: [],
                financialYearId: '',
                tableSearch: '',
                hideZero: true,

                sections: [],
                popupSearch: '',
                start_date: '',
                end_date: '',
                popup_title: '',
                title: '',
                selectedGlEntry: null,
                expanded: {
                    indirectExpenses: false,
                    indirectIncome: false
                },

                reports: [
                    { key: 'trial_balance', title: 'Trial Balance', desc: 'Debit & credit balances', icon: 'scale', color: '#1f8de8' },
                    { key: 'day_book', title: 'Day Book', desc: 'Every entry, day by day', icon: 'book', color: '#6a2fc9' },
                    { key: 'cash_book', title: 'Cash Book', desc: 'Cash & bank in / out', icon: 'cash', color: '#0f9d63' },
                    { key: 'general_ledger', title: 'General Ledger', desc: 'One account in detail', icon: 'file-text', color: '#0891b2' },
                    { key: 'income_statement', title: 'Profit & Loss', desc: 'Trading and P&L', icon: 'chart-bar', color: '#c2185b' },
                    { key: 'balance_sheet', title: 'Balance Sheet', desc: 'Assets & liabilities', icon: 'report-money', color: '#f59e0b' }
                ],
                quickRanges: [
                    { key: 'today', label: 'Today' },
                    { key: 'month', label: 'This month' },
                    { key: 'last_month', label: 'Last month' },
                    { key: 'quarter', label: 'Last 3 months' },
                    { key: 'year', label: 'This year' }
                ]
            },

            computed: {
                currentReport: function() {
                    var key = this.activeReport;
                    return this.reports.find(function(r) {
                        return r.key === key;
                    }) || this.reports[0];
                },
                reportTitle: function() {
                    if (this.activeReport === 'cash_book' && this.reportData && this.reportData.cash_account) {
                        return this.reportData.cash_account.name + ' Book';
                    }
                    if (this.activeReport === 'general_ledger' && this.reportData && this.reportData.account) {
                        return this.reportData.account.name + ' · Ledger';
                    }
                    return this.currentReport.title;
                },
                periodText: function() {
                    if (this.activeReport === 'balance_sheet') return 'As at ' + this.prettyDate(this.endDate);
                    return this.prettyDate(this.startDate) + ' – ' + this.prettyDate(this.endDate);
                },
                searchable: function() {
                    return ['trial_balance', 'day_book', 'cash_book', 'general_ledger'].indexOf(this.activeReport) !== -1;
                },
                term: function() {
                    return this.tableSearch.trim().toLowerCase();
                },
                tbRows: function() {
                    var term = this.term;
                    var hideZero = this.hideZero;
                    return ((this.reportData && this.reportData.accounts) || []).filter(function(row) {
                        if (hideZero && !(Number(row.debit) > 0) && !(Number(row.credit) > 0)) return false;
                        if (!term) return true;
                        return String(row.account_name || '').toLowerCase().indexOf(term) !== -1 ||
                            String(row.account_code || '').toLowerCase().indexOf(term) !== -1;
                    });
                },
                dayBookEntries: function() {
                    var term = this.term;
                    var list = (this.reportData && this.reportData.transactions) || [];
                    if (!term) return list;
                    return list.filter(function(entry) {
                        if (String(entry.entry_number || '').toLowerCase().indexOf(term) !== -1) return true;
                        return (entry.lines || []).some(function(line) {
                            return String(line.account_name || '').toLowerCase().indexOf(term) !== -1;
                        });
                    });
                },
                glRows: function() {
                    var term = this.term;
                    var list = (this.reportData && this.reportData.transactions) || [];
                    if (!term) return list;
                    return list.filter(function(entry) {
                        return String(entry.description || '').toLowerCase().indexOf(term) !== -1 ||
                            String(entry.entry_number || '').toLowerCase().indexOf(term) !== -1;
                    });
                },
                glTotals: function() {
                    var list = (this.reportData && this.reportData.transactions) || [];
                    return list.reduce(function(sum, entry) {
                        sum.debit += Number(entry.debit) || 0;
                        sum.credit += Number(entry.credit) || 0;
                        return sum;
                    }, { debit: 0, credit: 0 });
                },
                bsAssets: function() {
                    return ((this.reportData && this.reportData.assets && this.reportData.assets.accounts) || []).filter(function(item) {
                        return Number(item.balance) > 0;
                    });
                },
                bsLiabilities: function() {
                    return (this.reportData && this.reportData.liabilities && this.reportData.liabilities.accounts) || [];
                },
                sectionRows: function() {
                    return Array.isArray(this.sections) ? this.sections : Object.values(this.sections || {});
                },
                docLabel: function() {
                    var labels = {
                        sales: 'Order',
                        purchases: 'Purchase',
                        salesReturn: 'Sales return',
                        purchaseReturn: 'Purchase return'
                    };
                    return labels[this.title] || '';
                },
                filteredSectionRows: function() {
                    var term = this.popupSearch.trim().toLowerCase();
                    var self = this;
                    if (!term) return this.sectionRows;
                    return this.sectionRows.filter(function(item) {
                        var voucherNo = item && item.voucher ? String(item.voucher.voucher_no || '') : '';
                        return voucherNo.toLowerCase().indexOf(term) !== -1 ||
                            String(self.docNo(item) || '').toLowerCase().indexOf(term) !== -1;
                    });
                }
            },

            watch: {
                activeReport: function() {
                    this.tableSearch = '';
                }
            },

            mounted: function() {
                this.loadAccounts();
                this.getFinancialYearList();
                this.loadCashBankAccounts();
                this.getLoggedUserInfo();
            },

            methods: {
                toast: function(type, message) {
                    if (window.Vue && Vue.$toast && Vue.$toast[type]) {
                        Vue.$toast[type](message, type === 'success' ? 'Success' : 'Error');
                    } else {
                        alert(message);
                    }
                },
                prettyDate: function(date) {
                    if (!date) return '—';
                    var text = String(date);
                    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    if (!/^\d{4}-\d{2}-\d{2}/.test(text) || text.length > 10) {
                        // timestamps: show the local calendar day
                        var parsed = new Date(text);
                        if (isNaN(parsed.getTime())) return text;
                        text = ymdLocal(parsed);
                    }
                    var p = text.substring(0, 10).split('-');
                    return Number(p[2]) + ' ' + months[Number(p[1]) - 1] + ' ' + p[0];
                },
                formatCurrency: function(amount) {
                    return new Intl.NumberFormat('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(Number(amount) || 0);
                },
                cashRows: function(side) {
                    var term = this.term;
                    var list = (this.reportData && this.reportData[side]) || [];
                    if (!term) return list;
                    return list.filter(function(entry) {
                        return String(entry.description || '').toLowerCase().indexOf(term) !== -1 ||
                            String(entry.contra_account_name || '').toLowerCase().indexOf(term) !== -1 ||
                            String(entry.entry_number || '').toLowerCase().indexOf(term) !== -1;
                    });
                },

                // ---- period ----
                changeDate: function() {
                    var id = this.financialYearId;
                    var year = this.financialYears.find(function(item) {
                        return item.id == id;
                    });
                    if (year) {
                        this.startDate = String(year.start_date).substring(0, 10);
                        this.endDate = String(year.end_date).substring(0, 10);
                        this.quickKey = '';
                    }
                },
                onDateEdited: function() {
                    this.quickKey = '';
                    this.financialYearId = '';
                },
                applyQuick: function(key) {
                    var now = new Date();
                    var y = now.getFullYear();
                    var m = now.getMonth();
                    var start = null;
                    var end = now;
                    if (key === 'today') start = now;
                    if (key === 'month') start = new Date(y, m, 1);
                    if (key === 'last_month') {
                        start = new Date(y, m - 1, 1);
                        end = new Date(y, m, 0);
                    }
                    if (key === 'quarter') start = new Date(y, m - 2, 1);
                    if (key === 'year') start = new Date(y, 0, 1);
                    this.startDate = ymdLocal(start);
                    this.endDate = ymdLocal(end);
                    this.financialYearId = '';
                    this.quickKey = key;
                },

                // ---- P&L details ----
                toggleSection: function(section) {
                    this.expanded[section] = !this.expanded[section];
                },
                popupSection: function(title, section, data, index, additional) {
                    this.popup_title = title;
                    this.title = section;
                    this.popupSearch = '';
                    this.start_date = data.start_date;
                    this.end_date = data.end_date;
                    var rows = [];
                    if (section === 'sales') rows = data.sales.salesVouchers;
                    if (section === 'salesReturn') rows = data.salesReturn.salesReturnVouchers;
                    if (section === 'purchases') rows = data.purchases.purchaseVouchers;
                    if (section === 'purchaseReturn') rows = data.purchaseReturn.purchaseReturnVouchers;
                    if ((section === 'indirectExpenses' || section === 'indirectIncome') && additional == 1) {
                        var account = data[section].accounts[index];
                        rows = (data[section].vouchers || {})[account.id] || [];
                    }
                    this.sections = rows || [];
                    $('#showDetails').modal('show');
                },
                docNo: function(item) {
                    var v = item && item.voucher;
                    if (!v) return '';
                    if (this.title === 'sales') return v.order ? v.order.order_no : '';
                    if (this.title === 'purchases') return v.purchase ? v.purchase.purchase_no : '';
                    if (this.title === 'salesReturn') return v.sales_return ? v.sales_return.return_no : '';
                    if (this.title === 'purchaseReturn') return v.purchase_return ? v.purchase_return.return_no : '';
                    return '';
                },
                docLink: function(item) {
                    var v = item && item.voucher;
                    if (!v) return '';
                    var base = this.base_url + '/admin/';
                    if (this.title === 'sales' && v.order) return base + 'order-info/' + v.order.id;
                    if (this.title === 'purchases' && v.purchase) return base + 'purchase-info/' + v.purchase.id;
                    if (this.title === 'salesReturn' && v.sales_return) return base + 'sales-return-info/' + v.sales_return.id;
                    if (this.title === 'purchaseReturn' && v.purchase_return) return base + 'purchase-return-info/' + v.purchase_return.id;
                    return '';
                },
                openGlEntry: function(entry) {
                    if (!entry) return;
                    this.selectedGlEntry = entry;
                    this.$nextTick(function() {
                        $('#glEntryModal').modal('show');
                    });
                },
                entrySourceLink: function(entry) {
                    if (!entry || !entry.reference_type || !entry.reference) return '';
                    var refType = String(entry.reference_type);
                    var base = this.base_url + '/admin/';
                    if (refType === 'App\\Models\\Order' || refType === 'App\\Models\\CreditOrdre') return base + 'order-info/' + entry.reference;
                    if (refType === 'App\\Models\\Purchase') return base + 'purchase-info/' + entry.reference;
                    if (refType === 'App\\Models\\SalesReturn') return base + 'sales-return-info/' + entry.reference;
                    if (refType === 'App\\Models\\PurchaseReturn') return base + 'purchase-return-info/' + entry.reference;
                    if (refType === 'App\\Models\\Voucher') return base + 'voucher-info/' + entry.reference;
                    if (entry.voucher_id) return base + 'voucher-info/' + entry.voucher_id;
                    return '';
                },
                entrySourceLabel: function(entry) {
                    if (!entry) return 'Document';
                    var refType = String(entry.reference_type || '');
                    if (refType === 'App\\Models\\Order' || refType === 'App\\Models\\CreditOrdre') return 'Order Details';
                    if (refType === 'App\\Models\\Purchase') return 'Purchase Details';
                    if (refType === 'App\\Models\\SalesReturn') return 'Sales Return Details';
                    if (refType === 'App\\Models\\PurchaseReturn') return 'Purchase Return Details';
                    if (refType === 'App\\Models\\Voucher' || entry.voucher_id) return 'Voucher Details';
                    return 'Document';
                },

                // ---- data ----
                loadAccounts: function() {
                    var self = this;
                    axios.get('/api/accounting/accounts-list').then(function(response) {
                        if (response.data.status === 'Success') self.accounts = response.data.data || [];
                    }).catch(function() {});
                },
                getFinancialYearList: function() {
                    var self = this;
                    axios.get('/api/financial-year/list', { params: { platform: 'api' } }).then(function(response) {
                        if (response.data.status === 'Success') self.financialYears = response.data.data || [];
                    }).catch(function() {});
                },
                loadCashBankAccounts: function() {
                    var self = this;
                    axios.get('/api/accounting/cash-bank-accounts-list', {
                        params: { include_inactive: true }
                    }).then(function(response) {
                        if (response.data.status === 'Success') self.cashBankAccounts = response.data.data || [];
                    }).catch(function() {});
                },
                loadReport: function(reportType) {
                    if (this.activeReport === reportType) return;
                    this.activeReport = reportType;
                    this.reportData = null;
                    this.expanded = { indirectExpenses: false, indirectIncome: false };
                },
                fetchReport: function() {
                    if (!this.activeReport) return;
                    if (!this.startDate || !this.endDate) {
                        this.toast('error', 'Choose a start and end date.');
                        return;
                    }
                    if (this.activeReport === 'general_ledger' && !this.selectedAccount) {
                        this.toast('error', 'Choose an account for the ledger.');
                        return;
                    }
                    var report = this.activeReport;
                    var params = {
                        start_date: this.startDate,
                        current_date: this.currentDate,
                        end_date: this.endDate,
                        account_id: this.selectedAccount,
                        financialYearId: this.financialYearId
                    };
                    if (report === 'cash_book' && this.selectedCashBankAccount) params.account_code = this.selectedCashBankAccount;

                    this.loading = true;
                    this.reportData = null;
                    var self = this;
                    axios.get('/api/accounting/' + report.replace('_', '-'), { params: params }).then(function(response) {
                        if (self.activeReport !== report) return;
                        if (response.data.status === 'Success') {
                            self.reportData = response.data.data;
                        } else {
                            self.toast('error', response.data.message || 'Could not build the report');
                        }
                    }).catch(function(error) {
                        if (self.activeReport !== report) return;
                        var message = (error.response && error.response.data && error.response.data.message) || 'Could not build the report';
                        self.toast('error', message);
                    }).then(function() {
                        if (self.activeReport === report) self.loading = false;
                    });
                },
                printReport: function() {
                    window.print();
                },
                exportQuery: function() {
                    var query = '?report=' + encodeURIComponent(this.activeReport || '') +
                        '&start_date=' + encodeURIComponent(this.startDate || '') +
                        '&end_date=' + encodeURIComponent(this.endDate || '') +
                        '&financialYearId=' + encodeURIComponent(this.financialYearId || '') +
                        '&account_id=' + encodeURIComponent(this.selectedAccount || '');
                    if (this.activeReport === 'cash_book' && this.selectedCashBankAccount) {
                        query += '&account_code=' + encodeURIComponent(this.selectedCashBankAccount);
                    }
                    return query;
                },
                canExport: function() {
                    if (!this.activeReport) {
                        this.toast('error', 'Choose a report first.');
                        return false;
                    }
                    if (!this.startDate || !this.endDate) {
                        this.toast('error', 'Choose a start and end date.');
                        return false;
                    }
                    if (this.activeReport === 'general_ledger' && !this.selectedAccount) {
                        this.toast('error', 'Choose an account for the ledger.');
                        return false;
                    }
                    return true;
                },
                exportToPDF: function() {
                    if (!this.canExport()) return;
                    window.open("{{ route('accounting-reports.pdf') }}" + this.exportQuery(), '_self');
                },
                exportToExcel: function() {
                    if (!this.canExport()) return;
                    window.open("{{ route('accounting-reports.excel') }}" + this.exportQuery(), '_self');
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
            }
        });
    </script>
@endsection
