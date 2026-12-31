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

        .oxsl .page-header .oxsl-sub { margin: 2px 0 0; font-size: 13px; color: var(--oxsl-muted); }
        .oxsl-actions { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
        .oxsl-btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            height: 38px; padding: 0 14px; border-radius: 11px; border: 1px solid var(--oxsl-border);
            font-size: 13.5px; font-weight: 600; white-space: nowrap; color: #34465f; background: #fff; cursor: pointer;
        }
        .oxsl-btn i { font-size: 16px; }
        .oxsl-btn:hover { transform: translateY(-1px); color: var(--oxsl-brand); border-color: rgba(194, 24, 91, .3); }

        .oxsl-stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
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
        .oxsl-stat-txt b {
            display: block; font-size: 18px; font-weight: 800; color: var(--oxsl-ink); line-height: 1.2;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .oxsl-stat-txt small { display: block; font-size: 11.5px; color: var(--oxsl-muted); }

        .oxsl-panel {
            background: #fff; border: 1px solid var(--oxsl-border); border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }
        .oxsl-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxsl-border); }
        .oxsl-toolbar-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .oxsl-toolbar-row + .oxsl-toolbar-row { margin-top: 10px; }

        .oxsl-search { position: relative; flex: 1 1 180px; min-width: 160px; }
        .oxsl-search i {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            font-size: 17px; color: #8aa0ba; pointer-events: none;
        }
        .oxsl-search input, .oxsl-select {
            height: 38px; border-radius: 12px; border: 1.5px solid var(--oxsl-border);
            background: #f8fafd; font-size: 13.5px; color: var(--oxsl-ink); outline: none;
        }
        .oxsl-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxsl-select { padding: 0 10px; min-width: 180px; max-width: 280px; }
        .oxsl-search input:focus, .oxsl-select:focus {
            background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxsl-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .oxsl-chip {
            display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 12px;
            border-radius: 999px; border: 1px solid var(--oxsl-border); background: #fff;
            color: #4a5d78; font-size: 12.5px; font-weight: 700; cursor: pointer;
        }
        .oxsl-chip.active {
            color: #fff; border-color: transparent; background: var(--c, var(--oxsl-brand));
            box-shadow: 0 8px 16px -10px var(--c, var(--oxsl-brand));
        }

        .oxsl-table-wrap { padding: 0 8px; overflow-x: auto; }
        .oxsl-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; }
        .oxsl-table thead th {
            padding: 10px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .7px;
            color: var(--oxsl-muted); border-bottom: 1px solid var(--oxsl-border); white-space: nowrap;
        }
        .oxsl-table tbody td {
            padding: 8px 10px; font-size: 13px; color: #34465f; border-bottom: 1px dashed var(--oxsl-border); vertical-align: middle;
        }
        .oxsl-table tbody tr:hover { background: #f9fbfe; }
        .oxsl-table tbody tr:last-child td { border-bottom: 0; }
        .oxsl-table tfoot td {
            padding: 10px; font-size: 12.5px; font-weight: 800; color: var(--oxsl-ink);
            background: #f8fafd; border-top: 1px solid var(--oxsl-border);
        }

        .oxsl-person { display: flex; align-items: center; gap: 10px; min-width: 180px; }
        .oxsl-mark {
            width: 34px; height: 34px; flex: 0 0 auto; border-radius: 11px; display: inline-flex;
            align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }
        .oxsl-name { font-weight: 700; color: var(--oxsl-ink); line-height: 1.25; }
        .oxsl-meta { display: block; font-size: 12px; color: var(--oxsl-muted); }
        .oxsl-no {
            display: inline-block; padding: 3px 8px; border-radius: 8px; background: #eef6ff;
            color: #1f8de8; font-size: 12px; font-weight: 800; white-space: nowrap; text-decoration: none;
        }
        .oxsl-no-link:hover { background: #dbeafe; color: #1d4ed8; }
        .oxsl-tag {
            display: inline-block; margin-top: 2px; padding: 1px 6px; border-radius: 6px;
            font-size: 10px; font-weight: 800; letter-spacing: .3px; text-transform: uppercase;
            color: #b7791f; background: #fff4e0;
        }
        .oxsl-amount { font-weight: 800; color: #e11d48; white-space: nowrap; }
        .oxsl-paid { font-weight: 800; color: #0f9d63; white-space: nowrap; }
        .oxsl-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxsl-pill { display: inline-flex; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; white-space: nowrap; color: var(--c); background: color-mix(in srgb, var(--c) 12%, white); }
        .oxsl-phone { white-space: nowrap; color: #4a5d78; }
        .oxslm .modal-dialog { max-width: 780px; }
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
        .oxslm-tabs { display: inline-flex; gap: 4px; padding: 4px; border-radius: 12px; background: #eef2f7; border: 1px solid var(--oxsl-border); margin-bottom: 12px; }
        .oxslm-tabs button { display: inline-flex; align-items: center; gap: 6px; height: 32px; padding: 0 12px; border: 0; border-radius: 9px; background: transparent; font-size: 12.5px; font-weight: 700; color: #6b7d95; }
        .oxslm-tabs button.active { background: #fff; color: var(--oxsl-brand); box-shadow: 0 4px 10px -6px rgba(20, 35, 58, .35); }
        .oxslm-tabs em { font-style: normal; padding: 1px 6px; border-radius: 999px; background: #eef2f7; font-size: 11px; color: #4a5d78; }
        .oxslm-sec { background: #fff; border: 1px solid var(--oxsl-border); border-radius: 14px; overflow: hidden; margin-bottom: 12px; }
        .oxslm-sec:last-child { margin-bottom: 0; }
        .oxslm-foot { display: flex; align-items: center; gap: 8px; padding: 12px 18px; border-top: 1px solid var(--oxsl-border); background: #fff; }
        .oxslm-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; height: 36px; padding: 0 14px; border-radius: 10px; border: 1px solid var(--oxsl-border); background: #fff; color: #34465f; font-size: 13px; font-weight: 700; text-decoration: none; cursor: pointer; }
        .oxslm-btn:hover { color: var(--oxsl-brand); border-color: rgba(194, 24, 91, .35); }
        @media (max-width: 767.98px) { .oxslm-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

        .oxsl-cards { display: none; padding: 10px; gap: 10px; }
        .oxsl-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxsl-border); }
        .oxsl-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }

        .oxsl-skel {
            height: 12px; border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%; animation: oxslShimmer 1.2s linear infinite;
        }
        @keyframes oxslShimmer { to { background-position: -200% 0; } }

        .oxsl-empty { text-align: center; padding: 40px 16px; color: var(--oxsl-muted); }
        .oxsl-empty-ico {
            width: 64px; height: 64px; margin: 0 auto 10px; border-radius: 18px; display: flex;
            align-items: center; justify-content: center; font-size: 30px; color: var(--oxsl-brand); background: #fff0f5;
        }
        .oxsl-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxsl-ink); margin-bottom: 2px; }

        .oxsl-foot {
            display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap;
            gap: 10px; padding: 10px 14px 12px; border-top: 1px solid var(--oxsl-border);
        }
        .oxsl-foot-info { display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: var(--oxsl-muted); flex-wrap: wrap; }
        .oxsl-foot-info b { color: var(--oxsl-ink); }
        .oxsl-foot-info select { height: 32px; border-radius: 9px; border: 1px solid var(--oxsl-border); padding: 0 8px; font-size: 12.5px; background: #fff; }
        .oxsl-pager { display: flex; align-items: center; gap: 5px; margin: 0; padding: 0; list-style: none; flex-wrap: wrap; }
        .oxsl-pager a {
            min-width: 32px; height: 32px; padding: 0 8px; border-radius: 9px; border: 1px solid var(--oxsl-border);
            background: #fff; color: #4a5d78; font-size: 13px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center;
        }
        .oxsl-pager li.active a {
            color: #fff; border-color: transparent;
            background: linear-gradient(135deg, var(--oxsl-brand), var(--oxsl-brand-2));
        }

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
            .oxsl-select { max-width: none; flex: 1 1 160px; }
            .oxsl-foot { justify-content: center; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxsl">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Customer Credit Report</h4>
                            <p class="oxsl-sub">Customers who still have a credit balance to collect.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxsl-actions">
                                <button type="button" class="oxsl-btn" @click="exportToPDF()">
                                    <i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF
                                </button>
                                <button type="button" class="oxsl-btn" @click="exportToExcel()">
                                    <i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxsl-stats">
                    <div class="oxsl-stat oxsl-anim" style="--c:#e11d48">
                        <span class="oxsl-stat-ico"><i class="ti ti-clock-dollar"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Total credit</span>
                            <b>@{{ money(totalCreditAmount) }}</b>
                            <small>All matching customers</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#c2185b;animation-delay:60ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-users"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Customers</span>
                            <b>@{{ Number(summary.customers_count || pagination.total || 0).toLocaleString('en-IN') }}</b>
                            <small>With a balance due</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#1f8de8;animation-delay:120ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-calculator"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Average</span>
                            <b>@{{ money(summary.average_credit) }}</b>
                            <small>Credit per customer</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#7c3aed;animation-delay:180ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-arrow-up-right"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Highest balance</span>
                            <b>@{{ money(summary.highest_credit) }}</b>
                            <small>This page @{{ money(pageCredit) }}</small>
                        </div>
                    </div>
                </div>

                <div class="oxsl-panel oxsl-anim" style="animation-delay:80ms">
                    <div class="oxsl-toolbar">
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-search">
                                <i class="ti ti-user-search"></i>
                                <input type="text" v-model="filter_customer_name" @input="onSearchInput" placeholder="Customer name">
                            </div>
                            <div class="oxsl-search">
                                <i class="ti ti-hash"></i>
                                <input type="text" v-model="filter_customer_code" @input="onSearchInput" placeholder="Customer code">
                            </div>
                            <select class="oxsl-select" v-model="filter_employee_id" @change="getCustomerCreditReport(1)">
                                <option value="">Any employee</option>
                                <option v-for="employee in employeesList" :key="employee.id" :value="employee.id">
                                    @{{ employee.name }} (@{{ getEmployeeType(employee.user_type) }})
                                </option>
                            </select>
                        </div>
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-chips">
                                <button type="button" v-for="chip in sortChips" :key="chip.value || 'default'" class="oxsl-chip"
                                    :class="{ active: sort === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setSort(chip.value)">
                                    @{{ chip.label }}
                                </button>
                            </div>
                            <button type="button" class="oxsl-btn" style="margin-left:auto" @click="resetFilter" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxsl-table-wrap">
                        <table class="oxsl-table">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Code</th>
                                    <th>Phone</th>
                                    <th class="text-end">Credit balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td><div class="oxsl-skel" style="width:70%"></div></td>
                                        <td><div class="oxsl-skel" style="width:70px"></div></td>
                                        <td><div class="oxsl-skel" style="width:90px"></div></td>
                                        <td><div class="oxsl-skel ms-auto" style="width:80px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!customerList.length">
                                    <td colspan="4">
                                        <div class="oxsl-empty">
                                            <div class="oxsl-empty-ico"><i class="ti ti-user-off"></i></div>
                                            <h6>No credit balances found</h6>
                                            <p class="mb-0">Try another customer, code or employee.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="customer in customerList" :key="(customer.record_type || 'c') + '-' + customer.id">
                                    <td>
                                        <div class="oxsl-person">
                                            <span class="oxsl-mark" :style="{ '--c': avatarColor(customer.customer_name) }">@{{ initials(customer.customer_name) }}</span>
                                            <div>
                                                <div class="oxsl-name">@{{ customer.customer_name || '—' }}</div>
                                                <span class="oxsl-tag" v-if="customer.record_type === 'outside_salesman'">Outside salesman</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a v-if="customer.customer_code" href="#" class="oxsl-no oxsl-no-link"
                                            title="View customer details" @click.prevent="showCustomerDetailsModal(customer)">@{{ customer.customer_code }}</a>
                                        <span v-else class="oxsl-no">—</span>
                                    </td>
                                    <td><span class="oxsl-phone">@{{ customer.phone_number || '—' }}</span></td>
                                    <td class="text-end"><span class="oxsl-amount">@{{ money(customer.balance_amount) }}</span></td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && customerList.length">
                                <tr>
                                    <td colspan="3" class="text-end">This page</td>
                                    <td class="text-end oxsl-amount">@{{ money(pageCredit) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxsl-cards" v-if="!loading">
                        <div class="oxsl-empty" v-if="!customerList.length">
                            <div class="oxsl-empty-ico"><i class="ti ti-user-off"></i></div>
                            <h6>No credit balances found</h6>
                        </div>
                        <div class="oxsl-card" v-else v-for="customer in customerList" :key="'c' + (customer.record_type || '') + customer.id">
                            <div class="oxsl-card-top">
                                <div>
                                    <div class="oxsl-name">@{{ customer.customer_name || '—' }}</div>
                                    <div class="mt-1 d-flex align-items-center gap-2 flex-wrap">
                                        <a v-if="customer.customer_code" href="#" class="oxsl-no oxsl-no-link"
                                            title="View customer details" @click.prevent="showCustomerDetailsModal(customer)">@{{ customer.customer_code }}</a>
                                        <span class="oxsl-meta">@{{ customer.phone_number || '—' }}</span>
                                    </div>
                                    <span class="oxsl-tag" v-if="customer.record_type === 'outside_salesman'">Outside salesman</span>
                                </div>
                                <span class="oxsl-amount">@{{ money(customer.balance_amount) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="oxsl-foot" v-if="pagination.total">
                        <div class="oxsl-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString('en-IN') }}</b></span>
                            <select v-model="page_length" @change="getCustomerCreditReport(1)">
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

        <!-- Customer Credit Details Modal -->
        <div class="modal fade oxslm" id="customer_details_modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxslm-head">
                        <span class="oxslm-head-ico"><i class="ti ti-user-dollar"></i></span>
                        <div>
                            <h5>
                                @{{ activeProfile ? activeProfile.name : 'Customer' }}
                                <template v-if="activeProfile && activeProfile.code"> · @{{ activeProfile.code }}</template>
                            </h5>
                            <p v-if="activeProfile">
                                @{{ activeProfile.phone || 'No phone' }}
                                <template v-if="activeProfile.email"> · @{{ activeProfile.email }}</template>
                                <template v-if="activeProfile.address"> · @{{ activeProfile.address }}</template>
                                <template v-if="activeProfile.record_type === 'outside_salesman'"> · Outside salesman</template>
                            </p>
                        </div>
                        <button type="button" class="oxslm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxslm-body">
                        <div v-if="customerLoading" class="py-4">
                            <div class="oxsl-skel mb-2"></div>
                            <div class="oxsl-skel mb-2" style="width:80%"></div>
                            <div class="oxsl-skel" style="width:65%"></div>
                        </div>
                        <template v-else-if="customerDetail">
                            <div class="oxslm-kpis">
                                <div style="--c:#e11d48"><small>Credit balance</small><b>@{{ money(customerDetail.summary ? customerDetail.summary.credit_balance : 0) }}</b></div>
                                <div style="--c:#c2185b"><small>Total sales</small><b>@{{ money(customerDetail.summary ? customerDetail.summary.total_sales : 0) }}</b></div>
                                <div style="--c:#0f9d63"><small>Total paid</small><b>@{{ money(customerDetail.summary ? customerDetail.summary.total_paid : 0) }}</b></div>
                                <div style="--c:#1f8de8"><small>Due orders</small><b>@{{ (customerDetail.summary && customerDetail.summary.due_orders_count) || 0 }} / @{{ (customerDetail.summary && customerDetail.summary.orders_count) || 0 }}</b></div>
                            </div>

                            <div class="oxslm-tabs">
                                <button type="button" :class="{ active: detailTab === 'orders' }" @click="detailTab = 'orders'">
                                    <i class="ti ti-clipboard-list"></i>Orders <em>@{{ (customerDetail.orders || []).length }}</em>
                                </button>
                                <button type="button" :class="{ active: detailTab === 'payments' }" @click="detailTab = 'payments'">
                                    <i class="ti ti-cash"></i>Payments <em>@{{ (customerDetail.payments || []).length }}</em>
                                </button>
                            </div>

                            <div class="oxslm-sec" v-if="detailTab === 'orders'">
                                <table class="oxsl-table">
                                    <thead>
                                        <tr>
                                            <th>Order no</th>
                                            <th>Date</th>
                                            <th class="text-end">Total</th>
                                            <th class="text-end">Paid</th>
                                            <th class="text-end">Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="!(customerDetail.orders || []).length">
                                            <td colspan="5" class="text-center text-muted py-3">No orders found.</td>
                                        </tr>
                                        <tr v-for="o in customerDetail.orders" :key="o.id">
                                            <td>
                                                <a class="oxsl-no oxsl-no-link" :href="base_url + '/admin/order-info/' + o.id" target="_blank" title="Open order">@{{ o.order_no }}</a>
                                            </td>
                                            <td><span class="oxsl-when">@{{ formatDate(o.order_date) }}</span></td>
                                            <td class="text-end">@{{ money(o.total_amount) }}</td>
                                            <td class="text-end oxsl-paid">@{{ money(o.paid_amount) }}</td>
                                            <td class="text-end oxsl-amount">@{{ money(o.balance_amount) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="oxslm-sec" v-else>
                                <table class="oxsl-table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Order</th>
                                            <th>Mode</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="!(customerDetail.payments || []).length">
                                            <td colspan="4" class="text-center text-muted py-3">No payments found.</td>
                                        </tr>
                                        <tr v-for="pay in customerDetail.payments" :key="pay.id">
                                            <td><span class="oxsl-when">@{{ formatDate(pay.payment_date) }}</span></td>
                                            <td>
                                                <a v-if="pay.order_id && pay.order_no" class="oxsl-no oxsl-no-link"
                                                    :href="base_url + '/admin/order-info/' + pay.order_id" target="_blank">@{{ pay.order_no }}</a>
                                                <span v-else class="oxsl-no">Opening</span>
                                            </td>
                                            <td><span class="oxsl-pill" :style="{ '--c': modeColor(pay.payment_mode) }">@{{ pay.payment_mode || '—' }}</span></td>
                                            <td class="text-end oxsl-paid">@{{ money(pay.paid_amount) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                        <p v-else class="text-center text-muted py-4 mb-0">Customer details not available.</p>
                    </div>
                    <div class="oxslm-foot">
                        <a v-if="activeProfile && activeProfile.record_type !== 'outside_salesman' && activeProfile.id"
                            class="oxslm-btn me-auto" :href="base_url + '/admin/customer-info/' + activeProfile.id" target="_blank">
                            <i class="ti ti-external-link"></i>Open customer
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
        var app = new Vue({
            el: '#app',
            data: {
                loading: true,
                base_url: "{{ url('/') }}",
                customerList: [],
                selectedCustomerRow: null,
                customerDetail: null,
                customerLoading: false,
                detailTab: 'orders',
                totalCreditAmount: 0,
                summary: {
                    customers_count: 0,
                    total_credit: 0,
                    average_credit: 0,
                    highest_credit: 0,
                },
                filter_customer_name: '',
                filter_customer_code: '',
                filter_employee_id: '',
                employeesList: [],
                searchTimer: null,
                sort: '',
                sortChips: [
                    { value: '', label: 'Default', color: '#64748b' },
                    { value: 'balance_desc', label: 'Highest', color: '#e11d48' },
                    { value: 'balance_asc', label: 'Lowest', color: '#0f9d63' },
                    { value: 'name', label: 'Name', color: '#1f8de8' },
                    { value: 'code', label: 'Code', color: '#7c3aed' },
                ],
                page_length: '25',
                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,
            },

            computed: {
                activeProfile: function() {
                    if (this.customerDetail && this.customerDetail.profile) return this.customerDetail.profile;
                    if (!this.selectedCustomerRow) return null;
                    return {
                        id: this.selectedCustomerRow.id,
                        name: this.selectedCustomerRow.customer_name,
                        code: this.selectedCustomerRow.customer_code,
                        phone: this.selectedCustomerRow.phone_number,
                        record_type: this.selectedCustomerRow.record_type || 'customer'
                    };
                },
                isActived: function() { return this.pagination.current_page; },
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
                },
                pageCredit: function() {
                    return (this.customerList || []).reduce(function(sum, item) {
                        return sum + (Number(item.balance_amount) || 0);
                    }, 0);
                },
                hasFilters: function() {
                    return !!(this.filter_customer_name || this.filter_customer_code || this.filter_employee_id || this.sort);
                }
            },

            methods: {
                money: function(amount) {
                    return new Intl.NumberFormat('en-IN', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(Number(amount) || 0);
                },
                formatDate: function(value) {
                    if (!value) return '—';
                    var date = new Date(value);
                    if (isNaN(date.getTime())) return value;
                    return date.toLocaleDateString('en-GB').replaceAll('/', '-');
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
                showCustomerDetailsModal: function(customer) {
                    if (!customer || !customer.id) return;
                    this.selectedCustomerRow = customer;
                    this.customerDetail = null;
                    this.detailTab = 'orders';
                    this.customerLoading = true;
                    $('#customer_details_modal').modal('show');
                    var self = this;
                    axios.get('/api/customer/credit-details', {
                        params: {
                            id: customer.id,
                            record_type: customer.record_type || 'customer'
                        }
                    }).then(function(response) {
                        if (response.data && response.data.code === 0 && response.data.data) {
                            self.customerDetail = response.data.data;
                        } else if (window.Vue && Vue.$toast) {
                            Vue.$toast.error((response.data && response.data.message) || 'Failed to load customer details', 'Error');
                        }
                    }).catch(function() {
                        if (window.Vue && Vue.$toast) {
                            Vue.$toast.error('Failed to load customer details', 'Error');
                        }
                    }).then(function() {
                        self.customerLoading = false;
                    });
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
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getCustomerCreditReport(page);
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() { self.getCustomerCreditReport(1); }, 400);
                },
                setSort: function(value) {
                    this.sort = value;
                    this.getCustomerCreditReport(1);
                },
                getCustomerCreditReport: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('customer-credit-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        customer_name: this.filter_customer_name,
                        customer_code: this.filter_customer_code,
                        employee_id: this.filter_employee_id,
                        sort: this.sort,
                    }).then(function(response) {
                        var payload = response.data || {};
                        var rows = [];
                        if (payload.data && payload.data.data) rows = payload.data.data;
                        else if (Array.isArray(payload.data)) rows = payload.data;
                        self.customerList = rows;
                        self.pagination = payload.pagination || self.pagination;
                        self.totalCreditAmount = payload.total_credit_amount || 0;
                        self.summary = payload.summary || {
                            customers_count: self.pagination.total || rows.length,
                            total_credit: self.totalCreditAmount,
                            average_credit: 0,
                            highest_credit: 0,
                        };
                    }).catch(function() {
                        if (window.Vue && Vue.$toast) Vue.$toast.error('Failed to load customer credit report', 'Error Alert');
                        self.customerList = [];
                    }).then(function() {
                        self.loading = false;
                    });
                },
                resetFilter: function() {
                    this.filter_customer_name = '';
                    this.filter_customer_code = '';
                    this.filter_employee_id = '';
                    this.sort = '';
                    this.getCustomerCreditReport(1);
                },
                exportToPDF: function() {
                    var url = "{{ route('customer-credit-report-export-to-pdf') }}?customer_name=" +
                        encodeURIComponent(this.filter_customer_name || '') +
                        "&customer_code=" + encodeURIComponent(this.filter_customer_code || '') +
                        "&employee_id=" + (this.filter_employee_id || '');
                    window.open(url, '_self');
                },
                exportToExcel: function() {
                    var url = "{{ route('customer-credit-report-export-to-excel') }}?customer_name=" +
                        encodeURIComponent(this.filter_customer_name || '') +
                        "&customer_code=" + encodeURIComponent(this.filter_customer_code || '') +
                        "&employee_id=" + (this.filter_employee_id || '');
                    window.open(url, '_self');
                },
                getLoggedUserInfo: function() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.user_id = user.data.id;
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === "superadmin") $('#user_type').text('Super Admin');
                        let userImage = user.data.user_image;
                        const src = userImage ? this.base_url + '/storage/' + userImage : 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                        $('#user_image').attr('src', src);
                        $('#user_image_header').attr('src', src);
                    }
                },
                getEmployeesList: function() {
                    axios.get('/api/get-users', {
                        params: { platform: 'api', user_type: ['salesman', 'sales_executive', 'superadmin'] }
                    }).then((response) => {
                        if (response.data.code === 0) this.employeesList = response.data.data || [];
                    }).catch((error) => { console.error('Error loading employees:', error); });
                },
                getEmployeeType: function(userType) {
                    const types = {
                        'salesman': 'Salesman',
                        'sales_man': 'Salesman',
                        'sales_executive': 'Sales Executive',
                        'outside_salesman': 'Outside Salesman',
                    };
                    return types[userType] || userType;
                },
            },

            mounted: function() {
                this.getLoggedUserInfo();
                this.getEmployeesList();
                this.getCustomerCreditReport();
            }
        });
    </script>
@endsection
