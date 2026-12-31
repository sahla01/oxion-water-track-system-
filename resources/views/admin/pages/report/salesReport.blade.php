@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxsl,
        .oxslm {
            --oxsl-brand: #c2185b;
            --oxsl-brand-2: #ff4f8b;
            --oxsl-water: #1f8de8;
            --oxsl-ink: #14233a;
            --oxsl-muted: #7a8aa0;
            --oxsl-border: #e8eef5;
        }

        .oxsl-anim { animation: oxslUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxslUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxsl .page-header .oxsl-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxsl-muted);
        }

        .oxsl-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxsl-btn {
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

        .oxsl-btn i { font-size: 16px; }
        .oxsl-btn:hover { transform: translateY(-1px); }

        .oxsl-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxsl-btn-primary:hover { color: #fff; }

        .oxsl-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxsl-border);
        }

        .oxsl-btn-light:hover { color: var(--oxsl-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxsl-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxsl-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxsl-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxsl-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxsl-stat-ico {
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

        .oxsl-stat-txt { min-width: 0; }

        .oxsl-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxsl-muted);
        }

        .oxsl-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxsl-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxsl-stat-txt small { display: block; font-size: 11.5px; color: var(--oxsl-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxsl-panel {
            background: #fff;
            border: 1px solid var(--oxsl-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxsl-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxsl-border); }

        .oxsl-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxsl-toolbar-row + .oxsl-toolbar-row { margin-top: 10px; }

        .oxsl-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxsl-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxsl-search input,
        .oxsl-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxsl-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxsl-ink);
            outline: none;
        }

        .oxsl-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxsl-select { padding: 0 10px; min-width: 140px; }

        .oxsl-search input:focus,
        .oxsl-select:focus {
            background: #fff;
            border-color: var(--oxsl-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxsl-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxsl-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxsl-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxsl-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxsl-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxsl-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxsl-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxsl-brand));
        }

        .oxsl-chip.active .dot { background: #fff; }

        .oxsl-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxsl-muted);
        }

        .oxsl-period b { color: var(--oxsl-ink); }

        /* ---------- table ---------- */
        .oxsl-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxsl-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxsl-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxsl-muted);
            border-bottom: 1px solid var(--oxsl-border);
            white-space: nowrap;
        }

        .oxsl-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxsl-border);
            vertical-align: middle;
        }

        .oxsl-table tbody tr:hover { background: #f9fbfe; }
        .oxsl-table tbody tr:last-child td { border-bottom: 0; }
        .oxsl-table tbody tr.is-cancelled td { opacity: .6; }

        .oxsl-no {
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

        .oxsl-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxsl-mark {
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

        .oxsl-name { font-weight: 700; color: var(--oxsl-ink); line-height: 1.25; }
        .oxsl-meta { display: block; font-size: 12px; color: var(--oxsl-muted); }
        .oxsl-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxsl-when i { color: #8aa0ba; margin-right: 4px; }
        .oxsl-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxsl-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxsl-net { font-weight: 800; color: var(--oxsl-brand); font-size: 14px; white-space: nowrap; }

        .oxsl-pill {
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

        .oxsl-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxsl-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxsl-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxsl-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxsl-icon-btn:hover { color: #fff; background: var(--oxsl-water); border-color: var(--oxsl-water); }
        .oxsl-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxsl-pay-btn {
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

        .oxsl-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxsl-cards { display: none; padding: 10px; gap: 10px; }
        .oxsl-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxsl-border); }

        .oxsl-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxsl-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxsl-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxsl-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxsl-muted); }
        .oxsl-card-grid b { font-size: 13px; color: var(--oxsl-ink); }

        .oxsl-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxsl-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxslShimmer 1.2s linear infinite;
        }

        @keyframes oxslShimmer { to { background-position: -200% 0; } }

        .oxsl-empty { text-align: center; padding: 40px 16px; color: var(--oxsl-muted); }

        .oxsl-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxsl-brand);
            background: #fff0f5;
        }

        .oxsl-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxsl-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxsl-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxsl-border);
        }

        .oxsl-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxsl-muted);
            flex-wrap: wrap;
        }

        .oxsl-foot-info b { color: var(--oxsl-ink); }

        .oxsl-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxsl-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxsl-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxsl-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxsl-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxsl-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2));
        }

        /* ---------- modals ---------- */
        .oxslm .modal-dialog { max-width: 720px; }
        .oxslm.oxslm-sm .modal-dialog { max-width: 520px; }

        .oxslm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxslm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxslm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxslm-head-ico {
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

        .oxslm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxslm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxslm-close {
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

        .oxslm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxslm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxslm-sec-title {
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

        .oxslm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxslm-field { margin-bottom: 12px; }

        .oxslm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxslm-field .req { color: #e11d48; }
        .oxslm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxslm-input { position: relative; }

        .oxslm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxslm .form-control,
        .oxslm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxslm .oxslm-input .form-control,
        .oxslm .oxslm-input .form-select { padding-left: 36px; }

        .oxslm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxslm .form-control:focus,
        .oxslm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxslm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxslm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxslm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxslm-total b { font-size: 16px; color: #14233a; }
        .oxslm-total.is-minus b { color: #e11d48; }

        .oxslm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxslm-total.is-net small,
        .oxslm-total.is-net b { color: #fff; }

        .oxslm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxslm-btn {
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

        .oxslm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxslm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxslm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxslm-btn-primary:disabled,
        .oxslm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxslm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxslm-paycard .oxsl-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxslm-paycard-amt { margin-left: auto; text-align: right; }
        .oxslm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxslm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxslm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxslm-mode {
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

        .oxslm-mode input { display: none; }
        .oxslm-mode i { font-size: 18px; color: #94a6bd; }

        .oxslm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxslm-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxslm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxslm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxslm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxslm-info b { font-size: 13.5px; color: #14233a; }

        .oxslm-lines { list-style: none; margin: 0; padding: 0; }

        .oxslm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxslm-lines li:last-child { border-bottom: 0; }
        .oxslm-lines li b { color: #14233a; }
        .oxslm-lines li.plus b { color: #0f9d63; }
        .oxslm-lines li.minus b { color: #e11d48; }
        .oxslm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxslm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxslm-lines li.net b { color: #fff; font-size: 16px; }

        .oxslm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxsl-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxsl-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxsl-stat { padding: 10px; gap: 8px; }
            .oxsl-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxsl-stat-txt b { font-size: 15px; }
            .oxsl-table-wrap { display: none; }
            .oxsl-cards { display: grid; }
            .oxsl-actions { margin-top: 10px; justify-content: stretch; }
            .oxsl-actions .oxsl-btn { flex: 1; }
            .oxsl-select { flex: 1 1 120px; }
            .oxsl-period { margin-left: 0; width: 100%; }
            .oxsl-foot { justify-content: center; }
            .oxslm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxslm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxslm-totals,
            .oxslm-info { grid-template-columns: 1fr 1fr; }
            .oxslm-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- order report extras ---------- */
        .oxsl-actions { align-items: center; }

        .oxsl-seg {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            border-radius: 12px;
            background: #eef2f7;
            border: 1px solid var(--oxsl-border);
        }

        .oxsl-seg button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxsl-seg button i { font-size: 15px; }
        .oxsl-seg button.active { color: #fff; background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2)); box-shadow: 0 6px 14px -8px rgba(194, 24, 91, .8); }

        .oxsl-search { flex: 1 1 200px; }

        .oxsl-range {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            margin: 0;
            padding: 0 10px;
            border-radius: 12px;
            border: 1.5px solid var(--oxsl-border);
            background: #f8fafd;
        }

        .oxsl-range span { font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #8aa0ba; }
        .oxsl-range input { width: 128px; border: 0; background: transparent; font-size: 13px; color: var(--oxsl-ink); outline: none; }
        .oxsl-range:focus-within { background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }

        .oxsl-quick {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            margin-left: auto;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxsl-border);
        }

        .oxsl-quick button {
            height: 30px;
            padding: 0 11px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxsl-quick button.active { background: #fff; color: var(--oxsl-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }

        .oxsl-chip em {
            font-style: normal;
            font-size: 11px;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 999px;
            background: #f3f6fb;
            color: #4a5d78;
        }

        .oxsl-chip.active em { background: rgba(255, 255, 255, .25); color: #fff; }

        .oxsl-no {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            background: #eef6ff;
            color: #1f8de8;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        a.oxsl-no:hover { color: #fff; background: #1f8de8; }

        .oxsl-tag {
            display: inline-block;
            padding: 1px 6px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .3px;
            text-transform: uppercase;
            color: #b7791f;
            background: #fff4e0;
        }

        .oxsl-people { display: flex; align-items: center; gap: 5px; font-size: 12.5px; color: #34465f; white-space: nowrap; }
        .oxsl-people i { font-size: 13px; color: #a0afc2; }
        .oxsl-qty { font-weight: 700; color: var(--oxsl-ink); white-space: nowrap; }
        .oxsl-free { display: block; font-size: 11px; font-weight: 700; color: #0f9d63; white-space: nowrap; }
        .oxsl-amount { font-weight: 800; color: var(--oxsl-ink); white-space: nowrap; }

        .oxsl-due { min-width: 130px; }
        .oxsl-due-top { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; font-size: 12px; }
        .oxsl-due-top b { color: #e11d48; font-size: 13px; white-space: nowrap; }
        .oxsl-due-top span { color: var(--oxsl-muted); font-weight: 600; }
        .oxsl-bar { height: 6px; margin-top: 4px; border-radius: 99px; background: #fde4ee; overflow: hidden; }
        .oxsl-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #0f9d63, #34c98a); }

        .oxsl-settled {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            color: #0f9d63;
            background: #e9f8f1;
        }

        .oxsl-table tfoot td {
            padding: 10px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--oxsl-ink);
            background: #f8fafd;
            border-top: 1px solid var(--oxsl-border);
        }

        .oxsl-none { text-align: center; color: var(--oxsl-muted); padding: 20px 10px !important; }
        .oxsl-card { cursor: pointer; }

        .oxslm .modal-dialog { max-width: 720px; }

        .oxslm-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxslm-kpis > div {
            padding: 9px 11px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
            border-top: 3px solid var(--c);
        }

        .oxslm-kpis small { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #7a8aa0; }
        .oxslm-kpis b { font-size: 15px; color: var(--c); white-space: nowrap; }
        .oxslm-sec { max-height: 55vh; overflow-y: auto; }
        .oxslm-sec .oxsl-table { width: 100%; }
        .oxslm-sec .oxsl-table th,
        .oxslm-sec .oxsl-table td { padding-left: 12px; padding-right: 12px; }
        .oxslm-btn { text-decoration: none; }

        @media (max-width: 767.98px) {
            .oxsl-actions { flex-wrap: wrap; }
            .oxsl-seg { width: 100%; }
            .oxsl-seg button { flex: 1; justify-content: center; }
            .oxsl-range { flex: 1 1 140px; }
            .oxsl-range input { flex: 1; width: auto; }
            .oxsl-quick { margin-left: 0; }
            .oxslm-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        /* ---------- sales report additions ---------- */
        /* paid-by breakdown */
        .oxsl-modes-card { padding: 12px 14px; margin-bottom: 14px; }
        .oxsl-modes-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px; }
        .oxsl-modes-head b { font-size: 13px; color: var(--oxsl-ink); }
        .oxsl-modes-head span { font-size: 13px; font-weight: 800; color: #0f9d63; }

        .oxsl-stack {
            display: flex;
            height: 10px;
            border-radius: 99px;
            overflow: hidden;
            background: #eef2f7;
        }

        .oxsl-stack span { display: block; height: 100%; min-width: 3px; }
        .oxsl-stack span + span { box-shadow: -2px 0 0 #fff; }

        .oxsl-legend { display: flex; flex-wrap: wrap; gap: 6px 16px; margin-top: 9px; font-size: 12.5px; color: #4a5d78; }
        .oxsl-legend span { display: inline-flex; align-items: center; gap: 6px; }
        .oxsl-legend span.muted { opacity: .45; }
        .oxsl-legend i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }
        .oxsl-legend b { color: var(--oxsl-ink); }
        .oxsl-legend small { font-size: 11px; font-weight: 700; color: var(--oxsl-muted); }

        .oxsl-paychips { display: flex; flex-wrap: wrap; gap: 4px; max-width: 260px; }

        .oxsl-paychip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 11%, white);
        }

        .oxsl-paychip b { font-weight: 800; }
        .oxsl-amount { font-weight: 800; color: var(--oxsl-ink); white-space: nowrap; }
        .oxsl-paid { font-weight: 700; color: #0f9d63; white-space: nowrap; }
        .oxsl-refund { font-weight: 700; color: #0891b2; white-space: nowrap; }

        .oxslm-tabs {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            margin-bottom: 8px;
            border-radius: 12px;
            background: #e8eef5;
        }

        .oxslm-tabs button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxslm-tabs button em { font-style: normal; font-size: 11px; padding: 0 6px; border-radius: 999px; background: rgba(255, 255, 255, .7); }
        .oxslm-tabs button.active { background: #fff; color: #c2185b; box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }

        .oxsl-legend button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 9px;
            border-radius: 999px;
            border: 1px solid transparent;
            background: transparent;
            font-size: 12.5px;
            color: #4a5d78;
        }

        .oxsl-legend button:hover { background: #f3f6fb; }
        .oxsl-legend button.active { border-color: var(--oxsl-brand); background: #fff0f5; }
        .oxsl-legend i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }
        .oxsl-legend b { color: var(--oxsl-ink); }
        .oxsl-legend small { font-size: 11px; font-weight: 700; color: var(--oxsl-muted); }
        .oxsl-paychip.dim { opacity: .35; }
        .oxsl-tag.is-warn { color: #b7791f; background: #fff4e0; }
        .oxsl-tag { margin-left: 4px; }
        .oxsl-meta .oxsl-tag { margin-left: 0; }
        .oxsl-refund { display: block; font-size: 11px; font-weight: 700; color: #0891b2; white-space: nowrap; }
        .oxsl-paid { font-weight: 700; color: #0f9d63; white-space: nowrap; }
        .oxsl-select { max-width: 200px; }
        .oxsl-select-sm { min-width: 140px; }

        @media (max-width: 767.98px) {
            .oxsl-select { max-width: none; flex: 1 1 140px; }
        }
    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxsl">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-6 p-0">
                            <h4 class="page-title">Sales Report</h4>
                            <p class="oxsl-sub">Delivered sales with what was collected, how, and what is still due.</p>
                        </div>
                        <div class="col-md-6 p-0">
                            <div class="oxsl-actions">
                                <div class="oxsl-seg">
                                    <button type="button" :class="{ active: filter_customer_type === 'Company' }" @click="setCustomerType('Company')">
                                        <i class="ti ti-building-store"></i>Company
                                    </button>
                                    <button type="button" :class="{ active: filter_customer_type === 'Outside' }" @click="setCustomerType('Outside')">
                                        <i class="ti ti-user-share"></i>Outside
                                    </button>
                                </div>
                                <button type="button" class="oxsl-btn oxsl-btn-light" @click="exportToPDF()">
                                    <i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF
                                </button>
                                <button type="button" class="oxsl-btn oxsl-btn-light" @click="exportToExcel()">
                                    <i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxsl-stats">
                    <div class="oxsl-stat oxsl-anim" style="--c:#c2185b">
                        <span class="oxsl-stat-ico"><i class="ti ti-chart-arrows-vertical"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Sales</span>
                            <b>@{{ money(totals.total_amount) }}</b>
                            <small>@{{ Number(totals.total_orders || 0).toLocaleString() }} invoices · @{{ qty(totals.total_quantity) }} units</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Collected</span>
                            <b>@{{ money(totals.total_paid_amount) }}</b>
                            <small>@{{ percent(totals.total_paid_amount, totals.total_amount) }}% of sales</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-clock-dollar"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Balance due</span>
                            <b>@{{ money(totals.total_balance_amount) }}</b>
                            <small>@{{ Number(statusCounts.Partial || 0).toLocaleString() }} partly paid invoices</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#0891b2;animation-delay:180ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-gift"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Free units &amp; refunds</span>
                            <b>@{{ qty(totals.total_free_quantity) }} free</b>
                            <small>@{{ money(Number(totals.total_refund_amount || 0) + Number(totals.total_refund_order_balance || 0)) }} refunded</small>
                        </div>
                    </div>
                </div>

                <div class="oxsl-panel oxsl-modes-card oxsl-anim" style="animation-delay:60ms" v-if="modesTotal > 0">
                    <div class="oxsl-modes-head">
                        <b>Collected by</b>
                        <span>@{{ money(modesTotal) }}</span>
                    </div>
                    <div class="oxsl-stack">
                        <span v-for="m in modes" :key="m.mode" :style="{ width: percent(m.amount, modesTotal) + '%', background: modeColor(m.mode) }"
                            :title="modeLabel(m.mode) + ': ' + money(m.amount)"></span>
                    </div>
                    <div class="oxsl-legend">
                        <button type="button" v-for="m in modes" :key="'l' + m.mode" :class="{ active: sameMode(filter_payment_mode, m.mode) }"
                            @click="toggleMode(m.mode)" title="Filter by this payment type">
                            <i :style="{ background: modeColor(m.mode) }"></i>@{{ modeLabel(m.mode) }} <b>@{{ money(m.amount) }}</b>
                            <small>@{{ percent(m.amount, modesTotal) }}%</small>
                        </button>
                    </div>
                </div>

                <div class="oxsl-panel oxsl-anim" style="animation-delay:80ms">
                    <div class="oxsl-toolbar">
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-search">
                                <i class="ti ti-file-invoice"></i>
                                <input type="text" v-model="filter_invoice_no" @input="onSearchInput" placeholder="Exact invoice no (e.g. ORD14394)">
                            </div>
                            <div class="oxsl-search">
                                <i class="ti ti-user-search"></i>
                                <input type="text" v-model="filter_customer_name" @input="onSearchInput" placeholder="Customer name">
                            </div>
                            <select class="oxsl-select" v-model="filter_order_by" @change="getSalesList(1)">
                                <option value="">Any order taker</option>
                                <option v-for="item in orderByList" :key="item.id" :value="item.id">@{{ item.name }}</option>
                            </select>
                            <select class="oxsl-select" v-model="filter_delivery_by" @change="getSalesList(1)">
                                <option value="">Any seller</option>
                                <option v-for="item in deliveryByList" :key="item.id" :value="item.id">@{{ item.name }}</option>
                            </select>
                            <select class="oxsl-select oxsl-select-sm" v-model="filter_payment_mode" @change="getSalesList(1)">
                                <option value="">Any payment</option>
                                <option v-for="m in paymentModes" :key="m.value" :value="m.value">@{{ m.label }}</option>
                            </select>
                        </div>
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-chips">
                                <button type="button" v-for="chip in statusChips" :key="chip.value" class="oxsl-chip"
                                    :class="{ active: filter_payment_status === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setStatus(chip.value)">
                                    <span class="dot"></span>@{{ chip.label }} <em>@{{ Number(chipCount(chip.value)).toLocaleString() }}</em>
                                </button>
                            </div>
                            <label class="oxsl-range">
                                <span>From</span>
                                <input type="date" v-model="filter_start_date" :max="filter_end_date || null" @change="onDateEdited">
                            </label>
                            <label class="oxsl-range">
                                <span>To</span>
                                <input type="date" v-model="filter_end_date" :min="filter_start_date || null" @change="onDateEdited">
                            </label>
                            <div class="oxsl-quick">
                                <button type="button" :class="{ active: quickRange === 'today' }" @click="setQuickRange('today')">Today</button>
                                <button type="button" :class="{ active: quickRange === 'week' }" @click="setQuickRange('week')">7 days</button>
                                <button type="button" :class="{ active: quickRange === 'month' }" @click="setQuickRange('month')">This month</button>
                            </div>
                            <button type="button" class="oxsl-btn oxsl-btn-light" @click="resetFilter" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxsl-table-wrap">
                        <table class="oxsl-table">
                            <thead>
                                <tr>
                                    <th>Invoice</th>
                                    <th>Customer</th>
                                    <th>Order taker → Seller</th>
                                    <th>Paid by</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Amount</th>
                                    <th style="min-width:140px">Collected</th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxsl-skel" style="width:80px"></div></td>
                                        <td><div class="oxsl-skel" style="width:70%"></div></td>
                                        <td><div class="oxsl-skel" style="width:110px"></div></td>
                                        <td><div class="oxsl-skel" style="width:90px"></div></td>
                                        <td><div class="oxsl-skel ms-auto" style="width:40px"></div></td>
                                        <td><div class="oxsl-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxsl-skel" style="width:120px"></div></td>
                                        <td><div class="oxsl-skel ms-auto" style="width:32px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!salesList.length">
                                    <td colspan="8">
                                        <div class="oxsl-empty">
                                            <div class="oxsl-empty-ico"><i class="ti ti-receipt-off"></i></div>
                                            <h6>No sales found</h6>
                                            <p class="mb-0">Try another customer, seller, payment or date range.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="data in salesList" :key="data.id">
                                    <td>
                                        <a href="#" class="oxsl-no" @click.prevent="showOrderListModal(data)">@{{ data.order_no }}</a>
                                        <span class="oxsl-tag" v-if="data.is_returned == 1">Returned</span>
                                        <span class="oxsl-meta">@{{ prettyDate(data.delivered_date || data.order_date) }}</span>
                                    </td>
                                    <td>
                                        <div class="oxsl-person">
                                            <span class="oxsl-mark" :style="{ '--c': avatarColor(customerName(data)) }">@{{ initials(customerName(data)) }}</span>
                                            <div>
                                                <div class="oxsl-name">@{{ customerName(data) }}</div>
                                                <span class="oxsl-meta">
                                                    <span class="oxsl-tag is-warn" v-if="isSalesman(data)">Outside salesman</span>
                                                    <template v-else>@{{ customerCode(data) }}</template>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxsl-people">
                                            <span>@{{ data.order_by ? data.order_by.name : '—' }}</span>
                                            <i class="ti ti-arrow-right"></i>
                                            <span>@{{ data.delivery_by ? data.delivery_by.name : '—' }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxsl-paychips">
                                            <span v-for="p in orderPayments(data)" :key="p.id" class="oxsl-paychip" :style="{ '--c': modeColor(p.payment_mode) }"
                                                :class="{ dim: filter_payment_mode && !sameMode(filter_payment_mode, p.payment_mode) }">
                                                @{{ modeLabel(p.payment_mode) }} <b>@{{ money(p.paid_amount) }}</b>
                                            </span>
                                            <span class="oxsl-paychip" style="--c:#e11d48" v-if="Number(data.balance_amount) > 0.009">Credit</span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="oxsl-qty">@{{ qty(data.total_quantity) }}</span>
                                        <span class="oxsl-free" v-if="freeQty(data) > 0">+@{{ qty(freeQty(data)) }} free</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="oxsl-amount">@{{ money(data.total_amount) }}</span>
                                        <span class="oxsl-refund" v-if="refundOf(data) > 0" :title="refundTitle(data)">−@{{ money(refundOf(data)) }} refund</span>
                                    </td>
                                    <td>
                                        <div class="oxsl-due" v-if="Number(data.balance_amount) > 0.009">
                                            <div class="oxsl-due-top">
                                                <b>@{{ money(data.balance_amount) }}</b>
                                                <span>@{{ percent(data.paid_amount, data.total_amount) }}%</span>
                                            </div>
                                            <div class="oxsl-bar"><span :style="{ width: percent(data.paid_amount, data.total_amount) + '%' }"></span></div>
                                        </div>
                                        <span class="oxsl-settled" v-else><i class="ti ti-circle-check"></i>Paid</span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="oxsl-icon-btn" title="Details" @click="showOrderListModal(data)">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && salesList.length">
                                <tr>
                                    <td colspan="4" class="text-end">This page</td>
                                    <td class="text-end">@{{ qty(pageTotals.qty) }}</td>
                                    <td class="text-end">@{{ money(pageTotals.amount) }}</td>
                                    <td>@{{ money(pageTotals.balance) }} due</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxsl-cards" v-if="!loading">
                        <div class="oxsl-empty" v-if="!salesList.length">
                            <div class="oxsl-empty-ico"><i class="ti ti-receipt-off"></i></div>
                            <h6>No sales found</h6>
                        </div>
                        <div class="oxsl-card" v-else v-for="data in salesList" :key="'c' + data.id" @click="showOrderListModal(data)">
                            <div class="oxsl-card-top">
                                <div>
                                    <span class="oxsl-no">@{{ data.order_no }}</span>
                                    <div class="oxsl-name mt-1">@{{ customerName(data) }}</div>
                                    <span class="oxsl-meta">@{{ prettyDate(data.delivered_date || data.order_date) }} · @{{ data.delivery_by ? data.delivery_by.name : '' }}</span>
                                </div>
                                <span class="oxsl-amount">@{{ money(data.total_amount) }}</span>
                            </div>
                            <div class="oxsl-card-grid">
                                <div><small>Qty</small><b>@{{ qty(data.total_quantity) }}</b></div>
                                <div><small>Paid</small><b>@{{ money(data.paid_amount) }}</b></div>
                                <div><small>Due</small><b>@{{ money(data.balance_amount) }}</b></div>
                            </div>
                        </div>
                    </div>

                    <div class="oxsl-foot" v-if="pagination.total">
                        <div class="oxsl-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString() }}</b></span>
                            <select v-model="page_length" @change="getSalesList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxsl-pager">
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

        <!-- invoice details -->
        <div class="modal fade oxslm" id="order_list" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedOrder">
                    <div class="oxslm-head">
                        <span class="oxslm-head-ico"><i class="ti ti-file-invoice"></i></span>
                        <div>
                            <h5>@{{ selectedOrder.order_no }} · @{{ customerName(selectedOrder) }}</h5>
                            <p>
                                @{{ prettyDate(selectedOrder.delivered_date || selectedOrder.order_date) }} · @{{ selectedOrder.order_type }}
                                <template v-if="selectedOrder.delivery_by"> · sold by @{{ selectedOrder.delivery_by.name }}</template>
                            </p>
                        </div>
                        <button type="button" class="oxslm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxslm-body">
                        <div class="oxslm-kpis">
                            <div style="--c:#c2185b"><small>Amount</small><b>@{{ money(selectedOrder.total_amount) }}</b></div>
                            <div style="--c:#0f9d63"><small>Paid</small><b>@{{ money(selectedOrder.paid_amount) }}</b></div>
                            <div style="--c:#e11d48"><small>Balance</small><b>@{{ money(selectedOrder.balance_amount) }}</b></div>
                            <div style="--c:#0891b2"><small>Refund</small><b>@{{ money(refundOf(selectedOrder)) }}</b></div>
                        </div>

                        <div class="oxslm-tabs">
                            <button type="button" :class="{ active: detailTab === 'items' }" @click="detailTab = 'items'">
                                <i class="ti ti-package"></i>Products <em>@{{ (selectedOrder.order_items || []).length }}</em>
                            </button>
                            <button type="button" :class="{ active: detailTab === 'payments' }" @click="detailTab = 'payments'">
                                <i class="ti ti-cash"></i>Payments <em>@{{ orderPayments(selectedOrder).length }}</em>
                            </button>
                        </div>

                        <div class="oxslm-sec p-0" v-if="detailTab === 'items'">
                            <table class="oxsl-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Free</th>
                                        <th class="text-end">Price</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="!(selectedOrder.order_items || []).length"><td colspan="5" class="oxsl-none">No products.</td></tr>
                                    <tr v-for="item in selectedOrder.order_items" :key="item.id">
                                        <td>
                                            <div class="oxsl-name">@{{ item.product ? item.product.product_name : 'N/A' }}</div>
                                            <span class="oxsl-meta" v-if="item.product && item.product.product_code">@{{ item.product.product_code }}</span>
                                        </td>
                                        <td class="text-end">@{{ qty(item.quantity) }}</td>
                                        <td class="text-end"><span :class="Number(item.free_quantity) ? 'oxsl-free' : 'oxsl-meta'">@{{ Number(item.free_quantity) ? qty(item.free_quantity) : '—' }}</span></td>
                                        <td class="text-end">@{{ money(item.price) }}</td>
                                        <td class="text-end oxsl-amount">@{{ money(item.total) }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td>Total</td>
                                        <td class="text-end">@{{ qty(selectedOrder.total_quantity) }}</td>
                                        <td class="text-end">@{{ qty(freeQty(selectedOrder)) }}</td>
                                        <td></td>
                                        <td class="text-end">@{{ money(selectedOrder.total_amount) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="oxslm-sec p-0" v-else>
                            <table class="oxsl-table">
                                <thead>
                                    <tr>
                                        <th>Paid by</th>
                                        <th>Date</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="!orderPayments(selectedOrder).length"><td colspan="3" class="oxsl-none">No payments collected yet.</td></tr>
                                    <tr v-for="p in orderPayments(selectedOrder)" :key="p.id">
                                        <td><span class="oxsl-paychip" :style="{ '--c': modeColor(p.payment_mode) }">@{{ modeLabel(p.payment_mode) }}</span></td>
                                        <td><span class="oxsl-when">@{{ prettyDate(p.payment_date || p.created_at) }}</span></td>
                                        <td class="text-end oxsl-paid">@{{ money(p.paid_amount) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="oxslm-foot">
                        <a class="oxslm-btn oxslm-btn-light me-auto" :href="base_url + '/admin/order-info/' + selectedOrder.id" target="_blank">
                            <i class="ti ti-external-link"></i>Open order
                        </a>
                        <button type="button" class="oxslm-btn oxslm-btn-light" data-bs-dismiss="modal">Close</button>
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
                salesList: [],
                orderByList: [],
                deliveryByList: [],
                selectedOrder: null,
                detailTab: 'items',
                totals: {},
                statusCounts: {},

                filter_start_date: '',
                filter_end_date: '',
                filter_invoice_no: '',
                filter_customer_name: '',
                filter_payment_status: '',
                filter_payment_mode: '',
                filter_order_by: '',
                filter_delivery_by: '',
                filter_customer_type: 'Company',
                quickRange: '',
                searchTimer: null,

                statusChips: [
                    { value: '', label: 'All', color: '#c2185b' },
                    { value: 'Paid', label: 'Paid', color: '#0f9d63' },
                    { value: 'Partial', label: 'Partly paid', color: '#f59e0b' }
                ],
                paymentModes: [
                    { value: 'CASH', label: 'Cash' },
                    { value: 'TRANSFER ALRAJHI', label: 'Transfer Alrajhi' },
                    { value: 'TRANSFER SAB', label: 'Transfer SAB' },
                    { value: 'POS ALRAJHI', label: 'POS Alrajhi' },
                    { value: 'POS SAB', label: 'POS SAB' }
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
                    return this.filter_start_date !== '' || this.filter_end_date !== '' || this.filter_invoice_no !== '' ||
                        this.filter_customer_name !== '' || this.filter_payment_status !== '' || this.filter_payment_mode !== '' ||
                        this.filter_order_by !== '' || this.filter_delivery_by !== '';
                },
                modes: function() {
                    return ((this.totals && this.totals.by_mode) || []).map(function(m) {
                        return { mode: m.mode, amount: Number(m.amount) || 0 };
                    }).filter(function(m) {
                        return m.amount > 0;
                    }).sort(function(a, b) {
                        return b.amount - a.amount;
                    });
                },
                modesTotal: function() {
                    return this.modes.reduce(function(sum, m) {
                        return sum + m.amount;
                    }, 0);
                },
                pageTotals: function() {
                    return this.salesList.reduce(function(sum, row) {
                        sum.qty += Number(row.total_quantity) || 0;
                        sum.amount += Number(row.total_amount) || 0;
                        sum.balance += Number(row.balance_amount) || 0;
                        return sum;
                    }, { qty: 0, amount: 0, balance: 0 });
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
                this.getSalesList();
                this.getOrderByList();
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
                money: function(amount) {
                    return new Intl.NumberFormat('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(Number(amount) || 0);
                },
                qty: function(n) {
                    return (Number(n) || 0).toLocaleString('en-IN');
                },
                percent: function(part, whole) {
                    whole = Number(whole) || 0;
                    if (whole <= 0) return 0;
                    return Math.max(0, Math.min(100, Math.round((Number(part) || 0) / whole * 100)));
                },
                prettyDate: function(date) {
                    if (!date) return '—';
                    var text = String(date);
                    if (/T.*Z$/.test(text)) {
                        var parsed = new Date(text);
                        if (!isNaN(parsed.getTime())) text = ymdLocal(parsed);
                    }
                    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    var p = text.substring(0, 10).split('-');
                    if (p.length !== 3) return date;
                    return Number(p[2]) + ' ' + months[Number(p[1]) - 1] + ' ' + p[0];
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
                customerName: function(row) {
                    if (row.display_customer && row.display_customer.name) return row.display_customer.name;
                    if (row.customer && row.customer.customer_name) return row.customer.customer_name;
                    return '—';
                },
                customerCode: function(row) {
                    if (row.display_customer && row.display_customer.code) return row.display_customer.code;
                    return row.customer ? row.customer.customer_code : '';
                },
                isSalesman: function(row) {
                    return row.display_customer && row.display_customer.type === 'employee';
                },
                freeQty: function(row) {
                    return (row.order_items || []).reduce(function(sum, item) {
                        return sum + (Number(item.free_quantity) || 0);
                    }, 0);
                },
                refundOf: function(row) {
                    return (Number(row.total_refunded_amount) || 0) + (Number(row.total_refund_from_order_balance) || 0);
                },
                refundTitle: function(row) {
                    return 'Refunded ' + this.money(row.total_refunded_amount) + ' · from order balance ' + this.money(row.total_refund_from_order_balance);
                },
                orderPayments: function(row) {
                    return ((row && row.payments) || []).filter(function(p) {
                        return !p.type || p.type === 'order';
                    });
                },
                normMode: function(mode) {
                    return String(mode || '').trim().toUpperCase();
                },
                sameMode: function(a, b) {
                    return !!a && this.normMode(a) === this.normMode(b);
                },
                modeLabel: function(mode) {
                    var map = {
                        CASH: 'Cash',
                        'TRANSFER ALRAJHI': 'Transfer Alrajhi',
                        'TRANSFER SAB': 'Transfer SAB',
                        'POS ALRAJHI': 'POS Alrajhi',
                        'POS SAB': 'POS SAB'
                    };
                    return map[this.normMode(mode)] || mode;
                },
                modeColor: function(mode) {
                    var map = {
                        CASH: '#0f9d63',
                        'TRANSFER ALRAJHI': '#1f8de8',
                        'TRANSFER SAB': '#6a2fc9',
                        'POS ALRAJHI': '#0891b2',
                        'POS SAB': '#f59e0b'
                    };
                    return map[this.normMode(mode)] || '#7a8aa0';
                },
                chipCount: function(value) {
                    var c = this.statusCounts || {};
                    if (!value) {
                        return Object.keys(c).reduce(function(sum, key) {
                            return sum + (Number(c[key]) || 0);
                        }, 0);
                    }
                    return Number(c[value]) || 0;
                },

                // ---- filters ----
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getSalesList(1);
                    }, 400);
                },
                onDateEdited: function() {
                    this.quickRange = '';
                    this.getSalesList(1);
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
                    this.getSalesList(1);
                },
                setStatus: function(status) {
                    this.filter_payment_status = status;
                    this.getSalesList(1);
                },
                toggleMode: function(mode) {
                    var match = this.paymentModes.find(function(m) {
                        return m.value === String(mode).trim().toUpperCase();
                    });
                    var value = match ? match.value : mode;
                    this.filter_payment_mode = this.sameMode(this.filter_payment_mode, value) ? '' : value;
                    this.getSalesList(1);
                },
                setCustomerType: function(type) {
                    if (this.filter_customer_type === type) return;
                    this.filter_customer_type = type;
                    this.filter_order_by = '';
                    this.filter_delivery_by = '';
                    this.getOrderByList();
                    this.getSalesList(1);
                },
                resetFilter: function() {
                    this.filter_order_by = '';
                    this.filter_delivery_by = '';
                    this.filter_payment_mode = '';
                    this.filter_payment_status = '';
                    this.filter_customer_name = '';
                    this.filter_invoice_no = '';
                    this.filter_end_date = '';
                    this.filter_start_date = '';
                    this.quickRange = '';
                    this.getSalesList(1);
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getSalesList(page);
                },

                // ---- data ----
                getSalesList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('sales-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        order: this.filter_invoice_no.trim(),
                        customer_name: this.filter_customer_name,
                        payment_status: this.filter_payment_status,
                        payment_mode: this.filter_payment_mode,
                        customer_type: this.filter_customer_type,
                        filter_order_by: this.filter_order_by,
                        filter_delivery_by: this.filter_delivery_by
                    }).then(function(response) {
                        var res = response.data || {};
                        self.salesList = (res.data && res.data.data) || [];
                        if (res.pagination) self.pagination = res.pagination;
                        self.totals = res.totals || {};
                        self.statusCounts = res.status_counts || {};
                        self.loading = false;
                    }).catch(function(error) {
                        self.salesList = [];
                        self.loading = false;
                        var message = (error.response && error.response.data && error.response.data.message) || 'Could not load the report';
                        self.toast('error', message);
                    });
                },
                usersFor: function(types, target) {
                    var self = this;
                    axios.get('/api/get-users', {
                        params: { platform: 'api', user_type: types, customer_type: this.filter_customer_type }
                    }).then(function(response) {
                        self[target] = (response.data.data || []).map(function(user) {
                            return { id: user.id, name: user.name };
                        });
                    }).catch(function() {});
                },
                getOrderByList: function() {
                    var company = this.filter_customer_type === 'Company';
                    this.usersFor(company ? ['salesman', 'sales_executive', 'superadmin', 'admin'] : ['outside_salesman'], 'orderByList');
                    this.usersFor(company ? ['salesman', 'sales_executive'] : ['outside_salesman'], 'deliveryByList');
                },
                showOrderListModal: function(data) {
                    if (!data || !data.id) return;
                    this.selectedOrder = data;
                    this.detailTab = 'items';
                    this.$nextTick(function() {
                        $('#order_list').modal('show');
                    });
                },

                // ---- export ----
                exportQuery: function() {
                    var params = {
                        customer_name: this.filter_customer_name,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        order: this.filter_invoice_no.trim(),
                        payment_status: this.filter_payment_status,
                        delivery_status: '',
                        payment_mode: this.filter_payment_mode,
                        customer_type: this.filter_customer_type || 'Company',
                        filter_order_by: this.filter_order_by,
                        filter_delivery_by: this.filter_delivery_by
                    };
                    return '?' + Object.keys(params).map(function(key) {
                        return key + '=' + encodeURIComponent(params[key] || '');
                    }).join('&');
                },
                exportToPDF: function() {
                    window.open("{{ route('sales-report-export-to-pdf') }}" + this.exportQuery(), '_self');
                },
                exportToExcel: function() {
                    window.open("{{ route('sales-report-export-to-excel') }}" + this.exportQuery(), '_self');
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
