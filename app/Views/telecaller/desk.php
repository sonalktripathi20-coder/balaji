<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-2 mb-3">
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Calls Today', 'value' => $stats['daily_calls'] ?? 0, 'icon' => 'bi-telephone', 'color' => 'primary']) ?></div>
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Pending Callbacks', 'value' => $stats['pending_callbacks'] ?? 0, 'icon' => 'bi-arrow-repeat', 'color' => 'warning']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Successful Connections', 'value' => $stats['successful_connects'] ?? 0, 'icon' => 'bi-check-circle', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-2"><?= view('components/kpi_card', ['label' => 'Conversions', 'value' => $stats['conversions'] ?? 0, 'icon' => 'bi-trophy', 'color' => 'success']) ?></div>
    <div class="col-12 col-md-3"><?= view('components/kpi_card', ['label' => 'Overdue Follow-ups', 'value' => $stats['overdue_followups'] ?? 0, 'icon' => 'bi-exclamation-circle', 'color' => 'danger']) ?></div>
</div>

<div class="alert alert-light border small py-2 d-flex justify-content-between align-items-center mb-3">
    <span><i class="bi bi-telephone-outbound text-primary me-1"></i><strong>Click-to-Call Status:</strong> Demo Mode (No external telephony provider configured; logging call outcomes directly).</span>
    <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#callModal"><i class="bi bi-plus-lg me-1"></i>Log Call</button>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2">Assigned Leads Calling Queue</h6>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead><tr><th>Lead</th><th>Prospect</th><th>Priority</th><th>Stage</th><th class="text-end">Call</th></tr></thead>
                    <tbody>
                    <?php foreach ($leads as $l): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($l['lead_code']) ?></td>
                            <td><?= esc($l['customer_name']) ?><div class="small text-muted"><?= esc($l['mobile']) ?></div></td>
                            <td><?= status_badge($l['priority']) ?></td>
                            <td><?= status_badge($l['stage_name'] ?? 'New') ?></td>
                            <td class="text-end"><button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openQuickCall(<?= (int)$l['id'] ?>, '<?= esc($l['mobile']) ?>', 'Inquiry')"><i class="bi bi-telephone"></i> Log</button></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-2">Payment Reminder Call Queue</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Invoice</th><th>Customer</th><th>Balance</th><th>Call</th></tr></thead>
                <tbody>
                <?php foreach ($paymentReminders as $pr): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($pr['invoice_number']) ?></td>
                        <td class="small"><?= esc($pr['customer_name']) ?></td>
                        <td class="small text-danger fw-semibold"><?= format_inr($pr['balance_amount']) ?></td>
                        <td><button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="openQuickCall('', '<?= esc($pr['mobile']) ?>', 'Payment Reminder')">Call</button></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-2"><i class="bi bi-calendar3 text-primary me-1"></i>Follow-up Calendar &amp; Scheduled Callbacks</h6>
            <div class="list-group list-group-flush" style="max-height:170px;overflow-y:auto;">
                <?php if (empty($followupCalendar)): ?><div class="text-muted small py-2">No follow-ups scheduled yet.</div>
                <?php else: foreach ($followupCalendar as $fc): ?>
                    <div class="list-group-item px-0 py-1 d-flex justify-content-between align-items-center small">
                        <div>
                            <strong><?= esc($fc['lead_code']) ?> &middot; <?= esc($fc['customer_name']) ?></strong>
                            <div class="text-muted"><?= esc($fc['mobile']) ?> &middot; <?= esc($fc['notes'] ?: ($fc['followup_type'] ?? 'Call')) ?></div>
                        </div>
                        <span class="badge bg-<?= strtotime($fc['scheduled_at']) < time() && $fc['status'] === 'Pending' ? 'danger' : 'primary' ?>-subtle text-dark">
                            <?= esc(date('d M H:i', strtotime($fc['scheduled_at']))) ?>
                        </span>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <div class="erp-card p-3">
            <h6 class="fw-bold mb-2">Agreement Expiry Call Queue</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Agreement</th><th>Tenant</th><th>Expiry</th><th>Call</th></tr></thead>
                <tbody>
                <?php foreach ($expiryCalls as $ec): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($ec['agreement_code']) ?></td>
                        <td class="small"><?= esc($ec['tenant_name'] ?? '-') ?></td>
                        <td class="small"><?= esc($ec['end_date']) ?></td>
                        <td><button class="btn btn-xs btn-outline-info py-0 px-2 small" onclick="openQuickCall('', '<?= esc($ec['tenant_mobile'] ?? '') ?>', 'Agreement Expiry')">Call</button></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Call History &amp; Outcomes</h6>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Time</th><th>Lead / Phone</th><th>Type</th><th>Outcome</th><th>Next Callback</th><th>Duration</th><th>Notes</th></tr></thead>
            <tbody id="callTbody"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="callModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="callForm" action="api/telecalling/log">
            <div class="modal-header"><h6 class="modal-title fw-bold">Log Call Activity</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Lead (Optional)</label><select name="lead_id" id="cl_lead" class="form-select form-select-sm"><option value="">-- Direct Call --</option><?php foreach ($leads as $l): ?><option value="<?= (int)$l['id'] ?>"><?= esc($l['lead_code'] . ' - ' . $l['customer_name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Phone Number *</label><input type="text" name="phone_number" id="cl_phone" class="form-control form-control-sm" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Call Type</label><select name="call_type" id="cl_type" class="form-select form-select-sm"><option>Inquiry</option><option>Follow-up</option><option>Payment Reminder</option><option>Agreement Expiry</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Outcome</label><select name="outcome" class="form-select form-select-sm"><option>Interested</option><option>Not Interested</option><option>No Response</option><option>Call Back</option><option>Site Visit Required</option><option>Converted</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Duration (Sec)</label><input type="number" name="duration_seconds" class="form-control form-control-sm" value="120"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Next Callback</label><input type="datetime-local" name="next_callback_at" class="form-control form-control-sm"></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Call Notes</label><textarea name="notes" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Call Log</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
async function loadCalls() {
    const res = await BalajiERP.request('api/telecalling/calls');
    const rows = res.data || [];
    document.getElementById('callTbody').innerHTML = rows.map(c => `
        <tr>
            <td class="small">${BalajiERP.escapeHtml(c.called_at)}</td>
            <td class="small"><strong>${BalajiERP.escapeHtml(c.lead_code || '-')}</strong> ${BalajiERP.escapeHtml(c.customer_name || c.phone_number)}</td>
            <td class="small">${BalajiERP.escapeHtml(c.call_type)}</td>
            <td><span class="badge bg-info-subtle text-dark">${BalajiERP.escapeHtml(c.outcome)}</span></td>
            <td class="small">${BalajiERP.escapeHtml(c.next_callback_at || '-')}</td>
            <td class="small">${Number(c.duration_seconds)}s</td>
            <td class="small">${BalajiERP.escapeHtml(c.notes || '-')}</td>
        </tr>`).join('');
}
function openQuickCall(leadId, phone, type) {
    document.getElementById('cl_lead').value = leadId || '';
    document.getElementById('cl_phone').value = phone || '';
    document.getElementById('cl_type').value = type || 'Inquiry';
    bootstrap.Modal.getOrCreateInstance('#callModal').show();
}
document.addEventListener('DOMContentLoaded', () => {
    loadCalls();
    BalajiERP.bindAjaxForm('#callForm', () => { bootstrap.Modal.getOrCreateInstance('#callModal').hide(); loadCalls(); });
});
</script>
<?= $this->endSection() ?>
