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
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['pricing']['kicker'] }}</p>
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['pricing']['lede'] }}</p>
            </div>

            <div class="price-grid">
                @foreach ($packages as $package)
                    @php($isCustom = ! empty($package['is_custom_slider']))
                    <article class="price-card {{ $package['featured'] ? 'price-card--featured' : '' }} {{ $isCustom ? 'price-card--custom' : '' }}">
                        @if (! empty($package['badge']))
                            <span class="price-tag">{{ $package['badge'] }}</span>
                        @endif
                        <p class="price-name">{{ $package['name'] }}</p>
                        @if ($isCustom)
                            <p class="price-amount" id="custom-price-display">PKR 80,000</p>
                            <p class="price-period">{{ $package['period'] }}</p>
                            <span class="price-capacity" id="custom-capacity-display">{{ $package['capacity'] }}</span>

                            <div class="custom-slider-wrap">
                                <label class="custom-slider-label" for="custom-retainer-slider">
                                    Adjust monthly budget (PKR 40,000 - 120,000)
                                </label>
                                <input id="custom-retainer-slider" class="custom-slider-input" type="range"
                                       min="40000" max="120000" step="5000" value="80000">
                                <div class="custom-slider-scale" aria-hidden="true">
                                    <span>40k</span>
                                    <span>80k</span>
                                    <span>120k</span>
                                </div>
                            </div>

                            <p class="price-quota-live" id="custom-recruitments-display">{{ $package['recruitments'] }}</p>

                            <ul class="price-list">
                                @foreach ($package['features'] as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>
                            <a id="custom-audit-link"
                               href="{{ route('contact') }}?budget=80000"
                               data-base-href="{{ route('contact') }}"
                               class="btn btn--teal btn--sm s8">
                                {{ $copy['button_quote'] }}
                            </a>
                        @else
                            <p class="price-amount">{{ $package['price_display'] }}</p>
                            <p class="price-period">{{ $package['period'] }}</p>
                            <span class="price-capacity">{{ $package['capacity'] }}</span>
                            <ul class="price-list">
                                @foreach ($package['features'] as $feature)
                                    <li>{{ $feature }}</li>
                                @endforeach
                            </ul>
                            <a href="{{ route('contact') }}?plan={{ $package['slug'] }}" class="btn {{ $package['featured'] ? 'btn--light' : 'btn--ghost' }} btn--sm s8">
                                {{ $copy['button_audit'] }}
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
            <p class="price-foot">{{ $copy['pricing']['foot'] }}</p>
        </div>
    </section>

    <section class="section section--alt" id="pricing-logic">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['logic']['kicker'] }}</p>
                <h2>{{ $copy['logic']['heading'] }}</h2>
                <p class="lede">{{ $copy['logic']['lede'] }}</p>
            </div>

            <div class="grid-2 pricing-logic-grid">
                @foreach ($copy['logic']['points'] as $point)
                    <article class="card pricing-logic-card">
                        <span class="pillar-num">{{ $point['num'] }}</span>
                        <h3>{{ $point['title'] }}</h3>
                        <p>{{ $point['text'] }}</p>
                    </article>
                @endforeach
            </div>

            <div class="grid-2 s9">
                <div>
                    <h3 class="s10">{{ $copy['includes']['heading'] }}</h3>
                    <ul class="notes-list">
                        @foreach ($notes as $note)
                            <li><span>{{ $note }}</span></li>
                        @endforeach
                    </ul>
                </div>
                <div class="card card--flat">
                    <p class="kicker s11">{{ $copy['guardrail']['kicker'] }}</p>
                    <h3 class="s12">{{ $copy['guardrail']['heading'] }}</h3>
                    <p class="small s13">{{ $copy['guardrail']['body'] }}</p>
                    <a href="{{ route('what-we-do') }}#cost-calculation" class="link-arrow">{{ $copy['guardrail']['link'] }}</a>
                </div>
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

@push('scripts')
    <script src="{{ asset_v('js/pricing.js') }}" defer></script>
@endpush
@endsection
