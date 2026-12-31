@extends('admin.layout.base')
@section('main-content')
    <style>
        /* Highest priority z-index */
        .swal2-container {
            z-index: 99999 !important;
        }

        /* =============== Dashboard (oxd-) =============== */
        .oxd {
            --oxd-brand: #c2185b;
            --oxd-brand-2: #ff4f8b;
            --oxd-water: #29a8ff;
            --oxd-ink: #14233a;
            --oxd-muted: #7a8aa0;
            --oxd-border: #e8eef5;
            --oxd-card: #ffffff;
            --oxd-radius: 20px;
        }

        .oxd .oxd-card {
            background: var(--oxd-card);
            border: 1px solid var(--oxd-border);
            border-radius: var(--oxd-radius);
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
            height: 100%;
            display: flex;
            flex-direction: column;
            animation: oxdUp .55s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes oxdUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .oxd .oxd-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 20px 12px;
        }

        .oxd .oxd-card-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--oxd-ink);
        }

        .oxd .oxd-card-title small {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: var(--oxd-muted);
            margin-top: 2px;
        }

        .oxd .oxd-ico {
            width: 40px;
            height: 40px;
            flex: 0 0 auto;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--c, var(--oxd-brand));
            background: color-mix(in srgb, var(--c, var(--oxd-brand)) 12%, white);
        }

        .oxd .oxd-card-body {
            padding: 4px 20px 20px;
            flex: 1 1 auto;
            min-height: 0;
        }

        .oxd .oxd-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background: #f3f6fa;
            color: #4a5d78;
            white-space: nowrap;
        }

        .oxd .oxd-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 6px 0 14px;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxd-ink);
        }

        .oxd .oxd-section-title::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, var(--oxd-border), transparent);
        }

        .oxd .oxd-gap {
            row-gap: 20px;
            margin-bottom: 24px;
        }

        /* ---------- Hero ---------- */
        .oxd-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 26px 28px;
            color: #fff;
            background:
                radial-gradient(500px 220px at 85% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 30%, #6a2fc9 70%, #1f8de8 100%);
            box-shadow: 0 24px 50px -28px rgba(194, 24, 91, .8);
            margin-bottom: 22px;
            min-height: 190px;
            animation: oxdUp .5s ease both;
        }

        .oxd-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 62%;
        }

        .oxd-hero .oxd-hello {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .16);
            border: 1px solid rgba(255, 255, 255, .25);
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .oxd-hero h2 {
            color: #fff;
            font-size: clamp(22px, 2.4vw, 30px);
            font-weight: 800;
            margin: 0 0 6px;
        }

        .oxd-hero p {
            margin: 0 0 18px;
            opacity: .9;
            font-size: 14px;
        }

        .oxd-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .oxd-hero-actions a {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 600;
            color: #fff;
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .28);
            backdrop-filter: blur(6px);
            transition: all .2s;
        }

        .oxd-hero-actions a.primary {
            background: #fff;
            color: var(--oxd-brand);
            border-color: #fff;
        }

        .oxd-hero-actions a:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(0, 0, 0, .4);
            color: inherit;
        }

        .oxd-hero-actions a.primary:hover {
            color: var(--oxd-brand);
        }

        .oxd-hero-actions a:not(.primary):hover {
            color: #fff;
            background: rgba(255, 255, 255, .24);
        }

        .oxd-hero-art {
            position: absolute;
            right: 0;
            bottom: 0;
            width: 42%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        .oxd-hero-road {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 26px;
            background: rgba(10, 20, 45, .35);
            overflow: hidden;
        }

        .oxd-hero-road::after {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            width: 200%;
            height: 3px;
            margin-top: -1.5px;
            background: repeating-linear-gradient(90deg, rgba(255, 229, 138, .9) 0 26px, transparent 26px 54px);
            animation: oxdRoad .8s linear infinite;
        }

        @keyframes oxdRoad {
            from {
                transform: translateX(-54px);
            }

            to {
                transform: translateX(0);
            }
        }

        .oxd-hero-truck {
            position: absolute;
            right: 12%;
            bottom: 16px;
            width: min(260px, 70%);
            animation: oxdTruckIn 1.8s cubic-bezier(.2, .8, .2, 1) both;
            filter: drop-shadow(0 10px 12px rgba(0, 0, 0, .25));
        }

        .oxd-hero-truck svg {
            width: 100%;
            height: auto;
            display: block;
            animation: oxdBob .45s ease-in-out infinite alternate;
        }

        @keyframes oxdTruckIn {
            from {
                transform: translateX(120%);
                opacity: 0;
            }

            to {
                transform: none;
                opacity: 1;
            }
        }

        @keyframes oxdBob {
            to {
                transform: translateY(-2px);
            }
        }

        .oxd-wheel {
            transform-box: fill-box;
            transform-origin: center;
            animation: oxdSpin .6s linear infinite;
        }

        @keyframes oxdSpin {
            to {
                transform: rotate(-360deg);
            }
        }

        .oxd-bubble {
            position: absolute;
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, .8), rgba(255, 255, 255, .08) 65%);
            border: 1px solid rgba(255, 255, 255, .35);
            animation: oxdFloat 7s ease-in-out infinite;
        }

        @keyframes oxdFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-14px);
            }
        }

        /* ---------- KPI cards ---------- */
        .oxd-kpi {
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            padding: 18px 18px 16px;
            border-radius: var(--oxd-radius);
            background: #fff;
            border: 1px solid var(--oxd-border);
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
            height: 100%;
            transition: transform .25s, box-shadow .25s, border-color .25s;
            animation: oxdUp .55s cubic-bezier(.2, .8, .2, 1) both;
        }

        .oxd-kpi:hover {
            color: inherit;
            transform: translateY(-3px);
            border-color: color-mix(in srgb, var(--c) 40%, white);
            box-shadow: 0 20px 36px -22px color-mix(in srgb, var(--c) 60%, transparent);
        }

        .oxd-kpi-foot .oxd-arrow {
            margin-left: auto;
            font-size: 14px;
            color: var(--c);
            opacity: .7;
            transition: transform .2s, opacity .2s;
        }

        .oxd-kpi:hover .oxd-arrow {
            opacity: 1;
            transform: translateX(3px);
        }

        .oxd-card-link {
            text-decoration: none;
            transition: transform .2s, box-shadow .2s, border-color .2s;
            cursor: pointer;
        }

        .oxd-card-link:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -12px rgba(20, 35, 58, .35);
        }

        .oxd-kpi::after {
            content: "";
            position: absolute;
            width: 140px;
            height: 140px;
            right: -50px;
            top: -60px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 18%, transparent), transparent 70%);
        }

        .oxd-kpi-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .oxd-kpi .oxd-ico {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            font-size: 22px;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white));
            box-shadow: 0 10px 18px -10px var(--c);
        }

        .oxd-kpi-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--oxd-muted);
            margin: 0 0 4px;
        }

        .oxd-kpi-value {
            font-size: clamp(20px, 1.8vw, 26px);
            font-weight: 800;
            color: var(--oxd-ink);
            margin: 0;
            letter-spacing: -.3px;
            word-break: break-word;
        }

        .oxd-kpi-value small {
            font-size: 13px;
            font-weight: 700;
            color: var(--oxd-muted);
            margin-right: 3px;
        }

        .oxd-kpi-foot {
            margin-top: 10px;
            font-size: 12px;
            color: var(--oxd-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .oxd-kpi-foot .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--c);
        }

        /* ---------- Today collection ---------- */
        .oxd-today-total {
            display: flex;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 16px 18px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f0fbf6, #eef7ff);
            border: 1px dashed #cfe6dc;
            margin-bottom: 16px;
            transition: transform .2s, border-color .2s, box-shadow .2s;
        }

        .oxd-today-total:hover {
            color: inherit;
            transform: translateY(-2px);
            border-color: #0f9d63;
            box-shadow: 0 12px 24px -18px rgba(15, 157, 99, .45);
        }

        .oxd-today-total span {
            font-size: 13px;
            font-weight: 600;
            color: var(--oxd-muted);
        }

        .oxd-today-total h3 {
            margin: 2px 0 0;
            font-size: clamp(24px, 2.4vw, 32px);
            font-weight: 800;
            color: #0f9d63;
        }

        .oxd-pay-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
        }

        .oxd-pay {
            display: block;
            text-decoration: none;
            color: inherit;
            cursor: pointer;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid color-mix(in srgb, var(--c) 22%, white);
            background: color-mix(in srgb, var(--c) 6%, white);
            transition: transform .2s, border-color .2s, box-shadow .2s;
        }

        .oxd-pay:hover {
            color: inherit;
            transform: translateY(-2px);
            border-color: color-mix(in srgb, var(--c) 45%, white);
            box-shadow: 0 12px 22px -18px color-mix(in srgb, var(--c) 70%, transparent);
        }

        .oxd-pay-head {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--c);
            margin-bottom: 6px;
        }

        .oxd-pay-head i {
            font-size: 16px;
        }

        .oxd-pay-val {
            font-size: 16px;
            font-weight: 800;
            color: var(--oxd-ink);
        }

        .oxd-bar {
            height: 6px;
            border-radius: 6px;
            background: #edf1f6;
            overflow: hidden;
            margin-top: 8px;
        }

        .oxd-bar>span {
            display: block;
            height: 100%;
            border-radius: 6px;
            background: var(--c, var(--oxd-brand));
            transition: width 1s cubic-bezier(.2, .8, .2, 1);
        }

        /* ---------- lists ---------- */
        .oxd-scroll {
            max-height: 340px;
            overflow: auto;
            margin-right: -8px;
            padding-right: 8px;
        }

        .oxd-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .oxd-scroll::-webkit-scrollbar-thumb {
            background: #d6dfeb;
            border-radius: 6px;
        }

        .oxd-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 10px;
            border-radius: 14px;
            transition: background .2s;
        }

        .oxd-row+.oxd-row {
            border-top: 1px dashed var(--oxd-border);
        }

        .oxd-row:hover {
            background: #f8fafd;
        }

        .oxd-avatar {
            width: 40px;
            height: 40px;
            flex: 0 0 auto;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, var(--c, #6a2fc9), color-mix(in srgb, var(--c, #6a2fc9) 55%, white));
            position: relative;
        }

        .oxd-avatar .st {
            position: absolute;
            right: -3px;
            bottom: -3px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #fff;
        }

        .oxd-row-main {
            flex: 1 1 auto;
            min-width: 0;
        }

        .oxd-row-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--oxd-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxd-row-sub {
            font-size: 12px;
            color: var(--oxd-muted);
        }

        .oxd-row-end {
            text-align: right;
            flex: 0 0 auto;
        }

        .oxd-amount {
            font-size: 14px;
            font-weight: 800;
            color: var(--oxd-ink);
            white-space: nowrap;
        }

        .oxd-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
        }

        .oxd-pill.on {
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxd-pill.off {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxd-pill.low {
            color: #c2410c;
            background: #fff1e6;
        }

        .oxd-empty {
            text-align: center;
            padding: 30px 10px;
            color: var(--oxd-muted);
        }

        .oxd-empty i {
            font-size: 38px;
            color: #c3cfdd;
            display: block;
            margin-bottom: 6px;
        }

        /* ---------- vehicle stock ---------- */
        .oxd-vehicles {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding: 4px 2px 12px;
            scroll-snap-type: x mandatory;
        }

        .oxd-vehicles::-webkit-scrollbar {
            height: 6px;
        }

        .oxd-vehicles::-webkit-scrollbar-thumb {
            background: #d6dfeb;
            border-radius: 6px;
        }

        .oxd-veh {
            flex: 0 0 auto;
            scroll-snap-align: start;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 14px 8px 8px;
            border-radius: 14px;
            border: 1px solid var(--oxd-border);
            background: #fff;
            cursor: pointer;
            transition: all .2s;
            text-align: left;
        }

        .oxd-veh:hover {
            border-color: color-mix(in srgb, var(--oxd-brand) 35%, white);
        }

        .oxd-veh.active {
            background: linear-gradient(135deg, var(--oxd-brand), var(--oxd-brand-2));
            border-color: transparent;
            box-shadow: 0 10px 20px -12px var(--oxd-brand);
        }

        .oxd-veh img {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            object-fit: cover;
            background: #f1f4f8;
        }

        .oxd-veh b {
            display: block;
            font-size: 13px;
            color: var(--oxd-ink);
            max-width: 130px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .oxd-veh small {
            font-size: 11.5px;
            color: var(--oxd-muted);
        }

        .oxd-veh.active b,
        .oxd-veh.active small {
            color: #fff;
        }

        .oxd-veh-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 14px;
            background: #f7f9fc;
            margin: 6px 0 12px;
        }

        .oxd-item {
            padding: 10px 4px;
        }

        .oxd-item+.oxd-item {
            border-top: 1px dashed var(--oxd-border);
        }

        .oxd-item-head {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13.5px;
        }

        .oxd-item-head span:first-child {
            font-weight: 600;
            color: #34465f;
        }

        /* ---------- charts ---------- */
        .oxd-chart-box {
            position: relative;
            height: 320px;
        }

        .oxd-chart-box canvas {
            height: 100% !important;
        }

        /* ---------- responsive ---------- */
        @media (max-width: 991.98px) {
            .oxd-hero-inner {
                max-width: 100%;
            }

            .oxd-hero-art {
                opacity: .35;
                width: 60%;
            }
        }

        @media (max-width: 575.98px) {
            .oxd-hero {
                padding: 20px 18px 46px;
                border-radius: 20px;
            }

            .oxd-hero-art {
                opacity: 1;
                width: 100%;
                height: 70px;
            }

            .oxd-hero-truck {
                width: 140px;
                right: 8px;
                bottom: 8px;
            }

            .oxd-hero-road {
                height: 16px;
            }

            .oxd-hero-actions a {
                flex: 1 1 calc(50% - 10px);
                justify-content: center;
            }

            .oxd .oxd-card-head {
                padding: 16px 16px 10px;
            }

            .oxd .oxd-card-body {
                padding: 4px 16px 16px;
            }

            .oxd-pay-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .oxd-chart-box {
                height: 260px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .oxd *,
            .oxd-hero * {
                animation: none !important;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxd">

                <!-- ================= Hero ================= -->
                <div class="oxd-hero">
                    <span class="oxd-bubble" style="width:18px;height:18px;left:46%;top:18%"></span>
                    <span class="oxd-bubble" style="width:10px;height:10px;left:55%;top:60%;animation-delay:-2s"></span>
                    <span class="oxd-bubble" style="width:26px;height:26px;left:92%;top:14%;animation-delay:-4s"></span>

                    <div class="oxd-hero-inner">
                        <span class="oxd-hello"><i class="ti ti-sun"></i> @{{ greeting }}, @{{ userName }}</span>
                        <h2>Here's how deliveries are going today</h2>
                        <p>@{{ todayLabel }} · @{{ loadedSalesmen }} of @{{ salesManList.length }} salesmen on route</p>
                        <div class="oxd-hero-actions">
                            <a href="{{ route('admin-order.index') }}" class="primary"><i class="ti ti-plus"></i> New
                                Order</a>
                            <a href="{{ route('admin-order-list') }}"><i class="ti ti-clipboard-list"></i> Orders</a>
                            @can('approve_load')
                                <a href="{{ route('approved-load.index') }}"><i class="ti ti-truck-loading"></i> Vehicle
                                    Load</a>
                            @endcan
                            @can('customers')
                                <a href="{{ route('customer.index') }}"><i class="ti ti-users"></i> Customers</a>
                            @endcan
                        </div>
                    </div>

                    <div class="oxd-hero-art" aria-hidden="true">
                        <div class="oxd-hero-road"></div>
                        <div class="oxd-hero-truck">
                            <svg viewBox="0 0 320 150" xmlns="http://www.w3.org/2000/svg">
                                <defs>
                                    <linearGradient id="oxdBottle" x1="0" x2="1">
                                        <stop offset="0" stop-color="#bfefff" />
                                        <stop offset=".55" stop-color="#4cbcff" />
                                        <stop offset="1" stop-color="#1d8be0" />
                                    </linearGradient>
                                </defs>
                                <!-- truck faces left (driving toward the text) -->
                                <g transform="translate(320,0) scale(-1,1)">
                                    <rect x="8" y="98" width="200" height="14" rx="3" fill="#ffffff" opacity=".95" />
                                    <rect x="10" y="40" width="6" height="60" rx="2" fill="#ffffff" opacity=".9" />
                                    <rect x="200" y="40" width="6" height="60" rx="2" fill="#ffffff" opacity=".9" />
                                    <g fill="url(#oxdBottle)">
                                        <rect x="22" y="72" width="34" height="26" rx="8" />
                                        <rect x="60" y="72" width="34" height="26" rx="8" />
                                        <rect x="98" y="72" width="34" height="26" rx="8" />
                                        <rect x="136" y="72" width="34" height="26" rx="8" />
                                        <rect x="166" y="72" width="30" height="26" rx="8" />
                                        <rect x="40" y="42" width="34" height="26" rx="8" />
                                        <rect x="80" y="42" width="34" height="26" rx="8" />
                                        <rect x="120" y="42" width="34" height="26" rx="8" />
                                        <rect x="158" y="42" width="34" height="26" rx="8" />
                                    </g>
                                    <g fill="#0a6cc9">
                                        <rect x="33" y="66" width="12" height="7" rx="2" />
                                        <rect x="71" y="66" width="12" height="7" rx="2" />
                                        <rect x="109" y="66" width="12" height="7" rx="2" />
                                        <rect x="147" y="66" width="12" height="7" rx="2" />
                                        <rect x="51" y="36" width="12" height="7" rx="2" />
                                        <rect x="91" y="36" width="12" height="7" rx="2" />
                                        <rect x="131" y="36" width="12" height="7" rx="2" />
                                        <rect x="169" y="36" width="12" height="7" rx="2" />
                                    </g>
                                    <path d="M212 54 h46 c10 0 16 4 22 12 l22 28 c4 5 6 9 6 14 v10 c0 4 -3 6 -6 6 H212 Z"
                                        fill="#ffffff" />
                                    <path d="M226 64 h30 c6 0 10 2 14 7 l14 19 H226 Z" fill="#9fe0ff" />
                                    <rect x="212" y="100" width="98" height="8" fill="#c2185b" />
                                    <rect x="296" y="104" width="12" height="6" rx="2" fill="#ffd25a" />
                                    <g class="oxd-wheel">
                                        <circle cx="60" cy="122" r="18" fill="#1a2b3f" />
                                        <circle cx="60" cy="122" r="8" fill="#c8d6e5" />
                                        <rect x="58" y="106" width="4" height="32" rx="2" fill="#8094aa" />
                                    </g>
                                    <g class="oxd-wheel">
                                        <circle cx="160" cy="122" r="18" fill="#1a2b3f" />
                                        <circle cx="160" cy="122" r="8" fill="#c8d6e5" />
                                        <rect x="158" y="106" width="4" height="32" rx="2" fill="#8094aa" />
                                    </g>
                                    <g class="oxd-wheel">
                                        <circle cx="270" cy="122" r="18" fill="#1a2b3f" />
                                        <circle cx="270" cy="122" r="8" fill="#c8d6e5" />
                                        <rect x="268" y="106" width="4" height="32" rx="2" fill="#8094aa" />
                                    </g>
                                </g>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- ================= KPIs ================= -->
                <div class="row oxd-gap">
                    <div class="col-xl-3 col-sm-6" v-for="(k, i) in kpis" :key="k.label">
                        <a :href="k.href" class="oxd-kpi" :style="{ '--c': k.color, animationDelay: (i * 70) + 'ms' }">
                            <div class="oxd-kpi-top">
                                <span class="oxd-ico"><i :class="'ti ' + k.icon"></i></span>
                                <span class="oxd-badge">@{{ k.period }}</span>
                            </div>
                            <p class="oxd-kpi-label">@{{ k.label }}</p>
                            <h3 class="oxd-kpi-value"><small v-if="k.money">SR</small>@{{ k.value }}</h3>
                            <div class="oxd-kpi-foot">
                                <span class="dot"></span>@{{ k.hint }}
                                <i class="ti ti-arrow-up-right oxd-arrow"></i>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- ================= Today ================= -->
                <div class="row oxd-gap">
                    <div class="col-xl-8">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#0f9d63"><i class="ti ti-cash"></i></span>
                                    <span>Today's Collection<small>Sales split by payment method</small></span>
                                </h5>
                                <a href="{{ route('daily-sales-report.index') }}" class="oxd-badge oxd-card-link">
                                    <i class="ti ti-calendar-event"></i> Today <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <a href="{{ route('daily-sales-report.index') }}" class="oxd-today-total">
                                    <div>
                                        <span>Total sales today</span>
                                        <h3>SR @{{ money(todaySales.todayTotalSales) }}</h3>
                                    </div>
                                    <span class="oxd-badge"><i class="ti ti-receipt"></i> @{{ todayOrdersCount }}
                                        orders</span>
                                </a>
                                <div class="oxd-pay-grid">
                                    <a :href="p.href" class="oxd-pay" v-for="p in paymentTiles" :key="p.label"
                                        :style="{ '--c': p.color }">
                                        <div class="oxd-pay-head"><i :class="'ti ' + p.icon"></i>@{{ p.label }}</div>
                                        <div class="oxd-pay-val">SR @{{ money(p.value) }}</div>
                                        <div class="oxd-bar"><span :style="{ width: p.pct + '%' }"></span></div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#6a2fc9"><i class="ti ti-chart-donut"></i></span>
                                    <span>Payment Mix<small>Today</small></span>
                                </h5>
                                <a href="{{ route('customer-payment-report.index') }}" class="oxd-badge oxd-card-link">
                                    Payments <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div id="today-payments-chart"></div>
                                <div class="oxd-empty" v-if="!hasTodayPayments">
                                    <i class="ti ti-chart-pie-off"></i>No payments collected yet today
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= Team ================= -->
                <div class="row oxd-gap">
                    <div class="col-xl-7">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#1f8de8"><i class="ti ti-truck-delivery"></i></span>
                                    <span>Salesmen Today<small>Route status and stock left on vehicle</small></span>
                                </h5>
                                <a href="{{ route('employee.index') }}" class="oxd-badge oxd-card-link">
                                    <span class="oxd-pill on" style="padding:0;background:none">●</span>@{{ loadedSalesmen }} on
                                    route <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div class="oxd-scroll">
                                    <div class="oxd-row" v-for="(s, index) in salesManList" :key="'s' + index">
                                        <span class="oxd-avatar" :style="{ '--c': palette(index) }">
                                            @{{ initials(s.name) }}
                                            <span class="st"
                                                :style="{ background: s.today_opened_vehicle_load_stocks ? '#22c55e' : '#e11d48' }"></span>
                                        </span>
                                        <div class="oxd-row-main">
                                            <div class="oxd-row-title">@{{ s.name }}</div>
                                            <div class="oxd-row-sub" v-if="s.today_opened_vehicle_load_stocks">
                                                Stock left @{{ s.total_available_quantity || 0 }} /
                                                @{{ s.total_vehicle_quantity || 0 }}
                                                <div class="oxd-bar" style="--c:#1f8de8;max-width:220px">
                                                    <span
                                                        :style="{ width: soldPct(s.total_available_quantity, s.total_vehicle_quantity) + '%' }"></span>
                                                </div>
                                            </div>
                                            <div class="oxd-row-sub" v-else>Vehicle not loaded today</div>
                                        </div>
                                        <div class="oxd-row-end">
                                            <div class="oxd-amount">SR @{{ money(s.today_sales_amount) }}</div>
                                            <span class="oxd-pill"
                                                :class="s.today_opened_vehicle_load_stocks ? 'on' : 'off'">
                                                @{{ s.today_opened_vehicle_load_stocks ? 'On route' : 'Idle' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="oxd-empty" v-if="!salesManList.length">
                                        <i class="ti ti-user-off"></i>No salesmen found
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-5">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#c2185b"><i class="ti ti-award"></i></span>
                                    <span>Employee Commission<small>Total earned</small></span>
                                </h5>
                                <a href="{{ route('commission.index') }}" class="oxd-badge oxd-card-link">
                                    View all <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div class="oxd-scroll">
                                    <div class="oxd-row" v-for="(e, index) in EmployeeCommission" :key="'e' + index">
                                        <span class="oxd-avatar"
                                            :style="{ '--c': palette(index + 3) }">@{{ initials(e.username) }}</span>
                                        <div class="oxd-row-main">
                                            <div class="oxd-row-title">@{{ e.username }}</div>
                                            <div class="oxd-bar" style="--c:#c2185b;max-width:200px">
                                                <span :style="{ width: commissionPct(e.total_commission) + '%' }"></span>
                                            </div>
                                        </div>
                                        <div class="oxd-row-end">
                                            <div class="oxd-amount">SR @{{ money(e.total_commission) }}</div>
                                        </div>
                                    </div>
                                    <div class="oxd-empty" v-if="!EmployeeCommission.length">
                                        <i class="ti ti-users"></i>No employees found
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= Stock ================= -->
                <h4 class="oxd-section-title"><i class="ti ti-packages" style="color:#c2185b"></i> Stock</h4>
                <div class="row oxd-gap">
                    <div class="col-xl-6">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#f59e0b"><i class="ti ti-building-warehouse"></i></span>
                                    <span>Godown Stock<small>@{{ godownStockList.length }} products</small></span>
                                </h5>
                                <a href="{{ route('original-stock-report.index') }}" class="oxd-badge oxd-card-link">
                                    Stock report <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div class="oxd-scroll" style="max-height:420px">
                                    <div class="oxd-row" v-for="(stock, index) in godownStockList" :key="'g' + index">
                                        <span class="oxd-avatar" :style="{ '--c': '#29a8ff' }"><i
                                                class="ti ti-droplet"></i></span>
                                        <div class="oxd-row-main">
                                            <div class="oxd-row-title">@{{ stock.product_name }}</div>
                                            <div class="oxd-bar" style="--c:#29a8ff">
                                                <span :style="{ width: stockPct(stock.total_stock) + '%' }"></span>
                                            </div>
                                        </div>
                                        <div class="oxd-row-end">
                                            <div class="oxd-amount">@{{ stock.total_stock }} <small
                                                    class="text-muted fw-semibold">@{{ stock.uom }}</small></div>
                                            <span class="oxd-pill low" v-if="Number(stock.total_stock) < 100">Low
                                                stock</span>
                                        </div>
                                    </div>
                                    <div class="oxd-empty" v-if="!godownStockList.length">
                                        <i class="ti ti-box-off"></i>No stock data
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-6">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#6a2fc9"><i class="ti ti-truck"></i></span>
                                    <span>Vehicle Stock<small>Sold / loaded per product</small></span>
                                </h5>
                                <a href="{{ route('approved-load.index') }}" class="oxd-badge oxd-card-link">
                                    Vehicle loads <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div class="oxd-vehicles">
                                    <button type="button" class="oxd-veh" v-for="(s, index) in vehicleStockList"
                                        :key="'v' + s.id" :class="{ active: index === activeVehicle }"
                                        @click="activeVehicle = index">
                                        <img :src="avatarUrl(s.profile_image)" alt="">
                                        <span>
                                            <b>@{{ s.name }}</b>
                                            <small>@{{ vehicleName(s) }}</small>
                                        </span>
                                    </button>
                                </div>

                                <div v-if="currentVehicle">
                                    <div v-if="currentVehicle.today_opened_vehicle_load_stocks">
                                        <div class="oxd-veh-info">
                                            <span class="oxd-badge"><i class="ti ti-user"></i>
                                                @{{ currentVehicle.name }}</span>
                                            <span class="oxd-badge" style="background:#f3edff;color:#6a2fc9"><i
                                                    class="ti ti-truck"></i>
                                                @{{ currentVehicle.today_opened_vehicle_load_stocks.v_stock_code }}</span>
                                        </div>
                                        <div class="oxd-scroll" style="max-height:300px">
                                            <div class="oxd-item"
                                                v-for="item in currentVehicle.today_opened_vehicle_load_stocks.vehicle_load_stock_items"
                                                :key="item.id">
                                                <div class="oxd-item-head">
                                                    <span>@{{ item.product ? item.product.product_name : 'N/A' }}</span>
                                                    <span class="fw-bold">
                                                        <span
                                                            :class="item.available_qty === 0 ? 'text-success' : 'text-danger'">@{{ item.total_qty - item.available_qty }}</span>
                                                        / <span class="text-success">@{{ item.total_qty }}</span>
                                                    </span>
                                                </div>
                                                <div class="oxd-bar" style="--c:#6a2fc9">
                                                    <span
                                                        :style="{ width: soldPct(item.available_qty, item.total_qty) + '%' }"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div v-else class="oxd-empty">
                                        <img width="120" src="{{ asset('assets/img/empty.png') }}" alt="">
                                        <p class="mb-0 mt-2">No vehicle stock loaded today</p>
                                    </div>
                                </div>
                                <div class="oxd-empty" v-else>
                                    <i class="ti ti-truck-off"></i>No vehicles found
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= Charts ================= -->
                <h4 class="oxd-section-title"><i class="ti ti-chart-line" style="color:#1f8de8"></i> Analytics</h4>
                <div class="row oxd-gap">
                    <div class="col-12">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#0f9d63"><i class="ti ti-trending-up"></i></span>
                                    <span>Monthly Sales<small>This year</small></span>
                                </h5>
                                <a href="{{ route('sales-report.index') }}" class="oxd-badge oxd-card-link">
                                    Sales report <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div class="oxd-chart-box"><canvas id="chart-line"></canvas></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-7">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#1f8de8"><i class="ti ti-chart-bar"></i></span>
                                    <span>Weekly Sales<small>This week, by day</small></span>
                                </h5>
                                <a href="{{ route('daily-sales-report.index') }}" class="oxd-badge oxd-card-link">
                                    Daily report <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div id="weekly-sales-chart"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-5">
                        <div class="oxd-card">
                            <div class="oxd-card-head">
                                <h5 class="oxd-card-title">
                                    <span class="oxd-ico" style="--c:#c2185b"><i class="ti ti-chart-donut-3"></i></span>
                                    <span>Monthly Payments<small>This month by method</small></span>
                                </h5>
                                <a href="{{ route('customer-payment-report.index') }}" class="oxd-badge oxd-card-link">
                                    Payment report <i class="ti ti-arrow-up-right"></i>
                                </a>
                            </div>
                            <div class="oxd-card-body">
                                <div id="yearly-sales-chart"></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        var app = new Vue({
            el: '#app',
            data: {
                base_url: "{{ url('/') }}",
                userName: 'Admin',
                activeVehicle: 0,

                salesManList: [],
                godownStockList: [],
                EmployeeCommission: [],
                vehicleStockList: [],

                currentMonthSales: 0,
                currentMonthCustomers: 0,
                todayOrdersCount: 0,
                newCustomers: 0,

                totalAdvanceAmount: 0,
                totalAdvanceWalletAmount: 0,
                totalOutstandingWalletAmount: 0,
                todayWalletRechargeAmount: 0,
                todayCreditPaymentAmount: 0,
                totalOutstandingAmount: 0,
                totalAdvancedCreditAmount: 0,
                totalOutstandingCreditAmount: 0,

                todaySales: {},
                todaySalesReturnData: {},
            },

            computed: {
                greeting() {
                    const h = new Date().getHours();
                    return h < 12 ? 'Good morning' : (h < 17 ? 'Good afternoon' : 'Good evening');
                },
                todayLabel() {
                    return new Date().toLocaleDateString(undefined, {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                },
                loadedSalesmen() {
                    return this.salesManList.filter(s => s.today_opened_vehicle_load_stocks).length;
                },
                kpis() {
                    return [{
                            label: 'Total Sales',
                            period: 'This month',
                            value: this.money(this.currentMonthSales),
                            money: true,
                            icon: 'ti-currency-dollar',
                            color: '#c2185b',
                            hint: 'Revenue this month',
                            href: '{{ route('sales-report.index') }}'
                        },
                        {
                            label: 'Total Customers',
                            period: 'This month',
                            value: this.currentMonthCustomers,
                            icon: 'ti-users',
                            color: '#0f9d63',
                            hint: 'Customers this month',
                            href: '{{ route('customer.index') }}'
                        },
                        {
                            label: 'Number of Sales',
                            period: 'Today',
                            value: this.todayOrdersCount,
                            icon: 'ti-shopping-bag',
                            color: '#1f8de8',
                            hint: 'Orders placed today',
                            href: '{{ route('admin-order-list') }}'
                        },
                        {
                            label: 'New Customers',
                            period: 'Today',
                            value: this.newCustomers,
                            icon: 'ti-user-plus',
                            color: '#f59e0b',
                            hint: 'Joined today',
                            href: '{{ route('customer.index') }}'
                        },
                    ];
                },
                paymentTiles() {
                    const t = this.todaySales || {};
                    const tiles = [{
                            label: 'Cash',
                            value: t.todayCashSales,
                            color: '#0d6efd',
                            icon: 'ti-cash',
                            href: '{{ route('customer-payment-report.index') }}'
                        },
                        {
                            label: 'Alrajhi (Bank)',
                            value: t.todayBankTransferAlrajhi,
                            color: '#7e57c2',
                            icon: 'ti-building-bank',
                            href: '{{ route('customer-payment-report.index') }}'
                        },
                        {
                            label: 'SAB (Bank)',
                            value: t.todayBankTransferSab,
                            color: '#17a2b8',
                            icon: 'ti-building-bank',
                            href: '{{ route('customer-payment-report.index') }}'
                        },
                        {
                            label: 'Alrajhi (POS)',
                            value: t.todayPosAlrajhis,
                            color: '#0891b2',
                            icon: 'ti-credit-card',
                            href: '{{ route('customer-payment-report.index') }}'
                        },
                        {
                            label: 'SAB (POS)',
                            value: t.todayPosSab,
                            color: '#198754',
                            icon: 'ti-credit-card',
                            href: '{{ route('customer-payment-report.index') }}'
                        },
                        {
                            label: 'Credit',
                            value: t.todayCreditSales,
                            color: '#c2185b',
                            icon: 'ti-file-invoice',
                            href: '{{ route('customer-credit-report.index') }}'
                        },
                        {
                            label: 'Return',
                            value: t.todaySalesReturn,
                            color: '#f97316',
                            icon: 'ti-arrow-back-up',
                            href: '{{ route('sales-return.index') }}'
                        },
                    ];
                    const total = parseFloat(t.todayTotalSales) || tiles.reduce((a, b) => a + (parseFloat(b.value) || 0), 0);
                    return tiles.map(x => Object.assign(x, {
                        pct: total ? Math.min(100, ((parseFloat(x.value) || 0) / total) * 100) : 0
                    }));
                },
                hasTodayPayments() {
                    return this.paymentTiles.some(p => p.label !== 'Return' && parseFloat(p.value) > 0);
                },
                maxStock() {
                    return Math.max(1, ...this.godownStockList.map(s => Number(s.total_stock) || 0));
                },
                maxCommission() {
                    return Math.max(1, ...this.EmployeeCommission.map(e => Number(e.total_commission) || 0));
                },
                currentVehicle() {
                    return this.vehicleStockList[this.activeVehicle] || null;
                },
            },

            mounted() {
                this.getLoggedUserInfo();
                this.getDashboardData();
                this.getSalesManList();
                this.getGodownStockList();
                this.getVehicleStockList();
                this.getEmployeeCommission();
            },

            methods: {
                formatCurrency(value) {
                    if (!value) return '0.00';
                    return parseFloat(value).toFixed(2);
                },
                money(value) {
                    const n = parseFloat(value) || 0;
                    return n.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },
                initials(name) {
                    if (!name) return '?';
                    return String(name).trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
                },
                palette(i) {
                    const c = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    return c[i % c.length];
                },
                soldPct(available, total) {
                    const t = Number(total) || 0;
                    if (!t) return 0;
                    return Math.max(0, Math.min(100, ((t - (Number(available) || 0)) / t) * 100));
                },
                stockPct(v) {
                    return Math.max(2, ((Number(v) || 0) / this.maxStock) * 100);
                },
                commissionPct(v) {
                    return Math.max(2, ((Number(v) || 0) / this.maxCommission) * 100);
                },
                avatarUrl(img) {
                    return img ? this.base_url + '/storage/' + img : "{{ asset('assets/img/empty.png') }}";
                },
                vehicleName(s) {
                    const l = s.today_opened_vehicle_load_stocks;
                    return l && l.vehicle ? l.vehicle.vehicle_name : 'No vehicle';
                },

                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.userName = user.data.name || 'Admin';
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === "superadmin") {
                            $('#user_type').text('Super Admin');
                        } else if (user.data.user_type === "sales_head") {
                            $('#user_type').text('Sales Head');
                        } else {
                            $('#user_type').text('Employee');
                        }

                        let userImage = user.data.user_image;
                        const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                        const userImageUrl = userImage ? this.base_url + '/storage/' + userImage : defaultImg;
                        $('#user_image').attr('src', userImageUrl);
                        $('#user_image_header').attr('src', userImageUrl);
                    }
                },

                getDashboardData() {
                    axios.get('/api/get-dashboard-data')
                        .then(response => {
                            if (response.data.code === 0) {
                                const d = response.data.data;
                                this.processCountData(d.processedCountData);
                                this.initMonthlyGraph(d.monthlySalesData);
                                this.initWeeklySalesGraph(d.weeklySalesData);
                                this.$nextTick(() => {
                                    if (this.hasTodayPayments) {
                                        this.initTodayPaymentsChart(d.processedCountData.todaySales || {});
                                    }
                                });
                                this.initYearPie(d.monthlyPaymentSales);
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching dashboard data:', error);
                        });
                },
                getEmployeeCommission() {
                    axios.get('/api/employee-commission-list', {
                            params: {
                                platform: 'api'
                            }
                        })
                        .then(response => {
                            if (response.data.status === 'success') {
                                this.EmployeeCommission = response.data.data;
                            }
                        })
                        .catch(error => console.log(error));
                },
                getVehicleStockList() {
                    axios.get('/api/vehicle-stock-list', {
                            params: {
                                platform: 'api'
                            }
                        })
                        .then(response => {
                            if (response.data.code === 0) {
                                this.vehicleStockList = response.data.data;
                            }
                        })
                        .catch(error => console.log(error));
                },
                getSalesManList() {
                    axios.get('/api/sales-man-list-main', {
                            params: {
                                platform: 'api'
                            }
                        })
                        .then(response => {
                            this.salesManList = response.data.data || [];
                        })
                        .catch(error => console.log(error));
                },
                getGodownStockList() {
                    axios.get('/api/godown-stock-list', {
                            params: {
                                platform: 'api'
                            }
                        })
                        .then(response => {
                            this.godownStockList = response.data.data || [];
                        })
                        .catch(error => console.log(error));
                },

                processCountData(data) {
                    data = data || {};
                    this.currentMonthSales = data.currentMonthSales || 0;
                    this.currentMonthCustomers = data.currentMonthCustomers || 0;
                    this.todayOrdersCount = data.todayOrdersCount || 0;
                    this.newCustomers = data.newCustomers || 0;

                    this.totalAdvanceAmount = data.totalAdvanceAmount || 0;
                    this.totalAdvanceWalletAmount = data.totalAdvanceWalletAmount || 0;
                    this.totalOutstandingWalletAmount = data.totalOutstandingWalletAmount || 0;
                    this.todayWalletRechargeAmount = data.todayWalletRechargeAmount || 0;
                    this.todayCreditPaymentAmount = data.todayCreditPaymentAmount || 0;
                    this.totalOutstandingAmount = data.totalOutstandingAmount || 0;
                    this.totalAdvancedCreditAmount = data.totalAdvancedCreditAmount || 0;
                    this.totalOutstandingCreditAmount = data.totalOutstandingCreditAmount || 0;
                    this.todaySalesReturnData = data.todaySalesReturnData || {};
                    this.todaySales = data.todaySales || {};
                },

                donutOptions(series, labels, colors) {
                    return {
                        series: series,
                        labels: labels,
                        colors: colors,
                        chart: {
                            type: 'donut',
                            height: 330,
                            fontFamily: 'inherit',
                            animations: {
                                enabled: true,
                                speed: 700
                            }
                        },
                        stroke: {
                            width: 3,
                            colors: ['#fff']
                        },
                        plotOptions: {
                            pie: {
                                startAngle: -90,
                                endAngle: 270,
                                donut: {
                                    size: '68%',
                                    labels: {
                                        show: true,
                                        value: {
                                            fontSize: '18px',
                                            fontWeight: 800,
                                            formatter: v => 'SR ' + this.money(v)
                                        },
                                        total: {
                                            show: true,
                                            label: 'Total',
                                            color: '#7a8aa0',
                                            formatter: w => 'SR ' + this.money(w.globals.seriesTotals
                                                .reduce((a, b) => a + b, 0))
                                        }
                                    }
                                }
                            }
                        },
                        dataLabels: {
                            enabled: false
                        },
                        legend: {
                            position: 'bottom',
                            fontSize: '12px',
                            markers: {
                                size: 6
                            },
                            itemMargin: {
                                horizontal: 8,
                                vertical: 4
                            }
                        },
                        tooltip: {
                            y: {
                                formatter: v => 'SR ' + this.money(v)
                            }
                        },
                    };
                },

                initTodayPaymentsChart(data) {
                    const n = v => parseFloat(v) || 0;
                    const options = this.donutOptions(
                        [n(data.todayCashSales), n(data.todayBankTransferAlrajhi), n(data.todayBankTransferSab),
                            n(data.todayPosAlrajhis), n(data.todayPosSab), n(data.todayCreditSales)
                        ],
                        ['Cash', 'Alrajhi (Bank)', 'SAB (Bank)', 'Alrajhi (POS)', 'SAB (POS)', 'Credit'],
                        ['#0d6efd', '#7e57c2', '#17a2b8', '#0891b2', '#198754', '#c2185b']
                    );
                    new ApexCharts(document.querySelector("#today-payments-chart"), options).render();
                },

                initYearPie(data) {
                    data = data || {};
                    const n = v => parseFloat(v) || 0;
                    const options = this.donutOptions(
                        [n(data.monthlyCashSales), n(data.monthlyBankTransferAlrajhi), n(data
                            .monthlyBankTransferSab), n(data.monthlyPosAlrajhis), n(data.monthlyPosSab)],
                        ['Cash', 'Alrajhi (Bank)', 'SAB (Bank)', 'Alrajhi (POS)', 'SAB (POS)'],
                        ['#c2185b', '#7e57c2', '#17a2b8', '#f59e0b', '#198754']
                    );
                    new ApexCharts(document.querySelector("#yearly-sales-chart"), options).render();
                },

                initMonthlyGraph(data) {
                    const canvas = document.getElementById("chart-line");
                    const ctx = canvas.getContext("2d");
                    const gradient = ctx.createLinearGradient(0, 0, 0, 300);
                    gradient.addColorStop(0, 'rgba(194, 24, 91, .28)');
                    gradient.addColorStop(1, 'rgba(194, 24, 91, 0)');

                    new Chart(ctx, {
                        type: "line",
                        data: {
                            datasets: [{
                                label: "Sales",
                                tension: .4,
                                borderWidth: 3,
                                pointRadius: 4,
                                pointHoverRadius: 7,
                                pointBackgroundColor: "#fff",
                                pointBorderColor: "#c2185b",
                                pointBorderWidth: 2,
                                borderColor: "#c2185b",
                                backgroundColor: gradient,
                                fill: true,
                                data: data,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                tooltip: {
                                    backgroundColor: '#14233a',
                                    padding: 12,
                                    cornerRadius: 10,
                                    displayColors: false,
                                    callbacks: {
                                        label: c => 'SR ' + app.money(c.parsed.y)
                                    }
                                }
                            },
                            interaction: {
                                intersect: false,
                                mode: 'index'
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    border: {
                                        display: false,
                                        dash: [4, 4]
                                    },
                                    grid: {
                                        color: '#edf1f6',
                                        drawTicks: false
                                    },
                                    ticks: {
                                        color: '#7a8aa0',
                                        padding: 10
                                    }
                                },
                                x: {
                                    border: {
                                        display: false
                                    },
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: '#7a8aa0',
                                        padding: 10
                                    }
                                },
                            },
                        },
                    });
                },

                initWeeklySalesGraph(data) {
                    const options = {
                        series: [{
                            name: "Sales",
                            data: data
                        }],
                        chart: {
                            type: 'bar',
                            height: 330,
                            fontFamily: 'inherit',
                            toolbar: {
                                show: false
                            }
                        },
                        plotOptions: {
                            bar: {
                                borderRadius: 8,
                                borderRadiusApplication: 'end',
                                columnWidth: '45%',
                            }
                        },
                        dataLabels: {
                            enabled: false
                        },
                        fill: {
                            type: 'gradient',
                            gradient: {
                                type: 'vertical',
                                gradientToColors: ['#5fd4ff'],
                                stops: [0, 100]
                            }
                        },
                        colors: ['#1f8de8'],
                        grid: {
                            borderColor: '#edf1f6',
                            strokeDashArray: 4
                        },
                        xaxis: {
                            type: 'category',
                            axisBorder: {
                                show: false
                            },
                            axisTicks: {
                                show: false
                            },
                            labels: {
                                style: {
                                    colors: '#7a8aa0'
                                }
                            }
                        },
                        yaxis: {
                            labels: {
                                style: {
                                    colors: '#7a8aa0'
                                },
                                formatter: v => Math.round(v).toLocaleString()
                            }
                        },
                        tooltip: {
                            y: {
                                formatter: v => 'SR ' + this.money(v)
                            }
                        },
                    };
                    new ApexCharts(document.querySelector("#weekly-sales-chart"), options).render();
                },
            },
        });
    </script>
@endsection
