@php
    $nav = config('emplowise.nav');
    $home = $nav[0];
    $emplostart = $nav[4];
    $contact = $nav[6];
    $company = array_values(array_filter(config('emplowise.footer_company'), function ($item) {
        return in_array($item['route'], ['what-we-are', 'what-we-do', 'why-emplowise', 'what-we-are-building', 'company-profile', 'portfolio'], true);
    }));

    $footerLabels = collect(config('emplowise.footer_company'))->keyBy('route');
    $drawer = [
        ['label' => $footerLabels['what-we-do']['label'] ?? 'What We Do', 'route' => 'what-we-do', 'hash' => null, 'icon' => 'briefcase'],
        ['label' => $nav[1]['label'], 'route' => $nav[1]['route'], 'hash' => null, 'icon' => 'users'],
        ['label' => $nav[2]['label'], 'route' => $nav[2]['route'], 'hash' => $nav[2]['hash'] ?? 'team', 'icon' => 'users'],
        ['label' => $nav[3]['label'], 'route' => $nav[3]['route'], 'hash' => null, 'icon' => 'shield-check'],
        ['label' => $nav[5]['label'], 'route' => $nav[5]['route'], 'hash' => null, 'icon' => 'chip'],
        ['label' => 'Documentation', 'route' => 'docs', 'hash' => null, 'icon' => 'book'],
        ['label' => 'FAQ', 'route' => 'faq', 'hash' => null, 'icon' => 'help-circle'],
    ];

    $iconMap = [
        'what-we-are' => 'users',
        'what-we-do' => 'briefcase',
        'why-emplowise' => 'shield-check',
        'what-we-are-building' => 'chip',
        'company-profile' => 'file-check',
        'portfolio' => 'chart-line',
    ];
@endphp
<header class="site-header" id="site-header">
    <div class="shell header-inner">
        <div class="header-brand-row">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $ui['logo_alt'] }}">
                <picture class="brand-logo brand-logo--light">
                    <source type="image/webp" srcset="{{ asset_v('img/emplowise-horiz-250.webp') }} 1x, {{ asset_v('img/emplowise-horiz-375.webp') }} 2x">
                    <img src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="150" height="32" decoding="async">
                </picture>
                <picture class="brand-logo brand-logo--dark">
                    <img src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="150" height="32" decoding="async">
                </picture>
                <picture class="brand-mark brand-mark--light" aria-hidden="true">
                    <img src="{{ asset_v('img/logo-mark.svg') }}" alt="" width="28" height="32" decoding="async">
                </picture>
                <picture class="brand-mark brand-mark--dark" aria-hidden="true">
                    <img src="{{ asset_v('img/logo-mark-reverse.svg') }}" alt="" width="28" height="32" decoding="async">
                </picture>
            </a>

            <button class="sidebar-collapse" id="sidebar-collapse" type="button"
                    aria-expanded="true" aria-controls="site-header"
                    aria-label="Collapse sidebar" title="Collapse sidebar">
                <x-icon name="sidebar" :size="18" />
            </button>
        </div>

        <nav class="main-nav" id="main-nav" aria-label="Primary">
            <a href="{{ route($home['route']) }}"
               title="{{ $home['label'] }}"
               class="nav-link {{ request()->routeIs($home['route']) ? 'is-current' : '' }}"
               @if (request()->routeIs($home['route'])) aria-current="page" @endif>
                <x-icon name="home" class="nav-icon" :size="17" />
                <span class="nav-label">{{ $home['label'] }}</span>
            </a>

            @foreach ($drawer as $item)
                @php($isHere = request()->routeIs($item['route']) && ! $item['hash'])
                <a href="{{ route($item['route']) }}{{ $item['hash'] ? '#'.$item['hash'] : '' }}"
                   title="{{ $item['label'] }}"
                   class="nav-link nav-link--drawer {{ $isHere ? 'is-current' : '' }}"
                   @if ($isHere) aria-current="page" @endif>
                    <x-icon :name="$item['icon']" class="nav-icon" :size="17" />
                    <span class="nav-label">{{ $item['label'] }}</span>
                </a>
            @endforeach

            <details class="nav-group" open>
                <summary class="nav-link nav-group-toggle" title="Company">
                    <span class="nav-group-title">
                        <x-icon name="briefcase" class="nav-icon" :size="17" />
                        <span class="nav-label">Company</span>
                    </span>
                    <span class="nav-group-caret" aria-hidden="true"></span>
                </summary>
                <div class="nav-group-panel">
                    @foreach ($company as $item)
                        @php($hasHash = isset($item['hash']))
                        <a href="{{ route($item['route']) }}{{ $hasHash ? '#'.$item['hash'] : '' }}"
                           title="{{ $item['label'] }}"
                           class="nav-link nav-link--sub {{ ! $hasHash && request()->routeIs($item['route']) ? 'is-current' : '' }}"
                           @if (! $hasHash && request()->routeIs($item['route'])) aria-current="page" @endif>
                            <x-icon :name="$iconMap[$item['route']] ?? 'file-check'" class="nav-icon" :size="16" />
                            <span class="nav-label">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </details>

            <a href="{{ route('docs') }}"
               title="Docs"
               class="nav-link nav-link--rail {{ request()->routeIs('docs') ? 'is-current' : '' }}"
               @if (request()->routeIs('docs')) aria-current="page" @endif>
                <x-icon name="book" class="nav-icon" :size="17" />
                <span class="nav-label">Docs</span>
            </a>

            <a href="{{ route('faq') }}"
               title="FAQ"
               class="nav-link nav-link--rail {{ request()->routeIs('faq') ? 'is-current' : '' }}"
               @if (request()->routeIs('faq')) aria-current="page" @endif>
                <x-icon name="help-circle" class="nav-icon" :size="17" />
                <span class="nav-label">FAQ</span>
            </a>

            <a href="{{ route($emplostart['route']) }}"
               title="{{ $emplostart['label'] }}"
               class="nav-link nav-link--student {{ request()->routeIs($emplostart['route']) ? 'is-current' : '' }}"
               @if (request()->routeIs($emplostart['route'])) aria-current="page" @endif>
                <x-icon name="sparkles" class="nav-icon" :size="17" />
                <span class="nav-label">{{ $emplostart['label'] }}</span>
            </a>

            <a href="{{ route($contact['route']) }}"
               title="{{ $contact['label'] }}"
               class="nav-link {{ request()->routeIs($contact['route']) ? 'is-current' : '' }}"
               @if (request()->routeIs($contact['route'])) aria-current="page" @endif>
                <x-icon name="mail" class="nav-icon" :size="17" />
                <span class="nav-label">{{ $contact['label'] }}</span>
            </a>

            <a href="{{ route('free-hr-audit') }}"
               title="{{ $ui['nav_audit_label'] }}"
               class="nav-link nav-link--cta {{ request()->routeIs('free-hr-audit') ? 'is-current' : '' }}"
               @if (request()->routeIs('free-hr-audit')) aria-current="page" @endif>
                <x-icon name="shield-check" class="nav-icon" :size="17" />
                <span class="nav-label">{{ $ui['nav_audit_label'] }}</span>
            </a>

            <button class="nav-theme" type="button" data-theme-toggle aria-pressed="false"
                    data-label-dark="{{ $ui['theme_toggle_dark'] }}"
                    data-label-light="{{ $ui['theme_toggle_light'] }}"
                    data-text-dark="{{ $ui['theme_footer_dark'] }}"
                    data-text-light="{{ $ui['theme_footer_light'] }}">
                <x-icon name="moon" class="theme-glyph icon-moon" :size="17" />
                <x-icon name="sun" class="theme-glyph icon-sun" :size="17" />
                <span data-theme-text>{{ $ui['theme_footer_dark'] }}</span>
            </button>
        </nav>

        <div class="header-actions">
            <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false"
                    data-label-dark="{{ $ui['theme_toggle_dark'] }}"
                    data-label-light="{{ $ui['theme_toggle_light'] }}">
                <span class="theme-glyph icon-moon"><x-icon name="moon" :size="18" /></span>
                <span class="theme-glyph icon-sun"><x-icon name="sun" :size="18" /></span>
            </button>
            <a href="{{ route('free-hr-audit') }}" class="btn btn--teal btn--sm" title="{{ $ui['nav_audit_label'] }}">
                <x-icon name="shield-check" class="nav-icon nav-icon--cta" :size="16" />
                <span class="nav-label">{{ $ui['nav_audit_label'] }}</span>
            </a>
            <button class="nav-toggle" type="button" id="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="{{ $ui['menu_open'] }}">
                <span></span>
            </button>
        </div>
    </div>
</header>
