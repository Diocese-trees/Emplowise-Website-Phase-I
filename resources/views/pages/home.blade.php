@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    {{-- Centered Typed Curiosity Stage (Zero clutter above the fold) --}}
    <section class="hero hero--editorial hero--typed-stage">
        <div class="shell typed-stage-inner">
            <p class="typed-question-display"
               data-typed-questions="{{ json_encode($copy['curiosity_questions']) }}"
               data-typed-key="emplowise:home:q"
               aria-live="polite">
                <span data-typed-text>{{ $copy['curiosity_questions'][0] }}</span><span class="typed-cursor" aria-hidden="true"></span>
            </p>
            <p class="typed-stage-brand">{{ $copy['meet_label'] }}</p>
            <p class="typed-stage-tagline">{{ $copy['tagline'] }}</p>
        </div>
    </section>

    {{-- Core Overview + MVP moved below the fold --}}
    <section class="section home-overview" id="overview">
        <div class="shell hero-grid hero-grid--clean">
            <div class="hero-copy">
                <div class="hero-brand-mark">
                    <img class="hero-brand-logo hero-brand-logo--light" src="{{ asset_v('img/emplowise-horiz.svg') }}" alt="Emplowise" width="184" height="40" decoding="async">
                    <img class="hero-brand-logo hero-brand-logo--dark" src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="184" height="40" decoding="async">
                </div>
                <p class="kicker">{{ $copy['kicker'] }}</p>
                @php($h1Text = $seo['h1'] ?? '')
                @php($h1Accent = $seo['h1_accent'] ?? null)
                <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
                <p class="hero-lead">{{ $seo['intro'] }}</p>

                <div class="hero-actions">
                    <a href="{{ route('what-we-do') }}#cost-calculation" class="btn btn--teal">
                        {{ $copy['cta_primary'] }}
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn--ghost">{{ $copy['cta_secondary'] }}</a>
                </div>
            </div>

            <aside class="hero-mvp" id="hero-panel" aria-label="{{ $copy['mvp']['title'] }}">
                <div class="hero-mvp-head">
                    <span class="hero-mvp-kicker">{{ $copy['mvp']['kicker'] }}</span>
                    <span class="hero-mvp-badge">{{ $copy['mvp']['badge'] }}</span>
                </div>
                <p class="hero-mvp-title">{{ $copy['mvp']['title'] }}</p>
                <dl class="hero-mvp-list">
                    @foreach ($copy['mvp']['rows'] as $row)
                        <div class="hero-mvp-row">
                            <dt>
                                <strong>{{ $row['label'] }}</strong>
                                <span>{{ $row['detail'] }}</span>
                            </dt>
                            <dd>{{ $row['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </aside>
        </div>
    </section>

    <section class="section section--alt home-research" id="research-cases">
        <div class="shell home-research-grid">
            <div class="home-finding">
                <p class="kicker">{{ $copy['research']['kicker'] }}</p>
                <h2>{{ $copy['research']['heading'] }}</h2>
                <div class="home-finding-callout">
                    <strong class="home-finding-stat">{{ $copy['research']['finding_stat'] }}</strong>
                    <span>{{ $copy['research']['finding_label'] }}</span>
                </div>
                <p class="lede">{{ $copy['research']['finding_body'] }}</p>
                <a href="{{ route('what-we-do') }}#case-studies" class="link-arrow">{{ $copy['research']['cta'] }}</a>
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

    <section class="section home-scope" id="what-we-run">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $copy['pillars']['kicker'] }}</p>
                    <h2>{{ $seo['h2'] }}</h2>
                </div>
                <p class="lede">{{ $copy['pillars']['lede'] }}</p>
            </div>

            <div class="home-scope-list">
                @foreach ($copy['pillars']['rows'] as $row)
                    <a class="home-scope-row" href="{{ route('what-we-do') }}#{{ $row['slug'] }}">
                        <span class="home-scope-num">{{ $row['num'] }}</span>
                        <span class="home-scope-body">
                            <strong>{{ $row['title'] }}</strong>
                            <span>{{ $row['desc'] }}</span>
                        </span>
                        <span class="home-scope-link">
                            {{ $copy['pillars']['card_link'] }}
                            <x-icon name="arrow-right" :size="15" />
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="home-build-strip" id="emplostart-spotlight">
                <div class="home-build-copy">
                    <span class="home-build-kicker">{{ $copy['emplostart_build']['kicker'] }}</span>
                    <h3>{{ $copy['emplostart_build']['heading'] }}</h3>
                    <p class="home-build-punchline">{{ $copy['emplostart_build']['body'] }}</p>
                </div>
                <a href="{{ route('emplostart') }}" class="btn btn--curiosity btn--sm">
                    <x-icon name="sparkles" :size="15" />
                    <span>{{ $copy['emplostart_build']['cta'] }}</span>
                    <x-icon name="arrow-right" :size="15" />
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/typed-question.js') }}" defer></script>
@endpush
