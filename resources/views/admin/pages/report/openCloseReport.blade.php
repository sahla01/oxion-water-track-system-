@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxoc,
        .oxocm {
            --oxoc-brand: #c2185b;
            --oxoc-brand-2: #ff4f8b;
            --oxoc-water: #1f8de8;
            --oxoc-ink: #14233a;
            --oxoc-muted: #7a8aa0;
            --oxoc-border: #e8eef5;
        }

        .oxoc-anim { animation: oxocUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxocUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxoc .page-header .oxoc-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxoc-muted);
        }

        .oxoc-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxoc-btn {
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

        .oxoc-btn i { font-size: 16px; }
        .oxoc-btn:hover { transform: translateY(-1px); }

        .oxoc-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxoc-brand), var(--oxoc-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxoc-btn-primary:hover { color: #fff; }

        .oxoc-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxoc-border);
        }

        .oxoc-btn-light:hover { color: var(--oxoc-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxoc-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxoc-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxoc-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxoc-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxoc-stat-ico {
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

        .oxoc-stat-txt { min-width: 0; }

        .oxoc-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxoc-muted);
        }

        .oxoc-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxoc-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxoc-stat-txt small { display: block; font-size: 11.5px; color: var(--oxoc-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxoc-panel {
            background: #fff;
            border: 1px solid var(--oxoc-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxoc-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxoc-border); }

        .oxoc-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxoc-toolbar-row + .oxoc-toolbar-row { margin-top: 10px; }

        .oxoc-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxoc-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxoc-search input,
        .oxoc-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxoc-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxoc-ink);
            outline: none;
        }

        .oxoc-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxoc-select { padding: 0 10px; min-width: 140px; }

        .oxoc-search input:focus,
        .oxoc-select:focus {
            background: #fff;
            border-color: var(--oxoc-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxoc-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxoc-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxoc-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxoc-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxoc-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxoc-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxoc-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxoc-brand));
        }

        .oxoc-chip.active .dot { background: #fff; }

        .oxoc-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxoc-muted);
        }

        .oxoc-period b { color: var(--oxoc-ink); }

        /* ---------- table ---------- */
        .oxoc-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxoc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxoc-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxoc-muted);
            border-bottom: 1px solid var(--oxoc-border);
            white-space: nowrap;
        }

        .oxoc-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxoc-border);
            vertical-align: middle;
        }

        .oxoc-table tbody tr:hover { background: #f9fbfe; }
        .oxoc-table tbody tr:last-child td { border-bottom: 0; }
        .oxoc-table tbody tr.is-cancelled td { opacity: .6; }

        .oxoc-no {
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

        .oxoc-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxoc-mark {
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

        .oxoc-name { font-weight: 700; color: var(--oxoc-ink); line-height: 1.25; }
        .oxoc-meta { display: block; font-size: 12px; color: var(--oxoc-muted); }
        .oxoc-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxoc-when i { color: #8aa0ba; margin-right: 4px; }
        .oxoc-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxoc-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxoc-net { font-weight: 800; color: var(--oxoc-brand); font-size: 14px; white-space: nowrap; }

        .oxoc-pill {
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

        .oxoc-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxoc-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxoc-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxoc-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxoc-icon-btn:hover { color: #fff; background: var(--oxoc-water); border-color: var(--oxoc-water); }
        .oxoc-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxoc-pay-btn {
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

        .oxoc-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxoc-cards { display: none; padding: 10px; gap: 10px; }
        .oxoc-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxoc-border); }

        .oxoc-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxoc-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxoc-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxoc-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxoc-muted); }
        .oxoc-card-grid b { font-size: 13px; color: var(--oxoc-ink); }

        .oxoc-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxoc-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxocShimmer 1.2s linear infinite;
        }

        @keyframes oxocShimmer { to { background-position: -200% 0; } }

        .oxoc-empty { text-align: center; padding: 40px 16px; color: var(--oxoc-muted); }

        .oxoc-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxoc-brand);
            background: #fff0f5;
        }

        .oxoc-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxoc-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxoc-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxoc-border);
        }

        .oxoc-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxoc-muted);
            flex-wrap: wrap;
        }

        .oxoc-foot-info b { color: var(--oxoc-ink); }

        .oxoc-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxoc-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxoc-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxoc-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxoc-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxoc-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxoc-brand), var(--oxoc-brand-2));
        }

        /* ---------- modals ---------- */
        .oxocm .modal-dialog { max-width: 720px; }
        .oxocm.oxocm-sm .modal-dialog { max-width: 520px; }

        .oxocm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxocm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxocm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxocm-head-ico {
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

        .oxocm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxocm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxocm-close {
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

        .oxocm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxocm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxocm-sec-title {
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

        .oxocm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxocm-field { margin-bottom: 12px; }

        .oxocm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxocm-field .req { color: #e11d48; }
        .oxocm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxocm-input { position: relative; }

        .oxocm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxocm .form-control,
        .oxocm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxocm .oxocm-input .form-control,
        .oxocm .oxocm-input .form-select { padding-left: 36px; }

        .oxocm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxocm .form-control:focus,
        .oxocm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxocm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxocm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxocm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxocm-total b { font-size: 16px; color: #14233a; }
        .oxocm-total.is-minus b { color: #e11d48; }

        .oxocm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxocm-total.is-net small,
        .oxocm-total.is-net b { color: #fff; }

        .oxocm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxocm-btn {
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

        .oxocm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxocm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxocm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxocm-btn-primary:disabled,
        .oxocm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxocm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxocm-paycard .oxoc-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxocm-paycard-amt { margin-left: auto; text-align: right; }
        .oxocm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxocm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxocm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxocm-mode {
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

        .oxocm-mode input { display: none; }
        .oxocm-mode i { font-size: 18px; color: #94a6bd; }

        .oxocm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxocm-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxocm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxocm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxocm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxocm-info b { font-size: 13.5px; color: #14233a; }

        .oxocm-lines { list-style: none; margin: 0; padding: 0; }

        .oxocm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxocm-lines li:last-child { border-bottom: 0; }
        .oxocm-lines li b { color: #14233a; }
        .oxocm-lines li.plus b { color: #0f9d63; }
        .oxocm-lines li.minus b { color: #e11d48; }
        .oxocm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxocm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxocm-lines li.net b { color: #fff; font-size: 16px; }

        .oxocm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxoc-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxoc-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxoc-stat { padding: 10px; gap: 8px; }
            .oxoc-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxoc-stat-txt b { font-size: 15px; }
            .oxoc-table-wrap { display: none; }
            .oxoc-cards { display: grid; }
            .oxoc-actions { margin-top: 10px; justify-content: stretch; }
            .oxoc-actions .oxoc-btn { flex: 1; }
            .oxoc-select { flex: 1 1 120px; }
            .oxoc-period { margin-left: 0; width: 100%; }
            .oxoc-foot { justify-content: center; }
            .oxocm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxocm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxocm-totals,
            .oxocm-info { grid-template-columns: 1fr 1fr; }
            .oxocm-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- open close report extras ---------- */
        .oxoc-select { max-width: 220px; }

        .oxoc-range {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            margin: 0;
            padding: 0 10px;
            border-radius: 12px;
            border: 1.5px solid var(--oxoc-border);
            background: #f8fafd;
        }

        .oxoc-range span { font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #8aa0ba; }
        .oxoc-range input { width: 128px; border: 0; background: transparent; font-size: 13px; color: var(--oxoc-ink); outline: none; }
        .oxoc-range:focus-within { background: #fff; border-color: var(--oxoc-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }

        .oxoc-quick {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxoc-border);
        }

        .oxoc-quick button {
            height: 30px;
            padding: 0 11px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxoc-quick button.active { background: #fff; color: var(--oxoc-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }

        .oxoc-chip em {
            font-style: normal;
            font-size: 11px;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 999px;
            background: #f3f6fb;
            color: #4a5d78;
        }

        .oxoc-chip.active em { background: rgba(255, 255, 255, .25); color: #fff; }

        .oxoc-no {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            background: #eef6ff;
            color: #1f8de8;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        a.oxoc-no:hover { color: #fff; background: #1f8de8; }
        .oxoc-mark i { font-size: 16px; }
        .oxoc-qty { font-weight: 800; color: var(--oxoc-ink); white-space: nowrap; }
        .oxoc-qty.is-bal { color: #b7791f; }

        .oxoc-sold { display: flex; align-items: center; gap: 8px; }
        .oxoc-sold small { min-width: 34px; font-size: 12px; font-weight: 700; color: #4a5d78; text-align: right; }
        .oxoc-bar { flex: 1; height: 7px; border-radius: 99px; background: #fdf0d9; overflow: hidden; }
        .oxoc-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #0f9d63, #34c98a); transition: width .5s ease; }

        .oxoc-table tfoot td {
            padding: 10px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--oxoc-ink);
            background: #f8fafd;
            border-top: 1px solid var(--oxoc-border);
        }

        .oxoc-card { cursor: pointer; }

        .oxocm .modal-dialog { max-width: 680px; }

        .oxocm-kpis {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxocm-kpis > div {
            padding: 9px 11px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
            border-top: 3px solid var(--c);
        }

        .oxocm-kpis small { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #7a8aa0; }
        .oxocm-kpis b { font-size: 17px; color: var(--c); }

        .oxocm-sec { max-height: 55vh; overflow-y: auto; padding: 6px 12px; }

        .oxocm-prod { padding: 9px 0; border-bottom: 1px dashed #e8eef5; }
        .oxocm-prod:last-child { border-bottom: 0; }
        .oxocm-prod-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 6px; }
        .oxocm-prod-nums { display: flex; gap: 14px; text-align: right; }
        .oxocm-prod-nums small { display: block; font-size: 10px; font-weight: 700; text-transform: uppercase; color: #94a6bd; }
        .oxocm-prod-nums b { font-size: 14px; color: #14233a; }
        .oxocm-prod-nums b.is-sold { color: #0f9d63; }
        .oxocm-prod-nums b.is-bal { color: #b7791f; }

        @media (max-width: 767.98px) {
            .oxoc-select { max-width: none; }
            .oxoc-range { flex: 1 1 140px; }
            .oxoc-range input { flex: 1; width: auto; }
            .oxocm-prod-top { flex-direction: column; align-items: flex-start; }
            .oxocm-prod-nums { width: 100%; justify-content: space-between; text-align: left; }
        }
    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxoc">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Open Close Report</h4>
                            <p class="oxoc-sub">Each vehicle day from opening load to closing — what went out and what came back.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxoc-actions">
                                <button type="button" class="oxoc-btn oxoc-btn-light" @click="exportToPDF()">
                                    <i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF
                                </button>
                                <button type="button" class="oxoc-btn oxoc-btn-light" @click="exportToExcel()">
                                    <i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxoc-stats">
                    <div class="oxoc-stat oxoc-anim" style="--c:#1f8de8">
                        <span class="oxoc-stat-ico"><i class="ti ti-truck-loading"></i></span>
                        <div class="oxoc-stat-txt">
                            <span>Vehicle days</span>
                            <b>@{{ Number(pagination.total || 0).toLocaleString() }}</b>
                            <small>@{{ statusCounts.started || 0 }} still open</small>
                        </div>
                    </div>
                    <div class="oxoc-stat oxoc-anim" style="--c:#6a2fc9;animation-delay:60ms">
                        <span class="oxoc-stat-ico"><i class="ti ti-packages"></i></span>
                        <div class="oxoc-stat-txt">
                            <span>Total loaded</span>
                            <b>@{{ qty(totalLoad) }}</b>
                            <small>units across all loads</small>
                        </div>
                    </div>
                    <div class="oxoc-stat oxoc-anim" style="--c:#0f9d63;animation-delay:120ms">
                        <span class="oxoc-stat-ico"><i class="ti ti-shopping-cart-check"></i></span>
                        <div class="oxoc-stat-txt">
                            <span>Sold / used</span>
                            <b>@{{ qty(soldTotal) }}</b>
                            <small>@{{ percent(soldTotal, totalLoad) }}% of the load</small>
                        </div>
                    </div>
                    <div class="oxoc-stat oxoc-anim" style="--c:#f59e0b;animation-delay:180ms">
                        <span class="oxoc-stat-ico"><i class="ti ti-package"></i></span>
                        <div class="oxoc-stat-txt">
                            <span>Balance</span>
                            <b>@{{ qty(balanceLoad) }}</b>
                            <small>units left on vehicles</small>
                        </div>
                    </div>
                </div>

                <div class="oxoc-panel oxoc-anim" style="animation-delay:80ms">
                    <div class="oxoc-toolbar">
                        <div class="oxoc-toolbar-row">
                            <div class="oxoc-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="filter_stock_code" @input="onSearchInput" placeholder="Search stock code">
                            </div>
                            <select class="oxoc-select" v-model="filter_vehicle_id" @change="getOpenCloseList(1)">
                                <option value="">All vehicles</option>
                                <option v-for="item in vehicleList" :key="item.id" :value="item.id">
                                    @{{ item.vehicle_name }} · @{{ item.vehicle_code }}
                                </option>
                            </select>
                            <label class="oxoc-range">
                                <span>From</span>
                                <input type="date" v-model="filter_start_date" :max="filter_end_date || null" @change="onDateEdited">
                            </label>
                            <label class="oxoc-range">
                                <span>To</span>
                                <input type="date" v-model="filter_end_date" :min="filter_start_date || null" @change="onDateEdited">
                            </label>
                            <div class="oxoc-quick">
                                <button type="button" :class="{ active: quickRange === 'today' }" @click="setQuickRange('today')">Today</button>
                                <button type="button" :class="{ active: quickRange === 'week' }" @click="setQuickRange('week')">7 days</button>
                                <button type="button" :class="{ active: quickRange === 'month' }" @click="setQuickRange('month')">This month</button>
                            </div>
                            <button type="button" class="oxoc-btn oxoc-btn-light" @click="resetFilter" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                        <div class="oxoc-toolbar-row">
                            <div class="oxoc-chips">
                                <button type="button" v-for="chip in statusChips" :key="chip.value" class="oxoc-chip"
                                    :class="{ active: filter_status === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setStatus(chip.value)">
                                    <span class="dot"></span>@{{ chip.label }} <em>@{{ chipCount(chip.value) }}</em>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxoc-table-wrap">
                        <table class="oxoc-table">
                            <thead>
                                <tr>
                                    <th>Stock</th>
                                    <th>Vehicle</th>
                                    <th>Opened</th>
                                    <th>Closed</th>
                                    <th class="text-end">Loaded</th>
                                    <th class="text-end">Balance</th>
                                    <th style="min-width:140px">Sold</th>
                                    <th>Status</th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxoc-skel" style="width:70px"></div></td>
                                        <td><div class="oxoc-skel" style="width:70%"></div></td>
                                        <td><div class="oxoc-skel" style="width:80px"></div></td>
                                        <td><div class="oxoc-skel" style="width:80px"></div></td>
                                        <td><div class="oxoc-skel ms-auto" style="width:50px"></div></td>
                                        <td><div class="oxoc-skel ms-auto" style="width:50px"></div></td>
                                        <td><div class="oxoc-skel" style="width:120px"></div></td>
                                        <td><div class="oxoc-skel" style="width:60px"></div></td>
                                        <td><div class="oxoc-skel ms-auto" style="width:32px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!openCloseList.length">
                                    <td colspan="9">
                                        <div class="oxoc-empty">
                                            <div class="oxoc-empty-ico"><i class="ti ti-truck-off"></i></div>
                                            <h6>No vehicle days found</h6>
                                            <p class="mb-0">Try another vehicle, date range or status.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="data in openCloseList" :key="data.id">
                                    <td>
                                        <a href="#" class="oxoc-no" @click.prevent="showOpenCloseListModal(data)">@{{ data.v_stock_code }}</a>
                                        <span class="oxoc-meta">@{{ data.user ? data.user.name : '—' }}</span>
                                    </td>
                                    <td>
                                        <div class="oxoc-person">
                                            <span class="oxoc-mark" :style="{ '--c': vehicleColor(data.vehicle_id) }"><i class="ti ti-truck"></i></span>
                                            <div>
                                                <div class="oxoc-name">@{{ data.vehicle ? data.vehicle.vehicle_name : '—' }}</div>
                                                <span class="oxoc-meta" v-if="data.vehicle">@{{ data.vehicle.vehicle_code }}<template v-if="data.vehicle.vehicle_plate_no"> · @{{ data.vehicle.vehicle_plate_no }}</template></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxoc-when">@{{ dayPart(data.approved_date) }}</span>
                                        <span class="oxoc-meta">@{{ timePart(data.approved_date) }}</span>
                                    </td>
                                    <td>
                                        <template v-if="data.closing_req_date">
                                            <span class="oxoc-when">@{{ dayPart(data.closing_req_date) }}</span>
                                            <span class="oxoc-meta">@{{ timePart(data.closing_req_date) }}</span>
                                        </template>
                                        <span class="oxoc-meta" v-else>—</span>
                                    </td>
                                    <td class="text-end"><span class="oxoc-qty">@{{ qty(rowLoad(data)) }}</span></td>
                                    <td class="text-end"><span class="oxoc-qty is-bal">@{{ qty(rowBalance(data)) }}</span></td>
                                    <td>
                                        <div class="oxoc-sold">
                                            <div class="oxoc-bar"><span :style="{ width: percent(rowLoad(data) - rowBalance(data), rowLoad(data)) + '%' }"></span></div>
                                            <small>@{{ percent(rowLoad(data) - rowBalance(data), rowLoad(data)) }}%</small>
                                        </div>
                                    </td>
                                    <td><span class="oxoc-pill" :style="{ '--c': statusMeta(data.day_status).color }">@{{ statusMeta(data.day_status).label }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="oxoc-icon-btn" title="Products" @click="showOpenCloseListModal(data)">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && openCloseList.length">
                                <tr>
                                    <td colspan="4" class="text-end">This page</td>
                                    <td class="text-end">@{{ qty(pageLoad) }}</td>
                                    <td class="text-end">@{{ qty(pageBalance) }}</td>
                                    <td>@{{ percent(pageLoad - pageBalance, pageLoad) }}% sold</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxoc-cards" v-if="!loading">
                        <div class="oxoc-empty" v-if="!openCloseList.length">
                            <div class="oxoc-empty-ico"><i class="ti ti-truck-off"></i></div>
                            <h6>No vehicle days found</h6>
                        </div>
                        <div class="oxoc-card" v-else v-for="data in openCloseList" :key="'c' + data.id" @click="showOpenCloseListModal(data)">
                            <div class="oxoc-card-top">
                                <div>
                                    <span class="oxoc-no">@{{ data.v_stock_code }}</span>
                                    <div class="oxoc-name mt-1">@{{ data.vehicle ? data.vehicle.vehicle_name : '—' }}</div>
                                    <span class="oxoc-meta">@{{ dayPart(data.approved_date) }} → @{{ data.closing_req_date ? dayPart(data.closing_req_date) : 'open' }}</span>
                                </div>
                                <span class="oxoc-pill" :style="{ '--c': statusMeta(data.day_status).color }">@{{ statusMeta(data.day_status).label }}</span>
                            </div>
                            <div class="oxoc-card-grid">
                                <div><small>Loaded</small><b>@{{ qty(rowLoad(data)) }}</b></div>
                                <div><small>Balance</small><b>@{{ qty(rowBalance(data)) }}</b></div>
                                <div><small>Sold</small><b>@{{ percent(rowLoad(data) - rowBalance(data), rowLoad(data)) }}%</b></div>
                            </div>
                        </div>
                    </div>

                    <div class="oxoc-foot" v-if="pagination.total">
                        <div class="oxoc-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString() }}</b></span>
                            <select v-model="page_length" @change="getOpenCloseList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxoc-pager">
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

        <!-- products of one vehicle day -->
        <div class="modal fade oxocm" id="openclose_list" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedOpenClose">
                    <div class="oxocm-head">
                        <span class="oxocm-head-ico"><i class="ti ti-truck-loading"></i></span>
                        <div>
                            <h5>@{{ selectedOpenClose.v_stock_code }} · @{{ selectedOpenClose.vehicle ? selectedOpenClose.vehicle.vehicle_name : '' }}</h5>
                            <p>
                                @{{ dayPart(selectedOpenClose.approved_date) }} @{{ timePart(selectedOpenClose.approved_date) }}
                                → @{{ selectedOpenClose.closing_req_date ? dayPart(selectedOpenClose.closing_req_date) + ' ' + timePart(selectedOpenClose.closing_req_date) : 'still open' }}
                                <template v-if="selectedOpenClose.user"> · @{{ selectedOpenClose.user.name }}</template>
                            </p>
                        </div>
                        <button type="button" class="oxocm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxocm-body">
                        <div class="oxocm-kpis">
                            <div style="--c:#6a2fc9"><small>Loaded</small><b>@{{ qty(rowLoad(selectedOpenClose)) }}</b></div>
                            <div style="--c:#0f9d63"><small>Sold / used</small><b>@{{ qty(rowLoad(selectedOpenClose) - rowBalance(selectedOpenClose)) }}</b></div>
                            <div style="--c:#f59e0b"><small>Balance</small><b>@{{ qty(rowBalance(selectedOpenClose)) }}</b></div>
                        </div>
                        <div class="oxocm-sec">
                            <div class="oxocm-prod" v-for="item in (selectedOpenClose.vehicle_load_stock_items || [])" :key="item.id">
                                <div class="oxocm-prod-top">
                                    <div>
                                        <div class="oxoc-name">@{{ item.product ? item.product.product_name : 'Product #' + item.product_id }}</div>
                                        <span class="oxoc-meta" v-if="item.product">@{{ item.product.product_code }}</span>
                                    </div>
                                    <div class="oxocm-prod-nums">
                                        <span><small>Loaded</small><b>@{{ qty(item.total_qty) }}</b></span>
                                        <span><small>Sold</small><b class="is-sold">@{{ qty(Number(item.total_qty) - Number(item.available_qty)) }}</b></span>
                                        <span><small>Balance</small><b class="is-bal">@{{ qty(item.available_qty) }}</b></span>
                                    </div>
                                </div>
                                <div class="oxoc-bar"><span :style="{ width: percent(Number(item.total_qty) - Number(item.available_qty), item.total_qty) + '%' }"></span></div>
                            </div>
                            <div class="oxoc-empty py-3" v-if="!(selectedOpenClose.vehicle_load_stock_items || []).length">No products on this load.</div>
                        </div>
                    </div>
                    <div class="oxocm-foot">
                        <button type="button" class="oxocm-btn oxocm-btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        function ymdLocal(d) {
            return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        }

        var app = new Vue({
            el: '#app',
            data: {
                loading: true,
                base_url: "{{ url('/') }}",
                openCloseList: [],
                vehicleList: [],
                selectedOpenClose: null,

                filter_start_date: '',
                filter_end_date: '',
                filter_stock_code: '',
                filter_vehicle_id: '',
                filter_status: '',
                quickRange: '',
                searchTimer: null,

                totalLoad: 0,
                balanceLoad: 0,
                statusCounts: {},
                statusChips: [
                    { value: '', label: 'All', color: '#c2185b' },
                    { value: 'started', label: 'Open', color: '#0f9d63' },
                    { value: 'closed', label: 'Closed', color: '#6a2fc9' }
                ],
                page_length: '25',
                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 3
            },

            computed: {
                hasFilters: function() {
                    return this.filter_start_date !== '' || this.filter_end_date !== '' || this.filter_stock_code !== '' ||
                        this.filter_vehicle_id !== '' || this.filter_status !== '';
                },
                soldTotal: function() {
                    return Math.max(0, (Number(this.totalLoad) || 0) - (Number(this.balanceLoad) || 0));
                },
                pageLoad: function() {
                    var self = this;
                    return this.openCloseList.reduce(function(sum, row) {
                        return sum + self.rowLoad(row);
                    }, 0);
                },
                pageBalance: function() {
                    var self = this;
                    return this.openCloseList.reduce(function(sum, row) {
                        return sum + self.rowBalance(row);
                    }, 0);
                },
                pagesNumber: function() {
                    if (!this.pagination.last_page) return [];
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

            mounted: function() {
                this.getOpenCloseList();
                this.getVehicleList();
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
                qty: function(n) {
                    return (Number(n) || 0).toLocaleString('en-IN');
                },
                percent: function(part, whole) {
                    whole = Number(whole) || 0;
                    if (whole <= 0) return 0;
                    return Math.max(0, Math.min(100, Math.round((Number(part) || 0) / whole * 100)));
                },
                rowLoad: function(row) {
                    return (row.vehicle_load_stock_items || []).reduce(function(sum, item) {
                        return sum + (Number(item.total_qty) || 0);
                    }, 0);
                },
                rowBalance: function(row) {
                    return (row.vehicle_load_stock_items || []).reduce(function(sum, item) {
                        return sum + (Number(item.available_qty) || 0);
                    }, 0);
                },
                // approved_date / closing_req_date are plain "YYYY-MM-DD HH:MM:SS" strings - read them as-is.
                dayPart: function(value) {
                    if (!value) return '—';
                    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    var p = String(value).substring(0, 10).split('-');
                    if (p.length !== 3) return value;
                    return Number(p[2]) + ' ' + months[Number(p[1]) - 1] + ' ' + p[0];
                },
                timePart: function(value) {
                    var m = String(value || '').match(/[ T](\d{2}):(\d{2})/);
                    if (!m) return '';
                    var h = Number(m[1]);
                    var suffix = h >= 12 ? 'PM' : 'AM';
                    h = h % 12 || 12;
                    return h + ':' + m[2] + ' ' + suffix;
                },
                vehicleColor: function(id) {
                    var colors = ['#1f8de8', '#c2185b', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    return colors[(Number(id) || 0) % colors.length];
                },
                statusMeta: function(status) {
                    if (status === 'started') return { label: 'Open', color: '#0f9d63' };
                    if (status === 'closed') return { label: 'Closed', color: '#6a2fc9' };
                    return { label: status || '—', color: '#7a8aa0' };
                },
                chipCount: function(value) {
                    var c = this.statusCounts || {};
                    if (!value) return (Number(c.started) || 0) + (Number(c.closed) || 0);
                    return Number(c[value]) || 0;
                },

                // ---- filters ----
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getOpenCloseList(1);
                    }, 350);
                },
                onDateEdited: function() {
                    this.quickRange = '';
                    this.getOpenCloseList(1);
                },
                setQuickRange: function(range) {
                    var today = new Date();
                    if (this.quickRange === range) {
                        this.quickRange = '';
                        this.filter_start_date = '';
                        this.filter_end_date = '';
                    } else {
                        this.quickRange = range;
                        var start = today;
                        if (range === 'week') start = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 6);
                        if (range === 'month') start = new Date(today.getFullYear(), today.getMonth(), 1);
                        this.filter_start_date = ymdLocal(start);
                        this.filter_end_date = ymdLocal(today);
                    }
                    this.getOpenCloseList(1);
                },
                setStatus: function(status) {
                    this.filter_status = status;
                    this.getOpenCloseList(1);
                },
                resetFilter: function() {
                    this.filter_vehicle_id = '';
                    this.filter_stock_code = '';
                    this.filter_end_date = '';
                    this.filter_start_date = '';
                    this.filter_status = '';
                    this.quickRange = '';
                    this.getOpenCloseList(1);
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getOpenCloseList(page);
                },

                // ---- data ----
                getOpenCloseList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('open-close-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        stock_code: this.filter_stock_code,
                        vehicle_id: this.filter_vehicle_id,
                        day_status: this.filter_status
                    }).then(function(response) {
                        var res = response.data || {};
                        self.openCloseList = (res.data && res.data.data) || [];
                        if (res.pagination) self.pagination = res.pagination;
                        self.totalLoad = res.totals ? res.totals.totalLoad : 0;
                        self.balanceLoad = res.totals ? res.totals.balanceLoad : 0;
                        self.statusCounts = res.status_counts || {};
                        self.loading = false;
                    }).catch(function(error) {
                        self.openCloseList = [];
                        self.loading = false;
                        var message = (error.response && error.response.data && error.response.data.message) || 'Could not load the report';
                        self.toast('error', message);
                    });
                },
                getVehicleList: function() {
                    var self = this;
                    axios.get('/api/vehicle/list', { params: { platform: 'api' } }).then(function(response) {
                        self.vehicleList = response.data.data || [];
                    }).catch(function() {});
                },
                showOpenCloseListModal: function(data) {
                    if (!data || !data.id) return;
                    this.selectedOpenClose = data;
                    this.$nextTick(function() {
                        $('#openclose_list').modal('show');
                    });
                },

                // ---- export (status filter is not part of the export) ----
                exportQuery: function() {
                    return '?vehicle_id=' + encodeURIComponent(this.filter_vehicle_id || '') +
                        '&start_date=' + encodeURIComponent(this.filter_start_date || '') +
                        '&end_date=' + encodeURIComponent(this.filter_end_date || '') +
                        '&stock_code=' + encodeURIComponent(this.filter_stock_code || '') +
                        '&day_status=' + encodeURIComponent(this.filter_status || '');
                },
                exportToPDF: function() {
                    window.open("{{ route('open-close-report-export-to-pdf') }}" + this.exportQuery(), '_self');
                },
                exportToExcel: function() {
                    window.open("{{ route('open-close-report-export-to-excel') }}" + this.exportQuery(), '_self');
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
