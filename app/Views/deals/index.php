<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex gap-2 align-items-center">
        <select id="dealStageFilter" class="form-select form-select-sm" style="width:200px;">
            <option value="">All Deal Stages</option>
            <?php foreach ($stages as $st): ?>
                <option><?= esc($st) ?></option>
            <?php endforeach; ?>
            <option>Deal Successful</option><option>Booking</option>
        </select>
    </div>
    <div>
        <a href="<?= base_url('deals/kanban') ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-kanban"></i> Visual Pipeline</a>
        <button class="btn btn-sm btn-navy" onclick="openDealModal()"><i class="bi bi-plus-lg me-1"></i>New Deal</button>
    </div>
</div>

<div class="erp-card p-3">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Deal ID</th><th>Property</th><th>Customer</th><th>Type</th><th>Deal Amount</th><th>Commission</th><th>Stage</th><th class="text-end">Action</th></tr></thead>
            <tbody id="dealTbody"><tr><td colspan="8" class="text-center text-muted py-4">Loading deals...</td></tr></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="dealModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" id="dealForm" action="<?= base_url('api/deals/save') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="dealModalTitle">Create Deal</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" name="id" id="dl_id">
                <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold">Property *</label>
                        <select name="property_id" id="dl_prop" class="form-select form-select-sm" required>
                            <option value="">-- Select Property --</option>
                            <?php foreach ($properties as $p): ?><option value="<?= (int)$p['id'] ?>"><?= esc($p['property_code'] . ' - ' . $p['title'] . ' [' . $p['status'] . ']') ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6"><label class="form-label small fw-semibold">Customer *</label>
                        <select name="customer_id" id="dl_cust" class="form-select form-select-sm" required>
                            <option value="">-- Select Customer --</option>
                            <?php foreach ($customers as $c): ?><option value="<?= (int)$c['id'] ?>"><?= esc($c['customer_code'] . ' - ' . $c['full_name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Deal Type</label><select name="deal_type" id="dl_type" class="form-select form-select-sm"><option>Sale</option><option>Rent</option></select></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Stage</label>
                        <select name="stage" id="dl_stage" class="form-select form-select-sm">
                            <?php foreach ($stages as $st): ?><option><?= esc($st) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Deal Amount (INR)</label><input type="number" step="0.01" name="deal_amount" id="dl_amount" class="form-control form-control-sm" value="0" required></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Booking Amount</label><input type="number" step="0.01" name="booking_amount" id="dl_booking" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Security Deposit</label><input type="number" step="0.01" name="security_deposit" id="dl_deposit" class="form-control form-control-sm" value="0"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Brokerage %</label><input type="number" step="0.01" name="brokerage_percent" id="dl_pct" class="form-control form-control-sm" value="2.00"></div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Assigned Staff</label>
                        <select name="assigned_staff_id" id="dl_staff" class="form-select form-select-sm"><?php foreach ($staffUsers as $su): ?><option value="<?= (int)$su['id'] ?>"><?= esc($su['full_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-3"><label class="form-label small fw-semibold">Channel Partner</label>
                        <select name="channel_partner_id" id="dl_cp" class="form-select form-select-sm"><option value="">Direct</option><?php foreach ($channelPartners as $cp): ?><option value="<?= (int)$cp['id'] ?>"><?= esc($cp['company_name']) ?></option><?php endforeach; ?></select>
                    </div>
                    <div class="col-md-4"><label class="form-label small fw-semibold">Deal Date</label><input type="date" name="deal_date" id="dl_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>"></div>
                    <div class="col-md-8"><label class="form-label small fw-semibold">Cancellation Reason (if Unsuccessful)</label><input type="text" name="cancellation_reason" id="dl_cancel" class="form-control form-control-sm"></div>
                    <div class="col-md-12"><label class="form-label small fw-semibold">Notes</label><textarea name="notes" id="dl_notes" class="form-control form-control-sm" rows="2"></textarea></div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-sm btn-navy">Save Deal</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let dealRows = [];
async function loadDeals() {
    const st = document.getElementById('dealStageFilter').value;
    const res = await BalajiERP.request('api/deals?stage=' + encodeURIComponent(st));
    dealRows = res.data || [];
    const tbody = document.getElementById('dealTbody');
    if (!dealRows.length) { tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No deals found.</td></tr>'; return; }
    tbody.innerHTML = dealRows.map(d => `
        <tr>
            <td class="fw-semibold">${BalajiERP.escapeHtml(d.deal_code)}</td>
            <td><div class="fw-semibold small">${BalajiERP.escapeHtml(d.property_code)}</div><small class="text-muted">${BalajiERP.escapeHtml(d.property_title)}</small></td>
            <td class="small">${BalajiERP.escapeHtml(d.customer_name)}</td>
            <td>${BalajiERP.escapeHtml(d.deal_type)}</td>
            <td class="fw-semibold">₹${Number(d.deal_amount).toLocaleString('en-IN')}</td>
            <td class="small">₹${Number(d.commission_amount).toLocaleString('en-IN')}<div class="text-muted">CP: ₹${Number(d.partner_commission_amount).toLocaleString('en-IN')}</div></td>
            <td><span class="badge bg-primary-subtle text-primary">${BalajiERP.escapeHtml(d.stage)}</span></td>
            <td class="text-end"><button class="btn btn-xs btn-outline-secondary py-0 px-2 small" onclick="editDeal(${d.id})">Edit</button></td>
        </tr>`).join('');
}
function openDealModal() {
    document.getElementById('dealForm').reset();
    document.getElementById('dl_id').value = '';
    document.getElementById('dealModalTitle').textContent = 'Create Deal';
    bootstrap.Modal.getOrCreateInstance('#dealModal').show();
}
function editDeal(id) {
    const d = dealRows.find(x => Number(x.id) === Number(id));
    if (!d) return;
    document.getElementById('dl_id').value = d.id;
    document.getElementById('dl_prop').value = d.property_id;
    document.getElementById('dl_cust').value = d.customer_id;
    document.getElementById('dl_type').value = d.deal_type;
    document.getElementById('dl_stage').value = d.stage;
    document.getElementById('dl_amount').value = d.deal_amount;
    document.getElementById('dl_booking').value = d.booking_amount;
    document.getElementById('dl_deposit').value = d.security_deposit;
    document.getElementById('dl_pct').value = d.brokerage_percent;
    document.getElementById('dl_staff').value = d.assigned_staff_id || '';
    document.getElementById('dl_cp').value = d.channel_partner_id || '';
    document.getElementById('dl_date').value = d.deal_date || '';
    document.getElementById('dl_cancel').value = d.cancellation_reason || '';
    document.getElementById('dl_notes').value = d.notes || '';
    document.getElementById('dealModalTitle').textContent = 'Edit Deal ' + d.deal_code;
    bootstrap.Modal.getOrCreateInstance('#dealModal').show();
}
document.addEventListener('DOMContentLoaded', () => {
    loadDeals();
    document.getElementById('dealStageFilter').addEventListener('change', loadDeals);
    BalajiERP.bindAjaxForm('#dealForm', () => { bootstrap.Modal.getOrCreateInstance('#dealModal').hide(); loadDeals(); });
});
</script>
<?= $this->endSection() ?>
