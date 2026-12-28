<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Documents & Policies — Emplowise')</title>
    <meta name="description" content="@yield('meta_description', 'Plain-language legal, privacy, local-first, data safety, and product documentation for Emplowise and EmploStart.')">
    <link rel="icon" href="{{ asset_v('favicon.ico') }}" sizes="any">
    <link rel="stylesheet" href="{{ asset_v('css/site.css') }}">
    <script src="{{ asset_v('js/theme-init.js') }}"></script>
</head>
<body class="docs-body">
    <header class="docs-topbar">
        <div class="shell docs-topbar-inner">
            <a class="docs-brand" href="{{ route('home') }}">
                <img src="{{ asset_v('img/emplowise-primary.svg') }}" alt="Emplowise" width="132" height="26" class="logo-light">
                <img src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="132" height="26" class="logo-dark">
                <span class="docs-brand-pill">Docs</span>
            </a>
            <nav class="docs-topbar-nav" aria-label="Primary">
                <a href="{{ route('home') }}">Website</a>
                <a href="{{ route('emplostart') }}">EmploStart</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>
        </div>
    </header>

    <div class="shell docs-shell">
        @yield('content')
    </div>

    <footer class="site-footer docs-footer">
        <div class="shell footer-bottom">
            <p class="footer-fine">
                <span>&copy; {{ date('Y') }} Emplowise HR Services.</span>
                <span class="footer-legal">Clear people systems for growing teams.</span>
            </p>
            <nav class="footer-legal-links" aria-label="Legal">
                <a href="/documents#privacy">Privacy</a>
                <a href="/documents#terms">Terms</a>
                <a href="{{ route('contact') }}">Contact</a>
            </nav>
        </div>
    </footer>

    {{-- Ask Emplobot intentionally omitted on all /documents pages --}}
    <script src="{{ asset_v('js/docs-hub.js') }}" defer></script>
</body>
</html>
