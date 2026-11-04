// ============================================
// QUICK INQUIRY POPUP
// Auto-opens once per visitor (not on pages that already have a form),
// and from any element with [data-open-inquiry].
// ============================================
(function () {
    var popup = document.getElementById('inquiryPopup');
    if (!popup) return;

    var form = document.getElementById('inquiryPopupForm');
    var serviceSelect = form.querySelector('select[name="service"]');
    var STORAGE_KEY = 'anprixInquiryPopupSeen';
    var AUTO_OPEN_DELAY = 20000;
    var REMIND_AFTER_DAYS = 7;
    var lastFocus = null;

    function storageGet() {
        try { return parseInt(localStorage.getItem(STORAGE_KEY), 10) || 0; } catch (e) { return 0; }
    }
    function storageSet(value) {
        try { localStorage.setItem(STORAGE_KEY, String(value)); } catch (e) {}
    }

    function open() {
        if (popup.classList.contains('is-open')) return;
        lastFocus = document.activeElement;
        popup.classList.add('is-open');
        popup.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        storageSet(Date.now());
        setTimeout(function () { form.querySelector('input[name="name"]').focus(); }, 50);
    }

    function close() {
        popup.classList.remove('is-open');
        popup.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        if (lastFocus && lastFocus.focus) lastFocus.focus();
    }

    window.openInquiryPopup = open;

    document.addEventListener('click', function (e) {
        var opener = e.target.closest('[data-open-inquiry]');
        if (opener) {
            e.preventDefault();
            if (opener.dataset.service) serviceSelect.value = opener.dataset.service;
            serviceSelect.classList.toggle('text-gray-500', !serviceSelect.value);
            open();
            return;
        }
        if (e.target.closest('[data-close-inquiry]')) close();
    });

    document.addEventListener('keydown', function (e) {
        if (!popup.classList.contains('is-open')) return;
        if (e.key === 'Escape') { close(); return; }

        // Keep keyboard focus inside the dialog
        if (e.key === 'Tab') {
            var focusable = popup.querySelectorAll('button, [href], input:not([type="hidden"]), select, textarea');
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    });

    // Auto-open once, then again only after REMIND_AFTER_DAYS
    var path = window.location.pathname.replace(/\/+$/, '');
    var hasOwnForm = path === '/contact' || path === '/hire' || path.indexOf('/admin') === 0;
    var lastSeen = storageGet();
    if (!hasOwnForm && Date.now() - lastSeen > REMIND_AFTER_DAYS * 864e5) {
        setTimeout(open, AUTO_OPEN_DELAY);
    }

    serviceSelect.addEventListener('change', function () {
        this.classList.toggle('text-gray-500', !this.value);
    });

    form.querySelectorAll('.contact-form-input').forEach(function (el) {
        el.addEventListener('input', function () { this.classList.remove('is-invalid'); });
    });

    function fail(field, message) {
        var el = form.querySelector('[name="' + field + '"]');
        if (el) { el.classList.add('is-invalid'); el.focus(); }
        showToast(message, 'error');
        return false;
    }

    function validate() {
        if (form.name.value.trim().length < 3) return fail('name', 'Please enter your name.');
        if (!isValidEmail(form.email.value.trim())) return fail('email', 'Please enter a valid email address.');
        if (!serviceSelect.value) return fail('service', 'Please select a service.');
        if (form.message.value.trim().length < 10) return fail('message', 'Please tell us a little about your project (at least 10 characters).');
        return true;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!validate()) return;

        var btn = form.querySelector('button[type="submit"]');
        var original = btn.innerHTML;
        btn.innerHTML = '<span class="loading-spinner"></span> Sending...';
        btn.disabled = true;

        var data = new FormData(form);
        data.append('_token', document.querySelector('meta[name="csrf-token"]').content);

        fetch('/contact/submit', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: data
        })
            .then(function (res) {
                return res.json().catch(function () { return {}; }).then(function (body) { return { status: res.status, body: body }; });
            })
            .then(function (r) {
                if (r.status === 200 && r.body.success) {
                    showToast(r.body.message, 'success');
                    form.reset();
                    serviceSelect.classList.add('text-gray-500');
                    storageSet(Date.now() + 365 * 864e5); // already enquired — don't auto-open again for a long while
                    close();
                    return;
                }
                if (r.status === 422 && r.body.errors) {
                    var field = Object.keys(r.body.errors)[0];
                    fail(field, r.body.errors[field][0]);
                } else if (r.status === 429) {
                    showToast('Too many attempts. Please try again in a minute.', 'error');
                } else if (r.status === 419) {
                    showToast('Session expired. Please refresh the page and try again.', 'error');
                } else {
                    showToast('Something went wrong. Please try again.', 'error');
                }
            })
            .catch(function () { showToast('Network error. Please try again.', 'error'); })
            .finally(function () { btn.innerHTML = original; btn.disabled = false; });
    });
})();
