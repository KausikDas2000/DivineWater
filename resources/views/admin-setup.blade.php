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
            padding: 20px;
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(14,165,233,.18), transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(20,184,166,.14), transparent 35%),
                linear-gradient(135deg, #061525, #0b253c 55%, #071b2d);
        }

        .wrapper {
            width: 100%;
            max-width: 440px;
        }

        .card {
            padding: 42px 36px 30px;
            border: 1px solid rgba(186,230,253,.16);
            border-radius: 25px;
            background: rgba(12,36,56,.9);
            backdrop-filter: blur(22px);
            box-shadow: 0 30px 80px rgba(0,0,0,.35);
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border-radius: 22px;
            background: linear-gradient(145deg,#38bdf8,#0d9488);
            box-shadow: 0 12px 35px rgba(14,165,233,.25);
            color: white;
            font-size: 34px;
        }

        .brand h1 {
            color: #f0f9ff;
            font-size: 27px;
            font-weight: 750;
        }

        .brand h1 span {
            color: #38bdf8;
        }

        .brand p {
            margin-top: 9px;
            color: #94a3b8;
            font-size: 13px;
        }

        .badge {
            width: fit-content;
            margin: 0 auto 28px;
            padding: 8px 14px;
            border: 1px solid rgba(45,212,191,.2);
            border-radius: 30px;
            background: rgba(20,184,166,.08);
            color: #5eead4;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .8px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #dbeafe;
            font-size: 13px;
            font-weight: 650;
        }

        .input-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            height: 60px;
            padding: 0 18px;
            border: 1px solid #29465e;
            border-radius: 12px;
            outline: none;
            background: rgba(3,18,32,.75);
            color: #f0f9ff;
            text-align: center;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: 12px;
            transition: .25s;
        }

        input::placeholder {
            color: #526a80;
            letter-spacing: 10px;
        }

        input:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 4px rgba(56,189,248,.11);
        }

        .hint {
            margin-top: 11px;
            color: #71869a;
            font-size: 11px;
            text-align: center;
        }

        .submit-button {
            width: 100%;
            height: 55px;
            margin-top: 28px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(110deg,#0284c7,#0d9488);
            color: white;
            font-size: 14px;
            font-weight: 750;
            cursor: pointer;
            transition: .25s;
            box-shadow: 0 10px 28px rgba(2,132,199,.2);
        }

        .submit-button:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
            box-shadow: 0 14px 35px rgba(2,132,199,.35);
        }

        .error {
            padding: 13px;
            margin-bottom: 20px;
            border: 1px solid rgba(248,113,113,.25);
            border-radius: 11px;
            background: rgba(127,29,29,.2);
            color: #fca5a5;
            font-size: 12px;
        }

        .footer {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid rgba(148,163,184,.12);
            color: #71869a;
            font-size: 11px;
            text-align: center;
            line-height: 1.8;
        }

        @media(max-width:480px) {
            .card {
                padding: 34px 23px 25px;
            }
        }
    </style>
</head>

<body>

    <main class="wrapper">

        <section class="card">

            <div class="brand">
                <div class="brand-icon">💧</div>

                <h1>Divine <span>Water</span></h1>

                <p>Management System</p>
            </div>

            <div class="badge">
                🔒 SECURE ADMINISTRATOR SETUP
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

                <label for="pin">Create Administrator PIN</label>

                <div class="input-wrapper">

                    <input
                        type="password"
                        id="pin"
                        name="pin"
                        placeholder="••••"
                        maxlength="4"
                        minlength="4"
                        inputmode="numeric"
                        pattern="[0-9]{4}"
                        autocomplete="new-password"
                        required
                        autofocus
                    >

                </div>

                <p class="hint">
                    Create your secure 4-digit administrator PIN.
                </p>

                <button type="submit" class="submit-button">
                    Initialize Admin Account →
                </button>

            </form>

            <div class="footer">
                Protected Administrator Access<br>
                © {{ date('Y') }} Divine Water
            </div>

        </section>

    </main>

</body>
</html>
