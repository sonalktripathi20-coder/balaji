window.BalajiERP = (function () {
    const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '/';
    const csrfMeta = () => document.querySelector('meta[name="csrf-token"]');

    function url(path) {
        const clean = String(path || '');
        if (/^https?:\/\//i.test(clean)) {
            return clean;
        }
        return baseUrl.replace(/\/+$/, '') + '/' + clean.replace(/^\/+/, '');
    }

    function toast(message, type = 'success') {
        const container = document.getElementById('erpToastContainer');
        if (!container) return;
        const bgMap = {
            success: 'text-bg-success',
            error: 'text-bg-danger',
            danger: 'text-bg-danger',
            warning: 'text-bg-warning',
            info: 'text-bg-primary'
        };
        const id = 'toast-' + Date.now();
        const html = `
            <div id="${id}" class="toast align-items-center ${bgMap[type] || 'text-bg-dark'} border-0" role="alert">
                <div class="d-flex">
                    <div class="toast-body small fw-medium">${escapeHtml(message)}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        const el = document.getElementById(id);
        const t = new bootstrap.Toast(el, { delay: 3500 });
        t.show();
        el.addEventListener('hidden.bs.toast', () => el.remove());
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    async function request(endpoint, options = {}) {
        const method = (options.method || 'GET').toUpperCase();
        const headers = Object.assign({ 'X-Requested-With': 'XMLHttpRequest' }, options.headers || {});
        const tokenEl = csrfMeta();
        if (tokenEl && method !== 'GET') {
            headers['X-CSRF-TOKEN'] = tokenEl.content;
        }
        let body = options.body;
        if (body && !(body instanceof FormData) && typeof body === 'object') {
            headers['Content-Type'] = 'application/json';
            body = JSON.stringify(body);
        }
        const res = await fetch(url(endpoint), { method, headers, body, credentials: 'same-origin' });
        const rawText = await res.text();
        let json = null;
        try {
            json = rawText ? JSON.parse(rawText) : {};
        } catch (parseErr) {
            console.error('BalajiERP non-JSON response', { endpoint, status: res.status, snippet: rawText.slice(0, 300) });
            const fallbackMsg = res.status === 403
                ? 'Access denied or session expired (HTTP 403). Please refresh the page.'
                : res.status === 404
                    ? 'Requested endpoint not found (HTTP 404).'
                    : `Server error (HTTP ${res.status || 'Network'}). Please check logs or try again.`;
            throw Object.assign(new Error(fallbackMsg), { status: res.status, rawText });
        }
        if (json.csrfHash && tokenEl) {
            tokenEl.content = json.csrfHash;
        }
        if (!res.ok || json.status === 'error') {
            const errMsg = json.message || `Request failed (HTTP ${res.status})`;
            throw Object.assign(new Error(errMsg), { payload: json, status: res.status });
        }
        return json;
    }

    function bindAjaxForm(formSelector, onSuccess) {
        const form = typeof formSelector === 'string' ? document.querySelector(formSelector) : formSelector;
        if (!form) return;
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            if (form.dataset.submitting === '1') return;
            form.dataset.submitting = '1';
            const btn = form.querySelector('[type="submit"]');
            const origText = btn ? btn.innerHTML : '';
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Saving...';
            }
            try {
                const fd = new FormData(form);
                const res = await request(form.getAttribute('action'), { method: 'POST', body: fd });
                toast(res.message || 'Saved successfully', 'success');
                if (typeof onSuccess === 'function') onSuccess(res, form);
            } catch (err) {
                toast(err.message || 'Operation failed', 'danger');
            } finally {
                form.dataset.submitting = '0';
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = origText;
                }
            }
        });
    }

    function confirmAction(title, message, onConfirm) {
        const modalEl = document.getElementById('erpConfirmModal');
        if (!modalEl) {
            if (window.confirm(message)) onConfirm();
            return;
        }
        modalEl.querySelector('.confirm-title').textContent = title || 'Confirm Action';
        modalEl.querySelector('.confirm-message').textContent = message || 'Are you sure?';
        const btn = modalEl.querySelector('.confirm-proceed-btn');
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        newBtn.addEventListener('click', async () => {
            newBtn.disabled = true;
            try {
                await onConfirm();
                modal.hide();
            } finally {
                newBtn.disabled = false;
            }
        });
        modal.show();
    }

    async function loadDependentSelect(endpoint, targetSelect, placeholder = '-- Select --', selectedVal = '') {
        if (!targetSelect) return;
        targetSelect.innerHTML = `<option value="">Loading...</option>`;
        try {
            const res = await request(endpoint);
            const items = res.data || [];
            let opts = `<option value="">${escapeHtml(placeholder)}</option>`;
            items.forEach(item => {
                const sel = String(item.id) === String(selectedVal) ? 'selected' : '';
                opts += `<option value="${item.id}" ${sel}>${escapeHtml(item.name)}</option>`;
            });
            targetSelect.innerHTML = opts;
        } catch (e) {
            targetSelect.innerHTML = `<option value="">${escapeHtml(placeholder)}</option>`;
        }
    }

    function initSidebarToggle() {
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebar = document.getElementById('erpSidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => sidebar.classList.toggle('show'));
        }
    }

    function initChatbot() {
        const fab = document.getElementById('chatbotFab');
        const drawer = document.getElementById('chatbotDrawer');
        const closeBtn = document.getElementById('chatbotCloseBtn');
        const form = document.getElementById('chatbotForm');
        const log = document.getElementById('chatbotMessages');
        if (!fab || !drawer) return;

        const storageKey = 'balaji_widget_chat_history';
        function loadHistory() {
            try { return JSON.parse(sessionStorage.getItem(storageKey) || '[]'); } catch (e) { return []; }
        }
        function saveHistory(items) {
            try { sessionStorage.setItem(storageKey, JSON.stringify(items.slice(-30))); } catch (e) {}
        }
        function renderMessage(role, text) {
            const safe = escapeHtml(text).replace(/\n/g, '<br>');
            if (role === 'user') {
                log.insertAdjacentHTML('beforeend', `<div class="text-end mb-2"><span class="d-inline-block bg-navy rounded-3 px-2 py-1 small" style="max-width:85%;text-align:left;">${safe}</span></div>`);
            } else {
                log.insertAdjacentHTML('beforeend', `<div class="mb-2"><div class="d-inline-block bg-light border rounded-3 px-2 py-1 small" style="max-width:90%;">${safe}</div></div>`);
            }
        }
        const saved = loadHistory();
        if (saved.length > 0) {
            saved.forEach(item => renderMessage(item.role, item.text));
            log.scrollTop = log.scrollHeight;
        }

        fab.addEventListener('click', () => {
            drawer.style.display = drawer.style.display === 'block' ? 'none' : 'block';
            log.scrollTop = log.scrollHeight;
        });
        if (closeBtn) closeBtn.addEventListener('click', () => drawer.style.display = 'none');
        if (form) {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const input = document.getElementById('chatbotInput');
                const btn = form.querySelector('button[type="submit"]');
                const q = input.value.trim();
                if (!q) {
                    toast('Please enter a message before sending.', 'warning');
                    input.focus();
                    return;
                }
                const hist = loadHistory();
                renderMessage('user', q);
                hist.push({ role: 'user', text: q });
                saveHistory(hist);
                input.value = '';
                if (btn) btn.disabled = true;

                const loadId = 'chat-loading-' + Date.now();
                log.insertAdjacentHTML('beforeend', `<div id="${loadId}" class="mb-2 text-muted small fst-italic"><span class="spinner-border spinner-border-sm me-1"></span>Balaji Assistant is checking records...</div>`);
                log.scrollTop = log.scrollHeight;

                try {
                    const res = await request('api/smart/chatbot', {
                        method: 'POST',
                        body: { query: q, history: hist.slice(-6) }
                    });
                    document.getElementById(loadId)?.remove();
                    const reply = res.data?.reply || 'No response received.';
                    renderMessage('assistant', reply);
                    hist.push({ role: 'assistant', text: reply });
                    saveHistory(hist);
                } catch (err) {
                    document.getElementById(loadId)?.remove();
                    const msg = err.message || 'Unable to reach Balaji Assistant right now.';
                    log.insertAdjacentHTML('beforeend', `<div class="mb-2 text-danger small"><i class="bi bi-exclamation-circle me-1"></i>${escapeHtml(msg)}</div>`);
                } finally {
                    if (btn) btn.disabled = false;
                    log.scrollTop = log.scrollHeight;
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        initSidebarToggle();
        initChatbot();
    });

    return { url, toast, request, bindAjaxForm, confirmAction, loadDependentSelect, escapeHtml };
})();
