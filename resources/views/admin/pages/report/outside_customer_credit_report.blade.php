@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    <style>
        .oxcr-head-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .oxcr-export {
            display: flex;
            gap: 6px;
        }

        .oxcr-export .oxo-btn i {
            font-size: 16px;
        }

        .oxcr-sort {
            height: 34px;
            border-radius: 10px;
            border: 1px solid var(--oxo-border);
            padding: 0 6px;
            font-size: 12.5px;
            color: #34465f;
            background: #fff;
        }

        .oxcr-bal {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .oxcr-bal b {
            font-size: 13.5px;
            font-weight: 800;
            color: #e11d48;
            white-space: nowrap;
        }

        .oxcr-bar {
            width: 120px;
            height: 5px;
            border-radius: 5px;
            background: #f3e1e7;
            overflow: hidden;
        }

        .oxcr-bar span {
            display: block;
            height: 100%;
            border-radius: 5px;
            background: linear-gradient(90deg, #fb7185, #e11d48);
        }

        .oxcr-share {
            font-size: 11px;
            color: var(--oxo-muted);
        }

        .oxcr-code {
            display: inline-flex;
            padding: 2px 7px;
            border-radius: 7px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--oxo-water);
            background: #eaf4fe;
        }

        .oxcr-phone {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #34465f;
        }

        .oxcr-phone i {
            color: #0f9d63;
        }

        .oxcr-phone:hover {
            color: var(--oxo-brand);
        }

        .oxcr-rank {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 22px;
            height: 22px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, #f59e0b, #fbbf24);
        }

        @media (max-width: 575.98px) {
            .oxcr-export {
                width: 100%;
            }

            .oxcr-export .oxo-btn {
                flex: 1;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="oxcr-head-row">
                        <div>
                            <h4 class="page-title">Customer Credit Report</h4>
                            <p class="oxo-sub">Outside-salesman customers who still owe money.</p>
                        </div>
                        <div class="oxcr-export">
                            <button type="button" class="oxo-btn oxo-btn-light" @click="exportToPDF()"><i
                                    class="ti ti-file-type-pdf text-danger"></i>PDF</button>
                            <button type="button" class="oxo-btn oxo-btn-light" @click="exportToExcel()"><i
                                    class="ti ti-file-type-xls text-success"></i>Excel</button>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#e11d48">
                        <span class="oxo-stat-ico"><i class="ti ti-coin"></i></span>
                        <div><span>Total credit</span><b>SR @{{ money(summary.total_credit) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8;animation-delay:50ms">
                        <span class="oxo-stat-ico"><i class="ti ti-users"></i></span>
                        <div><span>Customers owing</span><b>@{{ (summary.customers_count || 0).toLocaleString() }}</b>
                        </div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:100ms">
                        <span class="oxo-stat-ico"><i class="ti ti-chart-bar"></i></span>
                        <div><span>Average per customer</span><b>SR @{{ money(summary.average_credit) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#f59e0b;animation-delay:150ms">
                        <span class="oxo-stat-ico"><i class="ti ti-trending-up"></i></span>
                        <div><span>Highest balance</span><b>SR @{{ money(summary.highest_credit) }}</b></div>
                    </div>
                </div>

                <!-- List -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search name, code or phone..." v-model="search"
                                @input="onSearchInput" autocomplete="off">
                            <button type="button" class="clear" v-if="search"
                                @click="search = ''; getCustomerCreditReport(1)" aria-label="Clear search"><i
                                    class="ti ti-x"></i></button>
                        </div>

                        <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                            @click="showFilters = !showFilters">
                            <i class="ti ti-adjustments-horizontal"></i>Filters
                            <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                        </button>

                        <div class="oxo-toolbar-end">
                            <span>Sort</span>
                            <select class="oxcr-sort" v-model="sort" @change="getCustomerCreditReport(1)"
                                aria-label="Sort">
                                <option value="balance_desc">Highest balance</option>
                                <option value="balance_asc">Lowest balance</option>
                                <option value="name">Name A–Z</option>
                                <option value="code">Code</option>
                            </select>
                            <span>Rows</span>
                            <select v-model="page_length" @change="getCustomerCreditReport(1)"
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
                            <span>Minimum balance:</span>
                            <button type="button" v-for="m in minPresets" :key="'mp' + m"
                                :class="{ active: String(filter_min_balance) === String(m) }"
                                @click="setMinBalance(m)">SR @{{ m }}+</button>
                        </div>
                        <div class="oxo-filter-grid">
                            <div>
                                <label>Customer name</label>
                                <input class="form-control" type="text" v-model="filter_customer_name"
                                    placeholder="Customer name">
                            </div>
                            <div>
                                <label>Customer code</label>
                                <input class="form-control" type="text" v-model="filter_customer_code"
                                    placeholder="Customer code">
                            </div>
                            <div>
                                <label>Salesman</label>
                                <select class="form-select" v-model="filter_employee_id">
                                    <option value="">All salesmen</option>
                                    <option v-for="employee in employeesList" :key="employee.id"
                                        :value="employee.id">@{{ employee.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label>Minimum balance (SR)</label>
                                <input class="form-control" type="number" min="0" step="any"
                                    v-model="filter_min_balance" placeholder="Any">
                            </div>
                            <div class="oxo-filter-actions">
                                <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilter()"><i
                                        class="ti ti-reload"></i>Reset</button>
                                <button type="button" class="oxo-btn oxo-btn-primary"
                                    @click="getCustomerCreditReport(1)"><i class="ti ti-filter"></i>Apply</button>
                            </div>
                        </div>
                    </div>

                    <!-- Active filter chips -->
                    <div class="oxo-chips" v-if="activeChips.length">
                        <span class="oxo-chip" v-for="c in activeChips" :key="c.key">
                            @{{ c.label }}
                            <button type="button" @click="clearFilter(c.key)" aria-label="Remove filter"><i
                                    class="ti ti-x"></i></button>
                        </span>
                        <button type="button" class="oxo-chip-clear" @click="resetFilter()">Clear all</button>
                    </div>

                    <!-- Desktop table -->
                    <div class="oxo-table-wrap">
                        <table class="oxo-table" id="customer_credit_report">
                            <thead>
                                <tr>
                                    <th style="width:44px">#</th>
                                    <th>Customer</th>
                                    <th>Code</th>
                                    <th>Phone</th>
                                    <th class="text-end">Credit balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading && !customerList.length">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td colspan="5">
                                            <div class="oxo-skel"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!customerList || !customerList.length">
                                    <td colspan="5">
                                        <div class="oxo-empty"><i class="ti ti-mood-happy"></i>No customers with a
                                            credit balance</div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(customer, index) in customerList" :key="customer.id"
                                    :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                    <td class="oxo-num">
                                        <span class="oxcr-rank"
                                            v-if="sort === 'balance_desc' && rowNumber(index) <= 3">@{{ rowNumber(index) }}</span>
                                        <template v-else>@{{ rowNumber(index) }}</template>
                                    </td>
                                    <td>
                                        <div class="oxo-cust">
                                            <span class="av"
                                                :style="{ '--c': avatarColor(customer.customer_name) }">@{{ initials(customer.customer_name) }}</span>
                                            <span>@{{ customer.customer_name || '-' }}</span>
                                        </div>
                                    </td>
                                    <td><span class="oxcr-code">@{{ customer.customer_code || '-' }}</span></td>
                                    <td>
                                        <a v-if="customer.phone_number" :href="'tel:' + customer.phone_number"
                                            class="oxcr-phone"><i class="ti ti-phone"></i>@{{ customer.phone_number }}</a>
                                        <span v-else class="text-muted">-</span>
                                    </td>
                                    <td>
                                        <div class="oxcr-bal">
                                            <b>SR @{{ money(customer.balance_amount) }}</b>
                                            <div class="oxcr-bar"><span
                                                    :style="{ width: barPct(customer.balance_amount) + '%' }"></span>
                                            </div>
                                            <span class="oxcr-share">@{{ sharePct(customer.balance_amount) }}% of
                                                total</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxo-cards">
                        <div class="oxo-empty" v-if="!loading && (!customerList || !customerList.length)">
                            <i class="ti ti-mood-happy"></i>No customers with a credit balance
                        </div>
                        <div class="oxo-card" v-for="(customer, index) in customerList" :key="'m' + customer.id"
                            :style="{ animationDelay: (index * 20) + 'ms' }">
                            <div class="oxo-card-top">
                                <div class="oxo-order">
                                    <b style="color:#14233a">@{{ customer.customer_name || '-' }}</b>
                                    <small>@{{ customer.customer_code }} <template
                                            v-if="customer.phone_number">· <a :href="'tel:' + customer.phone_number"
                                                class="oxcr-phone">@{{ customer.phone_number }}</a></template></small>
                                </div>
                                <b class="text-danger" style="white-space:nowrap">SR
                                    @{{ money(customer.balance_amount) }}</b>
                            </div>
                            <div class="oxcr-bar" style="width:100%"><span
                                    :style="{ width: barPct(customer.balance_amount) + '%' }"></span></div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="oxo-foot" v-if="pagination && pagination.total">
                        <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                            <b>@{{ pagination.total }}</b> customers</span>
                        <ul class="oxo-pager" aria-label="pagination" v-if="pagination.last_page > 1">
                            <li v-if="pagination.current_page > 1">
                                <a href="#" @click.prevent="changePage(pagination.current_page - 1)"
                                    aria-label="Previous"><i class="ti ti-chevron-left"></i></a>
                            </li>
                            <li v-for="page in pagesNumber" :key="'p' + page" :class="{ active: page == isActived }">
                                <a href="#" @click.prevent="changePage(page)">@{{ page }}</a>
                            </li>
                            <li v-if="pagination.current_page < pagination.last_page">
                                <a href="#" @click.prevent="changePage(pagination.current_page + 1)"
                                    aria-label="Next"><i class="ti ti-chevron-right"></i></a>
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
        var app = new Vue({
            el: '#app',
            data: {
                loading: false,
                base_url: "{{ url('/') }}",
                customerList: [],
                totalCreditAmount: 0,
                filter_customer_name: '',
                filter_customer_code: '',
                filter_employee_id: '',
                filter_min_balance: '',
                minPresets: [100, 250, 500, 1000],
                employeesList: [],
                search: '',
                searchTimer: null,
                showFilters: false,
                sort: 'balance_desc',
                page_length: '10',
                summary: {
                    customers_count: 0,
                    total_credit: 0,
                    average_credit: 0,
                    highest_credit: 0
                },
                pagination: {
                    total: 0,
                    per_page: 10,
                    from: 1,
                    to: 0,
                    current_page: 1
                },
                offset: 4,
            },

            computed: {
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
                grandTotalCredit() {
                    return this.totalCreditAmount || 0;
                },
                activeFilterCount() {
                    return [this.filter_customer_name, this.filter_customer_code, this.filter_employee_id, this
                        .filter_min_balance
                    ].filter(v => v !== '' && v !== null).length;
                },
                activeChips() {
                    const chips = [];
                    if (this.filter_customer_name) chips.push({
                        key: 'filter_customer_name',
                        label: 'Name: ' + this.filter_customer_name
                    });
                    if (this.filter_customer_code) chips.push({
                        key: 'filter_customer_code',
                        label: 'Code: ' + this.filter_customer_code
                    });
                    if (this.filter_employee_id) {
                        const e = this.employeesList.find(x => x.id == this.filter_employee_id);
                        chips.push({
                            key: 'filter_employee_id',
                            label: 'Salesman: ' + (e ? e.name : this.filter_employee_id)
                        });
                    }
                    if (this.filter_min_balance !== '' && this.filter_min_balance !== null) chips.push({
                        key: 'filter_min_balance',
                        label: 'Balance ≥ SR ' + this.filter_min_balance
                    });
                    return chips;
                },
            },

            methods: {
                formatCurrency(value) {
                    if (!value) return '0.00';
                    return parseFloat(value).toFixed(2);
                },
                money(value) {
                    const n = parseFloat(value) || 0;
                    return n.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },
                rowNumber(index) {
                    return (this.pagination.from || 1) + index;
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
                barPct(v) {
                    const max = parseFloat(this.summary.highest_credit) || 0;
                    if (!max) return 0;
                    return Math.max(3, Math.min(100, ((parseFloat(v) || 0) / max) * 100));
                },
                sharePct(v) {
                    const total = parseFloat(this.summary.total_credit) || 0;
                    if (!total) return '0.0';
                    return (((parseFloat(v) || 0) / total) * 100).toFixed(1);
                },

                changePage: function(page) {
                    this.getCustomerCreditReport(page);
                },
                // wait until typing pauses, and always search from page 1
                onSearchInput() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getCustomerCreditReport(1), 350);
                },
                setMinBalance(v) {
                    this.filter_min_balance = String(this.filter_min_balance) === String(v) ? '' : v;
                    this.getCustomerCreditReport(1);
                },
                clearFilter(key) {
                    this[key] = '';
                    this.getCustomerCreditReport(1);
                },

                getCustomerCreditReport: function(page = 1) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    const url = "{{ route('outside-customer-credit-report.list') }}";

                    axios.post(url, {
                        page: page,
                        page_length: this.page_length,
                        customer_name: this.filter_customer_name,
                        customer_code: this.filter_customer_code,
                        employee_id: this.filter_employee_id,
                        search: this.search,
                        min_balance: this.filter_min_balance,
                        sort: this.sort,
                    }).then(response => {
                        if (response.data.code == 0 || response.data.data) {
                            const d = response.data.data;
                            this.customerList = (d && d.data) || d || [];
                            this.pagination = response.data.pagination || {
                                total: this.customerList.length,
                                per_page: this.page_length,
                                current_page: 1,
                                last_page: 1
                            };
                            this.totalCreditAmount = response.data.total_credit_amount || 0;
                            if (response.data.summary) this.summary = response.data.summary;
                        } else {
                            Vue.$toast.error(response.data.message ||
                                'Failed to load customer credit report', 'Error Alert');
                        }
                        this.loading = false;
                    }).catch(error => {
                        console.log("Error:", error);
                        Vue.$toast.error('Failed to load customer credit report', 'Error Alert');
                        this.loading = false;
                    });
                },

                resetFilter() {
                    this.filter_customer_name = '';
                    this.filter_customer_code = '';
                    this.filter_employee_id = '';
                    this.filter_min_balance = '';
                    this.search = '';
                    this.getCustomerCreditReport(1);
                },

                exportQuery() {
                    return "?customer_name=" + encodeURIComponent(this.filter_customer_name || '') +
                        "&customer_code=" + encodeURIComponent(this.filter_customer_code || '') +
                        "&employee_id=" + encodeURIComponent(this.filter_employee_id || '');
                },
                exportToPDF() {
                    window.open("{{ route('outside-customer-credit-report-export-to-pdf') }}" + this.exportQuery(),
                        '_self');
                },
                exportToExcel() {
                    window.open("{{ route('outside-customer-credit-report-export-to-excel') }}" + this.exportQuery(),
                        '_self');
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
                        const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                        $('#user_image').attr('src', userImage ? this.base_url + '/storage/' + userImage : defaultImg);
                        $('#user_image_header').attr('src', userImage ? this.base_url + '/storage/' + userImage :
                            defaultImg);
                    }
                },

                getEmployeesList() {
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: ['outside_salesman']
                        }
                    }).then((response) => {
                        if (response.data.code === 0) {
                            this.employeesList = response.data.data || [];
                        }
                    }).catch((error) => {
                        console.error('Error loading employees:', error);
                    });
                },

                getEmployeeType(userType) {
                    const types = {
                        'salesman': 'Salesman',
                        'sales_man': 'Salesman',
                        'sales_executive': 'Sales Executive',
                        'outside_salesman': 'Outside Salesman',
                    };
                    return types[userType] || userType;
                },
            },

            mounted() {
                this.getLoggedUserInfo();
                this.getEmployeesList();
                this.getCustomerCreditReport();
            }
        });
    </script>
@endsection
