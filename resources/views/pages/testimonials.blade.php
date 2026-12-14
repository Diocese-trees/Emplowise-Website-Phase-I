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
            @php
                $h1Text = $seo['h1'] ?? '';
                $h1Accent = $seo['h1_accent'] ?? null;
            @endphp
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    <section class="section section--tight">
        <div class="shell">
            <div class="section-head">
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['lede'] }}</p>
            </div>

            <div class="grid-3">
                @foreach ($copy['benchmarks'] as $item)
                    <article class="card">
                        <span class="badge">{{ $item['tag'] }}</span>
                        <p class="home-finding-stat">{{ $item['stat'] }}</p>
                        <h3>{{ $item['title'] }}</h3>
                        <p>{{ $item['detail'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--alt">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <h2>{{ $copy['slots_heading'] }}</h2>
                </div>
                <p class="lede">{{ $copy['slots_note'] }}</p>
            </div>

            <div class="grid-3">
                @foreach ($copy['slots'] as $slot)
                    <article class="card testimonial-slot-card">
                        <span class="testimonial-slot-code">{{ $slot['code'] }}</span>
                        <h3>{{ $slot['segment'] }}</h3>
                        <blockquote class="testimonial-quote">{{ $slot['quote'] }}</blockquote>
                        <p class="testimonial-scope">{{ $slot['scope'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="shell cta-inner">
            <div>
                <h2>Start with a written Free HR Audit.</h2>
                <p class="muted">Review our published benchmarks against your current team size and hiring plan.</p>
            </div>
            <div class="cta-actions">
                <a href="{{ route('free-hr-audit') }}" class="btn btn--teal">Book a Free HR Audit</a>
                <a href="{{ route('contact') }}" class="btn btn--outline-light">Contact Emplowise</a>
            </div>
        </div>
    </section>
@endsection
