@php($chat = config('emplowise.copy.chat'))
<div class="chat-root" id="chat-root" data-endpoint="{{ route('api.chat') }}">
    <section class="chat-panel" id="chat-panel" role="dialog" aria-modal="true" aria-label="{{ $chat['aria_label'] }}" hidden>
        <header class="chat-head">
            <div class="chat-head-id">
                <div class="chat-avatar" aria-hidden="true">
                    <svg viewBox="0 0 278 376" width="16" height="22" fill="none" aria-hidden="true">
                        <path d="M 154.0,0.0 L 204.5,32.5 L 52.0,120.5 L 52.0,290.5 L 0.0,275.5 L 0.0,90.0 Z" fill="currentColor"/>
                        <path d="M 0.0,275.5 L 52.0,290.5 L 52.0,313.0 Z" fill="#15986C"/>
                        <path d="M 82.0,148.5 L 243.0,60.0 L 277.0,82.5 L 277.0,102.0 L 140.5,177.0 L 140.5,221.0 L 277.0,147.5 L 277.0,200.5 L 140.5,275.0 L 140.5,320.0 L 277.0,245.5 L 277.0,294.5 L 139.0,375.5 L 82.0,336.0 Z" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <p class="chat-title">{{ $chat['title'] }}</p>
                    <p class="chat-sub" id="chat-mode-status">Dataset SLM · 2-4 line guidance</p>
                </div>
            </div>
            <div class="chat-head-actions">
                <button type="button" class="chat-ai-pill" id="chat-ai-toggle" aria-pressed="false" title="Toggle Free AI mode">
                    <span class="chat-ai-dot" aria-hidden="true"></span>
                    <span id="chat-ai-label">AI Off</span>
                </button>
                <button type="button" class="chat-key-btn chat-settings-icon" id="chat-key-btn" aria-expanded="false" aria-controls="chat-key-drawer" title="Emplobot Settings" aria-label="Emplobot Settings">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                </button>
                <button type="button" class="chat-reset" id="chat-reset">{{ $chat['reset'] }}</button>
                <button type="button" class="chat-close" id="chat-close" aria-label="{{ $chat['close'] }}">&times;</button>
            </div>
        </header>

        <div class="chat-key-drawer" id="chat-key-drawer" hidden>
            <label class="sr-only" for="chat-max-lines">Reply length</label>
            <select id="chat-max-lines" aria-label="Reply length">
                <option value="2" selected>2 lines (concise)</option>
                <option value="3">3 lines</option>
                <option value="4">4 lines (max)</option>
            </select>
            <label class="sr-only" for="chat-groq-key">Free Groq API Key</label>
            <input id="chat-groq-key" type="password" autocomplete="off" placeholder="Optional free Groq key (gsk_...) in browser only">
            <button type="button" class="chat-key-save" id="chat-key-save">Save</button>
            <button type="button" class="chat-key-clear" id="chat-key-clear">Clear</button>
        </div>

        <div class="chat-log" id="chat-log" role="log" aria-live="polite">
            <div class="msg">{{ $chat['intro'] }}</div>
        </div>

        <div class="chat-suggestions" id="chat-suggestions" aria-label="Suggested prompts"></div>

        <form class="chat-form" id="chat-form" autocomplete="off">
            <label class="sr-only" for="chat-input">{{ $chat['input_label'] }}</label>
            <input id="chat-input" name="message" type="text" maxlength="800" placeholder="Ask about Payroll, Pricing, Recruitment..." required>
            <button class="chat-send" type="submit" id="chat-send">{{ $chat['send'] }}</button>
        </form>
        <p class="chat-note">{{ $chat['note'] }}</p>
    </section>

    <button type="button" class="chat-launcher chat-launcher--icon" id="chat-launcher" aria-expanded="false" aria-controls="chat-panel" aria-label="{{ $chat['launcher'] }}" title="{{ $chat['launcher'] }}">
        <svg viewBox="0 0 278 376" width="18" height="24" fill="none" aria-hidden="true">
            <path d="M 154.0,0.0 L 204.5,32.5 L 52.0,120.5 L 52.0,290.5 L 0.0,275.5 L 0.0,90.0 Z" fill="currentColor"/>
            <path d="M 0.0,275.5 L 52.0,290.5 L 52.0,313.0 Z" fill="#15986C"/>
            <path d="M 82.0,148.5 L 243.0,60.0 L 277.0,82.5 L 277.0,102.0 L 140.5,177.0 L 140.5,221.0 L 277.0,147.5 L 277.0,200.5 L 140.5,275.0 L 140.5,320.0 L 277.0,245.5 L 277.0,294.5 L 139.0,375.5 L 82.0,336.0 Z" fill="currentColor"/>
        </svg>
        <span class="sr-only">{{ $chat['launcher'] }}</span>
    </button>
</div>
