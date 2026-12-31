@extends('admin.layout.base')

@section('main-content')
    <style>
        .swal2-container { z-index: 99999 !important; }

        .oxv {
            --oxv-brand: #c2185b;
            --oxv-brand-2: #ff4f8b;
            --oxv-water: #1f8de8;
            --oxv-ink: #14233a;
            --oxv-muted: #7a8aa0;
            --oxv-border: #e8eef5;
        }

        .oxv-anim { animation: oxvUp .45s cubic-bezier(.2, .8, .2, 1) both; }

        @keyframes oxvUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: none; }
        }

        .oxv .page-header .oxv-sub {
            margin: 2px 0 0 52px;
            font-size: 13px;
            color: var(--oxv-muted);
        }

        .oxv-actions { display: flex; justify-content: flex-end; }

        .oxv-btn {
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
            white-space: nowrap;
            background: transparent;
            cursor: pointer;
        }

        .oxv-btn i { font-size: 16px; }
        .oxv-btn:hover { transform: translateY(-1px); }

        .oxv-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--oxv-brand), var(--oxv-brand-2));
            box-shadow: 0 10px 18px -10px rgba(194, 24, 91, .8);
        }

        .oxv-btn-primary:hover { color: #fff; }

        .oxv-btn-light {
            color: #34465f;
            background: #fff;
            border-color: var(--oxv-border);
        }

        .oxv-btn-light:hover { color: var(--oxv-brand); border-color: rgba(194, 24, 91, .3); }

        .oxv-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }

        .oxv-stat {
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxv-border);
            box-shadow: 0 10px 24px -20px rgba(20, 35, 58, .5);
        }

        .oxv-stat::after {
            content: "";
            position: absolute;
            right: -36px;
            top: -42px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: radial-gradient(circle, color-mix(in srgb, var(--c) 16%, transparent), transparent 70%);
        }

        .oxv-stat-ico {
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
        }

        .oxv-stat div>span {
            display: block;
            font-size: 12px;
            font-weight: 600;
            color: var(--oxv-muted);
        }

        .oxv-stat div>b {
            display: block;
            font-size: 18px;
            font-weight: 800;
            color: var(--oxv-ink);
            line-height: 1.2;
        }

        .oxv-panel {
            background: #fff;
            border: 1px solid var(--oxv-border);
            border-radius: 18px;
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxv-toolbar { padding: 12px 14px; border-bottom: 1px solid var(--oxv-border); }

        .oxv-toolbar-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .oxv-search { position: relative; flex: 1 1 220px; min-width: 180px; }

        .oxv-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 17px;
            color: #8aa0ba;
            pointer-events: none;
        }

        .oxv-search input,
        .oxv-select {
            height: 38px;
            border-radius: 12px;
            border: 1.5px solid var(--oxv-border);
            background: #f8fafd;
            font-size: 13.5px;
            color: var(--oxv-ink);
            outline: none;
        }

        .oxv-search input { width: 100%; padding: 0 12px 0 38px; }
        .oxv-select { padding: 0 10px; min-width: 140px; }

        .oxv-search input:focus,
        .oxv-select:focus {
            background: #fff;
            border-color: var(--oxv-brand);
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxv-seg {
            display: inline-flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid var(--oxv-border);
        }

        .oxv-seg button {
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
        }

        .oxv-seg button.active {
            color: var(--oxv-brand);
            background: #fff;
            box-shadow: 0 3px 10px -6px rgba(20, 35, 58, .35);
        }

        .oxv-seg button.active.good { color: #0f9d63; }
        .oxv-seg button.active.bad { color: #e11d48; }

        .oxv-table-wrap { padding: 0 8px; overflow-x: auto; }

        .oxv-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .oxv-table thead th {
            padding: 10px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--oxv-muted);
            border-bottom: 1px solid var(--oxv-border);
            white-space: nowrap;
        }

        .oxv-table tbody td {
            padding: 8px 10px;
            font-size: 13px;
            color: #34465f;
            border-bottom: 1px dashed var(--oxv-border);
            vertical-align: middle;
        }

        .oxv-table tbody tr:hover { background: #f9fbfe; }
        .oxv-table tbody tr:last-child td { border-bottom: 0; }
        .oxv-num { color: #a0afc2; font-weight: 700; font-size: 12px; }

        .oxv-vehicle { display: flex; align-items: center; gap: 10px; min-width: 180px; }

        .oxv-mark {
            width: 36px;
            height: 36px;
            flex: 0 0 auto;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }

        .oxv-name { font-weight: 700; color: var(--oxv-ink); line-height: 1.25; }

        .oxv-code {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            margin-top: 2px;
            padding: 1px 7px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
            color: var(--oxv-water);
            background: #eaf4fe;
        }

        .oxv-plate {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 2px 9px;
            border-radius: 7px;
            border: 1.5px solid #14233a;
            background: linear-gradient(#fff, #eef3f8);
            font-size: 12.5px;
            font-weight: 800;
            letter-spacing: .6px;
            color: #14233a;
            white-space: nowrap;
        }

        .oxv-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            background: #f3f6fa;
            color: #4a5d78;
        }

        .oxv-chip.truck { color: #1f8de8; background: #eaf4fe; }
        .oxv-chip.van { color: #6a2fc9; background: #f3eefe; }

        .oxv-made { font-size: 12.5px; color: #4a5d78; white-space: nowrap; }
        .oxv-made i { color: #8aa0ba; margin-right: 4px; }

        .oxv-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .oxv-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .oxv-status.on { color: #0f9d63; background: #e5f7ef; }
        .oxv-status.off { color: #e11d48; background: #ffe9ee; }

        .oxv-row-actions { display: flex; justify-content: flex-end; gap: 6px; }

        .oxv-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            border: 1px solid var(--oxv-border);
            background: #fff;
            color: #4a5d78;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .oxv-icon-btn:hover { color: #fff; background: var(--oxv-water); border-color: var(--oxv-water); }
        .oxv-icon-btn.danger:hover { background: #e11d48; border-color: #e11d48; }

        .oxv-cards { display: none; padding: 10px; gap: 10px; }

        .oxv-card { padding: 12px; border-radius: 14px; border: 1px solid var(--oxv-border); }

        .oxv-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .oxv-card-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 10px 0;
        }

        .oxv-skel {
            height: 12px;
            border-radius: 7px;
            background: linear-gradient(90deg, #eef2f7 25%, #f7f9fc 50%, #eef2f7 75%);
            background-size: 200% 100%;
            animation: oxvShimmer 1.2s linear infinite;
        }

        @keyframes oxvShimmer { to { background-position: -200% 0; } }

        .oxv-empty { text-align: center; padding: 40px 16px; color: var(--oxv-muted); }

        .oxv-empty-ico {
            width: 64px;
            height: 64px;
            margin: 0 auto 10px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: var(--oxv-brand);
            background: #fff0f5;
        }

        .oxv-empty h6 { font-size: 15px; font-weight: 700; color: var(--oxv-ink); margin-bottom: 2px; }

        .oxv-foot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 14px 12px;
            border-top: 1px solid var(--oxv-border);
        }

        .oxv-foot-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            color: var(--oxv-muted);
            flex-wrap: wrap;
        }

        .oxv-foot-info b { color: var(--oxv-ink); }

        .oxv-foot-info select {
            height: 32px;
            border-radius: 9px;
            border: 1px solid var(--oxv-border);
            padding: 0 8px;
            font-size: 12.5px;
            background: #fff;
        }

        .oxv-pager {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: wrap;
        }

        .oxv-pager a {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            border-radius: 9px;
            border: 1px solid var(--oxv-border);
            background: #fff;
            color: #4a5d78;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .oxv-pager li.active a {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--oxv-brand), var(--oxv-brand-2));
        }

        .oxm .modal-dialog { max-width: 680px; }

        .oxm .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 40px 80px -30px rgba(13, 27, 46, .55);
        }

        .oxm-head {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #fff;
            background:
                radial-gradient(280px 120px at 90% 0%, rgba(95, 212, 255, .45), transparent 70%),
                linear-gradient(120deg, #a3134c 0%, #c2185b 45%, #1f8de8 100%);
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

        .oxm-head h5 { margin: 0; color: #fff; font-size: 16.5px; font-weight: 800; }
        .oxm-head p { margin: 0; font-size: 12px; opacity: .85; }

        .oxm-close {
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

        .oxm-body { padding: 14px 16px 6px; background: #f3f6fb; }

        .oxm-sec {
            background: #fff;
            border: 1px solid #e8eef5;
            border-radius: 14px;
            padding: 12px 14px 4px;
        }

        .oxm-field { margin-bottom: 12px; }

        .oxm-field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #3a4d68;
            margin-bottom: 5px;
        }

        .oxm-field .req { color: #e11d48; }

        .oxm-input { position: relative; }

        .oxm-input>i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a6bd;
            pointer-events: none;
            z-index: 1;
        }

        .oxm .form-control,
        .oxm .form-select {
            min-height: 40px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            font-size: 13.5px;
        }

        .oxm .oxm-input .form-control { padding-left: 36px; }

        .oxm .form-control:focus,
        .oxm .form-select:focus {
            border-color: #c2185b;
            box-shadow: 0 0 0 4px rgba(194, 24, 91, .1);
        }

        .oxm-err { display: block; margin-top: 4px; font-size: 12px; color: #e11d48; }

        .oxv-choices { display: flex; flex-wrap: wrap; gap: 8px; }

        .oxv-choices label {
            flex: 1 1 90px;
            margin: 0;
            height: 38px;
            border-radius: 11px;
            border: 1.5px solid #e3eaf3;
            background: #fbfdff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #4a5d78;
            cursor: pointer;
        }

        .oxv-choices input { display: none; }

        .oxv-choices label.active {
            color: #c2185b;
            border-color: #c2185b;
            background: #fff4f8;
        }

        .oxm-status {
            display: flex;
            padding: 3px;
            border-radius: 12px;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
        }

        .oxm-status input { display: none; }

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

        .oxm-status input:checked+label.on { color: #0f9d63; background: #fff; }
        .oxm-status input:checked+label.off { color: #e11d48; background: #fff; }

        .oxm-foot {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            padding: 12px 16px;
            background: #fff;
            border-top: 1px solid #e8eef5;
        }

        .oxm-btn {
            height: 40px;
            padding: 0 18px;
            border-radius: 11px;
            font-size: 13.5px;
            font-weight: 700;
            border: 1px solid transparent;
        }

        .oxm-btn-light { background: #f3f6fa; color: #4a5d78; border-color: #e3eaf3; }
        .oxm-btn-primary { color: #fff; background: linear-gradient(135deg, #c2185b, #ff4f8b); }
        .oxm-btn-primary:disabled { opacity: .7; }

        @media (max-width: 1199.98px) {
            .oxv-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 767.98px) {
            .oxv-table-wrap { display: none; }
            .oxv-cards { display: grid; }
            .oxv .page-header .oxv-sub { margin-left: 0; }
            .oxv-actions { margin-top: 10px; }
            .oxv-actions .oxv-btn,
            .oxv-select { width: 100%; }
            .oxv-foot { justify-content: center; }
            .oxm .modal-dialog { margin: 0; max-width: 100%; }
            .oxm .modal-content { border-radius: 0; min-height: 100vh; }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxv">
                <div class="page-header">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <h4 class="page-title">Vehicles</h4>
                            <p class="oxv-sub">Trucks and vans, plates, fuel and status in one list.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="oxv-actions">
                                <button type="button" class="oxv-btn oxv-btn-primary" @click="showEditVehicleModal(0)">
                                    <i class="ti ti-plus"></i>Add vehicle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="oxv-stats">
                    <div class="oxv-stat oxv-anim" style="--c:#c2185b">
                        <span class="oxv-stat-ico"><i class="ti ti-truck"></i></span>
                        <div><span>Total</span><b>@{{ (pagination.total || 0).toLocaleString() }}</b></div>
                    </div>
                    <div class="oxv-stat oxv-anim" style="--c:#0f9d63;animation-delay:60ms">
                        <span class="oxv-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active on this page</span><b>@{{ pageActiveCount }}</b></div>
                    </div>
                    <div class="oxv-stat oxv-anim" style="--c:#e11d48;animation-delay:120ms">
                        <span class="oxv-stat-ico"><i class="ti ti-circle-x"></i></span>
                        <div><span>Inactive on this page</span><b>@{{ pageInactiveCount }}</b></div>
                    </div>
                    <div class="oxv-stat oxv-anim" style="--c:#1f8de8;animation-delay:180ms">
                        <span class="oxv-stat-ico"><i class="ti ti-steering-wheel"></i></span>
                        <div><span>Type</span><b>@{{ filter_vehicle_type || 'All' }}</b></div>
                    </div>
                </div>

                <div class="oxv-panel oxv-anim" style="animation-delay:80ms">
                    <div class="oxv-toolbar">
                        <div class="oxv-toolbar-row">
                            <div class="oxv-search">
                                <i class="ti ti-search"></i>
                                <input type="text" v-model="search" @input="onSearchInput"
                                    placeholder="Search name, code or plate">
                            </div>
                            <div class="oxv-seg">
                                <button type="button" :class="{ active: filter_vehicle_type === '' }"
                                    @click="setType('')">All</button>
                                <button type="button" :class="{ active: filter_vehicle_type === '{{ config('constants.TRUCK') }}' }"
                                    @click="setType('{{ config('constants.TRUCK') }}')">
                                    <i class="ti ti-truck"></i>Truck
                                </button>
                                <button type="button" :class="{ active: filter_vehicle_type === '{{ config('constants.VAN') }}' }"
                                    @click="setType('{{ config('constants.VAN') }}')">
                                    <i class="ti ti-car"></i>Van
                                </button>
                            </div>
                            <select class="oxv-select" v-model="filter_fuel_type" @change="getVehicleList(1)">
                                <option value="">All fuel</option>
                                <option value="{{ config('constants.PETROL') }}">{{ config('constants.PETROL') }}</option>
                                <option value="{{ config('constants.DIESEL') }}">{{ config('constants.DIESEL') }}</option>
                                <option value="{{ config('constants.ELECTRICAL') }}">{{ config('constants.ELECTRICAL') }}</option>
                                <option value="{{ config('constants.HYBRID') }}">{{ config('constants.HYBRID') }}</option>
                            </select>
                            <div class="oxv-seg">
                                <button type="button" :class="{ active: status_filter === '' }"
                                    @click="setStatus('')">All</button>
                                <button type="button" class="good" :class="{ active: status_filter === '1' }"
                                    @click="setStatus('1')">Active</button>
                                <button type="button" class="bad" :class="{ active: status_filter === '0' }"
                                    @click="setStatus('0')">Inactive</button>
                            </div>
                            <button type="button" class="oxv-btn oxv-btn-light" @click="resetFilters" v-if="hasFilters">
                                <i class="ti ti-reload"></i>Reset
                            </button>
                        </div>
                    </div>

                    <div class="oxv-table-wrap">
                        <table class="oxv-table">
                            <thead>
                                <tr>
                                    <th style="width:42px">#</th>
                                    <th>Vehicle</th>
                                    <th>Plate</th>
                                    <th>Type</th>
                                    <th>Fuel</th>
                                    <th>Made</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading">
                                    <tr v-for="n in 5" :key="'sk' + n">
                                        <td><div class="oxv-skel" style="width:18px"></div></td>
                                        <td><div class="oxv-skel" style="width:70%"></div></td>
                                        <td><div class="oxv-skel" style="width:80px"></div></td>
                                        <td><div class="oxv-skel" style="width:54px"></div></td>
                                        <td><div class="oxv-skel" style="width:54px"></div></td>
                                        <td><div class="oxv-skel" style="width:70px"></div></td>
                                        <td><div class="oxv-skel" style="width:54px"></div></td>
                                        <td><div class="oxv-skel ms-auto" style="width:68px"></div></td>
                                    </tr>
                                </template>
                                <tr v-else-if="!vehicleList.length">
                                    <td colspan="8">
                                        <div class="oxv-empty">
                                            <div class="oxv-empty-ico"><i class="ti ti-truck-off"></i></div>
                                            <h6>No vehicles found</h6>
                                            <p class="mb-0">Try another plate, type, or fuel.</p>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in vehicleList" :key="data.id">
                                    <td class="oxv-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <div class="oxv-vehicle">
                                            <span class="oxv-mark" :style="{ '--c': data.vehicle_type === 'Van' ? '#6a2fc9' : '#1f8de8' }">
                                                <i :class="data.vehicle_type === 'Van' ? 'ti ti-car' : 'ti ti-truck'"></i>
                                            </span>
                                            <div>
                                                <div class="oxv-name">@{{ data.vehicle_name }}</div>
                                                <span class="oxv-code" v-if="data.vehicle_code">
                                                    <i class="ti ti-hash"></i>@{{ data.vehicle_code }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="oxv-plate">@{{ data.vehicle_plate_no || '—' }}</span></td>
                                    <td>
                                        <span class="oxv-chip" :class="typeClass(data.vehicle_type)">@{{ data.vehicle_type || '—' }}</span>
                                    </td>
                                    <td><span class="oxv-chip"><i class="ti ti-gas-station"></i>@{{ data.fuel_type || '—' }}</span></td>
                                    <td>
                                        <span class="oxv-made" v-if="madeOn(data.manufacture_date)">
                                            <i class="ti ti-calendar"></i>@{{ madeOn(data.manufacture_date) }}
                                        </span>
                                        <span v-else class="text-muted">—</span>
                                    </td>
                                    <td>
                                        <span class="oxv-status" :class="data.status == 1 ? 'on' : 'off'">
                                            @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="oxv-row-actions">
                                            <button type="button" class="oxv-icon-btn" title="Edit" @click="showEditVehicleModal(data)">
                                                <i class="ti ti-edit"></i>
                                            </button>
                                            <button type="button" class="oxv-icon-btn danger" title="Delete" @click="deleteItem(data)">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="oxv-cards">
                        <div class="oxv-empty" v-if="!loading && !vehicleList.length">
                            <div class="oxv-empty-ico"><i class="ti ti-truck-off"></i></div>
                            <h6>No vehicles found</h6>
                        </div>
                        <div class="oxv-card" v-else v-for="data in vehicleList" :key="'c' + data.id">
                            <div class="oxv-card-top">
                                <div class="oxv-vehicle">
                                    <span class="oxv-mark" :style="{ '--c': data.vehicle_type === 'Van' ? '#6a2fc9' : '#1f8de8' }">
                                        <i :class="data.vehicle_type === 'Van' ? 'ti ti-car' : 'ti ti-truck'"></i>
                                    </span>
                                    <div>
                                        <div class="oxv-name">@{{ data.vehicle_name }}</div>
                                        <span class="oxv-code">@{{ data.vehicle_code }}</span>
                                    </div>
                                </div>
                                <span class="oxv-status" :class="data.status == 1 ? 'on' : 'off'">
                                    @{{ data.status == 1 ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="oxv-card-meta">
                                <span class="oxv-plate">@{{ data.vehicle_plate_no || '—' }}</span>
                                <span class="oxv-chip">@{{ data.vehicle_type || '—' }}</span>
                                <span class="oxv-chip">@{{ data.fuel_type || '—' }}</span>
                            </div>
                            <div class="oxv-row-actions">
                                <button type="button" class="oxv-btn oxv-btn-light" @click="showEditVehicleModal(data)">
                                    <i class="ti ti-edit"></i>Edit
                                </button>
                                <button type="button" class="oxv-btn oxv-btn-light" @click="deleteItem(data)">
                                    <i class="ti ti-trash"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="oxv-foot" v-if="pagination.total">
                        <div class="oxv-foot-info">
                            <span>Showing <b>@{{ pagination.from || 0 }}</b>–<b>@{{ pagination.to || 0 }}</b> of <b>@{{ pagination.total }}</b></span>
                            <select v-model.number="pagination.per_page" @change="getVehicleList(1)">
                                <option :value="10">10 / page</option>
                                <option :value="25">25 / page</option>
                                <option :value="50">50 / page</option>
                                <option :value="100">100 / page</option>
                            </select>
                        </div>
                        <ul class="oxv-pager">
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

        <div class="modal fade oxm" id="add_vehicle" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="oxm-head">
                        <span class="oxm-head-ico"><i class="ti ti-truck"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>@{{ id ? 'Update this vehicle.' : 'Add a truck or van to the fleet.' }}</p>
                        </div>
                        <button type="button" class="oxm-close" data-bs-dismiss="modal" aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxm-body">
                            <div class="oxm-sec">
                                <div class="oxm-field">
                                    <label>Vehicle type <span class="req">*</span></label>
                                    <div class="oxv-choices">
                                        <label :class="{ active: vehicle_type === '{{ config('constants.TRUCK') }}' }">
                                            <input type="radio" name="vehicle_type" value="{{ config('constants.TRUCK') }}" v-model="vehicle_type">
                                            <i class="ti ti-truck"></i>Truck
                                        </label>
                                        <label :class="{ active: vehicle_type === '{{ config('constants.VAN') }}' }">
                                            <input type="radio" name="vehicle_type" value="{{ config('constants.VAN') }}" v-model="vehicle_type">
                                            <i class="ti ti-car"></i>Van
                                        </label>
                                    </div>
                                    <span v-if="err('vehicle_type')" class="oxm-err">@{{ err('vehicle_type') }}</span>
                                    <p class="oxm-err" v-if="errors.has('vehicle_type')">@{{ errors.first('vehicle_type') }}</p>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Vehicle name <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-id"></i>
                                                <input type="text" class="form-control" name="vehicle_name" v-model="vehicle_name"
                                                    placeholder="Vehicle name" v-validate.initial="vehicle_name" data-rules="required">
                                            </div>
                                            <span v-if="err('vehicle_name')" class="oxm-err">@{{ err('vehicle_name') }}</span>
                                            <p class="oxm-err" v-if="errors.has('vehicle_name')">@{{ errors.first('vehicle_name') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Plate number <span class="req">*</span></label>
                                            <div class="oxm-input">
                                                <i class="ti ti-id-badge-2"></i>
                                                <input type="text" class="form-control" name="vehicle_plate_no" v-model="vehicle_plate_no"
                                                    placeholder="Plate number" v-validate.initial="vehicle_plate_no" data-rules="required">
                                            </div>
                                            <span v-if="err('vehicle_plate_no')" class="oxm-err">@{{ err('vehicle_plate_no') }}</span>
                                            <p class="oxm-err" v-if="errors.has('vehicle_plate_no')">@{{ errors.first('vehicle_plate_no') }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Date of manufacture</label>
                                            <div class="oxm-input">
                                                <i class="ti ti-calendar"></i>
                                                <input type="date" class="form-control" name="manufacture_date"
                                                    v-model="manufacture_date" :max="todayDate">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Fuel</label>
                                            <div class="oxv-choices">
                                                <label :class="{ active: fuel_type === '{{ config('constants.DIESEL') }}' }">
                                                    <input type="radio" value="{{ config('constants.DIESEL') }}" v-model="fuel_type">Diesel
                                                </label>
                                                <label :class="{ active: fuel_type === '{{ config('constants.PETROL') }}' }">
                                                    <input type="radio" value="{{ config('constants.PETROL') }}" v-model="fuel_type">Petrol
                                                </label>
                                                <label :class="{ active: fuel_type === '{{ config('constants.HYBRID') }}' }">
                                                    <input type="radio" value="{{ config('constants.HYBRID') }}" v-model="fuel_type">Hybrid
                                                </label>
                                                <label :class="{ active: fuel_type === '{{ config('constants.ELECTRICAL') }}' }">
                                                    <input type="radio" value="{{ config('constants.ELECTRICAL') }}" v-model="fuel_type">Electric
                                                </label>
                                            </div>
                                            <span v-if="err('fuel_type')" class="oxm-err">@{{ err('fuel_type') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="oxm-field">
                                            <label>Status</label>
                                            <div class="oxm-status">
                                                <input type="radio" id="add-active" name="status" value="1" v-model="status">
                                                <label for="add-active" class="on"><i class="ti ti-circle-check"></i>Active</label>
                                                <input type="radio" id="add-inactive" name="status" value="0" v-model="status">
                                                <label for="add-inactive" class="off"><i class="ti ti-circle-x"></i>Inactive</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="oxm-foot">
                            <button type="button" class="oxm-btn oxm-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxm-btn oxm-btn-primary" :disabled="submit_button_flag">
                                @{{ modelBtn }}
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
                loading: true,
                base_url: "{{ url('/') }}",
                vehicle_plate_no: '',
                fuel_type: '{{ config('constants.DIESEL') }}',
                vehicle_type: '{{ config('constants.TRUCK') }}',
                vehicle_name: '',
                manufacture_date: '',
                vehicleList: [],
                status: '1',
                user_id: '',
                modelBtn: '',
                modelHeading: '',
                id: '',
                formSubmitted: false,
                submit_button_flag: false,
                search: '',
                searchTimer: null,
                filter_vehicle_type: '',
                filter_fuel_type: '',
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
            },
            computed: {
                isActived: function() {
                    return this.pagination.current_page;
                },
                todayDate: function() {
                    return new Date().toISOString().split('T')[0];
                },
                pageActiveCount: function() {
                    return (this.vehicleList || []).filter(function(row) {
                        return row.status == 1;
                    }).length;
                },
                pageInactiveCount: function() {
                    return (this.vehicleList || []).filter(function(row) {
                        return row.status != 1;
                    }).length;
                },
                hasFilters: function() {
                    return this.search !== '' || this.filter_vehicle_type !== '' || this.filter_fuel_type !== '' || this.status_filter !== '';
                },
                pagesNumber: function() {
                    if (!this.pagination.to) return [];
                    var from = this.pagination.current_page - this.offset;
                    if (from < 1) from = 1;
                    var to = from + (this.offset * 2);
                    if (to >= this.pagination.last_page) to = this.pagination.last_page;
                    var pagesArray = [];
                    while (from <= to) {
                        pagesArray.push(from);
                        from++;
                    }
                    return pagesArray;
                }
            },
            methods: {
                typeClass: function(type) {
                    return String(type || '').toLowerCase();
                },
                madeOn: function(value) {
                    if (!value) return '';
                    return String(value).substring(0, 10);
                },
                rowNumber: function(index) {
                    return (this.pagination.from || 1) + index;
                },
                err: function(field) {
                    var value = this.formErrors[field];
                    if (!value) return '';
                    return Array.isArray(value) ? value[0] : value;
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    var self = this;
                    this.searchTimer = setTimeout(function() {
                        self.getVehicleList(1);
                    }, 350);
                },
                setType: function(type) {
                    if (this.filter_vehicle_type === type) return;
                    this.filter_vehicle_type = type;
                    this.getVehicleList(1);
                },
                setStatus: function(value) {
                    if (this.status_filter === value) return;
                    this.status_filter = value;
                    this.getVehicleList(1);
                },
                resetFilters: function() {
                    this.search = '';
                    this.filter_vehicle_type = '';
                    this.filter_fuel_type = '';
                    this.status_filter = '';
                    this.getVehicleList(1);
                },
                changePage: function(page) {
                    this.getVehicleList(page);
                },
                validateBeforeSubmit: function() {
                    this.$validator.validateAll();
                    if (this.manufacture_date && this.manufacture_date > this.todayDate) {
                        Vue.$toast.error('Manufacture date cannot be in the future', 'Error Alert');
                        return;
                    }
                    if (!this.errors.any()) this.createVehicle();
                },
                createVehicle: function() {
                    var formData = new FormData();
                    formData.append('vehicle_plate_no', this.vehicle_plate_no);
                    formData.append('fuel_type', this.fuel_type);
                    formData.append('vehicle_type', this.vehicle_type);
                    formData.append('vehicle_name', this.vehicle_name);
                    formData.append('manufacture_date', this.manufacture_date);
                    formData.append('status', this.status);
                    formData.append('id', this.id);
                    formData.append('user_id', this.user_id);
                    this.submit_button_flag = true;

                    var request;
                    if (this.id > 0) {
                        formData.append('_method', 'put');
                        request = axios.post('/api/vehicle/update', formData);
                    } else {
                        request = axios.post('/api/vehicle/store', formData);
                    }

                    request.then(response => {
                        this.showAPIResponse(response);
                    }).catch(error => {
                        this.submit_button_flag = false;
                        this.formErrors = (error.response && error.response.data && error.response.data.errors) || {};
                        var message = error.response && error.response.data && error.response.data.message;
                        if (message) Vue.$toast.error(message, 'Error Alert');
                    });
                },
                showAPIResponse: function(response) {
                    if (response.data.code == 0) {
                        Vue.$toast.success(response.data.message, 'Success Alert');
                        this.submit_button_flag = false;
                        this.formSubmitted = true;
                        this.formErrors = {};
                        this.getVehicleList(this.pagination.current_page || 1);
                        this.resetForm();
                        $('#add_vehicle').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        this.submit_button_flag = false;
                    }
                },
                showEditVehicleModal: function(data) {
                    if (data && data.id > 0) {
                        this.vehicle_plate_no = data.vehicle_plate_no || '';
                        this.fuel_type = data.fuel_type || '{{ config('constants.DIESEL') }}';
                        this.vehicle_name = data.vehicle_name || '';
                        this.vehicle_type = data.vehicle_type || '{{ config('constants.TRUCK') }}';
                        this.manufacture_date = this.madeOn(data.manufacture_date);
                        this.id = data.id;
                        this.status = data.status == 1 ? '1' : '0';
                        this.formSubmitted = false;
                        this.formErrors = {};
                        this.modelHeading = 'Edit Vehicle';
                        this.modelBtn = 'Update';
                        $('#add_vehicle').modal('show');
                    } else {
                        this.resetForm();
                        this.modelHeading = 'Add Vehicle';
                        this.modelBtn = 'Create';
                        this.submit_button_flag = false;
                        $('#add_vehicle').modal('show');
                    }
                },
                getVehicleList: function(page) {
                    if (typeof page !== 'number') page = 1;
                    this.loading = true;
                    axios.get('/api/vehicle/list', {
                        params: {
                            page: page,
                            page_length: this.pagination.per_page,
                            search: this.search,
                            vehicle_type: this.filter_vehicle_type,
                            fuel_type: this.filter_fuel_type,
                            status: this.status_filter
                        }
                    }).then(response => {
                        var payload = response.data.data || {};
                        this.vehicleList = payload.vehicles || [];
                        if (payload.pagination) this.pagination = payload.pagination;
                        this.loading = false;
                    }).catch(() => {
                        this.loading = false;
                    });
                },
                deleteItem: function(data) {
                    Swal.fire({
                        title: 'Delete ' + (data.vehicle_name || data.vehicle_code) + '?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#c2185b',
                        cancelButtonColor: '#6b7f99',
                        confirmButtonText: 'Yes, delete it'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete('/api/delete/vehicle', {
                                data: { id: data.id, user_id: this.user_id }
                            }).then(response => {
                                this.showAPIResponse(response);
                            }).catch(error => {
                                var message = 'Something went wrong.';
                                if (error.response && error.response.data && error.response.data.message) {
                                    message = error.response.data.message;
                                }
                                Vue.$toast.error(message, 'Error Alert');
                            });
                        }
                    });
                },
                getLoggedUserInfo: function() {
                    var userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    var user = JSON.parse(userJson);
                    this.user_id = user.data.id;
                    $('#user_name').text(user.data.name || 'Unknown');
                    if (user.data.user_type === 'superadmin') $('#user_type').text('Super Admin');
                    var userImage = user.data.user_image;
                    var src = userImage ? this.base_url + '/storage/' + userImage :
                        'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', src);
                    $('#user_image_header').attr('src', src);
                },
                resetForm: function() {
                    this.vehicle_name = '';
                    this.vehicle_type = '{{ config('constants.TRUCK') }}';
                    this.vehicle_plate_no = '';
                    this.fuel_type = '{{ config('constants.DIESEL') }}';
                    this.manufacture_date = '';
                    this.status = '1';
                    this.id = '';
                    this.formSubmitted = false;
                    this.formErrors = {};
                    if (this.errors && this.errors.clear) this.errors.clear();
                }
            },
            mounted: function() {
                this.getLoggedUserInfo();
                this.getVehicleList();
                $('#add_vehicle').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            }
        });
    </script>
@endsection
