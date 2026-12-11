import { readFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import vm from 'node:vm';

const root = join(dirname(fileURLToPath(import.meta.url)), '..', '..');
const datasetCode = readFileSync(join(root, 'public/js/bot-dataset.js'), 'utf8');
const chatCode = readFileSync(join(root, 'public/js/chat.js'), 'utf8');

const sandbox = {
    window: {
        location: { origin: 'https://emplowise.test' },
        matchMedia: () => ({ matches: false }),
        sessionStorage: { getItem: () => '', setItem: () => {} },
        requestIdleCallback: () => {},
        setTimeout: () => 0,
    },
    document: {
        getElementById: () => null,
        querySelector: () => null,
        addEventListener: () => {},
    },
    URL,
    Date,
};
sandbox.window.window = sandbox.window;

vm.runInNewContext(datasetCode, sandbox);
vm.runInNewContext(chatCode, sandbox);

const chat = sandbox.window.EmplowiseChat;
if (!chat || typeof chat.processQuery !== 'function') {
    console.error('FAIL: EmplowiseChat.processQuery missing');
    process.exit(1);
}

const checks = [
    { q: 'What does it cost for 15 staff?', expectText: /40,000/i, expectLink: '/what-we-do#cost-calculation' },
    { q: 'How much for 35 people and 5 hires?', expectText: /75,000/i, expectLink: '/why-emplowise' },
    { q: 'Quote for 85 employees and 8 hires', expectText: /Custom Retainer/i, expectLink: '/why-emplowise' },
    { q: 'What are your four HR pillars?', expectText: /Payroll.*Performance Management.*Policy & Documentation.*Recruitment/i, expectLink: '/what-we-do' },
    { q: 'How does Recruitment work?', expectText: /shortlist|Starter|Business/i, expectLink: '/what-we-do#recruitment' },
    { q: 'recrutment and salry slip', expectText: /Payroll|shortlist|screening|Salary/i },
    { q: 'What about Performance Management KPIs?', expectText: /scorecards|appraisals/i, expectLink: '/what-we-do#performance' },
    { q: 'Do you write company handbooks and policies?', expectText: /handbooks|contracts/i, expectLink: '/what-we-do#policy' },
    { q: 'Run a cost calculation', expectText: /Cost Calculator/i, expectLink: '/what-we-do#cost-calculation' },
    { q: 'Show me case studies or research findings', expectText: /\+25%|50-70%|30-day/i, expectLink: '/what-we-do#case-studies' },
    { q: 'Where is the pitch deck?', expectText: /7-slide|Pitch Deck/i, expectLink: '/pitch-deck' },
    { q: 'What is EmploStart?', expectText: /EmploStart|free/i, expectLink: '/emplostart' },
    { q: 'Tell me about your Custom AI ERP', expectText: /AI ERP/i, expectLink: '/what-we-are-building' },
    { q: 'Does Emplowise collect personal browsing data?', expectText: /does not collect/i, expectLink: '/privacy' },
    { q: 'How do I book a call?', expectText: /audit|trial|call|contact/i },
    { q: 'qeemat kya hai mahana?', expectText: /PKR 40,000/i, expectLink: '/why-emplowise' },
    { q: 'tankhwa aur hazri kaise hoti hai?', expectText: /Payroll|hazri/i, expectLink: '/what-we-do#payroll' },
    { q: '   ', expectMode: 'guard' },
    { q: 'founder@acme.pk for 35 staff trial', expectMode: 'guard' },
    { q: 'Write a React Python weather app for me', expectText: /HR|outside|focus/i },
];

let passed = 0;
let failed = 0;

for (const c of checks) {
    const res = chat.processQuery(c.q, { persona: '', visited: [], lastNext: [], recent: [] }, null);
    const words = String(res.text || '').split(/\s+/).filter(Boolean).length;
    const errs = [];

    if (!res.text || words > 52) {
        errs.push(`text length/word count (${words} words): ${res.text}`);
    }
    if (c.expectText && !c.expectText.test(res.text)) {
        errs.push(`expected ${c.expectText}, got "${res.text}"`);
    }
    if (c.expectLink && res.text.indexOf(c.expectLink) === -1) {
        errs.push(`missing inline link "${c.expectLink}" in "${res.text}"`);
    }
    if (c.expectMode && res.mode !== c.expectMode) {
        errs.push(`expected mode "${c.expectMode}", got "${res.mode}"`);
    }
    if (res.next && res.next.length > 2) {
        errs.push(`too many next chips: ${res.next.length}`);
    }

    if (errs.length) {
        failed += 1;
        console.error(`FAIL [${c.q}]: ${errs.join(' | ')}`);
    } else {
        passed += 1;
    }
}

console.log(`EmploBot QA Summary: ${passed}/${checks.length} scenarios passed (${failed} failed).`);
process.exit(failed ? 1 : 0);
