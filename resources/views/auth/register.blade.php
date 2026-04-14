<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sign Up — MediTrack</title>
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
                padding: 28px;
            }

            .auth-left-inner {
                color: rgba(255,255,255,0.7);
                text-align: center;
                max-width: 300px;
            }

            .auth-logo-mark {
                width: 70px;
                height: 70px;
                border-radius: 18px;
                background: rgba(255,255,255,0.1);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 16px;
            }

            .auth-right {
                width: 420px;
                background: #E3F2FD;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 28px 24px;
            }

            .auth-card {
                background: #fff;
                border-radius: 20px;
                padding: 28px 24px;
                width: 100%;
                max-width: 420px;
                box-shadow: 0 8px 32px rgba(13,71,161,0.12);
            }

            .auth-brand {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 8px;
                margin-bottom: 22px;
                text-align: center;
            }

            .auth-field {
                position: relative;
                margin-bottom: 12px;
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
                padding: 12px 14px 12px 40px;
                border: 1.5px solid #BBDEFB;
                border-radius: 10px;
                font-size: 15px;
                font-family: inherit;
                color: #1A237E;
                background: #F8FBFF;
                outline: none;
                transition: border-color .15s, background .15s;
            }

            .auth-field input:focus { border-color: #1565C0; background: #fff; }
            .auth-field input::placeholder { color: #90A4AE; }

            .field-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .auth-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 16px;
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
                margin-bottom: 10px;
            }

            .auth-btn:hover { background: #0D47A1; }

            .auth-footer {
                text-align: center;
                font-size: 13px;
                color: #546E7A;
                margin-top: 16px;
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

            .auth-error-text {
                color: #D32F2F;
                font-size: 13px;
                margin-top: 6px;
            }

            .invalid { border-color: #F44336 !important; }

            @media (max-width: 640px) {
                .auth-split { flex-direction: column; }
                .auth-left { display: none; }
                .auth-right { width: 100%; }
                .field-grid { grid-template-columns: 1fr; }
            }
        </style>
    </head>
    <body>
        <div class="auth-split">
            <div class="auth-left">
                <div class="auth-left-inner">
                    <div class="auth-logo-mark">
                        <svg width="44" height="44" viewBox="0 0 24 24" fill="none">
                            <rect x="10" y="4" width="4" height="16" rx="2" fill="white"/>
                            <rect x="4" y="10" width="16" height="4" rx="2" fill="white"/>
                        </svg>
                    </div>
                    <p style="font-size:15px; line-height:1.6; max-width:280px; margin:0 auto;">
                        Create your MediTrack account to manage appointments, prescriptions, and patient details from one dashboard.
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
                            Create your account to get access to appointments, prescriptions, and your clinic portal.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="auth-errors">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}" id="register-form">
                        @csrf

                        <div class="field-grid">
                            <div class="auth-field">
                                <span class="auth-field-icon">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z"/></svg>
                                </span>
                                <input type="text" name="first_name" value="{{ old('first_name') }}" placeholder="First Name" required autocomplete="given-name">
                            </div>

                            <div class="auth-field">
                                <span class="auth-field-icon">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v2h20v-2c0-3.3-6.7-5-10-5z"/></svg>
                                </span>
                                <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="Last Name" required autocomplete="family-name">
                            </div>
                        </div>

                        <div class="auth-field">
                            <span class="auth-field-icon">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm0 2v2l8 5 8-5V6H4zm0 4v8h16v-8L12 15 4 10z"/></svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autocomplete="email">
                        </div>

                        <div class="auth-field">
                            <span class="auth-field-icon">
                                <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M20 5h-3V4a5 5 0 0 0-10 0v1H4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm-6 0H10V4a3 3 0 0 1 6 0v1z"/></svg>
                            </span>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Phone Number" required autocomplete="tel">
                        </div>

                        <div class="field-grid">
                            <div class="auth-field">
                                <span class="auth-field-icon">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm3.1-9H8.9V6a3.1 3.1 0 0 1 6.2 0v2z"/></svg>
                                </span>
                                <input type="password" id="password" name="password" placeholder="Password" required autocomplete="new-password">
                            </div>

                            <div class="auth-field">
                                <span class="auth-field-icon">
                                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M18 8h-1V6a5 5 0 0 0-10 0v2H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V10a2 2 0 0 0-2-2zm-6 9a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm3.1-9H8.9V6a3.1 3.1 0 0 1 6.2 0v2z"/></svg>
                                </span>
                                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required autocomplete="new-password">
                            </div>
                        </div>

                        <label class="auth-check">
                            <input type="checkbox" name="terms" id="terms" required>
                            I agree to the Terms &amp; Conditions and Privacy Policy
                        </label>

                        <div id="password-error" class="auth-error-text" style="display:none;">Passwords do not match.</div>
                        <button type="submit" class="auth-btn">Sign Up</button>
                    </form>

                    <div class="auth-footer">
                        Already have an account? <a href="{{ route('login') }}" class="auth-link">Log in</a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const password = document.getElementById('password');
                const confirmation = document.getElementById('password_confirmation');
                const passwordError = document.getElementById('password-error');
                const form = document.getElementById('register-form');

                function validatePasswords() {
                    const matches = password.value === confirmation.value;
                    password.classList.toggle('invalid', password.value !== '' && !matches);
                    confirmation.classList.toggle('invalid', confirmation.value !== '' && !matches);
                    passwordError.style.display = !matches && confirmation.value ? 'block' : 'none';
                    return matches;
                }

                password.addEventListener('input', validatePasswords);
                confirmation.addEventListener('input', validatePasswords);
                form.addEventListener('submit', function (event) {
                    if (!validatePasswords()) {
                        event.preventDefault();
                        confirmation.focus();
                    }
                });
            });
        </script>
    </body>
</html>
