@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxs {
            --oxs-brand: #c2185b;
            --oxs-brand-2: #ff4f8b;
            --oxs-water: #1f8de8;
            --oxs-ink: #14233a;
            --oxs-muted: #7a8aa0;
            --oxs-border: #e8eef5;
        }

        .oxs-anim { animation: oxsUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxsUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxs .page-header .oxs-sub {
            margin: 2px 0 0 52px;
            font-size: 13px;
            color: var(--oxs-muted);
        }

        .oxs-actions { display: flex; justify-content: flex-end; }

        .oxs-btn {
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

        .oxs-btn i { font-size: 16px; }
        .oxs-btn:hover { transform: translateY(-1px); }

        .oxs-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxs-brand), var(--oxs-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxs-btn-primary:hover { color: #fff; }

        .oxs-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxs-border);
        }

        .oxs-btn-light:hover { color: var(--oxs-brand); border-color: rgba(194, 24, 91, .3); }

        .oxs-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxs-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxs-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxs-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxs-stat-ico {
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

        .oxs-stat div>span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxs-muted);
        }

        .oxs-stat div>b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxs-ink);
            line-height: 1.2;
        }

        .oxs-panel {
            background: #fff;
            border: 1px solid var(--oxs-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxs-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxs-border); }

        .oxs-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxs-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxs-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxs-search input,
        .oxs-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxs-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxs-ink);
            outline: none;
        }

        .oxs-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxs-select { padding: 0 10px; min-width: 180px; max-width: 280px; }

        .oxs-search input:focus,
        .oxs-select:focus {
            background: #fff;
            border-color: var(--oxs-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxs-seg {
            display: inline-flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxs-border);
        }

        .oxs-seg button {
            height: 32px;
            padding: 0 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #5a6d87;
        }

        .oxs-seg button.active {
            color: var(--oxs-brand);
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(20, 35, 58, .35);
        }

        .oxs-seg button.active.good { color: #0f9d63; }
        .oxs-seg button.active.bad { color: #e11d48; }

        .oxs-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxs-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxs-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxs-muted);
            border-bottom: 1px solid var(--oxs-border);
            white-space: nowrap;
        }

        .oxs-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxs-border);
            vertical-align: middle;
        }

        .oxs-table tbody tr:hover { background: #f9fbfe; }
        .oxs-table tbody tr:last-child td { border-bottom: 0; }
        .oxs-num { color: #a0afc2; font-weight: 700; font-size: 12px; }

        .oxs-product { display: flex; align-items: center; gap: 10px; min-width: 200px; }

        .oxs-mark {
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

        .oxs-name { font-weight: 700; color: var(--oxs-ink); line-height: 1.25; }

        .oxs-code {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 2px;
            padding: 1px 7px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            color: var(--oxs-water);
            background: #eaf4fe;
        }

        .oxs-prices { display: flex; gap: 14px; }

        .oxs-prices small {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: var(--oxs-muted);
        }

        .oxs-prices b { font-size: 14px; color: var(--oxs-ink); }
        .oxs-prices .special b { color: #c2185b; }

        .oxs-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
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

        .oxs-status.on { color: #0f9d63; background: #e5f7ef; }
        .oxs-status.off { color: #e11d48; background: #ffe9ee; }

        .oxs-row-actions { display: flex; justify-content: flex-end; gap: 6px; }

        .oxs-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxs-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxs-icon-btn:hover { color: #fff; background: var(--oxs-water); border-color: var(--oxs-water); }
        .oxs-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxs-cards { display: none; padding: 10px; gap: 10px; }
        .oxs-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxs-border); }

        .oxs-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxs-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxsShimmer 1.2s linear infinite;
        }

        @keyframes oxsShimmer { to { background-position: -200% 0; } }

        .oxs-empty { text-align: center; padding: 40px 16px; color: var(--oxs-muted); }

        .oxs-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxs-brand);
            background: #fff0f5;
        }

        .oxs-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxs-ink); margin-bottom: 2px; }

        .oxs-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxs-border);
        }

        .oxs-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxs-muted);
            flex-wrap: wrap;
        }

        .oxs-foot-info b { color: var(--oxs-ink); }

        .oxs-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxs-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxs-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxs-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxs-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxs-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxs-brand), var(--oxs-brand-2));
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
                linear-gradient(120deg, #a3134c 0%, #c2185b 50%, #6a2fc9 100%);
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
        .oxm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxm .oxm-input .form-control,
        .oxm .oxm-input .form-select { padding-left: 36px; }

        .oxm .form-control:focus,
        .oxm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxm-err { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }

        .oxs-hint {
            margin: -4px 0 12px;
            padding: 8px 10px;
            border-radius: 10px;
            background: #fff7fb;
            border: 1px solid #f6d5e4;
            font-size: 12.5px;
            color: #7a3a56;
        }

        .oxs-hint b { color: #c2185b; }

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
            .oxs-stats { grid-template-columns: 1fr; }
            .oxs-table-wrap { display: none; }
            .oxs-cards { display: grid; }
            .oxs .page-header .oxs-sub { margin-left: 0; }
            .oxs-actions { margin-top: 10px; }
            .oxs-actions .oxs-btn,
            .oxs-select { width: 100%; max-width: none; }
            .oxs-foot { justify-content: center; }
            .oxm .modal-dialog { margin: 0; max-width: 100%; }
            .oxm .modal-content { border-radius: 0; min-height: 100vh; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxs">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="page-title">Special Price</h4>
                            <p class="oxs-sub">Product prices that override the catalog selling price.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="oxs-actions">
                                <button type="button" class="oxs-btn oxs-btn-primary" @click="showEditSpecialPriceModal(0)">
                                    <i class="ti ti-plus"></i>Add price
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxs-stats">
                    <div class="oxs-stat oxs-anim" style="--c:#c2185b">
                        <span class="oxs-stat-ico"><i class="ti ti-discount"></i></span>
                        <div><span>Total</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxs-stat oxs-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxs-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active on this page</span><b>@{{ pageActiveCount }}</b></div>
                    </div>
                    <div class="oxs-stat oxs-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxs-stat-ico"><i class="ti ti-circle-x"></i></span>
                        <div><span>Inactive on this page</span><b>@{{ pageInactiveCount }}</b></div>
                    </div>
                </div>

                <div class="oxs-panel oxs-anim" style="animation-delay:80ms">
                    <div class="oxs-toolbar">
                        <div class="oxs-toolbar-row">
                            <div class="oxs-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search product name or code">
                            </div>
                            <select class="oxs-select" v-model="filter_product_id" @change="getSpecialPriceList(1)">
                                <option value="">All products</option>
                                <option v-for="item in productList" :key="item.id" :value="item.id">
                                    @{{ item.product_name }}
                                </option>
                            </select>
                            <div class="oxs-seg">
                                <button type="button" :class="{ active: status_filter === '' }"
                                    @click="setStatus('')">All</button>
                                <button type="button" class="good" :class="{ active: status_filter === '1' }"
                                    @click="setStatus('1')">Active</button>
                                <button type="button" class="bad" :class="{ active: status_filter === '0' }"
                                    @click="setStatus('0')">Inactive</button>
                            </div>
                            <button type="button" class="oxs-btn oxs-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxs-table-wrap">
                        <table class="oxs-table">
                            <thead>
                                <tr>
                                    <th style="width:42px">#</th>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 5" :key="'sk' + n">
                                        <td><div class="oxs-skel" style="width:18px"></div></td>
                                        <td><div class="oxs-skel" style="width:60%"></div></td>
                                        <td><div class="oxs-skel" style="width:90px"></div></td>
                                        <td><div class="oxs-skel" style="width:54px"></div></td>
                                        <td><div class="oxs-skel ms-auto" style="width:68px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!specialPriceList.length">
                                    <td colspan="5">
                                        <div class="oxs-empty">
                                            <div class="oxs-empty-ico"><i class="ti ti-tag-off"></i></div>
                                            <h6>No special prices found</h6>
                                            <p class="mb-0">Try another product, or add a price.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in specialPriceList" :key="data.id">
                                    <td class="oxs-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxs-product">
                                            <span class="oxs-mark" :style="{ '--c': avatarColor(productName(data)) }">
                                                <i class="ti ti-bottle"></i>
                                            </span>
                                            <div>
                                                <div class="oxs-name">@{{ productName(data) }}</div>
                                                <span class="oxs-code" v-if="data.product && data.product.product_code">
                                                    <i class="ti ti-hash"></i>@{{ data.product.product_code }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxs-prices">
                                            <span class="special"><small>Special</small><b>@{{ money(data.price) }}</b></span>
                                            <span v-if="data.product && data.product.selling_price != null">
                                                <small>Catalog</small><b>@{{ money(data.product.selling_price) }}</b>
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxs-status" :class="data.status == 1 ? 'on' : 'off'">
                                            @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="oxs-row-actions">
                                            <button type="button" class="oxs-icon-btn" title="Edit"
                                                @click="showEditSpecialPriceModal(data)">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="oxs-icon-btn danger" title="Delete"
                                                @click="deleteItem(data)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxs-cards">
                        <div class="oxs-empty" v-if="!loading && !specialPriceList.length">
                            <div class="oxs-empty-ico"><i class="ti ti-tag-off"></i></div>
                            <h6>No special prices found</h6>
                        </div>
                        <div class="oxs-card" v-else v-for="data in specialPriceList" :key="'c' + data.id">
                            <div class="oxs-card-top">
                                <div class="oxs-product">
                                    <span class="oxs-mark" :style="{ '--c': avatarColor(productName(data)) }">
                                        <i class="ti ti-bottle"></i>
                                    </span>
                                    <div>
                                        <div class="oxs-name">@{{ productName(data) }}</div>
                                        <span class="oxs-code" v-if="data.product && data.product.product_code">@{{ data.product.product_code }}</span>
                                    </div>
                                </div>
                                <span class="oxs-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="oxs-prices" style="margin:10px 0">
                                <span class="special"><small>Special</small><b>@{{ money(data.price) }}</b></span>
                                <span v-if="data.product && data.product.selling_price != null">
                                    <small>Catalog</small><b>@{{ money(data.product.selling_price) }}</b>
                                </span>
                            </div>
                            <div class="oxs-row-actions">
                                <button type="button" class="oxs-btn oxs-btn-light" @click="showEditSpecialPriceModal(data)">
                                    <i class="ti ti-edit"></i>Edit
                                </button>
                                <button type="button" class="oxs-btn oxs-btn-light" @click="deleteItem(data)">
                                    <i class="ti ti-trash"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxs-foot" v-if="pagination.total">
                        <div class="oxs-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="getSpecialPriceList(1)">
                                <option :value="10">10 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                                <option :value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxs-pager">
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

        <div class="modal fade oxm" id="add_special_price" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-discount"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ id ? 'Update this special price.' : 'Set a price for one product.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxm-body">
                            <div class="oxm-sec">
                                <div class="oxm-field">
                                    <label>Product <span class="req">*</span></label>
                                    <div class="oxm-input">
                                        <i class="ti ti-bottle"></i>
                                        <select v-model="product_id" class="form-select" name="product_id"
                                            v-validate.initial="product_id" data-rules="required">
                                            <option value="">Choose product</option>
                                            <option v-for="item in productList" :key="'p' + item.id" :value="item.id">
                                                @{{ item.product_name }}
                                            </option>
                                        </select>
                                    </div>
                                    <span v-if="err('product_id')" class="oxm-err">@{{ err('product_id') }}</span>
                                    <p class="oxm-err" v-if="errors.has('product_id')">@{{ errors.first('product_id') }}</p>
                                </div>
                                <div class="oxs-hint" v-if="selectedProduct">
                                    Catalog selling price <b>@{{ money(selectedProduct.selling_price) }}</b>
                                    <span v-if="selectedProduct.product_code"> · @{{ selectedProduct.product_code }}</span>
                                </div>
                                <div class="oxm-field">
                                    <label>Special price <span class="req">*</span></label>
                                    <div class="oxm-input">
                                        <i class="ti ti-cash"></i>
                                        <input type="number" class="form-control" name="price" id="price" step="any"
                                            v-model="price" placeholder="0.00" v-validate.initial="price" data-rules="required">
                                    </div>
                                    <span v-if="err('price')" class="oxm-err">@{{ err('price') }}</span>
                                    <p class="oxm-err" v-if="errors.has('price')">@{{ errors.first('price') }}</p>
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
                specialPriceList: [],
                productList: [],
                product_id: '',
                price: '',
                salesman_commission: '',
                executive_commission: '',
                status: '1',
                user_id: '',
                id: '',
                modelBtn: '',
                modelHeading: '',
                formSubmitted: false,
                submit_button_flag: false,
                search: '',
                searchTimer: null,
                filter_product_id: '',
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
            mounted: function() {
                this.getLoggedUserInfo();
                this.getSpecialPriceList();
                this.getProductList();
                $('#add_special_price').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            },
            computed: {
                isActived: function() {
                    return this.pagination.current_page;
                },
                pageActiveCount: function() {
                    return (this.specialPriceList || []).filter(function(row) {
                        return row.status == 1;
                    }).length;
                },
                pageInactiveCount: function() {
                    return (this.specialPriceList || []).filter(function(row) {
                        return row.status != 1;
                    }).length;
                },
                hasFilters: function() {
                    return this.search !== '' || this.filter_product_id !== '' || this.status_filter !== '';
                },
                selectedProduct: function() {
                    var id = this.product_id;
                    if (!id) return null;
                    return (this.productList || []).find(function(item) {
                        return item.id == id;
                    }) || null;
                },
                pagesNumber: function() {
                    if (!this.pagination.last_page) return [];
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) from = 1;
                    var to = from + (this.offset * 2);
                    if (to > this.pagination.last_page) to = this.pagination.last_page;
                    var pages = [];
                    for (var i = from; i <= to; i++) pages.push(i);
                    return pages;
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
                productName: function(row) {
                    return row.product && row.product.product_name ? row.product.product_name : 'Unknown product';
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
                        self.getSpecialPriceList(1);
                    }, 350);
                },
                setStatus: function(value) {
                    if (this.status_filter === value) return;
                    this.status_filter = value;
                    this.getSpecialPriceList(1);
                },
                resetFilters: function() {
                    this.search = '';
                    this.filter_product_id = '';
                    this.status_filter = '';
                    this.getSpecialPriceList(1);
                },
                showEditSpecialPriceModal: function(data) {
                    if (data && data.id > 0) {
                        this.status = data.status == 1 ? '1' : '0';
                        this.product_id = data.product_id;
                        this.salesman_commission = data.salesman_commission;
                        this.executive_commission = data.executive_commission;
                        this.price = data.price;
                        this.id = data.id;
                        this.formSubmitted = false;
                        this.formErrors = {};
                        this.modelHeading = 'Edit Special Price';
                        this.modelBtn = 'Update';
                        $('#add_special_price').modal('show');
                    } else {
                        this.resetForm();
                        this.modelHeading = 'Add Special Price';
                        this.modelBtn = 'Create';
                        $('#add_special_price').modal('show');
                    }
                },
                resetForm: function() {
                    this.status = '1';
                    this.price = '';
                    this.product_id = '';
                    this.salesman_commission = '';
                    this.executive_commission = '';
                    this.id = '';
                    this.formSubmitted = false;
                    this.formErrors = {};
                    if (this.errors && this.errors.clear) this.errors.clear();
                },
                changePage: function(page) {
                    this.getSpecialPriceList(page);
                },
                validateBeforeSubmit: function() {
                    this.$validator.validateAll();
                    if (!this.errors.any()) this.createSpecialPrice();
                },
                createSpecialPrice: function() {
                    var formData = new FormData();
                    formData.append('status', this.status);
                    formData.append('price', this.price);
                    formData.append('salesman_commission', this.salesman_commission);
                    formData.append('executive_commission', this.executive_commission);
                    formData.append('product_id', this.product_id);
                    formData.append('id', this.id);
                    formData.append('user_id', this.user_id);
                    this.submit_button_flag = true;

                    var request;
                    if (this.id > 0) {
                        formData.append('_method', 'put');
                        request = axios.post('/api/special-price/update', formData);
                    } else {
                        request = axios.post('/api/special-price/store', formData);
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
                        this.getSpecialPriceList(this.pagination.current_page || 1);
                        this.resetForm();
                        $('#add_special_price').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        this.submit_button_flag = false;
                    }
                },
                deleteItem: function(data) {
                    Swal.fire({
                        title: 'Delete the price for ' + this.productName(data) + '?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#c2185b',
                        cancelButtonColor: '#6b7f99',
                        confirmButtonText: 'Yes, delete it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete('/api/delete/special-price', {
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
                getSpecialPriceList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    axios.get('/api/special-price/list', {
                        params: {
                            page: page,
                            page_length: this.pagination.per_page,
                            search: this.search,
                            product_id: this.filter_product_id,
                            status: this.status_filter
                        }
                    }).then(response => {
                        var payload = response.data.data || {};
                        this.specialPriceList = payload.specialPrice || [];
                        if (payload.pagination) this.pagination = payload.pagination;
                        this.loading = false;
                    }).catch(() => {
                        this.loading = false;
                    });
                },
                getProductList: function() {
                    axios.get('/api/product/list', {
                        params: {
                            platform: 'api',
                            productType: 'Product'
                        }
                    }).then(response => {
                        var payload = response.data.data || {};
                        this.productList = payload.products || payload || [];
                    }).catch(function() {});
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
                }
            }
        });
    </script>
@endsection
