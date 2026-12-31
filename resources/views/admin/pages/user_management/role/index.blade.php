@extends('admin.layout.base')
@section('main-content')
    <link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">
    {{-- Page-only styles (oxrl-). Must stay outside #app: Vue drops <style> tags inside its root. --}}
    <style>
        .oxrl-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
            gap: 12px;
            padding: 14px;
        }

        .oxrl-card {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid var(--oxo-border);
            box-shadow: 0 10px 26px -22px rgba(20, 35, 58, .45);
            overflow: hidden;
            transition: transform .15s, box-shadow .15s, border-color .15s;
            animation: oxoUp .35s ease both;
        }

        .oxrl-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 3px;
            background: linear-gradient(90deg, var(--c), color-mix(in srgb, var(--c) 40%, white));
        }

        .oxrl-card:hover {
            transform: translateY(-2px);
            border-color: color-mix(in srgb, var(--c) 35%, white);
            box-shadow: 0 18px 34px -24px rgba(20, 35, 58, .55);
        }

        .oxrl-card.off {
            opacity: .7;
        }

        .oxrl-top {
            display: flex;
            align-items: flex-start;
            gap: 11px;
        }

        .oxrl-ico {
            width: 42px;
            height: 42px;
            flex: 0 0 auto;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            color: #fff;
            background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
            box-shadow: 0 10px 18px -12px var(--c);
        }

        .oxrl-title {
            min-width: 0;
            flex: 1;
        }

        .oxrl-title b {
            display: block;
            font-size: 15px;
            font-weight: 800;
            color: var(--oxo-ink);
            line-height: 1.25;
        }

        .oxrl-title code {
            font-size: 11.5px;
            color: var(--oxo-muted);
            background: none;
            padding: 0;
        }

        .oxrl-tags {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 4px;
        }

        .oxrl-status {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            color: #0f9d63;
            background: #e5f7ef;
        }

        .oxrl-status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .oxrl-status.off {
            color: #e11d48;
            background: #ffe9ee;
        }

        .oxrl-sys {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            padding: 1px 7px;
            border-radius: 6px;
            font-size: 10.5px;
            font-weight: 700;
            color: #b45309;
            background: #fff6e0;
        }

        .oxrl-stats {
            display: grid;
            grid-template-columns: 1fr 1.4fr;
            gap: 8px;
        }

        .oxrl-stat {
            padding: 8px 10px;
            border-radius: 11px;
            background: #f7f9fc;
            border: 1px solid #edf1f6;
        }

        .oxrl-stat small {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            color: var(--oxo-muted);
        }

        .oxrl-stat b {
            font-size: 17px;
            font-weight: 800;
            color: var(--oxo-ink);
        }

        .oxrl-stat b span {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--oxo-muted);
        }

        .oxrl-bar {
            height: 5px;
            margin-top: 4px;
            border-radius: 5px;
            background: #e6ebf2;
            overflow: hidden;
        }

        .oxrl-bar span {
            display: block;
            height: 100%;
            border-radius: 5px;
            background: var(--c);
        }

        .oxrl-none {
            font-size: 11px;
            font-weight: 600;
            color: #c2410c;
        }

        .oxrl-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 34px;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 700;
            color: var(--c);
            border: 1px solid color-mix(in srgb, var(--c) 30%, white);
            background: color-mix(in srgb, var(--c) 7%, white);
            transition: all .15s;
        }

        .oxrl-btn:hover {
            color: #fff;
            background: var(--c);
        }

        .oxrl-add {
            min-height: 190px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 16px;
            border: 1.5px dashed #d5deea;
            background: #fbfcfe;
            color: var(--oxo-muted);
            font-size: 13px;
            font-weight: 700;
            transition: all .15s;
        }

        .oxrl-add i {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--oxo-brand);
            background: #fff4f8;
        }

        .oxrl-add:hover {
            color: var(--oxo-brand);
            border-color: rgba(194, 24, 91, .45);
            background: #fff;
        }

        .oxrl-create {
            margin-left: auto;
        }

        /* add-role modal */
        .oxrl-modal .oxrl-field label {
            display: block;
            margin-bottom: 5px;
            font-size: 12px;
            font-weight: 700;
            color: #4a5d78;
        }

        .oxrl-modal .form-control {
            height: 40px;
            font-size: 13px;
            border-radius: 10px;
            border: 1.5px solid #e3eaf3;
        }

        .oxrl-modal .form-control:focus {
            border-color: rgba(194, 24, 91, .45);
            box-shadow: 0 0 0 3px rgba(194, 24, 91, .1);
        }

        .oxrl-hint {
            margin-top: 4px;
            font-size: 11.5px;
            color: var(--oxo-muted);
        }

        .oxrl-toggle {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
        }

        .oxrl-toggle label {
            display: flex !important;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            margin: 0 !important;
            border-radius: 10px;
            border: 1.5px solid #e3eaf3;
            background: #fff;
            cursor: pointer;
            font-size: 13px !important;
            color: #4a5d78 !important;
        }

        .oxrl-toggle input {
            display: none;
        }

        .oxrl-toggle input:checked+label.on {
            color: #0f9d63 !important;
            border-color: #0f9d63;
            background: #f0fbf6;
        }

        .oxrl-toggle input:checked+label.off {
            color: #e11d48 !important;
            border-color: #e11d48;
            background: #fff5f7;
        }

        @media (max-width: 767.98px) {
            .oxrl-create {
                width: 100%;
            }
        }
    </style>

    <div id="app">
        <div class="page-wrapper">
            <div class="content oxo">

                <!-- Page Header -->
                <div class="page-header">
                    <h4 class="page-title">Roles &amp; Permissions</h4>
                    <p class="oxo-sub">Each role decides what its users can see and do. Open a role to change its
                        permissions.</p>
                </div>

                <!-- Totals -->
                <div class="oxo-stats">
                    <div class="oxo-stat oxo-anim" style="--c:#c2185b">
                        <span class="oxo-stat-ico"><i class="ti ti-shield-lock"></i></span>
                        <div><span>Roles</span><b>@{{ pagination.total || roleList.length }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:50ms">
                        <span class="oxo-stat-ico"><i class="ti ti-circle-check"></i></span>
                        <div><span>Active roles</span><b>@{{ roleList.filter(r => r.status == 1).length }}</b></div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#1f8de8;animation-delay:100ms">
                        <span class="oxo-stat-ico"><i class="ti ti-users"></i></span>
                        <div><span>Users assigned</span><b>@{{ roleList.reduce((s, r) => s + (r.users_count || 0), 0) }}</b>
                        </div>
                    </div>
                    <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:150ms">
                        <span class="oxo-stat-ico"><i class="ti ti-key"></i></span>
                        <div><span>Permissions available</span><b>@{{ totalPermissions }}</b></div>
                    </div>
                </div>

                <!-- Roles -->
                <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                    <div class="oxo-toolbar">
                        <div class="oxo-search">
                            <i class="ti ti-search"></i>
                            <input type="text" placeholder="Search roles..." v-model="search" @input="onSearchInput"
                                autocomplete="off" spellcheck="false">
                            <button type="button" class="clear" v-if="search" @click="search = ''; getRolesList(1)"
                                aria-label="Clear search"><i class="ti ti-x"></i></button>
                        </div>
                        <button type="button" class="oxo-btn oxo-btn-primary oxrl-create"
                            v-on:click="showEditRoleModal(0)">
                            <i class="ti ti-square-rounded-plus"></i>Add role
                        </button>
                    </div>

                    <div class="oxrl-grid">
                        <template v-if="loading && !roleList.length">
                            <div class="oxrl-card" v-for="n in 4" :key="'sk' + n" style="--c:#e3eaf3">
                                <div class="oxo-skel" style="height:42px"></div>
                                <div class="oxo-skel"></div>
                                <div class="oxo-skel"></div>
                            </div>
                        </template>

                        <div class="oxrl-card" v-for="(role, index) in roleList" :key="role.id"
                            :class="{ off: role.status != 1 }"
                            :style="{ '--c': roleMeta(role.name).color, animationDelay: (index * 40) + 'ms' }">
                            <div class="oxrl-top">
                                <span class="oxrl-ico"><i :class="'ti ' + roleMeta(role.name).icon"></i></span>
                                <div class="oxrl-title">
                                    <b>@{{ role.description || prettyName(role.name) }}</b>
                                    <code>@{{ role.name }}</code>
                                </div>
                                <div class="oxrl-tags">
                                    <span class="oxrl-status" :class="{ off: role.status != 1 }">
                                        @{{ role.status == 1 ? 'Active' : 'Inactive' }}</span>
                                    <span class="oxrl-sys" v-if="role.system_defined == 1"><i
                                            class="ti ti-lock"></i>System</span>
                                </div>
                            </div>

                            <div class="oxrl-stats">
                                <div class="oxrl-stat">
                                    <small><i class="ti ti-users"></i>Users</small>
                                    <b>@{{ role.users_count || 0 }}</b>
                                </div>
                                <div class="oxrl-stat">
                                    <small><i class="ti ti-key"></i>Permissions</small>
                                    <b>@{{ role.permissions_count || 0 }}<span> / @{{ totalPermissions }}</span></b>
                                    <div class="oxrl-bar"><span :style="{ width: permPct(role) + '%' }"></span></div>
                                    <div class="oxrl-none" v-if="!role.permissions_count">None granted yet</div>
                                </div>
                            </div>

                            <button type="button" class="oxrl-btn" v-on:click="showPermissions(role)">
                                <i class="ti ti-shield-cog"></i>Manage permissions
                            </button>
                        </div>

                        <button type="button" class="oxrl-add" v-if="!loading || roleList.length"
                            v-on:click="showEditRoleModal(0)">
                            <i class="ti ti-plus"></i>Add a new role
                        </button>
                    </div>

                    <div class="oxo-empty pb-4" v-if="!loading && !roleList.length && search">
                        <i class="ti ti-shield-search"></i>No roles match "@{{ search }}"
                    </div>

                    <!-- Footer (only when roles spill past one page) -->
                    <div class="oxo-foot" v-if="pagination.last_page > 1">
                        <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                            <b>@{{ pagination.total }}</b> roles</span>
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

        <!-- Add / edit role modal -->
        <div class="modal fade oxo-modal oxrl-modal" id="add_role" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document" style="max-width:420px">
                <div class="modal-content">
                    <div class="oxo-mhead">
                        <span class="ico"><i class="ti ti-shield-plus"></i></span>
                        <div>
                            <h5>@{{ modelHeading }}</h5>
                            <p>Permissions can be set after the role is created.</p>
                        </div>
                        <button type="button" class="x" data-bs-dismiss="modal" aria-label="Close"><i
                                class="ti ti-x"></i></button>
                    </div>
                    <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post">
                        <div class="oxo-mbody">
                            <div class="oxrl-field mb-3">
                                <label>Role name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="e.g. store_keeper" name="name"
                                    v-model="name" v-validate.initial="name" data-rules="required" autocomplete="off">
                                <div class="oxrl-hint">Use lowercase with underscores — it's matched against each user's
                                    type.</div>
                                <span v-if="formErrors['name']" class="error text-danger">@{{ formErrors['name'] }}</span>
                                <p class="text-danger mb-0" v-if="errors.has('name')">@{{ errors.first('name') }}</p>
                            </div>
                            <div class="oxrl-field">
                                <label>Status</label>
                                <div class="oxrl-toggle">
                                    <input type="radio" id="add-active" name="status" value="1" v-model="status">
                                    <label for="add-active" class="on"><i class="ti ti-circle-check"></i>Active</label>
                                    <input type="radio" id="add-inactive" name="status" value="0" v-model="status">
                                    <label for="add-inactive" class="off"><i class="ti ti-circle-x"></i>Inactive</label>
                                </div>
                            </div>
                        </div>
                        <div class="oxo-mfoot">
                            <button type="button" class="oxo-btn oxo-btn-light" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="oxo-btn oxo-btn-primary" v-bind:disabled="submit_button_flag">
                                <span v-if="submit_button_flag" class="oxo-spin"></span><i v-else
                                    class="ti ti-check"></i>@{{ modelBtn }}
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

                roleList: [],
                name: "",
                status: 1,
                id: '',
                modelHeading: '',
                modelBtn: '',

                formSubmitted: false,
                submit_button_flag: false,

                search: '',
                page_length: '10',
                searchTimer: null,
                totalPermissions: 0,
                user_id: null,

                pagination: {
                    total: 0,
                    per_page: 10,
                    from: 1,
                    to: 0,
                    current_page: 1,
                    last_page: 1
                },
                offset: 4,
                formErrors: {},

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
                }
            },

            methods: {
                validateBeforeSubmit() {
                    this.$validator.validateAll();
                    console.log(this.errors);
                    if (!this.errors.any()) {
                        this.createRole();
                    }
                },

                createRole() {
                    let formData = new FormData();
                    formData.append('name', app.name);
                    formData.append('status', app.status);

                    app.submit_button_flag = true;

                    if (app.id > 0) {
                        formData.append('_method', 'PUT');
                        formData.append("role_id", app.id);
                        formData.append("user_id", this.user_id);

                        axios.post('/api/roles/update', formData)
                            .then(response => {
                                app.showAPIResponse(response);
                            })
                            .catch(error => {
                                app.submit_button_flag = false;
                                console.log(error);
                            });
                    } else {
                        axios.post('/api/roles/store', formData)
                            .then(response => {
                                app.showAPIResponse(response);
                            })
                            .catch(error => {
                                app.submit_button_flag = false;
                                app.formErrors = error.response.data.errors;
                            });
                    }
                },

                showAPIResponse(response) {
                    if (response.data.code == 0) {
                        Vue.$toast.success(response.data.message, 'Success Alert');
                        app.submit_button_flag = false;
                        app.formSubmitted = true;
                        app.formErrors = {};

                        this.getRolesList();
                        app.resetForm();
                        $('#add_role').modal('hide');
                    } else {
                        Vue.$toast.error(response.data.message, 'Error Alert');
                        app.submit_button_flag = false;
                    }
                    app.submit_button_flag = false;
                },

                showEditRoleModal(role) {
                    if (role.id > 0) {
                        app.name = role.name;
                        app.isactive = role.status;
                        app.id = role.id;

                        app.formSubmitted = false;
                        app.formErrors = {};

                        app.modelHeading = 'Edit Role';
                        app.modelBtn = 'Update';

                        $('#add_role').modal('show');
                    } else {
                        app.resetForm();
                        app.modelHeading = 'Add Role';
                        app.modelBtn = 'Create';

                        $('#add_role').modal('show');
                    }
                },

                getRolesList: function(page = 1) {
                    if (typeof page !== 'number') page = this.pagination.current_page || 1;
                    this.loading = true;
                    axios.get("/api/roles/list", {
                        params: {
                            page: page,
                            page_length: this.page_length,
                            search: this.search,
                        }
                    }).then(response => {
                        const d = response.data.data || {};
                        this.roleList = d.roles || [];
                        this.pagination = d.pagination || this.pagination;
                        if (d.total_permissions !== undefined) this.totalPermissions = d.total_permissions;
                        this.loading = false;
                    }).catch(error => {
                        console.error('Error loading roles:', error);
                        this.loading = false;
                    });
                },
                changePage: function(page) {
                    this.getRolesList(page);
                },
                onSearchInput: function() {
                    clearTimeout(this.searchTimer);
                    this.searchTimer = setTimeout(() => this.getRolesList(1), 350);
                },
                prettyName(name) {
                    return String(name || '').replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                },
                roleMeta(name) {
                    const meta = {
                        superadmin: {
                            icon: 'ti-shield-star',
                            color: '#c2185b'
                        },
                        salesman: {
                            icon: 'ti-truck-delivery',
                            color: '#1f8de8'
                        },
                        sales_man: {
                            icon: 'ti-truck-delivery',
                            color: '#1f8de8'
                        },
                        outside_salesman: {
                            icon: 'ti-map-pin',
                            color: '#6a2fc9'
                        },
                        sales_executive: {
                            icon: 'ti-briefcase',
                            color: '#0891b2'
                        },
                    };
                    return meta[name] || {
                        icon: 'ti-user-shield',
                        color: '#0f9d63'
                    };
                },
                permPct(role) {
                    if (!this.totalPermissions) return 0;
                    return Math.min(100, Math.round((role.permissions_count || 0) / this.totalPermissions * 100));
                },

                showPermissions(role) {
                    console.log('---------ROLE----------');
                    console.log(role);
                    let encryptedRoleId = encodeURIComponent(btoa(role.id));
                    let permissionRouteUrl = "{{ route('manage.permissions.index') }}?role_id=" + encryptedRoleId;
                    window.location.href = permissionRouteUrl;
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

                resetForm() {
                    app.name = '';
                    app.status = 1;
                    app.id = '';

                    app.formSubmitted = false;
                    app.formErrors = {};

                    if (this.errors && this.errors.clear) {
                        this.errors.clear();
                    }
                },
            },

            mounted() {
                this.getRolesList();
                this.getLoggedUserInfo();
                $('#add_role').on('hidden.bs.modal', () => {
                    this.resetForm();
                });
            }

        });
    </script>
@endsection
