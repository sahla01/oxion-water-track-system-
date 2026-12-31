@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxvc,
        .oxvcm {
            --oxvc-brand: #c2185b;
            --oxvc-brand-2: #ff4f8b;
            --oxvc-water: #1f8de8;
            --oxvc-ink: #14233a;
            --oxvc-muted: #7a8aa0;
            --oxvc-border: #e8eef5;
        }

        .oxvc-anim { animation: oxvcUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxvcUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxvc .page-header .oxvc-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxvc-muted);
        }

        .oxvc-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxvc-btn {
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

        .oxvc-btn i { font-size: 16px; }
        .oxvc-btn:hover { transform: translateY(-1px); }

        .oxvc-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxvc-brand), var(--oxvc-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxvc-btn-primary:hover { color: #fff; }

        .oxvc-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxvc-border);
        }

        .oxvc-btn-light:hover { color: var(--oxvc-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxvc-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxvc-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxvc-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxvc-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxvc-stat-ico {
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

        .oxvc-stat-txt { min-width: 0; }

        .oxvc-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxvc-muted);
        }

        .oxvc-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxvc-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxvc-stat-txt small { display: block; font-size: 11.5px; color: var(--oxvc-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxvc-panel {
            background: #fff;
            border: 1px solid var(--oxvc-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxvc-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxvc-border); }

        .oxvc-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxvc-toolbar-row + .oxvc-toolbar-row { margin-top: 10px; }

        .oxvc-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxvc-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxvc-search input,
        .oxvc-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxvc-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxvc-ink);
            outline: none;
        }

        .oxvc-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxvc-select { padding: 0 10px; min-width: 140px; }

        .oxvc-search input:focus,
        .oxvc-select:focus {
            background: #fff;
            border-color: var(--oxvc-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxvc-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxvc-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxvc-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxvc-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxvc-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxvc-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxvc-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxvc-brand));
        }

        .oxvc-chip.active .dot { background: #fff; }

        .oxvc-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxvc-muted);
        }

        .oxvc-period b { color: var(--oxvc-ink); }

        /* ---------- table ---------- */
        .oxvc-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxvc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxvc-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxvc-muted);
            border-bottom: 1px solid var(--oxvc-border);
            white-space: nowrap;
        }

        .oxvc-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxvc-border);
            vertical-align: middle;
        }

        .oxvc-table tbody tr:hover { background: #f9fbfe; }
        .oxvc-table tbody tr:last-child td { border-bottom: 0; }
        .oxvc-table tbody tr.is-cancelled td { opacity: .6; }

        .oxvc-no {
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

        .oxvc-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxvc-mark {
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

        .oxvc-name { font-weight: 700; color: var(--oxvc-ink); line-height: 1.25; }
        .oxvc-meta { display: block; font-size: 12px; color: var(--oxvc-muted); }
        .oxvc-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxvc-when i { color: #8aa0ba; margin-right: 4px; }
        .oxvc-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxvc-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxvc-net { font-weight: 800; color: var(--oxvc-brand); font-size: 14px; white-space: nowrap; }

        .oxvc-pill {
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

        .oxvc-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxvc-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxvc-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxvc-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxvc-icon-btn:hover { color: #fff; background: var(--oxvc-water); border-color: var(--oxvc-water); }
        .oxvc-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxvc-pay-btn {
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

        .oxvc-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxvc-cards { display: none; padding: 10px; gap: 10px; }
        .oxvc-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxvc-border); }

        .oxvc-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxvc-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxvc-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxvc-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxvc-muted); }
        .oxvc-card-grid b { font-size: 13px; color: var(--oxvc-ink); }

        .oxvc-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxvc-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxvcShimmer 1.2s linear infinite;
        }

        @keyframes oxvcShimmer { to { background-position: -200% 0; } }

        .oxvc-empty { text-align: center; padding: 40px 16px; color: var(--oxvc-muted); }

        .oxvc-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxvc-brand);
            background: #fff0f5;
        }

        .oxvc-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxvc-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxvc-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxvc-border);
        }

        .oxvc-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxvc-muted);
            flex-wrap: wrap;
        }

        .oxvc-foot-info b { color: var(--oxvc-ink); }

        .oxvc-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxvc-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxvc-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxvc-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxvc-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxvc-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxvc-brand), var(--oxvc-brand-2));
        }

        /* ---------- modals ---------- */
        .oxvcm .modal-dialog { max-width: 720px; }
        .oxvcm.oxvcm-sm .modal-dialog { max-width: 520px; }

        .oxvcm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxvcm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxvcm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxvcm-head-ico {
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

        .oxvcm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxvcm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxvcm-close {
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

        .oxvcm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxvcm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxvcm-sec-title {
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

        .oxvcm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxvcm-field { margin-bottom: 12px; }

        .oxvcm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxvcm-field .req { color: #e11d48; }
        .oxvcm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxvcm-input { position: relative; }

        .oxvcm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxvcm .form-control,
        .oxvcm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxvcm .oxvcm-input .form-control,
        .oxvcm .oxvcm-input .form-select { padding-left: 36px; }

        .oxvcm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxvcm .form-control:focus,
        .oxvcm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxvcm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxvcm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxvcm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxvcm-total b { font-size: 16px; color: #14233a; }
        .oxvcm-total.is-minus b { color: #e11d48; }

        .oxvcm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxvcm-total.is-net small,
        .oxvcm-total.is-net b { color: #fff; }

        .oxvcm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxvcm-btn {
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

        .oxvcm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxvcm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxvcm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxvcm-btn-primary:disabled,
        .oxvcm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxvcm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxvcm-paycard .oxvc-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxvcm-paycard-amt { margin-left: auto; text-align: right; }
        .oxvcm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxvcm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxvcm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxvcm-mode {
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

        .oxvcm-mode input { display: none; }
        .oxvcm-mode i { font-size: 18px; color: #94a6bd; }

        .oxvcm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxvcm-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxvcm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxvcm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxvcm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxvcm-info b { font-size: 13.5px; color: #14233a; }

        .oxvcm-lines { list-style: none; margin: 0; padding: 0; }

        .oxvcm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxvcm-lines li:last-child { border-bottom: 0; }
        .oxvcm-lines li b { color: #14233a; }
        .oxvcm-lines li.plus b { color: #0f9d63; }
        .oxvcm-lines li.minus b { color: #e11d48; }
        .oxvcm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxvcm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxvcm-lines li.net b { color: #fff; font-size: 16px; }

        .oxvcm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxvc-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxvc-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxvc-stat { padding: 10px; gap: 8px; }
            .oxvc-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxvc-stat-txt b { font-size: 15px; }
            .oxvc-table-wrap { display: none; }
            .oxvc-cards { display: grid; }
            .oxvc-actions { margin-top: 10px; justify-content: stretch; }
            .oxvc-actions .oxvc-btn { flex: 1; }
            .oxvc-select { flex: 1 1 120px; }
            .oxvc-period { margin-left: 0; width: 100%; }
            .oxvc-foot { justify-content: center; }
            .oxvcm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxvcm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxvcm-totals,
            .oxvcm-info { grid-template-columns: 1fr 1fr; }
            .oxvcm-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- voucher extras ---------- */
        .oxvc-range {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            margin: 0;
            padding: 0 10px;
            border-radius: 12px;
            border: 1.5px solid var(--oxvc-border);
            background: #f8fafd;
        }

        .oxvc-range span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #8aa0ba;
        }

        .oxvc-range input { width: 128px; border: 0; background: transparent; font-size: 13px; color: var(--oxvc-ink); outline: none; }
        .oxvc-range:focus-within { background: #fff; border-color: var(--oxvc-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }

        .oxvc-quick {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxvc-border);
        }

        .oxvc-quick button {
            height: 30px;
            padding: 0 11px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxvc-quick button.active { background: #fff; color: var(--oxvc-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }

        .oxvc-chip em {
            font-style: normal;
            font-size: 11px;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 999px;
            background: #f3f6fb;
            color: #4a5d78;
        }

        .oxvc-chip.active em { background: rgba(255, 255, 255, .25); color: #fff; }

        .oxvc-no {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            background: #fff0f5;
            color: var(--oxvc-brand);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .2px;
            white-space: nowrap;
        }

        .oxvc-no:hover { color: #fff; background: var(--oxvc-brand); }

        .oxvc-auto {
            display: inline-block;
            margin-left: 4px;
            padding: 1px 6px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
            background: #f1f4f8;
        }

        .oxvc-flow { display: flex; align-items: center; gap: 6px; min-width: 220px; max-width: 380px; }
        .oxvc-flow i { color: #a0afc2; font-size: 14px; flex: 0 0 auto; }

        .oxvc-flow-acc {
            min-width: 0;
            font-weight: 700;
            color: var(--oxvc-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxvc-narr {
            max-width: 380px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxvc-amount { font-weight: 800; color: var(--oxvc-ink); font-size: 14px; white-space: nowrap; }
        .oxvc-dr { font-weight: 700; color: #1f8de8; }
        .oxvc-cr { font-weight: 700; color: #c2185b; }
        .oxvc-zero { color: #c3cdda; }

        /* ---------- voucher form ---------- */
        .oxvcm.oxvcm-xl .modal-dialog { max-width: 980px; }
        .oxvcm .modal-content { overflow: visible; }
        .oxvcm-head { border-radius: 18px 18px 0 0; }
        .oxvcm-foot { border-radius: 0 0 18px 18px; align-items: center; }

        .oxvcm-warn {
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

        .oxvcm-warn i { font-size: 16px; margin-top: 1px; }

        .oxvcm-types {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 8px;
        }

        .oxvcm-type {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 13px;
            border: 1.5px solid #e3eaf3;
            background: #fff;
            text-align: left;
        }

        .oxvcm-type > i {
            width: 34px;
            height: 34px;
            flex: 0 0 auto;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 12%, white);
        }

        .oxvcm-type b { display: block; font-size: 13.5px; color: #14233a; line-height: 1.2; }
        .oxvcm-type small { display: block; font-size: 11.5px; color: #7a8aa0; }
        .oxvcm-type:hover { border-color: color-mix(in srgb, var(--c) 45%, white); }

        .oxvcm-type.active,
        .oxvcm-type.is-other {
            border-color: var(--c);
            background: color-mix(in srgb, var(--c) 7%, white);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 14%, transparent);
        }

        .oxvcm-type.active > i { color: #fff; background: var(--c); }

        .oxvcm-guide {
            display: flex;
            gap: 6px;
            margin: -2px 0 10px;
            font-size: 12px;
            color: #4a5d78;
        }

        .oxvcm-guide i { color: #1f8de8; font-size: 15px; margin-top: 1px; }

        .oxvcm-sides {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 10px;
        }

        .oxvcm-side {
            padding: 10px 12px 12px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
            border-top: 3px solid var(--c);
        }

        .oxvcm-side-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .oxvcm-side-head b { font-size: 13.5px; color: var(--c); }
        .oxvcm-side-head b small { font-size: 11px; color: #7a8aa0; font-weight: 700; }
        .oxvcm-side-head span { font-size: 15px; font-weight: 800; color: #14233a; }

        .oxvcm-line {
            padding: 8px;
            margin-bottom: 8px;
            border-radius: 12px;
            background: #f8fafd;
            border: 1px solid #edf1f6;
        }

        .oxvcm-line-row { display: flex; gap: 6px; margin-top: 6px; }
        .oxvcm-line-row .form-control { min-height: 36px; height: 36px; padding: 0 10px; font-size: 13px; }
        .oxvcm-line-row .oxvcm-amt { flex: 0 0 120px; font-weight: 700; text-align: right; }

        .oxvcm-del {
            flex: 0 0 36px;
            height: 36px;
            border-radius: 10px;
            border: 1px solid #fbd5dd;
            background: #fff;
            color: #e11d48;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxvcm-del:hover { color: #fff; background: #e11d48; border-color: #e11d48; }

        .oxvcm-add {
            width: 100%;
            height: 36px;
            border-radius: 11px;
            border: 1.5px dashed color-mix(in srgb, var(--c) 40%, white);
            background: color-mix(in srgb, var(--c) 4%, white);
            color: var(--c);
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .oxvcm-add:hover { background: color-mix(in srgb, var(--c) 10%, white); }

        .oxvcm-balance {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-right: auto;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 700;
            color: #7a8aa0;
            background: #f3f6fa;
        }

        .oxvcm-balance i { font-size: 16px; }
        .oxvcm-balance.ok { color: #0b7a4c; background: #e9f8f1; }
        .oxvcm-balance.bad { color: #b4123f; background: #fdecef; }
        .oxvcm-error { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }
        .oxvcm-btn { text-decoration: none; }

        /* view modal */
        .oxvcm-head[style*="--c"] {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(255, 255, 255, .25), transparent 70%),
                linear-gradient(120deg, color-mix(in srgb, var(--c) 80%, black) 0%, var(--c) 55%, #1f8de8 100%);
        }

        .oxvcm-entries { width: 100%; margin-bottom: 8px; }

        .oxvcm-entries th {
            padding: 6px 4px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .6px;
            text-transform: uppercase;
            color: #7a8aa0;
            border-bottom: 1px solid #e8eef5;
        }

        .oxvcm-entries td { padding: 8px 4px; font-size: 13px; border-bottom: 1px dashed #e8eef5; }
        .oxvcm-entries tfoot td { font-weight: 800; color: #14233a; border-bottom: 0; border-top: 1px solid #e8eef5; }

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

        @media (max-width: 991.98px) {
            .oxvcm-sides { grid-template-columns: 1fr; }
        }

        @media (max-width: 767.98px) {
            .oxvc-range { flex: 1 1 140px; }
            .oxvc-range input { flex: 1; width: auto; }
            .oxvcm-foot { flex-wrap: wrap; }
            .oxvcm-balance { width: 100%; justify-content: center; }
            .oxvcm .modal-content { overflow: visible; }
        }
    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxvc">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Vouchers</h4>
                            <p class="oxvc-sub">Receipts, payments, contra and journal entries, plus the vouchers created by sales and purchases.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxvc-actions">
                                <button type="button" class="oxvc-btn oxvc-btn-primary" @click="openCreateModal()">
                                    <i class="ti ti-plus"></i>New voucher
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxvc-stats">
                    <div class="oxvc-stat oxvc-anim" style="--c:#c2185b">
                        <span class="oxvc-stat-ico"><i class="ti ti-receipt-2"></i></span>
                        <div class="oxvc-stat-txt">
                            <span>@{{ filters.type ? typeMeta(filters.type).label + ' total' : 'Total amount' }}</span>
                            <b>@{{ formatCurrency(total_amount) }}</b>
                            <small>@{{ Number(pagination.total || 0).toLocaleString() }} vouchers · @{{ periodLabel }}</small>
                        </div>
                    </div>
                    <div class="oxvc-stat oxvc-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxvc-stat-ico"><i class="ti ti-arrow-down-left"></i></span>
                        <div class="oxvc-stat-txt">
                            <span>Receipts</span>
                            <b>@{{ formatCurrency(typeStat('receipt').amount) }}</b>
                            <small>@{{ Number(typeStat('receipt').count).toLocaleString() }} money in</small>
                        </div>
                    </div>
                    <div class="oxvc-stat oxvc-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxvc-stat-ico"><i class="ti ti-arrow-up-right"></i></span>
                        <div class="oxvc-stat-txt">
                            <span>Payments</span>
                            <b>@{{ formatCurrency(typeStat('payment').amount) }}</b>
                            <small>@{{ Number(typeStat('payment').count).toLocaleString() }} money out</small>
                        </div>
                    </div>
                    <div class="oxvc-stat oxvc-anim" style="--c:#1f8de8;animation-delay:180ms">
                        <span class="oxvc-stat-ico"><i class="ti ti-arrows-exchange"></i></span>
                        <div class="oxvc-stat-txt">
                            <span>Contra & journal</span>
                            <b>@{{ formatCurrency(typeStat('contra').amount + typeStat('journal').amount) }}</b>
                            <small>@{{ typeStat('contra').count + typeStat('journal').count }} transfers / adjustments</small>
                        </div>
                    </div>
                </div>

                <div class="oxvc-panel oxvc-anim" style="animation-delay:80ms">
                    <div class="oxvc-toolbar">
                        <div class="oxvc-toolbar-row">
                            <div class="oxvc-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="filters.search" @input="onSearchInput"
                                    placeholder="Search voucher no or narration">
                            </div>
                            <label class="oxvc-range">
                                <span>From</span>
                                <input type="date" v-model="filters.startDate" :max="filters.endDate || null" @change="loadVouchers(1)">
                            </label>
                            <label class="oxvc-range">
                                <span>To</span>
                                <input type="date" v-model="filters.endDate" :min="filters.startDate || null" @change="loadVouchers(1)">
                            </label>
                            <div class="oxvc-quick">
                                <button type="button" :class="{ active: quickRange === 'today' }" @click="setQuickRange('today')">Today</button>
                                <button type="button" :class="{ active: quickRange === 'month' }" @click="setQuickRange('month')">This month</button>
                            </div>
                            <button type="button" class="oxvc-btn oxvc-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                        <div class="oxvc-toolbar-row">
                            <div class="oxvc-chips">
                                <button type="button" class="oxvc-chip" :class="{ active: filters.type === '' }" style="--c:#c2185b"
                                    @click="setType('')">
                                    <span class="dot"></span>All <em>@{{ Number(summary.count || 0).toLocaleString() }}</em>
                                </button>
                                <button type="button" v-for="t in visibleTypes" :key="t.value" class="oxvc-chip"
                                    :class="{ active: filters.type === t.value }" :style="{ '--c': t.color }" @click="setType(t.value)">
                                    <span class="dot"></span>@{{ t.label }} <em>@{{ Number(typeStat(t.value).count).toLocaleString() }}</em>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxvc-table-wrap">
                        <table class="oxvc-table">
                            <thead>
                                <tr>
                                    <th>Voucher</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Accounts</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxvc-skel" style="width:80px"></div></td>
                                        <td><div class="oxvc-skel" style="width:70px"></div></td>
                                        <td><div class="oxvc-skel" style="width:60px"></div></td>
                                        <td><div class="oxvc-skel" style="width:75%"></div></td>
                                        <td><div class="oxvc-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxvc-skel" style="width:60px"></div></td>
                                        <td><div class="oxvc-skel ms-auto" style="width:70px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!vouchers.length">
                                    <td colspan="7">
                                        <div class="oxvc-empty">
                                            <div class="oxvc-empty-ico"><i class="ti ti-receipt-off"></i></div>
                                            <h6>No vouchers found</h6>
                                            <p class="mb-0">Try another type, date range or search.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="voucher in vouchers" :key="voucher.id">
                                    <td>
                                        <a href="#" class="oxvc-no" @click.prevent="viewVoucher(voucher)">@{{ voucher.voucher_no }}</a>
                                        <span class="oxvc-auto" v-if="!voucher.is_manual" title="Created automatically">Auto</span>
                                    </td>
                                    <td><span class="oxvc-when">@{{ prettyDate(voucher.voucher_date) }}</span></td>
                                    <td><span class="oxvc-pill" :style="{ '--c': typeMeta(voucher.voucher_type).color }">@{{ typeMeta(voucher.voucher_type).label }}</span></td>
                                    <td>
                                        <div class="oxvc-flow">
                                            <span class="oxvc-flow-acc" :title="sideNames(voucher, 'debit')">@{{ sideLabel(voucher, 'debit') }}</span>
                                            <i class="ti ti-arrow-left"></i>
                                            <span class="oxvc-flow-acc" :title="sideNames(voucher, 'credit')">@{{ sideLabel(voucher, 'credit') }}</span>
                                        </div>
                                        <span class="oxvc-meta oxvc-narr" v-if="voucher.narration" :title="voucher.narration">@{{ voucher.narration }}</span>
                                    </td>
                                    <td class="text-end"><span class="oxvc-amount">@{{ formatCurrency(voucher.total_credit) }}</span></td>
                                    <td><span class="oxvc-pill" :style="{ '--c': statusMeta(voucher.status).color }">@{{ statusMeta(voucher.status).label }}</span></td>
                                    <td class="text-end">
                                        <div class="oxvc-row-actions">
                                            <button type="button" class="oxvc-icon-btn" title="View" @click="viewVoucher(voucher)">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            <button type="button" class="oxvc-icon-btn" title="Edit" @click="editVoucher(voucher)">
                                                <i class="ti ti-pencil"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxvc-cards" v-if="!loading">
                        <div class="oxvc-empty" v-if="!vouchers.length">
                            <div class="oxvc-empty-ico"><i class="ti ti-receipt-off"></i></div>
                            <h6>No vouchers found</h6>
                        </div>
                        <div class="oxvc-card" v-else v-for="voucher in vouchers" :key="'c' + voucher.id">
                            <div class="oxvc-card-top">
                                <div>
                                    <a href="#" class="oxvc-no" @click.prevent="viewVoucher(voucher)">@{{ voucher.voucher_no }}</a>
                                    <span class="oxvc-meta">@{{ prettyDate(voucher.voucher_date) }} · @{{ typeMeta(voucher.voucher_type).label }}</span>
                                </div>
                                <span class="oxvc-amount">@{{ formatCurrency(voucher.total_credit) }}</span>
                            </div>
                            <div class="oxvc-meta mt-2">@{{ sideLabel(voucher, 'debit') }} ← @{{ sideLabel(voucher, 'credit') }}</div>
                            <div class="oxvc-card-foot">
                                <span class="oxvc-pill" :style="{ '--c': statusMeta(voucher.status).color }">@{{ statusMeta(voucher.status).label }}</span>
                                <div class="oxvc-row-actions">
                                    <button type="button" class="oxvc-icon-btn" @click="viewVoucher(voucher)"><i class="ti ti-eye"></i></button>
                                    <button type="button" class="oxvc-icon-btn" @click="editVoucher(voucher)"><i class="ti ti-pencil"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="oxvc-foot" v-if="pagination.total">
                        <div class="oxvc-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString() }}</b></span>
                            <select v-model.number="per_page" @change="loadVouchers(1)">
                                <option :value="15">15 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                                <option :value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxvc-pager">
                            <li v-if="pagination.current_page > 1">
                                <a href="#" @click.prevent="loadVouchers(pagination.current_page - 1)">«</a>
                            </li>
                            <li v-for="page in pagesNumber" :key="page" :class="{ active: page === pagination.current_page }">
                                <a href="#" @click.prevent="loadVouchers(page)">@{{ page }}</a>
                            </li>
                            <li v-if="pagination.current_page < pagination.last_page">
                                <a href="#" @click.prevent="loadVouchers(pagination.current_page + 1)">»</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create / edit -->
        <div class="modal fade oxvcm oxvcm-xl" id="voucherModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxvcm-head">
                        <span class="oxvcm-head-ico"><i class="ti" :class="id ? 'ti-pencil' : 'ti-file-plus'"></i></span>
                        <div>
                            <h5>@{{ id ? 'Edit voucher ' + editingNo : 'New voucher' }}</h5>
                            <p>Debits and credits must balance before you can save.</p>
                        </div>
                        <button type="button" class="oxvcm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="saveVoucher">
                        <div class="oxvcm-body">
                            <div class="oxvcm-warn" v-if="id && !editingManual">
                                <i class="ti ti-alert-triangle"></i>
                                This voucher was created automatically. Saving changes rewrites its ledger entry only — the
                                original sale, purchase or payroll record is not changed.
                            </div>

                            <div class="oxvcm-types">
                                <button type="button" v-for="t in formTypes" :key="t.value" class="oxvcm-type"
                                    :class="{ active: voucher_type === t.value }" :style="{ '--c': t.color }" @click="chooseType(t.value)">
                                    <i class="ti" :class="'ti-' + t.icon"></i>
                                    <span><b>@{{ t.label }}</b><small>@{{ t.desc }}</small></span>
                                </button>
                                <div class="oxvcm-type is-other" v-if="voucher_type && !isFormType(voucher_type)" :style="{ '--c': typeMeta(voucher_type).color }">
                                    <i class="ti ti-file-invoice"></i>
                                    <span><b>@{{ typeMeta(voucher_type).label }}</b><small>Generated type</small></span>
                                </div>
                            </div>
                            <span class="oxvcm-error" v-if="formErrors.voucher_type">@{{ formErrors.voucher_type }}</span>

                            <div class="oxvcm-sec mt-2">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="oxvcm-field">
                                            <label>Date <span class="req">*</span></label>
                                            <div class="oxvcm-input">
                                                <i class="ti ti-calendar"></i>
                                                <input type="date" class="form-control" v-model="voucher_date">
                                            </div>
                                            <span class="oxvcm-error" v-if="formErrors.voucher_date">@{{ formErrors.voucher_date }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="oxvcm-field">
                                            <label>Description <span class="req">*</span></label>
                                            <div class="oxvcm-input">
                                                <i class="ti ti-notes"></i>
                                                <input type="text" class="form-control" v-model="description" placeholder="What is this voucher for?">
                                            </div>
                                            <span class="oxvcm-error" v-if="formErrors.description">@{{ formErrors.description }}</span>
                                        </div>
                                    </div>
                                </div>
                                <p class="oxvcm-guide" v-if="typeGuide"><i class="ti ti-info-circle"></i>@{{ typeGuide }}</p>
                            </div>

                            <div class="oxvcm-sides">
                                <div class="oxvcm-side" style="--c:#1f8de8">
                                    <div class="oxvcm-side-head">
                                        <b>Debit <small>(Dr)</small></b>
                                        <span>@{{ formatCurrency(debitTotal) }}</span>
                                    </div>
                                    <div class="oxvcm-line" v-for="(row, index) in sectionDr" :key="'dr' + row.key">
                                        <ox-account-picker v-model="row.account_id" :accounts="accounts"
                                            placeholder="Choose debit account"></ox-account-picker>
                                        <div class="oxvcm-line-row">
                                            <input type="number" step="0.01" min="0" class="form-control oxvcm-amt" v-model="row.debit_amount" placeholder="0.00">
                                            <input type="text" class="form-control" v-model="row.remarks" placeholder="Remarks (optional)">
                                            <button type="button" class="oxvcm-del" v-if="sectionDr.length > 1" title="Remove line" @click="removeLine(sectionDr, index)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="oxvcm-add"  @click="addLine(sectionDr, 'debit_amount')">
                                        <i class="ti ti-plus"></i>Add debit line
                                    </button>
                                    <span class="oxvcm-hint" v-else>Payment vouchers take one debit account — the party being paid.</span>
                                </div>

                                <div class="oxvcm-side" style="--c:#c2185b">
                                    <div class="oxvcm-side-head">
                                        <b>Credit <small>(Cr)</small></b>
                                        <span>@{{ formatCurrency(creditTotal) }}</span>
                                    </div>
                                    <div class="oxvcm-line" v-for="(row, index) in sectionCr" :key="'cr' + row.key">
                                        <ox-account-picker v-model="row.account_id" :accounts="accounts"
                                            placeholder="Choose credit account"></ox-account-picker>
                                        <div class="oxvcm-line-row">
                                            <input type="number" step="0.01" min="0" class="form-control oxvcm-amt" v-model="row.credit_amount" placeholder="0.00">
                                            <input type="text" class="form-control" v-model="row.remarks" placeholder="Remarks (optional)">
                                            <button type="button" class="oxvcm-del" v-if="sectionCr.length > 1" title="Remove line" @click="removeLine(sectionCr, index)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="button" class="oxvcm-add" @click="addLine(sectionCr, 'credit_amount')">
                                        <i class="ti ti-plus"></i>Add credit line
                                    </button>
                                    <span class="oxvcm-hint" v-else>Receipt vouchers take one credit account — the party who paid.</span>
                                </div>
                            </div>
                            <span class="oxvcm-error d-block mb-2" v-if="formErrors.lines">@{{ formErrors.lines }}</span>
                        </div>
                        <div class="oxvcm-foot">
                            <div class="oxvcm-balance" :class="{ ok: isBalanced, bad: !isBalanced && (debitTotal || creditTotal) }">
                                <i class="ti" :class="isBalanced ? 'ti-circle-check' : 'ti-scale'"></i>
                                <span v-if="isBalanced">Balanced · @{{ formatCurrency(debitTotal) }}</span>
                                <span v-else-if="debitTotal || creditTotal">Difference @{{ formatCurrency(Math.abs(difference)) }} (@{{ difference > 0 ? 'more debit' : 'more credit' }})</span>
                                <span v-else>Enter the amounts</span>
                            </div>
                            <button type="button" class="oxvcm-btn oxvcm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxvcm-btn oxvcm-btn-primary" :disabled="saving || !isBalanced">
                                <i class="ti ti-check"></i>@{{ saving ? 'Saving…' : (id ? 'Update voucher' : 'Save voucher') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- View -->
        <div class="modal fade oxvcm" id="viewModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedVoucher">
                    <div class="oxvcm-head" :style="{ '--c': typeMeta(selectedVoucher.voucher_type).color }">
                        <span class="oxvcm-head-ico"><i class="ti" :class="'ti-' + typeMeta(selectedVoucher.voucher_type).icon"></i></span>
                        <div>
                            <h5>@{{ selectedVoucher.voucher_no }}</h5>
                            <p>@{{ typeMeta(selectedVoucher.voucher_type).label }} · @{{ prettyDate(selectedVoucher.voucher_date) }}</p>
                        </div>
                        <button type="button" class="oxvcm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxvcm-body">
                        <div class="oxvcm-info">
                            <div><small>Amount</small><b>@{{ formatCurrency(selectedVoucher.total_credit) }}</b></div>
                            <div>
                                <small>Status</small>
                                <span class="oxvc-pill" :style="{ '--c': statusMeta(selectedVoucher.status).color }">@{{ statusMeta(selectedVoucher.status).label }}</span>
                            </div>
                            <div><small>Source</small><b>@{{ selectedVoucher.is_manual ? 'Entered manually' : 'Automatic' }}</b></div>
                        </div>
                        <div class="oxvcm-sec">
                            <table class="oxvcm-entries">
                                <thead>
                                    <tr>
                                        <th>Account</th>
                                        <th class="text-end">Debit</th>
                                        <th class="text-end">Credit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in selectedVoucher.entries" :key="item.id">
                                        <td>
                                            <div class="oxvc-name">@{{ item.account ? item.account.name : 'Account #' + item.account_id }}</div>
                                            <span class="oxvc-meta">
                                                <template v-if="item.account">@{{ item.account.code }}</template>
                                                <template v-if="item.remarks"> · @{{ item.remarks }}</template>
                                            </span>
                                        </td>
                                        <td class="text-end"><span :class="Number(item.debit) ? 'oxvc-dr' : 'oxvc-zero'">@{{ Number(item.debit) ? formatCurrency(item.debit) : '—' }}</span></td>
                                        <td class="text-end"><span :class="Number(item.credit) ? 'oxvc-cr' : 'oxvc-zero'">@{{ Number(item.credit) ? formatCurrency(item.credit) : '—' }}</span></td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td>Total</td>
                                        <td class="text-end">@{{ formatCurrency(selectedVoucher.total_debit) }}</td>
                                        <td class="text-end">@{{ formatCurrency(selectedVoucher.total_credit) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="oxvcm-sec" v-if="selectedVoucher.narration">
                            <div class="oxvcm-sec-title"><i class="ti ti-notes"></i>Narration</div>
                            <p class="oxvcm-note">@{{ selectedVoucher.narration }}</p>
                        </div>
                    </div>
                    <div class="oxvcm-foot">
                        <a class="oxvcm-btn oxvcm-btn-light me-auto" :href="base_url + '/admin/voucher-info/' + selectedVoucher.id" target="_blank">
                            <i class="ti ti-external-link"></i>Open full page
                        </a>
                        <button type="button" class="oxvcm-btn oxvcm-btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="oxvcm-btn oxvcm-btn-primary" @click="editFromView">
                            <i class="ti ti-pencil"></i>Edit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Searchable account dropdown (replaces select2 inside the voucher form).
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
                selected: function() {
                    var id = this.value;
                    if (id === '' || id === null || id === undefined) return null;
                    return this.accounts.find(function(acc) {
                        return acc.id == id;
                    }) || null;
                },
                results: function() {
                    var term = this.query.trim().toLowerCase();
                    var list = !term ? this.accounts : this.accounts.filter(function(acc) {
                        return String(acc.name || '').toLowerCase().indexOf(term) !== -1 ||
                            String(acc.code || '').toLowerCase().indexOf(term) !== -1;
                    });
                    return list.slice(0, 60);
                },
                total: function() {
                    var term = this.query.trim().toLowerCase();
                    if (!term) return this.accounts.length;
                    return this.accounts.filter(function(acc) {
                        return String(acc.name || '').toLowerCase().indexOf(term) !== -1 ||
                            String(acc.code || '').toLowerCase().indexOf(term) !== -1;
                    }).length;
                }
            },
            methods: {
                tag: function(acc) {
                    var map = { customer: 'Customer', supplier: 'Supplier', employee: 'Salary', advance: 'Advance', commission: 'Commission' };
                    return map[acc.reference_type] || '';
                },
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
                '    <span v-if="selected" class="oxap-val"><b>@{{ selected.name }}</b><small>@{{ selected.code }}<template v-if="tag(selected)"> · @{{ tag(selected) }}</template></small></span>' +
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
                '        <em v-if="tag(acc)">@{{ tag(acc) }}</em>' +
                '      </button>' +
                '      <div class="oxap-none" v-if="!results.length">No account matches "@{{ query }}"</div>' +
                '    </div>' +
                '    <div class="oxap-more" v-if="total > results.length">Showing @{{ results.length }} of @{{ total }} — keep typing to narrow down</div>' +
                '  </div>' +
                '</div>'
        });

        var lineKey = 0;

        function newLine(amountField) {
            var line = { key: ++lineKey, account_id: '', remarks: '' };
            line[amountField] = '';
            return line;
        }

        const app = new Vue({
            el: '#app',
            data: {
                base_url: "{{ url('/') }}",
                loading: true,
                saving: false,
                vouchers: [],
                accounts: [],
                total_amount: 0,
                summary: {},
                selectedVoucher: null,

                // form
                id: '',
                editingNo: '',
                editingManual: true,
                voucher_type: '',
                voucher_date: '',
                description: '',
                sectionDr: [],
                sectionCr: [],
                formErrors: {},

                // filters
                filters: {
                    search: '',
                    type: '',
                    startDate: '',
                    endDate: ''
                },
                quickRange: '',
                searchTimer: null,
                per_page: 15,
                pagination: {
                    total: 0,
                    per_page: 15,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 3,

                types: [
                    { value: 'receipt', label: 'Receipt', color: '#0f9d63', icon: 'arrow-down-left' },
                    { value: 'payment', label: 'Payment', color: '#e11d48', icon: 'arrow-up-right' },
                    { value: 'contra', label: 'Contra', color: '#1f8de8', icon: 'arrows-exchange' },
                    { value: 'journal', label: 'Journal', color: '#6a2fc9', icon: 'notebook' },
                    { value: 'sales', label: 'Sales', color: '#c2185b', icon: 'shopping-cart' },
                    { value: 'purchase', label: 'Purchase', color: '#f59e0b', icon: 'truck-delivery' },
                    { value: 'sales_return', label: 'Sales return', color: '#0891b2', icon: 'receipt-refund' },
                    { value: 'purchase_return', label: 'Purchase return', color: '#a16207', icon: 'receipt-refund' }
                ],
                formTypes: [
                    { value: 'receipt', label: 'Receipt', desc: 'Money in', color: '#0f9d63', icon: 'arrow-down-left' },
                    { value: 'payment', label: 'Payment', desc: 'Money out', color: '#e11d48', icon: 'arrow-up-right' },
                    { value: 'contra', label: 'Contra', desc: 'Cash ↔ bank', color: '#1f8de8', icon: 'arrows-exchange' },
                    { value: 'journal', label: 'Journal', desc: 'Adjustment', color: '#6a2fc9', icon: 'notebook' }
                ]
            },

            computed: {
                visibleTypes: function() {
                    var byType = this.summary.by_type || {};
                    var active = this.filters.type;
                    return this.types.filter(function(t) {
                        return (byType[t.value] && byType[t.value].count) || t.value === active ||
                            ['receipt', 'payment', 'contra', 'journal'].indexOf(t.value) !== -1;
                    });
                },
                hasFilters: function() {
                    return this.filters.search !== '' || this.filters.type !== '' ||
                        this.filters.startDate !== '' || this.filters.endDate !== '';
                },
                periodLabel: function() {
                    var f = this.filters;
                    if (f.startDate && f.endDate) {
                        return f.startDate === f.endDate ? this.prettyDate(f.startDate) :
                            this.prettyDate(f.startDate) + ' – ' + this.prettyDate(f.endDate);
                    }
                    if (f.startDate) return 'from ' + this.prettyDate(f.startDate);
                    if (f.endDate) return 'until ' + this.prettyDate(f.endDate);
                    return 'all dates';
                },
                debitTotal: function() {
                    return this.round(this.sectionDr.reduce(function(sum, row) {
                        return sum + (parseFloat(row.debit_amount) || 0);
                    }, 0));
                },
                creditTotal: function() {
                    return this.round(this.sectionCr.reduce(function(sum, row) {
                        return sum + (parseFloat(row.credit_amount) || 0);
                    }, 0));
                },
                difference: function() {
                    return this.round(this.debitTotal - this.creditTotal);
                },
                isBalanced: function() {
                    return this.debitTotal > 0 && Math.abs(this.difference) < 0.005;
                },
                canAddDr: function() {
                    return this.voucher_type !== 'payment';
                },
                canAddCr: function() {
                    return this.voucher_type !== 'receipt';
                },
                typeGuide: function() {
                    var guides = {
                        receipt: 'Debit the cash or bank account that receives the money; credit the one account (e.g. the customer) who paid. Customer receipts settle their open balance automatically.',
                        payment: 'Debit the one account being paid (supplier, employee, commission…); credit the cash or bank account(s) the money leaves from. Supplier and payroll balances are settled automatically.',
                        contra: 'Move money between your own cash and bank accounts: debit the account receiving it, credit the account it leaves.',
                        journal: 'Adjust any accounts. Total debits must equal total credits.'
                    };
                    return guides[this.voucher_type] || '';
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
                round: function(n) {
                    return Math.round((Number(n) || 0) * 100) / 100;
                },
                ymd: function(d) {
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
                typeMeta: function(type) {
                    var found = this.types.find(function(t) {
                        return t.value === type;
                    });
                    if (found) return found;
                    var label = String(type || '—').replace(/_/g, ' ');
                    return { value: type, label: label.charAt(0).toUpperCase() + label.slice(1), color: '#7a8aa0', icon: 'file-invoice' };
                },
                isFormType: function(type) {
                    return this.formTypes.some(function(t) {
                        return t.value === type;
                    });
                },
                statusMeta: function(status) {
                    var map = {
                        approved: { label: 'Posted', color: '#0f9d63' },
                        pending: { label: 'Draft', color: '#f59e0b' },
                        rejected: { label: 'Rejected', color: '#e11d48' },
                        reversed: { label: 'Reversed', color: '#7a8aa0' },
                        cancelled: { label: 'Cancelled', color: '#e11d48' }
                    };
                    return map[status] || { label: status ? String(status) : '—', color: '#7a8aa0' };
                },
                typeStat: function(type) {
                    var byType = this.summary.by_type || {};
                    return byType[type] || { count: 0, amount: 0 };
                },
                sideEntries: function(voucher, side) {
                    return (voucher.entries || []).filter(function(entry) {
                        return Number(entry[side]) > 0;
                    });
                },
                sideNames: function(voucher, side) {
                    return this.sideEntries(voucher, side).map(function(entry) {
                        return entry.account ? entry.account.name : 'Account #' + entry.account_id;
                    }).join(', ');
                },
                sideLabel: function(voucher, side) {
                    var entries = this.sideEntries(voucher, side);
                    if (!entries.length) return '—';
                    var first = entries[0].account ? entries[0].account.name : 'Account #' + entries[0].account_id;
                    return entries.length > 1 ? first + ' +' + (entries.length - 1) : first;
                },

                // ---- list ----
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.loadVouchers(1);
                    }, 350);
                },
                setType: function(type) {
                    this.filters.type = type;
                    this.loadVouchers(1);
                },
                setQuickRange: function(range) {
                    var today = new Date();
                    if (this.quickRange === range) {
                        this.quickRange = '';
                        this.filters.startDate = '';
                        this.filters.endDate = '';
                    } else if (range === 'today') {
                        this.quickRange = 'today';
                        this.filters.startDate = this.ymd(today);
                        this.filters.endDate = this.ymd(today);
                    } else {
                        this.quickRange = 'month';
                        this.filters.startDate = this.ymd(new Date(today.getFullYear(), today.getMonth(), 1));
                        this.filters.endDate = this.ymd(today);
                    }
                    this.loadVouchers(1);
                },
                resetFilters: function() {
                    this.filters = { search: '', type: '', startDate: '', endDate: '' };
                    this.quickRange = '';
                    this.loadVouchers(1);
                },
                loadVouchers: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.get('/api/voucher/list', {
                        params: {
                            page: page,
                            per_page: this.per_page,
                            search: this.filters.search,
                            type: this.filters.type,
                            start_date: this.filters.startDate,
                            end_date: this.filters.endDate
                        }
                    }).then(function(response) {
                        var data = response.data.data || {};
                        self.vouchers = data.vouchers || [];
                        self.total_amount = Number(data.total_amount) || 0;
                        self.summary = data.summary || {};
                        if (data.pagination) self.pagination = data.pagination;
                        self.loading = false;
                    }).catch(function(error) {
                        self.vouchers = [];
                        self.loading = false;
                        self.toast('error', self.errorMessage(error, 'Could not load vouchers'));
                    });
                },
                loadAccounts: function() {
                    var self = this;
                    axios.get('/api/vouchers/accounts/list').then(function(response) {
                        self.accounts = response.data.data || [];
                    }).catch(function() {});
                },

                // ---- form ----
                resetForm: function() {
                    this.id = '';
                    this.editingNo = '';
                    this.editingManual = true;
                    this.voucher_type = '';
                    this.voucher_date = this.ymd(new Date());
                    this.description = '';
                    this.sectionDr = [newLine('debit_amount')];
                    this.sectionCr = [newLine('credit_amount')];
                    this.formErrors = {};
                    this.saving = false;
                },
                openCreateModal: function() {
                    this.resetForm();
                    this.voucher_type = 'receipt';
                    $('#voucherModal').modal('show');
                },
                chooseType: function(type) {
                    this.voucher_type = type;
                    this.formErrors = Object.assign({}, this.formErrors, { voucher_type: '', lines: '' });
                    // Payment = one debit party; receipt = one credit party. Keep the first line, drop the rest.
                    if (type === 'payment' && this.sectionDr.length > 1) this.sectionDr = this.sectionDr.slice(0, 1);
                    if (type === 'receipt' && this.sectionCr.length > 1) this.sectionCr = this.sectionCr.slice(0, 1);
                },
                addLine: function(section, amountField) {
                    section.push(newLine(amountField));
                },
                removeLine: function(section, index) {
                    section.splice(index, 1);
                },
                editVoucher: function(voucher) {
                    var self = this;
                    var open = function() {
                        self.fillForm(voucher);
                        $('#voucherModal').modal('show');
                    };
                    if (voucher.is_manual) return open();
                    var text = voucher.voucher_no + ' was created automatically (' + this.typeMeta(voucher.voucher_type).label.toLowerCase() +
                        '). Editing it here only rewrites its ledger entry; the original record is not changed.';
                    if (window.Swal && Swal.fire) {
                        Swal.fire({
                            title: 'Edit an automatic voucher?',
                            text: text,
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Edit anyway',
                            cancelButtonText: 'Cancel',
                            confirmButtonColor: '#c2185b',
                            focusCancel: true
                        }).then(function(result) {
                            if (result.isConfirmed || result.value) open();
                        });
                    } else if (confirm(text)) {
                        open();
                    }
                },
                editFromView: function() {
                    var voucher = this.selectedVoucher;
                    var self = this;
                    $('#viewModal').modal('hide');
                    setTimeout(function() {
                        self.editVoucher(voucher);
                    }, 300);
                },
                fillForm: function(voucher) {
                    this.resetForm();
                    this.id = voucher.id;
                    this.editingNo = voucher.voucher_no;
                    this.editingManual = !!voucher.is_manual;
                    this.voucher_type = voucher.voucher_type;
                    this.voucher_date = voucher.voucher_date ? String(voucher.voucher_date).substring(0, 10) : '';
                    this.description = voucher.narration || '';
                    var dr = (voucher.entries || []).filter(function(entry) {
                        return parseFloat(entry.debit) > 0;
                    }).map(function(entry) {
                        var line = newLine('debit_amount');
                        line.account_id = entry.account_id;
                        line.debit_amount = entry.debit;
                        line.remarks = entry.remarks || '';
                        return line;
                    });
                    var cr = (voucher.entries || []).filter(function(entry) {
                        return parseFloat(entry.credit) > 0;
                    }).map(function(entry) {
                        var line = newLine('credit_amount');
                        line.account_id = entry.account_id;
                        line.credit_amount = entry.credit;
                        line.remarks = entry.remarks || '';
                        return line;
                    });
                    this.sectionDr = dr.length ? dr : [newLine('debit_amount')];
                    this.sectionCr = cr.length ? cr : [newLine('credit_amount')];
                },
                validate: function() {
                    var errors = {};
                    if (!this.voucher_type) errors.voucher_type = 'Choose a voucher type.';
                    if (!this.voucher_date) errors.voucher_date = 'Choose a date.';
                    if (!this.description || !this.description.trim()) errors.description = 'Enter a description.';
                    var lines = this.sectionDr.map(function(row) {
                        return { account: row.account_id, amount: row.debit_amount };
                    }).concat(this.sectionCr.map(function(row) {
                        return { account: row.account_id, amount: row.credit_amount };
                    }));
                    var missing = lines.some(function(line) {
                        return !line.account || !(parseFloat(line.amount) > 0);
                    });
                    if (missing) errors.lines = 'Every line needs an account and an amount above zero.';
                    // else if (this.voucher_type === 'payment' && this.sectionDr.length > 1) errors.lines = 'A payment voucher takes one debit account.';
                    // else if (this.voucher_type === 'receipt' && this.sectionCr.length > 1) errors.lines = 'A receipt voucher takes one credit account.';
                    else if (!this.isBalanced) errors.lines = 'Debit and credit totals must be equal.';
                    this.formErrors = errors;
                    return !Object.keys(errors).length;
                },
                cleanLines: function(section, amountField) {
                    return section.map(function(row) {
                        var line = { account_id: row.account_id, remarks: row.remarks || '' };
                        line[amountField] = row[amountField];
                        return line;
                    });
                },
                saveVoucher: function() {
                    if (!this.validate()) return;

                    var formData = new FormData();
                    formData.append('voucher_date', this.voucher_date);
                    formData.append('voucher_type', this.voucher_type);
                    formData.append('description', this.description.trim());
                    formData.append('sectionDr', JSON.stringify(this.cleanLines(this.sectionDr, 'debit_amount')));
                    formData.append('sectionCr', JSON.stringify(this.cleanLines(this.sectionCr, 'credit_amount')));
                    formData.append('id', this.id);

                    var isEdit = !!this.id;
                    if (isEdit) formData.append('_method', 'put');

                    this.saving = true;
                    var self = this;
                    axios.post(isEdit ? '/api/vouchers/update' : '/api/vouchers/store', formData)
                        .then(function(response) {
                            if (response.data.code == 0) {
                                self.toast('success', response.data.message || 'Voucher saved');
                                $('#voucherModal').modal('hide');
                                self.loadVouchers(isEdit ? self.pagination.current_page : 1);
                            } else {
                                var msg = response.data.message || 'Could not save the voucher';
                                self.formErrors = Object.assign({}, self.formErrors, { lines: msg });
                                self.toast('error', msg);
                            }
                        })
                        .catch(function(error) {
                            var errs = (error.response && error.response.data && error.response.data.errors) || {};
                            var mapped = {};
                            Object.keys(errs).forEach(function(key) {
                                mapped[key] = Array.isArray(errs[key]) ? errs[key][0] : errs[key];
                            });
                            var msg = self.errorMessage(error, 'Could not save the voucher');
                            if (!Object.keys(mapped).length && msg) {
                                mapped.lines = msg;
                            }
                            self.formErrors = mapped;
                            self.toast('error', msg);
                        })
                        .then(function() {
                            self.saving = false;
                        });
                },

                viewVoucher: function(voucher) {
                    this.selectedVoucher = voucher;
                    this.$nextTick(function() {
                        $('#viewModal').modal('show');
                    });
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
                this.resetForm();
                this.getLoggedUserInfo();
                this.loadAccounts();
                this.loadVouchers();
            }
        });
    </script>
@endsection
