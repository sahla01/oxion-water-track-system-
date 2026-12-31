@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    <style>
        /* page-only extras on top of oxion-payments.css */
        .oxo-mode-bars {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            padding: 8px 14px;
            border-bottom: 1px solid var(--oxo-border);
            background: #fcfdff;
        }

        .oxo-mode-bar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 28px;
            padding: 0 10px;
            border-radius: 999px;
            border: 1px solid #e3eaf3;
            background: #fff;
            font-size: 12px;
            font-weight: 600;
            color: #4a5d78;
            cursor: pointer;
            transition: all .2s;
        }

        .oxo-mode-bar b {
            color: var(--oxo-ink);
        }

        .oxo-mode-bar .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--c);
        }

        .oxo-mode-bar:hover,
        .oxo-mode-bar.active {
            border-color: var(--c);
            background: color-mix(in srgb, var(--c) 8%, white);
        }

        .oxo-edit-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .oxo-edit-grid .full {
            grid-column: span 2;
        }

        .oxo-edit-grid label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: #4a5d78;
            margin-bottom: 4px;
        }

        .oxo-edit-grid .form-control,
        .oxo-edit-grid .form-select {
            height: 38px;
            font-size: 13.5px;
            border-radius: 10px;
            border: 1.5px solid #e3eaf3;
        }

        .oxo-edit-grid textarea.form-control {
            height: auto;
        }

        .oxo-edit-grid .form-control:focus,
        .oxo-edit-grid .form-select:focus {
            border-color: var(--oxo-brand);
            box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
        }

        .oxo-edit-grid .form-control[readonly] {
            background: #f3f6fa;
            font-weight: 600;
        }

        @media (max-width: 575.98px) {
            .oxo-edit-grid {
                grid-template-columns: 1fr;
            }

            .oxo-edit-grid .full {
                grid-column: auto;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo">

                <!-- Page Header -->
                <div class="page-header">
                    <h4 class="page-title">Opening Balance Payments</h4>
                    <p class="oxo-sub">Payments collected against customers' opening balances. Edits require your
                        password.</p>
                </div>

                <!-- Totals across all matching payments -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                        <span class="oxo-stat-ico"><i class="ti ti-receipt"></i></span>
                        <div><span>Payments</span><b>@{{ (summary.payments_count || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:50ms">
                        <span class="oxo-stat-ico"><i class="ti ti-cash"></i></span>
                        <div><span>Total collected</span><b>SR @{{ money(summary.paid_amount) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:100ms">
                        <span class="oxo-stat-ico"><i class="ti ti-users"></i></span>
                        <div><span>Customers</span><b>@{{ (summary.customers_count || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#f59e0b;animation-delay:150ms">
                        <span class="oxo-stat-ico"><i class="ti ti-chart-pie"></i></span>
                        <div><span>Average payment</span><b>SR
                                @{{ money(summary.payments_count ? summary.paid_amount / summary.payments_count : 0) }}</b>
                        </div>
                    </div>
                </div>

                <!-- List -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <!-- Fake inputs to stop browser autofill -->
                            <input type="text" style="display:none" autocomplete="username">
                            <input type="password" style="display:none" autocomplete="new-password">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search customer name, code or collector..."
                                v-model="search" @input="onSearchInput" autocomplete="off" autocorrect="off"
                                autocapitalize="off" spellcheck="false">
                            <button type="button" class="clear" v-if="search"
                                @click="search = ''; getOpeningBalancePayments(1)" aria-label="Clear search"><i
                                    class="ti ti-x"></i></button>
                        </div>

                        <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                            @click="showFilters = !showFilters">
                            <i class="ti ti-adjustments-horizontal"></i>Filters
                            <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                        </button>

                        <div class="oxo-toolbar-end">
                            <span>Rows</span>
                            <select v-model="page_length" @change="getOpeningBalancePayments(1)"
                                aria-label="Rows per page">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>

                    <!-- Filter panel -->
                    <div class="oxo-filters" v-show="showFilters">
                        <div class="oxo-presets">
                            <span>Payment date:</span>
                            <button type="button" v-for="p in datePresets" :key="p.key"
                                :class="{ active: activePreset === p.key }" @click="applyPreset(p.key)">@{{ p.label }}</button>
                        </div>
                        <div class="oxo-filter-grid">
                            <div>
                                <label>From</label>
                                <input type="date" class="form-control" v-model="filters.start_date"
                                    @change="activePreset = ''">
                            </div>
                            <div>
                                <label>To</label>
                                <input type="date" class="form-control" v-model="filters.end_date"
                                    @change="activePreset = ''">
                            </div>
                            <div>
                                <label>Payment mode</label>
                                <select class="form-select" v-model="filters.payment_mode">
                                    <option value="">All modes</option>
                                    <option v-for="m in modeOptions" :key="'fm' + m.value" :value="m.value">
                                        @{{ m.label }}</option>
                                </select>
                            </div>
                            <div>
                                <label>Collected by</label>
                                <select class="form-select" v-model="filters.collected_by">
                                    <option value="">Anyone</option>
                                    <option v-for="employee in employeesList" :key="'cb' + employee.id"
                                        :value="employee.id">@{{ employee.name }}</option>
                                </select>
                            </div>
                            <div class="oxo-filter-actions">
                                <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilters"><i
                                        class="ti ti-reload"></i>Reset</button>
                                <button type="button" class="oxo-btn oxo-btn-primary"
                                    @click="getOpeningBalancePayments(1)"><i class="ti ti-filter"></i>Apply</button>
                            </div>
                        </div>
                    </div>

                    <!-- Breakdown by payment mode (click to filter) -->
                    <div class="oxo-mode-bars" v-if="summary.by_mode && summary.by_mode.length">
                        <span class="oxo-mode-bar" v-for="m in summary.by_mode" :key="'bm' + m.payment_mode"
                            :style="{ '--c': modeColor(m.payment_mode) }"
                            :class="{ active: sameMode(filters.payment_mode, m.payment_mode) }"
                            @click="toggleMode(m.payment_mode)">
                            <span class="dot"></span>@{{ modeLabel(m.payment_mode) }} <b>SR @{{ money(m.amount) }}</b>
                        </span>
                    </div>

                    <!-- Active filter chips -->
                    <div class="oxo-chips" v-if="activeChips.length">
                        <span class="oxo-chip" v-for="c in activeChips" :key="c.key">
                            @{{ c.label }}
                            <button type="button" @click="clearFilter(c.key)" aria-label="Remove filter"><i
                                    class="ti ti-x"></i></button>
                        </span>
                        <button type="button" class="oxo-chip-clear" @click="resetFilters">Clear all</button>
                    </div>

                    <!-- Desktop table -->
                    <div class="oxo-table-wrap">
                        <table class="oxo-table" id="opening_balance_payments_table">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Customer</th>
                                    <th>Payment date</th>
                                    <th class="text-end">Amount</th>
                                    <th>Mode</th>
                                    <th>Collected by</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading && !openingBalancePaymentsList.length">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td colspan="7">
                                            <div class="oxo-skel"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!openingBalancePaymentsList || !openingBalancePaymentsList.length">
                                    <td colspan="7">
                                        <div class="oxo-empty"><i class="ti ti-cash-off"></i>No opening balance
                                            payments found</div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(payment, index) in openingBalancePaymentsList" :key="payment.id"
                                    :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                    <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxo-cust">
                                            <span class="av"
                                                :style="{ '--c': avatarColor(customerName(payment)) }">@{{ initials(customerName(payment)) }}</span>
                                            <div class="oxo-order" style="min-width:0">
                                                <span
                                                    style="font-weight:600;color:#14233a;overflow:hidden;text-overflow:ellipsis">@{{ customerName(payment) }}</span>
                                                <small>@{{ payment.customer ? payment.customer.customer_code : '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>@{{ formatDate(payment.payment_date) }}</td>
                                    <td class="oxo-money paid">@{{ money(payment.paid_amount) }}</td>
                                    <td><span class="oxo-mode-tag"
                                            :style="{ color: modeColor(payment.payment_mode), background: modeBg(payment.payment_mode) }"><i
                                                class="ti" :class="modeIcon(payment.payment_mode)"></i>@{{ modeLabel(payment.payment_mode) }}</span>
                                    </td>
                                    <td>@{{ payment.user ? payment.user.name : 'N/A' }}</td>
                                    <td class="text-end">
                                        <button type="button" class="oxo-edit"
                                            @click="selectOpeningBalancePayment(payment)">
                                            <i class="ti ti-edit"></i>Edit
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxo-cards">
                        <div class="oxo-empty"
                            v-if="!loading && (!openingBalancePaymentsList || !openingBalancePaymentsList.length)">
                            <i class="ti ti-cash-off"></i>No opening balance payments found
                        </div>
                        <div class="oxo-card" v-for="(payment, index) in openingBalancePaymentsList"
                            :key="'m' + payment.id" :style="{ animationDelay: (index * 20) + 'ms' }">
                            <div class="oxo-card-top">
                                <div class="oxo-order">
                                    <b style="color:#14233a">@{{ customerName(payment) }}</b>
                                    <small>@{{ payment.customer ? payment.customer.customer_code : '' }} ·
                                        @{{ formatDate(payment.payment_date) }}</small>
                                </div>
                                <b class="text-success" style="white-space:nowrap">SR
                                    @{{ money(payment.paid_amount) }}</b>
                            </div>
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2"
                                style="font-size:12.5px;color:#4a5d78">
                                <span class="oxo-mode-tag"
                                    :style="{ color: modeColor(payment.payment_mode), background: modeBg(payment.payment_mode) }"><i
                                        class="ti" :class="modeIcon(payment.payment_mode)"></i>@{{ modeLabel(payment.payment_mode) }}</span>
                                <span><i class="ti ti-user"></i> @{{ payment.user ? payment.user.name : 'N/A' }}</span>
                            </div>
                            <button type="button" class="oxo-edit" @click="selectOpeningBalancePayment(payment)">
                                <i class="ti ti-edit"></i>Edit payment
                            </button>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="oxo-foot" v-if="openingBalancePagination.total">
                        <span>Showing <b>@{{ openingBalancePagination.from || 0 }}–@{{ openingBalancePagination.to || 0 }}</b>
                            of <b>@{{ openingBalancePagination.total }}</b> payments</span>
                        <ul class="oxo-pager" aria-label="pagination">
                            <li v-if="openingBalancePagination.current_page > 1">
                                <a href="#" @click.prevent="changePage(openingBalancePagination.current_page - 1)"
                                    aria-label="Previous"><i class="ti ti-chevron-left"></i></a>
                            </li>
                            <li v-for="page in pagesNumber" :key="'p' + page" :class="{ active: page === isActived }">
                                <a href="#" @click.prevent="changePage(page)">@{{ page }}</a>
                            </li>
                            <li v-if="openingBalancePagination.current_page < openingBalancePagination.last_page">
                                <a href="#" @click.prevent="changePage(openingBalancePagination.current_page + 1)"
                                    aria-label="Next"><i class="ti ti-chevron-right"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Password Verification Modal -->
        <div class="modal fade oxo-modal" id="passwordModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:380px">
                <div class="modal-content">
                    <div class="oxo-mhead lock">
                        <span class="ico"><i class="ti ti-lock"></i></span>
                        <div style="min-width:0">
                            <h5>Verify it's you</h5>
                            <p class="text-truncate">
                                @{{ selectedOpeningBalancePayment ? customerName(selectedOpeningBalancePayment) : '' }}</p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <div class="oxo-mbody text-center">
                        <div class="oxo-lock-art"><i class="ti ti-shield-lock"></i></div>
                        <p class="mb-3" style="font-size:13px;color:#4a5d78">Enter your password to edit this
                            payment.</p>
                        <div class="oxo-pass text-start">
                            <i class="ti ti-key"></i>
                            <input type="password" class="form-control" v-model="password" placeholder="Password"
                                @keyup.enter="verifyPassword" ref="passwordInput">
                        </div>
                        <div v-if="passwordError" class="text-danger mt-2 text-start" style="font-size:12.5px"><i
                                class="ti ti-alert-circle"></i> @{{ passwordError }}</div>
                    </div>
                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="oxo-btn oxo-btn-primary" @click="verifyPassword"
                            :disabled="verifying">
                            <span v-if="verifying" class="oxo-spin"></span><i v-else class="ti ti-lock-open"></i>
                            @{{ verifying ? 'Verifying...' : 'Unlock' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Opening Balance Payment Modal -->
        <div class="modal fade oxo-modal" id="openingBalancePaymentModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:560px">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-edit"></i></span>
                        <div style="min-width:0">
                            <h5>Edit opening balance payment</h5>
                            <p class="text-truncate" v-if="selectedOpeningBalancePayment">
                                @{{ customerName(selectedOpeningBalancePayment) }}
                                <template
                                    v-if="selectedOpeningBalancePayment.customer">(@{{ selectedOpeningBalancePayment.customer.customer_code }})</template>
                            </p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <div class="oxo-mbody" v-if="selectedOpeningBalancePayment">
                        <div class="oxo-box mb-0">
                            <div class="oxo-edit-grid">
                                <div>
                                    <label>Payment date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control"
                                        v-model="selectedOpeningBalancePayment.payment_date" required>
                                </div>
                                <div>
                                    <label>Paid amount (SR) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control fw-bold"
                                        v-model.number="selectedOpeningBalancePayment.paid_amount" step="0.01"
                                        min="0" required>
                                </div>
                                <div class="full">
                                    <label>Payment mode <span class="text-danger">*</span></label>
                                    <select class="form-select" v-model="selectedOpeningBalancePayment.payment_mode"
                                        required>
                                        <option value="">Select payment mode</option>
                                        <option v-for="m in modeOptions" :key="'em' + m.value" :value="m.value">
                                            @{{ m.label }}</option>
                                    </select>
                                </div>
                                <div class="full">
                                    <label>Description</label>
                                    <textarea class="form-control" v-model="selectedOpeningBalancePayment.description" rows="2"
                                        placeholder="Optional note"></textarea>
                                </div>
                                <div class="full">
                                    <label>Confirm with your password <span class="text-danger">*</span></label>
                                    <div class="oxo-pass">
                                        <i class="ti ti-key"></i>
                                        <input type="password" class="form-control" v-model="editPassword"
                                            placeholder="Password" required @keyup.enter="updateOpeningBalancePayment">
                                    </div>
                                    <div v-if="editPasswordError" class="text-danger mt-1" style="font-size:12.5px">
                                        <i class="ti ti-alert-circle"></i> @{{ editPasswordError }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="oxo-btn oxo-btn-green" @click="updateOpeningBalancePayment"
                            :disabled="updating">
                            <span v-if="updating" class="oxo-spin"></span><i v-else class="ti ti-device-floppy"></i>
                            @{{ updating ? 'Updating...' : 'Save payment' }}
                        </button>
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
                loading: false,
                base_url: "{{ url('/') }}",
                openingBalancePaymentsList: [],
                selectedOpeningBalancePayment: null,
                search: '',
                page_length: '10',
                password: '',
                passwordError: '',
                verifying: false,
                editPassword: '',
                editPasswordError: '',
                updating: false,
                logged_user_id: '',
                openingBalancePagination: {
                    total: 0,
                    per_page: 10,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,
                searchTimer: null,
                showFilters: false,
                activePreset: '',
                employeesList: [],
                filters: {
                    start_date: '',
                    end_date: '',
                    payment_mode: '',
                    collected_by: '',
                },
                summary: {
                    payments_count: 0,
                    paid_amount: 0,
                    customers_count: 0,
                    by_mode: []
                },
                modeOptions: [{
                        value: "{{ config('constants.CASH') }}",
                        label: 'Cash',
                        icon: 'ti-cash',
                        color: '#0f9d63'
                    },
                    {
                        value: "{{ config('constants.BANK_TRANSFER_ALRAJHI') }}",
                        label: 'Transfer Alrajhi',
                        icon: 'ti-building-bank',
                        color: '#7e57c2'
                    },
                    {
                        value: "{{ config('constants.BANK_TRANSFER_SAB') }}",
                        label: 'Transfer SAB',
                        icon: 'ti-building-bank',
                        color: '#0891b2'
                    },
                    {
                        value: "{{ config('constants.POS_ALRAJHIS') }}",
                        label: 'POS Alrajhi',
                        icon: 'ti-credit-card',
                        color: '#f59e0b'
                    },
                    {
                        value: "{{ config('constants.POS_SAB') }}",
                        label: 'POS SAB',
                        icon: 'ti-credit-card',
                        color: '#1f8de8'
                    },
                ],
                datePresets: [{
                        key: 'today',
                        label: 'Today'
                    },
                    {
                        key: 'yesterday',
                        label: 'Yesterday'
                    },
                    {
                        key: 'week',
                        label: 'Last 7 days'
                    },
                    {
                        key: 'month',
                        label: 'This month'
                    },
                    {
                        key: 'lastmonth',
                        label: 'Last month'
                    },
                    {
                        key: 'year',
                        label: 'This year'
                    },
                ],
            },
            computed: {
                activeFilterCount: function() {
                    const f = this.filters;
                    return [f.start_date || f.end_date, f.payment_mode, f.collected_by].filter(Boolean).length;
                },
                activeChips: function() {
                    const f = this.filters;
                    const chips = [];
                    if (f.start_date || f.end_date) chips.push({
                        key: 'date',
                        label: (f.start_date || '…') + ' → ' + (f.end_date || '…')
                    });
                    if (f.payment_mode) chips.push({
                        key: 'payment_mode',
                        label: 'Mode: ' + this.modeLabel(f.payment_mode)
                    });
                    if (f.collected_by) {
                        const e = this.employeesList.find(x => x.id == f.collected_by);
                        chips.push({
                            key: 'collected_by',
                            label: 'Collected by: ' + (e ? e.name : f.collected_by)
                        });
                    }
                    return chips;
                },
                isActived: function() {
                    return this.openingBalancePagination.current_page;
                },
                pagesNumber: function() {
                    if (!this.openingBalancePagination.to) {
                        return [];
                    }
                    var from = this.openingBalancePagination.current_page - this.offset;
                    if (from < 1) {
                        from = 1;
                    }
                    var to = from + (this.offset * 2);
                    if (to >= this.openingBalancePagination.last_page) {
                        to = this.openingBalancePagination.last_page;
                    }
                    var pagesArray = [];
                    while (from <= to) {
                        pagesArray.push(from);
                        from++;
                    }
                    return pagesArray;
                },
            },
            methods: {
                getOpeningBalancePayments: function(page = 1) {
                    this.loading = true;
                    const url = "{{ route('opening.balance.payments') }}";

                    axios.get(url, {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            start_date: this.filters.start_date,
                            end_date: this.filters.end_date,
                            payment_mode: this.filters.payment_mode,
                            collected_by: this.filters.collected_by,
                            platform: 'web'
                        }
                    }).then((response) => {
                        if (response.data.code === 0) {
                            this.openingBalancePaymentsList = response.data.data.payments || [];
                            this.openingBalancePagination = response.data.data.pagination || this
                                .openingBalancePagination;
                            if (response.data.data.summary) this.summary = response.data.data.summary;
                        }
                        this.loading = false;
                    }).catch((error) => {
                        console.error('Error loading opening balance payments:', error);
                        Vue.$toast.error('Failed to load opening balance payments.', 'Error');
                        this.loading = false;
                    });
                },
                changePage: function(page) {
                    this.getOpeningBalancePayments(page);
                },
                // wait until typing pauses, and always search from page 1
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getOpeningBalancePayments(1), 350);
                },
                money(value) {
                    const n = parseFloat(value) || 0;
                    return n.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },
                rowNumber(index) {
                    return (this.openingBalancePagination.from || 1) + index;
                },
                customerName(p) {
                    return p && p.customer ? p.customer.customer_name : 'N/A';
                },
                initials(name) {
                    if (!name) return '?';
                    return String(name).trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
                },
                avatarColor(name) {
                    const colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    let h = 0;
                    String(name || '').split('').forEach(ch => h = (h + ch.charCodeAt(0)) % 997);
                    return colors[h % colors.length];
                },
                // stored modes vary in case ("cash" / "Cash"), so compare case-insensitively
                sameMode(a, b) {
                    return !!a && !!b && String(a).toLowerCase() === String(b).toLowerCase();
                },
                modeOpt(mode) {
                    return this.modeOptions.find(m => this.sameMode(m.value, mode)) || null;
                },
                modeLabel(mode) {
                    const o = this.modeOpt(mode);
                    return o ? o.label : (mode || 'N/A');
                },
                modeColor(mode) {
                    const o = this.modeOpt(mode);
                    return o ? o.color : '#6b7f99';
                },
                modeBg(mode) {
                    return this.modeColor(mode) + '1a';
                },
                modeIcon(mode) {
                    const o = this.modeOpt(mode);
                    return o ? o.icon : 'ti-wallet';
                },
                toggleMode(mode) {
                    const opt = this.modeOpt(mode);
                    const value = opt ? opt.value : mode;
                    this.filters.payment_mode = this.sameMode(this.filters.payment_mode, value) ? '' : value;
                    this.getOpeningBalancePayments(1);
                },
                ymd(d) {
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d
                        .getDate()).padStart(2, '0');
                },
                applyPreset(key) {
                    const now = new Date();
                    let from = new Date(now),
                        to = new Date(now);
                    if (key === 'yesterday') {
                        from.setDate(now.getDate() - 1);
                        to = new Date(from);
                    } else if (key === 'week') {
                        from.setDate(now.getDate() - 6);
                    } else if (key === 'month') {
                        from = new Date(now.getFullYear(), now.getMonth(), 1);
                    } else if (key === 'lastmonth') {
                        from = new Date(now.getFullYear(), now.getMonth() - 1, 1);
                        to = new Date(now.getFullYear(), now.getMonth(), 0);
                    } else if (key === 'year') {
                        from = new Date(now.getFullYear(), 0, 1);
                    }
                    this.filters.start_date = this.ymd(from);
                    this.filters.end_date = this.ymd(to);
                    this.activePreset = key;
                    this.getOpeningBalancePayments(1);
                },
                clearFilter(key) {
                    if (key === 'date') {
                        this.filters.start_date = '';
                        this.filters.end_date = '';
                        this.activePreset = '';
                    } else {
                        this.filters[key] = '';
                    }
                    this.getOpeningBalancePayments(1);
                },
                resetFilters() {
                    this.filters = {
                        start_date: '',
                        end_date: '',
                        payment_mode: '',
                        collected_by: '',
                    };
                    this.activePreset = '';
                    this.getOpeningBalancePayments(1);
                },
                getEmployeesList() {
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: ['salesman', 'sales_executive', 'superadmin', 'admin']
                        }
                    }).then((response) => {
                        if (response.data.code === 0) {
                            this.employeesList = response.data.data || [];
                        }
                    }).catch(() => {});
                },
                formatDate(value) {
                    if (!value) return '';
                    const date = new Date(value);
                    return date.toLocaleDateString();
                },
                formatCurrency(value) {
                    if (!value) return '0.00';
                    return parseFloat(value).toFixed(2);
                },
                selectOpeningBalancePayment: function(payment) {
                    // Create a copy to avoid mutating the original
                    this.selectedOpeningBalancePayment = JSON.parse(JSON.stringify(payment));
                    // match the stored mode ("Cash") to the dropdown value ("cash") so it shows as selected
                    const opt = this.modeOpt(this.selectedOpeningBalancePayment.payment_mode);
                    if (opt) this.selectedOpeningBalancePayment.payment_mode = opt.value;
                    this.editPassword = '';
                    this.editPasswordError = '';
                    // Format payment_date for date input
                    if (this.selectedOpeningBalancePayment.payment_date) {
                        const dateStr = this.selectedOpeningBalancePayment.payment_date;
                        this.selectedOpeningBalancePayment.payment_date = dateStr.includes(' ') ? dateStr.split(
                            ' ')[0] : dateStr;
                    } else {
                        this.selectedOpeningBalancePayment.payment_date = this.getCurrentDate();
                    }
                    this.password = '';
                    this.passwordError = '';
                    $('#passwordModal').modal('show');
                },
                verifyPassword() {
                    if (!this.password) {
                        this.passwordError = 'Password is required';
                        return;
                    }

                    this.verifying = true;
                    this.passwordError = '';

                    // Verify password for opening balance payment
                    axios.post('/admin/verify-password', {
                        password: this.password,
                        user_id: this.logged_user_id
                    }).then((response) => {
                        if (response.data.code === 0) {
                            // CLEAR SEARCH FILTER
                            this.search = '';

                            // RELOAD LIST WITHOUT FILTER
                            this.getOpeningBalancePayments(1);

                            $('#passwordModal').modal('hide');
                            $('#openingBalancePaymentModal').modal('show');
                        } else {
                            this.passwordError = response.data.message || 'Invalid password';
                        }
                        this.verifying = false;
                    }).catch((error) => {
                        this.passwordError = error.response?.data?.message || 'Invalid password';
                        this.verifying = false;
                    });
                },
                updateOpeningBalancePayment: function() {
                    if (!this.editPassword) {
                        this.editPasswordError = 'Password is required';
                        return;
                    }

                    if (!this.selectedOpeningBalancePayment.payment_date) {
                        this.editPasswordError = 'Payment date is required';
                        return;
                    }

                    if (!this.selectedOpeningBalancePayment.payment_mode) {
                        this.editPasswordError = 'Payment mode is required';
                        return;
                    }

                    //if (!this.selectedOpeningBalancePayment.paid_amount || this.selectedOpeningBalancePayment
                    //    .paid_amount <= 0) {
                    //    this.editPasswordError = 'Paid amount must be greater than 0';
                    //   return;
                    // }

                    this.updating = true;
                    this.editPasswordError = '';

                    const formData = new FormData();
                    formData.append('payment_id', this.selectedOpeningBalancePayment.id);
                    formData.append('paid_amount', this.selectedOpeningBalancePayment.paid_amount);
                    formData.append('payment_mode', this.selectedOpeningBalancePayment.payment_mode);
                    formData.append('payment_date', this.selectedOpeningBalancePayment.payment_date);
                    formData.append('description', this.selectedOpeningBalancePayment.description || '');
                    formData.append('password', this.editPassword);
                    formData.append('user_id', this.logged_user_id);

                    axios.post('/admin/update-opening-payment', formData)
                        .then((response) => {
                            if (response.data.code === 0) {
                                Vue.$toast.success('Opening balance payment updated successfully',
                                    'Success');
                                $('#openingBalancePaymentModal').modal('hide');
                                this.getOpeningBalancePayments(this.openingBalancePagination.current_page);
                                this.selectedOpeningBalancePayment = null;
                                this.editPassword = '';
                            } else {
                                this.editPasswordError = response.data.message ||
                                    'Failed to update payment';
                            }
                            this.updating = false;
                        })
                        .catch((error) => {
                            this.editPasswordError = error.response?.data?.message ||
                                'Error updating payment';
                            this.updating = false;
                        });
                },
                getCurrentDate() {
                    const today = new Date();
                    const year = today.getFullYear();
                    const month = String(today.getMonth() + 1).padStart(2, '0');
                    const day = String(today.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },
                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.user_id = user.data.id;
                        this.logged_user_id = user.data.id ?? 1;
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === "super_admin") {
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
                this.getLoggedUserInfo();
                this.getOpeningBalancePayments();
                this.getEmployeesList();
                $('#passwordModal').on('shown.bs.modal', () => {
                    if (this.$refs.passwordInput) this.$refs.passwordInput.focus();
                });
            }
        });
    </script>
@endsection
