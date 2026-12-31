@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo">

                <!-- Page Header -->
                <div class="page-header">
                    <h4 class="page-title">Order Payments</h4>
                    <p class="oxo-sub">Review delivered orders and correct how they were paid. Edits require your
                        password.</p>
                </div>

                <!-- Totals across all orders matching the filters -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                        <span class="oxo-stat-ico"><i class="ti ti-receipt"></i></span>
                        <div><span>Total orders</span><b>@{{ (summary.orders_count || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#14233a;animation-delay:50ms">
                        <span class="oxo-stat-ico"><i class="ti ti-sum"></i></span>
                        <div><span>Order value</span><b>SR @{{ money(summary.total_amount) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:100ms">
                        <span class="oxo-stat-ico"><i class="ti ti-cash"></i></span>
                        <div><span>Collected</span><b>SR @{{ money(summary.paid_amount) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#e11d48;animation-delay:150ms">
                        <span class="oxo-stat-ico"><i class="ti ti-alert-circle"></i></span>
                        <div><span>Outstanding</span><b>SR @{{ money(summary.balance_amount) }}</b></div>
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
                            <input type="text" placeholder="Search order no or customer..." v-model="search"
                                @input="onSearchInput" autocomplete="off" autocorrect="off" autocapitalize="off"
                                spellcheck="false">
                            <button type="button" class="clear" v-if="search" @click="search = ''; getOrderList(1)"
                                aria-label="Clear search"><i class="ti ti-x"></i></button>
                        </div>

                        <div class="oxo-seg" role="tablist" aria-label="Balance">
                            <button type="button" :class="{ active: filters.balance === '' }"
                                @click="setBalance('')">All</button>
                            <button type="button" :class="{ active: filters.balance === 'due' }"
                                @click="setBalance('due')"><i class="ti ti-alert-circle"></i>Has balance</button>
                            <button type="button" :class="{ active: filters.balance === 'settled' }"
                                @click="setBalance('settled')"><i class="ti ti-circle-check"></i>Settled</button>
                        </div>

                        <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                            @click="showFilters = !showFilters">
                            <i class="ti ti-adjustments-horizontal"></i>Filters
                            <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                        </button>

                        <div class="oxo-toolbar-end">
                            <span>Rows</span>
                            <select v-model="page_length" @change="getOrderList(1)" aria-label="Rows per page">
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
                                <label>Payment status</label>
                                <select class="form-select" v-model="filters.payment_status">
                                    <option value="">All statuses</option>
                                    <option value="Paid">Paid</option>
                                    <option value="Partial">Partial</option>
                                    <option value="none">No status</option>
                                </select>
                            </div>
                            <div>
                                <label>Delivered by</label>
                                <select class="form-select" v-model="filters.delivered_by">
                                    <option value="">Anyone</option>
                                    <option v-for="employee in employeesList" :key="'db' + employee.id"
                                        :value="employee.id">@{{ employee.name }}</option>
                                </select>
                            </div>
                            <div class="oxo-filter-actions">
                                <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilters"><i
                                        class="ti ti-reload"></i>Reset</button>
                                <button type="button" class="oxo-btn oxo-btn-primary" @click="getOrderList(1)"><i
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
                        <table class="oxo-table" id="order_list_table">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">Paid</th>
                                    <th class="text-end">Balance</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading && !orderList.length">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td colspan="8">
                                            <div class="oxo-skel"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!orderList || !orderList.length">
                                    <td colspan="8">
                                        <div class="oxo-empty"><i class="ti ti-receipt-off"></i>No orders found</div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(order, index) in orderList" :key="order.id"
                                    :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                    <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxo-order">
                                            <b>@{{ order.order_no }}</b>
                                            <small>@{{ formatDate(order.order_date) }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxo-cust">
                                            <span class="av"
                                                :style="{ '--c': avatarColor(customerName(order)) }">@{{ initials(customerName(order)) }}</span>
                                            <span>@{{ customerName(order) }}</span>
                                        </div>
                                    </td>
                                    <td class="oxo-money">@{{ money(order.total_amount) }}</td>
                                    <td class="oxo-money" :class="Number(order.paid_amount) > 0 ? 'paid' : 'zero'">
                                        @{{ money(order.paid_amount) }}
                                        <div class="oxo-paybar ms-auto"
                                            :style="{ '--c': statusKey(order) === 'paid' ? '#0f9d63' : '#f59e0b' }">
                                            <span :style="{ width: paidPct(order) + '%' }"></span>
                                        </div>
                                    </td>
                                    <td class="oxo-money" :class="Number(order.balance_amount) > 0 ? 'due' : 'zero'">
                                        @{{ money(order.balance_amount) }}</td>
                                    <td>
                                        <span class="oxo-status" :class="statusKey(order)">@{{ order.payment_status }}</span>
                                    </td>
                                    <td class="text-end">
                                        <button type="button" class="oxo-edit" @click="selectOrder(order)">
                                            <i class="ti ti-edit"></i>Edit payment
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxo-cards">
                        <div class="oxo-empty" v-if="!loading && (!orderList || !orderList.length)">
                            <i class="ti ti-receipt-off"></i>No orders found
                        </div>
                        <div class="oxo-card" v-for="(order, index) in orderList" :key="'m' + order.id"
                            :style="{ animationDelay: (index * 20) + 'ms' }">
                            <div class="oxo-card-top">
                                <div class="oxo-order">
                                    <b>@{{ order.order_no }}</b>
                                    <small>@{{ formatDate(order.order_date) }} · @{{ customerName(order) }}</small>
                                </div>
                                <span class="oxo-status" :class="statusKey(order)">@{{ order.payment_status }}</span>
                            </div>
                            <div class="oxo-card-amounts">
                                <div><small>Total</small><b>@{{ money(order.total_amount) }}</b></div>
                                <div><small>Paid</small><b class="text-success">@{{ money(order.paid_amount) }}</b>
                                </div>
                                <div><small>Balance</small><b
                                        :class="Number(order.balance_amount) > 0 ? 'text-danger' : ''">@{{ money(order.balance_amount) }}</b>
                                </div>
                            </div>
                            <button type="button" class="oxo-edit" @click="selectOrder(order)">
                                <i class="ti ti-edit"></i>Edit payment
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

        <!-- Password Verification Modal -->
        <div class="modal fade oxo-modal" id="passwordModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-sm" role="document" style="max-width:380px">
                <div class="modal-content">
                    <div class="oxo-mhead lock">
                        <span class="ico"><i class="ti ti-lock"></i></span>
                        <div>
                            <h5>Verify it's you</h5>
                            <p>@{{ selectedOrder ? selectedOrder.order_no : '' }}</p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <div class="oxo-mbody text-center">
                        <div class="oxo-lock-art"><i class="ti ti-shield-lock"></i></div>
                        <p class="mb-3" style="font-size:13px;color:#4a5d78">Enter your password to view and edit this
                            order's payments.</p>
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

        <!-- Order Details Modal -->
        <div class="modal fade oxo-modal" id="orderDetailsModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-receipt"></i></span>
                        <div style="min-width:0">
                            <h5>Order @{{ selectedOrder ? selectedOrder.order_no : '' }}</h5>
                            <p class="text-truncate">
                                @{{ selectedOrder ? customerName(selectedOrder) : '' }}
                                <template v-if="selectedOrder && selectedOrder.order_date"> ·
                                    @{{ formatDate(selectedOrder.order_date) }}</template>
                            </p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <div class="oxo-mbody">
                        <template v-if="selectedOrder">
                            <div class="oxo-totals mb-2">
                                <div class="oxo-total"><small>Order total</small><b>SR
                                        @{{ money(selectedOrder.total_amount) }}</b></div>
                                <div class="oxo-total paid"><small>Paid</small><b>SR
                                        @{{ money(getTotalPaidAmount()) }}</b></div>
                                <div class="oxo-total"
                                    :class="{ due: selectedOrder.total_amount - getTotalPaidAmount() > 0 }">
                                    <small>Balance</small><b>SR
                                        @{{ money(selectedOrder.total_amount - getTotalPaidAmount()) }}</b>
                                </div>
                            </div>

                            <div class="oxo-box" style="--c:#1f8de8">
                                <div class="oxo-box-head">
                                    <h6><i class="ti ti-package"></i>Items
                                        (@{{ (selectedOrder.order_items || []).length }})</h6>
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
                                            <tr v-for="item in selectedOrder.order_items" :key="item.id">
                                                <td>@{{ item.product ? item.product.product_name : 'N/A' }}</td>
                                                <td class="r">@{{ item.quantity }}</td>
                                                <td class="r">@{{ item.free_quantity || 0 }}</td>
                                                <td class="r">@{{ money(item.price) }}</td>
                                                <td class="r fw-bold">@{{ money(item.total) }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="oxo-box" style="--c:#0f9d63">
                                <div class="oxo-box-head">
                                    <h6><i class="ti ti-cash"></i>Payments
                                        (@{{ (selectedOrder.payments || []).length }})</h6>
                                    <button type="button" class="oxo-btn oxo-btn-primary" style="height:30px"
                                        @click="editAllPayments"><i class="ti ti-edit"></i>Edit payments</button>
                                </div>
                                <div class="table-responsive">
                                    <table class="oxo-mini">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Mode</th>
                                                <th class="r">Amount</th>
                                                <th>Description</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="payment in selectedOrder.payments" :key="payment.id">
                                                <td style="white-space:nowrap">@{{ formatDate(payment.payment_date) }}</td>
                                                <td><span class="oxo-mode-tag"><i
                                                            class="ti ti-credit-card"></i>@{{ payment.payment_mode }}</span>
                                                </td>
                                                <td class="r fw-bold text-success">@{{ money(payment.paid_amount) }}</td>
                                                <td>@{{ payment.description || '-' }}</td>
                                            </tr>
                                            <tr v-if="!selectedOrder.payments || selectedOrder.payments.length === 0">
                                                <td colspan="4" class="text-center text-muted py-3">No payments
                                                    recorded</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit All Payments Modal -->
        <div class="modal fade oxo-modal" id="editAllPaymentsModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-edit"></i></span>
                        <div style="min-width:0">
                            <h5>Edit payments</h5>
                            <p class="text-truncate">@{{ selectedOrder ? selectedOrder.order_no + ' · ' +
                                customerName(selectedOrder) : '' }}</p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <div class="oxo-mbody">
                        <div class="oxo-totals mb-2">
                            <div class="oxo-total"><small>Order total</small><b>SR
                                    @{{ money(selectedOrder ? selectedOrder.total_amount : 0) }}</b></div>
                            <div class="oxo-total paid"
                                :class="{ over: getEditingTotalPaid() > (selectedOrder ? selectedOrder.total_amount : 0) }">
                                <small>Total paid</small><b>SR @{{ money(getEditingTotalPaid()) }}</b>
                            </div>
                            <div class="oxo-total" :class="{ due: getEditingBalance() > 0, over: getEditingBalance() < 0 }">
                                <small>Balance</small><b :class="getBalanceClass()">SR
                                    @{{ money(getEditingBalance()) }}</b>
                            </div>
                        </div>

                        <div class="oxo-erow" v-for="(payment, index) in editingPayments"
                            :key="payment.temp_id || payment.id" :class="{ new: payment.temp_id }">
                            <div>
                                <label>Date</label>
                                <input type="date" class="form-control" v-model="payment.payment_date" required>
                            </div>
                            <div>
                                <label>Mode</label>
                                <select class="form-select" v-model="payment.payment_mode" required>
                                    <option value="">Select mode</option>
                                    <option value="{{ config('constants.CASH') }}">Cash</option>
                                    <option value="{{ config('constants.BANK_TRANSFER_ALRAJHI') }}">Transfer Alrajhi
                                    </option>
                                    <option value="{{ config('constants.BANK_TRANSFER_SAB') }}">Transfer SAB</option>
                                    <option value="{{ config('constants.POS_ALRAJHIS') }}">POS Alrajhi</option>
                                    <option value="{{ config('constants.POS_SAB') }}">POS SAB</option>
                                </select>
                            </div>
                            <div>
                                <label>Amount (SR)</label>
                                <input type="number" class="form-control fw-bold" v-model="payment.paid_amount"
                                    step="0.01" min="0" :max="getMaxPaymentAmount(index)" required
                                    @input="validatePaymentAmount(index)">
                                <span v-if="getPaymentAmountError(index)"
                                    class="err">@{{ getPaymentAmountError(index) }}</span>
                            </div>
                            <div>
                                <label>Collected by</label>
                                <select class="form-select" v-model="payment.user_id" required>
                                    <option value="">Select employee</option>
                                    <option v-for="employee in employeesList" :key="employee.id"
                                        :value="employee.id">
                                        @{{ employee.name }} (@{{ getEmployeeType(employee.user_type) }})
                                    </option>
                                </select>
                            </div>
                            <div class="desc">
                                <label>Description</label>
                                <input type="text" class="form-control" v-model="payment.description"
                                    placeholder="Optional">
                            </div>
                            <button type="button" class="oxo-del" @click="removePayment(index)"
                                v-if="editingPayments.length > 1 || payment.temp_id" title="Remove payment">
                                <i class="ti ti-trash"></i>
                            </button>
                        </div>

                        <button type="button" class="oxo-btn oxo-btn-soft" @click="addNewPayment">
                            <i class="ti ti-plus"></i>Add new payment
                        </button>

                        <div class="oxo-warn"
                            v-if="getEditingTotalPaid() > (selectedOrder ? selectedOrder.total_amount : 0)">
                            <i class="ti ti-alert-triangle"></i>Total paid is more than the order total.
                        </div>

                        <div class="oxo-box mt-2 mb-0">
                            <label style="font-size:12.5px;font-weight:600;color:#3a4d68;margin-bottom:6px">Confirm with
                                your password <span class="text-danger">*</span></label>
                            <div class="oxo-pass">
                                <i class="ti ti-key"></i>
                                <input type="password" class="form-control" v-model="editPassword"
                                    placeholder="Password" required @keyup.enter="updateAllPayments">
                            </div>
                            <div v-if="editPasswordError" class="text-danger mt-1" style="font-size:12.5px">
                                @{{ editPasswordError }}</div>
                        </div>
                    </div>
                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="oxo-btn oxo-btn-green" @click="updateAllPayments"
                            :disabled="updating">
                            <span v-if="updating" class="oxo-spin"></span><i v-else class="ti ti-device-floppy"></i>
                            @{{ updating ? 'Updating...' : 'Save payments' }}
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
                orderList: [],
                selectedOrder: null,
                search: '',
                page_length: '10',
                password: '',
                passwordError: '',
                verifying: false,
                editingPayments: [],
                editPassword: '',
                editPasswordError: '',
                updating: false,
                logged_user_id: '',
                tempIdCounter: 0,
                employeesList: [],
                pagination: {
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
                filters: {
                    start_date: '',
                    end_date: '',
                    payment_status: '',
                    balance: '',
                    delivered_by: '',
                },
                summary: {
                    orders_count: 0,
                    total_amount: 0,
                    paid_amount: 0,
                    balance_amount: 0
                },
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
                    return [f.start_date || f.end_date, f.payment_status, f.delivered_by].filter(Boolean).length;
                },
                activeChips: function() {
                    const f = this.filters;
                    const chips = [];
                    if (f.balance) chips.push({
                        key: 'balance',
                        label: f.balance === 'due' ? 'Has balance' : 'Settled'
                    });
                    if (f.start_date || f.end_date) chips.push({
                        key: 'date',
                        label: (f.start_date || '…') + ' → ' + (f.end_date || '…')
                    });
                    if (f.payment_status) chips.push({
                        key: 'payment_status',
                        label: 'Status: ' + (f.payment_status === 'none' ? 'No status' : f.payment_status)
                    });
                    if (f.delivered_by) {
                        const e = this.employeesList.find(x => x.id == f.delivered_by);
                        chips.push({
                            key: 'delivered_by',
                            label: 'Delivered by: ' + (e ? e.name : f.delivered_by)
                        });
                    }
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
                getOrderList: function(page = 1) {
                    this.loading = true;
                    const url = "/api/orders-for-payment-edit";
                    axios.get(url, {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            start_date: this.filters.start_date,
                            end_date: this.filters.end_date,
                            payment_status: this.filters.payment_status,
                            balance: this.filters.balance,
                            delivered_by: this.filters.delivered_by,
                            platform: 'web'
                        }
                    }).then((response) => {
                        if (response.data.code === 0) {
                            this.orderList = response.data.data.orders || [];
                            this.pagination = response.data.data.pagination || this.pagination;
                            if (response.data.data.summary) this.summary = response.data.data.summary;
                        }
                        this.loading = false;
                    }).catch((error) => {
                        console.error('Error loading orders:', error);
                        Vue.$toast.error('Failed to load orders.', 'Error');
                        this.loading = false;
                    });
                },
                setBalance(value) {
                    this.filters.balance = value;
                    this.getOrderList(1);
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
                    this.getOrderList(1);
                },
                clearFilter(key) {
                    if (key === 'date') {
                        this.filters.start_date = '';
                        this.filters.end_date = '';
                        this.activePreset = '';
                    } else {
                        this.filters[key] = '';
                    }
                    this.getOrderList(1);
                },
                resetFilters() {
                    this.filters = {
                        start_date: '',
                        end_date: '',
                        payment_status: '',
                        balance: '',
                        delivered_by: '',
                    };
                    this.activePreset = '';
                    this.getOrderList(1);
                },
                // wait until typing pauses, and always search from page 1
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getOrderList(1), 350);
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
                statusKey(order) {
                    const s = String(order.payment_status || '').toLowerCase();
                    if (s === 'paid') return 'paid';
                    if (s === 'partial') return 'partial';
                    return 'unpaid';
                },
                paidPct(order) {
                    const total = parseFloat(order.total_amount) || 0;
                    if (!total) return 0;
                    return Math.min(100, ((parseFloat(order.paid_amount) || 0) / total) * 100);
                },
                changePage: function(page) {
                    this.getOrderList(page);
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
                getPaymentStatusClass(status) {
                    if (status === 'Paid') return 'badge bg-success';
                    if (status === 'Partial') return 'badge bg-warning';
                    return 'badge bg-danger';
                },
                getTotalPaidAmount() {
                    if (!this.selectedOrder || !this.selectedOrder.payments) return 0;
                    return this.selectedOrder.payments.reduce((sum, p) => sum + (parseFloat(p.paid_amount) || 0),
                        0);
                },
                getEditingTotalPaid() {
                    if (!this.editingPayments || this.editingPayments.length === 0) return 0;
                    return this.editingPayments.reduce((sum, p) => sum + (parseFloat(p.paid_amount) || 0), 0);
                },
                getEditingBalance() {
                    if (!this.selectedOrder) return 0;
                    return this.selectedOrder.total_amount - this.getEditingTotalPaid();
                },
                getBalanceClass() {
                    const balance = this.getEditingBalance();
                    if (balance < 0) return 'text-danger';
                    if (balance === 0) return 'text-success';
                    return 'text-warning';
                },
                getMaxPaymentAmount(index) {
                    if (!this.selectedOrder) return null;
                    const currentPayment = this.editingPayments[index];
                    const otherPaymentsTotal = this.editingPayments
                        .filter((p, i) => i !== index)
                        .reduce((sum, p) => sum + (parseFloat(p.paid_amount) || 0), 0);
                    return this.selectedOrder.total_amount - otherPaymentsTotal;
                },
                validatePaymentAmount(index) {
                    // This will trigger Vue reactivity to update the display
                    this.$forceUpdate();
                },
                getPaymentAmountError(index) {
                    if (!this.selectedOrder) return '';
                    const payment = this.editingPayments[index];
                    if (!payment || !payment.paid_amount) return '';

                    const otherPaymentsTotal = this.editingPayments
                        .filter((p, i) => i !== index)
                        .reduce((sum, p) => sum + (parseFloat(p.paid_amount) || 0), 0);
                    const maxAllowed = this.selectedOrder.total_amount - otherPaymentsTotal;

                    if (parseFloat(payment.paid_amount) > maxAllowed) {
                        return `Cannot exceed ${this.formatCurrency(maxAllowed)}`;
                    }
                    return '';
                },
                selectOrder(order) {
                    this.selectedOrder = order;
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

                    axios.post('/api/verify-password-and-get-order', {
                        order_id: this.selectedOrder.id,
                        password: this.password,
                        user_id: this.logged_user_id
                    }).then((response) => {
                        if (response.data.code === 0) {
                            this.selectedOrder = response.data.data;
                            $('#passwordModal').modal('hide');
                            $('#orderDetailsModal').modal('show');
                        } else {
                            this.passwordError = response.data.message || 'Invalid password';
                        }
                        this.verifying = false;
                    }).catch((error) => {
                        this.passwordError = error.response?.data?.message || 'Invalid password';
                        this.verifying = false;
                    });
                },
                editAllPayments() {
                    // Initialize editing payments array with existing payments
                    this.editingPayments = [];
                    if (this.selectedOrder && this.selectedOrder.payments) {
                        this.selectedOrder.payments.forEach(payment => {
                            this.editingPayments.push({
                                id: payment.id,
                                payment_date: payment.payment_date ? payment.payment_date.split(
                                    ' ')[0] : this.getCurrentDate(),
                                payment_mode: payment.payment_mode,
                                paid_amount: payment.paid_amount,
                                user_id: payment.user_id || this.logged_user_id,
                                description: payment.description || ''
                            });
                        });
                    }

                    // If no payments exist, add one empty row
                    if (this.editingPayments.length === 0) {
                        this.addNewPayment();
                    }

                    this.editPassword = '';
                    this.editPasswordError = '';
                    $('#orderDetailsModal').modal('hide');
                    $('#editAllPaymentsModal').modal('show');
                },
                addNewPayment() {
                    this.tempIdCounter++;
                    this.editingPayments.push({
                        temp_id: 'new_' + this.tempIdCounter,
                        payment_date: this.getCurrentDate(),
                        payment_mode: '',
                        paid_amount: 0,
                        user_id: this.logged_user_id,
                        description: ''
                    });
                },
                removePayment(index) {
                    this.editingPayments.splice(index, 1);
                },
                getCurrentDate() {
                    const today = new Date();
                    const year = today.getFullYear();
                    const month = String(today.getMonth() + 1).padStart(2, '0');
                    const day = String(today.getDate()).padStart(2, '0');
                    return `${year}-${month}-${day}`;
                },
                updateAllPayments() {
                    if (!this.editPassword) {
                        this.editPasswordError = 'Password is required';
                        return;
                    }

                    // Validate all payments
                    let hasError = false;
                    let totalPaid = 0;

                    for (let i = 0; i < this.editingPayments.length; i++) {
                        const payment = this.editingPayments[i];
                        if (!payment.payment_mode) {
                            this.editPasswordError = `Payment mode is required for payment ${i + 1}`;
                            hasError = true;
                            break;
                        }
                        if (!payment.paid_amount || payment.paid_amount <= 0) {
                            this.editPasswordError = `Paid amount must be greater than 0 for payment ${i + 1}`;
                            hasError = true;
                            break;
                        }
                        if (!payment.payment_date) {
                            this.editPasswordError = `Payment date is required for payment ${i + 1}`;
                            hasError = true;
                            break;
                        }
                        if (!payment.user_id) {
                            this.editPasswordError = `Employee (Collected By) is required for payment ${i + 1}`;
                            hasError = true;
                            break;
                        }
                        totalPaid += parseFloat(payment.paid_amount) || 0;
                    }

                    if (hasError) {
                        return;
                    }

                    // Validate: Total paid cannot exceed order total
                    if (this.selectedOrder && totalPaid > this.selectedOrder.total_amount) {
                        this.editPasswordError =
                            `Total paid amount (${this.formatCurrency(totalPaid)}) cannot exceed order total amount (${this.formatCurrency(this.selectedOrder.total_amount)})`;
                        return;
                    }

                    this.updating = true;
                    this.editPasswordError = '';

                    axios.post('/api/update-all-order-payments', {
                        order_id: this.selectedOrder.id,
                        payments: this.editingPayments,
                        password: this.editPassword,
                        user_id: this.logged_user_id
                    }).then((response) => {
                        if (response.data.code === 0) {
                            Vue.$toast.success('Payments updated successfully.', 'Success');
                            $('#editAllPaymentsModal').modal('hide');
                            // Refresh order list
                            this.getOrderList(this.pagination.current_page);
                            // Reload order details
                            axios.get('/api/order-details-with-payments', {
                                params: {
                                    order_id: this.selectedOrder.id
                                }
                            }).then((res) => {
                                if (res.data.code === 0) {
                                    this.selectedOrder = res.data.data;
                                    // $('#orderDetailsModal').modal('show');
                                }
                            });
                        } else {
                            this.editPasswordError = response.data.message || 'Failed to update payments';
                        }
                        this.updating = false;
                    }).catch((error) => {
                        this.editPasswordError = error.response?.data?.message ||
                            'Failed to update payments';
                        this.updating = false;
                    });
                },
                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.logged_user_id = user.data.id;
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
                getEmployeeType(userType) {
                    const types = {
                        'salesman': 'Salesman',
                        'sales_man': 'Salesman',
                        'sales_executive': 'Sales Executive',
                        'superadmin': 'Admin',
                        'admin': 'Admin'
                    };
                    return types[userType] || userType;
                },
            },
            mounted() {
                this.getOrderList();
                this.getLoggedUserInfo();
                this.getEmployeesList();
                // put the cursor in the password box as soon as the lock dialog opens
                $('#passwordModal').on('shown.bs.modal', () => {
                    if (this.$refs.passwordInput) this.$refs.passwordInput.focus();
                });
            }
        });
    </script>
@endsection
