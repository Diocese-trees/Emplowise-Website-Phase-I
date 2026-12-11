/* Emplowise assistant: Deterministic SLM Dice engine + grounded Groq fallback. */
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

    // Canonical local knowledge base kept byte-identical to EmplowiseAssistant::fallbackReply
    // so server/browser test parity and static parity checks continue passing 100%.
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
        chutiyan: 'leave',
        hazri: 'attendance',
        mulazim: 'employee',
        mulazmeen: 'employees',
        qeemat: 'pricing cost',
        kharcha: 'cost',
        mahana: 'per month',
        qanoon: 'legal compliance',
        mashwara: 'consultation audit',
        muft: 'free',
        kaam: 'services',
        bharti: 'recruitments hiring',
        naukri: 'job career',
        'kaun hai': 'who are you',
        'kon hai': 'who are you',
        kahan: 'where location',
        rabta: 'contact',
        assalam: 'salam'
    };

    const KB_UR = {
        pricing: 'Starter package PKR 40,000 mahana hai (non-negotiable, 20 staff tak, 3 recruitments).\nBusiness PKR 75,000 mahana hai (50 staff tak, 5-7 recruitments) aur Custom PKR 40k-120k slider par hai.\nMukammal tafseel Free HR Audit ke baad likh kar confirm ki jati hai.',
        audit: 'Free HR Audit shuru karne ka sab se behtar rasta hai.\n/free-hr-audit par form fill karein aur 1 meeting + free gap map ya 5-day trial charter lein.\nNo obligation on the first call.',
        payroll: 'Payroll, chutti aur hazri, onboarding aur employee records humari confirmed services hain.\nTax aur disbursement scope Free HR Audit ke baad likh kar confirm hota hai.',
        policy: 'HR policies, SOPs aur compliance coordination humari team sambhalti hai.\nLegal coverage aur terms Free HR Audit ke baad likh kar confirm kiye jate hain.',
        who: 'Emplowise Karachi, Pakistan se startups aur SMEs ke liye remote HR team hai.\n#10 Founder Abdul Hadi, Co-Founders #07 Muhammad Farooq aur #08 Umama Jamal, aur Coach #01 Muhammad Ali lead karte hain.',
        greeting: 'Salam! Main Emplowise SLM assistant hoon.\nAap PKR pricing, 14 services, Custom AI ERPs, Free HR Audit ya EmploStart ke bare mein pooch sakte hain.'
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

    // -----------------------------------------------------------------
    // Deterministic SLM Engine with Sorensen-Dice Similarity & Fail-Safes
    // -----------------------------------------------------------------
    function bigrams(str) {
        const clean = String(str || '').toLowerCase().replace(/[^a-z0-9\s]/g, '').replace(/\s+/g, ' ').trim();
        if (clean.length < 2) return [];
        const list = [];
        for (let i = 0; i < clean.length - 1; i += 1) {
            list.push(clean.slice(i, i + 2));
        }
        return list;
    }

    function diceSimilarity(a, b) {
        const bgA = bigrams(a);
        const bgB = bigrams(b);
        if (!bgA.length || !bgB.length) return 0;
        if (bgA.join('') === bgB.join('')) return 1;

        const counts = {};
        bgA.forEach(function (g) { counts[g] = (counts[g] || 0) + 1; });

        let hits = 0;
        bgB.forEach(function (g) {
            if (counts[g] > 0) {
                counts[g] -= 1;
                hits += 1;
            }
        });
        return (2 * hits) / (bgA.length + bgB.length);
    }

    function getSlmMap() {
        const nodes = Array.isArray(window.EMPLOWISE_BOT_NODES) ? window.EMPLOWISE_BOT_NODES : [];
        const map = {};
        nodes.forEach(function (n) { map[n.id] = n; });
        return { nodes: nodes, map: map };
    }

    function phraseMatches(text, phrase) {
        if (!phrase) return false;
        const escaped = phrase.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const re = phrase.indexOf(' ') === -1
            ? new RegExp('\\b' + escaped + '\\b')
            : new RegExp(escaped);
        return re.test(text);
    }

    function sanitizeSlmInput(raw, state) {
        const trimmed = String(raw || '').slice(0, 500).trim();
        const lower = trimmed.toLowerCase().replace(/\s+/g, ' ');
        const hasUrdu = /[\u0600-\u06FF]/.test(trimmed);
        const alnum = lower.replace(/[^a-z0-9]/g, '');

        if (!hasUrdu && alnum.length < 2) {
            return { guard: 'FAIL_EMPTY_OR_GARBAGE', normalized: lower };
        }

        // Loop / rapid spam detection (last 4 normalized messages or >=5 messages in 10s).
        const now = Date.now();
        const recent = (state && state.recent ? state.recent : []).slice(-4);
        const sameCount = recent.filter(function (entry) { return entry.text === lower; }).length;
        const burstCount = recent.filter(function (entry) { return now - entry.ts < 10000; }).length;
        if (sameCount >= 2 || burstCount >= 4) {
            return { guard: 'FAIL_RATE_LIMIT_REPEAT', normalized: lower };
        }

        // Email + headcount slot capture detection.
        const hasEmail = /[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/.test(lower);
        const hasHeadcountSignal = /\b(\d+\s*(staff|employees|people|team|members)|team of \d+|headcount)\b/.test(lower);
        if (hasEmail && (hasHeadcountSignal || lower.indexOf('pilot') !== -1 || lower.indexOf('audit') !== -1 || lower.indexOf('trial') !== -1)) {
            return { guard: 'FAIL_SLOT_CAPTURE_LEAD', normalized: lower };
        }

        return { guard: null, normalized: translateQuery(trimmed).normalized, rawLower: lower, isUrdu: translateQuery(trimmed).isUrdu };
    }

    function resolveSlmNode(text, state, explicitNodeId) {
        const kb = getSlmMap();
        if (!kb.nodes.length) return null;

        const safeState = state || { persona: '', visited: [], lastNext: [], recent: [] };

        if (explicitNodeId && kb.map[explicitNodeId]) {
            const direct = kb.map[explicitNodeId];
            return { node: direct, score: 100, mode: 'direct', nextNodes: resolveNextNodes(direct, kb.map) };
        }

        const guarded = sanitizeSlmInput(text, safeState);
        if (guarded.guard && kb.map[guarded.guard]) {
            const failNode = kb.map[guarded.guard];
            return { node: failNode, score: 0, mode: 'guard', nextNodes: resolveNextNodes(failNode, kb.map) };
        }

        const query = guarded.normalized;
        const words = query.split(/\s+/).filter(function (w) { return w.length >= 3; });
        const longWords = words.filter(function (w) { return w.length >= 4; });

        let bestNode = null;
        let bestScore = -999;

        kb.nodes.forEach(function (node) {
            if (node.cat === 'Fail_Safe' && node.id !== 'FAIL_OUT_OF_SCOPE') return;

            let score = 0;

            // Negative exclusions first.
            for (let i = 0; i < node.nk.length; i += 1) {
                if (phraseMatches(query, node.nk[i])) {
                    score -= 25;
                }
            }

            // Primary & synonym exact/stem keywords.
            node.pk.forEach(function (kw) {
                if (phraseMatches(query, kw)) {
                    score += kw.indexOf(' ') !== -1 ? 14 : 10;
                }
            });
            node.sk.forEach(function (kw) {
                if (phraseMatches(query, kw)) {
                    score += kw.indexOf(' ') !== -1 ? 8 : 5;
                }
            });

            // Sorensen-Dice fuzzy similarity on sample user queries & individual tokens.
            let maxSampleDice = 0;
            node.sq.forEach(function (sample) {
                const sim = diceSimilarity(query, sample);
                if (sim > maxSampleDice) maxSampleDice = sim;
            });
            if (maxSampleDice >= 0.42) {
                score += Math.round(maxSampleDice * 14 * 10) / 10;
            }

            // Token-level Dice matching catches typos like "recrutment", "salry", "attndance", "frational".
            if (longWords.length) {
                let fuzzyHits = 0;
                longWords.forEach(function (w) {
                    let bestPrimarySim = 0;
                    node.pk.forEach(function (kw) {
                        if (kw.indexOf(' ') === -1 && kw.length >= 4) {
                            const sim = diceSimilarity(w, kw);
                            if (sim > bestPrimarySim) bestPrimarySim = sim;
                        }
                    });
                    if (bestPrimarySim >= 0.62) {
                        score += Math.round(bestPrimarySim * 10 * 10) / 10;
                        fuzzyHits += 1;
                        return;
                    }
                    let bestSynSim = 0;
                    node.sk.forEach(function (kw) {
                        if (kw.indexOf(' ') === -1 && kw.length >= 4) {
                            const sim = diceSimilarity(w, kw);
                            if (sim > bestSynSim) bestSynSim = sim;
                        }
                    });
                    if (bestSynSim >= 0.65 && fuzzyHits < 2) {
                        score += Math.round(bestSynSim * 6 * 10) / 10;
                        fuzzyHits += 1;
                    }
                });
            }

            // Apply persona & continuity boosts only when real query signal matched first.
            if (score >= 4) {
                if (safeState.persona && node.persona === safeState.persona) {
                    score += 5;
                }
                if (Array.isArray(safeState.lastNext) && safeState.lastNext.indexOf(node.id) !== -1) {
                    score += 4;
                }
                if (Array.isArray(safeState.visited) && safeState.visited.indexOf(node.id) !== -1 && node.cat !== 'Routing_Menu') {
                    score -= 2.5;
                }
            }

            // Tie-breaker from dataset priority.
            score += (node.prio || 50) / 20;

            if (score > bestScore) {
                bestScore = score;
                bestNode = node;
            }
        });

        // Confidence gate: below 8.5 (excluding baseline prio/20), refuse to guess.
        if (!bestNode || bestScore < 8.5) {
            const unknown = kb.map.FAIL_UNKNOWN_QUERY || kb.nodes[0];
            return { node: unknown, score: bestScore, mode: 'fallback', nextNodes: resolveNextNodes(unknown, kb.map) };
        }

        // If user wrote in Urdu/Roman Urdu on core intents, surface concise bilingual clarity.
        let replyOverride = null;
        if (guarded.isUrdu) {
            const canonical = localIntent(text, '');
            if (KB_UR[canonical]) {
                replyOverride = KB_UR[canonical];
            }
        }

        return {
            node: bestNode,
            score: Math.round(bestScore * 10) / 10,
            mode: 'slm-dice',
            replyOverride: replyOverride,
            nextNodes: resolveNextNodes(bestNode, kb.map)
        };
    }

    function resolveNextNodes(node, map) {
        if (!node || !Array.isArray(node.next)) return [];
        return node.next
            .map(function (id) { return map[id]; })
            .filter(function (target) { return Boolean(target && target.label); })
            .slice(0, 4);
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

    function clamp(text) {
        const lines = String(text || '').split('\n').map(function (l) { return l.trim(); }).filter(Boolean);
        return lines.slice(0, 5).join('\n');
    }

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

    // Resolve internal site URLs reliably across root domain and GitHub Pages project subpaths.
    function resolveSiteUrl(routePath) {
        if (!routePath) return '';
        if (/^https?:\/\//.test(routePath)) return routePath;
        const brandEl = document.querySelector('.brand[href]');
        if (brandEl) {
            try {
                const homeUrl = new URL(brandEl.getAttribute('href'), window.location.origin);
                const basePath = homeUrl.pathname.replace(/\/$/, '');
                const clean = routePath === '/' ? '/' : routePath;
                return homeUrl.origin + basePath + clean;
            } catch (e) { /* fall through */ }
        }
        return routePath;
    }

    // Export both canonical parity functions and the new Dice SLM router cleanly.
    window.EmplowiseChat = {
        intent: localIntent,
        reply: localReply,
        dice: diceSimilarity,
        resolveNode: resolveSlmNode
    };

    if (!root || !panel || !launcher || !log || !form || !input) return;

    const endpoint = root.getAttribute('data-endpoint');
    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : '';

    let bound = false;

    function boot() {
        if (bound) return;
        bound = true;
        bind();
    }

    function bind() {
        const introNode = log.querySelector('.msg');
        const introText = introNode ? introNode.textContent : '';
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        let sessionId = readSession();
        let history = [];
        let previousIntent = '';
        let sending = false;
        let typingEl = null;

        const slmState = {
            persona: '',
            visited: [],
            lastNext: ['ROUTE_CEO_MENU', 'ROUTE_MGR_MENU', 'ROUTE_EMP_MENU', 'FAQ_PILOT_START'],
            recent: []
        };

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
            const pattern = /(\/(?:free-hr-audit|emplostart|what-we-do|why-emplowise|what-we-are-building|what-we-are|contact|docs|faq|terms|privacy|pitch-deck)(?:#[a-z0-9-]+)?)/g;
            let last = 0;
            let match = pattern.exec(text);

            while (match !== null) {
                if (match.index > last) {
                    node.appendChild(document.createTextNode(text.slice(last, match.index)));
                }
                const link = document.createElement('a');
                link.href = resolveSiteUrl(match[1]);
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

        function appendSlm(result) {
            const node = result.node;
            const bubble = document.createElement('div');
            bubble.className = 'msg msg--slm';

            if (node.prefix) {
                const prefixEl = document.createElement('p');
                prefixEl.className = 'msg-prefix';
                prefixEl.textContent = node.prefix;
                bubble.appendChild(prefixEl);
            }

            const bodyEl = document.createElement('div');
            bodyEl.className = 'msg-body';
            linkify(String(result.replyOverride || node.answer || ''), bodyEl);
            bubble.appendChild(bodyEl);

            if (node.url && node.url !== '/') {
                const pageLink = document.createElement('a');
                pageLink.className = 'msg-site-link';
                pageLink.href = resolveSiteUrl(node.url);
                pageLink.textContent = 'View page: ' + node.title;
                bubble.appendChild(pageLink);
            }

            if (node.hook) {
                const hookEl = document.createElement('p');
                hookEl.className = 'msg-hook';
                hookEl.textContent = node.hook;
                bubble.appendChild(hookEl);
            }

            log.appendChild(bubble);
            scrollDown();
            return bubble;
        }

        function renderSuggestions(items) {
            if (!suggestionsEl) return;
            suggestionsEl.innerHTML = '';
            (items || []).slice(0, 4).forEach(function (item) {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'quick-chip';

                if (item && item.id && item.label) {
                    button.setAttribute('data-node-id', item.id);
                    button.setAttribute('data-q', item.title || item.label);
                    button.textContent = item.label;
                } else {
                    const label = Array.isArray(item) ? item[0] : item && item.label;
                    const query = Array.isArray(item) ? item[1] : item && item.query;
                    if (!label || !query) return;
                    button.setAttribute('data-q', query);
                    button.textContent = label;
                }
                suggestionsEl.appendChild(button);
            });
        }

        function updateSlmSession(node, rawText) {
            if (node.id === 'ROUTE_CEO_MENU') slmState.persona = 'CEO';
            else if (node.id === 'ROUTE_MGR_MENU') slmState.persona = 'HR_Ops_Manager';
            else if (node.id === 'ROUTE_EMP_MENU') slmState.persona = 'Employee';

            if (slmState.visited.indexOf(node.id) === -1) {
                slmState.visited.push(node.id);
            }
            slmState.lastNext = Array.isArray(node.next) ? node.next : [];
            if (rawText) {
                slmState.recent.push({
                    text: String(rawText).toLowerCase().trim().replace(/\s+/g, ' '),
                    ts: Date.now()
                });
                slmState.recent = slmState.recent.slice(-6);
            }
        }

        function deliverSlm(message, explicitNodeId) {
            const resolved = resolveSlmNode(message, slmState, explicitNodeId);
            if (!resolved) {
                const intent = localIntent(message, previousIntent);
                const reply = clamp(KB[intent] || KB.general);
                previousIntent = intent;
                append('assistant', reply);
                renderSuggestions(localSuggestions(intent));
                history.push({ role: 'user', content: message });
                history.push({ role: 'assistant', content: reply });
                history = history.slice(-8);
                return;
            }

            updateSlmSession(resolved.node, explicitNodeId ? '' : message);
            previousIntent = localIntent(message, previousIntent);
            appendSlm(resolved);
            renderSuggestions(resolved.nextNodes.length ? resolved.nextNodes : localSuggestions(previousIntent));
            history.push({ role: 'user', content: message });
            history.push({ role: 'assistant', content: resolved.replyOverride || resolved.node.answer });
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

        function sendMessage(text, explicitNodeId) {
            const raw = String(text || '').trim();
            if (sending) return;

            if (raw.length > 800) {
                append('assistant', 'That is over the 800 character limit. Trim it and try again.');
                return;
            }

            if (!raw && !explicitNodeId) {
                deliverSlm('', 'FAIL_EMPTY_OR_GARBAGE');
                return;
            }

            append('user', raw || explicitNodeId);
            input.value = '';
            showTyping();
            setBusy(true);

            // Deterministic SLM delay creates natural cadence while costing $0 and keeping UI responsive.
            const runLocalSlm = function () {
                const delay = reducedMotion ? 0 : Math.min(720, Math.max(360, raw.length * 10));
                window.setTimeout(function () {
                    hideTyping();
                    deliverSlm(raw, explicitNodeId);
                    setBusy(false);
                    input.focus();
                }, delay);
            };

            // Static hosting or direct node quick-replies resolve immediately with the SLM engine.
            if (!endpoint || explicitNodeId) {
                runLocalSlm();
                return;
            }

            const payload = {
                message: raw,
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
                    if (!result.ok) {
                        hideTyping();
                        if (result.status === 429) {
                            append('assistant', 'Slow down a second. Too many messages at once. Try again in a minute.');
                        } else if (result.status === 422) {
                            deliverSlm(raw, null);
                        } else if (result.status === 419) {
                            append('assistant', 'Your session expired. Reload the page and send that again.');
                        } else {
                            deliverSlm(raw, null);
                        }
                        return;
                    }

                    if (result.body.session_id) {
                        sessionId = result.body.session_id;
                        writeSession(sessionId);
                    }

                    // When server falls back (no API key active yet), upgrade cleanly via SLM Dice engine.
                    if (result.body.source === 'fallback') {
                        hideTyping();
                        deliverSlm(raw, null);
                        return;
                    }

                    hideTyping();
                    previousIntent = result.body.intent || localIntent(raw);
                    append('assistant', clamp(result.body.reply || localReply(raw)));
                    renderSuggestions(result.body.suggestions || localSuggestions(previousIntent));
                    history.push({ role: 'user', content: raw });
                    history.push({ role: 'assistant', content: result.body.reply || '' });
                    history = history.slice(-8);
                })
                .catch(function () {
                    hideTyping();
                    deliverSlm(raw, null);
                })
                .finally(function () {
                    if (sending) {
                        setBusy(false);
                        input.focus();
                    }
                });
        }

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            sendMessage(input.value, null);
        });

        if (quick) {
            quick.addEventListener('click', function (event) {
                const chip = event.target.closest('[data-q], [data-node-id]');
                if (!chip) return;
                sendMessage(chip.getAttribute('data-q'), chip.getAttribute('data-node-id'));
            });
        }

        if (suggestionsEl) {
            suggestionsEl.addEventListener('click', function (event) {
                const chip = event.target.closest('[data-q], [data-node-id]');
                if (!chip) return;
                event.stopPropagation();
                sendMessage(chip.getAttribute('data-q'), chip.getAttribute('data-node-id'));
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
                slmState.persona = '';
                slmState.visited = [];
                slmState.lastNext = ['ROUTE_CEO_MENU', 'ROUTE_MGR_MENU', 'ROUTE_EMP_MENU', 'FAQ_PILOT_START'];
                slmState.recent = [];
                writeSession('');
                renderSuggestions([]);
                input.value = '';
                input.focus();
                scrollDown();
            });
        }
    }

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
