/* EmploBot v2: Query-first processor + Deterministic SLM Dice engine + Inline prose links. */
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
    const sendLabel = sendBtn && sendBtn.textContent.trim() ? sendBtn.textContent.trim() : 'Ask';
    const suggestionsEl = document.getElementById('chat-suggestions');
    const resetBtn = document.getElementById('chat-reset');

    // Canonical local knowledge base kept byte-identical to EmplowiseAssistant::fallbackReply
    // so server/browser test parity and static parity checks continue passing 100%.
    const KB = {
        pricing: 'Starter is PKR 40,000/mo (20 staff, 3 hires), Business is PKR 75,000/mo (50 staff, 5-7 hires), and Custom slides PKR 40k-120k. See [Pricing tiers](/why-emplowise).',
        audit: 'Start with a Free HR Audit at /free-hr-audit to map payroll, performance, and policy gaps before quoting anything.',
        emplostart: 'EmploStart is a free browser career toolkit with 6 local modules and 14 prompts, zero account needed. See [EmploStart](/emplostart).',
        tools: 'EmploStart scores your resume locally out of 100 and offers 14 ready prompts without sending personal data. See [EmploStart](/emplostart).',
        payroll: 'Payroll, leave and attendance, onboarding, and employee records run on a fixed monthly cutoff. See [Payroll](/what-we-do#payroll).',
        performance: 'Performance appraisals, KPI scorecards, PIPs, and monthly management reporting run every cycle. See [Performance Management](/what-we-do#performance).',
        policy: 'Written employee handbooks, employment contracts, NDAs, and indexed personnel records keep compliance clear. See [Policy & Documentation](/what-we-do#policy).',
        services: 'Four HR pillars cover 14 remote services: Payroll, Performance Management, Policy & Documentation, and Recruitment. See [Services](/what-we-do).',
        pending: 'Specific scope inclusions, tax filings, and dedicated rep allocation are confirmed in writing after your Free HR Audit.',
        contact: 'Use /contact to dial or message our team, or book a diagnostic at /free-hr-audit.',
        careers: 'Explore open roles or test your resume fit privately on /join-the-team, or try free career tools at /emplostart.',
        why: 'Emplowise delivers accountable remote HR with published PKR retainers and written SOPs at 50-70% lower overhead. See [Our Story](/what-we-are).',
        who: 'Emplowise runs remote HR outsourcing for startups and SMEs in Pakistan from Karachi with dedicated leads. See [Team](/team).',
        where: 'Based in Karachi and delivered 100% remotely across Pakistan and global overlap time zones.',
        when: 'Our 4-step rollout (Assess, Identify, Improve, Review) starts cleanly after a 1-meeting Free HR Audit.',
        greeting: 'Hey. Ask EmploBot about PKR pricing, 4 HR pillars, Custom AI ERPs, or EmploStart.',
        thanks: 'Anytime. Book a Free HR Audit at /free-hr-audit whenever you are ready.',
        general: 'Ask about Payroll, Recruitment, Pricing tiers, Custom AI ERPs, or EmploStart.'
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
        pricing: 'Starter PKR 40,000/month hai (20 staff tak, 3 recruitments), aur Business PKR 75,000/month (50 staff tak, 5-7 recruitments). Custom retainer PKR 40k-120k hai — tafseel [Pricing](/why-emplowise) ya [Cost Calculator](/what-we-do#cost-calculation) par dekhein.',
        audit: 'Discovery call ke liye [Contact](/contact) ya standalone gap check ke liye [Free HR Audit](/free-hr-audit) use karein — 5-day written trial ka option bhi hai.',
        payroll: 'Payroll, hazri aur chutti ki tracking hamare fixed monthly schedule par chalti hai — scope [Payroll](/what-we-do#payroll) par dekhein.',
        policy: 'Policies, handbooks, contracts aur indexed employee records [Policy & Documentation](/what-we-do#policy) mein shamil hain.',
        who: 'Emplowise Karachi se Pakistani SMEs (5-100 staff) ke liye remote HR department run karta hai — mazeed [Our Story](/what-we-are) par dekhein.',
        greeting: 'Salam! EmploBot hazir hai — Payroll, Recruitment, Policy, PKR pricing ya EmploStart ke bare mein poochein.'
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
    // Deterministic SLM Dice + Dynamic Query Processor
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

        const now = Date.now();
        const recent = (state && state.recent ? state.recent : []).slice(-4);
        const sameCount = recent.filter(function (entry) { return entry.text === lower; }).length;
        const burstCount = recent.filter(function (entry) { return now - entry.ts < 10000; }).length;
        if (sameCount >= 2 || burstCount >= 4) {
            return { guard: 'FAIL_RATE_LIMIT_REPEAT', normalized: lower };
        }

        const hasEmail = /[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/.test(lower);
        const hasHeadcountSignal = /\b(\d+\s*(staff|employees|people|team|members)|team of \d+|headcount)\b/.test(lower);
        if (hasEmail && (hasHeadcountSignal || lower.indexOf('pilot') !== -1 || lower.indexOf('audit') !== -1 || lower.indexOf('trial') !== -1)) {
            return { guard: 'FAIL_SLOT_CAPTURE_LEAD', normalized: lower };
        }

        const tr = translateQuery(trimmed);
        return { guard: null, normalized: tr.normalized, rawLower: lower, isUrdu: tr.isUrdu };
    }

    function resolveNextNodes(node, map) {
        if (!node || !Array.isArray(node.next)) return [];
        return node.next
            .map(function (id) { return map[id]; })
            .filter(function (target) { return Boolean(target && target.label); })
            .slice(0, 2);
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

            for (let i = 0; i < node.nk.length; i += 1) {
                if (phraseMatches(query, node.nk[i])) {
                    score -= 25;
                }
            }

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

            let maxSampleDice = 0;
            node.sq.forEach(function (sample) {
                const sim = diceSimilarity(query, sample);
                if (sim > maxSampleDice) maxSampleDice = sim;
            });
            if (maxSampleDice >= 0.42) {
                score += Math.round(maxSampleDice * 14 * 10) / 10;
            }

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

            score += (node.prio || 50) / 20;

            if (score > bestScore) {
                bestScore = score;
                bestNode = node;
            }
        });

        if (!bestNode || bestScore < 8.5) {
            const unknown = kb.map.FAIL_UNKNOWN_QUERY || kb.nodes[0];
            return { node: unknown, score: bestScore, mode: 'fallback', nextNodes: resolveNextNodes(unknown, kb.map) };
        }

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

    const ROUTE_LABELS = {
        '/': 'Home',
        '/what-we-do': 'Services overview',
        '/what-we-do#payroll': 'Payroll scope',
        '/what-we-do#performance': 'Performance Management',
        '/what-we-do#policy': 'Policy & Documentation',
        '/what-we-do#recruitment': 'Recruitment',
        '/what-we-do#cost-calculation': 'Cost Calculator',
        '/what-we-do#case-studies': 'Case Studies',
        '/why-emplowise': 'Pricing tiers',
        '/why-emplowise#pricing-logic': 'Pricing logic',
        '/what-we-are-building': 'Custom AI ERPs',
        '/what-we-are': 'Our Story',
        '/what-we-are#philosophy': 'Team philosophy',
        '/what-we-are#team': 'Leadership team',
        '/emplostart': 'EmploStart toolkit',
        '/pitch-deck': 'Pitch Deck',
        '/free-hr-audit': 'Free HR Audit',
        '/contact': 'Book a call',
        '/docs': 'Resources',
        '/faq': 'FAQ',
        '/terms': 'Terms',
        '/privacy': 'Privacy Policy'
    };

    function friendlyLabel(path, fallbackTitle) {
        return ROUTE_LABELS[path] || fallbackTitle || 'Learn more';
    }

    function getMaxReplyLines() {
        try {
            const raw = parseInt(window.localStorage.getItem('emplobot_max_lines') || '2', 10);
            if (raw >= 2 && raw <= 4) return raw;
        } catch (_e) {}
        return 2;
    }

    function enforceCopyLaws(text) {
        return String(text || '')
            .replace(/\s*—\s*/g, ': ')
            .replace(/!/g, '.')
            .replace(/\bleverage\b/gi, 'use')
            .replace(/\bsynergy\b/gi, 'alignment')
            .replace(/\bdynamic\b/gi, 'adaptive')
            .replace(/\bresults-driven\b/gi, 'measurable');
    }

    // Condense responses strictly to 2-4 concise corporate lines (user-configurable in Settings).
    function condenseAnswer(text) {
        const maxLines = getMaxReplyLines();
        const clean = enforceCopyLaws(text).replace(/\s+/g, ' ').trim();
        if (!clean) return '';
        const sentences = (clean.match(/[^.!?]+[.!?]+/g) || [clean]).map(function (s) { return s.trim(); });
        const picked = sentences.slice(0, maxLines);
        return picked.join('\n');
    }

    const PILLAR_QUESTIONS = [
        {
            text: 'Emplowise structures SME HR across Payroll, Performance Management, Policy & Documentation, and Recruitment.\nWhich pillar is slowing your team down most right now?',
            next: ['PILLAR_01_PAYROLL', 'PILLAR_02_PERFORMANCE']
        },
        {
            text: 'Most founders lose hours to manual attendance, unclear KPIs, or unsigned policies. See [Services overview](/what-we-do).\nHow many staff do you manage, and which HR bottleneck should we inspect first?',
            next: ['FAQ_TIERS', 'FAQ_PILOT_START']
        },
        {
            text: 'We replace 9-to-5 HR bloat with written SOPs, monthly hiring quotas, and lean Custom AI ERPs. See [Pricing tiers](/why-emplowise).\nWould you like to calculate monthly savings or book a Free HR Audit?',
            next: ['PILLAR_03_POLICY', 'FAQ_PILOT_START']
        }
    ];

    function buildPillarQuestionFallback(query, kbMap) {
        const lower = String(query || '').toLowerCase();
        let idx = 0;
        if (/save|cost|price|budget|team|staff/.test(lower)) idx = 1;
        else if (/ai|erp|auto|tool|hire/.test(lower)) idx = 2;
        else idx = Math.abs(lower.length) % PILLAR_QUESTIONS.length;
        const chosen = PILLAR_QUESTIONS[idx];
        return {
            text: condenseAnswer(chosen.text),
            next: chosen.next.map(function (id) { return kbMap[id]; }).filter(Boolean).slice(0, 2)
        };
    }

    function appendInlineUrl(text, url, label) {
        if (!url || url === '/') return text;
        if (text.indexOf('](') !== -1 || text.indexOf(url) !== -1) return text;
        const clean = text.replace(/[.!?]\s*$/, '');
        return clean + '. See [' + label + '](' + url + ').';
    }

    // Extract headcount/hire/domain signals and process the query dynamically before static fallback.
    function processQuery(rawText, state, explicitNodeId) {
        const trimmed = String(rawText || '').trim();
        const lower = trimmed.toLowerCase();
        const kb = getSlmMap();

        // Explicit deterministic guardrails first (empty, spam burst, lead capture).
        if (!explicitNodeId) {
            const guardCheck = sanitizeSlmInput(trimmed, state);
            if (guardCheck.guard && kb.map[guardCheck.guard]) {
                const g = kb.map[guardCheck.guard];
                return {
                    mode: 'guard',
                    node: g,
                    text: appendInlineUrl(condenseAnswer(g.answer), g.url, friendlyLabel(g.url, g.title)),
                    next: resolveNextNodes(g, kb.map)
                };
            }
        }

        // Direct headcount / monthly hire calculation query processing.
        const staffMatch = lower.match(/\b(\d{1,4})\s*(?:staff|employees?|people|person|team|members?|workers?|log)\b/) || lower.match(/\bteam of\s*(\d{1,4})\b/);
        const hireMatch = lower.match(/\b(\d{1,2})\s*(?:hires?|recruitments?|roles?|positions?|bharti)\b/);
        if (!explicitNodeId && (staffMatch || hireMatch)) {
            const staff = staffMatch ? parseInt(staffMatch[1], 10) : 25;
            const hires = hireMatch ? parseInt(hireMatch[1], 10) : (staff <= 20 ? 3 : 5);
            let answer;
            if (staff <= 20 && hires <= 3) {
                answer = 'For ' + staff + ' staff and ' + hires + ' monthly hires, Starter is PKR 40,000/month (3 recruitments included) — test savings in [Cost Calculator](/what-we-do#cost-calculation) or [Book a call](/contact).';
            } else if (staff <= 50 && hires <= 7) {
                answer = 'For ' + staff + ' staff and up to ' + hires + ' hires, Business is PKR 75,000/month (5–7 recruitments included) — compare on [Pricing tiers](/why-emplowise) or [Book a call](/contact).';
            } else {
                const raw = 40000 + Math.max(0, staff - 20) * 600 + Math.max(0, hires - 3) * 7500;
                const est = Math.min(120000, Math.max(40000, Math.round(raw / 5000) * 5000));
                answer = 'For ' + staff + ' staff and ' + hires + ' hires, a Custom Retainer estimates at PKR ' + est.toLocaleString('en-US') + '/month — adjust scope on [Pricing tiers](/why-emplowise) or [Book a call](/contact).';
            }
            return {
                mode: 'computed-pricing',
                node: kb.map.FAQ_TIERS || null,
                text: answer,
                next: [kb.map.CASE_STUDIES_BENCHMARK, kb.map.FAQ_PILOT_START].filter(Boolean).slice(0, 2)
            };
        }

        // Four named HR pillars synthesis query.
        if (!explicitNodeId && /\b(4|four)\s*(hr\s*)?(pillars|services|layers)\b/.test(lower)) {
            return {
                mode: 'pillars-summary',
                node: kb.map.PILLAR_01_PAYROLL || null,
                text: 'Emplowise covers four HR pillars: Payroll, Performance Management, Policy & Documentation, and Recruitment — inspect all 14 services in [Services overview](/what-we-do) or [Cost Calculator](/what-we-do#cost-calculation).',
                next: [kb.map.COST_CALCULATOR, kb.map.FAQ_TIERS].filter(Boolean).slice(0, 2)
            };
        }

        // Hybrid SLM Dice node router with condensed response + inline link injection.
        const resolved = resolveSlmNode(trimmed, state, explicitNodeId);
        if (resolved && resolved.node) {
            const rawBody = resolved.replyOverride || resolved.node.answer;
            const condensed = condenseAnswer(rawBody);
            const withLink = appendInlineUrl(condensed, resolved.node.url, friendlyLabel(resolved.node.url, resolved.node.title));
            return {
                mode: resolved.mode,
                node: resolved.node,
                text: withLink,
                next: (resolved.nextNodes || []).slice(0, 2)
            };
        }

        // Content-pillar diagnostic fallback when dataset matches weakly or is general.
        const intent = localIntent(trimmed, '');
        if (intent === 'general') {
            const pillarFallback = buildPillarQuestionFallback(trimmed, kb.map);
            return {
                mode: 'pillar-strategy-fallback',
                node: null,
                intent: intent,
                text: pillarFallback.text,
                next: pillarFallback.next
            };
        }
        const fallback = localReply(trimmed, '');
        return {
            mode: 'fallback',
            node: null,
            intent: intent,
            text: condenseAnswer(fallback),
            next: []
        };
    }

    const LOCAL_SUGGESTIONS = {
        pricing: [
            ['Cost Calculator', 'Calculate HR cost'],
            ['4 HR Pillars', 'What are your four HR pillars?']
        ],
        emplostart: [
            ['ATS Tool', 'How does the ATS resume score work?'],
            ['Pricing', 'What do the packages cost?']
        ],
        payroll: [
            ['Policy & SOPs', 'Do you write company handbooks and contracts?'],
            ['Free HR Audit', 'How do we start a Free HR Audit?']
        ],
        general: [
            ['HR Triage', 'Help me choose the right HR package for my team'],
            ['4 HR Pillars', 'What are your four HR pillars?'],
            ['Custom AI ERP', 'How do Emplowise Custom AI ERPs work?']
        ]
    };

    function localSuggestions(intent) {
        return LOCAL_SUGGESTIONS[intent] || LOCAL_SUGGESTIONS.general.slice(0, 3);
    }

    function clamp(text) {
        const maxLines = getMaxReplyLines();
        const lines = String(text || '').split('\n').map(function (l) { return l.trim(); }).filter(Boolean);
        return lines.slice(0, maxLines).join('\n');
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

    window.EmplowiseChat = {
        intent: localIntent,
        reply: localReply,
        dice: diceSimilarity,
        resolveNode: resolveSlmNode,
        processQuery: processQuery
    };

    if (!root || !panel || !launcher || !log || !form || !input) return;

    const endpoint = root.getAttribute('data-endpoint');
    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrf = tokenMeta ? tokenMeta.getAttribute('content') : '';

    let bound = false;
    let datasetPromise = null;

    function ensureDataset() {
        if (Array.isArray(window.EMPLOWISE_BOT_NODES) && window.EMPLOWISE_BOT_NODES.length) {
            return Promise.resolve();
        }
        if (datasetPromise) return datasetPromise;

        datasetPromise = new Promise(function (resolve) {
            if (!document || typeof document.createElement !== 'function') {
                resolve();
                return;
            }
            const selfScript = document.querySelector('script[src*="js/chat.js"]');
            const datasetSrc = selfScript && selfScript.src
                ? selfScript.src.replace(/js\/chat\.js/, 'js/bot-dataset.js')
                : resolveSiteUrl('/js/bot-dataset.js');

            const s = document.createElement('script');
            s.src = datasetSrc;
            s.async = true;
            s.onload = function () { resolve(); };
            s.onerror = function () { resolve(); };
            document.head.appendChild(s);
        });
        return datasetPromise;
    }

    function boot() {
        if (bound) return;
        bound = true;
        ensureDataset();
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
        let processingEl = null;

        const slmState = {
            persona: '',
            visited: [],
            lastNext: ['FAQ_TIERS', 'PILLAR_01_PAYROLL'],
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
            if (event.target.closest && event.target.closest('[data-open-chat]')) return;
            setOpen(false);
            launcher.focus({ preventScroll: true });
        });

        function scrollDown() {
            log.scrollTop = log.scrollHeight;
        }

        // Renders markdown inline [Label](/path) AND bare /route tokens as plain inline text links (zero boxes).
        function linkifyInline(text, container) {
            const pattern = /\[([^\]]+)\]\(((?:\/[a-z0-9-]+(?:#[a-z0-9-]+)?)|https?:\/\/[^\s)]+)\)|(\/(?:free-hr-audit|emplostart|what-we-do|why-emplowise|what-we-are-building|what-we-are|contact|docs|faq|terms|privacy|pitch-deck)(?:#[a-z0-9-]+)?)/g;
            let last = 0;
            let match = pattern.exec(text);

            while (match !== null) {
                if (match.index > last) {
                    container.appendChild(document.createTextNode(text.slice(last, match.index)));
                }
                const link = document.createElement('a');
                if (match[1] && match[2]) {
                    link.href = resolveSiteUrl(match[2]);
                    link.textContent = match[1];
                } else {
                    link.href = resolveSiteUrl(match[3]);
                    link.textContent = friendlyLabel(match[3], match[3]);
                }
                link.className = 'chat-inline-link';
                container.appendChild(link);
                last = match.index + match[0].length;
                match = pattern.exec(text);
            }

            if (last < text.length) {
                container.appendChild(document.createTextNode(text.slice(last)));
            }
        }

        function append(role, text) {
            const bubble = document.createElement('div');
            bubble.className = 'msg' + (role === 'user' ? ' msg--user' : '');
            if (role === 'assistant') {
                linkifyInline(String(text || ''), bubble);
            } else {
                bubble.textContent = text;
            }
            log.appendChild(bubble);
            scrollDown();
            return bubble;
        }

        function renderSuggestions(items) {
            if (!suggestionsEl) return;
            suggestionsEl.replaceChildren();
            (items || []).slice(0, 3).forEach(function (item) {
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

        const GROQ_KEY_STORAGE = 'emplowise:groq_key';
        const GROQ_ON_STORAGE = 'emplowise:groq_enabled';
        const aiToggleBtn = document.getElementById('chat-ai-toggle');
        const aiLabelEl = document.getElementById('chat-ai-label');
        const modeStatusEl = document.getElementById('chat-mode-status');
        const keyBtn = document.getElementById('chat-key-btn');
        const keyDrawer = document.getElementById('chat-key-drawer');
        const keyInput = document.getElementById('chat-groq-key');
        const keySaveBtn = document.getElementById('chat-key-save');
        const keyClearBtn = document.getElementById('chat-key-clear');

        function getGroqState() {
            try {
                const key = (window.localStorage.getItem(GROQ_KEY_STORAGE) || '').trim();
                const enabled = window.localStorage.getItem(GROQ_ON_STORAGE) === '1';
                return { key: key, enabled: enabled };
            } catch (e) {
                return { key: '', enabled: false };
            }
        }

        function syncGroqUi() {
            const st = getGroqState();
            const active = st.enabled && Boolean(st.key);
            if (aiToggleBtn) {
                aiToggleBtn.classList.toggle('is-on', active);
                aiToggleBtn.setAttribute('aria-pressed', active ? 'true' : 'false');
            }
            if (aiLabelEl) aiLabelEl.textContent = active ? 'AI On (Groq Free Engine Active)' : 'AI Off (Local Pillar Engine Active)';
            if (modeStatusEl) {
                const linesCount = getMaxReplyLines();
                modeStatusEl.textContent = active
                    ? ('GROQ AI · ' + linesCount + ' LINE CLARITY')
                    : ('PILLAR ENGINE · ' + linesCount + ' LINE CLARITY');
            }
            const maxLinesEl = document.getElementById('chat-max-lines');
            if (maxLinesEl) maxLinesEl.value = String(getMaxReplyLines());
            if (keyInput && st.key && !keyInput.value) {
                keyInput.value = st.key;
            }
        }

        const tabConverse = document.getElementById('chat-tab-converse');
        const tabSettings = document.getElementById('chat-tab-settings');
        const viewConverse = document.getElementById('chat-view-converse');
        const viewSettings = document.getElementById('chat-view-settings');

        function switchChatTab(target) {
            const isSettings = target === 'settings';
            if (tabConverse) {
                tabConverse.classList.toggle('is-active', !isSettings);
                tabConverse.setAttribute('aria-selected', !isSettings ? 'true' : 'false');
            }
            if (tabSettings) {
                tabSettings.classList.toggle('is-active', isSettings);
                tabSettings.setAttribute('aria-selected', isSettings ? 'true' : 'false');
            }
            if (viewConverse) viewConverse.hidden = isSettings;
            if (viewSettings) viewSettings.hidden = !isSettings;
        }

        if (tabConverse) tabConverse.addEventListener('click', function () { switchChatTab('converse'); });
        if (tabSettings) tabSettings.addEventListener('click', function () { switchChatTab('settings'); });

        const pillarFocusEl = document.getElementById('chat-pillar-focus');
        if (pillarFocusEl) {
            try {
                const savedPillar = window.localStorage.getItem('emplobot_pillar_focus') || 'all';
                pillarFocusEl.value = savedPillar;
            } catch (_e) {}
            pillarFocusEl.addEventListener('change', function () {
                const val = pillarFocusEl.value || 'all';
                try { window.localStorage.setItem('emplobot_pillar_focus', val); } catch (_e) {}
                if (val !== 'all') {
                    renderSuggestions(localSuggestions(val === 'recruitment' ? 'services' : val));
                }
            });
        }

        const maxLinesSelect = document.getElementById('chat-max-lines');
        if (maxLinesSelect) {
            maxLinesSelect.addEventListener('change', function () {
                const v = Math.min(4, Math.max(2, parseInt(maxLinesSelect.value, 10) || 2));
                try { window.localStorage.setItem('emplobot_max_lines', String(v)); } catch (_e) {}
                syncGroqUi();
            });
        }

        if (keyBtn && keyDrawer) {
            keyBtn.addEventListener('click', function () {
                const opening = keyDrawer.hidden;
                keyDrawer.hidden = !opening;
                keyBtn.setAttribute('aria-expanded', opening ? 'true' : 'false');
                if (opening && keyInput) keyInput.focus();
            });
        }

        if (keySaveBtn && keyInput) {
            keySaveBtn.addEventListener('click', function () {
                const val = keyInput.value.trim();
                try {
                    if (val) {
                        window.localStorage.setItem(GROQ_KEY_STORAGE, val);
                        window.localStorage.setItem(GROQ_ON_STORAGE, '1');
                        if (keyDrawer) keyDrawer.hidden = true;
                        if (keyBtn) keyBtn.setAttribute('aria-expanded', 'false');
                    }
                } catch (e) { /* ignore */ }
                syncGroqUi();
            });
        }

        if (keyClearBtn && keyInput) {
            keyClearBtn.addEventListener('click', function () {
                keyInput.value = '';
                try {
                    window.localStorage.removeItem(GROQ_KEY_STORAGE);
                    window.localStorage.setItem(GROQ_ON_STORAGE, '0');
                } catch (e) { /* ignore */ }
                syncGroqUi();
            });
        }

        if (aiToggleBtn) {
            aiToggleBtn.addEventListener('click', function () {
                const st = getGroqState();
                if (!st.enabled && !st.key) {
                    if (keyDrawer) keyDrawer.hidden = false;
                    if (keyBtn) keyBtn.setAttribute('aria-expanded', 'true');
                    if (keyInput) keyInput.focus();
                    return;
                }
                try {
                    window.localStorage.setItem(GROQ_ON_STORAGE, st.enabled ? '0' : '1');
                } catch (e) { /* ignore */ }
                syncGroqUi();
            });
        }

        syncGroqUi();

        function updateSlmSession(node, rawText) {
            if (node) {
                if (node.id === 'ROUTE_CEO_MENU') slmState.persona = 'CEO';
                else if (node.id === 'ROUTE_MGR_MENU') slmState.persona = 'HR_Ops_Manager';
                else if (node.id === 'ROUTE_EMP_MENU') slmState.persona = 'Employee';

                if (slmState.visited.indexOf(node.id) === -1) {
                    slmState.visited.push(node.id);
                }
                slmState.lastNext = Array.isArray(node.next) ? node.next : [];
            }
            if (rawText) {
                slmState.recent.push({
                    text: String(rawText).toLowerCase().trim().replace(/\s+/g, ' '),
                    ts: Date.now()
                });
                slmState.recent = slmState.recent.slice(-6);
            }
        }

        function deliverProcessed(message, explicitNodeId) {
            const processed = processQuery(message, slmState, explicitNodeId);
            updateSlmSession(processed.node, explicitNodeId ? '' : message);
            previousIntent = localIntent(message, previousIntent);
            append('assistant', processed.text);
            renderSuggestions((processed.next && processed.next.length) ? processed.next : localSuggestions(previousIntent).slice(0, 2));
            history.push({ role: 'user', content: message });
            history.push({ role: 'assistant', content: processed.text });
            history = history.slice(-8);
        }

        function showProcessing() {
            if (processingEl) return;
            processingEl = document.createElement('div');
            processingEl.className = 'msg msg--processing';
            processingEl.setAttribute('aria-live', 'polite');
            const dot = document.createElement('i');
            dot.setAttribute('aria-hidden', 'true');
            const label = document.createElement('span');
            label.textContent = 'Processing query…';
            processingEl.appendChild(dot);
            processingEl.appendChild(label);
            log.appendChild(processingEl);
            scrollDown();
        }

        function hideProcessing() {
            if (!processingEl) return;
            processingEl.remove();
            processingEl = null;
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
                append('assistant', 'Please keep your query under 800 characters.');
                return;
            }

            if (!raw && !explicitNodeId) {
                deliverProcessed('', 'FAIL_EMPTY_OR_GARBAGE');
                return;
            }

            append('user', raw || explicitNodeId);
            input.value = '';
            showProcessing();
            setBusy(true);

            const runQueryProcessor = function () {
                const delay = reducedMotion ? 0 : Math.min(340, Math.max(160, raw.length * 6));
                Promise.all([
                    ensureDataset(),
                    new Promise(function (r) { window.setTimeout(r, delay); })
                ]).then(function () {
                    hideProcessing();
                    deliverProcessed(raw, explicitNodeId);
                    setBusy(false);
                    input.focus();
                });
            };

            // If user toggled AI On with a saved browser Groq key, call Groq grounded on the dataset.
            const groqState = getGroqState();
            if (!explicitNodeId && groqState.enabled && groqState.key) {
                ensureDataset().then(function () {
                    const localMatch = processQuery(raw, slmState, null);
                    const contextNode = localMatch && localMatch.node ? localMatch.node : null;
                    const contextText = contextNode
                        ? (contextNode.title + ': ' + contextNode.answer + ' Link: ' + (contextNode.url || '/'))
                        : (localMatch ? localMatch.text : '');
                    return fetch('https://api.groq.com/openai/v1/chat/completions', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': 'Bearer ' + groqState.key
                        },
                        body: JSON.stringify({
                            model: 'llama-3.1-8b-instant',
                            temperature: 0.2,
                            max_tokens: 85,
                            messages: [
                                {
                                    role: 'system',
                                    content: 'You are Emplobot for Emplowise HR Services (Karachi). Reply in 1 to 2 short plain sentences under 26 words total. Use ONLY the verified context below. Include the markdown link [Label](/path) when provided.'
                                },
                                {
                                    role: 'user',
                                    content: 'Context: ' + contextText + '\nQuestion: ' + raw
                                }
                            ]
                        })
                    })
                    .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                    .then(function (res) {
                        hideProcessing();
                        const aiReply = res.ok && res.data && res.data.choices && res.data.choices[0] && res.data.choices[0].message
                            ? String(res.data.choices[0].message.content || '').trim()
                            : '';
                        if (aiReply) {
                            append('assistant', aiReply);
                            renderSuggestions(localSuggestions(localIntent(raw)).slice(0, 2));
                        } else {
                            deliverProcessed(raw, null);
                        }
                    })
                    .catch(function () {
                        hideProcessing();
                        deliverProcessed(raw, null);
                    })
                    .finally(function () {
                        setBusy(false);
                        input.focus();
                    });
                });
                return;
            }

            if (!endpoint || explicitNodeId) {
                runQueryProcessor();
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
                        hideProcessing();
                        if (result.status === 429) {
                            append('assistant', 'Too many requests at once. Try again shortly.');
                        } else if (result.status === 419) {
                            append('assistant', 'Session expired. Reload the page and retry.');
                        } else {
                            deliverProcessed(raw, null);
                        }
                        return;
                    }

                    if (result.body.session_id) {
                        sessionId = result.body.session_id;
                        writeSession(sessionId);
                    }

                    if (result.body.source === 'fallback') {
                        ensureDataset().then(function () {
                            hideProcessing();
                            deliverProcessed(raw, null);
                        });
                        return;
                    }

                    hideProcessing();
                    previousIntent = result.body.intent || localIntent(raw);
                    append('assistant', condenseAnswer(result.body.reply || localReply(raw)));
                    renderSuggestions((result.body.suggestions || localSuggestions(previousIntent)).slice(0, 2));
                    history.push({ role: 'user', content: raw });
                    history.push({ role: 'assistant', content: result.body.reply || '' });
                    history = history.slice(-8);
                })
                .catch(function () {
                    return ensureDataset().then(function () {
                        hideProcessing();
                        deliverProcessed(raw, null);
                    });
                })
                .finally(function () {
                    if (sending) {
                        setBusy(false);
                        input.focus();
                    }
                });
        }

        // Seed minimal starter prompts (max 3 ultra-small chips before first query).
        renderSuggestions(LOCAL_SUGGESTIONS.general);

        form.addEventListener('submit', function (event) {
            event.preventDefault();
            sendMessage(input.value, null);
        });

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
                log.replaceChildren();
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
                slmState.lastNext = ['FAQ_TIERS', 'PILLAR_01_PAYROLL'];
                slmState.recent = [];
                writeSession('');
                renderSuggestions(LOCAL_SUGGESTIONS.general);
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
