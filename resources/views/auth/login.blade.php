<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Log In — MediTrack</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }

            body {
                font-family: 'Instrument Sans', sans-serif;
                min-height: 100vh;
                display: flex;
                background: #1565C0;
            }

            .auth-split {
                display: flex;
                width: 100%;
                min-height: 100vh;
            }

            .auth-left {
                flex: 1;
                background: #0D47A1;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 40px;
            }

            .auth-left-inner {
                color: rgba(255,255,255,0.7);
                text-align: center;
            }

            .auth-logo-mark {
                width: 80px;
                height: 80px;
                border-radius: 20px;
                background: rgba(255,255,255,0.1);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 16px;
            }

            .auth-right {
                width: 440px;
                background: #E3F2FD;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 40px 32px;
            }

            .auth-card {
                background: #fff;
                border-radius: 20px;
                padding: 36px 32px;
                width: 100%;
                max-width: 380px;
                box-shadow: 0 8px 32px rgba(13,71,161,0.12);
            }

            .auth-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
                margin-bottom: 28px;
                text-align: center;
            }

            .auth-brand-icon {
                width: 60px;
                height: 60px;
                border-radius: 16px;
                background: #1565C0;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .auth-brand strong {
                font-size: 22px;
                font-weight: 700;
                color: #1A237E;
            }

            .auth-field {
                position: relative;
                margin-bottom: 14px;
            }

            .auth-field-icon {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: #90A4AE;
                pointer-events: none;
            }

            .auth-field input {
                width: 100%;
                padding: 11px 14px 11px 40px;
                border: 1.5px solid #BBDEFB;
                border-radius: 10px;
                font-size: 14px;
                font-family: inherit;
                color: #1A237E;
                background: #F8FBFF;
                outline: none;
                transition: border-color .15s;
            }

            .auth-field input:focus { border-color: #1565C0; background: #fff; }
            .auth-field input::placeholder { color: #90A4AE; }

            .auth-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 20px;
                font-size: 13px;
            }

            .auth-check {
                display: flex;
                align-items: center;
                gap: 6px;
                color: #546E7A;
                cursor: pointer;
            }

            .auth-link { color: #1565C0; text-decoration: none; font-weight: 500; }
            .auth-link:hover { text-decoration: underline; }

            .auth-btn {
                width: 100%;
                padding: 12px;
                background: #1565C0;
                color: #fff;
                border: none;
                border-radius: 10px;
                font-size: 15px;
                font-weight: 600;
                cursor: pointer;
                font-family: inherit;
                transition: background .15s;
                margin-bottom: 14px;
            }

            .auth-btn:hover { background: #0D47A1; }

            .auth-or {
                text-align: center;
                font-size: 13px;
                color: #90A4AE;
                margin-bottom: 14px;
                position: relative;
            }

            .auth-or::before, .auth-or::after {
                content: '';
                position: absolute;
                top: 50%;
                width: 42%;
                height: 1px;
                background: #BBDEFB;
            }

            .auth-or::before { left: 0; }
            .auth-or::after { right: 0; }

            .auth-footer {
                text-align: center;
                font-size: 13px;
                color: #546E7A;
                margin-top: 16px;
            }

            .auth-dev-note {
                text-align: center;
                font-size: 13px;
                color: #1A237E;
                margin-top: 12px;
                background: #E3F2FD;
                border: 1px solid #BBDEFB;
                border-radius: 10px;
                padding: 12px;
            }

            .auth-errors {
                background: #FFEBEE;
                border: 1px solid #EF9A9A;
                border-radius: 8px;
                padding: 10px 14px;
                margin-bottom: 16px;
                font-size: 13px;
                color: #C62828;
            }

            @media (max-width: 640px) {
                .auth-split { flex-direction: column; }
                .auth-left { display: none; }
                .auth-right { width: 100%; }
            }
        </style>
    </head>
    <body>
        <div class="auth-split">
            <div class="auth-left">
                <div class="auth-left-inner">
                    <div class="auth-logo-mark" style="margin:0 auto 20px;">
                        <svg width="44" height="44" viewBox="0 0 24 24" fill="none">
                            <rect x="10" y="4" width="4" height="16" rx="2" fill="white"/>
                            <rect x="4" y="10" width="16" height="4" rx="2" fill="white"/>
                        </svg>
                    </div>
                    <p style="font-size:15px; line-height:1.6; max-width:280px;">
                        Your complete health management portal. Track appointments, prescriptions, and medical records all in one place.
                    </p>
                </div>
            </div>

            <div class="auth-right">
                <div class="auth-card">
                    <div class="auth-brand">
                        <div class="auth-brand-icon">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                <rect x="10" y="4" width="4" height="16" rx="2" fill="white"/>
                                <rect x="4" y="10" width="16" height="4" rx="2" fill="white"/>
                            </svg>
                        </div>
                        <strong>MediTrack</strong>
                        <p style="font-size: 16px; color: #546E7A; margin-top: 8px; line-height: 1.5; max-width: 280px;">
                            Log in to your clinic account to view appointments, prescriptions, and medical records.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="auth-errors">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf

                        <div class="auth-field">
                            <span class="auth-field-icon">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z"/></svg>
                            </span>
                            <input type="text" name="login" value="{{ old('login') }}" placeholder="Email or Username" required autocomplete="username">
                        </div>

                        <div class="auth-field">
                            <span class="auth-field-icon">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm3.1-9H8.9V6a3.1 3.1 0 0 1 6.2 0v2z"/></svg>
                            </span>
                            <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
                        </div>

                        <div class="auth-row">
                            <label class="auth-check">
                                <input type="checkbox" name="remember"> Remember me
                            </label>
                            <a href="#" class="auth-link">Forgot Password?</a>
                        </div>

                        <button type="submit" class="auth-btn">Log in</button>
                    </form>

                    @if (app()->environment('local'))
                        <div class="auth-dev-note">
                            Test account: <strong>test@example.com</strong> or <strong>mearlchene</strong> / <strong>password123</strong>
                        </div>
                    @endif

                    <div class="auth-footer">
                        Don't have an account? <a href="{{ route('register') }}" class="auth-link">Sign up</a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>