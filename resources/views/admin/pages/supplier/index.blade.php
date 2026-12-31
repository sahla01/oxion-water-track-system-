@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    <style>
        /* ================= Suppliers page extras (oxsp-) ================= */
        .oxsp-head-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
        }

        .oxsp-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 12px;
            padding: 14px;
        }

        .oxsp-card {
            position: relative;
            display: flex;
            flex-direction: column;
            border-radius: 16px;
            border: 1px solid var(--oxo-border);
            background: #fff;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s, border-color .2s;
            animation: oxoUp .4s ease both;
        }

        .oxsp-card:hover {
            transform: translateY(-2px);
            border-color: #d5e2f0;
            box-shadow: 0 16px 30px -22px rgba(20, 35, 58, .6);
        }

        .oxsp-card.inactive {
            opacity: .75;
        }

        .oxsp-top {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 12px 8px;
        }

        .oxsp-av {
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }

        .oxsp-name {
            flex: 1 1 auto;
            min-width: 0;
        }

        .oxsp-name b {
            display: block;
            font-size: 13.5px;
            line-height: 1.3;
            color: var(--oxo-ink);
        }

        .oxsp-name .ar {
            display: block;
            font-size: 12px;
            color: var(--oxo-muted);
        }

        .oxsp-code {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 4px;
            padding: 1px 7px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            color: var(--oxo-water);
            background: #eaf4fe;
        }

        .oxsp-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            padding: 0 12px 10px;
            font-size: 12.5px;
            color: #4a5d78;
        }

        .oxsp-meta a,
        .oxsp-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #4a5d78;
            min-width: 0;
        }

        .oxsp-meta a:hover {
            color: var(--oxo-brand);
        }

        .oxsp-meta i {
            font-size: 14px;
            color: #94a6bd;
        }

        .oxsp-foot {
            margin-top: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 12px;
            border-top: 1px dashed var(--oxo-border);
            background: #fbfcfe;
        }

        .oxsp-bal small {
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--oxo-muted);
        }

        .oxsp-bal b {
            font-size: 16px;
            font-weight: 800;
            color: #e11d48;
        }

        .oxsp-bal.settled b {
            color: var(--oxo-green);
        }

        .oxsp-actions {
            display: flex;
            gap: 6px;
        }

        .oxsp-icon {
            width: 32px;
            height: 32px;
            border-radius: 9px;
            border: 1px solid #e3eaf3;
            background: #fff;
            color: var(--oxo-water);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all .2s;
        }

        .oxsp-icon:hover {
            color: #fff;
            background: var(--oxo-water);
            border-color: var(--oxo-water);
        }

        .oxsp-pay {
            height: 32px;
            padding: 0 12px;
            border-radius: 9px;
            border: 0;
            font-size: 12.5px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #0b7a4d, #0f9d63);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 8px 14px -10px rgba(15, 157, 99, .9);
        }

        .oxsp-pay:hover {
            transform: translateY(-1px);
        }

        .oxsp-skel-card {
            height: 150px;
            border-radius: 16px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxoShimmer 1.2s linear infinite;
        }

        /* forms inside modals */
        .oxsp-form {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .oxsp-form .full {
            grid-column: 1 / -1;
        }

        .oxsp-sec-title {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 4px 0 -2px;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--oxo-muted);
        }

        .oxsp-sec-title::after {
            content: "";
            flex: 1;
            height: 1px;
            background: var(--oxo-border);
        }

        .oxsp-sec-title i {
            font-size: 15px;
            color: var(--c, var(--oxo-brand));
        }

        .oxsp-form label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: #4a5d78;
            margin-bottom: 4px;
        }

        .oxsp-form .form-control,
        .oxsp-form .form-select {
            height: 36px;
            font-size: 13.5px;
            border-radius: 10px;
            border: 1.5px solid #e3eaf3;
            background-color: #fbfdff;
        }

        .oxsp-form textarea.form-control {
            height: auto;
        }

        .oxsp-form .form-control:focus,
        .oxsp-form .form-select:focus {
            background-color: #fff;
            border-color: var(--oxo-brand);
            box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
        }

        .oxsp-form .form-control.is-invalid,
        .oxsp-form .form-select.is-invalid {
            border-color: #f3a3b5;
        }

        .oxsp-form .err {
            display: block;
            font-size: 11.5px;
            color: #e11d48;
            margin-top: 3px;
        }

        .oxsp-status {
            display: flex;
            padding: 3px;
            border-radius: 10px;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
        }

        .oxsp-status input {
            display: none;
        }

        .oxsp-status label {
            flex: 1;
            margin: 0 !important;
            height: 28px;
            border-radius: 8px;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 600;
            color: #6b7f99;
            cursor: pointer;
        }

        .oxsp-status input:checked+label.on {
            color: #0f9d63;
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(15, 157, 99, .6);
        }

        .oxsp-status input:checked+label.off {
            color: #e11d48;
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(225, 29, 72, .6);
        }

        .oxsp-pay-amount {
            display: flex;
            justify-content: space-between;
            font-size: 11.5px;
            color: var(--oxo-muted);
            margin-top: 4px;
        }

        .oxsp-pay-amount a {
            font-weight: 700;
            color: #0f9d63;
        }

        .oxo-mhead.green {
            background: linear-gradient(120deg, #0b7a4d, #0f9d63 55%, #1f8de8);
        }

        @media (max-width: 575.98px) {
            .oxsp-grid {
                grid-template-columns: 1fr;
                padding: 10px;
            }

            .oxsp-form {
                grid-template-columns: 1fr;
            }

            .oxsp-head-row .oxo-btn {
                width: 100%;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="oxsp-head-row">
                        <div>
                            <h4 class="page-title">Suppliers</h4>
                            <p class="oxo-sub">Manage suppliers, track what you owe and record payments.</p>
                        </div>
                        <button type="button" class="oxo-btn oxo-btn-primary" v-on:click="showEditSupplierModal(0)">
                            <i class="ti ti-plus"></i>Add supplier
                        </button>
                    </div>
                </div>

                <!-- Totals across all matching suppliers -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8">
                        <span class="oxo-stat-ico"><i class="ti ti-building-store"></i></span>
                        <div><span>Suppliers</span><b>@{{ summary.suppliers_count || 0 }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:50ms">
                        <span class="oxo-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active</span><b>@{{ summary.active_count || 0 }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#f59e0b;animation-delay:100ms">
                        <span class="oxo-stat-ico"><i class="ti ti-alert-circle"></i></span>
                        <div><span>With balance due</span><b>@{{ summary.due_count || 0 }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#e11d48;animation-delay:150ms">
                        <span class="oxo-stat-ico"><i class="ti ti-cash"></i></span>
                        <div><span>Total payable</span><b>SR @{{ money(summary.payable) }}</b></div>
                    </div>
                </div>

                <!-- List -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search name, code or phone..." v-model="search"
                                @input="onSearchInput" autocomplete="off">
                            <button type="button" class="clear" v-if="search" @click="search = ''; getSupplierList(1)"
                                aria-label="Clear search"><i class="ti ti-x"></i></button>
                        </div>

                        <div class="oxo-seg" aria-label="Status">
                            <button type="button" :class="{ active: filters.status === '' }"
                                @click="setFilter('status', '')">All</button>
                            <button type="button" :class="{ active: filters.status === '1' }"
                                @click="setFilter('status', '1')"><i class="ti ti-circle-check"></i>Active</button>
                            <button type="button" :class="{ active: filters.status === '0' }"
                                @click="setFilter('status', '0')"><i class="ti ti-circle-x"></i>Inactive</button>
                        </div>

                        <div class="oxo-seg" aria-label="Balance">
                            <button type="button" :class="{ active: filters.balance === '' }"
                                @click="setFilter('balance', '')">Any balance</button>
                            <button type="button" :class="{ active: filters.balance === 'due' }"
                                @click="setFilter('balance', 'due')"><i class="ti ti-alert-circle"></i>Payable</button>
                            <button type="button" :class="{ active: filters.balance === 'settled' }"
                                @click="setFilter('balance', 'settled')"><i class="ti ti-check"></i>Settled</button>
                        </div>

                        <div class="oxo-toolbar-end">
                            <span>Per page</span>
                            <select v-model="page_length" @change="getSupplierList(1)" aria-label="Per page">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                        </div>
                    </div>

                    <div class="oxo-chips" v-if="filters.status !== '' || filters.balance !== '' || search">
                        <span class="oxo-chip" v-if="search">Search: "@{{ search }}"<button type="button"
                                @click="search = ''; getSupplierList(1)"><i class="ti ti-x"></i></button></span>
                        <span class="oxo-chip" v-if="filters.status !== ''">@{{ filters.status === '1' ? 'Active' : 'Inactive' }}<button
                                type="button" @click="setFilter('status', '')"><i class="ti ti-x"></i></button></span>
                        <span class="oxo-chip" v-if="filters.balance !== ''">@{{ filters.balance === 'due' ? 'Payable' : 'Settled' }}<button
                                type="button" @click="setFilter('balance', '')"><i class="ti ti-x"></i></button></span>
                        <button type="button" class="oxo-chip-clear" @click="resetFilters">Clear all</button>
                    </div>

                    <!-- Cards -->
                    <div class="oxsp-grid" v-if="loading && !supplierList.length">
                        <div class="oxsp-skel-card" v-for="n in 3" :key="'sk' + n"></div>
                    </div>
                    <div class="oxo-empty" v-else-if="!supplierList || !supplierList.length">
                        <i class="ti ti-building-store"></i>No suppliers found
                        <div class="mt-2"><button type="button" class="oxo-btn oxo-btn-primary"
                                v-on:click="showEditSupplierModal(0)"><i class="ti ti-plus"></i>Add supplier</button>
                        </div>
                    </div>
                    <div class="oxsp-grid" v-else :style="{ opacity: loading ? .6 : 1 }">
                        <div class="oxsp-card" v-for="(data, index) in supplierList" :key="data.id"
                            :class="{ inactive: data.status != 1 }" :style="{ animationDelay: (index * 40) + 'ms' }">
                            <div class="oxsp-top">
                                <span class="oxsp-av"
                                    :style="{ '--c': avatarColor(data.supplier_name) }">@{{ initials(data.supplier_name) }}</span>
                                <div class="oxsp-name">
                                    <b>@{{ data.supplier_name }}</b>
                                    <span class="ar" dir="rtl" v-if="data.ar_supplier_name">@{{ data.ar_supplier_name }}</span>
                                    <span class="oxsp-code"><i class="ti ti-hash"></i>@{{ data.supplier_code }}</span>
                                </div>
                                <span class="oxo-status" :class="data.status == 1 ? 'paid' : 'unpaid'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}</span>
                            </div>
                            <div class="oxsp-meta">
                                <a v-if="data.phone" :href="'tel:' + data.phone"><i class="ti ti-phone"></i>@{{ data.phone }}</a>
                                <a v-if="data.email" :href="'mailto:' + data.email"><i
                                        class="ti ti-mail"></i>@{{ data.email }}</a>
                                <span v-if="data.city"><i class="ti ti-map-pin"></i>@{{ data.city }}</span>
                                <span v-if="data.vat_reg_no"><i class="ti ti-receipt-tax"></i>VAT
                                    @{{ data.vat_reg_no }}</span>
                            </div>
                            <div class="oxsp-foot">
                                <div class="oxsp-bal" :class="{ settled: !(data.balance > 0) }">
                                    <small>@{{ data.balance > 0 ? 'Payable' : 'Balance' }}</small>
                                    <b>SR @{{ money(data.balance) }}</b>
                                </div>
                                <div class="oxsp-actions">
                                    <button type="button" class="oxsp-icon" title="Edit supplier"
                                        v-on:click="showEditSupplierModal(data)"><i class="ti ti-edit"></i></button>
                                    <button type="button" class="oxsp-pay" v-if="data.balance > 0"
                                        v-on:click="showPayModal(data)"><i class="ti ti-cash"></i>Pay</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="oxo-foot" v-if="pagination.total">
                        <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                            <b>@{{ pagination.total }}</b> suppliers</span>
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

            <!-- Pay Supplier Modal -->
            <div class="modal fade oxo-modal" id="add_payment" role="dialog" aria-labelledby="addPaymentModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width:480px">
                    <div class="modal-content">
                        <div class="oxo-mhead green">
                            <span class="ico"><i class="ti ti-cash"></i></span>
                            <div style="min-width:0">
                                <h5 id="addPaymentModalLabel">Pay supplier</h5>
                                <p class="text-truncate">@{{ payingSupplierName }} · Payable SR
                                    @{{ money(credit_balance_amount) }}</p>
                            </div>
                            <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                    class="ti ti-x"></i></button>
                        </div>
                        <div class="oxo-mbody">
                            <div class="oxo-box mb-0">
                                <div class="oxsp-form">
                                    <div class="full">
                                        <label>Amount (SR) <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control fw-bold" v-model.number="credit_amount"
                                            placeholder="0.00" :class="{ 'is-invalid': formErrors.credit_amount }"
                                            step="0.01" min="0">
                                        <div class="oxsp-pay-amount">
                                            <span>Max SR @{{ money(credit_balance_amount) }}</span>
                                            <a href="javascript:void(0);"
                                                @click="credit_amount = Number(credit_balance_amount)">Pay full
                                                amount</a>
                                        </div>
                                        <span class="err" v-if="formErrors.credit_amount">@{{ formErrors.credit_amount }}</span>
                                    </div>
                                    <div>
                                        <label>Payment mode <span class="text-danger">*</span></label>
                                        <select class="form-select" v-model="credit_payment_mode"
                                            :class="{ 'is-invalid': formErrors.credit_payment_mode }">
                                            <option value="" disabled>Select mode</option>
                                            <option value="{{ config('constants.CASH') }}">Cash</option>
                                            <option value="{{ config('constants.BANK_TRANSFER_ALRAJHI') }}">Transfer
                                                Alrajhi</option>
                                            <option value="{{ config('constants.BANK_TRANSFER_SAB') }}">Transfer SAB
                                            </option>
                                            <option value="{{ config('constants.POS_ALRAJHIS') }}">POS Alrajhi</option>
                                            <option value="{{ config('constants.POS_SAB') }}">POS SAB</option>
                                        </select>
                                        <span class="err"
                                            v-if="formErrors.credit_payment_mode">@{{ formErrors.credit_payment_mode }}</span>
                                    </div>
                                    <div>
                                        <label>Payment date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" v-model="payment_date" required
                                            :class="{ 'is-invalid': formErrors.payment_date }">
                                        <span class="err"
                                            v-if="formErrors.payment_date">@{{ formErrors.payment_date }}</span>
                                    </div>
                                    <div class="full">
                                        <label for="description">Description</label>
                                        <textarea class="form-control" id="description" rows="2" v-model="description"
                                            placeholder="Optional note, e.g. invoice or cheque number"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxo-mfoot">
                            <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="button" class="oxo-btn oxo-btn-green" @click="validatePaymentBeforeSubmit"
                                :disabled="submit_button_flag">
                                <span v-if="submit_button_flag" class="oxo-spin"></span><i v-else
                                    class="ti ti-check"></i>
                                Pay SR @{{ money(credit_amount) }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add / Edit Supplier Modal -->
        <div class="modal fade oxo-modal" id="add_supplier" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width:640px">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti" :class="id ? 'ti-edit' : 'ti-building-store'"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ id ? 'Update the supplier details.' : 'Add a new supplier.' }} Fields marked * are
                                required.</p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxo-mbody">
                            <div class="oxo-box mb-0">
                                <div class="oxsp-form">
                                    <div class="oxsp-sec-title" style="--c:#c2185b"><i class="ti ti-id-badge-2"></i>Basic
                                    </div>
                                    <div>
                                        <label>Supplier name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="supplier_name"
                                            v-model="supplier_name" v-validate.initial="supplier_name"
                                            data-rules="required" id="supplier_name" placeholder="Supplier name"
                                            :class="{ 'is-invalid': errors.has('supplier_name') || formErrors['supplier_name'] }">
                                        <span v-if="formErrors['supplier_name']"
                                            class="err">@{{ formErrors['supplier_name'][0] }}</span>
                                        <span class="err"
                                            v-if="errors.has('supplier_name')">@{{ errors.first('supplier_name') }}</span>
                                    </div>
                                    <div>
                                        <label>Supplier name (Arabic)</label>
                                        <input type="text" class="form-control" name="ar_supplier_name" dir="rtl"
                                            v-model="ar_supplier_name" placeholder="اسم المورد"
                                            @input="ar_supplier_name = ar_supplier_name.replace(/[^؀-ۿ\s]/g, '')">
                                    </div>
                                    <div>
                                        <label>Phone <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="phone" v-model="phone"
                                            v-validate.initial="phone" data-rules="required" placeholder="Phone"
                                            :class="{ 'is-invalid': errors.has('phone') || formErrors['phone'] }">
                                        <span v-if="formErrors['phone']" class="err">@{{ formErrors['phone'][0] }}</span>
                                        <span class="err" v-if="errors.has('phone')">@{{ errors.first('phone') }}</span>
                                    </div>
                                    <div>
                                        <label>Email</label>
                                        <input type="email" class="form-control" name="email" v-model="email"
                                            placeholder="name@example.com">
                                        <span v-if="formErrors['email']" class="err">@{{ formErrors['email'][0] }}</span>
                                    </div>

                                    <div class="oxsp-sec-title" style="--c:#6a2fc9"><i
                                            class="ti ti-file-certificate"></i>Business</div>
                                    <div>
                                        <label>Commercial reg. no</label>
                                        <input type="text" class="form-control" name="commercial_reg_no"
                                            v-model="commercial_reg_no" placeholder="Commercial reg. no">
                                        <span v-if="formErrors['commercial_reg_no']"
                                            class="err">@{{ formErrors['commercial_reg_no'][0] }}</span>
                                    </div>
                                    <div>
                                        <label>VAT reg. no</label>
                                        <input type="text" class="form-control" name="vat_reg_no" v-model="vat_reg_no"
                                            placeholder="VAT reg. no">
                                    </div>
                                    <div>
                                        <label>Legal form</label>
                                        <select v-model="legal_form" class="form-select">
                                            <option value="">Choose</option>
                                            <option value="{{ config('constants.LLC') }}">{{ config('constants.LLC') }}
                                            </option>
                                            <option value="{{ config('constants.SOLE_PROPRIETORSHIP') }}">
                                                {{ config('constants.SOLE_PROPRIETORSHIP') }}</option>
                                            <option value="{{ config('constants.PARTNERSHIP') }}">
                                                {{ config('constants.PARTNERSHIP') }}</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Opening balance</label>
                                        <input type="number" class="form-control" name="opening_balance"
                                            v-model="opening_balance" placeholder="0.00" step="any">
                                    </div>

                                    <div class="oxsp-sec-title" style="--c:#1f8de8"><i class="ti ti-map-pin"></i>Address
                                    </div>
                                    <div>
                                        <label>Country</label>
                                        <select v-model="country_name" class="form-select">
                                            <option value="">Choose</option>
                                            <option value="{{ config('constants.UAE') }}">{{ config('constants.UAE') }}
                                            </option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>City</label>
                                        <input type="text" class="form-control" name="city" v-model="city"
                                            placeholder="City">
                                    </div>
                                    <div class="full">
                                        <label>Address</label>
                                        <input type="text" class="form-control" v-model="address"
                                            placeholder="Street, building, area...">
                                    </div>
                                    <div>
                                        <label>Remarks</label>
                                        <input type="text" class="form-control" name="remarks" v-model="remarks"
                                            placeholder="Remarks">
                                    </div>
                                    <div>
                                        <label>Status</label>
                                        <div class="oxsp-status">
                                            <input type="radio" id="add-active" name="status" value="1"
                                                v-model="status">
                                            <label for="add-active" class="on"><i
                                                    class="ti ti-circle-check"></i>Active</label>
                                            <input type="radio" id="add-inactive" name="status" value="0"
                                                v-model="status">
                                            <label for="add-inactive" class="off"><i
                                                    class="ti ti-circle-x"></i>Inactive</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxo-mfoot">
                            <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxo-btn oxo-btn-primary" v-bind:disabled="submit_button_flag">
                                <span v-if="submit_button_flag" class="oxo-spin"></span><i v-else class="ti"
                                    :class="id ? 'ti-device-floppy' : 'ti-check'"></i>@{{ modelBtn }}
                            </button>
                        </div>
                    </form>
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

                supplierList: [],
                id: '',
                supplier_name: "",
                ar_supplier_name: "",
                commercial_reg_no: "",
                vat_reg_no: "",
                email: "",
                phone: "",
                country_name: "",
                city: "",
                legal_form: "",
                remarks: "",
                address: "",
                description: "",
                status: "",
                opening_balance: "",
                open_balance: 0,
                user_id: "",
                modelBtn: '',
                modelHeading: '',

                formSubmitted: false,
                submit_button_flag: false,

                credit_amount: '',
                credit_balance_amount: '',
                credit_payment_mode: '',
                payment_date: '',
                logged_user_id: null,
                supplier_id: '',

                search: '',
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
                searchTimer: null,
                payingSupplierName: '',
                filters: {
                    status: '',
                    balance: ''
                },
                summary: {
                    suppliers_count: 0,
                    active_count: 0,
                    due_count: 0,
                    payable: 0
                },
            },
            mounted() {
                this.getLoggedUserInfo();
                this.getSupplierList();
                $('#add_supplier').on('hidden.bs.modal', () => {
                    this.resetForm();
                });

                $('#add_payment').on('hidden.bs.modal', () => {
                    this.resetPaymentForm();
                });
            },
            computed: {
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
                hasPositiveBalance() {
                    const balance = parseFloat(this.open_balance);
                    return !isNaN(balance) && balance > 0;
                }
            },
            methods: {

                validatePaymentBeforeSubmit() {
                    this.formErrors = {};
                    let isValid = true;

                    this.submit_button_flag = true;
                    if (!this.credit_amount || this.credit_amount <= 0) {
                        this.formErrors.credit_amount = 'Please enter a valid amount greater than 0.';
                        isValid = false;
                    }

                    if (this.credit_amount > this.credit_balance_amount) {
                        this.formErrors.credit_amount =
                            `Please enter a valid amount less than or equal to ${this.credit_balance_amount}`;
                        isValid = false;
                    }


                    if (!this.credit_payment_mode) {
                        this.formErrors.credit_payment_mode = 'Please select a payment mode.';
                        isValid = false;
                    }

                    if (!this.payment_date) {
                        this.formErrors.payment_date = 'Please select a payment date.';
                        isValid = false;
                    }

                    if (isValid) {
                        this.purchaseCreditPayment();
                    } else {
                        this.submit_button_flag = false;
                    }
                },

                purchaseCreditPayment() {
                    const formData = new FormData();
                    formData.append('supplier_id', this.supplier_id);
                    formData.append('user_id', this.logged_user_id);
                    formData.append('amount', this.credit_amount);
                    formData.append('payment_mode', this.credit_payment_mode);
                    formData.append('date', this.payment_date);
                    formData.append('description', this.description);

                    this.submit_button_flag = true;

                    axios.post('/api/purchase-credit-payment', formData, {
                            headers: {
                                'Authorization': `Bearer ${this.token}`
                            }
                        })
                        .then(response => {
                            this.showAPIResponse(response);
                        })
                        .catch(error => {
                            this.submit_button_flag = false;
                            if (error.response && error.response.data.errors) {
                                this.formErrors = error.response.data.errors;
                            } else {
                                Vue.$toast.error('An error occurred while processing the payment.', 'Error');
                            }
                        });
                },
                showEditSupplierModal(data) {
                    if (data.id > 0) {
                        app.supplier_name = data.supplier_name;
                        app.ar_supplier_name = data.ar_supplier_name;
                        app.commercial_reg_no = data.commercial_reg_no;
                        app.vat_reg_no = data.vat_reg_no;
                        app.email = data.email;
                        app.phone = data.phone;
                        app.country_name = data.country_name;
                        app.city = data.city;
                        app.legal_form = data.legal_form;
                        app.remarks = data.remarks;
                        app.address = data.address;
                        app.status = String(data.status);
                        app.opening_balance = data.balance
                        app.id = data.id;
                        const balanceAmount = parseFloat(data.balance);
                        app.open_balance = isNaN(balanceAmount) ? 0 : balanceAmount;
                        app.formSubmitted = false;
                        app.formErrors = {};

                        app.modelHeading = "Edit Supplier";
                        app.modelBtn = "Update";

                        $('#add_supplier').modal('show');

                    } else {
                        app.resetForm();
                        app.modelHeading = "Add Supplier";
                        app.modelBtn = "Create";
                        app.open_balance = 0;
                        $('#add_supplier').modal('show');
                    }

                },
                resetForm() {
                    app.supplier_name = '';
                    app.ar_supplier_name = '';
                    app.commercial_reg_no = '';
                    app.vat_reg_no = '';
                    app.email = '';
                    app.phone = '';
                    app.country_name = '{{ config('constants.UAE') }}';
                    app.city = '',
                        app.legal_form = '';
                    app.remarks = '';
                    app.address = '';
                    app.status = "1";
                    app.id = '';
                    app.opening_balance = '';
                    app.open_balance = 0;
                    app.formSubmitted = false;
                    app.formErrors = {};

                    if (this.errors && this.errors.clear) {
                        this.errors.clear();
                    }

                },
                validateBeforeSubmit() {
                    this.$validator.validateAll();
                    // if (!this.phone) {
                    //     this.formErrors['phone'] = "Phone is required.";
                    //     return;
                    // }

                    // if (this.phone.toString().length !== 10) {
                    //     this.formErrors['phone'] = "Phone number must be exactly 10 digits.";
                    //     return;
                    // }
                    console.log(this.errors);
                    if (!this.errors.any()) {
                        this.createSupplier();
                    }
                },
                createSupplier() {
                    const formData = new FormData();

                    formData.append("supplier_name", app.supplier_name);
                    formData.append("ar_supplier_name", app.ar_supplier_name);
                    formData.append("commercial_reg_no", app.commercial_reg_no);
                    formData.append("vat_reg_no", app.vat_reg_no);
                    formData.append("email", app.email);
                    formData.append("phone", app.phone);
                    formData.append("country_name", app.country_name);
                    formData.append("city", app.city);
                    formData.append("legal_form", app.legal_form);
                    formData.append("remarks", app.remarks);
                    formData.append("address", app.address);
                    formData.append("status", app.status);
                    formData.append("opening_balance", app.opening_balance);
                    formData.append("id", app.id);
                    formData.append("user_id", this.user_id);

                    app.submit_button_flag = true;

                    if (app.id > 0) {
                        formData.append("_method", "put");
                        formData.append("id", app.id);

                        axios.post("/api/supplier/update", formData)
                            .then(response => {
                                app.showAPIResponse(response);
                            })
                            .catch(error => {
                                app.submit_button_flag = false;
                                if (error.response && error.response.data) {
                                    Vue.$toast.error(error.response.data.message, 'Error Alert');
                                    app.formErrors = error.response.data.errors || {};
                                } else {
                                    Vue.$toast.error('Something went wrong.', 'Error Alert');
                                }
                            });

                    } else {
                        axios.post("/api/supplier/store", formData)
                            .then(response => {
                                app.showAPIResponse(response);
                            })
                            .catch(error => {
                                app.submit_button_flag = false;
                                if (error.response && error.response.data) {
                                    Vue.$toast.error(error.response.data.message, 'Error Alert');
                                    app.formErrors = error.response.data.errors || {};
                                } else {
                                    Vue.$toast.error('Something went wrong.', 'Error Alert');
                                }
                            });
                    }
                },

                showAPIResponse(response) {
                    if (response.data.code == 0) {

                        Vue.$toast.success(response.data.message, 'Success Alert');
                        app.submit_button_flag = false;
                        app.formSubmitted = true;
                        app.formErrors = {};

                        this.getSupplierList();
                        app.resetForm();

                        $('#add_supplier').modal('hide');
                        $('#add_payment').modal('hide');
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
                showPayModal(data) {
                    this.resetPaymentForm();
                    this.modelHeading = 'Add Payment';
                    this.modelBtn = 'Pay';
                    this.credit_amount = data.balance;
                    this.credit_balance_amount = data.balance;
                    this.supplier_id = data.id;
                    this.payingSupplierName = data.supplier_name;
                    this.payment_date = this.getCurrentDate();
                    $('#add_payment').modal('show');
                },

                deleteItem(data) {
                    Swal.fire({
                        title: "Are you sure you want to remove " + data.supplier_code + "?",
                        text: "You won't be able to revert this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, delete it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/delete/supplier", {
                                    data: {
                                        id: data.id,
                                        user_id: this.user_id
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.error("Error deleting tag:", error);
                                });
                        }
                    });
                },

                getSupplierList: function(page = 1) {
                    const url = "/api/supplier/list";
                    this.loading = true;
                    axios.get(url, {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            status: this.filters.status,
                            balance: this.filters.balance,
                        }
                    }).then(response => {
                        app.supplierList = response.data.data.suppliers;
                        app.pagination = response.data.data.pagination;
                        if (response.data.data.summary) app.summary = response.data.data.summary;
                        app.loading = false;
                    }).catch(() => {
                        app.loading = false;
                        Vue.$toast.error('Failed to load suppliers.', 'Error');
                    });
                },
                // wait until typing pauses, and always search from page 1
                onSearchInput() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getSupplierList(1), 350);
                },
                setFilter(key, value) {
                    this.filters[key] = value;
                    this.getSupplierList(1);
                },
                resetFilters() {
                    this.search = '';
                    this.filters = {
                        status: '',
                        balance: ''
                    };
                    this.getSupplierList(1);
                },
                money(value) {
                    const n = parseFloat(value) || 0;
                    return n.toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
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

                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (userJson) {
                        const user = JSON.parse(userJson);
                        this.logged_user_id = user.data.id;
                        this.token = user.data.token;
                        $('#user_name').text(user.data.name || 'Unknown');
                        if (user.data.user_type === 'superadmin') {
                            $('#user_type').text('Super Admin');
                        }
                        const userImage = user.data.user_image;
                        const defaultImg = 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                        $('#user_image').attr('src', userImage ? this.base_url + '/storage/' + userImage :
                            defaultImg);
                        $('#user_image_header').attr('src', userImage ? this.base_url + '/storage/' + userImage :
                            defaultImg);
                    }
                },

                resetPaymentForm() {
                    // this.credit_amount = '';
                    this.credit_payment_mode = '';
                    this.description = '';
                    this.payment_date = this.getCurrentDate();

                    this.formErrors = {};
                    this.submit_button_flag = false;
                    this.formSubmitted = false;
                },
            }
        });
    </script>
@endsection
