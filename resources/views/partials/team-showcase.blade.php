@php
    $profiles = $team['profiles'];
    $leadIndex = 0;
    foreach ($profiles as $index => $profile) {
        if (! empty($profile['lead'])) {
            $leadIndex = $index;
            break;
        }
    }
    $lead = $profiles[$leadIndex];
    $reports = $profiles;
    unset($reports[$leadIndex]);

    $initialsFor = static function (string $name): string {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $first = strtoupper(substr($parts[0] ?? '', 0, 1));
        $last = strtoupper(substr(end($parts) ?: '', 0, 1));
        return $first.$last;
    };
@endphp

{{-- 1. Top Slider Controls Above Active Rotating FIFA Card & Bottom Detail Space --}}
<div class="team-slider-shell" id="team-slider-shell">
    <div class="team-slider-bar" role="region" aria-label="Squad selector">
        <button type="button" class="team-slider-arrow" data-team-prev aria-label="Previous team member">&larr;</button>

        <div class="team-slider-pills">
            @foreach ($profiles as $idx => $profile)
                <button type="button"
                        class="team-slider-pill {{ $idx === 0 ? 'is-active-player' : '' }}"
                        data-player-select="{{ $profile['id'] }}"
                        aria-pressed="{{ $idx === 0 ? 'true' : 'false' }}">
                    <span class="team-slider-num">#{{ $profile['num'] }}</span>
                    <span>{{ $profile['name'] }}</span>
                </button>
            @endforeach
        </div>

        <button type="button" class="team-slider-arrow" data-team-next aria-label="Next team member">&rarr;</button>
    </div>

    <div class="team-slider-stage">
        @foreach ($profiles as $idx => $profile)
            @php
                $isCaptain = ! empty($profile['lead']);
                $initials = $initialsFor($profile['name']);
            @endphp
            <article class="fifa-flip-wrap team-slide {{ $idx === 0 ? 'is-active-slide is-focused-panel' : '' }}"
                     id="fifa-panel-{{ $profile['id'] }}"
                     data-fifa-panel="{{ $profile['id'] }}"
                     @if ($idx !== 0) hidden @endif>
                <div class="fifa-flip-card fifa-flip-card--showcase {{ $isCaptain ? 'fifa-flip-card--captain' : '' }}"
                     tabindex="0"
                     role="button"
                     aria-pressed="false"
                     aria-label="{{ $profile['name'] }} card. Press to flip to football jersey."
                     data-fifa-flip="{{ $profile['id'] }}">
                    {{-- FRONT FACE: Spacious Portrait Image Container + Full Name + Squad Number --}}
                    <div class="fifa-face fifa-face--front">
                        <div class="fifa-front-top">
                            <span class="fifa-front-num">{{ $profile['num'] }}</span>
                            <span class="fifa-front-role">{{ $profile['role'] }}</span>
                        </div>

                        <div class="fifa-photo-slot fifa-photo-slot--tall fifa-photo-slot--cinematic" aria-label="{{ $profile['name'] }} cinematic portrait area">
                            <span class="fifa-photo-monogram">{{ $initials }}</span>
                            <span class="fifa-photo-hint">Cinematic Portrait Frame (16:10)</span>
                        </div>

                        <div class="fifa-front-foot">
                            <h3 class="fifa-front-name">{{ $profile['name'] }}</h3>
                            <p class="fifa-front-focus">{{ $profile['focus'] }}</p>
                            <span class="fifa-flip-cue">Click to flip for #{{ $profile['num'] }} Jersey &rarr;</span>
                        </div>
                    </div>

                    {{-- BACK FACE: Football Jersey + Number + Role --}}
                    <div class="fifa-face fifa-face--back">
                        <div class="fifa-back-top">
                            <span class="fifa-back-num">#{{ $profile['num'] }}</span>
                            <span class="fifa-back-role">{{ $profile['role'] }}</span>
                        </div>

                        <div class="fifa-back-jersey">
                            @include('partials.team-portrait', ['profile' => $profile, 'size' => 'fifa'])
                        </div>

                        <div class="fifa-back-foot">
                            <h3 class="fifa-back-name">{{ $profile['name'] }}</h3>
                            <p class="fifa-back-role-line">{{ $profile['focus'] }}</p>
                            <span class="fifa-flip-cue">&larr; Flip to Portrait Front</span>
                        </div>
                    </div>
                </div>

                {{-- Bottom Detail Space: Bio & Official Links --}}
                <div class="team-bottom-detail" data-team-detail="{{ $profile['id'] }}">
                    <div class="team-detail-header">
                        <span class="team-detail-badge">Squad #{{ $profile['num'] }} · {{ $profile['role'] }}</span>
                        <h4>{{ $profile['name'] }}</h4>
                        <p class="team-detail-focus">{{ $profile['focus'] }}</p>
                    </div>

                    <p class="team-detail-bio">{{ $profile['bio'] }}</p>

                    <div class="team-detail-links" aria-label="{{ $profile['name'] }} links">
                        @if (! empty($profile['email']))
                            <a href="mailto:{{ $profile['email'] }}" class="btn btn--teal btn--sm">Email {{ $profile['name'] }}</a>
                        @else
                            <a href="{{ route('contact') }}" class="btn btn--teal btn--sm">Contact Desk</a>
                        @endif

                        @if (! empty($profile['linkedin']))
                            <a href="{{ $profile['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="btn btn--ghost btn--sm">LinkedIn</a>
                        @else
                            <span class="team-link-slot">[LinkedIn URL Slot]</span>
                        @endif

                        @if (! empty($profile['portfolio']))
                            <a href="{{ $profile['portfolio'] }}" target="_blank" rel="noopener noreferrer" class="btn btn--ghost btn--sm">Profile</a>
                        @else
                            <span class="team-link-slot">[Profile URL Slot]</span>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>

{{-- 2. Reduced-Geometry Reporting Hierarchy Map Placed Below the Cards --}}
<div class="team-hierarchy-clean" id="team-live-stage">
    <p class="team-hierarchy-caption">Leadership Structure (click any role to inspect card)</p>

    <div class="team-hierarchy-tree team-hierarchy-tree--minimal">
        <div class="team-lead team-node-clean team-node-clean--lead is-active-player"
             tabindex="0"
             role="button"
             aria-pressed="true"
             data-player-select="{{ $lead['id'] }}">
            <span class="team-node-num">{{ $lead['num'] }}</span>
            <div class="team-lead-body">
                <strong>{{ $lead['name'] }}</strong>
                <span>{{ $lead['role'] }} · {{ $lead['focus'] }}</span>
            </div>
        </div>

        <div class="team-tree-hairlines" aria-hidden="true">
            <span class="tree-v"></span>
            <span class="tree-h"></span>
        </div>

        <ul class="team-chart" aria-label="{{ $team['chart_aria'] }}">
            @foreach ($reports as $profile)
                <li class="team-report">
                    <div class="team-node-clean"
                         tabindex="0"
                         role="button"
                         aria-pressed="false"
                         data-player-select="{{ $profile['id'] }}">
                        <span class="team-node-num">{{ $profile['num'] }}</span>
                        <div class="team-node-meta">
                            <strong>{{ $profile['name'] }}</strong>
                            <span>{{ $profile['role'] }} · {{ $profile['focus'] }}</span>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<p class="team-note">{{ $team['panel_note'] }}</p>
