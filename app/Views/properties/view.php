<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="badge bg-navy mb-1"><?= esc($prop['property_code']) ?></span>
                    <h5 class="fw-bold mb-1"><?= esc($prop['title']) ?></h5>
                    <div class="small text-muted">
                        <i class="bi bi-geo-alt me-1"></i><?= esc(trim(($prop['sub_location_name'] ?? '') . ', ' . ($prop['location_name'] ?? '') . ', ' . ($prop['zone_name'] ?? ''), ', ')) ?>
                    </div>
                </div>
                <?= status_badge($prop['status']) ?>
            </div>
            <hr>
            <div class="row g-2 small">
                <div class="col-6 col-md-3"><span class="text-muted d-block">Type</span><strong><?= esc($prop['property_type_name'] . ' / ' . ($prop['sub_type_name'] ?? '-')) ?></strong></div>
                <div class="col-6 col-md-3"><span class="text-muted d-block">Carpet / Built-up</span><strong><?= (float)$prop['carpet_area'] ?> / <?= (float)$prop['builtup_area'] ?> SqFt</strong></div>
                <div class="col-6 col-md-3"><span class="text-muted d-block">Expected Sale</span><strong><?= format_inr($prop['expected_sale_price']) ?></strong></div>
                <div class="col-6 col-md-3"><span class="text-muted d-block">Expected Rent</span><strong><?= format_inr($prop['expected_rent']) ?>/mo</strong></div>
                <div class="col-6 col-md-3"><span class="text-muted d-block">Owner</span><strong><?= esc($prop['owner_name'] ?? 'Unassigned') ?></strong></div>
                <div class="col-6 col-md-3"><span class="text-muted d-block">Builder / Building</span><strong><?= esc(($prop['builder_name'] ?? '-') . ' / ' . ($prop['building_name'] ?? '-')) ?></strong></div>
                <div class="col-6 col-md-3"><span class="text-muted d-block">Furnishing</span><strong><?= esc($prop['furnishing_status']) ?></strong></div>
                <div class="col-6 col-md-3"><span class="text-muted d-block">Maintenance</span><strong><?= format_inr($prop['maintenance_charges']) ?>/mo</strong></div>
            </div>
            <p class="small text-muted mt-3 mb-0"><?= esc($prop['description']) ?></p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="erp-card p-3 h-100 text-center">
            <h6 class="fw-bold mb-2"><i class="bi bi-qr-code me-1"></i>QR Property Profile</h6>
            <img src="<?= $qrImg ?>" alt="Property QR" style="width:150px;height:150px;" class="border rounded p-1 mb-2">
            <div class="small text-muted mb-2">Scan to view authorized property summary</div>
            <a href="<?= esc($qrUrl) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-box-arrow-up-right me-1"></i>Open QR Profile</a>
        </div>
    </div>
</div>

<!-- Property Images & Documents -->
<div class="row g-3 mb-3">
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Property Documents</h6>
                <button class="btn btn-xs btn-navy py-1 px-2 small" data-bs-toggle="modal" data-bs-target="#propDocModal"><i class="bi bi-upload me-1"></i>Upload</button>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Title</th><th>Type</th><th>Status</th><th>File</th></tr></thead>
                <tbody>
                <?php if (empty($documents)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No documents uploaded.</td></tr>
                <?php else: foreach ($documents as $d): ?>
                    <tr>
                        <td><?= esc($d['title']) ?></td>
                        <td class="small"><?= esc($d['doc_type_name'] ?? '-') ?></td>
                        <td><?= status_badge($d['status']) ?></td>
                        <td><a href="<?= base_url($d['file_path']) ?>" target="_blank" class="small">Download</a></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="erp-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">Inspection History</h6>
                <button class="btn btn-xs btn-outline-primary py-1 px-2 small" data-bs-toggle="modal" data-bs-target="#inspectionModal"><i class="bi bi-plus-lg"></i> Add Inspection</button>
            </div>
            <table class="table table-sm mb-0">
                <thead><tr><th>Date</th><th>Rating</th><th>Summary</th><th>Inspector</th></tr></thead>
                <tbody>
                <?php if (empty($inspections)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">No inspections recorded.</td></tr>
                <?php else: foreach ($inspections as $ins): ?>
                    <tr>
                        <td class="small"><?= esc($ins['inspection_date']) ?></td>
                        <td><?= status_badge($ins['condition_rating']) ?></td>
                        <td class="small"><?= esc($ins['summary']) ?></td>
                        <td class="small"><?= esc($ins['inspector_name'] ?? '-') ?></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Deals, Agreements, Maintenance & Expenses Histories -->
<div class="row g-3">
    <div class="col-lg-6">
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-2">Transaction / Deal History</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Deal</th><th>Customer</th><th>Type</th><th>Amount</th><th>Stage</th></tr></thead>
                <tbody>
                <?php if (empty($deals)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-2">No deals yet.</td></tr>
                <?php else: foreach ($deals as $dl): ?>
                    <tr><td class="fw-semibold"><?= esc($dl['deal_code']) ?></td><td><?= esc($dl['customer_name']) ?></td><td><?= esc($dl['deal_type']) ?></td><td><?= format_inr($dl['deal_amount']) ?></td><td><?= status_badge($dl['stage']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="erp-card p-3">
            <h6 class="fw-bold mb-2">Agreement History</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Code</th><th>Type</th><th>Period</th><th>Rent</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($agreements)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-2">No agreements yet.</td></tr>
                <?php else: foreach ($agreements as $ag): ?>
                    <tr><td class="fw-semibold"><?= esc($ag['agreement_code']) ?></td><td><?= esc($ag['agreement_type']) ?></td><td class="small"><?= esc($ag['start_date'] . ' to ' . ($ag['end_date'] ?? 'Ongoing')) ?></td><td><?= format_inr($ag['monthly_rent']) ?></td><td><?= status_badge($ag['status']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="erp-card p-3 mb-3">
            <h6 class="fw-bold mb-2">Maintenance History</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Ticket</th><th>Title</th><th>Priority</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (empty($maintenance)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-2">No maintenance tickets.</td></tr>
                <?php else: foreach ($maintenance as $m): ?>
                    <tr><td class="fw-semibold"><?= esc($m['ticket_number']) ?></td><td><?= esc($m['title']) ?></td><td><?= status_badge($m['priority']) ?></td><td><?= status_badge($m['status']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
        <div class="erp-card p-3">
            <h6 class="fw-bold mb-2">Property Expense History</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>Code</th><th>Category</th><th>Amount</th><th>Date</th><th>Approval</th></tr></thead>
                <tbody>
                <?php if (empty($expenses)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-2">No expenses logged.</td></tr>
                <?php else: foreach ($expenses as $ex): ?>
                    <tr><td class="fw-semibold"><?= esc($ex['expense_code']) ?></td><td><?= esc($ex['category_name'] ?? '-') ?></td><td><?= format_inr($ex['amount']) ?></td><td class="small"><?= esc($ex['expense_date']) ?></td><td><?= status_badge($ex['approval_status']) ?></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Inspection Modal -->
<div class="modal fade" id="inspectionModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="inspectionForm" action="<?= base_url('api/properties/' . $prop['id'] . '/inspection') ?>">
            <div class="modal-header"><h6 class="modal-title fw-bold">Log Property Inspection</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-2 mb-2">
                    <div class="col-6"><label class="form-label small fw-semibold">Inspection Date</label><input type="date" name="inspection_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required></div>
                    <div class="col-6"><label class="form-label small fw-semibold">Condition Rating</label><select name="condition_rating" class="form-select form-select-sm"><option>Excellent</option><option selected>Good</option><option>Fair</option><option>Needs Repair</option></select></div>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Summary *</label><textarea name="summary" class="form-control form-control-sm" rows="2" required></textarea></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Issues Found</label><input type="text" name="issues_found" class="form-control form-control-sm"></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Next Inspection Date</label><input type="date" name="next_inspection_date" class="form-control form-control-sm"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Save Inspection</button></div>
        </form>
    </div>
</div>

<!-- Document Upload Modal -->
<div class="modal fade" id="propDocModal" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="propDocForm" action="<?= base_url('api/properties/' . $prop['id'] . '/document') ?>" enctype="multipart/form-data">
            <div class="modal-header"><h6 class="modal-title fw-bold">Upload Property Document</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-2"><label class="form-label small fw-semibold">Document Type</label>
                    <select name="document_type_id" class="form-select form-select-sm">
                        <?php foreach ($docTypes as $dt): ?><option value="<?= (int)$dt['id'] ?>"><?= esc($dt['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2"><label class="form-label small fw-semibold">Title *</label><input type="text" name="title" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">File *</label><input type="file" name="document_file" class="form-control form-control-sm" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Expiry Date (Optional)</label><input type="date" name="expiry_date" class="form-control form-control-sm"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-sm btn-navy">Upload Document</button></div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    BalajiERP.bindAjaxForm('#inspectionForm', () => location.reload());
    BalajiERP.bindAjaxForm('#propDocForm', () => location.reload());
});
</script>
<?= $this->endSection() ?>
