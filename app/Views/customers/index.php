<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label small fw-semibold mb-1">Search</label><input type="text" id="custSearch" class="form-control form-control-sm" placeholder="Name, code, mobile or PAN..."></div>
        <div class="col-md-3"><label class="form-label small fw-semibold mb-1">KYC Status</label>
            <select id="custKycFilter" class="form-select form-select-sm"><option value="">All KYC</option><option>Pending</option><option>Submitted</option><option>Verified</option><option>Rejected</option></select>
        </div>
        <div class="col-md-5 text-md-end">
            <?php if (has_permission('customers.create')): ?>
                <button class="btn btn-sm btn-navy" onclick="openCustomerModal()"><i class="bi bi-person-plus me-1"></i>Register Customer</button>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Code</th><th>Customer</th><th>Roles</th><th>PAN</th><th>KYC</th><th>Assigned Staff</th><th class="text-end">Actions</th></tr></thead>
            <tbody id="custTbody"><tr><td colspan="7" class="text-center text-muted py-4">Loading customers...</td></tr></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="customerForm" action="<?= base_url('api/customers/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="custModalTitle">Register Customer</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="cust_id">
                <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="full_name" id="cust_name" class="form-control form-control-sm" required></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Mobile *</label><input type="text" name="mobile" id="cust_mobile" class="form-control form-control-sm" required></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" id="cust_email" class="form-control form-control-sm"></div>

                    <div class="col-md-12">
                        <label class="form-label small fw-semibold d-block">Customer Roles (Multi-Role Supported)</label>
                        <div class="d-flex flex-wrap gap-3">
                            <?php foreach (['Buyer','Seller','Owner','Tenant','Investor'] as $r): ?>
                                <label class="form-check-label small"><input type="checkbox" class="form-check-input cust-role-chk" name="roles[]" value="<?= $r ?>"> <?= $r ?></label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">PAN Number</label><input type="text" name="pan_number" id="cust_pan" class="form-control form-control-sm" placeholder="ABCDE1234F"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Aadhaar Last 4</label><input type="text" name="aadhaar_last4" id="cust_aadhaar" maxlength="4" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Date of Birth</label><input type="date" name="dob" id="cust_dob" class="form-control form-control-sm"></div>

                    <div class="col-md-4"><label class="form-label small fw-semibold">City</label><input type="text" name="city" id="cust_city" class="form-control form-control-sm"></div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Industry Type</label>
                        <select name="industry_type_id" id="cust_ind" class="form-select form-select-sm"><option value="">-- Select --</option>
                            <?php foreach ($industryTypes as $it): ?><option value="<?= (int)$it['id'] ?>"><?= esc($it['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Assigned Staff</label>
                        <select name="assigned_staff_id" id="cust_staff" class="form-select form-select-sm">
                            <?php foreach ($staffUsers as $su): ?><option value="<?= (int)$su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-12"><label class="form-label small fw-semibold">Address</label><textarea name="address" id="cust_address" class="form-control form-control-sm" rows="2"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-sm btn-navy">Save Customer</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let custRows = [];
async function loadCustomers() {
    const p = new URLSearchParams({ q: document.getElementById('custSearch').value.trim(), kyc_status: document.getElementById('custKycFilter').value });
    const res = await BalajiERP.request('api/customers?' + p.toString());
    custRows = res.data || [];
    const tbody = document.getElementById('custTbody');
    if (!custRows.length) { tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No customers found.</td></tr>'; return; }
    tbody.innerHTML = custRows.map(c => {
        const rolesHtml = (c.roles || []).map(r => `<span class="badge bg-light text-dark border me-1">${BalajiERP.escapeHtml(r)}</span>`).join('');
        const kycColor = { Verified:'success', Submitted:'info', Pending:'warning', Rejected:'danger' }[c.kyc_status] || 'secondary';
        return `<tr>
            <td class="fw-semibold"><a href="${BalajiERP.url('customers/view/' + c.id)}" class="text-decoration-none">${BalajiERP.escapeHtml(c.customer_code)}</a></td>
            <td><div class="fw-semibold">${BalajiERP.escapeHtml(c.full_name)}</div><small class="text-muted">${BalajiERP.escapeHtml(c.mobile)} &middot; ${BalajiERP.escapeHtml(c.email || '-')}</small></td>
            <td>${rolesHtml || '-'}</td>
            <td class="small">${BalajiERP.escapeHtml(c.pan_number || '-')}</td>
            <td><span class="badge bg-${kycColor}-subtle text-${kycColor}">${BalajiERP.escapeHtml(c.kyc_status)}</span></td>
            <td class="small">${BalajiERP.escapeHtml(c.staff_name || '-')}</td>
            <td class="text-end text-nowrap">
                <a href="${BalajiERP.url('customers/view/' + c.id)}" class="btn btn-xs btn-outline-primary py-0 px-2 small">360 &amp; KYC</a>
                <button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="editCustomer(${c.id})">Edit</button>
            </td>
        </tr>`;
    }).join('');
}
function openCustomerModal() {
    document.getElementById('customerForm').reset();
    document.getElementById('cust_id').value = '';
    document.querySelectorAll('.cust-role-chk').forEach(ch => ch.checked = ch.value === 'Buyer');
    document.getElementById('custModalTitle').textContent = 'Register Customer';
    bootstrap.Modal.getOrCreateInstance('#customerModal').show();
}
function editCustomer(id) {
    const c = custRows.find(x => Number(x.id) === Number(id));
    if (!c) return;
    document.getElementById('cust_id').value = c.id;
    document.getElementById('cust_name').value = c.full_name || '';
    document.getElementById('cust_mobile').value = c.mobile || '';
    document.getElementById('cust_email').value = c.email || '';
    document.getElementById('cust_pan').value = c.pan_number || '';
    document.getElementById('cust_aadhaar').value = c.aadhaar_last4 || '';
    document.getElementById('cust_dob').value = c.dob || '';
    document.getElementById('cust_city').value = c.city || '';
    document.getElementById('cust_ind').value = c.industry_type_id || '';
    document.getElementById('cust_staff').value = c.assigned_staff_id || '';
    document.getElementById('cust_address').value = c.address || '';
    document.querySelectorAll('.cust-role-chk').forEach(ch => ch.checked = (c.roles || []).includes(ch.value));
    document.getElementById('custModalTitle').textContent = 'Edit Customer ' + c.customer_code;
    bootstrap.Modal.getOrCreateInstance('#customerModal').show();
}
document.addEventListener('DOMContentLoaded', () => {
    loadCustomers();
    document.getElementById('custSearch').addEventListener('input', loadCustomers);
    document.getElementById('custKycFilter').addEventListener('change', loadCustomers);
    BalajiERP.bindAjaxForm('#customerForm', () => { bootstrap.Modal.getOrCreateInstance('#customerModal').hide(); loadCustomers(); });
});
</script>
<?= $this->endSection() ?>
