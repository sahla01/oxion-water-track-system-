@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxa {
            --oxa-brand: #c2185b;
            --oxa-brand-2: #ff4f8b;
            --oxa-water: #1f8de8;
            --oxa-ink: #14233a;
            --oxa-muted: #7a8aa0;
            --oxa-border: #e8eef5;
        }

        .oxa-anim { animation: oxaUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxaUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxa .page-header .oxa-sub {
            margin: 2px 0 0 52px;
            font-size: 13px;
            color: var(--oxa-muted);
        }

        .oxa-actions { display: flex; justify-content: flex-end; }

        .oxa-btn {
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

        .oxa-btn i { font-size: 16px; }
        .oxa-btn:hover { transform: translateY(-1px); }

        .oxa-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxa-brand), var(--oxa-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxa-btn-primary:hover { color: #fff; }

        .oxa-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxa-border);
        }

        .oxa-btn-light:hover { color: var(--oxa-brand); border-color: rgba(194, 24, 91, .3); }
        .oxa-btn-primary:disabled { opacity: .7; }

        .oxa-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxa-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxa-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxa-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxa-stat-ico {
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

        .oxa-stat div>span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxa-muted);
        }

        .oxa-stat div>b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxa-ink);
            line-height: 1.2;
        }

        .oxa-panel {
            background: #fff;
            border: 1px solid var(--oxa-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxa-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxa-border); }

        .oxa-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxa-search { position: relative; flex: 1 1 200px; min-width: 180px; }

        .oxa-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxa-search input,
        .oxa-select,
        .oxa-date-wrap {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxa-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxa-ink);
            outline: none;
        }

        .oxa-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxa-select { padding: 0 10px; min-width: 170px; max-width: 240px; }

        .oxa-date-wrap {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 0 10px;
        }

        .oxa-date-wrap span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #8aa0ba;
        }

        .oxa-date-wrap input {
            border: 0;
            background: transparent;
            height: 34px;
            width: 128px;
            font-size: 13px;
            color: var(--oxa-ink);
            outline: none;
        }

        .oxa-search input:focus,
        .oxa-select:focus,
        .oxa-date-wrap:focus-within {
            background: #fff;
            border-color: var(--oxa-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxa-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxa-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxa-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxa-muted);
            border-bottom: 1px solid var(--oxa-border);
            white-space: nowrap;
        }

        .oxa-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxa-border);
            vertical-align: middle;
        }

        .oxa-table tbody tr:hover { background: #f9fbfe; }
        .oxa-table tbody tr:last-child td { border-bottom: 0; }
        .oxa-num { color: #a0afc2; font-weight: 700; font-size: 12px; }

        .oxa-person { display: flex; align-items: center; gap: 10px; min-width: 180px; }

        .oxa-mark {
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

        .oxa-name { font-weight: 700; color: var(--oxa-ink); line-height: 1.25; }

        .oxa-note {
            display: block;
            max-width: 220px;
            font-size: 12px;
            color: var(--oxa-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .oxa-amount { font-weight: 800; color: #c2185b; font-size: 14px; }
        .oxa-amount.is-rejected { color: #94a3b8; text-decoration: line-through; }
        .oxa-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxa-when i, .oxa-mode i { color: #8aa0ba; margin-right: 4px; }
        .oxa-mode { font-size: 12.5px; font-weight: 700; color: #34465f; }

        .oxa-pill {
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

        .oxa-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxa-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxa-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxa-icon-btn:hover { color: #fff; background: var(--oxa-water); border-color: var(--oxa-water); }

        .oxa-cards { display: none; padding: 10px; gap: 10px; }
        .oxa-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxa-border); }

        .oxa-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxa-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxaShimmer 1.2s linear infinite;
        }

        @keyframes oxaShimmer { to { background-position: -200% 0; } }

        .oxa-empty { text-align: center; padding: 40px 16px; color: var(--oxa-muted); }

        .oxa-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxa-brand);
            background: #fff0f5;
        }

        .oxa-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxa-ink); margin-bottom: 2px; }

        .oxa-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxa-border);
        }

        .oxa-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxa-muted);
            flex-wrap: wrap;
        }

        .oxa-foot-info b { color: var(--oxa-ink); }

        .oxa-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxa-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxa-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxa-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxa-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxa-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxa-brand), var(--oxa-brand-2));
        }

        .oxm .modal-dialog { max-width: 720px; }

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
                linear-gradient(120deg, #a3134c 0%, #c2185b 48%, #1f8de8 100%);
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

        .oxm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
        }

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

        .oxm .form-control,
        .oxm .form-select,
        .oxm textarea.form-control {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxm .oxm-input .form-control,
        .oxm .oxm-input .form-select { padding-left: 36px; }

        .oxm textarea.form-control { min-height: 72px; padding: 10px 12px; }

        .oxm .form-control:focus,
        .oxm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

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

        .oxa-view-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .oxa-view-grid div,
        .oxa-view-note {
            padding: 10px;
            border-radius: 12px;
            background: #f8fafd;
            border: 1px solid #e8eef5;
        }

        .oxa-view-grid small,
        .oxa-view-note small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #7a8aa0;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .oxa-view-grid b { font-size: 15px; color: #14233a; }
        .oxa-view-note { margin-top: 8px; }
        .oxa-view-note p { margin: 4px 0 0; color: #34465f; }

        @media (max-width: 767.98px) {
            .oxa-stats { grid-template-columns: 1fr; }
            .oxa-table-wrap { display: none; }
            .oxa-cards { display: grid; }
            .oxa .page-header .oxa-sub { margin-left: 0; }
            .oxa-actions { margin-top: 10px; }
            .oxa-actions .oxa-btn,
            .oxa-select,
            .oxa-date-wrap { width: 100%; max-width: none; }
            .oxa-date-wrap input { flex: 1; width: auto; }
            .oxa-foot { justify-content: center; }
            .oxm .modal-dialog { margin: 0; max-width: 100%; }
            .oxm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxa-view-grid { grid-template-columns: 1fr; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxa">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="page-title">Advance Salary</h4>
                            <p class="oxa-sub">Record an advance, then find it by employee or date.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="oxa-actions">
                                <button type="button" class="oxa-btn oxa-btn-primary" @click="openModal(0)">
                                    <i class="ti ti-plus"></i>Add advance
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxa-stats">
                    <div class="oxa-stat oxa-anim" style="--c:#c2185b">
                        <span class="oxa-stat-ico"><i class="ti ti-wallet"></i></span>
                        <div><span>Records</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxa-stat oxa-anim" style="--c:#1f8de8;animation-delay:60ms">
                        <span class="oxa-stat-ico"><i class="ti ti-cash"></i></span>
                        <div><span>Amount on this page</span><b>@{{ formatCurrency(pageAmount) }}</b></div>
                    </div>
                    <div class="oxa-stat oxa-anim" style="--c:#0f9d63;animation-delay:120ms">
                        <span class="oxa-stat-ico"><i class="ti ti-users"></i></span>
                        <div><span>Provided on this page</span><b>@{{ providedCount }}</b></div>
                    </div>
                </div>

                <div class="oxa-panel oxa-anim" style="animation-delay:80ms">
                    <div class="oxa-toolbar">
                        <div class="oxa-toolbar-row">
                            <div class="oxa-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search employee or notes">
                            </div>
                            <select class="oxa-select" v-model="filter_employee_id" @change="loadAdvances(1)">
                                <option value="">All employees</option>
                                <option v-for="emp in employees" :key="emp.id" :value="emp.id">@{{ emp.name }}</option>
                            </select>
                            <select class="oxa-select" v-model="filter_status" @change="loadAdvances(1)">
                                <option value="">All statuses</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                            <label class="oxa-date-wrap">
                                <span>From</span>
                                <input type="date" v-model="date_from" @change="loadAdvances(1)">
                            </label>
                            <label class="oxa-date-wrap">
                                <span>To</span>
                                <input type="date" v-model="date_to" @change="loadAdvances(1)">
                            </label>
                            <button type="button" class="oxa-btn oxa-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxa-table-wrap">
                        <table class="oxa-table">
                            <thead>
                                <tr>
                                    <th style="width:42px">#</th>
                                    <th>Employee</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Paid from</th>
                                    <th>Status</th>
                                    <th class="text-end">View</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 5" :key="'sk' + n">
                                        <td><div class="oxa-skel" style="width:18px"></div></td>
                                        <td><div class="oxa-skel" style="width:60%"></div></td>
                                        <td><div class="oxa-skel" style="width:70px"></div></td>
                                        <td><div class="oxa-skel" style="width:60px"></div></td>
                                        <td><div class="oxa-skel" style="width:80px"></div></td>
                                        <td><div class="oxa-skel" style="width:64px"></div></td>
                                        <td><div class="oxa-skel ms-auto" style="width:32px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!advances.length">
                                    <td colspan="7">
                                        <div class="oxa-empty">
                                            <div class="oxa-empty-ico"><i class="ti ti-wallet-off"></i></div>
                                            <h6>No advances found</h6>
                                            <p class="mb-0">Try another employee or date, or add an advance.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(advance, index) in advances" :key="advance.id">
                                    <td class="oxa-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxa-person">
                                            <span class="oxa-mark" :style="{ '--c': avatarColor(employeeName(advance)) }">
                                                @{{ initials(employeeName(advance)) }}
                                            </span>
                                            <div>
                                                <div class="oxa-name">@{{ employeeName(advance) }}</div>
                                                <span class="oxa-note" v-if="advance.remarks">@{{ advance.remarks }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="oxa-when"><i class="ti ti-calendar"></i>@{{ formatDate(advance.date) }}</span></td>
                                    <td><span class="oxa-amount" :class="{ 'is-rejected': advance.status === 'rejected' }">@{{ formatCurrency(advance.amount) }}</span></td>
                                    <td><span class="oxa-mode"><i class="ti ti-building-bank"></i>@{{ accountName(advance.payment_mode) }}</span></td>
                                    <td>
                                        <span class="oxa-pill" :style="{ '--c': statusMeta(advance.status).color }">
                                            @{{ statusMeta(advance.status).label }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="oxa-icon-btn" title="View" @click="openView(advance)">
                                            <i class="ti ti-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxa-cards" v-if="!loading">
                        <div class="oxa-empty" v-if="!loading && !advances.length">
                            <div class="oxa-empty-ico"><i class="ti ti-wallet-off"></i></div>
                            <h6>No advances found</h6>
                        </div>
                        <div class="oxa-card" v-else v-for="advance in advances" :key="'c' + advance.id">
                            <div class="oxa-card-top">
                                <div class="oxa-person">
                                    <span class="oxa-mark" :style="{ '--c': avatarColor(employeeName(advance)) }">
                                        @{{ initials(employeeName(advance)) }}
                                    </span>
                                    <div>
                                        <div class="oxa-name">@{{ employeeName(advance) }}</div>
                                        <span class="oxa-when">@{{ formatDate(advance.date) }}</span>
                                    </div>
                                </div>
                                <span class="oxa-amount" :class="{ 'is-rejected': advance.status === 'rejected' }">@{{ formatCurrency(advance.amount) }}</span>
                            </div>
                            <div style="margin-top:10px;display:flex;align-items:center;justify-content:space-between;gap:8px">
                                <span class="oxa-pill" :style="{ '--c': statusMeta(advance.status).color }">
                                    @{{ statusMeta(advance.status).label }}
                                </span>
                                <button type="button" class="oxa-btn oxa-btn-light" @click="openView(advance)">
                                    <i class="ti ti-eye"></i>View
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxa-foot" v-if="pagination.total">
                        <div class="oxa-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="loadAdvances(1)">
                                <option :value="10">10 / page</option>
                                <option :value="15">15 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                            </select>
                        </div>
                        <ul class="oxa-pager">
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

        <div class="modal fade oxm" id="advanceModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-wallet"></i></span>
                        <div>
                            <h5>Add advance</h5>
                            <p>Pays the employee and posts the journal entry.</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="saveAdvance">
                        <div class="oxm-body">
                            <div class="oxm-sec">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Employee <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-user"></i>
                                                <select class="form-select" v-model="user_id" @change="onEmployeeChange">
                                                    <option value="">Select employee</option>
                                                    <option v-for="emp in employees" :key="emp.id" :value="emp.id">
                                                        @{{ emp.name }}@{{ emp.email ? ' · ' + emp.email : '' }}
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Amount <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-cash"></i>
                                                <input type="number" step="0.01" min="0.01" class="form-control" v-model="advance_salary" placeholder="0.00">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Paid from <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-building-bank"></i>
                                                <select class="form-select" v-model="payment_mode">
                                                    <option value="">Choose account</option>
                                                    <option v-for="acc in accounts" :key="acc.id" :value="acc.id">@{{ acc.name }}</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Date <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-calendar"></i>
                                                <input type="date" class="form-control" v-model="advance_date">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="oxm-field">
                                            <label>Notes</label>
                                            <textarea class="form-control" v-model="notes" rows="2" placeholder="Optional note"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxm-foot">
                            <button type="button" class="oxm-btn oxm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxm-btn oxm-btn-primary" :disabled="saving">
                                @{{ saving ? 'Saving…' : 'Save advance' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade oxm" id="viewAdvanceModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedAdvance">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-eye"></i></span>
                        <div>
                            <h5>@{{ employeeName(selectedAdvance) }}</h5>
                            <p>@{{ selectedAdvance.status === 'rejected' ? 'This salary advance voucher was rejected.' : 'Recorded advance. A new payment is added with Add advance.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxm-body">
                        <div class="oxm-sec">
                            <div class="oxa-view-grid">
                                <div><small>Date</small><b>@{{ formatDate(selectedAdvance.date) }}</b></div>
                                <div><small>Amount</small><b :style="selectedAdvance.status === 'rejected' ? 'text-decoration:line-through;color:#94a3b8' : ''">@{{ formatCurrency(selectedAdvance.amount) }}</b></div>
                                <div><small>Paid from</small><b>@{{ accountName(selectedAdvance.payment_mode) }}</b></div>
                                <div><small>Employee</small><b>@{{ employeeName(selectedAdvance) }}</b></div>
                                <div>
                                    <small>Status</small>
                                    <span class="oxa-pill" :style="{ '--c': statusMeta(selectedAdvance.status).color }">
                                        @{{ statusMeta(selectedAdvance.status).label }}
                                    </span>
                                </div>
                            </div>
                            <div class="oxa-view-note" v-if="selectedAdvance.remarks">
                                <small>Notes</small>
                                <p>@{{ selectedAdvance.remarks }}</p>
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
                advances: [],
                accounts: [],
                employees: [],
                loading: true,
                saving: false,
                search: '',
                searchTimer: null,
                filter_employee_id: '',
                filter_status: '',
                date_from: '',
                date_to: '',
                base_url: "{{ url('/') }}",
                employee_id: '',
                advance_date: '',
                payment_mode: '',
                user_id: '',
                advance_salary: '',
                notes: '',
                pagination: {
                    total: 0,
                    per_page: 15,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 0
                },
                offset: 4,
                selectedAdvance: null
            },
            computed: {
                isActived: function() {
                    return this.pagination.current_page;
                },
                pageAmount: function() {
                    return (this.advances || []).reduce(function(sum, row) {
                        if (row.status === 'rejected') return sum;
                        return sum + (Number(row.amount) || 0);
                    }, 0);
                },
                providedCount: function() {
                    return (this.advances || []).filter(function(row) {
                        return row.status !== 'rejected';
                    }).length;
                },
                hasFilters: function() {
                    return this.search !== '' || this.filter_employee_id !== '' || this.filter_status !== '' || this.date_from !== '' || this.date_to !== '';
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
                toast: function(type, message) {
                    if (window.Vue && Vue.$toast && Vue.$toast[type]) {
                        Vue.$toast[type](message, type === 'success' ? 'Success' : 'Error');
                    } else {
                        alert(message);
                    }
                },
                today: function() {
                    var d = new Date();
                    var month = String(d.getMonth() + 1).padStart(2, '0');
                    var day = String(d.getDate()).padStart(2, '0');
                    return d.getFullYear() + '-' + month + '-' + day;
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
                    if (isNaN(parsed.getTime())) return text;
                    return parsed.toLocaleDateString('en-IN');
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
                employeeName: function(row) {
                    if (row.employee && row.employee.name) return row.employee.name;
                    return row.staff_name || 'Unknown';
                },
                statusMeta: function(status) {
                    var map = {
                        approved: { label: 'Approved', color: '#0f9d63' },
                        pending: { label: 'Pending', color: '#f59e0b' },
                        rejected: { label: 'Rejected', color: '#e11d48' }
                    };
                    return map[status] || { label: status ? String(status) : '—', color: '#7a8aa0' };
                },
                accountName: function(id) {
                    var account = (this.accounts || []).find(function(item) {
                        return item.id == id;
                    });
                    return account ? account.name : (id ? 'Account ' + id : '—');
                },
                rowNumber: function(index) {
                    return (this.pagination.from || 1) + index;
                },
                loadAccounts: function() {
                    var self = this;
                    axios.get('/api/accounting/cash-bank-accounts-list').then(function(response) {
                        if (response.data.status === 'Success') self.accounts = response.data.data || [];
                    }).catch(function() {});
                },
                loadEmployees: function() {
                    var self = this;
                    axios.get('/api/employees/mainlist', {
                        params: { platform: 'payroll' }
                    }).then(function(response) {
                        self.employees = (response.data.data && response.data.data.employees) || [];
                    }).catch(function() {});
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.loadAdvances(1);
                    }, 350);
                },
                loadAdvances: function(page) {
                    if (typeof page === 'number') this.pagination.current_page = page;
                    this.loading = true;
                    var self = this;
                    axios.get('/api/advances/list', {
                        params: {
                            search: this.search,
                            employee_id: this.filter_employee_id,
                            status: this.filter_status,
                            date_from: this.date_from,
                            date_to: this.date_to,
                            page: this.pagination.current_page || 1,
                            per_page: this.pagination.per_page
                        }
                    }).then(function(response) {
                        var payload = response.data.data || {};
                        self.advances = payload.advances || [];
                        if (payload.pagination) self.pagination = payload.pagination;
                        self.loading = false;
                    }).catch(function() {
                        self.loading = false;
                    });
                },
                onEmployeeChange: function() {
                    var emp = this.employees.find(e => e.id == this.user_id);
                    if (emp && emp.advance_salary) this.advance_salary = emp.advance_salary;
                },
                openModal: function() {
                    this.user_id = '';
                    this.employee_id = '';
                    this.advance_salary = '';
                    this.payment_mode = '';
                    this.advance_date = this.today();
                    this.notes = '';
                    this.saving = false;
                    $('#advanceModal').modal('show');
                },
                openView: function(advance) {
                    this.selectedAdvance = advance;
                    this.$nextTick(function() {
                        $('#viewAdvanceModal').modal('show');
                    });
                },
                saveAdvance: async function() {
                    if (!this.user_id || !this.advance_salary || Number(this.advance_salary) <= 0 || !this.payment_mode || !this.advance_date) {
                        this.toast('error', 'Choose an employee, amount, account and date.');
                        return;
                    }
                    this.saving = true;
                    try {
                        var response = await axios.post('/api/advances/store', {
                            user_id: this.user_id,
                            advance_salary: this.advance_salary,
                            payment_mode: this.payment_mode,
                            advance_date: this.advance_date,
                            notes: this.notes
                        });
                        if (response.data.status === 'Success' || response.data.code == 0) {
                            $('#advanceModal').modal('hide');
                            this.toast('success', response.data.message || 'Advance created successfully');
                            this.loadAdvances(1);
                        } else {
                            this.toast('error', response.data.message || 'Could not save the advance');
                        }
                    } catch (error) {
                        var message = 'Could not save the advance';
                        if (error.response && error.response.data && error.response.data.message) {
                            message = error.response.data.message;
                        }
                        this.toast('error', message);
                    } finally {
                        this.saving = false;
                    }
                },
                changePage: function(page) {
                    this.loadAdvances(page);
                },
                resetFilters: function() {
                    this.search = '';
                    this.filter_employee_id = '';
                    this.filter_status = '';
                    this.date_from = '';
                    this.date_to = '';
                    this.loadAdvances(1);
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
                this.loadEmployees();
                this.loadAccounts();
                this.loadAdvances();
                this.getLoggedUserInfo();
            }
        });
    </script>
@endsection
