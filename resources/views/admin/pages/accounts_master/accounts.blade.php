@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxac,
        .oxacm {
            --oxac-brand: #c2185b;
            --oxac-brand-2: #ff4f8b;
            --oxac-water: #1f8de8;
            --oxac-ink: #14233a;
            --oxac-muted: #7a8aa0;
            --oxac-border: #e8eef5;
        }

        .oxac-anim { animation: oxacUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxacUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxac .page-header .oxac-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxac-muted);
        }

        .oxac-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxac-btn {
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

        .oxac-btn i { font-size: 16px; }
        .oxac-btn:hover { transform: translateY(-1px); }

        .oxac-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxac-brand), var(--oxac-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxac-btn-primary:hover { color: #fff; }

        .oxac-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxac-border);
        }

        .oxac-btn-light:hover { color: var(--oxac-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxac-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxac-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxac-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxac-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxac-stat-ico {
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

        .oxac-stat-txt { min-width: 0; }

        .oxac-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxac-muted);
        }

        .oxac-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxac-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxac-stat-txt small { display: block; font-size: 11.5px; color: var(--oxac-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxac-panel {
            background: #fff;
            border: 1px solid var(--oxac-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxac-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxac-border); }

        .oxac-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxac-toolbar-row + .oxac-toolbar-row { margin-top: 10px; }

        .oxac-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxac-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxac-search input,
        .oxac-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxac-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxac-ink);
            outline: none;
        }

        .oxac-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxac-select { padding: 0 10px; min-width: 140px; }

        .oxac-search input:focus,
        .oxac-select:focus {
            background: #fff;
            border-color: var(--oxac-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxac-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxac-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxac-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxac-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxac-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxac-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxac-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxac-brand));
        }

        .oxac-chip.active .dot { background: #fff; }

        .oxac-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxac-muted);
        }

        .oxac-period b { color: var(--oxac-ink); }

        /* ---------- table ---------- */
        .oxac-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxac-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxac-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxac-muted);
            border-bottom: 1px solid var(--oxac-border);
            white-space: nowrap;
        }

        .oxac-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxac-border);
            vertical-align: middle;
        }

        .oxac-table tbody tr:hover { background: #f9fbfe; }
        .oxac-table tbody tr:last-child td { border-bottom: 0; }
        .oxac-table tbody tr.is-cancelled td { opacity: .6; }

        .oxac-no {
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

        .oxac-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxac-mark {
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

        .oxac-name { font-weight: 700; color: var(--oxac-ink); line-height: 1.25; }
        .oxac-meta { display: block; font-size: 12px; color: var(--oxac-muted); }
        .oxac-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxac-when i { color: #8aa0ba; margin-right: 4px; }
        .oxac-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxac-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxac-net { font-weight: 800; color: var(--oxac-brand); font-size: 14px; white-space: nowrap; }

        .oxac-pill {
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

        .oxac-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxac-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxac-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxac-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxac-icon-btn:hover { color: #fff; background: var(--oxac-water); border-color: var(--oxac-water); }
        .oxac-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxac-pay-btn {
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

        .oxac-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxac-cards { display: none; padding: 10px; gap: 10px; }
        .oxac-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxac-border); }

        .oxac-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxac-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxac-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxac-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxac-muted); }
        .oxac-card-grid b { font-size: 13px; color: var(--oxac-ink); }

        .oxac-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxac-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxacShimmer 1.2s linear infinite;
        }

        @keyframes oxacShimmer { to { background-position: -200% 0; } }

        .oxac-empty { text-align: center; padding: 40px 16px; color: var(--oxac-muted); }

        .oxac-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxac-brand);
            background: #fff0f5;
        }

        .oxac-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxac-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxac-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxac-border);
        }

        .oxac-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxac-muted);
            flex-wrap: wrap;
        }

        .oxac-foot-info b { color: var(--oxac-ink); }

        .oxac-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxac-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxac-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxac-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxac-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxac-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxac-brand), var(--oxac-brand-2));
        }

        /* ---------- modals ---------- */
        .oxacm .modal-dialog { max-width: 720px; }
        .oxacm.oxacm-sm .modal-dialog { max-width: 520px; }

        .oxacm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxacm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxacm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxacm-head-ico {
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

        .oxacm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxacm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxacm-close {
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

        .oxacm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxacm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxacm-sec-title {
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

        .oxacm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxacm-field { margin-bottom: 12px; }

        .oxacm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxacm-field .req { color: #e11d48; }
        .oxacm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxacm-input { position: relative; }

        .oxacm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxacm .form-control,
        .oxacm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxacm .oxacm-input .form-control,
        .oxacm .oxacm-input .form-select { padding-left: 36px; }

        .oxacm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxacm .form-control:focus,
        .oxacm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxacm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxacm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxacm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxacm-total b { font-size: 16px; color: #14233a; }
        .oxacm-total.is-minus b { color: #e11d48; }

        .oxacm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxacm-total.is-net small,
        .oxacm-total.is-net b { color: #fff; }

        .oxacm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxacm-btn {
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

        .oxacm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxacm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxacm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxacm-btn-primary:disabled,
        .oxacm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxacm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxacm-paycard .oxac-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxacm-paycard-amt { margin-left: auto; text-align: right; }
        .oxacm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxacm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxacm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxacm-mode {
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

        .oxacm-mode input { display: none; }
        .oxacm-mode i { font-size: 18px; color: #94a6bd; }

        .oxacm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxacm-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxacm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxacm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxacm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxacm-info b { font-size: 13.5px; color: #14233a; }

        .oxacm-lines { list-style: none; margin: 0; padding: 0; }

        .oxacm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxacm-lines li:last-child { border-bottom: 0; }
        .oxacm-lines li b { color: #14233a; }
        .oxacm-lines li.plus b { color: #0f9d63; }
        .oxacm-lines li.minus b { color: #e11d48; }
        .oxacm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxacm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxacm-lines li.net b { color: #fff; font-size: 16px; }

        .oxacm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxac-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxac-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxac-stat { padding: 10px; gap: 8px; }
            .oxac-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxac-stat-txt b { font-size: 15px; }
            .oxac-table-wrap { display: none; }
            .oxac-cards { display: grid; }
            .oxac-actions { margin-top: 10px; justify-content: stretch; }
            .oxac-actions .oxac-btn { flex: 1; }
            .oxac-select { flex: 1 1 120px; }
            .oxac-period { margin-left: 0; width: 100%; }
            .oxac-foot { justify-content: center; }
            .oxacm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxacm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxacm-totals,
            .oxacm-info { grid-template-columns: 1fr 1fr; }
            .oxacm-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- chart of accounts extras ---------- */
        .oxac-select { max-width: 230px; }
        .oxac-select-sm { min-width: 120px; }
        .oxac-btn-light.is-on { color: var(--oxac-brand); border-color: rgba(194, 24, 91, .35); background: #fff0f5; }

        .oxac-balance-row {
            padding: 10px;
            border-radius: 12px;
            background: #f8fafd;
            border: 1px dashed var(--oxac-border);
        }

        .oxac-range {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 36px;
            margin: 0;
            padding: 0 10px;
            border-radius: 11px;
            border: 1.5px solid var(--oxac-border);
            background: #fff;
        }

        .oxac-range span {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #8aa0ba;
            white-space: nowrap;
        }

        .oxac-range input { width: 110px; border: 0; outline: none; font-size: 13px; background: transparent; }
        .oxac-range:focus-within { border-color: var(--oxac-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }
        .oxac-hint { font-size: 11.5px; color: var(--oxac-muted); }

        .oxac-chip em {
            font-style: normal;
            font-size: 11px;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 999px;
            background: #f3f6fb;
            color: #4a5d78;
        }

        .oxac-chip.active em { background: rgba(255, 255, 255, .25); color: #fff; }

        .oxac-table tbody tr.is-inactive td { opacity: .55; }

        .oxac-code {
            display: inline-block;
            min-width: 54px;
            padding: 3px 8px;
            border-radius: 8px;
            text-align: center;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .3px;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 11%, white);
            white-space: nowrap;
        }

        .oxac-acc { min-width: 200px; }
        .oxac-name { font-weight: 700; color: var(--oxac-ink); line-height: 1.3; }
        .oxac-lock { font-size: 13px; color: #a0afc2; margin-left: 3px; }
        .oxac-meta i { font-size: 13px; color: #a0afc2; margin-right: 3px; }

        .oxac-ledger { font-size: 12.5px; font-weight: 600; color: #4a5d78; white-space: nowrap; }
        .oxac-ledger i { color: #8aa0ba; margin-right: 4px; }

        .oxac-bal { font-weight: 800; font-size: 13.5px; white-space: nowrap; }
        .oxac-bal.pos { color: var(--oxac-ink); }
        .oxac-bal.neg { color: #e11d48; }
        .oxac-bal.zero { color: #a0afc2; font-weight: 600; }

        .oxac-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .oxac-status::before { content: ""; width: 8px; height: 8px; border-radius: 50%; }
        .oxac-status.on { color: #0f9d63; }
        .oxac-status.on::before { background: #0f9d63; box-shadow: 0 0 0 3px rgba(15, 157, 99, .15); }
        .oxac-status.off { color: #7a8aa0; }
        .oxac-status.off::before { background: #c3cdda; }

        .oxac-icon-btn.is-locked { color: #b6c2d1; background: #f8fafd; cursor: not-allowed; }
        .oxac-icon-btn.is-locked:hover { color: #b6c2d1; background: #f8fafd; border-color: var(--oxac-border); }

        .oxac-card .oxac-name .oxac-code { min-width: 0; margin-right: 4px; }

        .oxacm .modal-dialog { max-width: 620px; }

        .oxacm-types {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 6px;
        }

        .oxacm-type {
            padding: 9px 6px;
            border-radius: 12px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            text-align: center;
            line-height: 1.2;
        }

        .oxacm-type b { display: block; font-size: 13px; color: #34465f; }
        .oxacm-type small { display: block; font-size: 10.5px; color: #8aa0ba; margin-top: 2px; }
        .oxacm-type:hover { border-color: color-mix(in srgb, var(--c) 45%, white); }

        .oxacm-type.active {
            border-color: var(--c);
            background: color-mix(in srgb, var(--c) 9%, white);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 15%, transparent);
        }

        .oxacm-type.active b { color: var(--c); }

        .oxacm-toggle {
            display: flex;
            gap: 4px;
            padding: 4px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
        }

        .oxacm-toggle button {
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

        .oxacm-toggle button.active { background: #fff; color: #0f9d63; box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }
        .oxacm-toggle button.active:last-child { color: #e11d48; }
        .oxacm-error { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }
        .oxacm .form-select:disabled { background: #f3f6fa; }

        @media (max-width: 767.98px) {
            .oxac-select { max-width: none; }
            .oxac-range { flex: 1 1 140px; }
            .oxac-range input { width: 100%; }
            .oxacm-types { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxac">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Chart of Accounts</h4>
                            <p class="oxac-sub">Every ledger in the books, grouped by type, with its current balance.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxac-actions">
                                <button type="button" class="oxac-btn oxac-btn-primary" @click="showEditAccountModal(0)">
                                    <i class="ti ti-plus"></i>Add account
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxac-stats">
                    <div class="oxac-stat oxac-anim" style="--c:#1f8de8">
                        <span class="oxac-stat-ico"><i class="ti ti-list-tree"></i></span>
                        <div class="oxac-stat-txt">
                            <span>Accounts</span>
                            <b>@{{ Number(summary.total || 0).toLocaleString() }}</b>
                            <small>Matching the filters</small>
                        </div>
                    </div>
                    <div class="oxac-stat oxac-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxac-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div class="oxac-stat-txt">
                            <span>Active</span>
                            <b>@{{ Number(summary.active || 0).toLocaleString() }}</b>
                            <small>@{{ Math.max(0, (summary.total || 0) - (summary.active || 0)) }} inactive</small>
                        </div>
                    </div>
                    <div class="oxac-stat oxac-anim" style="--c:#c2185b;animation-delay:120ms">
                        <span class="oxac-stat-ico"><i class="ti ti-users"></i></span>
                        <div class="oxac-stat-txt">
                            <span>Linked ledgers</span>
                            <b>@{{ Number(summary.linked || 0).toLocaleString() }}</b>
                            <small>Customers, staff, suppliers</small>
                        </div>
                    </div>
                    <div class="oxac-stat oxac-anim" style="--c:#6a2fc9;animation-delay:180ms">
                        <span class="oxac-stat-ico"><i class="ti ti-lock"></i></span>
                        <div class="oxac-stat-txt">
                            <span>System accounts</span>
                            <b>@{{ Number(summary.system || 0).toLocaleString() }}</b>
                            <small>Managed by the app</small>
                        </div>
                    </div>
                </div>

                <div class="oxac-panel oxac-anim" style="animation-delay:80ms">
                    <div class="oxac-toolbar">
                        <div class="oxac-toolbar-row">
                            <div class="oxac-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search name, code, type or parent">
                            </div>
                            <select class="oxac-select" v-model="filter_ledger" @change="getAccountsList(1)">
                                <option v-for="opt in ledgerOptions" :key="opt.value" :value="opt.value">@{{ opt.label }}</option>
                            </select>
                            <select class="oxac-select" v-model="filter_parent_account" @change="getAccountsList(1)">
                                <option value="">All parents</option>
                                <option v-for="parent in filterParentAccountList" :key="parent.id" :value="parent.id">
                                    @{{ parent.code }} · @{{ parent.name }}
                                </option>
                            </select>
                            <select class="oxac-select oxac-select-sm" v-model="filter_status" @change="getAccountsList(1)">
                                <option value="">Any status</option>
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <button type="button" class="oxac-btn oxac-btn-light" :class="{ 'is-on': showBalance }"
                                @click="showBalance = !showBalance">
                                <i class="ti ti-adjustments-horizontal"></i>Balance
                            </button>
                            <button type="button" class="oxac-btn oxac-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                        <div class="oxac-toolbar-row oxac-balance-row" v-if="showBalance">
                            <label class="oxac-range">
                                <span>Balance from</span>
                                <input type="number" step="0.01" v-model="filter_balance_from" placeholder="Min"
                                    @keyup.enter="getAccountsList(1)">
                            </label>
                            <label class="oxac-range">
                                <span>to</span>
                                <input type="number" step="0.01" v-model="filter_balance_to" placeholder="Max"
                                    @keyup.enter="getAccountsList(1)">
                            </label>
                            <button type="button" class="oxac-btn oxac-btn-light" @click="getAccountsList(1)">
                                <i class="ti ti-filter"></i>Apply
                            </button>
                            <span class="oxac-hint">Balance range is checked against the rows on the current page.</span>
                        </div>
                        <div class="oxac-toolbar-row">
                            <div class="oxac-chips">
                                <button type="button" class="oxac-chip" :class="{ active: filter_account_type === '' }"
                                    style="--c:#c2185b" @click="setType('')">
                                    <span class="dot"></span>All <em>@{{ typeTotal }}</em>
                                </button>
                                <button type="button" v-for="type in accountTypeList" :key="type.id" class="oxac-chip"
                                    :class="{ active: filter_account_type === type.id }"
                                    :style="{ '--c': typeColor(type) }" @click="setType(type.id)">
                                    <span class="dot"></span>@{{ type.name }} <em>@{{ typeCount(type.id) }}</em>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxac-table-wrap">
                        <table class="oxac-table">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Account</th>
                                    <th>Type</th>
                                    <th>Ledger</th>
                                    <th class="text-end">Balance</th>
                                    <th>Status</th>
                                    <th class="text-end">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxac-skel" style="width:54px"></div></td>
                                        <td><div class="oxac-skel" style="width:65%"></div></td>
                                        <td><div class="oxac-skel" style="width:60px"></div></td>
                                        <td><div class="oxac-skel" style="width:60px"></div></td>
                                        <td><div class="oxac-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxac-skel" style="width:54px"></div></td>
                                        <td><div class="oxac-skel ms-auto" style="width:32px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!accountList.length">
                                    <td colspan="7">
                                        <div class="oxac-empty">
                                            <div class="oxac-empty-ico"><i class="ti ti-folder-off"></i></div>
                                            <h6>No accounts found</h6>
                                            <p class="mb-0">Try another type, ledger or search, or add an account.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="data in accountList" :key="data.id" :class="{ 'is-inactive': !data.is_active }">
                                    <td>
                                        <span class="oxac-code" :style="{ '--c': typeColor(data.account_type) }">@{{ data.code }}</span>
                                    </td>
                                    <td>
                                        <div class="oxac-acc">
                                            <div class="oxac-name">
                                                @{{ data.name }}
                                                <i class="ti ti-lock oxac-lock" v-if="data.is_system" title="System account"></i>
                                            </div>
                                            <span class="oxac-meta">
                                                <template v-if="data.parent"><i class="ti ti-corner-down-right"></i>@{{ data.parent.name }}</template>
                                                <template v-else>Top level</template>
                                                <template v-if="data.children_count"> · @{{ data.children_count }} sub-accounts</template>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxac-pill" :style="{ '--c': typeColor(data.account_type) }">
                                            @{{ data.account_type ? data.account_type.name : '—' }}
                                        </span>
                                    </td>
                                    <td><span class="oxac-ledger"><i class="ti" :class="'ti-' + ledgerMeta(data.reference_type).icon"></i>@{{ ledgerMeta(data.reference_type).label }}</span></td>
                                    <td class="text-end">
                                        <span class="oxac-bal" :class="balanceClass(data.current_balance)">@{{ formatCurrency(data.current_balance) }}</span>
                                    </td>
                                    <td>
                                        <span class="oxac-status" :class="data.is_active ? 'on' : 'off'">@{{ data.is_active ? 'Active' : 'Inactive' }}</span>
                                        <button type="button" class="oxac-icon-btn ms-1"
                                            :disabled="statusUpdating[data.id]"
                                            :title="data.is_active ? 'Mark account inactive' : 'Mark account active'"
                                            :aria-label="data.is_active ? 'Mark account inactive' : 'Mark account active'"
                                            @click="toggleAccountStatus(data)">
                                            <i class="ti" :class="data.is_active ? 'ti-toggle-right' : 'ti-toggle-left'"></i>
                                        </button>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="oxac-icon-btn" v-if="!data.is_system" title="Edit"
                                            @click="showEditAccountModal(data)">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                        <span class="oxac-icon-btn is-locked" v-else title="System account details can't be edited">
                                            <i class="ti ti-lock"></i>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxac-cards" v-if="!loading">
                        <div class="oxac-empty" v-if="!accountList.length">
                            <div class="oxac-empty-ico"><i class="ti ti-folder-off"></i></div>
                            <h6>No accounts found</h6>
                        </div>
                        <div class="oxac-card" v-else v-for="data in accountList" :key="'c' + data.id">
                            <div class="oxac-card-top">
                                <div class="oxac-acc">
                                    <div class="oxac-name">
                                        <span class="oxac-code" :style="{ '--c': typeColor(data.account_type) }">@{{ data.code }}</span>
                                        @{{ data.name }}
                                    </div>
                                    <span class="oxac-meta">
                                        @{{ data.account_type ? data.account_type.name : '—' }} · @{{ ledgerMeta(data.reference_type).label }}
                                        <template v-if="data.parent"> · @{{ data.parent.name }}</template>
                                    </span>
                                </div>
                                <span class="oxac-bal" :class="balanceClass(data.current_balance)">@{{ formatCurrency(data.current_balance) }}</span>
                            </div>
                            <div class="oxac-card-foot">
                                <span class="oxac-status" :class="data.is_active ? 'on' : 'off'">@{{ data.is_active ? 'Active' : 'Inactive' }}</span>
                                <button type="button" class="oxac-icon-btn"
                                    :disabled="statusUpdating[data.id]"
                                    :title="data.is_active ? 'Mark account inactive' : 'Mark account active'"
                                    :aria-label="data.is_active ? 'Mark account inactive' : 'Mark account active'"
                                    @click="toggleAccountStatus(data)">
                                    <i class="ti" :class="data.is_active ? 'ti-toggle-right' : 'ti-toggle-left'"></i>
                                </button>
                                <button type="button" class="oxac-icon-btn" v-if="!data.is_system" @click="showEditAccountModal(data)">
                                    <i class="ti ti-edit"></i>
                                </button>
                                <span class="oxac-meta" v-else><i class="ti ti-lock"></i> System</span>
                            </div>
                        </div>
                    </div>

                    <div class="oxac-foot" v-if="pagination.total">
                        <div class="oxac-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model="page_length" @change="getAccountsList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxac-pager">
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

        <!-- Add / edit account -->
        <div class="modal fade oxacm" id="add_account" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxacm-head">
                        <span class="oxacm-head-ico"><i class="ti" :class="id ? 'ti-edit' : 'ti-folder-plus'"></i></span>
                        <div>
                            <h5>@{{ id ? 'Edit account' : 'Add account' }}</h5>
                            <p v-if="id && accountHasTransactions">Code, type, and parent are locked because this account has transactions.</p>
                            <p v-else-if="id">No transactions recorded · all account details can be edited.</p>
                            <p v-else>A code is assigned automatically when you save.</p>
                        </div>
                        <button type="button" class="oxacm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit">
                        <div class="oxacm-body">
                            <div class="oxacm-sec">
                                <div class="oxacm-field" v-if="id">
                                    <label>Account code <span class="req">*</span></label>
                                    <div class="oxacm-input">
                                        <i class="ti ti-hash"></i>
                                        <input type="text" class="form-control" v-model.trim="code"
                                            maxlength="50" :disabled="accountHasTransactions">
                                    </div>
                                    <span class="oxacm-error" v-if="formErrors.code">@{{ formErrors.code }}</span>
                                </div>

                                <div class="oxacm-field">
                                    <label>Account name <span class="req">*</span></label>
                                    <div class="oxacm-input">
                                        <i class="ti ti-file-text"></i>
                                        <input type="text" class="form-control" v-model.trim="account_name"
                                            placeholder="e.g. Office Rent" maxlength="190">
                                    </div>
                                    <span class="oxacm-error" v-if="formErrors.name">@{{ formErrors.name }}</span>
                                </div>

                                <div class="oxacm-field">
                                    <label>Type <span class="req">*</span></label>
                                    <div class="oxacm-types">
                                        <button type="button" v-for="type in accountTypeList" :key="type.id" class="oxacm-type"
                                            :class="{ active: account_type === type.id }" :style="{ '--c': typeColor(type) }"
                                            :disabled="accountHasTransactions"
                                            @click="chooseType(type.id)">
                                            <b>@{{ type.name }}</b>
                                            <small>@{{ type.normal_balance === 'DEBIT' ? 'Debit' : 'Credit' }} balance</small>
                                        </button>
                                    </div>
                                    <span class="oxacm-error" v-if="formErrors.account_type_id">@{{ formErrors.account_type_id }}</span>
                                </div>

                                <div class="oxacm-field">
                                    <label>Description</label>
                                    <div class="oxacm-input">
                                        <i class="ti ti-align-left"></i>
                                        <input type="text" class="form-control" v-model.trim="description"
                                            placeholder="Optional account description" maxlength="1000">
                                    </div>
                                    <span class="oxacm-error" v-if="formErrors.description">@{{ formErrors.description }}</span>
                                </div>

                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="oxacm-field">
                                            <label>Parent account</label>
                                            <div class="oxacm-input">
                                                <i class="ti ti-list-tree"></i>
                                                <select class="form-select" v-model="parent_id"
                                                    :disabled="!account_type || accountHasTransactions">
                                                    <option value="">None (top level)</option>
                                                    <option v-for="accnt in parentAccountList" :key="accnt.id" :value="accnt.id">
                                                        @{{ accnt.code }} · @{{ accnt.name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <span class="oxacm-hint" v-if="!account_type">Choose a type first.</span>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="oxacm-field">
                                            <label>Status</label>
                                            <div class="oxacm-toggle">
                                                <button type="button" :class="{ active: String(status) === '1' }" @click="status = 1">
                                                    <i class="ti ti-circle-check"></i>Active
                                                </button>
                                                <button type="button" :class="{ active: String(status) === '0' }" @click="status = 0">
                                                    <i class="ti ti-circle-x"></i>Inactive
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="oxacm-hint" v-if="accountHasTransactions">
                                        Account code, type, and parent cannot be changed after transactions are recorded.
                                        Name, description, and status remain editable.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="oxacm-foot">
                            <button type="button" class="oxacm-btn oxacm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxacm-btn oxacm-btn-primary" :disabled="submit_button_flag">
                                <i class="ti ti-check"></i>@{{ submit_button_flag ? 'Saving…' : (id ? 'Update account' : 'Create account') }}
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

                accountList: [],
                accountTypeList: [],
                parentAccountList: [],
                filterParentAccountList: [],
                summary: {},

                // form
                id: '',
                code: '',
                account_name: '',
                description: '',
                account_type: '',
                parent_id: '',
                status: 1,
                accountHasTransactions: false,
                reference_type: '',
                reference_id: '',
                formErrors: {},
                submit_button_flag: false,
                statusUpdating: {},

                // filters
                search: '',
                searchTimer: null,
                filter_account_type: '',
                filter_ledger: '',
                filter_parent_account: '',
                filter_status: '',
                filter_balance_from: '',
                filter_balance_to: '',
                showBalance: false,
                page_length: '25',
                ledgerOptions: [
                    { value: '', label: 'All ledgers' },
                    { value: 'general', label: 'General accounts' },
                    { value: 'customer', label: 'Customers' },
                    { value: 'supplier', label: 'Suppliers' },
                    { value: 'employee', label: 'Employee salary' },
                    { value: 'advance', label: 'Employee advance' },
                    { value: 'commission', label: 'Employee commission' }
                ],

                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 0
                },
                offset: 4
            },
            computed: {
                hasFilters: function() {
                    return this.search !== '' || this.filter_account_type !== '' || this.filter_ledger !== '' ||
                        this.filter_parent_account !== '' || this.filter_status !== '' ||
                        this.filter_balance_from !== '' || this.filter_balance_to !== '';
                },
                typeTotal: function() {
                    var byType = this.summary.by_type || {};
                    return Object.keys(byType).reduce(function(sum, key) {
                        return sum + Number(byType[key] || 0);
                    }, 0);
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
            mounted: function() {
                this.getLoggedUserInfo();
                this.getAccountTypesList();
                this.getAccountsList();
                this.getFilterParentAccounts();
                var self = this;
                $('#add_account').on('hidden.bs.modal', function() {
                    self.resetForm();
                });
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
                formatCurrency: function(amount) {
                    return new Intl.NumberFormat('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(Number(amount) || 0);
                },
                balanceClass: function(value) {
                    var n = Number(value) || 0;
                    if (n < 0) return 'neg';
                    if (n === 0) return 'zero';
                    return 'pos';
                },
                typeColor: function(type) {
                    var colors = {
                        ASSET: '#1f8de8',
                        LIABILITY: '#f59e0b',
                        EQUITY: '#6a2fc9',
                        REVENUE: '#0f9d63',
                        EXPENSE: '#e11d48'
                    };
                    if (!type) return '#7a8aa0';
                    return colors[String(type.code || '').toUpperCase()] || '#0891b2';
                },
                typeCount: function(typeId) {
                    var byType = this.summary.by_type || {};
                    return Number(byType[typeId] || 0);
                },
                ledgerMeta: function(referenceType) {
                    var map = {
                        customer: { label: 'Customer', icon: 'user' },
                        supplier: { label: 'Supplier', icon: 'truck' },
                        employee: { label: 'Salary', icon: 'id-badge' },
                        advance: { label: 'Advance', icon: 'wallet' },
                        commission: { label: 'Commission', icon: 'percentage' }
                    };
                    return map[referenceType] || { label: 'General', icon: 'folder' };
                },

                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getAccountsList(1);
                    }, 350);
                },
                setType: function(typeId) {
                    this.filter_account_type = typeId;
                    this.getAccountsList(1);
                },
                changePage: function(page) {
                    this.getAccountsList(page);
                },
                resetFilters: function() {
                    this.search = '';
                    this.filter_account_type = '';
                    this.filter_ledger = '';
                    this.filter_parent_account = '';
                    this.filter_status = '';
                    this.filter_balance_from = '';
                    this.filter_balance_to = '';
                    this.getAccountsList(1);
                },

                getAccountsList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.get('/api/accounts/list', {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            account_type: this.filter_account_type,
                            ledger: this.filter_ledger,
                            parent_account: this.filter_parent_account,
                            status: this.filter_status,
                            balance_from: this.filter_balance_from,
                            balance_to: this.filter_balance_to
                        }
                    }).then(function(response) {
                        self.accountList = response.data.data || [];
                        if (response.data.pagination) self.pagination = response.data.pagination;
                        self.summary = response.data.summary || {};
                        self.loading = false;
                    }).catch(function(error) {
                        self.accountList = [];
                        self.loading = false;
                        self.toast('error', self.errorMessage(error, 'Could not load accounts'));
                    });
                },
                getAccountTypesList: function() {
                    var self = this;
                    axios.get('/api/accountTypes/list').then(function(response) {
                        self.accountTypeList = (response.data.data || []).map(function(type) {
                            return {
                                id: type.id,
                                name: type.name,
                                code: type.code,
                                normal_balance: type.normal_balance
                            };
                        });
                    }).catch(function() {});
                },
                fetchParentAccounts: function(excludeId) {
                    if (!this.account_type) {
                        this.parentAccountList = [];
                        return;
                    }
                    var self = this;
                    var params = { account_type_id: this.account_type };
                    if (excludeId) params.exclude_id = excludeId;
                    axios.get('/api/parent-accounts/list', { params: params }).then(function(response) {
                        self.parentAccountList = response.data.data || [];
                    }).catch(function() {
                        self.parentAccountList = [];
                    });
                },
                getFilterParentAccounts: function() {
                    var self = this;
                    axios.get('/api/parent-accounts/list').then(function(response) {
                        self.filterParentAccountList = response.data.data || [];
                    }).catch(function() {});
                },

                chooseType: function(typeId) {
                    if (this.accountHasTransactions) return;
                    if (this.account_type === typeId) return;
                    this.account_type = typeId;
                    this.parent_id = '';
                    this.formErrors = Object.assign({}, this.formErrors, { account_type_id: '' });
                    this.fetchParentAccounts(this.id || null);
                },
                showEditAccountModal: function(data) {
                    this.resetForm();
                    if (data && data.id > 0) {
                        this.id = data.id;
                        this.code = data.code;
                        this.account_name = data.name;
                        this.description = data.description || '';
                        this.account_type = data.account_type_id;
                        this.parent_id = data.parent_id || '';
                        this.reference_type = data.reference_type || '';
                        this.reference_id = data.reference_id || '';
                        this.status = data.is_active ? 1 : 0;
                        this.accountHasTransactions = !!data.has_transactions;
                        this.fetchParentAccounts(data.id);
                    }
                    $('#add_account').modal('show');
                },
                toggleAccountStatus: function(data) {
                    var nextStatus = data.is_active ? 0 : 1;
                    if (nextStatus === 0 && !window.confirm('Mark "' + data.name + '" as inactive? It will no longer be available for new transactions.')) {
                        return;
                    }

                    var self = this;
                    this.$set(this.statusUpdating, data.id, true);
                    axios.patch('/api/accounts/status', {
                        id: data.id,
                        status: nextStatus
                    }).then(function(response) {
                        if (!response.data.success) {
                            throw new Error(response.data.message || 'Could not update account status');
                        }
                        self.getAccountsList(self.pagination.current_page || 1);
                        self.toast('success', response.data.message || 'Account status updated');
                    }).catch(function(error) {
                        self.toast('error', self.errorMessage(error, 'Could not update account status'));
                    }).then(function() {
                        self.$delete(self.statusUpdating, data.id);
                    });
                },
                resetForm: function() {
                    this.id = '';
                    this.code = '';
                    this.account_name = '';
                    this.description = '';
                    this.account_type = '';
                    this.parent_id = '';
                    this.status = 1;
                    this.accountHasTransactions = false;
                    this.reference_type = '';
                    this.reference_id = '';
                    this.parentAccountList = [];
                    this.formErrors = {};
                    this.submit_button_flag = false;
                },
                validateBeforeSubmit: function() {
                    var errors = {};
                    if (!this.account_name) errors.name = 'Enter an account name.';
                    if (!this.account_type) errors.account_type_id = 'Choose a type.';
                    this.formErrors = errors;
                    if (Object.keys(errors).length) return;
                    this.createAccount();
                },
                createAccount: function() {
                    var formData = new FormData();
                    formData.append('name', this.account_name);
                    formData.append('code', this.code);
                    formData.append('description', this.description);
                    formData.append('account_type_id', this.account_type);
                    formData.append('parent_id', this.parent_id);
                    formData.append('status', this.status);
                    formData.append('id', this.id);
                    formData.append('user_id', this.user_id);
                    formData.append('reference_type', this.reference_type);
                    formData.append('reference_id', this.reference_id);

                    var isEdit = this.id > 0;
                    if (isEdit) formData.append('_method', 'put');

                    this.submit_button_flag = true;
                    var self = this;
                    axios.post(isEdit ? '/api/accounts/update' : '/api/accounts/store', formData)
                        .then(function(response) {
                            if (response.data.code == 0) {
                                self.toast('success', response.data.message || 'Account saved');
                                $('#add_account').modal('hide');
                                self.getAccountsList(isEdit ? self.pagination.current_page : 1);
                                self.getFilterParentAccounts();
                            } else {
                                self.toast('error', response.data.message || 'Could not save the account');
                            }
                        })
                        .catch(function(error) {
                            var errs = (error.response && error.response.data && error.response.data.errors) || {};
                            var mapped = {};
                            Object.keys(errs).forEach(function(key) {
                                mapped[key] = Array.isArray(errs[key]) ? errs[key][0] : errs[key];
                            });
                            self.formErrors = mapped;
                            self.toast('error', self.errorMessage(error, 'Could not save the account'));
                        })
                        .then(function() {
                            self.submit_button_flag = false;
                        });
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
            }
        });
    </script>
@endsection
