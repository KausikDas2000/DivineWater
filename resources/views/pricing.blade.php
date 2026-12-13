
@extends('layouts.app')

@section('title', 'Pricing | Divine Water')

@section('content')

<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(35px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-18px); }
    }

    @keyframes drift {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(25px, -20px) scale(1.1); }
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

    .hero-blob {
        animation: drift 9s ease-in-out infinite;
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

    .price-card {
        position: relative;
        transition: transform .4s ease, box-shadow .4s ease;
    }

    .price-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 25px 45px rgba(8, 47, 73, .15);
    }

    .price-icon {
        transition: transform .4s ease;
    }

    .price-card:hover .price-icon {
        transform: scale(1.15) rotate(8deg);
    }

    .price-highlight {
        background: linear-gradient(
            100deg,
            #2563eb 20%,
            #06b6d4 45%,
            #2563eb 70%
        );
        background-size: 200% auto;
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        animation: shine 4s linear infinite;
    }

    .price-button {
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .price-button:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(8, 145, 178, .3);
    }

    .popular-card {
        border: 2px solid #06b6d4;
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
        }

        .reveal {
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
            SIMPLE & AFFORDABLE
        </span>

        <h1 class="mt-8 text-5xl font-extrabold tracking-tight md:text-7xl">
            Our <span class="text-cyan-200">Pricing</span>
        </h1>

        <p class="mx-auto mt-7 max-w-2xl text-lg leading-8 text-blue-100 md:text-xl">
            Choose the quantity that suits your needs.
            Enjoy affordable pricing for individual and bulk jar filling.
        </p>

        <a href="#pricing-plans"
           class="price-button mt-9 inline-flex rounded-full bg-white px-8 py-4 font-bold text-blue-900 shadow-xl">
            Explore Plans ↓
        </a>

    </div>

    {{-- Floating drops --}}
    <div class="pointer-events-none absolute left-[12%] top-28 text-4xl opacity-30 floating-drop">💧</div>
    <div class="pointer-events-none absolute right-[15%] top-36 text-3xl opacity-30 floating-drop" style="animation-delay: 1s;">💧</div>
    <div class="pointer-events-none absolute bottom-16 left-[25%] text-2xl opacity-20 floating-drop" style="animation-delay: 2s;">💧</div>
    <div class="pointer-events-none absolute bottom-20 right-[25%] text-4xl opacity-20 floating-drop">💧</div>

</section>


{{-- PRICING PLANS --}}
<section id="pricing-plans" class="bg-gradient-to-b from-blue-50 to-white px-6 py-24">

    <div class="mx-auto max-w-7xl text-center">

        <div class="reveal">

            <span class="font-bold uppercase tracking-[.25em] text-cyan-600">
                Our Pricing Plans
            </span>

            <h2 class="mt-5 text-4xl font-extrabold text-blue-950 md:text-5xl">
                Choose Your Plan
            </h2>

            <div class="mx-auto mt-6 h-1.5 w-20 rounded-full bg-gradient-to-r from-blue-700 to-cyan-400"></div>

            <p class="mx-auto mt-5 max-w-2xl leading-8 text-slate-600">
                Transparent pricing with better value on bulk quantities.
                Select the collection quantity that works best for you.
            </p>

        </div>


        @php
            $plans = [
                [
                    'quantity' => '1 Jar',
                    'price' => 12,
                    'description' => 'Individual collection',
                    'icon' => '💧',
                    'label' => 'Single Collection',
                ],
                [
                    'quantity' => '10 Jars',
                    'price' => 10,
                    'description' => 'Small bulk collection',
                    'icon' => '🚰',
                    'label' => 'Small Quantity',
                ],
                [
                    'quantity' => '20 Jars',
                    'price' => 9,
                    'description' => 'Value bulk collection',
                    'icon' => '🌊',
                    'label' => 'Best Value',
                ],
                [
                    'quantity' => '>20 Jars',
                    'price' => 8,
                    'description' => 'Large bulk collection',
                    'icon' => '🏆',
                    'label' => 'Bulk Collection',
                ],
            ];
        @endphp


        <div class="mt-16 grid items-stretch gap-8 sm:grid-cols-2 lg:grid-cols-4">

            @foreach($plans as $index => $plan)

                <div
                    class="price-card reveal {{ $index === 2 ? 'popular-card' : 'border border-blue-100' }} flex flex-col rounded-3xl bg-white p-8 shadow-lg"
                    style="transition-delay: {{ $index * 120 }}ms;"
                >

                    @if($index === 2)
                        <span class="absolute -top-4 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-gradient-to-r from-cyan-600 to-blue-700 px-5 py-2 text-xs font-extrabold tracking-wider text-white shadow-lg">
                            ★ POPULAR CHOICE
                        </span>
                    @endif


                    <div class="price-icon mx-auto flex h-20 w-20 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-50 to-cyan-100 text-5xl">
                        {{ $plan['icon'] }}
                    </div>


                    <span class="mt-7 text-xs font-bold uppercase tracking-widest text-cyan-600">
                        {{ $plan['label'] }}
                    </span>


                    <h3 class="mt-3 text-2xl font-extrabold text-blue-950">
                        {{ $plan['quantity'] }}
                    </h3>


                    <p class="mt-3 min-h-6 text-sm text-slate-500">
                        {{ $plan['description'] }}
                    </p>


                    <div class="mt-8">

                        <span class="price-highlight text-5xl font-extrabold">
                            ₹{{ $plan['price'] }}
                        </span>

                        <p class="mt-2 text-sm font-medium text-slate-500">
                            Per jar
                        </p>

                    </div>


                    <div class="my-7 h-px w-full bg-blue-100"></div>


                    <p class="mb-7 text-sm leading-6 text-slate-500">
                        Visit our shop for jar filling and collection.
                    </p>


                    <a href="{{ route('contact') }}"
                       class="price-button mt-auto block rounded-full bg-gradient-to-r from-blue-950 to-blue-800 px-5 py-4 font-bold text-white shadow-md hover:from-cyan-700 hover:to-blue-700">
                        Enquire Now →
                    </a>

                </div>

            @endforeach

        </div>

        <p class="reveal mt-10 text-sm text-slate-500">
            * Prices are per jar. Bulk quantities are subject to availability.
        </p>

    </div>

</section>


{{-- WHY BULK COLLECTION --}}
<section class="mx-auto grid max-w-7xl items-center gap-14 px-6 py-24 md:grid-cols-2">

    <div class="reveal">

        <span class="font-bold uppercase tracking-[.25em] text-cyan-600">
            Better Value
        </span>

        <h2 class="mt-5 text-4xl font-extrabold leading-tight text-blue-950 md:text-5xl">
            More Jars, Better Pricing
        </h2>

        <div class="mt-6 h-1.5 w-20 rounded-full bg-gradient-to-r from-blue-700 to-cyan-400"></div>

        <p class="mt-7 text-lg leading-8 text-slate-600">
            Our pricing options are designed to provide affordable
            choices for both individual customers and bulk collection.
        </p>

        <p class="mt-5 text-lg leading-8 text-slate-600">
            Visit our shop, get your jars filled and collect them
            in the quantity you need.
        </p>

        <a href="{{ route('contact') }}"
           class="price-button mt-8 inline-flex rounded-full bg-blue-950 px-8 py-4 font-bold text-white shadow-lg hover:bg-cyan-700">
            Contact Us →
        </a>

    </div>


    <div class="reveal">

        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-950 via-blue-800 to-cyan-600 p-10 text-white shadow-2xl md:p-12">

            <div class="hero-blob absolute -right-16 -top-16 h-52 w-52 rounded-full bg-cyan-300/20 blur-3xl"></div>

            <div class="relative z-10">

                <div class="text-5xl">🌊</div>

                <h3 class="mt-7 text-3xl font-extrabold">
                    Convenient Jar Collection
                </h3>

                <p class="mt-5 leading-8 text-blue-100">
                    Simple pricing, convenient quantities and
                    a straightforward shop collection experience.
                </p>

                <div class="mt-8 space-y-5">

                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15">✓</span>
                        <span>Individual jar collection</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15">✓</span>
                        <span>Bulk quantity options</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15">✓</span>
                        <span>Transparent per-jar pricing</span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- FINAL CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-r from-blue-950 via-blue-800 to-cyan-700 px-6 py-24 text-center text-white">

    <div class="hero-blob absolute -right-20 -top-28 h-72 w-72 rounded-full bg-cyan-300/20 blur-3xl"></div>

    <div class="reveal relative z-10 mx-auto max-w-3xl">

        <div class="text-5xl">💧</div>

        <h2 class="mt-6 text-4xl font-extrabold md:text-5xl">
            Need Bulk Jar Filling?
        </h2>

        <p class="mx-auto mt-5 max-w-xl leading-8 text-blue-100">
            Contact us for information about pricing and bulk
            jar collection. We're happy to help.
        </p>

        <a href="{{ route('contact') }}"
           class="price-button mt-9 inline-flex rounded-full bg-white px-9 py-4 font-bold text-blue-900 shadow-xl">
            Contact Us →
        </a>

    </div>

</section>


{{-- SCROLL REVEAL --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const elements = document.querySelectorAll('.reveal');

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
