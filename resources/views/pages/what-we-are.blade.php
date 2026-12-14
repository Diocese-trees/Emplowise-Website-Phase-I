@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>{{ $copy['breadcrumb'] }}</span>
            </nav>
            <p class="kicker">{{ rtrim($brand['essence'], '.') }}</p>
            @php
                $h1Text = $seo['h1'] ?? '';
                $h1Accent = $seo['h1_accent'] ?? null;
            @endphp
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
        </div>
    </section>

    {{-- Story Beat 1 & 2: Why Emplowise + How We Started (Editorial Split, Zero Box Clutter) --}}
    <section class="section section--tight" id="why-emplowise">
        <div class="shell split story-editorial-split">
            <div class="story-beat-block">
                <p class="kicker">{{ $copy['why_kicker'] }}</p>
                <h2>{{ $copy['etymology']['heading'] }}</h2>
                <p class="lede">{{ $mission['body'] }}</p>
                <dl class="story-etymology-list">
                    @foreach ($copy['etymology']['cards'] as $card)
                        <div class="story-etymology-row">
                            <dt>{{ $card['word'] }}</dt>
                            <dd>{{ $card['meaning'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="story-origin-clean" id="how-we-started">
                <p class="kicker">{{ $copy['started_kicker'] }}</p>
                <h3>{{ $copy['started_heading'] }}</h3>
                <p class="story-origin-body">{{ $mission['origin'] }}</p>
                <p class="small muted">
                    {{ str_replace([':category', ':market', ':expansion'], [$brand['category'], $brand['market'], $brand['expansion']], $copy['category_line']) }}
                </p>
            </div>
        </div>
    </section>

    {{-- Story Beat 3: Leadership Video Message Frame (Founder -> Co-Founders -> Advisor) --}}
    <section class="section section--alt section--tight" id="leadership-videos" data-story-videos>
        <div class="shell">
            <div class="story-video-head">
                <div>
                    <p class="kicker">Leadership Briefings</p>
                    <h2>Messages from the team building Emplowise.</h2>
                </div>
                <div class="story-video-controls">
                    <button type="button" class="btn btn--teal btn--sm" data-video-next>
                        Next message &rarr;
                    </button>
                </div>
            </div>

            <div class="story-video-pills" role="group" aria-label="Select leadership message">
                <button type="button" class="team-slider-pill is-active-player" data-video-select="0" aria-pressed="true">01 Founder's Message</button>
                <button type="button" class="team-slider-pill" data-video-select="1" aria-pressed="false">02 Co-Founders' Message</button>
                <button type="button" class="team-slider-pill" data-video-select="2" aria-pressed="false">03 Advisor's Message</button>
            </div>

            @php
                $videoMessages = [
                    [
                        'num' => '01',
                        'tag' => 'Founder\'s Message',
                        'speaker' => 'Abdul Hadi · Founder, Strategic Marketer & Project Lead',
                        'title' => 'Why startups need clear HR order before hiring fast.',
                        'note' => 'Video briefing slot ready for Founder recording.',
                    ],
                    [
                        'num' => '02',
                        'tag' => 'Co-Founders\' Message',
                        'speaker' => 'Muhammad Farooq & Umama Jamal · Co-Founders & Managing Directors',
                        'title' => 'Turning contracts, compliance, and research into calm daily operations.',
                        'note' => 'Video briefing slot ready for Co-Founders recording.',
                    ],
                    [
                        'num' => '03',
                        'tag' => 'Advisor\'s Message',
                        'speaker' => 'Muhammad Ali · Coach & Advisor, Brand & Product Design',
                        'title' => 'Designing coherent HR systems across Emplowise and EmploStart.',
                        'note' => 'Video briefing slot ready for Advisor recording.',
                    ],
                ];
            @endphp

            <div class="story-video-stage">
                @foreach ($videoMessages as $vIdx => $vid)
                    <article class="story-video-frame {{ $vIdx === 0 ? 'is-active' : '' }}" data-video-slide="{{ $vIdx }}" @if ($vIdx !== 0) hidden @endif>
                        <div class="story-video-viewport" aria-label="{{ $vid['tag'] }} video slot">
                            <span class="story-video-badge">{{ $vid['num'] }} · {{ $vid['tag'] }}</span>
                            <p class="story-video-title">{{ $vid['title'] }}</p>
                            <span class="story-video-slot-note">{{ $vid['note'] }}</span>
                        </div>
                        <div class="story-video-meta">
                            <strong>{{ $vid['speaker'] }}</strong>
                            <button type="button" class="btn btn--ghost btn--sm" data-video-next>Next message &rarr;</button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Story Beat 4: What We Do Different + Operating Principles --}}
    <section class="section section--tight" id="what-we-do-different">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['different_kicker'] }}</p>
                <h2>{{ $copy['different_heading'] }}</h2>
                <p class="lede">{{ $copy['values']['lede'] }}</p>
            </div>

            <div class="story-diff-rows">
                @foreach ($copy['different_points'] as $idx => $point)
                    <div class="story-diff-row">
                        <span class="value-index">0{{ $idx + 1 }}</span>
                        <strong>{{ $point['label'] }}</strong>
                        <p>{{ $point['detail'] }}</p>
                    </div>
                @endforeach
            </div>

            <div class="story-values-strip">
                @foreach ($values as $index => $value)
                    <div class="story-value-item">
                        <span class="value-index">0{{ $index + 1 }}</span>
                        <h3>{{ $value['title'] }}</h3>
                        <p>{{ $value['text'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Delivery + Dedicated Team Link --}}
    <section class="section section--ice" id="delivery">
        <div class="shell split">
            <div>
                <p class="kicker">{{ $copy['delivery']['kicker'] }}</p>
                <h2>{{ $seo['h2'] }}</h2>
                <p class="lede">{{ $copy['delivery']['lede'] }}</p>
                <div class="story-team-link">
                    <p class="kicker">{{ $copy['team_banner_kicker'] }}</p>
                    <h3>{{ $copy['team_banner_heading'] }}</h3>
                    <a href="{{ route('team') }}" class="btn btn--teal btn--sm">
                        {{ $copy['team_banner_cta'] }}
                        <x-icon name="arrow-right" :size="15" />
                    </a>
                </div>
            </div>
            <div>
                <ul class="index-list">
                    @foreach ($brand['delivery'] as $line)
                        <li><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
                <p class="small muted s8">{{ $copy['delivery']['note'] }}</p>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="shell cta-inner">
            <h2>{{ $copy['cta_band']['heading'] }}</h2>
            <div class="cta-actions">
                <a href="{{ route('contact') }}" class="btn btn--teal">{{ $copy['cta_band']['primary'] }}</a>
                <a href="{{ route('what-we-do') }}#cost-calculation" class="btn btn--outline-light">{{ $copy['cta_band']['secondary'] }}</a>
            </div>
        </div>
    </section>

@push('scripts')
    <script src="{{ asset_v('js/story.js') }}" defer></script>
@endpush
@endsection
