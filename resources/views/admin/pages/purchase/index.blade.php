@extends('admin.layout.base')
@section('main-content')
<link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
<style>
    .oxpu-head-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .oxpu-fy {
        height: 38px;
        border-radius: 11px;
        border: 1.5px solid var(--oxo-border);
        background: #fff;
        font-size: 13px;
        font-weight: 600;
        color: #34465f;
        padding: 0 30px 0 10px;
        max-width: 200px;
    }

    .oxpu-po {
        font-weight: 700;
        color: var(--oxo-water);
        text-decoration: none;
        display: inline-block;
    }

    a.oxpu-po:hover {
        color: var(--oxo-brand);
        text-decoration: underline;
    }

    .oxpu-ref {
        display: block;
        font-size: 11px;
        color: var(--oxo-muted);
    }

    .oxpu-act {
        display: inline-flex;
        gap: 6px;
    }

    .oxpu-act button {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        border: 1px solid #e3eaf3;
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        transition: all .2s;
    }

    .oxpu-act .view {
        color: var(--oxo-water);
    }

    .oxpu-act .edit {
        color: var(--oxo-brand);
    }

    .oxpu-act .view:hover {
        color: #fff;
        background: var(--oxo-water);
        border-color: var(--oxo-water);
    }

    .oxpu-act .edit:hover {
        color: #fff;
        background: var(--oxo-brand);
        border-color: var(--oxo-brand);
    }

    .oxpu-info {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 10px;
    }

    .oxpu-info div {
        padding: 10px 12px;
        border-radius: 12px;
        background: #fff;
        border: 1px solid var(--oxo-border);
        min-width: 0;
    }

    .oxpu-info small {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: var(--oxo-muted);
    }

    .oxpu-info b {
        display: block;
        font-size: 13.5px;
        color: var(--oxo-ink);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .oxpu-info .grand b {
        font-size: 16px;
        color: var(--oxo-brand);
    }

    .oxpu-wait {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 3px;
        padding: 2px 7px;
        border-radius: 999px;
        font-size: 10.5px;
        font-weight: 700;
        color: #e11d48;
        background: #ffe9ee;
        white-space: nowrap;
    }

    /* ---------- add / edit purchase form (oxpf-) ---------- */
    .oxpf-grid4 {
        display: grid;
        grid-template-columns: 160px 170px 1fr 1fr;
        gap: 10px;
    }

    .oxo-modal label,
    .oxpf-ml {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #4a5d78;
        margin-bottom: 4px;
    }

    #add_purchase .form-control,
    #add_purchase .form-select {
        height: 36px;
        font-size: 13.5px;
        border-radius: 10px;
        border: 1.5px solid #e3eaf3;
        background-color: #fbfdff;
    }

    #add_purchase .form-control:focus,
    #add_purchase .form-select:focus {
        background-color: #fff;
        border-color: var(--oxo-brand);
        box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
    }

    #add_purchase .form-control[readonly] {
        background: #f3f6fa;
        font-weight: 700;
        color: var(--oxo-water);
    }

    #add_purchase .form-control:disabled,
    #add_purchase .form-select:disabled {
        background: #f3f6fa;
        color: #8aa0ba;
    }

    #add_purchase .form-control.is-invalid,
    #add_purchase .form-select.is-invalid {
        border-color: #f3a3b5;
    }

    #add_purchase .err {
        display: block;
        font-size: 11.5px;
        color: #e11d48;
        margin-top: 3px;
    }

    .oxpf-hint {
        font-size: 12px;
        color: var(--oxo-muted);
    }

    .oxpf-hint b {
        color: var(--oxo-brand);
    }

    .oxpf-items-head,
    .oxpf-item {
        display: grid;
        grid-template-columns: minmax(200px, 2.4fr) 90px 120px 140px 120px 40px;
        gap: 8px;
        align-items: center;
    }

    .oxpf-items-head {
        padding: 0 8px 6px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: var(--oxo-muted);
    }

    .oxpf-item {
        padding: 8px;
        border-radius: 12px;
        border: 1px solid var(--oxo-border);
        background: #fbfcfe;
        margin-bottom: 6px;
        animation: oxoUp .25s ease both;
    }

    .oxpf-item.missing {
        border-color: #f3a3b5;
        background: #fff7f9;
    }

    .oxo-modal .oxpf-item label.oxpf-ml {
        display: none;
    }

    .oxpf-line {
        text-align: right;
    }

    .oxpf-line b {
        font-size: 14px;
        color: var(--oxo-ink);
    }

    .oxpf-split {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 10px;
        align-items: start;
    }

    .oxpf-pay {
        display: grid;
        grid-template-columns: 1fr 1.3fr 40px;
        gap: 8px;
        padding: 8px;
        border-radius: 12px;
        border: 1px solid var(--oxo-border);
        background: #fbfcfe;
        margin-bottom: 6px;
    }

    .oxpf-pay.locked {
        opacity: .75;
    }

    .oxpf-pay .oxpf-ml {
        display: block;
    }

    .oxpf-sum {
        padding: 12px 14px;
        border-radius: 14px;
        background: #fff;
        border: 1px solid var(--oxo-border);
    }

    .oxpf-sum-line {
        display: flex;
        justify-content: space-between;
        padding: 4px 0;
        font-size: 13px;
        color: #4a5d78;
    }

    .oxpf-sum-line b {
        color: var(--oxo-ink);
    }

    .oxpf-sum-line.short b {
        color: #c2410c;
    }

    .oxpf-sum-line.over b {
        color: #e11d48;
    }

    .oxpf-sum-line.ok b {
        color: var(--oxo-green);
    }

    .oxpf-grand {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 6px -14px;
        padding: 10px 14px;
        background: linear-gradient(135deg, #fff5f9, #f1f7ff);
        border-top: 1px dashed #f3dbe6;
        border-bottom: 1px dashed #f3dbe6;
    }

    .oxpf-grand span {
        font-size: 13px;
        font-weight: 700;
        color: var(--oxo-ink);
    }

    .oxpf-grand b {
        font-size: 20px;
        font-weight: 800;
        color: var(--oxo-brand);
    }

    .oxpf-msg {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-top: 8px;
        padding: 8px 10px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
    }

    .oxpf-msg.ok {
        color: var(--oxo-green);
        background: #e5f7ef;
    }

    .oxpf-msg.short {
        color: #c2410c;
        background: #fff1e6;
    }

    .oxpf-msg.over {
        color: #e11d48;
        background: #ffe9ee;
    }

    @media (max-width: 991.98px) {
        .oxpf-grid4 {
            grid-template-columns: 1fr 1fr;
        }

        .oxpf-split {
            grid-template-columns: 1fr;
        }

        .oxpf-items-head {
            display: none;
        }

        .oxpf-item {
            grid-template-columns: 1fr 1fr;
        }

        .oxpf-item>div:first-child {
            grid-column: 1 / -1;
        }

        .oxo-modal .oxpf-item label.oxpf-ml {
            display: block;
        }

        .oxpf-line {
            text-align: left;
        }
    }

    @media (max-width: 575.98px) {
        .oxpf-grid4 {
            grid-template-columns: 1fr;
        }

        .oxpf-pay {
            grid-template-columns: 1fr 1fr 34px;
        }
    }

    @media (max-width: 767.98px) {
        .oxpu-info {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 575.98px) {
        .oxpu-head-row .oxo-btn {
            width: 100%;
        }

        .oxpu-fy {
            max-width: none;
            flex: 1 1 100%;
        }
    }
</style>

<div id="app">
    <div class="page-wrapper">
        <div class="content oxo">

            <!-- Page Header -->
            <div class="page-header">
                <div class="oxpu-head-row">
                    <div>
                        <h4 class="page-title">Purchases</h4>
                        <p class="oxo-sub">Purchase orders from suppliers, what was paid and what's still owed.</p>
                    </div>
                    <button type="button" class="oxo-btn oxo-btn-primary" v-on:click="showEditPurchseModal(0)">
                        <i class="ti ti-plus"></i>New purchase
                    </button>
                </div>
            </div>

            <!-- Totals across all matching purchases -->
            <div class="oxo-stats">
                <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                    <span class="oxo-stat-ico"><i class="ti ti-file-invoice"></i></span>
                    <div><span>Purchases</span><b>@{{ (summary.purchases_count || 0).toLocaleString() }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#14233a;animation-delay:50ms">
                    <span class="oxo-stat-ico"><i class="ti ti-sum"></i></span>
                    <div><span>Total value</span><b>SR @{{ money(summary.total_amount) }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:100ms">
                    <span class="oxo-stat-ico"><i class="ti ti-cash"></i></span>
                    <div><span>Paid</span><b>SR @{{ money(summary.paid_amount) }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#e11d48;animation-delay:150ms">
                    <span class="oxo-stat-ico"><i class="ti ti-alert-circle"></i></span>
                    <div><span>Balance due</span><b>SR @{{ money(summary.balance_amount) }}</b></div>
                </div>
            </div>

            <!-- List -->
            <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                <div class="oxo-toolbar">
                    <div class="oxo-search">
                        <i class="ti ti-search"></i>
                        <input type="text" placeholder="Search PO no or supplier..." v-model="search"
                            @input="onSearchInput" autocomplete="off">
                        <button type="button" class="clear" v-if="search" @click="search = ''; getPurchaseList(1)"
                            aria-label="Clear search"><i class="ti ti-x"></i></button>
                    </div>

                    <select class="oxpu-fy" v-model="financial_year_id" @change="getPurchaseList(1)"
                        aria-label="Financial year">
                        <option value="">Current financial year</option>
                        <option v-for="year in financialYearList" :key="'fy' + year.id" :value="year.id">
                            @{{ year.name }}</option>
                    </select>

                    <div class="oxo-seg" aria-label="Balance">
                        <button type="button" :class="{ active: filters.balance === '' }"
                            @click="setFilter('balance', '')">All</button>
                        <button type="button" :class="{ active: filters.balance === 'due' }"
                            @click="setFilter('balance', 'due')"><i class="ti ti-alert-circle"></i>Unpaid</button>
                        <button type="button" :class="{ active: filters.balance === 'settled' }"
                            @click="setFilter('balance', 'settled')"><i class="ti ti-circle-check"></i>Paid</button>
                    </div>

                    <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                        @click="showFilters = !showFilters">
                        <i class="ti ti-adjustments-horizontal"></i>Filters
                        <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                    </button>

                    <div class="oxo-toolbar-end">
                        <span>Rows</span>
                        <select v-model="page_length" @change="getPurchaseList(1)" aria-label="Rows per page">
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
                        <span>Purchase date:</span>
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
                            <label>Supplier</label>
                            <select class="form-select" v-model="filters.supplier_id">
                                <option value="">All suppliers</option>
                                <option v-for="s in supplierList" :key="'fs' + s.id" :value="s.id">
                                    @{{ s.supplier_name }}</option>
                            </select>
                        </div>
                        <div>
                            <label>Payment status</label>
                            <select class="form-select" v-model="filters.payment_status">
                                <option value="">All statuses</option>
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div>
                            <label>Paid level</label>
                            <select class="form-select" v-model="filters.paid_status">
                                <option value="">All</option>
                                <option value="non_paid">Non Paid</option>
                                <option value="partial_paid">Partial Paid</option>
                                <option value="full_paid">Full Paid</option>
                            </select>
                        </div>
                        <div class="oxo-filter-actions">
                            <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilters"><i
                                    class="ti ti-reload"></i>Reset</button>
                            <button type="button" class="oxo-btn oxo-btn-primary" @click="getPurchaseList(1)"><i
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
                    <table class="oxo-table" id="purchase_list">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Purchase</th>
                                <th>Supplier</th>
                                <th>Date</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Paid</th>
                                <th class="text-end">Balance</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loading && !purchaseList.length">
                                <tr v-for="n in 8" :key="'sk' + n">
                                    <td colspan="9">
                                        <div class="oxo-skel"></div>
                                    </td>
                                </tr>
                            </template>
                            <tr v-else-if="!purchaseList || !purchaseList.length">
                                <td colspan="9">
                                    <div class="oxo-empty"><i class="ti ti-file-off"></i>No purchases found</div>
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in purchaseList" :key="data.id"
                                :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                <td>
                                    <a :href="base_url + '/admin/purchase-info/' + data.id" class="oxpu-po">@{{ data.purchase_no }}</a>
                                    <span class="oxpu-ref" v-if="data.invoice_number">Ref @{{ data.invoice_number }}</span>
                                </td>
                                <td>
                                    <div class="oxo-cust">
                                        <span class="av"
                                            :style="{ '--c': avatarColor(supplierName(data)) }">@{{ initials(supplierName(data)) }}</span>
                                        <div class="oxo-order" style="min-width:0">
                                            <span
                                                style="font-weight:600;color:#14233a;overflow:hidden;text-overflow:ellipsis">@{{ supplierName(data) }}</span>
                                            <small v-if="data.supplier">@{{ data.supplier.supplier_code }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>@{{ formatDate(data.purchase_date) }}</td>
                                <td class="oxo-money">@{{ money(data.total) }}</td>
                                <td class="oxo-money" :class="Number(data.payment_total) > 0 ? 'paid' : 'zero'">
                                    @{{ money(data.payment_total) }}
                                    <div class="oxo-paybar ms-auto"
                                        :style="{ '--c': Number(data.balance_amount) > 0 ? '#f59e0b' : '#0f9d63' }">
                                        <span :style="{ width: paidPct(data) + '%' }"></span>
                                    </div>
                                    <div v-if="hasPendingApproval(data)">
                                        <span class="oxpu-wait"><i class="ti ti-clock"></i>Approval Waiting</span>
                                    </div>
                                </td>
                                <td class="oxo-money" :class="Number(data.balance_amount) > 0 ? 'due' : 'zero'">
                                    @{{ money(data.balance_amount) }}</td>
                                <td>
                                    <span class="oxo-status" :class="statusKey(data)">@{{ statusLabel(data) }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="oxpu-act">
                                        <button type="button" class="view" title="View purchase"
                                            v-on:click="showPurchaseListModal(data)"><i class="ti ti-eye"></i></button>
                                        {{-- <button type="button" class="edit" title="Edit purchase"
                                            v-on:click="showEditPurchseModal(data)"><i class="ti ti-edit"></i></button> --}}
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile cards -->
                <div class="oxo-cards">
                    <div class="oxo-empty" v-if="!loading && (!purchaseList || !purchaseList.length)">
                        <i class="ti ti-file-off"></i>No purchases found
                    </div>
                    <div class="oxo-card" v-for="(data, index) in purchaseList" :key="'m' + data.id"
                        :style="{ animationDelay: (index * 20) + 'ms' }">
                        <div class="oxo-card-top">
                            <div class="oxo-order">
                                <a :href="base_url + '/admin/purchase-info/' + data.id" class="oxpu-po">@{{ data.purchase_no }}</a>
                                <small>@{{ formatDate(data.purchase_date) }} · @{{ supplierName(data) }}</small>
                            </div>
                            <span class="oxo-status" :class="statusKey(data)">@{{ statusLabel(data) }}</span>
                        </div>
                        <div class="oxo-card-amounts">
                            <div><small>Total</small><b>@{{ money(data.total) }}</b></div>
                            <div>
                                <small>Paid</small>
                                <b class="text-success">@{{ money(data.payment_total) }}</b>
                                <div v-if="hasPendingApproval(data)">
                                    <span class="oxpu-wait">Approval Waiting</span>
                                </div>
                            </div>
                            <div><small>Balance</small><b
                                    :class="Number(data.balance_amount) > 0 ? 'text-danger' : ''">@{{ money(data.balance_amount) }}</b>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="oxo-btn oxo-btn-light flex-fill"
                                v-on:click="showPurchaseListModal(data)"><i class="ti ti-eye"></i>View</button>
                            <button type="button" class="oxo-edit flex-fill justify-content-center" style="height:36px"
                                v-on:click="showEditPurchseModal(data)"><i class="ti ti-edit"></i>Edit</button>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="oxo-foot" v-if="pagination.total">
                    <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                        <b>@{{ pagination.total }}</b> purchases</span>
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
    <!-- /Page Wrapper -->

    <!-- Add/Edit purchase -->
    <div class="modal fade oxo-modal" id="add_purchase" role="dialog">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="oxo-mhead">
                    <span class="ico"><i class="ti" :class="id ? 'ti-edit' : 'ti-file-plus'"></i></span>
                    <div style="min-width:0">
                        <h5>@{{ modelHeading }}<template v-if="purchase_no"> · @{{ purchase_no }}</template></h5>
                        <p>Add the items received, then record how they were paid. Fields marked * are required.</p>
                    </div>
                    <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                            class="ti ti-x"></i></button>
                </div>
                <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post"
                    class="d-flex flex-column" style="min-height:0">
                    <div class="oxo-mbody">

                        <div class="alert alert-danger py-2 mb-2" v-if="formErrors['general']">
                            @{{ formErrors['general'] }}</div>

                        <!-- Details -->
                        <div class="oxo-box">
                            <div class="oxpf-grid4">
                                <div>
                                    <label>Purchase ref. no <span class="text-danger">*</span></label>
                                    <input type="text" v-model="purchase_no" class="form-control"
                                        v-validate.initial="purchase_no" data-rules="required" name="purchase_no"
                                        placeholder="Auto" readonly>
                                    <span class="err" v-if="formErrors['purchase_no']">@{{ formErrors['purchase_no'] }}</span>
                                    <span class="err"
                                        v-if="errors.has('purchase_no')">@{{ errors.first('purchase_no') }}</span>
                                </div>
                                <div>
                                    <label>Purchase date <span class="text-danger">*</span></label>
                                    <input type="date" v-model="purchase_date" class="form-control" name="purchase_date"
                                        v-validate.initial="purchase_date" data-rules="required"
                                        :class="{ 'is-invalid': errors.has('purchase_date') }">
                                    <span class="err"
                                        v-if="formErrors['purchase_date']">@{{ formErrors['purchase_date'] }}</span>
                                    <span class="err"
                                        v-if="errors.has('purchase_date')">@{{ errors.first('purchase_date') }}</span>
                                </div>
                                <div>
                                    <label>Supplier <span class="text-danger">*</span></label>
                                    <select v-model="supplier_id" class="form-select" name="supplier_id"
                                        v-validate.initial="supplier_id" data-rules="required"
                                        :class="{ 'is-invalid': errors.has('supplier_id') }">
                                        <option value="">Choose supplier</option>
                                        <option v-for="item in supplierList" :key="'ps' + item.id" :value="item.id">
                                            @{{ item.supplier_name }}</option>
                                    </select>
                                    <span class="err" v-if="formErrors['supplier_id']">@{{ formErrors['supplier_id'] }}</span>
                                    <span class="err"
                                        v-if="errors.has('supplier_id')">@{{ errors.first('supplier_id') }}</span>
                                </div>
                                <div>
                                    <label>Remarks</label>
                                    <input type="text" v-model="remarks" class="form-control"
                                        placeholder="e.g. supplier invoice no">
                                </div>
                            </div>
                        </div>

                        <!-- Items -->
                        <div class="oxo-box" style="--c:#1f8de8">
                            <div class="oxo-box-head">
                                <h6><i class="ti ti-package"></i>Items (@{{ product_rows.length }})</h6>
                                <span class="oxpf-hint" v-if="formErrors['product_id']"><i
                                        class="ti ti-alert-circle"></i> @{{ formErrors['product_id'] }}</span>
                            </div>

                            <div class="oxpf-items-head">
                                <span>Product</span><span>Qty</span><span>Unit price</span><span>Tax</span><span
                                    class="text-end">Line total</span><span></span>
                            </div>
                            <div class="oxpf-item" v-for="(row, index) in product_rows" :key="'pr' + index"
                                :class="{ missing: !row.product_id && formErrors['product_id'] }">
                                <div>
                                    <label class="oxpf-ml">Product</label>
                                    <select v-model="row.product_id" class="form-select"
                                        @change="onProductSelect(index)">
                                        <option value="">Choose product</option>
                                        <option v-for="product in productList" :key="'pp' + product.id"
                                            :value="product.id">@{{ product.product_name }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="oxpf-ml">Qty</label>
                                    <input type="number" class="form-control" v-model="row.qty" placeholder="0"
                                        min="0">
                                </div>
                                <div>
                                    <label class="oxpf-ml">Unit price</label>
                                    <input type="number" class="form-control" v-model="row.unit_price"
                                        placeholder="0.00" step="any" min="0">
                                </div>
                                <div>
                                    <label class="oxpf-ml">Tax</label>
                                    <select v-model="row.tax_id" class="form-select">
                                        <option :value="0">No tax</option>
                                        <option v-for="item in taxList" :key="'tx' + item.id" :value="item.id">
                                            @{{ item.name }}</option>
                                    </select>
                                </div>
                                <div class="oxpf-line">
                                    <label class="oxpf-ml">Line total</label>
                                    <b>@{{ money(calculateTotal(row)) }}</b>
                                </div>
                                <div class="text-end">
                                    <button type="button" class="oxo-del" style="margin-top:0" title="Remove item"
                                        v-if="product_rows.length > 1" @click="removeRow(index)"><i
                                            class="ti ti-trash"></i></button>
                                </div>
                            </div>
                            <button type="button" class="oxo-btn oxo-btn-soft mt-1" @click="addRow"><i
                                    class="ti ti-plus"></i>Add item</button>
                        </div>

                        <!-- Payments + summary -->
                        <div class="oxpf-split">
                            <div class="oxo-box mb-0" style="--c:#0f9d63">
                                <div class="oxo-box-head">
                                    <h6><i class="ti ti-cash"></i>Payment</h6>
                                    <span class="oxpf-hint">Use <b>Credit</b> for any amount not paid now</span>
                                </div>
                                <div class="oxpf-pay" v-for="(row, index) in payment_rows" :key="'pay' + index"
                                    :class="{ locked: row.disabled }">
                                    <div>
                                        <label class="oxpf-ml d-block">Amount (SR)</label>
                                        <input type="number" placeholder="0.00" class="form-control fw-bold"
                                            v-model.number="row.amount_taken" min="0" step="0.01"
                                            :disabled="row.disabled">
                                    </div>
                                    <div>
                                        <label class="oxpf-ml d-block">Mode</label>
                                        <select class="form-select" v-model="row.payment_mode" :disabled="row.disabled">
                                            <option value="">Choose mode</option>
                                            <option value="{{ config('constants.CASH') }}">Cash</option>
                                            <option value="{{ config('constants.CREDIT') }}">Credit (pay later)</option>
                                            <option value="{{ config('constants.BANK_TRANSFER_ALRAJHI') }}">Transfer
                                                Alrajhi</option>
                                            <option value="{{ config('constants.BANK_TRANSFER_SAB') }}">Transfer SAB
                                            </option>
                                            <option value="{{ config('constants.POS_ALRAJHIS') }}">POS Alrajhi</option>
                                            <option value="{{ config('constants.POS_SAB') }}">POS SAB</option>
                                        </select>
                                    </div>
                                    <div class="d-flex align-items-end">
                                        <button type="button" class="oxo-del" style="margin-top:0" title="Remove payment"
                                            v-if="payment_rows.length > 1" @click="removePaymentRow(index)"><i
                                                class="ti ti-trash"></i></button>
                                    </div>
                                </div>
                                <button type="button" class="oxo-btn oxo-btn-soft mt-1" @click="addPaymentRow"
                                    :disabled="remainingToAllocate <= 0.009"><i class="ti ti-plus"></i>Split payment
                                    <template v-if="remainingToAllocate > 0.009">(SR
                                        @{{ money(remainingToAllocate) }} left)</template></button>
                            </div>

                            <div class="oxpf-sum">
                                <div class="oxpf-sum-line"><span>Subtotal</span><b>SR @{{ money(subtotal) }}</b></div>
                                <div class="oxpf-sum-line"><span>Tax</span><b>SR @{{ money(taxTotal) }}</b></div>
                                <div class="oxpf-sum-line" v-if="Math.abs(roundOff) >= 0.005">
                                    <span>Round off</span>
                                    <b>@{{ roundOff > 0 ? '+' : '-' }}SR @{{ money(Math.abs(roundOff)) }}</b>
                                </div>
                                <div class="oxpf-grand"><span>Grand total</span><b>SR @{{ money(grandTotal) }}</b>
                                </div>
                                <div class="oxpf-sum-line"><span>Allocated to payments</span><b
                                        class="text-success">SR @{{ money(totalAllocated) }}</b></div>
                                <div class="oxpf-sum-line" :class="allocState"><span>@{{ remainingToAllocate < -0.009 ?
                                    'Over by' : 'Remaining' }}</span><b>SR
                                        @{{ money(Math.abs(remainingToAllocate)) }}</b></div>
                                <div class="oxpf-msg" :class="allocState">
                                    <i class="ti"
                                        :class="allocState === 'ok' ? 'ti-circle-check' : 'ti-alert-circle'"></i>
                                    <span v-if="grandTotal <= 0">Add items to see the total.</span>
                                    <span v-else-if="allocState === 'ok'">Payments match the grand total.</span>
                                    <span v-else-if="allocState === 'over'">Payments are more than the grand
                                        total.</span>
                                    <span v-else>Payments must add up to the grand total before saving.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="oxo-btn oxo-btn-primary"
                            :disabled="!isTotalPaidEqualToGrandTotal || submit_button_flag"
                            :title="!isTotalPaidEqualToGrandTotal ? 'Payments must equal the grand total' : ''">
                            <span v-if="submit_button_flag" class="oxo-spin"></span><i v-else class="ti"
                                :class="id ? 'ti-device-floppy' : 'ti-check'"></i>@{{ modelBtn }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- /Add New Source -->

<!-- View Purchase -->
<div class="modal fade oxo-modal" id="add_purchase_list" role="dialog">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="oxo-mhead">
                <span class="ico"><i class="ti ti-file-invoice"></i></span>
                <div style="min-width:0">
                    <h5>Purchase @{{ selectedPurchase ? selectedPurchase.purchase_no : '' }}</h5>
                    <p class="text-truncate" v-if="selectedPurchase">@{{ supplierName(selectedPurchase) }}</p>
                </div>
                <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                        class="ti ti-x"></i></button>
            </div>
            <div class="oxo-mbody">
                <template v-if="selectedPurchase">
                    <div class="oxpu-info">
                        <div><small>Ref. no</small><b>@{{ selectedPurchase.invoice_number || '-' }}</b></div>
                        <div><small>Date</small><b>@{{ formatDate(selectedPurchase.purchase_date) }}</b></div>
                        <div><small>Status</small><b><span class="oxo-status"
                                    :class="statusKey(selectedPurchase)">@{{ statusLabel(selectedPurchase) }}</span></b>
                        </div>
                        <div class="grand"><small>Grand total</small><b>SR
                                @{{ money(selectedPurchaseGrandTotal) }}</b></div>
                    </div>

                    <div class="oxo-box" style="--c:#1f8de8">
                        <div class="oxo-box-head">
                            <h6><i class="ti ti-package"></i>Items
                                (@{{ (selectedPurchase.purchase_item || []).length }})</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="oxo-mini">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="r">Qty</th>
                                        <th class="r">Unit price</th>
                                        <th class="r">Tax</th>
                                        <th class="r">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in selectedPurchase.purchase_item" :key="item.id">
                                        <td>@{{ item.product ? item.product.product_name : 'N/A' }}</td>
                                        <td class="r">@{{ item.qty }}</td>
                                        <td class="r">@{{ money(item.unit_price) }}</td>
                                        <td class="r">@{{ money(item.tax_amount) }}</td>
                                        <td class="r fw-bold">@{{ money(item.total) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="oxo-totals">
                        <div class="oxo-total"><small>Total</small><b>SR @{{ money(selectedPurchase.total) }}</b></div>
                        <div class="oxo-total paid">
                            <small>Paid</small>
                            <b>SR @{{ money(selectedPurchase.payment_total) }}</b>
                            <div v-if="hasPendingApproval(selectedPurchase)">
                                <span class="oxpu-wait"><i class="ti ti-clock"></i>Approval Waiting</span>
                            </div>
                        </div>
                        <div class="oxo-total" :class="{ due: Number(selectedPurchase.balance_amount) > 0 }">
                            <small>Balance</small><b>SR @{{ money(selectedPurchase.balance_amount) }}</b>
                        </div>
                    </div>

                    <div class="oxo-box mt-2 mb-0" v-if="selectedPurchase.remarks">
                        <small style="font-size:11px;font-weight:700;color:#7a8aa0;text-transform:uppercase">Remarks</small>
                        <div style="font-size:13px;color:#34465f">@{{ selectedPurchase.remarks }}</div>
                    </div>
                </template>
                <div class="oxo-empty" v-else><i class="ti ti-file-off"></i>No purchase data available.</div>
            </div>
            <div class="oxo-mfoot">
                <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Close</button>
                {{-- <button type="button" class="oxo-btn oxo-btn-primary" v-if="selectedPurchase"
                    @click="editFromView"><i class="ti ti-edit"></i>Edit purchase</button> --}}
            </div>
        </div>
    </div>
</div>
<!-- /View Purchase -->

</div>
@endsection

@section('script')
<script>
    var app = new Vue({
        el: '#app',
        data: {
            supplierList: [],
            productList: [],
            purchaseList: [],
            taxList: [],
            financialYearList: [],
            product_rows: [{
                product_id: '',
                unit_price: 0,
                qty: 0,
                tax_id: 0
            }],
            accounts: [],
            filter_account_id: '',
            payment_rows: [{
                payment_id: '',
                amount_taken: 0,
                payment_mode: '',
                disabled: false,
            }],
            purchase_no: "",
            invoice_number: "",
            supplier_id: "",
            purchase_date: "",
            remarks: "",
            id: '',
            selectedPurchase: null,
            user_id: '',

            modelHeading: '',
            modelBtn: '',
            base_url: "{{ url('/') }}",


            formSubmitted: false,
            submit_button_flag: false,

            search: '',
            financial_year_id: '',
            page_length: '10',

            pagination: {
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
            },
            offset: 4,
            formErrors: {},


            purchaseReferenceNo: "",

            loading: false,
            searchTimer: null,
            showFilters: false,
            activePreset: '',
            filters: {
                start_date: '',
                end_date: '',
                supplier_id: '',
                payment_status: '',
                paid_status: '',
                balance: '',
            },
            summary: {
                purchases_count: 0,
                total_amount: 0,
                paid_amount: 0,
                balance_amount: 0
            },
            datePresets: [{
                    key: 'today',
                    label: 'Today'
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
        mounted() {
            this.purchase_date = this.getTodayDate();

            this.getFinancialYears();
            this.loadAccounts();
            this.getLoggedUserInfo();
            this.getProductList();
            this.getSupplierList();
            this.getPurchaseList();
            this.getTaxList();

            $('#add_purchase').on('hidden.bs.modal', () => {
                this.resetForm();
            });
        },
        methods: {


            async loadAccounts() {
                try {
                    const response = await axios.get('/api/accounting/cash-bank-accounts-list');
                    if (response.data.status === 'Success') {
                        this.accounts = response.data.data;
                    }
                } catch (error) {
                    console.error('Error loading accounts:', error);
                }
            },
            formatNumber(value) {
                const num = parseFloat(value);
                return Number.isInteger(num) ? num.toString() : num.toFixed(2);
            },

            // getInvoiceDisplayValue(value) {
            //     const rawValue = (value ?? '').toString().trim().toUpperCase();
            //     return rawValue.replace(/^IN/i, '');
            // },

            formatDate(dateString) {
                if (!dateString) return 'N/A';

                const date = new Date(dateString);

                return date.toLocaleDateString('en-GB');
            },
            getTodayDate() {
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
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === "super_admin") {
                        $('#user_type').text('Super Admin');
                    }
                    let userImage = user.data.user_image;
                    if (userImage) {
                        $('#user_image').attr('src', this.base_url + '/storage/' + userImage);
                        $('#user_image_header').attr('src', this.base_url + '/storage/' +
                            userImage);
                    } else {
                        const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                        $('#user_image').attr('src', defaultImg);
                        $('#user_image_header').attr('src', defaultImg);
                    }
                }
            },
            validateBeforeSubmit() {
                if (this.submit_button_flag) return;
                this.$validator.validateAll();

                const invalidRow = this.product_rows.find(row => !row.product_id || row.product_id === '');

                if (invalidRow) {
                    this.formErrors['product_id'] = "Please select a product.";
                    return;
                }

                // Only proceed if there are no validation errors
                if (!this.errors.any()) {
                    this.submit_button_flag = true;
                    this.createPurchase();
                }
            },


            createPurchase() {
                const formData = new FormData();
                formData.append("purchase_no", app.purchase_no);
                formData.append("invoice_number", app.invoice_number);
                formData.append("purchase_date", app.purchase_date);
                formData.append("supplier_id", app.supplier_id);
                formData.append("remarks", app.remarks);
                formData.append("product_rows", JSON.stringify(this.product_rows));
                formData.append("payment_rows", JSON.stringify(this.payment_rows));
                formData.append("id", app.id);
                formData.append("user_id", this.user_id);

                app.submit_button_flag = true;
                // app.formErrors = {};

                if (app.id > 0) {
                    formData.append("_method", "put");
                    formData.append("id", app.id);

                    axios.post("/api/purchase/update", formData)
                        .then(response => {
                            app.showAPIResponse(response);
                        })
                        .catch(error => {
                            // app.submit_button_flag = false;
                            console.error("Error updating purchase:", error);
                            this.$toast.error(error.response.data.message);
                        });

                } else {
                    axios.post("/api/purchase/store", formData)
                        .then(response => {
                            app.showAPIResponse(response);
                        })
                        .catch(error => {
                            app.submit_button_flag = false;
                            if (error.response && error.response.data) {
                                Vue.$toast.error(error.response.data.message, 'Error Alert');
                            } else {
                                Vue.$toast.error('Something went wrong.', 'Error Alert');
                            }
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

                    this.getPurchaseList();
                    app.resetForm();

                    $('#add_purchase').modal('hide');
                } else {
                    Vue.$toast.error(response.data.message, 'Error Alert');
                    app.submit_button_flag = false;
                    // app.formErrors = {
                    //     ...app.formErrors,
                    //     general: response.data.message
                    // };
                }
                app.submit_button_flag = false;
            },

            // handleRequestError(error, action = 'store') {
            //     let message = 'Something went wrong while saving the purchase.';

            //     if (error.response && error.response.data && error.response.data.message) {
            //         message = error.response.data.message;
            //     }

            //     Vue.$toast.error(message, 'Error Alert');
            //     app.formErrors = {
            //         ...app.formErrors,
            //         general: message
            //     };

            //     if (error.response && error.response.data && error.response.data.errors) {
            //         app.formErrors = {
            //             ...app.formErrors,
            //             ...error.response.data.errors
            //         };
            //     }
            // },

            showEditPurchseModal(data) {
                if (data.id > 0) {
                    app.purchase_no = data.purchase_no;
                    app.invoice_number = data.invoice_number;
                    app.purchase_date = data.purchase_date;
                    app.supplier_id = data.supplier_id;
                    app.remarks = data.remarks;
                    app.id = data.id;

                    // Populate product_rows with purchase_item array
                    app.product_rows = data.purchase_item && data.purchase_item.length > 0 ?
                        data.purchase_item.map(item => ({
                            product_id: item.product_id || '',
                            unit_price: parseFloat(item.unit_price) || 0,
                            qty: parseFloat(item.qty) || 0,
                            tax_id: parseFloat(item.tax_id) || 0
                        })) : [{
                            product_id: '',
                            unit_price: 0,
                            qty: 1,
                            tax_id: 0
                        }];

                    // Populate payment_rows with purchase_payment array
                    app.payment_rows = data.purchase_payment && data.purchase_payment.length > 0 ?
                        data.purchase_payment.map(payment => ({
                            payment_id: payment.id || '',
                            amount_taken: parseFloat(payment.amount_taken) || 0,
                            payment_mode: payment.payment_mode || '',
                            disabled: payment.disabled || false
                        })) : [{
                            payment_id: '',
                            amount_taken: 0,
                            payment_mode: '',
                            disabled: false
                        }];

                    app.formSubmitted = false;
                    app.formErrors = {};

                    app.modelHeading = "Edit Purchase";
                    app.modelBtn = "Update";
                    $('#add_purchase').modal('show');

                    console.log(app.id);
                } else {
                    app.resetForm();
                    app.getPurchaseReferenceNo();
                    app.modelHeading = "Add Purchase";
                    app.modelBtn = "Create";

                    $('#add_purchase').modal('show');
                }

            },

            showPurchaseListModal(data) {
                if (data && data.id > 0) {
                    this.selectedPurchase = data;
                    $('#add_purchase_list').modal('show');
                }
            },

            getProductList(platform) {
                axios.get('/api/product/list', {
                        params: {
                            platform: 'api',
                            productType: 'Raw Material'
                        }
                    })
                    .then(response => {
                        app.productList = response.data.data.products;
                        if (this.productList.length > 0 && this.product_rows.length > 0) {
                            const firstProduct = this.productList[0];
                            this.product_rows[0].product_id = firstProduct.id;
                            this.product_rows[0].unit_price = parseFloat(firstProduct.unit_price) || 0;
                            this.product_rows[0].qty = parseFloat(firstProduct.quantity) || 1;
                            this.product_rows[0].tax_id = parseFloat(firstProduct.tax_id) || 0;
                        }
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },
            getSupplierList() {
                axios.get('/api/supplier/list', {
                        params: {
                            platform: 'api'
                        }
                    })
                    .then(response => {
                        app.supplierList = response.data.data;
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },
            getTaxList() {
                axios.get('/api/tax/list', {
                        params: {
                            platform: 'api'
                        }
                    })
                    .then(response => {
                        app.taxList = response.data.data;
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },
            changePage: function(page) {
                this.getPurchaseList(page);
            },
            getPurchaseList: function(page = 1) {
                const url = "/api/purchase/list";
                if (typeof page !== 'number') page = 1;
                this.loading = true;

                axios.get(url, {
                    params: {
                        page: page,
                        page_length: this.page_length,
                        search: this.search,
                        financial_year_id: this.financial_year_id,
                        start_date: this.filters.start_date,
                        end_date: this.filters.end_date,
                        supplier_id: this.filters.supplier_id,
                        payment_status: this.filters.payment_status,
                        paid_status: this.filters.paid_status,
                        balance: this.filters.balance,
                    }
                }).then(response => {
                    app.purchaseList = response.data.data.purchases;
                    app.pagination = response.data.data.pagination;
                    if (response.data.data.summary) app.summary = response.data.data.summary;
                    app.loading = false;
                }).catch(() => {
                    app.loading = false;
                    Vue.$toast.error('Failed to load purchases.', 'Error');
                });
            },
            // wait until typing pauses, and always search from page 1
            onSearchInput() {
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => this.getPurchaseList(1), 350);
            },
            setFilter(key, value) {
                this.filters[key] = value;
                this.getPurchaseList(1);
            },
            ymd(d) {
                return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate())
                    .padStart(2, '0');
            },
            applyPreset(key) {
                const now = new Date();
                let from = new Date(now),
                    to = new Date(now);
                if (key === 'week') {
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
                this.getPurchaseList(1);
            },
            clearFilter(key) {
                if (key === 'date') {
                    this.filters.start_date = '';
                    this.filters.end_date = '';
                    this.activePreset = '';
                } else if (key === 'financial_year_id') {
                    this.financial_year_id = '';
                } else {
                    this.filters[key] = '';
                }
                this.getPurchaseList(1);
            },
            resetFilters() {
                this.filters = {
                    start_date: '',
                    end_date: '',
                    supplier_id: '',
                    payment_status: '',
                    paid_status: '',
                    balance: '',
                };
                this.activePreset = '';
                this.getPurchaseList(1);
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
            supplierName(p) {
                return p && p.supplier ? p.supplier.supplier_name : 'N/A';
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
            paidPct(p) {
                const total = parseFloat(p.total) || 0;
                if (!total) return 0;
                return Math.min(100, ((parseFloat(p.payment_total) || 0) / total) * 100);
            },
            hasPendingApproval(p) {
                return ((p && p.purchase_payment) || []).some(
                    pay => String(pay.payment_mode || '').toLowerCase() !== 'credit' && !!pay.is_approval_waiting
                );
            },
            statusKey(p) {
                const bal = parseFloat(p.balance_amount) || 0;
                const paid = parseFloat(p.payment_total) || 0;
                if (bal <= 0) return 'paid';
                return paid > 0 ? 'partial' : 'unpaid';
            },
            statusLabel(p) {
                return {
                    paid: 'Paid',
                    partial: 'Partly paid',
                    unpaid: 'Unpaid'
                } [this.statusKey(p)];
            },
            editFromView() {
                const p = this.selectedPurchase;
                if (!p) return;
                // wait for the view dialog to finish closing, otherwise Bootstrap leaves a stuck backdrop
                $('#add_purchase_list').one('hidden.bs.modal', () => this.showEditPurchseModal(p));
                $('#add_purchase_list').modal('hide');
            },

            getFinancialYears: function() {
                const url = "/api/financial-year/list";

                axios.get(url, {
                    params: {
                        platform: 'api',
                        search: this.search,
                    }
                }).then(response => {
                    app.financialYearList = response.data.data;

                    app.loading = false;
                });
            },
            onProductSelect(index) {
                const selectedId = this.product_rows[index].product_id;
                const selectedProduct = this.productList.find(p => p.id === selectedId);
                console.log(selectedProduct);


                if (selectedProduct) {
                    this.product_rows[index].unit_price = selectedProduct.unit_price;
                    this.product_rows[index].qty = selectedProduct.quantity ?? 1;
                    this.product_rows[index].tax_id = selectedProduct.tax_id;
                } else {
                    this.product_rows[index].unit_price = 0;
                    this.product_rows[index].qty = 0;
                    this.product_rows[index].tax_id = 0;
                }
            },

            addRow() {
                this.product_rows.push({
                    product_id: '',
                    unit_price: 0,
                    qty: 0,
                    tax_id: 0
                });
            },

            removeRow(index) {
                this.product_rows.splice(index, 1);
            },
            calculateTotal(row) {
                const qty = parseFloat(row.qty) || 0;
                const unitPrice = parseFloat(row.unit_price) || 0;
                const tax = this.taxList.find(t => t.id === row.tax_id)?.tax || 0; // Fetch tax percentage
                const base = qty * unitPrice;
                const taxAmount = (base * tax) / 100;
                return base + taxAmount;
            },
            addPaymentRow() {
                const totalPaid = this.payment_rows.reduce((sum, row) => sum + (parseFloat(row
                    .amount_taken) || 0), 0);
                this.remainingAmount = Math.max(0, this.grandTotal - totalPaid);

                // Disable the last row before adding a new one (if there are any rows)
                if (this.payment_rows.length > 0) {
                    this.$set(this.payment_rows, this.payment_rows.length - 1, {
                        ...this.payment_rows[this.payment_rows.length - 1],
                        disabled: true // Disable the last row
                    });
                }

                // Add new row
                this.$set(this.payment_rows, this.payment_rows.length, {
                    payment_id: null,
                    amount_taken: this.remainingAmount > 0 ? this.remainingAmount.toFixed(
                        2) : 0.00,
                    payment_mode: '',
                    disabled: false // New row is not disabled
                });
            },
            removePaymentRow(index) {
                if (this.payment_rows.length <= 1) {
                    console.log('removeRow1: Cannot remove last row');
                    return;
                }

                // Remove the selected row
                this.payment_rows.splice(index, 1);

                // Recalculate total paid
                let totalPaid = this.payment_rows.reduce((sum, row) => sum + (parseFloat(row
                    .amount_taken) || 0), 0);
                this.remainingAmount = Math.max(0, this.grandTotal - totalPaid);
                console.log('removeRow1: index=', index, 'totalPaid=', totalPaid,
                    'remainingAmount=', this.remainingAmount);

                if (this.payment_rows.length === 1) {
                    // If only one row remains, set its amount_taken to grandTotal and enable it
                    this.$set(this.payment_rows[0], 'amount_taken', this.grandTotal.toFixed(2));
                    this.$set(this.payment_rows[0], 'disabled', false);
                    console.log('removeRow1: One row left, set amount_taken to grandTotal=', this
                        .grandTotal, 'and enabled');
                } else {
                    // Set amount_taken of the last row to remainingAmount and enable it
                    const lastRowIndex = this.payment_rows.length - 1;
                    let sumExceptLast = this.payment_rows.slice(0, lastRowIndex).reduce(
                        (sum, row) => sum + (parseFloat(row.amount_taken) || 0), 0
                    );
                    let newLastAmount = this.grandTotal - sumExceptLast;
                    this.$set(this.payment_rows[lastRowIndex], 'amount_taken', newLastAmount
                        .toFixed(2));
                    this.$set(this.payment_rows[lastRowIndex], 'disabled', false);
                    console.log('removeRow1: Updated last row amount_taken =', newLastAmount,
                        'and enabled');
                }
            },
            amountTakenChanged() {
                const totalPaid = this.payment_rows.reduce((sum, row) => sum + (parseFloat(row
                    .amount_taken) || 0), 0);
                this.remainingAmount = Math.max(0, this.grandTotal - totalPaid);
                console.log('amountTakenChanged: totalPaid=', totalPaid, 'remainingAmount=', this
                    .remainingAmount);
            },
            updatePaymentRows() {
                // Update the last payment row's amount_taken to match grandTotal minus other payments
                if (this.payment_rows.length === 1) {
                    this.$set(this.payment_rows[0], 'amount_taken', this.grandTotal.toFixed(2));
                    this.$set(this.payment_rows[0], 'disabled', false);
                } else {
                    const lastRowIndex = this.payment_rows.length - 1;
                    const sumExceptLast = this.payment_rows.slice(0, lastRowIndex).reduce(
                        (sum, row) => sum + (parseFloat(row.amount_taken) || 0), 0
                    );
                    const newLastAmount = Math.max(0, this.grandTotal - sumExceptLast);
                    this.$set(this.payment_rows[lastRowIndex], 'amount_taken', newLastAmount.toFixed(2));
                    this.$set(this.payment_rows[lastRowIndex], 'disabled', false);
                }
            },

            getPurchaseReferenceNo() {
                const url = "/api/next-purchase-ref";

                axios.get(url).then(response => {
                        app.purchaseReferenceNo = response.data.data.purchase_ref_code;
                        app.purchase_no = response.data.data.purchase_ref_code;

                        // console.log(app.purchaseReferenceNo);
                    })
                    .catch(error => {
                        console.error(error);
                    });
            },


            resetForm() {
                app.supplier_id = '';
                app.purchase_date = this.getTodayDate();
                app.purchase_no = '';
                app.invoice_number = '';
                app.remarks = '';
                app.id = '';
                this.product_rows = [{
                    product_id: '',
                    unit_price: 0,
                    qty: 0,
                    tax_id: 0
                }];
                this.payment_rows = [{
                    payment_id: '',
                    amount_taken: 0,
                    payment_mode: '',
                    disabled: false
                }];
                app.selectedPurchase = '';

                app.formSubmitted = false;
                app.formErrors = {};

                if (this.errors && this.errors.clear) {
                    this.errors.clear();
                }
            },
        },
        computed: {
            activeFilterCount: function() {
                const f = this.filters;
                return [f.start_date || f.end_date, f.supplier_id, f.payment_status, f.paid_status].filter(Boolean).length;
            },
            activeChips: function() {
                const f = this.filters;
                const chips = [];
                if (this.financial_year_id) {
                    const y = this.financialYearList.find(x => x.id == this.financial_year_id);
                    chips.push({
                        key: 'financial_year_id',
                        label: 'Year: ' + (y ? y.name : this.financial_year_id)
                    });
                }
                if (f.balance) chips.push({
                    key: 'balance',
                    label: f.balance === 'due' ? 'Unpaid' : 'Paid'
                });
                if (f.start_date || f.end_date) chips.push({
                    key: 'date',
                    label: (f.start_date || '…') + ' → ' + (f.end_date || '…')
                });
                if (f.supplier_id) {
                    const s = (this.supplierList || []).find(x => x.id == f.supplier_id);
                    chips.push({
                        key: 'supplier_id',
                        label: 'Supplier: ' + (s ? s.supplier_name : f.supplier_id)
                    });
                }
                if (f.payment_status) chips.push({
                    key: 'payment_status',
                    label: 'Status: ' + f.payment_status
                });
                if (f.paid_status) {
                    const paidMap = { non_paid: 'Non Paid', partial_paid: 'Partial Paid', full_paid: 'Full Paid' };
                    chips.push({
                        key: 'paid_status',
                        label: paidMap[f.paid_status] || f.paid_status
                    });
                }
                return chips;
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
            },
            subtotal() {
                return this.product_rows.reduce((sum, row) => {
                    const qty = parseFloat(row.qty) || 0;
                    const unit = parseFloat(row.unit_price) || 0;
                    return sum + (qty * unit);
                }, 0);
            },
            taxTotal() {
                return this.product_rows.reduce((sum, row) => {
                    const qty = parseFloat(row.qty) || 0;
                    const unit = parseFloat(row.unit_price) || 0;
                    const tax = this.taxList.find(t => t.id === row.tax_id)?.tax || 0;
                    return sum + ((qty * unit * tax) / 100);
                }, 0);
            },
            rawGrandTotal() {
                return Math.round(((this.subtotal + this.taxTotal) + 1e-9) * 100) / 100;
            },
            grandTotal() {
                return Math.round(this.rawGrandTotal);
            },
            roundOff() {
                return Math.round((this.grandTotal - this.rawGrandTotal) * 100) / 100;
            },
            totalAllocated() {
                return this.payment_rows.reduce((sum, row) => sum + (parseFloat(row.amount_taken) || 0), 0);
            },
            remainingToAllocate() {
                return this.grandTotal - this.totalAllocated;
            },
            allocState() {
                if (Math.abs(this.remainingToAllocate) < 0.01 && this.grandTotal > 0) return 'ok';
                return this.remainingToAllocate < 0 ? 'over' : 'short';
            },
            isTotalPaidEqualToGrandTotal() {
                const totalPaid = this.payment_rows.reduce((sum, row) => sum + (parseFloat(row
                    .amount_taken) || 0), 0);
                return Math.abs(totalPaid - this.grandTotal) < 0.01;
            },
            selectedPurchaseGrandTotal() {
                if (!this.selectedPurchase) {
                    return '0.00';
                }
                if (this.selectedPurchase.total != null) {
                    return (parseFloat(this.selectedPurchase.total) || 0).toFixed(2);
                }
                if (!this.selectedPurchase.purchase_item || this.selectedPurchase.purchase_item.length === 0) {
                    return '0.00';
                }
                const raw = this.selectedPurchase.purchase_item
                    .reduce((sum, item) => sum + parseFloat(item.total || 0), 0);
                return Math.round(Math.round((raw + 1e-9) * 100) / 100).toFixed(2);
            },

        },
        watch: {
            grandTotal(newGrandTotal) {
                this.updatePaymentRows();
            }
        }
    });
</script>
@endsection
