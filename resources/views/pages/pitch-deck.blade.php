@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@push('head')
    <meta name="robots" content="{{ $page['robots'] }}">
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset_v('css/showcase.css') }}">
@endpush

@section('content')
    @php($h1Text = $seo['h1'] ?? '')
    @php($h1Accent = $seo['h1_accent'] ?? null)
    @php($total = '07')

    <section class="page-head show-head">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ config('emplowise.copy.layout.breadcrumb_home') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $page['kicker'] }}</span>
            </nav>
            <p class="kicker">{{ $page['kicker'] }}</p>
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
            <div class="hero-actions show-download">
                <a class="btn btn--teal" href="{{ asset_v($page['download']['path']) }}" download>
                    {{ $page['download']['label'] }}
                </a>
                <a class="btn btn--ghost" href="{{ route('contact') }}">Book a call</a>
                <span class="show-download-meta">{{ $page['download']['meta'] }}</span>
            </div>
        </div>
    </section>

    <div class="deck" id="deck">
        <div class="deck-bar">
            <div class="shell shell--narrow deck-bar-inner" role="group" aria-label="Deck controls">
                <button class="deck-btn" type="button" id="deck-prev" aria-label="Previous slide">
                    <span aria-hidden="true">&larr;</span> Prev
                </button>
                <p class="deck-counter" id="deck-counter" aria-live="polite" aria-atomic="true">01 / {{ $total }}</p>
                <button class="deck-btn" type="button" id="deck-next" aria-label="Next slide">
                    Next <span aria-hidden="true">&rarr;</span>
                </button>
                <div class="deck-bar-actions">
                    <button class="deck-btn" type="button" id="deck-mode" aria-pressed="false">Present</button>
                    <a class="btn btn--teal btn--sm deck-dl" href="{{ asset_v($page['download']['path']) }}" download aria-label="Download the deck as a PowerPoint file">
                        <span class="deck-dl-full">{{ $page['download']['label'] }}</span>
                        <span class="deck-dl-short" aria-hidden="true">PPTX</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="shell shell--narrow">
            <ol class="deck-slides" id="deck-slides">
                {{-- SLIDE 01: WHAT IS EMPLOWISE? --}}
                <li class="deck-slide deck-slide--navy" id="slide-1">
                    <div class="deck-slide-head">
                        <img class="deck-logo deck-logo--primary" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="125" height="32">
                        <img class="deck-logo deck-logo--reverse" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="125" height="32">
                        <span class="deck-slide-count" aria-hidden="true">01 / {{ $total }}</span>
                    </div>
                    <h2>What is Emplowise? Senior remote HR for SMEs.</h2>
                    <ul class="deck-blocks deck-blocks--2">
                        <li class="deck-block"><b>What it is</b><span>A dedicated remote HR team delivering Payroll, Performance Management, Policy &amp; Documentation, and Recruitment.</span></li>
                        <li class="deck-block"><b>Who it serves</b><span>Pakistani startups and SMEs of 5 to 100 employees operating without a senior in-house HR lead.</span></li>
                        <li class="deck-block"><b>Fixed pricing</b><span>Published monthly retainers: Starter PKR 40k (3 hires), Business PKR 75k (5–7 hires), Custom 40k–120k.</span></li>
                        <li class="deck-block"><b>Accountability</b><span>One assigned HR representative reporting directly to leadership, backed by specialist advisors.</span></li>
                    </ul>
                </li>

                {{-- SLIDE 02: WHAT DOES IT SOLVE IN ONE LINE WITH THREE EXAMPLES --}}
                <li class="deck-slide deck-slide--white" id="slide-2">
                    <div class="deck-slide-head">
                        <img class="deck-logo deck-logo--primary" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="125" height="32">
                        <img class="deck-logo deck-logo--reverse" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="125" height="32">
                        <span class="deck-slide-count" aria-hidden="true">02 / {{ $total }}</span>
                    </div>
                    <h2>One remote HR team replacing scattered admin overload.</h2>
                    <p class="deck-thesis">
                        <strong>In one line:</strong> Emplowise replaces informal spreadsheets, agency fees, and executive HR firefighting with one accountable monthly retainer.
                    </p>
                    <ul class="deck-blocks deck-blocks--3">
                        <li class="deck-block"><b>01 · Payroll accuracy</b><span>Ends end-of-month salary disputes, manual overtime errors, and missing leave logs before payday cutoffs.</span></li>
                        <li class="deck-block"><b>02 · Recruitment cost</b><span>Replaces surprise per-hire agency bills by building 3–7 vetted monthly recruitments straight into fixed tiers.</span></li>
                        <li class="deck-block"><b>03 · Policy &amp; records</b><span>Converts verbal promises into signed contracts, employee handbooks, indexed files, and clean PIP trails.</span></li>
                    </ul>
                </li>

                {{-- SLIDE 03: CASE STUDY --}}
                <li class="deck-slide deck-slide--mist" id="slide-3">
                    <div class="deck-slide-head">
                        <img class="deck-logo deck-logo--primary" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="125" height="32">
                        <img class="deck-logo deck-logo--reverse" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="125" height="32">
                        <span class="deck-slide-count" aria-hidden="true">03 / {{ $total }}</span>
                    </div>
                    <h2>Case benchmarks and 30-day SME stabilization.</h2>
                    <ul class="deck-blocks deck-blocks--2">
                        <li class="deck-block"><b>Benchmark 01 · +25% output</b><span>Consolidating 7+ disconnected HR tools into one workflow aligns with Urban's Group AI-First Operations benchmark (+25% output).</span></li>
                        <li class="deck-block"><b>Benchmark 02 · 50–70% cost spread</b><span>Fixed fractional remote retainers (PKR 40k–75k incl. hiring) achieve a 50–70% cost advantage (US BLS vs. Pakistan ops).</span></li>
                        <li class="deck-block"><b>30-Day stabilization</b><span>Week 1 gap map, Week 2 clean payroll &amp; SOPs, Weeks 3–4 active candidate shortlists and KPI scorecards.</span></li>
                        <li class="deck-block"><b>5-Day trial option</b><span>Evaluate live execution risk-free under a 1-page written charter before committing long term.</span></li>
                    </ul>
                </li>

                {{-- SLIDE 04: WHAT'S EMPLOSTART? --}}
                <li class="deck-slide deck-slide--white" id="slide-4">
                    <div class="deck-slide-head">
                        <img class="deck-logo deck-logo--primary" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="125" height="32">
                        <img class="deck-logo deck-logo--reverse" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="125" height="32">
                        <span class="deck-slide-count" aria-hidden="true">04 / {{ $total }}</span>
                    </div>
                    <h2>What's EmploStart? Free career readiness toolkit built by Emplowise.</h2>
                    <ul class="deck-blocks deck-blocks--2">
                        <li class="deck-block"><b>What it is</b><span>Six free, no-account career readiness modules actively built by Emplowise for graduates, pivoters, and job seekers.</span></li>
                        <li class="deck-block"><b>Shipped modules</b><span>Free ATS Resume Analyzer, Career Pivot Planner, Market Assessment, Mock Interview Prep, and Profile Builder.</span></li>
                        <li class="deck-block"><b>Zero paywalls</b><span>Funded sustainably by Emplowise client retainers with zero candidate fees, ad trackers, or pay-to-rank listings.</span></li>
                        <li class="deck-block"><b>Ecosystem tie</b><span>Raises applicant readiness across Pakistan while strengthening Emplowise active recruitment shortlists.</span></li>
                    </ul>
                </li>

                {{-- SLIDE 05: GTM --}}
                <li class="deck-slide deck-slide--navy" id="slide-5">
                    <div class="deck-slide-head">
                        <img class="deck-logo deck-logo--primary" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="125" height="32">
                        <img class="deck-logo deck-logo--reverse" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="125" height="32">
                        <span class="deck-slide-count" aria-hidden="true">05 / {{ $total }}</span>
                    </div>
                    <h2>GTM: Cost calculation into case-backed retainer.</h2>
                    <ul class="deck-flow">
                        <li>PKR Cost Calculator</li>
                        <li>Case Benchmarks</li>
                        <li>Book a Call &amp; 5-Day Trial</li>
                    </ul>
                    <ul class="deck-blocks deck-blocks--2">
                        <li class="deck-block"><b>Beachhead segment</b><span>Growing SMEs (10–50 headcount) across Karachi, Lahore, and Islamabad outgrowing spreadsheet HR.</span></li>
                        <li class="deck-block"><b>Transparent acquisition</b><span>Interactive cost calculator shows live PKR savings before any sales call is requested.</span></li>
                        <li class="deck-block"><b>High-trust conversion</b><span>Published case benchmarks flow directly to discovery calls and a 1-page 5-day trial charter.</span></li>
                        <li class="deck-block"><b>Expansion wedge</b><span>Predictable upsell from Starter (40k) to Business (75k) and Custom AI ERP retainers (40k–120k).</span></li>
                    </ul>
                </li>

                {{-- SLIDE 06: WHAT EMPLOWISE DOES DIFFERENT --}}
                <li class="deck-slide deck-slide--mist" id="slide-6">
                    <div class="deck-slide-head">
                        <img class="deck-logo deck-logo--primary" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="125" height="32">
                        <img class="deck-logo deck-logo--reverse" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="125" height="32">
                        <span class="deck-slide-count" aria-hidden="true">06 / {{ $total }}</span>
                    </div>
                    <h2>What Emplowise does differently from agencies and consultants.</h2>
                    <ul class="deck-blocks deck-blocks--4 deck-blocks--stepped">
                        <li class="deck-block"><b>Hires included</b><span>Non-negotiable PKR 40k/75k rates include 3–7 monthly hires with no surprise commissions.</span></li>
                        <li class="deck-block"><b>Full execution</b><span>We run Payroll, Appraisals, Contracts, and Recruitment monthly rather than advisory decks.</span></li>
                        <li class="deck-block"><b>Lean AI ERPs</b><span>Custom automation scoped for SME workflows without heavy enterprise licensing.</span></li>
                        <li class="deck-block"><b>Zero data collection</b><span>Public tools collect zero tracking data; client records remain indexed and client-owned.</span></li>
                    </ul>
                </li>

                {{-- SLIDE 07: CONTACT --}}
                <li class="deck-slide deck-slide--deepteal" id="slide-7">
                    <div class="deck-slide-head">
                        <img class="deck-logo deck-logo--primary" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="125" height="32">
                        <img class="deck-logo deck-logo--reverse" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="125" height="32">
                        <span class="deck-slide-count" aria-hidden="true">07 / {{ $total }}</span>
                    </div>
                    <h2>Direct contact: start with numbers or schedule a call.</h2>
                    <ul class="deck-blocks deck-blocks--2">
                        <li class="deck-block"><b>Operations hub</b><span>Karachi, Pakistan · Remote delivery nationwide (Mon–Fri, 09:00–18:00 PKT).</span></li>
                        <li class="deck-block"><b>Direct email</b><span>hello@emplowise.com: Direct routing to operations leadership within one business day.</span></li>
                        <li class="deck-block"><b>Schedule online</b><span>Book via /contact or run /what-we-do#cost-calculation to benchmark your team cost first.</span></li>
                        <li class="deck-block"><b>Career platform</b><span>Explore all 6 free readiness modules built by Emplowise at /emplostart.</span></li>
                    </ul>
                </li>
            </ol>
        </div>
    </div>

    <section class="show-cta">
        <div class="shell show-cta-inner">
            <div>
                <h2>Benchmark your HR cost, then speak directly with our team.</h2>
                <p>Download the 7-slide PowerPoint deck, estimate your monthly PKR savings, or schedule a discovery call.</p>
            </div>
            <div class="show-cta-actions">
                <a class="btn btn--teal" href="{{ route('what-we-do') }}#cost-calculation">Start with a cost calculation</a>
                <a class="btn btn--outline-light" href="{{ route('contact') }}">Book a call</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/deck.js') }}" defer></script>
@endpush
