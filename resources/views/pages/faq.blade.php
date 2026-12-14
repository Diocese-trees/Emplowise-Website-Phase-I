@extends('layouts.app')

@section('title', $seo['title'])
@section('meta_description', $seo['description'])

@section('content')
    <section class="page-head page-head--compact">
        <div class="shell shell--narrow">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">{{ config('emplowise.copy.layout.breadcrumb_home') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ $copy['breadcrumb'] }}</span>
            </nav>
            @php
                $h1Text = $seo['h1'] ?? '';
                $h1Accent = $seo['h1_accent'] ?? null;
            @endphp
            <h1>@if ($h1Accent && str_contains($h1Text, $h1Accent)){!! str_replace(e($h1Accent), '<em>'.e($h1Accent).'</em>', e($h1Text)) !!}@else{{ $h1Text }}@endif</h1>
            <p class="lede">{{ $seo['intro'] }}</p>
            <div class="faq-head-meta">
                <span class="faq-count-pill">{{ $total }} questions across {{ count($groups) }} categories</span>
                <div class="faq-head-quick">
                    <button type="button" class="btn btn--teal btn--sm" data-open-chat>Ask Emplobot</button>
                    <a href="{{ route('contact') }}" class="btn btn--ghost btn--sm">Get in touch</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="shell shell--narrow">
            {{-- Pinned Search Bar (Only search input sticks cleanly; category buttons stay below) --}}
            <div class="faq-search-pinned" id="faq-search-pinned">
                <div class="search-box" id="faq-search-box">
                    <x-icon name="search" :size="16" />
                    <label class="sr-only" for="faq-search">{{ $copy['search_label'] }}</label>
                    <input id="faq-search" type="search" placeholder="{{ $copy['search_placeholder'] }}" autocomplete="off">
                    <button type="button" class="search-clear" id="faq-clear" aria-label="{{ $copy['clear_search'] }}" hidden>&times;</button>
                </div>
                <button type="button" class="btn btn--ghost btn--sm faq-expand-btn" id="faq-toggle-all" aria-pressed="false">
                    Expand all
                </button>
            </div>

            {{-- Category Sort & Filter Buttons (Scroll naturally above the FAQ items) --}}
            <div class="filter-row faq-sort-row" id="faq-filters" role="group" aria-label="Filter and sort FAQ by category">
                <button type="button" class="filter-btn is-active" data-faq-filter="all">
                    {{ $copy['filter_all'] }} ({{ $total }})
                </button>
                @foreach ($groups as $group)
                    <button type="button" class="filter-btn" data-faq-filter="{{ $group['category'] }}">
                        {{ $group['category'] }} ({{ count($group['items']) }})
                    </button>
                @endforeach
            </div>

            <div id="faq-list">
                @foreach ($groups as $groupIndex => $group)
                    <section class="faq-group" id="faq-cat-{{ $groupIndex }}" data-faq-group data-cat="{{ $group['category'] }}">
                        <div class="faq-group-head">
                            <h2>{{ $group['category'] }}</h2>
                            <span>{{ count($group['items']) }} {{ $copy['answers_suffix'] }}</span>
                        </div>

                        <div class="accordion">
                            @foreach ($group['items'] as $itemIndex => $item)
                                @php($panelId = 'faq-panel-'.$groupIndex.'-'.$itemIndex)
                                <div class="acc-item" data-cat="{{ $group['category'] }}">
                                    <button type="button"
                                            class="acc-trigger"
                                            id="{{ $panelId }}-trigger"
                                            aria-expanded="false"
                                            aria-controls="{{ $panelId }}">
                                        <span class="acc-q">{{ $item['q'] }}</span>
                                        <span class="acc-icon" aria-hidden="true"></span>
                                    </button>
                                    <div class="acc-panel" id="{{ $panelId }}"
                                         role="region"
                                         aria-labelledby="{{ $panelId }}-trigger"
                                         hidden>
                                        <p class="acc-a">{{ $item['a'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>

            <p class="faq-empty" id="faq-empty">{{ $copy['empty'] }}</p>

            <div class="faq-help-strip">
                <div class="faq-help-copy">
                    <h2>{{ $copy['assistant']['heading'] }}</h2>
                    <p>{{ $copy['assistant']['body'] }}</p>
                </div>
                <div class="faq-help-actions">
                    <button type="button" class="btn btn--teal btn--sm" data-open-chat>{{ $copy['assistant']['button'] }}</button>
                    <a href="{{ route('contact') }}" class="btn btn--ghost btn--sm">Get in touch</a>
                </div>
            </div>

            <p class="small muted s1">{{ $note }}</p>
        </div>
    </section>

    <button type="button" class="faq-jump-search" id="faq-jump-search" aria-label="Jump to FAQ search bar" hidden>
        <x-icon name="search" :size="15" />
        <span>Search FAQ</span>
    </button>

@push('scripts')
    <script src="{{ asset_v('js/faq.js') }}" defer></script>
@endpush
@endsection
