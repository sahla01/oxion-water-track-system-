@extends('admin.layout.base')
@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }
        .oxsl {
            --oxsl-brand: #c2185b;
            --oxsl-brand-2: #ff4f8b;
            --oxsl-water: #1f8de8;
            --oxsl-ink: #14233a;
            --oxsl-muted: #7a8aa0;
            --oxsl-border: #e8eef5;
        }
        .oxsl-anim { animation: oxslUp .45s cubic-bezier(.2, .8, .2, 1) both; }
        @keyframes oxslUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        .oxsl .page-header .oxsl-sub { margin: 2px 0 0; font-size: 13px; color: var(--oxsl-muted); }
        .oxsl-actions { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
        .oxsl-seg {
            display: inline-flex; gap: 3px; padding: 3px; border-radius: 12px;
            background: #eef2f7; border: 1px solid var(--oxsl-border);
        }
        .oxsl-seg button {
            display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 12px;
            border: 0; border-radius: 9px; background: transparent; font-size: 12.5px; font-weight: 700; color: #6b7d95;
        }
        .oxsl-seg button.active {
            color: #fff; background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2));
            box-shadow: 0 6px 14px -8px rgba(194, 24, 91, .8);
        }
        .oxsl-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            height: 38px; padding: 0 14px; border-radius: 11px; border: 1px solid var(--oxsl-border);
            font-size: 13.5px; font-weight: 600; color: #34465f; background: #fff; cursor: pointer;
        }
        .oxsl-btn:hover { transform: translateY(-1px); color: var(--oxsl-brand); border-color: rgba(194, 24, 91, .3); }

        .oxsl-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px; }
        .oxsl-stat {
            position: relative; overflow: hidden; display: flex; align-items: center; gap: 12px;
            padding: 12px 14px; border-radius: 16px; background: #fff; border: 1px solid var(--oxsl-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }
        .oxsl-stat::after {
            content: ""; position: absolute; right: -36px; top: -42px; width: 100px; height: 100px; border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }
        .oxsl-stat-ico {
            width: 40px; height: 40px; flex: 0 0 auto; border-radius: 12px; display: inline-flex;
            align-items: center; justify-content: center; font-size: 19px; color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white));
        }
        .oxsl-stat-txt { min-width: 0; }
        .oxsl-stat-txt span { display: block; font-size: 12px; font-weight: 600; color: var(--oxsl-muted); }
        .oxsl-stat-txt b { display: block; font-size: 18px; font-weight: 800; color: var(--oxsl-ink); line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .oxsl-stat-txt small { display: block; font-size: 11.5px; color: var(--oxsl-muted); }

        .oxsl-modes {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; margin-bottom: 14px;
        }
        .oxsl-mode {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            padding: 8px 12px; border-radius: 12px; background: #fff; border: 1px solid var(--oxsl-border);
        }
        .oxsl-mode span { font-size: 12px; font-weight: 700; color: var(--oxsl-muted); }
        .oxsl-mode b { font-size: 14px; color: var(--c); white-space: nowrap; }

        .oxsl-panel { background: #fff; border: 1px solid var(--oxsl-border); border-radius: 18px; box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45); }
        .oxsl-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxsl-border); }
        .oxsl-toolbar-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .oxsl-search { position: relative; flex: 1 1 200px; min-width: 170px; }
        .oxsl-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 17px; color: #8aa0ba; pointer-events: none; }
        .oxsl-search input, .oxsl-select {
            height: 38px; border-radius: 12px; border: 1.5px solid var(--oxsl-border);
            background: #f8fafd; font-size: 13.5px; color: var(--oxsl-ink); outline: none;
        }
        .oxsl-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxsl-select { padding: 0 10px; min-width: 180px; max-width: 280px; }
        .oxsl-search input:focus, .oxsl-select:focus { background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }
        .oxsl-range { display: inline-flex; align-items: center; gap: 6px; height: 38px; margin: 0; padding: 0 10px; border-radius: 12px; border: 1.5px solid var(--oxsl-border); background: #f8fafd; }
        .oxsl-range span { font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #8aa0ba; }
        .oxsl-range input { width: 128px; border: 0; background: transparent; font-size: 13px; color: var(--oxsl-ink); outline: none; }
        .oxsl-range:focus-within { background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }
        .oxsl-quick { display: inline-flex; gap: 3px; padding: 3px; margin-left: auto; border-radius: 12px; background: #f3f6fa; border: 1px solid var(--oxsl-border); }
        .oxsl-quick button { height: 30px; padding: 0 11px; border: 0; border-radius: 9px; background: transparent; font-size: 12.5px; font-weight: 700; color: #6b7d95; }
        .oxsl-quick button.active { background: #fff; color: var(--oxsl-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }

        .oxsl-table-wrap { padding: 0 8px 8px; overflow-x: auto; }
        .oxsl-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; }
        .oxsl-table thead th { padding: 10px 8px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: var(--oxsl-muted); border-bottom: 1px solid var(--oxsl-border); white-space: nowrap; }
        .oxsl-table tbody td { padding: 8px; font-size: 12.5px; color: #34465f; border-bottom: 1px dashed var(--oxsl-border); vertical-align: middle; }
        .oxsl-table tbody tr:hover { background: #f9fbfe; }
        .oxsl-table tfoot td { padding: 10px 8px; font-size: 12px; font-weight: 800; color: var(--oxsl-ink); background: #f8fafd; border-top: 1px solid var(--oxsl-border); }
        .oxsl-no { font-weight: 800; color: #1f8de8; cursor: pointer; white-space: nowrap; background: none; border: 0; padding: 0; }
        .oxsl-no:hover { text-decoration: underline; }
        .oxsl-name { font-weight: 700; color: var(--oxsl-ink); white-space: nowrap; }
        .oxsl-amt { font-weight: 700; color: var(--oxsl-ink); white-space: nowrap; }
        .oxsl-zero { color: #c5d0de; font-weight: 600; }
        .oxsl-credit { font-weight: 800; color: #c2185b; white-space: nowrap; }
        .oxsl-pill { display: inline-flex; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; color: var(--c); background: color-mix(in srgb, var(--c) 12%, white); }

        .oxsl-cards { display: none; padding: 10px; gap: 10px; }
        .oxsl-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxsl-border); }
        .oxsl-card-top { display: flex; justify-content: space-between; gap: 8px; align-items: flex-start; }
        .oxsl-card-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px; margin-top: 10px; }
        .oxsl-card-grid div { padding: 6px 8px; border-radius: 10px; background: #f8fafd; }
        .oxsl-card-grid small { display: block; font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--oxsl-muted); }
        .oxsl-card-grid b { font-size: 12.5px; }

        .oxsl-skel { height: 12px; border-radius: 7px; background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%); background-size: 200% 100%; animation: oxslShimmer 1.2s linear infinite; }
        @keyframes oxslShimmer { to { background-position: -200% 0; } }
        .oxsl-empty { text-align: center; padding: 36px 16px; color: var(--oxsl-muted); }
        .oxsl-empty-ico { width: 64px; height: 64px; margin: 0 auto 10px; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 30px; color: var(--oxsl-brand); background: #fff0f5; }
        .oxsl-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxsl-ink); margin-bottom: 2px; }

        .oxsl-foot { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; padding: 10px 14px 12px; border-top: 1px solid var(--oxsl-border); }
        .oxsl-foot-info { display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: var(--oxsl-muted); flex-wrap: wrap; }
        .oxsl-foot-info b { color: var(--oxsl-ink); }
        .oxsl-foot-info select { height: 32px; border-radius: 9px; border: 1px solid var(--oxsl-border); padding: 0 8px; font-size: 12.5px; background: #fff; }
        .oxsl-pager { display: flex; align-items: center; gap: 5px; margin: 0; padding: 0; list-style: none; flex-wrap: wrap; }
        .oxsl-pager a { min-width: 32px; height: 32px; padding: 0 8px; border-radius: 9px; border: 1px solid var(--oxsl-border); background: #fff; color: #4a5d78; font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
        .oxsl-pager li.active a { color: #fff; border-color: transparent; background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2)); }

        .oxslm .modal-dialog { max-width: 680px; }
        .oxslm .modal-content { border: 0; border-radius: 20px; overflow: hidden; box-shadow: 0 28px 60px -20px rgba(20, 35, 58, .4); }
        .oxslm-head { display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-bottom: 1px solid #e8eef5; }
        .oxslm-head-ico { width: 40px; height: 40px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 19px; color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxslm-head h5 { margin: 0; font-size: 16px; font-weight: 800; color: #14233a; }
        .oxslm-head p { margin: 0; font-size: 12px; color: #7a8aa0; }
        .oxslm-close { margin-left: auto; width: 32px; height: 32px; border: 0; border-radius: 9px; background: #f3f6fa; color: #4a5d78; }
        .oxslm-body { padding: 16px 18px; background: #f8fafd; }
        .oxslm-meta-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-bottom: 12px; }
        .oxslm-cell { padding: 10px 12px; border-radius: 12px; background: #fff; border: 1px solid #e8eef5; }
        .oxslm-cell small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: #7a8aa0; margin-bottom: 2px; }
        .oxslm-cell b { font-size: 14px; font-weight: 800; color: #14233a; }
        .oxslm-pay-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        .oxslm-foot { display: flex; align-items: center; gap: 8px; padding: 12px 18px; border-top: 1px solid #e8eef5; background: #fff; }
        .oxslm-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 36px; padding: 0 14px; border-radius: 10px; border: 1px solid #e8eef5; background: #fff; color: #34465f; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .oxslm-btn:hover { color: #c2185b; border-color: rgba(194, 24, 91, .35); }
        @media (max-width: 767.98px) { .oxslm-pay-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

        @media (max-width: 1199.98px) {
            .oxsl-stats, .oxsl-modes { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 767.98px) {
            .oxsl-stats, .oxsl-modes { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxsl-stat { padding: 10px; gap: 8px; }
            .oxsl-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxsl-stat-txt b { font-size: 15px; }
            .oxsl-table-wrap { display: none; }
            .oxsl-cards { display: grid; }
            .oxsl-actions { margin-top: 10px; }
            .oxsl-seg { width: 100%; }
            .oxsl-seg button { flex: 1; justify-content: center; }
            .oxsl-select { max-width: none; flex: 1 1 160px; }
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
                            <h4 class="page-title">Daily Sales Report</h4>
                            <p class="oxsl-sub">Payments collected by order, split by cash, bank, POS and credit.</p>
                        </div>
                        <div class="col-md-6 p-0">
                            <div class="oxsl-actions">
                                <div class="oxsl-seg">
                                    <button type="button" :class="{ active: filter_employee_type === 'in' }" @click="setEmployeeType('in')">
                                        <i class="ti ti-building-store"></i>Company
                                    </button>
                                    <button type="button" :class="{ active: filter_employee_type === 'out' }" @click="setEmployeeType('out')">
                                        <i class="ti ti-user-share"></i>Outside
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxsl-stats">
                    <div class="oxsl-stat oxsl-anim" style="--c:#ea580c">
                        <span class="oxsl-stat-ico"><i class="ti ti-chart-bar"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Total sales</span>
                            <b>@{{ money(totals.grand_total_sales) }}</b>
                            <small>Paid plus credit</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-cash"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Cash</span>
                            <b>@{{ money(totals.cash) }}</b>
                            <small>Collected in cash</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#c2185b;animation-delay:120ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-clock-dollar"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Credit</span>
                            <b>@{{ money(totals.credit) }}</b>
                            <small>Still unpaid</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#1f8de8;animation-delay:180ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-receipt"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Orders</span>
                            <b>@{{ Number(pagination.total || 0).toLocaleString('en-IN') }}</b>
                            <small>@{{ filter_employee_type === 'out' ? 'Outside' : 'Company' }}</small>
                        </div>
                    </div>
                </div>

                <div class="oxsl-modes oxsl-anim" style="animation-delay:80ms">
                    <div class="oxsl-mode" style="--c:#7c3aed"><span>Alrajhi bank</span><b>@{{ money(totals.bank_transfer_alrajhi) }}</b></div>
                    <div class="oxsl-mode" style="--c:#0891b2"><span>SAB bank</span><b>@{{ money(totals.bank_transfer_sab) }}</b></div>
                    <div class="oxsl-mode" style="--c:#0ea5e9"><span>Alrajhi POS</span><b>@{{ money(totals.pos_alrajhis) }}</b></div>
                    <div class="oxsl-mode" style="--c:#0f9d63"><span>SAB POS</span><b>@{{ money(totals.pos_sab) }}</b></div>
                </div>

                <div class="oxsl-panel oxsl-anim" style="animation-delay:100ms">
                    <div class="oxsl-toolbar">
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput" placeholder="Order no, order by or delivery by">
                            </div>
                            <select class="oxsl-select" v-model="filter_employee_id" @change="getDailySalesReport(1)">
                                <option value="">Any employee</option>
                                <option v-for="item in employeeList" :key="item.id" :value="item.id">
                                    @{{ item.name }} (@{{ roleLabel(item.user_type) }})
                                </option>
                            </select>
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
                            <button type="button" class="oxsl-btn" @click="resetFilter" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxsl-table-wrap">
                        <table class="oxsl-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Order by</th>
                                    <th>Delivery by</th>
                                    <th>Status</th>
                                    <th class="text-end">Cash</th>
                                    <th class="text-end">Alrajhi</th>
                                    <th class="text-end">SAB</th>
                                    <th class="text-end">POS Alrajhi</th>
                                    <th class="text-end">POS SAB</th>
                                    <th class="text-end">Credit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td colspan="10"><div class="oxsl-skel" style="width:100%"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!orders.length">
                                    <td colspan="10">
                                        <div class="oxsl-empty">
                                            <div class="oxsl-empty-ico"><i class="ti ti-receipt-off"></i></div>
                                            <h6>No sales found</h6>
                                            <p class="mb-0">Try another employee or date range.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="order in orders" :key="order.order_id">
                                    <td><button type="button" class="oxsl-no" @click="showOrderListModal(order)">@{{ order.order_no }}</button></td>
                                    <td><span class="oxsl-name">@{{ order.order_by || '—' }}</span></td>
                                    <td>@{{ order.delivered_by || '—' }}</td>
                                    <td><span class="oxsl-pill" :style="{ '--c': statusColor(order.order_status) }">@{{ order.order_status }}</span></td>
                                    <td class="text-end"><span :class="amountClass(order.cash)">@{{ amountText(order.cash) }}</span></td>
                                    <td class="text-end"><span :class="amountClass(order.bank_transfer_alrajhi)">@{{ amountText(order.bank_transfer_alrajhi) }}</span></td>
                                    <td class="text-end"><span :class="amountClass(order.bank_transfer_sab)">@{{ amountText(order.bank_transfer_sab) }}</span></td>
                                    <td class="text-end"><span :class="amountClass(order.pos_alrajhis)">@{{ amountText(order.pos_alrajhis) }}</span></td>
                                    <td class="text-end"><span :class="amountClass(order.pos_sab)">@{{ amountText(order.pos_sab) }}</span></td>
                                    <td class="text-end"><span :class="Number(order.credit) ? 'oxsl-credit' : 'oxsl-zero'">@{{ amountText(order.credit) }}</span></td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && orders.length">
                                <tr>
                                    <td colspan="4" class="text-end">This page</td>
                                    <td class="text-end">@{{ money(pageTotals.cash) }}</td>
                                    <td class="text-end">@{{ money(pageTotals.bank_transfer_alrajhi) }}</td>
                                    <td class="text-end">@{{ money(pageTotals.bank_transfer_sab) }}</td>
                                    <td class="text-end">@{{ money(pageTotals.pos_alrajhis) }}</td>
                                    <td class="text-end">@{{ money(pageTotals.pos_sab) }}</td>
                                    <td class="text-end oxsl-credit">@{{ money(pageTotals.credit) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxsl-cards" v-if="!loading">
                        <div class="oxsl-empty" v-if="!orders.length">
                            <div class="oxsl-empty-ico"><i class="ti ti-receipt-off"></i></div>
                            <h6>No sales found</h6>
                        </div>
                        <div class="oxsl-card" v-else v-for="order in orders" :key="'c' + order.order_id">
                            <div class="oxsl-card-top">
                                <div>
                                    <button type="button" class="oxsl-no" @click="showOrderListModal(order)">@{{ order.order_no }}</button>
                                    <div class="oxsl-name mt-1">@{{ order.order_by || '—' }}</div>
                                    <span class="oxsl-meta" style="font-size:12px;color:#7a8aa0">Delivered by @{{ order.delivered_by || '—' }}</span>
                                </div>
                                <span class="oxsl-pill" :style="{ '--c': statusColor(order.order_status) }">@{{ order.order_status }}</span>
                            </div>
                            <div class="oxsl-card-grid">
                                <div><small>Cash</small><b>@{{ money(order.cash) }}</b></div>
                                <div><small>Alrajhi</small><b>@{{ money(order.bank_transfer_alrajhi) }}</b></div>
                                <div><small>SAB</small><b>@{{ money(order.bank_transfer_sab) }}</b></div>
                                <div><small>POS A</small><b>@{{ money(order.pos_alrajhis) }}</b></div>
                                <div><small>POS S</small><b>@{{ money(order.pos_sab) }}</b></div>
                                <div><small>Credit</small><b class="oxsl-credit">@{{ money(order.credit) }}</b></div>
                            </div>
                        </div>
                    </div>

                    <div class="oxsl-foot" v-if="pagination.total">
                        <div class="oxsl-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString('en-IN') }}</b></span>
                            <select v-model="page_length" @change="getDailySalesReport(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxsl-pager">
                            <li v-if="pagination.current_page > 1"><a href="#" @click.prevent="changePage(pagination.current_page - 1)">«</a></li>
                            <li v-for="page in pagesNumber" :key="page" :class="{ active: page === pagination.current_page }">
                                <a href="#" @click.prevent="changePage(page)">@{{ page }}</a>
                            </li>
                            <li v-if="pagination.current_page < pagination.last_page"><a href="#" @click.prevent="changePage(pagination.current_page + 1)">»</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade oxslm" id="order_list" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" v-if="selectedOrder">
                    <div class="oxslm-head">
                        <span class="oxslm-head-ico"><i class="ti ti-receipt"></i></span>
                        <div>
                            <h5>Order · @{{ selectedOrder.order_no }}</h5>
                            <p>Daily sales details</p>
                        </div>
                        <button type="button" class="oxslm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxslm-body">
                        <div class="oxslm-meta-grid">
                            <div class="oxslm-cell">
                                <small>Order</small>
                                <b>@{{ selectedOrder.order_no || '—' }}</b>
                            </div>
                            <div class="oxslm-cell">
                                <small>Status</small>
                                <span class="oxsl-pill" :style="{ '--c': statusColor(selectedOrder.order_status) }">@{{ selectedOrder.order_status || '—' }}</span>
                            </div>
                            <div class="oxslm-cell">
                                <small>Order by</small>
                                <b>@{{ selectedOrder.order_by || '—' }}</b>
                            </div>
                            <div class="oxslm-cell">
                                <small>Delivery by</small>
                                <b>@{{ selectedOrder.delivered_by || '—' }}</b>
                            </div>
                        </div>

                        <div class="oxslm-pay-grid">
                            <div class="oxslm-cell">
                                <small>Cash</small>
                                <b>@{{ money(selectedOrder.cash) }}</b>
                            </div>
                            <div class="oxslm-cell">
                                <small>Alrajhi</small>
                                <b>@{{ money(selectedOrder.bank_transfer_alrajhi) }}</b>
                            </div>
                            <div class="oxslm-cell">
                                <small>SAB</small>
                                <b>@{{ money(selectedOrder.bank_transfer_sab) }}</b>
                            </div>
                            <div class="oxslm-cell">
                                <small>POS Alrajhi</small>
                                <b>@{{ money(selectedOrder.pos_alrajhis) }}</b>
                            </div>
                            <div class="oxslm-cell">
                                <small>POS SAB</small>
                                <b>@{{ money(selectedOrder.pos_sab) }}</b>
                            </div>
                            <div class="oxslm-cell">
                                <small>Credit</small>
                                <b class="oxsl-credit">@{{ money(selectedOrder.credit) }}</b>
                            </div>
                        </div>
                    </div>
                    <div class="oxslm-foot">
                        <a v-if="selectedOrder.order_id" class="oxslm-btn me-auto" :href="base_url + '/admin/order-info/' + selectedOrder.order_id" target="_blank">
                            <i class="ti ti-external-link"></i>Open order
                        </a>
                        <button type="button" class="oxslm-btn ms-auto" data-bs-dismiss="modal">Close</button>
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
                orders: [],
                employeeList: [],
                grandTotals: null,
                filter_start_date: '',
                filter_end_date: '',
                filter_employee_id: '',
                filter_employee_type: 'in',
                search: '',
                searchTimer: null,
                quickRange: 'today',
                selectedOrder: null,
                page_length: '25',
                pagination: { total: 0, per_page: 25, from: 1, to: 0, current_page: 1, last_page: 1 },
                offset: 4,
            },
            computed: {
                totals: function() {
                    return this.grandTotals || {
                        grand_total_sales: 0, cash: 0, credit: 0,
                        bank_transfer_alrajhi: 0, bank_transfer_sab: 0, pos_alrajhis: 0, pos_sab: 0
                    };
                },
                pageTotals: function() {
                    var keys = ['cash', 'bank_transfer_alrajhi', 'bank_transfer_sab', 'pos_alrajhis', 'pos_sab', 'credit'];
                    var totals = {};
                    keys.forEach(function(key) { totals[key] = 0; });
                    (this.orders || []).forEach(function(order) {
                        keys.forEach(function(key) { totals[key] += Number(order[key]) || 0; });
                    });
                    return totals;
                },
                hasFilters: function() {
                    return !!(this.search || this.filter_employee_id || this.quickRange !== 'today' ||
                        this.filter_employee_type !== 'in');
                },
                pagesNumber: function() {
                    if (!this.pagination.to) return [];
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) from = 1;
                    var to = from + (this.offset * 2);
                    if (to >= this.pagination.last_page) to = this.pagination.last_page;
                    var pages = [];
                    while (from <= to) { pages.push(from); from++; }
                    return pages;
                }
            },
            methods: {
                money: function(amount) {
                    return new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(amount) || 0);
                },
                amountText: function(amount) {
                    return Number(amount) ? this.money(amount) : '—';
                },
                amountClass: function(amount) {
                    return Number(amount) ? 'oxsl-amt' : 'oxsl-zero';
                },
                statusColor: function(status) {
                    var key = String(status || '').toLowerCase();
                    if (key === 'delivered') return '#0f9d63';
                    if (key === 'requested') return '#d97706';
                    if (key === 'rejected') return '#e11d48';
                    return '#64748b';
                },
                roleLabel: function(userType) {
                    var types = { salesman: 'Salesman', sales_executive: 'Sales Executive', superadmin: 'Super Admin', outside_salesman: 'Outside' };
                    return types[userType] || userType;
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getDailySalesReport(page);
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() { self.getDailySalesReport(1); }, 400);
                },
                onDateEdited: function() {
                    this.quickRange = '';
                    this.getDailySalesReport(1);
                },
                setQuickRange: function(range) {
                    var today = new Date();
                    this.quickRange = range;
                    var start = today;
                    if (range === 'week') start = new Date(today.getFullYear(), today.getMonth(), today.getDate() - 6);
                    if (range === 'month') start = new Date(today.getFullYear(), today.getMonth(), 1);
                    this.filter_start_date = ymdLocal(start);
                    this.filter_end_date = ymdLocal(today);
                    this.getDailySalesReport(1);
                },
                setEmployeeType: function(type) {
                    if (this.filter_employee_type === type) return;
                    this.filter_employee_type = type;
                    this.filter_employee_id = '';
                    this.getUsersList();
                    this.getDailySalesReport(1);
                },
                getDailySalesReport: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('daily-sales-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        search: this.search,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        employee_type: this.filter_employee_type,
                        employee_id: this.filter_employee_id,
                    }).then(function(response) {
                        if (response.data.code == 0) {
                            var payload = response.data.data || {};
                            self.orders = payload.orders || [];
                            self.grandTotals = payload.grand_totals || null;
                            self.pagination = payload.pagination || self.pagination;
                        } else if (window.Vue && Vue.$toast) {
                            Vue.$toast.error(response.data.message, 'Error Alert');
                        }
                    }).catch(function() {
                        if (window.Vue && Vue.$toast) Vue.$toast.error('Failed to load daily sales report', 'Error Alert');
                        self.orders = [];
                    }).then(function() { self.loading = false; });
                },
                getUsersList: function() {
                    var userTypes = this.filter_employee_type === 'in'
                        ? ['salesman', 'sales_executive', 'superadmin']
                        : ['outside_salesman'];
                    axios.get('/api/get-users', {
                        params: { platform: 'api', user_type: userTypes, customer_type: this.filter_employee_type || 'in' }
                    }).then(function(response) {
                        app.employeeList = response.data.data || [];
                    });
                },
                showOrderListModal: function(order) {
                    if (!order || !order.order_id) {
                        if (window.Vue && Vue.$toast) Vue.$toast.error('Order information not available', 'Error Alert');
                        return;
                    }
                    this.selectedOrder = order;
                    $('#order_list').modal('show');
                },
                resetFilter: function() {
                    var today = ymdLocal(new Date());
                    this.search = '';
                    this.filter_employee_type = 'in';
                    this.filter_employee_id = '';
                    this.filter_start_date = today;
                    this.filter_end_date = today;
                    this.quickRange = 'today';
                    this.getUsersList();
                    this.getDailySalesReport(1);
                },
                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin') $('#user_type').text('Super Admin');
                    var src = user.data.user_image
                        ? this.base_url + '/storage/' + user.data.user_image
                        : 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                },
            },
            mounted: function() {
                var today = ymdLocal(new Date());
                this.filter_start_date = today;
                this.filter_end_date = today;
                this.getUsersList();
                this.getLoggedUserInfo();
                this.getDailySalesReport();
            }
        });
    </script>
@endsection
