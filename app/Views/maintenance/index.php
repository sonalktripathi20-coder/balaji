<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">Raise, assign, track vendor expenses &amp; resolve property maintenance tickets with completion proof and customer confirmation.</div>
    <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#maintModal"><i class="bi bi-plus-lg me-1"></i>New Maintenance Ticket</button>
</div>
<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Ticket</th><th>Property</th><th>Issue</th><th>Vendor / Deadline</th><th>Cost</th><th>Status &amp; Confirmation</th><th class="text-end">Action</th></tr></thead>
            <tbody id="maintTbody"></tbody>
        </table>
    </div>
</div>

<!-- Create Ticket Modal -->
<div class="modal fade" id="maintModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="maintForm" action="api/maintenance/save">
            <div class="modal-header"><h6 class="modal-title fw-bold">Submit Maintenance Request</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Property *</label><select name="property_id" class="form-select form-select-sm" required><?php foreach ($properties as $p): ?><option value="<?= (int) $p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?></select></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Category</label><select name="category" class="form-select form-select-sm"><option>Plumbing</option><option>Electrical</option><option>HVAC / AC</option><option>Carpentry</option><option>Painting</option><option>General</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Priority</label><select name="priority" class="form-select form-select-sm"><option>Low</option><option selected>Medium</option><option>High</option><option>Urgent</option></select></div>
                    <?php if (in_array(user_role(), ['super_admin', 'operations'], true)): ?>
                    <div class="col-6"><label class="form-label small fw-semibold">Assign To Staff</label><select name="assigned_to" class="form-select form-select-sm"><option value="">-- Assign Later --</option><?php foreach ($staffUsers as $su): ?><option value="<?= (int) $su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Resolution Deadline</label><input type="date" name="deadline" class="form-control form-control-sm" value="<?= date('Y-m-d', strtotime('+5 days')) ?>"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Vendor Name</label><input type="text" name="vendor_name" class="form-control form-control-sm" placeholder="Optional vendor"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Vendor Mobile</label><input type="text" name="vendor_mobile" class="form-control form-control-sm"></div>
                    <?php endif; ?>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Issue Title *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Submit Ticket</button></div>
        </form>
    </div>
</div>

<!-- Assign / Resolve Ticket Modal -->
<div class="modal fade" id="maintUpdateModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="maintUpdateForm" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="muTitle">Assign / Update Ticket</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Status</label>
                        <select name="status" id="mu_status" class="form-select form-select-sm"><option>Open</option><option>Assigned</option><option>In Progress</option><option>Resolved</option><option>Closed</option></select>
                    </div>
                    <div class="col-6"><label class="form-label small fw-semibold">Assign To Staff/Ops</label>
                        <select name="assigned_to" id="mu_assigned" class="form-select form-select-sm"><option value="">-- Keep Unchanged --</option><?php foreach ($staffUsers as $su): ?><option value="<?= (int) $su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-6"><label class="form-label small fw-semibold">Vendor Name</label><input type="text" name="vendor_name" id="mu_vendor" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Vendor Mobile</label><input type="text" name="vendor_mobile" id="mu_vmob" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Deadline</label><input type="date" name="deadline" id="mu_deadline" class="form-control form-control-sm"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Actual Cost (INR)</label><input type="number" step="0.01" name="actual_cost" id="mu_cost" class="form-control form-control-sm" value="0"></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Completion Evidence (Photo/Bill PDF)</label><input type="file" name="evidence_file" class="form-control form-control-sm" accept="image/*,.pdf"></div>
                <div class="form-check mb-2 small"><input type="checkbox" class="form-check-input" name="create_expense" value="1" id="mu_mkexp"><label class="form-check-label" for="mu_mkexp">Auto-log Pending Expense Bill if Actual Cost &gt; 0</label></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Resolution / Inspection Notes</label><textarea name="resolution_notes" id="mu_notes" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Ticket Update</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const canResolve = <?= in_array(user_role(), ['super_admin', 'operations', 'staff'], true) ? 'true' : 'false' ?>;
let maintRows = [];
async function loadMaint() {
    const res = await BalajiERP.request('api/maintenance');
    maintRows = res.data || [];
    document.getElementById('maintTbody').innerHTML = maintRows.length ? maintRows.map(m => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(m.ticket_number)}<div class="small text-muted">${BalajiERP.escapeHtml(m.priority)}</div></td>
            <td class="small">${BalajiERP.escapeHtml(m.property_code)}</td>
            <td><div class="fw-semibold small">${BalajiERP.escapeHtml(m.title)}</div><small class="text-muted">${BalajiERP.escapeHtml(m.description || '')}</small>${m.completion_proof_path ? `<div><a href="${BalajiERP.url(m.completion_proof_path)}" target="_blank" class="small">View Evidence</a></div>` : ''}</td>
            <td class="small"><div>${BalajiERP.escapeHtml(m.vendor_name || m.assigned_name || 'Unassigned')}</div><div class="text-muted">Due: ${BalajiERP.escapeHtml(m.deadline || '-')}</div></td>
            <td class="small">₹${Number(m.actual_cost || m.estimated_cost || 0).toLocaleString('en-IN')}</td>
            <td>
                <span class="badge bg-${m.status==='Resolved'||m.status==='Closed'?'success':'warning'}-subtle text-dark">${BalajiERP.escapeHtml(m.status)}</span>
                ${Number(m.customer_confirmed) ? '<div class="small text-success">Customer Confirmed</div>' : ''}
            </td>
            <td class="text-end text-nowrap">
                ${canResolve ? `<button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openUpdateMaint(${m.id})">Update</button>` : ''}
                ${m.status === 'Resolved' && !Number(m.customer_confirmed) ? `<button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="confirmMaint(${m.id})">Confirm</button>` : ''}
            </td>
        </tr>`).join('') : '<tr><td colspan="7" class="text-center text-muted py-4">No maintenance tickets.</td></tr>';
}
function openUpdateMaint(id) {
    const m = maintRows.find(x => Number(x.id) === Number(id));
    if (!m) return;
    document.getElementById('maintUpdateForm').setAttribute('action', 'api/maintenance/' + id + '/update');
    document.getElementById('muTitle').textContent = 'Update Ticket ' + m.ticket_number;
    document.getElementById('mu_status').value = m.status || 'Assigned';
    document.getElementById('mu_assigned').value = m.assigned_to || '';
    document.getElementById('mu_vendor').value = m.vendor_name || '';
    document.getElementById('mu_vmob').value = m.vendor_mobile || '';
    document.getElementById('mu_deadline').value = m.deadline || '';
    document.getElementById('mu_cost').value = m.actual_cost || 0;
    document.getElementById('mu_notes').value = m.resolution_notes || '';
    bootstrap.Modal.getOrCreateInstance('#maintUpdateModal').show();
}
async function confirmMaint(id) {
    const notes = prompt('Customer confirmation notes (optional):', 'Verified repair completion') ?? '';
    try {
        const fd = new FormData(); fd.append('customer_confirmation_notes', notes);
        const res = await BalajiERP.request(`api/maintenance/${id}/confirm`, { method: 'POST', body: fd });
        BalajiERP.toast(res.message); loadMaint();
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
}
document.addEventListener('DOMContentLoaded', () => {
    loadMaint();
    BalajiERP.bindAjaxForm('#maintForm', () => { bootstrap.Modal.getOrCreateInstance('#maintModal').hide(); loadMaint(); });
    BalajiERP.bindAjaxForm('#maintUpdateForm', () => { bootstrap.Modal.getOrCreateInstance('#maintUpdateModal').hide(); loadMaint(); });
});
</script>
<?= $this->endSection() ?>