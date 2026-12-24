/*
 * RL Rentals (Antigua): the whole site's script. Plain JavaScript, no libraries.
 *   - Dialog: the pop-up messages ("Incomplete form", "Submitting form...")
 *   - the contact form, the FAQ, the mobile menu
 * Bookings are made in the HQ Rentals widget on /book-now, which brings its own script.
 */

const STATE = {
    emailRegEx: /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/
};

// ---------------------------------------------------------------------------------------------------------
// Small DOM helpers

const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));
const on = (selector, event, handler) => $$(selector).forEach((el) => el.addEventListener(event, handler));

/** Escape text for use inside HTML built in this file. */
function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
}

function isHidden(el) {
    return el.classList.contains('is-hidden') || getComputedStyle(el).display === 'none';
}

function show(el) {
    el.classList.remove('is-hidden');
    el.style.display = '';
    if (getComputedStyle(el).display === 'none') el.style.display = 'block';
}

function hide(el) {
    el.style.display = 'none';
}

/** Slide an element open or closed (like the old jQuery slideToggle, 400 ms). */
function slideToggle(el, duration = 400) {
    const opening = isHidden(el);
    if (opening) show(el);
    const full = el.scrollHeight;
    el.style.overflow = 'hidden';
    el.style.height = (opening ? 0 : full) + 'px';
    el.getBoundingClientRect(); // start the transition from here
    el.style.transition = `height ${duration}ms ease`;
    el.style.height = (opening ? full : 0) + 'px';
    clearTimeout(el._slideTimer);
    el._slideTimer = setTimeout(() => {
        el.style.transition = el.style.height = el.style.overflow = '';
        if (!opening) hide(el);
    }, duration);
}

async function postJSON(url, data) {
    const response = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    });
    return response.json();
}


// ---------------------------------------------------------------------------------------------------------
// Dialog: a small pop-up. Dialog.fire({ icon, title, text, loading, timer, showCancelButton, ... })
// resolves to { isConfirmed } when it closes. A new dialog replaces the one on screen.

const Dialog = {
    current: null,

    fire({ icon = '', title = '', text = '', loading = false, timer = 0, showCancelButton = false,
        confirmButtonText = 'OK', cancelButtonText = 'Cancel' } = {}) {
        this.close(false);
        return new Promise((resolve) => {
            const backdrop = document.createElement('div');
            backdrop.className = 'dialog-backdrop';
            backdrop.innerHTML = `
                <div class="dialog-popup" role="dialog" aria-modal="true" aria-labelledby="dialog-title">
                    ${icon ? `<div class="dialog-icon dialog-icon-${esc(icon)}" aria-hidden="true"></div>` : ''}
                    ${title ? `<h2 class="dialog-title" id="dialog-title">${esc(title)}</h2>` : ''}
                    ${text ? `<div class="dialog-text">${esc(text)}</div>` : ''}
                    <div class="dialog-actions">
                        ${loading ? '<div class="dialog-loader" aria-label="Loading"></div>' : `
                        <button type="button" class="dialog-confirm">${esc(confirmButtonText)}</button>
                        ${showCancelButton ? `<button type="button" class="dialog-cancel">${esc(cancelButtonText)}</button>` : ''}`}
                    </div>
                </div>`;
            document.body.appendChild(backdrop);
            document.body.classList.add('dialog-open');
            requestAnimationFrame(() => backdrop.classList.add('is-shown'));

            const dialog = { backdrop, resolve, timer: null, onKey: null };
            this.current = dialog;
            dialog.onKey = (event) => { if (event.key === 'Escape' && !loading) this.close(false); };
            document.addEventListener('keydown', dialog.onKey);
            backdrop.addEventListener('click', (event) => {
                if (event.target === backdrop && !loading) this.close(false);
            });
            $('.dialog-confirm', backdrop)?.addEventListener('click', () => this.close(true));
            $('.dialog-cancel', backdrop)?.addEventListener('click', () => this.close(false));
            $('.dialog-confirm', backdrop)?.focus();
            if (timer) dialog.timer = setTimeout(() => this.close(false), timer);
        });
    },

    close(isConfirmed) {
        const dialog = this.current;
        if (!dialog) return;
        this.current = null;
        clearTimeout(dialog.timer);
        document.removeEventListener('keydown', dialog.onKey);
        document.body.classList.remove('dialog-open');
        dialog.backdrop.remove();
        dialog.resolve({ isConfirmed });
    }
};

// ---------------------------------------------------------------------------------------------------------
// Contact form check: shows what is missing and marks the field.

function handleInvalidFormData(data) {
    let text;
    let elements = [];
    const field = (selector) => $$(selector);

    if (data.name === '') {
        text = 'Please enter your name.'; elements = field('#contact-form-section input[name="name"]');
    } else if (data.email === '') {
        text = 'Please enter your email address.'; elements = field('#contact-form-section input[name="email"]');
    } else if (!STATE.emailRegEx.test(data.email)) {
        text = 'Please enter a valid email address.'; elements = field('#contact-form-section input[name="email"]');
    } else if (data.message === '') {
        text = 'Please enter your message.'; elements = field('#contact-form-section textarea[name="message"]');
    }

    if (text) {
        Dialog.fire({ text, title: 'Incomplete form', icon: 'warning', confirmButtonText: 'Ok' });
        elements.forEach((el) => el.classList.add('form-error'));
    }
    return !text;
}

document.addEventListener('DOMContentLoaded', () => {
    on('body .overlay', 'click', () => {
        document.documentElement.classList.remove('viewing-hamburger-menu');
    });

    // FAQ: a click opens or closes the answer; links inside an answer just navigate.
    on('.faq', 'click', function (event) {
        if (event.target.closest('a')) return;
        this.classList.toggle('open');
        slideToggle($('.faq-answer', this));
    });

    on('#hamburger-button', 'click', () => document.documentElement.classList.add('viewing-hamburger-menu'));
    on('#close-hamburger', 'click', () => document.documentElement.classList.remove('viewing-hamburger-menu'));

    // Contact form
    on('#contact-form-section form', 'submit', async (event) => {
        event.preventDefault();
        $$('#contact-form-section .form-error').forEach((el) => el.classList.remove('form-error'));
        const data = {
            'name': $('#contact-form-section input[name="name"]').value,
            'email': $('#contact-form-section input[name="email"]').value,
            'message': $('#contact-form-section textarea[name="message"]').value,
            'h826r2whj4fi_cjz8jxs2zuwahhhk6': ''
        };
        if (!handleInvalidFormData(data)) return;

        Dialog.fire({ title: 'Submitting form...', loading: true });
        let result;
        try {
            result = await postJSON('/api/contact', data);
        } catch (e) {
            result = { success: false, message: 'Sorry, the message could not be sent. Please call or email us instead.' };
        }
        Dialog.fire(result.success
            ? { title: 'Success', text: 'Your message has been sent successfully.', icon: 'success' }
            : { title: 'Error', text: result.message, icon: 'error' });
    });
});
