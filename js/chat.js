/* Emplowise assistant: grounded chat widget with graceful local fallback. */
(function () {
    'use strict';

    const root = document.getElementById('chat-root');
    const panel = document.getElementById('chat-panel');
    const launcher = document.getElementById('chat-launcher');
    const closeBtn = document.getElementById('chat-close');
    const log = document.getElementById('chat-log');
    const form = document.getElementById('chat-form');
    const input = document.getElementById('chat-input');
    const sendBtn = document.getElementById('chat-send');
    const sendLabel = sendBtn && sendBtn.textContent.trim() ? sendBtn.textContent.trim() : 'Send';
    const quick = document.getElementById('chat-quick');
    const suggestionsEl = document.getElementById('chat-suggestions');
    const resetBtn = document.getElementById('chat-reset');

    if (!root || !panel || !launcher || !log || !form || !input) return;

    const endpoint = root.getAttribute('data-endpoint');
    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : '';

    // Local knowledge base mirrors the server-side rules. It keeps the widget
    // fully usable on static hosts, in the offline demo, or if the API is down.
    const KB = {
        pricing: 'Starter is PKR 40,000 a month (non-negotiable, up to 20 staff, 3 recruitments included).\nBusiness is PKR 75,000 a month (non-negotiable, up to 50 staff, 5-7 recruitments included).\nCustom runs from PKR 40,000 to PKR 120,000 via the slider on /why-emplowise.\nExact scope is confirmed in writing after the free HR audit.',
        audit: 'The Free HR Audit is the front door.\nFill the form at /free-hr-audit and pick a morning, afternoon, or evening slot.\nWe map payroll, performance, and policy gaps before quoting anything.\nNo cost, no obligation.',
        emplostart: 'EmploStart is a free method for structural unemployment, not a tool.\nIt starts with an ATS resume checker and runs six modules toward one of four routes: a job, a client, a new skill, or your own venture.\nAll free in the browser from /emplostart, no account needed.',
        tools: 'The ATS tool scores your resume against a job description out of 100.\nThe profile builder rewrites weak headlines and bullets, and offers 14 ready prompts.\nEverything runs locally in your browser, and AI is off until you opt in.\nAll free from /emplostart.',
        payroll: 'Payroll, leave and attendance, onboarding, and employee records are confirmed services.\nTax, statutory contributions, and disbursement scope are confirmed in writing after the free HR audit.\nSo we confirm those before work starts.',
        performance: 'Performance support, conflict guidance, organisational assessments, and monthly HR reporting are confirmed.\nAssessment cadence is confirmed in writing after the free HR audit.\nThe review cycle stays yours, we run the structure.',
        policy: 'Policies and SOPs, plus legal and compliance support, are confirmed services.\nWe coordinate compliance, we do not promise legal outcomes.\nJurisdiction coverage is confirmed in writing after the free HR audit.',
        services: 'Three pillars hold fourteen confirmed services: Payroll, Performance Management, and Policy Making.\nScope runs from recruitment and onboarding to payroll, compliance, performance, records, reporting, and a dedicated HR rep.\nAll of it is delivered remote.',
        pending: 'Some details are confirmed in writing after the free HR audit: inclusions, recruitment fees, payroll tax scope, legal coverage, rep allocation, cadence, contract terms, and direct contact.\nWe list them as open rather than guessing.\nThe audit pins each one down.',
        contact: 'The Free HR Audit form is the only verified contact channel right now.\nDirect phone and inbox are confirmed in writing after the free HR audit.\nUse /free-hr-audit and we reply from there.',
        careers: 'Open roles are not published yet, so nothing is listed on this site.\nIf you want help getting hired, the EmploStart tools are free at /emplostart.',
        why: 'We sit between informal help and a full enterprise HR department.\nConfirmed structure, published prices, and a named HR representative.\nEvery process you get is documented, not improvised.\nWe do not promise legal outcomes or invented savings.',
        who: 'Emplowise HR Services does remote HR outsourcing for startups and SMEs in Pakistan.\nConsultants backed by specialist support, plus a dedicated HR representative.\nDirect access to your CEO or founder is part of the model.',
        where: 'We are based in Pakistan and deliver fully remote.\nThere is no walk-in office in this build.\nInternational expansion is planned long term, not live yet.',
        when: 'The method runs Assess, Identify, Improve, Review.\nReview means monthly reporting with a quarterly assessment.\nStart dates and contract length are confirmed in writing after the free HR audit.',
        greeting: 'hey. I am the Emplowise assistant.\nAsk about packages, confirmed services, the free audit, or EmploStart.\nI keep it short and never invent numbers.',
        thanks: 'Anytime.\nIf you want a real scope, the audit at /free-hr-audit is the next step.',
        general: 'Emplowise runs remote HR for growing teams in Pakistan.\nAsk about pricing, services, the free audit, or EmploStart.\nIf it is not in our verified data, I point you to the free audit.'
    };

    // Scoring mirrors EmplowiseAssistant::detectIntent: all rules are scored,
    // single words match on a word boundary, multi-word phrases score double,
    // a close tie falls back to the general intent, and the previous turn
    // breaks a tie. Keep this list in step with the PHP service.
    const RULES = {
        thanks: ['thanks', 'thank you', 'shukriya', 'bye', 'goodbye'],
        pricing: ['price', 'pricing', 'cost', 'pkr', 'package', 'packages', 'starter', 'business', 'enterprise', 'how much', 'budget', 'charge', 'quote', 'fee', 'per month'],
        pending: ['pending', 'tbd', 'not disclosed', 'not published', 'unclear', 'not confirmed'],
        audit: ['audit', 'free hr', 'free audit', 'book', 'meeting', 'talk to', 'sign up', 'onboard me', 'consultation', 'get started'],
        emplostart: ['emplostart', 'emplo start', 'career pivot', 'career change', 'career reimagination', 'market assessment', 'ats resume checker', 'student', 'internship', 'graduate', 'fresh grad', 'prompt library', '14 letters', 'linkedin'],
        tools: ['resume', 'cv', 'ats', 'interview', 'cover letter'],
        payroll: ['payroll', 'salary', 'tax', 'attendance', 'leave', 'onboarding', 'records', 'document'],
        performance: ['performance', 'review', 'appraisal', 'conflict', 'manager', 'kpi', 'okr'],
        policy: ['policy', 'policies', 'sop', 'compliance', 'legal', 'contract', 'labour', 'labor'],
        services: ['service', 'services', 'what do you do', 'what you do', 'recruit', 'hr support', 'offer'],
        contact: ['contact', 'email', 'phone', 'whatsapp', 'reach you', 'number', 'inbox', 'address', 'office'],
        careers: ['job', 'career', 'hiring me', 'apply', 'vacancy', 'open role'],
        why: ['why', 'different', 'better than', 'vs', 'instead of', 'in-house', 'in house'],
        who: ['who are you', 'who is', 'about you', 'about emplowise', 'what is emplowise', 'your team', 'founder', 'ceo', 'company'],
        where: ['where', 'location', 'based', 'city', 'onsite', 'on-site', 'pakistan', 'remote', 'international'],
        when: ['when', 'timeline', 'how soon', 'start date', 'how long', 'duration', 'notice period']
    };

    const GREETINGS = ['hi', 'hello', 'hey', 'salam', 'assalam', 'yo', 'sup'];

    function matchersFor(phrases) {
        return phrases.map(function (phrase) {
            const escaped = phrase.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
            return {
                phrase: phrase,
                pattern: phrase.indexOf(' ') === -1
                    ? new RegExp('\\b' + escaped + '\\b')
                    : new RegExp(escaped)
            };
        });
    }

    const COMPILED = {};
    Object.keys(RULES).forEach(function (intent) {
        COMPILED[intent] = matchersFor(RULES[intent]);
    });
    const COMPILED_GREETINGS = matchersFor(GREETINGS);

    const ROMAN_MAP = {
        tankhwa: 'salary payroll',
        tankhwah: 'salary payroll',
        muash: 'salary payroll',
        chutti: 'leave',
        hazri: 'attendance',
        mulazim: 'employee',
        qeemat: 'pricing cost',
        kharcha: 'cost',
        mahana: 'per month',
        qanoon: 'legal compliance',
        mashwara: 'consultation audit',
        muft: 'free',
        kaam: 'services',
        'kaun hai': 'who are you',
        'kon hai': 'who are you',
        kahan: 'where location',
        rabta: 'contact',
        naukri: 'job career',
        assalam: 'salam'
    };

    const KB_UR = {
        pricing: 'Starter package PKR 40,000 mahana hai (20 employees tak).\nBusiness PKR 75,000 mahana hai (50 tak) aur Enterprise custom hai.\nMukammal tafseel Free HR Audit ke baad likh kar confirm ki jati hai.',
        audit: 'Free HR Audit shuru karne ka sab se behtar rasta hai.\n/free-hr-audit par form fill karein aur apna waqt muntakhib karein.\nHum payroll, performance aur policy gaps check kar ke plan dete hain.',
        payroll: 'Payroll, chutti aur hazri, onboarding aur employee records humari confirmed services hain.\nTax aur disbursement scope Free HR Audit ke baad likh kar confirm hota hai.',
        policy: 'HR policies, SOPs aur compliance coordination humari team sambhalti hai.\nLegal coverage aur terms Free HR Audit ke baad likh kar confirm kiye jate hain.',
        who: 'Emplowise Pakistan ke startups aur SMEs ke liye remote HR team hai.\nFounder Abdul Hadi, Co-Founders Muhammad Farooq aur Umama Jamal, aur Coach Muhammad Ali team lead karte hain.',
        greeting: 'Salam! Main Emplowise assistant hoon.\nAap pricing, HR services, Free HR Audit ya EmploStart ke bare mein pooch sakte hain.'
    };

    function translateQuery(text) {
        const raw = String(text || '').trim();
        let lower = raw.toLowerCase();
        let isUrdu = /[\u0600-\u06FF]/.test(raw);
        Object.keys(ROMAN_MAP).forEach(function (term) {
            if (lower.indexOf(term) !== -1) {
                lower += ' ' + ROMAN_MAP[term];
                isUrdu = true;
            }
        });
        return { normalized: lower, isUrdu: isUrdu };
    }

    function localIntent(text, previous) {
        const lower = translateQuery(text).normalized;
        const wordCount = lower.split(/\s+/).filter(function (word) { return word.length > 0; }).length;
        const scores = {};
        const order = [];

        const score = function (intent, matchers) {
            let value = 0;
            matchers.forEach(function (matcher) {
                if (matcher.pattern.test(lower)) {
                    value += matcher.phrase.indexOf(' ') === -1 ? 1 : 2;
                }
            });
            if (value > 0) {
                scores[intent] = value;
                order.push(intent);
            }
        };

        Object.keys(COMPILED).forEach(function (intent) { score(intent, COMPILED[intent]); });
        if (wordCount <= 5) score('greeting', COMPILED_GREETINGS);

        const known = Object.prototype.hasOwnProperty.call(RULES, previous || '')
            || (previous === 'greeting' && wordCount <= 5);
        if (previous && known) {
            scores[previous] = (scores[previous] || 0) + (wordCount <= 8 ? 0.9 : 0.4);
            if (order.indexOf(previous) === -1) order.push(previous);
        }

        if (order.length === 0) return 'general';

        const sorted = order.slice().sort(function (a, b) {
            if (scores[b] !== scores[a]) return scores[b] - scores[a];
            return order.indexOf(a) - order.indexOf(b);
        });
        const top = scores[sorted[0]];
        const second = sorted.length > 1 ? scores[sorted[1]] : 0;

        if (second > 0 && top - second < 0.5) {
            if (previous && scores[previous] === top) return previous;
            return 'general';
        }

        return sorted[0];
    }

    function localReply(text, previous) {
        const intent = localIntent(text, previous);
        if (translateQuery(text).isUrdu && KB_UR[intent]) {
            return KB_UR[intent];
        }
        return KB[intent] || KB.general;
    }

    const LOCAL_SUGGESTIONS = {
        pricing: [
            ['What is included', 'What is included in the packages?'],
            ['Free audit', 'How does the free HR audit work?'],
            ['Services', 'Which HR services do you run?']
        ],
        emplostart: [
            ['Six modules', 'What is in the EmploStart?'],
            ['ATS score', 'How does the ATS score work?'],
            ['Mock interview', 'How does the mock interview tool work?']
        ],
        tools: [
            ['EmploStart', 'What is in the EmploStart?'],
            ['The 14 letters', 'What are the 14 letters?'],
            ['Profile help', 'Can you help with my LinkedIn profile?']
        ],
        general: [
            ['Pricing', 'What do the packages cost?'],
            ['Services', 'Which HR services do you run?'],
            ['Free audit', 'How does the free HR audit work?']
        ]
    };

    function localSuggestions(intent) {
        return LOCAL_SUGGESTIONS[intent] || LOCAL_SUGGESTIONS.general;
    }

    // Trailing newline-free trim plus a five line ceiling on any reply.
    function clamp(text) {
        const lines = String(text || '').split('\n').map(function (l) { return l.trim(); }).filter(Boolean);
        return lines.slice(0, 5).join('\n');
    }

    // Session storage can throw in private modes and framed contexts; the
    // widget must stay usable when it does.
    function readSession() {
        try {
            return window.sessionStorage.getItem('emplowise_chat_session') || '';
        } catch (error) {
            return '';
        }
    }

    function writeSession(value) {
        try {
            window.sessionStorage.setItem('emplowise_chat_session', value);
        } catch (error) {
            /* not fatal */
        }
    }

    // Pure functions only, so the routing parity harness can call them the
    // moment this file evaluates. No DOM work happens until boot().
    window.EmplowiseChat = { intent: localIntent, reply: localReply };

    let bound = false;

    // The widget is inert until someone reaches for it: none of the panel
    // wiring below runs on first paint. A launcher click, an "open chat"
    // button, or an idle slot is the trigger.
    function boot() {
        if (bound) return;
        bound = true;
        bind();
    }

    function bind() {
        const introNode = log.querySelector('.msg');
        const introText = introNode ? introNode.textContent : '';

        let sessionId = readSession();
        let history = [];
        let previousIntent = '';
        let sending = false;
        let typingEl = null;

        const compact = window.matchMedia('(max-width: 520px)');

        function setOpen(open) {
            panel.hidden = !open;
            launcher.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.classList.toggle('chat-open', open);
            if (open) {
                if (compact.matches && window.Emplowise && window.Emplowise.lockScroll) {
                    window.Emplowise.lockScroll('chat');
                }
                window.setTimeout(function () { input.focus(); }, 60);
                scrollDown();
            } else if (window.Emplowise && window.Emplowise.unlockScroll) {
                window.Emplowise.unlockScroll('chat');
            }
        }

        launcher.addEventListener('click', function () {
            setOpen(panel.hidden);
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                setOpen(false);
                launcher.focus({ preventScroll: true });
            });
        }

        document.addEventListener('keydown', function (event) {
            if (panel.hidden) return;

            if (event.key === 'Escape') {
                setOpen(false);
                launcher.focus({ preventScroll: true });
                return;
            }

            if (event.key !== 'Tab') return;

            // The panel is a modal dialog, so Tab has to stay inside it.
            const items = Array.prototype.filter.call(
                panel.querySelectorAll('button:not([disabled]), a[href], input, textarea, select, [tabindex]:not([tabindex="-1"])'),
                function (el) { return el.offsetParent !== null || el === document.activeElement; }
            );

            if (items.length === 0) return;

            const first = items[0];
            const last = items[items.length - 1];
            const active = document.activeElement;

            if (event.shiftKey) {
                if (active === first || !panel.contains(active)) {
                    event.preventDefault();
                    last.focus();
                }
                return;
            }

            if (active === last) {
                event.preventDefault();
                first.focus();
            }
        });

        // Click away to dismiss the panel, returning focus to the launcher.
        document.addEventListener('click', function (event) {
            if (panel.hidden) return;
            if (panel.contains(event.target) || launcher.contains(event.target)) return;
            setOpen(false);
            launcher.focus({ preventScroll: true });
        });

        function scrollDown() {
            log.scrollTop = log.scrollHeight;
        }

        function linkify(text, node) {
            const pattern = /(\/free-hr-audit|\/emplostart)/g;
            let last = 0;
            let match = pattern.exec(text);

            while (match !== null) {
                if (match.index > last) {
                    node.appendChild(document.createTextNode(text.slice(last, match.index)));
                }
                const link = document.createElement('a');
                link.href = match[1];
                link.textContent = match[1];
                link.className = 'chat-link';
                node.appendChild(link);
                last = match.index + match[1].length;
                match = pattern.exec(text);
            }

            if (last < text.length) {
                node.appendChild(document.createTextNode(text.slice(last)));
            }
        }

        function append(role, text) {
            const bubble = document.createElement('div');
            bubble.className = 'msg' + (role === 'user' ? ' msg--user' : '');
            if (role === 'assistant') {
                linkify(String(text || ''), bubble);
            } else {
                bubble.textContent = text;
            }
            log.appendChild(bubble);
            scrollDown();
            return bubble;
        }

        function renderSuggestions(items) {
            if (!suggestionsEl) return;
            suggestionsEl.innerHTML = '';
            (items || []).slice(0, 4).forEach(function (item) {
                // Server replies send {label, query}; the local table uses pairs.
                const label = Array.isArray(item) ? item[0] : item && item.label;
                const query = Array.isArray(item) ? item[1] : item && item.query;
                if (!label || !query) return;
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'quick-chip';
                button.setAttribute('data-q', query);
                button.textContent = label;
                suggestionsEl.appendChild(button);
            });
        }

        // Answer from the bundled knowledge base. Used when there is no
        // endpoint (static host) or the endpoint fails, so the conversation
        // keeps its shape.
        function replyLocally(message) {
            const intent = localIntent(message, previousIntent);
            const reply = clamp(KB[intent] || KB.general);
            previousIntent = intent;
            append('assistant', reply);
            renderSuggestions(localSuggestions(intent));
            history.push({ role: 'user', content: message });
            history.push({ role: 'assistant', content: reply });
            history = history.slice(-8);
        }

        function showTyping() {
            if (typingEl) return;
            typingEl = document.createElement('div');
            typingEl.className = 'msg msg--typing';
            typingEl.setAttribute('aria-hidden', 'true');
            for (let i = 0; i < 3; i += 1) {
                typingEl.appendChild(document.createElement('i'));
            }
            log.appendChild(typingEl);
            scrollDown();
        }

        function hideTyping() {
            if (!typingEl) return;
            typingEl.remove();
            typingEl = null;
        }

        function setBusy(busy) {
            sending = busy;
            if (sendBtn) {
                sendBtn.disabled = busy;
                sendBtn.textContent = busy ? '…' : sendLabel;
            }
        }

        function sendMessage(text) {
            const message = (text || '').trim();
            if (sending) return;
            if (message.length < 2) {
                append('assistant', 'Give me a little more than that. Two words minimum.');
                return;
            }
            if (message.length > 800) {
                append('assistant', 'That is over the 800 character limit. Trim it and try again.');
                return;
            }

            append('user', message);
            input.value = '';
            showTyping();
            setBusy(true);

            // A static build has no chat endpoint; skip the request entirely.
            if (!endpoint) {
                hideTyping();
                replyLocally(message);
                setBusy(false);
                input.focus();
                return;
            }

            const payload = {
                message: message,
                session_id: sessionId || null,
                previous_intent: previousIntent || null,
                history: history.slice(-8)
            };

            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                credentials: 'same-origin',
                body: JSON.stringify(payload)
            })
                .then(function (response) {
                    return response.json().catch(function () { return {}; }).then(function (body) {
                        return { ok: response.ok, status: response.status, body: body };
                    });
                })
                .then(function (result) {
                    hideTyping();
                    if (!result.ok) {
                        if (result.status === 429) {
                            append('assistant', 'Slow down a second. Too many messages at once. Try again in a minute.');
                        } else if (result.status === 422) {
                            append('assistant', 'That message did not pass validation. Keep it under 800 characters and try again.');
                        } else if (result.status === 419) {
                            append('assistant', 'Your session expired. Reload the page and send that again.');
                        } else if (result.status >= 500 || result.status === 404 || result.status === 405 || result.status === 501) {
                            replyLocally(message);
                        } else {
                            append('assistant', 'That request did not go through. Try once more.');
                        }
                        return;
                    }

                    if (result.body.session_id) {
                        sessionId = result.body.session_id;
                        writeSession(sessionId);
                    }

                    previousIntent = result.body.intent || localIntent(message);
                    append('assistant', clamp(result.body.reply || localReply(message)));
                    renderSuggestions(result.body.suggestions || localSuggestions(previousIntent));
                    history.push({ role: 'user', content: message });
                    history.push({ role: 'assistant', content: result.body.reply || '' });
                    history = history.slice(-8);
                })
                .catch(function () {
                    hideTyping();
                    replyLocally(message);
                })
                .finally(function () {
                    setBusy(false);
                    input.focus();
                });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            sendMessage(input.value);
        });

        if (quick) {
            quick.addEventListener('click', function (event) {
                const chip = event.target.closest('[data-q]');
                if (!chip) return;
                sendMessage(chip.getAttribute('data-q'));
            });
        }

        if (suggestionsEl) {
            suggestionsEl.addEventListener('click', function (event) {
                const chip = event.target.closest('[data-q]');
                if (!chip) return;
                // Sending replaces the chip, which would make the click-away
                // handler below see a detached node and close the panel.
                event.stopPropagation();
                sendMessage(chip.getAttribute('data-q'));
            });
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', function () {
                log.innerHTML = '';
                if (introText) {
                    const intro = document.createElement('div');
                    intro.className = 'msg';
                    intro.textContent = introText;
                    log.appendChild(intro);
                }
                history = [];
                previousIntent = '';
                sessionId = '';
                writeSession('');
                renderSuggestions([]);
                input.value = '';
                input.focus();
                scrollDown();
            });
        }
    }

    // Capture phase so the binding lands before the same click reaches the
    // launcher's own handler (including the programmatic .click() that
    // app.js fires for [data-open-chat] buttons).
    document.addEventListener('click', function (event) {
        const target = event.target;
        if (!target || !target.closest) return;
        if (target.closest('#chat-launcher, [data-open-chat]')) boot();
    }, true);

    launcher.addEventListener('pointerenter', boot, { once: true });
    launcher.addEventListener('focus', boot, { once: true });

    if ('requestIdleCallback' in window) {
        window.requestIdleCallback(boot, { timeout: 2500 });
    } else {
        window.setTimeout(boot, 1200);
    }
})();
