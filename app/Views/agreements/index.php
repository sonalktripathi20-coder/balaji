<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="small text-muted">Automated expiry reminders configured at <strong>60, 45, 30, 15 &amp; 7 days</strong> before end date.</div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm btn-outline-warning" onclick="runExpiryAlerts()"><i class="bi bi-bell me-1"></i>Run Expiry Alert Check</button>
        <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#agreementModal"><i class="bi bi-file-earmark-plus me-1"></i>Generate Agreement</button>
    </div>
</div>

<div class="erp-card p-3 mb-3">
    <h6 class="fw-bold mb-2">Agreements Registry</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Code</th><th>Type</th><th>Property</th><th>Owner / Tenant</th><th>Period</th><th>Rent / Deposit</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody id="agrTbody"><tr><td colspan="8" class="text-center text-muted py-4">Loading agreements...</td></tr></tbody>
        </table>
    </div>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Central Document Vault (Property &amp; Compliance Files)</h6>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead><tr><th>Property</th><th>Document Title</th><th>Type</th><th>Version</th><th>Expiry</th><th>Status</th><th>Download</th></tr></thead>
            <tbody>
            <?php if (empty($vaultDocs)): ?>
                <tr><td colspan="7" class="text-center text-muted py-3">No documents in vault yet. Upload from any Property 360 page.</td></tr>
            <?php else: foreach ($vaultDocs as $vd): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($vd['property_code']) ?></td>
                    <td><?= esc($vd['title']) ?></td>
                    <td class="small"><?= esc($vd['doc_type_name'] ?? '-') ?></td>
                    <td>v<?= (int)$vd['version'] ?></td>
                    <td class="small"><?= esc($vd['expiry_date'] ?: '-') ?></td>
                    <td><?= status_badge($vd['status']) ?></td>
                    <td><a href="<?= base_url($vd['file_path']) ?>" target="_blank" class="small">Download</a></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="agreementModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="agreementForm" action="<?= base_url('api/agreements/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Generate Agreement from Template</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Property *</label>
                        <select name="property_id" class="form-select form-select-sm" required>
                            <option value="">-- Select Property --</option>
                            <?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Agreement Type</label>
                        <select name="agreement_type" class="form-select form-select-sm"><option>Leave &amp; License</option><option>Rent Agreement</option><option>Sale Agreement</option></select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Template</label>
                        <select name="template_name" class="form-select form-select-sm"><option>Maharashtra Registered Leave &amp; License</option><option>Commercial Corporate Lease Template</option><option>Registered Sale Deed</option></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Owner</label>
                        <select name="owner_id" class="form-select form-select-sm"><option value="">Auto from Property</option><?php foreach ($owners as $o): ?><option value="<?= (int)$o['id'] ?>"><?= esc($o['full_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Tenant</label>
                        <select name="tenant_id" class="form-select form-select-sm"><option value="">-- None / Sale --</option><?php foreach ($tenants as $t): ?><option value="<?= (int)$t['id'] ?>"><?= esc($t['full_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Linked Deal</label>
                        <select name="deal_id" class="form-select form-select-sm"><option value="">-- Optional --</option><?php foreach ($deals as $d): ?><option value="<?= (int)$d['id'] ?>"><?= esc($d['deal_code']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Start Date</label><input type="date" name="start_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">End Date</label><input type="date" name="end_date" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+11 months')) ?>"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Monthly Rent (INR)</label><input type="number" step="0.01" name="monthly_rent" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Security Deposit</label><input type="number" step="0.01" name="security_deposit" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Lock-in (Months)</label><input type="number" name="lock_in_months" class="form-control form-control-sm" value="6"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Notice Period (Days)</label><input type="number" name="notice_period_days" class="form-control form-control-sm" value="30"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Escalation %</label><input type="number" step="0.01" name="escalation_percent" class="form-control form-control-sm" value="5.00"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Generate Agreement</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
async function loadAgreements() {
    const res = await BalajiERP.request('api/agreements');
    const rows = res.data || [];
    const tbody = document.getElementById('agrTbody');
    if (!rows.length) { tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No agreements yet.</td></tr>'; return; }
    tbody.innerHTML = rows.map(a => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(a.agreement_code)}</td>
            <td class="small">${BalajiERP.escapeHtml(a.agreement_type)}</td>
            <td class="small fw-semibold">${BalajiERP.escapeHtml(a.property_code)}</td>
            <td class="small">O: ${BalajiERP.escapeHtml(a.owner_name || '-')}<div class="text-muted">T: ${BalajiERP.escapeHtml(a.tenant_name || '-')}</div></td>
            <td class="small">${BalajiERP.escapeHtml(a.start_date)} to ${BalajiERP.escapeHtml(a.end_date || 'N/A')}</td>
            <td class="small">₹${Number(a.monthly_rent).toLocaleString('en-IN')}<div class="text-muted">Dep: ₹${Number(a.security_deposit).toLocaleString('en-IN')}</div></td>
            <td><span class="badge bg-${a.status==='Expiring Soon'?'warning':(a.status==='Active'?'success':'secondary')}-subtle text-dark">${BalajiERP.escapeHtml(a.status)}</span></td>
            <td class="text-end text-nowrap">
                <a href="${BalajiERP.url('agreements/pdf/' + a.id)}" class="btn btn-xs btn-outline-primary py-0 px-2 small"><i class="bi bi-file-pdf"></i> PDF</a>
                ${['Active','Expiring Soon'].includes(a.status) ? `<button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="renewAgreement(${a.id})">Renew</button>
                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="terminateAgreement(${a.id})">Terminate</button>` : ''}
            </td>
        </tr>`).join('');
}
function renewAgreement(id) {
    BalajiERP.confirmAction('Renew Agreement', 'Generate a renewed agreement with configured escalation %?', async () => {
        const res = await BalajiERP.request('api/agreements/' + id + '/renew', { method: 'POST' });
        BalajiERP.toast(res.message);
        loadAgreements();
    });
}
function terminateAgreement(id) {
    BalajiERP.confirmAction('Terminate Agreement', 'Terminate this agreement and mark property Available?', async () => {
        const res = await BalajiERP.request('api/agreements/' + id + '/terminate', { method: 'POST' });
        BalajiERP.toast(res.message);
        loadAgreements();
    });
}
async function runExpiryAlerts() {
    const res = await BalajiERP.request('api/agreements/run-expiry-alerts', { method: 'POST' });
    BalajiERP.toast(res.message);
    loadAgreements();
}
document.addEventListener('DOMContentLoaded', () => {
    loadAgreements();
    BalajiERP.bindAjaxForm('#agreementForm', () => { bootstrap.Modal.getOrCreateInstance('#agreementModal').hide(); loadAgreements(); });
});
</script>
<?= $this->endSection() ?>
