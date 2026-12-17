<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Search</label>
            <input type="text" id="propSearch" class="form-control form-control-sm" placeholder="Code, title or location...">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Zone</label>
            <select id="filterZone" class="form-select form-select-sm">
                <option value="">All Zones</option>
                <?php foreach ($zones as $z): ?><option value="<?= (int)$z['id'] ?>"><?= esc($z['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Location</label>
            <select id="filterLocation" class="form-select form-select-sm"><option value="">All Locations</option></select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select id="filterStatus" class="form-select form-select-sm">
                <option value="">All Status</option>
                <?php foreach (['Available','Reserved','Rented','Sold','Under Maintenance','Inactive'] as $st): ?>
                    <option value="<?= $st ?>"><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 text-md-end">
            <a href="<?= base_url('properties/map') ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-geo-alt"></i> Map</a>
            <?php if (has_permission('properties.create')): ?>
                <button class="btn btn-sm btn-navy" onclick="openPropertyModal()"><i class="bi bi-plus-lg me-1"></i>Add Property</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Property Title</th>
                    <th>Location</th>
                    <th>Type / Area</th>
                    <th>Owner</th>
                    <th>Assigned Staff</th>
                    <th>Expected Pricing</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody id="propTbody">
                <tr><td colspan="9" class="text-center text-muted py-4">Loading properties...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Property Add/Edit Modal -->
<div class="modal fade" id="propertyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="propertyForm" action="<?= base_url('api/properties/save') ?>" enctype="multipart/form-data">
            <div class="modal-header">
                <h6 class="modal-title fw-bold" id="propModalTitle">Register New Property</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="prop_id">
                <div class="row g-2">
                    <div class="col-md-8"><label class="form-label small fw-semibold">Property Title *</label><input type="text" name="title" id="prop_title" class="form-control form-control-sm" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Owner</label>
                        <select name="owner_id" id="prop_owner_id" class="form-select form-select-sm">
                            <option value="">-- Select Owner --</option>
                            <?php foreach ($owners as $o): ?><option value="<?= (int)$o['id'] ?>"><?= esc($o['owner_code'] . ' - ' . $o['full_name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Zone</label>
                        <select name="zone_id" id="prop_zone_id" class="form-select form-select-sm">
                            <option value="">-- Select Zone --</option>
                            <?php foreach ($zones as $z): ?><option value="<?= (int)$z['id'] ?>"><?= esc($z['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Location</label>
                        <select name="location_id" id="prop_location_id" class="form-select form-select-sm"><option value="">-- Select Location --</option></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Sub-Location</label>
                        <select name="sub_location_id" id="prop_sub_location_id" class="form-select form-select-sm"><option value="">-- Select Sub-Location --</option></select>
                    </div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">Property Type</label>
                        <select name="property_type_id" id="prop_type_id" class="form-select form-select-sm">
                            <option value="">-- Select Type --</option>
                            <?php foreach ($propertyTypes as $pt): ?><option value="<?= (int)$pt['id'] ?>"><?= esc($pt['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Sub-Property Type</label>
                        <select name="sub_property_type_id" id="prop_sub_type_id" class="form-select form-select-sm"><option value="">-- Select Sub-Type --</option></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Assigned Staff</label>
                        <?php if (in_array(user_role(), ['super_admin', 'operations'], true)): ?>
                            <select name="assigned_staff_id" id="prop_staff_id" class="form-select form-select-sm">
                                <?php foreach ($staffUsers as $su): ?><option value="<?= (int)$su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="hidden" name="assigned_staff_id" id="prop_staff_id" value="<?= (int) ($authUser['id'] ?? 0) ?>">
                            <input type="text" class="form-control form-control-sm bg-light" value="<?= esc($authUser['full_name'] ?? 'Self') ?> (Auto-assigned)" readonly>
                        <?php endif; ?>
                    </div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">Builder</label>
                        <select name="builder_id" id="prop_builder_id" class="form-select form-select-sm">
                            <option value="">-- Select Builder --</option>
                            <?php foreach ($builders as $b): ?><option value="<?= (int)$b['id'] ?>"><?= esc($b['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Building</label>
                        <select name="building_id" id="prop_building_id" class="form-select form-select-sm"><option value="">-- Select Building --</option></select>
                    </div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Unit No.</label><input type="text" name="unit_number" id="prop_unit" class="form-control form-control-sm"></div>
                    <div class="col-md-2"><label class="form-label small fw-semibold">Floor</label><input type="text" name="floor_number" id="prop_floor" class="form-control form-control-sm"></div>

                    <div class="col-md-3"><label class="form-label small fw-semibold">Carpet Area (SqFt)</label><input type="number" step="0.01" name="carpet_area" id="prop_carpet" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Built-up Area</label><input type="number" step="0.01" name="builtup_area" id="prop_builtup" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Config / BHK</label><input type="text" name="bhk" id="prop_bhk" class="form-control form-control-sm" placeholder="e.g. 3 BHK"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Furnishing</label>
                        <select name="furnishing_status" id="prop_furnishing" class="form-select form-select-sm">
                            <option>Unfurnished</option><option selected>Semi-Furnished</option><option>Fully Furnished</option>
                        </select>
                    </div>

                    <div class="col-md-3"><label class="form-label small fw-semibold">Service *</label>
                        <select name="service_category" id="prop_service" class="form-select form-select-sm">
                            <option value="Buy">Buy</option><option value="Rent">Rent</option><option value="Both">Both</option>
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Expected Sale (INR)</label><input type="number" step="0.01" name="expected_sale_price" id="prop_sale" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Expected Rent / Mo</label><input type="number" step="0.01" name="expected_rent" id="prop_rent" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Maintenance / Mo</label><input type="number" step="0.01" name="maintenance_charges" id="prop_maint" class="form-control form-control-sm" value="0"></div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">Security Deposit</label><input type="number" step="0.01" name="security_deposit" id="prop_deposit" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Status *</label>
                        <select name="status" id="prop_status" class="form-select form-select-sm">
                            <option>Available</option><option>Reserved</option><option>Rented</option><option>Sold</option><option>Under Maintenance</option><option>Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Property Images</label><input type="file" name="images[]" class="form-control form-control-sm" multiple accept="image/*"></div>
                    <div class="col-md-12"><label class="form-label small fw-semibold">Amenities (comma-separated)</label><input type="text" name="amenities" id="prop_amenities" class="form-control form-control-sm" placeholder="Gym, Pool, Parking, 24x7 Security"></div>
                    <div class="col-md-12"><label class="form-label small fw-semibold">Description</label><textarea name="description" id="prop_desc" class="form-control form-control-sm" rows="2"></textarea></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-sm btn-navy">Save Property</button>
            </div>
        </form>
    </div>
</div>
<!-- Assign Staff / Work Modal (Admin/Operations) -->
<div class="modal fade" id="assignStaffModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="assignStaffForm">
            <div class="modal-header"><h6 class="modal-title fw-bold">Assign Property &amp; Work to Staff</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="alert alert-light border py-2 small mb-2" id="assignPropLabel"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Assign To Staff *</label>
                    <select name="assigned_staff_id" id="as_staff_id" class="form-select form-select-sm" required>
                        <?php foreach ($staffUsers as $su): ?><option value="<?= (int)$su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Work / Task Title (Optional - auto-creates Task)</label>
                    <input type="text" name="work_title" class="form-control form-control-sm" placeholder="e.g. Arrange site visit & verify keys">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Priority</label>
                        <select name="priority" class="form-select form-select-sm"><option>Medium</option><option selected>High</option><option>Urgent</option></select>
                    </div>
                    <div class="col-6"><label class="form-label small fw-semibold">Deadline</label>
                        <input type="datetime-local" name="deadline" class="form-control form-control-sm" value="<?= date('Y-m-d\TH:i', strtotime('+3 days')) ?>">
                    </div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Work Instructions</label>
                    <textarea name="work_notes" class="form-control form-control-sm" rows="2" placeholder="Instructions for assigned staff..."></textarea>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Assign Work</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const canAssignStaff = <?= in_array(user_role(), ['super_admin', 'operations'], true) ? 'true' : 'false' ?>;
let propRows = [];
function fmtInr(v) {
    return '₹' + Number(v || 0).toLocaleString('en-IN');
}
function badgeHtml(st) {
    const map = { Available:'success', Rented:'primary', Reserved:'warning', Sold:'dark', 'Under Maintenance':'warning', Inactive:'secondary' };
    const c = map[st] || 'secondary';
    return `<span class="badge bg-${c}-subtle text-${c} border border-${c}-subtle">${BalajiERP.escapeHtml(st)}</span>`;
}

async function loadProperties() {
    const params = new URLSearchParams({
        q: document.getElementById('propSearch').value.trim(),
        zone_id: document.getElementById('filterZone').value,
        location_id: document.getElementById('filterLocation').value,
        status: document.getElementById('filterStatus').value
    });
    const res = await BalajiERP.request('api/properties?' + params.toString());
    propRows = res.data || [];
    const tbody = document.getElementById('propTbody');
    if (!propRows.length) {
        tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-4">No properties match your filters.</td></tr>';
        return;
    }
    tbody.innerHTML = propRows.map(p => `
        <tr>
            <td class="fw-semibold text-primary"><a href="${BalajiERP.url('properties/view/' + p.id)}" class="text-decoration-none">${BalajiERP.escapeHtml(p.property_code)}</a></td>
            <td><div class="fw-semibold">${BalajiERP.escapeHtml(p.title)}</div><small class="text-muted">${BalajiERP.escapeHtml(p.furnishing_status)} &middot; ${BalajiERP.escapeHtml(p.service_category)}</small></td>
            <td class="small">${BalajiERP.escapeHtml(p.location_name || '-')}<div class="text-muted">${BalajiERP.escapeHtml(p.zone_name || '')}</div></td>
            <td class="small">${BalajiERP.escapeHtml(p.property_type_name || '-')}<div class="text-muted">${Number(p.carpet_area)} SqFt</div></td>
            <td class="small">${BalajiERP.escapeHtml(p.owner_name || '-')}</td>
            <td class="small"><span class="fw-semibold">${BalajiERP.escapeHtml(p.staff_name || 'Unassigned')}</span>${p.created_by_name ? `<div class="text-muted" style="font-size:0.7rem;">Added: ${BalajiERP.escapeHtml(p.created_by_name)}</div>` : ''}</td>
            <td class="small">Sale: ${fmtInr(p.expected_sale_price)}<div class="text-muted">Rent: ${fmtInr(p.expected_rent)}/mo</div></td>
            <td>${badgeHtml(p.status)}</td>
            <td class="text-end text-nowrap">
                <a href="${BalajiERP.url('properties/view/' + p.id)}" class="btn btn-xs btn-outline-primary py-0 px-2 small">View 360</a>
                ${canAssignStaff ? `<button class="btn btn-xs btn-outline-info py-0 px-2 small" onclick="openAssignStaff(${p.id})">Assign</button>` : ''}
                <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="editProperty(${p.id})">Edit</button>
                <button class="btn btn-xs btn-outline-warning py-0 px-2 small" onclick="toggleProperty(${p.id})">${p.status === 'Inactive' ? 'Activate' : 'Deactivate'}</button>
            </td>
        </tr>`).join('');
}

function openPropertyModal() {
    document.getElementById('propertyForm').reset();
    document.getElementById('prop_id').value = '';
    document.getElementById('propModalTitle').textContent = 'Register New Property';
    bootstrap.Modal.getOrCreateInstance('#propertyModal').show();
}

async function editProperty(id) {
    const p = propRows.find(x => Number(x.id) === Number(id));
    if (!p) return;
    document.getElementById('prop_id').value = p.id;
    document.getElementById('prop_title').value = p.title || '';
    document.getElementById('prop_owner_id').value = p.owner_id || '';
    document.getElementById('prop_staff_id').value = p.assigned_staff_id || '';
    document.getElementById('prop_zone_id').value = p.zone_id || '';
    if (p.zone_id) await BalajiERP.loadDependentSelect('api/masters/dependent?type=locations&parent_id=' + p.zone_id, document.getElementById('prop_location_id'), '-- Select Location --', p.location_id);
    if (p.location_id) await BalajiERP.loadDependentSelect('api/masters/dependent?type=sub_locations&parent_id=' + p.location_id, document.getElementById('prop_sub_location_id'), '-- Select Sub-Location --', p.sub_location_id);
    document.getElementById('prop_type_id').value = p.property_type_id || '';
    if (p.property_type_id) await BalajiERP.loadDependentSelect('api/masters/dependent?type=sub_property_types&parent_id=' + p.property_type_id, document.getElementById('prop_sub_type_id'), '-- Select Sub-Type --', p.sub_property_type_id);
    document.getElementById('prop_builder_id').value = p.builder_id || '';
    if (p.builder_id) await BalajiERP.loadDependentSelect('api/masters/dependent?type=buildings&parent_id=' + p.builder_id, document.getElementById('prop_building_id'), '-- Select Building --', p.building_id);
    document.getElementById('prop_unit').value = p.unit_number || '';
    document.getElementById('prop_floor').value = p.floor_number || '';
    document.getElementById('prop_carpet').value = p.carpet_area || 0;
    document.getElementById('prop_builtup').value = p.builtup_area || 0;
    document.getElementById('prop_bhk').value = p.bhk || '';
    document.getElementById('prop_furnishing').value = p.furnishing_status || 'Semi-Furnished';
    document.getElementById('prop_service').value = p.service_category || 'Buy';
    document.getElementById('prop_sale').value = p.expected_sale_price || 0;
    document.getElementById('prop_rent').value = p.expected_rent || 0;
    document.getElementById('prop_maint').value = p.maintenance_charges || 0;
    document.getElementById('prop_deposit').value = p.security_deposit || 0;
    document.getElementById('prop_status').value = p.status || 'Available';
    try { document.getElementById('prop_amenities').value = (JSON.parse(p.amenities_json || '[]')).join(', '); } catch(e) {}
    document.getElementById('prop_desc').value = p.description || '';
    document.getElementById('propModalTitle').textContent = 'Edit Property ' + p.property_code;
    bootstrap.Modal.getOrCreateInstance('#propertyModal').show();
}

function openAssignStaff(id) {
    const p = propRows.find(x => Number(x.id) === Number(id));
    if (!p) return;
    document.getElementById('assignStaffForm').reset();
    document.getElementById('assignStaffForm').setAttribute('action', 'api/properties/' + id + '/assign-staff');
    document.getElementById('assignPropLabel').textContent = p.property_code + ' — ' + p.title;
    document.getElementById('as_staff_id').value = p.assigned_staff_id || '';
    bootstrap.Modal.getOrCreateInstance('#assignStaffModal').show();
}

async function toggleProperty(id) {
    const res = await BalajiERP.request('api/properties/deactivate/' + id, { method: 'POST' });
    BalajiERP.toast(res.message);
    loadProperties();
}

document.addEventListener('DOMContentLoaded', () => {
    loadProperties();
    ['propSearch', 'filterStatus', 'filterLocation'].forEach(id => {
        document.getElementById(id).addEventListener('input', loadProperties);
    });
    document.getElementById('filterZone').addEventListener('change', async function () {
        await BalajiERP.loadDependentSelect('api/masters/dependent?type=locations&parent_id=' + this.value, document.getElementById('filterLocation'), 'All Locations');
        loadProperties();
    });
    document.getElementById('prop_zone_id').addEventListener('change', function () {
        BalajiERP.loadDependentSelect('api/masters/dependent?type=locations&parent_id=' + this.value, document.getElementById('prop_location_id'), '-- Select Location --');
    });
    document.getElementById('prop_location_id').addEventListener('change', function () {
        BalajiERP.loadDependentSelect('api/masters/dependent?type=sub_locations&parent_id=' + this.value, document.getElementById('prop_sub_location_id'), '-- Select Sub-Location --');
    });
    document.getElementById('prop_type_id').addEventListener('change', function () {
        BalajiERP.loadDependentSelect('api/masters/dependent?type=sub_property_types&parent_id=' + this.value, document.getElementById('prop_sub_type_id'), '-- Select Sub-Type --');
    });
    document.getElementById('prop_builder_id').addEventListener('change', function () {
        BalajiERP.loadDependentSelect('api/masters/dependent?type=buildings&parent_id=' + this.value, document.getElementById('prop_building_id'), '-- Select Building --');
    });
    BalajiERP.bindAjaxForm('#propertyForm', () => {
        bootstrap.Modal.getOrCreateInstance('#propertyModal').hide();
        loadProperties();
    });
    BalajiERP.bindAjaxForm('#assignStaffForm', () => {
        bootstrap.Modal.getOrCreateInstance('#assignStaffModal').hide();
        loadProperties();
    });
});
</script>
<?= $this->endSection() ?>
