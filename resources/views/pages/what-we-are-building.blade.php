@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    @php
        $renders = [
            [
                'id' => 'attendance-bot',
                'num' => '01',
                'title' => 'Attendance Bot',
                'tag' => 'Shift & Payroll Sync',
                'src' => asset_v('img/software/render-01-attendance-bot.svg'),
                'summary' => 'Local daily check-in ledger with automated grace-window math, leave balance sync, and AI overtime flagging ready for monthly PKR payroll.',
            ],
            [
                'id' => 'image-checkin-bot',
                'num' => '02',
                'title' => 'Check-In with Image Verification Bot',
                'tag' => 'Local Photo Verification',
                'src' => asset_v('img/software/render-02-image-checkin-bot.svg'),
                'summary' => 'Verifies desk and remote shift check-ins with local photo-hash matching and AI liveness checks while keeping images 100% on your local machine.',
            ],
            [
                'id' => 'sales-performance',
                'num' => '03',
                'title' => 'Sales Performance Dashboard',
                'tag' => 'Quota & Appraisal KPIs',
                'src' => asset_v('img/software/render-03-sales-performance.svg'),
                'summary' => 'Tracks representative quota attainment, monthly closed PKR volume, and AI coaching insights directly tied to quarterly HR performance scorecards.',
            ],
            [
                'id' => 'sales-tracker',
                'num' => '04',
                'title' => 'Sales Tracker',
                'tag' => 'Local Deal Pipeline',
                'src' => asset_v('img/software/render-04-sales-tracker.svg'),
                'summary' => 'Organizes qualified leads, proposals, contract reviews, and closed deals locally with AI follow-up reminders and zero per-seat CRM fees.',
            ],
            [
                'id' => 'interview-tracker-bot',
                'num' => '05',
                'title' => 'Interview Tracker Bot',
                'tag' => 'Hiring Quota & Rubrics',
                'src' => asset_v('img/software/render-05-interview-tracker-bot.svg'),
                'summary' => 'Manages candidate shortlists, structured interview scorecards, monthly hiring quotas, and AI panel summaries for Day-1 onboarding.',
            ],
        ];
    @endphp

    <div class="ai-banner" role="note">
        <div class="shell ai-banner-inner">
            <span class="ai-banner-dot" aria-hidden="true"></span>
            <span>{{ $copy['banner'] }}</span>
        </div>
    </div>

    <section class="page-head page-head--compact ai-hero">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ config('emplowise.copy.layout.breadcrumb_home') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $copy['breadcrumb'] }}</span>
            </nav>
            @php
                $h1Text = $seo['h1'] ?? '';
                $h1Accent = $seo['h1_accent'] ?? null;
            @endphp
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>

            <div class="local-ai-callout">
                <strong>These are all local softwares with AI-based support.</strong>
                <span>Your attendance, verification hashes, sales ledgers, and hiring records run locally under your control without per-seat cloud lock-in.</span>
            </div>

            <div class="hero-actions ai-actions">
                <a class="btn btn--teal" href="{{ route('free-hr-audit') }}">
                    {{ $copy['cta'] }}
                    <x-icon name="arrow-right" :size="16" />
                </a>
                <a class="btn btn--ghost" href="{{ route('what-we-do') }}">{{ $copy['back_label'] }}</a>
            </div>
        </div>
    </section>

    {{-- Interactive 3-Image Slideshow Stage Showcasing All 5 Brand-Locked Renders --}}
    <section class="section section--alt sw-showcase-section" id="local-software-showcase">
        <div class="shell">
            <div class="sw-showcase-head">
                <div>
                    <h2>Five Local Softwares With AI-Based Support</h2>
                    <p>Preview three screens side-by-side and cycle through all five Emplowise Brand Kit 2026 workspace renders.</p>
                </div>
                <div class="sw-carousel-controls">
                    <button type="button" class="btn btn--ghost btn--sm" id="sw-prev" aria-label="Previous software render">Prev</button>
                    <span class="sw-carousel-counter" id="sw-counter" aria-live="polite">01 / 05</span>
                    <button type="button" class="btn btn--teal btn--sm" id="sw-next" aria-label="Next software render">
                        Next
                        <x-icon name="arrow-right" :size="15" />
                    </button>
                </div>
            </div>

            {{-- 5 Tool Selector Pills --}}
            <div class="sw-selector-bar" aria-label="Select local software screen">
                @foreach ($renders as $idx => $render)
                    <button type="button"
                            class="sw-selector-pill {{ $idx === 0 ? 'is-active' : '' }}"
                            data-sw-tab="{{ $idx }}"
                            aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}">
                        <span class="sw-pill-num">{{ $render['num'] }}</span>
                        <span>{{ $render['title'] }}</span>
                    </button>
                @endforeach
            </div>

            {{-- 3-Image Simultaneous Slideshow Stage (Left Preview + Center Active Hero + Right Preview) --}}
            <div class="sw-trio-stage" id="sw-trio-stage" tabindex="0" aria-label="Three-panel software render slideshow">
                @foreach ($renders as $idx => $render)
                    @php
                        $posClass = match ($idx) {
                            0 => 'is-center',
                            1 => 'is-right',
                            4 => 'is-left',
                            default => 'is-hidden',
                        };
                    @endphp
                    <figure class="sw-slide {{ $posClass }}"
                            data-sw-slide="{{ $idx }}"
                            data-sw-title="{{ $render['title'] }}"
                            data-sw-tag="{{ $render['tag'] }}"
                            data-sw-summary="{{ $render['summary'] }}">
                        <div class="sw-slide-frame">
                            <img src="{{ $render['src'] }}"
                                 alt="{{ $render['title'] }} - Emplowise local software with AI-based support"
                                 width="1200"
                                 height="720"
                                 loading="{{ $idx < 3 ? 'eager' : 'lazy' }}"
                                 decoding="async">
                        </div>
                        <figcaption class="sw-slide-caption">
                            <div class="sw-slide-meta">
                                <span class="sw-slide-badge">{{ $render['num'] }} · {{ $render['tag'] }}</span>
                                <span class="sw-slide-local">Local Software · AI-Based Support</span>
                            </div>
                            <h3>{{ $render['title'] }}</h3>
                            <p>{{ $render['summary'] }}</p>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="shell">
            <div class="section-head">
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['modules_heading'] }} {{ $copy['modules_lede'] }}</p>
            </div>

            <div class="ai-modules">
                @foreach ($copy['modules'] as $module)
                    <article class="ai-module">
                        <span class="ai-module-icon" aria-hidden="true">
                            @switch($module['icon'])
                                @case('payroll')
                                    <x-icon name="card" :size="22" />
                                    @break
                                @case('performance')
                                    <x-icon name="chart-bars" :size="22" />
                                    @break
                                @default
                                    <x-icon name="shield-check" :size="22" />
                            @endswitch
                        </span>
                        <p class="ai-module-status">{{ $copy['module_status'] }}</p>
                        <h3>{{ $module['name'] }}</h3>
                        <p>{{ $module['body'] }}</p>
                    </article>
                @endforeach
            </div>

            <p class="ai-back">
                <a class="link-arrow" href="{{ route('what-we-do') }}">{{ $copy['back_label'] }}</a>
            </p>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/software-carousel.js') }}" defer></script>
@endpush
