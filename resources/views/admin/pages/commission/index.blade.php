@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxcm,
        .oxcmm {
            --oxcm-brand: #c2185b;
            --oxcm-brand-2: #ff4f8b;
            --oxcm-water: #1f8de8;
            --oxcm-ink: #14233a;
            --oxcm-muted: #7a8aa0;
            --oxcm-border: #e8eef5;
        }

        .oxcm-anim { animation: oxcmUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxcmUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxcm .page-header .oxcm-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxcm-muted);
        }

        .oxcm-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxcm-btn {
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

        .oxcm-btn i { font-size: 16px; }
        .oxcm-btn:hover { transform: translateY(-1px); }

        .oxcm-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxcm-brand), var(--oxcm-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxcm-btn-primary:hover { color: #fff; }

        .oxcm-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxcm-border);
        }

        .oxcm-btn-light:hover { color: var(--oxcm-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxcm-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxcm-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxcm-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxcm-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxcm-stat-ico {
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

        .oxcm-stat-txt { min-width: 0; }

        .oxcm-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxcm-muted);
        }

        .oxcm-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxcm-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxcm-stat-txt small { display: block; font-size: 11.5px; color: var(--oxcm-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxcm-panel {
            background: #fff;
            border: 1px solid var(--oxcm-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxcm-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxcm-border); }

        .oxcm-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxcm-toolbar-row + .oxcm-toolbar-row { margin-top: 10px; }

        .oxcm-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxcm-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxcm-search input,
        .oxcm-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxcm-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxcm-ink);
            outline: none;
        }

        .oxcm-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxcm-select { padding: 0 10px; min-width: 140px; }

        .oxcm-search input:focus,
        .oxcm-select:focus {
            background: #fff;
            border-color: var(--oxcm-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxcm-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxcm-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxcm-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxcm-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxcm-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxcm-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxcm-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxcm-brand));
        }

        .oxcm-chip.active .dot { background: #fff; }

        .oxcm-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxcm-muted);
        }

        .oxcm-period b { color: var(--oxcm-ink); }

        /* ---------- table ---------- */
        .oxcm-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxcm-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxcm-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxcm-muted);
            border-bottom: 1px solid var(--oxcm-border);
            white-space: nowrap;
        }

        .oxcm-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxcm-border);
            vertical-align: middle;
        }

        .oxcm-table tbody tr:hover { background: #f9fbfe; }
        .oxcm-table tbody tr:last-child td { border-bottom: 0; }
        .oxcm-table tbody tr.is-cancelled td { opacity: .6; }

        .oxcm-no {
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

        .oxcm-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxcm-mark {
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

        .oxcm-name { font-weight: 700; color: var(--oxcm-ink); line-height: 1.25; }
        .oxcm-meta { display: block; font-size: 12px; color: var(--oxcm-muted); }
        .oxcm-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxcm-when i { color: #8aa0ba; margin-right: 4px; }
        .oxcm-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxcm-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxcm-net { font-weight: 800; color: var(--oxcm-brand); font-size: 14px; white-space: nowrap; }

        .oxcm-pill {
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

        .oxcm-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxcm-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxcm-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxcm-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxcm-icon-btn:hover { color: #fff; background: var(--oxcm-water); border-color: var(--oxcm-water); }
        .oxcm-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxcm-pay-btn {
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

        .oxcm-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxcm-cards { display: none; padding: 10px; gap: 10px; }
        .oxcm-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxcm-border); }

        .oxcm-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxcm-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxcm-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxcm-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxcm-muted); }
        .oxcm-card-grid b { font-size: 13px; color: var(--oxcm-ink); }

        .oxcm-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxcm-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxcmShimmer 1.2s linear infinite;
        }

        @keyframes oxcmShimmer { to { background-position: -200% 0; } }

        .oxcm-empty { text-align: center; padding: 40px 16px; color: var(--oxcm-muted); }

        .oxcm-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxcm-brand);
            background: #fff0f5;
        }

        .oxcm-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxcm-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxcm-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxcm-border);
        }

        .oxcm-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxcm-muted);
            flex-wrap: wrap;
        }

        .oxcm-foot-info b { color: var(--oxcm-ink); }

        .oxcm-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxcm-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxcm-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxcm-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxcm-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxcm-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxcm-brand), var(--oxcm-brand-2));
        }

        /* ---------- modals ---------- */
        .oxcmm .modal-dialog { max-width: 720px; }
        .oxcmm.oxcmm-sm .modal-dialog { max-width: 520px; }

        .oxcmm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxcmm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxcmm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxcmm-head-ico {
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

        .oxcmm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxcmm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxcmm-close {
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

        .oxcmm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxcmm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxcmm-sec-title {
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

        .oxcmm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxcmm-field { margin-bottom: 12px; }

        .oxcmm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxcmm-field .req { color: #e11d48; }
        .oxcmm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxcmm-input { position: relative; }

        .oxcmm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxcmm .form-control,
        .oxcmm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxcmm .oxcmm-input .form-control,
        .oxcmm .oxcmm-input .form-select { padding-left: 36px; }

        .oxcmm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxcmm .form-control:focus,
        .oxcmm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxcmm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxcmm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxcmm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxcmm-total b { font-size: 16px; color: #14233a; }
        .oxcmm-total.is-minus b { color: #e11d48; }

        .oxcmm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxcmm-total.is-net small,
        .oxcmm-total.is-net b { color: #fff; }

        .oxcmm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxcmm-btn {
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

        .oxcmm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxcmm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxcmm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxcmm-btn-primary:disabled,
        .oxcmm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxcmm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxcmm-paycard .oxcm-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxcmm-paycard-amt { margin-left: auto; text-align: right; }
        .oxcmm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxcmm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxcmm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxcmm-mode {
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

        .oxcmm-mode input { display: none; }
        .oxcmm-mode i { font-size: 18px; color: #94a6bd; }

        .oxcmm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxcmm-mode.active i { color: #0f9d63; }

        .oxcmm-payhead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 6px;
        }

        .oxcmm-payhead label { margin-bottom: 0; }

        .oxcmm-add-pay {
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

        .oxcmm-add-pay:hover { background: #dff7ea; }

        .oxcmm-payrows {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .oxcmm-payrow {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 130px auto;
            gap: 8px;
            align-items: center;
        }

        .oxcmm-del-pay {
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

        .oxcmm-del-pay:hover { background: #ffe4ea; }

        .oxcmm-paybal {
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

        .oxcmm-paybal.ok { border-color: #bde7cf; background: #effbf5; color: #0b7a4c; }
        .oxcmm-paybal.bad { border-color: #f5c2cd; background: #fff5f7; color: #be123c; }

        /* view modal */
        .oxcmm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxcmm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxcmm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxcmm-info b { font-size: 13.5px; color: #14233a; }

        .oxcmm-lines { list-style: none; margin: 0; padding: 0; }

        .oxcmm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxcmm-lines li:last-child { border-bottom: 0; }
        .oxcmm-lines li b { color: #14233a; }
        .oxcmm-lines li.plus b { color: #0f9d63; }
        .oxcmm-lines li.minus b { color: #e11d48; }
        .oxcmm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxcmm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxcmm-lines li.net b { color: #fff; font-size: 16px; }

        .oxcmm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxcm-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxcm-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxcm-stat { padding: 10px; gap: 8px; }
            .oxcm-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxcm-stat-txt b { font-size: 15px; }
            .oxcm-table-wrap { display: none; }
            .oxcm-cards { display: grid; }
            .oxcm-actions { margin-top: 10px; justify-content: stretch; }
            .oxcm-actions .oxcm-btn { flex: 1; }
            .oxcm-select { flex: 1 1 120px; }
            .oxcm-period { margin-left: 0; width: 100%; }
            .oxcm-foot { justify-content: center; }
            .oxcmm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxcmm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxcmm-totals,
            .oxcmm-info { grid-template-columns: 1fr 1fr; }
            .oxcmm-totals .is-net { grid-column: 1 / -1; }
        }
        .oxcmm-amount {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxcmm-amount small { display: block; font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; opacity: .85; }
        .oxcmm-amount b { font-size: 22px; font-weight: 800; }
        .oxcmm-amount i { font-size: 30px; opacity: .55; }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxcm">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Commission</h4>
                            <p class="oxcm-sub">Record monthly commissions, pay them and see what is still due.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxcm-actions">
                                <button type="button" class="oxcm-btn oxcm-btn-primary" @click="openModal()">
                                    <i class="ti ti-plus"></i>Add commission
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxcm-stats">
                    <div class="oxcm-stat oxcm-anim" style="--c:#1f8de8">
                        <span class="oxcm-stat-ico"><i class="ti ti-percentage"></i></span>
                        <div class="oxcm-stat-txt">
                            <span>Commissions</span>
                            <b>@{{ Number(summary.total_count || 0).toLocaleString() }}</b>
                            <small>@{{ Number(summary.cancelled_count || 0) }} cancelled · @{{ listPeriod }}</small>
                        </div>
                    </div>
                    <div class="oxcm-stat oxcm-anim" style="--c:#f59e0b;animation-delay:60ms">
                        <span class="oxcm-stat-ico"><i class="ti ti-clock-hour-4"></i></span>
                        <div class="oxcm-stat-txt">
                            <span>To be paid</span>
                            <b>@{{ formatCurrency(summary.total_pending) }}</b>
                            <small>@{{ Number(summary.pending_count || 0) }} pending</small>
                        </div>
                    </div>
                    <div class="oxcm-stat oxcm-anim" style="--c:#0f9d63;animation-delay:120ms">
                        <span class="oxcm-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div class="oxcm-stat-txt">
                            <span>Paid</span>
                            <b>@{{ formatCurrency(summary.total_paid) }}</b>
                            <small>@{{ Number(summary.paid_count || 0) }} commissions</small>
                        </div>
                    </div>
                    <div class="oxcm-stat oxcm-anim" style="--c:#c2185b;animation-delay:180ms">
                        <span class="oxcm-stat-ico"><i class="ti ti-coins"></i></span>
                        <div class="oxcm-stat-txt">
                            <span>Total commission</span>
                            <b>@{{ formatCurrency(summary.total_commission) }}</b>
                            <small>Excludes cancelled</small>
                        </div>
                    </div>
                </div>

                <div class="oxcm-panel oxcm-anim" style="animation-delay:80ms">
                    <div class="oxcm-toolbar">
                        <div class="oxcm-toolbar-row">
                            <div class="oxcm-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search commission no or employee">
                            </div>
                            <select class="oxcm-select" v-model="filterMonth" @change="loadCommissions(1)">
                                <option value="">All months</option>
                                <option v-for="m in months" :key="m.value" :value="m.value">@{{ m.name }}</option>
                            </select>
                            <select class="oxcm-select" v-model="filterYear" @change="loadCommissions(1)">
                                <option v-for="y in years" :key="y" :value="y">@{{ y }}</option>
                            </select>
                            <button type="button" class="oxcm-btn oxcm-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                        <div class="oxcm-toolbar-row">
                            <div class="oxcm-chips">
                                <button type="button" v-for="chip in statusChips" :key="chip.value"
                                    class="oxcm-chip" :class="{ active: filterStatus === chip.value }"
                                    :style="{ '--c': chip.color }" @click="setStatus(chip.value)">
                                    <span class="dot"></span>@{{ chip.label }}
                                </button>
                            </div>
                            <span class="oxcm-period">Period: <b>@{{ listPeriod }}</b></span>
                        </div>
                    </div>

                    <div class="oxcm-table-wrap">
                        <table class="oxcm-table">
                            <thead>
                                <tr>
                                    <th>Commission</th>
                                    <th>Employee</th>
                                    <th>Period</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                    <th>Paid on</th>
                                    <th>Paid from</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 6" :key="'sk' + n">
                                        <td><div class="oxcm-skel" style="width:110px"></div></td>
                                        <td><div class="oxcm-skel" style="width:70%"></div></td>
                                        <td><div class="oxcm-skel" style="width:70px"></div></td>
                                        <td><div class="oxcm-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxcm-skel" style="width:60px"></div></td>
                                        <td><div class="oxcm-skel" style="width:70px"></div></td>
                                        <td><div class="oxcm-skel" style="width:70px"></div></td>
                                        <td><div class="oxcm-skel ms-auto" style="width:70px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!commissions.length">
                                    <td colspan="8">
                                        <div class="oxcm-empty">
                                            <div class="oxcm-empty-ico"><i class="ti ti-receipt-off"></i></div>
                                            <h6>No commissions found</h6>
                                            <p class="mb-0">Try another period or status, or add a commission.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="row in commissions" :key="row.id"
                                    :class="{ 'is-cancelled': row.status === 'cancelled' }">
                                    <td><span class="oxcm-no">@{{ row.commission_no }}</span></td>
                                    <td>
                                        <div class="oxcm-person">
                                            <span class="oxcm-mark" :style="{ '--c': avatarColor(staffName(row)) }">
                                                @{{ initials(staffName(row)) }}
                                            </span>
                                            <div>
                                                <div class="oxcm-name">@{{ staffName(row) }}</div>
                                                <span class="oxcm-meta" v-if="row.notes" :title="row.notes">@{{ shorten(row.notes, 32) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="oxcm-when"><i class="ti ti-calendar-month"></i>@{{ shortPeriod(row) }}</span></td>
                                    <td class="text-end"><span class="oxcm-net">@{{ formatCurrency(row.commission) }}</span></td>
                                    <td><span class="oxcm-pill" :style="{ '--c': statusMeta(row.status).color }">@{{ statusMeta(row.status).label }}</span></td>
                                    <td>
                                        <span class="oxcm-when" v-if="row.payment_date"><i class="ti ti-calendar"></i>@{{ formatDate(row.payment_date) }}</span>
                                        <span class="oxcm-meta" v-else>—</span>
                                    </td>
                                    <td>
                                        <span class="oxcm-when" v-if="row.payment_mode"><i class="ti ti-building-bank"></i>@{{ modeLabel(row.payment_mode) }}</span>
                                        <span class="oxcm-meta" v-else>—</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="oxcm-row-actions">
                                            <button type="button" v-if="canPay(row)" class="oxcm-pay-btn" @click="openPayModal(row)">
                                                <i class="ti ti-wallet"></i>Pay
                                            </button>
                                            <button type="button" class="oxcm-icon-btn" title="View" @click="viewCommission(row)">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            <button type="button" v-if="canCancel(row)" class="oxcm-icon-btn danger" title="Cancel commission"
                                                @click="cancelCommission(row)">
                                                <i class="ti ti-ban"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxcm-cards" v-if="!loading">
                        <div class="oxcm-empty" v-if="!commissions.length">
                            <div class="oxcm-empty-ico"><i class="ti ti-receipt-off"></i></div>
                            <h6>No commissions found</h6>
                        </div>
                        <div class="oxcm-card" v-else v-for="row in commissions" :key="'c' + row.id">
                            <div class="oxcm-card-top">
                                <div class="oxcm-person">
                                    <span class="oxcm-mark" :style="{ '--c': avatarColor(staffName(row)) }">
                                        @{{ initials(staffName(row)) }}
                                    </span>
                                    <div>
                                        <div class="oxcm-name">@{{ staffName(row) }}</div>
                                        <span class="oxcm-meta">@{{ row.commission_no }} · @{{ shortPeriod(row) }}</span>
                                    </div>
                                </div>
                                <span class="oxcm-net">@{{ formatCurrency(row.commission) }}</span>
                            </div>
                            <div class="oxcm-card-foot">
                                <span class="oxcm-pill" :style="{ '--c': statusMeta(row.status).color }">@{{ statusMeta(row.status).label }}</span>
                                <div class="oxcm-row-actions">
                                    <button type="button" v-if="canPay(row)" class="oxcm-pay-btn" @click="openPayModal(row)">
                                        <i class="ti ti-wallet"></i>Pay
                                    </button>
                                    <button type="button" class="oxcm-icon-btn" @click="viewCommission(row)"><i class="ti ti-eye"></i></button>
                                    <button type="button" v-if="canCancel(row)" class="oxcm-icon-btn danger" @click="cancelCommission(row)">
                                        <i class="ti ti-ban"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="oxcm-foot" v-if="pagination.total">
                        <div class="oxcm-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="loadCommissions(1)">
                                <option :value="10">10 / page</option>
                                <option :value="15">15 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                            </select>
                        </div>
                        <ul class="oxcm-pager">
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

        <!-- Add commission -->
        <div class="modal fade oxcmm oxcmm-sm" id="commissionModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxcmm-head">
                        <span class="oxcmm-head-ico"><i class="ti ti-percentage"></i></span>
                        <div>
                            <h5>Add commission</h5>
                            <p>Records the commission and posts it as payable to the employee.</p>
                        </div>
                        <button type="button" class="oxcmm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="saveCommission">
                        <div class="oxcmm-body">
                            <div class="oxcmm-sec">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="oxcmm-field">
                                            <label>Employee <span class="req">*</span></label>
                                            <div class="oxcmm-input">
                                                <i class="ti ti-user"></i>
                                                <select class="form-select" v-model="user_id" required>
                                                    <option value="">Select employee</option>
                                                    <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                                                        @{{ emp.name }}@{{ emp.email ? ' · ' + emp.email : '' }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxcmm-field">
                                            <label>Month <span class="req">*</span></label>
                                            <select class="form-select" v-model="month" required>
                                                <option v-for="m in months" :key="m.value" :value="m.value">@{{ m.name }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="oxcmm-field">
                                            <label>Year <span class="req">*</span></label>
                                            <select class="form-select" v-model="year" required>
                                                <option v-for="y in years" :key="y" :value="y">@{{ y }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="oxcmm-field">
                                            <label>Commission amount <span class="req">*</span></label>
                                            <div class="oxcmm-input">
                                                <i class="ti ti-cash"></i>
                                                <input type="number" step="0.01" min="0.01" class="form-control" v-model="total_commission" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="oxcmm-field">
                                            <label>Notes</label>
                                            <textarea class="form-control" v-model="notes" rows="2" placeholder="Optional note"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxcmm-foot">
                            <button type="button" class="oxcmm-btn oxcmm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxcmm-btn oxcmm-btn-primary" :disabled="saving">
                                <i class="ti ti-check"></i>@{{ saving ? 'Saving…' : 'Save commission' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Pay -->
        <div class="modal fade oxcmm oxcmm-sm" id="payModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxcmm-head is-pay">
                        <span class="oxcmm-head-ico"><i class="ti ti-wallet"></i></span>
                        <div>
                            <h5>Pay commission</h5>
                            <p>Settles the commission payable from the chosen account.</p>
                        </div>
                        <button type="button" class="oxcmm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="processPayment">
                        <div class="oxcmm-body">
                            <div class="oxcmm-paycard" v-if="payTarget">
                                <span class="oxcm-mark" :style="{ '--c': avatarColor(staffName(payTarget)) }">
                                    @{{ initials(staffName(payTarget)) }}
                                </span>
                                <div>
                                    <div class="oxcm-name">@{{ staffName(payTarget) }}</div>
                                    <span class="oxcm-meta">@{{ payTarget.commission_no }} · @{{ getMonthName(payTarget.month) }} @{{ payTarget.year }}</span>
                                </div>
                                <div class="oxcmm-paycard-amt">
                                    <small>Commission</small>
                                    <b>@{{ formatCurrency(payTarget.commission) }}</b>
                                </div>
                            </div>
                            <div class="oxcmm-sec">
                                <div class="oxcmm-field">
                                    <label>Payment date <span class="req">*</span></label>
                                    <div class="oxcmm-input">
                                        <i class="ti ti-calendar"></i>
                                        <input type="date" class="form-control" v-model="payment_date" required>
                                    </div>
                                </div>
                                <div class="oxcmm-field">
                                    <div class="oxcmm-payhead">
                                        <label>Paid from <span class="req">*</span></label>
                                        <button type="button" class="oxcmm-add-pay"
                                            v-if="payments.length < paymentModes.length" @click="addPaymentRow">
                                            <i class="ti ti-plus"></i>Add mode
                                        </button>
                                    </div>
                                    <div class="oxcmm-payrows">
                                        <div class="oxcmm-payrow" v-for="(row, idx) in payments" :key="'cmpm' + idx">
                                            <select class="form-select" v-model="row.payment_mode" required>
                                                <option v-for="mode in paymentModes" :key="mode.value" :value="mode.value"
                                                    :disabled="isModeUsedElsewhere(mode.value, idx)">
                                                    @{{ mode.label }}
                                                </option>
                                            </select>
                                            <input type="number" step="0.01" min="0" class="form-control text-end"
                                                v-model="row.amount" placeholder="0.00" required>
                                            <button type="button" class="oxcmm-del-pay" v-if="payments.length > 1"
                                                @click="removePaymentRow(idx)" title="Remove">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="oxcmm-paybal" :class="isPaymentBalanced ? 'ok' : 'bad'">
                                        <span>Total: @{{ formatCurrency(paymentTotal) }}</span>
                                        <span v-if="isPaymentBalanced">Matches commission</span>
                                        <span v-else-if="paymentTotal < payTargetNet">Remaining: @{{ formatCurrency(payTargetNet - paymentTotal) }}</span>
                                        <span v-else>Excess: @{{ formatCurrency(paymentTotal - payTargetNet) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxcmm-foot">
                            <button type="button" class="oxcmm-btn oxcmm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxcmm-btn oxcmm-btn-success" :disabled="paying">
                                <i class="ti ti-wallet"></i>@{{ paying ? 'Paying…' : 'Pay now' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- View -->
        <div class="modal fade oxcmm oxcmm-sm" id="viewModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selected">
                    <div class="oxcmm-head">
                        <span class="oxcmm-head-ico"><i class="ti ti-receipt-2"></i></span>
                        <div>
                            <h5>@{{ staffName(selected) }}</h5>
                            <p>@{{ selected.commission_no }} · @{{ getMonthName(selected.month) }} @{{ selected.year }}</p>
                        </div>
                        <button type="button" class="oxcmm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxcmm-body">
                        <div class="oxcmm-amount">
                            <div>
                                <small>Commission</small>
                                <b>@{{ formatCurrency(selected.commission) }}</b>
                            </div>
                            <i class="ti ti-coins"></i>
                        </div>
                        <div class="oxcmm-info">
                            <div>
                                <small>Status</small>
                                <span class="oxcm-pill" :style="{ '--c': statusMeta(selected.status).color }">@{{ statusMeta(selected.status).label }}</span>
                            </div>
                            <div><small>Paid on</small><b>@{{ selected.payment_date ? formatDate(selected.payment_date) : '—' }}</b></div>
                            <div><small>Paid from</small><b>@{{ modeLabel(selected.payment_mode) }}</b></div>
                        </div>
                        <div class="oxcmm-sec" v-if="selected.journal_entry_id || selected.notes">
                            <div class="oxcmm-sec-title"><i class="ti ti-notes"></i>More</div>
                            <p class="oxcmm-note" v-if="selected.journal_entry_id">
                                Journal entry: <span class="oxcm-no">JE-@{{ selected.journal_entry_id }}</span>
                            </p>
                            <p class="oxcmm-note" v-if="selected.notes">@{{ selected.notes }}</p>
                        </div>
                    </div>
                    <div class="oxcmm-foot">
                        <button type="button" class="oxcmm-btn oxcmm-btn-light" data-bs-dismiss="modal">Close</button>
                        <button type="button" v-if="canPay(selected)" class="oxcmm-btn oxcmm-btn-success" @click="payFromView">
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
                commissions: [],
                employees: [],
                loading: true,
                saving: false,
                paying: false,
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

                // add form
                user_id: '',
                month: new Date().getMonth() + 1,
                year: new Date().getFullYear(),
                total_commission: '',
                notes: '',

                // pay form
                payTarget: null,
                payment_date: '',
                payment_mode: @json(config('constants.CASH')),
                payments: [],

                selected: null
            },

            computed: {
                hasFilters: function() {
                    return this.search !== '' || this.filterMonth !== '' || this.filterStatus !== '' ||
                        this.filterYear != new Date().getFullYear();
                },
                payTargetNet: function() {
                    return this.payTarget ? (Number(this.payTarget.commission) || 0) : 0;
                },
                paymentTotal: function() {
                    return (this.payments || []).reduce(function(sum, row) {
                        return sum + (Number(row.amount) || 0);
                    }, 0);
                },
                isPaymentBalanced: function() {
                    return Math.abs(this.paymentTotal - this.payTargetNet) <= 0.01;
                },
                listPeriod: function() {
                    return this.filterMonth ? this.getMonthName(this.filterMonth).substring(0, 3) + ' ' + this.filterYear :
                        'All of ' + this.filterYear;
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
                shorten: function(text, max) {
                    text = String(text || '');
                    return text.length > max ? text.substring(0, max - 1) + '…' : text;
                },
                getMonthName: function(month) {
                    var found = this.months.find(function(m) {
                        return m.value == month;
                    });
                    return found ? found.name : '';
                },
                shortPeriod: function(row) {
                    return this.getMonthName(row.month).substring(0, 3) + ' ' + row.year;
                },
                staffName: function(row) {
                    if (!row) return '';
                    if (row.staff_name && row.staff_name !== 'N/A') return row.staff_name;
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
                canPay: function(row) {
                    return row && (row.status === 'draft' || row.status === 'approved');
                },
                canCancel: function(row) {
                    return row && (row.status === 'draft' || row.status === 'approved');
                },

                loadEmployees: function() {
                    var self = this;
                    axios.get('/api/employees/mainlist', {
                        params: { platform: 'payroll' }
                    }).then(function(response) {
                        self.employees = (response.data.data && response.data.data.employees) || [];
                    }).catch(function() {});
                },
                loadCommissions: function(page) {
                    if (typeof page === 'number') this.pagination.current_page = page;
                    this.loading = true;
                    var self = this;
                    axios.get('/api/commission/list', {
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
                        self.commissions = payload.payrolls || [];
                        self.summary = payload.summary || {};
                        if (payload.pagination) self.pagination = payload.pagination;
                        self.loading = false;
                    }).catch(function(error) {
                        self.commissions = [];
                        self.loading = false;
                        self.toast('error', self.errorMessage(error, 'Could not load commissions'));
                    });
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.loadCommissions(1);
                    }, 350);
                },
                setStatus: function(status) {
                    this.filterStatus = status;
                    this.loadCommissions(1);
                },
                changePage: function(page) {
                    this.loadCommissions(page);
                },
                resetFilters: function() {
                    this.search = '';
                    this.filterMonth = '';
                    this.filterYear = new Date().getFullYear();
                    this.filterStatus = '';
                    this.loadCommissions(1);
                },

                openModal: function() {
                    this.user_id = '';
                    this.month = new Date().getMonth() + 1;
                    this.year = new Date().getFullYear();
                    this.total_commission = '';
                    this.notes = '';
                    this.saving = false;
                    $('#commissionModal').modal('show');
                },
                saveCommission: async function() {
                    if (!this.user_id || !this.month || !this.year) {
                        this.toast('error', 'Choose an employee, month and year.');
                        return;
                    }
                    if (!(Number(this.total_commission) > 0)) {
                        this.toast('error', 'Commission must be greater than zero.');
                        return;
                    }
                    this.saving = true;
                    try {
                        var response = await axios.post('/api/commission/store', {
                            user_id: this.user_id,
                            month: this.month,
                            year: this.year,
                            total_commission: this.total_commission,
                            notes: this.notes
                        });
                        if (this.isOk(response)) {
                            $('#commissionModal').modal('hide');
                            this.toast('success', 'Commission created successfully');
                            this.loadCommissions(1);
                        } else {
                            this.toast('error', response.data.message || 'Could not create commission');
                        }
                    } catch (error) {
                        this.toast('error', this.errorMessage(error, 'Could not create commission'));
                    } finally {
                        this.saving = false;
                    }
                },

                openPayModal: function(row) {
                    this.payTarget = row;
                    this.payment_date = this.today();
                    this.payment_mode = this.paymentModes[0].value;
                    this.payments = [{
                        payment_mode: this.paymentModes[0].value,
                        amount: Number(row.commission || 0).toFixed(2)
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
                    var row = this.selected;
                    var self = this;
                    $('#viewModal').modal('hide');
                    setTimeout(function() {
                        self.openPayModal(row);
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
                    if (!this.isPaymentBalanced) {
                        this.toast('error', 'Total payment amount must match the commission (' + this.formatCurrency(this.payTargetNet) + ').');
                        return;
                    }

                    this.paying = true;
                    try {
                        var response = await axios.post('/api/commission/' + this.payTarget.id + '/pay', {
                            payroll_id: this.payTarget.id,
                            employee_id: this.payTarget.employee_id,
                            month: this.payTarget.month,
                            year: this.payTarget.year,
                            commission: this.payTarget.commission,
                            payment_date: this.payment_date,
                            payments: validPayments
                        });
                        if (this.isOk(response)) {
                            $('#payModal').modal('hide');
                            this.toast('success', response.data.message || 'Commission paid successfully');
                            this.loadCommissions();
                        } else {
                            this.toast('error', response.data.message || 'Could not pay commission');
                        }
                    } catch (error) {
                        this.toast('error', this.errorMessage(error, 'Could not pay commission'));
                    } finally {
                        this.paying = false;
                    }
                },

                viewCommission: function(row) {
                    this.selected = row;
                    this.$nextTick(function() {
                        $('#viewModal').modal('show');
                    });
                },
                confirmCancel: function(row) {
                    var text = 'Cancel ' + row.commission_no + ' for ' + this.staffName(row) + '?';
                    if (window.Swal && Swal.fire) {
                        return Swal.fire({
                            title: 'Cancel commission?',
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
                cancelCommission: async function(row) {
                    var ok = await this.confirmCancel(row);
                    if (!ok) return;
                    try {
                        var response = await axios.post('/api/commission/' + row.id + '/cancel');
                        if (this.isOk(response)) {
                            this.toast('success', response.data.message || 'Commission cancelled');
                            this.loadCommissions();
                        } else {
                            this.toast('error', response.data.message || 'Could not cancel commission');
                        }
                    } catch (error) {
                        this.toast('error', this.errorMessage(error, 'Could not cancel commission'));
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
                this.loadCommissions();
                this.getLoggedUserInfo();
            }
        });
    </script>
@endsection
