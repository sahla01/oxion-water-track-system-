@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container {
            z-index: 99999 !important;
        }

        .oxg {
            --oxg-brand: #c2185b;
            --oxg-brand-2: #ff4f8b;
            --oxg-water: #1f8de8;
            --oxg-ink: #14233a;
            --oxg-muted: #7a8aa0;
            --oxg-border: #e8eef5;
        }

        .oxg-anim {
            animation: oxgUp .45s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes oxgUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .oxg .page-header .oxg-sub {
            margin: 2px 0 0 52px;
            font-size: 13px;
            color: var(--oxg-muted);
        }

        .oxg-actions {
            display: flex;
            justify-content: flex-end;
        }

        .oxg-btn {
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
            cursor: pointer;
            white-space: nowrap;
            background: transparent;
        }

        .oxg-btn i {
            font-size: 16px;
        }

        .oxg-btn:hover {
            transform: translateY(-1px);
        }

        .oxg-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxg-brand), var(--oxg-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxg-btn-primary:hover {
            color: #fff;
        }

        .oxg-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxg-border);
        }

        .oxg-btn-light:hover {
            color: var(--oxg-brand);
            border-color: rgba(194, 24, 91, .3);
        }

        .oxg-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxg-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxg-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxg-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxg-stat-ico {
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

        .oxg-stat div>span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxg-muted);
        }

        .oxg-stat div>b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxg-ink);
            line-height: 1.2;
        }

        .oxg-panel {
            background: #fff;
            border: 1px solid var(--oxg-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxg-toolbar {
            padding: 12px 14px;
            border-bottom: 1px solid var(--oxg-border);
        }

        .oxg-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxg-search {
            position: relative;
            flex: 1 1 240px;
            min-width: 180px;
        }

        .oxg-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxg-search input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxg-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxg-ink);
            outline: none;
        }

        .oxg-search input:focus {
            background: #fff;
            border-color: var(--oxg-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxg-seg {
            display: inline-flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxg-border);
        }

        .oxg-seg button {
            height: 32px;
            padding: 0 12px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #5a6d87;
        }

        .oxg-seg button.active {
            color: var(--oxg-brand);
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(20, 35, 58, .35);
        }

        .oxg-seg button.active.good {
            color: #0f9d63;
        }

        .oxg-seg button.active.bad {
            color: #e11d48;
        }

        .oxg-table-wrap {
            padding: 0 8px;
            overflow-x: auto;
        }

        .oxg-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxg-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxg-muted);
            border-bottom: 1px solid var(--oxg-border);
            white-space: nowrap;
        }

        .oxg-table tbody td {
            padding: 9px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxg-border);
            vertical-align: middle;
        }

        .oxg-table tbody tr:hover {
            background: #f9fbfe;
        }

        .oxg-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .oxg-num {
            color: #a0afc2;
            font-weight: 700;
            font-size: 12px;
            width: 42px;
        }

        .oxg-cat {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .oxg-mark {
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

        .oxg-name {
            font-weight: 700;
            color: var(--oxg-ink);
            line-height: 1.25;
        }

        .oxg-ar {
            font-size: 12px;
            color: #6a7d96;
            direction: rtl;
        }

        .oxg-code {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 2px;
            padding: 1px 7px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            color: var(--oxg-water);
            background: #eaf4fe;
        }

        .oxg-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .oxg-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .oxg-status.on {
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxg-status.off {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxg-row-actions {
            display: flex;
            justify-content: flex-end;
            gap: 6px;
        }

        .oxg-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxg-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxg-icon-btn:hover {
            color: #fff;
            background: var(--oxg-water);
            border-color: var(--oxg-water);
        }

        .oxg-icon-btn.danger:hover {
            background: #e11d48;
            border-color: #e11d48;
        }

        .oxg-cards {
            display: none;
            padding: 10px;
            gap: 10px;
        }

        .oxg-card {
            padding: 12px;
            border-radius: 14px;
            border: 1px solid var(--oxg-border);
        }

        .oxg-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxg-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxgShimmer 1.2s linear infinite;
        }

        @keyframes oxgShimmer {
            to {
                background-position: -200% 0;
            }
        }

        .oxg-empty {
            text-align: center;
            padding: 40px 16px;
            color: var(--oxg-muted);
        }

        .oxg-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxg-brand);
            background: #fff0f5;
        }

        .oxg-empty h6 {
            font-size: 15px;
            font-weight: 700;
            color: var(--oxg-ink);
            margin-bottom: 2px;
        }

        .oxg-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxg-border);
        }

        .oxg-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxg-muted);
            flex-wrap: wrap;
        }

        .oxg-foot-info b {
            color: var(--oxg-ink);
        }

        .oxg-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxg-border);
            padding: 0 8px;
            font-size: 12.5px;
            color: #34465f;
            background: #fff;
        }

        .oxg-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxg-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxg-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxg-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxg-brand), var(--oxg-brand-2));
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
                linear-gradient(120deg, #a3134c 0%, #c2185b 40%, #6a2fc9 100%);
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

        .oxm-head h5 {
            margin: 0;
            color: #fff;
            font-size: 16.5px;
            font-weight: 800;
        }

        .oxm-head p {
            margin: 0;
            font-size: 12px;
            opacity: .85;
        }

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
            padding: 16px 16px 4px;
            background: #f3f6fb;
        }

        .oxm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 14px 14px 4px;
        }

        .oxm-field {
            margin-bottom: 12px;
        }

        .oxm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxm-field .req {
            color: #e11d48;
        }

        .oxm-input {
            position: relative;
        }

        .oxm-input>i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
        }

        .oxm .form-control {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            padding-left: 36px;
            font-size: 13.5px;
        }

        .oxm .form-control:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxm-err {
            display: block;
            margin-top: 4px;
            font-size: 12px;
            color: #e11d48;
        }

        .oxm-status {
            display: flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
        }

        .oxm-status input {
            display: none;
        }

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

        .oxm-status input:checked+label.on {
            color: #0f9d63;
            background: #fff;
        }

        .oxm-status input:checked+label.off {
            color: #e11d48;
            background: #fff;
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

        .oxm-btn-light {
            background: #f3f6fa;
            color: #4a5d78;
            border-color: #e3eaf3;
        }

        .oxm-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxm-btn-primary:disabled {
            opacity: .7;
        }

        @media (max-width: 767.98px) {
            .oxg-stats {
                grid-template-columns: 1fr;
            }

            .oxg-table-wrap {
                display: none;
            }

            .oxg-cards {
                display: grid;
            }

            .oxg .page-header .oxg-sub {
                margin-left: 0;
            }

            .oxg-actions {
                margin-top: 10px;
            }

            .oxg-actions .oxg-btn {
                width: 100%;
            }

            .oxg-foot {
                justify-content: center;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxg">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="page-title">Product Category</h4>
                            <p class="oxg-sub">Codes, names and status for the product catalog.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="oxg-actions">
                                <button type="button" class="oxg-btn oxg-btn-primary" @click="showEditCategoryModal(0)">
                                    <i class="ti ti-plus"></i>Create category
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxg-stats">
                    <div class="oxg-stat oxg-anim" style="--c:#c2185b">
                        <span class="oxg-stat-ico"><i class="ti ti-category"></i></span>
                        <div><span>Total</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxg-stat oxg-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxg-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active on this page</span><b>@{{ pageActiveCount }}</b></div>
                    </div>
                    <div class="oxg-stat oxg-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxg-stat-ico"><i class="ti ti-circle-x"></i></span>
                        <div><span>Inactive on this page</span><b>@{{ pageInactiveCount }}</b></div>
                    </div>
                </div>

                <div class="oxg-panel oxg-anim" style="animation-delay:80ms">
                    <div class="oxg-toolbar">
                        <div class="oxg-toolbar-row">
                            <div class="oxg-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search name, Arabic name or code">
                            </div>
                            <div class="oxg-seg">
                                <button type="button" :class="{ active: status_filter === '' }"
                                    @click="setStatus('')">All</button>
                                <button type="button" class="good" :class="{ active: status_filter === '1' }"
                                    @click="setStatus('1')">Active</button>
                                <button type="button" class="bad" :class="{ active: status_filter === '0' }"
                                    @click="setStatus('0')">Inactive</button>
                            </div>
                            <button type="button" class="oxg-btn oxg-btn-light" @click="resetFilters"
                                v-if="search || status_filter !== ''">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxg-table-wrap">
                        <table class="oxg-table">
                            <thead>
                                <tr>
                                    <th class="oxg-num">#</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 4" :key="'sk' + n">
                                        <td><div class="oxg-skel" style="width:18px"></div></td>
                                        <td><div class="oxg-skel" style="width:55%"></div></td>
                                        <td><div class="oxg-skel" style="width:60px"></div></td>
                                        <td><div class="oxg-skel ms-auto" style="width:70px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!productCategoryList.length">
                                    <td colspan="4">
                                        <div class="oxg-empty">
                                            <div class="oxg-empty-ico"><i class="ti ti-category-minus"></i></div>
                                            <h6>No categories found</h6>
                                            <p class="mb-0">Try another name or code, or clear the status filter.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in productCategoryList" :key="data.id">
                                    <td class="oxg-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxg-cat">
                                            <span class="oxg-mark" :style="{ '--c': avatarColor(data.category_name) }">
                                                @{{ initials(data.category_name) }}
                                            </span>
                                            <div>
                                                <div class="oxg-name">@{{ data.category_name }}</div>
                                                <div class="oxg-ar" v-if="data.ar_category_name">@{{ data.ar_category_name }}</div>
                                                <span class="oxg-code" v-if="data.category_code">
                                                    <i class="ti ti-hash"></i>@{{ data.category_code }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxg-status" :class="data.status == 1 ? 'on' : 'off'">
                                            @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="oxg-row-actions">
                                            <button type="button" class="oxg-icon-btn" title="Edit"
                                                @click="showEditCategoryModal(data)">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="oxg-icon-btn danger" title="Delete"
                                                @click="deleteItem(data)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxg-cards">
                        <div class="oxg-empty" v-if="!loading && !productCategoryList.length">
                            <div class="oxg-empty-ico"><i class="ti ti-category-minus"></i></div>
                            <h6>No categories found</h6>
                        </div>
                        <div class="oxg-card" v-for="(data, index) in productCategoryList" :key="'c' + data.id" v-else>
                            <div class="oxg-card-top">
                                <div class="oxg-cat">
                                    <span class="oxg-mark" :style="{ '--c': avatarColor(data.category_name) }">
                                        @{{ initials(data.category_name) }}
                                    </span>
                                    <div>
                                        <div class="oxg-name">@{{ data.category_name }}</div>
                                        <span class="oxg-code">@{{ data.category_code }}</span>
                                    </div>
                                </div>
                                <span class="oxg-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="oxg-row-actions" style="margin-top:10px">
                                <button type="button" class="oxg-btn oxg-btn-light" @click="showEditCategoryModal(data)">
                                    <i class="ti ti-edit"></i>Edit
                                </button>
                                <button type="button" class="oxg-btn oxg-btn-light" @click="deleteItem(data)">
                                    <i class="ti ti-trash"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxg-foot" v-if="pagination.total">
                        <div class="oxg-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="getProductCategoryList(1)">
                                <option :value="10">10 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                                <option :value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxg-pager">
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

        <div class="modal fade oxm" id="add_category" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-category"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ id ? 'Update this category.' : 'Add a category for products.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxm-body">
                            <div class="oxm-sec">
                                <div class="oxm-field">
                                    <label>Category name <span class="req">*</span></label>
                                    <div class="oxm-input">
                                        <i class="ti ti-tag"></i>
                                        <input type="text" class="form-control" name="category_name" id="category_name"
                                            v-model="category_name" v-validate.initial="category_name"
                                            data-rules="required" placeholder="Category name">
                                    </div>
                                    <span v-if="formErrors['category_name']" class="oxm-err">@{{ formErrors['category_name'][0] || formErrors['category_name'] }}</span>
                                    <p class="oxm-err" v-if="errors.has('category_name')">@{{ errors.first('category_name') }}</p>
                                </div>
                                <div class="oxm-field">
                                    <label>Name in Arabic</label>
                                    <div class="oxm-input">
                                        <i class="ti ti-language"></i>
                                        <input type="text" class="form-control" name="ar_category_name"
                                            v-model="ar_category_name" placeholder="اسم التصنيف" dir="rtl"
                                            @input="ar_category_name = (ar_category_name || '').replace(/[^\u0600-\u06FF\s]/g, '')">
                                    </div>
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
                productCategoryList: [],
                id: '',
                category_name: '',
                ar_category_name: '',
                status: '1',
                status_filter: '',
                user_id: '',
                modelBtn: '',
                modelHeading: '',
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
            },
            mounted() {
                this.getLoggedUserInfo();
                this.getProductCategoryList();
                $('#add_category').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            },
            computed: {
                isActived: function() {
                    return this.pagination.current_page;
                },
                pageActiveCount: function() {
                    return (this.productCategoryList || []).filter(function(row) {
                        return row.status == 1;
                    }).length;
                },
                pageInactiveCount: function() {
                    return (this.productCategoryList || []).filter(function(row) {
                        return row.status != 1;
                    }).length;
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
                }
            },
            methods: {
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
                rowNumber: function(index) {
                    return (this.pagination.from || 1) + index;
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getProductCategoryList(1);
                    }, 350);
                },
                setStatus: function(value) {
                    if (this.status_filter === value) return;
                    this.status_filter = value;
                    this.getProductCategoryList(1);
                },
                resetFilters: function() {
                    this.search = '';
                    this.status_filter = '';
                    this.getProductCategoryList(1);
                },
                changePage: function(page) {
                    this.getProductCategoryList(page);
                },
                showEditCategoryModal: function(data) {
                    if (data && data.id > 0) {
                        this.category_name = data.category_name || '';
                        this.ar_category_name = data.ar_category_name || '';
                        this.status = data.status == 1 ? '1' : '0';
                        this.id = data.id;
                        this.formSubmitted = false;
                        this.formErrors = {};
                        this.modelHeading = 'Edit Category';
                        this.modelBtn = 'Update';
                        $('#add_category').modal('show');
                    } else {
                        this.resetForm();
                        this.modelHeading = 'Add Category';
                        this.modelBtn = 'Create';
                        $('#add_category').modal('show');
                    }
                },
                resetForm: function() {
                    this.category_name = '';
                    this.ar_category_name = '';
                    this.status = '1';
                    this.id = '';
                    this.formSubmitted = false;
                    this.formErrors = {};
                    if (this.errors && this.errors.clear) {
                        this.errors.clear();
                    }
                },
                validateBeforeSubmit: function() {
                    this.$validator.validateAll();
                    if (!this.errors.any()) {
                        this.createCategory();
                    }
                },
                createCategory: function() {
                    var formData = new FormData();
                    formData.append('category_name', this.category_name);
                    formData.append('ar_category_name', this.ar_category_name);
                    formData.append('status', this.status);
                    formData.append('id', this.id);
                    formData.append('user_id', this.user_id);
                    this.submit_button_flag = true;

                    var request;
                    if (this.id > 0) {
                        formData.append('_method', 'put');
                        request = axios.post('/api/category/update', formData);
                    } else {
                        request = axios.post('/api/category/store', formData);
                    }

                    request.then(response => {
                        this.showAPIResponse(response);
                    }).catch(error => {
                        this.submit_button_flag = false;
                        this.formErrors = (error.response && error.response.data && error.response.data.errors) || {};
                        var message = error.response && error.response.data && error.response.data.message;
                        if (message) {
                            Vue.$toast.error(message, 'Error Alert');
                        }
                    });
                },
                showAPIResponse: function(response) {
                    if (response.data.code == 0) {
                        Vue.$toast.success(response.data.message, 'Success Alert');
                        this.submit_button_flag = false;
                        this.formSubmitted = true;
                        this.formErrors = {};
                        this.getProductCategoryList(this.pagination.current_page || 1);
                        this.resetForm();
                        $('#add_category').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        this.submit_button_flag = false;
                    }
                },
                deleteItem: function(data) {
                    var name = data.category_name || 'this category';
                    Swal.fire({
                        title: 'Delete ' + name + '?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#c2185b',
                        cancelButtonColor: '#6b7f99',
                        confirmButtonText: 'Yes, delete it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete('/api/delete/category', {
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
                getProductCategoryList: function(page) {
                    if (typeof page !== 'number') {
                        page = 1;
                    }
                    this.loading = true;
                    axios.get('/api/category/list', {
                        params: {
                            page: page,
                            page_length: this.pagination.per_page,
                            search: this.search,
                            status: this.status_filter
                        }
                    }).then(response => {
                        var payload = response.data.data || {};
                        this.productCategoryList = payload.category || [];
                        if (payload.pagination) {
                            this.pagination = payload.pagination;
                        }
                        this.loading = false;
                    }).catch(() => {
                        this.loading = false;
                    });
                },
                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        var user = JSON.parse(userJson);
                        this.user_id = user.data.id;
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === 'superadmin') {
                            $('#user_type').text('Super Admin');
                        }
                        var userImage = user.data.user_image;
                        if (userImage) {
                            $('#user_image').attr('src', this.base_url + '/storage/' + userImage);
                            $('#user_image_header').attr('src', this.base_url + '/storage/' + userImage);
                        } else {
                            var defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                            $('#user_image').attr('src', defaultImg);
                            $('#user_image_header').attr('src', defaultImg);
                        }
                    }
                }
            }
        });
    </script>
@endsection
