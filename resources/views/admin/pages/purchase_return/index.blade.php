@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    <style>
        .oxpr-head-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .oxpr-tabs {
            display: flex;
            gap: 4px;
            padding: 3px;
            border-radius: 11px;
            background: #f3f6fa;
            border: 1px solid var(--oxo-border);
            overflow-x: auto;
            scrollbar-width: none;
        }

        .oxpr-tabs button {
            height: 30px;
            padding: 0 10px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            font-size: 12.5px;
            font-weight: 600;
            color: #5a6d87;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .oxpr-tabs button .n {
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            font-size: 10.5px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #e3eaf3;
            color: #4a5d78;
        }

        .oxpr-tabs button.active {
            background: #fff;
            color: var(--c, var(--oxo-brand));
            box-shadow: 0 3px 10px -5px rgba(20, 35, 58, .35);
        }

        .oxpr-tabs button.active .n {
            background: var(--c, var(--oxo-brand));
            color: #fff;
        }

        .oxo-status.pending {
            color: #c2410c;
            background: #fff1e6;
        }

        .oxo-status.approved {
            color: var(--oxo-green);
            background: #e5f7ef;
        }

        .oxo-status.rejected {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxpr-no {
            font-weight: 700;
            color: var(--oxo-water);
            cursor: pointer;
        }

        .oxpr-no:hover {
            text-decoration: underline;
        }

        .oxpr-act {
            display: inline-flex;
            gap: 5px;
        }

        .oxpr-act button {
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

        .oxpr-act .view {
            color: var(--oxo-water);
        }

        .oxpr-act .ok {
            color: var(--oxo-green);
        }

        .oxpr-act .no {
            color: #e11d48;
        }

        .oxpr-act .view:hover {
            color: #fff;
            background: var(--oxo-water);
            border-color: var(--oxo-water);
        }

        .oxpr-act .ok:hover {
            color: #fff;
            background: var(--oxo-green);
            border-color: var(--oxo-green);
        }

        .oxpr-act .no:hover {
            color: #fff;
            background: #e11d48;
            border-color: #e11d48;
        }

        /* ---- skin for the existing Bootstrap dialogs on this page ---- */
        .oxo-skin .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxo-skin .modal-header {
            border: 0;
            padding: 13px 16px;
            color: #fff;
            background:
                radial-gradient(300px 140px at 90% 0%, rgba(95, 212, 255, .4), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 35%, #6a2fc9 75%, #1f8de8 100%);
        }

        .oxo-skin.ok .modal-header {
            background: linear-gradient(120deg, #0b7a4d, #0f9d63 55%, #1f8de8);
        }

        .oxo-skin.no .modal-header {
            background: linear-gradient(120deg, #9f1239, #e11d48 60%, #fb7185);
        }

        .oxo-skin .modal-title {
            color: #fff;
            font-size: 15.5px;
            font-weight: 800;
        }

        .oxo-skin .modal-header .btn-close,
        .oxo-skin .modal-header .custom-btn-close {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, .3) !important;
            background: rgba(255, 255, 255, .14) !important;
            color: #fff !important;
            opacity: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
        }

        .oxo-skin .modal-header .custom-btn-close i {
            color: #fff;
        }

        .oxo-skin .modal-body {
            background: #f5f8fc;
            padding: 14px 16px;
        }

        .oxo-skin .modal-footer {
            border-top: 1px solid var(--oxo-border) !important;
            padding: 10px 16px;
            background: #fff;
        }

        .oxo-skin .form-control,
        .oxo-skin .form-select {
            border-radius: 10px;
            border: 1.5px solid #e3eaf3;
            font-size: 13.5px;
        }

        .oxo-skin .form-control:focus,
        .oxo-skin .form-select:focus {
            border-color: var(--oxo-brand);
            box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
        }

        .oxo-skin .table {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            font-size: 13px;
        }

        .oxo-skin .table thead th {
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--oxo-muted);
            background: #fff;
        }

        .oxo-skin .modal-footer .btn {
            height: 36px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            padding: 0 16px;
        }

        .oxo-skin .modal-footer .btn-light {
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
            color: #4a5d78;
        }

        .oxo-skin .modal-footer .btn-primary {
            border: 0;
            background: linear-gradient(135deg, #c2185b, #ff4f8b);
        }

        .oxo-skin .modal-footer .btn-success {
            border: 0;
            background: linear-gradient(135deg, #0b7a4d, #0f9d63);
        }

        .oxo-skin .modal-footer .btn-danger {
            border: 0;
            background: linear-gradient(135deg, #be123c, #e11d48);
        }

        @media (max-width: 575.98px) {
            .oxpr-head-row .oxo-btn {
                width: 100%;
            }

            .oxpr-tabs {
                flex: 1 1 100%;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="oxpr-head-row">
                        <div>
                            <h4 class="page-title">Purchase Returns</h4>
                            <p class="oxo-sub">Goods sent back to suppliers. Pending returns need approval or rejection.
                            </p>
                        </div>
                        <button type="button" class="oxo-btn oxo-btn-primary" @click="showCreateReturnModal">
                            <i class="ti ti-plus"></i>Create return
                        </button>
                    </div>
                </div>

                <!-- Totals across all matching returns -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                        <span class="oxo-stat-ico"><i class="ti ti-truck-return"></i></span>
                        <div><span>Returns</span><b>@{{ (summary.returns_count || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:50ms">
                        <span class="oxo-stat-ico"><i class="ti ti-packages"></i></span>
                        <div><span>Quantity returned</span><b>@{{ (summary.total_quantity || 0).toLocaleString() }}</b>
                        </div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#c2185b;animation-delay:100ms">
                        <span class="oxo-stat-ico"><i class="ti ti-cash"></i></span>
                        <div><span>Return value</span><b>SR @{{ money(summary.total_amount) }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#f59e0b;animation-delay:150ms">
                        <span class="oxo-stat-ico"><i class="ti ti-hourglass"></i></span>
                        <div><span>Awaiting approval</span><b>@{{ statusCounts.pending }}</b></div>
                    </div>
                </div>

                <!-- List -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search return no, PO no or supplier..." v-model="search"
                                @input="onSearchInput" autocomplete="off">
                            <button type="button" class="clear" v-if="search"
                                @click="search = ''; getPurchaseReturnList(1)" aria-label="Clear search"><i
                                    class="ti ti-x"></i></button>
                        </div>

                        <div class="oxpr-tabs" role="tablist" aria-label="Status">
                            <button type="button" v-for="t in statusTabs" :key="'st' + t.value"
                                :style="{ '--c': t.color }" :class="{ active: return_status === t.value }"
                                @click="setStatus(t.value)">
                                @{{ t.label }} <span class="n">@{{ t.count }}</span>
                            </button>
                        </div>

                        <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                            @click="showFilters = !showFilters">
                            <i class="ti ti-adjustments-horizontal"></i>Filters
                            <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                        </button>

                        <div class="oxo-toolbar-end">
                            <span>Rows</span>
                            <select v-model="page_length" @change="getPurchaseReturnList(1)" aria-label="Rows per page">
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
                            <span>Return date:</span>
                            <button type="button" v-for="p in datePresets" :key="p.key"
                                :class="{ active: activePreset === p.key }" @click="applyPreset(p.key)">@{{ p.label }}</button>
                        </div>
                        <div class="oxo-filter-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr)) auto">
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
                                    <option v-for="s in supplierOptions" :key="'fs' + s.id" :value="s.id">
                                        @{{ s.supplier_name }}</option>
                                </select>
                            </div>
                            <div class="oxo-filter-actions">
                                <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilters"><i
                                        class="ti ti-reload"></i>Reset</button>
                                <button type="button" class="oxo-btn oxo-btn-primary" @click="getPurchaseReturnList(1)"><i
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
                        <table class="oxo-table" id="purchase_return_list">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Return</th>
                                    <th>Purchase</th>
                                    <th>Supplier</th>
                                    <th>Return date</th>
                                    <th class="text-end">Qty</th>
                                    <th class="text-end">Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading && !purchaseReturnList.length">
                                    <tr v-for="n in 6" :key="'sk' + n">
                                        <td colspan="9">
                                            <div class="oxo-skel"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!purchaseReturnList || !purchaseReturnList.length">
                                    <td colspan="9">
                                        <div class="oxo-empty">
                                            <i class="ti ti-truck-return"></i>No purchase returns found
                                            <div class="mt-2"><button type="button" class="oxo-btn oxo-btn-primary"
                                                    @click="showCreateReturnModal"><i class="ti ti-plus"></i>Create
                                                    return</button></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in purchaseReturnList" :key="data.id"
                                    :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                    <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                    <td><span class="oxpr-no"
                                            @click="showReturnDetailsModal(data)">@{{ data.return_no || '-' }}</span></td>
                                    <td>@{{ data.purchase ? data.purchase.purchase_no : '-' }}</td>
                                    <td>
                                        <div class="oxo-cust">
                                            <span class="av"
                                                :style="{ '--c': avatarColor(supplierName(data)) }">@{{ initials(supplierName(data)) }}</span>
                                            <span>@{{ supplierName(data) }}</span>
                                        </div>
                                    </td>
                                    <td>@{{ formatDate(data.return_date) }}</td>
                                    <td class="oxo-money">@{{ data.total_quantity }}</td>
                                    <td class="oxo-money">@{{ money(data.total_amount) }}</td>
                                    <td><span class="oxo-status" :class="statusKey(data)">@{{ statusLabel(data) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="oxpr-act">
                                            <button type="button" class="view" title="View details"
                                                @click="showReturnDetailsModal(data)"><i class="ti ti-eye"></i></button>
                                            <button type="button" class="ok" title="Approve"
                                                v-if="data.return_status === 'pending'"
                                                @click="showApproveReturnModal(data)"><i class="ti ti-check"></i></button>
                                            <button type="button" class="no" title="Reject"
                                                v-if="data.return_status === 'pending'"
                                                @click="showRejectReturnModal(data)"><i class="ti ti-x"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxo-cards">
                        <div class="oxo-empty" v-if="!loading && (!purchaseReturnList || !purchaseReturnList.length)">
                            <i class="ti ti-truck-return"></i>No purchase returns found
                        </div>
                        <div class="oxo-card" v-for="(data, index) in purchaseReturnList" :key="'m' + data.id"
                            :style="{ animationDelay: (index * 20) + 'ms' }">
                            <div class="oxo-card-top">
                                <div class="oxo-order">
                                    <b>@{{ data.return_no || '-' }}</b>
                                    <small>@{{ formatDate(data.return_date) }} · @{{ supplierName(data) }}</small>
                                </div>
                                <span class="oxo-status" :class="statusKey(data)">@{{ statusLabel(data) }}</span>
                            </div>
                            <div class="oxo-card-amounts">
                                <div><small>Purchase</small><b>@{{ data.purchase ? data.purchase.purchase_no : '-' }}</b>
                                </div>
                                <div><small>Qty</small><b>@{{ data.total_quantity }}</b></div>
                                <div><small>Amount</small><b>@{{ money(data.total_amount) }}</b></div>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="button" class="oxo-btn oxo-btn-light flex-fill"
                                    @click="showReturnDetailsModal(data)"><i class="ti ti-eye"></i>View</button>
                                <button type="button" class="oxo-btn oxo-btn-green flex-fill"
                                    v-if="data.return_status === 'pending'" @click="showApproveReturnModal(data)"><i
                                        class="ti ti-check"></i>Approve</button>
                                <button type="button" class="oxo-btn flex-fill"
                                    style="background:#ffe9ee;color:#e11d48" v-if="data.return_status === 'pending'"
                                    @click="showRejectReturnModal(data)"><i class="ti ti-x"></i>Reject</button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="oxo-foot" v-if="pagination.total">
                        <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                            <b>@{{ pagination.total }}</b> returns</span>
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

        <!-- Create Purchase Return Modal -->
        <div class="modal fade oxo-modal oxo-skin" id="create_return_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" style="min-width: 950px; max-height: 90vh;">
                <div class="modal-content" style="max-height: 90vh; display: flex; flex-direction: column;">
                    <div class="modal-header" style="flex-shrink: 0;">
                        <h5 class="modal-title">Create Purchase Return</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body" style="overflow-y: auto; flex: 1 1 auto; max-height: calc(90vh - 120px);">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Select Purchase</label>
                                <select class="form-control" id="select2-purchase-search" style="width: 100%;">
                                    <option value="">Select Purchase</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3" v-if="selectedPurchase && selectedPurchase.purchase_item">
                                <label class="form-label">Return Items</label>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Purchased Qty</th>
                                                <th>Available Qty</th>
                                                <th>Return Qty</th>
                                                <th>Price</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="item in selectedPurchase.purchase_item" :key="item.id">
                                                <td>@{{ item.product ? item.product.product_name : '-' }}</td>
                                                <td>@{{ item.qty }}</td>
                                                <td>@{{ getMaxReturnableQty(item) }}</td>
                                                <td>
                                                    <input type="number" class="form-control"
                                                        :class="{
                                                            'is-invalid': returnItems[item.id] > getMaxReturnableQty(item)
                                                        }"
                                                        v-model.number="returnItems[item.id]"
                                                        :max="getMaxReturnableQty(item)" min="0"
                                                        @input="validateReturnQty(item)" style="width: 120px;">
                                                    <small class="text-danger"
                                                        v-if="returnItems[item.id] > getMaxReturnableQty(item)">
                                                        Max: @{{ getMaxReturnableQty(item) }}
                                                    </small>
                                                </td>
                                                <td>@{{ getEffectiveItemPrice(item).toFixed(2) }}</td>
                                                <td>
                                                    <button class="btn btn-sm btn-primary" @click="addReturnItem(item)"
                                                        :disabled="!returnItems[item.id] || returnItems[item.id] <= 0 || returnItems[item.id] > getMaxReturnableQty(item)"
                                                        v-if="returnItems[item.id] > 0">
                                                        Add
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3" v-if="returnItemsList.length > 0">
                                <label class="form-label">Selected Return Items</label>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Product</th>
                                                <th>Return Qty</th>
                                                <th>Price</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in returnItemsList" :key="index">
                                                <td>@{{ item.product_name }}</td>
                                                <td>@{{ item.return_quantity }}</td>
                                                <td>@{{ parseFloat(item.price || 0).toFixed(2) }}</td>
                                                <td>@{{ parseFloat(item.total || 0).toFixed(2) }}</td>
                                                <td>
                                                    <button class="btn btn-sm btn-danger"
                                                        @click="removeReturnItem(index)">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="3" class="text-end">Total</th>
                                                <th>@{{ parseFloat(calculateReturnTotal()).toFixed(2) }}</th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Return Reason</label>
                                <textarea class="form-control" v-model="returnReason" rows="3" placeholder="Enter reason for return"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="flex-shrink: 0; border-top: 1px solid #dee2e6;">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" @click="createPurchaseReturn"
                            :disabled="returnItemsList.length === 0 || submitting">
                            <span v-if="submitting" class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Create Return
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchase Return Details Modal -->
        <div class="modal fade oxo-modal oxo-skin" id="return_details_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Purchase Return Details</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <template v-if="selectedReturn">
                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <strong>Return No:</strong> @{{ selectedReturn.return_no || '-' }}
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Purchase No:</strong> @{{ selectedReturn.purchase ? selectedReturn.purchase.purchase_no : '-' }}
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Supplier:</strong> @{{ selectedReturn.supplier ? selectedReturn.supplier.supplier_name : '-' }}
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Status:</strong>
                                    <span v-if="selectedReturn.return_status === 'approved'"
                                        class="badge bg-success">Approved</span>
                                    <span v-else-if="selectedReturn.return_status === 'rejected'"
                                        class="badge bg-danger">Rejected</span>
                                    <span v-else class="badge bg-warning">Pending</span>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Return Date:</strong> @{{ formatDate(selectedReturn.return_date) }}
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Total Quantity:</strong> @{{ selectedReturn.total_quantity }}
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Total Amount:</strong> @{{ parseFloat(selectedReturn.total_amount || 0).toFixed(2) }}
                                </div>
                                <div class="col-md-6 mb-2" v-if="selectedReturn.approved_by">
                                    <strong>Approved By:</strong> @{{ selectedReturn.approved_by ? (selectedReturn.approved_by.name || 'Admin') : '-' }}
                                </div>
                            </div>
                            <div class="row mb-3" v-if="selectedReturn.return_reason">
                                <div class="col-md-12">
                                    <strong>Return Reason:</strong>
                                    <p class="text-muted mb-0">@{{ selectedReturn.return_reason }}</p>
                                </div>
                            </div>
                            <div class="row mb-3" v-if="selectedReturn.rejection_reason">
                                <div class="col-md-12">
                                    <strong class="text-danger">Rejection Reason:</strong>
                                    <p class="text-danger mb-0">@{{ selectedReturn.rejection_reason }}</p>
                                </div>
                            </div>
                            <h6 class="mb-2">Returned Items</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Return Qty</th>
                                            <th>Price</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in selectedReturn.return_items" :key="item.id">
                                            <td>@{{ item.product ? item.product.product_name : '-' }}</td>
                                            <td>@{{ item.return_quantity }}</td>
                                            <td>@{{ parseFloat(item.price || 0).toFixed(2) }}</td>
                                            <td>@{{ parseFloat(item.total || 0).toFixed(2) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>



        <!-- Approve Return Modal -->
        <div class="modal fade oxo-modal oxo-skin ok" id="approve_return_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Approve Purchase Return</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <template v-if="returnToApprove">
                            <div class="mb-3">
                                <strong>Return No:</strong> @{{ returnToApprove.return_no || 'Pending' }}
                            </div>
                            <div class="mb-3">
                                <strong>Supplier:</strong> @{{ returnToApprove.supplier ? returnToApprove.supplier.supplier_name : '-' }}
                            </div>
                            <div class="mb-3">
                                <strong>Return Amount:</strong> @{{ parseFloat(returnToApprove.total_amount || 0).toFixed(2) }}
                            </div>
                            <div class="mb-3" v-if="returnToApprove.supplier">
                                <strong>Supplier Balance:</strong> 
                                <span :class="returnToApprove.supplier.balance < 0 ? 'text-danger' : 'text-success'">
                                    @{{ parseFloat(returnToApprove.supplier.balance || 0).toFixed(2) }}
                                </span>
                            </div>
                            <div class="mb-3" v-if="returnToApprove.supplier">
                                <small class="text-muted d-block">
                                    @{{ parseFloat(returnToApprove.total_amount || 0).toFixed(2) }} will be deducted from supplier balance
                                </small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" v-model="approvePassword"
                                    placeholder="Enter password to approve" autocomplete="new-password">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Refund Details</label>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Refund Mode</th>
                                                <th>Amount</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        {{-- <tbody>
                                            <tr v-for="(refund, index) in refundRows" :key="index">
                                                <td>
                                                    <select class="form-select" v-model="refund.refund_mode">
                                                        <option value="{{ config('constants.CASH') }}">Cash</option>
                                                        <option value="{{ config('constants.BANK_TRANSFER_ALRAJHI') }}">TRANSFER ALRAJHI</option>
                                                        <option value="{{ config('constants.BANK_TRANSFER_SAB') }}">TRANSFER SAB</option>
                                                        <option value="{{ config('constants.POS_ALRAJHIS') }}">POS ALRAJHIS</option>
                                                        <option value="{{ config('constants.POS_SAB') }}">POS SAB</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control"
                                                        :class="{ 'is-invalid': !isRefundAmountValid(refund, index) }"
                                                        v-model.number="refund.refund_amount"
                                                        :max="getMaxRefundAmountForRow(index)" min="0"
                                                        step="0.01" @input="validateRefundAmounts">
                                                    <small class="text-danger" v-if="!isRefundAmountValid(refund, index)">
                                                        Invalid amount
                                                    </small>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-danger" @click="removeRefundRow(index)"
                                                        :disabled="refundRows.length === 1">
                                                        <i class="ti ti-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        </tbody> --}}
                                        <tfoot>
                                            <tr>
                                                <th>Total</th>
                                                <th>
                                                    @{{ parseFloat(calculateRefundTotal()).toFixed(2) }}
                                                    <small class="text-danger d-block"
                                                        v-if="calculateRefundTotal() > parseFloat(returnToApprove.total_amount)">
                                                        Exceeds return amount!
                                                    </small>
                                                    <small class="text-danger d-block"
                                                        v-else-if="calculateRefundTotal() < parseFloat(returnToApprove.total_amount)">
                                                        Total must equal return amount (@{{ parseFloat(returnToApprove.total_amount || 0).toFixed(2) }})
                                                    </small>
                                                    <small class="text-success d-block"
                                                        v-else-if="calculateRefundTotal() === parseFloat(returnToApprove.total_amount)">
                                                        ✓ Total matches return amount
                                                    </small>
                                                </th>
                                                <th>
                                                    <button class="btn btn-sm btn-primary" @click="addRefundRow"
                                                        :disabled="calculateRefundTotal() >= parseFloat(returnToApprove.total_amount)">
                                                        <i class="ti ti-plus"></i>
                                                    </button>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-success" @click="approvePurchaseReturn"
                            :disabled="submitting || !approvePassword || !isRefundTotalValid()">
                            <span v-if="submitting" class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Approve Return
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reject Return Modal -->
        <div class="modal fade oxo-modal oxo-skin no" id="reject_return_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Reject Purchase Return</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <template v-if="returnToReject">
                            <div class="mb-3">
                                <strong>Return No:</strong> @{{ returnToReject.return_no || '-' }}
                            </div>
                            <div class="mb-3">
                                <strong>Supplier:</strong> @{{ returnToReject.supplier ? returnToReject.supplier.supplier_name : '-' }}
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rejection Reason</label>
                                <textarea class="form-control" v-model="rejectReason" rows="2" placeholder="Enter reason for rejection"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password (Optional)</label>
                                <input type="password" class="form-control" v-model="rejectPassword"
                                    placeholder="Enter password if required" autocomplete="new-password">
                            </div>
                        </template>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" @click="rejectPurchaseReturn" :disabled="submitting">
                            <span v-if="submitting" class="spinner-border spinner-border-sm me-1" role="status"></span>
                            Reject Return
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
                submitting: false,
                base_url: "{{ url('/') }}",
                purchaseReturnList: [],
                selectedReturn: null,
                returnToApprove: null,
                returnToReject: null,
                refundRows: [{ refund_mode: 'cash', refund_amount: 0 }],
                search: '',
                return_status: '',
                pagination: {
                    total: 0,
                    per_page: 10,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,
                // Create Return Modal
                selectedPurchaseId: null,
                selectedPurchase: null,
                returnItems: {},
                returnItemsList: [],
                returnReason: '',
                // Approve & Reject
                approvePassword: '',
                rejectPassword: '',
                rejectReason: '',
                user_id: null,
                // list filters
                page_length: '10',
                searchTimer: null,
                showFilters: false,
                activePreset: '',
                supplierOptions: [],
                filters: {
                    start_date: '',
                    end_date: '',
                    supplier_id: '',
                },
                summary: {
                    returns_count: 0,
                    total_quantity: 0,
                    total_amount: 0,
                    status_counts: {
                        pending: 0,
                        approved: 0,
                        rejected: 0
                    }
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
            computed: {
                statusCounts: function() {
                    return (this.summary && this.summary.status_counts) || {
                        pending: 0,
                        approved: 0,
                        rejected: 0
                    };
                },
                statusTabs: function() {
                    const c = this.statusCounts;
                    return [{
                            value: '',
                            label: 'All',
                            count: c.pending + c.approved + c.rejected,
                            color: '#c2185b'
                        },
                        {
                            value: 'pending',
                            label: 'Pending',
                            count: c.pending,
                            color: '#c2410c'
                        },
                        {
                            value: 'approved',
                            label: 'Approved',
                            count: c.approved,
                            color: '#0f9d63'
                        },
                        {
                            value: 'rejected',
                            label: 'Rejected',
                            count: c.rejected,
                            color: '#e11d48'
                        },
                    ];
                },
                activeFilterCount: function() {
                    const f = this.filters;
                    return [f.start_date || f.end_date, f.supplier_id].filter(Boolean).length;
                },
                activeChips: function() {
                    const f = this.filters;
                    const chips = [];
                    if (f.start_date || f.end_date) chips.push({
                        key: 'date',
                        label: (f.start_date || '…') + ' → ' + (f.end_date || '…')
                    });
                    if (f.supplier_id) {
                        const s = this.supplierOptions.find(x => x.id == f.supplier_id);
                        chips.push({
                            key: 'supplier_id',
                            label: 'Supplier: ' + (s ? s.supplier_name : f.supplier_id)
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
                }
            },
            methods: {
                getPurchaseReturnList: function(page = 1) {
                    var self = this;
                    if (typeof page !== 'number') page = 1;
                    self.loading = true;
                    var url = "{{ route('purchase-return.list') }}";
                    axios.get(url, {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            return_status: this.return_status,
                            start_date: this.filters.start_date,
                            end_date: this.filters.end_date,
                            supplier_id: this.filters.supplier_id,
                            platform: 'web'
                        }
                    }).then(function(response) {
                        if (response.data.status === 'Success') {
                            self.purchaseReturnList = response.data.data.purchase_returns || [];
                            self.pagination = response.data.data.pagination || self.pagination;
                            if (response.data.data.summary) self.summary = response.data.data.summary;
                        }
                        self.loading = false;
                    }).catch(function(error) {
                        console.error('Error:', error);
                        Vue.$toast.error('Failed to load purchase returns.', 'Error');
                        self.loading = false;
                    });
                },
                loadSupplierOptions: function() {
                    axios.get('/api/supplier/list', {
                        params: {
                            platform: 'api'
                        }
                    }).then(response => {
                        this.supplierOptions = response.data.data || [];
                    }).catch(() => {});
                },
                // wait until typing pauses, and always search from page 1
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getPurchaseReturnList(1), 350);
                },
                setStatus: function(value) {
                    this.return_status = value;
                    this.getPurchaseReturnList(1);
                },
                ymd: function(d) {
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d
                        .getDate()).padStart(2, '0');
                },
                applyPreset: function(key) {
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
                    this.getPurchaseReturnList(1);
                },
                clearFilter: function(key) {
                    if (key === 'date') {
                        this.filters.start_date = '';
                        this.filters.end_date = '';
                        this.activePreset = '';
                    } else {
                        this.filters[key] = '';
                    }
                    this.getPurchaseReturnList(1);
                },
                resetFilters: function() {
                    this.filters = {
                        start_date: '',
                        end_date: '',
                        supplier_id: '',
                    };
                    this.activePreset = '';
                    this.getPurchaseReturnList(1);
                },
                money: function(value) {
                    const n = parseFloat(value) || 0;
                    return n.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },
                rowNumber: function(index) {
                    return (this.pagination.from || 1) + index;
                },
                supplierName: function(r) {
                    return r && r.supplier ? r.supplier.supplier_name : '-';
                },
                initials: function(name) {
                    if (!name || name === '-') return '?';
                    return String(name).trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
                },
                avatarColor: function(name) {
                    const colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                    let h = 0;
                    String(name || '').split('').forEach(ch => h = (h + ch.charCodeAt(0)) % 997);
                    return colors[h % colors.length];
                },
                statusKey: function(r) {
                    return r.return_status === 'approved' ? 'approved' : (r.return_status === 'rejected' ?
                        'rejected' : 'pending');
                },
                statusLabel: function(r) {
                    return {
                        approved: 'Approved',
                        rejected: 'Rejected',
                        pending: 'Pending'
                    } [this.statusKey(r)];
                },
                // getSupplierList: function() {
                //     var self = this;
                //     axios.get('/api/supplier/list').then(function(response) {
                //         if (response.data.status === 'Success') {
                //             self.supplierList = response.data.data.suppliers || response.data.data || [];
                //         }
                //     }).catch(function(error) {
                //         console.error('Error fetching suppliers:', error);
                //     });
                // },
                showCreateReturnModal: function() {
                    this.resetCreateReturnForm();
                    $('#create_return_modal').modal('show');
                    this.$nextTick(function() {
                        this.initSelect2Purchase();
                    });
                },
                initSelect2Purchase: function() {
                    const $sel = $('#select2-purchase-search');
                    if ($sel.hasClass('select2-hidden-accessible')) {
                        $sel.select2('destroy');
                    }
                    $sel.removeData('select2');
                    $sel.off('select2:open select2:close select2:select change');
                    $sel.empty().append('<option value="">Select Purchase</option>');

                    var self = this;
                    $sel.select2({
                        dropdownParent: $('#create_return_modal'),
                        placeholder: 'Type to search purchase by purchase number or supplier',
                        allowClear: true,
                        width: '100%',
                        minimumInputLength: 0,
                        language: {
                            inputTooShort: function() { return 'Type to search...'; },
                            searching: function() { return 'Searching...'; },
                            noResults: function() { return 'No purchases found'; }
                        },
                        ajax: {
                            url: '/api/purchases-for-return',
                            dataType: 'json',
                            delay: 300,
                            type: 'GET',
                            data: function(params) {
                                return {
                                    search: params.term || '',
                                    platform: 'api',
                                    page: params.page || 1,
                                    per_page: 50
                                };
                            },
                            processResults: function(data, params) {
                                if (data.status === 'Success') {
                                    var purchases = data.data.purchases || [];
                                    var pagination = data.data.pagination || {};
                                    return {
                                        results: purchases.map(function(p) {
                                            return {
                                                id: p.id,
                                                text: (p.purchase_no || 'PUR-' + p.id) + ' - ' + (p.supplier ? p.supplier.supplier_name : 'N/A') + ' (Amount: ' + parseFloat(p.total || 0).toFixed(2) + ')',
                                                purchase: p
                                            };
                                        }),
                                        pagination: {
                                            more: pagination.more === true
                                        }
                                    };
                                }
                                return { results: [], pagination: { more: false } };
                            },
                            cache: false
                        }
                    });

                    $sel.on('select2:open', function() {
                        setTimeout(function() {
                            var $searchInput = $('.select2-container--open .select2-search__field');
                            if ($searchInput.length) {
                                $searchInput.focus();
                            }
                        }, 50);
                    });

                    $sel.on('change', function() {
                        var selectedData = $sel.select2('data');
                        if (selectedData && selectedData.length > 0 && selectedData[0].id) {
                            var purchase = selectedData[0].purchase;
                            self.selectedPurchaseId = selectedData[0].id;
                            self.selectedPurchase = purchase;
                            if (purchase && purchase.supplier_id) {
                                self.selectedSupplierId = purchase.supplier_id;
                            }
                            if (purchase && (!purchase.purchase_item || purchase.purchase_item.length === 0)) {
                                self.loadPurchaseDetails();
                            } else {
                                self.setDefaultReturnQuantities();
                            }
                        } else {
                            self.selectedPurchaseId = null;
                            self.selectedPurchase = null;
                            self.returnItems = {};
                            self.returnItemsList = [];
                        }
                    });
                },
                loadPurchaseDetails: function() {
                    if (!this.selectedPurchaseId) return;
                    var self = this;
                    axios.get('/api/purchases-for-return', {
                        params: {
                            platform: 'api',
                            search: this.selectedPurchaseId.toString(),
                            per_page: 100
                        }
                    }).then(function(response) {
                        if (response.data.status === 'Success') {
                            var purchases = response.data.data.purchases || [];
                            var purchase = purchases.find(p => p.id == self.selectedPurchaseId);
                            if (purchase) {
                                self.selectedPurchase = purchase;
                                if (purchase.supplier_id) {
                                    self.selectedSupplierId = purchase.supplier_id;
                                }
                                self.setDefaultReturnQuantities();
                            }
                        }
                    });
                },
                setDefaultReturnQuantities: function() {
                    var self = this;
                    this.returnItems = {};
                    if (this.selectedPurchase && this.selectedPurchase.purchase_item) {
                        this.selectedPurchase.purchase_item.forEach(function(item) {
                            self.$set(self.returnItems, item.id, 0);
                        });
                    }
                },
                getMaxReturnableQty: function(item) {
                    if (item && item.available_qty !== undefined && item.available_qty !== null) {
                        return parseInt(item.available_qty) || 0;
                    }
                    return parseInt(item.qty) || 0;
                },
                getEffectiveItemPrice: function(item) {
                    var qty = parseFloat(item.qty || 1);
                    var total = parseFloat(item.total || 0);
                    var taxAmount = parseFloat(item.tax_amount || 0);

                    if (qty > 0 && total > 0) {
                        return total / qty;
                    }

                    return parseFloat(item.unit_price || 0) + (qty > 0 ? (taxAmount / qty) : 0);
                },
                validateReturnQty: function(item) {
                    var max = this.getMaxReturnableQty(item);
                    var val = this.returnItems[item.id];
                    if (val > max) {
                        this.returnItems[item.id] = max;
                    } else if (val < 0) {
                        this.returnItems[item.id] = 0;
                    }
                },
                addReturnItem: function(item) {
                    var returnQty = parseInt(this.returnItems[item.id]) || 0;
                    if (returnQty <= 0) return;

                    var price = this.getEffectiveItemPrice(item);
                    var total = returnQty * price;

                    var existingIndex = this.returnItemsList.findIndex(r => r.purchase_item_id === item.id);
                    if (existingIndex > -1) {
                        this.returnItemsList[existingIndex].return_quantity = returnQty;
                        this.returnItemsList[existingIndex].price = price;
                        this.returnItemsList[existingIndex].total = total;
                    } else {
                        this.returnItemsList.push({
                            purchase_item_id: item.id,
                            product_id: item.product_id,
                            product_name: item.product ? item.product.product_name : 'Product #' + item.product_id,
                            return_quantity: returnQty,
                            price: price,
                            total: total
                        });
                    }
                },
                removeReturnItem: function(index) {
                    this.returnItemsList.splice(index, 1);
                },
                calculateReturnTotal: function() {
                    return this.returnItemsList.reduce(function(acc, item) {
                        return acc + (parseFloat(item.total) || 0);
                    }, 0);
                },
                resetCreateReturnForm: function() {
                    this.selectedPurchaseId = null;
                    this.selectedPurchase = null;
                    this.returnItems = {};
                    this.returnItemsList = [];
                    this.returnReason = '';
                    const $sel = $('#select2-purchase-search');
                    if ($sel.hasClass('select2-hidden-accessible')) {
                        $sel.val(null).trigger('change');
                    }
                },
                createPurchaseReturn: function() {
                    if (this.returnItemsList.length === 0) {
                        if (window.Vue && Vue.$toast) Vue.$toast.error('Please add items to return', 'Error');
                        else alert('Please add items to return');
                        return;
                    }
                    if (!this.selectedSupplierId) {
                        if (window.Vue && Vue.$toast) Vue.$toast.error('Please select a supplier', 'Error');
                        else alert('Please select a supplier');
                        return;
                    }

                    var self = this;
                    self.submitting = true;
                    var url = "{{ route('purchase-return.create') }}";
                    var data = {
                        purchase_id: this.selectedPurchaseId,
                        return_items: JSON.stringify(this.returnItemsList.map(item => ({
                            purchase_item_id: item.purchase_item_id,
                            product_id: item.product_id,
                            return_quantity: item.return_quantity,
                            price: item.price
                        }))),
                        return_reason: this.returnReason,
                        user_id: this.user_id,
                        returned_by: this.user_id
                    };

                    axios.post(url, data).then(function(response) {
                        self.submitting = false;
                        if (response.data.status === 'Success') {
                            if (window.Vue && Vue.$toast) Vue.$toast.success('Purchase return created successfully', 'Success');
                            $('#create_return_modal').modal('hide');
                            self.getPurchaseReturnList();
                            self.resetCreateReturnForm();
                        } else {
                            if (window.Vue && Vue.$toast) Vue.$toast.error(response.data.message || 'Failed to create return', 'Error');
                            else alert(response.data.message || 'Failed to create return');
                        }
                    }).catch(function(error) {
                        self.submitting = false;
                        console.error('Error:', error);
                        var msg = error.response?.data?.message || error.message || 'Error creating return';
                        if (window.Vue && Vue.$toast) Vue.$toast.error(msg, 'Error');
                        else alert(msg);
                    });
                },
                showReturnDetailsModal: function(data) {
                    var self = this;
                    var url = "{{ route('purchase-return.details') }}";
                    axios.get(url, {
                        params: { return_id: data.id }
                    }).then(function(response) {
                        if (response.data.status === 'Success') {
                            self.selectedReturn = response.data.data;
                            $('#return_details_modal').modal('show');
                        }
                    }).catch(function(error) {
                        console.error('Error:', error);
                    });
                },
                showApproveReturnModal: function(data) {
                    this.returnToApprove = data;
                    this.approvePassword = '';
                    // Auto-populate refund row with full return amount
                    var returnAmount = parseFloat(data.total_amount || 0);
                    this.refundRows = [{ refund_mode: 'cash', refund_amount: returnAmount }];
                    $('#approve_return_modal').modal('show');
                },

                addRefundRow: function() {
                    this.refundRows.push({ refund_mode: 'cash', refund_amount: 0 });
                },

                removeRefundRow: function(index) {
                    if (this.refundRows.length > 1) {
                        this.refundRows.splice(index, 1);
                    }
                },

                calculateRefundTotal: function() {
                    return this.refundRows.reduce(function(sum, row) {
                        return sum + parseFloat(row.refund_amount || 0);
                    }, 0);
                },

                getMaxRefundAmountForRow: function(index) {
                    if (!this.returnToApprove) return 0;
                    var totalReturnAmount = parseFloat(this.returnToApprove.total_amount || 0);
                    var currentTotal = this.calculateRefundTotal();
                    var currentRowAmount = parseFloat(this.refundRows[index].refund_amount || 0);
                    return Math.max(0, totalReturnAmount - (currentTotal - currentRowAmount));
                },

                isRefundAmountValid: function(refund, index) {
                    if (!this.returnToApprove) return true;
                    var amount = parseFloat(refund.refund_amount || 0);
                    var maxForRow = this.getMaxRefundAmountForRow(index);
                    return amount >= 0 && amount <= maxForRow;
                },

                isRefundTotalValid: function() {
                    if (!this.returnToApprove) return false;
                    var totalReturnAmount = parseFloat(this.returnToApprove.total_amount || 0);
                    return Math.abs(this.calculateRefundTotal() - totalReturnAmount) < 0.01;
                },

                validateRefundAmounts: function() {
                    // Real-time validation handled by isRefundAmountValid
                },

                // approvePurchaseReturn: function() {
                //     var self = this;
                //     self.submitting = true;
                //     var url = "{{ route('purchase-return.approve') }}";
                //     var data = {
                //         return_id: this.returnToApprove.id,
                //         user_id: this.user_id,
                //         password: this.approvePassword
                //     };
                //     axios.post(url, data).then(function(response) {
                //         self.submitting = false;
                //         if (response.data.status === 'Success') {
                //             if (window.Vue && Vue.$toast) Vue.$toast.success('Purchase return approved successfully', 'Success');
                //             $('#approve_return_modal').modal('hide');
                //             self.getPurchaseReturnList();
                //         } else {
                //             if (window.Vue && Vue.$toast) Vue.$toast.error(response.data.message || 'Failed to approve return', 'Error');
                //         }
                //     }).catch(function(error) {
                //         self.submitting = false;
                //         console.error('Error:', error);
                //         var msg = error.response?.data?.message || error.message || 'Error approving return';
                //         if (window.Vue && Vue.$toast) Vue.$toast.error(msg, 'Error');
                //     });
                // },

                approvePurchaseReturn: function() {
                if (!this.approvePassword) {
                    if (window.Vue && Vue.$toast) Vue.$toast.error('Please enter password', 'Error');
                    return;
                }
                if (!this.isRefundTotalValid()) {
                    var total = this.calculateRefundTotal();
                    var returnAmount = parseFloat(this.returnToApprove.total_amount || 0);
                    var msg = total > returnAmount
                        ? 'Total refund amount exceeds return amount'
                        : 'Total refund amount must equal return amount (' + returnAmount.toFixed(2) + ')';
                    if (window.Vue && Vue.$toast) Vue.$toast.error(msg, 'Error');
                    return;
                }

                var self = this;
                self.submitting = true;
                var url = "{{ route('purchase-return.approve') }}";
                var data = {
                    return_id: this.returnToApprove.id,
                    user_id: this.user_id,
                    password: this.approvePassword,
                    refund_rows: JSON.stringify(this.refundRows.map(function(row) {
                        return {
                            refund_mode: row.refund_mode,
                            refund_amount: row.refund_amount
                        };
                    }))
                };

                axios.post(url, data).then(function(response) {
                    self.submitting = false;
                    if (response.data.status === 'Success') {
                        if (window.Vue && Vue.$toast) Vue.$toast.success('Purchase return approved successfully', 'Success');
                        $('#approve_return_modal').modal('hide');
                        self.getPurchaseReturnList();
                    } else {
                        if (window.Vue && Vue.$toast) Vue.$toast.error(response.data.message || 'Failed to approve return', 'Error');
                    }
                }).catch(function(error) {
                    self.submitting = false;
                    var msg = error.response?.data?.message || error.message || 'Error approving return';
                    if (window.Vue && Vue.$toast) Vue.$toast.error(msg, 'Error');
                });
            },
                showRejectReturnModal: function(data) {
                    this.returnToReject = data;
                    this.rejectPassword = '';
                    this.rejectReason = '';
                    $('#reject_return_modal').modal('show');
                },
                rejectPurchaseReturn: function() {
                    var self = this;
                    self.submitting = true;
                    var url = "{{ route('purchase-return.reject') }}";
                    var data = {
                        return_id: this.returnToReject.id,
                        user_id: this.user_id,
                        password: this.rejectPassword,
                        rejection_reason: this.rejectReason
                    };
                    axios.post(url, data).then(function(response) {
                        self.submitting = false;
                        if (response.data.status === 'Success') {
                            if (window.Vue && Vue.$toast) Vue.$toast.success('Purchase return rejected successfully', 'Success');
                            $('#reject_return_modal').modal('hide');
                            self.getPurchaseReturnList();
                        } else {
                            if (window.Vue && Vue.$toast) Vue.$toast.error(response.data.message || 'Failed to reject return', 'Error');
                        }
                    }).catch(function(error) {
                        self.submitting = false;
                        console.error('Error:', error);
                        var msg = error.response?.data?.message || error.message || 'Error rejecting return';
                        if (window.Vue && Vue.$toast) Vue.$toast.error(msg, 'Error');
                    });
                },
                formatDate: function(date) {
                    if (!date) return '-';
                    if (typeof moment !== 'undefined') {
                        return moment(date).format('M/D/YYYY');
                    }
                    var d = new Date(date);
                    return isNaN(d.getTime()) ? date : (d.getMonth() + 1) + '/' + d.getDate() + '/' + d.getFullYear();
                },
                changePage: function(page) {
                    this.pagination.current_page = page;
                    this.getPurchaseReturnList(page);
                },
                getLoggedUserInfo: function() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        try {
                            const user = JSON.parse(userJson);
                            this.user_id = user.data ? user.data.id : (user.id || null);
                        } catch (e) {}
                    }
                }
            },
            mounted: function() {
                this.getPurchaseReturnList();
                this.getLoggedUserInfo();
                this.loadSupplierOptions();
            }
        });
    </script>
@endsection
