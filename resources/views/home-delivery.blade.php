
@extends('layouts.app')

@section('title', 'Home Delivery Coming Soon | Divine Water')

@section('content')

<style>
    @keyframes deliveryFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-15px); }
    }

    @keyframes deliveryPulse {
        0% { transform: scale(.95); opacity: .7; }
        100% { transform: scale(1.4); opacity: 0; }
    }

    @keyframes deliveryFade {
        from {
            opacity: 0;
            transform: translateY(25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .delivery-float {
        animation: deliveryFloat 4s ease-in-out infinite;
    }

    .delivery-fade {
        animation: deliveryFade .9s ease both;
    }

    .delivery-pulse {
        animation: deliveryPulse 2.5s ease-out infinite;
    }

    .delivery-glass {
        background: rgba(255,255,255,.09);
        border: 1px solid rgba(255,255,255,.17);
        backdrop-filter: blur(16px);
    }

    @media (prefers-reduced-motion: reduce) {
        .delivery-float,
        .delivery-pulse,
        .delivery-fade {
            animation: none;
        }
    }
</style>


{{-- HOME DELIVERY COMING SOON --}}
<section class="relative isolate flex min-h-[85vh] items-center justify-center overflow-hidden bg-gradient-to-br from-blue-950 via-blue-900 to-cyan-700 px-6 py-24 text-center text-white">

    {{-- Background Decorations --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden">

        <div class="absolute -left-32 -top-32 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>

        <div class="absolute -bottom-32 -right-32 h-96 w-96 rounded-full bg-blue-300/20 blur-3xl"></div>

        <div class="delivery-pulse absolute left-[15%] top-[20%] h-32 w-32 rounded-full border border-cyan-200/30"></div>

        <div class="delivery-pulse absolute bottom-[20%] right-[15%] h-40 w-40 rounded-full border border-white/20"></div>

    </div>


    <div class="relative mx-auto max-w-4xl">

        {{-- Brand Label --}}
        <div class="delivery-fade inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-5 py-2 text-sm font-semibold text-cyan-100 backdrop-blur">

            <span class="h-2 w-2 animate-pulse rounded-full bg-cyan-300"></span>

            DIVINE WATER SERVICES

        </div>


        {{-- Delivery Illustration --}}
        <div class="delivery-float delivery-fade relative mx-auto mt-12 flex h-48 w-48 items-center justify-center rounded-full border border-white/20 bg-white/10 shadow-2xl backdrop-blur-xl md:h-56 md:w-56">

            <div class="absolute inset-4 rounded-full border border-cyan-200/20"></div>

            <span class="text-8xl md:text-9xl">🚚</span>

        </div>


        {{-- Coming Soon --}}
        <div class="delivery-fade mt-12">

            <span class="inline-block rounded-full bg-cyan-400/20 px-5 py-2 text-sm font-bold uppercase tracking-[.25em] text-cyan-200">
                Coming Soon
            </span>

            <h1 class="mt-7 text-4xl font-extrabold leading-tight md:text-6xl">
                Home Delivery
                <span class="block text-cyan-300">
                    Is On Its Way!
                </span>
            </h1>

            <p class="mx-auto mt-7 max-w-2xl text-base leading-8 text-blue-100 md:text-lg">
                We're working towards bringing Divine Water closer to your doorstep.
                Our home delivery service is currently being planned.
                Stay connected for updates!
            </p>

        </div>


        {{-- Feature Cards --}}
        <div class="delivery-fade mt-12 grid gap-4 sm:grid-cols-3">

            <div class="delivery-glass rounded-2xl p-5">
                <div class="text-3xl">💧</div>
                <h3 class="mt-3 font-bold">Pure Water</h3>
                <p class="mt-2 text-sm text-blue-100">
                    Our focus on water quality.
                </p>
            </div>

            <div class="delivery-glass rounded-2xl p-5">
                <div class="text-3xl">🏠</div>
                <h3 class="mt-3 font-bold">At Your Doorstep</h3>
                <p class="mt-2 text-sm text-blue-100">
                    Convenient delivery planned.
                </p>
            </div>

            <div class="delivery-glass rounded-2xl p-5">
                <div class="text-3xl">📦</div>
                <h3 class="mt-3 font-bold">20L Water Jars</h3>
                <p class="mt-2 text-sm text-blue-100">
                    Convenient jar options.
                </p>
            </div>

        </div>


        {{-- Buttons --}}
        <div class="delivery-fade mt-12 flex flex-col justify-center gap-4 sm:flex-row">

            <a href="{{ route('home') }}"
                class="rounded-full bg-white px-8 py-4 font-bold text-blue-900 shadow-xl transition duration-300 hover:-translate-y-1 hover:bg-cyan-100">
                ← Back to Home
            </a>

            <a href="{{ route('contact') }}"
                class="rounded-full border border-white/40 bg-white/10 px-8 py-4 font-bold text-white transition duration-300 hover:-translate-y-1 hover:bg-white/20">
                Contact Us
            </a>

        </div>


        {{-- WhatsApp Enquiry --}}
        <div class="delivery-fade mt-10">

            <p class="text-sm text-blue-100">
                Want to know more about our current collection service?
            </p>

            <a
                href="https://wa.me/917439058139?text=Hello%20Divine%20Water!%20I%20would%20like%20to%20know%20about%20your%20upcoming%20home%20delivery%20service."
                target="_blank"
                rel="noopener noreferrer"
                class="mt-4 inline-flex items-center gap-2 font-bold text-cyan-300 transition hover:text-white"
            >
                <span class="text-xl">☘</span>
                Enquire on WhatsApp →
            </a>

        </div>

    </div>

</section>


{{-- BOTTOM INFORMATION --}}
<section class="bg-white px-6 py-16 text-center">

    <div class="mx-auto max-w-3xl">

        <span class="font-semibold uppercase tracking-widest text-cyan-600">
            Until Then
        </span>

        <h2 class="mt-4 text-3xl font-bold text-blue-950">
            Visit Us for Jar Collection
        </h2>

        <p class="mt-5 leading-8 text-slate-600">
            Our current service focuses on filling drinking water jars
            for collection from our shop.
        </p>

        <div class="mt-8 rounded-2xl border border-blue-100 bg-blue-50 p-6">

            <p class="font-bold text-blue-950">
                Divine Water Shop
            </p>

            <p class="mt-2 text-sm leading-7 text-slate-600">
                167/14, Rajib Gandhi Road,<br>
                Konnagar, Hooghly,<br>
                West Bengal - 712235
            </p>

            <a href="https://www.google.com/maps/search/?api=1&query=167%2F14+Rajib+Gandhi+Road%2C+Konnagar%2C+Hooghly%2C+West+Bengal+712235"
                target="_blank"
                rel="noopener noreferrer"
                class="mt-5 inline-block font-bold text-cyan-700 hover:text-blue-900">
                Get Directions →
            </a>

        </div>

    </div>

</section>

@endsection
