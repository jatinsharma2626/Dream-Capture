<x-guest-layout>
    <style>
        .login-page {
            display: grid;
            grid-template-columns: minmax(0, 1.08fr) minmax(380px, 470px);
            gap: 56px;
            align-items: center;
        }

        .login-story {
            max-width: 650px;
        }

        .login-brand {
            display: inline-flex;
            align-items: center;
            gap: 18px;
        }

        .login-brand-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
            border-radius: 20px;
            display: block;
        }

        .login-brand-name {
            display: block;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.32em;
            text-transform: uppercase;
            color: #ffffff;
        }

        .login-kicker {
            margin: 0 0 14px;
            font-size: 12px;
            letter-spacing: 0.42em;
            text-transform: uppercase;
            color: rgba(121, 200, 194, 0.86);
        }

        .login-title {
            margin: 0;
            font-size: clamp(44px, 6vw, 78px);
            line-height: 0.95;
            letter-spacing: -0.05em;
            font-weight: 700;
        }

        .login-copy {
            max-width: 580px;
            margin: 28px 0 0;
            font-size: 18px;
            line-height: 1.85;
            color: var(--auth-muted);
        }

        .login-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 42px;
        }

        .login-metric {
            padding: 22px;
            border-radius: 24px;
            border: 1px solid var(--auth-border);
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(12px);
        }

        .login-metric strong {
            display: block;
            font-size: 30px;
            line-height: 1;
            margin-bottom: 10px;
        }

        .login-metric span {
            display: block;
            font-size: 14px;
            line-height: 1.7;
            color: var(--auth-muted);
        }

        .login-card-top {
            padding: 34px 34px 28px;
            border-bottom: 1px solid var(--auth-border);
            background:
                linear-gradient(135deg, rgba(26, 167, 157, 0.08), rgba(28, 95, 150, 0.08) 58%, rgba(255, 255, 255, 0.02)),
                var(--auth-navbar);
        }

        .login-card-top p {
            margin: 0;
        }

        .login-card-top .eyebrow {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.38em;
            color: rgba(121, 200, 194, 0.82);
        }

        .login-card-top .heading {
            margin-top: 14px;
            font-size: 34px;
            line-height: 1.05;
            font-weight: 650;
        }

        .login-card-top .subcopy {
            margin-top: 14px;
            color: var(--auth-muted);
            font-size: 15px;
            line-height: 1.8;
        }

        .login-card-body {
            padding: 30px 34px 34px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .login-form label {
            display: block;
            margin-bottom: 10px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.26em;
            text-transform: uppercase;
            color: rgba(248, 245, 239, 0.62);
        }

        .login-form input[type="email"],
        .login-form input[type="password"] {
            width: 100%;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.11);
            background: rgba(0, 0, 0, 0.3);
            color: var(--auth-text);
            padding: 18px 18px;
            font-size: 16px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .login-form input[type="email"]::placeholder,
        .login-form input[type="password"]::placeholder {
            color: rgba(248, 245, 239, 0.36);
        }

        .login-form input[type="email"]:focus,
        .login-form input[type="password"]:focus {
            border-color: rgba(26, 167, 157, 0.85);
            box-shadow: 0 0 0 4px rgba(26, 167, 157, 0.12);
            background: rgba(0, 0, 0, 0.42);
        }

        .login-form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .login-form-row .forgot-link {
            color: #79c8c2;
            text-decoration: none;
            font-size: 14px;
        }

        .login-form-row .forgot-link:hover {
            color: #d6f7f3;
        }

        .login-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding-top: 6px;
        }

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: var(--auth-muted);
            font-size: 11px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            line-height: 1.6;
        }

        .login-remember input {
            width: 18px;
            height: 18px;
            accent-color: var(--auth-accent);
        }

        .login-submit {
            min-width: 176px;
            justify-content: center;
            border-radius: 18px !important;
            padding: 16px 24px !important;
            background: linear-gradient(135deg, #1aa79d, #1c5f96) !important;
            color: #f3fbff !important;
            border: 0 !important;
            box-shadow: 0 18px 40px rgba(8, 51, 74, 0.34);
            letter-spacing: 0.28em !important;
            font-size: 12px !important;
        }

        .login-submit:hover,
        .login-submit:focus {
            background: linear-gradient(135deg, #22b8ad, #2674b6) !important;
        }

        @media (max-width: 1024px) {
            .login-page {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .login-story {
                max-width: none;
            }
        }

        @media (max-width: 767px) {
            .login-story {
                display: none;
            }

            .login-card-top,
            .login-card-body {
                padding-left: 22px;
                padding-right: 22px;
            }

            .login-card-top {
                padding-top: 26px;
            }

            .login-card-top .heading {
                font-size: 28px;
            }

            .login-actions,
            .login-form-row {
                flex-direction: column;
                align-items: stretch;
            }

            .login-submit {
                width: 100%;
            }
        }
    </style>

    <div class="login-page">
        <section class="login-story">
            <a href="/" class="auth-link login-brand">
                <span class="auth-logo">
                    <img src="{{ asset('web/dc-logo.jpeg') }}" alt="Dream Capture logo" class="login-brand-logo">
                </span>
                <span>
                    <span class="login-brand-name">Dream Capture</span>
                </span>
            </a>

            <div style="margin-top:48px;">
                <p class="login-kicker">Professional Video Editing Workspace</p>
                <h1 class="login-title">Cut faster. Review smarter. Deliver cinematic work.</h1>
                <p class="login-copy">
                    A focused sign-in experience for editors, coordinators, and production teams managing premium content from one secure dashboard.
                </p>
            </div>

            <div class="login-metrics">
                <div class="login-metric">
                    <strong>4K+</strong>
                    <span>Built for polished delivery, reels, ads, and branded edits.</span>
                </div>
                <div class="login-metric">
                    <strong>24h</strong>
                    <span>Quicker revision loops with a cleaner production workflow.</span>
                </div>
                <div class="login-metric">
                    <strong>Pro</strong>
                    <span>Designed for creative teams who want a serious studio feel.</span>
                </div>
            </div>
        </section>

        <section class="auth-form-card">
            <div class="login-card-top">
                <p class="eyebrow">Secure Login</p>
                <p class="heading">Welcome back</p>
                <p class="subcopy">
                    Sign in to open your project workspace, client review pipeline, and editing queue.
                </p>
            </div>

            <div class="login-card-body">
                <x-auth-session-status class="auth-status" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('Email Address')" />
                        <x-text-input
                            id="email"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="editor@dreamcapture.com"
                        />
                        <x-input-error :messages="$errors->get('email')" class="auth-error" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" />

                        <x-text-input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Enter your password"
                        />
                        <x-input-error :messages="$errors->get('password')" class="auth-error" />
                    </div>

                    <div class="login-actions">
                        <label for="remember_me" class="login-remember">
                            <input id="remember_me" type="checkbox" name="remember">
                            <span>{{ __('Remember me') }}</span>
                        </label>

                        <x-primary-button class="login-submit">
                            {{ __('Log In') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</x-guest-layout>
