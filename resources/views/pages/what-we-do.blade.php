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

    <section class="section section--tight" id="services-tabs" data-service-tabs>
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
                            <a href="{{ route('free-hr-audit') }}" class="btn btn--teal btn--sm s1">{{ $copy['pillar_link'] }}</a>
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

    <section class="section section--alt">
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
                    <a href="{{ route('free-hr-audit') }}" class="btn btn--teal">{{ $copy['outcomes']['cta'] }}</a>
                    <a href="{{ route('why-emplowise') }}" class="btn btn--outline-light">See pricing &amp; tiers</a>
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
