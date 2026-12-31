@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxor,
        .oxorm {
            --oxor-brand: #c2185b;
            --oxor-brand-2: #ff4f8b;
            --oxor-water: #1f8de8;
            --oxor-ink: #14233a;
            --oxor-muted: #7a8aa0;
            --oxor-border: #e8eef5;
        }

        .oxor-anim { animation: oxorUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxorUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxor .page-header .oxor-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxor-muted);
        }

        .oxor-actions { display: flex; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }

        .oxor-btn {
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

        .oxor-btn i { font-size: 16px; }
        .oxor-btn:hover { transform: translateY(-1px); }

        .oxor-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxor-brand), var(--oxor-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxor-btn-primary:hover { color: #fff; }

        .oxor-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxor-border);
        }

        .oxor-btn-light:hover { color: var(--oxor-brand); border-color: rgba(194, 24, 91, .3); }

        /* ---------- stats ---------- */
        .oxor-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxor-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxor-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxor-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxor-stat-ico {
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

        .oxor-stat-txt { min-width: 0; }

        .oxor-stat-txt span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxor-muted);
        }

        .oxor-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxor-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxor-stat-txt small { display: block; font-size: 11.5px; color: var(--oxor-muted); }

        /* ---------- panel / toolbar ---------- */
        .oxor-panel {
            background: #fff;
            border: 1px solid var(--oxor-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxor-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxor-border); }

        .oxor-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxor-toolbar-row + .oxor-toolbar-row { margin-top: 10px; }

        .oxor-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxor-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxor-search input,
        .oxor-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxor-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxor-ink);
            outline: none;
        }

        .oxor-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxor-select { padding: 0 10px; min-width: 140px; }

        .oxor-search input:focus,
        .oxor-select:focus {
            background: #fff;
            border-color: var(--oxor-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxor-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxor-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxor-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxor-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxor-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }

        .oxor-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxor-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxor-brand));
        }

        .oxor-chip.active .dot { background: #fff; }

        .oxor-period {
            margin-left: auto;
            font-size: 12.5px;
            color: var(--oxor-muted);
        }

        .oxor-period b { color: var(--oxor-ink); }

        /* ---------- table ---------- */
        .oxor-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxor-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxor-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxor-muted);
            border-bottom: 1px solid var(--oxor-border);
            white-space: nowrap;
        }

        .oxor-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxor-border);
            vertical-align: middle;
        }

        .oxor-table tbody tr:hover { background: #f9fbfe; }
        .oxor-table tbody tr:last-child td { border-bottom: 0; }
        .oxor-table tbody tr.is-cancelled td { opacity: .6; }

        .oxor-no {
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

        .oxor-person { display: flex; align-items: center; gap: 10px; min-width: 170px; }

        .oxor-mark {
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

        .oxor-name { font-weight: 700; color: var(--oxor-ink); line-height: 1.25; }
        .oxor-meta { display: block; font-size: 12px; color: var(--oxor-muted); }
        .oxor-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxor-when i { color: #8aa0ba; margin-right: 4px; }
        .oxor-money { font-weight: 600; color: #34465f; white-space: nowrap; }
        .oxor-minus { font-weight: 600; color: #e11d48; white-space: nowrap; }
        .oxor-net { font-weight: 800; color: var(--oxor-brand); font-size: 14px; white-space: nowrap; }

        .oxor-pill {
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

        .oxor-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxor-row-actions { display: inline-flex; gap: 6px; justify-content: flex-end; }

        .oxor-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxor-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxor-icon-btn:hover { color: #fff; background: var(--oxor-water); border-color: var(--oxor-water); }
        .oxor-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxor-pay-btn {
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

        .oxor-pay-btn:hover { transform: translateY(-1px); }

        /* ---------- mobile cards ---------- */
        .oxor-cards { display: none; padding: 10px; gap: 10px; }
        .oxor-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxor-border); }

        .oxor-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxor-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }

        .oxor-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxor-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxor-muted); }
        .oxor-card-grid b { font-size: 13px; color: var(--oxor-ink); }

        .oxor-card-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
        }

        /* ---------- states ---------- */
        .oxor-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxorShimmer 1.2s linear infinite;
        }

        @keyframes oxorShimmer { to { background-position: -200% 0; } }

        .oxor-empty { text-align: center; padding: 40px 16px; color: var(--oxor-muted); }

        .oxor-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxor-brand);
            background: #fff0f5;
        }

        .oxor-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxor-ink); margin-bottom: 2px; }

        /* ---------- footer / pager ---------- */
        .oxor-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxor-border);
        }

        .oxor-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxor-muted);
            flex-wrap: wrap;
        }

        .oxor-foot-info b { color: var(--oxor-ink); }

        .oxor-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxor-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxor-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxor-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxor-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxor-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxor-brand), var(--oxor-brand-2));
        }

        /* ---------- modals ---------- */
        .oxorm .modal-dialog { max-width: 720px; }
        .oxorm.oxorm-sm .modal-dialog { max-width: 520px; }

        .oxorm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxorm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
        }

        .oxorm-head.is-pay {
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(140, 255, 205, .4), transparent 70%),
                linear-gradient(120deg, #0b7a4c 0%, #0f9d63 50%, #1f8de8 100%);
        }

        .oxorm-head-ico {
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

        .oxorm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxorm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxorm-close {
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

        .oxorm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxorm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxorm-sec-title {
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

        .oxorm-sec-title i { font-size: 15px; color: #c2185b; }

        .oxorm-field { margin-bottom: 12px; }

        .oxorm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxorm-field .req { color: #e11d48; }
        .oxorm-hint { display: block; margin-top: 4px; font-size: 11.5px; color: #7a8aa0; }

        .oxorm-input { position: relative; }

        .oxorm-input > i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxorm .form-control,
        .oxorm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxorm .oxorm-input .form-control,
        .oxorm .oxorm-input .form-select { padding-left: 36px; }

        .oxorm textarea.form-control { min-height: 64px; padding: 10px 12px; }

        .oxorm .form-control:focus,
        .oxorm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxorm-totals {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxorm-total {
            padding: 10px 12px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxorm-total small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #7a8aa0;
        }

        .oxorm-total b { font-size: 16px; color: #14233a; }
        .oxorm-total.is-minus b { color: #e11d48; }

        .oxorm-total.is-net {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxorm-total.is-net small,
        .oxorm-total.is-net b { color: #fff; }

        .oxorm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxorm-btn {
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

        .oxorm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxorm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxorm-btn-success { color: #fff; background: linear-gradient(135deg, #0f9d63, #34c98a); }
        .oxorm-btn-primary:disabled,
        .oxorm-btn-success:disabled { opacity: .7; }

        /* pay modal */
        .oxorm-paycard {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxorm-paycard .oxor-mark { width: 42px; height: 42px; font-size: 14px; }
        .oxorm-paycard-amt { margin-left: auto; text-align: right; }
        .oxorm-paycard-amt small { display: block; font-size: 11px; font-weight: 700; color: #7a8aa0; text-transform: uppercase; }
        .oxorm-paycard-amt b { font-size: 20px; color: #0f9d63; }

        .oxorm-modes {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 8px;
        }

        .oxorm-mode {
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

        .oxorm-mode input { display: none; }
        .oxorm-mode i { font-size: 18px; color: #94a6bd; }

        .oxorm-mode.active {
            border-color: #0f9d63;
            background: #effbf5;
            color: #0b7a4c;
            box-shadow: 0 0 0 3px rgba(15, 157, 99, .12);
        }

        .oxorm-mode.active i { color: #0f9d63; }

        /* view modal */
        .oxorm-info {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxorm-info div {
            padding: 9px 10px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
        }

        .oxorm-info small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxorm-info b { font-size: 13.5px; color: #14233a; }

        .oxorm-lines { list-style: none; margin: 0; padding: 0; }

        .oxorm-lines li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 13px;
            color: #4a5d78;
            border-bottom: 1px dashed #e8eef5;
        }

        .oxorm-lines li:last-child { border-bottom: 0; }
        .oxorm-lines li b { color: #14233a; }
        .oxorm-lines li.plus b { color: #0f9d63; }
        .oxorm-lines li.minus b { color: #e11d48; }
        .oxorm-lines li.sub { font-weight: 700; color: #14233a; }

        .oxorm-lines li.net {
            margin: 6px -14px 8px;
            padding: 10px 14px;
            border: 0;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxorm-lines li.net b { color: #fff; font-size: 16px; }

        .oxorm-note { margin: 0 0 12px; font-size: 13px; color: #34465f; }

        @media (max-width: 1199.98px) {
            .oxor-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxor-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxor-stat { padding: 10px; gap: 8px; }
            .oxor-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxor-stat-txt b { font-size: 15px; }
            .oxor-table-wrap { display: none; }
            .oxor-cards { display: grid; }
            .oxor-actions { margin-top: 10px; justify-content: stretch; }
            .oxor-actions .oxor-btn { flex: 1; }
            .oxor-select { flex: 1 1 120px; }
            .oxor-period { margin-left: 0; width: 100%; }
            .oxor-foot { justify-content: center; }
            .oxorm .modal-dialog { margin: 0; max-width: 100% !important; }
            .oxorm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxorm-totals,
            .oxorm-info { grid-template-columns: 1fr 1fr; }
            .oxorm-totals .is-net { grid-column: 1 / -1; }
        }
        /* ---------- order report extras ---------- */
        .oxor-actions { align-items: center; }

        .oxor-seg {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            border-radius: 12px;
            background: #eef2f7;
            border: 1px solid var(--oxor-border);
        }

        .oxor-seg button {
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

        .oxor-seg button i { font-size: 15px; }
        .oxor-seg button.active { color: #fff; background: linear-gradient(135deg, var(--oxor-brand), var(--oxor-brand-2)); box-shadow: 0 6px 14px -8px rgba(194, 24, 91, .8); }

        .oxor-search { flex: 1 1 200px; }

        .oxor-range {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            margin: 0;
            padding: 0 10px;
            border-radius: 12px;
            border: 1.5px solid var(--oxor-border);
            background: #f8fafd;
        }

        .oxor-range span { font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #8aa0ba; }
        .oxor-range input { width: 128px; border: 0; background: transparent; font-size: 13px; color: var(--oxor-ink); outline: none; }
        .oxor-range:focus-within { background: #fff; border-color: var(--oxor-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }

        .oxor-quick {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            margin-left: auto;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxor-border);
        }

        .oxor-quick button {
            height: 30px;
            padding: 0 11px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxor-quick button.active { background: #fff; color: var(--oxor-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }

        .oxor-chip em {
            font-style: normal;
            font-size: 11px;
            font-weight: 800;
            padding: 1px 7px;
            border-radius: 999px;
            background: #f3f6fb;
            color: #4a5d78;
        }

        .oxor-chip.active em { background: rgba(255, 255, 255, .25); color: #fff; }

        .oxor-no {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 8px;
            background: #eef6ff;
            color: #1f8de8;
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        a.oxor-no:hover { color: #fff; background: #1f8de8; }

        .oxor-tag {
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

        .oxor-people { display: flex; align-items: center; gap: 5px; font-size: 12.5px; color: #34465f; white-space: nowrap; }
        .oxor-people i { font-size: 13px; color: #a0afc2; }
        .oxor-qty { font-weight: 700; color: var(--oxor-ink); white-space: nowrap; }
        .oxor-free { display: block; font-size: 11px; font-weight: 700; color: #0f9d63; white-space: nowrap; }
        .oxor-amount { font-weight: 800; color: var(--oxor-ink); white-space: nowrap; }

        .oxor-due { min-width: 130px; }
        .oxor-due-top { display: flex; justify-content: space-between; align-items: baseline; gap: 8px; font-size: 12px; }
        .oxor-due-top b { color: #e11d48; font-size: 13px; white-space: nowrap; }
        .oxor-due-top span { color: var(--oxor-muted); font-weight: 600; }
        .oxor-bar { height: 6px; margin-top: 4px; border-radius: 99px; background: #fde4ee; overflow: hidden; }
        .oxor-bar span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg, #0f9d63, #34c98a); }

        .oxor-settled {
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

        .oxor-table tfoot td {
            padding: 10px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--oxor-ink);
            background: #f8fafd;
            border-top: 1px solid var(--oxor-border);
        }

        .oxor-none { text-align: center; color: var(--oxor-muted); padding: 20px 10px !important; }
        .oxor-card { cursor: pointer; }

        .oxorm .modal-dialog { max-width: 720px; }

        .oxorm-kpis {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxorm-kpis > div {
            padding: 9px 11px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid #e8eef5;
            border-top: 3px solid var(--c);
        }

        .oxorm-kpis small { display: block; font-size: 10.5px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #7a8aa0; }
        .oxorm-kpis b { font-size: 15px; color: var(--c); white-space: nowrap; }
        .oxorm-sec { max-height: 55vh; overflow-y: auto; }
        .oxorm-sec .oxor-table { width: 100%; }
        .oxorm-sec .oxor-table th,
        .oxorm-sec .oxor-table td { padding-left: 12px; padding-right: 12px; }
        .oxorm-btn { text-decoration: none; }

        @media (max-width: 767.98px) {
            .oxor-actions { flex-wrap: wrap; }
            .oxor-seg { width: 100%; }
            .oxor-seg button { flex: 1; justify-content: center; }
            .oxor-range { flex: 1 1 140px; }
            .oxor-range input { flex: 1; width: auto; }
            .oxor-quick { margin-left: 0; }
            .oxorm-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
    </style>


    <div id="app">
        <div class="page-wrapper">
            <div class="content oxor">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Order Report</h4>
                            <p class="oxor-sub">Orders by customer, salesman and status — with what was collected and what is still due.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxor-actions">
                                <div class="oxor-seg">
                                    <button type="button" :class="{ active: filter_customer_type === 'in' }" @click="setCustomerType('in')">
                                        <i class="ti ti-building-store"></i>Company
                                    </button>
                                    <button type="button" :class="{ active: filter_customer_type === 'out' }" @click="setCustomerType('out')">
                                        <i class="ti ti-user-share"></i>Outside
                                    </button>
                                </div>
                                <button type="button" class="oxor-btn oxor-btn-light" @click="exportToPDF()" title="Export PDF">
                                    <i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF
                                </button>
                                <button type="button" class="oxor-btn oxor-btn-light" @click="exportToExcel()" title="Export Excel">
                                    <i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxor-stats">
                    <div class="oxor-stat oxor-anim" style="--c:#1f8de8">
                        <span class="oxor-stat-ico"><i class="ti ti-clipboard-list"></i></span>
                        <div class="oxor-stat-txt">
                            <span>@{{ filter_customer_type === 'out' ? 'Outside orders' : 'Company orders' }}</span>
                            <b>@{{ Number(pagination.total || 0).toLocaleString() }}</b>
                            <small>@{{ qty(totals.total_quantity) }} units · @{{ qty(totals.total_free_quantity) }} free</small>
                        </div>
                    </div>
                    <div class="oxor-stat oxor-anim" style="--c:#c2185b;animation-delay:60ms">
                        <span class="oxor-stat-ico"><i class="ti ti-receipt"></i></span>
                        <div class="oxor-stat-txt">
                            <span>Order value</span>
                            <b>@{{ money(totals.total_amount) }}</b>
                            <small>avg @{{ money(pagination.total ? totals.total_amount / pagination.total : 0) }} per order</small>
                        </div>
                    </div>
                    <div class="oxor-stat oxor-anim" style="--c:#0f9d63;animation-delay:120ms">
                        <span class="oxor-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div class="oxor-stat-txt">
                            <span>Collected</span>
                            <b>@{{ money(totals.total_paid) }}</b>
                            <small>@{{ percent(totals.total_paid, totals.total_amount) }}% of order value</small>
                        </div>
                    </div>
                    <div class="oxor-stat oxor-anim" style="--c:#e11d48;animation-delay:180ms">
                        <span class="oxor-stat-ico"><i class="ti ti-clock-dollar"></i></span>
                        <div class="oxor-stat-txt">
                            <span>Balance due</span>
                            <b>@{{ money(totals.total_balance) }}</b>
                            <small>still to collect</small>
                        </div>
                    </div>
                </div>

                <div class="oxor-panel oxor-anim" style="animation-delay:80ms">
                    <div class="oxor-toolbar">
                        <div class="oxor-toolbar-row">
                            <div class="oxor-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="filter_order_no" @input="onSearchInput" placeholder="Order no, type or order by">
                            </div>
                            <div class="oxor-search">
                                <i class="ti ti-user-search"></i>
                                <input type="text" v-model="filter_customer_name" @input="onSearchInput" placeholder="Customer name">
                            </div>
                            <label class="oxor-range">
                                <span>From</span>
                                <input type="date" v-model="filter_start_date" :max="filter_end_date || null" @change="onDateEdited">
                            </label>
                            <label class="oxor-range">
                                <span>To</span>
                                <input type="date" v-model="filter_end_date" :min="filter_start_date || null" @change="onDateEdited">
                            </label>
                        </div>
                        <div class="oxor-toolbar-row">
                            <div class="oxor-chips">
                                <button type="button" v-for="chip in statusChips" :key="chip.value" class="oxor-chip"
                                    :class="{ active: filter_order_status === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setStatus(chip.value)">
                                    <span class="dot"></span>@{{ chip.label }} <em>@{{ Number(chipCount(chip.value)).toLocaleString() }}</em>
                                </button>
                            </div>
                            <div class="oxor-quick">
                                <button type="button" :class="{ active: quickRange === 'today' }" @click="setQuickRange('today')">Today</button>
                                <button type="button" :class="{ active: quickRange === 'week' }" @click="setQuickRange('week')">7 days</button>
                                <button type="button" :class="{ active: quickRange === 'month' }" @click="setQuickRange('month')">This month</button>
                            </div>
                            <button type="button" class="oxor-btn oxor-btn-light" @click="resetFilter" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxor-table-wrap">
                        <table class="oxor-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Type</th>
                                    <th>Order by → Delivery</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Amount</th>
                                    <th style="min-width:140px">Collected</th>
                                    <th>Status</th>
                                    <th class="text-end"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxor-skel" style="width:80px"></div></td>
                                        <td><div class="oxor-skel" style="width:70%"></div></td>
                                        <td><div class="oxor-skel" style="width:60px"></div></td>
                                        <td><div class="oxor-skel" style="width:110px"></div></td>
                                        <td><div class="oxor-skel ms-auto" style="width:40px"></div></td>
                                        <td><div class="oxor-skel ms-auto" style="width:70px"></div></td>
                                        <td><div class="oxor-skel" style="width:120px"></div></td>
                                        <td><div class="oxor-skel" style="width:60px"></div></td>
                                        <td><div class="oxor-skel ms-auto" style="width:32px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!orderList.length">
                                    <td colspan="9">
                                        <div class="oxor-empty">
                                            <div class="oxor-empty-ico"><i class="ti ti-clipboard-off"></i></div>
                                            <h6>No orders found</h6>
                                            <p class="mb-0">Try another status, customer or date range.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="data in orderList" :key="data.id">
                                    <td>
                                        <a href="#" class="oxor-no" @click.prevent="showOrderListModal(data)">@{{ data.order_no }}</a>
                                        <span class="oxor-meta">@{{ prettyDate(data.order_date) }}</span>
                                    </td>
                                    <td>
                                        <div class="oxor-person">
                                            <span class="oxor-mark" :style="{ '--c': avatarColor(customerName(data)) }">@{{ initials(customerName(data)) }}</span>
                                            <div>
                                                <div class="oxor-name">@{{ customerName(data) }}</div>
                                                <span class="oxor-meta">
                                                    <template v-if="isSalesman(data)"><span class="oxor-tag">Outside salesman</span></template>
                                                    <template v-else>@{{ customerCode(data) }}</template>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="oxor-pill" :style="{ '--c': typeColor(data.order_type) }">@{{ data.order_type || '—' }}</span></td>
                                    <td>
                                        <div class="oxor-people">
                                            <span>@{{ data.order_by ? data.order_by.name : '—' }}</span>
                                            <i class="ti ti-arrow-right"></i>
                                            <span>@{{ data.delivery_by ? data.delivery_by.name : '—' }}</span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span class="oxor-qty">@{{ qty(data.total_quantity) }}</span>
                                        <span class="oxor-free" v-if="freeQty(data) > 0">+@{{ qty(freeQty(data)) }} free</span>
                                    </td>
                                    <td class="text-end"><span class="oxor-amount">@{{ money(data.total_amount) }}</span></td>
                                    <td>
                                        <template v-if="data.order_status === 'rejected'"><span class="oxor-meta">—</span></template>
                                        <div class="oxor-due" v-else-if="Number(data.balance_amount) > 0.009">
                                            <div class="oxor-due-top">
                                                <b>@{{ money(data.balance_amount) }}</b>
                                                <span>@{{ percent(data.paid_amount, data.total_amount) }}%</span>
                                            </div>
                                            <div class="oxor-bar"><span :style="{ width: percent(data.paid_amount, data.total_amount) + '%' }"></span></div>
                                        </div>
                                        <span class="oxor-settled" v-else><i class="ti ti-circle-check"></i>Paid</span>
                                    </td>
                                    <td><span class="oxor-pill" :style="{ '--c': statusMeta(data.order_status).color }">@{{ statusMeta(data.order_status).label }}</span></td>
                                    <td class="text-end">
                                        <button type="button" class="oxor-icon-btn" title="Products" @click="showOrderListModal(data)">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && orderList.length">
                                <tr>
                                    <td colspan="4" class="text-end">This page</td>
                                    <td class="text-end">@{{ qty(pageTotals.qty) }}</td>
                                    <td class="text-end">@{{ money(pageTotals.amount) }}</td>
                                    <td>@{{ money(pageTotals.balance) }} due</td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxor-cards" v-if="!loading">
                        <div class="oxor-empty" v-if="!orderList.length">
                            <div class="oxor-empty-ico"><i class="ti ti-clipboard-off"></i></div>
                            <h6>No orders found</h6>
                        </div>
                        <div class="oxor-card" v-else v-for="data in orderList" :key="'c' + data.id" @click="showOrderListModal(data)">
                            <div class="oxor-card-top">
                                <div>
                                    <span class="oxor-no">@{{ data.order_no }}</span>
                                    <div class="oxor-name mt-1">@{{ customerName(data) }}</div>
                                    <span class="oxor-meta">@{{ prettyDate(data.order_date) }} · @{{ data.order_type }}</span>
                                </div>
                                <span class="oxor-pill" :style="{ '--c': statusMeta(data.order_status).color }">@{{ statusMeta(data.order_status).label }}</span>
                            </div>
                            <div class="oxor-card-grid">
                                <div><small>Qty</small><b>@{{ qty(data.total_quantity) }}</b></div>
                                <div><small>Amount</small><b>@{{ money(data.total_amount) }}</b></div>
                                <div><small>Due</small><b>@{{ money(data.balance_amount) }}</b></div>
                            </div>
                        </div>
                    </div>

                    <div class="oxor-foot" v-if="pagination.total">
                        <div class="oxor-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString() }}</b></span>
                            <select v-model="page_length" @change="getOrderList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxor-pager">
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

        <!-- order products -->
        <div class="modal fade oxorm" id="order_list" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedOrder">
                    <div class="oxorm-head">
                        <span class="oxorm-head-ico"><i class="ti ti-clipboard-list"></i></span>
                        <div>
                            <h5>@{{ selectedOrder.order_no }} · @{{ customerName(selectedOrder) }}</h5>
                            <p>
                                @{{ prettyDate(selectedOrder.order_date) }} · @{{ selectedOrder.order_type }}
                                <template v-if="selectedOrder.order_by"> · by @{{ selectedOrder.order_by.name }}</template>
                                <template v-if="selectedOrder.delivery_by"> · delivered by @{{ selectedOrder.delivery_by.name }}</template>
                            </p>
                        </div>
                        <button type="button" class="oxorm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxorm-body">
                        <div class="oxorm-kpis">
                            <div style="--c:#c2185b"><small>Amount</small><b>@{{ money(selectedOrder.total_amount) }}</b></div>
                            <div style="--c:#0f9d63"><small>Paid</small><b>@{{ money(selectedOrder.paid_amount) }}</b></div>
                            <div style="--c:#e11d48"><small>Balance</small><b>@{{ money(selectedOrder.balance_amount) }}</b></div>
                            <div :style="{ '--c': statusMeta(selectedOrder.order_status).color }"><small>Status</small><b>@{{ statusMeta(selectedOrder.order_status).label }}</b></div>
                        </div>
                        <div class="oxorm-sec p-0">
                            <table class="oxor-table">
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
                                    <tr v-if="!(selectedOrder.order_items || []).length"><td colspan="5" class="oxor-none">No products.</td></tr>
                                    <tr v-for="item in selectedOrder.order_items" :key="item.id">
                                        <td>
                                            <div class="oxor-name">@{{ item.product ? item.product.product_name : 'N/A' }}</div>
                                            <span class="oxor-meta" v-if="item.product && item.product.product_code">@{{ item.product.product_code }}</span>
                                        </td>
                                        <td class="text-end">@{{ qty(item.quantity) }}</td>
                                        <td class="text-end"><span :class="Number(item.free_quantity) ? 'oxor-free' : 'oxor-meta'">@{{ Number(item.free_quantity) ? qty(item.free_quantity) : '—' }}</span></td>
                                        <td class="text-end">@{{ money(item.price) }}</td>
                                        <td class="text-end oxor-amount">@{{ money(item.total) }}</td>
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
                    </div>
                    <div class="oxorm-foot">
                        <a class="oxorm-btn oxorm-btn-light me-auto" :href="base_url + '/admin/order-info/' + selectedOrder.id" target="_blank">
                            <i class="ti ti-external-link"></i>Open order
                        </a>
                        <button type="button" class="oxorm-btn oxorm-btn-light" data-bs-dismiss="modal">Close</button>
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
                orderList: [],
                selectedOrder: null,
                totals: {},
                statusCounts: {},

                filter_start_date: '',
                filter_end_date: '',
                filter_order_no: '',
                filter_customer_name: '',
                filter_order_status: '',
                filter_customer_type: 'in',
                quickRange: '',
                searchTimer: null,

                statusChips: [
                    { value: '', label: 'All', color: '#c2185b' },
                    { value: 'delivered', label: 'Delivered', color: '#0f9d63' },
                    { value: 'requested', label: 'Requested', color: '#1f8de8' },
                    { value: 'rejected', label: 'Rejected', color: '#e11d48' }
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
                    return this.filter_start_date !== '' || this.filter_end_date !== '' || this.filter_order_no !== '' ||
                        this.filter_customer_name !== '' || this.filter_order_status !== '';
                },
                pageTotals: function() {
                    return this.orderList.reduce(function(sum, row) {
                        sum.qty += Number(row.total_quantity) || 0;
                        sum.amount += Number(row.total_amount) || 0;
                        sum.balance += row.order_status === 'rejected' ? 0 : (Number(row.balance_amount) || 0);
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
                this.getOrderList();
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
                    var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                    var p = String(date).substring(0, 10).split('-');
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
                typeColor: function(type) {
                    var map = { Wholesale: '#6a2fc9', Retail: '#1f8de8', 'Outside Sale': '#f59e0b', Others: '#0891b2' };
                    return map[type] || '#7a8aa0';
                },
                statusMeta: function(status) {
                    var map = {
                        delivered: { label: 'Delivered', color: '#0f9d63' },
                        requested: { label: 'Requested', color: '#1f8de8' },
                        rejected: { label: 'Rejected', color: '#e11d48' }
                    };
                    return map[status] || { label: status || '—', color: '#7a8aa0' };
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
                        self.getOrderList(1);
                    }, 350);
                },
                onDateEdited: function() {
                    this.quickRange = '';
                    this.getOrderList(1);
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
                    this.getOrderList(1);
                },
                setStatus: function(status) {
                    this.filter_order_status = status;
                    this.getOrderList(1);
                },
                setCustomerType: function(type) {
                    if (this.filter_customer_type === type) return;
                    this.filter_customer_type = type;
                    this.getOrderList(1);
                },
                resetFilter: function() {
                    this.filter_order_status = '';
                    this.filter_customer_name = '';
                    this.filter_order_no = '';
                    this.filter_end_date = '';
                    this.filter_start_date = '';
                    this.quickRange = '';
                    this.getOrderList(1);
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getOrderList(page);
                },

                // ---- data ----
                getOrderList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('order-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        order: this.filter_order_no,
                        customer_name: this.filter_customer_name,
                        order_status: this.filter_order_status,
                        customer_type: this.filter_customer_type
                    }).then(function(response) {
                        var res = response.data || {};
                        self.orderList = (res.data && res.data.data) || [];
                        if (res.pagination) self.pagination = res.pagination;
                        self.totals = res.totals || {};
                        self.statusCounts = res.status_counts || {};
                        self.loading = false;
                    }).catch(function(error) {
                        self.orderList = [];
                        self.loading = false;
                        var message = (error.response && error.response.data && error.response.data.message) || 'Could not load the report';
                        self.toast('error', message);
                    });
                },
                showOrderListModal: function(data) {
                    if (!data || !data.id) return;
                    this.selectedOrder = data;
                    this.$nextTick(function() {
                        $('#order_list').modal('show');
                    });
                },

                // ---- export ----
                exportQuery: function() {
                    return '?customer_name=' + encodeURIComponent(this.filter_customer_name || '') +
                        '&start_date=' + encodeURIComponent(this.filter_start_date || '') +
                        '&end_date=' + encodeURIComponent(this.filter_end_date || '') +
                        '&order=' + encodeURIComponent(this.filter_order_no || '') +
                        '&order_status=' + encodeURIComponent(this.filter_order_status || '') +
                        '&customer_type=' + encodeURIComponent(this.filter_customer_type || '');
                },
                exportToPDF: function() {
                    window.open("{{ route('order-report-export-to-pdf') }}" + this.exportQuery(), '_self');
                },
                exportToExcel: function() {
                    window.open("{{ route('order-report-export-to-excel') }}" + this.exportQuery(), '_self');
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
