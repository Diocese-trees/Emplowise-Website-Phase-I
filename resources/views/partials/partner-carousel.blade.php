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
            <button type="button" class="btn btn--ghost btn--sm" data-partner-prev aria-label="Previous partner card">Prev</button>
            <span class="partner-carousel-count" data-partner-count aria-live="polite">01 / 0{{ count($cards) }}</span>
            <button type="button" class="btn btn--teal btn--sm" data-partner-next aria-label="Next partner card">
                Next
                <x-icon name="arrow-right" :size="15" />
            </button>
        </div>
    </div>

    <div class="partner-widescreen-stage" tabindex="0" aria-label="{{ $copy['stage_aria'] }}">
        @foreach ($cards as $idx => $card)
            @php
                $total = count($cards);
                $stateClass = 'is-queued';
                if ($idx === 0) {
                    $stateClass = 'is-active';
                } elseif ($idx === 1) {
                    $stateClass = 'is-next';
                } elseif ($idx === $total - 1 && $total > 2) {
                    $stateClass = 'is-prev';
                }
            @endphp
            <article class="partner-game-card {{ $stateClass }} {{ ! empty($card['is_open_slot']) ? 'partner-game-card--slot' : '' }}"
                     data-partner-card="{{ $idx }}">
                {{-- Left Widescreen Console Artwork / Crest Plate --}}
                <div class="partner-game-art">
                    <div class="partner-game-art-top">
                        <span class="partner-edition-tag">{{ $card['edition'] }}</span>
                        <span class="partner-status-pill">{{ $card['status'] }}</span>
                    </div>

                    <div class="partner-crest-stage">
                        <div class="partner-crest-shield" aria-hidden="true">
                            <span class="partner-crest-code">{{ $card['monogram'] }}</span>
                        </div>
                        <p class="partner-crest-caption">{{ $card['logo_slot'] }}</p>
                    </div>

                    <div class="partner-game-art-foot">
                        <span>EMPLOWISE ALLIANCE ROSTER</span>
                        <span>CARD #{{ $card['num'] }}</span>
                    </div>
                </div>

                {{-- Right Widescreen Company Details Dossier --}}
                <div class="partner-game-body">
                    <div class="partner-role-bar">
                        <span class="partner-role-badge">{{ $card['role'] }}</span>
                        <span class="partner-tier-label">{{ $card['tier'] }}</span>
                    </div>

                    <h3 class="partner-company-title">{{ $card['company'] }}</h3>
                    <p class="partner-company-summary">{{ $card['summary'] }}</p>

                    <dl class="partner-details-grid">
                        <div class="partner-detail-cell">
                            <dt>Partnership Role</dt>
                            <dd>{{ $card['role'] }}</dd>
                        </div>
                        <div class="partner-detail-cell">
                            <dt>Core Specialty</dt>
                            <dd>{{ $card['specialty'] }}</dd>
                        </div>
                        <div class="partner-detail-cell">
                            <dt>Collaboration Scope</dt>
                            <dd>{{ $card['scope'] }}</dd>
                        </div>
                        <div class="partner-detail-cell">
                            <dt>Company Profile &amp; Links</dt>
                            <dd>{{ $card['details_note'] }}</dd>
                        </div>
                    </dl>

                    <div class="partner-card-actions">
                        <a href="{{ route('contact') }}?topic=Partnership&amp;partner={{ rawurlencode($card['company']) }}" class="btn btn--teal btn--sm">
                            <span>{{ $card['cta_label'] }}</span>
                            <x-icon name="arrow-right" :size="15" />
                        </a>
                        <a href="{{ route($copy['cross_route']) }}" class="btn btn--ghost btn--sm">
                            {{ $copy['cross_label'] }}
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
