@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head page-head--compact">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ config('emplowise.copy.layout.breadcrumb_home') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $copy['breadcrumb'] }}</span>
            </nav>
            <h1>{{ $seo['h1'] }}</h1>
            <p class="lede">{{ $copy['subheadline'] }}</p>
        </div>
    </section>

    <section class="section section--tight contact-section">
        <div class="shell">
            <div class="contact-clean-layout">
                {{-- Left: Unboxed Simplified Dropdown Form --}}
                <div class="contact-flat-form-wrap">
                    <h2 class="sr-only">{{ $seo['h2'] }}</h2>

                    <form class="contact-form contact-form--flat"
                          id="contact-form"
                          data-endpoint="{{ route('api.audit.store') }}"
                          data-desk-email="{{ $copy['email'] }}"
                          novalidate>
                        <div class="form-grid">
                            <div class="field field--full" data-field="topic">
                                <label for="contact-topic">What can we help you with?</label>
                                <select id="contact-topic" name="topic" required>
                                    @foreach ($copy['form_topics'] as $topic)
                                        <option value="{{ $topic }}">{{ $topic }}</option>
                                    @endforeach
                                </select>
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field" data-field="contact_name">
                                <label for="contact-name">Your name</label>
                                <input id="contact-name" name="contact_name" type="text" autocomplete="name" maxlength="120" placeholder="Your full name" required>
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field" data-field="email">
                                <label for="contact-email">Work email</label>
                                <input id="contact-email" name="email" type="email" inputmode="email" autocomplete="email" maxlength="160" placeholder="you@company.com" required>
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field field--full" data-field="message">
                                <div class="contact-label-row">
                                    <label for="contact-message">Custom message or query</label>
                                    <span class="contact-char-count" id="contact-char-count">0 / 800</span>
                                </div>
                                <textarea id="contact-message" name="message" rows="4" maxlength="800" placeholder="Write your question, team size, or HR requirement..." required></textarea>
                                <span class="field-error" role="alert"></span>
                            </div>
                        </div>

                        <div class="contact-form-actions">
                            <button type="submit" class="btn btn--teal" id="contact-submit">
                                <span>{{ $copy['form_submit'] }}</span>
                                <x-icon name="arrow-right" :size="16" />
                            </button>
                            <p class="small muted contact-form-note">{{ $copy['form_note'] }}</p>
                        </div>

                        <p class="form-status" id="contact-status" role="status" aria-live="polite"></p>
                    </form>

                    <div class="contact-success" id="contact-success" hidden>
                        <h3 id="contact-success-title">Your query is ready to send.</h3>
                        <p id="contact-success-body" class="small"></p>
                        <div class="contact-email-actions">
                            <a href="mailto:{{ $copy['email'] }}" class="btn btn--teal btn--sm" id="contact-mailto-btn">
                                <x-icon name="mail" :size="16" />
                                <span>Send to {{ $copy['email'] }}</span>
                            </a>
                            <button type="button" class="btn btn--ghost btn--sm" id="contact-copy-inquiry">Copy message</button>
                            <button type="button" class="btn btn--ghost btn--sm" id="contact-reset-btn">Edit message</button>
                        </div>
                        <p class="contact-copy-status" id="contact-copy-feedback" role="status" aria-live="polite"></p>
                    </div>
                </div>

                {{-- Right: 3D Flippable Emplowise Visiting Card (Front: Company Desk | Back: Founder Email) --}}
                <aside class="contact-visiting-wrap">
                    <div class="visiting-flip-stage" id="direct-email">
                        <div class="visiting-flip-inner" id="visiting-flip-inner">
                            {{-- FRONT: Emplowise Official Visiting Card --}}
                            <div class="visiting-face visiting-face--front" aria-labelledby="visiting-card-title">
                                <div class="visiting-card-top">
                                    <img src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="136" height="29" decoding="async">
                                    <button type="button" class="visiting-flip-btn" id="visiting-flip-to-founder" aria-controls="visiting-flip-inner">
                                        Flip to Founder &rarr;
                                    </button>
                                </div>

                                <div class="visiting-card-mid">
                                    <p class="visiting-card-org" id="visiting-card-title">{{ config('emplowise.brand.legal_name') }} · {{ $copy['rush_kicker'] }}</p>
                                    <a class="visiting-card-email" href="mailto:{{ $copy['email'] }}">{{ $copy['email'] }}</a>
                                </div>

                                <div class="visiting-card-actions">
                                    <a class="btn btn--light btn--sm" href="mailto:{{ $copy['email'] }}">
                                        <x-icon name="mail" :size="15" />
                                        <span>{{ $copy['email_write'] }}</span>
                                    </a>
                                    <button class="btn btn--outline-light btn--sm"
                                            type="button"
                                            id="copy-email"
                                            data-email="{{ $copy['email'] }}"
                                            data-done="{{ $copy['copy_done'] }}"
                                            data-fail="{{ $copy['copy_fail'] }}">
                                        <x-icon name="copy" :size="14" />
                                        <span class="copy-label">{{ $copy['copy_label'] }}</span>
                                    </button>
                                </div>
                                <p class="contact-copy-status contact-copy-status--light" id="copy-feedback" role="status" aria-live="polite"></p>

                                <div class="visiting-card-foot">
                                    <span>{{ $copy['fact_base'] }}</span>
                                    <span>{{ $copy['fact_hours'] }}</span>
                                </div>
                            </div>

                            {{-- BACK: Founder Direct Visiting Side --}}
                            <div class="visiting-face visiting-face--back" aria-labelledby="founder-card-title">
                                <div class="visiting-card-top">
                                    <span class="visiting-card-rush">Founder Direct</span>
                                    <button type="button" class="visiting-flip-btn" id="visiting-flip-to-front" aria-controls="visiting-flip-inner">
                                        &larr; Front of Card
                                    </button>
                                </div>

                                <div class="visiting-card-mid">
                                    <p class="visiting-card-org" id="founder-card-title">{{ $copy['founder_name'] }} · #10 Strategic Lead</p>
                                    <a class="visiting-card-email" href="mailto:{{ $copy['founder_email'] }}">{{ $copy['founder_email'] }}</a>
                                </div>

                                <div class="visiting-card-actions">
                                    <a class="btn btn--light btn--sm" href="mailto:{{ $copy['founder_email'] }}">
                                        <x-icon name="mail" :size="15" />
                                        <span>Email Founder</span>
                                    </a>
                                    <button class="btn btn--outline-light btn--sm"
                                            type="button"
                                            id="copy-founder-email"
                                            data-email="{{ $copy['founder_email'] }}"
                                            data-done="{{ $copy['founder_done'] }}"
                                            data-fail="{{ $copy['copy_fail'] }}">
                                        <x-icon name="copy" :size="14" />
                                        <span>Copy Email</span>
                                    </button>
                                </div>
                                <p class="contact-copy-status contact-copy-status--light" id="copy-founder-feedback" role="status" aria-live="polite"></p>

                                <div class="visiting-card-foot">
                                    <span>Direct Strategic Escalation</span>
                                    <span>Reply in 1 business day</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="contact-quick-card">
                        <h3>{{ $copy['looking_heading'] }}</h3>
                        <div class="contact-looking-actions">
                            <a href="{{ route('what-we-do') }}#cost-calculation" class="btn btn--teal btn--sm">
                                {{ $copy['looking_cost_cta'] }}
                                <x-icon name="arrow-right" :size="15" />
                            </a>
                            <a href="{{ route('free-hr-audit') }}" class="btn btn--ghost btn--sm">
                                {{ $copy['looking_audit_cta'] }}
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/contact.js') }}" defer></script>
@endpush
