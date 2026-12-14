@php
    $cards = $copy['cards'] ?? [];
@endphp

<div class="partner-carousel-root" data-partner-carousel>
    <div class="partner-carousel-topbar">
        <div class="partner-carousel-tabs" aria-label="Select partner card">
            @foreach ($cards as $idx => $card)
                <button type="button"
                        class="partner-tab {{ $idx === 0 ? 'is-active' : '' }}"
                        data-partner-tab="{{ $idx }}"
                        aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}">
                    <span class="partner-tab-num">{{ $card['num'] }}</span>
                    <span>{{ $card['company'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="partner-carousel-nav">
            <button type="button" class="btn btn--ghost btn--sm" data-partner-prev aria-label="Previous partner">&larr; Prev</button>
            <span class="partner-carousel-count" data-partner-count aria-live="polite">01 / 0{{ count($cards) }}</span>
            <button type="button" class="btn btn--teal btn--sm" data-partner-next aria-label="Next partner">
                <span>Next</span>
                <x-icon name="arrow-right" :size="15" />
            </button>
        </div>
    </div>

    <div class="partner-scroll-track" tabindex="0" role="region" aria-label="{{ $copy['stage_aria'] }}" data-partner-track>
        @foreach ($cards as $idx => $card)
            <article class="partner-card-clean {{ $idx === 0 ? 'is-active' : '' }} {{ ! empty($card['is_open_slot']) ? 'partner-card-clean--slot' : '' }}"
                     data-partner-card="{{ $idx }}">
                <header class="partner-card-head">
                    <div class="partner-crest-box" aria-label="{{ $card['crest_label'] }}">
                        <span class="partner-crest-mono">{{ $card['monogram'] }}</span>
                    </div>

                    <div class="partner-head-meta">
                        <span class="partner-role-pill">{{ $card['role'] }}</span>
                        <h3 class="partner-company-title">{{ $card['company'] }}</h3>
                        <p class="partner-company-summary">{{ $card['summary'] }}</p>
                    </div>
                </header>

                <div class="partner-pillars-grid" aria-label="{{ $card['company'] }} four pillars">
                    @foreach (($card['pillars'] ?? []) as $pillar)
                        <div class="partner-pillar-cell">
                            <span class="partner-pillar-label">{{ $pillar['num'] }} · {{ $pillar['label'] }}</span>
                            <p>{{ $pillar['detail'] }}</p>
                        </div>
                    @endforeach
                </div>

                <footer class="partner-card-foot">
                    <div class="partner-links-row" aria-label="{{ $card['company'] }} website and links">
                        @if (! empty($card['website']))
                            <a href="{{ $card['website'] }}" target="_blank" rel="noopener noreferrer" class="btn btn--ghost btn--sm">Company Website</a>
                        @else
                            <span class="partner-link-slot">[Company Website URL Slot]</span>
                        @endif

                        @if (! empty($card['links']))
                            @foreach ($card['links'] as $link)
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn--ghost btn--sm">{{ $link['label'] }}</a>
                            @endforeach
                        @else
                            <span class="partner-link-slot">[Company Links Slot]</span>
                        @endif
                    </div>

                    <div class="partner-card-actions">
                        <a href="{{ route('contact') }}?topic=Partnership&amp;partner={{ rawurlencode($card['company']) }}" class="btn btn--teal btn--sm">
                            <span>{{ $card['cta_label'] }}</span>
                            <x-icon name="arrow-right" :size="15" />
                        </a>
                        <a href="{{ route($copy['cross_route']) }}" class="btn btn--ghost btn--sm">
                            {{ $copy['cross_label'] }}
                        </a>
                    </div>
                </footer>
            </article>
        @endforeach
    </div>
</div>
