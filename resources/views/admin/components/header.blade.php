        <!-- Header -->
        <div class="header ox-header">

            <!-- Logo + collapse -->
            <div class="header-left active">
                <a href="{{ route('admin-dashboard') }}" class="logo logo-normal ox-logo">
                    <span class="ox-logo-mark">
                        <img src="{{ asset('assets/logo/app_logo.png') }}" alt="Oxion">
                    </span>
                    <span class="ox-logo-text">
                        <strong>Oxion</strong>
                        <small>Water Track</small>
                    </span>
                </a>
                <a href="{{ route('admin-dashboard') }}" class="logo-small ox-logo">
                    <span class="ox-logo-mark">
                        <img src="{{ asset('assets/logo/app_logo.png') }}" alt="Oxion">
                    </span>
                </a>
                <a id="toggle_btn" href="javascript:void(0);" title="Collapse menu">
                    <i class="ti ti-layout-sidebar-left-collapse"></i>
                </a>
            </div>
            <!-- /Logo -->

            <a id="mobile_btn" class="mobile_btn" href="#sidebar" aria-label="Open menu">
                <span class="bar-icon">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </a>

            <div class="ox-header-main">
                <!-- Page title + breadcrumb (filled by script below) -->
                <div class="ox-title">
                    <h1 id="ox_page_title">Dashboard</h1>
                    <nav class="ox-crumbs" aria-label="breadcrumb">
                        <a href="{{ route('admin-dashboard') }}"><i class="ti ti-home"></i></a>
                        <span id="ox_crumb_group" class="ox-crumb d-none"></span>
                        <span id="ox_crumb_page" class="ox-crumb">Dashboard</span>
                    </nav>
                </div>

                <div class="ox-actions">
                    <div class="ox-chip ox-date d-none d-md-inline-flex">
                        <i class="ti ti-calendar-event"></i>
                        <span id="ox_today"></span>
                    </div>
                    <div class="ox-chip ox-clock d-none d-lg-inline-flex">
                        <i class="ti ti-clock"></i>
                        <span id="ox_clock"></span>
                    </div>

                    <button type="button" class="ox-icon-btn d-none d-sm-inline-flex" id="ox_fullscreen"
                        title="Full screen">
                        <i class="ti ti-maximize"></i>
                    </button>

                    <!-- Profile -->
                    <div class="dropdown ox-profile">
                        <a href="javascript:void(0);" class="ox-profile-btn" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <span class="ox-avatar">
                                <img id="user_image_header" alt="Profile"
                                    src="https://cdn-icons-png.freepik.com/512/9703/9703596.png">
                                <span class="ox-online"></span>
                            </span>
                            <span class="ox-profile-meta d-none d-md-flex">
                                <strong id="ox_header_name">Super Admin</strong>
                                <small id="ox_header_role">Administrator</small>
                            </span>
                            <i class="ti ti-chevron-down d-none d-md-inline"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end ox-dropdown">
                            <div class="ox-dropdown-head">
                                <span class="ox-greet" id="ox_greeting">Welcome back</span>
                                <strong id="ox_dd_name">Super Admin</strong>
                            </div>
                            <a class="dropdown-item" href="{{ route('admin-dashboard') }}">
                                <i class="ti ti-layout-dashboard"></i> Dashboard
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item ox-logout" href="javascript:void(0);" onclick="logoutUser()">
                                <i class="ti ti-logout"></i> Logout
                            </a>
                        </div>
                    </div>
                    <!-- /Profile -->
                </div>
            </div>
        </div>
        <!-- /Header -->

        <script>
            function logoutUser() {
                fetch("{{ route('api.logout') }}", {
                        method: "GET",
                        headers: {
                            "Content-Type": "application/json"
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.code == 0) {
                            window.localStorage.clear();
                            window.location.href = "/login";
                        }
                    })
                    .catch(error => console.error("Error:", error));
            }

            (function() {
                function ready(fn) {
                    if (document.readyState !== 'loading') fn();
                    else document.addEventListener('DOMContentLoaded', fn);
                }

                function setText(id, value) {
                    var el = document.getElementById(id);
                    if (el && value) el.textContent = value;
                }

                ready(function() {
                    // ---- user info from login payload ----
                    try {
                        var user = JSON.parse(window.localStorage.getItem('user') || 'null');
                        if (user && user.data) {
                            var roles = {
                                superadmin: 'Super Admin',
                                sales_head: 'Sales Head'
                            };
                            var name = user.data.name || 'User';
                            setText('ox_header_name', name);
                            setText('ox_dd_name', name);
                            setText('ox_header_role', roles[user.data.user_type] || 'Employee');
                            if (user.data.user_image) {
                                document.getElementById('user_image_header').src =
                                    "{{ url('/') }}/storage/" + user.data.user_image;
                            }
                        }
                    } catch (e) {}

                    // ---- greeting + date + clock ----
                    var now = new Date();
                    var h = now.getHours();
                    setText('ox_greeting', h < 12 ? 'Good morning' : (h < 17 ? 'Good afternoon' : 'Good evening'));
                    setText('ox_today', now.toLocaleDateString(undefined, {
                        weekday: 'short',
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    }));

                    function tick() {
                        setText('ox_clock', new Date().toLocaleTimeString(undefined, {
                            hour: '2-digit',
                            minute: '2-digit'
                        }));
                    }
                    tick();
                    setInterval(tick, 30000);

                    // ---- page title + breadcrumb from the active menu item ----
                    var activeLeaf = document.querySelector('#sidebar li.submenu > ul a.active');
                    var activeTop = document.querySelector('#sidebar .sidebar-menu li:not(.submenu) > a.active');
                    var pageTitleEl = document.querySelector('.page-wrapper .page-title');
                    var title = null,
                        group = null;

                    // a page can set its own title/breadcrumb: <div data-ox-title="..." data-ox-group="...">
                    var forced = document.querySelector('[data-ox-title]');
                    if (forced) {
                        title = forced.getAttribute('data-ox-title');
                        group = forced.getAttribute('data-ox-group');
                    } else if (activeLeaf) {
                        title = activeLeaf.textContent.trim();
                        var parent = activeLeaf.closest('li.submenu');
                        var parentLabel = parent && parent.querySelector(':scope > a span:not(.menu-arrow)');
                        group = parentLabel ? parentLabel.textContent.trim() : null;
                    } else if (activeTop) {
                        title = activeTop.textContent.trim();
                    }
                    if (!title && pageTitleEl) title = pageTitleEl.textContent.trim();

                    if (title) {
                        setText('ox_page_title', title);
                        setText('ox_crumb_page', title);
                        document.title = title + ' | Oxion';
                    }
                    if (group) {
                        var g = document.getElementById('ox_crumb_group');
                        g.textContent = group;
                        g.classList.remove('d-none');
                    }

                    // ---- fullscreen ----
                    var fs = document.getElementById('ox_fullscreen');
                    if (fs) {
                        fs.addEventListener('click', function() {
                            if (!document.fullscreenElement) {
                                document.documentElement.requestFullscreen && document.documentElement
                                    .requestFullscreen();
                            } else {
                                document.exitFullscreen && document.exitFullscreen();
                            }
                        });
                        document.addEventListener('fullscreenchange', function() {
                            fs.querySelector('i').className = document.fullscreenElement ?
                                'ti ti-minimize' : 'ti ti-maximize';
                        });
                    }
                });
            })();
        </script>
