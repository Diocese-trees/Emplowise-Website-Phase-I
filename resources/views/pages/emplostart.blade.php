@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    @php
        $promptLibrary = [
            'EMPLOWISE' => [
                ['id' => 'P01', 'letter' => 'E', 'title' => 'Evidence & Career Inventory'],
                ['id' => 'P02', 'letter' => 'M', 'title' => 'Market Value Assessment'],
                ['id' => 'P03', 'letter' => 'P', 'title' => 'Positioning & JD Semantic Decoder'],
                ['id' => 'P04', 'letter' => 'L', 'title' => 'LinkedIn & Digital Profile Architect'],
                ['id' => 'P05', 'letter' => 'O', 'title' => 'Optimized Human & ATS Resume Strategist'],
                ['id' => 'P06', 'letter' => 'W', 'title' => 'Work Proof & Portfolio Case Studies'],
                ['id' => 'P07', 'letter' => 'I', 'title' => 'Instant Parser-Safe ATS Export'],
                ['id' => 'P08', 'letter' => 'S', 'title' => 'Strategic Outreach, Referrals & Cover Letters'],
                ['id' => 'P09', 'letter' => 'E', 'title' => 'Error & Rejection Diagnostics'],
            ],
            'START' => [
                ['id' => 'P10', 'letter' => 'S', 'title' => 'Structured Interview & Claim Defensibility'],
                ['id' => 'P11', 'letter' => 'T', 'title' => 'Take-Home, Case & 30-60-90 Day Pitch'],
                ['id' => 'P12', 'letter' => 'A', 'title' => 'Ask & Fair-Wage Offer Negotiation'],
                ['id' => 'P13', 'letter' => 'R', 'title' => 'Reskilling, Credentials & Scholarship ROI'],
                ['id' => 'P14', 'letter' => 'T', 'title' => 'Trajectory: Career Pivot, Reimagination & Venture'],
            ],
        ];
    @endphp

    {{-- 1. CENTERED TYPED CURIOSITY STAGE --}}
    <section class="hero hero--editorial hero--typed-stage hero--typed-emplostart">
        <div class="shell typed-stage-inner">
            <p class="typed-question-display"
               data-typed-questions="{{ json_encode($copy['curiosity_questions']) }}"
               data-typed-key="emplowise:emplostart:q"
               aria-live="polite">
                <span data-typed-text>{{ $copy['curiosity_questions'][0] }}</span><span class="typed-cursor" aria-hidden="true"></span>
            </p>
            <p class="typed-stage-brand">{{ $copy['brand_title'] }}</p>
            <p class="typed-stage-tagline">{{ $copy['tagline'] }}</p>
        </div>
    </section>

    {{-- 1B. EMPLOSTART INTRO + LAUNCHER BELOW THE FOLD --}}
    <section class="page-head launcher-head">
        <div class="shell">
            <h1>The job market is the problem, <em>you are not.</em></h1>
            <p class="lede">Build your profile, audit your CV, and plan your next career move right in your browser.</p>

            <div class="launcher-actions">
                <a href="{{ $emplostartUrl }}" class="btn btn--primary" target="_blank" rel="noopener">
                    {{ $copy['launch_cta'] }}
                    <x-icon name="arrow-right" :size="16" />
                </a>
            </div>
        </div>
    </section>

    {{-- 2. THREE APP SURFACES & THREE DISPLAY LOOKS --}}
    <section class="section section--tight" id="app-looks" aria-labelledby="app-looks-heading">
        <div class="shell">
            <div class="section-head">
                <p class="kicker">{{ $copy['looks_kicker'] }}</p>
                <h2 id="app-looks-heading">{{ $copy['looks_heading'] }}</h2>
            </div>

            <div class="looks-carousel">
                <button type="button" class="looks-nav looks-nav--prev" id="looks-prev" aria-label="Previous screenshot">‹</button>
                <div class="looks-grid" id="looks-track">
                    @foreach ($copy['looks'] as $look)
                        <figure class="card look-card {{ $look['class'] }}">
                            <div class="look-head">
                                <span class="look-surface">{{ $look['surface'] }}</span>
                                <span class="badge">{{ $look['theme'] }}</span>
                            </div>
                            <div class="look-frame">
                                <img src="{{ asset_v($look['png']) }}" width="{{ $look['width'] }}" height="{{ $look['height'] }}" alt="{{ $look['alt'] }}" loading="eager">
                            </div>
                        </figure>
                    @endforeach
                </div>
                <button type="button" class="looks-nav looks-nav--next" id="looks-next" aria-label="Next screenshot">›</button>
            </div>
        </div>
    </section>

    {{-- 3. FOUR METHODS, ONE PURPOSE (FLOWCHART) --}}
    <section class="section section--tight" id="four-way-matrix">
        <div class="shell">
            <p class="launcher-paths-label">{{ $copy['paths_label'] }}</p>
            @php $methodIcons = ['sparkles', 'chart-line', 'book', 'briefcase']; @endphp
            <ol class="launcher-paths method-flow" aria-label="Four methods, one purpose">
                @foreach ($copy['paths'] as $i => $path)
                    <li class="launcher-path method-flow-step">
                        <span class="method-flow-icon" aria-hidden="true">
                            <x-icon :name="$methodIcons[$i % 4]" :size="18" />
                        </span>
                        <b>{{ $path['title'] }}</b>
                        <p>{{ $path['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- 4. CONCISE WHAT IS EMPLOSTART EXPLAINER --}}
    <section class="section section--tight launcher-overview" id="what-is-emplostart" aria-labelledby="what-is-emplostart-heading">
        <div class="shell">
            <div class="launcher-explainer-compact">
                <p class="kicker">{{ $copy['explainer']['kicker'] }}</p>
                <h2 id="what-is-emplostart-heading">{{ $copy['explainer']['heading'] }}</h2>
                <p class="lede">{{ $copy['explainer']['body'] }}</p>
            </div>
        </div>
    </section>

    {{-- 5. WHAT'S NEXT? FOUR FEATURE CARDS WITH ICONS --}}
    <section class="section section--tight" id="modules">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">Core tools</p>
                    <h2>What's next?</h2>
                </div>
                <p class="lede">{{ $copy['modules_lede'] }}</p>
            </div>

            @php $modIcons = ['phone', 'arrow-right', 'chart-bars', 'shield-check']; @endphp
            <ol class="launcher-modules launcher-modules--four method-flow">
                @foreach ($modules as $idx => $module)
                    <li class="card launcher-module method-flow-step">
                        <span class="method-flow-icon" aria-hidden="true">
                            <x-icon :name="$modIcons[$idx % 4]" :size="18" />
                        </span>
                        <h3>{{ $module['title'] }}</h3>
                        <p>{{ $module['desc'] }}</p>
                        <a class="btn btn--ghost btn--sm launcher-module-link" href="{{ $emplostartUrl }}" target="_blank" rel="noopener">
                            Test Feature
                            <x-icon name="arrow-right" :size="14" />
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="section section--tight" id="prompt-letters" aria-labelledby="prompt-letters-heading">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $copy['library_kicker'] }}</p>
                    <h2 id="prompt-letters-heading">{{ $copy['library_heading'] }}</h2>
                </div>
                <p class="lede">{{ $copy['library_lede'] }}</p>
            </div>

            <div class="launcher-library">
                @foreach ($copy['library_tracks'] as $track)
                    <article class="launcher-track">
                        <p class="launcher-track-range">{{ $track['range'] }}</p>
                        <h3>{{ $track['name'] }}</h3>
                        <p class="launcher-track-promise">{{ $track['promise'] }}</p>

                        <ol class="launcher-prompt-list">
                            @foreach ($promptLibrary[$track['name']] as $prompt)
                                <li class="launcher-prompt">
                                    <span class="launcher-prompt-id">{{ $prompt['id'] }}</span>
                                    <span class="launcher-prompt-letter"><span class="sr-only">Letter</span>{{ $prompt['letter'] }}</span>
                                    <span class="launcher-prompt-title">{{ $prompt['title'] }}</span>
                                </li>
                            @endforeach
                        </ol>

                        <a class="launcher-track-link" href="{{ $emplostartUrl }}#library" target="_blank" rel="noopener">
                            {{ $copy['library_link'] }}
                            <x-icon name="arrow-right" :size="14" />
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 7. DEFAULT NO-AI + LOCAL VS ACCOUNT CHOICE --}}
    <section class="section section--ice" id="runs-where">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $copy['where_kicker'] }}</p>
                    <h2>{{ $copy['where_heading'] }}</h2>
                </div>
                <p class="lede">{{ $copy['where_lede'] }}</p>
            </div>

            <div class="split launcher-where">
                <article class="card launcher-where-card">
                    <h3>{{ $copy['where_local_heading'] }}</h3>
                    <ul class="launcher-list">
                        @foreach ($copy['where_local'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </article>

                <article class="card launcher-where-card">
                    <h3>{{ $copy['where_ai_heading'] }}</h3>
                    <ul class="launcher-list">
                        @foreach ($copy['where_ai'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>

            <p class="launcher-note small muted">{{ $copy['where_note'] }}</p>
        </div>
    </section>

    {{-- 8. START WITH QUESTIONNAIRE OR ASK FOR A DEMO --}}
    <section class="section section--tight" id="intake" aria-labelledby="intake-heading">
        <div class="shell">
            <div class="section-head section-head--split">
                <div>
                    <p class="kicker">{{ $copy['intake_kicker'] }}</p>
                    <h2 id="intake-heading">{{ $copy['intake_heading'] }}</h2>
                </div>
                <p class="lede">{{ $copy['intake_lede'] }}</p>
            </div>

            <div class="launcher-lanes launcher-lanes--two launcher-lanes--clean">
                @foreach ($copy['intake_lanes'] as $lane)
                    <article class="launcher-lane launcher-lane--clean">
                        <h3>{{ $lane['title'] }}</h3>
                        <p>{{ $lane['desc'] }}</p>
                        <p class="launcher-lane-detail">{{ $lane['detail'] }}</p>
                        <div class="launcher-lane-cta">
                            @if (($lane['type'] ?? '') === 'demo')
                                <a href="/contact/" class="btn btn--ghost">{{ $lane['cta'] }}</a>
                            @else
                                <a href="{{ $emplostartUrl }}" class="btn btn--primary" target="_blank" rel="noopener">{{ $lane['cta'] }}</a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 9. HOW WE WORK ON SDGs --}}
    <section class="pledge-band" id="pledge" aria-labelledby="pledge-heading">
        <div class="shell">
            <p class="kicker">{{ $pledge['kicker'] }}</p>
            <h2 id="pledge-heading">{{ $pledge['heading'] }}</h2>
            <p class="pledge-body">{{ $pledge['body'] }}</p>
            <ol class="pledge-points pledge-flow" aria-label="SDG alignment flow">
                @foreach ($pledge['points'] as $idx => $point)
                    <li class="pledge-flow-step">
                        <span class="pledge-flow-num">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <b>{{ $point['label'] }}</b>
                        <span>{{ $point['text'] }}</span>
                    </li>
                @endforeach
            </ol>
            <p class="pledge-note">{{ $pledge['disclaimer'] }}</p>
        </div>
    </section>

    {{-- CTA band removed per design polish; links live directly in the compact footer --}}
@endsection

@push('scripts')
    <script src="{{ asset_v('js/typed-question.js') }}" defer></script>
    <script defer>
        (function(){var t=document.getElementById('looks-track'),p=document.getElementById('looks-prev'),n=document.getElementById('looks-next');if(!t||!p||!n)return;p.addEventListener('click',function(){t.scrollBy({left:-520,behavior:'smooth'});});n.addEventListener('click',function(){t.scrollBy({left:520,behavior:'smooth'});});})();
    </script>
@endpush
