<footer class="site-footer">
    <div class="shell">
        @if (request()->routeIs('emplostart'))
            @php($esFooter = config('emplowise.copy.emplostart.footer_only'))
            <div class="footer-top footer-top--compact">
                <div class="footer-brand">
                    <picture>
                        <img src="{{ asset_v('img/emplostart-reverse.svg') }}" alt="EmploStart emblem" width="160" height="24" loading="lazy" decoding="async">
                    </picture>
                    <p class="footer-note">{{ $esFooter['desc'] }}</p>
                    <p class="footer-data-promise footer-data-promise--clean">{{ $ui['data_promise'] ?? 'Emplowise does not collect data.' }}</p>
                </div>

                <nav class="footer-col footer-col--compact" aria-label="EmploStart navigation">
                    <div class="footer-links footer-links--inline">
                        <a href="{{ route('home') }}">Emplowise</a>
                        <a href="{{ config('emplowise.emplostart_url') }}" target="_blank" rel="noopener">Open App</a>
                        <a href="{{ route('faq') }}">FAQ</a>
                        <a href="{{ route('contact') }}">Contact</a>
                    </div>
                </nav>
            </div>
        @else
            <div class="footer-top footer-top--compact">
                <div class="footer-brand">
                    <picture>
                        <img src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="142" height="30" loading="lazy" decoding="async">
                    </picture>
                    <p class="footer-data-promise">{{ $ui['data_promise'] ?? 'Emplowise does not collect data.' }}</p>
                </div>

                <nav class="footer-col footer-col--compact" aria-label="{{ $ui['footer_company_title'] }}">
                    <div class="footer-links footer-links--inline">
                        @foreach (config('emplowise.footer_company') as $item)
                            <a href="{{ route($item['route']) }}{{ isset($item['hash']) ? '#'.$item['hash'] : '' }}"@if (! isset($item['hash']) && request()->routeIs($item['route'])) aria-current="page"@endif>{{ $item['label'] }}</a>
                        @endforeach
                        @foreach (config('emplowise.footer_resources') as $item)
                            <a href="{{ route($item['route']) }}{{ isset($item['hash']) ? '#'.$item['hash'] : '' }}"@if (! isset($item['hash']) && request()->routeIs($item['route'])) aria-current="page"@endif>{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </nav>

                <div class="footer-col footer-col--icons" aria-label="Direct contact and social links">
                    <div class="footer-icon-row">
                        <a class="footer-icon-btn" href="mailto:{{ config('emplowise.copy.contact.email') }}" aria-label="Email Emplowise" title="Email {{ config('emplowise.copy.contact.email') }}">
                            <x-icon name="mail" :size="19" />
                        </a>
                        <a class="footer-icon-btn" href="{{ route('contact') }}" aria-label="Dial the team" title="Dial the team">
                            <x-icon name="phone" :size="19" />
                        </a>
                        <a class="footer-icon-btn" href="#" data-social-slot="LinkedIn profile link slot ready for live account." aria-label="LinkedIn" title="LinkedIn">
                            <x-icon name="linkedin" :size="19" />
                        </a>
                        <a class="footer-icon-btn" href="#" data-social-slot="Instagram profile link slot ready for live account." aria-label="Instagram" title="Instagram">
                            <x-icon name="instagram" :size="19" />
                        </a>
                        <a class="footer-icon-btn" href="#" data-social-slot="X profile link slot ready for live account." aria-label="X" title="X">
                            <x-icon name="x" :size="19" />
                        </a>
                    </div>
                </div>
            </div>
        @endif

        <div class="footer-bottom">
            <p class="footer-fine">
                <span>&copy; {{ date('Y') }} {{ config('emplowise.brand.legal_name') }}. {{ $ui['footer_rights'] }}</span>
                <span class="footer-legal">{{ $ui['footer_tagline'] }}</span>
            </p>
            <nav class="footer-legal-links" aria-label="{{ $ui['footer_legal_label'] }}">
                <a href="{{ route('terms') }}">{{ $ui['footer_terms'] }}</a>
                <a href="{{ route('privacy') }}">{{ $ui['footer_privacy'] }}</a>
                <button type="button" data-consent-open>{{ $ui['consent_footer'] }}</button>
            </nav>
        </div>
    </div>
</footer>
