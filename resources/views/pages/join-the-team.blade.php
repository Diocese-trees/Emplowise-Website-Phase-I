@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head page-head--compact">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ config('emplowise.copy.layout.breadcrumb_home') }}</a>
                <span aria-hidden="true">/</span>
                <span>Join the Team</span>
            </nav>
            @php
                $h1Text = $seo['h1'] ?? '';
                $h1Accent = $seo['h1_accent'] ?? null;
            @endphp
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    <section class="section section--tight join-section">
        <div class="shell">
            <div class="join-grid">
                {{-- Left: Local Browser Resume & Profile Role Matcher --}}
                <div class="join-matcher-card">
                    <span class="kicker">Local Role Matcher</span>
                    <h2>{{ $seo['h2'] }}</h2>
                    <p class="muted">Paste your resume summary or upload a plain-text/Markdown file. Analysis runs 100% locally inside your browser; zero data leaves your device until you submit.</p>

                    <div class="field">
                        <label for="join-resume-file">Upload resume (.txt, .md)</label>
                        <input id="join-resume-file" type="file" accept=".txt,.md,text/plain,text/markdown">
                    </div>

                    <div class="field">
                        <label for="join-resume-text">Or paste your resume, skills, and experience</label>
                        <textarea id="join-resume-text" rows="7" maxlength="6000" placeholder="Example: 2 years running payroll, Excel attendance tracking, onboarding contracts, employee KPI reviews, or candidate screening..."></textarea>
                    </div>

                    <div class="join-matcher-actions">
                        <button type="button" class="btn btn--teal btn--sm" id="join-analyze-btn">Test my profile fit</button>
                        <button type="button" class="btn btn--ghost btn--sm" id="join-clear-btn">Clear</button>
                    </div>

                    <div class="join-match-result" id="join-match-result" aria-live="polite" hidden>
                        <span class="kicker" id="join-match-badge">Suggested Fit</span>
                        <h3 id="join-match-role">HR Operations Coordinator</h3>
                        <p id="join-match-reason"></p>
                        <button type="button" class="btn btn--ghost btn--sm" id="join-apply-role-btn">Use this role in application &rarr;</button>
                    </div>
                </div>

                {{-- Right: Application Form (Contact-aligned) --}}
                <div class="contact-flat-form-wrap">
                    <form class="contact-form contact-form--flat"
                          id="join-form"
                          data-endpoint="{{ route('api.audit.store') }}"
                          data-desk-email="{{ $contact['email'] }}"
                          novalidate>
                        <div class="form-grid">
                            <div class="field field--full" data-field="role">
                                <label for="join-role">Target role at Emplowise</label>
                                <select id="join-role" name="topic" required>
                                    <option value="HR Operations Lead">HR Operations Lead (Payroll &amp; Governance)</option>
                                    <option value="Recruitment Coordinator">Recruitment Coordinator (Screening &amp; Shortlists)</option>
                                    <option value="Policy & Compliance Writer">Policy &amp; Compliance Writer (Handbooks &amp; SOPs)</option>
                                    <option value="Growth & Content Strategist">Growth &amp; Content Strategist (B2B HR Marketing)</option>
                                    <option value="Local AI & Automation Builder">Local AI &amp; Automation Builder (Custom AI ERPs)</option>
                                </select>
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field" data-field="contact_name">
                                <label for="join-name">Full name</label>
                                <input id="join-name" name="contact_name" type="text" autocomplete="name" maxlength="120" placeholder="Your full name" required>
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field" data-field="email">
                                <label for="join-email">Email address</label>
                                <input id="join-email" name="email" type="email" inputmode="email" autocomplete="email" maxlength="160" placeholder="you@example.com" required>
                                <span class="field-error" role="alert"></span>
                            </div>

                            <div class="field field--full" data-field="profile_url">
                                <label for="join-profile-url">LinkedIn or Portfolio URL (optional)</label>
                                <input id="join-profile-url" name="profile_url" type="url" maxlength="240" placeholder="https://linkedin.com/in/your-profile">
                            </div>

                            <div class="field field--full" data-field="message">
                                <label for="join-message">Why Emplowise &amp; key experience</label>
                                <textarea id="join-message" name="message" rows="4" maxlength="800" placeholder="Share your strongest HR, recruiting, policy, or systems execution proof..." required></textarea>
                                <span class="field-error" role="alert"></span>
                            </div>
                        </div>

                        <div class="contact-form-actions">
                            <button type="submit" class="btn btn--teal" id="join-submit">
                                <span>Submit application</span>
                                <x-icon name="arrow-right" :size="16" />
                            </button>
                            <p class="small muted contact-form-note">Direct desk review. Zero automated rejection bots.</p>
                        </div>

                        <p class="form-status" id="join-status" role="status" aria-live="polite"></p>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset_v('js/join-team.js') }}" defer></script>
@endpush
