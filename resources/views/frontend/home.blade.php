
@extends('layouts.app')

@section('title', 'Divine Water | Pure Drinking Water')

@section('content')

<style>
    @keyframes gradientFlow {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(45px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes fadeLeft {
        from { opacity: 0; transform: translateX(-50px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes fadeRight {
        from { opacity: 0; transform: translateX(50px); }
        to { opacity: 1; transform: translateX(0); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-22px); }
    }

    @keyframes rotateSlow {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes ripple {
        0% { transform: scale(.85); opacity: .7; }
        100% { transform: scale(1.5); opacity: 0; }
    }

    @keyframes bubbleRise {
        0% { transform: translateY(0) scale(.7); opacity: 0; }
        20% { opacity: .7; }
        100% { transform: translateY(-420px) scale(1.3); opacity: 0; }
    }

    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }

    .hero-gradient {
        background-size: 200% 200%;
        animation: gradientFlow 14s ease infinite;
    }

    .fade-up { animation: fadeUp 1s ease both; }
    .fade-left { animation: fadeLeft 1s ease both; }
    .fade-right { animation: fadeRight 1s ease both; }

    .float-animation {
        animation: float 5s ease-in-out infinite;
    }

    .slow-rotate {
        animation: rotateSlow 30s linear infinite;
    }

    .ripple-animation {
        animation: ripple 3s ease-out infinite;
    }

    .water-bubble {
        position: absolute;
        bottom: -30px;
        width: 12px;
        height: 12px;
        border: 1px solid rgba(255,255,255,.65);
        border-radius: 50%;
        pointer-events: none;
        animation: bubbleRise 9s linear infinite;
    }

    .reveal {
        opacity: 0;
        transform: translateY(35px);
        transition: opacity .9s ease, transform .9s ease;
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .info-card {
        transition: transform .4s ease, box-shadow .4s ease;
    }

    .info-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(30,64,175,.12);
    }

    .price-highlight {
        background: linear-gradient(
            90deg,
            #1d4ed8 0%,
            #0891b2 50%,
            #1d4ed8 100%
        );
        background-size: 200% auto;
        animation: shimmer 5s linear infinite;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .animated-button {
        transition: all .35s ease;
    }

    .animated-button:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(8,145,178,.25);
    }

    .jar-image {
        transition: transform .7s ease;
    }

    .jar-card:hover .jar-image {
        transform: scale(1.08);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }

        .reveal {
            opacity: 1;
            transform: none;
        }
    }
</style>


{{-- HERO SECTION --}}
<section class="hero-gradient relative isolate overflow-hidden bg-gradient-to-br from-blue-950 via-blue-800 to-cyan-600">

    {{-- Animated background decorations --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-blue-300/20 blur-3xl"></div>

        @foreach(range(1, 12) as $bubble)
            <span class="water-bubble"
                style="left: {{ ($bubble * 8) % 100 }}%;
                animation-delay: {{ $bubble * 0.65 }}s;
                width: {{ 8 + ($bubble % 3) * 5 }}px;
                height: {{ 8 + ($bubble % 3) * 5 }}px;">
            </span>
        @endforeach

    </div>

    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-24 md:grid-cols-2 md:py-32">

        {{-- HERO TEXT --}}
        <div class="text-white">

            <span class="fade-up inline-block rounded-full border border-white/20 bg-white/10 px-5 py-2 text-sm backdrop-blur">
                <span class="mr-2 inline-block h-2 w-2 animate-pulse rounded-full bg-cyan-300"></span>
                Pure Water. Better Living.
            </span>

            <h1 class="fade-left mt-8 text-5xl font-extrabold leading-tight md:text-7xl">
                Refresh Your Life With Pure Water.
            </h1>

            <p class="fade-up mt-6 max-w-lg text-lg leading-8 text-blue-100"
                style="animation-delay:.3s">
                Experience convenient drinking water jar filling
                with quality-focused service and affordable pricing.
            </p>

            <div class="fade-up mt-9 flex flex-wrap gap-4"
                style="animation-delay:.5s">

                <a href="{{ route('pricing') }}"
                    class="animated-button rounded-full bg-white px-8 py-4 font-bold text-blue-700 hover:bg-cyan-100">
                    Explore Pricing →
                </a>

                <a href="{{ route('contact') }}"
                    class="animated-button rounded-full border border-white/50 px-8 py-4 font-bold text-white hover:bg-white/10">
                    Contact Us
                </a>

            </div>

        </div>


        {{-- ORIGINAL ANIMATED WATER VISUAL - UNCHANGED --}}
        <div class="fade-right flex justify-center">

            <div class="float-animation relative flex h-72 w-72 items-center justify-center md:h-96 md:w-96">

                <div class="absolute inset-0 rounded-full border border-white/20"></div>
                <div class="absolute inset-5 rounded-full border border-cyan-100/20"></div>

                <div class="ripple-animation absolute inset-8 rounded-full border-2 border-cyan-200/40"></div>

                <div class="slow-rotate absolute inset-0">
                    <div class="absolute left-10 top-12 h-5 w-5 rounded-full bg-cyan-200/70 blur-sm"></div>
                    <div class="absolute bottom-16 right-5 h-7 w-7 rounded-full bg-white/50 blur-md"></div>
                </div>

                <div class="relative flex h-56 w-56 items-center justify-center rounded-full border border-white/30 bg-white/10 shadow-2xl backdrop-blur-xl md:h-72 md:w-72">
                    <span class="text-8xl drop-shadow-2xl md:text-9xl">💧</span>
                </div>

            </div>

        </div>

    </div>
</section>


{{-- ABOUT PREVIEW --}}
<section class="overflow-hidden bg-white px-6 py-24">

    <div class="reveal mx-auto max-w-7xl text-center">

        <span class="font-semibold uppercase tracking-widest text-cyan-600">
            Who We Are
        </span>

        <h2 class="mt-4 text-4xl font-bold text-blue-950 md:text-5xl">
            About Divine Water
        </h2>

        <p class="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600">
            Our goal is to provide convenient access to drinking water
            through affordable jar filling and shop collection.
        </p>

        <a href="{{ route('about') }}"
            class="animated-button mt-9 inline-block font-bold text-blue-700 hover:text-cyan-600">
            Discover More About Us →
        </a>

    </div>

</section>


{{-- NEW 20 LITRE WATER JAR GALLERY --}}
<section class="overflow-hidden bg-gradient-to-br from-blue-50 via-white to-cyan-50 px-6 py-24">

    <div class="reveal mx-auto max-w-7xl">

        <div class="text-center">

            <span class="font-semibold uppercase tracking-widest text-cyan-600">
                Our Water Jars
            </span>

            <h2 class="mt-4 text-4xl font-bold text-blue-950 md:text-5xl">
                20 Litre Water Jars
            </h2>

            <p class="mx-auto mt-5 max-w-2xl leading-8 text-slate-600">
                Discover our large-capacity water jars and convenient
                collection options for individual and bulk requirements.
            </p>

        </div>

        <div class="mt-14 grid gap-8 md:grid-cols-3">

            {{-- JAR IMAGE 1 --}}
            <div class="jar-card reveal info-card overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg">

                <div class="overflow-hidden">
                    <img
                        src="https://img500.exportersindia.com/product_images/bc-500/2022/10/10382213/plastic-water-jar-1666325847-6593696.jpeg"
                        alt="Blue 20 litre water jars"
                        class="jar-image h-72 w-full object-cover"
                        loading="lazy"
                    >
                </div>

                <div class="p-6">

                    <span class="text-sm font-semibold text-cyan-600">
                        LARGE CAPACITY
                    </span>

                    <h3 class="mt-2 text-xl font-bold text-blue-950">
                        20L Blue Water Jars
                    </h3>

                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Large-capacity jars for everyday drinking water needs.
                    </p>

                </div>
            </div>


            {{-- JAR IMAGE 2 --}}
            <div class="jar-card reveal info-card overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg">

                <div class="overflow-hidden">
                    <img
                        src="https://bizweb.dktcdn.net/100/506/908/articles/nuoc-uong-dong-binh-banner.jpg?v=1705635889977"
                        alt="Rows of drinking water jars"
                        class="jar-image h-72 w-full object-cover"
                        loading="lazy"
                    >
                </div>

                <div class="p-6">

                    <span class="text-sm font-semibold text-cyan-600">
                        WATER COLLECTION
                    </span>

                    <h3 class="mt-2 text-xl font-bold text-blue-950">
                        Ready for Collection
                    </h3>

                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Convenient collection options for individual and bulk quantities.
                    </p>

                </div>
            </div>


            {{-- JAR IMAGE 3 --}}
            <div class="jar-card reveal info-card overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-lg">

                <div class="overflow-hidden">
                    <img
                        src="https://thumb-cdn.soluall.net/prod/adv_ads/ad1024mw/683f50e8-3038-4036-adba-2420ac1e0fec/96c981ee-1aec-4f11-b506-005ee9163f90.jpg"
                        alt="Stored drinking water jars"
                        class="jar-image h-72 w-full object-cover"
                        loading="lazy"
                    >
                </div>

                <div class="p-6">

                    <span class="text-sm font-semibold text-cyan-600">
                        BULK QUANTITY
                    </span>

                    <h3 class="mt-2 text-xl font-bold text-blue-950">
                        Bulk Jar Collection
                    </h3>

                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Ask us about affordable pricing for bulk jar quantities.
                    </p>

                </div>
            </div>

        </div>

        <div class="mt-12 text-center">

            <a href="{{ route('pricing') }}"
                class="animated-button inline-block rounded-full bg-blue-900 px-8 py-4 font-bold text-white hover:bg-cyan-700">
                Explore Jar Pricing →
            </a>

        </div>

    </div>

</section>





{{-- WHY CHOOSE US --}}
<section class="bg-white px-6 py-24">

    <div class="mx-auto max-w-7xl text-center">

        <div class="reveal">

            <span class="font-semibold uppercase tracking-widest text-cyan-600">
                Our Commitment
            </span>

            <h2 class="mt-4 text-4xl font-bold text-blue-950 md:text-5xl">
                Why Divine Water?
            </h2>

        </div>

        <div class="mt-14 grid gap-8 md:grid-cols-3">

            <div class="reveal info-card rounded-2xl border border-blue-100 bg-white p-9 shadow-sm">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-4xl">
                    💧
                </div>

                <h3 class="mt-6 text-xl font-bold text-blue-950">
                    Quality Focus
                </h3>

                <p class="mt-3 leading-7 text-slate-600">
                    A quality-focused approach to drinking water services.
                </p>

            </div>

            <div class="reveal info-card rounded-2xl border border-blue-100 bg-white p-9 shadow-sm">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-4xl">
                    💰
                </div>

                <h3 class="mt-6 text-xl font-bold text-blue-950">
                    Affordable Pricing
                </h3>

                <p class="mt-3 leading-7 text-slate-600">
                    Affordable options for individual and bulk quantities.
                </p>

            </div>

            <div class="reveal info-card rounded-2xl border border-blue-100 bg-white p-9 shadow-sm">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-4xl">
                    🏪
                </div>

                <h3 class="mt-6 text-xl font-bold text-blue-950">
                    Easy Collection
                </h3>

                <p class="mt-3 leading-7 text-slate-600">
                    Convenient shop collection for your filled water jars.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- CONTACT SECTION --}}
<section class="relative overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-cyan-700 px-6 py-24 text-center text-white">

    <div class="pointer-events-none absolute -left-20 -top-20 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl"></div>

    <div class="reveal relative mx-auto max-w-3xl">

        <span class="font-semibold uppercase tracking-widest text-cyan-200">
            Get In Touch
        </span>

        <h2 class="mt-4 text-4xl font-extrabold md:text-5xl">
            Visit Divine Water
        </h2>

        <p class="mt-6 leading-8 text-blue-100">
            Contact us for bulk jar collection and pricing information.
        </p>

        <a href="{{ route('contact') }}"
            class="animated-button mt-9 inline-block rounded-full bg-white px-9 py-4 font-bold text-blue-900 hover:bg-cyan-100">
            Contact Us →
        </a>

    </div>

</section>


{{-- SCROLL REVEAL SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const revealElements = document.querySelectorAll('.reveal');

        if ('IntersectionObserver' in window) {

            const observer = new IntersectionObserver((entries, observer) => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        observer.unobserve(entry.target);
                    }

                });

            }, {
                threshold: 0.12
            });

            revealElements.forEach(element => {
                observer.observe(element);
            });

        } else {

            revealElements.forEach(element => {
                element.classList.add('visible');
            });

        }

    });
</script>

@endsection
