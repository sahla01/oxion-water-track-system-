@extends('admin.layout.base')

@section('main-content')
@php
    $c = $customer;
    $words = preg_split('/\s+/', trim($c->customer_name ?? '?'));
    $initials = strtoupper(mb_substr($words[0] ?? '?', 0, 1) . mb_substr($words[1] ?? '', 0, 1));
    $phoneDigits = preg_replace('/\D+/', '', $c->phone_number ?? '');
    // Saudi numbers stored as 05XXXXXXXX -> 9665XXXXXXXX for WhatsApp
    $waNumber = str_starts_with($phoneDigits, '05') ? '966' . substr($phoneDigits, 1) : $phoneDigits;
    $fullAddress = trim(implode(', ', array_filter([$c->room_number, $c->apartment_number, $c->address])));
    $details = [
        ['ti-phone', 'Phone', $c->phone_number],
        ['ti-mail', 'Email', $c->email],
        ['ti-map-2', 'Address', $fullAddress],
        ['ti-building-community', 'City', $c->city],
        ['ti-world', 'Country', $c->country],
        ['ti-mailbox', 'Postal code', $c->postal_code],
        ['ti-home-2', 'National address no', $c->national_address_no],
        ['ti-receipt-tax', 'VAT reg. no', $c->vat_reg_no],
        ['ti-building', 'Commercial reg. no', $c->commercial_reg_no],
        ['ti-certificate', 'CR number', $c->CR_no],
        ['ti-wallet', 'Account no', $c->account_no],
        ['ti-user-check', 'Employee', optional($c->employee)->name],
        ['ti-calendar', 'Registered', $c->registration_date ? \Carbon\Carbon::parse($c->registration_date)->format('d M Y') : null],
        ['ti-notes', 'Remarks', $c->remarks],
    ];
    $filledDetails = array_values(array_filter($details, fn ($row) => filled($row[2])));
    $emptyDetails = array_values(array_filter($details, fn ($row) => ! filled($row[2])));
@endphp
<style>
    .swal2-container {
        z-index: 99999 !important;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .is-invalid {
        border-color: #dc3545 !important;
    }

    /* ================= Customer details (oxi-) ================= */
    .oxi,
    .oxi-modal {
        --oxi-brand: #c2185b;
        --oxi-brand-2: #ff4f8b;
        --oxi-water: #1f8de8;
        --oxi-ink: #14233a;
        --oxi-muted: #7a8aa0;
        --oxi-border: #e8eef5;
    }

    .oxi-anim {
        animation: oxiUp .5s cubic-bezier(.2, .8, .2, 1) both;
    }

    @keyframes oxiUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    /* hero */
    .oxi-hero {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
        padding: 20px 22px;
        color: #fff;
        background:
            radial-gradient(420px 200px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
            linear-gradient(120deg, #a3134c 0%, #c2185b 32%, #6a2fc9 72%, #1f8de8 100%);
        box-shadow: 0 24px 50px -30px rgba(194, 24, 91, .8);
        margin-bottom: 20px;
    }

    .oxi-hero::after {
        content: "";
        position: absolute;
        right: -60px;
        bottom: -90px;
        width: 260px;
        height: 260px;
        border-radius: 50%;
        border: 30px solid rgba(255, 255, 255, .07);
    }

    .oxi-hero-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
        position: relative;
        z-index: 1;
    }

    .oxi-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 34px;
        padding: 0 12px 0 8px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .25);
        transition: background .2s;
    }

    .oxi-back:hover {
        color: #fff;
        background: rgba(255, 255, 255, .26);
    }

    .oxi-hero-main {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .oxi-avatar {
        width: 68px;
        height: 68px;
        flex: 0 0 auto;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 800;
        color: var(--oxi-brand);
        background: #fff;
        box-shadow: 0 12px 24px -12px rgba(0, 0, 0, .45);
    }

    .oxi-id {
        flex: 1 1 260px;
        min-width: 0;
    }

    .oxi-id h2 {
        margin: 0;
        color: #fff;
        font-size: clamp(20px, 2.2vw, 26px);
        font-weight: 800;
        line-height: 1.2;
    }

    .oxi-id .ar {
        display: block;
        font-size: 15px;
        font-weight: 600;
        opacity: .85;
        margin-top: 2px;
    }

    .oxi-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
    }

    .oxi-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        background: rgba(255, 255, 255, .16);
        border: 1px solid rgba(255, 255, 255, .25);
    }

    .oxi-tag.on {
        background: rgba(34, 197, 94, .3);
        border-color: rgba(134, 239, 172, .6);
    }

    .oxi-tag.off {
        background: rgba(225, 29, 72, .35);
        border-color: rgba(253, 164, 175, .6);
    }

    .oxi-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .oxi-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 40px;
        padding: 0 16px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 700;
        border: 1px solid transparent;
        white-space: nowrap;
        transition: transform .15s, box-shadow .2s, background .2s;
    }

    .oxi-btn i {
        font-size: 17px;
    }

    .oxi-btn:hover {
        transform: translateY(-1px);
    }

    .oxi-btn-glass {
        color: #fff;
        background: rgba(255, 255, 255, .14);
        border-color: rgba(255, 255, 255, .28);
    }

    .oxi-btn-glass:hover {
        color: #fff;
        background: rgba(255, 255, 255, .26);
    }

    .oxi-btn-white {
        color: var(--oxi-brand);
        background: #fff;
    }

    .oxi-btn-white:hover {
        color: var(--oxi-brand);
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, .4);
    }

    /* cards */
    .oxi-card {
        background: #fff;
        border: 1px solid var(--oxi-border);
        border-radius: 20px;
        box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        margin-bottom: 20px;
    }

    .oxi-card-head {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 16px 18px 10px;
    }

    .oxi-card-head h5 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: var(--oxi-ink);
    }

    .oxi-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: var(--c);
        background: color-mix(in srgb, var(--c) 12%, white);
        flex: 0 0 auto;
    }

    /* balance */
    .oxi-balance {
        position: relative;
        overflow: hidden;
        padding: 18px;
        border-radius: 20px;
        color: #fff;
        background: linear-gradient(135deg, #14233a, #233f66);
        box-shadow: 0 20px 40px -26px rgba(20, 35, 58, .9);
        margin-bottom: 20px;
    }

    .oxi-balance.due {
        background: linear-gradient(135deg, #7a0f3a, #c2185b);
    }

    .oxi-balance::before {
        content: "";
        position: absolute;
        right: -40px;
        top: -40px;
        width: 160px;
        height: 160px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, .18), transparent 70%);
    }

    .oxi-balance-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        opacity: .85;
    }

    .oxi-balance-label i {
        font-size: 18px;
    }

    .oxi-balance-amount {
        margin: 8px 0 4px;
        font-size: clamp(26px, 3vw, 34px);
        font-weight: 800;
        letter-spacing: -.5px;
        color: #fff;
    }

    .oxi-balance-amount small {
        font-size: 14px;
        font-weight: 700;
        opacity: .75;
        margin-right: 4px;
    }

    .oxi-kpis {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .oxi-kpi {
        position: relative;
        overflow: hidden;
        padding: 14px 16px;
        border-radius: 16px;
        background: #fff;
        border: 1px solid var(--oxi-border);
        box-shadow: 0 12px 28px -22px rgba(20, 35, 58, .5);
    }

    .oxi-kpi span {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: var(--oxi-muted);
    }

    .oxi-kpi span i { color: var(--c); font-size: 16px; }

    .oxi-kpi b {
        display: block;
        margin-top: 4px;
        font-size: 20px;
        font-weight: 800;
        color: var(--oxi-ink);
        letter-spacing: -.3px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .oxi-kpi small {
        display: block;
        margin-top: 2px;
        font-size: 12px;
        color: var(--oxi-muted);
    }

    .oxi-latest {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin: 0 18px 12px;
        padding: 10px 12px;
        border-radius: 14px;
        background: linear-gradient(90deg, #f4f9ff, #fff7fb);
        border: 1px solid #e4eef8;
    }

    .oxi-latest b { color: var(--oxi-ink); font-size: 13.5px; }
    .oxi-latest small { display: block; color: var(--oxi-muted); font-size: 12px; }
    .oxi-latest .oxi-money { font-size: 14px; }

    .oxi-balance-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
        font-size: 12.5px;
        opacity: .9;
    }

    .oxi-pay-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 36px;
        padding: 0 16px;
        border-radius: 10px;
        border: 0;
        font-size: 13.5px;
        font-weight: 700;
        color: #0f9d63;
        background: #fff;
        transition: transform .15s;
    }

    .oxi-pay-btn:hover {
        transform: translateY(-1px);
    }

    /* detail list */
    .oxi-details {
        padding: 2px 18px 12px;
    }

    .oxi-detail {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 9px 0;
    }

    .oxi-detail+.oxi-detail {
        border-top: 1px dashed var(--oxi-border);
    }

    .oxi-detail i {
        width: 30px;
        height: 30px;
        flex: 0 0 auto;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #5a6d87;
        background: #f3f6fa;
    }

    .oxi-detail small {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--oxi-muted);
    }

    .oxi-detail span {
        display: block;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--oxi-ink);
        word-break: break-word;
    }

    .oxi-detail span.empty {
        color: #b5c2d2;
        font-weight: 500;
    }

    .oxi-more {
        width: 100%;
        border: 0;
        background: transparent;
        padding: 8px 0 0;
        font-size: 13px;
        font-weight: 600;
        color: var(--oxi-water);
    }

    /* tabs */
    .oxi-tabs {
        display: flex;
        gap: 6px;
        padding: 6px;
        margin: 0 18px;
        border-radius: 14px;
        background: #f3f6fa;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .oxi-tabs::-webkit-scrollbar {
        display: none;
    }

    .oxi-tabs button {
        flex: 1 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 14px;
        border: 0;
        border-radius: 10px;
        background: transparent;
        font-size: 13.5px;
        font-weight: 600;
        color: #5a6d87;
        white-space: nowrap;
        transition: all .2s;
    }

    .oxi-tabs button i {
        font-size: 17px;
    }

    .oxi-tabs button .n {
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #e3eaf3;
        color: #4a5d78;
    }

    .oxi-tabs button.active {
        color: var(--oxi-brand);
        background: #fff;
        box-shadow: 0 4px 12px -6px rgba(20, 35, 58, .3);
    }

    .oxi-tabs button.active .n {
        color: #fff;
        background: var(--oxi-brand);
    }

    /* tables */
    .oxi-table-wrap {
        padding: 8px 12px 4px;
        overflow-x: auto;
    }

    .oxi-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        min-width: 520px;
    }

    .oxi-table th {
        padding: 12px;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: var(--oxi-muted);
        border-bottom: 1px solid var(--oxi-border);
        white-space: nowrap;
    }

    .oxi-table td {
        padding: 12px;
        font-size: 13.5px;
        color: #34465f;
        border-bottom: 1px dashed var(--oxi-border);
        vertical-align: middle;
    }

    .oxi-table tbody tr {
        animation: oxiUp .35s ease both;
        transition: background .15s;
    }

    .oxi-table tbody tr:hover {
        background: #f9fbfe;
    }

    .oxi-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .oxi-num {
        color: #a0afc2;
        font-weight: 600;
    }

    .oxi-prod {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .oxi-prod i {
        width: 32px;
        height: 32px;
        flex: 0 0 auto;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: #fff;
        background: linear-gradient(135deg, #1f8de8, #5fd4ff);
    }

    .oxi-prod b {
        display: block;
        font-size: 13.5px;
        color: var(--oxi-ink);
    }

    .oxi-prod small {
        font-size: 11.5px;
        font-weight: 700;
        color: var(--oxi-water);
    }

    .oxi-money {
        font-weight: 700;
        color: var(--oxi-ink);
        white-space: nowrap;
    }

    .oxi-money.due {
        color: #e11d48;
    }

    .oxi-money.ok {
        color: #0f9d63;
    }

    .oxi-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    .oxi-pill.on {
        color: #0f9d63;
        background: #e5f7ef;
    }

    .oxi-pill.off {
        color: #e11d48;
        background: #ffe9ee;
    }

    .oxi-pill.paid {
        color: #0f9d63;
        background: #e5f7ef;
    }

    .oxi-pill.partial {
        color: #c2410c;
        background: #fff1e6;
    }

    .oxi-pill.unpaid {
        color: #e11d48;
        background: #ffe9ee;
    }

    .oxi-mode {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        color: #6a2fc9;
        background: #f3edff;
        white-space: nowrap;
    }

    .oxi-order-no {
        font-weight: 700;
        color: var(--oxi-water);
    }

    .oxi-empty {
        text-align: center;
        padding: 36px 10px;
        color: var(--oxi-muted);
    }

    .oxi-empty i {
        display: block;
        font-size: 40px;
        color: #c9d5e3;
        margin-bottom: 6px;
    }

    .oxi-skel {
        height: 14px;
        border-radius: 8px;
        background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
        background-size: 200% 100%;
        animation: oxiShimmer 1.2s linear infinite;
    }

    @keyframes oxiShimmer {
        to {
            background-position: -200% 0;
        }
    }

    .oxi-pager {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 6px;
        list-style: none;
        margin: 0;
        padding: 10px 18px 16px;
    }

    .oxi-pager a {
        min-width: 34px;
        height: 34px;
        padding: 0 8px;
        border-radius: 10px;
        border: 1px solid var(--oxi-border);
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        color: #4a5d78;
    }

    .oxi-pager li.active a {
        color: #fff;
        border-color: transparent;
        background: linear-gradient(135deg, var(--oxi-brand), var(--oxi-brand-2));
    }

    .oxi-pager li.disabled a {
        opacity: .45;
        pointer-events: none;
    }

    /* pay modal */
    .oxi-modal .modal-content {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
    }

    .oxi-modal-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        color: #fff;
        background: linear-gradient(120deg, #0b7a4d, #0f9d63 50%, #1f8de8);
    }

    .oxi-modal-head .ico {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: rgba(255, 255, 255, .18);
    }

    .oxi-modal-head h5 {
        margin: 0;
        color: #fff;
        font-size: 16.5px;
        font-weight: 800;
    }

    .oxi-modal-head p {
        margin: 0;
        font-size: 12.5px;
        opacity: .9;
    }

    .oxi-modal-head .x {
        margin-left: auto;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, .3);
        background: rgba(255, 255, 255, .14);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .oxi-modal .modal-body {
        padding: 18px;
    }

    .oxi-modal label {
        font-size: 12.5px;
        font-weight: 600;
        color: #3a4d68;
        margin-bottom: 6px;
        display: block;
    }

    .oxi-modal .form-control,
    .oxi-modal .form-select {
        height: 42px;
        border-radius: 12px;
        border: 1.5px solid #e3eaf3;
    }

    .oxi-modal .form-control:focus,
    .oxi-modal .form-select:focus {
        border-color: #0f9d63;
        box-shadow: 0 0 0 4px rgba(15, 157, 99, .12);
    }

    .oxi-amount-hint {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: var(--oxi-muted);
        margin-top: 6px;
    }

    .oxi-amount-hint a {
        font-weight: 700;
        color: #0f9d63;
    }

    .oxi-modal .modal-footer {
        padding: 12px 18px;
        border-top: 1px solid var(--oxi-border);
    }

    .oxi-modal .btn-pay {
        color: #fff;
        background: linear-gradient(135deg, #0b7a4d, #0f9d63);
        border: 0;
        border-radius: 12px;
        height: 40px;
        padding: 0 20px;
        font-weight: 700;
    }

    .oxi-modal .btn-cancel {
        border-radius: 12px;
        height: 40px;
        padding: 0 18px;
        font-weight: 600;
        background: #f3f6fa;
        border: 1px solid #e3eaf3;
        color: #4a5d78;
    }

    @media (max-width: 991.98px) {
        .oxi-kpis { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 575.98px) {
        .oxi-hero {
            padding: 16px;
            border-radius: 18px;
        }

        .oxi-avatar {
            width: 56px;
            height: 56px;
            font-size: 20px;
            border-radius: 16px;
        }

        .oxi-actions {
            width: 100%;
        }

        .oxi-actions .oxi-btn {
            flex: 1 1 calc(50% - 8px);
        }

        .oxi-kpis { grid-template-columns: 1fr 1fr; }
        .oxi-kpi b { font-size: 17px; }
        .oxi-latest { margin: 0 12px 12px; }

        .oxi-tabs {
            margin: 0 12px;
        }

        .oxi-tabs button {
            padding: 0 10px;
            font-size: 12.5px;
        }
    }
</style>

<div id="app" data-ox-title="Customer Details" data-ox-group="Customer Management">
    <div class="page-wrapper">
        <div class="content oxi">

            <!-- ============ Hero ============ -->
            <div class="oxi-hero oxi-anim">
                <div class="oxi-hero-top">
                    <a href="{{ route('customer.index') }}" class="oxi-back"><i class="ti ti-chevron-left"></i>All
                        customers</a>
                    <a href="{{ route('customer.transaction.pdf', $customer_id) }}" target="_blank"
                        class="oxi-btn oxi-btn-glass d-none d-sm-inline-flex" style="height:34px">
                        <i class="ti ti-file-type-pdf"></i>Statement PDF
                    </a>
                </div>
                <div class="oxi-hero-main">
                    <span class="oxi-avatar">{{ $initials }}</span>
                    <div class="oxi-id">
                        <h2>{{ $c->customer_name }}
                            @if ($c->customer_name_ar)
                                <span class="ar" dir="rtl">{{ $c->customer_name_ar }}</span>
                            @endif
                        </h2>
                        <div class="oxi-tags">
                            <span class="oxi-tag"><i class="ti ti-hash"></i>{{ $c->customer_code }}</span>
                            <span class="oxi-tag {{ $c->status == 1 ? 'on' : 'off' }}">
                                <i class="ti {{ $c->status == 1 ? 'ti-circle-check' : 'ti-circle-x' }}"></i>
                                {{ $c->status == 1 ? 'Active' : 'Inactive' }}
                            </span>
                            @if ($c->customer_type)
                                <span class="oxi-tag"><i class="ti ti-category"></i>{{ $c->customer_type }}</span>
                            @endif
                            <span class="oxi-tag"><i class="ti {{ $c->is_outside ? 'ti-world' : 'ti-building' }}"></i>
                                {{ $c->is_outside ? 'Outside customer' : 'Company customer' }}</span>
                        </div>
                    </div>
                    <div class="oxi-actions">
                        @if ($c->phone_number)
                            <a href="tel:{{ $c->phone_number }}" class="oxi-btn oxi-btn-white"><i
                                    class="ti ti-phone"></i>Call</a>
                            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
                                class="oxi-btn oxi-btn-glass"><i class="ti ti-brand-whatsapp"></i>WhatsApp</a>
                        @endif
                        @if ($c->latitude && $c->longitude)
                            <a href="https://www.google.com/maps?q={{ $c->latitude }},{{ $c->longitude }}"
                                target="_blank" rel="noopener" class="oxi-btn oxi-btn-glass"><i
                                    class="ti ti-map-pin"></i>Map</a>
                        @endif
                        <a href="{{ route('customer.transaction.pdf', $customer_id) }}" target="_blank"
                            class="oxi-btn oxi-btn-glass d-sm-none"><i class="ti ti-file-type-pdf"></i>PDF</a>
                    </div>
                </div>
            </div>

            <div class="oxi-kpis oxi-anim" style="animation-delay:40ms">
                <div class="oxi-kpi" style="--c:#1f8de8">
                    <span><i class="ti ti-receipt"></i>Delivered sales</span>
                    <b>SR @{{ money(summary.total_sales) }}</b>
                    <small>@{{ summary.total_orders || 0 }} orders</small>
                </div>
                <div class="oxi-kpi" style="--c:#0f9d63">
                    <span><i class="ti ti-cash"></i>Collected</span>
                    <b>SR @{{ money(summary.payments_received) }}</b>
                    <small>@{{ paymentsPagination.total || 0 }} payments</small>
                </div>
                <div class="oxi-kpi" style="--c:#c2185b">
                    <span><i class="ti ti-coin"></i>Still due on orders</span>
                    <b>SR @{{ money(summary.order_balance) }}</b>
                    <small>Credit balance SR @{{ money(credit_balance_amount) }}</small>
                </div>
                <div class="oxi-kpi" style="--c:#6a2fc9">
                    <span><i class="ti ti-tag"></i>Special prices</span>
                    <b>@{{ summary.special_prices || 0 }}</b>
                    <small>Assigned products</small>
                </div>
            </div>

            <div class="row">
                <!-- ============ Left column ============ -->
                <div class="col-xl-4">
                    <div class="oxi-balance oxi-anim" :class="{ due: Number(credit_balance_amount) > 0 }"
                        style="animation-delay:80ms">
                        <div class="oxi-balance-label"><i class="ti ti-coin"></i>Credit balance</div>
                        <div class="oxi-balance-amount"><small>SR</small>@{{ money(credit_balance_amount) }}</div>
                        <div class="oxi-balance-foot">
                            <span v-if="Number(credit_balance_amount) > 0"><i class="ti ti-alert-circle"></i> Amount
                                due from customer</span>
                            <span v-else><i class="ti ti-circle-check"></i> No outstanding balance</span>
                            <button type="button" class="oxi-pay-btn" v-if="credit_balance_amount > 0"
                                v-on:click="showPayModal()">
                                <i class="ti ti-cash"></i>Collect payment
                            </button>
                        </div>
                    </div>

                    <div class="oxi-card oxi-anim" style="animation-delay:140ms">
                        <div class="oxi-card-head">
                            <span class="oxi-ico" style="--c:#1f8de8"><i class="ti ti-address-book"></i></span>
                            <h5>Customer details</h5>
                        </div>
                        <div class="oxi-details">
                            @forelse ($filledDetails as [$icon, $label, $value])
                                <div class="oxi-detail">
                                    <i class="ti {{ $icon }}"></i>
                                    <div>
                                        <small>{{ $label }}</small>
                                        <span>{{ $value }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="oxi-empty" style="padding:16px 0"><i class="ti ti-address-book-off"></i>No contact details saved</div>
                            @endforelse
                            @if (count($emptyDetails))
                                <div v-show="showAllDetails">
                                    @foreach ($emptyDetails as [$icon, $label, $value])
                                        <div class="oxi-detail">
                                            <i class="ti {{ $icon }}"></i>
                                            <div>
                                                <small>{{ $label }}</small>
                                                <span class="empty">Not provided</span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="oxi-more" @click="showAllDetails = !showAllDetails">
                                    <i class="ti" :class="showAllDetails ? 'ti-chevron-up' : 'ti-chevron-down'"></i>
                                    <span v-if="showAllDetails">Hide empty fields</span>
                                    <span v-else>Show empty fields ({{ count($emptyDetails) }})</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- ============ Right column ============ -->
                <div class="col-xl-8">
                    <div class="oxi-card oxi-anim" style="animation-delay:120ms">
                        <div class="oxi-card-head">
                            <span class="oxi-ico" style="--c:#c2185b"><i class="ti ti-history"></i></span>
                            <h5>Activity &amp; history</h5>
                        </div>

                        <div class="oxi-latest" v-if="summary.last_order">
                            <div>
                                <small>Latest delivered order</small>
                                <b>@{{ summary.last_order.order_no }}</b>
                                <small>@{{ formatDate(summary.last_order.order_date) }}</small>
                            </div>
                            <div class="text-end">
                                <div class="oxi-money">SR @{{ money(summary.last_order.total_amount) }}</div>
                                <span class="oxi-pill" :class="orderPayState(summary.last_order)">@{{ orderPayLabel(summary.last_order) }}</span>
                            </div>
                        </div>

                        <div class="oxi-tabs" role="tablist">
                            <button type="button" :class="{ active: activeTab === 'prices' }"
                                @click="activeTab = 'prices'"><i class="ti ti-tag"></i>Special prices
                                <span class="n">@{{ specialPricePagination.total || 0 }}</span></button>
                            <button type="button" :class="{ active: activeTab === 'orders' }"
                                @click="activeTab = 'orders'"><i class="ti ti-receipt"></i>Orders
                                <span class="n">@{{ ordersPagination.total || 0 }}</span></button>
                            <button type="button" :class="{ active: activeTab === 'payments' }"
                                @click="activeTab = 'payments'"><i class="ti ti-cash"></i>Payments
                                <span class="n">@{{ paymentsPagination.total || 0 }}</span></button>
                        </div>

                        <!-- Special prices -->
                        <div v-show="activeTab === 'prices'">
                            <div class="oxi-table-wrap">
                                <table class="oxi-table">
                                    <thead>
                                        <tr>
                                            <th style="width:44px">#</th>
                                            <th>Product</th>
                                            <th>Special price</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="loading">
                                            <tr v-for="n in 4" :key="'s1' + n">
                                                <td colspan="4">
                                                    <div class="oxi-skel"></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else-if="!customerAssignedSpecialPriceList.length">
                                            <td colspan="4">
                                                <div class="oxi-empty"><i class="ti ti-tag-off"></i>No special
                                                    prices assigned</div>
                                            </td>
                                        </tr>
                                        <tr v-else v-for="(price, index) in customerAssignedSpecialPriceList"
                                            :key="'sp' + price.id" :style="{ animationDelay: (index * 30) + 'ms' }">
                                            <td class="oxi-num">
                                                @{{ index + 1 + ((specialPricePagination.current_page - 1) * specialPricePagination.per_page) }}
                                            </td>
                                            <td>
                                                <div class="oxi-prod">
                                                    <i class="ti ti-droplet"></i>
                                                    <div>
                                                        <b>@{{ price.product ? price.product.product_name : 'N/A' }}</b>
                                                        <small
                                                            v-if="price.product">@{{ price.product.product_code }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="oxi-money">SR @{{ money(price.special_price) }}</td>
                                            <td>
                                                <span class="oxi-pill" :class="price.status == 1 ? 'on' : 'off'">
                                                    @{{ price.status == 1 ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <ul class="oxi-pager" v-if="specialPricePagination.total > specialPricePagination.per_page">
                                <li :class="{ disabled: specialPricePagination.current_page <= 1 }">
                                    <a href="#"
                                        @click.prevent="changeSpecialPricePage(specialPricePagination.current_page - 1)"><i
                                            class="ti ti-chevron-left"></i></a>
                                </li>
                                <li v-for="page in specialPricePagesNumber" :key="'spp' + page"
                                    :class="{ active: page === specialPricePagination.current_page }">
                                    <a href="#" @click.prevent="changeSpecialPricePage(page)">@{{ page }}</a>
                                </li>
                                <li
                                    :class="{ disabled: specialPricePagination.current_page >= specialPricePagination.last_page }">
                                    <a href="#"
                                        @click.prevent="changeSpecialPricePage(specialPricePagination.current_page + 1)"><i
                                            class="ti ti-chevron-right"></i></a>
                                </li>
                            </ul>
                        </div>

                        <!-- Orders -->
                        <div v-show="activeTab === 'orders'">
                            <div class="oxi-table-wrap">
                                <table class="oxi-table">
                                    <thead>
                                        <tr>
                                            <th style="width:44px">#</th>
                                            <th>Order no</th>
                                            <th>Date</th>
                                            <th>Qty</th>
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="loading">
                                            <tr v-for="n in 4" :key="'s2' + n">
                                                <td colspan="8">
                                                    <div class="oxi-skel"></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else-if="!customerOrderList.length">
                                            <td colspan="8">
                                                <div class="oxi-empty"><i class="ti ti-receipt-off"></i>No orders yet
                                                </div>
                                            </td>
                                        </tr>
                                        <tr v-else v-for="(order, index) in customerOrderList" :key="'o' + order.id"
                                            :style="{ animationDelay: (index * 30) + 'ms' }">
                                            <td class="oxi-num">
                                                @{{ index + 1 + ((ordersPagination.current_page - 1) * ordersPagination.per_page) }}
                                            </td>
                                            <td class="oxi-order-no">@{{ order.order_no }}</td>
                                            <td style="white-space:nowrap">@{{ formatDate(order.order_date || order.created_at) }}</td>
                                            <td>@{{ order.total_quantity }}</td>
                                            <td class="oxi-money">SR @{{ money(order.total_amount) }}</td>
                                            <td class="oxi-money ok">SR @{{ money(order.paid_amount) }}</td>
                                            <td class="oxi-money" :class="{ due: Number(order.balance_amount) > 0 }">
                                                SR @{{ money(order.balance_amount) }}</td>
                                            <td>
                                                <span class="oxi-pill" :class="orderPayState(order)">
                                                    @{{ orderPayLabel(order) }}
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <ul class="oxi-pager" v-if="ordersPagination.total > ordersPagination.per_page">
                                <li :class="{ disabled: ordersPagination.current_page <= 1 }">
                                    <a href="#" @click.prevent="changeOrdersPage(ordersPagination.current_page - 1)"><i
                                            class="ti ti-chevron-left"></i></a>
                                </li>
                                <li v-for="page in ordersPagesNumber" :key="'op' + page"
                                    :class="{ active: page === ordersPagination.current_page }">
                                    <a href="#" @click.prevent="changeOrdersPage(page)">@{{ page }}</a>
                                </li>
                                <li :class="{ disabled: ordersPagination.current_page >= ordersPagination.last_page }">
                                    <a href="#" @click.prevent="changeOrdersPage(ordersPagination.current_page + 1)"><i
                                            class="ti ti-chevron-right"></i></a>
                                </li>
                            </ul>
                        </div>

                        <!-- Payments -->
                        <div v-show="activeTab === 'payments'">
                            <div class="oxi-table-wrap">
                                <table class="oxi-table">
                                    <thead>
                                        <tr>
                                            <th style="width:44px">#</th>
                                            <th>Amount</th>
                                            <th>Order</th>
                                            <th>Payment mode</th>
                                            <th>Collected by</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template v-if="loading">
                                            <tr v-for="n in 4" :key="'s3' + n">
                                                <td colspan="6">
                                                    <div class="oxi-skel"></div>
                                                </td>
                                            </tr>
                                        </template>
                                        <tr v-else-if="!customerPaymentList.length">
                                            <td colspan="6">
                                                <div class="oxi-empty"><i class="ti ti-cash-off"></i>No payments
                                                    recorded</div>
                                            </td>
                                        </tr>
                                        <tr v-else v-for="(payment, index) in customerPaymentList"
                                            :key="'p' + payment.id" :style="{ animationDelay: (index * 30) + 'ms' }">
                                            <td class="oxi-num">
                                                @{{ index + 1 + ((paymentsPagination.current_page - 1) * paymentsPagination.per_page) }}
                                            </td>
                                            <td class="oxi-money ok">SR @{{ formatCurrency(payment.paid_amount) }}</td>
                                            <td class="oxi-order-no">@{{ payment.order ? payment.order.order_no : '—' }}</td>
                                            <td><span class="oxi-mode"><i
                                                        class="ti ti-credit-card"></i>@{{ payment.payment_mode || '-' }}</span>
                                            </td>
                                            <td>@{{ payment.user ? payment.user.name : 'N/A' }}</td>
                                            <td style="white-space:nowrap">@{{ formatDate(payment.payment_date) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <ul class="oxi-pager" v-if="paymentsPagination.total > paymentsPagination.per_page">
                                <li :class="{ disabled: paymentsPagination.current_page <= 1 }">
                                    <a href="#"
                                        @click.prevent="changePaymentsPage(paymentsPagination.current_page - 1)"><i
                                            class="ti ti-chevron-left"></i></a>
                                </li>
                                <li v-for="page in paymentsPagesNumber" :key="'pp' + page"
                                    :class="{ active: page === paymentsPagination.current_page }">
                                    <a href="#" @click.prevent="changePaymentsPage(page)">@{{ page }}</a>
                                </li>
                                <li :class="{ disabled: paymentsPagination.current_page >= paymentsPagination.last_page }">
                                    <a href="#"
                                        @click.prevent="changePaymentsPage(paymentsPagination.current_page + 1)"><i
                                            class="ti ti-chevron-right"></i></a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Payment Modal -->
        <div class="modal fade oxi-modal" id="add_payment" role="dialog" aria-labelledby="addPaymentModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxi-modal-head">
                        <span class="ico"><i class="ti ti-cash"></i></span>
                        <div>
                            <h5 id="addPaymentModalLabel">@{{ modelHeading }}</h5>
                            <p>Outstanding: SR @{{ money(credit_balance_amount) }}</p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-gap-3">
                            <div class="col-12">
                                <label>Amount <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" v-model.number="credit_amount"
                                    placeholder="Enter amount" :class="{ 'is-invalid': formErrors.credit_amount }"
                                    step="0.01" min="0">
                                <div class="oxi-amount-hint">
                                    <span>Max SR @{{ money(credit_balance_amount) }}</span>
                                    <a href="javascript:void(0);" @click="credit_amount = Number(credit_balance_amount)">Pay
                                        full amount</a>
                                </div>
                                <div class="invalid-feedback d-block" v-if="formErrors.credit_amount">
                                    @{{ formErrors.credit_amount }}</div>
                            </div>
                            <div class="col-md-6">
                                <label>Payment mode <span class="text-danger">*</span></label>
                                <select class="form-select" v-model="credit_payment_mode"
                                    :class="{ 'is-invalid': formErrors.credit_payment_mode }">
                                    <option value="" disabled>Select mode</option>
                                    <option value="{{ config('constants.CASH') }}">Cash</option>
                                    <option value="{{ config('constants.BANK_TRANSFER_ALRAJHI') }}">Transfer Alrajhi
                                    </option>
                                    <option value="{{ config('constants.BANK_TRANSFER_SAB') }}">Transfer SAB</option>
                                    <option value="{{ config('constants.POS_ALRAJHIS') }}">POS Alrajhi</option>
                                    <option value="{{ config('constants.POS_SAB') }}">POS SAB</option>
                                </select>
                                <div class="invalid-feedback d-block" v-if="formErrors.credit_payment_mode">
                                    @{{ formErrors.credit_payment_mode }}</div>
                            </div>
                            <div class="col-md-6">
                                <label>Payment date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" v-model="payment_date" required
                                    :class="{ 'is-invalid': formErrors.payment_date }">
                                <div class="invalid-feedback d-block" v-if="formErrors.payment_date">
                                    @{{ formErrors.payment_date }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-pay" @click="validatePaymentBeforeSubmit"
                            :disabled="submit_button_flag">
                            <span v-if="submit_button_flag" class="spinner-border spinner-border-sm me-2"
                                role="status" aria-hidden="true"></span>
                            <i v-else class="ti ti-check me-1"></i>@{{ modelBtn }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    Vue.use(window["vue-js-modal"].default);
    var app = new Vue({
        el: '#app',
        data: {
            loading: false,
            activeTab: 'prices',
            showAllDetails: false,
            summary: {
                total_orders: 0,
                total_sales: 0,
                total_paid_on_orders: 0,
                order_balance: 0,
                payments_received: 0,
                special_prices: 0,
                credit_balance: 0,
                last_order: null
            },
            base_url: "{{ url('/') }}",
            customerDetailsList: [],
            customerAssignedSpecialPriceList: [],
            customerOrderList: [],
            customerPaymentList: [],
            productList: [],
            assignedSpecialPriceList: [],

            redeemCreditList: [],
            selected_product: '',
            amount: '',
            payment_method: '',
            filter_start_date: '',
            filter_end_date: '',

            modelBtn: 'Pay',
            modelHeading: 'Add Payment',
            formSubmitted: false,
            submit_button_flag: false,
            credit_payment_mode: '',
            credit_amount: '',
            credit_balance_amount: '',
            payment_date: '',

            search: '',
            page_length: 10,
            specialPricePagination: {
                total: 0,
                per_page: 10,
                from: 1,
                to: 0,
                current_page: 1,
                last_page: 0
            },
            ordersPagination: {
                total: 0,
                per_page: 10,
                from: 1,
                to: 0,
                current_page: 1,
                last_page: 0
            },
            paymentsPagination: {
                total: 0,
                per_page: 10,
                from: 1,
                to: 0,
                current_page: 1,
                last_page: 0
            },
            offset: 4,
            formErrors: {},
            customer_id: @json($customer_id ?? null),
            logged_user_id: null,
            token: null
        },
        mounted() {
            this.getLoggedUserInfo();
            if (this.customer_id) {
                this.getCustomerDetailsList();
            } else {
                Vue.$toast.error('Customer ID is missing', 'Error');
                this.customerOrderList = [];
                this.customerAssignedSpecialPriceList = [];
            }
            $('#add_payment').on('hidden.bs.modal', () => {
                this.resetPaymentForm();
            });
        },
        computed: {
            specialPricePagesNumber() {
                if (!this.specialPricePagination.total) {
                    return [];
                }

                let from = this.specialPricePagination.current_page - this.offset;
                if (from < 1) {
                    from = 1;
                }
                let to = from + (this.offset * 2);
                if (to > this.specialPricePagination.last_page) {
                    to = this.specialPricePagination.last_page;
                }
                let pagesArray = [];
                for (let page = from; page <= to; page++) {
                    pagesArray.push(page);
                }
                return pagesArray;
            },
            ordersPagesNumber() {
                if (!this.ordersPagination.total) {
                    return [];
                }
                let from = this.ordersPagination.current_page - this.offset;
                if (from < 1) {
                    from = 1;
                }
                let to = from + (this.offset * 2);
                if (to > this.ordersPagination.last_page) {
                    to = this.ordersPagination.last_page;
                }
                let pagesArray = [];
                for (let page = from; page <= to; page++) {
                    pagesArray.push(page);
                }
                return pagesArray;
            },
            paymentsPagesNumber() {
                if (!this.paymentsPagination.total) {
                    return [];
                }
                let from = this.paymentsPagination.current_page - this.offset;
                if (from < 1) {
                    from = 1;
                }
                let to = from + (this.offset * 2);
                if (to > this.paymentsPagination.last_page) {
                    to = this.paymentsPagination.last_page;
                }
                let pagesArray = [];
                for (let page = from; page <= to; page++) {
                    pagesArray.push(page);
                }
                return pagesArray;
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
                        `Please enter a valid amount less than ${this.credit_balance_amount}`;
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
                    this.creditPayment();
                } else {
                    this.submit_button_flag = false;
                }
            },
            creditPayment() {
                const formData = new FormData();
                formData.append('customer_id', this.customer_id);
                formData.append('user_id', this.logged_user_id);
                formData.append('amount', this.credit_amount);
                formData.append('payment_mode', this.credit_payment_mode);
                formData.append('date', this.payment_date);

                this.submit_button_flag = true;

                axios.post('/api/redeem-credit', formData, {
                        headers: {
                            'Authorization': `Bearer ${this.token}`
                        }
                    })
                    .then(response => {
                        this.showAPIResponse(response);
                        this.getCustomerDetailsList();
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
            showAPIResponse(response) {
                if (response.data.code === 0) {
                    Vue.$toast.success(response.data.message, 'Success');
                    this.submit_button_flag = false;
                    this.formSubmitted = true;
                    this.formErrors = {};
                    this.resetPaymentForm();
                    $('#add_payment').modal('hide');
                } else {
                    Vue.$toast.error(response.data.message, 'Error');
                    this.submit_button_flag = false;
                }
            },

            getCustomerDetailsList() {
                this.loading = true;
                axios.get('/api/customer-details/list', {
                    params: {
                        customer_id: this.customer_id,
                        orders_page: this.ordersPagination.current_page,
                        special_price_page: this.specialPricePagination.current_page,
                        payments_page: this.paymentsPagination.current_page,
                        per_page: this.page_length
                    },
                    headers: {
                        'Authorization': `Bearer ${this.token}`
                    }
                }).then(response => {
                    this.credit_amount = response.data.data.customer.balance_amount;
                    this.credit_balance_amount = response.data.data.customer.balance_amount;
                    this.customerDetailsList = response.data.data.customer;
                    this.summary = Object.assign(this.summary, response.data.data.summary || {});
                    this.customerAssignedSpecialPriceList = response.data.data.assigned_special_price || [];
                    this.customerOrderList = response.data.data.customer_orders || [];
                    this.customerPaymentList = response.data.data.customer_payments || [];
                    this.specialPricePagination = response.data.data.special_price_pagination || {
                        total: 0,
                        per_page: this.page_length,
                        current_page: 1,
                        last_page: 0,
                        from: 1,
                        to: 0
                    };
                    this.ordersPagination = response.data.data.orders_pagination || {
                        total: 0,
                        per_page: this.page_length,
                        current_page: 1,
                        last_page: 0,
                        from: 1,
                        to: 0
                    };
                    this.paymentsPagination = response.data.data.payments_pagination || {
                        total: 0,
                        per_page: this.page_length,
                        current_page: 1,
                        last_page: 0,
                        from: 1,
                        to: 0
                    };
                    this.loading = false;
                }).catch(error => {
                    Vue.$toast.error('Failed to load customer details', 'Error');
                    this.customerOrderList = [];
                    this.customerAssignedSpecialPriceList = [];
                    this.customerPaymentList = [];
                    this.specialPricePagination.total = 0;
                    this.ordersPagination.total = 0;
                    this.paymentsPagination.total = 0;
                    this.loading = false;
                });
            },
            changeSpecialPricePage(page) {
                if (page >= 1 && page <= this.specialPricePagination.last_page) {
                    this.specialPricePagination.current_page = page;
                    this.getCustomerDetailsList();
                }
            },
            changeOrdersPage(page) {
                if (page >= 1 && page <= this.ordersPagination.last_page) {
                    this.ordersPagination.current_page = page;
                    this.getCustomerDetailsList();
                }
            },
            changePaymentsPage(page) {
                if (page >= 1 && page <= this.paymentsPagination.last_page) {
                    this.paymentsPagination.current_page = page;
                    this.getCustomerDetailsList();
                }
            },
            getProductList() {
                axios.get('/api/product/list', {
                        params: {
                            platform: 'api'
                        },
                        headers: {
                            'Authorization': `Bearer ${this.token}`
                        }
                    })
                    .then(response => {
                        this.productList = response.data.data.products || [];
                    })
                    .catch(error => {
                        console.error('Error fetching product list:', error);
                        Vue.$toast.error('Failed to load product list', 'Error');
                    });
            },
            getCurrentDate() {
                const today = new Date();
                const year = today.getFullYear();
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const day = String(today.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            },
            showPayModal() {
                this.resetPaymentForm();
                this.modelHeading = 'Add Payment';
                this.modelBtn = 'Pay';
                this.credit_amount = this.credit_balance_amount;
                this.payment_date = this.getCurrentDate();
                $('#add_payment').modal('show');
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
            resetForm() {
                this.product_id = '';
                this.amount = '';
                this.payment_method = '';
                this.description = '';
                this.formSubmitted = false;
                this.formErrors = {};
            },
            resetPaymentForm() {
                // this.credit_amount = '';
                this.credit_payment_mode = '';
                this.payment_date = this.getCurrentDate();
                this.formErrors = {};
                this.submit_button_flag = false;
                this.formSubmitted = false;
            },
            money(value) {
                const n = parseFloat(value) || 0;
                return n.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            },
            orderPayState(order) {
                const balance = parseFloat(order.balance_amount) || 0;
                const paid = parseFloat(order.paid_amount) || 0;
                if (balance <= 0) return 'paid';
                return paid > 0 ? 'partial' : 'unpaid';
            },
            orderPayLabel(order) {
                return {
                    paid: 'Paid',
                    partial: 'Partly paid',
                    unpaid: 'Unpaid'
                } [this.orderPayState(order)];
            },
            formatCurrency(value) {
                if (!value) return '0.00';
                return parseFloat(value).toFixed(2);
            },
            formatDate(dateString) {
                if (!dateString) return 'N/A';
                const date = new Date(dateString);
                // return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
                return date.toLocaleDateString();
            }
        }
    });
</script>
@endsection