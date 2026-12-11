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
            <div class="contact-hub-grid">
                {{-- Left: Proper Interactive Contact Form --------------------- --}}
                <div class="contact-card contact-form-card">
                    <p class="kicker">{{ $copy['form_kicker'] }}</p>
                    <h2>{{ $seo['h2'] }}</h2>

                    <div class="contact-topic-chips" role="group" aria-label="Quick topic selector">
                        @foreach ($copy['form_topics'] as $topicIdx => $topic)
                            <button type="button"
                                    class="filter-btn {{ $topicIdx === 0 ? 'is-active' : '' }}"
                                    data-contact-topic="{{ $topic }}">
                                {{ $topic }}
                            </button>
                        @endforeach
                    </div>

                    <form class="contact-form"
                          id="contact-form"
                          data-endpoint="{{ route('api.audit.store') }}"
                          data-founder-email="{{ $copy['founder_email'] }}"
                          novalidate>
                        <div class="form-grid">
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

                            <div class="field" data-field="company_name">
                                <label for="contact-company">Company / Team size <span class="muted">(optional)</span></label>
                                <input id="contact-company" name="company_name" type="text" autocomplete="organization" maxlength="160" placeholder="e.g. Acme Studio · 18 staff">
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field" data-field="topic">
                                <label for="contact-topic">Inquiry topic</label>
                                <select id="contact-topic" name="topic" required>
                                    @foreach ($copy['form_topics'] as $topic)
                                        <option value="{{ $topic }}">{{ $topic }}</option>
                                    @endforeach
                                </select>
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field field--full" data-field="message">
                                <div class="contact-label-row">
                                    <label for="contact-message">Your message</label>
                                    <span class="contact-char-count" id="contact-char-count">0 / 800</span>
                                </div>
                                <textarea id="contact-message" name="message" maxlength="800" placeholder="Share your headcount, hiring goal, or HR gap..." required></textarea>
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
                        <p class="kicker">Message prepared</p>
                        <h3 id="contact-success-title">Your inquiry is ready to send.</h3>
                        <p id="contact-success-body" class="small"></p>
                        <div class="contact-email-actions">
                            <a href="mailto:{{ $copy['founder_email'] }}" class="btn btn--teal btn--sm" id="contact-mailto-btn">
                                <x-icon name="mail" :size="16" />
                                <span>Send to {{ $copy['founder_email'] }}</span>
                            </a>
                            <button type="button" class="btn btn--ghost btn--sm" id="contact-copy-inquiry">Copy message</button>
                            <button type="button" class="btn btn--ghost btn--sm" id="contact-reset-btn">Edit message</button>
                        </div>
                        <p class="contact-copy-status" id="contact-copy-feedback" role="status" aria-live="polite"></p>
                    </div>
                </div>

                {{-- Right: In a rush? Founder & Strategic Lead Card ---------- --}}
                <aside class="contact-panel contact-founder-card" id="direct-email" aria-labelledby="founder-rush-title">
                    <div class="contact-founder-top">
                        <p class="contact-panel-kicker">{{ $copy['rush_kicker'] }}</p>
                        <h2 id="founder-rush-title">{{ $copy['rush_heading'] }}</h2>
                        <div class="contact-founder-id">
                            <strong>{{ $copy['founder_name'] }}</strong>
                            <span>{{ $copy['founder_title'] }}</span>
                        </div>

                        <a class="contact-founder-email" href="mailto:{{ $copy['founder_email'] }}">{{ $copy['founder_email'] }}</a>

                        <div class="contact-panel-actions">
                            <a class="btn btn--light btn--sm" href="mailto:{{ $copy['founder_email'] }}">
                                <x-icon name="mail" :size="16" />
                                {{ $copy['founder_cta'] }}
                            </a>
                            <button class="btn btn--outline-light btn--sm"
                                    type="button"
                                    id="copy-founder-email"
                                    data-email="{{ $copy['founder_email'] }}"
                                    data-done="{{ $copy['founder_done'] }}"
                                    data-fail="{{ $copy['copy_fail'] }}">
                                <x-icon name="copy" :size="15" />
                                <span>{{ $copy['founder_copy'] }}</span>
                            </button>
                        </div>
                        <p class="contact-copy-status contact-copy-status--light" id="copy-founder-feedback" role="status" aria-live="polite"></p>
                    </div>

                    <div class="contact-desk-block">
                        <span class="contact-desk-label">{{ $copy['desk_label'] }}</span>
                        <a class="contact-desk-mail" href="mailto:{{ $copy['email'] }}">{{ $copy['email'] }}</a>
                        <div class="contact-email-actions">
                            <a class="btn btn--outline-light btn--sm" href="mailto:{{ $copy['email'] }}">
                                {{ $copy['email_write'] }}
                            </a>
                            <button class="btn btn--outline-light btn--sm"
                                    type="button"
                                    id="copy-email"
                                    data-email="{{ $copy['email'] }}"
                                    data-done="{{ $copy['copy_done'] }}"
                                    data-fail="{{ $copy['copy_fail'] }}">
                                <x-icon name="copy" :size="15" />
                                <span class="copy-label">{{ $copy['copy_label'] }}</span>
                            </button>
                        </div>
                        <p class="contact-copy-status contact-copy-status--light" id="copy-feedback" role="status" aria-live="polite"></p>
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
                </aside>
            </div>

            {{-- Focused prompt: Are you looking for... --------------------- --}}
            <div class="contact-looking-band">
                <div>
                    <p class="kicker">{{ $copy['looking_kicker'] }}</p>
                    <h3>{{ $copy['looking_heading'] }}</h3>
                </div>
                <div class="contact-looking-actions">
                    <a href="{{ route('what-we-do') }}#cost-calculation" class="btn btn--teal">
                        {{ $copy['looking_cost_cta'] }}
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                    <a href="{{ route('free-hr-audit') }}" class="btn btn--ghost">
                        {{ $copy['looking_audit_cta'] }}
                        <x-icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/contact.js') }}" defer></script>
@endpush
