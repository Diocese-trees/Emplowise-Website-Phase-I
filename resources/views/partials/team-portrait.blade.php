@php
    $portrait = (string) ($profile['portrait'] ?? '');
    $isPlaceholder = str_contains($portrait, 'placeholder-');
    $words = preg_split('/\s+/', trim((string) $profile['name'])) ?: [];
    $initials = '';
    foreach (array_slice($words, 0, 2) as $word) {
        $initials .= mb_strtoupper(mb_substr($word, 0, 1));
    }
    $sizeClass = 'team-portrait--'.($size ?? 'card');
@endphp

@if ($isPlaceholder)
    {{-- Headshot pending: a neutral initials block instead of a stand-in portrait. --}}
    <div class="team-avatar {{ $sizeClass }}" role="img" aria-label="{{ $profile['name'] }}">
        <span aria-hidden="true">{{ $initials }}</span>
    </div>
@else
    <picture class="team-photo {{ $sizeClass }}">
        <source type="image/webp"
                srcset="{{ asset_v($profile['portrait_webp_small']) }} 420w, {{ asset_v($profile['portrait_webp']) }} 840w"
                sizes="(max-width: 900px) 140px, 180px">
        <img src="{{ asset_v($profile['portrait']) }}"
             alt="{{ $profile['alt'] }}"
             width="800"
             height="1000"
             loading="lazy"
             decoding="async">
    </picture>
@endif
