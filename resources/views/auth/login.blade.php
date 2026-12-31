<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="description" content="Oxion Water - delivery tracking and management panel">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0d1b2e">

    <title>Login | Oxion</title>

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/logo/app_logo.png') }}">
    <link rel="icon" href="{{ asset('assets/logo/app_logo.png') }}" type="image/x-icon">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/logo/app_logo.png') }}">

    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.css') }}">

    <script src="{{ asset('assets/vuejs/dist/vue.js') }}"></script>
    <script src="{{ asset('assets/vuejs/axios/axios.min.js') }}"></script>
    <script src="{{ asset('assets/vuejs/vee_validate/veeValidate.js') }}"></script>
    <script>
        Vue.use(VeeValidate);
    </script>

    <link href="{{ asset('assets/vuejs/toast/vue_toast.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/vuejs/toast/vue_toast.js') }}"></script>
    <script>
        Vue.use(VueToast, {
            position: "top-right",
            duration: 5000,
            dismissible: true
        })
    </script>

    <style>
        :root {
            --ox-deep: #14233a;
            --ox-blue: #1f8de8;
            --ox-brand: #c2185b;
            --ox-brand-2: #ff4f8b;
            --ox-navy-1: #0d1b2e;
            --ox-navy-2: #12294a;
            --ox-sky: #29a8ff;
            --ox-aqua: #5fd4ff;
            --ox-foam: #f3f6fb;
            --ox-text: #10243e;
            --ox-muted: #7a8aa0;
            --ox-border: #e6ecf4;
            --ox-radius: 18px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            min-height: 100%;
            font-family: "Inter", "Segoe UI", system-ui, -apple-system, Roboto, "Helvetica Neue", Arial, sans-serif;
            color: var(--ox-text);
            background: var(--ox-foam);
            -webkit-font-smoothing: antialiased;
        }

        [v-cloak] {
            display: none;
        }

        .ox-login {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            min-height: 100vh;
            min-height: 100dvh;
        }

        /* ---------- Scene (left) ---------- */
        .ox-scene {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(620px 420px at 0% 100%, rgba(41, 168, 255, .22), transparent 70%),
                radial-gradient(560px 380px at 100% 0%, rgba(194, 24, 91, .26), transparent 70%),
                linear-gradient(165deg, var(--ox-navy-1) 0%, var(--ox-navy-2) 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(24px, 4vw, 56px);
            isolation: isolate;
        }

        .ox-scene::before {
            /* soft sun glow */
            content: "";
            position: absolute;
            width: 520px;
            height: 520px;
            right: -160px;
            top: -160px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 79, 139, .22), rgba(255, 79, 139, 0) 70%);
            z-index: -1;
        }

        .ox-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            letter-spacing: .3px;
            font-size: 18px;
        }

        .ox-brand img {
            height: 44px;
            width: 44px;
            object-fit: contain;
            background: #fff;
            border-radius: 12px;
            padding: 5px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .15);
        }

        .ox-headline {
            max-width: 520px;
            margin-top: clamp(16px, 5vh, 60px);
        }

        .ox-headline h1 {
            font-size: clamp(28px, 3.4vw, 46px);
            line-height: 1.1;
            margin: 0 0 14px;
            font-weight: 800;
            text-shadow: 0 4px 20px rgba(0, 0, 0, .25);
        }

        .ox-headline h1 span {
            background: linear-gradient(90deg, var(--ox-brand-2), #29a8ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .ox-headline p {
            margin: 0;
            font-size: clamp(14px, 1.1vw, 17px);
            opacity: .9;
            line-height: 1.6;
        }

        .ox-stats {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        .ox-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .06);
            border: 1px solid rgba(255, 255, 255, .14);
            backdrop-filter: blur(6px);
            font-size: 13px;
            font-weight: 600;
        }

        .ox-chip i {
            font-size: 16px;
            color: var(--ox-brand-2);
        }

        /* clouds */
        .ox-cloud {
            position: absolute;
            background: rgba(255, 255, 255, .08);
            border-radius: 100px;
            filter: blur(.3px);
            z-index: -1;
            left: 0;
            animation: oxDrift linear infinite;
        }

        .ox-cloud::before,
        .ox-cloud::after {
            content: "";
            position: absolute;
            background: inherit;
            border-radius: 50%;
        }

        .ox-cloud.c1 {
            width: 120px;
            height: 34px;
            top: 18%;
            animation-duration: 38s;
        }

        .ox-cloud.c1::before {
            width: 54px;
            height: 54px;
            top: -26px;
            left: 18px;
        }

        .ox-cloud.c1::after {
            width: 40px;
            height: 40px;
            top: -18px;
            left: 62px;
        }

        .ox-cloud.c2 {
            width: 90px;
            height: 26px;
            top: 34%;
            opacity: .6;
            animation-duration: 55s;
            animation-delay: -20s;
        }

        .ox-cloud.c2::before {
            width: 40px;
            height: 40px;
            top: -20px;
            left: 14px;
        }

        .ox-cloud.c2::after {
            width: 30px;
            height: 30px;
            top: -14px;
            left: 46px;
        }

        @keyframes oxDrift {
            from {
                transform: translateX(-200px);
            }

            to {
                transform: translateX(calc(100vw));
            }
        }

        /* bubbles */
        .ox-bubbles {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: -1;
        }

        .ox-bubbles span {
            position: absolute;
            bottom: -40px;
            width: var(--s, 14px);
            height: var(--s, 14px);
            left: var(--x, 50%);
            border-radius: 50%;
            background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, .9), rgba(255, 255, 255, .15) 60%, rgba(255, 255, 255, .05));
            border: 1px solid rgba(255, 255, 255, .5);
            animation: oxRise var(--d, 12s) ease-in infinite;
            animation-delay: var(--delay, 0s);
            opacity: 0;
        }

        @keyframes oxRise {
            0% {
                transform: translateY(0) translateX(0) scale(.6);
                opacity: 0;
            }

            10% {
                opacity: .9;
            }

            50% {
                transform: translateY(-50vh) translateX(18px) scale(1);
            }

            100% {
                transform: translateY(-105vh) translateX(-12px) scale(1.1);
                opacity: 0;
            }
        }

        /* delivery road + truck */
        .ox-road-wrap {
            position: relative;
            height: clamp(170px, 26vh, 240px);
            margin: 0 calc(-1 * clamp(24px, 4vw, 56px)) calc(-1 * clamp(24px, 4vw, 56px));
        }

        .ox-hills {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 52px;
            height: 120px;
            width: 100%;
        }

        .ox-road {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 56px;
            background: #0a1524;
            overflow: hidden;
            box-shadow: inset 0 6px 0 #1b3456;
        }

        .ox-road::after {
            content: "";
            position: absolute;
            left: 0;
            top: 50%;
            width: 200%;
            height: 4px;
            margin-top: -2px;
            background: repeating-linear-gradient(90deg, #ffe58a 0 34px, transparent 34px 70px);
            animation: oxRoad .9s linear infinite;
        }

        @keyframes oxRoad {
            to {
                transform: translateX(-70px);
            }
        }

        .ox-truck {
            position: absolute;
            bottom: 34px;
            left: 50%;
            width: clamp(230px, 26vw, 320px);
            transform: translateX(-50%);
            animation: oxTruckIn 2.2s cubic-bezier(.2, .8, .2, 1) both;
            filter: drop-shadow(0 10px 12px rgba(0, 0, 0, .4));
        }

        .ox-truck svg {
            width: 100%;
            height: auto;
            display: block;
            animation: oxBob .45s ease-in-out infinite alternate;
        }

        @keyframes oxTruckIn {
            from {
                transform: translateX(-160%);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @keyframes oxBob {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-2px);
            }
        }

        .ox-wheel {
            transform-box: fill-box;
            transform-origin: center;
            animation: oxSpin .6s linear infinite;
        }

        @keyframes oxSpin {
            to {
                transform: rotate(360deg);
            }
        }

        .ox-cargo-bottle {
            transform-box: fill-box;
            transform-origin: bottom center;
            animation: oxJiggle 1.1s ease-in-out infinite;
        }

        .ox-cargo-bottle:nth-child(2) {
            animation-delay: .2s;
        }

        .ox-cargo-bottle:nth-child(3) {
            animation-delay: .4s;
        }

        .ox-cargo-bottle:nth-child(4) {
            animation-delay: .1s;
        }

        .ox-cargo-bottle:nth-child(5) {
            animation-delay: .3s;
        }

        @keyframes oxJiggle {

            0%,
            100% {
                transform: rotate(0);
            }

            50% {
                transform: rotate(-2deg) translateY(-1px);
            }
        }

        .ox-speed {
            position: absolute;
            height: 3px;
            border-radius: 3px;
            background: rgba(255, 79, 139, .6);
            animation: oxSpeed 1s linear infinite;
        }

        @keyframes oxSpeed {
            from {
                transform: translateX(0);
                opacity: .9;
            }

            to {
                transform: translateX(-80px);
                opacity: 0;
            }
        }

        /* ---------- Form panel (right) ---------- */
        .ox-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: clamp(20px, 4vw, 56px);
            background:
                radial-gradient(800px 400px at 100% 0%, rgba(194, 24, 91, .07), transparent 60%),
                radial-gradient(600px 300px at 0% 100%, rgba(41, 168, 255, .10), transparent 60%),
                var(--ox-foam);
            overflow: hidden;
        }

        .ox-card {
            width: 100%;
            max-width: 440px;
            background: rgba(255, 255, 255, .9);
            backdrop-filter: blur(10px);
            border: 1px solid var(--ox-border);
            border-radius: 24px;
            padding: clamp(24px, 3.2vw, 40px);
            box-shadow: 0 30px 60px -24px rgba(20, 35, 58, .28), 0 8px 20px -10px rgba(20, 35, 58, .12);
            animation: oxCardIn .8s .15s cubic-bezier(.2, .8, .2, 1) both;
            position: relative;
            z-index: 1;
        }

        @keyframes oxCardIn {
            from {
                opacity: 0;
                transform: translateY(24px) scale(.98);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .ox-card-head {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 26px;
        }

        /* filling bottle logo */
        .ox-bottle {
            flex: 0 0 auto;
            width: 54px;
            height: 72px;
        }

        .ox-bottle .ox-water {
            animation: oxFill 4s ease-in-out infinite;
        }

        .ox-bottle .ox-wave {
            animation: oxWaveX 1.6s linear infinite;
        }

        @keyframes oxFill {
            0% {
                transform: translateY(46px);
            }

            45%,
            75% {
                transform: translateY(6px);
            }

            100% {
                transform: translateY(46px);
            }
        }

        @keyframes oxWaveX {
            to {
                transform: translateX(-40px);
            }
        }

        .ox-card-head h2 {
            margin: 0 0 4px;
            font-size: clamp(22px, 2vw, 26px);
            font-weight: 800;
            color: var(--ox-deep);
        }

        .ox-card-head p {
            margin: 0;
            color: var(--ox-muted);
            font-size: 14px;
        }

        .ox-field {
            margin-bottom: 18px;
        }

        .ox-field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #3b4a60;
        }

        .ox-input {
            position: relative;
        }

        .ox-input>i:first-child {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 19px;
            color: #8aa3bf;
            transition: color .2s;
            pointer-events: none;
        }

        .ox-input input {
            width: 100%;
            height: 52px;
            border: 1.5px solid var(--ox-border);
            border-radius: 14px;
            padding: 0 48px 0 46px;
            font-size: 15px;
            color: var(--ox-text);
            background: #fafbfd;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .ox-input input::placeholder {
            color: #a7b8cc;
        }

        .ox-input input:focus {
            border-color: var(--ox-brand-2);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(255, 79, 139, .14);
        }

        .ox-input:focus-within>i:first-child {
            color: var(--ox-brand);
        }

        .ox-input.has-error input {
            border-color: #ef4d5e;
            box-shadow: 0 0 0 4px rgba(239, 77, 94, .12);
        }

        .ox-error {
            color: #e03a4d;
            font-size: 12px;
            margin-top: 6px;
        }

        .ox-eye {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            color: #7b93ae;
            cursor: pointer;
            font-size: 19px;
            display: grid;
            place-items: center;
        }

        .ox-eye:hover {
            background: #fdeef4;
            color: var(--ox-brand);
        }

        .ox-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin: 4px 0 22px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .ox-check {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: #3c5677;
            user-select: none;
        }

        .ox-check input {
            width: 18px;
            height: 18px;
            accent-color: var(--ox-brand);
            cursor: pointer;
        }

        .ox-link {
            color: var(--ox-brand);
            font-weight: 600;
            text-decoration: none;
        }

        .ox-link:hover {
            text-decoration: underline;
        }

        .ox-btn {
            position: relative;
            width: 100%;
            height: 54px;
            border: 0;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: .3px;
            color: #fff;
            cursor: pointer;
            overflow: hidden;
            background: linear-gradient(135deg, var(--ox-brand), var(--ox-brand-2));
            box-shadow: 0 12px 24px -8px rgba(194, 24, 91, .5);
            transition: transform .15s, box-shadow .2s, filter .2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .ox-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 28px -8px rgba(194, 24, 91, .55);
        }

        .ox-btn:active {
            transform: translateY(1px);
        }

        .ox-btn:disabled {
            cursor: progress;
            filter: saturate(.8);
        }

        .ox-btn::after {
            /* water shimmer */
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .45), transparent);
            transform: skewX(-20deg);
            animation: oxShine 3.2s ease-in-out infinite;
        }

        @keyframes oxShine {

            0%,
            60% {
                left: -60%;
            }

            100% {
                left: 130%;
            }
        }

        .ox-spinner {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2.5px solid rgba(255, 255, 255, .45);
            border-top-color: #fff;
            animation: oxSpin .7s linear infinite;
        }

        .ox-foot {
            text-align: center;
            margin-top: 24px;
            color: var(--ox-muted);
            font-size: 13px;
        }

        /* decorative drops on the form side */
        .ox-drop {
            position: absolute;
            width: 22px;
            height: 22px;
            background: linear-gradient(160deg, var(--ox-brand-2), var(--ox-blue));
            border-radius: 0 50% 50% 50%;
            transform: rotate(45deg);
            opacity: .18;
            animation: oxFloat 6s ease-in-out infinite;
        }

        .ox-drop.d1 {
            top: 12%;
            left: 10%;
        }

        .ox-drop.d2 {
            bottom: 14%;
            right: 12%;
            width: 34px;
            height: 34px;
            animation-delay: -2s;
        }

        .ox-drop.d3 {
            top: 20%;
            right: 18%;
            width: 14px;
            height: 14px;
            animation-delay: -4s;
        }

        @keyframes oxFloat {

            0%,
            100% {
                transform: rotate(45deg) translateY(0);
            }

            50% {
                transform: rotate(45deg) translate(-8px, -12px);
            }
        }

        /* success overlay */
        .ox-success {
            text-align: center;
            padding: 20px 0;
        }

        .ox-success i {
            font-size: 56px;
            color: #18b981;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 991.98px) {
            .ox-login {
                grid-template-columns: 1fr;
            }

            .ox-scene {
                min-height: auto;
                padding-bottom: 0;
            }

            .ox-headline {
                margin-top: 18px;
            }

            .ox-headline p {
                max-width: 520px;
            }

            .ox-road-wrap {
                height: 170px;
                margin-top: 18px;
            }

            .ox-panel {
                padding-top: 0;
                margin-top: -28px;
                background: transparent;
                overflow: visible;
            }

            body {
                background: var(--ox-foam);
            }

            .ox-card {
                margin-bottom: 24px;
            }
        }

        @media (max-width: 575.98px) {
            .ox-scene {
                padding: 20px 18px 0;
            }

            .ox-road-wrap {
                margin: 14px -18px 0;
                height: 140px;
            }

            .ox-truck {
                width: 210px;
                bottom: 30px;
            }

            .ox-road {
                height: 48px;
            }

            .ox-hills {
                bottom: 44px;
            }

            .ox-stats {
                display: none;
            }

            .ox-headline h1 {
                font-size: 26px;
            }

            .ox-headline p {
                font-size: 13.5px;
            }

            .ox-panel {
                padding: 0 14px;
            }

            .ox-card {
                border-radius: 20px;
                padding: 22px 18px;
            }

            .ox-card-head {
                margin-bottom: 20px;
            }

            .ox-bottle {
                width: 44px;
                height: 60px;
            }
        }

        @media (max-height: 620px) and (min-width: 992px) {
            .ox-stats {
                display: none;
            }

            .ox-road-wrap {
                height: 150px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>
</head>

<body>
    <div class="ox-login" id="app">

        <!-- ===== Animated delivery scene ===== -->
        <section class="ox-scene" aria-hidden="false">
            <div class="ox-cloud c1"></div>
            <div class="ox-cloud c2"></div>

            <div class="ox-bubbles" aria-hidden="true">
                <span style="--x:8%;--s:12px;--d:11s;--delay:0s"></span>
                <span style="--x:22%;--s:20px;--d:14s;--delay:3s"></span>
                <span style="--x:38%;--s:10px;--d:10s;--delay:6s"></span>
                <span style="--x:55%;--s:16px;--d:13s;--delay:1.5s"></span>
                <span style="--x:70%;--s:24px;--d:16s;--delay:4s"></span>
                <span style="--x:84%;--s:12px;--d:12s;--delay:7s"></span>
                <span style="--x:93%;--s:18px;--d:15s;--delay:2s"></span>
            </div>

            <div>
                <div class="ox-brand">
                    <img src="{{ asset('assets/logo/app_logo.png') }}" alt="Oxion logo">
                    <span>Oxion Water</span>
                </div>

                <div class="ox-headline">
                    <h1>Pure water,<br><span>delivered on time.</span></h1>
                    <p>Track orders, routes, deliveries and payments from one place, from the plant to every
                        customer's doorstep.</p>
                    <div class="ox-stats">
                        <span class="ox-chip"><i class="ti ti-truck-delivery"></i> Live deliveries</span>
                        <span class="ox-chip"><i class="ti ti-droplet"></i> Bottle tracking</span>
                        <span class="ox-chip"><i class="ti ti-chart-bar"></i> Smart reports</span>
                    </div>
                </div>
            </div>

            <div class="ox-road-wrap" aria-hidden="true">
                <!-- hills / water waves -->
                <svg class="ox-hills" viewBox="0 0 1200 120" preserveAspectRatio="none">
                    <path d="M0 70 C 150 20 300 20 450 60 S 750 110 900 60 S 1100 20 1200 50 V120 H0 Z"
                        fill="rgba(41,168,255,.14)" />
                    <path d="M0 90 C 200 50 350 60 520 85 S 850 120 1000 80 S 1150 70 1200 80 V120 H0 Z"
                        fill="rgba(41,168,255,.22)" />
                </svg>

                <div class="ox-road"></div>

                <div class="ox-truck">
                    <span class="ox-speed" style="width:40px;left:-46px;top:38%"></span>
                    <span class="ox-speed" style="width:26px;left:-34px;top:55%;animation-delay:.3s"></span>
                    <span class="ox-speed" style="width:34px;left:-40px;top:70%;animation-delay:.6s"></span>

                    <svg viewBox="0 0 320 150" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="gBottle" x1="0" x2="1">
                                <stop offset="0" stop-color="#7fdcff" />
                                <stop offset=".55" stop-color="#2aa6f5" />
                                <stop offset="1" stop-color="#1680d6" />
                            </linearGradient>
                            <linearGradient id="gCab" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#ff4f8b" />
                                <stop offset="1" stop-color="#c2185b" />
                            </linearGradient>
                        </defs>

                        <!-- flatbed / cargo frame -->
                        <rect x="8" y="98" width="200" height="14" rx="3" fill="#1b3456" />
                        <rect x="10" y="40" width="6" height="60" rx="2" fill="#1b3456" />
                        <rect x="200" y="40" width="6" height="60" rx="2" fill="#1b3456" />
                        <rect x="10" y="68" width="196" height="4" rx="2" fill="#1b3456" opacity=".7" />

                        <!-- bottles bottom row -->
                        <g>
                            <g class="ox-cargo-bottle">
                                <rect x="22" y="72" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="33" y="66" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="27" y="78" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                            <g class="ox-cargo-bottle">
                                <rect x="60" y="72" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="71" y="66" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="65" y="78" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                            <g class="ox-cargo-bottle">
                                <rect x="98" y="72" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="109" y="66" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="103" y="78" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                            <g class="ox-cargo-bottle">
                                <rect x="136" y="72" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="147" y="66" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="141" y="78" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                            <g class="ox-cargo-bottle">
                                <rect x="166" y="72" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="177" y="66" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="171" y="78" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                        </g>
                        <!-- bottles top row -->
                        <g>
                            <g class="ox-cargo-bottle">
                                <rect x="40" y="40" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="51" y="34" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="45" y="46" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                            <g class="ox-cargo-bottle">
                                <rect x="80" y="40" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="91" y="34" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="85" y="46" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                            <g class="ox-cargo-bottle">
                                <rect x="120" y="40" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="131" y="34" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="125" y="46" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                            <g class="ox-cargo-bottle">
                                <rect x="158" y="40" width="34" height="26" rx="8" fill="url(#gBottle)" />
                                <rect x="169" y="34" width="12" height="7" rx="2" fill="#c2185b" />
                                <rect x="163" y="46" width="5" height="14" rx="2.5" fill="#fff" opacity=".55" />
                            </g>
                        </g>

                        <!-- cab -->
                        <path d="M212 54 h46 c10 0 16 4 22 12 l22 28 c4 5 6 9 6 14 v10 c0 4 -3 6 -6 6 H212 Z"
                            fill="url(#gCab)" stroke="#0d1b2e" stroke-width="3" />
                        <path d="M226 64 h30 c6 0 10 2 14 7 l14 19 H226 Z" fill="#9fe0ff" stroke="#0d1b2e"
                            stroke-width="2.5" />
                        <path d="M232 70 l10 0 -14 18 -4 0 Z" fill="#fff" opacity=".6" />
                        <rect x="212" y="100" width="98" height="8" fill="#8e0f42" />
                        <rect x="296" y="104" width="12" height="6" rx="2" fill="#ffd25a" />
                        <circle cx="238" cy="98" r="0" />
                        <!-- logo drop on door -->
                        <path d="M246 108 c0 0 -6 -7 -6 -11 a6 6 0 0 1 12 0 c0 4 -6 11 -6 11 Z" fill="#ffffff"
                            transform="translate(0,-10)" />

                        <!-- wheels -->
                        <g class="ox-wheel">
                            <circle cx="60" cy="122" r="18" fill="#1a2b3f" />
                            <circle cx="60" cy="122" r="8" fill="#c8d6e5" />
                            <rect x="58" y="106" width="4" height="32" rx="2" fill="#8094aa" />
                            <rect x="44" y="120" width="32" height="4" rx="2" fill="#8094aa" />
                        </g>
                        <g class="ox-wheel">
                            <circle cx="160" cy="122" r="18" fill="#1a2b3f" />
                            <circle cx="160" cy="122" r="8" fill="#c8d6e5" />
                            <rect x="158" y="106" width="4" height="32" rx="2" fill="#8094aa" />
                            <rect x="144" y="120" width="32" height="4" rx="2" fill="#8094aa" />
                        </g>
                        <g class="ox-wheel">
                            <circle cx="270" cy="122" r="18" fill="#1a2b3f" />
                            <circle cx="270" cy="122" r="8" fill="#c8d6e5" />
                            <rect x="268" y="106" width="4" height="32" rx="2" fill="#8094aa" />
                            <rect x="254" y="120" width="32" height="4" rx="2" fill="#8094aa" />
                        </g>
                    </svg>
                </div>
            </div>
        </section>

        <!-- ===== Login form ===== -->
        <main class="ox-panel">
            <span class="ox-drop d1"></span>
            <span class="ox-drop d2"></span>
            <span class="ox-drop d3"></span>

            <div class="ox-card" v-cloak>
                <div class="ox-card-head">
                    <!-- animated filling bottle -->
                    <svg class="ox-bottle" viewBox="0 0 54 72" aria-hidden="true">
                        <defs>
                            <clipPath id="bottleClip">
                                <path
                                    d="M20 4 h14 v8 c0 2 2 3 4 5 c6 5 10 10 10 18 v26 c0 6 -4 9 -10 9 H16 c-6 0 -10 -3 -10 -9 V35 c0 -8 4 -13 10 -18 c2 -2 4 -3 4 -5 Z" />
                            </clipPath>
                            <linearGradient id="gFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#5fd4ff" />
                                <stop offset="1" stop-color="#0a6cc9" />
                            </linearGradient>
                        </defs>
                        <g clip-path="url(#bottleClip)">
                            <rect x="0" y="0" width="54" height="72" fill="#eaf6ff" />
                            <g class="ox-water">
                                <g class="ox-wave">
                                    <path
                                        d="M0 22 q10 -6 20 0 t20 0 t20 0 t20 0 t20 0 V90 H0 Z"
                                        fill="url(#gFill)" />
                                </g>
                            </g>
                        </g>
                        <path
                            d="M20 4 h14 v8 c0 2 2 3 4 5 c6 5 10 10 10 18 v26 c0 6 -4 9 -10 9 H16 c-6 0 -10 -3 -10 -9 V35 c0 -8 4 -13 10 -18 c2 -2 4 -3 4 -5 Z"
                            fill="none" stroke="#1f8de8" stroke-width="2.5" />
                        <rect x="18" y="1" width="18" height="6" rx="2" fill="#c2185b" />
                        <rect x="12" y="34" width="4" height="22" rx="2" fill="#fff" opacity=".7" />
                    </svg>
                    <div>
                        <h2>Welcome back</h2>
                        <p>Sign in to manage your water deliveries.</p>
                    </div>
                </div>

                <form @submit.prevent="validateBeforeSubmit" v-if="!formSubmitted" method="post" novalidate>
                    <div class="ox-field">
                        <label for="email">Email address</label>
                        <div class="ox-input" :class="{ 'has-error': errors.has('email') }">
                            <i class="ti ti-mail"></i>
                            <input id="email" type="email" name="email" v-model="email"
                                v-validate="'required|email'" placeholder="you@example.com"
                                autocomplete="username" autofocus>
                        </div>
                        <div class="ox-error" v-if="errors.has('email')">@{{ errors.first('email') }}</div>
                    </div>

                    <div class="ox-field">
                        <label for="password">Password</label>
                        <div class="ox-input" :class="{ 'has-error': errors.has('password') }">
                            <i class="ti ti-lock"></i>
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password"
                                v-model="password" v-validate="'required'" placeholder="Enter your password"
                                autocomplete="current-password">
                            <button type="button" class="ox-eye" @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'">
                                <i class="ti" :class="showPassword ? 'ti-eye' : 'ti-eye-off'"></i>
                            </button>
                        </div>
                        <div class="ox-error" v-if="errors.has('password')">@{{ errors.first('password') }}</div>
                    </div>

                    <div class="ox-row">
                        <label class="ox-check">
                            <input type="checkbox" checked>
                            <span>Remember me</span>
                        </label>
                        <a href="#" class="ox-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="ox-btn" :disabled="loading">
                        <span v-if="loading" class="ox-spinner"></span>
                        <i v-else class="ti ti-truck-delivery" style="font-size:20px"></i>
                        <span>@{{ loading ? 'Signing in...' : 'Sign In' }}</span>
                    </button>
                </form>

                <div class="ox-success" v-else>
                    <i class="ti ti-circle-check"></i>
                    <p>Signed in. Redirecting...</p>
                </div>

                <div class="ox-foot">Copyright &copy; {{ date('Y') }} Oxion Water. All rights reserved.</div>
            </div>
        </main>
    </div>

    <script>
        var app = new Vue({
            el: '#app',

            data: {
                base_url: "{{ url('/') }}",
                formSubmitted: false,
                loading: false,
                showPassword: false,
                email: "",
                password: "",
                formErrors: {},
            },

            methods: {
                validateBeforeSubmit() {
                    // This VeeValidate build validates synchronously (no promise);
                    // newer builds return a promise. Handle both.
                    const result = this.$validator.validateAll();
                    if (result && typeof result.then === 'function') {
                        result.then((valid) => {
                            if (valid) this.loginApi();
                        });
                    } else if (!this.errors.any()) {
                        this.loginApi();
                    }
                },

                loginApi() {
                    this.loading = true;

                    axios.post('/user-authentication', {
                            "email": this.email,
                            "password": this.password,
                        })
                        .then((response) => {
                            if (response.data.code == 0) {
                                Vue.$toast.success(response.data.message, 'Success Alert');
                                window.localStorage.setItem('user', JSON.stringify(response.data));

                                const userType = response.data.data.user_type;
                                if (userType === 'superadmin') {
                                    window.location.replace(this.base_url + "/admin/dashboard");
                                }

                                this.formSubmitted = true;
                                this.formErrors = {};
                            } else {
                                Vue.$toast.error(response.data.message, 'Danger Alert');
                            }
                        })
                        .catch(() => {
                            Vue.$toast.error('Unable to sign in. Please try again.', 'Danger Alert');
                        })
                        .finally(() => {
                            this.loading = false;
                        });
                },
            },
        });
    </script>
</body>

</html>
