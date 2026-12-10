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

<div class="team-stage">
    <div class="team-window">
        <div class="team-lead">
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
            @foreach ($reports as $profile)
                <li class="team-report">
                    <div class="team-report-card">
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
