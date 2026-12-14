@php($chat = config('emplowise.copy.chat'))
<div class="chat-root" id="chat-root" data-endpoint="{{ route('api.chat') }}">
    <section class="chat-panel chat-panel--roman" id="chat-panel" role="dialog" aria-modal="true" aria-label="{{ $chat['aria_label'] }}" hidden>
        <header class="chat-head chat-head--roman">
            <div class="chat-head-id">
                <div class="chat-avatar chat-avatar--roman" aria-hidden="true">
                    <svg viewBox="0 0 278 376" width="16" height="22" fill="none" aria-hidden="true">
                        <path d="M 154.0,0.0 L 204.5,32.5 L 52.0,120.5 L 52.0,290.5 L 0.0,275.5 L 0.0,90.0 Z" fill="currentColor"/>
                        <path d="M 0.0,275.5 L 52.0,290.5 L 52.0,313.0 Z" fill="#15986C"/>
                        <path d="M 82.0,148.5 L 243.0,60.0 L 277.0,82.5 L 277.0,102.0 L 140.5,177.0 L 140.5,221.0 L 277.0,147.5 L 277.0,200.5 L 140.5,275.0 L 140.5,320.0 L 277.0,245.5 L 277.0,294.5 L 139.0,375.5 L 82.0,336.0 Z" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <p class="chat-title">{{ $chat['title'] }}</p>
                    <p class="chat-sub" id="chat-mode-status">PILLAR ENGINE · 2 LINE CLARITY</p>
                </div>
            </div>
            <div class="chat-head-actions">
                <button type="button" class="chat-reset" id="chat-reset">{{ $chat['reset'] }}</button>
                <button type="button" class="chat-close" id="chat-close" aria-label="{{ $chat['close'] }}">&times;</button>
            </div>
        </header>

        <nav class="chat-tabs" role="tablist" aria-label="Emplobot views">
            <button type="button" class="chat-tab is-active" id="chat-tab-converse" role="tab" aria-selected="true" aria-controls="chat-view-converse">Counsel</button>
            <button type="button" class="chat-tab" id="chat-tab-settings" role="tab" aria-selected="false" aria-controls="chat-view-settings">Settings</button>
        </nav>

        <div class="chat-tab-panel" id="chat-view-converse" role="tabpanel" aria-labelledby="chat-tab-converse">
            <div class="chat-log" id="chat-log" role="log" aria-live="polite">
                <div class="msg">{{ $chat['intro'] }}</div>
            </div>

            <div class="chat-suggestions" id="chat-suggestions" aria-label="Suggested prompts"></div>

            <form class="chat-form" id="chat-form" autocomplete="off">
                <label class="sr-only" for="chat-input">{{ $chat['input_label'] }}</label>
                <input id="chat-input" name="message" type="text" maxlength="800" placeholder="Ask about Payroll, Recruitment, Policy, or Pricing" required>
                <button class="chat-send" type="submit" id="chat-send">{{ $chat['send'] }}</button>
            </form>
        </div>

        <div class="chat-tab-panel chat-settings-panel" id="chat-view-settings" role="tabpanel" aria-labelledby="chat-tab-settings" hidden>
            <div class="chat-setting-group">
                <span class="chat-setting-label">AI Intelligence Engine</span>
                <button type="button" class="chat-ai-pill chat-ai-pill--full" id="chat-ai-toggle" aria-pressed="false">
                    <span class="chat-ai-dot" aria-hidden="true"></span>
                    <span id="chat-ai-label">AI Off (Local Pillar Engine Active)</span>
                </button>
            </div>

            <div class="chat-setting-group">
                <label class="chat-setting-label" for="chat-pillar-focus">Primary HR Pillar Focus</label>
                <select id="chat-pillar-focus">
                    <option value="all" selected>All 4 Pillars (Payroll, Performance, Policy, Recruitment)</option>
                    <option value="payroll">Payroll &amp; Statutory Cutoffs</option>
                    <option value="performance">Performance Management &amp; KPIs</option>
                    <option value="policy">Policy &amp; Documentation</option>
                    <option value="recruitment">Recruitment &amp; Hiring Quotas</option>
                </select>
            </div>

            <div class="chat-setting-group">
                <label class="chat-setting-label" for="chat-max-lines">Answer Clarity Length</label>
                <select id="chat-max-lines">
                    <option value="2" selected>2 lines (concise executive)</option>
                    <option value="3">3 lines (balanced)</option>
                    <option value="4">4 lines (detailed)</option>
                </select>
            </div>

            <div class="chat-setting-group">
                <label class="chat-setting-label" for="chat-groq-key">Free Groq API Key (Browser Only)</label>
                <input id="chat-groq-key" type="password" autocomplete="off" placeholder="Paste free Groq key (gsk_...)">
                <div class="chat-setting-actions">
                    <button type="button" class="chat-key-save" id="chat-key-save">Save Key</button>
                    <button type="button" class="chat-key-clear" id="chat-key-clear">Clear Key</button>
                </div>
            </div>
        </div>

        <p class="chat-note">{{ $chat['note'] }}</p>
    </section>

    <button type="button" class="chat-launcher chat-launcher--roman" id="chat-launcher" aria-expanded="false" aria-controls="chat-panel" aria-label="{{ $chat['launcher'] }}" title="{{ $chat['launcher'] }}">
        <span class="chat-launcher-emblem" aria-hidden="true">
            <svg viewBox="0 0 278 376" width="16" height="22" fill="none" aria-hidden="true">
                <path d="M 154.0,0.0 L 204.5,32.5 L 52.0,120.5 L 52.0,290.5 L 0.0,275.5 L 0.0,90.0 Z" fill="currentColor"/>
                <path d="M 0.0,275.5 L 52.0,290.5 L 52.0,313.0 Z" fill="#15986C"/>
                <path d="M 82.0,148.5 L 243.0,60.0 L 277.0,82.5 L 277.0,102.0 L 140.5,177.0 L 140.5,221.0 L 277.0,147.5 L 277.0,200.5 L 140.5,275.0 L 140.5,320.0 L 277.0,245.5 L 277.0,294.5 L 139.0,375.5 L 82.0,336.0 Z" fill="currentColor"/>
            </svg>
        </span>
        <span class="chat-launcher-hook">Ask Emplobot</span>
    </button>
</div>
