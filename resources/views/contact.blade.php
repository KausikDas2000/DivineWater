@extends('layouts.app')

@section('title', 'Contact Us | Divine Water')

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

    .contact-card {
        transition: transform .35s ease, box-shadow .35s ease;
    }

    .contact-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 18px 35px rgba(8, 47, 73, .12);
    }

    .contact-icon {
        transition: transform .4s ease;
    }

    .contact-card:hover .contact-icon {
        transform: scale(1.15) rotate(-8deg);
    }

    .contact-input {
        transition: border-color .3s ease, box-shadow .3s ease, transform .3s ease;
    }

    .contact-input:focus {
        border-color: #0891b2;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, .12);
        transform: translateY(-2px);
    }

    .send-button {
        transition: transform .3s ease, box-shadow .3s ease, opacity .3s ease;
    }

    .send-button:hover:not(:disabled) {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(8, 145, 178, .3);
    }

    .send-button:disabled {
        cursor: not-allowed;
        opacity: .75;
    }

    .notification {
        animation: fadeUp .5s ease-out both;
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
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
            GET IN TOUCH
        </span>

        <h1 class="mt-8 text-5xl font-extrabold tracking-tight md:text-7xl">
            Contact <span class="text-cyan-200">Divine Water</span>
        </h1>

        <p class="mx-auto mt-7 max-w-2xl text-lg leading-8 text-blue-100 md:text-xl">
            Have questions about our pricing or bulk jar collection?
            We would be happy to hear from you.
        </p>

        <a href="#contact-details"
           class="send-button mt-9 inline-flex rounded-full bg-white px-8 py-4 font-bold text-blue-900 shadow-xl">
            Contact Us ↓
        </a>

    </div>

    {{-- FLOATING WATER DROPS --}}
    <div class="pointer-events-none absolute left-[12%] top-28 text-4xl opacity-30 floating-drop">💧</div>

    <div class="pointer-events-none absolute right-[15%] top-36 text-3xl opacity-30 floating-drop" style="animation-delay: 1s;">💧</div>

    <div class="pointer-events-none absolute bottom-16 left-[25%] text-2xl opacity-20 floating-drop" style="animation-delay: 2s;">💧</div>

    <div class="pointer-events-none absolute bottom-20 right-[25%] text-4xl opacity-20 floating-drop">💧</div>

</section>


{{-- CONTACT INFORMATION AND FORM --}}
<section id="contact-details" class="mx-auto grid max-w-7xl items-start gap-14 px-6 py-24 md:grid-cols-2">


    {{-- LEFT SIDE --}}
    <div class="reveal-left">

        <span class="font-bold uppercase tracking-[.25em] text-cyan-600">
            Contact Information
        </span>

        <h2 class="mt-5 text-4xl font-extrabold text-blue-950 md:text-5xl">
            Let's Connect
        </h2>

        <div class="mt-6 h-1.5 w-20 rounded-full bg-gradient-to-r from-blue-700 to-cyan-400"></div>

        <p class="mt-7 text-lg leading-8 text-slate-600">
            Visit our shop for water jar filling and collection.
            For bulk quantities, contact us to discuss your requirements.
        </p>


        <div class="mt-10 space-y-5">


            {{-- LOCATION --}}
            <div class="contact-card flex items-start gap-5 rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">

                <div class="contact-icon flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                    📍
                </div>

                <div class="min-w-0">

                    <h3 class="text-lg font-bold text-blue-950">
                        Our Location
                    </h3>

                    <p class="mt-2 leading-7 text-slate-600">
                        167/14 RAJIB GANDI ROAD, KONNAGAR, HOOGHLY,
                        WEST BENGAL, INDIA - 712235
                    </p>

                    <a href="https://www.google.com/maps/search/?api=1&query=167%2F14+Rajib+Gandi+Road%2C+Konnagar%2C+Hooghly%2C+West+Bengal+712235"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="mt-3 inline-block font-semibold text-cyan-700 hover:text-blue-900">
                        View on Google Maps →
                    </a>

                </div>

            </div>


            {{-- PHONE --}}
            <div class="contact-card flex items-start gap-5 rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">

                <div class="contact-icon flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-cyan-100 text-3xl">
                    📞
                </div>

                <div>

                    <h3 class="text-lg font-bold text-blue-950">
                        Phone Number
                    </h3>

                    <p class="mt-2 text-slate-600">
                        7439058139
                    </p>

                    <a href="tel:7439058139"
                       class="mt-3 inline-block font-semibold text-cyan-700 hover:text-blue-900">
                        Call Us →
                    </a>

                </div>

            </div>


            {{-- EMAIL --}}
            <div class="contact-card flex items-start gap-5 rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">

                <div class="contact-icon flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-cyan-100 text-3xl">
                    ✉️
                </div>

                <div class="min-w-0">

                    <h3 class="text-lg font-bold text-blue-950">
                        Email Address
                    </h3>

                    <p class="mt-2 break-all text-slate-600">
                        divinewaterro@gmail.com
                    </p>

                    <a href="mailto:divinewaterro@gmail.com"
                       class="mt-3 inline-block font-semibold text-cyan-700 hover:text-blue-900">
                        Send an Email →
                    </a>

                </div>

            </div>


            {{-- BUSINESS HOURS --}}
            <div class="contact-card flex items-start gap-5 rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">

                <div class="contact-icon flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                    🕒
                </div>

                <div>

                    <h3 class="text-lg font-bold text-blue-950">
                        Business Hours
                    </h3>

                    <p class="mt-2 leading-7 text-slate-600">
                        Contact us for current operating hours.
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- RIGHT SIDE: ENQUIRY FORM --}}
    <div class="reveal-right">

        <div class="relative overflow-hidden rounded-3xl border border-blue-100 bg-gradient-to-br from-blue-50 to-cyan-50 p-8 shadow-xl md:p-10">

            <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-cyan-200/40 blur-3xl"></div>

            <div class="relative z-10">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-900 to-cyan-600 text-3xl shadow-lg">
                    ✉️
                </div>

                <h2 class="mt-6 text-3xl font-extrabold text-blue-950">
                    Send Us an Enquiry
                </h2>

                <p class="mt-3 leading-7 text-slate-600">
                    Get in touch for pricing and bulk collection information.
                </p>


                {{-- SUCCESS MESSAGE --}}
                @if(session('success'))

                    <div class="notification mt-6 flex items-start gap-3 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">

                        <span class="text-xl">✓</span>

                        <div>
                            <p class="font-bold">Enquiry Submitted Successfully!</p>

                            <p class="mt-1">
                                {{ session('success') }}
                            </p>
                        </div>

                    </div>

                @endif


                {{-- VALIDATION ERRORS --}}
                @if($errors->any())

                    <div class="notification mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                        <p class="font-bold">
                            Please correct the following errors:
                        </p>

                        <ul class="mt-2 list-inside list-disc space-y-1">

                            @foreach($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif


                {{-- PREMIUM CONTACT FORM --}}
                <form id="contactForm"
                      action="{{ route('contact.store') }}"
                      method="POST"
                      class="mt-8 space-y-6">

                    @csrf


                    {{-- NAME --}}
                    <div>

                        <label for="name" class="mb-2 block font-semibold text-blue-950">
                            Your Name <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name') }}"
                            placeholder="Enter your name"
                            maxlength="255"
                            autocomplete="name"
                            required
                            class="contact-input w-full rounded-xl border border-slate-200 bg-white px-5 py-4 outline-none">

                    </div>


                    {{-- EMAIL --}}
                    <div>

                        <label for="email" class="mb-2 block font-semibold text-blue-950">
                            Email Address <span class="text-red-500">*</span>
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            maxlength="255"
                            autocomplete="email"
                            required
                            class="contact-input w-full rounded-xl border border-slate-200 bg-white px-5 py-4 outline-none">

                    </div>


                    {{-- PHONE --}}
                    <div>

                        <label for="phone" class="mb-2 block font-semibold text-blue-950">
                            Phone Number
                        </label>

                        <input
                            id="phone"
                            name="phone"
                            type="tel"
                            value="{{ old('phone') }}"
                            placeholder="Enter your phone number"
                            maxlength="20"
                            autocomplete="tel"
                            class="contact-input w-full rounded-xl border border-slate-200 bg-white px-5 py-4 outline-none">

                    </div>


                    {{-- SUBJECT --}}
                    <div>

                        <label for="subject" class="mb-2 block font-semibold text-blue-950">
                            Subject
                        </label>

                        <input
                            id="subject"
                            name="subject"
                            type="text"
                            value="{{ old('subject') }}"
                            placeholder="What is your enquiry about?"
                            maxlength="255"
                            class="contact-input w-full rounded-xl border border-slate-200 bg-white px-5 py-4 outline-none">

                    </div>


                    {{-- MESSAGE --}}
                    <div>

                        <label for="message" class="mb-2 block font-semibold text-blue-950">
                            Your Message <span class="text-red-500">*</span>
                        </label>

                        <textarea
                            id="message"
                            name="message"
                            rows="5"
                            maxlength="5000"
                            placeholder="Tell us about your requirements..."
                            required
                            class="contact-input w-full resize-none rounded-xl border border-slate-200 bg-white px-5 py-4 outline-none">{{ old('message') }}</textarea>

                    </div>


                    {{-- SUBMIT BUTTON --}}
                    <button
                        id="submitButton"
                        type="submit"
                        class="send-button flex w-full items-center justify-center gap-3 rounded-full bg-gradient-to-r from-blue-950 to-cyan-700 px-8 py-4 font-bold text-white shadow-lg">

                        <span id="buttonText">
                            Send Enquiry →
                        </span>


                        {{-- LOADING SPINNER --}}
                        <svg id="loadingSpinner"
                             class="hidden h-5 w-5 animate-spin"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24">

                            <circle
                                class="opacity-25"
                                cx="12"
                                cy="12"
                                r="10"
                                stroke="currentColor"
                                stroke-width="4">
                            </circle>

                            <path
                                class="opacity-90"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
                            </path>

                        </svg>

                    </button>

                </form>


                <p class="mt-5 text-center text-xs text-slate-500">
                    We welcome enquiries about individual and bulk jar collection.
                </p>

            </div>

        </div>

    </div>

</section>


{{-- BOTTOM CTA --}}
<section class="relative isolate overflow-hidden bg-gradient-to-r from-blue-950 via-blue-800 to-cyan-700 px-6 py-20 text-center text-white">

    <div class="hero-blob absolute -right-20 -top-28 h-72 w-72 rounded-full bg-cyan-300/20 blur-3xl"></div>

    <div class="reveal relative z-10 mx-auto max-w-3xl">

        <div class="text-5xl">💧</div>

        <h2 class="mt-6 text-3xl font-extrabold md:text-5xl">
            We're Here to Help
        </h2>

        <p class="mx-auto mt-5 max-w-xl leading-8 text-blue-100">
            Whether you need a single jar or want to enquire about
            bulk quantities, get in touch with Divine Water.
        </p>

        <div class="mt-9 flex flex-wrap justify-center gap-4">

            <a href="tel:7439058139"
               class="send-button inline-flex rounded-full bg-white px-8 py-4 font-bold text-blue-900 shadow-xl">
                📞 Call Divine Water
            </a>

            <a href="mailto:divinewaterro@gmail.com"
               class="send-button inline-flex rounded-full border border-white/40 bg-white/10 px-8 py-4 font-bold text-white backdrop-blur-md">
                ✉️ Email Us
            </a>

        </div>

    </div>

</section>


{{-- SCROLL REVEAL ANIMATION --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const elements = document.querySelectorAll(
        '.reveal, .reveal-left, .reveal-right'
    );

    if (!('IntersectionObserver' in window)) {

        elements.forEach(element => {
            element.classList.add('visible');
        });

    } else {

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

    }


    {{-- FORM LOADING ANIMATION --}}
    const form = document.getElementById('contactForm');

    if (form) {

        form.addEventListener('submit', function (event) {

            if (!form.checkValidity()) {
                return;
            }

            const button = document.getElementById('submitButton');

            const buttonText = document.getElementById('buttonText');

            const spinner = document.getElementById('loadingSpinner');


            // Prevent duplicate submissions
            if (button.disabled) {

                event.preventDefault();

                return;

            }


            // Activate loading state
            button.disabled = true;

            buttonText.textContent = 'Sending Enquiry...';

            spinner.classList.remove('hidden');

            button.classList.add('opacity-75', 'cursor-not-allowed');

        });

    }

});
</script>

@endsection
