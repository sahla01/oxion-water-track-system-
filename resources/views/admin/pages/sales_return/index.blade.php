@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    {{-- Page-only tweaks (oxr-). Must stay outside #app: Vue drops <style> tags inside its root. --}}
    <style>
        .oxr .oxo-filter-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr)) auto;
        }

        .oxr .oxo-seg .n {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            margin-left: 5px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            background: rgba(20, 35, 58, .08);
        }

        .oxr .oxo-seg .active .n {
            background: rgba(255, 255, 255, .25);
        }

        .oxr-create {
            margin-left: auto;
        }

        .oxr-rstatus {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .oxr-rstatus i {
            font-size: 13px;
        }

        .oxr-rstatus.approved {
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxr-rstatus.pending {
            color: #c2410c;
            background: #fff1e6;
        }

        .oxr-rstatus.rejected {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxr-tag {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: capitalize;
            color: #4a5d78;
            background: #eef2f7;
        }

        .oxr-tag.full {
            color: #6a2fc9;
            background: #f3edff;
        }

        .oxr-tag.vehicle {
            color: #0891b2;
            background: #e3f6fa;
        }

        .oxr-sub {
            display: block;
            font-size: 11.5px;
            color: var(--oxo-muted);
            margin-top: 2px;
        }

        .oxr-link {
            border: 0;
            background: none;
            padding: 0;
            text-align: left;
        }

        .oxr-link:hover b {
            text-decoration: underline;
        }

        .oxr-ord {
            font-size: 12.5px;
            font-weight: 600;
            color: #4a5d78;
        }

        .oxr-acts {
            display: inline-flex;
            gap: 5px;
        }

        .oxr-ib {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            border: 1px solid #e3eaf3;
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: all .15s;
        }

        .oxr-ib:hover {
            color: #c2185b;
            border-color: rgba(194, 24, 91, .35);
            background: #fff4f8;
        }

        .oxr-ib.ok {
            color: #0f9d63;
            border-color: rgba(15, 157, 99, .3);
            background: #f0fbf6;
        }

        .oxr-ib.ok:hover {
            color: #fff;
            background: #0f9d63;
        }

        .oxr-ib.no {
            color: #e11d48;
            border-color: rgba(225, 29, 72, .3);
            background: #fff5f7;
        }

        .oxr-ib.no:hover {
            color: #fff;
            background: #e11d48;
        }

        .oxr-card-acts {
            display: flex;
            gap: 6px;
        }

        .oxr-card-acts .oxo-edit {
            flex: 1;
            justify-content: center;
        }

        @media (max-width: 1399.98px) {
            .oxr .oxo-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .oxr .oxo-filter-grid {
                grid-template-columns: 1fr 1fr;
            }

            .oxr .oxo-seg {
                overflow-x: auto;
                max-width: 100%;
            }

            .oxr-create {
                width: 100%;
                justify-content: center;
            }
        }

        /* ---------- Create return modal (oxsr-) ---------- */
        .oxsr .oxo-mbody {
            max-height: calc(100vh - 190px);
        }

        .oxsr-grid {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 10px;
            margin-bottom: 10px;
        }

        .oxsr-field {
            margin-bottom: 10px;
        }

        .oxsr-field label {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 5px;
            font-size: 12px;
            font-weight: 700;
            color: #4a5d78;
        }

        .oxsr-field label .req {
            color: #e11d48;
        }

        .oxsr-field label .opt {
            font-weight: 500;
            color: var(--oxo-muted);
        }

        .oxsr-field label>i {
            font-size: 15px;
            color: var(--oxo-muted);
        }

        .oxsr-step {
            width: 18px;
            height: 18px;
            flex: 0 0 auto;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, var(--oxo-brand), var(--oxo-brand-2));
        }

        .oxsr .form-control,
        .oxsr .form-select {
            font-size: 13px;
            border-radius: 10px;
            border: 1.5px solid #e3eaf3;
            background-color: #fff;
            box-shadow: none;
        }

        .oxsr .form-select {
            height: 40px;
        }

        .oxsr .form-control:focus,
        .oxsr .form-select:focus {
            border-color: rgba(194, 24, 91, .45);
            box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
        }

        .oxsr-ico-input {
            position: relative;
        }

        .oxsr-ico-input>i {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--oxo-muted);
            font-size: 15px;
            pointer-events: none;
        }

        .oxsr-ico-input .form-select {
            padding-left: 32px;
        }

        /* select2 inside the modal */
        .oxsr .select2-container--default .select2-selection--single {
            height: 40px;
            border-radius: 10px;
            border: 1.5px solid #e3eaf3;
            background: #fff;
        }

        .oxsr .select2-container--default.select2-container--open .select2-selection--single,
        .oxsr .select2-container--default.select2-container--focus .select2-selection--single {
            border-color: rgba(194, 24, 91, .45);
            box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
        }

        .oxsr .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 37px;
            padding-left: 12px;
            font-size: 13px;
            color: var(--oxo-ink);
        }

        .oxsr .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px;
        }

        .oxsr .select2-dropdown {
            border: 1px solid #e3eaf3;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 18px 40px -20px rgba(20, 35, 58, .45);
        }

        .oxsr .select2-search--dropdown .select2-search__field {
            border-radius: 8px;
            border: 1.5px solid #e3eaf3;
            padding: 6px 10px;
        }

        .oxsr .select2-results__option {
            font-size: 13px;
            padding: 7px 12px;
        }

        .oxsr .select2-container--default .select2-results__option--highlighted[aria-selected],
        .oxsr .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background: linear-gradient(135deg, var(--oxo-brand), var(--oxo-brand-2));
            color: #fff;
        }

        /* selected order summary */
        .oxsr-order {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 12px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: linear-gradient(120deg, #fff, #f2f8ff);
            border: 1px solid #d7e8fb;
        }

        .oxsr-order-main {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .oxsr-order-main .av {
            width: 36px;
            height: 36px;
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

        .oxsr-order-main b {
            color: var(--oxo-water);
            font-size: 14px;
        }

        .oxsr-order-main small {
            color: var(--oxo-muted);
            font-size: 12px;
        }

        .oxsr-order-kv {
            display: flex;
            gap: 18px;
            flex: 0 0 auto;
        }

        .oxsr-order-kv small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--oxo-muted);
        }

        .oxsr-order-kv b {
            font-size: 14px;
            color: var(--oxo-ink);
        }

        .oxsr-hint {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px;
            margin-bottom: 10px;
            border-radius: 14px;
            border: 1.5px dashed #d5deea;
            background: #fff;
        }

        .oxsr-hint>i {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--oxo-water);
            background: #eef6ff;
        }

        .oxsr-hint b {
            display: block;
            font-size: 13px;
            color: var(--oxo-ink);
        }

        .oxsr-hint small {
            font-size: 12px;
            color: var(--oxo-muted);
        }

        .oxsr-link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            border: 0;
            background: none;
            padding: 0;
            font-size: 12px;
            font-weight: 700;
            color: var(--oxo-brand);
        }

        /* item rows */
        .oxsr-items {
            display: grid;
            gap: 6px;
        }

        .oxsr-item {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 150px 150px 92px;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 12px;
            border: 1px solid var(--oxo-border);
            background: #fbfcfe;
            transition: all .15s;
        }

        .oxsr-item:hover {
            border-color: #d7e2ef;
            background: #fff;
        }

        .oxsr-item.added {
            border-color: rgba(15, 157, 99, .35);
            background: #f2fbf7;
        }

        .oxsr-item.done {
            opacity: .55;
        }

        .oxsr-prod {
            min-width: 0;
            line-height: 1.3;
        }

        .oxsr-prod b {
            display: block;
            font-size: 13px;
            color: var(--oxo-ink);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .oxsr-prod small {
            font-size: 11.5px;
            color: var(--oxo-muted);
        }

        .oxsr-qty {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: center;
            column-gap: 6px;
        }

        .oxsr-qty>span {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--oxo-muted);
        }

        .oxsr-qty>small {
            grid-column: 2;
            font-size: 10.5px;
            color: #a0afc2;
            text-align: center;
        }

        .oxsr-qty.bad>small {
            color: #e11d48;
            font-weight: 700;
        }

        .oxsr-stepper {
            display: flex;
            align-items: center;
            height: 32px;
            border-radius: 9px;
            border: 1.5px solid #e3eaf3;
            background: #fff;
            overflow: hidden;
        }

        .oxsr-qty.bad .oxsr-stepper {
            border-color: #f5a3b5;
        }

        .oxsr-stepper button {
            width: 28px;
            height: 100%;
            flex: 0 0 auto;
            border: 0;
            background: #f5f8fc;
            color: #4a5d78;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxsr-stepper button:hover {
            color: var(--oxo-brand);
            background: #fff4f8;
        }

        .oxsr-stepper input {
            width: 100%;
            min-width: 0;
            border: 0;
            outline: 0;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
            color: var(--oxo-ink);
            -moz-appearance: textfield;
        }

        .oxsr-stepper input::-webkit-outer-spin-button,
        .oxsr-stepper input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .oxsr-add {
            height: 32px;
            border-radius: 9px;
            border: 1px solid rgba(31, 141, 232, .3);
            background: #eef6ff;
            color: var(--oxo-water);
            font-size: 12.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: all .15s;
        }

        .oxsr-add:hover:not(:disabled) {
            color: #fff;
            background: var(--oxo-water);
        }

        .oxsr-add:disabled {
            opacity: .45;
            cursor: not-allowed;
        }

        .oxsr-del {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            border: 1px solid rgba(225, 29, 72, .25);
            background: #fff5f7;
            color: #e11d48;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxsr-del:hover {
            color: #fff;
            background: #e11d48;
        }

        /* footer total */
        .oxsr-foot {
            gap: 8px;
        }

        .oxsr-sum {
            margin-right: auto;
            line-height: 1.2;
        }

        .oxsr-sum small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--oxo-muted);
        }

        .oxsr-sum b {
            font-size: 17px;
            font-weight: 800;
            color: var(--oxo-brand);
        }

        .oxsr-sum span {
            margin-left: 6px;
            font-size: 11.5px;
            color: var(--oxo-muted);
        }

        @media (max-width: 767.98px) {
            .oxsr-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .oxsr-order {
                flex-direction: column;
                align-items: flex-start;
            }

            .oxsr-item {
                grid-template-columns: 1fr 1fr;
            }

            .oxsr-prod {
                grid-column: span 2;
            }

            .oxsr-add {
                grid-column: span 2;
            }

            .oxsr-sum span {
                display: block;
                margin-left: 0;
            }
        }

        /* ---------- Return details modal (oxsd-) ---------- */
        .oxsd-status {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: auto;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            text-transform: capitalize;
            background: #fff;
            flex: 0 0 auto;
        }

        .oxsd-status+.x {
            margin-left: 8px !important;
        }

        .oxsd-status.approved {
            color: #0f9d63;
        }

        .oxsd-status.pending {
            color: #c2410c;
        }

        .oxsd-status.rejected {
            color: #e11d48;
        }

        .oxsd-unit {
            font-size: 11px;
            font-weight: 600;
            color: var(--oxo-muted);
        }

        .oxsd-meta {
            display: grid;
            grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 10px;
            padding: 10px 12px;
            margin-bottom: 10px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid var(--oxo-border);
        }

        .oxsd-meta small {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--oxo-muted);
            margin-bottom: 2px;
        }

        .oxsd-meta b {
            font-size: 13px;
            color: var(--oxo-ink);
        }

        .oxsd-dim {
            font-weight: 500;
            color: var(--oxo-muted);
            font-size: 12px;
        }

        .oxsd-cust {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
        }

        .oxsd-cust .av {
            width: 34px;
            height: 34px;
            flex: 0 0 auto;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }

        .oxsd-note {
            display: flex;
            gap: 10px;
            padding: 9px 12px;
            margin-bottom: 10px;
            border-radius: 12px;
            font-size: 13px;
            color: #34465f;
            background: #fffaf0;
            border: 1px solid #fde7c2;
        }

        .oxsd-note>i {
            font-size: 17px;
            color: #d97706;
            margin-top: 1px;
        }

        .oxsd-note small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: #b7791f;
        }

        .oxsd-note.bad {
            background: #fff5f7;
            border-color: #fbd0da;
        }

        .oxsd-note.bad>i,
        .oxsd-note.bad small {
            color: #e11d48;
        }

        .oxsd .oxo-mini tfoot td {
            padding: 7px 8px;
            font-size: 13px;
            border-top: 1px solid var(--oxo-border);
            color: var(--oxo-ink);
        }

        .oxsd-refunds {
            display: grid;
            gap: 6px;
        }

        .oxsd-refund {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 11px;
            background: #f7fbf9;
            border: 1px solid #dff2e8;
        }

        .oxsd-refund>b {
            margin-left: auto;
            font-size: 14px;
            color: var(--oxo-green);
            white-space: nowrap;
        }

        .oxsd-refund-meta {
            min-width: 0;
            font-size: 12px;
            color: var(--oxo-muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .oxsd-mode {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            flex: 0 0 auto;
            padding: 3px 9px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: #6a2fc9;
            background: #f3edff;
        }

        .oxsd-mode.cash {
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxsd-mode.order_balance {
            color: #0891b2;
            background: #e3f6fa;
        }

        .oxsd-mode.bank_transfer {
            color: #1f8de8;
            background: #e8f3fd;
        }

        .oxsd-empty {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px;
            border-radius: 10px;
            font-size: 12.5px;
            color: var(--oxo-muted);
            background: #f7f9fc;
        }

        .oxsd-empty i {
            font-size: 16px;
        }

        .oxsd-reject {
            color: #e11d48;
            background: #fff5f7;
            border-color: rgba(225, 29, 72, .3);
        }

        @media (max-width: 767.98px) {
            .oxsd-meta {
                grid-template-columns: 1fr 1fr;
            }

            .oxsd-cust {
                grid-column: span 2;
            }

            .oxsd-refund {
                flex-wrap: wrap;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo oxr">

                <!-- Page Header -->
                <div class="page-header">
                    <h4 class="page-title">Sales Return</h4>
                    <p class="oxo-sub">Track customer returns, then approve or reject the pending ones.</p>
                </div>

                <!-- Totals across all returns matching the filters -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                        <span class="oxo-stat-ico"><i class="ti ti-receipt-refund"></i></span>
                        <div><span>Returns</span><b>@{{ (summary.returns_count || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:50ms">
                        <span class="oxo-stat-ico"><i class="ti ti-droplet"></i></span>
                        <div><span>Quantity returned</span><b>@{{ (summary.total_quantity || 0).toLocaleString() }}</b>
                        </div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#c2185b;animation-delay:100ms">
                        <span class="oxo-stat-ico"><i class="ti ti-sum"></i></span>
                        <div><span>Return value</span><b>SR @{{ money(summary.total_amount) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#f59e0b;animation-delay:150ms;cursor:pointer"
                        @click="setStatus('pending')" title="Show pending returns">
                        <span class="oxo-stat-ico"><i class="ti ti-hourglass"></i></span>
                        <div><span>Awaiting approval</span><b>@{{ statusCounts.pending || 0 }}</b></div>
                    </div>
                </div>

                <!-- List -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search return no, order no or customer..." v-model="search"
                                @input="onSearchInput" autocomplete="off" spellcheck="false">
                            <button type="button" class="clear" v-if="search" @click="search = ''; getSalesReturnList(1)"
                                aria-label="Clear search"><i class="ti ti-x"></i></button>
                        </div>

                        <div class="oxo-seg" role="tablist" aria-label="Return status">
                            <button type="button" v-for="s in statusTabs" :key="'st' + s.key"
                                :class="{ active: return_status === s.key }" @click="setStatus(s.key)">
                                <i v-if="s.icon" :class="'ti ' + s.icon"></i>@{{ s.label }}<span
                                    class="n">@{{ statusCounts[s.key || 'all'] || 0 }}</span>
                            </button>
                        </div>

                        <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                            @click="showFilters = !showFilters">
                            <i class="ti ti-adjustments-horizontal"></i>Filters
                            <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                        </button>

                        <div class="oxo-toolbar-end">
                            <span>Rows</span>
                            <select v-model="page_length" @change="getSalesReturnList(1)" aria-label="Rows per page">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>

                        <button type="button" class="oxo-btn oxo-btn-primary oxr-create" @click="showCreateReturnModal">
                            <i class="ti ti-square-rounded-plus"></i>Create Return
                        </button>
                    </div>

                    <!-- Filter panel -->
                    <div class="oxo-filters" v-show="showFilters">
                        <div class="oxo-presets">
                            <span>Return date:</span>
                            <button type="button" v-for="p in datePresets" :key="p.key"
                                :class="{ active: activePreset === p.key }" @click="applyPreset(p.key)">@{{ p.label }}</button>
                        </div>
                        <div class="oxo-filter-grid">
                            <div>
                                <label>From</label>
                                <input type="date" class="form-control" v-model="filters.start_date"
                                    @change="activePreset = ''">
                            </div>
                            <div>
                                <label>To</label>
                                <input type="date" class="form-control" v-model="filters.end_date"
                                    @change="activePreset = ''">
                            </div>
                            <div>
                                <label>Returned by</label>
                                <select class="form-select" v-model="filters.returned_by">
                                    <option value="">Anyone</option>
                                    <option v-for="employee in returnedByList" :key="'rb' + employee.id"
                                        :value="employee.id">@{{ employee.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label>Return type</label>
                                <select class="form-select" v-model="filters.return_type">
                                    <option value="">All</option>
                                    <option value="full">Full</option>
                                    <option value="partial">Partial</option>
                                </select>
                            </div>
                            <div>
                                <label>Destination</label>
                                <select class="form-select" v-model="filters.return_destination">
                                    <option value="">All</option>
                                    <option value="godown">Godown</option>
                                    <option value="vehicle">Vehicle</option>
                                </select>
                            </div>
                            <div class="oxo-filter-actions">
                                <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilters"><i
                                        class="ti ti-reload"></i>Reset</button>
                                <button type="button" class="oxo-btn oxo-btn-primary" @click="getSalesReturnList(1)"><i
                                        class="ti ti-filter"></i>Apply</button>
                            </div>
                        </div>
                    </div>

                    <!-- Active filter chips -->
                    <div class="oxo-chips" v-if="activeChips.length">
                        <span class="oxo-chip" v-for="c in activeChips" :key="c.key">
                            @{{ c.label }}
                            <button type="button" @click="clearFilter(c.key)" aria-label="Remove filter"><i
                                    class="ti ti-x"></i></button>
                        </span>
                        <button type="button" class="oxo-chip-clear" @click="resetFilters">Clear all</button>
                    </div>

                    <!-- Desktop table -->
                    <div class="oxo-table-wrap">
                        <table class="oxo-table" id="sales_return_list">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Return</th>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Type</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading && !salesReturnList.length">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td colspan="9">
                                            <div class="oxo-skel"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!salesReturnList || !salesReturnList.length">
                                    <td colspan="9">
                                        <div class="oxo-empty"><i class="ti ti-receipt-off"></i>No returns found</div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in salesReturnList" :key="data.id"
                                    :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                    <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <button type="button" class="oxo-order oxr-link"
                                            @click="showReturnDetailsModal(data)">
                                            <b>@{{ data.return_no }}</b>
                                            <small>@{{ formatDate(data.return_date) }}</small>
                                        </button>
                                    </td>
                                    <td><span class="oxr-ord">@{{ data.order ? data.order.order_no : '-' }}</span></td>
                                    <td>
                                        <div class="oxo-cust">
                                            <span class="av"
                                                :style="{ '--c': avatarColor(customerName(data)) }">@{{ initials(customerName(data)) }}</span>
                                            <div style="min-width:0">
                                                <span :title="customerName(data)">@{{ customerName(data) }}</span>
                                                <small class="oxr-sub" v-if="data.returned_by"><i
                                                        class="ti ti-user"></i> @{{ data.returned_by.name }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxr-tag" :class="data.return_type"
                                            v-if="data.return_type">@{{ data.return_type }}</span>
                                        <span class="oxr-tag" :class="data.return_destination"
                                            v-if="data.return_destination"><i
                                                :class="'ti ' + (data.return_destination === 'vehicle' ? 'ti-truck' : 'ti-building-warehouse')"></i>@{{ data.return_destination }}</span>
                                    </td>
                                    <td class="text-end fw-semibold">@{{ data.total_quantity || 0 }}</td>
                                    <td class="oxo-money">@{{ money(data.total_amount) }}</td>
                                    <td>
                                        <span class="oxr-rstatus" :class="data.return_status || 'pending'">
                                            <i :class="'ti ' + statusIcon(data.return_status)"></i>@{{ data.return_status || 'pending' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="oxr-acts">
                                            <button type="button" class="oxr-ib" @click="showReturnDetailsModal(data)"
                                                title="View details" aria-label="View details"><i
                                                    class="ti ti-eye"></i></button>
                                            <button type="button" class="oxr-ib ok" v-if="data.return_status === 'pending'"
                                                @click="showApproveReturnModal(data)" title="Approve"
                                                aria-label="Approve"><i class="ti ti-check"></i></button>
                                            <button type="button" class="oxr-ib no" v-if="data.return_status === 'pending'"
                                                @click="showRejectReturnModal(data)" title="Reject"
                                                aria-label="Reject"><i class="ti ti-x"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxo-cards">
                        <div class="oxo-empty" v-if="!loading && (!salesReturnList || !salesReturnList.length)">
                            <i class="ti ti-receipt-off"></i>No returns found
                        </div>
                        <div class="oxo-card" v-for="(data, index) in salesReturnList" :key="'m' + data.id"
                            :style="{ animationDelay: (index * 20) + 'ms' }">
                            <div class="oxo-card-top">
                                <div class="oxo-order">
                                    <b>@{{ data.return_no }}</b>
                                    <small>@{{ formatDate(data.return_date) }} · @{{ customerName(data) }}</small>
                                    <small>Order @{{ data.order ? data.order.order_no : '-' }}</small>
                                </div>
                                <span class="oxr-rstatus" :class="data.return_status || 'pending'">@{{ data.return_status || 'pending' }}</span>
                            </div>
                            <div class="oxo-card-amounts">
                                <div><small>Qty</small><b>@{{ data.total_quantity || 0 }}</b></div>
                                <div><small>Amount</small><b>@{{ money(data.total_amount) }}</b></div>
                                <div><small>Type</small><b class="text-capitalize">@{{ data.return_type || '-' }}</b></div>
                            </div>
                            <div class="oxr-card-acts">
                                <button type="button" class="oxo-edit" @click="showReturnDetailsModal(data)"><i
                                        class="ti ti-eye"></i>View</button>
                                <button type="button" class="oxr-ib ok" v-if="data.return_status === 'pending'"
                                    @click="showApproveReturnModal(data)" aria-label="Approve"><i
                                        class="ti ti-check"></i></button>
                                <button type="button" class="oxr-ib no" v-if="data.return_status === 'pending'"
                                    @click="showRejectReturnModal(data)" aria-label="Reject"><i
                                        class="ti ti-x"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="oxo-foot" v-if="pagination.total">
                        <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                            <b>@{{ pagination.total }}</b> returns</span>
                        <ul class="oxo-pager" aria-label="pagination">
                            <li v-if="pagination.current_page > 1">
                                <a href="#" @click.prevent="changePage(pagination.current_page - 1)"
                                    aria-label="Previous"><i class="ti ti-chevron-left"></i></a>
                            </li>
                            <li v-for="page in pagesNumber" :key="'p' + page" :class="{ active: page == isActived }">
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

        <!-- Create Return Modal -->
        <div class="modal fade oxo-modal oxsr" id="create_return_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="max-width:920px">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-receipt-refund"></i></span>
                        <div style="min-width:0">
                            <h5>Create Sales Return</h5>
                            <p class="text-truncate">Pick an order, choose what's coming back and who returned it.</p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>

                    <div class="oxo-mbody">
                        <!-- Step 1: order + returned by -->
                        <div class="oxsr-grid">
                            <div class="oxsr-field">
                                <label><span class="oxsr-step">1</span>Order <span class="req">*</span></label>
                                <select class="form-control" id="select2-order-search" style="width: 100%;">
                                    <option value="">Select Order</option>
                                </select>
                            </div>
                            <div class="oxsr-field">
                                <label><span class="oxsr-step">2</span>Returned by <span class="req">*</span></label>
                                <div class="oxsr-ico-input">
                                    <i class="ti ti-user"></i>
                                    <select class="form-select" v-model="returnedById" required>
                                        <option :value="null" disabled>Select employee</option>
                                        <option v-for="employee in returnedByList" :key="employee.id"
                                            :value="employee.id">
                                            @{{ employee.name }} (@{{ getEmployeeType(employee.user_type) }})
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Selected order summary -->
                        <div class="oxsr-order" v-if="selectedOrder">
                            <div class="oxsr-order-main">
                                <span class="av"
                                    :style="{ '--c': avatarColor(selectedOrder.customer ? selectedOrder.customer.customer_name : '') }">@{{ initials(selectedOrder.customer ? selectedOrder.customer.customer_name : '') }}</span>
                                <div style="min-width:0">
                                    <b>@{{ selectedOrder.order_no }}</b>
                                    <small class="text-truncate d-block">@{{ selectedOrder.customer ? selectedOrder.customer.customer_name : 'N/A' }}<template
                                            v-if="selectedOrder.order_date"> ·
                                            @{{ formatDate(selectedOrder.order_date) }}</template></small>
                                </div>
                            </div>
                            <div class="oxsr-order-kv">
                                <div><small>Items</small><b>@{{ (selectedOrder.order_items || []).length }}</b></div>
                                <div><small>Order total</small><b>SR @{{ money(selectedOrder.total_amount) }}</b></div>
                            </div>
                        </div>

                        <!-- Empty state before an order is chosen -->
                        <div class="oxsr-hint" v-else>
                            <i class="ti ti-search"></i>
                            <div><b>Search for an order to begin</b><small>Type an order number or customer name in
                                    the box above.</small></div>
                        </div>

                        <!-- Step 3: pick items -->
                        <div class="oxo-box" style="--c:#1f8de8" v-if="selectedOrder && selectedOrder.order_items">
                            <div class="oxo-box-head">
                                <h6><span class="oxsr-step">3</span>Items to return</h6>
                                <button type="button" class="oxsr-link" @click="addAllReturnItems"
                                    v-if="selectedOrder.order_items.length > 1"><i class="ti ti-checks"></i>Return
                                    everything</button>
                            </div>
                            <div class="oxsr-items">
                                <div class="oxsr-item" v-for="item in selectedOrder.order_items" :key="item.id"
                                    :class="{ added: isReturnItemAdded(item), done: !getMaxReturnableQty(item) && !getMaxReturnableFreeQty(item) }">
                                    <div class="oxsr-prod">
                                        <b>@{{ item.product ? item.product.product_name : '-' }}</b>
                                        <small>Ordered @{{ item.quantity }}<template v-if="Number(item.free_quantity)"> +
                                                @{{ item.free_quantity }} free</template> · SR @{{ money(item.price) }}
                                            <template v-if="Number(item.returned_quantity)"> · @{{ item.returned_quantity }}
                                                already returned</template></small>
                                    </div>

                                    <div class="oxsr-qty" :class="{ bad: returnItems[item.id] > getMaxReturnableQty(item) }">
                                        <span>Qty</span>
                                        <div class="oxsr-stepper">
                                            <button type="button" @click="stepReturnQty('returnItems', item, -1)"
                                                aria-label="Less"><i class="ti ti-minus"></i></button>
                                            <input type="number" v-model.number="returnItems[item.id]"
                                                :max="getMaxReturnableQty(item)" min="0"
                                                @input="validateReturnQty(item)">
                                            <button type="button" @click="stepReturnQty('returnItems', item, 1)"
                                                aria-label="More"><i class="ti ti-plus"></i></button>
                                        </div>
                                        <small>max @{{ getMaxReturnableQty(item) }}</small>
                                    </div>

                                    <div class="oxsr-qty" v-if="getMaxReturnableFreeQty(item) > 0 || Number(item.free_quantity)"
                                        :class="{ bad: returnFreeItems[item.id] > getMaxReturnableFreeQty(item) }">
                                        <span>Free</span>
                                        <div class="oxsr-stepper">
                                            <button type="button" @click="stepReturnQty('returnFreeItems', item, -1)"
                                                aria-label="Less"><i class="ti ti-minus"></i></button>
                                            <input type="number" v-model.number="returnFreeItems[item.id]"
                                                :max="getMaxReturnableFreeQty(item)" min="0"
                                                @input="validateReturnFreeQty(item)">
                                            <button type="button" @click="stepReturnQty('returnFreeItems', item, 1)"
                                                aria-label="More"><i class="ti ti-plus"></i></button>
                                        </div>
                                        <small>max @{{ getMaxReturnableFreeQty(item) }}</small>
                                    </div>
                                    <div class="oxsr-qty" v-else></div>

                                    <button type="button" class="oxsr-add" @click="addReturnItem(item)"
                                        :disabled="!(returnItems[item.id] > 0 || returnFreeItems[item.id] > 0) ||
                                            returnItems[item.id] > getMaxReturnableQty(item) ||
                                            returnFreeItems[item.id] > getMaxReturnableFreeQty(item)">
                                        <i :class="'ti ' + (isReturnItemAdded(item) ? 'ti-refresh' : 'ti-plus')"></i>
                                        @{{ isReturnItemAdded(item) ? 'Update' : 'Add' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Selected items -->
                        <div class="oxo-box" style="--c:#0f9d63" v-if="returnItemsList.length > 0">
                            <div class="oxo-box-head">
                                <h6><i class="ti ti-shopping-cart"></i>Returning (@{{ returnItemsList.length }})</h6>
                            </div>
                            <div class="table-responsive">
                                <table class="oxo-mini">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th class="r">Qty</th>
                                            <th class="r">Free</th>
                                            <th class="r">Price</th>
                                            <th class="r">Total</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in returnItemsList" :key="index">
                                            <td><b>@{{ item.product_name }}</b></td>
                                            <td class="r">@{{ item.return_quantity }}</td>
                                            <td class="r">@{{ item.free_quantity || 0 }}</td>
                                            <td class="r">@{{ money(item.price) }}</td>
                                            <td class="r"><b>@{{ money(item.total) }}</b></td>
                                            <td class="r" style="width:36px">
                                                <button type="button" class="oxsr-del" @click="removeReturnItem(index)"
                                                    aria-label="Remove"><i class="ti ti-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Reason -->
                        <div class="oxsr-field mb-0">
                            <label><i class="ti ti-message-2"></i>Return reason <span
                                    class="opt">(optional)</span></label>
                            <textarea class="form-control" v-model="returnReason" rows="2"
                                placeholder="e.g. damaged bottles, wrong product, customer cancelled..."></textarea>
                        </div>
                    </div>

                    <div class="oxo-mfoot oxsr-foot">
                        <div class="oxsr-sum">
                            <small>Return total</small>
                            <b>SR @{{ money(calculateReturnTotal()) }}</b>
                            <span>@{{ returnItemsList.length }} item(s) ·
                                @{{ returnItemsList.reduce((s, i) => s + (Number(i.return_quantity) || 0) + (Number(i.free_quantity) || 0), 0) }}
                                qty</span>
                        </div>
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="oxo-btn oxo-btn-primary" @click="createSalesReturn"
                            :disabled="returnItemsList.length === 0 || !returnedById || creatingReturn">
                            <span v-if="creatingReturn" class="oxo-spin"></span><i v-else class="ti ti-check"></i>
                            @{{ creatingReturn ? 'Creating...' : 'Create Return' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Return Details Modal -->
        <div class="modal fade oxo-modal oxsd" id="return_details_modal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document" style="max-width:780px">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-receipt-refund"></i></span>
                        <div style="min-width:0">
                            <h5>Return @{{ selectedReturn ? selectedReturn.return_no : '' }}</h5>
                            <p class="text-truncate" v-if="selectedReturn">
                                Order @{{ selectedReturn.order ? selectedReturn.order.order_no : '-' }} ·
                                @{{ formatDate(selectedReturn.return_date) }}</p>
                        </div>
                        <span class="oxsd-status" v-if="selectedReturn"
                            :class="selectedReturn.return_status || 'pending'">
                            <i :class="'ti ' + statusIcon(selectedReturn.return_status)"></i>@{{ selectedReturn.return_status || 'pending' }}
                        </span>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>

                    <div class="oxo-mbody" v-if="selectedReturn">
                        <!-- Totals -->
                        <div class="oxo-totals mb-2">
                            <div class="oxo-total"><small>Return value</small><b>SR
                                    @{{ money(selectedReturn.total_amount) }}</b></div>
                            <div class="oxo-total paid"><small>Refunded</small><b>SR
                                    @{{ money(detailRefundTotal) }}</b></div>
                            <div class="oxo-total"><small>Quantity</small><b>@{{ selectedReturn.total_quantity || 0 }}
                                    <span class="oxsd-unit">pcs</span></b></div>
                        </div>

                        <!-- Who / what -->
                        <div class="oxsd-meta">
                            <div class="oxsd-cust">
                                <span class="av"
                                    :style="{ '--c': avatarColor(customerName(selectedReturn)) }">@{{ initials(customerName(selectedReturn)) }}</span>
                                <div style="min-width:0">
                                    <small>Customer</small>
                                    <b class="text-truncate d-block">@{{ customerName(selectedReturn) }}</b>
                                </div>
                            </div>
                            <div class="oxsd-kv">
                                <small><i class="ti ti-user"></i>Returned by</small>
                                <b>@{{ selectedReturn.returned_by ? selectedReturn.returned_by.name : '-' }}</b>
                            </div>
                            <div class="oxsd-kv" v-if="selectedReturn.approved_by">
                                <small><i class="ti ti-user-check"></i>Approved by</small>
                                <b>@{{ selectedReturn.approved_by.name }}<span class="oxsd-dim"
                                        v-if="selectedReturn.approved_date"> ·
                                        @{{ formatDate(selectedReturn.approved_date) }}</span></b>
                            </div>
                            <div class="oxsd-kv">
                                <small><i class="ti ti-tag"></i>Type</small>
                                <div class="d-flex gap-1 flex-wrap">
                                    <span class="oxr-tag" :class="selectedReturn.return_type"
                                        v-if="selectedReturn.return_type">@{{ selectedReturn.return_type }}</span>
                                    <span class="oxr-tag" :class="selectedReturn.return_destination"
                                        v-if="selectedReturn.return_destination"><i
                                            :class="'ti ' + (selectedReturn.return_destination === 'vehicle' ? 'ti-truck' : 'ti-building-warehouse')"></i>@{{ selectedReturn.return_destination }}</span>
                                    <b v-if="!selectedReturn.return_type && !selectedReturn.return_destination">-</b>
                                </div>
                            </div>
                        </div>

                        <!-- Reason / rejection note -->
                        <div class="oxsd-note" v-if="selectedReturn.return_reason">
                            <i class="ti ti-message-2"></i>
                            <div><small>Return reason</small>@{{ selectedReturn.return_reason }}</div>
                        </div>
                        <div class="oxsd-note bad" v-if="selectedReturn.return_status === 'rejected'">
                            <i class="ti ti-circle-x"></i>
                            <div><small>Rejected<template v-if="selectedReturn.rejected_date"> on
                                        @{{ formatDate(selectedReturn.rejected_date) }}</template></small>@{{ selectedReturn.rejection_reason || 'No reason given.' }}
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="oxo-box" style="--c:#1f8de8">
                            <div class="oxo-box-head">
                                <h6><i class="ti ti-package"></i>Returned items
                                    (@{{ (selectedReturn.return_items || []).length }})</h6>
                            </div>
                            <div class="table-responsive">
                                <table class="oxo-mini">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th class="r">Qty</th>
                                            <th class="r">Free</th>
                                            <th class="r">Price</th>
                                            <th class="r">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in selectedReturn.return_items" :key="item.id">
                                            <td><b>@{{ item.product ? item.product.product_name : '-' }}</b></td>
                                            <td class="r">@{{ item.return_quantity }}</td>
                                            <td class="r">@{{ item.free_quantity || 0 }}</td>
                                            <td class="r">@{{ money(item.price) }}</td>
                                            <td class="r"><b>@{{ money(item.total) }}</b></td>
                                        </tr>
                                        <tr v-if="!(selectedReturn.return_items || []).length">
                                            <td colspan="5" class="text-center text-muted">No items</td>
                                        </tr>
                                    </tbody>
                                    <tfoot v-if="(selectedReturn.return_items || []).length > 1">
                                        <tr>
                                            <td><b>Total</b></td>
                                            <td class="r"><b>@{{ selectedReturn.total_quantity || 0 }}</b></td>
                                            <td></td>
                                            <td></td>
                                            <td class="r"><b>@{{ money(selectedReturn.total_amount) }}</b></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Refunds -->
                        <div class="oxo-box mb-0" style="--c:#0f9d63">
                            <div class="oxo-box-head">
                                <h6><i class="ti ti-cash"></i>Refunds
                                    (@{{ (selectedReturn.return_payments || []).length }})</h6>
                            </div>
                            <div class="oxsd-refunds" v-if="(selectedReturn.return_payments || []).length">
                                <div class="oxsd-refund" v-for="payment in selectedReturn.return_payments"
                                    :key="payment.id">
                                    <span class="oxsd-mode" :class="payment.refund_mode"><i
                                            :class="'ti ' + refundModeIcon(payment.refund_mode)"></i>@{{ refundModeLabel(payment.refund_mode) }}</span>
                                    <div class="oxsd-refund-meta">
                                        @{{ formatDate(payment.refund_date) }}
                                        <template v-if="payment.user"> · by @{{ payment.user.name }}</template>
                                        <template v-if="payment.description"> · @{{ payment.description }}</template>
                                    </div>
                                    <b>SR @{{ money(payment.refund_amount) }}</b>
                                </div>
                            </div>
                            <div class="oxsd-empty" v-else>
                                <i class="ti ti-cash-off"></i>
                                @{{ selectedReturn.return_status === 'pending' ? 'Refunds are set when the return is approved.' : 'No refunds recorded.' }}
                            </div>
                        </div>
                    </div>

                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal"
                            :style="selectedReturn && selectedReturn.return_status === 'pending' ? 'margin-right:auto' : ''">Close</button>
                        <template v-if="selectedReturn && selectedReturn.return_status === 'pending'">
                            <button type="button" class="oxo-btn oxsd-reject" @click="rejectFromDetails"><i
                                    class="ti ti-x"></i>Reject</button>
                            <button type="button" class="oxo-btn oxo-btn-green" @click="approveFromDetails"><i
                                    class="ti ti-check"></i>Approve</button>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approve Return Modal -->
        <div class="modal fade" id="approve_return_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Approve Sales Return</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <template v-if="returnToApprove">
                            <div class="mb-3">
                                <strong>Return No:</strong> @{{ returnToApprove.return_no || 'Pending' }}
                            </div>
                            <div class="mb-3">
                                <strong>Return Amount:</strong> @{{ parseFloat(returnToApprove.total_amount).toFixed(2) }}
                            </div>
                            <div class="mb-3" v-if="orderForApprove">
                                <div class="alert alert-info">
                                    <strong>Order Balance Amount:</strong> @{{ parseFloat(orderForApprove.balance_amount || 0).toFixed(2) }}
                                    <br>
                                    {{-- <small v-if="orderForApprove.balance_amount > 0">
                                        <i class="ti ti-info-circle"></i> Refund will be taken from balance amount first.
                                    </small> --}}
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Return Destination</label>
                                <select class="form-select" v-model="returnDestination"
                                    @change="onReturnDestinationChange">
                                    <option value="godown">Godown</option>
                                    <option value="vehicle">Vehicle</option>
                                </select>
                            </div>
                            <div class="mb-3" v-if="returnDestination === 'vehicle'">
                                <label class="form-label">Select Salesman</label>
                                <select class="form-select" v-model="selectedSalesmanId">
                                    <option value="">Select Salesman</option>
                                    <option v-for="salesman in salesmanList" :value="salesman.id">
                                        @{{ salesman.name }} (@{{ salesman.phone_number || 'N/A' }})
                                    </option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" v-model="approvePassword"
                                    placeholder="Enter password to approve">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Refund Details</label>
                                <div class="alert alert-warning mb-2"
                                    v-if="orderForApprove && orderForApprove.balance_amount > 0 && orderForApprove.balance_amount>=returnAmount ">
                                    <small>
                                        <i class="ti ti-alert-circle"></i>
                                        Refund amount (@{{ parseFloat(returnToApprove.total_amount).toFixed(2) }}) will be deducted from order balance amount
                                        (@{{ parseFloat(orderForApprove.balance_amount || 0).toFixed(2) }}).
                                        {{-- <span
                                            v-if="parseFloat(returnToApprove.total_amount) > parseFloat(orderForApprove.balance_amount || 0)">
                                            Remaining @{{ (parseFloat(returnToApprove.total_amount) - parseFloat(orderForApprove.balance_amount || 0)).toFixed(2) }} will be refunded from paid amount.
                                        </span> --}}
                                    </small>
                                </div>
                                <div class="alert alert-warning mb-2"
                                    v-else-if="orderForApprove && orderForApprove.balance_amount > 0 && orderForApprove.balance_amount<returnAmount ">
                                    <small>
                                        <i class="ti ti-alert-circle"></i>
                                        Refund amount (@{{ parseFloat(returnToApprove.total_amount).toFixed(2) }}) will be deducted from order balance amount
                                        (@{{ parseFloat(orderForApprove.balance_amount || 0).toFixed(2) }}).
                                        <span
                                            v-if="parseFloat(returnToApprove.total_amount) > parseFloat(orderForApprove.balance_amount || 0)">
                                            Remaining @{{ (parseFloat(returnToApprove.total_amount) - parseFloat(orderForApprove.balance_amount || 0)).toFixed(2) }} will be refunded later or deducted from
                                            previous pending orders.
                                        </span>
                                    </small>
                                </div>
                                <div class="alert alert-warning mb-2"
                                    v-else-if="orderForApprove && orderForApprove.balance_amount == 0">
                                    <small>
                                        <i class="ti ti-alert-circle"></i>
                                        Retrun amount (@{{ parseFloat(returnToApprove.total_amount).toFixed(2) }}) will be refunded later or deducted from
                                        other pending orders.
                                        (@{{ parseFloat(orderForApprove.balance_amount || 0).toFixed(2) }})
                                    </small>
                                </div>

                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" @click="approveSalesReturn"
                            :disabled="!approvePassword  || (
                                returnDestination === 'vehicle' && !
                                selectedSalesmanId)">
                            Approve Return
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Return Modal -->
        <div class="modal fade" id="reject_return_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Sales Return</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <template v-if="returnToReject">
                            <div class="mb-3">
                                <strong>Return No:</strong> @{{ returnToReject.return_no }}
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" v-model="rejectPassword"
                                    placeholder="Enter password to reject">
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" @click="rejectSalesReturn"
                            :disabled="!rejectPassword">
                            Reject Return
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
                loading: false,
                base_url: "{{ url('/') }}",
                salesReturnList: [],
                selectedReturn: null,
                returnToApprove: null,
                returnToReject: null,
                search: '',
                return_status: '',
                page_length: '25',
                searchTimer: null,
                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,
                showFilters: false,
                activePreset: '',
                filters: {
                    start_date: '',
                    end_date: '',
                    returned_by: '',
                    return_type: '',
                    return_destination: '',
                },
                summary: {
                    returns_count: 0,
                    total_quantity: 0,
                    total_amount: 0
                },
                statusCounts: {
                    all: 0,
                    pending: 0,
                    approved: 0,
                    rejected: 0
                },
                statusTabs: [{
                        key: '',
                        label: 'All',
                        icon: ''
                    },
                    {
                        key: 'pending',
                        label: 'Pending',
                        icon: 'ti-hourglass'
                    },
                    {
                        key: 'approved',
                        label: 'Approved',
                        icon: 'ti-circle-check'
                    },
                    {
                        key: 'rejected',
                        label: 'Rejected',
                        icon: 'ti-circle-x'
                    },
                ],
                datePresets: [{
                        key: 'today',
                        label: 'Today'
                    },
                    {
                        key: 'yesterday',
                        label: 'Yesterday'
                    },
                    {
                        key: 'week',
                        label: 'Last 7 days'
                    },
                    {
                        key: 'month',
                        label: 'This month'
                    },
                    {
                        key: 'lastmonth',
                        label: 'Last month'
                    },
                ],
                formErrors: {},
                // Create Return
                availableOrders: [],
                selectedOrderId: null,
                selectedOrder: null,
                returnItems: {},
                returnFreeItems: {},
                returnItemsList: [],
                returnReason: '',
                returnedById: null,
                returnedByList: [],
                creatingReturn: false,
                // Approve Return
                approvePassword: '',
                refundRows: [{
                    refund_mode: 'cash',
                    refund_amount: 0
                }],
                returnDestination: 'godown',
                selectedSalesmanId: null,
                salesmanList: [],
                orderForApprove: null,
                // Reject Return
                rejectPassword: '',
                user_id: null,
                returnAmount: 0,
                actualReturnAmount:0,
            },
            computed: {
                detailRefundTotal: function() {
                    const pays = (this.selectedReturn && this.selectedReturn.return_payments) || [];
                    return pays.reduce((sum, p) => sum + (parseFloat(p.refund_amount) || 0), 0);
                },
                activeFilterCount: function() {
                    const f = this.filters;
                    return [f.start_date || f.end_date, f.returned_by, f.return_type, f.return_destination].filter(
                        Boolean).length;
                },
                activeChips: function() {
                    const f = this.filters;
                    const chips = [];
                    if (f.start_date || f.end_date) chips.push({
                        key: 'date',
                        label: (f.start_date || '…') + ' → ' + (f.end_date || '…')
                    });
                    if (f.returned_by) {
                        const e = this.returnedByList.find(x => x.id == f.returned_by);
                        chips.push({
                            key: 'returned_by',
                            label: 'Returned by: ' + (e ? e.name : f.returned_by)
                        });
                    }
                    if (f.return_type) chips.push({
                        key: 'return_type',
                        label: 'Type: ' + f.return_type
                    });
                    if (f.return_destination) chips.push({
                        key: 'return_destination',
                        label: 'Destination: ' + f.return_destination
                    });
                    return chips;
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
            },
            methods: {
                getSalesReturnList: function(page = 1) {
                    // modal callbacks call this with no page: keep the user on the page they were on
                    if (typeof page !== 'number') page = this.pagination.current_page || 1;
                    this.loading = true;
                    axios.get("{{ route('sales-return.list') }}", {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            return_status: this.return_status,
                            start_date: this.filters.start_date,
                            end_date: this.filters.end_date,
                            returned_by: this.filters.returned_by,
                            return_type: this.filters.return_type,
                            return_destination: this.filters.return_destination,
                            platform: 'web'
                        }
                    }).then((response) => {
                        if (response.data.status === 'Success') {
                            const d = response.data.data || {};
                            this.salesReturnList = d.sales_returns || [];
                            this.pagination = d.pagination || this.pagination;
                            if (d.summary) this.summary = d.summary;
                            if (d.status_counts) this.statusCounts = d.status_counts;
                        }
                        this.loading = false;
                    }).catch((error) => {
                        console.error('Error:', error);
                        this.loading = false;
                    });
                },
                changePage: function(page) {
                    this.getSalesReturnList(page);
                },
                // wait until typing pauses, and always search from page 1
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getSalesReturnList(1), 350);
                },
                setStatus(key) {
                    this.return_status = key;
                    this.getSalesReturnList(1);
                },
                ymd(d) {
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d
                        .getDate()).padStart(2, '0');
                },
                applyPreset(key) {
                    const now = new Date();
                    let from = new Date(now),
                        to = new Date(now);
                    if (key === 'yesterday') {
                        from.setDate(now.getDate() - 1);
                        to = new Date(from);
                    } else if (key === 'week') {
                        from.setDate(now.getDate() - 6);
                    } else if (key === 'month') {
                        from = new Date(now.getFullYear(), now.getMonth(), 1);
                    } else if (key === 'lastmonth') {
                        from = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                        to = new Date(now.getFullYear(), now.getMonth(), 0);
                    }
                    this.filters.start_date = this.ymd(from);
                    this.filters.end_date = this.ymd(to);
                    this.activePreset = key;
                    this.getSalesReturnList(1);
                },
                clearFilter(key) {
                    if (key === 'date') {
                        this.filters.start_date = '';
                        this.filters.end_date = '';
                        this.activePreset = '';
                    } else {
                        this.filters[key] = '';
                    }
                    this.getSalesReturnList(1);
                },
                resetFilters() {
                    this.filters = {
                        start_date: '',
                        end_date: '',
                        returned_by: '',
                        return_type: '',
                        return_destination: '',
                    };
                    this.activePreset = '';
                    this.getSalesReturnList(1);
                },
                money(value) {
                    const n = parseFloat(value) || 0;
                    return n.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },
                rowNumber(index) {
                    return (this.pagination.from || 1) + index;
                },
                customerName(row) {
                    if (row && row.display_customer && row.display_customer.name) return row.display_customer.name;
                    return row && row.customer ? row.customer.customer_name : 'N/A';
                },
                initials(name) {
                    if (!name) return '?';
                    return String(name).trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
                },
                avatarColor(name) {
                    const colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    let h = 0;
                    String(name || '').split('').forEach(ch => h = (h + ch.charCodeAt(0)) % 997);
                    return colors[h % colors.length];
                },
                statusIcon(status) {
                    const icons = {
                        approved: 'ti-circle-check',
                        rejected: 'ti-circle-x'
                    };
                    return icons[status] || 'ti-hourglass';
                },
                formatDate(value) {
                    if (!value) return '';
                    const date = new Date(value);
                    return date.toLocaleDateString();
                },
                showCreateReturnModal() {
                    this.resetCreateReturnForm();
                    this.loadReturnedByList();
                    $('#create_return_modal').modal('show');

                    // Initialize Select2 after modal is fully shown
                    var self = this;
                    $('#create_return_modal').one('shown.bs.modal', function() {
                        setTimeout(function() {
                            self.initOrderSelect2();
                        }, 200);
                    });
                },
                loadReturnedByList() {
                    var self = this;
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: ['salesman', 'sales_man', 'sales_executive', 'superadmin', 'admin']
                        }
                        
                    }).then(function(response) {
                        if (response.data.code === 0) {
                            app.returnedByList = response.data.data || [];
                        }
                    }).catch(function(error) {
                        console.error('Error loading employees:', error);
                    });
                },
                getEmployeeType(userType) {
                    const types = {
                        'salesman': 'Salesman',
                        'sales_man': 'Salesman',
                        'sales_executive': 'Sales Executive',
                        'superadmin': 'Admin',
                        'admin': 'Admin'
                    };
                    return types[userType] || userType;
                },
                initOrderSelect2() {
                    const $sel = $('#select2-order-search');

                    // Destroy any existing Select2 instance completely
                    if ($sel.hasClass('select2-hidden-accessible')) {
                        $sel.select2('destroy');
                    }

                    // Remove any existing Select2 data and events
                    $sel.removeData('select2');
                    $sel.off('select2:open select2:close select2:select');

                    // Clear the select element but keep the placeholder option
                    if ($sel.find('option').length === 0 || ($sel.find('option').length === 1 && $sel.find('option')
                            .val() !== '')) {
                        $sel.empty().append('<option value="">Select Order</option>');
                    }

                    var self = this;

                    $sel.select2({
                        dropdownParent: $('#create_return_modal'),
                        placeholder: 'Type to search order by order number or customer name',
                        allowClear: true,
                        width: '100%',
                        minimumInputLength: 0,
                        language: {
                            inputTooShort: function() {
                                return 'Type to search...';
                            },
                            searching: function() {
                                return 'Searching...';
                            },
                            noResults: function() {
                                return 'No orders found';
                            }
                        },
                        ajax: {
                            url: '/api/orders-for-return',
                            dataType: 'json',
                            delay: 300,
                            type: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            data: function(params) {
                                var query = {
                                    search: params.term || '',
                                    platform: 'api',
                                    page: params.page || 1,
                                    per_page: 50
                                };
                                console.log('Select2 AJAX Request:', query);
                                return query;
                            },
                            processResults: function(data, params) {
                                params.page = params.page || 1;

                                console.log('Select2 AJAX Response:', data);

                                if (data.status === 'Success') {
                                    var orders = data.data.orders || [];
                                    var pagination = data.data.pagination || {};

                                    return {
                                        results: orders.map(function(order) {
                                            return {
                                                id: order.id,
                                                text: order.order_no + ' - ' + (order.customer ?
                                                        order.customer.customer_name : 'N/A') +
                                                    ' (Amount: ' + parseFloat(order
                                                        .total_amount || 0).toFixed(2) + ')',
                                                order: order
                                            };
                                        }),
                                        pagination: {
                                            more: pagination.more === true
                                        }
                                    };
                                }
                                return {
                                    results: [],
                                    pagination: {
                                        more: false
                                    }
                                };
                            },
                            error: function(xhr, status, error) {
                                console.error('Select2 AJAX Error:', error, xhr);
                            },
                            cache: false
                        }
                    });

                    // Ensure search input is enabled when dropdown opens
                    $sel.on('select2:open', function() {
                        setTimeout(function() {
                            var $searchInput = $('.select2-container--open .select2-search__field');
                            if ($searchInput.length) {
                                $searchInput.prop('disabled', false);
                                $searchInput.attr('readonly', false);
                                $searchInput.focus();
                            }
                        }, 50);
                    });

                    // Listen to Select2 change event and update Vue
                    $sel.on('change', function(e) {
                        var selectedData = $sel.select2('data');
                        if (selectedData && selectedData.length > 0) {
                            var selectedOrder = selectedData[0].order;
                            if (selectedOrder) {
                                self.selectedOrderId = selectedData[0].id;
                                self.selectedOrder = selectedOrder;
                                // If order_items not loaded, fetch full details
                                if (!self.selectedOrder.order_items || self.selectedOrder.order_items
                                    .length === 0) {
                                    self.loadOrderDetails();
                                } else {
                                    // Set default return quantities
                                    self.setDefaultReturnQuantities();
                                }
                            } else {
                                // If order not in data, fetch it
                                self.selectedOrderId = selectedData[0].id;
                                self.loadOrderDetails();
                            }
                        } else {
                            self.selectedOrderId = null;
                            self.selectedOrder = null;
                            self.returnItems = {};
                        }
                    });
                },
                loadOrderDetails() {
                    if (!this.selectedOrderId) {
                        this.selectedOrder = null;
                        return;
                    }
                    // Fetch full order details with order_items
                    var self = this;
                    axios.get('/api/orders-for-return', {
                        params: {
                            platform: 'api',
                            search: this.selectedOrderId.toString(),
                            per_page: 100
                        }
                    }).then(function(response) {
                        if (response.data.status === 'Success') {
                            var orders = response.data.data.orders || [];
                            var order = orders.find(o => o.id == self.selectedOrderId);
                            if (order) {
                                self.selectedOrder = order;
                                // Set default return quantities after order is loaded
                                self.setDefaultReturnQuantities();
                            }
                        }
                    }).catch(function(error) {
                        console.error('Error loading order details:', error);
                    });
                },
                setDefaultReturnQuantities() {
                    if (!this.selectedOrder || !this.selectedOrder.order_items) {
                        return;
                    }

                    // Reset return items object
                    this.returnItems = {};
                    this.returnFreeItems = {};

                    // Set default return quantity to ordered quantity for each item
                    var self = this;
                    this.selectedOrder.order_items.forEach(function(item) {
                        var maxReturnable = self.getMaxReturnableQty(item);
                        // Set default to max returnable (ordered qty - already returned)
                        self.$set(self.returnItems, item.id, maxReturnable);

                        var maxReturnableFree = self.getMaxReturnableFreeQty(item);
                        self.$set(self.returnFreeItems, item.id, maxReturnableFree);
                    });
                },
                getMaxReturnableQty(item) {
                    // Get the maximum quantity that can be returned
                    // This considers already returned quantity if any
                    var orderedQty = parseInt(item.quantity) || 0;
                    var alreadyReturned = parseInt(item.returned_quantity) || 0;
                    return Math.max(0, orderedQty - alreadyReturned);
                },
                getMaxReturnableFreeQty(item) {
                    // Get the maximum free quantity that can be returned
                    var freeQty = parseInt(item.free_quantity) || 0;
                    var alreadyReturnedQty = parseInt(item.returned_free_quantity) || 0;
                    // TODO: Track returned free quantity if needed in future
                    return Math.max(0, freeQty - alreadyReturnedQty);
                },
                validateReturnFreeQty(item) {
                    var maxQty = this.getMaxReturnableFreeQty(item);
                    var currentQty = this.returnFreeItems[item.id] || 0;

                    // If entered quantity exceeds max, clamp it to max
                    if (currentQty > maxQty) {
                        this.returnFreeItems[item.id] = maxQty;
                        Vue.$toast.warning('Return free quantity cannot exceed free quantity (' + maxQty + ')',
                            'Warning');
                    }

                    // Ensure it's not negative
                    if (currentQty < 0) {
                        this.returnFreeItems[item.id] = 0;
                    }
                },
                validateReturnQty(item) {
                    var maxQty = this.getMaxReturnableQty(item);
                    var currentQty = this.returnItems[item.id] || 0;

                    // If entered quantity exceeds max, clamp it to max
                    if (currentQty > maxQty) {
                        this.returnItems[item.id] = maxQty;
                        Vue.$toast.warning('Return quantity cannot exceed ordered quantity (' + maxQty + ')',
                            'Warning');
                    }

                    // Ensure it's not negative
                    if (currentQty < 0) {
                        this.returnItems[item.id] = 0;
                    }
                },
                addReturnItem(item) {
                    var qty = this.returnItems[item.id] || 0;
                    var freeQty = this.returnFreeItems[item.id] || 0;

                    if (qty <= 0 && freeQty <= 0) return;

                    // Validate quantity doesn't exceed maximum returnable
                    var maxQty = this.getMaxReturnableQty(item);
                    if (qty > maxQty) {
                        Vue.$toast.error('Return quantity (' + qty + ') cannot exceed ordered quantity (' + maxQty +
                            ')', 'Error');
                        this.returnItems[item.id] = maxQty;
                        return;
                    }

                    // Validate free quantity doesn't exceed maximum returnable
                    var maxFreeQty = this.getMaxReturnableFreeQty(item);
                    if (freeQty > maxFreeQty) {
                        Vue.$toast.error('Return free quantity (' + freeQty + ') cannot exceed free quantity (' +
                            maxFreeQty +
                            ')', 'Error');
                        this.returnFreeItems[item.id] = maxFreeQty;
                        return;
                    }

                    var existingIndex = this.returnItemsList.findIndex(ri => ri.order_item_id === item.id);
                    if (existingIndex >= 0) {
                        this.returnItemsList[existingIndex].return_quantity = qty;
                        this.returnItemsList[existingIndex].free_quantity = freeQty;
                        this.returnItemsList[existingIndex].total = qty * item.price;
                    } else {
                        this.returnItemsList.push({
                            order_item_id: item.id,
                            product_id: item.product_id,
                            product_name: item.product ? item.product.product_name : 'N/A',
                            return_quantity: qty,
                            free_quantity: freeQty,
                            price: item.price,
                            total: qty * item.price
                        });
                    }
                    this.returnItems[item.id] = 0;
                    this.returnFreeItems[item.id] = 0;
                },
                removeReturnItem(index) {
                    this.returnItemsList.splice(index, 1);
                },
                isReturnItemAdded(item) {
                    return this.returnItemsList.some(ri => ri.order_item_id === item.id);
                },
                // +/- buttons on the quantity steppers, clamped to 0..max
                stepReturnQty(field, item, delta) {
                    const max = field === 'returnItems' ? this.getMaxReturnableQty(item) : this
                        .getMaxReturnableFreeQty(item);
                    const next = (parseInt(this[field][item.id]) || 0) + delta;
                    this.$set(this[field], item.id, Math.min(max, Math.max(0, next)));
                },
                // add every still-returnable line at its full returnable quantity
                addAllReturnItems() {
                    if (!this.selectedOrder || !this.selectedOrder.order_items) return;
                    this.selectedOrder.order_items.forEach(item => {
                        const qty = this.getMaxReturnableQty(item);
                        const free = this.getMaxReturnableFreeQty(item);
                        if (qty > 0 || free > 0) {
                            this.$set(this.returnItems, item.id, qty);
                            this.$set(this.returnFreeItems, item.id, free);
                            this.addReturnItem(item);
                        }
                    });
                },
                calculateReturnTotal() {
                    return this.returnItemsList.reduce((sum, item) => sum + parseFloat(item.total || 0), 0);
                },
                resetCreateReturnForm() {
                    this.selectedOrderId = null;
                    this.selectedOrder = null;
                    this.returnItems = {};
                    this.returnFreeItems = {};
                    this.returnItemsList = [];
                    this.returnReason = '';
                    this.returnedById = null;
                    // Reset Select2 dropdown
                    const $sel = $('#select2-order-search');
                    if ($sel.hasClass('select2-hidden-accessible')) {
                        $sel.val(null).trigger('change');
                    }
                },
                createSalesReturn() {
                    if (this.returnItemsList.length === 0) {
                        Vue.$toast.error('Please add items to return', 'Error');
                        return;
                    }
                    if (!this.returnedById) {
                        Vue.$toast.error('Please select who returned the order', 'Error');
                        return;
                    }
                    var self = this;
                    if (this.creatingReturn) return;
                    var url = "{{ route('sales-return.create') }}";
                    var data = {
                        order_id: this.selectedOrderId,
                        return_items: JSON.stringify(this.returnItemsList.map(item => ({
                            order_item_id: item.order_item_id,
                            product_id: item.product_id,
                            return_quantity: item.return_quantity,
                            free_quantity: item.free_quantity || 0
                        }))),
                        return_reason: this.returnReason,
                        user_id: this.user_id,
                        returned_by: this.returnedById
                    };
                    this.creatingReturn = true;
                    axios.post(url, data).then(function(response) {
                        app.creatingReturn = false;
                        if (response.data.status === 'Success') {
                            Vue.$toast.success('Sales return created successfully', 'Success');
                            $('#create_return_modal').modal('hide');
                            app.getSalesReturnList();
                            app.resetCreateReturnForm();
                        } else {
                            Vue.$toast.error(response.data.message || 'Failed to create return', 'Error');
                        }
                    }).catch(function(error) {
                        app.creatingReturn = false;
                        console.error('Error:', error);
                        Vue.$toast.error(error.response?.data?.message || error.message ||
                            'Error creating return', 'Error');
                    });
                },
                showReturnDetailsModal(data) {
                    var self = this;
                    var url = "{{ route('sales-return.details') }}";
                    axios.get(url, {
                        params: {
                            return_id: data.id
                        }
                    }).then(function(response) {
                        if (response.data.status === 'Success') {
                            app.selectedReturn = response.data.data;
                            $('#return_details_modal').modal('show');
                        }
                    }).catch(function(error) {
                        console.error('Error:', error);
                    });
                },
                refundModeLabel(mode) {
                    const labels = {
                        order_balance: 'Order balance',
                        cash: 'Cash',
                        bank_transfer: 'Bank transfer',
                        credit: 'Customer credit'
                    };
                    return labels[mode] || String(mode || 'N/A').replace(/_/g, ' ');
                },
                refundModeIcon(mode) {
                    const icons = {
                        order_balance: 'ti-receipt',
                        cash: 'ti-cash',
                        bank_transfer: 'ti-building-bank',
                        credit: 'ti-wallet'
                    };
                    return icons[mode] || 'ti-coin';
                },
                // open approve/reject from the details dialog once it has closed (avoids stacked backdrops)
                approveFromDetails() {
                    const row = this.salesReturnList.find(r => r.id === this.selectedReturn.id) || this.selectedReturn;
                    $('#return_details_modal').one('hidden.bs.modal', () => this.showApproveReturnModal(row)).modal('hide');
                },
                rejectFromDetails() {
                    const row = this.salesReturnList.find(r => r.id === this.selectedReturn.id) || this.selectedReturn;
                    $('#return_details_modal').one('hidden.bs.modal', () => this.showRejectReturnModal(row)).modal('hide');
                },
                showApproveReturnModal(data) {
                    var self = this;
                    this.returnToApprove = data;
                    this.approvePassword = '';
                    this.returnDestination = 'godown';
                    this.selectedSalesmanId = null;
                    this.orderForApprove = data.order;
                    

                    this.returnAmount = parseFloat(data.total_amount) || 0;
                    if (this.returnToApprove.total_amount > data.order.balance_amount) {
                        this.actualReturnAmount = this.returnToApprove.total_amount - data.order.balance_amount;
                    } else {
                        this.actualReturnAmount = data.order.balance_amount;
                    }


                    var url = "{{ route('customer-credit-balance') }}";
                    axios.get(url, {
                        params: {
                            customer_id: data.customer_id
                        }
                    }).then(function(response) {
                        if (response.data.status === 'Success' && response.data.data) {
                            app.customerBalance = response.data.data;

                        }
                    }).catch(function(error) {
                        console.error('Error loading order details:', error);

                    });

                    $('#approve_return_modal').modal('show');
                },
                isRefundFromBalance(index) {
                    if (!this.orderForApprove || !this.orderForApprove.balance_amount) {
                        return false;
                    }
                    var refund = this.refundRows[index];
                    return refund && refund.refund_mode === 'order_balance';
                },
                getMaxRefundAmount() {
                    if (!this.returnToApprove) return 0;
                    var totalReturnAmount = parseFloat(this.returnToApprove.total_amount) || 0;
                    return totalReturnAmount;
                },
                getMaxRefundAmountForRow(index) {
                    if (!this.returnToApprove) return 0;
                    var totalReturnAmount = parseFloat(this.returnToApprove.total_amount) || 0;
                    var currentTotal = this.calculateRefundTotal();
                    var currentRowAmount = parseFloat(this.refundRows[index].refund_amount || 0);
                    // Allow up to the return amount minus what's already in other rows (excluding current row)
                    var maxForRow = totalReturnAmount - (currentTotal - currentRowAmount);
                    return Math.max(0, maxForRow);
                },
                isRefundAmountValid(refund, index) {
                    if (!this.returnToApprove) return true;
                    var amount = parseFloat(refund.refund_amount || 0);
                    var maxForRow = this.getMaxRefundAmountForRow(index);
                    // Check if amount is within valid range (0 to max for this row)
                    return amount >= 0 && amount <= maxForRow;
                },
                validateRefundAmounts() {
                    // This method is called on input to provide real-time feedback
                    // The validation is handled by isRefundAmountValid
                },
                validateRefundAmount(index) {
                    var refund = this.refundRows[index];
                    var maxAmount = this.getMaxRefundAmountForRow(index);
                    if (refund.refund_amount > maxAmount) {
                        refund.refund_amount = maxAmount;
                    }
                },
                isRefundTotalValid() {
                    if (!this.returnToApprove) return false;
                    var totalReturnAmount = parseFloat(this.returnToApprove.total_amount) || 0;
                    var currentTotal = this.returnAmount;
                    // Must equal exactly (allow small floating point differences)
                    return Math.abs(currentTotal - totalReturnAmount) < 0.01;
                },
                onReturnDestinationChange() {
                    if (this.returnDestination !== 'vehicle') {
                        this.selectedSalesmanId = null;
                    }
                },
                loadSalesmanList() {
                    var self = this;
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: ['salesman', 'sales_man']
                        }
                        
                    }).then(function(response) {
                        if (response.data.code === 0) {
                            app.salesmanList = response.data.data || [];
                        }
                    }).catch(function(error) {
                        console.error('Error loading salesmen:', error);
                    });
                },
                addRefundRow() {
                    this.refundRows.push({
                        refund_mode: 'cash',
                        refund_amount: 0
                    });
                },
                removeRefundRow(index) {
                    if (this.refundRows.length > 1) {
                        this.refundRows.splice(index, 1);
                    }
                },
                calculateRefundTotal() {
                    return this.refundRows.reduce((sum, row) => sum + parseFloat(row.refund_amount || 0), 0);
                },
                approveSalesReturn() {
                    if (!this.approvePassword) {
                        Vue.$toast.error('Please enter password', 'Error');
                        return;
                    }
                    {{-- if (this.refundRows.length === 0) {
                        Vue.$toast.error('Please add refund details', 'Error');
                        return;
                    } --}}

                    // Validate refund total equals return amount exactly
                    {{-- var totalRefund = this.calculateRefundTotal();
                    var returnAmount = parseFloat(this.returnToApprove.total_amount) || 0; --}}

                    {{-- if (Math.abs(totalRefund - returnAmount) >= 0.01) {
                        if (totalRefund > returnAmount) {
                            Vue.$toast.error('Total refund amount (' + totalRefund.toFixed(2) +
                                ') cannot exceed return amount (' +
                                returnAmount.toFixed(2) + ')', 'Error');
                        } else {
                            Vue.$toast.error('Total refund amount (' + totalRefund.toFixed(2) +
                                ') must equal return amount (' +
                                returnAmount.toFixed(2) + ')', 'Error');
                        }
                        return;
                    } --}}

                    if (this.returnDestination === 'vehicle' && !this.selectedSalesmanId) {
                        Vue.$toast.error('Please select a salesman when return destination is vehicle', 'Error');
                        return;
                    }

                    // Keep order_balance mode - backend will handle it correctly
                    {{-- var refundRowsToSend = this.refundRows.map(function(row) {
                        var refundRow = {
                            refund_mode: row.refund_mode, // Keep order_balance mode
                            refund_amount: row.refund_amount,
                            description: row.description || null
                        };
                        return refundRow;
                    }); --}}

                    var self = this;
                    var url = "{{ route('sales-return.approve') }}";
                    var data = {
                        return_id: this.returnToApprove.id,
                        user_id: this.user_id,
                        password: this.approvePassword,
                        return_destination: this.returnDestination,
                        salesman_id: this.selectedSalesmanId,
                        returnAmount: this.returnAmount
                        {{-- refund_rows: JSON.stringify(refundRowsToSend) --}}
                    };
                    axios.post(url, data).then(function(response) {
                        if (response.data.status === 'Success') {
                            Vue.$toast.success('Sales return approved successfully', 'Success');
                            $('#approve_return_modal').modal('hide');
                            app.getSalesReturnList();
                        } else {
                            Vue.$toast.error(response.data.message || 'Failed to approve return', 'Error');
                        }
                    }).catch(function(error) {
                        console.error('Error:', error);
                        Vue.$toast.error(error.response?.data?.message || error.message ||
                            'Error approving return', 'Error');
                    });
                },
                showRejectReturnModal(data) {
                    this.returnToReject = data;
                    this.rejectPassword = '';
                    $('#reject_return_modal').modal('show');
                },
                rejectSalesReturn() {
                    if (!this.rejectPassword) {
                        Vue.$toast.error('Please enter password', 'Error');
                        return;
                    }
                    var self = this;
                    var url = "{{ route('sales-return.reject') }}";
                    var data = {
                        return_id: this.returnToReject.id,
                        user_id: this.user_id,
                        password: this.rejectPassword
                    };
                    axios.post(url, data).then(function(response) {
                        if (response.data.status === 'Success') {
                            Vue.$toast.success('Sales return rejected successfully', 'Success');
                            $('#reject_return_modal').modal('hide');
                            app.getSalesReturnList();
                        } else {
                            Vue.$toast.error(response.data.message || 'Failed to reject return', 'Error');
                        }
                    }).catch(function(error) {
                        console.error('Error:', error);
                        Vue.$toast.error(error.response?.data?.message || error.message ||
                            'Error rejecting return', 'Error');
                    });
                },
                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.user_id = user.data.id;
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === "super_admin") {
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
            },
            mounted() {
                this.getSalesReturnList();
                this.getLoggedUserInfo();
                this.loadSalesmanList();
                this.loadReturnedByList();
            }
        });
    </script>
@endsection
