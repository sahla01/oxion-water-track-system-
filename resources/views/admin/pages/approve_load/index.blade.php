@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    {{-- Page-only tweaks (oxv-). Must stay outside #app: Vue drops <style> tags inside its root. --}}
    <style>
        .oxv .oxo-filter-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr)) auto;
        }

        .oxv .oxo-stat {
            cursor: pointer;
            transition: transform .15s, box-shadow .15s, border-color .15s;
        }

        .oxv .oxo-stat:hover {
            transform: translateY(-2px);
        }

        .oxv .oxo-stat.on {
            border-color: var(--c);
            box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 18%, transparent);
        }

        .oxv .oxo-seg .n {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            margin-left: 5px;
            border-radius: 999px;
            font-size: 10.5px;
            font-weight: 800;
            background: rgba(20, 35, 58, .08);
        }

        .oxv .oxo-seg .active .n {
            background: rgba(255, 255, 255, .25);
        }

        .oxv-link {
            border: 0;
            background: none;
            padding: 0;
            text-align: left;
        }

        .oxv-link:hover b {
            text-decoration: underline;
        }

        .oxv-sub {
            display: block;
            font-size: 11.5px;
            color: var(--oxo-muted);
            font-weight: 500;
        }

        .oxv-veh {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .oxv-veh .ic {
            width: 28px;
            height: 28px;
            flex: 0 0 auto;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #0891b2;
            background: #e3f6fa;
        }

        .oxv-veh b {
            display: block;
            font-size: 13px;
            color: var(--oxo-ink);
            line-height: 1.2;
        }

        .oxv-utype {
            display: inline-block;
            margin-top: 1px;
            padding: 0 6px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 700;
            color: #6a2fc9;
            background: #f3edff;
        }

        .oxv-state {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
            white-space: nowrap;
            color: #5b6b82;
            background: #eef2f7;
        }

        .oxv-state i {
            font-size: 13px;
        }

        .oxv-state.active {
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxv-state.requested {
            color: #c2410c;
            background: #fff1e6;
        }

        .oxv-state.closing {
            color: #6a2fc9;
            background: #f3edff;
        }

        .oxv-state.closed {
            color: #1f8de8;
            background: #e8f3fd;
        }

        .oxv-state.rejected {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxv-flags {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 4px;
        }

        .oxv-flag {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 1px 7px;
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 700;
            color: #b45309;
            background: #fff6e0;
            animation: oxvPulse 1.8s ease-in-out infinite;
        }

        .oxv-flag.ret {
            color: #be185d;
            background: #ffe9f2;
        }

        @keyframes oxvPulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(245, 158, 11, 0);
            }

            50% {
                box-shadow: 0 0 0 3px rgba(245, 158, 11, .18);
            }
        }

        .oxv-items b {
            display: block;
            font-size: 13px;
            color: var(--oxo-ink);
        }

        .oxv-acts {
            display: inline-flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 5px;
        }

        .oxv-act {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            height: 28px;
            padding: 0 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid;
            background: #fff;
            white-space: nowrap;
            transition: all .15s;
        }

        .oxv-act.ok {
            color: #0f9d63;
            border-color: rgba(15, 157, 99, .35);
            background: #f0fbf6;
        }

        .oxv-act.ok:hover {
            color: #fff;
            background: #0f9d63;
        }

        .oxv-act.no {
            color: #e11d48;
            border-color: rgba(225, 29, 72, .3);
            background: #fff5f7;
        }

        .oxv-act.no:hover {
            color: #fff;
            background: #e11d48;
        }

        .oxv-act.warn {
            color: #b45309;
            border-color: rgba(245, 158, 11, .4);
            background: #fffaeb;
        }

        .oxv-act.warn:hover {
            color: #fff;
            background: #f59e0b;
        }

        .oxv-act.blue {
            color: #1f8de8;
            border-color: rgba(31, 141, 232, .35);
            background: #eef6ff;
        }

        .oxv-act.blue:hover {
            color: #fff;
            background: #1f8de8;
        }

        .oxv-act.view {
            width: 28px;
            padding: 0;
            justify-content: center;
            color: #4a5d78;
            border-color: #e3eaf3;
        }

        .oxv-act.view:hover {
            color: #c2185b;
            border-color: rgba(194, 24, 91, .35);
            background: #fff4f8;
        }

        .oxv .oxo-card .oxv-acts {
            justify-content: flex-start;
        }

        @media (max-width: 1199.98px) {
            .oxv .oxo-filter-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 767.98px) {
            .oxv .oxo-seg {
                overflow-x: auto;
                max-width: 100%;
            }
        }

        /* ---------- Load products modal (oxvp-) ---------- */
        .oxvp-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-left: auto;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            white-space: nowrap;
            background: #fff;
            color: #5b6b82;
            flex: 0 0 auto;
        }

        .oxvp-pill+.x {
            margin-left: 8px !important;
        }

        .oxvp-pill.active {
            color: #0f9d63;
        }

        .oxvp-pill.requested {
            color: #c2410c;
        }

        .oxvp-pill.closing {
            color: #6a2fc9;
        }

        .oxvp-pill.closed {
            color: #1f8de8;
        }

        .oxvp-pill.rejected {
            color: #e11d48;
        }

        .oxvp-unit {
            font-size: 11px;
            font-weight: 600;
            color: var(--oxo-muted);
        }

        .oxvp-dates {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 10px;
        }

        .oxvp-dates span {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 9px;
            border-radius: 8px;
            font-size: 11.5px;
            color: var(--oxo-muted);
            background: #fff;
            border: 1px solid var(--oxo-border);
        }

        .oxvp-dates i {
            font-size: 14px;
            color: #a0afc2;
        }

        .oxvp-dates b {
            color: var(--oxo-ink);
            font-weight: 700;
        }

        .oxvp-legend {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            color: var(--oxo-muted);
        }

        .oxvp-legend i {
            width: 8px;
            height: 8px;
            border-radius: 3px;
            display: inline-block;
        }

        .oxvp-legend i.sold {
            background: #0f9d63;
        }

        .oxvp-legend i.left {
            margin-left: 6px;
            background: #dbeafe;
        }

        .oxvp-list {
            display: grid;
            gap: 6px;
        }

        .oxvp-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 64px 64px 64px;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 11px;
            background: #fbfcfe;
            border: 1px solid var(--oxo-border);
        }

        .oxvp-name b {
            display: block;
            font-size: 13px;
            color: var(--oxo-ink);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .oxvp-bar {
            height: 6px;
            margin-top: 6px;
            border-radius: 6px;
            background: #dbeafe;
            overflow: hidden;
        }

        .oxvp-bar span {
            display: block;
            height: 100%;
            border-radius: 6px;
            background: linear-gradient(90deg, #0b7a4d, #0f9d63);
        }

        .oxvp-num {
            text-align: right;
            line-height: 1.2;
        }

        .oxvp-num small {
            display: block;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--oxo-muted);
        }

        .oxvp-num b {
            font-size: 14px;
            color: var(--oxo-ink);
        }

        .oxvp-num.sold b {
            color: #0f9d63;
        }

        .oxvp-num.left b {
            color: #1f8de8;
        }

        @media (max-width: 575.98px) {
            .oxvp-row {
                grid-template-columns: repeat(3, 1fr);
            }

            .oxvp-name {
                grid-column: span 3;
            }

            .oxvp-num {
                text-align: left;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo oxv">

                <!-- Page Header -->
                <div class="page-header">
                    <h4 class="page-title">Vehicle Load</h4>
                    <p class="oxo-sub">Approve load requests, re-stock and returns, and close each salesman's day.</p>
                </div>

                <!-- State cards (click to filter) -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#f59e0b" :class="{ on: state === 'action' }"
                        @click="setState(state === 'action' ? '' : 'action')" title="Show loads waiting on you">
                        <span class="oxo-stat-ico"><i class="ti ti-bell-ringing"></i></span>
                        <div><span>Needs action</span><b>@{{ stateCounts.action || 0 }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:50ms"
                        :class="{ on: state === 'active' }" @click="setState(state === 'active' ? '' : 'active')">
                        <span class="oxo-stat-ico"><i class="ti ti-truck-delivery"></i></span>
                        <div><span>On the road</span><b>@{{ stateCounts.active || 0 }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:100ms"
                        :class="{ on: state === 'closing' }" @click="setState(state === 'closing' ? '' : 'closing')">
                        <span class="oxo-stat-ico"><i class="ti ti-door-exit"></i></span>
                        <div><span>Closing requested</span><b>@{{ stateCounts.closing || 0 }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8;animation-delay:150ms"
                        :class="{ on: state === 'closed' }" @click="setState(state === 'closed' ? '' : 'closed')">
                        <span class="oxo-stat-ico"><i class="ti ti-lock-check"></i></span>
                        <div><span>Closed</span><b>@{{ (stateCounts.closed || 0).toLocaleString() }}</b></div>
                    </div>
                </div>

                <!-- List -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search load code, salesman, vehicle or plate..."
                                v-model="search" @input="onSearchInput" autocomplete="off" spellcheck="false">
                            <button type="button" class="clear" v-if="search" @click="search = ''; getLoadList(1)"
                                aria-label="Clear search"><i class="ti ti-x"></i></button>
                        </div>

                        <div class="oxo-seg" role="tablist" aria-label="Load status">
                            <button type="button" v-for="s in stateTabs" :key="'st' + s.key"
                                :class="{ active: state === s.key }" @click="setState(s.key)">
                                <i v-if="s.icon" :class="'ti ' + s.icon"></i>@{{ s.label }}<span
                                    class="n">@{{ stateCounts[s.key || 'all'] || 0 }}</span>
                            </button>
                        </div>

                        <button type="button" class="oxo-filter-btn" :class="{ on: showFilters }"
                            @click="showFilters = !showFilters">
                            <i class="ti ti-adjustments-horizontal"></i>Filters
                            <span class="cnt" v-if="activeFilterCount">@{{ activeFilterCount }}</span>
                        </button>

                        <div class="oxo-toolbar-end">
                            <span>Rows</span>
                            <select v-model="page_length" @change="getLoadList(1)" aria-label="Rows per page">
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
                            <span>Load date:</span>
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
                                <label>Salesman</label>
                                <select class="form-select" v-model="filters.salesman_id">
                                    <option value="">Anyone</option>
                                    <option v-for="u in salesmenList" :key="'sm' + u.id" :value="u.id">
                                        @{{ u.name }}</option>
                                </select>
                            </div>
                            <div>
                                <label>Vehicle</label>
                                <select class="form-select" v-model="filters.vehicle_id">
                                    <option value="">Any vehicle</option>
                                    <option v-for="v in vehiclesList" :key="'vh' + v.id" :value="v.id">
                                        @{{ v.vehicle_name + (v.vehicle_plate_no ? ' · ' + v.vehicle_plate_no : '') }}</option>
                                </select>
                            </div>
                            <div class="oxo-filter-actions">
                                <button type="button" class="oxo-btn oxo-btn-light" @click="resetFilters"><i
                                        class="ti ti-reload"></i>Reset</button>
                                <button type="button" class="oxo-btn oxo-btn-primary" @click="getLoadList(1)"><i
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
                        <table class="oxo-table" id="lead_tag_list">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Load</th>
                                    <th>Salesman</th>
                                    <th>Vehicle</th>
                                    <th>Loaded</th>
                                    <th>Status</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template v-if="loading && !loadList.length">
                                    <tr v-for="n in 8" :key="'sk' + n">
                                        <td colspan="7">
                                            <div class="oxo-skel"></div>
                                        </td>
                                    </tr>
                                </template>
                                <tr v-else-if="!loadList || !loadList.length">
                                    <td colspan="7">
                                        <div class="oxo-empty"><i class="ti ti-truck-off"></i>No vehicle loads found
                                        </div>
                                    </td>
                                </tr>
                                <tr v-else v-for="(data, index) in loadList" :key="data.id"
                                    :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                    <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                    <td>
                                        <button type="button" class="oxo-order oxv-link"
                                            @click="showApproveLoadListModal(data)">
                                            <b>@{{ data.v_stock_code }}</b>
                                            <small>@{{ formatDateTime(data.created_at) }}</small>
                                        </button>
                                    </td>
                                    <td>
                                        <div class="oxo-cust">
                                            <span class="av"
                                                :style="{ '--c': avatarColor(userName(data)) }">@{{ initials(userName(data)) }}</span>
                                            <div style="min-width:0">
                                                <span>@{{ userName(data) }}</span>
                                                <span class="oxv-utype d-table"
                                                    v-if="data.user && data.user.user_type === 'outside_salesman'">Outside</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="oxv-veh">
                                            <span class="ic"><i class="ti ti-truck"></i></span>
                                            <div>
                                                <b>@{{ data.vehicle ? data.vehicle.vehicle_name : 'N/A' }}</b>
                                                <small class="oxv-sub"
                                                    v-if="data.vehicle && data.vehicle.vehicle_plate_no">@{{ data.vehicle.vehicle_plate_no }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="oxv-items">
                                        <b>@{{ loadedQty(data).toLocaleString() }} pcs</b>
                                        <small class="oxv-sub">@{{ (data.vehicle_load_stock_items || []).length }}
                                            product(s)</small>
                                    </td>
                                    <td>
                                        <span class="oxv-state" :class="loadState(data)">
                                            <i :class="'ti ' + stateMeta(loadState(data)).icon"></i>@{{ stateMeta(loadState(data)).label }}
                                        </span>
                                        <div class="oxv-flags"
                                            v-if="loadState(data) === 'active' && (data.is_re_requested || data.is_return_requested)">
                                            <span class="oxv-flag" v-if="data.is_re_requested"><i
                                                    class="ti ti-package-import"></i>Re-stock request</span>
                                            <span class="oxv-flag ret" v-if="data.is_return_requested"><i
                                                    class="ti ti-package-export"></i>Return request</span>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <div class="oxv-acts">
                                            <button type="button" class="oxv-act ok" v-if="data.load_status === 'requested'"
                                                @click="showApproveLoadInitialModal(data)"><i
                                                    class="ti ti-check"></i>Approve</button>
                                            <button type="button" class="oxv-act no" v-if="data.load_status === 'requested'"
                                                @click="rejectItem(data, index)"><i class="ti ti-x"></i>Reject</button>
                                            <button type="button" class="oxv-act ok"
                                                v-if="data.is_re_requested === true && data.load_status === 'approved' && data.day_status === 'started'"
                                                @click="showApproveReStockLoadListModal(data)"
                                                title="View re-stock items"><i class="ti ti-package-import"></i>Re-stock</button>
                                            <button type="button" class="oxv-act warn"
                                                v-if="data.is_return_requested === true && data.load_status === 'approved' && data.day_status === 'started'"
                                                @click="showApproveReturnStockLoadListModal(data)"
                                                title="Approve return stock"><i class="ti ti-rotate-2"></i>Approve
                                                return</button>
                                            <button type="button" class="oxv-act blue"
                                                v-if="data.day_status === 'closing_requested'"
                                                @click="showReturnLoadModal(data)" title="Return load"><i
                                                    class="ti ti-arrow-back"></i>Return load</button>
                                            <button type="button" class="oxv-act view"
                                                @click="showApproveLoadListModal(data)" title="View items"
                                                aria-label="View items"><i class="ti ti-eye"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile cards -->
                    <div class="oxo-cards">
                        <div class="oxo-empty" v-if="!loading && (!loadList || !loadList.length)">
                            <i class="ti ti-truck-off"></i>No vehicle loads found
                        </div>
                        <div class="oxo-card" v-for="(data, index) in loadList" :key="'m' + data.id"
                            :style="{ animationDelay: (index * 20) + 'ms' }">
                            <div class="oxo-card-top">
                                <div class="oxo-order">
                                    <b>@{{ data.v_stock_code }}</b>
                                    <small>@{{ userName(data) }} ·
                                        @{{ data.vehicle ? data.vehicle.vehicle_name : 'N/A' }}</small>
                                    <small>@{{ formatDateTime(data.created_at) }}</small>
                                </div>
                                <span class="oxv-state" :class="loadState(data)">@{{ stateMeta(loadState(data)).label }}</span>
                            </div>
                            <div class="oxv-flags"
                                v-if="loadState(data) === 'active' && (data.is_re_requested || data.is_return_requested)">
                                <span class="oxv-flag" v-if="data.is_re_requested">Re-stock request</span>
                                <span class="oxv-flag ret" v-if="data.is_return_requested">Return request</span>
                            </div>
                            <div class="oxv-acts">
                                <button type="button" class="oxv-act ok" v-if="data.load_status === 'requested'"
                                    @click="showApproveLoadInitialModal(data)"><i class="ti ti-check"></i>Approve</button>
                                <button type="button" class="oxv-act no" v-if="data.load_status === 'requested'"
                                    @click="rejectItem(data, index)"><i class="ti ti-x"></i>Reject</button>
                                <button type="button" class="oxv-act ok"
                                    v-if="data.is_re_requested === true && data.load_status === 'approved' && data.day_status === 'started'"
                                    @click="showApproveReStockLoadListModal(data)"><i
                                        class="ti ti-package-import"></i>Re-stock</button>
                                <button type="button" class="oxv-act warn"
                                    v-if="data.is_return_requested === true && data.load_status === 'approved' && data.day_status === 'started'"
                                    @click="showApproveReturnStockLoadListModal(data)"><i
                                        class="ti ti-rotate-2"></i>Approve return</button>
                                <button type="button" class="oxv-act blue" v-if="data.day_status === 'closing_requested'"
                                    @click="showReturnLoadModal(data)"><i class="ti ti-arrow-back"></i>Return
                                    load</button>
                                <button type="button" class="oxv-act view" @click="showApproveLoadListModal(data)"
                                    aria-label="View items"><i class="ti ti-eye"></i></button>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="oxo-foot" v-if="pagination.total">
                        <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                            <b>@{{ pagination.total }}</b> loads</span>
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

        <!-- Load products modal -->
        <div class="modal fade oxo-modal oxvp" id="approve_load" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:680px">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-truck-loading"></i></span>
                        <div style="min-width:0">
                            <h5>Load @{{ selectedApproveLoad ? selectedApproveLoad.v_stock_code : '' }}</h5>
                            <p class="text-truncate" v-if="selectedApproveLoad">
                                @{{ userName(selectedApproveLoad) }} ·
                                @{{ selectedApproveLoad.vehicle ? selectedApproveLoad.vehicle.vehicle_name : 'N/A' }}<template
                                    v-if="selectedApproveLoad.vehicle && selectedApproveLoad.vehicle.vehicle_plate_no">
                                    (@{{ selectedApproveLoad.vehicle.vehicle_plate_no }})</template>
                            </p>
                        </div>
                        <span class="oxvp-pill" v-if="selectedApproveLoad" :class="loadState(selectedApproveLoad)">
                            <i :class="'ti ' + stateMeta(loadState(selectedApproveLoad)).icon"></i>@{{ stateMeta(loadState(selectedApproveLoad)).label }}
                        </span>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>

                    <div class="oxo-mbody" v-if="selectedApproveLoad">
                        <!-- Totals -->
                        <div class="oxo-totals mb-2">
                            <div class="oxo-total"><small>Loaded</small><b>@{{ loadedQty(selectedApproveLoad).toLocaleString() }}
                                    <span class="oxvp-unit">pcs</span></b></div>
                            <div class="oxo-total paid"><small>Sold / used</small><b>@{{ usedQty(selectedApproveLoad).toLocaleString() }}
                                    <span class="oxvp-unit">pcs</span></b></div>
                            <div class="oxo-total"><small>Remaining</small><b
                                    style="color:#1f8de8">@{{ availableQty(selectedApproveLoad).toLocaleString() }}
                                    <span class="oxvp-unit">pcs</span></b></div>
                        </div>

                        <!-- Timeline -->
                        <div class="oxvp-dates">
                            <span><i class="ti ti-calendar-plus"></i>Requested
                                <b>@{{ formatDateTime(selectedApproveLoad.created_at) }}</b></span>
                            <span v-if="selectedApproveLoad.approved_date"><i class="ti ti-circle-check"></i>Approved
                                <b>@{{ formatDateTime(selectedApproveLoad.approved_date) }}</b></span>
                            <span v-if="selectedApproveLoad.closing_req_date"><i class="ti ti-door-exit"></i>Closing
                                req. <b>@{{ formatDateTime(selectedApproveLoad.closing_req_date) }}</b></span>
                            <span v-if="selectedApproveLoad.closing_date"><i class="ti ti-lock-check"></i>Closed
                                <b>@{{ formatDateTime(selectedApproveLoad.closing_date) }}</b></span>
                        </div>

                        <!-- Pending requests -->
                        <div class="oxv-flags mb-2"
                            v-if="loadState(selectedApproveLoad) === 'active' && (selectedApproveLoad.is_re_requested || selectedApproveLoad.is_return_requested)">
                            <span class="oxv-flag" v-if="selectedApproveLoad.is_re_requested"><i
                                    class="ti ti-package-import"></i>Re-stock request waiting</span>
                            <span class="oxv-flag ret" v-if="selectedApproveLoad.is_return_requested"><i
                                    class="ti ti-package-export"></i>Return request waiting</span>
                        </div>

                        <!-- Products -->
                        <div class="oxo-box mb-0" style="--c:#1f8de8">
                            <div class="oxo-box-head">
                                <h6><i class="ti ti-package"></i>Products
                                    (@{{ (selectedApproveLoad.vehicle_load_stock_items || []).length }})</h6>
                                <span class="oxvp-legend"><i class="sold"></i>Sold <i class="left"></i>Remaining</span>
                            </div>

                            <div class="oxvp-list" v-if="(selectedApproveLoad.vehicle_load_stock_items || []).length">
                                <div class="oxvp-row" v-for="item in selectedApproveLoad.vehicle_load_stock_items"
                                    :key="item.id">
                                    <div class="oxvp-name">
                                        <b>@{{ item.product && item.product.product_name ? item.product.product_name : 'N/A' }}</b>
                                        <div class="oxvp-bar" :title="soldPct(item) + '% sold'">
                                            <span :style="{ width: soldPct(item) + '%' }"></span>
                                        </div>
                                    </div>
                                    <div class="oxvp-num"><small>Loaded</small><b>@{{ item.total_qty || 0 }}</b></div>
                                    <div class="oxvp-num sold"><small>Sold</small><b>@{{ Math.max(0, (parseInt(item.total_qty) || 0) - (parseInt(item.available_qty) || 0)) }}</b>
                                    </div>
                                    <div class="oxvp-num left"><small>Left</small><b>@{{ item.available_qty || 0 }}</b></div>
                                </div>
                            </div>
                            <div class="oxo-empty py-3" v-else><i class="ti ti-package-off"></i>No products on this load
                            </div>
                        </div>
                    </div>
                    <div class="oxo-mbody" v-else>
                        <p class="text-muted mb-0">No data available.</p>
                    </div>

                    <div class="oxo-mfoot">
                        <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Load products modal -->


        <div class="modal fade" id="approve_load_re_stock" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Products</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body overflow-hidden">
                            <template v-if="selectedApproveLoad">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Requested Qty</th>
                                            <th>Approved Qty</th>
                                            <th v-if="selectedApproveLoad.user.user_type=='outside_salesman'">Selling Price
                                            </th>
                                            <th v-if="selectedApproveLoad.user.user_type=='outside_salesman'">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in selectedApproveLoad.re_requested_stock_items"
                                            :key="item.id">
                                            <td>@{{ (item.product && item.product.product_name) ? item.product.product_name: 'N/A' }}</td>
                                            <td>@{{ item.requested_qty }}</td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm"
                                                    v-model="approvedQuantities[item.id]" :min="0"
                                                    :max="item.requested_qty" style="width: 100px;">
                                            </td>
                                            <td v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                                @{{ item.product?.outside_selling_price }}</td>
                                            <td v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                                @{{ getRowAmount(item).toFixed(2) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                        <tr class="fw-bold">
                                            <td colspan="4" class="text-end">Total</td>
                                            <td>@{{ getReRequestedGrandTotal().toFixed(2) }}</td>
                                        </tr>
                                        <tr class="fw-bold" v-if="outsidesalesmanBalanceAmount>0">
                                            <td colspan="4" class="text-end">Amount to be refunded from prev orders
                                            </td>
                                            <td>@{{ outsidesalesmanBalanceAmount }}</td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="col-md-6 mb-3" v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                    <label class="col-form-label">Order Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" :class="{ 'is-invalid': reOrderDateError }"
                                        name="re_order_date" v-model="re_order_date" @input="reOrderDateError = ''"
                                        @change="reOrderDateError = ''">
                                    <div class="invalid-feedback" v-if="reOrderDateError">@{{ reOrderDateError }}</div>
                                </div>
                                <div class="col-md-12 mb-3" v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                    <div class="card bg-light p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0 fw-bold">Payment Details</h6>
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                @click="addRePaymentMode">
                                                <i class="ti ti-plus"></i> Add Payment Mode
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm mb-2">
                                                <thead>
                                                    <tr>
                                                        <th>Payment Mode <span class="text-danger">*</span></th>
                                                        <th>Amount <span class="text-danger">*</span></th>
                                                        <th style="width: 50px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(payment, index) in re_paymentModes" :key="index">
                                                        <td>
                                                            <select class="form-select form-select-sm"
                                                                v-model="payment.payment_mode">
                                                                <option value="">-Select Payment Mode-</option>
                                                                <option value="CASH">CASH</option>
                                                                <option value="ALRAJHI">ALRAJHI</option>
                                                                <option value="SAB">SAB</option>
                                                                <option value="Credit">Credit</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm"
                                                                v-model.number="payment.amount" :min="0"
                                                                step="any" placeholder="0.00">
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                                @click="removeRePaymentMode(index)"
                                                                v-if="re_paymentModes.length > 1">
                                                                <i class="ti ti-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td class="text-end fw-bold">Total Payment:</td>
                                                        <td colspan="2" class="fw-bold text-success">
                                                            @{{ getReTotalPayment().toFixed(2) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-end fw-bold">Remaining Credit:</td>
                                                        <td colspan="2" class="fw-bold text-danger">
                                                            @{{ getReRemainingBalance().toFixed(2) }}</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <p>No data available.</p>
                            </template>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex align-items-center justify-content-end m-0">
                            <a href="#" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</a>
                            <button class="btn btn-success" @click="approveReStockItemFromModal">Approve</button>
                            <button class="btn btn-danger" @click="rejectReStockItemFromModal">Reject</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Initial Approve Load Modal -->
        <div class="modal fade" id="approve_load_initial" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Approve Vehicle Load</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body overflow-hidden">
                            <template v-if="selectedApproveLoad">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Requested Qty</th>
                                            <th>Approved Qty</th>
                                            <th v-if="selectedApproveLoad.user.user_type=='outside_salesman'">Selling Price
                                            </th>
                                            <th v-if="selectedApproveLoad.user.user_type=='outside_salesman'">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-if="!selectedApproveLoad.vehicle_load_stock_items || selectedApproveLoad.vehicle_load_stock_items.length === 0">
                                            <td colspan="3" class="text-center text-muted">No product available</td>
                                        </tr>
                                        <tr v-else v-for="item in selectedApproveLoad.vehicle_load_stock_items"
                                            :key="item.id">
                                            <td>@{{ item.product?.product_name || 'N/A' }}</td>
                                            <td>@{{ item.total_qty }}</td>

                                            <td>
                                                <input type="number" class="form-control form-control-sm"
                                                    v-model="approvedQuantities[item.id]" :min="0"
                                                    :max="item.total_qty" style="width: 100px;">
                                            </td>

                                            <td v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                                @{{ item.product?.outside_selling_price }}</td>
                                            <td v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                                @{{ getRowAmount(item).toFixed(2) }}
                                            </td>

                                        </tr>


                                    </tbody>
                                    <tfoot v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                        <tr class="fw-bold">
                                            <td colspan="4" class="text-end">Total</td>
                                            <td>@{{ getGrandTotal(selectedApproveLoad.user.id).toFixed(2) }}</td>
                                        </tr>
                                        <tr class="fw-bold" v-if="outsidesalesmanBalanceAmount>0">
                                            <td colspan="4" class="text-end">Amount to be refunded from prev orders
                                            </td>
                                            <td>@{{ outsidesalesmanBalanceAmount }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="col-md-6 mb-3">
                                    <label class="col-form-label">Approval Date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" :class="{ 'is-invalid': orderDateError }"
                                        name="order_date" v-model="order_date" @input="orderDateError = ''"
                                        @change="orderDateError = ''">
                                    <div class="invalid-feedback" v-if="orderDateError">@{{ orderDateError }}</div>
                                </div>
                                <div class="col-md-12 mb-3" v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                    <div class="card bg-light p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0 fw-bold">Payment Details</h6>
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                @click="addPaymentMode">
                                                <i class="ti ti-plus"></i> Add Payment Mode
                                            </button>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-sm mb-2">
                                                <thead>
                                                    <tr>
                                                        <th>Payment Mode <span class="text-danger">*</span></th>
                                                        <th>Amount <span class="text-danger">*</span></th>
                                                        <th style="width: 50px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="(payment, index) in paymentModes" :key="index">
                                                        <td>
                                                            <select class="form-select form-select-sm"
                                                                v-model="payment.payment_mode">
                                                                <option value="">-Select Payment Mode-</option>
                                                                <option value="CASH">CASH</option>
                                                                <option value="ALRAJHI">ALRAJHI</option>
                                                                <option value="SAB">SAB</option>
                                                                <option value="Credit">Credit</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm"
                                                                v-model.number="payment.amount" :min="0"
                                                                step="any" placeholder="0.00">
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                                @click="removePaymentMode(index)"
                                                                v-if="paymentModes.length > 1">
                                                                <i class="ti ti-trash"></i>
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td class="text-end fw-bold">Total Payment:</td>
                                                        <td colspan="2" class="fw-bold text-success">
                                                            @{{ getTotalPayment().toFixed(2) }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td class="text-end fw-bold">Remaining Credit:</td>
                                                        <td colspan="2" class="fw-bold text-danger">
                                                            @{{ getRemainingBalance().toFixed(2) }}</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <p>No data available.</p>
                            </template>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex align-items-center justify-content-end m-0">
                            <a href="#" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</a>
                            <button class="btn btn-success" @click="approveItemFromModal">Approve</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Return Load Modal -->
        <div class="modal fade" id="return_load" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Return Vehicle Load</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body overflow-hidden">
                            <template v-if="selectedApproveLoad">
                                <table class="table">
                                    <thead v-if="selectedApproveLoad.user.user_type!='outside_salesman'">
                                        <tr>
                                            <th>Product</th>
                                            <th>Return Qty</th>
                                            {{-- <th v-if="selectedApproveLoad.user.user_type=='outside_salesman'">Selling Price
                                            </th>
                                            <th v-if="selectedApproveLoad.user.user_type=='outside_salesman'">Amount</th> --}}
                                        </tr>

                                    </thead>
                                    <thead v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                        <tr>
                                            <th>Order</th>
                                            <th>Total Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Balance Amount</th>
                                            <th>Return Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody v-if="selectedApproveLoad.user.user_type!='outside_salesman'">
                                        <tr
                                            v-if="!selectedApproveLoad.vehicle_load_stock_items || selectedApproveLoad.vehicle_load_stock_items.length === 0">
                                            <td colspan="2" class="text-center text-muted">No product available</td>
                                        </tr>
                                        <tr v-else v-for="item in selectedApproveLoad.vehicle_load_stock_items"
                                            :key="item.id">
                                            <td>@{{ item.product?.product_name || 'N/A' }}</td>
                                            <td>@{{ item.available_qty }}</td>
                                            {{-- <td v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                                @{{ item.product?.outside_selling_price || 'N/A' }}
                                            </td>
                                            <td v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                                @{{ (item.available_qty * (item.product?.outside_selling_price || 0)).toFixed(2) }}
                                            </td> --}}

                                        </tr>

                                    </tbody>
                                    <tbody v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                        <tr v-for="order in returnedOrders">
                                            <td>
                                                <a href="javascript:void(0)" class="text-primary"
                                                    @click="knowTheDetails(order)">@{{ order.order_no }} </a>
                                            </td>
                                            <td>
                                                @{{ order.order_total_amount }}
                                            </td>
                                            <td>
                                                @{{ order.order_paid_amount }}
                                            </td>
                                            <td>
                                                @{{ order.order_balance_amount }}
                                            </td>
                                            <td>
                                                @{{ order.totalPrice }}
                                            </td>

                                        </tr>
                                    </tbody>
                                    <tfoot v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                        <tr class="fw-bold">
                                            <td colspan="4" class="text-end">Total</td>
                                            <td>@{{ ordersTotalAmount.toFixed(2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <div class="col-md-6 mb-3" v-if="selectedApproveLoad.user.user_type=='outside_salesman'">
                                    <label class="col-form-label">Return Date</label>
                                    <input type="date" class="form-control" name="order_date" v-model="return_date">
                                </div>
                                {{-- <div class="col-md-6 mb-3"
                                    v-if="selectedApproveLoad.user.user_type=='outside_salesman' && customerCreditBalance>0">
                                    <label>Payment Mode <span class="text-danger">*</span></label>
                                    <select class="form-select" v-model="refund_mode" required>
                                        <option value="">-Select Payment Mode</option>
                                        <option value="CASH">CASH</option>
                                        <option value="ALRAJHI">ALRAJHI</option>
                                        <option value="SAB"> SAB</option>
                                        <option value="Credit">Credit</option>

                                    </select>

                                </div>
                                <div class="col-md-12 mb-3"
                                    v-if="selectedApproveLoad.user.user_type=='outside_salesman' && payment_mode!='Credit'">
                                    <label>Refund Amount <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control form-control-sm" v-model="return_amount"
                                        :min="0" style="width: 100px;" disabled>
                                   
                                </div> --}}


                                {{-- <div class="col-md-12 mb-3"
                                    v-if="selectedApproveLoad.user.user_type == 'outside_salesman'">

                                    <div class="card bg-light p-3">

                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0 fw-bold">Refund Payment Details</h6>

                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                @click="addRefundPaymentMode">

                                                <i class="ti ti-plus"></i> Add Payment Mode
                                            </button>
                                        </div>

                                        <div class="table-responsive">

                                            <table class="table table-bordered table-sm mb-2">

                                                <thead>
                                                    <tr>
                                                        <th>
                                                            Payment Mode
                                                            <span class="text-danger">*</span>
                                                        </th>

                                                        <th>
                                                            Amount
                                                            <span class="text-danger">*</span>
                                                        </th>

                                                        <th style="width: 50px;">
                                                            Action
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <tbody>

                                                    <tr v-for="(payment, index) in refundPaymentModes"
                                                        :key="index">

                                                        <td>

                                                            <select class="form-select form-select-sm"
                                                                v-model="payment.payment_mode">

                                                                <option value="">
                                                                    -Select Payment Mode-
                                                                </option>

                                                                <option value="CASH">
                                                                    CASH
                                                                </option>

                                                                <option value="ALRAJHI">
                                                                    ALRAJHI
                                                                </option>

                                                                <option value="SAB">
                                                                    SAB
                                                                </option>

                                                            </select>

                                                        </td>

                                                        <td>

                                                            <input type="number" class="form-control form-control-sm"
                                                                v-model.number="payment.amount" min="0"
                                                                step="any" placeholder="0.00">

                                                        </td>

                                                        <td class="text-center">

                                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                                @click="removeRefundPaymentMode(index)"
                                                                v-if="refundPaymentModes.length > 1">

                                                                <i class="ti ti-trash"></i>

                                                            </button>

                                                        </td>

                                                    </tr>

                                                </tbody>

                                                <tfoot>
                                                    <tr>
                                                        <td class="text-end fw-bold">
                                                            Refund Amount:
                                                        </td>

                                                        <td colspan="2" class="fw-bold">
                                                            @{{ Number(totalOrdersRefundAmount || 0).toFixed(2) }}
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td class="text-end fw-bold">
                                                            Total Payment:
                                                        </td>

                                                        <td colspan="2" class="fw-bold text-success">
                                                            @{{ getRefundPaymentTotal().toFixed(2) }}
                                                        </td>
                                                    </tr>
                                                </tfoot>

                                            </table>

                                        </div>

                                    </div>

                                </div> --}}
                                <div class="col-md-12 mb-3"
                                    v-if="selectedApproveLoad.user.user_type == 'outside_salesman'">
                                    <label class="form-label">Refund Details</label>
                                    <div class="alert alert-warning mb-2" v-for="order in returnedOrders">
                                        <small>
                                            <i class="ti ti-alert-circle"></i>
                                            For order @{{ order.order_no }}, @{{ order.orderMessage }}
                                        </small>
                                    </div>

                                    <div class="alert alert-warning mb-2"
                                        v-if="customerCreditBalance > 0 && orderRefundAmount>0 && customerCreditBalance-orderRefundAmount>0 ">
                                        <small>
                                            <i class="ti ti-alert-circle"></i>
                                            Remaining amount @{{ orderRefundAmount }} deducted from the remaining credit
                                            balance
                                            {{-- @{{ customerCreditBalance }} --}}

                                        </small>
                                    </div>
                                    <div class="alert alert-warning mb-2"
                                        v-else-if="customerCreditBalance > 0 && orderRefundAmount>0 && customerCreditBalance-orderRefundAmount<0 ">
                                        <small>
                                            <i class="ti ti-alert-circle"></i>
                                            Prevoius Credit Balance @{{ customerCreditBalance }} deducted from the return amount
                                            @{{ orderRefundAmount }}

                                        </small>
                                    </div>
                                    <div v-else-if="customerCreditBalance>0 && orderRefundAmount==0"
                                        class="alert alert-warning mb-2">
                                        <small>
                                            <i class="ti ti-alert-circle"></i>
                                            No Return Amount
                                        </small>
                                    </div>
                                    <div class="alert alert-warning mb-2"
                                        v-else-if="customerCreditBalance==0 && orderRefundAmount>0 &&
                                        returnedOrders.length==0">
                                        <small>
                                            <i class="ti ti-alert-circle"></i>
                                            @{{ orderRefundAmount }} will be refunded to the customer.
                                        </small>
                                    </div>
                                </div>

                            </template>
                            <template v-else>
                                <p>No data available.</p>
                            </template>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex align-items-center justify-content-end m-0">
                            <a href="#" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</a>
                            <button class="btn btn-primary" @click="returnLoadFromModal">Return Load</button>
                            <button class="btn btn-danger" @click="rejectReturnLoad">Reject</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approve Return Stock Modal -->
        <div class="modal fade" id="approve_load_return_stock" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Approve Return Stock</h5>
                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="card-body overflow-hidden">
                            <template v-if="selectedApproveLoad">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Product</th>
                                            <th>Requested Return Qty</th>
                                            <th>Approved Return Qty</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in selectedApproveLoad.return_requested_stock_items"
                                            :key="item.id">
                                            <td>@{{ (item.product && item.product.product_name) ? item.product.product_name: 'N/A' }}</td>
                                            <td>@{{ item.requested_qty }}</td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm"
                                                    v-model="approvedReturnQuantities[item.id]" :min="0"
                                                    :max="item.requested_qty" style="width: 100px;">
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </template>
                            <template v-else>
                                <p>No data available.</p>
                            </template>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div class="d-flex align-items-center justify-content-end m-0">
                            <a href="#" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</a>
                            <button class="btn btn-warning" @click="approveReturnStockFromModal">Approve Return</button>
                            <button class="btn btn-danger" @click="rejectReturnLoadFromModal">Reject</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="showDetails" role="dialog">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">
                            Returned Products
                        </h5>

                        <button class="btn-close custom-btn-close border p-1 me-0 text-dark" data-bs-dismiss="modal"
                            aria-label="Close">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>

                    <div class="modal-body">

                        <!-- Order information -->
                        <div v-if="selectedReturnOrder" class="mb-3">
                            <strong>Order No:</strong>
                            @{{ selectedReturnOrder.order_no }}
                        </div>

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>Ordered Qty</th>
                                    <th>Returned Qty</th>
                                    <th>Price</th>
                                </tr>
                            </thead>

                            <tbody>

                                <template
                                    v-if="selectedReturnOrder &&
                                   selectedReturnOrder.items &&
                                   selectedReturnOrder.items.length">

                                    <tr v-for="(item, index) in selectedReturnOrder.items" :key="item.product_id">

                                        <td>
                                            @{{ index + 1 }}
                                        </td>

                                        <td>
                                            @{{ item.product_name }}
                                        </td>

                                        <td>
                                            @{{ item.ordered_qty ?? 0 }}
                                        </td>

                                        <td>
                                            @{{ item.return_qty ?? 0 }}
                                        </td>

                                        <td>
                                            @{{ item.total_price ?? '--' }}
                                        </td>

                                    </tr>

                                </template>

                                <tr v-else>
                                    <td colspan="5" class="text-center text-muted">
                                        No returned products available
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                            Close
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

                base_url: "{{ url('/') }}",

                loadList: [],
                user_id: '',
                modelBtn: '',
                modelHeading: '',
                selectedApproveLoad: '',
                approvedQuantities: {},
                selectedDataSumAmount: 0,
                approvedReturnQuantities: {},
                order_date: '',
                re_order_date: '',
                orderDateError: '',
                reOrderDateError: '',
                payment_mode: '',
                re_payment_mode: '',
                payment_amount: 0,
                re_payment_amount: 0,
                outsidesalesmanBalanceAmount: 0,
                paymentModes: [{
                    payment_mode: '',
                    amount: 0
                }],
                re_paymentModes: [{
                    payment_mode: '',
                    amount: 0
                }],
                grand_total: 0,
                re_request_grand_total: 0,
                grand_reverse_total: 0,
                balance_amount: 0,
                returnedOrders: [],
                paidOrders: [],
                customerCreditBalance: 0,
                completeData: {},
                orderRefundAmount: 0,
                totalOrdersRefundAmount: 0,

                return_date: '',
                refund_mode: '',
                return_amount: 0,
                refundPaymentModes: [{
                    payment_mode: '',
                    amount: 0
                }],
                ordersTotalAmount: 0,
                orderPaidAmount: 0,
                ordersBalanceAmount: 0,
                paid: 0,
                search: '',
                page_length: '25',
                selectedReturnOrder: [],
                searchTimer: null,
                state: '',
                stateCounts: {},
                stateTabs: [{
                        key: '',
                        label: 'All',
                        icon: ''
                    },
                    {
                        key: 'requested',
                        label: 'Requested',
                        icon: 'ti-hourglass'
                    },
                    {
                        key: 'active',
                        label: 'Active',
                        icon: 'ti-truck-delivery'
                    },
                    {
                        key: 'closing',
                        label: 'Closing',
                        icon: 'ti-door-exit'
                    },
                    {
                        key: 'closed',
                        label: 'Closed',
                        icon: 'ti-lock-check'
                    },
                    {
                        key: 'rejected',
                        label: 'Rejected',
                        icon: 'ti-circle-x'
                    },
                ],
                showFilters: false,
                activePreset: '',
                filters: {
                    start_date: '',
                    end_date: '',
                    salesman_id: '',
                    vehicle_id: '',
                },
                salesmenList: [],
                vehiclesList: [],
                datePresets: [{
                        key: 'today',
                        label: 'Today'
                    },
                    {
                        key: 'yesterday',
                        label: 'Yesterday'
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

                pagination: {
                    total: 0,
                    per_page: 25,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,
                formErrors: {},
            },

            computed: {
                activeFilterCount: function() {
                    const f = this.filters;
                    return [f.start_date || f.end_date, f.salesman_id, f.vehicle_id].filter(Boolean).length;
                },
                activeChips: function() {
                    const f = this.filters;
                    const chips = [];
                    if (this.state === 'action') chips.push({
                        key: 'state',
                        label: 'Needs action'
                    });
                    if (f.start_date || f.end_date) chips.push({
                        key: 'date',
                        label: (f.start_date || '…') + ' → ' + (f.end_date || '…')
                    });
                    if (f.salesman_id) {
                        const u = this.salesmenList.find(x => x.id == f.salesman_id);
                        chips.push({
                            key: 'salesman_id',
                            label: 'Salesman: ' + (u ? u.name : f.salesman_id)
                        });
                    }
                    if (f.vehicle_id) {
                        const v = this.vehiclesList.find(x => x.id == f.vehicle_id);
                        chips.push({
                            key: 'vehicle_id',
                            label: 'Vehicle: ' + (v ? v.vehicle_name : f.vehicle_id)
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

            },

            methods: {

                {{-- addRefundPaymentMode() {
                    this.refundPaymentModes.push({
                        payment_mode: '',
                        amount: 0
                    });
                }, --}}

                {{-- removeRefundPaymentMode(index) {
                    if (this.refundPaymentModes.length > 1) {
                        this.refundPaymentModes.splice(index, 1);
                    }
                }, --}}

                {{-- getRefundPaymentTotal() {
                    return this.refundPaymentModes.reduce((sum, payment) => {
                        if (
                            payment.payment_mode &&
                            payment.payment_mode !== 'Credit'
                        ) {
                            return sum + (Number(payment.amount) || 0);
                        }

                        return sum;
                    }, 0);
                }, --}}


                knowTheDetails: function(order) {
                    this.selectedReturnOrder = order;

                    $('#showDetails').modal('show');
                },
                changePage: function(page) {
                    this.getLoadList(page);
                },

                getLoadList: function(page = 1) {
                    // after approve/reject etc. this is called with no page: stay where the user was
                    if (typeof page !== 'number') page = this.pagination.current_page || 1;
                    this.loading = true;
                    axios.get("/api/vehicle-load/list", {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                            state: this.state,
                            start_date: this.filters.start_date,
                            end_date: this.filters.end_date,
                            salesman_id: this.filters.salesman_id,
                            vehicle_id: this.filters.vehicle_id,
                        }
                    }).then(response => {
                        const d = response.data.data || {};
                        this.loadList = d.vehicleLoad || [];
                        this.pagination = d.pagination || this.pagination;
                        if (d.state_counts) this.stateCounts = d.state_counts;
                        // the last page can empty out after an action - step back one page
                        if (!this.loadList.length && page > 1) return this.getLoadList(page - 1);
                        this.loading = false;
                    }).catch(error => {
                        console.error('Error loading vehicle loads:', error);
                        this.loading = false;
                    });
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getLoadList(1), 350);
                },
                setState(key) {
                    this.state = key;
                    this.getLoadList(1);
                },
                ymd(d) {
                    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d
                        .getDate()).padStart(2, '0');
                },
                applyPreset(key) {
                    const now = new Date();
                    let from = new Date(now),
                        to = new Date(now);
                    if (key === 'yesterday') {
                        from.setDate(now.getDate() - 1);
                        to = new Date(from);
                    } else if (key === 'week') {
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
                    this.getLoadList(1);
                },
                clearFilter(key) {
                    if (key === 'date') {
                        this.filters.start_date = '';
                        this.filters.end_date = '';
                        this.activePreset = '';
                    } else if (key === 'state') {
                        this.state = '';
                    } else {
                        this.filters[key] = '';
                    }
                    this.getLoadList(1);
                },
                resetFilters() {
                    this.filters = {
                        start_date: '',
                        end_date: '',
                        salesman_id: '',
                        vehicle_id: '',
                    };
                    this.activePreset = '';
                    if (this.state === 'action') this.state = '';
                    this.getLoadList(1);
                },
                rowNumber(index) {
                    return (this.pagination.from || 1) + index;
                },
                userName(load) {
                    return load && load.user ? load.user.name : 'N/A';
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
                availableQty(load) {
                    return (load.vehicle_load_stock_items || []).reduce((sum, i) => sum + (parseInt(i
                        .available_qty) || 0), 0);
                },
                usedQty(load) {
                    return Math.max(0, this.loadedQty(load) - this.availableQty(load));
                },
                soldPct(item) {
                    const total = parseInt(item.total_qty) || 0;
                    if (!total) return 0;
                    const sold = Math.max(0, total - (parseInt(item.available_qty) || 0));
                    return Math.min(100, Math.round(sold / total * 100));
                },
                loadedQty(load) {
                    return (load.vehicle_load_stock_items || []).reduce((sum, i) => sum + (parseInt(i.total_qty) ||
                        0), 0);
                },
                // same rules as the backend "state" filter
                loadState(load) {
                    if (load.load_status === 'requested') return 'requested';
                    if (load.load_status === 'rejected') return 'rejected';
                    if (load.day_status === 'closing_requested') return 'closing';
                    if (load.load_status === 'approved' && load.day_status === 'closed') return 'closed';
                    if (load.load_status === 'approved' && load.day_status === 'started') return 'active';
                    return 'other';
                },
                stateMeta(state) {
                    const meta = {
                        requested: {
                            label: 'Requested',
                            icon: 'ti-hourglass'
                        },
                        rejected: {
                            label: 'Rejected',
                            icon: 'ti-circle-x'
                        },
                        closing: {
                            label: 'Closing requested',
                            icon: 'ti-door-exit'
                        },
                        closed: {
                            label: 'Closed',
                            icon: 'ti-lock-check'
                        },
                        active: {
                            label: 'Active',
                            icon: 'ti-truck-delivery'
                        },
                    };
                    return meta[state] || {
                        label: 'Unknown',
                        icon: 'ti-point'
                    };
                },
                formatDateTime(value) {
                    if (!value) return '';
                    const d = new Date(value);
                    return d.toLocaleDateString() + ' · ' + d.toLocaleTimeString([], {
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },
                loadSalesmen() {
                    axios.get('/api/get-users', {
                        params: {
                            platform: 'api',
                            user_type: ['salesman', 'sales_man', 'outside_salesman']
                        }
                    }).then(response => {
                        if (response.data.code === 0) this.salesmenList = response.data.data || [];
                    }).catch(error => console.error('Error loading salesmen:', error));
                },
                loadVehicles() {
                    axios.get('/api/vehicle/list', {
                        params: {
                            platform: 'api'
                        }
                    }).then(response => {
                        const d = response.data.data;
                        this.vehiclesList = Array.isArray(d) ? d : ((d && d.vehicle) || []);
                    }).catch(error => console.error('Error loading vehicles:', error));
                },


                approveReStockItem(data) {
                    Swal.fire({
                        title: "Are you sure you want to approve " + "?",
                        text: "You won't be able to approve this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, approve it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/approve_extra_load_to_vehicle", {
                                    data: {
                                        id: data.id,
                                        data: data,
                                        user_id: this.user_id
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error approve load:", error);
                                });
                        }
                    });
                },

                rejectItem(data) {
                    Swal.fire({
                        title: "Are you sure you want to reject " + "?",
                        text: "You won't be able to reject this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, reject it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/reject/vehicleLoad", {
                                    data: {
                                        id: data.id,
                                        user_id: this.user_id
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error approve load:", error);
                                });
                        }
                    });
                },

                showAPIResponse(response) {
                    if (response.data.code == 0) {
                        Vue.$toast.success(response.data.message, 'Success Alert');
                        this.getLoadList();
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                    }
                },

                showApproveLoadListModal(data) {
                    if (data && data.id > 0) {
                        this.selectedApproveLoad = data;
                        $('#approve_load').modal('show');
                    }
                },

                showApproveLoadInitialModal(data) {
                    if (data && data.id > 0) {
                        this.selectedApproveLoad = data;
                        this.paymentModes = [{
                            payment_mode: '',
                            amount: 0
                        }];
                        this.order_date = '';
                        this.orderDateError = '';
                        // Initialize approved quantities with requested quantities as default
                        this.approvedQuantities = {};
                        this.selectedDataSumAmount = 0;
                        if (data.vehicle_load_stock_items && data.vehicle_load_stock_items.length > 0) {
                            data.vehicle_load_stock_items.forEach(item => {
                                this.approvedQuantities[item.id] = item.total_qty || 0;
                                this.selectedDataSumAmount += Number(item.total_qty * item.product
                                    .outside_selling_price);

                            });
                        }



                        axios.get('/api/get-customer-pending-amount', {
                            params: {
                                selectedSalesmanId: data.user_id
                            }
                        }).then(function(response) {

                            app.outsidesalesmanBalanceAmount = response.data.data;
                            if (app.outsidesalesmanBalanceAmount < 0)
                                app.outsidesalesmanBalanceAmount = -app.outsidesalesmanBalanceAmount;
                            else app.outsidesalesmanBalanceAmount = 0;

                            $('#approve_load_initial').modal('show');

                        }).catch(error => {
                            console.error('Error loading salesmen:', error);
                            Vue.$toast.error('Failed to load salesmen.', 'Error');
                        });




                    }
                },

                getTotalPaymentAmount(approvedQuantities, outside_selling_price, total_qty) {
                    console.log(approvedQuantities);
                    deducted_qty = total_qty - approvedQuantity;

                    deducted_amount = deducted_qty * outside_selling_price;

                    this.selectedDataSumAmount = this.selectedDataSumAmount - deducted_amount;


                },
                getRowAmount(item) {
                    const qty = Number(this.approvedQuantities[item.id]) || 0;
                    const price = Number(item.product?.outside_selling_price) || 0;

                    return qty * price;
                },
                getGrandTotal(user_id) {
                    if (!this.selectedApproveLoad?.vehicle_load_stock_items) {
                        return 0;
                    }

                    const credit = Number(this.outsidesalesmanBalanceAmount) || 0;


                    return this.selectedApproveLoad.vehicle_load_stock_items.reduce((total, item, credit) => {
                        const qty = Number(this.approvedQuantities[item.id]) || 0;
                        const price = Number(item.product?.outside_selling_price) || 0;


                        this.grand_total = total + (qty * price);

                        return total + (qty * price);

                    }, 0);
                },

                getReverseGrandTotal() {
                    console.log(this.selectedApproveLoad?.vehicle_load_stock_items);
                    if (!this.selectedApproveLoad?.vehicle_load_stock_items) {
                        return 0;
                    }

                    return this.selectedApproveLoad.vehicle_load_stock_items.reduce((total, item) => {
                        console.log("item", item);
                        const qty = Number(item.available_qty) || 0;
                        const price = Number(item.product?.outside_selling_price) || 0;

                        this.grand_reverse_total = total + (qty * price);
                        this.balance_amount = this.grand_reverse_total - this.return_amount;


                        return total + (qty * price);
                    }, 0);


                },
                getReRequestedGrandTotal() {
                    if (!this.selectedApproveLoad?.re_requested_stock_items) {
                        return 0;
                    }
                    const credit = Number(this.outsidesalesmanBalanceAmount) || 0;

                    return this.selectedApproveLoad.re_requested_stock_items.reduce((total, item) => {
                        const qty = Number(this.approvedQuantities[item.id]) || 0;
                        const price = Number(item.product?.outside_selling_price) || 0;

                        this.re_request_grand_total = total + (qty * price);
                        return total + (qty * price);
                    }, 0);
                },
                addPaymentMode() {
                    this.paymentModes.push({
                        payment_mode: '',
                        amount: 0
                    });
                },
                removePaymentMode(index) {
                    if (this.paymentModes.length > 1) {
                        this.paymentModes.splice(index, 1);
                    }
                },
                getTotalPayment() {
                    return this.paymentModes.reduce((sum, item) => {
                        if (item.payment_mode && item.payment_mode !== 'Credit') {
                            return sum + (Number(item.amount) || 0);
                        }
                        return sum;
                    }, 0);
                },
                getRemainingBalance() {
                    const total = this.getGrandTotal();
                    const paid = this.getTotalPayment();
                    const credit = Number(this.outsidesalesmanBalanceAmount) || 0;
                    app.paid = paid;

                    return Math.max(0, total - paid - credit);
                },

                addRePaymentMode() {
                    this.re_paymentModes.push({
                        payment_mode: '',
                        amount: 0
                    });
                },
                removeRePaymentMode(index) {
                    if (this.re_paymentModes.length > 1) {
                        this.re_paymentModes.splice(index, 1);
                    }
                },
                getReTotalPayment() {
                    return this.re_paymentModes.reduce((sum, item) => {
                        if (item.payment_mode && item.payment_mode !== 'Credit') {
                            return sum + (Number(item.amount) || 0);
                        }
                        return sum;
                    }, 0);
                },
                getReRemainingBalance() {

                    const total = this.getReRequestedGrandTotal();
                    const paid = this.getReTotalPayment();
                    const credit = Number(this.outsidesalesmanBalanceAmount) || 0;

                    return Math.max(0, total - paid - credit);
                },

                approveItemFromModal() {
                    if (!this.selectedApproveLoad || !this.selectedApproveLoad.id) {
                        Vue.$toast.error('Please select a vehicle load', 'Error Alert');
                        return;
                    }

                    if (!this.order_date) {
                        this.orderDateError = 'Please select approval date.';
                        Vue.$toast.error('Please select approval date', 'Error Alert');
                        return;
                    }
                    this.orderDateError = '';

                    let validPayments = [];
                    if (this.selectedApproveLoad.user.user_type == 'outside_salesman') {
                        const totalPaid = this.getTotalPayment();
                        const amountToPay = Math.max(0, this.grand_total - this.outsidesalesmanBalanceAmount);
                        validPayments = this.paymentModes.filter(p => p.payment_mode && p.payment_mode !== '');
                        if (validPayments.length === 0 && totalPaid > 0) {
                            Vue.$toast.error('Please select at least one payment mode', 'Error Alert');
                            return;
                        }

                        for (let p of validPayments) {
                            if (p.payment_mode !== 'Credit' && (!p.amount || Number(p.amount) <= 0)) {
                                Vue.$toast.error('Please enter a valid amount for selected payment mode (' + p
                                    .payment_mode + ')', 'Error Alert');
                                return;
                            }
                        }


                        {{-- alert(totalPaid);
                        alert(this.grand_total);
                        alert(this.outsidesalesmanBalanceAmount);
                        alert(amountToPay); --}}
                        if (totalPaid > amountToPay) {


                            Vue.$toast.error(
                                'Payment amount cannot be greater than amount to pay',
                                'Error Alert'
                            );
                            return;
                        }

                    }

                    const totalPaidAmount = this.getTotalPayment();
                    const flag = 0;
                    // Prepare approved items array
                    const approvedItems = [];
                    if (this.selectedApproveLoad.vehicle_load_stock_items && this.selectedApproveLoad
                        .vehicle_load_stock_items.length > 0) {
                        this.selectedApproveLoad.vehicle_load_stock_items.forEach(item => {
                            const approvedQty = this.approvedQuantities[item.id] || 0;

                            if (approvedQty > item.total_qty) {
                                Vue.$toast.error(
                                    'Approved quantity cannot exceed requested quantity for product: ' +
                                    (item.product?.product_name || 'N/A'), 'Error Alert');
                                const flag = 1;
                            }

                            {{-- if (approvedQty > 0) { --}}
                            approvedItems.push({
                                id: item.id,
                                product_id: item.product_id,
                                approved_qty: approvedQty,
                                requested_qty: item.total_qty || 0,

                            });
                            {{-- } --}}
                        });
                    }

                    if (approvedItems.length === 0) {
                        Vue.$toast.error('Please enter at least one approved quantity', 'Error Alert');
                        return;
                    }
                    if (flag == 1) {
                        return;
                    }

                    // Close modal first
                    $('#approve_load_initial').modal('hide');

                    // Show confirmation
                    Swal.fire({
                        title: "Are you sure you want to approve?",
                        text: "You won't be able to undo this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, approve it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/approve/vehicleLoad", {
                                    data: {
                                        id: this.selectedApproveLoad.id,
                                        approved_items: approvedItems,
                                        user_id: this.user_id,
                                        created_user: this.selectedApproveLoad.user.id,
                                        payment_mode: validPayments[0]?.payment_mode ?? 'NA',
                                        payment_amount: totalPaidAmount,
                                        credit: Number(this.outsidesalesmanBalanceAmount),
                                        payment_modes: validPayments,
                                        order_date: this.order_date
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error approve load:", error);
                                    const errMsg = error.response?.data?.message || 'Failed to approve load';
                                    Vue.$toast.error(errMsg, 'Error Alert');
                                });
                        }
                    });
                },

                showApproveReStockLoadListModal(data) {
                    if (data && data.id > 0) {
                        this.selectedApproveLoad = data;
                        this.re_paymentModes = [{
                            payment_mode: '',
                            amount: 0
                        }];
                        this.re_order_date = '';
                        this.reOrderDateError = '';
                        // Initialize approved quantities with requested quantities as default
                        this.approvedQuantities = {};
                        if (data.re_requested_stock_items && data.re_requested_stock_items.length > 0) {
                            data.re_requested_stock_items.forEach(item => {
                                this.approvedQuantities[item.id] = item.requested_qty || 0;
                            });
                        }



                        axios.get('/api/get-customer-pending-amount', {
                            params: {
                                selectedSalesmanId: data.user_id
                            }
                        }).then(function(response) {

                            app.outsidesalesmanBalanceAmount = response.data.data;
                            if (app.outsidesalesmanBalanceAmount < 0)
                                app.outsidesalesmanBalanceAmount = -app.outsidesalesmanBalanceAmount;
                            else app.outsidesalesmanBalanceAmount = 0;
                            $('#approve_load_re_stock').modal('show');

                        }).catch(error => {
                            console.error('Error loading salesmen:', error);
                            Vue.$toast.error('Failed to load salesmen.', 'Error');
                        });


                    }
                },
                rejectReturnLoadFromModal() {

                    if (!this.selectedApproveLoad || !this.selectedApproveLoad.id) {
                        Vue.$toast.error('Please select a vehicle load', 'Error Alert');
                        return;
                    }

                    // Prepare approved items array
                    const approvedItems = [];
                    if (this.selectedApproveLoad.return_requested_stock_items && this.selectedApproveLoad
                        .return_requested_stock_items.length > 0) {
                        this.selectedApproveLoad.return_requested_stock_items.forEach(item => {
                            const approvedQty = this.approvedReturnQuantities[item.id] || 0;
                            if (approvedQty >= 0) {
                                approvedItems.push({
                                    id: item.id,
                                    product_id: item.product_id,
                                    approved_qty: approvedQty,
                                    requested_qty: item.requested_qty || 0
                                });
                            }
                        });
                    }

                    if (approvedItems.length === 0) {
                        Vue.$toast.error('Please enter at least one rejected quantity', 'Error Alert');
                        return;
                    }

                    // Close modal first
                    $('#approve_load_return_stock').modal('hide');

                    // Show confirmation
                    Swal.fire({
                        title: "Are you sure you want to reject return?",
                        text: "You won't be able to undo this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, reject it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/reject_return_stock", {
                                    data: {
                                        id: this.selectedApproveLoad.id,
                                        approved_items: approvedItems,
                                        user_id: this.user_id
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error approve return stock:", error);
                                    Vue.$toast.error('Failed to approve return stock', 'Error Alert');
                                });
                        }
                    });

                },
                rejectReStockItemFromModal() {
                    if (!this.selectedApproveLoad || !this.selectedApproveLoad.id) {
                        Vue.$toast.error('Please select a vehicle load', 'Error Alert');
                        return;
                    }
                    let validPayments = [];
                    const totalPaidAmount = this.getReTotalPayment();


                    // Prepare approved items array
                    const approvedItems = [];
                    if (this.selectedApproveLoad.re_requested_stock_items && this.selectedApproveLoad
                        .re_requested_stock_items.length > 0) {
                        this.selectedApproveLoad.re_requested_stock_items.forEach(item => {
                            const approvedQty = this.approvedQuantities[item.id] || 0;

                            if (approvedQty > item.total_qty) {
                                Vue.$toast.error(
                                    'Approved quantity cannot exceed requested quantity for product: ' +
                                    (item.product?.product_name || 'N/A'), 'Error Alert');
                                return;
                            }
                            if (approvedQty >= 0) {
                                approvedItems.push({
                                    id: item.id,
                                    product_id: item.product_id,
                                    approved_qty: approvedQty,
                                    requested_qty: item.requested_qty || 0
                                });
                            }
                        });
                    }

                    if (approvedItems.length === 0) {
                        Vue.$toast.error('Please enter at least one approved quantity', 'Error Alert');
                        return;
                    }

                    // Close modal first
                    $('#approve_load_re_stock').modal('hide');

                    // Show confirmation
                    Swal.fire({
                        title: "Are you sure you want to reject?",
                        text: "You won't be able to undo this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, reject it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/reject_extra_load_to_vehicle", {
                                    data: {
                                        id: this.selectedApproveLoad.id,
                                        approved_items: approvedItems,
                                        user_id: this.user_id,
                                        created_user: this.selectedApproveLoad.user.id,
                                        payment_mode: validPayments[0]?.payment_mode ?? 'NA',
                                        payment_amount: totalPaidAmount,
                                        payment_modes: validPayments,
                                        order_date: this.re_order_date
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error reject load:", error);
                                    Vue.$toast.error('Failed to reject load', 'Error Alert');
                                });

                        }
                    });
                },
                approveReStockItemFromModal() {
                    if (!this.selectedApproveLoad || !this.selectedApproveLoad.id) {
                        Vue.$toast.error('Please select a vehicle load', 'Error Alert');
                        return;
                    }

                    let validPayments = [];
                    if (this.selectedApproveLoad.user.user_type == 'outside_salesman') {
                        if (!this.re_order_date) {
                            this.reOrderDateError = 'Please select order date.';
                            Vue.$toast.error('Please select order date', 'Error Alert');
                            return;
                        }
                        this.reOrderDateError = '';
                        const totalPaid = this.getReTotalPayment();
                        const amountToPay = Math.max(0, this.re_request_grand_total - this
                            .outsidesalesmanBalanceAmount);
                        validPayments = this.re_paymentModes.filter(p => p.payment_mode && p.payment_mode !== '');
                        if (validPayments.length === 0 && totalPaid > 0) {
                            Vue.$toast.error('Please select at least one payment mode', 'Error Alert');
                            return;
                        }

                        for (let p of validPayments) {
                            if (p.payment_mode !== 'Credit' && (!p.amount || Number(p.amount) <= 0)) {
                                Vue.$toast.error('Please enter a valid amount for selected payment mode (' + p
                                    .payment_mode + ')', 'Error Alert');
                                return;
                            }
                        }


                        {{-- alert(totalPaid);
                        alert(this.re_request_grand_total);
                        alert(this.outsidesalesmanBalanceAmount);
                        alert(amountToPay); --}}
                        if (totalPaid > amountToPay) {

                            Vue.$toast.error(
                                'Payment amount cannot be greater than amount to pay',
                                'Error Alert'
                            );
                            return;
                        }

                    }

                    const totalPaidAmount = this.getReTotalPayment();

                    // Prepare approved items array
                    const approvedItems = [];
                    if (this.selectedApproveLoad.re_requested_stock_items && this.selectedApproveLoad
                        .re_requested_stock_items.length > 0) {
                        this.selectedApproveLoad.re_requested_stock_items.forEach(item => {
                            const approvedQty = this.approvedQuantities[item.id] || 0;

                            if (approvedQty > item.total_qty) {
                                Vue.$toast.error(
                                    'Approved quantity cannot exceed requested quantity for product: ' +
                                    (item.product?.product_name || 'N/A'), 'Error Alert');
                                return;
                            }
                            if (approvedQty >= 0) {
                                approvedItems.push({
                                    id: item.id,
                                    product_id: item.product_id,
                                    approved_qty: approvedQty,
                                    requested_qty: item.requested_qty || 0
                                });
                            }
                        });
                    }

                    if (approvedItems.length === 0) {
                        Vue.$toast.error('Please enter at least one approved quantity', 'Error Alert');
                        return;
                    }

                    // Close modal first
                    $('#approve_load_re_stock').modal('hide');

                    // Show confirmation
                    Swal.fire({
                        title: "Are you sure you want to approve?",
                        text: "You won't be able to undo this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, approve it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/approve_extra_load_to_vehicle", {
                                    data: {
                                        id: this.selectedApproveLoad.id,
                                        approved_items: approvedItems,
                                        user_id: this.user_id,
                                        created_user: this.selectedApproveLoad.user.id,
                                        payment_mode: validPayments[0]?.payment_mode ?? 'NA',
                                        payment_amount: totalPaidAmount,
                                        credit: Number(this.outsidesalesmanBalanceAmount),
                                        payment_modes: validPayments,
                                        order_date: this.re_order_date
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error approve load:", error);
                                    const errMsg = error.response?.data?.message || 'Failed to approve load';
                                    Vue.$toast.error(errMsg, 'Error Alert');
                                });
                        }
                    });
                },

                showApproveReturnStockLoadListModal(data) {
                    if (data && data.id > 0) {
                        this.selectedApproveLoad = data;
                        // Initialize approved return quantities with requested quantities as default
                        this.approvedReturnQuantities = {};
                        if (data.return_requested_stock_items && data.return_requested_stock_items.length > 0) {
                            data.return_requested_stock_items.forEach(item => {
                                this.approvedReturnQuantities[item.id] = item.requested_qty || 0;
                            });
                        }
                        $('#approve_load_return_stock').modal('show');
                    }
                },

                approveReturnStockFromModal() {
                    if (!this.selectedApproveLoad || !this.selectedApproveLoad.id) {
                        Vue.$toast.error('Please select a vehicle load', 'Error Alert');
                        return;
                    }

                    // Prepare approved items array
                    const approvedItems = [];
                    if (this.selectedApproveLoad.return_requested_stock_items && this.selectedApproveLoad
                        .return_requested_stock_items.length > 0) {
                        this.selectedApproveLoad.return_requested_stock_items.forEach(item => {
                            const approvedQty = this.approvedReturnQuantities[item.id] || 0;
                            if (approvedQty >= 0) {
                                approvedItems.push({
                                    id: item.id,
                                    product_id: item.product_id,
                                    approved_qty: approvedQty,
                                    requested_qty: item.requested_qty || 0
                                });
                            }
                        });
                    }

                    if (approvedItems.length === 0) {
                        Vue.$toast.error('Please enter at least one approved quantity', 'Error Alert');
                        return;
                    }

                    // Close modal first
                    $('#approve_load_return_stock').modal('hide');

                    // Show confirmation
                    Swal.fire({
                        title: "Are you sure you want to approve return?",
                        text: "You won't be able to undo this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, approve it!"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            axios.delete("/api/approve_return_stock", {
                                    data: {
                                        id: this.selectedApproveLoad.id,
                                        approved_items: approvedItems,
                                        user_id: this.user_id
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error approve return stock:", error);
                                    Vue.$toast.error('Failed to approve return stock', 'Error Alert');
                                });
                        }
                    });
                },

                showReturnLoadModal(data) {
                    if (data && data.id > 0) {
                        this.selectedApproveLoad = data;

                        const returnItems = [];
                        if (this.selectedApproveLoad.vehicle_load_stock_items && this.selectedApproveLoad
                            .vehicle_load_stock_items.length > 0) {
                            this.selectedApproveLoad.vehicle_load_stock_items.forEach(item => {
                                const returnQty = item.available_qty || 0;
                                if (returnQty >= 0) {
                                    returnItems.push({
                                        id: item.id,
                                        product_id: item.product_id,
                                        return_qty: returnQty,
                                        available_qty: returnQty
                                    });
                                }
                            });
                        }

                        if (returnItems.length === 0) {
                            Vue.$toast.error('No items to return', 'Error Alert');
                            return;
                        }

                        const url = "/api/get-pending-amount-for-orders";

                        axios.get(url, {
                            params: {
                                id: this.selectedApproveLoad.id,
                                return_items: returnItems,
                                user_id: this.user_id,
                            }
                        }).then(response => {
                            app.orderPaidAmount = response.data.data.orderPaidAmount;
                            app.ordersTotalAmount = response.data.data.ordersTotalAmount;

                            app.ordersBalanceAmount = response.data.data.ordersBalanceAmount;



                            app.returnedOrders = response.data.data.orders;
                            app.customerCreditBalance = response.data.data.customerCreditBalance;

                            app.orderRefundAmount = response.data.data.orderRefundAmount;
                            if (app.customerCreditBalance > 0) {
                                app.totalOrdersRefundAmount = 0;
                            } else {
                                app.totalOrdersRefundAmount = app.orderRefundAmount;
                            }
                            {{-- app.return_amount = response.data.data.orderRefundAmount; --}}
                            app.return_amount = response.data.data.ordersBalanceAmount + response.data.data
                                .customerCreditBalance;;
                            if (app.customerCreditBalance < 0) {
                                app.return_amount = app.orderRefundAmount - app.customerCreditBalance;
                            }
                            if (app.customerCreditBalance > 0) {
                                app.return_amount = app.customerCreditBalance - app.orderRefundAmount;
                            }


                            app.completeData = response.data.data;

                        });
                        $('#return_load').modal('show');
                    }
                },
                rejectReturnLoad() {
                    if (!this.selectedApproveLoad || !this.selectedApproveLoad.id) {
                        Vue.$toast.error('Please select a vehicle load', 'Error Alert');
                        return;
                    }

                    // Prepare return items array using available_qty
                    const returnItems = [];
                    if (this.selectedApproveLoad.vehicle_load_stock_items && this.selectedApproveLoad
                        .vehicle_load_stock_items.length > 0) {
                        this.selectedApproveLoad.vehicle_load_stock_items.forEach(item => {
                            const returnQty = item.available_qty || 0;
                            if (returnQty >= 0) {
                                returnItems.push({
                                    id: item.id,
                                    product_id: item.product_id,
                                    return_qty: returnQty,
                                    available_qty: returnQty
                                });
                            }
                        });
                    }

                    if (returnItems.length === 0) {
                        Vue.$toast.error('No items to return', 'Error Alert');
                        return;
                    }

                    // Close modal first
                    $('#return_load').modal('hide');

                    // Show confirmation
                    Swal.fire({
                        title: "Are you sure you want to reject return this load?",
                        text: "You won't be able to undo this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, reject it!"
                    }).then((result) => {
                        if (result.isConfirmed) {

                            axios.delete("/api/reject_closing_request", {
                                    data: {
                                        id: this.selectedApproveLoad.id,
                                        return_items: returnItems,
                                        user_id: this.user_id,
                                        return_date: this.return_date,
                                        refund_mode: this.refund_mode,
                                        return_amount: this.return_amount,

                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error return load:", error);
                                    Vue.$toast.error('Failed to return load', 'Error Alert');
                                });
                        }
                    });
                },
                returnLoadFromModal() {
                    if (!this.selectedApproveLoad || !this.selectedApproveLoad.id) {
                        Vue.$toast.error('Please select a vehicle load', 'Error Alert');
                        return;
                    }

                    // Prepare return items array using available_qty
                    const returnItems = [];
                    if (this.selectedApproveLoad.vehicle_load_stock_items && this.selectedApproveLoad
                        .vehicle_load_stock_items.length > 0) {
                        this.selectedApproveLoad.vehicle_load_stock_items.forEach(item => {
                            const returnQty = item.available_qty || 0;
                            if (returnQty >= 0) {
                                returnItems.push({
                                    id: item.id,
                                    product_id: item.product_id,
                                    return_qty: returnQty,
                                    available_qty: returnQty
                                });
                            }
                        });
                    }

                    if (returnItems.length === 0) {
                        Vue.$toast.error('No items to return', 'Error Alert');
                        return;
                    }
                    const refundAmount = 0;
                    if (this.selectedApproveLoad.user.user_type == 'outside_salesman') {
                        if (!this.return_date) {
                            Vue.$toast.error('Please choose return date', 'Error Alert');
                            return;
                        }




                    }
                    // Close modal first
                    $('#return_load').modal('hide');

                    // Show confirmation
                    Swal.fire({
                        title: "Are you sure you want to return this load?",
                        text: "You won't be able to undo this!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, return it!"
                    }).then((result) => {
                        if (result.isConfirmed) {

                            axios.delete("/api/return/vehicleLoad", {
                                    data: {
                                        id: this.selectedApproveLoad.id,
                                        completeData: this.completeData,
                                        return_items: returnItems,
                                        user_id: this.user_id,
                                        return_date: this.return_date,

                                        return_date: this.return_date,


                                        // Old total field
                                        return_amount: this.return_amount,


                                        balance_amount: this.balance_amount
                                    }
                                })
                                .then(response => {
                                    app.showAPIResponse(response);
                                })
                                .catch(error => {
                                    console.log("Error return load:", error);
                                    Vue.$toast.error('Failed to return load', 'Error Alert');
                                });
                        }
                    });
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
                },

            },

            mounted() {
                this.getLoggedUserInfo();
                this.getLoadList();
                this.loadSalesmen();
                this.loadVehicles();
            },
        });
    </script>
@endsection
