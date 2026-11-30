@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ config('emplowise.copy.layout.breadcrumb_home') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $copy['breadcrumb'] }}</span>
            </nav>
            <p class="kicker">{{ $copy['kicker'] }}</p>
            @php($h1Text = $seo['h1'] ?? '')
            @php($h1Accent = $seo['h1_accent'] ?? null)
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">
                {{ $seo['intro'] }}
            </p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['why']['kicker'] }}</p>
                <h2>{{ $copy['why']['heading'] }}</h2>
                <p class="lede">{{ $copy['why']['lede'] }}</p>
            </div>
            <div class="grid-3">
                @foreach ($copy['why']['cards'] as $card)
                    <article class="pos-card">
                        <h3>{{ $card['title'] }}</h3>
                        <p>{{ $card['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['pricing']['kicker'] }}</p>
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['pricing']['lede'] }}</p>
            </div>
            <div class="price-grid">
                @foreach ($packages as $package)
                    <article class="price-card {{ $package['featured'] ? 'price-card--featured' : '' }}">
                        @if ($package['featured'])
                            <span class="price-tag">{{ $copy['tag'] }}</span>
                        @endif
                        <p class="price-name">{{ $package['name'] }}</p>
                        <p class="price-amount">{{ $package['price_display'] }}</p>
                        <p class="price-period">{{ $package['period'] }}</p>
                        <span class="price-capacity">{{ $package['capacity'] }}</span>
                        <ul class="price-list">
                            <li>{{ $package['summary'] }}</li>
                            <li>{{ $package['best_for'] }}</li>
                        </ul>
                        <p class="price-note">{{ $package['inclusions'] }}</p>
                        <a href="{{ route('free-hr-audit') }}" class="btn {{ $package['featured'] ? 'btn--light' : 'btn--ghost' }} btn--sm s8">
                            {{ $package['price_pkr'] === null ? $copy['button_quote'] : $copy['button_audit'] }}
                        </a>
                    </article>
                @endforeach
            </div>
            <p class="price-foot">{{ $copy['pricing']['foot'] }}</p>

            <div class="grid-2 s9">
                <div>
                    <h2 class="s10">{{ $copy['includes']['heading'] }}</h2>
                    <ul class="notes-list">
                        @foreach ($notes as $note)
                            <li><span>{{ $note }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="card card--flat">
                    <p class="kicker s11">{{ $copy['guardrail']['kicker'] }}</p>
                    <h3 class="s12">{{ $copy['guardrail']['heading'] }}</h3>
                    <p class="small s13">
                        {{ $copy['guardrail']['body'] }}
                    </p>
                    <a href="{{ route('free-hr-audit') }}" class="link-arrow">{{ $copy['guardrail']['link'] }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--alt">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['catalogue']['kicker'] }}</p>
                <h2>{{ $copy['catalogue']['heading'] }}</h2>
                <p class="lede">
                    {{ $copy['catalogue']['lede'] }}
                </p>
            </div>

            <div class="catalogue-grid">
                @foreach (collect($services)->groupBy('pillar') as $family => $items)
                    <div class="catalogue-col">
                        <p class="catalogue-family">{{ $family }}</p>
                        <ul class="catalogue-list">
                            @foreach ($items as $service)
                                <li>{{ $service['name'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
            <p class="service-table-note">
                Service scope is set out on the
                <a href="{{ route('what-we-do') }}">{{ $copy['catalogue']['link'] }}</a>.
                Which services sit inside your retainer is confirmed after your Free HR Audit.
            </p>
        </div>
    </section>

    <section class="cta-band">
        <div class="shell cta-inner">
            <h2>{{ $copy['cta_band']['heading'] }}</h2>
            <div class="cta-actions">
                <a href="{{ route('free-hr-audit') }}" class="btn btn--teal">{{ $copy['cta_band']['primary'] }}</a>
                <a href="{{ route('faq') }}" class="btn btn--outline-light">{{ $copy['cta_band']['secondary'] }}</a>
            </div>
        </div>
    </section>
@endsection
