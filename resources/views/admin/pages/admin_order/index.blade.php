@extends('admin.layout.base')
@section('main-content')
<link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
<style>
    /* ================= Create order (oxco-) ================= */
    .oxco-card {
        background: #fff;
        border: 1px solid var(--oxo-border);
        border-radius: 18px;
        box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        padding: 14px 16px 6px;
        margin-bottom: 14px;
        animation: oxoUp .45s cubic-bezier(.2, .8, .2, 1) both;
    }

    .oxco-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 10px;
    }

    .oxco-head h5 {
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14.5px;
        font-weight: 700;
        color: var(--oxo-ink);
    }

    .oxco-head h5 .ico {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: var(--c);
        background: color-mix(in srgb, var(--c) 12%, white);
    }

    .oxco-field {
        margin-bottom: 10px;
    }

    .oxco-field>label {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: #4a5d78;
        margin-bottom: 4px;
    }

    .oxo .oxco-card .form-control,
    .oxo .oxco-card .form-select {
        height: 38px;
        font-size: 13.5px;
        border-radius: 10px;
        border: 1.5px solid #e3eaf3;
        background-color: #fbfdff;
    }

    .oxo .oxco-card textarea.form-control {
        height: auto;
    }

    .oxo .oxco-card .form-control:focus,
    .oxo .oxco-card .form-select:focus {
        background-color: #fff;
        border-color: var(--oxo-brand);
        box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
    }

    .oxo .oxco-card .form-control:disabled,
    .oxo .oxco-card .form-select:disabled {
        background: #f3f6fa;
        color: #8aa0ba;
    }

    /* select2 skin */
    .oxco-cust-row {
        display: flex;
        gap: 8px;
        align-items: flex-end;
    }

    .oxco-cust-row .oxco-s2 {
        flex: 1 1 auto;
        min-width: 0;
    }

    .oxo .select2-container .select2-selection--single {
        height: 38px;
        border-radius: 10px;
        border: 1.5px solid #e3eaf3;
        background: #fbfdff;
        display: flex;
        align-items: center;
    }

    .oxo .select2-container--open .select2-selection--single,
    .oxo .select2-container--focus .select2-selection--single {
        border-color: var(--oxo-brand);
        box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
    }

    .oxo .select2-container .select2-selection__rendered {
        font-size: 13.5px;
        color: var(--oxo-ink);
    }

    .oxo .select2-container .select2-selection__arrow {
        height: 36px;
    }

    .select2-dropdown {
        border-radius: 12px !important;
        border-color: #e3eaf3 !important;
        overflow: hidden;
        box-shadow: 0 20px 40px -16px rgba(20, 35, 58, .3);
    }

    .select2-results__option--highlighted {
        background: #c2185b !important;
    }

    .oxco-newcust {
        height: 38px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px dashed #b9d6f5;
        background: #eef6ff;
        color: var(--oxo-water);
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .oxco-newcust:hover {
        background: var(--oxo-water);
        color: #fff;
        border-style: solid;
    }

    /* product entry */
    .oxco-entry {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .oxco-nums {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto;
        gap: 10px;
        align-items: end;
    }

    .oxco-step {
        display: flex;
        align-items: stretch;
        border: 1.5px solid #e3eaf3;
        border-radius: 10px;
        background: #fbfdff;
        overflow: hidden;
        height: 38px;
    }

    .oxco-step button {
        width: 32px;
        border: 0;
        background: #f3f6fa;
        color: #4a5d78;
        font-size: 15px;
        flex: 0 0 auto;
    }

    .oxco-step button:hover {
        background: #e9eef5;
        color: var(--oxo-brand);
    }

    .oxo .oxco-card .oxco-step input.form-control {
        border: 0;
        border-radius: 0;
        height: 34px;
        text-align: center;
        font-weight: 700;
        background: transparent;
        box-shadow: none;
        padding: 0 4px;
    }

    .oxco-add {
        height: 38px;
        padding: 0 16px;
        border: 0;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(135deg, #c2185b, #ff4f8b);
        box-shadow: 0 8px 16px -10px rgba(194, 24, 91, .8);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .oxco-add:disabled {
        opacity: .5;
        box-shadow: none;
    }

    .oxco-preview {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        flex-wrap: wrap;
        margin: 2px 0 10px;
        padding: 8px 12px;
        border-radius: 12px;
        background: linear-gradient(135deg, #fff5f9, #f1f7ff);
        border: 1px dashed #f3dbe6;
        font-size: 12.5px;
        color: #4a5d78;
    }

    .oxco-preview b {
        font-size: 15px;
        color: var(--oxo-brand);
    }

    .oxco-step.is-invalid {
        border-color: #e11d48;
        box-shadow: 0 0 0 3px rgba(225, 29, 72, .12);
    }

    .oxco-stock-warn {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 10px;
        padding: 9px 12px;
        border-radius: 11px;
        background: #ffe9ee;
        border: 1px solid #fecdd3;
        color: #be123c;
        font-size: 12.5px;
        font-weight: 700;
    }

    .oxco-stock-ok {
        font-size: 11.5px;
        font-weight: 700;
        color: #0f9d63;
        background: #e9f8f1;
        padding: 2px 8px;
        border-radius: 999px;
    }

    .oxco-stock-low {
        font-size: 11.5px;
        font-weight: 700;
        color: #e11d48;
        background: #ffe9ee;
        padding: 2px 8px;
        border-radius: 999px;
    }

    /* toggle */
    .oxco-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 12px;
        border-radius: 12px;
        background: #f8fafd;
        border: 1px solid var(--oxo-border);
        margin-bottom: 10px;
        cursor: pointer;
        user-select: none;
    }

    .oxco-toggle b {
        display: block;
        font-size: 13px;
        color: var(--oxo-ink);
    }

    .oxco-toggle small {
        font-size: 11.5px;
        color: var(--oxo-muted);
    }

    .oxco-switch {
        position: relative;
        width: 40px;
        height: 22px;
        flex: 0 0 auto;
    }

    .oxco-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .oxco-switch span {
        position: absolute;
        inset: 0;
        border-radius: 999px;
        background: #d6dfeb;
        transition: background .2s;
    }

    .oxco-switch span::before {
        content: "";
        position: absolute;
        width: 16px;
        height: 16px;
        left: 3px;
        top: 3px;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, .2);
        transition: transform .2s;
    }

    .oxco-switch input:checked+span {
        background: #0f9d63;
    }

    .oxco-switch input:checked+span::before {
        transform: translateX(18px);
    }

    /* summary */
    .oxco-summary {
        position: sticky;
        top: 76px;
        background: #fff;
        border: 1px solid var(--oxo-border);
        border-radius: 18px;
        box-shadow: 0 20px 44px -28px rgba(20, 35, 58, .55);
        overflow: hidden;
        margin-bottom: 20px;
        animation: oxoUp .45s .08s cubic-bezier(.2, .8, .2, 1) both;
    }

    .oxco-sum-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        color: #fff;
        background:
            radial-gradient(300px 140px at 90% 0%, rgba(95, 212, 255, .4), transparent 70%),
            linear-gradient(120deg, #a3134c 0%, #c2185b 35%, #6a2fc9 75%, #1f8de8 100%);
    }

    .oxco-sum-head h5 {
        margin: 0;
        color: #fff;
        font-size: 15px;
        font-weight: 800;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .oxco-sum-head .n {
        padding: 2px 9px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .2);
        font-size: 12px;
        font-weight: 700;
    }

    .oxco-cart {
        max-height: 34vh;
        overflow-y: auto;
        padding: 6px 10px;
    }

    .oxco-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 6px;
        border-bottom: 1px dashed var(--oxo-border);
        animation: oxoUp .25s ease both;
    }

    .oxco-item:last-child {
        border-bottom: 0;
    }

    .oxco-item .ic {
        width: 32px;
        height: 32px;
        flex: 0 0 auto;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: linear-gradient(135deg, #1f8de8, #5fd4ff);
        font-size: 15px;
    }

    .oxco-item .main {
        flex: 1 1 auto;
        min-width: 0;
    }

    .oxco-item .main b {
        display: block;
        font-size: 13px;
        color: var(--oxo-ink);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .oxco-item .main small {
        font-size: 11.5px;
        color: var(--oxo-muted);
    }

    .oxco-free {
        display: inline-flex;
        padding: 1px 6px;
        border-radius: 6px;
        font-size: 10.5px;
        font-weight: 700;
        color: #0f9d63;
        background: #e5f7ef;
        margin-left: 4px;
    }

    .oxco-item .amt {
        font-size: 13.5px;
        font-weight: 800;
        color: var(--oxo-ink);
        white-space: nowrap;
    }

    .oxco-x {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        border: 1px solid #fbd0da;
        background: #fff;
        color: #e11d48;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex: 0 0 auto;
    }

    .oxco-x:hover {
        background: #e11d48;
        color: #fff;
    }

    .oxco-empty {
        text-align: center;
        padding: 22px 10px;
        color: var(--oxo-muted);
        font-size: 13px;
    }

    .oxco-empty i {
        display: block;
        font-size: 32px;
        color: #c9d5e3;
        margin-bottom: 4px;
    }

    .oxco-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 16px;
        background: linear-gradient(135deg, #fff5f9, #f1f7ff);
        border-top: 1px dashed #f3dbe6;
        border-bottom: 1px dashed #f3dbe6;
    }

    .oxco-total span {
        font-size: 13px;
        font-weight: 700;
        color: var(--oxo-ink);
    }

    .oxco-total b {
        font-size: 22px;
        font-weight: 800;
        color: var(--oxo-brand);
    }

    .oxco-sum-body {
        padding: 12px 16px 14px;
    }

    .oxco-sec {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 2px 0 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: var(--oxo-muted);
    }

    .oxco-sec::after {
        content: "";
        flex: 1;
        height: 1px;
        background: var(--oxo-border);
    }

    .oxco-pay {
        display: grid;
        grid-template-columns: 1fr 1.2fr 30px;
        gap: 6px;
        margin-bottom: 6px;
    }

    .oxco-summary .form-control,
    .oxco-summary .form-select {
        height: 36px;
        font-size: 13px;
        border-radius: 10px;
        border: 1.5px solid #e3eaf3;
        background-color: #fbfdff;
    }

    .oxco-summary textarea.form-control {
        height: auto;
    }

    .oxco-summary .form-control:focus,
    .oxco-summary .form-select:focus {
        border-color: var(--oxo-brand);
        box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
    }

    .oxco-summary .form-control:disabled,
    .oxco-summary .form-select:disabled {
        background: #f3f6fa;
    }

    .oxco-pay-actions {
        display: flex;
        gap: 6px;
        margin-bottom: 8px;
    }

    .oxco-pay-actions button {
        flex: 1;
        height: 30px;
        border-radius: 9px;
        border: 1px dashed #d6e1ee;
        background: #fff;
        font-size: 12px;
        font-weight: 700;
        color: var(--oxo-water);
    }

    .oxco-pay-actions button:hover:not(:disabled) {
        border-color: var(--oxo-water);
        background: #f1f7ff;
    }

    .oxco-pay-actions button:disabled {
        opacity: .45;
    }

    .oxco-msg {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .oxco-msg.ok {
        color: #0f9d63;
        background: #e5f7ef;
    }

    .oxco-msg.short {
        color: #c2410c;
        background: #fff1e6;
    }

    .oxco-msg.over {
        color: #e11d48;
        background: #ffe9ee;
    }

    .oxco-submit {
        width: 100%;
        height: 46px;
        border: 0;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, #0b7a4d, #0f9d63);
        box-shadow: 0 14px 26px -14px rgba(15, 157, 99, .9);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .oxco-submit:disabled {
        opacity: .55;
        box-shadow: none;
        cursor: not-allowed;
    }

    /* add-customer dialog skin */
    #addCustomer_popup .modal-content {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
    }

    #addCustomer_popup .modal-header {
        border: 0;
        color: #fff;
        background: linear-gradient(120deg, #a3134c 0%, #c2185b 35%, #6a2fc9 75%, #1f8de8 100%);
    }

    #addCustomer_popup .modal-title {
        color: #fff;
        font-weight: 800;
    }

    #addCustomer_popup .custom-btn-close {
        background: rgba(255, 255, 255, .18) !important;
        border-color: rgba(255, 255, 255, .3) !important;
        border-radius: 9px;
    }

    #addCustomer_popup .custom-btn-close i {
        color: #fff;
    }

    #addCustomer_popup .modal-body {
        background: #f5f8fc;
    }

    @media (max-width: 1199.98px) {
        .oxco-summary {
            position: static;
        }
    }

    @media (max-width: 767.98px) {
        .oxco-entry {
            grid-template-columns: 1fr;
        }

        .oxco-nums {
            grid-template-columns: 1fr 1fr;
        }

        .oxco-nums .oxco-add {
            grid-column: span 2;
            justify-content: center;
            width: 100%;
        }
    }

    @media (max-width: 575.98px) {
        .oxco-cust-row {
            flex-wrap: wrap;
        }

        .oxco-newcust {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div id="app">
    <div class="page-wrapper">
        <div class="content oxo">

            <!-- Page Header -->
            <div class="page-header">
                <h4 class="page-title">Create Order</h4>
                <p class="oxo-sub">Pick the customer, add products to the cart, then assign delivery and payment.</p>
            </div>

            <div class="row">
                <!-- ================= Left: customer + products ================= -->
                <div class="col-xl-8">

                    <div class="oxco-card">
                        <div class="oxco-head">
                            <h5><span class="ico" style="--c:#1f8de8"><i class="ti ti-user"></i></span>Customer</h5>
                        </div>
                        <div class="row">
                            <div class="col-md-6 oxco-field">
                                <label>Customer <span class="text-danger">*</span></label>
                                <div class="oxco-cust-row">
                                    <div class="oxco-s2">
                                        <select class="select2 form-control" id="select2-placeholder-single"
                                            v-model="customer_id">
                                            <option v-for="item in customersList" :value="item.id">
                                                @{{ item.customer_name }} ( @{{ item.phone_number }} )</option>
                                        </select>
                                    </div>
                                    <button type="button" class="oxco-newcust" @click="openAddCustomerModal"><i
                                            class="ti ti-user-plus"></i>New</button>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 oxco-field">
                                <label>Commission type</label>
                                <select class="form-select" v-model="commission_type">
                                    <option disabled value="">Select</option>
                                    <option v-for="item in commissionTypeList" :value="item.id">
                                        @{{ item.name }}</option>
                                </select>
                            </div>
                            <div class="col-md-3 col-6 oxco-field">
                                <label>Order date</label>
                                <input type="date" class="form-control" v-model="order_date" @change="onOrderDateChange">
                            </div>
                        </div>
                    </div>

                    <div class="oxco-card" style="animation-delay:60ms">
                        <div class="oxco-head">
                            <h5><span class="ico" style="--c:#c2185b"><i class="ti ti-shopping-cart-plus"></i></span>Add
                                products</h5>
                        </div>
                        <div class="oxco-entry">
                            <div class="oxco-field">
                                <label>Company</label>
                                <select class="form-select" v-model="selected_category"
                                    @change="getProductListByCategory">
                                    <option disabled value="">Select company</option>
                                    <option v-for="item in categoryList" :value="item.id">
                                        @{{ item.category_name }}</option>
                                </select>
                            </div>
                            <div class="oxco-field">
                                <label>Product</label>
                                <select class="form-select" v-model="selected_product" @change="updateSpecialPrice"
                                    :disabled="!selected_category">
                                    <option disabled value="">@{{ selected_category ? 'Select product' : 'Choose a company first' }}</option>
                                    <option v-for="item in productList" :value="item.id">
                                        @{{ item.product_name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="oxco-nums">
                            <div class="oxco-field">
                                <label>Price (SR)</label>
                                <input type="number" class="form-control" placeholder="0.00" v-model="special_price"
                                    min="0" step="any">
                            </div>
                            <div class="oxco-field">
                                <label>Qty</label>
                                <div class="oxco-step" :class="{ 'is-invalid': isStockExceeded }">
                                    <button type="button" @click="bump('qty', -1)" aria-label="Less">−</button>
                                    <input type="number" class="form-control" v-model="qty" min="0"
                                        @input="onQtyInput" @change="onQtyInput" @keyup.enter="addProductToCart">
                                    <button type="button" @click="bump('qty', 1)" aria-label="More">+</button>
                                </div>
                            </div>
                            <div class="oxco-field">
                                <label>Free qty</label>
                                <div class="oxco-step" :class="{ 'is-invalid': isStockExceeded }">
                                    <button type="button" @click="bump('free_qty', -1)" aria-label="Less">−</button>
                                    <input type="number" class="form-control" v-model="free_qty" min="0"
                                        @input="onQtyInput" @change="onQtyInput">
                                    <button type="button" @click="bump('free_qty', 1)" aria-label="More">+</button>
                                </div>
                            </div>
                            <div class="oxco-field">
                                <button type="button" class="oxco-add" @click="addProductToCart"
                                    :disabled="!selected_product || !(qty > 0) || isStockExceeded || checkingStock"><i class="ti ti-plus"></i>Add to
                                    cart</button>
                            </div>
                        </div>
                        <div class="oxco-stock-warn" v-if="stockWarningMessage">
                            <i class="ti ti-alert-triangle"></i>
                            <span>@{{ stockWarningMessage }}</span>
                        </div>
                        <div class="oxco-preview" v-if="selected_product">
                            <span>
                                @{{ selectedProductName }} · @{{ qty || 0 }} × SR @{{ money(special_price) }}
                                <template v-if="free_qty > 0"> <span class="oxco-free">+@{{ free_qty }} free</span></template>
                                <span v-if="selectedAvailableStock !== null" class="ms-2"
                                    :class="selectedAvailableStock > 0 ? 'oxco-stock-ok' : 'oxco-stock-low'">
                                    Available stock: @{{ selectedAvailableStock }}
                                </span>
                            </span>
                            <b>SR @{{ money((parseFloat(qty) || 0) * (parseFloat(special_price) || 0)) }}</b>
                        </div>
                    </div>
                </div>

                <!-- ================= Right: order summary ================= -->
                <div class="col-xl-4">
                    <div class="oxco-summary">
                        <div class="oxco-sum-head">
                            <h5><i class="ti ti-shopping-cart"></i>Order</h5>
                            <span class="n">@{{ cart.length }} item@{{ cart.length === 1 ? '' : 's' }}</span>
                        </div>

                        <div class="oxco-cart">
                            <div class="oxco-empty" v-if="!cart.length"><i class="ti ti-shopping-cart-off"></i>Cart is
                                empty. Add products on the left.</div>
                            <div class="oxco-item" v-for="(item, index) in cart" :key="item.id">
                                <span class="ic"><i class="ti ti-droplet"></i></span>
                                <div class="main">
                                    <b>@{{ item.product_name }}</b>
                                    <small>@{{ item.qty }} × SR @{{ money(item.price) }}<span class="oxco-free"
                                            v-if="item.free_qty">+@{{ item.free_qty }} free</span></small>
                                </div>
                                <span class="amt">@{{ money(item.qty * item.price) }}</span>
                                <button type="button" class="oxco-x" title="Remove" @click="removeFromCart(index)"><i
                                        class="ti ti-x"></i></button>
                            </div>
                        </div>

                        <div class="oxco-total">
                            <span>Total</span><b>SR @{{ money(cartTotal) }}</b>
                        </div>

                        <div class="oxco-sum-body">
                            <div class="oxco-sec">Delivery</div>
                            <label class="oxco-toggle" for="direct_sale">
                                <div>
                                    <b>Direct sale</b>
                                    <small>Handed over now, no salesman delivery</small>
                                </div>
                                <span class="oxco-switch">
                                    <input type="checkbox" id="direct_sale" v-model="is_direct_sale"
                                        @change="handleDirectSaleChange">
                                    <span></span>
                                </span>
                            </label>
                            <div class="mb-2" v-if="!is_direct_sale">
                                <select class="form-select" v-model="salesman_id">
                                    <option disabled value="">Assign salesman *</option>
                                    <option v-for="item in saleManList" :value="item.id">@{{ item.name }}</option>
                                </select>
                            </div>
                            <textarea class="form-control mb-3" v-model="description" rows="2"
                                placeholder="Description (optional)"></textarea>

                            <div class="oxco-sec">Payment</div>
                            <div class="oxco-pay" v-for="(row, index) in payment_rows" :key="'pay' + index">
                                <input type="number" placeholder="0.00" min="0" step="0.01"
                                    class="form-control fw-bold" v-model="row.amount_taken" :disabled="row.disabled">
                                <select class="form-select" v-model="row.payment_mode" :disabled="row.disabled">
                                    <option value="">Mode</option>
                                    <option value="{{ config('constants.CASH') }}">Cash</option>
                                    <option value="{{ config('constants.CREDIT') }}">Credit (pay later)</option>
                                    <option value="{{ config('constants.BANK_TRANSFER_ALRAJHI') }}">Transfer Alrajhi
                                    </option>
                                    <option value="{{ config('constants.BANK_TRANSFER_SAB') }}">Transfer SAB</option>
                                    <option value="{{ config('constants.POS_ALRAJHIS') }}">POS Alrajhi</option>
                                    <option value="{{ config('constants.POS_SAB') }}">POS SAB</option>
                                </select>
                                <button type="button" class="oxco-x" style="width:30px;height:36px"
                                    v-if="payment_rows.length > 1" title="Remove payment"
                                    @click="removePaymentRow(index)"><i class="ti ti-trash"></i></button>
                            </div>
                            <div class="oxco-pay-actions">
                                <button type="button" @click="addPaymentRow" :disabled="paymentRemaining <= 0.009"><i
                                        class="ti ti-plus"></i> Split payment</button>
                            </div>

                            <div class="oxco-msg" :class="paymentState" v-if="parseFloat(cartTotal) > 0">
                                <span><i class="ti"
                                        :class="paymentState === 'ok' ? 'ti-circle-check' : 'ti-alert-circle'"></i>
                                    @{{ paymentState === 'ok' ? 'Payments match the total' : (paymentState === 'over' ?
                                    'Payments exceed the total' : 'Still to allocate') }}</span>
                                <b v-if="paymentState !== 'ok'">SR @{{ money(Math.abs(paymentRemaining)) }}</b>
                            </div>

                            <button type="button" class="oxco-submit" @click="createAdminOrder"
                                :disabled="submit_button_flag || !cart.length">
                                <span v-if="submit_button_flag" class="oxo-spin" style="width:18px;height:18px"></span>
                                <i v-else class="ti ti-send"></i>
                                @{{ submit_button_flag ? 'Sending...' : 'Request order' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade" id="addCustomer_popup" role="dialog">
    <div class="modal-dialog modal-dialog-centered 	modal-xl">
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
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label"> Customer Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="customer_name"
                                    v-model="customer_name" placeholder="Customer Name"
                                    v-validate.initial="customer_name" data-rules="required">
                                <span v-if="formErrors['customer_name']"
                                    class="error text-danger">@{{ formErrors['customer_name'] }}</span>
                                <p class="text-danger" v-if="errors.has('customer_name')">@{{ errors.first('customer_name') }}
                                </p>
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Customer Name(ar)</label>
                                <input type="text" class="form-control" name="customer_name_ar"
                                    placeholder="Customer Name(ar)" v-model="customer_name_ar">
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Email</label>
                                <input type="email" class="form-control" name="email" v-model="email"
                                    placeholder="Email">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Phone <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="phone_number"
                                    v-model="phone_number" placeholder="Phone" v-validate.initial="phone_number"
                                    data-rules="required">
                                <span v-if="formErrors['phone_number']"
                                    class="error text-danger">@{{ formErrors['phone_number'] }}</span>
                                <p class="text-danger" v-if="errors.has('phone_number')">@{{ errors.first('phone_number') }}
                                </p>
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Customer Type <span
                                        class="text-danger">*</span></label>
                                <select v-model="customer_type" class="form-select"
                                    v-validate.initial="customer_type" data-rules="required">
                                    <option value="">Choose</option>
                                    <option value="{{ config('constants.WHOLESALE') }}">
                                        {{ config('constants.WHOLESALE') }}
                                    </option>
                                    <option value="{{ config('constants.RETAIL') }}">
                                        {{ config('constants.RETAIL') }}
                                    </option>
                                    <option value="{{ config('constants.OTHERS') }}">
                                        {{ config('constants.OTHERS') }}
                                    </option>
                                </select>
                                <span v-if="formErrors['customer_type']"
                                    class="error text-danger">@{{ formErrors['customer_type'] }}</span>
                                <p class="text-danger" v-if="errors.has('customer_type')">@{{ errors.first('customer_type') }}
                                </p>
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Postal Code</label>
                                <input type="number" class="form-control" name="postal_code"
                                    v-model="postal_code" placeholder="Postal Code">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Commercial Reg.No</label>
                                <input type="text" class="form-control" name="commercial_reg_no"
                                    v-model="commercial_reg_no" placeholder="Commercial Reg.No">
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Vat Reg.No</label>
                                <input type="text" class="form-control" name="vat_reg_no"
                                    v-model="vat_reg_no" placeholder="Vat Reg.No">
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Country</label>
                                <select v-model="country_name" class="form-select">
                                    <option value="">Choose</option>
                                    <option value="{{ config('constants.UAE') }}">
                                        {{ config('constants.UAE') }}
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">City</label>
                                <input type="text" class="form-control" name="city" v-model="city"
                                    placeholder="City">
                            </div>
                            <div class="col-md-4 mb-6">
                                <label clacol-md-4 mb-6ss="col-form-label">National Address No</label>
                                <input type="text" class="form-control" name="national_address_no"
                                    v-model="national_address_no" placeholder="National Address No">
                            </div>
                            <div class="col-md-4 mb-6">
                                <label clacol-md-4 mb-6ss="col-form-label">Account No</label>
                                <input type="text" class="form-control" name="account_no"
                                    v-model="account_no" placeholder="Account No">
                            </div>


                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4 mb-6">
                                <label clacol-md-4 mb-6ss="col-form-label">CR Number</label>
                                <input type="text" class="form-control" name="cr_no" v-model="cr_no"
                                    placeholder="CR Number">
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Remarks</label>
                                <input type="text" class="form-control" name="remarks" v-model="remarks"
                                    placeholder="remarks">
                            </div>
                            <div class="col-md-4 mb-6 ">
                                <label class="col-form-label">Address</label>
                                <textarea class="form-control" rows="1" v-model="address" placeholder="Address"></textarea>
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Latitude</label>
                                <input type="number" class="form-control" name="latitude" v-model="latitude"
                                    placeholder="Latitude" step="any">
                            </div>
                            <div class="col-md-4 mb-6">
                                <label class="col-form-label">Longitude</label>
                                <input type="number" class="form-control" name="longitude" v-model="longitude"
                                    placeholder="Longitude" step="any">
                            </div>
                            <div class="col-md-4 mb-6" v-if="!open_balance">
                                <label class="col-form-label">Opening Balance</label>
                                <input type="number" class="form-control" name="open_balance"
                                    v-model="open_balance" placeholder="Opening Balance" step="any">
                            </div>

                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="col-form-label">Status</label>
                        <div class="d-flex align-items-center">
                            <div class="me-2">
                                <input type="radio" class="status-radio" id="add-active" name="status"
                                    value="1" v-model="status">
                                <label for="add-active">Active</label>
                            </div>
                            <div>
                                <input type="radio" class="status-radio" id="add-inactive" name="status"
                                    value="0" v-model="status">
                                <label for="add-inactive">Inactive</label>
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
</div>
<!-- /#app -->
@endsection



@section('script')
<script>
    var app = new Vue({
        el: '#app',
        data: {
            loading: false,
            base_url: "{{ url('/') }}",
            taxList: [],
            customersList: [],
            commissionTypeList: [],
            categoryList: [],
            productList: [],
            saleManList: [],
            selected_category: '',
            selected_product: '',
            special_price: 0,
            free_qty: 0,
            sufficient_stock: false,
            checkingStock: false,
            lastWarnedStockKey: '',
            qty: 0,
            stockData: '',
            commission_type: '',
            customer_id: '',
            salesman_id: '',
            description: '',
            user_id: '',
            order_date: '',
            is_direct_sale: false,
            id: '',
            modelBtn: '',
            modelHeading: '',
            formSubmitted: false,
            submit_button_flag: false,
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

            cart: [],
            payment_rows: [{
                payment_id: null,
                amount_taken: 0,
                payment_mode: '',
                disabled: false
            }],
            accounts: [],
            grandTotal: 0,
            remainingAmount: 0,

            modelBtn: 'Submit',
            modelHeading: 'Create Customer',
            logged_user_id: '',
            customer_name: '',
            customer_name_ar: '',
            email: '',
            phone_number: '',
            customer_type: '',
            postal_code: '',
            commercial_reg_no: '',
            vat_reg_no: '',
            country_name: "{{ config('constants.UAE') }}",
            city: '',
            account_no: '',
            cr_no: '',
            national_address_no: '',
            remarks: '',
            status: '',
            latitude: '',
            longitude: '',
            open_balance: '',
            address: ''
        },

        computed: {
            selectedProductName() {
                const p = this.productList.find(x => x.id === this.selected_product);
                return p ? p.product_name : '';
            },
            selectedAvailableStock() {
                if (!this.selected_product || !this.stockData || this.stockData.product_id != this.selected_product) {
                    return null;
                }
                return parseFloat(this.stockData.available_stock) || 0;
            },
            cartQtyForSelectedProduct() {
                if (!this.selected_product) return 0;
                return this.cart.reduce((sum, item) => {
                    if (item.id != this.selected_product) return sum;
                    return sum + (parseFloat(item.qty) || 0) + (parseFloat(item.free_qty) || 0);
                }, 0);
            },
            totalRequestedForSelected() {
                return this.cartQtyForSelectedProduct + (parseFloat(this.qty) || 0) + (parseFloat(this.free_qty) || 0);
            },
            isStockExceeded() {
                if (!this.selected_product || this.selectedAvailableStock === null) return false;
                const entered = (parseFloat(this.qty) || 0) + (parseFloat(this.free_qty) || 0);
                if (entered <= 0 && this.selectedAvailableStock > 0) return false;
                return this.totalRequestedForSelected > this.selectedAvailableStock;
            },
            stockWarningMessage() {
                if (!this.isStockExceeded) return '';
                const avail = this.selectedAvailableStock;
                const inCart = this.cartQtyForSelectedProduct;
                const req = this.totalRequestedForSelected;
                return `${this.selectedProductName || 'Product'} available stock is only ${avail}. Requested quantity is ${req}${inCart > 0 ? ' (includes ' + inCart + ' in cart)' : ''}.`;
            },
            paymentRemaining() {
                const paid = this.payment_rows.reduce((s, r) => s + (parseFloat(r.amount_taken) || 0), 0);
                return (parseFloat(this.cartTotal) || 0) - paid;
            },
            paymentState() {
                if (Math.abs(this.paymentRemaining) < 0.01) return 'ok';
                return this.paymentRemaining < 0 ? 'over' : 'short';
            },
            cartTotal() {
                const total = this.cart.reduce((sum, item) => sum + ((parseFloat(item.qty) || 0) * (parseFloat(
                    item.price) || 0)), 0);
                this.grandTotal = parseFloat(total.toFixed(2));
                return this.grandTotal.toFixed(2);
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
            validateBeforeSubmit() {
                this.$validator.validateAll();
                console.log(this.errors);
                if (!this.errors.any()) {
                    this.createCustomer();
                }
            },
            // createCustomer() {
            //     const formData = new FormData();

            //     formData.append("customer_name", app.customer_name);
            //     formData.append("customer_name_ar", app.customer_name_ar);
            //     formData.append("postal_code", app.postal_code);
            //     formData.append("customer_type", app.customer_type);
            //     formData.append("commercial_reg_no", app.commercial_reg_no);
            //     formData.append("vat_reg_no", app.vat_reg_no);
            //     formData.append("email", app.email);
            //     formData.append("phone_number", app.phone_number);
            //     formData.append("country_name", app.country_name ? app.country_name : '');
            //     formData.append("city", app.city ? app.city : '');
            //     formData.append("account_no", app.account_no ? app.account_no : '');
            //     formData.append("cr_no", app.cr_no ? app.cr_no : '');
            //     formData.append("national_address_no", app.national_address_no ? app.national_address_no : '');
            //     formData.append("remarks", app.remarks);
            //     formData.append("address", app.address ? app.address : '');
            //     formData.append("status", app.status);
            //     formData.append("latitude", app.latitude);
            //     formData.append("longitude", app.longitude);
            //     formData.append("opening_balance", app.open_balance);
            //     formData.append("logged_user_id", this.logged_user_id);

            //     app.submit_button_flag = true;

            //     axios.post("/api/customer/store", formData)
            //         .then(response => {
            //             this.showAPIResponse(response);
            //             if (response.data.code === 0) {
            //                 this.getCustomerList();
            //             }
            //         })
            //         .catch(error => {
            //             this.submit_button_flag = false;
            //             this.formErrors = error.response?.data?.errors || {};
            //             Vue.$toast.error('Failed to create customer', 'Error');
            //         });
            // },
            createCustomer() {
                const formData = new FormData();
                formData.append("customer_name", this.customer_name);
                formData.append("customer_name_ar", this.customer_name_ar);
                formData.append("postal_code", this.postal_code);
                formData.append("customer_type", this.customer_type);
                formData.append("commercial_reg_no", this.commercial_reg_no);
                formData.append("vat_reg_no", this.vat_reg_no);
                formData.append("email", this.email);
                formData.append("phone_number", this.phone_number);
                formData.append("country_name", this.country_name ? this.country_name : '');
                formData.append("city", this.city ? this.city : '');
                formData.append("account_no", this.account_no ? this.account_no : '');
                formData.append("cr_no", this.cr_no ? this.cr_no : '');
                formData.append("national_address_no", this.national_address_no ? this.national_address_no :
                    '');
                formData.append("remarks", this.remarks);
                formData.append("address", this.address ? this.address : '');
                formData.append("status", this.status);
                formData.append("latitude", this.latitude);
                formData.append("longitude", this.longitude);
                formData.append("opening_balance", this.open_balance);
                formData.append("logged_user_id", this.logged_user_id);

                this.submit_button_flag = true;

                axios.post("/api/customer/store", formData)
                    .then(response => {
                        this.showAPIResponse(response);
                        if (response.data.code === 0) {
                            // Store the newly created customer ID
                            const newCustomerId = response.data.data?.id || null;
                            // Refresh customer list and select new customer
                            this.getCustomerList(newCustomerId);
                        }
                    })
                    .catch(error => {
                        this.submit_button_flag = false;
                        this.formErrors = error.response?.data?.errors || {};
                        Vue.$toast.error('Failed to create customer', 'Error');
                    });
            },
            createAdminOrder() {
                // Validate customer selection
                if (!this.customer_id || this.customer_id === '') {
                    Vue.$toast.error('Please select a customer', 'Error Alert');
                    return;
                }



                // Validate product selection and quantity
                if (this.cart.length === 0) {
                    Vue.$toast.error('Please add at least one product with quantity', 'Error Alert');
                    return;
                }

                // Check if all products have at least 1 quantity
                const hasInvalidQty = this.cart.some(item => !item.qty || parseFloat(item.qty) < 1);
                if (hasInvalidQty) {
                    Vue.$toast.error('All products must have at least 1 quantity', 'Error Alert');
                    return;
                }

                // Validate salesman selection (only if not direct sale)
                if (!this.is_direct_sale && (this.salesman_id == null || this.salesman_id === '')) {
                    Vue.$toast.error('Please select salesman', 'Error Alert');
                    return;
                }

                this.submit_button_flag = true;
                const formData = new FormData();
                formData.append('customer_id', this.customer_id);
                formData.append('commission_type', this.commission_type);
                formData.append('salesman_id', this.is_direct_sale ? this.user_id : this.salesman_id);
                formData.append('user_id', this.user_id);
                formData.append('description', this.description || '');
                formData.append('order_date', this.order_date || this.getCurrentDate());
                formData.append('is_direct_sale', this.is_direct_sale ? 1 : 0);
                formData.append('cart', JSON.stringify(this.cart));
                formData.append('payment_rows', JSON.stringify(this.payment_rows));
                formData.append('customer_type', 'in');

                axios.post("/api/admin-order/store", formData)
                    .then(response => {
                        this.showAPIResponse(response);
                    })
                    .catch(error => {
                        this.submit_button_flag = false;
                        const responseData = error.response?.data || {};

                        if (responseData.errors) {
                            this.formErrors = responseData.errors;
                        } else {
                            this.formErrors = {};
                        }

                        if (responseData.message) {
                            Vue.$toast.error(responseData.message, 'Error Alert');
                        } else {
                            Vue.$toast.error('Something went wrong while creating the order.', 'Error Alert');
                        }

                        console.error(error);
                    });
            },

            // showAPIResponse(response) {
            //     if (response.data && response.data.code == 0) {
            //         Vue.$toast && Vue.$toast.success(response.data.message, 'Success Alert');
            //         this.submit_button_flag = false;
            //         this.formSubmitted = true;
            //         this.formErrors = {};
            //         this.resetForm();
            //         $('#addCustomer_popup').modal('hide');
            //     } else {
            //         Vue.$toast && Vue.$toast.error(response.data.message || 'Something went wrong',
            //             'Error Alert');
            //         this.submit_button_flag = false;
            //     }
            // },
            showAPIResponse(response) {
                if (response.data && response.data.code == 0) {
                    Vue.$toast.success(response.data.message, 'Success Alert');
                    this.submit_button_flag = false;
                    this.formSubmitted = true;
                    this.formErrors = {};
                    this.resetForm();
                    $('#addCustomer_popup').modal('hide');
                } else {
                    Vue.$toast.error(response.data.message || 'Something went wrong', 'Error Alert');
                    this.submit_button_flag = false;
                }
            },

            money(value) {
                const n = parseFloat(value) || 0;
                return n.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            },
            // +/- buttons next to qty and free qty
            bump(field, delta) {
                const v = (parseInt(this[field]) || 0) + delta;
                this[field] = Math.max(0, v);
                this.onQtyInput();
            },
            handleDirectSaleChange() {
                if (this.is_direct_sale) {
                    this.salesman_id = '';
                }
            },
            getCurrentDate() {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            },
            resetForm() {
                this.customer_id = '';
                this.commission_type = '';
                this.salesman_id = '';
                this.description = '';
                this.order_date = this.getCurrentDate();
                this.is_direct_sale = false;
                this.selected_category = '';
                this.selected_product = '';
                this.stockData = '';
                this.sufficient_stock = false;
                this.checkingStock = false;
                this.lastWarnedStockKey = '';
                this.special_price = 0;
                this.free_qty = 0;
                this.qty = 0;
                this.cart = [];
                this.payment_rows = [{
                    payment_id: null,
                    amount_taken: 0,
                    payment_mode: '',
                    disabled: false
                }];
                this.submit_button_flag = false;
                this.formSubmitted = false;
                this.formErrors = {};

                if (this.errors && this.errors.clear) {
                    this.errors.clear();
                }

                // update select2 visual state
                $('#select2-placeholder-single').val(null).trigger('change');
            },

            getTaxList: function(page = 1) {
                const url = "/api/tax/list";
                axios.get(url, {
                    params: {
                        page: page,
                        page_length: this.page_length,
                        search: this.search,
                    }
                }).then(response => {
                    this.taxList = response.data.data.tax || [];
                    this.pagination = response.data.data.pagination || this.pagination;
                    this.loading = false;
                }).catch(err => {
                    console.error('getTaxList error', err);
                });
            },

            // getCustomerList() {
            //     return axios.get('/api/customer/list', {
            //             params: {
            //                 platform: 'api'
            //             }
            //         })
            //         .then(response => {
            //             const payload = response.data.data || response.data || {};
            //             const rawCustomers = payload.customers || payload || [];
            //             this.customersList = rawCustomers.map(customer => ({
            //                 ...customer,
            //                 phone_number: (customer.phone_number || '').toString().trim(),
            //                 customer_name: (customer.customer_name || customer.name || '')
            //                     .toString().trim(),
            //                 label: `${(customer.customer_name || customer.name || '').toString().trim()}${customer.phone_number ? ' (' + customer.phone_number + ')' : ''}`
            //             }));
            //             this.$nextTick(() => this.initSelect2());
            //         })
            //         .catch(error => {
            //             console.error('Error loading customers:', error);
            //             Vue.$toast && Vue.$toast.error('Failed to load customers.', 'Error');
            //         });
            // },
            getCustomerList(selectCustomerId = null) {
                return axios.get('/api/customer/list', {
                        params: {
                            platform: 'api',
                            customer_type: 'in',
                        }
                    })
                    .then(response => {
                        const payload = response.data.data || response.data || {};
                        const rawCustomers = payload.customers || payload || [];
                        this.customersList = rawCustomers.map(customer => ({
                            ...customer,
                            phone_number: (customer.phone_number || '').toString().trim(),
                            customer_name: (customer.customer_name || customer.name || '')
                                .toString().trim(),
                            label: `${(customer.customer_name || customer.name || '').toString().trim()}${customer.phone_number ? ' (' + customer.phone_number + ')' : ''}`
                        }));
                        this.$nextTick(() => {
                            this.initSelect2();
                            // Auto-select the newly created customer if provided
                            if (selectCustomerId) {
                                this.customer_id = selectCustomerId;
                                $('#select2-placeholder-single').val(selectCustomerId).trigger(
                                    'change');
                            }
                        });
                    })
                    .catch(error => {
                        console.error('Error loading customers:', error);
                        Vue.$toast.error('Failed to load customers.', 'Error');
                    });
            },

            // initSelect2() {
            //     const $sel = $('#select2-placeholder-single');
            //     if ($sel.hasClass('select2-hidden-accessible')) {
            //         $sel.select2('destroy');
            //     }

            //     $sel.select2({
            //         placeholder: 'Search customer',
            //         allowClear: true,
            //         width: '100%',
            //         minimumInputLength: 0,
            //         language: {
            //             noResults: () => {
            //                 const searchTerm = $('.select2-container--open .select2-search__field')
            //                     .val()?.trim() || '';
            //                 const existingCustomer = this.findExistingCustomer(searchTerm);
            //                 if (existingCustomer) {
            //                     return `
            //                     <div class="text-center p-2">
            //                         <div class="alert alert-info mb-2">
            //                             <i class="fas fa-user-check"></i> Customer already exists:
            //                             <br><strong>${existingCustomer.customer_name}</strong>
            //                             <br>Phone: ${existingCustomer.phone_number}
            //                         </div>
            //                         <button type="button" id="selectExistingCustomer" class="btn btn-success btn-sm w-100" data-customer-id="${existingCustomer.id}">
            //                             <i class="fas fa-check"></i> Select This Customer
            //                         </button>
            //                     </div>`;
            //                 }
            //                 return `
            //                 <div class="text-center p-2">
            //                     <div class="mb-2 text-muted">
            //                         <i class="fas fa-search"></i> No customer found ${searchTerm ? `for "${searchTerm}"` : ''}
            //                     </div>
            //                     <button type="button" id="addCustomerBtn" class="btn btn-primary btn-sm w-100">
            //                         <i class="fas fa-plus"></i> Add New Customer
            //                     </button>
            //                 </div>`;
            //             },
            //             searching: () => '<i class="fas fa-spinner fa-spin"></i> Searching customers...'
            //         },
            //         escapeMarkup: markup => markup
            //     });

            //     $sel.on('change', () => {
            //         this.customer_id = $sel.val() || '';
            //     });

            //     $(document).off('click', '#selectExistingCustomer').on('click', '#selectExistingCustomer', (
            //         e) => {
            //         const customerId = $(e.currentTarget).data('customer-id');
            //         $sel.val(customerId).trigger('change');
            //         $sel.select2('close');
            //     });

            //     $(document).off('click', '#addCustomerBtn').on('click', '#addCustomerBtn', () => {
            //         this.openAddCustomerModal();
            //         $sel.select2('close');
            //     });

            //     $(document).off('keydown', '.select2-container--open .select2-search__field').on('keydown',
            //         '.select2-container--open .select2-search__field', (e) => {
            //             if (e.key === 'Enter') {
            //                 e.preventDefault();
            //                 this.openAddCustomerModal();
            //                 $sel.select2('close');
            //             }
            //         });
            // },
            initSelect2() {
                const $sel = $('#select2-placeholder-single');
                if ($sel.hasClass('select2-hidden-accessible')) {
                    $sel.select2('destroy');
                }

                $sel.select2({
                    placeholder: 'Search customer',
                    allowClear: true,
                    width: '100%',
                    minimumInputLength: 0,
                    data: this.customersList.map(customer => ({
                        id: customer.id,
                        text: customer.label
                    })),
                    language: {
                        noResults: () => {
                            const searchTerm = $('.select2-container--open .select2-search__field')
                                .val()?.trim() || '';
                            const existingCustomer = this.findExistingCustomer(searchTerm);
                            if (existingCustomer) {
                                return `
                                        <div class="text-center p-2">
                                            <div class="alert alert-info mb-2">
                                                <i class="fas fa-user-check"></i> Customer already exists:
                                                <br><strong>${existingCustomer.customer_name}</strong>
                                                <br>Phone: ${existingCustomer.phone_number}
                                            </div>
                                            <button type="button" id="selectExistingCustomer" class="btn btn-success btn-sm w-100" data-customer-id="${existingCustomer.id}">
                                                <i class="fas fa-check"></i> Select This Customer
                                            </button>
                                        </div>`;
                            }
                            return `
                                    <div class="text-center p-2">
                                        <div class="mb-2 text-muted">
                                            <i class="fas fa-search"></i> No customer found ${searchTerm ? `for "${searchTerm}"` : ''}
                                        </div>
                                        <button type="button" id="addCustomerBtn" class="btn btn-primary btn-sm w-100">
                                            <i class="fas fa-plus"></i> Add New Customer
                                        </button>
                                    </div>`;
                        },
                        searching: () => '<i class="fas fa-spinner fa-spin"></i> Searching customers...'
                    },
                    escapeMarkup: markup => markup
                });

                if (!this.customer_id) {
                    $sel.val(null).trigger('change');
                }

                $sel.on('change', () => {
                    this.customer_id = $sel.val() || '';
                });

                $(document).off('click', '#selectExistingCustomer').on('click', '#selectExistingCustomer', (
                    e) => {
                    const customerId = $(e.currentTarget).data('customer-id');
                    $sel.val(customerId).trigger('change');
                    $sel.select2('close');
                });

                $(document).off('click', '#addCustomerBtn').on('click', '#addCustomerBtn', () => {
                    this.openAddCustomerModal();
                    $sel.select2('close');
                });

                $(document).off('keydown', '.select2-container--open .select2-search__field').on('keydown',
                    '.select2-container--open .select2-search__field', (e) => {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            this.openAddCustomerModal();
                            $sel.select2('close');
                        }
                    });
            },

            // openAddCustomerModal() {
            //     const searchTerm = $('.select2-container--open .select2-search__field').val()?.trim() || '';
            //     const existingCustomer = this.findExistingCustomer(searchTerm);

            //     if (existingCustomer && confirm(
            //             `Customer "${existingCustomer.customer_name}" (${existingCustomer.phone_number}) already exists. Do you want to select this customer instead?`
            //         )) {
            //         this.customer_id = existingCustomer.id;
            //         this.$nextTick(() => {
            //             $('#select2-placeholder-single').val(existingCustomer.id).trigger('change');
            //         });
            //         return;
            //     }

            //     // this.resetCustomerForm();
            //     if (searchTerm) {
            //         const phoneRegex = /^\d+$/;
            //         if (phoneRegex.test(searchTerm)) {
            //             this.phone_number = searchTerm;
            //         } else {
            //             this.customer_name = searchTerm;
            //         }
            //     }

            //     this.$nextTick(() => {
            //         $('#addCustomer_popup').modal('show');
            //         $('#addCustomer_popup').on('shown.bs.modal', () => {
            //             this.$refs.customer_full_name.focus();
            //         });
            //     });
            // },
            openAddCustomerModal() {
                const searchTerm = $('.select2-container--open .select2-search__field').val()?.trim() || '';
                const existingCustomer = this.findExistingCustomer(searchTerm);

                if (existingCustomer && confirm(
                        `Customer "${existingCustomer.customer_name}" (${existingCustomer.phone_number}) already exists. Do you want to select this customer instead?`
                    )) {
                    this.customer_id = existingCustomer.id;
                    this.$nextTick(() => {
                        $('#select2-placeholder-single').val(existingCustomer.id).trigger('change');
                    });
                    return;
                }

                // Populate form with search term if applicable
                if (searchTerm) {
                    const phoneRegex = /^\d+$/;
                    if (phoneRegex.test(searchTerm)) {
                        this.phone_number = searchTerm;
                    } else {
                        this.customer_name = searchTerm;
                    }
                }

                this.$nextTick(() => {
                    $('#addCustomer_popup').modal('show');
                });
            },

            findExistingCustomer(searchTerm) {
                if (!searchTerm) return null;
                const lowered = searchTerm.toLowerCase();
                return this.customersList.find(c =>
                    (c.customer_name && c.customer_name.toLowerCase().includes(lowered)) ||
                    (c.phone_number && c.phone_number.toLowerCase().includes(lowered))
                ) || null;
            },

            getCommissionTypeList() {
                axios.get('/api/commission-type/list', {
                        params: {
                            platform: 'api'
                        }
                    })
                    .then(response => {
                        this.commissionTypeList = response.data.data || [];
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },

            getProductCategoryList() {
                axios.get('/api/category/list', {
                        params: {
                            platform: 'api'
                        }
                    })
                    .then(response => {
                        this.categoryList = response.data.data || [];
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },

            getProductListByCategory() {
                if (!this.selected_category) {
                    this.productList = [];
                    return;
                }
                const url = "/api/product/list";
                axios.get(url, {
                    params: {
                        platform: 'api',
                        category_id: this.selected_category,
                        customer_id: this.customer_id
                    }
                }).then(response => {
                    this.productList = (response.data.data && response.data.data.products) || [];
                }).catch(err => {
                    console.error('getProductListByCategory error', err);
                });
            },

            getSalesManList() {
                axios.get('/api/sales-man-list', {
                        params: {
                            platform: 'api'
                        }
                    })
                    .then(response => {
                        this.saleManList = response.data.data || [];
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },

            updateSpecialPrice() {
                const product = this.productList.find(p => p.id === this.selected_product);
                if (product) {
                    this.special_price = parseFloat(product.selling_price) || 0;
                    this.lastWarnedStockKey = '';
                    this.fetchSelectedProductStock();
                } else {
                    this.special_price = 0;
                    this.stockData = '';
                    this.sufficient_stock = false;
                    this.lastWarnedStockKey = '';
                }
            },

            onOrderDateChange() {
                if (this.selected_product) {
                    this.lastWarnedStockKey = '';
                    this.fetchSelectedProductStock();
                }
            },

            fetchSelectedProductStock() {
                const productId = this.selected_product;
                if (!productId) {
                    this.stockData = '';
                    this.sufficient_stock = false;
                    return Promise.resolve(null);
                }

                this.checkingStock = true;
                return axios.get('/api/check-product-stock', {
                    params: {
                        selected_product: productId,
                        order_date: this.order_date,
                        qty: 0,
                        free_qty: 0
                    }
                }).then(response => {
                    if (this.selected_product != productId) return null;
                    this.stockData = (response.data && response.data.data) || '';
                    this.checkEnteredStockWarning();
                    return this.stockData;
                }).catch(err => {
                    console.error('Check product stock error', err);
                    return null;
                }).finally(() => {
                    if (this.selected_product == productId) {
                        this.checkingStock = false;
                    }
                });
            },

            onQtyInput() {
                if (!this.selected_product) return;
                if (!this.stockData || this.stockData.product_id != this.selected_product) {
                    this.fetchSelectedProductStock();
                    return;
                }
                this.checkEnteredStockWarning();
            },

            checkEnteredStockWarning() {
                if (this.isStockExceeded) {
                    const warnKey = `${this.selected_product}:${this.selectedAvailableStock}`;
                    if (this.lastWarnedStockKey !== warnKey) {
                        this.lastWarnedStockKey = warnKey;
                        Vue.$toast && Vue.$toast.error(this.stockWarningMessage, 'Insufficient Stock');
                    }
                } else {
                    this.lastWarnedStockKey = '';
                }
            },

            addProductToCart() {

                if (!this.selected_product) {
                    Vue.$toast && Vue.$toast.error('Please select a product', 'Error');
                    return;
                }

                if (!this.qty || parseFloat(this.qty) < 1) {
                    Vue.$toast && Vue.$toast.error('Please enter at least 1 quantity', 'Error');
                    return;
                }

                if (this.isStockExceeded) {
                    Vue.$toast && Vue.$toast.error(this.stockWarningMessage, 'Insufficient Stock');
                    return;
                }

                const existingCartItem = this.cart.find(item => item.id == this.selected_product);
                const totalQty = (parseFloat(this.qty) || 0) + (existingCartItem ? (parseFloat(existingCartItem.qty) || 0) : 0);
                const totalFreeQty = (parseFloat(this.free_qty) || 0) + (existingCartItem ? (parseFloat(existingCartItem.free_qty) || 0) : 0);

                const url = "/api/check-product-stock";

                axios.get(url, {
                    params: {
                        selected_product: this.selected_product,
                        order_date: this.order_date,
                        qty: totalQty,
                        free_qty: totalFreeQty
                    }
                }).then(response => {

                    this.stockData = response.data.data;
                    this.sufficient_stock = this.stockData.sufficient_stock;

                    // Check stock availability
                    if (!this.sufficient_stock) {
                        Vue.$toast && Vue.$toast.error(
                            this.stockData.product_name +
                            ' available stock is only ' +
                            this.stockData.available_stock +
                            '. Requested quantity is ' +
                            this.stockData.required_qty,
                            'Insufficient Stock'
                        );
                        return;
                    }

                    const product = this.productList.find(
                        p => p.id === this.selected_product
                    );

                    if (!product) return;

                    const existingItem = this.cart.find(item => item.id === product.id);

                    if (existingItem) {
                        existingItem.qty = (parseInt(existingItem.qty) || 0) + parseInt(this.qty || 0);
                        existingItem.free_qty = (parseInt(existingItem.free_qty) || 0) + parseInt(this.free_qty || 0);
                    } else {
                        this.cart.push({
                            id: product.id,
                            product_name: product.product_name,
                            qty: parseInt(this.qty || 0),
                            free_qty: parseInt(this.free_qty || 0),
                            price: parseFloat(this.special_price) || 0,
                        });
                    }

                    this.selected_product = '';
                    this.stockData = '';
                    this.lastWarnedStockKey = '';
                    this.qty = 0;
                    this.free_qty = 0;
                    this.special_price = 0;

                }).catch(err => {
                    console.error('Check product stock error', err);
                });
            },

            removeFromCart(index) {
                this.cart.splice(index, 1);
            },

            addPaymentRow() {
                // recompute remaining
                const totalPaid = this.payment_rows.reduce((sum, row) => sum + (parseFloat(row.amount_taken) ||
                    0), 0);
                this.remainingAmount = Math.max(0, this.grandTotal - totalPaid);

                // disable previous last row
                if (this.payment_rows.length > 0) {
                    this.$set(this.payment_rows, this.payment_rows.length - 1, {
                        ...this.payment_rows[this.payment_rows.length - 1],
                        disabled: true
                    });
                }

                // add new row with remainingAmount
                this.$set(this.payment_rows, this.payment_rows.length, {
                    payment_id: null,
                    amount_taken: this.remainingAmount > 0 ? parseFloat(this.remainingAmount.toFixed(
                        2)) : 0.00,
                    payment_mode: '',
                    disabled: false
                });
            },

            removePaymentRow(index) {
                if (this.payment_rows.length <= 1) {
                    console.log('Cannot remove last payment row');
                    return;
                }

                this.payment_rows.splice(index, 1);

                // recalc and set last row appropriately
                const totalPaid = this.payment_rows.reduce((sum, row) => sum + (parseFloat(row.amount_taken) ||
                    0), 0);
                this.remainingAmount = Math.max(0, this.grandTotal - totalPaid);

                if (this.payment_rows.length === 1) {
                    this.$set(this.payment_rows[0], 'amount_taken', parseFloat(this.grandTotal.toFixed(2)));
                    this.$set(this.payment_rows[0], 'disabled', false);
                } else {
                    const lastIdx = this.payment_rows.length - 1;
                    let sumExceptLast = this.payment_rows.slice(0, lastIdx).reduce((s, r) => s + (parseFloat(r
                        .amount_taken) || 0), 0);
                    let newLastAmount = Math.max(0, this.grandTotal - sumExceptLast);
                    this.$set(this.payment_rows[lastIdx], 'amount_taken', parseFloat(newLastAmount.toFixed(2)));
                    this.$set(this.payment_rows[lastIdx], 'disabled', false);
                }
            },

            amountTakenChanged() {
                const totalPaid = this.payment_rows.reduce((sum, row) => sum + (parseFloat(row.amount_taken) ||
                    0), 0);
                this.remainingAmount = Math.max(0, this.grandTotal - totalPaid);
            },

            updatePaymentRows() {
                if (this.payment_rows.length === 1) {
                    this.$set(this.payment_rows[0], 'amount_taken', parseFloat(this.grandTotal.toFixed(2)));
                    this.$set(this.payment_rows[0], 'disabled', false);
                } else {
                    const lastRowIndex = this.payment_rows.length - 1;
                    const sumExceptLast = this.payment_rows.slice(0, lastRowIndex).reduce((sum, row) => sum + (
                        parseFloat(row.amount_taken) || 0), 0);
                    const newLastAmount = Math.max(0, this.grandTotal - sumExceptLast);
                    this.$set(this.payment_rows[lastRowIndex], 'amount_taken', parseFloat(newLastAmount.toFixed(
                        2)));
                    this.$set(this.payment_rows[lastRowIndex], 'disabled', false);
                }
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
            this.loadAccounts();
            this.getTaxList();
            // load customers and init select2 after they arrive
            this.getCustomerList();
            this.getCommissionTypeList();
            this.getProductCategoryList();
            this.getSalesManList();
            // Set default order date to current date
            this.order_date = this.getCurrentDate();
        },

        watch: {
            // cartTotal is a computed string (formatted). parseFloat to get numeric value.
            cartTotal(newTotal) {
                const n = parseFloat(newTotal) || 0;
                this.grandTotal = n;
                if (this.payment_rows.length > 0) {
                    this.$set(this.payment_rows[0], 'amount_taken', parseFloat(n.toFixed(2)));
                }
            },
            customer_id() {
                if (this.selected_category) {
                    this.getProductListByCategory(); // reload products with correct price
                }
            }
        }

    });
</script>
@endsection