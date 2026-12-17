<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-3">
    <div class="col-lg-7">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="badge bg-navy mb-1"><?= esc($cust['customer_code']) ?></span>
                    <h5 class="fw-bold mb-1"><?= esc($cust['full_name']) ?></h5>
                    <div class="small text-muted">
                        <?php foreach ($roles as $r): ?><span class="badge bg-light text-dark border me-1"><?= esc($r) ?></span><?php endforeach; ?>
                    </div>
                </div>
                <div><?= status_badge($cust['kyc_status']) ?></div>
            </div>
            <hr>
            <div class="row g-2 small">
                <div class="col-6 col-md-4"><span class="text-muted d-block">Mobile</span><strong><?= esc($cust['mobile']) ?></strong></div>
                <div class="col-6 col-md-4"><span class="text-muted d-block">Email</span><strong><?= esc($cust['email'] ?: '-') ?></strong></div>
                <div class="col-6 col-md-4"><span class="text-muted d-block">PAN / Aadhaar</span><strong><?= esc(($cust['pan_number'] ?: '-') . ' / XXXX-' . ($cust['aadhaar_last4'] ?: 'XXXX')) ?></strong></div>
                <div class="col-6 col-md-4"><span class="text-muted d-block">City</span><strong><?= esc($cust['city'] ?: '-') ?></strong></div>
                <div class="col-6 col-md-4"><span class="text-muted d-block">Industry</span><strong><?= esc($cust['industry_name'] ?: '-') ?></strong></div>
                <div class="col-6 col-md-4"><span class="text-muted d-block">Assigned Staff</span><strong><?= esc($cust['staff_name'] ?: '-') ?></strong></div>
            </div>
            <div class="small text-muted mt-2"><?= esc($cust['address']) ?></div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">KYC Verification</h6>
                <button class="btn btn-xs btn-outline-primary py-0 px-2 small" data-bs-toggle="modal" data-bs-target="#kycUploadModal"><i class="bi bi-upload me-1"></i>Upload KYC</button>
            </div>
            <?php if (has_permission('customers.kyc_verify')): ?>
                <form id="kycVerifyForm" action="<?= base_url('api/customers/' . $cust['id'] . '/kyc-verify') ?>" class="row g-2 mb-2">
                    <div class="col-5">
                        <select name="kyc_status" class="form-select form-select-sm"><option value="Verified">Approve (Verified)</option><option value="Rejected">Reject</option></select>
                    </div>
                    <div class="col-4"><input type="text" name="kyc_remarks" class="form-control form-control-sm" placeholder="Remarks"></div>
                    <div class="col-3"><button type="submit" class="btn btn-sm btn-success w-100">Save</button></div>
                </form>
            <?php endif; ?>
            <table class="table table-sm mb-0">
                <thead><tr><th>Document</th><th>Number</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($kycDocs)): ?>
                    <tr><td colspan="3" class="text-center text-muted py-2">No KYC files uploaded yet.</td></tr>
                <?php else: foreach ($kycDocs as $kd): ?>
                    <tr>
                        <td><a href="<?= base_url($kd['file_path']) ?>" target="_blank" class="small"><?= esc($kd['doc_type_name'] ?? $kd['file_name']) ?></a></td>
                        <td class="small"><?= esc($kd['document_number'] ?: '-') ?></td>
                        <td><?= status_badge($kd['verification_status']) ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-2">Mapped Properties</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Code</th><th>Property</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($properties)): ?><tr><td colspan="3" class="text-muted small py-2">No mapped properties.</td></tr>
                <?php else: foreach ($properties as $p): ?>
                    <tr><td><a href="<?= base_url('properties/view/' . $p['id']) ?>"><?= esc($p['property_code']) ?></a></td><td><?= esc($p['title']) ?></td><td><?= status_badge($p['status']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="erp-card p-3">
            <h6 class="fw-bold mb-2">Invoice &amp; Payment History</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Invoice</th><th>Total</th><th>Balance</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($invoices)): ?><tr><td colspan="4" class="text-muted small py-2">No invoices.</td></tr>
                <?php else: foreach ($invoices as $inv): ?>
                    <tr><td class="fw-semibold"><?= esc($inv['invoice_number']) ?></td><td><?= format_inr($inv['total_amount']) ?></td><td><?= format_inr($inv['balance_amount']) ?></td><td><?= status_badge($inv['status']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-2">Inquiry &amp; Communication History</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Lead</th><th>Stage</th><th>Priority</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($inquiries)): ?><tr><td colspan="4" class="text-muted small py-2">No inquiries linked.</td></tr>
                <?php else: foreach ($inquiries as $inq): ?>
                    <tr><td class="fw-semibold"><?= esc($inq['lead_code']) ?></td><td><?= status_badge($inq['stage_name'] ?? 'New') ?></td><td><?= status_badge($inq['priority']) ?></td><td><?= status_badge($inq['status']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="erp-card p-3">
            <h6 class="fw-bold mb-2">Activity Timeline</h6>
            <?php if (empty($timeline)): ?>
                <div class="small text-muted">No logged customer timeline events yet.</div>
            <?php else: foreach ($timeline as $t): ?>
                <div class="border-bottom py-1 small d-flex justify-content-between">
                    <span><strong><?= esc($t['action']) ?>:</strong> <?= esc($t['description']) ?></span>
                    <span class="text-muted"><?= esc(date('d M H:i', strtotime($t['created_at']))) ?></span>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="kycUploadModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="kycUploadForm" action="<?= base_url('api/customers/' . $cust['id'] . '/kyc-upload') ?>" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold">Upload Customer KYC Document</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Document Type</label>
                    <select name="document_type_id" class="form-select form-select-sm">
                        <?php foreach ($docTypes as $dt): ?><option value="<?= (int)$dt['id'] ?>"><?= esc($dt['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Document Number</label><input type="text" name="document_number" class="form-control form-control-sm"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">File (PDF/Image) *</label><input type="file" name="kyc_file" class="form-control form-control-sm" required></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Upload KYC</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#kycUploadForm', () => location.reload());
    BalajiERP.bindAjaxForm('#kycVerifyForm', () => location.reload());
});
</script>
<?= $this->endSection() ?>
