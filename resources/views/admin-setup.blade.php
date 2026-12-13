<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Divine Water | Admin Setup</title>

    <meta name="theme-color" content="#071b2d">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(14, 165, 233, 0.18), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(20, 184, 166, 0.14), transparent 35%),
                linear-gradient(135deg, #061525, #0b253c 55%, #071b2d);
            overflow-x: hidden;
        }

        .background-circle {
            position: fixed;
            width: 350px;
            height: 350px;
            border: 1px solid rgba(125, 211, 252, 0.08);
            border-radius: 50%;
            pointer-events: none;
        }

        .circle-one {
            top: -170px;
            right: -100px;
        }

        .circle-two {
            bottom: -200px;
            left: -100px;
            width: 450px;
            height: 450px;
        }

        .wrapper {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 1;
        }

        .card {
            padding: 42px 38px 32px;
            border: 1px solid rgba(186, 230, 253, 0.16);
            border-radius: 25px;
            background: rgba(12, 36, 56, 0.88);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow:
                0 30px 80px rgba(0, 0, 0, 0.35),
                inset 0 1px 0 rgba(255, 255, 255, 0.06);
        }

        .brand {
            text-align: center;
            margin-bottom: 34px;
        }

        .brand-icon {
            width: 68px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border-radius: 22px;
            background: linear-gradient(145deg, #38bdf8, #0d9488);
            box-shadow: 0 12px 35px rgba(14, 165, 233, 0.25);
        }

        .brand-icon svg {
            width: 38px;
            height: 38px;
            fill: white;
        }

        .brand h1 {
            color: #f0f9ff;
            font-size: 27px;
            font-weight: 750;
            letter-spacing: -0.8px;
        }

        .brand h1 span {
            color: #38bdf8;
        }

        .brand p {
            margin-top: 9px;
            color: #94a3b8;
            font-size: 13px;
            letter-spacing: 0.3px;
        }

        .security-badge {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: fit-content;
            margin: 0 auto 25px;
            padding: 8px 13px;
            border: 1px solid rgba(45, 212, 191, 0.18);
            border-radius: 30px;
            background: rgba(20, 184, 166, 0.08);
            color: #5eead4;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .security-badge svg {
            width: 14px;
            height: 14px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            color: #dbeafe;
            font-size: 13px;
            font-weight: 650;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
            stroke: #64748b;
            pointer-events: none;
        }

        input {
            width: 100%;
            height: 54px;
            padding: 0 16px 0 46px;
            border: 1px solid #29465e;
            border-radius: 12px;
            outline: none;
            background: rgba(3, 18, 32, 0.65);
            color: #f0f9ff;
            font-size: 14px;
            letter-spacing: 0.3px;
            transition: all 0.25s ease;
        }

        input::placeholder {
            color: #64748b;
        }

        input:focus {
            border-color: #38bdf8;
            background: rgba(3, 18, 32, 0.9);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.11);
        }

        .pin-input {
            letter-spacing: 8px;
            font-size: 19px;
            font-weight: 700;
        }

        .hint {
            margin-top: 9px;
            color: #71869a;
            font-size: 11px;
        }

        .submit-button {
            width: 100%;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 29px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(110deg, #0284c7, #0d9488);
            color: white;
            font-size: 14px;
            font-weight: 750;
            letter-spacing: 0.3px;
            cursor: pointer;
            box-shadow: 0 10px 28px rgba(2, 132, 199, 0.2);
            transition: all 0.25s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 35px rgba(2, 132, 199, 0.35);
            filter: brightness(1.1);
        }

        .submit-button:active {
            transform: scale(0.98);
        }

        .submit-button svg {
            width: 18px;
            height: 18px;
        }

        .error {
            padding: 13px 15px;
            margin-bottom: 22px;
            border: 1px solid rgba(248, 113, 113, 0.25);
            border-radius: 11px;
            background: rgba(127, 29, 29, 0.2);
            color: #fca5a5;
            font-size: 12px;
            line-height: 1.6;
        }

        .footer {
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid rgba(148, 163, 184, 0.12);
            text-align: center;
        }

        .footer p {
            color: #647b91;
            font-size: 11px;
            line-height: 1.7;
        }

        .footer strong {
            color: #94a3b8;
            font-weight: 600;
        }

        @media (max-width: 480px) {
            body {
                padding: 16px;
            }

            .card {
                padding: 32px 23px 25px;
                border-radius: 20px;
            }

            .brand h1 {
                font-size: 25px;
            }

            .brand {
                margin-bottom: 28px;
            }
        }
    </style>
</head>

<body>

    <div class="background-circle circle-one"></div>
    <div class="background-circle circle-two"></div>

    <main class="wrapper">

        <section class="card">

            <div class="brand">

                <div class="brand-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2.5C9.2 6.3 5 10.4 5 15a7 7 0 0 0 14 0c0-4.6-4.2-8.7-7-12.5zm0 17a4.5 4.5 0 0 1-4.5-4.5c0-.7.2-1.4.5-2.1.3 2.5 2.2 4.2 4.5 4.6 1.2.2 2.3-.1 3.2-.8A4.5 4.5 0 0 1 12 19.5z"/>
                    </svg>
                </div>

                <h1>Divine <span>Water</span></h1>

                <p>Management System</p>

            </div>

            <div class="security-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
                Secure Administrator Setup
            </div>

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.setup.submit') }}">

                @csrf

                <div class="form-group">

                    <label for="secret">Setup Secret</label>

                    <div class="input-wrapper">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>

                        <input
                            type="password"
                            id="secret"
                            name="secret"
                            placeholder="Enter your setup secret"
                            autocomplete="off"
                            required
                        >

                    </div>

                </div>

                <div class="form-group">

                    <label for="pin">New Administrator PIN</label>

                    <div class="input-wrapper">

                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M8 12h.01M12 12h.01M16 12h.01"/>
                        </svg>

                        <input
                            type="password"
                            id="pin"
                            name="pin"
                            class="pin-input"
                            placeholder="••••"
                            maxlength="4"
                            minlength="4"
                            inputmode="numeric"
                            pattern="[0-9]{4}"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                    <p class="hint">Choose a secure 4-digit administrator PIN.</p>

                </div>

                <button type="submit" class="submit-button">

                    Generate Admin PIN

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>

                </button>

            </form>

            <div class="footer">
                <p>
                    Protected Administrator Access<br>
                    <strong>© {{ date('Y') }} Divine Water</strong>
                </p>
            </div>

        </section>

    </main>

</body>
</html>
