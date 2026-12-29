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
            'h1' => 'Growing fast while remote HR services in Pakistan lag?',
            'h1_accent' => 'lag?',
            'h2' => 'What our remote HR services in Pakistan cover.',
            'intro' => 'Dedicated remote HR services in Pakistan handling payroll, performance reviews, policies, and hiring on transparent monthly PKR retainers.',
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
            'description' => 'HR operations outsourcing across Payroll, Performance Management, Policy and Documentation, and Recruitment. 14 services delivered remotely.',
            'h1' => 'HR operations outsourcing across four core pillars.',
            'h1_accent' => 'four core pillars',
            'h2' => 'Fourteen services inside HR operations outsourcing.',
            'intro' => 'Emplowise delivers HR operations outsourcing across Payroll, Performance Management, Policy & Documentation, and Recruitment from PKR 40,000 per month.',
        ],

        // === PAGE: WHY EMPLOWISE ===
        'why-emplowise' => [
            'primary_keyword' => 'why Emplowise',
            'secondary_keywords' => ['remote HR partner in Pakistan', 'HR outsourcing pricing in Pakistan'],
            'title' => 'Why Emplowise Publishes HR Pricing in Pakistan | Emplowise',
            'description' => 'Why Emplowise structures HR retainers by team headcount: predictable monthly packages, built-in hiring quotas, and written deliverables from Day 1.',
            'h1' => 'Why Emplowise is the remote HR partner for growing teams.',
            'h1_accent' => 'the remote HR partner',
            'h2' => 'Why Emplowise scales HR packages by headcount.',
            'intro' => 'See why Emplowise avoids per-seat fees and maps corporate HR coverage directly to your team size.',
        ],

        // === PAGE: EMPLOSTART ===
        'emplostart' => [
            'primary_keyword' => 'free ATS resume checker',
            'secondary_keywords' => ['career pivot planning', 'mock interview practice'],
            'title' => 'Free ATS resume checker and career method | Emplowise',
            'description' => 'The job market is the problem, you are not. Take care of your LinkedIn profile without a hassle, plus a free ATS resume checker and career method.',
            'h1' => 'The job market is the problem, you are not, backed by a free ATS resume checker.',
            'h1_accent' => 'you are not',
            'h2' => 'Take care of your LinkedIn profile and run a free ATS resume checker.',
            'intro' => 'The job market is the problem, you are not. Take care of your LinkedIn profile without a hassle and run a free ATS resume checker locally in your browser.',
        ],

        // === PAGE: FAQ ===
        'faq' => [
            'primary_keyword' => 'HR outsourcing questions',
            'secondary_keywords' => ['Emplowise pricing answers', 'HR scope questions'],
            'title' => 'HR Outsourcing Questions, Answered With Facts | Emplowise',
            'description' => 'Sixteen answers to HR outsourcing questions in Pakistan: pricing from PKR 40,000, what a monthly retainer includes, payroll scope and the free HR audit.',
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
            'description' => 'Contact Emplowise for remote HR in Pakistan. We actually reply instead of your email being ignored. Send a query, check costs, or book a free audit.',
            'h1' => 'Contact Emplowise',
            'h1_accent' => null,
            'h2' => 'Contact Emplowise with your query.',
            'intro' => 'We actually reply instead of your email being ignored. Contact Emplowise below for a direct response.',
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

        // === PAGE: DOCUMENTS & POLICIES ===
        'documents' => [
            'primary_keyword' => 'Emplowise policies',
            'secondary_keywords' => ['local-first privacy policy', 'data safety standards'],
            'title' => 'Emplowise Policies, Privacy and Data Safety Docs | Emplowise',
            'description' => 'Read Emplowise policies in plain language: privacy, terms, AI rules, data safety, local-first storage, deletion rights and processing details.',
            'h1' => 'Emplowise policies and documentation, in plain language.',
            'h1_accent' => 'Emplowise policies',
            'h2' => 'What these Emplowise policies cover.',
            'intro' => 'Every section of our Emplowise policies includes a one-click TL;DR summary with zero chatbot overlays.',
        ],

        // === PAGE: JOIN THE TEAM ===
        'join-the-team' => [
            'primary_keyword' => 'join Emplowise',
            'secondary_keywords' => ['Emplowise HR careers', 'remote HR roles Pakistan'],
            'title' => 'Join Emplowise: Careers and Team Fit Checker | Emplowise',
            'description' => 'Explore how to join Emplowise remotely in Pakistan, test your resume against our open disciplines, and submit your application without leaving the page.',
            'h1' => 'Ready to join Emplowise and build structured HR?',
            'h1_accent' => 'join Emplowise',
            'h2' => 'Test your profile before you apply to join Emplowise.',
            'intro' => 'Check how your experience maps to Emplowise roles locally in your browser before you apply to join Emplowise.',
        ],

        // === PAGE: PITCH DECK (showcase) ===
        'pitch-deck' => [
            'primary_keyword' => 'Emplowise pitch deck',
            'secondary_keywords' => ['remote HR slide deck', 'HR service pitch slides'],
            'title' => 'Emplowise Pitch Deck: Seven Slides, One Story | Emplowise',
            'description' => 'The upgraded Emplowise pitch deck in seven slides: what it is, three solved examples, case study, EmploStart, GTM, differentiation and contact.',
            'h1' => 'The Emplowise pitch deck in seven crisp slides.',
            'h1_accent' => 'seven crisp slides',
            'h2' => 'What the Emplowise pitch deck covers.',
            'intro' => 'The upgraded Emplowise pitch deck: what Emplowise is, what it solves with three examples, case benchmarks, EmploStart, GTM, differentiation, and contact.',
        ],

        // === PAGE: TESTIMONIALS ===
        // === PAGE: OUR PARTNERS ===
        'our-partners' => [
            'primary_keyword' => 'Emplowise partners',
            'secondary_keywords' => ['branding and graphics partners', 'content marketing partner'],
            'title' => 'Emplowise Partners: What Made Us Possible | Emplowise',
            'description' => 'Meet the Emplowise partners that made our launch possible: Advegen for branding, Arch for graphics, and Ark Media for content marketing support.',
            'h1' => 'What made Emplowise possible: our Emplowise partners.',
            'h1_accent' => 'Emplowise partners',
            'h2' => 'Featured Emplowise partners in our widescreen showcase.',
            'intro' => 'These Emplowise partners shaped our identity, visual craft, and content reach: Advegen, Arch, and Ark Media.',
        ],

        // === PAGE: PARTNERS WANTED ===
        'partners-wanted' => [
            'primary_keyword' => 'partner with Emplowise',
            'secondary_keywords' => ['HR software partnership', 'SME B2B partnership Pakistan'],
            'title' => 'Partner With Emplowise: Open Collaborations | Emplowise',
            'description' => 'Emplowise wants to partner with builders and specialists. Explore our target Software Partner card for Softiqo and open slots to partner with Emplowise.',
            'h1' => 'Who Emplowise wants to collaborate with: partner with Emplowise.',
            'h1_accent' => 'partner with Emplowise',
            'h2' => 'Target companies invited to partner with Emplowise.',
            'intro' => 'Explore who Emplowise wants to build alongside next, led by Software Partner target Softiqo, and apply directly to partner with Emplowise.',
        ],

        // === PAGE: TESTIMONIALS ===
        'testimonials' => [
            'primary_keyword' => 'Emplowise client feedback',
            'secondary_keywords' => ['HR outsourcing benchmarks', 'client results Pakistan'],
            'title' => 'Emplowise Client Feedback and Results | Emplowise',
            'description' => 'Review Emplowise client feedback spaces and verified HR operational benchmarks across output, monthly cost spreads, and 30-day team onboarding.',
            'h1' => 'Verified benchmarks and Emplowise client feedback.',
            'h1_accent' => 'Emplowise client feedback',
            'h2' => 'Operational results backing Emplowise client feedback.',
            'intro' => 'We separate verified industry benchmarks from verified Emplowise client feedback so founders can audit every outcome clearly.',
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
    'emplostart_url' => env('EMPLOSTART_URL', 'https://emplostart.vercel.app'),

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
    | The four defined core features shipped inside the standalone EmploStart app.
    */
    'emplostart_modules' => [
        ['id' => 'advice', 'num' => '01', 'title' => 'Expert Advice', 'desc' => 'Plain-English CV scans, ATS keyword checks and fair-pay research without invented figures.', 'status' => 'Live'],
        ['id' => 'coaching', 'num' => '02', 'title' => 'Coaching', 'desc' => 'Structured Interview Prep, evidence rubrics and guided prompts tailored to your lane.', 'status' => 'Live'],
        ['id' => 'upskilling', 'num' => '03', 'title' => 'Upskilling', 'desc' => 'Focused playbooks, curated books, bite-size video briefs (TBD) and a 30-day action sprint.', 'status' => 'Live'],
        ['id' => 'pivot', 'num' => '04', 'title' => 'Career Pivot', 'desc' => 'Translate past roles into clear next targets or new ventures without starting from zero.', 'status' => 'Live'],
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
    | Four clear HR pillars with concise corporate service breakdowns.
    */
    'pillars' => [
        [
            'slug' => 'payroll',
            'number' => '01',
            'name' => 'Payroll',
            'kicker' => 'Pillar 01 · Payroll & Attendance',
            'summary' => 'Accurate monthly payroll runs, attendance reconciliation, overtime calculations, and timely payslip distribution.',
            'automation' => [
                'Verify attendance, unpaid leave, and adjustments prior to monthly cutoff dates.',
                'Maintain centralized leave balances and overtime logs on a single register.',
                'Prepare clean salary sheets, deductions, and statutory schedules on schedule.',
            ],
            'table' => [
                ['service' => 'Monthly payroll processing', 'practice' => 'Consolidate attendance inputs, overtime, and deductions into verified monthly payroll sheets.', 'deliverable' => 'Payroll schedule & payslips'],
                ['service' => 'Attendance and leave tracking', 'practice' => 'Record daily attendance, approved leave balances, and tardiness against written policy.', 'deliverable' => 'Monthly attendance register'],
                ['service' => 'Statutory deduction schedules', 'practice' => 'Calculate standard salary deductions and disbursement summaries for management sign-off.', 'deliverable' => 'Disbursement summary sheet'],
            ],
            'services' => [
                'Monthly payroll processing',
                'Attendance and leave tracking',
                'Statutory deduction schedules',
            ],
            'status' => 'Managed remotely on a fixed monthly cutoff schedule.',
        ],
        [
            'slug' => 'performance',
            'number' => '02',
            'name' => 'Performance Management',
            'kicker' => 'Pillar 02 · KPIs & Accountability',
            'summary' => 'Structured role scorecards, scheduled performance appraisals, improvement plans, and executive reporting.',
            'automation' => [
                'Align role responsibilities and measurable KPIs for each position.',
                'Support managers with documented performance reviews and formal improvement steps.',
                'Deliver concise monthly leadership briefings covering headcount and retention metrics.',
            ],
            'table' => [
                ['service' => 'Structured performance appraisals', 'practice' => 'Conduct quarterly performance reviews measured against defined role objectives.', 'deliverable' => 'Quarterly KPI scorecard'],
                ['service' => 'Employee relations and PIPs', 'practice' => 'Manage underperformance and workplace issues through documented corrective procedures.', 'deliverable' => 'Written PIP & warning records'],
                ['service' => 'Workload and role structure reviews', 'practice' => 'Audit reporting lines and capacity gaps to remove duplicated operational duties.', 'deliverable' => 'Organisational gap report'],
                ['service' => 'Executive monthly HR reporting', 'practice' => 'Provide management with monthly summaries on hiring, attendance, and attrition risks.', 'deliverable' => 'Monthly leadership pack'],
            ],
            'services' => [
                'Structured performance appraisals',
                'Employee relations and PIPs',
                'Workload and role structure reviews',
                'Executive monthly HR reporting',
            ],
            'status' => 'Executed quarterly with monthly management summaries.',
        ],
        [
            'slug' => 'policy',
            'number' => '03',
            'name' => 'Policy & Documentation',
            'kicker' => 'Pillar 03 · Governance & Records',
            'summary' => 'Standardized employee handbooks, employment contracts, compliance records, and dedicated HR advisory.',
            'automation' => [
                'Establish written workplace rules covering hours, leave, probation, and notice periods.',
                'Issue standardized offer letters, employment agreements, NDAs, and exit clearances.',
                'Assign a dedicated HR representative supported by specialist legal and research advisors.',
            ],
            'table' => [
                ['service' => 'Employee handbooks and workplace rules', 'practice' => 'Document working hours, leave entitlements, remote rules, and code of conduct.', 'deliverable' => 'Approved company handbook'],
                ['service' => 'Contracts and compliance documentation', 'practice' => 'Draft offer letters, NDAs, confirmations, and exit paperwork aligned with local practice.', 'deliverable' => 'Standard contract suite'],
                ['service' => 'Indexed personnel records', 'practice' => 'Maintain organized employee dossiers containing CNICs, agreements, and review logs.', 'deliverable' => 'Digital employee register'],
                ['service' => 'Executive HR advisory & AI workflows', 'practice' => 'Provide ongoing HR guidance and lean workflow automation through one named lead.', 'deliverable' => 'Dedicated HR representative'],
            ],
            'services' => [
                'Employee handbooks and workplace rules',
                'Contracts and compliance documentation',
                'Indexed personnel records',
                'Executive HR advisory & AI workflows',
            ],
            'status' => 'Documented in writing with dedicated leadership access.',
        ],
        [
            'slug' => 'recruitment',
            'number' => '04',
            'name' => 'Recruitment',
            'kicker' => 'Pillar 04 · Hiring & Onboarding',
            'summary' => 'Role definition, candidate sourcing, structured screening, interview shortlists, and Day-1 onboarding.',
            'automation' => [
                'Draft clear role specifications and evaluation criteria prior to sourcing candidates.',
                'Screen applicants and present vetted interview shortlists within monthly tier quotas.',
                'Coordinate offer issuance, document collection, and structured Day-1 onboarding.',
            ],
            'table' => [
                ['service' => 'Candidate sourcing and shortlisting', 'practice' => 'Publish role briefs, screen applicants, and deliver vetted candidates (3 Starter; 5–7 Business).', 'deliverable' => 'Assessed candidate shortlist'],
                ['service' => 'Structured interview coordination', 'practice' => 'Schedule interviews and standardize evaluation scorecards for hiring managers.', 'deliverable' => 'Interview evaluation brief'],
                ['service' => 'New-hire onboarding execution', 'practice' => 'Manage offer letters, bank/tax intake documents, and Day-1 orientation checklists.', 'deliverable' => 'Completed onboarding file'],
            ],
            'services' => [
                'Candidate sourcing and shortlisting',
                'Structured interview coordination',
                'New-hire onboarding execution',
            ],
            'status' => 'Included upfront in monthly Starter, Business, and Custom quotas.',
        ],
    ],

    'services' => [
        ['name' => 'Monthly payroll processing', 'pillar' => 'Payroll', 'note' => 'Verified monthly salary calculations, deductions, and payslip schedules.'],
        ['name' => 'Attendance and leave tracking', 'pillar' => 'Payroll', 'note' => 'Centralized daily attendance, leave balances, and overtime tracking.'],
        ['name' => 'Statutory deduction schedules', 'pillar' => 'Payroll', 'note' => 'Organized monthly deduction and disbursement summaries for sign-off.'],
        ['name' => 'Structured performance appraisals', 'pillar' => 'Performance Management', 'note' => 'Quarterly role evaluations measured against documented KPIs.'],
        ['name' => 'Employee relations and PIPs', 'pillar' => 'Performance Management', 'note' => 'Documented corrective procedures, warnings, and conflict resolution.'],
        ['name' => 'Workload and role structure reviews', 'pillar' => 'Performance Management', 'note' => 'Review of reporting lines, role clarity, and capacity bottlenecks.'],
        ['name' => 'Executive monthly HR reporting', 'pillar' => 'Performance Management', 'note' => 'Monthly leadership briefing covering hiring, attendance, and risk indicators.'],
        ['name' => 'Employee handbooks and workplace rules', 'pillar' => 'Policy & Documentation', 'note' => 'Written policies governing hours, leave, conduct, and notice terms.'],
        ['name' => 'Contracts and compliance documentation', 'pillar' => 'Policy & Documentation', 'note' => 'Standardized offer letters, employment agreements, NDAs, and exit clearances.'],
        ['name' => 'Indexed personnel records', 'pillar' => 'Policy & Documentation', 'note' => 'Audit-ready digital register for all employee agreements and records.'],
        ['name' => 'Executive HR advisory & AI workflows', 'pillar' => 'Policy & Documentation', 'note' => 'Dedicated HR lead backed by specialist advisors and workflow automation.'],
        ['name' => 'Candidate sourcing and shortlisting', 'pillar' => 'Recruitment', 'note' => 'Role scoping, CV screening, and vetted shortlists within monthly quotas.'],
        ['name' => 'Structured interview coordination', 'pillar' => 'Recruitment', 'note' => 'Scheduled hiring manager interviews with standardized assessment scorecards.'],
        ['name' => 'New-hire onboarding execution', 'pillar' => 'Recruitment', 'note' => 'Document verification, contract execution, and structured Day-1 orientation.'],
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
            'footer_tagline' => 'Emplowise · Strategically Managing People & Resources',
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
            'kicker' => 'Direct reply',
            'subheadline' => 'We actually reply instead of your email being ignored.',
            'form_topics' => [
                'Custom Message / Query',
                'Cost Calculation / Retainer',
                'Free HR Audit',
                'Partnership Inquiry',
            ],
            'form_submit' => 'Send message',
            'form_note' => 'Emplowise does not collect data passively. Your details are used only to reply to this query.',
            'rush_kicker' => 'In a rush?',
            'rush_heading' => 'Emplowise Visiting Card',
            'founder_name' => 'Abdul Hadi',
            'founder_email' => 'abdulhadi.45879@gmail.com',
            'founder_done' => 'Founder email copied.',
            'desk_label' => 'Official HR Desk',
            'email' => 'hello@emplowise.com',
            'email_write' => 'Email Emplowise',
            'copy_label' => 'Copy email',
            'copy_done' => 'Email copied.',
            'copy_fail' => 'Copy failed. Select the address and copy it manually.',
            'fact_hours_label' => 'Hours',
            'fact_hours' => 'Mon-Fri, 9:00-18:00 PKT',
            'fact_reply_label' => 'Reply standard',
            'fact_reply' => 'Within 1 business day',
            'fact_base_label' => 'Base',
            'fact_base' => 'Karachi, Pakistan · Remote',
            'looking_kicker' => 'Quick routes',
            'looking_heading' => 'Are you looking for...',
            'looking_cost_cta' => 'Cost calculations',
            'looking_audit_cta' => 'Are you looking for a free audit?',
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
                        'id' => 'ai-policy',
                        'heading' => 'AI as a feature policy',
                        'paragraphs' => [
                            'Emplobot runs on a deterministic local dataset by default. When you toggle AI On and provide your own free Groq API key, that key stays strictly inside your browser storage and queries go directly from your browser to Groq.',
                            'Emplowise never stores, logs, or collects your Groq API key, and your EmploStart CV or Join-the-Team resume check runs locally inside your browser.',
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
            'showcase_lede' => 'Click any card below to flip between photo front and football jersey. Led by Abdul Hadi (#10), with Muhammad Farooq (#11), Umama Jamal (#03), and Coach & Advisor Muhammad Ali (#09).',
            'live_badge' => 'Squad Card',
            'focus_label' => 'Position',
            'chart_label' => 'Leadership structure',
            'chart_aria' => 'Team structure: co-founders and coach & advisor alongside the founder',
            'panel_note' => 'Click any card to rotate between front profile and numbered jersey back.',
            'photo_todo' => 'TODO: replace portrait slot with confirmed team headshot.',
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
                    'email' => 'abdulhadi.45879@gmail.com',
                    'linkedin' => null,
                    'portfolio' => null,
                    'bio_todo' => null,
                ],
                [
                    'id' => 'farooq',
                    'num' => '11',
                    'jersey_name' => 'FAROOQ',
                    'name' => 'Muhammad Farooq',
                    'role' => 'Co-Founder',
                    'focus' => 'Managing Director & Drafting',
                    'portrait' => 'img/team/placeholder-farooq.png',
                    'portrait_webp' => 'img/team/placeholder-farooq-840.webp',
                    'portrait_webp_small' => 'img/team/placeholder-farooq-420.webp',
                    'alt' => 'Football jersey number 11 for Muhammad Farooq',
                    'bio' => 'Co-leads Emplowise management, policy drafting, employment contracts, and compliance structure as client headcounts scale.',
                    'email' => null,
                    'linkedin' => null,
                    'portfolio' => null,
                    'bio_todo' => null,
                ],
                [
                    'id' => 'umama',
                    'num' => '03',
                    'jersey_name' => 'JAMAL',
                    'name' => 'Umama Jamal',
                    'role' => 'Co-Founder',
                    'focus' => 'Managing Director & Research',
                    'portrait' => 'img/team/placeholder-umama.png',
                    'portrait_webp' => 'img/team/placeholder-umama-840.webp',
                    'portrait_webp_small' => 'img/team/placeholder-umama-420.webp',
                    'alt' => 'Football jersey number 03 for Umama Jamal',
                    'bio' => 'Co-leads Emplowise management, workplace research, assessments, and team wellbeing systems that managers can act on directly.',
                    'email' => null,
                    'linkedin' => null,
                    'portfolio' => null,
                    'bio_todo' => null,
                ],
                [
                    'id' => 'ali',
                    'num' => '09',
                    'jersey_name' => 'ALI',
                    'name' => 'Muhammad Ali',
                    'role' => 'Coach & Advisor',
                    'focus' => 'Brand Manager & Product Designer',
                    'portrait' => 'img/team/placeholder-ali.png',
                    'portrait_webp' => 'img/team/placeholder-ali-840.webp',
                    'portrait_webp_small' => 'img/team/placeholder-ali-420.webp',
                    'alt' => 'Football jersey number 09 for Muhammad Ali',
                    'bio' => 'Coaches leadership on brand coherence, product design, and long-term governance across Emplowise and EmploStart.',
                    'email' => null,
                    'linkedin' => null,
                    'portfolio' => null,
                    'bio_todo' => null,
                ],
            ],
            'cta_heading' => 'Work with the team behind the structure.',
            'cta_body' => 'Bring a people problem, a payroll question, or a policy gap. The first conversation is a free HR audit, not a pitch.',
        ],

        'what-we-are-building' => [
            'breadcrumb' => 'Custom AI ERPs',
            'kicker' => 'Local software + AI support',
            'banner' => 'These are all local softwares with AI-based support.',
            'hero_sub' => 'Enterprise ERPs cost tens of thousands of dollars and take months to set up. We build lean, custom AI ERP workflows around your actual payroll, leave, approvals, and staff data.',
            'cta' => 'Request a Custom AI ERP Audit',
            'cta_note' => 'Included as an optional add-on or scoped directly after your Free HR Audit with zero bloated software licences.',
            'modules_heading' => 'Three affordable custom AI ERP pillars.',
            'modules_lede' => 'Built to fit your exact workflows instead of forcing your team into rigid, overpriced enterprise software.',
            'module_status' => 'Custom build',
            'modules' => [
                [
                    'name' => 'Payroll & Attendance ERP',
                    'icon' => 'payroll',
                    'body' => 'Connects attendance, leave approvals, and salary adjustments into one clean monthly run, flagging errors before payday.',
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
                'caption' => 'Tailored to your company size and workflows with no expensive per-seat enterprise fees.',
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
            'aria_label' => 'Emplobot assistant',
            'title' => 'Emplobot',
            'sub' => 'Query processor · English & Roman Urdu',
            'close' => 'Close chat',
            'reset' => 'Clear',
            'intro' => 'Ask Emplobot about Payroll, Performance Management, Policy, Recruitment, PKR tiers, or EmploStart.',
            'quick' => [
                ['label' => 'Pricing', 'query' => 'What do the packages cost?'],
                ['label' => '4 HR Pillars', 'query' => 'What are your four HR pillars?'],
                ['label' => 'EmploStart', 'query' => 'What is EmploStart?'],
            ],
            'input_label' => 'Your question',
            'send' => 'Ask',
            'note' => 'Verified facts only · Emplowise does not collect data.',
            'launcher' => 'Emplobot',
        ],

        // === PAGE: HOME ===
        'home' => [
            'kicker' => 'USP · Remote HR for SMEs & Startups',
            'meet_label' => 'Meet Emplowise',
            'curiosity_questions' => [
                'Does your project manager complain about handling recruitment?',
                'Still hunting for an ERP that actually handles employee complaints?',
                'Who stays up drafting offer letters the night a hire says yes?',
                'If a lead asks why their raise stalled, where is their scorecard?',
                'How many WhatsApp threads does payroll still take every month?',
                'When a key manager leaves, does the playbook leave with them?',
                'Why do enterprise HR suites cost more than another teammate\'s salary?',
                'Which signed handbook settles a workplace dispute in five minutes flat?',
                'Why are your builders screening raw CVs instead of shipping product?',
                'What if hiring, payroll, reviews, and policies ran on one flat fee?',
            ],
            'hero_sub' => 'Payroll, performance, policy, and hiring run on fixed PKR monthly retainers, built for lean growing teams.',
            'hero_more' => 'Why teams switch',
            'rotator_prefix' => 'Built for SMEs & Startups',
            'tagline' => 'Helping SMEs & Startups manage their resources, talent, and prospects strategically.',
            'cta_primary' => 'Start with a cost calculation',
            'cta_secondary' => 'Book a call',
            'mvp' => [
                'kicker' => 'The MVP',
                'title' => 'What every monthly retainer delivers immediately',
                'badge' => 'Live scope',
                'rows' => [
                    ['label' => 'Starter · Up to 20 staff', 'detail' => '3 monthly hires included + payroll inputs & baseline rules', 'value' => 'PKR 40k/mo'],
                    ['label' => 'Business · Up to 50 staff', 'detail' => '5–7 hires included + KPI appraisals & full SOPs', 'value' => 'PKR 75k/mo'],
                    ['label' => 'Custom & AI ERP · 50+ or tailored', 'detail' => 'Flexible slider scope + optional 5-day written trial', 'value' => '40k–120k'],
                ],
            ],
            'research' => [
                'kicker' => 'Research Finding & Case Studies',
                'heading' => 'Consolidating 7+ disconnected HR tools lifts operational output by 25%.',
                'finding_stat' => '+25%',
                'finding_label' => 'Output lift benchmark (Urban\'s Group AI-First Operations study)',
                'finding_body' => 'Growing SMEs commonly manage attendance, contracts, hiring, and sheets across 7+ tools under one overloaded 9-to-5 hire. Unifying people operations under one accountable team achieves a 50–70% operational cost spread (US BLS vs. Pakistan benchmark) and stabilizes core HR records in 30 days.',
                'cta' => 'See case studies & calculate your cost',
                'cases' => [
                    ['code' => 'FINDING 01', 'metric' => '+25% Output', 'title' => 'Unified HR rhythm vs. 7+ disconnected tools', 'summary' => 'Replaces scattered spreadsheets with one monthly payroll, hiring, and review calendar.'],
                    ['code' => 'FINDING 02', 'metric' => '50–70% Spread', 'title' => 'Fixed PKR tiers vs. fixed single-hire overhead', 'summary' => 'Eliminates agency per-hire fees with 3–7 monthly recruitments built directly into Starter and Business.'],
                    ['code' => 'FINDING 03', 'metric' => '30-Day Setup', 'title' => 'From verbal habits to written KPIs & contracts', 'summary' => 'File audit Week 1, clean payroll + templates Week 2, hiring & KPIs live Week 4 (with 5-day trial option).'],
                ],
            ],
            'strip_label' => 'Confirmed services',
            'pillars' => [
                'kicker' => 'What Emplowise Does',
                'lede' => 'Four dedicated HR functions delivered under one monthly retainer.',
                'rows' => [
                    ['slug' => 'payroll', 'num' => '01', 'title' => 'Payroll', 'desc' => 'Monthly payroll schedules, attendance verification, overtime math, and payslip delivery.'],
                    ['slug' => 'performance', 'num' => '02', 'title' => 'Performance Management', 'desc' => 'Quarterly KPI scorecards, structured appraisals, PIPs, and monthly management reports.'],
                    ['slug' => 'policy', 'num' => '03', 'title' => 'Policy & Documentation', 'desc' => 'Employee handbooks, compliant employment contracts, indexed records, and HR advisory.'],
                    ['slug' => 'recruitment', 'num' => '04', 'title' => 'Recruitment', 'desc' => 'Role scoping, candidate screening, vetted interview shortlists (3–10+/mo), and onboarding.'],
                ],
                'card_link' => 'View full scope',
            ],
            'emplostart_build' => [
                'kicker' => 'What Emplowise Is Building',
                'heading' => 'Emplowise is building EmploStart.',
                'body' => 'Same strategy into career readiness serving as an enabler of fair wages or jobs.',
                'cta' => 'See what EmploStart unlocks',
            ],
            'pricing' => [
                'kicker' => 'Monthly retainers',
                'heading' => 'Priced by headcount, published on the page.',
                'lede' => 'Starter is PKR 40,000 a month for up to 20 staff. Business is PKR 75,000 for up to 50.',
                'tag' => 'Core tier',
                'inclusions_line' => 'Inclusions: confirmed in writing before kickoff.',
                'link' => 'See HR outsourcing pricing in Pakistan',
                'note' => 'Prices are monthly retainers in PKR.',
            ],
            'student' => [
                'kicker' => 'Free career modules',
                'heading' => 'Six modules. One method. No account. No cost.',
                'lede' => 'EmploStart runs in your browser.',
                'cta_prompts' => 'Open the :count letters',
                'cta_ats' => 'Score your resume',
            ],
            'cta_band' => [
                'heading' => 'Start with a cost calculation.',
                'primary' => 'Book a call',
                'secondary' => 'Why teams pick Emplowise',
            ],
        ],

        // === PAGE: WHAT WE ARE ===
        'what-we-are' => [
            'breadcrumb' => 'Our Story',
            'why_kicker' => 'Why Emplowise',
            'started_kicker' => 'How we started',
            'started_heading' => 'Built between two broken extremes.',
            'different_kicker' => 'What we do different',
            'different_heading' => 'Accountable remote HR, without enterprise bloat.',
            'different_points' => [
                ['label' => 'Vs. Informal HR', 'detail' => 'Written contracts, fixed attendance cut-offs, and SOPs replacing founder guesswork.'],
                ['label' => 'Vs. Enterprise Consultancies', 'detail' => 'Published monthly PKR retainers and a named HR rep instead of billable advice-only decks.'],
                ['label' => 'Direct Access', 'detail' => 'Founder and CEO direct alignment backed by specialist HR, legal, and brand coaching.'],
            ],
            'team_banner_kicker' => 'The Squad',
            'team_banner_heading' => 'Meet the four leaders running Emplowise.',
            'team_banner_cta' => 'Open Team Player Cards',
            'category_line' => 'Category: :category · Base: Karachi, :market (remote delivery).',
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
            'kicker' => '4-pillar corporate HR stack',
            'pillar_label' => 'Pillar',
            'pillar_link' => 'Start with a cost calculation',
            'checks' => 'Operational scope',
            'stack' => [
                'kicker' => 'Service architecture',
                'heading' => 'Four core HR pillars under one accountable team.',
                'lede' => 'Each pillar covers a defined corporate function on a predictable monthly schedule.',
                'cta_calc' => 'Start with a cost calculation',
                'cta_tabs' => 'Inspect all 14 services',
                'layers' => [
                    ['num' => '01', 'title' => 'Payroll', 'desc' => 'Monthly salary sheets, leave logs, overtime math, and deduction schedules.', 'target' => '#payroll'],
                    ['num' => '02', 'title' => 'Performance Management', 'desc' => 'Role scorecards, structured appraisals, PIPs, and monthly executive reports.', 'target' => '#performance'],
                    ['num' => '03', 'title' => 'Policy & Documentation', 'desc' => 'Employee handbooks, contracts, indexed files, and compliance advisory.', 'target' => '#policy'],
                    ['num' => '04', 'title' => 'Recruitment', 'desc' => 'Role briefs, CV screening, interview shortlists, and Day-1 onboarding.', 'target' => '#recruitment'],
                ],
            ],
            'tabs' => [
                'heading' => 'Explore services by pillar',
                'lede' => 'Select a pillar to inspect defined deliverables, or review all 14 services together.',
                'all_label' => 'All 14 Services',
                'cols' => ['Service', 'Operational execution', 'Formal deliverable'],
            ],
            'catalogue' => [
                'kicker' => 'Service schedule',
                'lede' => 'Standardized across four HR pillars before kickoff.',
                'table' => ['Pillar', 'Service', 'Operational execution'],
                'note' => 'All fourteen services are confirmed in writing prior to retainer commencement.',
            ],
            'method' => [
                'kicker' => 'Delivery methodology',
                'heading' => 'Four structured stages from review to governance.',
                'lede' => 'Every pillar follows the same four-stage operational rhythm.',
            ],
            'outcomes' => [
                'kicker' => 'Operational outcomes',
                'heading' => 'What structured HR establishes.',
                'lede' => 'Baseline metrics and monthly reporting targets are formalized in writing prior to launch.',
                'cta' => 'Start with a cost calculation',
            ],
            'cost_calc' => [
                'kicker' => 'Cost Calculator',
                'heading' => 'Estimate monthly HR cost before scheduling a call.',
                'lede' => 'Compare current internal HR overhead against our fixed corporate retainers.',
                'cta_cases' => 'View case studies & book a call',
                'cta_pricing' => 'Compare fixed packages',
            ],
            'case_studies' => [
                'kicker' => 'Case Studies & Verified Benchmarks',
                'heading' => 'Operational impact of consolidated HR workflows.',
                'lede' => 'Industry benchmarks and our 30-day implementation structure.',
                'cards' => [
                    [
                        'tag' => 'Benchmark · Output',
                        'metric' => '+25% Team Output',
                        'title' => 'Consolidating 7+ disconnected HR tools',
                        'problem' => 'Fragmented spreadsheets slow payroll, leave tracking, and hiring approvals.',
                        'action' => 'Centralize Payroll, Policy, and Recruitment into one monthly operating schedule.',
                        'result' => 'Published benchmarks link unified workflows to +25% operational output.',
                    ],
                    [
                        'tag' => 'Benchmark · Cost Spread',
                        'metric' => '50–70% Cost Spread',
                        'title' => 'Fixed retainer vs. internal hiring overhead',
                        'problem' => 'Full-time salaries, software tools, and agency fees raise fixed unit cost.',
                        'action' => 'Deploy PKR 40k–75k retainers with 3–7 monthly recruitments included.',
                        'result' => 'BLS vs. Pakistan operational data shows 50–70% cost efficiency.',
                    ],
                    [
                        'tag' => '30-Day Implementation',
                        'metric' => '30-Day Stabilization',
                        'title' => 'Standardizing contracts, payroll, and KPIs',
                        'problem' => 'Informal tracking delays payroll approvals and weakens compliance records.',
                        'action' => 'Week 1 audit; Week 2 SOP & payroll setup; Weeks 3–4 hiring & KPIs live.',
                        'result' => 'Formalized baseline with an optional 5-day written trial charter.',
                    ],
                ],
                'cta_heading' => 'Apply these benchmarks to your organization.',
                'cta_sub' => 'Review your estimate in a focused call with our Karachi operations lead.',
                'cta_book' => 'Book a call',
                'cta_audit_note' => 'Standalone diagnostic available separately via our Free HR Audit.',
            ],
        ],

        // === PAGE: WHY EMPLOWISE ===
        'why-emplowise' => [
            'breadcrumb' => 'Why Us',
            'kicker' => 'Corporate pricing & scope',
            'why' => [
                'kicker' => 'Commercial structure',
                'heading' => 'One accountable HR partner with transparent corporate pricing.',
                'lede' => 'Every tier defines headcount coverage, included monthly recruitments, and monthly retainer rates upfront.',
                'cards' => [
                    ['title' => 'Remote execution', 'text' => 'Payroll, Performance Management, Policy, and Recruitment delivered remotely without office overhead.'],
                    ['title' => 'Dedicated ownership', 'text' => 'One assigned HR representative backed by specialist legal and research advisors.'],
                    ['title' => 'Published retainers', 'text' => 'Clear monthly PKR rates and included feature sets confirmed prior to engagement.'],
                ],
            ],
            'tag' => 'Core tier',
            'pricing' => [
                'kicker' => 'Monthly retainers',
                'lede' => 'Fixed corporate retainers tailored by team size, alongside a flexible custom package.',
                'foot' => 'Services come from the confirmed catalogue. Deliverables per tier are confirmed in writing after your Free HR Audit.',
            ],
            'button_quote' => 'Book custom call',
            'button_audit' => 'Book a call',
            'logic' => [
                'kicker' => 'Pricing structure rationale',
                'heading' => 'How each retainer tier is structured.',
                'lede' => 'Predictable monthly fees without per-hire agency markups or fragmented software licenses.',
                'points' => [
                    ['num' => '01', 'title' => 'Operational efficiency over internal bloat', 'text' => 'Starter (PKR 40k) and Business (PKR 75k) replace multi-tool admin cost with one specialized HR team.'],
                    ['num' => '02', 'title' => 'Included recruitment quotas', 'text' => 'Starter includes 3 hires and Business includes 5–7 hires per month within the flat retainer.'],
                    ['num' => '03', 'title' => 'Standardized fixed terms', 'text' => 'Fixed Starter and Business pricing ensures uniform SLAs and immediate onboarding without prolonged negotiation.'],
                    ['num' => '04', 'title' => 'Custom scale & 5-day trial charter', 'text' => 'Slide PKR 40k–120k for 3–10+ hires or AI workflows, backed by an optional 5-day 1-page trial charter.'],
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
            'kicker' => 'A free career method',
            'brand_title' => 'EmploStart',
            'tagline' => 'Give your career a lifeline',
            'curiosity_questions' => [
                'The job market is the problem, you are not. Ready to fix your LinkedIn without a hassle?',
                'Thirty applications sent, and your inbox is still quiet?',
                'Years of delivery behind you, yet your LinkedIn headline reads like a template?',
                'Changing industries without starting over: how does past proof count?',
                'Why hand over personal data or pay fees just to check your CV?',
                'When asked to walk through your impact, which three resume lines prove it?',
                'Is your blocker a skill gap, or how your LinkedIn and proof are packaged?',
                'Staring at a blank page at midnight: where do strong applications begin?',
                'Take care of your LinkedIn profile without a hassle, right inside your browser.',
                'If your career vault stayed 100% inside your browser, what changes?',
            ],
            'burning_question' => 'The job market is the problem, you are not.',
            'method_badge' => 'A Free Career Method',
            'launch_cta' => 'Open EmploStart',
            'launch_note' => 'Zero paywalls, zero tracking, runs locally in your browser.',
            'looks_kicker' => 'Three surfaces · Three display themes',
            'looks_heading' => 'Desktop app, mobile native app, and web app across all three looks.',
            'looks' => [
                [
                    'surface' => 'Desktop App',
                    'theme' => 'Obsidian Dark',
                    'class' => 'look-card--desktop',
                    'webp' => 'img/emplostart-look-desktop-dark.webp',
                    'png' => 'img/emplostart-look-desktop-dark.png',
                    'width' => 1280,
                    'height' => 800,
                    'alt' => 'EmploStart Desktop App look in Obsidian Dark theme showing the 4-quadrant Profile Dashboard',
                    'caption' => 'Desktop App · Obsidian Dark dashboard with survey-unlocked workspace.',
                ],
                [
                    'surface' => 'Web App',
                    'theme' => 'Paper Light',
                    'class' => 'look-card--web',
                    'webp' => 'img/emplostart-look-web-light.webp',
                    'png' => 'img/emplostart-look-web-light.png',
                    'width' => 1280,
                    'height' => 800,
                    'alt' => 'EmploStart Web App look in Paper Light theme showing the post-splash Survey screen',
                    'caption' => 'Web App · Paper Light high-contrast view running straight in your browser.',
                ],
                [
                    'surface' => 'Mobile Native App',
                    'theme' => 'True AMOLED',
                    'class' => 'look-card--mobile',
                    'webp' => 'img/emplostart-look-mobile-amoled.webp',
                    'png' => 'img/emplostart-look-mobile-amoled.png',
                    'width' => 390,
                    'height' => 760,
                    'alt' => 'EmploStart Mobile Native App look in True AMOLED pitch black theme with bottom tab navigation',
                    'caption' => 'Mobile Native App · True AMOLED (#000000) with 5-tab bottom bar.',
                ],
                [
                    'surface' => 'Desktop App',
                    'theme' => 'Obsidian Dark',
                    'class' => 'look-card--desktop',
                    'webp' => 'img/emplostart-look-desktop-dark-2.png',
                    'png' => 'img/emplostart-look-desktop-dark-2.png',
                    'width' => 1280,
                    'height' => 800,
                    'alt' => 'EmploStart Desktop App Career Tools hub in Obsidian Dark theme',
                    'caption' => '',
                ],
                [
                    'surface' => 'Web App',
                    'theme' => 'Paper Light',
                    'class' => 'look-card--web',
                    'webp' => 'img/emplostart-look-web-light-2.png',
                    'png' => 'img/emplostart-look-web-light-2.png',
                    'width' => 1280,
                    'height' => 800,
                    'alt' => 'EmploStart Web App expanded Profile graphs in Paper Light theme',
                    'caption' => '',
                ],
                [
                    'surface' => 'Mobile Native App',
                    'theme' => 'True AMOLED',
                    'class' => 'look-card--mobile',
                    'webp' => 'img/emplostart-look-mobile-amoled-2.png',
                    'png' => 'img/emplostart-look-mobile-amoled-2.png',
                    'width' => 390,
                    'height' => 760,
                    'alt' => 'EmploStart Mobile Native App Career Tools hub in True AMOLED theme',
                    'caption' => '',
                ],
            ],
            'paths_label' => 'Four methods, one purpose',
            'paths' => [
                ['title' => 'Expert Advice', 'text' => 'Research-backed career clarity without noise.'],
                ['title' => 'Coaching', 'text' => 'Preparation makes perfect.'],
                ['title' => 'Mentorship', 'text' => 'Playbooks, blogs, bite-size videos, and 1-to-1 sessions via chat, call, or video.'],
                ['title' => 'Career Pivot', 'text' => 'It is time to rethink a new career.'],
            ],
            'explainer' => [
                'kicker' => 'What is EmploStart',
                'heading' => 'Career readiness right in your browser.',
                'body' => 'Turn a short survey and your CV into a private dashboard across Profile, Helping Hand, Videos, Resources, and Tools.',
            ],
            'modules_kicker' => 'Core tools',
            'modules_heading' => 'Four tools built for your next move.',
            'modules_lede' => 'Plain inputs and deterministic local outputs.',
            'modules_live' => 'Open in App',
            'library_kicker' => '14 letters · EMPLOWISE × START',
            'library_heading' => 'Fourteen prompts behind the method.',
            'library_lede' => 'EMPLOWISE builds proof; START converts it into offers and pivots.',
            'library_tracks' => [
                ['name' => 'EMPLOWISE', 'range' => 'P01–P09', 'promise' => 'Evidence, positioning, ATS resume and outreach'],
                ['name' => 'START', 'range' => 'P10–P14', 'promise' => 'Interviews, fair offers, upskilling and pivots'],
            ],
            'library_link' => 'Open 14 letters in App',
            'where_kicker' => 'AI & Account Control',
            'where_heading' => 'AI is off by default.',
            'where_lede' => 'Stay local-only or opt in when you choose.',
            'where_local_heading' => 'Local Only (Default)',
            'where_local' => [
                'Every tool runs offline inside your browser.',
                'No account required and zero automatic uploads.',
            ],
            'where_ai_heading' => 'Optional AI or Account',
            'where_ai' => [
                'Opt in explicitly; keep full ownership of your data.',
                'Only the prompt you approve leaves your device.',
            ],
            'where_note' => 'No tracking ads or data selling.',
            'intake_kicker' => 'Get started',
            'intake_heading' => 'Start now or ask for a demo.',
            'intake_lede' => 'Open the survey or book a walkthrough.',
            'intake_lanes' => [
                [
                    'title' => 'Start with a questionnaire',
                    'desc' => 'Pick your lane or upload your CV in two minutes.',
                    'detail' => 'Builds your local dashboard with no account.',
                    'cta' => 'Open Questionnaire',
                    'type' => 'app',
                ],
                [
                    'title' => 'Ask for a demo',
                    'desc' => 'Schedule a walkthrough for your campus or team.',
                    'detail' => 'Reach our team directly on the contact page.',
                    'cta' => 'Ask for Demo',
                    'type' => 'demo',
                ],
            ],
            'cta_band' => [
                'heading' => 'Explore playbooks, reading lists, or common questions about EmploStart.',
                'primary' => 'EmploStart Resources',
                'secondary' => 'EmploStart FAQ',
            ],
            'footer_only' => [
                'desc' => 'Local-first career tools by Emplowise.',
                'home_title' => 'Parent Platform',
                'home_link' => 'Visit Emplowise HR Services',
                'nav_title' => 'EmploStart Links',
                'resources_link' => 'EmploStart Resources',
                'faq_link' => 'EmploStart FAQ',
                'demo_link' => 'Ask for a Demo',
            ],
        ],

        // === PAGE: FAQ ===
        'faq' => [
            'breadcrumb' => 'FAQ',
            'kicker' => ':count questions, :groups categories',
            'search_placeholder' => 'Search pricing, audit, recruitment, payroll...',
            'search_label' => 'Search frequently asked questions',
            'clear_search' => 'Clear the search',
            'filter_all' => 'All',
            'answers_suffix' => 'answers',
            'empty' => 'No answer matches that search. Try a broader term, ask Emplobot, or get in touch.',
            'assistant' => [
                'kicker' => 'Direct answers',
                'heading' => 'Still have a specific HR question?',
                'badge' => 'Verified data only',
                'body' => 'Ask Emplobot for instant answers from verified Emplowise records, or get in touch directly with our team.',
                'button' => 'Ask Emplobot',
            ],
            'cta_band' => [
                'heading' => 'Need a direct written answer for your team?',
                'primary' => 'Get in touch',
                'secondary' => 'Ask Emplobot',
            ],
        ],

        // === PAGE: TESTIMONIALS ===
        'testimonials' => [
            'breadcrumb' => 'Testimonials',
            'lede' => 'Published benchmarks verify how structured HR performs, paired with verified client testimonial slots as written reviews are cleared for release.',
            'benchmarks' => [
                [
                    'tag' => 'Benchmark · Operational Lift',
                    'stat' => '+25% Output',
                    'title' => 'Consolidated HR Operations Study',
                    'detail' => 'Replacing 7+ disconnected attendance, spreadsheet, and hiring tools with one accountable schedule lifts operational output by 25% (Urban\'s Group AI-First Operations benchmark).',
                ],
                [
                    'tag' => 'Benchmark · Unit Cost',
                    'stat' => '50-70% Spread',
                    'title' => 'Fixed Retainers vs. In-House + Agency Fees',
                    'detail' => 'Published US BLS vs. Pakistan operational benchmarks show a 50-70% operational cost spread when core HR and hiring run on predictable monthly retainers.',
                ],
                [
                    'tag' => 'Benchmark · Stabilization',
                    'stat' => '30-Day Rollout',
                    'title' => 'From Verbal Habits to Written KPIs',
                    'detail' => 'Week 1 file audit, Week 2 payroll calendar and written contract suite, and Week 4 live scorecards backed by a 5-day trial charter.',
                ],
            ],
            'slots_heading' => 'Published Client Testimonial Slots',
            'slots_note' => 'Emplowise publishes only written, signed client reviews. Verified client stories drop directly into these slots upon written sign-off.',
            'slots' => [
                [
                    'code' => 'CLIENT REVIEW · 01',
                    'segment' => 'Early-Stage SaaS / Product Studio (Starter Tier · 12-20 Staff)',
                    'quote' => 'Verified client quote slot reserved for confirmed Starter retainer partner upon written release sign-off.',
                    'scope' => 'Payroll Reconciliation · Contracts · 3 Monthly Hires',
                ],
                [
                    'code' => 'CLIENT REVIEW · 02',
                    'segment' => 'Scaling B2B Agency / Operations SME (Business Tier · 25-50 Staff)',
                    'quote' => 'Verified client quote slot reserved for confirmed Business retainer partner upon written release sign-off.',
                    'scope' => 'Quarterly KPI Appraisals · Handbook & SOPs · 5-7 Monthly Hires',
                ],
                [
                    'code' => 'CLIENT REVIEW · 03',
                    'segment' => 'Multi-Team Enterprise (Custom AI ERP + Retainer)',
                    'quote' => 'Verified client quote slot reserved for custom HR + local software deployment upon written release sign-off.',
                    'scope' => 'Custom Retainer · Local AI Check-In & Sales Scorecards · 5-Day Trial',
                ],
            ],
        ],

        // === PAGE: OUR PARTNERS ===
        'our-partners' => [
            'breadcrumb' => 'What Made Emplowise Possible?',
            'lede' => 'Scroll through or use the controls to inspect the four core pillars, crest, and links for each partner behind Emplowise.',
            'stage_aria' => 'What made Emplowise possible horizontal partner showcase',
            'cross_route' => 'partners-wanted',
            'cross_label' => 'See Partners We Want',
            'cards' => [
                [
                    'num' => '01',
                    'monogram' => 'ADV',
                    'crest_label' => 'Advegen Crest',
                    'company' => 'Advegen',
                    'role' => 'Branding Partner',
                    'summary' => 'Advegen partnered with Emplowise as our Branding Partner to shape a sharp, authoritative corporate HR identity.',
                    'pillars' => [
                        ['num' => '01', 'label' => 'Brand Foundation', 'detail' => 'Corporate positioning, naming hierarchy, and visual system direction for Emplowise.'],
                        ['num' => '02', 'label' => 'Core Specialty', 'detail' => 'Corporate brand systems and strategic identity architecture for B2B firms.'],
                        ['num' => '03', 'label' => 'Emplowise Scope', 'detail' => 'Brand foundation, tone alignment, and institutional visual positioning.'],
                        ['num' => '04', 'label' => 'SME Outcome', 'detail' => 'Delivers a clear, credible corporate image before enterprise sales conversations.'],
                    ],
                    'website' => null,
                    'links' => [],
                    'cta_label' => 'Connect via Emplowise',
                ],
                [
                    'num' => '02',
                    'monogram' => 'ARC',
                    'crest_label' => 'Arch Crest',
                    'company' => 'Arch',
                    'role' => 'Graphics Partner',
                    'summary' => 'Arch serves as Graphics Partner, translating Emplowise standards into clean visual collateral and communication assets.',
                    'pillars' => [
                        ['num' => '01', 'label' => 'Visual Craft', 'detail' => 'Structured presentation graphics, editorial layouts, and clean asset execution.'],
                        ['num' => '02', 'label' => 'Core Specialty', 'detail' => 'Brand graphics, visual collateral, and print-ready corporate documents.'],
                        ['num' => '03', 'label' => 'Emplowise Scope', 'detail' => 'Collateral graphics, deck visuals, and visual clarity across client deliverables.'],
                        ['num' => '04', 'label' => 'SME Outcome', 'detail' => 'Keeps handbooks, pitch materials, and executive briefs visually unified.'],
                    ],
                    'website' => null,
                    'links' => [],
                    'cta_label' => 'Connect via Emplowise',
                ],
                [
                    'num' => '03',
                    'monogram' => 'ARK',
                    'crest_label' => 'Ark Media Crest',
                    'company' => 'Ark Media',
                    'role' => 'Content Marketing Partner',
                    'summary' => 'Ark Media powers content marketing collaboration so SME founders and HR decision-makers discover practical people operations advice.',
                    'pillars' => [
                        ['num' => '01', 'label' => 'Audience Reach', 'detail' => 'B2B editorial distribution built to reach SME founders and operations leads.'],
                        ['num' => '02', 'label' => 'Core Specialty', 'detail' => 'Content marketing workflows, B2B storytelling, and campaign planning.'],
                        ['num' => '03', 'label' => 'Emplowise Scope', 'detail' => 'People-operations messaging, educational campaigns, and inbound visibility.'],
                        ['num' => '04', 'label' => 'SME Outcome', 'detail' => 'Brings plain-language HR playbooks to growing teams before crises happen.'],
                    ],
                    'website' => null,
                    'links' => [],
                    'cta_label' => 'Connect via Emplowise',
                ],
            ],
        ],

        // === PAGE: PARTNERS WANTED ===
        'partners-wanted' => [
            'breadcrumb' => 'Emplowise Wants to Partner With?',
            'lede' => 'Scroll horizontally or use the buttons to review the four-pillar profile, crest, and links for each partner slot we are inviting.',
            'stage_aria' => 'Emplowise wants to partner with horizontal partner showcase',
            'cross_route' => 'our-partners',
            'cross_label' => 'What Made Emplowise Possible?',
            'cards' => [
                [
                    'num' => '01',
                    'monogram' => 'SFQ',
                    'crest_label' => 'Softiqo Crest',
                    'company' => 'Softiqo',
                    'role' => 'Software Partner',
                    'summary' => 'Softiqo leads our wanted roster as our target Software Partner to co-deliver lean, reliable local business software for growing teams.',
                    'pillars' => [
                        ['num' => '01', 'label' => 'Local Software Focus', 'detail' => 'Browser-first and desktop operational tools without bloated recurring seat fees.'],
                        ['num' => '02', 'label' => 'Core Specialty', 'detail' => 'Custom business applications, internal workflow tooling, and AI-supported helpers.'],
                        ['num' => '03', 'label' => 'Emplowise Scope', 'detail' => 'Joint delivery of attendance bots, check-in systems, and sales/HR trackers.'],
                        ['num' => '04', 'label' => 'SME Outcome', 'detail' => 'Practical operational software tailored for 10 to 100-person teams.'],
                    ],
                    'website' => null,
                    'links' => [],
                    'cta_label' => 'Initiate Partnership',
                ],
                [
                    'num' => '02',
                    'monogram' => 'TAX',
                    'crest_label' => 'Accounting & Tax Crest Slot',
                    'company' => 'Accounting & Tax Advisory Partner',
                    'role' => 'Statutory & Tax Partner',
                    'summary' => 'Open slot reserved for a vetted Pakistani accounting and statutory tax practice serving 10 to 100-person SMEs.',
                    'pillars' => [
                        ['num' => '01', 'label' => 'Statutory Compliance', 'detail' => 'Clean handoff from monthly Emplowise payroll sheets into statutory tax filings.'],
                        ['num' => '02', 'label' => 'Core Specialty', 'detail' => 'Pakistani payroll tax, EOBI/SESSI registrations, and SME monthly filings.'],
                        ['num' => '03', 'label' => 'Emplowise Scope', 'detail' => 'Verified statutory deduction schedules and compliant end-of-month closeouts.'],
                        ['num' => '04', 'label' => 'SME Outcome', 'detail' => 'Removes payroll-to-tax handoff errors for growing finance and founder teams.'],
                    ],
                    'website' => null,
                    'links' => [],
                    'cta_label' => 'Apply for This Slot',
                    'is_open_slot' => true,
                ],
                [
                    'num' => '03',
                    'monogram' => 'INC',
                    'crest_label' => 'Venture & Incubator Crest Slot',
                    'company' => 'Startup Incubator & Venture Partner',
                    'role' => 'Founder Network Partner',
                    'summary' => 'Open slot reserved for incubators, accelerators, and B2B founder communities building scalable teams across Pakistan.',
                    'pillars' => [
                        ['num' => '01', 'label' => 'Cohort Clinics', 'detail' => 'Structured HR readiness clinics covering contracts, payroll, and hiring plans.'],
                        ['num' => '02', 'label' => 'Core Specialty', 'detail' => 'Early-stage venture enablement, founder mentoring, and cohort operations.'],
                        ['num' => '03', 'label' => 'Emplowise Scope', 'detail' => 'Baseline HR audits, employee handbooks, and early recruitment shortlisting.'],
                        ['num' => '04', 'label' => 'SME Outcome', 'detail' => 'Helps funded cohorts scale headcount with clean contracts from Day 1.'],
                    ],
                    'website' => null,
                    'links' => [],
                    'cta_label' => 'Apply for This Slot',
                    'is_open_slot' => true,
                ],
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
                'meta' => 'PowerPoint file, 82 KB, 7 slides',
            ],
        ],
    ],

    /*
     * The /docs hub indexes every public document. Downloads are the built
     * Office files; routes point at the HTML editions where one exists.
     */
    'docs_index' => [
        'intro' => 'The Why of Emplowise: eight downloadable documents and live in-browser editions grouped by the question they answer.',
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
                        'tldr' => 'Locks Outfit + Plus Jakarta Sans fonts, Paper White (#FAFAF8), Obsidian (#090E0C), Pure AMOLED (#000000), Forest Emerald (#065F46), and zero-line tonal minimalism.',
                        'path' => 'downloads/Emplowise-Brand-Kit-2026.docx',
                        'download_label' => 'Download',
                    ],
                    [
                        'title' => 'Branding Guidelines 2026',
                        'desc' => 'Voice, evidence tiers, interface rules, and the naming lock.',
                        'tldr' => 'Sets plain-English corporate tone, strict Zero Fabrication guardrails, exact naming (Emplowise, EmploStart, Emplobot), and dual light/dark contrast minimums.',
                        'path' => 'downloads/Emplowise-Branding-Guidelines-2026.docx',
                        'download_label' => 'Download',
                    ],
                ],
            ],
            [
                'id' => 'commercial',
                'kicker' => 'Commercial',
                'heading' => 'What Emplowise sells, and the proof behind it.',
                'intro' => 'The company profile, the shipped-work portfolio, and the pitch deck. View any edition directly in your browser or download locally.',
                'items' => [
                    [
                        'title' => 'Company Profile 2026',
                        'desc' => 'Category, market, services, pricing, and scope in one profile.',
                        'tldr' => 'Summarizes Emplowise Karachi remote HR delivery across 4 HR pillars and 14 services, Starter/Business/Custom retainers, and leadership ownership.',
                        'path' => 'downloads/Emplowise-Company-Profile-2026.docx',
                        'download_label' => 'Download',
                    ],
                    [
                        'title' => 'Portfolio 2026',
                        'desc' => 'Repo-evidenced shipped work, with no invented clients.',
                        'tldr' => 'Documents live platform builds, EmploStart 6-engine browser suite, Free HR Audit workflow, and public benchmark standards without fake client logos.',
                        'path' => 'downloads/Emplowise-Portfolio-2026.docx',
                        'download_label' => 'Download',
                    ],
                    [
                        'title' => 'Pitch Deck 2026',
                        'desc' => 'Eight slides, one buyer question each, with speaker notes.',
                        'tldr' => 'Covers problem solved, 3 real SME examples, case benchmark, EmploStart, GTM strategy, competitive edge, and direct team contact in 7-8 concise slides.',
                        'path' => 'downloads/Emplowise-Pitch-Deck-2026.pptx',
                        'download_label' => 'Download',
                        'route' => 'pitch-deck',
                        'route_label' => 'View in browser',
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
                        'tldr' => 'Full 14-prompt EMPLOWISE x START sequence guiding CV parsing, LinkedIn rewrites, fair-wage checks, and pivot mapping locally in browser storage.',
                        'path' => 'downloads/Emplowise-Start-Prompt-Library-2026.docx',
                        'download_label' => 'Download',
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
                        'tldr' => 'Maps all active Laravel Blade routes, static Vercel/GitHub Pages compilation, security headers (CSP/HSTS), and responsive layout breakpoints.',
                        'path' => 'downloads/Emplowise-Website-Breakdown-2026.docx',
                        'download_label' => 'Download',
                    ],
                    [
                        'title' => 'Tool Stack 2026',
                        'desc' => 'Verified versions, commands, and the upgrade ledger.',
                        'tldr' => 'Lists PHP 8.3, Laravel 13, Vanilla JS, Web Animations API, Python Office generators, Playwright checks, and Groq optional client key setup.',
                        'path' => 'downloads/Emplowise-Tool-Stack-2026.docx',
                        'download_label' => 'Download',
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
        ['label' => 'Meet The Team', 'route' => 'team'],
        ['label' => 'Why Us', 'route' => 'why-emplowise'],
        ['label' => 'EmploStart', 'route' => 'emplostart'],
        ['label' => 'Where\'s AI', 'route' => 'what-we-are-building'],
        ['label' => 'Contact Us', 'route' => 'contact'],
    ],

    // Compact corporate footer keeping only the approved links.
    'footer_company' => [
        ['label' => 'Our collaborators', 'route' => 'our-partners'],
        ['label' => 'Support us', 'route' => 'partners-wanted'],
        ['label' => 'What is EmploStart?', 'route' => 'emplostart'],
        ['label' => 'Join the team at Emplowise', 'route' => 'join-the-team'],
    ],

    'footer_resources' => [
        ['label' => 'Dial the team', 'route' => 'contact'],
        ['label' => 'FAQ', 'route' => 'faq'],
        ['label' => 'AI Policy', 'route' => 'privacy', 'hash' => 'ai-policy'],
    ],
];
