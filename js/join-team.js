/* Emplowise Join the Team: local browser resume role matcher + application submission. */
(function () {
    'use strict';

    const fileInput = document.getElementById('join-resume-file');
    const textInput = document.getElementById('join-resume-text');
    const analyzeBtn = document.getElementById('join-analyze-btn');
    const clearBtn = document.getElementById('join-clear-btn');
    const resultBox = document.getElementById('join-match-result');
    const matchBadge = document.getElementById('join-match-badge');
    const matchRoleEl = document.getElementById('join-match-role');
    const matchReasonEl = document.getElementById('join-match-reason');
    const applyRoleBtn = document.getElementById('join-apply-role-btn');
    const roleSelect = document.getElementById('join-role');
    const joinForm = document.getElementById('join-form');
    const joinStatus = document.getElementById('join-status');

    const ROLES = [
        {
            role: 'HR Operations Lead',
            keywords: ['payroll', 'salary', 'attendance', 'leave', 'kpi', 'appraisal', 'pip', 'operations', 'hrms', 'excel', 'sheet', 'onboarding', 'retention', 'scorecard'],
            reason: 'Strongest overlap with monthly payroll runs, attendance tracking, KPI scorecards, and client HR coordination.'
        },
        {
            role: 'Recruitment Coordinator',
            keywords: ['recruit', 'hiring', 'sourcing', 'linkedin', 'screening', 'interview', 'shortlist', 'talent', 'candidate', 'ats', 'headhunt', 'offer'],
            reason: 'Strongest fit for role scoping, structured CV screening, interview scorecards, and monthly hiring quotas.'
        },
        {
            role: 'Policy & Compliance Writer',
            keywords: ['policy', 'handbook', 'sop', 'contract', 'nda', 'compliance', 'labour', 'labor', 'sessi', 'eobi', 'drafting', 'documentation', 'legal', 'audit'],
            reason: 'Strongest alignment with employment contracts, company handbooks, statutory checklists, and written SOP architecture.'
        },
        {
            role: 'Growth & Content Strategist',
            keywords: ['marketing', 'content', 'copywriting', 'seo', 'brand', 'linkedin', 'campaign', 'research', 'storytelling', 'deck', 'b2b', 'growth'],
            reason: 'Best matched to B2B founder messaging, case research, and plain-English Emplowise growth storytelling.'
        },
        {
            role: 'Local AI & Automation Builder',
            keywords: ['ai', 'automation', 'erp', 'javascript', 'python', 'php', 'laravel', 'bot', 'slm', 'workflow', 'api', 'dashboard', 'groq', 'html', 'css'],
            reason: 'Strongest technical match for lean browser-local tooling, Custom AI ERPs, and Emplobot / EmploStart workflows.'
        }
    ];

    let detectedRole = ROLES[0].role;

    if (fileInput && textInput) {
        fileInput.addEventListener('change', function () {
            const file = fileInput.files && fileInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function () {
                textInput.value = String(reader.result || '').slice(0, 6000);
            };
            reader.readAsText(file);
        });
    }

    function analyzeProfile() {
        const raw = (textInput ? textInput.value : '').trim().toLowerCase();
        if (raw.length < 15) {
            if (resultBox && matchRoleEl && matchReasonEl && matchBadge) {
                matchBadge.textContent = 'Need More Detail';
                matchRoleEl.textContent = 'Add skills or experience above';
                matchReasonEl.textContent = 'Paste at least a few lines of your background or upload a .txt/.md resume so the matcher can score role fit.';
                resultBox.hidden = false;
            }
            return;
        }

        let best = ROLES[0];
        let bestHits = -1;
        let matchedTerms = [];

        ROLES.forEach(function (entry) {
            const hits = entry.keywords.filter(function (kw) {
                return raw.indexOf(kw) !== -1;
            });
            if (hits.length > bestHits) {
                bestHits = hits.length;
                best = entry;
                matchedTerms = hits;
            }
        });

        detectedRole = best.role;
        if (resultBox && matchRoleEl && matchReasonEl && matchBadge) {
            matchBadge.textContent = bestHits > 0
                ? 'Recommended Role (' + bestHits + ' skill signals)'
                : 'General Baseline Match';
            matchRoleEl.textContent = best.role;
            matchReasonEl.textContent = best.reason + (matchedTerms.length ? ' Matched: ' + matchedTerms.slice(0, 5).join(', ') + '.' : '');
            resultBox.hidden = false;
        }
    }

    if (analyzeBtn) {
        analyzeBtn.addEventListener('click', analyzeProfile);
    }

    if (clearBtn && textInput && resultBox) {
        clearBtn.addEventListener('click', function () {
            textInput.value = '';
            if (fileInput) fileInput.value = '';
            resultBox.hidden = true;
        });
    }

    if (applyRoleBtn && roleSelect) {
        applyRoleBtn.addEventListener('click', function () {
            roleSelect.value = detectedRole;
            roleSelect.focus();
        });
    }

    if (joinForm && joinStatus) {
        joinForm.addEventListener('submit', function (event) {
            event.preventDefault();
            const name = (document.getElementById('join-name')?.value || '').trim();
            const email = (document.getElementById('join-email')?.value || '').trim();
            const msg = (document.getElementById('join-message')?.value || '').trim();
            const role = roleSelect ? roleSelect.value : detectedRole;
            const profileUrl = (document.getElementById('join-profile-url')?.value || '').trim();

            if (!name || !email || !msg) {
                joinStatus.textContent = 'Please complete your name, email, and experience note.';
                return;
            }

            const accessKeyInput = joinForm.querySelector('input[name="access_key"]');
            const endpoint = accessKeyInput
                ? 'https://api.web3forms.com/submit'
                : joinForm.getAttribute('data-endpoint');
            const deskEmail = joinForm.getAttribute('data-desk-email') || 'hello@emplowise.com';

            if (accessKeyInput) {
                const payload = new FormData(joinForm);
                payload.set('subject', 'Join Emplowise Application: ' + role);
                fetch(endpoint, { method: 'POST', body: payload })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        if (data && data.success) {
                            joinStatus.textContent = 'Application submitted for ' + role + '.';
                            joinForm.reset();
                        } else {
                            joinStatus.textContent = 'Could not submit online; email ' + deskEmail + ' directly.';
                        }
                    })
                    .catch(function () {
                        joinStatus.textContent = 'Network issue; send your profile directly to ' + deskEmail + '.';
                    });
            } else {
                const subject = encodeURIComponent('Join Emplowise: ' + role + ' - ' + name);
                const body = encodeURIComponent('Role: ' + role + '\nName: ' + name + '\nEmail: ' + email + '\nProfile: ' + profileUrl + '\n\n' + msg);
                window.location.href = 'mailto:' + deskEmail + '?subject=' + subject + '&body=' + body;
                joinStatus.textContent = 'Opened your email draft to ' + deskEmail + ' for ' + role + '.';
            }
        });
    }
})();
