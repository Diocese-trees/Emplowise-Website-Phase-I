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

{{-- 1. Rotating 3D FIFA Cards (Front: Portrait Image Frame + Full Name + Number | Back: Jersey + Number) --}}
<div class="team-fifa-roster team-fifa-roster--clean">
    @foreach ($profiles as $profile)
        @php
            $isCaptain = ! empty($profile['lead']);
            $initials = $initialsFor($profile['name']);
        @endphp
        <article class="fifa-flip-wrap" id="fifa-panel-{{ $profile['id'] }}" data-fifa-panel="{{ $profile['id'] }}">
            <div class="fifa-flip-card {{ $isCaptain ? 'fifa-flip-card--captain' : '' }}"
                 tabindex="0"
                 role="button"
                 aria-pressed="false"
                 aria-label="{{ $profile['name'] }} card. Press to flip to football jersey."
                 data-fifa-flip="{{ $profile['id'] }}">
                {{-- FRONT FACE: Photo Container + Full Name + Squad Number --}}
                <div class="fifa-face fifa-face--front">
                    <div class="fifa-front-top">
                        <span class="fifa-front-num">{{ $profile['num'] }}</span>
                        <span class="fifa-front-role">{{ $profile['role'] }}</span>
                    </div>

                    <div class="fifa-photo-slot" aria-label="{{ $profile['name'] }} photo area">
                        <span class="fifa-photo-monogram">{{ $initials }}</span>
                        <span class="fifa-photo-hint">Portrait Image Slot</span>
                    </div>

                    <div class="fifa-front-foot">
                        <h3 class="fifa-front-name">{{ $profile['name'] }}</h3>
                        <p class="fifa-front-focus">{{ $profile['focus'] }}</p>
                        <span class="fifa-flip-cue">Flip for #{{ $profile['num'] }} Jersey &rarr;</span>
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
                        <p class="fifa-back-bio">{{ $profile['bio'] }}</p>
                        <span class="fifa-flip-cue">&larr; Flip to Front</span>
                    </div>
                </div>
            </div>
        </article>
    @endforeach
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

        <ul class="team-chart team-chart--minimal" aria-label="{{ $team['chart_aria'] }}">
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
