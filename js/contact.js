/* Emplowise Contact: simplified dropdown query form, flippable visiting card & email copy. */
(function () {
    'use strict';

    function writeClipboard(text) {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text).then(function () {
                return true;
            }, function () {
                return false;
            });
        }
        return Promise.resolve(false);
    }

    function wireCopy(btnId, statusId) {
        const btn = document.getElementById(btnId);
        const statusEl = document.getElementById(statusId);
        if (!btn) return;
        btn.addEventListener('click', function () {
            const email = btn.getAttribute('data-email') || '';
            writeClipboard(email).then(function (ok) {
                if (!statusEl) return;
                statusEl.textContent = ok
                    ? (btn.getAttribute('data-done') || 'Email copied.')
                    : (btn.getAttribute('data-fail') || 'Copy failed.');
                statusEl.classList.toggle('is-error', !ok);
            });
        });
    }

    wireCopy('copy-email', 'copy-feedback');
    wireCopy('copy-founder-email', 'copy-founder-feedback');

    // Visiting Card 3D Flip
    const flipInner = document.getElementById('visiting-flip-inner');
    const flipToFounder = document.getElementById('visiting-flip-to-founder');
    const flipToFront = document.getElementById('visiting-flip-to-front');
    if (flipInner) {
        if (flipToFounder) {
            flipToFounder.addEventListener('click', function () {
                flipInner.classList.add('is-flipped');
            });
        }
        if (flipToFront) {
            flipToFront.addEventListener('click', function () {
                flipInner.classList.remove('is-flipped');
            });
        }
    }

    const form = document.getElementById('contact-form');
    if (!form) return;

    const topicSelect = document.getElementById('contact-topic');
    const messageEl = document.getElementById('contact-message');
    const charCountEl = document.getElementById('contact-char-count');
    const submitBtn = document.getElementById('contact-submit');
    const statusEl = document.getElementById('contact-status');
    const successEl = document.getElementById('contact-success');
    const successTitleEl = document.getElementById('contact-success-title');
    const successBodyEl = document.getElementById('contact-success-body');
    const mailtoBtn = document.getElementById('contact-mailto-btn');
    const copyInquiryBtn = document.getElementById('contact-copy-inquiry');
    const resetBtn = document.getElementById('contact-reset-btn');
    const copyFeedbackEl = document.getElementById('contact-copy-feedback');

    const endpoint = form.getAttribute('data-endpoint') || '';
    const staticMode = form.getAttribute('data-audit-mode') === 'web3forms';
    const keyless = !endpoint || (staticMode && (form.getAttribute('data-audit-nokey') === '1' || form.getAttribute('data-contact-nokey') === '1'));
    const deskEmail = form.getAttribute('data-desk-email') || 'hello@emplowise.com';
    let lastFormattedText = '';

    try {
        const params = new URLSearchParams(window.location.search);
        const topicParam = (params.get('topic') || '').toLowerCase();
        const partnerParam = params.get('partner') || '';
        const planParam = params.get('plan') || '';
        const budgetParam = params.get('budget') || '';

        if (topicSelect) {
            if (topicParam.indexOf('partner') !== -1) {
                topicSelect.value = 'Partnership Inquiry';
                if (partnerParam && messageEl && !messageEl.value) {
                    messageEl.value = 'Partnership inquiry regarding ' + partnerParam + ': ';
                }
            } else if (planParam || budgetParam) {
                topicSelect.value = 'Cost Calculation / Retainer';
                if (messageEl && !messageEl.value) {
                    messageEl.value = planParam
                        ? 'Interested in the ' + planParam + ' monthly retainer: '
                        : 'Interested in a custom PKR ' + budgetParam + '/mo retainer: ';
                }
            }
        }
    } catch (e) { /* ignore */ }

    if (messageEl && charCountEl) {
        const updateCount = function () {
            charCountEl.textContent = String(messageEl.value.length) + ' / 800';
        };
        messageEl.addEventListener('input', updateCount);
        updateCount();
    }

    function setError(name, text) {
        const wrap = form.querySelector('[data-field="' + name + '"]');
        if (!wrap) return;
        const err = wrap.querySelector('.field-error');
        wrap.classList.toggle('has-error', Boolean(text));
        if (err) err.textContent = text || '';
    }

    ['contact_name', 'email', 'topic', 'message'].forEach(function (fieldName) {
        const input = form.querySelector('[name="' + fieldName + '"]');
        if (!input) return;
        input.addEventListener('input', function () { setError(fieldName, ''); });
        input.addEventListener('change', function () { setError(fieldName, ''); });
    });

    function buildFormattedInquiry(values) {
        return [
            'Topic: ' + values.topic,
            'Name: ' + values.contact_name,
            'Email: ' + values.email,
            '',
            values.message,
        ].join('\n');
    }

    function validate(values) {
        let valid = true;
        if (values.contact_name.length < 2) {
            setError('contact_name', 'Please enter your name.');
            valid = false;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) {
            setError('email', 'Please enter a valid email address.');
            valid = false;
        }
        if (!values.topic) {
            setError('topic', 'Choose a topic.');
            valid = false;
        }
        if (values.message.length < 8) {
            setError('message', 'Please write a brief message (at least 8 characters).');
            valid = false;
        }
        return valid;
    }

    function openSuccessState(values, sentOnline) {
        lastFormattedText = buildFormattedInquiry(values);
        const subject = '[Emplowise] ' + values.topic + ' - ' + values.contact_name;
        const href = 'mailto:' + encodeURIComponent(deskEmail)
            + '?subject=' + encodeURIComponent(subject)
            + '&body=' + encodeURIComponent(lastFormattedText);

        if (mailtoBtn) mailtoBtn.setAttribute('href', href);

        if (sentOnline) {
            if (successTitleEl) successTitleEl.textContent = 'Message sent to Emplowise.';
            if (successBodyEl) {
                successBodyEl.textContent = 'Thank you, ' + values.contact_name + '. Our team will reply within one business day.';
            }
        } else {
            if (successTitleEl) successTitleEl.textContent = 'Query formatted and ready.';
            if (successBodyEl) {
                successBodyEl.textContent = 'Click below to send your message directly to ' + deskEmail + ', or copy the formatted text.';
            }
        }

        form.hidden = true;
        if (successEl) successEl.hidden = false;
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        if (statusEl) {
            statusEl.textContent = '';
            statusEl.className = 'form-status';
        }

        const values = {
            contact_name: (form.querySelector('[name="contact_name"]').value || '').trim(),
            email: (form.querySelector('[name="email"]').value || '').trim(),
            topic: topicSelect ? String(topicSelect.value || '').trim() : 'Custom Message / Query',
            message: messageEl ? String(messageEl.value || '').trim() : '',
        };

        if (!validate(values)) {
            if (statusEl) {
                statusEl.textContent = 'Please check the highlighted fields above.';
                statusEl.classList.add('is-error');
            }
            return;
        }

        if (keyless) {
            openSuccessState(values, false);
            return;
        }

        if (submitBtn) submitBtn.disabled = true;
        const formData = new FormData(form);
        fetch(endpoint, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body: formData,
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Request failed');
                openSuccessState(values, true);
            })
            .catch(function () {
                openSuccessState(values, false);
            })
            .finally(function () {
                if (submitBtn) submitBtn.disabled = false;
            });
    });

    if (copyInquiryBtn) {
        copyInquiryBtn.addEventListener('click', function () {
            writeClipboard(lastFormattedText).then(function (ok) {
                if (!copyFeedbackEl) return;
                copyFeedbackEl.textContent = ok ? 'Message copied to clipboard.' : 'Copy failed. Please copy manually.';
                copyFeedbackEl.classList.toggle('is-error', !ok);
            });
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (successEl) successEl.hidden = true;
            form.hidden = false;
            if (copyFeedbackEl) copyFeedbackEl.textContent = '';
        });
    }
})();
