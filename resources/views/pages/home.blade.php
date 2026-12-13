@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    {{-- 1. Connected Brand + 4-Pillar Hub (Compact, interactive, zero empty stage or _ USP line) --}}
    <section class="section home-hub-hero" id="overview">
        <div class="shell">
            {{-- Dynamic Animated Pain-Point Ticker with GPU Highlight & Live Cursor --}}
            <div class="home-pain-banner">
                <p class="typed-question-display"
                   data-typed-questions="{{ json_encode($copy['curiosity_questions']) }}"
                   data-typed-key="emplowise:home:q"
                   aria-live="polite">
                    <span class="typed-highlight-wrap">
                        <span data-typed-text>{{ $copy['curiosity_questions'][0] }}</span>
                        <span class="typed-highlight-bar" data-typed-bar aria-hidden="true"></span>
                    </span><span class="typed-cursor" aria-hidden="true"></span>
                </p>
            </div>

            {{-- Emplowise Logo Visually Connected to All 4 HR Pillars --}}
            <div class="home-connected-hub" id="hero-panel">
                <div class="home-hub-anchor hero-copy">
                    <div class="home-hub-logo-node">
                        <img class="hero-brand-logo hero-brand-logo--light" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="210" height="45" decoding="async">
                        <img class="hero-brand-logo hero-brand-logo--dark" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="210" height="45" decoding="async">
                    </div>
                    @php($h1Text = $seo['h1'] ?? '')
                    @php($h1Accent = $seo['h1_accent'] ?? null)
                    <h1 class="home-hub-h1">@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
                    <p class="home-hub-lead">{{ $seo['intro'] }}</p>
                </div>

                <div class="home-hub-stem" aria-hidden="true">
                    <span class="home-hub-stem-v"></span>
                    <span class="home-hub-stem-h"></span>
                </div>

                <div class="home-pillar-connectors" aria-label="Four connected Emplowise HR pillars">
                    @foreach ($copy['pillars']['rows'] as $row)
                        <a class="home-pillar-node" href="{{ route('what-we-do') }}#{{ $row['slug'] }}">
                            <span class="home-pillar-pin" aria-hidden="true"></span>
                            <div class="home-pillar-top">
                                <span class="home-pillar-num">{{ $row['num'] }}</span>
                                <x-icon name="arrow-right" :size="15" />
                            </div>
                            <h3 class="home-pillar-title">{{ $row['title'] }}</h3>
                            <p class="home-pillar-desc">{{ $row['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Case Study + Oversized "?" Why Emplowise? --}}
    <section class="section section--alt home-why-case" id="why-emplowise-case">
        <div class="shell home-why-grid">
            <div class="home-why-anchor">
                <div class="home-why-mark-row">
                    <span class="home-big-qmark" aria-hidden="true">?</span>
                    <div>
                        <h2 class="home-why-heading">Why Emplowise?</h2>
                        <p class="home-why-sub">{{ $copy['tagline'] }}</p>
                    </div>
                </div>
                <div class="home-finding-callout">
                    <strong class="home-finding-stat">{{ $copy['research']['finding_stat'] }}</strong>
                    <span>{{ $copy['research']['finding_label'] }}</span>
                </div>
                <p class="lede">{{ $copy['research']['finding_body'] }}</p>
                <div class="home-why-links">
                    <a href="{{ route('why-emplowise') }}" class="link-arrow">Compare monthly retainers</a>
                    <a href="{{ route('what-we-are') }}" class="link-arrow">Read our story</a>
                </div>
            </div>

            <div class="home-cases-ledger" aria-label="Case study benchmarks">
                @foreach ($copy['research']['cases'] as $item)
                    <article class="home-case-row">
                        <div class="home-case-meta">
                            <span>{{ $item['code'] }}</span>
                            <strong>{{ $item['metric'] }}</strong>
                        </div>
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['summary'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. Explore Our Services + Book a Call / Cost Calculator / Ask Emplobot --}}
    <section class="section home-next-actions" id="explore-services">
        <div class="shell">
            <div class="home-services-gateway">
                <div class="home-services-gateway-copy">
                    <h2>{{ $seo['h2'] }}</h2>
                    <p>{{ $copy['pillars']['lede'] }}</p>
                </div>
                <a href="{{ route('what-we-do') }}" class="btn btn--teal">
                    <span>Explore Our Services</span>
                    <x-icon name="arrow-right" :size="16" />
                </a>
            </div>

            <div class="home-action-trio" aria-label="Direct ways to start">
                <a href="{{ route('free-hr-audit') }}" class="home-action-card home-action-card--primary">
                    <span class="home-action-tag">01 · Direct Consultation</span>
                    <h3>Book a Call</h3>
                    <p>Schedule a focused diagnostic review and map your written HR gap list before committing.</p>
                    <span class="home-action-cta">Schedule now <x-icon name="arrow-right" :size="15" /></span>
                </a>

                <a href="{{ route('what-we-do') }}#cost-calculation" class="home-action-card">
                    <span class="home-action-tag">02 · Instant Estimate</span>
                    <h3>Cost Calculator</h3>
                    <p>Compare internal single-hire overhead against fixed PKR 40,000 and PKR 75,000 monthly tiers.</p>
                    <span class="home-action-cta">Run calculation <x-icon name="arrow-right" :size="15" /></span>
                </a>

                <button type="button" class="home-action-card home-action-card--bot" data-open-chat>
                    <span class="home-action-tag">03 · Instant Answers</span>
                    <h3>Ask Emplobot</h3>
                    <p>Query verified pricing, recruitment quotas, payroll scope, or policies in English or Roman Urdu.</p>
                    <span class="home-action-cta">Open Emplobot <x-icon name="sparkles" :size="15" /></span>
                </button>
            </div>

            {{-- 4. What Are We Building? -> Check out EmploStart --}}
            <div class="home-build-strip" id="emplostart-spotlight">
                <div class="home-build-copy">
                    <h3>What are we building?</h3>
                    <p class="home-build-punchline">{{ $copy['emplostart_build']['body'] }}</p>
                </div>
                <a href="{{ route('emplostart') }}" class="btn btn--curiosity btn--sm">
                    <x-icon name="sparkles" :size="15" />
                    <span>Check out EmploStart</span>
                    <x-icon name="arrow-right" :size="15" />
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/typed-question.js') }}" defer></script>
@endpush
