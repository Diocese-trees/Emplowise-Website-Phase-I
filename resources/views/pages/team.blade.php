@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>{{ $team['breadcrumb'] }}</span>
            </nav>
            <p class="kicker">{{ $team['kicker'] }}</p>
            @php($h1Text = $seo['h1'] ?? '')
            @php($h1Accent = $seo['h1_accent'] ?? null)
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    <section class="section team-section" id="team">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $team['kicker'] }}</p>
                    <h2>{{ $seo['h2'] }}</h2>
                </div>
                <p class="lede">{{ $team['showcase_lede'] }}</p>
            </div>

            @include('partials.team-showcase', ['team' => $team])
        </div>
    </section>

    <section class="cta-band">
        <div class="shell cta-inner">
            <div>
                <h2>{{ $team['cta_heading'] }}</h2>
                <p class="muted">{{ $team['cta_body'] }}</p>
            </div>
            <div class="cta-actions">
                <a href="{{ route('contact') }}" class="btn btn--teal">Contact Emplowise</a>
                <a href="{{ route('what-we-are') }}" class="btn btn--outline-light">Read Our Story</a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/team.js') }}" defer></script>
@endpush
