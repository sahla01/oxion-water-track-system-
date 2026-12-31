@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxob,
        .oxobm {
            --oxob-brand: #c2185b;
            --oxob-brand-2: #ff4f8b;
            --oxob-water: #1f8de8;
            --oxob-ink: #14233a;
            --oxob-muted: #7a8aa0;
            --oxob-border: #e8eef5;
        }

        .oxob-anim { animation: oxobUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxobUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxob .page-header .oxob-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxob-muted);
        }

        .oxob-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxob-btn {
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

        .oxob-btn i { font-size: 16px; }
        .oxob-btn:hover { transform: translateY(-1px); }

        .oxob-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxob-brand), var(--oxob-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxob-btn-primary:hover { color: #fff; }

        .oxob-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxob-border);
        }

        .oxob-btn-light:hover { color: var(--oxob-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxob-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxob-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxob-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxob-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxob-stat-ico {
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

        .oxob-stat-txt { min-width: 0; }

        .oxob-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxob-muted);
        }

        .oxob-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxob-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxob-stat-txt small { display: block; font-size: 11.5px; color: var(--oxob-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxob-panel {
            background: #fff;
            border: 1px solid var(--oxob-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxob-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxob-border); }

        .oxob-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxob-toolbar-row + .oxob-toolbar-row { margin-top: 10px; }

        .oxob-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxob-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxob-search input,
        .oxob-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxob-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxob-ink);
            outline: none;
        }

        .oxob-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxob-select { padding: 0 10px; min-width: 140px; }

        .oxob-search input:focus,
        .oxob-select:focus {
            background: #fff;
            border-color: var(--oxob-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxob-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxob-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxob-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxob-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxob-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxob-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxob-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxob-brand));
        }

        .oxob-chip.active .dot { background: #fff; }

        .oxob-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxob-muted);
        }

        .oxob-period b { color: var(--oxob-ink); }

        /* ---------- table ---------- */
        .oxob-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxob-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxob-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxob-muted);
            border-bottom: 1px solid var(--oxob-border);
            white-space: nowrap;
        }

        .oxob-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxob-border);
            vertical-align: middle;
        }

        .oxob-table tbody tr:hover { background: #f9fbfe; }
        .oxob-table tbody tr:last-child td { border-bottom: 0; }
        .oxob-table tbody tr.is-cancelled td { opacity: .6; }

        .oxob-no {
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

        .oxob-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxob-mark {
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

        .oxob-name { font-weight: 700; color: var(--oxob-ink); line-height: 1.25; }
        .oxob-meta { display: block; font-size: 12px; color: var(--oxob-muted); }
        .oxob-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxob-when i { color: #8aa0ba; margin-right: 4px; }
        .oxob-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxob-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxob-net { font-weight: 800; color: var(--oxob-brand); font-size: 14px; white-space: nowrap; }

        .oxob-pill {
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

        .oxob-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxob-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxob-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxob-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxob-icon-btn:hover { color: #fff; background: var(--oxob-water); border-color: var(--oxob-water); }
        .oxob-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxob-pay-btn {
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

        .oxob-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxob-cards { display: none; padding: 10px; gap: 10px; }
        .oxob-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxob-border); }

        .oxob-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxob-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxob-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxob-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxob-muted); }
        .oxob-card-grid b { font-size: 13px; color: var(--oxob-ink); }

        .oxob-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxob-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxobShimmer 1.2s linear infinite;
        }

        @keyframes oxobShimmer { to { background-position: -200% 0; } }

        .oxob-empty { text-align: center; padding: 40px 16px; color: var(--oxob-muted); }

        .oxob-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxob-brand);
            background: #fff0f5;
        }

        .oxob-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxob-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxob-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxob-border);
        }

        .oxob-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxob-muted);
            flex-wrap: wrap;
        }

        .oxob-foot-info b { color: var(--oxob-ink); }

        .oxob-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxob-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxob-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxob-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxob-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxob-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxob-brand), var(--oxob-brand-2));
        }

        /* ---------- modals ---------- */
        .oxobm .modal-dialog { max-width: 720px; }
        .oxobm.oxobm-sm .modal-dialog { max-width: 520px; }

        .oxobm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxobm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxobm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxobm-head-ico {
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

        .oxobm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxobm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxobm-close {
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

        .oxobm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxobm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxobm-sec-title {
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

        .oxobm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxobm-field { margin-bottom: 12px; }

        .oxobm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxobm-field .req { color: #e11d48; }
        .oxobm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxobm-input { position: relative; }

        .oxobm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxobm .form-control,
        .oxobm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxobm .oxobm-input .form-control,
        .oxobm .oxobm-input .form-select { padding-left: 36px; }

        .oxobm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxobm .form-control:focus,
        .oxobm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxobm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxobm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxobm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxobm-total b { font-size: 16px; color: #14233a; }
        .oxobm-total.is-minus b { color: #e11d48; }

        .oxobm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxobm-total.is-net small,
        .oxobm-total.is-net b { color: #fff; }

        .oxobm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxobm-btn {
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

        .oxobm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxobm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxobm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxobm-btn-primary:disabled,
        .oxobm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxobm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxobm-paycard .oxob-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxobm-paycard-amt { margin-left: auto; text-align: right; }
        .oxobm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxobm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxobm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxobm-mode {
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

        .oxobm-mode input { display: none; }
        .oxobm-mode i { font-size: 18px; color: #94a6bd; }

        .oxobm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxobm-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxobm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxobm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxobm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxobm-info b { font-size: 13.5px; color: #14233a; }

        .oxobm-lines { list-style: none; margin: 0; padding: 0; }

        .oxobm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxobm-lines li:last-child { border-bottom: 0; }
        .oxobm-lines li b { color: #14233a; }
        .oxobm-lines li.plus b { color: #0f9d63; }
        .oxobm-lines li.minus b { color: #e11d48; }
        .oxobm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxobm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxobm-lines li.net b { color: #fff; font-size: 16px; }

        .oxobm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxob-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxob-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxob-stat { padding: 10px; gap: 8px; }
            .oxob-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxob-stat-txt b { font-size: 15px; }
            .oxob-table-wrap { display: none; }
            .oxob-cards { display: grid; }
            .oxob-actions { margin-top: 10px; justify-content: stretch; }
            .oxob-actions .oxob-btn { flex: 1; }
            .oxob-select { flex: 1 1 120px; }
            .oxob-period { margin-left: 0; width: 100%; }
            .oxob-foot { justify-content: center; }
            .oxobm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxobm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxobm-totals,
            .oxobm-info { grid-template-columns: 1fr 1fr; }
            .oxobm-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- opening balance extras ---------- */
        .oxob-tabs {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxob-tab {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1.5px solid var(--oxob-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
            text-align: left;
            transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease;
        }

        .oxob-tab::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxob-tab:hover { transform: translateY(-2px); border-color: color-mix(in srgb, var(--c) 40%, white); }

        .oxob-tab.active {
            border-color: var(--c);
            background: linear-gradient(150deg, color-mix(in srgb, var(--c) 8%, white), #fff 60%);
            box-shadow: 0 14px 28px -20px var(--c);
        }

        .oxob-tab.active::before {
            content: "";
            position: absolute;
            left: 14px;
            right: 14px;
            bottom: 0;
            height: 3px;
            border-radius: 3px 3px 0 0;
            background: var(--c);
        }

        .oxob-tab-ico {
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

        .oxob-tab-txt { min-width: 0; }
        .oxob-tab-txt span { display: block; font-size: 12px; font-weight: 600; color: var(--oxob-muted); }

        .oxob-tab-txt b {
            display: block;
            font-size: 17px;
            font-weight: 800;
            color: var(--oxob-ink);
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxob-tab-txt small { display: block; font-size: 11.5px; color: var(--oxob-muted); }

        .oxob-panel-title { display: flex; align-items: center; gap: 10px; margin-right: 6px; }

        .oxob-panel-ico {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 12%, white);
        }

        .oxob-panel-title b { display: block; font-size: 14px; color: var(--oxob-ink); line-height: 1.2; }
        .oxob-panel-title small { display: block; font-size: 11.5px; color: var(--oxob-muted); }

        .oxob-num { color: #a0afc2; font-weight: 700; font-size: 12px; }
        .oxob-mark i { font-size: 16px; }
        .oxob-amount { font-weight: 800; color: var(--oxob-ink); font-size: 14px; white-space: nowrap; }

        .oxob-due { min-width: 140px; }

        .oxob-due-top {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            font-size: 12px;
        }

        .oxob-due-top b { color: #c2185b; font-size: 13px; white-space: nowrap; }
        .oxob-due-top span { color: var(--oxob-muted); font-weight: 600; white-space: nowrap; }

        .oxob-bar { height: 6px; margin-top: 4px; border-radius: 99px; background: #fde4ee; overflow: hidden; }

        .oxob-bar span {
            display: block;
            height: 100%;
            border-radius: 99px;
            background: linear-gradient(90deg, #0f9d63, #34c98a);
        }

        .oxob-settled {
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

        .oxobm-types {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 6px;
        }

        .oxobm-type {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            padding: 9px 6px;
            border-radius: 12px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 12.5px;
            font-weight: 700;
            color: #4a5d78;
        }

        .oxobm-type i { font-size: 19px; color: #94a6bd; }
        .oxobm-type:hover { border-color: color-mix(in srgb, var(--c) 45%, white); }

        .oxobm-type.active {
            color: var(--c);
            border-color: var(--c);
            background: color-mix(in srgb, var(--c) 9%, white);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 15%, transparent);
        }

        .oxobm-type.active i { color: var(--c); }
        .oxobm-hint b { color: #34465f; }
        .oxobm-error { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }
        .oxobm .form-select:disabled { background: #f3f6fa; }

        @media (max-width: 1199.98px) {
            .oxob-tabs { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxob-tabs { gap: 8px; }
            .oxob-tab { padding: 10px; gap: 8px; }
            .oxob-tab-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxob-tab-txt b { font-size: 14px; }
            .oxob-panel-title { width: 100%; }
            .oxobm-types { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxob">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Opening Balance</h4>
                            <p class="oxob-sub">Balances brought into the books at the start of a financial year.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxob-actions">
                                <button type="button" class="oxob-btn oxob-btn-primary" @click="openAddModal()">
                                    <i class="ti ti-plus"></i>Enter opening balance
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxob-tabs">
                    <button type="button" v-for="(tab, i) in tabs" :key="tab.value" class="oxob-tab oxob-anim"
                        :class="{ active: filter_type === tab.value }"
                        :style="{ '--c': tab.color, animationDelay: (i * 60) + 'ms' }" @click="setType(tab.value)">
                        <span class="oxob-tab-ico"><i class="ti" :class="'ti-' + tab.icon"></i></span>
                        <span class="oxob-tab-txt">
                            <span>@{{ tab.label }}</span>
                            <b>@{{ formatCurrency(tabStat(tab.value).total) }}</b>
                            <small>@{{ tabStat(tab.value).count }} @{{ tabStat(tab.value).count === 1 ? 'entry' : 'entries' }}</small>
                        </span>
                    </button>
                </div>

                <div class="oxob-panel oxob-anim" style="animation-delay:80ms">
                    <div class="oxob-toolbar">
                        <div class="oxob-toolbar-row">
                            <div class="oxob-panel-title">
                                <span class="oxob-panel-ico" :style="{ '--c': currentTab.color }"><i class="ti" :class="'ti-' + currentTab.icon"></i></span>
                                <div>
                                    <b>@{{ currentTab.label }}</b>
                                    <small>@{{ currentTab.hint }}</small>
                                </div>
                            </div>
                            <div class="oxob-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput" :placeholder="currentTab.search">
                            </div>
                            <button type="button" class="oxob-btn oxob-btn-light" @click="resetFilters" v-if="search">
                                <i class="ti ti-reload"></i>Clear
                            </button>
                        </div>
                    </div>

                    <div class="oxob-table-wrap">
                        <table class="oxob-table">
                            <thead>
                                <tr>
                                    <th style="width:42px">#</th>
                                    <th>@{{ isParty ? (filter_type === 'customer' ? 'Customer' : 'Supplier') : 'Account' }}</th>
                                    <th>Opening date</th>
                                    <th class="text-end">Opening amount</th>
                                    <template v-if="isParty">
                                        <th class="text-end">Paid</th>
                                        <th style="min-width:150px">Remaining</th>
                                    </template>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 6" :key="'sk' + n">
                                        <td><div class="oxob-skel" style="width:18px"></div></td>
                                        <td><div class="oxob-skel" style="width:60%"></div></td>
                                        <td><div class="oxob-skel" style="width:80px"></div></td>
                                        <td><div class="oxob-skel ms-auto" style="width:80px"></div></td>
                                        <template v-if="isParty">
                                            <td><div class="oxob-skel ms-auto" style="width:70px"></div></td>
                                            <td><div class="oxob-skel" style="width:120px"></div></td>
                                        </template>
                                    </tr>
                                </template>
                                <tr v-else-if="!entries.length">
                                    <td :colspan="isParty ? 6 : 4">
                                        <div class="oxob-empty">
                                            <div class="oxob-empty-ico"><i class="ti ti-scale-outline-off"></i></div>
                                            <h6>No opening balances here</h6>
                                            <p class="mb-0" v-if="search">Nothing matches "@{{ search }}".</p>
                                            <p class="mb-0" v-else>@{{ currentTab.empty }}</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(row, index) in entries" :key="filter_type + row.id">
                                    <td class="oxob-num">@{{ (pagination.from || 1) + index }}</td>
                                    <td>
                                        <div class="oxob-person">
                                            <span class="oxob-mark" :style="{ '--c': isParty ? avatarColor(row.name) : currentTab.color }">
                                                <template v-if="isParty">@{{ initials(row.name) }}</template>
                                                <i v-else class="ti" :class="'ti-' + accountIcon(row)"></i>
                                            </span>
                                            <div>
                                                <div class="oxob-name">@{{ row.name }}</div>
                                                <span class="oxob-meta" v-if="row.code">Code @{{ row.code }}</span>
                                                <span class="oxob-meta" v-else-if="row.description">@{{ row.description }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="oxob-when"><i class="ti ti-calendar"></i>@{{ prettyDate(row.opening_date) }}</span></td>
                                    <td class="text-end"><span class="oxob-amount">@{{ formatCurrency(row.amount) }}</span></td>
                                    <template v-if="isParty">
                                        <td class="text-end"><span class="oxob-money">@{{ formatCurrency(row.paid_amount) }}</span></td>
                                        <td>
                                            <div class="oxob-due" v-if="remaining(row) > 0.009">
                                                <div class="oxob-due-top">
                                                    <b>@{{ formatCurrency(remaining(row)) }}</b>
                                                    <span>@{{ paidPercent(row) }}% paid</span>
                                                </div>
                                                <div class="oxob-bar"><span :style="{ width: paidPercent(row) + '%' }"></span></div>
                                            </div>
                                            <span class="oxob-settled" v-else><i class="ti ti-circle-check"></i>Settled</span>
                                        </td>
                                    </template>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxob-cards" v-if="!loading">
                        <div class="oxob-empty" v-if="!entries.length">
                            <div class="oxob-empty-ico"><i class="ti ti-scale-outline-off"></i></div>
                            <h6>No opening balances here</h6>
                        </div>
                        <div class="oxob-card" v-else v-for="row in entries" :key="'c' + filter_type + row.id">
                            <div class="oxob-card-top">
                                <div class="oxob-person">
                                    <span class="oxob-mark" :style="{ '--c': isParty ? avatarColor(row.name) : currentTab.color }">
                                        <template v-if="isParty">@{{ initials(row.name) }}</template>
                                        <i v-else class="ti" :class="'ti-' + accountIcon(row)"></i>
                                    </span>
                                    <div>
                                        <div class="oxob-name">@{{ row.name }}</div>
                                        <span class="oxob-meta">@{{ prettyDate(row.opening_date) }}</span>
                                    </div>
                                </div>
                                <span class="oxob-amount">@{{ formatCurrency(row.amount) }}</span>
                            </div>
                            <div class="oxob-due mt-2" v-if="isParty && remaining(row) > 0.009">
                                <div class="oxob-due-top">
                                    <b>@{{ formatCurrency(remaining(row)) }} left</b>
                                    <span>@{{ paidPercent(row) }}% paid</span>
                                </div>
                                <div class="oxob-bar"><span :style="{ width: paidPercent(row) + '%' }"></span></div>
                            </div>
                            <span class="oxob-settled mt-2" v-else-if="isParty"><i class="ti ti-circle-check"></i>Settled</span>
                        </div>
                    </div>

                    <div class="oxob-foot" v-if="pagination.total">
                        <div class="oxob-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model="page_length" @change="getOpeningBalanceList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxob-pager">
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

        <!-- Enter opening balance -->
        <div class="modal fade oxobm oxobm-sm" id="add_opening_balance" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxobm-head">
                        <span class="oxobm-head-ico"><i class="ti ti-scale"></i></span>
                        <div>
                            <h5>Enter opening balance</h5>
                            <p>Posts an opening journal entry for the account.</p>
                        </div>
                        <button type="button" class="oxobm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit">
                        <div class="oxobm-body">
                            <div class="oxobm-sec">
                                <div class="oxobm-field">
                                    <label>Account type <span class="req">*</span></label>
                                    <div class="oxobm-types">
                                        <button type="button" v-for="tab in tabs" :key="tab.value" class="oxobm-type"
                                            :class="{ active: account_type === tab.value }" :style="{ '--c': tab.color }"
                                            @click="chooseType(tab.value)">
                                            <i class="ti" :class="'ti-' + tab.icon"></i>@{{ tab.short }}
                                        </button>
                                    </div>
                                    <span class="oxobm-hint" v-if="account_type === 'customer' || account_type === 'supplier'">
                                        Saved as a ledger opening balance and listed under <b>Other</b>. Balances added from the
                                        @{{ account_type }} screen show in the @{{ account_type === 'customer' ? 'Customers' : 'Suppliers' }} tab.
                                    </span>
                                </div>

                                <div class="oxobm-field">
                                    <label>Account <span class="req">*</span></label>
                                    <div class="oxobm-input mb-2" v-if="accounts.length > 12">
                                        <i class="ti ti-search"></i>
                                        <input type="text" class="form-control" v-model="account_search" placeholder="Filter accounts by name or code">
                                    </div>
                                    <div class="oxobm-input">
                                        <i class="ti ti-building-bank"></i>
                                        <select class="form-select" v-model="account_id" :disabled="loadingAccounts">
                                            <option value="">@{{ loadingAccounts ? 'Loading accounts…' : 'Select account (' + filteredAccounts.length + ')' }}</option>
                                            <option v-for="acc in filteredAccounts" :key="acc.id" :value="acc.id">
                                                @{{ acc.code ? acc.code + ' · ' : '' }}@{{ acc.name }}
                                            </option>
                                        </select>
                                    </div>
                                    <span class="oxobm-error" v-if="formErrors.account_id">@{{ formErrors.account_id }}</span>
                                </div>

                                <div class="row">
                                    <div class="col-6">
                                        <div class="oxobm-field">
                                            <label>Date <span class="req">*</span></label>
                                            <div class="oxobm-input">
                                                <i class="ti ti-calendar"></i>
                                                <input type="date" class="form-control" v-model="start_date" :max="today">
                                            </div>
                                            <span class="oxobm-error" v-if="formErrors.start_date">@{{ formErrors.start_date }}</span>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxobm-field">
                                            <label>Amount <span class="req">*</span></label>
                                            <div class="oxobm-input">
                                                <i class="ti ti-cash"></i>
                                                <input type="number" step="any" class="form-control" v-model="amount" placeholder="0.00">
                                            </div>
                                            <span class="oxobm-error" v-if="formErrors.amount">@{{ formErrors.amount }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxobm-foot">
                            <button type="button" class="oxobm-btn oxobm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxobm-btn oxobm-btn-primary" :disabled="submit_button_flag">
                                <i class="ti ti-check"></i>@{{ submit_button_flag ? 'Saving…' : 'Save opening balance' }}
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
                loadingAccounts: false,
                base_url: "{{ url('/') }}",
                logged_user_id: '',

                entries: [],
                tabStats: {},
                tabs: [
                    {
                        value: 'company', label: 'Company · Cash & bank', short: 'Company', icon: 'building-bank', color: '#1f8de8',
                        hint: 'Cash and bank accounts', search: 'Search account name or code',
                        empty: 'Enter the cash and bank balances you started the year with.'
                    },
                    {
                        value: 'customer', label: 'Customers', short: 'Customer', icon: 'users', color: '#c2185b',
                        hint: 'Amounts customers owed at the start', search: 'Search customer name',
                        empty: 'Customer opening balances are added from the customer screen.'
                    },
                    {
                        value: 'supplier', label: 'Suppliers', short: 'Supplier', icon: 'truck', color: '#f59e0b',
                        hint: 'Amounts owed to suppliers at the start', search: 'Search supplier name',
                        empty: 'Supplier opening balances are added from the supplier screen.'
                    },
                    {
                        value: 'other', label: 'Other accounts', short: 'Other', icon: 'folders', color: '#6a2fc9',
                        hint: 'Any other ledger, e.g. assets, capital, loans', search: 'Search account name or code',
                        empty: 'Use Enter opening balance for assets, capital, loans and similar.'
                    }
                ],

                // form
                accounts: [],
                account_search: '',
                account_id: '',
                account_type: 'company',
                start_date: '',
                amount: '',
                formErrors: {},
                submit_button_flag: false,
                today: '',

                // filters
                filter_type: 'company',
                search: '',
                searchTimer: null,
                page_length: '25',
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
                currentTab: function() {
                    var type = this.filter_type;
                    return this.tabs.find(function(tab) {
                        return tab.value === type;
                    }) || this.tabs[0];
                },
                isParty: function() {
                    return this.filter_type === 'customer' || this.filter_type === 'supplier';
                },
                filteredAccounts: function() {
                    var term = this.account_search.trim().toLowerCase();
                    if (!term) return this.accounts;
                    return this.accounts.filter(function(acc) {
                        return String(acc.name || '').toLowerCase().indexOf(term) !== -1 ||
                            String(acc.code || '').toLowerCase().indexOf(term) !== -1;
                    });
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
                todayYmd: function() {
                    var d = new Date();
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' +
                        String(d.getDate()).padStart(2, '0');
                },
                prettyDate: function(date) {
                    if (!date) return '—';
                    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    var p = String(date).substring(0, 10).split('-');
                    if (p.length !== 3) return date;
                    return Number(p[2]) + ' ' + months[Number(p[1]) - 1] + ' ' + p[0];
                },
                formatCurrency: function(amount) {
                    return new Intl.NumberFormat('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(Number(amount) || 0);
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
                accountIcon: function(row) {
                    var name = String(row.name || '').toLowerCase();
                    if (name.indexOf('cash') !== -1) return 'cash';
                    if (this.filter_type === 'company') return 'building-bank';
                    return 'folder';
                },
                remaining: function(row) {
                    return Math.max(0, (Number(row.amount) || 0) - (Number(row.paid_amount) || 0));
                },
                paidPercent: function(row) {
                    var amount = Number(row.amount) || 0;
                    if (amount <= 0) return 100;
                    return Math.min(100, Math.round((Number(row.paid_amount) || 0) / amount * 100));
                },
                tabStat: function(type) {
                    return this.tabStats[type] || { count: 0, total: 0 };
                },

                // ---- list ----
                setType: function(type) {
                    if (this.filter_type === type) return;
                    this.filter_type = type;
                    this.entries = [];
                    this.getOpeningBalanceList(1);
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getOpeningBalanceList(1);
                    }, 350);
                },
                resetFilters: function() {
                    this.search = '';
                    this.getOpeningBalanceList(1);
                },
                changePage: function(page) {
                    this.getOpeningBalanceList(page);
                },
                getOpeningBalanceList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    var urls = {
                        company: '/api/opening-balance/list',
                        other: '/api/opening-balance/list',
                        customer: '/api/opening-balance/customer-list',
                        supplier: '/api/opening-balance/supplier-list'
                    };
                    var type = this.filter_type;
                    var params = { page: page, page_length: this.page_length, search: this.search };
                    if (type === 'company' || type === 'other') params.account_type = type;

                    this.loading = true;
                    var self = this;
                    axios.get(urls[type], { params: params }).then(function(response) {
                        if (type !== self.filter_type) return; // a newer tab was chosen meanwhile
                        var payload = response.data.data || {};
                        if (response.data.code != 0) {
                            self.entries = [];
                            self.toast('error', response.data.message || 'Could not load opening balances');
                        } else {
                            self.entries = payload.opening_balances || [];
                            if (payload.pagination) self.pagination = payload.pagination;
                            if (payload.tabs) self.tabStats = payload.tabs;
                        }
                        self.loading = false;
                    }).catch(function(error) {
                        if (type !== self.filter_type) return;
                        self.entries = [];
                        self.loading = false;
                        self.toast('error', self.errorMessage(error, 'Could not load opening balances'));
                    });
                },

                // ---- form ----
                loadAccounts: function(type) {
                    var urls = {
                        company: '/api/accounting/cash-bank-accounts-list',
                        customer: '/api/accounting/customer-accounts-list',
                        supplier: '/api/accounting/supplier-accounts-list',
                        other: '/api/accounting/other-accounts-list'
                    };
                    if (!urls[type]) {
                        this.accounts = [];
                        return;
                    }
                    this.loadingAccounts = true;
                    var self = this;
                    axios.get(urls[type]).then(function(response) {
                        if (type !== self.account_type) return;
                        self.accounts = response.data.status === 'Success' ? (response.data.data || []) : [];
                        self.loadingAccounts = false;
                    }).catch(function() {
                        if (type !== self.account_type) return;
                        self.accounts = [];
                        self.loadingAccounts = false;
                    });
                },
                chooseType: function(type) {
                    if (this.account_type === type) return;
                    this.account_type = type;
                    this.account_id = '';
                    this.account_search = '';
                    this.accounts = [];
                    this.loadAccounts(type);
                },
                resetForm: function() {
                    this.account_id = '';
                    this.account_search = '';
                    this.start_date = '';
                    this.amount = '';
                    this.formErrors = {};
                    this.submit_button_flag = false;
                },
                openAddModal: function() {
                    this.resetForm();
                    this.today = this.todayYmd();
                    var type = this.filter_type;
                    if (this.account_type !== type || !this.accounts.length) {
                        this.account_type = type;
                        this.accounts = [];
                        this.loadAccounts(type);
                    }
                    $('#add_opening_balance').modal('show');
                },
                validateBeforeSubmit: function() {
                    var errors = {};
                    if (!this.account_id) errors.account_id = 'Choose an account.';
                    if (!this.start_date) errors.start_date = 'Choose a date.';
                    if (this.amount === '' || isNaN(Number(this.amount))) errors.amount = 'Enter an amount.';
                    this.formErrors = errors;
                    if (Object.keys(errors).length) return;
                    this.enterOpeningBalance();
                },
                enterOpeningBalance: function() {
                    var formData = new FormData();
                    formData.append('start_date', this.start_date);
                    formData.append('amount', this.amount);
                    formData.append('account_id', this.account_id);
                    formData.append('account_type', this.account_type);
                    formData.append('id', '');
                    formData.append('logged_user_id', this.logged_user_id);

                    this.submit_button_flag = true;
                    var self = this;
                    var savedType = this.account_type;
                    axios.post('/api/opening-balance/store', formData)
                        .then(function(response) {
                            if (response.data.code == 0) {
                                self.toast('success', response.data.message || 'Opening balance saved');
                                $('#add_opening_balance').modal('hide');
                                // customer/supplier entries made here are listed under Other
                                var showType = (savedType === 'customer' || savedType === 'supplier') ? 'other' : savedType;
                                if (self.filter_type !== showType) {
                                    self.filter_type = showType;
                                }
                                self.getOpeningBalanceList(1);
                            } else {
                                self.toast('error', response.data.message || 'Could not save the opening balance');
                            }
                        })
                        .catch(function(error) {
                            var errs = (error.response && error.response.data && error.response.data.errors) || {};
                            var mapped = {};
                            Object.keys(errs).forEach(function(key) {
                                mapped[key] = Array.isArray(errs[key]) ? errs[key][0] : errs[key];
                            });
                            self.formErrors = mapped;
                            self.toast('error', self.errorMessage(error, 'Could not save the opening balance'));
                        })
                        .then(function() {
                            self.submit_button_flag = false;
                        });
                },

                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.logged_user_id = user.data.id;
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
                this.today = this.todayYmd();
                this.getOpeningBalanceList();
                var self = this;
                $('#add_opening_balance').on('hidden.bs.modal', function() {
                    self.resetForm();
                });
            }
        });
    </script>
@endsection
