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
            @php
                $h1Text = $seo['h1'] ?? '';
                $h1Accent = $seo['h1_accent'] ?? null;
            @endphp
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    <section class="section section--tight" id="service-stack">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $copy['stack']['kicker'] }}</p>
                    <h2>{{ $copy['stack']['heading'] }}</h2>
                </div>
                <div>
                    <p class="lede">{{ $copy['stack']['lede'] }}</p>
                    <div class="hero-actions stack-actions">
                        <a href="#cost-calculation" class="btn btn--teal btn--sm">
                            {{ $copy['stack']['cta_calc'] }}
                            <x-icon name="arrow-right" :size="15" />
                        </a>
                        <a href="#services-tabs" class="btn btn--ghost btn--sm">{{ $copy['stack']['cta_tabs'] }}</a>
                    </div>
                </div>
            </div>

            <div class="service-stack-grid service-stack-grid--landscape">
                @foreach ($pillars as $pillar)
                    <a href="#services-tabs" class="service-stack-card service-stack-card--landscape" data-stack-jump="{{ $pillar['slug'] }}">
                        <div class="service-stack-lead">
                            <span class="pillar-num">{{ $pillar['number'] }}</span>
                            <h3>{{ $pillar['name'] }}</h3>
                            <p class="service-stack-summary">{{ $pillar['summary'] }}</p>
                        </div>

                        <ul class="service-stack-oneline" aria-label="{{ $pillar['name'] }} main services">
                            @foreach ($pillar['services'] as $serviceName)
                                <li>{{ $serviceName }}</li>
                            @endforeach
                        </ul>

                        <div class="service-stack-action">
                            <span class="btn btn--ghost btn--sm">Inspect pillar &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--alt section--tight" id="services-tabs" data-service-tabs>
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['catalogue']['kicker'] }}</p>
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['tabs']['lede'] }}</p>
            </div>

            <div class="service-tabs-bar" role="tablist" aria-label="{{ $copy['tabs']['heading'] }}">
                @foreach ($pillars as $index => $pillar)
                    <button type="button"
                            role="tab"
                            id="tab-{{ $pillar['slug'] }}"
                            aria-controls="{{ $pillar['slug'] }}"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                            tabindex="{{ $index === 0 ? '0' : '-1' }}"
                            data-tab-target="{{ $pillar['slug'] }}"
                            class="service-tab {{ $index === 0 ? 'is-active' : '' }}">
                        <span class="service-tab-num">{{ $pillar['number'] }}</span>
                        <span>{{ $pillar['name'] }}</span>
                    </button>
                @endforeach
                <button type="button"
                        role="tab"
                        id="tab-all"
                        aria-controls="all"
                        aria-selected="false"
                        tabindex="-1"
                        data-tab-target="all"
                        class="service-tab">
                    <span class="service-tab-num">14</span>
                    <span>{{ $copy['tabs']['all_label'] }}</span>
                </button>
            </div>

            @foreach ($pillars as $index => $pillar)
                @php
                    $pillarNotes = collect($servicesByPillar[$pillar['name']] ?? [])->pluck('note', 'name');
                @endphp
                <div role="tabpanel"
                     id="{{ $pillar['slug'] }}"
                     aria-labelledby="tab-{{ $pillar['slug'] }}"
                     class="service-tabpanel {{ $index === 0 ? 'is-active' : '' }}"
                     @if ($index !== 0) hidden @endif>
                    <article class="service-concise-shell">
                        <div class="service-concise-head">
                            <div>
                                <span class="pillar-deep-idx">{{ $copy['pillar_label'] }} {{ $pillar['number'] }} · {{ $pillar['name'] }}</span>
                                <h3>{{ $pillar['name'] }}</h3>
                                <p class="s37">{{ $pillar['summary'] }}</p>
                            </div>
                            <a href="#cost-calculation" class="btn btn--teal btn--sm">{{ $copy['pillar_link'] }}</a>
                        </div>

                        <div class="service-bullet-grid">
                            @foreach ($pillar['table'] as $row)
                                @php
                                    $serviceSlug = \Illuminate\Support\Str::slug($row['service']);
                                    $bulletNote = $pillarNotes->get($row['service']) ?? $row['practice'];
                                @endphp
                                <div class="service-bullet-card">
                                    <div class="service-bullet-meta">
                                        <span class="service-bullet-pillar">{{ $pillar['name'] }}</span>
                                        <h4>{{ $row['service'] }}</h4>
                                        <ul class="service-bullet-points">
                                            <li>{{ $bulletNote }}</li>
                                        </ul>
                                    </div>
                                    <button type="button"
                                            class="btn btn--ghost btn--sm service-detail-trigger"
                                            data-service-detail="detail-{{ $serviceSlug }}">
                                        Full details
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </article>
                </div>
            @endforeach

            <div role="tabpanel"
                 id="all"
                 aria-labelledby="tab-all"
                 class="service-tabpanel"
                 hidden>
                <div class="service-bullet-grid service-bullet-grid--all">
                    @foreach ($servicesByPillar as $family => $items)
                        @foreach ($items as $service)
                            @php
                                $serviceSlug = \Illuminate\Support\Str::slug($service['name']);
                            @endphp
                            <div class="service-bullet-card">
                                <div class="service-bullet-meta">
                                    <span class="service-bullet-pillar">{{ $family }}</span>
                                    <h4>{{ $service['name'] }}</h4>
                                    <ul class="service-bullet-points">
                                        <li>{{ $service['note'] }}</li>
                                    </ul>
                                </div>
                                <button type="button"
                                        class="btn btn--ghost btn--sm service-detail-trigger"
                                        data-service-detail="detail-{{ $serviceSlug }}">
                                    Full details
                                </button>
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>

            <div class="service-breakdown-wrap" id="detailed-breakdown">
                <div class="service-breakdown-head">
                    <span class="kicker">Detailed Breakdown</span>
                    <h3>Full operational scope by pillar</h3>
                    <p class="lede">Select any service above or open a row below to inspect exact execution and formal deliverables.</p>
                </div>

                @foreach ($pillars as $pillar)
                    <div class="service-breakdown-group">
                        <h4 class="service-breakdown-pillar-title">{{ $copy['pillar_label'] }} {{ $pillar['number'] }} · {{ $pillar['name'] }}</h4>
                        <div class="service-breakdown-list">
                            @foreach ($pillar['table'] as $row)
                                @php
                                    $serviceSlug = \Illuminate\Support\Str::slug($row['service']);
                                @endphp
                                <details class="service-detail-item" id="detail-{{ $serviceSlug }}" data-detail-pillar="{{ $pillar['slug'] }}">
                                    <summary class="service-detail-summary">
                                        <span class="service-detail-summary-main">
                                            <span class="service-bullet-pillar">{{ $pillar['name'] }}</span>
                                            <strong>{{ $row['service'] }}</strong>
                                        </span>
                                        <span class="service-detail-deliverable-tag">{{ $row['deliverable'] }}</span>
                                    </summary>
                                    <div class="service-detail-body">
                                        <dl class="service-detail-dl">
                                            <div>
                                                <dt>{{ $copy['tabs']['cols'][1] }}</dt>
                                                <dd>{{ $row['practice'] }}</dd>
                                            </div>
                                            <div>
                                                <dt>{{ $copy['tabs']['cols'][2] }}</dt>
                                                <dd>{{ $row['deliverable'] }}</dd>
                                            </div>
                                            <div>
                                                <dt>Operating cadence</dt>
                                                <dd>{{ $pillar['status'] }}</dd>
                                            </div>
                                        </dl>
                                        <div class="service-detail-actions">
                                            <a href="#cost-calculation" class="btn btn--teal btn--sm">{{ $copy['pillar_link'] }}</a>
                                            <a href="#services-tabs" class="btn btn--ghost btn--sm">Back to pillars</a>
                                        </div>
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="service-table-note">{{ $copy['catalogue']['note'] }}</p>
        </div>
    </section>

    <section class="section" id="cost-calculation">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['cost_calc']['kicker'] }}</p>
                <h2>{{ $copy['cost_calc']['heading'] }}</h2>
                <p class="lede">{{ $copy['cost_calc']['lede'] }}</p>
            </div>

            <div class="calc-grid">
                <form class="calc-inputs card" id="calc-inputs-form" aria-label="HR cost calculator">
                    <div class="calc-field">
                        <div class="calc-field-head">
                            <label for="calc-headcount">Active employees</label>
                            <strong id="calc-headcount-val">20 staff</strong>
                        </div>
                        <input id="calc-headcount" class="custom-slider-input" type="range" min="5" max="100" step="5" value="20">
                    </div>

                    <div class="calc-field">
                        <div class="calc-field-head">
                            <label for="calc-hires">Monthly hires needed</label>
                            <strong id="calc-hires-val">3 hires / mo</strong>
                        </div>
                        <input id="calc-hires" class="custom-slider-input" type="range" min="1" max="10" step="1" value="3">
                    </div>

                    <div class="calc-field">
                        <label class="calc-select-label" for="calc-setup">Current HR setup</label>
                        <select id="calc-setup" class="calc-select">
                            <option value="inhouse">Full-time internal HR coordinator + software tools</option>
                            <option value="founder">Management handling HR informally + ad-hoc hiring</option>
                            <option value="agency">External per-hire recruiting agencies + freelancers</option>
                        </select>
                    </div>
                </form>

                <div class="calc-output card">
                    <p class="kicker">Live PKR estimate</p>
                    <div class="calc-metrics">
                        <div class="calc-metric">
                            <span>Est. current monthly HR cost</span>
                            <strong id="calc-current-cost">PKR 153,000</strong>
                        </div>
                        <div class="calc-metric calc-metric--accent">
                            <span id="calc-plan-label">Recommended: Starter (3 hires incl.)</span>
                            <strong id="calc-emplowise-cost">PKR 40,000 / mo</strong>
                        </div>
                    </div>
                    <p class="calc-savings" id="calc-savings-note">
                        Estimated monthly saving: <strong>PKR 113,000 / mo</strong> while moving hiring, payroll, and policies under one accountable team.
                    </p>
                    <div class="hero-actions">
                        <a href="#case-studies" class="btn btn--teal btn--sm" id="calc-to-cases">
                            {{ $copy['cost_calc']['cta_cases'] }}
                            <x-icon name="arrow-right" :size="15" />
                        </a>
                        <a href="{{ route('why-emplowise') }}" class="btn btn--ghost btn--sm">{{ $copy['cost_calc']['cta_pricing'] }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--alt" id="case-studies">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['case_studies']['kicker'] }}</p>
                <h2>{{ $copy['case_studies']['heading'] }}</h2>
                <p class="lede">{{ $copy['case_studies']['lede'] }}</p>
            </div>

            <div class="grid-3 case-study-grid">
                @foreach ($copy['case_studies']['cards'] as $card)
                    <article class="card case-study-card">
                        <span class="case-tag">{{ $card['tag'] }}</span>
                        <p class="case-metric">{{ $card['metric'] }}</p>
                        <h3>{{ $card['title'] }}</h3>
                        <dl class="case-dl">
                            <div>
                                <dt>Gap</dt>
                                <dd>{{ $card['problem'] }}</dd>
                            </div>
                            <div>
                                <dt>Action</dt>
                                <dd>{{ $card['action'] }}</dd>
                            </div>
                            <div>
                                <dt>Outcome</dt>
                                <dd>{{ $card['result'] }}</dd>
                            </div>
                        </dl>
                    </article>
                @endforeach
            </div>

            <div class="case-cta-bar">
                <div>
                    <h3>{{ $copy['case_studies']['cta_heading'] }}</h3>
                    <p>{{ $copy['case_studies']['cta_sub'] }}</p>
                    <p class="case-audit-subtle">
                        <a href="{{ route('free-hr-audit') }}">{{ $copy['case_studies']['cta_audit_note'] }}</a>
                    </p>
                </div>
                <a href="{{ route('contact') }}" class="btn btn--teal" id="case-book-call">
                    {{ $copy['case_studies']['cta_book'] }}
                    <x-icon name="arrow-right" :size="16" />
                </a>
            </div>
        </div>
    </section>

    <section class="section" id="methodology">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['method']['kicker'] }}</p>
                <h2>{{ $copy['method']['heading'] }}</h2>
            </div>

            <div class="method-grid">
                @foreach ($methodology as $step)
                    <div class="method-step">
                        <span class="method-num">{{ $step['step'] }}</span>
                        <h3>{{ $step['name'] }}</h3>
                        <p>{{ $step['summary'] }}</p>
                        <span class="method-output">{{ $step['output'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section section--navy">
        <div class="shell split">
            <div>
                <p class="kicker">{{ $copy['outcomes']['kicker'] }}</p>
                <h2>{{ $copy['outcomes']['heading'] }}</h2>
                <p class="lede">{{ $copy['outcomes']['lede'] }}</p>
                <div class="hero-actions">
                    <a href="#cost-calculation" class="btn btn--teal">{{ $copy['outcomes']['cta'] }}</a>
                    <a href="{{ route('contact') }}" class="btn btn--outline-light">Book a call</a>
                </div>
            </div>
            <div>
                <ul class="index-list">
                    @foreach ($outcomes as $outcome)
                        <li><span class="s41">{{ $outcome }}</span></li>
                    @endforeach
                </ul>
                <p class="small s42">{{ $outcomesNote }}</p>
            </div>
        </div>
    </section>

@push('scripts')
    <script src="{{ asset_v('js/services.js') }}" defer></script>
@endpush
@endsection
