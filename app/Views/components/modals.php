<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" id="erpToastContainer" style="z-index: 1090;"></div>

<!-- Reusable Confirmation Modal -->
<div class="modal fade" id="erpConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold confirm-title">Confirm Action</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small text-muted confirm-message">Are you sure you want to proceed?</div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-danger confirm-proceed-btn">Confirm</button>
            </div>
        </div>
    </div>
</div>

<!-- AI Realty Chatbot Widget (Demo Mode when external API is not configured) -->
<button type="button" class="chatbot-fab" id="chatbotFab" title="Balaji AI Realty Assistant">
    <i class="bi bi-chat-dots-fill fs-5"></i>
</button>
<div class="card shadow-lg border-0 chatbot-drawer rounded-3 overflow-hidden" id="chatbotDrawer">
    <div class="card-header bg-navy text-white d-flex justify-content-between align-items-center py-2 px-3">
        <div>
            <div class="fw-semibold small"><i class="bi bi-robot me-1"></i>Balaji AI Assistant</div>
            <div class="text-white-50" style="font-size:0.66rem;"><?= esc(get_setting('ai_chatbot_mode', 'Demo Mode')) ?></div>
        </div>
        <button type="button" class="btn-close btn-close-white btn-sm" id="chatbotCloseBtn"></button>
    </div>
    <div class="card-body p-2 bg-white" id="chatbotMessages" style="height:240px;overflow-y:auto;">
        <div class="mb-2">
            <div class="d-inline-block bg-light border rounded-3 px-2 py-1 small">
                Hello! Ask me about <strong>available properties</strong>, <strong>rental dues</strong>, <strong>expiring agreements</strong>, or <strong>lead counts</strong>.
            </div>
        </div>
    </div>
    <div class="card-footer bg-light p-2">
        <form id="chatbotForm" class="d-flex gap-1">
            <input type="text" id="chatbotInput" class="form-control form-control-sm" placeholder="Ask Balaji Assistant...">
            <button type="submit" class="btn btn-sm btn-navy"><i class="bi bi-send"></i></button>
        </form>
    </div>
</div>
