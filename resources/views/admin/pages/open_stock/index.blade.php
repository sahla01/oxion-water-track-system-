@extends('admin.layout.base')
@section('main-content')
<link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
{{-- Page-only tweaks (oxs-). Must stay outside #app: Vue drops <style> tags inside its root. --}}
<style>
    .oxs .oxo-table th.sort {
        cursor: pointer;
        user-select: none;
    }

    .oxs .oxo-table th.sort:hover {
        color: var(--oxo-ink);
    }

    .oxs .oxo-table th.sort i {
        font-size: 12px;
        opacity: .35;
        vertical-align: -1px;
    }

    .oxs .oxo-table th.sort.on {
        color: var(--oxo-brand);
    }

    .oxs .oxo-table th.sort.on i {
        opacity: 1;
    }

    .oxs-prod {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .oxs-prod .ic {
        width: 30px;
        height: 30px;
        flex: 0 0 auto;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: #fff;
        background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
    }

    .oxs-prod b {
        display: block;
        max-width: 340px;
        font-size: 13px;
        color: var(--oxo-ink);
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .oxs-prod small {
        font-size: 11.5px;
        color: var(--oxo-muted);
    }

    .oxs-code {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        color: #1f8de8;
        background: #eef6ff;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    }

    .oxs-share {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .oxs-share .bar {
        width: 70px;
        height: 6px;
        border-radius: 6px;
        background: #edf1f6;
        overflow: hidden;
    }

    .oxs-share .bar span {
        display: block;
        height: 100%;
        border-radius: 6px;
        background: linear-gradient(90deg, #c2185b, #ff4f8b);
    }

    .oxs-share small {
        width: 38px;
        text-align: right;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--oxo-muted);
    }

    .oxs-now {
        font-size: 11.5px;
        color: var(--oxo-muted);
    }

    .oxs-foot-total td {
        padding: 10px !important;
        font-weight: 800 !important;
        color: var(--oxo-ink) !important;
        background: #f7f9fc;
        border-top: 1px solid var(--oxo-border);
        border-bottom: 0 !important;
    }
</style>

<div id="app">
    <div class="page-wrapper">
        <div class="content oxo oxs">

            <!-- Page Header -->
            <div class="page-header">
                <h4 class="page-title">Opening Stock</h4>
                <p class="oxo-sub">Stock carried in when the system started, valued at its purchase cost.</p>
            </div>

            <!-- Totals -->
            <div class="oxo-stats">
                <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                    <span class="oxo-stat-ico"><i class="ti ti-clipboard-list"></i></span>
                    <div><span>Entries</span><b>@{{ summary.entries || 0 }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:50ms">
                    <span class="oxo-stat-ico"><i class="ti ti-box"></i></span>
                    <div><span>Products</span><b>@{{ summary.products || 0 }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:100ms">
                    <span class="oxo-stat-ico"><i class="ti ti-stack-2"></i></span>
                    <div><span>Total quantity</span><b>@{{ Number(summary.total_quantity || 0).toLocaleString() }}
                            <small style="font-size:11px;color:#7a8aa0">pcs</small></b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#c2185b;animation-delay:150ms">
                    <span class="oxo-stat-ico"><i class="ti ti-coins"></i></span>
                    <div><span>Stock value</span><b>SR @{{ money(summary.total_value) }}</b></div>
                </div>
            </div>

            <!-- List -->
            <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                <div class="oxo-toolbar">
                    <div class="oxo-search">
                        <i class="ti ti-search"></i>
                        <input type="text" placeholder="Search code or product..." v-model="search"
                            @input="onSearchInput" autocomplete="off" spellcheck="false">
                        <button type="button" class="clear" v-if="search" @click="search = ''; getOpenBalanceList(1)"
                            aria-label="Clear search"><i class="ti ti-x"></i></button>
                    </div>

                    <div class="oxo-toolbar-end">
                        <span>Rows</span>
                        <select v-model="page_length" @change="getOpenBalanceList(1)" aria-label="Rows per page">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Desktop table -->
                <div class="oxo-table-wrap">
                    <table class="oxo-table" id="lead_tag_list">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th class="sort" :class="{ on: sortKey === 'code' }" @click="sortBy('code')">Code
                                    <i :class="'ti ' + sortIcon('code')"></i></th>
                                <th class="sort" :class="{ on: sortKey === 'product' }" @click="sortBy('product')">
                                    Product <i :class="'ti ' + sortIcon('product')"></i></th>
                                <th class="sort text-end" :class="{ on: sortKey === 'qty' }" @click="sortBy('qty')">
                                    Quantity <i :class="'ti ' + sortIcon('qty')"></i></th>
                                <th class="sort text-end" :class="{ on: sortKey === 'price' }" @click="sortBy('price')">
                                    Cost / unit <i :class="'ti ' + sortIcon('price')"></i></th>
                                <th class="sort text-end" :class="{ on: sortKey === 'value' }" @click="sortBy('value')">
                                    Value <i :class="'ti ' + sortIcon('value')"></i></th>
                                <th class="text-end">Share of value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loading && !OpeningStockList.length">
                                <tr v-for="n in 6" :key="'sk' + n">
                                    <td colspan="7">
                                        <div class="oxo-skel"></div>
                                    </td>
                                </tr>
                            </template>
                            <tr v-else-if="!OpeningStockList || !OpeningStockList.length">
                                <td colspan="7">
                                    <div class="oxo-empty"><i class="ti ti-box-off"></i>No opening stock found</div>
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in sortedList" :key="data.id"
                                :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                <td><span class="oxs-code">@{{ data.ref_no }}</span></td>
                                <td>
                                    <div class="oxs-prod">
                                        <span class="ic" :style="{ '--c': avatarColor(productName(data)) }"><i
                                                class="ti ti-droplet"></i></span>
                                        <div style="min-width:0">
                                            <b :title="productName(data)">@{{ productName(data) }}</b>
                                            <small>
                                                <template v-if="data.product && data.product.product_code">@{{ data.product.product_code }}</template>
                                                <template v-if="data.date"> · @{{ formatDate(data.date) }}</template>
                                                <template v-if="data.product && data.product.total_stock != null"> · now
                                                    @{{ Number(data.product.total_stock).toLocaleString() }} in
                                                    stock</template>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-end fw-bold" style="color:#14233a">
                                    @{{ Number(rowQty(data)).toLocaleString() }}</td>
                                <td class="oxo-money" style="font-weight:600">@{{ money(rowPrice(data)) }}</td>
                                <td class="oxo-money">@{{ money(rowValue(data)) }}</td>
                                <td>
                                    <div class="oxs-share">
                                        <div class="bar"><span :style="{ width: sharePct(data) + '%' }"></span></div>
                                        <small>@{{ sharePct(data) }}%</small>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot v-if="OpeningStockList.length > 1">
                            <tr class="oxs-foot-total">
                                <td colspan="3">Total (all @{{ summary.entries || 0 }} entries)</td>
                                <td class="text-end">@{{ Number(summary.total_quantity || 0).toLocaleString() }}</td>
                                <td></td>
                                <td class="text-end">SR @{{ money(summary.total_value) }}</td>
                                <td class="text-end">100%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Mobile cards -->
                <div class="oxo-cards">
                    <div class="oxo-empty" v-if="!loading && (!OpeningStockList || !OpeningStockList.length)">
                        <i class="ti ti-box-off"></i>No opening stock found
                    </div>
                    <div class="oxo-card" v-for="(data, index) in sortedList" :key="'m' + data.id"
                        :style="{ animationDelay: (index * 20) + 'ms' }">
                        <div class="oxo-card-top">
                            <div class="oxo-order">
                                <b>@{{ productName(data) }}</b>
                                <small>@{{ data.ref_no }}<template v-if="data.date"> ·
                                        @{{ formatDate(data.date) }}</template></small>
                            </div>
                            <span class="oxs-code">@{{ sharePct(data) }}%</span>
                        </div>
                        <div class="oxo-card-amounts">
                            <div><small>Qty</small><b>@{{ Number(rowQty(data)).toLocaleString() }}</b></div>
                            <div><small>Cost / unit</small><b>@{{ money(rowPrice(data)) }}</b></div>
                            <div><small>Value</small><b>@{{ money(rowValue(data)) }}</b></div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="oxo-foot" v-if="pagination.total">
                    <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                        <b>@{{ pagination.total }}</b> entries</span>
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
    <!-- /Page Wrapper -->

    <div class="modal fade" id="add_opening_stock" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@{{ modelHeading }}</h5>
                    <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>

                </div>
                <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                    <div class="modal-body">

                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Product<span class="text-danger">*</span></label>
                                    <select v-model="product_id" class="form-select" v-validate.initial="product_id"
                                        data-rules="required" @change="onProductChange">
                                        <option value="">Choose
                                        </option>
                                        <option v-for="item in productList" :value="item.id">
                                            @{{ item.product_name }}
                                        </option>
                                    </select>
                                    <span v-if="formErrors['product_id']"
                                        class="error text-danger">@{{ formErrors['product_id'] }}</span>
                                    <p class="text-danger" v-if="errors.has('product_id')">@{{ errors.first('product_id') }}
                                    </p>
                                </div>

                                <div class="col-md-6 mb-6">
                                    <label class="col-form-label">Quantity<span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" name="qty" v-model="qty"
                                        id="brand" placeholder="Quantity" v-validate.initial="qty"
                                        data-rules="required" @input="calculateAmount(qty,1)">
                                    <span v-if="formErrors['qty']"
                                        class="error text-danger">@{{ formErrors['qty'] }}</span>
                                    <p class="text-danger" v-if="errors.has('qty')">@{{ errors.first('qty') }}
                                    </p>
                                </div>
                                <div class="col-md-6 mb-6">
                                    <label class="col-form-label">Unit Price<span class="text-danger">*</span></label>
                                    <input type="number" step="any" class="form-control" name="unit_price"
                                        v-model="unit_price" id="brand" placeholder="Unit Price" :value=0
                                        v-validate.initial="unit_price" data-rules="required" @input="calculateAmount(qty,unit_price)">
                                    <span v-if="formErrors['unit_price']"
                                        class="error text-danger">@{{ formErrors['unit_price'] }}</span>
                                    <p class="text-danger" v-if="errors.has('unit_price')">@{{ errors.first('unit_price') }}
                                    </p>
                                </div>
                                <div class="col-md-6 mb-6">
                                    <label class="col-form-label">Amount<span class="text-danger">*</span></label>
                                    <input type="number" step="any" class="form-control" name="amount"
                                        v-model="amount" id="brand" placeholder="Amount"
                                        v-validate.initial="amount" data-rules="required" disabled>
                                    <span v-if="formErrors['']"
                                        class="error text-danger">@{{ formErrors['amount'] }}</span>
                                    <p class="text-danger" v-if="errors.has('amount')">@{{ errors.first('amount') }}
                                    </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" name="date" v-model="stock_date"
                                        required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex align-items-center justify-content-end m-0">
                            <a href="#" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</a>
                            <button type="submit" class="btn btn-primary"
                                v-bind:disabled="submit_button_flag">@{{ modelBtn }}</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
    <!-- /Add New Source -->


</div>
@endsection

@section('script')
<script>
    var app = new Vue({
        el: '#app',
        data: {
            loading: false,

            base_url: "{{ url('/') }}",

            OpeningStockList: [],
            productList: [],
            product_id: '',
            qty: '',
            amount: '',
            stock_date: '',
            user_id: '',
            id: '',
            unit_price: '',
            modelBtn: '',
            modelHeading: '',

            cp: '',
            formSubmitted: false,
            submit_button_flag: false,

            search: '',
            searchTimer: null,
            sortKey: '',
            sortDir: 'desc',
            summary: {
                entries: 0,
                products: 0,
                total_quantity: 0,
                total_value: 0
            },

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
            formErrors: {},
        },

        computed: {

            amount() {
                return (this.qty || 0) * (this.unit_price || 0);
            },

            // client-side sort of the rows on screen (opening stock is a short list)
            sortedList: function() {
                const list = (this.OpeningStockList || []).slice();
                if (!this.sortKey) return list;
                const key = {
                    code: r => r.ref_no || '',
                    product: r => this.productName(r).toLowerCase(),
                    qty: r => this.rowQty(r),
                    price: r => this.rowPrice(r),
                    value: r => this.rowValue(r),
                } [this.sortKey];
                const dir = this.sortDir === 'asc' ? 1 : -1;
                return list.sort((a, b) => {
                    const x = key(a),
                        y = key(b);
                    if (typeof x === 'string') return x.localeCompare(y, undefined, {
                        numeric: true
                    }) * dir;
                    return (x - y) * dir;
                });
            },
            isActived: function() {
                return app.pagination.current_page;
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
            onProductChange() {

                const pro = this.productList.find(p => p.id == this.product_id);
                if (pro) {
                    this.cp = pro.unit_price || 0;

                }

            },
            calculateAmount(qty, cp) {
                this.amount = cp * qty;
            },
            validateBeforeSubmit() {
                this.$validator.validateAll();
                console.log(this.errors);
                if (!this.errors.any()) {
                    this.createOpeningStock();
                }
            },
            showEditOpeningStockModal(data) {
                if (data.id > 0) {
                    app.product_id = data.product_id;
                    app.qty = data.qty;
                    app.amount = data.amount;
                    app.id = data.id;

                    // Format date for date input (extract date part if datetime)
                    if (data.created_at) {
                        const dateStr = data.created_at;
                        app.stock_date = dateStr.includes(' ') ? dateStr.split(' ')[0] : dateStr;
                    } else {
                        app.stock_date = this.getCurrentDate();
                    }

                    app.formSubmitted = false;
                    app.formErrors = {};

                    app.modelHeading = "Edit Opening Stock";
                    app.modelBtn = "Update";

                    $('#add_opening_stock').modal('show');

                } else {
                    app.resetForm();
                    app.modelHeading = "Add Opening Stock";
                    app.modelBtn = "Create";

                    $('#add_opening_stock').modal('show');
                }

            },
            createOpeningStock() {
                const formData = new FormData();

                formData.append("qty", app.qty);
                formData.append("amount", app.amount);
                formData.append("product_id", app.product_id);
                formData.append("date", app.stock_date);
                formData.append("id", app.id);
                formData.append("user_id", this.user_id);

                app.submit_button_flag = true;

                if (app.id > 0) {
                    formData.append("_method", "put");
                    formData.append("id", app.id);

                    axios.post("/api/opening_stock/update", formData)
                        .then(response => {
                            app.showAPIResponse(response);
                        })
                        .catch(error => {
                            app.submit_button_flag = false;
                            console.error("Error updating opening stock:", error);
                        });

                } else {
                    axios.post("/api/opening_stock/store", formData)
                        .then(response => {
                            app.showAPIResponse(response);
                        })
                        .catch(error => {
                            app.submit_button_flag = false;
                            app.formErrors = error.response.data.errors;
                        });
                }
            },
            showAPIResponse(response) {
                if (response.data.code == 0) {
                    Vue.$toast.success(response.data.message, 'Success Alert');
                    app.submit_button_flag = false;
                    app.formSubmitted = true;
                    app.formErrors = {};

                    this.getOpenBalanceList();
                    app.resetForm();
                    $('#add_opening_stock').modal('hide');
                } else {
                    Vue.$toast.error(response.data.message, 'Error Alert');
                    app.submit_button_flag = false;
                }
                app.submit_button_flag = false;
            },
            getCurrentDate() {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            },
            resetForm() {
                app.qty = '';
                app.amount = '';
                app.product_id = '';
                app.stock_date = this.getCurrentDate();
                app.id = '';

                app.formSubmitted = false;
                app.formErrors = {};

                if (this.errors && this.errors.clear) {
                    this.errors.clear();
                }

            },
            getOpenBalanceList: function(page = 1) {
                if (typeof page !== 'number') page = this.pagination.current_page || 1;
                this.loading = true;
                axios.get("/api/opening_stock/list", {
                    params: {
                        page: page,
                        page_length: this.page_length,
                        search: this.search,
                    }
                }).then(response => {
                    const d = response.data.data || {};
                    this.OpeningStockList = d.open_balance || [];
                    this.pagination = d.pagination || this.pagination;
                    if (d.summary) this.summary = d.summary;
                    this.loading = false;
                }).catch(error => {
                    console.error('Error loading opening stock:', error);
                    this.loading = false;
                });
            },
            changePage: function(page) {
                this.getOpenBalanceList(page);
            },
            onSearchInput: function() {
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => this.getOpenBalanceList(1), 350);
            },
            sortBy(key) {
                if (this.sortKey === key) {
                    // desc -> asc -> off
                    if (this.sortDir === 'desc') this.sortDir = 'asc';
                    else this.sortKey = '';
                } else {
                    this.sortKey = key;
                    this.sortDir = (key === 'code' || key === 'product') ? 'asc' : 'desc';
                }
            },
            sortIcon(key) {
                if (this.sortKey !== key) return 'ti-arrows-sort';
                return this.sortDir === 'asc' ? 'ti-sort-ascending' : 'ti-sort-descending';
            },
            productName(row) {
                return row && row.product ? row.product.product_name : 'N/A';
            },
            rowQty(row) {
                return parseFloat(row.quantity) || 0;
            },
            rowPrice(row) {
                return row.stock_original ? (parseFloat(row.stock_original.cost_price) || 0) : 0;
            },
            rowValue(row) {
                return this.rowQty(row) * this.rowPrice(row);
            },
            sharePct(row) {
                const total = parseFloat(this.summary.total_value) || 0;
                if (!total) return 0;
                return Math.round(this.rowValue(row) / total * 1000) / 10;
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
            formatDate(value) {
                if (!value) return '';
                return new Date(String(value).replace(' ', 'T')).toLocaleDateString();
            },
            avatarColor(name) {
                const colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                let h = 0;
                String(name || '').split('').forEach(ch => h = (h + ch.charCodeAt(0)) % 997);
                return colors[h % colors.length];
            },
            getProductList(platform) {
                axios.get('/api/product/list', {
                        params: {
                            platform: 'api',
                            productType: 'Product'
                        }
                    })
                    .then(response => {
                        app.productList = response.data.data.products;
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },
            getLoggedUserInfo() {
                const userJson = window.localStorage.getItem('user');
                if (userJson) {
                    const user = JSON.parse(userJson);
                    this.user_id = user.data.id;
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
            this.getProductList();
            this.getOpenBalanceList();
            this.stock_date = this.getCurrentDate();
        },
    });
</script>
@endsection