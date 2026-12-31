@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxpu,
        .oxpum {
            --oxpu-brand: #c2185b;
            --oxpu-brand-2: #ff4f8b;
            --oxpu-water: #1f8de8;
            --oxpu-ink: #14233a;
            --oxpu-muted: #7a8aa0;
            --oxpu-border: #e8eef5;
        }

        .oxpu-anim { animation: oxpuUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxpuUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxpu .page-header .oxpu-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxpu-muted);
        }

        .oxpu-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxpu-btn {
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

        .oxpu-btn i { font-size: 16px; }
        .oxpu-btn:hover { transform: translateY(-1px); }

        .oxpu-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxpu-brand), var(--oxpu-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxpu-btn-primary:hover { color: #fff; }

        .oxpu-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxpu-border);
        }

        .oxpu-btn-light:hover { color: var(--oxpu-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxpu-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxpu-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxpu-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxpu-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxpu-stat-ico {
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

        .oxpu-stat-txt { min-width: 0; }

        .oxpu-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxpu-muted);
        }

        .oxpu-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxpu-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxpu-stat-txt small { display: block; font-size: 11.5px; color: var(--oxpu-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxpu-panel {
            background: #fff;
            border: 1px solid var(--oxpu-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxpu-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxpu-border); }

        .oxpu-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxpu-toolbar-row + .oxpu-toolbar-row { margin-top: 10px; }

        .oxpu-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxpu-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxpu-search input,
        .oxpu-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxpu-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxpu-ink);
            outline: none;
        }

        .oxpu-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxpu-select { padding: 0 10px; min-width: 140px; }

        .oxpu-search input:focus,
        .oxpu-select:focus {
            background: #fff;
            border-color: var(--oxpu-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxpu-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxpu-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxpu-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxpu-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxpu-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxpu-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxpu-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxpu-brand));
        }

        .oxpu-chip.active .dot { background: #fff; }

        .oxpu-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxpu-muted);
        }

        .oxpu-period b { color: var(--oxpu-ink); }

        /* ---------- table ---------- */
        .oxpu-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxpu-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxpu-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxpu-muted);
            border-bottom: 1px solid var(--oxpu-border);
            white-space: nowrap;
        }

        .oxpu-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxpu-border);
            vertical-align: middle;
        }

        .oxpu-table tbody tr:hover { background: #f9fbfe; }
        .oxpu-table tbody tr:last-child td { border-bottom: 0; }
        .oxpu-table tbody tr.is-cancelled td { opacity: .6; }

        .oxpu-no {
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

        .oxpu-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxpu-mark {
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

        .oxpu-name { font-weight: 700; color: var(--oxpu-ink); line-height: 1.25; }
        .oxpu-meta { display: block; font-size: 12px; color: var(--oxpu-muted); }
        .oxpu-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxpu-when i { color: #8aa0ba; margin-right: 4px; }
        .oxpu-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxpu-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxpu-net { font-weight: 800; color: var(--oxpu-brand); font-size: 14px; white-space: nowrap; }

        .oxpu-pill {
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

        .oxpu-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxpu-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxpu-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxpu-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxpu-icon-btn:hover { color: #fff; background: var(--oxpu-water); border-color: var(--oxpu-water); }
        .oxpu-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxpu-pay-btn {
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

        .oxpu-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxpu-cards { display: none; padding: 10px; gap: 10px; }
        .oxpu-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxpu-border); }

        .oxpu-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxpu-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxpu-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxpu-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxpu-muted); }
        .oxpu-card-grid b { font-size: 13px; color: var(--oxpu-ink); }

        .oxpu-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxpu-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxpuShimmer 1.2s linear infinite;
        }

        @keyframes oxpuShimmer { to { background-position: -200% 0; } }

        .oxpu-empty { text-align: center; padding: 40px 16px; color: var(--oxpu-muted); }

        .oxpu-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxpu-brand);
            background: #fff0f5;
        }

        .oxpu-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxpu-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxpu-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxpu-border);
        }

        .oxpu-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxpu-muted);
            flex-wrap: wrap;
        }

        .oxpu-foot-info b { color: var(--oxpu-ink); }

        .oxpu-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxpu-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxpu-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxpu-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxpu-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxpu-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxpu-brand), var(--oxpu-brand-2));
        }

        /* ---------- modals ---------- */
        .oxpum .modal-dialog { max-width: 720px; }
        .oxpum.oxpum-sm .modal-dialog { max-width: 520px; }

        .oxpum .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxpum-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxpum-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxpum-head-ico {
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

        .oxpum-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxpum-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxpum-close {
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

        .oxpum-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxpum-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxpum-sec-title {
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

        .oxpum-sec-title i { font-size: 15px; color: #c2185b; }

        .oxpum-field { margin-bottom: 12px; }

        .oxpum-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxpum-field .req { color: #e11d48; }
        .oxpum-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxpum-input { position: relative; }

        .oxpum-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxpum .form-control,
        .oxpum .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxpum .oxpum-input .form-control,
        .oxpum .oxpum-input .form-select { padding-left: 36px; }

        .oxpum textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxpum .form-control:focus,
        .oxpum .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxpum-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxpum-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxpum-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxpum-total b { font-size: 16px; color: #14233a; }
        .oxpum-total.is-minus b { color: #e11d48; }

        .oxpum-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxpum-total.is-net small,
        .oxpum-total.is-net b { color: #fff; }

        .oxpum-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxpum-btn {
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

        .oxpum-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxpum-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxpum-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxpum-btn-primary:disabled,
        .oxpum-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxpum-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxpum-paycard .oxpu-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxpum-paycard-amt { margin-left: auto; text-align: right; }
        .oxpum-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxpum-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxpum-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxpum-mode {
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

        .oxpum-mode input { display: none; }
        .oxpum-mode i { font-size: 18px; color: #94a6bd; }

        .oxpum-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxpum-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxpum-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxpum-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxpum-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxpum-info b { font-size: 13.5px; color: #14233a; }

        .oxpum-lines { list-style: none; margin: 0; padding: 0; }

        .oxpum-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxpum-lines li:last-child { border-bottom: 0; }
        .oxpum-lines li b { color: #14233a; }
        .oxpum-lines li.plus b { color: #0f9d63; }
        .oxpum-lines li.minus b { color: #e11d48; }
        .oxpum-lines li.sub { font-weight: 700; color: #14233a; }

        .oxpum-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxpum-lines li.net b { color: #fff; font-size: 16px; }

        .oxpum-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxpu-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxpu-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxpu-stat { padding: 10px; gap: 8px; }
            .oxpu-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxpu-stat-txt b { font-size: 15px; }
            .oxpu-table-wrap { display: none; }
            .oxpu-cards { display: grid; }
            .oxpu-actions { margin-top: 10px; justify-content: stretch; }
            .oxpu-actions .oxpu-btn { flex: 1; }
            .oxpu-select { flex: 1 1 120px; }
            .oxpu-period { margin-left: 0; width: 100%; }
            .oxpu-foot { justify-content: center; }
            .oxpum .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxpum .modal-content { border-radius: 0; min-height: 100vh; }
            .oxpum-totals,
            .oxpum-info { grid-template-columns: 1fr 1fr; }
            .oxpum-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- purchase report extras ---------- */
        .oxpu-select { max-width: 230px; }
        .oxpu-select-sm { min-width: 140px; }

        .oxpu-range {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            margin: 0;
            padding: 0 10px;
            border-radius: 12px;
            border: 1.5px solid var(--oxpu-border);
            background: #f8fafd;
        }

        .oxpu-range span { font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #8aa0ba; }
        .oxpu-range input { width: 128px; border: 0; background: transparent; font-size: 13px; color: var(--oxpu-ink); outline: none; }
        .oxpu-range:focus-within { background: #fff; border-color: var(--oxpu-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }

        .oxpu-quick {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxpu-border);
        }

        .oxpu-quick button {
            height: 30px;
            padding: 0 11px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxpu-quick button.active { background: #fff; color: var(--oxpu-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }
        .oxpu-note { font-size: 12px; color: #9a5b00; background: #fff7e6; border: 1px solid #fde3ad; padding: 4px 10px; border-radius: 999px; }

        /* paid-by breakdown */
        .oxpu-modes-card { padding: 12px 14px; margin-bottom: 14px; }
        .oxpu-modes-head { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 8px; }
        .oxpu-modes-head b { font-size: 13px; color: var(--oxpu-ink); }
        .oxpu-modes-head span { font-size: 13px; font-weight: 800; color: #0f9d63; }

        .oxpu-stack {
            display: flex;
            height: 10px;
            border-radius: 99px;
            overflow: hidden;
            background: #eef2f7;
        }

        .oxpu-stack span { display: block; height: 100%; min-width: 3px; }
        .oxpu-stack span + span { box-shadow: -2px 0 0 #fff; }

        .oxpu-legend { display: flex; flex-wrap: wrap; gap: 6px 16px; margin-top: 9px; font-size: 12.5px; color: #4a5d78; }
        .oxpu-legend span { display: inline-flex; align-items: center; gap: 6px; }
        .oxpu-legend span.muted { opacity: .45; }
        .oxpu-legend i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }
        .oxpu-legend b { color: var(--oxpu-ink); }
        .oxpu-legend small { font-size: 11px; font-weight: 700; color: var(--oxpu-muted); }

        /* table cells */
        .oxpu-no {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            background: #fff0f5;
            color: var(--oxpu-brand);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        a.oxpu-no:hover { color: #fff; background: var(--oxpu-brand); }

        .oxpu-tag {
            display: inline-block;
            margin-left: 4px;
            padding: 1px 6px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #0891b2;
            background: #e6f6fa;
        }

        .oxpu-paychips { display: flex; flex-wrap: wrap; gap: 4px; max-width: 260px; }

        .oxpu-paychip {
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

        .oxpu-paychip b { font-weight: 800; }
        .oxpu-amount { font-weight: 800; color: var(--oxpu-ink); white-space: nowrap; }
        .oxpu-paid { font-weight: 700; color: #0f9d63; white-space: nowrap; }
        .oxpu-refund { font-weight: 700; color: #0891b2; white-space: nowrap; }
        .oxpu-wait { display: inline-flex; align-items: center; gap: 4px; margin-top: 3px; padding: 2px 7px; border-radius: 999px; font-size: 10.5px; font-weight: 700; color: #e11d48; background: #ffe9ee; white-space: nowrap; }

        .oxpu-due { min-width: 140px; }
        .oxpu-due-top { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; font-size: 12px; }
        .oxpu-due-top b { color: #e11d48; font-size: 13px; white-space: nowrap; }
        .oxpu-due-top span { color: var(--oxpu-muted); font-weight: 600; white-space: nowrap; }
        .oxpu-bar { height: 6px; margin-top: 4px; border-radius: 99px; background: #fde4ee; overflow: hidden; }
        .oxpu-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #0f9d63, #34c98a); }

        .oxpu-settled {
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

        .oxpu-table tfoot td {
            padding: 10px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--oxpu-ink);
            background: #f8fafd;
            border-top: 1px solid var(--oxpu-border);
        }

        .oxpu-none { text-align: center; color: var(--oxpu-muted); padding: 20px 10px !important; }
        .oxpu-card { cursor: pointer; }

        /* detail modal */
        .oxpum .modal-dialog { max-width: 720px; }

        .oxpum-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxpum-kpis > div {
            padding: 9px 11px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
            border-top: 3px solid var(--c);
        }

        .oxpum-kpis small { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #7a8aa0; }
        .oxpum-kpis b { font-size: 15px; color: var(--c); white-space: nowrap; }

        .oxpum-tabs {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            margin-bottom: 8px;
            border-radius: 12px;
            background: #e8eef5;
        }

        .oxpum-tabs button {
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

        .oxpum-tabs button em { font-style: normal; font-size: 11px; padding: 0 6px; border-radius: 999px; background: rgba(255, 255, 255, .7); }
        .oxpum-tabs button.active { background: #fff; color: #c2185b; box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }
        .oxpum-sec { max-height: 50vh; overflow-y: auto; }
        .oxpum-sec .oxpu-table { width: 100%; }
        .oxpum-sec .oxpu-table th,
        .oxpum-sec .oxpu-table td { padding-left: 12px; padding-right: 12px; }
        .oxpum-btn { text-decoration: none; }

        @media (max-width: 767.98px) {
            .oxpu-select { max-width: none; flex: 1 1 140px; }
            .oxpu-range { flex: 1 1 140px; }
            .oxpu-range input { flex: 1; width: auto; }
            .oxpum-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxpu">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Purchase Report</h4>
                            <p class="oxpu-sub">What was bought, from whom, how it was paid and what is still owed.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxpu-actions">
                                <button type="button" class="oxpu-btn oxpu-btn-light" @click="exportToPDF()">
                                    <i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF
                                </button>
                                <button type="button" class="oxpu-btn oxpu-btn-light" @click="exportToExcel()">
                                    <i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxpu-stats">
                    <div class="oxpu-stat oxpu-anim" style="--c:#c2185b">
                        <span class="oxpu-stat-ico"><i class="ti ti-shopping-bag"></i></span>
                        <div class="oxpu-stat-txt">
                            <span>Purchases</span>
                            <b>@{{ money(totals.total_amount) }}</b>
                            <small>@{{ Number(totals.total_purchases || 0).toLocaleString() }} bills · @{{ qty(totals.total_quantity) }} units</small>
                        </div>
                    </div>
                    <div class="oxpu-stat oxpu-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxpu-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div class="oxpu-stat-txt">
                            <span>Paid</span>
                            <b>@{{ money(paidByModes) }}</b>
                            <small>@{{ percent(paidByModes, totals.total_amount) }}% of purchases</small>
                        </div>
                    </div>
                    <div class="oxpu-stat oxpu-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxpu-stat-ico"><i class="ti ti-clock-dollar"></i></span>
                        <div class="oxpu-stat-txt">
                            <span>Balance due</span>
                            <b>@{{ money(totals.credit) }}</b>
                            <small>still owed to suppliers</small>
                        </div>
                    </div>
                    <div class="oxpu-stat oxpu-anim" style="--c:#0891b2;animation-delay:180ms">
                        <span class="oxpu-stat-ico"><i class="ti ti-receipt-refund"></i></span>
                        <div class="oxpu-stat-txt">
                            <span>Refunds</span>
                            <b>@{{ money(Number(totals.totalRefundAmount || 0) + Number(totals.totalRefundFromOrderBalance || 0)) }}</b>
                            <small>@{{ money(totals.totalRefundFromOrderBalance) }} from order balance</small>
                        </div>
                    </div>
                </div>

                <div class="oxpu-panel oxpu-modes-card oxpu-anim" style="animation-delay:60ms" v-if="paidByModes > 0">
                    <div class="oxpu-modes-head">
                        <b>Paid by</b>
                        <span>@{{ money(paidByModes) }}</span>
                    </div>
                    <div class="oxpu-stack">
                        <span v-for="m in usedModes" :key="m.key"
                            :style="{ width: percent(m.amount, paidByModes) + '%', background: m.color }" :title="m.label + ': ' + money(m.amount)"></span>
                    </div>
                    <div class="oxpu-legend">
                        <span v-for="m in modeBreakdown" :key="'l' + m.key" :class="{ muted: !m.amount }">
                            <i :style="{ background: m.color }"></i>@{{ m.label }} <b>@{{ money(m.amount) }}</b>
                            <small v-if="m.amount">@{{ percent(m.amount, paidByModes) }}%</small>
                        </span>
                    </div>
                </div>

                <div class="oxpu-panel oxpu-anim" style="animation-delay:80ms">
                    <div class="oxpu-toolbar">
                        <div class="oxpu-toolbar-row">
                            <div class="oxpu-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="filter_purchase_no" @input="onSearchInput" placeholder="Search purchase no">
                            </div>
                            <select class="oxpu-select" v-model="filter_supplier_id" @change="getPurchaseList(1)">
                                <option value="">All suppliers</option>
                                <option v-for="item in supplierList" :key="item.id" :value="item.id">@{{ item.supplier_name }}</option>
                            </select>
                            <select class="oxpu-select" v-model="filter_product_id" @change="getPurchaseList(1)">
                                <option value="">All products</option>
                                <option v-for="item in productList" :key="item.id" :value="item.id">@{{ item.product_name }}</option>
                            </select>
                            <select class="oxpu-select oxpu-select-sm" v-model="filter_payment_mode" @change="getPurchaseList(1)">
                                <option value="">Any payment</option>
                                <option v-for="m in paymentModes" :key="m.value" :value="m.value">@{{ m.label }}</option>
                            </select>
                        </div>
                        <div class="oxpu-toolbar-row">
                            <div class="oxpu-chips">
                                <button type="button" v-for="chip in paidStatusChips" :key="chip.value || 'paid_all'"
                                    class="oxpu-chip" :class="{ active: filter_paid_status === chip.value }"
                                    :style="{ '--c': chip.color }" @click="setPaidStatus(chip.value)">
                                    <span class="dot"></span>@{{ chip.label }}
                                </button>
                            </div>
                        </div>
                        <div class="oxpu-toolbar-row">
                            <label class="oxpu-range">
                                <span>From</span>
                                <input type="date" v-model="filter_start_date" :max="filter_end_date || null" @change="onDateEdited">
                            </label>
                            <label class="oxpu-range">
                                <span>To</span>
                                <input type="date" v-model="filter_end_date" :min="filter_start_date || null" @change="onDateEdited">
                            </label>
                            <div class="oxpu-quick">
                                <button type="button" :class="{ active: quickRange === 'month' }" @click="setQuickRange('month')">This month</button>
                                <button type="button" :class="{ active: quickRange === 'last' }" @click="setQuickRange('last')">Last month</button>
                                <button type="button" :class="{ active: quickRange === 'year' }" @click="setQuickRange('year')">This year</button>
                            </div>
                            <button type="button" class="oxpu-btn oxpu-btn-light" @click="resetFilter" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                            <span class="oxpu-note" v-if="filter_payment_mode">Payment columns show only <b>@{{ modeLabel(filter_payment_mode) }}</b> payments.</span>
                        </div>
                    </div>

                    <div class="oxpu-table-wrap">
                        <table class="oxpu-table">
                            <thead>
                                <tr>
                                    <th>Purchase</th>
                                    <th>Supplier</th>
                                    <th>Paid by</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">Paid</th>
                                    <th style="min-width:150px">Balance</th>
                                    <th class="text-end">Refund</th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxpu-skel" style="width:80px"></div></td>
                                        <td><div class="oxpu-skel" style="width:70%"></div></td>
                                        <td><div class="oxpu-skel" style="width:90px"></div></td>
                                        <td><div class="oxpu-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxpu-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxpu-skel" style="width:120px"></div></td>
                                        <td><div class="oxpu-skel ms-auto" style="width:50px"></div></td>
                                        <td><div class="oxpu-skel ms-auto" style="width:32px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!purchaseList.length">
                                    <td colspan="8">
                                        <div class="oxpu-empty">
                                            <div class="oxpu-empty-ico"><i class="ti ti-shopping-bag-x"></i></div>
                                            <h6>No purchases found</h6>
                                            <p class="mb-0">Try another supplier, product, payment or date range.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="data in purchaseList" :key="data.id">
                                    <td>
                                        <a href="#" class="oxpu-no" @click.prevent="openDetail(data)">@{{ data.purchase_no }}</a>
                                        <span class="oxpu-tag" v-if="data.is_returned == 1">Returned</span>
                                        <span class="oxpu-meta">@{{ prettyDate(data.purchase_date) }}<template v-if="data.invoice_number"> · Inv @{{ data.invoice_number }}</template></span>
                                    </td>
                                    <td>
                                        <div class="oxpu-person">
                                            <span class="oxpu-mark" :style="{ '--c': avatarColor(supplierName(data)) }">@{{ initials(supplierName(data)) }}</span>
                                            <div class="oxpu-name">@{{ supplierName(data) }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxpu-paychips">
                                            <span v-for="p in paidPayments(data)" :key="p.id" class="oxpu-paychip" :style="{ '--c': modeColor(p.payment_mode) }">
                                                @{{ modeLabel(p.payment_mode) }} <b>@{{ money(p.amount_taken) }}</b>
                                            </span>
                                            <span class="oxpu-meta" v-if="!paidPayments(data).length">—</span>
                                        </div>
                                    </td>
                                    <td class="text-end"><span class="oxpu-amount">@{{ money(itemsTotal(data)) }}</span></td>
                                    <td class="text-end">
                                        <span class="oxpu-paid">@{{ money(data.payment_total) }}</span>
                                        <div v-if="hasPendingApproval(data)">
                                            <span class="oxpu-wait"><i class="ti ti-clock"></i>Approval Waiting</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxpu-due" v-if="Number(data.balance_amount) > 0.009">
                                            <div class="oxpu-due-top">
                                                <b>@{{ money(data.balance_amount) }}</b>
                                                <span>@{{ percent(itemsTotal(data) - Number(data.balance_amount), itemsTotal(data)) }}% paid</span>
                                            </div>
                                            <div class="oxpu-bar"><span :style="{ width: percent(itemsTotal(data) - Number(data.balance_amount), itemsTotal(data)) + '%' }"></span></div>
                                        </div>
                                        <span class="oxpu-settled" v-else><i class="ti ti-circle-check"></i>Settled</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="oxpu-refund" v-if="refundOf(data) > 0" :title="refundTitle(data)">@{{ money(refundOf(data)) }}</span>
                                        <span class="oxpu-meta" v-else>—</span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="oxpu-icon-btn" title="Details" @click="openDetail(data)">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && purchaseList.length">
                                <tr>
                                    <td colspan="3" class="text-end">This page</td>
                                    <td class="text-end">@{{ money(pageTotals.amount) }}</td>
                                    <td class="text-end">@{{ money(pageTotals.paid) }}</td>
                                    <td>@{{ money(pageTotals.balance) }} due</td>
                                    <td class="text-end">@{{ money(pageTotals.refund) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxpu-cards" v-if="!loading">
                        <div class="oxpu-empty" v-if="!purchaseList.length">
                            <div class="oxpu-empty-ico"><i class="ti ti-shopping-bag-x"></i></div>
                            <h6>No purchases found</h6>
                        </div>
                        <div class="oxpu-card" v-else v-for="data in purchaseList" :key="'c' + data.id" @click="openDetail(data)">
                            <div class="oxpu-card-top">
                                <div>
                                    <span class="oxpu-no">@{{ data.purchase_no }}</span>
                                    <span class="oxpu-tag" v-if="data.is_returned == 1">Returned</span>
                                    <div class="oxpu-name mt-1">@{{ supplierName(data) }}</div>
                                    <span class="oxpu-meta">@{{ prettyDate(data.purchase_date) }}</span>
                                </div>
                                <span class="oxpu-amount">@{{ money(itemsTotal(data)) }}</span>
                            </div>
                            <div class="oxpu-card-grid">
                                <div>
                                    <small>Paid</small>
                                    <b>@{{ money(data.payment_total) }}</b>
                                    <div v-if="hasPendingApproval(data)">
                                        <span class="oxpu-wait">Approval Waiting</span>
                                    </div>
                                </div>
                                <div><small>Balance</small><b>@{{ money(data.balance_amount) }}</b></div>
                                <div><small>Refund</small><b>@{{ money(refundOf(data)) }}</b></div>
                            </div>
                        </div>
                    </div>

                    <div class="oxpu-foot" v-if="pagination.total">
                        <div class="oxpu-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString() }}</b></span>
                            <select v-model="page_length" @change="getPurchaseList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxpu-pager">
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

        <!-- purchase details: products + payments -->
        <div class="modal fade oxpum" id="purchase_detail" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedPurchase">
                    <div class="oxpum-head">
                        <span class="oxpum-head-ico"><i class="ti ti-shopping-bag"></i></span>
                        <div>
                            <h5>@{{ selectedPurchase.purchase_no }} · @{{ supplierName(selectedPurchase) }}</h5>
                            <p>@{{ prettyDate(selectedPurchase.purchase_date) }}<template v-if="selectedPurchase.invoice_number"> · Invoice @{{ selectedPurchase.invoice_number }}</template><template v-if="selectedPurchase.is_returned == 1"> · Returned</template></p>
                        </div>
                        <button type="button" class="oxpum-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxpum-body">
                        <div class="oxpum-kpis">
                            <div style="--c:#c2185b"><small>Amount</small><b>@{{ money(itemsTotal(selectedPurchase)) }}</b></div>
                            <div style="--c:#0f9d63"><small>Paid</small><b>@{{ money(selectedPurchase.payment_total) }}</b></div>
                            <div style="--c:#e11d48"><small>Balance</small><b>@{{ money(selectedPurchase.balance_amount) }}</b></div>
                            <div style="--c:#0891b2"><small>Refund</small><b>@{{ money(refundOf(selectedPurchase)) }}</b></div>
                        </div>

                        <div class="oxpum-tabs">
                            <button type="button" :class="{ active: detailTab === 'items' }" @click="detailTab = 'items'">
                                <i class="ti ti-package"></i>Products <em>@{{ (selectedPurchase.purchase_item || []).length }}</em>
                            </button>
                            <button type="button" :class="{ active: detailTab === 'payments' }" @click="detailTab = 'payments'">
                                <i class="ti ti-cash"></i>Payments <em>@{{ paidPayments(selectedPurchase).length }}</em>
                            </button>
                        </div>

                        <div class="oxpum-sec p-0" v-if="detailTab === 'items'">
                            <table class="oxpu-table">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Unit price</th>
                                        <th class="text-end">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="!(selectedPurchase.purchase_item || []).length"><td colspan="4" class="oxpu-none">No products.</td></tr>
                                    <tr v-for="item in selectedPurchase.purchase_item" :key="item.id">
                                        <td>
                                            <div class="oxpu-name">@{{ item.product ? item.product.product_name : 'N/A' }}</div>
                                            <span class="oxpu-meta" v-if="item.product && item.product.product_code">@{{ item.product.product_code }}</span>
                                        </td>
                                        <td class="text-end">@{{ qty(item.qty) }}</td>
                                        <td class="text-end">@{{ money(item.unit_price) }}</td>
                                        <td class="text-end oxpu-amount">@{{ money(item.total) }}</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td>Total</td>
                                        <td class="text-end">@{{ qty(itemsQty(selectedPurchase)) }}</td>
                                        <td></td>
                                        <td class="text-end">@{{ money(itemsTotal(selectedPurchase)) }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="oxpum-sec p-0" v-else>
                            <table class="oxpu-table">
                                <thead>
                                    <tr>
                                        <th>Paid from</th>
                                        <th>Date</th>
                                        <th class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="!paidPayments(selectedPurchase).length"><td colspan="3" class="oxpu-none">No payments yet.</td></tr>
                                    <tr v-for="p in paidPayments(selectedPurchase)" :key="p.id">
                                        <td><span class="oxpu-paychip" :style="{ '--c': modeColor(p.payment_mode) }">@{{ modeLabel(p.payment_mode) }}</span></td>
                                        <td><span class="oxpu-when">@{{ prettyDate(p.created_at) }}</span></td>
                                        <td class="text-end">
                                            <span class="oxpu-paid">@{{ money(p.amount_taken) }}</span>
                                            <div v-if="p.is_approval_waiting">
                                                <span class="oxpu-wait"><i class="ti ti-clock"></i>Approval Waiting</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="oxpum-foot">
                        <a class="oxpum-btn oxpum-btn-light me-auto" :href="base_url + '/admin/purchase-info/' + selectedPurchase.id" target="_blank">
                            <i class="ti ti-external-link"></i>Open purchase
                        </a>
                        <button type="button" class="oxpum-btn oxpum-btn-light" data-bs-dismiss="modal">Close</button>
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
                purchaseList: [],
                supplierList: [],
                productList: [],
                selectedPurchase: null,
                detailTab: 'items',

                filter_start_date: '',
                filter_end_date: '',
                filter_purchase_no: '',
                filter_supplier_id: '',
                filter_product_id: '',
                filter_payment_mode: '',
                filter_paid_status: '',
                quickRange: '',
                searchTimer: null,

                totals: {},
                paidStatusChips: [
                    { value: '', label: 'All', color: '#64748b' },
                    { value: 'non_paid', label: 'Non Paid', color: '#e11d48' },
                    { value: 'partial_paid', label: 'Partial Paid', color: '#f59e0b' },
                    { value: 'full_paid', label: 'Full Paid', color: '#0f9d63' }
                ],
                paymentModes: [
                    { value: @json(config('constants.CASH')), label: 'Cash' },
                    { value: @json(config('constants.BANK_TRANSFER_ALRAJHI')), label: 'Transfer Alrajhi' },
                    { value: @json(config('constants.BANK_TRANSFER_SAB')), label: 'Transfer SAB' },
                    { value: @json(config('constants.POS_ALRAJHIS')), label: 'POS Alrajhi' },
                    { value: @json(config('constants.POS_SAB')), label: 'POS SAB' }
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
                    return this.filter_start_date !== '' || this.filter_end_date !== '' || this.filter_purchase_no !== '' ||
                        this.filter_supplier_id !== '' || this.filter_product_id !== '' || this.filter_payment_mode !== '' ||
                        this.filter_paid_status !== '';
                },
                modeBreakdown: function() {
                    var t = this.totals || {};
                    return [
                        { key: 'cash', label: 'Cash', amount: Number(t.cash) || 0, color: '#0f9d63' },
                        { key: 'tr_alrajhi', label: 'Transfer Alrajhi', amount: Number(t.bank_transfer_alrajhi) || 0, color: '#1f8de8' },
                        { key: 'tr_sab', label: 'Transfer SAB', amount: Number(t.bank_transfer_sab) || 0, color: '#6a2fc9' },
                        { key: 'pos_alrajhi', label: 'POS Alrajhi', amount: Number(t.pos_alrajhis) || 0, color: '#0891b2' },
                        { key: 'pos_sab', label: 'POS SAB', amount: Number(t.pos_sab) || 0, color: '#f59e0b' }
                    ];
                },
                usedModes: function() {
                    return this.modeBreakdown.filter(function(m) {
                        return m.amount > 0;
                    });
                },
                paidByModes: function() {
                    return this.modeBreakdown.reduce(function(sum, m) {
                        return sum + m.amount;
                    }, 0);
                },
                pageTotals: function() {
                    var self = this;
                    return this.purchaseList.reduce(function(sum, row) {
                        sum.amount += self.itemsTotal(row);
                        sum.paid += Number(row.payment_total) || 0;
                        sum.balance += Number(row.balance_amount) || 0;
                        sum.refund += self.refundOf(row);
                        return sum;
                    }, { amount: 0, paid: 0, balance: 0, refund: 0 });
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
                this.getPurchaseList();
                this.getSupplierList();
                this.getProductList();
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
                    if (text.length > 10) {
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
                supplierName: function(row) {
                    return row && row.supplier ? row.supplier.supplier_name : '—';
                },
                itemsTotal: function(row) {
                    return ((row && row.purchase_item) || []).reduce(function(sum, item) {
                        return sum + (Number(item.total) || 0);
                    }, 0);
                },
                itemsQty: function(row) {
                    return ((row && row.purchase_item) || []).reduce(function(sum, item) {
                        return sum + (Number(item.qty) || 0);
                    }, 0);
                },
                refundOf: function(row) {
                    return (Number(row.total_refund_amount) || 0) + (Number(row.refund_amount_from_order_balance) || 0);
                },
                refundTitle: function(row) {
                    return 'Refunded ' + this.money(row.total_refund_amount) + ' · from order balance ' + this.money(row.refund_amount_from_order_balance);
                },
                paidPayments: function(row) {
                    return ((row && row.purchase_payment) || []).filter(function(p) {
                        return String(p.payment_mode || '').toLowerCase() !== 'credit';
                    });
                },
                hasPendingApproval: function(row) {
                    return this.paidPayments(row).some(function(p) {
                        return !!p.is_approval_waiting;
                    });
                },
                modeLabel: function(mode) {
                    var key = String(mode || '').toLowerCase();
                    var map = {
                        cash: 'Cash',
                        'transfer alrajhi': 'Transfer Alrajhi',
                        'transfer sab': 'Transfer SAB',
                        'pos alrajhi': 'POS Alrajhi',
                        'pos sab': 'POS SAB',
                        credit: 'Credit'
                    };
                    return map[key] || mode;
                },
                modeColor: function(mode) {
                    var key = String(mode || '').toLowerCase();
                    var map = {
                        cash: '#0f9d63',
                        'transfer alrajhi': '#1f8de8',
                        'transfer sab': '#6a2fc9',
                        'pos alrajhi': '#0891b2',
                        'pos sab': '#f59e0b'
                    };
                    return map[key] || '#7a8aa0';
                },

                // ---- filters ----
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getPurchaseList(1);
                    }, 350);
                },
                onDateEdited: function() {
                    this.quickRange = '';
                    this.getPurchaseList(1);
                },
                setQuickRange: function(range) {
                    var today = new Date();
                    if (this.quickRange === range) {
                        this.quickRange = '';
                        this.filter_start_date = '';
                        this.filter_end_date = '';
                    } else {
                        this.quickRange = range;
                        var start = new Date(today.getFullYear(), today.getMonth(), 1);
                        var end = today;
                        if (range === 'last') {
                            start = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                            end = new Date(today.getFullYear(), today.getMonth(), 0);
                        }
                        if (range === 'year') start = new Date(today.getFullYear(), 0, 1);
                        this.filter_start_date = ymdLocal(start);
                        this.filter_end_date = ymdLocal(end);
                    }
                    this.getPurchaseList(1);
                },
                setPaidStatus: function(value) {
                    this.filter_paid_status = value;
                    this.getPurchaseList(1);
                },
                resetFilter: function() {
                    this.filter_supplier_id = '';
                    this.filter_product_id = '';
                    this.filter_payment_mode = '';
                    this.filter_paid_status = '';
                    this.filter_purchase_no = '';
                    this.filter_end_date = '';
                    this.filter_start_date = '';
                    this.quickRange = '';
                    this.getPurchaseList(1);
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getPurchaseList(page);
                },

                // ---- data ----
                getPurchaseList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('purchase-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        purchase_no: this.filter_purchase_no,
                        supplier_id: this.filter_supplier_id,
                        product_id: this.filter_product_id,
                        payment_mode: this.filter_payment_mode,
                        paid_status: this.filter_paid_status
                    }).then(function(response) {
                        var res = response.data || {};
                        self.purchaseList = (res.data && res.data.data) || [];
                        if (res.pagination) self.pagination = res.pagination;
                        self.totals = res.totals || {};
                        self.loading = false;
                    }).catch(function(error) {
                        self.purchaseList = [];
                        self.loading = false;
                        var message = (error.response && error.response.data && error.response.data.message) || 'Could not load the report';
                        self.toast('error', message);
                    });
                },
                getProductList: function() {
                    var self = this;
                    axios.get('/api/product/list', { params: { platform: 'api' } }).then(function(response) {
                        self.productList = (response.data.data && response.data.data.products) || [];
                    }).catch(function() {});
                },
                getSupplierList: function() {
                    var self = this;
                    axios.get('/api/supplier/list', { params: { platform: 'api' } }).then(function(response) {
                        self.supplierList = response.data.data || [];
                    }).catch(function() {});
                },
                openDetail: function(data) {
                    if (!data || !data.id) return;
                    this.selectedPurchase = data;
                    this.detailTab = 'items';
                    this.$nextTick(function() {
                        $('#purchase_detail').modal('show');
                    });
                },

                // ---- export ----
                exportQuery: function() {
                    return '?supplier_id=' + encodeURIComponent(this.filter_supplier_id || '') +
                        '&start_date=' + encodeURIComponent(this.filter_start_date || '') +
                        '&end_date=' + encodeURIComponent(this.filter_end_date || '') +
                        '&purchase_no=' + encodeURIComponent(this.filter_purchase_no || '') +
                        '&product_id=' + encodeURIComponent(this.filter_product_id || '') +
                        '&payment_mode=' + encodeURIComponent(this.filter_payment_mode || '') +
                        '&paid_status=' + encodeURIComponent(this.filter_paid_status || '');
                },
                exportToPDF: function() {
                    window.open("{{ route('purchase-report-export-to-pdf') }}" + this.exportQuery(), '_self');
                },
                exportToExcel: function() {
                    window.open("{{ route('purchase-report-export-to-excel') }}" + this.exportQuery(), '_self');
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
