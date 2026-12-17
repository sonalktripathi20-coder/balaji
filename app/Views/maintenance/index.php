<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">Raise and resolve property maintenance complaints.</div>
    <button class="btn btn-sm btn-navy" data-bs-toggle="modal" data-bs-target="#maintModal"><i class="bi bi-plus-lg me-1"></i>New Maintenance Ticket</button>
</div>
<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Ticket</th><th>Property</th><th>Issue</th><th>Category</th><th>Priority</th><th>Status</th><th class="text-end">Action</th></tr></thead>
            <tbody id="maintTbody"></tbody>
        </table>
    </div>
</div>
<div class="modal fade" id="maintModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="maintForm" action="<?= base_url('api/maintenance/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Submit Maintenance Request</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Property *</label><select name="property_id" class="form-select form-select-sm" required><?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?></select></div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Category</label><select name="category" class="form-select form-select-sm"><option>Plumbing</option><option>Electrical</option><option>HVAC / AC</option><option>Carpentry</option><option>Painting</option><option>General</option></select></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Priority</label><select name="priority" class="form-select form-select-sm"><option>Low</option><option selected>Medium</option><option>High</option><option>Urgent</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Issue Title *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Description</label><textarea name="description" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Submit Ticket</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
const canResolve = <?= in_array(user_role(), ['super_admin', 'operations', 'staff'], true) ? 'true' : 'false' ?>;
async function loadMaint() {
    const res = await BalajiERP.request('api/maintenance');
    const rows = res.data || [];
    document.getElementById('maintTbody').innerHTML = rows.length ? rows.map(m => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(m.ticket_number)}</td>
            <td class="small">${BalajiERP.escapeHtml(m.property_code)}</td>
            <td><div class="fw-semibold small">${BalajiERP.escapeHtml(m.title)}</div><small class="text-muted">${BalajiERP.escapeHtml(m.description || '')}</small></td>
            <td class="small">${BalajiERP.escapeHtml(m.category)}</td>
            <td>${BalajiERP.escapeHtml(m.priority)}</td>
            <td><span class="badge bg-${m.status==='Resolved'||m.status==='Closed'?'success':'warning'}-subtle text-dark">${BalajiERP.escapeHtml(m.status)}</span></td>
            <td class="text-end">${canResolve && m.status !== 'Resolved' ? `<button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="resolveMaint(${m.id})">Mark Resolved</button>` : ''}</td>
        </tr>`).join('') : '<tr><td colspan="7" class="text-center text-muted py-4">No maintenance tickets.</td></tr>';
}
async function resolveMaint(id) {
    const fd = new FormData(); fd.append('status', 'Resolved'); fd.append('resolution_notes', 'Resolved by operations team');
    const res = await BalajiERP.request('api/maintenance/' + id + '/update', { method: 'POST', body: fd });
    BalajiERP.toast(res.message); loadMaint();
}
document.addEventListener('DOMContentLoaded', () => {
    loadMaint();
    BalajiERP.bindAjaxForm('#maintForm', () => { bootstrap.Modal.getOrCreateInstance('#maintModal').hide(); loadMaint(); });
});
</script>
<?= $this->endSection() ?>
