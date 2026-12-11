@php
    $num = (string) ($profile['num'] ?? '10');
    $jerseyName = strtoupper((string) ($profile['jersey_name'] ?? 'TEAM'));
    $isLead = ! empty($profile['lead']);
    $sizeClass = 'team-portrait--'.($size ?? 'card');
@endphp

<div class="team-avatar {{ $sizeClass }} team-jersey {{ $isLead ? 'team-jersey--captain' : '' }}" role="img" aria-label="{{ $profile['name'] }}">
    <svg class="jersey-svg" viewBox="-4 -4 128 140" fill="none" aria-hidden="true" focusable="false">
        {{-- Football jersey silhouette --}}
        <path d="M36 12 L48 16 C54 22 66 22 72 16 L84 12 L110 26 L100 54 L88 49 L88 120 L32 120 L32 49 L20 54 L10 26 Z"
              class="jersey-body" />
        {{-- Collar & sleeve trim --}}
        <path d="M48 16 C54 23 66 23 72 16" class="jersey-trim" stroke-width="4" stroke-linecap="round" />
        <path d="M12 31 L22 52 M108 31 L98 52" class="jersey-trim" stroke-width="3.5" stroke-linecap="round" />
        {{-- Player surname across shoulders --}}
        <text x="60" y="42" text-anchor="middle" class="jersey-name">{{ $jerseyName }}</text>
        {{-- Squad number --}}
        <text x="60" y="92" text-anchor="middle" class="jersey-num">{{ $num }}</text>
    </svg>
</div>
