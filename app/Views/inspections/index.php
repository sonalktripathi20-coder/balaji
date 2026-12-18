<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="small text-muted">Schedule property inspections, assign staff, complete checklists &amp; attach inspection photos.</div>
    <?php if (has_permission('inspections.create')): ?>
        <button class="btn btn-sm btn-navy" onclick="openNewInsp()"><i class="bi bi-plus-lg me-1"></i>Schedule Inspection</button>
    <?php endif; ?>
</div>

<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Date</th><th>Property</th><th>Assigned Staff</th><th>Rating</th><th>Status</th><th>Observations &amp; Photos</th><th class="text-end">Action</th></tr></thead>
            <tbody id="inspTbody"><tr><td colspan="7" class="text-center text-muted py-4">Loading inspections...</td></tr></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="inspModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="inspForm" action="api/inspections/save" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="inspModalTitle">Schedule / Log Property Inspection</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="in_id">
                <div class="row g-2 mb-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Property *</label><select name="property_id" id="in_prop" class="form-select form-select-sm" required><?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Assign To Staff *</label><select name="assigned_to" id="in_staff" class="form-select form-select-sm"><?php foreach ($staffUsers as $su): ?><option value="<?= (int)$su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Inspection Date</label><input type="date" name="inspection_date" id="in_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Status</label><select name="status" id="in_status" class="form-select form-select-sm"><option>Scheduled</option><option>In Progress</option><option>Completed</option></select></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Condition Rating</label><select name="condition_rating" id="in_rating" class="form-select form-select-sm"><option>Excellent</option><option selected>Good</option><option>Fair</option><option>Needs Repair</option></select></div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold d-block">Inspection Checklist</label>
                    <div class="d-flex flex-wrap gap-3 small">
                        <?php foreach (['Electrical & Switchboards','Plumbing & Leaks','Painting & Walls','Doors & Locks','AC / HVAC','Meter Readings'] as $item): ?>
                            <label class="form-check-label"><input type="checkbox" class="form-check-input in-chk" name="checklist_items[]" value="<?= esc($item) ?>"> <?= esc($item) ?></label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Observations / Summary *</label><textarea name="summary" id="in_summary" class="form-control form-control-sm" rows="2" required></textarea></div>
                <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Issues Found</label><input type="text" name="issues_found" id="in_issues" class="form-control form-control-sm"></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Upload Inspection Photos / Report</label><input type="file" name="photos[]" class="form-control form-control-sm" multiple accept="image/*,.pdf"></div>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Inspection</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const canEditInsp = <?= has_permission('inspections.edit') ? 'true' : 'false' ?>;
let inspRows = [];
async function loadInspections() {
    const res = await BalajiERP.request('api/inspections');
    inspRows = res.data || [];
    document.getElementById('inspTbody').innerHTML = inspRows.length ? inspRows.map(r => {
        let photos = [];
        try { photos = JSON.parse(r.photos_json || '[]'); } catch(e) {}
        const photoLinks = photos.map((p, idx) => `<a href="${BalajiERP.url(p)}" target="_blank" class="badge bg-light text-primary border text-decoration-none me-1">File ${idx+1}</a>`).join('');
        return `<tr>
            <td class="small">${BalajiERP.escapeHtml(r.inspection_date)}${Number(r.is_reinspection)?' <span class="badge bg-info-subtle text-dark">Reinspection</span>':''}</td>
            <td class="small fw-semibold">${BalajiERP.escapeHtml(r.property_code)}<div class="text-muted fw-normal">${BalajiERP.escapeHtml(r.property_title)}</div></td>
            <td class="small">${BalajiERP.escapeHtml(r.assigned_name || r.inspector_name || '-')}</td>
            <td><span class="badge bg-info-subtle text-dark">${BalajiERP.escapeHtml(r.condition_rating)}</span></td>
            <td><span class="badge bg-${r.status==='Completed'?'success':'warning'}-subtle text-dark">${BalajiERP.escapeHtml(r.status || 'Completed')}</span></td>
            <td class="small">${BalajiERP.escapeHtml(r.summary)}<div class="mt-1">${photoLinks}</div></td>
            <td class="text-end text-nowrap">
                <a href="${BalajiERP.url('inspections/pdf/' + r.id)}" class="btn btn-xs btn-outline-secondary py-0 px-2 small"><i class="bi bi-file-pdf"></i> Report</a>
                ${canEditInsp ? `<button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="editInsp(${r.id})">Update</button>` : ''}
                ${canEditInsp && r.status === 'Completed' ? `<button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="triggerReinspect(${r.id})">Reinspect</button>` : ''}
            </td>
        </tr>`;
    }).join('') : '<tr><td colspan="7" class="text-center text-muted py-4">No inspections logged.</td></tr>';
}
async function triggerReinspect(id) {
    const reason = prompt('Enter mandatory reinspection reason:');
    if (!reason || !reason.trim()) return;
    try {
        const fd = new FormData(); fd.append('reinspection_reason', reason.trim());
        const res = await BalajiERP.request(`api/inspections/${id}/reinspect`, { method: 'POST', body: fd });
        BalajiERP.toast(res.message); loadInspections();
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
}
function openNewInsp() {
    document.getElementById('inspForm').reset();
    document.getElementById('in_id').value = '';
    document.getElementById('inspModalTitle').textContent = 'Schedule / Log Property Inspection';
    bootstrap.Modal.getOrCreateInstance('#inspModal').show();
}
function editInsp(id) {
    const r = inspRows.find(x => Number(x.id) === Number(id));
    if (!r) return;
    document.getElementById('in_id').value = r.id;
    document.getElementById('in_prop').value = r.property_id;
    document.getElementById('in_staff').value = r.assigned_to || '';
    document.getElementById('in_date').value = r.inspection_date || '';
    document.getElementById('in_status').value = r.status || 'Scheduled';
    document.getElementById('in_rating').value = r.condition_rating || 'Good';
    document.getElementById('in_summary').value = r.summary || '';
    document.getElementById('in_issues').value = r.issues_found || '';
    let chk = [];
    try { chk = JSON.parse(r.checklist_json || '[]'); } catch(e) {}
    document.querySelectorAll('.in-chk').forEach(el => el.checked = chk.includes(el.value));
    document.getElementById('inspModalTitle').textContent = 'Update Inspection — ' + r.property_code;
    bootstrap.Modal.getOrCreateInstance('#inspModal').show();
}
document.addEventListener('DOMContentLoaded', () => {
    loadInspections();
    BalajiERP.bindAjaxForm('#inspForm', () => { bootstrap.Modal.getOrCreateInstance('#inspModal').hide(); loadInspections(); });
});
</script>
<?= $this->endSection() ?>
