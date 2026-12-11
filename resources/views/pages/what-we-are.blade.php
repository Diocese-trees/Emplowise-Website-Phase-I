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
            <p class="kicker">{{ rtrim($brand['essence'], '.') }}</p>
            @php($h1Text = $seo['h1'] ?? '')
            @php($h1Accent = $seo['h1_accent'] ?? null)
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="shell split">
            <div>
                <p class="kicker">{{ $copy['etymology']['kicker'] }}</p>
                <h2>{{ $copy['etymology']['heading'] }}</h2>
                <p class="lede">{{ $mission['body'] }}</p>
                <p class="small muted s23">
                    {{ str_replace([':category', ':market', ':expansion'], [$brand['category'], $brand['market'], $brand['expansion']], $copy['category_line']) }}
                </p>
            </div>
            <div class="etymology-grid">
                @foreach ($copy['etymology']['cards'] as $card)
                    <article class="card etymology-card">
                        <p class="etymology-word">{{ $card['word'] }}</p>
                        <p>{{ $card['meaning'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--alt" id="philosophy">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['values']['kicker'] }}</p>
                <h2>{{ $copy['values']['heading'] }}</h2>
                <p class="lede">{{ $copy['values']['lede'] }}</p>
            </div>

            <div class="grid-4 philosophy-grid">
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

    <section class="section team-section" id="team">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $team['kicker'] }}</p>
                    <h2>{{ $teamSeo['h2'] }}</h2>
                </div>
                <p class="lede">{{ $team['showcase_lede'] }}</p>
            </div>

            @include('partials.team-showcase')
        </div>
    </section>

    <section class="section section--ice">
        <div class="shell split">
            <div>
                <p class="kicker">{{ $copy['delivery']['kicker'] }}</p>
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['delivery']['lede'] }}</p>
            </div>
            <div>
                <ul class="index-list">
                    @foreach ($brand['delivery'] as $line)
                        <li><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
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
