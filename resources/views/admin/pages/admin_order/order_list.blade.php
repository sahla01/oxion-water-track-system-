@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    {{-- Page-only tweaks (oxl-). Must stay outside #app: Vue drops <style> tags inside its root. --}}
    <style>
        .oxl .oxo-stats {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }

        .oxl .oxo-filter-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr)) auto;
        }

        .oxl .oxo-seg .n {
            margin-left: 4px;
            font-size: 10.5px;
            opacity: .7;
        }

        .oxl-ostatus {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: capitalize;
            color: #5b6b82;
            background: #eef2f7;
        }

        .oxl-ostatus i {
            font-size: 13px;
        }

        .oxl-ostatus.delivered {
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxl-ostatus.requested {
            color: #1f8de8;
            background: #e8f3fd;
        }

        .oxl-ostatus.rejected {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxl-ostatus.draft {
            color: #b7791f;
            background: #fff6e0;
        }

        .oxl-sub {
            display: block;
            font-size: 11.5px;
            color: var(--oxo-muted);
            font-weight: 500;
        }

        .oxl-sm {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 12.5px;
            color: #4a5d78;
        }

        .oxl-sm i {
            color: #a0afc2;
        }

        .oxl-refund {
            text-align: right;
            line-height: 1.25;
        }

        .oxl-refund b {
            display: block;
            color: #c2410c;
            font-size: 13px;
        }

        .oxl-refund small {
            color: var(--oxo-muted);
            font-size: 11px;
        }

        .oxl-order-link {
            border: 0;
            background: none;
            padding: 0;
            text-align: left;
        }

        .oxl-order-link:hover b {
            text-decoration: underline;
        }

        .oxl-view {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            border: 1px solid #e3eaf3;
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: all .15s;
        }

        .oxl-view:hover {
            color: #c2185b;
            border-color: rgba(194, 24, 91, .35);
            background: #fff4f8;
        }

        .oxl-pays {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        @media (max-width: 1399.98px) {
            .oxl .oxo-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1199.98px) {
            .oxl .oxo-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .oxl .oxo-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .oxl .oxo-filter-grid {
                grid-template-columns: 1fr 1fr;
            }

            .oxl .oxo-seg {
                overflow-x: auto;
                max-width: 100%;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo oxl">

                <!-- Page Header -->
                <div class="page-header">
                    <h4 class="page-title">Order List</h4>
                    <p class="oxo-sub">All orders with their payment and refund position. Click an order to see its
                        items.</p>
                </div>

                <!-- Totals across all orders matching the filters -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                        <span class="oxo-stat-ico"><i class="ti ti-receipt"></i></span>
                        <div><span>Orders</span><b>@{{ (summary.orders_count || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:40ms">
                        <span class="oxo-stat-ico"><i class="ti ti-droplet"></i></span>
                        <div><span>Quantity</span><b>@{{ (summary.total_quantity || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#14233a;animation-delay:80ms">
                        <span class="oxo-stat-ico"><i class="ti ti-sum"></i></span>
                        <div><span>Order value</span><b>SR @{{ money(summary.total_amount) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:120ms">
                        <span class="oxo-stat-ico"><i class="ti ti-cash"></i></span>
                        <div><span>Collected</span><b>SR @{{ money(summary.paid_amount) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#e11d48;animation-delay:160ms">
                        <span class="oxo-stat-ico"><i class="ti ti-alert-circle"></i></span>
                        <div><span>Outstanding</span><b>SR @{{ money(summary.balance_amount) }}</b></div>
                    </div>
                </div>

                <!-- List -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search order no, customer or salesman..." v-model="search"
                                @input="onSearchInput" autocomplete="off" spellcheck="false">
                            <button type="button" class="clear" v-if="search" @click="search = ''; getAdminOrderList(1)"
                                aria-label="Clear search"><i class="ti ti-x"></i></button>
                        </div>

                        <div class="oxo-seg" role="tablist" aria-label="Order status">
                            <button type="button" v-for="s in statusTabs" :key="'st' + s.key"
                                :class="{ active: filters.order_status === s.key }" @click="setStatus(s.key)">
                                <i v-if="s.icon" :class="'ti ' + s.icon"></i>@{{ s.label }}
                            </button>
                        </div>

                        <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                            @click="showFilters = !showFilters">
                            <i class="ti ti-adjustments-horizontal"></i>Filters
                            <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                        </button>

                        <div class="oxo-toolbar-end">
                            <span>Rows</span>
                            <select v-model="page_length" @change="getAdminOrderList(1)" aria-label="Rows per page">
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
                            <span>Order date:</span>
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
                                <label>Salesman</label>
                                <select class="form-select" v-model="filters.delivered_by">
                                    <option value="">Anyone</option>
                                    <option v-for="employee in employeesList" :key="'db' + employee.id"
                                        :value="employee.id">@{{ employee.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label>Payment status</label>
                                <select class="form-select" v-model="filters.payment_status">
                                    <option value="">All</option>
                                    <option value="Paid">Paid</option>
                                    <option value="Partial">Partial</option>
                                    <option value="none">Unpaid / no status</option>
                                </select>
                            </div>
                            <div>
                                <label>Balance</label>
                                <select class="form-select" v-model="filters.balance">
                                    <option value="">All</option>
                                    <option value="due">Has balance</option>
                                    <option value="settled">Settled</option>
                                </select>
                            </div>
                            <div class="oxo-filter-actions">
                                <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilters"><i
                                        class="ti ti-reload"></i>Reset</button>
                                <button type="button" class="oxo-btn oxo-btn-primary" @click="getAdminOrderList(1)"><i
                                        class="ti ti-filter"></i>Apply</button>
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
                        <button type="button" class="oxo-chip-clear" @click="resetFilters">Clear all</button>
                    </div>

                    <!-- Desktop table -->
                    <div class="oxo-table-wrap">
                        <table class="oxo-table" id="lead_tag_list">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Salesman</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">Paid</th>
                                    <th class="text-end">Refunds</th>
                                    <th class="text-end">Balance</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading && !adminOrderList.length">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td colspan="11">
                                            <div class="oxo-skel"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!adminOrderList || !adminOrderList.length">
                                    <td colspan="11">
                                        <div class="oxo-empty"><i class="ti ti-receipt-off"></i>No orders found</div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in adminOrderList" :key="data.id"
                                    :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                    <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <button type="button" class="oxo-order oxl-order-link"
                                            @click="showAdminOrderListModal(data)">
                                            <b>@{{ data.order_no }}</b>
                                            <small>@{{ formatDate(data.order_date) }}</small>
                                        </button>
                                    </td>
                                    <td>
                                        <div class="oxo-cust">
                                            <span class="av"
                                                :style="{ '--c': avatarColor(customerName(data)) }">@{{ initials(customerName(data)) }}</span>
                                            <span :title="customerName(data)">@{{ customerName(data) }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="oxl-sm"><i class="ti ti-user"></i>@{{ salesmanName(data) }}</span>
                                    </td>
                                    <td class="text-end fw-semibold">@{{ data.total_quantity || 0 }}</td>
                                    <td class="oxo-money">@{{ money(data.total_amount) }}</td>
                                    <td class="oxo-money" :class="Number(data.paid_amount) > 0 ? 'paid' : 'zero'">
                                        @{{ money(data.paid_amount) }}
                                        <div class="oxo-paybar ms-auto"
                                            :style="{ '--c': paidPct(data) >= 100 ? '#0f9d63' : '#f59e0b' }">
                                            <span :style="{ width: paidPct(data) + '%' }"></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxl-refund" v-if="hasRefund(data)">
                                            <b>@{{ money(data.total_refunded_amount) }}</b>
                                            <small v-if="Number(data.total_refund_from_order_balance) > 0">from
                                                bal. @{{ money(data.total_refund_from_order_balance) }}</small>
                                        </div>
                                        <div class="oxo-money zero" v-else>—</div>
                                    </td>
                                    <td class="oxo-money" :class="Number(data.balance_amount) > 0 ? 'due' : 'zero'">
                                        @{{ money(data.balance_amount) }}</td>
                                    <td>
                                        <span class="oxl-ostatus" :class="data.order_status">
                                            <i :class="'ti ' + statusIcon(data.order_status)"></i>@{{ statusLabel(data.order_status) }}
                                        </span>
                                        <span class="oxl-sub" v-if="data.payment_status">@{{ data.payment_status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="oxl-view" @click="showAdminOrderListModal(data)"
                                            title="View items" aria-label="View items"><i class="ti ti-eye"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxo-cards">
                        <div class="oxo-empty" v-if="!loading && (!adminOrderList || !adminOrderList.length)">
                            <i class="ti ti-receipt-off"></i>No orders found
                        </div>
                        <div class="oxo-card" v-for="(data, index) in adminOrderList" :key="'m' + data.id"
                            :style="{ animationDelay: (index * 20) + 'ms' }">
                            <div class="oxo-card-top">
                                <div class="oxo-order">
                                    <b>@{{ data.order_no }}</b>
                                    <small>@{{ formatDate(data.order_date) }} · @{{ customerName(data) }}</small>
                                    <small><i class="ti ti-user"></i> @{{ salesmanName(data) }} · Qty
                                        @{{ data.total_quantity || 0 }}</small>
                                </div>
                                <span class="oxl-ostatus" :class="data.order_status">@{{ statusLabel(data.order_status) }}</span>
                            </div>
                            <div class="oxo-card-amounts">
                                <div><small>Amount</small><b>@{{ money(data.total_amount) }}</b></div>
                                <div><small>Paid</small><b class="text-success">@{{ money(data.paid_amount) }}</b></div>
                                <div><small>Balance</small><b
                                        :class="Number(data.balance_amount) > 0 ? 'text-danger' : ''">@{{ money(data.balance_amount) }}</b>
                                </div>
                            </div>
                            <button type="button" class="oxo-edit" @click="showAdminOrderListModal(data)">
                                <i class="ti ti-eye"></i>View items
                            </button>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="oxo-foot" v-if="pagination.total">
                        <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                            <b>@{{ pagination.total }}</b> orders</span>
                        <ul class="oxo-pager" aria-label="pagination">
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

        <!-- Order details modal -->
        <div class="modal fade oxo-modal" id="order_list" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-receipt"></i></span>
                        <div style="min-width:0">
                            <h5>Order @{{ selectedAdminOrder ? selectedAdminOrder.order_no : '' }}</h5>
                            <p class="text-truncate">
                                @{{ selectedAdminOrder ? customerName(selectedAdminOrder) : '' }}
                                <template v-if="selectedAdminOrder && selectedAdminOrder.order_date"> ·
                                    @{{ formatDate(selectedAdminOrder.order_date) }}</template>
                                <template v-if="selectedAdminOrder"> · @{{ salesmanName(selectedAdminOrder) }}</template>
                            </p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <div class="oxo-mbody">
                        <template v-if="selectedAdminOrder">
                            <div class="oxo-totals mb-2">
                                <div class="oxo-total"><small>Order total</small><b>SR
                                        @{{ money(selectedAdminOrder.total_amount) }}</b></div>
                                <div class="oxo-total paid"><small>Paid</small><b>SR
                                        @{{ money(selectedAdminOrder.paid_amount) }}</b></div>
                                <div class="oxo-total" :class="{ due: Number(selectedAdminOrder.balance_amount) > 0 }">
                                    <small>Balance</small><b>SR @{{ money(selectedAdminOrder.balance_amount) }}</b>
                                </div>
                            </div>

                            <div class="oxo-box" style="--c:#1f8de8">
                                <div class="oxo-box-head">
                                    <h6><i class="ti ti-package"></i>Items
                                        (@{{ (selectedAdminOrder.order_items || []).length }})</h6>
                                </div>
                                <div class="table-responsive">
                                    <table class="oxo-mini">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th class="r">Qty</th>
                                                <th class="r">Free</th>
                                                <th class="r">Price</th>
                                                <th class="r">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="item in selectedAdminOrder.order_items" :key="item.id">
                                                <td>@{{ item.product ? item.product.product_name : 'N/A' }}</td>
                                                <td class="r">@{{ item.quantity }}</td>
                                                <td class="r">@{{ item.free_quantity || 0 }}</td>
                                                <td class="r">@{{ money(item.price) }}</td>
                                                <td class="r"><b>@{{ money(item.total) }}</b></td>
                                            </tr>
                                            <tr v-if="!(selectedAdminOrder.order_items || []).length">
                                                <td colspan="5" class="text-center text-muted">No items</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="oxo-box mt-2" style="--c:#0f9d63"
                                v-if="(selectedAdminOrder.payments || []).length">
                                <div class="oxo-box-head">
                                    <h6><i class="ti ti-cash"></i>Payments
                                        (@{{ selectedAdminOrder.payments.length }})</h6>
                                </div>
                                <div class="oxl-pays">
                                    <span class="oxo-mode-tag" v-for="p in selectedAdminOrder.payments"
                                        :key="'pay' + p.id">
                                        <i class="ti ti-wallet"></i>@{{ p.payment_mode || 'N/A' }} ·
                                        @{{ money(p.paid_amount) }}
                                        <template v-if="p.payment_date"> · @{{ formatDate(p.payment_date) }}</template>
                                    </span>
                                </div>
                            </div>

                            <div class="oxo-box mt-2" style="--c:#c2410c" v-if="hasRefund(selectedAdminOrder)">
                                <div class="oxo-box-head">
                                    <h6><i class="ti ti-receipt-refund"></i>Refunds</h6>
                                </div>
                                <div class="oxl-pays">
                                    <span class="oxo-mode-tag">Refunded ·
                                        @{{ money(selectedAdminOrder.total_refunded_amount) }}</span>
                                    <span class="oxo-mode-tag">From order balance ·
                                        @{{ money(selectedAdminOrder.total_refund_from_order_balance) }}</span>
                                </div>
                            </div>
                        </template>
                        <p v-else class="text-muted mb-0">No order data available.</p>
                    </div>
                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Close</button>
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

                adminOrderList: [],
                selectedAdminOrder: '',
                employeesList: [],
                search: '',
                page_length: '25',
                searchTimer: null,

                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,

                showFilters: false,
                activePreset: '',
                filters: {
                    start_date: '',
                    end_date: '',
                    order_status: '',
                    payment_status: '',
                    balance: '',
                    delivered_by: '',
                },
                summary: {
                    orders_count: 0,
                    total_quantity: 0,
                    total_amount: 0,
                    paid_amount: 0,
                    refunded_amount: 0,
                    balance_amount: 0
                },
                statusTabs: [{
                        key: '',
                        label: 'All',
                        icon: ''
                    },
                    {
                        key: 'delivered',
                        label: 'Delivered',
                        icon: 'ti-truck-delivery'
                    },
                    {
                        key: 'requested',
                        label: 'Requested',
                        icon: 'ti-clock'
                    },
                    {
                        key: 'rejected',
                        label: 'Rejected',
                        icon: 'ti-ban'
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
                ],
            },

            computed: {
                activeFilterCount: function() {
                    const f = this.filters;
                    return [f.start_date || f.end_date, f.payment_status, f.balance, f.delivered_by].filter(Boolean)
                        .length;
                },
                activeChips: function() {
                    const f = this.filters;
                    const chips = [];
                    if (f.start_date || f.end_date) chips.push({
                        key: 'date',
                        label: (f.start_date || '…') + ' → ' + (f.end_date || '…')
                    });
                    if (f.delivered_by) {
                        const e = this.employeesList.find(x => x.id == f.delivered_by);
                        chips.push({
                            key: 'delivered_by',
                            label: 'Salesman: ' + (e ? e.name : f.delivered_by)
                        });
                    }
                    if (f.payment_status) chips.push({
                        key: 'payment_status',
                        label: 'Payment: ' + (f.payment_status === 'none' ? 'Unpaid / no status' : f
                            .payment_status)
                    });
                    if (f.balance) chips.push({
                        key: 'balance',
                        label: f.balance === 'due' ? 'Has balance' : 'Settled'
                    });
                    return chips;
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
            },

            methods: {
                getAdminOrderList: function(page = 1) {
                    this.loading = true;
                    axios.get("{{ route('admin-order.list') }}", {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            start_date: this.filters.start_date,
                            end_date: this.filters.end_date,
                            order_status: this.filters.order_status,
                            payment_status: this.filters.payment_status,
                            balance: this.filters.balance,
                            delivered_by: this.filters.delivered_by,
                        }
                    }).then((response) => {
                        const d = response.data.data || {};
                        this.adminOrderList = d.admin_order || [];
                        this.pagination = d.pagination || this.pagination;
                        if (d.summary) this.summary = d.summary;
                        this.loading = false;
                    }).catch((error) => {
                        console.error('Error fetching orders:', error);
                        Vue.$toast && Vue.$toast.error('Failed to load orders.', 'Error');
                        this.loading = false;
                    });
                },
                // wait until typing pauses, and always search from page 1
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getAdminOrderList(1), 350);
                },
                changePage: function(page) {
                    this.getAdminOrderList(page);
                },
                setStatus(key) {
                    this.filters.order_status = key;
                    this.getAdminOrderList(1);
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
                    }
                    this.filters.start_date = this.ymd(from);
                    this.filters.end_date = this.ymd(to);
                    this.activePreset = key;
                    this.getAdminOrderList(1);
                },
                clearFilter(key) {
                    if (key === 'date') {
                        this.filters.start_date = '';
                        this.filters.end_date = '';
                        this.activePreset = '';
                    } else {
                        this.filters[key] = '';
                    }
                    this.getAdminOrderList(1);
                },
                resetFilters() {
                    this.filters = {
                        start_date: '',
                        end_date: '',
                        order_status: this.filters.order_status,
                        payment_status: '',
                        balance: '',
                        delivered_by: '',
                    };
                    this.activePreset = '';
                    this.getAdminOrderList(1);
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
                customerName(order) {
                    return order && order.customer ? order.customer.customer_name : 'N/A';
                },
                salesmanName(order) {
                    return order && order.delivery_by ? order.delivery_by.name : '-';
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
                paidPct(order) {
                    const total = parseFloat(order.total_amount) || 0;
                    if (!total) return 0;
                    return Math.min(100, ((parseFloat(order.paid_amount) || 0) / total) * 100);
                },
                hasRefund(order) {
                    return Number(order.total_refunded_amount) > 0 || Number(order.total_refund_from_order_balance) >
                        0;
                },
                statusLabel(status) {
                    if (!status) return 'N/A';
                    return String(status).replace(/_/g, ' ');
                },
                statusIcon(status) {
                    const icons = {
                        delivered: 'ti-circle-check',
                        requested: 'ti-clock',
                        rejected: 'ti-circle-x',
                        draft: 'ti-pencil'
                    };
                    return icons[status] || 'ti-point';
                },
                formatDate(value) {
                    if (!value) return '';
                    return new Date(value).toLocaleDateString();
                },
                showAdminOrderListModal(data) {
                    if (data && data.id > 0) {
                        this.selectedAdminOrder = data;
                        $('#order_list').modal('show');
                    }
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
                    }).catch((error) => {
                        console.error('Error loading employees:', error);
                    });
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
                this.getAdminOrderList();
                this.getLoggedUserInfo();
                this.getEmployeesList();
            }
        });
    </script>
@endsection
