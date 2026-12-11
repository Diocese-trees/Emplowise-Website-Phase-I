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

    <section class="section section--tight contact-section">
        <div class="shell">
            <nav class="contact-anchor-bar" aria-label="Contact page sections">
                <a class="chip" href="#book-call">Schedule a Call</a>
                <a class="chip" href="#terms-summary">Engagement Rules</a>
                <a class="chip" href="#direct-email">Direct Email</a>
                <a class="chip" href="#resources">Resources</a>
                <a class="chip" href="#ask-ai">Ask AI</a>
            </nav>

            {{-- Direct channel first: one panel, two actions, and the answers
                 people look for before writing (hours, reply time, base). --}}
            <section class="contact-panel" id="book-call" aria-labelledby="contact-panel-title">
                <div class="contact-panel-copy">
                    <p class="contact-panel-kicker">{{ $copy['panel_kicker'] }}</p>
                    <h2 id="contact-panel-title">{{ $copy['panel_heading'] }}</h2>
                    <p>{{ $copy['panel_body'] }}</p>
                    <div class="contact-panel-actions">
                        <a class="btn btn--light" href="mailto:{{ $copy['email'] }}">
                            <x-icon name="mail" :size="18" />
                            {{ $copy['panel_email_cta'] }}
                        </a>
                        <a class="btn btn--outline-light" href="{{ route('free-hr-audit') }}">
                            {{ $copy['panel_audit_cta'] }}
                            <x-icon name="arrow-right" :size="16" />
                        </a>
                    </div>
                </div>

                <dl class="contact-facts">
                    <div class="contact-fact">
                        <dt><x-icon name="clock" :size="15" />{{ $copy['fact_hours_label'] }}</dt>
                        <dd>{{ $copy['fact_hours'] }}</dd>
                    </div>
                    <div class="contact-fact">
                        <dt><x-icon name="mail" :size="15" />{{ $copy['fact_reply_label'] }}</dt>
                        <dd>{{ $copy['fact_reply'] }}</dd>
                    </div>
                    <div class="contact-fact">
                        <dt><x-icon name="shield-check" :size="15" />{{ $copy['fact_base_label'] }}</dt>
                        <dd>{{ $copy['fact_base'] }}</dd>
                    </div>
                </dl>
            </section>

            <section class="card contact-tldr" id="terms-summary" aria-labelledby="contact-tldr-title">
                <p class="kicker">{{ $copy['tldr_kicker'] }}</p>
                <h2 id="contact-tldr-title">{{ $copy['tldr_heading'] }}</h2>
                <ul class="notes-list">
                    @foreach ($copy['tldr_points'] as $point)
                        <li><span>{{ $point }}</span></li>
                    @endforeach
                </ul>
                <details class="contact-tldr-details">
                    <summary>{{ $copy['tldr_terms_toggle'] }}</summary>
                    <ul class="notes-list">
                        @foreach ($copy['tldr_full_terms'] as $clause)
                            <li><span>{{ $clause }}</span></li>
                        @endforeach
                    </ul>
                    <div class="contact-email-actions">
                        <a class="btn btn--ghost btn--sm" href="{{ route('terms') }}">Read Terms of Service</a>
                        <a class="btn btn--ghost btn--sm" href="{{ route('privacy') }}">Read Privacy Policy</a>
                    </div>
                </details>
            </section>

            <div class="contact-grid">
                <section class="contact-card" id="direct-email" aria-labelledby="contact-email-title">
                    <h2 id="contact-email-title">{{ $copy['email_heading'] }}</h2>
                    <p>{{ $copy['email_body'] }}</p>
                    {{-- TODO: replace hello@emplowise.com with the live inbox before launch. --}}
                    <a class="contact-email" href="mailto:{{ $copy['email'] }}">{{ $copy['email'] }}</a>
                    <div class="contact-email-actions">
                        <a class="btn btn--primary btn--sm" href="mailto:{{ $copy['email'] }}">
                            {{ $copy['email_write'] }}
                            <x-icon name="arrow-right" :size="16" />
                        </a>
                        <button class="btn btn--ghost btn--sm" type="button" id="copy-email"
                            data-email="{{ $copy['email'] }}"
                            data-done="{{ $copy['copy_done'] }}"
                            data-fail="{{ $copy['copy_fail'] }}">
                            <x-icon name="copy" :size="16" />
                            <span class="copy-label">{{ $copy['copy_label'] }}</span>
                        </button>
                    </div>
                    <p class="contact-copy-status" id="copy-feedback" role="status" aria-live="polite"></p>
                </section>

                <section class="contact-card contact-card--resources" id="resources" aria-labelledby="contact-resources-title">
                    <h2 id="contact-resources-title">{{ $copy['resources_heading'] }}</h2>
                    <div class="chip-row contact-pills">
                        @foreach ($copy['resources'] as $resource)
                            <a class="chip" href="{{ route($resource['route']) }}">{{ $resource['label'] }}</a>
                        @endforeach
                    </div>
                    <p class="contact-card-foot">{{ $copy['resources_note'] }}</p>
                </section>

                <section class="contact-card contact-card--ai contact-card--wide" id="ask-ai" aria-labelledby="contact-ai-title">
                    <div class="contact-card--ai-copy">
                        <h2 id="contact-ai-title">{{ $copy['ai_heading'] }}</h2>
                        <p>{{ $copy['ai_body'] }}</p>
                    </div>
                    <div class="chip-row contact-pills">
                        @foreach ($copy['ai_links'] as $link)
                            <a class="chip contact-ai-pill" href="{{ $link['href'].rawurlencode($copy['ai_query']) }}" target="_blank" rel="noopener noreferrer">
                                {{ $link['label'] }}
                                <x-icon name="external" :size="14" />
                            </a>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection
