@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    {{-- Page-only styles (oxpm-). Must stay outside #app: Vue drops <style> tags inside its root. --}}
    <style>
        .oxpm-role {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding: 14px 16px;
            margin-bottom: 12px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid var(--oxo-border);
            box-shadow: 0 12px 32px -24px rgba(20, 35, 58, .45);
        }

        .oxpm-role-ico {
            width: 46px;
            height: 46px;
            flex: 0 0 auto;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
            box-shadow: 0 10px 18px -12px var(--c);
        }

        .oxpm-role-name small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--oxo-muted);
        }

        .oxpm-role-name b {
            font-size: 18px;
            font-weight: 800;
            color: var(--oxo-ink);
        }

        .oxpm-role-name code {
            margin-left: 6px;
            font-size: 12px;
            color: var(--oxo-muted);
            background: none;
        }

        .oxpm-meter {
            flex: 1 1 220px;
            max-width: 340px;
            margin-left: auto;
        }

        .oxpm-meter-top {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--oxo-muted);
            margin-bottom: 5px;
        }

        .oxpm-meter-top b {
            color: var(--oxo-ink);
        }

        .oxpm-meter-bar {
            height: 8px;
            border-radius: 8px;
            background: #edf1f6;
            overflow: hidden;
        }

        .oxpm-meter-bar span {
            display: block;
            height: 100%;
            border-radius: 8px;
            background: linear-gradient(90deg, var(--oxo-brand), var(--oxo-brand-2));
            transition: width .25s;
        }

        .oxpm-back {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 34px;
            padding: 0 12px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #4a5d78;
            background: #f3f6fa;
            border: 1px solid #e3eaf3;
        }

        .oxpm-back:hover {
            color: var(--oxo-brand);
        }

        .oxpm-quick {
            display: inline-flex;
            gap: 6px;
        }

        .oxpm-quick button {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            height: 36px;
            padding: 0 12px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: #4a5d78;
            background: #fff;
            border: 1px solid #e3eaf3;
            transition: all .15s;
        }

        .oxpm-quick button:hover:not(:disabled) {
            color: var(--oxo-brand);
            border-color: rgba(194, 24, 91, .35);
            background: #fff4f8;
        }

        .oxpm-quick button:disabled {
            opacity: .45;
        }

        .oxpm-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 12px;
            padding: 14px;
            align-items: start;
        }

        .oxpm-group {
            border-radius: 15px;
            border: 1px solid var(--oxo-border);
            background: #fff;
            overflow: hidden;
            animation: oxoUp .35s ease both;
        }

        .oxpm-group-head {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            background: linear-gradient(120deg, color-mix(in srgb, var(--c) 8%, white), #fff);
            border-bottom: 1px solid var(--oxo-border);
        }

        .oxpm-group-head .ic {
            width: 32px;
            height: 32px;
            flex: 0 0 auto;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        }

        .oxpm-group-head b {
            display: block;
            font-size: 13.5px;
            color: var(--oxo-ink);
            line-height: 1.2;
        }

        .oxpm-group-head small {
            font-size: 11.5px;
            color: var(--oxo-muted);
        }

        .oxpm-group-head .oxpm-switch {
            margin-left: auto;
        }

        .oxpm-items {
            padding: 4px 6px 6px;
        }

        .oxpm-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0;
            padding: 7px 8px;
            border-radius: 10px;
            cursor: pointer;
            transition: background .15s;
        }

        .oxpm-item:hover {
            background: #f7f9fc;
        }

        .oxpm-item.changed {
            background: #fffaeb;
        }

        .oxpm-item-text {
            min-width: 0;
            flex: 1;
            line-height: 1.25;
        }

        .oxpm-item-text b {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--oxo-ink);
        }

        .oxpm-item-text code {
            font-size: 10.5px;
            color: #a0afc2;
            background: none;
            padding: 0;
        }

        .oxpm-dot {
            font-size: 10px;
            font-weight: 700;
            color: #b45309;
        }

        /* toggle switch */
        .oxpm-switch {
            position: relative;
            flex: 0 0 auto;
            width: 36px;
            height: 20px;
        }

        .oxpm-switch input {
            position: absolute;
            inset: 0;
            opacity: 0;
            margin: 0;
            cursor: pointer;
            z-index: 1;
        }

        .oxpm-switch span {
            position: absolute;
            inset: 0;
            border-radius: 20px;
            background: #d5deea;
            transition: background .2s;
        }

        .oxpm-switch span::after {
            content: "";
            position: absolute;
            top: 2px;
            left: 2px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #fff;
            box-shadow: 0 1px 3px rgba(20, 35, 58, .3);
            transition: transform .2s;
        }

        .oxpm-switch input:checked+span {
            background: var(--c, #0f9d63);
        }

        .oxpm-switch input:checked+span::after {
            transform: translateX(16px);
        }

        .oxpm-switch.part span {
            background: color-mix(in srgb, var(--c) 45%, white);
        }

        .oxpm-switch.part span::after {
            transform: translateX(8px);
        }

        .oxpm-switch input:focus-visible+span {
            box-shadow: 0 0 0 3px rgba(194, 24, 91, .2);
        }

        /* sticky save bar */
        .oxpm-save {
            position: sticky;
            bottom: 12px;
            z-index: 5;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            margin: 0 14px 14px;
            border-radius: 14px;
            background: #14233a;
            color: #fff;
            box-shadow: 0 18px 40px -18px rgba(13, 27, 46, .7);
            animation: oxoUp .25s ease both;
        }

        .oxpm-save .txt {
            font-size: 13px;
        }

        .oxpm-save .txt b {
            color: #ffd27a;
        }

        .oxpm-save .sp {
            margin-left: auto;
            display: flex;
            gap: 8px;
        }

        .oxpm-save .oxo-btn-light {
            color: #fff;
            background: rgba(255, 255, 255, .1);
            border-color: rgba(255, 255, 255, .2);
        }

        @media (max-width: 767.98px) {
            .oxpm-meter {
                max-width: none;
                margin-left: 0;
                flex-basis: 100%;
            }

            .oxpm-save {
                flex-wrap: wrap;
            }

            .oxpm-save .sp {
                margin-left: 0;
                width: 100%;
            }

            .oxpm-save .sp .oxo-btn {
                flex: 1;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo">

                <!-- Page Header -->
                <div class="page-header">
                    <h4 class="page-title">Permissions</h4>
                    <p class="oxo-sub">Switch on what this role is allowed to do, then save.</p>
                </div>

                <!-- Role summary -->
                <div class="oxpm-role oxo-anim" :style="{ '--c': roleColor }">
                    <span class="oxpm-role-ico"><i class="ti ti-shield-cog"></i></span>
                    <div class="oxpm-role-name">
                        <small>Editing role</small>
                        <b>@{{ roleTitle || 'Loading...' }}</b><code v-if="roleName">@{{ roleName }}</code>
                    </div>
                    <div class="oxpm-meter">
                        <div class="oxpm-meter-top"><span>Permissions granted</span><span><b>@{{ selectedCount }}</b> of
                                @{{ totalCount }}</span></div>
                        <div class="oxpm-meter-bar"><span
                                :style="{ width: (totalCount ? selectedCount / totalCount * 100 : 0) + '%' }"></span>
                        </div>
                    </div>
                    <a href="{{ route('manage.roles.index') }}" class="oxpm-back"><i class="ti ti-arrow-left"></i>All
                        roles</a>
                </div>

                <!-- Permissions -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Find a permission..." v-model="filter" autocomplete="off"
                                spellcheck="false">
                            <button type="button" class="clear" v-if="filter" @click="filter = ''"
                                aria-label="Clear search"><i class="ti ti-x"></i></button>
                        </div>
                        <div class="oxpm-quick">
                            <button type="button" @click="setAll(true)" :disabled="allSelected"><i
                                    class="ti ti-checks"></i>Allow all</button>
                            <button type="button" @click="setAll(false)" :disabled="!selectedCount"><i
                                    class="ti ti-square-off"></i>Clear all</button>
                        </div>
                    </div>

                    <div class="oxpm-grid">
                        <template v-if="loading">
                            <div class="oxpm-group p-3" v-for="n in 4" :key="'sk' + n">
                                <div class="oxo-skel mb-2" style="height:32px"></div>
                                <div class="oxo-skel mb-2"></div>
                                <div class="oxo-skel"></div>
                            </div>
                        </template>

                        <div class="oxpm-group" v-for="(g, gi) in visibleGroups" :key="g.key"
                            :style="{ '--c': groupMeta(g.key).color, animationDelay: (gi * 40) + 'ms' }">
                            <div class="oxpm-group-head">
                                <span class="ic"><i :class="'ti ' + groupMeta(g.key).icon"></i></span>
                                <div>
                                    <b>@{{ prettyName(g.key) }}</b>
                                    <small>@{{ groupSelected(g.key) }} of @{{ allPermissions[g.key].length }}
                                        allowed</small>
                                </div>
                                <label class="oxpm-switch"
                                    :class="{ part: groupSelected(g.key) > 0 && groupSelected(g.key) < allPermissions[g.key].length }"
                                    :title="'Toggle all ' + prettyName(g.key)">
                                    <input type="checkbox"
                                        :checked="groupSelected(g.key) === allPermissions[g.key].length"
                                        @change="setGroup(g.key, $event.target.checked)"
                                        :aria-label="'Toggle all ' + prettyName(g.key)">
                                    <span></span>
                                </label>
                            </div>
                            <div class="oxpm-items">
                                <label class="oxpm-item" v-for="permission in g.items"
                                    :key="g.key + '-' + permission.id" :class="{ changed: isChanged(permission) }">
                                    <span class="oxpm-item-text">
                                        <b>@{{ permission.description || prettyName(permission.name) }}</b>
                                        <code>@{{ permission.name }}</code>
                                        <span class="oxpm-dot" v-if="isChanged(permission)">·
                                            @{{ permission.selected ? 'will be allowed' : 'will be removed' }}</span>
                                    </span>
                                    <span class="oxpm-switch">
                                        <input type="checkbox" v-model="permission.selected">
                                        <span></span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="oxo-empty pb-4" v-if="!loading && !visibleGroups.length">
                        <i class="ti ti-key-off"></i>
                        @{{ filter ? 'No permissions match "' + filter + '"' : 'No permissions defined' }}
                    </div>

                    <!-- Sticky save bar: only when something changed -->
                    <div class="oxpm-save" v-if="changedCount">
                        <i class="ti ti-alert-circle" style="font-size:18px;color:#ffd27a"></i>
                        <span class="txt"><b>@{{ changedCount }}</b> unsaved
                            change@{{ changedCount === 1 ? '' : 's' }}</span>
                        <div class="sp">
                            <button type="button" class="oxo-btn oxo-btn-light" @click="discardChanges"
                                :disabled="saving"><i class="ti ti-arrow-back-up"></i>Discard</button>
                            <button type="button" class="oxo-btn oxo-btn-primary" @click="assignPermissionToRole()"
                                :disabled="saving">
                                <span v-if="saving" class="oxo-spin"></span><i v-else class="ti ti-device-floppy"></i>
                                @{{ saving ? 'Saving...' : 'Save changes' }}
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
        var app = new Vue({
            el: '#app',
            data: {
                allPermissions: {},
                // permission ids the role had when the page loaded / was last saved
                savedIds: [],
                roleName: '',
                roleTitle: '',
                filter: '',
                loading: true,
                saving: false,
                base_url: "{{ url('/') }}",
                roleId: null,
            },

            computed: {
                flatPermissions() {
                    return Object.values(this.allPermissions).reduce((all, g) => all.concat(g), []);
                },
                totalCount() {
                    return this.flatPermissions.length;
                },
                selectedCount() {
                    return this.flatPermissions.filter(p => p.selected).length;
                },
                allSelected() {
                    return this.totalCount > 0 && this.selectedCount === this.totalCount;
                },
                changedCount() {
                    return this.flatPermissions.filter(p => this.isChanged(p)).length;
                },
                // groups (and items inside them) that match the search box
                visibleGroups() {
                    const q = this.filter.trim().toLowerCase();
                    return Object.keys(this.allPermissions).map(key => {
                        const items = this.allPermissions[key].filter(p => !q ||
                            (p.description || '').toLowerCase().includes(q) ||
                            (p.name || '').toLowerCase().includes(q) ||
                            key.toLowerCase().replace(/_/g, ' ').includes(q));
                        return {
                            key,
                            items
                        };
                    }).filter(g => g.items.length);
                },
                roleColor() {
                    const colors = {
                        superadmin: '#c2185b',
                        salesman: '#1f8de8',
                        sales_man: '#1f8de8',
                        outside_salesman: '#6a2fc9',
                        sales_executive: '#0891b2'
                    };
                    return colors[this.roleName] || '#0f9d63';
                },
            },

            methods: {
                decodeRoleId() {
                    const encrypted = @json(request()->query('role_id'));
                    if (!encrypted) return null;
                    try {
                        return atob(decodeURIComponent(encrypted));
                    } catch (e) {
                        return null;
                    }
                },

                getAllPermissions() {
                    return axios.get('/api/get-permissions')
                        .then(response => {
                            const all = response.data.data || {};
                            Object.values(all).forEach(group => {
                                group.forEach(p => this.$set(p, 'selected', false));
                            });
                            this.allPermissions = all;
                        })
                        .catch(error => {
                            console.error("Error fetching permissions:", error);
                        });
                },

                getSelectedPermission() {
                    if (!this.roleId) {
                        this.loading = false;
                        return;
                    }
                    return axios.get('/api/get-role-permissions', {
                        params: {
                            role_id: this.roleId
                        }
                    }).then(response => {
                        const assigned = response.data.data || [];
                        this.flatPermissions.forEach(p => {
                            p.selected = assigned.some(ap => ap.name === p.name);
                        });
                        this.savedIds = this.flatPermissions.filter(p => p.selected).map(p => p.id);
                        this.loading = false;
                    }).catch(error => {
                        console.error("Error fetching role permissions:", error);
                        this.loading = false;
                    });
                },

                getSelectedPermissionInfo() {
                    if (!this.roleId) return;
                    axios.get('/api/get-selected-role-info', {
                        params: {
                            role_id: this.roleId
                        }
                    }).then(response => {
                        // the API answers with { data: role } (the old page read `.result`, which never existed)
                        const role = response.data.data || response.data.result || {};
                        this.roleName = role.name || '';
                        this.roleTitle = role.description || this.prettyName(role.name);
                    }).catch(error => {
                        console.error("Error fetching role:", error);
                    });
                },

                isChanged(p) {
                    return !!p.selected !== this.savedIds.includes(p.id);
                },
                groupSelected(key) {
                    return (this.allPermissions[key] || []).filter(p => p.selected).length;
                },
                setGroup(key, value) {
                    (this.allPermissions[key] || []).forEach(p => p.selected = value);
                },
                setAll(value) {
                    this.flatPermissions.forEach(p => p.selected = value);
                },
                discardChanges() {
                    this.flatPermissions.forEach(p => p.selected = this.savedIds.includes(p.id));
                },
                prettyName(name) {
                    return String(name || '').replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                },
                groupMeta(key) {
                    const meta = {
                        authorization: {
                            icon: 'ti-lock-access',
                            color: '#c2185b'
                        },
                        master_data: {
                            icon: 'ti-database',
                            color: '#6a2fc9'
                        },
                        customer: {
                            icon: 'ti-users',
                            color: '#1f8de8'
                        },
                        purchases: {
                            icon: 'ti-shopping-cart',
                            color: '#0891b2'
                        },
                        approve_load: {
                            icon: 'ti-truck-loading',
                            color: '#0f9d63'
                        },
                        report: {
                            icon: 'ti-report-analytics',
                            color: '#f59e0b'
                        },
                        return_load: {
                            icon: 'ti-truck-return',
                            color: '#e11d48'
                        },
                        open_stock: {
                            icon: 'ti-box',
                            color: '#14233a'
                        },
                    };
                    return meta[key] || {
                        icon: 'ti-key',
                        color: '#5b6b82'
                    };
                },

                assignPermissionToRole() {
                    if (!this.roleId || this.saving) return;
                    const selected = this.flatPermissions.filter(p => p.selected).map(p => p.id);
                    this.saving = true;
                    axios.post('/api/assign-permission-to-role', {
                        role_id: this.roleId,
                        permission_id: selected
                    }).then(response => {
                        this.saving = false;
                        if (response.data.code == 0) {
                            Vue.$toast.success(response.data.message, 'Success Alert');
                            // stay on the page; what's on screen is now the saved state
                            this.savedIds = selected;
                        } else {
                            Vue.$toast.error(response.data.message, 'Error Alert');
                        }
                    }).catch(error => {
                        this.saving = false;
                        console.error(error);
                        Vue.$toast.error('Could not save permissions.', 'Error Alert');
                    });
                },

                getLoggedUserInfo() {
                    const userJson = window.localStorage.getItem('user');
                    if (!userJson) return;
                    const user = JSON.parse(userJson);
                    // other admin pages store the user under `data`; keep `result` as a fallback
                    const u = user.data || user.result || {};
                    $('#user_name').text(u.name || 'Unknown');
                    if (u.user_type == "superadmin") {
                        $('#user_type').text('Super Admin');
                    }
                    const img = u.user_image ? this.base_url + '/storage/' + u.user_image :
                        'https://cdn-icons-png.freepik.com/512/9703/9703596.png';
                    $('#user_image').attr('src', img);
                    $('#user_image_header').attr('src', img);
                }
            },

            mounted() {
                this.roleId = this.decodeRoleId();
                this.getAllPermissions().then(() => this.getSelectedPermission());
                this.getSelectedPermissionInfo();
                this.getLoggedUserInfo();
                // warn before leaving with unsaved changes
                window.addEventListener('beforeunload', e => {
                    if (this.changedCount && !this.saving) {
                        e.preventDefault();
                        e.returnValue = '';
                    }
                });
            }
        });
    </script>
@endsection
