<!DOCTYPE html>
<html lang="en">
@include('admin.layout.heads')

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <div class="preloader ox-pl" role="status" aria-label="Loading">
            <div class="ox-pl-stage">
                <div class="ox-pl-orb">
                    <span class="ox-pl-ring"></span>
                    <span class="ox-pl-ring ox-pl-ring--2"></span>
                    <div class="ox-pl-tank">
                        <div class="ox-pl-water">
                            <svg class="ox-pl-wave ox-pl-wave--back" viewBox="0 0 240 20" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0 10 Q30 0 60 10 T120 10 T180 10 T240 10 V20 H0Z" />
                            </svg>
                            <svg class="ox-pl-wave ox-pl-wave--front" viewBox="0 0 240 20" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0 10 Q30 20 60 10 T120 10 T180 10 T240 10 V20 H0Z" />
                            </svg>
                            <span class="ox-pl-bubble" style="--x:28%;--d:0s;--s:6px"></span>
                            <span class="ox-pl-bubble" style="--x:52%;--d:.7s;--s:4px"></span>
                            <span class="ox-pl-bubble" style="--x:70%;--d:1.3s;--s:7px"></span>
                            <span class="ox-pl-bubble" style="--x:40%;--d:1.9s;--s:5px"></span>
                        </div>
                        <img class="ox-pl-logo" src="{{ asset('assets/logo/app_logo.png') }}" alt="Oxion">
                    </div>
                    <span class="ox-pl-drop"></span>
                </div>

                <div class="ox-pl-road" aria-hidden="true">
                    <svg class="ox-pl-truck" viewBox="0 0 92 46">
                        <!-- cargo bed with water bottles -->
                        <rect x="2" y="24" width="56" height="12" rx="2" fill="#0f2747" />
                        <g class="ox-pl-bottles">
                            <path d="M8 24 V12 q0-3 3-3 h1 v-3 h4 v3 h1 q3 0 3 3 V24Z" fill="#29a8ff" />
                            <path d="M23 24 V12 q0-3 3-3 h1 v-3 h4 v3 h1 q3 0 3 3 V24Z" fill="#1f8de8" />
                            <path d="M38 24 V12 q0-3 3-3 h1 v-3 h4 v3 h1 q3 0 3 3 V24Z" fill="#29a8ff" />
                            <rect x="12" y="4" width="4" height="2.5" rx="1" fill="#c2185b" />
                            <rect x="27" y="4" width="4" height="2.5" rx="1" fill="#c2185b" />
                            <rect x="42" y="4" width="4" height="2.5" rx="1" fill="#c2185b" />
                        </g>
                        <!-- cab -->
                        <path d="M58 14 h16 l12 12 v10 h-28Z" fill="#c2185b" />
                        <path d="M62 17 h10 l8 8 h-18Z" fill="#dff1ff" />
                        <rect x="84" y="30" width="5" height="3" rx="1" fill="#ffd166" />
                        <!-- wheels -->
                        <g class="ox-pl-wheel" style="transform-origin:18px 38px">
                            <circle cx="18" cy="38" r="6" fill="#0f2747" />
                            <circle cx="18" cy="38" r="2.4" fill="#cfd8e3" />
                            <rect x="17.3" y="33" width="1.4" height="10" fill="#cfd8e3" />
                        </g>
                        <g class="ox-pl-wheel" style="transform-origin:72px 38px">
                            <circle cx="72" cy="38" r="6" fill="#0f2747" />
                            <circle cx="72" cy="38" r="2.4" fill="#cfd8e3" />
                            <rect x="71.3" y="33" width="1.4" height="10" fill="#cfd8e3" />
                        </g>
                    </svg>
                    <span class="ox-pl-lane"></span>
                </div>

                <div class="ox-pl-text">
                    <strong>Oxion <span>Water Track</span></strong>
                    <small>Delivering pure water<span class="ox-pl-dots"><i>.</i><i>.</i><i>.</i></span></small>
                </div>
            </div>
        </div>


        @include('admin.components.header')
        @include('admin.components.sidebar')


        @yield('main-content')

        <!-- /Main Wrapper -->
        @include('admin.layout.scripts')

        @yield('script')
    </div>

</body>

</html>
