@extends('admin.layout.base')
@section('main-content')
    <style>
        .oxsl { --oxsl-brand: #c2185b; --oxsl-brand-2: #ff4f8b; --oxsl-ink: #14233a; --oxsl-muted: #7a8aa0; --oxsl-border: #e8eef5; }
        .oxsl-anim { animation: oxslUp .45s cubic-bezier(.2, .8, .2, 1) both; }
        @keyframes oxslUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
        .oxsl .page-header .oxsl-sub { margin: 2px 0 0; font-size: 13px; color: var(--oxsl-muted); }
        .oxsl-actions { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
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
        .oxsl-search { position: relative; flex: 1 1 200px; min-width: 170px; }
        .oxsl-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 17px; color: #8aa0ba; pointer-events: none; }
        .oxsl-search input { width: 100%; height: 38px; padding: 0 12px 0 38px; border-radius: 12px; border: 1.5px solid var(--oxsl-border); background: #f8fafd; font-size: 13.5px; color: var(--oxsl-ink); outline: none; }
        .oxsl-search input:focus { background: #fff; border-color: var(--oxsl-brand); box-shadow: 0 0 0 4px rgba(194, 24, 91, .1); }
        .oxsl-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .oxsl-chip { display: inline-flex; align-items: center; height: 32px; padding: 0 12px; border-radius: 999px; border: 1px solid var(--oxsl-border); background: #fff; color: #4a5d78; font-size: 12.5px; font-weight: 700; cursor: pointer; }
        .oxsl-chip.active { color: #fff; border-color: transparent; background: var(--c, var(--oxsl-brand)); box-shadow: 0 8px 16px -10px var(--c, var(--oxsl-brand)); }

        .oxsl-table-wrap { padding: 0 8px; overflow-x: auto; }
        .oxsl-table { width: 100%; border-collapse: separate; border-spacing: 0; margin: 0; }
        .oxsl-table thead th { padding: 10px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--oxsl-muted); border-bottom: 1px solid var(--oxsl-border); white-space: nowrap; }
        .oxsl-table tbody td { padding: 8px 10px; font-size: 13px; color: #34465f; border-bottom: 1px dashed var(--oxsl-border); vertical-align: middle; }
        .oxsl-table tbody tr:hover { background: #f9fbfe; }
        .oxsl-table tfoot td { padding: 10px; font-size: 12.5px; font-weight: 800; background: #f8fafd; border-top: 1px solid var(--oxsl-border); }
        .oxsl-person { display: flex; align-items: center; gap: 10px; min-width: 180px; }
        .oxsl-mark { width: 34px; height: 34px; flex: 0 0 auto; border-radius: 11px; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; color: #fff; background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white)); }
        .oxsl-name { font-weight: 700; color: var(--oxsl-ink); line-height: 1.25; }
        .oxsl-meta { display: block; font-size: 12px; color: var(--oxsl-muted); }
        .oxsl-no { display: inline-block; padding: 3px 8px; border-radius: 8px; background: #eef6ff; color: #1f8de8; font-size: 12px; font-weight: 800; white-space: nowrap; text-decoration: none; }
        .oxsl-no-link:hover { background: #dbeafe; color: #1d4ed8; }
        .oxsl-phone { white-space: nowrap; color: #4a5d78; }
        .oxsl-amount { font-weight: 800; color: #e11d48; white-space: nowrap; }
        .oxsl-paid { font-weight: 800; color: #0f9d63; white-space: nowrap; }
        .oxsl-when { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxsl-pill { display: inline-flex; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; text-transform: capitalize; white-space: nowrap; color: var(--c); background: color-mix(in srgb, var(--c) 12%, white); }
        .oxsl-wait { display: inline-flex; align-items: center; gap: 4px; margin-top: 3px; padding: 2px 7px; border-radius: 999px; font-size: 10.5px; font-weight: 700; color: #e11d48; background: #ffe9ee; white-space: nowrap; }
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
        .oxsl-card-top { display: flex; justify-content: space-between; gap: 8px; align-items: flex-start; }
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
            .oxsl-foot { justify-content: center; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxsl">
                <div class="page-header">
                    <div class="row align-items-center w-100 m-0">
                        <div class="col-md-7 p-0">
                            <h4 class="page-title">Supplier Credit Report</h4>
                            <p class="oxsl-sub">Suppliers who still have a credit balance to pay.</p>
                        </div>
                        <div class="col-md-5 p-0">
                            <div class="oxsl-actions">
                                <button type="button" class="oxsl-btn" @click="exportToPDF()"><i class="ti ti-file-type-pdf" style="color:#e11d48"></i>PDF</button>
                                <button type="button" class="oxsl-btn" @click="exportToExcel()"><i class="ti ti-file-type-xls" style="color:#0f9d63"></i>Excel</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxsl-stats">
                    <div class="oxsl-stat oxsl-anim" style="--c:#e11d48">
                        <span class="oxsl-stat-ico"><i class="ti ti-clock-dollar"></i></span>
                        <div class="oxsl-stat-txt"><span>Total credit</span><b>@{{ money(totalCreditAmount) }}</b><small>All matching suppliers</small></div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#c2185b;animation-delay:60ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-building-store"></i></span>
                        <div class="oxsl-stat-txt"><span>Suppliers</span><b>@{{ Number(summary.suppliers_count || pagination.total || 0).toLocaleString('en-IN') }}</b><small>With a balance due</small></div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#1f8de8;animation-delay:120ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-calculator"></i></span>
                        <div class="oxsl-stat-txt"><span>Average</span><b>@{{ money(summary.average_credit) }}</b><small>Credit per supplier</small></div>
                    </div>
                    <div class="oxsl-stat oxsl-anim" style="--c:#7c3aed;animation-delay:180ms">
                        <span class="oxsl-stat-ico"><i class="ti ti-arrow-up-right"></i></span>
                        <div class="oxsl-stat-txt"><span>Highest balance</span><b>@{{ money(summary.highest_credit) }}</b><small>This page @{{ money(pageCredit) }}</small></div>
                    </div>
                </div>

                <div class="oxsl-panel oxsl-anim" style="animation-delay:80ms">
                    <div class="oxsl-toolbar">
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-search">
                                <i class="ti ti-building-store"></i>
                                <input type="text" v-model="filter_supplier_name" @input="onSearchInput" placeholder="Supplier name">
                            </div>
                            <div class="oxsl-search">
                                <i class="ti ti-hash"></i>
                                <input type="text" v-model="filter_supplier_code" @input="onSearchInput" placeholder="Supplier code">
                            </div>
                        </div>
                        <div class="oxsl-toolbar-row">
                            <div class="oxsl-chips">
                                <button type="button" v-for="chip in sortChips" :key="chip.value" class="oxsl-chip"
                                    :class="{ active: sort === chip.value }" :style="{ '--c': chip.color }"
                                    @click="setSort(chip.value)">@{{ chip.label }}</button>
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
                                    <th>Supplier</th>
                                    <th>Code</th>
                                    <th>Phone</th>
                                    <th class="text-end">Credit balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 8" :key="'sk' + n"><td colspan="4"><div class="oxsl-skel"></div></td></tr>
                                </template>
                                <tr v-else-if="!supplierList.length">
                                    <td colspan="4">
                                        <div class="oxsl-empty">
                                            <div class="oxsl-empty-ico"><i class="ti ti-building-off"></i></div>
                                            <h6>No supplier credit found</h6>
                                            <p class="mb-0">Try another name or code.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="supplier in supplierList" :key="supplier.id">
                                    <td>
                                        <div class="oxsl-person">
                                            <span class="oxsl-mark" :style="{ '--c': avatarColor(supplier.supplier_name) }">@{{ initials(supplier.supplier_name) }}</span>
                                            <div class="oxsl-name">@{{ supplier.supplier_name || '—' }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <a v-if="supplier.supplier_code" href="#" class="oxsl-no oxsl-no-link"
                                            title="View supplier details" @click.prevent="showSupplierDetailsModal(supplier)">@{{ supplier.supplier_code }}</a>
                                        <span v-else class="oxsl-no">—</span>
                                    </td>
                                    <td><span class="oxsl-phone">@{{ supplier.phone || '—' }}</span></td>
                                    <td class="text-end"><span class="oxsl-amount">@{{ money(supplier.balance) }}</span></td>
                                </tr>
                            </tbody>
                            <tfoot v-if="!loading && supplierList.length">
                                <tr>
                                    <td colspan="3" class="text-end">This page</td>
                                    <td class="text-end oxsl-amount">@{{ money(pageCredit) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="oxsl-cards" v-if="!loading">
                        <div class="oxsl-empty" v-if="!supplierList.length">
                            <div class="oxsl-empty-ico"><i class="ti ti-building-off"></i></div>
                            <h6>No supplier credit found</h6>
                        </div>
                        <div class="oxsl-card" v-else v-for="supplier in supplierList" :key="'c' + supplier.id">
                            <div class="oxsl-card-top">
                                <div>
                                    <div class="oxsl-name">@{{ supplier.supplier_name || '—' }}</div>
                                    <div class="mt-1 d-flex align-items-center gap-2 flex-wrap">
                                        <a v-if="supplier.supplier_code" href="#" class="oxsl-no oxsl-no-link"
                                            title="View supplier details" @click.prevent="showSupplierDetailsModal(supplier)">@{{ supplier.supplier_code }}</a>
                                        <span class="oxsl-meta">@{{ supplier.phone || '—' }}</span>
                                    </div>
                                </div>
                                <span class="oxsl-amount">@{{ money(supplier.balance) }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="oxsl-foot" v-if="pagination.total">
                        <div class="oxsl-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ Number(pagination.total).toLocaleString('en-IN') }}</b></span>
                            <select v-model="page_length" @change="getSupplierCreditReport(1)">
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

        <!-- Supplier Credit Details Modal -->
        <div class="modal fade oxslm" id="supplier_details_modal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxslm-head">
                        <span class="oxslm-head-ico"><i class="ti ti-building-store"></i></span>
                        <div>
                            <h5>
                                @{{ activeSupplier ? activeSupplier.supplier_name : 'Supplier' }}
                                <template v-if="activeSupplier && activeSupplier.supplier_code"> · @{{ activeSupplier.supplier_code }}</template>
                            </h5>
                            <p v-if="activeSupplier">
                                @{{ activeSupplier.phone || 'No phone' }}
                                <template v-if="activeSupplier.email"> · @{{ activeSupplier.email }}</template>
                                <template v-if="activeSupplier.address"> · @{{ activeSupplier.address }}</template>
                            </p>
                        </div>
                        <button type="button" class="oxslm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="oxslm-body">
                        <div v-if="supplierLoading" class="py-4">
                            <div class="oxsl-skel mb-2"></div>
                            <div class="oxsl-skel mb-2" style="width:80%"></div>
                            <div class="oxsl-skel" style="width:65%"></div>
                        </div>
                        <template v-else-if="supplierDetail">
                            <div class="oxslm-kpis">
                                <div style="--c:#e11d48"><small>Credit balance</small><b>@{{ money(supplierDetail.supplier ? supplierDetail.supplier.balance : 0) }}</b></div>
                                <div style="--c:#c2185b"><small>Total purchased</small><b>@{{ money(supplierDetail.summary ? supplierDetail.summary.total_purchased : 0) }}</b></div>
                                <div style="--c:#0f9d63"><small>Total paid</small><b>@{{ money(supplierDetail.summary ? supplierDetail.summary.total_paid : 0) }}</b></div>
                                <div style="--c:#1f8de8"><small>Due purchases</small><b>@{{ (supplierDetail.summary && supplierDetail.summary.due_purchases_count) || 0 }} / @{{ (supplierDetail.summary && supplierDetail.summary.purchases_count) || 0 }}</b></div>
                            </div>

                            <div class="oxslm-tabs">
                                <button type="button" :class="{ active: detailTab === 'purchases' }" @click="detailTab = 'purchases'">
                                    <i class="ti ti-shopping-bag"></i>Purchases <em>@{{ (supplierDetail.purchases || []).length }}</em>
                                </button>
                                <button type="button" :class="{ active: detailTab === 'payments' }" @click="detailTab = 'payments'">
                                    <i class="ti ti-cash"></i>Payments <em>@{{ (supplierDetail.payments || []).length }}</em>
                                </button>
                            </div>

                            <div class="oxslm-sec" v-if="detailTab === 'purchases'">
                                <table class="oxsl-table">
                                    <thead>
                                        <tr>
                                            <th>Purchase no</th>
                                            <th>Date</th>
                                            <th class="text-end">Total</th>
                                            <th class="text-end">Paid</th>
                                            <th class="text-end">Balance</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="!(supplierDetail.purchases || []).length">
                                            <td colspan="5" class="text-center text-muted py-3">No purchases found.</td>
                                        </tr>
                                        <tr v-for="p in supplierDetail.purchases" :key="p.id">
                                            <td>
                                                <a class="oxsl-no oxsl-no-link" :href="base_url + '/admin/purchase-info/' + p.id" target="_blank" title="Open purchase">@{{ p.purchase_no }}</a>
                                                <span class="oxsl-meta" v-if="p.invoice_number">Inv @{{ p.invoice_number }}</span>
                                            </td>
                                            <td><span class="oxsl-when">@{{ formatDate(p.purchase_date) }}</span></td>
                                            <td class="text-end">@{{ money(p.total) }}</td>
                                            <td class="text-end oxsl-paid">@{{ money(p.paid_amount) }}</td>
                                            <td class="text-end oxsl-amount">@{{ money(p.balance_amount) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="oxslm-sec" v-else>
                                <table class="oxsl-table">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Purchase</th>
                                            <th>Mode</th>
                                            <th class="text-end">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="!(supplierDetail.payments || []).length">
                                            <td colspan="4" class="text-center text-muted py-3">No payments found.</td>
                                        </tr>
                                        <tr v-for="pay in supplierDetail.payments" :key="pay.id">
                                            <td><span class="oxsl-when">@{{ formatDate(pay.payment_date) }}</span></td>
                                            <td>
                                                <a v-if="pay.purchase_id && pay.purchase_no" class="oxsl-no oxsl-no-link"
                                                    :href="base_url + '/admin/purchase-info/' + pay.purchase_id" target="_blank">@{{ pay.purchase_no }}</a>
                                                <span v-else class="oxsl-no">Opening</span>
                                            </td>
                                            <td><span class="oxsl-pill" :style="{ '--c': modeColor(pay.payment_mode) }">@{{ pay.payment_mode || '—' }}</span></td>
                                            <td class="text-end">
                                                <span class="oxsl-paid">@{{ money(pay.amount_taken) }}</span>
                                                <div v-if="pay.is_approval_waiting">
                                                    <span class="oxsl-wait"><i class="ti ti-clock"></i>Approval Waiting</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </template>
                        <p v-else class="text-center text-muted py-4 mb-0">Supplier details not available.</p>
                    </div>
                    <div class="oxslm-foot">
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
                supplierList: [],
                selectedSupplierRow: null,
                supplierDetail: null,
                supplierLoading: false,
                detailTab: 'purchases',
                totalCreditAmount: 0,
                summary: { suppliers_count: 0, total_credit: 0, average_credit: 0, highest_credit: 0 },
                filter_supplier_name: '',
                filter_supplier_code: '',
                searchTimer: null,
                sort: 'balance_desc',
                sortChips: [
                    { value: 'balance_desc', label: 'Highest', color: '#e11d48' },
                    { value: 'balance_asc', label: 'Lowest', color: '#0f9d63' },
                    { value: 'name', label: 'Name', color: '#1f8de8' },
                    { value: 'code', label: 'Code', color: '#7c3aed' },
                ],
                page_length: '25',
                pagination: { total: 0, per_page: 25, from: 1, to: 0, current_page: 1, last_page: 1 },
                offset: 4,
            },
            computed: {
                activeSupplier: function() {
                    if (this.supplierDetail && this.supplierDetail.supplier) return this.supplierDetail.supplier;
                    return this.selectedSupplierRow;
                },
                pageCredit: function() {
                    return (this.supplierList || []).reduce(function(sum, item) {
                        return sum + (Number(item.balance) || 0);
                    }, 0);
                },
                hasFilters: function() {
                    return !!(this.filter_supplier_name || this.filter_supplier_code || this.sort !== 'balance_desc');
                },
                pagesNumber: function() {
                    if (!this.pagination.to) return [];
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) from = 1;
                    var to = from + (this.offset * 2);
                    if (to >= this.pagination.last_page) to = this.pagination.last_page;
                    var pages = [];
                    while (from <= to) { pages.push(from); from++; }
                    return pages;
                }
            },
            methods: {
                money: function(amount) {
                    return new Intl.NumberFormat('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(amount) || 0);
                },
                formatDate: function(value) {
                    if (!value) return '—';
                    var date = new Date(value);
                    if (isNaN(date.getTime())) return value;
                    return date.toLocaleDateString('en-GB').replaceAll('/', '-');
                },
                modeColor: function(mode) {
                    var key = String(mode || '').toLowerCase();
                    if (key.indexOf('cash') !== -1) return '#0f9d63';
                    if (key.indexOf('alrajhi') !== -1) return '#7c3aed';
                    if (key.indexOf('sab') !== -1) return '#0891b2';
                    return '#64748b';
                },
                showSupplierDetailsModal: function(supplier) {
                    if (!supplier || !supplier.id) return;
                    this.selectedSupplierRow = supplier;
                    this.supplierDetail = null;
                    this.detailTab = 'purchases';
                    this.supplierLoading = true;
                    $('#supplier_details_modal').modal('show');
                    var self = this;
                    axios.get('/api/supplier/credit-details', {
                        params: { supplier_id: supplier.id }
                    }).then(function(response) {
                        if (response.data && response.data.code === 0 && response.data.data) {
                            self.supplierDetail = response.data.data;
                        } else if (window.Vue && Vue.$toast) {
                            Vue.$toast.error((response.data && response.data.message) || 'Failed to load supplier details', 'Error');
                        }
                    }).catch(function() {
                        if (window.Vue && Vue.$toast) {
                            Vue.$toast.error('Failed to load supplier details', 'Error');
                        }
                    }).then(function() {
                        self.supplierLoading = false;
                    });
                },
                initials: function(name) {
                    return String(name || '').trim().split(/\s+/).slice(0, 2).map(function(part) { return part.charAt(0); }).join('').toUpperCase() || '—';
                },
                avatarColor: function(name) {
                    var colors = ['#c2185b', '#1f8de8', '#0f9d63', '#7c3aed', '#ea580c', '#0891b2'];
                    var hash = 0;
                    String(name || '').split('').forEach(function(ch) { hash = (hash + ch.charCodeAt(0)) % colors.length; });
                    return colors[hash];
                },
                changePage: function(page) {
                    if (page === this.pagination.current_page) return;
                    this.getSupplierCreditReport(page);
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() { self.getSupplierCreditReport(1); }, 400);
                },
                setSort: function(value) { this.sort = value; this.getSupplierCreditReport(1); },
                getSupplierCreditReport: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    var self = this;
                    axios.post("{{ route('supplier-credit-report.list') }}", {
                        page: page,
                        page_length: this.page_length,
                        supplier_name: this.filter_supplier_name,
                        supplier_code: this.filter_supplier_code,
                        sort: this.sort,
                    }).then(function(response) {
                        var payload = response.data || {};
                        self.supplierList = (payload.data && payload.data.data) ? payload.data.data : [];
                        self.pagination = payload.pagination || self.pagination;
                        self.totalCreditAmount = payload.total_credit_amount || 0;
                        self.summary = payload.summary || {
                            suppliers_count: self.pagination.total || self.supplierList.length,
                            total_credit: self.totalCreditAmount,
                            average_credit: 0,
                            highest_credit: 0,
                        };
                    }).catch(function() {
                        if (window.Vue && Vue.$toast) Vue.$toast.error('Failed to load supplier credit report', 'Error Alert');
                        self.supplierList = [];
                    }).then(function() { self.loading = false; });
                },
                resetFilter: function() {
                    this.filter_supplier_name = '';
                    this.filter_supplier_code = '';
                    this.sort = 'balance_desc';
                    this.getSupplierCreditReport(1);
                },
                exportToPDF: function() {
                    window.open("{{ route('supplier-credit-report-export-to-pdf') }}?supplier_name=" +
                        encodeURIComponent(this.filter_supplier_name || '') +
                        "&supplier_code=" + encodeURIComponent(this.filter_supplier_code || ''), '_self');
                },
                exportToExcel: function() {
                    window.open("{{ route('supplier-credit-report-export-to-excel') }}?supplier_name=" +
                        encodeURIComponent(this.filter_supplier_name || '') +
                        "&supplier_code=" + encodeURIComponent(this.filter_supplier_code || ''), '_self');
                },
                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin') $('#user_type').text('Super Admin');
                    var src = user.data.user_image ? this.base_url + '/storage/' + user.data.user_image : 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                },
            },
            mounted: function() {
                this.getLoggedUserInfo();
                this.getSupplierCreditReport();
            }
        });
    </script>
@endsection
