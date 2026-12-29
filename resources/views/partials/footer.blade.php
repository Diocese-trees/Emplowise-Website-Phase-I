<footer class="site-footer">
    <div class="shell">
        <div class="footer-top-bar">
            <div class="footer-brand">
                @if (request()->routeIs('emplostart'))
                    <img src="{{ asset_v('img/emplostart-reverse.svg') }}" alt="EmploStart" width="156" height="24" loading="lazy" decoding="async">
                @else
                    <img src="{{ asset_v('img/emplowise-reverse.svg') }}" alt="Emplowise" width="142" height="30" loading="lazy" decoding="async">
                @endif
                <p class="footer-data-promise footer-data-promise--clean">{{ $ui['data_promise'] ?? 'Emplowise does not collect data.' }}</p>
            </div>

            <div class="footer-icon-row" aria-label="Direct contact and social links">
                <a class="footer-icon-btn" href="mailto:{{ config('emplowise.copy.contact.email') }}" aria-label="Email Emplowise" title="Email {{ config('emplowise.copy.contact.email') }}">
                    <x-icon name="mail" :size="18" />
                </a>
                <a class="footer-icon-btn" href="{{ route('contact') }}" aria-label="Dial the team" title="Dial the team">
                    <x-icon name="phone" :size="18" />
                </a>
                <a class="footer-icon-btn" href="#" data-social-slot="LinkedIn profile link slot ready for live account." aria-label="LinkedIn" title="LinkedIn">
                    <x-icon name="linkedin" :size="18" />
                </a>
                <a class="footer-icon-btn" href="#" data-social-slot="Instagram profile link slot ready for live account." aria-label="Instagram" title="Instagram">
                    <x-icon name="instagram" :size="18" />
                </a>
                <a class="footer-icon-btn" href="#" data-social-slot="X profile link slot ready for live account." aria-label="X" title="X">
                    <x-icon name="x" :size="18" />
                </a>
            </div>
        </div>

        @if (request()->routeIs('emplostart'))
            <nav class="footer-link-grid" aria-label="EmploStart footer links">
                <div class="footer-link-col">
                    <a href="{{ config('emplowise.emplostart_url') }}" target="_blank" rel="noopener">Open EmploStart</a>
                    <a href="https://emplostart.vercel.app/docs/EmploStart-User-Manual.pdf" target="_blank" rel="noopener">User Manual (PDF)</a>
                    <a href="{{ route('emplostart') }}">What is EmploStart?</a>
                    <a href="{{ route('home') }}">Emplowise</a>
                </div>
                <div class="footer-link-col">
                    <a href="/documents/#privacy">Privacy Policy</a>
                    <a href="/documents/#terms">Terms of Service</a>
                    <a href="/documents/#ai-policy">AI Policy</a>
                    <a href="/documents/">Documents</a>
                </div>
            </nav>
        @else
            <nav class="footer-link-grid" aria-label="Emplowise footer links">
                <div class="footer-link-col">
                    <a href="{{ route('our-partners') }}">Our collaborators</a>
                    <a href="{{ route('partners-wanted') }}">Support us</a>
                    <a href="{{ route('emplostart') }}">What is EmploStart?</a>
                    <a href="{{ route('join-the-team') }}">Join the team at Emplowise</a>
                </div>
                <div class="footer-link-col">
                    <a href="{{ route('contact') }}">Dial the team</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="/documents/#ai-policy">AI Policy</a>
                    <a href="/documents/">Documents</a>
                </div>
            </nav>
        @endif

        <div class="footer-bottom">
            <p class="footer-fine">
                <span>{{ date('Y') }} Emplowise. All rights reserved.</span>
                <span class="footer-legal">Emplowise · Strategically Managing People &amp; Resources</span>
            </p>
            <nav class="footer-legal-links" aria-label="Legal">
                <a href="/documents/#terms">Terms of Service</a>
                <a href="/documents/#privacy">Privacy Policy</a>
                <button type="button" data-consent-open>Cookie Settings</button>
            </nav>
        </div>
    </div>
</footer>
