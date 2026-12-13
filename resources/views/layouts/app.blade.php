<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="Divine Water - Pure, refreshing drinking water with affordable jar filling and convenient shop collection.">

    <meta name="theme-color" content="#0c2d5b">

    <title>@yield('title', 'Divine Water | Pure Drinking Water')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scroll-behavior: smooth;
        }

        .glass-header {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }

        .nav-link {
            position: relative;
            transition: color .3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 0;
            height: 2px;
            border-radius: 10px;
            background: #0891b2;
            transition: width .3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-link.active {
            color: #0891b2;
        }

        .brand-logo {
            transition: transform .3s ease;
        }

        .brand-logo:hover {
            transform: translateY(-2px);
        }

        .header-button {
            transition: all .3s ease;
        }

        .header-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(8, 145, 178, .25);
        }

        .footer-link {
            transition: all .25s ease;
        }

        .footer-link:hover {
            color: #67e8f9;
            padding-left: 5px;
        }

        .mobile-menu {
            animation: menuOpen .25s ease-out;
        }

        @keyframes menuOpen {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-white text-slate-800 antialiased">

    {{-- PREMIUM HEADER --}}
    <header class="glass-header sticky top-0 z-50 border-b border-blue-100/70 shadow-sm">

        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="brand-logo flex items-center gap-2">

                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-blue-900 to-cyan-500 text-2xl shadow-lg">
                    💧
                </span>

                <span class="text-2xl font-extrabold tracking-tight text-blue-950">
                    Divine<span class="text-cyan-500">Water.</span>
                </span>

            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden items-center gap-7 font-semibold text-slate-600 lg:flex">

                <a href="{{ route('home') }}"
                    class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Home
                </a>

                <a href="{{ route('about') }}"
                    class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                    About
                </a>

                <a href="{{ route('pricing') }}"
                    class="nav-link {{ request()->routeIs('pricing') ? 'active' : '' }}">
                    Pricing
                </a>

                <a href="{{ route('home-delivery') }}"
                    class="nav-link {{ request()->routeIs('home-delivery') ? 'active' : '' }}">
                    Home Delivery
                </a>

                <a href="{{ route('contact') }}"
                    class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                    Contact
                </a>

                {{-- ADMIN LINK --}}
                <a href="{{ route('admin.login') }}"
                    class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                    Admin
                </a>

            </div>

            {{-- Header Button --}}
            <a href="{{ route('contact') }}"
                class="header-button hidden rounded-full bg-gradient-to-r from-blue-900 to-cyan-600 px-6 py-3 font-bold text-white shadow-md lg:inline-block">
                Get In Touch →
            </a>

            {{-- Mobile Menu --}}
            <details class="relative lg:hidden">

                <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-xl bg-blue-50 text-blue-900 transition hover:bg-cyan-100">

                    <svg class="h-6 w-6" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>

                </summary>

                <div class="mobile-menu absolute right-0 top-14 w-64 rounded-2xl border border-blue-100 bg-white p-4 shadow-2xl">

                    <div class="space-y-2">

                        <a href="{{ route('home') }}"
                            class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('home') ? 'bg-blue-50 text-cyan-700' : 'text-slate-700 hover:bg-blue-50' }}">
                            Home
                        </a>

                        <a href="{{ route('about') }}"
                            class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('about') ? 'bg-blue-50 text-cyan-700' : 'text-slate-700 hover:bg-blue-50' }}">
                            About
                        </a>

                        <a href="{{ route('pricing') }}"
                            class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('pricing') ? 'bg-blue-50 text-cyan-700' : 'text-slate-700 hover:bg-blue-50' }}">
                            Pricing
                        </a>

                        <a href="{{ route('home-delivery') }}"
                            class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('home-delivery') ? 'bg-blue-50 text-cyan-700' : 'text-slate-700 hover:bg-blue-50' }}">
                            Home Delivery
                            <span class="ml-1 text-xs text-cyan-600">Soon</span>
                        </a>

                        <a href="{{ route('contact') }}"
                            class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('contact') ? 'bg-blue-50 text-cyan-700' : 'text-slate-700 hover:bg-blue-50' }}">
                            Contact
                        </a>

                        {{-- ADMIN LINK --}}
                        <a href="{{ route('admin.login') }}"
                            class="block rounded-xl px-4 py-3 font-semibold {{ request()->routeIs('admin.*') ? 'bg-blue-50 text-cyan-700' : 'text-slate-700 hover:bg-blue-50' }}">
                            Admin
                        </a>

                        <div class="border-t border-slate-100 pt-3">

                            <a href="{{ route('contact') }}"
                                class="block rounded-full bg-blue-900 px-5 py-3 text-center font-bold text-white">
                                Get In Touch →
                            </a>

                        </div>

                    </div>

                </div>

            </details>

        </nav>

    </header>


    {{-- MAIN CONTENT --}}
    <main class="min-h-screen">
        @yield('content')
    </main>


    {{-- PREMIUM FOOTER --}}
    <footer class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-slate-950 to-blue-950 text-white">

        <div class="pointer-events-none absolute -right-32 -top-32 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-6 pb-8 pt-16">

            <div class="grid gap-12 border-b border-white/10 pb-14 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Brand Information --}}
                <div>

                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2">

                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-cyan-400 text-2xl shadow-lg">
                            💧
                        </span>

                        <span class="text-2xl font-extrabold">
                            Divine<span class="text-cyan-400">Water.</span>
                        </span>

                    </a>

                    <p class="mt-6 max-w-xs text-sm leading-7 text-slate-400">
                        Pure Water. Better Living. Providing convenient
                        drinking water jar filling with affordable
                        pricing and shop collection.
                    </p>

                    <div class="mt-6 inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/10 px-4 py-2 text-sm text-cyan-300">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-cyan-400"></span>
                        Quality-focused service
                    </div>

                </div>


                {{-- Quick Links --}}
                <div>

                    <h3 class="text-lg font-bold">Quick Links</h3>

                    <div class="mt-6 space-y-4 text-sm text-slate-400">

                        <a href="{{ route('home') }}" class="footer-link block">Home</a>

                        <a href="{{ route('about') }}" class="footer-link block">About Divine Water</a>

                        <a href="{{ route('pricing') }}" class="footer-link block">Our Pricing</a>

                        <a href="{{ route('home-delivery') }}" class="footer-link block">
                            Home Delivery
                        </a>

                        <a href="{{ route('contact') }}" class="footer-link block">Contact Us</a>

                    </div>

                </div>


                {{-- Our Services --}}
                <div>

                    <h3 class="text-lg font-bold">Our Services</h3>

                    <div class="mt-6 space-y-4 text-sm text-slate-400">

                        <p class="flex items-center gap-3">
                            <span class="text-cyan-400">✦</span>
                            Drinking Water Jar Filling
                        </p>

                        <p class="flex items-center gap-3">
                            <span class="text-cyan-400">✦</span>
                            Individual Jar Collection
                        </p>

                        <p class="flex items-center gap-3">
                            <span class="text-cyan-400">✦</span>
                            Bulk Jar Collection
                        </p>

                        <p class="flex items-center gap-3">
                            <span class="text-cyan-400">✦</span>
                            Affordable Pricing
                        </p>

                        <p class="flex items-center gap-3">
                            <span class="text-cyan-400">✦</span>
                            Home Delivery – Coming Soon
                        </p>

                    </div>

                </div>


                {{-- Contact Details --}}
                <div>

                    <h3 class="text-lg font-bold">Get In Touch</h3>

                    <div class="mt-6 space-y-5 text-sm text-slate-400">

                        <div class="flex items-start gap-3">

                            <span class="text-xl text-cyan-400">📍</span>

                            <div>
                                <p class="font-semibold text-white">Our Location</p>

                                <p class="mt-1 leading-6">
                                    DIVINE WATER SHOP<br>
                                    167/14, RAJIB GANDHI ROAD,<br>
                                    KONNAGAR, HOOGHLY,<br>
                                    WEST BENGAL - 712235
                                </p>
                            </div>

                        </div>

                        <div class="flex items-start gap-3">

                            <span class="text-xl text-cyan-400">📞</span>

                            <div>
                                <p class="font-semibold text-white">Contact Number</p>

                                <p class="mt-1">
                                    <a href="tel:+917439058139" class="hover:text-cyan-400">
                                        +91 74390 58139
                                    </a>
                                </p>
                            </div>

                        </div>

                        <div class="flex items-start gap-3">

                            <span class="text-xl text-cyan-400">✉️</span>

                            <div>
                                <p class="font-semibold text-white">Email Address</p>

                                <a href="mailto:divinewaterro@gmail.com"
                                    class="mt-1 inline-block hover:text-cyan-400">
                                    divinewaterro@gmail.com
                                </a>
                            </div>

                        </div>

                        <a href="{{ route('contact') }}"
                            class="inline-flex items-center gap-2 font-semibold text-cyan-400 transition hover:text-white">
                            Contact Us <span>→</span>
                        </a>

                    </div>

                </div>

            </div>


            {{-- Bottom Footer --}}
            <div class="flex flex-col items-center justify-between gap-5 pt-8 text-center md:flex-row">

                <p class="text-sm text-slate-500">
                    © {{ date('Y') }}
                    <span class="font-semibold text-white">Divine Water.</span>
                    All rights reserved.
                </p>

                <p class="text-sm text-slate-500">
                    Pure Water. Better Living.
                </p>

                <a href="{{ route('home') }}"
                    class="text-sm font-semibold text-cyan-400 transition hover:text-white">
                    Back to Top ↑
                </a>

            </div>

        </div>

    </footer>


    {{-- WHATSAPP CHAT BUTTON --}}
    <a
        href="https://wa.me/917439058139?text=Hello%20Divine%20Water!%20%F0%9F%91%8B%20%F0%9F%92%A7%0A%0AI%20would%20like%20to%20enquire%20about%20your%20purified%20drinking%20water%20jars.%0A%0APlease%20share%20your%20current%20prices%2C%20bulk%20discounts%20for%2010%E2%80%9350%20jars%2C%20shop%20location%20and%20collection%20timings.%0A%0AThank%20you!"
        id="divineWhatsAppButton"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="Chat with Divine Water on WhatsApp"
        class="dw-whatsapp">

        <svg xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            class="dw-whatsapp-icon"
            aria-hidden="true">

            <path fill="#ffffff"
                d="M12 2C6.48 2 2 6.48 2 12c0 1.78.47 3.52 1.36 5.05L2 22l5.08-1.33A9.96 9.96 0 0 0 12 21.99h.01C17.52 21.99 22 17.51 22 12S17.52 2 12 2Zm0 18.2h-.01a8.2 8.2 0 0 1-4.18-1.14l-.3-.18-3.1.81.83-3.02-.2-.32A8.2 8.2 0 0 1 3.8 12c0-4.52 3.68-8.2 8.2-8.2 2.19 0 4.25.85 5.8 2.4a8.15 8.15 0 0 1 2.4 5.8c0 4.52-3.68 8.2-8.2 8.2Z" />

            <path fill="#16a34a"
                d="M16.58 13.72c-.25-.12-1.48-.73-1.71-.81-.23-.08-.4-.12-.56.12-.17.25-.65.81-.79.98-.15.17-.29.19-.54.06-.25-.12-1.06-.39-2.02-1.24-.75-.67-1.25-1.48-1.4-1.73-.14-.25-.02-.38.11-.5.11-.11.25-.29.37-.43.12-.15.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.35-.77-1.85-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.9 2.42 1.02 2.59.12.17 1.76 2.68 4.26 3.76.59.25 1.05.41 1.41.52.59.19 1.13.16 1.55.1.47-.07 1.48-.6 1.69-1.19.21-.59.21-1.1.15-1.21-.06-.1-.23-.17-.48-.29Z" />

        </svg>

        <span class="dw-whatsapp-label">Chat with us</span>
        <span class="dw-whatsapp-pulse"></span>

    </a>


    {{-- WHATSAPP FALLBACK POPUP --}}
    <div id="dwWhatsAppFallback" class="dw-fallback" aria-live="polite">

        <button type="button" id="dwCloseFallback"
            class="dw-close" aria-label="Close popup">&times;</button>

        <div class="dw-fallback-header">

            <div class="dw-fallback-logo">W</div>

            <div>
                <h3>Divine Water</h3>
                <span>Customer Support</span>
            </div>

        </div>

        <h4>WhatsApp not opening?</h4>

        <p>
            Continue your enquiry directly through WhatsApp Web.
        </p>

        <a
            href="https://web.whatsapp.com/send?phone=917439058139&text=Hello%20Divine%20Water!%20I%20would%20like%20to%20enquire%20about%20your%20water%20jars."
            target="_blank"
            rel="noopener noreferrer"
            class="dw-fallback-link">
            Open WhatsApp Web
        </a>

    </div>


    {{-- WHATSAPP STYLING --}}
    <style>
        .dw-whatsapp {
            position: fixed;
            right: 28px;
            bottom: 28px;
            width: 66px;
            height: 66px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #25D366, #079447);
            border: 2px solid rgba(255,255,255,.9);
            border-radius: 50%;
            color: white;
            text-decoration: none;
            z-index: 9999;
            box-shadow: 0 8px 25px rgba(37,211,102,.35),
                        0 0 25px rgba(37,211,102,.18),
                        inset 0 2px 4px rgba(255,255,255,.35);
            animation: dwFloat 3s ease-in-out infinite;
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .dw-whatsapp-icon {
            width: 39px;
            height: 39px;
            display: block;
            z-index: 2;
            transition: transform .35s ease;
        }

        @keyframes dwFloat {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }

        .dw-whatsapp:hover {
            transform: scale(1.12);
            animation: none;
            box-shadow: 0 12px 35px rgba(37,211,102,.55),
                        0 0 35px rgba(37,211,102,.35);
        }

        .dw-whatsapp:hover .dw-whatsapp-icon {
            transform: rotate(-10deg) scale(1.1);
        }

        .dw-whatsapp-pulse {
            position: absolute;
            inset: -7px;
            border: 2px solid #25D366;
            border-radius: 50%;
            animation: dwPulse 2s ease-out infinite;
            pointer-events: none;
        }

        @keyframes dwPulse {
            0% { transform: scale(.9); opacity: .8; }
            100% { transform: scale(1.5); opacity: 0; }
        }

        .dw-whatsapp-label {
            position: absolute;
            right: 78px;
            white-space: nowrap;
            padding: 10px 16px;
            border-radius: 10px;
            background: #092d45;
            color: white;
            font-size: 13px;
            font-weight: 600;
            opacity: 0;
            visibility: hidden;
            transform: translateX(10px);
            transition: .3s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,.15);
        }

        .dw-whatsapp:hover .dw-whatsapp-label {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }

        .dw-fallback {
            position: fixed;
            right: 28px;
            bottom: 110px;
            width: 300px;
            max-width: calc(100vw - 40px);
            padding: 22px;
            background: #ffffff;
            color: #172b3b;
            border: 1px solid #e5e7eb;
            border-radius: 18px;
            box-shadow: 0 15px 45px rgba(0,0,0,.2);
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transform: translateY(12px);
            transition: .3s ease;
        }

        .dw-fallback.dw-show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dw-close {
            position: absolute;
            top: 10px;
            right: 14px;
            border: none;
            background: none;
            color: #64748b;
            font-size: 25px;
            cursor: pointer;
        }

        .dw-fallback-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .dw-fallback-logo {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #16a34a;
            color: white;
            font-size: 23px;
            font-weight: bold;
        }

        .dw-fallback-header h3 {
            font-size: 16px;
            font-weight: 700;
            margin: 0;
        }

        .dw-fallback-header span {
            color: #16a34a;
            font-size: 12px;
        }

        .dw-fallback h4 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .dw-fallback p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 17px;
        }

        .dw-fallback-link {
            display: block;
            width: 100%;
            padding: 12px;
            background: #16a34a;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            transition: .3s ease;
        }

        .dw-fallback-link:hover {
            background: #087c43;
        }

        @media (max-width: 640px) {
            .dw-whatsapp {
                width: 58px;
                height: 58px;
                right: 18px;
                bottom: 20px;
            }

            .dw-whatsapp-icon {
                width: 35px;
                height: 35px;
            }

            .dw-whatsapp-label {
                display: none;
            }

            .dw-fallback {
                right: 15px;
                bottom: 90px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .dw-whatsapp,
            .dw-whatsapp-pulse {
                animation: none;
            }

            .dw-whatsapp,
            .dw-whatsapp-icon,
            .dw-fallback {
                transition: none;
            }
        }
    </style>


    {{-- WHATSAPP JAVASCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const button = document.getElementById('divineWhatsAppButton');
            const fallback = document.getElementById('dwWhatsAppFallback');
            const close = document.getElementById('dwCloseFallback');

            let fallbackTimer;

            button.addEventListener('click', function () {

                fallback.classList.remove('dw-show');

                clearTimeout(fallbackTimer);

                fallbackTimer = setTimeout(function () {

                    if (document.visibilityState === 'visible') {
                        fallback.classList.add('dw-show');
                    }

                }, 3000);
            });

            close.addEventListener('click', function () {
                fallback.classList.remove('dw-show');
                clearTimeout(fallbackTimer);
            });

            document.addEventListener('visibilitychange', function () {

                if (document.visibilityState === 'hidden') {
                    clearTimeout(fallbackTimer);
                }

            });

        });
    </script>

</body>
</html>

