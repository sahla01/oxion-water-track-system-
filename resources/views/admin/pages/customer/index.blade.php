@extends('admin.layout.base')

@section('main-content')
    <style>
        /* Highest priority z-index */
        .swal2-container {
            z-index: 99999 !important;
        }

        /* ================= Customers page (oxc-) ================= */
        .oxc {
            --oxc-brand: #c2185b;
            --oxc-brand-2: #ff4f8b;
            --oxc-water: #1f8de8;
            --oxc-ink: #14233a;
            --oxc-muted: #7a8aa0;
            --oxc-border: #e8eef5;
        }

        .oxc-anim {
            animation: oxcUp .5s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes oxcUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        /* header actions */
        .oxc .page-header .oxc-sub {
            margin: 4px 0 0 52px;
            font-size: 13px;
            color: var(--oxc-muted);
        }

        .oxc-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .oxc-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 42px;
            padding: 0 18px;
            border-radius: 12px;
            border: 1px solid transparent;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: transform .15s, box-shadow .2s, background .2s, color .2s;
        }

        .oxc-btn i {
            font-size: 18px;
        }

        .oxc-btn:hover {
            transform: translateY(-1px);
        }

        .oxc-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxc-brand), var(--oxc-brand-2));
            box-shadow: 0 10px 20px -10px rgba(194, 24, 91, .8);
        }

        .oxc-btn-primary:hover {
            color: #fff;
            box-shadow: 0 14px 24px -10px rgba(194, 24, 91, .9);
        }

        .oxc-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxc-border);
        }

        .oxc-btn-light:hover {
            color: var(--oxc-brand);
            border-color: rgba(194, 24, 91, .3);
        }

        .oxc-btn-soft {
            color: #4a5d78;
            background: #f3f6fa;
        }

        .oxc-btn-soft:hover {
            color: var(--oxc-ink);
            background: #e9eef5;
        }

        .oxc .dropdown-menu {
            border: 1px solid var(--oxc-border);
            border-radius: 14px;
            padding: 6px;
            box-shadow: 0 20px 40px -16px rgba(20, 35, 58, .3);
        }

        .oxc .dropdown-menu ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .oxc .dropdown-item {
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .oxc .dropdown-item i {
            font-size: 18px;
        }

        /* stat cards */
        .oxc-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .oxc-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid var(--oxc-border);
            box-shadow: 0 12px 30px -24px rgba(20, 35, 58, .45);
        }

        .oxc-stat::after {
            content: "";
            position: absolute;
            right: -40px;
            top: -50px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxc-stat-ico {
            width: 46px;
            height: 46px;
            flex: 0 0 auto;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white));
            box-shadow: 0 10px 18px -10px var(--c);
        }

        .oxc-stat div>span {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--oxc-muted);
        }

        .oxc-stat div>b {
            display: block;
            font-size: 22px;
            font-weight: 800;
            color: var(--oxc-ink);
            line-height: 1.2;
        }

        /* panel */
        .oxc-panel {
            background: #fff;
            border: 1px solid var(--oxc-border);
            border-radius: 20px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
            margin-bottom: 24px;
        }

        .oxc-toolbar {
            padding: 18px 20px;
            border-bottom: 1px solid var(--oxc-border);
        }

        .oxc-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .oxc-search {
            position: relative;
            flex: 1 1 320px;
            min-width: 0;
        }

        .oxc-search i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 19px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxc-search input {
            width: 100%;
            height: 46px;
            padding: 0 16px 0 46px;
            border-radius: 14px;
            border: 1.5px solid var(--oxc-border);
            background: #f8fafd;
            font-size: 14.5px;
            color: var(--oxc-ink);
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .oxc-search input:focus {
            background: #fff;
            border-color: var(--oxc-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxc-seg {
            display: inline-flex;
            padding: 4px;
            border-radius: 14px;
            background: #f3f6fa;
            border: 1px solid var(--oxc-border);
        }

        .oxc-seg button {
            height: 38px;
            padding: 0 14px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            font-size: 13.5px;
            font-weight: 600;
            color: #5a6d87;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
            transition: all .2s;
        }

        .oxc-seg button.active {
            color: var(--oxc-brand);
            background: #fff;
            box-shadow: 0 4px 12px -6px rgba(20, 35, 58, .3);
        }

        .oxc-filter-count {
            min-width: 20px;
            height: 20px;
            padding: 0 6px;
            border-radius: 999px;
            background: var(--oxc-brand);
            color: #fff;
            font-size: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxc-more {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 16px;
            padding: 16px;
            border-radius: 16px;
            background: #f8fafd;
            border: 1px dashed #dbe4ef;
            animation: oxcUp .3s ease both;
        }

        .oxc-more label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #4a5d78;
            margin-bottom: 6px;
        }

        .oxc-more .form-control,
        .oxc-more .form-select {
            height: 42px;
            border-radius: 12px;
            border-color: var(--oxc-border);
        }

        .oxc-more-actions {
            grid-column: 1 / -1;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        /* table */
        .oxc-table-wrap {
            padding: 6px 12px 0;
            overflow-x: auto;
        }

        .oxc-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxc-table thead th {
            position: sticky;
            top: 0;
            background: #fff;
            padding: 14px 12px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--oxc-muted);
            border-bottom: 1px solid var(--oxc-border);
            white-space: nowrap;
        }

        .oxc-table tbody td {
            padding: 12px;
            font-size: 14px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxc-border);
            vertical-align: middle;
        }

        .oxc-table tbody tr {
            transition: background .15s;
            animation: oxcUp .4s ease both;
        }

        .oxc-table tbody tr:hover {
            background: #f9fbfe;
        }

        .oxc-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .oxc-num {
            color: #a0afc2;
            font-weight: 600;
            font-size: 13px;
        }

        .oxc-cust {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 220px;
        }

        .oxc-avatar {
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
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }

        .oxc-cust-name {
            font-weight: 700;
            color: var(--oxc-ink);
            line-height: 1.3;
        }

        .oxc-code {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 3px;
            padding: 2px 8px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--oxc-water);
            background: #eaf4fe;
            text-decoration: none;
            transition: all .2s;
        }

        .oxc-code:hover {
            color: #fff;
            background: var(--oxc-water);
        }

        .oxc-phone {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #34465f;
            white-space: nowrap;
        }

        .oxc-phone i {
            color: #0f9d63;
            font-size: 16px;
        }

        .oxc-phone:hover {
            color: var(--oxc-brand);
        }

        .oxc-emp {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px 4px 4px;
            border-radius: 999px;
            background: #f3f6fa;
            font-size: 13px;
            font-weight: 600;
            color: #4a5d78;
            white-space: nowrap;
        }

        .oxc-emp i {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            color: #6a2fc9;
        }

        .oxc-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .oxc-status::before {
            content: "";
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .oxc-status.on {
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxc-status.off {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxc-row-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            justify-content: flex-end;
        }

        .oxc-chip-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 12px;
            border-radius: 10px;
            border: 1px solid rgba(194, 24, 91, .25);
            background: #fff4f8;
            color: var(--oxc-brand);
            font-size: 12.5px;
            font-weight: 700;
            white-space: nowrap;
            transition: all .2s;
        }

        .oxc-chip-btn:hover {
            color: #fff;
            background: var(--oxc-brand);
            border-color: var(--oxc-brand);
        }

        .oxc-icon-btn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1px solid var(--oxc-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            transition: all .2s;
        }

        .oxc-icon-btn:hover {
            color: #fff;
            background: var(--oxc-water);
            border-color: var(--oxc-water);
        }

        /* mobile cards */
        .oxc-cards {
            display: none;
            padding: 12px;
            gap: 12px;
        }

        .oxc-card {
            padding: 14px;
            border-radius: 16px;
            border: 1px solid var(--oxc-border);
            background: #fff;
            animation: oxcUp .4s ease both;
        }

        .oxc-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .oxc-card-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin: 12px 0;
            padding: 10px 12px;
            border-radius: 12px;
            background: #f8fafd;
            font-size: 13px;
        }

        .oxc-card-meta small {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--oxc-muted);
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .oxc-card-meta b {
            font-weight: 600;
            color: #34465f;
            word-break: break-word;
        }

        .oxc-card .oxc-row-actions {
            justify-content: stretch;
        }

        .oxc-card .oxc-chip-btn {
            flex: 1;
            justify-content: center;
            height: 38px;
        }

        .oxc-card .oxc-icon-btn {
            width: 38px;
            height: 38px;
        }

        /* skeleton + empty */
        .oxc-skel {
            height: 14px;
            border-radius: 8px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxcShimmer 1.2s linear infinite;
        }

        @keyframes oxcShimmer {
            to {
                background-position: -200% 0;
            }
        }

        .oxc-empty {
            text-align: center;
            padding: 48px 16px;
            color: var(--oxc-muted);
        }

        .oxc-empty .oxc-empty-ico {
            width: 72px;
            height: 72px;
            margin: 0 auto 12px;
            border-radius: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            color: var(--oxc-brand);
            background: #fff0f5;
        }

        .oxc-empty h6 {
            font-size: 16px;
            font-weight: 700;
            color: var(--oxc-ink);
            margin-bottom: 4px;
        }

        /* footer / pagination */
        .oxc-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 20px 18px;
            border-top: 1px solid var(--oxc-border);
        }

        .oxc-foot-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--oxc-muted);
            flex-wrap: wrap;
        }

        .oxc-foot-info b {
            color: var(--oxc-ink);
        }

        .oxc-foot-info select {
            height: 34px;
            border-radius: 10px;
            border: 1px solid var(--oxc-border);
            padding: 0 8px;
            font-size: 13px;
            color: #34465f;
            background: #fff;
        }

        .oxc-pager {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .oxc-pager a {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: 10px;
            border: 1px solid var(--oxc-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all .2s;
        }

        .oxc-pager a:hover {
            color: var(--oxc-brand);
            border-color: rgba(194, 24, 91, .35);
        }

        .oxc-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxc-brand), var(--oxc-brand-2));
            box-shadow: 0 8px 16px -8px rgba(194, 24, 91, .8);
        }

        /* responsive */
        @media (max-width: 1199.98px) {
            .oxc-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .oxc-more {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .oxc-table-wrap {
                display: none;
            }

            .oxc-cards {
                display: grid;
            }

            .oxc .page-header .oxc-sub {
                margin-left: 0;
            }

            .oxc-actions {
                justify-content: stretch;
                margin-top: 12px;
            }

            .oxc-actions>* {
                flex: 1 1 auto;
            }

            .oxc-actions .oxc-btn {
                width: 100%;
            }

            .oxc-seg {
                flex: 1 1 auto;
            }

            .oxc-seg button {
                flex: 1;
                justify-content: center;
            }

            .oxc-foot {
                justify-content: center;
            }
        }

        @media (max-width: 575.98px) {
            .oxc-stats {
                gap: 10px;
            }

            .oxc-stat {
                padding: 12px;
                gap: 10px;
            }

            .oxc-stat-ico {
                width: 38px;
                height: 38px;
                font-size: 18px;
                border-radius: 12px;
            }

            .oxc-stat b {
                font-size: 18px;
            }

            .oxc-more {
                grid-template-columns: 1fr;
                padding: 12px;
            }

            .oxc-more-actions .oxc-btn {
                flex: 1;
            }

            .oxc-toolbar {
                padding: 14px;
            }

            .oxc-toolbar-row>.oxc-btn {
                flex: 1 1 auto;
            }
        }
    </style>
        <style>
            /* ============ Add / Edit customer modal (oxm-) ============ */
            .oxm .modal-dialog {
                max-width: 1080px;
            }

            .oxm .modal-content {
                border: 0;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
            }

            .oxm form {
                display: flex;
                flex-direction: column;
                flex: 1 1 auto;
                min-height: 0;
                overflow: hidden;
            }

            .oxm-head {
                position: relative;
                display: flex;
                align-items: center;
                gap: 14px;
                padding: 20px 24px;
                color: #fff;
                background:
                    radial-gradient(360px 160px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                    linear-gradient(120deg, #a3134c 0%, #c2185b 35%, #6a2fc9 75%, #1f8de8 100%);
                flex: 0 0 auto;
            }

            .oxm-head-ico {
                width: 48px;
                height: 48px;
                border-radius: 14px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                background: rgba(255, 255, 255, .18);
                border: 1px solid rgba(255, 255, 255, .3);
                flex: 0 0 auto;
            }

            .oxm-head h5 {
                margin: 0;
                color: #fff;
                font-size: 19px;
                font-weight: 800;
            }

            .oxm-head p {
                margin: 2px 0 0;
                font-size: 13px;
                opacity: .85;
            }

            .oxm-close {
                margin-left: auto;
                width: 38px;
                height: 38px;
                border-radius: 12px;
                border: 1px solid rgba(255, 255, 255, .3);
                background: rgba(255, 255, 255, .14);
                color: #fff;
                font-size: 18px;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: background .2s, transform .2s;
            }

            .oxm-close:hover {
                background: rgba(255, 255, 255, .28);
                transform: rotate(90deg);
            }

            /* section quick-nav */
            .oxm-nav {
                display: flex;
                gap: 8px;
                padding: 12px 24px;
                overflow-x: auto;
                background: #f8fafd;
                border-bottom: 1px solid #e8eef5;
                flex: 0 0 auto;
                scrollbar-width: none;
            }

            .oxm-nav::-webkit-scrollbar {
                display: none;
            }

            .oxm-nav button {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                height: 34px;
                padding: 0 14px;
                border-radius: 999px;
                border: 1px solid #e3eaf3;
                background: #fff;
                font-size: 13px;
                font-weight: 600;
                color: #4a5d78;
                white-space: nowrap;
                transition: all .2s;
            }

            .oxm-nav button i {
                font-size: 16px;
            }

            .oxm-nav button:hover,
            .oxm-nav button.active {
                color: #c2185b;
                border-color: rgba(194, 24, 91, .35);
                background: #fff4f8;
            }

            .oxm-body {
                flex: 1 1 auto;
                overflow-y: auto;
                padding: 20px 24px 8px;
                background: #f3f6fb;
                max-height: calc(100vh - 260px);
                scroll-behavior: smooth;
            }

            .oxm-sec {
                background: #fff;
                border: 1px solid #e8eef5;
                border-radius: 18px;
                padding: 18px 18px 6px;
                margin-bottom: 16px;
                scroll-margin-top: 12px;
            }

            .oxm-sec-head {
                display: flex;
                align-items: center;
                gap: 10px;
                margin-bottom: 14px;
            }

            .oxm-sec-head .ico {
                width: 34px;
                height: 34px;
                border-radius: 10px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                color: var(--c);
                background: color-mix(in srgb, var(--c) 12%, white);
            }

            .oxm-sec-head h6 {
                margin: 0;
                font-size: 15px;
                font-weight: 700;
                color: #14233a;
            }

            .oxm-sec-head small {
                display: block;
                font-size: 12px;
                color: #7a8aa0;
            }

            .oxm-field {
                margin-bottom: 14px;
            }

            .oxm-field label {
                display: block;
                font-size: 12.5px;
                font-weight: 600;
                color: #3a4d68;
                margin-bottom: 6px;
            }

            .oxm-field label .req {
                color: #e11d48;
            }

            .oxm-input {
                position: relative;
            }

            .oxm-input>i {
                position: absolute;
                left: 13px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 17px;
                color: #94a6bd;
                pointer-events: none;
                transition: color .2s;
                z-index: 1;
            }

            .oxm-input.top>i {
                top: 13px;
                transform: none;
            }

            .oxm .oxm-input .form-control,
            .oxm .oxm-input .form-select {
                min-height: 44px;
                border-radius: 12px;
                border: 1.5px solid #e3eaf3;
                background-color: #fbfdff;
                padding-left: 40px;
                font-size: 14px;
                color: #14233a;
                transition: border-color .2s, box-shadow .2s, background-color .2s;
            }

            .oxm .oxm-input textarea.form-control {
                padding-top: 10px;
                resize: vertical;
            }

            .oxm .oxm-input .form-control:focus,
            .oxm .oxm-input .form-select:focus {
                background-color: #fff;
                border-color: #c2185b;
                box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
            }

            .oxm .oxm-input:focus-within>i {
                color: #c2185b;
            }

            .oxm .oxm-input .form-control::placeholder {
                color: #a9b8ca;
            }

            .oxm .oxm-err {
                display: block;
                margin: 5px 0 0;
                font-size: 12px;
                color: #e11d48;
            }

            .oxm .oxm-input.invalid .form-control,
            .oxm .oxm-input.invalid .form-select {
                border-color: #f3a3b5;
                background-color: #fffafb;
            }

            /* status toggle */
            .oxm-status {
                display: inline-flex;
                padding: 4px;
                border-radius: 14px;
                background: #f3f6fa;
                border: 1px solid #e3eaf3;
                width: 100%;
            }

            .oxm-status input {
                display: none;
            }

            .oxm-status label {
                flex: 1;
                margin: 0 !important;
                height: 36px;
                border-radius: 10px;
                display: inline-flex !important;
                align-items: center;
                justify-content: center;
                gap: 6px;
                font-size: 13.5px;
                font-weight: 600;
                color: #6b7f99;
                cursor: pointer;
                transition: all .2s;
            }

            .oxm-status input:checked+label.on {
                color: #0f9d63;
                background: #fff;
                box-shadow: 0 4px 12px -6px rgba(15, 157, 99, .5);
            }

            .oxm-status input:checked+label.off {
                color: #e11d48;
                background: #fff;
                box-shadow: 0 4px 12px -6px rgba(225, 29, 72, .5);
            }

            .oxm-loc-btn {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                height: 32px;
                padding: 0 12px;
                border-radius: 10px;
                border: 1px solid #cfe3f8;
                background: #eef6ff;
                color: #1f8de8;
                font-size: 12.5px;
                font-weight: 600;
                margin-left: auto;
                white-space: nowrap;
            }

            .oxm-loc-btn:hover {
                background: #1f8de8;
                color: #fff;
            }

            .oxm-foot {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                flex-wrap: wrap;
                padding: 14px 24px;
                background: #fff;
                border-top: 1px solid #e8eef5;
                flex: 0 0 auto;
            }

            .oxm-foot-note {
                font-size: 12.5px;
                color: #7a8aa0;
            }

            .oxm-foot-note .req {
                color: #e11d48;
            }

            .oxm-foot-btns {
                display: flex;
                gap: 10px;
            }

            .oxm-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                height: 44px;
                padding: 0 22px;
                border-radius: 12px;
                font-size: 14px;
                font-weight: 700;
                border: 1px solid transparent;
                transition: transform .15s, box-shadow .2s;
            }

            .oxm-btn:hover {
                transform: translateY(-1px);
            }

            .oxm-btn-light {
                background: #f3f6fa;
                color: #4a5d78;
                border-color: #e3eaf3;
            }

            .oxm-btn-primary {
                color: #fff;
                background: linear-gradient(135deg, #c2185b, #ff4f8b);
                box-shadow: 0 10px 20px -10px rgba(194, 24, 91, .8);
            }

            .oxm-btn-primary:disabled {
                opacity: .7;
                transform: none;
                cursor: progress;
            }

            .oxm-spin {
                width: 16px;
                height: 16px;
                border-radius: 50%;
                border: 2px solid rgba(255, 255, 255, .45);
                border-top-color: #fff;
                animation: oxmSpin .7s linear infinite;
            }

            @keyframes oxmSpin {
                to {
                    transform: rotate(360deg);
                }
            }

            @media (max-width: 767.98px) {
                .oxm .modal-dialog {
                    margin: 0;
                    max-width: 100%;
                    min-height: 100%;
                    align-items: stretch;
                }

                .oxm .modal-content {
                    border-radius: 0;
                    min-height: 100vh;
                    min-height: 100dvh;
                }

                .oxm-head {
                    padding: 16px;
                }

                .oxm-nav {
                    padding: 10px 16px;
                }

                .oxm-body {
                    padding: 14px 12px 4px;
                    max-height: none;
                }

                .oxm-sec {
                    padding: 14px 14px 4px;
                    border-radius: 16px;
                }

                .oxm-foot {
                    padding: 12px 16px;
                }

                .oxm-foot-note {
                    display: none;
                }

                .oxm-foot-btns {
                    width: 100%;
                }

                .oxm-foot-btns .oxm-btn {
                    flex: 1;
                }
            }

            /* ---------- compact density ---------- */
            .oxm .modal-content {
                border-radius: 18px;
            }

            .oxm-head {
                padding: 12px 18px;
                gap: 12px;
            }

            .oxm-head-ico {
                width: 38px;
                height: 38px;
                border-radius: 11px;
                font-size: 19px;
            }

            .oxm-head h5 {
                font-size: 16.5px;
            }

            .oxm-head p {
                font-size: 12px;
                margin: 0;
            }

            .oxm-close {
                width: 32px;
                height: 32px;
                border-radius: 10px;
                font-size: 16px;
            }

            .oxm-nav {
                padding: 8px 18px;
                gap: 6px;
            }

            .oxm-nav button {
                height: 28px;
                padding: 0 11px;
                font-size: 12.5px;
            }

            .oxm-nav button i {
                font-size: 14px;
            }

            .oxm-body {
                padding: 12px 16px 2px;
                max-height: calc(100vh - 190px);
            }

            .oxm-sec {
                padding: 12px 14px 2px;
                margin-bottom: 10px;
                border-radius: 14px;
            }

            .oxm-sec-head {
                margin-bottom: 8px;
                gap: 8px;
            }

            .oxm-sec-head .ico {
                width: 26px;
                height: 26px;
                border-radius: 8px;
                font-size: 15px;
            }

            .oxm-sec-head h6 {
                font-size: 13.5px;
            }

            .oxm-sec-head small {
                display: inline;
                margin-left: 6px;
                font-size: 11.5px;
            }

            .oxm-sec-head>div {
                display: flex;
                align-items: baseline;
                flex-wrap: wrap;
            }

            .oxm .row {
                --bs-gutter-x: 12px;
            }

            .oxm-field {
                margin-bottom: 10px;
            }

            .oxm-field label {
                font-size: 12px;
                margin-bottom: 4px;
            }

            .oxm-input>i {
                left: 11px;
                font-size: 15px;
            }

            .oxm-input.top>i {
                top: 10px;
            }

            .oxm .oxm-input .form-control,
            .oxm .oxm-input .form-select {
                min-height: 36px;
                height: 36px;
                padding-top: 4px;
                padding-bottom: 4px;
                padding-left: 34px;
                font-size: 13.5px;
                border-radius: 10px;
            }

            .oxm .oxm-input textarea.form-control {
                height: auto;
                padding-top: 7px;
            }

            .oxm-status {
                padding: 3px;
                border-radius: 10px;
            }

            .oxm-status label {
                height: 28px;
                font-size: 12.5px;
                border-radius: 8px;
            }

            .oxm-loc-btn {
                height: 26px;
                padding: 0 10px;
                font-size: 12px;
                border-radius: 8px;
            }

            .oxm-foot {
                padding: 10px 18px;
            }

            .oxm-btn {
                height: 38px;
                padding: 0 18px;
                font-size: 13.5px;
                border-radius: 10px;
            }

            @media (max-width: 767.98px) {
                .oxm .modal-content {
                    border-radius: 0;
                }

                .oxm-body {
                    max-height: none;
                    padding: 10px 10px 2px;
                }
            }

            /* ============ Special price popup (oxs-) ============ */
            .v--modal-box.oxs-vm {
                background: #fff;
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
            }

            .v--modal-overlay[data-modal="assign_product_popup"] {
                background: rgba(13, 27, 46, .45);
                backdrop-filter: blur(2px);
            }

            .oxs .oxm-head p {
                max-width: 100%;
            }

            .oxs-body {
                padding: 14px 16px 6px;
                background: #f3f6fb;
                max-height: calc(100vh - 170px);
                overflow-y: auto;
            }

            .oxs-form {
                transition: border-color .2s, box-shadow .2s;
            }

            .oxs-form.editing {
                border-color: rgba(194, 24, 91, .4);
                box-shadow: 0 0 0 4px rgba(194, 24, 91, .08);
            }

            .oxs-mode {
                margin-left: auto;
                display: inline-flex;
                align-items: center;
                gap: 4px;
                padding: 3px 10px;
                border-radius: 999px;
                font-size: 11.5px;
                font-weight: 700;
                color: #c2185b;
                background: #fff0f5;
            }

            .oxs .oxm-input .form-select:disabled {
                background-color: #f3f6fa;
                color: #94a6bd;
                cursor: not-allowed;
            }

            .oxs-form-actions {
                display: flex;
                justify-content: flex-end;
                gap: 8px;
                padding: 2px 0 12px;
            }

            .oxs-form-actions .oxm-btn-primary:disabled {
                opacity: .55;
                cursor: not-allowed;
                box-shadow: none;
            }

            .oxs-list-head {
                display: flex;
                align-items: center;
                gap: 8px;
                margin: 4px 2px 8px;
            }

            .oxs-list-head h6 {
                margin: 0;
                display: flex;
                align-items: center;
                gap: 6px;
                font-size: 13.5px;
                font-weight: 700;
                color: #14233a;
            }

            .oxs-list-head h6 i {
                color: #1f8de8;
                font-size: 17px;
            }

            .oxs-count {
                min-width: 22px;
                height: 20px;
                padding: 0 7px;
                border-radius: 999px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 11.5px;
                font-weight: 700;
                color: #1f8de8;
                background: #e6f2fd;
            }

            .oxs-list {
                display: grid;
                gap: 8px;
                padding-bottom: 10px;
            }

            .oxs-item {
                display: flex;
                align-items: center;
                gap: 12px;
                padding: 10px 12px;
                border-radius: 14px;
                background: #fff;
                border: 1px solid #e8eef5;
                transition: border-color .2s, box-shadow .2s, transform .2s;
                animation: oxcUp .35s ease both;
            }

            .oxs-item:hover {
                border-color: #d5e2f0;
                box-shadow: 0 8px 18px -14px rgba(20, 35, 58, .5);
            }

            .oxs-item.editing {
                border-color: rgba(194, 24, 91, .45);
                background: #fff8fb;
            }

            .oxs-item.off {
                opacity: .7;
            }

            .oxs-item-ico {
                width: 36px;
                height: 36px;
                flex: 0 0 auto;
                border-radius: 11px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                color: #fff;
                background: linear-gradient(135deg, #1f8de8, #5fd4ff);
            }

            .oxs-item-main {
                flex: 1 1 auto;
                min-width: 0;
            }

            .oxs-item-main b {
                display: block;
                font-size: 13.5px;
                color: #14233a;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .oxs-status {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                margin-top: 3px;
                font-size: 11.5px;
                font-weight: 700;
            }

            .oxs-status::before {
                content: "";
                width: 6px;
                height: 6px;
                border-radius: 50%;
                background: currentColor;
            }

            .oxs-status.on {
                color: #0f9d63;
            }

            .oxs-status.off {
                color: #e11d48;
            }

            .oxs-price {
                flex: 0 0 auto;
                padding: 6px 12px;
                border-radius: 10px;
                font-size: 15px;
                font-weight: 800;
                color: #c2185b;
                background: #fff0f5;
                white-space: nowrap;
            }

            .oxs-price small {
                font-size: 11px;
                font-weight: 700;
                margin-right: 3px;
                opacity: .8;
            }

            .oxs-item-actions {
                display: flex;
                gap: 6px;
                flex: 0 0 auto;
            }

            .oxs-act {
                width: 32px;
                height: 32px;
                border-radius: 9px;
                border: 1px solid #e3eaf3;
                background: #fff;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-size: 16px;
                transition: all .2s;
            }

            .oxs-act.edit {
                color: #1f8de8;
            }

            .oxs-act.del {
                color: #e11d48;
            }

            .oxs-act.edit:hover {
                color: #fff;
                background: #1f8de8;
                border-color: #1f8de8;
            }

            .oxs-act.del:hover {
                color: #fff;
                background: #e11d48;
                border-color: #e11d48;
            }

            .oxs-empty {
                text-align: center;
                padding: 26px 10px;
                border-radius: 14px;
                border: 1px dashed #d6e1ee;
                background: #fff;
                color: #7a8aa0;
            }

            .oxs-empty span {
                width: 54px;
                height: 54px;
                margin: 0 auto 8px;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 26px;
                color: #c2185b;
                background: #fff0f5;
            }

            .oxs-empty b {
                display: block;
                color: #14233a;
                font-size: 14px;
            }

            .oxs-empty small {
                font-size: 12.5px;
            }

            @media (max-width: 575.98px) {
                .oxs-body {
                    padding: 10px 10px 4px;
                }

                .oxs-item {
                    flex-wrap: wrap;
                    gap: 10px;
                }

                .oxs-item-main {
                    flex: 1 1 calc(100% - 50px);
                }

                .oxs-price {
                    margin-left: 46px;
                }

                .oxs-item-actions {
                    margin-left: auto;
                }

                .oxs-form-actions .oxm-btn {
                    flex: 1;
                }

                .oxs .oxm-foot-note {
                    display: none;
                }

                .oxs .oxm-foot-btns {
                    width: 100%;
                }

                .oxs .oxm-foot-btns .oxm-btn {
                    flex: 1;
                }
            }
        </style>

    <div id="app">

        <div class="page-wrapper">
            <div class="content oxc">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="page-title">Customers</h4>
                            <p class="oxc-sub">Manage customer accounts, special prices and exports.</p>
                        </div>
                        <div class="col-md-6">
                            <div class="oxc-actions">
                                <a href="javascript:void(0);" class="oxc-btn oxc-btn-primary"
                                    @click="showEditCustomerModal(0)">
                                    <i class="ti ti-user-plus"></i>Add Customer
                                </a>
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="oxc-btn oxc-btn-light" data-bs-toggle="dropdown">
                                        <i class="ti ti-package-export"></i>Export<i class="ti ti-chevron-down"
                                            style="font-size:14px"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <ul>
                                            <li>
                                                <a :href="getExportPdfUrl()" class="dropdown-item">
                                                    <i class="ti ti-file-type-pdf text-danger"></i>Export as PDF
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item"
                                                    v-on:click="exportToExcel()">
                                                    <i class="ti ti-file-type-xls text-success"></i>Export as Excel
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="oxc-stats">
                    <div class="oxc-stat oxc-anim" style="--c:#c2185b">
                        <span class="oxc-stat-ico"><i class="ti ti-users"></i></span>
                        <div><span>Total customers</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxc-stat oxc-anim" style="--c:#0f9d63;animation-delay:70ms">
                        <span class="oxc-stat-ico"><i class="ti ti-user-check"></i></span>
                        <div><span>Active (this page)</span><b>@{{ pageActiveCount }}</b></div>
                    </div>
                    <div class="oxc-stat oxc-anim" style="--c:#e11d48;animation-delay:140ms">
                        <span class="oxc-stat-ico"><i class="ti ti-user-x"></i></span>
                        <div><span>Inactive (this page)</span><b>@{{ pageInactiveCount }}</b></div>
                    </div>
                    <div class="oxc-stat oxc-anim" style="--c:#1f8de8;animation-delay:210ms">
                        <span class="oxc-stat-ico"><i class="ti ti-building-store"></i></span>
                        <div><span>Showing</span><b>@{{ filter_customer_type === 'out' ? 'Outside' : 'Company' }}</b>
                        </div>
                    </div>
                </div>

                <!-- List panel -->
                <div class="oxc-panel oxc-anim" style="animation-delay:120ms">
                    <div class="oxc-toolbar">
                        <div class="oxc-toolbar-row">
                            <div class="oxc-search">
                                <i class="ti ti-search"></i>
                                <input type="text" placeholder="Search by name, code or phone..." v-model="search"
                                    @keyup.enter="getCustomerList()">
                            </div>

                            <div class="oxc-seg" role="tablist">
                                <button type="button" :class="{ active: filter_customer_type === 'in' }"
                                    @click="setCustomerType('in')"><i class="ti ti-building"></i>Company</button>
                                <button type="button" :class="{ active: filter_customer_type === 'out' }"
                                    @click="setCustomerType('out')"><i class="ti ti-world"></i>Outside</button>
                            </div>

                            <button type="button" class="oxc-btn oxc-btn-soft" @click="showFilters = !showFilters">
                                <i class="ti ti-adjustments-horizontal"></i>Filters
                                <span class="oxc-filter-count" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                            </button>
                            <button type="button" class="oxc-btn oxc-btn-primary" @click="getCustomerList()">
                                <i class="ti ti-search"></i>Search
                            </button>
                        </div>

                        <div class="oxc-more" v-show="showFilters">
                            <div>
                                <label>Start date</label>
                                <input class="form-control" type="date" v-model="filter_start_date">
                            </div>
                            <div>
                                <label>End date</label>
                                <input class="form-control" type="date" v-model="filter_end_date">
                            </div>
                            <div>
                                <label>Added by</label>
                                <input class="form-control" type="text" v-model="filter_added_by"
                                    placeholder="Added by">
                            </div>
                            <div>
                                <label>Employee</label>
                                <select v-model="filter_employee_id" class="form-select">
                                    <option value="">All Employees</option>
                                    <option v-for="employee in employeesList" :key="employee.id"
                                        :value="employee.id">
                                        @{{ employee.name }} (@{{ getEmployeeType(employee.user_type) }})
                                    </option>
                                </select>
                            </div>
                            <div class="oxc-more-actions">
                                <button type="button" class="oxc-btn oxc-btn-light" @click="resetFilter()">
                                    <i class="ti ti-reload"></i>Reset
                                </button>
                                <button type="button" class="oxc-btn oxc-btn-primary" @click="getCustomerList()">
                                    <i class="ti ti-filter"></i>Apply filters
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Desktop / tablet table -->
                    <div class="oxc-table-wrap">
                        <table class="oxc-table" id="country_list">
                            <thead>
                                <tr>
                                    <th style="width:50px">#</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Account No</th>
                                    <th>Employee</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 6" :key="'sk' + n">
                                        <td>
                                            <div class="oxc-skel" style="width:20px"></div>
                                        </td>
                                        <td>
                                            <div class="oxc-skel" style="width:70%"></div>
                                        </td>
                                        <td>
                                            <div class="oxc-skel" style="width:90px"></div>
                                        </td>
                                        <td>
                                            <div class="oxc-skel" style="width:60px"></div>
                                        </td>
                                        <td>
                                            <div class="oxc-skel" style="width:80px"></div>
                                        </td>
                                        <td>
                                            <div class="oxc-skel" style="width:60px"></div>
                                        </td>
                                        <td>
                                            <div class="oxc-skel ms-auto" style="width:120px"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!customerList || !customerList.length">
                                    <td colspan="7">
                                        <div class="oxc-empty">
                                            <div class="oxc-empty-ico"><i class="ti ti-users-minus"></i></div>
                                            <h6>No customers found</h6>
                                            <p class="mb-0">Try a different search or clear the filters.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in customerList" :key="data.id"
                                    :style="{ animationDelay: (index * 30) + 'ms' }">
                                    <td class="oxc-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxc-cust">
                                            <span class="oxc-avatar"
                                                :style="{ '--c': avatarColor(data.customer_name) }">@{{ initials(data.customer_name) }}</span>
                                            <div>
                                                <div class="oxc-cust-name">@{{ data.customer_name }}</div>
                                                <a :href="`customer-info/${data.id}`" class="oxc-code"><i
                                                        class="ti ti-hash"></i>@{{ data.customer_code }}</a>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a :href="'tel:' + data.phone_number" class="oxc-phone"
                                            v-if="data.phone_number"><i
                                                class="ti ti-phone"></i>@{{ data.phone_number }}</a>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                    <td>@{{ data.account_no || '-' }}</td>
                                    <td>
                                        <span class="oxc-emp" v-if="data.employee"><i
                                                class="ti ti-user"></i>@{{ data.employee.name }}</span>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                    <td>
                                        <span class="oxc-status" :class="data.status == 1 ? 'on' : 'off'">
                                            @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="oxc-row-actions">
                                            <button type="button" class="oxc-chip-btn" @click="showAssignPopup(data)">
                                                <i class="ti ti-tag"></i>Special Price
                                            </button>
                                            <button type="button" class="oxc-icon-btn" title="Edit"
                                                @click="showEditCustomerModal(data)">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxc-cards">
                        <template v-if="loading">
                            <div class="oxc-card" v-for="n in 4" :key="'msk' + n">
                                <div class="oxc-skel mb-2" style="width:60%"></div>
                                <div class="oxc-skel mb-2" style="width:40%"></div>
                                <div class="oxc-skel" style="width:80%"></div>
                            </div>
                        </template>
                        <div class="oxc-empty" v-else-if="!customerList || !customerList.length">
                            <div class="oxc-empty-ico"><i class="ti ti-users-minus"></i></div>
                            <h6>No customers found</h6>
                            <p class="mb-0">Try a different search or clear the filters.</p>
                        </div>
                        <div class="oxc-card" v-else v-for="(data, index) in customerList" :key="'m' + data.id"
                            :style="{ animationDelay: (index * 30) + 'ms' }">
                            <div class="oxc-card-top">
                                <div class="oxc-cust" style="min-width:0">
                                    <span class="oxc-avatar"
                                        :style="{ '--c': avatarColor(data.customer_name) }">@{{ initials(data.customer_name) }}</span>
                                    <div style="min-width:0">
                                        <div class="oxc-cust-name">@{{ data.customer_name }}</div>
                                        <a :href="`customer-info/${data.id}`" class="oxc-code"><i
                                                class="ti ti-hash"></i>@{{ data.customer_code }}</a>
                                    </div>
                                </div>
                                <span class="oxc-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="oxc-card-meta">
                                <div>
                                    <small>Phone</small>
                                    <a v-if="data.phone_number" :href="'tel:' + data.phone_number"
                                        class="oxc-phone"><i class="ti ti-phone"></i><b>@{{ data.phone_number }}</b></a>
                                    <b v-else>-</b>
                                </div>
                                <div>
                                    <small>Employee</small>
                                    <b>@{{ data.employee ? data.employee.name : '-' }}</b>
                                </div>
                                <div>
                                    <small>Account No</small>
                                    <b>@{{ data.account_no || '-' }}</b>
                                </div>
                                <div>
                                    <small>#</small>
                                    <b>@{{ rowNumber(index) }}</b>
                                </div>
                            </div>
                            <div class="oxc-row-actions">
                                <button type="button" class="oxc-chip-btn" @click="showAssignPopup(data)">
                                    <i class="ti ti-tag"></i>Special Price
                                </button>
                                <button type="button" class="oxc-icon-btn" title="Edit"
                                    @click="showEditCustomerModal(data)">
                                    <i class="ti ti-edit"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer: info + pagination -->
                    <div class="oxc-foot" v-if="pagination.total">
                        <div class="oxc-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                                <b>@{{ pagination.total }}</b></span>
                            <select v-model="page_length" @change="getCustomerList(1)" aria-label="Rows per page">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxc-pager" aria-label="pagination">
                            <li v-if="pagination.current_page > 1">
                                <a href="#" @click.prevent="changePage(pagination.current_page - 1)"
                                    aria-label="Previous"><i class="ti ti-chevron-left"></i></a>
                            </li>
                            <li v-for="page in pagesNumber" :key="'p' + page" :class="{ active: page === isActived }">
                                <a href="#" @click.prevent="changePage(page)">@{{ page }}</a>
                            </li>
                            <li v-if="pagination.current_page < pagination.last_page">
                                <a href="#" @click.prevent="changePage(pagination.current_page + 1)"
                                    aria-label="Next"><i class="ti ti-chevron-right"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>


        <div class="modal fade oxm" id="add_customer" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti"
                                :class="modelBtn === 'Create' ? 'ti-user-plus' : 'ti-user-edit'"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ modelBtn === 'Create' ? 'Fill in the details to register a new customer.' :
                                'Update the customer details and save.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>

                    <div class="oxm-nav">
                        <button type="button" v-for="s in modalSections" :key="s.id"
                            :class="{ active: activeModalSection === s.id }" @click="scrollToSection(s.id)">
                            <i :class="'ti ' + s.icon"></i>@{{ s.label }}
                        </button>
                    </div>

                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxm-body" ref="oxmBody" @scroll="onModalScroll">

                            <!-- Basic -->
                            <div class="oxm-sec" id="oxm-basic" style="--c:#c2185b">
                                <div class="oxm-sec-head">
                                    <span class="ico"><i class="ti ti-id-badge-2"></i></span>
                                    <div>
                                        <h6>Basic &amp; contact</h6><small>Name, type, status and contact details</small>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Customer name <span class="req">*</span></label>
                                        <div class="oxm-input"
                                            :class="{ invalid: errors.has('customer_name') || formErrors['customer_name'] }">
                                            <i class="ti ti-user"></i>
                                            <input type="text" class="form-control" name="customer_name"
                                                v-model="customer_name" placeholder="e.g. Al Noor Trading"
                                                v-validate.initial="customer_name" data-rules="required">
                                        </div>
                                        <span v-if="formErrors['customer_name']"
                                            class="oxm-err">@{{ formErrors['customer_name'] }}</span>
                                        <span class="oxm-err"
                                            v-if="errors.has('customer_name')">@{{ errors.first('customer_name') }}</span>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Customer name (Arabic)</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-language"></i>
                                            <input type="text" class="form-control" name="customer_name_ar"
                                                dir="rtl" placeholder="اسم العميل" v-model="customer_name_ar"
                                                @input="customer_name_ar = customer_name_ar.replace(/[^؀-ۿ\s]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Customer type <span class="req">*</span></label>
                                        <div class="oxm-input"
                                            :class="{ invalid: errors.has('customer_type') || formErrors['customer_type'] }">
                                            <i class="ti ti-category"></i>
                                            <select v-model="customer_type" class="form-select" name="customer_type"
                                                v-validate.initial="customer_type" data-rules="required">
                                                <option value="">Choose type</option>
                                                <option value="{{ config('constants.WHOLESALE') }}">
                                                    {{ config('constants.WHOLESALE') }}</option>
                                                <option value="{{ config('constants.RETAIL') }}">
                                                    {{ config('constants.RETAIL') }}</option>
                                                <option value="{{ config('constants.OTHERS') }}">
                                                    {{ config('constants.OTHERS') }}</option>
                                            </select>
                                        </div>
                                        <span v-if="formErrors['customer_type']"
                                            class="oxm-err">@{{ formErrors['customer_type'] }}</span>
                                        <span class="oxm-err"
                                            v-if="errors.has('customer_type')">@{{ errors.first('customer_type') }}</span>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Status</label>
                                        <div class="oxm-status">
                                            <input type="radio" id="add-active" name="status" value="1"
                                                v-model="status">
                                            <label for="add-active" class="on"><i class="ti ti-circle-check"></i>
                                                Active</label>
                                            <input type="radio" id="add-inactive" name="status" value="0"
                                                v-model="status">
                                            <label for="add-inactive" class="off"><i class="ti ti-circle-x"></i>
                                                Inactive</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Phone <span class="req">*</span></label>
                                        <div class="oxm-input"
                                            :class="{ invalid: errors.has('phone_number') || formErrors['phone_number'] }">
                                            <i class="ti ti-phone"></i>
                                            <input type="number" class="form-control" name="phone_number"
                                                v-model="phone_number" placeholder="05XXXXXXXX"
                                                v-validate.initial="phone_number" data-rules="required">
                                        </div>
                                        <span v-if="formErrors['phone_number']"
                                            class="oxm-err">@{{ formErrors['phone_number'] }}</span>
                                        <span class="oxm-err"
                                            v-if="errors.has('phone_number')">@{{ errors.first('phone_number') }}</span>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Email</label>
                                        <div class="oxm-input" :class="{ invalid: formErrors['email'] }">
                                            <i class="ti ti-mail"></i>
                                            <input type="email" class="form-control" name="email" v-model="email"
                                                placeholder="name@example.com" @blur="validateEmail()">
                                        </div>
                                        <span v-if="formErrors['email']"
                                            class="oxm-err">@{{ formErrors['email'] }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Business -->
                            <div class="oxm-sec" id="oxm-business" style="--c:#6a2fc9">
                                <div class="oxm-sec-head">
                                    <span class="ico"><i class="ti ti-file-certificate"></i></span>
                                    <div>
                                        <h6>Business &amp; tax</h6><small>Registration and account numbers</small>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Commercial Reg. No</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-building"></i>
                                            <input type="text" class="form-control" name="commercial_reg_no"
                                                v-model="commercial_reg_no" placeholder="Commercial Reg. No">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>VAT Reg. No</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-receipt-tax"></i>
                                            <input type="text" class="form-control" name="vat_reg_no"
                                                v-model="vat_reg_no" placeholder="Numbers only" inputmode="numeric"
                                                @input="vat_reg_no = vat_reg_no.replace(/[^0-9]/g, '')">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>CR Number</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-certificate"></i>
                                            <input type="text" class="form-control" name="cr_no" v-model="cr_no"
                                                placeholder="CR Number">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Account No</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-wallet"></i>
                                            <input type="text" class="form-control" name="account_no"
                                                v-model="account_no" placeholder="Account No">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Address -->
                            <div class="oxm-sec" id="oxm-address" style="--c:#1f8de8">
                                <div class="oxm-sec-head">
                                    <span class="ico"><i class="ti ti-map-pin"></i></span>
                                    <div>
                                        <h6>Address &amp; location</h6><small>Where deliveries go</small>
                                    </div>
                                    <a v-if="latitude && longitude"
                                        :href="'https://www.google.com/maps?q=' + latitude + ',' + longitude"
                                        target="_blank" rel="noopener" class="oxm-loc-btn"
                                        style="text-decoration:none">
                                        <i class="ti ti-external-link"></i><span class="d-none d-sm-inline">View
                                            on map</span>
                                    </a>
                                    <button type="button" class="oxm-loc-btn" @click="useCurrentLocation"
                                        :style="latitude && longitude ? 'margin-left:6px' : ''">
                                        <i class="ti ti-current-location"></i><span>@{{ locating ? 'Locating...' :
                                            'Use my location' }}</span>
                                    </button>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Country</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-world"></i>
                                            <select v-model="country_name" class="form-select">
                                                <option value="">Choose</option>
                                                <option value="{{ config('constants.UAE') }}">
                                                    {{ config('constants.UAE') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>City</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-building-community"></i>
                                            <input type="text" class="form-control" name="city" v-model="city"
                                                placeholder="City">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Postal code</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-mailbox"></i>
                                            <input type="number" class="form-control" name="postal_code"
                                                v-model="postal_code" placeholder="Postal code">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>National address no</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-home-2"></i>
                                            <input type="text" class="form-control" name="national_address_no"
                                                v-model="national_address_no" placeholder="National address no">
                                        </div>
                                    </div>
                                    <div class="col-lg-6 oxm-field">
                                        <label>Address</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-map-2"></i>
                                            <input type="text" class="form-control" v-model="address"
                                                placeholder="Street, building, area...">
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-3 oxm-field">
                                        <label>Latitude</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-arrows-vertical"></i>
                                            <input type="number" class="form-control" name="latitude"
                                                v-model="latitude" placeholder="Latitude" step="any">
                                        </div>
                                    </div>
                                    <div class="col-6 col-lg-3 oxm-field">
                                        <label>Longitude</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-arrows-horizontal"></i>
                                            <input type="number" class="form-control" name="longitude"
                                                v-model="longitude" placeholder="Longitude" step="any">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Account -->
                            <div class="oxm-sec" id="oxm-account" style="--c:#f59e0b">
                                <div class="oxm-sec-head">
                                    <span class="ico"><i class="ti ti-briefcase"></i></span>
                                    <div>
                                        <h6>Assignment &amp; account</h6><small>Salesman, dates and balance</small>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Employee</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-user-check"></i>
                                            <select v-model="employee_id" class="form-select">
                                                <option value="">Select employee</option>
                                                <option v-for="employee in employeesList" :key="employee.id"
                                                    :value="employee.id">
                                                    @{{ employee.name }} (@{{ getEmployeeType(employee.user_type) }})
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field">
                                        <label>Registration date</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-calendar"></i>
                                            <input type="date" class="form-control" name="registration_date"
                                                v-model="registration_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3 oxm-field" v-if="!hasPositiveBalance">
                                        <label>Opening balance</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-coin"></i>
                                            <input type="number" class="form-control" name="opening_balance"
                                                v-model="opening_balance" placeholder="0.00" step="any">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg oxm-field">
                                        <label>Remarks</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-notes"></i>
                                            <input type="text" class="form-control" name="remarks" v-model="remarks"
                                                placeholder="Any notes about this customer">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="oxm-foot">
                            <span class="oxm-foot-note">Fields marked <span class="req">*</span> are required</span>
                            <div class="oxm-foot-btns">
                                <button type="button" class="oxm-btn oxm-btn-light"
                                    data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="oxm-btn oxm-btn-primary" :disabled="submit_button_flag">
                                    <span v-if="submit_button_flag" class="oxm-spin"></span>
                                    <i v-else class="ti" :class="modelBtn === 'Create' ? 'ti-check' : 'ti-device-floppy'"></i>
                                    @{{ modelBtn === 'Create' ? 'Create customer' : modelBtn }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- assign special price --}}
        <modal name="assign_product_popup" width="94%" :max-width="780" height="auto" :scrollable="true"
            :adaptive="true" :resizable="false" classes="oxs-vm" @closed="cancelSpecialPriceEdit">
            <div class="oxm oxs">
                <!-- header -->
                <div class="oxm-head">
                    <span class="oxm-head-ico"><i class="ti ti-tag"></i></span>
                    <div style="min-width:0">
                        <h5>Special Prices</h5>
                        <p class="text-truncate">@{{ spCustomerName || 'Customer' }}</p>
                    </div>
                    <button type="button" class="oxm-close" aria-label="Close" v-on:click="hideAssignPopup()">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="oxs-body" ref="oxsBody">
                    <!-- form -->
                    <div class="oxm-sec oxs-form" :class="{ editing: id }" style="--c:#c2185b">
                        <div class="oxm-sec-head">
                            <span class="ico"><i class="ti" :class="id ? 'ti-edit' : 'ti-plus'"></i></span>
                            <div>
                                <h6>@{{ id ? 'Edit special price' : 'Assign a special price' }}</h6>
                                <small>@{{ id ? 'Change the product, price or status' : 'Pick a product, then one of its special prices' }}</small>
                            </div>
                            <span class="oxs-mode" v-if="id"><i class="ti ti-pencil"></i> Editing</span>
                        </div>

                        <div class="row">
                            <div class="col-md-5 oxm-field">
                                <label>Product <span class="req">*</span></label>
                                <div class="oxm-input" :class="{ invalid: formErrors['product_id'] || formErrors['selected_product'] }">
                                    <i class="ti ti-droplet"></i>
                                    <select v-model="selected_product" class="form-select" @change="onSpecialProductChange">
                                        <option value="">Choose product</option>
                                        <option v-for="item in productList" :key="'pp' + item.id" :value="item.id">
                                            @{{ item.product_name }} [@{{ item.product_code }}]
                                        </option>
                                    </select>
                                </div>
                                <span class="oxm-err" v-if="formErrors['selected_product']">@{{ formErrors['selected_product'] }}</span>
                                <span class="oxm-err" v-if="formErrors['product_id']">@{{ formErrors['product_id'][0] || formErrors['product_id'] }}</span>
                            </div>
                            <div class="col-md-4 oxm-field">
                                <label>Special price <span class="req">*</span></label>
                                <div class="oxm-input" :class="{ invalid: formErrors['special_price'] || formErrors['selected_special_price'] }">
                                    <i class="ti ti-currency-dollar"></i>
                                    <select v-model="selected_special_price" class="form-select" :disabled="!selected_product">
                                        <option value="">@{{ selected_product ? (specialPriceList.length ? 'Choose price' : 'No prices for this product') : 'Select a product first' }}</option>
                                        <option v-for="data in specialPriceList" :key="'sp' + data.id" :value="data.id">
                                            SR @{{ data.price }}
                                        </option>
                                    </select>
                                </div>
                                <span class="oxm-err" v-if="formErrors['selected_special_price']">@{{ formErrors['selected_special_price'] }}</span>
                                <span class="oxm-err" v-if="formErrors['special_price']">@{{ formErrors['special_price'][0] || formErrors['special_price'] }}</span>
                            </div>
                            <div class="col-md-3 oxm-field">
                                <label>Status</label>
                                <div class="oxm-status">
                                    <input type="radio" id="price-active" name="special_price_status" value="1"
                                        v-model="special_price_status" />
                                    <label for="price-active" class="on"><i class="ti ti-circle-check"></i>Active</label>
                                    <input type="radio" id="price-inactive" name="special_price_status" value="0"
                                        v-model="special_price_status" />
                                    <label for="price-inactive" class="off"><i class="ti ti-circle-x"></i>Off</label>
                                </div>
                            </div>
                        </div>

                        <div class="oxs-form-actions">
                            <button type="button" class="oxm-btn oxm-btn-light" v-if="id"
                                v-on:click="cancelSpecialPriceEdit()">
                                <i class="ti ti-arrow-back-up"></i>Cancel edit
                            </button>
                            <button type="button" class="oxm-btn oxm-btn-primary"
                                :disabled="submit_button_flag || !selected_product || !selected_special_price"
                                v-on:click="assignProduct()">
                                <span v-if="submit_button_flag" class="oxm-spin"></span>
                                <i v-else class="ti" :class="id ? 'ti-device-floppy' : 'ti-plus'"></i>
                                @{{ id ? 'Update price' : 'Assign price' }}
                            </button>
                        </div>
                    </div>

                    <!-- assigned list -->
                    <div class="oxs-list-head">
                        <h6><i class="ti ti-list-details"></i> Assigned prices</h6>
                        <span class="oxs-count">@{{ (assignedSpecialPriceList || []).length }}</span>
                    </div>

                    <div class="oxs-list">
                        <div class="oxs-empty" v-if="!assignedSpecialPriceList || !assignedSpecialPriceList.length">
                            <span><i class="ti ti-tag-off"></i></span>
                            <b>No special prices yet</b>
                            <small>Assign one above and it will show here.</small>
                        </div>
                        <div class="oxs-item" v-else v-for="(data, index) in assignedSpecialPriceList" :key="'as' + data.id"
                            :class="{ editing: id === data.id, off: data.status != 1 }">
                            <span class="oxs-item-ico"><i class="ti ti-droplet"></i></span>
                            <div class="oxs-item-main">
                                <b>@{{ data.product ? data.product.product_name : 'Unknown product' }}</b>
                                <span class="oxs-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <span class="oxs-price"><small>SR</small>@{{ data.special_price }}</span>
                            <div class="oxs-item-actions">
                                <button type="button" class="oxs-act edit" title="Edit"
                                    v-on:click="editAssignedProduct(data)"><i class="ti ti-edit"></i></button>
                                <button type="button" class="oxs-act del" title="Remove"
                                    v-on:click="deleteAssignedProduct(data, index)"><i class="ti ti-trash"></i></button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxm-foot">
                    <span class="oxm-foot-note">Changes are saved as soon as you assign, update or remove a price.</span>
                    <div class="oxm-foot-btns">
                        <button type="button" class="oxm-btn oxm-btn-light" v-on:click="hideAssignPopup()">Close</button>
                    </div>
                </div>
            </div>
        </modal>
        {{-- assign special price --}}

    </div>
@endsection

@section('script')
    <script>
        Vue.use(window["vue-js-modal"].default);
        var app = new Vue({
            el: '#app',
            data: {
                loading: false,
                showFilters: false,
                locating: false,
                activeModalSection: 'oxm-basic',
                modalSections: [{
                        id: 'oxm-basic',
                        label: 'Basic & Contact',
                        icon: 'ti-id-badge-2'
                    },
                    {
                        id: 'oxm-business',
                        label: 'Business & Tax',
                        icon: 'ti-file-certificate'
                    },
                    {
                        id: 'oxm-address',
                        label: 'Address',
                        icon: 'ti-map-pin'
                    },
                    {
                        id: 'oxm-account',
                        label: 'Account',
                        icon: 'ti-briefcase'
                    },
                ],
                base_url: "{{ url('/') }}",

                customerList: [],
                productList: [],
                specialPriceList: [],
                assignedSpecialPriceList: [],
                spCustomerName: '',
                employeesList: [],

                //
                id: "",
                customer_name: "",
                customer_name_ar: "",
                email: "",
                phone_number: "",
                customer_type: "",
                postal_code: "",
                commercial_reg_no: "",
                vat_reg_no: "",
                country_name: "{{ config('constants.UAE') }}",
                city: "",
                account_no: "",
                cr_no: "",
                national_address_no: "",
                remarks: "",
                address: "",
                status: "",
                latitude: "",
                longitude: "",
                opening_balance: "",
                open_balance: 0,
                registration_date: "",
                logged_user_id: "",
                user_id: "",
                employee_id: "",
                salesman_type: "",

                //
                product: "",
                modelBtn: '',
                modelHeading: '',
                product_id: '',
                isAssignSideOpened: false,

                formSubmitted: false,
                submit_button_flag: false,

                filter_start_date: '',
                filter_end_date: '',
                filter_added_by: '',
                filter_employee_id: '',
                filter_customer_type: 'in',
                search: '',
                page_length: '10',

                selected_product: '',
                selected_special_price: "",
                special_price_status: '',
                customer_id: "",

                selected_dispenser: '',
                name: "",
                dispenser_type: "",
                payment_type: "",
                price: "",


                pagination: {
                    total: 0,
                    per_page: 2,
                    from: 1,
                    to: 0,
                    current_page: 1
                },
                offset: 4,
                formErrors: {},
            },

            computed: {
                pageActiveCount: function() {
                    return (this.customerList || []).filter(c => c.status == 1).length;
                },
                pageInactiveCount: function() {
                    return (this.customerList || []).filter(c => c.status != 1).length;
                },
                activeFilterCount: function() {
                    return [this.filter_start_date, this.filter_end_date, this.filter_added_by, this
                        .filter_employee_id
                    ].filter(v => v !== '' && v !== null && v !== undefined).length;
                },
                isActived: function() {
                    return app.pagination.current_page;
                },
                pagesNumber: function() {
                    if (!this.pagination.to) {
                        return [];
                    }
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) {
                        from = 1;
                    }
                    var to = from + (this.offset * 2);
                    if (to >= this.pagination.last_page) {
                        to = this.pagination.last_page;
                    }
                    var pagesArray = [];
                    while (from <= to) {
                        pagesArray.push(from);
                        from++;
                    }
                    return pagesArray;
                },
                hasPositiveBalance() {
                    const balance = parseFloat(this.open_balance);
                    return !isNaN(balance) && balance > 0;
                }
            },

            methods: {
                changePage: function(page) {
                    this.getCustomerList(page);
                },
                formatProductLabel(product) {
                    if (!product) return '';
                    return `${product.product_code}[${product.product_name}]`;
                },

                formatSpecialPriceLabel(specialPrice) {
                    if (!specialPrice) return '';
                    return `${specialPrice.price}`;
                },

                goToCustomerInfo(id) {
                    window.location.href = `customer-info/${id}`;
                },

                // Customer Section
                validateBeforeSubmit() {
                    this.$validator.validateAll();
                    console.log(this.errors);
                    if (!this.errors.any()) {
                        this.createCustomer();
                    }
                },

                createCustomer() {
                    const formData = new FormData();

                    formData.append("customer_name", app.customer_name);
                    formData.append("customer_name_ar", app.customer_name_ar);
                    formData.append("postal_code", app.postal_code);
                    formData.append("customer_type", app.customer_type);
                    formData.append("commercial_reg_no", app.commercial_reg_no);
                    formData.append("vat_reg_no", app.vat_reg_no);
                    formData.append("email", app.email);
                    formData.append("phone_number", app.phone_number);
                    formData.append("country_name", app.country_name ? app.country_name : '');
                    formData.append("city", app.city ? app.city : '');
                    formData.append("account_no", app.account_no ? app.account_no : '');
                    formData.append("cr_no", app.cr_no ? app.cr_no : '');
                    formData.append("national_address_no", app.national_address_no ? app.national_address_no : '');
                    formData.append("remarks", app.remarks);
                    formData.append("address", app.address ? app.address : '');
                    formData.append("status", app.status);
                    formData.append("latitude", app.latitude);
                    formData.append("longitude", app.longitude);
                    formData.append("opening_balance", app.opening_balance);
                    formData.append("registration_date", app.registration_date);
                    formData.append("employee_id", app.employee_id || '');
                    formData.append("id", app.id);
                    formData.append("user_id", app.user_id);
                    formData.append("logged_user_id", this.logged_user_id);

                    app.submit_button_flag = true;

                    if (app.id > 0) {
                        formData.append("_method", "put");
                        formData.append("id", app.id);

                        axios.post("/api/customer/update", formData)
                            .then(response => {
                                app.showAPIResponse(response);
                            })
                            .catch(error => {
                                app.submit_button_flag = false;
                                if (error.response && error.response.data) {
                                    Vue.$toast.error(error.response.data.message, 'Error Alert');
                                }
                                app.formErrors = error.response.data.errors;
                            });

                    } else {
                        axios.post("/api/customer/store", formData)
                            .then(response => {
                                app.showAPIResponse(response);
                            })
                            .catch(error => {
                                app.submit_button_flag = false;
                                if (error.response && error.response.data) {
                                    Vue.$toast.error(error.response.data.message, 'Error Alert');
                                }
                                app.formErrors = error.response.data.errors;
                            });
                    }
                },

                showAPIResponse(response) {
                    if (response.data.code == 0) {

                        Vue.$toast.success(response.data.message, 'Success Alert');
                        app.submit_button_flag = false;
                        app.formSubmitted = true;
                        app.formErrors = {};

                        this.getCustomerList();
                        app.resetForm();
                        $('#add_customer').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        app.submit_button_flag = false;
                    }
                    app.submit_button_flag = false;
                },

                showEditCustomerModal(data) {
                    // always open the form at the first section
                    this.activeModalSection = 'oxm-basic';
                    this.$nextTick(() => {
                        if (this.$refs.oxmBody) this.$refs.oxmBody.scrollTop = 0;
                    });
                    if (data.id > 0) {
                        // Helper function to convert null/undefined to empty string
                        const nullToEmpty = (value) => (value === null || value === undefined || value === 'null') ?
                            '' : value;

                        app.customer_name = nullToEmpty(data.customer_name);
                        app.customer_name_ar = nullToEmpty(data.customer_name_ar);
                        app.email = nullToEmpty(data.email);
                        app.phone_number = nullToEmpty(data.phone_number);
                        app.customer_type = nullToEmpty(data.customer_type);
                        app.postal_code = nullToEmpty(data.postal_code);
                        app.commercial_reg_no = nullToEmpty(data.commercial_reg_no);
                        app.vat_reg_no = nullToEmpty(data.vat_reg_no);
                        app.country_name = nullToEmpty(data.country) || "{{ config('constants.UAE') }}";
                        app.city = nullToEmpty(data.city);
                        app.account_no = nullToEmpty(data.account_no);
                        app.cr_no = nullToEmpty(data.CR_no);
                        app.national_address_no = nullToEmpty(data.national_address_no);
                        app.remarks = nullToEmpty(data.remarks);
                        app.address = nullToEmpty(data.address);
                        app.status = data.status !== null && data.status !== undefined ? data.status : '1';
                        app.user_id = nullToEmpty(data.user_id);
                        app.id = data.id;
                        app.employee_id = data.employee_id || '';
                        const balanceAmount = parseFloat(data.balance_amount);
                        app.open_balance = isNaN(balanceAmount) ? 0 : balanceAmount;

                        // Format registration_date for date input (extract date part if datetime)
                        if (data.registration_date) {
                            const dateStr = data.registration_date;
                            // If it's a datetime string, extract just the date part
                            app.registration_date = dateStr.includes(' ') ? dateStr.split(' ')[0] : dateStr;
                        } else {
                            app.registration_date = this.getCurrentDate();
                        }

                        app.formSubmitted = false;
                        app.formErrors = {};

                        app.modelHeading = "Edit Customer";
                        app.modelBtn = "Update";

                        $('#add_customer').modal('show');

                    } else {
                        app.resetForm();
                        app.modelHeading = "Add Customer";
                        app.modelBtn = "Create";
                        app.open_balance = 0;
                        app.registration_date = this.getCurrentDate();
                        $('#add_customer').modal('show');
                    }

                },

                scrollToSection: function(id) {
                    const body = this.$refs.oxmBody;
                    const el = document.getElementById(id);
                    if (body && el) {
                        body.scrollTo({
                            top: el.offsetTop - body.offsetTop - 12,
                            behavior: 'smooth'
                        });
                    } else if (el) {
                        el.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                    this.activeModalSection = id;
                },
                onModalScroll: function() {
                    const body = this.$refs.oxmBody;
                    if (!body) return;
                    let current = this.modalSections[0].id;
                    this.modalSections.forEach(s => {
                        const el = document.getElementById(s.id);
                        if (el && el.offsetTop - body.offsetTop - 40 <= body.scrollTop) current = s.id;
                    });
                    this.activeModalSection = current;
                },
                useCurrentLocation: function() {
                    if (!navigator.geolocation) {
                        Vue.$toast.error('Location is not supported on this device.');
                        return;
                    }
                    this.locating = true;
                    navigator.geolocation.getCurrentPosition(pos => {
                        this.latitude = pos.coords.latitude.toFixed(6);
                        this.longitude = pos.coords.longitude.toFixed(6);
                        this.locating = false;
                    }, () => {
                        this.locating = false;
                        Vue.$toast.error('Could not get your location. Please allow location access.');
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000
                    });
                },
                rowNumber: function(index) {
                    return (this.pagination.from || 1) + index;
                },
                initials: function(name) {
                    if (!name) return '?';
                    return String(name).trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
                },
                avatarColor: function(name) {
                    const colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    let h = 0;
                    String(name || '').split('').forEach(ch => h = (h + ch.charCodeAt(0)) % 997);
                    return colors[h % colors.length];
                },
                setCustomerType: function(type) {
                    if (this.filter_customer_type === type) return;
                    this.filter_customer_type = type;
                    this.filter_employee_id = '';
                    this.getEmployeesList();
                    this.getCustomerList(1);
                },

                getCustomerList: function(page = 1) {
                    const url = "/api/customer/list";
                    this.loading = true;

                    axios.get(url, {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            start_date: this.filter_start_date,
                            end_date: this.filter_end_date,
                            added_by: this.filter_added_by,
                            employee_id: this.filter_employee_id,
                            customer_type: this.filter_customer_type,
                            search: this.search,
                            platform: 'web',
                        }
                    }).then(response => {
                        app.customerList = response.data.data.customers;
                        app.pagination = response.data.data.pagination;
                        app.loading = false;
                    }).catch(() => {
                        app.loading = false;
                    });
                },

                deleteItem(data) {
                    Swal.fire({
                        title: "Are you sure you want to remove " + data.customer_code + "?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/delete/customer", {
                                    data: {
                                        id: data.id,
                                        user_id: this.logged_user_id
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.lo("Error deleting tag:", error);
                                });
                        }
                    });
                },

                resetForm() {
                    app.customer_name = '';
                    app.customer_name_ar = '';
                    app.email = '';
                    app.phone_number = '';
                    app.customer_type = '';
                    app.postal_code = '';
                    app.commercial_reg_no = '';
                    app.vat_reg_no = '',
                        app.country_name = "{{ config('constants.UAE') }}";
                    app.city = '';
                    app.account_no = '';
                    app.cr_no = '';
                    app.national_address_no = '';
                    app.remarks = '';
                    app.address = '';
                    app.status = '1';
                    app.user_id = '';
                    app.id = '';
                    app.employee_id = '';
                    app.opening_balance = '';
                    app.open_balance = 0;
                    app.registration_date = this.getCurrentDate();

                    app.formSubmitted = false;
                    app.formErrors = {};

                    if (this.errors && this.errors.clear) {
                        this.errors.clear();
                    }
                },


                // Assign Special Price
                showAssignPopup: function(data) {
                    // `id` is shared with the customer form; clear it so a new price is never
                    // saved over an existing record by mistake.
                    app.id = '';
                    app.formErrors = {};
                    app.specialPriceList = [];
                    app.customer_id = data.id;
                    app.spCustomerName = data.customer_name;
                    app.modelHeading = "Add Special Price - " + data.customer_name;
                    app.selected_product = '';
                    app.selected_special_price = '';
                    app.special_price_status = "1";
                    app.getAssignedSpecialPriceList();
                    app.$modal.show('assign_product_popup');
                },

                assignProduct: function() {

                    app.submit_button_flag = true;
                    url = "/api/customer/assign-product";

                    let formData = new FormData();
                    formData.append('id', this.id);
                    formData.append('customer_id', this.customer_id);
                    formData.append('product_id', this.selected_product);
                    formData.append('special_price', this.selected_special_price);
                    formData.append('special_price_status', this.special_price_status);
                    formData.append('logged_user_id', this.logged_user_id);

                    axios.post(url, formData).then(function(response) {

                        console.log(response);
                        if (response.data.code == 0) {
                            app.loading = false;

                            app.id = '';
                            app.product_id = '';
                            app.selected_special_price = '';
                            app.selected_product = '';
                            Vue.$toast.success(response.data.message, 'Success Alert');
                            app.submit_button_flag = false;
                            app.formErrors = {};

                            app.getAssignedSpecialPriceList();
                        } else {
                            app.loading = false;
                            Vue.$toast.error('Something went wrong.', 'Danger Alert');

                            app.id = '';
                            app.product_id = '';
                            app.special_price = '';
                            app.selected_product = '';
                            app.submit_button_flag = false;
                            app.$modal.hide('assign_product_popup');
                            app.getAssignedSpecialPriceList();
                        }

                    }).catch(function(err) {
                        app.submit_button_flag = false;
                        console.log(err.response.data.errors);
                        app.formErrors = err.response.data.errors;
                    });
                },

                getSpecialPriceList() {
                    return axios.get('/api/special-price/list', {
                        params: {
                            platform: 'api',
                            product_id: this.selected_product
                        }
                    }).then(response => {
                        app.specialPriceList = response.data.data;
                    }).catch(error => {
                        console.log("Error fetching special prices:", error);
                    });
                },

                getAssignedSpecialPriceList: function() {
                    const url = "/api/customer/assign-product/list";

                    axios.get(url, {
                        params: {
                            customer_id: this.customer_id
                        }
                    }).then(response => {
                        app.assignedSpecialPriceList = response.data.data.special_prices;
                        app.loading = false;
                    });
                },

                editAssignedProduct(data) {
                    if (data.id > 0) {
                        app.id = data.id;
                        app.customer_id = data.customer_id;
                        app.selected_product = data.product_id;
                        app.special_price_status = String(data.status);
                        app.formSubmitted = false;
                        app.formErrors = {};
                        app.modelHeading = "Edit Special Price";
                        app.$nextTick(() => {
                            if (app.$refs.oxsBody) app.$refs.oxsBody.scrollTo({
                                top: 0,
                                behavior: 'smooth'
                            });
                        });

                        app.selected_special_price = data.special_price_id.toString();
                        app.getSpecialPriceList().then(() => {
                            app.selected_special_price = data.special_price_id.toString();
                        }).catch(error => {
                            console.log("Error fetching special price list:", error);
                        });

                        app.$modal.show('assign_product_popup');
                    }
                },

                deleteAssignedProduct(data) {
                    Swal.fire({
                        title: "Are you sure you want to remove " + "?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!",
                        customClass: {
                            popup: 'custom-swal-zindex'
                        }

                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/customer/assign-product/delete", {
                                    data: {
                                        id: data.id
                                    }
                                })
                                .then(response => {
                                    app.getAssignedSpecialPriceList();
                                })
                                .catch(error => {
                                    console.log("Error deleting tag:", error);
                                });
                        }
                    });
                },

                hideAssignPopup() {
                    app.$modal.hide('assign_product_popup');
                    app.id = '';
                    app.selected_product = '';
                    app.selected_special_price = '';
                    app.special_price = '';
                    app.price_id = '';
                },

                onSpecialProductChange() {
                    this.selected_special_price = '';
                    this.specialPriceList = [];
                    if (this.selected_product) this.getSpecialPriceList();
                },

                cancelSpecialPriceEdit() {
                    this.id = '';
                    this.selected_product = '';
                    this.selected_special_price = '';
                    this.specialPriceList = [];
                    this.special_price_status = "1";
                    this.formErrors = {};
                },

                resetFilter: function() {
                    app.search = '';
                    app.filter_added_by = '';
                    app.filter_end_date = '';
                    app.filter_start_date = '';
                    app.filter_employee_id = '';
                    app.filter_customer_type = 'in';
                    app.getCustomerList();
                },

                getExportPdfUrl: function() {
                    const baseUrl = "{{ route('customer.list.pdf') }}";
                    const params = new URLSearchParams();

                    if (this.search) {
                        params.append('search', this.search);
                    }
                    if (this.filter_start_date) {
                        params.append('start_date', this.filter_start_date);
                    }
                    if (this.filter_end_date) {
                        params.append('end_date', this.filter_end_date);
                    }
                    if (this.filter_added_by) {
                        params.append('added_by', this.filter_added_by);
                    }
                    if (this.filter_employee_id) {
                        params.append('employee_id', this.filter_employee_id);
                    }

                    const queryString = params.toString();
                    return queryString ? `${baseUrl}?${queryString}` : baseUrl;
                },

                exportToExcel() {
                    const baseUrl = "{{ route('customer.list.excel') }}";
                    const params = new URLSearchParams();

                    if (this.search) params.append('search', this.search);
                    if (this.filter_start_date) params.append('start_date', this.filter_start_date);
                    if (this.filter_end_date) params.append('end_date', this.filter_end_date);
                    if (this.filter_added_by) params.append('added_by', this.filter_added_by);
                    if (this.filter_employee_id) params.append('employee_id', this.filter_employee_id);
                    if (this.filter_customer_type) params.append('customer_type', this.filter_customer_type);

                    const url = `${baseUrl}?${params.toString()}`;

                    window.open(url, '_blank');
                },


                getProductList(platform) {
                    axios.get('/api/product/list', {
                            params: {
                                platform: 'api',
                                productType: 'Product'
                            }
                        })
                        .then(response => {
                            app.productList = response.data.data.products;
                        })
                        .catch(error => {
                            console.log(error);
                        });
                },

                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.logged_user_id = user.data.id;
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === "superadmin") {
                            $('#user_type').text('Super Admin');
                        }
                        let userImage = user.data.user_image;
                        if (userImage) {
                            $('#user_image').attr('src', this.base_url + '/storage/' + userImage);
                            $('#user_image_header').attr('src', this.base_url + '/storage/' + userImage);
                        } else {
                            const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                            $('#user_image').attr('src', defaultImg);
                            $('#user_image_header').attr('src', defaultImg);
                        }
                    }
                },
                getCurrentDate() {
                    const today = new Date();
                    const year = today.getFullYear();
                    const month = String(today.getMonth() + 1).padStart(2, '0');
                    const day = String(today.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },

                getEmployeeType(userType) {
                    const types = {
                        'salesman': 'Salesman',
                        'sales_man': 'Salesman',
                        'sales_executive': 'Sales Executive',
                        // 'superadmin': 'Admin',
                        // 'admin': 'Admin'
                    };
                    return types[userType] || userType;
                },

                validateEmail() {
                    if (this.email) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(this.email)) {
                            this.$set(this.formErrors, 'email', 'Please enter a valid email address.');
                        } else {
                            this.$delete(this.formErrors, 'email');
                        }
                    } else {
                        this.$delete(this.formErrors, 'email');
                    }
                },

                validateBeforeSubmit() {
                    this.$validator.validateAll();

                    // Validate email format if provided
                    if (this.email) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(this.email)) {
                            this.$set(this.formErrors, 'email', 'Please enter a valid email address.');
                            return; // Stop submission
                        }
                    }

                    console.log(this.errors);
                    if (!this.errors.any()) {
                        this.createCustomer();
                    }
                },

                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.logged_user_id = user.data.id;
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === "superadmin") {
                            $('#user_type').text('Super Admin');
                        }
                        let userImage = user.data.user_image;
                        if (userImage) {
                            $('#user_image').attr('src', this.base_url + '/storage/' + userImage);
                            $('#user_image_header').attr('src', this.base_url + '/storage/' + userImage);
                        } else {
                            const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                            $('#user_image').attr('src', defaultImg);
                            $('#user_image_header').attr('src', defaultImg);
                        }
                    }
                },
                getCurrentDate() {
                    const today = new Date();
                    const year = today.getFullYear();
                    const month = String(today.getMonth() + 1).padStart(2, '0');
                    const day = String(today.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },
                {{-- getEmployeesList() {
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: ['salesman', 'sales_executive', 'superadmin', 'admin','outside_salesman'],
                            customer_type: this.filter_customer_type??'in'

                            // user_type: ['salesman', 'sales_executive']
                        }
                    }).then((response) => {
                        if (response.data.code === 0) {
                            this.employeesList = response.data.data || [];
                        }
                    }).catch((error) => {
                        console.error('Error loading employees:', error);
                    });
                }, --}}


                getEmployeesList() {
                    const userTypes = this.filter_customer_type === 'in' ? ['salesman', 'sales_executive',
                        'superadmin', 'admin'
                    ] : ['outside_salesman'];

                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: userTypes,
                            customer_type: this.filter_customer_type ?? 'in'
                        }
                    }).then((response) => {
                        if (response.data.code === 0) {
                            this.employeesList = response.data.data || [];
                        }
                    }).catch((error) => {
                        console.error('Error loading employees:', error);
                    });
                },
                getEmployeeType(userType) {
                    const types = {
                        'salesman': 'Salesman',
                        'sales_man': 'Salesman',
                        'sales_executive': 'Sales Executive',
                        // 'superadmin': 'Admin',
                        // 'admin': 'Admin'
                    };
                    return types[userType] || userType;
                },
            },

            mounted() {
                this.getLoggedUserInfo();
                this.getCustomerList();
                this.getProductList();
                this.getEmployeesList();
                this.registration_date = this.getCurrentDate();

                $('#add_customer').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            }


        });
    </script>
@endsection
