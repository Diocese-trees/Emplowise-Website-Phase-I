<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Emplowise Content Source of Truth
|--------------------------------------------------------------------------
|
| Every public sentence lives in this file. Edit only the text inside the
| quotes and leave the array keys alone. After editing, run:
|
|   php artisan emplowise:seo-audit
|   php artisan config:clear && php artisan config:cache
|
| Facts come from the Emplowise Brand Kit 2026 and the 2026 business brief.
| Where a detail still depends on the client's own records, the copy says it
| is confirmed in writing after the free HR audit. Nothing is invented.
|
*/

return [

    /*
    | === SEARCH SNIPPETS FOR EACH PAGE ===
    | Edit only the text inside quotes. Keep array keys unchanged.
    |
    | primary_keyword     the one phrase the page should rank for
    | secondary_keywords  two supporting phrases, all different per page
    | title               browser tab and search result headline (45 to 60 characters)
    | description         search result snippet (135 to 155 characters)
    | h1                  the main page heading
    | intro               the first paragraph, shown directly under the h1
    */
    'seo' => [

        // === PAGE: HOME ===
        'home' => [
            'primary_keyword' => 'remote HR services in Pakistan',
            'secondary_keywords' => ['HR outsourcing in Pakistan', 'managed HR services'],
            'title' => 'Remote HR Services in Pakistan, One Team | Emplowise',
            'description' => 'Remote HR services in Pakistan for startups and SMEs. Payroll, performance and policy on one monthly retainer from PKR 40,000. Book a free audit.',
            'h1' => 'Remote HR services in Pakistan, run by one accountable team.',
            'h1_accent' => 'one accountable team',
            'h2' => 'What our remote HR services in Pakistan cover.',
            'intro' => 'Emplowise runs remote HR services in Pakistan for startups and SMEs: payroll, performance and policy on one monthly retainer from PKR 40,000.',
        ],

        // === PAGE: WHAT WE ARE ===
        'what-we-are' => [
            'primary_keyword' => 'HR outsourcing company in Pakistan',
            'secondary_keywords' => ['outsourced HR support', 'dedicated HR representative'],
            'title' => 'HR Outsourcing Company in Pakistan, Named Team | Emplowise',
            'description' => 'Emplowise is an HR outsourcing company in Pakistan. Three named people install payroll, performance and policy structure, then run it remotely.',
            'h1' => 'An HR outsourcing company in Pakistan that answers directly.',
            'h1_accent' => 'that answers directly',
            'h2' => 'How an HR outsourcing company in Pakistan delivers.',
            'intro' => 'Emplowise is an HR outsourcing company in Pakistan for startups and SMEs. A named team installs payroll, performance and policy, then runs it remotely.',
        ],

        // === PAGE: WHAT WE DO ===
        'what-we-do' => [
            'primary_keyword' => 'HR operations outsourcing',
            'secondary_keywords' => ['payroll and compliance services', 'HR process management'],
            'title' => 'HR Operations Outsourcing for Teams in Pakistan | Emplowise',
            'description' => 'HR operations outsourcing in Pakistan across payroll, performance and policy. Fourteen confirmed services, one four-stage method, remote delivery.',
            'h1' => 'HR operations outsourcing across three confirmed pillars.',
            'h1_accent' => 'three confirmed pillars',
            'h2' => 'Fourteen services inside HR operations outsourcing.',
            'intro' => 'Emplowise provides HR operations outsourcing across payroll, performance and policy: fourteen confirmed services, one four-stage method, from PKR 40,000 a month.',
        ],

        // === PAGE: WHY EMPLOWISE ===
        'why-emplowise' => [
            'primary_keyword' => 'why Emplowise',
            'secondary_keywords' => ['remote HR partner in Pakistan', 'HR outsourcing pricing in Pakistan'],
            'title' => 'Why Emplowise Publishes HR Pricing in Pakistan | Emplowise',
            'description' => 'Why Emplowise: remote HR for growing teams in Pakistan with pricing on the page. Starter PKR 40,000, Business PKR 75,000, Enterprise custom, audit first.',
            'h1' => 'Why Emplowise is the remote HR partner for growing teams.',
            'h1_accent' => 'the remote HR partner',
            'h2' => 'Why Emplowise publishes HR pricing by headcount.',
            'intro' => 'Why Emplowise publishes HR outsourcing pricing in Pakistan by headcount: PKR 40,000 a month to 20 staff, PKR 75,000 to 50, and a custom quote above that.',
        ],

        // === PAGE: EMPLOSTART ===
        'emplostart' => [
            'primary_keyword' => 'free ATS resume checker',
            'secondary_keywords' => ['career pivot planning', 'mock interview practice'],
            'title' => 'Free ATS resume checker and career method | Emplowise',
            'description' => 'EmploStart is a free method against structural unemployment: a free ATS resume checker, then a route to a job, a client, a skill or a venture.',
            'h1' => 'A free ATS resume checker, and the mindset behind it.',
            'h1_accent' => 'free ATS resume checker',
            'h2' => 'The free ATS resume checker is one step, not the method.',
            'intro' => 'Structural unemployment happens when a role disappears faster than you can retrain. EmploStart is a free method for that moment: a free ATS resume checker opens it, then four routes out.',
        ],

        // === PAGE: FAQ ===
        'faq' => [
            'primary_keyword' => 'HR outsourcing questions',
            'secondary_keywords' => ['Emplowise pricing answers', 'HR scope questions'],
            'title' => 'HR Outsourcing Questions, Answered With Facts | Emplowise',
            'description' => 'Twenty-one answers to HR outsourcing questions in Pakistan: pricing from PKR 40,000, what a retainer includes, the free audit and the EmploStart method.',
            'h1' => 'HR outsourcing questions answered with confirmed facts.',
            'h1_accent' => 'with confirmed facts',
            'h2' => 'HR outsourcing questions',
            'intro' => 'These HR outsourcing questions get confirmed facts only: prices in PKR, scope confirmed in writing after the audit, and no claim we have not verified.',
        ],

        // === PAGE: FREE HR AUDIT ===
        'free-hr-audit' => [
            'primary_keyword' => 'free HR audit in Pakistan',
            'secondary_keywords' => ['HR gap assessment', 'HR diagnostic review'],
            'title' => 'Free HR Audit in Pakistan, Written Gap List | Emplowise',
            'description' => 'Book a free HR audit in Pakistan. Four minutes to share headcount, payroll, performance and policy pain points, then a prioritised written gap list.',
            'h1' => 'A free HR audit in Pakistan, booked in four minutes.',
            'h1_accent' => 'booked in four minutes',
            'h2' => 'Your free HR audit in Pakistan: next steps.',
            'intro' => 'Emplowise offers a free HR audit in Pakistan: four minutes of questions on headcount, payroll, performance and policy, then a prioritised written gap list at no cost.',
        ],

        // === PAGE: CONTACT ===
        'contact' => [
            'primary_keyword' => 'contact Emplowise',
            'secondary_keywords' => ['Emplowise contact details', 'remote HR support contact'],
            'title' => 'Contact Emplowise About Remote HR in Pakistan | Emplowise',
            'description' => 'Contact Emplowise for remote HR in Pakistan. Email the team, book the free HR audit, or ask ChatGPT, Claude, Gemini or Perplexity about us.',
            'h1' => 'Contact Emplowise without a maze of forms.',
            'h1_accent' => 'without a maze of forms',
            'h2' => 'Contact Emplowise through the channel you prefer.',
            'intro' => 'Contact Emplowise for remote HR in Pakistan by email at hello@emplowise.com, by booking the free HR audit, or through a prefilled ChatGPT, Claude, Gemini or Perplexity prompt.',
        ],

        // === PAGE: TEAM ===
        'team' => [
            'primary_keyword' => 'Emplowise team',
            'secondary_keywords' => ['remote HR leadership team', 'Emplowise founders and coach'],
            'title' => 'Meet the Emplowise team behind remote HR | Emplowise',
            'description' => 'Meet the Emplowise team behind remote HR in Pakistan: founder Abdul Hadi, co-founders Muhammad Farooq and Umama Jamal, plus coach Muhammad Ali.',
            'h1' => 'The Emplowise team that runs your people operations.',
            'h1_accent' => 'Emplowise team',
            'h2' => 'How the Emplowise team splits the work.',
            'intro' => 'The Emplowise team runs remote HR for startups and SMEs in Pakistan, led by founder Abdul Hadi, co-founders Muhammad Farooq and Umama Jamal, and coach Muhammad Ali.',
        ],

        // === PAGE: WHAT WE ARE BUILDING (Custom AI ERPs) ===
        'what-we-are-building' => [
            'primary_keyword' => 'custom AI ERP',
            'secondary_keywords' => ['affordable AI ERP for SMEs', 'SME operations automation'],
            'title' => 'Custom AI ERP for SMEs Without Breaking the Bank | Emplowise',
            'description' => 'Affordable custom AI ERP systems for growing businesses: payroll, attendance, approvals, and HR workflows built for your team without enterprise cost.',
            'h1' => 'Custom AI ERP systems built for your business, not enterprise budgets.',
            'h1_accent' => 'Custom AI ERP',
            'h2' => 'What a custom AI ERP replaces inside your daily operations.',
            'intro' => 'Our custom AI ERP builds automate payroll, leave approvals, and team tracking for SMEs without breaking the bank on bloated enterprise licences.',
        ],

        // === PAGE: TERMS ===
        'terms' => [
            'primary_keyword' => 'Emplowise terms of service',
            'secondary_keywords' => ['remote HR service terms', 'HR retainer agreement Pakistan'],
            'title' => 'Emplowise Terms of Service for HR Retainers | Emplowise',
            'description' => 'The terms covering the Emplowise website, the free HR audit and monthly remote HR retainers. Plain language, Pakistan law, scope confirmed in writing.',
            'h1' => 'Emplowise terms of service, written to be read.',
            'h1_accent' => 'written to be read',
            'h2' => 'Emplowise terms of service',
            'intro' => 'These Emplowise terms of service cover this website, the free HR audit and any monthly retainer. Where a signed scope differs, that document wins.',
        ],

        // === PAGE: PRIVACY ===
        'privacy' => [
            'primary_keyword' => 'Emplowise privacy policy',
            'secondary_keywords' => ['HR audit data privacy', 'cookie policy Pakistan'],
            'title' => 'Emplowise Privacy Policy and Cookie Choices | Emplowise',
            'description' => 'How the Emplowise privacy policy works: what we collect, cookies and local storage, processors, retention, and how to access or delete your data.',
            'h1' => 'The Emplowise privacy policy, in plain language.',
            'h1_accent' => 'in plain language',
            'h2' => 'Emplowise privacy policy',
            'intro' => 'This Emplowise privacy policy explains what we collect when you browse, book a free HR audit or email us, and the choices you have.',
        ],

        // === PAGE: COMPANY PROFILE (showcase) ===
        'company-profile' => [
            'primary_keyword' => 'remote HR company profile',
            'secondary_keywords' => ['Emplowise company document', 'HR service provider profile'],
            'title' => 'Remote HR Company Profile: The 2026 Edition | Emplowise',
            'description' => 'The Emplowise remote HR company profile in one document: who we serve, the four-stage method, fourteen services, published retainers and the named team.',
            'h1' => 'A remote HR company profile written for buyers, not archives.',
            'h1_accent' => 'written for buyers',
            'h2' => 'What this remote HR company profile includes.',
            'intro' => 'The Emplowise remote HR company profile is one 2026 document: who we serve, the four-stage method, published retainers from PKR 40,000, and the named team.',
        ],

        // === PAGE: PORTFOLIO (showcase) ===
        'portfolio' => [
            'primary_keyword' => 'remote HR portfolio',
            'secondary_keywords' => ['shipped HR platform work', 'Emplowise work evidence'],
            'title' => 'Remote HR Portfolio of Shipped Work, Repo Proof | Emplowise',
            'description' => 'A remote HR portfolio listing only shipped work: the platform, the career toolkit, the audit wizard and the brand system, each with repo proof.',
            'h1' => 'A remote HR portfolio that lists shipped work only.',
            'h1_accent' => 'shipped work only',
            'h2' => 'What this remote HR portfolio documents.',
            'intro' => 'This remote HR portfolio documents four shipped artifacts and the standard a client case study must meet. Emplowise has no published case studies yet, and invents none.',
        ],

        // === PAGE: DOCS HUB ===
        'docs' => [
            'primary_keyword' => 'Emplowise documentation',
            'secondary_keywords' => ['brand kit downloads', 'company profile document'],
            'title' => 'Emplowise Documentation, Downloads and Editions | Emplowise',
            'description' => 'Every Emplowise document in one place: brand kit, company profile, portfolio, pitch deck and engineering notes, with live editions and editable downloads.',
            'h1' => 'Emplowise documentation, with live editions and editable downloads.',
            'h1_accent' => 'Emplowise documentation',
            'h2' => 'Emplowise documentation index',
            'intro' => 'Emplowise documentation in one place: every public document with its current edition, downloadable and editable, each carrying a version stamp.',
        ],

        // === PAGE: PITCH DECK (showcase) ===
        'pitch-deck' => [
            'primary_keyword' => 'Emplowise pitch deck',
            'secondary_keywords' => ['remote HR slide deck', 'HR service pitch slides'],
            'title' => 'Emplowise Pitch Deck: Eight Slides, One Question | Emplowise',
            'description' => 'The Emplowise pitch deck in eight slides: product, problem, method, pricing, market wedge, go-to-market, shipped proof and roadmap. Shareable by link.',
            'h1' => 'The Emplowise pitch deck, eight slides, one question each.',
            'h1_accent' => 'eight slides',
            'h2' => 'What the Emplowise pitch deck answers.',
            'intro' => 'The Emplowise pitch deck as a slide-by-slide page: one buyer question per slide, unresolved numbers in the speaker notes, shareable by direct link.',
        ],
    ],

    'brand' => [
        'name' => 'Emplowise',
        'legal_name' => 'Emplowise HR Services',
        'essence' => 'Senior HR, without the senior hire.',
        'headline' => 'Remote HR Solutions for Growing Businesses',
        'subheadline' => 'Professional remote HR support for growing businesses.',
        'description' => 'Remote HR for teams of 5 to 100 in Pakistan. Payroll, performance, and policy on one published monthly retainer.',
        'category' => 'HR outsourcing and managed HR services',
        'market' => 'Pakistan',
        'expansion' => 'International expansion planned long term',
        'audience' => 'Startups, SMEs, and emerging talent',
        'delivery' => [
            'Remote HR support',
            'HR consultants backed by specialist support',
            'A dedicated HR representative',
            'Direct access to the client CEO or founder',
        ],
        'contact_note' => 'The Free HR Audit form is the only verified contact channel in this build. Direct phone and inbox details are confirmed in writing after your Free HR Audit.',
    ],

    /*
    | Public URL of the standalone EmploStart app. The launcher page links out
    | to it; override with EMPLOSTART_URL once the product repo is deployed.
    */
    'emplostart_url' => env('EMPLOSTART_URL', 'https://diocese-trees.github.io/EmploStart/'),

    /*
    | EmploStart is a standalone, permanently free utility. The pledge is
    | voluntary alignment, never a claim of UN endorsement or certification.
    */
    'fair_jobs_pledge' => [
        'kicker' => 'Fair jobs, fair wages',
        'heading' => 'Free because the HR work funds it.',
        'body' => 'EmploStart is a free public method. Emplowise remote HR services fund it, so there is no account, payment, or advertising inside it.',
        'points' => [
            ['label' => 'SDG 4', 'text' => 'Quality education: free career learning for anyone with a browser.'],
            ['label' => 'SDG 8', 'text' => 'Decent work and economic growth: better-prepared candidates and clearer hiring.'],
            ['label' => 'SDG 10', 'text' => 'Reduced inequalities: the same method whether or not you can pay for coaching.'],
            ['label' => 'Generations', 'text' => 'Built for career pivoters, returners, and first-job candidates of every age.'],
            ['label' => 'Fair wages', 'text' => 'A voluntary pledge: no fabricated salary data, no pay-to-rank, and transparent benchmarking guidance.'],
        ],
        'disclaimer' => 'Voluntary alignment only. This is not a UN endorsement, certification, or partnership.',
    ],

    /*
    | The six utility modules, all shipped in the standalone EmploStart app.
    */
    'emplostart_modules' => [
        ['id' => 'pivot', 'num' => '01', 'title' => 'Career Pivot Planner', 'desc' => 'Transferable skills, priority gaps, bridge roles, and a 30-60-90 day plan.', 'status' => 'Live'],
        ['id' => 'reimagine', 'num' => '02', 'title' => 'Career Reimagination Lab', 'desc' => 'Three direction archetypes, each with a concrete validation experiment.', 'status' => 'Live'],
        ['id' => 'market', 'num' => '03', 'title' => 'Market Assessment', 'desc' => 'Role readiness, evidence gaps, and fair-wage negotiation readiness.', 'status' => 'Live'],
        ['id' => 'ats', 'num' => '04', 'title' => 'ATS Resume Analyzer', 'desc' => 'Score a resume against a posting, out of 100, with a fix list.', 'status' => 'Live'],
        ['id' => 'interview', 'num' => '05', 'title' => 'Interview Prep', 'desc' => 'Role and level questions with structured feedback and a model answer.', 'status' => 'Live'],
        ['id' => 'profile', 'num' => '06', 'title' => 'Profile Builder', 'desc' => 'Headline, summary, bullets, an ATS resume, and the 14 letters.', 'status' => 'Live'],
    ],

    'mission' => [
        'statement' => 'Everyone knows who owns what.',
        'body' => 'Emplowise exists so growing teams stop treating HR as paperwork that happens after the real work. We run the structure behind people operations, remotely, so founders keep momentum and employees get clarity.',
        'origin' => 'Emplowise started after its founder saw the cost of outsourced HR while building an earlier startup: informal HR on one side, enterprise consultancies on the other. Emplowise sits in between.',
    ],

    'values' => [
        [
            'title' => 'Clear ownership (Ordo)',
            'text' => 'Everyone knows who owns what. Every people decision, approval line, and handover sits in writing with CEO-direct clarity.',
        ],
        [
            'title' => 'Repeatable cadence (Disciplina)',
            'text' => 'Attendance cut-offs, payroll runs, and performance check-ins run on fixed dates rather than founder memory or WhatsApp chasing.',
        ],
        [
            'title' => 'Calm under pressure (Gravitas)',
            'text' => 'When conditions turn rough or staff friction rises, written contingency plans and calm documented steps keep operations steady.',
        ],
        [
            'title' => 'Fairness in writing (Aequitas)',
            'text' => 'Clear scope, clear expectations, and fair exit rules protect both the business and every employee, with zero invented promises.',
        ],
    ],

    'positioning' => [
        'startups' => [
            'title' => 'For startups',
            'text' => 'You are hiring faster than you are documenting. Emplowise installs the minimum HR stack: contracts, policies, onboarding, payroll rhythm, and someone your team can ask.',
        ],
        'smes' => [
            'title' => 'For SMEs',
            'text' => 'People operations that grew by accident. Emplowise audits the gaps, then runs attendance, payroll inputs, performance cycles and reporting on a fixed retainer.',
        ],
        'talent' => [
            'title' => 'For career pivoters',
            'text' => 'Career pivoters and early-career candidates get the same method, free: six modules for a job, a client, a new skill or a venture of their own.',
        ],
    ],

    /*
    | Three pillar showcase. Pillar grouping and the automation layer are
    | proposed packaging. Individual capabilities are confirmed services.
    */
    'pillars' => [
        [
            'slug' => 'payroll',
            'number' => '01',
            'name' => 'Hiring, Attendance & Payroll Basics',
            'kicker' => 'Pillar 01 · Everyday operations',
            'summary' => 'Stop chasing WhatsApp attendance screenshots and late contracts. Salaries, leave balances, onboarding, and staff records run on one reliable calendar.',
            'automation' => [
                'We verify attendance, unpaid leave, and salary adjustments before payday so staff are paid accurately and on time.',
                'Leave balances and late rules update on one approved tracker instead of founder memory.',
                'Offer letters, NDAs, confirmations, and exit clearances ship from clean templates ready for Pakistan SMEs.',
            ],
            'table' => [
                ['service' => 'Monthly salary & payroll runs', 'practice' => 'Collect attendance inputs, overtime, and deductions to produce accurate monthly payroll sheets.', 'deliverable' => 'Monthly payroll sheet & payslips'],
                ['service' => 'Attendance & leave tracking', 'practice' => 'Track who is present, late, or on leave without chasing group chats.', 'deliverable' => 'Shared leave & attendance log'],
                ['service' => 'Smooth new-hire onboarding', 'practice' => 'Issue offer letters, collect CNIC/bank docs, and run day-one checklists.', 'deliverable' => 'Signed onboarding file'],
                ['service' => 'Clean staff files & records', 'practice' => 'Keep contracts, warnings, appraisals, and exit papers organised in one digital register.', 'deliverable' => 'Indexed employee dossier'],
                ['service' => 'Full hiring & candidate shortlisting', 'practice' => 'Write clear job posts, screen CVs, and shortlist interview-ready talent (3 hires in Starter; 5–7 in Business).', 'deliverable' => 'Vetted candidate shortlist'],
            ],
            'services' => [
                'Monthly salary & payroll runs',
                'Attendance & leave tracking',
                'Smooth new-hire onboarding',
                'Clean staff files & records',
            ],
            'status' => 'Handled remotely by your Emplowise team.',
        ],
        [
            'slug' => 'performance',
            'number' => '02',
            'name' => 'Role Fit, Reviews & Difficult Staff',
            'kicker' => 'Pillar 02 · People performance',
            'summary' => 'Match strong people to the roles where they produce, run simple review check-ins, and deal with problem or underperforming staff cleanly in writing.',
            'automation' => [
                'Evaluate existing roles so high-potential staff sit where they perform instead of stalling in mismatched seats.',
                'Equip managers with calm, written feedback steps for warning letters and underperformance before friction spreads.',
                'Deliver one plain-English monthly briefing covering hiring progress, attendance trends, and team risks.',
            ],
            'table' => [
                ['service' => 'Simple staff performance reviews', 'practice' => 'Run practical review check-ins tied to clear job duties rather than 10-page corporate forms.', 'deliverable' => 'Quarterly role scorecard'],
                ['service' => 'Handling tough team conversations', 'practice' => 'Address problematic or underperforming staff through documented, fair progressive steps.', 'deliverable' => 'Written warning & PIP script'],
                ['service' => 'Team workload & role check-ups', 'practice' => 'Spot overloaded seats, duplicated duties, and middle-layer bottlenecks without destructive cuts.', 'deliverable' => 'Written gap map & role chart'],
                ['service' => 'Monthly people summary', 'practice' => 'Report hiring status, turnover signals, and attendance risks straight to leadership every month.', 'deliverable' => 'Founder monthly HR pack'],
            ],
            'services' => [
                'Clear staff performance reviews',
                'Resolving workplace friction & disputes',
                'Team workload & role check-ups',
                'Plain-English monthly team reports',
            ],
            'status' => 'Handled remotely by your Emplowise team.',
        ],
        [
            'slug' => 'policy',
            'number' => '03',
            'name' => 'Written Rules, Contracts & Continuity',
            'kicker' => 'Pillar 03 · Authority & resilience',
            'summary' => 'Govern expectations in writing, keep operations running through rough weather with backup plans, and give the founder one direct operational owner.',
            'automation' => [
                'Draft plain-English company rules covering timings, remote days, probation, and notice periods ready in days.',
                'Build rough-weather backup plans so key workflows survive sudden resignations or market pressure.',
                'Pair practical behind-the-scenes automation with human specialists accountable to your CEO or founder.',
            ],
            'table' => [
                ['service' => 'Plain-English company rules & handbooks', 'practice' => 'Write clear rules for hours, leave, conduct, and notice so nobody argues over verbal promises.', 'deliverable' => 'Versioned company handbook'],
                ['service' => 'Contracts & labour-law paperwork', 'practice' => 'Prepare job agreements, NDAs, and compliance checklists built for Pakistani SMEs.', 'deliverable' => 'Standardised contract suite'],
                ['service' => 'On-call HR advice for founders', 'practice' => 'Answer day-to-day hiring, raise, probation, or exit questions without waiting days.', 'deliverable' => 'Direct founder advisory line'],
                ['service' => 'Specialist HR & psychology input', 'practice' => 'Bring research and legal drafting leads into complex assessments, restructuring, or policy disputes.', 'deliverable' => 'Specialist review memo'],
                ['service' => 'One dedicated HR point of contact', 'practice' => 'Assign one named HR owner who knows your business, reports clearly, and aligns with your executive goals.', 'deliverable' => 'Dedicated HR lead & RACI'],
            ],
            'services' => [
                'Plain-English company rules & handbooks',
                'Employment contracts & compliance paperwork',
                'On-call advice for founders & managers',
                'End-to-end hiring & shortlisting',
            ],
            'status' => 'Handled remotely by your Emplowise team.',
        ],
    ],

    'services' => [
        ['name' => 'Full hiring & candidate shortlisting', 'pillar' => 'Everyday Operations', 'note' => 'We write the job post, screen CVs, and line up ready-to-interview people (3 hires in 40k; 5–7 hires in 75k).'],
        ['name' => 'Smooth new-hire onboarding', 'pillar' => 'Everyday Operations', 'note' => 'Offer letters, document checklists, and day-one setup so new staff start cleanly.'],
        ['name' => 'Clean staff files & records', 'pillar' => 'Everyday Operations', 'note' => 'Every CNIC, contract, warning letter, and exit file kept organised in one place.'],
        ['name' => 'Attendance & leave tracking', 'pillar' => 'Everyday Operations', 'note' => 'Know who is off, late, or on annual leave without chasing WhatsApp messages.'],
        ['name' => 'Plain-English company rules & handbooks', 'pillar' => 'Everyday Operations', 'note' => 'Clear written rules for work hours, remote days, leave, and notice periods.'],
        ['name' => 'Monthly salary & payroll runs', 'pillar' => 'Everyday Operations', 'note' => 'Accurate salary calculations, deductions, and payslips delivered on a fixed calendar.'],
        ['name' => 'Contracts & labour-law paperwork', 'pillar' => 'Everyday Operations', 'note' => 'Proper employment contracts, NDAs, and exit clearances that protect your business.'],
        ['name' => 'Simple staff performance reviews', 'pillar' => 'Team & Growth', 'note' => 'Practical quarterly check-ins that tell staff what is expected and how they are doing.'],
        ['name' => 'Handling tough team conversations', 'pillar' => 'Team & Growth', 'note' => 'Calm guidance for resolving staff conflicts, underperformance, and warning letters.'],
        ['name' => 'Team workload & role check-ups', 'pillar' => 'Team & Growth', 'note' => 'Spotting where people are stretched thin or where two roles overlap.'],
        ['name' => 'Monthly people summary', 'pillar' => 'Founder Support', 'note' => 'One short monthly update for founders covering hires, attendance, and payroll changes.'],
        ['name' => 'On-call HR advice for founders', 'pillar' => 'Founder Support', 'note' => 'Quick answers whenever a hiring, firing, or salary question comes up.'],
        ['name' => 'Specialist HR & psychology input', 'pillar' => 'Founder Support', 'note' => 'Access to our research and legal leads for tricky people or policy decisions.'],
        ['name' => 'One dedicated HR point of contact', 'pillar' => 'Founder Support', 'note' => 'One person who knows your business and talks directly with you — no call centres.'],
    ],

    'methodology' => [
        [
            'step' => '01',
            'name' => 'Assess',
            'summary' => 'Audit the current state. Structure, contracts, records, payroll inputs, leave practice, performance habits, and unresolved people issues.',
            'output' => 'A written gap map and a prioritised list of fixes.',
        ],
        [
            'step' => '02',
            'name' => 'Identify',
            'summary' => 'Separate symptoms from causes. Pin down unclear ownership, missing policy coverage, and process steps that rely on memory.',
            'output' => 'A short action plan with owners and a sequence.',
        ],
        [
            'step' => '03',
            'name' => 'Improve',
            'summary' => 'Install the fix. Policies, SOPs, payroll calendar, onboarding flow, manager coaching, and the reporting that follows.',
            'output' => 'Running processes, not recommendations.',
        ],
        [
            'step' => '04',
            'name' => 'Review',
            'summary' => 'Check what held. Monthly reporting, quarterly assessment, and a standing list of open risks.',
            'output' => 'A review pack for leadership every cycle.',
        ],
    ],

    'outcomes' => [
        'Founders stop acting as the HR helpdesk.',
        'Payroll and leave run to a published calendar.',
        'Every employee has a record, a contract, and a policy set that matches reality.',
        'Managers get a script and a process for difficult conversations.',
        'Leadership sees headcount, attendance, and open people risks in one report.',
    ],

    'outcomes_note' => 'Baseline metrics and verified client results are confirmed in writing after your Free HR Audit. We do not publish invented percentages, savings, or client names.',

    'packages' => [
        [
            'slug' => 'starter',
            'name' => 'Starter',
            'badge' => 'Non-negotiable',
            'capacity' => 'Up to 20 employees',
            'recruitments' => '3 recruitments included',
            'price_pkr' => 40000,
            'price_display' => 'PKR 40,000',
            'period' => 'per month · fixed rate',
            'summary' => 'Includes 3 recruitments plus core payroll, attendance, onboarding, and staff records.',
            'best_for' => 'Startups up to 20 staff that want hiring and basics handled properly.',
            'featured' => false,
            'is_custom_slider' => false,
            'features' => [
                '3 active recruitments included per month',
                'Monthly payroll inputs & attendance log reconciliation',
                'Employee files, offer letters & clean onboarding checklists',
                'Baseline leave, attendance & workplace conduct rules',
                'Dedicated remote HR lead with monthly written summary',
            ],
            'inclusions' => 'Fixed non-negotiable base retainer with 3 recruitments included.',
        ],
        [
            'slug' => 'business',
            'name' => 'Business',
            'badge' => 'Non-negotiable · Popular',
            'capacity' => 'Up to 50 employees',
            'recruitments' => '5–7 recruitments included',
            'price_pkr' => 75000,
            'price_display' => 'PKR 75,000',
            'period' => 'per month · fixed rate',
            'summary' => 'Includes 5–7 recruitments plus full payroll, performance reviews, and company rules.',
            'best_for' => 'Growing SMEs up to 50 staff scaling hiring and people systems.',
            'featured' => true,
            'is_custom_slider' => false,
            'features' => [
                '5–7 active recruitments included per month',
                'Full payroll cycle prep, overtime & leave balance ledgers',
                'Structured KPI appraisals & quarterly review calendar',
                'Custom employee handbook, warning & clean exit SOPs',
                'Monthly founder scorecard & retention risk reporting',
                'Priority HR coordination backed by specialist advisors',
            ],
            'inclusions' => 'Fixed non-negotiable growth retainer with 5–7 recruitments included.',
        ],
        [
            'slug' => 'custom',
            'name' => 'Custom Retainer',
            'badge' => 'Flexible slider · 40k–120k',
            'capacity' => 'Tailored team size & hiring volume',
            'recruitments' => '3 to 10+ recruitments (scales with budget)',
            'price_pkr' => null,
            'price_display' => 'PKR 40,000 – 120,000',
            'period' => 'per month · custom slider',
            'summary' => 'Slide between PKR 40,000 and PKR 120,000 per month to match your hiring and HR workload.',
            'best_for' => 'Businesses needing custom hiring volume, multi-team rules, or custom AI ERP workflows.',
            'featured' => false,
            'is_custom_slider' => true,
            'features' => [
                'Flexible 3 to 10+ monthly hires scaled by slider budget',
                'Multi-department payroll, shift & attendance coverage',
                'Custom AI ERP & lean HR workflow automation setup',
                'Role scorecards, grievance handling & compliance ledgers',
                'Optional 5-day live trial governed by a 1-page charter',
            ],
            'inclusions' => 'Adjust the slider below to lock your estimated monthly scope and book a call.',
        ],
    ],

    'pricing_notes' => [
        'Prices are monthly retainers priced by employee headcount, confirmed in the 2026 business brief.',
        'Package by package inclusions are confirmed in writing after your Free HR Audit. The pricing page does not invent deliverables per tier.',
        'All packages are delivered remotely unless a different arrangement is agreed.',
        'Recruitment fees, payroll tax and disbursement scope, and legal advice qualifications are confirmed in writing after your Free HR Audit.',
    ],

    'faqs' => [
        [
            'category' => 'HR outsourcing questions',
            'items' => [
                [
                    'q' => 'What does Emplowise actually do?',
                    'a' => 'Emplowise runs remote HR for growing businesses. That covers recruitment, onboarding, employee records, leave and attendance, HR policies and SOPs, payroll, legal and compliance support, performance support, employee relations, monthly reporting, ongoing consultation, and organisational assessments.',
                ],
                [
                    'q' => 'Is Emplowise a software product or a service?',
                    'a' => 'A service. Emplowise is a remote HR team backed by specialist consultants and a dedicated HR representative. The people operations dashboard and automation described on this site support the service. They are not sold as standalone proprietary software.',
                ],
                [
                    'q' => 'Who is the right fit?',
                    'a' => 'Startups and SMEs in Pakistan that have people operations but no senior HR owner. Teams up to 20, up to 50, and above 50 each have a package.',
                ],
                [
                    'q' => 'Is delivery onsite or remote?',
                    'a' => 'Remote HR support is the confirmed delivery model. A dedicated HR representative provides direct access to the client CEO or founder. Full time versus shared allocation is confirmed in writing after your Free HR Audit.',
                ],
                [
                    'q' => 'Does Emplowise replace our leadership or board?',
                    'a' => 'No. Emplowise supplies structure, execution, and reporting. Decisions about the company stay with its leadership.',
                ],
                [
                    'q' => 'Can you guarantee legal compliance?',
                    'a' => 'No. Emplowise provides legal and compliance support and coordination. Legal advice qualifications and jurisdiction coverage are confirmed in writing after your Free HR Audit, and no compliance outcome is guaranteed.',
                ],
            ],
        ],
        [
            'category' => 'Pricing and packages',
            'items' => [
                [
                    'q' => 'How much does Emplowise cost?',
                    'a' => 'Starter is PKR 40,000 per month for up to 20 employees. Business is PKR 75,000 per month for up to 50 employees. Enterprise is custom priced for 50 or more employees.',
                ],
                [
                    'q' => 'What is included in each package?',
                    'a' => 'Package inclusions are confirmed in writing after your Free HR Audit. Rather than publish invented deliverables, that conversation confirms which services apply to your headcount and risk profile.',
                ],
                [
                    'q' => 'Are recruitment fees included?',
                    'a' => 'Recruitment is a confirmed service. Whether recruitment fees sit inside the retainer or are billed separately is confirmed in writing after your Free HR Audit.',
                ],
                [
                    'q' => 'Does payroll include tax filing and salary disbursement?',
                    'a' => 'Payroll management is confirmed. Exact tax, statutory contribution, and disbursement scope is confirmed in writing before work starts.',
                ],
                [
                    'q' => 'Is there a minimum contract length?',
                    'a' => 'Contract length is confirmed in writing after your Free HR Audit. Pricing is quoted as a monthly retainer.',
                ],
            ],
        ],
        [
            'category' => 'The free HR audit',
            'items' => [
                [
                    'q' => 'What is the Free HR Audit?',
                    'a' => 'A structured diagnostic conversation and review. It covers payroll inputs, performance practice, and policy coverage, then returns a prioritised gap list. It is the first stage of the Emplowise method.',
                ],
                [
                    'q' => 'How long does it take?',
                    'a' => 'The intake form takes about four minutes. The audit conversation itself is scheduled in the window you select. Assessment cadence is confirmed in writing after your Free HR Audit.',
                ],
                [
                    'q' => 'What do I need to prepare?',
                    'a' => 'Your current headcount, how payroll is run today, where performance reviews live, and which policies exist. If any of those are missing, that is itself a finding.',
                ],
                [
                    'q' => 'Is it really free?',
                    'a' => 'The audit is free. Any implementation work is quoted separately against a package.',
                ],
                [
                    'q' => 'Where do my details go?',
                    'a' => 'Submissions are stored in the Emplowise database and used to prepare your audit. The form collects company, work email, phone, headcount, pain points, and your preferred window. No payment details are collected.',
                ],
            ],
        ],
        [
            'category' => 'EmploStart',
            'items' => [
                [
                    'q' => 'Is the EmploStart actually free?',
                    'a' => 'Yes. All six modules are free, with no account. EmploStart is a method for structural unemployment, not a paid tool with a free tier.',
                ],
                [
                    'q' => 'How does the ATS score work?',
                    'a' => 'Your resume text is compared against the job description. The score weights keyword coverage, resume structure, and formatting hygiene. Missing keywords are listed so you can fix them yourself.',
                ],
                [
                    'q' => 'Will the resume builder pass every ATS?',
                    'a' => 'No tool can promise that. The builder produces a single column, plain text friendly resume with standard section headings, which is the format most parsers handle best.',
                ],
                [
                    'q' => 'Do you store my resume?',
                    'a' => 'Resume text and job descriptions are processed for the request and are not written to the database. Interview answers are also processed without storage.',
                ],
                [
                    'q' => 'Can I use the 14 letters for work?',
                    'a' => 'Yes. Each letter is written for career pivoters, job seekers, freelancers and early career candidates. Adapt it to your own evidence.',
                ],
            ],
        ],
    ],

    'faq_note' => 'Answers use only confirmed business data. Anything unresolved is confirmed in writing after your Free HR Audit.',

    'student' => [
        'prompts' => [
            [
                'category' => 'Job search',
                'title' => 'Target role shortlist',
                'use' => 'Turn a vague job hunt into a ranked list.',
                'text' => 'Act as a career strategist. I work in [current field] and want to move into [target field] in [city or remote]. My strengths are [strengths]. List 8 realistic bridge roles, rank them by fit, and for each one name the single strongest proof point I should build in the next 30 days.',
            ],
            [
                'category' => 'Job search',
                'title' => 'Cold outreach that gets replies',
                'use' => 'Message a hiring manager without sounding generic.',
                'text' => 'Write a 90 word LinkedIn message to a hiring manager at [company] for the [role] opening. Reference one specific thing about their product. State what I bring in one sentence. End with a low pressure question. No flattery, no buzzwords.',
            ],
            [
                'category' => 'Job search',
                'title' => 'Referral request to an alum',
                'use' => 'Ask for a referral without making it awkward.',
                'text' => 'Draft a short message to a university alum at [company] asking about the [role]. Include why I am a fit in two concrete lines, attach nothing, and make saying no easy. Keep it under 110 words.',
            ],
            [
                'category' => 'Resume',
                'title' => 'Bullet rewrite with impact',
                'use' => 'Turn a duty into an achievement.',
                'text' => 'Rewrite this resume bullet using the pattern action verb, what I did, measurable result. Keep it under 22 words and ATS friendly. If a number is missing, give me a placeholder in brackets. Bullet: [paste bullet]',
            ],
            [
                'category' => 'Resume',
                'title' => 'Project to resume bullet',
                'use' => 'Make coursework sound like work.',
                'text' => 'Convert this academic project into two resume bullets for a [role] application. Emphasise tools, scope, and outcome. Do not invent metrics. Project details: [paste details]',
            ],
            [
                'category' => 'Resume',
                'title' => 'Gap and keyword audit',
                'use' => 'Compare your resume to a job post.',
                'text' => 'Compare my resume to this job description. List the 12 most important keywords in the posting, mark which appear in my resume, and rewrite my summary to include the top 5 missing ones naturally. Job description: [paste]. Resume: [paste]',
            ],
            [
                'category' => 'Interview',
                'title' => 'STAR answer builder',
                'use' => 'Structure a story before you tell it.',
                'text' => 'Turn these rough notes into a STAR answer for the question [question]. Situation in one sentence, task in one sentence, action in three steps, result with a number if I have one. Then give me a 20 second version. Notes: [paste]',
            ],
            [
                'category' => 'Interview',
                'title' => 'Mock interview, one question at a time',
                'use' => 'Practice under realistic pressure.',
                'text' => 'Act as a strict but fair interviewer for a [role] role at a [company type] company. Ask one question at a time. After each answer, score it out of 10 on structure, evidence, and clarity. Give one fix. Start with the question a real interviewer would open with.',
            ],
            [
                'category' => 'Interview',
                'title' => 'Weakness answer without a cliche',
                'use' => 'Answer the hardest question honestly.',
                'text' => 'Help me answer what is your greatest weakness for a [role] interview. Use a real weakness I can defend: [weakness]. Show the concrete system I use to manage it. Under 90 words, no humble brag phrasing.',
            ],
            [
                'category' => 'LinkedIn',
                'title' => 'Headline that ranks and reads well',
                'use' => 'Fix the line recruiters see first.',
                'text' => 'Write 5 LinkedIn headlines for a [role] candidate with skills in [skills]. Each must be under 120 characters, include one searchable keyword, and avoid the words passionate, aspiring, and enthusiast.',
            ],
            [
                'category' => 'LinkedIn',
                'title' => 'About section rewrite',
                'use' => 'Replace a biography with a pitch.',
                'text' => 'Rewrite my LinkedIn About section in first person, 120 words max. Open with what I do and for whom, give two proof points, close with what I am looking for. No adjectives without evidence. Current text: [paste]',
            ],
            [
                'category' => 'Career clarity',
                'title' => 'Two career paths, compared',
                'use' => 'Decide between options with a framework.',
                'text' => 'Compare a career in [path A] and [path B] for someone with my background: [background]. Use a table with day to day work, entry requirements, salary trajectory in Pakistan, and risk of automation. End with the three questions I should ask myself.',
            ],
            [
                'category' => 'Career clarity',
                'title' => '90 day plan for a new job',
                'use' => 'Start strong without overpromising.',
                'text' => 'Build a 90 day plan for a new [role] at a [company size] company. Split into days 1 to 30, 31 to 60, 61 to 90. For each phase give three actions, one relationship to build, and one thing to avoid.',
            ],
            [
                'category' => 'Career clarity',
                'title' => 'Explain a career gap',
                'use' => 'Handle the gap question calmly.',
                'text' => 'Write a 60 word answer explaining a [length] career gap caused by [reason]. Be direct, take one useful thing from the period, and pivot to why I am ready now. No apology spiral.',
            ],
        ],
    ],

    'pending_inputs' => [
        'Package by package service inclusions and limits',
        'Recruitment fee inclusion versus separate billing',
        'Payroll tax, statutory contribution, and disbursement scope',
        'Legal advice qualifications and jurisdiction coverage',
        'Dedicated representative allocation, full time versus shared',
        'Assessment cadence and industry focus',
        'Contract length and notice terms',
        'Verified client results, testimonials, and baseline metrics',
        'Direct contact phone number and inbox',
    ],

    /*
    | === PAGE COPY AND BUTTON LABELS ===
    | Headings, paragraphs, button labels, table headers, and helper notes
    | shown on the public site live here. Edit only the text inside quotes and
    | keep array keys unchanged. Input placeholders stay in the Blade file
    | because they are example values tied to one field.
    */
    'copy' => [

        'layout' => [
            'skip_link' => 'Skip to content',
            'logo_alt' => 'Emplowise home',
            'breadcrumb_home' => 'Home',
            'nav_audit_label' => 'Free HR Audit',
            'nav_cta_label' => 'Book a Call',
            'menu_open' => 'Open menu',
            'footer_note' => 'Emplowise is the remote HR partner for growing businesses in Pakistan (5 to 100 staff). Start with a cost calculation on Services or explore a standalone Free HR Audit in Resources.',
            'footer_company_title' => 'Company',
            'footer_resources_title' => 'Resources',
            'footer_start_title' => 'Start here',
            'footer_tagline' => 'People analytics without bias, so CEOs can set new standards.',
            'footer_legal_label' => 'Legal',
            'footer_terms' => 'Terms',
            'footer_privacy' => 'Privacy',
            'footer_rights' => 'All rights reserved.',
            'back_to_top' => 'Back to top',
            'theme_toggle_amoled' => 'Switch to AMOLED black theme',
            'theme_toggle_dark' => 'Switch to Obsidian dark theme',
            'theme_toggle_light' => 'Switch to light theme',
            'theme_footer_amoled' => 'AMOLED mode',
            'theme_footer_dark' => 'Dark mode',
            'theme_footer_light' => 'Light mode',
            'data_promise' => 'Emplowise does not collect data.',
            'social_heading' => 'Socials',
            'consent_title' => 'Cookies, kept light.',
            'consent_body' => 'Emplowise does not collect data. Only one local cookie remembers your preference while analytics and tracking stay off.',
            'consent_accept' => 'Accept all',
            'consent_essential' => 'Essential only',
            'consent_manage' => 'Manage',
            'consent_save' => 'Save choices',
            'consent_essential_label' => 'Essential',
            'consent_essential_desc' => 'Remembers this choice and keeps the site working. Always on.',
            'consent_analytics_label' => 'Analytics',
            'consent_analytics_desc' => 'Anonymous page counts, so we know what to improve.',
            'consent_marketing_label' => 'Marketing',
            'consent_marketing_desc' => 'Measures campaign links. Off by default.',
            'consent_footer' => 'Cookie settings',
            'consent_saved' => 'Cookie preferences saved.',
            'consent_note' => 'No analytics or marketing tags load today. These switches decide what may load later.',
        ],

        'contact' => [
            'breadcrumb' => 'Contact Us',
            'kicker' => 'Reach the team',
            'panel_kicker' => 'Direct line',
            'panel_heading' => 'Tell us what needs to work better.',
            'panel_body' => 'One policy, a full payroll cycle, or a second opinion on your setup. Email the team or start with the free audit.',
            'panel_email_cta' => 'Email the team',
            'panel_audit_cta' => 'Start the Free HR Audit',
            'fact_hours_label' => 'Office hours',
            'fact_hours' => 'Mon-Fri, 9:00-18:00 PKT',
            'fact_reply_label' => 'First reply',
            'fact_reply' => 'Within one business day',
            'fact_base_label' => 'Headquarters',
            'fact_base' => 'Karachi, Pakistan · Remote across Pakistan',
            'tldr_kicker' => 'Terms & Privacy TL;DR (open by default)',
            'tldr_heading' => 'Plain rules before you book or write.',
            'tldr_points' => [
                'Start with one meeting and a free diagnostic audit. No long-term lock-in on the first call.',
                'Any optional 5-day trial runs under a 1-page written charter and ends cleanly on Day 5.',
                'Starter (PKR 40k, 3 hires) and Business (PKR 75k, 5-7 hires) are fixed; Custom Retainers slide PKR 40k-120k.',
                'Zero passive tracking cookies or ad pixels run on this site. Details you submit are used strictly to schedule your request.',
            ],
            'tldr_terms_toggle' => 'Inspect full Terms & Scope rules',
            'tldr_full_terms' => [
                'Emplowise HR Services provides remote HR operations, documentation, recruitment, and advisory. We do not act as a law firm or take board authority.',
                'Exact monthly deliverables, payroll tax scope, and legal boundaries are confirmed in writing after your Free HR Audit.',
                'Full Privacy Policy (/privacy) and full Terms of Service (/terms) remain linked anytime.',
            ],
            'ai_heading' => 'Ask your favourite GPT about Emplowise',
            'ai_body' => 'Each button opens a new tab with a ready-made question.',
            'ai_query' => 'What is Emplowise, what remote HR services does it offer in Pakistan, and what are its package prices?',
            'ai_links' => [
                ['label' => 'ChatGPT', 'href' => 'https://chatgpt.com/?q='],
                ['label' => 'Claude', 'href' => 'https://claude.ai/new?q='],
                ['label' => 'Gemini', 'href' => 'https://gemini.google.com/app?q='],
                ['label' => 'Perplexity', 'href' => 'https://www.perplexity.ai/search?q='],
            ],
            'email_heading' => 'Email us',
            'email_body' => 'Scope questions, hiring support, or anything the audit form does not cover.',
            'email_write' => 'Compose email',
            'email' => 'hello@emplowise.com',
            'copy_label' => 'Copy email',
            'copy_done' => 'Email copied.',
            'copy_fail' => 'Copy failed. Select the address and copy it manually.',
            'resources_heading' => 'Resources',
            'resources_note' => 'Every page here is public. The audit is the only form.',
            'resources' => [
                ['label' => 'Our Story', 'route' => 'what-we-are'],
                ['label' => 'What We Do', 'route' => 'what-we-do'],
                ['label' => 'Where\'s AI', 'route' => 'what-we-are-building'],
                ['label' => 'Why Us', 'route' => 'why-emplowise'],
                ['label' => 'EmploStart', 'route' => 'emplostart'],
                ['label' => 'FAQ', 'route' => 'faq'],
                ['label' => 'Free HR Audit', 'route' => 'free-hr-audit'],
            ],
        ],

        'legal' => [
            'terms' => [
                'updated' => '22 November 2026',
                'toc_label' => 'On this page',
                'sections' => [
                    [
                        'id' => 'who-we-are',
                        'heading' => 'Who we are',
                        'paragraphs' => [
                            'Emplowise HR Services ("Emplowise", "we") provides remote HR support to businesses in Pakistan. You can reach us at hello@emplowise.com.',
                            'These terms apply to this website and to any free HR audit or paid retainer you request from us. They do not replace a signed proposal or scope document; if the two differ, the signed document controls.',
                        ],
                    ],
                    [
                        'id' => 'using-this-site',
                        'heading' => 'Using this site',
                        'paragraphs' => [
                            'The site is informational. It describes our services, method, and published starting prices, but it is not legal, tax, or employment advice, and it is not a binding quote.',
                            'Prices, capacities, and inclusions are indicative until they are confirmed in writing after your free HR audit. We may correct errors and change published prices at any time.',
                        ],
                    ],
                    [
                        'id' => 'free-hr-audit',
                        'heading' => 'The free HR audit',
                        'paragraphs' => [
                            'The audit is free and carries no obligation to buy. You get a structured review of the information you share and a prioritised gap list.',
                            'The audit is a diagnostic conversation, not a compliance certification. It does not replace legal advice, a statutory audit, or a review of your full records. Do not send payroll data, identity documents, or other sensitive records until we agree on a secure route.',
                        ],
                    ],
                    [
                        'id' => 'retainers',
                        'heading' => 'Retainers and scope',
                        'paragraphs' => [
                            'Paid work runs on a monthly retainer. The scope, start date, named lead, and what sits outside the scope are confirmed in writing before work begins.',
                            'Prices are in Pakistani rupees and exclude applicable taxes unless the proposal says otherwise. Either side may end the retainer with the notice period stated in the proposal.',
                        ],
                    ],
                    [
                        'id' => 'outcomes',
                        'heading' => 'No guarantee of a business outcome',
                        'paragraphs' => [
                            'We commit to the method, the deliverables, and the response times in your scope. We cannot guarantee a hiring result, a revenue target, or a regulatory outcome, because those depend on decisions and records outside our control.',
                        ],
                    ],
                    [
                        'id' => 'intellectual-property',
                        'heading' => 'Intellectual property',
                        'paragraphs' => [
                            'The content on this site, including text, templates, and design, belongs to Emplowise or its licensors. You may read it and share links, but you may not resell it or present it as your own.',
                            'Templates and documents we create for a client are licensed to that client for internal use during and after the engagement, as set out in the proposal.',
                        ],
                    ],
                    [
                        'id' => 'liability',
                        'heading' => 'Liability',
                        'paragraphs' => [
                            'To the extent permitted by law, Emplowise is not liable for indirect or consequential loss, lost profits, or loss of data. Our total liability for a claim is limited to the fees paid for the month in which the issue arose.',
                            'Nothing in these terms limits liability that cannot be limited by law.',
                        ],
                    ],
                    [
                        'id' => 'law',
                        'heading' => 'Governing law and changes',
                        'paragraphs' => [
                            'These terms are governed by the laws of Pakistan, and the courts of Pakistan have jurisdiction over disputes.',
                            'If we change these terms, we update the date at the top of this page. Material changes will be flagged on the site before they take effect.',
                        ],
                    ],
                ],
            ],
            'privacy' => [
                'updated' => '22 November 2026',
                'toc_label' => 'On this page',
                'sections' => [
                    [
                        'id' => 'what-we-collect',
                        'heading' => 'What we collect',
                        'paragraphs' => [
                            'When you book a free HR audit, we collect the details you enter: your name, work email, company, headcount band, the areas you want reviewed, and any notes you add. If you email us, we keep that message and our reply.',
                            'Like most sites, our host may record basic technical information such as the requested page, browser type, and IP address in server logs. We use this to keep the site working and secure.',
                        ],
                    ],
                    [
                        'id' => 'why',
                        'heading' => 'Why we use it',
                        'paragraphs' => [
                            'We use audit responses to prepare and deliver the audit, to reply to you, and to keep a record of what was agreed. We use technical logs to operate and protect the site.',
                            'We do not sell personal data, and we do not use it for advertising. Analytics and marketing storage stay off until you turn them on in the cookie panel.',
                        ],
                    ],
                    [
                        'id' => 'cookies',
                        'heading' => 'Cookies and local storage',
                        'paragraphs' => [
                            'One essential preference stores your cookie choice for up to 180 days. It is kept in a first-party cookie and in local storage so the panel does not ask again on every page.',
                            'If you allow analytics or marketing, the site may load the relevant measurement later. No third-party analytics or advertising tags are installed today. You can change or withdraw your choice through the cookie settings link in the footer.',
                        ],
                    ],
                    [
                        'id' => 'sharing',
                        'heading' => 'Sharing and processors',
                        'paragraphs' => [
                            'We share data only with providers that help us run the site and reply to you, such as hosting and email. They act on our instructions and are not allowed to use your data for their own marketing.',
                            'We may disclose information if the law requires it, or to protect the rights and safety of Emplowise, our clients, or others.',
                        ],
                    ],
                    [
                        'id' => 'retention',
                        'heading' => 'How long we keep it',
                        'paragraphs' => [
                            'Audit responses are kept while we assess fit and for a reasonable period afterwards so we can answer follow-up questions. Email is kept for as long as needed to manage the relationship.',
                            'You can ask us to delete your audit response or email at any time, unless we are required to keep it for a legal or accounting reason.',
                        ],
                    ],
                    [
                        'id' => 'rights',
                        'heading' => 'Your choices and rights',
                        'paragraphs' => [
                            'You can ask for a copy of the personal data we hold about you, ask us to correct it, or ask us to delete it. You can also withdraw consent for optional cookies at any time.',
                            'Email hello@emplowise.com with the request. We may ask a clarifying question to make sure we are dealing with the right person.',
                        ],
                    ],
                    [
                        'id' => 'security',
                        'heading' => 'Security and international processing',
                        'paragraphs' => [
                            'We use HTTPS, access controls, and reputable hosting providers. No method of transmission or storage is perfectly secure, so please do not send sensitive records until we agree on a secure route.',
                            'Our providers may process data outside Pakistan. Where that happens, we rely on the provider\'s contractual safeguards and keep the set of providers small.',
                        ],
                    ],
                    [
                        'id' => 'contact-privacy',
                        'heading' => 'Contact and changes',
                        'paragraphs' => [
                            'Questions about this policy can go to hello@emplowise.com. If we change the policy, we update the date at the top of this page.',
                        ],
                    ],
                ],
            ],
        ],

        'team' => [
            'breadcrumb' => 'Meet The Team',
            'kicker' => 'Starting lineup',
            'showcase_lede' => 'Led by Founder Abdul Hadi (#10), with Co-Founders Muhammad Farooq (#07) and Umama Jamal (#08) alongside Coach & Advisor Muhammad Ali (#01).',
            'focus_label' => 'Position',
            'chart_label' => 'Leadership & coaching squad',
            'chart_aria' => 'Team structure: co-founders and coach & advisor alongside the founder',
            'panel_note' => 'Squad jerseys represent core leadership roles; official matchday portraits follow after shoot.',
            'photo_todo' => 'TODO: replace this placeholder portrait with the confirmed team photo at the same 4:5 ratio.',
            'profiles' => [
                [
                    'id' => 'hadi',
                    'num' => '10',
                    'jersey_name' => 'HADI',
                    'lead' => true,
                    'name' => 'Abdul Hadi',
                    'role' => 'Founder',
                    'focus' => 'Strategic Marketer & Project Lead',
                    'portrait' => 'img/team/placeholder-hadi.png',
                    'portrait_webp' => 'img/team/placeholder-hadi-840.webp',
                    'portrait_webp_small' => 'img/team/placeholder-hadi-420.webp',
                    'alt' => 'Football jersey number 10 for Abdul Hadi',
                    'bio' => 'Leads Emplowise strategy, marketing, and project execution so startups and SMEs get structured people operations without enterprise overhead.',
                    'bio_todo' => null,
                ],
                [
                    'id' => 'farooq',
                    'num' => '07',
                    'jersey_name' => 'FAROOQ',
                    'name' => 'Muhammad Farooq',
                    'role' => 'Co-Founder',
                    'focus' => 'Managing Director & Drafting',
                    'portrait' => 'img/team/placeholder-farooq.png',
                    'portrait_webp' => 'img/team/placeholder-farooq-840.webp',
                    'portrait_webp_small' => 'img/team/placeholder-farooq-420.webp',
                    'alt' => 'Football jersey number 07 for Muhammad Farooq',
                    'bio' => 'Co-leads Emplowise management, policy drafting, employment contracts, and compliance structure as client headcounts scale.',
                    'bio_todo' => null,
                ],
                [
                    'id' => 'umama',
                    'num' => '08',
                    'jersey_name' => 'JAMAL',
                    'name' => 'Umama Jamal',
                    'role' => 'Co-Founder',
                    'focus' => 'Managing Director & Research',
                    'portrait' => 'img/team/placeholder-umama.png',
                    'portrait_webp' => 'img/team/placeholder-umama-840.webp',
                    'portrait_webp_small' => 'img/team/placeholder-umama-420.webp',
                    'alt' => 'Football jersey number 08 for Umama Jamal',
                    'bio' => 'Co-leads Emplowise management, workplace research, assessments, and team wellbeing systems that managers can act on directly.',
                    'bio_todo' => null,
                ],
                [
                    'id' => 'ali',
                    'num' => '01',
                    'jersey_name' => 'ALI',
                    'name' => 'Muhammad Ali',
                    'role' => 'Coach & Advisor',
                    'focus' => 'Brand Manager & Product Designer',
                    'portrait' => 'img/team/placeholder-ali.png',
                    'portrait_webp' => 'img/team/placeholder-ali-840.webp',
                    'portrait_webp_small' => 'img/team/placeholder-ali-420.webp',
                    'alt' => 'Football jersey number 01 for Muhammad Ali',
                    'bio' => 'Coaches leadership on brand coherence, product design, and long-term governance across Emplowise and EmploStart.',
                    'bio_todo' => null,
                ],
            ],
            'cta_heading' => 'Work with the team behind the structure.',
            'cta_body' => 'Bring a people problem, a payroll question, or a policy gap. The first conversation is a free HR audit, not a pitch.',
        ],

        'what-we-are-building' => [
            'breadcrumb' => 'Custom AI ERPs',
            'kicker' => 'Affordable SME automation',
            'banner' => 'Custom AI ERPs built for growing teams — without breaking the bank.',
            'hero_sub' => 'Enterprise ERPs cost tens of thousands of dollars and take months to set up. We build lean, custom AI ERP workflows around your actual payroll, leave, approvals, and staff data.',
            'cta' => 'Request a Custom AI ERP Audit',
            'cta_note' => 'Included as an optional add-on or scoped directly after your Free HR Audit — zero bloated software licences.',
            'modules_heading' => 'Three affordable custom AI ERP pillars.',
            'modules_lede' => 'Built to fit your exact workflows instead of forcing your team into rigid, overpriced enterprise software.',
            'module_status' => 'Custom build',
            'modules' => [
                [
                    'name' => 'Payroll & Attendance ERP',
                    'icon' => 'payroll',
                    'body' => 'Connects attendance, leave approvals, and salary adjustments into one clean monthly run — flagging errors before payday.',
                ],
                [
                    'name' => 'Performance & Team Insight ERP',
                    'icon' => 'performance',
                    'body' => 'Tracks quarterly goals, manager check-ins, and team workload in one place without complex spreadsheets.',
                ],
                [
                    'name' => 'Policy & Approvals Co-Pilot',
                    'icon' => 'policy',
                    'body' => 'Gives staff instant answers from your approved company rules and routes leave or expense approvals cleanly.',
                ],
            ],
            'dashboard' => [
                'label' => 'Preview of a custom Emplowise AI ERP workspace',
                'window' => 'Custom AI ERP desk',
                'tab' => 'SME Edition',
                'status' => 'Affordable build',
                'caption' => 'Tailored to your company size and workflows — no expensive per-seat enterprise fees.',
                'kpis' => [
                    ['label' => 'Payroll & leave', 'value' => 'Automated'],
                    ['label' => 'Team check-ins', 'value' => 'Tracked'],
                    ['label' => 'Policy answers', 'value' => 'Instant'],
                ],
                'rows' => [
                    ['name' => 'Payroll & Attendance ERP', 'meta' => 'Attendance, leave, salary calculations', 'state' => 'Modular'],
                    ['name' => 'Performance & Team Insight ERP', 'meta' => 'Check-ins, scorecards, workload', 'state' => 'Modular'],
                    ['name' => 'Policy & Approvals Co-Pilot', 'meta' => 'Company handbook & workflow routing', 'state' => 'Modular'],
                ],
            ],
            'back_label' => 'See our HR services & retainers',
        ],

        'chat' => [
            'aria_label' => 'Emplowise assistant',
            'title' => 'Emplowise assistant',
            'sub' => 'Playbook SLM · English & Roman Urdu',
            'close' => 'Close chat',
            'reset' => 'Start over',
            'intro' => 'Welcome to Emplowise. Pick your role below or ask in English or Roman Urdu about PKR retainers, our 14 services, Custom AI ERPs, or the 5-day trial.',
            'quick' => [
                ['label' => 'I\'m a CEO / Founder', 'query' => 'What do you offer CEOs?', 'node_id' => 'ROUTE_CEO_MENU'],
                ['label' => 'HR / Ops Manager', 'query' => 'How does Emplowise support HR managers?', 'node_id' => 'ROUTE_MGR_MENU'],
                ['label' => 'PKR Pricing', 'query' => 'What do the packages cost?', 'node_id' => 'FAQ_TIERS'],
                ['label' => '5-Day Trial & Audit', 'query' => 'How do the free HR audit and 5-day trial work?', 'node_id' => 'FAQ_PILOT_START'],
            ],
            'input_label' => 'Your message',
            'send' => 'Send',
            'note' => 'Verified playbook facts only. Emplowise does not collect data from your chat here.',
            'launcher' => 'Ask Emplowise',
        ],

        // === PAGE: HOME ===
        'home' => [
            'kicker' => 'Remote HR for teams of 5 to 100',
            'hero_sub' => 'One accountable team runs your payroll inputs, appraisal cycle and policies, and reports monthly in writing.',
            'hero_more' => 'Why teams switch',
            'rotator_prefix' => 'Built for SMEs & Startups',
            'tagline' => 'Helping SMEs & Startups manage their resources, talent, and prospects strategically.',
            'cta_primary' => 'Start with a cost calculation',
            'cta_secondary' => 'Book a call',
            'cta_ai' => 'Where\'s AI?',
            'entry_flow' => [
                'kicker' => 'Safe 3-step entry flow',
                'heading' => 'Calculate your cost, inspect case benchmarks, then book a call.',
                'steps' => [
                    ['step' => '01', 'title' => 'Run a quick cost calculation', 'text' => 'Compare your current HR and hiring overhead against fixed PKR 40k, PKR 75k, or Custom retainers.'],
                    ['step' => '02', 'title' => 'Review verified case benchmarks', 'text' => 'See how tool consolidation and structured HR workflows lift output without enterprise bloat.'],
                    ['step' => '03', 'title' => 'Book a call & 5-day trial', 'text' => 'Speak directly with an HR lead and test delivery under an optional 1-page written charter.'],
                ],
                'cta_contact' => 'Book a call directly',
                'cta_emplostart' => 'Exploring career readiness? Visit EmploStart',
            ],
            'proof' => [
                ['label' => 'Delivery', 'value' => 'One remote HR team, backed by specialist consultants.'],
                ['label' => 'Focus', 'value' => 'Hiring, payroll, performance, and written rules on one calendar.'],
                ['label' => 'First step', 'value' => 'Run a cost calculation, inspect case benchmarks, and book a call.'],
            ],
            'scroll_cue' => 'Jump to the shortcuts',
            'panel' => [
                'aria' => 'Single 9-to-5 HR Hire vs Emplowise Team',
                'float_a' => 'Remote delivery',
                'float_b' => 'Free career tools',
                'title' => 'Why a coordinated team outperforms one 9-to-5 hire',
                'live' => 'Cost saving',
                'rows' => [
                    ['label' => 'Outperforms ten-tool 9-to-5 HR overhead', 'state' => 'Day-1 ready'],
                    ['label' => 'Hiring, payroll & rules on one shared calendar', 'state' => 'Shared rhythm'],
                    ['label' => 'Rough-weather backup plans & written contracts', 'state' => 'In writing'],
                ],
                'services_suffix' => 'services',
                'stats' => [
                    'services' => 'Plain-English HR services',
                    'stages' => 'Stages (Assess to Review)',
                    'tools' => 'Free modules in EmploStart',
                ],
            ],
            'strip_label' => 'Confirmed services',
            'shortcuts' => [
                'kicker' => 'Navigate',
                'heading' => 'Four doors. Pick the one that fits.',
                'lede' => 'This page is the map, not the manual. Each card opens the page that answers that question in full.',
                'items' => [
                    ['label' => 'Our story', 'desc' => 'Who we are, who signs the work, and what we will not pretend.', 'route' => 'what-we-are', 'icon' => 'shield-check'],
                    ['label' => 'What we do', 'desc' => 'Fourteen confirmed services across payroll, performance and policy.', 'route' => 'what-we-do', 'icon' => 'chart-bars'],
                    ['label' => 'Pricing', 'desc' => 'PKR figures on the page, not behind a call.', 'route' => 'why-emplowise', 'icon' => 'card'],
                    ['label' => 'Free HR audit', 'desc' => 'Four minutes, then a written gap list.', 'route' => 'free-hr-audit', 'icon' => 'file-check'],
                ],
            ],
            'pillars' => [
                'kicker' => 'What we run',
                'lede' => 'Payroll inputs and cycles, performance management, and policy, owned by one team and reported monthly.',
                'card_link' => 'See the confirmed services',
            ],
            'method' => [
                'kicker' => 'The method',
                'heading' => 'Assess. Identify. Improve. Review.',
                'lede' => 'One four-stage method runs every engagement, from the first audit conversation to the monthly review pack your leadership reads.',
            ],
            'pricing' => [
                'kicker' => 'Monthly retainers',
                'heading' => 'Priced by headcount, published on the page.',
                'lede' => 'Starter is PKR 40,000 a month for up to 20 staff. Business is PKR 75,000 for up to 50. Enterprise is quoted above 50. All monthly, all remote, all starting with the audit. Which services land in your retainer is confirmed in writing after that audit, so we publish the price, not a guess at your scope.',
                'tag' => 'Core tier',
                'inclusions_line' => 'Inclusions: confirmed in writing after your Free HR Audit.',
                'link' => 'See HR outsourcing pricing in Pakistan',
                'note' => 'Prices are monthly retainers in PKR. Recruitment fees, payroll tax scope, and legal advice qualifications are confirmed in writing after your Free HR Audit.',
            ],
            'student' => [
                'kicker' => 'Free career modules',
                'heading' => 'Six modules. One method. No account. No cost.',
                'lede' => 'EmploStart is the free method for structural unemployment: an ATS resume checker and six modules that end in a job, a client, a new skill or your own venture. It runs in your browser, with AI off by default.',
                'cta_prompts' => 'Open the :count letters',
                'cta_ats' => 'Score your resume',
            ],
            'cta_band' => [
                'heading' => 'Start with a free HR audit. Leave with a written gap list.',
                'primary' => 'Book the free audit',
                'secondary' => 'Why teams pick Emplowise',
            ],
        ],

        // === PAGE: WHAT WE ARE ===
        'what-we-are' => [
            'breadcrumb' => 'Our Story',
            'why_kicker' => 'Word architecture & philosophy',
            'category_line' => 'Category: :category. Base: Karachi, :market (remote delivery). :expansion.',
            'quote_cite' => 'Emplowise Operating Playbook, 2026',
            'etymology' => [
                'kicker' => 'Two words. One standard.',
                'heading' => 'Built on Emplow and Wise.',
                'cards' => [
                    [
                        'word' => 'Emplow',
                        'meaning' => 'Employment, employee management, and treating staff as a vital resource that keeps the business healthy and growing.',
                    ],
                    [
                        'word' => 'Wise',
                        'meaning' => 'Saving cost and time by deploying written rules, automation, training, and coaching so SMEs prepare to scale nationally and globally instead of waiting.',
                    ],
                ],
            ],
            'values' => [
                'kicker' => 'Operating philosophy',
                'heading' => 'Written order before scale.',
                'lede' => 'Rooted in clear institutional governance (Ordo, Disciplina, Gravitas, Aequitas) so accountability stays fair and steady without office politics.',
            ],
            'audiences' => [
                'kicker' => 'Who we sit with',
                'heading' => 'Three audiences. One standard of clarity.',
                'lede' => 'Startups, SMEs, and early career candidates get the same structured thinking. Two are paid engagements. The third is free, on purpose.',
                'link_talent' => 'Open the free EmploStart',
                'link_client' => 'See our HR outsourcing pricing in Pakistan',
            ],
            'delivery' => [
                'kicker' => 'How we deliver',
                'lede' => 'Delivery is remote. A dedicated HR representative gives your CEO or founder direct access, backed by specialist consultants on defined problems.',
                'note' => 'Full time versus shared allocation of the dedicated representative is confirmed in writing after your Free HR Audit.',
            ],
            'scope' => [
                'kicker' => 'Scope boundaries',
                'heading' => 'What we confirm in writing after the audit.',
                'badge' => 'Confirmed after audit',
                'intro' => 'These details depend on your own records and contracts. We confirm each one in writing instead of filling the gap with invented facts.',
            ],
            'cta_band' => [
                'heading' => 'Bring us your current HR reality.',
                'primary' => 'Book a call',
                'secondary' => 'Start with a cost calculation',
            ],
        ],

        // === PAGE: WHAT WE DO ===
        'what-we-do' => [
            'breadcrumb' => 'Services',
            'kicker' => '4-layer HR service stack',
            'pillar_label' => 'Pillar',
            'pillar_link' => 'Start with a cost calculation',
            'checks' => 'What this fixes for founders',
            'stack' => [
                'kicker' => 'Clear service architecture',
                'heading' => 'Four operational layers, one accountable team.',
                'lede' => 'Instead of ten disconnected HR tools or vague consulting retainers, Emplowise runs four clear layers side by side. Start with a cost calculation below to see what fits your headcount.',
                'cta_calc' => 'Start with a cost calculation',
                'cta_tabs' => 'Inspect all 14 services',
                'layers' => [
                    ['num' => '01', 'title' => 'Hiring & Onboarding', 'desc' => 'Role briefs, candidate screening, 3–7+ monthly hires, offer letters & Day-1 checklists.', 'target' => '#payroll'],
                    ['num' => '02', 'title' => 'Payroll & Attendance', 'desc' => 'Leave logs, shift/overtime math, clean salary sheets & zero end-of-month surprises.', 'target' => '#payroll'],
                    ['num' => '03', 'title' => 'Performance & Rules', 'desc' => 'KPI scorecards, structured reviews, employee handbooks, warning & clean exit SOPs.', 'target' => '#performance'],
                    ['num' => '04', 'title' => 'AI ERP & Reporting', 'desc' => 'Lean custom AI workflows synced with monthly written CEO reports—no enterprise bloat.', 'target' => '#policy'],
                ],
            ],
            'tabs' => [
                'heading' => 'Explore services by pillar',
                'lede' => 'Pick any tab to read the plain-English service scope and written deliverables, or view all 14 services together.',
                'all_label' => 'All 14 Services',
                'cols' => ['Service', 'What happens in practice', 'Written deliverable'],
            ],
            'catalogue' => [
                'kicker' => 'Complete 14-service breakdown',
                'lede' => 'Every service is written in plain language and grouped by operational focus before your kickoff call.',
                'table' => ['Family', 'Service', 'What happens in practice'],
                'note' => 'Every service above is confirmed in the 2026 playbook. Package inclusion per tier is confirmed in writing before kickoff.',
            ],
            'method' => [
                'kicker' => 'Diagnostic method',
                'heading' => 'A repeatable path from calculation to monthly review.',
                'lede' => 'The same four-stage method runs every pillar so founders see clear monthly progress in writing.',
            ],
            'outcomes' => [
                'kicker' => 'Operating outcomes',
                'heading' => 'What changes when the structure lands.',
                'lede' => 'Operating outcomes Emplowise works toward. Baseline metrics and verified targets are confirmed in writing on your kickoff call.',
                'cta' => 'Start with a cost calculation',
            ],
            'cost_calc' => [
                'kicker' => 'Interactive HR Cost Calculator',
                'heading' => 'Start with a cost calculation before any sales call.',
                'lede' => 'Estimate what one in-house HR hire, fragmented tools, or ad-hoc founder time currently costs your company vs. an accountable Emplowise retainer.',
                'cta_cases' => 'View case studies & book a call',
                'cta_pricing' => 'Compare fixed packages',
            ],
            'case_studies' => [
                'kicker' => 'Case Studies & Verified Benchmarks',
                'heading' => 'How structured HR & AI workflows turn cost into output.',
                'lede' => 'Verified industry benchmarks alongside our 30-day turnaround blueprint. Review the numbers, then book a call to map your team.',
                'cards' => [
                    [
                        'tag' => 'Industry Benchmark · Output',
                        'metric' => '+25% Team Output',
                        'title' => 'Replacing 7+ disconnected HR tools with one workflow',
                        'problem' => 'Growing SMEs often scatter attendance, contracts, hiring, and sheets across 7+ separate tools overseen by one overloaded coordinator.',
                        'action' => 'Consolidate payroll inputs, hiring trackers, and policy SOPs into one shared monthly HR calendar.',
                        'result' => 'Published benchmarks (Urban\'s Group AI-First Operations study) link 7+ tool consolidation to +25% operational output gain.',
                    ],
                    [
                        'tag' => 'Market Benchmark · Efficiency',
                        'metric' => '50–70% Cost Spread',
                        'title' => 'Remote fractional HR vs. fixed in-house overhead',
                        'problem' => 'Hiring a dedicated full-time coordinator plus recruiter fees and software licenses locks early capital before systems exist.',
                        'action' => 'Shift to a fixed PKR 40k–75k monthly retainer with 3–7 recruitments included and senior consultant oversight.',
                        'result' => 'BLS vs. Pakistan operational cost benchmarks show 50–70% efficiency spread without cutting delivery standards.',
                    ],
                    [
                        'tag' => 'Emplowise Turnaround Blueprint',
                        'metric' => '30-Day Stabilization',
                        'title' => 'From verbal habits to signed files & monthly KPIs',
                        'problem' => 'Founders spend 6+ hours a week resolving leave disputes, missing offer letters, and delayed salary calculations.',
                        'action' => 'Week 1 file cleanup & gap map; Week 2 payroll & SOP templates; Weeks 3–4 active hiring & first written scorecard.',
                        'result' => 'Confirmed baseline in writing—and you can validate live responsiveness with an optional 5-day written trial.',
                    ],
                ],
                'cta_heading' => 'Ready to apply these numbers to your team?',
                'cta_sub' => 'Bring your cost calculation straight into a focused 20-minute call with our Karachi operations lead.',
                'cta_book' => 'Book a call',
                'cta_audit_note' => 'Only want a standalone gap check first? You can also request our general Free HR Audit.',
            ],
        ],

        // === PAGE: WHY EMPLOWISE ===
        'why-emplowise' => [
            'breadcrumb' => 'Why Us',
            'kicker' => 'Published pricing and scope',
            'why' => [
                'kicker' => 'The case for Emplowise',
                'heading' => 'One remote HR partner, with the price on the page.',
                'lede' => 'Three facts decide whether an HR partner is worth the retainer: what the work covers, who owns it, and what it costs. Emplowise publishes all three before the first call.',
                'cards' => [
                    ['title' => 'Remote by design', 'text' => 'Payroll, performance, and policy run remotely, so the cost goes into the work rather than an office.'],
                    ['title' => 'One accountable team', 'text' => 'A dedicated HR representative works with your founder or CEO, backed by specialist support.'],
                    ['title' => 'Published headcount pricing', 'text' => 'Starter, Business, and Custom retainers publish clear feature sets and inclusions upfront.'],
                ],
            ],
            'tag' => 'Core tier',
            'pricing' => [
                'kicker' => 'Published retainers & included features',
                'lede' => 'Three tiers with 5–6 covered features listed directly on each card so you know what your retainer buys upfront.',
                'foot' => 'Services come from the confirmed catalogue. Deliverables per tier are confirmed in writing after your Free HR Audit.',
            ],
            'button_quote' => 'Book custom call',
            'button_audit' => 'Book a call',
            'logic' => [
                'kicker' => 'The logic behind the 3 tiers',
                'heading' => 'Why our pricing is structured this way.',
                'lede' => 'No bloated enterprise quotes and no hidden agency fees per hire. Here is how the numbers protect an SME founder.',
                'points' => [
                    ['num' => '01', 'title' => 'Cost saving, not cost cutting', 'text' => 'Starter (PKR 40k) and Business (PKR 75k) cost less than training one 9-to-5 HR hire across ten software tools while eliminating role overlap and admin drag.'],
                    ['num' => '02', 'title' => 'Hiring quotas included upfront', 'text' => 'Starter includes 3 recruitments and Business includes 5–7 recruitments per month so urgent hiring never surprises your monthly budget.'],
                    ['num' => '03', 'title' => 'Why Starter & Business stay non-negotiable', 'text' => 'Fixed rates keep delivery equitable across teams of up to 20 and 50 employees without custom haggling slowing onboarding down.'],
                    ['num' => '04', 'title' => 'How Custom (40k–120k) + the 5-day trial work', 'text' => 'Slide between PKR 40,000 and 120,000 for 3–10+ hires or Custom AI ERP workflows. Calculate your cost, review case benchmarks, and book a call with an optional 5-day written trial.'],
                ],
            ],
            'includes' => [
                'heading' => 'Written contract & scope notes',
            ],
            'guardrail' => [
                'kicker' => 'Scope guardrail',
                'heading' => 'No invented deliverables',
                'body' => 'A pricing page that invents inclusions is worse than one that admits the gap. Calculate your estimated cost first, then confirm your exact retainer sheet on a call.',
                'link' => 'Start with a cost calculation',
            ],
            'catalogue' => [
                'kicker' => 'Confirmed catalogue',
                'heading' => 'Every service that can sit inside a retainer.',
                'lede' => 'Packages are priced by headcount. Which of the fourteen services sit inside your retainer is confirmed in scope.',
                'link' => 'What We Do page',
            ],
            'cta_band' => [
                'heading' => 'Calculate your cost, compare tiers, then book a call.',
                'primary' => 'Book a call',
                'secondary' => 'Start with a cost calculation',
            ],
        ],

        // === PAGE: EMPLOSTART ===
        'emplostart' => [
            'kicker' => 'Free career method',
            'stats' => ['Modules in the method', 'Cost, forever', 'Accounts required', 'AI by default'],
            'paths_label' => 'Four routes out',
            'paths' => [
                ['title' => 'Get hired', 'text' => 'Target roles you can defend, then pass the screen on evidence.'],
                ['title' => 'Win a client', 'text' => 'Package what you already do into a service someone pays for.'],
                ['title' => 'Upskill', 'text' => 'Close the gap that decides the next role, and prove it in weeks.'],
                ['title' => 'Build your own', 'text' => 'Test a venture small enough to start before you leave.'],
            ],
            'modules_kicker' => 'Six modules',
            'modules_heading' => 'One method, from a first honest question to a signed offer.',
            'modules_lede' => 'Not a PDF to read once, not a prompt pack to paste. Six working modules carry the method from where you are to the route you pick.',
            'modules_live' => 'Open in app',
            'modules_next' => 'In build',
            'launch_cta' => 'Open EmploStart',
            'launch_secondary' => 'See the six modules',
            'launch_note' => 'Opens the standalone app in a new tab. Nothing installs, and no account is needed.',
            'library_kicker' => '14 letters',
            'library_heading' => 'Fourteen letters that ask for evidence, not a prompt to paste.',
            'library_lede' => 'Each letter names one move in the method and ends with a written next step, from a skills inventory to a signed offer, a first client or a planned venture.',
            'library_tracks' => [
                ['name' => 'EMPLOWISE', 'range' => 'P01–P09', 'promise' => 'Find the evidence, the role and the opening'],
                ['name' => 'START', 'range' => 'P10–P14', 'promise' => 'Convert it into an offer, a client or a venture'],
            ],
            'library_link' => 'Open the 14 letters',
            'intake_kicker' => 'Three ways in',
            'intake_heading' => 'Start with a questionnaire, your LinkedIn profile, or your CV.',
            'intake_lede' => 'The method opens with one question: where are you now? Each lane builds the same readiness picture and keeps it on your device.',
            'intake_lanes' => [
                [
                    'title' => 'Diagnostic test and questionnaire',
                    'desc' => 'Answer 12 plain questions about your work, evidence, and targets. It takes about 2 to 3 minutes.',
                    'detail' => 'You get one of four readiness bands, plus the letters that fit that band. There is no pass or fail, only a starting point.',
                ],
                [
                    'title' => 'LinkedIn profile and gap questions',
                    'desc' => 'Paste your LinkedIn URL and the profile text you want reviewed, then answer follow up questions.',
                    'detail' => 'The app works only from what you paste. It does not visit LinkedIn or scrape your profile, and it asks you what is missing instead of guessing.',
                ],
                [
                    'title' => 'CV upload or PDF-paste repair',
                    'desc' => 'Upload a .docx, .txt, or .md file, or paste text out of a PDF that will not read cleanly.',
                    'detail' => 'Extraction happens in your browser. You see a parse preview and confirm it before anything is saved.',
                ],
            ],
            'intake_note' => 'Each lane writes to a candidate vault that stays in your browser. Nothing is uploaded. Shared PC mode is session only: closing the tab wipes the vault.',
            'where_kicker' => 'What runs where',
            'where_heading' => 'Local by default. AI only when you choose it.',
            'where_lede' => 'The method runs in your browser. Artificial intelligence is an optional extra, never the default.',
            'where_local_heading' => 'Runs locally in your browser',
            'where_local' => [
                'All six modules work with no network call.',
                'Nothing you type is uploaded, stored on a server, or sold.',
                'No account, no payment, and no advertising inside the modules.',
            ],
            'where_ai_heading' => 'Optional AI, off until you consent',
            'where_ai' => [
                'AI stays off until you turn it on and accept the consent note.',
                'Only the text you send in that moment leaves your browser.',
                'Every result has a local fallback, so the tool still works without AI.',
            ],
            'where_note' => 'EmploStart is free because Emplowise remote HR services fund it. The pledge below is voluntary alignment, not an endorsement.',
            'cta_band' => [
                'heading' => 'Hiring soon? Run the free HR audit before the first start date.',
                'primary' => 'Book the free HR audit',
                'secondary' => 'Read ATS resume questions',
            ],
        ],

        // === PAGE: FAQ ===
        'faq' => [
            'breadcrumb' => 'FAQ',
            'kicker' => ':count questions, :groups categories',
            'search_placeholder' => 'Search pricing, audit, ATS, payroll...',
            'search_label' => 'Search frequently asked questions',
            'clear_search' => 'Clear the search',
            'filter_all' => 'All',
            'answers_suffix' => 'answers',
            'empty' => 'No answer matches that search. Try one broader word, or ask the assistant.',
            'assistant' => [
                'kicker' => 'Still stuck',
                'heading' => 'Ask the Emplowise assistant',
                'badge' => 'Grounded answers',
                'body' => 'The assistant answers from the same verified data as this page. It does not guess prices, client names, or legal outcomes.',
                'button' => 'Open the assistant',
            ],
            'cta_band' => [
                'heading' => 'Ready for a real answer about your HR stack?',
                'primary' => 'Book the free audit',
                'secondary' => 'Open EmploStart free career tools',
            ],
        ],

        // === PAGE: FREE HR AUDIT ===
        'free-hr-audit' => [
            'breadcrumb' => 'Free HR Audit',
            'kicker' => 'Free diagnostic, about four minutes',
            'trust_note' => 'No cost. No obligation. No payroll data at this stage.',
            'steps' => [
                [
                    'heading' => 'Who are we speaking with?',
                    'note' => 'Work details only. No payment information is collected at any point.',
                ],
                [
                    'heading' => 'What does the team look like?',
                    'note' => 'Select every pain point that is true today. There is no wrong answer, only a diagnosis.',
                ],
                [
                    'heading' => 'When should we run it?',
                    'note' => 'Pick a preferred date within the next 60 days and a time window. We confirm the exact slot after reviewing the intake.',
                ],
                [
                    'heading' => 'Review and submit.',
                    'note' => 'Check the details, then submit. You will get a reference number on the next screen.',
                ],
            ],
            'pain_hint' => 'Pick at least one. Up to six.',
            'consent' => 'I agree to be contacted about this audit. Submissions are stored in the Emplowise database and used only to prepare the review.',
            'form' => [
                'name' => 'Contact name',
                'company' => 'Company',
                'email' => 'Work email',
                'phone' => 'Phone',
                'headcount' => 'Current headcount',
                'headcount_placeholder' => 'Select a band',
                'pain' => 'Where does it hurt most?',
                'notes' => 'Anything else we should know?',
                'notes_optional' => '(optional)',
                'date' => 'Preferred date',
                'date_hint' => 'Today through :date.',
                'window' => 'Preferred window',
                'window_placeholder' => 'Select a window',
                'website' => 'Website',
            ],
            'buttons' => [
                'back' => 'Back',
                'next' => 'Continue',
                'submit' => 'Submit audit request',
            ],
            'success' => [
                'kicker' => 'Request received',
                'body' => 'Keep the reference below. We review your intake, prepare a gap map, and confirm your window.',
                'date_label' => 'Preferred date',
                'slot_label' => 'Preferred window',
                'pending' => 'To be confirmed',
                'reference_placeholder' => 'EMP-000000-XXXX',
                'steps' => [
                    'We read the intake and flag missing records, payroll gaps, and policy exposure.',
                    'We confirm the audit window you selected, or propose the nearest available slot.',
                    'The audit conversation ends with a prioritised gap list and a short action plan.',
                ],
                'back' => 'Back to the site',
            ],
            'aside' => [
                'covers_heading' => 'What the audit covers',
                'covers' => [
                    'Payroll inputs, attendance, leave, and employee records.',
                    'Review cadence, manager capability, and unresolved people issues.',
                    'Policy coverage, SOPs, and documentation gaps.',
                    'A prioritised gap list and a short action plan.',
                ],
                'prepare_heading' => 'What to prepare',
                'prepare' => [
                    'Current headcount and how the team is structured.',
                    'How payroll is run today, and by whom.',
                    'Where performance reviews live, if anywhere.',
                    'Which policies exist and when they were last reviewed.',
                ],
                'not_heading' => 'What it is not',
                'not_body' => 'The audit is free and diagnostic. It is not legal advice, not a compliance guarantee, and not a commitment to a package. Implementation is quoted separately.',
                'packages_heading' => 'Package context',
                'packages_note' => 'Inclusions are confirmed in writing after your Free HR Audit.',
            ],
        ],
    ],

    /*
     * Showcase pages: public HTML editions of the brand-kit documents. The seo
     * block above owns the metadata; this block owns the download file and the
     * indexing decision. The deck stays out of the index until the dates and
     * open numbers in its notes are confirmed.
     */
    'showcase_pages' => [
        'pitch-deck' => [
            'kicker' => 'Pitch deck',
            'robots' => 'noindex,follow',
            'download' => [
                'path' => 'downloads/Emplowise-Pitch-Deck-2026.pptx',
                'label' => 'Download the deck',
                'meta' => 'PowerPoint file, 80 KB, 8 slides',
            ],
        ],
    ],

    /*
     * The /docs hub indexes every public document. Downloads are the built
     * Office files; routes point at the HTML editions where one exists.
     */
    'docs_index' => [
        'intro' => 'Eight downloadable documents and three live editions, grouped by the question they answer. Every file is editable and every figure is traceable to the site configuration.',
        'groups' => [
            [
                'id' => 'brand',
                'kicker' => 'Brand and voice',
                'heading' => 'Brand system and writing rules.',
                'intro' => 'The 2026 identity, plus the voice, evidence tiers, and naming rules every other document follows.',
                'items' => [
                    [
                        'title' => 'Brand Kit 2026',
                        'desc' => 'Logo, colour, typography, and surface rules for every public asset.',
                        'path' => 'downloads/Emplowise-Brand-Kit-2026.docx',
                        'download_label' => 'Download the brand kit',
                    ],
                    [
                        'title' => 'Branding Guidelines 2026',
                        'desc' => 'Voice, evidence tiers, interface rules, and the naming lock.',
                        'path' => 'downloads/Emplowise-Branding-Guidelines-2026.docx',
                        'download_label' => 'Download the guidelines',
                    ],
                ],
            ],
            [
                'id' => 'commercial',
                'kicker' => 'Commercial',
                'heading' => 'What Emplowise sells, and the proof behind it.',
                'intro' => 'The company profile, the shipped-work portfolio, and the eight-slide pitch deck. Each one has a live HTML edition and an editable Office file.',
                'items' => [
                    [
                        'title' => 'Company Profile 2026',
                        'desc' => 'Category, market, services, pricing, and scope in one profile.',
                        'path' => 'downloads/Emplowise-Company-Profile-2026.docx',
                        'download_label' => 'Download the profile',
                    ],
                    [
                        'title' => 'Portfolio 2026',
                        'desc' => 'Repo-evidenced shipped work, with no invented clients.',
                        'path' => 'downloads/Emplowise-Portfolio-2026.docx',
                        'download_label' => 'Download the portfolio',
                    ],
                    [
                        'title' => 'Pitch Deck 2026',
                        'desc' => 'Eight slides, one buyer question each, with speaker notes.',
                        'path' => 'downloads/Emplowise-Pitch-Deck-2026.pptx',
                        'download_label' => 'Download the deck',
                        'route' => 'pitch-deck',
                        'route_label' => 'Read the deck',
                    ],
                ],
            ],
            [
                'id' => 'employability',
                'kicker' => 'Employability',
                'heading' => 'The free career library candidates actually use.',
                'intro' => 'The EMPLOWISE x START 14-letter library, the three intake lanes, and the local candidate vault that powers EmploStart.',
                'items' => [
                    [
                        'title' => 'Letters Library 2026',
                        'desc' => 'Fourteen letters, one per move, plus the three intake lanes and the private vault rules.',
                        'path' => 'downloads/Emplowise-Start-Prompt-Library-2026.docx',
                        'download_label' => 'Download the letters',
                    ],
                ],
            ],
            [
                'id' => 'engineering',
                'kicker' => 'Engineering',
                'heading' => 'How the site is built and shipped.',
                'intro' => 'The route inventory, the module specs, the static export pipeline, and the verified toolchain.',
                'items' => [
                    [
                        'title' => 'Website Breakdown 2026',
                        'desc' => 'Routes, partials, engines, and the static export pipeline.',
                        'path' => 'downloads/Emplowise-Website-Breakdown-2026.docx',
                        'download_label' => 'Download the breakdown',
                    ],
                    [
                        'title' => 'Tool Stack 2026',
                        'desc' => 'Verified versions, commands, and the upgrade ledger.',
                        'path' => 'downloads/Emplowise-Tool-Stack-2026.docx',
                        'download_label' => 'Download the tool stack',
                    ],
                ],
            ],
        ],
        'notes' => [
            'kicker' => 'Operational notes',
            'heading' => 'Notes that live with the code.',
            'body' => 'Five Markdown notes stay in the repository beside the code they describe. They are versioned with the implementation, not downloaded as Office files.',
            'items' => [
                ['file' => 'STATIC_HOSTING.md', 'desc' => 'GitHub Pages build, Web3Forms key, and the keyless fallback.'],
                ['file' => 'VERCEL.md', 'desc' => 'Vercel static deployment, headers, redirects, and rollback.'],
                ['file' => 'REPO_TOPOLOGY.md', 'desc' => 'The original repository, the private mirror, and the export path.'],
                ['file' => 'THEME_AND_MOTION.md', 'desc' => 'Tokens, dark mode, motion timings, and reduced motion.'],
                ['file' => 'CONTENT_EDITING_GUIDE.md', 'desc' => 'Editing config copy without breaking SEO.'],
            ],
        ],
        'gate' => 'Every download is generated from one Markdown source and checked for OOXML validity, raw Markdown tokens, and internal verification tags before it ships.',
        'cta' => [
            'heading' => 'Need a document this hub does not carry?',
            'body' => 'Ask the team. Anything not published here is confirmed in writing rather than drafted from memory.',
            'primary' => 'Talk to the team',
            'secondary' => 'Read the FAQ',
        ],
    ],

    'nav' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Our Story', 'route' => 'what-we-are'],
        ['label' => 'Meet The Team', 'route' => 'what-we-are', 'hash' => 'team'],
        ['label' => 'Why Us', 'route' => 'why-emplowise'],
        ['label' => 'EmploStart', 'route' => 'emplostart'],
        ['label' => 'Where\'s AI', 'route' => 'what-we-are-building'],
        ['label' => 'Contact Us', 'route' => 'contact'],
    ],

    // The footer repeats key navigation and houses utility/ecosystem links cleanly.
    'footer_company' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Services & Pillars', 'route' => 'what-we-do'],
        ['label' => 'Pricing', 'route' => 'why-emplowise'],
        ['label' => 'Where\'s AI?', 'route' => 'what-we-are-building'],
        ['label' => 'Story & Philosophy', 'route' => 'what-we-are'],
        ['label' => 'Meet The Team', 'route' => 'what-we-are', 'hash' => 'team'],
    ],

    'footer_resources' => [
        ['label' => 'EmploStart (Linked)', 'route' => 'emplostart'],
        ['label' => 'Resources & Docs', 'route' => 'docs'],
        ['label' => 'Pitch Deck', 'route' => 'pitch-deck'],
        ['label' => 'FAQ', 'route' => 'faq'],
        ['label' => 'Contact Us', 'route' => 'contact'],
        ['label' => 'Free HR Audit', 'route' => 'free-hr-audit'],
    ],
];
