
@extends('layouts.app')

@section('title', 'About Us | Divine Water')

@section('content')

<style>
    /* Hero animations */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(35px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    @keyframes drift {
        0% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(25px, -20px) scale(1.08); }
        100% { transform: translate(0, 0) scale(1); }
    }

    @keyframes ripple {
        0% { transform: scale(.7); opacity: .7; }
        100% { transform: scale(1.5); opacity: 0; }
    }

    @keyframes shine {
        from { background-position: -200% center; }
        to { background-position: 200% center; }
    }

    .hero-content {
        animation: fadeUp 1s ease-out both;
    }

    .floating-drop {
        animation: float 4s ease-in-out infinite;
    }

    .floating-drop-delayed {
        animation: float 5s ease-in-out 1s infinite;
    }

    .hero-blob {
        animation: drift 9s ease-in-out infinite;
    }

    .ripple-ring {
        animation: ripple 3s ease-out infinite;
    }

    .reveal {
        opacity: 0;
        transform: translateY(40px);
        transition: opacity .8s ease, transform .8s ease;
    }

    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .reveal-left {
        opacity: 0;
        transform: translateX(-45px);
        transition: opacity .9s ease, transform .9s ease;
    }

    .reveal-left.visible {
        opacity: 1;
        transform: translateX(0);
    }

    .reveal-right {
        opacity: 0;
        transform: translateX(45px);
        transition: opacity .9s ease, transform .9s ease;
    }

    .reveal-right.visible {
        opacity: 1;
        transform: translateX(0);
    }

    .feature-card {
        transition: transform .4s ease, box-shadow .4s ease;
    }

    .feature-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 45px rgba(8, 47, 73, .13);
    }

    .feature-icon {
        transition: transform .5s ease;
    }

    .feature-card:hover .feature-icon {
        transform: scale(1.18) rotate(8deg);
    }

    .water-shine {
        background: linear-gradient(
            100deg,
            #ffffff 20%,
            #a5f3fc 40%,
            #ffffff 60%
        );
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: shine 5s linear infinite;
    }

    .cta-button {
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .cta-button:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(8, 145, 178, .3);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }

        .reveal, .reveal-left, .reveal-right {
            opacity: 1;
            transform: none;
        }
    }
</style>

{{-- HERO SECTION --}}
<section class="relative isolate overflow-hidden bg-gradient-to-br from-blue-950 via-blue-800 to-cyan-600 px-6 py-28 text-center text-white">

    <div class="hero-blob pointer-events-none absolute -left-24 -top-24 h-80 w-80 rounded-full bg-cyan-400/20 blur-3xl"></div>
    <div class="hero-blob pointer-events-none absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-blue-300/20 blur-3xl" style="animation-delay: 2s;"></div>

    <div class="hero-content relative z-10 mx-auto max-w-4xl">

        <span class="inline-block rounded-full border border-white/20 bg-white/10 px-6 py-2 text-sm font-medium tracking-wider backdrop-blur-md">
            WHO WE ARE
        </span>

        <h1 class="mt-8 text-5xl font-extrabold tracking-tight md:text-7xl">
            About <span class="water-shine">Divine Water</span>
        </h1>

        <p class="mx-auto mt-7 max-w-2xl text-lg leading-8 text-blue-100 md:text-xl">
            Pure Water. Better Living. Our goal is to make drinking water
            accessible through convenient jar filling and affordable pricing.
        </p>

        <div class="mt-10 flex justify-center gap-4">
            <a href="{{ route('pricing') }}"
               class="cta-button rounded-full bg-white px-8 py-4 font-bold text-blue-900 shadow-lg">
                Explore Pricing →
            </a>
        </div>
    </div>

    {{-- Floating water drops --}}
    <div class="pointer-events-none absolute left-[12%] top-28 text-4xl opacity-30 floating-drop">💧</div>
    <div class="pointer-events-none absolute right-[15%] top-36 text-3xl opacity-30 floating-drop-delayed">💧</div>
    <div class="pointer-events-none absolute bottom-16 left-[25%] text-2xl opacity-20 floating-drop-delayed">💧</div>
    <div class="pointer-events-none absolute bottom-20 right-[25%] text-4xl opacity-20 floating-drop">💧</div>

</section>


{{-- OUR STORY --}}
<section class="mx-auto grid max-w-7xl items-center gap-16 overflow-hidden px-6 py-24 md:grid-cols-2">

    <div class="reveal-left">

        <span class="font-bold uppercase tracking-[.25em] text-cyan-600">
            Our Story
        </span>

        <h2 class="mt-5 text-4xl font-extrabold leading-tight text-blue-950 md:text-5xl">
            Making Everyday Hydration Easier
        </h2>

        <div class="mt-6 h-1.5 w-20 rounded-full bg-gradient-to-r from-blue-700 to-cyan-400"></div>

        <p class="mt-7 text-lg leading-8 text-slate-600">
            Divine Water is focused on providing convenient drinking
            water jar filling services with affordable options for
            individuals, families and bulk customers.
        </p>

        <p class="mt-5 text-lg leading-8 text-slate-600">
            Customers can visit our shop, get their jars filled and
            collect them in convenient quantities.
        </p>

        <a href="{{ route('contact') }}"
           class="mt-8 inline-flex items-center gap-2 font-bold text-blue-800 transition hover:gap-4 hover:text-cyan-600">
            Get in Touch <span>→</span>
        </a>

    </div>

    <div class="reveal-right flex justify-center">

        <div class="relative flex h-80 w-80 items-center justify-center md:h-96 md:w-96">

            <div class="absolute inset-0 rounded-full border-2 border-cyan-200 ripple-ring"></div>
            <div class="absolute inset-5 rounded-full border border-blue-200 ripple-ring" style="animation-delay: 1s;"></div>

            <div class="floating-drop relative flex h-64 w-64 items-center justify-center rounded-full bg-gradient-to-br from-blue-100 via-cyan-100 to-cyan-300 shadow-2xl md:h-80 md:w-80">
                <span class="text-9xl drop-shadow-lg md:text-[10rem]">💧</span>
            </div>

            <div class="absolute right-3 top-8 rounded-2xl border border-white bg-white/90 p-4 shadow-xl backdrop-blur">
                <span class="text-2xl">✨</span>
                <p class="mt-1 text-xs font-bold text-blue-900">Better Living</p>
            </div>

            <div class="absolute bottom-8 left-0 rounded-2xl border border-white bg-white/90 p-4 shadow-xl backdrop-blur">
                <span class="text-2xl">🌊</span>
                <p class="mt-1 text-xs font-bold text-blue-900">Pure Refreshment</p>
            </div>

        </div>
    </div>

</section>


{{-- OUR VALUES --}}
<section class="bg-gradient-to-b from-blue-50 to-white px-6 py-24">

    <div class="mx-auto max-w-7xl text-center">

        <div class="reveal">
            <span class="font-bold uppercase tracking-[.25em] text-cyan-600">
                Our Values
            </span>

            <h2 class="mt-4 text-4xl font-extrabold text-blue-950 md:text-5xl">
                What We Focus On
            </h2>

            <p class="mx-auto mt-5 max-w-2xl leading-8 text-slate-600">
                Simple service, convenient collection and affordable pricing.
                We aim to make everyday water collection easier.
            </p>
        </div>

        <div class="mt-16 grid gap-8 md:grid-cols-3">

            {{-- Card 1 --}}
            <div class="feature-card reveal rounded-3xl border border-blue-100 bg-white p-9 shadow-lg" style="transition-delay: .1s;">

                <div class="feature-icon mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-cyan-50 text-5xl">
                    💧
                </div>

                <h3 class="mt-7 text-2xl font-bold text-blue-900">
                    Quality Focus
                </h3>

                <p class="mt-4 leading-7 text-slate-600">
                    A quality-focused approach to drinking water services
                    with attention to customer needs.
                </p>

            </div>

            {{-- Card 2 --}}
            <div class="feature-card reveal rounded-3xl border border-blue-100 bg-white p-9 shadow-lg" style="transition-delay: .25s;">

                <div class="feature-icon mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-blue-50 text-5xl">
                    💰
                </div>

                <h3 class="mt-7 text-2xl font-bold text-blue-900">
                    Affordable Pricing
                </h3>

                <p class="mt-4 leading-7 text-slate-600">
                    Flexible pricing options designed for individual
                    customers and bulk jar collection.
                </p>

            </div>

            {{-- Card 3 --}}
            <div class="feature-card reveal rounded-3xl border border-blue-100 bg-white p-9 shadow-lg" style="transition-delay: .4s;">

                <div class="feature-icon mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-cyan-50 text-5xl">
                    🏪
                </div>

                <h3 class="mt-7 text-2xl font-bold text-blue-900">
                    Easy Collection
                </h3>

                <p class="mt-4 leading-7 text-slate-600">
                    Visit our shop, get your water jars filled and
                    collect them at your convenience.
                </p>

            </div>

        </div>
    </div>

</section>


{{-- CALL TO ACTION --}}
<section class="relative isolate overflow-hidden bg-gradient-to-r from-blue-950 via-blue-800 to-cyan-700 px-6 py-24 text-center text-white">

    <div class="hero-blob absolute -right-20 -top-28 h-72 w-72 rounded-full bg-cyan-300/20 blur-3xl"></div>

    <div class="reveal relative z-10 mx-auto max-w-3xl">

        <span class="text-4xl">💧</span>

        <h2 class="mt-5 text-4xl font-extrabold md:text-5xl">
            Experience Divine Water
        </h2>

        <p class="mx-auto mt-5 max-w-xl leading-8 text-blue-100">
            Discover convenient jar filling services and affordable
            pricing for your everyday water needs.
        </p>

        <a href="{{ route('pricing') }}"
           class="cta-button mt-9 inline-flex rounded-full bg-white px-9 py-4 font-bold text-blue-900 shadow-xl">
            Explore Our Pricing →
        </a>

    </div>

</section>


{{-- SCROLL REVEAL SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const elements = document.querySelectorAll(
            '.reveal, .reveal-left, .reveal-right'
        );

        if (!('IntersectionObserver' in window)) {
            elements.forEach(element => element.classList.add('visible'));
            return;
        }

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px'
        });

        elements.forEach(element => observer.observe(element));

    });
</script>

@endsection
