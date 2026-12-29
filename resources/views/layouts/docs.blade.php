<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#065F46">
    <title>@yield('title', 'Documents & Policies — Emplowise')</title>
    <meta name="description" content="@yield('meta_description', 'Plain-language legal, privacy, local-first, data safety, and product documentation for Emplowise and EmploStart.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset_v('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset_v('favicon.png') }}">
    <link rel="preload" href="{{ asset_v('fonts/outfit-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset_v('fonts/jakarta-fdb05bf0-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    {!! \App\Support\ThemeBootstrap::tag() !!}
    <link rel="stylesheet" href="{{ asset_v('css/site.css') }}">
</head>
<body class="docs-body">
    <a class="skip-link" href="#docs-main">Skip to content</a>

    <header class="docs-topbar">
        <div class="shell docs-topbar-inner">
            <a class="brand docs-brand" href="{{ route('home') }}" aria-label="Emplowise Home">
                <picture class="brand-logo brand-logo--light">
                    <source type="image/webp" srcset="{{ asset_v('img/emplowise-horiz-250.webp') }} 1x, {{ asset_v('img/emplowise-horiz-375.webp') }} 2x">
                    <img src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="150" height="32" decoding="async">
                </picture>
                <picture class="brand-logo brand-logo--dark">
                    <img src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="150" height="32" decoding="async">
                </picture>
                <span class="docs-brand-pill">Docs</span>
            </a>
            <nav class="docs-topbar-nav" aria-label="Primary">
                <a href="{{ route('home') }}">Website</a>
                <a href="{{ route('emplostart') }}">EmploStart</a>
                <a href="{{ route('contact') }}">Contact</a>
                <button class="theme-toggle docs-theme-toggle" type="button" data-theme-toggle aria-pressed="false"
                        data-label-amoled="Switch to AMOLED black theme"
                        data-label-dark="Switch to dark theme"
                        data-label-light="Switch to light theme"
                        aria-label="Toggle color theme">
                    <span class="theme-glyph icon-moon"><x-icon name="moon" :size="18" /></span>
                    <span class="theme-glyph icon-sun"><x-icon name="sun" :size="18" /></span>
                </button>
            </nav>
        </div>
    </header>

    <div class="shell docs-shell">
        @yield('content')
    </div>

    <footer class="site-footer docs-footer">
        <div class="shell footer-bottom">
            <p class="footer-fine">
                <span>{{ date('Y') }} Emplowise. All rights reserved.</span>
                <span class="footer-legal">Emplowise · Strategically Managing People &amp; Resources</span>
            </p>
            <nav class="footer-legal-links" aria-label="Legal">
                <a href="/documents/#privacy">Privacy Policy</a>
                <a href="/documents/#terms">Terms of Service</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>
        </div>
    </footer>

    {{-- Ask Emplobot intentionally omitted on all /documents pages --}}
    <script src="{{ asset_v('js/theme.js') }}" defer></script>
    <script src="{{ asset_v('js/docs-hub.js') }}" defer></script>
</body>
</html>
