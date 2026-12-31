@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container {
            z-index: 99999 !important;
        }

        .oxd {
            --oxd-brand: #c2185b;
            --oxd-brand-2: #ff4f8b;
            --oxd-water: #1f8de8;
            --oxd-ink: #14233a;
            --oxd-muted: #7a8aa0;
            --oxd-border: #e8eef5;
        }

        .oxd-anim {
            animation: oxdUp .45s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes oxdUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxd .page-header .oxd-sub {
            margin: 2px 0 0 52px;
            font-size: 13px;
            color: var(--oxd-muted);
        }

        .oxd-actions { display: flex; justify-content: flex-end; }

        .oxd-btn {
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

        .oxd-btn i { font-size: 16px; }
        .oxd-btn:hover { transform: translateY(-1px); }

        .oxd-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxd-brand), var(--oxd-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxd-btn-primary:hover { color: #fff; }

        .oxd-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxd-border);
        }

        .oxd-btn-light:hover {
            color: var(--oxd-brand);
            border-color: rgba(194, 24, 91, .3);
        }

        .oxd-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxd-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxd-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxd-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxd-stat-ico {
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

        .oxd-stat div>span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxd-muted);
        }

        .oxd-stat div>b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxd-ink);
            line-height: 1.2;
        }

        .oxd-panel {
            background: #fff;
            border: 1px solid var(--oxd-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxd-toolbar {
            padding: 12px 14px;
            border-bottom: 1px solid var(--oxd-border);
        }

        .oxd-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxd-search {
            position: relative;
            flex: 1 1 220px;
            min-width: 180px;
        }

        .oxd-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxd-search input,
        .oxd-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxd-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxd-ink);
            outline: none;
        }

        .oxd-search input {
            width: 100%;
            padding: 0 12px 0 38px;
        }

        .oxd-select {
            padding: 0 10px;
            min-width: 150px;
        }

        .oxd-search input:focus,
        .oxd-select:focus {
            background: #fff;
            border-color: var(--oxd-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxd-seg {
            display: inline-flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxd-border);
        }

        .oxd-seg button {
            height: 32px;
            padding: 0 11px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #5a6d87;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .oxd-seg button.active {
            color: var(--oxd-brand);
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(20, 35, 58, .35);
        }

        .oxd-seg button.active.good { color: #0f9d63; }
        .oxd-seg button.active.bad { color: #e11d48; }

        .oxd-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxd-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxd-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxd-muted);
            border-bottom: 1px solid var(--oxd-border);
            white-space: nowrap;
        }

        .oxd-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxd-border);
            vertical-align: middle;
        }

        .oxd-table tbody tr:hover { background: #f9fbfe; }
        .oxd-table tbody tr:last-child td { border-bottom: 0; }

        .oxd-num { color: #a0afc2; font-weight: 700; font-size: 12px; }

        .oxd-product { display: flex; align-items: center; gap: 10px; min-width: 220px; }

        .oxd-mark {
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

        .oxd-name { font-weight: 700; color: var(--oxd-ink); line-height: 1.25; }
        .oxd-ar { font-size: 12px; color: #6a7d96; direction: rtl; }

        .oxd-code {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 2px;
            padding: 1px 7px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            color: var(--oxd-water);
            background: #eaf4fe;
        }

        .oxd-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            background: #f3f6fa;
            color: #4a5d78;
        }

        .oxd-chip.pack { color: #1f8de8; background: #eaf4fe; }
        .oxd-chip.cartoon { color: #6a2fc9; background: #f3eefe; }

        .oxd-prices {
            display: flex;
            gap: 10px;
        }

        .oxd-prices span { display: block; min-width: 52px; }
        .oxd-prices small {
            display: block;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: var(--oxd-muted);
        }

        .oxd-prices b { font-size: 13px; color: var(--oxd-ink); }

        .oxd-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .oxd-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .oxd-status.on { color: #0f9d63; background: #e5f7ef; }
        .oxd-status.off { color: #e11d48; background: #ffe9ee; }

        .oxd-row-actions { display: flex; justify-content: flex-end; gap: 6px; }

        .oxd-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxd-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxd-icon-btn:hover { color: #fff; background: var(--oxd-water); border-color: var(--oxd-water); }
        .oxd-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxd-cards { display: none; padding: 10px; gap: 10px; }

        .oxd-card {
            padding: 12px;
            border-radius: 14px;
            border: 1px solid var(--oxd-border);
        }

        .oxd-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxd-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxdShimmer 1.2s linear infinite;
        }

        @keyframes oxdShimmer { to { background-position: -200% 0; } }

        .oxd-empty { text-align: center; padding: 40px 16px; color: var(--oxd-muted); }

        .oxd-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxd-brand);
            background: #fff0f5;
        }

        .oxd-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxd-ink); margin-bottom: 2px; }

        .oxd-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxd-border);
        }

        .oxd-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxd-muted);
            flex-wrap: wrap;
        }

        .oxd-foot-info b { color: var(--oxd-ink); }

        .oxd-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxd-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxd-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxd-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxd-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxd-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxd-brand), var(--oxd-brand-2));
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
                linear-gradient(120deg, #a3134c 0%, #c2185b 42%, #1f8de8 100%);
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

        .oxd-choices { display: flex; gap: 8px; }

        .oxd-choices label {
            flex: 1;
            margin: 0;
            height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #4a5d78;
            cursor: pointer;
        }

        .oxd-choices input { display: none; }

        .oxd-choices label.active {
            color: #c2185b;
            border-color: #c2185b;
            background: #fff4f8;
        }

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

        @media (max-width: 1199.98px) {
            .oxd-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxd-table-wrap { display: none; }
            .oxd-cards { display: grid; }
            .oxd .page-header .oxd-sub { margin-left: 0; }
            .oxd-actions { margin-top: 10px; }
            .oxd-actions .oxd-btn,
            .oxd-select { width: 100%; }
            .oxd-foot { justify-content: center; }
            .oxm .modal-dialog { margin: 0; max-width: 100%; }
            .oxm .modal-content { border-radius: 0; min-height: 100vh; }
            .oxm-body { max-height: none; }
            .oxd-choices { flex-direction: column; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxd">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="page-title">Products</h4>
                            <p class="oxd-sub">Catalog, pack type and selling prices in one list.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="oxd-actions">
                                <button type="button" class="oxd-btn oxd-btn-primary" @click="showEditProductModal(0)">
                                    <i class="ti ti-plus"></i>Create product
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxd-stats">
                    <div class="oxd-stat oxd-anim" style="--c:#c2185b">
                        <span class="oxd-stat-ico"><i class="ti ti-bottle"></i></span>
                        <div><span>Total</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxd-stat oxd-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxd-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active on this page</span><b>@{{ pageActiveCount }}</b></div>
                    </div>
                    <div class="oxd-stat oxd-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxd-stat-ico"><i class="ti ti-circle-x"></i></span>
                        <div><span>Inactive on this page</span><b>@{{ pageInactiveCount }}</b></div>
                    </div>
                    <div class="oxd-stat oxd-anim" style="--c:#1f8de8;animation-delay:180ms">
                        <span class="oxd-stat-ico"><i class="ti ti-packages"></i></span>
                        <div><span>Type</span><b>@{{ typeLabel(filter_product_type) || 'All' }}</b></div>
                    </div>
                </div>

                <div class="oxd-panel oxd-anim" style="animation-delay:80ms">
                    <div class="oxd-toolbar">
                        <div class="oxd-toolbar-row">
                            <div class="oxd-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search name, code or category">
                            </div>
                            <select class="oxd-select" v-model="filter_category_id" @change="getProductList(1)">
                                <option value="">All categories</option>
                                <option v-for="item in categoryList" :key="item.id" :value="item.id">
                                    @{{ item.category_name }}
                                </option>
                            </select>
                            <div class="oxd-seg">
                                <button type="button" :class="{ active: filter_product_type === '' }"
                                    @click="setType('')">All</button>
                                <button type="button" :class="{ active: filter_product_type === '{{ config('constants.cartoon') }}' }"
                                    @click="setType('{{ config('constants.cartoon') }}')">
                                    <i class="ti ti-box"></i>Carton
                                </button>
                                <button type="button" :class="{ active: filter_product_type === '{{ config('constants.pack') }}' }"
                                    @click="setType('{{ config('constants.pack') }}')">
                                    <i class="ti ti-package"></i>Pack
                                </button>
                            </div>
                            <div class="oxd-seg">
                                <button type="button" :class="{ active: status_filter === '' }"
                                    @click="setStatus('')">All</button>
                                <button type="button" class="good" :class="{ active: status_filter === '1' }"
                                    @click="setStatus('1')">Active</button>
                                <button type="button" class="bad" :class="{ active: status_filter === '0' }"
                                    @click="setStatus('0')">Inactive</button>
                            </div>
                            <button type="button" class="oxd-btn oxd-btn-light" @click="resetFilter"
                                v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxd-table-wrap">
                        <table class="oxd-table">
                            <thead>
                                <tr>
                                    <th style="width:42px">#</th>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Type</th>
                                    <th>Prices</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 6" :key="'sk' + n">
                                        <td><div class="oxd-skel" style="width:18px"></div></td>
                                        <td><div class="oxd-skel" style="width:70%"></div></td>
                                        <td><div class="oxd-skel" style="width:70px"></div></td>
                                        <td><div class="oxd-skel" style="width:50px"></div></td>
                                        <td><div class="oxd-skel" style="width:140px"></div></td>
                                        <td><div class="oxd-skel" style="width:54px"></div></td>
                                        <td><div class="oxd-skel ms-auto" style="width:68px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!productList.length">
                                    <td colspan="7">
                                        <div class="oxd-empty">
                                            <div class="oxd-empty-ico"><i class="ti ti-bottle-off"></i></div>
                                            <h6>No products found</h6>
                                            <p class="mb-0">Try another name, category, or type.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in productList" :key="data.id">
                                    <td class="oxd-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxd-product">
                                            <span class="oxd-mark" :style="{ '--c': avatarColor(data.product_name) }">
                                                <i :class="data.product_type === 'pack' ? 'ti ti-package' : 'ti ti-box'"></i>
                                            </span>
                                            <div>
                                                <div class="oxd-name">@{{ data.product_name }}</div>
                                                <div class="oxd-ar" v-if="data.ar_product_name">@{{ data.ar_product_name }}</div>
                                                <span class="oxd-code" v-if="data.product_code">
                                                    <i class="ti ti-hash"></i>@{{ data.product_code }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxd-chip">@{{ data.category ? data.category.category_name : '—' }}</span>
                                    </td>
                                    <td>
                                        <span class="oxd-chip" :class="data.product_type">@{{ typeLabel(data.product_type) }}</span>
                                    </td>
                                    <td>
                                        <div class="oxd-prices">
                                            <span><small>Unit</small><b>@{{ money(data.unit_price) }}</b></span>
                                            <span><small>Sell</small><b>@{{ money(data.selling_price) }}</b></span>
                                            <span><small>Out</small><b>@{{ money(data.outside_selling_price) }}</b></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxd-status" :class="data.status == 1 ? 'on' : 'off'">
                                            @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="oxd-row-actions">
                                            <button type="button" class="oxd-icon-btn" title="Edit"
                                                @click="showEditProductModal(data)">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="oxd-icon-btn danger" title="Delete"
                                                @click="deleteItem(data)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxd-cards">
                        <div class="oxd-empty" v-if="!loading && !productList.length">
                            <div class="oxd-empty-ico"><i class="ti ti-bottle-off"></i></div>
                            <h6>No products found</h6>
                        </div>
                        <div class="oxd-card" v-else v-for="data in productList" :key="'c' + data.id">
                            <div class="oxd-card-top">
                                <div class="oxd-product">
                                    <span class="oxd-mark" :style="{ '--c': avatarColor(data.product_name) }">
                                        <i :class="data.product_type === 'pack' ? 'ti ti-package' : 'ti ti-box'"></i>
                                    </span>
                                    <div>
                                        <div class="oxd-name">@{{ data.product_name }}</div>
                                        <span class="oxd-code">@{{ data.product_code }}</span>
                                    </div>
                                </div>
                                <span class="oxd-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="oxd-prices" style="margin:10px 0">
                                <span><small>Unit</small><b>@{{ money(data.unit_price) }}</b></span>
                                <span><small>Sell</small><b>@{{ money(data.selling_price) }}</b></span>
                                <span><small>Out</small><b>@{{ money(data.outside_selling_price) }}</b></span>
                            </div>
                            <div class="oxd-row-actions">
                                <button type="button" class="oxd-btn oxd-btn-light" @click="showEditProductModal(data)">
                                    <i class="ti ti-edit"></i>Edit
                                </button>
                                <button type="button" class="oxd-btn oxd-btn-light" @click="deleteItem(data)">
                                    <i class="ti ti-trash"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxd-foot" v-if="pagination.total">
                        <div class="oxd-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="getProductList(1)">
                                <option :value="10">10 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                                <option :value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxd-pager">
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

        <div class="modal fade oxm" id="add_product" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-bottle"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ id ? 'Update this product.' : 'Add a product to the catalog.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxm-body">
                            <div class="oxm-sec">
                                <div class="oxm-sec-head">
                                    <span class="ico" style="--c:#c2185b"><i class="ti ti-bottle"></i></span>
                                    <h6>Product</h6>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Category <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-category"></i>
                                                <select v-model="category_id" class="form-select" name="category_id"
                                                    v-validate.initial="category_id" data-rules="required">
                                                    <option value="">Choose category</option>
                                                    <option v-for="item in categoryList" :key="'cat' + item.id" :value="item.id">
                                                        @{{ item.category_name }}
                                                    </option>
                                                </select>
                                            </div>
                                            <span v-if="err('category_id')" class="oxm-err">@{{ err('category_id') }}</span>
                                            <p class="oxm-err" v-if="errors.has('category_id')">@{{ errors.first('category_id') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Product name <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-tag"></i>
                                                <input type="text" class="form-control" name="product_name" id="product_name"
                                                    v-model="product_name" v-validate.initial="product_name"
                                                    data-rules="required" placeholder="Product name">
                                            </div>
                                            <span v-if="err('product_name')" class="oxm-err">@{{ err('product_name') }}</span>
                                            <p class="oxm-err" v-if="errors.has('product_name')">@{{ errors.first('product_name') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Name in Arabic</label>
                                            <div class="oxm-input">
                                                <i class="ti ti-language"></i>
                                                <input type="text" class="form-control" name="ar_product_name"
                                                    v-model="ar_product_name" placeholder="اسم المنتج" dir="rtl"
                                                    @input="ar_product_name = (ar_product_name || '').replace(/[^\u0600-\u06FF\s]/g, '')">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Unit of measure</label>
                                            <div class="oxd-choices">
                                                <label :class="{ active: product_uom === '{{ config('constants.PCS') }}' }">
                                                    <input type="radio" name="product_uom" value="{{ config('constants.PCS') }}" v-model="product_uom">
                                                    {{ config('constants.PCS') }}
                                                </label>
                                                <label :class="{ active: product_uom === '{{ config('constants.PACK') }}' }">
                                                    <input type="radio" name="product_uom" value="{{ config('constants.PACK') }}" v-model="product_uom">
                                                    {{ config('constants.PACK') }}
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="oxm-field">
                                            <label>Product type</label>
                                            <div class="oxd-choices">
                                                <label :class="{ active: product_type === '{{ config('constants.cartoon') }}' }">
                                                    <input type="radio" name="product_type" value="{{ config('constants.cartoon') }}" v-model="product_type">
                                                    <i class="ti ti-box"></i>Carton
                                                </label>
                                                <label :class="{ active: product_type === '{{ config('constants.pack') }}' }">
                                                    <input type="radio" name="product_type" value="{{ config('constants.pack') }}" v-model="product_type">
                                                    <i class="ti ti-package"></i>Pack
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="oxm-sec">
                                <div class="oxm-sec-head">
                                    <span class="ico" style="--c:#0f9d63"><i class="ti ti-cash"></i></span>
                                    <h6>Prices</h6>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Unit price <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-cash"></i>
                                                <input type="number" class="form-control" name="unit_price" step="any"
                                                    v-model="unit_price" placeholder="0.00"
                                                    v-validate.initial="unit_price" data-rules="'required|min:0.01'">
                                            </div>
                                            <span v-if="err('unit_price')" class="oxm-err">@{{ err('unit_price') }}</span>
                                            <p class="oxm-err" v-if="errors.has('unit_price')">@{{ errors.first('unit_price') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Selling price <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-receipt"></i>
                                                <input type="number" class="form-control" name="selling_price" step="any"
                                                    v-model="selling_price" placeholder="0.00"
                                                    v-validate.initial="selling_price" data-rules="'required|min:0.01'">
                                            </div>
                                            <span v-if="err('selling_price')" class="oxm-err">@{{ err('selling_price') }}</span>
                                            <p class="oxm-err" v-if="errors.has('selling_price')">@{{ errors.first('selling_price') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="oxm-field">
                                            <label>Outside price <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-world"></i>
                                                <input type="number" class="form-control" name="outside_selling_price" step="any"
                                                    v-model="outside_selling_price" placeholder="0.00"
                                                    v-validate.initial="outside_selling_price" data-rules="'required|min:0.01'">
                                            </div>
                                            <span v-if="err('outside_selling_price')" class="oxm-err">@{{ err('outside_selling_price') }}</span>
                                            <p class="oxm-err" v-if="errors.has('outside_selling_price')">@{{ errors.first('outside_selling_price') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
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
                supplierList: [],
                taxList: [],
                productList: [],
                categoryList: [],
                product_name: '',
                ar_product_name: '',
                product_uom: '{{ config('constants.PCS') }}',
                product_type: '{{ config('constants.cartoon') }}',
                product_code: '',
                unit_price: '',
                selling_price: '',
                outside_selling_price: '',
                tax_id: '',
                remarks: '',
                status: '1',
                user_id: '',
                id: '',
                category_id: '',
                modelBtn: '',
                modelHeading: '',
                filter_product_type: '',
                filter_category_id: '',
                status_filter: '',
                formSubmitted: false,
                submit_button_flag: false,
                search: '',
                searchTimer: null,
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
                delivery_vehicle_commission: 0,
                executive_commission: 0,
                salesman_commission: 0,
            },
            computed: {
                isActived: function() {
                    return this.pagination.current_page;
                },
                pageActiveCount: function() {
                    return (this.productList || []).filter(function(row) {
                        return row.status == 1;
                    }).length;
                },
                pageInactiveCount: function() {
                    return (this.productList || []).filter(function(row) {
                        return row.status != 1;
                    }).length;
                },
                hasFilters: function() {
                    return this.search !== '' || this.filter_product_type !== '' || this.status_filter !== '' || this.filter_category_id !== '';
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
                typeLabel: function(type) {
                    if (type === '{{ config('constants.cartoon') }}') return 'Carton';
                    if (type === '{{ config('constants.pack') }}') return 'Pack';
                    return type || '';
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
                        self.getProductList(1);
                    }, 350);
                },
                setType: function(type) {
                    if (this.filter_product_type === type) return;
                    this.filter_product_type = type;
                    this.getProductList(1);
                },
                setStatus: function(value) {
                    if (this.status_filter === value) return;
                    this.status_filter = value;
                    this.getProductList(1);
                },
                changePage: function(page) {
                    this.getProductList(page);
                },
                validateBeforeSubmit: function() {
                    this.$validator.validateAll();
                    if (!this.errors.any()) {
                        this.createProduct();
                    }
                },
                createProduct: function() {
                    var formData = new FormData();
                    formData.append('category_id', this.category_id);
                    formData.append('product_name', this.product_name);
                    formData.append('ar_product_name', this.ar_product_name);
                    formData.append('product_uom', this.product_uom);
                    formData.append('product_type', this.product_type);
                    formData.append('unit_price', this.unit_price);
                    formData.append('selling_price', this.selling_price);
                    formData.append('outside_selling_price', this.outside_selling_price);
                    formData.append('tax_id', this.tax_id);
                    formData.append('remarks', this.remarks);
                    formData.append('status', this.status);
                    formData.append('id', this.id);
                    formData.append('user_id', this.user_id);
                    formData.append('delivery_vehicle_commission', this.delivery_vehicle_commission);
                    formData.append('executive_commission', this.executive_commission);
                    formData.append('salesman_commission', this.salesman_commission);
                    this.submit_button_flag = true;

                    var request;
                    if (this.id > 0) {
                        formData.append('_method', 'put');
                        request = axios.post('/api/product/update', formData);
                    } else {
                        request = axios.post('/api/product/store', formData);
                    }

                    request.then(response => {
                        this.showAPIResponse(response);
                    }).catch(error => {
                        this.submit_button_flag = false;
                        this.formErrors = (error.response && error.response.data && error.response.data.errors) || {};
                        var message = error.response && error.response.data && error.response.data.message;
                        if (message) Vue.$toast.error(message, 'Error Alert');
                    });
                },
                showAPIResponse: function(response) {
                    if (response.data.code == 0) {
                        Vue.$toast.success(response.data.message, 'Success Alert');
                        this.submit_button_flag = false;
                        this.formSubmitted = true;
                        this.formErrors = {};
                        this.getProductList(this.pagination.current_page || 1);
                        this.resetForm();
                        $('#add_product').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        this.submit_button_flag = false;
                    }
                },
                showEditProductModal: function(data) {
                    if (data && data.id > 0) {
                        this.product_name = data.product_name || '';
                        this.ar_product_name = data.ar_product_name || '';
                        this.product_uom = data.product_uom || '{{ config('constants.PCS') }}';
                        this.product_type = data.product_type || '{{ config('constants.cartoon') }}';
                        this.unit_price = data.unit_price;
                        this.selling_price = data.selling_price;
                        this.outside_selling_price = data.outside_selling_price;
                        this.category_id = data.category_id;
                        this.tax_id = data.tax_id || '';
                        this.remarks = data.remarks || '';
                        this.status = data.status == 1 ? '1' : '0';
                        this.id = data.id;
                        this.delivery_vehicle_commission = data.delivery_vehicle_commission;
                        this.executive_commission = data.executive_commission;
                        this.salesman_commission = data.salesman_commission;
                        this.formSubmitted = false;
                        this.formErrors = {};
                        this.modelHeading = 'Edit Product';
                        this.modelBtn = 'Update';
                        $('#add_product').modal('show');
                    } else {
                        this.resetForm();
                        this.modelHeading = 'Add Product';
                        this.modelBtn = 'Create';
                        $('#add_product').modal('show');
                    }
                },
                deleteItem: function(data) {
                    Swal.fire({
                        title: 'Delete ' + (data.product_name || data.product_code) + '?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#c2185b',
                        cancelButtonColor: '#6b7f99',
                        confirmButtonText: 'Yes, delete it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete('/api/delete/product', {
                                data: {
                                    id: data.id,
                                    user_id: this.user_id
                                }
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
                getProductList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    axios.get('/api/product/list', {
                        params: {
                            page: page,
                            page_length: this.pagination.per_page,
                            search: this.search,
                            product_type: this.filter_product_type,
                            category_id: this.filter_category_id,
                            status: this.status_filter
                        }
                    }).then(response => {
                        var payload = response.data.data || {};
                        this.productList = payload.products || [];
                        if (payload.pagination) this.pagination = payload.pagination;
                        this.loading = false;
                    }).catch(() => {
                        this.loading = false;
                    });
                },
                getProductCategoryList: function() {
                    axios.get('/api/category/list', {
                        params: { platform: 'api' }
                    }).then(response => {
                        this.categoryList = response.data.data || [];
                    }).catch(function() {});
                },
                getTaxList: function() {
                    axios.get('/api/tax/list', {
                        params: { platform: 'api' }
                    }).then(response => {
                        this.taxList = response.data.data || [];
                    }).catch(function() {});
                },
                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin') {
                        $('#user_type').text('Super Admin');
                    }
                    var userImage = user.data.user_image;
                    var src = userImage ? this.base_url + '/storage/' + userImage :
                        'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                },
                resetForm: function() {
                    this.product_name = '';
                    this.ar_product_name = '';
                    this.product_uom = '{{ config('constants.PCS') }}';
                    this.product_type = '{{ config('constants.cartoon') }}';
                    this.unit_price = '';
                    this.selling_price = '';
                    this.outside_selling_price = '';
                    this.category_id = '';
                    this.tax_id = '';
                    this.remarks = '';
                    this.status = '1';
                    this.id = '';
                    this.formSubmitted = false;
                    this.formErrors = {};
                    this.delivery_vehicle_commission = 0;
                    this.executive_commission = 0;
                    this.salesman_commission = 0;
                    if (this.errors && this.errors.clear) this.errors.clear();
                },
                resetFilter: function() {
                    this.search = '';
                    this.filter_product_type = '';
                    this.filter_category_id = '';
                    this.status_filter = '';
                    this.getProductList(1);
                }
            },
            mounted: function() {
                this.getLoggedUserInfo();
                this.getProductList();
                this.getProductCategoryList();
                this.getTaxList();
                $('#add_product').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            }
        });
    </script>
@endsection
