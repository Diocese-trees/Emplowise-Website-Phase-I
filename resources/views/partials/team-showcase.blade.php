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

    $fifaMeta = [
        'hadi' => [
            'pos' => 'CPT · #10',
            'tier' => 'FOUNDER',
            'line' => 'Executive Apex · Leads All 4 HR Pillars',
            'tags' => ['STR · Strategy', 'GTM · Growth', 'OPS · Delivery', 'QA · Governance'],
        ],
        'farooq' => [
            'pos' => 'MD · #07',
            'tier' => 'CO-FOUNDER',
            'line' => 'Direct Leadership Branch · Co-Leads with #10',
            'tags' => ['POL · Policy', 'LEG · Contracts', 'SOP · Systems', 'CMP · Compliance'],
        ],
        'umama' => [
            'pos' => 'MD · #08',
            'tier' => 'CO-FOUNDER',
            'line' => 'Direct Leadership Branch · Co-Leads with #10',
            'tags' => ['RES · Research', 'KPI · Reviews', 'ORG · Audits', 'WLB · Culture'],
        ],
        'ali' => [
            'pos' => 'ADV · #01',
            'tier' => 'COACH & ADVISOR',
            'line' => 'Advisory & Brand Wing · Aligned with #10',
            'tags' => ['BRD · Identity', 'PRD · Product', 'UX · Systems', 'GOV · Counsel'],
        ],
    ];
@endphp

{{-- 1. Connected Corporate Football Hierarchy Map --}}
<div class="team-hierarchy-pitch" id="team-live-stage">
    <div class="team-pitch-header">
        <span class="team-pitch-badge">Tactical Reporting Hierarchy</span>
        <span class="team-pitch-hint">Select any squad node to focus their Corporate FIFA Card below</span>
    </div>

    <div class="team-hierarchy-tree">
        {{-- Apex Captain Node (keeps exact single class="team-lead " invariant) --}}
        <div class="team-lead team-pitch-node team-pitch-node--lead is-active-player"
             tabindex="0"
             role="button"
             aria-pressed="true"
             data-player-select="{{ $lead['id'] }}"
             data-target-panel="fifa-panel-{{ $lead['id'] }}">
            <span class="team-pitch-num">#{{ $lead['num'] }}</span>
            <div class="team-lead-body">
                <span class="team-pitch-role">{{ $lead['role'] }}</span>
                <strong>{{ $lead['name'] }}</strong>
                <span class="team-pitch-focus">{{ $lead['focus'] }}</span>
            </div>
        </div>

        {{-- Architectural SVG/CSS Branch Lines --}}
        <div class="team-tree-connectors" aria-hidden="true">
            <span class="team-tree-stem"></span>
            <span class="team-tree-bar"></span>
            <div class="team-tree-drops">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        {{-- Direct Co-Founders & Coach Line (keeps exact class="team-chart" + aria-label invariant) --}}
        <ul class="team-chart" aria-label="{{ $team['chart_aria'] }}">
            @foreach ($reports as $profile)
                <li class="team-report">
                    <div class="team-pitch-node"
                         tabindex="0"
                         role="button"
                         aria-pressed="false"
                         data-player-select="{{ $profile['id'] }}"
                         data-target-panel="fifa-panel-{{ $profile['id'] }}">
                        <span class="team-pitch-num">#{{ $profile['num'] }}</span>
                        <div class="team-pitch-meta">
                            <span class="team-pitch-role">{{ $profile['role'] }}</span>
                            <strong>{{ $profile['name'] }}</strong>
                            <span class="team-pitch-focus">{{ $profile['focus'] }}</span>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

{{-- 2. Dedicated Panel + Corporate FIFA Card Per Team Member --}}
<div class="team-fifa-roster">
    @foreach ($profiles as $index => $profile)
        @php
            $meta = $fifaMeta[$profile['id']] ?? [
                'pos' => 'SQD · #'.$profile['num'],
                'tier' => strtoupper($profile['role']),
                'line' => 'Core Leadership Squad',
                'tags' => ['OPS · Delivery', 'GOV · Standards'],
            ];
            $isCaptain = ! empty($profile['lead']);
        @endphp
        <article class="team-fifa-panel {{ $isCaptain ? 'team-fifa-panel--captain is-focused-panel' : '' }}"
                 id="fifa-panel-{{ $profile['id'] }}"
                 data-fifa-panel="{{ $profile['id'] }}">
            {{-- Corporate FIFA Shield Card --}}
            <div class="fifa-card {{ $isCaptain ? 'fifa-card--captain' : '' }}">
                <div class="fifa-card-top">
                    <div class="fifa-card-rank">
                        <span class="fifa-card-num">{{ $profile['num'] }}</span>
                        <span class="fifa-card-pos">{{ explode(' ', $meta['pos'])[0] }}</span>
                    </div>
                    <span class="fifa-card-club">EMPLOWISE FC</span>
                </div>

                <div class="fifa-card-kit">
                    @include('partials.team-portrait', ['profile' => $profile, 'size' => 'fifa'])
                </div>

                <div class="fifa-card-plate">
                    <p class="fifa-card-surname">{{ $profile['jersey_name'] }}</p>
                    <p class="fifa-card-tier">{{ $meta['tier'] }}</p>
                </div>

                <ul class="fifa-card-attrs" aria-label="Core domain attributes">
                    @foreach ($meta['tags'] as $tag)
                        <li>{{ $tag }}</li>
                    @endforeach
                </ul>
            </div>

            {{-- Executive Mandate & Hierarchy Panel --}}
            <div class="fifa-dossier">
                <div class="fifa-dossier-head">
                    <span class="fifa-dossier-line">{{ $meta['line'] }}</span>
                    <span class="fifa-dossier-squad">SQUAD #{{ $profile['num'] }}</span>
                </div>
                <h3 class="fifa-dossier-name">{{ $profile['name'] }}</h3>
                <p class="fifa-dossier-role">{{ $profile['role'] }} · <strong>{{ $profile['focus'] }}</strong></p>
                <p class="fifa-dossier-bio">{{ $profile['bio'] }}</p>
            </div>
        </article>
    @endforeach
</div>

<p class="team-note">{{ $team['panel_note'] }}</p>
