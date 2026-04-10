<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Dream Capture') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --auth-bg: #020b12;
                --auth-panel: rgba(7, 23, 34, 0.84);
                --auth-panel-strong: rgba(255, 255, 255, 0.06);
                --auth-border: rgba(88, 136, 156, 0.22);
                --auth-text: #f3fbff;
                --auth-muted: rgba(118, 148, 163, 0.88);
                --auth-accent: #1aa79d;
                --auth-accent-soft: rgba(26, 167, 157, 0.16);
                --auth-blue: #1c5f96;
                --auth-navbar: rgba(4, 24, 33, 0.94);
                --auth-danger: #fda4af;
                --auth-success: #86efac;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                font-family: Figtree, sans-serif;
                color: var(--auth-text);
                background:
                    radial-gradient(circle at top left, rgba(26, 167, 157, 0.18), transparent 32%),
                    radial-gradient(circle at 82% 18%, rgba(28, 95, 150, 0.16), transparent 24%),
                    linear-gradient(180deg, #04111a 0%, #020b12 45%, #01070d 100%);
            }

            .auth-scene {
                position: relative;
                min-height: 100vh;
                overflow: hidden;
                isolation: isolate;
            }

            .auth-scene::before,
            .auth-scene::after {
                content: "";
                position: absolute;
                inset: auto;
                border-radius: 999px;
                filter: blur(18px);
                opacity: 0.9;
                z-index: 0;
            }

            .auth-scene::before {
                top: 5rem;
                left: -5rem;
                width: 16rem;
                height: 16rem;
                background: rgba(26, 167, 157, 0.18);
            }

            .auth-scene::after {
                right: -4rem;
                bottom: 4rem;
                width: 18rem;
                height: 18rem;
                background: rgba(28, 95, 150, 0.14);
            }

            .auth-gridlines {
                position: absolute;
                inset: 0;
                background-image:
                    linear-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
                background-size: 100% 11rem, 14rem 100%;
                mask-image: linear-gradient(to bottom, rgba(0, 0, 0, 0.45), transparent 90%);
                z-index: 0;
            }

            .auth-frame {
                position: relative;
                z-index: 1;
                max-width: 1240px;
                min-height: 100vh;
                margin: 0 auto;
                padding: 48px 24px;
                display: flex;
                align-items: center;
            }

            .auth-shell {
                width: 100%;
            }

            .auth-link {
                color: inherit;
                text-decoration: none;
            }

            .auth-link:hover {
                color: #d6f7f3;
            }

            .auth-logo {
                width: 84px;
                height: 84px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 999px;
                border: 1px solid var(--auth-border);
                background: var(--auth-navbar);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.06);
            }

            .auth-logo svg {
                width: 40px;
                height: 40px;
                color: var(--auth-accent);
            }

            .auth-form-card {
                background: linear-gradient(180deg, rgba(255, 255, 255, 0.07), rgba(255, 255, 255, 0.04));
                border: 1px solid var(--auth-border);
                border-radius: 32px;
                box-shadow: 0 30px 80px rgba(0, 0, 0, 0.45);
                backdrop-filter: blur(20px);
                overflow: hidden;
            }

            .auth-status {
                border: 1px solid rgba(134, 239, 172, 0.25);
                background: rgba(34, 197, 94, 0.12);
                color: var(--auth-success);
                border-radius: 18px;
                padding: 14px 16px;
                margin-bottom: 24px;
                font-size: 14px;
                line-height: 1.6;
            }

            .auth-error {
                margin-top: 12px;
                color: var(--auth-danger);
                font-size: 14px;
                line-height: 1.5;
            }

            @media (max-width: 767px) {
                .auth-frame {
                    padding: 24px 16px;
                }

                .auth-form-card {
                    border-radius: 24px;
                }
            }
        </style>
    </head>
    <body>
        <div class="auth-scene">
            <div class="auth-gridlines"></div>
            <div class="auth-frame">
                <div class="auth-shell">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
