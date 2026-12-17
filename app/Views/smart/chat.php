<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" content="<?= esc(base_url()) ?>">
    <meta name="csrf-token" content="<?= esc(csrf_hash()) ?>">
    <title>AI Realty Assistant | <?= esc($companyName) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/erp.css') ?>" rel="stylesheet">
</head>
<body class="bg-light min-vh-100 d-flex flex-column">
<nav class="navbar bg-navy navbar-dark px-4 py-2">
    <span class="navbar-brand fw-bold fs-6"><i class="bi bi-buildings-fill me-2"></i><?= esc($companyName) ?> — AI Property Assistant</span>
    <div class="d-flex gap-2">
        <span class="badge <?= $aiConfigured ? 'bg-success' : 'bg-warning text-dark' ?> align-self-center">
            <?= $aiConfigured ? 'External AI Configured' : 'Demo Mode (Live DB Grounded)' ?>
        </span>
        <a href="<?= base_url('login') ?>" class="btn btn-sm btn-light">ERP Login</a>
    </div>
</nav>

<div class="container py-4 flex-grow-1" style="max-width:860px;">
    <div class="erp-card overflow-hidden d-flex flex-column" style="height:75vh;">
        <div class="p-3 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="fw-bold">Ask <?= esc($companyName) ?> Assistant</div>
                <small class="text-muted">Live property availability &amp; pricing pulled from MySQL</small>
            </div>
            <div class="small text-muted">
                <i class="bi bi-headset me-1"></i>Human Support: <strong><?= esc($companyPhone) ?></strong> &middot; <?= esc($companyEmail) ?>
            </div>
        </div>

        <div class="p-3 flex-grow-1 overflow-y-auto bg-light" id="chatHistory">
            <div class="mb-3">
                <div class="d-inline-block bg-white border rounded-3 p-3 small shadow-sm" style="max-width:85%;">
                    Hello! Welcome to <strong><?= esc($companyName) ?></strong>. Ask me anything about available properties, locations, rental pricing, KYC documents, site visits, or payment procedures.
                </div>
            </div>
        </div>

        <div class="px-3 py-2 bg-white border-top d-flex flex-wrap gap-1">
            <?php foreach (['What properties are available?', 'Show me rental properties', 'Show me properties in Bandra West', 'Check rental dues', 'Agreement expiry alerts', 'What documents are required?', 'How can I schedule a site visit?', 'Company services'] as $qp): ?>
                <button type="button" class="btn btn-xs btn-outline-secondary py-0 px-2 small rounded-pill" onclick="askPrompt('<?= esc($qp) ?>')"><?= esc($qp) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="p-3 bg-white border-top">
            <form id="publicChatForm" class="d-flex gap-2">
                <input type="text" id="publicChatInput" class="form-control" placeholder="Type your real estate question...">
                <button type="submit" id="publicChatSendBtn" class="btn btn-navy px-4"><i class="bi bi-send me-1"></i>Send</button>
            </form>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/erp.js') ?>"></script>
<script>
const historyBox = document.getElementById('chatHistory');
const chatKey = 'balaji_public_chat_history';
let chatHist = [];
try { chatHist = JSON.parse(sessionStorage.getItem(chatKey) || '[]'); } catch(e) {}
function appendChat(role, text) {
    const safe = BalajiERP.escapeHtml(text).replace(/\n/g, '<br>');
    if (role === 'user') {
        historyBox.insertAdjacentHTML('beforeend', `<div class="text-end mb-3"><div class="d-inline-block bg-navy text-white rounded-3 px-3 py-2 small" style="max-width:80%;text-align:left;">${safe}</div></div>`);
    } else {
        historyBox.insertAdjacentHTML('beforeend', `<div class="mb-3"><div class="d-inline-block bg-white border rounded-3 px-3 py-2 small shadow-sm" style="max-width:85%;">${safe}</div></div>`);
    }
}
chatHist.forEach(m => appendChat(m.role, m.text));
historyBox.scrollTop = historyBox.scrollHeight;

async function askPrompt(text) {
    document.getElementById('publicChatInput').value = text;
    document.getElementById('publicChatForm').dispatchEvent(new Event('submit'));
}
document.getElementById('publicChatForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const inp = document.getElementById('publicChatInput');
    const btn = document.getElementById('publicChatSendBtn');
    const q = inp.value.trim();
    if (!q) {
        inp.focus();
        return;
    }
    appendChat('user', q);
    chatHist.push({ role: 'user', text: q });
    try { sessionStorage.setItem(chatKey, JSON.stringify(chatHist.slice(-30))); } catch(e) {}
    inp.value = '';
    btn.disabled = true;

    const loadId = 'pub-load-' + Date.now();
    historyBox.insertAdjacentHTML('beforeend', `<div id="${loadId}" class="mb-3 text-muted small fst-italic"><span class="spinner-border spinner-border-sm me-1"></span>Checking live Balaji Realty database...</div>`);
    historyBox.scrollTop = historyBox.scrollHeight;

    try {
        const res = await BalajiERP.request('api/smart/chatbot', { method: 'POST', body: { query: q, history: chatHist.slice(-6) } });
        document.getElementById(loadId)?.remove();
        const reply = res.data?.reply || 'No response received.';
        appendChat('assistant', reply);
        chatHist.push({ role: 'assistant', text: reply });
        try { sessionStorage.setItem(chatKey, JSON.stringify(chatHist.slice(-30))); } catch(e) {}
    } catch (err) {
        document.getElementById(loadId)?.remove();
        historyBox.insertAdjacentHTML('beforeend', `<div class="mb-3 text-danger small"><i class="bi bi-exclamation-triangle me-1"></i>${BalajiERP.escapeHtml(err.message)}</div>`);
    } finally {
        btn.disabled = false;
        historyBox.scrollTop = historyBox.scrollHeight;
    }
});
</script>
</body>
</html>
