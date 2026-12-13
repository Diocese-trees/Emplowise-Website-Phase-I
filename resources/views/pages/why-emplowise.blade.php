@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    @php
        $pillarStacks = [
            'starter' => [
                ['pillar' => 'Payroll', 'items' => 'Monthly salary sheet inputs, attendance logs & payslip schedule'],
                ['pillar' => 'Performance Management', 'items' => 'Probation check-ins, monthly founder HR summary & role baseline'],
                ['pillar' => 'Policy & Documentation', 'items' => 'Offer letters, standard contracts, indexed staff files & core rules'],
                ['pillar' => 'Recruitment', 'items' => '3 active recruitments/mo · Role brief, CV screening & onboarding'],
            ],
            'business' => [
                ['pillar' => 'Payroll', 'items' => 'Full payroll cycle prep, overtime math, leave balances & deductions'],
                ['pillar' => 'Performance Management', 'items' => 'Quarterly KPI scorecards, structured appraisals, PIPs & monthly report'],
                ['pillar' => 'Policy & Documentation', 'items' => 'Custom employee handbook, NDAs, compliance records & exit SOPs'],
                ['pillar' => 'Recruitment', 'items' => '5-7 active recruitments/mo · Vetted shortlists, rubrics & Day-1 setup'],
            ],
            'custom' => [
                ['pillar' => 'Payroll', 'items' => 'Multi-department payroll, shift schedules & automated attendance sync'],
                ['pillar' => 'Performance Management', 'items' => 'Department KPI matrices, workload audits & leadership reviews'],
                ['pillar' => 'Policy & Documentation', 'items' => 'Full governance suite, local AI workflow support & 5-day trial charter'],
                ['pillar' => 'Recruitment', 'items' => '3 to 10+ monthly recruitments scaled directly to your slider budget'],
            ],
        ];
    @endphp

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

    <section class="section section--tight pricing-wide-section">
        <div class="shell shell--wide-pricing">
            <div class="pricing-head-inline">
                <h2>{{ $seo['h2'] }}</h2>
                <p>{{ $copy['pricing']['lede'] }}</p>
            </div>

            <div class="price-grid price-grid--wide">
                @foreach ($packages as $package)
                    @php
                        $isCustom = ! empty($package['is_custom_slider']);
                        $stackRows = $pillarStacks[$package['slug']] ?? $pillarStacks['starter'];
                    @endphp
                    <article class="price-card price-card--compact {{ $package['featured'] ? 'price-card--featured' : '' }} {{ $isCustom ? 'price-card--custom' : '' }}">
                        <div class="price-card-top">
                            <div>
                                @if (! empty($package['badge']))
                                    <span class="price-tag">{{ $package['badge'] }}</span>
                                @endif
                                <h3 class="price-name">{{ $package['name'] }}</h3>
                                @if ($isCustom)
                                    <span class="price-capacity" id="custom-capacity-display">{{ $package['capacity'] }}</span>
                                @else
                                    <span class="price-capacity">{{ $package['capacity'] }}</span>
                                @endif
                            </div>

                            <div class="price-figure-col">
                                @if ($isCustom)
                                    <p class="price-amount" id="custom-price-display">PKR 80,000</p>
                                @else
                                    <p class="price-amount">{{ $package['price_display'] }}</p>
                                @endif
                                <p class="price-period">{{ $package['period'] }}</p>
                            </div>
                        </div>

                        @if ($isCustom)
                            <div class="custom-slider-wrap custom-slider-wrap--compact">
                                <div class="custom-slider-row">
                                    <label class="custom-slider-label" for="custom-retainer-slider">
                                        Slide monthly budget (PKR 40k - 120k)
                                    </label>
                                    <span class="price-quota-live" id="custom-recruitments-display">{{ $package['recruitments'] }}</span>
                                </div>
                                <input id="custom-retainer-slider" class="custom-slider-input" type="range"
                                       min="40000" max="120000" step="5000" value="80000">
                                <div class="custom-slider-scale" aria-hidden="true">
                                    <span>40k</span>
                                    <span>80k</span>
                                    <span>120k</span>
                                </div>
                            </div>
                        @endif

                        <div class="price-pillar-matrix" aria-label="{{ $package['name'] }} 4-pillar coverage">
                            @foreach ($stackRows as $pRow)
                                <div class="price-pillar-cell">
                                    <strong class="price-pillar-name">{{ $pRow['pillar'] }}</strong>
                                    <span class="price-pillar-items">{{ $pRow['items'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="price-card-foot">
                            @if ($isCustom)
                                <a id="custom-audit-link"
                                   href="{{ route('contact') }}?budget=80000"
                                   data-base-href="{{ route('contact') }}"
                                   class="btn btn--teal btn--sm btn--full">
                                    {{ $copy['button_quote'] }}
                                </a>
                            @else
                                <a href="{{ route('contact') }}?plan={{ $package['slug'] }}"
                                   class="btn {{ $package['featured'] ? 'btn--light' : 'btn--teal' }} btn--sm btn--full">
                                    {{ $copy['button_audit'] }}
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="pricing-writing-bar">
                <div class="pricing-writing-copy">
                    <h3>Everything is in writing.</h3>
                    <p>
                        To check our writing, visit <a href="{{ route('docs') }}">Documentation</a> or <a href="{{ route('faq') }}">FAQ</a>.
                        For queries, get in touch on our <a href="{{ route('contact') }}">Contact page</a> or check out the <a href="{{ route('what-we-do') }}#cost-calculation">Cost Calculator</a>.
                    </p>
                    <p class="price-foot">{{ $copy['pricing']['foot'] }}</p>
                </div>
                <div class="pricing-writing-actions">
                    <a href="{{ route('docs') }}" class="btn btn--ghost btn--sm">Documentation</a>
                    <a href="{{ route('faq') }}" class="btn btn--ghost btn--sm">FAQ</a>
                    <a href="{{ route('what-we-do') }}#cost-calculation" class="btn btn--ghost btn--sm">Cost Calculator</a>
                    <a href="{{ route('contact') }}" class="btn btn--teal btn--sm">Contact Us</a>
                </div>
            </div>
        </div>
    </section>

@push('scripts')
    <script src="{{ asset_v('js/pricing.js') }}" defer></script>
@endpush
@endsection
