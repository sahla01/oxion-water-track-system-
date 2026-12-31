@extends('admin.layout.base')
@section('main-content')
<link rel="stylesheet" href="{{ asset('assets/css/oxion-payments.css') }}?v=1">

<style>
    .oxu .oxo-stat {
        cursor: pointer;
        transition: transform .15s, box-shadow .15s, border-color .15s;
    }

    .oxu .oxo-stat:hover {
        transform: translateY(-2px);
    }

    .oxu .oxo-stat.on {
        border-color: var(--c);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--c) 18%, transparent);
    }

    .oxu .oxo-seg .n {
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

    .oxu .oxo-seg .active .n {
        background: rgba(255, 255, 255, .25);
    }

    .oxu-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .oxu-av {
        position: relative;
        width: 34px;
        height: 34px;
        flex: 0 0 auto;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
        color: #fff;
        background: linear-gradient(135deg, var(--c), color-mix(in srgb, var(--c) 55%, white));
        overflow: visible;
    }

    .oxu-av img {
        width: 100%;
        height: 100%;
        border-radius: 11px;
        object-fit: cover;
    }

    .oxu-av .dot {
        position: absolute;
        right: -2px;
        bottom: -2px;
        width: 11px;
        height: 11px;
        border-radius: 50%;
        border: 2px solid #fff;
        background: #0f9d63;
    }

    .oxu-av .dot.off {
        background: #c3cdd9;
    }

    .oxu-user b {
        display: block;
        font-size: 13px;
        color: var(--oxo-ink);
        line-height: 1.25;
    }

    .oxu-user small {
        display: block;
        font-size: 11.5px;
        color: var(--oxo-muted);
    }

    .oxu-row.off td {
        opacity: .62;
    }

    .oxu-row.off td:last-child,
    .oxu-row.off td:nth-child(5) {
        opacity: 1;
    }

    .oxu-mail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: #34465f;
    }

    .oxu-copy {
        width: 24px;
        height: 24px;
        border-radius: 7px;
        border: 1px solid transparent;
        background: transparent;
        color: #a0afc2;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: all .15s;
    }

    .oxu-copy:hover {
        color: var(--oxo-brand);
        border-color: rgba(194, 24, 91, .25);
        background: #fff4f8;
    }

    .oxu-pass {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 4px 2px 9px;
        border-radius: 8px;
        background: #f5f8fc;
        border: 1px solid #e8eef5;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 12px;
        color: #34465f;
    }

    .oxu-pass .mask {
        letter-spacing: 2px;
        color: #a0afc2;
    }

    .oxu-nopass {
        font-size: 11.5px;
        font-weight: 600;
        color: #c3cdd9;
    }

    .oxu-role {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        color: #5b6b82;
        background: #eef2f7;
    }

    .oxu-role i {
        font-size: 13px;
    }

    .oxu-role.salesman,
    .oxu-role.sales_man {
        color: #1f8de8;
        background: #e8f3fd;
    }

    .oxu-role.outside_salesman {
        color: #6a2fc9;
        background: #f3edff;
    }

    .oxu-role.sales_executive {
        color: #0891b2;
        background: #e3f6fa;
    }

    .oxu-role.superadmin {
        color: #c2185b;
        background: #ffe9f2;
    }

    .oxu-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        color: #0f9d63;
        background: #e5f7ef;
    }

    .oxu-status::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .oxu-status.off {
        color: #e11d48;
        background: #ffe9ee;
    }

    @media (max-width: 767.98px) {
        .oxu .oxo-seg {
            overflow-x: auto;
            max-width: 100%;
        }
    }
</style>

<div id="app">
    <div class="page-wrapper">
        <div class="content oxo oxu">

            <!-- Page Header -->
            <div class="page-header">
                <h4 class="page-title">Users</h4>
                <p class="oxo-sub">Staff accounts that sign in to the admin panel and the salesman app.</p>
            </div>

            <!-- Cards (click to filter) -->
            <!-- <div class="oxo-stats">
                <div class="oxo-stat oxo-anim" style="--c:#1f8de8" :class="{ on: !status_filter && !role_filter }"
                    @click="role_filter = ''; setStatus('')">
                    <span class="oxo-stat-ico"><i class="ti ti-users"></i></span>
                    <div><span>All users</span><b>@{{ totalUsers }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#0f9d63;animation-delay:50ms"
                    :class="{ on: status_filter === '1' }" @click="setStatus(status_filter === '1' ? '' : '1')">
                    <span class="oxo-stat-ico"><i class="ti ti-user-check"></i></span>
                    <div><span>Active</span><b>@{{ statusCounts.active || 0 }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#e11d48;animation-delay:100ms"
                    :class="{ on: status_filter === '0' }" @click="setStatus(status_filter === '0' ? '' : '0')">
                    <span class="oxo-stat-ico"><i class="ti ti-user-off"></i></span>
                    <div><span>Inactive</span><b>@{{ statusCounts.inactive || 0 }}</b></div>
                </div>
                <div class="oxo-stat oxo-anim" style="--c:#6a2fc9;animation-delay:150ms"
                    :class="{ on: role_filter === 'outside_salesman' }"
                    @click="setRole(role_filter === 'outside_salesman' ? '' : 'outside_salesman')">
                    <span class="oxo-stat-ico"><i class="ti ti-map-pin"></i></span>
                    <div><span>Outside salesmen</span><b>@{{ roleCounts.outside_salesman || 0 }}</b></div>
                </div>
            </div> -->

            <!-- List -->
            <div class="oxo-panel oxo-anim" style="animation-delay:80ms">
                <div class="oxo-toolbar">
                    <div class="oxo-search">
                        <i class="ti ti-search"></i>
                        <input type="text" placeholder="Search name, email or role..." v-model="search"
                            @input="onSearchInput" autocomplete="off" spellcheck="false">
                        <button type="button" class="clear" v-if="search" @click="search = ''; getUsers(1)"
                            aria-label="Clear search"><i class="ti ti-x"></i></button>
                    </div>

                    <!-- <div class="oxo-seg" role="tablist" aria-label="Role">
                            <button type="button" v-for="r in roleTabs" :key="'r' + r.key"
                                :class="{ active: role_filter === r.key }" @click="setRole(r.key)">
                                <i v-if="r.icon" :class="'ti ' + r.icon"></i>@{{ r.label }}<span
                                    class="n">@{{ r.key ? (roleCounts[r.key] || 0) : totalUsers }}</span>
                            </button>
                        </div> -->

                    <div class="oxo-toolbar-end">
                        <label class="mb-0">Role</label>

                        <select v-model="role_filter"
                            class="form-select"
                            @change="getUsers(1)"
                            style="min-width: 180px;">
                            <option value="">All Roles</option>
                            <option v-for="role in roleList"
                                :key="role.id"
                                :value="String(role.name)">
                                @{{ role.name }}
                            </option>
                        </select>
                    </div>


                    <div class="oxo-toolbar-end">
                        <span>Rows</span>
                        <select v-model="page_length" @change="getUsers(1)" aria-label="Rows per page">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                </div>

                <!-- Active filter chips -->
                <div class="oxo-chips" v-if="status_filter !== ''">
                    <span class="oxo-chip">
                        @{{ status_filter === '1' ? 'Active only' : 'Inactive only' }}
                        <button type="button" @click="setStatus('')" aria-label="Remove filter"><i
                                class="ti ti-x"></i></button>
                    </span>
                </div>

                <!-- Desktop table -->
                <div class="oxo-table-wrap">
                    <table class="oxo-table">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th>User</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Role</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template v-if="loading && !users.length">
                                <tr v-for="n in 8" :key="'sk' + n">
                                    <td colspan="6">
                                        <div class="oxo-skel"></div>
                                    </td>
                                </tr>
                            </template>
                            <tr v-else-if="!users || !users.length">
                                <td colspan="6">
                                    <div class="oxo-empty"><i class="ti ti-user-search"></i>No users found</div>
                                </td>
                            </tr>
                            <tr v-else v-for="(user, index) in users" :key="user.id" class="oxu-row"
                                :class="{ off: user.status != 1 }"
                                :style="{ animationDelay: (index * 20) + 'ms', opacity: loading ? .5 : 1 }">
                                <td class="oxo-num">@{{ rowNumber(index) }}</td>
                                <td>
                                    <div class="oxu-user">
                                        <span class="oxu-av" :style="{ '--c': avatarColor(user.name) }">
                                            <img v-if="user.profile_image && !brokenImg[user.id]"
                                                :src="base_url + '/storage/' + user.profile_image" alt=""
                                                v-on:error="$set(brokenImg, user.id, true)">
                                            <template v-else>@{{ initials(user.name) }}</template>
                                            <span class="dot" :class="{ off: user.status != 1 }"></span>
                                        </span>
                                        <div style="min-width:0">
                                            <b>@{{ user.name }}</b>
                                            <small v-if="user.phone"><i class="ti ti-phone"></i>
                                                @{{ user.phone }}</small>
                                            <small v-else>Joined @{{ formatShortDate(user.created_at) }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="oxu-mail" v-if="user.email">
                                        @{{ user.email }}
                                        <button type="button" class="oxu-copy" @click="copyText(user.email, 'Email')"
                                            title="Copy email" aria-label="Copy email"><i
                                                class="ti ti-copy"></i></button>
                                    </span>
                                    <span class="oxu-nopass" v-else>—</span>
                                </td>
                                <td>
                                    <span class="oxu-pass" v-if="hasPassword(user)">
                                        <span v-if="shownPass[user.id]">@{{ user.password_without_hash }}</span>
                                        <span v-else class="mask">••••••</span>
                                        <button type="button" class="oxu-copy" @click="togglePass(user)"
                                            :title="shownPass[user.id] ? 'Hide' : 'Show'"
                                            :aria-label="shownPass[user.id] ? 'Hide password' : 'Show password'"><i
                                                :class="'ti ' + (shownPass[user.id] ? 'ti-eye-off' : 'ti-eye')"></i></button>
                                        <button type="button" class="oxu-copy"
                                            @click="copyText(user.password_without_hash, 'Password')"
                                            title="Copy password" aria-label="Copy password"><i
                                                class="ti ti-copy"></i></button>
                                    </span>
                                    <span class="oxu-nopass" v-else>Not set</span>
                                </td>
                                <td>
                                    <span class="oxu-role" :class="user.user_type">
                                        <i :class="'ti ' + roleMeta(user.user_type).icon"></i>@{{ roleMeta(user.user_type).label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="oxu-status" :class="{ off: user.status != 1 }">
                                        @{{ user.status == 1 ? 'Active' : 'Inactive' }}</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Mobile cards -->
                <div class="oxo-cards">
                    <div class="oxo-empty" v-if="!loading && (!users || !users.length)">
                        <i class="ti ti-user-search"></i>No users found
                    </div>
                    <div class="oxo-card" v-for="(user, index) in users" :key="'m' + user.id"
                        :style="{ animationDelay: (index * 20) + 'ms' }">
                        <div class="oxo-card-top">
                            <div class="oxu-user">
                                <span class="oxu-av" :style="{ '--c': avatarColor(user.name) }">@{{ initials(user.name) }}<span
                                        class="dot" :class="{ off: user.status != 1 }"></span></span>
                                <div style="min-width:0">
                                    <b>@{{ user.name }}</b>
                                    <small>@{{ user.email }}</small>
                                </div>
                            </div>
                            <span class="oxu-status" :class="{ off: user.status != 1 }">
                                @{{ user.status == 1 ? 'Active' : 'Inactive' }}</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <span class="oxu-role" :class="user.user_type">@{{ roleMeta(user.user_type).label }}</span>
                            <span class="oxu-pass" v-if="hasPassword(user)">
                                <span v-if="shownPass[user.id]">@{{ user.password_without_hash }}</span>
                                <span v-else class="mask">••••••</span>
                                <button type="button" class="oxu-copy" @click="togglePass(user)"
                                    aria-label="Show or hide password"><i
                                        :class="'ti ' + (shownPass[user.id] ? 'ti-eye-off' : 'ti-eye')"></i></button>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="oxo-foot" v-if="pagination.total">
                    <span>Showing <b>@{{ pagination.from || 0 }}–@{{ pagination.to || 0 }}</b> of
                        <b>@{{ pagination.total }}</b> users</span>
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
    </div>
    <div class="modal fade" id="add_user_popup" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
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

                        <div class="row justify-content-center mb-3">
                            <div class="col-md-4 text-center">
                                <!-- Profile Image Preview -->
                                <label for="profileInput" style="cursor: pointer;">
                                    <img :src="previewImage || '/assets/img/img-1.jpg'" class="rounded-circle border"
                                        style="width: 100px; height: 100px; object-fit: cover;"
                                        alt="Profile Preview" />
                                </label>

                                <!-- Hidden File Input -->
                                <input type="file" id="profileInput" name="profile_image" class="d-none"
                                    @change="handleProfileImageUpload" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="col-form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="name" v-model="name"
                                    v-validate.initial="name" data-rules="required" placeholder="Name">
                                <span v-if="formErrors['name']"
                                    class="error text-danger">@{{ formErrors['name'] }}</span>
                                <p class="text-danger" v-if="errors.has('name')">@{{ errors.first('name') }}
                                </p>
                            </div>
                            <div class="col-md-6">
                                <label class="col-form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" name="email" v-model="email"
                                    v-validate.initial="email" data-rules="required" placeholder="Email">
                                <span v-if="formErrors['email']"
                                    class="error text-danger">@{{ formErrors['email'] }}</span>
                                <p class="text-danger" v-if="errors.has('email')">@{{ errors.first('email') }}
                                </p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label class="col-form-label">Role<span class="text-danger">*</span></label>
                                <select v-model="role_id" class="form-select" v-validate.initial="role_id"
                                    data-rules="required">
                                    <option value="">Choose</option>
                                    <option v-for="item in roleList" :value="item.id">@{{ item.name }}
                                    </option>
                                </select> <span v-if="formErrors['role_id']"
                                    class="error text-danger">@{{ formErrors['role_id'] }}</span>
                                <p class="text-danger" v-if="errors.has('role_id')">@{{ errors.first('role_id') }}
                                </p>

                            </div>
                            {{-- <div v-if="isPassword" class="col-md-6">
                                    <label class="col-form-label">Password <span class="text-danger">*</span></label>
                                    <input v-if="isPassword" type="password" class="form-control" name="password"
                                        v-model="password" v-validate.initial="password"
                                        :data-rules="isPassword ? 'required|min:6' : ''">
                                    <span v-if="formErrors['password']"
                                        class="error text-danger">@{{ formErrors['password'] }}</span>
                            <p class="text-danger" v-if="errors.has('password')">@{{ errors.first('password') }}
                            </p>
                        </div> --}}
                        <div class="col-md-6">
                            <label class="col-form-label">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="password"
                                v-model="password" v-validate.initial="password"
                                :data-rules="required">
                            <span v-if="formErrors['password']"
                                class="error text-danger">@{{ formErrors['password'] }}</span>
                            <p class="text-danger" v-if="errors.has('password')">@{{ errors.first('password') }}
                            </p>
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
@endsection

@section('script')
<script>
    var app = new Vue({
        el: '#app',
        data: {
            users: [],
            modelBtn: '',
            modelHeading: '',
            name: '',
            email: '',
            role_id: null,
            user_id: null,
            status: '',
            password: '',
            isPassword: '',
            profile_image: '',
            search: '',
            base_url: "{{ url('/') }}",
            roleList: [],

            formSubmitted: false,
            submit_button_flag: false,

            page_length: '25',
            loading: false,
            searchTimer: null,
            role_filter: '',
            status_filter: '',
            roleCounts: {},
            statusCounts: {
                active: 0,
                inactive: 0
            },
            shownPass: {},
            brokenImg: {},
            // roleTabs: [{
            //         key: '',
            //         label: 'All',
            //         icon: ''
            //     },
            //     {
            //         key: 'salesman',
            //         label: 'Salesman',
            //         icon: 'ti-truck-delivery'
            //     },
            //     {
            //         key: 'outside_salesman',
            //         label: 'Outside',
            //         icon: 'ti-map-pin'
            //     },
            //     {
            //         key: 'sales_executive',
            //         label: 'Executive',
            //         icon: 'ti-briefcase'
            //     },
            //     {
            //         key: 'superadmin',
            //         label: 'Admin',
            //         icon: 'ti-shield-star'
            //     },
            // ],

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

            previewImage: null,
        },

        computed: {
            // users matching search + status, across every role
            totalUsers: function() {
                return Object.values(this.roleCounts || {}).reduce((a, b) => a + (parseInt(b) || 0), 0);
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
            formatDate(date) {
                let options = {
                    year: 'numeric',
                    month: 'short',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                };
                return new Date(date.replace(' ', 'T')).toLocaleString('en-US', options);
            },

            handleProfileImageUpload(e) {
                const file = e.target.files[0];
                if (!file) return;

                const reader = new FileReader();
                reader.onload = e => {
                    this.previewImage = e.target.result; // show preview
                };
                reader.readAsDataURL(file);

                this.profile_image = file; // send to backend via FormData
            },

            changePage: function(page) {
                this.pagination.current_page = page;
                app.getUsers(page);
            },

            handleChangePage(e) {
                console.log(this.page_length)
                app.getUsers();
            },

            validateBeforeSubmit() {
                this.$validator.validateAll();
                console.log(this.errors);
                if (!this.errors.any()) {
                    this.createUser();
                }
            },

            createUser() {
                let formData = new FormData();
                formData.append('full_name', app.name);
                formData.append('email', app.email);
                formData.append('role_id', app.role_id);
                formData.append('status', app.status);
                formData.append("id", app.id);

                if (this.isPassword && this.password) {
                    formData.append('password', this.password);
                }

                if (this.profile_image) {
                    formData.append('profile_image', this.profile_image); // Use correct key
                }

                app.submit_button_flag = true;

                if (app.id > 0) {
                    formData.append("_method", "put");
                    formData.append("id", app.id);
                    formData.append('password', this.password);

                    axios.post('/api/update-user', formData)
                        .then(response => {
                            app.showAPIResponse(response);
                        })
                        .catch(error => {
                            app.submit_button_flag = false;
                            console.error("Error updating user:", error);
                            app.formErrors = error.response.data.errors;
                        });

                } else {

                    axios.post('/api/add-user', formData)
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
                console.log(response);
                if (response.data.code == 0) {

                    Vue.$toast.success(response.data.message, 'Success Alert');
                    app.submit_button_flag = false;
                    app.formSubmitted = true;
                    app.formErrors = {};

                    this.getUsers();
                    app.resetForm();
                    $('#add_user_popup').modal('hide');

                } else {
                    Vue.$toast.error(response.data.message, 'Error Alert');
                    app.submit_button_flag = false;
                }
                app.submit_button_flag = false;
            },

            showAddUserPopup(user) {

                if (user.id > 0) {
                    app.id = user.id;
                    app.name = user.name;
                    app.email = user.email;
                    app.role_id = user.roles && user.roles.length > 0 ? user.roles[0].id : '';
                    app.previewImage = user.profile_image ? this.base_url + '/storage/' + user.profile_image :
                        '/assets/img/img-1.jpg';
                    app.status = user.status;
                    app.isPassword = false;

                    app.formSubmitted = false;
                    app.formErrors = {};

                    app.modelHeading = 'Edit User';
                    app.modelBtn = 'Update User';

                    $('#add_user_popup').modal('show');
                } else {
                    app.resetForm();
                    app.modelHeading = 'Add User';
                    app.modelBtn = 'Add User';

                    $('#add_user_popup').modal('show');
                }
            },

            getUsers: function(page = 1) {
                if (typeof page !== 'number') page = this.pagination.current_page || 1;
                this.loading = true;
                axios.get("/api/get-users", {
                    params: {
                        page: page,
                        page_length: this.page_length,
                        search: this.search,
                        role_filter: this.role_filter,
                        status_filter: this.status_filter,
                    }
                }).then(response => {
                    const d = response.data.data || {};
                    this.users = d.users || [];
                    this.pagination = d.pagination || this.pagination;
                    if (d.role_counts) this.roleCounts = d.role_counts;
                    if (d.status_counts) this.statusCounts = d.status_counts;
                    this.loading = false;
                }).catch(error => {
                    console.error('Error loading users:', error);
                    this.loading = false;
                });
            },
            onSearchInput: function() {
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => this.getUsers(1), 350);
            },
            setRole(key) {
                this.role_filter = key;
                this.getUsers(1);
            },
            setStatus(value) {
                this.status_filter = value;
                this.getUsers(1);
            },
            rowNumber(index) {
                return (this.pagination.from || 1) + index;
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
            roleMeta(type) {
                const meta = {
                    salesman: {
                        label: 'Salesman',
                        icon: 'ti-truck-delivery'
                    },
                    sales_man: {
                        label: 'Salesman',
                        icon: 'ti-truck-delivery'
                    },
                    outside_salesman: {
                        label: 'Outside salesman',
                        icon: 'ti-map-pin'
                    },
                    sales_executive: {
                        label: 'Sales executive',
                        icon: 'ti-briefcase'
                    },
                    superadmin: {
                        label: 'Super admin',
                        icon: 'ti-shield-star'
                    },
                };
                return meta[type] || {
                    label: String(type || 'N/A').replace(/_/g, ' '),
                    icon: 'ti-user'
                };
            },
            // some old accounts store the literal string "null"
            hasPassword(user) {
                const p = user.password_without_hash;
                return p !== null && p !== undefined && p !== '' && p !== 'null';
            },
            togglePass(user) {
                this.$set(this.shownPass, user.id, !this.shownPass[user.id]);
            },
            copyText(text, what) {
                const done = () => Vue.$toast.success(what + ' copied', 'Copied');
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(done);
                } else {
                    // http fallback
                    const t = document.createElement('textarea');
                    t.value = text;
                    t.style.position = 'fixed';
                    t.style.opacity = '0';
                    document.body.appendChild(t);
                    t.select();
                    document.execCommand('copy');
                    document.body.removeChild(t);
                    done();
                }
            },
            formatShortDate(value) {
                if (!value) return '-';
                return new Date(value).toLocaleDateString(undefined, {
                    month: 'short',
                    year: 'numeric'
                });
            },

            getRoles(platform) {
                axios.get('/api/roles/list', {
                        params: {
                            platform: 'api'
                        }
                    })
                    .then(response => {
                        app.roleList = response.data.data;
                    })
                    .catch(error => {
                        console.log(error);
                    });
            },

            deleteItem(user) {
                Swal.fire({
                    title: "Are you sure you want to remove " + user.name + "?",
                    text: "You won't be able to revert this!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, delete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        axios.delete("/api/delete-user", {
                                data: {
                                    id: user.id,
                                    user_id: this.user_id
                                }
                            })
                            .then(response => {
                                app.showAPIResponse(response);
                            })
                            .catch(error => {
                                console.lo("Error deleting tag:", error);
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

            resetForm() {
                app.id = '';
                app.name = '';
                app.email = '';
                app.role_id = null;
                app.user_id = null;
                app.status = 1;
                app.password = null;
                app.isPassword = true;

                app.formSubmitted = false;
                app.formErrors = {};

                if (this.errors && this.errors.clear) {
                    this.errors.clear();
                }
            },
        },

        mounted() {
            this.getUsers();
            this.getRoles();
            this.getLoggedUserInfo();
            $('#add_user_popup').on('hidden.bs.modal', () => {
                this.resetForm();
            });
        }

    });
</script>
@endsection