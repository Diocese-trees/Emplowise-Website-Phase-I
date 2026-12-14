@php($chat = config('emplowise.copy.chat'))
<div class="chat-root" id="chat-root" data-endpoint="{{ route('api.chat') }}">
    <section class="chat-panel" id="chat-panel" role="dialog" aria-modal="true" aria-label="{{ $chat['aria_label'] }}" hidden>
        <header class="chat-head">
            <div class="chat-head-id">
                <div class="chat-avatar" aria-hidden="true">E</div>
                <div>
                    <p class="chat-title">{{ $chat['title'] }}</p>
                    <p class="chat-sub" id="chat-mode-status">Dataset SLM · 1-2 line answers</p>
                </div>
            </div>
            <div class="chat-head-actions">
                <button type="button" class="chat-ai-pill" id="chat-ai-toggle" aria-pressed="false" title="Toggle Groq AI mode">
                    <span class="chat-ai-dot" aria-hidden="true"></span>
                    <span id="chat-ai-label">AI Off</span>
                </button>
                <button type="button" class="chat-key-btn" id="chat-key-btn" aria-expanded="false" aria-controls="chat-key-drawer" title="Configure free Groq API key">Key</button>
                <button type="button" class="chat-reset" id="chat-reset">{{ $chat['reset'] }}</button>
                <button type="button" class="chat-close" id="chat-close" aria-label="{{ $chat['close'] }}">&times;</button>
            </div>
        </header>

        <div class="chat-key-drawer" id="chat-key-drawer" hidden>
            <label class="sr-only" for="chat-groq-key">Free Groq API Key</label>
            <input id="chat-groq-key" type="password" autocomplete="off" placeholder="Paste free Groq key (gsk_...) - stored in browser only">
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

    <button type="button" class="chat-launcher" id="chat-launcher" aria-expanded="false" aria-controls="chat-panel" aria-label="{{ $chat['launcher'] }}" title="{{ $chat['launcher'] }}">
        <span class="dot" aria-hidden="true"></span>
        <span>{{ $chat['launcher'] }}</span>
    </button>
</div>
