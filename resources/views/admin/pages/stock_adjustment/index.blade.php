@extends('admin.layout.base')
@section('main-content')
<link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
<style>
    .oxsa-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        width: 100%;
    }

    .oxsa-code {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 800;
        color: #1f8de8;
        background: #eef6ff;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        white-space: nowrap;
    }

    .oxsa-type {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .oxsa-type.inc {
        color: #0f9d63;
        background: #e9f8f1;
    }

    .oxsa-type.dec {
        color: #e11d48;
        background: #ffe9ee;
    }

    .oxsa-reason {
        display: inline-block;
        padding: 3px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #34465f;
        background: #f2f5fa;
        white-space: nowrap;
    }

    .oxsa-att {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #1f8de8;
        background: #eef6ff;
        text-decoration: none;
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .oxsa-att:hover {
        background: #1f8de8;
        color: #fff;
    }

    .oxsa-act {
        display: inline-flex;
        gap: 5px;
    }

    .oxsa-act button {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        border: 1px solid var(--oxo-border);
        background: #fff;
        color: #4a5d78;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    .oxsa-act button.view:hover { color: #1f8de8; border-color: #bfe0fc; background: #eef6ff; }
    .oxsa-act button.edit:hover { color: #c2185b; border-color: #f6c4d8; background: #fff0f5; }
    .oxsa-act button.del:hover { color: #e11d48; border-color: #fecdd3; background: #fff1f2; }

    .oxsa-grid3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .oxsa-grid2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .oxsa-item-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 6px;
    }

    .oxsa-item-table thead th {
        padding: 0 6px 4px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        color: #7a8aa0;
        white-space: nowrap;
    }

    .oxsa-item-table tbody td {
        padding: 2px 4px;
        vertical-align: top;
    }

    .oxsa-item-table .form-control,
    .oxsa-item-table .form-select {
        height: 36px;
        font-size: 13px;
        border-radius: 9px;
    }

    .oxsa-ro {
        background: #f1f5f9 !important;
        font-weight: 700;
        color: #14233a;
    }

    .oxsa-diff.bad {
        border-color: #e11d48 !important;
        color: #e11d48 !important;
        background: #fff5f6 !important;
    }

    .oxsa-diff.ok {
        color: #0f9d63 !important;
    }

    .oxsa-row-hint {
        display: block;
        margin-top: 2px;
        font-size: 11px;
        color: #e11d48;
        font-weight: 600;
    }

    .oxsa-sumbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 12px;
        background: #f8fafd;
        border: 1px solid #e8eef5;
        margin-top: 8px;
    }

    .oxsa-sumbar b {
        color: #14233a;
    }

    .oxsa-info-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 12px;
    }

    .oxsa-info-grid > div {
        padding: 9px 11px;
        border-radius: 11px;
        background: #fff;
        border: 1px solid #e8eef5;
    }

    .oxsa-info-grid small {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: #7a8aa0;
    }

    .oxsa-info-grid b {
        font-size: 13.5px;
        color: #14233a;
    }

    .oxsa-preview-img {
        max-width: 100%;
        max-height: 220px;
        border-radius: 10px;
        border: 1px solid #e8eef5;
        object-fit: contain;
    }

    .oxsa-filter-select {
        height: 36px;
        border-radius: 10px;
        border: 1.5px solid var(--oxo-border);
        background: #f8fafd;
        padding: 0 10px;
        font-size: 13px;
        color: var(--oxo-ink);
    }

    .oxsa-filter-date {
        height: 36px;
        border-radius: 10px;
        border: 1.5px solid var(--oxo-border);
        background: #f8fafd;
        padding: 0 10px;
        font-size: 13px;
        color: var(--oxo-ink);
    }

    @media (max-width: 991.98px) {
        .oxsa-grid3, .oxsa-info-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 575.98px) {
        .oxsa-grid3, .oxsa-grid2, .oxsa-info-grid { grid-template-columns: 1fr; }
    }
</style>

<div id="app">
    <div class="page-wrapper">
        <div class="content oxo">

            <div class="page-header">
                <div class="oxsa-head">
                    <div>
                        <h4 class="page-title">Stock Adjustment</h4>
                        <p class="oxo-sub">Adjust stock from Stock Originals for physical counts, damage, expiry, or opening corrections.</p>
                    </div>
                    <button type="button" class="oxo-btn oxo-btn-primary" @click="openCreateModal">
                        <i class="ti ti-plus"></i>New adjustment
                    </button>
                </div>
            </div>

            <div class="oxo-stats">
                <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                    <span class="oxo-stat-ico"><i class="ti ti-adjustments-alt"></i></span>
                    <div><span>Adjustments</span><b>@{{ Number(summary.total_adjustments || 0).toLocaleString() }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:50ms">
                    <span class="oxo-stat-ico"><i class="ti ti-arrow-up-right"></i></span>
                    <div><span>Increases (@{{ summary.increase_count || 0 }})</span><b>SR @{{ money(summary.increase_value) }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#e11d48;animation-delay:100ms">
                    <span class="oxo-stat-ico"><i class="ti ti-arrow-down-right"></i></span>
                    <div><span>Decreases (@{{ summary.decrease_count || 0 }})</span><b>SR @{{ money(summary.decrease_value) }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:150ms">
                    <span class="oxo-stat-ico"><i class="ti ti-scale"></i></span>
                    <div><span>Net stock value</span><b>SR @{{ money(summary.net_value) }}</b></div>
                </div>
            </div>

            <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                <div class="oxo-toolbar">
                    <div class="oxo-search">
                        <i class="ti ti-search"></i>
                        <input type="text" placeholder="Search adjustment no, ref no, product, remarks..."
                            v-model="search" @input="onSearchInput" autocomplete="off">
                        <button type="button" class="clear" v-if="search" @click="search = ''; getAdjustments(1)"
                            aria-label="Clear search"><i class="ti ti-x"></i></button>
                    </div>

                    <select class="oxsa-filter-select" v-model="filters.adjustment_type" @change="getAdjustments(1)">
                        <option value="">All types</option>
                        <option value="increase">Increase</option>
                        <option value="decrease">Decrease</option>
                    </select>

                    <select class="oxsa-filter-select" v-model="filters.reason" @change="getAdjustments(1)">
                        <option value="">All reasons</option>
                        <option v-for="r in reasonOptions" :key="r.value" :value="r.value">@{{ r.label }}</option>
                    </select>

                    <input type="date" class="oxsa-filter-date" v-model="filters.start_date" @change="getAdjustments(1)" title="From date">
                    <input type="date" class="oxsa-filter-date" v-model="filters.end_date" @change="getAdjustments(1)" title="To date">

                    <button type="button" class="oxo-btn oxo-btn-light" v-if="hasFilters" @click="resetFilters">
                        <i class="ti ti-reload"></i>Reset
                    </button>

                    <div class="oxo-toolbar-end">
                        <span>Rows</span>
                        <select v-model="page_length" @change="getAdjustments(1)" aria-label="Rows per page">
                            <option value="10">10</option>
                            <option value="15">15</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                    </div>
                </div>

                <div class="oxo-table-wrap">
                    <table class="oxo-table">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Adjustment</th>
                                <th>Date</th>
                                <th>Type</th>
                                <th>Reason</th>
                                <th>Reference</th>
                                <th class="text-center">Items</th>
                                <th class="text-end">Value</th>
                                <th>Attachment</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loading && !adjustments.length">
                                <tr v-for="n in 6" :key="'sk' + n">
                                    <td colspan="10"><div class="oxo-skel"></div></td>
                                </tr>
                            </template>
                            <tr v-else-if="!adjustments.length">
                                <td colspan="10">
                                    <div class="oxo-empty"><i class="ti ti-adjustments-off"></i>No stock adjustments found</div>
                                </td>
                            </tr>
                            <tr v-else v-for="(row, index) in adjustments" :key="row.id">
                                <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                <td>
                                    <span class="oxsa-code">@{{ row.adjustment_number }}</span>
                                    <small class="d-block text-muted text-truncate" style="max-width:180px" v-if="row.remarks">@{{ row.remarks }}</small>
                                </td>
                                <td>@{{ formatDate(row.adjustment_date) }}</td>
                                <td>
                                    <span class="oxsa-type" :class="row.adjustment_type === 'increase' ? 'inc' : 'dec'">
                                        <i class="ti" :class="row.adjustment_type === 'increase' ? 'ti-arrow-up' : 'ti-arrow-down'"></i>
                                        @{{ row.adjustment_type === 'increase' ? 'Increase' : 'Decrease' }}
                                    </span>
                                </td>
                                <td><span class="oxsa-reason">@{{ row.reason_label }}</span></td>
                                <td>@{{ row.reference_number || '—' }}</td>
                                <td class="text-center fw-bold">@{{ (row.items || []).length }}</td>
                                <td class="oxo-money" :style="{ color: row.adjustment_type === 'increase' ? '#0f9d63' : '#e11d48' }">
                                    @{{ row.adjustment_type === 'increase' ? '+' : '-' }} SR @{{ money(row.total_value) }}
                                </td>
                                <td>
                                    <a v-if="row.attachment_url" :href="row.attachment_url" target="_blank" class="oxsa-att" :title="row.attachment_name || 'View attachment'">
                                        <i class="ti ti-paperclip"></i>@{{ row.attachment_name || 'File' }}
                                    </a>
                                    <span v-else class="text-muted">—</span>
                                </td>
                                <td class="text-end">
                                    <div class="oxsa-act">
                                        <button type="button" class="view" title="View" @click="openViewModal(row)"><i class="ti ti-eye"></i></button>
                                        <button type="button" class="edit" title="Edit" @click="openEditModal(row)"><i class="ti ti-edit"></i></button>
                                        <button type="button" class="del" title="Delete" @click="deleteAdjustment(row)"><i class="ti ti-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="oxo-cards">
                    <div class="oxo-empty" v-if="!loading && !adjustments.length">
                        <i class="ti ti-adjustments-off"></i>No stock adjustments found
                    </div>
                    <div class="oxo-card" v-for="row in adjustments" :key="'m' + row.id">
                        <div class="oxo-card-top">
                            <div>
                                <span class="oxsa-code">@{{ row.adjustment_number }}</span>
                                <small class="d-block mt-1">@{{ formatDate(row.adjustment_date) }} · @{{ row.reason_label }}</small>
                            </div>
                            <span class="oxsa-type" :class="row.adjustment_type === 'increase' ? 'inc' : 'dec'">
                                @{{ row.adjustment_type === 'increase' ? 'Increase' : 'Decrease' }}
                            </span>
                        </div>
                        <div class="oxo-card-amounts">
                            <div><small>Items</small><b>@{{ (row.items || []).length }}</b></div>
                            <div><small>Ref</small><b>@{{ row.reference_number || '—' }}</b></div>
                            <div><small>Value</small><b>SR @{{ money(row.total_value) }}</b></div>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="oxo-btn oxo-btn-light flex-fill" @click="openViewModal(row)"><i class="ti ti-eye"></i>View</button>
                            <button type="button" class="oxo-btn oxo-btn-light flex-fill" @click="openEditModal(row)"><i class="ti ti-edit"></i>Edit</button>
                            <button type="button" class="oxo-btn oxo-btn-light flex-fill text-danger" @click="deleteAdjustment(row)"><i class="ti ti-trash"></i>Delete</button>
                        </div>
                    </div>
                </div>

                <div class="oxo-foot" v-if="pagination.total">
                    <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b> adjustments</span>
                    <ul class="oxo-pager" v-if="pagination.last_page > 1">
                        <li v-if="pagination.current_page > 1">
                            <a href="#" @click.prevent="getAdjustments(pagination.current_page - 1)"><i class="ti ti-chevron-left"></i></a>
                        </li>
                        <li v-for="page in pagesNumber" :key="'p' + page" :class="{ active: page == pagination.current_page }">
                            <a href="#" @click.prevent="getAdjustments(page)">@{{ page }}</a>
                        </li>
                        <li v-if="pagination.current_page < pagination.last_page">
                            <a href="#" @click.prevent="getAdjustments(pagination.current_page + 1)"><i class="ti ti-chevron-right"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Add / Edit Modal -->
    <div class="modal fade oxo-modal" id="adjustmentModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="oxo-mhead">
                    <span class="ico"><i class="ti ti-adjustments-alt"></i></span>
                    <div style="min-width:0">
                        <h5>@{{ form.id ? 'Edit Stock Adjustment' : 'New Stock Adjustment' }}</h5>
                        <p>Quantities and default costs are loaded from Stock Originals.</p>
                    </div>
                    <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
                </div>

                <form @submit.prevent="saveAdjustment">
                    <div class="oxo-mbody">
                        <div class="oxo-box">
                            <div class="oxsa-grid3 mb-2">
                                <div>
                                    <label>Adjustment number</label>
                                    <input type="text" class="form-control oxsa-ro" v-model="form.adjustment_number" readonly>
                                </div>
                                <div>
                                    <label>Adjustment date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" v-model="form.adjustment_date" required>
                                </div>
                                <div>
                                    <label>Adjustment type <span class="text-danger">*</span></label>
                                    <select class="form-select" v-model="form.adjustment_type" @change="recomputeAllItems">
                                        <option value="increase">Increase (+)</option>
                                        <option value="decrease">Decrease (-)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="oxsa-grid3 mb-2">
                                <div>
                                    <label>Reason <span class="text-danger">*</span></label>
                                    <select class="form-select" v-model="form.reason" required>
                                        <option v-for="r in reasonOptions" :key="r.value" :value="r.value">@{{ r.label }}</option>
                                    </select>
                                </div>
                                <div>
                                    <label>Reference number</label>
                                    <input type="text" class="form-control" v-model="form.reference_number" placeholder="External reference (optional)">
                                </div>
                                <div>
                                    <label>Attachment (image / file)</label>
                                    <input type="file" ref="attachmentInput" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.doc,.docx,.xls,.xlsx,.csv,.txt" @change="onFileChange">
                                    <div v-if="form.existing_attachment_url && !form.remove_attachment && !form.attachment" class="mt-1 d-flex align-items-center justify-content-between">
                                        <a :href="form.existing_attachment_url" target="_blank" class="small text-primary text-truncate" style="max-width:190px">
                                            <i class="ti ti-paperclip"></i> @{{ form.existing_attachment_name || 'Current file' }}
                                        </a>
                                        <button type="button" class="btn btn-link btn-sm text-danger p-0" @click="removeExistingAttachment">Remove</button>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label>Remarks</label>
                                <textarea class="form-control" rows="2" v-model="form.remarks" placeholder="Optional notes about this stock adjustment"></textarea>
                            </div>
                        </div>

                        <div class="oxo-box mt-2 mb-0">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="m-0 fw-bold" style="font-size:13.5px"><i class="ti ti-packages me-1"></i>Item details</h6>
                                <button type="button" class="oxo-btn oxo-btn-light" style="height:32px;padding:0 12px;font-size:12.5px" @click="addItemRow">
                                    <i class="ti ti-plus"></i>Add item
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="oxsa-item-table">
                                    <thead>
                                        <tr>
                                            <th style="min-width:210px">Product <span class="text-danger">*</span></th>
                                            <th style="width:110px">System Qty</th>
                                            <th style="width:120px">Physical Qty <span class="text-danger">*</span></th>
                                            <th style="width:120px">Difference Qty</th>
                                            <th style="width:115px">Cost Price <span class="text-danger">*</span></th>
                                            <th style="width:130px">Adjustment Value</th>
                                            <th style="width:36px"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, idx) in form.items" :key="'it' + idx">
                                            <td>
                                                <select class="form-select" v-model="item.product_id" @change="onProductSelect(idx)" required>
                                                    <option value="">Choose product</option>
                                                    <option v-for="p in productList" :key="p.id" :value="p.id">
                                                        @{{ p.product_name }}@{{ p.product_code ? ' (' + p.product_code + ')' : '' }}
                                                    </option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control oxsa-ro text-end" :value="item.loading ? '…' : num2(item.system_quantity)" readonly>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0" class="form-control text-end" v-model="item.physical_quantity" @input="recomputeItem(idx)" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control oxsa-ro oxsa-diff text-end"
                                                    :class="rowValidationMessage(item) ? 'bad' : 'ok'"
                                                    :value="formattedDiff(item)" readonly>
                                                <span class="oxsa-row-hint" v-if="rowValidationMessage(item)">@{{ rowValidationMessage(item) }}</span>
                                            </td>
                                            <td>
                                                <input type="number" step="0.0001" min="0" class="form-control text-end" v-model="item.cost_price" @input="recomputeItem(idx)" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control oxsa-ro text-end" :value="money(item.adjustment_value)" readonly>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-danger" style="height:36px;width:36px;padding:0"
                                                    :disabled="form.items.length <= 1" @click="removeItemRow(idx)" title="Remove row">
                                                    <i class="ti ti-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="oxsa-sumbar">
                                <span>Items: <b>@{{ form.items.length }}</b></span>
                                <span>Total Difference Qty: <b>@{{ form.adjustment_type === 'increase' ? '+' : '-' }}@{{ num2(totalDifferenceQty) }}</b></span>
                                <span>Total Adjustment Value: <b>SR @{{ money(totalAdjustmentValue) }}</b></span>
                            </div>
                        </div>
                    </div>

                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="oxo-btn oxo-btn-primary" :disabled="saving">
                            <span v-if="saving" class="oxo-spin"></span>
                            <i v-else class="ti ti-check"></i>
                            @{{ saving ? 'Saving…' : (form.id ? 'Update adjustment' : 'Save adjustment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Modal -->
    <div class="modal fade oxo-modal" id="viewAdjustmentModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" v-if="selectedAdjustment">
                <div class="oxo-mhead">
                    <span class="ico"><i class="ti ti-file-description"></i></span>
                    <div style="min-width:0">
                        <h5>@{{ selectedAdjustment.adjustment_number }}</h5>
                        <p>@{{ formatDate(selectedAdjustment.adjustment_date) }} · @{{ selectedAdjustment.reason_label }}</p>
                    </div>
                    <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i class="ti ti-x"></i></button>
                </div>
                <div class="oxo-mbody">
                    <div class="oxsa-info-grid">
                        <div><small>Adjustment no</small><b>@{{ selectedAdjustment.adjustment_number }}</b></div>
                        <div><small>Date</small><b>@{{ formatDate(selectedAdjustment.adjustment_date) }}</b></div>
                        <div>
                            <small>Type</small>
                            <span class="oxsa-type" :class="selectedAdjustment.adjustment_type === 'increase' ? 'inc' : 'dec'">
                                @{{ selectedAdjustment.adjustment_type === 'increase' ? 'Increase (+)' : 'Decrease (-)' }}
                            </span>
                        </div>
                        <div><small>Reason</small><b>@{{ selectedAdjustment.reason_label }}</b></div>
                        <div><small>Reference no</small><b>@{{ selectedAdjustment.reference_number || '—' }}</b></div>
                        <div><small>Total value</small><b>SR @{{ money(selectedAdjustment.total_value) }}</b></div>
                    </div>

                    <div class="oxo-box mb-2" v-if="selectedAdjustment.remarks">
                        <small style="font-size:11px;font-weight:700;color:#7a8aa0;text-transform:uppercase">Remarks</small>
                        <div class="mt-1" style="font-size:13px">@{{ selectedAdjustment.remarks }}</div>
                    </div>

                    <div class="oxo-box mb-2" v-if="selectedAdjustment.attachment_url">
                        <small style="font-size:11px;font-weight:700;color:#7a8aa0;text-transform:uppercase">Attachment</small>
                        <div class="mt-2">
                            <div v-if="isImageAttachment(selectedAdjustment)" class="mb-2">
                                <img :src="selectedAdjustment.attachment_url" alt="Adjustment attachment" class="oxsa-preview-img">
                            </div>
                            <a :href="selectedAdjustment.attachment_url" target="_blank" class="oxo-btn oxo-btn-light" style="height:34px;font-size:12.5px">
                                <i class="ti ti-download"></i>@{{ selectedAdjustment.attachment_name || 'Open attachment' }}
                            </a>
                        </div>
                    </div>

                    <div class="oxo-box mb-0">
                        <div class="table-responsive">
                            <table class="oxo-mini">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th class="r">System Qty</th>
                                        <th class="r">Physical Qty</th>
                                        <th class="r">Diff Qty</th>
                                        <th class="r">Cost Price</th>
                                        <th class="r">Adj Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="item in selectedAdjustment.items || []" :key="item.id">
                                        <td>
                                            <b>@{{ item.product ? item.product.product_name : 'Product #' + item.product_id }}</b>
                                            <small class="d-block text-muted" v-if="item.product && item.product.product_code">@{{ item.product.product_code }}</small>
                                        </td>
                                        <td class="r">@{{ num2(item.system_quantity) }}</td>
                                        <td class="r">@{{ num2(item.physical_quantity) }}</td>
                                        <td class="r fw-bold" :style="{ color: selectedAdjustment.adjustment_type === 'increase' ? '#0f9d63' : '#e11d48' }">
                                            @{{ selectedAdjustment.adjustment_type === 'increase' ? '+' : '-' }}@{{ num2(item.difference_quantity) }}
                                        </td>
                                        <td class="r">@{{ money(item.cost_price) }}</td>
                                        <td class="r fw-bold">SR @{{ money(item.adjustment_value) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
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
            base_url: "{{ url('/') }}",
            user_id: null,
            loading: true,
            saving: false,
            adjustments: [],
            productList: [],
            selectedAdjustment: null,
            search: '',
            searchTimer: null,
            page_length: '15',
            filters: {
                adjustment_type: '',
                reason: '',
                start_date: '',
                end_date: ''
            },
            summary: {
                total_adjustments: 0,
                increase_count: 0,
                decrease_count: 0,
                increase_value: 0,
                decrease_value: 0,
                net_value: 0
            },
            pagination: {
                total: 0,
                per_page: 15,
                from: 1,
                to: 0,
                current_page: 1,
                last_page: 1
            },
            offset: 4,
            reasonOptions: [
                { value: 'physical_stock_difference', label: 'Physical Stock Difference' },
                { value: 'damaged_stock', label: 'Damaged Stock' },
                { value: 'expired_stock', label: 'Expired Stock' },
                { value: 'opening_stock_correction', label: 'Opening Stock Correction' },
                { value: 'other', label: 'Other' }
            ],
            form: {
                id: null,
                adjustment_number: '',
                adjustment_date: '',
                adjustment_type: 'decrease',
                reason: 'physical_stock_difference',
                reference_number: '',
                remarks: '',
                attachment: null,
                existing_attachment_url: null,
                existing_attachment_name: null,
                remove_attachment: false,
                items: []
            }
        },
        computed: {
            hasFilters() {
                return !!(this.search || this.filters.adjustment_type || this.filters.reason || this.filters.start_date || this.filters.end_date);
            },
            totalDifferenceQty() {
                return (this.form.items || []).reduce((sum, item) => sum + (Number(item.difference_quantity) || 0), 0);
            },
            totalAdjustmentValue() {
                return (this.form.items || []).reduce((sum, item) => sum + (Number(item.adjustment_value) || 0), 0);
            },
            pagesNumber() {
                if (!this.pagination.to) return [];
                var from = Math.max(1, this.pagination.current_page - this.offset);
                var to = Math.min(this.pagination.last_page, from + (this.offset * 2));
                var pages = [];
                for (var i = from; i <= to; i++) pages.push(i);
                return pages;
            }
        },
        methods: {
            today() {
                var d = new Date();
                return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
            },
            money(v) {
                return (Number(v) || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            num2(v) {
                return (Number(v) || 0).toFixed(2);
            },
            formatDate(val) {
                if (!val) return '—';
                return String(val).substring(0, 10);
            },
            rowNumber(index) {
                return (this.pagination.from || 1) + index;
            },
            blankItem() {
                return {
                    product_id: '',
                    system_quantity: 0,
                    physical_quantity: '',
                    difference_quantity: 0,
                    cost_price: 0,
                    adjustment_value: 0,
                    loading: false
                };
            },
            isImageAttachment(adj) {
                var name = String((adj && (adj.attachment_name || adj.attachment_path)) || '').toLowerCase();
                return /\.(jpg|jpeg|png|webp|gif)$/.test(name);
            },
            onSearchInput() {
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => this.getAdjustments(1), 350);
            },
            resetFilters() {
                this.search = '';
                this.filters = { adjustment_type: '', reason: '', start_date: '', end_date: '' };
                this.getAdjustments(1);
            },
            getAdjustments(page = 1) {
                if (typeof page !== 'number') page = 1;
                this.loading = true;
                axios.get('/api/stock-adjustments/list', {
                    params: {
                        page: page,
                        page_length: this.page_length,
                        search: this.search,
                        adjustment_type: this.filters.adjustment_type,
                        reason: this.filters.reason,
                        start_date: this.filters.start_date,
                        end_date: this.filters.end_date
                    }
                }).then(res => {
                    var data = (res.data && res.data.data) || {};
                    this.adjustments = data.adjustments || [];
                    if (data.pagination) this.pagination = data.pagination;
                    if (data.summary) this.summary = data.summary;
                }).catch(() => {
                    this.adjustments = [];
                    Vue.$toast.error('Failed to load stock adjustments.', 'Error');
                }).finally(() => {
                    this.loading = false;
                });
            },
            getProducts() {
                axios.get('/api/product/list', { params: { platform: 'api' } })
                    .then(res => {
                        this.productList = (res.data.data && res.data.data.products) || [];
                    }).catch(() => {});
            },
            async openCreateModal() {
                this.form = {
                    id: null,
                    adjustment_number: 'Loading…',
                    adjustment_date: this.today(),
                    adjustment_type: 'decrease',
                    reason: 'physical_stock_difference',
                    reference_number: '',
                    remarks: '',
                    attachment: null,
                    existing_attachment_url: null,
                    existing_attachment_name: null,
                    remove_attachment: false,
                    items: [this.blankItem()]
                };
                if (this.$refs.attachmentInput) this.$refs.attachmentInput.value = '';
                $('#adjustmentModal').modal('show');
                try {
                    var res = await axios.get('/api/stock-adjustments/next-number');
                    this.form.adjustment_number = (res.data.data && res.data.data.adjustment_number) || '';
                } catch (e) {
                    this.form.adjustment_number = '';
                }
            },
            openEditModal(row) {
                this.form = {
                    id: row.id,
                    adjustment_number: row.adjustment_number,
                    adjustment_date: this.formatDate(row.adjustment_date),
                    adjustment_type: row.adjustment_type,
                    reason: row.reason,
                    reference_number: row.reference_number || '',
                    remarks: row.remarks || '',
                    attachment: null,
                    existing_attachment_url: row.attachment_url || null,
                    existing_attachment_name: row.attachment_name || null,
                    remove_attachment: false,
                    items: (row.items || []).map(item => ({
                        product_id: item.product_id,
                        system_quantity: Number(item.system_quantity) || 0,
                        physical_quantity: Number(item.physical_quantity) || 0,
                        difference_quantity: Number(item.difference_quantity) || 0,
                        cost_price: Number(item.cost_price) || 0,
                        adjustment_value: Number(item.adjustment_value) || 0,
                        loading: false
                    }))
                };
                if (!this.form.items.length) this.form.items.push(this.blankItem());
                if (this.$refs.attachmentInput) this.$refs.attachmentInput.value = '';
                this.recomputeAllItems();
                $('#adjustmentModal').modal('show');
            },
            openViewModal(row) {
                this.selectedAdjustment = row;
                this.$nextTick(() => $('#viewAdjustmentModal').modal('show'));
            },
            addItemRow() {
                this.form.items.push(this.blankItem());
            },
            removeItemRow(idx) {
                if (this.form.items.length <= 1) return;
                this.form.items.splice(idx, 1);
            },
            async onProductSelect(idx) {
                var item = this.form.items[idx];
                if (!item || !item.product_id) {
                    item.system_quantity = 0;
                    item.cost_price = 0;
                    this.recomputeItem(idx);
                    return;
                }
                item.loading = true;
                try {
                    var res = await axios.get('/api/stock-adjustments/product-stock', {
                        params: {
                            product_id: item.product_id,
                            exclude_adjustment_id: this.form.id || undefined
                        }
                    });
                    var snap = (res.data && res.data.data) || {};
                    item.system_quantity = Number(snap.system_quantity) || 0;
                    item.cost_price = Number(snap.cost_price) || 0;
                    if (!item.physical_quantity && item.physical_quantity !== 0) {
                        item.physical_quantity = item.system_quantity;
                    }
                    this.recomputeItem(idx);
                } catch (e) {
                    Vue.$toast.error('Could not load product stock from Stock Originals.', 'Error');
                } finally {
                    item.loading = false;
                }
            },
            recomputeItem(idx) {
                var item = this.form.items[idx];
                if (!item) return;
                var sys = Number(item.system_quantity) || 0;
                var phy = item.physical_quantity === '' || item.physical_quantity === null ? NaN : Number(item.physical_quantity);
                var cost = Number(item.cost_price) || 0;
                var diff = 0;

                if (!isNaN(phy)) {
                    diff = this.form.adjustment_type === 'increase' ? Math.max(0, phy - sys) : Math.max(0, sys - phy);
                }
                item.difference_quantity = Number(diff.toFixed(2));
                item.adjustment_value = Number((cost * item.difference_quantity).toFixed(4));
            },
            recomputeAllItems() {
                this.form.items.forEach((_, idx) => this.recomputeItem(idx));
            },
            formattedDiff(item) {
                var d = Number(item.difference_quantity) || 0;
                if (d === 0) return '0.00';
                return (this.form.adjustment_type === 'increase' ? '+' : '-') + d.toFixed(2);
            },
            rowValidationMessage(item) {
                if (!item.product_id) return '';
                var sys = Number(item.system_quantity) || 0;
                var phy = item.physical_quantity === '' || item.physical_quantity === null ? NaN : Number(item.physical_quantity);
                if (isNaN(phy)) return 'Enter physical qty';
                if (phy < 0) return 'Cannot be negative';
                if (this.form.adjustment_type === 'increase' && phy <= sys) return 'Must be > ' + this.num2(sys);
                if (this.form.adjustment_type === 'decrease' && phy >= sys) return 'Must be < ' + this.num2(sys);
                return '';
            },
            onFileChange(e) {
                var files = e.target && e.target.files;
                this.form.attachment = files && files.length ? files[0] : null;
                if (this.form.attachment) this.form.remove_attachment = false;
            },
            removeExistingAttachment() {
                this.form.remove_attachment = true;
                this.form.existing_attachment_url = null;
                this.form.existing_attachment_name = null;
            },
            async saveAdjustment() {
                if (!this.form.adjustment_date || !this.form.adjustment_type || !this.form.reason) {
                    Vue.$toast.error('Please fill all required header fields.', 'Error');
                    return;
                }
                var seen = {};
                for (var i = 0; i < this.form.items.length; i++) {
                    var row = this.form.items[i];
                    if (!row.product_id) {
                        Vue.$toast.error('Select a product for row #' + (i + 1) + '.', 'Error');
                        return;
                    }
                    if (seen[row.product_id]) {
                        Vue.$toast.error('Duplicate product on row #' + (i + 1) + '.', 'Error');
                        return;
                    }
                    seen[row.product_id] = true;
                    var msg = this.rowValidationMessage(row);
                    if (msg) {
                        Vue.$toast.error('Row #' + (i + 1) + ': ' + msg, 'Error');
                        return;
                    }
                }

                this.saving = true;
                try {
                    var fd = new FormData();
                    fd.append('adjustment_number', this.form.adjustment_number || '');
                    fd.append('adjustment_date', this.form.adjustment_date);
                    fd.append('adjustment_type', this.form.adjustment_type);
                    fd.append('reason', this.form.reason);
                    fd.append('reference_number', this.form.reference_number || '');
                    fd.append('remarks', this.form.remarks || '');
                    if (this.user_id) fd.append('user_id', this.user_id);
                    if (this.form.remove_attachment) fd.append('remove_attachment', '1');
                    if (this.form.attachment) fd.append('attachment', this.form.attachment);

                    var payloadItems = this.form.items.map(it => ({
                        product_id: it.product_id,
                        physical_quantity: it.physical_quantity,
                        cost_price: it.cost_price
                    }));
                    fd.append('items', JSON.stringify(payloadItems));

                    var url = this.form.id
                        ? '/api/stock-adjustments/' + this.form.id + '/update'
                        : '/api/stock-adjustments/store';

                    var res = await axios.post(url, fd, {
                        headers: { 'Content-Type': 'multipart/form-data' }
                    });

                    if (res.data.code == 0 || res.data.status === 'Success') {
                        $('#adjustmentModal').modal('hide');
                        Vue.$toast.success(res.data.message || 'Stock adjustment saved.', 'Success');
                        this.getAdjustments(1);
                    } else {
                        Vue.$toast.error(res.data.message || 'Could not save stock adjustment.', 'Error');
                    }
                } catch (error) {
                    var msg = (error.response && error.response.data && error.response.data.message) || 'Could not save stock adjustment.';
                    Vue.$toast.error(msg, 'Error');
                } finally {
                    this.saving = false;
                }
            },
            deleteAdjustment(row) {
                var proceed = () => {
                    axios.delete('/api/stock-adjustments/' + row.id, {
                        data: { user_id: this.user_id }
                    }).then(res => {
                        if (res.data.code == 0 || res.data.status === 'Success') {
                            Vue.$toast.success(res.data.message || 'Stock adjustment deleted.', 'Success');
                            this.getAdjustments(this.pagination.current_page || 1);
                        } else {
                            Vue.$toast.error(res.data.message || 'Delete failed.', 'Error');
                        }
                    }).catch(err => {
                        var msg = (err.response && err.response.data && err.response.data.message) || 'Delete failed.';
                        Vue.$toast.error(msg, 'Error');
                    });
                };

                if (window.Swal) {
                    Swal.fire({
                        title: 'Delete ' + row.adjustment_number + '?',
                        text: 'This will reverse the stock adjustment changes in Stock Originals.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48',
                        confirmButtonText: 'Yes, delete'
                    }).then(result => {
                        if (result.isConfirmed) proceed();
                    });
                } else if (confirm('Delete ' + row.adjustment_number + '?')) {
                    proceed();
                }
            },
            getLoggedUserInfo() {
                var userJson = window.localStorage.getItem('user');
                if (!userJson) return;
                var user = JSON.parse(userJson);
                this.user_id = user.data.id;
                $('#user_name').text(user.data.name || 'Unknown');
                if (user.data.user_type === 'super_admin' || user.data.user_type === 'superadmin') {
                    $('#user_type').text('Super Admin');
                }
                var img = user.data.user_image ? this.base_url + '/storage/' + user.data.user_image : 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                $('#user_image').attr('src', img);
                $('#user_image_header').attr('src', img);
            }
        },
        mounted() {
            this.getLoggedUserInfo();
            this.getProducts();
            this.getAdjustments(1);
        }
    });
</script>
@endsection
