@php
    // Main layout sidebar: core pages requested upfront without secondary clutter;
    // EmploStart (linked as-is), Contact, Pitch Deck, Terms & Privacy live in the bottom taper & contextual links.
    $items = [
        ['label' => 'Home', 'route' => 'home', 'hash' => null, 'icon' => 'home'],
        ['label' => 'Services', 'route' => 'what-we-do', 'hash' => null, 'icon' => 'briefcase'],
        ['label' => 'Pricing', 'route' => 'why-emplowise', 'hash' => null, 'icon' => 'card'],
        ['label' => 'Where\'s AI?', 'route' => 'what-we-are-building', 'hash' => null, 'icon' => 'chip'],
        ['label' => 'Our Story', 'route' => 'what-we-are', 'hash' => null, 'icon' => 'users'],
        ['label' => 'Resources', 'route' => 'docs', 'hash' => null, 'icon' => 'book'],
        ['label' => 'FAQ', 'route' => 'faq', 'hash' => null, 'icon' => 'help-circle'],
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
            @foreach ($items as $item)
                @php($isHere = request()->routeIs($item['route']))
                <a href="{{ route($item['route']) }}{{ $item['hash'] ? '#'.$item['hash'] : '' }}"
                   title="{{ $item['label'] }}"
                   class="nav-link {{ $isHere ? 'is-current' : '' }}"
                   @if ($isHere) aria-current="page" @endif>
                    <x-icon :name="$item['icon']" class="nav-icon" :size="17" />
                    <span class="nav-label">{{ $item['label'] }}</span>
                </a>
            @endforeach

            <a href="{{ route('contact') }}"
               title="{{ $ui['nav_cta_label'] }}"
               class="nav-link nav-link--cta {{ request()->routeIs('contact') ? 'is-current' : '' }}"
               @if (request()->routeIs('contact')) aria-current="page" @endif>
                <x-icon name="calendar" class="nav-icon" :size="17" />
                <span class="nav-label">{{ $ui['nav_cta_label'] }}</span>
            </a>

            <button class="nav-theme" type="button" data-theme-toggle aria-pressed="false"
                    data-label-amoled="{{ $ui['theme_toggle_amoled'] ?? 'Switch to AMOLED black theme' }}"
                    data-label-dark="{{ $ui['theme_toggle_dark'] }}"
                    data-label-light="{{ $ui['theme_toggle_light'] }}"
                    data-text-amoled="{{ $ui['theme_footer_amoled'] ?? 'AMOLED mode' }}"
                    data-text-dark="{{ $ui['theme_footer_dark'] }}"
                    data-text-light="{{ $ui['theme_footer_light'] }}">
                <x-icon name="moon" class="theme-glyph icon-moon" :size="17" />
                <x-icon name="sun" class="theme-glyph icon-sun" :size="17" />
                <span data-theme-text>{{ $ui['theme_footer_amoled'] ?? 'AMOLED mode' }}</span>
            </button>
        </nav>

        <div class="header-actions">
            <button class="theme-toggle" type="button" data-theme-toggle aria-pressed="false"
                    data-label-amoled="{{ $ui['theme_toggle_amoled'] ?? 'Switch to AMOLED black theme' }}"
                    data-label-dark="{{ $ui['theme_toggle_dark'] }}"
                    data-label-light="{{ $ui['theme_toggle_light'] }}">
                <span class="theme-glyph icon-moon"><x-icon name="moon" :size="18" /></span>
                <span class="theme-glyph icon-sun"><x-icon name="sun" :size="18" /></span>
            </button>
            <a href="{{ route('contact') }}" class="btn btn--teal btn--sm" title="{{ $ui['nav_cta_label'] }}">
                <x-icon name="calendar" class="nav-icon nav-icon--cta" :size="16" />
                <span class="nav-label">{{ $ui['nav_cta_label'] }}</span>
            </a>
            <button class="nav-toggle" type="button" id="nav-toggle" aria-expanded="false" aria-controls="main-nav" aria-label="{{ $ui['menu_open'] }}">
                <span></span>
            </button>
        </div>
    </div>
</header>
