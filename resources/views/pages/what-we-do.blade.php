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

            <div class="service-stack-grid">
                @foreach ($copy['stack']['layers'] as $layer)
                    <a href="#services-tabs" class="service-stack-card" data-stack-jump="{{ ltrim($layer['target'], '#') }}">
                        <span class="pillar-num">{{ $layer['num'] }}</span>
                        <h3>{{ $layer['title'] }}</h3>
                        <p>{{ $layer['desc'] }}</p>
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
                <div role="tabpanel"
                     id="{{ $pillar['slug'] }}"
                     aria-labelledby="tab-{{ $pillar['slug'] }}"
                     class="service-tabpanel {{ $index === 0 ? 'is-active' : '' }}"
                     @if ($index !== 0) hidden @endif>
                    <article class="pillar-deep pillar-deep--tab">
                        <div>
                            <span class="pillar-deep-idx">{{ $copy['pillar_label'] }} {{ $pillar['number'] }}</span>
                            <h3>{{ $pillar['name'] }}</h3>
                            <p class="s37">{{ $pillar['summary'] }}</p>
                            <h4 class="s39">{{ $copy['checks'] }}</h4>
                            <div class="auto-list">
                                @foreach ($pillar['automation'] as $item)
                                    <div class="auto-item"><span>{{ $item }}</span></div>
                                @endforeach
                            </div>
                            <a href="#cost-calculation" class="btn btn--teal btn--sm s1">{{ $copy['pillar_link'] }}</a>
                        </div>

                        <div class="service-tab-table">
                            <div class="table-wrap" role="region" tabindex="0" aria-label="{{ $pillar['name'] }}">
                                <table class="data">
                                    <thead>
                                        <tr>
                                            <th scope="col">{{ $copy['tabs']['cols'][0] }}</th>
                                            <th scope="col">{{ $copy['tabs']['cols'][1] }}</th>
                                            <th scope="col">{{ $copy['tabs']['cols'][2] }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($pillar['table'] as $row)
                                            <tr>
                                                <td><strong>{{ $row['service'] }}</strong></td>
                                                <td>{{ $row['practice'] }}</td>
                                                <td>{{ $row['deliverable'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach

            <div role="tabpanel"
                 id="all"
                 aria-labelledby="tab-all"
                 class="service-tabpanel"
                 hidden>
                <div class="table-wrap" role="region" tabindex="0" aria-label="{{ $seo['h2'] }}">
                    <table class="data">
                        <thead>
                            <tr>
                                <th scope="col">{{ $copy['catalogue']['table'][0] }}</th>
                                <th scope="col">{{ $copy['catalogue']['table'][1] }}</th>
                                <th scope="col">{{ $copy['catalogue']['table'][2] }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($servicesByPillar as $family => $items)
                                @foreach ($items as $service)
                                    <tr>
                                        <td>{{ $family }}</td>
                                        <td><strong>{{ $service['name'] }}</strong></td>
                                        <td>{{ $service['note'] }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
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
                <form class="calc-inputs card" onsubmit="return false;" aria-label="HR cost calculator">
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
