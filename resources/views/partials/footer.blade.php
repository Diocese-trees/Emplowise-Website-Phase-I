<footer class="site-footer">
    <div class="shell">
        @if (request()->routeIs('emplostart'))
            @php($esFooter = config('emplowise.copy.emplostart.footer_only'))
            <div class="footer-top">
                <div class="footer-brand">
                    <picture>
                        <img src="{{ asset_v('img/emplostart-reverse.svg') }}" alt="EmploStart emblem" width="168" height="25" loading="lazy" decoding="async">
                    </picture>
                    <p class="footer-note">{{ $esFooter['desc'] }}</p>
                    <p class="footer-data-promise">{{ $ui['data_promise'] ?? 'Emplowise does not collect data.' }}</p>
                </div>

                <nav class="footer-col" aria-label="{{ $esFooter['home_title'] }}">
                    <p class="footer-title">{{ $esFooter['home_title'] }}</p>
                    <div class="footer-links">
                        <a href="{{ route('home') }}">{{ $esFooter['home_link'] }}</a>
                        <a href="{{ route('why-emplowise') }}">Emplowise Pricing &amp; Team</a>
                        <a href="{{ route('contact') }}">Contact Emplowise</a>
                    </div>
                </nav>

                <nav class="footer-col" aria-label="{{ $esFooter['nav_title'] }}">
                    <p class="footer-title">{{ $esFooter['nav_title'] }}</p>
                    <div class="footer-links">
                        <a href="{{ config('emplowise.emplostart_url') }}" target="_blank" rel="noopener">{{ $esFooter['resources_link'] }}</a>
                        <a href="{{ route('faq') }}">{{ $esFooter['faq_link'] }}</a>
                        <a href="mailto:{{ config('emplowise.copy.contact.email') }}?subject={{ rawurlencode('EmploStart Demo Request') }}">{{ $esFooter['demo_link'] }}</a>
                    </div>
                </nav>

                <div class="footer-col footer-col--meta">
                    <p class="footer-title">Direct Contact</p>
                    <a class="footer-meta footer-mail" href="mailto:{{ config('emplowise.copy.contact.email') }}">{{ config('emplowise.copy.contact.email') }}</a>
                </div>
            </div>
        @else
            <div class="footer-top">
                <div class="footer-brand">
                    <picture>
                        <img src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="150" height="32" loading="lazy" decoding="async">
                    </picture>
                    <p class="footer-note">{{ $ui['footer_note'] }}</p>
                    <p class="footer-data-promise">{{ $ui['data_promise'] ?? 'Emplowise does not collect data.' }}</p>
                </div>

                <nav class="footer-col" aria-label="{{ $ui['footer_company_title'] }}">
                    <p class="footer-title">{{ $ui['footer_company_title'] }}</p>
                    <div class="footer-links">
                        @foreach (config('emplowise.footer_company') as $item)
                            <a href="{{ route($item['route']) }}{{ isset($item['hash']) ? '#'.$item['hash'] : '' }}"@if (! isset($item['hash']) && request()->routeIs($item['route'])) aria-current="page"@endif>{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </nav>

                <nav class="footer-col" aria-label="{{ $ui['footer_resources_title'] }}">
                    <p class="footer-title">{{ $ui['footer_resources_title'] }}</p>
                    <div class="footer-links">
                        @foreach (config('emplowise.footer_resources') as $item)
                            <a href="{{ route($item['route']) }}"@if (request()->routeIs($item['route'])) aria-current="page"@endif>{{ $item['label'] }}</a>
                        @endforeach
                    </div>
                </nav>

                <div class="footer-col footer-col--meta">
                    <p class="footer-title">{{ $ui['footer_start_title'] }}</p>
                    <a class="footer-meta footer-mail" href="mailto:{{ config('emplowise.copy.contact.email') }}">{{ config('emplowise.copy.contact.email') }}</a>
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
