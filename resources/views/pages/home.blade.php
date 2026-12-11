@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    @php
        $serviceCount = count(config('emplowise.services'));
    @endphp

    <section class="hero hero--editorial">
        <div class="shell hero-grid">
            <div class="hero-copy">
                <p class="kicker">{{ $copy['kicker'] }}</p>
                @php($h1Text = $seo['h1'] ?? '')
                @php($h1Accent = $seo['h1_accent'] ?? null)
                <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
                <p class="hero-tagline">{{ $copy['tagline'] }}</p>
                <p class="hero-lead">{{ $seo['intro'] }}</p>

                <div class="hero-actions">
                    <a href="{{ route('what-we-do') }}#cost-calculation" class="btn btn--teal">
                        {{ $copy['cta_primary'] }}
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn--ghost">{{ $copy['cta_secondary'] }}</a>
                    <a href="{{ route('what-we-are-building') }}" class="btn btn--ghost">{{ $copy['cta_ai'] }}</a>
                </div>

                <dl class="hero-proof hero-proof--light">
                    @foreach ($copy['proof'] as $item)
                        <div>
                            <dt>{{ $item['label'] }}</dt>
                            <dd>{{ $item['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <aside class="hero-panel hero-panel--editorial" id="hero-panel" aria-label="{{ $copy['panel']['aria'] }}">
                <div class="hero-panel-head">
                    <p class="hero-panel-title">{{ $copy['panel']['title'] }}</p>
                    <span class="live-dot">{{ $copy['panel']['live'] }}</span>
                </div>

                <div class="stack-rows">
                    <div class="stack-row stack-row--payroll">
                        <span class="stack-body">
                            <span class="stack-label">{{ $copy['panel']['rows'][0]['label'] }}</span>
                            <span class="stack-count">{{ count($pillars[0]['services']) }} {{ $copy['panel']['services_suffix'] }}</span>
                        </span>
                        <span class="stack-state">{{ $copy['panel']['rows'][0]['state'] }}</span>
                    </div>

                    <div class="stack-row stack-row--performance">
                        <span class="stack-body">
                            <span class="stack-label">{{ $copy['panel']['rows'][1]['label'] }}</span>
                            <span class="stack-count">{{ count($pillars[1]['services']) }} {{ $copy['panel']['services_suffix'] }}</span>
                        </span>
                        <span class="stack-state">{{ $copy['panel']['rows'][1]['state'] }}</span>
                    </div>

                    <div class="stack-row stack-row--policy">
                        <span class="stack-body">
                            <span class="stack-label">{{ $copy['panel']['rows'][2]['label'] }}</span>
                            <span class="stack-count">{{ count($pillars[2]['services']) }} {{ $copy['panel']['services_suffix'] }}</span>
                        </span>
                        <span class="stack-state">{{ $copy['panel']['rows'][2]['state'] }}</span>
                    </div>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat"><span>{{ $copy['panel']['stats']['services'] }}</span><b data-count="{{ $serviceCount }}">{{ $serviceCount }}</b></div>
                    <div class="hero-stat"><span>{{ $copy['panel']['stats']['stages'] }}</span><b data-count="{{ count($methodology) }}">{{ count($methodology) }}</b></div>
                    <div class="hero-stat"><span>{{ $copy['panel']['stats']['tools'] }}</span><b data-count="6">6</b></div>
                </div>
            </aside>
        </div>
    </section>

    <section class="section" id="pillars">
        <div class="shell">
            <div class="section-head section-head--split reveal">
                <div>
                    <p class="kicker">{{ $copy['pillars']['kicker'] }}</p>
                    <h2>{{ $seo['h2'] }}</h2>
                </div>
                <p class="lede">{{ $copy['pillars']['lede'] }}</p>
            </div>

            <div class="pillar-grid">
                @foreach ($pillars as $index => $pillar)
                    <article class="pillar pillar--{{ $pillar['slug'] }} reveal" data-delay="{{ $index + 1 }}">
                        <a class="pillar-head pillar-head--link" href="{{ route('what-we-do') }}#{{ $pillar['slug'] }}">
                            <span class="pillar-top">
                                <span class="pillar-badge">
                                    <span class="pillar-num">{{ $pillar['number'] }}</span>
                                </span>
                                <span class="pillar-arrow" aria-hidden="true">
                                    <x-icon name="arrow-right" :size="16" />
                                </span>
                            </span>
                            <h3>{{ $pillar['name'] }}</h3>
                            <span class="pillar-kicker">{{ $pillar['kicker'] }}</span>
                            <span class="pillar-summary">{{ $pillar['summary'] }}</span>
                            <span class="pillar-card-link">{{ $copy['pillars']['card_link'] }}</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--alt home-entry-band" id="entry-path">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $copy['entry_flow']['kicker'] }}</p>
                    <h2>{{ $copy['entry_flow']['heading'] }}</h2>
                </div>
                <div class="home-entry-links">
                    <a href="{{ route('contact') }}" class="link-arrow">{{ $copy['entry_flow']['cta_contact'] }}</a>
                    <a href="{{ route('emplostart') }}" class="link-arrow">{{ $copy['entry_flow']['cta_emplostart'] }}</a>
                </div>
            </div>

            <div class="grid-3 home-entry-grid">
                @foreach ($copy['entry_flow']['steps'] as $item)
                    <article class="card home-entry-card">
                        <span class="pillar-num">{{ $item['step'] }}</span>
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
