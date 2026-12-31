@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxt {
            --oxt-brand: #c2185b;
            --oxt-brand-2: #ff4f8b;
            --oxt-water: #1f8de8;
            --oxt-ink: #14233a;
            --oxt-muted: #7a8aa0;
            --oxt-border: #e8eef5;
        }

        .oxt-anim { animation: oxtUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxtUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxt .page-header .oxt-sub {
            margin: 2px 0 0 52px;
            font-size: 13px;
            color: var(--oxt-muted);
        }

        .oxt-actions { display: flex; justify-content: flex-end; }

        .oxt-btn {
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

        .oxt-btn i { font-size: 16px; }
        .oxt-btn:hover { transform: translateY(-1px); }

        .oxt-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxt-brand), var(--oxt-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxt-btn-primary:hover { color: #fff; }

        .oxt-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxt-border);
        }

        .oxt-btn-light:hover { color: var(--oxt-brand); border-color: rgba(194, 24, 91, .3); }

        .oxt-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxt-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxt-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxt-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxt-stat-ico {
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

        .oxt-stat div>span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxt-muted);
        }

        .oxt-stat div>b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxt-ink);
            line-height: 1.2;
        }

        .oxt-panel {
            background: #fff;
            border: 1px solid var(--oxt-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxt-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxt-border); }

        .oxt-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxt-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxt-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxt-search input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxt-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxt-ink);
            outline: none;
        }

        .oxt-search input:focus {
            background: #fff;
            border-color: var(--oxt-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxt-seg {
            display: inline-flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxt-border);
        }

        .oxt-seg button {
            height: 32px;
            padding: 0 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #5a6d87;
        }

        .oxt-seg button.active {
            color: var(--oxt-brand);
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(20, 35, 58, .35);
        }

        .oxt-seg button.active.good { color: #0f9d63; }
        .oxt-seg button.active.bad { color: #e11d48; }

        .oxt-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxt-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxt-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxt-muted);
            border-bottom: 1px solid var(--oxt-border);
            white-space: nowrap;
        }

        .oxt-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxt-border);
            vertical-align: middle;
        }

        .oxt-table tbody tr:hover { background: #f9fbfe; }
        .oxt-table tbody tr:last-child td { border-bottom: 0; }
        .oxt-num { color: #a0afc2; font-weight: 700; font-size: 12px; }

        .oxt-tax { display: flex; align-items: center; gap: 10px; }

        .oxt-mark {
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

        .oxt-name { font-weight: 700; color: var(--oxt-ink); }

        .oxt-rate {
            display: inline-flex;
            align-items: baseline;
            gap: 2px;
            padding: 4px 10px;
            border-radius: 10px;
            background: #fff4f8;
            color: #c2185b;
            font-weight: 800;
            font-size: 15px;
        }

        .oxt-rate small { font-size: 11px; font-weight: 700; }

        .oxt-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .oxt-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .oxt-status.on { color: #0f9d63; background: #e5f7ef; }
        .oxt-status.off { color: #e11d48; background: #ffe9ee; }

        .oxt-row-actions { display: flex; justify-content: flex-end; gap: 6px; }

        .oxt-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxt-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxt-icon-btn:hover { color: #fff; background: var(--oxt-water); border-color: var(--oxt-water); }
        .oxt-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxt-cards { display: none; padding: 10px; gap: 10px; }
        .oxt-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxt-border); }

        .oxt-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxt-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxtShimmer 1.2s linear infinite;
        }

        @keyframes oxtShimmer { to { background-position: -200% 0; } }

        .oxt-empty { text-align: center; padding: 40px 16px; color: var(--oxt-muted); }

        .oxt-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxt-brand);
            background: #fff0f5;
        }

        .oxt-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxt-ink); margin-bottom: 2px; }

        .oxt-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxt-border);
        }

        .oxt-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxt-muted);
            flex-wrap: wrap;
        }

        .oxt-foot-info b { color: var(--oxt-ink); }

        .oxt-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxt-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxt-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxt-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxt-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxt-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxt-brand), var(--oxt-brand-2));
        }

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
                linear-gradient(120deg, #a3134c 0%, #c2185b 55%, #1f8de8 100%);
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

        .oxm-suffix {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13px;
            font-weight: 800;
            color: #c2185b;
        }

        .oxm-err { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }

        .oxm-status {
            display: flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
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

        @media (max-width: 767.98px) {
            .oxt-stats { grid-template-columns: 1fr; }
            .oxt-table-wrap { display: none; }
            .oxt-cards { display: grid; }
            .oxt .page-header .oxt-sub { margin-left: 0; }
            .oxt-actions { margin-top: 10px; }
            .oxt-actions .oxt-btn { width: 100%; }
            .oxt-foot { justify-content: center; }
            .oxm .modal-dialog { margin: 0; max-width: 100%; }
            .oxm .modal-content { border-radius: 0; min-height: 100vh; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxt">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="page-title">Global Tax</h4>
                            <p class="oxt-sub">Tax names and rates used across products and invoices.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="oxt-actions">
                                <button type="button" class="oxt-btn oxt-btn-primary" @click="showEditTaxModal(0)">
                                    <i class="ti ti-plus"></i>Add tax
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxt-stats">
                    <div class="oxt-stat oxt-anim" style="--c:#c2185b">
                        <span class="oxt-stat-ico"><i class="ti ti-receipt-tax"></i></span>
                        <div><span>Total</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxt-stat oxt-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxt-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active on this page</span><b>@{{ pageActiveCount }}</b></div>
                    </div>
                    <div class="oxt-stat oxt-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxt-stat-ico"><i class="ti ti-circle-x"></i></span>
                        <div><span>Inactive on this page</span><b>@{{ pageInactiveCount }}</b></div>
                    </div>
                </div>

                <div class="oxt-panel oxt-anim" style="animation-delay:80ms">
                    <div class="oxt-toolbar">
                        <div class="oxt-toolbar-row">
                            <div class="oxt-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search name or rate">
                            </div>
                            <div class="oxt-seg">
                                <button type="button" :class="{ active: status_filter === '' }"
                                    @click="setStatus('')">All</button>
                                <button type="button" class="good" :class="{ active: status_filter === '1' }"
                                    @click="setStatus('1')">Active</button>
                                <button type="button" class="bad" :class="{ active: status_filter === '0' }"
                                    @click="setStatus('0')">Inactive</button>
                            </div>
                            <button type="button" class="oxt-btn oxt-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxt-table-wrap">
                        <table class="oxt-table">
                            <thead>
                                <tr>
                                    <th style="width:42px">#</th>
                                    <th>Tax</th>
                                    <th>Rate</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 4" :key="'sk' + n">
                                        <td><div class="oxt-skel" style="width:18px"></div></td>
                                        <td><div class="oxt-skel" style="width:50%"></div></td>
                                        <td><div class="oxt-skel" style="width:48px"></div></td>
                                        <td><div class="oxt-skel" style="width:54px"></div></td>
                                        <td><div class="oxt-skel ms-auto" style="width:68px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!taxList.length">
                                    <td colspan="5">
                                        <div class="oxt-empty">
                                            <div class="oxt-empty-ico"><i class="ti ti-receipt-off"></i></div>
                                            <h6>No taxes found</h6>
                                            <p class="mb-0">Try another name or rate, or add a tax.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in taxList" :key="data.id">
                                    <td class="oxt-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxt-tax">
                                            <span class="oxt-mark" :style="{ '--c': avatarColor(data.name) }">
                                                <i class="ti ti-percentage"></i>
                                            </span>
                                            <div class="oxt-name">@{{ data.name }}</div>
                                        </div>
                                    </td>
                                    <td><span class="oxt-rate">@{{ rate(data.tax) }}<small>%</small></span></td>
                                    <td>
                                        <span class="oxt-status" :class="data.status == 1 ? 'on' : 'off'">
                                            @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="oxt-row-actions">
                                            <button type="button" class="oxt-icon-btn" title="Edit" @click="showEditTaxModal(data)">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="oxt-icon-btn danger" title="Delete" @click="deleteItem(data)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxt-cards">
                        <div class="oxt-empty" v-if="!loading && !taxList.length">
                            <div class="oxt-empty-ico"><i class="ti ti-receipt-off"></i></div>
                            <h6>No taxes found</h6>
                        </div>
                        <div class="oxt-card" v-else v-for="data in taxList" :key="'c' + data.id">
                            <div class="oxt-card-top">
                                <div class="oxt-tax">
                                    <span class="oxt-mark" :style="{ '--c': avatarColor(data.name) }">
                                        <i class="ti ti-percentage"></i>
                                    </span>
                                    <div class="oxt-name">@{{ data.name }}</div>
                                </div>
                                <span class="oxt-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div style="margin:10px 0">
                                <span class="oxt-rate">@{{ rate(data.tax) }}<small>%</small></span>
                            </div>
                            <div class="oxt-row-actions">
                                <button type="button" class="oxt-btn oxt-btn-light" @click="showEditTaxModal(data)">
                                    <i class="ti ti-edit"></i>Edit
                                </button>
                                <button type="button" class="oxt-btn oxt-btn-light" @click="deleteItem(data)">
                                    <i class="ti ti-trash"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxt-foot" v-if="pagination.total">
                        <div class="oxt-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="getTaxList(1)">
                                <option :value="10">10 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                                <option :value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxt-pager">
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

        <div class="modal fade oxm" id="add_tax" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-receipt-tax"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ id ? 'Update this tax rate.' : 'Add a tax used on products.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxm-body">
                            <div class="oxm-sec">
                                <div class="oxm-field">
                                    <label>Name <span class="req">*</span></label>
                                    <div class="oxm-input">
                                        <i class="ti ti-tag"></i>
                                        <input type="text" class="form-control" name="name" id="name" v-model="name"
                                            placeholder="VAT, GST…" v-validate.initial="name" data-rules="required">
                                    </div>
                                    <span v-if="err('name')" class="oxm-err">@{{ err('name') }}</span>
                                    <p class="oxm-err" v-if="errors.has('name')">@{{ errors.first('name') }}</p>
                                </div>
                                <div class="oxm-field">
                                    <label>Tax rate <span class="req">*</span></label>
                                    <div class="oxm-input">
                                        <i class="ti ti-percentage"></i>
                                        <input type="number" class="form-control" name="tax" id="brand" step="any" min="0"
                                            v-model="tax" placeholder="15" v-validate.initial="tax" data-rules="required"
                                            style="padding-right:32px">
                                        <span class="oxm-suffix">%</span>
                                    </div>
                                    <span v-if="err('tax')" class="oxm-err">@{{ err('tax') }}</span>
                                    <p class="oxm-err" v-if="errors.has('tax')">@{{ errors.first('tax') }}</p>
                                </div>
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
                        <div class="oxm-foot">
                            <button type="button" class="oxm-btn oxm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxm-btn oxm-btn-primary" :disabled="submit_button_flag">
                                @{{ modelBtn }}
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
                base_url: "{{ url('/') }}",
                taxList: [],
                name: '',
                tax: '',
                status: '1',
                user_id: '',
                id: '',
                modelBtn: '',
                modelHeading: '',
                formSubmitted: false,
                submit_button_flag: false,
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
                    return (this.taxList || []).filter(function(row) {
                        return row.status == 1;
                    }).length;
                },
                pageInactiveCount: function() {
                    return (this.taxList || []).filter(function(row) {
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
                rate: function(value) {
                    var amount = Number(value);
                    if (!isFinite(amount)) return '0';
                    if (Math.round(amount) === amount) return String(amount);
                    return amount.toFixed(2).replace(/\.?0+$/, '');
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
                        self.getTaxList(1);
                    }, 350);
                },
                setStatus: function(value) {
                    if (this.status_filter === value) return;
                    this.status_filter = value;
                    this.getTaxList(1);
                },
                resetFilters: function() {
                    this.search = '';
                    this.status_filter = '';
                    this.getTaxList(1);
                },
                changePage: function(page) {
                    this.getTaxList(page);
                },
                validateBeforeSubmit: function() {
                    this.$validator.validateAll();
                    if (!this.errors.any()) this.createTax();
                },
                showEditTaxModal: function(data) {
                    if (data && data.id > 0) {
                        this.status = data.status == 1 ? '1' : '0';
                        this.name = data.name || '';
                        this.tax = data.tax;
                        this.id = data.id;
                        this.formSubmitted = false;
                        this.formErrors = {};
                        this.modelHeading = 'Edit Tax';
                        this.modelBtn = 'Update';
                        $('#add_tax').modal('show');
                    } else {
                        this.resetForm();
                        this.modelHeading = 'Add Tax';
                        this.modelBtn = 'Create';
                        $('#add_tax').modal('show');
                    }
                },
                createTax: function() {
                    var formData = new FormData();
                    formData.append('tax', this.tax);
                    formData.append('status', this.status);
                    formData.append('name', this.name);
                    formData.append('id', this.id);
                    formData.append('user_id', this.user_id);
                    this.submit_button_flag = true;

                    var request;
                    if (this.id > 0) {
                        formData.append('_method', 'put');
                        request = axios.post('/api/tax/update', formData);
                    } else {
                        request = axios.post('/api/tax/store', formData);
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
                        this.getTaxList(this.pagination.current_page || 1);
                        this.resetForm();
                        $('#add_tax').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        this.submit_button_flag = false;
                    }
                },
                resetForm: function() {
                    this.status = '1';
                    this.tax = '';
                    this.name = '';
                    this.id = '';
                    this.formSubmitted = false;
                    this.formErrors = {};
                    if (this.errors && this.errors.clear) this.errors.clear();
                },
                getTaxList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    axios.get('/api/tax/list', {
                        params: {
                            page: page,
                            page_length: this.pagination.per_page,
                            search: this.search,
                            status: this.status_filter
                        }
                    }).then(response => {
                        var payload = response.data.data || {};
                        this.taxList = payload.tax || [];
                        if (payload.pagination) this.pagination = payload.pagination;
                        this.loading = false;
                    }).catch(() => {
                        this.loading = false;
                    });
                },
                deleteItem: function(data) {
                    Swal.fire({
                        title: 'Delete ' + (data.name || 'this tax') + '?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#c2185b',
                        cancelButtonColor: '#6b7f99',
                        confirmButtonText: 'Yes, delete it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete('/api/delete/tax', {
                                data: { id: data.id, user_id: this.user_id }
                            }).then(response => {
                                this.showAPIResponse(response);
                            }).catch(error => {
                                var message = 'Something went wrong.';
                                if (error.response && error.response.data && error.response.data.message) {
                                    message = error.response.data.message;
                                }
                                Vue.$toast.error(message, 'Error Alert');
                            });
                        }
                    });
                },
                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin' || user.data.user_type === 'super_admin') {
                        $('#user_type').text('Super Admin');
                    }
                    var userImage = user.data.user_image;
                    var src = userImage ? this.base_url + '/storage/' + userImage :
                        'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                }
            },
            mounted: function() {
                this.getLoggedUserInfo();
                this.getTaxList();
                $('#add_tax').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            }
        });
    </script>
@endsection
