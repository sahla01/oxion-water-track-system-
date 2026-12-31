@extends('admin.layout.base')
@section('main-content')
    <style>
        .oxsl { --oxsl-brand: #c2185b; --oxsl-brand-2: #ff4f8b; --oxsl-ink: #14233a; --oxsl-muted: #7a8aa0; --oxsl-border: #e8eef5; }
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
        .oxsl-toolbar-row { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; }
        .oxsl-toolbar-row + .oxsl-toolbar-row { margin-top: 10px; }
        .oxsl-search { position: relative; flex: 1 1 180px; min-width: 160px; }
        .oxsl-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 17px; color: #8aa0ba; pointer-events: none; }
        .oxsl-search input, .oxsl-select { height: 38px; border-radius: 12px; border: 1.5px solid var(--oxsl-border); background: #f8fafd; font-size: 13.5px; color: var(--oxsl-ink); outline: none; }
        .oxsl-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxsl-select { padding: 0 10px; min-width: 160px; max-width: 260px; }
        .oxsl-search input:focus, .oxsl-select:focus { background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }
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
        .oxsl-table tfoot td { padding: 10px; font-size: 12.5px; font-weight: 800; background: #f8fafd; border-top: 1px solid var(--oxsl-border); }
        .oxsl-no { display: inline-block; padding: 3px 8px; border-radius: 8px; background: #eef6ff; color: #1f8de8; font-size: 12px; font-weight: 800; white-space: nowrap; }
        .oxsl-person { display: flex; align-items: center; gap: 10px; min-width: 180px; }
        .oxsl-mark { width: 34px; height: 34px; flex: 0 0 auto; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #fff; background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white)); }
        .oxsl-name { font-weight: 700; color: var(--oxsl-ink); line-height: 1.25; }
        .oxsl-meta { display: block; font-size: 12px; color: var(--oxsl-muted); }
        .oxsl-qty { font-weight: 800; color: var(--oxsl-ink); white-space: nowrap; }
        .oxsl-free { font-weight: 700; color: #0f9d63; white-space: nowrap; }
        .oxsl-ret { font-weight: 700; color: #e11d48; white-space: nowrap; }

        .oxsl-cards { display: none; padding: 10px; gap: 10px; }
        .oxsl-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxsl-border); }
        .oxsl-card-top { display: flex; justify-content: space-between; gap: 8px; align-items: flex-start; }
        .oxsl-card-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px; margin-top: 10px; }
        .oxsl-card-grid div { padding: 7px 8px; border-radius: 10px; background: #f8fafd; }
        .oxsl-card-grid small { display: block; font-size: 10.5px; font-weight: 700; text-transform: uppercase; color: var(--oxsl-muted); }
        .oxsl-card-grid b { font-size: 13px; color: var(--oxsl-ink); }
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
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Product Wise Sales Report</h4>
                            <p class="oxsl-sub">Delivered sales by product: quantity, free quantity and returns.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxsl-actions">
                                <div class="oxsl-seg">
                                    <button type="button" :class="{ active: filter_is_outside === '0' }" @click="setScope('0')">
                                        <i class="ti ti-building-store"></i>Company
                                    </button>
                                    <button type="button" :class="{ active: filter_is_outside === '1' }" @click="setScope('1')">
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
                    <div class="oxsl-stat oxsl-anim" style="--c:#1f8de8">
                        <span class="oxsl-stat-ico"><i class="ti ti-packages"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Quantity</span>
                            <b>@{{ qty(totals.total_quantity) }}</b>
                            <small>This page @{{ qty(pageQty) }}</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-gift"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Free</span>
                            <b>@{{ qty(totals.total_free_quantity) }}</b>
                            <small>All matching products</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-arrow-back-up"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Returned</span>
                            <b>@{{ qty(totals.total_returned_quantity) }}</b>
                            <small>All matching products</small>
                        </div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#c2185b;animation-delay:180ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-list-details"></i></span>
                        <div class="oxsl-stat-txt">
                            <span>Products</span>
                            <b>@{{ Number(pagination.total || 0).toLocaleString('en-IN') }}</b>
                            <small>@{{ filter_is_outside === '1' ? 'Outside' : 'Company' }}</small>
                        </div>
                    </div>
                </div>

                <div class="oxsl-panel oxsl-anim" style="animation-delay:80ms">
                    <div class="oxsl-toolbar">
                        <div class="oxsl-toolbar-row">
                            <select class="oxsl-select" v-model="filter_product_id" @change="getProductWiseSalesList(1)">
                                <option value="">Any product</option>
                                <option v-for="item in productList" :key="item.id" :value="item.id">
                                    @{{ item.product_name }} [@{{ item.product_code }}]
                                </option>
                            </select>
                            <label class="oxsl-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="customer_name" placeholder="Customer name or code" @input="onCustomerInput">
                            </label>
                            <select class="oxsl-select" v-model="filter_order_by" @change="getProductWiseSalesList(1)">
                                <option value="">Any order by</option>
                                <option v-for="item in orderList" :key="'o' + item.id" :value="item.id">@{{ item.name }}</option>
                            </select>
                            <select class="oxsl-select" v-model="filter_delivered_by" @change="getProductWiseSalesList(1)">
                                <option value="">Any delivery</option>
                                <option v-for="item in deliveryManList" :key="'d' + item.id" :value="item.id">@{{ item.name }}</option>
                            </select>
                        </div>
                        <div class="oxsl-toolbar-row">
                            <label class="oxsl-range"><span>From</span><input type="date" v-model="filter_start_date" :max="filter_end_date || null" @change="onDateEdited"></label>
                            <label class="oxsl-range"><span>To</span><input type="date" v-model="filter_end_date" :min="filter_start_date || null" @change="onDateEdited"></label>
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
                                    <th>#</th>
                                    <th>Product</th>
                                    <th class="text-end">Quantity</th>
                                    <th class="text-end">Free</th>
                                    <th class="text-end">Returned</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n"><td colspan="5"><div class="oxsl-skel"></div></td></tr>
                                </template>
                                <tr v-else-if="!productWiseSalesList.length">
                                    <td colspan="5">
                                        <div class="oxsl-empty">
                                            <div class="oxsl-empty-ico"><i class="ti ti-package-off"></i></div>
                                            <h6>No product sales found</h6>
                                            <p class="mb-0">Try another product, customer or date range.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in productWiseSalesList" :key="data.product_id || index">
                                    <td>@{{ rowNo(index) }}</td>
                                    <td>
                                        <div class="oxsl-person">
                                            <span class="oxsl-mark" :style="{ '--c': avatarColor(data.product_name) }">@{{ initials(data.product_name) }}</span>
                                            <div>
                                                <div class="oxsl-name">@{{ data.product_name || '—' }}</div>
                                                <span class="oxsl-no">@{{ data.product_code || '—' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end"><span class="oxsl-qty">@{{ qty(data.total_quantity) }}</span></td>
                                    <td class="text-end"><span class="oxsl-free">@{{ qty(data.total_free_quantity) }}</span></td>
                                    <td class="text-end"><span class="oxsl-ret">@{{ qty(data.total_returned_quantity) }}</span></td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && productWiseSalesList.length">
                                <tr>
                                    <td colspan="2" class="text-end">This page</td>
                                    <td class="text-end oxsl-qty">@{{ qty(pageQty) }}</td>
                                    <td class="text-end oxsl-free">@{{ qty(pageFree) }}</td>
                                    <td class="text-end oxsl-ret">@{{ qty(pageReturned) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxsl-cards" v-if="!loading">
                        <div class="oxsl-empty" v-if="!productWiseSalesList.length">
                            <div class="oxsl-empty-ico"><i class="ti ti-package-off"></i></div>
                            <h6>No product sales found</h6>
                        </div>
                        <div class="oxsl-card" v-else v-for="(data, index) in productWiseSalesList" :key="'c' + (data.product_id || index)">
                            <div class="oxsl-card-top">
                                <div>
                                    <div class="oxsl-name">@{{ data.product_name || '—' }}</div>
                                    <span class="oxsl-no">@{{ data.product_code || '—' }}</span>
                                </div>
                                <span class="oxsl-meta">#@{{ rowNo(index) }}</span>
                            </div>
                            <div class="oxsl-card-grid">
                                <div><small>Quantity</small><b>@{{ qty(data.total_quantity) }}</b></div>
                                <div><small>Free</small><b class="oxsl-free">@{{ qty(data.total_free_quantity) }}</b></div>
                                <div><small>Returned</small><b class="oxsl-ret">@{{ qty(data.total_returned_quantity) }}</b></div>
                            </div>
                        </div>
                    </div>

                    <div class="oxsl-foot" v-if="pagination.total">
                        <div class="oxsl-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString('en-IN') }}</b></span>
                            <select v-model="page_length" @change="getProductWiseSalesList(1)">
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
                productWiseSalesList: [],
                productList: [],
                orderList: [],
                deliveryManList: [],
                filter_start_date: ymdLocal(new Date()),
                filter_end_date: ymdLocal(new Date()),
                filter_product_id: '',
                customer_name: '',
                filter_delivered_by: '',
                filter_order_by: '',
                filter_is_outside: '0',
                quickRange: 'today',
                searchTimer: null,
                totals: {
                    total_quantity: 0,
                    total_free_quantity: 0,
                    total_returned_quantity: 0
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
                offset: 4
            },
            computed: {
                pagesNumber: function() {
                    if (!this.pagination.to) {
                        return [];
                    }
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) from = 1;
                    var to = from + (this.offset * 2);
                    if (to >= this.pagination.last_page) to = this.pagination.last_page;
                    var pages = [];
                    while (from <= to) {
                        pages.push(from);
                        from++;
                    }
                    return pages;
                },
                pageQty: function() {
                    return this.productWiseSalesList.reduce(function(sum, item) {
                        return sum + Number(item.total_quantity || 0);
                    }, 0);
                },
                pageFree: function() {
                    return this.productWiseSalesList.reduce(function(sum, item) {
                        return sum + Number(item.total_free_quantity || 0);
                    }, 0);
                },
                pageReturned: function() {
                    return this.productWiseSalesList.reduce(function(sum, item) {
                        return sum + Number(item.total_returned_quantity || 0);
                    }, 0);
                },
                hasFilters: function() {
                    var today = ymdLocal(new Date());
                    return !!(this.filter_product_id || this.customer_name || this.filter_order_by ||
                        this.filter_delivered_by || this.filter_is_outside === '1' ||
                        this.filter_start_date !== today || this.filter_end_date !== today);
                }
            },
            methods: {
                qty: function(value) {
                    var n = Number(value || 0);
                    return n.toLocaleString('en-IN', { maximumFractionDigits: 2 });
                },
                initials: function(name) {
                    var parts = String(name || '?').trim().split(/\s+/).slice(0, 2);
                    return parts.map(function(p) { return p.charAt(0); }).join('').toUpperCase();
                },
                avatarColor: function(name) {
                    var colors = ['#c2185b', '#1f8de8', '#0f9d63', '#7c3aed', '#ea580c', '#0e7490'];
                    var text = String(name || '');
                    var hash = 0;
                    for (var i = 0; i < text.length; i++) hash = (hash + text.charCodeAt(i)) % colors.length;
                    return colors[hash];
                },
                rowNo: function(index) {
                    return ((this.pagination.current_page || 1) - 1) * (this.pagination.per_page || Number(this.page_length)) + index + 1;
                },
                changePage: function(page) {
                    this.getProductWiseSalesList(page);
                },
                onCustomerInput: function() {
                    var self = this;
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(function() {
                        self.getProductWiseSalesList(1);
                    }, 400);
                },
                onDateEdited: function() {
                    this.quickRange = '';
                    this.getProductWiseSalesList(1);
                },
                setQuickRange: function(range) {
                    var end = new Date();
                    var start = new Date();
                    if (range === 'week') start.setDate(end.getDate() - 6);
                    if (range === 'month') start = new Date(end.getFullYear(), end.getMonth(), 1);
                    this.filter_start_date = ymdLocal(start);
                    this.filter_end_date = ymdLocal(end);
                    this.quickRange = range;
                    this.getProductWiseSalesList(1);
                },
                setScope: function(value) {
                    if (this.filter_is_outside === value) return;
                    this.filter_is_outside = value;
                    this.filter_order_by = '';
                    this.filter_delivered_by = '';
                    this.getOrderByList();
                    this.getProductWiseSalesList(1);
                },
                getProductWiseSalesList: function(page) {
                    page = page || 1;
                    this.loading = true;
                    axios.post("{{ route('product-wise-sales-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        start_date: this.filter_start_date,
                        end_date: this.filter_end_date,
                        product_id: this.filter_product_id,
                        customer_name: this.customer_name,
                        delivered_by: this.filter_delivered_by,
                        order_by: this.filter_order_by,
                        is_outside: this.filter_is_outside
                    }).then(function(response) {
                        app.productWiseSalesList = response.data.data || [];
                        app.pagination = response.data.pagination || app.pagination;
                        app.totals = response.data.totals || {
                            total_quantity: 0,
                            total_free_quantity: 0,
                            total_returned_quantity: 0
                        };
                        app.loading = false;
                    }).catch(function() {
                        app.loading = false;
                    });
                },
                getProductList: function() {
                    axios.get('/api/product/list', { params: { platform: 'api' } }).then(function(response) {
                        app.productList = (response.data.data && response.data.data.products) || [];
                    }).catch(function() {});
                },
                getOrderByList: function() {
                    var outside = this.filter_is_outside === '1';
                    var userTypes = outside ? ['outside_salesman'] : ['salesman', 'sales_executive', 'superadmin'];
                    axios.get('/api/get-users', {
                        params: { platform: 'api', user_type: userTypes, customer_type: outside ? 1 : 0 }
                    }).then(function(response) {
                        app.orderList = response.data.data || [];
                    });
                    this.getDeliveryByList();
                },
                getDeliveryByList: function() {
                    var outside = this.filter_is_outside === '1';
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: outside ? ['outside_salesman'] : ['salesman'],
                            customer_type: outside ? 1 : 0
                        }
                    }).then(function(response) {
                        app.deliveryManList = response.data.data || [];
                    });
                },
                resetFilter: function() {
                    var today = ymdLocal(new Date());
                    this.filter_product_id = '';
                    this.customer_name = '';
                    this.filter_delivered_by = '';
                    this.filter_order_by = '';
                    this.filter_is_outside = '0';
                    this.filter_start_date = today;
                    this.filter_end_date = today;
                    this.quickRange = 'today';
                    this.getOrderByList();
                    this.getProductWiseSalesList(1);
                },
                exportQuery: function() {
                    return '?start_date=' + encodeURIComponent(this.filter_start_date || '') +
                        '&end_date=' + encodeURIComponent(this.filter_end_date || '') +
                        '&product_id=' + encodeURIComponent(this.filter_product_id || '') +
                        '&customer_name=' + encodeURIComponent(this.customer_name || '') +
                        '&delivered_by=' + encodeURIComponent(this.filter_delivered_by || '') +
                        '&order_by=' + encodeURIComponent(this.filter_order_by || '') +
                        '&is_outside=' + encodeURIComponent(this.filter_is_outside || '0');
                },
                exportToPDF: function() {
                    window.open("{{ route('product-wise-sales-report.pdf') }}" + this.exportQuery(), '_self');
                },
                exportToExcel: function() {
                    window.open("{{ route('product-wise-sales-report.excel') }}" + this.exportQuery(), '_self');
                },
                getLoggedUserInfo: function() {
                    const userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    const user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin') $('#user_type').text('Super Admin');
                    let userImage = user.data.user_image;
                    const src = userImage ? this.base_url + '/storage/' + userImage : 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                }
            },
            mounted: function() {
                this.getProductWiseSalesList();
                this.getProductList();
                this.getOrderByList();
                this.getLoggedUserInfo();
            }
        });
    </script>
@endsection
