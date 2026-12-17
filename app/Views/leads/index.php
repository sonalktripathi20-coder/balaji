<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Search</label><input type="text" id="leadSearch" class="form-control form-control-sm" placeholder="Lead ID, name, mobile..."></div>
        <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Stage</label>
            <select id="leadStageFilter" class="form-select form-select-sm"><option value="">All Stages</option>
                <?php foreach ($stages as $s): ?><option value="<?= (int)$s['id'] ?>"><?= esc($s['name']) ?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><label class="form-label small fw-semibold mb-1">Priority</label>
            <select id="leadPriorityFilter" class="form-select form-select-sm"><option value="">All</option><option>Hot</option><option>Warm</option><option>Cold</option></select>
        </div>
        <div class="col-md-4 text-md-end">
            <a href="<?= base_url('leads/kanban') ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-kanban"></i> Kanban View</a>
            <button class="btn btn-sm btn-navy" onclick="openLeadModal()"><i class="bi bi-plus-lg me-1"></i>New Lead</button>
        </div>
    </div>
</div>

<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Lead ID</th><th>Prospect</th><th>Source &amp; Service</th><th>Priority</th><th>Stage</th><th>Consent</th><th>Staff</th><th class="text-end">Actions</th></tr></thead>
            <tbody id="leadTbody"><tr><td colspan="8" class="text-center text-muted py-4">Loading leads...</td></tr></tbody>
        </table>
    </div>
</div>

<!-- Add/Edit Lead Modal -->
<div class="modal fade" id="leadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="leadForm" action="<?= base_url('api/leads/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="leadModalTitle">Create New Lead</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="ld_id">
                <div id="dupWarning" class="alert alert-warning py-2 small d-none"></div>
                <div class="row g-2">
                    <div class="col-md-4"><label class="form-label small fw-semibold">Customer Name *</label><input type="text" name="customer_name" id="ld_name" class="form-control form-control-sm" required></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Mobile *</label><input type="text" name="mobile" id="ld_mobile" class="form-control form-control-sm" required onblur="checkDuplicateLead()"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" id="ld_email" class="form-control form-control-sm" onblur="checkDuplicateLead()"></div>

                    <div class="col-md-3"><label class="form-label small fw-semibold">Lead Source</label>
                        <select name="lead_source_id" id="ld_source" class="form-select form-select-sm"><?php foreach ($sources as $s): ?><option value="<?= (int)$s['id'] ?>"><?= esc($s['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Service Required</label>
                        <select name="service_type_id" id="ld_service" class="form-select form-select-sm"><?php foreach ($serviceTypes as $st): ?><option value="<?= (int)$st['id'] ?>"><?= esc($st['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Property Type</label>
                        <select name="property_type_id" id="ld_ptype" class="form-select form-select-sm"><?php foreach ($propertyTypes as $pt): ?><option value="<?= (int)$pt['id'] ?>"><?= esc($pt['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Priority</label>
                        <select name="priority" id="ld_priority" class="form-select form-select-sm"><option>Hot</option><option selected>Warm</option><option>Cold</option></select>
                    </div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">Preferred Zone</label>
                        <select name="preferred_zone_id" id="ld_zone" class="form-select form-select-sm"><option value="">-- Any --</option><?php foreach ($zones as $z): ?><option value="<?= (int)$z['id'] ?>"><?= esc($z['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Preferred Location</label>
                        <select name="preferred_location_id" id="ld_loc" class="form-select form-select-sm"><option value="">-- Any --</option></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Shortlisted Property</label>
                        <select name="preferred_property_id" id="ld_prop" class="form-select form-select-sm"><option value="">-- Optional --</option><?php foreach ($properties as $pr): ?><option value="<?= (int)$pr['id'] ?>"><?= esc($pr['property_code'] . ' - ' . $pr['title']) ?></option><?php endforeach; ?></select>
                    </div>

                    <div class="col-md-3"><label class="form-label small fw-semibold">Budget Min</label><input type="number" name="budget_min" id="ld_bmin" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Budget Max</label><input type="number" name="budget_max" id="ld_bmax" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Inquiry Stage</label>
                        <select name="stage_id" id="ld_stage" class="form-select form-select-sm"><?php foreach ($stages as $s): ?><option value="<?= (int)$s['id'] ?>"><?= esc($s['name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Assign Staff</label>
                        <select name="assigned_staff_id" id="ld_staff" class="form-select form-select-sm"><option value="auto">Auto-Assign</option><?php foreach ($staffUsers as $su): ?><option value="<?= (int)$su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?></select>
                    </div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">Telecaller</label>
                        <select name="assigned_telecaller_id" id="ld_tele" class="form-select form-select-sm"><?php foreach ($telecallers as $tc): ?><option value="<?= (int)$tc['id'] ?>"><?= esc($tc['full_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Channel Partner</label>
                        <select name="channel_partner_id" id="ld_cp" class="form-select form-select-sm"><option value="">Direct</option><?php foreach ($channelPartners as $cp): ?><option value="<?= (int)$cp['id'] ?>"><?= esc($cp['company_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Next Follow-up</label><input type="datetime-local" name="next_followup_at" id="ld_follow" class="form-control form-control-sm"></div>
                    <div class="col-md-12"><label class="form-label small fw-semibold">Notes / Requirement</label><textarea name="remarks" id="ld_remarks" class="form-control form-control-sm" rows="2"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-sm btn-navy">Save Lead</button></div>
        </form>
    </div>
</div>

<!-- Follow-up / Consent Modal -->
<div class="modal fade" id="followupModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="followupForm">
            <div class="modal-header"><h6 class="modal-title fw-bold">Schedule Follow-up</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Type</label><select name="followup_type" class="form-select form-select-sm"><option>Call</option><option>WhatsApp</option><option>Email</option><option>Site Visit</option><option>Meeting</option></select></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Scheduled Date &amp; Time</label><input type="datetime-local" name="scheduled_at" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Notes</label><textarea name="notes" class="form-control form-control-sm" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Follow-up</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let leadRows = [];
async function loadLeads() {
    const p = new URLSearchParams({
        q: document.getElementById('leadSearch').value.trim(),
        stage_id: document.getElementById('leadStageFilter').value,
        priority: document.getElementById('leadPriorityFilter').value
    });
    const res = await BalajiERP.request('api/leads?' + p.toString());
    leadRows = res.data || [];
    const tbody = document.getElementById('leadTbody');
    if (!leadRows.length) { tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No leads found.</td></tr>'; return; }
    tbody.innerHTML = leadRows.map(l => {
        const prioC = { Hot:'danger', Warm:'warning', Cold:'secondary' }[l.priority] || 'secondary';
        const conC = { Confirmed:'success', Declined:'danger', Pending:'warning' }[l.consent_status] || 'secondary';
        return `<tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(l.lead_code)} ${Number(l.is_duplicate_flagged)?'<span class="badge bg-warning text-dark">Dup</span>':''}</td>
            <td><div class="fw-semibold">${BalajiERP.escapeHtml(l.customer_name)}</div><small class="text-muted">${BalajiERP.escapeHtml(l.mobile)}</small></td>
            <td class="small">${BalajiERP.escapeHtml(l.source_name || '-')}<div class="text-muted">${BalajiERP.escapeHtml(l.service_name || '-')}</div></td>
            <td><span class="badge bg-${prioC}-subtle text-${prioC}">${BalajiERP.escapeHtml(l.priority)}</span></td>
            <td><span class="badge bg-primary-subtle text-primary">${BalajiERP.escapeHtml(l.stage_name || 'New')}</span></td>
            <td><span class="badge bg-${conC}-subtle text-${conC}">${BalajiERP.escapeHtml(l.consent_status)}</span></td>
            <td class="small">${BalajiERP.escapeHtml(l.staff_name || '-')}</td>
            <td class="text-end text-nowrap">
                <button class="btn btn-xs btn-outline-info py-0 px-2 small" onclick="sendConsent(${l.id})" title="Send Consent Link"><i class="bi bi-link-45deg"></i> Consent</button>
                <button class="btn btn-xs btn-outline-primary py-0 px-2 small" onclick="openFollowup(${l.id})">Follow-up</button>
                <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="editLead(${l.id})">Edit</button>
            </td>
        </tr>`;
    }).join('');
}

async function checkDuplicateLead() {
    const mobile = document.getElementById('ld_mobile').value.trim();
    const email = document.getElementById('ld_email').value.trim();
    const id = document.getElementById('ld_id').value || 0;
    const box = document.getElementById('dupWarning');
    if (!mobile && !email) { box.classList.add('d-none'); return; }
    const res = await BalajiERP.request(`api/leads/check-duplicate?mobile=${encodeURIComponent(mobile)}&email=${encodeURIComponent(email)}&exclude_id=${id}`);
    const dups = res.data?.duplicates || [];
    if (dups.length) {
        box.classList.remove('d-none');
        box.innerHTML = `<i class="bi bi-exclamation-triangle me-1"></i><strong>Duplicate Lead Detected:</strong> Matches existing lead ${dups.map(d => d.lead_code + ' (' + d.customer_name + ')').join(', ')}.`;
    } else {
        box.classList.add('d-none');
    }
}

function openLeadModal() {
    document.getElementById('leadForm').reset();
    document.getElementById('ld_id').value = '';
    document.getElementById('dupWarning').classList.add('d-none');
    document.getElementById('leadModalTitle').textContent = 'Create New Lead';
    bootstrap.Modal.getOrCreateInstance('#leadModal').show();
}

async function editLead(id) {
    const l = leadRows.find(x => Number(x.id) === Number(id));
    if (!l) return;
    document.getElementById('ld_id').value = l.id;
    document.getElementById('ld_name').value = l.customer_name || '';
    document.getElementById('ld_mobile').value = l.mobile || '';
    document.getElementById('ld_email').value = l.email || '';
    document.getElementById('ld_source').value = l.lead_source_id || '';
    document.getElementById('ld_service').value = l.service_type_id || '';
    document.getElementById('ld_ptype').value = l.property_type_id || '';
    document.getElementById('ld_priority').value = l.priority || 'Warm';
    document.getElementById('ld_zone').value = l.preferred_zone_id || '';
    if (l.preferred_zone_id) await BalajiERP.loadDependentSelect('api/masters/dependent?type=locations&parent_id=' + l.preferred_zone_id, document.getElementById('ld_loc'), '-- Any --', l.preferred_location_id);
    document.getElementById('ld_prop').value = l.preferred_property_id || '';
    document.getElementById('ld_bmin').value = l.budget_min || 0;
    document.getElementById('ld_bmax').value = l.budget_max || 0;
    document.getElementById('ld_stage').value = l.stage_id || 1;
    document.getElementById('ld_staff').value = l.assigned_staff_id || 'auto';
    document.getElementById('ld_tele').value = l.assigned_telecaller_id || '';
    document.getElementById('ld_cp').value = l.channel_partner_id || '';
    document.getElementById('ld_remarks').value = l.remarks || '';
    document.getElementById('leadModalTitle').textContent = 'Edit Lead ' + l.lead_code;
    bootstrap.Modal.getOrCreateInstance('#leadModal').show();
}

async function sendConsent(id) {
    try {
        const fd = new FormData();
        fd.append('channel', 'WhatsApp');
        const res = await BalajiERP.request('api/leads/' + id + '/consent-invite', { method: 'POST', body: fd });
        BalajiERP.toast(res.message);
        navigator.clipboard?.writeText(res.data.consent_url).catch(()=>{});
        window.open(res.data.consent_url, '_blank');
    } catch (e) { BalajiERP.toast(e.message, 'danger'); }
}

function openFollowup(id) {
    const form = document.getElementById('followupForm');
    form.setAttribute('action', 'api/leads/' + id + '/followup');
    bootstrap.Modal.getOrCreateInstance('#followupModal').show();
}

document.addEventListener('DOMContentLoaded', () => {
    loadLeads();
    ['leadSearch', 'leadStageFilter', 'leadPriorityFilter'].forEach(id => document.getElementById(id).addEventListener('input', loadLeads));
    document.getElementById('ld_zone').addEventListener('change', function () {
        BalajiERP.loadDependentSelect('api/masters/dependent?type=locations&parent_id=' + this.value, document.getElementById('ld_loc'), '-- Any --');
    });
    BalajiERP.bindAjaxForm('#leadForm', () => { bootstrap.Modal.getOrCreateInstance('#leadModal').hide(); loadLeads(); });
    BalajiERP.bindAjaxForm('#followupForm', () => { bootstrap.Modal.getOrCreateInstance('#followupModal').hide(); loadLeads(); });
});
</script>
<?= $this->endSection() ?>
