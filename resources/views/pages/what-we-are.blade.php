@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>{{ $copy['breadcrumb'] }}</span>
            </nav>
            <p class="kicker">{{ rtrim($brand['essence'], '.') }}</p>
            @php($h1Text = $seo['h1'] ?? '')
            @php($h1Accent = $seo['h1_accent'] ?? null)
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    {{-- Story Beat 1 & 2: Why Emplowise + How We Started --}}
    <section class="section section--tight" id="why-emplowise">
        <div class="shell story-beats-grid">
            <div class="story-beat-block">
                <p class="kicker">{{ $copy['why_kicker'] }}</p>
                <h2>{{ $copy['etymology']['heading'] }}</h2>
                <p class="lede">{{ $mission['body'] }}</p>
                <div class="etymology-grid">
                    @foreach ($copy['etymology']['cards'] as $card)
                        <article class="card etymology-card">
                            <p class="etymology-word">{{ $card['word'] }}</p>
                            <p>{{ $card['meaning'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <aside class="card story-origin-card" id="how-we-started">
                <p class="kicker">{{ $copy['started_kicker'] }}</p>
                <h3>{{ $copy['started_heading'] }}</h3>
                <p class="story-origin-body">{{ $mission['origin'] }}</p>
                <p class="small muted">
                    {{ str_replace([':category', ':market', ':expansion'], [$brand['category'], $brand['market'], $brand['expansion']], $copy['category_line']) }}
                </p>
            </aside>
        </div>
    </section>

    {{-- Story Beat 3: What We Do Different + Concise Operating Principles --}}
    <section class="section section--alt" id="what-we-do-different">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['different_kicker'] }}</p>
                <h2>{{ $copy['different_heading'] }}</h2>
                <p class="lede">{{ $copy['values']['lede'] }}</p>
            </div>

            <div class="grid-3 story-diff-grid">
                @foreach ($copy['different_points'] as $idx => $point)
                    <article class="card story-diff-card">
                        <span class="value-index">0{{ $idx + 1 }}</span>
                        <h3>{{ $point['label'] }}</h3>
                        <p>{{ $point['detail'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="grid-4 philosophy-grid story-values-compact">
                @foreach ($values as $index => $value)
                    <article class="value-card">
                        <span class="value-index">0{{ $index + 1 }}</span>
                        <h3>{{ $value['title'] }}</h3>
                        <p>{{ $value['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Delivery + Dedicated Team Link --}}
    <section class="section section--ice" id="delivery">
        <div class="shell split">
            <div>
                <p class="kicker">{{ $copy['delivery']['kicker'] }}</p>
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['delivery']['lede'] }}</p>
                <div class="story-team-link">
                    <p class="kicker">{{ $copy['team_banner_kicker'] }}</p>
                    <h3>{{ $copy['team_banner_heading'] }}</h3>
                    <a href="{{ route('team') }}" class="btn btn--teal btn--sm">
                        {{ $copy['team_banner_cta'] }}
                        <x-icon name="arrow-right" :size="15" />
                    </a>
                </div>
            </div>
            <div>
                <ul class="index-list">
                    @foreach ($brand['delivery'] as $line)
                        <li><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
                <p class="small muted s8">{{ $copy['delivery']['note'] }}</p>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="shell cta-inner">
            <h2>{{ $copy['cta_band']['heading'] }}</h2>
            <div class="cta-actions">
                <a href="{{ route('contact') }}" class="btn btn--teal">{{ $copy['cta_band']['primary'] }}</a>
                <a href="{{ route('what-we-do') }}#cost-calculation" class="btn btn--outline-light">{{ $copy['cta_band']['secondary'] }}</a>
            </div>
        </div>
    </section>
@endsection
