@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head page-head--compact">
        <div class="shell">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ config('emplowise.copy.layout.breadcrumb_home') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $copy['breadcrumb'] }}</span>
            </nav>
            @php($h1Text = $seo['h1'] ?? '')
            @php($h1Accent = $seo['h1_accent'] ?? null)
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    <section class="section section--tight partner-showcase-section">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <h2>{{ $seo['h2'] }}</h2>
                </div>
                <p class="lede">{{ $copy['lede'] }}</p>
            </div>

            @include('partials.partner-carousel', ['copy' => $copy])
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/partner-carousel.js') }}" defer></script>
@endpush
