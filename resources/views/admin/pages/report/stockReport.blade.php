@extends('admin.layout.base')
@section('main-content')
    <style>
        .oxsl {
            --oxsl-brand: #c2185b;
            --oxsl-brand-2: #ff4f8b;
            --oxsl-water: #1f8de8;
            --oxsl-ink: #14233a;
            --oxsl-muted: #7a8aa0;
            --oxsl-border: #e8eef5;
        }

        .oxsl-anim { animation: oxslUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxslUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxsl .page-header .oxsl-sub {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--oxsl-muted);
        }

        .oxsl-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: wrap;
        }

        .oxsl-btn {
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

        .oxsl-btn i { font-size: 16px; }
        .oxsl-btn:hover { transform: translateY(-1px); }

        .oxsl-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxsl-border);
        }

        .oxsl-btn-light:hover { color: var(--oxsl-brand); border-color: rgba(194, 24, 91, .3); }

        .oxsl-seg {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            border-radius: 12px;
            background: #eef2f7;
            border: 1px solid var(--oxsl-border);
        }

        .oxsl-seg button {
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

        .oxsl-seg button i { font-size: 15px; }
        .oxsl-seg button.active {
            color: #fff;
            background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2));
            box-shadow: 0 6px 14px -8px rgba(194, 24, 91, .8);
        }

        .oxsl-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxsl-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxsl-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxsl-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxsl-stat-ico {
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

        .oxsl-stat-txt { min-width: 0; }
        .oxsl-stat-txt span { display: block; font-size: 12px; font-weight: 600; color: var(--oxsl-muted); }
        .oxsl-stat-txt b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxsl-ink);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .oxsl-stat-txt small { display: block; font-size: 11.5px; color: var(--oxsl-muted); }

        .oxsl-panel {
            background: #fff;
            border: 1px solid var(--oxsl-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxsl-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxsl-border); }

        .oxsl-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxsl-toolbar-row + .oxsl-toolbar-row { margin-top: 10px; }

        .oxsl-search { position: relative; flex: 1 1 200px; min-width: 180px; }

        .oxsl-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxsl-search input,
        .oxsl-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxsl-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxsl-ink);
            outline: none;
        }

        .oxsl-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxsl-select { padding: 0 10px; min-width: 150px; max-width: 240px; }

        .oxsl-search input:focus,
        .oxsl-select:focus {
            background: #fff;
            border-color: var(--oxsl-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxsl-chips { display: flex; flex-wrap: wrap; gap: 6px; }

        .oxsl-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            border: 1px solid var(--oxsl-border);
            background: #fff;
            color: #4a5d78;
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
        }

        .oxsl-chip .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--c, #94a6bd); }
        .oxsl-chip:hover { border-color: color-mix(in srgb, var(--c, #c2185b) 45%, white); }
        .oxsl-chip.active {
            color: #fff;
            border-color: transparent;
            background: var(--c, var(--oxsl-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxsl-brand));
        }
        .oxsl-chip.active .dot { background: #fff; }

        .oxsl-range {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            margin: 0;
            padding: 0 10px;
            border-radius: 12px;
            border: 1.5px solid var(--oxsl-border);
            background: #f8fafd;
        }

        .oxsl-range span {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .4px;
            text-transform: uppercase;
            color: #8aa0ba;
        }

        .oxsl-range input {
            width: 128px;
            border: 0;
            background: transparent;
            font-size: 13px;
            color: var(--oxsl-ink);
            outline: none;
        }

        .oxsl-range:focus-within {
            background: #fff;
            border-color: var(--oxsl-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxsl-quick {
            display: inline-flex;
            gap: 3px;
            padding: 3px;
            margin-left: auto;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxsl-border);
        }

        .oxsl-quick button {
            height: 30px;
            padding: 0 11px;
            border: 0;
            border-radius: 9px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 700;
            color: #6b7d95;
        }

        .oxsl-quick button.active {
            background: #fff;
            color: var(--oxsl-brand);
            box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4);
        }

        .oxsl-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxsl-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxsl-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxsl-muted);
            border-bottom: 1px solid var(--oxsl-border);
            white-space: nowrap;
        }

        .oxsl-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxsl-border);
            vertical-align: middle;
        }

        .oxsl-table tbody tr:hover { background: #f9fbfe; }
        .oxsl-table tbody tr:last-child td { border-bottom: 0; }

        .oxsl-table tfoot td {
            padding: 10px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--oxsl-ink);
            background: #f8fafd;
            border-top: 1px solid var(--oxsl-border);
        }

        .oxsl-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxsl-when i { color: #8aa0ba; margin-right: 4px; }

        .oxsl-person { display: flex; align-items: center; gap: 10px; min-width: 160px; }

        .oxsl-mark {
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

        .oxsl-name { font-weight: 700; color: var(--oxsl-ink); line-height: 1.25; }
        .oxsl-meta { display: block; font-size: 12px; color: var(--oxsl-muted); }

        .oxsl-pill {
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

        .oxsl-pill::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxsl-in { font-weight: 800; color: #0f9d63; white-space: nowrap; }
        .oxsl-out { font-weight: 800; color: #e11d48; white-space: nowrap; }
        .oxsl-bal { font-weight: 800; color: var(--oxsl-ink); white-space: nowrap; }
        .oxsl-zero { font-weight: 600; color: #c5d0de; }

        .oxsl-cards { display: none; padding: 10px; gap: 10px; }
        .oxsl-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxsl-border); }
        .oxsl-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
        .oxsl-card-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 6px;
            margin-top: 10px;
        }
        .oxsl-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxsl-card-grid small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--oxsl-muted);
        }
        .oxsl-card-grid b { font-size: 13px; color: var(--oxsl-ink); }

        .oxsl-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxslShimmer 1.2s linear infinite;
        }

        @keyframes oxslShimmer { to { background-position: -200% 0; } }

        .oxsl-empty { text-align: center; padding: 40px 16px; color: var(--oxsl-muted); }
        .oxsl-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxsl-brand);
            background: #fff0f5;
        }
        .oxsl-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxsl-ink); margin-bottom: 2px; }

        .oxsl-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxsl-border);
        }

        .oxsl-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxsl-muted);
            flex-wrap: wrap;
        }

        .oxsl-foot-info b { color: var(--oxsl-ink); }
        .oxsl-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxsl-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxsl-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxsl-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxsl-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxsl-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2));
        }

        @media (max-width: 1199.98px) {
            .oxsl-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxsl-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxsl-stat { padding: 10px; gap: 8px; }
            .oxsl-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxsl-stat-txt b { font-size: 15px; }
            .oxsl-table-wrap { display: none; }
            .oxsl-cards { display: grid; }
            .oxsl-actions { margin-top: 10px; justify-content: stretch; flex-wrap: wrap; }
            .oxsl-actions .oxsl-btn { flex: 1; }
            .oxsl-seg { width: 100%; }
            .oxsl-seg button { flex: 1; justify-content: center; }
            .oxsl-select { max-width: none; flex: 1 1 140px; }
            .oxsl-range { flex: 1 1 140px; }
            .oxsl-range input { flex: 1; width: auto; }
            .oxsl-quick { margin-left: 0; }
            .oxsl-foot { justify-content: center; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxsl">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-6 p-0">
                            <h4 class="page-title">Godown Stock Transport Report</h4>
                            <p class="oxsl-sub">Inward, outward and remaining quantity for every godown movement.</p>
                        </div>
                        <div class="col-md-6 p-0">
                            <div class="oxsl-actions">
                                <div class="oxsl-seg">
                                    <button type="button" :class="{ active: filter_customer_type === 'company' }" @click="setCustomerType('company')">
                                        <i class="ti ti-building-store"></i>Company
                                    </button>
                                    <button type="button" :class="{ active: filter_customer_type === 'outside' }" @click="setCustomerType('outside')">
                                        <i class="ti ti-user-share"></i>Outside
                                    </button>
                                </div>
                                <button type="button" class="oxsl-btn oxsl-btn-light" @click="exportToPDF()">
                                    <i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF
                                </button>
                                <button type="button" class="oxsl-btn oxsl-btn-light" @click="exportToExcel()">
                                    <i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxsl-stats">
                    <div class="oxsl-stat oxsl-anim" style="--c:#0f9d63">
                        <span class="oxsl-stat-ico"><i class="ti ti-arrow-bar-to-down"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Total inward</span>
                            <b>@{{ qty(getTotalInward) }}</b>
                            <small>Units received</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#e11d48;animation-delay:60ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-arrow-bar-up"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Total outward</span>
                            <b>@{{ qty(getTotalOutward) }}</b>
                            <small>Units issued</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#1f8de8;animation-delay:120ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-scale"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Closing balance</span>
                            <b :style="{ color: Number(getClosingBalance) < 0 ? '#e11d48' : '' }">@{{ qty(getClosingBalance) }}</b>
                            <small>Inward minus outward</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#c2185b;animation-delay:180ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-arrows-transfer-down"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Movements</span>
                            <b>@{{ Number(pagination.total || 0).toLocaleString() }}</b>
                            <small>@{{ filter_customer_type === 'outside' ? 'Outside customers' : 'Company customers' }}</small>
                        </div>
                    </div>
                </div>

                <div class="oxsl-panel oxsl-anim" style="animation-delay:80ms">
                    <div class="oxsl-toolbar">
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput" placeholder="Product name, code or operation">
                            </div>
                            <select class="oxsl-select" v-model="filter_product_id" @change="getStockList(1)">
                                <option value="">Any product</option>
                                <option v-for="item in productList" :key="item.id" :value="item.id">
                                    @{{ item.product_name }} [@{{ item.product_code }}]
                                </option>
                            </select>
                            <select class="oxsl-select" v-model="filter_salesman_id" @change="getStockList(1)">
                                <option value="">Any salesman</option>
                                <option v-for="item in salesManList" :key="item.id" :value="item.id">@{{ item.name }}</option>
                            </select>
                        </div>
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-chips">
                                <button type="button" v-for="chip in movementModes" :key="chip.value || 'all'" class="oxsl-chip"
                                    :class="{ active: filter_stock_movement === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setMovement(chip.value)">
                                    <span class="dot"></span>@{{ chip.label }}
                                </button>
                            </div>
                            <label class="oxsl-range">
                                <span>From</span>
                                <input type="date" v-model="filter_start_date" :max="filter_end_date || null" @change="onDateEdited">
                            </label>
                            <label class="oxsl-range">
                                <span>To</span>
                                <input type="date" v-model="filter_end_date" :min="filter_start_date || null" @change="onDateEdited">
                            </label>
                            <div class="oxsl-quick">
                                <button type="button" :class="{ active: quickRange === 'today' }" @click="setQuickRange('today')">Today</button>
                                <button type="button" :class="{ active: quickRange === 'week' }" @click="setQuickRange('week')">7 days</button>
                                <button type="button" :class="{ active: quickRange === 'month' }" @click="setQuickRange('month')">This month</button>
                            </div>
                            <button type="button" class="oxsl-btn oxsl-btn-light" @click="resetFilter" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxsl-table-wrap">
                        <table class="oxsl-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Operation</th>
                                    <th>Product</th>
                                    <th class="text-end">Inward</th>
                                    <th class="text-end">Outward</th>
                                    <th class="text-end">Remaining</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxsl-skel" style="width:90px"></div></td>
                                        <td><div class="oxsl-skel" style="width:100px"></div></td>
                                        <td><div class="oxsl-skel" style="width:70%"></div></td>
                                        <td><div class="oxsl-skel ms-auto" style="width:40px"></div></td>
                                        <td><div class="oxsl-skel ms-auto" style="width:40px"></div></td>
                                        <td><div class="oxsl-skel ms-auto" style="width:48px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!stockList.length">
                                    <td colspan="6">
                                        <div class="oxsl-empty">
                                            <div class="oxsl-empty-ico"><i class="ti ti-package-off"></i></div>
                                            <h6>No movements found</h6>
                                            <p class="mb-0">Try another product, salesman, operation or date range.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="data in stockList" :key="data.id">
                                    <td>
                                        <span class="oxsl-when"><i class="ti ti-calendar"></i>@{{ formatDate(data.date || data.created_at) }}</span>
                                    </td>
                                    <td>
                                        <span class="oxsl-pill" :style="{ '--c': reasonColor(data.reason) }">@{{ reasonLabel(data.reason) }}</span>
                                    </td>
                                    <td>
                                        <div class="oxsl-person">
                                            <span class="oxsl-mark" :style="{ '--c': avatarColor(productName(data)) }">@{{ initials(productName(data)) }}</span>
                                            <div>
                                                <div class="oxsl-name">@{{ productName(data) }}</div>
                                                <span class="oxsl-meta" v-if="data.product && data.product.product_code">@{{ data.product.product_code }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <span :class="inQty(data) ? 'oxsl-in' : 'oxsl-zero'">@{{ inQty(data) ? qty(inQty(data)) : '—' }}</span>
                                    </td>
                                    <td class="text-end">
                                        <span :class="outQty(data) ? 'oxsl-out' : 'oxsl-zero'">@{{ outQty(data) ? qty(outQty(data)) : '—' }}</span>
                                    </td>
                                    <td class="text-end">
                                        <span class="oxsl-bal" :style="{ color: Number(data.remaining_qty) < 0 ? '#e11d48' : '' }">@{{ qty(data.remaining_qty) }}</span>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && stockList.length">
                                <tr>
                                    <td colspan="3" class="text-end">This page</td>
                                    <td class="text-end oxsl-in">@{{ qty(pageTotals.inward) }}</td>
                                    <td class="text-end oxsl-out">@{{ qty(pageTotals.outward) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxsl-cards" v-if="!loading">
                        <div class="oxsl-empty" v-if="!stockList.length">
                            <div class="oxsl-empty-ico"><i class="ti ti-package-off"></i></div>
                            <h6>No movements found</h6>
                        </div>
                        <div class="oxsl-card" v-else v-for="data in stockList" :key="'c' + data.id">
                            <div class="oxsl-card-top">
                                <div>
                                    <span class="oxsl-pill" :style="{ '--c': reasonColor(data.reason) }">@{{ reasonLabel(data.reason) }}</span>
                                    <div class="oxsl-name mt-1">@{{ productName(data) }}</div>
                                    <span class="oxsl-meta">@{{ formatDate(data.date || data.created_at) }}</span>
                                </div>
                                <span class="oxsl-bal">@{{ qty(data.remaining_qty) }}</span>
                            </div>
                            <div class="oxsl-card-grid">
                                <div><small>Inward</small><b class="oxsl-in">@{{ qty(inQty(data)) }}</b></div>
                                <div><small>Outward</small><b class="oxsl-out">@{{ qty(outQty(data)) }}</b></div>
                                <div><small>Left</small><b>@{{ qty(data.remaining_qty) }}</b></div>
                            </div>
                        </div>
                    </div>

                    <div class="oxsl-foot" v-if="pagination.total">
                        <div class="oxsl-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString() }}</b></span>
                            <select v-model="page_length" @change="getStockList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxsl-pager">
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
                stockList: [],
                productList: [],
                salesManList: [],
                filter_customer_type: 'company',
                totals: {
                    total_inward: 0,
                    total_outward: 0,
                    closing_balance: 0,
                },
                filter_start_date: '',
                filter_end_date: '',
                filter_product_id: '',
                filter_salesman_id: '',
                filter_stock_movement: '',
                search: '',
                searchTimer: null,
                quickRange: '',
                page_length: '25',
                movementModes: [
                    { value: '', label: 'All', color: '#64748b' },
                    { value: 'Purchase', label: 'Purchase', color: '#0f9d63' },
                    { value: 'opening_stock', label: 'Opening', color: '#1f8de8' },
                    { value: 'Sale', label: 'Sale', color: '#e11d48' },
                    { value: 'Sales Return', label: 'Return', color: '#0891b2' },
                    { value: 'closing stock', label: 'Closing', color: '#c2185b' },
                ],
                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,
                formErrors: {},
            },

            computed: {
                getTotalInward() {
                    return this.totals.total_inward || 0;
                },
                getTotalOutward() {
                    return this.totals.total_outward || 0;
                },
                getClosingBalance() {
                    return this.totals.closing_balance || 0;
                },
                isActived: function() {
                    return this.pagination.current_page;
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
                hasFilters: function() {
                    return !!(this.search || this.filter_product_id || this.filter_salesman_id ||
                        this.filter_stock_movement || this.filter_start_date || this.filter_end_date);
                },
                pageTotals: function() {
                    var inward = 0;
                    var outward = 0;
                    (this.stockList || []).forEach(function(item) {
                        var amount = Math.floor(Number(item.quantity) || 0);
                        if (item.movement_type === 'in') inward += amount;
                        if (item.movement_type === 'out') outward += amount;
                    });
                    return { inward: inward, outward: outward };
                }
            },

            methods: {
                qty: function(value) {
                    return Math.floor(Number(value) || 0).toLocaleString();
                },
                formatDate(dateString) {
                    if (!dateString) return '';
                    const date = new Date(dateString);
                    if (isNaN(date.getTime())) return dateString;
                    return date.toLocaleDateString('en-GB').replaceAll('/', '-');
                },
                productName: function(data) {
                    return (data.product && data.product.product_name) ? data.product.product_name : 'Unknown product';
                },
                initials: function(name) {
                    var parts = String(name || '').trim().split(/\s+/).slice(0, 2);
                    return parts.map(function(part) { return part.charAt(0); }).join('').toUpperCase() || '—';
                },
                avatarColor: function(name) {
                    var colors = ['#c2185b', '#1f8de8', '#0f9d63', '#7c3aed', '#ea580c', '#0891b2'];
                    var hash = 0;
                    String(name || '').split('').forEach(function(ch) { hash = (hash + ch.charCodeAt(0)) % colors.length; });
                    return colors[hash];
                },
                reasonLabel: function(reason) {
                    if (!reason) return 'Movement';
                    return String(reason).replace(/_/g, ' ').replace(/\b\w/g, function(ch) { return ch.toUpperCase(); });
                },
                reasonColor: function(reason) {
                    var key = String(reason || '').toLowerCase();
                    if (key.indexOf('purchase') !== -1 || key.indexOf('opening') !== -1) return '#0f9d63';
                    if (key.indexOf('return') !== -1) return '#0891b2';
                    if (key.indexOf('clos') !== -1) return '#c2185b';
                    if (key.indexOf('sale') !== -1 || key.indexOf('out') !== -1) return '#e11d48';
                    return '#1f8de8';
                },
                inQty: function(data) {
                    return data.movement_type === 'in' ? Math.floor(Number(data.quantity) || 0) : 0;
                },
                outQty: function(data) {
                    return data.movement_type === 'out' ? Math.floor(Number(data.quantity) || 0) : 0;
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getStockList(page);
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getStockList(1);
                    }, 400);
                },
                onDateEdited: function() {
                    this.quickRange = '';
                    this.getStockList(1);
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
                    this.getStockList(1);
                },
                setMovement: function(value) {
                    this.filter_stock_movement = value;
                    this.getStockList(1);
                },
                setCustomerType: function(type) {
                    if (this.filter_customer_type === type) return;
                    this.filter_customer_type = type;
                    this.getStockList(1);
                },
                getStockList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;

                    axios.post("{{ route('stock-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        search: this.search,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        product_id: this.filter_product_id,
                        salesman_id: this.filter_salesman_id,
                        stock_movement_mode: this.filter_stock_movement,
                        customer_type: this.filter_customer_type,
                    }).then(function(response) {
                        self.stockList = (response.data.data && response.data.data.data) ? response.data.data.data : [];
                        self.pagination = response.data.pagination || self.pagination;
                        if (response.data.totals) {
                            self.totals = {
                                total_inward: response.data.totals.total_inward || 0,
                                total_outward: response.data.totals.total_outward || 0,
                                closing_balance: response.data.totals.closing_balance || 0,
                            };
                        }
                    }).catch(function() {
                        self.stockList = [];
                    }).then(function() {
                        self.loading = false;
                    });
                },
                getProductList() {
                    axios.get('/api/product/list', {
                        params: { platform: 'api' }
                    }).then(response => {
                        app.productList = response.data.data.products;
                    }).catch(error => {
                        console.log(error);
                    });
                },
                getSupplierList() {
                    axios.get('/api/supplier/list', {
                        params: { platform: 'api' }
                    }).then(response => {
                        app.supplierList = response.data.data;
                    }).catch(error => {
                        console.log(error);
                    });
                },
                getUsersList() {
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: 'salesman'
                        }
                    }).then(response => {
                        app.salesManList = response.data.data;
                    });
                },
                showPurchaseListModal(data) {
                    if (data && data.id > 0) {
                        this.selectedPurchase = data;
                        $('#purchase_list').modal('show');
                    }
                },
                resetFilter: function() {
                    this.search = '';
                    this.filter_product_id = '';
                    this.filter_salesman_id = '';
                    this.filter_stock_movement = '';
                    this.filter_end_date = '';
                    this.filter_start_date = '';
                    this.quickRange = '';
                    this.getStockList(1);
                },
                exportToExcel() {
                    var url = "{{ route('stock-report-export-to-excel') }}?search=" + encodeURIComponent(this.search || '') +
                        "&product_id=" + (this.filter_product_id ?? '') +
                        "&start_date=" + (this.filter_start_date ?? '') +
                        "&end_date=" + (this.filter_end_date ?? '') +
                        "&stock_movement_mode=" + encodeURIComponent(this.filter_stock_movement ?? '') +
                        "&salesman_id=" + (this.filter_salesman_id ?? '') +
                        "&customer_type=" + (this.filter_customer_type ?? 'company');
                    window.open(url, '_self');
                },
                exportToPDF() {
                    var url = "{{ route('stock-report-export-to-pdf') }}?search=" + encodeURIComponent(this.search || '') +
                        "&product_id=" + (this.filter_product_id ?? '') +
                        "&start_date=" + (this.filter_start_date ?? '') +
                        "&end_date=" + (this.filter_end_date ?? '') +
                        "&stock_movement_mode=" + encodeURIComponent(this.filter_stock_movement ?? '') +
                        "&salesman_id=" + (this.filter_salesman_id ?? '') +
                        "&customer_type=" + (this.filter_customer_type ?? 'company');
                    window.open(url, '_self');
                },
                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.user_id = user.data.id;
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
            },

            mounted() {
                this.getStockList();
                this.getProductList();
                this.getUsersList();
                this.getLoggedUserInfo();
            }
        });
    </script>
@endsection
