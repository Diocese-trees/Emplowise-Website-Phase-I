@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    {{-- 1. Restored Dramatic Typed Hook Question + Logo Landing Stage --}}
    <section class="hero hero--editorial hero--typed-stage">
        <div class="shell typed-stage-inner">
            <div class="home-stage-logo">
                <img class="hero-brand-logo hero-brand-logo--light" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="210" height="45" decoding="async">
                <img class="hero-brand-logo hero-brand-logo--dark" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="210" height="45" decoding="async">
            </div>

            <p class="typed-question-display"
               data-typed-questions="{{ json_encode($copy['curiosity_questions']) }}"
               data-typed-key="emplowise:home:q"
               aria-live="polite">
                <span class="typed-highlight-wrap">
                    <span data-typed-text>{{ $copy['curiosity_questions'][0] }}</span>
                    <span class="typed-highlight-bar" data-typed-bar aria-hidden="true"></span>
                </span><span class="typed-cursor" aria-hidden="true"></span>
            </p>

            <p class="typed-stage-brand">{{ $copy['meet_label'] }}</p>
            <p class="typed-stage-tagline">{{ $copy['tagline'] }}</p>

            <div class="home-stage-scroll">
                <a href="#overview" class="btn btn--teal btn--sm">
                    <span>Explore Emplowise</span>
                    <x-icon name="arrow-right" :size="15" />
                </a>
            </div>
        </div>
    </section>

    {{-- 2. Unboxed Overview + Connected 4 HR Pillars (Zero Double Borders) --}}
    <section class="section home-overview" id="overview">
        <div class="shell">
            <div class="home-overview-intro" id="hero-panel">
                @php
                    $h1Text = $seo['h1'] ?? '';
                    $h1Accent = $seo['h1_accent'] ?? null;
                @endphp
                <h1 class="home-hub-h1">@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
                <p class="home-hub-lead">{{ $seo['intro'] }}</p>
            </div>

            <div class="home-connected-open">
                <div class="home-open-logo-pin">
                    <img class="hero-brand-logo hero-brand-logo--light" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="168" height="36" decoding="async">
                    <img class="hero-brand-logo hero-brand-logo--dark" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="168" height="36" decoding="async">
                </div>

                <div class="home-hub-stem" aria-hidden="true">
                    <span class="home-hub-stem-v"></span>
                    <span class="home-hub-stem-h"></span>
                </div>

                <div class="home-pillar-connectors" aria-label="Four connected Emplowise HR pillars">
                    @foreach ($copy['pillars']['rows'] as $row)
                        <a class="home-pillar-node home-pillar-node--open" href="{{ route('what-we-do') }}#{{ $row['slug'] }}">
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

    {{-- 3. Strengthened "Why Emplowise?" Thesis + Operational Case Studies --}}
    <section class="section section--alt home-why-case" id="why-emplowise-case">
        <div class="shell home-why-grid">
            <div class="home-why-anchor">
                <span class="home-why-eyebrow">The Why of Emplowise</span>
                <h2 class="home-why-heading">Why Emplowise exists: Senior HR governance without full-time overhead.</h2>
                <p class="home-why-thesis">
                    Most growing startups rely on one overloaded coordinator juggling spreadsheets, WhatsApp approvals, and agency fees. Emplowise replaces that fragmentation with one accountable remote HR team, written SOPs, and published PKR pricing before a single invoice is signed.
                </p>

                <div class="home-why-pillars-brief">
                    <div>
                        <strong>Predictable Cost</strong>
                        <span>Fixed PKR 40,000 and PKR 75,000 retainers with 3 to 7 hires included.</span>
                    </div>
                    <div>
                        <strong>Written Order</strong>
                        <span>Signed contracts, leave ledgers, and quarterly appraisals in place within 30 days.</span>
                    </div>
                </div>

                <div class="home-finding-callout">
                    <strong class="home-finding-stat">{{ $copy['research']['finding_stat'] }}</strong>
                    <span>{{ $copy['research']['finding_label'] }}</span>
                </div>

                <div class="home-why-links">
                    <a href="{{ route('why-emplowise') }}" class="link-arrow">Compare monthly retainers</a>
                    <a href="{{ route('what-we-are') }}" class="link-arrow">Read our story</a>
                    <a href="{{ route('testimonials') }}" class="link-arrow">Benchmarks &amp; testimonials</a>
                </div>
            </div>

            <div class="home-cases-ledger" aria-label="Case study benchmarks">
                @foreach ($copy['research']['cases'] as $item)
                    <article class="home-case-row home-case-row--open">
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

    {{-- 4. 3-Step Client Roadmap + Services Gateway + Student-Only EmploStart --}}
    <section class="section home-next-actions" id="explore-services">
        <div class="shell">
            <div class="home-services-gateway home-services-gateway--open">
                <div class="home-services-gateway-copy">
                    <h2>{{ $seo['h2'] }}</h2>
                    <p>{{ $copy['pillars']['lede'] }}</p>
                </div>
                <a href="{{ route('what-we-do') }}" class="btn btn--teal">
                    <span>Explore Our Services</span>
                    <x-icon name="arrow-right" :size="16" />
                </a>
            </div>

            <div class="home-roadmap" aria-label="Three-step client onboarding roadmap">
                <div class="home-roadmap-rail" aria-hidden="true"></div>

                <a href="{{ route('free-hr-audit') }}" class="home-roadmap-step">
                    <span class="home-roadmap-dot">01</span>
                    <div class="home-roadmap-body">
                        <span class="home-action-tag">Step 01</span>
                        <h3>Book a Call</h3>
                        <p>Lock a focused slot to walk us through your current headcount, hiring pressure, and HR bottlenecks.</p>
                        <span class="home-action-cta">Book a call <x-icon name="arrow-right" :size="15" /></span>
                    </div>
                </a>

                <a href="{{ route('what-we-do') }}#cost-calculation" class="home-roadmap-step">
                    <span class="home-roadmap-dot">02</span>
                    <div class="home-roadmap-body">
                        <span class="home-action-tag">Step 02</span>
                        <h3>Let Us Assess</h3>
                        <p>Review payroll inputs, contracts, and estimated PKR retainer savings inside the diagnostic &amp; Cost Calculator.</p>
                        <span class="home-action-cta">Start assessment <x-icon name="arrow-right" :size="15" /></span>
                    </div>
                </a>

                <div class="home-roadmap-step">
                    <span class="home-roadmap-dot">03</span>
                    <div class="home-roadmap-body">
                        <span class="home-action-tag">Step 03</span>
                        <h3>Ask Team</h3>
                        <p>Message our team directly or query Emplobot on hiring quotas, written deliverables, and trial charters.</p>
                        <div class="home-roadmap-links">
                            <a href="{{ route('contact') }}" class="home-action-cta">Contact team <x-icon name="arrow-right" :size="15" /></a>
                            <button type="button" class="home-action-cta-btn" data-open-chat>Ask Emplobot</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Strictly Student-Focused "What Are We Building?" Spotlight --}}
            <div class="home-build-strip home-build-strip--students" id="emplostart-spotlight">
                <div class="home-build-copy">
                    <span class="home-build-student-tag">For Students &amp; Early-Career Talent</span>
                    <h3>What are we building for students?</h3>
                    <p class="home-build-punchline">EmploStart is our free local-first career toolkit helping students prepare ATS-ready CVs, refine their LinkedIn presence, and step into fair jobs without paywalls.</p>
                </div>
                <a href="{{ route('emplostart') }}" class="btn btn--curiosity btn--sm">
                    <x-icon name="sparkles" :size="15" />
                    <span>Explore EmploStart for Students</span>
                    <x-icon name="arrow-right" :size="15" />
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/typed-question.js') }}" defer></script>
@endpush
