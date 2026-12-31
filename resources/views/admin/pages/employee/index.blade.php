@extends('admin.layout.base')

@section('main-content')
<style>
    .swal2-container {
        z-index: 99999 !important;
    }

    .oxe {
        --oxe-brand: #c2185b;
        --oxe-brand-2: #ff4f8b;
        --oxe-water: #1f8de8;
        --oxe-ink: #14233a;
        --oxe-muted: #7a8aa0;
        --oxe-border: #e8eef5;
    }

    .oxe-anim {
        animation: oxeUp .45s cubic-bezier(.2, .8, .2, 1) both;
    }

    @keyframes oxeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .oxe .page-header .oxe-sub {
        margin: 2px 0 0 52px;
        font-size: 13px;
        color: var(--oxe-muted);
    }

    .oxe-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
    }

    .oxe-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 38px;
        padding: 0 14px;
        border-radius: 11px;
        border: 1px solid transparent;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: transform .15s, box-shadow .2s, background .2s, color .2s;
    }

    .oxe-btn i {
        font-size: 16px;
    }

    .oxe-btn:hover {
        transform: translateY(-1px);
    }

    .oxe-btn-primary {
        color: #fff;
        background: linear-gradient(135deg, var(--oxe-brand), var(--oxe-brand-2));
        box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
    }

    .oxe-btn-primary:hover {
        color: #fff;
    }

    .oxe-btn-light {
        color: #34465f;
        background: #fff;
        border-color: var(--oxe-border);
    }

    .oxe-btn-light:hover {
        color: var(--oxe-brand);
        border-color: rgba(194, 24, 91, .3);
    }

    .oxe-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }

    .oxe-stat {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 16px;
        background: #fff;
        border: 1px solid var(--oxe-border);
        box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
    }

    .oxe-stat::after {
        content: "";
        position: absolute;
        right: -36px;
        top: -42px;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
    }

    .oxe-stat-ico {
        width: 40px;
        height: 40px;
        flex: 0 0 auto;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        color: #fff;
        background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 60%, white));
        box-shadow: 0 8px 16px -10px var(--c);
    }

    .oxe-stat div>span {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--oxe-muted);
    }

    .oxe-stat div>b {
        display: block;
        font-size: 18px;
        font-weight: 800;
        color: var(--oxe-ink);
        line-height: 1.2;
    }

    .oxe-panel {
        background: #fff;
        border: 1px solid var(--oxe-border);
        border-radius: 18px;
        box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        margin-bottom: 20px;
    }

    .oxe-toolbar {
        padding: 12px 14px;
        border-bottom: 1px solid var(--oxe-border);
    }

    .oxe-toolbar-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .oxe-search {
        position: relative;
        flex: 1 1 240px;
        min-width: 180px;
    }

    .oxe-search i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 17px;
        color: #8aa0ba;
        pointer-events: none;
    }

    .oxe-search input {
        width: 100%;
        height: 38px;
        padding: 0 12px 0 38px;
        border-radius: 12px;
        border: 1.5px solid var(--oxe-border);
        background: #f8fafd;
        font-size: 13.5px;
        color: var(--oxe-ink);
        outline: none;
    }

    .oxe-search input:focus {
        background: #fff;
        border-color: var(--oxe-brand);
        box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
    }

    .oxe-seg {
        display: inline-flex;
        padding: 3px;
        border-radius: 12px;
        background: #f3f6fa;
        border: 1px solid var(--oxe-border);
    }

    .oxe-seg button {
        height: 32px;
        padding: 0 11px;
        border: 0;
        border-radius: 9px;
        background: transparent;
        font-size: 12.5px;
        font-weight: 700;
        color: #5a6d87;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }

    .oxe-seg button.active {
        color: var(--oxe-brand);
        background: #fff;
        box-shadow: 0 3px 10px -6px rgba(20, 35, 58, .35);
    }

    .oxe-seg button.active.good {
        color: #0f9d63;
    }

    .oxe-seg button.active.bad {
        color: #e11d48;
    }

    .oxe-table-wrap {
        padding: 0 8px;
        overflow-x: auto;
    }

    .oxe-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin: 0;
    }

    .oxe-table thead th {
        padding: 10px 10px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: var(--oxe-muted);
        border-bottom: 1px solid var(--oxe-border);
        white-space: nowrap;
        background: #fff;
    }

    .oxe-table tbody td {
        padding: 8px 10px;
        font-size: 13px;
        color: #34465f;
        border-bottom: 1px dashed var(--oxe-border);
        vertical-align: middle;
    }

    .oxe-table tbody tr {
        transition: background .15s;
    }

    .oxe-table tbody tr:hover {
        background: #f9fbfe;
    }

    .oxe-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .oxe-num {
        color: #a0afc2;
        font-weight: 700;
        font-size: 12px;
    }

    .oxe-person {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 180px;
    }

    .oxe-avatar {
        width: 36px;
        height: 36px;
        flex: 0 0 auto;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, var(--c, #c2185b), color-mix(in srgb, var(--c, #c2185b) 55%, white));
        background-size: cover;
        background-position: center;
    }

    .oxe-avatar.lg {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        font-size: 16px;
    }

    .oxe-name {
        font-weight: 700;
        color: var(--oxe-ink);
        line-height: 1.25;
    }

    .oxe-ar {
        font-size: 12px;
        color: #6a7d96;
        direction: rtl;
    }

    .oxe-code {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        margin-top: 2px;
        padding: 1px 7px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        color: var(--oxe-water);
        background: #eaf4fe;
    }

    .oxe-line {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: #34465f;
        white-space: nowrap;
    }

    .oxe-line i {
        font-size: 14px;
        color: #8aa0ba;
    }

    .oxe-line a {
        color: inherit;
    }

    .oxe-line a:hover {
        color: var(--oxe-brand);
    }

    .oxe-role {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
        background: #f3f6fa;
        color: #4a5d78;
    }

    .oxe-role.salesman {
        color: #1f8de8;
        background: #eaf4fe;
    }

    .oxe-role.sales_executive {
        color: #6a2fc9;
        background: #f3eefe;
    }

    .oxe-role.outside_salesman {
        color: #c2185b;
        background: #fff0f5;
    }

    .oxe-money b {
        display: block;
        font-weight: 800;
        color: var(--oxe-ink);
        font-size: 13px;
    }

    .oxe-money small,
    .oxe-bank small {
        display: block;
        color: var(--oxe-muted);
        font-size: 11.5px;
    }

    .oxe-bank b {
        font-weight: 700;
        color: #34465f;
        font-size: 12.5px;
    }

    .oxe-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
    }

    .oxe-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .oxe-status.on {
        color: #0f9d63;
        background: #e5f7ef;
    }

    .oxe-status.off {
        color: #e11d48;
        background: #ffe9ee;
    }

    .oxe-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: 1px solid var(--oxe-border);
        background: #fff;
        color: #4a5d78;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .oxe-icon-btn:hover {
        color: #fff;
        background: var(--oxe-water);
        border-color: var(--oxe-water);
    }

    .oxe-cards {
        display: none;
        padding: 10px;
        gap: 10px;
    }

    .oxe-card {
        padding: 12px;
        border-radius: 14px;
        border: 1px solid var(--oxe-border);
    }

    .oxe-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
    }

    .oxe-card-meta {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin: 10px 0;
        padding: 8px 10px;
        border-radius: 10px;
        background: #f8fafd;
        font-size: 12.5px;
    }

    .oxe-card-meta small {
        display: block;
        font-size: 10.5px;
        font-weight: 700;
        color: var(--oxe-muted);
        text-transform: uppercase;
        letter-spacing: .4px;
    }

    .oxe-skel {
        height: 12px;
        border-radius: 7px;
        background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
        background-size: 200% 100%;
        animation: oxeShimmer 1.2s linear infinite;
    }

    @keyframes oxeShimmer {
        to {
            background-position: -200% 0;
        }
    }

    .oxe-empty {
        text-align: center;
        padding: 40px 16px;
        color: var(--oxe-muted);
    }

    .oxe-empty-ico {
        width: 64px;
        height: 64px;
        margin: 0 auto 10px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        color: var(--oxe-brand);
        background: #fff0f5;
    }

    .oxe-empty h6 {
        font-size: 15px;
        font-weight: 700;
        color: var(--oxe-ink);
        margin-bottom: 2px;
    }

    .oxe-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 10px 14px 12px;
        border-top: 1px solid var(--oxe-border);
    }

    .oxe-foot-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12.5px;
        color: var(--oxe-muted);
        flex-wrap: wrap;
    }

    .oxe-foot-info b {
        color: var(--oxe-ink);
    }

    .oxe-foot-info select {
        height: 32px;
        border-radius: 9px;
        border: 1px solid var(--oxe-border);
        padding: 0 8px;
        font-size: 12.5px;
        color: #34465f;
        background: #fff;
    }

    .oxe-pager {
        display: flex;
        align-items: center;
        gap: 5px;
        margin: 0;
        padding: 0;
        list-style: none;
        flex-wrap: wrap;
    }

    .oxe-pager a {
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        border-radius: 9px;
        border: 1px solid var(--oxe-border);
        background: #fff;
        color: #4a5d78;
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .oxe-pager a:hover {
        color: var(--oxe-brand);
        border-color: rgba(194, 24, 91, .35);
    }

    .oxe-pager li.active a {
        color: #fff;
        border-color: transparent;
        background: linear-gradient(135deg, var(--oxe-brand), var(--oxe-brand-2));
    }

    @media (max-width: 1199.98px) {
        .oxe-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 767.98px) {
        .oxe-table-wrap {
            display: none;
        }

        .oxe-cards {
            display: grid;
        }

        .oxe .page-header .oxe-sub {
            margin-left: 0;
        }

        .oxe-actions {
            margin-top: 10px;
        }

        .oxe-actions .oxe-btn {
            width: 100%;
        }

        .oxe-foot {
            justify-content: center;
        }
    }

    /* modal */
    .oxm .modal-dialog {
        max-width: 920px;
    }

    .oxm .modal-content {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
    }

    .oxm form {
        display: flex;
        flex-direction: column;
        min-height: 0;
    }

    .oxm-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #fff;
        background:
            radial-gradient(320px 140px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
            linear-gradient(120deg, #a3134c 0%, #c2185b 35%, #6a2fc9 75%, #1f8de8 100%);
    }

    .oxm-head-ico {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        background: rgba(255, 255, 255, .18);
        border: 1px solid rgba(255, 255, 255, .3);
    }

    .oxm-head h5 {
        margin: 0;
        color: #fff;
        font-size: 16.5px;
        font-weight: 800;
    }

    .oxm-head p {
        margin: 0;
        font-size: 12px;
        opacity: .85;
    }

    .oxm-close {
        margin-left: auto;
        width: 32px;
        height: 32px;
        border-radius: 10px;
        border: 1px solid rgba(255, 255, 255, .3);
        background: rgba(255, 255, 255, .14);
        color: #fff;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .oxm-close:hover {
        background: rgba(255, 255, 255, .28);
    }

    .oxm-nav {
        display: flex;
        gap: 6px;
        padding: 8px 16px;
        overflow-x: auto;
        background: #f8fafd;
        border-bottom: 1px solid #e8eef5;
    }

    .oxm-nav button {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        height: 28px;
        padding: 0 11px;
        border-radius: 999px;
        border: 1px solid #e3eaf3;
        background: #fff;
        font-size: 12.5px;
        font-weight: 600;
        color: #4a5d78;
        white-space: nowrap;
    }

    .oxm-nav button:hover {
        color: #c2185b;
        border-color: rgba(194, 24, 91, .35);
        background: #fff4f8;
    }

    .oxm-body {
        padding: 12px 16px 4px;
        background: #f3f6fb;
        max-height: calc(100vh - 210px);
        overflow-y: auto;
    }

    .oxm-sec {
        background: #fff;
        border: 1px solid #e8eef5;
        border-radius: 14px;
        padding: 12px 14px 4px;
        margin-bottom: 10px;
        scroll-margin-top: 8px;
    }

    .oxm-sec-head {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .oxm-sec-head .ico {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        color: var(--c);
        background: color-mix(in srgb, var(--c) 12%, white);
    }

    .oxm-sec-head h6 {
        margin: 0;
        font-size: 13.5px;
        font-weight: 700;
        color: #14233a;
    }

    .oxm-sec-head small {
        margin-left: 6px;
        font-size: 11.5px;
        color: #7a8aa0;
        font-weight: 500;
    }

    .oxm-field label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #3a4d68;
        margin-bottom: 5px;
    }

    .oxm-field label .req {
        color: #e11d48;
    }

    .oxm-field {
        margin-bottom: 12px;
    }

    .oxm-input {
        position: relative;
    }

    .oxm-input>i.lead {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
        color: #94a6bd;
        pointer-events: none;
        z-index: 1;
    }

    .oxm .oxm-input .form-control,
    .oxm .oxm-input .form-select {
        min-height: 40px;
        border-radius: 11px;
        border: 1.5px solid #e3eaf3;
        background: #fbfdff;
        padding-left: 36px;
        font-size: 13.5px;
        color: #14233a;
    }

    .oxm .oxm-input.plain .form-control {
        padding-left: 12px;
    }

    .oxm .oxm-input .form-control:focus,
    .oxm .oxm-input .form-select:focus {
        background: #fff;
        border-color: #c2185b;
        box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
    }

    .oxm-eye {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        width: 30px;
        height: 30px;
        border: 0;
        border-radius: 8px;
        background: transparent;
        color: #6b7f99;
    }

    .oxm-err {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        color: #e11d48;
    }

    .oxe-upload {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .oxe-upload small {
        display: block;
        margin-top: 4px;
        color: #7a8aa0;
        font-size: 11.5px;
    }

    .oxe-roles {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
    }

    .oxe-roles label {
        margin: 0;
        min-height: 64px;
        padding: 8px 10px;
        border-radius: 12px;
        border: 1.5px solid #e3eaf3;
        background: #fbfdff;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 2px;
    }

    .oxe-roles label b {
        font-size: 13px;
        color: #14233a;
    }

    .oxe-roles label span {
        font-size: 11px;
        color: #7a8aa0;
        font-weight: 500;
    }

    .oxe-roles input {
        display: none;
    }

    .oxe-roles label.active {
        border-color: #c2185b;
        background: #fff4f8;
        box-shadow: 0 0 0 3px rgba(194, 24, 91, .08);
    }

    .oxe-roles label.active b {
        color: #c2185b;
    }

    .oxm-status {
        display: flex;
        padding: 3px;
        border-radius: 12px;
        background: #f3f6fa;
        border: 1px solid #e3eaf3;
    }

    .oxm-status input {
        display: none;
    }

    .oxm-status label {
        flex: 1;
        margin: 0;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 700;
        color: #6b7f99;
        cursor: pointer;
    }

    .oxm-status input:checked+label.on {
        color: #0f9d63;
        background: #fff;
    }

    .oxm-status input:checked+label.off {
        color: #e11d48;
        background: #fff;
    }

    .oxm-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 12px 16px;
        background: #fff;
        border-top: 1px solid #e8eef5;
    }

    .oxm-foot-note {
        font-size: 12px;
        color: #7a8aa0;
    }

    .oxm-foot-btns {
        display: flex;
        gap: 8px;
    }

    .oxm-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 40px;
        padding: 0 18px;
        border-radius: 11px;
        font-size: 13.5px;
        font-weight: 700;
        border: 1px solid transparent;
    }

    .oxm-btn-light {
        background: #f3f6fa;
        color: #4a5d78;
        border-color: #e3eaf3;
    }

    .oxm-btn-primary {
        color: #fff;
        background: linear-gradient(135deg, #c2185b, #ff4f8b);
    }

    .oxm-btn-primary:disabled {
        opacity: .7;
        cursor: progress;
    }

    @media (max-width: 767.98px) {
        .oxm .modal-dialog {
            margin: 0;
            max-width: 100%;
        }

        .oxm .modal-content {
            border-radius: 0;
            min-height: 100vh;
        }

        .oxm-body {
            max-height: none;
        }

        .oxe-roles {
            grid-template-columns: 1fr;
        }

        .oxm-foot-note {
            display: none;
        }

        .oxm-foot-btns {
            width: 100%;
        }

        .oxm-foot-btns .oxm-btn {
            flex: 1;
        }
    }
</style>

<div id="app">
    <div class="page-wrapper">
        <div class="content oxe">

            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h4 class="page-title">Employees</h4>
                        <p class="oxe-sub">Company staff, outside salesmen, pay and bank details in one list.</p>
                    </div>
                    <div class="col-md-5">
                        <div class="oxe-actions">
                            <button type="button" class="oxe-btn oxe-btn-primary" @click="openEmployeeModal(0)">
                                <i class="ti ti-user-plus"></i>Add Employee
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="oxe-stats">
                <div class="oxe-stat oxe-anim" style="--c:#c2185b">
                    <span class="oxe-stat-ico"><i class="ti ti-users"></i></span>
                    <div><span>Total</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                </div>
                <div class="oxe-stat oxe-anim" style="--c:#0f9d63;animation-delay:60ms">
                    <span class="oxe-stat-ico"><i class="ti ti-user-check"></i></span>
                    <div><span>Active on this page</span><b>@{{ pageActiveCount }}</b></div>
                </div>
                <div class="oxe-stat oxe-anim" style="--c:#e11d48;animation-delay:120ms">
                    <span class="oxe-stat-ico"><i class="ti ti-user-off"></i></span>
                    <div><span>Inactive on this page</span><b>@{{ pageInactiveCount }}</b></div>
                </div>
                <div class="oxe-stat oxe-anim" style="--c:#1f8de8;animation-delay:180ms">
                    <span class="oxe-stat-ico"><i class="ti ti-id-badge-2"></i></span>
                    <div>
                        <span>Showing</span>
                        <b>@{{ filter_employee_type === 'out' ? 'Outside' : 'Company' }}</b>
                    </div>
                </div>
            </div>

            <div class="oxe-panel oxe-anim" style="animation-delay:80ms">
                <div class="oxe-toolbar">
                    <div class="oxe-toolbar-row">
                        <div class="oxe-search">
                            <i class="ti ti-search"></i>
                            <input type="text" v-model="search" @input="onSearchInput"
                                placeholder="Search name, email, phone or code">
                        </div>

                        <div class="oxe-seg" role="tablist">
                            <button type="button" :class="{ active: filter_employee_type === 'in' }"
                                @click="setEmployeeType('in')">
                                <i class="ti ti-building"></i>Company
                            </button>
                            <button type="button" :class="{ active: filter_employee_type === 'out' }"
                                @click="setEmployeeType('out')">
                                <i class="ti ti-world"></i>Outside
                            </button>
                        </div>

                        <div class="oxe-seg">
                            <button type="button" :class="{ active: status_filter === '' }"
                                @click="setStatus('')">All</button>
                            <button type="button" class="good" :class="{ active: status_filter === '1' }"
                                @click="setStatus('1')">Active</button>
                            <button type="button" class="bad" :class="{ active: status_filter === '0' }"
                                @click="setStatus('0')">Inactive</button>
                        </div>

                        <button type="button" class="oxe-btn oxe-btn-light" @click="resetFilters"
                            v-if="search || status_filter !== '' || filter_employee_type !== 'in'">
                            <i class="ti ti-reload"></i>Reset
                        </button>
                    </div>
                </div>

                <div class="oxe-table-wrap">
                    <table class="oxe-table">
                        <thead>
                            <tr>
                                <th style="width:42px">#</th>
                                <th>Employee</th>
                                <th>Contact</th>
                                <th>Role</th>
                                <th v-if="filter_employee_type === 'in'">Pay</th>
                                <th v-if="filter_employee_type === 'in'">Bank</th>
                                <th v-if="filter_employee_type === 'out'">Credit limit</th>
                                <th v-if="filter_employee_type === 'out'">Credited</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loading">
                                <tr v-for="n in 6" :key="'sk' + n">
                                    <td>
                                        <div class="oxe-skel" style="width:18px"></div>
                                    </td>
                                    <td>
                                        <div class="oxe-skel" style="width:70%"></div>
                                    </td>
                                    <td>
                                        <div class="oxe-skel" style="width:120px"></div>
                                    </td>
                                    <td>
                                        <div class="oxe-skel" style="width:70px"></div>
                                    </td>
                                    <td>
                                        <div class="oxe-skel" style="width:70px"></div>
                                    </td>
                                    <td>
                                        <div class="oxe-skel" style="width:80px"></div>
                                    </td>
                                    <td>
                                        <div class="oxe-skel" style="width:54px"></div>
                                    </td>
                                    <td>
                                        <div class="oxe-skel ms-auto" style="width:32px"></div>
                                    </td>
                                </tr>
                            </template>
                            <tr v-else-if="!employees || !employees.length">
                                <td colspan="8">
                                    <div class="oxe-empty">
                                        <div class="oxe-empty-ico"><i class="ti ti-users-minus"></i></div>
                                        <h6>No employees found</h6>
                                        <p class="mb-0">Try another search, or switch company and outside.</p>
                                    </div>
                                </td>
                            </tr>
                            <tr v-else v-for="(data, index) in employees" :key="data.id">
                                <td class="oxe-num">@{{ rowNumber(index) }}</td>
                                <td>
                                    <div class="oxe-person">
                                        <span class="oxe-avatar" v-if="hasPhoto(data)"
                                            :style="{ backgroundImage: 'url(' + getProfileImage(data.profile_image) + ')' }"></span>
                                        <span class="oxe-avatar" v-else
                                            :style="{ '--c': avatarColor(data.name) }">@{{ initials(data.name) }}</span>
                                        <div>
                                            <div class="oxe-name">@{{ data.name }}</div>
                                            <div class="oxe-ar" v-if="filled(data.employee_name_ar)">@{{ data.employee_name_ar }}</div>
                                            <span class="oxe-code" v-if="filled(data.employee_code)">
                                                <i class="ti ti-hash"></i>@{{ data.employee_code }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="oxe-line" v-if="filled(data.email)">
                                        <i class="ti ti-mail"></i>
                                        <a :href="'mailto:' + data.email">@{{ data.email }}</a>
                                    </div>
                                    <div class="oxe-line" v-if="filled(data.phone)">
                                        <i class="ti ti-phone"></i>
                                        <a :href="'tel:' + data.phone">@{{ data.phone }}</a>
                                    </div>
                                    <span v-if="!filled(data.email) && !filled(data.phone)" class="text-muted">—</span>
                                </td>
                                <td>
                                    <span class="oxe-role" :class="data.designation">@{{ roleLabel(data.designation) }}</span>
                                </td>
                                <td v-if="filter_employee_type === 'in'">
                                    <div class="oxe-money">
                                        <b>@{{ money(data.basic_salary) }}</b>
                                        <small>Allowance @{{ money(data.allowance) }}</small>
                                    </div>
                                </td>
                                <td v-if="filter_employee_type === 'in'">
                                    <div class="oxe-bank">
                                        <b>@{{ filled(data.bank_name) ? data.bank_name : 'No bank' }}</b>
                                        <small v-if="filled(data.bank_account_no)">Acct @{{ data.bank_account_no }}</small>
                                        <small v-if="filled(data.bank_ifsc)">IFSC @{{ data.bank_ifsc }}</small>
                                    </div>
                                </td>
                                <td v-if="filter_employee_type === 'out'">
                                    <div class="oxe-money"><b>@{{ money(data.credit_limit) }}</b></div>
                                </td>
                                <td v-if="filter_employee_type === 'out'">
                                    <div class="oxe-money"><b>@{{ money(data.total_balance) }}</b></div>
                                </td>
                                <td>
                                    <span class="oxe-status" :class="data.is_active == 1 ? 'on' : 'off'">
                                        @{{ data.is_active == 1 ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <button type="button" class="oxe-icon-btn" title="Edit"
                                        @click="openEmployeeModal(data)">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="oxe-cards">
                    <template v-if="loading">
                        <div class="oxe-card" v-for="n in 4" :key="'csk' + n">
                            <div class="oxe-skel" style="width:60%;height:16px"></div>
                        </div>
                    </template>
                    <div class="oxe-empty" v-else-if="!employees || !employees.length">
                        <div class="oxe-empty-ico"><i class="ti ti-users-minus"></i></div>
                        <h6>No employees found</h6>
                    </div>
                    <div class="oxe-card" v-else v-for="(data, index) in employees" :key="'c' + data.id">
                        <div class="oxe-card-top">
                            <div class="oxe-person">
                                <span class="oxe-avatar" v-if="hasPhoto(data)"
                                    :style="{ backgroundImage: 'url(' + getProfileImage(data.profile_image) + ')' }"></span>
                                <span class="oxe-avatar" v-else
                                    :style="{ '--c': avatarColor(data.name) }">@{{ initials(data.name) }}</span>
                                <div>
                                    <div class="oxe-name">@{{ data.name }}</div>
                                    <span class="oxe-code" v-if="filled(data.employee_code)">@{{ data.employee_code }}</span>
                                </div>
                            </div>
                            <span class="oxe-status" :class="data.is_active == 1 ? 'on' : 'off'">
                                @{{ data.is_active == 1 ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <div class="oxe-card-meta">
                            <div><small>Phone</small><b>@{{ filled(data.phone) ? data.phone : '—' }}</b></div>
                            <div><small>Role</small><b>@{{ roleLabel(data.designation) }}</b></div>
                            <div v-if="filter_employee_type === 'in'"><small>Basic</small><b>@{{ money(data.basic_salary) }}</b></div>
                            <div v-if="filter_employee_type === 'in'"><small>Bank</small><b>@{{ filled(data.bank_name) ? data.bank_name : '—' }}</b></div>
                            <div v-if="filter_employee_type === 'out'"><small>Credit</small><b>@{{ money(data.credit_limit) }}</b></div>
                            <div v-if="filter_employee_type === 'out'"><small>Credited</small><b>@{{ money(data.total_balance) }}</b></div>
                        </div>
                        <button type="button" class="oxe-btn oxe-btn-light" @click="openEmployeeModal(data)">
                            <i class="ti ti-edit"></i>Edit
                        </button>
                    </div>
                </div>

                <div class="oxe-foot" v-if="pagination.total">
                    <div class="oxe-foot-info">
                        <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                        <select v-model.number="pagination.per_page" @change="loadEmployees(1)">
                            <option :value="10">10 / page</option>
                            <option :value="25">25 / page</option>
                            <option :value="50">50 / page</option>
                            <option :value="100">100 / page</option>
                        </select>
                    </div>
                    <ul class="oxe-pager">
                        <li v-if="pagination.current_page > 1">
                            <a href="#" @click.prevent="changePage(pagination.current_page - 1)">«</a>
                        </li>
                        <li v-for="page in pagesNumber" :key="page" :class="{ active: page === isActived }">
                            <a href="#" @click.prevent="changePage(page)">@{{ page }}</a>
                        </li>
                        <li v-if="pagination.current_page < pagination.last_page">
                            <a href="#" @click.prevent="changePage(pagination.current_page + 1)">»</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade oxm" id="employeeModal" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="oxm-head">
                    <span class="oxm-head-ico"><i class="ti ti-id-badge-2"></i></span>
                    <div>
                        <h5>@{{ modelHeading }}</h5>
                        <p>@{{ employee_id ? 'Update this employee record.' : 'Create a company or outside employee.' }}</p>
                    </div>
                    <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                    <div class="oxm-nav">
                        <button type="button" @click="scrollToSection('sec-profile')"><i class="ti ti-user"></i>Profile</button>
                        <button type="button" @click="scrollToSection('sec-access')"><i class="ti ti-key"></i>Access</button>
                        <button type="button" @click="scrollToSection('sec-pay')"><i class="ti ti-cash"></i>Pay</button>
                        <button type="button" v-if="isCompanyRole" @click="scrollToSection('sec-bank')">
                            <i class="ti ti-building-bank"></i>Bank
                        </button>
                    </div>

                    <div class="oxm-body">
                        <div class="oxm-sec" id="sec-profile">
                            <div class="oxm-sec-head">
                                <span class="ico" style="--c:#c2185b"><i class="ti ti-user"></i></span>
                                <h6>Profile <small>Name and photo</small></h6>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Employee name <span class="req">*</span></label>
                                        <div class="oxm-input">
                                            <i class="ti ti-user lead"></i>
                                            <input type="text" class="form-control" name="employee_name"
                                                v-model="employee_name" placeholder="Full name"
                                                v-validate.initial="employee_name" data-rules="required">
                                        </div>
                                        <span v-if="formErrors['employee_name']" class="oxm-err">@{{ formErrors['employee_name'] }}</span>
                                        <p class="oxm-err" v-if="errors.has('employee_name')">@{{ errors.first('employee_name') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Name in Arabic</label>
                                        <div class="oxm-input plain">
                                            <input type="text" class="form-control" name="employee_name_ar"
                                                placeholder="الاسم" v-model="employee_name_ar" dir="rtl"
                                                @input="employee_name_ar = employee_name_ar.replace(/[^\u0600-\u06FF\s]/g, '')">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Photo</label>
                                        <div class="oxe-upload">
                                            <span class="oxe-avatar lg" v-if="imagePreview"
                                                :style="{ backgroundImage: 'url(' + imagePreview + ')' }"></span>
                                            <span class="oxe-avatar lg" v-else
                                                :style="{ '--c': avatarColor(employee_name || 'E') }">@{{ initials(employee_name || '?') }}</span>
                                            <div style="flex:1">
                                                <input type="file" class="form-control" name="profile_image"
                                                    ref="profileInput" @change="handleImageUpload" accept="image/*"
                                                    style="padding-left:10px">
                                                <small>JPG, PNG or WEBP, up to 2 MB</small>
                                            </div>
                                        </div>
                                        <span v-if="formErrors['profile_image']" class="oxm-err">@{{ formErrors['profile_image'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="oxm-sec" id="sec-access">
                            <div class="oxm-sec-head">
                                <span class="ico" style="--c:#1f8de8"><i class="ti ti-key"></i></span>
                                <h6>Access <small>How they sign in</small></h6>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Phone <span class="req">*</span></label>
                                        <div class="oxm-input">
                                            <i class="ti ti-phone lead"></i>
                                            <input type="number" class="form-control" name="phone_number"
                                                v-model="phone_number" placeholder="Phone"
                                                v-validate.initial="phone_number" data-rules="required">
                                        </div>
                                        <span v-if="formErrors['phone_number']" class="oxm-err">@{{ formErrors['phone_number'] }}</span>
                                        <p class="oxm-err" v-if="errors.has('phone_number')">@{{ errors.first('phone_number') }}</p>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Email <span class="req">*</span></label>
                                        <div class="oxm-input">
                                            <i class="ti ti-mail lead"></i>
                                            <input type="email" class="form-control" name="email" v-model="email"
                                                placeholder="Email" v-validate.initial="email" data-rules="required">
                                        </div>
                                        <span v-if="formErrors['email']" class="oxm-err">@{{ formErrors['email'] }}</span>
                                        <p class="oxm-err" v-if="errors.has('email')">@{{ errors.first('email') }}</p>
                                    </div>
                                </div> -->

                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>
                                            Email
                                            <span class="req" v-if="requiresLogin">*</span>
                                        </label>

                                        <div class="oxm-input">
                                            <i class="ti ti-mail lead"></i>
                                            <input
                                                type="email"
                                                class="form-control"
                                                name="email"
                                                v-model="email"
                                                placeholder="Email"
                                                v-validate.initial="email"
                                                :data-rules="requiresLogin ? 'required|email' : 'email'">
                                        </div>

                                        <span v-if="formErrors['email']" class="oxm-err">
                                            @{{ formErrors['email'] }}
                                        </span>

                                        <p class="oxm-err" v-if="errors.has('email')">
                                            @{{ errors.first('email') }}
                                        </p>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Password <span class="req" v-if="!employee_id">*</span></label>
                                        <div class="oxm-input">
                                            <i class="ti ti-lock lead"></i>
                                            <input :type="showPassword ? 'text' : 'password'" class="form-control"
                                                v-model="password" placeholder="Password" autocomplete="new-password"
                                                style="padding-right:38px">
                                            <button type="button" class="oxm-eye" @click="showPassword = !showPassword">
                                                <i :class="showPassword ? 'ti ti-eye-off' : 'ti ti-eye'"></i>
                                            </button>
                                        </div>
                                        <span v-if="formErrors['password']" class="oxm-err">@{{ formErrors['password'] }}</span>
                                    </div>
                                </div> -->

                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>
                                            Password
                                            <span class="req" v-if="requiresLogin && !employee_id">*</span>
                                        </label>

                                        <div class="oxm-input">
                                            <i class="ti ti-lock lead"></i>

                                            <input
                                                :type="showPassword ? 'text' : 'password'"
                                                class="form-control"
                                                v-model="password"
                                                placeholder="Password"
                                                autocomplete="new-password"
                                                style="padding-right:38px">

                                            <button type="button" class="oxm-eye"
                                                @click="showPassword = !showPassword">
                                                <i :class="showPassword ? 'ti ti-eye-off' : 'ti ti-eye'"></i>
                                            </button>
                                        </div>

                                        <span v-if="formErrors['password']" class="oxm-err">
                                            @{{ formErrors['password'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="oxm-field">
                                    <label>Designation <span class="req">*</span></label>
                                    <div class="oxe-roles">
                                        <label :class="{ active: designation === 'salesman' }">
                                            <input type="radio" name="designation" value="salesman" v-model="designation">
                                            <b>Salesman</b>
                                            <span>Company sales</span>
                                        </label>
                                        <label :class="{ active: designation === 'sales_executive' }">
                                            <input type="radio" name="designation" value="sales_executive" v-model="designation">
                                            <b>Sales executive</b>
                                            <span>Company sales</span>
                                        </label>
                                        <label :class="{ active: designation === 'outside_salesman' }">
                                            <input type="radio" name="designation" value="outside_salesman" v-model="designation">
                                            <b>Outside salesman</b>
                                            <span>Credit account</span>
                                        </label>
                                    </div>
                                    <span v-if="formErrors['designation']" class="oxm-err">@{{ formErrors['designation'] }}</span>
                                    <p class="oxm-err" v-if="errors.has('designation')">@{{ errors.first('designation') }}</p>
                                </div> -->

                            <div class="oxm-field">
                                <label>Designation <span class="req">*</span></label>

                                <div class="oxm-input">
                                    <i class="ti ti-briefcase lead"></i>

                                    <select class="form-select"
                                        name="designation"
                                        v-model="designation"
                                        v-validate.initial="designation"
                                        data-rules="required">

                                        <option value="" disabled>Select designation</option>
                                        <option value="general_manager">General Manager</option>
                                        <option value="manager">Manager</option>
                                        <option value="accountant">Accountant</option>
                                        <option value="office_staff">Office Staff</option>
                                        <option value="store_keeper">Store Keeper</option>
                                        <option value="labour">Labour</option>
                                        <option value="driver">Driver</option>
                                        <option value="salesman">Salesman</option>
                                        <option value="sales_executive">Sales Executive</option>
                                        <option value="outside_salesman">Outside Salesman</option>
                                    </select>
                                </div>

                                <span v-if="formErrors['designation']" class="oxm-err">
                                    @{{ formErrors['designation'] }}
                                </span>

                                <p class="oxm-err" v-if="errors.has('designation')">
                                    @{{ errors.first('designation') }}
                                </p>
                            </div>
                        </div>

                        <div class="oxm-sec" id="sec-pay">
                            <div class="oxm-sec-head">
                                <span class="ico" style="--c:#0f9d63"><i class="ti ti-cash"></i></span>
                                <h6>Pay and status <small>Salary or credit</small></h6>
                            </div>
                            <div class="row">
                                <div class="col-md-4" v-if="isCompanyRole">
                                    <div class="oxm-field">
                                        <label>Basic salary</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-cash lead"></i>
                                            <input type="number" class="form-control" name="basic_salary"
                                                v-model="basic_salary" placeholder="0.00" min="0" step="0.01">
                                        </div>
                                        <span v-if="formErrors['basic_salary']" class="oxm-err">@{{ formErrors['basic_salary'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4" v-if="isCompanyRole">
                                    <div class="oxm-field">
                                        <label>Allowances</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-plus lead"></i>
                                            <input type="number" class="form-control" name="allowances"
                                                v-model="allowances" placeholder="0.00" min="0" step="0.01">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4" v-if="designation === 'outside_salesman'">
                                    <div class="oxm-field">
                                        <label>Credit limit</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-credit-card lead"></i>
                                            <input type="number" class="form-control" name="credit_limit"
                                                v-model="credit_limit" placeholder="0.00" min="0" step="0.01">
                                        </div>
                                        <span v-if="formErrors['credit_limit']" class="oxm-err">@{{ formErrors['credit_limit'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Status</label>
                                        <div class="oxm-status">
                                            <input type="radio" id="emp-status-on" value="1" v-model="status">
                                            <label for="emp-status-on" class="on"><i class="ti ti-circle-check"></i>Active</label>
                                            <input type="radio" id="emp-status-off" value="0" v-model="status">
                                            <label for="emp-status-off" class="off"><i class="ti ti-circle-x"></i>Inactive</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <p class="oxe-sub mb-3" v-if="!designation" style="margin-left:0">Choose a designation to enter salary or a credit limit.</p>
                        </div>

                        <div class="oxm-sec" id="sec-bank" v-if="isCompanyRole">
                            <div class="oxm-sec-head">
                                <span class="ico" style="--c:#6a2fc9"><i class="ti ti-building-bank"></i></span>
                                <h6>Bank <small>Salary transfer</small></h6>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Bank name</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-building-bank lead"></i>
                                            <input type="text" class="form-control" name="bank_name" v-model="bank_name"
                                                placeholder="Bank name">
                                        </div>
                                        <span v-if="formErrors['bank_name']" class="oxm-err">@{{ formErrors['bank_name'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>Account number</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-hash lead"></i>
                                            <input type="text" class="form-control" name="bank_account_no"
                                                v-model="bank_account_no" placeholder="Account number">
                                        </div>
                                        <span v-if="formErrors['bank_account_no']" class="oxm-err">@{{ formErrors['bank_account_no'] }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="oxm-field">
                                        <label>IFSC</label>
                                        <div class="oxm-input">
                                            <i class="ti ti-barcode lead"></i>
                                            <input type="text" class="form-control" name="bank_ifsc" v-model="bank_ifsc"
                                                placeholder="IFSC">
                                        </div>
                                        <span v-if="formErrors['bank_ifsc']" class="oxm-err">@{{ formErrors['bank_ifsc'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="oxm-foot">
                        <div class="oxm-foot-note"><span class="req">*</span> Required to save</div>
                        <div class="oxm-foot-btns">
                            <button type="button" class="oxm-btn oxm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxm-btn oxm-btn-primary" :disabled="submit_button_flag">
                                @{{ modelBtn }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    const app = new Vue({
        el: '#app',

        data: {
            employees: [],
            loading: true,
            search: '',
            searchTimer: null,
            filter_employee_type: 'in',

            employee_id: null,
            employee_name: '',
            employee_name_ar: '',
            email: '',
            phone_number: '',
            designation: '',
            basic_salary: 0,
            allowances: '',
            bank_name: '',
            bank_account_no: '',
            bank_ifsc: '',
            status: '1',
            credit_limit: 0,
            profile_image: '',
            imagePreview: '',
            showPassword: false,
            base_url: "{{ url('/') }}",
            modelHeading: '',
            modelBtn: '',
            password: '',
            status_filter: '',

            pagination: {
                total: 0,
                per_page: 25,
                from: 1,
                to: 0,
                current_page: 1,
                last_page: 0
            },

            offset: 4,
            formErrors: {},
            formSubmitted: false,
            submit_button_flag: false,
        },

        computed: {
            isActived() {
                return this.pagination.current_page;
            },

           isCompanyRole() {
    return this.designation !== '' &&
           this.designation !== 'outside_salesman';
},

            pageActiveCount() {
                return (this.employees || []).filter(function(row) {
                    return row.is_active == 1;
                }).length;
            },

            pageInactiveCount() {
                return (this.employees || []).filter(function(row) {
                    return row.is_active != 1;
                }).length;
            },

            pagesNumber() {
                if (!this.pagination.to) return [];

                let from = this.pagination.current_page - this.offset;
                if (from < 1) from = 1;

                let to = from + (this.offset * 2);
                if (to >= this.pagination.last_page)
                    to = this.pagination.last_page;

                let pagesArray = [];
                while (from <= to) {
                    pagesArray.push(from);
                    from++;
                }
                return pagesArray;
            },
        },

        methods: {
            filled(value) {
                if (value === null || value === undefined) return false;
                const text = String(value).trim().toLowerCase();
                return text !== '' && text !== 'null' && text !== 'na';
            },

            hasPhoto(row) {
                return row && this.filled(row.profile_image);
            },

            money(value) {
                const amount = Number(value);
                if (!isFinite(amount)) return '0.00';
                return amount.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            },

            roleLabel(designation) {
                const labels = {
                    general_manager: 'General Manager',
                    manager: 'Manager',
                    accountant: 'Accountant',
                    office_staff: 'Office Staff',
                    store_keeper: 'Store Keeper',
                    labour: 'Labour',
                    driver: 'Driver',
                    salesman: 'Salesman',
                    sales_executive: 'Sales Executive',
                    outside_salesman: 'Outside Salesman'
                };

                return labels[designation] || designation || '—';
            },

            rowNumber(index) {
                return (this.pagination.from || 1) + index;
            },

            initials(name) {
                if (!name) return '?';
                return String(name).trim().split(/\s+/).slice(0, 2).map(function(word) {
                    return word.charAt(0);
                }).join('').toUpperCase();
            },

            avatarColor(name) {
                const colors = ['#c2185b', '#1f8de8', '#0f9d63', '#6a2fc9', '#f59e0b', '#0891b2', '#e11d48'];
                let hash = 0;
                String(name || '').split('').forEach(function(ch) {
                    hash = (hash + ch.charCodeAt(0)) % 997;
                });
                return colors[hash % colors.length];
            },

            scrollToSection(id) {
                const el = document.getElementById(id);
                if (el) el.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            },

            getProfileImage(image) {
                if (!image || image === 'null') {
                    return 'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                }
                return this.base_url + '/storage/' + image;
            },

            onSearchInput() {
                clearTimeout(this.searchTimer);
                const self = this;
                this.searchTimer = setTimeout(function() {
                    self.loadEmployees(1);
                }, 350);
            },

            setEmployeeType(type) {
                if (this.filter_employee_type === type) return;
                this.filter_employee_type = type;
                this.loadEmployees(1);
            },

            setStatus(value) {
                if (this.status_filter === value) return;
                this.status_filter = value;
                this.loadEmployees(1);
            },

            resetFilters() {
                this.search = '';
                this.status_filter = '';
                this.filter_employee_type = 'in';
                this.loadEmployees(1);
            },

            validateBeforeSubmit() {
                this.$validator.validateAll();
                if (!this.errors.any()) {
                    this.createEmployee();
                }
            },

            createEmployee() {
                const formData = new FormData();

                formData.append("name", this.employee_name);
                formData.append("employee_name_ar", this.employee_name_ar);
                formData.append("email", this.email);
                formData.append("phone_number", this.phone_number);
                formData.append("basic_salary", this.basic_salary);
                formData.append("allowances", this.allowances);
                formData.append("designation", this.designation);
                formData.append("bank_name", this.bank_name);
                formData.append("bank_account_no", this.bank_account_no);
                formData.append("bank_ifsc", this.bank_ifsc);
                formData.append("profile_image", this.profile_image);
                formData.append("status", this.status);
                formData.append("credit_limit", this.credit_limit);
                formData.append("password", this.password);

                this.submit_button_flag = true;

                if (this.employee_id) {
                    formData.append("_method", "PUT");

                    axios.post(`/api/employees/update/${this.employee_id}`, formData)
                        .then(response => {
                            this.showAPIResponse(response);
                        })
                        .catch(error => {
                            this.submit_button_flag = false;
                            this.formErrors = error.response?.data?.errors || {};
                            if (error.response?.data?.message) {
                                Vue.$toast.error(error.response.data.message, 'Error');
                            }
                        });
                } else {
                    axios.post("/api/employee/store", formData)
                        .then(response => {
                            this.showAPIResponse(response);
                        })
                        .catch(error => {
                            this.submit_button_flag = false;
                            this.formErrors = error.response?.data?.errors || {};
                            if (error.response?.data?.message) {
                                Vue.$toast.error(error.response.data.message, 'Error');
                            }
                        });
                }
            },

            showAPIResponse(response) {
                if (response.data.code == 0) {
                    Vue.$toast.success(response.data.message, 'Success Alert');
                    this.submit_button_flag = false;
                    this.formSubmitted = true;
                    this.formErrors = {};
                    this.loadEmployees();
                    this.resetForm();
                    $('#employeeModal').modal('hide');
                } else {
                    Vue.$toast.error(response.data.message, 'Error Alert');
                    this.submit_button_flag = false;
                }
            },

            loadEmployees(page = 1) {
                this.loading = true;
                axios.get("/api/employees/mainlist", {
                    params: {
                        page: page,
                        page_length: this.pagination.per_page,
                        search: this.search,
                        employee_type: this.filter_employee_type,
                        status: this.status_filter,
                        platform: 'web'
                    }
                }).then(response => {
                    const payload = response.data.data || {};
                    this.employees = payload.employees || [];
                    if (payload.pagination) {
                        this.pagination = payload.pagination;
                    }
                    this.loading = false;
                }).catch(() => {
                    this.loading = false;
                });
            },

            openEmployeeModal(data = null) {
                if (data && data.id) {
                    const nullToEmpty = (value) =>
                        (value === null || value === undefined || value === 'null') ? '' : value;

                    this.employee_name = nullToEmpty(data.name);
                    this.employee_name_ar = nullToEmpty(data.employee_name_ar);
                    this.email = nullToEmpty(data.email);
                    this.designation = nullToEmpty(data.designation);
                    this.phone_number = nullToEmpty(data.phone);
                    this.basic_salary = nullToEmpty(data.basic_salary);
                    this.allowances = nullToEmpty(data.allowance);
                    this.bank_name = nullToEmpty(data.bank_name);
                    this.bank_account_no = nullToEmpty(data.bank_account_no);
                    this.bank_ifsc = nullToEmpty(data.bank_ifsc);
                    this.status = data.is_active == 1 ? '1' : '0';
                    this.employee_id = data.id;
                    this.credit_limit = data.credit_limit;
                    this.password = data.password_without_hash;
                    this.imagePreview = this.hasPhoto(data) ? this.getProfileImage(data.profile_image) : '';
                    this.modelHeading = "Edit Employee";
                    this.modelBtn = "Update";
                } else {
                    this.resetForm();
                    this.modelHeading = "Add Employee";
                    this.modelBtn = "Create";
                }

                this.formSubmitted = false;
                this.formErrors = {};
                this.showPassword = false;
                $('#employeeModal').modal('show');
            },

            resetForm() {
                this.employee_name = '';
                this.employee_name_ar = '';
                this.email = '';
                this.designation = '';
                this.phone_number = '';
                this.basic_salary = '';
                this.allowances = '';
                this.bank_name = '';
                this.bank_account_no = '';
                this.bank_ifsc = '';
                this.profile_image = '';
                this.imagePreview = '';
                this.password = '';
                this.showPassword = false;
                this.status = '1';
                this.employee_id = null;
                this.credit_limit = 0;
                this.formSubmitted = false;
                this.formErrors = {};

                if (this.$refs.profileInput) {
                    this.$refs.profileInput.value = '';
                }
                if (this.errors && this.errors.clear) {
                    this.errors.clear();
                }
            },

            handleImageUpload(event) {
                const file = event.target.files[0];
                this.profile_image = file || '';
                if (!file) {
                    this.imagePreview = '';
                    return;
                }
                const reader = new FileReader();
                const self = this;
                reader.onload = function(e) {
                    self.imagePreview = e.target.result;
                };
                reader.readAsDataURL(file);
            },

            changePage(page) {
                this.loadEmployees(page);
            },

            getLoggedUserInfo() {
                const userJson = window.localStorage.getItem('user');
                if (userJson) {
                    const user = JSON.parse(userJson);
                    this.user_id = user.data.id;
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
            }
        },

        mounted() {
            this.loadEmployees();
            this.getLoggedUserInfo();

            $('#employeeModal').on('hidden.bs.modal', () => {
                this.resetForm();
            });
        }
    });
</script>
@endsection
