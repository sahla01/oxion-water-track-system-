@extends('admin.layout.base')
@section('main-content')
    <style>
        .oxsl {
            --oxsl-brand: #c2185b;
            --oxsl-brand-2: #ff4f8b;
            --oxsl-ink: #14233a;
            --oxsl-muted: #7a8aa0;
            --oxsl-border: #e8eef5;
        }
        .oxsl-anim { animation: oxslUp .45s cubic-bezier(.2, .8, .2, 1) both; }
        @keyframes oxslUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        .oxsl .page-header .oxsl-sub { margin: 2px 0 0; font-size: 13px; color: var(--oxsl-muted); }
        .oxsl-actions { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
        .oxsl-seg { display: inline-flex; gap: 3px; padding: 3px; border-radius: 12px; background: #eef2f7; border: 1px solid var(--oxsl-border); }
        .oxsl-seg button { display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 12px; border: 0; border-radius: 9px; background: transparent; font-size: 12.5px; font-weight: 700; color: #6b7d95; }
        .oxsl-seg button.active { color: #fff; background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2)); box-shadow: 0 6px 14px -8px rgba(194, 24, 91, .8); }
        .oxsl-btn { display: inline-flex; align-items: center; justify-content: center; gap: 7px; height: 38px; padding: 0 14px; border-radius: 11px; border: 1px solid var(--oxsl-border); font-size: 13.5px; font-weight: 600; color: #34465f; background: #fff; cursor: pointer; }
        .oxsl-btn i { font-size: 16px; }
        .oxsl-btn:hover { transform: translateY(-1px); color: var(--oxsl-brand); border-color: rgba(194, 24, 91, .3); }

        .oxsl-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
        .oxsl-stat { position: relative; overflow: hidden; display: flex; align-items: center; gap: 12px; padding: 12px 14px; border-radius: 16px; background: #fff; border: 1px solid var(--oxsl-border); box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5); }
        .oxsl-stat::after { content: ""; position: absolute; right: -36px; top: -42px; width: 100px; height: 100px; border-radius: 50%; background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%); }
        .oxsl-stat-ico { width: 40px; height: 40px; flex: 0 0 auto; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 19px; color: #fff; background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white)); }
        .oxsl-stat-txt { min-width: 0; }
        .oxsl-stat-txt span { display: block; font-size: 12px; font-weight: 600; color: var(--oxsl-muted); }
        .oxsl-stat-txt b { display: block; font-size: 18px; font-weight: 800; color: var(--oxsl-ink); line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .oxsl-stat-txt small { display: block; font-size: 11.5px; color: var(--oxsl-muted); }

        .oxsl-panel { background: #fff; border: 1px solid var(--oxsl-border); border-radius: 18px; box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45); }
        .oxsl-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxsl-border); }
        .oxsl-toolbar-row { display: flex; align-items: flex-end; flex-wrap: wrap; gap: 8px; }
        .oxsl-toolbar-row + .oxsl-toolbar-row { margin-top: 10px; }
        .oxsl-field { display: flex; flex-direction: column; gap: 4px; }
        .oxsl-label { margin: 0; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: var(--oxsl-muted); line-height: 1.1; }
        .oxsl-search { position: relative; flex: 1 1 180px; min-width: 160px; }
        .oxsl-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 17px; color: #8aa0ba; pointer-events: none; }
        .oxsl-search input, .oxsl-select { height: 38px; border-radius: 12px; border: 1.5px solid var(--oxsl-border); background: #f8fafd; font-size: 13.5px; color: var(--oxsl-ink); outline: none; }
        .oxsl-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxsl-select { padding: 0 10px; min-width: 160px; max-width: 240px; }
        .oxsl-search input:focus, .oxsl-select:focus { background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }
        .oxsl-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .oxsl-chip { display: inline-flex; align-items: center; height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--oxsl-border); background: #fff; color: #4a5d78; font-size: 12.5px; font-weight: 700; cursor: pointer; }
        .oxsl-chip.active { color: #fff; border-color: transparent; background: var(--c, var(--oxsl-brand)); box-shadow: 0 8px 16px -10px var(--c, var(--oxsl-brand)); }
        .oxsl-range { display: inline-flex; align-items: center; gap: 6px; height: 38px; margin: 0; padding: 0 10px; border-radius: 12px; border: 1.5px solid var(--oxsl-border); background: #f8fafd; }
        .oxsl-range span { font-size: 11px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; color: #8aa0ba; }
        .oxsl-range input { width: 128px; border: 0; background: transparent; font-size: 13px; color: var(--oxsl-ink); outline: none; }
        .oxsl-range:focus-within { background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }
        .oxsl-quick { display: inline-flex; gap: 3px; padding: 3px; margin-left: auto; border-radius: 12px; background: #f3f6fa; border: 1px solid var(--oxsl-border); }
        .oxsl-quick button { height: 30px; padding: 0 11px; border: 0; border-radius: 9px; background: transparent; font-size: 12.5px; font-weight: 700; color: #6b7d95; }
        .oxsl-quick button.active { background: #fff; color: var(--oxsl-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .4); }

        .oxsl-table-wrap { padding: 0 8px; overflow-x: auto; }
        .oxsl-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; }
        .oxsl-table thead th { padding: 10px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; color: var(--oxsl-muted); border-bottom: 1px solid var(--oxsl-border); white-space: nowrap; }
        .oxsl-table tbody td { padding: 8px 10px; font-size: 13px; color: #34465f; border-bottom: 1px dashed var(--oxsl-border); vertical-align: middle; }
        .oxsl-table tbody tr:hover { background: #f9fbfe; }
        .oxsl-table tfoot td { padding: 10px; font-size: 12.5px; font-weight: 800; color: var(--oxsl-ink); background: #f8fafd; border-top: 1px solid var(--oxsl-border); }
        .oxsl-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxsl-when i { color: #8aa0ba; margin-right: 4px; }
        .oxsl-no { display: inline-block; padding: 3px 8px; border-radius: 8px; background: #eef6ff; color: #1f8de8; font-size: 12px; font-weight: 800; white-space: nowrap; text-decoration: none; }
        .oxsl-no-link:hover { background: #dbeafe; color: #1d4ed8; }
        .oxslm .modal-dialog { max-width: 760px; }
        .oxslm .modal-content { border: 0; border-radius: 20px; overflow: hidden; box-shadow: 0 28px 60px -20px rgba(20, 35, 58, .4); }
        .oxslm-head { display: flex; align-items: center; gap: 12px; padding: 14px 18px; border-bottom: 1px solid var(--oxsl-border); }
        .oxslm-head-ico { width: 40px; height: 40px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; font-size: 19px; color: #fff; background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2)); }
        .oxslm-head h5 { margin: 0; font-size: 16px; font-weight: 800; color: var(--oxsl-ink); }
        .oxslm-head p { margin: 0; font-size: 12px; color: var(--oxsl-muted); }
        .oxslm-close { margin-left: auto; width: 32px; height: 32px; border: 0; border-radius: 9px; background: #f3f6fa; color: #4a5d78; }
        .oxslm-body { padding: 16px 18px; background: #f8fafd; max-height: 75vh; overflow-y: auto; }
        .oxslm-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; margin-bottom: 12px; }
        .oxslm-kpis > div { padding: 10px 12px; border-radius: 12px; background: #fff; border: 1px solid var(--oxsl-border); }
        .oxslm-kpis small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxsl-muted); }
        .oxslm-kpis b { font-size: 15px; font-weight: 800; color: var(--c, var(--oxsl-ink)); }
        .oxslm-sec { background: #fff; border: 1px solid var(--oxsl-border); border-radius: 14px; overflow: hidden; margin-bottom: 12px; }
        .oxslm-sec:last-child { margin-bottom: 0; }
        .oxslm-sec-title { padding: 10px 14px; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .4px; color: var(--oxsl-muted); border-bottom: 1px solid var(--oxsl-border); background: #fcfdff; }
        .oxslm-foot { display: flex; align-items: center; gap: 8px; padding: 12px 18px; border-top: 1px solid var(--oxsl-border); background: #fff; }
        .oxslm-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 36px; padding: 0 14px; border-radius: 10px; border: 1px solid var(--oxsl-border); background: #fff; color: #34465f; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .oxslm-btn:hover { color: var(--oxsl-brand); border-color: rgba(194, 24, 91, .35); }
        @media (max-width: 767.98px) { .oxslm-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .oxsl-person { display: flex; align-items: center; gap: 10px; min-width: 160px; }
        .oxsl-mark { width: 34px; height: 34px; flex: 0 0 auto; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #fff; background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white)); }
        .oxsl-name { font-weight: 700; color: var(--oxsl-ink); line-height: 1.25; }
        .oxsl-meta { display: block; font-size: 12px; color: var(--oxsl-muted); }
        .oxsl-amount { font-weight: 800; color: #0f9d63; white-space: nowrap; }
        .oxsl-pill { display: inline-flex; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; color: var(--c); background: color-mix(in srgb, var(--c) 12%, white); }
        .oxsl-note { max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; color: #4a5d78; }

        .oxsl-cards { display: none; padding: 10px; gap: 10px; }
        .oxsl-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxsl-border); }
        .oxsl-card-top { display: flex; justify-content: space-between; gap: 8px; align-items: flex-start; }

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

        @media (max-width: 1199.98px) { .oxsl-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 767.98px) {
            .oxsl-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
            .oxsl-stat { padding: 10px; gap: 8px; }
            .oxsl-stat-ico { width: 34px; height: 34px; font-size: 16px; }
            .oxsl-stat-txt b { font-size: 15px; }
            .oxsl-table-wrap { display: none; }
            .oxsl-cards { display: grid; }
            .oxsl-actions { margin-top: 10px; }
            .oxsl-actions .oxsl-btn { flex: 1; }
            .oxsl-seg { width: 100%; }
            .oxsl-seg button { flex: 1; justify-content: center; }
            .oxsl-select { max-width: none; flex: 1 1 140px; }
            .oxsl-field { flex: 1 1 140px; }
            .oxsl-field .oxsl-select { width: 100%; }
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
                            <h4 class="page-title">Customer Payment Report</h4>
                            <p class="oxsl-sub">Payments collected from customers, by mode and employee.</p>
                        </div>
                        <div class="col-md-6 p-0">
                            <div class="oxsl-actions">
                                <div class="oxsl-seg">
                                    <button type="button" :class="{ active: filter_customer_type === 'in' }" @click="setCustomerType('in')">
                                        <i class="ti ti-building-store"></i>Company
                                    </button>
                                    <button type="button" :class="{ active: filter_customer_type === 'out' }" @click="setCustomerType('out')">
                                        <i class="ti ti-user-share"></i>Outside
                                    </button>
                                </div>
                                <button type="button" class="oxsl-btn" @click="exportToPDF()"><i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF</button>
                                <button type="button" class="oxsl-btn" @click="exportToExcel()"><i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxsl-stats">
                    <div class="oxsl-stat oxsl-anim" style="--c:#0f9d63">
                        <span class="oxsl-stat-ico"><i class="ti ti-cash"></i></span>
                        <div class="oxsl-stat-txt"><span>Total paid</span><b>@{{ money(totalPaidAmount) }}</b><small>All matching payments</small></div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#c2185b;animation-delay:60ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-list-details"></i></span>
                        <div class="oxsl-stat-txt"><span>Payments</span><b>@{{ Number(pagination.total || 0).toLocaleString('en-IN') }}</b><small>@{{ filter_customer_type === 'out' ? 'Outside customers' : 'Company customers' }}</small></div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#1f8de8;animation-delay:120ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-calculator"></i></span>
                        <div class="oxsl-stat-txt"><span>Average</span><b>@{{ money(averagePaid) }}</b><small>Per payment</small></div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#7c3aed;animation-delay:180ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-file-invoice"></i></span>
                        <div class="oxsl-stat-txt"><span>This page</span><b>@{{ money(pagePaid) }}</b><small>@{{ paymentList.length }} rows shown</small></div>
                    </div>
                </div>

                <div class="oxsl-panel oxsl-anim" style="animation-delay:80ms">
                    <div class="oxsl-toolbar">
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-search">
                                <i class="ti ti-user-search"></i>
                                <input type="text" v-model="filter_customer_search" @input="onSearchInput" placeholder="Customer name or code">
                            </div>
                            <div class="oxsl-search">
                                <i class="ti ti-file-invoice"></i>
                                <input type="text" v-model="filter_invoice_no" @input="onSearchInput" placeholder="Order no">
                            </div>
                            <div class="oxsl-field">
                                <label class="oxsl-label">Employee</label>
                                <select class="oxsl-select" v-model="filter_employee_id" @change="getPaymentList(1)">
                                    <option value="">Any employee</option>
                                    <option v-for="employee in employeesList" :key="'e' + employee.id" :value="employee.id">@{{ employee.name }}</option>
                                </select>
                            </div>
                            <div class="oxsl-field">
                                <label class="oxsl-label">Collected by</label>
                                <select class="oxsl-select" v-model="filter_collected_employee_id" @change="getPaymentList(1)">
                                    <option value="">Any collector</option>
                                    <option v-for="employee in employeesList" :key="'c' + employee.id" :value="employee.id">@{{ employee.name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-chips">
                                <button type="button" v-for="chip in typeChips" :key="chip.value || 'type'" class="oxsl-chip"
                                    :class="{ active: filter_payment_type === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setType(chip.value)">@{{ chip.label }}</button>
                            </div>
                            <div class="oxsl-chips">
                                <button type="button" v-for="chip in modeChips" :key="chip.value || 'mode'" class="oxsl-chip"
                                    :class="{ active: filter_payment_mode === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setMode(chip.value)">@{{ chip.label }}</button>
                            </div>
                        </div>
                        <div class="oxsl-toolbar-row">
                            <label class="oxsl-range"><span>From</span><input type="date" v-model="filter_start_date" :max="filter_end_date || null" @change="onDateEdited"></label>
                            <label class="oxsl-range"><span>To</span><input type="date" v-model="filter_end_date" :min="filter_start_date || null" @change="onDateEdited"></label>
                            <div class="oxsl-quick">
                                <button type="button" :class="{ active: quickRange === 'today' }" @click="setQuickRange('today')">Today</button>
                                <button type="button" :class="{ active: quickRange === 'week' }" @click="setQuickRange('week')">7 days</button>
                                <button type="button" :class="{ active: quickRange === 'month' }" @click="setQuickRange('month')">This month</button>
                            </div>
                            <button type="button" class="oxsl-btn" @click="resetFilter" v-if="hasFilters"><i class="ti ti-reload"></i>Reset</button>
                        </div>
                    </div>

                    <div class="oxsl-table-wrap">
                        <table class="oxsl-table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th class="text-end">Paid</th>
                                    <th>Mode</th>
                                    <th>Employee</th>
                                    <th>Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n"><td colspan="7"><div class="oxsl-skel"></div></td></tr>
                                </template>
                                <tr v-else-if="!paymentList.length">
                                    <td colspan="7">
                                        <div class="oxsl-empty">
                                            <div class="oxsl-empty-ico"><i class="ti ti-cash-off"></i></div>
                                            <h6>No payments found</h6>
                                            <p class="mb-0">Try another customer, mode or date range.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="data in paymentList" :key="data.id">
                                    <td><span class="oxsl-when"><i class="ti ti-calendar"></i>@{{ formatDate(data.payment_date) }}</span></td>
                                    <td>
                                        <a v-if="hasOrderLink(data)" href="#" class="oxsl-no oxsl-no-link"
                                            title="View order details" @click.prevent="showOrderDetailsModal(data)">@{{ orderLabel(data) }}</a>
                                        <span v-else class="oxsl-no">@{{ orderLabel(data) }}</span>
                                    </td>
                                    <td>
                                        <div class="oxsl-person">
                                            <span class="oxsl-mark" :style="{ '--c': avatarColor(customerName(data)) }">@{{ initials(customerName(data)) }}</span>
                                            <div>
                                                <div class="oxsl-name">@{{ customerName(data) }}</div>
                                                <span class="oxsl-meta">@{{ customerCode(data) }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end"><span class="oxsl-amount">@{{ money(data.paid_amount) }}</span></td>
                                    <td><span class="oxsl-pill" :style="{ '--c': modeColor(data.payment_mode) }">@{{ data.payment_mode || '—' }}</span></td>
                                    <td>
                                        <div class="oxsl-name">@{{ data.user && data.user.name ? data.user.name : '—' }}</div>
                                        <span class="oxsl-meta" v-if="data.collected_employee && data.collected_employee.name">Collected by @{{ data.collected_employee.name }}</span>
                                    </td>
                                    <td><span class="oxsl-note" :title="data.description || ''">@{{ data.description || '—' }}</span></td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && paymentList.length">
                                <tr>
                                    <td colspan="3" class="text-end">This page</td>
                                    <td class="text-end oxsl-amount">@{{ money(pagePaid) }}</td>
                                    <td colspan="3"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxsl-cards" v-if="!loading">
                        <div class="oxsl-empty" v-if="!paymentList.length">
                            <div class="oxsl-empty-ico"><i class="ti ti-cash-off"></i></div>
                            <h6>No payments found</h6>
                        </div>
                        <div class="oxsl-card" v-else v-for="data in paymentList" :key="'c' + data.id">
                            <div class="oxsl-card-top">
                                <div>
                                    <a v-if="hasOrderLink(data)" href="#" class="oxsl-no oxsl-no-link"
                                        title="View order details" @click.prevent="showOrderDetailsModal(data)">@{{ orderLabel(data) }}</a>
                                    <span v-else class="oxsl-no">@{{ orderLabel(data) }}</span>
                                    <div class="oxsl-name mt-1">@{{ customerName(data) }}</div>
                                    <span class="oxsl-meta">@{{ formatDate(data.payment_date) }} · @{{ data.payment_mode || '—' }}</span>
                                </div>
                                <span class="oxsl-amount">@{{ money(data.paid_amount) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="oxsl-foot" v-if="pagination.total">
                        <div class="oxsl-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString('en-IN') }}</b></span>
                            <select v-model="page_length" @change="getPaymentList(1)">
                                <option value="10">10 / page</option>
                                <option value="25">25 / page</option>
                                <option value="50">50 / page</option>
                                <option value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxsl-pager">
                            <li v-if="pagination.current_page > 1"><a href="#" @click.prevent="changePage(pagination.current_page - 1)">«</a></li>
                            <li v-for="page in pagesNumber" :key="page" :class="{ active: page === pagination.current_page }"><a href="#" @click.prevent="changePage(page)">@{{ page }}</a></li>
                            <li v-if="pagination.current_page < pagination.last_page"><a href="#" @click.prevent="changePage(pagination.current_page + 1)">»</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Details Modal -->
        <div class="modal fade oxslm" id="order_details_modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxslm-head">
                        <span class="oxslm-head-ico"><i class="ti ti-clipboard-list"></i></span>
                        <div>
                            <h5>
                                @{{ selectedOrder ? selectedOrder.order_no : (selectedPaymentRow && selectedPaymentRow.order ? selectedPaymentRow.order.order_no : 'Order') }}
                                · @{{ selectedOrder ? orderCustomerName(selectedOrder) : (selectedPaymentRow ? customerName(selectedPaymentRow) : '') }}
                            </h5>
                            <p v-if="selectedOrder">
                                @{{ formatDate(selectedOrder.delivered_date || selectedOrder.order_date) }}
                                <template v-if="selectedOrder.order_type"> · @{{ selectedOrder.order_type }}</template>
                                <template v-if="selectedOrder.payment_status"> · Payment: @{{ selectedOrder.payment_status }}</template>
                            </p>
                        </div>
                        <button type="button" class="oxslm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxslm-body">
                        <div v-if="orderLoading" class="py-4">
                            <div class="oxsl-skel mb-2"></div>
                            <div class="oxsl-skel mb-2" style="width:80%"></div>
                            <div class="oxsl-skel" style="width:65%"></div>
                        </div>
                        <template v-else-if="selectedOrder">
                            <div class="oxslm-kpis">
                                <div style="--c:#c2185b"><small>Amount</small><b>@{{ money(selectedOrder.total_amount) }}</b></div>
                                <div style="--c:#0f9d63"><small>Paid</small><b>@{{ money(selectedOrder.paid_amount) }}</b></div>
                                <div style="--c:#e11d48"><small>Balance</small><b>@{{ money(selectedOrder.balance_amount) }}</b></div>
                                <div :style="{ '--c': statusColor(selectedOrder.order_status) }"><small>Status</small><b>@{{ statusLabel(selectedOrder.order_status) }}</b></div>
                            </div>

                            <div class="oxslm-sec">
                                <div class="oxslm-sec-title">Order items</div>
                                <table class="oxsl-table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th class="text-end">Qty</th>
                                            <th class="text-end">Free</th>
                                            <th class="text-end">Price</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="!(selectedOrder.order_items || []).length">
                                            <td colspan="5" class="text-center text-muted py-3">No products.</td>
                                        </tr>
                                        <tr v-for="item in selectedOrder.order_items" :key="item.id">
                                            <td>
                                                <div class="oxsl-name">@{{ item.product ? item.product.product_name : 'N/A' }}</div>
                                                <span class="oxsl-meta" v-if="item.product && item.product.product_code">@{{ item.product.product_code }}</span>
                                            </td>
                                            <td class="text-end">@{{ qty(item.quantity) }}</td>
                                            <td class="text-end">@{{ Number(item.free_quantity) ? qty(item.free_quantity) : '—' }}</td>
                                            <td class="text-end">@{{ money(item.price) }}</td>
                                            <td class="text-end oxsl-amount">@{{ money(item.total) }}</td>
                                        </tr>
                                    </tbody>
                                    <tfoot v-if="(selectedOrder.order_items || []).length">
                                        <tr>
                                            <td>Total</td>
                                            <td class="text-end">@{{ qty(selectedOrder.total_quantity) }}</td>
                                            <td class="text-end">@{{ qty(orderFreeQty(selectedOrder)) }}</td>
                                            <td></td>
                                            <td class="text-end">@{{ money(selectedOrder.total_amount) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="oxslm-sec" v-if="(selectedOrder.payments || []).length">
                                <div class="oxslm-sec-title">Payments</div>
                                <table class="oxsl-table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Mode</th>
                                            <th>Collected by</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="pay in selectedOrder.payments" :key="pay.id">
                                            <td><span class="oxsl-when">@{{ formatDate(pay.payment_date) }}</span></td>
                                            <td><span class="oxsl-pill" :style="{ '--c': modeColor(pay.payment_mode) }">@{{ pay.payment_mode || '—' }}</span></td>
                                            <td>@{{ pay.user && pay.user.name ? pay.user.name : '—' }}</td>
                                            <td class="text-end oxsl-amount">@{{ money(pay.paid_amount) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                        <p v-else class="text-center text-muted py-4 mb-0">Order details not available.</p>
                    </div>
                    <div class="oxslm-foot">
                        <a v-if="selectedOrder" class="oxslm-btn me-auto" :href="base_url + '/admin/order-info/' + selectedOrder.id" target="_blank">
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
                paymentList: [],
                employeesList: [],
                selectedOrder: null,
                selectedPaymentRow: null,
                orderLoading: false,
                filter_start_date: '',
                filter_end_date: '',
                filter_invoice_no: '',
                filter_employee_id: '',
                filter_collected_employee_id: '',
                filter_payment_type: '',
                filter_payment_mode: '',
                filter_customer_type: 'in',
                filter_customer_search: '',
                totalPaidAmount: 0,
                searchTimer: null,
                quickRange: '',
                page_length: '25',
                typeChips: [
                    { value: '', label: 'All types', color: '#64748b' },
                    { value: 'order_payments', label: 'Orders', color: '#1f8de8' },
                    { value: 'previous_payments', label: 'Previous', color: '#7c3aed' },
                    { value: 'opening_balance', label: 'Opening', color: '#ea580c' },
                ],
                modeChips: [
                    { value: '', label: 'All modes', color: '#64748b' },
                    { value: 'Cash', label: 'Cash', color: '#0f9d63' },
                    { value: 'TRANSFER ALRAJHI', label: 'Alrajhi', color: '#7c3aed' },
                    { value: 'TRANSFER SAB', label: 'SAB', color: '#0891b2' },
                    { value: 'POS ALRAJHI', label: 'POS Alrajhi', color: '#0ea5e9' },
                    { value: 'POS SAB', label: 'POS SAB', color: '#16a34a' },
                ],
                pagination: { total: 0, per_page: 25, from: 1, to: 0, current_page: 1, last_page: 1 },
                offset: 4,
            },
            computed: {
                pagePaid: function() {
                    return (this.paymentList || []).reduce(function(sum, item) {
                        return sum + (Number(item.paid_amount) || 0);
                    }, 0);
                },
                averagePaid: function() {
                    var count = Number(this.pagination.total) || 0;
                    if (!count) return 0;
                    return (Number(this.totalPaidAmount) || 0) / count;
                },
                hasFilters: function() {
                    return !!(this.filter_customer_search || this.filter_invoice_no || this.filter_employee_id ||
                        this.filter_collected_employee_id || this.filter_payment_type || this.filter_payment_mode ||
                        this.filter_start_date || this.filter_end_date || this.filter_customer_type !== 'in');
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
                qty: function(n) {
                    return (Number(n) || 0).toLocaleString('en-IN');
                },
                orderIdOf: function(data) {
                    if (!data) return null;
                    return data.order_id || (data.order && data.order.id) || null;
                },
                hasOrderLink: function(data) {
                    return !!(this.orderIdOf(data) && data.order && data.order.order_no && data.type !== 'opening_balance');
                },
                orderCustomerName: function(order) {
                    if (!order) return '—';
                    if (order.display_customer && order.display_customer.name) return order.display_customer.name;
                    if (order.customer && order.customer.customer_name) return order.customer.customer_name;
                    return '—';
                },
                orderFreeQty: function(order) {
                    return ((order && order.order_items) || []).reduce(function(sum, item) {
                        return sum + (Number(item.free_quantity) || 0);
                    }, 0);
                },
                statusColor: function(status) {
                    var s = String(status || '').toLowerCase();
                    if (s === 'delivered') return '#0f9d63';
                    if (s === 'rejected' || s === 'cancelled') return '#e11d48';
                    if (s === 'draft') return '#64748b';
                    return '#1f8de8';
                },
                statusLabel: function(status) {
                    if (!status) return '—';
                    return String(status).charAt(0).toUpperCase() + String(status).slice(1);
                },
                showOrderDetailsModal: function(data) {
                    var orderId = this.orderIdOf(data);
                    if (!orderId || !this.hasOrderLink(data)) return;
                    this.selectedPaymentRow = data;
                    this.selectedOrder = null;
                    this.orderLoading = true;
                    $('#order_details_modal').modal('show');
                    var self = this;
                    axios.get('/api/order-details-with-payments', {
                        params: { order_id: orderId }
                    }).then(function(response) {
                        if (response.data && response.data.code === 0 && response.data.data) {
                            self.selectedOrder = response.data.data;
                        } else if (window.Vue && Vue.$toast) {
                            Vue.$toast.error((response.data && response.data.message) || 'Failed to load order details', 'Error');
                        }
                    }).catch(function() {
                        if (window.Vue && Vue.$toast) {
                            Vue.$toast.error('Failed to load order details', 'Error');
                        }
                    }).then(function() {
                        self.orderLoading = false;
                    });
                },
                formatDate: function(value) {
                    if (!value) return '—';
                    var date = new Date(value);
                    if (isNaN(date.getTime())) return value;
                    return date.toLocaleDateString('en-GB').replaceAll('/', '-');
                },
                orderLabel: function(data) {
                    if (data.order && data.order.order_no) return data.order.order_no;
                    if (!data.order_id || data.type === 'opening_balance') return 'Opening';
                    return '—';
                },
                customerName: function(data) {
                    if (data.order && data.order.display_customer && data.order.display_customer.name) return data.order.display_customer.name;
                    if (data.customer && data.customer.customer_name) return data.customer.customer_name;
                    if (data.order && data.order.customer && data.order.customer.customer_name) return data.order.customer.customer_name;
                    return 'Unknown';
                },
                customerCode: function(data) {
                    if (data.order && data.order.display_customer && data.order.display_customer.code) {
                        return data.order.display_customer.type === 'employee'
                            ? data.order.display_customer.code + ' · Outside'
                            : data.order.display_customer.code;
                    }
                    if (data.customer && data.customer.customer_code) return data.customer.customer_code;
                    if (data.order && data.order.customer && data.order.customer.customer_code) return data.order.customer.customer_code;
                    return '—';
                },
                initials: function(name) {
                    return String(name || '').trim().split(/\s+/).slice(0, 2).map(function(part) { return part.charAt(0); }).join('').toUpperCase() || '—';
                },
                avatarColor: function(name) {
                    var colors = ['#c2185b', '#1f8de8', '#0f9d63', '#7c3aed', '#ea580c', '#0891b2'];
                    var hash = 0;
                    String(name || '').split('').forEach(function(ch) { hash = (hash + ch.charCodeAt(0)) % colors.length; });
                    return colors[hash];
                },
                modeColor: function(mode) {
                    var key = String(mode || '').toUpperCase();
                    if (key.indexOf('CASH') !== -1) return '#0f9d63';
                    if (key.indexOf('ALRAJHI') !== -1 && key.indexOf('POS') !== -1) return '#0ea5e9';
                    if (key.indexOf('ALRAJHI') !== -1) return '#7c3aed';
                    if (key.indexOf('SAB') !== -1 && key.indexOf('POS') !== -1) return '#16a34a';
                    if (key.indexOf('SAB') !== -1) return '#0891b2';
                    return '#64748b';
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getPaymentList(page);
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() { self.getPaymentList(1); }, 400);
                },
                onDateEdited: function() { this.quickRange = ''; this.getPaymentList(1); },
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
                    this.getPaymentList(1);
                },
                setType: function(value) { this.filter_payment_type = value; this.getPaymentList(1); },
                setMode: function(value) { this.filter_payment_mode = value; this.getPaymentList(1); },
                setCustomerType: function(type) {
                    if (this.filter_customer_type === type) return;
                    this.filter_customer_type = type;
                    this.filter_employee_id = '';
                    this.filter_collected_employee_id = '';
                    this.getOutsideEmployeeList();
                    this.getPaymentList(1);
                },
                getPaymentList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('customer-payment-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        customer_search: this.filter_customer_search,
                        employee_id: this.filter_employee_id,
                        collected_by: this.filter_collected_employee_id,
                        payment_type: this.filter_payment_type,
                        payment_mode: this.filter_payment_mode,
                        customer_type: this.filter_customer_type,
                        order_no: this.filter_invoice_no,
                    }).then(function(response) {
                        self.paymentList = (response.data.data && response.data.data.data) ? response.data.data.data : [];
                        self.totalPaidAmount = response.data.total_paid_amount || 0;
                        self.pagination = response.data.pagination || self.pagination;
                    }).catch(function() {
                        self.paymentList = [];
                    }).then(function() { self.loading = false; });
                },
                getEmployeesList: function() {
                    axios.get('/api/get-users', {
                        params: { platform: 'api', user_type: ['salesman', 'sales_executive', 'superadmin'] }
                    }).then(function(response) {
                        if (response.data.code === 0) app.employeesList = response.data.data || [];
                    });
                },
                getOutsideEmployeeList: function() {
                    if (this.filter_customer_type === 'out') {
                        axios.get('/api/get-users', {
                            params: { platform: 'api', user_type: ['outside_salesman'] }
                        }).then(function(response) {
                            if (response.data.code === 0) app.employeesList = response.data.data || [];
                        });
                    } else {
                        this.getEmployeesList();
                    }
                },
                resetFilter: function() {
                    this.filter_customer_search = '';
                    this.filter_employee_id = '';
                    this.filter_collected_employee_id = '';
                    this.filter_payment_type = '';
                    this.filter_payment_mode = '';
                    this.filter_end_date = '';
                    this.filter_invoice_no = '';
                    this.filter_start_date = '';
                    this.filter_customer_type = 'in';
                    this.quickRange = '';
                    this.getEmployeesList();
                    this.getPaymentList(1);
                },
                exportQuery: function() {
                    return '?customer_search=' + encodeURIComponent(this.filter_customer_search || '') +
                        '&employee_id=' + (this.filter_employee_id || '') +
                        '&collected_by=' + (this.filter_collected_employee_id || '') +
                        '&payment_type=' + encodeURIComponent(this.filter_payment_type || '') +
                        '&payment_mode=' + encodeURIComponent(this.filter_payment_mode || '') +
                        '&start_date=' + (this.filter_start_date || '') +
                        '&end_date=' + (this.filter_end_date || '') +
                        '&order_no=' + encodeURIComponent(this.filter_invoice_no || '') +
                        '&customer_type=' + (this.filter_customer_type || 'in');
                },
                exportToPDF: function() { window.open("{{ route('customer-payment-report-export-to-pdf') }}" + this.exportQuery(), '_self'); },
                exportToExcel: function() { window.open("{{ route('customer-payment-report-export-to-excel') }}" + this.exportQuery(), '_self'); },
                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin') $('#user_type').text('Super Admin');
                    var src = user.data.user_image ? this.base_url + '/storage/' + user.data.user_image : 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                },
            },
            mounted: function() {
                this.getPaymentList();
                this.getEmployeesList();
                this.getLoggedUserInfo();
            }
        });
    </script>
@endsection
