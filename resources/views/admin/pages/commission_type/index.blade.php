@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxk {
            --oxk-brand: #c2185b;
            --oxk-brand-2: #ff4f8b;
            --oxk-water: #1f8de8;
            --oxk-ink: #14233a;
            --oxk-muted: #7a8aa0;
            --oxk-border: #e8eef5;
        }

        .oxk-anim { animation: oxkUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxkUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxk .page-header .oxk-sub {
            margin: 2px 0 0 52px;
            font-size: 13px;
            color: var(--oxk-muted);
        }

        .oxk-actions { display: flex; justify-content: flex-end; }

        .oxk-btn {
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
        }

        .oxk-btn i { font-size: 16px; }
        .oxk-btn:hover { transform: translateY(-1px); }

        .oxk-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxk-brand), var(--oxk-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxk-btn-primary:hover { color: #fff; }

        .oxk-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxk-border);
        }

        .oxk-btn-light:hover { color: var(--oxk-brand); border-color: rgba(194, 24, 91, .3); }

        .oxk-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxk-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxk-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxk-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxk-stat-ico {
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

        .oxk-stat div>span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxk-muted);
        }

        .oxk-stat div>b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxk-ink);
            line-height: 1.2;
        }

        .oxk-panel {
            background: #fff;
            border: 1px solid var(--oxk-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxk-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxk-border); }

        .oxk-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxk-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxk-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxk-search input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxk-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxk-ink);
            outline: none;
        }

        .oxk-search input:focus {
            background: #fff;
            border-color: var(--oxk-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxk-seg {
            display: inline-flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxk-border);
        }

        .oxk-seg button {
            height: 32px;
            padding: 0 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #5a6d87;
        }

        .oxk-seg button.active {
            color: var(--oxk-brand);
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(20, 35, 58, .35);
        }

        .oxk-seg button.active.good { color: #0f9d63; }
        .oxk-seg button.active.bad { color: #e11d48; }

        .oxk-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxk-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxk-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxk-muted);
            border-bottom: 1px solid var(--oxk-border);
            white-space: nowrap;
        }

        .oxk-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxk-border);
            vertical-align: middle;
        }

        .oxk-table tbody tr:hover { background: #f9fbfe; }
        .oxk-table tbody tr:last-child td { border-bottom: 0; }
        .oxk-num { color: #a0afc2; font-weight: 700; font-size: 12px; }

        .oxk-type { display: flex; align-items: center; gap: 10px; min-width: 160px; }

        .oxk-mark {
            width: 36px;
            height: 36px;
            flex: 0 0 auto;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 16px;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }

        .oxk-name { font-weight: 700; color: var(--oxk-ink); line-height: 1.25; }

        .oxk-split { display: flex; gap: 8px; flex-wrap: wrap; }

        .oxk-pill {
            min-width: 148px;
            padding: 6px 8px;
            border-radius: 10px;
            background: #f8fafd;
            border: 1px solid var(--oxk-border);
        }

        .oxk-pill small {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: var(--oxk-muted);
            margin-bottom: 2px;
        }

        .oxk-pill b { font-size: 12px; color: var(--oxk-ink); font-weight: 700; }
        .oxk-pill span { color: var(--oxk-muted); font-weight: 600; }

        .oxk-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .oxk-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .oxk-status.on { color: #0f9d63; background: #e5f7ef; }
        .oxk-status.off { color: #e11d48; background: #ffe9ee; }

        .oxk-row-actions { display: flex; justify-content: flex-end; gap: 6px; }

        .oxk-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxk-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxk-icon-btn:hover { color: #fff; background: var(--oxk-water); border-color: var(--oxk-water); }

        .oxk-cards { display: none; padding: 10px; gap: 10px; }
        .oxk-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxk-border); }

        .oxk-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxk-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxkShimmer 1.2s linear infinite;
        }

        @keyframes oxkShimmer { to { background-position: -200% 0; } }

        .oxk-empty { text-align: center; padding: 40px 16px; color: var(--oxk-muted); }

        .oxk-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxk-brand);
            background: #fff0f5;
        }

        .oxk-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxk-ink); margin-bottom: 2px; }

        .oxk-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxk-border);
        }

        .oxk-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxk-muted);
            flex-wrap: wrap;
        }

        .oxk-foot-info b { color: var(--oxk-ink); }

        .oxk-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxk-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxk-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxk-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxk-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxk-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxk-brand), var(--oxk-brand-2));
        }

        .oxm .modal-dialog { max-width: 760px; }

        .oxm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #6a2fc9 100%);
        }

        .oxm-head-ico {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .3);
        }

        .oxm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxm-close {
            margin-left: auto;
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .3);
            background: rgba(255, 255, 255, .14);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .oxm-body {
            padding: 14px 16px 6px;
            background: #f3f6fb;
            max-height: calc(100vh - 190px);
            overflow-y: auto;
        }

        .oxm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
            margin-bottom: 10px;
        }

        .oxm-sec-head {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .oxm-sec-head .ico {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--c);
            background: color-mix(in srgb, var(--c) 12%, white);
        }

        .oxm-sec-head h6 { margin: 0; font-size: 13.5px; font-weight: 700; color: #14233a; }

        .oxm-field { margin-bottom: 12px; }

        .oxm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxm-field .req { color: #e11d48; }

        .oxm-input { position: relative; }

        .oxm-input>i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxm .form-control {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
            padding-left: 36px;
        }

        .oxm .form-control:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxm-err { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }

        .oxm-status {
            display: flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
            max-width: 280px;
        }

        .oxm-status input { display: none; }

        .oxm-status label {
            flex: 1;
            margin: 0;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #6b7f99;
            cursor: pointer;
        }

        .oxm-status input:checked+label.on { color: #0f9d63; background: #fff; }
        .oxm-status input:checked+label.off { color: #e11d48; background: #fff; }

        .oxm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxm-btn {
            height: 40px;
            padding: 0 18px;
            border-radius: 11px;
            font-size: 13.5px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .oxm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxm-btn-primary:disabled { opacity: .7; }

        .oxk-view-name { font-size: 18px; font-weight: 800; color: #14233a; margin: 0; }

        .oxk-view-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }

        .oxk-view-grid div {
            padding: 10px;
            border-radius: 12px;
            background: #f8fafd;
            border: 1px solid #e8eef5;
        }

        .oxk-view-grid small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxk-view-grid b { font-size: 16px; color: #14233a; }

        @media (max-width: 767.98px) {
            .oxk-stats { grid-template-columns: 1fr; }
            .oxk-table-wrap { display: none; }
            .oxk-cards { display: grid; }
            .oxk .page-header .oxk-sub { margin-left: 0; }
            .oxk-actions { margin-top: 10px; }
            .oxk-actions .oxk-btn { width: 100%; }
            .oxk-foot { justify-content: center; }
            .oxm .modal-dialog { margin: 0; max-width: 100%; }
            .oxm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxm-body { max-height: none; }
            .oxk-view-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxk">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="page-title">Commission Type</h4>
                            <p class="oxk-sub">Carton and pack rates for salesman, executive and delivery.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="oxk-actions">
                                <button type="button" class="oxk-btn oxk-btn-primary" @click="showEditCommissionTypeModal(0)">
                                    <i class="ti ti-plus"></i>Add type
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxk-stats">
                    <div class="oxk-stat oxk-anim" style="--c:#c2185b">
                        <span class="oxk-stat-ico"><i class="ti ti-coins"></i></span>
                        <div><span>Total</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxk-stat oxk-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxk-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active on this page</span><b>@{{ pageActiveCount }}</b></div>
                    </div>
                    <div class="oxk-stat oxk-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxk-stat-ico"><i class="ti ti-circle-x"></i></span>
                        <div><span>Inactive on this page</span><b>@{{ pageInactiveCount }}</b></div>
                    </div>
                </div>

                <div class="oxk-panel oxk-anim" style="animation-delay:80ms">
                    <div class="oxk-toolbar">
                        <div class="oxk-toolbar-row">
                            <div class="oxk-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput" placeholder="Search commission type">
                            </div>
                            <div class="oxk-seg">
                                <button type="button" :class="{ active: status_filter === '' }" @click="setStatus('')">All</button>
                                <button type="button" class="good" :class="{ active: status_filter === '1' }" @click="setStatus('1')">Active</button>
                                <button type="button" class="bad" :class="{ active: status_filter === '0' }" @click="setStatus('0')">Inactive</button>
                            </div>
                            <button type="button" class="oxk-btn oxk-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxk-table-wrap">
                        <table class="oxk-table">
                            <thead>
                                <tr>
                                    <th style="width:42px">#</th>
                                    <th>Type</th>
                                    <th>Rates</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 4" :key="'sk' + n">
                                        <td><div class="oxk-skel" style="width:18px"></div></td>
                                        <td><div class="oxk-skel" style="width:50%"></div></td>
                                        <td><div class="oxk-skel" style="width:180px"></div></td>
                                        <td><div class="oxk-skel" style="width:54px"></div></td>
                                        <td><div class="oxk-skel ms-auto" style="width:68px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!commissionTypeList.length">
                                    <td colspan="5">
                                        <div class="oxk-empty">
                                            <div class="oxk-empty-ico"><i class="ti ti-coins"></i></div>
                                            <h6>No commission types found</h6>
                                            <p class="mb-0">Try another name, or add a type.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in commissionTypeList" :key="data.id">
                                    <td class="oxk-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxk-type">
                                            <span class="oxk-mark" :style="{ '--c': avatarColor(data.name) }">
                                                <i class="ti ti-coins"></i>
                                            </span>
                                            <div class="oxk-name">@{{ data.name }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxk-split">
                                            <div class="oxk-pill" title="Salesman · Executive · Delivery">
                                                <small><i class="ti ti-box"></i>Carton</small>
                                                <b>S @{{ money(rateOf(data, 'cartoon', 'salesman_commission')) }}</b>
                                                <span> E @{{ money(rateOf(data, 'cartoon', 'executive_commission')) }} · D @{{ money(rateOf(data, 'cartoon', 'delivery_vehicle_commission')) }}</span>
                                            </div>
                                            <div class="oxk-pill" title="Salesman · Executive · Delivery">
                                                <small><i class="ti ti-package"></i>Pack</small>
                                                <b>S @{{ money(rateOf(data, 'pack', 'salesman_commission')) }}</b>
                                                <span> E @{{ money(rateOf(data, 'pack', 'executive_commission')) }} · D @{{ money(rateOf(data, 'pack', 'delivery_vehicle_commission')) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxk-status" :class="data.status == 1 ? 'on' : 'off'">
                                            @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="oxk-row-actions">
                                            <button type="button" class="oxk-icon-btn" title="View" @click="showViewCommissionTypeModal(data)">
                                                <i class="ti ti-eye"></i>
                                            </button>
                                            <button type="button" class="oxk-icon-btn" title="Edit" @click="showEditCommissionTypeModal(data)">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxk-cards">
                        <div class="oxk-empty" v-if="!loading && !commissionTypeList.length">
                            <div class="oxk-empty-ico"><i class="ti ti-coins"></i></div>
                            <h6>No commission types found</h6>
                        </div>
                        <div class="oxk-card" v-else v-for="data in commissionTypeList" :key="'c' + data.id">
                            <div class="oxk-card-top">
                                <div class="oxk-type">
                                    <span class="oxk-mark" :style="{ '--c': avatarColor(data.name) }"><i class="ti ti-coins"></i></span>
                                    <div class="oxk-name">@{{ data.name }}</div>
                                </div>
                                <span class="oxk-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="oxk-split" style="margin-bottom:10px">
                                <div class="oxk-pill">
                                    <small>Carton</small>
                                    <b>@{{ money(rateOf(data, 'cartoon', 'salesman_commission')) }}</b>
                                </div>
                                <div class="oxk-pill">
                                    <small>Pack</small>
                                    <b>@{{ money(rateOf(data, 'pack', 'salesman_commission')) }}</b>
                                </div>
                            </div>
                            <div class="oxk-row-actions">
                                <button type="button" class="oxk-btn oxk-btn-light" @click="showViewCommissionTypeModal(data)">
                                    <i class="ti ti-eye"></i>View
                                </button>
                                <button type="button" class="oxk-btn oxk-btn-light" @click="showEditCommissionTypeModal(data)">
                                    <i class="ti ti-edit"></i>Edit
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxk-foot" v-if="pagination.total">
                        <div class="oxk-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="getCommissionTypeList(1)">
                                <option :value="10">10 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                                <option :value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxk-pager">
                            <li v-if="pagination.current_page > 1">
                                <a href="#" @click.prevent="changePage(pagination.current_page - 1)">«</a>
                            </li>
                            <li v-for="page in pagesNumber" :key="page" :class="{ active: page === isActived }">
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

        <div class="modal fade oxm" id="add_commission_type" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-coins"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ id ? 'Update carton and pack rates.' : 'Set rates for a new commission type.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxm-body">
                            <div class="oxm-sec">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="oxm-field">
                                            <label>Name <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-tag"></i>
                                                <input type="text" class="form-control" name="name" v-model="name"
                                                    placeholder="Commission type name" v-validate.initial="name" data-rules="required">
                                            </div>
                                            <span v-if="err('name')" class="oxm-err">@{{ err('name') }}</span>
                                            <p class="oxm-err" v-if="errors.has('name')">@{{ errors.first('name') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="oxm-field">
                                            <label>Status</label>
                                            <div class="oxm-status">
                                                <input type="radio" id="add-active" name="status" value="1" v-model="status">
                                                <label for="add-active" class="on"><i class="ti ti-circle-check"></i>Active</label>
                                                <input type="radio" id="add-inactive" name="status" value="0" v-model="status">
                                                <label for="add-inactive" class="off"><i class="ti ti-circle-x"></i>Inactive</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="oxm-sec">
                                <div class="oxm-sec-head">
                                    <span class="ico" style="--c:#6a2fc9"><i class="ti ti-box"></i></span>
                                    <h6>Carton</h6>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Salesman <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-user"></i>
                                                <input type="number" class="form-control" name="cartoon_salesman_commission" step="any"
                                                    v-model="cartoon_salesman_commission" placeholder="0.00"
                                                    v-validate.initial="cartoon_salesman_commission" data-rules="required">
                                            </div>
                                            <span v-if="err('cartoon_salesman_commission')" class="oxm-err">@{{ err('cartoon_salesman_commission') }}</span>
                                            <p class="oxm-err" v-if="errors.has('cartoon_salesman_commission')">@{{ errors.first('cartoon_salesman_commission') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Sales executive <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-user-star"></i>
                                                <input type="number" class="form-control" name="cartoon_salesexecutive_commission" step="any"
                                                    v-model="cartoon_salesexecutive_commission" placeholder="0.00"
                                                    v-validate.initial="cartoon_salesexecutive_commission" data-rules="required">
                                            </div>
                                            <span v-if="err('cartoon_salesexecutive_commission')" class="oxm-err">@{{ err('cartoon_salesexecutive_commission') }}</span>
                                            <p class="oxm-err" v-if="errors.has('cartoon_salesexecutive_commission')">@{{ errors.first('cartoon_salesexecutive_commission') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Delivery vehicle <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-truck"></i>
                                                <input type="number" class="form-control" name="cartoon_delivery_vehicle_commission" step="any"
                                                    v-model="cartoon_delivery_vehicle_commission" placeholder="0.00"
                                                    v-validate.initial="cartoon_delivery_vehicle_commission" data-rules="required">
                                            </div>
                                            <span v-if="err('cartoon_delivery_vehicle_commission')" class="oxm-err">@{{ err('cartoon_delivery_vehicle_commission') }}</span>
                                            <p class="oxm-err" v-if="errors.has('cartoon_delivery_vehicle_commission')">@{{ errors.first('cartoon_delivery_vehicle_commission') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="oxm-sec">
                                <div class="oxm-sec-head">
                                    <span class="ico" style="--c:#1f8de8"><i class="ti ti-package"></i></span>
                                    <h6>Pack</h6>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Salesman <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-user"></i>
                                                <input type="number" class="form-control" name="pack_salesman_commission" step="any"
                                                    v-model="pack_salesman_commission" placeholder="0.00"
                                                    v-validate.initial="pack_salesman_commission" data-rules="required">
                                            </div>
                                            <span v-if="err('pack_salesman_commission')" class="oxm-err">@{{ err('pack_salesman_commission') }}</span>
                                            <p class="oxm-err" v-if="errors.has('pack_salesman_commission')">@{{ errors.first('pack_salesman_commission') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Sales executive <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-user-star"></i>
                                                <input type="number" class="form-control" name="pack_salesexecutive_commission" step="any"
                                                    v-model="pack_salesexecutive_commission" placeholder="0.00"
                                                    v-validate.initial="pack_salesexecutive_commission" data-rules="required">
                                            </div>
                                            <span v-if="err('pack_salesexecutive_commission')" class="oxm-err">@{{ err('pack_salesexecutive_commission') }}</span>
                                            <p class="oxm-err" v-if="errors.has('pack_salesexecutive_commission')">@{{ errors.first('pack_salesexecutive_commission') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Delivery vehicle <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-truck"></i>
                                                <input type="number" class="form-control" name="pack_delivery_vehicle_commission" step="any"
                                                    v-model="pack_delivery_vehicle_commission" placeholder="0.00"
                                                    v-validate.initial="pack_delivery_vehicle_commission" data-rules="required">
                                            </div>
                                            <span v-if="err('pack_delivery_vehicle_commission')" class="oxm-err">@{{ err('pack_delivery_vehicle_commission') }}</span>
                                            <p class="oxm-err" v-if="errors.has('pack_delivery_vehicle_commission')">@{{ errors.first('pack_delivery_vehicle_commission') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxm-foot">
                            <button type="button" class="oxm-btn oxm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxm-btn oxm-btn-primary" :disabled="submit_button_flag">@{{ modelBtn }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade oxm" id="view_commission_type" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-eye"></i></span>
                        <div>
                            <h5>@{{ view_name || 'Commission type' }}</h5>
                            <p>Rates for this type. Open edit to change them.</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxm-body">
                        <div class="oxm-sec" style="display:flex;align-items:center;justify-content:space-between;gap:10px">
                            <h6 class="oxk-view-name">@{{ view_name }}</h6>
                            <span class="oxk-status" :class="view_status == 1 ? 'on' : 'off'">
                                @{{ view_status == 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="oxm-sec">
                            <div class="oxm-sec-head">
                                <span class="ico" style="--c:#6a2fc9"><i class="ti ti-box"></i></span>
                                <h6>Carton</h6>
                            </div>
                            <div class="oxk-view-grid">
                                <div><small>Salesman</small><b>@{{ money(view_cartoon_salesman) }}</b></div>
                                <div><small>Sales executive</small><b>@{{ money(view_cartoon_executive) }}</b></div>
                                <div><small>Delivery vehicle</small><b>@{{ money(view_cartoon_delivery) }}</b></div>
                            </div>
                        </div>
                        <div class="oxm-sec">
                            <div class="oxm-sec-head">
                                <span class="ico" style="--c:#1f8de8"><i class="ti ti-package"></i></span>
                                <h6>Pack</h6>
                            </div>
                            <div class="oxk-view-grid">
                                <div><small>Salesman</small><b>@{{ money(view_pack_salesman) }}</b></div>
                                <div><small>Sales executive</small><b>@{{ money(view_pack_executive) }}</b></div>
                                <div><small>Delivery vehicle</small><b>@{{ money(view_pack_delivery) }}</b></div>
                            </div>
                        </div>
                    </div>
                    <div class="oxm-foot">
                        <button type="button" class="oxm-btn oxm-btn-light" data-bs-dismiss="modal">Close</button>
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
                loading: true,
                base_url: "{{ url('/') }}",
                name: '',
                cartoon_salesman_commission: '',
                pack_salesman_commission: '',
                cartoon_salesexecutive_commission: '',
                pack_salesexecutive_commission: '',
                cartoon_delivery_vehicle_commission: '',
                pack_delivery_vehicle_commission: '',
                commissionTypeList: [],
                status: '1',
                user_id: '',
                modelBtn: '',
                modelHeading: '',
                id: '',
                formSubmitted: false,
                submit_button_flag: false,
                view_name: '',
                view_cartoon_salesman: '',
                view_cartoon_executive: '',
                view_cartoon_delivery: '',
                view_pack_salesman: '',
                view_pack_executive: '',
                view_pack_delivery: '',
                view_status: '',
                search: '',
                searchTimer: null,
                status_filter: '',
                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 0
                },
                offset: 4,
                formErrors: {},
            },
            computed: {
                isActived: function() {
                    return this.pagination.current_page;
                },
                pageActiveCount: function() {
                    return (this.commissionTypeList || []).filter(function(row) {
                        return row.status == 1;
                    }).length;
                },
                pageInactiveCount: function() {
                    return (this.commissionTypeList || []).filter(function(row) {
                        return row.status != 1;
                    }).length;
                },
                hasFilters: function() {
                    return this.search !== '' || this.status_filter !== '';
                },
                pagesNumber: function() {
                    if (!this.pagination.to) return [];
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) from = 1;
                    var to = from + (this.offset * 2);
                    if (to >= this.pagination.last_page) to = this.pagination.last_page;
                    var pagesArray = [];
                    while (from <= to) {
                        pagesArray.push(from);
                        from++;
                    }
                    return pagesArray;
                }
            },
            methods: {
                money: function(value) {
                    var amount = Number(value);
                    if (!isFinite(amount)) return '0.00';
                    return amount.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },
                rateOf: function(row, type, field) {
                    var items = row.commission_type_items || [];
                    for (var i = 0; i < items.length; i++) {
                        if (items[i].product_type === type) return items[i][field];
                    }
                    return 0;
                },
                avatarColor: function(name) {
                    var colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    var hash = 0;
                    String(name || '').split('').forEach(function(ch) {
                        hash = (hash + ch.charCodeAt(0)) % 997;
                    });
                    return colors[hash % colors.length];
                },
                rowNumber: function(index) {
                    return (this.pagination.from || 1) + index;
                },
                err: function(field) {
                    var value = this.formErrors[field];
                    if (!value) return '';
                    return Array.isArray(value) ? value[0] : value;
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getCommissionTypeList(1);
                    }, 350);
                },
                setStatus: function(value) {
                    if (this.status_filter === value) return;
                    this.status_filter = value;
                    this.getCommissionTypeList(1);
                },
                resetFilters: function() {
                    this.search = '';
                    this.status_filter = '';
                    this.getCommissionTypeList(1);
                },
                changePage: function(page) {
                    this.getCommissionTypeList(page);
                },
                validateBeforeSubmit: function() {
                    this.$validator.validateAll();
                    if (!this.errors.any()) this.createCommissionType();
                },
                createCommissionType: function() {
                    var formData = new FormData();
                    formData.append('name', this.name);
                    formData.append('cartoon_salesman_commission', this.cartoon_salesman_commission);
                    formData.append('pack_salesman_commission', this.pack_salesman_commission);
                    formData.append('cartoon_salesexecutive_commission', this.cartoon_salesexecutive_commission);
                    formData.append('pack_salesexecutive_commission', this.pack_salesexecutive_commission);
                    formData.append('cartoon_delivery_vehicle_commission', this.cartoon_delivery_vehicle_commission);
                    formData.append('pack_delivery_vehicle_commission', this.pack_delivery_vehicle_commission);
                    formData.append('status', this.status);
                    formData.append('id', this.id);
                    formData.append('user_id', this.user_id);
                    this.submit_button_flag = true;

                    var request;
                    if (this.id > 0) {
                        formData.append('_method', 'put');
                        request = axios.post('/api/commission-type/update', formData);
                    } else {
                        request = axios.post('/api/commission-type/store', formData);
                    }

                    request.then(response => {
                        this.showAPIResponse(response);
                    }).catch(error => {
                        this.submit_button_flag = false;
                        var body = error.response && error.response.data ? error.response.data : {};
                        this.formErrors = body.errors || {};
                        if (body.message) Vue.$toast.error(body.message, 'Error Alert');
                    });
                },
                showAPIResponse: function(response) {
                    if (response.data.code == 0) {
                        Vue.$toast.success(response.data.message, 'Success Alert');
                        this.submit_button_flag = false;
                        this.formSubmitted = true;
                        this.formErrors = {};
                        this.getCommissionTypeList(this.pagination.current_page || 1);
                        this.resetForm();
                        $('#add_commission_type').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        this.submit_button_flag = false;
                    }
                },
                applyItems: function(data) {
                    this.cartoon_salesman_commission = 0;
                    this.pack_salesman_commission = 0;
                    this.cartoon_salesexecutive_commission = 0;
                    this.pack_salesexecutive_commission = 0;
                    this.cartoon_delivery_vehicle_commission = 0;
                    this.pack_delivery_vehicle_commission = 0;
                    var items = data.commission_type_items || [];
                    var self = this;
                    items.forEach(function(item) {
                        if (item.product_type === 'cartoon') {
                            self.cartoon_salesman_commission = item.salesman_commission;
                            self.cartoon_salesexecutive_commission = item.executive_commission;
                            self.cartoon_delivery_vehicle_commission = item.delivery_vehicle_commission;
                        }
                        if (item.product_type === 'pack') {
                            self.pack_salesman_commission = item.salesman_commission;
                            self.pack_salesexecutive_commission = item.executive_commission;
                            self.pack_delivery_vehicle_commission = item.delivery_vehicle_commission;
                        }
                    });
                },
                showEditCommissionTypeModal: function(data) {
                    if (data && data.id > 0) {
                        this.name = data.name || '';
                        this.id = data.id;
                        this.status = data.status == 1 ? '1' : '0';
                        this.applyItems(data);
                        this.formSubmitted = false;
                        this.formErrors = {};
                        this.modelHeading = 'Edit Commission Type';
                        this.modelBtn = 'Update';
                        $('#add_commission_type').modal('show');
                    } else {
                        this.resetForm();
                        this.modelHeading = 'Add Commission Type';
                        this.modelBtn = 'Create';
                        this.submit_button_flag = false;
                        $('#add_commission_type').modal('show');
                    }
                },
                showViewCommissionTypeModal: function(data) {
                    this.view_name = data.name;
                    this.view_status = data.status;
                    this.view_cartoon_salesman = this.rateOf(data, 'cartoon', 'salesman_commission');
                    this.view_cartoon_executive = this.rateOf(data, 'cartoon', 'executive_commission');
                    this.view_cartoon_delivery = this.rateOf(data, 'cartoon', 'delivery_vehicle_commission');
                    this.view_pack_salesman = this.rateOf(data, 'pack', 'salesman_commission');
                    this.view_pack_executive = this.rateOf(data, 'pack', 'executive_commission');
                    this.view_pack_delivery = this.rateOf(data, 'pack', 'delivery_vehicle_commission');
                    $('#view_commission_type').modal('show');
                },
                getCommissionTypeList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    axios.get('/api/commission-type/list', {
                        params: {
                            page: page,
                            page_length: this.pagination.per_page,
                            search: this.search,
                            status: this.status_filter
                        }
                    }).then(response => {
                        var payload = response.data.data || {};
                        this.commissionTypeList = payload.commi_type || [];
                        if (payload.pagination) this.pagination = payload.pagination;
                        this.loading = false;
                    }).catch(() => {
                        this.loading = false;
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
                },
                resetForm: function() {
                    this.name = '';
                    this.cartoon_salesman_commission = '';
                    this.pack_salesman_commission = '';
                    this.cartoon_salesexecutive_commission = '';
                    this.pack_salesexecutive_commission = '';
                    this.cartoon_delivery_vehicle_commission = '';
                    this.pack_delivery_vehicle_commission = '';
                    this.status = '1';
                    this.id = '';
                    this.formSubmitted = false;
                    this.formErrors = {};
                    if (this.errors && this.errors.clear) this.errors.clear();
                }
            },
            mounted: function() {
                this.getLoggedUserInfo();
                this.getCommissionTypeList();
                $('#add_commission_type').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            }
        });
    </script>
@endsection
