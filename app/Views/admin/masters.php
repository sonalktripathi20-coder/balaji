<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-3">
    <!-- Master Category Sidebar -->
    <div class="col-lg-3">
        <div class="erp-card p-2">
            <div class="px-2 py-2 border-bottom fw-bold small text-uppercase text-muted">Master Categories</div>
            <div class="list-group list-group-flush" style="max-height:70vh;overflow-y:auto;">
                <?php foreach ($masterTypes as $key => $meta): ?>
                    <a href="<?= base_url('masters/' . $key) ?>" class="list-group-item list-group-item-action py-2 small <?= $activeType === $key ? 'active bg-navy border-0' : '' ?>">
                        <?= esc($meta['title']) ?>
                    </a>
                <?php endforeach; ?>
                <a href="#staffAssignmentSection" class="list-group-item list-group-item-action py-2 small text-primary fw-semibold">
                    <i class="bi bi-person-badge me-1"></i>Staff Zone Mapping
                </a>
                <a href="#possessionFormSection" class="list-group-item list-group-item-action py-2 small text-primary fw-semibold">
                    <i class="bi bi-clipboard-check me-1"></i>Possession Forms
                </a>
            </div>
        </div>
    </div>

    <!-- Active Master CRUD Area -->
    <div class="col-lg-9">
        <div class="erp-card p-3 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-0"><?= esc($activeDef['title']) ?></h6>
                    <small class="text-muted">Manage centralized master values (AJAX CRUD)</small>
                </div>
                <div class="d-flex gap-2">
                    <input type="text" id="masterSearch" class="form-control form-control-sm" placeholder="Search..." style="width:180px;">
                    <button class="btn btn-sm btn-navy" onclick="openMasterModal()"><i class="bi bi-plus-lg me-1"></i>Add <?= esc($activeDef['title']) ?></button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0" id="masterTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <?php if (! empty($activeDef['joins'])): ?><th>Parent</th><?php endif; ?>
                            <?php foreach ($activeDef['fields'] as $f): if ($f['type'] !== 'select'): ?>
                                <th><?= esc($f['label']) ?></th>
                            <?php endif; endforeach; ?>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="masterTbody">
                        <tr><td colspan="8" class="text-center py-4 text-muted">Loading records...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Staff Zone/Location Assignment Section -->
        <div class="erp-card p-3 mb-3" id="staffAssignmentSection">
            <h6 class="fw-bold mb-2">Staff &rarr; Zone &rarr; Location Assignment</h6>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Staff Code</th><th>Name</th><th>Type</th><th>Zone</th><th>Location</th><th>Action</th></tr></thead>
                    <tbody>
                    <?php foreach ($staffList as $st): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($st['staff_code']) ?></td>
                            <td><?= esc($st['full_name']) ?><div class="small text-muted"><?= esc($st['designation']) ?></div></td>
                            <td><?= esc($st['staff_type_name'] ?? '-') ?></td>
                            <td><?= esc($st['zone_name'] ?? 'All') ?></td>
                            <td><?= esc($st['location_name'] ?? 'All') ?></td>
                            <td><button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick='openStaffAssignModal(<?= json_encode($st) ?>)'>Assign</button></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Possession Forms Section -->
        <div class="erp-card p-3" id="possessionFormSection">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Possession Handover Forms</h6>
                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#possessionModal"><i class="bi bi-plus-lg me-1"></i>New Handover Form</button>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Form Code</th><th>Property</th><th>Customer</th><th>Handover Date</th><th>Keys</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($possessionForms)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-3">No possession forms recorded yet.</td></tr>
                    <?php else: foreach ($possessionForms as $pf): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($pf['form_code']) ?></td>
                            <td><?= esc($pf['property_code']) ?></td>
                            <td><?= esc($pf['customer_name'] ?? '-') ?></td>
                            <td><?= esc($pf['handover_date']) ?></td>
                            <td><?= (int) $pf['keys_handed_over'] ?></td>
                            <td><?= status_badge($pf['status']) ?></td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Master Record Modal -->
<div class="modal fade" id="masterModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="masterForm" action="<?= base_url('api/masters/' . $activeType . '/save') ?>">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="masterModalTitle">Add <?= esc($activeDef['title']) ?></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="master_id" value="">
                <?php foreach ($activeDef['fields'] as $f): ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold"><?= esc($f['label']) ?><?= !empty($f['required']) ? ' *' : '' ?></label>
                        <?php if ($f['type'] === 'select'): ?>
                            <select name="<?= esc($f['name']) ?>" id="mf_<?= esc($f['name']) ?>" class="form-select form-select-sm" <?= !empty($f['required']) ? 'required' : '' ?>>
                                <option value="">-- Select <?= esc($f['label']) ?> --</option>
                                <?php foreach ($sources[$f['source']] ?? [] as $opt): ?>
                                    <option value="<?= (int) $opt['id'] ?>"><?= esc($opt['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="<?= esc($f['type']) ?>" name="<?= esc($f['name']) ?>" id="mf_<?= esc($f['name']) ?>" class="form-control form-control-sm" value="<?= esc($f['default'] ?? '') ?>" <?= !empty($f['step']) ? 'step="' . esc($f['step']) . '"' : '' ?> <?= !empty($f['required']) ? 'required' : '' ?>>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-sm btn-navy">Save Record</button>
            </div>
        </form>
    </div>
</div>

<!-- Staff Assignment Modal -->
<div class="modal fade" id="staffAssignModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="staffAssignForm" action="<?= base_url('api/masters/staff-assign') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Assign Staff Zone &amp; Location</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="staff_profile_id" id="sa_id">
                <div class="mb-2"><label class="form-label small fw-semibold">Staff Type</label>
                    <select name="staff_type_id" id="sa_staff_type_id" class="form-select form-select-sm">
                        <?php foreach ($staffTypes as $st): ?><option value="<?= (int)$st['id'] ?>"><?= esc($st['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Designation</label><input type="text" name="designation" id="sa_designation" class="form-control form-control-sm"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Assigned Zone</label>
                    <select name="zone_id" id="sa_zone_id" class="form-select form-select-sm" onchange="BalajiERP.loadDependentSelect('api/masters/dependent?type=locations&parent_id=' + this.value, document.getElementById('sa_location_id'), '-- Select Location --')">
                        <option value="">-- Select Zone --</option>
                        <?php foreach ($zones as $z): ?><option value="<?= (int)$z['id'] ?>"><?= esc($z['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Assigned Location</label>
                    <select name="location_id" id="sa_location_id" class="form-select form-select-sm"><option value="">-- Select Location --</option></select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Assignment</button></div>
        </form>
    </div>
</div>

<!-- Possession Form Modal -->
<div class="modal fade" id="possessionModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="possessionForm" action="<?= base_url('api/masters/possession-form') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Create Possession Handover Form</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Property *</label>
                    <select name="property_id" class="form-select form-select-sm" required>
                        <option value="">-- Select Property --</option>
                        <?php foreach ($propertiesList as $pr): ?><option value="<?= (int)$pr['id'] ?>"><?= esc($pr['property_code'] . ' - ' . $pr['title']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Customer</label>
                    <select name="customer_id" class="form-select form-select-sm">
                        <option value="">-- Select Customer --</option>
                        <?php foreach ($customersList as $cu): ?><option value="<?= (int)$cu['id'] ?>"><?= esc($cu['customer_code'] . ' - ' . $cu['full_name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Checklist Template</label>
                    <select name="checklist_id" class="form-select form-select-sm">
                        <?php foreach ($checklistsList as $cl): ?><option value="<?= (int)$cl['id'] ?>"><?= esc($cl['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Handover Date</label><input type="date" name="handover_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Keys Handed Over</label><input type="number" name="keys_handed_over" class="form-control form-control-sm" value="2"></div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Electric Meter Reading</label><input type="text" name="meter_reading_electric" class="form-control form-control-sm" placeholder="e.g. 14250 kWh"></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Water Meter Reading</label><input type="text" name="meter_reading_water" class="form-control form-control-sm" placeholder="e.g. 880 KL"></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Remarks</label><textarea name="remarks" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Handover Form</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const activeType = <?= json_encode($activeType) ?>;
const activeFields = <?= json_encode($activeDef['fields']) ?>;
const hasParent = <?= !empty($activeDef['joins']) ? 'true' : 'false' ?>;
let masterRows = [];

async function loadMasterTable() {
    const q = document.getElementById('masterSearch').value.trim();
    const res = await BalajiERP.request('api/masters/' + activeType + '?q=' + encodeURIComponent(q));
    masterRows = res.data || [];
    const tbody = document.getElementById('masterTbody');
    if (!masterRows.length) {
        tbody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-4">No master records found.</td></tr>';
        return;
    }
    tbody.innerHTML = masterRows.map(row => {
        let cells = `<td>#${row.id}</td>`;
        if (hasParent) cells += `<td class="small text-muted">${BalajiERP.escapeHtml(row.parent_name || '-')}</td>`;
        activeFields.forEach(f => {
            if (f.type !== 'select') {
                cells += `<td>${BalajiERP.escapeHtml(row[f.name] ?? '')}</td>`;
            }
        });
        const badge = Number(row.is_active) === 1
            ? '<span class="badge bg-success-subtle text-success">Active</span>'
            : '<span class="badge bg-secondary-subtle text-secondary">Inactive</span>';
        return `<tr>
            ${cells}
            <td>${badge}</td>
            <td class="text-end text-nowrap">
                <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="editMaster(${row.id})">Edit</button>
                <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="toggleMaster(${row.id})">${Number(row.is_active) === 1 ? 'Deactivate' : 'Activate'}</button>
                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="deleteMaster(${row.id})"><i class="bi bi-trash"></i></button>
            </td>
        </tr>`;
    }).join('');
}

function openMasterModal() {
    document.getElementById('masterForm').reset();
    document.getElementById('master_id').value = '';
    document.getElementById('masterModalTitle').textContent = 'Add <?= esc($activeDef['title']) ?>';
    bootstrap.Modal.getOrCreateInstance('#masterModal').show();
}

function editMaster(id) {
    const row = masterRows.find(r => Number(r.id) === Number(id));
    if (!row) return;
    document.getElementById('master_id').value = row.id;
    activeFields.forEach(f => {
        const el = document.getElementById('mf_' + f.name);
        if (el) el.value = row[f.name] ?? '';
    });
    document.getElementById('masterModalTitle').textContent = 'Edit <?= esc($activeDef['title']) ?> #' + id;
    bootstrap.Modal.getOrCreateInstance('#masterModal').show();
}

async function toggleMaster(id) {
    try {
        const res = await BalajiERP.request('api/masters/' + activeType + '/toggle/' + id, { method: 'POST' });
        BalajiERP.toast(res.message);
        loadMasterTable();
    } catch (e) { BalajiERP.toast(e.message, 'danger'); }
}

function deleteMaster(id) {
    BalajiERP.confirmAction('Delete Master Record', 'Are you sure you want to permanently delete this record?', async () => {
        try {
            const res = await BalajiERP.request('api/masters/' + activeType + '/delete/' + id, { method: 'POST' });
            BalajiERP.toast(res.message);
            loadMasterTable();
        } catch (e) { BalajiERP.toast(e.message, 'danger'); }
    });
}

function openStaffAssignModal(st) {
    document.getElementById('sa_id').value = st.id;
    document.getElementById('sa_staff_type_id').value = st.staff_type_id || '';
    document.getElementById('sa_designation').value = st.designation || '';
    document.getElementById('sa_zone_id').value = st.zone_id || '';
    if (st.zone_id) {
        BalajiERP.loadDependentSelect('api/masters/dependent?type=locations&parent_id=' + st.zone_id, document.getElementById('sa_location_id'), '-- Select Location --', st.location_id);
    }
    bootstrap.Modal.getOrCreateInstance('#staffAssignModal').show();
}

document.addEventListener('DOMContentLoaded', () => {
    loadMasterTable();
    document.getElementById('masterSearch').addEventListener('input', loadMasterTable);
    BalajiERP.bindAjaxForm('#masterForm', () => {
        bootstrap.Modal.getOrCreateInstance('#masterModal').hide();
        loadMasterTable();
    });
    BalajiERP.bindAjaxForm('#staffAssignForm', () => location.reload());
    BalajiERP.bindAjaxForm('#possessionForm', () => location.reload());
});
</script>
<?= $this->endSection() ?>
