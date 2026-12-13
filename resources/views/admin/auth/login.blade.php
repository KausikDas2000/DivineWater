<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login | Divine Water</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f1f5f9;
        }

        .login-card {
            animation: appear .6s ease;
        }

        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Smaller PIN Inputs */
        .pin-input {
            width: 42px;
            height: 42px;
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            border: 2px solid #e2e8f0;
            border-radius: 11px;
            outline: none;
            transition: .2s;
        }

        .pin-input:focus {
            border-color: #0891b2;
            box-shadow: 0 0 0 3px rgba(8, 145, 178, .12);
        }

        @media(max-width: 400px) {
            .pin-input {
                width: 38px;
                height: 38px;
            }
        }
    </style>
</head>

<body class="flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md">

        <div class="login-card bg-white rounded-3xl shadow-2xl shadow-slate-300/60 overflow-hidden">

            <!-- Header -->
            <div class="relative bg-gradient-to-br from-blue-950 via-blue-800 to-cyan-600 px-8 py-10 text-center text-white">

                <div class="absolute -top-16 -right-16 w-48 h-48 bg-white/10 rounded-full"></div>
                <div class="absolute -bottom-20 -left-16 w-48 h-48 bg-cyan-300/10 rounded-full"></div>

                <div class="relative z-10">

                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/15 border border-white/20 shadow-lg">

                        <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 3C12 3 5 11 5 15a7 7 0 0014 0c0-4-7-12-7-12z" />
                        </svg>

                    </div>

                    <h1 class="text-3xl font-extrabold tracking-tight">
                        Divine Water
                    </h1>

                    <p class="mt-2 text-blue-100 text-sm">
                        Administration Portal
                    </p>

                </div>

            </div>

            <!-- Login Form -->
            <div class="px-8 py-9">

                <div class="text-center mb-8">

                    <h2 class="text-2xl font-bold text-slate-800">
                        Welcome Back
                    </h2>

                    <p class="text-sm text-slate-500 mt-2">
                        Enter your 4-digit security PIN to continue.
                    </p>

                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="mb-5 rounded-xl bg-green-50 border border-green-200 p-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Error Message -->
                @if($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-3 text-sm text-red-600">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}" id="loginForm">

                    @csrf

                    <label class="block text-center text-sm font-semibold text-slate-700 mb-4">
                        Administrator PIN
                    </label>

                    <div class="flex justify-center gap-3 mb-5" id="pinContainer">

                        @for($i = 0; $i < 4; $i++)

                            <input
                                type="password"
                                inputmode="numeric"
                                maxlength="1"
                                autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                                class="pin-input"
                                aria-label="PIN digit {{ $i + 1 }}"
                                required
                            >

                        @endfor

                    </div>

                    <input type="hidden" name="pin" id="pinValue">

                    <div class="flex justify-center mb-7">

                        <button type="button" id="togglePin"
                            class="text-sm text-cyan-700 font-semibold hover:text-blue-800 transition">

                            Show PIN

                        </button>

                    </div>

                    <button type="submit" id="loginButton"
                        class="w-full rounded-xl bg-gradient-to-r from-blue-900 to-cyan-600 py-4 text-white font-bold shadow-lg shadow-cyan-900/20 hover:shadow-xl hover:-translate-y-0.5 transition duration-200">

                        <span id="buttonText">Secure Login</span>

                    </button>

                </form>

                <div class="mt-8 pt-6 border-t border-slate-100">

                    <div class="flex items-center justify-center gap-2 text-xs text-slate-400">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11V7a3 3 0 016 0v4m-9 0h12v10H3V11h6zm3 4v2" />
                        </svg>

                        Protected Administrator Access

                    </div>

                    <p class="text-center text-xs text-slate-400 mt-3">
                        © {{ date('Y') }} Divine Water. All rights reserved.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <script>

        const inputs = document.querySelectorAll('.pin-input');
        const hiddenInput = document.getElementById('pinValue');
        const form = document.getElementById('loginForm');

        inputs.forEach((input, index) => {

            input.addEventListener('input', () => {

                input.value = input.value.replace(/[^0-9]/g, '').slice(-1);

                if (input.value && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }

                updatePin();

            });

            input.addEventListener('keydown', (e) => {

                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                }

            });

            input.addEventListener('paste', (e) => {

                e.preventDefault();

                const pasted = e.clipboardData.getData('text')
                    .replace(/\D/g, '')
                    .slice(0, 4);

                pasted.split('').forEach((digit, i) => {
                    inputs[i].value = digit;
                });

                inputs[Math.min(pasted.length, 3)].focus();

                updatePin();

            });

        });

        function updatePin() {

            hiddenInput.value = Array.from(inputs)
                .map(input => input.value)
                .join('');

        }

        // Show / Hide PIN
        document.getElementById('togglePin').addEventListener('click', function () {

            const showing = inputs[0].type === 'text';

            inputs.forEach(input => {
                input.type = showing ? 'password' : 'text';
            });

            this.textContent = showing ? 'Show PIN' : 'Hide PIN';

        });

        // Form validation
        form.addEventListener('submit', function (e) {

            updatePin();

            if (!/^[0-9]{4}$/.test(hiddenInput.value)) {

                e.preventDefault();

                alert('Please enter your complete 4-digit PIN.');

                return;

            }

            const button = document.getElementById('loginButton');

            button.disabled = true;
            button.classList.add('opacity-70', 'cursor-not-allowed');

            document.getElementById('buttonText').textContent = 'Verifying PIN...';

        });

        // Automatically focus first digit
        inputs[0].focus();

    </script>

</body>

</html>
