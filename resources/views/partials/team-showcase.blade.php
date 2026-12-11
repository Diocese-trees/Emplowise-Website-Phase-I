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
@endphp

<div class="team-player-stage team-player-stage--captain" id="team-live-stage" aria-live="polite">
    <div class="team-player-card">
        <div class="team-player-topbar">
            <span class="team-player-badge">{{ $team['live_badge'] ?? 'Live Player Card' }}</span>
            <span class="team-player-counter" id="live-card-status">PLAYER 1 OF {{ count($profiles) }}</span>
        </div>

        <div class="team-player-body">
            <div class="team-player-crest">
                <span class="team-player-num" id="live-card-num">#{{ $lead['num'] }}</span>
                <div class="team-player-jersey-host" id="live-card-jersey" aria-hidden="true"></div>
            </div>

            <div class="team-player-details">
                <p class="team-role" id="live-card-role">{{ $lead['role'] }}</p>
                <h3 class="team-player-name" id="live-card-name">{{ $lead['name'] }}</h3>
                <p class="team-player-focus">
                    <span>{{ $team['focus_label'] }}</span>
                    <strong id="live-card-focus">{{ $lead['focus'] }}</strong>
                </p>
                <p class="team-player-bio" id="live-card-bio">{{ $lead['bio'] }}</p>

                <div class="team-player-controls">
                    <button type="button" class="btn btn--ghost btn--sm" id="live-card-prev">Previous Player</button>
                    <button type="button" class="btn btn--teal btn--sm" id="live-card-next">
                        Next Player
                        <x-icon name="arrow-right" :size="15" />
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="team-stage">
    <div class="team-window">
        <div class="team-lead team-player-tile team-player-tile--slot-0 is-active-player"
             tabindex="0"
             role="button"
             aria-pressed="true"
             aria-controls="team-live-stage"
             data-player-select="{{ $lead['id'] }}"
             data-player-num="{{ $lead['num'] }}"
             data-player-role="{{ $lead['role'] }}"
             data-player-name="{{ $lead['name'] }}"
             data-player-focus="{{ $lead['focus'] }}"
             data-player-bio="{{ $lead['bio'] }}"
             data-player-lead="1">
            @include('partials.team-portrait', ['profile' => $lead, 'size' => 'lead'])
            <div class="team-lead-body">
                <p class="team-role">#{{ $lead['num'] }} · {{ $lead['role'] }}</p>
                <h3>{{ $lead['name'] }}</h3>
                <p class="team-focus">
                    <span>{{ $team['focus_label'] }}</span>
                    {{ $lead['focus'] }}
                </p>
                <p class="team-bio">{{ $lead['bio'] }}</p>
            </div>
        </div>

        <div class="team-branch">
            <span class="team-branch-label">{{ $team['chart_label'] }}</span>
        </div>

        <ul class="team-chart" aria-label="{{ $team['chart_aria'] }}">
            @foreach ($reports as $reportIndex => $profile)
                <li class="team-report">
                    <div class="team-report-card team-player-tile team-player-tile--slot-{{ $loop->iteration }}"
                         tabindex="0"
                         role="button"
                         aria-pressed="false"
                         aria-controls="team-live-stage"
                         data-player-select="{{ $profile['id'] }}"
                         data-player-num="{{ $profile['num'] }}"
                         data-player-role="{{ $profile['role'] }}"
                         data-player-name="{{ $profile['name'] }}"
                         data-player-focus="{{ $profile['focus'] }}"
                         data-player-bio="{{ $profile['bio'] }}"
                         data-player-lead="0">
                        <div class="team-report-head">
                            @include('partials.team-portrait', ['profile' => $profile, 'size' => 'sm'])
                            <div class="team-report-id">
                                <p class="team-role">#{{ $profile['num'] }} · {{ $profile['role'] }}</p>
                                <h3>{{ $profile['name'] }}</h3>
                            </div>
                        </div>
                        <p class="team-focus">
                            <span>{{ $team['focus_label'] }}</span>
                            {{ $profile['focus'] }}
                        </p>
                        <p class="team-bio">{{ $profile['bio'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<p class="team-note">{{ $team['panel_note'] }}</p>
