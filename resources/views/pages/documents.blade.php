@extends('layouts.docs')

@section('title', 'Documents & Policies — Emplowise')
@section('meta_description', 'Privacy Policy, Terms of Service, AI Policy, Data Safety, Local-First Policy, Data Deletion, Data Processing, and EmploStart documentation.')

@section('content')
@php
    $legalDocs = [
        [
            'id' => 'privacy',
            'title' => 'Privacy Policy',
            'updated' => '2026-12-29',
            'tldr' => [
                'EmploStart parses resumes, CVs, portfolios, and LinkedIn PDFs locally inside your browser by default.',
                'Emplowise does not sell personal data or run third-party advertising trackers.',
                'Optional AI is off by default; when enabled, PII redaction masks emails, phones, and IDs.',
                'Aligned with Article 14 of the Constitution of Pakistan, PECA 2016 principles, and GDPR-style transparency (PDPB remains a draft bill).',
            ],
            'body' => [
                'When you book an HR audit or contact Emplowise, we collect only what you submit (name, work email, company, team size, and message). On EmploStart, career files stay in your browser by default.',
                'Request access, correction, or deletion of any inquiry email at hello@emplowise.com. Local EmploStart data can be wiped immediately in Settings.',
            ],
        ],
        [
            'id' => 'terms',
            'title' => 'Terms of Service',
            'updated' => '2026-12-29',
            'tldr' => [
                'EmploStart is free and provided as-is for personal career readiness.',
                'Emplowise HR retainers and audits require a separate signed scope agreement.',
                'Do not upload infringing or unauthorized third-party confidential records.',
                'Governed by the laws of Pakistan (Karachi jurisdiction).',
            ],
            'body' => [
                'You may not probe, disrupt, scrape, or abuse any serverless endpoint or attempt unauthorized access (prohibited under PECA 2016).',
                'EmploStart provides deterministic readiness bands (Foundation, Developing, Competitive, Evidence-Backed) and never guarantees interviews, salaries, or offers.',
            ],
        ],
        [
            'id' => 'ai-policy',
            'title' => 'AI as a Feature Policy',
            'updated' => '2026-12-29',
            'tldr' => [
                'AI is strictly OFF by default across EmploStart and Emplowise.',
                'Every core tool works deterministically offline without any API key.',
                'Server-held AI keys are locked behind an explicit deployment switch.',
                'PII redaction masks emails, phones, and IDs before any cloud prompt.',
            ],
            'body' => [
                'When enabled, AI routing supports Google Gemini (gemini-3.5-flash-lite), Groq, OpenRouter, Hugging Face, or local Ollama (127.0.0.1:11434).',
                'System instructions forbid inventing salaries, metrics, or client claims.',
            ],
        ],
        [
            'id' => 'data-safety',
            'title' => 'Data Safety',
            'updated' => '2026-12-29',
            'tldr' => [
                'Zero personal career records are sold or shared with advertisers.',
                'Strict CSP blocks inline scripts and unsafe third-party injection.',
                'Optional offline backup envelopes support WebCrypto AES-GCM-256.',
                'File uploads enforce a strict 5 MB limit and formula-injection neutralization.',
            ],
            'body' => [
                'Both sites enforce HTTPS, strict CSP (frame-ancestors none, nosniff), and no-store cache headers on API endpoints.',
                'Report security issues to hello@emplowise.com. We aim to triage critical reports within 72 hours.',
            ],
        ],
        [
            'id' => 'local-first',
            'title' => 'Local-First Policy',
            'updated' => '2026-12-29',
            'tldr' => [
                'Your browser is the primary engine and storage vault for EmploStart.',
                'DOCX, PDF, CSV, and LinkedIn PDFs are parsed locally with zero automatic uploads.',
                'Self-host EmploStart on localhost at zero cost with no account required.',
                'Zero LinkedIn URL scraping or password collection.',
            ],
            'body' => [
                'Default ingestion inside js/profile-ingestor.js never calls /api/parse by default; optional server parsing requires explicit opt-in consent.',
                'The Service Worker precaches all core scripts, styles, engines, and JSON datasets for offline use.',
            ],
        ],
        [
            'id' => 'data-deletion',
            'title' => 'Data Deletion',
            'updated' => '2026-12-29',
            'tldr' => [
                'Wipe all local EmploStart records immediately via Settings -> Remove All My Data.',
                'Delete individual context notes or uploaded summaries on command.',
                'Email hello@emplowise.com to delete any HR audit or contact inquiry.',
            ],
            'body' => [
                'Triggering Remove All My Data clears vault entries, tool memory, avatar data URLs, social links, swipe answers, and preferences from localStorage and IndexedDB.',
                'For self-hosted Supabase sync, deleting your account cascades removal across candidate_vaults, candidate_documents, and pilot_runs under Row-Level Security (RLS).',
            ],
        ],
        [
            'id' => 'data-processing',
            'title' => 'Data Processing',
            'updated' => '2026-12-29',
            'tldr' => [
                'Emplowise acts as data controller only for inquiries and contracted HR work.',
                'EmploStart candidate files remain processed locally on your device by default.',
                'External hosting (Vercel, GitHub Pages) processes standard security/delivery logs.',
            ],
            'body' => [
                'Sub-processors are kept minimal: Vercel (hosting and optional serverless routes), GitHub (source hosting and static fallback), and Web3Forms (contact/audit form relay when configured).',
                'Hosting infrastructure and optional AI providers may operate outside Pakistan under HTTPS transport and provider security terms.',
            ],
        ],
    ];
@endphp

<div class="docs-grid">
    <aside class="docs-sidebar" aria-label="Documentation navigation">
        <div class="docs-nav-group">
            <p class="docs-nav-label">Legal &amp; Trust</p>
            @foreach ($legalDocs as $d)
                <a href="#{{ $d['id'] }}">{{ $d['title'] }}</a>
            @endforeach
        </div>
        <div class="docs-nav-group">
            <p class="docs-nav-label">Website Documentation</p>
            <a href="{{ route('why-emplowise') }}">Pricing &amp; Model</a>
            <a href="{{ route('what-we-do') }}">HR Services Spec</a>
            <a href="{{ route('what-we-are') }}">Company Profile</a>
        </div>
        <div class="docs-nav-group">
            <p class="docs-nav-label">EmploStart Docs</p>
            <a href="https://emplostart.vercel.app/what-is-emplostart.html" target="_blank" rel="noopener">What is EmploStart</a>
            <a href="https://emplostart.vercel.app/docs/EmploStart-User-Manual.pdf" target="_blank" rel="noopener">User Manual (PDF)</a>
            <a href="https://emplostart.vercel.app/" target="_blank" rel="noopener">Open EmploStart App</a>
        </div>
        <div class="docs-nav-group">
            <p class="docs-nav-label">Roadmap</p>
            <a href="{{ route('what-we-are-building') }}">What We Are Building</a>
            <a href="{{ route('faq') }}">FAQ</a>
        </div>
    </aside>

    <main class="docs-content" id="docs-main" tabindex="-1">
        <header class="docs-head">
            <p class="kicker">Documentation Hub</p>
            <h1>Policies &amp; Docs, in plain language.</h1>
            <p class="lede">Every policy includes a one-click TL;DR summary at the top. No chatbot overlays, no clutter.</p>
        </header>

        @foreach ($legalDocs as $d)
            <article class="docs-article" id="{{ $d['id'] }}">
                <div class="docs-article-head">
                    <div>
                        <h2>{{ $d['title'] }}</h2>
                        <p class="small muted">Last updated {{ $d['updated'] }}</p>
                    </div>
                    <button type="button" class="btn btn--ghost btn--sm docs-tldr-btn" data-tldr-toggle="tldr-{{ $d['id'] }}" aria-expanded="false" aria-controls="tldr-{{ $d['id'] }}">Show TL;DR</button>
                </div>

                <div class="docs-tldr-box" id="tldr-{{ $d['id'] }}" hidden>
                    <p class="docs-tldr-label">TL;DR — Too Long, Didn't Read</p>
                    <ul>
                        @foreach ($d['tldr'] as $bullet)
                            <li>{{ $bullet }}</li>
                        @endforeach
                    </ul>
                </div>

                @foreach ($d['body'] as $para)
                    <p>{{ $para }}</p>
                @endforeach
            </article>
        @endforeach
    </main>
</div>
@endsection
