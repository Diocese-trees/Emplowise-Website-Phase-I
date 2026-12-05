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

<div class="team-bento">
    <article class="team-card team-card--lead">
        <div class="team-card-portrait">
            @include('partials.team-portrait', ['profile' => $lead, 'size' => 'lead'])
        </div>
        <div class="team-card-body">
            <p class="team-role">{{ $lead['role'] }}</p>
            <h3>{{ $lead['name'] }}</h3>
            <p class="team-owns">{{ $lead['owns'] }}</p>
            <span class="team-social" aria-hidden="true"><x-icon name="linkedin" :size="15" /></span>
            <details class="team-scope">
                <summary>
                    <span>Scope &amp; touchpoint</span>
                </summary>
                <div class="team-scope-body">
                    <ul>
                        @foreach ($lead['scope'] as $line)
                            <li>{{ $line }}</li>
                        @endforeach
                    </ul>
                    <p class="team-touchpoint"><span>Client touchpoint</span> {{ $lead['touchpoint'] }}</p>
                </div>
            </details>
        </div>
    </article>

    <div class="team-grid">
        @foreach ($reports as $profile)
            <article class="team-card">
                <div class="team-card-portrait">
                    @include('partials.team-portrait', ['profile' => $profile, 'size' => 'card'])
                </div>
                <div class="team-card-body">
                    <p class="team-role">{{ $profile['num'] }} · {{ $profile['role'] }}</p>
                    <h3>{{ $profile['name'] }}</h3>
                    <p class="team-owns">{{ $profile['owns'] }}</p>
                    <span class="team-social" aria-hidden="true"><x-icon name="linkedin" :size="15" /></span>
                    <details class="team-scope">
                        <summary>
                            <span>Scope &amp; touchpoint</span>
                        </summary>
                        <div class="team-scope-body">
                            <ul>
                                @foreach ($profile['scope'] as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                            <p class="team-touchpoint"><span>Client touchpoint</span> {{ $profile['touchpoint'] }}</p>
                        </div>
                    </details>
                </div>
            </article>
        @endforeach
    </div>
</div>

<div class="team-operate" aria-label="{{ $team['operate_label'] }}">
    @foreach ($team['operate'] as $index => $item)
        <div class="team-operate-item">
            <span class="team-operate-num">0{{ $index + 1 }}</span>
            <h3>{{ $item['title'] }}</h3>
            <p>{{ $item['text'] }}</p>
        </div>
    @endforeach
</div>

<p class="team-note">{{ $team['panel_note'] }}</p>
