<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Str;
use RuntimeException;

/**
 * The Emplowise assistant. Strictly grounded on confirmed FAQ, documentation,
 * and Emplowise leadership/staff expertise. Uses Groq free-tier inference first
 * (with optional Alibaba Cloud fallback) and a translation layer for Urdu /
 * Roman Urdu queries, falling back cleanly to deterministic local rules.
 */
final class EmplowiseAssistant
{
    public function __construct(
        private readonly AlibabaCloudClient $alibaba,
        private readonly GroqClient $groq,
    ) {}

    /**
     * @param  array<int, array{role: string, content: string}>  $history
     * @return array{reply: string, intent: string, model: string, source: string, suggestions: array<int, array{label: string, query: string}>}
     */
    public function reply(string $message, array $history = [], string $previousIntent = ''): array
    {
        $translated = $this->translateInput($message);
        $intent = $this->detectIntent($translated['normalized'], $previousIntent);
        $suggestions = $this->suggestions($intent);

        $messages = [
            ['role' => 'system', 'content' => $this->systemPrompt($translated['lang'])],
            ...array_slice($history, -6),
            ['role' => 'user', 'content' => $message],
        ];

        if ($this->groq->configured()) {
            try {
                $result = $this->groq->chat($messages, 0.5, 320);

                return [
                    'reply' => $this->shorten($this->tidy($result['content'])),
                    'intent' => $intent,
                    'model' => $result['model'],
                    'source' => 'groq',
                    'suggestions' => $suggestions,
                ];
            } catch (RuntimeException) {
                // Fall through to Alibaba or deterministic local rules.
            }
        }

        if ($this->alibaba->configured()) {
            try {
                $result = $this->alibaba->chat($messages, 0.6, 320);

                return [
                    'reply' => $this->shorten($this->tidy($result['content'])),
                    'intent' => $intent,
                    'model' => $result['model'],
                    'source' => 'model',
                    'suggestions' => $suggestions,
                ];
            } catch (RuntimeException) {
                // Fall through to deterministic local rules.
            }
        }

        $fallback = $translated['lang'] === 'ur-roman'
            ? $this->fallbackReplyRomanUrdu($intent)
            : $this->fallbackReply($intent);

        return [
            'reply' => $this->shorten($fallback),
            'intent' => $intent,
            'model' => 'local-rules',
            'source' => 'fallback',
            'suggestions' => $suggestions,
        ];
    }

    /**
     * Translation & normalization layer: detects Urdu script or Roman Urdu
     * HR terms and maps them into canonical English intent tokens so scoring
     * works reliably across English, Roman Urdu, and Urdu queries.
     *
     * @return array{normalized: string, lang: string}
     */
    public function translateInput(string $message): array
    {
        $text = Str::lower(trim($message));
        $hasUrduScript = preg_match('/\p{Arabic}/u', $message) === 1;

        $romanDictionary = [
            'tankhwa' => 'salary payroll',
            'tankhwah' => 'salary payroll',
            'muash' => 'salary payroll',
            'chutti' => 'leave',
            'chutiyan' => 'leave',
            'hazri' => 'attendance',
            'mulazim' => 'employee',
            'mulazmeen' => 'employees',
            'qeemat' => 'pricing cost',
            'kitne paise' => 'how much price',
            'kitna kharcha' => 'how much cost',
            'kharcha' => 'cost',
            'mahana' => 'per month',
            'qanoon' => 'legal compliance',
            'qanooni' => 'legal compliance',
            'mashwara' => 'consultation audit',
            'muft' => 'free',
            'kaam' => 'services',
            'kya karte' => 'what do you do',
            'kaun hai' => 'who are you',
            'kon hai' => 'who are you',
            'kahan' => 'where location',
            'kahan ho' => 'where based',
            'rabta' => 'contact',
            'naukri' => 'job career',
            'rozgar' => 'career',
            'shuru' => 'start',
            'assalam o alaikum' => 'salam',
            'assalam' => 'salam',
        ];

        $matchedRoman = false;
        $expanded = $text;

        foreach ($romanDictionary as $term => $english) {
            if (str_contains($text, $term)) {
                $expanded .= ' '.$english;
                $matchedRoman = true;
            }
        }

        if ($hasUrduScript) {
            // Map high-frequency Urdu script HR terms to English intents.
            $urduScriptMap = [
                'تنخواہ' => 'salary payroll',
                'قیمت' => 'pricing cost',
                'فیس' => 'fee pricing',
                'چھٹی' => 'leave',
                'حاضری' => 'attendance',
                'نوکری' => 'job career',
                'پالیسی' => 'policy',
                'آڈٹ' => 'audit',
                'رابطہ' => 'contact',
                'سلام' => 'salam',
            ];
            foreach ($urduScriptMap as $u => $en) {
                if (str_contains($message, $u)) {
                    $expanded .= ' '.$en;
                }
            }
        }

        $lang = ($hasUrduScript || $matchedRoman) ? 'ur-roman' : 'en';

        return [
            'normalized' => $expanded,
            'lang' => $lang,
        ];
    }

    /**
     * Score every intent and take the best match.
     */
    public function detectIntent(string $message, string $previousIntent = ''): string
    {
        $text = Str::lower(trim($message));
        $words = preg_split('/\s+/', $text) ?: [];
        $wordCount = count(array_filter($words));

        $rules = [
            'thanks' => ['thanks', 'thank you', 'shukriya', 'bye', 'goodbye'],
            'pricing' => ['price', 'pricing', 'cost', 'pkr', 'package', 'packages', 'starter', 'business', 'enterprise', 'how much', 'budget', 'charge', 'quote', 'fee', 'per month'],
            'pending' => ['pending', 'tbd', 'not disclosed', 'not published', 'unclear', 'not confirmed'],
            'audit' => ['audit', 'free hr', 'free audit', 'book', 'meeting', 'talk to', 'sign up', 'onboard me', 'consultation', 'get started'],
            'emplostart' => ['emplostart', 'emplo start', 'career pivot', 'career change', 'career reimagination', 'market assessment', 'ats resume checker', 'student', 'internship', 'graduate', 'fresh grad', 'prompt library', '14 letters', 'linkedin'],
            'tools' => ['resume', 'cv', 'ats', 'interview', 'cover letter'],
            'payroll' => ['payroll', 'salary', 'tax', 'attendance', 'leave', 'onboarding', 'records', 'document'],
            'performance' => ['performance', 'review', 'appraisal', 'conflict', 'manager', 'kpi', 'okr'],
            'policy' => ['policy', 'policies', 'sop', 'compliance', 'legal', 'contract', 'labour', 'labor'],
            'services' => ['service', 'services', 'what do you do', 'what you do', 'recruit', 'hr support', 'offer'],
            'contact' => ['contact', 'email', 'phone', 'whatsapp', 'reach you', 'number', 'inbox', 'address', 'office'],
            'careers' => ['job', 'career', 'hiring me', 'apply', 'vacancy', 'open role'],
            'why' => ['why', 'different', 'better than', 'vs', 'instead of', 'in-house', 'in house'],
            'who' => ['who are you', 'who is', 'about you', 'about emplowise', 'what is emplowise', 'your team', 'founder', 'co-founder', 'ceo', 'company', 'abdul hadi', 'muhammad farooq', 'umama', 'muhammad ali'],
            'where' => ['where', 'location', 'based', 'city', 'onsite', 'on-site', 'pakistan', 'remote', 'international'],
            'when' => ['when', 'timeline', 'how soon', 'start date', 'how long', 'duration', 'notice period'],
        ];

        if ($wordCount <= 5) {
            $rules['greeting'] = ['hi', 'hello', 'hey', 'salam', 'assalam', 'yo', 'sup'];
        }

        $scores = [];

        foreach ($rules as $intent => $phrases) {
            $score = 0.0;

            foreach ($phrases as $phrase) {
                $pattern = str_contains($phrase, ' ')
                    ? '/'.preg_quote($phrase, '/').'/'
                    : '/\b'.preg_quote($phrase, '/').'\b/';

                if (preg_match($pattern, $text) === 1) {
                    $score += str_contains($phrase, ' ') ? 2.0 : 1.0;
                }
            }

            if ($score > 0) {
                $scores[$intent] = $score;
            }
        }

        if ($previousIntent !== '' && isset($rules[$previousIntent])) {
            $scores[$previousIntent] = ($scores[$previousIntent] ?? 0) + ($wordCount <= 8 ? 0.9 : 0.4);
        }

        if ($scores === []) {
            return 'general';
        }

        arsort($scores);
        $intents = array_keys($scores);
        $top = $scores[$intents[0]];
        $second = count($intents) > 1 ? $scores[$intents[1]] : 0.0;

        if ($second > 0 && ($top - $second) < 0.5) {
            if ($previousIntent !== '' && isset($scores[$previousIntent]) && $scores[$previousIntent] === $top) {
                return $previousIntent;
            }

            return 'general';
        }

        return $intents[0];
    }

    /**
     * @return array<int, array{label: string, query: string}>
     */
    private function suggestions(string $intent): array
    {
        $groups = [
            'pricing' => [
                ['label' => 'What is included', 'query' => 'What is included in the packages?'],
                ['label' => 'Free audit', 'query' => 'How does the free HR audit work?'],
                ['label' => 'Services', 'query' => 'Which HR services do you run?'],
            ],
            'emplostart' => [
                ['label' => 'Six modules', 'query' => 'What is in the EmploStart?'],
                ['label' => 'ATS score', 'query' => 'How does the ATS score work?'],
                ['label' => 'Mock interview', 'query' => 'How does the mock interview tool work?'],
            ],
            'tools' => [
                ['label' => 'EmploStart', 'query' => 'What is in the EmploStart?'],
                ['label' => 'The 14 letters', 'query' => 'What are the 14 letters?'],
                ['label' => 'Profile help', 'query' => 'Can you help with my LinkedIn profile?'],
            ],
            'contact' => [
                ['label' => 'Free audit', 'query' => 'How do I book the free HR audit?'],
                ['label' => 'Where you are', 'query' => 'Where is Emplowise based?'],
                ['label' => 'Who you are', 'query' => 'Who is Emplowise?'],
            ],
            'careers' => [
                ['label' => 'EmploStart', 'query' => 'What free help do you offer career changers?'],
                ['label' => 'Services', 'query' => 'Which HR services do you run?'],
                ['label' => 'Free audit', 'query' => 'How does the free HR audit work?'],
            ],
        ];

        $fallback = [
            ['label' => 'Pricing', 'query' => 'What do the packages cost?'],
            ['label' => 'Services', 'query' => 'Which HR services do you run?'],
            ['label' => 'Free audit', 'query' => 'How does the free HR audit work?'],
        ];

        return $groups[$intent] ?? $fallback;
    }

    private function systemPrompt(string $lang = 'en'): string
    {
        $brand = config('emplowise.brand');
        $packages = collect(config('emplowise.packages'))
            ->map(fn (array $p): string => sprintf('%s: %s %s for %s', $p['name'], $p['price_display'], $p['period'], $p['capacity']))
            ->implode('; ');
        $services = collect(config('emplowise.services'))->pluck('name')->implode(', ');
        $pending = implode('; ', array_slice(config('emplowise.pending_inputs'), 0, 7));

        $teamFacts = collect(config('emplowise.copy.team.profiles'))
            ->map(fn (array $m): string => sprintf('%s (#%s, %s - %s): %s', $m['name'], $m['num'], $m['role'], $m['focus'], $m['bio']))
            ->implode(' | ');

        $faqFacts = collect(config('emplowise.faqs'))
            ->flatMap(fn (array $g): array => $g['items'] ?? [])
            ->take(12)
            ->map(fn (array $f): string => sprintf('Q: %s A: %s', $f['q'], $f['a']))
            ->implode(' | ');

        $langRule = $lang === 'ur-roman'
            ? 'TRANSLATION LAYER: The user wrote in Urdu or Roman Urdu. Reply clearly in friendly Roman Urdu (keep exact numbers, PKR amounts, and /free-hr-audit or /emplostart paths in English).'
            : 'LANGUAGE: Reply in crisp, plain English matching the user register.';

        return <<<PROMPT
You are the Emplowise assistant, grounded strictly on Emplowise FAQ, Brand Kit documentation, and staff expertise.

{$langRule}

HARD RULES
1. Use only the verified facts below. Never invent prices, clients, results, savings, package inclusions, or timelines.
2. Pricing is exact: Starter is PKR 40,000 per month (non-negotiable, up to 20 staff, includes 3 recruitments). Business is PKR 75,000 per month (non-negotiable, up to 50 staff, includes 5 to 7 recruitments). Custom scales from PKR 40,000 to PKR 120,000 per month via the /why-emplowise slider.
3. Inclusions, recruitment fees, payroll tax scope, legal coverage, and dedicated rep allocation are confirmed in writing after the free HR audit (/free-hr-audit).
4. Never promise legal outcomes, guaranteed productivity, or board authority.
5. Answer in 45 words or fewer, max 4 short lines. Plain text only: no markdown, no asterisks, no bullet lists.

VERIFIED BRAND & SERVICES
Brand: {$brand['legal_name']}. Positioning: {$brand['headline']}. Market: {$brand['market']}.
Packages: {$packages}.
Services: {$services}.
Method: Assess, Identify, Improve, Review.
EmploStart: Six free career modules at /emplostart (Career Pivot, Reimagination, Market Assessment, ATS Resume Checker, Interview Prep, Profile Builder).

STAFF EXPERTISE
{$teamFacts}

DOCUMENTED FAQs
{$faqFacts}

PENDING CONFIRMATIONS
{$pending}
PROMPT;
    }

    private function tidy(string $reply): string
    {
        $reply = str_replace(['**', '##', '#'], '', $reply);
        $reply = preg_replace('/[ \t]+/', ' ', $reply) ?? $reply;

        return trim($reply);
    }

    private function shorten(string $reply): string
    {
        $reply = trim(preg_replace('/\s+/', ' ', $reply) ?? $reply);
        $reply = str_replace(['*', '`'], '', $reply);

        if ($reply === '') {
            return 'Ask me about pricing, services, the free audit, or the EmploStart.';
        }

        preg_match_all('/[^.!?]+[.!?]+|[^.!?]+$/', $reply, $matches);
        $sentences = array_values(array_filter(
            array_map('trim', $matches[0] ?? []),
            static fn (string $s): bool => $s !== '',
        ));

        if ($sentences === []) {
            $sentences = [Str::limit($reply, 220)];
        }

        $lines = [];
        $length = 0;

        foreach ($sentences as $sentence) {
            if (count($lines) >= 4) {
                break;
            }
            if ($length + Str::length($sentence) > 260 && $lines !== []) {
                break;
            }
            $lines[] = $sentence;
            $length += Str::length($sentence) + 1;
        }

        if ($lines === []) {
            $lines = [Str::limit($reply, 220)];
        }

        return implode("\n", $lines);
    }

    private function fallbackReplyRomanUrdu(string $intent): string
    {
        return match ($intent) {
            'pricing' => "Starter package PKR 40,000 mahana hai (20 employees tak).\nBusiness PKR 75,000 mahana hai (50 tak) aur Enterprise custom hai.\nMukammal tafseel Free HR Audit ke baad likh kar confirm ki jati hai.",
            'audit' => "Free HR Audit shuru karne ka sab se behtar rasta hai.\n/free-hr-audit par form fill karein aur apna waqt muntakhib karein.\nHum payroll, performance aur policy gaps check kar ke plan dete hain.",
            'payroll' => "Payroll, chutti aur hazri, onboarding aur employee records humari confirmed services hain.\nTax aur disbursement scope Free HR Audit ke baad likh kar confirm hota hai.",
            'policy' => "HR policies, SOPs aur compliance coordination humari team sambhalti hai.\nLegal coverage aur terms Free HR Audit ke baad likh kar confirm kiye jate hain.",
            'who' => "Emplowise Pakistan ke startups aur SMEs ke liye remote HR team hai.\nFounder Abdul Hadi, Co-Founders Muhammad Farooq aur Umama Jamal, aur Coach Muhammad Ali team lead karte hain.",
            'greeting' => "Salam! Main Emplowise assistant hoon.\nAap pricing, HR services, Free HR Audit ya EmploStart ke bare mein pooch sakte hain.",
            default => $this->fallbackReply($intent),
        };
    }

    private function fallbackReply(string $intent): string
    {
        return match ($intent) {
            'pricing' => "Starter is PKR 40,000 a month (non-negotiable, up to 20 staff, 3 recruitments included).\nBusiness is PKR 75,000 a month (non-negotiable, up to 50 staff, 5-7 recruitments included).\nCustom runs from PKR 40,000 to PKR 120,000 via the slider on /why-emplowise.\nExact scope is confirmed in writing after the free HR audit.",
            'audit' => "The Free HR Audit is the front door.\nFill the form at /free-hr-audit and pick a morning, afternoon, or evening slot.\nWe map payroll, performance, and policy gaps before quoting anything.\nNo cost, no obligation.",
            'emplostart' => "EmploStart is a free method for structural unemployment, not a tool.\nIt starts with an ATS resume checker and runs six modules toward one of four routes: a job, a client, a new skill, or your own venture.\nAll free in the browser from /emplostart, no account needed.",
            'tools' => "The ATS tool scores your resume against a job description out of 100.\nThe profile builder rewrites weak headlines and bullets, and offers 14 ready prompts.\nEverything runs locally in your browser, and AI is off until you opt in.\nAll free from /emplostart.",
            'payroll' => "Payroll, leave and attendance, onboarding, and employee records are confirmed services.\nTax, statutory contributions, and disbursement scope are confirmed in writing after the free HR audit.\nSo we confirm those before work starts.",
            'performance' => "Performance support, conflict guidance, organisational assessments, and monthly HR reporting are confirmed.\nAssessment cadence is confirmed in writing after the free HR audit.\nThe review cycle stays yours, we run the structure.",
            'policy' => "Policies and SOPs, plus legal and compliance support, are confirmed services.\nWe coordinate compliance, we do not promise legal outcomes.\nJurisdiction coverage is confirmed in writing after the free HR audit.",
            'services' => "Three pillars hold fourteen confirmed services: Payroll, Performance Management, and Policy Making.\nScope runs from recruitment and onboarding to payroll, compliance, performance, records, reporting, and a dedicated HR rep.\nAll of it is delivered remote.",
            'pending' => "Some details are confirmed in writing after the free HR audit: inclusions, recruitment fees, payroll tax scope, legal coverage, rep allocation, cadence, contract terms, and direct contact.\nWe list them as open rather than guessing.\nThe audit pins each one down.",
            'contact' => "The Free HR Audit form is the only verified contact channel right now.\nDirect phone and inbox are confirmed in writing after the free HR audit.\nUse /free-hr-audit and we reply from there.",
            'careers' => "Open roles are not published yet, so nothing is listed on this site.\nIf you want help getting hired, the EmploStart tools are free at /emplostart.",
            'why' => "We sit between informal help and a full enterprise HR department.\nConfirmed structure, published prices, and a named HR representative.\nEvery process you get is documented, not improvised.\nWe do not promise legal outcomes or invented savings.",
            'who' => "Emplowise HR Services does remote HR outsourcing for startups and SMEs in Pakistan.\nConsultants backed by specialist support, plus a dedicated HR representative.\nDirect access to your CEO or founder is part of the model.",
            'where' => "We are based in Pakistan and deliver fully remote.\nThere is no walk-in office in this build.\nInternational expansion is planned long term, not live yet.",
            'when' => "The method runs Assess, Identify, Improve, Review.\nReview means monthly reporting with a quarterly assessment.\nStart dates and contract length are confirmed in writing after the free HR audit.",
            'greeting' => "hey. I am the Emplowise assistant.\nAsk about packages, confirmed services, the free audit, or EmploStart.\nI keep it short and never invent numbers.",
            'thanks' => "Anytime.\nIf you want a real scope, the audit at /free-hr-audit is the next step.",
            default => "Emplowise runs remote HR for growing teams in Pakistan.\nAsk about pricing, services, the free audit, or EmploStart.\nIf it is not in our verified data, I point you to the free audit.",
        };
    }
}
