<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<!-- 9 Operations-Specific Execution & Compliance KPIs -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-4 col-xl"><?= view('components/kpi_card', ['label' => 'Customer KYC', 'value' => $counts['pendingCustKyc'], 'icon' => 'bi-person-check', 'color' => 'warning']) ?></div>
    <div class="col-6 col-md-4 col-xl"><?= view('components/kpi_card', ['label' => 'Partner KYC', 'value' => $counts['pendingPartnerKyc'], 'icon' => 'bi-diagram-3', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-4 col-xl"><?= view('components/kpi_card', ['label' => 'Staff KYC', 'value' => $counts['pendingStaffKyc'], 'icon' => 'bi-person-badge', 'color' => 'secondary']) ?></div>
    <div class="col-6 col-md-4 col-xl"><?= view('components/kpi_card', ['label' => 'Expiring Agrmt.', 'value' => $counts['expiringAgreements'], 'icon' => 'bi-file-earmark-medical', 'color' => 'danger']) ?></div>
    <div class="col-6 col-md-4 col-xl"><?= view('components/kpi_card', ['label' => 'Unpaid Invoices', 'value' => $counts['overdueInvoices'], 'icon' => 'bi-receipt', 'color' => 'primary']) ?></div>
</div>
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Pending Prop. Docs', 'value' => $counts['pendingPropDocs'], 'icon' => 'bi-file-check', 'color' => 'warning']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Inspections Due', 'value' => $counts['scheduledInspections'], 'icon' => 'bi-clipboard2-check', 'color' => 'info']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Open Maintenance', 'value' => $counts['openMaintenance'], 'icon' => 'bi-tools', 'color' => 'danger']) ?></div>
    <div class="col-6 col-md-3"><?= view('components/kpi_card', ['label' => 'Pending Prop. Updates', 'value' => $counts['pendingPropUpdates'], 'icon' => 'bi-building-gear', 'color' => 'primary']) ?></div>
</div>

<!-- Quick Operations Action Strip -->
<div class="erp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('invoices') ?>" class="btn btn-sm btn-navy"><i class="bi bi-receipt me-1"></i>Raise Invoice / Payment</a>
        <a href="<?= base_url('expenses') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-cash-stack me-1"></i>Generate Expense Bill</a>
        <a href="<?= base_url('agreements') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-text me-1"></i>Rental Agreements</a>
        <a href="<?= base_url('inspections') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-clipboard2-check me-1"></i>Inspections &amp; Photos</a>
        <a href="<?= base_url('maintenance') ?>" class="btn btn-sm btn-outline-warning"><i class="bi bi-tools me-1"></i>Maintenance Tracker</a>
    </div>
    <span class="badge bg-navy-subtle text-dark border small">Execution &amp; Compliance Mode</span>
</div>

<div class="row g-3 mb-3">
    <!-- Customer KYC -->
    <div class="col-lg-6" id="customer-kyc">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-check text-warning me-1"></i>Customer KYC Verification Queue</h6>
                <a href="<?= base_url('customers') ?>" class="small text-decoration-none">All Customers</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Code</th><th>Customer</th><th>PAN</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                    <?php if (empty($kycQueue)): ?><tr><td colspan="5" class="text-center text-muted py-3">All customer KYCs verified.</td></tr>
                    <?php else: foreach ($kycQueue as $k): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($k['customer_code']) ?></td>
                            <td class="small"><?= esc($k['full_name']) ?></td>
                            <td class="small"><?= esc($k['pan_number'] ?: '-') ?></td>
                            <td><?= status_badge($k['kyc_status']) ?></td>
                            <td class="text-end text-nowrap">
                                <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/customers/<?= (int)$k['id'] ?>/kyc-verify', 'kyc_status', 'Verified')">Verify</button>
                                <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/customers/<?= (int)$k['id'] ?>/kyc-verify', 'kyc_status', 'Rejected')">Reject</button>
                                <a href="<?= base_url('customers/view/' . $k['id']) ?>" class="btn btn-xs btn-outline-primary py-0 px-2 small">Docs</a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Partner & Staff KYC -->
    <div class="col-lg-6" id="partner-staff-kyc">
        <div class="erp-card p-3 h-100">
            <h6 class="fw-bold mb-2"><i class="bi bi-shield-check text-info me-1"></i>Channel Partner &amp; Staff KYC Management</h6>
            <table class="table table-sm mb-2">
                <thead><tr><th>Partner</th><th>PAN / GST</th><th>KYC</th><th class="text-end">Verify</th></tr></thead>
                <tbody>
                <?php foreach ($partnerKycQueue as $pk): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($pk['company_name']) ?></td>
                        <td class="small"><?= esc($pk['pan_number'] ?: '-') ?></td>
                        <td><?= status_badge($pk['kyc_status']) ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-partner-kyc/<?= (int)$pk['id'] ?>', 'kyc_status', 'Verified')">Verify</button>
                            <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-partner-kyc/<?= (int)$pk['id'] ?>', 'kyc_status', 'Rejected')">Reject</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <h6 class="small fw-bold text-muted mt-3 mb-1">Staff KYC Verification</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Staff</th><th>Code</th><th>KYC</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                <?php foreach ($staffKycQueue as $sk): ?>
                    <tr>
                        <td class="small"><?= esc($sk['full_name']) ?></td>
                        <td class="small"><?= esc($sk['staff_code']) ?></td>
                        <td><?= status_badge($sk['kyc_status'] ?? 'Pending') ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-staff-kyc/<?= (int)$sk['id'] ?>', 'kyc_status', 'Verified')">Verify</button>
                            <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-staff-kyc/<?= (int)$sk['id'] ?>', 'kyc_status', 'Rejected')">Reject</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Property Operations & Billing Follow-up -->
<div class="row g-3 mb-3">
    <div class="col-lg-6" id="prop-status">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-toggles text-primary me-1"></i>Property Availability &amp; Occupancy Status</h6>
                <a href="<?= base_url('properties') ?>" class="small text-decoration-none">Registry</a>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Property</th><th>Location</th><th>Status</th><th>Update</th></tr></thead>
                <tbody>
                <?php foreach ($properties as $pr): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($pr['property_code']) ?><div class="text-muted fw-normal"><?= esc(mb_strimwidth($pr['title'], 0, 28, '...')) ?></div></td>
                        <td class="small"><?= esc($pr['location_name'] ?? '-') ?></td>
                        <td><?= status_badge($pr['status']) ?></td>
                        <td>
                            <select class="form-select form-select-sm" style="width:130px;" onchange="updatePropStatus(<?= (int)$pr['id'] ?>, this.value)">
                                <?php foreach (['Available','Reserved','Rented','Sold','Under Maintenance','Inactive'] as $st): ?>
                                    <option <?= $pr['status']===$st?'selected':'' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="erp-card p-3 mb-3" id="prop-docs">
            <h6 class="fw-bold mb-2"><i class="bi bi-file-check text-success me-1"></i>Property Document Verification</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Property</th><th>Document</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                <?php if (empty($propDocsQueue)): ?><tr><td colspan="4" class="text-center text-muted py-2">No property documents uploaded yet.</td></tr>
                <?php else: foreach ($propDocsQueue as $pd): ?>
                    <tr>
                        <td class="small fw-semibold"><?= esc($pd['property_code']) ?></td>
                        <td class="small"><a href="<?= base_url($pd['file_path']) ?>" target="_blank"><?= esc($pd['title']) ?></a></td>
                        <td><?= status_badge($pd['status']) ?></td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-xs btn-outline-success py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-prop-doc/<?= (int)$pd['id'] ?>', 'status', 'Verified')">Verify</button>
                            <button class="btn btn-xs btn-outline-danger py-0 px-2 small" onclick="verifyWithRemarks('api/operations/verify-prop-doc/<?= (int)$pd['id'] ?>', 'status', 'Rejected')">Reject</button>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>

        <div class="erp-card p-3" id="possession">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0"><i class="bi bi-key text-primary me-1"></i>Possession &amp; Handover Tracking</h6>
                <a href="<?= base_url('invoices') ?>" class="small text-decoration-none">Unpaid Invoices (<?= count($invoices) ?>)</a>
            </div>
            <table class="table table-sm mb-2">
                <thead><tr><th>Form</th><th>Property</th><th>Customer</th><th>Handover</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($possessions)): ?><tr><td colspan="5" class="text-center text-muted py-2">No possession forms yet.</td></tr>
                <?php else: foreach ($possessions as $pf): ?>
                    <tr><td class="small fw-semibold"><?= esc($pf['form_code']) ?></td><td class="small"><?= esc($pf['property_code']) ?></td><td class="small"><?= esc($pf['customer_name'] ?? '-') ?></td><td class="small"><?= esc($pf['handover_date']) ?></td><td><?= status_badge($pf['status']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Verification Remarks Modal -->
<div class="modal fade" id="verifyRemarksModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <form class="modal-content" id="verifyRemarksForm">
            <div class="modal-header"><h6 class="modal-title fw-bold" id="vrTitle">Confirm Verification</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <input type="hidden" id="vrField" value="kyc_status">
                <input type="hidden" id="vrStatus" value="Verified">
                <label class="form-label small fw-semibold">Verification Remarks</label>
                <textarea name="remarks" id="vrRemarks" class="form-control form-control-sm" rows="2" placeholder="Optional verification / rejection notes..."></textarea>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Decision</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let pendingVerifyEndpoint = '';
function verifyWithRemarks(endpoint, fieldName, statusVal) {
    pendingVerifyEndpoint = endpoint;
    document.getElementById('vrField').value = fieldName;
    document.getElementById('vrStatus').value = statusVal;
    document.getElementById('vrRemarks').value = '';
    document.getElementById('vrTitle').textContent = statusVal + ' Record';
    bootstrap.Modal.getOrCreateInstance('#verifyRemarksModal').show();
}
document.getElementById('verifyRemarksForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData();
    fd.append(document.getElementById('vrField').value, document.getElementById('vrStatus').value);
    fd.append('remarks', document.getElementById('vrRemarks').value.trim());
    try {
        const res = await BalajiERP.request(pendingVerifyEndpoint, { method: 'POST', body: fd });
        BalajiERP.toast(res.message);
        setTimeout(() => location.reload(), 500);
    } catch (err) { BalajiERP.toast(err.message, 'danger'); }
});
async function updatePropStatus(id, st) {
    const fd = new FormData(); fd.append('status', st);
    const res = await BalajiERP.request('api/operations/property-status/' + id, { method: 'POST', body: fd });
    BalajiERP.toast(res.message);
}
</script>
<?= $this->endSection() ?>
